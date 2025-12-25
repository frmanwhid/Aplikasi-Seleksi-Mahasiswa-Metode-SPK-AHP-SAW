<?php
// File ini untuk melindungi halaman yang memerlukan login
// Include file ini di setiap halaman yang memerlukan autentikasi

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>