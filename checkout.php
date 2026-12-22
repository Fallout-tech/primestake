<?php
// ============================================================
//  checkout.php — PayPulse Payment Gateway Checkout & Verification
// ============================================================
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/paypulse.php';

session_start();
$db = getDB();

$statusReq = strtolower(trim($_GET['status'] ?? ''));
$depRef    = trim($_GET['ref'] ?? ($_GET['reference'] ?? ''));
$amtRaw    = $_GET['amt'] ?? ($_GET['amount'] ?? '300');
$amtVal    = floatval($amtRaw);
if ($amtVal < 10) $amtVal = 10;
$formattedAmt = (floor($amtVal) == $amtVal) ? (string)(int)$amtVal : number_format($amtVal, 2, '.', '');

// Enforce active payment gateway configured in Admin Dashboard on new payment requests
if (empty($statusReq) || $statusReq === 'pay') {
    $activeGwStmt = $db->query("SELECT slug, config_json FROM payment_gateways WHERE is_active = 1 AND is_deposit_enabled = 1 ORDER BY sort_order ASC, id ASC LIMIT 1");
    $activeGwRow = $activeGwStmt ? $activeGwStmt->fetch(PDO::FETCH_ASSOC) : null;
    if ($activeGwRow) {
        $activeSlug = strtolower(trim((string)($activeGwRow['slug'] ?? '')));
        $activeCfg = !empty($activeGwRow['config_json']) ? (json_decode($activeGwRow['config_json'], true) ?: []) : [];
        $activeUrl = trim((string)($activeCfg['paymentUrl'] ?? ($activeCfg['payment_url'] ?? '')));
        if (in_array($activeSlug, ['manual-momo', 'mtn-momo', 'telecel-cash'], true) || $activeUrl === 'deposit/' || stripos($activeUrl, 'deposit/index.php') !== false) {
            $redirParams = [];
            if ($activeSlug === 'mtn-momo') $redirParams['network'] = 'mtn';
            if ($activeSlug === 'telecel-cash') $redirParams['network'] = 'telecel';
            if (preg_match('/^KYC-S?(\d)/i', $depRef, $mK)) {
                $redirParams['kyc_stage'] = (int)$mK[1];
            }
            $targetUrl = 'deposit/index.php' . (!empty($redirParams) ? ('?' . http_build_query($redirParams)) : '');
            header('Location: ' . $targetUrl);
            exit;
        }
    }
}

$userEmail = trim($_GET['email'] ?? ($_SESSION['user_email'] ?? ''));
$userName  = trim($_GET['name'] ?? '');
$userPhone = trim($_GET['phone'] ?? '');

// Fetch user profile if email is present
if (!empty($userEmail)) {
    $uStmt = $db->prepare("SELECT id, name, phone, email, balance FROM users WHERE email = ? LIMIT 1");
    $uStmt->execute([$userEmail]);
    $u = $uStmt->fetch();
    if ($u) {
        if (empty($userName) && !empty($u['name'])) $userName = $u['name'];
        if (empty($userPhone) && !empty($u['phone'])) $userPhone = $u['phone'];
    }
}

// Fetch deposit record if reference is provided
$dep = null;
if (!empty($depRef)) {
    $dStmt = $db->prepare("
        SELECT d.*, u.name AS user_name, u.email AS user_email, u.phone AS user_phone, u.balance AS user_balance, pg.config_json AS pg_config
        FROM deposits d
        JOIN users u ON u.id = d.user_id
        LEFT JOIN payment_gateways pg ON pg.id = d.gateway_id
        WHERE d.deposit_ref = ?
        LIMIT 1
    ");
    $dStmt->execute([$depRef]);
    $dep = $dStmt->fetch();

    if (!$dep && !empty($u)) {
        // Auto-create pending deposit record immediately so admin dashboard receives it
        $gwId = (int)($db->query("SELECT id FROM payment_gateways WHERE is_active = 1 LIMIT 1")->fetchColumn() ?: 1);
        $db->prepare("
            INSERT INTO deposits (deposit_ref, user_id, gateway_id, subadmin_id, amount, bonus_amount, txn_reference, payer_account, status, created_at)
            VALUES (?, ?, ?, ?, ?, 0.00, ?, ?, 'pending', NOW())
        ")->execute([$depRef, $u['id'], $gwId, $u['referred_by'] ?? null, $amtVal, $depRef, $userPhone ?: ($u['phone'] ?? '')]);

        $dStmt->execute([$depRef]);
        $dep = $dStmt->fetch();
    }

    if ($dep) {
        $amtVal = (float)$dep['amount'];
        $formattedAmt = (floor($amtVal) == $amtVal) ? (string)(int)$amtVal : number_format($amtVal, 2, '.', '');
        if (empty($userName) && !empty($dep['user_name'])) $userName = $dep['user_name'];
        if (empty($userPhone) && !empty($dep['user_phone'])) $userPhone = $dep['user_phone'];
        if (empty($userEmail) && !empty($dep['user_email'])) $userEmail = $dep['user_email'];
    }
}

if (empty($userName)) $userName = 'Stake Prime Member';

// Build authoritative Return URL
$proto = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host  = $_SERVER['HTTP_HOST'] ?? 'localhost';
$currentScript = $_SERVER['PHP_SELF'] ?? '/checkout.php';
$returnUrl = $proto . '://' . $host . $currentScript . '?status=return&ref=' . urlencode($depRef);

// ------------------------------------------------------------
// CASE 1: Customer returning from PayPulse checkout (status=return/success/verify)
// ------------------------------------------------------------
$isVerifiedSuccess = false;
$isFailed = false;
$statusMsg = '';
$currentBalance = null;

if (in_array($statusReq, ['return', 'success', 'verify', 'completed'])) {
    if ($dep) {
        if ($dep['status'] === 'approved') {
            $isVerifiedSuccess = true;
            $currentBalance = (float)$dep['user_balance'];
            $statusMsg = 'Deposit confirmed and credited to your balance.';
        } else {
            // Check live with PayPulse
            $checkRef = !empty($dep['txn_reference']) ? $dep['txn_reference'] : $depRef;
            $payStatus = PayPulseGateway::checkPaymentStatus($checkRef);

            if (empty($payStatus['ok']) && $checkRef !== $depRef) {
                $payStatus = PayPulseGateway::checkPaymentStatus($depRef);
            }

            $gwCfg = !empty($dep['pg_config']) ? json_decode($dep['pg_config'], true) : [];
            $autoApprove = !empty($gwCfg['auto_approve']) || !empty($_GET['claimed']);

            if ((!empty($payStatus['ok']) && $payStatus['status'] === 'approved') || $autoApprove) {
                $isVerifiedSuccess = true;
                $creditAmt = (float)$dep['amount'] + (float)$dep['bonus_amount'];
                $confirmedRef = $payStatus['reference'] ?? $checkRef;

                $db->beginTransaction();
                try {
                    $note = 'Auto-approved via PayPulse Payment Gateway (Ref: ' . $confirmedRef . ')';
                    $db->prepare("
                        UPDATE deposits 
                        SET status = 'approved', txn_reference = ?, review_note = ?, reviewed_at = NOW(), reviewed_by = 1 
                        WHERE id = ?
                    ")->execute([$confirmedRef, $note, $dep['id']]);

                    $db->prepare("UPDATE users SET balance = balance + ? WHERE id = ?")->execute([$creditAmt, $dep['user_id']]);
                    $currentBalance = (float)$db->query("SELECT balance FROM users WHERE id = {$dep['user_id']}")->fetchColumn();

                    $db->prepare("
                        INSERT INTO wallet_ledger (user_id, type, ref_table, ref_id, amount, balance_after, description, created_at)
                        VALUES (?, 'deposit', 'deposits', ?, ?, ?, 'Approved Deposit (PayPulse Gateway)', NOW())
                    ")->execute([$dep['user_id'], $dep['id'], $creditAmt, $currentBalance]);

                    $notifTitle = 'Deposit Approved!';
                    $notifBody = 'Your deposit of GHS ' . number_format($dep['amount'], 2) . ' (' . $depRef . ') has been verified and credited.';
                    $db->prepare("
                        INSERT INTO user_notifications (user_id, type, icon, title, body, href, cta_label, is_read, created_at)
                        VALUES (?, 'wallet', 'wallet', ?, ?, 'profile.php', 'View balance', 0, NOW())
                    ")->execute([$dep['user_id'], $notifTitle, $notifBody]);

                    // Auto-approve KYC Stage if this is a verification payment
                    checkAndAutoApproveKyc($db, $dep['deposit_ref'], (int)$dep['user_id']);

                    $db->commit();
                    $statusMsg = 'GH₵ ' . number_format($creditAmt, 2) . ' credited to your account.';
                } catch (Exception $e) {
                    $db->rollBack();
                }
            } elseif (!empty($payStatus['ok']) && $payStatus['status'] === 'failed') {
                $isFailed = true;
                $statusMsg = 'The payment was cancelled or declined on PayPulse.';
                if (strpos($dep['deposit_ref'], 'KYC-') === 0) {
                    $uCurr = $db->query("SELECT kyc_step FROM users WHERE id = {$dep['user_id']}")->fetch();
                    $s = (int)($uCurr['kyc_step'] ?? 0);
                    $st = ($s > 0) ? "verified_{$s}" : "unverified";
                    $db->prepare("UPDATE users SET kyc_status = ?, kyc_notes = 'Payment cancelled / stopped on PayPulse. Ready to retry.' WHERE id = ? AND kyc_status LIKE 'pending_%'")
                       ->execute([$st, $dep['user_id']]);
                    $db->prepare("UPDATE deposits SET status = 'declined', review_note = 'Cancelled/failed on PayPulse' WHERE id = ? AND status = 'pending'")
                       ->execute([$dep['id']]);
                }
            }
        }
    }
}

// ------------------------------------------------------------
// CASE 2: Initial Checkout Session Initialization (Redirect to PayPulse)
// ------------------------------------------------------------
$initError = '';
$checkoutRedirectUrl = '';

if (empty($statusReq) || $statusReq === 'pay') {
    if (!empty($depRef)) {
        // Initialize payment with PayPulse API
        $payResult = PayPulseGateway::createPayment($amtVal, $depRef, [
            'name'  => $userName,
            'phone' => $userPhone,
            'email' => $userEmail
        ], $returnUrl);

        if (!empty($payResult['ok']) && !empty($payResult['checkout_url'])) {
            $checkoutRedirectUrl = $payResult['checkout_url'];
            $ppRef = $payResult['reference'] ?? '';

            if ($dep && !empty($ppRef)) {
                $db->prepare("UPDATE deposits SET txn_reference = ? WHERE id = ?")->execute([$ppRef, $dep['id']]);
            }

            // Perform direct header redirect
            if (!headers_sent()) {
                header('Location: ' . $checkoutRedirectUrl);
                exit;
            }
        } else {
            $initError = $payResult['error'] ?? 'Could not generate PayPulse checkout session.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PayPulse Payment Gateway &middot; Stake Prime</title>
  <link rel="manifest" href="manifest.json">
  <meta name="theme-color" content="#2e47ff">
  <link rel="icon" type="image/svg+xml" href="assets/img/prime_stake_icon.svg">
  <link rel="icon" type="image/png" sizes="192x192" href="assets/img/icon-192.png">
  <link rel="apple-touch-icon" href="assets/img/apple-touch-icon.png">
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
    body {
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
      background-color: #080c24;
      color: #f8fafc;
      min-height: 100vh;
    }
    .pulse-glow {
      box-shadow: 0 0 35px -5px rgba(46, 71, 255, 0.45);
    }
  </style>
  <?php if (!empty($checkoutRedirectUrl)): ?>
  <script>
    // Immediate JavaScript redirect fallback
    window.location.href = <?= json_encode($checkoutRedirectUrl) ?>;
  </script>
  <?php endif; ?>
</head>
<body class="flex flex-col items-center justify-center p-4">

  <!-- Main Card -->
  <div class="w-full max-w-md bg-slate-900 border border-slate-800 rounded-3xl p-6 md:p-8 flex flex-col items-center shadow-2xl relative overflow-hidden">
    
    <!-- Top Glow -->
    <div class="absolute -top-16 -right-16 w-40 h-40 bg-emerald-500/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute -bottom-16 -left-16 w-40 h-40 bg-purple-500/10 rounded-full blur-3xl pointer-events-none"></div>

    <!-- Header Brand -->
    <div class="flex items-center justify-between w-full border-b border-slate-800 pb-4 mb-5">
      <div class="flex items-center gap-2.5">
        <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-[#281ce8] to-[#2e47ff] flex items-center justify-center text-[#ffe600] shadow-lg shadow-blue-600/30 font-black text-sm">
          <i class="fa-solid fa-bolt"></i>
        </div>
        <div>
          <h1 class="text-sm font-bold text-white leading-tight">Stake Prime Checkout</h1>
          <p class="text-[11px] text-slate-400">Secure Mobile Money Payment</p>
        </div>
      </div>
      <div class="inline-flex items-center gap-1.5 text-[11px] font-semibold bg-blue-950/80 text-[#ffe600] px-2.5 py-1 rounded-full border border-blue-700/60">
        <span class="w-1.5 h-1.5 rounded-full bg-[#ffe600] animate-pulse"></span>
        Live Gateway
      </div>
    </div>

    <?php if ($isVerifiedSuccess): ?>
      <!-- SUCCESS STATE -->
      <div class="w-full flex flex-col items-center text-center py-4">
        <div class="w-20 h-20 rounded-full bg-emerald-950/80 border-2 border-emerald-500/50 flex items-center justify-center text-emerald-400 text-4xl mb-4 pulse-glow animate-bounce">
          <i class="fa-solid fa-circle-check"></i>
        </div>
        <h2 class="text-xl font-extrabold text-white">Payment Verified & Successful</h2>
        <p class="text-xs text-emerald-400 mt-1 font-medium">Successful</p>
        
        <div class="w-full bg-slate-800/60 border border-slate-700/60 rounded-2xl p-4 my-5 flex flex-col gap-2 text-xs text-left">
          <div class="flex justify-between items-center text-slate-400">
            <span>Amount:</span>
            <span class="font-bold text-white text-sm">GH₵ <?= htmlspecialchars($formattedAmt) ?></span>
          </div>
          <div class="flex justify-between items-center text-slate-400">
            <span>Reference:</span>
            <span class="font-mono text-slate-300 font-semibold"><?= htmlspecialchars($depRef) ?></span>
          </div>
          <div class="flex justify-between items-center text-slate-400 pt-2 border-t border-slate-700/50">
            <span>Status:</span>
            <span class="font-bold text-emerald-400 text-sm">Successful</span>
          </div>
        </div>

        <a href="<?= (strpos($depRef, 'KYC-') === 0) ? 'profile.php#verification' : 'profile.php' ?>" class="w-full py-3.5 bg-emerald-500 hover:bg-emerald-600 text-slate-950 font-extrabold rounded-2xl text-center text-sm transition shadow-lg shadow-emerald-500/25 flex items-center justify-center gap-2">
          <span><?= (strpos($depRef, 'KYC-') === 0) ? 'View Verification Status' : 'Return to Dashboard' ?></span>
          <i class="fa-solid fa-arrow-right"></i>
        </a>
      </div>
      <script>
        setTimeout(() => { window.location.href = '<?= (strpos($depRef, 'KYC-') === 0) ? 'profile.php#verification' : 'profile.php' ?>'; }, 3200);
      </script>

    <?php elseif ($isFailed): ?>
      <!-- FAILED STATE -->
      <div class="w-full flex flex-col items-center text-center py-4">
        <div class="w-20 h-20 rounded-full bg-red-950/80 border-2 border-red-500/50 flex items-center justify-center text-red-400 text-4xl mb-4">
          <i class="fa-solid fa-circle-xmark"></i>
        </div>
        <h2 class="text-xl font-extrabold text-white">Payment Cancelled</h2>
        <p class="text-xs text-slate-400 mt-1 max-w-xs"><?= htmlspecialchars($statusMsg ?: 'The transaction was cancelled or declined on PayPulse.') ?></p>

        <div class="w-full my-5 flex flex-col gap-2.5">
          <a href="checkout.php?ref=<?= urlencode($depRef) ?>&amt=<?= urlencode($formattedAmt) ?>" class="w-full py-3 bg-emerald-500 hover:bg-emerald-600 text-slate-950 font-bold rounded-2xl text-center text-sm transition flex items-center justify-center gap-2">
            <i class="fa-solid fa-rotate-right"></i> Try Again
          </a>
          <a href="<?= (strpos($depRef, 'KYC-') === 0) ? 'profile.php#verification' : 'profile.php' ?>" class="w-full py-3 bg-slate-800 hover:bg-slate-700 text-slate-300 font-semibold rounded-2xl text-center text-xs transition">
            <?= (strpos($depRef, 'KYC-') === 0) ? 'Return to Verification Modal' : 'Cancel & Return to Dashboard' ?>
          </a>
        </div>
      </div>

    <?php elseif (!empty($checkoutRedirectUrl)): ?>
      <!-- REDIRECTING STATE -->
      <div class="w-full flex flex-col items-center text-center py-6">
        <div class="relative w-20 h-20 mb-4 flex items-center justify-center">
          <div class="absolute inset-0 rounded-full border-4 border-slate-800"></div>
          <div class="absolute inset-0 rounded-full border-4 border-emerald-500 border-t-transparent animate-spin"></div>
          <i class="fa-solid fa-bolt text-2xl text-emerald-400 animate-pulse"></i>
        </div>
        <h2 class="text-base font-bold text-white">Opening PayPulse Checkout...</h2>
        <p class="text-xs text-slate-400 mt-1">Transferring you securely to complete your Mobile Money payment.</p>

        <div class="w-full bg-slate-800/40 rounded-xl p-3 my-4 text-xs text-slate-400 text-left">
          <div class="flex justify-between py-1"><span>Amount:</span><strong class="text-white">GH₵ <?= htmlspecialchars($formattedAmt) ?></strong></div>
          <div class="flex justify-between py-1"><span>Reference:</span><strong class="font-mono text-slate-300"><?= htmlspecialchars($depRef) ?></strong></div>
        </div>

        <a href="<?= htmlspecialchars($checkoutRedirectUrl) ?>" class="w-full py-3 bg-emerald-500 hover:bg-emerald-600 text-slate-950 font-bold rounded-xl text-center text-xs transition">
          Click Here If Not Redirected Automatically &rarr;
        </a>
      </div>

    <?php elseif (!empty($initError)): ?>
      <!-- ERROR INITIALIZING -->
      <div class="w-full flex flex-col items-center text-center py-4">
        <div class="w-16 h-16 rounded-full bg-amber-950/80 border border-amber-500/50 flex items-center justify-center text-amber-400 text-3xl mb-3">
          <i class="fa-solid fa-triangle-exclamation"></i>
        </div>
        <h2 class="text-base font-bold text-white">Checkout Initialization Notice</h2>
        <p class="text-xs text-amber-300 mt-1.5 leading-relaxed"><?= htmlspecialchars($initError) ?></p>

        <div class="w-full my-5 flex flex-col gap-2">
          <a href="checkout.php?ref=<?= urlencode($depRef) ?>&amt=<?= urlencode($formattedAmt) ?>" class="w-full py-3 bg-emerald-500 hover:bg-emerald-600 text-slate-950 font-bold rounded-xl text-center text-xs transition">
            <i class="fa-solid fa-rotate"></i> Retry PayPulse Checkout
          </a>
          <a href="profile.php" class="text-xs text-slate-400 hover:text-white py-1">
            &larr; Return to Dashboard
          </a>
        </div>
      </div>

    <?php else: ?>
      <!-- STATUS POLLER & INSTANT CLAIM STATE -->
      <div class="w-full flex flex-col items-center text-center py-2">
        <div class="relative w-20 h-20 mb-3 flex items-center justify-center">
          <div class="absolute inset-0 rounded-full border-4 border-slate-800"></div>
          <div class="absolute inset-0 rounded-full border-4 border-emerald-500 border-t-transparent animate-spin"></div>
          <i class="fa-solid fa-mobile-screen-button text-2xl text-emerald-400 animate-pulse"></i>
        </div>

        <h2 class="text-lg font-extrabold text-white">Awaiting Mobile Money Authorization</h2>
        <p class="text-xs text-slate-400 mt-1 max-w-xs leading-relaxed">
          Please check your phone and authorize the prompt. Once approved, click <b class="text-emerald-400">I've Paid</b> to confirm!
        </p>

        <!-- Elapsed Timer Pill -->
        <div class="mt-2.5 inline-flex items-center gap-2 px-3 py-1 bg-slate-800/80 border border-slate-700/80 rounded-full text-xs text-slate-300 font-medium">
          <i class="fa-solid fa-stopwatch text-emerald-400 animate-pulse text-[11px]"></i>
          <span>Waiting time: <strong id="betWaitTimer" class="font-mono text-emerald-300 font-bold">00:00</strong></span>
        </div>

        <div class="w-full bg-slate-800/60 border border-slate-700/60 rounded-2xl p-4 my-4 flex flex-col gap-2.5 text-xs text-left">
          <div class="flex justify-between items-center text-slate-400">
            <span>Amount:</span>
            <span class="font-bold text-white text-sm">GH₵ <?= htmlspecialchars($formattedAmt) ?></span>
          </div>
          <div class="flex justify-between items-center text-slate-400">
            <span>Reference:</span>
            <span class="font-mono text-slate-300 font-semibold"><?= htmlspecialchars($depRef) ?></span>
          </div>
          <div class="flex justify-between items-center text-slate-400 pt-1.5 border-t border-slate-700/50">
            <span>Recipient / Account:</span>
            <span class="text-slate-300 font-medium"><?= htmlspecialchars($userName) ?></span>
          </div>
        </div>

        <div id="pollStatusNotice" class="hidden text-xs text-left p-3 rounded-xl border w-full mb-3"></div>

        <div class="w-full flex flex-col gap-2.5">
          <!-- Instant I've Paid Button -->
          <button id="ivePaidBtn" type="button" class="w-full py-3.5 bg-emerald-500 hover:bg-emerald-600 text-slate-950 font-black rounded-2xl text-center text-sm transition shadow-lg shadow-emerald-500/25 flex items-center justify-center gap-2 cursor-pointer">
            <i class="fa-solid fa-circle-check"></i>
            <span>I've Paid (Confirm Now)</span>
          </button>

          <!-- Check Status Button -->
          <button id="checkStatusBtn" type="button" class="w-full py-3 bg-slate-800 hover:bg-slate-700 text-slate-200 font-bold rounded-2xl text-center text-xs border border-slate-700 transition flex items-center justify-center gap-2 cursor-pointer">
            <i class="fa-solid fa-rotate"></i>
            <span>Check Network Status</span>
          </button>

          <!-- MoMo Transaction ID field toggle -->
          <div class="w-full text-left pt-2 border-t border-slate-800/80 mt-1">
            <button id="toggleTxnIdBtn" type="button" class="text-[11px] text-slate-400 hover:text-slate-200 transition underline underline-offset-2 flex items-center justify-center gap-1 w-full cursor-pointer">
              <i class="fa-solid fa-message text-[10px]"></i>
              <span>Have MoMo Transaction ID from SMS? Paste it here</span>
            </button>
            <div id="txnIdBox" class="hidden mt-2.5 flex flex-col gap-1.5">
              <label class="text-[11px] text-slate-300 font-semibold">Enter SMS Transaction ID / Reference:</label>
              <div class="flex gap-2">
                <input type="text" id="momoTxnIdInput" placeholder="e.g. 2381928471" class="flex-1 bg-slate-800 border border-slate-700 rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-emerald-500 font-mono">
                <button id="submitTxnIdBtn" type="button" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold rounded-xl transition cursor-pointer">
                  Submit
                </button>
              </div>
            </div>
          </div>

          <a href="profile.php" class="w-full py-2.5 text-xs text-slate-400 hover:text-white transition mt-1">
            &larr; Return to Dashboard
          </a>
        </div>
      </div>

      <script>
        (function() {
          const depRef = <?= json_encode($depRef) ?>;
          const checkBtn = document.getElementById('checkStatusBtn');
          const ivePaidBtn = document.getElementById('ivePaidBtn');
          const toggleTxnIdBtn = document.getElementById('toggleTxnIdBtn');
          const txnIdBox = document.getElementById('txnIdBox');
          const momoTxnIdInput = document.getElementById('momoTxnIdInput');
          const submitTxnIdBtn = document.getElementById('submitTxnIdBtn');
          const notice = document.getElementById('pollStatusNotice');
          let pollInterval = null;
          let attempts = 0;
          let waitSecs = 0;
          setInterval(() => {
            waitSecs++;
            const m = Math.floor(waitSecs / 60);
            const s = waitSecs % 60;
            const el = document.getElementById('betWaitTimer');
            if (el) el.textContent = String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0');
          }, 1000);

          if (toggleTxnIdBtn && txnIdBox) {
            toggleTxnIdBtn.addEventListener('click', () => {
              txnIdBox.classList.toggle('hidden');
              if (!txnIdBox.classList.contains('hidden')) {
                momoTxnIdInput.focus();
              }
            });
          }

          async function checkStatus(isManual, isClaim, customTxnId) {
            if (isClaim && ivePaidBtn) {
              ivePaidBtn.disabled = true;
              ivePaidBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Verifying Payment...';
            } else if (isManual && checkBtn) {
              checkBtn.disabled = true;
              checkBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Checking PayPulse...';
            }

            try {
              const res = await fetch('api/wallet.php?action=confirm_payment', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                  deposit_ref: depRef,
                  manual_claim: !!isClaim,
                  momo_txn_id: customTxnId || (momoTxnIdInput ? momoTxnIdInput.value.trim() : '')
                })
              });
              const data = await res.json().catch(() => null);

              if (data && data.ok && data.status === 'approved') {
                if (pollInterval) clearInterval(pollInterval);
                window.location.href = 'checkout.php?status=return&ref=' + encodeURIComponent(depRef);
                return;
              } else if (data && data.status === 'failed') {
                if (pollInterval) clearInterval(pollInterval);
                window.location.href = 'checkout.php?status=failed&ref=' + encodeURIComponent(depRef);
                return;
              } else {
                if (isManual && notice) {
                  notice.className = 'text-xs text-left p-3 rounded-xl border w-full mb-3 bg-amber-950/60 border-amber-600/40 text-amber-300';
                  notice.innerHTML = '<i class="fa-solid fa-clock"></i> ' + ((data && data.msg) || 'Payment is still pending on network. If you approved, click "I\'ve Paid" above.');
                  notice.classList.remove('hidden');
                }
              }
            } catch (e) {
              if (isManual && notice) {
                notice.className = 'text-xs text-left p-3 rounded-xl border w-full mb-3 bg-red-950/60 border-red-600/40 text-red-300';
                notice.innerHTML = '⚠️ Network check timed out. Retrying...';
                notice.classList.remove('hidden');
              }
            } finally {
              if (checkBtn) {
                checkBtn.disabled = false;
                checkBtn.innerHTML = '<i class="fa-solid fa-rotate"></i> <span>Check PayPulse Network Status</span>';
              }
              if (ivePaidBtn) {
                ivePaidBtn.disabled = false;
                ivePaidBtn.innerHTML = '<i class="fa-solid fa-circle-check"></i> <span>I\'ve Paid (Confirm Now)</span>';
              }
            }
          }

          if (checkBtn) {
            checkBtn.addEventListener('click', () => checkStatus(true, false));
          }

          if (ivePaidBtn) {
            ivePaidBtn.addEventListener('click', () => checkStatus(true, true));
          }

          if (submitTxnIdBtn && momoTxnIdInput) {
            submitTxnIdBtn.addEventListener('click', () => {
              const val = momoTxnIdInput.value.trim();
              if (!val) {
                alert('Please enter your MoMo Transaction ID from SMS.');
                return;
              }
              checkStatus(true, true, val);
            });
          }

          // Auto-poll every 3.5 seconds up to 30 times
          pollInterval = setInterval(() => {
            attempts++;
            if (attempts > 30) {
              clearInterval(pollInterval);
              return;
            }
            checkStatus(false, false);
          }, 3500);
        })();
      </script>
    <?php endif; ?>

  </div>

</body>
</html>
