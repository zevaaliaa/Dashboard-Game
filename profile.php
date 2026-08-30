<?php
require __DIR__ . '/config/db.php';
require __DIR__ . '/includes/functions.php';
require_login();

$user = current_user($pdo);
$pageTitle = 'Statistik';

$stmt = $pdo->prepare('
    SELECT g.title, g.slug, s.high_score, s.play_count, s.total_seconds, s.last_played
    FROM game_stats s JOIN games g ON g.id = s.game_id
    WHERE s.user_id = ?
    ORDER BY s.total_seconds DESC
');
$stmt->execute([$user['id']]);
$stats = $stmt->fetchAll();

$totalSeconds = array_sum(array_column($stats, 'total_seconds'));
$totalPlays   = array_sum(array_column($stats, 'play_count'));
$bestScore    = $stats ? max(array_column($stats, 'high_score')) : 0;

require __DIR__ . '/includes/header.php';
?>

<div class="profile-hero">
    <div class="profile-avatar"><?= strtoupper(substr($user['username'], 0, 1)) ?></div>
    <div>
        <h1><?= htmlspecialchars($user['username']) ?></h1>
        <div class="muted"><?= htmlspecialchars($user['email']) ?> · Bergabung <?= date('d M Y', strtotime($user['created_at'])) ?></div>
    </div>
</div>

<div class="stat-tiles">
    <div class="tile">
        <div class="n" data-count-to="<?= $totalSeconds / 3600 ?>" data-decimals="1" data-suffix="h">0h</div>
        <div class="l">Total Jam Bermain</div>
    </div>
    <div class="tile">
        <div class="n" data-count-to="<?= $totalPlays ?>">0</div>
        <div class="l">Total Sesi Main</div>
    </div>
    <div class="tile">
        <div class="n" data-count-to="<?= $bestScore ?>">0</div>
        <div class="l">Skor Tertinggi</div>
    </div>
</div>

<div class="section-head">
    <h2>Rincian Per Game</h2>
</div>

<?php if ($stats): ?>
<table class="stats-table">
    <thead>
        <tr><th>Game</th><th>High Score</th><th>Sesi</th><th>Jam Main</th><th>Terakhir</th></tr>
    </thead>
    <tbody>
        <?php foreach ($stats as $s): ?>
        <tr>
            <td style="display:flex; align-items:center; gap:8px;"><?= icon(game_icon_name($s['slug']), 18) ?> <?= htmlspecialchars($s['title']) ?></td>
            <td><?= (int)$s['high_score'] ?></td>
            <td><?= (int)$s['play_count'] ?></td>
            <td><?= number_format($s['total_seconds'] / 3600, 1) ?>h</td>
            <td><?= $s['last_played'] ? date('d M, H:i', strtotime($s['last_played'])) : '-' ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php else: ?>
    <div class="activity-card"><div class="empty-state" style="width:100%;">Belum ada statistik. Mainkan game untuk mulai mengisi tabel ini.</div></div>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
