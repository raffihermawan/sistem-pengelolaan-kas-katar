<?php
// pages/transaksi_hapus.php
require_once __DIR__ . '/../config/database.php';
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/flash.php';
if (empty($_SESSION['user'])) {
    header('Location: ' . BASE_URL . '/auth/login.php');
    exit;
}

// Hapus sekarang hanya melalui POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . '/pages/dashboard.php');
    exit;
}

$id = $_POST['id'] ?? null;
$csrf = $_POST['csrf_token'] ?? '';
if (!$id || empty($csrf) || !verify_csrf_token($csrf)) {
    set_flash('error', 'Token tidak valid atau data tidak lengkap.');
    header('Location: ' . BASE_URL . '/pages/dashboard.php');
    exit;
}

pdoQuery('DELETE FROM transaksi WHERE id_transaksi = ?', [$id]);
set_flash('success', 'Transaksi berhasil dihapus.');
header('Location: ' . BASE_URL . '/pages/dashboard.php');
exit;
