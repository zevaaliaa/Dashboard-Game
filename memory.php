<?php
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../includes/functions.php';
require_login();

$user = current_user($pdo);
$pageTitle = 'Mind Match';

$stmt = $pdo->prepare('
    SELECT s.high_score FROM game_stats s JOIN games g ON g.id = s.game_id
    WHERE s.user_id = ? AND g.slug = ?
');
$stmt->execute([$user['id'], 'memory']);
$row = $stmt->fetch();
$highScore = $row['high_score'] ?? 0;

require __DIR__ . '/../includes/header.php';
?>

<div class="section-head">
    <h2><?= icon('brain', 20) ?> Mind Match</h2>
    <a href="<?= BASE_URL ?>/games.php"><?= icon('chevron-left', 13) ?> Kembali ke Games</a>
</div>

<div class="play-shell">
    <div class="play-hud">
        <div class="hud-item"><div class="n" id="hud-score">0</div><div class="l">Skor</div></div>
        <div class="hud-item"><div class="n" id="hud-high"><?= (int)$highScore ?></div><div class="l">Best</div></div>
        <div class="hud-item"><div class="n" id="hud-moves">0</div><div class="l">Langkah</div></div>
    </div>
    <div id="memory-grid" style="display:grid; grid-template-columns: repeat(4, 90px); gap: 10px;"></div>
    <p class="play-overlay-msg" id="play-msg">Cocokkan dua kartu dengan simbol yang sama. Semakin sedikit langkah, semakin tinggi skor.</p>
    <div class="play-controls">
        <button class="btn btn-accent" id="btn-start"><?= icon('play', 14) ?> Mulai</button>
        <button class="btn btn-ghost" id="btn-restart"><?= icon('refresh', 14) ?> Ulangi</button>
    </div>
</div>

<script>
window.GAME_SLUG = 'memory';
</script>
<?php
$extraScripts = [BASE_URL . '/assets/js/game-progress.js', BASE_URL . '/assets/js/games/memory.js'];
require __DIR__ . '/../includes/footer.php';
?>
