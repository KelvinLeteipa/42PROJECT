<?php
require_once "db.php";
require_once "functions.php";

session_start();

// Ensure logged in
if (!isset($_SESSION['role'])) {
    die("Access denied. Please log in.");
}

$role = $_SESSION['role'];
$type = $_GET['type'] ?? 'transactions';

// Role-based access
$allowed = false;
if ($role === "Admin" || $role === "Auditor") {
    if (in_array($type, ["transactions", "users", "logs"])) {
        $allowed = true;
    }
} elseif ($role === "Clerk") {
    if ($type === "transactions") {
        $allowed = true;
    }
}

if (!$allowed) {
    die("Access denied. You are not authorized to export this data.");
}

// Log the action
logAction($pdo, "Export Data", "Type: $type");

// Prepare  filename
$filename = "export_" . $type . "_" . date("Y-m-d_H-i-s") . ".csv";

// Force download headers
header("Content-Type: text/csv");
header("Content-Disposition: attachment; filename=$filename");

// Open PHP output stream
$output = fopen("php://output", "w");

// Export based on type
if ($type === "transactions") {
    fputcsv($output, ['ID', 'Date', 'Type', 'Amount', 'Description', 'Entered By', 'Created At']);
    $stmt = $pdo->query("SELECT t.transaction_id, t.trans_date, t.trans_type, t.amount, t.description, u.username, t.created_at
                         FROM transactions t 
                         JOIN users u ON t.entered_by = u.user_id 
                         ORDER BY t.created_at DESC");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        fputcsv($output, $row);
    }

} elseif ($type === "logs") {
    fputcsv($output, ['Log ID', 'User', 'Action', 'IP Address', 'Time', 'Details']);
    $stmt = $pdo->query("SELECT l.log_id, u.username, l.action, l.ip_address, l.log_time, l.details 
                         FROM audit_logs l 
                         JOIN users u ON l.user_id = u.user_id 
                         ORDER BY l.log_time DESC");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        fputcsv($output, $row);
    }

} elseif ($type === "users") {
    fputcsv($output, ['User ID', 'Username', 'Role', 'Created At']);
    $stmt = $pdo->query("SELECT user_id, username, role, created_at FROM users ORDER BY created_at DESC");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        fputcsv($output, $row);
    }

} else {
    fputcsv($output, ["Invalid export type"]);
}

fclose($output);
exit;
