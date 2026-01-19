<?php
require_once __DIR__ . '/config.php';

$date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');

try {
    $pdo = get_db_connection();
    $stmt = $pdo->prepare("SELECT oa.assignment_id, oa.order_id, oa.courier_id, oa.assignment_date, o.delivery_location, c.name AS courier_name FROM order_assignments oa JOIN orders o ON oa.order_id = o.order_id JOIN couriers c ON oa.courier_id = c.id WHERE oa.assignment_date = ?");
    $stmt->execute([$date]);
    $assignments = $stmt->fetchAll();
    echo json_encode(['success' => true, 'assignments' => $assignments]);
} catch (Exception $e) {
    log_message('Fetch assignment results failed: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Failed to fetch assignment results.']);
}
