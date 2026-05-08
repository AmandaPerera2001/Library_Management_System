<?php 
include '../auth/admin_check.php';
include '../includes/header.php'; 
include '../config/db.php';

$data = $conn->query("
    SELECT 
        br.borrow_id,
        m.name AS member,
        b.title AS book,
        br.borrow_date,
        br.return_date,
        br.status
    FROM borrow br
    JOIN members m ON br.member_id = m.member_id
    JOIN books b ON br.book_id = b.book_id
")->fetchAll();
?>

<div class="d-flex justify-content-between mb-3">
    <h4>Borrow Records</h4>
    <a href="add.php" class="btn btn-primary">+ Borrow Book</a>
</div>

<div class="card shadow p-3">

<table class="table table-striped table-hover">
<thead>
<tr>
    <th>ID</th>
    <th>Member</th>
    <th>Book</th>
    <th>Borrow Date</th>
    <th>Return Date</th>
    <th>Status</th>
    <th>Action</th>
</tr>
</thead>

<tbody>
<?php foreach($data as $d): ?>
<tr>
    <td><?= $d['borrow_id'] ?></td>
    <td><?= $d['member'] ?></td>
    <td><?= $d['book'] ?></td>
    <td><?= $d['borrow_date'] ?></td>
    <td><?= $d['return_date'] ?></td>
    <td>
        <span class="badge bg-<?= $d['status']=='Borrowed' ? 'warning' : 'success' ?>">
            <?= $d['status'] ?>
        </span>
    </td>
    <td>
        <?php if($d['status'] == 'Borrowed'): ?>
            <a href="return.php?id=<?= $d['borrow_id'] ?>" 
               class="btn btn-success btn-sm">
               Return
            </a>
        <?php endif; ?>
    </td>
</tr>
<?php endforeach; ?>
</tbody>

</table>

</div>

<?php include '../includes/footer.php'; ?>