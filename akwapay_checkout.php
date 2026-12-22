<?php
session_start();
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/akwapay.php';

$ref   = trim((string)($_GET['ref'] ?? ($_POST['ref'] ?? '')));
$amt   = round((float)($_GET['amt'] ?? ($_POST['amt'] ?? 0)), 2);
$phone = trim((string)($_GET['phone'] ?? ($_POST['phone'] ?? '')));
if (strcasecmp($phone, 'Online / MoMo') === 0) {
    $phone = '';
}
$network = strtoupper(trim((string)($_POST['network'] ?? 'MTN')));
if (!in_array($network, ['MTN', 'TELECEL', 'AT'], true)) {
    $network = 'MTN';
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $digits = preg_replace('/\D+/', '', $phone);
    if (strlen($digits) < 9) {
        $error = 'Please enter a valid Mobile Money phone number (at least 9 digits).';
    } elseif ($amt <= 0) {
        $error = 'Invalid deposit amount.';
    } else {
        if ($ref === '') {
            $ref = 'DEP-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));
        }

        $res = AkwaPayGateway::createPaymentIntent($amt, $ref, $phone, $network);

        if (!empty($res['ok']) && !empty($res['checkout_url'])) {
            try {
                $db = getDB();
                $cleanPhone = AkwaPayGateway::normalizePhone($phone);
                $db->prepare("UPDATE deposits SET txn_reference = ?, payer_account = ? WHERE deposit_ref = ?")
                   ->execute([$res['id'], $cleanPhone . ' (' . $network . ')', $ref]);
            } catch (Throwable $e) {
                // Non-fatal: still proceed to AkwaPay checkout URL
            }

            header('Location: ' . $res['checkout_url']);
            exit;
        }

        $rawErr = $res['error'] ?? 'Unable to initialize AkwaPay payment. Please check your number and try again.';
        $error = is_array($rawErr)
            ? (string)($rawErr['message'] ?? ($rawErr['code'] ?? json_encode($rawErr)))
            : (string)$rawErr;
    }
}
?><!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
  <title>Mobile Money Checkout — Prime Stake</title>
  <link rel="icon" type="image/svg+xml" href="assets/img/prime_stake_icon.svg">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Sora:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap">
  <style>
    :root {
      --primary: #2e47ff;
      --primary-dark: #281ce8;
      --accent: #ffe600;
      --bg: #eef1fa;
      --card: #ffffff;
      --ink: #0d1128;
      --muted: #5a6282;
      --border: #dce2f4;
    }
    * { box-sizing: border-box; }
    body {
      margin: 0;
      min-height: 100dvh;
      font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
      background: linear-gradient(160deg, #eef1fa 0%, #dfe6fb 100%);
      color: var(--ink);
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 16px;
    }
    .card {
      width: 100%;
      max-width: 420px;
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: 20px;
      box-shadow: 0 18px 48px rgba(13, 17, 40, 0.12);
      overflow: hidden;
    }
    .card-head {
      background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
      color: #fff;
      padding: 20px 22px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
    }
    .brand {
      display: flex;
      align-items: center;
      gap: 10px;
      font-family: 'Sora', sans-serif;
      font-weight: 800;
      font-size: 16px;
      letter-spacing: 0.02em;
    }
    .brand-badge {
      width: 34px;
      height: 34px;
      border-radius: 10px;
      background: var(--accent);
      color: var(--ink);
      display: grid;
      place-items: center;
      font-weight: 800;
      font-size: 16px;
    }
    .amt-pill {
      background: rgba(255, 255, 255, 0.16);
      border: 1px solid rgba(255, 255, 255, 0.25);
      border-radius: 12px;
      padding: 6px 12px;
      text-align: right;
    }
    .amt-pill small {
      display: block;
      font-size: 10px;
      opacity: 0.85;
      text-transform: uppercase;
      letter-spacing: 0.06em;
    }
    .amt-pill b {
      font-family: 'Sora', sans-serif;
      font-size: 15px;
      color: var(--accent);
    }
    .card-body {
      padding: 22px;
    }
    .ref-row {
      font-size: 12px;
      color: var(--muted);
      margin-bottom: 18px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      background: #f5f7fd;
      padding: 9px 12px;
      border-radius: 10px;
      border: 1px solid var(--border);
    }
    .ref-row code {
      font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
      font-weight: 700;
      color: var(--ink);
    }
    .field-label {
      display: block;
      font-size: 12.5px;
      font-weight: 700;
      margin-bottom: 8px;
      color: var(--ink);
    }
    .networks {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 10px;
      margin-bottom: 18px;
    }
    .net-opt input {
      position: absolute;
      opacity: 0;
      pointer-events: none;
    }
    .net-box {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      gap: 4px;
      padding: 12px 8px;
      border-radius: 12px;
      border: 2px solid var(--border);
      background: #f9faff;
      cursor: pointer;
      transition: all 0.15s ease;
      text-align: center;
    }
    .net-box b {
      font-size: 13px;
      font-weight: 800;
      color: var(--ink);
    }
    .net-box span {
      font-size: 10.5px;
      color: var(--muted);
    }
    .net-opt input:checked + .net-box {
      border-color: var(--primary);
      background: rgba(46, 71, 255, 0.08);
      box-shadow: 0 0 0 3px rgba(46, 71, 255, 0.14);
    }
    .net-opt input:checked + .net-box b {
      color: var(--primary);
    }
    .phone-input {
      width: 100%;
      padding: 13px 14px;
      font-size: 16px;
      font-weight: 600;
      border: 2px solid var(--border);
      border-radius: 12px;
      outline: none;
      color: var(--ink);
      background: #fff;
      transition: border-color 0.15s ease;
    }
    .phone-input:focus {
      border-color: var(--primary);
    }
    .err-box {
      background: #fef2f2;
      color: #b91c1c;
      border: 1px solid #fecaca;
      border-radius: 10px;
      padding: 10px 12px;
      font-size: 12.5px;
      font-weight: 600;
      margin-bottom: 16px;
    }
    .btn-pay {
      margin-top: 18px;
      width: 100%;
      padding: 14px 16px;
      border: 0;
      border-radius: 12px;
      background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
      color: #fff;
      font-family: 'Sora', sans-serif;
      font-size: 14.5px;
      font-weight: 700;
      cursor: pointer;
      box-shadow: 0 8px 22px rgba(46, 71, 255, 0.28);
    }
    .btn-pay:disabled {
      opacity: 0.7;
      cursor: wait;
    }
    .back-link {
      display: block;
      text-align: center;
      margin-top: 14px;
      font-size: 12.5px;
      font-weight: 600;
      color: var(--muted);
      text-decoration: none;
    }
    .back-link:hover { color: var(--primary); }
  </style>
</head>
<body>
  <div class="card">
    <div class="card-head">
      <div class="brand">
        <div class="brand-badge">P</div>
        <span>Mobile Money</span>
      </div>
      <div class="amt-pill">
        <small>Amount</small>
        <b>GHS <?php echo number_format($amt, 2); ?></b>
      </div>
    </div>

    <form class="card-body" method="post" onsubmit="var b=document.getElementById('payBtn');b.disabled=true;b.textContent='Connecting...';">
      <input type="hidden" name="ref" value="<?php echo htmlspecialchars($ref, ENT_QUOTES, 'UTF-8'); ?>">
      <input type="hidden" name="amt" value="<?php echo htmlspecialchars((string)$amt, ENT_QUOTES, 'UTF-8'); ?>">

      <?php if ($ref !== ''): ?>
      <div class="ref-row">
        <span>Reference</span>
        <code><?php echo htmlspecialchars($ref, ENT_QUOTES, 'UTF-8'); ?></code>
      </div>
      <?php endif; ?>

      <?php if ($error !== ''): ?>
      <div class="err-box"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
      <?php endif; ?>

      <label class="field-label">Choose Network</label>
      <div class="networks">
        <label class="net-opt">
          <input type="radio" name="network" value="MTN" <?php echo $network === 'MTN' ? 'checked' : ''; ?>>
          <div class="net-box">
            <b>MTN</b>
            <span>MTN MoMo</span>
          </div>
        </label>
        <label class="net-opt">
          <input type="radio" name="network" value="TELECEL" <?php echo $network === 'TELECEL' ? 'checked' : ''; ?>>
          <div class="net-box">
            <b>Telecel</b>
            <span>Telecel Cash</span>
          </div>
        </label>
        <label class="net-opt">
          <input type="radio" name="network" value="AT" <?php echo $network === 'AT' ? 'checked' : ''; ?>>
          <div class="net-box">
            <b>AT</b>
            <span>AT Money</span>
          </div>
        </label>
      </div>

      <label class="field-label" for="momoPhone">Mobile Money Number</label>
      <input
        class="phone-input"
        id="momoPhone"
        name="phone"
        type="tel"
        inputmode="numeric"
        placeholder="e.g. 0244123456"
        value="<?php echo htmlspecialchars($phone, ENT_QUOTES, 'UTF-8'); ?>"
        required
      >

      <button class="btn-pay" id="payBtn" type="submit">Proceed to Payment</button>
      <a class="back-link" href="index.php">Cancel and return</a>
    </form>
  </div>
</body>
</html>
