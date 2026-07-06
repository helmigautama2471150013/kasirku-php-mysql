-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 06 Jul 2026 pada 16.56
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `kasirku`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `barang`
--

CREATE TABLE `barang` (
  `id` int(11) NOT NULL,
  `kode_barang` varchar(20) NOT NULL,
  `nama_barang` varchar(100) NOT NULL,
  `kategori` varchar(50) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `harga` int(11) NOT NULL,
  `stok` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('aktif','nonaktif') DEFAULT 'aktif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `barang`
--

INSERT INTO `barang` (`id`, `kode_barang`, `nama_barang`, `kategori`, `deskripsi`, `gambar`, `harga`, `stok`, `created_at`, `status`) VALUES
(1, '0001', 'Dairy Milk Hazelnut', 'Makanan', 'Makanan enak', 'produk_6a4121cf5c34c.jpg', 15000, 34, '2026-06-13 14:51:54', 'aktif'),
(3, '0002', 'Chitato Lite', 'Makanan', 'Cemilan enak dikala santai', 'produk_6a4122c7487ae.jpg', 12500, 42, '2026-06-13 15:00:19', 'aktif'),
(4, '0003', 'Mizone Coco Boost 600ml', 'Minuman', 'Kembaliin semangat loo!!', 'produk_6a4123020c79d.jpg', 12000, 0, '2026-06-13 15:22:18', 'aktif'),
(8, '0004', 'Le-mineral 600ml', 'Minuman', 'Minuman segar ada manis manisnya', 'produk_6a3902a6d10a8.jpg', 7000, 41, '2026-06-22 09:38:46', 'aktif'),
(9, '0005', 'Oreo', 'Makanan', 'Cemilan enak keluarga', 'produk_6a43d26129648.jpg', 16000, 48, '2026-06-28 13:33:12', 'aktif'),
(10, '0007', 'nugget', 'Makanan', 'nugget enakkkk nyamannnn', 'produk_6a4b659814cd0.jpg', 20000, 15, '2026-07-06 08:21:44', 'nonaktif'),
(11, '0006', 'Nuggets', 'Makanan', 'Nuggets enak bergizi', 'produk_6a4bb96e7f0d1.jpg', 55000, 50, '2026-07-06 14:19:26', 'nonaktif');

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_transaksi`
--

CREATE TABLE `detail_transaksi` (
  `id` int(11) NOT NULL,
  `transaksi_id` int(11) DEFAULT NULL,
  `barang_id` int(11) DEFAULT NULL,
  `jumlah` int(11) NOT NULL,
  `subtotal` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `detail_transaksi`
--

INSERT INTO `detail_transaksi` (`id`, `transaksi_id`, `barang_id`, `jumlah`, `subtotal`) VALUES
(1, 1, 1, 1, 12000),
(2, 1, 3, 1, 11000),
(3, 2, 3, 3, 33000),
(4, 3, 1, 7, 84000),
(5, 4, 1, 2, 24000),
(6, 4, 3, 1, 11000),
(7, 4, 4, 1, 31000),
(8, 5, 4, 2, 62000),
(9, 5, 3, 1, 11000),
(10, 6, 4, 10, 310000),
(11, 7, 3, 1, 12500),
(12, 7, 1, 1, 15000),
(13, 7, 8, 1, 7000),
(14, 8, 3, 9, 112500),
(15, 9, 8, 9, 63000),
(16, 10, 4, 19, 228000),
(17, 11, 3, 1, 12500),
(18, 12, 3, 1, 12500),
(19, 12, 1, 1, 15000),
(20, 13, 3, 1, 12500),
(21, 13, 9, 1, 16000),
(22, 14, 4, 1, 12000),
(23, 15, 3, 1, 12500),
(24, 15, 1, 1, 15000),
(25, 15, 8, 6, 42000),
(26, 15, 9, 1, 16000),
(27, 15, 4, 1, 12000),
(28, 16, 4, 24, 288000),
(29, 17, 3, 3, 37500),
(30, 18, 1, 1, 15000),
(31, 18, 4, 2, 24000),
(32, 19, 8, 1, 7000),
(33, 20, 8, 1, 7000),
(34, 21, 1, 1, 15000),
(35, 22, 3, 1, 12500),
(36, 22, 8, 1, 7000),
(37, 23, 1, 1, 15000),
(38, 23, 8, 1, 7000);

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(11) NOT NULL,
  `token_hash` char(64) NOT NULL,
  `expires_at` datetime NOT NULL,
  `used_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `password_reset_tokens`
--

INSERT INTO `password_reset_tokens` (`id`, `user_id`, `token_hash`, `expires_at`, `used_at`, `created_at`) VALUES
(3, 8, '092d3bb8ee1f6a616be304dfe46a6d8458a755a2fd46e7b5b94ce2e42d263c0d', '2026-07-06 17:03:45', NULL, '2026-07-06 14:03:45');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengaturan`
--

CREATE TABLE `pengaturan` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `nilai` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pengaturan`
--

INSERT INTO `pengaturan` (`id`, `nama`, `nilai`) VALUES
(1, 'nama_toko', 'KASIRKU'),
(2, 'alamat_toko', 'Jl. Raya'),
(3, 'telepon_toko', '085779989011'),
(4, 'stok_minimum', '10'),
(5, 'pesan_kasir', 'Jika ada stok habis, harap untuk segera laporkan ke admin.');

-- --------------------------------------------------------

--
-- Struktur dari tabel `transaksi`
--

CREATE TABLE `transaksi` (
  `id` int(11) NOT NULL,
  `kode_transaksi` varchar(30) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `total` int(11) NOT NULL,
  `bayar` int(11) NOT NULL,
  `kembalian` int(11) NOT NULL,
  `metode_pembayaran` varchar(20) NOT NULL DEFAULT 'cash',
  `tanggal` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `transaksi`
--

INSERT INTO `transaksi` (`id`, `kode_transaksi`, `user_id`, `total`, `bayar`, `kembalian`, `metode_pembayaran`, `tanggal`) VALUES
(1, 'TRX20260613170046', 1, 23000, 50000, 27000, 'cash', '2026-06-13 15:00:46'),
(2, 'TRX20260613170218', 1, 33000, 35000, 2000, 'cash', '2026-06-13 15:02:18'),
(3, 'TRX20260613170247', 1, 84000, 100000, 16000, 'cash', '2026-06-13 15:02:47'),
(4, 'TRX20260613172514', 1, 66000, 70000, 4000, 'cash', '2026-06-13 15:25:14'),
(5, 'TRX20260615091140', 1, 73000, 100000, 27000, 'cash', '2026-06-15 07:11:40'),
(6, 'TRX20260622114131', 3, 310000, 1000000, 690000, 'cash', '2026-06-22 09:41:31'),
(7, 'TRX20260628173426', 4, 34500, 50000, 15500, 'cash', '2026-06-28 15:34:26'),
(8, 'TRX20260628173441', 4, 112500, 150000, 37500, 'cash', '2026-06-28 15:34:41'),
(9, 'TRX20260628173459', 4, 63000, 70000, 7000, 'cash', '2026-06-28 15:34:59'),
(10, 'TRX20260628173532', 4, 228000, 300000, 72000, 'cash', '2026-06-28 15:35:32'),
(11, 'TRX20260630161305648', 4, 12500, 15000, 2500, 'cash', '2026-06-30 14:13:05'),
(12, 'TRX20260630161331777', 4, 27500, 27500, 0, 'cash', '2026-06-30 14:13:31'),
(13, 'TRX20260630161345106', 4, 28500, 28500, 0, 'qris', '2026-06-30 14:13:45'),
(14, 'TRX20260630161353218', 4, 12000, 12000, 0, 'qris', '2026-06-30 14:13:53'),
(15, 'TRX20260630164445170', 4, 97500, 97500, 0, 'qris', '2026-06-30 14:44:45'),
(16, 'TRX20260630165458259', 4, 288000, 300000, 12000, 'cash', '2026-06-30 14:54:58'),
(17, 'TRX20260701063942568', 4, 37500, 37500, 0, 'qris', '2026-07-01 04:39:42'),
(18, 'TRX20260706094822757', 4, 39000, 50000, 11000, 'cash', '2026-07-06 07:48:22'),
(19, 'TRX20260706095004820', 4, 7000, 7000, 0, 'qris', '2026-07-06 07:50:04'),
(20, 'TRX20260706095023352', 4, 7000, 7000, 0, 'qris', '2026-07-06 07:50:23'),
(21, 'TRX20260706095135359', 4, 15000, 20000, 5000, 'cash', '2026-07-06 07:51:35'),
(22, 'TRX20260706102854709', 4, 19500, 20000, 500, 'cash', '2026-07-06 08:28:54'),
(23, 'TRX20260706102914374', 4, 22000, 22000, 0, 'qris', '2026-07-06 08:29:14');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','kasir') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('aktif','nonaktif') NOT NULL DEFAULT 'aktif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `nama`, `email`, `password`, `role`, `created_at`, `status`) VALUES
(1, 'Admin', 'admin@gmail.com', '$2y$10$R61YNGvReOkAzvVLuPUXu.oTKm4EsZ0AIIY4K28ZvMWaYgU9D7pW.', 'admin', '2026-06-13 14:18:27', 'aktif'),
(2, 'Kasir', 'kasir@gmail.com', 'de28f8f7998f23ab4194b51a6029416f', 'kasir', '2026-06-13 14:18:27', 'aktif'),
(3, 'Fatteh', 'fateh@gmail.com', '$2y$10$O4Tda38i7CfwjkKIud2x8O2Iu9qhPzaZnh9dAO2uCzX/M/543RC2G', 'admin', '2026-06-22 08:15:23', 'aktif'),
(4, 'Helmi', 'helmi@gmail.com', '$2y$10$QREjCeWEnLcgAa.2Z0XY/u0apmE.qsTBHJ3jMYETH4tUL5Z4qmZnC', 'kasir', '2026-06-28 14:09:32', 'nonaktif');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `barang`
--
ALTER TABLE `barang`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_barang` (`kode_barang`);

--
-- Indeks untuk tabel `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `transaksi_id` (`transaksi_id`),
  ADD KEY `barang_id` (`barang_id`);

--
-- Indeks untuk tabel `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `token_hash` (`token_hash`),
  ADD KEY `idx_password_reset_user` (`user_id`),
  ADD KEY `idx_password_reset_expiry` (`expires_at`);

--
-- Indeks untuk tabel `pengaturan`
--
ALTER TABLE `pengaturan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nama` (`nama`);

--
-- Indeks untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `barang`
--
ALTER TABLE `barang`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT untuk tabel `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `pengaturan`
--
ALTER TABLE `pengaturan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  ADD CONSTRAINT `detail_transaksi_ibfk_1` FOREIGN KEY (`transaksi_id`) REFERENCES `transaksi` (`id`),
  ADD CONSTRAINT `detail_transaksi_ibfk_2` FOREIGN KEY (`barang_id`) REFERENCES `barang` (`id`);

--
-- Ketidakleluasaan untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  ADD CONSTRAINT `transaksi_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
