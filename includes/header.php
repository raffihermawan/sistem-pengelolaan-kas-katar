<?php
// includes/header.php
// Memulai session, helper auth, dan header HTML dengan Bootstrap 5
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

// CSRF helpers (generate/verify token)
require_once __DIR__ . '/csrf.php';
// Flash messages
require_once __DIR__ . '/flash.php';

/**
 * require_login
 * Redirect ke halaman login jika user belum login.
 */
function require_login()
{
    if (empty($_SESSION['user'])) {
        header('Location: ' . BASE_URL . '/auth/login.php');
        exit;
    }
}

/**
 * esc
 * Escape output untuk mencegah XSS
 */
function esc($s)
{
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

?><!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sistem Kas Katar</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?php echo BASE_URL; ?>/assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid">
    <a class="navbar-brand" href="<?php echo BASE_URL; ?>/pages/dashboard.php">Sistem Kas Katar</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav">
        <?php if (!empty($_SESSION['user'])): ?>
          <li class="nav-item"><span class="nav-link">Hello, <?php echo esc($_SESSION['user']['username']); ?></span></li>
          <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>/auth/logout.php">Logout</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>/auth/login.php">Login</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
 </nav>
<div class="container-fluid">
  <div class="row">
    <aside class="col-md-3 col-lg-2 d-md-block bg-light sidebar">
      <?php include_once __DIR__ . '/sidebar.php'; ?>
    </aside>
    <main class="col-md-9 col-lg-10 ms-sm-auto px-4 pt-4">
      <?php
      // tampilkan flash message jika ada
      $flash = get_flash();
      if ($flash):
      ?>
        <div class="mt-2">
          <div class="alert alert-<?php echo $flash['type'] === 'error' ? 'danger' : ($flash['type'] ?? 'info'); ?> alert-dismissible fade show" role="alert">
            <?php echo htmlspecialchars($flash['message']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
        </div>
      <?php endif; ?>
