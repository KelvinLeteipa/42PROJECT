<?php
require_once "functions.php";
checkLogin();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $date = $_POST['date'];
    $type = $_POST['type'];
    $amount = $_POST['amount'];
    $desc = $_POST['description'];

    $stmt = $pdo->prepare("INSERT INTO transactions (trans_date, trans_type, amount, description, entered_by) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$date, $type, $amount, $desc, $_SESSION['user_id']]);

    logAction($pdo, "Add Transaction", "Amount: $amount");

    header("Location: transactions.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Add Transaction</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container"> 
<h1>Add Transaction</h1>
<form method="POST">
    <input type="date" name="date" required><br>
    <select name="type" required>
        <option value="Income">Income</option>
        <option value="Expense">Expense</option>
    </select><br>
    <input type="number" step="0.01" name="amount" placeholder="Amount" required><br>
    <textarea name="description" placeholder="Description"></textarea><br>
    <button type="submit">Save</button>
</form>
<a href="logout.php">Logout</a>
</div>
</body>
</html>
