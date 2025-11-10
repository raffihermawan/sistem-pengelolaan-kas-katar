# Sistem Kas Katar

Aplikasi sederhana untuk mencatat kas masuk dan kas keluar.

Persyaratan:
- PHP 7.4+ (disarankan) atau PHP 8
- MySQL
- XAMPP atau lingkungan server lokal

Instalasi cepat:
1. Salin folder ke `c:\xampp\htdocs\sistem-kas-katar`.
2. Buat database dan tabel menggunakan `database/init.sql` (phpMyAdmin atau mysql CLI).
3. Tambahkan user admin:
   - Jalankan `<?php echo password_hash('admin123', PASSWORD_DEFAULT); ?>` di PHP untuk mendapatkan hash.
   - Masukkan ke tabel `users`.
4. Sesuaikan `config/database.php` jika diperlukan (DB_USER, DB_PASS, DB_HOST).
5. Buka aplikasi di browser: http://localhost/sistem-kas-katar/

Fitur yang sudah diimplementasikan:
- Koneksi PDO ke MySQL (`config/database.php`)
- Login/Logout sederhana (`auth/login.php`, `auth/logout.php`)
- Dashboard ringkasan (total masuk/keluar/saldo)
- CRUD transaksi (tambah, edit, hapus)
- Laporan per tanggal dan export CSV (bisa dibuka di Excel)
- Tampilan sederhana dengan Bootstrap 5

Catatan keamanan & pengembangan lebih lanjut:
- Tambahkan validasi server-side lebih lengkap (sudah ada validasi dasar untuk jumlah dan tanggal).
- CSRF token sudah ditambahkan untuk form penting (login/tambah/edit/hapus).
- Untuk export PDF, integrasikan library seperti Dompdf.

Seed & testing cepat:
1. Buat database dan tabel via `database/init.sql`.
2. Jalankan seed script untuk membuat user admin default dan data contoh:
   ```powershell
   php database/seed_admin.php
   ```
   (user: admin, password: admin123 — ubah segera setelah login)
3. Buka aplikasi di browser: http://localhost/sistem-kas-katar/ dan login.

Catatan: jangan gunakan password default di lingkungan produksi. Untuk export PDF otomatis saya bisa bantu menambahkan Dompdf dan composer jika Anda ingin.
# sistem-pengelolaan-kas-katar
