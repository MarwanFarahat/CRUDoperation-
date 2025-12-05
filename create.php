<?php
include './header.php';
include './config.php'; // $conn هنا PDO

$name = $description = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = $_POST['price'] ?? '';

    if ($name === '') $errors[] = "Name is required.";
    if ($price === '' || !is_numeric($price)) $errors[] = "Price must be a valid number.";

    if (empty($errors)) {
        try {
            $stmt = $conn->prepare("INSERT INTO products (name, description, price) VALUES (:name, :description, :price)");
            $stmt->execute([
                ':name' => $name,
                ':description' => $description,
                ':price' => $price
            ]);

            header('Location: ./index.php');
            exit();
        } catch (PDOException $e) {
            $errors[] = "Database error: " . $e->getMessage();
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
// لا حاجة لـ mysqli_close مع PDO
include './footer.php';
?>
