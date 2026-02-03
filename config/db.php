<?php
/**
 * Database Connection - Ishwarpur Car Showroom
 * Simple MySQL connection using PDO
 * Include this file in every page that needs database access
 */

// Database credentials - Change these as per your MySQL setup
$db_host = 'localhost';
$db_name = 'ishwarpur_showroom';
$db_user = 'root';
$db_pass = '';

try {
    // Create PDO connection
    $pdo = new PDO(
        "mysql:host=$db_host;dbname=$db_name;charset=utf8mb4",
        $db_user,
        $db_pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    // Show simple error message (for development)
    die("Database connection failed: " . $e->getMessage());
}
