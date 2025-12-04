<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../functions.php';
require_once __DIR__ . '/../auth.php';
if (!is_logged_in()) { header('Location: login.php'); exit; }

$q = $mysqli->real_escape_string($_GET['q'] ?? '');
$where = $q ? "WHERE p.name LIKE '%$q%'" : "";
$sql = "SELECT p.*, c.name as category FROM products p LEFT JOIN categories c ON p.category_id=c.id $where ORDER BY p.id DESC";
$products = $mysqli->query($sql);

include __DIR__ . '/admin_header.php';
?>
<div class="flex justify-between items-center mb-4">
  <h3 class="text-lg font-semibold">Daftar Produk</h3>
  <a href="product_form.php" class="btn-pink">+ Tambah Produk</a>
</div>

<div class="bg-white rounded shadow overflow-x-auto">
  <table class="w-full">
    <thead class="bg-gray-100"><tr><th class="p-3">#</th><th class="p-3">Nama</th><th class="p-3">Kategori</th><th class="p-3">Harga</th><th class="p-3">Stock</th><th class="p-3">Aksi</th></tr></thead>
    <tbody>
      <?php while($p=$products->fetch_assoc()): ?>
        <tr class="border-b hover:bg-gray-50">
          <td class="p-3"><?= $p['id'] ?></td>
          <td class="p-3"><?= e($p['name']) ?></td>
          <td class="p-3"><?= e($p['category']) ?></td>
          <td class="p-3">Rp <?= number_format($p['price'],0,',','.') ?></td>
          <td class="p-3"><?= $p['stock'] ?></td>
          <td class="p-3">
            <a href="product_form.php?id=<?= $p['id'] ?>" class="text-blue-600">Edit</a> |
            <a href="product_form.php?delete=<?= $p['id'] ?>" class="text-red-600" onclick="return confirm('Hapus produk?')">Hapus</a>
          </td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>

<?php include __DIR__ . '/admin_footer.php'; ?>
