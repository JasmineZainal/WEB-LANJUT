<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../functions.php';
require_once __DIR__ . '/../auth.php';
if(!is_logged_in()){ header('Location: login.php'); exit; }

if(isset($_GET['delete'])){ $did=(int)$_GET['delete']; $stmt=$mysqli->prepare("DELETE FROM categories WHERE id=?"); $stmt->bind_param('i',$did); $stmt->execute(); header('Location: categories.php'); exit; }
$cats = $mysqli->query("SELECT * FROM categories ORDER BY name")->fetch_all(MYSQLI_ASSOC);

include __DIR__ . '/admin_header.php';
?>
<div class="flex justify-between items-center mb-4">
  <h3 class="text-lg font-semibold">Kategori</h3>
  <a href="category_form.php" class="btn-pink">+ Tambah Kategori</a>
</div>

<div class="bg-white rounded shadow p-4">
  <table class="w-full">
    <thead class="bg-gray-100"><tr><th class="p-3">ID</th><th class="p-3">Nama</th><th class="p-3">Aksi</th></tr></thead>
    <tbody>
      <?php foreach($cats as $c): ?>
      <tr class="border-b hover:bg-gray-50">
        <td class="p-3"><?= $c['id'] ?></td>
        <td class="p-3"><?= e($c['name']) ?></td>
        <td class="p-3"><a href="category_form.php?id=<?= $c['id'] ?>" class="text-blue-600">Edit</a> | <a href="?delete=<?= $c['id'] ?>" class="text-red-600" onclick="return confirm('Hapus?')">Hapus</a></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php include __DIR__ . '/admin_footer.php'; ?>
