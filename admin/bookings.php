<?php
/**
 * Admin - View all bookings
 */
$page_title = 'Bookings';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth.php';
requireAdmin();

// Fetch bookings with user and car details
$stmt = $pdo->query("
    SELECT b.*, u.full_name as user_name, u.username, c.name as car_name, c.brand, c.model
    FROM bookings b
    JOIN users u ON b.user_id = u.id
    JOIN cars c ON b.car_id = c.id
    ORDER BY b.id DESC
");
$bookings = $stmt->fetchAll();

require_once 'header.php';
?>

<h2 class="page-title">All Bookings</h2>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Customer</th>
                    <th>Car</th>
                    <th>Booking Date</th>
                    <th>Advance</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($bookings)): ?>
                    <tr><td colspan="8">No bookings found.</td></tr>
                <?php else: ?>
                    <?php foreach ($bookings as $b): ?>
                        <tr>
                            <td><?php echo (int)$b['id']; ?></td>
                            <td><?php echo htmlspecialchars($b['user_name']); ?> (<?php echo htmlspecialchars($b['username']); ?>)</td>
                            <td><?php echo htmlspecialchars($b['car_name'] . ' - ' . $b['brand'] . ' ' . $b['model']); ?></td>
                            <td><?php echo htmlspecialchars($b['booking_date']); ?></td>
                            <td>₹<?php echo number_format($b['advance_amount'], 2); ?></td>
                            <td>₹<?php echo number_format($b['total_amount'], 2); ?></td>
                            <td><?php echo htmlspecialchars($b['status']); ?></td>
                            <td>
                                <a href="view_invoice.php?booking_id=<?php echo (int)$b['id']; ?>" class="btn btn-primary btn-sm">Invoice</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'footer.php'; ?>
