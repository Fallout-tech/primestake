<?php
// Seeder for complete matches, teams, leagues, and markets
require_once __DIR__ . '/../config/database.php';

$db = getDB();

// 1. Teams data
$teamsData = [
    // Football
    ['sport' => 'football', 'name' => 'Arsenal', 'abbr' => 'ARS', 'p_color' => '#d4202a', 't_color' => '#ffffff'],
    ['sport' => 'football', 'name' => 'Chelsea', 'abbr' => 'CHE', 'p_color' => '#1f4fb5', 't_color' => '#ffffff'],
    ['sport' => 'football', 'name' => 'Real Madrid', 'abbr' => 'RMA', 'p_color' => '#ece8df', 't_color' => '#1c2a5a'],
    ['sport' => 'football', 'name' => 'Barcelona', 'abbr' => 'BAR', 'p_color' => '#a50044', 't_color' => '#ffd23f'],
    ['sport' => 'football', 'name' => 'AC Milan', 'abbr' => 'ACM', 'p_color' => '#c8102e', 't_color' => '#111111'],
    ['sport' => 'football', 'name' => 'Inter Milan', 'abbr' => 'INT', 'p_color' => '#0b3d91', 't_color' => '#ffffff'],
    ['sport' => 'football', 'name' => 'Bayern Munich', 'abbr' => 'BAY', 'p_color' => '#dc052d', 't_color' => '#ffffff'],
    ['sport' => 'football', 'name' => 'Dortmund', 'abbr' => 'BVB', 'p_color' => '#fdd900', 't_color' => '#111111'],
    // Basketball
    ['sport' => 'basketball', 'name' => 'Lakers', 'abbr' => 'LAL', 'p_color' => '#552583', 't_color' => '#fdb927'],
    ['sport' => 'basketball', 'name' => 'Warriors', 'abbr' => 'GSW', 'p_color' => '#1d428a', 't_color' => '#ffc72c'],
    ['sport' => 'basketball', 'name' => 'Celtics', 'abbr' => 'BOS', 'p_color' => '#007a33', 't_color' => '#ffffff'],
    ['sport' => 'basketball', 'name' => 'Bucks', 'abbr' => 'MIL', 'p_color' => '#00471b', 't_color' => '#eee1c6'],
    // Tennis
    ['sport' => 'tennis', 'name' => 'J. Sinner', 'abbr' => 'SIN', 'p_color' => '#ff5722', 't_color' => '#ffffff'],
    ['sport' => 'tennis', 'name' => 'C. Alcaraz', 'abbr' => 'ALC', 'p_color' => '#e91e63', 't_color' => '#ffffff'],
    ['sport' => 'tennis', 'name' => 'I. Swiatek', 'abbr' => 'SWI', 'p_color' => '#9c27b0', 't_color' => '#ffffff'],
    ['sport' => 'tennis', 'name' => 'E. Rybakina', 'abbr' => 'RYB', 'p_color' => '#3f51b5', 't_color' => '#ffffff'],
    // Ice Hockey
    ['sport' => 'ice-hockey', 'name' => 'Rangers', 'abbr' => 'NYR', 'p_color' => '#0038a8', 't_color' => '#ffffff'],
    ['sport' => 'ice-hockey', 'name' => 'Bruins', 'abbr' => 'BOS', 'p_color' => '#fdb927', 't_color' => '#111111'],
    // Volleyball
    ['sport' => 'volleyball', 'name' => 'Brazil', 'abbr' => 'BRA', 'p_color' => '#009c3b', 't_color' => '#ffdf00'],
    ['sport' => 'volleyball', 'name' => 'Poland', 'abbr' => 'POL', 'p_color' => '#ffffff', 't_color' => '#dc143c']
];

$sportMap = [];
$sRows = $db->query("SELECT id, slug FROM sports")->fetchAll();
foreach ($sRows as $sr) {
    $sportMap[$sr['slug']] = (int)$sr['id'];
}

$teamMap = [];
$tStmt = $db->prepare("INSERT INTO teams (sport_id, name, abbreviation, primary_color, text_color, source) VALUES (?, ?, ?, ?, ?, 'manual') ON DUPLICATE KEY UPDATE abbreviation=VALUES(abbreviation), primary_color=VALUES(primary_color), text_color=VALUES(text_color)");
foreach ($teamsData as $td) {
    $sId = $sportMap[$td['sport']] ?? 1;
    $tCheck = $db->prepare("SELECT id FROM teams WHERE name = ? LIMIT 1");
    $tCheck->execute([$td['name']]);
    $tId = $tCheck->fetchColumn();
    if (!$tId) {
        $tStmt->execute([$sId, $td['name'], $td['abbr'], $td['p_color'], $td['t_color']]);
        $tId = $db->lastInsertId();
    } else {
        $db->prepare("UPDATE teams SET abbreviation = ?, primary_color = ?, text_color = ? WHERE id = ?")
           ->execute([$td['abbr'], $td['p_color'], $td['t_color'], $tId]);
    }
    $teamMap[$td['name']] = (int)$tId;
}

// 2. Leagues data
$leaguesData = [
    ['sport' => 'football', 'name' => 'Premier League', 'country' => 'England'],
    ['sport' => 'football', 'name' => 'La Liga', 'country' => 'Spain'],
    ['sport' => 'football', 'name' => 'Serie A', 'country' => 'Italy'],
    ['sport' => 'football', 'name' => 'Bundesliga', 'country' => 'Germany'],
    ['sport' => 'basketball', 'name' => 'NBA', 'country' => 'USA'],
    ['sport' => 'tennis', 'name' => 'ATP Paris Masters', 'country' => 'France'],
    ['sport' => 'tennis', 'name' => 'WTA Finals', 'country' => 'International'],
    ['sport' => 'ice-hockey', 'name' => 'NHL', 'country' => 'USA / Canada'],
    ['sport' => 'volleyball', 'name' => 'Nations League', 'country' => 'International']
];

$leagueMap = [];
foreach ($leaguesData as $ld) {
    $sId = $sportMap[$ld['sport']] ?? 1;
    $lCheck = $db->prepare("SELECT id FROM leagues WHERE name = ? LIMIT 1");
    $lCheck->execute([$ld['name']]);
    $lId = $lCheck->fetchColumn();
    if (!$lId) {
        $db->prepare("INSERT INTO leagues (sport_id, name, country, sort_order) VALUES (?, ?, ?, 1)")
           ->execute([$sId, $ld['name'], $ld['country']]);
        $lId = $db->lastInsertId();
    }
    $leagueMap[$ld['name']] = (int)$lId;
}

// 3. Matches data (Live in-play matches and Upcoming scheduled fixtures)
$matchesData = [
    [
        'sport' => 'football', 'league' => 'Premier League', 'home' => 'Arsenal', 'away' => 'Chelsea',
        'hs' => 1, 'as' => 1, 'offset_mins' => -54, 'period' => null,
        'odds_1x2' => [1.85, 3.40, 4.20],
        'odds_ou' => [1.95, 1.85],
        'odds_btts' => [1.70, 2.10],
        'odds_ah' => [1.90, 1.90]
    ],
    [
        'sport' => 'football', 'league' => 'La Liga', 'home' => 'Real Madrid', 'away' => 'Barcelona',
        'hs' => 2, 'as' => 0, 'offset_mins' => -68, 'period' => null,
        'odds_1x2' => [2.10, 3.50, 3.15],
        'odds_ou' => [1.80, 2.00],
        'odds_btts' => [2.20, 1.65],
        'odds_ah' => [2.05, 1.75]
    ],
    [
        'sport' => 'football', 'league' => 'Serie A', 'home' => 'AC Milan', 'away' => 'Inter Milan',
        'hs' => 0, 'as' => 0, 'offset_mins' => -32, 'period' => null,
        'odds_1x2' => [2.65, 3.10, 2.75],
        'odds_ou' => [2.10, 1.70],
        'odds_btts' => [1.95, 1.85],
        'odds_ah' => [1.85, 1.95]
    ],
    [
        'sport' => 'football', 'league' => 'Bundesliga', 'home' => 'Bayern Munich', 'away' => 'Dortmund',
        'hs' => 0, 'as' => 0, 'offset_mins' => 20, 'period' => null,
        'odds_1x2' => [1.55, 4.40, 5.30],
        'odds_ou' => [1.75, 2.05],
        'odds_btts' => [1.60, 2.30],
        'odds_ah' => [2.15, 1.70]
    ],
    [
        'sport' => 'basketball', 'league' => 'NBA', 'home' => 'Lakers', 'away' => 'Warriors',
        'hs' => 96, 'as' => 91, 'offset_mins' => -40, 'period' => 'Q3 6:12',
        'odds_1x2' => [1.90, 0, 1.90],
        'odds_tot' => [1.90, 1.90]
    ],
    [
        'sport' => 'basketball', 'league' => 'NBA', 'home' => 'Celtics', 'away' => 'Bucks',
        'hs' => 0, 'as' => 0, 'offset_mins' => 50, 'period' => null,
        'odds_1x2' => [2.05, 0, 1.75],
        'odds_tot' => [1.85, 1.95]
    ],
    [
        'sport' => 'tennis', 'league' => 'ATP Paris Masters', 'home' => 'J. Sinner', 'away' => 'C. Alcaraz',
        'hs' => 6, 'as' => 4, 'offset_mins' => -25, 'period' => 'Set 1',
        'odds_1x2' => [1.70, 0, 2.15],
        'odds_tot' => [1.90, 1.90]
    ],
    [
        'sport' => 'tennis', 'league' => 'WTA Finals', 'home' => 'I. Swiatek', 'away' => 'E. Rybakina',
        'hs' => 0, 'as' => 0, 'offset_mins' => 120, 'period' => null,
        'odds_1x2' => [1.55, 0, 2.40],
        'odds_tot' => [1.80, 2.00]
    ],
    [
        'sport' => 'ice-hockey', 'league' => 'NHL', 'home' => 'Rangers', 'away' => 'Bruins',
        'hs' => 1, 'as' => 1, 'offset_mins' => -18, 'period' => 'P1 2:10',
        'odds_1x2' => [2.30, 3.80, 2.20],
        'odds_tot' => [1.90, 1.90]
    ],
    [
        'sport' => 'volleyball', 'league' => 'Nations League', 'home' => 'Brazil', 'away' => 'Poland',
        'hs' => 0, 'as' => 0, 'offset_mins' => 180, 'period' => null,
        'odds_1x2' => [1.65, 0, 2.25],
        'odds_tot' => [1.85, 1.95]
    ]
];

$mInsert = $db->prepare("
    INSERT INTO matches (league_id, sport_id, home_team_id, away_team_id, source, status, kickoff_at, duration_minutes, score_home, score_away, clock_minutes, period, is_featured)
    VALUES (?, ?, ?, ?, 'manual', ?, ?, 90, ?, ?, ?, ?, 1)
");

$mktInsert = $db->prepare("
    INSERT INTO markets (match_id, market_type, market_label, selection_key, selection_label, pick_text, odds)
    VALUES (?, ?, ?, ?, ?, ?, ?)
");

function upsertMarket($db, $mId, $mType, $mLabel, $selKey, $selLabel, $pick, $odds) {
    $chk = $db->prepare("SELECT id FROM markets WHERE match_id = ? AND market_type = ? AND selection_key = ? LIMIT 1");
    $chk->execute([$mId, $mType, $selKey]);
    $mktId = $chk->fetchColumn();
    if ($mktId) {
        $db->prepare("UPDATE markets SET odds = ?, market_label = ?, selection_label = ?, pick_text = ? WHERE id = ?")
           ->execute([$odds, $mLabel, $selLabel, $pick, $mktId]);
    } else {
        $db->prepare("INSERT INTO markets (match_id, market_type, market_label, selection_key, selection_label, pick_text, odds) VALUES (?, ?, ?, ?, ?, ?, ?)")
           ->execute([$mId, $mType, $mLabel, $selKey, $selLabel, $pick, $odds]);
    }
}

foreach ($matchesData as $md) {
    $sId = $sportMap[$md['sport']] ?? 1;
    $lId = $leagueMap[$md['league']] ?? 1;
    $hId = $teamMap[$md['home']] ?? 1;
    $aId = $teamMap[$md['away']] ?? 2;

    $mCheck = $db->prepare("SELECT id FROM matches WHERE home_team_id = ? AND away_team_id = ? LIMIT 1");
    $mCheck->execute([$hId, $aId]);
    $mId = $mCheck->fetchColumn();

    $offset = (int)($md['offset_mins'] ?? 0);
    $kickoffAt = date('Y-m-d H:i:s', time() + ($offset * 60));
    $status = ($offset <= 0) ? 'live' : 'scheduled';
    $clock = ($offset <= 0) ? abs($offset) : 0;

    if (!$mId) {
        $mInsert->execute([$lId, $sId, $hId, $aId, $status, $kickoffAt, $md['hs'], $md['as'], $clock, $md['period']]);
        $mId = $db->lastInsertId();
    } else {
        $db->prepare("UPDATE matches SET score_home = ?, score_away = ?, clock_minutes = ?, period = ?, status = ?, kickoff_at = ? WHERE id = ?")
           ->execute([$md['hs'], $md['as'], $clock, $md['period'], $status, $kickoffAt, $mId]);
    }

    // 1X2 market
    if (!empty($md['odds_1x2'])) {
        $o = $md['odds_1x2'];
        upsertMarket($db, $mId, '1x2', 'Match Result', '1', '1', $md['home'], $o[0]);
        if (isset($o[1]) && $o[1] > 0) {
            upsertMarket($db, $mId, '1x2', 'Match Result', 'X', 'X', 'Draw', $o[1]);
        }
        upsertMarket($db, $mId, '1x2', 'Match Result', '2', '2', $md['away'], $o[2] ?? $o[1]);
    }

    // Over/Under
    if (!empty($md['odds_ou'])) {
        upsertMarket($db, $mId, 'ou', 'Over/Under', 'O 2.5', 'Over 2.5', 'Over 2.5 Goals', $md['odds_ou'][0]);
        upsertMarket($db, $mId, 'ou', 'Over/Under', 'U 2.5', 'Under 2.5', 'Under 2.5 Goals', $md['odds_ou'][1]);
    }

    // BTTS
    if (!empty($md['odds_btts'])) {
        upsertMarket($db, $mId, 'btts', 'Both Teams to Score', 'Yes', 'Yes', 'Both Teams Score: Yes', $md['odds_btts'][0]);
        upsertMarket($db, $mId, 'btts', 'Both Teams to Score', 'No', 'No', 'Both Teams Score: No', $md['odds_btts'][1]);
    }

    // Asian Handicap
    if (!empty($md['odds_ah'])) {
        upsertMarket($db, $mId, 'ah', 'Asian Handicap', '1 -0.5', $md['home'] . ' -0.5', $md['home'] . ' -0.5', $md['odds_ah'][0]);
        upsertMarket($db, $mId, 'ah', 'Asian Handicap', '2 +0.5', $md['away'] . ' +0.5', $md['away'] . ' +0.5', $md['odds_ah'][1]);
    }

    // Total points/goals
    if (!empty($md['odds_tot'])) {
        upsertMarket($db, $mId, 'tot', 'Total Points', 'Over', 'Over', 'Over Points', $md['odds_tot'][0]);
        upsertMarket($db, $mId, 'tot', 'Total Points', 'Under', 'Under', 'Under Points', $md['odds_tot'][1]);
    }
}

echo "Successfully seeded all real-time matches, teams, leagues and markets into MySQL!\n";
