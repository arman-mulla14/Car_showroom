<?php
/**
 * Add Car - Simple form to add new car with image upload
 * Image stored in images/cars/ folder
 */
$page_title = 'Add Car';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth.php';
requireAdmin();

$error = '';
$success = '';

// Handle form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $brand = trim($_POST['brand'] ?? '');
    $model = trim($_POST['model'] ?? '');
    $year = (int)($_POST['year'] ?? 0);
    $price = (float)($_POST['price'] ?? 0);
    $color = trim($_POST['color'] ?? '');
    $fuel_type = trim($_POST['fuel_type'] ?? '');
    $description = trim($_POST['description'] ?? '');

    // Validation
    if (empty($name) || empty($brand) || empty($model) || $year < 1900 || $price <= 0) {
        $error = 'Please fill Name, Brand, Model, valid Year and Price.';
    } else {
        // Handle image upload
        $image_path = null;
        if (!empty($_FILES['image']['name']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = __DIR__ . '/../images/cars/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'gif'];
            if (in_array($ext, $allowed)) {
                $filename = 'car_' . time() . '_' . uniqid() . '.' . $ext;
                $target = $upload_dir . $filename;
                if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
                    $image_path = 'images/cars/' . $filename;
                }
            }
        }

        // Insert car
        $stmt = $pdo->prepare("INSERT INTO cars (name, brand, model, year, price, color, fuel_type, image, description) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$name, $brand, $model, $year, $price, $color, $fuel_type, $image_path, $description]);
        $success = 'Car added successfully. <a href="manage_cars.php">View cars</a>';
    }
}

require_once 'header.php';
?>

<h2 class="page-title">Add New Car</h2>

<?php if ($error): ?>
    <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>
<?php if ($success): ?>
    <div class="alert alert-success"><?php echo $success; ?></div>
<?php endif; ?>

<div class="card">
    <form method="POST" action="" enctype="multipart/form-data">
        <div class="form-group">
            <label for="name">Car Name *</label>
            <input type="text" id="name" name="name" required value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
        </div>
        <div class="form-group">
            <label for="brand">Brand *</label>
            <input type="text" id="brand" name="brand" required value="<?php echo htmlspecialchars($_POST['brand'] ?? ''); ?>">
        </div>
        <div class="form-group">
            <label for="model">Model *</label>
            <input type="text" id="model" name="model" required value="<?php echo htmlspecialchars($_POST['model'] ?? ''); ?>">
        </div>
        <div class="form-group">
            <label for="year">Year *</label>
            <input type="number" id="year" name="year" required min="1900" max="2030" value="<?php echo htmlspecialchars($_POST['year'] ?? date('Y')); ?>">
        </div>
        <div class="form-group">
            <label for="price">Price (₹) *</label>
            <input type="number" id="price" name="price" required step="0.01" min="0" value="<?php echo htmlspecialchars($_POST['price'] ?? ''); ?>">
        </div>
        <div class="form-group">
            <label for="color">Color</label>
            <input type="text" id="color" name="color" value="<?php echo htmlspecialchars($_POST['color'] ?? ''); ?>">
        </div>
        <div class="form-group">
            <label for="fuel_type">Fuel Type</label>
            <input type="text" id="fuel_type" name="fuel_type" placeholder="Petrol / Diesel / Electric" value="<?php echo htmlspecialchars($_POST['fuel_type'] ?? ''); ?>">
        </div>
        <div class="form-group">
            <label for="image">Car Image</label>
            <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/gif">
        </div>
        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description"><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Add Car</button>
        <a href="manage_cars.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<?php require_once 'footer.php'; ?>
