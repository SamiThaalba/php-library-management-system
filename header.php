<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="نظام إدارة المكتبة - Library Management System">
    <title>نظام إدارة المكتبة</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
    <div class="navbar-left">
        <a href="index.php" class="navbar-brand">
            <i class="fas fa-book-reader"></i>
            <span>Library Management System</span>
        </a>
    </div>
    <div class="navbar-menu">
        <a href="index.php"><i class="fas fa-home"></i> Home</a>
        <a href="books.php"><i class="fas fa-book"></i> Books</a>
        <a href="authors.php"><i class="fas fa-user-pen"></i> Authors</a>
        <a href="publishers.php"><i class="fas fa-building"></i> Publishers</a>
        <a href="borrowers.php"><i class="fas fa-users"></i> Borrowers</a>
        <a href="loans.php"><i class="fas fa-hand-holding"></i> Loans</a>
        <a href="sales.php"><i class="fas fa-shopping-cart"></i> Sales</a>
        <a href="reports1.php"><i class="fas fa-chart-bar"></i> Reports</a>
        <a href="about.php"><i class="fas fa-info-circle"></i> About</a>
        <a href="logout.php" class="logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>
    <div class="navbar-user">
        <i class="fas fa-user-circle"></i>
        <span><?= htmlspecialchars($_SESSION['username']); ?></span>
        <span style="opacity: 0.6;">(<?= htmlspecialchars($_SESSION['role']); ?>)</span>
    </div>
</div>

<div class="container">
