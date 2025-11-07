<?php
require_once "db.php";
require_once "functions.php";
checkLogin();

// Fetch summary statistics
$totalIncome = $pdo->query("SELECT IFNULL(SUM(amount),0) FROM transactions WHERE trans_type='Income'")->fetchColumn();
$totalExpense = $pdo->query("SELECT IFNULL(SUM(amount),0) FROM transactions WHERE trans_type='Expense'")->fetchColumn();
$netBalance = $totalIncome - $totalExpense;

$userCount = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$logCount = $pdo->query("SELECT COUNT(*) FROM audit_logs")->fetchColumn();
$recentTrans = $pdo->query("SELECT * FROM transactions ORDER BY created_at DESC LIMIT 5")->fetchAll();

?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - FinTrail</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Sidebar styling */
        .sidebar {
            height: 100%;
            width: 220px;
            position: fixed;
            left: -220px;
            top: 0;
            background: #004080;
            color: #fff;
            padding-top: 20px;
            transition: 0.3s;
            z-index: 1000;
        }
        .sidebar a {
            display: block;
            color: white;
            padding: 12px;
            text-decoration: none;
        }
        .sidebar a:hover {
            background: #0066cc;
        }
        .open-btn {
            font-size: 18px;
            cursor: pointer;
            background: #004080;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            margin: 10px;
        }
.menu-left {
    float: left;
    margin-left: 20px;
  }
        .content {
            margin-left: 0;
            transition: margin-left 0.3s;
            padding: 20px;
        }
        .footer {
            margin-top: 20px;
            padding: 10px;
            background: #004080;
            color: white;
            text-align: center;
            border-top: 2px solid #003060;
        }
    </style>
</head>
<body>

<!-- Sidebar -->
<div id="mySidebar" class="sidebar">
    <a href="javascript:void(0)" onclick="closeNav()">❌ Close</a>

    <!-- Everyone can view transactions and export data-->
    <a href="transactions.php">View Transactions</a>
    <a href="exports.php">Export Data</a>

    <!-- Clerk + Admin can add -->
    <?php if ($_SESSION['role'] === 'Admin' || $_SESSION['role'] === 'Clerk'): ?>
        <a href="add_transaction.php">Add Transaction</a>
    <?php endif; ?>

    <!-- Admin only -->
    <?php if ($_SESSION['role'] === 'Admin'): ?>
        <a href="manage_users.php">Manage Users</a>
        <a href="settings.php">System Settings</a>
    <?php endif; ?>

    <!-- Auditor + Admin can view logs -->
    <?php if ($_SESSION['role'] === 'Admin' || $_SESSION['role'] === 'Auditor'): ?>
        <a href="logs.php">View Logs</a>
    <?php endif; ?>

    <a href="logout.php">Logout</a>
</div>

<!-- Content -->
<div id="main" class="content">
    <button class="open-btn menu-left" onclick="openNav()">☰ Menu</button>
    
    <h2>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?> (<?php echo $_SESSION['role']; ?>)</h2>

    <div class="stats card">
        <p><strong>Total Income:</strong> <?php echo number_format($totalIncome, 2); ?></p>
        <p><strong>Total Expenses:</strong> <?php echo number_format($totalExpense, 2); ?></p>
        <p><strong>Net Balance:</strong> <?php echo number_format($netBalance, 2); ?></p>
        <p><strong>Users:</strong> <?php echo $userCount; ?></p>
        <p><strong>Total Logs:</strong> <?php echo $logCount; ?></p>
    </div>

    <h3>Recent Transactions</h3>
    <table>
        <tr><th>Date</th><th>Type</th><th>Amount</th><th>Description</th></tr>
        <?php foreach ($recentTrans as $t): ?>
            <tr>
                <td><?php echo $t['trans_date']; ?></td>
                <td><?php echo $t['trans_type']; ?></td>
                <td><?php echo number_format($t['amount'], 2); ?></td>
                <td><?php echo htmlspecialchars($t['description']); ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <div class="footer">
        &copy; <?php echo date("Y"); ?> FinTrail. All rights reserved.
    </div>
</div>

<script>
function openNav() {
    document.getElementById("mySidebar").style.left = "0";
    document.getElementById("main").style.marginLeft = "220px";
}
function closeNav() {
    document.getElementById("mySidebar").style.left = "-220px";
    document.getElementById("main").style.marginLeft= "0";
}
</script>

</body>
</html>
