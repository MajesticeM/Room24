<?php
// Database connection using PDO
// Update these settings to match your local environment (XAMPP)
$db_host = '127.0.0.1';
$db_name = 'roomfinders';
$db_user = 'root';
$db_pass = '';
$dsn = "mysql:host=$db_host;dbname=$db_name;charset=utf8mb4";

try {
    $pdo = new PDO($dsn, $db_user, $db_pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    // In production, don't echo errors. For local development we show it.
    die('Database connection failed: ' . htmlspecialchars($e->getMessage()));
}

// $pdo is available to include()ing scripts
?>