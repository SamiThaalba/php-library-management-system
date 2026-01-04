<?php
include 'header.php';
require 'db.php';
require 'utils.php';

requireAdmin();

$error = "";

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    $_SESSION['error'] = "Invalid book ID.";
    header("Location: books.php");
    exit;
}

$res = mysqli_query($conn, "SELECT * FROM book WHERE book_id = $id");
if (!$res) {
    $_SESSION['error'] = "Database error occurred.";
    header("Location: books.php");
    exit;
}

$bk = mysqli_fetch_assoc($res);

if (!$bk) {
    $_SESSION['error'] = "Book not found.";
    header("Location: books.php");
    exit;
}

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
        $av = isset($_POST['available']) ? 1 : 0;
        $pubId = $publisherIdValidation['value'] > 0 ? $publisherIdValidation['value'] : "NULL";

        $sql = "UPDATE book SET 
                    title = '$tEsc',
                    category = '$cEsc',
                    book_type = '$tyEsc',
                    original_price = '$pEsc',
                    available = $av,
                    publisher_id = $pubId
                WHERE book_id = $id";
        
        $result = executeQuery($conn, $sql, "Failed to update book.");
        
        if ($result['success']) {
            $_SESSION['success'] = "Book updated successfully!";
            header("Location: books.php");
            exit;
        } else {
            $error = $result['error'];
        }
    }
}

$pubs = $pubsResult;
?>
<h2><i class="fas fa-edit"></i> Edit Book</h2>

<?php 
displaySessionMessage();
displayError($error);
?>

<form method="post">
    <div class="form-group">
        <label for="title">
            <i class="fas fa-book"></i> Book Title *
        </label>
        <input type="text" name="title" id="title" value="<?= htmlspecialchars($bk['title']); ?>" required>
    </div>
    <div class="form-group">
        <label for="category">
            <i class="fas fa-tags"></i> Category
        </label>
        <input type="text" name="category" id="category" value="<?= htmlspecialchars($bk['category']); ?>">
    </div>
    <div class="form-group">
        <label for="book_type">
            <i class="fas fa-bookmark"></i> Book Type
        </label>
        <input type="text" name="book_type" id="book_type" value="<?= htmlspecialchars($bk['book_type']); ?>">
    </div>
    <div class="form-group">
        <label for="original_price">
            <i class="fas fa-dollar-sign"></i> Price *
        </label>
        <input type="number" step="0.01" name="original_price" id="original_price" value="<?= $bk['original_price']; ?>" required min="0">
    </div>
    <div class="form-group">
        <label style="display: flex; align-items: center; gap: var(--spacing-sm); cursor: pointer;">
            <input type="checkbox" name="available" <?= $bk['available'] ? 'checked' : '' ?> style="width: auto; cursor: pointer;">
            <span><i class="fas fa-check-circle"></i> Available for borrowing</span>
        </label>
    </div>
    <div class="form-group">
        <label for="publisher_id">
            <i class="fas fa-building"></i> Publisher
        </label>
        <select name="publisher_id" id="publisher_id">
            <option value="">-- Select Publisher (Optional) --</option>
            <?php while($p = mysqli_fetch_assoc($pubs)) { ?>
                <option value="<?= $p['publisher_id']; ?>"
                    <?= ($bk['publisher_id'] == $p['publisher_id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($p['name']); ?>
                </option>
            <?php } ?>
        </select>
    </div>
    <button type="submit">
        <i class="fas fa-save"></i> Save Changes
    </button>
    <a href="books.php" class="btn btn-secondary" style="margin-left: 10px;">
        <i class="fas fa-times"></i> Cancel
    </a>
</form>

<?php include 'footer.php'; ?>
