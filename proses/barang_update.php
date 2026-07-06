<?php
include "../includes/auth.php";
include "../config/database.php";
cek_login();
hanya_admin();

$id = (int)($_POST['id'] ?? 0);
$kode_barang = db_escape($_POST['kode_barang'] ?? '');
$nama_barang = db_escape($_POST['nama_barang'] ?? '');
$kategori = db_escape($_POST['kategori'] ?? '');
$deskripsi = db_escape($_POST['deskripsi'] ?? '');
$harga = (int)($_POST['harga'] ?? 0);
$stok = (int)($_POST['stok'] ?? 0);
$gambar_lama = db_escape($_POST['gambar_lama'] ?? '');

$cek = mysqli_query($conn, "SELECT * FROM barang WHERE kode_barang='$kode_barang' AND id != '$id'");

if (mysqli_num_rows($cek) > 0) {
    echo "<script>
        alert('Kode barang sudah digunakan oleh barang lain!');
        window.location='../barang_edit.php?id=$id';
    </script>";
    exit;
}

$gambar_final = $gambar_lama;

if (!empty($_FILES['gambar']['name'])) {
    $nama_file = $_FILES['gambar']['name'];
    $tmp_file = $_FILES['gambar']['tmp_name'];

    $ekstensi = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));
    $ekstensi_diizinkan = ['jpg', 'jpeg', 'png', 'webp'];

    if (in_array($ekstensi, $ekstensi_diizinkan)) {
        $nama_gambar_baru = uniqid('produk_') . '.' . $ekstensi;
        $folder_tujuan = "../assets/img/produk/" . $nama_gambar_baru;

        if (move_uploaded_file($tmp_file, $folder_tujuan)) {
            $gambar_final = $nama_gambar_baru;

            if (!empty($gambar_lama) && file_exists("../assets/img/produk/" . $gambar_lama)) {
                unlink("../assets/img/produk/" . $gambar_lama);
            }
        }
    }
}

$query = mysqli_query($conn, "UPDATE barang SET
    kode_barang = '$kode_barang',
    nama_barang = '$nama_barang',
    kategori = '$kategori',
    deskripsi = '$deskripsi',
    gambar = '$gambar_final',
    harga = '$harga',
    stok = '$stok'
    WHERE id = '$id' AND status = 'aktif'
");

if ($query) {
    echo "<script>
        alert('Data barang berhasil diupdate!');
        window.location='../barang.php';
    </script>";
} else {
    echo "<script>
        alert('Data barang gagal diupdate!');
        window.location='../barang_edit.php?id=$id';
    </script>";
}
?>
