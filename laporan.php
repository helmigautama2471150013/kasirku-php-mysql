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
        COUNT(*) AS total_transaksi,
        COALESCE(AVG(total), 0) AS rata_transaksi
    FROM transaksi
    $where
"));

$total_penjualan = $summary['total_penjualan'] ?? 0;
$total_transaksi = $summary['total_transaksi'] ?? 0;
$rata_transaksi  = $summary['rata_transaksi'] ?? 0;

$query_export = http_build_query([
    'start_date' => $start_date,
    'end_date'   => $end_date
]);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan - Kasirku</title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?= time(); ?>">
</head>
<body>

<?php include "includes/sidebar.php"; ?>

<div class="main-content">
    <?php include "includes/header.php"; ?>

    <div class="page-header report-header">
        <div>
            <h1>Laporan Penjualan</h1>
            <p>Ringkasan transaksi penjualan yang dapat difilter dan diunduh.</p>
        </div>

        <div class="header-actions no-print">
            <a href="laporan_export_excel.php?<?= $query_export; ?>" class="btn-success">
                Download Excel
            </a>
            <button type="button" onclick="window.print()" class="btn-outline">
                Simpan PDF
            </button>
        </div>
    </div>

    <div class="content-card filter-card no-print">
        <div class="section-title">
            <div>
                <h3>Filter Laporan</h3>
                <p>Pilih rentang tanggal untuk menampilkan laporan yang dibutuhkan.</p>
            </div>
        </div>

        <form method="GET" class="report-filter-form">
            <div class="form-group">
                <label>Dari Tanggal</label>
                <input type="date" name="start_date" class="form-control" value="<?= htmlspecialchars($start_date); ?>">
            </div>

            <div class="form-group">
                <label>Sampai Tanggal</label>
                <input type="date" name="end_date" class="form-control" value="<?= htmlspecialchars($end_date); ?>">
            </div>

            <div class="filter-actions">
                <button type="submit" class="btn-primary">Terapkan Filter</button>
                <a href="laporan.php" class="btn-outline-link">Reset</a>
            </div>
        </form>
    </div>

    <div class="cards report-cards">
        <div class="report-card">
            <span class="card-label">Total Penjualan</span>
            <h3>Rp <?= number_format($total_penjualan, 0, ',', '.'); ?></h3>
            <small>Akumulasi seluruh transaksi</small>
        </div>

        <div class="report-card">
            <span class="card-label">Total Transaksi</span>
            <h3><?= $total_transaksi; ?></h3>
            <small>Jumlah transaksi tercatat</small>
        </div>

        <div class="report-card">
            <span class="card-label">Rata-rata Transaksi</span>
            <h3>Rp <?= number_format($rata_transaksi, 0, ',', '.'); ?></h3>
            <small>Rata-rata nilai per transaksi</small>
        </div>
    </div>

    <div class="content-card">
        <div class="section-title">
            <div>
                <h3>Detail Laporan Penjualan</h3>
                <p>Daftar transaksi berdasarkan filter yang dipilih.</p>
            </div>
        </div>

        <div class="table-wrap">
            <table>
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
                    <?php if (mysqli_num_rows($laporan) > 0) : ?>
                        <?php $no = 1; while ($row = mysqli_fetch_assoc($laporan)) : ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= htmlspecialchars($row['kode_transaksi']); ?></td>
                                <td><?= htmlspecialchars($row['nama'] ?? '-'); ?></td>
                                <td>Rp <?= number_format($row['total'], 0, ',', '.'); ?></td>
                                <td>Rp <?= number_format($row['bayar'], 0, ',', '.'); ?></td>
                                <td>Rp <?= number_format($row['kembalian'], 0, ',', '.'); ?></td>
                                <td><?= strtoupper($row['metode_pembayaran'] ?? 'CASH'); ?></td>
                                <td><?= date('d M Y, H:i', strtotime($row['tanggal'])); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="8">
                                <div class="empty-state">Tidak ada data laporan pada rentang tanggal ini.</div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>