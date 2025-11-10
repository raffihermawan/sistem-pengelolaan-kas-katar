<?php
// pages/laporan.php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/header.php';
require_login();

$start = $_GET['start'] ?? date('Y-m-01');
$end = $_GET['end'] ?? date('Y-m-d');

// jika export csv diminta
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    $s = $_GET['start'] ?? $start;
    $e = $_GET['end'] ?? $end;
    $stmt = pdoQuery('SELECT * FROM transaksi WHERE tanggal BETWEEN ? AND ? ORDER BY tanggal ASC', [$s . ' 00:00:00', $e . ' 23:59:59']);
    $rows = $stmt->fetchAll();
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=laporan_' . $s . '_' . $e . '.csv');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['id_transaksi','tanggal','keterangan','jenis','jumlah']);
    foreach ($rows as $r) fputcsv($out, $r);
    fclose($out);
    exit;
}

$rows = [];
$total_masuk = $total_keluar = 0;
if (isset($_GET['filter'])) {
    $s = $start . ' 00:00:00';
    $e = $end . ' 23:59:59';
    $rows = pdoQuery('SELECT * FROM transaksi WHERE tanggal BETWEEN ? AND ? ORDER BY tanggal ASC', [$s, $e])->fetchAll();
    $total_masuk = pdoQuery("SELECT COALESCE(SUM(jumlah),0) FROM transaksi WHERE jenis='kas_masuk' AND tanggal BETWEEN ? AND ?", [$s, $e])->fetchColumn();
    $total_keluar = pdoQuery("SELECT COALESCE(SUM(jumlah),0) FROM transaksi WHERE jenis='kas_keluar' AND tanggal BETWEEN ? AND ?", [$s, $e])->fetchColumn();
}

?>
<div class="card">
  <div class="card-body">
    <h5 class="card-title">Laporan Transaksi</h5>
    <form class="row g-2 mb-3">
      <div class="col-auto">
        <input type="date" name="start" class="form-control" value="<?php echo htmlspecialchars($start); ?>">
      </div>
      <div class="col-auto">
        <input type="date" name="end" class="form-control" value="<?php echo htmlspecialchars($end); ?>">
      </div>
      <div class="col-auto">
        <button name="filter" value="1" class="btn btn-primary">Filter</button>
      </div>
      <div class="col-auto">
        <a class="btn btn-outline-success" href="?export=csv&start=<?php echo urlencode($start); ?>&end=<?php echo urlencode($end); ?>">Export CSV (Excel)</a>
      </div>
    </form>

    <?php if ($rows): ?>
      <div class="mb-3">Total Masuk: Rp <?php echo number_format($total_masuk,2,',','.'); ?> | Total Keluar: Rp <?php echo number_format($total_keluar,2,',','.'); ?> | Saldo: Rp <?php echo number_format($total_masuk - $total_keluar,2,',','.'); ?></div>
      <div class="table-responsive">
        <table class="table table-striped">
          <thead><tr><th>#</th><th>Tanggal</th><th>Keterangan</th><th>Jenis</th><th>Jumlah</th></tr></thead>
          <tbody>
          <?php foreach ($rows as $r): ?>
            <tr>
              <td><?php echo $r['id_transaksi']; ?></td>
              <td><?php echo $r['tanggal']; ?></td>
              <td><?php echo esc($r['keterangan']); ?></td>
              <td><?php echo $r['jenis']; ?></td>
              <td>Rp <?php echo number_format($r['jumlah'],2,',','.'); ?></td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <div class="text-muted">Gunakan filter tanggal untuk melihat laporan.</div>
    <?php endif; ?>
  </div>
</div>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>
