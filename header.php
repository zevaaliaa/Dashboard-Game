<?php
// Expects $pageTitle (string) and $user (array) to be set before include.
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($pageTitle ?? 'GameHub') ?> - GameHub</title>
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
<script>window.BASE_URL = "<?= BASE_URL ?>";</script>
</head>
<body>
<div class="app-shell">
    <?php require __DIR__ . '/sidebar.php'; ?>

    <main class="main">
        <header class="topbar">
            <div class="greeting">
                <span class="muted">Selamat datang,</span>
                <strong><?= htmlspecialchars(strtoupper($user['username'] ?? 'PLAYER')) ?></strong>
            </div>

            <div class="search">
                <span class="search-icon"><?= icon('search', 16) ?></span>
                <input type="text" placeholder="Cari game...">
            </div>

            <div class="top-actions">
                <button class="icon-btn" title="Keranjang"><?= icon('cart', 18) ?></button>
                <button class="icon-btn" title="Notifikasi"><?= icon('bell', 18) ?><span class="dot"></span></button>
                <div class="avatar" title="<?= htmlspecialchars($user['username'] ?? '') ?>">
                    <?= strtoupper(substr($user['username'] ?? 'P', 0, 1)) ?>
                </div>
            </div>
        </header>
