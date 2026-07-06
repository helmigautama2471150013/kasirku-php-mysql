<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function cek_login() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: index.php");
        exit;
    }
}

function is_admin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function is_kasir() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'kasir';
}

function hanya_admin() {
    if (!is_admin()) {
        header("Location: dashboard.php");
        exit;
    }
}

function hanya_kasir() {
    if (!is_kasir()) {
        header("Location: dashboard.php");
        exit;
    }
}
?>
