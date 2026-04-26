<?php
// ============================================
// FILE: includes/session.php
// Cek apakah user sudah login
// ============================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
