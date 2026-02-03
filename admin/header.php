<?php
/**
 * Admin Header - Include at top of every admin page
 * Checks admin login and shows navigation
 */
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth.php';
requireAdmin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'Admin'; ?> - Ishwarpur Car Showroom</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<header class="site-header">
    <h1>Ishwarpur Car Showroom - Admin</h1>
    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="add_car.php">Add Car</a>
        <a href="manage_cars.php">Manage Cars</a>
        <a href="bookings.php">Bookings</a>
        <a href="payments.php">Payments</a>
        <a href="invoices.php">Invoices</a>
        <a href="reports.php">Reports</a>
        <a href="users.php">Users</a>
        <a href="../logout.php">Logout</a>
    </nav>
</header>
<div class="container">
