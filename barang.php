<?php
include "includes/auth.php";
include "config/database.php";
cek_login();
hanya_admin();

$barang = mysqli_query(
    $conn,
    "SELECT *
    FROM barang
    WHERE status='aktif'
    ORDER BY id DESC"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Barang - Kasirku</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include "includes/sidebar.php"; ?>

<div class="main-content">
    <?php include "includes/header.php"; ?>

    <div class="section-title">
        <div>
            <h1>Data Barang</h1>
            <p class="muted">Kelola barang, stok, harga, gambar, dan deskripsi produk.</p>
        </div>
        <a href="stok_habis.php" class="btn-small">Cek Stok Habis</a>
    </div>

    <form action="proses/barang_tambah.php" method="POST" class="form-inline form-barang" enctype="multipart/form-data">
        <input type="text" name="kode_barang" placeholder="Kode Barang" required>
        <input type="text" name="nama_barang" placeholder="Nama Barang" required>
        <input type="text" name="kategori" placeholder="Kategori / Jenis Barang">
        <textarea name="deskripsi" placeholder="Deskripsi, contoh: Vanilla ice, less sugar, cocok untuk minuman dingin"></textarea>
        <input type="file" name="gambar" accept="image/*">
        <input type="number" name="harga" placeholder="Harga" required>
        <input type="number" name="stok" placeholder="Stok" required>
        <button type="submit">Tambah Barang</button>
    </form>

    <table>
        <tr>
            <th>No</th>
            <th>Gambar</th>
            <th>Kode</th>
            <th>Nama Barang</th>
            <th>Kategori</th>
            <th>Deskripsi</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>

        <?php $no = 1; while ($row = mysqli_fetch_assoc($barang)) : ?>
            <tr>
                <td><?= $no++; ?></td>

                <td style="width:80px;">
                    <?php if (!empty($row['gambar'])) : ?>
                        <img 
                            src="assets/img/produk/<?= $row['gambar']; ?>" 
                            alt="Gambar Produk"
                            class="produk-thumb"
                        >
                    <?php else : ?>
                        <span class="muted">Tidak ada</span>
                    <?php endif; ?>
                </td>

                <td><?= htmlspecialchars($row['kode_barang']); ?></td>
                <td><?= htmlspecialchars($row['nama_barang']); ?></td>
                <td><?= htmlspecialchars($row['kategori']); ?></td>
                <td class="desc-cell"><?= nl2br(htmlspecialchars($row['deskripsi'] ?? '-')); ?></td>
                <td>Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
                <td><?= (int)$row['stok']; ?></td>
                <td>
                    <a href="barang_edit.php?id=<?= (int)$row['id']; ?>">Edit</a>
                    <a href="proses/barang_hapus.php?id=<?= (int)$row['id']; ?>" onclick="return confirm('Hapus barang ini?')">Hapus</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</div>

</body>
</html>
