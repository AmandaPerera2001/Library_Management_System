<?php 
include '../auth/admin_check.php';
include '../config/db.php';

if(isset($_GET['id'])){

    $id = $_GET['id'];

    // Checking active borrow (not returned)
    $checkBorrow = $conn->prepare("
        SELECT COUNT(*) 
        FROM borrow 
        WHERE member_id = ? AND return_date IS NULL
    ");
    $checkBorrow->execute([$id]);
    $activeBorrow = $checkBorrow->fetchColumn();

    if($activeBorrow > 0){
        // Member not returned books
        echo "<script>alert('Member Deletion is not Allowed. \\n(This member has borrowed books that have not yet been returned)'); 
        window.location='index.php';</script>";
        exit;
    }

    // Not have borrowed books
    $stmt = $conn->prepare("DELETE FROM members WHERE member_id = ?");
    $stmt->execute([$id]);
}

// Redirect
header("Location:index.php");
exit;
?>