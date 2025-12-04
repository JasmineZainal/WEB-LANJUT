<?php
// functions.php
if (!isset($_SESSION)) session_start();
require_once __DIR__ . '/config.php';

function e($s){ return htmlspecialchars($s, ENT_QUOTES); }

function is_logged_in(){
    return isset($_SESSION['user']);
}

function require_login(){
    if(!is_logged_in()){
        header('Location: /minie_store/admin/login.php');
        exit;
    }
}

function flash_set($msg){
    $_SESSION['flash'] = $msg;
}
function flash_get(){
    if(isset($_SESSION['flash'])){
        $m = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $m;
    }
    return null;
}
