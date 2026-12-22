<?php
/**
 * GET /deposit/api/deposit-status.php
 * Returns the live status of an authenticated user's deposit record.
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    jsonResponse(['ok' => false, 'msg' => 'Method not allowed.'], 405);
}

$db = getDB();
ensureDepositSchema($db);
$user = requireAuthenticatedUser($db, true);

$depositId = (int)($_GET['deposit_id'] ?? 0);
$depRef    = trim((string)($_GET['ref'] ?? ''));

if ($depositId <= 0 && $depRef === '') {
    jsonResponse(['ok' => false, 'msg' => 'Deposit ID or reference required.'], 422);
}

$stmt = $depositId > 0
    ? $db->prepare("SELECT id, deposit_ref, network, amount, receiving_number, txn_reference, status, created_at, reviewed_at, review_note FROM deposits WHERE id = ? AND user_id = ? LIMIT 1")
    : $db->prepare("SELECT id, deposit_ref, network, amount, receiving_number, txn_reference, status, created_at, reviewed_at, review_note FROM deposits WHERE deposit_ref = ? AND user_id = ? LIMIT 1");

$stmt->execute([$depositId > 0 ? $depositId : $depRef, $user['id']]);
$dep = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$dep) {
    jsonResponse(['ok' => false, 'msg' => 'Deposit record not found.'], 404);
}

jsonResponse([
    'ok'      => true,
    'deposit' => [
        'id'                    => (int)$dep['id'],
        'deposit_ref'           => $dep['deposit_ref'],
        'network'               => $dep['network'],
        'amount'                => (float)$dep['amount'],
        'receiving_number'      => $dep['receiving_number'],
        'transaction_reference' => $dep['txn_reference'],
        'status'                => $dep['status'],
        'created_at'            => $dep['created_at'],
        'reviewed_at'           => $dep['reviewed_at'],
        'review_note'           => $dep['review_note']
    ]
]);
