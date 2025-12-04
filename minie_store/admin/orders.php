<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../functions.php';
require_once __DIR__ . '/../auth.php';

if(!is_logged_in()){ 
    header('Location: login.php'); 
    exit; 
}

// Update status
if(isset($_POST['change_status'])){ 
    $oid = (int)$_POST['order_id']; 
    $status = $_POST['status']; 

    $stmt = $mysqli->prepare("UPDATE orders SET status=? WHERE id=?"); 
    $stmt->bind_param('si',$status,$oid); 
    $stmt->execute(); 

    header('Location: orders.php'); 
    exit; 
}

// Ambil data order
$orders = $mysqli->query("
    SELECT o.*, c.name as customer_name 
    FROM orders o 
    LEFT JOIN customers c ON c.id=o.customer_id 
    ORDER BY o.order_date DESC
")->fetch_all(MYSQLI_ASSOC);

include __DIR__ . '/admin_header.php';
?>

<div class="mb-4 flex justify-between items-center">
  <h3 class="text-lg font-semibold">Daftar Pesanan</h3>
</div>

<div class="bg-white rounded shadow p-4 overflow-x-auto">
  <table class="w-full">
    <thead class="bg-gray-100">
        <tr>
            <th class="p-3">ID</th>
            <th class="p-3">Customer</th>
            <th class="p-3">Tanggal</th>
            <th class="p-3">Total</th>
            <th class="p-3">Status</th>
            <th class="p-3">Aksi</th>
        </tr>
    </thead>
    <tbody>

    <?php foreach($orders as $o): ?>

        <tr class="border-b hover:bg-gray-50">
          <td class="p-3"><?= $o['id'] ?></td>
          <td class="p-3"><?= e($o['customer_name']) ?></td>
          <td class="p-3"><?= e($o['order_date']) ?></td>
          <td class="p-3">Rp <?= number_format($o['total_price'],0,',','.') ?></td>

          <!-- STATUS BADGE -->
          <td class="p-3">
            <span class="px-2 py-1 rounded text-sm
                <?= $o['status']=='pending'?'bg-yellow-100 text-yellow-700':'' ?>
                <?= $o['status']=='paid'?'bg-blue-100 text-blue-700':'' ?>
                <?= $o['status']=='packed'?'bg-indigo-100 text-indigo-700':'' ?>
                <?= $o['status']=='shipped'?'bg-purple-100 text-purple-700':'' ?>
                <?= $o['status']=='completed'?'bg-green-100 text-green-700':'' ?>
                <?= $o['status']=='canceled'?'bg-red-100 text-red-700':'' ?>">

                <?php
                if($o['status'] == 'pending') echo "Belum Bayar";
                elseif($o['status'] == 'paid') echo "Sudah Dibayar";
                elseif($o['status'] == 'packed') echo "Dikemas";
                elseif($o['status'] == 'shipped') echo "Dikirim";
                elseif($o['status'] == 'completed') echo "Selesai";
                elseif($o['status'] == 'canceled') echo "Dibatalkan";
                ?>
            </span>
          </td>

          <!-- ACTION -->
          <td class="p-3">
            <form method="post" class="inline-block">
              <input type="hidden" name="order_id" value="<?= $o['id'] ?>">

              <select name="status" class="border px-2 py-1 rounded">
                <option value="pending"   <?= $o['status']=='pending'?'selected':'' ?>>Pending</option>
                <option value="paid"      <?= $o['status']=='paid'?'selected':'' ?>>Paid</option>
                <option value="packed"    <?= $o['status']=='packed'?'selected':'' ?>>Dikemas</option>
                <option value="shipped"   <?= $o['status']=='shipped'?'selected':'' ?>>Dikirim</option>
                <option value="completed" <?= $o['status']=='completed'?'selected':'' ?>>Selesai</option>
                <option value="canceled"  <?= $o['status']=='canceled'?'selected':'' ?>>Batal</option>
              </select>

              <button name="change_status" class="ml-2 btn-pink">Update</button>
            </form>

            <a href="order_view.php?id=<?= $o['id'] ?>" class="ml-2 text-blue-600">View</a>
          </td>
        </tr>

    <?php endforeach; ?>

    </tbody>
  </table>
</div>

<?php include __DIR__ . '/admin_footer.php'; ?>
