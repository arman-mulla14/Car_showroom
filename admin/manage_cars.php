<?php
/**
 * Manage Cars - List all cars with Edit and Delete
 */
$page_title = 'Manage Cars';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth.php';
requireAdmin();

// Handle delete
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM cars WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: manage_cars.php?msg=deleted');
    exit;
}

// Fetch all cars
$stmt = $pdo->query("SELECT * FROM cars ORDER BY id DESC");
$cars = $stmt->fetchAll();

require_once 'header.php';
?>

<h2 class="page-title">Manage Cars</h2>

<?php if (isset($_GET['msg']) && $_GET['msg'] === 'deleted'): ?>
    <div class="alert alert-success">Car deleted successfully.</div>
<?php endif; ?>

<div class="card">
    <p><a href="add_car.php" class="btn btn-primary">Add New Car</a></p>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Brand</th>
                    <th>Model</th>
                    <th>Year</th>
                    <th>Price</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($cars)): ?>
                    <tr><td colspan="9">No cars found.</td></tr>
                <?php else: ?>
                    <?php foreach ($cars as $car): ?>
                        <tr>
                            <td><?php echo (int)$car['id']; ?></td>
                            <td>
                                <?php if (!empty($car['image'])): ?>
                                    <img src="../<?php echo htmlspecialchars($car['image']); ?>" alt="" style="width:60px;height:45px;object-fit:cover;">
                                <?php else: ?>
                                    —
                                <?php endif; ?>
                            </td>
                            <td><?php echo htmlspecialchars($car['name']); ?></td>
                            <td><?php echo htmlspecialchars($car['brand']); ?></td>
                            <td><?php echo htmlspecialchars($car['model']); ?></td>
                            <td><?php echo (int)$car['year']; ?></td>
                            <td>₹<?php echo number_format($car['price'], 2); ?></td>
                            <td><?php echo htmlspecialchars($car['status']); ?></td>
                            <td>
                                <a href="edit_car.php?id=<?php echo (int)$car['id']; ?>" class="btn btn-primary btn-sm">Edit</a>
                                <a href="manage_cars.php?delete=<?php echo (int)$car['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this car?');">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'footer.php'; ?>
