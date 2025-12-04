<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/config.php';

$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;

if (!$order_id) {
    die("Order tidak valid.");
}

// Update dari shipped → completed
$stmt = $mysqli->prepare("
    UPDATE orders 
    SET status = 'completed'
    WHERE id = ? AND status = 'shipped'
");
$stmt->bind_param("i", $order_id);
$stmt->execute();

header("Location: /minie_store/order_history.php?status=completed");
exit;
