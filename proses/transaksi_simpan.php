<?php
include "../includes/auth.php";
include "../config/database.php";

cek_login();
hanya_kasir();

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../transaksi.php");
    exit;
}

function kembali_transaksi($pesan)
{
    $pesan = urlencode($pesan);
    header("Location: ../transaksi.php?status=gagal&pesan=$pesan");
    exit;
}

$data_keranjang = json_decode($_POST['data_keranjang'] ?? '', true);

if (!is_array($data_keranjang) || count($data_keranjang) === 0) {
    kembali_transaksi("Keranjang masih kosong.");
}

$metode_pembayaran = strtolower(trim($_POST['metode_pembayaran'] ?? 'cash'));

if (!in_array($metode_pembayaran, ['cash', 'qris'], true)) {
    $metode_pembayaran = 'cash';
}

$bayar_input = (int) ($_POST['bayar'] ?? 0);
$user_id = (int) $_SESSION['user_id'];

try {
    mysqli_begin_transaction($conn);

    $items = [];
    $total = 0;

    foreach ($data_keranjang as $item) {
        $barang_id = (int) ($item['id'] ?? 0);
        $jumlah = (int) ($item['jumlah'] ?? 0);

        if ($barang_id <= 0 || $jumlah <= 0) {
            throw new Exception("Data barang tidak valid.");
        }

        $stmt_barang = mysqli_prepare($conn, "
            SELECT id, nama_barang, harga, stok
            FROM barang
            WHERE id = ?
              AND status = 'aktif'
            LIMIT 1
            FOR UPDATE
        ");

        mysqli_stmt_bind_param($stmt_barang, "i", $barang_id);
        mysqli_stmt_execute($stmt_barang);

        $result_barang = mysqli_stmt_get_result($stmt_barang);
        $barang = mysqli_fetch_assoc($result_barang);

        if (!$barang) {
            throw new Exception("Produk sudah dihapus, dinonaktifkan, atau tidak ditemukan. Muat ulang halaman transaksi.");
        }

        $stok_tersedia = (int) $barang['stok'];
        $harga = (int) $barang['harga'];

        if ($stok_tersedia <= 0) {
            throw new Exception("Stok barang " . $barang['nama_barang'] . " sudah habis.");
        }

        if ($jumlah > $stok_tersedia) {
            throw new Exception("Stok barang " . $barang['nama_barang'] . " tidak mencukupi.");
        }

        $subtotal = $harga * $jumlah;
        $total += $subtotal;

        $items[] = [
            'barang_id' => $barang_id,
            'jumlah' => $jumlah,
            'subtotal' => $subtotal
        ];
    }

    if ($total <= 0) {
        throw new Exception("Total transaksi tidak valid.");
    }

    if ($metode_pembayaran === 'qris') {
        $bayar = $total;
        $kembalian = 0;
    } else {
        $bayar = $bayar_input;

        if ($bayar < $total) {
            throw new Exception("Nominal bayar kurang dari total belanja.");
        }

        $kembalian = $bayar - $total;
    }

    $kode_transaksi = "TRX" . date("YmdHis") . random_int(100, 999);

    $stmt_transaksi = mysqli_prepare($conn, "
        INSERT INTO transaksi (
            kode_transaksi,
            user_id,
            total,
            bayar,
            kembalian,
            metode_pembayaran,
            tanggal
        ) VALUES (?, ?, ?, ?, ?, ?, NOW())
    ");

    mysqli_stmt_bind_param(
        $stmt_transaksi,
        "siiiis",
        $kode_transaksi,
        $user_id,
        $total,
        $bayar,
        $kembalian,
        $metode_pembayaran
    );

    mysqli_stmt_execute($stmt_transaksi);

    $transaksi_id = mysqli_insert_id($conn);

    foreach ($items as $item) {
        $barang_id = (int) $item['barang_id'];
        $jumlah = (int) $item['jumlah'];
        $subtotal = (int) $item['subtotal'];

        $stmt_detail = mysqli_prepare($conn, "
            INSERT INTO detail_transaksi (
                transaksi_id,
                barang_id,
                jumlah,
                subtotal
            ) VALUES (?, ?, ?, ?)
        ");

        mysqli_stmt_bind_param(
            $stmt_detail,
            "iiii",
            $transaksi_id,
            $barang_id,
            $jumlah,
            $subtotal
        );

        mysqli_stmt_execute($stmt_detail);

        $stmt_stok = mysqli_prepare($conn, "
            UPDATE barang
            SET stok = stok - ?
            WHERE id = ?
              AND status = 'aktif'
              AND stok >= ?
        ");

        mysqli_stmt_bind_param(
            $stmt_stok,
            "iii",
            $jumlah,
            $barang_id,
            $jumlah
        );

        mysqli_stmt_execute($stmt_stok);

        if (mysqli_stmt_affected_rows($stmt_stok) <= 0) {
            throw new Exception("Gagal mengurangi stok barang.");
        }
    }

    mysqli_commit($conn);

    header("Location: ../transaksi.php?status=sukses");
    exit;

} catch (Throwable $e) {
    mysqli_rollback($conn);
    kembali_transaksi($e->getMessage());
}