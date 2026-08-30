<?php
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../includes/functions.php';

header('Content-Type: application/json');

if (!is_logged_in()) {
    http_response_code(401);
    echo json_encode(['ok' => false, 'error' => 'Belum login.']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$slug    = $input['slug'] ?? null;
$score   = (int)($input['score'] ?? 0);
$seconds = (int)($input['seconds'] ?? 0);

if (!$slug) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Slug game wajib diisi.']);
    exit;
}

$stmt = $pdo->prepare('SELECT id FROM games WHERE slug = ?');
$stmt->execute([$slug]);
$game = $stmt->fetch();

if (!$game) {
    http_response_code(404);
    echo json_encode(['ok' => false, 'error' => 'Game tidak ditemukan.']);
    exit;
}

$userId = $_SESSION['user_id'];
$gameId = $game['id'];

$stmt = $pdo->prepare('SELECT * FROM game_stats WHERE user_id = ? AND game_id = ?');
$stmt->execute([$userId, $gameId]);
$existing = $stmt->fetch();

if ($existing) {
    $newHigh = max($existing['high_score'], $score);
    $stmt = $pdo->prepare('
        UPDATE game_stats
        SET high_score = ?, play_count = play_count + 1, total_seconds = total_seconds + ?, last_played = NOW()
        WHERE id = ?
    ');
    $stmt->execute([$newHigh, $seconds, $existing['id']]);
} else {
    $stmt = $pdo->prepare('
        INSERT INTO game_stats (user_id, game_id, high_score, play_count, total_seconds, last_played)
        VALUES (?, ?, ?, 1, ?, NOW())
    ');
    $stmt->execute([$userId, $gameId, $score, $seconds]);
}

echo json_encode(['ok' => true]);
