<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';

$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;
if (!$order_id) {
    die("Order tidak valid.");
}

// Ambil data order
$stmt = $mysqli->prepare("SELECT * FROM orders WHERE id=?");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

if (!$order) {
    die("Order tidak ditemukan.");
}

// Kalau sudah dibayar, redirect
if ($order['status'] !== 'pending') {
    header("Location: order_history.php?status=" . $order['status']);
    exit;
}

include __DIR__ . '/assets/header_front.php';
?>

<div class="max-w-xl mx-auto mt-10 bg-white shadow rounded-lg p-6">

    <h2 class="text-xl font-semibold mb-4">
        Pembayaran Order #<?= $order_id ?>
    </h2>

    <p class="mb-4 text-gray-600">
        Total pembayaran:
        <span class="text-pink-500 font-semibold">
            Rp <?= number_format($order['total_price'],0,',','.') ?>
        </span>
    </p>

    <form method="POST" action="/minie_store/process_payment.php" class="space-y-4">

        <input type="hidden" name="order_id" value="<?= $order_id ?>">

        <label class="block font-medium">Pilih Metode Pembayaran:</label>

        <div class="space-y-2">
            <label class="block">
                <input type="radio" name="method" value="transfer" required>
                Transfer Bank
            </label>

            <label class="block">
                <input type="radio" name="method" value="ewallet">
                E-Wallet
            </label>

            <label class="block">
                <input type="radio" name="method" value="cod">
                Bayar di Tempat (COD)
            </label>
        </div>

        <button type="submit"
                class="w-full bg-pink-500 text-white py-2 rounded hover:bg-pink-600 transition">
            Bayar Sekarang
        </button>
    </form>
</div>

<?php include __DIR__ . '/assets/footer.php'; ?>
