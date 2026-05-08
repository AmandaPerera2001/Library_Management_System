<?php 
include '../auth/admin_check.php';
include '../config/db.php'; 
include '../includes/header.php';


$books = $conn->query("SELECT COUNT(*) FROM books")->fetchColumn();
$borrow = $conn->query("SELECT COUNT(*) FROM borrow")->fetchColumn();
?>

<h4 class="text-center mb-4">Reports</h4>

<div class="row justify-content-center g-4">

    <!-- TOTAL BOOKS -->
    <div class="col-md-4 col-lg-3">
        <div class="card bg-primary text-white shadow text-center h-100"
             style="border-radius: 12px;">
            <div class="card-body d-flex flex-column justify-content-center">
                <h6 class="text-uppercase">Total Books</h6>
                <h2 class="fw-bold"><?= $books ?></h2>
            </div>
        </div>
    </div>

    <!-- BORROWED BOOKS -->
    <div class="col-md-4 col-lg-3">
        <div class="card bg-success text-white shadow text-center h-100"
             style="border-radius: 12px;">
            <div class="card-body d-flex flex-column justify-content-center">
                <h6 class="text-uppercase">Borrowed Books</h6>
                <h2 class="fw-bold"><?= $borrow ?></h2>
            </div>
        </div>
    </div>

</div>
<hr>

<h4 class="text-center mb-4">Borrowed Books</h4>


<table class="table table-striped">

    <tr>
        <th>Book</th>
        <th>Member</th>
        <th>Status</th>
    </tr>

    <?php
    $data = $conn->query("SELECT * FROM borrowed_books")->fetchAll();
    foreach($data as $d):
    ?>

    <tr>
        <td><?= $d['title'] ?></td>
        <td><?= $d['name'] ?></td>
        <td><?= $d['status'] ?></td>
    </tr>

    <?php endforeach; ?>

</table>

<?php include '../includes/footer.php'; ?>