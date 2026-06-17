<?php
require_once __DIR__ . '/session.php';

if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: /login.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username === 'admin' && $password === 'admin') {
        $_SESSION['user'] = $username;
        header('Location: /dashboard.php');
        exit;
    }

    $error = 'Invalid credentials';
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Demo Login</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
    <main class="container">
        <h1>Demo Login</h1>
        <?php if ($error): ?>
            <p class="error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>
        <form method="post" class="card">
            <label>Username</label>
            <input type="text" name="username" value="admin" required>

            <label>Password</label>
            <input type="password" name="password" value="admin" required>

            <button type="submit">Login</button>
        </form>
    </main>
</body>
</html>
