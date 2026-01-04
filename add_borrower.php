<?php
include 'header.php';
require 'db.php';
require 'utils.php';

requireAdmin();

$error = "";

$typesResult = mysqli_query($conn, "SELECT * FROM borrowertype ORDER BY type_id");
if (!$typesResult) {
    $error = "Failed to load borrower types. Please try again.";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstNameValidation = validateString($_POST['first_name'] ?? '', 'First Name', true, 1, 50);
    if (!$firstNameValidation['valid']) {
        $error = $firstNameValidation['error'];
    }
    
    $lastNameValidation = validateString($_POST['last_name'] ?? '', 'Last Name', true, 1, 50);
    if ($error === "" && !$lastNameValidation['valid']) {
        $error = $lastNameValidation['error'];
    }
    
    $typeValidation = validateInt($_POST['type_id'] ?? '', 'Borrower Type', true, 1);
    if ($error === "" && !$typeValidation['valid']) {
        $error = $typeValidation['error'];
    }
    
    if ($error === "" && $typeValidation['value'] > 0) {
        $typeCheck = mysqli_query($conn, "SELECT type_id FROM borrowertype WHERE type_id = " . $typeValidation['value']);
        if (!$typeCheck || mysqli_num_rows($typeCheck) == 0) {
            $error = "Selected borrower type does not exist.";
        }
    }
    
    $contactValidation = validateString($_POST['contact_info'] ?? '', 'Contact Information', false, 0, 255);
    if ($error === "" && !$contactValidation['valid']) {
        $error = $contactValidation['error'];
    }
    
    if ($error === "") {
        $f = mysqli_real_escape_string($conn, $firstNameValidation['value']);
        $l = mysqli_real_escape_string($conn, $lastNameValidation['value']);
        $t = $typeValidation['value'];
        $c = mysqli_real_escape_string($conn, $contactValidation['value']);

        $sql = "INSERT INTO borrower(first_name,last_name,type_id,contact_info)
                VALUES('$f','$l',$t,'$c')";
        
        $result = executeQuery($conn, $sql, "Failed to add borrower.");
        
        if ($result['success']) {
            $_SESSION['success'] = "Borrower added successfully!";
            header("Location: borrowers.php");
            exit;
        } else {
            $error = $result['error'];
        }
    }
}

$types = $typesResult;
?>
<h2><i class="fas fa-user-plus"></i> Add New Borrower</h2>

<?php 
displaySessionMessage();
displayError($error);
?>

<form method="post">
    <div class="form-group">
        <label for="first_name">
            <i class="fas fa-user"></i> First Name *
        </label>
        <input type="text" name="first_name" id="first_name" placeholder="Enter first name" required autofocus>
    </div>
    <div class="form-group">
        <label for="last_name">
            <i class="fas fa-user"></i> Last Name *
        </label>
        <input type="text" name="last_name" id="last_name" placeholder="Enter last name" required>
    </div>
    <div class="form-group">
        <label for="type_id">
            <i class="fas fa-user-tag"></i> Borrower Type *
        </label>
        <select name="type_id" id="type_id" required>
            <?php while($t = mysqli_fetch_assoc($types)) { ?>
                <option value="<?= $t['type_id']; ?>"><?= htmlspecialchars($t['type_name']); ?></option>
            <?php } ?>
        </select>
    </div>
    <div class="form-group">
        <label for="contact_info">
            <i class="fas fa-phone"></i> Contact Information
        </label>
        <input type="text" name="contact_info" id="contact_info" placeholder="Phone, email, or address">
    </div>
    <button type="submit">
        <i class="fas fa-plus"></i> Add Borrower
    </button>
    <a href="borrowers.php" class="btn btn-secondary" style="margin-left: 10px;">
        <i class="fas fa-times"></i> Cancel
    </a>
</form>
<?php include 'footer.php'; ?>
