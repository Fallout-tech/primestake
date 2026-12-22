<?php
// includes/settle_bets.php
// Automated Bet Settlement Engine Wrapper

require_once __DIR__ . '/../api/settlement.php';

/**
 * Scan all finished/FT matches and settle any pending user tickets.
 */
function settleBets(PDO $db) {
    $finishedMatches = $db->query("
        SELECT id FROM matches 
        WHERE status = 'finished' OR match_status = 'FT'
    ")->fetchAll(PDO::FETCH_COLUMN);

    $totalSettled = 0;
    foreach ($finishedMatches as $mid) {
        $res = settleFinishedMatchBets($db, (int)$mid);
        if (!empty($res['settled_slips'])) {
            $totalSettled += (int)$res['settled_slips'];
        }
    }

    return [
        'ok' => true,
        'finished_matches_scanned' => count($finishedMatches),
        'settled_slips' => $totalSettled
    ];
}

