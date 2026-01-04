<?php
include 'header.php';
require 'db.php';
require 'utils.php';

requireAdmin();

$error = "";

$booksResult = mysqli_query($conn, "SELECT b.book_id, b.title 
                                    FROM book b
                                    WHERE b.available = 1
                                    ORDER BY b.title");

$borrowersResult = mysqli_query($conn, "SELECT borrower_id, first_name, last_name 
                                       FROM borrower
                                       ORDER BY borrower_id");

if (!$booksResult || !$borrowersResult) {
    $error = "Failed to load required data. Please try again.";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bookValidation = validateInt($_POST['book_id'] ?? '', 'Book', true, 1);
    if (!$bookValidation['valid']) {
        $error = $bookValidation['error'];
    }

    $borrowerValidation = validateInt($_POST['borrower_id'] ?? '', 'Borrower', true, 1);
    if ($error === "" && !$borrowerValidation['valid']) {
        $error = $borrowerValidation['error'];
    }

    $saleDateValidation = validateDate($_POST['sale_date'] ?? date('Y-m-d'), 'Sale Date', true);
    if ($error === "" && !$saleDateValidation['valid']) {
        $error = $saleDateValidation['error'];
    }

    $salePriceValidation = validateFloat($_POST['sale_price'] ?? '', 'Sale Price', true, 0);
    if ($error === "" && !$salePriceValidation['valid']) {
        $error = $salePriceValidation['error'];
    }

    if ($error === "" && $bookValidation['value'] > 0) {
        $bookCheck = mysqli_query($conn, "SELECT book_id, available FROM book WHERE book_id = " . $bookValidation['value']);
        if (!$bookCheck || mysqli_num_rows($bookCheck) == 0) {
            $error = "Selected book does not exist.";
        } else {
            $bookData = mysqli_fetch_assoc($bookCheck);
            if ($bookData['available'] != 1) {
                $error = "Selected book is not available for sale.";
            }
        }
    }

    if ($error === "" && $borrowerValidation['value'] > 0) {
        $borrowerCheck = mysqli_query($conn, "SELECT borrower_id FROM borrower WHERE borrower_id = " . $borrowerValidation['value']);
        if (!$borrowerCheck || mysqli_num_rows($borrowerCheck) == 0) {
            $error = "Selected borrower does not exist.";
        }
    }

    if ($error === "") {
        $book_id     = $bookValidation['value'];
        $borrower_id = $borrowerValidation['value'];
        $sale_date   = $saleDateValidation['value'];
        $sale_price  = $salePriceValidation['value'];

        $sale_dateEsc = mysqli_real_escape_string($conn, $sale_date);

        $sql = "INSERT INTO sale(book_id, borrower_id, sale_date, sale_price)
                VALUES($book_id, $borrower_id, '$sale_dateEsc', $sale_price)";

        $result = executeQuery($conn, $sql, "Failed to add sale.");

        if ($result['success']) {
            mysqli_query($conn, "UPDATE book SET available = 0 WHERE book_id = $book_id");
            $_SESSION['success'] = "Sale added successfully!";
            header("Location: sales.php");
            exit;
        } else {
            $error = $result['error'];
        }
    }
}

$books = $booksResult;
$borrowers = $borrowersResult;
?>
<h2><i class="fas fa-plus-circle"></i> Add New Sale</h2>

<?php
displaySessionMessage();
displayError($error);
?>

<form method="post">
    <div class="form-group">
        Book:<br>
        <select name="book_id">
            <?php while ($b = mysqli_fetch_assoc($books)) { ?>
                <option value="<?= $b['book_id']; ?>"><?= htmlspecialchars($b['title']); ?></option>
            <?php } ?>
        </select>
    </div>
    <div class="form-group">
        Borrower:<br>
        <select name="borrower_id">
            <?php while ($br = mysqli_fetch_assoc($borrowers)) { ?>
                <option value="<?= $br['borrower_id']; ?>"><?= htmlspecialchars($br['first_name'] . " " . $br['last_name']); ?></option>
            <?php } ?>
        </select>
    </div>
    <div class="form-group">
        Sale Date:<br>
        <input type="date" name="sale_date" value="<?= date('Y-m-d'); ?>">
    </div>
    <div class="form-group">
        Sale Price:<br>
        <input type="number" step="0.01" name="sale_price">
    </div>
    <button>Add</button>
</form>
<?php include 'footer.php'; ?>