<?php
session_start();
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';

$cart = $_SESSION['cart'] ?? [];

include __DIR__ . '/assets/header_front.php';?>

<h2 class="text-2xl font-bold mb-6">Keranjang Belanja</h2>

<?php if (empty($cart)): ?>

<!-- ===== KERANJANG KOSONG ===== -->
<div class="flex flex-col items-center justify-center text-center mt-16">

   <img src="/minie_store/img/cart_empty.png" 
        alt="Keranjang kosong"
        class="w-40 mb-6">

    <h3 class="text-xl font-bold text-pink-500">
        Keranjang kamu masih kosong 🥺
    </h3>

    <p class="text-gray-500 mb-5">
        Yuk cari outfit kece dulu~
    </p>

    <a href="index.php" 
       class="flex items-center gap-2 px-6 py-3 
              bg-gradient-to-r from-pink-500 to-pink-400
              text-white rounded-full shadow-lg 
              hover:scale-105 transition font-semibold">

        🛍 Belanja Sekarang
    </a>
</div>

<?php else: ?>

<!-- ===== ISI KERANJANG ADA ===== -->
<div class="grid grid-cols-1 gap-4">

<?php
$total = 0;

foreach ($cart as $product_id => $qty):

    $stmt = $mysqli->prepare("SELECT * FROM products WHERE id=?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $product = $stmt->get_result()->fetch_assoc();

    if (!$product) continue;

    $subtotal = $product['price'] * $qty;
    $total += $subtotal;

    $img = $product['photo'] && file_exists(__DIR__ . '/' . ltrim($product['photo'], '/'))
        ? $product['photo']
        : "assets/img/no-image.png";
?>

<div class="flex gap-4 bg-white p-4 rounded-xl shadow-md items-center">

    <img src="/minie_store/<?= ltrim($img,'/') ?>" 
         style="width:100px;height:100px;object-fit:cover"
         class="rounded-lg">

    <div class="flex-1">
        <h4 class="font-semibold text-lg"><?= e($product['name']) ?></h4>
        <p>Harga: Rp <?= number_format($product['price'],0,',','.') ?></p>
        <p>Jumlah: <?= $qty ?></p>
        <p class="font-bold text-pink-600">
            Subtotal: Rp <?= number_format($subtotal,0,',','.') ?>
        </p>

        <!-- Hapus per item -->
        <form action="remove_cart.php" method="POST" class="mt-2">
            <input type="hidden" name="product_id" value="<?= $product_id ?>">
            <button type="submit"
                class="text-sm text-pink-500 hover:text-pink-700 hover:underline">
                🗑️ Hapus dari keranjang
            </button>
        </form>
    </div>

</div>

<?php endforeach; ?>

</div>

<!-- TOTAL -->
<div class="mt-6 p-6 bg-white shadow rounded-xl flex flex-col md:flex-row justify-between items-center gap-4">

    <h3 class="text-xl font-bold">
        Total: Rp <?= number_format($total,0,',','.') ?>
    </h3>

    <div class="flex gap-3">

        <a href="checkout.php" 
           class="px-6 py-2 bg-pink-500 text-white rounded-full hover:bg-pink-600 transition">
            Checkout
        </a>

        <form action="clear_cart.php" method="POST">
            <button type="submit"
                class="px-6 py-2 border border-pink-400 text-pink-500 
                       rounded-full hover:bg-pink-50 transition text-sm">
                🗑️ Kosongkan Keranjang
            </button>
        </form>

    </div>
</div>

<?php endif; ?>

<?php include __DIR__ . '/assets/footer.php'; ?>
