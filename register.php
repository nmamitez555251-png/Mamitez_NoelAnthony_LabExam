<?php
require_once 'config.php';

$errors = [];
$fullName = '';
$email = '';
$phone = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $newPassword = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if ($fullName === '') $errors[] = 'Full name is required.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email address.';
    if ($phone === '') $errors[] = 'Phone number is required.';
    elseif (!preg_match('/^[0-9+\-\s()]{7,20}$/', $phone)) $errors[] = 'Please enter a valid phone number.';
    if (strlen($newPassword) < 8) $errors[] = 'Password must be at least 8 characters long.';
    if (!preg_match('/[A-Za-z]/', $newPassword) || !preg_match('/[0-9]/', $newPassword)) {
        $errors[] = 'Password must contain at least one letter and one number.';
    }
    if ($newPassword !== $confirmPassword) $errors[] = 'Password confirmation does not match.';

    if (!$errors) {
        $check = $pdo->prepare('SELECT id FROM users WHERE email = :email OR phone = :phone LIMIT 1');
        $check->execute(['email' => $email, 'phone' => $phone]);

        if ($check->fetch()) {
            $errors[] = 'That email address or phone number is already registered.';
        } else {
            $hash = password_hash($newPassword, PASSWORD_DEFAULT);
            $insert = $pdo->prepare(
                'INSERT INTO users (full_name, email, phone, password_hash)
                 VALUES (:full_name, :email, :phone, :password_hash)'
            );
            $insert->execute([
                'full_name' => $fullName,
                'email' => $email,
                'phone' => $phone,
                'password_hash' => $hash
            ]);
            $_SESSION['flash_success'] = 'Registration successful! You can now log in.';
            header('Location: login.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration | Account Portal</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <main class="auth-card register-card">
        <a class="close-mark" href="index.php" aria-label="Home">×</a>
        <h1>Create Account</h1>
        <p class="form-intro">Sign up to get started.</p>

        <?php if ($errors): ?>
            <div class="message error">
                <ul><?php foreach ($errors as $item): ?><li><?= htmlspecialchars($item) ?></li><?php endforeach; ?></ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="register.php" novalidate>
            <label for="full_name">Full Name</label>
            <input id="full_name" name="full_name" type="text"
                   value="<?= htmlspecialchars($fullName) ?>" placeholder="Enter your full name" required>

            <label for="email">Email Address</label>
            <input id="email" name="email" type="email"
                   value="<?= htmlspecialchars($email) ?>" placeholder="Enter your email" required>

            <label for="phone">Phone Number</label>
            <input id="phone" name="phone" type="tel"
                   value="<?= htmlspecialchars($phone) ?>" placeholder="Enter your phone number" required>

            <label for="password">Password</label>
            <input id="password" name="password" type="password"
                   placeholder="At least 8 characters" autocomplete="new-password" required>

            <label for="confirm_password">Confirm Password</label>
            <input id="confirm_password" name="confirm_password" type="password"
                   placeholder="Re-enter your password" autocomplete="new-password" required>

            <button class="gradient-button" type="submit">CREATE ACCOUNT</button>
        </form>

        <p class="switch-text">Already have an account? <a href="login.php">Login now</a></p>
    </main>
</body>
</html>
