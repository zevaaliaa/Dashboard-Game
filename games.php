<?php
require __DIR__ . '/config/db.php';
require __DIR__ . '/includes/functions.php';
require_login();

$user = current_user($pdo);
$pageTitle = 'Games';
$games = $pdo->query('SELECT * FROM games ORDER BY id')->fetchAll();

require __DIR__ . '/includes/header.php';
?>

<div class="section-head">
    <h2>Semua Game</h2>
    <span class="muted"><?= count($games) ?> game tersedia</span>
</div>

<div class="game-cards cols-3">
    <?php foreach ($games as $g): ?>
    <a class="game-card" style="--gc: <?= htmlspecialchars($g['accent']) ?>" href="<?= BASE_URL ?>/games/<?= htmlspecialchars($g['slug']) ?>.php" data-search-name="<?= htmlspecialchars($g['title']) ?>">
        <div class="glow"></div>
        <span class="play-fab"><?= icon('play', 13) ?></span>
        <div class="emoji"><?= icon(game_icon_name($g['slug']), 30) ?></div>
        <h3><?= htmlspecialchars($g['title']) ?></h3>
        <p><?= htmlspecialchars($g['description']) ?></p>
    </a>
    <?php endforeach; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
