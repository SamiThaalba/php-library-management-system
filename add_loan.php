<?php
include 'header.php';
require 'db.php';
require 'utils.php';

requireAdmin();

$error = "";

$booksResult = mysqli_query($conn, "SELECT book_id, title FROM book WHERE available = 1 ORDER BY title");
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
    
    if ($error === "" && $bookValidation['value'] > 0) {
        $bookCheck = mysqli_query($conn, "SELECT book_id, available FROM book WHERE book_id = " . $bookValidation['value']);
        if (!$bookCheck || mysqli_num_rows($bookCheck) == 0) {
            $error = "Selected book does not exist.";
        } else {
            $bookData = mysqli_fetch_assoc($bookCheck);
            if ($bookData['available'] != 1) {
                $error = "Selected book is not available for loan.";
            }
        }
    }
    
    if ($error === "" && $borrowerValidation['value'] > 0) {
        $borrowerCheck = mysqli_query($conn, "SELECT borrower_id FROM borrower WHERE borrower_id = " . $borrowerValidation['value']);
        if (!$borrowerCheck || mysqli_num_rows($borrowerCheck) == 0) {
            $error = "Selected borrower does not exist.";
        }
    }
    
    if ($error === "" && $periodValidation['value'] > 0) {
        $resDays = mysqli_query($conn, "SELECT days FROM loanperiod WHERE period_id = " . $periodValidation['value']);
        if (!$resDays || mysqli_num_rows($resDays) == 0) {
            $error = "Selected loan period does not exist.";
        }
    }
    
    if ($error === "") {
        $book_id     = $bookValidation['value'];
        $borrower_id = $borrowerValidation['value'];
        $period_id   = $periodValidation['value'];
        $loan_date   = $loanDateValidation['value'];

        $resDays = mysqli_query($conn, "SELECT days FROM loanperiod WHERE period_id = $period_id");
        $rowDays = mysqli_fetch_assoc($resDays);
        $days    = $rowDays ? intval($rowDays['days']) : 7;

        $loanDateObj = new DateTime($loan_date);
        $loanDateObj->modify("+$days day");
        $due_date = $loanDateObj->format("Y-m-d");

        $loan_dateEsc = mysqli_real_escape_string($conn, $loan_date);
        $due_dateEsc  = mysqli_real_escape_string($conn, $due_date);

        $sql = "INSERT INTO loan(borrower_id, book_id, period_id, loan_date, due_date)
                VALUES($borrower_id, $book_id, $period_id, '$loan_dateEsc', '$due_dateEsc')";
        
        $result = executeQuery($conn, $sql, "Failed to add loan.");
        
        if ($result['success']) {
            mysqli_query($conn, "UPDATE book SET available = 0 WHERE book_id = $book_id");
            $_SESSION['success'] = "Loan added successfully!";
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
<h2><i class="fas fa-plus-circle"></i> Add New Loan</h2>

<?php 
displaySessionMessage();
displayError($error);
?>

<form method="post">
    <div class="form-group">
        Book:<br>
        <select name="book_id">
            <?php while($b = mysqli_fetch_assoc($books)) { ?>
                <option value="<?= $b['book_id']; ?>"><?= htmlspecialchars($b['title']); ?></option>
            <?php } ?>
        </select>
    </div>
    <div class="form-group">
        Borrower:<br>
        <select name="borrower_id">
            <?php while($br = mysqli_fetch_assoc($borrowers)) { ?>
                <option value="<?= $br['borrower_id']; ?>"><?= htmlspecialchars($br['first_name']." ".$br['last_name']); ?></option>
            <?php } ?>
        </select>
    </div>
    <div class="form-group">
        Loan Period:<br>
        <select name="period_id">
            <?php while($p = mysqli_fetch_assoc($periods)) { ?>
                <option value="<?= $p['period_id']; ?>"><?= htmlspecialchars($p['period_name']); ?></option>
            <?php } ?>
        </select>
    </div>
    <div class="form-group">
        Loan Date:<br>
        <input type="date" name="loan_date" value="<?= date('Y-m-d'); ?>">
    </div>
    <button>Add</button>
</form>
<?php include 'footer.php'; ?>
