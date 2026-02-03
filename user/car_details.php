<?php
$page_title = 'Car Details';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth.php';
requireLogin();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) { header('Location: car_list.php'); exit; }
$stmt = $pdo->prepare("SELECT * FROM cars WHERE id = ?");
$stmt->execute([$id]);
$car = $stmt->fetch();
if (!$car) { header('Location: car_list.php'); exit; }
require_once 'header.php';
?>
<h2 class="page-title"><?php echo htmlspecialchars($car['name']); ?></h2>
<div class="card">
    <div style="display:flex;gap:1.5rem;flex-wrap:wrap;">
        <div style="flex:0 0 280px;">
            <?php if (!empty($car['image'])): ?>
                <img src="../<?php echo htmlspecialchars($car['image']); ?>" alt="" style="width:100%;max-height:220px;object-fit:cover;border-radius:6px;">
            <?php else: ?>
                <div style="width:100%;height:200px;background:#eee;border-radius:6px;display:flex;align-items:center;justify-content:center;color:#999;">No Image</div>
            <?php endif; ?>
        </div>
        <div style="flex:1;min-width:200px;">
            <p><strong>Brand:</strong> <?php echo htmlspecialchars($car['brand']); ?></p>
            <p><strong>Model:</strong> <?php echo htmlspecialchars($car['model']); ?></p>
            <p><strong>Year:</strong> <?php echo (int)$car['year']; ?></p>
            <p><strong>Price:</strong> <span class="car-price">₹<?php echo number_format($car['price'], 2); ?></span></p>
            <p><strong>Status:</strong> <?php echo htmlspecialchars($car['status'] ?? ''); ?></p>
            <?php if (!empty($car['color'])): ?><p><strong>Color:</strong> <?php echo htmlspecialchars($car['color']); ?></p><?php endif; ?>
            <?php if (!empty($car['fuel_type'])): ?><p><strong>Fuel:</strong> <?php echo htmlspecialchars($car['fuel_type']); ?></p><?php endif; ?>
            <?php if (!empty($car['description'])): ?><p><strong>Description:</strong> <?php echo nl2br(htmlspecialchars($car['description'])); ?></p><?php endif; ?>
            <?php if (($car['status'] ?? '') === 'available'): ?>
                <a href="book_car.php?car_id=<?php echo (int)$car['id']; ?>" class="btn btn-primary" style="margin-top:1rem;">Book This Car</a>
            <?php else: ?>
                <div class="alert" style="margin-top:1rem;">This car is not available for booking right now.</div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php require_once 'footer.php'; ?>
