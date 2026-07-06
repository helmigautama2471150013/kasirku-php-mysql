<?php
include "includes/auth.php";
include "config/database.php";
cek_login();

$nama_toko    = get_pengaturan('nama_toko', 'KASIRKU');
$alamat_toko  = get_pengaturan('alamat_toko', '-');
$telepon_toko = get_pengaturan('telepon_toko', '-');
$stok_minimum = get_pengaturan('stok_minimum', '5');
$pesan_kasir  = get_pengaturan('pesan_kasir', 'Jika ada stok habis, segera laporkan ke admin.');

$success = isset($_GET['success']) ? $_GET['success'] : '';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pengaturan Toko - Kasirku</title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?= time(); ?>">
</head>
<body>

<?php include "includes/sidebar.php"; ?>

<div class="main-content">
    <?php include "includes/header.php"; ?>

    <div class="page-header">
        <div>
            <h1>Pengaturan Toko</h1>
            <p>Kelola identitas toko, kontrol stok, dan instruksi operasional kasir.</p>
        </div>
    </div>

    <?php if ($success == '1') : ?>
        <div class="alert-success-box">
            Pengaturan toko berhasil disimpan.
        </div>
    <?php endif; ?>

    <?php if (is_admin()) : ?>
        <form action="proses/pengaturan_update.php" method="POST">
            <div class="settings-grid">
                <!-- IDENTITAS TOKO -->
                <div class="content-card">
                    <div class="section-title">
                        <div>
                            <h3>Identitas Toko</h3>
                            <p>Informasi utama toko yang digunakan sebagai data operasional.</p>
                        </div>
                    </div>

                    <div class="settings-form">
                        <div class="form-group">
                            <label>Nama Toko</label>
                            <input type="text" name="nama_toko" class="form-control" value="<?= htmlspecialchars($nama_toko); ?>" placeholder="Masukkan nama toko" required>
                        </div>

                        <div class="form-group">
                            <label>No. Telepon</label>
                            <input type="text" name="telepon_toko" class="form-control" value="<?= htmlspecialchars($telepon_toko); ?>" placeholder="Masukkan nomor telepon" required>
                        </div>

                        <div class="form-group form-group-full">
                            <label>Alamat Toko</label>
                            <textarea name="alamat_toko" class="form-control form-textarea" placeholder="Masukkan alamat toko" required><?= htmlspecialchars($alamat_toko); ?></textarea>
                        </div>
                    </div>
                </div>

                <!-- KONTROL OPERASIONAL -->
                <div class="content-card">
                    <div class="section-title">
                        <div>
                            <h3>Kontrol Operasional</h3>
                            <p>Atur batas stok dan pesan yang ditampilkan untuk kasir.</p>
                        </div>
                    </div>

                    <div class="settings-form">
                        <div class="form-group">
                            <label>Batas Stok Minimum</label>
                            <input type="number" name="stok_minimum" class="form-control" value="<?= htmlspecialchars($stok_minimum); ?>" min="1" required>
                            <small class="helper-text">Barang di bawah angka ini akan dianggap menipis.</small>
                        </div>

                        <div class="form-group form-group-full">
                            <label>Pesan untuk Dashboard Kasir</label>
                            <textarea name="pesan_kasir" class="form-control form-textarea" placeholder="Masukkan pesan untuk kasir" required><?= htmlspecialchars($pesan_kasir); ?></textarea>
                            <small class="helper-text">Contoh: Jika ada stok habis, segera laporkan ke admin.</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="content-card settings-preview-card">
                <div class="section-title">
                    <div>
                        <h3>Ringkasan Pengaturan</h3>
                        <p>Preview singkat pengaturan toko saat ini.</p>
                    </div>
                </div>

                <div class="settings-summary">
                    <div class="summary-item">
                        <span class="summary-label">Nama Toko</span>
                        <strong><?= htmlspecialchars($nama_toko); ?></strong>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">No. Telepon</span>
                        <strong><?= htmlspecialchars($telepon_toko); ?></strong>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Batas Stok Minimum</span>
                        <strong><?= htmlspecialchars($stok_minimum); ?></strong>
                    </div>
                    <div class="summary-item summary-item-full">
                        <span class="summary-label">Alamat Toko</span>
                        <strong><?= nl2br(htmlspecialchars($alamat_toko)); ?></strong>
                    </div>
                    <div class="summary-item summary-item-full">
                        <span class="summary-label">Pesan Kasir</span>
                        <strong><?= nl2br(htmlspecialchars($pesan_kasir)); ?></strong>
                    </div>
                </div>

                <div class="settings-submit-wrap">
                    <button type="submit" class="btn-primary btn-large">Simpan Pengaturan</button>
                </div>
            </div>
        </form>
    <?php else : ?>
        <div class="settings-grid">
            <div class="content-card">
                <div class="section-title">
                    <div>
                        <h3>Informasi Toko</h3>
                        <p>Data toko yang digunakan dalam sistem.</p>
                    </div>
                </div>

                <div class="settings-summary">
                    <div class="summary-item">
                        <span class="summary-label">Nama Toko</span>
                        <strong><?= htmlspecialchars($nama_toko); ?></strong>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">No. Telepon</span>
                        <strong><?= htmlspecialchars($telepon_toko); ?></strong>
                    </div>
                    <div class="summary-item summary-item-full">
                        <span class="summary-label">Alamat Toko</span>
                        <strong><?= nl2br(htmlspecialchars($alamat_toko)); ?></strong>
                    </div>
                </div>
            </div>

            <div class="content-card">
                <div class="section-title">
                    <div>
                        <h3>Instruksi Kasir</h3>
                        <p>Pesan operasional dari admin.</p>
                    </div>
                </div>

                <div class="settings-summary">
                    <div class="summary-item">
                        <span class="summary-label">Batas Stok Minimum</span>
                        <strong><?= htmlspecialchars($stok_minimum); ?></strong>
                    </div>
                    <div class="summary-item summary-item-full">
                        <span class="summary-label">Pesan Dashboard Kasir</span>
                        <strong><?= nl2br(htmlspecialchars($pesan_kasir)); ?></strong>
                    </div>
                </div>

                <div class="alert-info-box">
                    Untuk mengubah pengaturan toko, hubungi admin.
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

</body>
</html>