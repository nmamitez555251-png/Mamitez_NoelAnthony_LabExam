<?php
require_once 'config.php';

$error = '';
$success = $_SESSION['flash_success'] ?? '';
unset($_SESSION['flash_success']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identity = trim($_POST['identity'] ?? '');
    $enteredPassword = $_POST['password'] ?? '';

    if ($identity === '' || $enteredPassword === '') {
        $error = 'Please fill in all fields.';
    } else {
        $stmt = $pdo->prepare(
            'SELECT id, full_name, email, phone, password_hash FROM users
             WHERE email = :email OR phone = :phone LIMIT 1'
        );
        $stmt->execute(['email' => $identity, 'phone' => $identity]);
        $user = $stmt->fetch();

        if ($user && password_verify($enteredPassword, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['full_name'] = $user['full_name'];
            header('Location: dashboard.php');
            exit;
        }
        $error = 'Invalid email/phone or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Account Portal</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <main class="auth-card">
        <a class="close-mark" href="index.php" aria-label="Home">×</a>
        <h1>Login Form</h1>

        <?php if ($success): ?><div class="message success"><?= htmlspecialchars($success) ?></div><?php endif; ?>
        <?php if ($error): ?><div class="message error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

        <form method="POST" action="login.php" novalidate>
            <label for="identity">Email or Phone</label>
            <input id="identity" name="identity" type="text"
                   value="<?= htmlspecialchars($_POST['identity'] ?? '') ?>"
                   placeholder="Enter your email or phone" autocomplete="username" required>

            <label for="password">Password</label>
            <input id="password" name="password" type="password"
                   placeholder="Enter your password" autocomplete="current-password" required>

            <a class="forgot-link" href="#" onclick="alert('Please contact the system administrator to reset your password.'); return false;">Forgot Password?</a>
            <button class="gradient-button" type="submit">LOGIN</button>
        </form>

        <p class="switch-text">Not a member? <a href="register.php">Signup now</a></p>
    </main>
</body>
</html>
