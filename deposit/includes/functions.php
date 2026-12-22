<?php
/**
 * Deposit Module Shared Helper Functions
 */

function h($str): string {
    return htmlspecialchars((string)$str, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function jsonResponse(array $payload, int $statusCode = 200): void {
    if (!headers_sent()) {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    }
    echo json_encode($payload, JSON_UNESCAPED_SLASHES);
    exit;
}

/**
 * Ensures the deposits table and payment_gateways table have the columns
 * and default Manual Mobile Money configuration required by this module.
 */
function ensureDepositSchema(PDO $db): void {
    static $done = false;
    if ($done) return;
    $done = true;

    try {
        if (!function_exists('isPgSQL') || !isPgSQL($db)) {
            $cols = dbTableColumns($db, 'deposits');
        $alters = [];
        if (!in_array('network', $cols, true)) {
            $alters[] = "ADD COLUMN `network` varchar(40) DEFAULT NULL AFTER `gateway_id`";
        }
        if (!in_array('receiving_number', $cols, true)) {
            $alters[] = "ADD COLUMN `receiving_number` varchar(40) DEFAULT NULL AFTER `payer_account`";
        }
        if (!in_array('updated_at', $cols, true)) {
            $alters[] = "ADD COLUMN `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp() AFTER `created_at`";
        }
        if (!empty($alters)) {
            $db->exec("ALTER TABLE `deposits` " . implode(', ', $alters));
        }
        }
    } catch (Throwable $e) {
        // Non-fatal on restricted DB hosts; backend adapts gracefully
    }

    try {
        $stmt = $db->prepare("SELECT id FROM payment_gateways WHERE slug = 'manual-momo' LIMIT 1");
        $stmt->execute();
        if (!$stmt->fetchColumn()) {
            // Pull default receiving numbers from existing mtn-momo / telecel-cash rows if available
            $mtnNum = '024 000 9900';
            $mtnName = 'ROVIXO GAMING LTD';
            $telNum = '020 000 8800';
            $telName = 'ROVIXO GAMING LTD';

            try {
                $rows = $db->query("SELECT slug, config_json FROM payment_gateways WHERE slug IN ('mtn-momo', 'telecel-cash')")->fetchAll(PDO::FETCH_ASSOC);
                foreach ($rows as $r) {
                    $c = !empty($r['config_json']) ? json_decode($r['config_json'], true) : [];
                    if ($r['slug'] === 'mtn-momo' && is_array($c)) {
                        if (!empty($c['merchant_number'])) $mtnNum = $c['merchant_number'];
                        if (!empty($c['merchant_name'])) $mtnName = $c['merchant_name'];
                    }
                    if ($r['slug'] === 'telecel-cash' && is_array($c)) {
                        if (!empty($c['merchant_number'])) $telNum = $c['merchant_number'];
                        if (!empty($c['merchant_name'])) $telName = $c['merchant_name'];
                    }
                }
            } catch (Throwable $ignore) {}

            $defaultConfig = json_encode([
                'paymentUrl'   => 'deposit/',
                'instructions' => 'Premium Multi-Step Mobile Money Deposit (MTN Mobile Money & Telecel Cash)',
                'networks'     => [
                    'mtn' => [
                        'enabled'           => true,
                        'name'              => 'MTN Mobile Money',
                        'short_name'        => 'MTN MoMo',
                        'receiving_number'  => $mtnNum,
                        'account_name'      => $mtnName,
                        'ussd_code'         => '*170#',
                        'ussd_instructions' => 'Dial *170#, choose 1 (Transfer Money), choose 1 (MoMo User), enter the receiving number, enter the deposit amount, and confirm with your PIN.'
                    ],
                    'telecel' => [
                        'enabled'           => true,
                        'name'              => 'Telecel Cash',
                        'short_name'        => 'Telecel Cash',
                        'receiving_number'  => $telNum,
                        'account_name'      => $telName,
                        'ussd_code'         => '*110#',
                        'ussd_instructions' => 'Dial *110#, choose 1 (Send Money), select Telecel Cash, enter the receiving number, enter the deposit amount, and confirm with your PIN.'
                    ]
                ]
            ], JSON_UNESCAPED_SLASHES);

            $ins = $db->prepare("
                INSERT INTO payment_gateways
                (name, slug, type, icon_fa, is_deposit_enabled, is_withdraw_enabled, is_active, min_deposit, max_deposit, fee_pct, config_json, sort_order, updated_at)
                VALUES
                ('Manual Mobile Money (MTN & Telecel)', 'manual-momo', 'mobile_money', 'mobile-screen-button', 1, 1, 0, 10.00, 50000.00, 0.00, ?, 2, NOW())
            ");
            $ins->execute([$defaultConfig]);
        }
    } catch (Throwable $e) {
        // Non-fatal
    }
}

/**
 * Validates transaction reference formatting based on Mobile Money provider rules.
 *
 * @return array{ok:bool, ref?:string, msg?:string}
 */
function validateTransactionReference(string $networkKey, string $rawRef): array {
    $ref = strtoupper(trim(preg_replace('/\s+/', '', $rawRef)));

    if ($ref === '') {
        return ['ok' => false, 'msg' => 'Please enter your Mobile Money transaction reference.'];
    }

    if (strlen($ref) < 6 || strlen($ref) > 32) {
        return ['ok' => false, 'msg' => 'Transaction reference must be between 6 and 32 characters.'];
    }

    if (!preg_match('/^[A-Z0-9\-_]+$/', $ref)) {
        return ['ok' => false, 'msg' => 'Reference may only contain letters, numbers, hyphens, and underscores.'];
    }

    // Provider-specific sanity checks
    if ($networkKey === 'mtn') {
        // MTN Ghana MoMo Transaction IDs are typically 10-12 digits (or alphanumeric refs >= 8 chars)
        if (ctype_digit($ref) && strlen($ref) < 8) {
            return ['ok' => false, 'msg' => 'MTN MoMo transaction IDs are normally at least 8 digits. Please check your SMS confirmation.'];
        }
    } elseif ($networkKey === 'telecel') {
        if (strlen($ref) < 6) {
            return ['ok' => false, 'msg' => 'Please enter the full Telecel Cash transaction ID from your SMS confirmation.'];
        }
    }

    return ['ok' => true, 'ref' => $ref];
}

/**
 * Lightweight session-scoped sliding-window rate limiter.
 */
function checkDepositRateLimit(string $bucket, int $maxHits = 15, int $windowSec = 60): bool {
    if (!isset($_SESSION['_rate_limits']) || !is_array($_SESSION['_rate_limits'])) {
        $_SESSION['_rate_limits'] = [];
    }
    $now = time();
    $hits = $_SESSION['_rate_limits'][$bucket] ?? [];
    $hits = array_values(array_filter($hits, static function ($ts) use ($now, $windowSec) {
        return ($now - (int)$ts) < $windowSec;
    }));
    if (count($hits) >= $maxHits) {
        $_SESSION['_rate_limits'][$bucket] = $hits;
        return false;
    }
    $hits[] = $now;
    $_SESSION['_rate_limits'][$bucket] = $hits;
    return true;
}

function getClientIpAddress(): string {
    return substr((string)($_SERVER['REMOTE_ADDR'] ?? '127.0.0.1'), 0, 45);
}
