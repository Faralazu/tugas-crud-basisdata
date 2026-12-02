<?php
// ---------- Pengaturan aplikasi ----------
define('BASE_URL', ''); // '' untuk php -S; isi '/perpus-php' jika pakai Apache htdocs
date_default_timezone_set('Asia/Jakarta');

// ---------- Pengaturan basis data ----------
if (file_exists(__DIR__ . '/local.php')) {
    require __DIR__ . '/local.php';
}
if (!defined('DB_HOST')) define('DB_HOST', 'localhost');
if (!defined('DB_NAME')) define('DB_NAME', 'db_perpustakaan');
if (!defined('DB_USER')) define('DB_USER', 'root');
if (!defined('DB_PASS')) define('DB_PASS', '');

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // error -> exception
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // hasil berupa array asosiatif
            PDO::ATTR_EMULATE_PREPARES   => false,                  // prepared statement asli
        ]
    );
} catch (PDOException $e) {
    die('Koneksi basis data gagal: ' . $e->getMessage());
}
