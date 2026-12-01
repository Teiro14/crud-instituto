<?php
/* Database credentials */
define('DB_SERVER', 'mysql');
define('DB_PORT', '3306');
define('DB_USERNAME', 'Manuel');
define('DB_PASSWORD', 'abc123.');
define('DB_NAME', 'instituto');

/* Attempt to connect to MySQL database */
try {
    $dsn = "mysql:host=" . DB_SERVER . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    $pdo = new PDO($dsn, DB_USERNAME, DB_PASSWORD);

    // Set the PDO error mode to exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("ERROR: Could not connect. " . $e->getMessage());
}
