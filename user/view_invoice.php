<?php
$page_title = 'View Invoice';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../includes/invoice_data.php';
requireLogin();
$booking_id = isset($_GET['booking_id']) ? (int)$_GET['booking_id'] : 0;
if ($booking_id <= 0) { header('Location: my_bookings.php'); exit; }
$inv = getInvoiceData($pdo, $booking_id);
if (!$inv || (int)$inv['user_id'] !== (int)getUserId()) { header('Location: my_bookings.php'); exit; }
if (empty($inv['invoice_number'])) $inv['invoice_number'] = 'INV-' . $booking_id;
require_once 'header.php';
?>
<h2 class="page-title">Invoice <?php echo htmlspecialchars($inv['invoice_number']); ?></h2>
<div class="card invoice-box">
    <h1>Ishwarpur Car Showroom</h1>
    <p><strong>Invoice No:</strong> <?php echo htmlspecialchars($inv['invoice_number']); ?></p>
    <p><strong>Date:</strong> <?php echo htmlspecialchars($inv['booking_date']); ?></p>
    <hr>
    <p><strong>Customer:</strong> <?php echo htmlspecialchars($inv['user_name']); ?></p>
    <p><strong>Email:</strong> <?php echo htmlspecialchars($inv['email'] ?? '—'); ?></p>
    <p><strong>Phone:</strong> <?php echo htmlspecialchars($inv['phone'] ?? '—'); ?></p>
    <hr>
    <table class="invoice-table" style="width:100%;border-collapse:collapse;">
        <tr><th style="text-align:left;padding:8px;">Car</th><td><?php echo htmlspecialchars($inv['car_name'] . ' - ' . $inv['brand'] . ' ' . $inv['model'] . ' (' . $inv['year'] . ')'); ?></td></tr>
        <tr><th style="text-align:left;padding:8px;">Advance Paid</th><td>₹<?php echo number_format($inv['advance_amount'], 2); ?></td></tr>
        <tr><th style="text-align:left;padding:8px;">Total Amount</th><td>₹<?php echo number_format($inv['total_amount'], 2); ?></td></tr>
    </table>
    <p class="no-print" style="margin-top:1rem;">
        <button onclick="window.print()" class="btn btn-primary">Print</button>
        <a href="download_invoice.php?booking_id=<?php echo (int)$booking_id; ?>" class="btn btn-success">Download</a>
        <a href="my_bookings.php" class="btn btn-secondary">Back</a>
    </p>
</div>
<?php require_once 'footer.php'; ?>
