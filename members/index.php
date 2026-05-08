<?php 
include '../auth/admin_check.php';
include '../config/db.php'; 
include '../includes/header.php';  

$members = $conn->query("SELECT * FROM members")->fetchAll(); 
?>

<div class="d-flex justify-content-between mb-3">
    <h4>Members</h4>
    <a href="add.php" class="btn btn-primary">+ Add Member</a>
</div>

<div class="card p-3 shadow">

<table class="table table-striped table-hover">
<thead>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Phone</th>
    <th>Address</th>
    <th>Join Date</th>
    <th>Action</th>
</tr>
</thead>

<tbody>
<?php foreach($members as $m): ?>
<tr>
    <td><?= $m['member_id'] ?></td>
    <td><?= $m['name'] ?></td>
    <td><?= $m['email'] ?></td>
    <td><?= $m['phone'] ?></td>
    <td><?= $m['address'] ?></td>
    <td><?= $m['join_date'] ?></td>
    <td>
        <a href="edit.php?id=<?= $m['member_id'] ?>" class="btn btn-warning btn-sm">Edit</a>
        <a href="delete.php?id=<?= $m['member_id'] ?>" class="btn btn-danger btn-sm"
           onclick="return confirm('Are you sure?')">
           Delete
        </a>
    </td>
</tr>
<?php endforeach; ?>
</tbody>

</table>

</div>

<?php include '../includes/footer.php'; ?>