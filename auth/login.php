<?php
session_start();    // Start session to track user login state across pages
include '../config/db.php'; // Include database connection file


// ---------------------------- IF USER IS ALREADY LOGGED IN ----------------------------
if (isset($_SESSION['user'])) {
    // Check user role stored in session
    if ($_SESSION['user']['role'] === 'admin') {
        header("Location: ../dashboard.php");    // Redirect admin to admin dashboard
    } else {
        header("Location: ../user/dashboard.php");  // Redirect normal user to user dashboard
    }
    exit();
}


// ---------------------------- LOGIN PROCESS ----------------------------
$error = "";    // Store error messages if login fails

// Check if request method is POST (form submitted)
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get email and password from form input
    $email = $_POST['email'];
    $password = $_POST['password'];

    
    // ---------------------------- DATABASE USER LOOKUP ----------------------------
    $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");    // Prepare SQL query to prevent SQL injection
    $stmt->execute([$email]);   // Execute query with email parameter
    $u = $stmt->fetch();    // Fetch user record from database

    // ---------------------------- PASSWORD VERIFICATION ----------------------------
    // Check if user exists AND password matches hashed password
    if ($u && password_verify($password, $u['password'])) {

        // ---------------------------- SET SESSION DATA ----------------------------
        $_SESSION['user'] = [
            'user_id' => $u['user_id'],
            'name' => $u['name'],
            'email' => $u['email'],
            'role' => $u['role']
        ];

        // ---------------------------- REDIRECT BASED ON ROLE ----------------------------
        if ($u['role'] === 'admin') {
            header("Location: ../dashboard.php");   // Redirect admin user
        } else {
            header("Location: ../user/dashboard.php");  // Redirect normal user
        }
        exit();
        
    } else {
        $error = "Invalid email or password";   // If login fails, show error message
    }
}
?>




<!DOCTYPE html>
<html>
<head>
<title>Login - Library System</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: linear-gradient(135deg, #4e73df, #1cc88a);
    height: 100vh;
}

.login-card {
    border-radius: 15px;
}

.form-control:focus {
    box-shadow: none;
    border-color: #4e73df;
}

.btn-custom {
    background-color: #4e73df;
    color: white;
}

.btn-custom:hover {
    background-color: #2e59d9;
}

.logo {
    font-size: 28px;
    font-weight: bold;
    color: #4e73df;
}
</style>
</head>
<body>

<!-- Center login form vertically and horizontally -->
<div class="container d-flex align-items-center justify-content-center vh-100">

    <!-- Login card container -->
    <div class="card login-card shadow-lg p-4 col-md-4 col-sm-10">

        <!-- Header section -->
        <div class="text-center mb-4">
            <div class="logo">Library Management System</div>
            <p class="text-muted">Login to your account</p>
        </div>

        <!-- Error message display -->
        <?php if(!empty($error)): ?>
        <div class="alert alert-danger text-center">
            <?= $error ?>
        </div>
        <?php endif; ?>

        <!-- Login form -->
        <form method="POST">

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" placeholder="Enter email" required>
            </div>

            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" placeholder="Enter password" required>
            </div>

            <button class="btn btn-custom w-100">Login</button>

            <div class="text-center mt-4">
                <a href="register.php" class="btn btn-link w-100"> Don't have an account? Register </a>
            </div>

        </form>

    </div>

</div>

</body>
</html>