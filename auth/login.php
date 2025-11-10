<?php
// auth/login.php
require_once __DIR__ . '/../config/database.php';
// CSRF helper diperlukan untuk verifikasi sebelum header ditulis
require_once __DIR__ . '/../includes/csrf.php';
// jangan otomatis require_login di halaman login
if (session_status() === PHP_SESSION_NONE) session_start();

// Jika sudah login, redirect ke dashboard supaya tidak menampilkan form login bersamaan dengan konten aplikasi
if (!empty($_SESSION['user'])) {
  header('Location: ' . BASE_URL . '/pages/dashboard.php');
  exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // Verifikasi CSRF
  if (empty($_POST['csrf_token']) || !verify_csrf_token($_POST['csrf_token'])) {
    $error = 'Invalid CSRF token.';
  } else {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
      $error = 'Isi username dan password.';
    } else {
      $stmt = pdoQuery('SELECT * FROM users WHERE username = ?', [$username]);
      $user = $stmt->fetch();
      if ($user && password_verify($password, $user['password'])) {
        // login berhasil
        session_regenerate_id(true);
        $_SESSION['user'] = [ 'id_user' => $user['id_user'], 'username' => $user['username'] ];
        header('Location: ' . BASE_URL . '/pages/dashboard.php');
        exit;
      } else {
        $error = 'Username atau password salah.';
      }
    }
  }
}
?>
<?php include_once __DIR__ . '/../includes/header_login.php'; ?>
<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card shadow">
      <div class="card-body">
        <div class="text-center mb-4">
          <img src="<?php echo BASE_URL; ?>/assets/images/logo-katar.png" alt="Logo Karang Taruna" class="img-fluid mb-3" style="max-height: 120px;">
          <h4 class="card-title">Login Admin</h4>
        </div>
        <?php if ($error): ?>
          <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        <form method="post">
          <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(generate_csrf_token()); ?>">
          <div class="mb-3">
            <label class="form-label">Username</label>
            <input name="username" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Password</label>
            <input name="password" type="password" class="form-control" required>
          </div>
          <button class="btn btn-primary">Login</button>
        </form>
      </div>
    </div>
  </div>
</div>
<?php include_once __DIR__ . '/../includes/footer_login.php'; ?>
