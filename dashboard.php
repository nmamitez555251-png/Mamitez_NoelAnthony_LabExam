<?php
require_once 'config.php';
if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Account Portal</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <main class="auth-card dashboard-card">
        <h1>Welcome!</h1>
        <p class="dashboard-name"><?= htmlspecialchars($_SESSION['full_name']) ?></p>
        <p class="form-intro">You have successfully logged in to your account.</p>
        <a class="gradient-button button-link" href="logout.php">LOG OUT</a>
    </main>
</body>
</html>
