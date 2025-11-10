<?php
// pages/transaksi_edit.php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/header.php';
require_login();

$id = $_GET['id'] ?? null;
if (!$id) {
  header('Location: ' . BASE_URL . '/pages/dashboard.php');
  exit;
}

$stmt = pdoQuery('SELECT * FROM transaksi WHERE id_transaksi = ?', [$id]);
$trx = $stmt->fetch();
if (!$trx) {
  header('Location: ' . BASE_URL . '/pages/dashboard.php');
  exit;
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // CSRF verification
  if (empty($_POST['csrf_token']) || !verify_csrf_token($_POST['csrf_token'])) {
    $errors[] = 'Invalid CSRF token.';
  }

  $tanggal = $_POST['tanggal'] ?? '';
  $keterangan = trim($_POST['keterangan'] ?? '');
  $jenis = $_POST['jenis'] ?? '';
  $jumlah = $_POST['jumlah'] ?? '';

  if ($tanggal === '' || $keterangan === '' || $jenis === '' || $jumlah === '') {
    $errors[] = 'Semua field wajib diisi.';
  }

  // Validasi jumlah
  if (!is_numeric($jumlah) || (float)$jumlah <= 0) {
    $errors[] = 'Jumlah harus angka positif.';
  }

  // Validasi dan format tanggal
  $dt = DateTime::createFromFormat('Y-m-d\TH:i', $tanggal);
  if (!$dt) {
    $errors[] = 'Format tanggal tidak valid.';
  } else {
    $tanggal = $dt->format('Y-m-d H:i:s');
  }

  if (empty($errors)) {
    pdoQuery('UPDATE transaksi SET tanggal=?, keterangan=?, jenis=?, jumlah=? WHERE id_transaksi=?', [$tanggal, $keterangan, $jenis, $jumlah, $id]);
    set_flash('success', 'Transaksi berhasil diupdate.');
    header('Location: ' . BASE_URL . '/pages/dashboard.php');
    exit;
  }
}

?>
<div class="row">
  <div class="col-md-8">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title">Edit Transaksi</h5>
        <?php if ($errors): ?>
          <div class="alert alert-danger"><?php echo implode('<br>', array_map('htmlspecialchars', $errors)); ?></div>
        <?php endif; ?>
        <form method="post">
          <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(generate_csrf_token()); ?>">
          <div class="mb-3">
            <label class="form-label">Tanggal</label>
            <input name="tanggal" type="datetime-local" class="form-control" value="<?php echo date('Y-m-d\TH:i', strtotime($trx['tanggal'])); ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Keterangan</label>
            <input name="keterangan" class="form-control" value="<?php echo esc($trx['keterangan']); ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Jenis</label>
            <select name="jenis" class="form-select" required>
              <option value="kas_masuk" <?php echo $trx['jenis'] === 'kas_masuk' ? 'selected' : ''; ?>>Kas Masuk</option>
              <option value="kas_keluar" <?php echo $trx['jenis'] === 'kas_keluar' ? 'selected' : ''; ?>>Kas Keluar</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Jumlah</label>
            <input name="jumlah" type="number" step="0.01" class="form-control" value="<?php echo $trx['jumlah']; ?>" required>
          </div>
          <button class="btn btn-primary">Update</button>
        </form>
      </div>
    </div>
  </div>
</div>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>
