<?php
require __DIR__ . '/config/db.php';
require __DIR__ . '/includes/functions.php';
require_login();

$user = current_user($pdo);
$pageTitle = 'Dashboard';

// All games for grid / side list
$games = $pdo->query('SELECT * FROM games ORDER BY id')->fetchAll();
$featured = $games[0] ?? null;
$upNext = array_slice($games, 1, 3);

// Per-user stats joined with games
$stmt = $pdo->prepare('
    SELECT g.slug, g.title, g.accent, g.icon, s.high_score, s.play_count, s.total_seconds, s.last_played
    FROM game_stats s
    JOIN games g ON g.id = s.game_id
    WHERE s.user_id = ?
    ORDER BY s.last_played DESC
');
$stmt->execute([$user['id']]);
$myStats = $stmt->fetchAll();

$totalSeconds = array_sum(array_column($myStats, 'total_seconds'));
$totalHours = $totalSeconds / 3600;

// Build donut segments (top 4 games by playtime)
$segments = array_slice($myStats, 0, 4);
$segSum = array_sum(array_column($segments, 'total_seconds')) ?: 1;

$recent = array_slice($myStats, 0, 3);

require __DIR__ . '/includes/header.php';
?>

<section class="dash-grid">
    <!-- Hero: featured game with 3D visual -->
    <div class="hero">
        <div>
            <div class="hero-badges">
                <span class="badge popular"><?= icon('flame', 13) ?> Populer</span>
                <span class="badge"><?= htmlspecialchars($featured['genre'] ?? 'Game') ?></span>
            </div>
            <h1 class="hero-title"><?= htmlspecialchars($featured['title'] ?? 'GameHub') ?></h1>
            <p class="hero-desc"><?= htmlspecialchars($featured['description'] ?? '') ?></p>
            <div class="hero-actions">
                <a class="btn btn-accent" href="<?= BASE_URL ?>/games/<?= htmlspecialchars($featured['slug'] ?? '') ?>.php"><?= icon('play', 14) ?> Mainkan Sekarang</a>
                <a class="btn btn-ghost" href="<?= BASE_URL ?>/games.php">Lihat Semua Game</a>
            </div>
        </div>
        <div class="hero-canvas-wrap" id="hero3d"></div>
    </div>

    <!-- Side list -->
    <div class="side-list">
        <?php foreach ($upNext as $g): ?>
        <a class="mini-card" href="<?= BASE_URL ?>/games/<?= htmlspecialchars($g['slug']) ?>.php">
            <div class="mini-thumb" style="background: <?= htmlspecialchars($g['accent']) ?>33; color: <?= htmlspecialchars($g['accent']) ?>;"><?= icon(game_icon_name($g['slug']), 22) ?></div>
            <div class="info">
                <div class="t"><?= htmlspecialchars($g['title']) ?></div>
                <div class="s"><?= htmlspecialchars($g['genre']) ?></div>
            </div>
            <div class="mini-arrow"><?= icon('chevron-right', 15) ?></div>
        </a>
        <?php endforeach; ?>
        <?php if (!$upNext): ?>
            <div class="empty-state">Belum ada game lain.</div>
        <?php endif; ?>
    </div>
</section>

<section class="games-row">
    <div>
        <div class="section-head">
            <h2>Game Baru</h2>
            <a href="<?= BASE_URL ?>/games.php">Lihat Semua <?= icon('chevron-right', 13) ?></a>
        </div>
        <div class="game-cards">
            <?php foreach (array_slice($games, 0, 4) as $g): ?>
            <a class="game-card" style="--gc: <?= htmlspecialchars($g['accent']) ?>" href="<?= BASE_URL ?>/games/<?= htmlspecialchars($g['slug']) ?>.php" data-search-name="<?= htmlspecialchars($g['title']) ?>">
                <div class="glow"></div>
                <span class="play-fab"><?= icon('play', 13) ?></span>
                <div class="emoji"><?= icon(game_icon_name($g['slug']), 30) ?></div>
                <h3><?= htmlspecialchars($g['title']) ?></h3>
                <p><?= htmlspecialchars($g['description']) ?></p>
            </a>
            <?php endforeach; ?>
        </div>
    </div>

    <div>
        <div class="section-head">
            <h2>Statistik Kamu</h2>
            <a href="<?= BASE_URL ?>/profile.php">Detail <?= icon('chevron-right', 13) ?></a>
        </div>
        <div class="stat-card">
            <div class="donut-wrap">
                <svg width="190" height="190" viewBox="0 0 190 190">
                    <circle cx="95" cy="95" r="80" fill="none" stroke="#00000030" stroke-width="18"></circle>
                    <?php
                    $offset = 0;
                    $circumference = 2 * M_PI * 80;
                    $colors = ['#ff7a59', '#a78bfa', '#60a5fa', '#4ade80'];
                    foreach ($segments as $i => $seg):
                        $frac = $seg['total_seconds'] / $segSum;
                        $len = $frac * $circumference;
                        $gap = $circumference - $len;
                    ?>
                    <circle cx="95" cy="95" r="80" fill="none" stroke="<?= $colors[$i % 4] ?>" stroke-width="18"
                        stroke-dasharray="<?= $len ?> <?= $gap ?>" stroke-dashoffset="<?= -$offset ?>" stroke-linecap="round"></circle>
                    <?php $offset += $len; endforeach; ?>
                </svg>
                <div class="donut-center">
                    <span class="label">Total Jam</span>
                    <span class="value" data-count-to="<?= $totalHours ?>" data-decimals="1" data-suffix="h">0h</span>
                </div>
            </div>
            <div class="stat-legend">
                <?php foreach ($segments as $i => $seg): ?>
                <div class="legend-item">
                    <span class="legend-dot" style="background: <?= $colors[$i % 4] ?>"></span>
                    <div>
                        <span class="n"><?= number_format($seg['total_seconds'] / 3600, 1) ?>h</span>
                        <span class="g"><?= htmlspecialchars($seg['title']) ?></span>
                    </div>
                </div>
                <?php endforeach; ?>
                <?php if (!$segments): ?>
                    <div class="empty-state" style="grid-column: 1 / -1;">Mainkan game untuk mulai melacak statistikmu.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<div class="section-head">
    <h2>Terakhir Dimainkan</h2>
    <a href="<?= BASE_URL ?>/profile.php">Lihat Semua <?= icon('chevron-right', 13) ?></a>
</div>
<?php if ($recent): ?>
    <?php foreach ($recent as $r): ?>
    <div class="activity-card" style="margin-bottom: 10px;">
        <div class="icon" style="background: <?= htmlspecialchars($r['accent']) ?>22;"><?= icon(game_icon_name($r['slug']), 20) ?></div>
        <div class="meta">
            <div class="t"><?= htmlspecialchars($r['title']) ?></div>
            <div class="g">High score: <?= (int)$r['high_score'] ?> · Dimainkan <?= (int)$r['play_count'] ?>x</div>
        </div>
        <div class="time"><?= $r['last_played'] ? date('d M, H:i', strtotime($r['last_played'])) : '-' ?></div>
    </div>
    <?php endforeach; ?>
<?php else: ?>
    <div class="activity-card">
        <div class="empty-state" style="width:100%;">Belum ada aktivitas. Yuk mainkan game pertamamu!</div>
    </div>
<?php endif; ?>

<?php
$extraScripts = ['https://cdn.jsdelivr.net/npm/three@0.160.0/build/three.min.js', '/assets/js/hero3d.js'];
require __DIR__ . '/includes/footer.php';
?>
