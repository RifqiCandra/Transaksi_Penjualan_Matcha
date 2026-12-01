-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 29, 2026 at 04:56 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `genius_stall`
--
CREATE DATABASE IF NOT EXISTS `genius_stall` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `genius_stall`;

-- --------------------------------------------------------

--
-- Table structure for table `bukti_pembayaran`
--

CREATE TABLE `bukti_pembayaran` (
  `id_pembayaran` int(11) NOT NULL,
  `nama_file` varchar(255) NOT NULL,
  `lokasi_file` varchar(500) NOT NULL,
  `tanggal_upload` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bukti_pembayaran`
--

INSERT INTO `bukti_pembayaran` (`id_pembayaran`, `nama_file`, `lokasi_file`, `tanggal_upload`) VALUES
(1, 'bukti_qris_0001.jpg', '/uploads/bukti/2026/11/bukti_qris_0001.jpg', '2026-11-02 03:19:00'),
(2, 'struk_cash_0002.jpg', '/uploads/bukti/2026/11/struk_cash_0002.jpg', '2026-11-03 06:46:00'),
(3, 'bukti_transfer_0003.jpg', '/uploads/bukti/2026/11/bukti_transfer_0003.jpg', '2026-11-05 02:12:00'),
(4, 'bukti_ewallet_0004.jpg', '/uploads/bukti/2026/11/bukti_ewallet_0004.jpg', '2026-11-08 08:27:00'),
(5, 'bukti_transfer_0005.jpg', '/uploads/bukti/2026/11/bukti_transfer_0005.jpg', '2026-11-10 04:36:00');

-- --------------------------------------------------------

--
-- Table structure for table `detail_pesanan`
--

CREATE TABLE `detail_pesanan` (
  `id_pesanan` int(11) NOT NULL,
  `id_produk` int(11) NOT NULL,
  `jenis_susu` varchar(20) DEFAULT NULL,
  `jumlah` int(11) NOT NULL,
  `harga_satuan` decimal(12,2) NOT NULL,
  `subtotal` decimal(12,2) NOT NULL
) ;

--
-- Dumping data for table `detail_pesanan`
--

INSERT INTO `detail_pesanan` (`id_pesanan`, `id_produk`, `jenis_susu`, `jumlah`, `harga_satuan`, `subtotal`) VALUES
(1, 1, 'Oat Milk', 2, 25000.00, 50000.00),
(1, 3, 'Full Cream', 1, 30000.00, 30000.00),
(2, 2, 'Full Cream', 1, 28000.00, 28000.00),
(2, 4, NULL, 2, 32000.00, 64000.00),
(3, 1, 'Oat Milk', 3, 25000.00, 75000.00),
(4, 2, 'Oat Milk', 1, 28000.00, 28000.00),
(4, 3, 'Oat Milk', 1, 30000.00, 30000.00),
(5, 4, 'Full Cream', 1, 32000.00, 32000.00);

-- --------------------------------------------------------

--
-- Table structure for table `karyawan`
--

CREATE TABLE `karyawan` (
  `id_pengguna` int(11) NOT NULL,
  `jabatan` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `karyawan`
--

INSERT INTO `karyawan` (`id_pengguna`, `jabatan`) VALUES
(6, 'Barista'),
(7, 'Kasir'),
(8, 'Barista'),
(9, 'Kasir'),
(10, 'Admin Pesanan');

-- --------------------------------------------------------

--
-- Table structure for table `metode_pembayaran`
--

CREATE TABLE `metode_pembayaran` (
  `id_metode` int(11) NOT NULL,
  `nama_metode` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `metode_pembayaran`
--

INSERT INTO `metode_pembayaran` (`id_metode`, `nama_metode`) VALUES
(1, 'Cash'),
(5, 'Debit'),
(4, 'E-Wallet'),
(2, 'QRIS'),
(3, 'Transfer');

-- --------------------------------------------------------

--
-- Table structure for table `owner`
--

CREATE TABLE `owner` (
  `id_pengguna` int(11) NOT NULL,
  `jabatan` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `owner`
--

INSERT INTO `owner` (`id_pengguna`, `jabatan`) VALUES
(11, 'Pemilik Utama');

-- --------------------------------------------------------

--
-- Table structure for table `pelanggan`
--

CREATE TABLE `pelanggan` (
  `id_pengguna` int(11) NOT NULL,
  `alamat` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pelanggan`
--

INSERT INTO `pelanggan` (`id_pengguna`, `alamat`) VALUES
(1, 'Jl. Dramaga Raya No. 10, Bogor'),
(2, 'Jl. Babakan Tengah No. 22, Bogor'),
(3, 'Jl. Raya Pajajaran No. 5, Bogor'),
(4, 'Jl. Margonda Raya No. 88, Depok'),
(5, 'Jl. Ahmad Yani No. 14, Bogor');

-- --------------------------------------------------------

--
-- Table structure for table `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id_pembayaran` int(11) NOT NULL,
  `id_pesanan` int(11) NOT NULL,
  `id_metode` int(11) NOT NULL,
  `tanggal_pembayaran` timestamp NULL DEFAULT NULL,
  `jumlah_pembayaran` decimal(12,2) NOT NULL,
  `status_pembayaran` varchar(25) NOT NULL DEFAULT 'Belum Bayar'
) ;

--
-- Dumping data for table `pembayaran`
--

INSERT INTO `pembayaran` (`id_pembayaran`, `id_pesanan`, `id_metode`, `tanggal_pembayaran`, `jumlah_pembayaran`, `status_pembayaran`) VALUES
(1, 1, 2, '2026-11-02 03:18:00', 80000.00, 'Lunas'),
(2, 2, 1, '2026-11-03 06:45:00', 92000.00, 'Lunas'),
(3, 3, 3, '2026-11-05 02:10:00', 75000.00, 'Menunggu Verifikasi'),
(4, 4, 4, '2026-11-08 08:25:00', 58000.00, 'Menunggu Verifikasi'),
(5, 5, 3, '2026-11-10 04:35:00', 32000.00, 'Gagal');

-- --------------------------------------------------------

--
-- Table structure for table `pengguna`
--

CREATE TABLE `pengguna` (
  `id_pengguna` int(11) NOT NULL,
  `nama_pengguna` varchar(100) NOT NULL,
  `email` varchar(254) NOT NULL,
  `no_telepon` varchar(15) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `peran` varchar(20) NOT NULL
) ;

--
-- Dumping data for table `pengguna`
--

INSERT INTO `pengguna` (`id_pengguna`, `nama_pengguna`, `email`, `no_telepon`, `password`, `peran`) VALUES
(1, 'Alya Rahmawati', 'alya.rahmawati@gmail.com', '081234560001', 'fbfeecef81f5ec4728a7233b6f3fcbfa9d72f065d1ed70eed1c341aa1355125e', 'Pelanggan'),
(2, 'Bima Prasetyo', 'bima.prasetyo@gmail.com', '081234560002', '3d79388e0ae270fb661d49a4188ae78afecac86a0c894d788be3cda2b55fc6cf', 'Pelanggan'),
(3, 'Citra Lestari', 'citra.lestari@gmail.com', '081234560003', 'e94593a00242a49aa189a4d6ee0e0309583835ca380b148a8abf3dee967ca616', 'Pelanggan'),
(4, 'Dimas Anggara', 'dimas.anggara@gmail.com', '+6281234560004', '7225d6ee2225b15235a3d23c0587012829e2f0d038ab3b1ce781cad6c453279a', 'Pelanggan'),
(5, 'Eka Putri', 'eka.putri@gmail.com', '081234560005', '9a8df991a31fefd609d1abad466958a16a5e834f315ef271c3b6fef5346437ef', 'Pelanggan'),
(6, 'Farhan Maulana', 'farhan.maulana@gmail.com', '081234560006', 'a05906c30f4b9a04b5dc26809d285145211fd33b165387b21e54da279d3ab947', 'Karyawan'),
(7, 'Gita Savitri', 'gita.savitri@gmail.com', '081234560007', '2ce5524aeb1f97d57eb55b90d9c38c487c54ac13d874814594e2e917593da368', 'Karyawan'),
(8, 'Hendra Wijaya', 'hendra.wijaya@gmail.com', '081234560008', '3ec4fed145552ac84858c527f7cc1fa1b480665e8ef78493b6549baddc9d6399', 'Karyawan'),
(9, 'Intan Permata', 'intan.permata@gmail.com', '081234560009', '29c2f27b2b46e925d34d0ed7db2452a242194968aae01ec5a061b1b61683b917', 'Karyawan'),
(10, 'Joko Santoso', 'joko.santoso@gmail.com', '081234560010', '50e6c236f13ed85ccd1b184499bfad3415a46b9279dd8a1a3b545130bf1bc85a', 'Karyawan'),
(11, 'Kevin Aditya', 'kevin.aditya@gmail.com', '081234560011', '8b6087e97b2b555c9c66ea914682a4cbe5ddc4c2ea32ec6bbe1be6c115a417e3', 'Owner');

-- --------------------------------------------------------

--
-- Table structure for table `pesanan`
--

CREATE TABLE `pesanan` (
  `id_pesanan` int(11) NOT NULL,
  `id_pelanggan` int(11) NOT NULL,
  `id_karyawan` int(11) NOT NULL,
  `tanggal_pesanan` timestamp NOT NULL DEFAULT current_timestamp(),
  `total_harga` decimal(12,2) DEFAULT NULL,
  `status_pesanan` varchar(15) NOT NULL DEFAULT 'Baru'
) ;

--
-- Dumping data for table `pesanan`
--

INSERT INTO `pesanan` (`id_pesanan`, `id_pelanggan`, `id_karyawan`, `tanggal_pesanan`, `total_harga`, `status_pesanan`) VALUES
(1, 1, 6, '2026-11-02 03:15:00', 80000.00, 'Selesai'),
(2, 2, 7, '2026-11-03 06:40:00', 92000.00, 'Selesai'),
(3, 3, 6, '2026-11-05 02:05:00', 75000.00, 'Diproses'),
(4, 1, 8, '2026-11-08 08:20:00', 58000.00, 'Baru'),
(5, 4, 9, '2026-11-10 04:30:00', 32000.00, 'Dibatalkan');

-- --------------------------------------------------------

--
-- Table structure for table `produk`
--

CREATE TABLE `produk` (
  `id_produk` int(11) NOT NULL,
  `nama_produk` varchar(100) NOT NULL,
  `harga` decimal(12,2) NOT NULL,
  `status_ketersediaan` varchar(10) NOT NULL DEFAULT 'Tersedia'
) ;

--
-- Dumping data for table `produk`
--

INSERT INTO `produk` (`id_produk`, `nama_produk`, `harga`, `status_ketersediaan`) VALUES
(1, 'Matcha Latte', 25000.00, 'Tersedia'),
(2, 'Matcha Coklat', 28000.00, 'Tersedia'),
(3, 'Matcha Red Velvet', 30000.00, 'Tersedia'),
(4, 'Matcha Strawberry', 32000.00, 'Tersedia'),
(5, 'Hojicha Latte', 27000.00, 'Habis');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bukti_pembayaran`
--
ALTER TABLE `bukti_pembayaran`
  ADD PRIMARY KEY (`id_pembayaran`);

--
-- Indexes for table `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  ADD PRIMARY KEY (`id_pesanan`,`id_produk`),
  ADD KEY `fk_detail_produk` (`id_produk`);

--
-- Indexes for table `karyawan`
--
ALTER TABLE `karyawan`
  ADD PRIMARY KEY (`id_pengguna`);

--
-- Indexes for table `metode_pembayaran`
--
ALTER TABLE `metode_pembayaran`
  ADD PRIMARY KEY (`id_metode`),
  ADD UNIQUE KEY `uq_metode_nama` (`nama_metode`);

--
-- Indexes for table `owner`
--
ALTER TABLE `owner`
  ADD PRIMARY KEY (`id_pengguna`);

--
-- Indexes for table `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD PRIMARY KEY (`id_pengguna`);

--
-- Indexes for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id_pembayaran`),
  ADD UNIQUE KEY `uq_pembayaran_pesanan` (`id_pesanan`),
  ADD KEY `fk_pembayaran_metode` (`id_metode`),
  ADD KEY `idx_pembayaran_status` (`status_pembayaran`),
  ADD KEY `idx_pembayaran_tanggal` (`tanggal_pembayaran`);

--
-- Indexes for table `pengguna`
--
ALTER TABLE `pengguna`
  ADD PRIMARY KEY (`id_pengguna`),
  ADD UNIQUE KEY `uq_pengguna_email` (`email`);

--
-- Indexes for table `pesanan`
--
ALTER TABLE `pesanan`
  ADD PRIMARY KEY (`id_pesanan`),
  ADD KEY `fk_pesanan_pelanggan` (`id_pelanggan`),
  ADD KEY `fk_pesanan_karyawan` (`id_karyawan`),
  ADD KEY `idx_pesanan_tanggal` (`tanggal_pesanan`),
  ADD KEY `idx_pesanan_status` (`status_pesanan`);

--
-- Indexes for table `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id_produk`),
  ADD UNIQUE KEY `uq_produk_nama` (`nama_produk`),
  ADD KEY `idx_produk_status` (`status_ketersediaan`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `metode_pembayaran`
--
ALTER TABLE `metode_pembayaran`
  MODIFY `id_metode` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id_pembayaran` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pengguna`
--
ALTER TABLE `pengguna`
  MODIFY `id_pengguna` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pesanan`
--
ALTER TABLE `pesanan`
  MODIFY `id_pesanan` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `produk`
--
ALTER TABLE `produk`
  MODIFY `id_produk` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bukti_pembayaran`
--
ALTER TABLE `bukti_pembayaran`
  ADD CONSTRAINT `fk_bukti_pembayaran` FOREIGN KEY (`id_pembayaran`) REFERENCES `pembayaran` (`id_pembayaran`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  ADD CONSTRAINT `fk_detail_pesanan` FOREIGN KEY (`id_pesanan`) REFERENCES `pesanan` (`id_pesanan`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_detail_produk` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id_produk`) ON UPDATE CASCADE;

--
-- Constraints for table `karyawan`
--
ALTER TABLE `karyawan`
  ADD CONSTRAINT `fk_karyawan_pengguna` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `owner`
--
ALTER TABLE `owner`
  ADD CONSTRAINT `fk_owner_pengguna` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD CONSTRAINT `fk_pelanggan_pengguna` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD CONSTRAINT `fk_pembayaran_metode` FOREIGN KEY (`id_metode`) REFERENCES `metode_pembayaran` (`id_metode`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pembayaran_pesanan` FOREIGN KEY (`id_pesanan`) REFERENCES `pesanan` (`id_pesanan`) ON UPDATE CASCADE;

--
-- Constraints for table `pesanan`
--
ALTER TABLE `pesanan`
  ADD CONSTRAINT `fk_pesanan_karyawan` FOREIGN KEY (`id_karyawan`) REFERENCES `karyawan` (`id_pengguna`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pesanan_pelanggan` FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id_pengguna`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
