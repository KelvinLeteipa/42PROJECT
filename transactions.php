<?php
require_once "functions.php";
checkLogin();

$transactions = $pdo->query("SELECT t.*, u.username FROM transactions t JOIN users u ON t.entered_by=u.user_id ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
<title>Transactions</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<h1>Transactions</h1>
<table>
<tr><th>Date</th><th>Type</th><th>Amount</th><th>Description</th><th>Entered By</th><th>Actions</th></tr>
<?php foreach ($transactions as $t): ?>
<tr>
  <td><?= $t['trans_date'] ?></td>
  <td><?= $t['trans_type'] ?></td>
  <td><?= $t['amount'] ?></td>
  <td><?= $t['description'] ?></td>
  <td><?= $t['username'] ?></td>
  <td>
    <?php if ($_SESSION['role'] == 'Admin'): ?>
      <a href="edit_transaction.php?id=<?= $t['transaction_id'] ?>">Edit</a>
      <a href="delete_transaction.php?id=<?= $t['transaction_id'] ?>" onclick="return confirm('Delete?')">Delete</a>
    <?php endif; ?>
  </td>
</tr>
<?php endforeach; ?>
</table>
<a href="logout.php">Logout</a>
</body>
</html>
