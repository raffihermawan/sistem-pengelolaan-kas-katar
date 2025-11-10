<?php
// test_db.php - skrip singkat untuk menguji koneksi database
require_once __DIR__ . '/config/database.php';
try {
    $pdo = getPDO();
    echo 'Koneksi berhasil: MySQL tersedia.';
} catch (Exception $e) {
    echo 'Koneksi gagal: ' . $e->getMessage();
}
