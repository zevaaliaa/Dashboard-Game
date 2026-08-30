<?php
/**
 * Database connection (PDO)
 * Sesuaikan kredensial berikut dengan setup MySQL/MariaDB kamu (mis. XAMPP/Laragon).
 */
$DB_HOST = 'localhost';
$DB_NAME = 'game_dashboard';
$DB_USER = 'root';
$DB_PASS = '';

try {
    $pdo = new PDO(
        "mysql:host={$DB_HOST};dbname={$DB_NAME};charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    die('Koneksi database gagal. Pastikan MySQL aktif dan database "game_dashboard" sudah di-import dari database/schema.sql. Detail: ' . $e->getMessage());
}
