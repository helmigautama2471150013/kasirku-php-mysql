<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "kasirku";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");

function db_escape($value) {
    global $conn;
    return mysqli_real_escape_string($conn, trim((string)$value));
}

function ensure_column_exists($table, $column, $definition) {
    global $conn;
    $table = mysqli_real_escape_string($conn, $table);
    $column = mysqli_real_escape_string($conn, $column);

    $cek_tabel = mysqli_query($conn, "SHOW TABLES LIKE '$table'");
    if (!$cek_tabel || mysqli_num_rows($cek_tabel) === 0) {
        return false;
    }

    $cek = mysqli_query($conn, "SHOW COLUMNS FROM `$table` LIKE '$column'");

    if ($cek && mysqli_num_rows($cek) === 0) {
        return mysqli_query($conn, "ALTER TABLE `$table` ADD COLUMN $definition");
    }

    return true;
}

function get_pengaturan($nama, $default = '') {
    global $conn;
    $nama = mysqli_real_escape_string($conn, $nama);
    $query = mysqli_query($conn, "SELECT nilai FROM pengaturan WHERE nama='$nama' LIMIT 1");

    if ($query && mysqli_num_rows($query) > 0) {
        $data = mysqli_fetch_assoc($query);
        return $data['nilai'];
    }

    return $default;
}

function set_pengaturan($nama, $nilai) {
    global $conn;
    $nama = mysqli_real_escape_string($conn, $nama);
    $nilai = mysqli_real_escape_string($conn, $nilai);

    return mysqli_query($conn, "
        INSERT INTO pengaturan (nama, nilai)
        VALUES ('$nama', '$nilai')
        ON DUPLICATE KEY UPDATE nilai='$nilai'
    ");
}

// Penyesuaian struktur database otomatis agar project lama tetap bisa dipakai.
ensure_column_exists('users', 'status', "`status` ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif' AFTER `role`");
ensure_column_exists('barang', 'deskripsi', "`deskripsi` TEXT NULL AFTER `kategori`");
ensure_column_exists('transaksi', 'metode_pembayaran', "`metode_pembayaran` VARCHAR(20) NOT NULL DEFAULT 'cash' AFTER `kembalian`");

mysqli_query($conn, "
    CREATE TABLE IF NOT EXISTS password_reset_tokens (
        id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        token_hash CHAR(64) NOT NULL UNIQUE,
        expires_at DATETIME NOT NULL,
        used_at DATETIME NULL,
        created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_password_reset_user (user_id),
        INDEX idx_password_reset_expiry (expires_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
");

mysqli_query($conn, "
    CREATE TABLE IF NOT EXISTS pengaturan (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nama VARCHAR(100) NOT NULL UNIQUE,
        nilai TEXT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
");

$default_pengaturan = [
    'nama_toko' => 'KASIRKU',
    'alamat_toko' => '-',
    'telepon_toko' => '-',
    'stok_minimum' => '5',
    'pesan_kasir' => 'Jika ada stok habis, segera laporkan ke admin.'
];

foreach ($default_pengaturan as $nama => $nilai) {
    $nama_safe = mysqli_real_escape_string($conn, $nama);
    $cek = mysqli_query($conn, "SELECT id FROM pengaturan WHERE nama='$nama_safe' LIMIT 1");

    if ($cek && mysqli_num_rows($cek) === 0) {
        set_pengaturan($nama, $nilai);
    }
}
?>
