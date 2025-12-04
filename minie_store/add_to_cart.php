<?php
session_start();

$product_id = $_POST['product_id'] ?? null;
$qty = $_POST['qty'] ?? 1;

if (!$product_id) {
    header("Location: index.php");
    exit;
}

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (isset($_SESSION['cart'][$product_id])) {
    $_SESSION['cart'][$product_id] += $qty;
} else {
    $_SESSION['cart'][$product_id] = $qty;
}

$_SESSION['cart_success'] = "Produk berhasil masuk ke keranjang! 💕";

header("Location: product.php?id=" . $product_id);
exit;
