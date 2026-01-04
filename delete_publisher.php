<?php
session_start();
require 'db.php';
require 'utils.php';

requireAdmin();

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    $_SESSION['error'] = "Invalid publisher ID.";
    header("Location: publishers.php");
    exit;
}

$check = mysqli_query($conn, "SELECT publisher_id FROM publisher WHERE publisher_id = $id");
if (!$check || mysqli_num_rows($check) == 0) {
    $_SESSION['error'] = "Publisher not found.";
    header("Location: publishers.php");
    exit;
}

$result1 = executeQuery($conn, "UPDATE book SET publisher_id = NULL WHERE publisher_id = $id", "Failed to update related books.");

$result2 = executeQuery($conn, "DELETE FROM publisher WHERE publisher_id = $id", "Failed to delete publisher.");

if ($result2['success']) {
    $_SESSION['success'] = "Publisher deleted successfully!";
} else {
    $_SESSION['error'] = $result2['error'];
}

header("Location: publishers.php");
exit;
?>
