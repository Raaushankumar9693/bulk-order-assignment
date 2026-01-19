<?php
require_once __DIR__ . '/config.php';

$location = isset($_GET['location']) ? trim($_GET['location']) : '';
if ($location === '') {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Missing location parameter.']);
    exit;
}

try {
    $pdo = get_db_connection();
    $stmt = $pdo->prepare("SELECT * FROM couriers WHERE FIND_IN_SET(:location, serviceable_locations) > 0 AND current_assigned_count < daily_capacity");
    $stmt->execute(['location' => $location]);
    $couriers = $stmt->fetchAll();
    echo json_encode(['success' => true, 'couriers' => $couriers]);
} catch (Exception $e) {
    log_message('Fetch available couriers failed: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Failed to fetch available couriers.']);
}
