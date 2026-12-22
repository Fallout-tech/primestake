<?php
// ============================================================
//  API-Sports (v3.football.api-sports.io) Integration Config
// ============================================================

define('API_SPORTS_KEY', getenv('API_SPORTS_KEY') ?: ($_ENV['API_SPORTS_KEY'] ?? ''));
define('API_SPORTS_HOST', 'v3.football.api-sports.io');
define('API_SPORTS_BASE_URL', 'https://v3.football.api-sports.io');

/**
 * Execute an API-Sports REST call with cURL
 */
function callApiSports($endpoint, $params = []) {
    $url = API_SPORTS_BASE_URL . '/' . ltrim($endpoint, '/');
    if (!empty($params)) {
        $url .= '?' . http_build_query($params);
    }

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'x-apisports-key: ' . API_SPORTS_KEY,
        'x-rapidapi-host: ' . API_SPORTS_HOST
    ]);
    curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_MAXREDIRS, 5);
    curl_setopt($ch, CURLOPT_TIMEOUT, 25);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    $res = curl_exec($ch);
    $err = curl_error($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($err) {
        return ['ok' => false, 'error' => 'Connection to API-Sports failed: ' . $err, 'code' => $httpCode];
    }

    $json = json_decode($res, true);
    if (!is_array($json)) {
        // Extract readable text if provider returned an HTML error page
        $cleanMsg = trim(strip_tags($res));
        if (strlen($cleanMsg) > 180) $cleanMsg = substr($cleanMsg, 0, 177) . '...';
        return [
            'ok' => false, 
            'error' => 'API-Sports provider returned non-JSON (HTTP ' . $httpCode . ')' . ($cleanMsg ? ': ' . $cleanMsg : ''), 
            'code' => $httpCode
        ];
    }

    // Check for API-Sports explicit error responses (e.g., rateLimit, token invalid, etc.)
    if (!empty($json['errors'])) {
        $errDetails = [];
        if (is_array($json['errors'])) {
            foreach ($json['errors'] as $k => $v) {
                $errDetails[] = is_string($v) ? "$k: $v" : "$k: " . json_encode($v);
            }
        } else {
            $errDetails[] = (string)$json['errors'];
        }
        $errMsg = implode('; ', $errDetails);
        if (!empty($errMsg)) {
            return ['ok' => false, 'error' => $errMsg, 'data' => $json, 'code' => $httpCode];
        }
    }

    return ['ok' => true, 'data' => $json, 'code' => $httpCode];
}

