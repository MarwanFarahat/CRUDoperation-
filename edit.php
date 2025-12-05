<?php
include './header.php';
include './config.php';

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$id = (int)$_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM products WHERE id = $id");
$product = mysqli_fetch_assoc($result);

if (!$product) {
    header('Location: index.php');
    exit;
}

$name = $product['name'];
$description = $product['description'];
$price = $product['price'];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = $_POST['price'] ?? '';

    if ($name === '') {
        $errors[] = "Name is required.";
    }

    if ($price === '' || !is_numeric($price)) {
        $errors[] = "Price must be a valid number.";
    }

    if (empty($errors)) {
        $stmt = mysqli_prepare($conn,
            "UPDATE products SET name = ?, description = ?, price = ? WHERE id = ?"
        );
        mysqli_stmt_bind_param($stmt, "ssdi", $name, $description, $price, $id);

        $ok = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        if ($ok) {
            header('Location: index.php');
            exit;
        } else {
            $errors[] = "Database error: " . mysqli_error($conn);
        }
    }
}
?>

<h2>Edit Product</h2>

<?php if (!empty($errors)): ?>
  <div class="alert alert-danger">
    <ul>
      <?php foreach ($errors as $e) echo "<li>" . htmlspecialchars($e) . "</li>"; ?>
    </ul>
  </div>
<?php endif; ?>

<form method="POST">
    <div class="mb-3">
        <label class="form-label">Product Name</label>
        <input type="text" class="form-control" name="name"
               value="<?= htmlspecialchars($name) ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea class="form-control" name="description" rows="3">
            <?= htmlspecialchars($description) ?>
        </textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Price</label>
        <input type="text" class="form-control" name="price"
               value="<?= htmlspecialchars($price) ?>" required>
    </div>

    <button type="submit" class="btn btn-primary">Update Product</button>
</form>

<?php include './footer.php'; ?>
