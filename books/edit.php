<?php 
include '../auth/admin_check.php'; // Ensures only admin users can access this page.
include '../includes/header.php'; // Includes header (navbar, layout )
include '../config/db.php'; // Provides database access via $conn.


$id=$_GET['id']; // Retrieve book ID from URL (?id=)

// --------------- FETCH EXISTING BOOK DATA ---------------
$book=$conn->prepare("SELECT * FROM books WHERE book_id=?");
$book->execute([$id]);
$data=$book->fetch();

// --------------- UPDATE BOOK HANDLER ---------------
if($_POST){
$conn->prepare("UPDATE books SET title=?,author=?,category=?,quantity=? WHERE book_id=?")
->execute([
$_POST['title'],
$_POST['author'],
$_POST['category'],
$_POST['quantity'],
$id
]);
header("Location:index.php"); // Redirect after update to prevent form resubmission
}
?>



<div class="card shadow p-4 col-md-6">
    <h4>Edit Book</h4>

    <form method="POST">

        <input class="form-control mb-2" name="title" value="<?= $data['title'] ?>">
        <input class="form-control mb-2" name="author" value="<?= $data['author'] ?>">
        <input class="form-control mb-2" name="category" value="<?= $data['category'] ?>">
        <input class="form-control mb-2" name="quantity" value="<?= $data['quantity'] ?>">

        <button class="btn btn-primary">Update</button>
        <a href="index.php" class="btn btn-secondary">Cancel</a>

    </form>
</div>

<?php include '../includes/footer.php'; ?>