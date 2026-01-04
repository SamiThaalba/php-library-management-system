<?php
session_start();
require 'db.php';
require 'utils.php';

requireAdmin();

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    $_SESSION['error'] = "Invalid book ID.";
    header("Location: books.php");
    exit;
}

$check = mysqli_query($conn, "SELECT book_id FROM book WHERE book_id = $id");
if (!$check || mysqli_num_rows($check) == 0) {
    $_SESSION['error'] = "Book not found.";
    header("Location: books.php");
    exit;
}

$result1 = executeQuery($conn, "DELETE FROM sale WHERE book_id = $id", "Failed to delete related sales.");
$result2 = executeQuery($conn, "DELETE FROM loan WHERE book_id = $id", "Failed to delete related loans.");
$result3 = executeQuery($conn, "DELETE FROM bookauthor WHERE book_id = $id", "Failed to delete book-author relationships.");

$result4 = executeQuery($conn, "DELETE FROM book WHERE book_id = $id", "Failed to delete book.");

if ($result4['success']) {
    $_SESSION['success'] = "Book and all related records deleted successfully!";
} else {
    $_SESSION['error'] = $result4['error'];
}

header("Location: books.php");
exit;
?>
