<?php
require_once __DIR__ . '/includes/config.php';

if (isset($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = trim($_POST['password'] ?? '');

    if (isset($users[$email]) && $users[$email]['password'] === $password) {
        $_SESSION['user'] = [
            'email' => $email,
            'name' => $users[$email]['name'],
            'role' => $users[$email]['role'],
        ];
        header('Location: index.php');
        exit;
    }

    $error = 'Invalid credentials. Try admin@college.edu / admin123';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - College Management System</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth-body">
<div class="login-card">
    <h1>College Management System</h1>
    <p>Sign in to continue</p>

    <?php if ($error): ?>
        <div class="alert error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post" action="login.php">
        <label>Email</label>
        <input type="email" name="email" placeholder="admin@college.edu" required>

        <label>Password</label>
        <input type="password" name="password" placeholder="Enter password" required>

        <button type="submit">Login</button>
    </form>

    <small>Demo users: admin, student, faculty</small>
</div>
</body>
</html>
