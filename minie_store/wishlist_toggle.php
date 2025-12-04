<?php
session_start();

if (!isset($_SESSION['wishlist'])) {
    $_SESSION['wishlist'] = [];
}

$id = (int)($_POST['product_id'] ?? 0);

if ($id > 0) {
    if (in_array($id, $_SESSION['wishlist'])) {
        // Hapus wishlist
        $_SESSION['wishlist'] = array_diff($_SESSION['wishlist'], [$id]);
    } else {
        // Tambah wishlist
        $_SESSION['wishlist'][] = $id;
    }
}

// Balik ke halaman produk
header("Location: " . $_SERVER['HTTP_REFERER']);
exit;
