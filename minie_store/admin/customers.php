<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../functions.php';
require_once __DIR__ . '/../auth.php';
if(!is_logged_in()){ header('Location: login.php'); exit; }

$q = $mysqli->real_escape_string($_GET['q'] ?? '');
$where = $q ? "WHERE name LIKE '%$q%' OR email LIKE '%$q%'" : "";
$customers = $mysqli->query("SELECT * FROM customers $where ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);

include __DIR__ . '/admin_header.php';
?>
<div class="flex justify-between items-center mb-4">
  <h3 class="text-lg font-semibold">Customers</h3>
  <form method="get" class="flex gap-2">
    <input name="q" value="<?= e($q) ?>" placeholder="Cari..." class="border px-3 py-2 rounded">
    <button class="btn-pink">Cari</button>
  </form>
</div>

<div class="bg-white rounded shadow p-4">
  <table class="w-full">
    <thead class="bg-gray-100"><tr><th class="p-3">ID</th><th class="p-3">Nama</th><th class="p-3">Email</th><th class="p-3">Telepon</th></tr></thead>
    <tbody>
      <?php foreach($customers as $c): ?>
        <tr class="border-b hover:bg-gray-50"><td class="p-3"><?= $c['id'] ?></td><td class="p-3"><?= e($c['name']) ?></td><td class="p-3"><?= e($c['email']) ?></td><td class="p-3"><?= e($c['phone']) ?></td></tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php include __DIR__ . '/admin_footer.php'; ?>
