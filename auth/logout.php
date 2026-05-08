<?php
session_start();    // Start the session so we can access session data
session_destroy();  // Removes all session data on the server, effectively logging the user out.
header("Location: /library_management_system/auth/login.php");  // After logout, the user is sent back to the login page.
exit();
?>