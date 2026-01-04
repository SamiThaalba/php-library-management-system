<?php
include 'header.php';
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);



require_once __DIR__ . '/Reports.php';
?>

<h2>Reports</h2>

<form method="get" style="margin-bottom:20px;">
    <label><strong>Select Report:</strong></label><br>
    <select name="report" required>
        <option value="">-- Choose --</option>
        <option value="total_value">Total value of all books</option>
        <option value="books_by_author">Books by author (needs Author ID)</option>
        <option value="borrower_books">Borrower book history (needs Borrower ID)</option>
        <option value="current_loans">Current loans</option>
        <option value="books_by_country">Books by publisher country</option>
        <option value="never_borrowed">Borrowers who never borrowed/bought</option>
        <option value="multi_authors">Books with multiple authors</option>
        <option value="sold_books">Books sold & sale prices</option>
        <option value="available_books">Books currently available</option>
        <option value="loan_history">Loan history (needs Borrower ID)</option>
        <option value="books_per_category">Books per category</option>
    </select>

    <br><br>

    <label><strong>Parameter (ID / Country if needed):</strong></label><br>
    <input name="param" placeholder="e.g. 3 or Palestine">

    <br><br>
    <button type="submit">Run Report</button>
</form>

<hr>

<?php
if (!isset($_GET['report']) || $_GET['report'] == "") {
    include 'footer.php';
    exit;
}

$report = $_GET['report'];
$param = $_GET['param'] ?? "";

switch ($report) {

    case "total_value":
        $res = Reports::totalValue($conn);
        echo "<h3>Total Value of All Books</h3>";
        break;

    case "books_by_author":
        $res = Reports::booksByAuthor($conn, $param);
        echo "<h3>Books by Author ID: " . htmlspecialchars($param) . "</h3>";
        break;

    case "borrower_books":
        $res = Reports::borrowerHistory($conn, $param);
        echo "<h3>Borrower History (Borrower ID: " . htmlspecialchars($param) . ")</h3>";
        break;

    case "current_loans":
        $res = Reports::currentLoans($conn);
        echo "<h3>Current Loans</h3>";
        break;

    case "books_by_country":
        $res = Reports::booksByCountry($conn, $param);
        echo "<h3>Books Published in: " . htmlspecialchars($param) . "</h3>";
        break;

    case "never_borrowed":
        $res = Reports::neverBorrowed($conn);
        echo "<h3>Borrowers Who Never Borrowed or Bought</h3>";
        break;

    case "multi_authors":
        $res = Reports::multipleAuthors($conn);
        echo "<h3>Books with Multiple Authors</h3>";
        break;

    case "sold_books":
        $res = Reports::soldBooks($conn);
        echo "<h3>Sold Books</h3>";
        break;

    case "available_books":
        $res = Reports::availableBooks($conn);
        echo "<h3>Books Currently Available</h3>";
        break;

    case "loan_history":
        $res = Reports::loanHistory($conn, $param);
        echo "<h3>Loan History for Borrower ID: " . htmlspecialchars($param) . "</h3>";
        break;

    case "books_per_category":
        $res = Reports::booksPerCategory($conn);
        echo "<h3>Books per Category</h3>";
        break;

    default:
        echo "<p>Invalid Report Selected.</p>";
        include 'footer.php';
        exit;
}

if (!$res || mysqli_num_rows($res) == 0) {
    echo "<p>No data found for this report.</p>";
    include 'footer.php';
    exit;
}

echo "<table border='1' cellpadding='8' cellspacing='0' style='margin-top:20px;'>";

$firstRow = mysqli_fetch_assoc($res);
echo "<tr>";
foreach ($firstRow as $col => $val) {
    echo "<th>" . htmlspecialchars($col) . "</th>";
}
echo "</tr>";

echo "<tr>";
foreach ($firstRow as $val) {
    echo "<td>" . htmlspecialchars($val) . "</td>";
}
echo "</tr>";

while ($row = mysqli_fetch_assoc($res)) {
    echo "<tr>";
    foreach ($row as $val) {
        echo "<td>" . htmlspecialchars($val) . "</td>";
    }
    echo "</tr>";
}

echo "</table>";

include 'footer.php';
?>  
