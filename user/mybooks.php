<?php
session_start();
include '../config/db.php';

/* =========================
   AUTH CHECK
========================= */
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit();
}

/* =========================
   FIX MEMBER ID (IMPORTANT)
========================= */
$userId = $_SESSION['user']['member_id'] ?? null;

if (!$userId) {
    $stmt = $conn->prepare("SELECT member_id FROM users WHERE user_id = ?");
    $stmt->execute([$_SESSION['user']['user_id']]);
    $userId = $stmt->fetchColumn();
}

/* =========================
   FETCH BORROWED BOOKS
========================= */
$stmt = $conn->prepare("
SELECT b.title, br.borrow_date, br.status
FROM borrow br
JOIN books b ON br.book_id = b.book_id
WHERE br.member_id = ?
ORDER BY br.borrow_date DESC
");

$stmt->execute([$userId]);
$data = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
<title>My Borrowed Books</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body {
    background: #f8f9fa;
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
h3 {
    font-weight: 700;
    color: #1e3a8a;
}

/* USER NAME */
.text-muted {
    color: #64748b !important;
}

/* CARD */
.card {
    border: none;
    border-radius: 15px;
    background: #ffffff;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
}

/* TABLE */
.table thead {
    background: #1f2937;
    color: white;
}

.table tbody tr:hover {
    background: #f1f5f9;
}

/* BADGES */
.badge {
    padding: 6px 12px;
    border-radius: 20px;
    font-weight: 500;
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
        <h3>My Borrowed Books</h3>

        <span class="text-muted">
            <span style="color:#2563eb;">
                <?= htmlspecialchars($_SESSION['user']['name']); ?>
            </span>
        </span>
    </div>

    <!-- EMPTY STATE -->
    <?php if (count($data) == 0): ?>
        <div class="alert alert-info shadow-sm">
            No borrowed books found.
        </div>
    <?php endif; ?>

    <!-- TABLE CARD -->
    <div class="card p-3">

        <div class="table-responsive">
            <table class="table table-hover align-middle text-center">

                <thead>
                    <tr>
                        <th>Book</th>
                        <th>Borrow Date</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                <?php foreach($data as $d): ?>
                    <tr>
                        <td><?= htmlspecialchars($d['title']) ?></td>
                        <td><?= $d['borrow_date'] ?></td>

                        <td>
                            <?php if($d['status'] == "Borrowed"): ?>
                                <span class="badge bg-warning text-dark">Borrowed</span>
                            <?php else: ?>
                                <span class="badge bg-success">Returned</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>

                </tbody>

            </table>
        </div>

    </div>

</div>

</body>
</html>