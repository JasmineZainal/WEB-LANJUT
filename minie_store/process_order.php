<?php
session_start();
require_once __DIR__ . '/config.php';

$cart = $_SESSION['cart'] ?? [];

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($cart)) {
    header("Location: index.php");
    exit;
}

$customer_id = 1; // sementara pakai 1 dulu
$notes = $_POST['notes'] ?? '';
$total = 0;

// Hitung total harga
foreach ($cart as $product_id => $qty) {

    $stmt = $mysqli->prepare("SELECT price FROM products WHERE id=?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $product = $stmt->get_result()->fetch_assoc();

    if (!$product) continue;

    $total += $product['price'] * $qty;
}

// Simpan ke tabel orders
$stmt = $mysqli->prepare("
    INSERT INTO orders (customer_id, order_date, total_price, status, notes)
    VALUES (?, NOW(), ?, 'pending', ?)
");
$stmt->bind_param("iis", $customer_id, $total, $notes);
$stmt->execute();

$order_id = $stmt->insert_id;

// Simpan ke tabel order_items
foreach ($cart as $product_id => $qty) {

    // Ambil harga produk
    $stmt = $mysqli->prepare("SELECT price FROM products WHERE id=?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $product = $stmt->get_result()->fetch_assoc();

    if (!$product) continue;

    $price = $product['price'];

    // INSERT ke order_items sesuai struktur tabelmu
    $stmt = $mysqli->prepare("
        INSERT INTO order_items (order_id, product_id, qty, price, created_at)
        VALUES (?, ?, ?, ?, NOW())
    ");
    $stmt->bind_param("iiii", $order_id, $product_id, $qty, $price);
    $stmt->execute();
}

// Kosongkan cart setelah checkout
unset($_SESSION['cart']);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pesanan Berhasil</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

<div class="bg-white p-8 rounded shadow text-center max-w-md">

    <h1 class="text-2xl font-bold mb-3 text-green-600">✅ Pesanan Berhasil!</h1>

    <p class="mb-2">Order ID: <b>#<?= $order_id ?></b></p>
    <p class="mb-4">Total: <b>Rp <?= number_format($total,0,',','.') ?></b></p>

    <a href="index.php"
       class="inline-block mt-4 px-6 py-2 bg-pink-500 text-white rounded hover:bg-pink-600">
        Kembali ke Toko
    </a>

</div>

</body>
</html>
