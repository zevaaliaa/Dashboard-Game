<?php
/**
 * Kumpulan ikon SVG (outline style, seperti Feather Icons) untuk menggantikan
 * emoji di seluruh aplikasi. Semua ikon pakai stroke="currentColor" jadi
 * warnanya otomatis ikut warna teks/parent di CSS.
 *
 * Pemakaian: <?= icon('home') ?>  atau  <?= icon('play', 16) ?>
 */
function icon(string $name, int $size = 18, string $class = ''): string
{
    $paths = [
        'home' => '<path d="M3 9.5 12 3l9 6.5V20a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1z"/>',

        'gamepad' => '<rect x="2" y="7" width="20" height="11" rx="4"/>'
            . '<line x1="6" y1="10.5" x2="6" y2="14.5"/><line x1="4" y1="12.5" x2="8" y2="12.5"/>'
            . '<circle cx="15.5" cy="11" r="1"/><circle cx="18" cy="13.5" r="1"/>',

        'book' => '<path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>',

        'bar-chart' => '<line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/>',

        'power' => '<path d="M18.36 6.64a9 9 0 1 1-12.73 0"/><line x1="12" y1="2" x2="12" y2="12"/>',

        'search' => '<circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>',

        'cart' => '<circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>',

        'bell' => '<path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/>',

        'chevron-right' => '<polyline points="9 18 15 12 9 6"/>',
        'chevron-left' => '<polyline points="15 18 9 12 15 6"/>',

        'play' => '<polygon points="6 3 20 12 6 21 6 3"/>',

        'refresh' => '<polyline points="23 4 23 10 17 10"/><polyline points="1 20 1 14 7 14"/><path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"/>',

        'flame' => '<path d="M12 2c1.2 4-2.8 5.2-2.8 9.2a2.8 2.8 0 0 0 5.6 0c0-1-.4-1.8-.9-2.6 1.8 1 2.9 2.9 2.9 5A4.8 4.8 0 0 1 7 13.6c0-4 3.2-6.2 5-11.6z"/>',

        // Ikon per-game (menggantikan emoji 🐍 🔢 🧠 🧱)
        'snake' => '<path d="M3 13c2-4.5 4-4.5 6 0s4 4.5 6 0 4-4.5 6 0"/><circle cx="19" cy="8" r="1.6"/>',

        'grid' => '<line x1="4" y1="9" x2="20" y2="9"/><line x1="4" y1="15" x2="20" y2="15"/><line x1="10" y1="3" x2="8" y2="21"/><line x1="16" y1="3" x2="14" y2="21"/>',

        'brain' => '<rect x="4" y="4" width="16" height="16" rx="2"/><rect x="9" y="9" width="6" height="6"/>'
            . '<line x1="9" y1="1" x2="9" y2="4"/><line x1="15" y1="1" x2="15" y2="4"/>'
            . '<line x1="9" y1="20" x2="9" y2="23"/><line x1="15" y1="20" x2="15" y2="23"/>'
            . '<line x1="20" y1="9" x2="23" y2="9"/><line x1="20" y1="14" x2="23" y2="14"/>'
            . '<line x1="1" y1="9" x2="4" y2="9"/><line x1="1" y1="14" x2="4" y2="14"/>',

        'bricks' => '<rect x="3" y="5" width="7" height="4" rx="1"/><rect x="14" y="5" width="7" height="4" rx="1"/>'
            . '<rect x="3" y="11" width="4" height="4" rx="1"/><rect x="10" y="11" width="7" height="4" rx="1"/>'
            . '<rect x="3" y="17" width="7" height="4" rx="1"/><rect x="14" y="17" width="7" height="4" rx="1"/>',
    ];

    $path = $paths[$name] ?? '<circle cx="12" cy="12" r="9"/>';
    $cls  = trim('icon ' . $class);

    return '<svg class="' . htmlspecialchars($cls) . '" width="' . $size . '" height="' . $size
        . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" '
        . 'stroke-linecap="round" stroke-linejoin="round">' . $path . '</svg>';
}

/**
 * Map slug game ke nama ikon (dipakai untuk ganti kolom emoji 'icon' di tabel games).
 */
function game_icon_name(string $slug): string
{
    return match ($slug) {
        'snake'    => 'snake',
        '2048'     => 'grid',
        'memory'   => 'brain',
        'breakout' => 'bricks',
        default    => 'gamepad',
    };
}
