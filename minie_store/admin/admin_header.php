<?php
if (!isset($_SESSION)) session_start();
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../functions.php';
require_once __DIR__ . '/../auth.php';

if (!is_logged_in()) {
    header("Location: login.php");
    exit;
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Admin - minie_store</title>
<script src="https://cdn.tailwindcss.com"></script>
<style>
  :root{
    --pink:#E91E63; --pink-dark:#AD1457; --pink-soft:#F8BBD0; --bg:#FCE4EC;
  }
  body{ background:var(--bg); }
  .sidebar{ background: #880E4F; min-height:100vh; }
  .sidebar a{ color: #FCE4EC; display:block; padding:0.75rem 1.5rem; }
  .sidebar a:hover{ background:var(--pink-dark); color:#fff; }
  .active{ background:var(--pink) !important; color:#fff !important; font-weight:600; }
  .btn-pink{ background:var(--pink); color:#fff; border-radius:8px; padding:0.5rem 0.85rem; }
  .btn-pink:hover{ background:var(--pink-dark); }
</style>
</head>
<body class="flex">
<!-- SIDEBAR -->
<aside class="w-64 sidebar shadow-lg">
  <div class="p-6 text-2xl font-bold text-white border-b border-pink-200">🌸 minie_store</div>
  <nav class="mt-4">
    <a href="index.php" class="<?= basename($_SERVER['PHP_SELF'])=='index.php' ? 'active' : '' ?>">Dashboard</a>
    <a href="products.php" class="<?= basename($_SERVER['PHP_SELF'])=='products.php' ? 'active' : '' ?>">Produk</a>
    <a href="product_form.php" class="<?= basename($_SERVER['PHP_SELF'])=='product_form.php' ? 'active' : '' ?>">Tambah Produk</a>
    <a href="categories.php" class="<?= basename($_SERVER['PHP_SELF'])=='categories.php' ? 'active' : '' ?>">Kategori</a>
    <a href="orders.php" class="<?= basename($_SERVER['PHP_SELF'])=='orders.php' ? 'active' : '' ?>">Pesanan</a>
    <a href="customers.php" class="<?= basename($_SERVER['PHP_SELF'])=='customers.php' ? 'active' : '' ?>">Customers</a>
    <a href="reports.php" class="<?= basename($_SERVER['PHP_SELF'])=='reports.php' ? 'active' : '' ?>">Laporan</a>
  </nav>
  <div class="absolute bottom-6 w-64 px-6">
    <a href="../logout.php" class="block text-center btn-pink">Logout</a>
  </div>
</aside>

<!-- MAIN -->
<div class="flex-1 min-h-screen">
  <header class="bg-white shadow p-4 flex justify-between items-center">
    <div class="text-lg font-semibold text-gray-800"><?= ucfirst(str_replace('.php','',basename($_SERVER['PHP_SELF']))) ?></div>
    <div class="text-sm text-gray-700"><?= e($_SESSION['user']['full_name'] ?? 'Admin') ?></div>
  </header>
  <main class="p-6">
