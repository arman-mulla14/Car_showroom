<?php
/**
 * Admin Reports - Simple tables and download (PDF/Excel)
 */
$page_title = 'Reports';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth.php';
requireAdmin();

// Summary data
$stmt = $pdo->query("SELECT COUNT(*) as c FROM cars");
$total_cars = $stmt->fetch()['c'];
$stmt = $pdo->query("SELECT COUNT(*) as c FROM bookings");
$total_bookings = $stmt->fetch()['c'];
$stmt = $pdo->query("SELECT COALESCE(SUM(amount), 0) as s FROM payments");
$total_payments = $stmt->fetch()['s'];
$stmt = $pdo->query("SELECT COALESCE(SUM(total_amount), 0) as s FROM bookings WHERE status = 'completed'");
$total_sales = $stmt->fetch()['s'];

// Bookings by month (simple)
$stmt = $pdo->query("
    SELECT DATE_FORMAT(booking_date, '%Y-%m') as month, COUNT(*) as count, SUM(total_amount) as total
    FROM bookings
    GROUP BY DATE_FORMAT(booking_date, '%Y-%m')
    ORDER BY month DESC
    LIMIT 12
");
$by_month = $stmt->fetchAll();

require_once 'header.php';
?>

<h2 class="page-title">Reports</h2>

<div class="card">
    <h3>Summary</h3>
    <div class="table-wrap">
        <table>
            <tr><th>Total Cars</th><td><?php echo (int)$total_cars; ?></td></tr>
            <tr><th>Total Bookings</th><td><?php echo (int)$total_bookings; ?></td></tr>
            <tr><th>Total Payments (Advance)</th><td>₹<?php echo number_format($total_payments, 2); ?></td></tr>
            <tr><th>Total Sales (Completed)</th><td>₹<?php echo number_format($total_sales, 2); ?></td></tr>
        </table>
    </div>
    <p class="no-print" style="margin-top:1rem;">
        <a href="download_report.php?format=pdf" class="btn btn-primary">Download PDF</a>
        <a href="download_report.php?format=excel" class="btn btn-success">Download Excel</a>
    </p>
</div>

<div class="card">
    <h3>Bookings by Month</h3>
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Month</th><th>Count</th><th>Total Amount</th></tr>
            </thead>
            <tbody>
                <?php foreach ($by_month as $row): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['month']); ?></td>
                        <td><?php echo (int)$row['count']; ?></td>
                        <td>₹<?php echo number_format($row['total'], 2); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'footer.php'; ?>
