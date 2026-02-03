<?php
/**
 * Admin - View all payments
 */
$page_title = 'Payments';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth.php';
requireAdmin();

$stmt = $pdo->query("
    SELECT p.*, b.user_id, b.car_id, b.booking_date, u.full_name as user_name, c.name as car_name
    FROM payments p
    JOIN bookings b ON p.booking_id = b.id
    JOIN users u ON b.user_id = u.id
    JOIN cars c ON b.car_id = c.id
    ORDER BY p.id DESC
");
$payments = $stmt->fetchAll();

require_once 'header.php';
?>

<h2 class="page-title">All Payments</h2>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Booking ID</th>
                    <th>Customer</th>
                    <th>Car</th>
                    <th>Amount</th>
                    <th>Type</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($payments)): ?>
                    <tr><td colspan="7">No payments found.</td></tr>
                <?php else: ?>
                    <?php foreach ($payments as $p): ?>
                        <tr>
                            <td><?php echo (int)$p['id']; ?></td>
                            <td><?php echo (int)$p['booking_id']; ?></td>
                            <td><?php echo htmlspecialchars($p['user_name']); ?></td>
                            <td><?php echo htmlspecialchars($p['car_name']); ?></td>
                            <td>₹<?php echo number_format($p['amount'], 2); ?></td>
                            <td><?php echo htmlspecialchars($p['payment_type'] ?? '—'); ?></td>
                            <td><?php echo htmlspecialchars($p['payment_date']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'footer.php'; ?>
