<?php
include "includes/auth.php";
include "config/database.php";

cek_login();

$isAdmin = $_SESSION['role'] === 'admin';

$stok_minimum = function_exists('get_pengaturan') ? (int)get_pengaturan('stok_minimum', 5) : 5;
if ($stok_minimum < 1) {
    $stok_minimum = 5;
}

$pesan_kasir = function_exists('get_pengaturan')
    ? get_pengaturan('pesan_kasir', 'Jika ada stok habis, harap segera laporkan ke admin.')
    : 'Jika ada stok habis, harap segera laporkan ke admin.';

$total_penjualan_data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(total), 0) AS total FROM transaksi"));
$total_penjualan = (int)($total_penjualan_data['total'] ?? 0);

$total_transaksi_data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM transaksi"));
$total_transaksi = (int)($total_transaksi_data['total'] ?? 0);

$total_barang_data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM barang WHERE status='aktif'"));
$total_barang = (int)($total_barang_data['total'] ?? 0);

$stok_habis_data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM barang WHERE status='aktif' AND stok <= 0"));
$stok_habis = (int)($stok_habis_data['total'] ?? 0);

$stok_menipis_data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM barang WHERE status='aktif' AND stok > 0 AND stok <= $stok_minimum"));
$stok_menipis = (int)($stok_menipis_data['total'] ?? 0);

$barang_perlu_dicek = mysqli_query($conn, "
    SELECT *
    FROM barang
    WHERE status = 'aktif'
      AND stok <= $stok_minimum
    ORDER BY stok ASC, nama_barang ASC
    LIMIT 8
");

$grafik_query = mysqli_query($conn, "
    SELECT * FROM (
        SELECT DATE(tanggal) AS tanggal, SUM(total) AS total
        FROM transaksi
        GROUP BY DATE(tanggal)
        ORDER BY DATE(tanggal) DESC
        LIMIT 7
    ) AS data_grafik
    ORDER BY tanggal ASC
");

$label_tanggal = [];
$data_penjualan = [];

while ($row = mysqli_fetch_assoc($grafik_query)) {
    $label_tanggal[] = date('d M', strtotime($row['tanggal']));
    $data_penjualan[] = (int)$row['total'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Kasirku</title>
    <link rel="stylesheet" href="assets/css/style.css?v=70">

    <style>
        .dash-page {
            padding-bottom: 40px;
        }

        .dash-header {
            margin-bottom: 22px;
        }

        .dash-header h1 {
            margin: 0 0 8px;
            color: #0f172a;
            font-size: 36px;
            line-height: 1.2;
        }

        .dash-header p {
            margin: 0;
            color: #64748b;
            font-size: 16px;
            line-height: 1.5;
        }

        .dash-message {
            margin-bottom: 20px;
            padding: 16px 18px;
            border-radius: 16px;
            background: #eef5ff;
            border: 1px solid #bfdbfe;
            color: #1d4ed8;
            font-weight: 800;
            line-height: 1.5;
        }

        .dash-card-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 22px;
        }

        .dash-card {
            display: block;
            padding: 20px;
            border-radius: 20px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            text-decoration: none;
            color: #0f172a;
        }

        .dash-card:hover {
            background: #f8fbff;
        }

        .dash-card span {
            display: block;
            margin-bottom: 10px;
            color: #64748b;
            font-size: 14px;
            font-weight: 800;
        }

        .dash-card h3 {
            margin: 0 0 8px;
            font-size: 28px;
            line-height: 1.2;
            color: #0f172a;
        }

        .dash-card small {
            color: #64748b;
            font-weight: 600;
        }

        .dash-card.blue {
            background: #2563eb;
            border-color: #2563eb;
            color: #ffffff;
        }

        .dash-card.blue span,
        .dash-card.blue h3,
        .dash-card.blue small {
            color: #ffffff;
        }

        .dash-card.red h3 {
            color: #dc2626;
        }

        .dash-card.orange h3 {
            color: #ea580c;
        }

        .dash-content-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            gap: 20px;
        }

        .dash-panel {
            overflow: hidden;
            border-radius: 22px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
        }

        .dash-panel-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            padding: 18px 20px;
            border-bottom: 1px solid #e2e8f0;
            background: #f8fafc;
        }

        .dash-panel-head h2 {
            margin: 0 0 5px;
            color: #0f172a;
            font-size: 22px;
        }

        .dash-panel-head p {
            margin: 0;
            color: #64748b;
            font-size: 14px;
        }

        .dash-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 40px;
            padding: 0 14px;
            border-radius: 12px;
            background: #eef5ff;
            color: #2563eb;
            text-decoration: none;
            font-size: 14px;
            font-weight: 800;
            white-space: nowrap;
        }

        .dash-table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        .dash-table {
            width: 100%;
            min-width: 780px;
            border-collapse: collapse;
        }

        .dash-table th {
            padding: 14px 16px;
            background: #f8fafc;
            color: #475569;
            font-size: 13px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }

        .dash-table td {
            padding: 15px 16px;
            color: #0f172a;
            font-size: 14px;
            border-bottom: 1px solid #edf2f7;
            vertical-align: middle;
        }

        .dash-table tr:hover td {
            background: #f9fbff;
        }

        .dash-category {
            display: inline-flex;
            padding: 6px 10px;
            border-radius: 999px;
            background: #eef5ff;
            color: #2563eb;
            font-size: 12px;
            font-weight: 800;
        }

        .dash-product {
            font-weight: 800;
        }

        .dash-stock {
            font-size: 18px;
            font-weight: 900;
        }

        .dash-stock.habis {
            color: #dc2626;
        }

        .dash-stock.menipis {
            color: #ea580c;
        }

        .dash-status {
            display: inline-flex;
            padding: 7px 11px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 900;
        }

        .dash-status.habis {
            background: #fef2f2;
            color: #dc2626;
        }

        .dash-status.menipis {
            background: #fff7ed;
            color: #ea580c;
        }

        .dash-empty {
            padding: 34px 20px;
            text-align: center;
            color: #64748b;
            line-height: 1.5;
        }

        .dash-empty strong {
            display: block;
            margin-bottom: 8px;
            color: #0f172a;
            font-size: 20px;
        }

        .chart-box {
            height: 300px;
            padding: 18px;
        }

        @media (max-width: 1100px) {
            .dash-card-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 680px) {
            .dash-card-grid {
                grid-template-columns: 1fr;
            }

            .dash-panel-head {
                display: block;
            }

            .dash-btn {
                margin-top: 12px;
                width: 100%;
            }
        }
    </style>
</head>

<body>

<?php include "includes/sidebar.php"; ?>

<div class="main-content">
    <?php include "includes/header.php"; ?>

    <div class="dash-page">
        <div class="dash-header">
            <h1>Dashboard</h1>
            <p>
                Ringkasan informasi penting sistem kasir, terutama kondisi stok barang.
            </p>
        </div>

        <?php if (!$isAdmin) : ?>
            <div class="dash-message">
                <?= nl2br(htmlspecialchars($pesan_kasir)); ?>
            </div>
        <?php endif; ?>

        <?php if ($isAdmin) : ?>
            <div class="dash-card-grid">
                <a href="laporan.php" class="dash-card blue">
                    <span>Total Penjualan</span>
                    <h3>Rp <?= number_format($total_penjualan, 0, ',', '.'); ?></h3>
                    <small>Lihat laporan penjualan</small>
                </a>

                <a href="laporan.php" class="dash-card">
                    <span>Total Transaksi</span>
                    <h3><?= number_format($total_transaksi, 0, ',', '.'); ?></h3>
                    <small>Jumlah transaksi tercatat</small>
                </a>

                <a href="barang.php" class="dash-card">
                    <span>Total Barang</span>
                    <h3><?= number_format($total_barang, 0, ',', '.'); ?></h3>
                    <small>Kelola data barang</small>
                </a>

                <a href="stok_habis.php" class="dash-card red">
                    <span>Stok Habis</span>
                    <h3><?= number_format($stok_habis, 0, ',', '.'); ?></h3>
                    <small>Barang perlu segera diisi ulang</small>
                </a>
            </div>

            <div class="dash-content-grid">
                <div class="dash-panel">
                    <div class="dash-panel-head">
                        <div>
                            <h2>Grafik Penjualan</h2>
                            <p>Ringkasan penjualan 7 hari terakhir.</p>
                        </div>
                    </div>

                    <div class="chart-box">
                        <canvas id="grafikPenjualan"></canvas>
                    </div>
                </div>
        <?php else : ?>
            <div class="dash-card-grid">
                <a href="stok_habis.php" class="dash-card red">
                    <span>Stok Habis</span>
                    <h3><?= number_format($stok_habis, 0, ',', '.'); ?> Barang</h3>
                    <small>Barang wajib dilaporkan ke admin</small>
                </a>

                <a href="stok_habis.php" class="dash-card orange">
                    <span>Stok Menipis</span>
                    <h3><?= number_format($stok_menipis, 0, ',', '.'); ?> Barang</h3>
                    <small>Barang sudah di bawah batas minimum</small>
                </a>

                <a href="transaksi.php" class="dash-card blue">
                    <span>Menu Kasir</span>
                    <h3>Transaksi</h3>
                    <small>Buka halaman transaksi penjualan</small>
                </a>

                <a href="laporan_kasir.php" class="dash-card">
                    <span>Laporan</span>
                    <h3>Hari Ini</h3>
                    <small>Lihat transaksi kasir hari ini</small>
                </a>
            </div>

            <div class="dash-content-grid">
        <?php endif; ?>

                <div class="dash-panel">
                    <div class="dash-panel-head">
                        <div>
                            <h2>Barang yang Perlu Dicek</h2>
                            <p>
                                Menampilkan stok habis dan stok menipis berdasarkan batas minimum:
                                <?= $stok_minimum; ?>.
                            </p>
                        </div>

                        <a href="stok_habis.php" class="dash-btn">Lihat Semua</a>
                    </div>

                    <?php if (mysqli_num_rows($barang_perlu_dicek) > 0) : ?>
                        <div class="dash-table-wrap">
                            <table class="dash-table">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Kategori</th>
                                        <th>Nama Barang</th>
                                        <th>Stok</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <?php $no = 1; while ($row = mysqli_fetch_assoc($barang_perlu_dicek)) : ?>
                                        <?php
                                        $stok = (int)($row['stok'] ?? 0);
                                        $status_class = $stok <= 0 ? 'habis' : 'menipis';
                                        $status_text = $stok <= 0 ? 'Habis' : 'Menipis';
                                        ?>

                                        <tr>
                                            <td><?= $no++; ?></td>
                                            <td>
                                                <span class="dash-category">
                                                    <?= htmlspecialchars($row['kategori'] ?? '-'); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="dash-product">
                                                    <?= htmlspecialchars($row['nama_barang'] ?? '-'); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="dash-stock <?= $status_class; ?>">
                                                    <?= $stok; ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="dash-status <?= $status_class; ?>">
                                                    <?= $status_text; ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else : ?>
                        <div class="dash-empty">
                            <strong>Semua stok aman.</strong>
                            Tidak ada barang yang habis atau menipis.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
    </div>
</div>

<?php if ($isAdmin) : ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('grafikPenjualan');

if (ctx) {
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?= json_encode($label_tanggal); ?>,
            datasets: [{
                label: 'Penjualan',
                data: <?= json_encode($data_penjualan); ?>,
                borderColor: '#2563eb',
                backgroundColor: 'rgba(37, 99, 235, 0.08)',
                fill: true,
                tension: 0.35,
                borderWidth: 3,
                pointRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + value.toLocaleString('id-ID');
                        }
                    }
                }
            }
        }
    });
}
</script>
<?php endif; ?>

</body>
</html>