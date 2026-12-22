<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../config/database.php';

session_start();
$db = getDB();

$action = $_GET['action'] ?? ($_POST['action'] ?? '');
$rawInput = file_get_contents('php://input');
$data = json_decode($rawInput, true) ?? $_POST;

switch ($action) {
    case 'place':
        $userEmail = strtolower(trim($_SESSION['user_email'] ?? ($data['email'] ?? '')));
        if (!$userEmail) {
            echo json_encode(['ok' => false, 'msg' => 'Please log in to place bet.']);
            exit;
        }

        $stmt = $db->prepare("SELECT id, balance FROM users WHERE LOWER(email) = ? LIMIT 1");
        $stmt->execute([$userEmail]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            echo json_encode(['ok' => false, 'msg' => 'User account not found.']);
            exit;
        }

        $stake = (float)($data['stake'] ?? 0);
        $mode = $data['mode'] ?? 'single';
        $legs = $data['legs'] ?? [];

        if ($stake < 100) {
            echo json_encode(['ok' => false, 'msg' => 'Minimum stake is GHS 100.00.']);
            exit;
        }

        if (empty($legs)) {
            echo json_encode(['ok' => false, 'msg' => 'No selections chosen.']);
            exit;
        }

        // Calculate total odds
        $totalOdds = 1.0;
        foreach ($legs as $leg) {
            $totalOdds *= (float)($leg['odds'] ?? 1.0);
        }
        $potentialReturn = $stake * $totalOdds;

        // Check user balance
        if ((float)$user['balance'] < $stake) {
            echo json_encode(['ok' => false, 'msg' => 'Insufficient wallet balance.']);
            exit;
        }

        $db->beginTransaction();
        try {
            // Deduct balance
            $newBal = (float)$user['balance'] - $stake;
            $db->prepare("UPDATE users SET balance = ? WHERE id = ?")->execute([$newBal, $user['id']]);

            // Create bet slip
            $slipRef = 'SLIP-' . strtoupper(substr(uniqid(), -6));
            $slipStmt = $db->prepare("
                INSERT INTO bet_slips (slip_ref, user_id, mode, stake, total_odds, potential_return, status, created_at)
                VALUES (?, ?, ?, ?, ?, ?, 'pending', NOW())
            ");
            $slipStmt->execute([$slipRef, $user['id'], $mode, $stake, $totalOdds, $potentialReturn]);
            $slipId = (int)$db->lastInsertId();

            // Insert legs
            $legStmt = $db->prepare("
                INSERT INTO bet_slip_legs (slip_id, match_id, market_id, selection_key, pick_text, market_label, home_team, away_team, odds, result)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')
            ");

            // Cache available match IDs to prevent foreign key errors
            $availMatchIds = $db->query("SELECT id FROM matches")->fetchAll(PDO::FETCH_COLUMN);
            $fallbackMatchId = !empty($availMatchIds) ? (int)$availMatchIds[0] : null;

            foreach ($legs as $leg) {
                $rawMatchId = (int)($leg['mid'] ?? 0);
                $matchId = (in_array($rawMatchId, $availMatchIds)) ? $rawMatchId : $fallbackMatchId;
                $marketId = !empty($leg['market_id']) ? (int)$leg['market_id'] : null;
                $selKey = $leg['key'] ?? '';
                $pick = $leg['pick'] ?? '';
                $mktLabel = $leg['market'] ?? '1X2';
                $home = $leg['home'] ?? '';
                $away = $leg['away'] ?? '';
                $odds = (float)($leg['odds'] ?? 1.0);

                if ($matchId !== null) {
                    $legStmt->execute([$slipId, $matchId, $marketId, $selKey, $pick, $mktLabel, $home, $away, $odds]);
                }
            }

            // Ledger entry
            $db->prepare("
                INSERT INTO wallet_ledger (user_id, type, ref_table, ref_id, amount, balance_after, description, created_at)
                VALUES (?, 'bet_stake', 'bet_slips', ?, ?, ?, ?, NOW())
            ")->execute([$user['id'], $slipId, -$stake, $newBal, "Stake on Bet Slip #" . $slipRef]);

            $db->commit();

            echo json_encode([
                'ok' => true,
                'slip_ref' => $slipRef,
                'slip_id' => $slipId,
                'balance' => $newBal,
                'potential_return' => $potentialReturn
            ]);
        } catch (Exception $e) {
            $db->rollBack();
            echo json_encode(['ok' => false, 'msg' => 'Failed to record bet slip: ' . $e->getMessage()]);
        }
        break;

    case 'my_bets':
        $userEmail = strtolower(trim($_SESSION['user_email'] ?? ($_GET['email'] ?? '')));
        if (!$userEmail) {
            echo json_encode(['ok' => true, 'bets' => []]);
            exit;
        }

        $stmt = $db->prepare("
            SELECT bs.id, bs.slip_ref, bs.mode, bs.stake, bs.total_odds, bs.potential_return, bs.actual_return, bs.cashout_amount, bs.booking_code, bs.status, bs.created_at, bs.settled_at
            FROM bet_slips bs
            JOIN users u ON u.id = bs.user_id
            WHERE LOWER(u.email) = ?
            ORDER BY bs.created_at DESC
            LIMIT 50
        ");
        $stmt->execute([$userEmail]);
        $bets = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($bets as &$b) {
            $legsStmt = $db->prepare("SELECT match_id, selection_key, pick_text, market_label, home_team, away_team, odds, result FROM bet_slip_legs WHERE slip_id = ?");
            $legsStmt->execute([$b['id']]);
            $b['legs'] = $legsStmt->fetchAll(PDO::FETCH_ASSOC);
            $b['time'] = strtotime($b['created_at']) * 1000;
            if (!empty($b['booking_code'])) {
                $b['_bookingCode'] = $b['booking_code'];
            }
        }

        echo json_encode(['ok' => true, 'bets' => $bets]);
        break;

    case 'admin_list':
        $status = $_GET['status'] ?? 'all';
        $sql = "
            SELECT bs.id, bs.slip_ref, bs.user_id, bs.mode, bs.stake, bs.total_odds, bs.potential_return, bs.actual_return, bs.status, bs.created_at, bs.settled_at,
                   u.name AS user_name, u.email AS user_email
            FROM bet_slips bs
            JOIN users u ON u.id = bs.user_id
            WHERE 1=1
        ";
        $params = [];
        if ($status !== 'all') {
            $sql .= " AND bs.status = ?";
            $params[] = $status;
        }
        $sql .= " ORDER BY bs.created_at DESC LIMIT 100";
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $slips = $stmt->fetchAll();
        foreach ($slips as &$s) {
            $lStmt = $db->prepare("SELECT match_id, pick_text, market_label, home_team, away_team, odds, result FROM bet_slip_legs WHERE slip_id = ?");
            $lStmt->execute([$s['id']]);
            $s['legs'] = $lStmt->fetchAll();
            $s['time'] = strtotime($s['created_at']) * 1000;
        }
        echo json_encode(['ok' => true, 'slips' => $slips]);
        break;

    case 'save_booking_code':
        $code = strtoupper(trim($data['code'] ?? ''));
        $userEmail = $_SESSION['user_email'] ?? null;
        $userId = null;
        if ($userEmail) {
            $userId = $db->query("SELECT id FROM users WHERE email = '$userEmail'")->fetchColumn() ?: null;
        }

        if (empty($code)) {
            echo json_encode(['ok' => false, 'msg' => 'Invalid booking code.']);
            exit;
        }

        if (function_exists('isPgSQL') && isPgSQL($db)) {
            $db->prepare("
                INSERT INTO booking_codes (code, created_by_user, expires_at, created_at)
                VALUES (?, ?, NOW() + INTERVAL '7 days', NOW())
                ON CONFLICT (code) DO UPDATE SET is_loaded_count = booking_codes.is_loaded_count + 1
            ")->execute([$code, $userId]);
        } else {
            $db->prepare("
                INSERT INTO booking_codes (code, created_by_user, expires_at, created_at)
                VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 7 DAY), NOW())
                ON DUPLICATE KEY UPDATE is_loaded_count = is_loaded_count + 1
            ")->execute([$code, $userId]);
        }

        echo json_encode(['ok' => true, 'code' => $code]);
        break;

    default:
        echo json_encode(['ok' => false, 'msg' => 'Unknown action.']);
        break;
}

