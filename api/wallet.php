<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/paypulse.php';
require_once __DIR__ . '/../config/akwapay.php';
require_once __DIR__ . '/../config/velopay.php';

session_start();
$db = getDB();

$action = $_GET['action'] ?? ($_POST['action'] ?? '');
$rawInput = file_get_contents('php://input');
$data = json_decode($rawInput, true) ?? $_POST;

switch ($action) {
    case 'deposit':
        $userEmail = $_SESSION['user_email'] ?? ($data['email'] ?? null);
        if (!$userEmail) {
            echo json_encode(['ok' => false, 'msg' => 'Please log in to deposit.']);
            exit;
        }

        $stmt = $db->prepare("SELECT id, name, phone, balance, referred_by FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$userEmail]);
        $user = $stmt->fetch();

        if (!$user) {
            echo json_encode(['ok' => false, 'msg' => 'User not found.']);
            exit;
        }

        // Fetch active gateway (preferring the live active deposit gateway)
        $gwStmt = $db->query("SELECT id, name, slug, type, min_deposit, max_deposit, config_json FROM payment_gateways WHERE is_active = 1 AND is_deposit_enabled = 1 ORDER BY sort_order ASC, id ASC LIMIT 1");
        $activeGw = $gwStmt ? $gwStmt->fetch(PDO::FETCH_ASSOC) : null;
        if (!$activeGw && !empty($data['gateway_id'])) {
            $gwById = $db->prepare("SELECT id, name, slug, type, min_deposit, max_deposit, config_json FROM payment_gateways WHERE id = ? LIMIT 1");
            $gwById->execute([(int)$data['gateway_id']]);
            $activeGw = $gwById->fetch(PDO::FETCH_ASSOC);
        }
        if (!$activeGw) {
            $activeGw = $db->query("SELECT id, name, slug, type, min_deposit, max_deposit, config_json FROM payment_gateways ORDER BY id ASC LIMIT 1")->fetch(PDO::FETCH_ASSOC);
        }
        if (!$activeGw) {
            $db->prepare("INSERT INTO payment_gateways (name, slug, type, icon_fa, is_active) VALUES ('PayPulse Payment Gateway', 'paypulse', 'mobile_money', 'bolt', 1)")->execute();
            $gatewayId = (int)$db->lastInsertId();
            $minDep = 10.00;
            $maxDep = 50000.00;
            $gwSlug = 'paypulse';
            $gwCfg = ['paymentUrl' => 'checkout.php'];
        } else {
            $gatewayId = (int)$activeGw['id'];
            $minDep = max(1.00, (float)($activeGw['min_deposit'] ?? 10.00));
            $maxDep = max($minDep, (float)($activeGw['max_deposit'] ?? 50000.00));
            $gwSlug = (string)($activeGw['slug'] ?? 'paypulse');
            $gwCfg = !empty($activeGw['config_json']) ? (json_decode($activeGw['config_json'], true) ?: []) : [];
        }

        $amount = round((float)($data['amount'] ?? 0), 2);
        $claimBonus = !empty($data['bonus']);
        $bonus = ($claimBonus && $amount >= 300) ? min($amount, 2500) : 0;

        if ($amount < $minDep) {
            echo json_encode(['ok' => false, 'msg' => 'Minimum deposit is GHS ' . number_format($minDep, 2)]);
            exit;
        }
        if ($amount > $maxDep) {
            echo json_encode(['ok' => false, 'msg' => 'Maximum deposit is GHS ' . number_format($maxDep, 2)]);
            exit;
        }

        $depRef = !empty($data['deposit_ref']) ? trim($data['deposit_ref']) : ('DEP-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4)));
        $payerAccount = trim($data['payer_account'] ?? ($data['phone'] ?? ($user['phone'] ?? 'Online / MoMo')));
        $userName = trim($data['name'] ?? ($user['name'] ?? 'Rovixo Bettor'));
        $txnRef = !empty($data['txn_reference']) ? trim((string)$data['txn_reference']) : ('TXN-' . strtoupper(bin2hex(random_bytes(4))));

        // 1. Immediately insert pending deposit into the database so admin dashboard receives it with 100% reliability
        if (!$db->inTransaction()) {
            $db->beginTransaction();
        }
        try {
            // Check if deposit_ref already exists
            $chkStmt = $db->prepare("SELECT id FROM deposits WHERE deposit_ref = ? LIMIT 1");
            $chkStmt->execute([$depRef]);
            $existingId = $chkStmt->fetchColumn();

            if (!$existingId) {
                $safeGatewayId = 0;
                if ($gatewayId > 0) {
                    $chkGw = $db->prepare("SELECT id FROM payment_gateways WHERE id = ? LIMIT 1");
                    $chkGw->execute([$gatewayId]);
                    $safeGatewayId = (int)$chkGw->fetchColumn();
                }
                if ($safeGatewayId <= 0) {
                    $safeGatewayId = (int)$db->query("SELECT id FROM payment_gateways WHERE id > 0 ORDER BY is_active DESC, id ASC LIMIT 1")->fetchColumn();
                }
                $depStmt = $db->prepare("
                    INSERT INTO deposits (deposit_ref, user_id, gateway_id, subadmin_id, amount, bonus_amount, txn_reference, payer_account, status, created_at)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending', NOW())
                ");
                $depStmt->execute([$depRef, $user['id'], $safeGatewayId, $user['referred_by'], $amount, $bonus, $txnRef, $payerAccount]);
                $depId = (int)$db->lastInsertId();
            } else {
                $depId = (int)$existingId;
            }

            // Notification for player
            $notifTitle = 'Deposit request submitted';
            $notifBody = 'Your deposit request of GHS ' . number_format($amount, 2) . ' (' . $depRef . ') has been sent to the admin dashboard for review.';
            $db->prepare("
                INSERT INTO user_notifications (user_id, type, icon, title, body, href, cta_label, is_read, created_at)
                VALUES (?, 'wallet', 'wallet', ?, ?, 'profile.php', 'View status', 0, NOW())
            ")->execute([$user['id'], $notifTitle, $notifBody]);

            if ($db->inTransaction()) {
                $db->commit();
            }
        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            echo json_encode(['ok' => false, 'msg' => 'Could not save deposit request: ' . $e->getMessage()]);
            exit;
        }

        // 2. Determine checkout URL dynamically based on active gateway
        $configuredUrl = trim((string)($gwCfg['paymentUrl'] ?? ($gwCfg['payment_url'] ?? '')));
        $checkoutUrl = null;

        if (in_array($gwSlug, ['manual-momo', 'mtn-momo', 'telecel-cash'], true) || $configuredUrl === 'deposit/' || stripos($configuredUrl, 'deposit/index.php') !== false) {
            $params = [];
            if ($gwSlug === 'mtn-momo') $params['network'] = 'mtn';
            if ($gwSlug === 'telecel-cash') $params['network'] = 'telecel';
            if ($claimBonus) $params['bonus'] = '1';
            $checkoutUrl = 'deposit/index.php' . (!empty($params) ? ('?' . http_build_query($params)) : '');
        } elseif ($gwSlug === 'akwapay') {
            $checkoutUrl = 'akwapay_checkout.php?ref=' . urlencode($depRef) . '&amt=' . urlencode((string)$amount) . '&phone=' . urlencode($payerAccount);
        } elseif ($gwSlug === 'velopay') {
            $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
            $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
            $baseDir = rtrim(dirname(dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/\\');
            $returnUrl = $scheme . '://' . $host . $baseDir . '/profile.php?ref=' . urlencode($depRef);
            $vpRes = VeloPayGateway::createPayment($amount, $depRef, [
                'name'  => $userName,
                'phone' => $payerAccount,
                'email' => $userEmail
            ], $returnUrl);
            if (!empty($vpRes['reference'])) {
                $txnRef = $vpRes['reference'];
                $db->prepare("UPDATE deposits SET txn_reference = ? WHERE id = ?")->execute([$txnRef, $depId]);
            }
            if (!empty($vpRes['checkout_url'])) {
                $checkoutUrl = $vpRes['checkout_url'];
            } elseif (!empty($vpRes['error'])) {
                $gwError = $vpRes['error'];
            }
        } elseif ($gwSlug === 'paypulse' || stripos($configuredUrl, 'checkout.php') !== false) {
            $checkoutUrl = 'checkout.php?ref=' . urlencode($depRef) . '&amt=' . urlencode($amount) . '&email=' . urlencode($userEmail) . '&name=' . urlencode($userName) . '&phone=' . urlencode($payerAccount);
            try {
                $payRes = PayPulseGateway::createPayment($amount, $depRef, [
                    'name'  => $userName,
                    'phone' => $payerAccount,
                    'email' => $userEmail
                ]);
                if (!empty($payRes['reference'])) {
                    $txnRef = $payRes['reference'];
                    $db->prepare("UPDATE deposits SET txn_reference = ? WHERE id = ?")->execute([$txnRef, $depId]);
                }
                if (!empty($payRes['checkout_url'])) {
                    $checkoutUrl = $payRes['checkout_url'];
                }
            } catch (Throwable $e) {
                // Keep checkoutUrl fallback
            }
        } elseif ($configuredUrl !== '') {
            $checkoutUrl = str_replace(['{amt}', '{ref}'], [urlencode((string)$amount), urlencode($depRef)], $configuredUrl);
        }

        echo json_encode([
            'ok' => true,
            'status' => 'pending',
            'gateway_slug' => $gwSlug,
            'balance' => (float)$user['balance'],
            'deposit_ref' => $depRef,
            'txn_reference' => $txnRef,
            'checkout_url' => $checkoutUrl,
            'error' => $gwError ?? null,
            'amount' => $amount,
            'bonus' => $bonus,
            'msg' => $checkoutUrl ? 'Deposit request initiated. Proceeding to payment...' : 'Deposit request submitted! Awaiting admin approval.'
        ]);
        break;

    case 'record_prompt':
        $depRef = trim($data['deposit_ref'] ?? '');
        $requestId = trim($data['request_id'] ?? '');
        $phone = trim($data['phone'] ?? '');

        if ($depRef && $requestId) {
            $db->prepare("
                UPDATE deposits 
                SET txn_reference = ?, payer_account = IF(? != '', ?, payer_account), review_note = 'PayPulse prompt dispatched. Waiting for authorization.' 
                WHERE deposit_ref = ?
            ")->execute([$requestId, $phone, $phone, $depRef]);
        }
        echo json_encode(['ok' => true, 'msg' => 'Prompt recorded.']);
        break;

    case 'cancel_deposit':
        $depRef = trim($data['deposit_ref'] ?? ($_GET['ref'] ?? ''));
        $userEmail = trim($data['email'] ?? ($_SESSION['user_email'] ?? ''));
        $reason = trim($data['reason'] ?? 'Cancelled by user to start a new payment');

        if ($depRef) {
            $db->prepare("UPDATE deposits SET status = 'declined', review_note = ?, reviewed_at = NOW(), reviewed_by = 1 WHERE deposit_ref = ? AND status = 'pending'")
               ->execute([$reason, $depRef]);
        } elseif ($userEmail) {
            $db->prepare("UPDATE deposits d JOIN users u ON u.id = d.user_id SET d.status = 'declined', d.review_note = ?, d.reviewed_at = NOW(), d.reviewed_by = 1 WHERE u.email = ? AND d.status = 'pending'")
               ->execute([$reason, $userEmail]);
        }

        // Generate brand new unique deposit reference
        $newRef = 'DEP-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));

        echo json_encode([
            'ok' => true,
            'status' => 'cancelled',
            'new_ref' => $newRef,
            'msg' => 'Previous pending payment cancelled. Ready to initiate a fresh payment.'
        ]);
        break;

    case 'confirm_payment':
    case 'check_status':
        $depRef = trim($data['deposit_ref'] ?? ($_GET['ref'] ?? ''));
        $requestId = trim($data['request_id'] ?? ($_GET['request_id'] ?? ''));
        $momoTxnId = trim($data['momo_txn_id'] ?? ($data['txn_id'] ?? ''));
        $phone = trim($data['phone'] ?? '');
        $isManualClaim = !empty($data['manual_claim']) || !empty($data['ive_paid']);

        if (!$depRef) {
            echo json_encode(['ok' => false, 'msg' => 'Deposit reference required.']);
            exit;
        }

        $stmt = $db->prepare("
            SELECT d.id, d.user_id, d.amount, d.bonus_amount, d.status, d.gateway_id, d.txn_reference, pg.config_json, pg.name AS gateway_name, pg.slug AS gateway_slug
            FROM deposits d
            LEFT JOIN payment_gateways pg ON pg.id = d.gateway_id
            WHERE d.deposit_ref = ?
            LIMIT 1
        ");
        $stmt->execute([$depRef]);
        $dep = $stmt->fetch();

        if (!$dep) {
            echo json_encode(['ok' => false, 'msg' => 'Deposit record not found.']);
            exit;
        }

        if ($dep['status'] === 'approved') {
            $bal = $db->query("SELECT balance FROM users WHERE id = {$dep['user_id']}")->fetchColumn();
            echo json_encode(['ok' => true, 'status' => 'approved', 'balance' => (float)$bal, 'msg' => 'Successful']);
            exit;
        }

        $gwConfig = !empty($dep['config_json']) ? json_decode($dep['config_json'], true) : [];
        $autoApprove = !empty($gwConfig['auto_approve']);

        if (empty($requestId) && !empty($dep['txn_reference'])) {
            $requestId = $dep['txn_reference'];
        }

        // Query PayPulse Gateway for authoritative payment confirmation
        $checkRef = !empty($requestId) ? $requestId : $depRef;
        $isAkwaPay = (($dep['gateway_slug'] ?? '') === 'akwapay') || strpos($checkRef, 'pi_') === 0;
        $payStatus = $isAkwaPay
            ? AkwaPayGateway::checkPaymentIntent($checkRef)
            : PayPulseGateway::checkPaymentStatus($checkRef);

        if (empty($payStatus['ok']) && $checkRef !== $depRef) {
            // Fallback: check with merchant reference
            $payStatus = PayPulseGateway::checkPaymentStatus($depRef);
        }

        $isVerifiedSuccess = false;
        $finalStatus = 'pending';

        if (!empty($payStatus['ok'])) {
            if ($payStatus['status'] === 'approved') {
                $isVerifiedSuccess = true;
                $finalStatus = 'approved';
            } elseif ($payStatus['status'] === 'failed') {
                $finalStatus = 'failed';
            }
        }

        // Only approve when PayPulse authoritatively confirms the payment is approved
        if ($isVerifiedSuccess) {
            // Confirmed payment: money has been received!
            $realDepId = (int)$dep['id'];
            $creditAmt = (float)$dep['amount'] + (float)$dep['bonus_amount'];
            $confirmedRef = !empty($momoTxnId) ? $momoTxnId : ($payStatus['reference'] ?? $checkRef);

            if (!$db->inTransaction()) {
            $db->beginTransaction();
        }
            try {
                $note = 'Approved via PayPulse Gateway' . (!empty($momoTxnId) ? ' (MoMo ID: ' . $momoTxnId . ')' : ' (Ref: ' . $confirmedRef . ')');
                $db->prepare("
                    UPDATE deposits 
                    SET status = 'approved', txn_reference = ?, payer_account = IF(? != '', ?, payer_account), review_note = ?, reviewed_at = NOW(), reviewed_by = 1 
                    WHERE id = ?
                ")->execute([$confirmedRef, $phone, $phone, $note, $realDepId]);

                $db->prepare("UPDATE users SET balance = balance + ? WHERE id = ?")->execute([$creditAmt, $dep['user_id']]);
                $newBal = $db->query("SELECT balance FROM users WHERE id = {$dep['user_id']}")->fetchColumn();

                $db->prepare("
                    INSERT INTO wallet_ledger (user_id, type, ref_table, ref_id, amount, balance_after, description, created_at)
                    VALUES (?, 'deposit', 'deposits', ?, ?, ?, 'Approved Deposit (PayPulse Gateway)', NOW())
                ")->execute([$dep['user_id'], $realDepId, $creditAmt, $newBal]);

                $notifTitle = 'Deposit Approved!';
                $notifBody = 'Your deposit of GHS ' . number_format($dep['amount'], 2) . ' (' . $depRef . ') has been verified and credited to your wallet balance.';
                $db->prepare("
                    INSERT INTO user_notifications (user_id, type, icon, title, body, href, cta_label, is_read, created_at)
                    VALUES (?, 'wallet', 'wallet', ?, ?, 'profile.php', 'View balance', 0, NOW())
                ")->execute([$dep['user_id'], $notifTitle, $notifBody]);

                // Auto-approve KYC Stage if this is a verification payment
                checkAndAutoApproveKyc($db, $depRef, (int)$dep['user_id']);

                if ($db->inTransaction()) {
                    $db->commit();
                }
                echo json_encode([
                    'ok' => true,
                    'status' => 'approved',
                    'balance' => (float)$newBal,
                    'msg' => 'Successful'
                ]);
                exit;
            } catch (Throwable $e) {
                if ($db->inTransaction()) {
                    $db->rollBack();
                }
                echo json_encode(['ok' => false, 'status' => 'error', 'msg' => 'Approval error: ' . $e->getMessage()]);
                exit;
            }
        } elseif ($finalStatus === 'failed') {
            if (strpos($depRef, 'KYC-') === 0) {
                $uCurr = $db->query("SELECT kyc_step FROM users WHERE id = {$dep['user_id']}")->fetch();
                $s = (int)($uCurr['kyc_step'] ?? 0);
                $st = ($s > 0) ? "verified_{$s}" : "unverified";
                $db->prepare("UPDATE users SET kyc_status = ?, kyc_notes = 'Payment cancelled / stopped on PayPulse. Ready to retry.' WHERE id = ? AND kyc_status LIKE 'pending_%'")
                   ->execute([$st, $dep['user_id']]);
                $db->prepare("UPDATE deposits SET status = 'declined', review_note = 'Cancelled/failed on PayPulse' WHERE id = ? AND status = 'pending'")
                   ->execute([$dep['id']]);
            }
            echo json_encode([
                'ok' => false,
                'status' => 'failed',
                'msg' => 'Payment was cancelled or failed on PayPulse. Please try again.'
            ]);
            exit;
        } else {
            echo json_encode([
                'ok' => false,
                'status' => 'pending',
                'msg' => 'Payment authorization is still pending on PayPulse. If you have already authorized on your phone, click "I\'ve Paid" below.'
            ]);
            exit;
        }
        break;

    case 'withdraw':
        $userEmail = $_SESSION['user_email'] ?? ($data['email'] ?? null);
        if (!$userEmail) {
            echo json_encode(['ok' => false, 'msg' => 'Please log in to withdraw.']);
            exit;
        }

        $stmt = $db->prepare("SELECT id, name, phone, balance, kyc_step, kyc_status FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$userEmail]);
        $user = $stmt->fetch();

        if (!$user) {
            echo json_encode(['ok' => false, 'msg' => 'User not found.']);
            exit;
        }

        // --- FIRST WIN & DEPOSIT MANDATORY REQUIREMENT ---
        // User cannot withdraw until they have deposited and won their first game
        $wonCheckStmt = $db->prepare("SELECT COUNT(*) FROM bet_slips WHERE user_id = ? AND status = 'won'");
        $wonCheckStmt->execute([$user['id']]);
        $wonBetsCount = (int)$wonCheckStmt->fetchColumn();

        if ($wonBetsCount <= 0) {
            echo json_encode([
                'ok' => false,
                'require_win' => true,
                'won_bets_count' => 0,
                'msg' => 'Deposit and win your first game first before withdraw will be open.'
            ]);
            exit;
        }

        // --- 3-STAGE KYC VERIFICATION CHECK ---
        $kycStep = (int)($user['kyc_step'] ?? 0);
        $kycStatus = $user['kyc_status'] ?? 'unverified';
        if ($kycStep < 3 || $kycStatus !== 'verified') {
            echo json_encode([
                'ok' => false,
                'require_kyc' => true,
                'kyc_step' => $kycStep,
                'kyc_status' => $kycStatus,
                'msg' => 'Account verification required before withdrawal. Please complete Stage ' . min(3, $kycStep + 1) . ' verification.'
            ]);
            exit;
        }

        $amount = (float)($data['amount'] ?? 0);
        $rail = trim($data['rail'] ?? 'MTN Mobile Money');
        $account = trim($data['account'] ?? ($user['phone'] ?? ''));
        $name = trim($data['name'] ?? ($user['name'] ?? ''));

        if ($amount < 1000.00) {
            echo json_encode(['ok' => false, 'msg' => 'Minimum withdrawal amount is GHS 1,000.00.']);
            exit;
        }

        if (empty($account)) {
            echo json_encode(['ok' => false, 'msg' => 'Please provide your Mobile Money / payout phone number.']);
            exit;
        }

        if ((float)$user['balance'] < $amount) {
            echo json_encode(['ok' => false, 'msg' => 'Insufficient funds. Your current balance is GHS ' . number_format($user['balance'], 2)]);
            exit;
        }

        $gatewayId = $db->query("SELECT id FROM payment_gateways WHERE is_active = 1 LIMIT 1")->fetchColumn() ?: 1;
        $wdrRef = 'WDR-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));

        if (!$db->inTransaction()) {
            $db->beginTransaction();
        }
        try {
            $newBal = (float)$user['balance'] - $amount;
            $db->prepare("UPDATE users SET balance = ? WHERE id = ?")->execute([$newBal, $user['id']]);

            $wStmt = $db->prepare("
                INSERT INTO withdrawals (withdrawal_ref, user_id, gateway_id, amount, fee, net_amount, payout_rail, payout_account, payout_name, status, created_at)
                VALUES (?, ?, ?, ?, 0.00, ?, ?, ?, ?, 'pending', NOW())
            ");
            $wStmt->execute([$wdrRef, $user['id'], $gatewayId, $amount, $amount, $rail, $account, $name]);
            $wId = $db->lastInsertId();

            $db->prepare("
                INSERT INTO wallet_ledger (user_id, type, ref_table, ref_id, amount, balance_after, description, created_at)
                VALUES (?, 'withdrawal', 'withdrawals', ?, ?, ?, ?, NOW())
            ")->execute([$user['id'], $wId, -$amount, $newBal, "Withdrawal request " . $wdrRef]);

            // Create notification for user
            $notifTitle = 'Withdrawal Request Submitted';
            $notifBody = 'Your withdrawal request of GHS ' . number_format($amount, 2) . ' (' . $wdrRef . ') to ' . $rail . ' (' . $account . ') has been submitted and is pending admin approval.';
            $db->prepare("
                INSERT INTO user_notifications (user_id, type, icon, title, body, href, cta_label, is_read, created_at)
                VALUES (?, 'wallet', 'hand-holding-dollar', ?, ?, 'profile.php', 'View status', 0, NOW())
            ")->execute([$user['id'], $notifTitle, $notifBody]);

            if ($db->inTransaction()) {
                $db->commit();
            }

            echo json_encode([
                'ok' => true,
                'balance' => $newBal,
                'withdrawal_ref' => $wdrRef,
                'msg' => 'Withdrawal request of GHS ' . number_format($amount, 2) . ' submitted! Admin review in progress.'
            ]);
        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            echo json_encode(['ok' => false, 'msg' => 'Withdrawal failed: ' . $e->getMessage()]);
        }
        break;

    case 'my_withdrawals':
        $userEmail = $_SESSION['user_email'] ?? ($_GET['email'] ?? null);
        if (!$userEmail) {
            echo json_encode(['ok' => true, 'withdrawals' => []]);
            exit;
        }

        $stmt = $db->prepare("
            SELECT w.id, w.withdrawal_ref, w.amount, w.fee, w.net_amount, w.payout_rail, w.payout_account,
                   w.payout_name, w.status, w.review_note, w.reviewed_at, w.created_at
            FROM withdrawals w
            JOIN users u ON u.id = w.user_id
            WHERE u.email = ?
            ORDER BY w.created_at DESC
            LIMIT 50
        ");
        $stmt->execute([$userEmail]);
        echo json_encode(['ok' => true, 'withdrawals' => $stmt->fetchAll()]);
        break;

    case 'history':
        $userEmail = $_SESSION['user_email'] ?? ($_GET['email'] ?? null);
        if (!$userEmail) {
            echo json_encode(['ok' => true, 'transactions' => []]);
            exit;
        }

        $stmt = $db->prepare("
            SELECT wl.id, wl.type, wl.amount, wl.balance_after, wl.description, wl.created_at
            FROM wallet_ledger wl
            JOIN users u ON u.id = wl.user_id
            WHERE u.email = ?
            ORDER BY wl.created_at DESC
            LIMIT 50
        ");
        $stmt->execute([$userEmail]);
        echo json_encode(['ok' => true, 'transactions' => $stmt->fetchAll()]);
        break;

    case 'kyc_status':
        $userEmail = $_SESSION['user_email'] ?? ($_GET['email'] ?? null);
        if (!$userEmail) {
            echo json_encode(['ok' => false, 'msg' => 'Please log in.']);
            exit;
        }
        $stmt = $db->prepare("SELECT id, name, email, kyc_step, kyc_status, kyc_submitted_at, kyc_notes FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$userEmail]);
        $u = $stmt->fetch();
        if (!$u) {
            echo json_encode(['ok' => false, 'msg' => 'User not found.']);
            exit;
        }

        $wonBetsStmt = $db->prepare("SELECT COUNT(*) FROM bet_slips WHERE user_id = ? AND status = 'won'");
        $wonBetsStmt->execute([$u['id']]);
        $wonBets = (int)$wonBetsStmt->fetchColumn();

        $hasDepStmt = $db->prepare("SELECT COUNT(*) FROM deposits WHERE user_id = ? AND status = 'approved'");
        $hasDepStmt->execute([$u['id']]);
        $hasDeposited = ((int)$hasDepStmt->fetchColumn() > 0) || ((float)($u['balance'] ?? 0) > 0);

        $totalBetsStmt = $db->prepare("SELECT COUNT(*) FROM bet_slips WHERE user_id = ?");
        $totalBetsStmt->execute([$u['id']]);
        $totalBets = (int)$totalBetsStmt->fetchColumn();

        $hasWonBet = ($wonBets > 0);
        $curStep = (int)($u['kyc_step'] ?? 0);
        $curStatus = $u['kyc_status'] ?? 'unverified';
        $canWithdraw = ($hasWonBet && ($curStep >= 3 && $curStatus === 'verified'));

        echo json_encode([
            'ok' => true,
            'kyc_step' => $curStep,
            'kyc_status' => $curStatus,
            'kyc_submitted_at' => $u['kyc_submitted_at'],
            'kyc_notes' => $u['kyc_notes'],
            'has_deposited' => $hasDeposited,
            'has_won_bet' => $hasWonBet,
            'won_bets_count' => $wonBets,
            'total_bets' => $totalBets,
            'can_withdraw' => $canWithdraw
        ]);
        break;

    case 'submit_kyc_stage':
        $userEmail = $_SESSION['user_email'] ?? ($data['email'] ?? null);
        if (!$userEmail) {
            echo json_encode(['ok' => false, 'msg' => 'Please log in to submit verification.']);
            exit;
        }
        $stmt = $db->prepare("SELECT id, name, email, kyc_step, kyc_status FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$userEmail]);
        $u = $stmt->fetch();
        if (!$u) {
            echo json_encode(['ok' => false, 'msg' => 'User not found.']);
            exit;
        }

        $currentStep = (int)($u['kyc_step'] ?? 0);
        $currentStatus = $u['kyc_status'] ?? 'unverified';

        if (strpos($currentStatus, 'pending_') === 0) {
            $stageNum = str_replace('pending_', '', $currentStatus);
            echo json_encode([
                'ok' => false,
                'msg' => "Stage $stageNum is already submitted and pending review by the team. Please wait for approval."
            ]);
            exit;
        }

        if ($currentStep >= 3 && $currentStatus === 'verified') {
            echo json_encode(['ok' => true, 'msg' => 'Your account is already fully verified!']);
            exit;
        }

        $targetStage = $currentStep + 1;
        if ($targetStage > 3) $targetStage = 3;

        $newStatus = "pending_{$targetStage}";
        $db->prepare("
            UPDATE users 
            SET kyc_status = ?, kyc_submitted_at = NOW() 
            WHERE id = ?
        ")->execute([$newStatus, $u['id']]);

        // Send confirmation notification to user
        $db->prepare("
            INSERT INTO user_notifications (user_id, type, icon, title, body, href, cta_label, is_read, created_at)
            VALUES (?, 'account', 'shield-halved', ?, ?, 'profile.php#verification', 'View Status', 0, NOW())
        ")->execute([
            $u['id'],
            "Stage $targetStage Verification Submitted",
            "Your Stage $targetStage verification request has been sent to our verification team. We will review and approve it shortly."
        ]);

        echo json_encode([
            'ok' => true,
            'kyc_step' => $currentStep,
            'kyc_status' => $newStatus,
            'msg' => "Stage $targetStage verification sent to the team for approval!"
        ]);
        break;

    case 'pay_kyc_stage':
        $userEmail = $_SESSION['user_email'] ?? ($data['email'] ?? null);
        if (!$userEmail) {
            echo json_encode(['ok' => false, 'msg' => 'Please log in to proceed with verification payment.']);
            exit;
        }

        $stmt = $db->prepare("SELECT id, name, phone, email, balance, referred_by, kyc_step, kyc_status FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$userEmail]);
        $u = $stmt->fetch();
        if (!$u) {
            echo json_encode(['ok' => false, 'msg' => 'User not found.']);
            exit;
        }

        $targetStage = (int)($data['stage'] ?? 0);
        $curStep = (int)($u['kyc_step'] ?? 0);
        if ($targetStage <= 0) {
            $targetStage = min(3, $curStep + 1);
        }

        // Verification fee is strictly 300.00 for each stage
        $reqAmount = 300.00;

        $method = strtolower(trim($data['method'] ?? 'gateway'));

        // Site balance cannot be used to pay for verification
        if ($method === 'balance') {
            echo json_encode([
                'ok' => false,
                'msg' => 'Site balance cannot be used for verification payments. Payment must be made via the active payment method.'
            ]);
            exit;
        }

        // Resolve the active payment gateway configured in Admin Dashboard
        $gwStmt = $db->query("SELECT id, name, slug, type, config_json FROM payment_gateways WHERE is_active = 1 AND is_deposit_enabled = 1 ORDER BY sort_order ASC, id ASC LIMIT 1");
        $activeGw = $gwStmt ? $gwStmt->fetch(PDO::FETCH_ASSOC) : null;
        if (!$activeGw && !empty($data['gateway_id'])) {
            $gwById = $db->prepare("SELECT id, name, slug, type, config_json FROM payment_gateways WHERE id = ? LIMIT 1");
            $gwById->execute([(int)$data['gateway_id']]);
            $activeGw = $gwById->fetch(PDO::FETCH_ASSOC);
        }
        if (!$activeGw) {
            $activeGw = $db->query("SELECT id, name, slug, type, config_json FROM payment_gateways WHERE is_active = 1 ORDER BY sort_order ASC, id ASC LIMIT 1")->fetch(PDO::FETCH_ASSOC);
        }
        if (!$activeGw) {
            $activeGw = $db->query("SELECT id, name, slug, type, config_json FROM payment_gateways ORDER BY id ASC LIMIT 1")->fetch(PDO::FETCH_ASSOC);
        }
        if (!$activeGw) {
            $db->prepare("INSERT INTO payment_gateways (name, slug, type, icon_fa, is_active) VALUES ('PayPulse Payment Gateway', 'paypulse', 'mobile_money', 'bolt', 1)")->execute();
            $gatewayId = (int)$db->lastInsertId();
            $gwName = 'PayPulse Payment Gateway';
            $gwSlug = 'paypulse';
            $gwCfg = ['paymentUrl' => 'checkout.php'];
        } else {
            $gatewayId = (int)$activeGw['id'];
            $gwName = (string)($activeGw['name'] ?? 'Payment Gateway');
            $gwSlug = strtolower(trim((string)($activeGw['slug'] ?? 'paypulse')));
            $gwCfg = !empty($activeGw['config_json']) ? (json_decode($activeGw['config_json'], true) ?: []) : [];
        }

        $configuredUrl = trim((string)($gwCfg['paymentUrl'] ?? ($gwCfg['payment_url'] ?? '')));
        $isManualMomoFlow = in_array($gwSlug, ['manual-momo', 'mtn-momo', 'telecel-cash'], true)
            || $configuredUrl === 'deposit/'
            || substr($configuredUrl, -8) === '/deposit'
            || stripos($configuredUrl, 'deposit/index.php') !== false;

        // If the active payment method in Admin Dashboard is Manual Mobile Money, route directly to the multi-step deposit flow in KYC verification mode
        if ($isManualMomoFlow) {
            $params = ['kyc_stage' => $targetStage];
            if ($gwSlug === 'mtn-momo') {
                $params['network'] = 'mtn';
            } elseif ($gwSlug === 'telecel-cash') {
                $params['network'] = 'telecel';
            }
            $checkoutUrl = 'deposit/index.php?' . http_build_query($params);

            echo json_encode([
                'ok' => true,
                'paid_via' => 'manual_momo',
                'gateway_slug' => $gwSlug,
                'gateway_name' => $gwName,
                'stage' => $targetStage,
                'amount' => $reqAmount,
                'checkout_url' => $checkoutUrl,
                'redirect_same_tab' => true,
                'kyc_step' => $curStep,
                'kyc_status' => $u['kyc_status'] ?? 'unverified',
                'msg' => "Redirecting to {$gwName} for Stage {$targetStage} verification..."
            ]);
            exit;
        }

        $depRef = 'KYC-S' . $targetStage . '-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));
        $payerAccount = trim($data['payer_account'] ?? ($data['phone'] ?? ($u['phone'] ?? 'Online / MoMo')));
        $userName = trim($data['name'] ?? ($u['name'] ?? 'Rovixo Member'));

        $txnRef = 'TXN-' . strtoupper(bin2hex(random_bytes(4)));
        $checkoutUrl = '';

        if ($gwSlug === 'akwapay') {
            $checkoutUrl = 'akwapay_checkout.php?ref=' . urlencode($depRef) . '&amt=' . urlencode((string)$reqAmount) . '&phone=' . urlencode($payerAccount);
        } elseif ($gwSlug === 'velopay') {
            $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
            $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
            $baseDir = rtrim(dirname(dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/\\');
            $returnUrl = $scheme . '://' . $host . $baseDir . '/profile.php#verification';
            $vpRes = VeloPayGateway::createPayment($reqAmount, $depRef, [
                'name'  => $userName,
                'phone' => $payerAccount,
                'email' => $userEmail
            ], $returnUrl);
            if (!empty($vpRes['reference'])) {
                $txnRef = $vpRes['reference'];
            }
            if (!empty($vpRes['checkout_url'])) {
                $checkoutUrl = $vpRes['checkout_url'];
            }
        } elseif ($gwSlug === 'paypulse' || stripos($configuredUrl, 'checkout.php') !== false || $configuredUrl === '') {
            // Pre-create payment with PayPulse Gateway API
            $payRes = PayPulseGateway::createPayment($reqAmount, $depRef, [
                'name'  => $userName,
                'phone' => $payerAccount,
                'email' => $userEmail
            ]);

            if (!empty($payRes['reference'])) {
                $txnRef = $payRes['reference'];
            }
            $checkoutUrl = !empty($payRes['checkout_url'])
                ? $payRes['checkout_url']
                : ("checkout.php?ref=" . urlencode($depRef) . "&amt=" . urlencode($reqAmount) . "&email=" . urlencode($userEmail) . "&name=" . urlencode($userName) . "&phone=" . urlencode($payerAccount));
        } else {
            // Custom payment link gateway configured in Admin Dashboard
            $checkoutUrl = str_replace(['{amt}', '{ref}'], [urlencode((string)$reqAmount), urlencode($depRef)], $configuredUrl);
        }

        $newStatus = "pending_{$targetStage}";
        $note = "Verification Payment: GHS " . number_format($reqAmount, 2) . " (Ref: $depRef)";

        // Mark any prior pending KYC deposit for this user as declined/superseded so retry works cleanly
        $db->prepare("UPDATE deposits SET status = 'declined', review_note = 'Superseded by user retry' WHERE user_id = ? AND deposit_ref LIKE 'KYC-S%' AND status = 'pending'")->execute([$u['id']]);

        if (!$db->inTransaction()) $db->beginTransaction();
        try {
            $safeGatewayId = 0;
            if ($gatewayId > 0) {
                $chkGw = $db->prepare("SELECT id FROM payment_gateways WHERE id = ? LIMIT 1");
                $chkGw->execute([$gatewayId]);
                $safeGatewayId = (int)$chkGw->fetchColumn();
            }
            if ($safeGatewayId <= 0) {
                $safeGatewayId = (int)$db->query("SELECT id FROM payment_gateways WHERE id > 0 ORDER BY is_active DESC, id ASC LIMIT 1")->fetchColumn();
            }
            // Insert deposit record tagged as KYC Stage verification
            $depStmt = $db->prepare("
                INSERT INTO deposits (deposit_ref, user_id, gateway_id, subadmin_id, amount, bonus_amount, txn_reference, payer_account, status, review_note, created_at)
                VALUES (?, ?, ?, ?, ?, 0.00, ?, ?, 'pending', ?, NOW())
            ");
            $depStmt->execute([$depRef, $u['id'], $safeGatewayId, $u['referred_by'], $reqAmount, $txnRef, $payerAccount, "KYC Stage $targetStage Verification Fee"]);

            // Update user KYC status
            $db->prepare("UPDATE users SET kyc_status = ?, kyc_submitted_at = NOW(), kyc_notes = ? WHERE id = ?")
               ->execute([$newStatus, $note, $u['id']]);

            // Notification for user
            $db->prepare("
                INSERT INTO user_notifications (user_id, type, icon, title, body, href, cta_label, is_read, created_at)
                VALUES (?, 'account', 'shield-halved', ?, ?, 'profile.php#verification', 'View Status', 0, NOW())
            ")->execute([
                $u['id'],
                "Stage $targetStage Verification Payment Generated",
                "Your Stage $targetStage verification payment ($depRef) for GHS " . number_format($reqAmount, 2) . " has been created via {$gwName}. Complete payment to finish review."
            ]);

            if ($db->inTransaction()) $db->commit();

            echo json_encode([
                'ok' => true,
                'paid_via' => 'gateway',
                'gateway_slug' => $gwSlug,
                'gateway_name' => $gwName,
                'stage' => $targetStage,
                'amount' => $reqAmount,
                'deposit_ref' => $depRef,
                'checkout_url' => $checkoutUrl,
                'kyc_step' => $curStep,
                'kyc_status' => $newStatus,
                'msg' => "Stage $targetStage verification payment created! Redirecting to {$gwName}..."
            ]);
            exit;
        } catch (Exception $e) {
            if ($db->inTransaction()) $db->rollBack();
            echo json_encode(['ok' => false, 'msg' => 'Failed to initialize payment: ' . $e->getMessage()]);
            exit;
        }
        break;

    case 'cancel_kyc_payment':
        $userEmail = $_SESSION['user_email'] ?? ($data['email'] ?? null);
        if (!$userEmail) {
            echo json_encode(['ok' => false, 'msg' => 'Please log in.']);
            exit;
        }
        $stmt = $db->prepare("SELECT id, kyc_step, kyc_status FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$userEmail]);
        $u = $stmt->fetch();
        if (!$u) {
            echo json_encode(['ok' => false, 'msg' => 'User not found.']);
            exit;
        }
        $curStep = (int)($u['kyc_step'] ?? 0);
        $newStatus = ($curStep > 0) ? "verified_{$curStep}" : "unverified";
        $db->prepare("UPDATE deposits SET status = 'declined', review_note = 'Cancelled by user to retry' WHERE user_id = ? AND deposit_ref LIKE 'KYC-S%' AND status = 'pending'")->execute([$u['id']]);
        $db->prepare("UPDATE users SET kyc_status = ?, kyc_notes = 'Payment cancelled / stopped. Ready to retry verification.' WHERE id = ?")->execute([$newStatus, $u['id']]);
        echo json_encode([
            'ok' => true,
            'kyc_step' => $curStep,
            'kyc_status' => $newStatus,
            'msg' => 'Ready to retry verification.'
        ]);
        break;

    default:
        echo json_encode(['ok' => false, 'msg' => 'Unknown action.']);
        break;
}
