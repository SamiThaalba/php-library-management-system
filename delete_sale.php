<?php
session_start();
require 'db.php';
require 'utils.php';

requireAdmin();

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    $_SESSION['error'] = "Invalid sale ID.";
    header("Location: sales.php");
    exit;
}

$check = mysqli_query($conn, "SELECT book_id FROM sale WHERE sale_id = $id");
if (!$check || mysqli_num_rows($check) == 0) {
    $_SESSION['error'] = "Sale not found.";
    header("Location: sales.php");
    exit;
}

$saleData = mysqli_fetch_assoc($check);
$book_id = $saleData['book_id'];

$result = executeQuery($conn, "DELETE FROM sale WHERE sale_id = $id", "Failed to delete sale.");

if ($result['success']) {
    mysqli_query($conn, "UPDATE book SET available = 1 WHERE book_id = $book_id");
    $_SESSION['success'] = "Sale deleted successfully! Book is now available.";
} else {
    $_SESSION['error'] = $result['error'];
}

header("Location: sales.php");
exit;
?>
