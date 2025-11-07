<?php
require_once "db.php";
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


// Check login
function checkLogin() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: no_access.php");
        exit;
    }
}

// Check role
function checkRole($roles = []) {
    if (!in_array($_SESSION['role'], $roles)) {
        header("Location: no_access.php");
        exit;
    }
}

// Log actions
function logAction($pdo, $action, $details = "") {
    // Get IP
    $ip = $_SERVER['REMOTE_ADDR'];

    // Convert IPv6 localhost (::1) to IPv4 localhost (127.0.0.1)
    if ($ip === '::1') {
        $ip = '127.0.0.1';
    }

    // Insert log
    $stmt = $pdo->prepare("INSERT INTO audit_logs (user_id, action, ip_address, details) 
                           VALUES (?, ?, ?, ?)");
    $stmt->execute([$_SESSION['user_id'], $action, $ip, $details]);
}

?>
