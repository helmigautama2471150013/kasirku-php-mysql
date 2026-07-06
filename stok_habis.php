<?php
include "includes/auth.php";
include "config/database.php";

cek_login();

$isAdmin = is_admin();

$stok_minimum = function_exists('get_pengaturan')
    ? (int) get_pengaturan('stok_minimum', 5)
    : 5;

if ($stok_minimum < 1) {
    $stok_minimum = 5;
}

$query = mysqli_query($conn, "
    SELECT *
    FROM barang
    WHERE status = 'aktif'
      AND stok <= $stok_minimum
    ORDER BY stok ASC, nama_barang ASC
");

$barang_list = [];
$jumlah_habis = 0;
$jumlah_menipis = 0;

while ($row = mysqli_fetch_assoc($query)) {
    $stok = (int) $row['stok'];

    if ($stok <= 0) {
        $jumlah_habis++;
    } else {
        $jumlah_menipis++;
    }

    $barang_list[] = $row;
}

$total_barang = count($barang_list);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Stok Habis - Kasirku</title>
    <link rel="stylesheet" href="assets/css/style.css?v=50">

    <style>
        .stok-page {
            padding-bottom: 40px;
        }

        .stok-header {
            margin-bottom: 22px;
        }

        .stok-header h1 {
            margin: 0 0 8px;
            color: #0f172a;
            font-size: 34px;
            line-height: 1.2;
        }

        .stok-header p {
            margin: 0;
            color: #64748b;
            font-size: 16px;
            line-height: 1.5;
        }

        .stok-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin-bottom: 20px;
            padding: 16px 18px;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            background: #ffffff;
        }

        .stok-info-text {
            color: #334155;
            font-size: 15px;
            line-height: 1.5;
        }

        .stok-info-text strong {
            color: #2563eb;
        }

        .stok-info-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .stok-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 40px;
            padding: 0 15px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            border: 1px solid #d8e3f3;
            background: #ffffff;
            color: #2563eb;
        }

        .stok-btn:hover {
            background: #eef5ff;
        }

        .stok-btn.primary {
            border-color: #2563eb;
            background: #2563eb;
            color: #ffffff;
        }

        .stok-btn.primary:hover {
            background: #1d4ed8;
        }

        .stok-table-card {
            overflow: hidden;
            border-radius: 20px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
        }

        .stok-table-title {
            padding: 18px 20px;
            border-bottom: 1px solid #e2e8f0;
            background: #f8fafc;
        }

        .stok-table-title h2 {
            margin: 0 0 5px;
            color: #0f172a;
            font-size: 21px;
        }

        .stok-table-title p {
            margin: 0;
            color: #64748b;
            font-size: 14px;
        }

        .stok-table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        .stok-table {
            width: 100%;
            min-width: 900px;
            border-collapse: collapse;
        }

        .stok-table th {
            padding: 15px 16px;
            background: #f8fafc;
            color: #475569;
            font-size: 13px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
            white-space: nowrap;
        }

        .stok-table td {
            padding: 16px;
            color: #0f172a;
            font-size: 14px;
            border-bottom: 1px solid #edf2f7;
            vertical-align: middle;
        }

        .stok-table tr:hover td {
            background: #f9fbff;
        }

        .stok-no {
            width: 54px;
            color: #64748b;
            font-weight: 700;
        }

        .stok-img {
            width: 62px;
            height: 62px;
            border-radius: 14px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .stok-img img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            padding: 6px;
        }

        .stok-no-img {
            color: #94a3b8;
            font-size: 11px;
            text-align: center;
            padding: 6px;
        }

        .stok-code {
            color: #2563eb;
            font-weight: 800;
        }

        .stok-category {
            display: inline-flex;
            align-items: center;
            padding: 6px 10px;
            border-radius: 999px;
            background: #eef5ff;
            color: #2563eb;
            font-size: 12px;
            font-weight: 700;
        }

        .stok-name {
            font-weight: 800;
            color: #0f172a;
            line-height: 1.4;
        }

        .stok-desc {
            max-width: 340px;
            color: #475569;
            line-height: 1.45;
        }

        .stok-number {
            font-size: 18px;
            font-weight: 900;
        }

        .stok-number.habis {
            color: #dc2626;
        }

        .stok-number.menipis {
            color: #ea580c;
        }

        .stok-status {
            display: inline-flex;
            align-items: center;
            padding: 7px 11px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 800;
            white-space: nowrap;
        }

        .stok-status.habis {
            background: #fef2f2;
            color: #dc2626;
        }

        .stok-status.menipis {
            background: #fff7ed;
            color: #ea580c;
        }

        .stok-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 36px;
            padding: 0 12px;
            border-radius: 10px;
            background: #eef5ff;
            color: #2563eb;
            font-size: 13px;
            font-weight: 800;
            text-decoration: none;
            white-space: nowrap;
        }

        .stok-action:hover {
            background: #dbeafe;
        }

        .stok-empty {
            padding: 38px 24px;
            text-align: center;
            color: #64748b;
            line-height: 1.5;
        }

        .stok-empty h3 {
            margin: 0 0 8px;
            color: #0f172a;
            font-size: 22px;
        }

        @media (max-width: 760px) {
            .stok-info {
                display: block;
            }

            .stok-info-actions {
                margin-top: 14px;
            }

            .stok-btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<?php include "includes/sidebar.php"; ?>

<div class="main-content">
    <?php include "includes/header.php"; ?>

    <div class="stok-page">
        <div class="stok-header">
            <h1>Stok Habis</h1>
            <p>
                Daftar barang yang stoknya habis atau sudah berada di bawah batas minimum.
            </p>
        </div>

        <div class="stok-info">
            <div class="stok-info-text">
                Ada <strong><?= $jumlah_habis; ?></strong> barang habis dan 
                <strong><?= $jumlah_menipis; ?></strong> barang menipis.
                Batas stok minimum saat ini adalah <strong><?= $stok_minimum; ?></strong>.
            </div>

            <div class="stok-info-actions">
                <?php if ($isAdmin) : ?>
                    <a href="barang.php" class="stok-btn primary">Kelola Barang</a>
                <?php else : ?>
                    <a href="transaksi.php" class="stok-btn primary">Ke Transaksi</a>
                <?php endif; ?>

                <a href="dashboard.php" class="stok-btn">Dashboard</a>
            </div>
        </div>

        <div class="stok-table-card">
            <div class="stok-table-title">
                <h2>Daftar Barang</h2>
                <p>Barang diurutkan dari stok paling kecil agar mudah diprioritaskan.</p>
            </div>

            <?php if ($total_barang > 0) : ?>
                <div class="stok-table-wrap">
                    <table class="stok-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Gambar</th>
                                <th>Kode</th>
                                <th>Kategori</th>
                                <th>Nama Barang</th>
                                <th>Deskripsi</th>
                                <th>Stok</th>
                                <th>Status</th>
                                <?php if ($isAdmin) : ?>
                                    <th>Aksi</th>
                                <?php endif; ?>
                            </tr>
                        </thead>

                        <tbody>
                            <?php $no = 1; foreach ($barang_list as $row) : ?>
                                <?php
                                $stok = (int) ($row['stok'] ?? 0);
                                $status_class = $stok <= 0 ? 'habis' : 'menipis';
                                $status_text = $stok <= 0 ? 'Habis' : 'Menipis';
                                ?>

                                <tr>
                                    <td class="stok-no"><?= $no++; ?></td>

                                    <td>
                                        <div class="stok-img">
                                            <?php if (!empty($row['gambar'])) : ?>
                                                <img src="assets/img/produk/<?= htmlspecialchars($row['gambar']); ?>" alt="Gambar Produk">
                                            <?php else : ?>
                                                <div class="stok-no-img">Tidak ada gambar</div>
                                            <?php endif; ?>
                                        </div>
                                    </td>

                                    <td>
                                        <span class="stok-code">
                                            <?= htmlspecialchars($row['kode_barang'] ?? '-'); ?>
                                        </span>
                                    </td>

                                    <td>
                                        <span class="stok-category">
                                            <?= htmlspecialchars($row['kategori'] ?? '-'); ?>
                                        </span>
                                    </td>

                                    <td>
                                        <div class="stok-name">
                                            <?= htmlspecialchars($row['nama_barang'] ?? '-'); ?>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="stok-desc">
                                            <?= nl2br(htmlspecialchars($row['deskripsi'] ?? '-')); ?>
                                        </div>
                                    </td>

                                    <td>
                                        <span class="stok-number <?= $status_class; ?>">
                                            <?= $stok; ?>
                                        </span>
                                    </td>

                                    <td>
                                        <span class="stok-status <?= $status_class; ?>">
                                            <?= $status_text; ?>
                                        </span>
                                    </td>

                                    <?php if ($isAdmin) : ?>
                                        <td>
                                            <a href="barang_edit.php?id=<?= (int) $row['id']; ?>" class="stok-action">
                                                Update Stok
                                            </a>
                                        </td>
                                    <?php endif; ?>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else : ?>
                <div class="stok-empty">
                    <h3>Semua Stok Aman</h3>
                    <p>Tidak ada barang yang habis atau berada di bawah batas minimum.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

</body>
</html>