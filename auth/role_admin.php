<?php
// -------------- SESSION CHECK START --------------
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// --------------ADMIN AUTHORIZATION CHECK --------------
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    // If user is NOT logged in OR not an admin, redirect them to the login page
    header("Location: /library_management_system/auth/login.php");
    exit();
}
?>