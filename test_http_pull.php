<?php
$ch = curl_init('http://localhost/BET/api/matches.php?action=pull_api_sports&preset=next_2_days&per_day=15&replace=1');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HEADER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 60);
$res = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$totalTime = curl_getinfo($ch, CURLINFO_TOTAL_TIME);
$headerSize = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
$headers = substr($res, 0, $headerSize);
$body = substr($res, $headerSize);

echo "HTTP Code: $httpCode\n";
echo "Total Time: {$totalTime}s\n";
echo "Headers:\n$headers\n";
echo "Body Length: " . strlen($body) . " bytes\n";
echo "Body Preview:\n" . substr($body, 0, 300) . "\n";

