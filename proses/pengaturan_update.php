<?php
include "../includes/auth.php";
include "../config/database.php";
cek_login();
hanya_admin();

$nama_toko    = trim($_POST['nama_toko'] ?? 'KASIRKU');
$alamat_toko  = trim($_POST['alamat_toko'] ?? '-');
$telepon_toko = trim($_POST['telepon_toko'] ?? '-');
$stok_minimum = max(1, (int)($_POST['stok_minimum'] ?? 5));
$pesan_kasir  = trim($_POST['pesan_kasir'] ?? 'Jika ada stok habis, segera laporkan ke admin.');

set_pengaturan('nama_toko', $nama_toko);
set_pengaturan('alamat_toko', $alamat_toko);
set_pengaturan('telepon_toko', $telepon_toko);
set_pengaturan('stok_minimum', $stok_minimum);
set_pengaturan('pesan_kasir', $pesan_kasir);

header("Location: ../pengaturan.php?success=1");
exit;
?>