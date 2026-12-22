<?php
/**
 * Mobile Money Network & Deposit Limit Configuration
 * Dynamically reads the active Mobile Money gateway configuration from payment_gateways
 * (supports manual-momo, mtn-momo, and telecel-cash).
 */

require_once __DIR__ . '/database.php';
require_once __DIR__ . '/../includes/functions.php';

function getManualMomoConfig(PDO $db): array {
    ensureDepositSchema($db);

    $defaults = [
        'gateway_id'  => 0,
        'active_slug' => 'manual-momo',
        'is_active'   => false,
        'min_deposit' => 10.00,
        'max_deposit' => 50000.00,
        'currency'    => 'GHS',
        'networks'    => [
            'mtn' => [
                'key'               => 'mtn',
                'enabled'           => true,
                'name'              => 'MTN Mobile Money',
                'short_name'        => 'MTN MoMo',
                'receiving_number'  => '024 000 9900',
                'account_name'      => 'ROVIXO GAMING LTD',
                'ussd_code'         => '*170#',
                'ussd_instructions' => 'Dial *170#, select 1 (Transfer Money), select 1 (MoMo User), enter the receiving number, enter your deposit amount, and authorize with your MoMo PIN.'
            ],
            'telecel' => [
                'key'               => 'telecel',
                'enabled'           => true,
                'name'              => 'Telecel Cash',
                'short_name'        => 'Telecel Cash',
                'receiving_number'  => '020 000 8800',
                'account_name'      => 'ROVIXO GAMING LTD',
                'ussd_code'         => '*110#',
                'ussd_instructions' => 'Dial *110#, select 1 (Send Money), select Telecel Cash, enter the receiving number, enter your deposit amount, and confirm with your PIN.'
            ]
        ]
    ];

    try {
        // Prefer whichever Mobile Money manual rail is currently active; otherwise load manual-momo config
        $stmt = $db->query("
            SELECT id, slug, is_active, is_deposit_enabled, min_deposit, max_deposit, config_json
            FROM payment_gateways
            WHERE slug IN ('manual-momo', 'mtn-momo', 'telecel-cash')
            ORDER BY is_active DESC, FIELD(slug, 'manual-momo', 'mtn-momo', 'telecel-cash') ASC
            LIMIT 1
        ");
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            $slug = (string)$row['slug'];
            $defaults['gateway_id']  = (int)$row['id'];
            $defaults['active_slug'] = $slug;
            $defaults['is_active']   = (bool)$row['is_active'] && (bool)$row['is_deposit_enabled'];
            if ((float)$row['min_deposit'] > 0) {
                $defaults['min_deposit'] = (float)$row['min_deposit'];
            }
            if ((float)$row['max_deposit'] > 0) {
                $defaults['max_deposit'] = (float)$row['max_deposit'];
            }

            $cfg = !empty($row['config_json']) ? json_decode($row['config_json'], true) : [];
            if (!is_array($cfg)) $cfg = [];

            if ($slug === 'mtn-momo') {
                $defaults['networks']['telecel']['enabled'] = false;
                $defaults['networks']['mtn']['enabled'] = true;
                if (!empty($cfg['merchant_number'])) $defaults['networks']['mtn']['receiving_number'] = trim((string)$cfg['merchant_number']);
                if (!empty($cfg['merchant_name'])) $defaults['networks']['mtn']['account_name'] = trim((string)$cfg['merchant_name']);
                if (!empty($cfg['ussd_code'])) $defaults['networks']['mtn']['ussd_code'] = trim((string)$cfg['ussd_code']);
            } elseif ($slug === 'telecel-cash') {
                $defaults['networks']['mtn']['enabled'] = false;
                $defaults['networks']['telecel']['enabled'] = true;
                if (!empty($cfg['merchant_number'])) $defaults['networks']['telecel']['receiving_number'] = trim((string)$cfg['merchant_number']);
                if (!empty($cfg['merchant_name'])) $defaults['networks']['telecel']['account_name'] = trim((string)$cfg['merchant_name']);
                if (!empty($cfg['ussd_code'])) $defaults['networks']['telecel']['ussd_code'] = trim((string)$cfg['ussd_code']);
            } elseif (!empty($cfg['networks']) && is_array($cfg['networks'])) {
                foreach (['mtn', 'telecel'] as $netKey) {
                    if (!empty($cfg['networks'][$netKey]) && is_array($cfg['networks'][$netKey])) {
                        $src = $cfg['networks'][$netKey];
                        $defaults['networks'][$netKey]['enabled'] = isset($src['enabled']) ? (bool)$src['enabled'] : true;
                        if (!empty($src['name'])) $defaults['networks'][$netKey]['name'] = trim((string)$src['name']);
                        if (!empty($src['short_name'])) $defaults['networks'][$netKey]['short_name'] = trim((string)$src['short_name']);
                        if (!empty($src['receiving_number'])) $defaults['networks'][$netKey]['receiving_number'] = trim((string)$src['receiving_number']);
                        if (!empty($src['account_name'])) $defaults['networks'][$netKey]['account_name'] = trim((string)$src['account_name']);
                        if (!empty($src['ussd_code'])) $defaults['networks'][$netKey]['ussd_code'] = trim((string)$src['ussd_code']);
                        if (!empty($src['ussd_instructions'])) $defaults['networks'][$netKey]['ussd_instructions'] = trim((string)$src['ussd_instructions']);
                    }
                }
            }
        }
    } catch (Throwable $e) {
        // Return defaults cleanly
    }

    return $defaults;
}
