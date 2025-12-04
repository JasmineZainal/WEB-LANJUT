<?php
session_start();
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';

$cart = $_SESSION['cart'] ?? [];

// Kalau keranjang kosong
if (empty($cart)) {
    header("Location: cart.php");
    exit;
}

include __DIR__ . '/assets/header_front.php';
?>

<h2 class="text-2xl font-bold mb-6">Checkout</h2>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

<!-- ================= RINGKASAN PESANAN ================= -->
<div class="lg:col-span-2 bg-white p-6 rounded shadow">

    <h3 class="text-xl font-semibold mb-4">Ringkasan Pesanan</h3>

    <?php
    $grandTotal = 0;

    foreach ($cart as $product_id => $qty):

        // Ambil produk dari database
        $stmt = $mysqli->prepare("SELECT * FROM products WHERE id=?");
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        $product = $stmt->get_result()->fetch_assoc();

        if (!$product) continue;

        $subtotal = $product['price'] * $qty;
        $grandTotal += $subtotal;

        $img = $product['photo'] && file_exists(__DIR__ . '/' . ltrim($product['photo'], '/'))
            ? $product['photo']
            : "assets/images/no-image.png";
    ?>

    <div class="flex gap-4 border-b py-4">

        <img src="/minie_store/<?= ltrim($img,'/') ?>"
             style="width:80px;height:80px;object-fit:cover"
             class="rounded">

        <div class="flex-1">
            <h4 class="font-semibold"><?= e($product['name']) ?></h4>
            <p>Harga: Rp <?= number_format($product['price'],0,',','.') ?></p>
            <p>Jumlah: <?= $qty ?></p>
            <p class="font-bold">Subtotal: Rp <?= number_format($subtotal,0,',','.') ?></p>
        </div>

    </div>

    <?php endforeach; ?>

</div>

<!-- ================= FORM CHECKOUT ================= -->
<div class="bg-white p-6 rounded shadow">

    <h3 class="text-xl font-semibold mb-4">Data Pembeli</h3>

    <form method="POST" action="process_order.php" class="space-y-4">

        <div>
            <label class="block text-sm font-medium">Nama Lengkap</label>
            <input type="text" name="name" required class="w-full px-3 py-2 border rounded">
        </div>

        <div>
            <label class="block text-sm font-medium">Alamat</label>
            <textarea name="address" required class="w-full px-3 py-2 border rounded"></textarea>
        </div>

        <div>
            <label class="block text-sm font-medium">No HP</label>
            <input type="text" name="phone" required class="w-full px-3 py-2 border rounded">
        </div>

        <div class="border-t pt-4 mt-4">
            <h4 class="text-lg font-bold">Total: Rp <?= number_format($grandTotal,0,',','.') ?></h4>
        </div>

        <button type="submit"
                class="w-full py-2 mt-4 bg-pink-500 text-white rounded hover:bg-pink-600 transition">
            Buat Pesanan
        </button>

    </form>

</div>
</div>

<?php include __DIR__ . '/assets/footer.php'; ?>
