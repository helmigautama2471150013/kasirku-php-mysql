<?php
include "includes/auth.php";
include "config/database.php";

cek_login();
hanya_kasir();

$barang = mysqli_query($conn, "
    SELECT *
    FROM barang
    WHERE status = 'aktif'
      AND stok > 0
    ORDER BY nama_barang ASC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Transaksi - Kasirku</title>
    <link rel="stylesheet" href="assets/css/style.css?v=10">

    <style>
        .trx-page {
            padding-bottom: 40px;
        }

        .trx-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 24px;
        }

        .trx-header h1 {
            margin: 0 0 8px;
            font-size: 32px;
            color: #0f172a;
            letter-spacing: -0.5px;
        }

        .trx-header p {
            margin: 0;
            color: #64748b;
            font-size: 16px;
            line-height: 1.5;
        }

        .trx-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 410px;
            gap: 24px;
            align-items: start;
        }

        .trx-product-section {
            min-width: 0;
        }

        .trx-toolbar {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 22px;
            padding: 18px;
            background: #ffffff;
            border: 1px solid #e5ecf6;
            border-radius: 22px;
            box-shadow: 0 10px 26px rgba(15, 23, 42, 0.04);
        }

        .trx-search-box {
            position: relative;
            flex: 1;
        }

        .trx-search-box input {
            width: 100%;
            height: 48px;
            padding: 0 18px 0 44px;
            border: 1px solid #d8e3f3;
            border-radius: 14px;
            background: #f8fbff;
            outline: none;
            font-size: 15px;
            color: #0f172a;
            transition: 0.2s ease;
        }

        .trx-search-box input:focus {
            border-color: #2563eb;
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.10);
        }

        .trx-search-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #64748b;
            font-size: 17px;
        }

        .trx-product-count {
            padding: 12px 16px;
            border-radius: 14px;
            background: #eef5ff;
            color: #1d4ed8;
            font-size: 14px;
            font-weight: 700;
            white-space: nowrap;
        }

        .trx-products {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
        }

        .trx-product-card {
            background: #ffffff;
            border: 1px solid #e5ecf6;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.05);
            transition: 0.22s ease;
        }

        .trx-product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 18px 38px rgba(15, 23, 42, 0.10);
        }

        .trx-product-img {
            height: 140px;
            padding: 18px;
            background:
                radial-gradient(circle at 50% 35%, rgba(59, 130, 246, 0.08), transparent 36%),
                linear-gradient(180deg, #f8fbff 0%, #f1f5f9 100%);
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .trx-product-img img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            display: block;
        }

        .trx-product-body {
            padding: 18px;
        }

        .trx-product-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 12px;
        }

        .trx-category {
            display: inline-block;
            max-width: 120px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            padding: 6px 10px;
            border-radius: 999px;
            background: #eaf2ff;
            color: #2563eb;
            font-size: 12px;
            font-weight: 700;
        }

        .trx-stock {
            color: #16a34a;
            font-size: 12px;
            font-weight: 800;
            white-space: nowrap;
        }

        .trx-stock.low {
            color: #dc2626;
        }

        .trx-product-name {
            min-height: 44px;
            margin: 0 0 8px;
            color: #0f172a;
            font-size: 15px;
            line-height: 1.35;
            font-weight: 800;
        }

        .trx-price {
            margin-bottom: 12px;
            color: #2563eb;
            font-size: 18px;
            font-weight: 900;
        }

        .trx-add-btn {
            width: 100%;
            min-height: 42px;
            border: none;
            border-radius: 14px;
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
            color: #ffffff;
            font-size: 14px;
            font-weight: 800;
            cursor: pointer;
            transition: 0.2s ease;
        }

        .trx-add-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 12px 24px rgba(37, 99, 235, 0.28);
        }

        .trx-cart {
            position: sticky;
            top: 24px;
            align-self: start;
            background: #ffffff;
            border: 1px solid #e5ecf6;
            border-radius: 26px;
            padding: 24px;
            box-shadow: 0 14px 36px rgba(15, 23, 42, 0.08);
            overflow: visible;
        }

        .trx-cart-head {
            margin-bottom: 18px;
        }

        .trx-cart-head h2 {
            margin: 0 0 8px;
            color: #0f172a;
            font-size: 25px;
            line-height: 1.25;
        }

        .trx-cart-head p {
            margin: 0;
            color: #64748b;
            font-size: 14px;
            line-height: 1.5;
        }

        .trx-cart-list {
            display: grid;
            gap: 12px;
            max-height: 300px;
            overflow-y: auto;
            padding-right: 4px;
            margin-bottom: 18px;
        }

        .trx-empty-cart {
            padding: 20px 16px;
            border: 1px dashed #cbd5e1;
            border-radius: 18px;
            background: #f8fbff;
            color: #64748b;
            text-align: center;
            font-size: 14px;
            line-height: 1.5;
        }

        .trx-cart-item {
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto;
            gap: 12px;
            padding: 14px;
            border: 1px solid #e5ecf6;
            border-radius: 18px;
            background: #f9fbff;
        }

        .trx-cart-item h4 {
            margin: 0 0 6px;
            color: #0f172a;
            font-size: 15px;
            line-height: 1.35;
        }

        .trx-cart-item small {
            color: #64748b;
            font-size: 13px;
        }

        .trx-cart-price {
            color: #0f172a;
            font-weight: 900;
            white-space: nowrap;
            font-size: 14px;
        }

        .trx-qty-control {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 11px;
        }

        .trx-qty-btn {
            width: 29px;
            height: 29px;
            border: none;
            border-radius: 9px;
            background: #dbeafe;
            color: #1d4ed8;
            font-size: 16px;
            font-weight: 900;
            cursor: pointer;
        }

        .trx-qty-btn:hover {
            background: #bfdbfe;
        }

        .trx-qty-text {
            min-width: 26px;
            color: #0f172a;
            text-align: center;
            font-weight: 800;
        }

        .trx-remove-btn {
            border: none;
            background: transparent;
            color: #dc2626;
            font-size: 13px;
            font-weight: 800;
            cursor: pointer;
        }

        .trx-total-box {
            padding: 17px 18px;
            border: 1px solid #dce9fb;
            border-radius: 20px;
            background: linear-gradient(135deg, #eef5ff 0%, #f8fbff 100%);
            margin-bottom: 20px;
        }

        .trx-summary-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 14px;
        }

        .trx-summary-row span {
            color: #475569;
            font-size: 14px;
            font-weight: 700;
        }

        .trx-summary-row strong {
            color: #1d4ed8;
            font-size: 24px;
            font-weight: 900;
            white-space: nowrap;
        }

        .trx-payment-title {
            display: block;
            margin-bottom: 11px;
            color: #0f172a;
            font-size: 15px;
            font-weight: 800;
        }

        .trx-payment-switch {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-bottom: 18px;
        }

        .trx-payment-option {
            position: relative;
            min-height: 52px;
            padding: 12px;
            border: 1px solid #d8e3f3;
            border-radius: 16px;
            background: #f8fbff;
            color: #475569;
            font-weight: 900;
            cursor: pointer;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            transition: 0.2s ease;
            user-select: none;
        }

        .trx-payment-option input {
            display: none;
        }

        .trx-payment-option.active {
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
            color: #ffffff;
            border-color: transparent;
            box-shadow: 0 12px 24px rgba(37, 99, 235, 0.24);
        }

        .trx-panel {
            display: none;
            margin-top: 4px;
        }

        .trx-panel.active {
            display: block;
        }

        .trx-form-group {
            margin-bottom: 15px;
        }

        .trx-form-group label {
            display: block;
            margin-bottom: 8px;
            color: #0f172a;
            font-size: 14px;
            font-weight: 800;
        }

        .trx-form-group input {
            width: 100%;
            height: 48px;
            border: 1px solid #d8e3f3;
            border-radius: 15px;
            padding: 0 14px;
            outline: none;
            color: #0f172a;
            font-size: 15px;
            background: #ffffff;
            transition: 0.2s ease;
        }

        .trx-form-group input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.10);
        }

        .trx-qris-box {
            padding: 18px;
            border: 1px solid #dbe7fb;
            border-radius: 20px;
            background: #f8fbff;
        }

        .trx-qris-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 14px;
        }

        .trx-qris-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 30px;
            padding: 6px 12px;
            border-radius: 999px;
            background: #111827;
            color: #ffffff;
            font-size: 12px;
            font-weight: 900;
            letter-spacing: 1px;
        }

        .trx-qris-status {
            color: #16a34a;
            font-size: 12px;
            font-weight: 900;
        }

        .trx-qris-code {
            height: 180px;
            margin-bottom: 14px;
            border: 2px dashed #93c5fd;
            border-radius: 18px;
            background:
                linear-gradient(90deg, #0f172a 10px, transparent 10px) 0 0 / 32px 32px,
                linear-gradient(#0f172a 10px, transparent 10px) 0 0 / 32px 32px,
                #ffffff;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
        }

        .trx-qris-inner {
            width: 118px;
            height: 118px;
            border: 12px solid #0f172a;
            background: #ffffff;
            color: #0f172a;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            font-size: 13px;
            font-weight: 900;
            line-height: 1.2;
        }

        .trx-qris-note {
            margin: 0 0 13px;
            color: #64748b;
            font-size: 14px;
            line-height: 1.5;
        }

        .trx-save-btn {
            width: 100%;
            min-height: 54px;
            margin-top: 20px;
            border: none;
            border-radius: 17px;
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            color: #ffffff;
            font-size: 16px;
            font-weight: 900;
            cursor: pointer;
            transition: 0.2s ease;
        }

        .trx-save-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 14px 30px rgba(37, 99, 235, 0.30);
        }

        .trx-small-note {
            margin-top: 12px;
            color: #64748b;
            font-size: 12px;
            line-height: 1.45;
            text-align: center;
        }

        @media (max-width: 1180px) {
            .trx-layout {
                grid-template-columns: 1fr;
            }

            .trx-products {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .trx-cart {
                position: static;
                overflow: visible;
            }
        }

        @media (max-width: 680px) {
            
            .trx-header {
                display: block;
            }

            .trx-toolbar {
                display: block;
            }

            .trx-product-count {
                display: inline-block;
                margin-top: 12px;
            }

            .trx-products {
                grid-template-columns: 1fr;
            }

            .trx-payment-switch {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
<?php include "includes/sidebar.php"; ?>

<div class="main-content">
    <?php include "includes/header.php"; ?>

    <div class="trx-page">
        <div class="trx-header">
            <div>
                <h1>Transaksi Kasir</h1>
                <p>Pilih produk, masukkan ke keranjang, lalu selesaikan pembayaran melalui cash atau QRIS.</p>
            </div>
        </div>

        <div class="trx-layout">
            <section class="trx-product-section">
                <div class="trx-toolbar">
                    <div class="trx-search-box">
                        <span class="trx-search-icon">⌕</span>
                        <input type="text" id="searchProduk" placeholder="Cari produk berdasarkan nama atau kategori...">
                    </div>

                    <div class="trx-product-count">
                        Produk tersedia: <span id="jumlahProduk">0</span>
                    </div>
                </div>

                <div class="trx-products" id="produkGrid">
                    <?php while ($r = mysqli_fetch_assoc($barang)) : ?>
                        <?php
                        $id = (int) $r['id'];
                        $nama = $r['nama_barang'];
                        $harga = (int) $r['harga'];
                        $stok = (int) $r['stok'];
                        $kategori = !empty($r['kategori']) ? $r['kategori'] : 'Produk';
                        $gambar = !empty($r['gambar']) ? 'assets/img/produk/' . $r['gambar'] : 'assets/img/logo.png';
                        ?>

                        <article 
                            class="trx-product-card"
                            data-search="<?= htmlspecialchars(strtolower($nama . ' ' . $kategori), ENT_QUOTES); ?>">

                            <div class="trx-product-img">
                                <img src="<?= htmlspecialchars($gambar); ?>" alt="<?= htmlspecialchars($nama); ?>">
                            </div>

                            <div class="trx-product-body">
                                <div class="trx-product-meta">
                                    <span class="trx-category"><?= htmlspecialchars($kategori); ?></span>
                                    <span class="trx-stock <?= $stok <= 5 ? 'low' : ''; ?>">
                                        Stok: <?= $stok; ?>
                                    </span>
                                </div>

                                <h3 class="trx-product-name"><?= htmlspecialchars($nama); ?></h3>

                                <div class="trx-price">
                                    Rp <?= number_format($harga, 0, ',', '.'); ?>
                                </div>

                                <button 
                                    type="button"
                                    class="trx-add-btn"
                                    onclick="tambahKeranjang(
                                        <?= $id; ?>,
                                        '<?= htmlspecialchars($nama, ENT_QUOTES); ?>',
                                        <?= $harga; ?>,
                                        <?= $stok; ?>
                                    )">
                                    Tambah Keranjang
                                </button>
                            </div>
                        </article>
                    <?php endwhile; ?>
                </div>
            </section>

            <aside class="trx-cart">
                <form action="proses/transaksi_simpan.php" method="POST" onsubmit="return siapkanDataTransaksi()">
                    <div class="trx-cart-head">
                        <h2>Keranjang Pembayaran</h2>
                        <p>Periksa daftar belanja dan pilih metode pembayaran sebelum transaksi disimpan.</p>
                    </div>

                    <div id="keranjang-list" class="trx-cart-list">
                        <div class="trx-empty-cart">
                            Belum ada produk di keranjang.
                        </div>
                    </div>

                    <input type="hidden" id="data_keranjang" name="data_keranjang">
                    <input type="hidden" id="total_hidden" name="total" value="0">
                    <input type="hidden" id="kembalian_hidden" name="kembalian" value="0">
                    <input type="hidden" id="metode_pembayaran" name="metode_pembayaran" value="cash">

                    <div class="trx-total-box">
                        <div class="trx-summary-row">
                            <span>Total Belanja</span>
                            <strong id="total_text">Rp 0</strong>
                        </div>
                    </div>

                    <label class="trx-payment-title">Metode Pembayaran</label>

                    <div class="trx-payment-switch">
                        <label class="trx-payment-option active" id="pilihCash">
                            <input type="radio" name="payment_mode" value="cash" checked>
                            <span>Cash</span>
                        </label>

                        <label class="trx-payment-option" id="pilihQris">
                            <input type="radio" name="payment_mode" value="qris">
                            <span>QRIS</span>
                        </label>
                    </div>

                    <div id="panelCash" class="trx-panel active">
                        <div class="trx-form-group">
                            <label for="bayar">Bayar</label>
                            <input id="bayar" name="bayar" type="number" min="0" placeholder="Masukkan nominal bayar" oninput="hitungKembalian()">
                        </div>

                        <div class="trx-form-group">
                            <label for="kembalian">Kembalian</label>
                            <input id="kembalian" readonly placeholder="Rp 0">
                        </div>
                    </div>

                    <div id="panelQris" class="trx-panel">
                        <div class="trx-qris-box">
                            <div class="trx-qris-top">
                                <span class="trx-qris-badge">QRIS</span>
                                <span class="trx-qris-status">Siap dipindai</span>
                            </div>

                            <div class="trx-qris-code">
                                <div class="trx-qris-inner">
                                    SCAN<br>QRIS
                                </div>
                            </div>

                            <p class="trx-qris-note">
                                Untuk mode QRIS, nominal bayar otomatis mengikuti total belanja dan kembalian bernilai Rp 0.
                            </p>

                            <div class="trx-summary-row">
                                <span>Total QRIS</span>
                                <strong id="qris_total_text">Rp 0</strong>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="trx-save-btn">
                        Simpan Transaksi
                    </button>

                    <div class="trx-small-note">
                        Pastikan semua item dan metode pembayaran sudah benar sebelum menyimpan transaksi.
                    </div>
                </form>
            </aside>
        </div>
    </div>
</div>

<script>
    let keranjang = [];
    let modePembayaran = "cash";

    const keranjangList = document.getElementById("keranjang-list");
    const dataKeranjangInput = document.getElementById("data_keranjang");
    const totalHiddenInput = document.getElementById("total_hidden");
    const totalText = document.getElementById("total_text");
    const bayarInput = document.getElementById("bayar");
    const kembalianInput = document.getElementById("kembalian");
    const kembalianHiddenInput = document.getElementById("kembalian_hidden");
    const metodePembayaranInput = document.getElementById("metode_pembayaran");
    const panelCash = document.getElementById("panelCash");
    const panelQris = document.getElementById("panelQris");
    const pilihCash = document.getElementById("pilihCash");
    const pilihQris = document.getElementById("pilihQris");
    const qrisTotalText = document.getElementById("qris_total_text");
    const searchProduk = document.getElementById("searchProduk");
    const jumlahProduk = document.getElementById("jumlahProduk");

    function formatRupiah(angka) {
        angka = Number(angka) || 0;
        return "Rp " + angka.toLocaleString("id-ID");
    }

    function hitungTotal() {
        return keranjang.reduce(function(total, item) {
            return total + (item.harga * item.qty);
        }, 0);
    }

    function tambahKeranjang(id, nama, harga, stok) {
        id = Number(id);
        harga = Number(harga);
        stok = Number(stok);

        const item = keranjang.find(function(produk) {
            return produk.id === id;
        });

        if (item) {
            if (item.qty >= stok) {
                alert("Jumlah produk sudah mencapai batas stok tersedia.");
                return;
            }

            item.qty += 1;
        } else {
            if (stok <= 0) {
                alert("Stok produk habis.");
                return;
            }

            keranjang.push({
                id: id,
                nama: nama,
                harga: harga,
                stok: stok,
                qty: 1
            });
        }

        renderKeranjang();
    }

    function ubahQty(index, perubahan) {
        if (!keranjang[index]) {
            return;
        }

        const qtyBaru = keranjang[index].qty + perubahan;

        if (qtyBaru <= 0) {
            keranjang.splice(index, 1);
        } else if (qtyBaru > keranjang[index].stok) {
            alert("Jumlah produk melebihi stok tersedia.");
            return;
        } else {
            keranjang[index].qty = qtyBaru;
        }

        renderKeranjang();
    }

    function hapusItem(index) {
        keranjang.splice(index, 1);
        renderKeranjang();
    }

    function renderKeranjang() {
        let total = hitungTotal();

        if (keranjang.length === 0) {
            keranjangList.innerHTML = `
                <div class="trx-empty-cart">
                    Belum ada produk di keranjang.
                </div>
            `;
        } else {
            keranjangList.innerHTML = keranjang.map(function(item, index) {
                const subtotal = item.harga * item.qty;

                return `
                    <div class="trx-cart-item">
                        <div>
                            <h4>${item.nama}</h4>
                            <small>${formatRupiah(item.harga)} × ${item.qty}</small>

                            <div class="trx-qty-control">
                                <button type="button" class="trx-qty-btn" onclick="ubahQty(${index}, -1)">−</button>
                                <span class="trx-qty-text">${item.qty}</span>
                                <button type="button" class="trx-qty-btn" onclick="ubahQty(${index}, 1)">+</button>
                                <button type="button" class="trx-remove-btn" onclick="hapusItem(${index})">Hapus</button>
                            </div>
                        </div>

                        <div class="trx-cart-price">${formatRupiah(subtotal)}</div>
                    </div>
                `;
            }).join("");
        }

        totalHiddenInput.value = total;
        totalText.textContent = formatRupiah(total);
        qrisTotalText.textContent = formatRupiah(total);

        dataKeranjangInput.value = JSON.stringify(
            keranjang.map(function(item) {
                return {
                    id: item.id,
                    jumlah: item.qty,
                    subtotal: item.harga * item.qty
                };
            })
        );

        hitungKembalian();
    }

    function hitungKembalian() {
        const total = Number(totalHiddenInput.value) || 0;

        if (modePembayaran === "qris") {
            bayarInput.value = total;
            kembalianInput.value = formatRupiah(0);
            kembalianHiddenInput.value = 0;
            return;
        }

        const bayar = Number(bayarInput.value) || 0;
        const kembalian = Math.max(0, bayar - total);

        kembalianInput.value = formatRupiah(kembalian);
        kembalianHiddenInput.value = kembalian;
    }

    function setModePembayaran(mode) {
        modePembayaran = mode;
        metodePembayaranInput.value = mode;

        if (mode === "cash") {
            pilihCash.classList.add("active");
            pilihQris.classList.remove("active");

            panelCash.classList.add("active");
            panelQris.classList.remove("active");

            bayarInput.readOnly = false;
            bayarInput.value = "";
            kembalianInput.value = "";
            kembalianHiddenInput.value = 0;
        } else {
            pilihCash.classList.remove("active");
            pilihQris.classList.add("active");

            panelCash.classList.remove("active");
            panelQris.classList.add("active");

            bayarInput.readOnly = true;
            bayarInput.value = Number(totalHiddenInput.value) || 0;
            kembalianInput.value = formatRupiah(0);
            kembalianHiddenInput.value = 0;
        }

        hitungKembalian();
    }

    function siapkanDataTransaksi() {
        const total = Number(totalHiddenInput.value) || 0;
        const bayar = Number(bayarInput.value) || 0;

        if (keranjang.length === 0) {
            alert("Keranjang masih kosong.");
            return false;
        }

        if (total <= 0) {
            alert("Total transaksi tidak valid.");
            return false;
        }

        if (modePembayaran === "cash" && bayar < total) {
            alert("Nominal bayar kurang dari total belanja.");
            return false;
        }

        if (modePembayaran === "qris") {
            bayarInput.value = total;
            kembalianHiddenInput.value = 0;
        }

        return true;
    }

    document.querySelectorAll("input[name='payment_mode']").forEach(function(input) {
        input.addEventListener("change", function() {
            setModePembayaran(this.value);
        });
    });

    pilihCash.addEventListener("click", function() {
        document.querySelector("input[value='cash']").checked = true;
        setModePembayaran("cash");
    });

    pilihQris.addEventListener("click", function() {
        document.querySelector("input[value='qris']").checked = true;
        setModePembayaran("qris");
    });

    function filterProduk() {
        const keyword = searchProduk.value.toLowerCase().trim();
        const cards = document.querySelectorAll(".trx-product-card");
        let tampil = 0;

        cards.forEach(function(card) {
            const text = card.dataset.search || "";

            if (text.includes(keyword)) {
                card.style.display = "";
                tampil++;
            } else {
                card.style.display = "none";
            }
        });

        jumlahProduk.textContent = tampil;
    }

    searchProduk.addEventListener("input", filterProduk);

    filterProduk();
    renderKeranjang();
    setModePembayaran("cash");
</script>

</body>
</html>