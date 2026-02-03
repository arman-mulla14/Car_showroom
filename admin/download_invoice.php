<?php
/**
 * Download invoice as HTML (open in browser and use Print to PDF)
 */
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../includes/invoice_data.php';
requireAdmin();
$booking_id = isset($_GET['booking_id']) ? (int)$_GET['booking_id'] : 0;
if ($booking_id <= 0) { header('Location: bookings.php'); exit; }
$inv = getInvoiceData($pdo, $booking_id);
if (!$inv) { header('Location: bookings.php'); exit; }
if (empty($inv['invoice_number'])) $inv['invoice_number'] = 'INV-' . $booking_id;
$filename = 'Invoice_' . $inv['invoice_number'] . '.html';
header('Content-Type: text/html; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
?>
<!DOCTYPE html>
<html><head><meta charset="UTF-8"><title>Invoice <?php echo htmlspecialchars($inv['invoice_number']); ?></title></head>
<body style="font-family:Segoe UI,sans-serif;padding:2rem;">
<h1>Ishwarpur Car Showroom</h1>
<p><strong>Invoice No:</strong> <?php echo htmlspecialchars($inv['invoice_number']); ?> | <strong>Date:</strong> <?php echo htmlspecialchars($inv['booking_date']); ?></p>
<p><strong>Customer:</strong> <?php echo htmlspecialchars($inv['user_name']); ?> | <?php echo htmlspecialchars($inv['email'] ?? ''); ?> | <?php echo htmlspecialchars($inv['phone'] ?? ''); ?></p>
<table border="1" cellpadding="8" style="border-collapse:collapse;">
<tr><th>Car</th><td><?php echo htmlspecialchars($inv['car_name'] . ' - ' . $inv['brand'] . ' ' . $inv['model']); ?></td></tr>
<tr><th>Advance</th><td>₹<?php echo number_format($inv['advance_amount'], 2); ?></td></tr>
<tr><th>Total</th><td>₹<?php echo number_format($inv['total_amount'], 2); ?></td></tr>
</table>
<p style="margin-top:2rem;">Thank you for your business.</p>
</body></html>
