<?php
include '../auth/admin_check.php'; // Only admin users can delete books.
include '../config/db.php'; // Database connection

$id = $_GET['id']; // Get book Id

// Check if book is used in borrow table
$check = $conn->prepare("SELECT COUNT(*) FROM borrow WHERE book_id=?");
$check->execute([$id]);

$count = $check->fetchColumn(); // // Get number of borrow records using this book
// If the book is already borrowed, it cannot be deleted.
if($count > 0){
    header("Location:index.php?error=Book is used in borrow records");
    exit;
}

// Safe deletion if no dependencies exist
$conn->prepare("DELETE FROM books WHERE book_id=?")
->execute([$id]);

header("Location:index.php?success=Book deleted"); // Redirect back to book list with success message.
exit;
?>