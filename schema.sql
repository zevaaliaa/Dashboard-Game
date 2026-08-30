-- ============================================================
-- GameHub Dashboard - Database Schema
-- Import this file into MySQL/MariaDB before running the app.
-- Example:  mysql -u root -p < schema.sql
-- ============================================================

CREATE DATABASE IF NOT EXISTS game_dashboard CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE game_dashboard;

-- ---------------------------------------------------------
-- Users
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    username      VARCHAR(50)  NOT NULL UNIQUE,
    email         VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    avatar_seed   VARCHAR(50)  DEFAULT 'default',
    created_at    DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- Game catalog (static list of games available in the hub)
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS games (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    slug        VARCHAR(50)  NOT NULL UNIQUE,
    title       VARCHAR(100) NOT NULL,
    genre       VARCHAR(60)  NOT NULL,
    description VARCHAR(255) NOT NULL,
    accent      VARCHAR(20)  NOT NULL DEFAULT '#ff6b6b',
    icon        VARCHAR(10)  NOT NULL DEFAULT '🎮'
) ENGINE=InnoDB;

INSERT INTO games (slug, title, genre, description, accent, icon) VALUES
('snake',    'Neon Snake',      'Arcade',  'Klasik ular, versi neon dengan efek trail bercahaya.', '#4ade80', '🐍'),
('2048',     'Fusion 2048',     'Puzzle',  'Gabungkan angka sampai tembus 2048.', '#a78bfa', '🔢'),
('memory',   'Mind Match',      'Puzzle',  'Uji ingatanmu, cocokkan kartu secepat mungkin.', '#60a5fa', '🧠'),
('breakout', 'Brick Breaker X', 'Arcade',  'Hancurkan semua balok sebelum bola jatuh.', '#f97316', '🧱')
ON DUPLICATE KEY UPDATE title = VALUES(title);

-- ---------------------------------------------------------
-- Per-user stats / progress for each game
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS game_stats (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    user_id       INT NOT NULL,
    game_id       INT NOT NULL,
    high_score    INT NOT NULL DEFAULT 0,
    play_count    INT NOT NULL DEFAULT 0,
    total_seconds INT NOT NULL DEFAULT 0,
    last_played   DATETIME DEFAULT NULL,
    UNIQUE KEY uniq_user_game (user_id, game_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (game_id) REFERENCES games(id) ON DELETE CASCADE
) ENGINE=InnoDB;
