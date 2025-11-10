<?php
// includes/csrf.php
// Helper CSRF token sederhana (store di session)
if (session_status() === PHP_SESSION_NONE) {
    // Jangan memulai session di sini jika sudah ditangani oleh header; tetap aman
    session_start();
}

/**
 * generate_csrf_token
 * Menghasilkan atau mengembalikan token CSRF yang tersimpan di session.
 */
function generate_csrf_token()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * verify_csrf_token
 * Verifikasi token CSRF yang dikirim dengan token di session.
 */
function verify_csrf_token($token)
{
    if (empty($_SESSION['csrf_token']) || empty($token)) return false;
    return hash_equals($_SESSION['csrf_token'], $token);
}
