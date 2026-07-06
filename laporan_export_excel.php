<?php
include "includes/auth.php";
include "config/database.php";
cek_login();
hanya_admin();

$start_date = $_GET['start_date'] ?? '';
$end_date   = $_GET['end_date'] ?? '';

$where = "WHERE 1=1";

if (!empty($start_date) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $start_date)) {
    $start_date_safe = mysqli_real_escape_string($conn, $start_date);
    $where .= " AND DATE(transaksi.tanggal) >= '$start_date_safe'";
}

if (!empty($end_date) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $end_date)) {
    $end_date_safe = mysqli_real_escape_string($conn, $end_date);
    $where .= " AND DATE(transaksi.tanggal) <= '$end_date_safe'";
}

$laporan = mysqli_query($conn, "
    SELECT transaksi.*, users.nama 
    FROM transaksi 
    LEFT JOIN users ON transaksi.user_id = users.id
    $where
    ORDER BY transaksi.tanggal DESC
");

$summary = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT 
        COALESCE(SUM(total), 0) AS total_penjualan,
        COUNT(*) AS total_transaksi
    FROM transaksi
    $where
"));

$nama_file = 'laporan_penjualan_' . date('Ymd_His') . '.xls';

header("Content-Type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=\"$nama_file\"");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Export Laporan Penjualan</title>
</head>
<body>
    <h2>Laporan Penjualan</h2>
    <p>Total Penjualan: <strong>Rp <?= number_format($summary['total_penjualan'], 0, ',', '.'); ?></strong></p>
    <p>Total Transaksi: <strong><?= (int)$summary['total_transaksi']; ?></strong></p>

    <?php if (!empty($start_date) || !empty($end_date)) : ?>
        <p>Filter:
            <?= !empty($start_date) ? htmlspecialchars($start_date) : '-'; ?>
            s/d
            <?= !empty($end_date) ? htmlspecialchars($end_date) : '-'; ?>
        </p>
    <?php endif; ?>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Transaksi</th>
                <th>Kasir</th>
                <th>Total</th>
                <th>Bayar</th>
                <th>Kembalian</th>
                <th>Metode</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; while ($row = mysqli_fetch_assoc($laporan)) : ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars($row['kode_transaksi']); ?></td>
                    <td><?= htmlspecialchars($row['nama'] ?? '-'); ?></td>
                    <td><?= $row['total']; ?></td>
                    <td><?= $row['bayar']; ?></td>
                    <td><?= $row['kembalian']; ?></td>
                    <td><?= strtoupper($row['metode_pembayaran'] ?? 'CASH'); ?></td>
                    <td><?= $row['tanggal']; ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>