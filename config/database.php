<?php
/**
 * config/database.php
 *
 * Koneksi ke database MySQL untuk aplikasi "Sistem Kas Katar".
 * Menggunakan PDO, dengan mode error Exception dan atribut yang aman.
 *
 * Cara pakai:
 *   require_once __DIR__ . '/config/database.php';
 *   $pdo = getPDO();
 *
 * Catatan keamanan:
 * - Simpan kredensial (DB_USER/DB_PASS) dengan aman pada environment atau
 *   file konfigurasi yang tidak dapat diakses publik pada produksi.
 * - Selalu gunakan prepared statements untuk query yang melibatkan input user.
 */

// Konfigurasi default (sesuaikan dengan environment XAMPP Anda)
// Jika dijalankan di server produksi, ubah nilai ini sesuai konfigurasi server.
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'db_kas_katar');
define('DB_USER', 'root');
define('DB_PASS', ''); // pada XAMPP default kosong

define('DB_CHARSET', 'utf8mb4');
// Base URL relative ke webroot. Sesuaikan jika proyek tidak berada di /sistem-kas-katar
define('BASE_URL', '/sistem-kas-katar');

/**
 * getPDO
 *
 * Kembalikan instance PDO tunggal (singleton) yang digunakan oleh aplikasi.
 * @return PDO
 */
function getPDO()
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;

    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, // lempar exception pada error
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, // fetch associative array
        PDO::ATTR_EMULATE_PREPARES => false, // gunakan native prepared statements
    ];

    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);

        // Optional: atur timezone connection jika diperlukan
        // $pdo->exec("SET time_zone = '+00:00'");

        return $pdo;
    } catch (PDOException $e) {
        // Jangan tampilkan detail error ke user pada production
        // Untuk development, tampilkan pesan singkat
        error_log('Database connection failed: ' . $e->getMessage());
        // Tampilkan pesan sederhana dan hentikan eksekusi
        die('Koneksi database gagal. Periksa konfigurasi pada config/database.php dan MySQL server Anda.');
    }
}

/**
 * Helper singkat untuk melakukan query dengan exception handling.
 * Contoh penggunaan:
 *   $pdo = getPDO();
 *   $stmt = pdoQuery("SELECT * FROM transaksi WHERE id_transaksi = ?", [$id]);
 *   $row = $stmt->fetch();
 */
function pdoQuery(string $sql, array $params = [])
{
    $pdo = getPDO();
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt;
}

// Akhir file config/database.php
