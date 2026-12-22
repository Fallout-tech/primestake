<?php
// ============================================================
//  ROVIXO BET — PayPulse Webhook / Instant Payment Notification
// ============================================================
header('Content-Type: application/json');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/paypulse.php';

$rawInput = file_get_contents('php://input');
$payload = json_decode($rawInput, true);

if (!is_array($payload)) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Invalid JSON payload']);
    exit;
}

// Extract payment reference
$paymentRef = $payload['payment']['reference'] ?? ($payload['reference'] ?? ($payload['data']['reference'] ?? null));
$merchantRef = $payload['payment']['merchant_reference'] ?? ($payload['merchant_reference'] ?? ($payload['data']['merchant_reference'] ?? null));

if (!$paymentRef && !$merchantRef) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Payment reference missing']);
    exit;
}

$db = getDB();

// Authoritative verification with PayPulse API
$statusCheck = PayPulseGateway::checkPaymentStatus($paymentRef ?: $merchantRef);

if (!empty($statusCheck['ok']) && $statusCheck['status'] === 'approved') {
    // Find matching pending deposit
    $stmt = $db->prepare("
        SELECT id, user_id, amount, bonus_amount, status, deposit_ref 
        FROM deposits 
        WHERE (deposit_ref = ? OR txn_reference = ? OR deposit_ref = ?)
        LIMIT 1
    ");
    $stmt->execute([$merchantRef, $paymentRef, $paymentRef]);
    $dep = $stmt->fetch();

    if ($dep && $dep['status'] === 'pending') {
        $realDepId = (int)$dep['id'];
        $creditAmt = (float)$dep['amount'] + (float)$dep['bonus_amount'];
        $confirmedRef = $statusCheck['reference'] ?? $paymentRef;

        $db->beginTransaction();
        try {
            $note = 'Auto-approved via PayPulse Webhook (Ref: ' . $confirmedRef . ')';
            $db->prepare("
                UPDATE deposits 
                SET status = 'approved', txn_reference = ?, review_note = ?, reviewed_at = NOW(), reviewed_by = 1 
                WHERE id = ?
            ")->execute([$confirmedRef, $note, $realDepId]);

            $db->prepare("UPDATE users SET balance = balance + ? WHERE id = ?")->execute([$creditAmt, $dep['user_id']]);
            $newBal = $db->query("SELECT balance FROM users WHERE id = {$dep['user_id']}")->fetchColumn();

            $db->prepare("
                INSERT INTO wallet_ledger (user_id, type, ref_table, ref_id, amount, balance_after, description, created_at)
                VALUES (?, 'deposit', 'deposits', ?, ?, ?, 'Approved Deposit (PayPulse Webhook)', NOW())
            ")->execute([$dep['user_id'], $realDepId, $creditAmt, $newBal]);

            $notifTitle = 'Deposit Confirmed!';
            $notifBody = 'Your deposit of GHS ' . number_format($dep['amount'], 2) . ' (' . $dep['deposit_ref'] . ') has been received and credited via PayPulse.';
            $db->prepare("
                INSERT INTO user_notifications (user_id, type, icon, title, body, href, cta_label, is_read, created_at)
                VALUES (?, 'wallet', 'wallet', ?, ?, 'profile.php', 'View balance', 0, NOW())
            ")->execute([$dep['user_id'], $notifTitle, $notifBody]);

            // Auto-approve KYC Stage if this is a verification payment
            checkAndAutoApproveKyc($db, $dep['deposit_ref'], (int)$dep['user_id']);

            $db->commit();
            echo json_encode(['ok' => true, 'msg' => 'Payment approved and credited successfully']);
            exit;
        } catch (Exception $e) {
            $db->rollBack();
            http_response_code(500);
            echo json_encode(['ok' => false, 'error' => $e->getMessage()]);
            exit;
        }
    }
} elseif (!empty($statusCheck['ok']) && in_array($statusCheck['status'], ['failed', 'cancelled', 'declined'])) {
    $stmt = $db->prepare("SELECT id, user_id, deposit_ref, status FROM deposits WHERE (deposit_ref = ? OR txn_reference = ? OR deposit_ref = ?) LIMIT 1");
    $stmt->execute([$merchantRef, $paymentRef, $paymentRef]);
    $dep = $stmt->fetch();
    if ($dep && $dep['status'] === 'pending' && strpos($dep['deposit_ref'], 'KYC-') === 0) {
        $uCurr = $db->query("SELECT kyc_step FROM users WHERE id = {$dep['user_id']}")->fetch();
        $s = (int)($uCurr['kyc_step'] ?? 0);
        $st = ($s > 0) ? "verified_{$s}" : "unverified";
        $db->prepare("UPDATE users SET kyc_status = ?, kyc_notes = 'Payment cancelled / stopped on PayPulse. Ready to retry.' WHERE id = ? AND kyc_status LIKE 'pending_%'")
           ->execute([$st, $dep['user_id']]);
        $db->prepare("UPDATE deposits SET status = 'declined', review_note = 'Cancelled/failed on PayPulse' WHERE id = ? AND status = 'pending'")
           ->execute([$dep['id']]);
    }
}

echo json_encode(['ok' => true, 'msg' => 'Webhook received']);

