<?php
session_start();
require 'db.php';
require 'utils.php';

requireAdmin();

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    $_SESSION['error'] = "Invalid author ID.";
    header("Location: authors.php");
    exit;
}

$check = mysqli_query($conn, "SELECT author_id FROM author WHERE author_id = $id");
if (!$check || mysqli_num_rows($check) == 0) {
    $_SESSION['error'] = "Author not found.";
    header("Location: authors.php");
    exit;
}

$result1 = executeQuery($conn, "DELETE FROM bookauthor WHERE author_id = $id", "Failed to delete book-author relationships.");

$result2 = executeQuery($conn, "DELETE FROM author WHERE author_id = $id", "Failed to delete author.");

if ($result2['success']) {
    $_SESSION['success'] = "Author and all related records deleted successfully!";
} else {
    $_SESSION['error'] = $result2['error'];
}

header("Location: authors.php");
exit;
?>
