<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../functions.php';
require_once __DIR__ . '/../auth.php';
if (!is_logged_in()) { header('Location: login.php'); exit; }

$id=(int)($_GET['id']??0);
$stmt=$mysqli->prepare("SELECT o.*, c.name as customer_name, c.email, c.phone, c.address FROM orders o LEFT JOIN customers c ON c.id=o.customer_id WHERE o.id=? LIMIT 1");
$stmt->bind_param('i',$id); $stmt->execute(); $order=$stmt->get_result()->fetch_assoc();
$items = $mysqli->query("SELECT oi.*, p.name FROM order_items oi LEFT JOIN products p ON p.id=oi.product_id WHERE oi.order_id=".$id)->fetch_all(MYSQLI_ASSOC);

include __DIR__ . '/admin_header.php';
?>
<div class="bg-white p-6 rounded shadow">
  <h3 class="text-lg font-semibold mb-4">Order #<?= $id ?></h3>
  <div class="mb-4"><strong>Customer:</strong> <?= e($order['customer_name']) ?> — <?= e($order['email']) ?></div>
  <div class="mb-4">
    <table class="w-full">
      <thead><tr class="bg-gray-100"><th class="p-2">Produk</th><th class="p-2">Qty</th><th class="p-2">Harga</th></tr></thead>
      <tbody>
        <?php foreach($items as $it): ?>
          <tr class="border-b"><td class="p-2"><?= e($it['name']) ?></td><td class="p-2"><?= $it['qty'] ?></td><td class="p-2">Rp <?= number_format($it['price'],0,',','.') ?></td></tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <div class="text-right font-semibold">Total: Rp <?= number_format($order['total_price'],0,',','.') ?></div>
</div>
<?php include __DIR__ . '/admin_footer.php'; ?>
