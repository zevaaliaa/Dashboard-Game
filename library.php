<?php
require __DIR__ . '/config/db.php';
require __DIR__ . '/includes/functions.php';
require_login();

$user = current_user($pdo);
$pageTitle = 'Library';

$stmt = $pdo->prepare('
    SELECT g.*, s.high_score, s.play_count, s.total_seconds, s.last_played
    FROM games g
    LEFT JOIN game_stats s ON s.game_id = g.id AND s.user_id = ?
    ORDER BY (s.last_played IS NULL), s.last_played DESC
');
$stmt->execute([$user['id']]);
$items = $stmt->fetchAll();

require __DIR__ . '/includes/header.php';
?>

<div class="section-head">
    <h2>Library Kamu</h2>
    <span class="muted"><?= count($items) ?> game</span>
</div>

<?php foreach ($items as $it): $played = $it['play_count'] > 0; ?>
<div class="activity-card" style="margin-bottom: 10px;">
    <div class="icon" style="background: <?= htmlspecialchars($it['accent']) ?>22;"><?= icon(game_icon_name($it['slug']), 20) ?></div>
    <div class="meta">
        <div class="t"><?= htmlspecialchars($it['title']) ?></div>
        <div class="g">
            <?php if ($played): ?>
                High score <?= (int)$it['high_score'] ?> · <?= number_format(($it['total_seconds'] ?? 0) / 3600, 1) ?>h dimainkan · <?= (int)$it['play_count'] ?>x main
            <?php else: ?>
                Belum pernah dimainkan
            <?php endif; ?>
        </div>
    </div>
    <a class="btn btn-accent" style="padding:9px 16px;" href="<?= BASE_URL ?>/games/<?= htmlspecialchars($it['slug']) ?>.php"><?= icon('play', 13) ?> <?= $played ? 'Lanjut' : 'Mulai' ?></a>
</div>
<?php endforeach; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
