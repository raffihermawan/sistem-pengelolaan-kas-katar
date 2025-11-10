// assets/js/app.js
// Skrip kecil untuk validasi form di frontend (opsional)
document.addEventListener('DOMContentLoaded', function () {
  // contoh: tambah konfirmasi untuk hapus (link dengan class .confirm-delete)
  document.querySelectorAll('.confirm-delete').forEach(function (el) {
    el.addEventListener('click', function (ev) {
      if (!confirm('Hapus transaksi ini?')) {
        ev.preventDefault();
      }
    });
  });
});
