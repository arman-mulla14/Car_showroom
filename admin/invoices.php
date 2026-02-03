<?php
/**
 * Admin - View all invoices
 */
$page_title = 'Invoices';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth.php';
requireAdmin();

$stmt = $pdo->query("
    SELECT i.*, b.user_id, b.car_id, b.booking_date, b.total_amount,
           u.full_name as user_name, u.username, c.name as car_name
    FROM invoices i
    JOIN bookings b ON i.booking_id = b.id
    JOIN users u ON b.user_id = u.id
    JOIN cars c ON b.car_id = c.id
    ORDER BY i.id DESC
");
$invoices = $stmt->fetchAll();

require_once 'header.php';
?>

<h2 class="page-title">All Invoices</h2>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Invoice No</th>
                    <th>Customer</th>
                    <th>Car</th>
                    <th>Booking Date</th>
                    <th>Amount</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($invoices)): ?>
                    <tr><td colspan="7">No invoices found.</td></tr>
                <?php else: ?>
                    <?php foreach ($invoices as $inv): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($inv['invoice_number']); ?></td>
                            <td><?php echo htmlspecialchars($inv['user_name']); ?></td>
                            <td><?php echo htmlspecialchars($inv['car_name']); ?></td>
                            <td><?php echo htmlspecialchars($inv['booking_date']); ?></td>
                            <td>₹<?php echo number_format($inv['total_amount'], 2); ?></td>
                            <td><?php echo htmlspecialchars($inv['created_at']); ?></td>
                            <td>
                                <a href="view_invoice.php?booking_id=<?php echo (int)$inv['booking_id']; ?>" class="btn btn-primary btn-sm">View</a>
                                <a href="download_invoice.php?booking_id=<?php echo (int)$inv['booking_id']; ?>" class="btn btn-success btn-sm">Download PDF</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'footer.php'; ?>
