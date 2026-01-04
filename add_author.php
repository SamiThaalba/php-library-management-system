<?php
include 'header.php';
require 'db.php';
require 'utils.php';

requireAdmin();

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstNameValidation = validateString($_POST['first_name'] ?? '', 'First Name', true, 1, 50);
    if (!$firstNameValidation['valid']) {
        $error = $firstNameValidation['error'];
    }
    
    $lastNameValidation = validateString($_POST['last_name'] ?? '', 'Last Name', true, 1, 50);
    if ($error === "" && !$lastNameValidation['valid']) {
        $error = $lastNameValidation['error'];
    }
    
    $countryValidation = validateString($_POST['country'] ?? '', 'Country', false, 0, 100);
    if ($error === "" && !$countryValidation['valid']) {
        $error = $countryValidation['error'];
    }
    
    $bioValidation = validateString($_POST['bio'] ?? '', 'Biography', false, 0, 1000);
    if ($error === "" && !$bioValidation['valid']) {
        $error = $bioValidation['error'];
    }
    
    if ($error === "") {
        $f = mysqli_real_escape_string($conn, $firstNameValidation['value']);
        $l = mysqli_real_escape_string($conn, $lastNameValidation['value']);
        $c = mysqli_real_escape_string($conn, $countryValidation['value']);
        $b = mysqli_real_escape_string($conn, $bioValidation['value']);

        $sql = "INSERT INTO author(first_name,last_name,country,bio)
                VALUES('$f','$l','$c','$b')";
        
        $result = executeQuery($conn, $sql, "Failed to add author.");
        
        if ($result['success']) {
            $_SESSION['success'] = "Author added successfully!";
            header("Location: authors.php");
            exit;
        } else {
            $error = $result['error'];
        }
    }
}
?>
<h2><i class="fas fa-user-plus"></i> Add New Author</h2>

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
        <label for="country">
            <i class="fas fa-globe"></i> Country
        </label>
        <input type="text" name="country" id="country" placeholder="Enter country">
    </div>
    <div class="form-group">
        <label for="bio">
            <i class="fas fa-file-alt"></i> Biography
        </label>
        <textarea name="bio" id="bio" placeholder="Enter author biography..."></textarea>
    </div>
    <button type="submit">
        <i class="fas fa-plus"></i> Add Author
    </button>
    <a href="authors.php" class="btn btn-secondary" style="margin-left: 10px;">
        <i class="fas fa-times"></i> Cancel
    </a>
</form>
<?php include 'footer.php'; ?>
