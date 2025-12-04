<?php
session_start();
$id = $_GET['id'];

if (!isset($_SESSION['wishlist'])) {
    $_SESSION['wishlist'] = [];
}

$_SESSION['wishlist'][] = $id;

echo "ok";
