<?php
/**
 * Secure Session, Authentication & CSRF Module for Deposit System
 */

require_once __DIR__ . '/functions.php';

function startSecureDepositSession(): void {
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    if (!headers_sent()) {
        $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || ((int)($_SERVER['SERVER_PORT'] ?? 80) === 443);
        ini_set('session.use_only_cookies', '1');
        ini_set('session.use_strict_mode', '1');
        session_set_cookie_params([
            'lifetime' => 0,
            'path'     => '/',
            'secure'   => $isHttps,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }
    session_start();
}

function getDepositCsrfToken(): string {
    startSecureDepositSession();
    if (empty($_SESSION['deposit_csrf_token']) || !is_string($_SESSION['deposit_csrf_token'])) {
        $_SESSION['deposit_csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['deposit_csrf_token'];
}

function verifyDepositCsrfToken(?string $provided): bool {
    startSecureDepositSession();
    $stored = $_SESSION['deposit_csrf_token'] ?? '';
    if (!is_string($stored) || $stored === '' || !is_string($provided) || $provided === '') {
        return false;
    }
    return hash_equals($stored, $provided);
}

/**
 * Authorizes an active player using the server-side PHP session.
 * Never trusts client-submitted user IDs, emails, or balances.
 */
function requireAuthenticatedUser(PDO $db, bool $isApi = false): array {
    startSecureDepositSession();
    $userId = (int)($_SESSION['user_id'] ?? 0);

    if ($userId <= 0) {
        if ($isApi) {
            jsonResponse(['ok' => false, 'code' => 'UNAUTHENTICATED', 'msg' => 'Your session has expired. Please log in again.'], 401);
        }
        header('Location: ../login.php?next=' . urlencode('deposit/index.php'));
        exit;
    }

    $stmt = $db->prepare("SELECT id, name, email, phone, balance, status, referred_by FROM users WHERE id = ? LIMIT 1");
    $stmt->execute([$userId]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user || $user['status'] !== 'active') {
        $_SESSION = [];
        if ($isApi) {
            jsonResponse(['ok' => false, 'code' => 'UNAUTHORIZED', 'msg' => 'Account unavailable or inactive.'], 403);
        }
        header('Location: ../login.php');
        exit;
    }

    return $user;
}

/**
 * Authorizes a non-subadmin administrator for deposit verification actions.
 */
function requireDepositAdmin(PDO $db, bool $isApi = false): array {
    startSecureDepositSession();
    $adminId = (int)($_SESSION['admin_id'] ?? 0);

    // Also support Bearer token authentication against admin_sessions
    if ($adminId <= 0) {
        $authHdr = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
        $token = trim(str_replace('Bearer ', '', $authHdr));
        if ($token !== '') {
            try {
                $tokenHash = hash('sha256', $token);
                $cols = dbTableColumns($db, 'admin_sessions');
                $tokenCol = in_array('token_hash', $cols, true) ? 'token_hash' : 'session_token';
                $stmt = $db->prepare("
                    SELECT a.id
                    FROM admin_sessions s
                    JOIN admins a ON a.id = s.admin_id
                    WHERE (s.{$tokenCol} = ? OR s.{$tokenCol} = ?) AND s.expires_at > NOW() AND a.status = 'active'
                    LIMIT 1
                ");
                $stmt->execute([$tokenHash, $token]);
                $adminId = (int)$stmt->fetchColumn();
            } catch (Throwable $e) {
                $adminId = 0;
            }
        }
    }

    if ($adminId <= 0) {
        if ($isApi) {
            jsonResponse(['ok' => false, 'msg' => 'Administrator authentication required.'], 401);
        }
        header('Location: ../../admin/login.php');
        exit;
    }

    $stmt = $db->prepare("SELECT id, name, email, role, status FROM admins WHERE id = ? LIMIT 1");
    $stmt->execute([$adminId]);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$admin || $admin['status'] !== 'active') {
        if ($isApi) {
            jsonResponse(['ok' => false, 'msg' => 'Administrator account is inactive.'], 403);
        }
        header('Location: ../../admin/login.php');
        exit;
    }

    if ($admin['role'] === 'subadmin') {
        if ($isApi) {
            jsonResponse(['ok' => false, 'msg' => 'Subadmins have view-only access and cannot verify deposits.'], 403);
        }
        http_response_code(403);
        echo 'Subadmins have view-only access.';
        exit;
    }

    return $admin;
}
