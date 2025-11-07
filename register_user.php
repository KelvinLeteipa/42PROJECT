<?php
require_once "functions.php";
checkLogin();
checkRole(['Admin']);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    $stmt = $pdo->prepare("INSERT INTO users (username, password_hash, role) VALUES (?, ?, ?)");
    $stmt->execute([$username, $password, $role]);

    logAction($pdo, "Add User", "Username: $username");

    header("Location: manage_users.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Add User</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<h1>Add User</h1>
<form method="POST">
    <input type="text" name="username" placeholder="Username" required><br>
    <input type="password" name="password" placeholder="Password" required><br>
    <select name="role" required>
        <option value="Admin">Admin</option>
        <option value="Clerk">Clerk</option>
        <option value="Auditor">Auditor</option>
    </select><br>
    <button type="submit">Save</button>
</form>
</body>
</html>
