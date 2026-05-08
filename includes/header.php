<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user'])) {
    header("Location: /library_management_system/auth/login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Library System</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body { background: #f4f6f9; }

.sidebar {
    width: 230px;
    height: 100vh;
    position: fixed;
    background: #212529;
    color: white;
}

.sidebar a {
    display: block;
    color: #ccc;
    padding: 12px;
    text-decoration: none;
}

.sidebar a:hover {
    background: #343a40;
    color: white;
}

.content {
    margin-left: 230px;
    padding: 20px;
}

.topbar {
    background: white;
    padding: 10px 20px;
    border-radius: 10px;
    margin-bottom: 20px;
}
</style>

</head>

<body>

<!-- Sidebar -->
<div class="sidebar">
    <h4 class="text-center py-3">Library</h4>

    <a href="../dashboard.php"><i class="fa fa-home"></i> Dashboard</a>
    <a href="../books/index.php"><i class="fa fa-book"></i> Books</a>
    <a href="../members/index.php"><i class="fa fa-users"></i> Members</a>
    <a href="../borrow/index.php"><i class="fa fa-exchange-alt"></i> Borrow</a>
    <a href="../reports/index.php"><i class="fa fa-chart-bar"></i> Reports</a>
    <a href="../auth/logout.php"><i class="fa fa-sign-out-alt"></i> Logout</a>
</div>

<div class="content">

<!-- Topbar -->
<div class="topbar d-flex justify-content-between align-items-center">
    <h5 class="mb-0">Library Management System</h5>
    <span>👤 <?= $_SESSION['user']['name']; ?></span>
</div>