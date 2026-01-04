<?php
session_start();
require 'db.php';
require 'utils.php';

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usernameValidation = validateString($_POST['username'] ?? '', 'Username', true, 3, 50);
    if (!$usernameValidation['valid']) {
        $error = $usernameValidation['error'];
    }
    
    $emailValidation = validateEmail($_POST['email'] ?? '', 'Email', true);
    if ($error === "" && !$emailValidation['valid']) {
        $error = $emailValidation['error'];
    }
    
    $password = trim($_POST['password'] ?? '');
    if ($error === "" && $password === "") {
        $error = "Password is required.";
    } elseif ($error === "" && strlen($password) < 6) {
        $error = "Password must be at least 6 characters.";
    } elseif ($error === "" && strlen($password) > 100) {
        $error = "Password must not exceed 100 characters.";
    }
    
    $r = $_POST['role'] ?? 'student';
    $allowedRoles = ['admin', 'staff', 'student'];
    if ($error === "" && !in_array($r, $allowedRoles)) {
        $error = "Invalid role selected.";
    }
    
    if ($error === "" && recordExists($conn, 'users', 'username', $usernameValidation['value'])) {
        $error = "Username already exists. Please choose a different username.";
    }
    
    if ($error === "" && recordExists($conn, 'users', 'email', $emailValidation['value'])) {
        $error = "Email already registered. Please use a different email or login.";
    }
    
    if ($error === "") {
        $uEsc = mysqli_real_escape_string($conn, $usernameValidation['value']);
        $eEsc = mysqli_real_escape_string($conn, $emailValidation['value']);
        $rEsc = mysqli_real_escape_string($conn, $r);
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users(username, email, password, role)
                VALUES('$uEsc','$eEsc','$hash','$rEsc')";
        
        $result = executeQuery($conn, $sql, "Failed to create account.");
        
        if ($result['success']) {
            $success = "Account created successfully. You can now login.";
        } else {
            $error = $result['error'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup - Library Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="auth-container">
    <div class="auth-card">
        <h2><i class="fas fa-user-plus"></i> Create Account</h2>
        
        <?php if ($error): ?>
            <div class="error">
                <i class="fas fa-exclamation-circle"></i>
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="success">
                <i class="fas fa-check-circle"></i>
                <?= htmlspecialchars($success) ?>
            </div>
        <?php endif; ?>

        <form method="post">
            <div class="form-group">
                <label for="username">
                    <i class="fas fa-user"></i> Username
                </label>
                <input type="text" name="username" id="username" placeholder="Choose a username" required autofocus>
            </div>
            <div class="form-group">
                <label for="email">
                    <i class="fas fa-envelope"></i> Email
                </label>
                <input type="email" name="email" id="email" placeholder="Enter your email" required>
            </div>
            <div class="form-group">
                <label for="password">
                    <i class="fas fa-lock"></i> Password
                </label>
                <input type="password" name="password" id="password" placeholder="Minimum 6 characters" required>
                <small style="color: var(--text-secondary); font-size: 0.85rem;">Password must be at least 6 characters long</small>
            </div>
            <div class="form-group">
                <label for="role">
                    <i class="fas fa-user-tag"></i> Role
                </label>
                <select name="role" id="role" required>
                    <option value="student">Student</option>
                    <option value="staff">Staff</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
            <button type="submit">
                <i class="fas fa-user-plus"></i> Create Account
            </button>
        </form>
        
        <div class="auth-links">
            <p>Already have an account? <a href="login.php">Login here</a></p>
        </div>
    </div>
</div>
</body>
</html>
