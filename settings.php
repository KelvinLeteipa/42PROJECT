<?php
require_once "functions.php";
checkLogin();
checkRole(['Admin']);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    foreach ($_POST as $key => $value) {
        $stmt = $pdo->prepare("INSERT INTO system_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value=?");
        $stmt->execute([$key, $value, $value]);
    }
    logAction($pdo, "Update Settings");
}

$settings = $pdo->query("SELECT * FROM system_settings")->fetchAll(PDO::FETCH_KEY_PAIR);
?>
<!DOCTYPE html>
<html>
<head>
<title>Settings</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<h1>System Settings</h1>
<form method="POST">
    <label>System Name</label><br>
    <input type="text" name="system_name" value="<?= $settings['system_name'] ?? '' ?>"><br><br>
    <button type="submit">Save</button>
</form>
<a href="logout.php">Logout</a>
</body>
</html>
