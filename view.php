<?php
// products/view.php

//  تضمين الملفات المشتركة
include './header.php';
include './config.php';

//  التأكد إن المستخدم جاي ومعاه ID
if (!isset($_GET['id'])) {
    header('Location: ./index.php');
    exit;
}

//  قراءة الـ ID وتحويله لرقم
$id = (int)$_GET['id'];

// 🔍 تنفيذ الاستعلام
$result = mysqli_query($conn, "SELECT * FROM products WHERE id = $id");

//  جلب صف المنتج من قاعدة البيانات
$product = mysqli_fetch_assoc($result);

// ❌ لو المنتج مش موجود، يرجع للصفحة الرئيسية
if (!$product) {
    header('Location: ./index.php');
    exit;
}
?>

<!--  عرض تفاصيل المنتج -->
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
      <a href="edit.ph
