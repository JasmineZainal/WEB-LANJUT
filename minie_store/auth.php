<?php
// auth.php
require_once __DIR__ . '/config.php';

function admin_authenticate($username, $password){
    global $mysqli;
    $sql = "SELECT id, username, full_name, role FROM users WHERE username = ? AND password = SHA2(?,256) LIMIT 1";
    $stmt = $mysqli->prepare($sql);
    if(!$stmt) { return false; }
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $res = $stmt->get_result();
    if($res && $row = $res->fetch_assoc()){
        return $row;
    }
    return false;
}
