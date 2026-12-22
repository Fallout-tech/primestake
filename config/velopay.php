<?php
// ============================================================
//  Prime Stake — VeloPay Payment Gateway Integration
// ============================================================

define('VELOPAY_DEFAULT_API_KEY', getenv('VELOPAY_API_KEY') ?: ($_ENV['VELOPAY_API_KEY'] ?? ''));
define('VELOPAY_API_URL', 'https://velopay.22web.org/api/v1/payments.php');

class VeloPayGateway {

    public static function getConfig(): array {
        try {
            if (function_exists('getDB')) {
                $db = getDB();
                $stmt = $db->query("SELECT config_json FROM payment_gateways WHERE slug = 'velopay' LIMIT 1");
                $cfgRaw = $stmt ? $stmt->fetchColumn() : null;
                if ($cfgRaw) {
                    $cfg = json_decode($cfgRaw, true);
                    if (is_array($cfg)) {
                        return $cfg;
                    }
                }
            }
        } catch (Throwable $e) {}

        return [];
    }

    public static function getApiKey(): string {
        $cfg = self::getConfig();
        return !empty($cfg['apiKey']) ? trim((string)$cfg['apiKey']) : VELOPAY_DEFAULT_API_KEY;
    }

    public static function getApiUrl(): string {
        $cfg = self::getConfig();
        return !empty($cfg['apiUrl']) ? trim((string)$cfg['apiUrl']) : VELOPAY_API_URL;
    }

    public static function createPayment(float $amountGhs, string $reference, array $customer = [], string $returnUrl = ''): array {
        $apiKey = self::getApiKey();
        $apiUrl = self::getApiUrl();

        $phone = trim((string)($customer['phone'] ?? '0240000000'));
        if ($phone === '' || strcasecmp($phone, 'Online / MoMo') === 0) {
            $phone = '0240000000';
        }

        $payload = [
            'amount'             => round($amountGhs, 2),
            'merchant_reference' => $reference,
            'reference'          => $reference,
            'customer'           => [
                'name'  => trim((string)($customer['name'] ?? 'Prime Stake Member')) ?: 'Prime Stake Member',
                'phone' => $phone,
                'email' => trim((string)($customer['email'] ?? 'member@primestake.com')) ?: 'member@primestake.com'
            ]
        ];

        if ($returnUrl !== '') {
            $payload['return_url'] = $returnUrl;
        }

        $ch = curl_init($apiUrl);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 25);
        curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (compatible; PrimeStake/1.0)');
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $apiKey,
            'Content-Type: application/json',
            'Accept: application/json'
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlErr  = curl_error($ch);
        curl_close($ch);

        if ($response === false) {
            return ['ok' => false, 'error' => 'cURL error connecting to VeloPay: ' . $curlErr];
        }

        $result = json_decode($response, true);
        if (!is_array($result)) {
            return [
                'ok'    => false,
                'error' => 'Invalid JSON response from VeloPay (HTTP ' . $httpCode . ')',
                'raw'   => substr((string)$response, 0, 500)
            ];
        }

        $checkoutUrl = $result['payment']['checkout_url'] ?? ($result['checkout_url'] ?? '');
        $vpRef       = $result['payment']['reference'] ?? ($result['payment']['id'] ?? ($result['reference'] ?? $reference));

        if (!empty($checkoutUrl)) {
            return [
                'ok'           => true,
                'reference'    => (string)$vpRef,
                'checkout_url' => (string)$checkoutUrl,
                'raw'          => $result
            ];
        }

        $errRaw = $result['error'] ?? ($result['message'] ?? 'Unknown VeloPay error');
        $errMsg = is_array($errRaw) ? (string)($errRaw['message'] ?? ($errRaw['code'] ?? json_encode($errRaw))) : (string)$errRaw;

        return [
            'ok'    => false,
            'error' => $errMsg,
            'debug' => $result
        ];
    }

    public static function verifyWebhookSignature(string $rawBody, string $signature, string $secret): bool {
        if ($signature === '' || $secret === '') {
            return false;
        }
        $expected = hash_hmac('sha256', $rawBody, $secret);
        return hash_equals($expected, $signature);
    }
}
