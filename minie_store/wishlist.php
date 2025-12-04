<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include __DIR__ . '/assets/header_front.php';

// Ambil data wishlist
$wishlist = $_SESSION['wishlist'] ?? [];

// Jika WISHLIST kosong
if (empty($wishlist)) {
?>
<div class="wishlist-empty text-center p-10">
    <img src="/minie_store/img/wishlist.png" alt="Wishlist Kosong" class="mx-auto w-40 mb-4">
    <h2 class="text-xl font-bold mb-2">Wishlist Kosong :(</h2>
    <p class="text-gray-500 mb-4">Produk yang kamu suka akan muncul di sini 💗</p>
    <a href="/minie_store/index.php" class="btn-empty-shop">
        Belanja Sekarang
    </a>
</div>
<?php
    include __DIR__ . '/assets/footer.php';
    exit;
}

// Ambil data dari database
$ids = implode(",", array_map('intval', $wishlist));

$sql = "SELECT p.*, c.name AS category 
        FROM products p 
        LEFT JOIN categories c ON p.category_id = c.id 
        WHERE p.id IN ($ids)";

$items = $mysqli->query($sql);
?>

<div class="container mx-auto p-6">
    <h1 class="text-2xl font-bold mb-6">💗 Wishlist Saya</h1>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

        <?php while($p = $items->fetch_assoc()): 
            $img = $p['photo'] 
                ? "/minie_store/" . $p['photo'] 
                : "/minie_store/assets/images/no-image.png";
        ?>
        <div class="product-card bg-white shadow-lg rounded-xl overflow-hidden">

            <div class="card-image">
                <img src="<?= $img ?>" 
                     class="product-img w-full h-60 object-cover"
                     onerror="this.src='/minie_store/assets/images/no-image.png';">
            </div>

            <div class="p-4">
                <div class="product-title font-semibold text-lg mb-1">
                    <?= e($p['name']) ?>
                </div>

                <div class="text-gray-500 text-sm mb-2">
                    <?= e($p['category']) ?> • Size <?= e($p['size']) ?>
                </div>

                <div class="price-tag text-pink-500 font-bold mb-3">
                    Rp <?= number_format($p['price'], 0, ',', '.') ?>
                </div>

                <div class="flex justify-between items-center">

                    <a href="/minie_store/product.php?id=<?= $p['id'] ?>" 
                       class="btn-quick">
                        Detail
                    </a>

                    <!-- Tombol hapus dari wishlist -->
                    <form method="POST" action="/minie_store/wishlist_action.php">
                        <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                        <input type="hidden" name="action" value="remove">
                        <button type="submit" class="btn-wishlist active text-xl">
                            ♥
                        </button>
                    </form>

                </div>
            </div>
        </div>
        <?php endwhile; ?>

    </div>
</div>

<?php include __DIR__ . '/assets/footer.php'; ?>
