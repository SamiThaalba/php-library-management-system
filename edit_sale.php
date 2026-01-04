<?php
include 'header.php';
require 'db.php';
require 'utils.php';

requireAdmin();

$error = "";

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    $_SESSION['error'] = "Invalid sale ID.";
    header("Location: sales.php");
    exit;
}

$q = "SELECT * FROM sale WHERE sale_id = $id";
$res = mysqli_query($conn, $q);
if (!$res) {
    $_SESSION['error'] = "Database error occurred.";
    header("Location: sales.php");
    exit;
}

$sale = mysqli_fetch_assoc($res);

if (!$sale) {
    $_SESSION['error'] = "Sale not found.";
    header("Location: sales.php");
    exit;
}

$booksResult = mysqli_query($conn, "SELECT * FROM book ORDER BY title");
$borrowersResult = mysqli_query($conn, "SELECT * FROM borrower ORDER BY first_name");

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
    
    $saleDateValidation = validateDate($_POST['sale_date'] ?? '', 'Sale Date', true);
    if ($error === "" && !$saleDateValidation['valid']) {
        $error = $saleDateValidation['error'];
    }
    
    $salePriceValidation = validateFloat($_POST['sale_price'] ?? '', 'Sale Price', true, 0);
    if ($error === "" && !$salePriceValidation['valid']) {
        $error = $salePriceValidation['error'];
    }
    
    if ($error === "" && $bookValidation['value'] > 0) {
        $bookCheck = mysqli_query($conn, "SELECT book_id FROM book WHERE book_id = " . $bookValidation['value']);
        if (!$bookCheck || mysqli_num_rows($bookCheck) == 0) {
            $error = "Selected book does not exist.";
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
        $sale_date   = mysqli_real_escape_string($conn, $saleDateValidation['value']);
        $sale_price  = $salePriceValidation['value'];

        $sql = "UPDATE sale SET
                    book_id = $book_id,
                    borrower_id = $borrower_id,
                    sale_date = '$sale_date',
                    sale_price = $sale_price
                WHERE sale_id = $id";
        
        $result = executeQuery($conn, $sql, "Failed to update sale.");
        
        if ($result['success']) {
            $_SESSION['success'] = "Sale updated successfully!";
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

<style>
.form-box {
    width: 60%;
    margin: auto;
    background: white;
    padding: 30px;
    border-radius: 10px;
    margin-top: 40px;
}
.form-group {
    margin-bottom: 15px;
    font-size: 18px;
}
input, select {
    width: 300px;
    padding: 8px 12px;
    margin-top: 5px;
}
button {
    background: #1f2937;
    color: white;
    padding: 10px 20px;
    border-radius: 6px;
    cursor: pointer;
    border: none;
    font-size: 17px;
}
button:hover {
    background: #111827;
}
</style>

<div class="form-box">
<h2><i class="fas fa-edit"></i> Edit Sale</h2>

<?php 
displaySessionMessage();
displayError($error);
?>

<form method="post">

    <div class="form-group">
        <label>Book:</label><br>
        <select name="book_id">
            <?php while ($b = mysqli_fetch_assoc($books)) { ?>
                <option value="<?= $b['book_id']; ?>"
                    <?= $b['book_id'] == $sale['book_id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($b['title']); ?>
                </option>
            <?php } ?>
        </select>
    </div>

    <div class="form-group">
        <label>Borrower:</label><br>
        <select name="borrower_id">
            <?php while ($br = mysqli_fetch_assoc($borrowers)) { ?>
                <option value="<?= $br['borrower_id']; ?>"
                    <?= $br['borrower_id'] == $sale['borrower_id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($br['first_name'] . " " . $br['last_name']); ?>
                </option>
            <?php } ?>
        </select>
    </div>

    <div class="form-group">
        <label>Date:</label><br>
        <input type="date" name="sale_date" value="<?= $sale['sale_date']; ?>">
    </div>

    <div class="form-group">
        <label>Price:</label><br>
        <input type="number" name="sale_price" step="0.01" value="<?= $sale['sale_price']; ?>">
    </div>

    <button type="submit">Save</button>

</form>
</div>

<?php include 'footer.php'; ?>
