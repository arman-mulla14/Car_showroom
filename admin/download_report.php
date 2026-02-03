<?php
/**
 * Download report as PDF (HTML) or Excel (CSV)
 */
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth.php';
requireAdmin();
$format = $_GET['format'] ?? 'pdf';
if ($format === 'excel') {
    $stmt = $pdo->query("SELECT COUNT(*) as c FROM cars");
    $total_cars = $stmt->fetch()['c'];
    $stmt = $pdo->query("SELECT COUNT(*) as c FROM bookings");
    $total_bookings = $stmt->fetch()['c'];
    $stmt = $pdo->query("SELECT COALESCE(SUM(amount), 0) as s FROM payments");
    $total_payments = $stmt->fetch()['s'];
    $stmt = $pdo->query("SELECT COALESCE(SUM(total_amount), 0) as s FROM bookings WHERE status = 'completed'");
    $total_sales = $stmt->fetch()['s'];
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="Ishwarpur_Report_' . date('Y-m-d') . '.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['Report', 'Ishwarpur Car Showroom', date('Y-m-d')]);
    fputcsv($out, []);
    fputcsv($out, ['Total Cars', $total_cars]);
    fputcsv($out, ['Total Bookings', $total_bookings]);
    fputcsv($out, ['Advance Collected', $total_payments]);
    fputcsv($out, ['Total Sales', $total_sales]);
    fclose($out);
    exit;
}
// PDF = HTML attachment (user can print to PDF)
$stmt = $pdo->query("SELECT COUNT(*) as c FROM cars");
$total_cars = $stmt->fetch()['c'];
$stmt = $pdo->query("SELECT COUNT(*) as c FROM bookings");
$total_bookings = $stmt->fetch()['c'];
$stmt = $pdo->query("SELECT COALESCE(SUM(amount), 0) as s FROM payments");
$total_payments = $stmt->fetch()['s'];
$stmt = $pdo->query("SELECT COALESCE(SUM(total_amount), 0) as s FROM bookings WHERE status = 'completed'");
$total_sales = $stmt->fetch()['s'];
$stmt = $pdo->query("SELECT DATE_FORMAT(booking_date, '%Y-%m') as month, COUNT(*) as count, SUM(total_amount) as total FROM bookings GROUP BY 1 ORDER BY 1 DESC LIMIT 12");
$by_month = $stmt->fetchAll();
header('Content-Type: text/html; charset=utf-8');
header('Content-Disposition: attachment; filename="Ishwarpur_Report_' . date('Y-m-d') . '.html"');
?>
<!DOCTYPE html>
<html><head><meta charset="UTF-8"><title>Report</title></head>
<body style="font-family:Segoe UI,sans-serif;padding:2rem;">
<h1>Ishwarpur Car Showroom - Report</h1>
<p>Generated: <?php echo date('Y-m-d H:i'); ?></p>
<table border="1" cellpadding="8" style="border-collapse:collapse;">
<tr><th>Total Cars</th><td><?php echo (int)$total_cars; ?></td></tr>
<tr><th>Total Bookings</th><td><?php echo (int)$total_bookings; ?></td></tr>
<tr><th>Advance Collected</th><td>₹<?php echo number_format($total_payments, 2); ?></td></tr>
<tr><th>Total Sales</th><td>₹<?php echo number_format($total_sales, 2); ?></td></tr>
</table>
<h3>Bookings by Month</h3>
<table border="1" cellpadding="8" style="border-collapse:collapse;">
<tr><th>Month</th><th>Count</th><th>Total</th></tr>
<?php foreach ($by_month as $r): ?>
<tr><td><?php echo htmlspecialchars($r['month']); ?></td><td><?php echo (int)$r['count']; ?></td><td>₹<?php echo number_format($r['total'], 2); ?></td></tr>
<?php endforeach; ?>
</table>
</body></html>
