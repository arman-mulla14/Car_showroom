<?php
$page_title = 'My Bookings';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth.php';
requireLogin();
$stmt = $pdo->prepare("SELECT b.*, c.name as car_name, c.brand, c.model FROM bookings b JOIN cars c ON b.car_id = c.id WHERE b.user_id = ? ORDER BY b.id DESC");
$stmt->execute([getUserId()]);
$bookings = $stmt->fetchAll();
require_once 'header.php';
?>
<h2 class="page-title">My Bookings</h2>
<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>ID</th><th>Car</th><th>Date</th><th>Advance</th><th>Total</th><th>Status</th><th>Actions</th></tr>
            </thead>
            <tbody>
                <?php if (empty($bookings)): ?>
                    <tr><td colspan="7">No bookings yet. <a href="car_list.php">Browse cars</a></td></tr>
                <?php else: ?>
                    <?php foreach ($bookings as $b): ?>
                        <tr>
                            <td><?php echo (int)$b['id']; ?></td>
                            <td><?php echo htmlspecialchars($b['car_name'] . ' ' . $b['brand'] . ' ' . $b['model']); ?></td>
                            <td><?php echo htmlspecialchars($b['booking_date']); ?></td>
                            <td>₹<?php echo number_format($b['advance_amount'], 2); ?></td>
                            <td>₹<?php echo number_format($b['total_amount'], 2); ?></td>
                            <td><?php echo htmlspecialchars($b['status']); ?></td>
                            <td>
                                <a href="view_invoice.php?booking_id=<?php echo (int)$b['id']; ?>" class="btn btn-primary btn-sm">Invoice</a>
                                <a href="download_invoice.php?booking_id=<?php echo (int)$b['id']; ?>" class="btn btn-success btn-sm">PDF</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once 'footer.php'; ?>
