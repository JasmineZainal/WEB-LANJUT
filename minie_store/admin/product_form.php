<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../functions.php';
require_once __DIR__ . '/../auth.php';
if (!is_logged_in()) { header('Location: login.php'); exit; }

$id=(int)($_GET['id']??0);
$name=''; $price=0; $stock=0; $size='M'; $category_id=0; $description=''; $photo='';

$categories = $mysqli->query("SELECT * FROM categories ORDER BY name")->fetch_all(MYSQLI_ASSOC);
if($id){ $stmt=$mysqli->prepare("SELECT * FROM products WHERE id=? LIMIT 1"); $stmt->bind_param('i',$id); $stmt->execute(); $row=$stmt->get_result()->fetch_assoc(); if($row){ $name=$row['name']; $price=$row['price']; $stock=$row['stock']; $size=$row['size']; $category_id=$row['category_id']; $description=$row['description']; $photo=$row['photo']; } }
if(isset($_GET['delete']) && $_GET['delete']){ $did=(int)$_GET['delete']; $stmt=$mysqli->prepare("DELETE FROM products WHERE id=?"); $stmt->bind_param('i',$did); $stmt->execute(); header('Location: products.php'); exit; }

if($_SERVER['REQUEST_METHOD']=='POST'){
  $name=$_POST['name']; $price=(int)$_POST['price']; $stock=(int)$_POST['stock']; $size=$_POST['size']; $category_id=(int)$_POST['category_id']; $description=$_POST['description'];
  if(!empty($_FILES['photo']['name'])){
    $target = __DIR__ . '/../img/';
    if(!is_dir($target)) mkdir($target,0755,true);
    $fn = time().'_'.basename($_FILES['photo']['name']);
    move_uploaded_file($_FILES['photo']['tmp_name'],$target.$fn);
    $photo = 'img/'.$fn;
  }
  if($id){
    $stmt=$mysqli->prepare("UPDATE products SET category_id=?,name=?,size=?,price=?,stock=?,photo=?,description=? WHERE id=?");
    $stmt->bind_param('issiiisi',$category_id,$name,$size,$price,$stock,$photo,$description,$id); $stmt->execute();
  } else {
    $stmt=$mysqli->prepare("INSERT INTO products (category_id,name,size,price,stock,photo,description) VALUES (?,?,?,?,?,?,?)");
    $stmt->bind_param('issiiis',$category_id,$name,$size,$price,$stock,$photo,$description); $stmt->execute();
  }
  header('Location: products.php'); exit;
}

include __DIR__.'/admin_header.php';
?>
<div class="bg-white p-6 rounded shadow">
  <h3 class="text-lg font-semibold mb-4"><?= $id ? 'Edit' : 'Tambah' ?> Produk</h3>
  <form method="post" enctype="multipart/form-data" class="space-y-3">
    <div><label class="block text-sm">Nama</label><input name="name" value="<?= e($name) ?>" required class="w-full border px-3 py-2 rounded"></div>
    <div class="grid grid-cols-3 gap-3">
      <div><label class="block text-sm">Kategori</label><select name="category_id" class="w-full border px-3 py-2 rounded"><?php foreach($categories as $c): ?><option value="<?= $c['id'] ?>" <?= $c['id']==$category_id?'selected':'' ?>><?= e($c['name']) ?></option><?php endforeach; ?></select></div>
      <div><label class="block text-sm">Size</label><select name="size" class="w-full border px-3 py-2 rounded"><?php foreach(['XS','S','M','L','XL','XXL'] as $s): ?><option <?= $s==$size?'selected':'' ?>><?= $s ?></option><?php endforeach; ?></select></div>
      <div><label class="block text-sm">Harga</label><input name="price" type="number" value="<?= e($price) ?>" class="w-full border px-3 py-2 rounded"></div>
    </div>
    <div><label class="block text-sm">Stock</label><input name="stock" type="number" value="<?= e($stock) ?>" class="w-32 border px-3 py-2 rounded"></div>
    <div><label class="block text-sm">Foto</label><input type="file" name="photo" class="block"></div>
    <?php if($photo): ?><div><img src="/minie_store/<?= e($photo) ?>" class="w-40 h-40 object-cover rounded"></div><?php endif; ?>
    <div><label class="block text-sm">Deskripsi</label><textarea name="description" class="w-full border px-3 py-2 rounded"><?= e($description) ?></textarea></div>
    <div><button class="btn-pink"><?= $id ? 'Update' : 'Simpan' ?></button> <a href="products.php" class="ml-3 text-gray-600">Batal</a></div>
  </form>
</div>
<?php include __DIR__ . '/admin_footer.php'; ?>
