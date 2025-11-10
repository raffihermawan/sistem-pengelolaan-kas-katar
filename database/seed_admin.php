<?php
// database/seed_admin.php
// Script untuk membuat user admin default dan beberapa data contoh.
// Cara pakai dari command line (dijalankan sekali):
// php database/seed_admin.php

require_once __DIR__ . '/../config/database.php';

$pdo = getPDO();

// Buat admin jika belum ada
$username = 'admin';
$password_plain = 'admin123';

$stmt = $pdo->prepare('SELECT COUNT(*) FROM users WHERE username = ?');
$stmt->execute([$username]);
$exists = $stmt->fetchColumn();

if ($exists) {
    echo "User 'admin' sudah ada.\n";
} else {
    $hash = password_hash($password_plain, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare('INSERT INTO users (username, password) VALUES (?, ?)');
    $stmt->execute([$username, $hash]);
    echo "User 'admin' dibuat dengan password: $password_plain (silakan ubah segera).\n";
}

// Tambah beberapa data transaksi contoh jika tabel kosong
$count = $pdo->query('SELECT COUNT(*) FROM transaksi')->fetchColumn();
if ($count == 0) {
    $now = date('Y-m-d H:i:s');
    $data = [
        [$now, 'Setoran awal', 'kas_masuk', 1000000.00],
        [$now, 'Pembelian ATK', 'kas_keluar', 150000.00],
        [$now, 'Sumbangan', 'kas_masuk', 500000.00],
    ];
    $stmt = $pdo->prepare('INSERT INTO transaksi (tanggal, keterangan, jenis, jumlah) VALUES (?, ?, ?, ?)');
    foreach ($data as $row) {
        $stmt->execute($row);
    }
    echo "Menambahkan data transaksi contoh.\n";
} else {
    echo "Tabel transaksi sudah berisi data (skip sample).\n";
}

echo "Selesai.\n";
