<?php
require_once "functions.php";
logAction($pdo, "Logout");
session_destroy();
header("Location: login.php");
exit;
?>
