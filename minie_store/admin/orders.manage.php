<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../functions.php';

// Ambil semua order status packed
$result = $mysqli->query("SELECT * FROM orders WHERE status = 'packed' ORDER BY id DESC");

include __DIR__ . '/../assets/header_front.php';
?>

<div class="max-w-6xl mx-auto mt-8">

    <h2 class="text-2xl font-bold mb-6">📦 Order Siap Dikirim</h2>

    <?php if($result->num_rows === 0): ?>
        <div class="bg-white p-6 rounded shadow text-center text-gray-500">
            Tidak ada pesanan yang siap dikirim.
        </div>
    <?php endif; ?>

    <?php while($order = $result->fetch_assoc()): ?>

    <div class="bg-white shadow rounded-lg mb-6 p-5">

        <div class="flex justify-between items-center mb-3">
            <h3 class="font-semibold">Order #<?= $order['id'] ?></h3>

            <span class="bg-blue-100 text-blue-600 px-3 py-1 rounded text-sm">
                <?= strtoupper($order['status']) ?>
            </span>
        </div>

        <div class="text-sm text-gray-600 mb-2">
            Tanggal: <?= $order['order_date'] ?>
        </div>

        <div class="flex justify-between text-sm mb-4">
            <span>Total:</span>
            <span class="font-semibold text-pink-500">
                Rp <?= number_format($order['total_price'],0,',','.') ?>
            </span>
        </div>

        <!-- Tombol Kirim -->
        <div class="text-right">
            <a href="ship_order.php?order_id=<?= $order['id'] ?>"
               class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600 transition">
                Kirim Sekarang
            </a>
        </div>

    </div>

    <?php endwhile; ?>

</div>

<?php include __DIR__ . '/../assets/footer.php'; ?>
