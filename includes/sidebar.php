<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$currentPage = basename($_SERVER['PHP_SELF']);
$isAdmin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';

$nama_toko_sidebar = function_exists('get_pengaturan')
    ? get_pengaturan('nama_toko', 'KASIRKU')
    : 'KASIRKU';
?>

<div class="sidebar">
    <div class="brand">
        <h2><?= htmlspecialchars($nama_toko_sidebar); ?></h2>
        <span class="role-badge"><?= htmlspecialchars(ucfirst($_SESSION['role'] ?? '-')); ?></span>
    </div>

    <ul class="nav-menu">
        <li>
            <a href="dashboard.php" class="<?= $currentPage == 'dashboard.php' ? 'active' : ''; ?>">
                Dashboard
            </a>
        </li>

        <?php if ($isAdmin) : ?>
            <li>
                <a href="barang.php" class="<?= $currentPage == 'barang.php' || $currentPage == 'barang_edit.php' ? 'active' : ''; ?>">
                    Data Barang
                </a>
            </li>

            <li>
                <a href="stok_habis.php" class="<?= $currentPage == 'stok_habis.php' ? 'active' : ''; ?>">
                    Stok Habis
                </a>
            </li>

            <li>
                <a href="akun.php" class="<?= $currentPage == 'akun.php' || $currentPage == 'register.php' ? 'active' : ''; ?>">
                    Kelola Akun
                </a>
            </li>

            <li>
                <a href="laporan.php" class="<?= $currentPage == 'laporan.php' ? 'active' : ''; ?>">
                    Laporan
                </a>
            </li>

            <li>
                <a href="pengaturan.php" class="<?= $currentPage == 'pengaturan.php' ? 'active' : ''; ?>">
                    Pengaturan Toko
                </a>
            </li>
        <?php else : ?>
            <li>
                <a href="transaksi.php" class="<?= $currentPage == 'transaksi.php' ? 'active' : ''; ?>">
                    Transaksi
                </a>
            </li>

            <li>
                <a href="laporan_kasir.php" class="<?= $currentPage == 'laporan_kasir.php' ? 'active' : ''; ?>">
                    Laporan
                </a>
            </li>

            <li>
                <a href="stok_habis.php" class="<?= $currentPage == 'stok_habis.php' ? 'active' : ''; ?>">
                    Stok Habis
                </a>
            </li>
        <?php endif; ?>

        <li>
            <a href="logout.php" class="logout-link">
                Logout
            </a>
        </li>
    </ul>
</div>