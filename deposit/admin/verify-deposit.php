<?php
/**
 * POST /deposit/admin/verify-deposit.php
 * Secure administrator endpoint to approve or reject a pending deposit using
 * row-level database locking and atomic wallet ledger crediting.
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['ok' => false, 'msg' => 'Method not allowed.'], 405);
}

$db = getDB();
ensureDepositSchema($db);
$admin = requireDepositAdmin($db, true);

$rawInput = file_get_contents('php://input');
$data = json_decode($rawInput, true);
if (!is_array($data)) {
    $data = $_POST;
}

$csrf = $data['csrf_token'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
if (isset($_SESSION['deposit_csrf_token']) && !verifyDepositCsrfToken($csrf)) {
    jsonResponse(['ok' => false, 'msg' => 'Invalid security token.'], 403);
}

$depositId = (int)($data['deposit_id'] ?? 0);
$decision  = strtolower(trim((string)($data['decision'] ?? ($data['action'] ?? ''))));
$reason    = trim((string)($data['reason'] ?? ''));

if ($depositId <= 0) {
    jsonResponse(['ok' => false, 'msg' => 'Valid deposit ID is required.'], 422);
}

if (!in_array($decision, ['approve', 'reject', 'decline'], true)) {
    jsonResponse(['ok' => false, 'msg' => 'Decision must be approve or reject.'], 422);
}

if ($decision === 'reject' || $decision === 'decline') {
    if ($reason === '') {
        $reason = 'Transaction reference could not be verified in Mobile Money records.';
    }
    try {
        $db->beginTransaction();

        $stmt = $db->prepare("SELECT id, user_id, deposit_ref, amount, status FROM deposits WHERE id = ? LIMIT 1 FOR UPDATE");
        $stmt->execute([$depositId]);
        $dep = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$dep) {
            $db->rollBack();
            jsonResponse(['ok' => false, 'msg' => 'Deposit record not found.'], 404);
        }

        if ($dep['status'] !== 'pending') {
            $db->rollBack();
            jsonResponse(['ok' => false, 'msg' => 'Deposit is already ' . $dep['status'] . '.'], 409);
        }

        $db->prepare("
            UPDATE deposits
            SET status = 'declined',
                review_note = ?,
                reviewed_by = ?,
                reviewed_at = NOW(),
                updated_at = NOW()
            WHERE id = ? AND status = 'pending'
        ")->execute([$reason, $admin['id'], $depositId]);

        if (strpos((string)$dep['deposit_ref'], 'KYC-') === 0) {
            $uCurr = $db->query("SELECT kyc_step FROM users WHERE id = " . (int)$dep['user_id'])->fetch();
            $s = (int)($uCurr['kyc_step'] ?? 0);
            $st = ($s > 0) ? "verified_{$s}" : "unverified";
            $db->prepare("UPDATE users SET kyc_status = ?, kyc_notes = ? WHERE id = ? AND kyc_status LIKE 'pending_%'")
               ->execute([$st, 'Verification payment declined: ' . $reason . ' Ready to retry.', $dep['user_id']]);
        }

        try {
            $notifTitle = 'Deposit Request Declined';
            $notifBody  = 'Your deposit request (' . $dep['deposit_ref'] . ') of GHS ' . number_format((float)$dep['amount'], 2) . ' was declined. Reason: ' . $reason;
            $db->prepare("
                INSERT INTO user_notifications (user_id, type, icon, title, body, href, cta_label, is_read, created_at)
                VALUES (?, 'wallet', 'triangle-exclamation', ?, ?, 'profile.php', 'Open wallet', 0, NOW())
            ")->execute([$dep['user_id'], $notifTitle, $notifBody]);
        } catch (Throwable $ne) {}

        $db->commit();
        jsonResponse(['ok' => true, 'status' => 'declined', 'msg' => 'Deposit marked as declined.']);
    } catch (Throwable $e) {
        if ($db->inTransaction()) $db->rollBack();
        jsonResponse(['ok' => false, 'msg' => 'Database error: ' . $e->getMessage()], 500);
    }
}

// APPROVE FLOW: atomic row-locked wallet credit
try {
    $db->beginTransaction();

    // 1. Lock deposit row
    $stmt = $db->prepare("
        SELECT id, user_id, deposit_ref, network, amount, bonus_amount, txn_reference, status
        FROM deposits
        WHERE id = ?
        LIMIT 1
        FOR UPDATE
    ");
    $stmt->execute([$depositId]);
    $dep = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$dep) {
        $db->rollBack();
        jsonResponse(['ok' => false, 'msg' => 'Deposit record not found.'], 404);
    }

    if ($dep['status'] !== 'pending') {
        $db->rollBack();
        jsonResponse(['ok' => false, 'msg' => 'Deposit has already been processed (' . $dep['status'] . ').'], 409);
    }

    // 2. Verify not already credited in wallet_ledger
    $ledgerChk = $db->prepare("SELECT id FROM wallet_ledger WHERE ref_table = 'deposits' AND ref_id = ? LIMIT 1 FOR UPDATE");
    $ledgerChk->execute([$depositId]);
    if ($ledgerChk->fetchColumn()) {
        $db->rollBack();
        jsonResponse(['ok' => false, 'msg' => 'Duplicate credit blocked: wallet ledger entry already exists for this deposit.'], 409);
    }

    // 3. Lock user wallet row
    $uStmt = $db->prepare("SELECT id, balance FROM users WHERE id = ? LIMIT 1 FOR UPDATE");
    $uStmt->execute([$dep['user_id']]);
    $userRow = $uStmt->fetch(PDO::FETCH_ASSOC);

    if (!$userRow) {
        $db->rollBack();
        jsonResponse(['ok' => false, 'msg' => 'Associated user account not found.'], 404);
    }

    $creditAmount = round((float)$dep['amount'] + (float)$dep['bonus_amount'], 2);
    $newBalance   = round((float)$userRow['balance'] + $creditAmount, 2);

    // 4. Credit user balance
    $db->prepare("UPDATE users SET balance = ? WHERE id = ?")->execute([$newBalance, $dep['user_id']]);

    // 5. Record unique wallet ledger transaction linked to deposit
    $desc = 'Approved ' . ($dep['network'] ?: 'Mobile Money') . ' Deposit'
          . (!empty($dep['txn_reference']) ? ' (Ref: ' . $dep['txn_reference'] . ')' : '');
    $db->prepare("
        INSERT INTO wallet_ledger (user_id, type, ref_table, ref_id, amount, balance_after, description, created_at)
        VALUES (?, 'deposit', 'deposits', ?, ?, ?, ?, NOW())
    ")->execute([$dep['user_id'], $depositId, $creditAmount, $newBalance, $desc]);

    // 6. Mark deposit approved
    $note = 'Verified and approved by ' . $admin['name'];
    $db->prepare("
        UPDATE deposits
        SET status = 'approved',
            review_note = ?,
            reviewed_by = ?,
            reviewed_at = NOW(),
            updated_at = NOW()
        WHERE id = ? AND status = 'pending'
    ")->execute([$note, $admin['id'], $depositId]);

    // 7. Auto-approve KYC stage if this deposit is a verification payment
    if (function_exists('checkAndAutoApproveKyc')) {
        checkAndAutoApproveKyc($db, (string)$dep['deposit_ref'], (int)$dep['user_id']);
    }

    // 8. Notify player
    try {
        $notifTitle = 'Deposit Approved!';
        $notifBody  = 'Your deposit of GHS ' . number_format((float)$dep['amount'], 2) . ' (' . $dep['deposit_ref'] . ') has been verified and credited to your wallet.';
        $db->prepare("
            INSERT INTO user_notifications (user_id, type, icon, title, body, href, cta_label, is_read, created_at)
            VALUES (?, 'wallet', 'wallet', ?, ?, 'profile.php', 'View balance', 0, NOW())
        ")->execute([$dep['user_id'], $notifTitle, $notifBody]);
    } catch (Throwable $ne) {}

    $db->commit();

    jsonResponse([
        'ok'          => true,
        'status'      => 'approved',
        'new_balance' => $newBalance,
        'credited'    => $creditAmount,
        'msg'         => 'Deposit approved and GHS ' . number_format($creditAmount, 2) . ' credited to user wallet.'
    ]);
} catch (Throwable $e) {
    if ($db->inTransaction()) {
        $db->rollBack();
    }
    jsonResponse(['ok' => false, 'msg' => 'Verification failed: ' . $e->getMessage()], 500);
}
