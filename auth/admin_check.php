<?php
// Check if a session has already been started
if (session_status() === PHP_SESSION_NONE) {
    session_start();    // Start a new session or resume existing one
}

// Check if the 'user' key exists in session
if (!isset($_SESSION['user'])) {
    header("Location: /library_management_system/auth/login.php");  // Redirect the user to the login page
    exit(); // Stop script execution after redirect
}
?>