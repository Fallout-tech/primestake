<?php
// ============================================================
//  ROVIXO BET — API-Sports Live Sync & Auto-Scheduler Service
// ============================================================

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/api_sports.php';
require_once __DIR__ . '/settlement.php';

/**
 * Auto-migrate and ensure necessary schema columns exist for API matches and cashout
 */
function ensureAPISchema(PDO $db) {
    static $ensured = false;
    if ($ensured) return;
    $ensured = true;
    if (function_exists('isPgSQL') && isPgSQL($db)) return;

    try {
        // Drop foreign keys on home_team_id / away_team_id if present so API matches do not require rows in teams
        try {
            $fks = $db->query("
                SELECT CONSTRAINT_NAME 
                FROM information_schema.KEY_COLUMN_USAGE 
                WHERE TABLE_SCHEMA = DATABASE() 
                  AND TABLE_NAME = 'matches' 
                  AND REFERENCED_TABLE_NAME = 'teams'
            ")->fetchAll(PDO::FETCH_COLUMN);
            foreach ($fks as $fkName) {
                $db->exec("ALTER TABLE matches DROP FOREIGN KEY `$fkName`");
            }
        } catch (Throwable $eFk) {}

        $colsInfo = $db->query("SHOW COLUMNS FROM matches")->fetchAll(PDO::FETCH_ASSOC);
        $cols = array_column($colsInfo, 'Field');
        foreach ($colsInfo as $cInfo) {
            if (in_array($cInfo['Field'], ['home_team_id', 'away_team_id'], true) && strtoupper($cInfo['Null'] ?? '') === 'NO') {
                $db->exec("ALTER TABLE matches MODIFY COLUMN `{$cInfo['Field']}` SMALLINT UNSIGNED NULL DEFAULT NULL");
            }
        }

        if (!in_array('api_home_name', $cols, true)) {
            $db->exec("ALTER TABLE matches ADD COLUMN api_home_name VARCHAR(150) NULL DEFAULT NULL AFTER away_team_id");
        }
        if (!in_array('api_away_name', $cols, true)) {
            $db->exec("ALTER TABLE matches ADD COLUMN api_away_name VARCHAR(150) NULL DEFAULT NULL AFTER api_home_name");
        }
        if (!in_array('api_home_logo', $cols, true)) {
            $db->exec("ALTER TABLE matches ADD COLUMN api_home_logo VARCHAR(255) NULL DEFAULT NULL AFTER api_away_name");
        }
        if (!in_array('api_away_logo', $cols, true)) {
            $db->exec("ALTER TABLE matches ADD COLUMN api_away_logo VARCHAR(255) NULL DEFAULT NULL AFTER api_home_logo");
        }
        if (!in_array('api_elapsed', $cols, true)) {
            $db->exec("ALTER TABLE matches ADD COLUMN api_elapsed INT NULL DEFAULT NULL AFTER clock_minutes");
        }
        if (!in_array('is_odds_locked', $cols, true)) {
            $db->exec("ALTER TABLE matches ADD COLUMN is_odds_locked TINYINT(1) NOT NULL DEFAULT 0 AFTER odds_locked");
        }
        if (!in_array('is_cashout_locked', $cols, true)) {
            $db->exec("ALTER TABLE matches ADD COLUMN is_cashout_locked TINYINT(1) NOT NULL DEFAULT 0 AFTER is_odds_locked");
        }
        if (!in_array('match_status', $cols, true)) {
            $db->exec("ALTER TABLE matches ADD COLUMN match_status VARCHAR(10) NULL DEFAULT 'NS' AFTER period");
        }
        if (!in_array('last_api_sync_at', $cols, true)) {
            $db->exec("ALTER TABLE matches ADD COLUMN last_api_sync_at DATETIME NULL DEFAULT NULL AFTER last_tick_at");
        }

        $slipCols = $db->query("SHOW COLUMNS FROM bet_slips")->fetchAll(PDO::FETCH_COLUMN);
        if (!in_array('cashout_amount', $slipCols, true)) {
            $db->exec("ALTER TABLE bet_slips ADD COLUMN cashout_amount DECIMAL(15,2) NULL DEFAULT NULL AFTER actual_return");
        }
    } catch (Throwable $e) {}
}

// Auto-run schema check
if (isset($db) && $db instanceof PDO) {
    ensureAPISchema($db);
}

/**
 * Generate sensible team abbreviation from name
 */
function makeTeamAbbr($name) {
    $clean = preg_replace('/[^a-zA-Z]/', '', $name);
    return strtoupper(substr($clean ?: 'TEM', 0, 3));
}

/**
 * Generate realistic 1X2, Over/Under, BTTS odds for an API match
 */
function generateApiMatchOdds() {
    $type = rand(1, 3);
    if ($type === 1) { // Home favorite
        $h = round(1.65 + (rand(0, 40) / 100), 2);
        $d = round(3.40 + (rand(0, 50) / 100), 2);
        $a = round(3.90 + (rand(0, 150) / 100), 2);
    } elseif ($type === 2) { // Even match
        $h = round(2.30 + (rand(0, 40) / 100), 2);
        $d = round(3.10 + (rand(0, 30) / 100), 2);
        $a = round(2.60 + (rand(0, 50) / 100), 2);
    } else { // Away favorite
        $h = round(3.50 + (rand(0, 120) / 100), 2);
        $d = round(3.30 + (rand(0, 40) / 100), 2);
        $a = round(1.75 + (rand(0, 45) / 100), 2);
    }
    return [
        '1' => $h,
        'X' => $d,
        '2' => $a,
        'over' => round(1.75 + (rand(0, 30) / 100), 2),
        'under' => round(1.85 + (rand(0, 30) / 100), 2),
        'btts_yes' => round(1.70 + (rand(0, 35) / 100), 2),
        'btts_no' => round(1.95 + (rand(0, 35) / 100), 2)
    ];
}

/**
 * Pull random fixtures from API-Sports across target dates (Presets: today, tomorrow, next_2_days, etc.)
 * Distributes matches across spaced kickoff slots with zero team conflicts.
 */
function pullApiFootballFixtures($db, $daysAhead = 2, $matchesPerDay = 15, $replaceExisting = true, $leagueId = null, $preset = null) {
    ensureAPISchema($db);

    $timeSlots = [
        '09:00:00', '10:00:00', '11:00:00', '12:00:00', '13:00:00',
        '14:00:00', '15:00:00', '16:00:00', '17:00:00', '18:00:00',
        '19:00:00', '20:00:00', '21:00:00', '22:00:00', '22:45:00'
    ];

    $sportId = (int)$db->query("SELECT id FROM sports WHERE slug = 'football' LIMIT 1")->fetchColumn();
    if (!$sportId) $sportId = 1;

    $scheduledTotal = 0;
    $targetDates = [];
    $details = [];

    // Map presets to day offsets
    $dayOffsets = [];
    if ($preset === 'today') {
        $dayOffsets = [0];
    } elseif ($preset === 'tomorrow') {
        $dayOffsets = [1];
    } elseif ($preset === 'next_3_days') {
        $dayOffsets = [1, 2, 3];
    } elseif ($preset === 'next_7_days') {
        $dayOffsets = [1, 2, 3, 4, 5, 6, 7];
    } else {
        $cnt = max(1, min(7, (int)$daysAhead));
        $dayOffsets = range(1, $cnt);
    }

    // If single-day preset and default 15 per day was passed, pull 30 random matches
    if (count($dayOffsets) === 1 && $matchesPerDay === 15) {
        $matchesPerDay = 30;
    }

    // If replacing / pulling a fresh batch, clean up previous unbetted scheduled API matches
    if ($replaceExisting) {
        $unbettedIds = $db->query("
            SELECT id FROM matches 
            WHERE source = 'api' AND status = 'scheduled'
              AND id NOT IN (SELECT DISTINCT match_id FROM bet_slip_legs)
        ")->fetchAll(PDO::FETCH_COLUMN);

        if (!empty($unbettedIds)) {
            $in = implode(',', array_map('intval', $unbettedIds));
            $db->exec("DELETE FROM markets WHERE match_id IN ($in)");
            $db->exec("DELETE FROM matches WHERE id IN ($in)");
        }
    }

    foreach ($dayOffsets as $d) {
        $targetDate = date('Y-m-d', strtotime("+$d days"));
        $targetDates[] = $targetDate;

        // Get existing fixture IDs to prevent duplicate insertion
        $existingFixtureIds = $db->query("SELECT api_fixture_id FROM matches WHERE api_fixture_id IS NOT NULL")
                                 ->fetchAll(PDO::FETCH_COLUMN);
        $existingMap = array_flip($existingFixtureIds);

        // Fetch team names that are already playing on this date to ensure zero conflict
        $dayBusyTeams = [];
        $stmtBusy = $db->prepare("
            SELECT COALESCE(ht.name, m.api_home_name) AS home_name,
                   COALESCE(at.name, m.api_away_name) AS away_name
            FROM matches m
            LEFT JOIN teams ht ON ht.id = m.home_team_id
            LEFT JOIN teams at ON at.id = m.away_team_id
            WHERE DATE(m.kickoff_at) = ? AND m.status != 'cancelled'
        ");
        $stmtBusy->execute([$targetDate]);
        foreach ($stmtBusy->fetchAll(PDO::FETCH_ASSOC) as $row) {
            if (!empty($row['home_name'])) $dayBusyTeams[strtolower(trim($row['home_name']))] = true;
            if (!empty($row['away_name'])) $dayBusyTeams[strtolower(trim($row['away_name']))] = true;
        }

        // Call API-Sports for this date
        $params = ['date' => $targetDate];
        if (!empty($leagueId)) {
            $params['league'] = (int)$leagueId;
            $params['season'] = date('Y', strtotime($targetDate));
        }
        $apiRes = callApiSports('fixtures', $params);
        if (!$apiRes['ok'] || empty($apiRes['data']['response'])) {
            continue;
        }

        $fixtures = $apiRes['data']['response'];
        // Shuffle to get a rich, varied, random distribution of matches per day
        shuffle($fixtures);

        $daySelected = 0;
        foreach ($fixtures as $f) {
            if ($daySelected >= $matchesPerDay) break;

            $apiFixId = (string)($f['fixture']['id'] ?? '');
            if (empty($apiFixId) || isset($existingMap[$apiFixId])) {
                continue;
            }

            $hName = trim($f['teams']['home']['name'] ?? '');
            $aName = trim($f['teams']['away']['name'] ?? '');
            $hLogo = $f['teams']['home']['logo'] ?? null;
            $aLogo = $f['teams']['away']['logo'] ?? null;

            if (empty($hName) || empty($aName) || strcasecmp($hName, $aName) === 0) {
                continue;
            }

            $hKey = strtolower($hName);
            $aKey = strtolower($aName);

            // Conflict Check: neither team may play more than once on the same day
            if (isset($dayBusyTeams[$hKey]) || isset($dayBusyTeams[$aKey])) {
                continue;
            }

            // Resolve or Insert League (Note: teams are NOT inserted into the teams table)
            $lName = trim($f['league']['name'] ?? 'Football League');
            $lCountry = trim($f['league']['country'] ?? 'Global');
            $lApiId = (string)($f['league']['id'] ?? '');
            $lLogo = $f['league']['logo'] ?? null;

            $stmtL = $db->prepare("SELECT id FROM leagues WHERE api_league_id = ? OR name = ? LIMIT 1");
            $stmtL->execute([$lApiId, $lName]);
            $localLeagueId = (int)$stmtL->fetchColumn();
            if (!$localLeagueId) {
                $db->prepare("
                    INSERT INTO leagues (sport_id, name, country, logo_url, api_league_id)
                    VALUES (?, ?, ?, ?, ?)
                ")->execute([$sportId, $lName, $lCountry, $lLogo, $lApiId]);
                $localLeagueId = (int)$db->lastInsertId();
            }

            // Assign real kickoff timestamp from API-Sports if available, otherwise spaced slot
            $slot = $timeSlots[$daySelected % count($timeSlots)];
            $kickoffAt = !empty($f['fixture']['timestamp']) 
                ? date('Y-m-d H:i:s', $f['fixture']['timestamp']) 
                : (!empty($f['fixture']['date']) ? date('Y-m-d H:i:s', strtotime($f['fixture']['date'])) : "$targetDate $slot");

            // Mark teams as busy for today
            $dayBusyTeams[$hKey] = true;
            $dayBusyTeams[$aKey] = true;
            $existingMap[$apiFixId] = true;

            $fixtureStatus = strtoupper($f['fixture']['status']['short'] ?? 'NS');

            // Insert Match with API team names/logos directly on matches (home_team_id = NULL, away_team_id = NULL, director_plan = NULL)
            $mIns = $db->prepare("
                INSERT INTO matches (
                    league_id, sport_id, home_team_id, away_team_id,
                    api_home_name, api_away_name, api_home_logo, api_away_logo, source,
                    api_fixture_id, status, match_status, kickoff_at, duration_minutes, score_home, score_away,
                    clock_minutes, api_elapsed, is_odds_locked, is_cashout_locked, period, result, is_featured, director_plan
                ) VALUES (
                    ?, ?, NULL, NULL,
                    ?, ?, ?, ?, 'api',
                    ?, 'scheduled', ?, ?, 90, 0, 0,
                    0, 0, 0, 0, NULL, NULL, 1, NULL
                )
            ");
            $mIns->execute([
                $localLeagueId, $sportId,
                $hName, $aName, $hLogo, $aLogo,
                $apiFixId, $fixtureStatus, $kickoffAt
            ]);
            $matchId = (int)$db->lastInsertId();

            // Insert Markets & Odds with base_odds
            $odds = generateApiMatchOdds();
            $insMkt = $db->prepare("
                INSERT INTO markets (match_id, market_type, market_label, selection_key, selection_label, pick_text, odds, base_odds, is_active)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, 1)
            ");

            // 1X2 Market
            $insMkt->execute([$matchId, '1x2', 'Match Result', '1', '1', $hName, $odds['1'], $odds['1']]);
            $insMkt->execute([$matchId, '1x2', 'Match Result', 'X', 'X', 'Draw', $odds['X'], $odds['X']]);
            $insMkt->execute([$matchId, '1x2', 'Match Result', '2', '2', $aName, $odds['2'], $odds['2']]);

            // Over / Under 2.5
            $insMkt->execute([$matchId, 'ou', 'Over/Under 2.5 Goals', 'Over 2.5', 'Over', 'Over 2.5 Goals', $odds['over'], $odds['over']]);
            $insMkt->execute([$matchId, 'ou', 'Over/Under 2.5 Goals', 'Under 2.5', 'Under', 'Under 2.5 Goals', $odds['under'], $odds['under']]);

            // BTTS
            $insMkt->execute([$matchId, 'btts', 'Both Teams to Score', 'Yes', 'Yes', 'BTTS Yes', $odds['btts_yes'], $odds['btts_yes']]);
            $insMkt->execute([$matchId, 'btts', 'Both Teams to Score', 'No', 'No', 'BTTS No', $odds['btts_no'], $odds['btts_no']]);

            // Total Goals
            $insMkt->execute([$matchId, 'tot', 'Total Goals', 'Over', 'Over', 'Over Total Goals', 1.85, 1.85]);
            $insMkt->execute([$matchId, 'tot', 'Total Goals', 'Under', 'Under', 'Under Total Goals', 1.95, 1.95]);

            $scheduledTotal++;
            $daySelected++;

            $details[] = [
                'id' => $matchId,
                'api_fixture_id' => $apiFixId,
                'league' => $lName,
                'home' => $hName,
                'away' => $aName,
                'kickoff' => $kickoffAt,
                'odds' => $odds
            ];
        }
    }

    return [
        'ok' => ($scheduledTotal > 0),
        'scheduled_matches' => $scheduledTotal,
        'target_dates' => $targetDates,
        'details' => $details,
        'msg' => ($scheduledTotal > 0)
            ? "Successfully scheduled $scheduledTotal random API football matches across " . implode(' and ', $targetDates) . "!"
            : "No API matches could be scheduled for " . implode(' and ', $targetDates) . ". Please verify API connectivity."
    ];
}

/**
 * Real-Time Live Match Synchronization (Heartbeat + Batch API Polling)
 * Synchronizes real-time scores, minutes, and states from v3.football.api-sports.io
 */
function syncAPILiveMatches(PDO $db, bool $force = false) {
    ensureAPISchema($db);

    // 1. Fetch any API matches currently live, in halftime, scheduled to kick off within 15 min,
    // OR recently finished matches that need their final official real-time scores confirmed
    $activeApiMatches = $db->query("
        SELECT id, api_fixture_id, score_home, score_away, clock_minutes, api_elapsed, status, match_status, kickoff_at
        FROM matches 
        WHERE source = 'api' 
          AND api_fixture_id IS NOT NULL
          AND (
              (status IN ('live', 'halftime', 'scheduled') AND kickoff_at <= DATE_ADD(NOW(), INTERVAL 15 MINUTE))
              OR (status = 'finished' AND (match_status IS NULL OR match_status != 'FT'))
              OR (status = 'finished' AND kickoff_at >= DATE_SUB(NOW(), INTERVAL 4 HOUR) AND (last_api_sync_at IS NULL OR last_api_sync_at < DATE_SUB(NOW(), INTERVAL 10 MINUTE)))
          )
    ")->fetchAll(PDO::FETCH_ASSOC);

    if (empty($activeApiMatches)) {
        return ['ok' => true, 'synced' => false, 'reason' => 'no_active_api_matches'];
    }

    // 2. Throttle checks: max 1 API request every 6 seconds across all clients unless $force = true
    $cacheFile = sys_get_temp_dir() . '/rovixo_api_sync.last';
    $now = time();
    $lastSync = 0;
    if (file_exists($cacheFile)) {
        $lastSync = (int)@file_get_contents($cacheFile);
    }

    if (!$force && ($now - $lastSync) < 6) {
        return [
            'ok' => true,
            'synced' => false,
            'reason' => 'throttled',
            'remaining_seconds' => 6 - ($now - $lastSync)
        ];
    }

    @file_put_contents($cacheFile, (string)$now);

    // 3. Batch Fetching: Batch fixture IDs in chunks of up to 20 (fixtures?ids=...)
    $fixtureIds = array_values(array_unique(array_filter(array_column($activeApiMatches, 'api_fixture_id'))));
    $liveMap = [];

    if (!empty($fixtureIds)) {
        $chunks = array_chunk($fixtureIds, 20);
        foreach ($chunks as $chunk) {
            $apiRes = callApiSports('fixtures', ['ids' => implode('-', $chunk)]);
            if (!empty($apiRes['ok']) && !empty($apiRes['data']['response'])) {
                foreach ($apiRes['data']['response'] as $f) {
                    $fixId = (string)($f['fixture']['id'] ?? '');
                    if ($fixId !== '') $liveMap[$fixId] = $f;
                }
            }
        }
    }

    // Fallback: bulk live fixtures if IDs filter returns empty
    if (empty($liveMap)) {
        $apiRes = callApiSports('fixtures', ['live' => 'all']);
        if (!empty($apiRes['ok']) && !empty($apiRes['data']['response'])) {
            foreach ($apiRes['data']['response'] as $f) {
                $fixId = (string)($f['fixture']['id'] ?? '');
                if ($fixId !== '') $liveMap[$fixId] = $f;
            }
        }
    }

    if (empty($liveMap)) {
        return ['ok' => false, 'error' => $apiRes['error'] ?? 'No live fixtures returned by API-Sports.'];
    }

    $goalsDetected = [];
    $finishedMatches = [];
    $updatedMatches = [];

    foreach ($activeApiMatches as $m) {
        $fixId = (string)$m['api_fixture_id'];
        if (!isset($liveMap[$fixId])) continue;

        $f = $liveMap[$fixId];
        $apiH = isset($f['goals']['home']) && $f['goals']['home'] !== null ? (int)$f['goals']['home'] : 0;
        $apiA = isset($f['goals']['away']) && $f['goals']['away'] !== null ? (int)$f['goals']['away'] : 0;
        $elapsed = isset($f['fixture']['status']['elapsed']) && $f['fixture']['status']['elapsed'] !== null 
            ? (int)$f['fixture']['status']['elapsed'] 
            : (int)($m['api_elapsed'] ?: 1);
        $statusShort = strtoupper(trim($f['fixture']['status']['short'] ?? '1H'));

        $oldH = (int)$m['score_home'];
        $oldA = (int)$m['score_away'];
        $goalScored = ($apiH > $oldH) || ($apiA > $oldA);

        // Status mappings
        $isFinished = in_array($statusShort, ['FT', 'AET', 'PEN']);
        $isInPlay   = in_array($statusShort, ['1H', '2H', 'HT', 'ET', 'BT', 'P', 'LIVE', 'INT']);
        $isCancelled = in_array($statusShort, ['POST', 'CANC', 'ABD', 'AWD', 'WO']);

        if ($isFinished) {
            $res1x2 = ($apiH > $apiA ? 'home' : ($apiA > $apiH ? 'away' : 'draw'));
            $finalPeriod = ($statusShort === 'FT') ? 'FT' : $statusShort;

            $db->prepare("
                UPDATE matches 
                SET status = 'finished', match_status = 'FT', score_home = ?, score_away = ?,
                    clock_minutes = 90, api_elapsed = 90, period = ?, result = ?, 
                    director_plan = NULL, last_api_sync_at = NOW()
                WHERE id = ?
            ")->execute([
                $apiH, $apiA,
                $finalPeriod, $res1x2,
                $m['id']
            ]);

            // Automatic settlement hook! Immediately settle bets for concluded match
            settleFinishedMatchBets($db, (int)$m['id']);
            $finishedMatches[] = (int)$m['id'];
        } elseif ($isInPlay) {
            $displayPeriod = ($statusShort === 'HT') ? 'HT' : $statusShort;
            $db->prepare("
                UPDATE matches 
                SET status = 'live', match_status = ?, score_home = ?, score_away = ?,
                    clock_minutes = ?, api_elapsed = ?, period = ?, 
                    director_plan = NULL, last_api_sync_at = NOW()
                WHERE id = ?
            ")->execute([$statusShort, $apiH, $apiA, $elapsed, $elapsed, $displayPeriod, $m['id']]);

            $updatedMatches[] = (int)$m['id'];

            if ($goalScored) {
                $goalsDetected[] = [
                    'match_id' => $m['id'],
                    'home_score' => $apiH,
                    'away_score' => $apiA,
                    'minute' => $elapsed
                ];

                // Dynamically update in-play 1X2 odds on goal
                $base1 = 2.10; $baseX = 3.20; $base2 = 3.20;
                $cur1x2 = $db->query("SELECT selection_key, odds FROM markets WHERE match_id = {$m['id']} AND market_type = '1x2'")->fetchAll(PDO::FETCH_KEY_PAIR);
                if (!empty($cur1x2['1'])) $base1 = (float)$cur1x2['1'];
                if (!empty($cur1x2['X'])) $baseX = (float)$cur1x2['X'];
                if (!empty($cur1x2['2'])) $base2 = (float)$cur1x2['2'];

                $dyn = calculateInPlayOdds($base1, $baseX, $base2, $apiH, $apiA, $elapsed, 90);
                $db->prepare("UPDATE markets SET odds = ? WHERE match_id = ? AND market_type = '1x2' AND selection_key = '1'")->execute([$dyn['o1'], $m['id']]);
                $db->prepare("UPDATE markets SET odds = ? WHERE match_id = ? AND market_type = '1x2' AND selection_key = 'X'")->execute([$dyn['oX'], $m['id']]);
                $db->prepare("UPDATE markets SET odds = ? WHERE match_id = ? AND market_type = '1x2' AND selection_key = '2'")->execute([$dyn['o2'], $m['id']]);
            }
        } elseif ($isCancelled) {
            $db->prepare("
                UPDATE matches 
                SET status = 'cancelled', match_status = ?, last_api_sync_at = NOW()
                WHERE id = ?
            ")->execute([$statusShort, $m['id']]);
        } elseif (in_array($statusShort, ['NS', 'TBD'])) {
            $db->prepare("
                UPDATE matches 
                SET status = 'scheduled', match_status = ?, score_home = 0, score_away = 0,
                    clock_minutes = 0, api_elapsed = 0, director_plan = NULL, last_api_sync_at = NOW()
                WHERE id = ?
            ")->execute([$statusShort, $m['id']]);
        }
    }

    return [
        'ok' => true,
        'synced' => true,
        'updated_count' => count($updatedMatches),
        'finished_count' => count($finishedMatches),
        'goals_detected' => $goalsDetected,
        'timestamp' => $now
    ];
}

// Real-time synchronization & auto-replenishment of live API fixtures
function syncLiveApiFootballScores($db) {
    $res = syncAPILiveMatches($db, false);

    // Auto-replenishment: If active live API matches in play drop below 3, automatically import active fixtures from API-Sports
    try {
        $liveCount = (int)$db->query("SELECT COUNT(*) FROM matches WHERE source = 'api' AND status = 'live'")->fetchColumn();
        if ($liveCount < 3) {
            $cacheFile = sys_get_temp_dir() . '/rovixo_api_replenish.last';
            $now = time();
            $lastRep = file_exists($cacheFile) ? (int)@file_get_contents($cacheFile) : 0;
            if (($now - $lastRep) >= 45) {
                @file_put_contents($cacheFile, (string)$now);
                pullLiveApiFootballFixtures($db, 10);
            }
        }
    } catch (Throwable $eRep) {}

    return $res;
}

/**
 * Pull real-time live games from API-Sports into the system
 */
function pullLiveApiFootballFixtures($db, $limit = 10) {
    ensureAPISchema($db);
    $sportId = (int)$db->query("SELECT id FROM sports WHERE slug = 'football' LIMIT 1")->fetchColumn();
    if (!$sportId) $sportId = 1;

    $apiRes = callApiSports('fixtures', ['live' => 'all']);
    if (!$apiRes['ok'] || empty($apiRes['data']['response'])) {
        return ['ok' => false, 'error' => $apiRes['error'] ?? 'No live fixtures returned by external provider.'];
    }

    $fixtures = $apiRes['data']['response'];
    $imported = 0;
    $updated = 0;
    $details = [];

    // Existing fixtures map
    $existingMatches = $db->query("SELECT id, api_fixture_id, status FROM matches WHERE api_fixture_id IS NOT NULL")->fetchAll(PDO::FETCH_ASSOC);
    $existingMap = [];
    foreach ($existingMatches as $em) {
        $existingMap[(string)$em['api_fixture_id']] = $em;
    }

    foreach ($fixtures as $f) {
        if ($imported + $updated >= $limit) break;

        $apiFixId = (string)($f['fixture']['id'] ?? '');
        if (empty($apiFixId)) continue;

        $hName = trim($f['teams']['home']['name'] ?? '');
        $aName = trim($f['teams']['away']['name'] ?? '');
        $hLogo = $f['teams']['home']['logo'] ?? null;
        $aLogo = $f['teams']['away']['logo'] ?? null;
        if (empty($hName) || empty($aName)) continue;

        $apiH = (int)($f['goals']['home'] ?? 0);
        $apiA = (int)($f['goals']['away'] ?? 0);
        $elapsed = (int)($f['fixture']['status']['elapsed'] ?? 1);
        $statusShort = $f['fixture']['status']['short'] ?? '1H';

        // If already exists, update score, clock, and make sure status is 'live'
        if (isset($existingMap[$apiFixId])) {
            $mId = $existingMap[$apiFixId]['id'];
            $db->prepare("
                UPDATE matches 
                SET status = 'live', match_status = ?, score_home = ?, score_away = ?,
                    clock_minutes = ?, api_elapsed = ?, period = ?, director_plan = NULL, last_api_sync_at = NOW()
                WHERE id = ?
            ")->execute([$statusShort, $apiH, $apiA, $elapsed, $elapsed, $statusShort, $mId]);
            $updated++;
            $details[] = ['id' => $mId, 'action' => 'updated', 'fixture_id' => $apiFixId, 'home' => $hName, 'away' => $aName, 'score' => "$apiH - $apiA", 'clock' => $elapsed];
            continue;
        }

        // League (Note: teams are NOT inserted into the teams table)
        $lName = trim($f['league']['name'] ?? 'Football League');
        $lCountry = trim($f['league']['country'] ?? 'Global');
        $lApiId = (string)($f['league']['id'] ?? '');
        $lLogo = $f['league']['logo'] ?? null;
        $stmtL = $db->prepare("SELECT id FROM leagues WHERE api_league_id = ? OR name = ? LIMIT 1");
        $stmtL->execute([$lApiId, $lName]);
        $leagueId = (int)$stmtL->fetchColumn();
        if (!$leagueId) {
            $db->prepare("INSERT INTO leagues (sport_id, name, country, logo_url, api_league_id) VALUES (?, ?, ?, ?, ?)")
               ->execute([$sportId, $lName, $lCountry, $lLogo, $lApiId]);
            $leagueId = (int)$db->lastInsertId();
        }

        // Kickoff time: fixture timestamp or now minus elapsed minutes
        $fixTs = !empty($f['fixture']['timestamp']) ? (int)$f['fixture']['timestamp'] : (time() - ($elapsed * 60));
        $kickoffAt = date('Y-m-d H:i:s', $fixTs);

        // Insert match as live with API team names/logos directly on matches (director_plan = NULL)
        $mIns = $db->prepare("
            INSERT INTO matches (
                league_id, sport_id, home_team_id, away_team_id,
                api_home_name, api_away_name, api_home_logo, api_away_logo, source,
                api_fixture_id, status, match_status, kickoff_at, duration_minutes, score_home, score_away,
                clock_minutes, api_elapsed, period, is_featured, director_plan, last_api_sync_at
            ) VALUES (
                ?, ?, NULL, NULL,
                ?, ?, ?, ?, 'api',
                ?, 'live', ?, ?, 90, ?, ?,
                ?, ?, ?, 1, NULL, NOW()
            )
        ");
        $mIns->execute([
            $leagueId, $sportId,
            $hName, $aName, $hLogo, $aLogo,
            $apiFixId, $statusShort, $kickoffAt, $apiH, $apiA,
            $elapsed, $elapsed, $statusShort
        ]);
        $matchId = (int)$db->lastInsertId();

        // Markets & odds
        $odds = generateApiMatchOdds();
        $insMkt = $db->prepare("INSERT INTO markets (match_id, market_type, market_label, selection_key, selection_label, pick_text, odds, base_odds, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 1)");
        $insMkt->execute([$matchId, '1x2', 'Match Result', '1', '1', $hName, $odds['1'], $odds['1']]);
        $insMkt->execute([$matchId, '1x2', 'Match Result', 'X', 'X', 'Draw', $odds['X'], $odds['X']]);
        $insMkt->execute([$matchId, '1x2', 'Match Result', '2', '2', $aName, $odds['2'], $odds['2']]);
        $insMkt->execute([$matchId, 'ou', 'Over/Under 2.5 Goals', 'Over 2.5', 'Over', 'Over 2.5 Goals', $odds['over'], $odds['over']]);
        $insMkt->execute([$matchId, 'ou', 'Over/Under 2.5 Goals', 'Under 2.5', 'Under', 'Under 2.5 Goals', $odds['under'], $odds['under']]);
        $insMkt->execute([$matchId, 'btts', 'Both Teams to Score', 'Yes', 'Yes', 'BTTS Yes', $odds['btts_yes'], $odds['btts_yes']]);
        $insMkt->execute([$matchId, 'btts', 'Both Teams to Score', 'No', 'No', 'BTTS No', $odds['btts_no'], $odds['btts_no']]);
        $insMkt->execute([$matchId, 'tot', 'Total Goals', 'Over', 'Over', 'Over Total Goals', 1.85, 1.85]);
        $insMkt->execute([$matchId, 'tot', 'Total Goals', 'Under', 'Under', 'Under Total Goals', 1.95, 1.95]);

        $imported++;
        $details[] = ['id' => $matchId, 'action' => 'imported', 'fixture_id' => $apiFixId, 'home' => $hName, 'away' => $aName, 'score' => "$apiH - $apiA", 'clock' => $elapsed];
    }

    return [
        'ok' => true,
        'imported' => $imported,
        'updated' => $updated,
        'total' => $imported + $updated,
        'details' => $details,
        'msg' => "Successfully synced " . ($imported + $updated) . " live API matches ($imported newly imported, $updated updated)!"
    ];
}

/**
 * Import single fixture from API-Sports by its API fixture ID
 */
function importSingleApiFixtureById($db, $apiFixId) {
    ensureAPISchema($db);
    $apiFixId = (string)$apiFixId;
    if (empty($apiFixId)) return ['ok' => false, 'error' => 'Invalid fixture ID'];

    // Check if already in DB
    $exist = $db->prepare("SELECT id, status FROM matches WHERE api_fixture_id = ? LIMIT 1");
    $exist->execute([$apiFixId]);
    $row = $exist->fetch(PDO::FETCH_ASSOC);
    if ($row) {
        return ['ok' => true, 'already_imported' => true, 'match_id' => $row['id'], 'status' => $row['status'], 'msg' => 'Match is already imported in system.'];
    }

    $apiRes = callApiSports('fixtures', ['id' => $apiFixId]);
    if (!$apiRes['ok'] || empty($apiRes['data']['response'][0])) {
        return ['ok' => false, 'error' => 'Fixture not found on API-Sports provider feed.'];
    }

    $f = $apiRes['data']['response'][0];
    $sportId = (int)$db->query("SELECT id FROM sports WHERE slug = 'football' LIMIT 1")->fetchColumn();
    if (!$sportId) $sportId = 1;

    $hName = trim($f['teams']['home']['name'] ?? 'Home Team');
    $aName = trim($f['teams']['away']['name'] ?? 'Away Team');
    $hLogo = $f['teams']['home']['logo'] ?? null;
    $aLogo = $f['teams']['away']['logo'] ?? null;

    // League (Note: teams are NOT inserted into the teams table)
    $lName = trim($f['league']['name'] ?? 'Football League');
    $lCountry = trim($f['league']['country'] ?? 'Global');
    $lApiId = (string)($f['league']['id'] ?? '');
    $lLogo = $f['league']['logo'] ?? null;
    $stmtL = $db->prepare("SELECT id FROM leagues WHERE api_league_id = ? OR name = ? LIMIT 1");
    $stmtL->execute([$lApiId, $lName]);
    $leagueId = (int)$stmtL->fetchColumn();
    if (!$leagueId) {
        $db->prepare("INSERT INTO leagues (sport_id, name, country, logo_url, api_league_id) VALUES (?, ?, ?, ?, ?)")
           ->execute([$sportId, $lName, $lCountry, $lLogo, $lApiId]);
        $leagueId = (int)$db->lastInsertId();
    }

    $rawStatus = strtoupper($f['fixture']['status']['short'] ?? 'NS');
    $isLive = in_array($rawStatus, ['1H', '2H', 'HT', 'ET', 'BT', 'P', 'LIVE']);
    $isFT = in_array($rawStatus, ['FT', 'AET', 'PEN']);
    $status = $isLive ? 'live' : ($isFT ? 'finished' : 'scheduled');

    $elapsed = (int)($f['fixture']['status']['elapsed'] ?? 0);
    $apiH = (int)($f['goals']['home'] ?? 0);
    $apiA = (int)($f['goals']['away'] ?? 0);
    $fixTs = !empty($f['fixture']['timestamp']) ? (int)$f['fixture']['timestamp'] : time();
    $kickoffAt = date('Y-m-d H:i:s', $fixTs);

    $mIns = $db->prepare("
        INSERT INTO matches (
            league_id, sport_id, home_team_id, away_team_id,
            api_home_name, api_away_name, api_home_logo, api_away_logo, source,
            api_fixture_id, status, match_status, kickoff_at, duration_minutes, score_home, score_away,
            clock_minutes, api_elapsed, period, is_featured, director_plan, last_api_sync_at
        ) VALUES (
            ?, ?, NULL, NULL,
            ?, ?, ?, ?, 'api',
            ?, ?, ?, ?, 90, ?, ?,
            ?, ?, ?, 1, NULL, NOW()
        )
    ");
    $mIns->execute([
        $leagueId, $sportId,
        $hName, $aName, $hLogo, $aLogo,
        $apiFixId, $status, $rawStatus, $kickoffAt, $apiH, $apiA,
        $elapsed, $elapsed, $rawStatus
    ]);
    $matchId = (int)$db->lastInsertId();

    $odds = generateApiMatchOdds();
    $insMkt = $db->prepare("INSERT INTO markets (match_id, market_type, market_label, selection_key, selection_label, pick_text, odds, base_odds, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 1)");
    $insMkt->execute([$matchId, '1x2', 'Match Result', '1', '1', $hName, $odds['1'], $odds['1']]);
    $insMkt->execute([$matchId, '1x2', 'Match Result', 'X', 'X', 'Draw', $odds['X'], $odds['X']]);
    $insMkt->execute([$matchId, '1x2', 'Match Result', '2', '2', $aName, $odds['2'], $odds['2']]);
    $insMkt->execute([$matchId, 'ou', 'Over/Under 2.5 Goals', 'Over 2.5', 'Over', 'Over 2.5 Goals', $odds['over'], $odds['over']]);
    $insMkt->execute([$matchId, 'ou', 'Over/Under 2.5 Goals', 'Under 2.5', 'Under', 'Under 2.5 Goals', $odds['under'], $odds['under']]);
    $insMkt->execute([$matchId, 'btts', 'Both Teams to Score', 'Yes', 'Yes', 'BTTS Yes', $odds['btts_yes'], $odds['btts_yes']]);
    $insMkt->execute([$matchId, 'btts', 'Both Teams to Score', 'No', 'No', 'BTTS No', $odds['btts_no'], $odds['btts_no']]);
    $insMkt->execute([$matchId, 'tot', 'Total Goals', 'Over', 'Over', 'Over Total Goals', 1.85, 1.85]);
    $insMkt->execute([$matchId, 'tot', 'Total Goals', 'Under', 'Under', 'Under Total Goals', 1.95, 1.95]);

    return [
        'ok' => true,
        'match_id' => $matchId,
        'home' => $hName,
        'away' => $aName,
        'status' => $status,
        'msg' => "Successfully imported $hName vs $aName (ID: $matchId) into database!"
    ];
}

/**
 * Fetch and discover external API fixtures for interactive selective import
 * Returns list of fixtures with deduplication check (already_imported = true/false)
 */
function fetchApiFootballDiscovery(PDO $db, string $dateOrPreset = 'today', ?int $leagueId = null) {
    ensureAPISchema($db);

    // Map presets to dates
    $date = date('Y-m-d');
    if ($dateOrPreset === 'tomorrow') {
        $date = date('Y-m-d', strtotime('+1 day'));
    } elseif ($dateOrPreset === 'next_2_days') {
        $date = date('Y-m-d', strtotime('+1 day'));
    } elseif (preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateOrPreset)) {
        $date = $dateOrPreset;
    }

    $params = ['date' => $date];
    if (!empty($leagueId)) {
        $params['league'] = (int)$leagueId;
        $params['season'] = date('Y', strtotime($date));
    }

    $apiRes = callApiSports('fixtures', $params);
    if (!$apiRes['ok']) {
        return [
            'ok' => false,
            'error' => $apiRes['error'] ?? 'Failed to reach API-Sports provider feed.',
            'date' => $date,
            'fixtures' => []
        ];
    }

    $rawList = $apiRes['data']['response'] ?? [];

    // Map existing fixture IDs
    $existingRows = $db->query("SELECT id, api_fixture_id, status FROM matches WHERE api_fixture_id IS NOT NULL")->fetchAll(PDO::FETCH_ASSOC);
    $existingMap = [];
    foreach ($existingRows as $er) {
        $existingMap[(string)$er['api_fixture_id']] = (int)$er['id'];
    }

    $fixtures = [];
    foreach ($rawList as $f) {
        $fixId = (string)($f['fixture']['id'] ?? '');
        if (empty($fixId)) continue;

        $hName = trim($f['teams']['home']['name'] ?? 'Home');
        $aName = trim($f['teams']['away']['name'] ?? 'Away');
        $lName = trim($f['league']['name'] ?? 'League');
        $lCountry = trim($f['league']['country'] ?? 'Global');
        $rawStatus = strtoupper($f['fixture']['status']['short'] ?? 'NS');
        $fixTs = !empty($f['fixture']['timestamp']) ? (int)$f['fixture']['timestamp'] : time();
        $isImported = isset($existingMap[$fixId]);

        $fixtures[] = [
            'fixture_id' => $fixId,
            'league_id' => (int)($f['league']['id'] ?? 0),
            'league' => $lName,
            'country' => $lCountry,
            'league_logo' => $f['league']['logo'] ?? null,
            'home' => $hName,
            'home_logo' => $f['teams']['home']['logo'] ?? null,
            'away' => $aName,
            'away_logo' => $f['teams']['away']['logo'] ?? null,
            'kickoff_at' => date('Y-m-d H:i:s', $fixTs),
            'kickoff_formatted' => date('D, d M H:i', $fixTs),
            'status' => $rawStatus,
            'elapsed' => (int)($f['fixture']['status']['elapsed'] ?? 0),
            'score_home' => $f['goals']['home'] ?? null,
            'score_away' => $f['goals']['away'] ?? null,
            'already_imported' => $isImported,
            'match_id' => $isImported ? $existingMap[$fixId] : null
        ];
    }

    return [
        'ok' => true,
        'date' => $date,
        'total' => count($fixtures),
        'fixtures' => $fixtures
    ];
}

/**
 * Import selected fixtures from external API-Sports by their IDs
 */
function importMultipleSelectedApiFixtures(PDO $db, array $fixtureIds, ?array $fixturesCache = null) {
    ensureAPISchema($db);
    $sportId = (int)$db->query("SELECT id FROM sports WHERE slug = 'football' LIMIT 1")->fetchColumn();
    if (!$sportId) $sportId = 1;

    $cacheMap = [];
    if (!empty($fixturesCache) && is_array($fixturesCache)) {
        foreach ($fixturesCache as $cf) {
            $cId = (string)($cf['fixture_id'] ?? ($cf['fixture']['id'] ?? ''));
            if (!empty($cId)) $cacheMap[$cId] = $cf;
        }
    }

    $existing = $db->query("SELECT api_fixture_id FROM matches WHERE api_fixture_id IS NOT NULL")->fetchAll(PDO::FETCH_COLUMN);
    $existingMap = array_flip($existing);

    $imported = 0;
    $details = [];

    foreach ($fixtureIds as $apiFixId) {
        $apiFixId = (string)$apiFixId;
        if (empty($apiFixId) || isset($existingMap[$apiFixId])) {
            continue;
        }

        // Retrieve fixture from cache or fetch via API
        $f = $cacheMap[$apiFixId] ?? null;
        if (!$f) {
            $apiRes = callApiSports('fixtures', ['id' => $apiFixId]);
            if ($apiRes['ok'] && !empty($apiRes['data']['response'][0])) {
                $f = $apiRes['data']['response'][0];
            }
        }

        if (!$f) continue;

        // Resolve names and logos safely from cache format or raw API fixture payload
        $hName = 'Home Team';
        if (!empty($f['home']) && is_string($f['home'])) {
            $hName = trim($f['home']);
        } elseif (!empty($f['teams']['home']['name'])) {
            $hName = trim($f['teams']['home']['name']);
        }

        $aName = 'Away Team';
        if (!empty($f['away']) && is_string($f['away'])) {
            $aName = trim($f['away']);
        } elseif (!empty($f['teams']['away']['name'])) {
            $aName = trim($f['teams']['away']['name']);
        }

        $hLogo = $f['home_logo'] ?? ($f['teams']['home']['logo'] ?? null);
        $aLogo = $f['away_logo'] ?? ($f['teams']['away']['logo'] ?? null);

        // Resolve or insert League (Note: teams are NOT inserted into the teams table)
        $lName = 'Football League';
        if (!empty($f['league']) && is_string($f['league'])) {
            $lName = trim($f['league']);
        } elseif (!empty($f['league']['name'])) {
            $lName = trim($f['league']['name']);
        }

        $lCountry = 'Global';
        if (!empty($f['country']) && is_string($f['country'])) {
            $lCountry = trim($f['country']);
        } elseif (!empty($f['league']['country'])) {
            $lCountry = trim($f['league']['country']);
        }

        $lLogo = $f['league_logo'] ?? ($f['league']['logo'] ?? null);
        $lApiId = (string)(is_array($f['league'] ?? null) ? ($f['league']['id'] ?? '') : ($f['league_id'] ?? ''));

        $stmtL = $db->prepare("SELECT id FROM leagues WHERE api_league_id = ? OR name = ? LIMIT 1");
        $stmtL->execute([$lApiId, $lName]);
        $localLeagueId = (int)$stmtL->fetchColumn();
        if (!$localLeagueId) {
            $db->prepare("INSERT INTO leagues (sport_id, name, country, logo_url, api_league_id) VALUES (?, ?, ?, ?, ?)")
               ->execute([$sportId, $lName, $lCountry, $lLogo, $lApiId]);
            $localLeagueId = (int)$db->lastInsertId();
        }

        $rawStatus = strtoupper(is_string($f['status'] ?? null) ? $f['status'] : ($f['fixture']['status']['short'] ?? 'NS'));
        $isLive = in_array($rawStatus, ['1H', '2H', 'HT', 'ET', 'BT', 'P', 'LIVE']);
        $isFT = in_array($rawStatus, ['FT', 'AET', 'PEN']);
        $status = $isLive ? 'live' : ($isFT ? 'finished' : 'scheduled');
        $matchStatus = $isLive ? ($rawStatus === 'HT' ? 'HT' : '1H') : ($isFT ? 'FT' : 'NS');

        $elapsed = (int)($f['elapsed'] ?? ($f['fixture']['status']['elapsed'] ?? 0));
        $apiH = (int)($f['score_home'] ?? ($f['goals']['home'] ?? 0));
        $apiA = (int)($f['score_away'] ?? ($f['goals']['away'] ?? 0));
        $kickoffAt = $f['kickoff_at'] ?? (!empty($f['fixture']['timestamp']) ? date('Y-m-d H:i:s', $f['fixture']['timestamp']) : date('Y-m-d 15:00:00'));

        // Insert Match with API team names/logos directly on matches (home_team_id = NULL, away_team_id = NULL, director_plan = NULL)
        $mIns = $db->prepare("
            INSERT INTO matches (
                league_id, sport_id, home_team_id, away_team_id,
                api_home_name, api_away_name, api_home_logo, api_away_logo, source,
                api_fixture_id, status, match_status, kickoff_at, duration_minutes, score_home, score_away,
                clock_minutes, api_elapsed, is_odds_locked, is_cashout_locked, period, is_featured, director_plan, last_api_sync_at
            ) VALUES (
                ?, ?, NULL, NULL,
                ?, ?, ?, ?, 'api',
                ?, ?, ?, ?, 90, ?, ?,
                ?, ?, 0, 0, ?, 1, NULL, NOW()
            )
        ");
        $mIns->execute([
            $localLeagueId, $sportId,
            $hName, $aName, $hLogo, $aLogo,
            $apiFixId, $status, $matchStatus, $kickoffAt, $apiH, $apiA,
            $elapsed, $elapsed, $rawStatus
        ]);
        $matchId = (int)$db->lastInsertId();

        // 5. Insert Markets
        $odds = generateApiMatchOdds();
        $insMkt = $db->prepare("INSERT INTO markets (match_id, market_type, market_label, selection_key, selection_label, pick_text, odds, base_odds, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 1)");
        $insMkt->execute([$matchId, '1x2', 'Match Result', '1', '1', $hName, $odds['1'], $odds['1']]);
        $insMkt->execute([$matchId, '1x2', 'Match Result', 'X', 'X', 'Draw', $odds['X'], $odds['X']]);
        $insMkt->execute([$matchId, '1x2', 'Match Result', '2', '2', $aName, $odds['2'], $odds['2']]);
        $insMkt->execute([$matchId, 'ou', 'Over/Under 2.5 Goals', 'Over 2.5', 'Over', 'Over 2.5 Goals', $odds['over'], $odds['over']]);
        $insMkt->execute([$matchId, 'ou', 'Over/Under 2.5 Goals', 'Under 2.5', 'Under', 'Under 2.5 Goals', $odds['under'], $odds['under']]);
        $insMkt->execute([$matchId, 'btts', 'Both Teams to Score', 'Yes', 'Yes', 'BTTS Yes', $odds['btts_yes'], $odds['btts_yes']]);
        $insMkt->execute([$matchId, 'btts', 'Both Teams to Score', 'No', 'No', 'BTTS No', $odds['btts_no'], $odds['btts_no']]);
        $insMkt->execute([$matchId, 'tot', 'Total Goals', 'Over', 'Over', 'Over Total Goals', 1.85, 1.85]);
        $insMkt->execute([$matchId, 'tot', 'Total Goals', 'Under', 'Under', 'Under Total Goals', 1.95, 1.95]);

        $imported++;
        $existingMap[$apiFixId] = true;
        $details[] = ['id' => $matchId, 'fixture_id' => $apiFixId, 'home' => $hName, 'away' => $aName];
    }

    return [
        'ok' => true,
        'imported_count' => $imported,
        'details' => $details,
        'msg' => "Successfully imported $imported selected matches into database!"
    ];
}


