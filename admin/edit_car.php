<?php
/**
 * Edit Car - Update car details and image
 */
$page_title = 'Edit Car';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth.php';
requireAdmin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header('Location: manage_cars.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM cars WHERE id = ?");
$stmt->execute([$id]);
$car = $stmt->fetch();
if (!$car) {
    header('Location: manage_cars.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $brand = trim($_POST['brand'] ?? '');
    $model = trim($_POST['model'] ?? '');
    $year = (int)($_POST['year'] ?? 0);
    $price = (float)($_POST['price'] ?? 0);
    $color = trim($_POST['color'] ?? '');
    $fuel_type = trim($_POST['fuel_type'] ?? '');
    $status = $_POST['status'] ?? 'available';
    $description = trim($_POST['description'] ?? '');

    if (empty($name) || empty($brand) || empty($model) || $year < 1900 || $price <= 0) {
        $error = 'Please fill Name, Brand, Model, valid Year and Price.';
    } else {
        $image_path = $car['image'];
        if (!empty($_FILES['image']['name']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = __DIR__ . '/../images/cars/';
            if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);
            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif'])) {
                $filename = 'car_' . time() . '_' . uniqid() . '.' . $ext;
                $target = $upload_dir . $filename;
                if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
                    $image_path = 'images/cars/' . $filename;
                }
            }
        }

        $stmt = $pdo->prepare("UPDATE cars SET name=?, brand=?, model=?, year=?, price=?, color=?, fuel_type=?, image=?, status=?, description=? WHERE id=?");
        $stmt->execute([$name, $brand, $model, $year, $price, $color, $fuel_type, $image_path, $status, $description, $id]);
        $success = 'Car updated. <a href="manage_cars.php">Back to list</a>';
        $car = array_merge($car, $_POST);
        $car['image'] = $image_path;
    }
}

require_once 'header.php';
?>

<h2 class="page-title">Edit Car</h2>

<?php if ($error): ?><div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
<?php if ($success): ?><div class="alert alert-success"><?php echo $success; ?></div><?php endif; ?>

<div class="card">
    <form method="POST" action="" enctype="multipart/form-data">
        <div class="form-group">
            <label for="name">Car Name *</label>
            <input type="text" id="name" name="name" required value="<?php echo htmlspecialchars($car['name']); ?>">
        </div>
        <div class="form-group">
            <label for="brand">Brand *</label>
            <input type="text" id="brand" name="brand" required value="<?php echo htmlspecialchars($car['brand']); ?>">
        </div>
        <div class="form-group">
            <label for="model">Model *</label>
            <input type="text" id="model" name="model" required value="<?php echo htmlspecialchars($car['model']); ?>">
        </div>
        <div class="form-group">
            <label for="year">Year *</label>
            <input type="number" id="year" name="year" required min="1900" max="2030" value="<?php echo (int)$car['year']; ?>">
        </div>
        <div class="form-group">
            <label for="price">Price (₹) *</label>
            <input type="number" id="price" name="price" required step="0.01" min="0" value="<?php echo htmlspecialchars($car['price']); ?>">
        </div>
        <div class="form-group">
            <label for="color">Color</label>
            <input type="text" id="color" name="color" value="<?php echo htmlspecialchars($car['color'] ?? ''); ?>">
        </div>
        <div class="form-group">
            <label for="fuel_type">Fuel Type</label>
            <input type="text" id="fuel_type" name="fuel_type" value="<?php echo htmlspecialchars($car['fuel_type'] ?? ''); ?>">
        </div>
        <div class="form-group">
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="available" <?php echo ($car['status'] ?? '') === 'available' ? 'selected' : ''; ?>>Available</option>
                <option value="booked" <?php echo ($car['status'] ?? '') === 'booked' ? 'selected' : ''; ?>>Booked</option>
                <option value="sold" <?php echo ($car['status'] ?? '') === 'sold' ? 'selected' : ''; ?>>Sold</option>
            </select>
        </div>
        <div class="form-group">
            <label for="image">Car Image</label>
            <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/gif">
            <?php if (!empty($car['image'])): ?>
                <p>Current: <img src="../<?php echo htmlspecialchars($car['image']); ?>" alt="" class="img-preview"></p>
            <?php endif; ?>
        </div>
        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description"><?php echo htmlspecialchars($car['description'] ?? ''); ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Update Car</button>
        <a href="manage_cars.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<?php require_once 'footer.php'; ?>
