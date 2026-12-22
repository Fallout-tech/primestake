<?php
// database/seed_and_schedule_all_sports.php
// Seeds 200+ teams across 9 sports and generates a deduplicated 2-day rolling match schedule.

header('Content-Type: application/json');

require_once __DIR__ . '/../config/database.php';

try {
    $db = getDB();

    // Sport mapping: slug => id
    $sportsMap = $db->query("SELECT slug, id FROM sports")->fetchAll(PDO::FETCH_KEY_PAIR);

    // Ensure all 10 sports exist
    $standardSports = [
        'football' => 'Football',
        'basketball' => 'Basketball',
        'tennis' => 'Tennis',
        'ice-hockey' => 'Ice Hockey',
        'volleyball' => 'Volleyball',
        'baseball' => 'Baseball',
        'rugby' => 'Rugby',
        'cricket' => 'Cricket',
        'esports' => 'eSports',
        'formula-1' => 'Formula 1'
    ];

    foreach ($standardSports as $slug => $name) {
        if (!isset($sportsMap[$slug])) {
            $stmt = $db->prepare("INSERT INTO sports (slug, name, is_active) VALUES (?, ?, 1)");
            $stmt->execute([$slug, $name]);
            $sportsMap[$slug] = (int)$db->lastInsertId();
        }
    }

    // Official Real-Time Match Durations per sport (in minutes)
    $realDurations = [
        'basketball' => 48,   // NBA: 4 x 12 min quarters
        'ice-hockey' => 60,   // 3 x 20 min regulation periods
        'rugby'      => 80,   // Rugby Union: 2 x 40 min halves
        'football'   => 90,   // 2 x 45 min halves + stoppage
        'formula-1'  => 90,   // Standard Grand Prix race duration
        'volleyball' => 105,  // Best of 5 sets match (~1h 45m)
        'tennis'     => 120,  // Best of 3 sets match (~2h)
        'esports'    => 120,  // Best of 3 series (~2h)
        'baseball'   => 160,  // 9 innings standard game (~2h 40m)
        'cricket'    => 180   // T20 match (~3h)
    ];

    // Master dataset: Sport -> League -> Teams list
    $catalog = [
        'football' => [
            'Premier League' => [
                'Arsenal', 'Chelsea', 'Manchester City', 'Liverpool',
                'Manchester United', 'Tottenham', 'Newcastle', 'Aston Villa'
            ],
            'La Liga' => [
                'Real Madrid', 'Barcelona', 'Atletico Madrid', 'Sevilla',
                'Real Sociedad', 'Villarreal', 'Athletic Bilbao', 'Real Betis'
            ],
            'Serie A' => [
                'AC Milan', 'Inter Milan', 'Juventus', 'Napoli',
                'AS Roma', 'Atalanta', 'Lazio', 'Fiorentina'
            ],
            'UEFA Champions League' => [
                'Bayern Munich', 'Paris Saint-Germain', 'Dortmund', 'Bayer Leverkusen',
                'Real Madrid', 'Manchester City', 'Arsenal', 'Barcelona'
            ],
            'Ghana Premier League' => [
                'Kumasi Warriors', 'Accra Lions FC', 'Tamale City Stars', 'Cape Coast Sharks',
                'Hearts of Oak', 'Asante Kotoko', 'Medeama SC', 'Aduana Stars'
            ]
        ],
        'ice-hockey' => [
            'NHL Atlantic' => [
                'Boston Bruins', 'Toronto Maple Leafs', 'Montreal Canadiens',
                'Florida Panthers', 'Tampa Bay Lightning', 'Detroit Red Wings'
            ],
            'NHL Metropolitan' => [
                'New York Rangers', 'Pittsburgh Penguins', 'Washington Capitals',
                'Carolina Hurricanes', 'New Jersey Devils', 'Philadelphia Flyers'
            ],
            'NHL Central' => [
                'Chicago Blackhawks', 'Colorado Avalanche', 'Dallas Stars',
                'St. Louis Blues', 'Minnesota Wild', 'Winnipeg Jets'
            ],
            'NHL Pacific' => [
                'Edmonton Oilers', 'Vancouver Canucks', 'Calgary Flames',
                'Vegas Golden Knights', 'Los Angeles Kings', 'Seattle Kraken'
            ],
            'KHL' => [
                'CSKA Moscow', 'SKA Saint Petersburg', 'Ak Bars Kazan',
                'Metallurg Magnitogorsk', 'Dynamo Moscow', 'Salavat Yulaev Ufa'
            ]
        ],
        'formula-1' => [
            'Formula 1 (Constructors Championship)' => [
                'Mercedes', 'Ferrari', 'McLaren', 'Red Bull Racing', 'Aston Martin',
                'Alpine', 'Williams', 'Racing Bulls', 'Audi', 'Haas', 'Cadillac'
            ],
            'Formula 1 (Classic GP)' => [
                'Lotus', 'Brabham', 'Tyrrell', 'Benetton', 'Renault', 'Brawn GP',
                'Jordan', 'Minardi', 'Toro Rosso', 'Sauber', 'BAR', 'Jaguar',
                'Stewart', 'Arrows', 'Ligier', 'March', 'Matra', 'Lola', 'Force India'
            ]
        ],
        'esports' => [
            'League of Legends' => [
                'T1', 'Gen.G', 'G2 Esports', 'Fnatic', 'Cloud9', 'Team Liquid'
            ],
            'Counter-Strike' => [
                'Natus Vincere', 'FaZe Clan', 'Team Vitality', 'Team Spirit', 'MOUZ', 'Astralis'
            ],
            'Dota 2' => [
                'Team Falcons', 'OG', 'Team Secret', 'Tundra Esports', 'Gaimin Gladiators', 'BetBoom Team'
            ],
            'Valorant' => [
                'Sentinels', 'Paper Rex', 'DRX', 'LOUD', 'NRG', 'FunPlus Phoenix'
            ],
            'Multi-title Esports' => [
                '100 Thieves', 'TSM', 'OpTic Gaming', 'Complexity', 'Ninjas in Pyjamas', 'Evil Geniuses'
            ]
        ],
        'cricket' => [
            'ICC Test Championship' => [
                'India', 'Australia', 'England', 'South Africa', 'New Zealand',
                'Pakistan', 'Sri Lanka', 'Bangladesh', 'West Indies', 'Afghanistan',
                'Zimbabwe', 'Ireland'
            ],
            'Indian Premier League (IPL)' => [
                'Mumbai Indians', 'Chennai Super Kings', 'Kolkata Knight Riders',
                'Royal Challengers Bengaluru', 'Rajasthan Royals', 'Sunrisers Hyderabad',
                'Delhi Capitals', 'Punjab Kings', 'Gujarat Titans', 'Lucknow Super Giants'
            ],
            'Big Bash League (BBL)' => [
                'Sydney Sixers', 'Melbourne Stars', 'Perth Scorchers', 'Brisbane Heat',
                'Adelaide Strikers', 'Hobart Hurricanes', 'Sydney Thunder', 'Melbourne Renegades'
            ]
        ],
        'rugby' => [
            'Six Nations' => [
                'England', 'France', 'Ireland', 'Scotland', 'Wales', 'Italy'
            ],
            'Rugby Championship' => [
                'New Zealand', 'South Africa', 'Australia', 'Argentina'
            ],
            'English Premiership' => [
                'Leicester Tigers', 'Saracens', 'Harlequins', 'Bath', 'Northampton Saints', 'Exeter Chiefs'
            ],
            'United Rugby Championship' => [
                'Leinster', 'Munster', 'Ulster', 'Glasgow Warriors', 'Stormers', 'Bulls'
            ],
            'Top 14 (France)' => [
                'Toulouse', 'Racing 92', 'Toulon', 'La Rochelle'
            ],
            'Super Rugby' => [
                'Crusaders', 'Blues', 'Brubmies', 'Waratahs'
            ]
        ],
        'baseball' => [
            'MLB AL East' => [
                'Yankees', 'Red Sox', 'Blue Jays', 'Orioles', 'Rays'
            ],
            'MLB AL Central' => [
                'White Sox', 'Guardians', 'Tigers', 'Royals', 'Twins'
            ],
            'MLB AL West' => [
                'Astros', 'Angels', 'Athletics', 'Mariners', 'Rangers'
            ],
            'MLB NL East' => [
                'Braves', 'Marlins', 'Mets', 'Phillies', 'Nationals'
            ],
            'MLB NL Central' => [
                'Cubs', 'Reds', 'Brewers', 'Pirates', 'Cardinals'
            ],
            'MLB NL West' => [
                'Diamondbacks', 'Rockies', 'Dodgers', 'Padres', 'Giants'
            ]
        ],
        'tennis' => [
            'Davis Cup (Europe)' => [
                'Spain', 'Italy', 'France', 'Germany', 'Great Britain', 'Serbia',
                'Czechia', 'Switzerland', 'Croatia', 'Netherlands', 'Belgium', 'Sweden',
                'Poland', 'Greece'
            ],
            'Davis Cup (Americas)' => [
                'USA', 'Canada', 'Argentina', 'Brazil', 'Chile', 'Colombia'
            ],
            'Davis Cup (Asia-Oceania)' => [
                'Australia', 'Japan', 'China', 'Kazakhstan', 'India', 'South Korea'
            ],
            'Davis Cup (Africa & Middle East)' => [
                'South Africa', 'Morocco', 'Tunisia', 'Israel'
            ]
        ],
        'volleyball' => [
            'FIVB Nations League' => [
                'Poland', 'Italy', 'Brazil', 'USA', 'France', 'Japan',
                'Serbia', 'Slovenia', 'Argentina', 'Turkey', 'Netherlands', 'Iran'
            ],
            'SuperLega Italy' => [
                'Sir Susa Vim Perugia', 'Cucine Lube Civitanova', 'Itas Trentino',
                'Valsa Group Modena', 'Gas Sales Bluenergy Piacenza', 'Allianz Milano'
            ],
            'PlusLiga Poland' => [
                'Jastrzębski Węgiel', 'ZAKSA Kędzierzyn-Koźle', 'Projekt Warsaw',
                'Asseco Resovia', 'PGE Skra Bełchatów'
            ],
            'Turkish Women Sultanlar Ligi' => [
                'VakıfBank', 'Fenerbahçe', 'Eczacıbaşı', 'Galatasaray'
            ],
            'Superliga Brasileira' => [
                'Sada Cruzeiro', 'Minas Tênis Clube', 'Praia Clube'
            ]
        ],
        'basketball' => [
            'NBA Atlantic' => [
                'Celtics', 'Nets', 'Knicks', '76ers', 'Raptors'
            ],
            'NBA Central' => [
                'Bulls', 'Cavaliers', 'Pistons', 'Pacers', 'Bucks'
            ],
            'NBA Southeast' => [
                'Hawks', 'Hornets', 'Heat', 'Magic', 'Wizards'
            ],
            'NBA Northwest' => [
                'Nuggets', 'Timberwolves', 'Thunder', 'Trail Blazers', 'Jazz'
            ],
            'NBA Pacific' => [
                'Warriors', 'Clippers', 'Lakers', 'Suns', 'Kings'
            ],
            'NBA Southwest' => [
                'Mavericks', 'Rockets', 'Grizzlies', 'Pelicans', 'Spurs'
            ]
        ]
    ];

    // Helper: generate 2-4 letter clean abbreviation
    function genAbbr($name) {
        $words = preg_split('/\s+/', trim($name));
        if (count($words) >= 3) {
            return strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1) . substr($words[2], 0, 1));
        } elseif (count($words) === 2) {
            return strtoupper(substr($words[0], 0, 2) . substr($words[1], 0, 1));
        } else {
            return strtoupper(substr(preg_replace('/[^a-zA-Z0-9]/', '', $name), 0, 3));
        }
    }

    // Step 1: Ensure Leagues and Teams exist in DB
    $leaguesMap = []; // "sport_slug:league_name" => league_id
    $teamsMap = [];   // "sport_slug:team_name" => team_id
    $seededTeamsCount = 0;
    $seededLeaguesCount = 0;

    $db->beginTransaction();

    foreach ($catalog as $sportSlug => $leagues) {
        $sportId = $sportsMap[$sportSlug];

        foreach ($leagues as $leagueName => $teams) {
            // Find or create League
            $lKey = "$sportSlug:$leagueName";
            $stmt = $db->prepare("SELECT id FROM leagues WHERE sport_id = ? AND name = ? LIMIT 1");
            $stmt->execute([$sportId, $leagueName]);
            $lid = $stmt->fetchColumn();

            if (!$lid) {
                $ins = $db->prepare("INSERT INTO leagues (sport_id, name, country, is_active) VALUES (?, ?, 'Global', 1)");
                $ins->execute([$sportId, $leagueName]);
                $lid = (int)$db->lastInsertId();
                $seededLeaguesCount++;
            }
            $leaguesMap[$lKey] = (int)$lid;

            // Seed Teams
            foreach ($teams as $teamName) {
                $tKey = "$sportSlug:$teamName";
                $tStmt = $db->prepare("SELECT id FROM teams WHERE sport_id = ? AND name = ? LIMIT 1");
                $tStmt->execute([$sportId, $teamName]);
                $tid = $tStmt->fetchColumn();

                if (!$tid) {
                    $abbr = genAbbr($teamName);
                    // For non-football, standard text colors; only football uses team emblems
                    $c1 = ($sportSlug === 'football') ? '#0ab646' : '#22c55e';
                    $c2 = '#ffffff';

                    $insT = $db->prepare("
                        INSERT INTO teams (sport_id, name, abbreviation, primary_color, text_color, source, is_active)
                        VALUES (?, ?, ?, ?, ?, 'manual', 1)
                    ");
                    $insT->execute([$sportId, $teamName, $abbr, $c1, $c2]);
                    $tid = (int)$db->lastInsertId();
                    $seededTeamsCount++;
                }
                $teamsMap[$tKey] = (int)$tid;
            }
        }
    }

    $db->commit();

    // Step 2: Clean up old orphaned matches (preserving any with active user bets or booking codes)
    $protectedMatchIds = $db->query("
        SELECT DISTINCT match_id FROM bet_slip_legs
        UNION
        SELECT DISTINCT match_id FROM booking_code_legs
    ")->fetchAll(PDO::FETCH_COLUMN);

    if (empty($protectedMatchIds)) {
        $db->exec("DELETE FROM markets");
        $db->exec("DELETE FROM matches");
    } else {
        $inClause = implode(',', array_map('intval', $protectedMatchIds));
        $db->exec("DELETE FROM markets WHERE match_id NOT IN ($inClause)");
        $db->exec("DELETE FROM matches WHERE id NOT IN ($inClause)");
    }

    // Step 3: Rolling Match Scheduling Logic
    // Target dates: Today (D+0), Tomorrow (D+1) and Day After Tomorrow (D+2)
    $today = new DateTime('now', new DateTimeZone('UTC'));
    $day0 = (clone $today)->format('Y-m-d');
    $day1 = (clone $today)->modify('+1 day')->format('Y-m-d');
    $day2 = (clone $today)->modify('+2 days')->format('Y-m-d');

    $targetDates = [
        $day0,
        $day1,
        $day2
    ];

    // Standard time slots across the day (UTC)
    $timeSlots = ['13:00:00', '15:30:00', '17:45:00', '19:30:00', '21:15:00'];

    $scheduledMatchesCount = 0;
    $liveMatchesCount = 0;
    $db->beginTransaction();

    foreach ($targetDates as $targetDate) {
        $isToday = ($targetDate === $day0);

        // Anti-Duplication Rule 1: Track busy teams per target date
        $busyStmt = $db->prepare("
            SELECT home_team_id FROM matches WHERE DATE(kickoff_at) = ?
            UNION
            SELECT away_team_id FROM matches WHERE DATE(kickoff_at) = ?
        ");
        $busyStmt->execute([$targetDate, $targetDate]);
        $busyTeamIds = array_flip($busyStmt->fetchAll(PDO::FETCH_COLUMN));

        // Anti-Duplication Rule 2: Track existing pairs on targetDate
        $pairStmt = $db->prepare("
            SELECT LEAST(home_team_id, away_team_id) AS t1, GREATEST(home_team_id, away_team_id) AS t2
            FROM matches WHERE DATE(kickoff_at) = ?
        ");
        $pairStmt->execute([$targetDate]);
        $existingPairs = [];
        foreach ($pairStmt->fetchAll(PDO::FETCH_ASSOC) as $p) {
            $existingPairs[$p['t1'] . '_' . $p['t2']] = true;
        }

        // Iterate through all leagues in the catalog
        foreach ($catalog as $sportSlug => $leagues) {
            $sportId = $sportsMap[$sportSlug];
            $realDuration = $realDurations[$sportSlug] ?? 90;

            foreach ($leagues as $leagueName => $teams) {
                $lKey = "$sportSlug:$leagueName";
                $leagueId = $leaguesMap[$lKey];

                // Gather team IDs for this league that are NOT already busy today
                $availableTeamIds = [];
                foreach ($teams as $tName) {
                    $tid = $teamsMap["$sportSlug:$tName"];
                    if (!isset($busyTeamIds[$tid])) {
                        $availableTeamIds[] = $tid;
                    }
                }

                // Randomize teams for unique daily pairings
                shuffle($availableTeamIds);

                // Schedule up to 2 matches per league per day
                $maxMatchesForLeague = min(2, (int)(count($availableTeamIds) / 2));
                $pairIndex = 0;

                while (count($availableTeamIds) >= 2 && $pairIndex < $maxMatchesForLeague) {
                    $homeId = array_pop($availableTeamIds);
                    $awayId = array_pop($availableTeamIds);

                    // Anti-Duplication Check
                    $pKey = min($homeId, $awayId) . '_' . max($homeId, $awayId);
                    if (isset($existingPairs[$pKey])) {
                        continue;
                    }

                    // Mark teams as busy today
                    $busyTeamIds[$homeId] = true;
                    $busyTeamIds[$awayId] = true;
                    $existingPairs[$pKey] = true;

                    // Pre-generate sport-specific realistic outcome scores and director plan
                    $matchPlan = generateSportOutcomePlan($sportSlug, $realDuration);

                    // Determine Status and Kickoff Time
                    $status = 'scheduled';
                    $clockMins = 0;
                    $scoreHome = 0;
                    $scoreAway = 0;

                    if ($isToday) {
                        // Create active LIVE in-play games for today's top fixtures
                        $canBeLive = ($pairIndex === 0) && in_array($sportSlug, ['football', 'basketball', 'tennis', 'ice-hockey', 'volleyball']);
                        if ($canBeLive && ($liveMatchesCount < 12)) {
                            $status = 'live';
                            $clockMins = rand(18, min(68, $realDuration - 10));
                            $kickoffAt = date('Y-m-d H:i:s', time() - ($clockMins * 60));
                            if ($sportSlug === 'basketball') {
                                $scoreHome = rand(45, 96);
                                $scoreAway = rand(45, 96);
                            } elseif ($sportSlug === 'tennis') {
                                $scoreHome = rand(0, 1);
                                $scoreAway = rand(0, 1);
                            } elseif ($sportSlug === 'ice-hockey') {
                                $scoreHome = rand(1, 3);
                                $scoreAway = rand(0, 2);
                            } elseif ($sportSlug === 'volleyball') {
                                $scoreHome = rand(1, 2);
                                $scoreAway = rand(0, 2);
                            } else {
                                $scoreHome = rand(0, 2);
                                $scoreAway = rand(0, 2);
                            }
                            $liveMatchesCount++;
                        } else {
                            // Upcoming match today starting in future minutes
                            $futureMins = 30 + ($pairIndex * 75) + rand(5, 30);
                            $kickoffAt = date('Y-m-d H:i:s', time() + ($futureMins * 60));
                        }
                    } else {
                        // Future days: standard daytime/evening slots
                        $slot = $timeSlots[($pairIndex + ($sportId * 2)) % count($timeSlots)];
                        $kickoffAt = "$targetDate $slot";
                    }

                    // Generate competitive bookmaker odds (1X2 / Moneyline)
                    $odds = generateSportOdds($sportSlug, $matchPlan['outcome']);

                    // Insert match record
                    $mIns = $db->prepare("
                        INSERT INTO matches (
                            league_id, sport_id, home_team_id, away_team_id, source,
                            status, kickoff_at, duration_minutes, score_home, score_away,
                            clock_minutes, period, result, is_featured, director_plan
                        ) VALUES (
                            ?, ?, ?, ?, 'manual',
                            ?, ?, ?, ?, ?,
                            ?, NULL, NULL, 1, ?
                        )
                    ");
                    $mIns->execute([
                        $leagueId, $sportId, $homeId, $awayId,
                        $status, $kickoffAt, $realDuration, $scoreHome, $scoreAway,
                        $clockMins, json_encode($matchPlan['director_plan'])
                    ]);
                    $matchId = (int)$db->lastInsertId();
                    $scheduledMatchesCount++;

                    // Insert pre-match betting markets
                    insertMatchMarkets($db, $matchId, $sportSlug, $homeId, $awayId, $odds);

                    $pairIndex++;
                }
            }
        }
    }

    $db->commit();

    echo json_encode([
        'ok' => true,
        'msg' => 'Multi-sport catalog seeded and 2-day rolling schedule successfully generated.',
        'seeded_teams' => $seededTeamsCount,
        'seeded_leagues' => $seededLeaguesCount,
        'scheduled_matches' => $scheduledMatchesCount,
        'live_matches' => $liveMatchesCount,
        'target_dates' => $targetDates,
        'durations' => $realDurations
    ]);

} catch (Exception $e) {
    if (isset($db) && $db->inTransaction()) {
        $db->rollBack();
    }
    echo json_encode([
        'ok' => false,
        'error' => $e->getMessage()
    ]);
}

// ---------------------------------------------------------------------------
// Helpers: Realistic Sport Score & Director Plan Generator
// ---------------------------------------------------------------------------
function generateSportOutcomePlan($sport, $duration) {
    $outcomes = ['home', 'away'];
    // Allow draws only for sports where draws are common
    if (in_array($sport, ['football', 'rugby', 'ice-hockey'])) {
        $outcomes[] = 'draw';
    }
    $outcome = $outcomes[array_rand($outcomes)];

    $targetH = 0;
    $targetA = 0;

    switch ($sport) {
        case 'basketball': // NBA scores: 98 - 122 pts
            $base = rand(98, 118);
            $margin = rand(2, 12);
            if ($outcome === 'home') { $targetH = $base + $margin; $targetA = $base; }
            else { $targetH = $base; $targetA = $base + $margin; }
            break;

        case 'ice-hockey': // NHL scores: 2 - 5 goals
            if ($outcome === 'draw') { $targetH = rand(2, 3); $targetA = $targetH; }
            elseif ($outcome === 'home') { $targetH = rand(3, 5); $targetA = rand(1, $targetH - 1); }
            else { $targetA = rand(3, 5); $targetH = rand(1, $targetA - 1); }
            break;

        case 'baseball': // MLB runs: 3 - 8
            $r1 = rand(3, 7); $r2 = rand(1, 4);
            if ($outcome === 'home') { $targetH = $r1; $targetA = min($r1 - 1, $r2); }
            else { $targetA = $r1; $targetH = min($r1 - 1, $r2); }
            break;

        case 'rugby': // Points: 18 - 34
            if ($outcome === 'draw') { $targetH = 21; $targetA = 21; }
            elseif ($outcome === 'home') { $targetH = rand(22, 34); $targetA = rand(14, $targetH - 3); }
            else { $targetA = rand(22, 34); $targetH = rand(14, $targetA - 3); }
            break;

        case 'tennis': // Sets: 2-0 or 2-1
            $sets = rand(0, 1) ? 2 : 1;
            if ($outcome === 'home') { $targetH = 2; $targetA = ($sets === 2) ? 0 : 1; }
            else { $targetA = 2; $targetH = ($sets === 2) ? 0 : 1; }
            break;

        case 'volleyball': // Sets: 3-0, 3-1, 3-2
            $lostSets = rand(0, 2);
            if ($outcome === 'home') { $targetH = 3; $targetA = $lostSets; }
            else { $targetA = 3; $targetH = $lostSets; }
            break;

        case 'esports': // Maps: 2-0 or 2-1 (Bo3)
            $lost = rand(0, 1);
            if ($outcome === 'home') { $targetH = 2; $targetA = $lost; }
            else { $targetA = 2; $targetH = $lost; }
            break;

        case 'formula-1': // Duel winner: 1 - 0
            if ($outcome === 'home') { $targetH = 1; $targetA = 0; }
            else { $targetA = 1; $targetH = 0; }
            break;

        case 'cricket': // T20 Runs: 155 - 205
            $c1 = rand(155, 195);
            $c2 = $c1 + rand(4, 15);
            if ($outcome === 'home') { $targetH = $c2; $targetA = $c1; }
            else { $targetA = $c2; $targetH = $c1; }
            break;

        case 'football':
        default: // 1 - 4 goals
            if ($outcome === 'draw') { $targetH = rand(0, 2); $targetA = $targetH; }
            elseif ($outcome === 'home') { $targetH = rand(1, 4); $targetA = rand(0, $targetH - 1); }
            else { $targetA = rand(1, 4); $targetH = rand(0, $targetA - 1); }
            break;
    }

    // Distribute staged scoring minutes across the real match duration
    $goals = [];
    $totalEvents = min(6, $targetH + $targetA);
    if ($totalEvents > 0) {
        $step = max(5, floor($duration / ($totalEvents + 1)));
        $hLeft = $targetH;
        $aLeft = $targetA;
        for ($i = 1; $i <= $totalEvents; $i++) {
            $min = min($duration - 2, max(2, (int)($i * $step + rand(-2, 3))));
            $side = 'home';
            if ($hLeft > 0 && $aLeft > 0) {
                $side = (rand(0, 1) === 0) ? 'home' : 'away';
            } elseif ($aLeft > 0) {
                $side = 'away';
            }
            if ($side === 'home') $hLeft--; else $aLeft--;
            $goals[] = [
                'minute' => $min,
                'team' => $side,
                'triggered' => false
            ];
        }
        usort($goals, function($a, $b) { return $a['minute'] - $b['minute']; });
    }

    return [
        'outcome' => $outcome,
        'director_plan' => [
            'outcome' => $outcome,
            'target_home' => $targetH,
            'target_away' => $targetA,
            'total_goals' => $targetH + $targetA,
            'goals' => $goals
        ]
    ];
}

// ---------------------------------------------------------------------------
// Helpers: Realistic Odds Calculator
// ---------------------------------------------------------------------------
function generateSportOdds($sport, $outcome) {
    if (in_array($sport, ['basketball', 'baseball', 'tennis', 'volleyball', 'esports', 'formula-1'])) {
        // 2-way moneyline (no draw)
        if ($outcome === 'home') {
            $o1 = round(rand(145, 185) / 100, 2);
            $o2 = round(rand(205, 275) / 100, 2);
        } else {
            $o1 = round(rand(210, 280) / 100, 2);
            $o2 = round(rand(145, 185) / 100, 2);
        }
        return ['1' => $o1, 'X' => null, '2' => $o2];
    } else {
        // 3-way (1X2)
        if ($outcome === 'home') {
            $o1 = round(rand(165, 215) / 100, 2);
            $oX = round(rand(320, 360) / 100, 2);
            $o2 = round(rand(340, 480) / 100, 2);
        } elseif ($outcome === 'away') {
            $o1 = round(rand(330, 460) / 100, 2);
            $oX = round(rand(320, 360) / 100, 2);
            $o2 = round(rand(170, 220) / 100, 2);
        } else {
            $o1 = round(rand(260, 310) / 100, 2);
            $oX = round(rand(285, 325) / 100, 2);
            $o2 = round(rand(260, 310) / 100, 2);
        }
        return ['1' => $o1, 'X' => $oX, '2' => $o2];
    }
}

function insertMatchMarkets($db, $matchId, $sport, $homeId, $awayId, $odds) {
    $hName = $db->query("SELECT name FROM teams WHERE id = $homeId")->fetchColumn() ?: 'Home';
    $aName = $db->query("SELECT name FROM teams WHERE id = $awayId")->fetchColumn() ?: 'Away';

    $insMkt = $db->prepare("
        INSERT INTO markets (match_id, market_type, market_label, selection_key, selection_label, pick_text, odds, is_active)
        VALUES (?, ?, ?, ?, ?, ?, ?, 1)
    ");

    $is2Way = ($odds['X'] === null);
    $marketLabel = ($sport === 'football') ? 'Match Result' : 'Match Winner';

    // 1X2 or Moneyline
    $insMkt->execute([$matchId, '1x2', $marketLabel, '1', '1', $hName, $odds['1']]);
    if (!$is2Way) {
        $insMkt->execute([$matchId, '1x2', $marketLabel, 'X', 'X', 'Draw', $odds['X']]);
    }
    $insMkt->execute([$matchId, '1x2', $marketLabel, '2', '2', $aName, $odds['2']]);

    // Over/Under or Total Points
    $totType = in_array($sport, ['basketball', 'volleyball']) ? 'Total Points' : (in_array($sport, ['baseball', 'ice-hockey', 'football']) ? 'Total Goals/Runs' : 'Total Sets/Games');
    $insMkt->execute([$matchId, 'tot', $totType, 'Over', 'Over', "Over $totType", 1.85]);
    $insMkt->execute([$matchId, 'tot', $totType, 'Under', 'Under', "Under $totType", 1.95]);
}
