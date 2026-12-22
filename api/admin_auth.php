<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../config/database.php';

session_start();

$action = $_GET['action'] ?? ($_POST['action'] ?? '');
$rawInput = file_get_contents('php://input');
$data = json_decode($rawInput, true) ?? $_POST;

$db = getDB();

switch ($action) {
    case 'login':
        $email = strtolower(trim($data['email'] ?? ''));
        $pass  = $data['password'] ?? ($data['pass'] ?? '');

        if (empty($email) || empty($pass)) {
            echo json_encode(['ok' => false, 'msg' => 'Email and password are required.']);
            exit;
        }

        $stmt = $db->prepare("SELECT id, name, email, role, agent_code, color_hex, commission_pct, status, password_hash FROM admins WHERE email = ? OR (email = 'admin@rovixo.com' AND ? = 'admin@rovixobet.com') LIMIT 1");
        $stmt->execute([$email, $email]);
        $admin = $stmt->fetch();

        if (!$admin) {
            echo json_encode(['ok' => false, 'msg' => 'Invalid credentials.']);
            exit;
        }

        if ($admin['status'] !== 'active') {
            echo json_encode(['ok' => false, 'msg' => 'Admin account is currently ' . $admin['status'] . '.']);
            exit;
        }

        if (!password_verify($pass, $admin['password_hash'])) {
            echo json_encode(['ok' => false, 'msg' => 'Invalid credentials.']);
            exit;
        }

        // Record session in admin_sessions table safely
        $token = bin2hex(random_bytes(32));
        $tokenHash = hash('sha256', $token);
        $expires = date('Y-m-d H:i:s', time() + 86400 * 7); // 7 days
        $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
        $ua = substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 250);

        try {
            $cols = dbTableColumns($db, 'admin_sessions');
            $tokenCol = in_array('token_hash', $cols) ? 'token_hash' : (in_array('session_token', $cols) ? 'session_token' : 'token_hash');
            $valToStore = ($tokenCol === 'token_hash') ? $tokenHash : $token;

            $db->prepare("INSERT INTO admin_sessions (admin_id, {$tokenCol}, ip_address, user_agent, expires_at) VALUES (?, ?, ?, ?, ?)")
               ->execute([$admin['id'], $valToStore, $ip, $ua, $expires]);
        } catch (Throwable $se) {}

        try {
            $db->prepare("UPDATE admins SET last_login_at = NOW(), last_login_ip = ? WHERE id = ?")
               ->execute([$ip, $admin['id']]);
        } catch (Throwable $ue) {}

        $_SESSION['admin_id'] = (int)$admin['id'];
        $_SESSION['admin_token'] = $token;
        $_SESSION['admin_role'] = $admin['role'];
        $_SESSION['admin_code'] = $admin['agent_code'];
        $_SESSION['admin_name'] = $admin['name'];
        $_SESSION['admin_logged_in'] = true;

        echo json_encode([
            'ok' => true,
            'token' => $token,
            'admin' => [
                'id' => (int)$admin['id'],
                'name' => $admin['name'],
                'email' => $admin['email'],
                'role' => $admin['role'],
                'agent_code' => $admin['agent_code'],
                'color' => $admin['color_hex']
            ]
        ]);
        break;

    case 'verify':
        $token = $_SERVER['HTTP_AUTHORIZATION'] ?? ($data['token'] ?? ($_SESSION['admin_token'] ?? ''));
        $token = str_replace('Bearer ', '', $token);

        if (empty($token)) {
            echo json_encode(['ok' => false, 'msg' => 'No session token']);
            exit;
        }

        try {
            $tokenHash = hash('sha256', $token);
            $cols = dbTableColumns($db, 'admin_sessions');
            $tokenCol = in_array('token_hash', $cols) ? 'token_hash' : 'session_token';

            $stmt = $db->prepare("
                SELECT a.id, a.name, a.email, a.role, a.agent_code, a.color_hex, a.status
                FROM admin_sessions s
                JOIN admins a ON a.id = s.admin_id
                WHERE (s.{$tokenCol} = ? OR s.{$tokenCol} = ?) AND s.expires_at > NOW() AND a.status = 'active'
                LIMIT 1
            ");
            $stmt->execute([$tokenHash, $token]);
            $admin = $stmt->fetch();
        } catch (Throwable $ve) {
            $admin = null;
        }

        if ($admin) {
            echo json_encode([
                'ok' => true,
                'admin' => [
                    'id' => (int)$admin['id'],
                    'name' => $admin['name'],
                    'email' => $admin['email'],
                    'role' => $admin['role'],
                    'agent_code' => $admin['agent_code'],
                    'color' => $admin['color_hex']
                ]
            ]);
        } else {
            echo json_encode(['ok' => false, 'msg' => 'Session expired']);
        }
        break;

    case 'logout':
        $token = $_SERVER['HTTP_AUTHORIZATION'] ?? ($data['token'] ?? ($_SESSION['admin_token'] ?? ''));
        $token = str_replace('Bearer ', '', $token);
        if ($token) {
            $db->prepare("DELETE FROM admin_sessions WHERE session_token = ?")->execute([$token]);
        }
        $_SESSION = [];
        if (session_id() != "") session_destroy();
        echo json_encode(['ok' => true]);
        break;

    default:
        echo json_encode(['ok' => false, 'msg' => 'Unknown action']);
        break;
}

