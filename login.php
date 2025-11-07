<?php
require_once "db.php";
session_start();

$error = ""; 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username'] ?? "");
    $password = $_POST['password'] ?? "";

    if (!empty($username) && !empty($password)) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username=?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            require_once "functions.php";
            logAction($pdo, "Login");

            // Role-based redirect
            if ($user['role'] === 'Admin') {
                header("Location: dashboard.php");
            } elseif ($user['role'] === 'Clerk') {
                header("Location: dashboard.php");
            } elseif ($user['role'] === 'Auditor') {
                header("Location: dashboard.php");
            } else {
                header("Location: no_access.php");
            }
            exit;
        } else {
            $error = "Invalid username or password";
        }
    } else {
        $error = "Please enter both username and password.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>

    <title>Login - FinTrail</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="login-box">
    <h1>FINANCE SYSTEM</h1><br>
    <h2>User Login</h2>
    <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>
    <form method="POST">
        <input type="text" name="username" placeholder="Username" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <button type="submit">Login</button>
    </form>
</div>
<a href="password_reset.php">Forgot Password?</a><br>
</body>
</html>
