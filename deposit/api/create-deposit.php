<?php
/**
 * POST /deposit/api/create-deposit.php
 * Creates a pending Mobile Money manual deposit record on the server before launching USSD.
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/payment-config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['ok' => false, 'msg' => 'Method not allowed.'], 405);
}

$db = getDB();
$user = requireAuthenticatedUser($db, true);

$rawInput = file_get_contents('php://input');
$data = json_decode($rawInput, true);
if (!is_array($data)) {
    $data = $_POST;
}

$csrf = $data['csrf_token'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
if (!verifyDepositCsrfToken($csrf)) {
    jsonResponse(['ok' => false, 'msg' => 'Security token expired. Please refresh the page and try again.'], 403);
}

if (!checkDepositRateLimit('create_dep_' . $user['id'], 12, 60)) {
    jsonResponse(['ok' => false, 'msg' => 'Too many deposit attempts. Please wait a minute and try again.'], 429);
}

$cfg = getManualMomoConfig($db);
$networkKey = strtolower(trim((string)($data['network'] ?? '')));

if (!isset($cfg['networks'][$networkKey]) || empty($cfg['networks'][$networkKey]['enabled'])) {
    jsonResponse(['ok' => false, 'msg' => 'Please select a valid, active Mobile Money network.'], 422);
}

$net = $cfg['networks'][$networkKey];
$kycStage = isset($data['kyc_stage']) ? max(0, min(3, (int)$data['kyc_stage'])) : 0;

if ($kycStage > 0) {
    $amount = 300.00;
    $bonusAmt = 0.00;
} else {
    $rawAmount = $data['amount'] ?? null;
    if (!is_numeric($rawAmount)) {
        jsonResponse(['ok' => false, 'msg' => 'Please enter a valid deposit amount.'], 422);
    }

    $amount = round((float)$rawAmount, 2);
    $minDep = (float)$cfg['min_deposit'];
    $maxDep = (float)$cfg['max_deposit'];

    if ($amount < $minDep) {
        jsonResponse(['ok' => false, 'msg' => 'Minimum deposit amount is GHS ' . number_format($minDep, 2) . '.'], 422);
    }
    if ($amount > $maxDep) {
        jsonResponse(['ok' => false, 'msg' => 'Maximum deposit amount is GHS ' . number_format($maxDep, 2) . '.'], 422);
    }

    // Compute bonus server-side only (never trust client-supplied bonus value)
    $claimBonus = !empty($data['bonus']);
    $bonusAmt = ($claimBonus && $amount >= 300.00) ? round(min($amount, 2500.00), 2) : 0.00;
}

$gatewayId = (int)$cfg['gateway_id'];
if ($gatewayId <= 0) {
    $gatewayId = (int)($db->query("SELECT id FROM payment_gateways ORDER BY id ASC LIMIT 1")->fetchColumn() ?: 1);
}

$receivingNumber = $net['receiving_number'];
$networkLabel    = $net['name'];
$clientToken     = trim((string)($data['idempotency_key'] ?? ''));

try {
    // 1. Check idempotency / accidental double-click within 2 minutes (pending with no reference yet)
    if ($clientToken !== '' && isset($_SESSION['_dep_idem'][$clientToken])) {
        $existingId = (int)$_SESSION['_dep_idem'][$clientToken];
        $chk = $db->prepare("
            SELECT id, deposit_ref, network, amount, receiving_number, status
            FROM deposits
            WHERE id = ? AND user_id = ? AND status = 'pending'
            LIMIT 1
        ");
        $chk->execute([$existingId, $user['id']]);
        $existing = $chk->fetch(PDO::FETCH_ASSOC);
        if ($existing) {
            jsonResponse([
                'ok'                => true,
                'deposit_id'        => (int)$existing['id'],
                'deposit_ref'       => $existing['deposit_ref'],
                'network'           => $networkKey,
                'network_name'      => $networkLabel,
                'amount'            => (float)$existing['amount'],
                'receiving_number'  => $existing['receiving_number'] ?: $receivingNumber,
                'account_name'      => $net['account_name'],
                'ussd_code'         => $net['ussd_code'],
                'ussd_instructions' => $net['ussd_instructions'],
                'status'            => 'pending'
            ]);
        }
    }

    // Also reuse identical un-referenced pending deposit created in last 2 minutes
    $refPrefixPattern = $kycStage > 0 ? ("KYC-S{$kycStage}-%") : 'DEP-%';
    $dupCutoffExpr = (function_exists('isPgSQL') && isPgSQL($db))
        ? "(NOW() - INTERVAL '2 minutes')"
        : "DATE_SUB(NOW(), INTERVAL 2 MINUTE)";
    $dupStmt = $db->prepare("
        SELECT id, deposit_ref, amount, receiving_number
        FROM deposits
        WHERE user_id = ?
          AND network = ?
          AND amount = ?
          AND deposit_ref LIKE ?
          AND status = 'pending'
          AND (txn_reference IS NULL OR txn_reference = '')
          AND created_at >= {$dupCutoffExpr}
        ORDER BY id DESC
        LIMIT 1
    ");
    $dupStmt->execute([$user['id'], $networkLabel, $amount, $refPrefixPattern]);
    $recentPending = $dupStmt->fetch(PDO::FETCH_ASSOC);

    if ($recentPending) {
        $depositId  = (int)$recentPending['id'];
        $depositRef = $recentPending['deposit_ref'];
        if ($clientToken !== '') {
            $_SESSION['_dep_idem'][$clientToken] = $depositId;
        }
        jsonResponse([
            'ok'                => true,
            'deposit_id'        => $depositId,
            'deposit_ref'       => $depositRef,
            'network'           => $networkKey,
            'network_name'      => $networkLabel,
            'amount'            => (float)$recentPending['amount'],
            'receiving_number'  => $recentPending['receiving_number'] ?: $receivingNumber,
            'account_name'      => $net['account_name'],
            'ussd_code'         => $net['ussd_code'],
            'ussd_instructions' => $net['ussd_instructions'],
            'status'            => 'pending'
        ]);
    }

    // 2. Create fresh unique deposit reference
    if ($kycStage > 0) {
        // Supersede any old un-referenced pending KYC deposit for this user
        $db->prepare("
            UPDATE deposits
            SET status = 'declined', review_note = 'Superseded by new KYC verification attempt'
            WHERE user_id = ? AND deposit_ref LIKE 'KYC-S%' AND status = 'pending' AND (txn_reference IS NULL OR txn_reference = '')
        ")->execute([$user['id']]);
        $depositRef = 'KYC-S' . $kycStage . '-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(2)));
        $initialNote = "KYC Stage {$kycStage} Verification Fee";
    } else {
        $depositRef = 'DEP-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
        $initialNote = null;
    }
    $payerAcct  = !empty($user['phone']) ? $user['phone'] : $networkLabel;

    $ins = $db->prepare("
        INSERT INTO deposits
            (deposit_ref, user_id, gateway_id, network, subadmin_id, amount, bonus_amount, txn_reference, payer_account, receiving_number, status, review_note, created_at)
        VALUES
            (?, ?, ?, ?, ?, ?, ?, NULL, ?, ?, 'pending', ?, NOW())
    ");
    $ins->execute([
        $depositRef,
        $user['id'],
        $gatewayId,
        $networkLabel,
        $user['referred_by'] ?: null,
        $amount,
        $bonusAmt,
        $payerAcct,
        $receivingNumber,
        $initialNote
    ]);

    $depositId = (int)$db->lastInsertId();
    if ($clientToken !== '') {
        if (!isset($_SESSION['_dep_idem']) || !is_array($_SESSION['_dep_idem'])) {
            $_SESSION['_dep_idem'] = [];
        }
        $_SESSION['_dep_idem'][$clientToken] = $depositId;
    }

    jsonResponse([
        'ok'                => true,
        'deposit_id'        => $depositId,
        'deposit_ref'       => $depositRef,
        'network'           => $networkKey,
        'network_name'      => $networkLabel,
        'amount'            => $amount,
        'receiving_number'  => $receivingNumber,
        'account_name'      => $net['account_name'],
        'ussd_code'         => $net['ussd_code'],
        'ussd_instructions' => $net['ussd_instructions'],
        'status'            => 'pending'
    ]);
} catch (Throwable $e) {
    jsonResponse(['ok' => false, 'msg' => 'Unable to initialize deposit request. Please try again.'], 500);
}
