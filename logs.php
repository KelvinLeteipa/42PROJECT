<?php
require_once "functions.php";
checkLogin();
checkRole(['Admin', 'Auditor']); // allowed roles

$logs = $pdo->query("SELECT l.*, u.username FROM audit_logs l JOIN users u ON l.user_id=u.user_id ORDER BY log_time DESC")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
<title>Audit Logs</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<h1>Audit Logs</h1>
<table>
<tr><th>User</th><th>Action</th><th>IP</th><th>Time</th><th>Details</th></tr>
<?php foreach ($logs as $log): ?>
<tr>
  <td><?= $log['username'] ?></td>
  <td><?= $log['action'] ?></td>
  <td><?= $log['ip_address'] ?></td>
  <td><?= $log['log_time'] ?></td>
  <td><?= $log['details'] ?></td>
</tr>
<?php endforeach; ?>
</table>
<a href="logout.php">Logout</a><br>
</body>
</html>
