<?php
// ============================================================
//  ROVIXO BET — Cashout API Endpoint
// ============================================================

header('Content-Type: application/json');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/cashout_engine.php';

session_start();
$userId = (int)($_SESSION['user_id'] ?? ($_GET['user_id'] ?? ($_POST['user_id'] ?? 0)));

$rawInput = file_get_contents('php://input');
$postData = !empty($rawInput) ? json_decode(trim($rawInput), true) : $_POST;

$action = $_GET['action'] ?? ($postData['action'] ?? 'calculate');
$slipId = (int)($_GET['slip_id'] ?? ($postData['slip_id'] ?? 0));

$db = getDB();

switch ($action) {
    case 'calculate':
        if (!$slipId) {
            echo json_encode(['ok' => false, 'msg' => 'Slip ID is required.']);
            exit;
        }
        $res = CashoutEngine::calculate($db, $slipId);
        echo json_encode($res);
        break;

    case 'claim':
        if (!$userId) {
            echo json_encode(['ok' => false, 'msg' => 'User must be authenticated to claim cashout.']);
            exit;
        }
        if (!$slipId) {
            echo json_encode(['ok' => false, 'msg' => 'Slip ID is required.']);
            exit;
        }
        $res = CashoutEngine::claim($db, $slipId, $userId);
        echo json_encode($res);
        break;

    default:
        echo json_encode(['ok' => false, 'msg' => 'Invalid action.']);
        break;
}

