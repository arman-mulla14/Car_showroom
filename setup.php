<?php
/**
 * One-time Setup - Creates default admin user
 * Run this file once after importing database
 * Username: admin | Password: admin123
 * Delete or protect this file after use
 */

require_once __DIR__ . '/config/db.php';

// Check if admin already exists
$stmt = $pdo->query("SELECT id FROM users WHERE username = 'admin' LIMIT 1");
if ($stmt->rowCount() > 0) {
    die('Admin user already exists. <a href="index.php">Go to Login</a>');
}

// Create admin with hashed password
$password = password_hash('admin123', PASSWORD_DEFAULT);
$stmt = $pdo->prepare("INSERT INTO users (username, password, full_name, email, role) VALUES (?, ?, ?, ?, 'admin')");
$stmt->execute(['admin', $password, 'Admin User', 'admin@ishwarpur.com']);

echo 'Setup complete! Admin created. <br>';
echo 'Username: admin <br> Password: admin123 <br>';
echo '<a href="index.php">Go to Login</a>';
