<?php
session_start();

include 'auth/admin_check.php';
include 'config/db.php';

/* =========================
   STATS
========================= */

$totalBooks = $conn->query("SELECT SUM(quantity) FROM books")->fetchColumn();
$totalUsers = $conn->query("SELECT COUNT(*) FROM members")->fetchColumn();
$totalBorrow = $conn->query("SELECT COUNT(*) FROM borrow WHERE status='Borrowed'")->fetchColumn();
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body {
    background-color: #f4f6f9;
}

/* Sidebar */
.sidebar {
    height: 100vh;
    background: #212529;
    color: white;
    position: fixed;
    width: 230px;
}

.sidebar a {
    color: #adb5bd;
    display: block;
    padding: 12px 15px;
    text-decoration: none;
}

.sidebar a:hover {
    background: #343a40;
    color: white;
}

/* Content */
.content {
    margin-left: 230px;
    padding: 20px;
}

.topbar {
    background: white;
    padding: 12px 20px;
    border-radius: 10px;
    margin-bottom: 20px;
}
</style>

</head>

<body>

<!-- Sidebar -->
<div class="sidebar">
    <h4 class="text-center py-3">Library</h4>

    <a href="dashboard.php"><i class="fa fa-home"></i> Dashboard</a>
    <a href="books/index.php"><i class="fa fa-book"></i> Books</a>
    <a href="members/index.php"><i class="fa fa-users"></i> Members</a>
    <a href="borrow/index.php"><i class="fa fa-exchange-alt"></i> Borrow</a>
    <a href="reports/index.php"><i class="fa fa-chart-bar"></i> Reports</a>
    <a href="auth/logout.php"><i class="fa fa-sign-out-alt"></i> Logout</a>
</div>

<!-- Content -->
<div class="content">

    <div class="topbar d-flex justify-content-between">
        <h5>Dashboard</h5>
        <span>👤 <?php echo $_SESSION['user']['name']; ?></span>
    </div>

    <!-- CARDS -->
    <div class="row">

        <div class="col-md-4 mb-3">
            <div class="card bg-primary text-white p-3 text-center">
                <i class="fa fa-book"></i>
                <h6>Total Books</h6>
                <h2><?= $totalBooks ?: 0 ?></h2>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card bg-success text-white p-3 text-center">
                <i class="fa fa-users"></i>
                <h6>Total Members</h6>
                <h2><?= $totalUsers ?></h2>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card bg-warning text-dark p-3 text-center">
                <i class="fa fa-exchange-alt"></i>
                <h6>Borrowed Books</h6>
                <h2><?= $totalBorrow ?></h2>
            </div>
        </div>

    </div>

    <!-- RECENT BOOKS -->
    <div class="card mt-4 p-3">
        <h5>Recent Books</h5>

        <table class="table table-striped">
            <tr>
                <th>Title</th>
                <th>Author</th>
                <th>Quantity</th>
            </tr>

            <?php
            $books = $conn->query("SELECT * FROM books ORDER BY book_id DESC LIMIT 5")->fetchAll();

            foreach ($books as $b):
            ?>
            <tr>
                <td><?= $b['title'] ?></td>
                <td><?= $b['author'] ?></td>
                <td><?= $b['quantity'] ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>

</div>

</body>
</html>