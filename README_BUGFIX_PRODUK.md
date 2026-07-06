# Perbaikan produk terhapus masih tampil di kasir

## Penyebab
Penghapusan barang menggunakan soft delete (`status = nonaktif`). Halaman transaksi sebelumnya hanya memfilter `stok > 0`, sehingga barang nonaktif yang masih memiliki stok tetap ditampilkan.

## Perbaikan
- Halaman transaksi hanya mengambil barang berstatus `aktif` dan stok lebih dari 0.
- Proses simpan transaksi menolak barang yang sudah nonaktif/dihapus.
- Pengurangan stok hanya dilakukan untuk barang aktif.
- Dashboard dan halaman stok habis tidak lagi menghitung barang nonaktif.
- Halaman edit tidak dapat membuka barang nonaktif melalui URL langsung.

Setelah mengganti file proyek, muat ulang halaman transaksi kasir dengan Ctrl+F5. Produk yang dihapus tidak akan muncul kembali.
