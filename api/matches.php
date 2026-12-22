<?php
@header('Content-Type: application/json');
@header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
@header('Pragma: no-cache');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/settlement.php';
require_once __DIR__ . '/api_sports_sync.php';

function getSportRealDuration($sportSlug) {
    switch ($sportSlug) {
        case 'basketball': return 48;
        case 'ice-hockey': return 60;
        case 'rugby': return 80;
        case 'football': return 90;
        case 'formula-1': return 90;
        case 'volleyball': return 105;
        case 'tennis': return 120;
        case 'esports': return 120;
        case 'baseball': return 160;
        case 'cricket': return 180;
        default: return 90;
    }
}

function calculateInPlayOdds($base1, $baseX, $base2, $hScore, $aScore, $clock, $duration = 90) {
    $base1 = max(1.05, (float)$base1);
    $baseX = max(1.05, (float)$baseX);
    $base2 = max(1.05, (float)$base2);

    $p1 = 1 / $base1;
    $pX = 1 / $baseX;
    $p2 = 1 / $base2;
    $sum = $p1 + $pX + $p2;
    $p1 /= $sum; $pX /= $sum; $p2 /= $sum;

    $diff = (int)$hScore - (int)$aScore;
    $dur = max(20, (int)$duration);
    $clk = max(0, min($dur, (int)$clock));
    $ft = min(0.98, max(0.02, (float)$clk / $dur)); // Fraction of match completed
    $rt = max(0.04, 1 - $ft);                       // Time to final match (remaining)

    if ($diff > 0) {
        // Home leading: damped decay, trailing probability remains realistic
        $effDiff = min(2, $diff);
        $leadFactor = pow($rt, $effDiff * 0.38);
        $newP1 = min(0.88, 1 - (1 - $p1) * $leadFactor);
        $newP2 = max(0.075, $p2 * pow($rt, $effDiff * 0.45));
        $newPX = max(0.08, 1 - $newP1 - $newP2);
    } elseif ($diff < 0) {
        // Away leading: damped decay
        $absDiff = min(2, -$diff);
        $leadFactor = pow($rt, $absDiff * 0.38);
        $newP2 = min(0.88, 1 - (1 - $p2) * $leadFactor);
        $newP1 = max(0.075, $p1 * pow($rt, $absDiff * 0.45));
        $newPX = max(0.08, 1 - $newP1 - $newP2);
    } else {
        // Draw: Draw probability increases steadily but realistically
        $newPX = min(0.78, $pX + (0.75 - $pX) * pow($ft, 1.2));
        $rem = 1 - $newPX;
        $ratio = ($p1 + $p2) > 0 ? ($p1 / ($p1 + $p2)) : 0.5;
        $newP1 = max(0.09, $rem * $ratio);
        $newP2 = max(0.09, $rem * (1 - $ratio));
    }

    $pTot = $newP1 + $newPX + $newP2;
    $newP1 /= $pTot; $newPX /= $pTot; $newP2 /= $pTot;

    // Realistic bounds:
    // Trailing team capped at 10.50 (1-goal deficit) or 13.50 (2-goal deficit)
    $maxTrailingOdds = abs($diff) >= 2 ? 13.50 : 10.50;

    $rawO1 = round(1 / ($newP1 * 1.04), 2);
    $rawOX = round(1 / ($newPX * 1.04), 2);
    $rawO2 = round(1 / ($newP2 * 1.04), 2);

    $o1 = min($diff < 0 ? $maxTrailingOdds : 8.50, max(1.05, $rawO1));
    $oX = min(8.50, max(1.05, $rawOX));
    $o2 = min($diff > 0 ? $maxTrailingOdds : 8.50, max(1.05, $rawO2));

    // Moving Over / Under 2.5 Goals based on current goals & remaining time
    $tot = (int)$hScore + (int)$aScore;
    if ($tot >= 3) {
        $oOver = 1.01;
        $oUnder = 12.00;
    } elseif ($tot == 2) {
        $pOver = max(0.12, min(0.85, 0.65 * pow($rt, 0.45)));
        $oOver = min(7.50, max(1.08, round(1 / ($pOver * 1.05), 2)));
        $oUnder = min(7.50, max(1.08, round(1 / ((1 - $pOver) * 1.05), 2)));
    } elseif ($tot == 1) {
        $pOver = max(0.09, min(0.65, 0.48 * pow($rt, 0.6)));
        $oOver = min(9.50, max(1.10, round(1 / ($pOver * 1.05), 2)));
        $oUnder = min(9.50, max(1.05, round(1 / ((1 - $pOver) * 1.05), 2)));
    } else {
        $pOver = max(0.08, min(0.50, 0.38 * pow($rt, 0.8)));
        $oOver = min(11.50, max(1.15, round(1 / ($pOver * 1.05), 2)));
        $oUnder = min(11.50, max(1.04, round(1 / ((1 - $pOver) * 1.05), 2)));
    }

    // Moving Both Teams to Score (BTTS)
    if ($hScore > 0 && $aScore > 0) {
        $bttsYes = 1.01;
        $bttsNo = 12.00;
    } elseif ($hScore > 0 || $aScore > 0) {
        $pYes = max(0.10, min(0.70, 0.54 * pow($rt, 0.55)));
        $bttsYes = min(9.00, max(1.08, round(1 / ($pYes * 1.05), 2)));
        $bttsNo = min(9.00, max(1.06, round(1 / ((1 - $pYes) * 1.05), 2)));
    } else {
        $pYes = max(0.09, min(0.55, 0.44 * pow($rt, 0.75)));
        $bttsYes = min(10.50, max(1.12, round(1 / ($pYes * 1.05), 2)));
        $bttsNo = min(10.50, max(1.05, round(1 / ((1 - $pYes) * 1.05), 2)));
    }

    // Market locking in final 2 minutes or blowout in final 5 minutes
    $isLocked = ($clk >= ($dur - 2)) || ($clk >= ($dur - 5) && abs($diff) >= 2);

    return [
        'o1' => $o1,
        'oX' => $oX,
        'o2' => $o2,
        'over' => $oOver,
        'under' => $oUnder,
        'btts_yes' => $bttsYes,
        'btts_no' => $bttsNo,
        'locked' => $isLocked
    ];
}

function updateLiveMatchesMovingOdds($db) {
    $liveMatches = $db->query("SELECT id, score_home, score_away, clock_minutes, duration_minutes FROM matches WHERE status = 'live'")->fetchAll(PDO::FETCH_ASSOC);
    if (empty($liveMatches)) return;

    $stmt1x2 = $db->prepare("UPDATE markets SET odds = ? WHERE match_id = ? AND market_type = '1x2' AND selection_key = ?");
    $stmtOu = $db->prepare("UPDATE markets SET odds = ? WHERE match_id = ? AND market_type = 'ou' AND selection_key = ?");
    $stmtBtts = $db->prepare("UPDATE markets SET odds = ? WHERE match_id = ? AND market_type = 'btts' AND selection_key = ?");
    $stmtLock = $db->prepare("UPDATE markets SET is_active = ? WHERE match_id = ?");

    foreach ($liveMatches as $lm) {
        $mid = (int)$lm['id'];
        $hs = (int)$lm['score_home'];
        $as = (int)$lm['score_away'];
        $clk = (int)$lm['clock_minutes'];
        $dur = max(20, (int)($lm['duration_minutes'] ?: 90));

        $curMarkets = $db->query("SELECT market_type, selection_key, odds, COALESCE(base_odds, odds) AS b_odds, is_active FROM markets WHERE match_id = $mid")->fetchAll(PDO::FETCH_ASSOC);
        
        $base1 = 2.05; $baseX = 3.20; $base2 = 3.50;
        $curOddsMap = [];
        $curLock = 1;
        foreach ($curMarkets as $mRow) {
            $curOddsMap[$mRow['market_type'] . ':' . $mRow['selection_key']] = (float)$mRow['odds'];
            $curLock = (int)$mRow['is_active'];
            if ($mRow['market_type'] === '1x2') {
                if ($mRow['selection_key'] === '1') $base1 = (float)$mRow['b_odds'];
                elseif ($mRow['selection_key'] === 'X') $baseX = (float)$mRow['b_odds'];
                elseif ($mRow['selection_key'] === '2') $base2 = (float)$mRow['b_odds'];
            }
        }

        $dyn = calculateInPlayOdds($base1, $baseX, $base2, $hs, $as, $clk, $dur);

        // Apply deadband: only update DB when odds shift by >= 0.04 to prevent rapid jitter/DB churn
        if (!isset($curOddsMap['1x2:1']) || abs($curOddsMap['1x2:1'] - $dyn['o1']) >= 0.04) {
            $stmt1x2->execute([$dyn['o1'], $mid, '1']);
        }
        if (!isset($curOddsMap['1x2:X']) || abs($curOddsMap['1x2:X'] - $dyn['oX']) >= 0.04) {
            $stmt1x2->execute([$dyn['oX'], $mid, 'X']);
        }
        if (!isset($curOddsMap['1x2:2']) || abs($curOddsMap['1x2:2'] - $dyn['o2']) >= 0.04) {
            $stmt1x2->execute([$dyn['o2'], $mid, '2']);
        }

        if (!isset($curOddsMap['ou:Over 2.5']) || abs($curOddsMap['ou:Over 2.5'] - $dyn['over']) >= 0.04) {
            $stmtOu->execute([$dyn['over'], $mid, 'Over 2.5']);
        }
        if (!isset($curOddsMap['ou:Under 2.5']) || abs($curOddsMap['ou:Under 2.5'] - $dyn['under']) >= 0.04) {
            $stmtOu->execute([$dyn['under'], $mid, 'Under 2.5']);
        }

        if (!isset($curOddsMap['btts:Yes']) || abs($curOddsMap['btts:Yes'] - $dyn['btts_yes']) >= 0.04) {
            $stmtBtts->execute([$dyn['btts_yes'], $mid, 'Yes']);
        }
        if (!isset($curOddsMap['btts:No']) || abs($curOddsMap['btts:No'] - $dyn['btts_no']) >= 0.04) {
            $stmtBtts->execute([$dyn['btts_no'], $mid, 'No']);
        }

        $newLock = $dyn['locked'] ? 0 : 1;
        if ($curLock !== $newLock) {
            $stmtLock->execute([$newLock, $mid]);
        }
    }
}


// Emblem upload handler
function handleEmblemUpload($file) {
    if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
        return null;
    }
    $allowed = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp', 'svg' => 'image/svg+xml', 'gif' => 'image/gif'];
    $filename = basename($file['name']);
    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    if (!array_key_exists($ext, $allowed)) {
        return null;
    }
    $targetDir = __DIR__ . '/../uploads/emblems/';
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }
    $safeName = 'emblem_' . time() . '_' . substr(bin2hex(random_bytes(6)), 0, 8) . '.' . $ext;
    $targetPath = $targetDir . $safeName;
    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
        return 'uploads/emblems/' . $safeName;
    }
    return null;
}

function handleBase64Emblem($dataStr) {
    if (empty($dataStr) || !is_string($dataStr)) return null;
    if (preg_match('/^data:image\/(\w+);base64,/', $dataStr, $type)) {
        $ext = strtolower($type[1]);
        if ($ext === 'jpeg') $ext = 'jpg';
        $data = substr($dataStr, strpos($dataStr, ',') + 1);
        $decoded = base64_decode($data);
        if ($decoded === false) return null;
        $targetDir = __DIR__ . '/../uploads/emblems/';
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }
        $safeName = 'emblem_' . time() . '_' . substr(bin2hex(random_bytes(6)), 0, 8) . '.' . $ext;
        if (file_put_contents($targetDir . $safeName, $decoded)) {
            return 'uploads/emblems/' . $safeName;
        }
    }
    return null;
}

// Deterministic Outcome & Goal Timelines for Manual Fixed Games (Non-Repeating)
function generateManualSportOutcomePlan($sport, $duration, &$usedScores = [], &$usedTimelines = [], $forcedOutcome = null) {
    $outcomes = ['home', 'away'];
    if (in_array($sport, ['football', 'rugby', 'ice-hockey'])) {
        $outcomes[] = 'draw';
    }
    $outcome = ($forcedOutcome !== null && in_array($forcedOutcome, $outcomes, true))
        ? $forcedOutcome
        : $outcomes[array_rand($outcomes)];

    $scorePools = [
        'football' => [
            'home' => [[1,0], [2,0], [2,1], [3,0], [3,1], [3,2], [4,1], [4,0], [4,2], [5,1], [5,2]],
            'away' => [[0,1], [0,2], [1,2], [0,3], [1,3], [2,3], [1,4], [0,4], [2,4], [1,5], [2,5]],
            'draw' => [[1,1], [2,2], [0,0], [3,3]]
        ],
        'ice-hockey' => [
            'home' => [[2,1], [3,1], [3,2], [4,1], [4,2], [4,3], [5,2], [5,3], [6,2], [5,1]],
            'away' => [[1,2], [1,3], [2,3], [1,4], [2,4], [3,4], [2,5], [3,5], [2,6], [1,5]],
            'draw' => [[2,2], [3,3], [1,1], [4,4]]
        ],
        'baseball' => [
            'home' => [[3,1], [4,2], [5,2], [5,3], [6,1], [6,4], [7,2], [7,5], [8,3], [4,1], [9,4]],
            'away' => [[1,3], [2,4], [2,5], [3,5], [1,6], [4,6], [2,7], [5,7], [3,8], [1,4], [4,9]]
        ],
        'tennis' => [
            'home' => [[2,0], [2,1], [3,0], [3,1], [3,2]],
            'away' => [[0,2], [1,2], [0,3], [1,3], [2,3]]
        ],
        'volleyball' => [
            'home' => [[3,0], [3,1], [3,2]],
            'away' => [[0,3], [1,3], [2,3]]
        ],
        'esports' => [
            'home' => [[2,0], [2,1], [3,0], [3,1], [3,2]],
            'away' => [[0,2], [1,2], [0,3], [1,3], [2,3]]
        ],
        'formula-1' => [
            'home' => [[25,18], [25,15], [18,15], [25,12], [18,12], [25,10], [15,12]],
            'away' => [[18,25], [15,25], [15,18], [12,25], [12,18], [10,25], [12,15]]
        ]
    ];

    $targetH = 0;
    $targetA = 0;

    if (isset($scorePools[$sport])) {
        $pool = $scorePools[$sport][$outcome] ?? $scorePools[$sport]['home'];
        shuffle($pool);
        $picked = $pool[0];
        foreach ($pool as $cand) {
            $sKey = "$sport:{$cand[0]}-{$cand[1]}";
            if (!isset($usedScores[$sKey])) {
                $picked = $cand;
                break;
            }
        }
        $targetH = $picked[0];
        $targetA = $picked[1];
    } elseif ($sport === 'basketball') {
        for ($attempt = 0; $attempt < 25; $attempt++) {
            $base = rand(94, 119);
            $margin = rand(3, 18);
            $h = ($outcome === 'home') ? ($base + $margin) : $base;
            $a = ($outcome === 'home') ? $base : ($base + $margin);
            if (!isset($usedScores["$sport:$h-$a"])) {
                $targetH = $h; $targetA = $a;
                break;
            }
        }
        if ($targetH === 0 && $targetA === 0) {
            $targetH = ($outcome === 'home') ? 112 : 101;
            $targetA = ($outcome === 'home') ? 101 : 112;
        }
    } elseif ($sport === 'rugby') {
        $drawScores = [[18,18], [20,20], [21,21], [24,24], [15,15], [27,27]];
        if ($outcome === 'draw') {
            shuffle($drawScores);
            $picked = $drawScores[0];
            foreach ($drawScores as $cand) {
                if (!isset($usedScores["$sport:{$cand[0]}-{$cand[1]}"])) {
                    $picked = $cand;
                    break;
                }
            }
            $targetH = $picked[0];
            $targetA = $picked[1];
        } else {
            for ($attempt = 0; $attempt < 25; $attempt++) {
                $win = rand(21, 39);
                $lose = rand(10, $win - 3);
                $h = ($outcome === 'home') ? $win : $lose;
                $a = ($outcome === 'home') ? $lose : $win;
                if (!isset($usedScores["$sport:$h-$a"])) {
                    $targetH = $h; $targetA = $a;
                    break;
                }
            }
        }
    } elseif ($sport === 'cricket') {
        for ($attempt = 0; $attempt < 25; $attempt++) {
            $c1 = rand(142, 198);
            $c2 = $c1 + rand(5, 27);
            $h = ($outcome === 'home') ? $c2 : $c1;
            $a = ($outcome === 'home') ? $c1 : $c2;
            if (!isset($usedScores["$sport:$h-$a"])) {
                $targetH = $h; $targetA = $a;
                break;
            }
        }
    }

    $usedScores["$sport:$targetH-$targetA"] = true;

    // Distribute staged scoring minutes across match duration with strictly unique minutes
    $goals = [];
    $isHighScoreSport = in_array($sport, ['basketball', 'rugby', 'cricket', 'formula-1'], true);
    $hEvents = $isHighScoreSport ? ($targetH > 0 ? min(4, max(2, (int)round($targetH / 30) + 2)) : 0) : $targetH;
    $aEvents = $isHighScoreSport ? ($targetA > 0 ? min(4, max(2, (int)round($targetA / 30) + 2)) : 0) : $targetA;
    $totalEvents = min(14, $hEvents + $aEvents);

    if ($totalEvents > 0) {
        // Partition points across events so the sum of points equals target_home and target_away
        $splitPoints = function($totalPts, $count) {
            if ($count <= 0) return [];
            if ($count === 1) return [$totalPts];
            $parts = [];
            $rem = $totalPts;
            for ($i = 0; $i < $count - 1; $i++) {
                $avg = max(1, (int)floor($rem / ($count - $i)));
                $jitter = ($avg > 3) ? rand(-2, 2) : 0;
                $val = max(1, min($rem - ($count - 1 - $i), $avg + $jitter));
                $parts[] = $val;
                $rem -= $val;
            }
            $parts[] = max(1, $rem);
            return $parts;
        };

        $hPtsList = $isHighScoreSport ? $splitPoints($targetH, $hEvents) : array_fill(0, $hEvents, 1);
        $aPtsList = $isHighScoreSport ? $splitPoints($targetA, $aEvents) : array_fill(0, $aEvents, 1);

        $sides = [];
        foreach ($hPtsList as $p) $sides[] = ['team' => 'home', 'points' => $p];
        foreach ($aPtsList as $p) $sides[] = ['team' => 'away', 'points' => $p];
        shuffle($sides);

        $minBound = 3;
        $maxBound = max($minBound + $totalEvents + 2, $duration - 2);
        $chosenMinutes = [];

        for ($tAttempt = 0; $tAttempt < 15; $tAttempt++) {
            $poolMins = range($minBound, $maxBound);
            shuffle($poolMins);
            $candMins = array_slice($poolMins, 0, $totalEvents);
            sort($candMins);
            $tKey = implode(',', $candMins);
            if (!isset($usedTimelines[$tKey])) {
                $chosenMinutes = $candMins;
                $usedTimelines[$tKey] = true;
                break;
            }
            $chosenMinutes = $candMins;
        }

        for ($i = 0; $i < $totalEvents; $i++) {
            $goals[] = [
                'minute' => (int)$chosenMinutes[$i],
                'team' => $sides[$i]['team'],
                'points' => (int)$sides[$i]['points'],
                'triggered' => false
            ];
        }
    }

    return [
        'outcome' => $outcome,
        'director_plan' => [
            'outcome' => $outcome,
            'preset' => true,
            'target_home' => $targetH,
            'target_away' => $targetA,
            'total_goals' => $targetH + $targetA,
            'goals' => $goals
        ]
    ];
}

function generateManualSportOdds($sport, $outcome, $targetH = 1, $targetA = 0, &$usedOdds = []) {
    $is2Way = in_array($sport, ['basketball', 'baseball', 'tennis', 'volleyball', 'esports', 'formula-1'], true);
    $margin = abs((int)$targetH - (int)$targetA);
    $totalScore = (int)$targetH + (int)$targetA;

    for ($attempt = 0; $attempt < 30; $attempt++) {
        if ($is2Way) {
            if ($outcome === 'home') {
                $o1 = round(rand(136, 188) / 100, 2);
                $o2 = round(rand(202, 295) / 100, 2);
            } else {
                $o1 = round(rand(204, 298) / 100, 2);
                $o2 = round(rand(136, 188) / 100, 2);
            }
            $oX = null;
        } else {
            if ($outcome === 'home') {
                $favBase = ($margin >= 2) ? rand(142, 182) : rand(178, 224);
                $o1 = round($favBase / 100, 2);
                $oX = round(rand(315, 385) / 100, 2);
                $o2 = round(rand(330, 540) / 100, 2);
            } elseif ($outcome === 'away') {
                $favBase = ($margin >= 2) ? rand(145, 186) : rand(180, 228);
                $o1 = round(rand(325, 530) / 100, 2);
                $oX = round(rand(315, 385) / 100, 2);
                $o2 = round($favBase / 100, 2);
            } else {
                $o1 = round(rand(245, 318) / 100, 2);
                $oX = round(rand(275, 328) / 100, 2);
                $o2 = round(rand(245, 318) / 100, 2);
            }
        }

        $oKey = $o1 . '|' . ($oX ?? '-') . '|' . $o2;
        if (!isset($usedOdds[$oKey])) {
            $usedOdds[$oKey] = true;
            break;
        }
    }

    // Calibrate Over/Under 2.5 and BTTS to fixed score
    $isOver25 = ($totalScore >= 3);
    $overOdd  = $isOver25 ? round(rand(152, 184) / 100, 2) : round(rand(198, 242) / 100, 2);
    $underOdd = $isOver25 ? round(rand(196, 238) / 100, 2) : round(rand(154, 185) / 100, 2);

    $isBtts = ($targetH > 0 && $targetA > 0);
    $bttsYes = $isBtts ? round(rand(155, 186) / 100, 2) : round(rand(195, 235) / 100, 2);
    $bttsNo  = $isBtts ? round(rand(195, 235) / 100, 2) : round(rand(155, 186) / 100, 2);

    return [
        '1' => $o1,
        'X' => $oX,
        '2' => $o2,
        'over' => $overOdd,
        'under' => $underOdd,
        'btts_yes' => $bttsYes,
        'btts_no' => $bttsNo
    ];
}

function insertManualMatchMarkets($db, $matchId, $sport, $homeId, $awayId, $hName, $aName, $odds) {
    $insMkt = $db->prepare("
        INSERT INTO markets (match_id, market_type, market_label, selection_key, selection_label, pick_text, odds, base_odds, is_active)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, 1)
    ");
    $is2Way = ($odds['X'] === null);
    $marketLabel = ($sport === 'football') ? 'Match Result' : 'Match Winner';

    // 1X2 or Moneyline
    $insMkt->execute([$matchId, '1x2', $marketLabel, '1', '1', $hName, $odds['1'], $odds['1']]);
    if (!$is2Way) {
        $insMkt->execute([$matchId, '1x2', $marketLabel, 'X', 'X', 'Draw', $odds['X'], $odds['X']]);
    }
    $insMkt->execute([$matchId, '1x2', $marketLabel, '2', '2', $aName, $odds['2'], $odds['2']]);

    $overOdd  = $odds['over'] ?? 1.85;
    $underOdd = $odds['under'] ?? 1.95;
    $bttsYes  = $odds['btts_yes'] ?? 1.78;
    $bttsNo   = $odds['btts_no'] ?? 1.98;

    if ($sport === 'football') {
        $insMkt->execute([$matchId, 'ou', 'Total Goals Over/Under 2.5', 'Over 2.5', 'Over 2.5', 'Over 2.5 Goals', $overOdd, $overOdd]);
        $insMkt->execute([$matchId, 'ou', 'Total Goals Over/Under 2.5', 'Under 2.5', 'Under 2.5', 'Under 2.5 Goals', $underOdd, $underOdd]);
        $insMkt->execute([$matchId, 'btts', 'Both Teams to Score', 'Yes', 'Yes', 'BTTS - Yes', $bttsYes, $bttsYes]);
        $insMkt->execute([$matchId, 'btts', 'Both Teams to Score', 'No', 'No', 'BTTS - No', $bttsNo, $bttsNo]);
    }

    // Over/Under / Total Points
    $totType = in_array($sport, ['basketball', 'volleyball']) ? 'Total Points' : (in_array($sport, ['baseball', 'ice-hockey', 'football']) ? 'Total Goals/Runs' : 'Total Sets/Games');
    $insMkt->execute([$matchId, 'tot', $totType, 'Over', 'Over', "Over $totType", $overOdd, $overOdd]);
    $insMkt->execute([$matchId, 'tot', $totType, 'Under', 'Under', "Under $totType", $underOdd, $underOdd]);
}

$db = getDB();

$action = $_GET['action'] ?? ($_POST['action'] ?? 'list');
$rawInput = file_get_contents('php://input');
$jsonParsed = !empty($rawInput) ? json_decode(trim($rawInput), true) : null;
$postData = is_array($jsonParsed) ? $jsonParsed : $_POST;

switch ($action) {
    case 'pull_api_sports':
        @set_time_limit(180);
        @ini_set('memory_limit', '256M');
        try {
            $days = !empty($_GET['days']) ? (int)$_GET['days'] : 2;
            $perDay = !empty($_GET['per_day']) ? (int)$_GET['per_day'] : 15;
            // Never replace or delete existing games by default; always add to current matches
            $replace = isset($_GET['replace']) && in_array($_GET['replace'], ['1', 'true', 'yes'], true);
            $leagueId = !empty($_GET['league_id']) ? (int)$_GET['league_id'] : null;
            $preset = !empty($_GET['preset']) ? trim($_GET['preset']) : null;
            $res = pullApiFootballFixtures($db, $days, $perDay, $replace, $leagueId, $preset);
            echo json_encode($res);
        } catch (Throwable $e) {
            echo json_encode(['ok' => false, 'error' => $e->getMessage()]);
        }
        break;

    case 'sync_live_api':
    case 'trigger_live_sync':
        @set_time_limit(60);
        $res = syncLiveApiFootballScores($db);
        $activeLive = $db->query("
            SELECT id, api_fixture_id, api_home_name, api_away_name, score_home, score_away, clock_minutes, match_status, kickoff_at
            FROM matches 
            WHERE source = 'api' AND status = 'live'
            ORDER BY id DESC
        ")->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode([
            'ok' => true,
            'sync' => $res,
            'active_live_count' => count($activeLive),
            'matches' => $activeLive,
            'server_time_gmt' => gmdate('Y-m-d H:i:s') . ' GMT'
        ]);
        break;

    case 'toggle_odds_lock':
        $matchId = (int)($postData['match_id'] ?? ($_GET['match_id'] ?? 0));
        if ($matchId > 0) {
            $stmt = $db->prepare("SELECT is_odds_locked, odds_locked FROM matches WHERE id = ?");
            $stmt->execute([$matchId]);
            $cur = (int)$stmt->fetchColumn();
            $newVal = $cur ? 0 : 1;
            $db->prepare("UPDATE matches SET is_odds_locked = ?, odds_locked = ? WHERE id = ?")->execute([$newVal, $newVal, $matchId]);
            $db->prepare("UPDATE markets SET is_active = ? WHERE match_id = ?")->execute([$newVal ? 0 : 1, $matchId]);
            echo json_encode(['ok' => true, 'is_odds_locked' => $newVal, 'match_id' => $matchId]);
        } else {
            echo json_encode(['ok' => false, 'msg' => 'Invalid match ID']);
        }
        break;

    case 'toggle_cashout_lock':
        $matchId = (int)($postData['match_id'] ?? ($_GET['match_id'] ?? 0));
        if ($matchId > 0) {
            $stmt = $db->prepare("SELECT is_cashout_locked FROM matches WHERE id = ?");
            $stmt->execute([$matchId]);
            $cur = (int)$stmt->fetchColumn();
            $newVal = $cur ? 0 : 1;
            $db->prepare("UPDATE matches SET is_cashout_locked = ? WHERE id = ?")->execute([$newVal, $matchId]);
            echo json_encode(['ok' => true, 'is_cashout_locked' => $newVal, 'match_id' => $matchId]);
        } else {
            echo json_encode(['ok' => false, 'msg' => 'Invalid match ID']);
        }
        break;

    case 'pull_live_api':
    case 'pull_live_api_sports':
        @set_time_limit(120);
        $limit = !empty($_GET['limit']) ? (int)$_GET['limit'] : 10;
        try {
            $res = pullLiveApiFootballFixtures($db, $limit);
            echo json_encode($res);
        } catch (Throwable $e) {
            echo json_encode(['ok' => false, 'error' => 'API-Sports live sync error: ' . $e->getMessage()]);
        }
        break;

    case 'import_single_api_fixture':
        @set_time_limit(60);
        $fixId = $postData['fixture_id'] ?? ($_GET['fixture_id'] ?? '');
        try {
            $res = importSingleApiFixtureById($db, $fixId);
            echo json_encode($res);
        } catch (Throwable $e) {
            echo json_encode(['ok' => false, 'error' => 'Import fixture error: ' . $e->getMessage()]);
        }
        break;

    case 'fetch_api_discovery':
        @set_time_limit(60);
        $date = trim($_GET['date'] ?? ($_POST['date'] ?? 'today'));
        $leagueId = !empty($_GET['league_id']) ? (int)$_GET['league_id'] : (!empty($_POST['league_id']) ? (int)$_POST['league_id'] : null);
        $res = fetchApiFootballDiscovery($db, $date, $leagueId);
        echo json_encode($res);
        break;

    case 'import_selected_api_fixtures':
        @set_time_limit(180);
        $ids = $postData['fixture_ids'] ?? ($_POST['fixture_ids'] ?? []);
        if (is_string($ids)) {
            $ids = json_decode($ids, true) ?: explode(',', $ids);
        }
        $cache = $postData['fixtures_cache'] ?? ($_POST['fixtures_cache'] ?? null);
        if (is_string($cache)) {
            $cache = json_decode($cache, true);
        }
        $res = importMultipleSelectedApiFixtures($db, (array)$ids, is_array($cache) ? $cache : null);
        echo json_encode($res);
        break;

    case 'list_api_matches':
        $stmt = $db->query("
            SELECT m.id, m.api_fixture_id, m.status, m.match_status, m.kickoff_at, m.duration_minutes,
                   m.score_home, m.score_away, m.clock_minutes, m.api_elapsed, m.period, m.result,
                   m.is_odds_locked, m.is_cashout_locked, m.last_api_sync_at,
                   s.slug as sport, s.name as sport_name,
                   COALESCE(l.name, 'Football League') as league,
                   COALESCE(ht.name, m.api_home_name, 'Home Team') as home,
                   COALESCE(ht.abbreviation, UPPER(SUBSTRING(COALESCE(m.api_home_name, 'HOM'), 1, 3))) as home_abbr,
                   COALESCE(ht.logo_url, m.api_home_logo) as home_logo,
                   COALESCE(at.name, m.api_away_name, 'Away Team') as away,
                   COALESCE(at.abbreviation, UPPER(SUBSTRING(COALESCE(m.api_away_name, 'AWY'), 1, 3))) as away_abbr,
                   COALESCE(at.logo_url, m.api_away_logo) as away_logo
            FROM matches m
            JOIN sports s ON m.sport_id = s.id
            LEFT JOIN teams ht ON m.home_team_id = ht.id
            LEFT JOIN teams at ON m.away_team_id = at.id
            LEFT JOIN leagues l ON m.league_id = l.id
            WHERE m.source = 'api'
            ORDER BY 
              CASE WHEN m.status = 'live' THEN 1 WHEN m.status = 'scheduled' THEN 2 ELSE 3 END,
              m.kickoff_at ASC
        ");
        $apiMatches = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Fetch odds for all API matches
        $mIds = array_column($apiMatches, 'id');
        $oddsMap = [];
        if (!empty($mIds)) {
            $inClause = implode(',', array_map('intval', $mIds));
            $mktStmt = $db->query("SELECT match_id, selection_key, odds FROM markets WHERE match_id IN ($inClause) AND market_type = '1x2'");
            foreach ($mktStmt->fetchAll(PDO::FETCH_ASSOC) as $mRow) {
                $oddsMap[$mRow['match_id']][$mRow['selection_key']] = (float)$mRow['odds'];
            }
        }

        $liveList = [];
        $upcomingList = [];
        $finishedList = [];

        foreach ($apiMatches as &$am) {
            $am['id'] = (int)$am['id'];
            $am['odds'] = [
                '1' => $oddsMap[$am['id']]['1'] ?? 2.10,
                'X' => $oddsMap[$am['id']]['X'] ?? 3.20,
                '2' => $oddsMap[$am['id']]['2'] ?? 3.40
            ];
            $am['is_imported'] = true;

            $kTs = !empty($am['kickoff_at']) ? strtotime($am['kickoff_at'] . ' UTC') : time();
            $am['kickoff_ts'] = $kTs * 1000;
            $am['kickoff_iso'] = gmdate('Y-m-d\TH:i:s\Z', $kTs);
            $am['kickoff_ghana'] = gmdate('H:i', $kTs) . ' GMT';
            $am['kickoff_ghana_full'] = gmdate('D, d M H:i', $kTs) . ' GMT';

            if ($am['status'] === 'live') {
                $liveList[] = $am;
            } elseif ($am['status'] === 'scheduled') {
                $upcomingList[] = $am;
            } else {
                $finishedList[] = $am;
            }
        }

        echo json_encode([
            'ok' => true,
            'total' => count($apiMatches),
            'live_count' => count($liveList),
            'upcoming_count' => count($upcomingList),
            'finished_count' => count($finishedList),
            'matches' => $apiMatches,
            'live' => $liveList,
            'upcoming' => $upcomingList,
            'finished' => $finishedList
        ]);
        break;

    case 'api_sports_status':
        $res = callApiSports('status');
        echo json_encode($res);
        break;

    case 'create_booking_code':
        $selections = $postData['selections'] ?? ($_POST['selections'] ?? []);
        if (is_string($selections)) {
            $decoded = json_decode($selections, true);
            if (is_array($decoded)) $selections = $decoded;
        }
        if (empty($selections) || !is_array($selections)) {
            echo json_encode(['ok' => false, 'msg' => 'No selections provided for booking code.']);
            exit;
        }

        // Ensure payload column exists in booking_codes
        if (!function_exists('isPgSQL') || !isPgSQL($db)) {
            try {
                $db->query("SELECT payload FROM booking_codes LIMIT 1");
            } catch (Exception $e) {
                try {
                    $db->exec("ALTER TABLE booking_codes ADD COLUMN payload LONGTEXT NULL AFTER code");
                } catch (Exception $ex) {}
            }
        }

        if (session_status() === PHP_SESSION_NONE) session_start();
        $userId = $_SESSION['user_id'] ?? null;
        if (!$userId && !empty($_SESSION['user_email'])) {
            $uStmt = $db->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
            $uStmt->execute([$_SESSION['user_email']]);
            $userId = (int)$uStmt->fetchColumn();
        }

        // Generate clean 6-character alphanumeric booking code (excluding 0, O, 1, I for readability)
        $chars = '23456789ABCDEFGHJKLMNPQRSTUVWXYZ';
        $charLen = strlen($chars);
        $code = '';
        $attempts = 0;
        do {
            $code = '';
            for ($i = 0; $i < 6; $i++) {
                $code .= $chars[random_int(0, $charLen - 1)];
            }
            $chCheck = $db->prepare("SELECT COUNT(*) FROM booking_codes WHERE code = ?");
            $chCheck->execute([$code]);
            $exists = (int)$chCheck->fetchColumn();
            $attempts++;
        } while ($exists > 0 && $attempts < 20);

        // Insert into booking_codes
        $expExpr = (function_exists('isPgSQL') && isPgSQL($db)) ? "(NOW() + INTERVAL '14 days')" : "DATE_ADD(NOW(), INTERVAL 14 DAY)";
        $insCode = $db->prepare("
            INSERT INTO booking_codes (code, payload, created_by_user, expires_at)
            VALUES (?, ?, ?, {$expExpr})
        ");
        $insCode->execute([$code, json_encode($selections), $userId ?: null]);
        $bookingCodeId = (int)$db->lastInsertId();

        // Also normalize into booking_code_legs for DB integrity
        $insLeg = $db->prepare("
            INSERT INTO booking_code_legs (booking_code_id, match_id, market_id, selection_key, odds)
            VALUES (?, ?, ?, ?, ?)
        ");
        foreach ($selections as $sel) {
            $mId = (int)($sel['mid'] ?? 0);
            $mktType = $sel['market'] ?? '1x2';
            $selKey = (string)($sel['pick'] ?? '1');
            $odds = (float)($sel['odds'] ?? 1.50);

            if ($mId > 0) {
                $mExists = (int)$db->query("SELECT COUNT(*) FROM matches WHERE id = $mId")->fetchColumn();
                if ($mExists) {
                    $stmtMkt = $db->prepare("SELECT id FROM markets WHERE match_id = ? AND market_type = ? LIMIT 1");
                    $stmtMkt->execute([$mId, $mktType]);
                    $marketId = (int)$stmtMkt->fetchColumn();
                    if (!$marketId) {
                        $db->prepare("INSERT INTO markets (match_id, market_type, market_label, selection_key, selection_label, pick_text, odds) VALUES (?, ?, ?, ?, ?, ?, ?)")
                           ->execute([$mId, $mktType, strtoupper($mktType), $selKey, $selKey, $selKey, $odds]);
                        $marketId = (int)$db->lastInsertId();
                    }
                    if ($marketId) {
                        try {
                            $insLeg->execute([$bookingCodeId, $mId, $marketId, $selKey, $odds]);
                        } catch (Exception $eLeg) {}
                    }
                }
            }
        }

        echo json_encode([
            'ok' => true,
            'code' => $code,
            'count' => count($selections),
            'share_url' => 'index.php?code=' . $code,
            'msg' => '6-character booking code created.'
        ]);
        break;

    case 'get_booking_code':
        $rawCode = trim($postData['code'] ?? ($_GET['code'] ?? ''));
        if (strpos($rawCode, 'code=') !== false || strpos($rawCode, 'share=') !== false) {
            $parsed = parse_url($rawCode);
            if (!empty($parsed['query'])) {
                parse_str($parsed['query'], $qParams);
                $rawCode = $qParams['code'] ?? ($qParams['share'] ?? $rawCode);
            }
        }
        $code = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $rawCode));

        if (empty($code)) {
            echo json_encode(['ok' => false, 'msg' => 'Please enter a booking code.']);
            exit;
        }

        $stmt = $db->prepare("SELECT id, code, payload, expires_at FROM booking_codes WHERE code = ? LIMIT 1");
        $stmt->execute([$code]);
        $booking = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$booking) {
            echo json_encode(['ok' => false, 'msg' => "Booking code '$code' was not found. Please check for typos."]);
            exit;
        }

        if (!empty($booking['expires_at']) && strtotime($booking['expires_at']) < time()) {
            echo json_encode(['ok' => false, 'msg' => "Booking code '$code' has expired."]);
            exit;
        }

        // Increment load count
        $db->prepare("UPDATE booking_codes SET is_loaded_count = is_loaded_count + 1 WHERE id = ?")
           ->execute([$booking['id']]);

        $selections = [];
        if (!empty($booking['payload'])) {
            $selections = json_decode($booking['payload'], true) ?? [];
        }

        if (empty($selections)) {
            $legsStmt = $db->prepare("
                SELECT bcl.*, m.home_team_id, m.away_team_id,
                       COALESCE(th.name, m.api_home_name) AS home_name,
                       COALESCE(ta.name, m.api_away_name) AS away_name,
                       mkt.market_type, mkt.pick_text
                FROM booking_code_legs bcl
                JOIN matches m ON m.id = bcl.match_id
                LEFT JOIN teams th ON th.id = m.home_team_id
                LEFT JOIN teams ta ON ta.id = m.away_team_id
                LEFT JOIN markets mkt ON mkt.id = bcl.market_id
                WHERE bcl.booking_code_id = ?
            ");
            $legsStmt->execute([$booking['id']]);
            foreach ($legsStmt->fetchAll(PDO::FETCH_ASSOC) as $leg) {
                $mid = (int)$leg['match_id'];
                $mk = $leg['market_type'] ?: '1x2';
                $pk = $leg['selection_key'];
                $selections[] = [
                    'key' => "$mid:$mk:$pk",
                    'mid' => $mid,
                    'home' => $leg['home_name'] ?: "Team $mid A",
                    'away' => $leg['away_name'] ?: "Team $mid B",
                    'market' => $mk,
                    'pick' => $leg['pick_text'] ?: $pk,
                    'odds' => (float)$leg['odds']
                ];
            }
        }

        $validSelections = [];
        $skippedCount = 0;
        foreach ($selections as $sel) {
            $mid = (int)($sel['mid'] ?? 0);
            if ($mid > 0) {
                $mStatus = $db->query("SELECT status FROM matches WHERE id = $mid LIMIT 1")->fetchColumn();
                if ($mStatus === 'finished' || $mStatus === 'cancelled') {
                    $skippedCount++;
                    continue;
                }
                $mktType = $sel['market'] ?? '1x2';
                $selKey = $sel['pick'] ?? '1';
                $curOddsStmt = $db->prepare("SELECT odds FROM markets WHERE match_id = ? AND market_type = ? AND selection_key = ? LIMIT 1");
                $curOddsStmt->execute([$mid, $mktType, $selKey]);
                $oVal = (float)$curOddsStmt->fetchColumn();
                if ($oVal > 1.0) {
                    $sel['odds'] = $oVal;
                }
            }
            $validSelections[] = $sel;
        }

        if (empty($validSelections) && !empty($selections)) {
            echo json_encode(['ok' => false, 'msg' => 'All matches in this booking code have already concluded.']);
            exit;
        }

        echo json_encode([
            'ok' => true,
            'code' => $booking['code'],
            'selections' => !empty($validSelections) ? $validSelections : $selections,
            'skipped' => $skippedCount,
            'count' => count(!empty($validSelections) ? $validSelections : $selections),
            'msg' => count(!empty($validSelections) ? $validSelections : $selections) . ' selections loaded.'
        ]);
        break;

    case 'teams':
        $stmt = $db->query("
            SELECT t.id, t.name, t.abbreviation, t.primary_color, t.text_color, t.logo_url, t.source, s.slug AS sport
            FROM teams t
            JOIN sports s ON s.id = t.sport_id
            WHERE t.is_active = 1 AND t.source = 'manual'
            ORDER BY t.name ASC
        ");
        $teams = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $teamDict = [];
        foreach ($teams as $t) {
            $teamDict[$t['name']] = [
                $t['abbreviation'],
                $t['primary_color'],
                $t['text_color'],
                $t['sport'],
                $t['logo_url'] ?? null
            ];
        }
        echo json_encode(['ok' => true, 'teams' => $teams, 'dict' => $teamDict]);
        break;

    case 'add_team':
        $name = trim($postData['name'] ?? ($_POST['name'] ?? ''));
        $abbr = strtoupper(trim($postData['abbreviation'] ?? ($_POST['abbreviation'] ?? '')));
        $pColor = $postData['primary_color'] ?? ($_POST['primary_color'] ?? '#0ab646');
        $tColor = $postData['text_color'] ?? ($_POST['text_color'] ?? '#ffffff');
        $sportSlug = $postData['sport'] ?? ($_POST['sport'] ?? 'football');

        if (empty($name) || empty($abbr)) {
            echo json_encode(['ok' => false, 'msg' => 'Team name and abbreviation are required.']);
            exit;
        }

        $sportId = (int)$db->query("SELECT id FROM sports WHERE slug = '$sportSlug' LIMIT 1")->fetchColumn() ?: 1;

        // Check for uploaded emblem image (via multipart $_FILES or base64 data URL)
        $logoUrl = null;
        if (!empty($_FILES['emblem'])) {
            $logoUrl = handleEmblemUpload($_FILES['emblem']);
        } elseif (!empty($postData['emblem_base64'])) {
            $logoUrl = handleBase64Emblem($postData['emblem_base64']);
        } elseif (!empty($postData['logo_url'])) {
            $logoUrl = trim($postData['logo_url']);
        }

        $stmt = $db->prepare("
            INSERT INTO teams (sport_id, name, abbreviation, primary_color, text_color, logo_url, source, is_active)
            VALUES (?, ?, ?, ?, ?, ?, 'manual', 1)
        ");
        $stmt->execute([$sportId, $name, $abbr, $pColor, $tColor, $logoUrl]);
        $newId = (int)$db->lastInsertId();

        echo json_encode(['ok' => true, 'id' => $newId, 'name' => $name, 'logo_url' => $logoUrl]);
        break;

    case 'edit_team':
        $teamId = (int)($postData['team_id'] ?? ($_POST['team_id'] ?? 0));
        $name = trim($postData['name'] ?? ($_POST['name'] ?? ''));
        $abbr = strtoupper(trim($postData['abbreviation'] ?? ($_POST['abbreviation'] ?? '')));
        $sportSlug = $postData['sport'] ?? ($_POST['sport'] ?? '');
        $pColor = $postData['primary_color'] ?? ($_POST['primary_color'] ?? null);
        $tColor = $postData['text_color'] ?? ($_POST['text_color'] ?? null);

        if (!$teamId || empty($name) || empty($abbr)) {
            echo json_encode(['ok' => false, 'msg' => 'Team ID, name, and abbreviation are required.']);
            exit;
        }

        $updates = ["name = ?", "abbreviation = ?"];
        $params = [$name, $abbr];

        if (!empty($sportSlug)) {
            $sportId = (int)$db->query("SELECT id FROM sports WHERE slug = '$sportSlug' LIMIT 1")->fetchColumn();
            if ($sportId) {
                $updates[] = "sport_id = ?";
                $params[] = $sportId;
            }
        }
        if (!empty($pColor)) { $updates[] = "primary_color = ?"; $params[] = $pColor; }
        if (!empty($tColor)) { $updates[] = "text_color = ?"; $params[] = $tColor; }

        $logoUrl = null;
        if (!empty($_FILES['emblem'])) {
            $logoUrl = handleEmblemUpload($_FILES['emblem']);
        } elseif (!empty($postData['emblem_base64'])) {
            $logoUrl = handleBase64Emblem($postData['emblem_base64']);
        } elseif (isset($postData['logo_url'])) {
            $logoUrl = trim($postData['logo_url']);
        }

        if ($logoUrl !== null) {
            $updates[] = "logo_url = ?";
            $params[] = $logoUrl;
        }

        $params[] = $teamId;
        $sql = "UPDATE teams SET " . implode(", ", $updates) . " WHERE id = ?";
        $db->prepare($sql)->execute($params);

        // Fetch updated logo_url
        $currentLogo = $db->query("SELECT logo_url FROM teams WHERE id = $teamId")->fetchColumn();

        echo json_encode(['ok' => true, 'id' => $teamId, 'name' => $name, 'logo_url' => $currentLogo]);
        break;

    case 'auto_schedule_manual_teams':
        $filterSport = trim($postData['sport'] ?? ($_GET['sport'] ?? 'all'));
        $range = trim($postData['range'] ?? ($_GET['range'] ?? '2days'));

        // 1. Clean up any broken manual matches missing team references
        $brokenIds = $db->query("
            SELECT id FROM matches
            WHERE source = 'manual' AND (home_team_id IS NULL OR away_team_id IS NULL)
        ")->fetchAll(PDO::FETCH_COLUMN);
        if (!empty($brokenIds)) {
            $bIn = implode(',', array_map('intval', $brokenIds));
            $db->exec("DELETE FROM markets WHERE match_id IN ($bIn)");
            $db->exec("DELETE FROM matches WHERE id IN ($bIn)");
        }

        // 2. Always ADD new matches to the schedule; NEVER replace or delete existing games

        // 3. Get all active manual teams from the database
        $teamQuery = "
            SELECT t.id, t.name, t.abbreviation, t.primary_color, t.text_color, t.logo_url, t.sport_id, s.slug AS sport
            FROM teams t
            JOIN sports s ON s.id = t.sport_id
            WHERE t.is_active = 1 AND t.source = 'manual'
        ";
        $teamParams = [];
        if ($filterSport !== '' && $filterSport !== 'all') {
            $teamQuery .= " AND s.slug = ?";
            $teamParams[] = $filterSport;
        }
        $teamQuery .= " ORDER BY t.id DESC";
        $tStmt = $db->prepare($teamQuery);
        $tStmt->execute($teamParams);
        $mTeams = $tStmt->fetchAll(PDO::FETCH_ASSOC);

        if (count($mTeams) < 2) {
            echo json_encode(['ok' => false, 'msg' => 'At least 2 manual teams are required in the database to schedule matches. Please add more teams.']);
            exit;
        }

        // Track teams and pairs already in active/betted scheduled or live manual matches
        $busyTeamIds = [];
        $existingPairs = [];
        $activeStmt = $db->query("
            SELECT home_team_id, away_team_id FROM matches
            WHERE source = 'manual' AND status IN ('scheduled', 'live')
              AND home_team_id IS NOT NULL AND away_team_id IS NOT NULL
        ");
        foreach ($activeStmt->fetchAll(PDO::FETCH_ASSOC) as $ar) {
            $h = (int)$ar['home_team_id'];
            $a = (int)$ar['away_team_id'];
            $busyTeamIds[$h] = true;
            $busyTeamIds[$a] = true;
            $existingPairs[min($h, $a) . '_' . max($h, $a)] = true;
        }

        // Group manual teams by sport
        $teamsBySport = [];
        foreach ($mTeams as $mt) {
            $teamsBySport[$mt['sport']][] = $mt;
        }

        // Ensure Friendly league exists for football manual matches
        $friendlyLeagueId = (int)$db->query("SELECT id FROM leagues WHERE (name = 'Friendly' OR name = 'Friendlies' OR name = 'Club Friendly') AND sport_id = 1 LIMIT 1")->fetchColumn();
        if (!$friendlyLeagueId) {
            $db->prepare("INSERT INTO leagues (sport_id, name, country) VALUES (1, 'Friendly', 'World')")->execute();
            $friendlyLeagueId = (int)$db->lastInsertId();
        } else {
            $db->exec("UPDATE leagues SET name = 'Friendly' WHERE id = $friendlyLeagueId");
        }

        $usedScores = [];
        $usedTimelines = [];
        $usedOdds = [];
        $pendingFixtures = [];

        // If 'all' sports is selected, schedule matches for ALL available sports in Team Management
        $sportsToSchedule = ($filterSport !== '' && $filterSport !== 'all') 
            ? [$filterSport => ($teamsBySport[$filterSport] ?? [])] 
            : $teamsBySport;

        foreach ($sportsToSchedule as $sportSlug => $sTeams) {
            if (empty($sTeams) || count($sTeams) < 2) continue;
            $sportId = (int)$sTeams[0]['sport_id'];
            $realDuration = getSportRealDuration($sportSlug);

            if ($sportSlug === 'football') {
                $leagueId = $friendlyLeagueId;
            } else {
                $leagueId = (int)$db->query("SELECT id FROM leagues WHERE sport_id = $sportId ORDER BY id ASC LIMIT 1")->fetchColumn();
                if (!$leagueId) {
                    $db->prepare("INSERT INTO leagues (sport_id, name, country) VALUES (?, ?, 'Global')")
                       ->execute([$sportId, ucfirst($sportSlug) . ' League']);
                    $leagueId = (int)$db->lastInsertId();
                }
            }

            // Filter out teams already busy in live/betted games
            $available = [];
            foreach ($sTeams as $t) {
                if (!isset($busyTeamIds[(int)$t['id']])) {
                    $available[] = $t;
                }
            }

            // Use all teams directly from Team Management
            shuffle($available);
            $pool = $available;

            // Pair teams from team management
            if ($filterSport !== '' && $filterSport !== 'all') {
                $maxPairsForSport = ($range === 'today') ? 8 : 14;
            } else {
                // When scheduling across all available sports, allocate proportional pairs per sport
                $maxPairsForSport = ($sportSlug === 'football') 
                    ? (($range === 'today') ? 4 : 5) 
                    : ($sportSlug === 'basketball' ? (($range === 'today') ? 3 : 4) : (($range === 'today') ? 2 : 3));
            }

            $outcomesCycle = in_array($sportSlug, ['football', 'rugby', 'ice-hockey'], true)
                ? ['home', 'away', 'draw', 'home', 'away']
                : ['home', 'away'];
            shuffle($outcomesCycle);

            $pairCount = 0;
            while (count($pool) >= 2 && $pairCount < $maxPairsForSport) {
                $t1 = array_pop($pool);
                $t2 = array_pop($pool);

                // Randomly swap home/away side
                if (rand(0, 1) === 1) {
                    $home = $t1; $away = $t2;
                } else {
                    $home = $t2; $away = $t1;
                }

                $hId = (int)$home['id'];
                $aId = (int)$away['id'];
                if ($hId === $aId) continue;

                $pKey = min($hId, $aId) . '_' . max($hId, $aId);
                if (isset($existingPairs[$pKey])) {
                    continue;
                }

                $busyTeamIds[$hId] = true;
                $busyTeamIds[$aId] = true;
                $existingPairs[$pKey] = true;

                $forcedOutcome = $outcomesCycle[$pairCount % count($outcomesCycle)];
                $plan = generateManualSportOutcomePlan($sportSlug, $realDuration, $usedScores, $usedTimelines, $forcedOutcome);
                $tHome = (int)$plan['director_plan']['target_home'];
                $tAway = (int)$plan['director_plan']['target_away'];
                $odds = generateManualSportOdds($sportSlug, $plan['outcome'], $tHome, $tAway, $usedOdds);

                $pendingFixtures[] = [
                    'league_id' => $leagueId,
                    'sport_id' => $sportId,
                    'sport' => $sportSlug,
                    'duration' => $realDuration,
                    'home' => $home,
                    'away' => $away,
                    'plan' => $plan,
                    'odds' => $odds
                ];

                $pairCount++;
            }
        }

        // 4. Shuffle fixtures across sports and assign strictly increasing, unique kickoff timestamps
        shuffle($pendingFixtures);

        $isToday = ($range === 'today');
        $nowTs = time();
        if ($isToday) {
            $todayYmd = gmdate('Y-m-d');
            $endOfDay = strtotime($todayYmd . ' 23:45:00 UTC');

            // Find the latest scheduled match kickoff for today so new games are ADDED after existing games
            $unixExpr = (function_exists('isPgSQL') && isPgSQL($db))
                ? "COALESCE(EXTRACT(EPOCH FROM MAX(kickoff_at))::bigint, 0)"
                : "UNIX_TIMESTAMP(MAX(kickoff_at))";
            $latestSchedTs = (int)$db->query("SELECT {$unixExpr} FROM matches WHERE status = 'scheduled' AND DATE(kickoff_at) = '$todayYmd'")->fetchColumn();
            if ($latestSchedTs > $nowTs && $latestSchedTs < ($endOfDay - 15 * 60)) {
                $startTs = $latestSchedTs + (20 * 60);
            } else {
                $startTs = (int)(ceil(($nowTs + 20 * 60) / 300) * 300);
            }
            if ($startTs >= $endOfDay - (20 * 60)) {
                $startTs = strtotime('+1 day 09:00:00 UTC');
                $endOfDay = strtotime('+1 day 23:45:00 UTC');
            }
            $cursorTs = $startTs;

            $count = max(1, count($pendingFixtures));
            $availableSec = max(600, $endOfDay - $startTs);
            $stepSeconds = max(300, min(1800, (int)floor($availableSec / $count)));
        } else {
            // Find latest scheduled kickoff across next 2 days
            $unixExpr = (function_exists('isPgSQL') && isPgSQL($db))
                ? "COALESCE(EXTRACT(EPOCH FROM MAX(kickoff_at))::bigint, 0)"
                : "UNIX_TIMESTAMP(MAX(kickoff_at))";
            $latestSchedTs = (int)$db->query("SELECT {$unixExpr} FROM matches WHERE status = 'scheduled'")->fetchColumn();
            if ($latestSchedTs > $nowTs) {
                $cursorTs = $latestSchedTs + (30 * 60);
            } else {
                $cursorTs = (int)(ceil((time() + 60 * 60) / 300) * 300);
            }
            $stepChoices = [25, 30, 35, 40, 45, 50, 55];
        }

        $mIns = $db->prepare("
            INSERT INTO matches (
                league_id, sport_id, home_team_id, away_team_id, source,
                status, kickoff_at, duration_minutes, score_home, score_away,
                clock_minutes, period, result, is_featured, director_plan
            ) VALUES (
                ?, ?, ?, ?, 'manual',
                'scheduled', ?, ?, 0, 0,
                0, NULL, ?, 1, ?
            )
        ");

        $scheduledCount = 0;
        $scheduledDetails = [];
        $targetDatesMap = [];

        foreach ($pendingFixtures as $idx => $fx) {
            if ($idx > 0) {
                if ($isToday) {
                    $cursorTs += $stepSeconds;
                    if ($cursorTs > $endOfDay) {
                        $cursorTs = $endOfDay;
                    }
                } else {
                    $addMins = $stepChoices[array_rand($stepChoices)];
                    $cursorTs += ($addMins * 60);
                }
            }
            $kickoffAt = date('Y-m-d H:i:s', $cursorTs);
            $targetDatesMap[ substr($kickoffAt, 0, 10) ] = true;

            $hId = (int)$fx['home']['id'];
            $aId = (int)$fx['away']['id'];
            $plan = $fx['plan'];
            $odds = $fx['odds'];

            $mIns->execute([
                $fx['league_id'],
                $fx['sport_id'],
                $hId,
                $aId,
                $kickoffAt,
                $fx['duration'],
                $plan['outcome'],
                json_encode($plan['director_plan'])
            ]);
            $matchId = (int)$db->lastInsertId();
            $scheduledCount++;

            insertManualMatchMarkets($db, $matchId, $fx['sport'], $hId, $aId, $fx['home']['name'], $fx['away']['name'], $odds);

            $scheduledDetails[] = [
                'id' => $matchId,
                'sport' => $fx['sport'],
                'home' => $fx['home']['name'],
                'away' => $fx['away']['name'],
                'kickoff' => $kickoffAt,
                'outcome' => $plan['outcome'],
                'score' => $plan['director_plan']['target_home'] . '-' . $plan['director_plan']['target_away'],
                'odds' => ['1' => $odds['1'], 'X' => $odds['X'], '2' => $odds['2']],
                'goals' => $plan['director_plan']['goals']
            ];
        }

        $targetDates = array_keys($targetDatesMap);
        $periodLabel = $isToday ? "for today (" . gmdate('Y-m-d') . ")" : "across the next 2 days";
        echo json_encode([
            'ok' => true,
            'scheduled_matches' => $scheduledCount,
            'target_dates' => $targetDates,
            'details' => $scheduledDetails,
            'msg' => "$scheduledCount manual match" . ($scheduledCount === 1 ? '' : 'es') . " scheduled $periodLabel across all available sports (" . count($sportsToSchedule) . " sports) using teams from Team Management!"
        ]);
        break;

    case 'schedule_match':
        $homeId = (int)($postData['home_team_id'] ?? 0);
        $awayId = (int)($postData['away_team_id'] ?? 0);
        $homeName = trim($postData['home_name'] ?? '');
        $awayName = trim($postData['away_name'] ?? '');
        $sportId = (int)($postData['sport_id'] ?? 0);
        $sportSlug = trim($postData['sport'] ?? 'football');
        $source = in_array($postData['source'] ?? '', ['api', 'manual']) ? $postData['source'] : 'manual';
        $duration = !empty($postData['duration_minutes']) ? max(20, (int)$postData['duration_minutes']) : getSportRealDuration($sportSlug);

        if (!$sportId) {
            $stmt = $db->prepare("SELECT id FROM sports WHERE slug = ? LIMIT 1");
            $stmt->execute([$sportSlug]);
            $sportId = (int)$stmt->fetchColumn();
            if (!$sportId) $sportId = 1;
        }

        if ($source === 'manual') {
            if (!$homeId && !empty($homeName)) {
                $stmt = $db->prepare("SELECT id FROM teams WHERE name = ? AND source = 'manual' LIMIT 1");
                $stmt->execute([$homeName]);
                $homeId = (int)$stmt->fetchColumn();
                if (!$homeId) {
                    $abbr = strtoupper(substr(preg_replace('/[^a-zA-Z]/', '', $homeName), 0, 3));
                    $db->prepare("INSERT INTO teams (sport_id, name, abbreviation, primary_color, text_color, source) VALUES (?, ?, ?, '#0ab646', '#ffffff', 'manual')")
                       ->execute([$sportId, $homeName, $abbr]);
                    $homeId = (int)$db->lastInsertId();
                }
            }
            if (!$awayId && !empty($awayName)) {
                $stmt = $db->prepare("SELECT id FROM teams WHERE name = ? AND source = 'manual' LIMIT 1");
                $stmt->execute([$awayName]);
                $awayId = (int)$stmt->fetchColumn();
                if (!$awayId) {
                    $abbr = strtoupper(substr(preg_replace('/[^a-zA-Z]/', '', $awayName), 0, 3));
                    $db->prepare("INSERT INTO teams (sport_id, name, abbreviation, primary_color, text_color, source) VALUES (?, ?, ?, '#ef6a12', '#ffffff', 'manual')")
                       ->execute([$sportId, $awayName, $abbr]);
                    $awayId = (int)$db->lastInsertId();
                }
            }
        }

        $leagueId = (int)($postData['league_id'] ?? 0);
        $leagueName = trim($postData['league_name'] ?? '');
        if ($source === 'manual' && $sportSlug === 'football' && (empty($leagueName) || $leagueName === 'Global League' || $leagueName === 'Football League')) {
            $leagueName = 'Friendly';
        }
        if (!$leagueId) {
            if (!empty($leagueName)) {
                $stmt = $db->prepare("SELECT id FROM leagues WHERE name = ? LIMIT 1");
                $stmt->execute([$leagueName]);
                $leagueId = (int)$stmt->fetchColumn();
            }
            if (!$leagueId) {
                $defaultLeague = ($source === 'manual' && $sportSlug === 'football') ? 'Friendly' : 'Global League';
                $db->prepare("INSERT INTO leagues (sport_id, name, country) VALUES (?, ?, 'Global')")
                   ->execute([$sportId, !empty($leagueName) ? $leagueName : $defaultLeague]);
                $leagueId = (int)$db->lastInsertId();
            }
        }

        $status = $postData['status'] ?? 'scheduled';
        $kickoff = $postData['kickoff_at'] ?? date('Y-m-d H:i:s');
        $oddsHome = (float)($postData['odds_home'] ?? 2.00);
        $oddsDraw = (float)($postData['odds_draw'] ?? 3.20);
        $oddsAway = (float)($postData['odds_away'] ?? 3.50);

        if ($status === 'scheduled') {
            $kickTs = strtotime($kickoff);
            if (!$kickTs || $kickTs <= (time() + 60)) {
                // If client submitted time is in the past due to browser timezone differences, ensure future kickoff
                $kickoff = date('Y-m-d H:i:s', time() + 3600);
            }
        }

        $clockMins = ($status === 'scheduled') ? 0 : 1;

        if ($source === 'api') {
            if (empty($homeName) || empty($awayName) || strcasecmp($homeName, $awayName) === 0) {
                echo json_encode(['ok' => false, 'msg' => 'Please provide distinct home and away team names.']);
                exit;
            }
            $mStmt = $db->prepare("
                INSERT INTO matches (league_id, sport_id, home_team_id, away_team_id, api_home_name, api_away_name, source, status, kickoff_at, duration_minutes, score_home, score_away, clock_minutes, is_featured)
                VALUES (?, ?, NULL, NULL, ?, ?, 'api', ?, ?, ?, 0, 0, ?, 1)
            ");
            $mStmt->execute([$leagueId, $sportId, $homeName, $awayName, $status, $kickoff, $duration, $clockMins]);
            $newMatchId = (int)$db->lastInsertId();

            $oddsPayload = [
                '1' => $oddsHome,
                'X' => ($oddsDraw > 0 ? $oddsDraw : 3.20),
                '2' => $oddsAway
            ];
            insertManualMatchMarkets($db, $newMatchId, $sportSlug, null, null, $homeName, $awayName, $oddsPayload);

            echo json_encode(['ok' => true, 'match_id' => $newMatchId, 'msg' => "API match $homeName vs $awayName scheduled successfully!"]);
            break;
        } else {
            if (!$homeId || !$awayId || $homeId === $awayId) {
                echo json_encode(['ok' => false, 'msg' => 'Please select distinct home and away teams.']);
                exit;
            }
            $is2Way = in_array($sportSlug, ['basketball', 'baseball', 'tennis', 'volleyball', 'esports', 'formula-1'], true);
            $outcome = ($oddsHome < $oddsAway) ? 'home' : (($oddsAway < $oddsHome) ? 'away' : 'draw');
            if ($is2Way && $outcome === 'draw') $outcome = 'home';
            $usedScores = [];
            $usedTimelines = [];
            $plan = generateManualSportOutcomePlan($sportSlug, $duration, $usedScores, $usedTimelines, $outcome);
            $directorPlanJson = json_encode($plan['director_plan']);

            $mStmt = $db->prepare("
                INSERT INTO matches (league_id, sport_id, home_team_id, away_team_id, source, status, kickoff_at, duration_minutes, score_home, score_away, clock_minutes, period, result, is_featured, director_plan)
                VALUES (?, ?, ?, ?, 'manual', ?, ?, ?, 0, 0, ?, NULL, ?, 1, ?)
            ");
            $mStmt->execute([$leagueId, $sportId, $homeId, $awayId, $status, $kickoff, $duration, $clockMins, $plan['outcome'], $directorPlanJson]);
            $newMatchId = (int)$db->lastInsertId();
            $homeName = $db->query("SELECT name FROM teams WHERE id = $homeId")->fetchColumn();
            $awayName = $db->query("SELECT name FROM teams WHERE id = $awayId")->fetchColumn();

            $oddsPayload = [
                '1' => $oddsHome,
                'X' => $is2Way ? null : ($oddsDraw > 0 ? $oddsDraw : null),
                '2' => $oddsAway
            ];
            insertManualMatchMarkets($db, $newMatchId, $sportSlug, $homeId, $awayId, $homeName, $awayName, $oddsPayload);

            echo json_encode(['ok' => true, 'match_id' => $newMatchId, 'msg' => "Custom match $homeName vs $awayName scheduled successfully!"]);
            break;
        }

    case 'update_match':
        $rawId = $postData['match_id'] ?? 0;
        $matchId = (int)preg_replace('/[^0-9]/', '', (string)$rawId);
        $scoreHome = isset($postData['score_home']) ? (int)$postData['score_home'] : null;
        $scoreAway = isset($postData['score_away']) ? (int)$postData['score_away'] : null;
        $clock = isset($postData['clock']) ? (int)$postData['clock'] : null;
        $status = $postData['status'] ?? null;
        $period = $postData['period'] ?? null;

        if (!$matchId) {
            echo json_encode(['ok' => false, 'msg' => 'Match ID required.']);
            exit;
        }

        $updates = [];
        $params = [];
        if ($scoreHome !== null) { $updates[] = "score_home = ?"; $params[] = $scoreHome; }
        if ($scoreAway !== null) { $updates[] = "score_away = ?"; $params[] = $scoreAway; }
        if ($clock !== null) {
            $updates[] = "clock_minutes = ?";
            $params[] = $clock;
            if (!isset($postData['kickoff_at'])) {
                $updates[] = (function_exists('isPgSQL') && isPgSQL($db))
                    ? "kickoff_at = (NOW() - (? * INTERVAL '1 minute'))"
                    : "kickoff_at = DATE_SUB(NOW(), INTERVAL ? MINUTE)";
                $params[] = $clock;
            }
        }
        if ($status !== null) {
            $updates[] = "status = ?";
            $params[] = $status;
            if ($status === 'live' && $clock === null && !isset($postData['kickoff_at'])) {
                $updates[] = (function_exists('isPgSQL') && isPgSQL($db))
                    ? "kickoff_at = (NOW() - INTERVAL '1 minute')"
                    : "kickoff_at = DATE_SUB(NOW(), INTERVAL 1 MINUTE)";
                $updates[] = "clock_minutes = 1";
            }
        }
        if ($period !== null) { $updates[] = "period = ?"; $params[] = $period; }
        if (isset($postData['duration_minutes'])) { $updates[] = "duration_minutes = ?"; $params[] = max(20, (int)$postData['duration_minutes']); }
        if (isset($postData['kickoff_at'])) { $updates[] = "kickoff_at = ?"; $params[] = $postData['kickoff_at']; }

        if (isset($postData['director_plan'])) {
            $updates[] = "director_plan = ?";
            $params[] = is_array($postData['director_plan']) ? json_encode($postData['director_plan']) : $postData['director_plan'];
        }

        if (!empty($updates)) {
            $params[] = $matchId;
            $sql = "UPDATE matches SET " . implode(", ", $updates) . " WHERE id = ?";
            $db->prepare($sql)->execute($params);
        }

        if ($status === 'finished') {
            settleFinishedMatchBets($db, $matchId);
        } else {
            updateLiveMatchesMovingOdds($db);
        }

        echo json_encode(['ok' => true]);
        break;

    case 'settle_match':
    case 'finish_match':
        $rawId = $postData['match_id'] ?? ($_GET['match_id'] ?? 0);
        $matchId = (int)preg_replace('/[^0-9]/', '', (string)$rawId);
        if (!$matchId) {
            echo json_encode(['ok' => false, 'msg' => 'Valid Match ID required']);
            exit;
        }
        $summary = settleFinishedMatchBets($db, $matchId);
        echo json_encode($summary);
        break;

    case 'update_odds':
        $rawId = $postData['match_id'] ?? 0;
        $matchId = (int)preg_replace('/[^0-9]/', '', (string)$rawId);
        $oH = (float)($postData['odds_home'] ?? 0);
        $oD = (float)($postData['odds_draw'] ?? 0);
        $oA = (float)($postData['odds_away'] ?? 0);

        if ($matchId > 0) {
            if ($oH > 0) $db->prepare("UPDATE markets SET odds = ? WHERE match_id = ? AND market_type = '1x2' AND selection_key = '1'")->execute([$oH, $matchId]);
            if ($oD > 0) $db->prepare("UPDATE markets SET odds = ? WHERE match_id = ? AND market_type = '1x2' AND selection_key = 'X'")->execute([$oD, $matchId]);
            if ($oA > 0) $db->prepare("UPDATE markets SET odds = ? WHERE match_id = ? AND market_type = '1x2' AND selection_key = '2'")->execute([$oA, $matchId]);
        }
        echo json_encode(['ok' => true]);
        break;

    case 'delete_match':
        $rawId = $postData['match_id'] ?? 0;
        $matchId = (int)preg_replace('/[^0-9]/', '', (string)$rawId);
        if ($matchId > 0) {
            try {
                $db->prepare("DELETE FROM bet_slip_legs WHERE match_id = ?")->execute([$matchId]);
                $db->prepare("DELETE FROM booking_code_legs WHERE match_id = ?")->execute([$matchId]);
                $db->prepare("DELETE FROM markets WHERE match_id = ?")->execute([$matchId]);
                $db->prepare("DELETE FROM matches WHERE id = ?")->execute([$matchId]);
            } catch (Exception $e) {
                // If referenced by other foreign key, cancel and hide from active list
                $db->prepare("UPDATE matches SET status = 'cancelled' WHERE id = ?")->execute([$matchId]);
            }
        }
        echo json_encode(['ok' => true]);
        break;

    case 'bulk_delete_matches':
        $deleteAll = !empty($postData['delete_all']);
        $rawIds = $postData['match_ids'] ?? [];
        $sourceFilter = strtolower(trim((string)($postData['source'] ?? 'all')));
        $sportFilter = strtolower(trim((string)($postData['sport'] ?? 'all')));
        $idsToDelete = [];

        if ($deleteAll) {
            $sql = "SELECT m.id FROM matches m LEFT JOIN sports s ON s.id = m.sport_id WHERE m.status IN ('scheduled', 'upcoming')";
            $params = [];
            if ($sourceFilter === 'manual' || $sourceFilter === 'api') {
                $sql .= " AND m.source = ?";
                $params[] = $sourceFilter;
            }
            if ($sportFilter !== '' && $sportFilter !== 'all') {
                $sql .= " AND s.slug = ?";
                $params[] = $sportFilter;
            }
            $st = $db->prepare($sql);
            $st->execute($params);
            $idsToDelete = array_map('intval', $st->fetchAll(PDO::FETCH_COLUMN));
        } elseif (is_array($rawIds)) {
            foreach ($rawIds as $rid) {
                $cleanId = (int)preg_replace('/[^0-9]/', '', (string)$rid);
                if ($cleanId > 0) {
                    $idsToDelete[] = $cleanId;
                }
            }
            $idsToDelete = array_values(array_unique($idsToDelete));
        }

        $deletedCount = 0;
        if (!empty($idsToDelete)) {
            $placeholders = implode(',', array_fill(0, count($idsToDelete), '?'));
            try {
                $db->prepare("DELETE FROM bet_slip_legs WHERE match_id IN ($placeholders)")->execute($idsToDelete);
                $db->prepare("DELETE FROM booking_code_legs WHERE match_id IN ($placeholders)")->execute($idsToDelete);
                $db->prepare("DELETE FROM markets WHERE match_id IN ($placeholders)")->execute($idsToDelete);
                $delStmt = $db->prepare("DELETE FROM matches WHERE id IN ($placeholders)");
                $delStmt->execute($idsToDelete);
                $deletedCount = $delStmt->rowCount();
            } catch (Exception $e) {
                // Fallback per-row deletion/cancellation if any match has active references
                foreach ($idsToDelete as $mid) {
                    try {
                        $db->prepare("DELETE FROM bet_slip_legs WHERE match_id = ?")->execute([$mid]);
                        $db->prepare("DELETE FROM booking_code_legs WHERE match_id = ?")->execute([$mid]);
                        $db->prepare("DELETE FROM markets WHERE match_id = ?")->execute([$mid]);
                        $db->prepare("DELETE FROM matches WHERE id = ?")->execute([$mid]);
                        $deletedCount++;
                    } catch (Exception $innerE) {
                        $db->prepare("UPDATE matches SET status = 'cancelled' WHERE id = ?")->execute([$mid]);
                        $deletedCount++;
                    }
                }
            }
        }
        echo json_encode([
            'ok' => true,
            'deleted' => $deletedCount,
            'msg' => "Deleted {$deletedCount} scheduled match(es) from the database."
        ]);
        break;

    case 'save_director_plan':
        $rawId = $postData['match_id'] ?? 0;
        $matchId = (int)preg_replace('/[^0-9]/', '', (string)$rawId);
        $goals = $postData['goals'] ?? [];
        $targetHome = isset($postData['target_home']) ? (int)$postData['target_home'] : null;
        $targetAway = isset($postData['target_away']) ? (int)$postData['target_away'] : null;

        if (!$matchId) {
            echo json_encode(['ok' => false, 'msg' => 'Match ID required.']);
            exit;
        }

        usort($goals, function($a, $b) {
            return ($a['minute'] ?? 0) - ($b['minute'] ?? 0);
        });

        $homeCount = 0;
        $awayCount = 0;
        foreach ($goals as $g) {
            if (($g['team'] ?? '') === 'home') $homeCount++;
            else $awayCount++;
        }
        $outcome = $homeCount > $awayCount ? 'home' : ($awayCount > $homeCount ? 'away' : 'draw');

        $mRow = $db->query("SELECT status, clock_minutes FROM matches WHERE id = $matchId")->fetch(PDO::FETCH_ASSOC);
        $mStatus = $mRow['status'] ?? 'scheduled';
        $curClock = ($mStatus === 'scheduled') ? 0 : (int)($mRow['clock_minutes'] ?? 0);

        $stagedHome = 0;
        $stagedAway = 0;
        foreach ($goals as &$g) {
            $gMin = (int)($g['minute'] ?? 0);
            $gTeam = ($g['team'] ?? '') === 'away' ? 'away' : 'home';
            if ($curClock > 0 && $gMin <= $curClock) {
                $g['triggered'] = true;
                if ($gTeam === 'home') $stagedHome++; else $stagedAway++;
            } else {
                $g['triggered'] = false;
            }
        }
        unset($g);

        if ($mStatus === 'finished') {
            $stagedHome = $targetHome !== null ? $targetHome : $homeCount;
            $stagedAway = $targetAway !== null ? $targetAway : $awayCount;
        }

        $planData = [
            'goals' => $goals,
            'target_home' => $targetHome !== null ? $targetHome : $homeCount,
            'target_away' => $targetAway !== null ? $targetAway : $awayCount,
            'outcome' => $outcome,
            'total_goals' => count($goals)
        ];
        $planJson = json_encode($planData);

        $db->prepare("UPDATE matches SET director_plan = ?, result = ?, score_home = ?, score_away = ? WHERE id = ?")
           ->execute([$planJson, $outcome, $stagedHome, $stagedAway, $matchId]);

        echo json_encode(['ok' => true, 'director_plan' => $planData]);
        break;

    case 'delete_team':
        $teamIds = $postData['team_ids'] ?? [];
        $teamNames = $postData['team_names'] ?? [];
        if (!empty($teamIds) && is_array($teamIds)) {
            $cleanIds = array_filter(array_map('intval', $teamIds));
            if (!empty($cleanIds)) {
                $in = implode(',', array_fill(0, count($cleanIds), '?'));
                $db->prepare("UPDATE teams SET is_active = 0 WHERE id IN ($in)")->execute(array_values($cleanIds));
            }
        }
        if (!empty($teamNames) && is_array($teamNames)) {
            $cleanNames = array_filter(array_map('trim', $teamNames));
            if (!empty($cleanNames)) {
                $inN = implode(',', array_fill(0, count($cleanNames), '?'));
                $db->prepare("UPDATE teams SET is_active = 0 WHERE name IN ($inN)")->execute(array_values($cleanNames));
            }
        }
        $teamId = (int)($postData['team_id'] ?? 0);
        $teamName = trim($postData['team_name'] ?? '');
        if ($teamId > 0) {
            $db->prepare("UPDATE teams SET is_active = 0 WHERE id = ?")->execute([$teamId]);
        } elseif (!empty($teamName)) {
            $db->prepare("UPDATE teams SET is_active = 0 WHERE name = ?")->execute([$teamName]);
        }
        echo json_encode(['ok' => true]);
        break;

    case 'live_pulse':
    case 'list':
    default:
        // 1. Scheduled simulated matches always have default score 0-0 and clock 0 (only update rows that need resetting; never touch API matches)
        $db->query("UPDATE matches SET score_home = 0, score_away = 0, clock_minutes = 0 WHERE status = 'scheduled' AND (source IS NULL OR source != 'api') AND (score_home != 0 OR score_away != 0 OR clock_minutes != 0)");

        // 2. Auto-transition scheduled matches to live when kickoff time arrives (ONLY for simulated non-api matches)
        $db->query("UPDATE matches SET status = 'live', clock_minutes = 1 WHERE status = 'scheduled' AND (source IS NULL OR source != 'api') AND kickoff_at <= NOW()");

        // 3. Server-side synchronization: align clock_minutes with elapsed time since kickoff (ONLY for simulated non-api matches)
        $elapsedExpr = (function_exists('isPgSQL') && isPgSQL($db))
            ? "FLOOR(EXTRACT(EPOCH FROM (NOW() - kickoff_at)) / 60)::int"
            : "TIMESTAMPDIFF(MINUTE, kickoff_at, NOW())";
        $db->query("
            UPDATE matches 
            SET clock_minutes = GREATEST(1, LEAST(duration_minutes, {$elapsedExpr}))
            WHERE status = 'live' AND (source IS NULL OR source != 'api') AND kickoff_at <= NOW()
        ");

        // 4. Deterministic Staged Director Goals evaluation (ONLY for simulated non-api live matches)
        $dirMatches = $db->query("SELECT id, status, score_home, score_away, clock_minutes, duration_minutes, director_plan FROM matches WHERE status = 'live' AND (source IS NULL OR source != 'api') AND director_plan IS NOT NULL AND director_plan != ''")->fetchAll(PDO::FETCH_ASSOC);
        foreach ($dirMatches as $dm) {
            $plan = json_decode($dm['director_plan'], true);
            if (is_array($plan)) {
                $curClock = (int)$dm['clock_minutes'];
                $dur = max(20, (int)($dm['duration_minutes'] ?: 90));
                $stagedHome = 0;
                $stagedAway = 0;
                $planChanged = false;

                if (!empty($plan['goals']) && is_array($plan['goals'])) {
                    foreach ($plan['goals'] as &$stg) {
                        $min = (int)($stg['minute'] ?? 0);
                        $pts = max(1, (int)($stg['points'] ?? 1));
                        $team = ($stg['team'] ?? '') === 'away' ? 'away' : 'home';
                        $shouldTrigger = ($curClock > 0 && $min <= $curClock);
                        if (($stg['triggered'] ?? false) !== $shouldTrigger) {
                            $stg['triggered'] = $shouldTrigger;
                            $planChanged = true;
                        }
                        if ($shouldTrigger) {
                            if ($team === 'home') $stagedHome += $pts;
                            else $stagedAway += $pts;
                        }
                    }
                    unset($stg);
                }

                if ($curClock >= $dur) {
                    $stagedHome = isset($plan['target_home']) ? (int)$plan['target_home'] : $stagedHome;
                    $stagedAway = isset($plan['target_away']) ? (int)$plan['target_away'] : $stagedAway;
                }

                if ($planChanged || (int)$dm['score_home'] !== $stagedHome || (int)$dm['score_away'] !== $stagedAway) {
                    $db->prepare("UPDATE matches SET score_home = ?, score_away = ?, director_plan = ? WHERE id = ?")
                       ->execute([$stagedHome, $stagedAway, json_encode($plan), $dm['id']]);
                }
            }
        }

        // 4a. Auto-finish matches that have reached full time and settle all user bets (ONLY for simulated non-api matches)
        $durCutoffExpr = (function_exists('isPgSQL') && isPgSQL($db))
            ? "(NOW() - (duration_minutes * INTERVAL '1 minute'))"
            : "DATE_SUB(NOW(), INTERVAL duration_minutes MINUTE)";
        $endedMatches = $db->query("
            SELECT id, score_home, score_away, duration_minutes, director_plan 
            FROM matches 
            WHERE status = 'live' 
              AND (source IS NULL OR source != 'api')
              AND (kickoff_at <= {$durCutoffExpr} OR clock_minutes >= duration_minutes)
        ")->fetchAll(PDO::FETCH_ASSOC);

        foreach ($endedMatches as $em) {
            settleFinishedMatchBets($db, (int)$em['id']);
        }

        // 4b. Real-Time API-Sports Live Goal & Score Sync (Only during background live pulse or manual trigger; never blocks initial page load)
        if ($action === 'live_pulse' || $action === 'trigger_live_sync') {
            try {
                syncLiveApiFootballScores($db);
            } catch (Exception $eApi) {
                // Never disrupt pulse on external network blip
            }
        }

        // 5. Dynamic in-play odds recalculation and locking for all live matches based on goals and remaining time
        updateLiveMatchesMovingOdds($db);

        $sportSlug = $_GET['sport'] ?? 'all';
        $status = $_GET['status'] ?? 'all';

        // 1. Fetch all manual teams dictionary
        $tRows = $db->query("SELECT name, abbreviation, primary_color, text_color, logo_url FROM teams WHERE is_active = 1 AND source = 'manual'")->fetchAll();
        $teamDict = [];
        foreach ($tRows as $tr) {
            $teamDict[$tr['name']] = [$tr['abbreviation'], $tr['primary_color'], $tr['text_color'], null, $tr['logo_url'] ?? null];
        }

        // 2. Query matches (LEFT JOIN teams so API matches do not require rows in teams)
        $asAlias = (function_exists('isPgSQL') && isPgSQL($db)) ? '"as"' : '`as`';
        $query = "
            SELECT 
                m.id, m.status, m.match_status, m.kickoff_at, m.duration_minutes, m.score_home AS hs, m.score_away AS {$asAlias}, 
                m.clock_minutes AS clock, m.api_elapsed, m.is_odds_locked, m.is_cashout_locked, m.last_api_sync_at,
                m.api_fixture_id, m.period AS per, m.source, m.director_plan, m.result,
                s.slug AS sport, s.name AS sport_name,
                COALESCE(l.name, 'Football League') AS league,
                COALESCE(ht.name, m.api_home_name, 'Home Team') AS home,
                COALESCE(ht.abbreviation, UPPER(SUBSTRING(COALESCE(m.api_home_name, 'HOM'), 1, 3))) AS home_abbr,
                COALESCE(ht.primary_color, '#0ab646') AS home_color,
                COALESCE(ht.text_color, '#ffffff') AS home_text,
                COALESCE(ht.logo_url, m.api_home_logo) AS home_logo,
                COALESCE(at.name, m.api_away_name, 'Away Team') AS away,
                COALESCE(at.abbreviation, UPPER(SUBSTRING(COALESCE(m.api_away_name, 'AWY'), 1, 3))) AS away_abbr,
                COALESCE(at.primary_color, '#ef6a12') AS away_color,
                COALESCE(at.text_color, '#ffffff') AS away_text,
                COALESCE(at.logo_url, m.api_away_logo) AS away_logo
            FROM matches m
            JOIN sports s ON s.id = m.sport_id
            LEFT JOIN leagues l ON l.id = m.league_id
            LEFT JOIN teams ht ON ht.id = m.home_team_id
            LEFT JOIN teams at ON at.id = m.away_team_id
            WHERE 1=1
        ";
        $params = [];

        if ($sportSlug !== 'all') {
            $query .= " AND s.slug = ?";
            $params[] = $sportSlug;
        }
        if ($status !== 'all') {
            $query .= " AND m.status = ?";
            $params[] = $status;
        } else {
            // Exclude stale finished matches older than 2 hours so scheduled, upcoming & live matches load instantaneously
            $staleExpr = (function_exists('isPgSQL') && isPgSQL($db))
                ? "(NOW() - INTERVAL '2 hours')"
                : "DATE_SUB(NOW(), INTERVAL 2 HOUR)";
            $query .= " AND (m.status IN ('live', 'scheduled', 'upcoming') OR m.kickoff_at >= {$staleExpr})";
        }

        $query .= " ORDER BY CASE m.status WHEN 'live' THEN 1 WHEN 'scheduled' THEN 2 WHEN 'finished' THEN 3 ELSE 4 END, m.kickoff_at ASC, m.id ASC";

        $stmt = $db->prepare($query);
        $stmt->execute($params);
        $matches = $stmt->fetchAll();

        $matchIds = array_column($matches, 'id');
        $marketsByMatch = [];
        if (!empty($matchIds)) {
            $inClause = implode(',', array_map('intval', $matchIds));
            $mktsStmt = $db->query("
                SELECT match_id, id, market_type, market_label, selection_key, selection_label, pick_text, odds
                FROM markets
                WHERE match_id IN ($inClause) AND is_active = 1
                ORDER BY id ASC
            ");
            if ($mktsStmt) {
                while ($r = $mktsStmt->fetch(PDO::FETCH_ASSOC)) {
                    $marketsByMatch[(int)$r['match_id']][] = $r;
                }
            }
        }

        // 3. Attach formatted odds arrays for every match
        foreach ($matches as &$m) {
            $m['id'] = (int)$m['id'];
            $m['duration_minutes'] = max(20, (int)($m['duration_minutes'] ?: getSportRealDuration($m['sport'] ?? 'football')));
            $m['hs'] = is_numeric($m['hs']) ? (int)$m['hs'] : $m['hs'];
            $m['as'] = is_numeric($m['as']) ? (int)$m['as'] : $m['as'];
            $m['clock'] = $m['clock'] !== null ? (int)$m['clock'] : null;
            $m['api_elapsed'] = (int)($m['api_elapsed'] ?? ($m['clock'] ?? 0));
            $m['is_odds_locked'] = (bool)($m['is_odds_locked'] ?? 0);
            $m['is_cashout_locked'] = (bool)($m['is_cashout_locked'] ?? 0);
            $m['is_api_fixture'] = (!empty($m['api_fixture_id']) && $m['source'] === 'api');
            $m['last_sync_timestamp'] = !empty($m['last_api_sync_at']) ? strtotime($m['last_api_sync_at']) : time();
            $kTs = strtotime($m['kickoff_at'] . ' UTC');
            $m['kickoff_ts'] = $kTs * 1000;
            $m['kickoff_iso'] = gmdate('Y-m-d\TH:i:s\Z', $kTs);
            $m['kickoff_ghana'] = gmdate('H:i', $kTs) . ' GMT';
            $m['kickoff_ghana_full'] = gmdate('D, d M H:i', $kTs) . ' GMT';
            $m['director_plan'] = !empty($m['director_plan']) ? json_decode($m['director_plan'], true) : null;

            $goalTimes = [];
            if (!empty($m['director_plan']['goals']) && is_array($m['director_plan']['goals'])) {
                $curC = ($m['status'] === 'scheduled') ? 0 : (int)($m['clock'] ?? 0);
                if ($m['status'] === 'finished') $curC = 999;
                foreach ($m['director_plan']['goals'] as $g) {
                    $gMin = (int)($g['minute'] ?? 0);
                    if ($curC >= $gMin) {
                        $goalTimes[] = [
                            'minute' => $gMin,
                            'team' => $g['team'] ?? 'home'
                        ];
                    }
                }
            }
            $m['goal_times'] = $goalTimes;

            $diff = (int)$m['hs'] - (int)$m['as'];
            $clk = (int)($m['clock'] ?? 0);
            $dur = (int)$m['duration_minutes'];
            $m['odds_locked'] = ($m['is_odds_locked'] || ($m['status'] === 'finished') || ($m['status'] === 'live' && (($clk >= ($dur - 2)) || ($clk >= ($dur - 5) && abs($diff) >= 2))));

            // Fetch markets from preloaded map (O(1) memory lookup)
            $rawMarkets = $marketsByMatch[$m['id']] ?? [];

            // Structure odds for 1X2, Over/Under, BTTS, Asian Handicap
            $o1x2 = [];
            $ou = [];
            $btts = [];
            $ah = [];
            $tot = [];

            foreach ($rawMarkets as $r) {
                $oddsVal = (float)$r['odds'];
                switch ($r['market_type']) {
                    case '1x2':
                        if ($r['selection_key'] === '1') $o1x2[0] = $oddsVal;
                        elseif ($r['selection_key'] === 'X') $o1x2[1] = $oddsVal;
                        elseif ($r['selection_key'] === '2') {
                            if (isset($o1x2[1])) {
                                $o1x2[2] = $oddsVal;
                            } else {
                                $o1x2[1] = $oddsVal; // 2-way for tennis/basketball
                            }
                        }
                        break;
                    case 'ou':
                        if (strpos($r['selection_key'], 'O') !== false) $ou[0] = $oddsVal;
                        elseif (strpos($r['selection_key'], 'U') !== false) $ou[1] = $oddsVal;
                        break;
                    case 'btts':
                        if ($r['selection_key'] === 'Yes') $btts[0] = $oddsVal;
                        elseif ($r['selection_key'] === 'No') $btts[1] = $oddsVal;
                        break;
                    case 'ah':
                        if (strpos($r['selection_key'], '1') !== false) $ah[0] = $oddsVal;
                        elseif (strpos($r['selection_key'], '2') !== false) $ah[1] = $oddsVal;
                        break;
                    case 'tot':
                        if ($r['selection_key'] === 'Over') $tot[0] = $oddsVal;
                        elseif ($r['selection_key'] === 'Under') $tot[1] = $oddsVal;
                        break;
                }
            }

            // Defaults if empty
            if (empty($o1x2)) {
                $o1x2 = ($m['sport'] === 'football') ? [2.10, 3.20, 3.10] : [1.90, 1.90];
            }
            ksort($o1x2);
            $m['o'] = array_values($o1x2);

            if (!empty($ou)) {
                ksort($ou);
                $m['ou'] = array_values($ou);
            }
            if (!empty($btts)) {
                ksort($btts);
                $m['btts'] = array_values($btts);
            }
            if (!empty($ah)) {
                ksort($ah);
                $m['ah'] = array_values($ah);
            }
            if (!empty($tot)) {
                ksort($tot);
                $m['tt'] = array_values($tot);
            }

            $m['markets_detail'] = $rawMarkets;
        }

        // 4. Query live match counts grouped by sport from the database
        $cntStmt = $db->query("
            SELECT s.slug, COUNT(m.id) as cnt
            FROM sports s
            LEFT JOIN matches m ON m.sport_id = s.id AND m.status IN ('live', 'scheduled')
            GROUP BY s.id, s.slug
        ");
        $sportCounts = [];
        $totalMatches = 0;
        foreach ($cntStmt->fetchAll() as $cRow) {
            $cnt = (int)$cRow['cnt'];
            $sportCounts[$cRow['slug']] = $cnt;
            $totalMatches += $cnt;
        }
        $sportCounts['all'] = $totalMatches;

        if (session_status() === PHP_SESSION_NONE) session_start();
        $userBal = null;
        $userEmail = $_SESSION['user_email'] ?? null;
        if ($userEmail) {
            $userBal = (float)$db->query("SELECT balance FROM users WHERE email = '$userEmail'")->fetchColumn();
        }

        echo json_encode([
            'ok' => true,
            'teams' => $teamDict,
            'matches' => $matches,
            'sport_counts' => $sportCounts,
            'server_time' => gmdate('Y-m-d H:i:s'),
            'server_ts' => time() * 1000,
            'user_balance' => $userBal
        ]);
        break;
}
