<?php
include 'header.php';
require 'db.php';
require 'utils.php';

requireAdmin();

$error = "";

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    $_SESSION['error'] = "Invalid publisher ID.";
    header("Location: publishers.php");
    exit;
}

$res = mysqli_query($conn, "SELECT * FROM publisher WHERE publisher_id = $id");
if (!$res) {
    $_SESSION['error'] = "Database error occurred.";
    header("Location: publishers.php");
    exit;
}

$p = mysqli_fetch_assoc($res);

if (!$p) {
    $_SESSION['error'] = "Publisher not found.";
    header("Location: publishers.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nameValidation = validateString($_POST['name'] ?? '', 'Publisher Name', true, 1, 100);
    if (!$nameValidation['valid']) {
        $error = $nameValidation['error'];
    }
    
    $cityValidation = validateString($_POST['city'] ?? '', 'City', false, 0, 100);
    if ($error === "" && !$cityValidation['valid']) {
        $error = $cityValidation['error'];
    }
    
    $countryValidation = validateString($_POST['country'] ?? '', 'Country', false, 0, 100);
    if ($error === "" && !$countryValidation['valid']) {
        $error = $countryValidation['error'];
    }
    
    $contactValidation = validateString($_POST['contact_info'] ?? '', 'Contact Information', false, 0, 255);
    if ($error === "" && !$contactValidation['valid']) {
        $error = $contactValidation['error'];
    }
    
    if ($error === "" && recordExists($conn, 'publisher', 'name', $nameValidation['value'], $id)) {
        $error = "A publisher with this name already exists.";
    }
    
    if ($error === "") {
        $n  = mysqli_real_escape_string($conn, $nameValidation['value']);
        $c  = mysqli_real_escape_string($conn, $cityValidation['value']);
        $co = mysqli_real_escape_string($conn, $countryValidation['value']);
        $ci = mysqli_real_escape_string($conn, $contactValidation['value']);

        $sql = "UPDATE publisher
                SET name='$n', city='$c', country='$co', contact_info='$ci'
                WHERE publisher_id = $id";
        
        $result = executeQuery($conn, $sql, "Failed to update publisher.");
        
        if ($result['success']) {
            $_SESSION['success'] = "Publisher updated successfully!";
            header("Location: publishers.php");
            exit;
        } else {
            $error = $result['error'];
        }
    }
}
?>
<h2><i class="fas fa-edit"></i> Edit Publisher</h2>

<?php 
displaySessionMessage();
displayError($error);
?>

<form method="post">
    <div class="form-group">
        Name:<br>
        <input name="name" value="<?= htmlspecialchars($p['name']); ?>">
    </div>
    <div class="form-group">
        City:<br>
        <input name="city" value="<?= htmlspecialchars($p['city']); ?>">
    </div>
    <div class="form-group">
        Country:<br>
        <input name="country" value="<?= htmlspecialchars($p['country']); ?>">
    </div>
    <div class="form-group">
        Contact Info:<br>
        <input name="contact_info" value="<?= htmlspecialchars($p['contact_info']); ?>">
    </div>
    <button>Save</button>
</form>
<?php include 'footer.php'; ?>
