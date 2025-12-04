<?php
require_once __DIR__ . '/config.php';
session_start();

$user_id = $_SESSION['user_id'];

// Ambil data JSON
$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['image'])) {
    echo json_encode(["status"=>"error","message"=>"No image"]);
    exit;
}

$image = $data['image'];
$image = str_replace('data:image/jpeg;base64,', '', $image);
$image = base64_decode($image);

$folder = __DIR__ . "/uploads/profile/";
if (!is_dir($folder)) mkdir($folder, 0777, true);

$filename = "user_" . $user_id . "_" . time() . ".jpg";
$filepath = $folder . $filename;

file_put_contents($filepath, $image);

// Simpan ke database
$db_path = "uploads/profile/" . $filename;

$stmt = $mysqli->prepare("UPDATE customers SET photo=? WHERE id=?");
$stmt->bind_param("si", $db_path, $user_id);
$stmt->execute();

$_SESSION['user_avatar'] = "/minie_store/" . $db_path;

echo json_encode([
    "status" => "success",
    "path" => $db_path
]);
