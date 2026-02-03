<?php
$page_title = 'Home';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth.php';
requireLogin();
$stmt = $pdo->query("SELECT * FROM cars ORDER BY id DESC LIMIT 6");
$cars = $stmt->fetchAll();
require_once 'header.php';
?>
<section class="hero">
    <video class="hero__video" autoplay muted loop playsinline preload="metadata">
        <source src="../assets/videos/hero.mp4" type="video/mp4">
    </video>
    <div class="hero__overlay"></div>
    <div class="hero__content">
        <div class="hero__eyebrow">Ishwarpur Car Showroom</div>
        <h2 class="hero__title">Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?></h2>
        <p class="hero__subtitle">Explore the latest cars. Book instantly when available.</p>
        <div class="hero__actions">
            <a href="car_list.php" class="btn btn-primary">Browse Cars</a>
            <a href="my_bookings.php" class="btn btn-secondary">My Bookings</a>
        </div>
        <div class="hero__hint">To change the video: put your MP4 at <strong>assets/videos/hero.mp4</strong></div>
    </div>
</section>

<h3 class="section-title">Latest Cars</h3>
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