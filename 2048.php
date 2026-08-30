<?php
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../includes/functions.php';
require_login();

$user = current_user($pdo);
$pageTitle = 'Fusion 2048';

$stmt = $pdo->prepare('
    SELECT s.high_score FROM game_stats s JOIN games g ON g.id = s.game_id
    WHERE s.user_id = ? AND g.slug = ?
');
$stmt->execute([$user['id'], '2048']);
$row = $stmt->fetch();
$highScore = $row['high_score'] ?? 0;

require __DIR__ . '/../includes/header.php';
?>

<div class="section-head">
    <h2><?= icon('grid', 20) ?> Fusion 2048</h2>
    <a href="<?= BASE_URL ?>/games.php"><?= icon('chevron-left', 13) ?> Kembali ke Games</a>
</div>

<div class="play-shell">
    <div class="play-hud">
        <div class="hud-item"><div class="n" id="hud-score">0</div><div class="l">Skor</div></div>
        <div class="hud-item"><div class="n" id="hud-high"><?= (int)$highScore ?></div><div class="l">Best</div></div>
        <div class="hud-item"><div class="n" id="hud-tile">2</div><div class="l">Terbesar</div></div>
    </div>
    <div id="board2048" style="display:grid; grid-template-columns: repeat(4, 90px); grid-template-rows: repeat(4, 90px); gap: 10px; background:#140508; padding: 12px; border-radius: 16px; border: 1px solid var(--border);"></div>
    <p class="play-overlay-msg" id="play-msg">Gunakan tombol panah / WASD untuk menggeser ubin dan gabungkan angka yang sama.</p>
    <div class="play-controls">
        <button class="btn btn-accent" id="btn-start"><?= icon('play', 14) ?> Mulai</button>
        <button class="btn btn-ghost" id="btn-restart"><?= icon('refresh', 14) ?> Ulangi</button>
    </div>
</div>

<script>
window.GAME_SLUG = '2048';
</script>
<?php
$extraScripts = [BASE_URL . '/assets/js/game-progress.js', BASE_URL . '/assets/js/games/game2048.js'];
require __DIR__ . '/../includes/footer.php';
?>
