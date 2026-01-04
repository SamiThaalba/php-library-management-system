<?php
include 'header.php';
require 'db.php';
require 'utils.php';

requireAdmin();

$error = "";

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
    
    if ($error === "" && recordExists($conn, 'publisher', 'name', $nameValidation['value'])) {
        $error = "A publisher with this name already exists.";
    }
    
    if ($error === "") {
        $n  = mysqli_real_escape_string($conn, $nameValidation['value']);
        $c  = mysqli_real_escape_string($conn, $cityValidation['value']);
        $co = mysqli_real_escape_string($conn, $countryValidation['value']);
        $ci = mysqli_real_escape_string($conn, $contactValidation['value']);

        $sql = "INSERT INTO publisher(name,city,country,contact_info)
                VALUES('$n','$c','$co','$ci')";
        
        $result = executeQuery($conn, $sql, "Failed to add publisher.");
        
        if ($result['success']) {
            $_SESSION['success'] = "Publisher added successfully!";
            header("Location: publishers.php");
            exit;
        } else {
            $error = $result['error'];
        }
    }
}
?>
<h2><i class="fas fa-building"></i> Add New Publisher</h2>

<?php 
displaySessionMessage();
displayError($error);
?>

<form method="post">
    <div class="form-group">
        <label for="name">
            <i class="fas fa-building"></i> Publisher Name *
        </label>
        <input type="text" name="name" id="name" placeholder="Enter publisher name" required autofocus>
    </div>
    <div class="form-group">
        <label for="city">
            <i class="fas fa-city"></i> City
        </label>
        <input type="text" name="city" id="city" placeholder="Enter city">
    </div>
    <div class="form-group">
        <label for="country">
            <i class="fas fa-globe"></i> Country
        </label>
        <input type="text" name="country" id="country" placeholder="Enter country">
    </div>
    <div class="form-group">
        <label for="contact_info">
            <i class="fas fa-phone"></i> Contact Information
        </label>
        <input type="text" name="contact_info" id="contact_info" placeholder="Phone, email, or address">
    </div>
    <button type="submit">
        <i class="fas fa-plus"></i> Add Publisher
    </button>
    <a href="publishers.php" class="btn btn-secondary" style="margin-left: 10px;">
        <i class="fas fa-times"></i> Cancel
    </a>
</form>
<?php include 'footer.php'; ?>
