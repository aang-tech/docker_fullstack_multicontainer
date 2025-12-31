<?php
// Database configuration
define('DB_HOST', 'db');
define('DB_PORT', '5432');
define('DB_NAME', 'reviewappdb');
define('DB_USER', 'myuser');
define('DB_PASS', 'mypassword');

// Database connection function
function getDBConnection() {
    try {
        $dsn = "pgsql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME;
        $pdo = new PDO($dsn, DB_USER, DB_PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Database connection failed: ' . $e->getMessage()]);
        exit();
    }
}
?>
