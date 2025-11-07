<?php
require_once "functions.php";
checkLogin();
checkRole(['Admin']); // only admin

$users = $pdo->query("SELECT * FROM users ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
<title>Manage Users</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<h1>User Management</h1>
<a href="register_user.php">Add User</a>
<table>
<tr><th>Username</th><th>Role</th><th>Created</th><th>Actions</th></tr>
<?php foreach ($users as $u): ?>
<tr>
  <td><?= $u['username'] ?></td>
  <td><?= $u['role'] ?></td>
  <td><?= $u['created_at'] ?></td>
  <td>
    <a href="delete_user.php?id=<?= $u['user_id'] ?>" onclick="return confirm('Delete user?')">Delete</a>
  </td>
</tr>
<?php endforeach; ?>
</table>
<a href="logout.php">Logout</a>
</body>
</html>
