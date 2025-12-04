<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// -------------------- FILTER & PAGINATION -------------------- //
$q       = $_GET['q'] ?? '';
$cat     = (int)($_GET['cat'] ?? 0);
$sort    = $_GET['sort'] ?? '';
$page    = max(1, (int)($_GET['page'] ?? 1));
$perpage = 9;
$offset  = ($page - 1) * $perpage;

$where = "WHERE p.stock > 0";
$params = [];
$types  = "";

// Search
if ($q) {
    $where .= " AND (p.name LIKE ? OR p.description LIKE ?)";
    $like = "%$q%";
    $params[] = $like;
    $params[] = $like;
    $types .= "ss";
}

// Filter kategori
if ($cat > 0) {
    $where .= " AND p.category_id = ?";
    $params[] = $cat;
    $types .= "i";
}

// Sorting
$order = "p.id DESC";
if ($sort == "price_asc")  $order = "p.price ASC";
if ($sort == "price_desc") $order = "p.price DESC";

// Hitung total produk
$sqlCount = "SELECT COUNT(*) FROM products p $where";
$stmt = $mysqli->prepare($sqlCount);
if ($types) $stmt->bind_param($types, ...$params);
$stmt->execute();
$total = $stmt->get_result()->fetch_row()[0];
$totalPages = max(1, ceil($total / $perpage));

// Ambil produk
$sql = "SELECT p.*, c.name AS category
        FROM products p
        LEFT JOIN categories c ON p.category_id=c.id
        $where
        ORDER BY $order
        LIMIT ? OFFSET ?";

$params2 = $params;
$types2  = $types . "ii";
$params2[] = $perpage;
$params2[] = $offset;

$stmt = $mysqli->prepare($sql);
$stmt->bind_param($types2, ...$params2);
$stmt->execute();
$products = $stmt->get_result();

// Kategori
$catList = $mysqli->query("SELECT id,name FROM categories ORDER BY name ASC");

include __DIR__ . '/assets/header_front.php';
?>

<div class="max-w-7xl mx-auto px-4 py-6">

<!-- ================= FILTER BAR ================= -->
<div class="bg-white rounded-xl shadow-sm p-5 mb-8">

    <form method="GET" class="flex flex-wrap gap-4 items-center">

        <input type="text"
               name="q"
               placeholder="Cari produk..."
               value="<?= e($q) ?>"
               class="flex-1 min-w-[220px] search-box px-4 py-2 rounded-full focus:outline-none">

        <select name="sort"
                class="px-4 py-2 rounded-full border border-gray-200">
            <option value="">Terbaru</option>
            <option value="price_asc"  <?= $sort=="price_asc"?'selected':'' ?>>Harga Murah</option>
            <option value="price_desc" <?= $sort=="price_desc"?'selected':'' ?>>Harga Mahal</option>
        </select>

        <button type="submit"
                class="px-5 py-2 bg-pink-500 text-white rounded-full hover:bg-pink-600">
            Filter
        </button>
    </form>

    <!-- CATEGORY BAR WITH UNDERLINE -->
    <div class="cat-scroll mt-4">

        <a href="index.php" 
           class="cat-btn <?= $cat==0?'active':'' ?>">
           Semua
        </a>

        <?php while($c = $catList->fetch_assoc()): ?>
            <a href="index.php?cat=<?= $c['id'] ?>&q=<?= urlencode($q) ?>&sort=<?= $sort ?>"
               class="cat-btn <?= $cat==$c['id']?'active':'' ?>">
               <?= e($c['name']) ?>
            </a>
        <?php endwhile; ?>

    </div>

</div>

<!-- ================= PRODUCT GRID ================= -->
<div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">

<?php while($p = $products->fetch_assoc()):
    $img = ($p['photo'] && file_exists(__DIR__ . '/' . ltrim($p['photo'],'/')))
           ? $p['photo']
           : "assets/images/no-image.png";

    $isWish = in_array($p['id'], $_SESSION['wishlist'] ?? []);
?>

<div class="bg-white rounded-xl shadow-sm overflow-hidden group hover:shadow-lg transition">

    <a href="product.php?id=<?= $p['id'] ?>">
        <img src="/minie_store/<?= e(ltrim($img,'/')) ?>"
             class="w-full h-44 object-cover">
    </a>

    <div class="p-4">

        <h3 class="font-semibold text-gray-800 text-sm mb-1 line-clamp-2">
            <?= e($p['name']) ?>
        </h3>

        <p class="text-xs text-gray-500 mb-1">
            <?= e($p['category']) ?> • Size <?= e($p['size']) ?>
        </p>

        <div class="product-meta flex justify-between text-sm text-gray-600 mt-2">

    <div class="product-rating flex items-center gap-1">
        <span class="text-yellow-400">⭐</span>
        <span><?= $p['rating'] ?></span>
    </div>

    <div class="product-sold">
        Terjual <?= $p['sold'] ?>+
    </div>

</div>


        <div class="text-pink-500 font-bold text-lg mb-3">
            Rp <?= number_format($p['price'],0,',','.') ?>
        </div>

        <div class="flex justify-between items-center">

            <a href="product.php?id=<?= $p['id'] ?>"
               class="px-3 py-1 border border-pink-400 text-pink-500 rounded-md text-sm hover:bg-pink-50">
               Detail
            </a>

            <form method="POST" action="/minie_store/wishlist_toggle.php">
                <input type="hidden" name="product_id" value="<?= $p['id'] ?>">

                <button type="submit"
                        class="btn-wishlist <?= $isWish?'active':'' ?>">
                        <?= $isWish ? '♥' : '♡' ?>
                </button>
            </form>

        </div>
    </div>
</div>

<?php endwhile; ?>

</div>

<!-- ================= PAGINATION ================= -->
<?php if($totalPages > 1): ?>
<div class="pager mt-10">

    <?php for($i=1;$i<=$totalPages;$i++): ?>
        <a href="index.php?page=<?= $i ?>&cat=<?= $cat ?>&q=<?= urlencode($q) ?>&sort=<?= $sort ?>"
           class="<?= $i==$page?'active':'' ?>">
           <?= $i ?>
        </a>
    <?php endfor; ?>

</div>
<?php endif; ?>

</div>

<?php include __DIR__ . '/assets/footer.php'; ?>
