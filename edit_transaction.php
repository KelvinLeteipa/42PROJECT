<?php
require_once "functions.php";
checkLogin();
checkRole(['Admin']); // only admin can edit

$id = $_GET['id'] ?? null;
if (!$id) { header("Location: transactions.php"); exit; }

$stmt = $pdo->prepare("SELECT * FROM transactions WHERE transaction_id=?");
$stmt->execute([$id]);
$transaction = $stmt->fetch();

if (!$transaction) { die("Transaction not found"); }

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $date = $_POST['date'];
    $type = $_POST['type'];
    $amount = $_POST['amount'];
    $desc = $_POST['description'];

    $stmt = $pdo->prepare("UPDATE transactions SET trans_date=?, trans_type=?, amount=?, description=? WHERE transaction_id=?");
    $stmt->execute([$date, $type, $amount, $desc, $id]);

    logAction($pdo, "Edit Transaction", "ID: $id, Amount: $amount");

    header("Location: transactions.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Edit Transaction</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<h1>Edit Transaction</h1>
<form method="POST">
    <input type="date" name="date" value="<?= $transaction['trans_date'] ?>" required><br>
    <select name="type" required>
        <option value="Income" <?= $transaction['trans_type']=='Income'?'selected':'' ?>>Income</option>
        <option value="Expense" <?= $transaction['trans_type']=='Expense'?'selected':'' ?>>Expense</option>
    </select><br>
    <input type="number" step="0.01" name="amount" value="<?= $transaction['amount'] ?>" required><br>
    <textarea name="description"><?= $transaction['description'] ?></textarea><br>
    <button type="submit">Update</button>
</form>
</body>
</html>
