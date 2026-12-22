<?php
// ============================================================
//  ROVIXO BET — Dynamic Live Cashout Engine
// ============================================================

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/settlement.php';

class CashoutEngine {

    /**
     * Calculate dynamic cashout value for an active bet slip
     *
     * Rules:
     * - If slip is not 'pending', cashout is unavailable.
     * - If any match has is_cashout_locked = 1, cashout is locked.
     * - If any leg has already lost, cashout is 0.
     * - If all legs won and finished, cashout is full potential return.
     * - For in-play matches:
     *     - Currently winning selections receive credit proportional to elapsed match time.
     *     - 5% house margin applied to fair cashout value.
     */
    public static function calculate(PDO $db, int $slipId): array {
        $stmt = $db->prepare("
            SELECT bs.id, bs.slip_ref, bs.user_id, bs.mode, bs.stake, bs.total_odds,
                   bs.potential_return, bs.actual_return, bs.status
            FROM bet_slips bs
            WHERE bs.id = ?
            LIMIT 1
        ");
        $stmt->execute([$slipId]);
        $slip = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$slip || $slip['status'] !== 'pending') {
            return [
                'ok' => false,
                'available' => false,
                'reason' => 'Slip is not active or has already been settled.',
                'cashout_value' => 0.00
            ];
        }

        $legsStmt = $db->prepare("
            SELECT bsl.id, bsl.match_id, bsl.market_label, bsl.selection_key, bsl.pick_text,
                   bsl.home_team, bsl.away_team, bsl.odds, bsl.result,
                   m.status as match_status, m.score_home, m.score_away, m.clock_minutes,
                   m.api_elapsed, m.duration_minutes, m.is_cashout_locked, m.is_odds_locked, m.source
            FROM bet_slip_legs bsl
            JOIN matches m ON m.id = bsl.match_id
            WHERE bsl.slip_id = ?
        ");
        $legsStmt->execute([$slipId]);
        $legs = $legsStmt->fetchAll(PDO::FETCH_ASSOC);

        if (empty($legs)) {
            return ['ok' => false, 'available' => false, 'reason' => 'No legs found for slip.', 'cashout_value' => 0.00];
        }

        $stake = (float)$slip['stake'];
        $potReturn = (float)$slip['potential_return'];
        $accumulatedMultiplier = 1.0;
        $anyLocked = false;
        $anyLost = false;
        $allFinishedWon = true;

        foreach ($legs as $leg) {
            // Check cashout lock
            if (!empty($leg['is_cashout_locked'])) {
                $anyLocked = true;
            }

            $mStatus = $leg['match_status'];
            $hs = (int)$leg['score_home'];
            $as = (int)$leg['score_away'];
            $elapsed = !empty($leg['api_elapsed']) ? (int)$leg['api_elapsed'] : (int)$leg['clock_minutes'];
            $legOdds = (float)$leg['odds'];

            // 1. Finished Leg
            if ($mStatus === 'finished') {
                if ($leg['result'] === 'lose') {
                    $anyLost = true;
                    break;
                } elseif ($leg['result'] === 'win') {
                    $accumulatedMultiplier *= $legOdds;
                    continue;
                }
            }

            $allFinishedWon = false;

            // 2. In-Play / Scheduled Leg Evaluation
            if ($mStatus === 'scheduled') {
                // Not started yet: neutral value (factor of 0.95 of odds weight)
                $accumulatedMultiplier *= 0.95;
                continue;
            }

            // In-Play: evaluate current leading status
            $isCurrentlyLeading = self::isSelectionCurrentlyLeading($leg, $hs, $as);

            if (!$isCurrentlyLeading) {
                // Trailing in a live game drops the multiplier significantly
                $elapsedRatio = min(1.0, max(0.1, $elapsed / 90.0));
                // Higher elapsed time means lower probability of comeback
                $trailingFactor = max(0.05, 1.0 - ($elapsedRatio * 0.9));
                $accumulatedMultiplier *= $trailingFactor;
            } else {
                // Currently leading: credit proportional to match progression
                $progress = min(1.0, max(0.2, $elapsed / 90.0));
                // Progressive credit: moving from 0.5 to 0.95 of the leg's odds
                $legCredit = 1.0 + (($legOdds - 1.0) * (0.4 + ($progress * 0.55)));
                $accumulatedMultiplier *= $legCredit;
            }
        }

        if ($anyLost) {
            return [
                'ok' => true,
                'available' => false,
                'reason' => 'One or more selections in this ticket have lost.',
                'cashout_value' => 0.00
            ];
        }

        if ($anyLocked) {
            return [
                'ok' => true,
                'available' => false,
                'reason' => 'Cashout is temporarily suspended for one of the live events in this ticket.',
                'cashout_value' => 0.00
            ];
        }

        if ($allFinishedWon) {
            return [
                'ok' => true,
                'available' => true,
                'reason' => 'All selections have won.',
                'cashout_value' => round($potReturn, 2)
            ];
        }

        // Apply fair house margin (5%) to accumulated value
        $rawCashout = $stake * $accumulatedMultiplier * 0.95;
        // Cap cashout at potential return and ensure minimum floor of 10% of stake
        $finalCashout = min($potReturn * 0.98, max($stake * 0.10, $rawCashout));
        $finalCashout = round($finalCashout, 2);

        return [
            'ok' => true,
            'available' => ($finalCashout > 0.00),
            'cashout_value' => $finalCashout,
            'stake' => $stake,
            'potential_return' => $potReturn,
            'slip_ref' => $slip['slip_ref'],
            'slip_id' => $slipId
        ];
    }

    /**
     * Check if a leg's pick is currently winning based on live score
     */
    private static function isSelectionCurrentlyLeading(array $leg, int $hs, int $as): bool {
        $mkt = strtolower(trim($leg['market_label'] ?? ''));
        $key = trim($leg['selection_key'] ?? '');
        $keyParts = explode(':', $key);
        $pickKey = end($keyParts);
        $pickText = strtolower(trim($leg['pick_text'] ?? ''));

        // 1X2 / Match Result
        if (strpos($mkt, '1x2') !== false || strpos($mkt, 'result') !== false || strpos($mkt, 'winner') !== false) {
            if ($pickKey === '1' || $pickText === strtolower($leg['home_team'])) return ($hs > $as);
            if ($pickKey === '2' || $pickText === strtolower($leg['away_team'])) return ($as > $hs);
            if (in_array(strtoupper($pickKey), ['X', 'DRAW']) || strpos($pickText, 'draw') !== false) return ($hs === $as);
        }

        // Double Chance
        if (strpos($mkt, 'double chance') !== false || strpos($mkt, 'dc') !== false) {
            $pk = strtoupper($pickKey);
            if ($pk === '1X') return ($hs >= $as);
            if ($pk === '12') return ($hs !== $as);
            if ($pk === 'X2') return ($as >= $hs);
        }

        // Over / Under 2.5
        if (strpos($mkt, 'over/under') !== false || strpos($mkt, 'ou') !== false || strpos($mkt, 'goals') !== false || strpos($mkt, 'total') !== false) {
            $total = $hs + $as;
            $line = 2.5;
            if (preg_match('/(\d+(\.\d+)?)/', $pickText . ' ' . $mkt, $matchesLine)) {
                $line = (float)$matchesLine[1];
            }
            if (strpos($pickText, 'over') !== false || stripos($pickKey, 'O') !== false) return ($total > $line);
            if (strpos($pickText, 'under') !== false || stripos($pickKey, 'U') !== false) return ($total < $line);
        }

        // Both Teams to Score (BTTS)
        if (strpos($mkt, 'both teams') !== false || strpos($mkt, 'btts') !== false) {
            $bothScored = ($hs > 0 && $as > 0);
            if (strpos($pickText, 'yes') !== false || strtolower($pickKey) === 'yes') return $bothScored;
            if (strpos($pickText, 'no') !== false || strtolower($pickKey) === 'no') return !$bothScored;
        }

        return ($hs > $as);
    }

    /**
     * Claim cashout: settle ticket, credit user balance, log transaction & notification
     */
    public static function claim(PDO $db, int $slipId, int $userId): array {
        $calc = self::calculate($db, $slipId);
        if (empty($calc['ok']) || empty($calc['available']) || $calc['cashout_value'] <= 0) {
            return [
                'ok' => false,
                'msg' => $calc['reason'] ?? 'Cashout is not available for this ticket.'
            ];
        }

        $cashoutAmt = (float)$calc['cashout_value'];

        $db->beginTransaction();
        try {
            // Lock slip row
            $sStmt = $db->prepare("SELECT id, user_id, slip_ref, status FROM bet_slips WHERE id = ? FOR UPDATE");
            $sStmt->execute([$slipId]);
            $slip = $sStmt->fetch(PDO::FETCH_ASSOC);

            if (!$slip || $slip['status'] !== 'pending') {
                $db->rollBack();
                return ['ok' => false, 'msg' => 'Ticket is no longer eligible for cashout.'];
            }

            if ((int)$slip['user_id'] !== $userId) {
                $db->rollBack();
                return ['ok' => false, 'msg' => 'Unauthorized cashout request.'];
            }

            // 1. Update slip status to cashout
            $upd = $db->prepare("
                UPDATE bet_slips 
                SET status = 'cashout', cashout_amount = ?, actual_return = ?, settled_at = NOW()
                WHERE id = ?
            ");
            $upd->execute([$cashoutAmt, $cashoutAmt, $slipId]);

            // 2. Credit user wallet
            $uStmt = $db->prepare("SELECT balance FROM users WHERE id = ? FOR UPDATE");
            $uStmt->execute([$userId]);
            $oldBal = (float)$uStmt->fetchColumn();
            $newBal = round($oldBal + $cashoutAmt, 2);

            $db->prepare("UPDATE users SET balance = ? WHERE id = ?")->execute([$newBal, $userId]);

            // 3. Log transaction
            $db->prepare("
                INSERT INTO wallet_ledger (user_id, type, ref_table, ref_id, amount, balance_after, description, created_at)
                VALUES (?, 'cashout', 'bet_slips', ?, ?, ?, ?, NOW())
            ")->execute([
                $userId,
                $slipId,
                $cashoutAmt,
                $newBal,
                "Early Cashout for Bet Slip #{$slip['slip_ref']}"
            ]);

            // 4. In-App Notification
            $db->prepare("
                INSERT INTO user_notifications (user_id, type, icon, title, body, href, cta_label, is_read, created_at)
                VALUES (?, 'cashout', 'money-bill-wave', 'Cashout Successful!', ?, '/profile.php#bets', 'View Bets', 0, NOW())
            ")->execute([
                $userId,
                "Early cashout of GHS " . number_format($cashoutAmt, 2) . " has been credited to your balance for ticket #{$slip['slip_ref']}."
            ]);

            $db->commit();

            return [
                'ok' => true,
                'msg' => 'Cashout successful! GHS ' . number_format($cashoutAmt, 2) . ' credited to your account.',
                'cashout_amount' => $cashoutAmt,
                'new_balance' => $newBal,
                'slip_ref' => $slip['slip_ref']
            ];
        } catch (Throwable $e) {
            $db->rollBack();
            return ['ok' => false, 'msg' => 'Cashout processing error: ' . $e->getMessage()];
        }
    }
}

