<?php
/**
 * /deposit/index.php
 * ROVIXO BET — Premium Multi-Step Mobile Money Deposit Application
 */
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/payment-config.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

$db   = getDB();
$user = requireAuthenticatedUser($db, false);
$cfg  = getManualMomoConfig($db);
$csrf = getDepositCsrfToken();

$minDep = (float)$cfg['min_deposit'];
$maxDep = (float)$cfg['max_deposit'];
$bonusRequested = !empty($_GET['bonus']);
$preselectNet = strtolower(trim((string)($_GET['network'] ?? '')));
$kycStage = isset($_GET['kyc_stage']) ? max(0, min(3, (int)$_GET['kyc_stage'])) : 0;
$kycFee = 300.00;
$returnHref = $kycStage > 0 ? '../profile.php#verification' : '../profile.php';
$returnLabel = $kycStage > 0 ? 'Return to Verification' : 'Return to Wallet';

$candidateAmts = [$minDep, $minDep * 2, $minDep * 3, $minDep * 5, 50, 100, 200, 300, 500, 1000];
$quickAmounts = [];
foreach ($candidateAmts as $cand) {
    $v = round((float)$cand, 2);
    if ($v >= $minDep && $v <= $maxDep && !in_array($v, $quickAmounts, true)) {
        $quickAmounts[] = $v;
    }
}
sort($quickAmounts);
$quickAmounts = array_slice($quickAmounts, 0, 4);

$clientConfig = [
    'csrfToken'        => $csrf,
    'minDeposit'       => $minDep,
    'maxDeposit'       => $maxDep,
    'currency'         => $cfg['currency'],
    'bonusRequested'   => $bonusRequested,
    'preselectNetwork' => $preselectNet,
    'kycStage'         => $kycStage,
    'fixedAmount'      => $kycStage > 0 ? $kycFee : 0,
    'returnUrl'        => $returnHref,
    'networks'         => $cfg['networks']
];
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <title>Deposit Funds &middot; Stake Prime</title>
  <link rel="manifest" href="../manifest.json">
  <meta name="theme-color" content="#2e47ff">
  <link rel="icon" type="image/svg+xml" href="../assets/img/prime_stake_icon.svg">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Sora:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap">
  <link rel="stylesheet" href="assets/css/deposit.css">
  <link rel="stylesheet" href="assets/css/animations.css">
  <script>
    // Apply saved or system theme before first paint to prevent flash
    (function () {
      try {
        var pref = 'light';
        var raw = localStorage.getItem('bs_theme');
        if (raw) {
          var parsed = JSON.parse(raw);
          if (parsed === 'dark' || parsed === 'light') pref = parsed;
          else if (parsed === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches) pref = 'dark';
        } else if (window.matchMedia('(prefers-color-scheme: dark)').matches) {
          pref = 'dark';
        }
        document.documentElement.setAttribute('data-theme', pref);
      } catch (e) {}
    })();
  </script>
</head>
<body>
  <div class="dep-shell">
    <main class="dep-container" aria-live="polite">
      <!-- Top Bar -->
      <header class="dep-topbar">
        <div class="dep-topbar-left">
          <button type="button" id="depBackBtn" class="icon-btn" aria-label="Previous step">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="m15 18-6-6 6-6"/>
            </svg>
          </button>
          <span class="step-badge" id="depStepBadge">Step 1 of 7</span>
        </div>
        <button type="button" id="depThemeBtn" class="icon-btn" aria-label="Toggle theme"></button>
      </header>

      <!-- Subtle Progress Indicator -->
      <div class="dep-progress-track" role="progressbar" aria-valuemin="1" aria-valuemax="7" aria-valuenow="1">
        <div class="dep-progress-fill" id="depProgressFill"></div>
      </div>

      <!-- Multi-Step Viewport -->
      <div class="dep-viewport">

        <!-- PAGE 1: NETWORK SELECTION -->
        <section class="dep-step is-active" id="step-1" aria-labelledby="step1Heading">
          <div class="dep-step-body">
            <?php if ($kycStage > 0): ?>
              <div class="context-pill" style="margin-bottom:12px;">
                <span class="dot" aria-hidden="true"></span>
                <span>Stage <?= (int)$kycStage ?> of 3 Verification &bull; <?= h($cfg['currency']) ?> <?= number_format($kycFee, 2) ?></span>
              </div>
              <h1 class="dep-heading" id="step1Heading">Stage <?= (int)$kycStage ?> Verification Payment</h1>
              <p class="dep-desc">Select your Mobile Money network to pay the <?= h($cfg['currency']) ?> <?= number_format($kycFee, 2) ?> verification fee.</p>
            <?php else: ?>
              <h1 class="dep-heading" id="step1Heading">Choose payment method</h1>
              <p class="dep-desc">Select your preferred network to continue.</p>
            <?php endif; ?>

            <div class="network-list">
              <?php if (!empty($cfg['networks']['mtn']['enabled'])): ?>
              <button type="button" class="network-card" data-network="mtn" aria-pressed="false">
                <span class="network-card-left">
                  <span class="network-mark mtn" aria-hidden="true">MTN</span>
                  <span>
                    <span class="network-name"><?= h($cfg['networks']['mtn']['name']) ?></span>
                    <span class="network-meta">Ghana &bull; USSD <?= h($cfg['networks']['mtn']['ussd_code']) ?></span>
                  </span>
                </span>
                <span class="radio-indicator" aria-hidden="true">
                  <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="20 6 9 17 4 12"/>
                  </svg>
                </span>
              </button>
              <?php endif; ?>

              <?php if (!empty($cfg['networks']['telecel']['enabled'])): ?>
              <button type="button" class="network-card" data-network="telecel" aria-pressed="false">
                <span class="network-card-left">
                  <span class="network-mark telecel" aria-hidden="true">TEL</span>
                  <span>
                    <span class="network-name"><?= h($cfg['networks']['telecel']['name']) ?></span>
                    <span class="network-meta">Ghana &bull; USSD <?= h($cfg['networks']['telecel']['ussd_code']) ?></span>
                  </span>
                </span>
                <span class="radio-indicator" aria-hidden="true">
                  <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="20 6 9 17 4 12"/>
                  </svg>
                </span>
              </button>
              <?php endif; ?>
            </div>
          </div>

          <div class="dep-actions">
            <button type="button" id="btnStep1Continue" class="btn-primary" disabled>Continue</button>
            <a href="<?= h($returnHref) ?>" class="btn-text"><?= $kycStage > 0 ? 'Cancel verification payment' : 'Cancel deposit' ?></a>
          </div>
        </section>

        <!-- PAGE 2: DEPOSIT AMOUNT -->
        <section class="dep-step" id="step-2" aria-labelledby="step2Heading">
          <div class="dep-step-body">
            <?php if ($kycStage > 0): ?>
              <h1 class="dep-heading" id="step2Heading">Stage <?= (int)$kycStage ?> Verification Fee</h1>
              <p class="dep-desc">Mandatory compliance verification fee for Stage <?= (int)$kycStage ?> of 3.</p>
            <?php else: ?>
              <h1 class="dep-heading" id="step2Heading">How much would you like to deposit?</h1>
              <p class="dep-desc">Enter the amount you want to add to your wallet.</p>
            <?php endif; ?>

            <div class="amount-box" id="amountBox">
              <span class="currency-tag"><?= h($cfg['currency']) ?></span>
              <input
                type="number"
                id="depAmountInput"
                class="amount-input"
                inputmode="decimal"
                step="0.01"
                min="<?= h($kycStage > 0 ? $kycFee : $minDep) ?>"
                max="<?= h($kycStage > 0 ? $kycFee : $maxDep) ?>"
                value="<?= $kycStage > 0 ? number_format($kycFee, 2, '.', '') : '' ?>"
                <?= $kycStage > 0 ? 'readonly' : '' ?>
                placeholder="0.00"
                aria-label="Deposit amount in Ghana Cedis"
              >
            </div>

            <div class="amount-limits">
              <span>Min: <?= h($cfg['currency']) ?> <?= number_format($minDep, 2) ?></span>
              <span>Max: <?= h($cfg['currency']) ?> <?= number_format($maxDep, 2) ?></span>
            </div>

            <div class="field-error" id="amountError" role="alert" hidden>
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y1="16" y2="16"/>
              </svg>
              <span></span>
            </div>

            <div class="quick-amounts" aria-label="Quick deposit amounts">
              <?php foreach ($quickAmounts as $qa): ?>
                <button type="button" class="chip-btn" data-quick-amt="<?= (float)$qa ?>">
                  <?= number_format((float)$qa, 0) ?>
                </button>
              <?php endforeach; ?>
            </div>

            <div class="instruction-note" id="bonusInfoBanner" style="margin-top:16px;" hidden>
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <polyline points="20 12 20 22 4 22 4 12"/><rect width="20" height="5" x="2" y="7"/><line x1="12" x2="12" y1="22" y2="7"/><path d="M12 7H7.5a2.5 2.5 0 0 1 0-5C11 2 12 7 12 7z"/><path d="M12 7h4.5a2.5 2.5 0 0 0 0-5C13 2 12 7 12 7z"/>
              </svg>
              <span>Deposit GHS 300.00 or more to qualify for the 100% welcome bonus match.</span>
            </div>
          </div>

          <div class="dep-actions">
            <button type="button" id="btnStep2Continue" class="btn-primary" disabled>Continue</button>
          </div>
        </section>

        <!-- PAGE 3: PAYMENT DETAILS -->
        <section class="dep-step" id="step-3" aria-labelledby="step3Heading">
          <div class="dep-step-body">
            <h1 class="dep-heading" id="step3Heading">Payment details</h1>
            <p class="dep-desc">Use the details below to complete your deposit.</p>

            <div class="summary-list">
              <div class="summary-row">
                <span class="summary-label">Payment network</span>
                <span class="summary-value" id="detailNetwork">—</span>
              </div>
              <div class="summary-row">
                <span class="summary-label">Deposit amount</span>
                <span class="summary-value is-highlight" id="detailAmount">GHS 0.00</span>
              </div>
              <div class="summary-row">
                <span class="summary-label">Account name</span>
                <span class="summary-value" id="detailAccountName">—</span>
              </div>
            </div>

            <div class="copy-panel">
              <div>
                <div class="copy-panel-caption">Receiving Mobile Money number</div>
                <div class="copy-panel-number" id="detailReceivingNum">—</div>
              </div>
              <button type="button" id="btnCopyNumber" class="btn-copy">
                <svg id="copyBtnIcon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <rect width="14" height="14" x="8" y="8" rx="2" ry="2"/><path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2"/>
                </svg>
                <span id="copyBtnLabel">Copy Number</span>
              </button>
            </div>

            <div class="instruction-note">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/>
              </svg>
              <span>Copy this number before proceeding. You will need it when completing your Mobile Money payment.</span>
            </div>

            <div class="field-error" id="step3Error" role="alert" hidden>
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y1="16" y2="16"/>
              </svg>
              <span></span>
            </div>
          </div>

          <div class="dep-actions">
            <button type="button" id="btnStartPayment" class="btn-primary" disabled>Start Payment</button>
          </div>
        </section>

        <!-- PAGE 4: INITIATING PAYMENT -->
        <section class="dep-step" id="step-4" aria-labelledby="step4Heading">
          <div class="center-stage">
            <div class="loader-ring" aria-hidden="true"></div>
            <h1 class="dep-heading" id="step4Heading" style="font-size:21px;">Preparing your payment</h1>
            <p class="dep-desc" id="step4Desc" style="margin-bottom:0;">Opening your Mobile Money menu…</p>

            <div class="fallback-card" id="step4Fallback" hidden>
              <div style="margin-bottom:10px;">
                <strong>Manual USSD instructions (<span id="fallbackNetworkName">Mobile Money</span>)</strong>
              </div>
              <p style="margin:0 0 10px;" id="fallbackInstructions"></p>
              <div style="display:flex;justify-content:space-between;padding:8px 0;border-top:1px solid var(--border);">
                <span>USSD Code</span>
                <strong id="fallbackUssdCode">*170#</strong>
              </div>
              <div style="display:flex;justify-content:space-between;padding:8px 0;border-top:1px solid var(--border);">
                <span>Number</span>
                <strong id="fallbackNumber">—</strong>
              </div>
              <div style="display:flex;justify-content:space-between;padding:8px 0;border-top:1px solid var(--border);">
                <span>Amount</span>
                <strong id="fallbackAmount">GHS 0.00</strong>
              </div>
              <div style="display:flex;flex-direction:column;gap:8px;margin-top:14px;">
                <a href="tel:*170%23" id="btnManualDial" class="btn-secondary">Open Phone Dialer</a>
                <button type="button" id="btnFallbackContinue" class="btn-primary">Continue</button>
              </div>
            </div>
          </div>
        </section>

        <!-- PAGE 5: PAYMENT RETURN -->
        <section class="dep-step" id="step-5" aria-labelledby="step5Heading">
          <div class="dep-step-body">
            <h1 class="dep-heading" id="step5Heading">Have you completed your payment?</h1>
            <p class="dep-desc">After completing your Mobile Money transaction, return here to continue.</p>

            <div class="guide-box">
              <div class="guide-box-title">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <rect width="14" height="20" x="5" y="2" rx="2" ry="2"/><path d="M12 18h.01"/>
                </svg>
                <span>Transfer details reminder</span>
              </div>
              <p id="step5GuideText" style="margin:0;"></p>
            </div>
          </div>

          <div class="dep-actions">
            <button type="button" id="btnMadePayment" class="btn-primary">I&rsquo;ve made payment</button>
            <a href="tel:*170%23" id="btnStep5Redial" class="btn-secondary">Open USSD menu again</a>
          </div>
        </section>

        <!-- PAGE 6: TRANSACTION REFERENCE -->
        <section class="dep-step" id="step-6" aria-labelledby="step6Heading">
          <form id="depRefForm" style="display:flex;flex-direction:column;flex:1;justify-content:space-between;" novalidate>
            <div class="dep-step-body">
              <div class="context-pill">
                <span class="dot" aria-hidden="true"></span>
                <span id="step6ContextText">Mobile Money &bull; GHS 0.00</span>
              </div>

              <h1 class="dep-heading" id="step6Heading">Enter transaction reference</h1>
              <p class="dep-desc">Enter the transaction reference from your Mobile Money confirmation message.</p>

              <div class="text-input-wrap" id="refBox">
                <input
                  type="text"
                  id="depRefInput"
                  class="ref-input"
                  autocomplete="off"
                  autocapitalize="characters"
                  spellcheck="false"
                  maxlength="32"
                  placeholder="e.g. 28491038472"
                  aria-label="Mobile Money transaction reference"
                >
              </div>

              <div class="field-error" id="refError" role="alert" hidden>
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y1="16" y2="16"/>
                </svg>
                <span></span>
              </div>
            </div>

            <div class="dep-actions">
              <button type="submit" id="btnStep6Done" class="btn-primary">
                <span class="btn-spinner" id="btnStep6Spinner" hidden></span>
                <span id="btnStep6DoneLabel">Done</span>
              </button>
            </div>
          </form>
        </section>

        <!-- PAGE 7: PAYMENT SUBMITTED -->
        <section class="dep-step" id="step-7" aria-labelledby="step7Heading">
          <div class="dep-step-body" style="padding-top:12px;">
            <div style="text-align:center;margin-bottom:24px;">
              <div class="check-badge" id="step7CheckBadge" aria-hidden="true">
                <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                  <path class="check-path" d="M20 6 9 17l-5-5"/>
                </svg>
              </div>
              <h1 class="dep-heading" id="step7Heading">Payment submitted</h1>
              <p class="dep-desc" style="margin-bottom:0;">Your transaction reference has been received and is awaiting verification.</p>
            </div>

            <div class="summary-list">
              <div class="summary-row">
                <span class="summary-label">Deposit amount</span>
                <span class="summary-value is-highlight" id="receiptAmount">GHS 0.00</span>
              </div>
              <div class="summary-row">
                <span class="summary-label">Payment network</span>
                <span class="summary-value" id="receiptNetwork">—</span>
              </div>
              <div class="summary-row">
                <span class="summary-label">Reference number</span>
                <span class="summary-value" id="receiptRef" style="font-family:ui-monospace,SFMono-Regular,Menlo,Consolas,monospace;">—</span>
              </div>
              <div class="summary-row">
                <span class="summary-label">Submission date</span>
                <span class="summary-value" id="receiptDate">—</span>
              </div>
              <div class="summary-row">
                <span class="summary-label">Status</span>
                <span class="summary-value">
                  <span class="status-pill">Pending verification</span>
                </span>
              </div>
            </div>
          </div>

          <div class="dep-actions">
            <a href="<?= h($returnHref) ?>" class="btn-primary"><?= h($returnLabel) ?></a>
            <a href="../index.php" class="btn-secondary">Back to Home</a>
          </div>
        </section>

      </div>
    </main>
  </div>

  <!-- Confirmation Toast -->
  <div class="dep-toast" id="depToast" role="status" aria-live="polite">
    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
      <polyline points="20 6 9 17 4 12"/>
    </svg>
    <span id="depToastText">Copied</span>
  </div>

  <script>
    window.DEPOSIT_CONFIG = <?= json_encode($clientConfig, JSON_UNESCAPED_SLASHES) ?>;
  </script>
  <script src="assets/js/navigation.js"></script>
  <script src="assets/js/validation.js"></script>
  <script src="assets/js/deposit.js"></script>
</body>
</html>
