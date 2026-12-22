<?php
// ============================================================
//  Prime Stake — AkwaPay Payment Gateway Integration
// ============================================================

define('AKWAPAY_DEFAULT_API_KEY', getenv('AKWAPAY_API_KEY') ?: ($_ENV['AKWAPAY_API_KEY'] ?? ''));
define('AKWAPAY_API_URL', 'https://akwapayapi.onrender.com/v1/payment_intents');

class AkwaPayGateway {

    public static function getApiKey(): string {
        try {
            if (function_exists('getDB')) {
                $db = getDB();
                $stmt = $db->query("SELECT config_json FROM payment_gateways WHERE slug = 'akwapay' LIMIT 1");
                $cfgRaw = $stmt ? $stmt->fetchColumn() : null;
                if ($cfgRaw) {
                    $cfg = json_decode($cfgRaw, true);
                    if (!empty($cfg['apiKey'])) {
                        return trim((string)$cfg['apiKey']);
                    }
                }
            }
        } catch (Throwable $e) {}

        return AKWAPAY_DEFAULT_API_KEY;
    }

    public static function getApiUrl(): string {
        try {
            if (function_exists('getDB')) {
                $db = getDB();
                $stmt = $db->query("SELECT config_json FROM payment_gateways WHERE slug = 'akwapay' LIMIT 1");
                $cfgRaw = $stmt ? $stmt->fetchColumn() : null;
                if ($cfgRaw) {
                    $cfg = json_decode($cfgRaw, true);
                    if (!empty($cfg['apiUrl'])) {
                        return trim((string)$cfg['apiUrl']);
                    }
                }
            }
        } catch (Throwable $e) {}

        return AKWAPAY_API_URL;
    }

    public static function detectNetwork(string $phone): string {
        $digits = preg_replace('/\D+/', '', $phone);
        if (strpos($digits, '233') === 0 && strlen($digits) >= 12) {
            $digits = '0' . substr($digits, 3);
        }
        $prefix = substr($digits, 0, 3);
        if (in_array($prefix, ['020', '050'], true)) {
            return 'TELECEL';
        }
        if (in_array($prefix, ['026', '027', '056', '057'], true)) {
            return 'AT';
        }
        return 'MTN';
    }

    public static function normalizePhone(string $phone): string {
        $digits = preg_replace('/\D+/', '', $phone);
        if (strpos($digits, '233') === 0 && strlen($digits) >= 12) {
            $digits = '0' . substr($digits, 3);
        }
        return strlen($digits) >= 9 ? $digits : '0240000000';
    }

    private static function uuidV4(): string {
        $data = random_bytes(16);
        $data[6] = chr((ord($data[6]) & 0x0f) | 0x40);
        $data[8] = chr((ord($data[8]) & 0x3f) | 0x80);
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
    }

    public static function request(string $url, string $method = 'GET', ?array $data = null, ?string $idempotencyKey = null): array {
        $apiKey = self::getApiKey();

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 25);

        $headers = [
            'Authorization: Bearer ' . $apiKey,
            'Content-Type: application/json',
            'Accept: application/json'
        ];
        if ($idempotencyKey) {
            $headers[] = 'Idempotency-Key: ' . $idempotencyKey;
        }

        if (strtoupper($method) === 'POST') {
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data ?? []));
        }

        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlErr  = curl_error($ch);
        curl_close($ch);

        if ($response === false) {
            return ['ok' => false, 'error' => 'cURL error connecting to AkwaPay: ' . $curlErr];
        }

        $decoded = json_decode($response, true);
        if (!is_array($decoded)) {
            return [
                'ok'    => false,
                'error' => 'Invalid JSON response from AkwaPay (HTTP ' . $httpCode . ')',
                'raw'   => substr($response, 0, 500)
            ];
        }

        $decoded['_http_code'] = $httpCode;
        return $decoded;
    }

    private static function extractErrorMessage(array $resp, string $fallback): string {
        if (!empty($resp['message']) && is_string($resp['message'])) {
            return $resp['message'];
        }
        if (isset($resp['error'])) {
            if (is_string($resp['error']) && $resp['error'] !== '') {
                return $resp['error'];
            }
            if (is_array($resp['error'])) {
                if (!empty($resp['error']['message']) && is_string($resp['error']['message'])) {
                    return $resp['error']['message'];
                }
                if (!empty($resp['error']['code']) && is_string($resp['error']['code'])) {
                    return $resp['error']['code'];
                }
            }
        }
        return $fallback;
    }

    /**
     * Create an AkwaPay Payment Intent (amount in GHS converted to minor units / pesewas)
     */
    public static function createPaymentIntent(float $amountGhs, string $reference, string $phone = '', ?string $network = null): array {
        $cleanPhone = self::normalizePhone($phone);
        $net = $network ? strtoupper(trim($network)) : self::detectNetwork($cleanPhone);
        $minorAmount = max(100, (int)round($amountGhs * 100));

        $payload = [
            'amount'   => $minorAmount,
            'currency' => 'GHS',
            'method'   => 'mobile_money',
            'network'  => $net,
            'customer' => ['phone' => $cleanPhone],
            'reference'=> $reference
        ];

        $resp = self::request(self::getApiUrl(), 'POST', $payload, self::uuidV4());

        if (!empty($resp['id']) && !empty($resp['checkout_url'])) {
            return [
                'ok'           => true,
                'id'           => (string)$resp['id'],
                'reference'    => (string)$resp['id'],
                'checkout_url' => (string)$resp['checkout_url'],
                'status'       => (string)($resp['status'] ?? 'requires_action'),
                'ussd_fallback'=> $resp['next_action']['ussd_fallback'] ?? '*170#',
                'raw'          => $resp
            ];
        }

        return [
            'ok'    => false,
            'error' => self::extractErrorMessage($resp, 'Unable to initialize AkwaPay payment intent'),
            'debug' => $resp
        ];
    }

    /**
     * Verify AkwaPay Payment Intent status
     */
    public static function checkPaymentIntent(string $intentId): array {
        $url = rtrim(self::getApiUrl(), '/') . '/' . urlencode($intentId);
        $resp = self::request($url, 'GET');

        if (!empty($resp['id']) && isset($resp['status'])) {
            $st = strtolower((string)$resp['status']);
            $isApproved = in_array($st, ['succeeded', 'paid', 'completed', 'approved', 'success'], true);
            $isFailed   = in_array($st, ['failed', 'canceled', 'cancelled', 'expired', 'declined', 'rejected'], true);

            return [
                'ok'         => true,
                'status'     => $isApproved ? 'approved' : ($isFailed ? 'failed' : 'pending'),
                'raw_status' => $resp['status'],
                'reference'  => (string)$resp['id'],
                'payment'    => $resp
            ];
        }

        return [
            'ok'     => false,
            'status' => 'unknown',
            'error'  => self::extractErrorMessage($resp, 'Could not retrieve AkwaPay payment status')
        ];
    }
}
