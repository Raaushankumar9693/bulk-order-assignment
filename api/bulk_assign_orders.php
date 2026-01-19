<?php
require_once __DIR__ . '/config.php';

$input = json_decode(file_get_contents('php://input'), true);
$order_ids = isset($input['order_ids']) && is_array($input['order_ids']) ? $input['order_ids'] : [];
$assignment_date = isset($input['assignment_date']) ? $input['assignment_date'] : date('Y-m-d');

if (empty($order_ids)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'No order_ids provided.']);
    exit;
}

$results = [];
$pdo = get_db_connection();

try {
    $pdo->beginTransaction();
    // Lock orders for update to avoid race conditions
    $in = str_repeat('?,', count($order_ids) - 1) . '?';
    $orderStmt = $pdo->prepare("SELECT * FROM orders WHERE order_id IN ($in) FOR UPDATE");
    $orderStmt->execute($order_ids);
    $orders = $orderStmt->fetchAll();

    foreach ($orders as $order) {
        if ($order['status'] !== 'unassigned') {
            $results[] = [
                'order_id' => $order['order_id'],
                'status' => 'skipped',
                'reason' => 'Order already assigned or not eligible.'
            ];
            continue;
        }
        // Find available courier for this order
        $courierStmt = $pdo->prepare("SELECT * FROM couriers WHERE FIND_IN_SET(?, serviceable_locations) > 0 AND current_assigned_count < daily_capacity ORDER BY current_assigned_count ASC LIMIT 1 FOR UPDATE");
        $courierStmt->execute([$order['delivery_location']]);
        $courier = $courierStmt->fetch();
        if ($courier) {
            // Assign order
            $assignStmt = $pdo->prepare("INSERT INTO order_assignments (order_id, courier_id, assignment_date) VALUES (?, ?, ?)");
            $assignStmt->execute([$order['order_id'], $courier['id'], $assignment_date]);
            // Update order status
            $updateOrder = $pdo->prepare("UPDATE orders SET status = 'assigned' WHERE order_id = ?");
            $updateOrder->execute([$order['order_id']]);
            // Update courier count
            $updateCourier = $pdo->prepare("UPDATE couriers SET current_assigned_count = current_assigned_count + 1 WHERE id = ?");
            $updateCourier->execute([$courier['id']]);
            $results[] = [
                'order_id' => $order['order_id'],
                'courier_id' => $courier['id'],
                'status' => 'assigned'
            ];
        } else {
            $results[] = [
                'order_id' => $order['order_id'],
                'status' => 'unassigned',
                'reason' => 'No available courier for location or capacity reached.'
            ];
        }
    }
    $pdo->commit();
    log_message('Bulk assignment completed: ' . json_encode($results));
    echo json_encode(['success' => true, 'results' => $results]);
} catch (Exception $e) {
    $pdo->rollBack();
    log_message('Bulk assignment failed: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Bulk assignment failed.', 'details' => $e->getMessage()]);
}
