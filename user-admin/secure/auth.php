<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function require_login() {
    if (empty($_SESSION['admin_logged_in'])) {
        header('Location: login.php');
        exit;
    }
}

function require_admin() {
    require_login();
    if ($_SESSION['role'] !== 'Admin' && $_SESSION['role'] !== 'Developer') {
        header('Location: dashboard.php'); // Or show an access denied page
        exit;
    }
}
?>