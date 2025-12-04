<?php
session_start();

if (!isset($_SESSION['wishlist'])) {
    $_SESSION['wishlist'] = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $product_id = (int) $_POST['product_id'];
    $action = $_POST['action'] ?? '';

    // Tambah ke wishlist
    if ($action === 'add') {

        if (!in_array($product_id, $_SESSION['wishlist'])) {
            $_SESSION['wishlist'][] = $product_id;
        }
    }

    // Hapus dari wishlist
    if ($action === 'remove') {
        $_SESSION['wishlist'] = array_diff($_SESSION['wishlist'], [$product_id]);
    }
}

// Balik ke halaman sebelumnya
header("Location: " . $_SERVER['HTTP_REFERER']);
exit;
