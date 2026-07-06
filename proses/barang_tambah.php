<?php
include "../includes/auth.php";
include "../config/database.php";
cek_login();
hanya_admin();

$kode_barang = db_escape($_POST['kode_barang'] ?? '');
$nama_barang = db_escape($_POST['nama_barang'] ?? '');
$kategori = db_escape($_POST['kategori'] ?? '');
$deskripsi = db_escape($_POST['deskripsi'] ?? '');
$harga = (int)($_POST['harga'] ?? 0);
$stok = (int)($_POST['stok'] ?? 0);

$cek = mysqli_query($conn, "SELECT * FROM barang WHERE kode_barang='$kode_barang'");

if (mysqli_num_rows($cek) > 0) {
    echo "<script>
        alert('Kode barang sudah digunakan! Gunakan kode barang lain.');
        window.location='../barang.php';
    </script>";
    exit;
}

$gambar = null;

if (!empty($_FILES['gambar']['name'])) {
    $nama_file = $_FILES['gambar']['name'];
    $tmp_file = $_FILES['gambar']['tmp_name'];

    $ekstensi = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));
    $ekstensi_diizinkan = ['jpg', 'jpeg', 'png', 'webp'];

    if (in_array($ekstensi, $ekstensi_diizinkan)) {
        $nama_gambar_baru = uniqid('produk_') . '.' . $ekstensi;
        $folder_tujuan = "../assets/img/produk/" . $nama_gambar_baru;

        if (move_uploaded_file($tmp_file, $folder_tujuan)) {
            $gambar = $nama_gambar_baru;
        }
    }
}

$query = mysqli_query($conn, "INSERT INTO barang 
(kode_barang, nama_barang, kategori, deskripsi, gambar, harga, stok, status)
VALUES
('$kode_barang', '$nama_barang', '$kategori', '$deskripsi', '$gambar', '$harga', '$stok', 'aktif')");

if ($query) {
    echo "<script>
        alert('Barang berhasil ditambahkan!');
        window.location='../barang.php';
    </script>";
} else {
    echo "<script>
        alert('Barang gagal ditambahkan!');
        window.location='../barang.php';
    </script>";
}
?>
