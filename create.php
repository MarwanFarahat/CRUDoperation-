<?php
include './header.php';
include './config.php';

$name = $description = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = $_POST['price'] ?? '';

    if ($name === '') $errors[] = "Name is required.";
    if ($price === '' || !is_numeric($price)) $errors[] = "Price must be a valid number.";

    if (empty($errors)) {
        $stmt = mysqli_prepare($conn, "INSERT INTO products (name, description, price) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssd", $name, $description, $price);
        $ok = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        if ($ok) {
            header('Location: ./index.php');
            exit();
        } else {
            $errors[] = "Database error: " . mysqli_error($conn);
        }
    }
}
?>

<h2>Add New Product</h2>

<?php if (!empty($errors)): ?>
  <div class="alert alert-danger">
    <ul><?php foreach ($errors as $e) echo "<li>" . htmlspecialchars($e) . "</li>"; ?></ul>
  </div>
<?php endif; ?>

<form method="POST">
    <div class="mb-3">
        <label class="form-label">Product Name</label>
        <input type="text" class="form-control" name="name" value="<?= htmlspecialchars($name) ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea class="form-control" name="description" rows="3"><?= htmlspecialchars($description) ?></textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Price</label>
        <input type="number" step="0.01" class="form-control" name="price" value="<?= htmlspecialchars($_POST['price'] ?? '') ?>" required>
    </div>

    <button type="submit" class="btn btn-primary">Submit</button>
    <a href="./index.php" class="btn btn-secondary">Cancel</a>
</form>

<?php
mysqli_close($conn);
include './footer.php';
?>
