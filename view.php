<?php
include './header.php';
include './config.php';

if (!isset($_GET['id'])) {
    header('Location: ./index.php');
    exit;
}

$id = (int)$_GET['id'];

$stmt = $conn->prepare("SELECT * FROM products WHERE id = :id");
$stmt->execute([':id' => $id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    header('Location: ./index.php');
    exit;
}
?>

<h1><?= htmlspecialchars($product['name']) ?></h1>

<div class="card mt-3">
  <div class="card-body">
    <h5 class="card-title">
      <?= number_format($product['price'], 2) ?> USD
    </h5>

    <h6 class="text-muted">
      Added: <?= date('M j, Y', strtotime($product['created_at'])) ?>
    </h6>

    <h3 class="mt-4">Description</h3>
    <p><?= nl2br(htmlspecialchars($product['description'])) ?></p>

    <div class="mt-4">
      <a href="../index.php" class="btn btn-primary">Back</a>
      <a href="edit.php?id=<?= $product['id'] ?>" class="btn btn-warning">Edit</a>
    </div>
  </div>
</div>

<?php include './footer.php'; ?>
