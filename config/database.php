<?php
// ============================================================
//  PRIME STAKE — Database Configuration (Supabase PostgreSQL / Local MySQL)
// ============================================================

date_default_timezone_set('Africa/Accra');

// Detect whether running in local development environment (localhost) or cloud/Vercel
$httpHost = $_SERVER['HTTP_HOST'] ?? ($_SERVER['SERVER_NAME'] ?? '');
$isVercel = !empty($_ENV['VERCEL']) || !empty(getenv('VERCEL'));

if (!empty($httpHost)) {
    $hostOnly = strtolower(preg_replace('/:\d+$/', '', $httpHost));
    $isPrivateIp = filter_var($hostOnly, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)
        && !filter_var($hostOnly, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE);
    $isLocalhost = (
        $hostOnly === 'localhost' ||
        $hostOnly === '127.0.0.1' ||
        $hostOnly === '::1' ||
        substr($hostOnly, -6) === '.local' ||
        $isPrivateIp
    );
} else {
    $isLocalhost = (empty($_ENV['USE_ONLINE_DB']) && empty(getenv('USE_ONLINE_DB')) && !$isVercel);
}

$envDbUrl = getenv('DATABASE_URL') ?: ($_ENV['DATABASE_URL'] ?? (getenv('SUPABASE_DB_URL') ?: ($_ENV['SUPABASE_DB_URL'] ?? '')));
$forcePg  = !empty($envDbUrl) || !empty(getenv('USE_SUPABASE_PG')) || !empty($_ENV['USE_SUPABASE_PG']) || $isVercel || !$isLocalhost;

if ($forcePg) {
    define('DB_DRIVER', 'pgsql');
    if (!empty($envDbUrl)) {
        $parts = parse_url($envDbUrl);
        define('DB_HOST', $parts['host'] ?? 'aws-0-eu-west-1.pooler.supabase.com');
        define('DB_PORT', (string)($parts['port'] ?? 5432));
        define('DB_NAME', ltrim($parts['path'] ?? '/postgres', '/'));
        define('DB_USER', urldecode($parts['user'] ?? 'postgres.oqxqjznlvjzsxsikybla'));
        define('DB_PASS', urldecode($parts['pass'] ?? ''));
    } else {
        define('DB_HOST', getenv('PG_HOST') ?: ($_ENV['PG_HOST'] ?? 'aws-0-eu-west-1.pooler.supabase.com'));
        define('DB_PORT', getenv('PG_PORT') ?: ($_ENV['PG_PORT'] ?? '5432'));
        define('DB_NAME', getenv('PG_NAME') ?: ($_ENV['PG_NAME'] ?? 'postgres'));
        define('DB_USER', getenv('PG_USER') ?: ($_ENV['PG_USER'] ?? 'postgres.oqxqjznlvjzsxsikybla'));
        define('DB_PASS', getenv('PG_PASS') ?: ($_ENV['PG_PASS'] ?? ''));
    }
} else {
    define('DB_DRIVER', 'mysql');
    define('DB_HOST',   'localhost');
    define('DB_PORT',   '3306');
    define('DB_NAME',   'prime');
    define('DB_USER',   'root');
    define('DB_PASS',   '');
}

define('DB_CHARSET', 'utf8mb4');

if (!class_exists('PgCompatiblePDO')) {
    class PgCompatiblePDO extends PDO {
        #[\ReturnTypeWillChange]
        public function lastInsertId(?string $name = null) {
            if ($name !== null) {
                return parent::lastInsertId($name);
            }
            try {
                $stmt = $this->query('SELECT LASTVAL()');
                $val = $stmt ? $stmt->fetchColumn() : false;
                return $val !== false ? (string)$val : '0';
            } catch (Throwable $e) {
                return '0';
            }
        }
    }
}

function getDB(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        try {
            if (DB_DRIVER === 'pgsql') {
                $dsn = 'pgsql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';sslmode=require';
                $pdo = new PgCompatiblePDO($dsn, DB_USER, DB_PASS, $options);
                $pdo->exec("SET TIME ZONE 'UTC'");
            } else {
                $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
                $options[PDO::MYSQL_ATTR_INIT_COMMAND] = "SET time_zone = '+00:00', SQL_BIG_SELECTS = 1, MAX_JOIN_SIZE = 18446744073709551615";
                $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
                $pdo->exec("SET time_zone = '+00:00'");
                $pdo->exec("SET SQL_BIG_SELECTS = 1");
                $pdo->exec("SET MAX_JOIN_SIZE = 18446744073709551615");
            }
        } catch (PDOException $e) {
            http_response_code(503);
            die(json_encode(['ok' => false, 'msg' => 'Database unavailable. Please try again shortly.']));
        }
    }
    return $pdo;
}

function isPgSQL(?PDO $db = null): bool {
    if ($db !== null) {
        try {
            return $db->getAttribute(PDO::ATTR_DRIVER_NAME) === 'pgsql';
        } catch (Throwable $e) {}
    }
    return DB_DRIVER === 'pgsql';
}

function dbTableColumns(PDO $db, string $table): array {
    if (isPgSQL($db)) {
        $stmt = $db->prepare("SELECT column_name FROM information_schema.columns WHERE table_schema = 'public' AND table_name = ?");
        $stmt->execute([$table]);
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
    $safeTable = preg_replace('/[^a-zA-Z0-9_]/', '', $table);
    return $db->query("SHOW COLUMNS FROM `{$safeTable}`")->fetchAll(PDO::FETCH_COLUMN);
}

/**
 * Automatically approve user's KYC verification stage upon successful payment
 */
function checkAndAutoApproveKyc(PDO $db, string $depRef, int $userId): bool {
    if (strpos($depRef, 'KYC-S') === 0 || strpos($depRef, 'KYC-') === 0) {
        preg_match('/KYC-S?(\d)/i', $depRef, $mStage);
        $stage = !empty($mStage[1]) ? (int)$mStage[1] : 0;

        $stmt = $db->prepare("SELECT id, kyc_step, kyc_status FROM users WHERE id = ? LIMIT 1");
        $stmt->execute([$userId]);
        $u = $stmt->fetch();
        if ($u) {
            $curStep = (int)($u['kyc_step'] ?? 0);
            $targetStage = $stage > 0 ? $stage : min(3, $curStep + 1);
            $newStep = max($curStep + 1, $targetStage);
            if ($newStep > 3) $newStep = 3;
            $newStatus = ($newStep >= 3) ? 'verified' : "verified_{$newStep}";

            $note = ($newStep >= 3)
                ? "Fully verified via payment ($depRef)"
                : "Stage $newStep approved via payment ($depRef)";

            $db->prepare("
                UPDATE users 
                SET kyc_step = ?, kyc_status = ?, kyc_notes = ? 
                WHERE id = ?
            ")->execute([$newStep, $newStatus, $note, $userId]);

            $title = ($newStep >= 3) ? 'Account Fully Verified!' : "Stage {$newStep} Verified!";
            $body = ($newStep >= 3)
                ? 'Congratulations! All 3 verification stages have been approved. Withdrawals are now fully unlocked!'
                : "Your Stage {$newStep} verification payment was confirmed and approved automatically.";

            $db->prepare("
                INSERT INTO user_notifications (user_id, type, icon, title, body, href, cta_label, is_read, created_at)
                VALUES (?, 'account', 'shield-check', ?, ?, 'profile.php#verification', 'View Verification', 0, NOW())
            ")->execute([$userId, $title, $body]);
            return true;
        }
    }
    return false;
}
