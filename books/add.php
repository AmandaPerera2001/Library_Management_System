<?php 
include '../auth/admin_check.php'; // This file ensures only admin users can access this page. 
include '../includes/header.php';  // Includes navigation bar / layout header.
include '../config/db.php'; // Provides $conn for database queries.


// --------------------------- FORM SUBMISSION HANDLER ---------------------------
if($_POST){
// CALL STORED PROCEDURE - AddBook procedure inserts a new book into database.
$conn->prepare("CALL AddBook(?,?,?,?)")->execute([
$_POST['title'],
$_POST['author'],
$_POST['category'],
$_POST['quantity']
]);
header("Location:index.php"); // REDIRECT AFTER INSERT
}
?>




<div class="container mt-4">

    <div class="row justify-content-center">

        <div class="col-md-6">

            <div class="card shadow p-4 border-0" style="border-radius: 12px;">

                <h4 class="mb-3">Add Book</h4>

                <form method="POST">

                    <div class="mb-3">
                        <input class="form-control bg-light"
                               name="title"
                               placeholder="Book title"
                               required>
                    </div>

                    <div class="mb-3">
                        <input class="form-control bg-light"
                               name="author"
                               placeholder="Author name"
                               required>
                    </div>

                    <div class="mb-3">
                        <input class="form-control bg-light"
                               name="category"
                               placeholder="Category"
                               required>
                    </div>

                    <div class="mb-3">
                        <input class="form-control bg-light"
                               name="quantity"
                               type="number"
                               min="1"
                               placeholder="Quantity"
                               required>
                    </div>

                    <button class="btn btn-success w-100">
                        Add Book
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

<?php include '../includes/footer.php'; ?>  // PAGE FOOTER