<!-- borrow -- add.php -->

<?php 
include '../auth/admin_check.php';
include '../includes/header.php'; 
include '../config/db.php';

// Load members and books
$members = $conn->query("SELECT * FROM members")->fetchAll();
$books = $conn->query("SELECT * FROM books")->fetchAll();

if($_POST){

    $book_id = $_POST['book_id'];

    // Check book stock first
    $check = $conn->prepare("SELECT quantity FROM books WHERE book_id=?");
    $check->execute([$book_id]);
    $book = $check->fetch();

    if($book && $book['quantity'] > 0){

        // Insert borrow record
        $conn->prepare("
            INSERT INTO borrow(member_id, book_id, borrow_date, status) 
            VALUES(?, ?, CURDATE(), 'Borrowed')
        ")->execute([
            $_POST['member_id'],
            $book_id
        ]);

        // Decrease book quantity
        $conn->prepare("
            UPDATE books 
            SET quantity = quantity - 1 
            WHERE book_id = ?
        ")->execute([$book_id]);

        header("Location:index.php");
        exit;

    } else {
        $error = "⚠️ Book is out of stock!";
    }
}
?>

<div class="card shadow p-4 col-md-6">
    <h4>Borrow Book</h4>

    <?php if(isset($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">

        <!-- Member -->
        <select class="form-control mb-2" name="member_id" required>
            <option value="">Select Member</option>
            <?php foreach($members as $m): ?>
                <option value="<?= $m['member_id'] ?>">
                    <?= $m['name'] ?>
                </option>
            <?php endforeach; ?>
        </select>

        <!-- Book -->
        <select class="form-control mb-2" name="book_id" required>
            <option value="">Select Book</option>
            <?php foreach($books as $b): ?>
                <option value="<?= $b['book_id'] ?>">
                    <?= $b['title'] ?> (Stock: <?= $b['quantity'] ?>)
                </option>
            <?php endforeach; ?>
        </select>

        <!-- <button class="btn btn-success w-100">Borrow</button> -->
        <button class="btn btn-primary">Borrow</button>

    </form>
</div>

<?php include '../includes/footer.php'; ?>




<!-- borrow -- return.php -->
 <?php 
include '../auth/admin_check.php';
include '../config/db.php';

if(isset($_GET['id'])){

    $id = $_GET['id'];

    // Get book_id first
    $stmt = $conn->prepare("SELECT book_id FROM borrow WHERE borrow_id=?");
    $stmt->execute([$id]);
    $data = $stmt->fetch();

    // Update borrow status
    $conn->prepare("
        UPDATE borrow 
        SET status='Returned', return_date=CURDATE()
        WHERE borrow_id=?
    ")->execute([$id]);

    // Increase book quantity
    $conn->prepare("
        UPDATE books 
        SET quantity = quantity + 1
        WHERE book_id=?
    ")->execute([$data['book_id']]);

}

header("Location:index.php");
exit;
?>
