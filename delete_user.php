<?php
session_start();
require_once "db.php";
require_once "functions.php";

// Only Admins can delete users
if (!isAdmin()) {
    header("Location: no_access.php");
    exit;
}

if (isset($_GET["id"])) {
    $user_id = (int) $_GET["id"];

    // Prevent self-deletion
    if ($user_id == $_SESSION["user_id"]) {
        echo "❌ You cannot delete your own account.";
        exit;
    }

    // Fetch user before deletion (for logging)
    $stmt = $pdo->prepare("SELECT username FROM users WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch();

    if ($user) {
        $stmt = $pdo->prepare("DELETE FROM users WHERE user_id = ?");
        $stmt->execute([$user_id]);

        logAction($pdo, $_SESSION["user_id"], "Delete User", "Deleted user: {$user['username']}", $_SERVER['REMOTE_ADDR']);
    }
}

header("Location: manage_users.php");
exit;
?>
