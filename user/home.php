<?php
$page_title = 'Home';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth.php';
requireLogin();
$stmt = $pdo->query("SELECT * FROM cars ORDER BY id DESC LIMIT 6");
$cars = $stmt->fetchAll();
require_once 'header.php';
?>
<h2 class="page-title">Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?></h2>
<p>Browse cars and book when available.</p>
<div class="car-grid" style="margin-top:1.5rem;">
    <?php foreach ($cars as $c): ?>
        <div class="car-card">
            <img src="../<?php echo !empty($c['image']) ? htmlspecialchars($c['image']) : 'assets/images/placeholder.png'; ?>"
                alt=""
                onerror="this.src='data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 width=%22200%22 height=%22150%22><rect fill=%22%23ddd%22 width=%22200%22 height=%22150%22/><text x=%2250%25%22 y=%2250%25%22 fill=%22%23999%22 text-anchor=%22middle%22 dy=%22.3em%22>No Image</text></svg>'">
            <div class="car-info">
                <div class="car-name"><?php echo htmlspecialchars($c['name']); ?></div>
                <div class="car-price">₹<?php echo number_format($c['price'], 2); ?></div>
                <div class="car-meta"><?php echo htmlspecialchars($c['brand'] . ' ' . $c['model'] . ' • ' . $c['year']); ?>
                </div>
                <div class="car-meta">Status: <?php echo htmlspecialchars($c['status']); ?></div>
                <?php if (($c['status'] ?? '') === 'available'): ?>
                    <a href="car_details.php?id=<?php echo (int) $c['id']; ?>" class="btn btn-primary">View & Book</a>
                <?php else: ?>
                    <a href="car_details.php?id=<?php echo (int) $c['id']; ?>" class="btn btn-secondary">View Details</a>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<p><a href="car_list.php" class="btn btn-primary">View All Cars</a></p>
<?php require_once 'footer.php'; ?>