<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../config/database.php';

try {
    $db = getDB();
    $stmt = $db->query("SELECT 'Connected successfully to rovixo_bet MySQL' AS status, COUNT(*) AS tables_count FROM information_schema.tables WHERE table_schema = 'rovixo_bet'");
    $res = $stmt->fetch();
    echo json_encode([
        'ok' => true,
        'status' => $res['status'],
        'tables_count' => (int)$res['tables_count'],
        'server_time' => date('Y-m-d H:i:s')
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'ok' => false,
        'error' => $e->getMessage()
    ]);
}
