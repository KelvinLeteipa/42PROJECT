<?php
require_once "functions.php";
checkLogin();
checkRole(['Admin']); // only admin

$id = $_GET['id'] ?? null;
if ($id) {
    $stmt = $pdo->prepare("DELETE FROM transactions WHERE transaction_id=?");
    $stmt->execute([$id]);
    logAction($pdo, "Delete Transaction", "ID: $id");
}
header("Location: transactions.php");
exit;
?>
