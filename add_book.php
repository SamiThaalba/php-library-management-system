<?php
include 'header.php';
require 'db.php';
require 'utils.php';

requireAdmin();

$error = "";
$success = "";

$pubsResult = mysqli_query($conn, "SELECT publisher_id, name FROM publisher ORDER BY name");
if (!$pubsResult) {
    $error = "Failed to load publishers. Please try again.";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titleValidation = validateString($_POST['title'] ?? '', 'Title', true, 1, 255);
    if (!$titleValidation['valid']) {
        $error = $titleValidation['error'];
    }
    
    $priceValidation = validateFloat($_POST['original_price'] ?? '', 'Price', true, 0);
    if ($error === "" && !$priceValidation['valid']) {
        $error = $priceValidation['error'];
    }
    
    $categoryValidation = validateString($_POST['category'] ?? '', 'Category', false, 0, 100);
    if ($error === "" && !$categoryValidation['valid']) {
        $error = $categoryValidation['error'];
    }
    
    $bookTypeValidation = validateString($_POST['book_type'] ?? '', 'Book Type', false, 0, 50);
    if ($error === "" && !$bookTypeValidation['valid']) {
        $error = $bookTypeValidation['error'];
    }
    
    $publisherIdValidation = validateInt($_POST['publisher_id'] ?? '', 'Publisher', false);
    if ($error === "" && !$publisherIdValidation['valid']) {
        $error = $publisherIdValidation['error'];
    }
    
    if ($error === "" && $publisherIdValidation['value'] > 0) {
        $pubCheck = mysqli_query($conn, "SELECT publisher_id FROM publisher WHERE publisher_id = " . $publisherIdValidation['value']);
        if (!$pubCheck || mysqli_num_rows($pubCheck) == 0) {
            $error = "Selected publisher does not exist.";
        }
    }
    
    if ($error === "") {
        $tEsc  = mysqli_real_escape_string($conn, $titleValidation['value']);
        $cEsc  = mysqli_real_escape_string($conn, $categoryValidation['value']);
        $tyEsc = mysqli_real_escape_string($conn, $bookTypeValidation['value']);
        $pEsc  = $priceValidation['value'];
        $pubId = $publisherIdValidation['value'] > 0 ? $publisherIdValidation['value'] : "NULL";

        $sql = "INSERT INTO book(title, category, book_type, original_price, available, publisher_id)
                VALUES('$tEsc','$cEsc','$tyEsc','$pEsc',1,$pubId)";
        
        $result = executeQuery($conn, $sql, "Failed to add book.");
        
        if ($result['success']) {
            $_SESSION['success'] = "Book added successfully!";
            header("Location: books.php");
            exit;
        } else {
            $error = $result['error'];
        }
    }
}

$pubs = $pubsResult;
?>
<h2><i class="fas fa-plus-circle"></i> Add New Book</h2>

<?php 
displaySessionMessage();
displayError($error);
displaySuccess($success);
?>

<form method="post">
    <div class="form-group">
        <label for="title">
            <i class="fas fa-book"></i> Book Title *
        </label>
        <input type="text" name="title" id="title" placeholder="Enter book title" required autofocus>
    </div>
      <div class="form-group">
        <label for="publisher_id">
            <i class="fas fa-building"></i> Publisher
        </label>
        <select name="publisher_id" id="publisher_id">
            <option value="">-- Select Publisher (Optional) --</option>
            <?php while($p = mysqli_fetch_assoc($pubs)) { ?>
                <option value="<?= $p['publisher_id']; ?>"><?= htmlspecialchars($p['name']); ?></option>
            <?php } ?>
        </select>
    </div>
    <div class="form-group">
        <label for="category">
            <i class="fas fa-tags"></i> Category
        </label>
        <input type="text" name="category" id="category" placeholder="e.g., Fiction, Science, History">
    </div>
    <div class="form-group">
        <label for="book_type">
            <i class="fas fa-bookmark"></i> Book Type
        </label>
        <input type="text" name="book_type" id="book_type" placeholder="e.g., Hardcover, Paperback, E-book">
    </div>
    <div class="form-group">
        <label for="original_price">
            <i class="fas fa-dollar-sign"></i> Price *
        </label>
        <input type="number" step="0.01" name="original_price" id="original_price" placeholder="0.00" required min="0">
    </div>
  
    <button type="submit">
        <i class="fas fa-plus"></i> Add Book
    </button>
    <a href="books.php" class="btn btn-secondary" style="margin-left: 10px;">
        <i class="fas fa-times"></i> Cancel
    </a>
</form>

<?php include 'footer.php'; ?>
