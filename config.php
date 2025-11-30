<?php
// config.php - edit credentials if needed
$db_host = '127.0.0.1';
$db_name = 'attendance_db';
$db_user = 'root';
$db_pass = ''; // WAMP default: empty

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $db = new PDO("mysql:host={$db_host};dbname={$db_name};charset=utf8mb4", $db_user, $db_pass, $options);
} catch (Exception $e) {
    // Friendly error for development
    echo "<h1>Database connection error</h1><pre>" . htmlspecialchars($e->getMessage()) . "</pre>";
    exit;
}

