<?php
include 'header.php';
require 'db.php';
require 'utils.php';

requireAdmin();

$error = "";

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    $_SESSION['error'] = "Invalid author ID.";
    header("Location: authors.php");
    exit;
}

$res = mysqli_query($conn, "SELECT * FROM author WHERE author_id = $id");
if (!$res) {
    $_SESSION['error'] = "Database error occurred.";
    header("Location: authors.php");
    exit;
}

$a = mysqli_fetch_assoc($res);

if (!$a) {
    $_SESSION['error'] = "Author not found.";
    header("Location: authors.php");
    exit;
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

        $sql = "UPDATE author
                SET first_name='$f', last_name='$l', country='$c', bio='$b'
                WHERE author_id = $id";
        
        $result = executeQuery($conn, $sql, "Failed to update author.");
        
        if ($result['success']) {
            $_SESSION['success'] = "Author updated successfully!";
            header("Location: authors.php");
            exit;
        } else {
            $error = $result['error'];
        }
    }
}
?>
<h2><i class="fas fa-edit"></i> Edit Author</h2>

<?php 
displaySessionMessage();
displayError($error);
?>

<form method="post">
    <div class="form-group">
        First Name:<br>
        <input name="first_name" value="<?= htmlspecialchars($a['first_name']); ?>">
    </div>
    <div class="form-group">
        Last Name:<br>
        <input name="last_name" value="<?= htmlspecialchars($a['last_name']); ?>">
    </div>
    <div class="form-group">
        Country:<br>
        <input name="country" value="<?= htmlspecialchars($a['country']); ?>">
    </div>
    <div class="form-group">
        Bio:<br>
        <textarea name="bio"><?= htmlspecialchars($a['bio']); ?></textarea>
    </div>
    <button>Save</button>
</form>
<?php include 'footer.php'; ?>
