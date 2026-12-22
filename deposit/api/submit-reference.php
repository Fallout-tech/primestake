<?php
/**
 * POST /deposit/api/submit-reference.php
 * Saves the customer's Mobile Money transaction reference against their pending deposit.
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/payment-config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['ok' => false, 'msg' => 'Method not allowed.'], 405);
}

$db = getDB();
ensureDepositSchema($db);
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

if (!checkDepositRateLimit('submit_ref_' . $user['id'], 15, 60)) {
    jsonResponse(['ok' => false, 'msg' => 'Too many submission attempts. Please wait a minute and try again.'], 429);
}

$depositId = (int)($data['deposit_id'] ?? 0);
$rawRef    = (string)($data['transaction_reference'] ?? '');

if ($depositId <= 0) {
    jsonResponse(['ok' => false, 'msg' => 'Invalid deposit session. Please start a new deposit.'], 422);
}

try {
    $db->beginTransaction();

    // Lock the deposit row for this authenticated user
    $stmt = $db->prepare("
        SELECT id, user_id, deposit_ref, network, amount, receiving_number, txn_reference, status, created_at
        FROM deposits
        WHERE id = ? AND user_id = ?
        LIMIT 1
        FOR UPDATE
    ");
    $stmt->execute([$depositId, $user['id']]);
    $dep = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$dep) {
        $db->rollBack();
        jsonResponse(['ok' => false, 'msg' => 'Deposit record not found for your account.'], 404);
    }

    if ($dep['status'] !== 'pending') {
        $db->rollBack();
        jsonResponse(['ok' => false, 'msg' => 'This deposit has already been ' . $dep['status'] . '.'], 409);
    }

    $networkName = (string)($dep['network'] ?? '');
    $networkKey  = (stripos($networkName, 'telecel') !== false) ? 'telecel' : 'mtn';

    $val = validateTransactionReference($networkKey, $rawRef);
    if (!$val['ok']) {
        $db->rollBack();
        jsonResponse(['ok' => false, 'msg' => $val['msg']], 422);
    }
    $cleanRef = $val['ref'];

    // Prevent accidental double submission on the exact same deposit
    if (!empty($dep['txn_reference'])) {
        if (strtoupper($dep['txn_reference']) === $cleanRef) {
            $db->commit();
            jsonResponse([
                'ok'                    => true,
                'deposit_id'            => (int)$dep['id'],
                'deposit_ref'           => $dep['deposit_ref'],
                'amount'                => (float)$dep['amount'],
                'network_name'          => $networkName ?: 'Mobile Money',
                'transaction_reference' => $cleanRef,
                'submitted_at'          => date('d M Y, H:i'),
                'status'                => 'pending'
            ]);
        }
        $db->rollBack();
        jsonResponse(['ok' => false, 'msg' => 'A transaction reference has already been submitted for this deposit.'], 409);
    }

    // Duplicate transaction reference protection across all non-declined deposits
    $dupStmt = $db->prepare("
        SELECT id
        FROM deposits
        WHERE UPPER(txn_reference) = ?
          AND id != ?
          AND status != 'declined'
        LIMIT 1
    ");
    $dupStmt->execute([$cleanRef, $depositId]);
    if ($dupStmt->fetchColumn()) {
        $db->rollBack();
        jsonResponse(['ok' => false, 'msg' => 'This transaction reference has already been submitted. Please check your SMS confirmation.'], 409);
    }

    // Save the transaction reference and keep status strictly pending
    $isKycDep = (strpos((string)$dep['deposit_ref'], 'KYC-S') === 0 || strpos((string)$dep['deposit_ref'], 'KYC-') === 0);
    $kycStageNum = 0;
    if ($isKycDep && preg_match('/KYC-S?(\d)/i', (string)$dep['deposit_ref'], $mKyc)) {
        $kycStageNum = (int)$mKyc[1];
    }

    $reviewNote = $isKycDep
        ? ("KYC Stage {$kycStageNum} Verification Fee — Mobile Money reference ({$cleanRef}) submitted. Awaiting administrator verification.")
        : 'Customer submitted Mobile Money reference. Awaiting administrator verification.';

    $upd = $db->prepare("
        UPDATE deposits
        SET txn_reference = ?,
            review_note = ?,
            updated_at = NOW()
        WHERE id = ? AND status = 'pending'
    ");
    $upd->execute([$cleanRef, $reviewNote, $depositId]);

    if ($isKycDep && $kycStageNum > 0) {
        // Decline any other pending KYC deposits for this user so only this submitted one is active
        $db->prepare("
            UPDATE deposits
            SET status = 'declined', review_note = 'Superseded by submitted KYC reference'
            WHERE user_id = ? AND id != ? AND deposit_ref LIKE 'KYC-S%' AND status = 'pending'
        ")->execute([$user['id'], $depositId]);

        $newKycStatus = "pending_{$kycStageNum}";
        $kycUserNote  = "Stage {$kycStageNum} verification reference ({$cleanRef}) submitted via " . ($networkName ?: 'Mobile Money') . ". Awaiting team approval.";
        $db->prepare("
            UPDATE users
            SET kyc_status = ?, kyc_submitted_at = NOW(), kyc_notes = ?
            WHERE id = ?
        ")->execute([$newKycStatus, $kycUserNote, $user['id']]);
    }

    // Notification for the player
    try {
        if ($isKycDep && $kycStageNum > 0) {
            $notifTitle = "Stage {$kycStageNum} Verification Reference Submitted";
            $notifBody  = 'Your ' . ($networkName ?: 'Mobile Money') . ' reference (' . $cleanRef . ') for Stage ' . $kycStageNum . ' verification (GHS ' . number_format((float)$dep['amount'], 2) . ') has been sent for admin approval.';
            $notifHref  = 'profile.php#verification';
            $notifCta   = 'View verification';
            $notifType  = 'account';
            $notifIcon  = 'shield-halved';
        } else {
            $notifTitle = 'Deposit Reference Submitted';
            $notifBody  = 'Your ' . ($networkName ?: 'Mobile Money') . ' reference (' . $cleanRef . ') for GHS ' . number_format((float)$dep['amount'], 2) . ' is awaiting admin verification.';
            $notifHref  = 'profile.php';
            $notifCta   = 'View wallet';
            $notifType  = 'wallet';
            $notifIcon  = 'wallet';
        }
        $db->prepare("
            INSERT INTO user_notifications (user_id, type, icon, title, body, href, cta_label, is_read, created_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, 0, NOW())
        ")->execute([$user['id'], $notifType, $notifIcon, $notifTitle, $notifBody, $notifHref, $notifCta]);
    } catch (Throwable $ne) {}

    $db->commit();

    jsonResponse([
        'ok'                    => true,
        'deposit_id'            => (int)$dep['id'],
        'deposit_ref'           => $dep['deposit_ref'],
        'amount'                => (float)$dep['amount'],
        'network_name'          => $networkName ?: 'Mobile Money',
        'transaction_reference' => $cleanRef,
        'submitted_at'          => date('d M Y, H:i'),
        'status'                => 'pending'
    ]);
} catch (Throwable $e) {
    if ($db->inTransaction()) {
        $db->rollBack();
    }
    jsonResponse(['ok' => false, 'msg' => 'Unable to save transaction reference. Please try again.'], 500);
}
