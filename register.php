<?php
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../includes/functions.php';

if (is_logged_in()) {
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm'] ?? '';

    if (strlen($username) < 3) $errors[] = 'Username minimal 3 karakter.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email tidak valid.';
    if (strlen($password) < 6) $errors[] = 'Password minimal 6 karakter.';
    if ($password !== $confirm) $errors[] = 'Konfirmasi password tidak cocok.';

    if (!$errors) {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ? OR email = ?');
        $stmt->execute([$username, $email]);
        if ($stmt->fetch()) {
            $errors[] = 'Username atau email sudah dipakai.';
        }
    }

    if (!$errors) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('INSERT INTO users (username, email, password_hash, avatar_seed) VALUES (?, ?, ?, ?)');
        $stmt->execute([$username, $email, $hash, (string)random_int(1, 9999)]);
        $_SESSION['user_id'] = $pdo->lastInsertId();
        header('Location: ' . BASE_URL . '/index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Daftar - GameHub</title>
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
        <h1>Buat akun</h1>
        <p class="sub">Simpan progress dan skor game favoritmu.</p>

        <?php foreach ($errors as $e): ?>
            <div class="alert alert-error"><?= htmlspecialchars($e) ?></div>
        <?php endforeach; ?>

        <form method="POST" novalidate>
            <div class="field">
                <label for="username">Username</label>
                <input id="username" name="username" type="text" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required>
            </div>
            <div class="field">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
            </div>
            <div class="field">
                <label for="password">Password</label>
                <input id="password" name="password" type="password" required>
            </div>
            <div class="field">
                <label for="confirm">Konfirmasi Password</label>
                <input id="confirm" name="confirm" type="password" required>
            </div>
            <button class="btn-primary" type="submit">Daftar</button>
        </form>
        <div class="auth-switch">Sudah punya akun? <a href="<?= BASE_URL ?>/auth/login.php">Masuk</a></div>
    </div>
</body>
</html>
