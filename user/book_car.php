<?php
$page_title = 'Book Car';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth.php';
requireLogin();
$car_id = isset($_GET['car_id']) ? (int)$_GET['car_id'] : 0;
if ($car_id <= 0) { header('Location: car_list.php'); exit; }
$stmt = $pdo->prepare("SELECT * FROM cars WHERE id = ? AND status = 'available'");
$stmt->execute([$car_id]);
$car = $stmt->fetch();
if (!$car) { header('Location: car_list.php'); exit; }
$error = ''; $success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $advance = (float)($_POST['advance_amount'] ?? 0);
    $notes = trim($_POST['notes'] ?? '');
    $total = (float)$car['price'];
    if ($advance < 0) $advance = 0;
    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare("INSERT INTO bookings (user_id, car_id, booking_date, advance_amount, total_amount, status, notes) VALUES (?, ?, CURDATE(), ?, ?, 'confirmed', ?)");
        $stmt->execute([getUserId(), $car_id, $advance, $total, $notes]);
        $booking_id = $pdo->lastInsertId();
        if ($advance > 0) {
            $stmt = $pdo->prepare("INSERT INTO payments (booking_id, amount, payment_type) VALUES (?, ?, 'Advance')");
            $stmt->execute([$booking_id, $advance]);
        }
        $pdo->prepare("UPDATE cars SET status = 'booked' WHERE id = ?")->execute([$car_id]);
        $inv_num = 'INV-' . date('Ymd') . '-' . $booking_id;
        $pdo->prepare("INSERT INTO invoices (booking_id, invoice_number, total_amount) VALUES (?, ?, ?)")->execute([$booking_id, $inv_num, $total]);
        $pdo->commit();
        header('Location: payment.php?booking_id=' . $booking_id);
        exit;
    } catch (Exception $e) {
        $pdo->rollBack();
        $error = 'Booking failed. Try again.';
    }
}
require_once 'header.php';
?>
<h2 class="page-title">Book: <?php echo htmlspecialchars($car['name']); ?></h2>
<?php if ($error): ?><div class="alert alert-error"><?php echo $error; ?></div><?php endif; ?>
<div class="card">
    <p><strong>Total Price:</strong> ₹<?php echo number_format($car['price'], 2); ?></p>
    <form method="POST" action="">
        <div class="form-group">
            <label for="advance_amount">Advance Amount (₹)</label>
            <input type="number" id="advance_amount" name="advance_amount" step="0.01" min="0" value="0">
        </div>
        <div class="form-group">
            <label for="notes">Notes</label>
            <textarea id="notes" name="notes"></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Confirm Booking</button>
        <a href="car_details.php?id=<?php echo (int)$car['id']; ?>" class="btn btn-secondary">Cancel</a>
    </form>
</div>
<?php require_once 'footer.php'; ?>
