<?php

function requireLogin() {
    if (!isset($_SESSION['user_id'])) {
        $_SESSION['error'] = "You must be logged in to access this page.";
        header("Location: login.php");
        exit;
    }
}

function requireAdmin() {
    requireLogin();
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        $_SESSION['error'] = "Access denied. Admin privileges required.";
        header("Location: index.php");
        exit;
    }
}

function validateString($input, $fieldName, $required = false, $minLength = 0, $maxLength = 255) {
    $input = trim($input ?? '');
    
    if ($required && $input === '') {
        return ['valid' => false, 'error' => "$fieldName is required."];
    }
    
    if ($input !== '' && strlen($input) < $minLength) {
        return ['valid' => false, 'error' => "$fieldName must be at least $minLength characters."];
    }
    
    if (strlen($input) > $maxLength) {
        return ['valid' => false, 'error' => "$fieldName must not exceed $maxLength characters."];
    }
    
    return ['valid' => true, 'value' => $input];
}

function validateInt($input, $fieldName, $required = false, $min = null, $max = null) {
    $input = trim($input ?? '');
    
    if ($required && ($input === '' || $input === '0')) {
        return ['valid' => false, 'error' => "$fieldName is required."];
    }
    
    if ($input === '' || $input === '0') {
        return ['valid' => true, 'value' => 0];
    }
    
    if (!is_numeric($input) || intval($input) != $input) {
        return ['valid' => false, 'error' => "$fieldName must be a valid integer."];
    }
    
    $value = intval($input);
    
    if ($min !== null && $value < $min) {
        return ['valid' => false, 'error' => "$fieldName must be at least $min."];
    }
    
    if ($max !== null && $value > $max) {
        return ['valid' => false, 'error' => "$fieldName must not exceed $max."];
    }
    
    return ['valid' => true, 'value' => $value];
}

function validateFloat($input, $fieldName, $required = false, $min = null, $max = null) {
    $input = trim($input ?? '');
    
    if ($required && ($input === '' || $input === '0')) {
        return ['valid' => false, 'error' => "$fieldName is required."];
    }
    
    if ($input === '') {
        return ['valid' => true, 'value' => 0.0];
    }
    
    if (!is_numeric($input)) {
        return ['valid' => false, 'error' => "$fieldName must be a valid number."];
    }
    
    $value = floatval($input);
    
    if ($min !== null && $value < $min) {
        return ['valid' => false, 'error' => "$fieldName must be at least $min."];
    }
    
    if ($max !== null && $value > $max) {
        return ['valid' => false, 'error' => "$fieldName must not exceed $max."];
    }
    
    return ['valid' => true, 'value' => $value];
}

function validateEmail($input, $fieldName, $required = false) {
    $input = trim($input ?? '');
    
    if ($required && $input === '') {
        return ['valid' => false, 'error' => "$fieldName is required."];
    }
    
    if ($input !== '' && !filter_var($input, FILTER_VALIDATE_EMAIL)) {
        return ['valid' => false, 'error' => "$fieldName must be a valid email address."];
    }
    
    return ['valid' => true, 'value' => $input];
}

function validateDate($input, $fieldName, $required = false) {
    $input = trim($input ?? '');
    
    if ($required && $input === '') {
        return ['valid' => false, 'error' => "$fieldName is required."];
    }
    
    if ($input === '') {
        return ['valid' => true, 'value' => ''];
    }
    
    $date = DateTime::createFromFormat('Y-m-d', $input);
    if (!$date || $date->format('Y-m-d') !== $input) {
        return ['valid' => false, 'error' => "$fieldName must be a valid date (YYYY-MM-DD)."];
    }
    
    return ['valid' => true, 'value' => $input];
}

function executeQuery($conn, $sql, $errorMessage = "Database operation failed.") {
    $result = mysqli_query($conn, $sql);
    
    if (!$result) {
        $error = mysqli_error($conn);
        error_log("SQL Error: $error - Query: $sql");
        return [
            'success' => false,
            'error' => $errorMessage . " " . (strpos($error, 'Duplicate entry') !== false ? 
                "This record already exists." : 
                "Please try again or contact support if the problem persists.")
        ];
    }
    
    return ['success' => true, 'result' => $result];
}

function recordExists($conn, $table, $field, $value, $excludeId = null) {
    $valueEsc = mysqli_real_escape_string($conn, $value);
    $sql = "SELECT COUNT(*) as count FROM $table WHERE $field = '$valueEsc'";
    
    if ($excludeId !== null) {
        $excludeId = intval($excludeId);
        $sql .= " AND " . $table . "_id != $excludeId";
    }
    
    $result = mysqli_query($conn, $sql);
    if ($result) {
        $row = mysqli_fetch_assoc($result);
        return intval($row['count']) > 0;
    }
    return false;
}

function displayError($message) {
    if ($message) {
        echo '<div class="error">';
        echo '<i class="fas fa-exclamation-circle"></i>';
        echo htmlspecialchars($message);
        echo '</div>';
    }
}

function displaySuccess($message) {
    if ($message) {
        echo '<div class="success">';
        echo '<i class="fas fa-check-circle"></i>';
        echo htmlspecialchars($message);
        echo '</div>';
    }
}

function displayInfo($message) {
    if ($message) {
        echo '<div class="info">';
        echo '<i class="fas fa-info-circle"></i>';
        echo htmlspecialchars($message);
        echo '</div>';
    }
}

function getSessionMessage() {
    $message = '';
    $type = 'error';
    
    if (isset($_SESSION['error'])) {
        $message = $_SESSION['error'];
        $type = 'error';
        unset($_SESSION['error']);
    } elseif (isset($_SESSION['success'])) {
        $message = $_SESSION['success'];
        $type = 'success';
        unset($_SESSION['success']);
    } elseif (isset($_SESSION['info'])) {
        $message = $_SESSION['info'];
        $type = 'info';
        unset($_SESSION['info']);
    }
    
    return ['message' => $message, 'type' => $type];
}

function displaySessionMessage() {
    $msg = getSessionMessage();
    if ($msg['message']) {
        if ($msg['type'] === 'error') {
            displayError($msg['message']);
        } elseif ($msg['type'] === 'success') {
            displaySuccess($msg['message']);
        } else {
            displayInfo($msg['message']);
        }
    }
}
?>

