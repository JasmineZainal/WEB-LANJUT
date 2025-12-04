<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function user_logged_in(): bool {
    return isset($_SESSION['user_id']);
}

function require_user_login() {
    if (!user_logged_in()) {
        header("Location: /minie_store/login.php");
        exit;
    }
}
