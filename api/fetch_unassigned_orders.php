<?php
require_once __DIR__ . '/config.php';

try {
    $pdo = get_db_connection();
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE status = 'unassigned'");
    $stmt->execute();
    $orders = $stmt->fetchAll();
    echo json_encode(['success' => true, 'orders' => $orders]);
} catch (Exception $e) {
    log_message('Fetch unassigned orders failed: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Failed to fetch unassigned orders.']);
}
