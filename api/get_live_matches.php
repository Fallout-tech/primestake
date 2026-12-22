<?php
// ============================================================
//  ROVIXO BET — Real-Time Live Matches & Heartbeat Polling
// ============================================================

header('Content-Type: application/json');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/api_sports_sync.php';

$db = getDB();

// 1. Heartbeat Polling: Trigger automatic background API synchronization
// Evaluates rate limiter (≥15s) and keeps live scores/minutes up to date
try {
    syncAPILiveMatches($db, false);
} catch (Throwable $e) {}

// 2. Fetch all current live / in-play matches
$stmt = $db->query("
    SELECT m.id, m.api_fixture_id, (m.source = 'api' AND m.api_fixture_id IS NOT NULL) AS is_api_fixture,
           m.source, m.status, m.match_status, m.period, m.kickoff_at, m.duration_minutes,
           m.score_home, m.score_away, m.clock_minutes, m.api_elapsed, m.clock_running,
           m.is_odds_locked, m.is_cashout_locked, m.last_api_sync_at,
           s.slug AS sport, s.name AS sport_name,
           COALESCE(l.name, 'Premier League') AS league,
           COALESCE(ht.name, m.api_home_name, 'Home Team') AS home,
           COALESCE(ht.abbreviation, UPPER(SUBSTRING(REGEXP_REPLACE(COALESCE(m.api_home_name, 'HOM'), '[^A-Za-z]', ''), 1, 3))) AS home_abbr,
           COALESCE(ht.logo_url, m.api_home_logo) AS home_logo,
           COALESCE(at.name, m.api_away_name, 'Away Team') AS away,
           COALESCE(at.abbreviation, UPPER(SUBSTRING(REGEXP_REPLACE(COALESCE(m.api_away_name, 'AWY'), '[^A-Za-z]', ''), 1, 3))) AS away_abbr,
           COALESCE(at.logo_url, m.api_away_logo) AS away_logo
    FROM matches m
    JOIN sports s ON m.sport_id = s.id
    LEFT JOIN teams ht ON m.home_team_id = ht.id
    LEFT JOIN teams at ON m.away_team_id = at.id
    LEFT JOIN leagues l ON m.league_id = l.id
    WHERE m.status IN ('live', 'halftime')
    ORDER BY m.kickoff_at ASC, m.id ASC
");
$liveMatches = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Attach market odds to each match
$matchIds = array_column($liveMatches, 'id');
$marketsMap = [];
if (!empty($matchIds)) {
    $in = implode(',', array_map('intval', $matchIds));
    $mktStmt = $db->query("SELECT match_id, market_type, selection_key, odds, is_active FROM markets WHERE match_id IN ($in) AND is_active = 1");
    foreach ($mktStmt->fetchAll(PDO::FETCH_ASSOC) as $mkt) {
        $marketsMap[$mkt['match_id']][$mkt['market_type']][$mkt['selection_key']] = (float)$mkt['odds'];
    }
}

foreach ($liveMatches as &$m) {
    $m['is_api_fixture'] = (bool)$m['is_api_fixture'];
    $m['is_odds_locked'] = (bool)$m['is_odds_locked'];
    $m['is_cashout_locked'] = (bool)$m['is_cashout_locked'];
    $m['api_elapsed'] = $m['api_elapsed'] !== null ? (int)$m['api_elapsed'] : (int)$m['clock_minutes'];
    $m['last_sync_timestamp'] = !empty($m['last_api_sync_at']) ? strtotime($m['last_api_sync_at']) : time();
    $m['odds_1x2'] = $marketsMap[$m['id']]['1x2'] ?? ['1' => 2.00, 'X' => 3.20, '2' => 3.50];
    $m['markets'] = $marketsMap[$m['id']] ?? [];
}
unset($m);

echo json_encode([
    'ok' => true,
    'count' => count($liveMatches),
    'server_time' => time(),
    'matches' => $liveMatches
]);

