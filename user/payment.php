<?php
$page_title = 'Payment';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth.php';
requireLogin();
$booking_id = isset($_GET['booking_id']) ? (int)$_GET['booking_id'] : 0;
if ($booking_id <= 0) { header('Location: my_bookings.php'); exit; }
$stmt = $pdo->prepare("SELECT b.*, c.name as car_name, c.brand, c.model FROM bookings b JOIN cars c ON b.car_id = c.id WHERE b.id = ? AND b.user_id = ?");
$stmt->execute([$booking_id, getUserId()]);
$booking = $stmt->fetch();
if (!$booking) { header('Location: my_bookings.php'); exit; }
require_once 'header.php';
?>
<h2 class="page-title">Booking Confirmed</h2>
<div class="card">
    <p><strong>Car:</strong> <?php echo htmlspecialchars($booking['car_name'] . ' - ' . $booking['brand'] . ' ' . $booking['model']); ?></p>
    <p><strong>Total:</strong> ₹<?php echo number_format($booking['total_amount'], 2); ?></p>
    <p><strong>Advance Paid:</strong> ₹<?php echo number_format($booking['advance_amount'], 2); ?></p>
    <p><strong>Status:</strong> <?php echo htmlspecialchars($booking['status']); ?></p>
    <p>
        <a href="view_invoice.php?booking_id=<?php echo (int)$booking_id; ?>" class="btn btn-primary">View Invoice</a>
        <a href="download_invoice.php?booking_id=<?php echo (int)$booking_id; ?>" class="btn btn-success">Download PDF</a>
        <a href="my_bookings.php" class="btn btn-secondary">My Bookings</a>
    </p>
</div>
<?php require_once 'footer.php'; ?>
