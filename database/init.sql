-- database/init.sql
-- Skrip inisialisasi untuk database db_kas_katar
CREATE DATABASE IF NOT EXISTS db_kas_katar CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE db_kas_katar;

CREATE TABLE IF NOT EXISTS transaksi (
  id_transaksi INT AUTO_INCREMENT PRIMARY KEY,
  tanggal DATETIME NOT NULL,
  keterangan VARCHAR(255) NOT NULL,
  jenis ENUM('kas_masuk','kas_keluar') NOT NULL,
  jumlah DECIMAL(15,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS users (
  id_user INT AUTO_INCREMENT PRIMARY KEY, 
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tambahkan user admin secara manual setelah menghasilkan hash password.
-- Contoh (jalankan di PHP):
-- <?php echo password_hash('admin123', PASSWORD_DEFAULT); ?>
-- Lalu masukkan hasil hash ke dalam tabel users:
-- INSERT INTO users (username, password) VALUES ('admin', '<HASH_DARI_PHP>');

-- Contoh INSERT user yang sudah di-hash (admin + operator)
-- Passwords:
--   admin  => admin123
--   operator => op123
INSERT INTO users (username, password) VALUES
('admin', '$2y$10$KQPdrqKfbBclEqmuZU/Nh.9t/q7FvZzZEjEF951uRIUJJXnN.zB4K'),
('operator', '$2y$10$xvboKSKni5RUy9WQcFB2.OmP7UDnLNWFRhC5eYsfWQOlJMkkH/Mbq');
