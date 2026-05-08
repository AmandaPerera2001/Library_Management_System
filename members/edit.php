<?php 
include '../auth/admin_check.php';
include '../config/db.php';
include '../includes/header.php';

// Get member by ID
$id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM members WHERE member_id = ?");
$stmt->execute([$id]);
$member = $stmt->fetch();

// Update data
if($_POST){
    $stmt = $conn->prepare("
        UPDATE members 
        SET name = ?, email = ?, phone = ?, address = ?, join_date = ?
        WHERE member_id = ?
    ");

    $stmt->execute([
        $_POST['name'],
        $_POST['email'],
        $_POST['phone'],
        $_POST['address'],
        $_POST['join_date'],
        $id
    ]);

    header("Location:index.php");
}
?>

<div class="card shadow p-4 col-md-6">
    <h4>Edit Member</h4>

    <form method="POST">

        <input class="form-control mb-2" name="name" 
               value="<?= $member['name'] ?>" required>

        <input class="form-control mb-2" name="email" 
               value="<?= $member['email'] ?>" required>

        <input class="form-control mb-2" name="phone" 
               value="<?= $member['phone'] ?>">

        <input class="form-control mb-2" name="address" 
               value="<?= $member['address'] ?>">

        <input class="form-control mb-2" type="date" name="join_date" 
               value="<?= $member['join_date'] ?>">

        <!-- <button class="btn btn-success">Update</button> -->
        <button class="btn btn-primary">Update</button>
        <a href="index.php" class="btn btn-secondary">Cancel</a>

    </form>
</div>

<?php include '../includes/footer.php'; ?>