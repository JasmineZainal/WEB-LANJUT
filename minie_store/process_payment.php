<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] !== "POST") {
    die("Akses ditolak.");
}

$order_id = (int)$_POST['order_id'];
$method   = $_POST['method'] ?? "";

if (!$order_id || !$method) {
    die("Data tidak valid.");
}

// Update status jadi DIKEMAS
$stmt = $mysqli->prepare("
    UPDATE orders 
    SET status = 'packed' 
    WHERE id = ? AND status = 'pending'
");
$stmt->bind_param("i", $order_id);
$stmt->execute();

// Redirect ke halaman dikemas
header("Location: /minie_store/order_history.php?status=packed");
exit;
