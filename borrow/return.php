<?php 
include '../auth/admin_check.php';
include '../config/db.php';

if(isset($_GET['id'])){

    $id = $_GET['id'];

    try {
        // Start the Atomic Transaction
        $conn->beginTransaction();

    // Get book_id first
    $stmt = $conn->prepare("SELECT book_id FROM borrow WHERE borrow_id=?");
    $stmt->execute([$id]);
    $data = $stmt->fetch();

    if ($data) {
        $book_id = $data['book_id'];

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

    // SUCCESS: Permanently save both operations
    $conn->commit();

}else {
        // If the borrow ID doesn't exist, cancel
        $conn->rollBack();
}
} catch (Exception $e) {
        // FAILURE: If anything goes wrong (e.g., internet fails mid-way), 
        // undo everything to keep data consistent.
        $conn->rollBack();
        // Optionally log error: error_log($e->getMessage());
    }
}

header("Location:index.php");
exit;
?>