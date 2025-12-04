<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../functions.php';
require_once __DIR__ . '/../auth.php';

if (is_logged_in()) { header('Location: index.php'); exit; }

$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = trim($_POST['username']);
    $p = trim($_POST['password']);
    $user = admin_authenticate($u, $p);
    if ($user) {
        $_SESSION['user'] = $user;
        header('Location: index.php'); exit;
    } else {
        $error = 'Login gagal: username/password salah';
    }
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Admin Login - minie_store</title>
<script src="https://cdn.tailwindcss.com"></script>
<style>body{background:#FCE4EC;font-family:Arial}</style>
</head>
<body>
<div class="min-h-screen flex items-center justify-center">
  <div class="w-full max-w-md bg-white p-8 rounded shadow">
    <h2 class="text-2xl font-bold mb-4 text-center">Admin Login</h2>
    <?php if($error): ?><div class="text-red-600 mb-3"><?= e($error) ?></div><?php endif; ?>
    <form method="post" class="space-y-3">
      <input name="username" placeholder="Username" required class="w-full border px-3 py-2 rounded">
      <input type="password" name="password" placeholder="Password" required class="w-full border px-3 py-2 rounded">
      <button class="w-full btn-pink mt-2">Login</button>
    </form>
  </div>
</div>
</body>
</html>
