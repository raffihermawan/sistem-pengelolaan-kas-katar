<?php
// pages/dashboard.php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/header.php';
require_login();

// Ambil ringkasan
$row = pdoQuery("SELECT
    (SELECT COALESCE(SUM(jumlah),0) FROM transaksi WHERE jenis='kas_masuk') AS total_masuk,
    (SELECT COALESCE(SUM(jumlah),0) FROM transaksi WHERE jenis='kas_keluar') AS total_keluar")->fetch();
$total_masuk = $row['total_masuk'] ?? 0;
$total_keluar = $row['total_keluar'] ?? 0;
$saldo = $total_masuk - $total_keluar;

// Ambil 10 transaksi terakhir
$latest = pdoQuery('SELECT * FROM transaksi ORDER BY tanggal DESC LIMIT 10')->fetchAll();

?>
<div class="row">
  <div class="col-md-4">
    <div class="card p-3 mb-3">
      <h6>Total Kas Masuk</h6>
      <div class="fs-4">Rp <?php echo number_format($total_masuk,2,',','.'); ?></div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card p-3 mb-3">
      <h6>Total Kas Keluar</h6>
      <div class="fs-4">Rp <?php echo number_format($total_keluar,2,',','.'); ?></div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card p-3 mb-3">
      <h6>Saldo Akhir</h6>
      <div class="fs-4">Rp <?php echo number_format($saldo,2,',','.'); ?></div>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-body">
    <h5 class="card-title">Transaksi Terbaru</h5>
    <div class="table-responsive">
      <table class="table table-striped">
        <thead><tr><th>#</th><th>Tanggal</th><th>Keterangan</th><th>Jenis</th><th>Jumlah</th><th>Aksi</th></tr></thead>
        <tbody>
        <?php foreach ($latest as $t): ?>
          <tr>
            <td><?php echo $t['id_transaksi']; ?></td>
            <td><?php echo $t['tanggal']; ?></td>
            <td><?php echo esc($t['keterangan']); ?></td>
            <td><?php echo $t['jenis']; ?></td>
            <td>Rp <?php echo number_format($t['jumlah'],2,',','.'); ?></td>
            <td>
              <a class="btn btn-sm btn-primary" href="<?php echo BASE_URL; ?>/pages/transaksi_edit.php?id=<?php echo $t['id_transaksi']; ?>">Edit</a>
              <form method="post" action="<?php echo BASE_URL; ?>/pages/transaksi_hapus.php" class="d-inline">
                <input type="hidden" name="id" value="<?php echo $t['id_transaksi']; ?>">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(generate_csrf_token()); ?>">
                <button type="submit" class="btn btn-sm btn-danger confirm-delete">Hapus</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>
