<?php
session_start();
if (!in_array($_SESSION['role'], ['Admin', 'Auditor', 'Clerk'])) {
    die("Access denied");
}

$role = $_SESSION['role'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Export Data</title>
    <link rel="stylesheet" href="style.css">
</head>
<body> 
    <h2>Export Data</h2>
    <p>Select what you want to export:</p>
    
        <!-- All roles can export Transactions -->
        <li><a href="download.php?type=transactions">Download Transactions</a></li>

        <!-- Admin & Auditor only -->
        <?php if (in_array($role, ['Admin','Auditor'])): ?>
            <li><a href="download.php?type=users">Download Users</a></li>
            <li><a href="download.php?type=logs">Download Logs</a></li>
        <?php endif; ?>

    <a href="dashboard.php">⬅ Back to Dashboard</a>
</body>
</html>
