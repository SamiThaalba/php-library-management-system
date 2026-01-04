<?php
session_start();
require 'db.php';
require 'utils.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = trim($_POST['username'] ?? '');
    $p = trim($_POST['password'] ?? '');

    if ($u === "" || $p === "") {
        $error = "Please enter both username and password.";
    } else {
        $usernameValidation = validateString($u, 'Username', true, 1, 50);
        if (!$usernameValidation['valid']) {
            $error = $usernameValidation['error'];
        } else {
            $uEsc = mysqli_real_escape_string($conn, $u);
            $sql  = "SELECT * FROM users WHERE username = '$uEsc'";
            $res  = mysqli_query($conn, $sql);

            if (!$res) {
                $error = "Database error occurred. Please try again.";
            } elseif (mysqli_num_rows($res) == 1) {
                $user = mysqli_fetch_assoc($res);
                if (password_verify($p, $user['password'])) {
                    $_SESSION['user_id']  = $user['user_id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['role']     = $user['role'];
                    $_SESSION['success'] = "Welcome back, " . htmlspecialchars($user['username']) . "!";
                    header("Location: index.php");
                    exit;
                } else {
                    $error = "Invalid username or password.";
                }
            } else {
                $error = "Invalid username or password.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Library Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="auth-container">
    <div class="auth-card">
        <h2><i class="fas fa-sign-in-alt"></i> Login</h2>
        
        <?php if ($error): ?>
            <div class="error">
                <i class="fas fa-exclamation-circle"></i>
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="post">
            <div class="form-group">
                <label for="username">
                    <i class="fas fa-user"></i> Username
                </label>
                <input type="text" name="username" id="username" placeholder="Enter your username" required autofocus>
            </div>
            <div class="form-group">
                <label for="password">
                    <i class="fas fa-lock"></i> Password
                </label>
                <input type="password" name="password" id="password" placeholder="Enter your password" required>
            </div>
            <button type="submit">
                <i class="fas fa-sign-in-alt"></i> Login
            </button>
        </form>
        
        <div class="auth-links">
            <p>Don't have an account? <a href="signup.php">Sign up here</a></p>
        </div>
    </div>
</div>
</body>
</html>
