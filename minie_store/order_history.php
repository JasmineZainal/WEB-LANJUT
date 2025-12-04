<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';

// User login sementara (kalau belum ada login system)
$customer_id = $_SESSION['user_id'] ?? 1;

// Ambil status dari URL
$status = $_GET['status'] ?? "";

// Mapping judul status
$statusTitles = [
    "pending"   => "Belum Bayar",
    "packed"    => "Dikemas",
    "shipped"   => "Dikirim",
    "completed" => "Selesai"
];

$title = $statusTitles[$status] ?? "Riwayat Pesanan";

// Query order
if ($status) {
    $stmt = $mysqli->prepare("
        SELECT * FROM orders 
        WHERE customer_id = ? AND status = ? 
        ORDER BY id DESC
    ");
    $stmt->bind_param("is", $customer_id, $status);
} else {
    $stmt = $mysqli->prepare("
        SELECT * FROM orders 
        WHERE customer_id = ? 
        ORDER BY id DESC
    ");
    $stmt->bind_param("i", $customer_id);
}

$stmt->execute();
$orders = $stmt->get_result();

include __DIR__ . '/assets/header_front.php';
?>

<div class="max-w-5xl mx-auto mt-8 mb-10">

    <!-- JUDUL -->
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-semibold"><?= $title ?></h2>

        <a href="/minie_store/order_history.php"
           class="text-pink-500 hover:underline text-sm">
           Semua Pesanan
        </a>
    </div>

    <!-- Kalau kosong -->
    <?php if($orders->num_rows == 0): ?>
        <div class="bg-white p-8 text-center rounded shadow text-gray-500">
            Belum ada pesanan di kategori ini.
        </div>
    <?php endif; ?>

    <!-- List order -->
    <?php while($row = $orders->fetch_assoc()): ?>

    <div class="bg-white shadow rounded-lg mb-6 p-5">

        <!-- HEADER ORDER -->
        <div class="flex justify-between items-center border-b pb-3 mb-4">

            <div>
                <h3 class="font-semibold text-lg">
                    Order #<?= $row['id'] ?>
                </h3>

                <div class="text-sm text-gray-500">
                    <?= date("d M Y H:i", strtotime($row['order_date'])) ?>
                </div>
            </div>

            <!-- STATUS BADGE -->
            <span class="px-3 py-1 rounded-full text-sm font-medium
                <?= $row['status']=='pending'   ? 'bg-yellow-100 text-yellow-600' : '' ?>
                <?= $row['status']=='packed'    ? 'bg-blue-100 text-blue-600'     : '' ?>
                <?= $row['status']=='shipped'   ? 'bg-purple-100 text-purple-600' : '' ?>
                <?= $row['status']=='completed' ? 'bg-green-100 text-green-600'   : '' ?>
            ">
                <?php
                if($row['status'] == 'pending')   echo "⏳ Pending";
                elseif($row['status'] == 'packed') echo "📦 Dikemas";
                elseif($row['status'] == 'shipped') echo "🚚 Dikirim";
                elseif($row['status'] == 'completed') echo "✅ Selesai";
                ?>
            </span>

        </div>

        <!-- TOTAL PEMBAYARAN -->
        <div class="flex justify-between mb-4">
            <span>Total Pembayaran</span>
            <span class="font-semibold text-pink-500">
                Rp <?= number_format($row['total_price'],0,',','.') ?>
            </span>
        </div>

        <!-- DETAIL PRODUK -->
        <div class="border-t pt-4 space-y-2 text-sm">

            <?php
            $stmt2 = $mysqli->prepare("
                SELECT oi.qty, oi.price, p.name
                FROM order_items oi
                JOIN products p ON oi.product_id = p.id
                WHERE oi.order_id = ?
            ");
            $stmt2->bind_param("i", $row['id']);
            $stmt2->execute();
            $items = $stmt2->get_result();

            while($item = $items->fetch_assoc()):
            ?>

            <div class="flex justify-between">
                <span><?= e($item['name']) ?> (x<?= $item['qty'] ?>)</span>
                <span>Rp <?= number_format($item['price'],0,',','.') ?></span>
            </div>

            <?php endwhile; ?>

        </div>

        <!-- TOMBOL DINAMIS -->
        <div class="mt-4 flex justify-end gap-2">

            <!-- Jika pending, tampil tombol bayar -->
            <?php if($row['status'] == 'pending'): ?>
                <a href="/minie_store/payment.php?order_id=<?= $row['id'] ?>"
                   class="bg-pink-500 text-white px-4 py-2 rounded hover:bg-pink-600 transition">
                    💳 Pilih Pembayaran
                </a>
            <?php endif; ?>

            <!-- Jika dikirim, tampil tombol pesanan diterima -->
            <?php if($row['status'] == 'shipped'): ?>
                <a href="/minie_store/order_received.php?order_id=<?= $row['id'] ?>"
                   class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600 transition">
                    ✅ Pesanan Diterima
                </a>
            <?php endif; ?>

        </div>

    </div>

    <?php endwhile; ?>

</div>

<?php include __DIR__ . '/assets/footer.php'; ?>
