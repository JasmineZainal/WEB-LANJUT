<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../functions.php';
require_once __DIR__ . '/../auth.php';
if(!is_logged_in()){ header('Location: login.php'); exit; }

$id=(int)($_GET['id']??0); $name=''; $desc='';
if($id){ $stmt=$mysqli->prepare("SELECT * FROM categories WHERE id=? LIMIT 1"); $stmt->bind_param('i',$id); $stmt->execute(); $row=$stmt->get_result()->fetch_assoc(); if($row){ $name=$row['name']; $desc=$row['description']; } }

if($_SERVER['REQUEST_METHOD']=='POST'){ $name=$_POST['name']; $desc=$_POST['description']; if($id){ $stmt=$mysqli->prepare("UPDATE categories SET name=?,description=? WHERE id=?"); $stmt->bind_param('ssi',$name,$desc,$id); $stmt->execute(); } else { $stmt=$mysqli->prepare("INSERT INTO categories (name,description) VALUES (?,?)"); $stmt->bind_param('ss',$name,$desc); $stmt->execute(); } header('Location: categories.php'); exit; }

include __DIR__ . '/admin_header.php';
?>
<div class="bg-white p-6 rounded shadow">
  <h3 class="text-lg font-semibold mb-4"><?= $id ? 'Edit' : 'Tambah' ?> Kategori</h3>
  <form method="post" class="space-y-3">
    <div><label class="block text-sm">Nama</label><input name="name" value="<?= e($name) ?>" class="w-full border px-3 py-2 rounded" required></div>
    <div><label class="block text-sm">Deskripsi</label><textarea name="description" class="w-full border px-3 py-2 rounded"><?= e($desc) ?></textarea></div>
    <div><button class="btn-pink"><?= $id ? 'Update' : 'Simpan' ?></button> <a href="categories.php" class="ml-3 text-gray-600">Batal</a></div>
  </form>
</div>
<?php include __DIR__ . '/admin_footer.php'; ?>
