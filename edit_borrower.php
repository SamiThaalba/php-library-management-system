<?php
include 'header.php';
require 'db.php';
require 'utils.php';

requireAdmin();

$error = "";

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    $_SESSION['error'] = "Invalid borrower ID.";
    header("Location: borrowers.php");
    exit;
}

$resB = mysqli_query($conn, "SELECT * FROM borrower WHERE borrower_id = $id");
if (!$resB) {
    $_SESSION['error'] = "Database error occurred.";
    header("Location: borrowers.php");
    exit;
}

$b = mysqli_fetch_assoc($resB);

if (!$b) {
    $_SESSION['error'] = "Borrower not found.";
    header("Location: borrowers.php");
    exit;
}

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

        $sql = "UPDATE borrower
                SET first_name='$f', last_name='$l', type_id=$t, contact_info='$c'
                WHERE borrower_id = $id";
        
        $result = executeQuery($conn, $sql, "Failed to update borrower.");
        
        if ($result['success']) {
            $_SESSION['success'] = "Borrower updated successfully!";
            header("Location: borrowers.php");
            exit;
        } else {
            $error = $result['error'];
        }
    }
}

$types = $typesResult;
?>
<h2><i class="fas fa-edit"></i> Edit Borrower</h2>

<?php 
displaySessionMessage();
displayError($error);
?>

<form method="post">
    <div class="form-group">
        First Name:<br>
        <input name="first_name" value="<?= htmlspecialchars($b['first_name']); ?>">
    </div>
    <div class="form-group">
        Last Name:<br>
        <input name="last_name" value="<?= htmlspecialchars($b['last_name']); ?>">
    </div>
    <div class="form-group">
        Type:<br>
        <select name="type_id">
            <?php while($t = mysqli_fetch_assoc($types)) { ?>
                <option value="<?= $t['type_id']; ?>" <?= $t['type_id'] == $b['type_id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($t['type_name']); ?>
                </option>
            <?php } ?>
        </select>
    </div>
    <div class="form-group">
        Contact Info:<br>
        <input name="contact_info" value="<?= htmlspecialchars($b['contact_info']); ?>">
    </div>
    <button>Save</button>
</form>
<?php include 'footer.php'; ?>
