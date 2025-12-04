<?php
session_start();
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';

// kalau belum login, arahkan ke login
// nanti bisa kamu kembangkan kalau sudah ada sistem login
if(!isset($_SESSION['user_id'])) {
    // sementara pakai customer_id 1 dulu
    $_SESSION['user_id'] = 1;
}

$customer_id = $_SESSION['user_id'];

// Ambil data status pesanan
function countOrder($mysqli, $customer_id, $status) {
    $stmt = $mysqli->prepare("SELECT COUNT(*) FROM orders WHERE customer_id=? AND status=?");
    $stmt->bind_param("is", $customer_id, $status);
    $stmt->execute();
    return $stmt->get_result()->fetch_row()[0];
}

$unpaid   = countOrder($mysqli, $customer_id, 'pending');
$packed   = countOrder($mysqli, $customer_id, 'packed');
$shipped  = countOrder($mysqli, $customer_id, 'shipped');
$review   = countOrder($mysqli, $customer_id, 'completed');

include __DIR__ . '/assets/header_front.php';
?>

<div class="max-w-5xl mx-auto mt-8 space-y-6">

    <!-- WELCOME CARD -->
    <div class="bg-white p-6 rounded-xl shadow">
        <h2 class="text-xl font-semibold mb-1">Halo 👋</h2>
        <p class="text-gray-500">Selamat datang di Minie Store!!</p>
    </div>

    <!-- PESANAN SAYA -->
    <div class="bg-white rounded-xl shadow p-6">

        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-semibold">Pesanan Saya</h3>
            <a href="order_history.php" class="text-sm text-pink-500 hover:underline">
                Lihat Riwayat Pesanan ›
            </a>
        </div>

        <div class="grid grid-cols-4 text-center gap-4">

            <!-- Belum Bayar -->
            <a href="order_history.php?status=pending">
                <div class="relative">
                    <span class="text-3xl">🧾</span>
                    <?php if($unpaid > 0): ?>
                        <span class="absolute top-0 right-7 bg-red-500 text-white text-xs rounded-full px-2">
                            <?= $unpaid ?>
                        </span>
                    <?php endif; ?>
                    <p class="mt-1 text-sm">Belum Bayar</p>
                </div>
            </a>

            <!-- Dikemas -->
            <a href="order_history.php?status=packed">
                <div class="relative">
                    <span class="text-3xl">📦</span>
                    <?php if($packed > 0): ?>
                        <span class="absolute top-0 right-7 bg-red-500 text-white text-xs rounded-full px-2">
                            <?= $packed ?>
                        </span>
                    <?php endif; ?>
                    <p class="mt-1 text-sm">Dikemas</p>
                </div>
            </a>

            <!-- Dikirim -->
            <a href="order_history.php?status=shipped">
                <div class="relative">
                    <span class="text-3xl">🚚</span>
                    <?php if($shipped > 0): ?>
                        <span class="absolute top-0 right-7 bg-red-500 text-white text-xs rounded-full px-2">
                            <?= $shipped ?>
                        </span>
                    <?php endif; ?>
                    <p class="mt-1 text-sm">Dikirim</p>
                </div>
            </a>

            <!-- Selesai -->
            <a href="order_history.php?status=completed">
                <div class="relative">
                    <span class="text-3xl">⭐</span>
                    <?php if($review > 0): ?>
                        <span class="absolute top-0 right-7 bg-red-500 text-white text-xs rounded-full px-2">
                            <?= $review ?>
                        </span>
                    <?php endif; ?>
                    <p class="mt-1 text-sm">Beri Penilaian</p>
                </div>
            </a>

        </div>

    </div>

    <!-- MENU AKUN -->
    <div class="bg-white rounded-xl shadow p-6 grid grid-cols-2 gap-4">

        <a href="wishlist.php" class="border rounded-lg p-4 hover:bg-pink-50 text-center">
            ❤️ Wishlist
        </a>

        <a href="cart.php" class="border rounded-lg p-4 hover:bg-pink-50 text-center">
            🛒 Keranjang
        </a>

        <a href="profile.php" class="border rounded-lg p-4 hover:bg-pink-50 text-center">
            👤 Profil Saya
        </a>

        <a href="logout.php" class="border rounded-lg p-4 text-red-500 hover:bg-red-50 text-center">
            🚪 Logout
        </a>

    </div>

</div>

<?php include __DIR__ . '/assets/footer.php'; ?>
