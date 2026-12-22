<?php
// includes/cashout_engine.php
// Live Dynamic Cashout Calculation Engine Wrapper

require_once __DIR__ . '/../api/cashout_engine.php';

/**
 * Global helper to compute ticket cashout value
 */
function calculateTicketCashout(PDO $db, $ticketId) {
    return calculateTicketLiveCashout($db, $ticketId);
}

