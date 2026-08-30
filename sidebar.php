<?php
$current = basename($_SERVER['SCRIPT_NAME']);
$nav = [
    ['href' => '/index.php',  'icon' => 'home',    'label' => 'Dashboard', 'match' => 'index.php'],
    ['href' => '/games.php',  'icon' => 'gamepad', 'label' => 'Games',     'match' => 'games.php'],
    ['href' => '/library.php','icon' => 'book',    'label' => 'Library',   'match' => 'library.php'],
    ['href' => '/profile.php','icon' => 'bar-chart','label' => 'Statistik', 'match' => 'profile.php'],
];
?>
<aside class="sidebar">
    <div class="sb-logo">G</div>
    <nav class="sb-nav">
        <?php foreach ($nav as $item): ?>
            <a href="<?= BASE_URL . $item['href'] ?>" class="sb-link <?= $current === $item['match'] ? 'active' : '' ?>" title="<?= htmlspecialchars($item['label']) ?>">
                <span><?= icon($item['icon'], 20) ?></span>
            </a>
        <?php endforeach; ?>
    </nav>
    <a href="<?= BASE_URL ?>/auth/logout.php" class="sb-link sb-logout" title="Keluar"><?= icon('power', 20) ?></a>
</aside>
