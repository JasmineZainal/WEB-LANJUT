<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../functions.php';
require_once __DIR__ . '/../auth.php';
if (!is_logged_in()) { header('Location: login.php'); exit; }

$totalProducts = $mysqli->query("SELECT COUNT(*) c FROM products")->fetch_assoc()['c'] ?? 0;
$totalOrders   = $mysqli->query("SELECT COUNT(*) c FROM orders")->fetch_assoc()['c'] ?? 0;
$totalSales    = $mysqli->query("SELECT COALESCE(SUM(total_price),0) s FROM orders WHERE status IN ('paid','shipped','completed')")->fetch_assoc()['s'] ?? 0;

include __DIR__ . '/admin_header.php';
?>
<div class="mb-6">
  <h1 class="text-2xl font-bold text-gray-800">Dashboard</h1>
  <p class="text-gray-500">Ringkasan cepat toko kamu</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
  <div class="bg-white p-5 rounded-lg shadow flex items-center justify-between">
    <div>
      <div class="text-sm text-gray-500">Total Produk</div>
      <div class="text-3xl font-bold"><?= $totalProducts ?></div>
    </div>
    <div class="text-3xl text-pink-600">📦</div>
  </div>

  <div class="bg-white p-5 rounded-lg shadow flex items-center justify-between">
    <div>
      <div class="text-sm text-gray-500">Total Pesanan</div>
      <div class="text-3xl font-bold"><?= $totalOrders ?></div>
    </div>
    <div class="text-3xl text-pink-600">🧾</div>
  </div>

  <div class="bg-white p-5 rounded-lg shadow flex items-center justify-between">
    <div>
      <div class="text-sm text-gray-500">Pendapatan</div>
      <div class="text-3xl font-bold">Rp <?= number_format($totalSales,0,',','.') ?></div>
    </div>
    <div class="text-3xl text-pink-600">💰</div>
  </div>
</div>

<div class="mt-8 grid grid-cols-1 lg:grid-cols-2 gap-6">
  <div class="bg-white p-4 rounded shadow">
    <h3 class="font-semibold mb-2">Penjualan (7 hari terakhir)</h3>
    <img src="https://quickchart.io/chart?c={type:'line',data:{labels:['-6','-5','-4','-3','-2','-1','0'],datasets:[{label:'Pendapatan',data:[10,25,15,40,20,60,35]}]}}" class="w-full">
  </div>

  <div class="bg-white p-4 rounded shadow">
    <h3 class="font-semibold mb-2">Aksi Cepat</h3>
    <div class="flex gap-3">
      <a href="product_form.php" class="btn-pink">Tambah Produk</a>
      <a href="products.php" class="px-4 py-2 border rounded">Kelola Produk</a>
    </div>
  </div>
</div>

<?php include __DIR__ . '/admin_footer.php'; ?>
