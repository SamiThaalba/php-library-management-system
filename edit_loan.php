<?php
include 'header.php';
require 'db.php';
require 'utils.php';

requireAdmin();

$error = "";

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    $_SESSION['error'] = "Invalid loan ID.";
    header("Location: loans.php");
    exit;
}

$res = mysqli_query($conn, "SELECT * FROM loan WHERE loan_id = $id");
if (!$res) {
    $_SESSION['error'] = "Database error occurred.";
    header("Location: loans.php");
    exit;
}

$l = mysqli_fetch_assoc($res);

if (!$l) {
    $_SESSION['error'] = "Loan not found.";
    header("Location: loans.php");
    exit;
}

$booksResult = mysqli_query($conn, "SELECT book_id, title FROM book ORDER BY title");
$borrowersResult = mysqli_query($conn, "SELECT borrower_id, first_name, last_name FROM borrower ORDER BY borrower_id");
$periodsResult = mysqli_query($conn, "SELECT * FROM loanperiod ORDER BY period_id");

if (!$booksResult || !$borrowersResult || !$periodsResult) {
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
    
    $periodValidation = validateInt($_POST['period_id'] ?? '', 'Loan Period', true, 1);
    if ($error === "" && !$periodValidation['valid']) {
        $error = $periodValidation['error'];
    }
    
    $loanDateValidation = validateDate($_POST['loan_date'] ?? date('Y-m-d'), 'Loan Date', true);
    if ($error === "" && !$loanDateValidation['valid']) {
        $error = $loanDateValidation['error'];
    }
    
    $dueDateValidation = validateDate($_POST['due_date'] ?? '', 'Due Date', true);
    if ($error === "" && !$dueDateValidation['valid']) {
        $error = $dueDateValidation['error'];
    }
    
    $returnDateValidation = validateDate($_POST['return_date'] ?? '', 'Return Date', false);
    if ($error === "" && !$returnDateValidation['valid']) {
        $error = $returnDateValidation['error'];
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
    
    if ($error === "" && $periodValidation['value'] > 0) {
        $periodCheck = mysqli_query($conn, "SELECT period_id FROM loanperiod WHERE period_id = " . $periodValidation['value']);
        if (!$periodCheck || mysqli_num_rows($periodCheck) == 0) {
            $error = "Selected loan period does not exist.";
        }
    }
    
    if ($error === "") {
        $book_id     = $bookValidation['value'];
        $borrower_id = $borrowerValidation['value'];
        $period_id   = $periodValidation['value'];
        $loan_date   = mysqli_real_escape_string($conn, $loanDateValidation['value']);
        $due_date    = mysqli_real_escape_string($conn, $dueDateValidation['value']);
        $return_date = $returnDateValidation['value'] ? "'" . mysqli_real_escape_string($conn, $returnDateValidation['value']) . "'" : 'NULL';

        $sql = "UPDATE loan
                SET borrower_id = $borrower_id,
                    book_id     = $book_id,
                    period_id   = $period_id,
                    loan_date   = '$loan_date',
                    due_date    = '$due_date',
                    return_date = $return_date
                WHERE loan_id = $id";
        
        $result = executeQuery($conn, $sql, "Failed to update loan.");
        
        if ($result['success']) {
            $_SESSION['success'] = "Loan updated successfully!";
            header("Location: loans.php");
            exit;
        } else {
            $error = $result['error'];
        }
    }
}

$books = $booksResult;
$borrowers = $borrowersResult;
$periods = $periodsResult;
?>
<h2><i class="fas fa-edit"></i> Edit Loan</h2>

<?php 
displaySessionMessage();
displayError($error);
?>

<form method="post">
    <div class="form-group">
        Book:<br>
        <select name="book_id">
            <?php while($b = mysqli_fetch_assoc($books)) { ?>
                <option value="<?= $b['book_id']; ?>" <?= $b['book_id'] == $l['book_id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($b['title']); ?>
                </option>
            <?php } ?>
        </select>
    </div>
    <div class="form-group">
        Borrower:<br>
        <select name="borrower_id">
            <?php while($br = mysqli_fetch_assoc($borrowers)) { ?>
                <option value="<?= $br['borrower_id']; ?>" <?= $br['borrower_id'] == $l['borrower_id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($br['first_name']." ".$br['last_name']); ?>
                </option>
            <?php } ?>
        </select>
    </div>
    <div class="form-group">
        Loan Period:<br>
        <select name="period_id">
            <?php while($p = mysqli_fetch_assoc($periods)) { ?>
                <option value="<?= $p['period_id']; ?>" <?= $p['period_id'] == $l['period_id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($p['period_name']); ?>
                </option>
            <?php } ?>
        </select>
    </div>
    <div class="form-group">
        Loan Date:<br>
        <input type="date" name="loan_date" value="<?= $l['loan_date']; ?>">
    </div>
    <div class="form-group">
        Due Date:<br>
        <input type="date" name="due_date" value="<?= $l['due_date']; ?>">
    </div>
    <div class="form-group">
        Return Date:<br>
        <input type="date" name="return_date" value="<?= $l['return_date']; ?>">
    </div>
    <button>Save</button>
</form>
<?php include 'footer.php'; ?>
