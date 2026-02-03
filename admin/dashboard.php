<?php
/**
 * Admin Dashboard - Shows summary stats
 * Total cars, booked, advance, sales, invoices
 */
$page_title = 'Dashboard';
require_once 'header.php';

// Get total cars
$stmt = $pdo->query("SELECT COUNT(*) as total FROM cars");
$total_cars = $stmt->fetch()['total'];

// Total cars booked (status = booked)
$stmt = $pdo->query("SELECT COUNT(*) as total FROM cars WHERE status = 'booked'");
$total_booked = $stmt->fetch()['total'];

// Total advance collected from payments
$stmt = $pdo->query("SELECT COALESCE(SUM(amount), 0) as total FROM payments");
$total_advance = $stmt->fetch()['total'];

// Total sales (completed bookings - we use sum of total_amount for completed)
$stmt = $pdo->query("SELECT COALESCE(SUM(total_amount), 0) as total FROM bookings WHERE status = 'completed'");
$total_sales = $stmt->fetch()['total'];

// Total invoices
$stmt = $pdo->query("SELECT COUNT(*) as total FROM invoices");
$total_invoices = $stmt->fetch()['total'];
?>

<h2 class="page-title">Dashboard</h2>

<div class="stats-grid">
    <div class="stat-card">
        <h3>Total Cars</h3>
        <span class="value"><?php echo (int)$total_cars; ?></span>
    </div>
    <div class="stat-card">
        <h3>Cars Booked</h3>
        <span class="value"><?php echo (int)$total_booked; ?></span>
    </div>
    <div class="stat-card">
        <h3>Advance Collected</h3>
        <span class="value">₹<?php echo number_format($total_advance, 2); ?></span>
    </div>
    <div class="stat-card">
        <h3>Total Sales</h3>
        <span class="value">₹<?php echo number_format($total_sales, 2); ?></span>
    </div>
    <div class="stat-card">
        <h3>Total Invoices</h3>
        <span class="value"><?php echo (int)$total_invoices; ?></span>
    </div>
</div>

<div class="card">
    <h3>Quick Actions</h3>
    <p>
        <a href="add_car.php" class="btn btn-primary">Add New Car</a>
        <a href="manage_cars.php" class="btn btn-secondary">Manage Cars</a>
        <a href="bookings.php" class="btn btn-secondary">View Bookings</a>
        <a href="reports.php" class="btn btn-secondary">View Reports</a>
    </p>
</div>

<?php require_once 'footer.php'; ?>
