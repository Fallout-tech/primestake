<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../deposit/includes/functions.php';

session_start();
$db = getDB();
ensureDepositSchema($db);

$action = $_GET['action'] ?? ($_POST['action'] ?? '');
$rawInput = file_get_contents('php://input');
$data = json_decode($rawInput, true) ?? $_POST;

/**
 * Auto-ensure table columns exist on InfinityFree / MariaDB
 */
function autoEnsureAdminSchema(PDO $db): void {
    static $ran = false;
    if ($ran) return;
    $ran = true;
    if (function_exists('isPgSQL') && isPgSQL($db)) {
        return;
    }
    try {
        $cols = dbTableColumns($db, 'users');
        $addCols = [];
        if (!in_array('kyc_step', $cols)) $addCols[] = "ADD COLUMN `kyc_step` tinyint(1) NOT NULL DEFAULT 0 AFTER `referred_by`";
        if (!in_array('kyc_status', $cols)) $addCols[] = "ADD COLUMN `kyc_status` varchar(32) NOT NULL DEFAULT 'unverified' AFTER `kyc_step`";
        if (!in_array('kyc_submitted_at', $cols)) $addCols[] = "ADD COLUMN `kyc_submitted_at` datetime DEFAULT NULL AFTER `kyc_status`";
        if (!in_array('kyc_notes', $cols)) $addCols[] = "ADD COLUMN `kyc_notes` text DEFAULT NULL AFTER `kyc_submitted_at`";
        if (!in_array('referral_code_used', $cols)) $addCols[] = "ADD COLUMN `referral_code_used` varchar(32) DEFAULT NULL AFTER `referred_by`";
        if (!in_array('avatar_initials', $cols)) $addCols[] = "ADD COLUMN `avatar_initials` varchar(4) DEFAULT NULL AFTER `referral_code_used`";
        if (!empty($addCols)) {
            $db->exec("ALTER TABLE users " . implode(", ", $addCols));
        }
    } catch (Throwable $e) {}

    try {
        $pgCols = $db->query("SHOW COLUMNS FROM payment_gateways")->fetchAll(PDO::FETCH_COLUMN);
        if (!in_array('sort_order', $pgCols)) {
            $db->exec("ALTER TABLE payment_gateways ADD COLUMN `sort_order` tinyint(3) UNSIGNED NOT NULL DEFAULT 1");
        }
        if (!in_array('updated_at', $pgCols)) {
            $db->exec("ALTER TABLE payment_gateways ADD COLUMN `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()");
        }
    } catch (Throwable $e) {}

    try {
        $db->exec("ALTER TABLE `user_notifications` MODIFY COLUMN `type` ENUM('bet','wallet','promo','system','cashout','account') NOT NULL DEFAULT 'system'");
    } catch (Throwable $e) {}
}

/**
 * Returns safe SQL column list for users table, falling back to dummy defaults if columns are physically missing
 */
function getSafeUserColumnsSql(PDO $db): string {
    static $cached = null;
    if ($cached !== null) return $cached;
    try {
        $existing = dbTableColumns($db, 'users');
        $hasKycStep = in_array('kyc_step', $existing);
        $hasKycStatus = in_array('kyc_status', $existing);
        $hasKycSub = in_array('kyc_submitted_at', $existing);
        $hasKycNotes = in_array('kyc_notes', $existing);
        $hasRefCode = in_array('referral_code_used', $existing);
        $hasAvatar = in_array('avatar_initials', $existing);

        $parts = [];
        $parts[] = $hasRefCode ? "u.referral_code_used" : "'' AS referral_code_used";
        $parts[] = $hasAvatar ? "u.avatar_initials" : "'' AS avatar_initials";
        $parts[] = $hasKycStep ? "u.kyc_step" : "0 AS kyc_step";
        $parts[] = $hasKycStatus ? "u.kyc_status" : "'unverified' AS kyc_status";
        $parts[] = $hasKycSub ? "u.kyc_submitted_at" : "NULL AS kyc_submitted_at";
        $parts[] = $hasKycNotes ? "u.kyc_notes" : "'' AS kyc_notes";
        $cached = implode(', ', $parts);
    } catch (Throwable $e) {
        $cached = "'' AS referral_code_used, '' AS avatar_initials, 0 AS kyc_step, 'unverified' AS kyc_status, NULL AS kyc_submitted_at, '' AS kyc_notes";
    }
    return $cached;
}

try {
    autoEnsureAdminSchema($db);

    switch ($action) {
    case 'stats':
        $totalUsers = (int)$db->query("SELECT COUNT(*) FROM users")->fetchColumn();
        $totalApprovedDeposits = (float)$db->query("SELECT COALESCE(SUM(amount), 0) FROM deposits WHERE status = 'approved'")->fetchColumn();
        $totalDeclinedDeposits = (float)$db->query("SELECT COALESCE(SUM(amount), 0) FROM deposits WHERE status = 'declined'")->fetchColumn();
        $pendingDepositsAmt = (float)$db->query("SELECT COALESCE(SUM(amount), 0) FROM deposits WHERE status = 'pending'")->fetchColumn();
        $totalWithdrawalsPaid = (float)$db->query("SELECT COALESCE(SUM(amount), 0) FROM withdrawals WHERE status = 'approved' OR status = 'completed'")->fetchColumn();
        $pendingBetsCount = (int)$db->query("SELECT COUNT(*) FROM bet_slips WHERE status = 'pending'")->fetchColumn();
        $totalSubadmins = (int)$db->query("SELECT COUNT(*) FROM admins WHERE role = 'subadmin'")->fetchColumn();

        echo json_encode([
            'ok' => true,
            'stats' => [
                'total_users' => $totalUsers,
                'active_users' => max(1, (int)($totalUsers * 0.35)),
                'total_approved_deposits' => $totalApprovedDeposits,
                'total_declined_deposits' => $totalDeclinedDeposits,
                'pending_deposit_amount' => $pendingDepositsAmt,
                'total_withdrawals_paid' => $totalWithdrawalsPaid,
                'pending_bets' => $pendingBetsCount,
                'total_subadmins' => $totalSubadmins
            ]
        ]);
        break;

    case 'users':
        $safeCols = getSafeUserColumnsSql($db);
        $stmt = $db->query("
            SELECT u.id, u.name, u.email, u.phone, u.balance, u.bonus_balance, u.vip, u.status, u.joined_at, u.referred_by,
                   $safeCols,
                   a.name AS subadmin_name, a.agent_code, a.color_hex AS subadmin_color
            FROM users u
            LEFT JOIN admins a ON (a.id = u.referred_by OR (u.referral_code_used IS NOT NULL AND u.referral_code_used != '' AND a.agent_code = u.referral_code_used))
            ORDER BY u.id DESC
            LIMIT 500
        ");
        echo json_encode(['ok' => true, 'users' => $stmt->fetchAll()]);
        break;

    case 'get_user':
        $safeCols = getSafeUserColumnsSql($db);
        $userId = (int)($_GET['user_id'] ?? ($data['user_id'] ?? 0));
        $email = trim($_GET['email'] ?? ($data['email'] ?? ''));

        if ($userId > 0) {
            $stmt = $db->prepare("
                SELECT u.id, u.name, u.email, u.phone, u.balance, u.bonus_balance, u.vip, u.status, u.joined_at, u.referred_by,
                       $safeCols,
                       a.name AS subadmin_name, a.agent_code, a.color_hex AS subadmin_color
                FROM users u
                LEFT JOIN admins a ON a.id = u.referred_by
                WHERE u.id = ?
                LIMIT 1
            ");
            $stmt->execute([$userId]);
        } else {
            $stmt = $db->prepare("
                SELECT u.id, u.name, u.email, u.phone, u.balance, u.bonus_balance, u.vip, u.status, u.joined_at, u.referred_by,
                       $safeCols,
                       a.name AS subadmin_name, a.agent_code, a.color_hex AS subadmin_color
                FROM users u
                LEFT JOIN admins a ON a.id = u.referred_by
                WHERE u.email = ?
                LIMIT 1
            ");
            $stmt->execute([$email]);
        }
        $user = $stmt->fetch();
        if (!$user) {
            echo json_encode(['ok' => false, 'msg' => 'User not found.']);
            exit;
        }
        echo json_encode(['ok' => true, 'user' => $user]);
        break;

    case 'update_user':
        $userId = (int)($data['user_id'] ?? 0);
        $emailParam = trim($data['user_email'] ?? '');

        if ($userId <= 0 && !empty($emailParam)) {
            $userId = (int)$db->prepare("SELECT id FROM users WHERE email = ? LIMIT 1")->execute([$emailParam]) ? $db->query("SELECT id FROM users WHERE email = " . $db->quote($emailParam))->fetchColumn() : 0;
        }

        if ($userId <= 0) {
            echo json_encode(['ok' => false, 'msg' => 'Valid User ID is required.']);
            exit;
        }

        // Fetch current user from DB
        $currStmt = $db->prepare("SELECT * FROM users WHERE id = ? LIMIT 1");
        $currStmt->execute([$userId]);
        $curr = $currStmt->fetch();

        if (!$curr) {
            echo json_encode(['ok' => false, 'msg' => 'User not found in database.']);
            exit;
        }

        $name = isset($data['name']) ? trim($data['name']) : $curr['name'];
        $email = isset($data['email']) ? trim($data['email']) : $curr['email'];
        $phone = isset($data['phone']) ? trim($data['phone']) : $curr['phone'];
        $status = isset($data['status']) ? trim($data['status']) : $curr['status'];
        $vip = isset($data['vip']) ? (int)$data['vip'] : (int)$curr['vip'];
        $bonusBalance = isset($data['bonus_balance']) ? (float)$data['bonus_balance'] : (float)$curr['bonus_balance'];
        $referredBy = isset($data['referred_by']) ? (int)$data['referred_by'] : $curr['referred_by'];
        if ($referredBy === 0) $referredBy = null;
        $kycStep = isset($data['kyc_step']) ? max(0, min(3, (int)$data['kyc_step'])) : (int)($curr['kyc_step'] ?? 0);
        $kycStatus = isset($data['kyc_status']) ? trim($data['kyc_status']) : ($curr['kyc_status'] ?? 'unverified');
        $kycNotes = isset($data['kyc_notes']) ? trim($data['kyc_notes']) : ($curr['kyc_notes'] ?? null);

        // Check email uniqueness if email changed
        if (strtolower($email) !== strtolower($curr['email'])) {
            $chk = $db->prepare("SELECT id FROM users WHERE email = ? AND id != ? LIMIT 1");
            $chk->execute([$email, $userId]);
            if ($chk->fetch()) {
                echo json_encode(['ok' => false, 'msg' => "Email '{$email}' is already taken by another account."]);
                exit;
            }
        }

        // Handle balance calculation
        $oldBalance = (float)$curr['balance'];
        $newBalance = $oldBalance;

        if (isset($data['balance'])) {
            $newBalance = max(0, (float)$data['balance']);
        } elseif (isset($data['balance_adjustment'])) {
            $adjAction = $data['balance_action'] ?? 'add';
            $adjAmt = (float)$data['balance_adjustment'];
            if ($adjAction === 'add') {
                $newBalance = $oldBalance + $adjAmt;
            } elseif ($adjAction === 'deduct') {
                $newBalance = max(0, $oldBalance - $adjAmt);
            } elseif ($adjAction === 'set') {
                $newBalance = max(0, $adjAmt);
            }
        }

        if (!$db->inTransaction()) {
            $db->beginTransaction();
        }
        try {
            // Update user details
            $upd = $db->prepare("
                UPDATE users 
                SET name = ?, email = ?, phone = ?, balance = ?, bonus_balance = ?, vip = ?, status = ?, referred_by = ?,
                    kyc_step = ?, kyc_status = ?, kyc_notes = ?
                WHERE id = ?
            ");
            $upd->execute([$name, $email, $phone, $newBalance, $bonusBalance, $vip, $status, $referredBy, $kycStep, $kycStatus, $kycNotes, $userId]);

            // If password provided, update hash
            if (!empty($data['password'])) {
                $hash = password_hash(trim($data['password']), PASSWORD_BCRYPT);
                $db->prepare("UPDATE users SET password_hash = ? WHERE id = ?")->execute([$hash, $userId]);
            }

            // If balance changed, record in wallet_ledger & notify player
            $diff = $newBalance - $oldBalance;
            if (abs($diff) > 0.001) {
                $desc = 'Admin balance adjustment (' . ($diff > 0 ? '+GHS ' . number_format($diff, 2) : '-GHS ' . number_format(abs($diff), 2)) . ')';
                $db->prepare("
                    INSERT INTO wallet_ledger (user_id, type, ref_table, ref_id, amount, balance_after, description, created_at)
                    VALUES (?, 'admin_adjustment', 'users', ?, ?, ?, ?, NOW())
                ")->execute([$userId, $userId, $diff, $newBalance, $desc]);

                $notifTitle = 'Wallet Balance Adjusted';
                $notifBody = 'Your wallet balance has been adjusted by admin. New balance: GHS ' . number_format($newBalance, 2);
                $db->prepare("
                    INSERT INTO user_notifications (user_id, type, icon, title, body, href, cta_label, is_read, created_at)
                    VALUES (?, 'wallet', 'wallet', ?, ?, 'profile.php', 'View balance', 0, NOW())
                ")->execute([$userId, $notifTitle, $notifBody]);
            }

            if ($db->inTransaction()) {
                $db->commit();
            }

            echo json_encode([
                'ok' => true,
                'user_id' => $userId,
                'name' => $name,
                'email' => $email,
                'balance' => $newBalance,
                'msg' => "User account '{$name}' and balance updated successfully."
            ]);
        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            echo json_encode(['ok' => false, 'msg' => 'Failed to update user: ' . $e->getMessage()]);
        }
        break;

    case 'create_user':
        $name = trim($data['name'] ?? '');
        $email = strtolower(trim($data['email'] ?? ''));
        $phone = trim($data['phone'] ?? '');
        $password = trim($data['password'] ?? '');
        $balance = max(0, (float)($data['balance'] ?? 0));
        $bonusBalance = max(0, (float)($data['bonus_balance'] ?? 0));
        $vip = !empty($data['vip']) ? 1 : 0;
        $status = in_array($data['status'] ?? '', ['active', 'suspended', 'banned']) ? $data['status'] : 'active';
        $referredBy = !empty($data['referred_by']) ? (int)$data['referred_by'] : null;
        $kycStep = isset($data['kyc_step']) ? max(0, min(3, (int)$data['kyc_step'])) : 0;
        $kycStatus = trim($data['kyc_status'] ?? ($kycStep >= 3 ? 'verified' : ($kycStep > 0 ? 'pending_' . $kycStep : 'unverified')));
        $kycNotes = trim($data['kyc_notes'] ?? '');

        if (empty($name) || empty($email)) {
            echo json_encode(['ok' => false, 'msg' => 'Name and email are required.']);
            exit;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo json_encode(['ok' => false, 'msg' => 'Please provide a valid email address.']);
            exit;
        }

        // Check email uniqueness
        $chk = $db->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
        $chk->execute([$email]);
        if ($chk->fetch()) {
            echo json_encode(['ok' => false, 'msg' => "An account with email '{$email}' already exists."]);
            exit;
        }

        // Default password if not provided: rovixo1234
        if (empty($password)) {
            $password = 'Rovixo' . rand(1000, 9999) . '!';
        }
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $avatarInitials = strtoupper(substr($name, 0, 2));

        // Get subadmin agent code if referred
        $refCodeUsed = null;
        if ($referredBy > 0) {
            $subStmt = $db->prepare("SELECT agent_code FROM admins WHERE id = ? LIMIT 1");
            $subStmt->execute([$referredBy]);
            $refCodeUsed = $subStmt->fetchColumn() ?: null;
        }

        if (!$db->inTransaction()) {
            $db->beginTransaction();
        }
        try {
            $ins = $db->prepare("
                INSERT INTO users (referred_by, referral_code_used, avatar_initials, name, email, phone, password_hash, balance, bonus_balance, vip, status, kyc_step, kyc_status, kyc_notes, joined_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
            ");
            $ins->execute([$referredBy, $refCodeUsed, $avatarInitials, $name, $email, $phone, $hash, $balance, $bonusBalance, $vip, $status, $kycStep, $kycStatus, $kycNotes]);
            $newUserId = (int)$db->lastInsertId();

            if ($balance > 0) {
                $desc = 'Initial admin account balance credit';
                $db->prepare("
                    INSERT INTO wallet_ledger (user_id, type, ref_table, ref_id, amount, balance_after, description, created_at)
                    VALUES (?, 'admin_adjustment', 'users', ?, ?, ?, ?, NOW())
                ")->execute([$newUserId, $newUserId, $balance, $balance, $desc]);
            }

            try {
                $db->prepare("
                    INSERT INTO user_notifications (user_id, type, icon, title, body, href, cta_label, is_read, created_at)
                    VALUES (?, 'account', 'shield-halved', 'Welcome to ROVIXO BET', 'Your account has been created by administrator.', 'profile.php', 'My Account', 0, NOW())
                ")->execute([$newUserId]);
            } catch(Exception $ne) {}

            if ($db->inTransaction()) {
                $db->commit();
            }

            echo json_encode([
                'ok' => true,
                'msg' => "User '{$name}' created successfully.",
                'user_id' => $newUserId,
                'temporary_password' => $password,
                'user' => [
                    'id' => $newUserId,
                    'name' => $name,
                    'email' => $email,
                    'phone' => $phone,
                    'balance' => $balance,
                    'bonus_balance' => $bonusBalance,
                    'vip' => $vip,
                    'status' => $status,
                    'referred_by' => $referredBy,
                    'kyc_step' => $kycStep,
                    'kyc_status' => $kycStatus
                ]
            ]);
        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            echo json_encode(['ok' => false, 'msg' => 'Failed to create user: ' . $e->getMessage()]);
        }
        break;

    case 'deposits_queue':
        $stmt = $db->query("
            SELECT d.id, d.deposit_ref, d.network, d.amount, d.bonus_amount, d.txn_reference, d.payer_account, d.receiving_number, d.status, d.created_at,
                   u.name AS user_name, u.email AS user_email, u.phone AS user_phone,
                   COALESCE(NULLIF(d.network, ''), pg.name) AS gateway_name,
                   a.name AS subadmin_name, a.agent_code, a.color_hex AS subadmin_color
            FROM deposits d
            LEFT JOIN users u ON u.id = d.user_id
            LEFT JOIN payment_gateways pg ON pg.id = d.gateway_id
            LEFT JOIN admins a ON (a.id = COALESCE(d.subadmin_id, u.referred_by) OR (u.referral_code_used IS NOT NULL AND u.referral_code_used != '' AND a.agent_code = u.referral_code_used))
            WHERE d.status = 'pending'
            ORDER BY d.created_at DESC
            LIMIT 100
        ");
        echo json_encode(['ok' => true, 'deposits' => $stmt->fetchAll()]);
        break;

    case 'all_deposits':
        $stmt = $db->query("
            SELECT d.id, d.deposit_ref, d.network, d.amount, d.bonus_amount, d.txn_reference, d.payer_account, d.receiving_number, d.status,
                   d.created_at, d.reviewed_at, d.review_note,
                   u.name AS user_name, u.email AS user_email, u.phone AS user_phone,
                   COALESCE(NULLIF(d.network, ''), pg.name) AS gateway_name,
                   a.name AS subadmin_name, a.agent_code, a.color_hex AS subadmin_color
            FROM deposits d
            LEFT JOIN users u ON u.id = d.user_id
            LEFT JOIN payment_gateways pg ON pg.id = d.gateway_id
            LEFT JOIN admins a ON (a.id = COALESCE(d.subadmin_id, u.referred_by) OR (u.referral_code_used IS NOT NULL AND u.referral_code_used != '' AND a.agent_code = u.referral_code_used))
            ORDER BY d.created_at DESC
            LIMIT 200
        ");
        echo json_encode(['ok' => true, 'deposits' => $stmt->fetchAll()]);
        break;

    case 'approve_deposit':
        if (!empty($_SESSION['admin_role']) && $_SESSION['admin_role'] === 'subadmin') {
            echo json_encode(['ok' => false, 'msg' => 'Subadmins have view-only access.']);
            exit;
        }
        $rawId = $data['deposit_id'] ?? 0;
        $depId = (int)preg_replace('/[^0-9]/', '', (string)$rawId);
        $depRef = is_string($rawId) ? trim($rawId) : '';

        if (!$db->inTransaction()) {
            $db->beginTransaction();
        }
        try {
            $stmt = $db->prepare("SELECT id, user_id, amount, bonus_amount, status, deposit_ref, network, txn_reference FROM deposits WHERE id = ? OR deposit_ref = ? LIMIT 1 FOR UPDATE");
            $stmt->execute([$depId, $depRef]);
            $dep = $stmt->fetch();

            if (!$dep || $dep['status'] !== 'pending') {
                $db->rollBack();
                echo json_encode(['ok' => false, 'msg' => 'Invalid or already processed deposit request.']);
                exit;
            }

            $realDepId = (int)$dep['id'];

            // Guard against double-crediting via wallet_ledger
            $ledgerChk = $db->prepare("SELECT id FROM wallet_ledger WHERE ref_table = 'deposits' AND ref_id = ? LIMIT 1 FOR UPDATE");
            $ledgerChk->execute([$realDepId]);
            if ($ledgerChk->fetchColumn()) {
                $db->rollBack();
                echo json_encode(['ok' => false, 'msg' => 'This deposit has already been credited to the user wallet.']);
                exit;
            }

            // Lock user row
            $uStmt = $db->prepare("SELECT balance FROM users WHERE id = ? LIMIT 1 FOR UPDATE");
            $uStmt->execute([$dep['user_id']]);
            $currBal = $uStmt->fetchColumn();
            if ($currBal === false) {
                $db->rollBack();
                echo json_encode(['ok' => false, 'msg' => 'User account not found.']);
                exit;
            }

            $creditAmt = round((float)$dep['amount'] + (float)$dep['bonus_amount'], 2);
            $newBal = round((float)$currBal + $creditAmt, 2);
            $adminId = $_SESSION['admin_id'] ?? 1;

            $db->prepare("UPDATE deposits SET status = 'approved', reviewed_at = NOW(), reviewed_by = ? WHERE id = ? AND status = 'pending'")->execute([$adminId, $realDepId]);
            $db->prepare("UPDATE users SET balance = ? WHERE id = ?")->execute([$newBal, $dep['user_id']]);

            $ledgerDesc = 'Approved ' . (!empty($dep['network']) ? $dep['network'] . ' ' : '') . 'Deposit'
                        . (!empty($dep['txn_reference']) ? ' (Ref: ' . $dep['txn_reference'] . ')' : '');
            $db->prepare("
                INSERT INTO wallet_ledger (user_id, type, ref_table, ref_id, amount, balance_after, description, created_at)
                VALUES (?, 'deposit', 'deposits', ?, ?, ?, ?, NOW())
            ")->execute([$dep['user_id'], $realDepId, $creditAmt, $newBal, $ledgerDesc]);

            // User notification
            $notifTitle = 'Deposit Approved!';
            $notifBody = 'Your deposit of GHS ' . number_format((float)$dep['amount'], 2) . ' (' . $dep['deposit_ref'] . ') has been approved by admin and credited to your wallet balance.';
            $db->prepare("
                INSERT INTO user_notifications (user_id, type, icon, title, body, href, cta_label, is_read, created_at)
                VALUES (?, 'wallet', 'wallet', ?, ?, 'profile.php', 'View balance', 0, NOW())
            ")->execute([$dep['user_id'], $notifTitle, $notifBody]);

            // Auto-approve KYC Stage if this is a verification payment
            checkAndAutoApproveKyc($db, $dep['deposit_ref'], (int)$dep['user_id']);

            if ($db->inTransaction()) {
                $db->commit();
            }
            echo json_encode(['ok' => true, 'new_balance' => (float)$newBal, 'amount' => $creditAmt]);
        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            echo json_encode(['ok' => false, 'msg' => $e->getMessage()]);
        }
        break;

    case 'decline_deposit':
        if (!empty($_SESSION['admin_role']) && $_SESSION['admin_role'] === 'subadmin') {
            echo json_encode(['ok' => false, 'msg' => 'Subadmins have view-only access.']);
            exit;
        }
        $rawId = $data['deposit_id'] ?? 0;
        $depId = (int)preg_replace('/[^0-9]/', '', (string)$rawId);
        $depRef = is_string($rawId) ? trim($rawId) : '';
        $reason = trim($data['reason'] ?? 'Payment verification failed or funds not received.');

        $stmt = $db->prepare("SELECT id, user_id, amount, deposit_ref, status FROM deposits WHERE id = ? OR deposit_ref = ? LIMIT 1");
        $stmt->execute([$depId, $depRef]);
        $dep = $stmt->fetch();

        if ($dep && $dep['status'] === 'pending') {
            $adminId = $_SESSION['admin_id'] ?? 1;
            $db->prepare("UPDATE deposits SET status = 'declined', review_note = ?, reviewed_at = NOW(), reviewed_by = ? WHERE id = ? AND status = 'pending'")->execute([$reason, $adminId, $dep['id']]);

            if (strpos((string)$dep['deposit_ref'], 'KYC-') === 0) {
                $uCurr = $db->query("SELECT kyc_step FROM users WHERE id = " . (int)$dep['user_id'])->fetch();
                $s = (int)($uCurr['kyc_step'] ?? 0);
                $st = ($s > 0) ? "verified_{$s}" : "unverified";
                $db->prepare("UPDATE users SET kyc_status = ?, kyc_notes = ? WHERE id = ? AND kyc_status LIKE 'pending_%'")
                   ->execute([$st, 'Verification payment declined: ' . $reason . ' Ready to retry.', $dep['user_id']]);
            }

            // User notification
            $notifTitle = 'Deposit Request Declined';
            $notifBody = 'Your deposit request of GHS ' . number_format((float)$dep['amount'], 2) . ' (' . $dep['deposit_ref'] . ') was declined. Reason: ' . $reason;
            $db->prepare("
                INSERT INTO user_notifications (user_id, type, icon, title, body, href, cta_label, is_read, created_at)
                VALUES (?, 'wallet', 'triangle-exclamation', ?, ?, 'profile.php', 'Open wallet', 0, NOW())
            ")->execute([$dep['user_id'], $notifTitle, $notifBody]);
        }

        echo json_encode(['ok' => true]);
        break;

    case 'pending_bets':
        $stmt = $db->query("
            SELECT bs.id, bs.slip_ref, bs.stake, bs.total_odds, bs.potential_return, bs.status, bs.created_at,
                   u.name AS user_name, u.email AS user_email
            FROM bet_slips bs
            JOIN users u ON u.id = bs.user_id
            WHERE bs.status = 'pending'
            ORDER BY bs.created_at DESC
            LIMIT 50
        ");
        $bets = $stmt->fetchAll();
        foreach ($bets as &$b) {
            $legs = $db->prepare("SELECT home_team, away_team, pick_text, market_label, odds FROM bet_slip_legs WHERE slip_id = ?");
            $legs->execute([$b['id']]);
            $b['legs'] = $legs->fetchAll();
        }
        echo json_encode(['ok' => true, 'bets' => $bets]);
        break;

    case 'settle_bet':
        $slipId = (int)($data['slip_id'] ?? 0);
        $outcome = $data['outcome'] ?? ''; // 'won' or 'lost'
        $stmt = $db->prepare("SELECT user_id, potential_return, status FROM bet_slips WHERE id = ? LIMIT 1");
        $stmt->execute([$slipId]);
        $slip = $stmt->fetch();

        if (!$slip || $slip['status'] !== 'pending') {
            echo json_encode(['ok' => false, 'msg' => 'Invalid or settled bet slip.']);
            exit;
        }

        if (!$db->inTransaction()) {
            $db->beginTransaction();
        }
        try {
            $db->prepare("UPDATE bet_slips SET status = ?, settled_at = NOW() WHERE id = ?")->execute([$outcome, $slipId]);
            if ($outcome === 'won') {
                $winAmt = (float)$slip['potential_return'];
                $db->prepare("UPDATE users SET balance = balance + ? WHERE id = ?")->execute([$winAmt, $slip['user_id']]);
                $newBal = $db->query("SELECT balance FROM users WHERE id = {$slip['user_id']}")->fetchColumn();

                $db->prepare("
                    INSERT INTO wallet_ledger (user_id, type, ref_table, ref_id, amount, balance_after, description, created_at)
                    VALUES (?, 'bet_win', 'bet_slips', ?, ?, ?, 'Won Bet Slip Payout', NOW())
                ")->execute([$slip['user_id'], $slipId, $winAmt, $newBal]);
            }

            if ($db->inTransaction()) {
                $db->commit();
            }
            echo json_encode(['ok' => true]);
        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            echo json_encode(['ok' => false, 'msg' => $e->getMessage()]);
        }
        break;

    case 'subadmins':
        $stmt = $db->query("
            SELECT a.id, a.name, a.email, a.phone, a.agent_code, a.referral_link, a.color_hex, a.commission_pct, a.status,
                   COUNT(u.id) AS total_members
            FROM admins a
            LEFT JOIN users u ON u.referred_by = a.id
            WHERE a.role = 'subadmin'
            GROUP BY a.id
            ORDER BY a.id ASC
        ");
        echo json_encode(['ok' => true, 'subadmins' => $stmt->fetchAll()]);
        break;

    case 'create_subadmin':
        $name = trim($data['name'] ?? '');
        $email = strtolower(trim($data['email'] ?? ''));
        $phone = trim($data['phone'] ?? '');
        $code = strtoupper(trim($data['code'] ?? ($data['agent_code'] ?? '')));
        $pass = trim($data['password'] ?? ($data['pass'] ?? 'agent123'));
        $commissionPct = (float)($data['commission_pct'] ?? ($data['commission'] ?? 15.00));
        $colorHex = trim($data['color_hex'] ?? ($data['color'] ?? '#0284c7'));

        if (empty($name) || empty($email) || empty($code)) {
            echo json_encode(['ok' => false, 'msg' => 'Name, email and agent code are required.']);
            exit;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo json_encode(['ok' => false, 'msg' => 'Invalid email address format.']);
            exit;
        }

        // Check if email already exists in admins
        $chkEmail = $db->prepare("SELECT id FROM admins WHERE email = ? LIMIT 1");
        $chkEmail->execute([$email]);
        if ($chkEmail->fetch()) {
            echo json_encode(['ok' => false, 'msg' => 'An admin or subadmin with this email already exists.']);
            exit;
        }

        // Check if agent_code already exists
        $chkCode = $db->prepare("SELECT id FROM admins WHERE agent_code = ? LIMIT 1");
        $chkCode->execute([$code]);
        if ($chkCode->fetch()) {
            echo json_encode(['ok' => false, 'msg' => 'Agent code already taken. Please choose another code.']);
            exit;
        }

        $passHash = password_hash($pass, PASSWORD_DEFAULT);
        $proto = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
        $host = $_SERVER['HTTP_HOST'] ?? 'rovixobet.com';
        $refLink = $proto . $host . '/signup.php?ref=' . urlencode($code);

        $stmt = $db->prepare("
            INSERT INTO admins (name, email, phone, password_hash, role, agent_code, referral_link, color_hex, commission_pct, status, created_at, updated_at)
            VALUES (?, ?, ?, ?, 'subadmin', ?, ?, ?, ?, 'active', NOW(), NOW())
        ");
        $stmt->execute([$name, $email, $phone, $passHash, $code, $refLink, $colorHex, $commissionPct]);
        $newId = (int)$db->lastInsertId();

        echo json_encode([
            'ok' => true,
            'msg' => 'Subadmin created successfully.',
            'id' => $newId,
            'subadmin' => [
                'id' => $newId,
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'agent_code' => $code,
                'referral_link' => $refLink,
                'color_hex' => $colorHex,
                'commission_pct' => $commissionPct,
                'status' => 'active',
                'total_members' => 0
            ]
        ]);
        break;

    case 'update_subadmin':
        $subId = (int)($data['id'] ?? 0);
        $name = trim($data['name'] ?? '');
        $email = strtolower(trim($data['email'] ?? ''));
        $phone = trim($data['phone'] ?? '');
        $code = strtoupper(trim($data['code'] ?? ($data['agent_code'] ?? '')));
        $pass = trim($data['password'] ?? ($data['pass'] ?? ''));
        $commissionPct = isset($data['commission_pct']) ? (float)$data['commission_pct'] : (isset($data['commission']) ? (float)$data['commission'] : 15.00);
        $colorHex = trim($data['color_hex'] ?? ($data['color'] ?? '#0284c7'));
        $status = in_array($data['status'] ?? '', ['active', 'suspended']) ? $data['status'] : 'active';

        if (!$subId) {
            echo json_encode(['ok' => false, 'msg' => 'Subadmin ID is required.']);
            exit;
        }

        // Verify subadmin exists
        $curr = $db->prepare("SELECT id, role FROM admins WHERE id = ? LIMIT 1");
        $curr->execute([$subId]);
        $adminRow = $curr->fetch();
        if (!$adminRow || $adminRow['role'] !== 'subadmin') {
            echo json_encode(['ok' => false, 'msg' => 'Subadmin not found or cannot edit superadmin.']);
            exit;
        }

        // Check email uniqueness excluding self
        if (!empty($email)) {
            $chk = $db->prepare("SELECT id FROM admins WHERE email = ? AND id != ? LIMIT 1");
            $chk->execute([$email, $subId]);
            if ($chk->fetch()) {
                echo json_encode(['ok' => false, 'msg' => 'Email is already used by another admin/subadmin.']);
                exit;
            }
        }

        // Check code uniqueness excluding self
        if (!empty($code)) {
            $chk = $db->prepare("SELECT id FROM admins WHERE agent_code = ? AND id != ? LIMIT 1");
            $chk->execute([$code, $subId]);
            if ($chk->fetch()) {
                echo json_encode(['ok' => false, 'msg' => 'Agent code is already used by another subadmin.']);
                exit;
            }
        }

        $proto = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
        $host = $_SERVER['HTTP_HOST'] ?? 'rovixobet.com';
        $refLink = $proto . $host . '/signup.php?ref=' . urlencode($code);

        $params = [$name, $email, $phone, $code, $refLink, $colorHex, $commissionPct, $status];
        $sql = "UPDATE admins SET name = ?, email = ?, phone = ?, agent_code = ?, referral_link = ?, color_hex = ?, commission_pct = ?, status = ?, updated_at = NOW()";

        if (!empty($pass)) {
            $sql .= ", password_hash = ?";
            $params[] = password_hash($pass, PASSWORD_DEFAULT);
        }

        $sql .= " WHERE id = ? AND role = 'subadmin'";
        $params[] = $subId;

        $db->prepare($sql)->execute($params);
        echo json_encode(['ok' => true, 'msg' => 'Subadmin updated successfully.']);
        break;

    case 'delete_subadmin':
        $subId = (int)($data['id'] ?? ($_GET['id'] ?? 0));
        if (!$subId) {
            echo json_encode(['ok' => false, 'msg' => 'Subadmin ID is required.']);
            exit;
        }

        // Verify target is indeed a subadmin (cannot delete superadmin or id 1)
        $chk = $db->prepare("SELECT id, role, name, agent_code FROM admins WHERE id = ? LIMIT 1");
        $chk->execute([$subId]);
        $target = $chk->fetch();

        if (!$target) {
            echo json_encode(['ok' => false, 'msg' => 'Subadmin record not found.']);
            exit;
        }

        if ($target['role'] !== 'subadmin' || $subId === 1) {
            echo json_encode(['ok' => false, 'msg' => 'Superadmin accounts cannot be deleted.']);
            exit;
        }

        try {
            $db->beginTransaction();
            // Clear any active sessions for this subadmin
            $db->prepare("DELETE FROM admin_sessions WHERE admin_id = ?")->execute([$subId]);
            // Re-assign or detach users linked to this subadmin (referred_by = NULL)
            $db->prepare("UPDATE users SET referred_by = NULL WHERE referred_by = ?")->execute([$subId]);
            // Detach deposits linked to this subadmin
            $db->prepare("UPDATE deposits SET subadmin_id = NULL WHERE subadmin_id = ?")->execute([$subId]);
            // Delete the subadmin row
            $db->prepare("DELETE FROM admins WHERE id = ? AND role = 'subadmin'")->execute([$subId]);
            $db->commit();
            echo json_encode(['ok' => true, 'msg' => 'Subadmin deleted successfully.']);
        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            echo json_encode(['ok' => false, 'msg' => 'Failed to delete subadmin: ' . $e->getMessage()]);
        }
        break;

    case 'withdrawals_queue':
        $stmt = $db->query("
            SELECT w.id, w.withdrawal_ref, w.user_id, w.gateway_id, w.amount, w.fee, w.net_amount,
                   w.payout_rail, w.payout_account, w.payout_name, w.status, w.reviewed_by,
                   w.reviewed_at, w.review_note, w.processed_at, w.created_at,
                   u.name AS user_name, u.email AS user_email, u.phone AS user_phone, u.balance AS user_balance,
                   a.name AS subadmin_name, a.agent_code, a.color_hex AS subadmin_color
            FROM withdrawals w
            JOIN users u ON u.id = w.user_id
            LEFT JOIN admins a ON a.id = u.referred_by
            ORDER BY w.id DESC
            LIMIT 500
        ");
        echo json_encode(['ok' => true, 'withdrawals' => $stmt->fetchAll()]);
        break;

    case 'approve_withdrawal':
        $wthId = $data['withdrawal_id'] ?? 0;
        $adminId = $_SESSION['admin_id'] ?? 1;

        if (is_numeric($wthId) && $wthId > 0) {
            $stmt = $db->prepare("SELECT * FROM withdrawals WHERE id = ? LIMIT 1");
            $stmt->execute([$wthId]);
        } else {
            $stmt = $db->prepare("SELECT * FROM withdrawals WHERE withdrawal_ref = ? LIMIT 1");
            $stmt->execute([$wthId]);
        }
        $wth = $stmt->fetch();

        if (!$wth || $wth['status'] !== 'pending') {
            echo json_encode(['ok' => false, 'msg' => 'Pending withdrawal request not found or already processed.']);
            exit;
        }

        if (!$db->inTransaction()) {
            $db->beginTransaction();
        }
        try {
            $db->prepare("
                UPDATE withdrawals 
                SET status = 'approved', reviewed_by = ?, reviewed_at = NOW(), processed_at = NOW() 
                WHERE id = ?
            ")->execute([$adminId, $wth['id']]);

            // Create notification for user
            $notifTitle = 'Withdrawal Approved!';
            $notifBody = 'Your withdrawal of GHS ' . number_format($wth['amount'], 2) . ' (' . $wth['withdrawal_ref'] . ') to ' . $wth['payout_rail'] . ' (' . $wth['payout_account'] . ') has been approved and paid out.';
            $db->prepare("
                INSERT INTO user_notifications (user_id, type, icon, title, body, href, cta_label, is_read, created_at)
                VALUES (?, 'wallet', 'circle-check', ?, ?, 'profile.php', 'View balance', 0, NOW())
            ")->execute([$wth['user_id'], $notifTitle, $notifBody]);

            if ($db->inTransaction()) {
                $db->commit();
            }
            echo json_encode(['ok' => true, 'msg' => 'Withdrawal approved successfully.']);
        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            echo json_encode(['ok' => false, 'msg' => $e->getMessage()]);
        }
        break;

    case 'decline_withdrawal':
        $wthId = $data['withdrawal_id'] ?? 0;
        $reason = trim($data['reason'] ?? 'Withdrawal declined by administrator.');
        $adminId = $_SESSION['admin_id'] ?? 1;

        if (is_numeric($wthId) && $wthId > 0) {
            $stmt = $db->prepare("SELECT * FROM withdrawals WHERE id = ? LIMIT 1");
            $stmt->execute([$wthId]);
        } else {
            $stmt = $db->prepare("SELECT * FROM withdrawals WHERE withdrawal_ref = ? LIMIT 1");
            $stmt->execute([$wthId]);
        }
        $wth = $stmt->fetch();

        if (!$wth || $wth['status'] !== 'pending') {
            echo json_encode(['ok' => false, 'msg' => 'Pending withdrawal request not found or already processed.']);
            exit;
        }

        if (!$db->inTransaction()) {
            $db->beginTransaction();
        }
        try {
            // Update status to declined and set review_note
            $db->prepare("
                UPDATE withdrawals 
                SET status = 'declined', review_note = ?, reviewed_by = ?, reviewed_at = NOW() 
                WHERE id = ?
            ")->execute([$reason, $adminId, $wth['id']]);

            // Refund deducted amount back to user's balance
            $refundAmt = (float)$wth['amount'];
            $db->prepare("UPDATE users SET balance = balance + ? WHERE id = ?")->execute([$refundAmt, $wth['user_id']]);

            $newBal = (float)$db->query("SELECT balance FROM users WHERE id = {$wth['user_id']}")->fetchColumn();

            // Record refund in wallet_ledger
            $db->prepare("
                INSERT INTO wallet_ledger (user_id, type, ref_table, ref_id, amount, balance_after, description, created_at)
                VALUES (?, 'adjustment', 'withdrawals', ?, ?, ?, ?, NOW())
            ")->execute([
                $wth['user_id'],
                $wth['id'],
                $refundAmt,
                $newBal,
                'Refund for declined withdrawal ' . $wth['withdrawal_ref'] . ': ' . $reason
            ]);

            // Notify user of decline with stated reason
            $notifTitle = 'Withdrawal Declined';
            $notifBody = 'Your withdrawal of GHS ' . number_format($wth['amount'], 2) . ' (' . $wth['withdrawal_ref'] . ') was declined. Reason: ' . $reason . '. GHS ' . number_format($refundAmt, 2) . ' has been refunded back to your balance.';
            $db->prepare("
                INSERT INTO user_notifications (user_id, type, icon, title, body, href, cta_label, is_read, created_at)
                VALUES (?, 'wallet', 'circle-xmark', ?, ?, 'profile.php', 'View balance', 0, NOW())
            ")->execute([$wth['user_id'], $notifTitle, $notifBody]);

            if ($db->inTransaction()) {
                $db->commit();
            }
            echo json_encode(['ok' => true, 'msg' => 'Withdrawal declined and refunded.']);
        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            echo json_encode(['ok' => false, 'msg' => $e->getMessage()]);
        }
        break;

    case 'approve_kyc_stage':
        $userId = (int)($data['user_id'] ?? 0);
        $userEmail = trim($data['user_email'] ?? '');
        $stmt = $userId > 0 
            ? $db->prepare("SELECT id, name, email, kyc_step, kyc_status FROM users WHERE id = ? LIMIT 1")
            : $db->prepare("SELECT id, name, email, kyc_step, kyc_status FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$userId > 0 ? $userId : $userEmail]);
        $u = $stmt->fetch();
        if (!$u) {
            echo json_encode(['ok' => false, 'msg' => 'User not found.']);
            exit;
        }

        $curStep = (int)($u['kyc_step'] ?? 0);
        $newStep = min(3, $curStep + 1);
        $newStatus = ($newStep >= 3) ? 'verified' : "verified_{$newStep}";

        $db->prepare("
            UPDATE users 
            SET kyc_step = ?, kyc_status = ?, kyc_notes = 'Approved by admin team'
            WHERE id = ?
        ")->execute([$newStep, $newStatus, $u['id']]);

        // Send approval alert to user
        $title = ($newStep >= 3) ? 'Account Fully Verified! 🎉' : "Stage {$newStep} Verification Approved!";
        $body = ($newStep >= 3)
            ? 'Congratulations! All 3 verification stages have been approved by the team. Withdrawals are now fully unlocked on your account.'
            : "Stage {$newStep} verification has been approved by the team. You can proceed to Stage " . ($newStep + 1) . ".";

        $db->prepare("
            INSERT INTO user_notifications (user_id, type, icon, title, body, href, cta_label, is_read, created_at)
            VALUES (?, 'account', 'shield-halved', ?, ?, 'profile.php#verification', 'View Status', 0, NOW())
        ")->execute([$u['id'], $title, $body]);

        echo json_encode([
            'ok' => true,
            'kyc_step' => $newStep,
            'kyc_status' => $newStatus,
            'msg' => "User Stage $newStep verification approved successfully."
        ]);
        break;

    case 'reject_kyc_stage':
        $userId = (int)($data['user_id'] ?? 0);
        $userEmail = trim($data['user_email'] ?? '');
        $reason = trim($data['reason'] ?? 'Verification rejected. Please re-submit.');

        $stmt = $userId > 0 
            ? $db->prepare("SELECT id, name, email, kyc_step, kyc_status FROM users WHERE id = ? LIMIT 1")
            : $db->prepare("SELECT id, name, email, kyc_step, kyc_status FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$userId > 0 ? $userId : $userEmail]);
        $u = $stmt->fetch();
        if (!$u) {
            echo json_encode(['ok' => false, 'msg' => 'User not found.']);
            exit;
        }

        $curStep = (int)($u['kyc_step'] ?? 0);
        $newStatus = ($curStep === 0) ? 'unverified' : "verified_{$curStep}";

        $db->prepare("
            UPDATE users 
            SET kyc_status = ?, kyc_notes = ?
            WHERE id = ?
        ")->execute([$newStatus, $reason, $u['id']]);

        // Send rejection notice
        $db->prepare("
            INSERT INTO user_notifications (user_id, type, icon, title, body, href, cta_label, is_read, created_at)
            VALUES (?, 'account', 'circle-xmark', 'Verification Stage Declined', ?, 'profile.php#verification', 'Review', 0, NOW())
        ")->execute([$u['id'], "Your verification was not approved. Reason: $reason. Please click to re-submit."]);

        echo json_encode([
            'ok' => true,
            'kyc_step' => $curStep,
            'kyc_status' => $newStatus,
            'msg' => 'Verification request rejected.'
        ]);
        break;

    default:
        echo json_encode(['ok' => false, 'msg' => 'Unknown admin action']);
        break;
}
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'ok' => false,
        'msg' => 'Server / Database Error: ' . $e->getMessage()
    ]);
}

