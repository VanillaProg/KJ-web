<?php
// Database connection using PDO
// Adjust DB credentials and BASE_URL for your environment.

define('DB_HOST', 'localhost');
define('DB_NAME', 'protocol_agency');
define('DB_USER', 'root');
define('DB_PASS', '');

// Base URL of the project (for assets). Example on XAMPP:
// define('BASE_URL', '/KJ_PROTOCAL');
if (!defined('BASE_URL')) {
    define('BASE_URL', '/KJ_PROTOCAL');
}

try {
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
} catch (PDOException $e) {
    die('Database connection failed: ' . htmlspecialchars($e->getMessage()));
}
