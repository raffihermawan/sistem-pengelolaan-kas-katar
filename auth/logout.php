<?php
// auth/logout.php
// Pastikan BASE_URL tersedia untuk redirect
require_once __DIR__ . '/../config/database.php';

if (session_status() === PHP_SESSION_NONE) session_start();

// Hapus semua data session
$_SESSION = [];

// Hapus cookie session jika digunakan
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params['path'], $params['domain'], $params['secure'], $params['httponly']);
}

// Hancurkan session
session_destroy();

// Redirect ke halaman login menggunakan BASE_URL yang didefinisikan
header('Location: ' . rtrim(BASE_URL, '/') . '/auth/login.php');
exit;
