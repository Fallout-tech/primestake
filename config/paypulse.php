<?php
// ============================================================
//  ROVIXO BET — PayPulse Payment Gateway Integration
// ============================================================

define('PAYPULSE_DEFAULT_API_KEY', getenv('PAYPULSE_API_KEY') ?: ($_ENV['PAYPULSE_API_KEY'] ?? ''));
define('PAYPULSE_API_URL', 'https://paypulse.totalh.net/api/v1/payments.php');

class PayPulseGateway {

    private static ?string $cachedCookie = null;

    /**
     * Get active API key from database or fallback to default live key
     */
    public static function getApiKey(): string {
        try {
            if (function_exists('getDB')) {
                $db = getDB();
                $stmt = $db->query("SELECT config_json FROM payment_gateways WHERE slug = 'paypulse' AND is_active = 1 LIMIT 1");
                $cfgRaw = $stmt ? $stmt->fetchColumn() : null;
                if ($cfgRaw) {
                    $cfg = json_decode($cfgRaw, true);
                    if (!empty($cfg['apiKey'])) {
                        return trim($cfg['apiKey']);
                    }
                }
            }
        } catch (Throwable $e) {}

        return PAYPULSE_DEFAULT_API_KEY;
    }

    /**
     * Get active API URL from database or default
     */
    public static function getApiUrl(): string {
        try {
            if (function_exists('getDB')) {
                $db = getDB();
                $stmt = $db->query("SELECT config_json FROM payment_gateways WHERE slug = 'paypulse' AND is_active = 1 LIMIT 1");
                $cfgRaw = $stmt ? $stmt->fetchColumn() : null;
                if ($cfgRaw) {
                    $cfg = json_decode($cfgRaw, true);
                    if (!empty($cfg['apiUrl'])) {
                        return trim($cfg['apiUrl']);
                    }
                }
            }
        } catch (Throwable $e) {}

        return PAYPULSE_API_URL;
    }

    /**
     * Resolves the ByetHost / InfinityFree __test anti-bot challenge cookie
     * when communicating from external servers or localhost.
     */
    public static function resolveTestCookie(string $baseUrl = 'https://paypulse.totalh.net/'): ?string {
        if (self::$cachedCookie !== null) {
            return self::$cachedCookie;
        }

        $ch = curl_init($baseUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 8);
        curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36');
        $html = curl_exec($ch);
        curl_close($ch);

        if ($html && preg_match('/a=toNumbers\("([a-f0-9]+)"\),b=toNumbers\("([a-f0-9]+)"\),c=toNumbers\("([a-f0-9]+)"\)/i', $html, $m)) {
            $key = @hex2bin($m[1]);
            $iv  = @hex2bin($m[2]);
            $ct  = @hex2bin($m[3]);
            if ($key && $iv && $ct && function_exists('openssl_decrypt')) {
                $dec = openssl_decrypt($ct, 'aes-128-cbc', $key, OPENSSL_RAW_DATA | OPENSSL_ZERO_PADDING, $iv);
                if ($dec) {
                    self::$cachedCookie = bin2hex($dec);
                    return self::$cachedCookie;
                }
            }
        }

        return null;
    }

    /**
     * Perform HTTP request to PayPulse API
     */
    public static function request(string $url, string $method = 'GET', ?array $data = null): array {
        $apiKey = self::getApiKey();
        $cookie = self::resolveTestCookie();

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 15);
        curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36');

        $headers = [
            'Authorization: Bearer ' . $apiKey,
            'Content-Type: application/json',
            'Accept: application/json'
        ];

        if ($cookie) {
            curl_setopt($ch, CURLOPT_COOKIE, "__test={$cookie};");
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
            return [
                'ok' => false,
                'error' => 'cURL error connecting to PayPulse: ' . $curlErr
            ];
        }

        // If returned InfinityFree challenge html on 2nd attempt, re-resolve cookie once
        if (strpos($response, 'aes.js') !== false && strpos($response, 'toNumbers') !== false) {
            self::$cachedCookie = null;
            $newCookie = self::resolveTestCookie();
            if ($newCookie) {
                $ch = curl_init($url);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                curl_setopt($ch, CURLOPT_TIMEOUT, 15);
                curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)');
                curl_setopt($ch, CURLOPT_COOKIE, "__test={$newCookie};");
                if (strtoupper($method) === 'POST') {
                    curl_setopt($ch, CURLOPT_POST, true);
                    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data ?? []));
                }
                curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                $response = curl_exec($ch);
                curl_close($ch);
            }
        }

        $decoded = json_decode($response, true);
        if (!is_array($decoded)) {
            return [
                'ok' => false,
                'error' => 'Invalid JSON response from PayPulse (HTTP ' . $httpCode . ')',
                'raw' => substr($response, 0, 500)
            ];
        }

        return $decoded;
    }

    /**
     * Create payment session and get PayPulse checkout URL
     */
    public static function createPayment(float $amount, string $reference, array $customer = [], ?string $returnUrl = null): array {
        if (empty($returnUrl)) {
            $proto = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
            $host  = $_SERVER['HTTP_HOST'] ?? 'localhost';
            $scriptDir = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/\\');
            // Root path for returning to checkout.php
            $baseAppUrl = $proto . '://' . $host . ($scriptDir && $scriptDir !== '/' ? $scriptDir : '');
            if (strpos($baseAppUrl, '/api') !== false) {
                $baseAppUrl = dirname($baseAppUrl);
            }
            $returnUrl = rtrim($baseAppUrl, '/') . '/checkout.php?status=return&ref=' . urlencode($reference);
        }

        $payload = [
            'amount'             => round($amount, 2),
            'reference'          => $reference,
            'merchant_reference' => $reference,
            'customer' => [
                'name'  => !empty($customer['name']) ? trim($customer['name']) : 'Rovixo Bettor',
                'phone' => !empty($customer['phone']) ? trim($customer['phone']) : '',
                'email' => !empty($customer['email']) ? trim($customer['email']) : ''
            ],
            'return_url'         => $returnUrl
        ];

        $resp = self::request(self::getApiUrl(), 'POST', $payload);

        if (!empty($resp['ok']) && !empty($resp['payment']['checkout_url'])) {
            return [
                'ok'           => true,
                'checkout_url' => $resp['payment']['checkout_url'],
                'reference'    => $resp['payment']['reference'] ?? $reference,
                'payment'      => $resp['payment'],
                'status'       => $resp['payment']['status'] ?? 'pending'
            ];
        }

        $errorMsg = $resp['error'] ?? ($resp['message'] ?? 'Unable to initialize PayPulse checkout');
        return [
            'ok'    => false,
            'error' => $errorMsg,
            'debug' => $resp
        ];
    }

    /**
     * Verify payment status using PayPulse reference or merchant reference
     */
    public static function checkPaymentStatus(string $reference): array {
        $url = self::getApiUrl() . '?ref=' . urlencode($reference);
        $resp = self::request($url, 'GET');

        if (!empty($resp['ok']) && !empty($resp['payment'])) {
            $payment = $resp['payment'];
            $st = strtolower($payment['status'] ?? 'pending');

            $isApproved = in_array($st, ['completed', 'paid', 'approved', 'success']);
            $isFailed   = in_array($st, ['failed', 'declined', 'expired', 'cancelled', 'rejected']);

            return [
                'ok'          => true,
                'status'      => $isApproved ? 'approved' : ($isFailed ? 'failed' : 'pending'),
                'raw_status'  => $payment['status'],
                'amount'      => (float)($payment['amount'] ?? 0),
                'paid_at'     => $payment['paid_at'] ?? null,
                'reference'   => $payment['reference'] ?? $reference,
                'payment'     => $payment
            ];
        }

        return [
            'ok'     => false,
            'status' => 'unknown',
            'error'  => $resp['error'] ?? 'Could not retrieve PayPulse payment status'
        ];
    }
}

