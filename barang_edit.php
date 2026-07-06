<?php
include "includes/auth.php";
include "config/database.php";

cek_login();
hanya_admin();

$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    echo "<script>
        alert('ID barang tidak valid!');
        window.location='barang.php';
    </script>";
    exit;
}

$query = mysqli_query($conn, "SELECT * FROM barang WHERE id = '$id' AND status = 'aktif' LIMIT 1");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "<script>
        alert('Data barang tidak ditemukan!');
        window.location='barang.php';
    </script>";
    exit;
}

$gambar_produk = !empty($data['gambar']) 
    ? "assets/img/produk/" . $data['gambar'] 
    : "";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Barang - Kasirku</title>
    <link rel="stylesheet" href="assets/css/style.css?v=20">

    <style>
        .eb-page {
            padding-bottom: 40px;
        }

        .eb-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
            margin-bottom: 24px;
        }

        .eb-header h1 {
            margin: 0 0 8px;
            color: #0f172a;
            font-size: 34px;
            line-height: 1.2;
            letter-spacing: -0.7px;
        }

        .eb-header p {
            margin: 0;
            color: #64748b;
            font-size: 16px;
            line-height: 1.5;
        }

        .eb-back-top {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 44px;
            padding: 0 18px;
            border: 1px solid #d8e3f3;
            border-radius: 14px;
            background: #ffffff;
            color: #2563eb;
            text-decoration: none;
            font-weight: 800;
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.04);
        }

        .eb-back-top:hover {
            background: #eef5ff;
        }

        .eb-layout {
            display: grid;
            grid-template-columns: minmax(0, 1.45fr) 360px;
            gap: 24px;
            align-items: start;
        }

        .eb-card {
            background: #ffffff;
            border: 1px solid #e5ecf6;
            border-radius: 26px;
            box-shadow: 0 14px 36px rgba(15, 23, 42, 0.06);
            overflow: hidden;
        }

        .eb-card-head {
            padding: 24px 28px;
            border-bottom: 1px solid #edf2f7;
            background:
                radial-gradient(circle at 90% 10%, rgba(59, 130, 246, 0.10), transparent 28%),
                linear-gradient(135deg, #ffffff 0%, #f8fbff 100%);
        }

        .eb-card-head h2 {
            margin: 0 0 6px;
            color: #0f172a;
            font-size: 22px;
            line-height: 1.25;
        }

        .eb-card-head p {
            margin: 0;
            color: #64748b;
            font-size: 14px;
            line-height: 1.5;
        }

        .eb-form {
            padding: 28px;
        }

        .eb-grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .eb-grid-3 {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 18px;
        }

        .eb-field {
            margin-bottom: 18px;
        }

        .eb-field label {
            display: block;
            margin-bottom: 9px;
            color: #1e293b;
            font-size: 14px;
            font-weight: 800;
        }

        .eb-field input,
        .eb-field textarea {
            width: 100%;
            border: 1px solid #d8e3f3;
            border-radius: 15px;
            background: #f8fbff;
            color: #0f172a;
            font-size: 15px;
            outline: none;
            transition: 0.2s ease;
        }

        .eb-field input {
            height: 50px;
            padding: 0 15px;
        }

        .eb-field textarea {
            min-height: 130px;
            padding: 14px 15px;
            resize: vertical;
            line-height: 1.55;
        }

        .eb-field input:focus,
        .eb-field textarea:focus {
            border-color: #2563eb;
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.10);
        }

        .eb-hint {
            margin-top: 7px;
            color: #64748b;
            font-size: 12px;
            line-height: 1.45;
        }

        .eb-money-preview {
            margin-top: 8px;
            display: inline-flex;
            min-height: 34px;
            padding: 7px 12px;
            border-radius: 999px;
            background: #eef5ff;
            color: #1d4ed8;
            font-size: 13px;
            font-weight: 900;
        }

        .eb-actions {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 12px;
            margin-top: 26px;
            padding-top: 22px;
            border-top: 1px solid #edf2f7;
        }

        .eb-btn-primary,
        .eb-btn-secondary {
            min-height: 50px;
            padding: 0 22px;
            border-radius: 15px;
            font-size: 15px;
            font-weight: 900;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .eb-btn-primary {
            border: none;
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
            color: #ffffff;
            box-shadow: 0 14px 28px rgba(37, 99, 235, 0.28);
        }

        .eb-btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 18px 34px rgba(37, 99, 235, 0.34);
        }

        .eb-btn-secondary {
            border: 1px solid #d8e3f3;
            background: #ffffff;
            color: #334155;
        }

        .eb-btn-secondary:hover {
            background: #f8fbff;
        }

        .eb-preview-card {
            position: static;
            top: auto;
        }

        .eb-preview-body {
            padding: 24px;
        }

        .eb-image-box {
            width: 100%;
            min-height: 280px;
            border: 1px solid #e5ecf6;
            border-radius: 24px;
            background:
                radial-gradient(circle at 50% 35%, rgba(59, 130, 246, 0.08), transparent 34%),
                linear-gradient(180deg, #f8fbff 0%, #f1f5f9 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            padding: 20px;
            margin-bottom: 18px;
        }

        .eb-image-box img {
            max-width: 100%;
            max-height: 240px;
            object-fit: contain;
            display: block;
        }

        .eb-no-image {
            width: 100%;
            min-height: 220px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: #64748b;
            font-weight: 800;
            line-height: 1.5;
        }

        .eb-upload-box {
            position: relative;
            border: 1px dashed #93c5fd;
            border-radius: 18px;
            padding: 16px;
            background: #f8fbff;
            text-align: center;
        }

        .eb-upload-box label {
            display: block;
            margin-bottom: 10px;
            color: #0f172a;
            font-size: 14px;
            font-weight: 900;
        }

        .eb-upload-box input[type="file"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #d8e3f3;
            border-radius: 13px;
            background: #ffffff;
            color: #475569;
            font-size: 13px;
        }

        .eb-product-summary {
            margin-top: 18px;
            padding: 18px;
            border-radius: 20px;
            background: #f8fbff;
            border: 1px solid #e5ecf6;
        }

        .eb-summary-label {
            margin: 0 0 6px;
            color: #64748b;
            font-size: 13px;
            font-weight: 700;
        }

        .eb-summary-name {
            margin: 0 0 8px;
            color: #0f172a;
            font-size: 20px;
            line-height: 1.3;
            font-weight: 900;
        }

        .eb-summary-price {
            margin: 0 0 12px;
            color: #2563eb;
            font-size: 22px;
            font-weight: 900;
        }

        .eb-summary-row {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .eb-pill {
            display: inline-flex;
            align-items: center;
            min-height: 32px;
            padding: 6px 11px;
            border-radius: 999px;
            background: #eef5ff;
            color: #2563eb;
            font-size: 12px;
            font-weight: 900;
        }

        .eb-pill.stock {
            background: #ecfdf5;
            color: #16a34a;
        }

        .eb-pill.stock.low {
            background: #fef2f2;
            color: #dc2626;
        }

        @media (max-width: 1100px) {
            .eb-layout {
                grid-template-columns: 1fr;
            }

            .eb-preview-card {
                position: static;
            }
        }

        @media (max-width: 760px) {
            .eb-header {
                display: block;
            }

            .eb-back-top {
                margin-top: 16px;
            }

            .eb-grid-2,
            .eb-grid-3 {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .eb-form,
            .eb-card-head,
            .eb-preview-body {
                padding: 22px;
            }

            .eb-actions {
                display: grid;
                grid-template-columns: 1fr;
            }

            .eb-btn-primary,
            .eb-btn-secondary {
                width: 100%;
            }
        }
    </style>
</head>

<body>
<?php include "includes/sidebar.php"; ?>

<div class="main-content">
    <?php include "includes/header.php"; ?>

    <div class="eb-page">
        <div class="eb-header">
            <div>
                <h1>Edit Barang</h1>
                <p>Perbarui informasi produk, harga, stok, deskripsi, dan gambar barang.</p>
            </div>

            <a href="barang.php" class="eb-back-top">Kembali ke Data Barang</a>
        </div>

        <div class="eb-layout">
            <section class="eb-card">
                <div class="eb-card-head">
                    <h2>Informasi Barang</h2>
                    <p>Pastikan kode barang unik dan data produk sesuai dengan kondisi stok saat ini.</p>
                </div>

                <form action="proses/barang_update.php" method="POST" enctype="multipart/form-data" class="eb-form" id="editBarangForm">
                    <input type="hidden" name="id" value="<?= (int)$data['id']; ?>">
                    <input type="hidden" name="gambar_lama" value="<?= htmlspecialchars($data['gambar'] ?? ''); ?>">

                    <div class="eb-grid-3">
                        <div class="eb-field">
                            <label for="kode_barang">Kode Barang</label>
                            <input 
                                type="text" 
                                name="kode_barang" 
                                id="kode_barang"
                                value="<?= htmlspecialchars($data['kode_barang'] ?? ''); ?>" 
                                required>
                            <div class="eb-hint">Contoh: 0001, BRG-001, atau kode internal toko.</div>
                        </div>

                        <div class="eb-field">
                            <label for="nama_barang">Nama Barang</label>
                            <input 
                                type="text" 
                                name="nama_barang" 
                                id="nama_barang"
                                value="<?= htmlspecialchars($data['nama_barang'] ?? ''); ?>" 
                                required
                                oninput="updatePreviewText()">
                        </div>

                        <div class="eb-field">
                            <label for="kategori">Kategori</label>
                            <input 
                                type="text" 
                                name="kategori" 
                                id="kategori"
                                value="<?= htmlspecialchars($data['kategori'] ?? ''); ?>"
                                oninput="updatePreviewText()">
                        </div>
                    </div>

                    <div class="eb-field">
                        <label for="deskripsi">Deskripsi</label>
                        <textarea 
                            name="deskripsi" 
                            id="deskripsi"
                            placeholder="Tulis deskripsi singkat produk, misalnya rasa, ukuran, varian, atau catatan khusus."><?= htmlspecialchars($data['deskripsi'] ?? ''); ?></textarea>
                    </div>

                    <div class="eb-grid-2">
                        <div class="eb-field">
                            <label for="harga">Harga</label>
                            <input 
                                type="number" 
                                name="harga" 
                                id="harga"
                                min="0"
                                value="<?= (int)($data['harga'] ?? 0); ?>" 
                                required
                                oninput="updatePreviewText()">
                            <div class="eb-money-preview" id="hargaPreview">
                                Rp <?= number_format((int)($data['harga'] ?? 0), 0, ',', '.'); ?>
                            </div>
                        </div>

                        <div class="eb-field">
                            <label for="stok">Stok</label>
                            <input 
                                type="number" 
                                name="stok" 
                                id="stok"
                                min="0"
                                value="<?= (int)($data['stok'] ?? 0); ?>" 
                                required
                                oninput="updatePreviewText()">
                            <div class="eb-hint">Jika stok 0, produk akan dianggap habis.</div>
                        </div>
                    </div>

                    <div class="eb-actions">
                        <a href="barang.php" class="eb-btn-secondary">Batal</a>
                        <button type="submit" class="eb-btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </section>

            <aside class="eb-card eb-preview-card">
                <div class="eb-card-head">
                    <h2>Preview Produk</h2>
                    <p>Gambar dan ringkasan produk yang sedang diedit.</p>
                </div>

                <div class="eb-preview-body">
                    <div class="eb-image-box">
                        <?php if (!empty($gambar_produk)) : ?>
                            <img 
                                src="<?= htmlspecialchars($gambar_produk); ?>" 
                                alt="Gambar Produk" 
                                id="previewImage">
                        <?php else : ?>
                            <div class="eb-no-image" id="noImageBox">
                                Belum ada gambar produk.
                            </div>
                            <img 
                                src="" 
                                alt="Preview Gambar Produk" 
                                id="previewImage"
                                style="display:none;">
                        <?php endif; ?>
                    </div>

                    <div class="eb-upload-box">
                        <label for="gambar">Ganti Gambar Produk</label>
                        <input 
                            type="file" 
                            name="gambar" 
                            id="gambar" 
                            accept="image/*"
                            form="editBarangForm"
                            onchange="previewGambar(event)">
                        <div class="eb-hint">Format yang disarankan: JPG, PNG, atau WEBP.</div>
                    </div>

                    <div class="eb-product-summary">
                        <p class="eb-summary-label" id="summaryKategori">
                            <?= htmlspecialchars($data['kategori'] ?? 'Produk'); ?>
                        </p>

                        <h3 class="eb-summary-name" id="summaryNama">
                            <?= htmlspecialchars($data['nama_barang'] ?? '-'); ?>
                        </h3>

                        <p class="eb-summary-price" id="summaryHarga">
                            Rp <?= number_format((int)($data['harga'] ?? 0), 0, ',', '.'); ?>
                        </p>

                        <div class="eb-summary-row">
                            <span class="eb-pill">
                                Kode: <?= htmlspecialchars($data['kode_barang'] ?? '-'); ?>
                            </span>

                            <span class="eb-pill stock <?= ((int)($data['stok'] ?? 0) <= 0) ? 'low' : ''; ?>" id="summaryStok">
                                Stok: <?= (int)($data['stok'] ?? 0); ?>
                            </span>
                        </div>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</div>

<script>
    const inputNama = document.getElementById("nama_barang");
    const inputKategori = document.getElementById("kategori");
    const inputHarga = document.getElementById("harga");
    const inputStok = document.getElementById("stok");

    const summaryNama = document.getElementById("summaryNama");
    const summaryKategori = document.getElementById("summaryKategori");
    const summaryHarga = document.getElementById("summaryHarga");
    const summaryStok = document.getElementById("summaryStok");
    const hargaPreview = document.getElementById("hargaPreview");

    const previewImage = document.getElementById("previewImage");
    const noImageBox = document.getElementById("noImageBox");

    function formatRupiah(angka) {
        angka = Number(angka) || 0;
        return "Rp " + angka.toLocaleString("id-ID");
    }

    function updatePreviewText() {
        const nama = inputNama.value.trim() || "-";
        const kategori = inputKategori.value.trim() || "Produk";
        const harga = Number(inputHarga.value) || 0;
        const stok = Number(inputStok.value) || 0;

        summaryNama.textContent = nama;
        summaryKategori.textContent = kategori;
        summaryHarga.textContent = formatRupiah(harga);
        hargaPreview.textContent = formatRupiah(harga);
        summaryStok.textContent = "Stok: " + stok;

        if (stok <= 0) {
            summaryStok.classList.add("low");
        } else {
            summaryStok.classList.remove("low");
        }
    }

    function previewGambar(event) {
        const file = event.target.files[0];

        if (!file) {
            return;
        }

        const allowedTypes = ["image/jpeg", "image/png", "image/webp"];

        if (!allowedTypes.includes(file.type)) {
            alert("Format gambar harus JPG, PNG, atau WEBP.");
            event.target.value = "";
            return;
        }

        const reader = new FileReader();

        reader.onload = function(e) {
            if (noImageBox) {
                noImageBox.style.display = "none";
            }

            previewImage.src = e.target.result;
            previewImage.style.display = "block";
        };

        reader.readAsDataURL(file);
    }
</script>

</body>
</html>