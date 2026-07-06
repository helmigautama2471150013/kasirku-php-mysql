<?php
include "includes/auth.php";
require_once "includes/security.php";
include "config/database.php";
cek_login();
hanya_admin();

$users = mysqli_query($conn, "SELECT * FROM users ORDER BY status = 'aktif' DESC, id ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Akun - Kasirku</title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?= time(); ?>">
</head>
<body>

<?php include "includes/sidebar.php"; ?>

<div class="main-content">
    <?php include "includes/header.php"; ?>

    <div class="page-header">
        <div>
            <h1>Kelola Akun</h1>
            <p>Akun kasir tidak boleh dibuat sendiri. Admin menambahkan akun dari halaman ini.</p>
        </div>
    </div>

    <?php
    $flash = flash_get();
    $flashClass = ($flash && in_array($flash['type'], ['success', 'error', 'info'], true)) ? $flash['type'] : 'info';
    if ($flash):
    ?>
        <div class="alert-<?= $flashClass; ?>-box">
            <?= htmlspecialchars($flash['message']); ?>
        </div>
    <?php endif; ?>

    <div class="account-grid">
        <!-- FORM TAMBAH AKUN -->
        <div class="content-card">
            <div class="section-title">
                <div>
                    <h3>Tambah Akun Baru</h3>
                    <p>Isi data akun yang akan digunakan untuk login ke sistem.</p>
                </div>
            </div>

            <form action="proses/akun_tambah.php" method="POST" class="account-form">
                <?= csrf_field(); ?>
                <div class="form-grid-2">
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" placeholder="Masukkan nama lengkap" required>
                    </div>

                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" placeholder="Masukkan email" required>
                    </div>

                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                    </div>

                    <div class="form-group">
                        <label>Role</label>
                        <select name="role" class="form-control" required>
                            <option value="">Pilih Role</option>
                            <option value="admin">Admin</option>
                            <option value="kasir">Kasir</option>
                        </select>
                    </div>
                </div>

                <div class="form-action">
                    <button type="submit" class="btn-primary">Tambah Akun</button>
                </div>
            </form>
        </div>

        <!-- PANEL INFO -->
        <div class="content-card">
            <div class="section-title">
                <div>
                    <h3>Catatan Role</h3>
                    <p>Pilih role sesuai tugas pengguna agar akses sistem tetap aman.</p>
                </div>
            </div>

            <div class="info-list">
                <div class="info-item">
                    <div class="info-icon admin-icon">A</div>
                    <div>
                        <h4>Admin</h4>
                        <p>Mengelola data barang, laporan, pengaturan toko, stok, dan akun pengguna.</p>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-icon kasir-icon">K</div>
                    <div>
                        <h4>Kasir</h4>
                        <p>Menjalankan transaksi dan melihat informasi stok habis untuk dilaporkan ke admin.</p>
                    </div>
                </div>

                <div class="info-alert">
                    Jangan berikan role <b>admin</b> kepada pengguna yang hanya bertugas sebagai kasir.
                </div>
            </div>
        </div>
    </div>

    <!-- DAFTAR AKUN -->
    <div class="content-card">
        <div class="section-title">
            <div>
                <h3>Daftar Akun</h3>
                <p>Akun yang dinonaktifkan tidak dapat login, tetapi riwayat transaksinya tetap tersimpan.</p>
            </div>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; while ($row = mysqli_fetch_assoc($users)) : ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= htmlspecialchars($row['nama']); ?></td>
                            <td><?= htmlspecialchars($row['email']); ?></td>
                            <td>
                                <?php if ($row['role'] == 'admin') : ?>
                                    <span class="badge-role badge-admin">Admin</span>
                                <?php else : ?>
                                    <span class="badge-role badge-kasir">Kasir</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if (($row['status'] ?? 'aktif') === 'aktif') : ?>
                                    <span class="badge-status status-active">Aktif</span>
                                <?php else : ?>
                                    <span class="badge-status status-inactive">Nonaktif</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ((int)$row['id'] === (int)$_SESSION['user_id']) : ?>
                                    <span class="btn-disabled">Akun digunakan</span>
                                <?php elseif (($row['status'] ?? 'aktif') === 'aktif') : ?>
                                    <form action="proses/user_hapus.php" method="POST" class="inline-action-form" onsubmit="return confirm('Nonaktifkan akun ini? Riwayat transaksi tidak akan dihapus.')">
                                        <?= csrf_field(); ?>
                                        <input type="hidden" name="id" value="<?= (int)$row['id']; ?>">
                                        <input type="hidden" name="action" value="nonaktif">
                                        <button type="submit" class="btn-delete">Nonaktifkan</button>
                                    </form>
                                <?php else : ?>
                                    <form action="proses/user_hapus.php" method="POST" class="inline-action-form" onsubmit="return confirm('Aktifkan kembali akun ini?')">
                                        <?= csrf_field(); ?>
                                        <input type="hidden" name="id" value="<?= (int)$row['id']; ?>">
                                        <input type="hidden" name="action" value="aktif">
                                        <button type="submit" class="btn-activate">Aktifkan</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>