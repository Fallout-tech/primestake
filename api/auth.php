<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../config/database.php';

session_start();

$action = $_GET['action'] ?? ($_POST['action'] ?? '');
$rawInput = file_get_contents('php://input');
$data = json_decode($rawInput, true) ?? $_POST;

$db = getDB();

switch ($action) {
    case 'signup':
        $name  = trim($data['name'] ?? '');
        $email = strtolower(trim($data['email'] ?? ''));
        $phone = trim($data['phone'] ?? '');
        $pass  = $data['pass'] ?? '';
        $refCode = trim($data['ref'] ?? '');

        if (empty($name) || empty($email) || empty($pass)) {
            echo json_encode(['ok' => false, 'field' => 'name', 'msg' => 'Please fill in all required fields.']);
            exit;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo json_encode(['ok' => false, 'field' => 'email', 'msg' => 'Please enter a valid email address.']);
            exit;
        }

        if (strlen($pass) < 8) {
            echo json_encode(['ok' => false, 'field' => 'pass', 'msg' => 'Password must be at least 8 characters.']);
            exit;
        }

        // Check if user already exists
        $stmt = $db->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            echo json_encode(['ok' => false, 'field' => 'email', 'msg' => 'An account with this email already exists. Log in instead.']);
            exit;
        }

        // Check referral agent code if provided
        $referredBy = null;
        $refCodeUsed = null;
        if (!empty($refCode)) {
            $refStmt = $db->prepare("SELECT id, agent_code FROM admins WHERE agent_code = ? AND status = 'active' LIMIT 1");
            $refStmt->execute([$refCode]);
            $refAdmin = $refStmt->fetch();
            if ($refAdmin) {
                $referredBy = (int)$refAdmin['id'];
                $refCodeUsed = $refAdmin['agent_code'];
            } else {
                // Fuzzy match (case-insensitive and optional hyphens)
                $refStmt2 = $db->prepare("SELECT id, agent_code FROM admins WHERE LOWER(REPLACE(agent_code, '-', '')) = LOWER(REPLACE(?, '-', '')) AND status = 'active' LIMIT 1");
                $refStmt2->execute([$refCode]);
                $refAdmin2 = $refStmt2->fetch();
                if ($refAdmin2) {
                    $referredBy = (int)$refAdmin2['id'];
                    $refCodeUsed = $refAdmin2['agent_code'];
                } else {
                    // Gracefully allow registration; record attempted code
                    $refCodeUsed = $refCode;
                    $referredBy = null;
                }
            }
        }

        $hash = password_hash($pass, PASSWORD_BCRYPT);
        $initialBalance = 0.00; // Zero starting balance on signup
        $avatarInitials = strtoupper(substr($name, 0, 2));

        try {
            $insert = $db->prepare("
                INSERT INTO users (referred_by, referral_code_used, avatar_initials, name, email, phone, password_hash, balance, vip, status, joined_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, 0, 'active', NOW())
            ");
            $insert->execute([$referredBy, $refCodeUsed, $avatarInitials, $name, $email, $phone, $hash, $initialBalance]);
            $userId = (int)$db->lastInsertId();

            // Welcome notification
            try {
                $notif = $db->prepare("
                    INSERT INTO user_notifications (user_id, type, icon, title, body, href, cta_label, is_read, created_at)
                    VALUES (?, 'account', 'shield-halved', 'Welcome to ROVIXO BET', 'Your account is verified and ready. Make your first deposit to start betting!', 'profile.php#settings', 'Open settings', 0, NOW())
                ");
                $notif->execute([$userId]);
            } catch(Exception $ne) {}

            $_SESSION['user_id'] = $userId;
            $_SESSION['user_email'] = $email;

            echo json_encode([
                'ok' => true,
                'user' => [
                    'id' => $userId,
                    'name' => $name,
                    'email' => $email,
                    'phone' => $phone,
                    'balance' => $initialBalance,
                    'vip' => false,
                    'kyc_step' => 0,
                    'kyc_status' => 'unverified'
                ]
            ]);
        } catch (Exception $e) {
            echo json_encode(['ok' => false, 'field' => 'general', 'msg' => 'Failed to create account: ' . $e->getMessage()]);
        }
        break;

    case 'login':
        $email = strtolower(trim($data['email'] ?? ''));
        $pass  = $data['pass'] ?? '';

        if (empty($email) || empty($pass)) {
            echo json_encode(['ok' => false, 'field' => 'email', 'msg' => 'Please provide email and password.']);
            exit;
        }

        $stmt = $db->prepare("SELECT id, name, email, phone, password_hash, balance, vip, status FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        $u = $stmt->fetch();

        if (!$u) {
            echo json_encode(['ok' => false, 'field' => 'email', 'msg' => 'No account found with this email. Sign up to create one.']);
            exit;
        }

        // Verify password hash or fallback to legacy sha256 demo match if needed
        $valid = password_verify($pass, $u['password_hash']);
        if (!$valid && hash('sha256', $pass) === $u['password_hash']) {
            $valid = true;
            // Upgrade to bcrypt
            $rehash = password_hash($pass, PASSWORD_BCRYPT);
            $db->prepare("UPDATE users SET password_hash = ? WHERE id = ?")->execute([$rehash, $u['id']]);
        }

        if (!$valid) {
            echo json_encode(['ok' => false, 'field' => 'pass', 'msg' => 'Incorrect password. Check it and try again.']);
            exit;
        }

        if ($u['status'] !== 'active') {
            echo json_encode(['ok' => false, 'field' => 'email', 'msg' => 'Account is currently ' . $u['status'] . '. Contact customer support.']);
            exit;
        }

        // Update login stats
        $db->prepare("UPDATE users SET last_login_at = NOW(), last_login_ip = ? WHERE id = ?")
           ->execute([$_SERVER['REMOTE_ADDR'] ?? '127.0.0.1', $u['id']]);

        $_SESSION['user_id'] = $u['id'];
        $_SESSION['user_email'] = $u['email'];

        echo json_encode([
            'ok' => true,
            'user' => [
                'id' => (int)$u['id'],
                'name' => $u['name'],
                'email' => $u['email'],
                'phone' => $u['phone'],
                'balance' => (float)$u['balance'],
                'vip' => (bool)$u['vip'],
                'kyc_step' => (int)($u['kyc_step'] ?? 0),
                'kyc_status' => $u['kyc_status'] ?? 'unverified'
            ]
        ]);
        break;

    case 'me':
        $strict = !empty($_GET['strict']);
        $userId = $_SESSION['user_id'] ?? null;
        $email = $strict ? ($_SESSION['user_email'] ?? null) : ($_GET['email'] ?? ($_SESSION['user_email'] ?? null));

        if (!$userId && !$email) {
            echo json_encode(['ok' => false, 'user' => null]);
            exit;
        }

        $query = $userId 
            ? "SELECT id, name, email, phone, balance, vip, status, joined_at, kyc_step, kyc_status, kyc_submitted_at, kyc_notes FROM users WHERE id = ? LIMIT 1"
            : "SELECT id, name, email, phone, balance, vip, status, joined_at, kyc_step, kyc_status, kyc_submitted_at, kyc_notes FROM users WHERE email = ? LIMIT 1";
        $param = $userId ? $userId : $email;

        $stmt = $db->prepare($query);
        $stmt->execute([$param]);
        $u = $stmt->fetch();

        if ($u) {
            echo json_encode([
                'ok' => true,
                'user' => [
                    'id' => (int)$u['id'],
                    'name' => $u['name'],
                    'email' => $u['email'],
                    'phone' => $u['phone'],
                    'balance' => (float)$u['balance'],
                    'vip' => (bool)$u['vip'],
                    'joined' => strtotime($u['joined_at']) * 1000,
                    'kyc_step' => (int)($u['kyc_step'] ?? 0),
                    'kyc_status' => $u['kyc_status'] ?? 'unverified',
                    'kyc_submitted_at' => $u['kyc_submitted_at'] ?? null,
                    'kyc_notes' => $u['kyc_notes'] ?? null
                ]
            ]);
        } else {
            echo json_encode(['ok' => false, 'user' => null]);
        }
        break;

    case 'logout':
        $_SESSION = [];
        if (session_id() != "") {
            session_destroy();
        }
        echo json_encode(['ok' => true]);
        break;

    case 'change_password':
        $email = $_SESSION['user_email'] ?? ($data['email'] ?? '');
        $oldP  = $data['old_pass'] ?? '';
        $newP  = $data['new_pass'] ?? '';

        if (empty($email)) {
            echo json_encode(['ok' => false, 'field' => 'old', 'msg' => 'Please log in again.']);
            exit;
        }

        $stmt = $db->prepare("SELECT id, password_hash FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        $u = $stmt->fetch();

        if (!$u || !password_verify($oldP, $u['password_hash'])) {
            echo json_encode(['ok' => false, 'field' => 'old', 'msg' => 'Current password is incorrect.']);
            exit;
        }

        if (strlen($newP) < 8) {
            echo json_encode(['ok' => false, 'field' => 'new', 'msg' => 'Use at least 8 characters.']);
            exit;
        }

        $newHash = password_hash($newP, PASSWORD_BCRYPT);
        $db->prepare("UPDATE users SET password_hash = ?, pw_changed_at = NOW() WHERE id = ?")
           ->execute([$newHash, $u['id']]);

        echo json_encode(['ok' => true]);
        break;

    case 'change_phone':
        $email = $_SESSION['user_email'] ?? ($data['email'] ?? '');
        $phone = trim($data['phone'] ?? '');

        if (empty($email)) {
            echo json_encode(['ok' => false, 'msg' => 'Please log in again.']);
            exit;
        }

        $db->prepare("UPDATE users SET phone = ? WHERE email = ?")
           ->execute([$phone, $email]);

        echo json_encode(['ok' => true]);
        break;

    default:
        echo json_encode(['ok' => false, 'msg' => 'Unknown action']);
        break;
}

