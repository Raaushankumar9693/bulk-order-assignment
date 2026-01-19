<?php
// Database configuration for Bulk Order Assignment System

define('DB_HOST', 'localhost');
define('DB_NAME', 'bulk_order_assignment');
define('DB_USER', 'root'); // Change as needed
define('DB_PASS', '');     // Change as needed
define('DB_CHARSET', 'utf8mb4');

define('LOG_FILE', __DIR__ . '/../logs/assignment.log');

function get_db_connection() {
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
        return $pdo;
    } catch (PDOException $e) {
        error_log('DB Connection failed: ' . $e->getMessage(), 3, LOG_FILE);
        http_response_code(500);
        echo json_encode(['error' => 'Database connection failed.']);
        exit;
    }
}

function log_message($message) {
    $date = date('Y-m-d H:i:s');
    file_put_contents(LOG_FILE, "[$date] $message\n", FILE_APPEND);
}

header('Content-Type: application/json');
