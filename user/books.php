<?php
session_start();
include '../config/db.php';

/* =========================
   SECURITY CHECK
========================= */
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit();
}

/* =========================
   FETCH BOOKS ONLY
========================= */
$books = $conn->query("SELECT * FROM books")->fetchAll();
?>


<!DOCTYPE html>
<html>
<head>
<title>Books</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body {
    background: linear-gradient(135deg, #eef2ff, #f8fafc);
    font-family: 'Segoe UI', sans-serif;
}

/* Sidebar */
.sidebar {
    width: 250px;
    height: 100vh;
    position: fixed;
    background: linear-gradient(180deg, #1e3a8a, #1f2937);
    color: white;
    padding-top: 20px;
}

.sidebar h4 {
    color: #e0e7ff;
}

.sidebar a {
    display: block;
    color: #cbd5e1;
    padding: 12px 20px;
    text-decoration: none;
    border-left: 3px solid transparent;
    transition: 0.3s;
}

.sidebar a:hover {
    background: rgba(255,255,255,0.1);
    color: #ffffff;
    border-left: 3px solid #60a5fa;
}

/* Icons color */
.fa {
    color: #3b82f6;
}

/* CONTENT */
.content {
    margin-left: 260px;
    padding: 20px;
}

/* HEADER */
.page-title {
    font-weight: 700;
    color: #1e3a8a;
}

/* BOOK CARD */
.book-card {
    border: none;
    border-radius: 15px;
    background: #ffffff;
    transition: 0.3s;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
}

.book-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

/* BOOK TITLE */
.book-title {
    font-weight: 600;
    color: #111827;
}

/* AUTHOR */
.book-meta {
    color: #6b7280;
    font-size: 14px;
}

/* QUANTITY BADGE */
.qty-badge {
    display: inline-block;
    padding: 5px 12px;
    font-size: 12px;
    border-radius: 20px;
    background: linear-gradient(135deg, #3b82f6, #2563eb);
    color: white;
    font-weight: 500;
}

/* HEADER TEXT */
.text-muted {
    color: #64748b !important;
}

/* MOBILE */
@media (max-width: 768px) {
    .sidebar {
        position: relative;
        width: 100%;
        height: auto;
    }

    .content {
        margin-left: 0;
    }
}
</style>

</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h4 class="text-center mb-4">Library Management System</h4>

    <a href="dashboard.php"><i class="fa fa-home me-2"></i> Dashboard</a>
    <a href="books.php"><i class="fa fa-book me-2"></i> View Books</a>
    <a href="mybooks.php"><i class="fa fa-bookmark me-2"></i> My Borrowed Books</a>
    <a href="../auth/logout.php"><i class="fa fa-sign-out-alt me-2"></i> Logout</a>
</div>

<!-- CONTENT -->
<div class="content">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="page-title"> Available Books</h3>

        <span class="text-muted">
            Welcome, 
            <span style="color:#2563eb;">
                <?= htmlspecialchars($_SESSION['user']['name']); ?>
            </span>
        </span>
    </div>

    <!-- BOOK GRID -->
    <div class="row">

        <?php foreach($books as $b): ?>
        <div class="col-md-4 mb-4">

            <div class="card book-card p-3">

                <!-- TITLE -->
                <h5 class="book-title">
                    <i class="fa fa-book me-2 text-primary"></i>
                    <?= htmlspecialchars($b['title']) ?>
                </h5>

                <!-- AUTHOR -->
                <p class="book-meta mb-2">
                    <i class="fa fa-user me-2"></i>
                    <?= htmlspecialchars($b['author']) ?>
                </p>

                <!-- QUANTITY -->
                <span class="qty-badge d-block text-center mx-auto">
                    Quantity: <?= $b['quantity'] ?>
                </span>

            </div>

        </div>
        <?php endforeach; ?>

    </div>

</div>

</body>
</html>