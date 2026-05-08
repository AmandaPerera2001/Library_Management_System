<?php 
include '../auth/admin_check.php';  // Ensures only admin users can access this page.
include '../includes/header.php'; // Loads layout (navbar, styles)
include '../config/db.php';

if(isset($_GET['search']) && $_GET['search'] != ''){

    $search = $_GET['search'];

   $stmt = $conn->prepare("
        SELECT * FROM books 
        WHERE title LIKE ?
        OR author LIKE ?
        OR category LIKE ?
        ORDER BY book_id ASC
    ");

    $stmt->execute([
        "%$search%",
        "%$search%",
        "%$search%"
    ]);

    $books = $stmt->fetchAll();

} else {

    $books = $conn->query("
        SELECT * FROM books 
        ORDER BY book_id ASC
    ")->fetchAll();
}
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Books</h4>
    <div class="d-flex gap-2">

        <!------------- Search Form ------------->
        <form method="GET">

            <div class="input-group">

                <!-- Search Input -->
                <input 
                    type="text" 
                    name="search" 
                    class="form-control"
                    placeholder="Search Books"
                    value="<?= isset($_GET['search']) ? $_GET['search'] : '' ?>"
                >

                <!-- Search Button -->
                <button class="btn btn-dark">
                    Search
                </button>

            </div>

        </form>

        <!-- Add Book Button -->
        <a href="add.php" class="btn btn-primary">
            + Add Book
        </a>

    </div>

</div>


<div class="card shadow p-3">

    <table class="table table-hover table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Author</th>
                <th>Category</th>
                <th>Qty</th>
                <th>Action</th>
            </tr>
        </thead>

        <!-- Table body -->
        <tbody>
            <!-- Loop through all books -->
            <?php foreach($books as $b): ?>
            <tr>
                <td><?= $b['book_id'] ?></td>
                <td><?= $b['title'] ?></td>
                <td><?= $b['author'] ?></td>
                <td><?= $b['category'] ?></td>
                <td><?= $b['quantity'] ?></td>
                <td>
                    <!-- Edit button -->
                    <a href="edit.php?id=<?= $b['book_id'] ?>" 
                        class="btn btn-warning btn-sm">Edit
                    </a>

                    <!-- Delete button with confirmation -->
                    <a href="delete.php?id=<?= $b['book_id'] ?>" 
                        class="btn btn-danger btn-sm" 
                        onclick="return confirm('Are you sure?')"> 
                        Delete 
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>

            <!-- Display message if search returns empty -->
            <?php if(count($books) == 0): ?>

            <tr>
                <td colspan="6" class="text-center text-danger">
                    No books found
                </td>
            </tr>

            <?php endif; ?>

        </tbody>
    </table>

</div>

<?php include '../includes/footer.php'; ?>