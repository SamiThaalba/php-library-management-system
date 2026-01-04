<?php
include 'header.php';
require 'db.php';
require 'utils.php';

$booksCount = 0;
$authorsCount = 0;
$publishersCount = 0;
$borrowersCount = 0;
$loansCount = 0;
$salesCount = 0;

$booksResult = mysqli_query($conn, "SELECT COUNT(*) AS c FROM book");
if ($booksResult) {
    $booksCount = mysqli_fetch_assoc($booksResult)['c'];
}

$authorsResult = mysqli_query($conn, "SELECT COUNT(*) AS c FROM author");
if ($authorsResult) {
    $authorsCount = mysqli_fetch_assoc($authorsResult)['c'];
}

$publishersResult = mysqli_query($conn, "SELECT COUNT(*) AS c FROM publisher");
if ($publishersResult) {
    $publishersCount = mysqli_fetch_assoc($publishersResult)['c'];
}

$borrowersResult = mysqli_query($conn, "SELECT COUNT(*) AS c FROM borrower");
if ($borrowersResult) {
    $borrowersCount = mysqli_fetch_assoc($borrowersResult)['c'];
}

$loansResult = mysqli_query($conn, "SELECT COUNT(*) AS c FROM loan");
if ($loansResult) {
    $loansCount = mysqli_fetch_assoc($loansResult)['c'];
}

$salesResult = mysqli_query($conn, "SELECT COUNT(*) AS c FROM sale");
if ($salesResult) {
    $salesCount = mysqli_fetch_assoc($salesResult)['c'];
}
?>
<h1><i class="fas fa-tachometer-alt"></i> Dashboard</h1>

<?php displaySessionMessage(); ?>
<p style="font-size: 1.1rem; color: var(--text-secondary);">Welcome to the Library Management System. Here's an overview of your data.</p>

<div class="cards">
    <div class="card">
        <div class="card-content">
            <div class="card-icon">
                <i class="fas fa-book"></i>
            </div>
            <div class="card-title">Total Books</div>
            <div class="card-value"><?= number_format($booksCount) ?></div>
            <a href="books.php" class="card-link">
                View All <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
    
    <div class="card">
        <div class="card-content">
            <div class="card-icon" style="background: linear-gradient(135deg, #8b5cf6, #ec4899);">
                <i class="fas fa-user-pen"></i>
            </div>
            <div class="card-title">Authors</div>
            <div class="card-value"><?= number_format($authorsCount) ?></div>
            <a href="authors.php" class="card-link">
                View All <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
    
    <div class="card">
        <div class="card-content">
            <div class="card-icon" style="background: linear-gradient(135deg, #3b82f6, #06b6d4);">
                <i class="fas fa-building"></i>
            </div>
            <div class="card-title">Publishers</div>
            <div class="card-value"><?= number_format($publishersCount) ?></div>
            <a href="publishers.php" class="card-link">
                View All <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
    
    <div class="card">
        <div class="card-content">
            <div class="card-icon" style="background: linear-gradient(135deg, #10b981, #059669);">
                <i class="fas fa-users"></i>
            </div>
            <div class="card-title">Borrowers</div>
            <div class="card-value"><?= number_format($borrowersCount) ?></div>
            <a href="borrowers.php" class="card-link">
                View All <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
    
    <div class="card">
        <div class="card-content">
            <div class="card-icon" style="background: linear-gradient(135deg, #f59e0b, #f97316);">
                <i class="fas fa-hand-holding"></i>
            </div>
            <div class="card-title">Active Loans</div>
            <div class="card-value"><?= number_format($loansCount) ?></div>
            <a href="loans.php" class="card-link">
                View All <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
    
    <div class="card">
        <div class="card-content">
            <div class="card-icon" style="background: linear-gradient(135deg, #ef4444, #dc2626);">
                <i class="fas fa-shopping-cart"></i>
            </div>
            <div class="card-title">Total Sales</div>
            <div class="card-value"><?= number_format($salesCount) ?></div>
            <a href="sales.php" class="card-link">
                View All <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
