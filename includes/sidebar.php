<?php
// includes/sidebar.php
// Sidebar vertikal sederhana untuk navigasi
// Pastikan CSS di assets/style.css menyesuaikan lebar dan tampilan
?>
<nav class="d-none d-md-block bg-light sidebar-sticky">
  <div class="position-sticky pt-3">
    <ul class="nav flex-column">
      <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>/pages/dashboard.php">Dashboard</a></li>
      <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>/pages/transaksi_tambah.php">Tambah Transaksi</a></li>
      <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>/pages/laporan.php">Laporan</a></li>
    </ul>
  </div>
</nav>
