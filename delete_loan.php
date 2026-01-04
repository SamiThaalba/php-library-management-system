<?php
session_start();
require 'db.php';
require 'utils.php';

requireAdmin();

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    $_SESSION['error'] = "Invalid loan ID.";
    header("Location: loans.php");
    exit;
}

$check = mysqli_query($conn, "SELECT book_id FROM loan WHERE loan_id = $id");
if (!$check || mysqli_num_rows($check) == 0) {
    $_SESSION['error'] = "Loan not found.";
    header("Location: loans.php");
    exit;
}

$loanData = mysqli_fetch_assoc($check);
$book_id = $loanData['book_id'];

$result = executeQuery($conn, "DELETE FROM loan WHERE loan_id = $id", "Failed to delete loan.");

if ($result['success']) {
    mysqli_query($conn, "UPDATE book SET available = 1 WHERE book_id = $book_id");
    $_SESSION['success'] = "Loan deleted successfully! Book is now available.";
} else {
    $_SESSION['error'] = $result['error'];
}

header("Location: loans.php");
exit;
?>
