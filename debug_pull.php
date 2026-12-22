<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/api/api_sports_sync.php';

$db = getDB();

echo "Testing pullApiFootballFixtures directly:\n";
try {
    $res = pullApiFootballFixtures($db, 2, 15, true, null, 'next_2_days');
    echo "Result:\n";
    print_r($res);
} catch (Throwable $e) {
    echo "THROWN ERROR: " . $e->getMessage() . "\n";
    echo $e->getTraceAsString() . "\n";
}

