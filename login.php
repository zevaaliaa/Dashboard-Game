<?php
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../includes/functions.php';

if (is_logged_in()) {
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login    = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ? OR email = ?');
    $stmt->execute([$login, $login]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['user_id'] = $user['id'];
        header('Location: ' . BASE_URL . '/index.php');
        exit;
    }
    $errors[] = 'Username/email atau password salah.';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Masuk - GameHub</title>
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/auth.css">
</head>
<body class="auth-body">
    <div class="auth-orb"></div>
    <div class="auth-orb two"></div>
    <div class="auth-card">
        <div class="auth-logo">
            <div class="mark">G</div>
            <span>GameHub</span>
        </div>
        <h1>Selamat datang kembali</h1>
        <p class="sub">Masuk untuk melanjutkan progress game-mu.</p>

        <?php foreach ($errors as $e): ?>
            <div class="alert alert-error"><?= htmlspecialchars($e) ?></div>
        <?php endforeach; ?>

        <form method="POST" novalidate>
            <div class="field">
                <label for="login">Username atau Email</label>
                <input id="login" name="login" type="text" value="<?= htmlspecialchars($_POST['login'] ?? '') ?>" required>
            </div>
            <div class="field">
                <label for="password">Password</label>
                <input id="password" name="password" type="password" required>
            </div>
            <button class="btn-primary" type="submit">Masuk</button>
        </form>
        <div class="auth-switch">Belum punya akun? <a href="<?= BASE_URL ?>/auth/register.php">Daftar</a></div>
    </div>
</body>
</html>
