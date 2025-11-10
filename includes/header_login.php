<?php
// includes/header_login.php
// Header sederhana untuk halaman login tanpa navbar dan sidebar
?><!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login - Sistem Kas Katar</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?php echo BASE_URL; ?>/assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5"><?php
// tampilkan flash message jika ada
if (function_exists('get_flash')):
  $flash = get_flash();
  if ($flash):
?>
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="alert alert-<?php echo $flash['type'] === 'error' ? 'danger' : ($flash['type'] ?? 'info'); ?> alert-dismissible fade show" role="alert">
        <?php echo htmlspecialchars($flash['message']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    </div>
  </div>
<?php endif; endif; ?>