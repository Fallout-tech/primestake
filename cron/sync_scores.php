<?php
// ============================================================
//  ROVIXO BET — Dedicated Live Scores Sync Cron Service
//  Can be triggered via CLI (e.g. php cron/sync_scores.php)
//  or via HTTP (e.g. curl https://your-domain/cron/sync_scores.php)
// ============================================================

@ini_set('display_errors', '1');
@error_reporting(E_ALL);
@set_time_limit(120);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/api_sports.php';
require_once __DIR__ . '/../api/settlement.php';
require_once __DIR__ . '/../api/api_sports_sync.php';

$isCli = (php_sapi_name() === 'cli');

if (!$isCli) {
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
}

$startTime = microtime(true);
$db = getDB();

try {
    ensureAPISchema($db);

    // Run active in-play score sync
    $syncResult = syncLiveApiFootballScores($db);

    // Fetch active live match statuses post-sync
    $activeMatches = $db->query("
        SELECT id, api_fixture_id, api_home_name, api_away_name, score_home, score_away, clock_minutes, match_status, kickoff_at
        FROM matches
        WHERE source = 'api' AND status = 'live'
        ORDER BY id DESC
    ")->fetchAll(PDO::FETCH_ASSOC);

    $elapsedSec = round(microtime(true) - $startTime, 3);
    $response = [
        'status' => 'success',
        'message' => 'Live scores synchronized successfully',
        'execution_seconds' => $elapsedSec,
        'ghana_time' => date('Y-m-d H:i:s T'),
        'sync_details' => $syncResult,
        'live_matches_count' => count($activeMatches),
        'live_matches' => array_map(function($m) {
            return [
                'id' => $m['id'],
                'fixture_id' => $m['api_fixture_id'],
                'teams' => "{$m['api_home_name']} vs {$m['api_away_name']}",
                'score' => "{$m['score_home']} - {$m['score_away']}",
                'minute' => $m['clock_minutes'],
                'period' => $m['match_status']
            ];
        }, $activeMatches)
    ];

    if ($isCli) {
        echo "[" . date('Y-m-d H:i:s') . " GMT] Sync completed in {$elapsedSec}s.\n";
        echo "Active live matches: " . count($activeMatches) . "\n";
        foreach ($activeMatches as $m) {
            echo "  - #{$m['id']} [{$m['api_fixture_id']}]: {$m['api_home_name']} {$m['score_home']} - {$m['score_away']} {$m['api_away_name']} ({$m['clock_minutes']}' {$m['match_status']})\n";
        }
    } else {
        echo json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    }
} catch (Throwable $e) {
    $errResponse = [
        'status' => 'error',
        'message' => $e->getMessage(),
        'trace' => $e->getTraceAsString(),
        'ghana_time' => date('Y-m-d H:i:s T')
    ];
    if ($isCli) {
        fwrite(STDERR, "[" . date('Y-m-d H:i:s') . " GMT] ERROR: " . $e->getMessage() . "\n");
        exit(1);
    } else {
        http_response_code(500);
        echo json_encode($errResponse, JSON_PRETTY_PRINT);
    }
}

