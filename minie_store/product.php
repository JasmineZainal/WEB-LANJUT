<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Ambil ID produk
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) {
    header("Location: index.php");
    exit;
}

// Ambil data produk
$stmt = $mysqli->prepare("
    SELECT p.*, c.name AS category
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    WHERE p.id = ?
    LIMIT 1
");
$stmt->bind_param("i", $id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if (!$product) {
    include __DIR__ . '/assets/header_front.php';
    echo "<div class='p-6 text-center text-xl'>Produk tidak ditemukan.</div>";
    include __DIR__ . '/assets/footer.php';
    exit;
}

// Wishlist session
if (!isset($_SESSION['wishlist'])) {
    $_SESSION['wishlist'] = [];
}

$isWish = in_array($product['id'], $_SESSION['wishlist']);

// Dummy rating & sold
$rating = $product['rating'] ?? rand(40, 50) / 10;
$sold   = $product['sold'] ?? rand(100, 800);

// Cek gambar
$img = $product['photo'] && file_exists(__DIR__ . '/' . ltrim($product['photo'], '/'))
    ? $product['photo']
    : "assets/images/no-image.png";

include __DIR__ . '/assets/header_front.php';
?>

<!-- ✅ NOTIFIKASI MASUK KERANJANG -->
<?php if (isset($_SESSION['cart_success'])): ?>
<div id="notifCart"
     class="fixed bottom-6 right-6 bg-pink-500 text-white 
            px-6 py-3 rounded-full shadow-lg animate-bounce z-50 text-sm font-semibold">
    <?= $_SESSION['cart_success']; ?>
</div>

<script>
setTimeout(() => {
    const notif = document.getElementById("notifCart");
    notif.style.transition = "0.5s";
    notif.style.opacity = "0";
    notif.style.transform = "translateY(20px)";
}, 3000);
</script>

<?php unset($_SESSION['cart_success']); endif; ?>


<div class="max-w-6xl mx-auto p-6">

    <div class="grid md:grid-cols-2 gap-10">

        <!-- GAMBAR -->
        <div class="bg-white rounded-xl shadow p-6 flex justify-center">
            <img src="/minie_store/<?= e(ltrim($img,'/')) ?>"
                 class="max-h-[480px] object-contain rounded-xl">
        </div>

        <!-- DETAIL PRODUK -->
        <div class="bg-white rounded-xl shadow p-6">

            <h1 class="text-2xl md:text-3xl font-bold mb-1">
                <?= e($product['name']) ?>
            </h1>

            <p class="text-gray-500 text-sm mb-2">
                <?= e($product['category']) ?> • Size <?= e($product['size']) ?>
            </p>

            <!-- RATING -->
            <div class="flex items-center gap-6 text-sm text-gray-600 mb-4">
                <div>⭐ <?= $rating ?> dari 5</div>
                <div>Terjual <?= $sold ?>+</div>
            </div>

            <!-- HARGA -->
            <div class="text-pink-500 text-3xl font-bold mb-6">
                Rp <?= number_format($product['price'],0,',','.') ?>
            </div>

            <!-- FORM CART -->
            <div class="space-y-4 mb-8">

                <form method="POST" action="/minie_store/add_to_cart.php" class="space-y-4">

                    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">

                    <!-- JUMLAH -->
                    <div class="flex items-center gap-3">
                        <label class="text-sm text-gray-600 font-medium">Jumlah</label>

                        <input type="number"
                               name="qty"
                               value="1"
                               min="1"
                               class="w-20 px-3 py-2 border border-pink-200 
                                      rounded-full text-center focus:outline-none 
                                      focus:ring-2 focus:ring-pink-400">
                    </div>

                    <!-- BUTTON -->
                    <div class="flex flex-wrap gap-4">

                        <!-- BELI SEKARANG -->
                        <button type="submit"
                                formaction="/minie_store/checkout.php"
                                class="px-6 py-3 bg-pink-500 text-white rounded-full 
                                       shadow hover:bg-pink-600 transition font-semibold">
                            Beli Sekarang
                        </button>

                        <!-- MASUK KERANJANG -->
                        <button type="submit"
                                id="btnCart"
                                class="flex items-center gap-2 px-6 py-3 
                                       border-2 border-pink-400 text-pink-500 
                                       rounded-full shadow hover:bg-pink-50 transition font-semibold">
                            🛒 Masukkan ke Keranjang
                        </button>

                    </div>

                </form>

                <!-- WISHLIST -->
                <form method="POST" action="/minie_store/wishlist_toggle.php">
                    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                    <button type="submit"
                        class="px-6 py-2 rounded-full border transition
                        <?= $isWish ? 'bg-pink-500 text-white border-pink-500' : 'border-gray-300 text-gray-600 hover:bg-gray-100'; ?>">
                        <?= $isWish ? '♥ Wishlist' : '♡ Wishlist' ?>
                    </button>
                </form>

            </div>

            <!-- DESKRIPSI -->
            <div>
                <h3 class="font-semibold text-lg mb-2">Deskripsi Produk</h3>
                <p class="text-gray-700 leading-relaxed text-sm">
                    <?= nl2br(e($product['description'])) ?>
                </p>
            </div>

        </div>
    </div>
</div>

<?php include __DIR__ . '/assets/footer.php'; ?>
