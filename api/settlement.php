<?php
// api/settlement.php
// Automated Match and Bet Settlement Engine

require_once __DIR__ . '/../config/database.php';

/**
 * Settles all pending bets for a finished match and credits user wallets.
 * 
 * @param PDO $db
 * @param int $matchId
 * @return array Summary of settlement (settled_legs, settled_slips, total_payouts)
 */
function settleFinishedMatchBets($db, $matchId) {
    $matchId = (int)$matchId;

    // 1. Fetch match details
    $mStmt = $db->prepare("
        SELECT id, source, status, score_home, score_away, duration_minutes, director_plan, result
        FROM matches 
        WHERE id = ? 
        LIMIT 1
    ");
    $mStmt->execute([$matchId]);
    $m = $mStmt->fetch(PDO::FETCH_ASSOC);

    if (!$m) {
        return ['ok' => false, 'msg' => 'Match not found'];
    }

    $isApiMatch = (($m['source'] ?? '') === 'api');
    $hs = (int)$m['score_home'];
    $as = (int)$m['score_away'];

    // If director plan target scores exist, ensure final score matches target (ONLY for simulated non-api matches)
    if (!$isApiMatch && !empty($m['director_plan'])) {
        $plan = json_decode($m['director_plan'], true);
        if (isset($plan['target_home'])) $hs = (int)$plan['target_home'];
        if (isset($plan['target_away'])) $as = (int)$plan['target_away'];
    }

    // Determine 1X2 result
    $result = $m['result'];
    if (!$result) {
        if ($hs > $as) $result = 'home';
        elseif ($as > $hs) $result = 'away';
        else $result = 'draw';
    }

    // Lock match status and result
    $dur = max(20, (int)$m['duration_minutes']);
    if ($isApiMatch) {
        $db->prepare("
            UPDATE matches 
            SET status = 'finished', match_status = 'FT', result = ?
            WHERE id = ?
        ")->execute([$result, $matchId]);
    } else {
        $db->prepare("
            UPDATE matches 
            SET status = 'finished', clock_minutes = ?, score_home = ?, score_away = ?, result = ?
            WHERE id = ?
        ")->execute([$dur, $hs, $as, $result, $matchId]);
    }

    // Deactivate in-play markets for finished match
    $db->prepare("UPDATE markets SET is_active = 0 WHERE match_id = ?")->execute([$matchId]);

    // 2. Fetch pending legs for this match
    $legsStmt = $db->prepare("
        SELECT bsl.id, bsl.slip_id, bsl.market_label, bsl.selection_key, bsl.pick_text, bsl.home_team, bsl.away_team
        FROM bet_slip_legs bsl
        JOIN bet_slips bs ON bs.id = bsl.slip_id
        WHERE bsl.match_id = ? AND bsl.result = 'pending' AND bs.status = 'pending'
    ");
    $legsStmt->execute([$matchId]);
    $pendingLegs = $legsStmt->fetchAll(PDO::FETCH_ASSOC);

    $affectedSlips = [];
    $settledLegsCount = 0;

    foreach ($pendingLegs as $leg) {
        $legId = (int)$leg['id'];
        $slipId = (int)$leg['slip_id'];
        $affectedSlips[$slipId] = true;

        $mkt = strtolower(trim($leg['market_label'] ?? ''));
        $key = trim($leg['selection_key'] ?? '');
        $keyParts = explode(':', $key);
        $pickKey = end($keyParts);
        $pickText = strtolower(trim($leg['pick_text'] ?? ''));

        $won = false;

        // 1X2 / Match Result / Match Winner
        if (strpos($mkt, '1x2') !== false || strpos($mkt, 'result') !== false || strpos($mkt, 'winner') !== false) {
            if ($pickKey === '1' || $pickText === strtolower($leg['home_team'])) {
                $won = ($result === 'home');
            } elseif ($pickKey === '2' || $pickText === strtolower($leg['away_team'])) {
                $won = ($result === 'away');
            } elseif (in_array(strtoupper($pickKey), ['X', 'DRAW']) || strpos($pickText, 'draw') !== false) {
                $won = ($result === 'draw');
            }
        }
        // Double Chance
        elseif (strpos($mkt, 'double chance') !== false || strpos($mkt, 'dc') !== false) {
            $pk = strtoupper($pickKey);
            if ($pk === '1X') {
                $won = ($result === 'home' || $result === 'draw');
            } elseif ($pk === '12') {
                $won = ($result === 'home' || $result === 'away');
            } elseif ($pk === 'X2') {
                $won = ($result === 'draw' || $result === 'away');
            }
        }
        // Over/Under / Totals
        elseif (strpos($mkt, 'over/under') !== false || strpos($mkt, 'ou') !== false || strpos($mkt, 'goals') !== false || strpos($mkt, 'points') !== false || strpos($mkt, 'total') !== false || strpos($mkt, 'runs') !== false) {
            $total = $hs + $as;
            $line = 2.5;
            if (preg_match('/(\d+(\.\d+)?)/', $pickText . ' ' . $mkt, $matchesLine)) {
                $line = (float)$matchesLine[1];
            }
            if (strpos($pickText, 'over') !== false || stripos($pickKey, 'O') !== false) {
                $won = ($total > $line);
            } elseif (strpos($pickText, 'under') !== false || stripos($pickKey, 'U') !== false) {
                $won = ($total < $line);
            }
        }
        // Both Teams To Score (BTTS)
        elseif (strpos($mkt, 'both teams') !== false || strpos($mkt, 'btts') !== false) {
            $bothScored = ($hs > 0 && $as > 0);
            if (strpos($pickText, 'yes') !== false || strtolower($pickKey) === 'yes') {
                $won = $bothScored;
            } elseif (strpos($pickText, 'no') !== false || strtolower($pickKey) === 'no') {
                $won = !$bothScored;
            }
        }
        // Correct Score
        elseif (strpos($mkt, 'correct score') !== false || strpos($mkt, 'cs') !== false) {
            $scorePattern = "$hs-$as";
            $scorePatternSpace = "$hs - $as";
            $won = ($pickKey === $scorePattern || $pickText === $scorePatternSpace || $pickText === $scorePattern);
        }
        // Asian Handicap
        elseif (strpos($mkt, 'handicap') !== false || strpos($mkt, 'ah') !== false) {
            if (strpos($pickKey, '1') !== false || strpos($pickText, strtolower($leg['home_team'])) !== false) {
                $won = (($hs - 0.5) > $as);
            } else {
                $won = (($as + 0.5) > $hs);
            }
        }
        else {
            // Default match winner fallback
            if ($pickKey === '1' || $pickText === strtolower($leg['home_team'])) $won = ($result === 'home');
            elseif ($pickKey === '2' || $pickText === strtolower($leg['away_team'])) $won = ($result === 'away');
            else $won = ($result === 'draw');
        }

        $legOutcome = $won ? 'win' : 'lose';
        $db->prepare("UPDATE bet_slip_legs SET result = ? WHERE id = ?")->execute([$legOutcome, $legId]);
        $settledLegsCount++;
    }

    // 3. Settle all affected bet slips and credit user wallets
    $settledSlipsCount = 0;
    $totalPayoutAmount = 0.0;

    foreach (array_keys($affectedSlips) as $slipId) {
        $slipStmt = $db->prepare("
            SELECT id, user_id, slip_ref, mode, potential_return, status 
            FROM bet_slips 
            WHERE id = ? 
            LIMIT 1
        ");
        $slipStmt->execute([$slipId]);
        $slip = $slipStmt->fetch(PDO::FETCH_ASSOC);

        if (!$slip || $slip['status'] !== 'pending') continue;

        // Fetch all legs of this slip
        $allLegsStmt = $db->prepare("SELECT result FROM bet_slip_legs WHERE slip_id = ?");
        $allLegsStmt->execute([$slipId]);
        $allLegs = $allLegsStmt->fetchAll(PDO::FETCH_COLUMN);

        $hasPending = in_array('pending', $allLegs);
        $hasLoss = in_array('lose', $allLegs);

        if ($hasLoss) {
            // Any lost leg in a multiplier or single means bet lost
            $db->prepare("UPDATE bet_slips SET status = 'lost', actual_return = 0, settled_at = NOW() WHERE id = ?")
               ->execute([$slipId]);
            $settledSlipsCount++;
        } elseif (!$hasPending && count($allLegs) > 0) {
            // ALL legs won! Payout user!
            $payout = (float)$slip['potential_return'];
            $userId = (int)$slip['user_id'];

            if (!$db->inTransaction()) {
                $db->beginTransaction();
            }
            try {
                // Update slip status
                $db->prepare("
                    UPDATE bet_slips 
                    SET status = 'won', actual_return = ?, settled_at = NOW() 
                    WHERE id = ?
                ")->execute([$payout, $slipId]);

                // Credit user balance
                $db->prepare("UPDATE users SET balance = balance + ? WHERE id = ?")->execute([$payout, $userId]);
                $newBal = (float)$db->query("SELECT balance FROM users WHERE id = $userId")->fetchColumn();

                // Insert wallet ledger record
                $db->prepare("
                    INSERT INTO wallet_ledger (user_id, type, ref_table, ref_id, amount, balance_after, description, created_at)
                    VALUES (?, 'bet_win', 'bet_slips', ?, ?, ?, ?, NOW())
                ")->execute([$userId, $slipId, $payout, $newBal, "Won Bet Slip #" . $slip['slip_ref'] . " Payout"]);

                // Insert user notification
                $db->prepare("
                    INSERT INTO user_notifications (user_id, type, icon, title, body, href, is_read, created_at)
                    VALUES (?, 'bet', 'trophy', 'Bet Won! 🏆', ?, '#my-bets', 0, NOW())
                ")->execute([
                    $userId,
                    "Congratulations! Your bet slip #" . $slip['slip_ref'] . " has won. GHS " . number_format($payout, 2) . " has been credited to your balance."
                ]);

                if ($db->inTransaction()) {
                    $db->commit();
                }
                $settledSlipsCount++;
                $totalPayoutAmount += $payout;
            } catch (Throwable $e) {
                if ($db->inTransaction()) $db->rollBack();
            }
        }
    }

    return [
        'ok' => true,
        'match_id' => $matchId,
        'score' => "$hs - $as",
        'result' => $result,
        'settled_legs' => $settledLegsCount,
        'settled_slips' => $settledSlipsCount,
        'total_payout' => $totalPayoutAmount
    ];
}

