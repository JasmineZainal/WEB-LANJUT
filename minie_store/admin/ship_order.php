<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config.php';

$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;

if (!$order_id) {
    die("Order tidak valid.");
}

// Update dari packed → shipped
$stmt = $mysqli->prepare("
    UPDATE orders 
    SET status = 'shipped' 
    WHERE id = ? AND status = 'packed'
");
$stmt->bind_param("i", $order_id);
$stmt->execute();

// Redirect kembali
header("Location: orders_manage.php");
exit;
