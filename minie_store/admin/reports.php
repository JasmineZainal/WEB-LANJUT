<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../functions.php';
require_once __DIR__ . '/../auth.php';
if (!is_logged_in()) { header('Location: login.php'); exit; }

$from = !empty($_GET['from'])? $_GET['from'] : date('Y-m-d', strtotime('-29 days'));
$to   = !empty($_GET['to'])? $_GET['to'] : date('Y-m-d');
$from_dt = $from . ' 00:00:00';
$to_dt = $to . ' 23:59:59';

// CSV export
if (isset($_GET['export']) && $_GET['export']=='csv') {
  $sql = "SELECT DATE(order_date) AS tanggal, COUNT(*) AS jumlah_order, SUM(total_price) AS pendapatan
          FROM orders WHERE order_date BETWEEN ? AND ? GROUP BY DATE(order_date) ORDER BY tanggal ASC";
  $stmt = $mysqli->prepare($sql);
  $stmt->bind_param('ss',$from_dt,$to_dt);
  $stmt->execute(); $res = $stmt->get_result();

  header('Content-Type: text/csv; charset=utf-8');
  header('Content-Disposition: attachment; filename=report_'.$from.'_'.$to.'.csv');
  $out = fopen('php://output','w');
  fputcsv($out, ['Tanggal','Jumlah Order','Pendapatan']);
  while($r=$res->fetch_assoc()) fputcsv($out, [$r['tanggal'],$r['jumlah_order'],$r['pendapatan']]);
  fclose($out); exit;
}

// data
$sql = "SELECT DATE(order_date) AS tanggal, COUNT(*) AS jumlah_order, SUM(total_price) AS pendapatan
        FROM orders WHERE order_date BETWEEN ? AND ? GROUP BY DATE(order_date) ORDER BY tanggal ASC";
$stmt = $mysqli->prepare($sql); $stmt->bind_param('ss',$from_dt,$to_dt); $stmt->execute(); $res = $stmt->get_result();

$labels=[]; $orders=[]; $revenue=[]; $rows=[];
while($r=$res->fetch_assoc()){ $labels[]=$r['tanggal']; $orders[]=(int)$r['jumlah_order']; $revenue[]=(float)$r['pendapatan']; $rows[]=$r; }

// status pie
$sql2="SELECT status,COUNT(*) cnt FROM orders WHERE order_date BETWEEN ? AND ? GROUP BY status";
$stmt2=$mysqli->prepare($sql2); $stmt2->bind_param('ss',$from_dt,$to_dt); $stmt2->execute(); $res2=$stmt2->get_result();
$status_labels=[]; $status_data=[];
while($r=$res2->fetch_assoc()){ $status_labels[]=$r['status']; $status_data[]=(int)$r['cnt']; }

// top products (requires order_items)
$has_order_items = $mysqli->query("SHOW TABLES LIKE 'order_items'")->num_rows>0;
$top_products=[];
if($has_order_items){
  $sql3 = "SELECT oi.product_id,p.name,SUM(oi.qty) total_qty,SUM(oi.qty*oi.price) total_revenue
           FROM order_items oi JOIN products p ON p.id=oi.product_id JOIN orders o ON o.id=oi.order_id
           WHERE o.order_date BETWEEN ? AND ? GROUP BY oi.product_id,p.name ORDER BY total_qty DESC LIMIT 5";
  $stmt3=$mysqli->prepare($sql3); $stmt3->bind_param('ss',$from_dt,$to_dt); $stmt3->execute(); $res3=$stmt3->get_result();
  while($r=$res3->fetch_assoc()) $top_products[]=$r;
}

include __DIR__ . '/admin_header.php';
?>
<div class="mb-6 px-2">
  <div class="flex items-center gap-3 mb-2">
    <div class="w-2 h-8 bg-pink-600 rounded"></div>
    <h1 class="text-2xl font-semibold text-gray-800">Laporan Penjualan Lengkap</h1>
  </div>
  <p class="text-gray-500 text-sm ml-2">Filter tanggal, grafik, status order, produk terlaris, export CSV, print.</p>
  <div class="mt-3 w-full h-px bg-gray-200"></div>
</div>

<div class="bg-white p-6 rounded-xl shadow">
  <form method="get" class="flex gap-3 items-end">
    <div><label class="text-sm text-gray-600">Dari</label><input type="date" name="from" value="<?= e($from) ?>" class="border px-3 py-2 rounded"></div>
    <div><label class="text-sm text-gray-600">Sampai</label><input type="date" name="to" value="<?= e($to) ?>" class="border px-3 py-2 rounded"></div>
    <div><button class="btn-pink">Terapkan</button></div>
    <div class="ml-auto flex gap-2">
      <a href="?from=<?= e($from) ?>&to=<?= e($to) ?>&export=csv" class="px-4 py-2 rounded bg-gray-800 text-white">Export CSV</a>
      <button type="button" onclick="window.print()" class="px-4 py-2 rounded bg-blue-600 text-white">Print / PDF</button>
    </div>
  </form>

  <div class="mt-6 grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white p-4 rounded shadow">
      <h3 class="font-semibold mb-3">Grafik Penjualan</h3>
      <canvas id="lineChart" height="180"></canvas>
    </div>

    <div class="bg-white p-4 rounded shadow">
      <h3 class="font-semibold mb-3">Status Pesanan</h3>
      <canvas id="pieChart" height="180"></canvas>

      <div class="mt-4">
        <h4 class="font-medium">Top Produk Terlaris</h4>
        <?php if($has_order_items): ?>
          <ul class="mt-2 space-y-2">
            <?php foreach($top_products as $tp): ?>
              <li class="flex justify-between"><span><?= e($tp['name']) ?> (x<?= $tp['total_qty'] ?>)</span><span class="font-semibold">Rp <?= number_format($tp['total_revenue'],0,',','.') ?></span></li>
            <?php endforeach; ?>
            <?php if(empty($top_products)): ?><li class="text-gray-500">Belum ada data produk terjual pada rentang ini.</li><?php endif; ?>
          </ul>
        <?php else: ?>
          <div class="text-sm text-red-600 mt-2">Tabel <code>order_items</code> tidak ditemukan. Buat jika ingin fitur Top Produk.</div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <div class="mt-6 overflow-x-auto">
    <table class="w-full border-collapse">
      <thead><tr class="bg-gray-100"><th class="px-4 py-3 text-left font-semibold border-b">Tanggal</th><th class="px-4 py-3 text-left font-semibold border-b">Jumlah Order</th><th class="px-4 py-3 text-left font-semibold border-b">Total Pendapatan</th></tr></thead>
      <tbody>
        <?php if(empty($rows)): ?>
          <tr><td colspan="3" class="px-4 py-6 text-center text-gray-500">Tidak ada data pada rentang tanggal ini.</td></tr>
        <?php else: foreach($rows as $r): ?>
          <tr class="hover:bg-gray-50"><td class="px-4 py-3 border-b"><?= date('d M Y',strtotime($r['tanggal'])) ?></td><td class="px-4 py-3 border-b"><?= (int)$r['jumlah_order'] ?></td><td class="px-4 py-3 border-b font-semibold text-pink-600">Rp <?= number_format($r['pendapatan'],0,',','.') ?></td></tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const labels = <?= json_encode($labels) ?>;
const ordersData = <?= json_encode($orders) ?>;
const revenueData = <?= json_encode($revenue) ?>;
const ctx = document.getElementById('lineChart').getContext('2d');
new Chart(ctx, {
  type:'line',
  data:{ labels:labels, datasets:[
    { label:'Jumlah Order', data:ordersData, borderColor:'#E91E63', backgroundColor:'rgba(233,30,99,0.08)', tension:0.3, yAxisID:'y1' },
    { label:'Pendapatan (Rp)', data:revenueData, borderColor:'#AD1457', backgroundColor:'rgba(173,20,87,0.06)', tension:0.3, yAxisID:'y' }
  ]},
  options:{ interaction:{mode:'index',intersect:false}, scales:{ y:{ position:'right', ticks:{ callback: v => 'Rp '+v.toLocaleString() } }, y1:{ position:'left', grid:{ drawOnChartArea:false } } } }
});

const pieLabels = <?= json_encode($status_labels) ?>;
const pieData = <?= json_encode($status_data) ?>;
const ctx2 = document.getElementById('pieChart').getContext('2d');
new Chart(ctx2, { type:'pie', data:{ labels:pieLabels, datasets:[{ data:pieData, backgroundColor:['#E91E63','#AD1457','#F48FB1','#F06292'] }] } });
</script>

<?php include __DIR__ . '/admin_footer.php'; ?>
