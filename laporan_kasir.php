<?php
include "includes/auth.php";
include "config/database.php";

cek_login();
hanya_kasir();

$user_id = (int) ($_SESSION['user_id'] ?? 0);
$tanggal_hari_ini = date('Y-m-d');

$cek_metode = mysqli_query($conn, "SHOW COLUMNS FROM transaksi LIKE 'metode_pembayaran'");
$kolom_metode_ada = $cek_metode && mysqli_num_rows($cek_metode) > 0;

$nama_bulan = [
    1 => 'Januari',
    2 => 'Februari',
    3 => 'Maret',
    4 => 'April',
    5 => 'Mei',
    6 => 'Juni',
    7 => 'Juli',
    8 => 'Agustus',
    9 => 'September',
    10 => 'Oktober',
    11 => 'November',
    12 => 'Desember'
];

$tanggal_tampil = date('d') . ' ' . $nama_bulan[(int)date('m')] . ' ' . date('Y');

$query_laporan = mysqli_query($conn, "
    SELECT transaksi.*, users.nama AS nama_kasir
    FROM transaksi
    LEFT JOIN users ON transaksi.user_id = users.id
    WHERE transaksi.user_id = $user_id
    AND DATE(transaksi.tanggal) = '$tanggal_hari_ini'
    ORDER BY transaksi.tanggal DESC
");

$data_transaksi = [];
$total_penjualan = 0;
$total_transaksi = 0;
$total_cash = 0;
$total_qris = 0;
$jumlah_cash = 0;
$jumlah_qris = 0;

if ($query_laporan) {
    while ($row = mysqli_fetch_assoc($query_laporan)) {
        $data_transaksi[] = $row;

        $total = (int) ($row['total'] ?? 0);
        $total_penjualan += $total;
        $total_transaksi++;

        $metode = 'cash';

        if ($kolom_metode_ada && !empty($row['metode_pembayaran'])) {
            $metode = strtolower($row['metode_pembayaran']);
        }

        if ($metode === 'qris') {
            $total_qris += $total;
            $jumlah_qris++;
        } else {
            $total_cash += $total;
            $jumlah_cash++;
        }
    }
}

$rata_transaksi = $total_transaksi > 0 ? $total_penjualan / $total_transaksi : 0;

$query_item = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COALESCE(SUM(detail_transaksi.jumlah), 0) AS total_item
    FROM detail_transaksi
    INNER JOIN transaksi ON detail_transaksi.transaksi_id = transaksi.id
    WHERE transaksi.user_id = $user_id
    AND DATE(transaksi.tanggal) = '$tanggal_hari_ini'
"));

$total_item_terjual = (int) ($query_item['total_item'] ?? 0);

$query_produk = mysqli_query($conn, "
    SELECT 
        barang.nama_barang,
        COALESCE(SUM(detail_transaksi.jumlah), 0) AS jumlah_terjual,
        COALESCE(SUM(detail_transaksi.subtotal), 0) AS total_produk
    FROM detail_transaksi
    INNER JOIN transaksi ON detail_transaksi.transaksi_id = transaksi.id
    LEFT JOIN barang ON detail_transaksi.barang_id = barang.id
    WHERE transaksi.user_id = $user_id
    AND DATE(transaksi.tanggal) = '$tanggal_hari_ini'
    GROUP BY detail_transaksi.barang_id, barang.nama_barang
    ORDER BY jumlah_terjual DESC, total_produk DESC
    LIMIT 5
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Hari Ini - Kasirku</title>
    <link rel="stylesheet" href="assets/css/style.css?v=30">

    <style>
        .lk-page {
            padding-bottom: 40px;
        }

        .lk-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
            margin-bottom: 24px;
        }

        .lk-header h1 {
            margin: 0 0 8px;
            color: #0f172a;
            font-size: 34px;
            line-height: 1.2;
            letter-spacing: -0.7px;
        }

        .lk-header p {
            margin: 0;
            color: #64748b;
            font-size: 16px;
            line-height: 1.55;
        }

        .lk-date-badge {
            min-width: 220px;
            padding: 16px 18px;
            border-radius: 20px;
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            color: #ffffff;
            box-shadow: 0 16px 32px rgba(37, 99, 235, 0.24);
            text-align: right;
        }

        .lk-date-badge span {
            display: block;
            margin-bottom: 4px;
            font-size: 13px;
            opacity: 0.88;
            font-weight: 700;
        }

        .lk-date-badge strong {
            display: block;
            font-size: 17px;
            line-height: 1.35;
        }

        .lk-alert {
            margin-bottom: 24px;
            padding: 18px 20px;
            border-radius: 20px;
            background: #ffffff;
            border: 1px solid #dbeafe;
            box-shadow: 0 10px 26px rgba(15, 23, 42, 0.04);
            color: #475569;
            line-height: 1.55;
        }

        .lk-alert strong {
            color: #1d4ed8;
        }

        .lk-summary-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 24px;
        }

        .lk-card {
            position: relative;
            overflow: hidden;
            padding: 22px;
            border-radius: 24px;
            background: #ffffff;
            border: 1px solid #e5ecf6;
            box-shadow: 0 14px 34px rgba(15, 23, 42, 0.06);
        }

        .lk-card::after {
            content: "";
            position: absolute;
            right: -32px;
            top: -32px;
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: rgba(37, 99, 235, 0.08);
        }

        .lk-card span {
            display: block;
            margin-bottom: 12px;
            color: #64748b;
            font-size: 14px;
            font-weight: 800;
        }

        .lk-card h3 {
            margin: 0 0 8px;
            color: #0f172a;
            font-size: 28px;
            line-height: 1.2;
            letter-spacing: -0.4px;
        }

        .lk-card p {
            margin: 0;
            color: #94a3b8;
            font-size: 13px;
            line-height: 1.45;
        }

        .lk-card.primary {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            color: #ffffff;
            border-color: transparent;
        }

        .lk-card.primary::after {
            background: rgba(255, 255, 255, 0.12);
        }

        .lk-card.primary span,
        .lk-card.primary p,
        .lk-card.primary h3 {
            color: #ffffff;
        }

        .lk-card.primary p {
            opacity: 0.86;
        }

        .lk-content-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.35fr) 360px;
            gap: 24px;
            align-items: start;
        }

        .lk-panel {
            background: #ffffff;
            border: 1px solid #e5ecf6;
            border-radius: 26px;
            box-shadow: 0 14px 36px rgba(15, 23, 42, 0.06);
            overflow: hidden;
        }

        .lk-panel-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 18px;
            padding: 24px 26px;
            border-bottom: 1px solid #edf2f7;
            background:
                radial-gradient(circle at 92% 8%, rgba(59, 130, 246, 0.10), transparent 26%),
                linear-gradient(135deg, #ffffff 0%, #f8fbff 100%);
        }

        .lk-panel-head h2 {
            margin: 0 0 6px;
            color: #0f172a;
            font-size: 22px;
            line-height: 1.25;
        }

        .lk-panel-head p {
            margin: 0;
            color: #64748b;
            font-size: 14px;
            line-height: 1.5;
        }

        .lk-print-btn {
            min-height: 44px;
            padding: 0 18px;
            border: 1px solid #d8e3f3;
            border-radius: 14px;
            background: #ffffff;
            color: #2563eb;
            font-size: 14px;
            font-weight: 900;
            cursor: pointer;
            white-space: nowrap;
        }

        .lk-print-btn:hover {
            background: #eef5ff;
        }

        .lk-table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        .lk-table {
            width: 100%;
            border-collapse: collapse;
            background: #ffffff;
        }

        .lk-table th {
            padding: 16px;
            background: #f8fbff;
            color: #475569;
            font-size: 13px;
            text-align: left;
            border-bottom: 1px solid #edf2f7;
            white-space: nowrap;
        }

        .lk-table td {
            padding: 16px;
            color: #0f172a;
            font-size: 14px;
            border-bottom: 1px solid #edf2f7;
            vertical-align: top;
        }

        .lk-table tr:hover td {
            background: #f8fbff;
        }

        .lk-code {
            color: #1d4ed8;
            font-weight: 900;
        }

        .lk-money {
            font-weight: 900;
            white-space: nowrap;
        }

        .lk-method {
            display: inline-flex;
            align-items: center;
            min-height: 30px;
            padding: 6px 11px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 900;
        }

        .lk-method.cash {
            background: #ecfdf5;
            color: #16a34a;
        }

        .lk-method.qris {
            background: #eef5ff;
            color: #2563eb;
        }

        .lk-side-body {
            padding: 22px;
        }

        .lk-payment-box {
            display: grid;
            gap: 14px;
            margin-bottom: 20px;
        }

        .lk-payment-item {
            padding: 18px;
            border-radius: 20px;
            border: 1px solid #e5ecf6;
            background: #f8fbff;
        }

        .lk-payment-item span {
            display: block;
            margin-bottom: 8px;
            color: #64748b;
            font-size: 13px;
            font-weight: 800;
        }

        .lk-payment-item strong {
            display: block;
            color: #0f172a;
            font-size: 22px;
            line-height: 1.25;
        }

        .lk-payment-item small {
            display: block;
            margin-top: 5px;
            color: #94a3b8;
            font-size: 12px;
        }

        .lk-product-list {
            display: grid;
            gap: 12px;
        }

        .lk-product-item {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 12px;
            align-items: center;
            padding: 14px;
            border: 1px solid #e5ecf6;
            border-radius: 18px;
            background: #ffffff;
        }

        .lk-product-item h4 {
            margin: 0 0 5px;
            color: #0f172a;
            font-size: 14px;
            line-height: 1.35;
        }

        .lk-product-item p {
            margin: 0;
            color: #64748b;
            font-size: 12px;
        }

        .lk-product-qty {
            min-width: 46px;
            min-height: 38px;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            border-radius: 14px;
            background: #eef5ff;
            color: #2563eb;
            font-size: 15px;
            font-weight: 900;
        }

        .lk-empty {
            padding: 34px 24px;
            text-align: center;
            color: #64748b;
            line-height: 1.55;
        }

        .lk-empty strong {
            display: block;
            margin-bottom: 8px;
            color: #0f172a;
            font-size: 18px;
        }

        @media (max-width: 1180px) {
            .lk-summary-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .lk-content-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 720px) {
            .lk-header {
                display: block;
            }

            .lk-date-badge {
                margin-top: 16px;
                text-align: left;
            }

            .lk-summary-grid {
                grid-template-columns: 1fr;
            }

            .lk-panel-head {
                display: block;
            }

            .lk-print-btn {
                margin-top: 14px;
                width: 100%;
            }
        }

        @media print {
            .sidebar,
            .topbar,
            .lk-print-btn,
            .no-print {
                display: none !important;
            }

            .main-content {
                margin-left: 0 !important;
                padding: 0 !important;
            }

            body {
                background: #ffffff !important;
            }

            .lk-card,
            .lk-panel,
            .lk-alert {
                box-shadow: none !important;
            }
        }
    </style>
</head>

<body>
<?php include "includes/sidebar.php"; ?>

<div class="main-content">
    <?php include "includes/header.php"; ?>

    <div class="lk-page">
        <div class="lk-header">
            <div>
                <h1>Laporan Penjualan Hari Ini</h1>
                <p>
                    Ringkasan transaksi harian khusus kasir yang sedang login.
                    Laporan ini tidak menampilkan transaksi hari lain.
                </p>
            </div>

            <div class="lk-date-badge">
                <span>Tanggal laporan</span>
                <strong><?= htmlspecialchars($tanggal_tampil); ?></strong>
            </div>
        </div>

        <div class="lk-alert">
            <strong>Akses kasir dibatasi.</strong>
            Halaman ini hanya menampilkan transaksi milik <?= htmlspecialchars($_SESSION['nama'] ?? 'kasir'); ?>
            untuk tanggal hari ini.
        </div>

        <div class="lk-summary-grid">
            <div class="lk-card primary">
                <span>Total Penjualan</span>
                <h3>Rp <?= number_format($total_penjualan, 0, ',', '.'); ?></h3>
                <p>Akumulasi transaksi hari ini.</p>
            </div>

            <div class="lk-card">
                <span>Total Transaksi</span>
                <h3><?= number_format($total_transaksi, 0, ',', '.'); ?></h3>
                <p>Jumlah transaksi yang dibuat hari ini.</p>
            </div>

            <div class="lk-card">
                <span>Item Terjual</span>
                <h3><?= number_format($total_item_terjual, 0, ',', '.'); ?></h3>
                <p>Total kuantitas produk yang terjual.</p>
            </div>

            <div class="lk-card">
                <span>Rata-rata Transaksi</span>
                <h3>Rp <?= number_format($rata_transaksi, 0, ',', '.'); ?></h3>
                <p>Rata-rata nilai per transaksi.</p>
            </div>
        </div>

        <div class="lk-content-grid">
            <section class="lk-panel">
                <div class="lk-panel-head">
                    <div>
                        <h2>Detail Transaksi Hari Ini</h2>
                        <p>Daftar transaksi yang dibuat oleh kasir pada tanggal berjalan.</p>
                    </div>

                    <button type="button" class="lk-print-btn" onclick="window.print()">
                        Cetak Laporan
                    </button>
                </div>

                <div class="lk-table-wrap">
                    <table class="lk-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode Transaksi</th>
                                <th>Total</th>
                                <th>Bayar</th>
                                <th>Kembalian</th>
                                <th>Metode</th>
                                <th>Jam</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($data_transaksi) > 0) : ?>
                                <?php $no = 1; foreach ($data_transaksi as $row) : ?>
                                    <?php
                                    $metode = 'cash';

                                    if ($kolom_metode_ada && !empty($row['metode_pembayaran'])) {
                                        $metode = strtolower($row['metode_pembayaran']);
                                    }

                                    $metode_class = $metode === 'qris' ? 'qris' : 'cash';
                                    $metode_label = strtoupper($metode_class);
                                    ?>
                                    <tr>
                                        <td><?= $no++; ?></td>
                                        <td>
                                            <span class="lk-code">
                                                <?= htmlspecialchars($row['kode_transaksi'] ?? '-'); ?>
                                            </span>
                                        </td>
                                        <td class="lk-money">
                                            Rp <?= number_format((int)($row['total'] ?? 0), 0, ',', '.'); ?>
                                        </td>
                                        <td class="lk-money">
                                            Rp <?= number_format((int)($row['bayar'] ?? 0), 0, ',', '.'); ?>
                                        </td>
                                        <td class="lk-money">
                                            Rp <?= number_format((int)($row['kembalian'] ?? 0), 0, ',', '.'); ?>
                                        </td>
                                        <td>
                                            <span class="lk-method <?= $metode_class; ?>">
                                                <?= $metode_label; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?= !empty($row['tanggal']) ? date('H:i', strtotime($row['tanggal'])) : '-'; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else : ?>
                                <tr>
                                    <td colspan="7">
                                        <div class="lk-empty">
                                            <strong>Belum ada transaksi hari ini.</strong>
                                            Setelah kasir menyimpan transaksi, datanya akan muncul di tabel ini.
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <aside class="lk-panel">
                <div class="lk-panel-head">
                    <div>
                        <h2>Ringkasan Tambahan</h2>
                        <p>Komposisi pembayaran dan produk paling banyak terjual.</p>
                    </div>
                </div>

                <div class="lk-side-body">
                    <div class="lk-payment-box">
                        <div class="lk-payment-item">
                            <span>Pembayaran Cash</span>
                            <strong>Rp <?= number_format($total_cash, 0, ',', '.'); ?></strong>
                            <small><?= number_format($jumlah_cash, 0, ',', '.'); ?> transaksi</small>
                        </div>

                        <div class="lk-payment-item">
                            <span>Pembayaran QRIS</span>
                            <strong>Rp <?= number_format($total_qris, 0, ',', '.'); ?></strong>
                            <small><?= number_format($jumlah_qris, 0, ',', '.'); ?> transaksi</small>
                        </div>
                    </div>

                    <div class="lk-product-list">
                        <?php if ($query_produk && mysqli_num_rows($query_produk) > 0) : ?>
                            <?php while ($produk = mysqli_fetch_assoc($query_produk)) : ?>
                                <div class="lk-product-item">
                                    <div>
                                        <h4><?= htmlspecialchars($produk['nama_barang'] ?? 'Barang dihapus'); ?></h4>
                                        <p>
                                            Rp <?= number_format((int)($produk['total_produk'] ?? 0), 0, ',', '.'); ?>
                                        </p>
                                    </div>

                                    <div class="lk-product-qty">
                                        <?= number_format((int)($produk['jumlah_terjual'] ?? 0), 0, ',', '.'); ?>x
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        <?php else : ?>
                            <div class="lk-empty">
                                <strong>Belum ada produk terjual.</strong>
                                Produk terlaris hari ini akan muncul di sini.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</div>

</body>
</html>