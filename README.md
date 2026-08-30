# 🎮 GameHub Dashboard

Dashboard game full-stack: **HTML, CSS, JavaScript, PHP, MySQL**, dengan animasi 3D (Three.js), 4 mini-game yang bisa dimainkan langsung, sistem login/register, dan penyimpanan progress (skor tertinggi & jam bermain) ke database.

## ✨ Fitur

- **Login & Register** dengan password ter-hash (bukan plain text).
- **Dashboard** bergaya kartu (mirip referensi desain kamu): hero banner dengan objek 3D berputar (Three.js), statistik donut chart, daftar game baru, dan aktivitas terakhir — semua data live dari database.
- **4 game playable**: Neon Snake, Fusion 2048, Mind Match (memory), Brick Breaker X (breakout) — semua ditulis dengan HTML5 Canvas / DOM + JS murni, tanpa library game eksternal.
- **Auto-save progress**: setiap game selesai, skor & durasi main dikirim via `fetch()` ke `api/save_progress.php` dan disimpan ke MySQL.
- **Halaman Library & Statistik**: rekap semua game yang pernah dimainkan, skor tertinggi, total jam main.
- **Animasi**: hover 3D tilt di kartu game (CSS), objek kristal 3D berputar di hero (Three.js + WebGL), counter angka animasi, particle di background hero.
- Desain responsif (mobile, tablet, desktop) dan warna gelap maroon/oranye sesuai referensi.

## 🗂️ Struktur folder

```
game-dashboard/
├── auth/               # login.php, register.php, logout.php
├── api/                # save_progress.php (endpoint AJAX)
├── assets/
│   ├── css/             # style.css (dashboard), auth.css (login/register)
│   └── js/
│       ├── dashboard.js     # interaksi umum (counter, search, tilt)
│       ├── hero3d.js        # scene Three.js di hero
│       ├── game-progress.js # helper kirim skor ke backend
│       └── games/           # logic tiap game (snake.js, game2048.js, memory.js, breakout.js)
├── config/db.php        # koneksi PDO ke MySQL
├── database/schema.sql  # struktur tabel + data game awal
├── games/                # snake.php, 2048.php, memory.php, breakout.php
├── includes/             # header, footer, sidebar, functions.php (helper PHP)
├── index.php             # dashboard utama
├── games.php             # daftar semua game
├── library.php           # game yang pernah kamu mainkan
└── profile.php           # statistik lengkap kamu
```

## 🚀 Cara menjalankan (lokal)

### 1. Siapkan server PHP + MySQL
Paling gampang pakai **XAMPP**, **Laragon**, atau **MAMP**. Pastikan PHP ≥ 7.4 dan MySQL aktif.

### 2. Import database
Buka phpMyAdmin (atau `mysql` CLI), lalu import `database/schema.sql`:
```bash
mysql -u root -p < database/schema.sql
```
Ini akan membuat database `game_dashboard` beserta tabel `users`, `games`, dan `game_stats` (plus 4 game contoh sudah terisi otomatis).

### 3. Atur koneksi database
Edit `config/db.php` jika username/password MySQL kamu berbeda dari default XAMPP (`root` tanpa password):
```php
$DB_HOST = 'localhost';
$DB_NAME = 'game_dashboard';
$DB_USER = 'root';
$DB_PASS = '';
```

### 4. Taruh folder project & jalankan
**Opsi A – XAMPP/Laragon:** salin folder `game-dashboard` ke `htdocs/` (XAMPP) atau `www/` (Laragon), lalu buka `http://localhost/game-dashboard/`.

**Opsi B – PHP built-in server** (cukup untuk uji coba cepat):
```bash
cd game-dashboard
php -S localhost:8000
```
Lalu buka `http://localhost:8000/`.

### 5. Buat akun & main!
Buka `/auth/register.php`, daftar, lalu kamu otomatis masuk ke dashboard. Klik salah satu game untuk main — skor & waktu main otomatis tersimpan ke database dan langsung muncul di dashboard/statistik.

## 🧩 Menambah game baru

1. Tambahkan baris baru ke tabel `games` (lewat SQL atau phpMyAdmin) — isi `slug`, `title`, `genre`, `description`, `accent` (warna hex), `icon` (emoji).
2. Buat `games/<slug>.php` — cukup salin salah satu file game yang ada (mis. `games/snake.php`) sebagai template, ganti `$pageTitle`, query slug, dan `$extraScripts` ke file JS barumu.
3. Buat `assets/js/games/<nama>.js` berisi logic game. Panggil `window.GameProgress.startSession()` saat game dimulai dan `window.GameProgress.submit(score)` saat game selesai — sisanya (simpan ke database, update statistik) otomatis.

## 🔒 Catatan keamanan
Ini adalah starter project untuk belajar/portofolio. Untuk produksi sebaiknya tambahkan: proteksi CSRF pada form, rate-limiting login, validasi input lebih ketat, dan HTTPS.
