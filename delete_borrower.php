<?php
session_start();
require 'db.php';
require 'utils.php';

requireAdmin();

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    $_SESSION['error'] = "Invalid borrower ID.";
    header("Location: borrowers.php");
    exit;
}

$check = mysqli_query($conn, "SELECT borrower_id FROM borrower WHERE borrower_id = $id");
if (!$check || mysqli_num_rows($check) == 0) {
    $_SESSION['error'] = "Borrower not found.";
    header("Location: borrowers.php");
    exit;
}

$result1 = executeQuery($conn, "DELETE FROM sale WHERE borrower_id = $id", "Failed to delete related sales.");
$result2 = executeQuery($conn, "DELETE FROM loan WHERE borrower_id = $id", "Failed to delete related loans.");

$result3 = executeQuery($conn, "DELETE FROM borrower WHERE borrower_id = $id", "Failed to delete borrower.");

if ($result3['success']) {
    $_SESSION['success'] = "Borrower and all related records deleted successfully!";
} else {
    $_SESSION['error'] = $result3['error'];
}

header("Location: borrowers.php");
exit;
?>
