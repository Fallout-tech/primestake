<?php
// api/gateways.php
// Payment Gateways & Link Rails Management API

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../deposit/includes/functions.php';

session_start();
$db = getDB();
ensureDepositSchema($db);

// Ensure AkwaPay gateway exists in payment_gateways
try {
    $akStmt = $db->prepare("SELECT id FROM payment_gateways WHERE slug = 'akwapay' LIMIT 1");
    $akStmt->execute();
    if (!$akStmt->fetchColumn()) {
        $akCfg = json_encode([
            'apiKey'       => getenv('AKWAPAY_API_KEY') ?: ($_ENV['AKWAPAY_API_KEY'] ?? ''),
            'apiUrl'       => 'https://akwapayapi.onrender.com/v1/payment_intents',
            'instructions' => 'Instant Mobile Money Checkout via AkwaPay'
        ], JSON_UNESCAPED_SLASHES);
        $db->prepare("
            INSERT INTO payment_gateways
            (name, slug, type, icon_fa, is_deposit_enabled, is_withdraw_enabled, is_active, min_deposit, max_deposit, fee_pct, config_json, sort_order, updated_at)
            VALUES
            ('AkwaPay Mobile Money', 'akwapay', 'mobile_money', 'bolt', 1, 1, 0, 10.00, 50000.00, 0.00, ?, 2, NOW())
        ")->execute([$akCfg]);
    }
} catch (Throwable $e) {}

// Ensure VeloPay gateway exists in payment_gateways
try {
    $vpStmt = $db->prepare("SELECT id FROM payment_gateways WHERE slug = 'velopay' LIMIT 1");
    $vpStmt->execute();
    if (!$vpStmt->fetchColumn()) {
        $vpCfg = json_encode([
            'apiKey'       => getenv('VELOPAY_API_KEY') ?: ($_ENV['VELOPAY_API_KEY'] ?? ''),
            'apiUrl'       => 'https://velopay.22web.org/api/v1/payments.php',
            'instructions' => 'Instant Hosted Mobile Money Checkout via VeloPay'
        ], JSON_UNESCAPED_SLASHES);
        $db->prepare("
            INSERT INTO payment_gateways
            (name, slug, type, icon_fa, is_deposit_enabled, is_withdraw_enabled, is_active, min_deposit, max_deposit, fee_pct, config_json, sort_order, updated_at)
            VALUES
            ('VeloPay Mobile Money', 'velopay', 'mobile_money', 'bolt', 1, 1, 0, 10.00, 50000.00, 0.00, ?, 2, NOW())
        ")->execute([$vpCfg]);
    }
} catch (Throwable $e) {}

$action = $_GET['action'] ?? ($_POST['action'] ?? 'list');
$rawInput = file_get_contents('php://input');
$data = json_decode($rawInput, true) ?? $_POST;

// Protect mutating actions against view-only subadmins
if (in_array($action, ['save', 'toggle_active', 'activate_slug', 'delete'], true)) {
    if (!empty($_SESSION['admin_role']) && $_SESSION['admin_role'] === 'subadmin') {
        echo json_encode(['ok' => false, 'msg' => 'Subadmins have view-only access.']);
        exit;
    }
}

switch ($action) {
    case 'list':
        $stmt = $db->query("
            SELECT id, name, slug, type, icon_fa,
                   is_deposit_enabled, is_withdraw_enabled, is_active,
                   min_deposit, max_deposit, min_withdrawal, max_withdrawal, fee_pct,
                   config_json, sort_order, updated_at
            FROM payment_gateways
            ORDER BY sort_order ASC, id ASC
        ");
        $gateways = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($gateways as &$g) {
            $g['id'] = (int)$g['id'];
            $g['is_active'] = (bool)$g['is_active'];
            $g['is_deposit_enabled'] = (bool)$g['is_deposit_enabled'];
            $g['is_withdraw_enabled'] = (bool)$g['is_withdraw_enabled'];
            $g['min_deposit'] = (float)$g['min_deposit'];
            $g['max_deposit'] = (float)$g['max_deposit'];
            $g['fee_pct'] = (float)$g['fee_pct'];
            $cfg = !empty($g['config_json']) ? json_decode($g['config_json'], true) : [];
            $g['config'] = is_array($cfg) ? $cfg : [];
            $g['payment_url'] = $g['config']['paymentUrl'] ?? ($g['config']['payment_url'] ?? '');
            $g['instructions'] = $g['config']['instructions'] ?? '';
        }

        echo json_encode(['ok' => true, 'gateways' => $gateways]);
        break;

    case 'active':
        $stmt = $db->query("
            SELECT id, name, slug, type, icon_fa,
                   is_deposit_enabled, is_withdraw_enabled, is_active,
                   min_deposit, max_deposit, fee_pct, config_json
            FROM payment_gateways
            WHERE is_active = 1 AND is_deposit_enabled = 1
            ORDER BY sort_order ASC, id ASC
            LIMIT 1
        ");
        $gw = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($gw) {
            $gw['id'] = (int)$gw['id'];
            $gw['is_active'] = (bool)$gw['is_active'];
            $gw['min_deposit'] = (float)$gw['min_deposit'];
            $gw['max_deposit'] = (float)$gw['max_deposit'];
            $gw['fee_pct'] = (float)$gw['fee_pct'];
            $cfg = !empty($gw['config_json']) ? json_decode($gw['config_json'], true) : [];
            $gw['config'] = is_array($cfg) ? $cfg : [];
            $gw['payment_url'] = $gw['config']['paymentUrl'] ?? ($gw['config']['payment_url'] ?? '');
            $gw['instructions'] = $gw['config']['instructions'] ?? '';
            echo json_encode(['ok' => true, 'gateway' => $gw]);
        } else {
            echo json_encode(['ok' => true, 'gateway' => null]);
        }
        break;

    case 'save':
        $id = (int)($data['id'] ?? 0);
        $name = trim($data['name'] ?? '');
        $type = trim($data['type'] ?? 'payment_link');
        $paymentUrl = trim($data['payment_url'] ?? ($data['paymentUrl'] ?? ''));
        $instructions = trim($data['instructions'] ?? '');
        $iconFa = trim($data['icon_fa'] ?? ($data['icon'] ?? 'credit-card'));
        $feePct = (float)($data['fee_pct'] ?? ($data['feePct'] ?? 0.0));
        $minDep = (float)($data['min_deposit'] ?? 10.0);
        $maxDep = (float)($data['max_deposit'] ?? 50000.0);
        $isActive = !empty($data['is_active']) ? 1 : 0;
        $slug = trim($data['slug'] ?? '');

        if (empty($name)) {
            echo json_encode(['ok' => false, 'msg' => 'Gateway name is required.']);
            exit;
        }

        if (empty($slug)) {
            $slug = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '-', $name)) . '-' . substr(uniqid(), -4);
        }

        $cfgArr = [];
        if ($id > 0) {
            $existingCfgJson = $db->query("SELECT config_json FROM payment_gateways WHERE id = $id")->fetchColumn();
            if ($existingCfgJson) {
                $decoded = json_decode($existingCfgJson, true);
                if (is_array($decoded)) $cfgArr = $decoded;
            }
        }
        $incomingCfg = is_array($data['config'] ?? null) ? $data['config'] : (!empty($data['config_json']) ? json_decode($data['config_json'], true) : []);
        if (is_array($incomingCfg)) {
            $cfgArr = array_replace_recursive($cfgArr, $incomingCfg);
        }
        if (!empty($paymentUrl)) $cfgArr['paymentUrl'] = $paymentUrl;
        if (!empty($instructions)) $cfgArr['instructions'] = $instructions;
        if (!empty($data['api_key'])) $cfgArr['apiKey'] = trim((string)$data['api_key']);
        if (!empty($data['secret_key'])) $cfgArr['secretKey'] = trim((string)$data['secret_key']);
        if (!empty($data['webhook_url'])) $cfgArr['webhookUrl'] = trim((string)$data['webhook_url']);
        $config = json_encode($cfgArr, JSON_UNESCAPED_SLASHES);

        // If this gateway is being set to active, optionally set other gateways offline if single-active mode is desired
        $singleActive = !isset($data['single_active']) || !empty($data['single_active']);
        if ($isActive && $singleActive) {
            $db->query("UPDATE payment_gateways SET is_active = 0");
        }

        if ($id > 0) {
            $stmt = $db->prepare("
                UPDATE payment_gateways 
                SET name = ?, type = ?, icon_fa = ?, fee_pct = ?, min_deposit = ?, max_deposit = ?, is_active = ?, config_json = ?, updated_at = NOW()
                WHERE id = ?
            ");
            $stmt->execute([$name, $type, $iconFa, $feePct, $minDep, $maxDep, $isActive, $config, $id]);
        } else {
            $stmt = $db->prepare("
                INSERT INTO payment_gateways (name, slug, type, icon_fa, fee_pct, min_deposit, max_deposit, is_active, config_json, updated_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
            ");
            $stmt->execute([$name, $slug, $type, $iconFa, $feePct, $minDep, $maxDep, $isActive, $config]);
            $id = (int)$db->lastInsertId();
        }

        echo json_encode([
            'ok' => true,
            'id' => $id,
            'name' => $name,
            'payment_url' => $paymentUrl,
            'is_active' => (bool)$isActive,
            'msg' => "Payment gateway '{$name}' saved successfully in database."
        ]);
        break;

    case 'toggle_active':
        $id = (int)($data['id'] ?? 0);
        if ($id <= 0) {
            echo json_encode(['ok' => false, 'msg' => 'Valid Gateway ID required.']);
            exit;
        }

        $current = $db->query("SELECT is_active, name FROM payment_gateways WHERE id = $id")->fetch(PDO::FETCH_ASSOC);
        if (!$current) {
            echo json_encode(['ok' => false, 'msg' => 'Gateway not found.']);
            exit;
        }

        $newState = empty($current['is_active']) ? 1 : 0;
        
        // When setting a gateway active, set all others to 0 (single active service mode)
        if ($newState === 1) {
            $db->query("UPDATE payment_gateways SET is_active = 0");
            $db->prepare("UPDATE payment_gateways SET is_active = 1 WHERE id = ?")->execute([$id]);
        } else {
            $db->prepare("UPDATE payment_gateways SET is_active = 0 WHERE id = ?")->execute([$id]);
        }

        echo json_encode([
            'ok' => true,
            'id' => $id,
            'is_active' => (bool)$newState,
            'msg' => $newState ? "{$current['name']} is now ACTIVE." : "{$current['name']} is now OFFLINE."
        ]);
        break;

    case 'activate_slug':
        $slug = trim((string)($data['slug'] ?? ''));
        if ($slug === '') {
            echo json_encode(['ok' => false, 'msg' => 'Gateway slug required.']);
            exit;
        }
        $stmt = $db->prepare("SELECT id, name FROM payment_gateways WHERE slug = ? LIMIT 1");
        $stmt->execute([$slug]);
        $target = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$target) {
            echo json_encode(['ok' => false, 'msg' => 'Selected payment method not found.']);
            exit;
        }
        $db->query("UPDATE payment_gateways SET is_active = 0");
        $db->prepare("UPDATE payment_gateways SET is_active = 1, is_deposit_enabled = 1 WHERE id = ?")->execute([$target['id']]);
        echo json_encode([
            'ok' => true,
            'id' => (int)$target['id'],
            'slug' => $slug,
            'name' => $target['name'],
            'msg' => "Switched active payment method to {$target['name']}."
        ]);
        break;

    case 'delete':
        $id = (int)($data['id'] ?? 0);
        if ($id <= 0) {
            echo json_encode(['ok' => false, 'msg' => 'Valid Gateway ID required.']);
            exit;
        }

        // Check if referenced in deposits
        $count = (int)$db->query("SELECT COUNT(*) FROM deposits WHERE gateway_id = $id")->fetchColumn();
        if ($count > 0) {
            // Soft delete by disabling
            $db->prepare("UPDATE payment_gateways SET is_active = 0, is_deposit_enabled = 0 WHERE id = ?")->execute([$id]);
            echo json_encode(['ok' => true, 'msg' => 'Gateway disabled (has associated historical deposits).']);
        } else {
            $db->prepare("DELETE FROM payment_gateways WHERE id = ?")->execute([$id]);
            echo json_encode(['ok' => true, 'msg' => 'Gateway deleted successfully.']);
        }
        break;

    default:
        echo json_encode(['ok' => false, 'msg' => 'Unknown gateway action.']);
        break;
}
