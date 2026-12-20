-- MariaDB dump 10.19  Distrib 10.11.14-MariaDB, for debian-linux-gnu (x86_64)
--
-- Host: localhost    Database: genius_stall
-- ------------------------------------------------------
-- Server version	10.11.14-MariaDB-0ubuntu0.24.04.1

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Current Database: `genius_stall`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `genius_stall` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */;

USE `genius_stall`;

--
-- Table structure for table `detail_pesanan`
--

DROP TABLE IF EXISTS `detail_pesanan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `detail_pesanan` (
  `id_pesanan` int(11) NOT NULL,
  `id_produk` int(11) NOT NULL,
  `jenis_susu` varchar(20) DEFAULT NULL,
  `jumlah` int(11) NOT NULL,
  `harga_satuan` decimal(12,2) NOT NULL,
  `subtotal` decimal(12,2) NOT NULL,
  PRIMARY KEY (`id_pesanan`,`id_produk`),
  KEY `fk_detail_produk` (`id_produk`),
  CONSTRAINT `fk_detail_pesanan` FOREIGN KEY (`id_pesanan`) REFERENCES `pesanan` (`id_pesanan`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_detail_produk` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id_produk`) ON UPDATE CASCADE,
  CONSTRAINT `chk_detail_susu` CHECK (`jenis_susu` is null or `jenis_susu` in ('Oat Milk','Full Cream')),
  CONSTRAINT `chk_detail_jumlah` CHECK (`jumlah` >= 1),
  CONSTRAINT `chk_detail_harga` CHECK (`harga_satuan` > 0),
  CONSTRAINT `chk_detail_subtotal` CHECK (abs(`subtotal` - `jumlah` * `harga_satuan`) < 0.01)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `detail_pesanan`
--

LOCK TABLES `detail_pesanan` WRITE;
/*!40000 ALTER TABLE `detail_pesanan` DISABLE KEYS */;
INSERT INTO `detail_pesanan` VALUES
(1,1,'Oat Milk',2,25000.00,50000.00),
(1,3,'Full Cream',1,30000.00,30000.00),
(2,2,'Full Cream',1,28000.00,28000.00),
(2,4,NULL,2,32000.00,64000.00),
(3,1,'Oat Milk',3,25000.00,75000.00),
(4,2,'Oat Milk',1,28000.00,28000.00),
(4,3,'Oat Milk',1,30000.00,30000.00),
(5,4,'Full Cream',1,32000.00,32000.00),
(8,2,'Full Cream',1,28000.00,28000.00),
(9,4,'Full Cream',1,32000.00,32000.00),
(10,6,'Oat Milk',1,10000.00,10000.00);
/*!40000 ALTER TABLE `detail_pesanan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `metode_pembayaran`
--

DROP TABLE IF EXISTS `metode_pembayaran`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `metode_pembayaran` (
  `id_metode` int(11) NOT NULL AUTO_INCREMENT,
  `nama_metode` varchar(20) NOT NULL,
  PRIMARY KEY (`id_metode`),
  UNIQUE KEY `uq_metode_nama` (`nama_metode`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `metode_pembayaran`
--

LOCK TABLES `metode_pembayaran` WRITE;
/*!40000 ALTER TABLE `metode_pembayaran` DISABLE KEYS */;
INSERT INTO `metode_pembayaran` VALUES
(1,'Cash'),
(5,'Debit'),
(4,'E-Wallet'),
(2,'QRIS'),
(3,'Transfer');
/*!40000 ALTER TABLE `metode_pembayaran` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pelanggan`
--

DROP TABLE IF EXISTS `pelanggan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pelanggan` (
  `id_pelanggan` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `no_telp` varchar(20) DEFAULT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_pelanggan`),
  CONSTRAINT `chk_pelanggan_telp` CHECK (`no_telp` is null or `no_telp` regexp '^[+0][0-9]{8,13}$')
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pelanggan`
--

LOCK TABLES `pelanggan` WRITE;
/*!40000 ALTER TABLE `pelanggan` DISABLE KEYS */;
INSERT INTO `pelanggan` VALUES
(1,'Alya Rahmawati','081234560001','Jl. Dramaga Raya No. 10, Bogor'),
(2,'Bima Prasetyo','081234560002','Jl. Babakan Tengah No. 22, Bogor'),
(3,'Citra Lestari','081234560003','Jl. Raya Pajajaran No. 5, Bogor'),
(4,'Dimas Anggara','+6281234560004','Jl. Margonda Raya No. 88, Depok'),
(5,'Eka Putri','081234560005','Jl. Ahmad Yani No. 14, Bogor');
/*!40000 ALTER TABLE `pelanggan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pembayaran`
--

DROP TABLE IF EXISTS `pembayaran`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pembayaran` (
  `id_pembayaran` int(11) NOT NULL AUTO_INCREMENT,
  `id_pesanan` int(11) NOT NULL,
  `id_metode` int(11) DEFAULT NULL,
  `kode_pembayaran` varchar(30) NOT NULL,
  `tanggal_bayar` timestamp NULL DEFAULT NULL,
  `jumlah_bayar` decimal(12,2) NOT NULL,
  `status_bayar` varchar(25) NOT NULL DEFAULT 'Belum Bayar',
  PRIMARY KEY (`id_pembayaran`),
  UNIQUE KEY `uq_pembayaran_pesanan` (`id_pesanan`),
  UNIQUE KEY `uq_pembayaran_kode` (`kode_pembayaran`),
  KEY `fk_pembayaran_metode` (`id_metode`),
  KEY `idx_pembayaran_status` (`status_bayar`),
  KEY `idx_pembayaran_tanggal` (`tanggal_bayar`),
  CONSTRAINT `fk_pembayaran_metode` FOREIGN KEY (`id_metode`) REFERENCES `metode_pembayaran` (`id_metode`) ON UPDATE CASCADE,
  CONSTRAINT `fk_pembayaran_pesanan` FOREIGN KEY (`id_pesanan`) REFERENCES `pesanan` (`id_pesanan`) ON UPDATE CASCADE,
  CONSTRAINT `chk_bayar_jumlah` CHECK (`jumlah_bayar` >= 0),
  CONSTRAINT `chk_bayar_status` CHECK (`status_bayar` in ('Belum Bayar','Lunas','Gagal'))
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pembayaran`
--

LOCK TABLES `pembayaran` WRITE;
/*!40000 ALTER TABLE `pembayaran` DISABLE KEYS */;
INSERT INTO `pembayaran` VALUES
(1,1,2,'071440fbcd996a9c','2026-11-02 03:18:00',80000.00,'Lunas'),
(2,2,1,'6c5ded34f06cfc4a','2026-11-03 06:45:00',92000.00,'Lunas'),
(3,3,2,'3750a334d15f2c05','2026-12-20 11:15:39',75000.00,'Lunas'),
(4,4,4,'543f84848f6c715c','2026-12-20 11:30:25',58000.00,'Lunas'),
(5,5,3,'7c39efc3256a70fb','2026-11-10 04:35:00',32000.00,'Gagal'),
(8,8,NULL,'8a2f47d7d72d2d0d',NULL,28000.00,'Belum Bayar'),
(9,9,NULL,'842fedc3b0be7cdc',NULL,32000.00,'Belum Bayar'),
(10,10,NULL,'408fdcd8835d5482',NULL,10000.00,'Belum Bayar');
/*!40000 ALTER TABLE `pembayaran` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pengguna`
--

DROP TABLE IF EXISTS `pengguna`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pengguna` (
  `id_pengguna` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `no_telp` varchar(20) DEFAULT NULL,
  `peran` varchar(20) NOT NULL,
  `jabatan` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id_pengguna`),
  CONSTRAINT `chk_pengguna_telp` CHECK (`no_telp` is null or `no_telp` regexp '^[+0][0-9]{8,13}$'),
  CONSTRAINT `chk_pengguna_peran` CHECK (`peran` = 'Karyawan')
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pengguna`
--

LOCK TABLES `pengguna` WRITE;
/*!40000 ALTER TABLE `pengguna` DISABLE KEYS */;
INSERT INTO `pengguna` VALUES
(6,'Farhan Maulana','081234560006','Karyawan','Barista'),
(7,'Gita Savitri','081234560007','Karyawan','Kasir'),
(8,'Hendra Wijaya','081234560008','Karyawan','Barista'),
(9,'Intan Permata','081234560009','Karyawan','Kasir'),
(10,'Joko Santoso','081234560010','Karyawan','Admin Pesanan');
/*!40000 ALTER TABLE `pengguna` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pesanan`
--

DROP TABLE IF EXISTS `pesanan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pesanan` (
  `id_pesanan` int(11) NOT NULL AUTO_INCREMENT,
  `id_pelanggan` int(11) NOT NULL,
  `id_pengguna` int(11) NOT NULL,
  `tanggal` timestamp NOT NULL DEFAULT current_timestamp(),
  `total_harga` decimal(12,2) NOT NULL DEFAULT 0.00,
  `status_pesanan` varchar(15) NOT NULL DEFAULT 'Baru',
  PRIMARY KEY (`id_pesanan`),
  KEY `idx_pesanan_pelanggan` (`id_pelanggan`),
  KEY `idx_pesanan_pengguna` (`id_pengguna`),
  KEY `idx_pesanan_tanggal` (`tanggal`),
  KEY `idx_pesanan_status` (`status_pesanan`),
  CONSTRAINT `fk_pesanan_pelanggan` FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id_pelanggan`) ON UPDATE CASCADE,
  CONSTRAINT `fk_pesanan_pengguna` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`) ON UPDATE CASCADE,
  CONSTRAINT `chk_pesanan_total` CHECK (`total_harga` >= 0),
  CONSTRAINT `chk_pesanan_status` CHECK (`status_pesanan` in ('Baru','Diproses','Selesai','Dibatalkan'))
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pesanan`
--

LOCK TABLES `pesanan` WRITE;
/*!40000 ALTER TABLE `pesanan` DISABLE KEYS */;
INSERT INTO `pesanan` VALUES
(1,1,6,'2026-11-02 03:15:00',80000.00,'Selesai'),
(2,2,7,'2026-11-03 06:40:00',92000.00,'Selesai'),
(3,3,6,'2026-11-05 02:05:00',75000.00,'Diproses'),
(4,1,8,'2026-11-08 08:20:00',58000.00,'Diproses'),
(5,4,9,'2026-11-10 04:30:00',32000.00,'Dibatalkan'),
(8,3,6,'2026-11-30 09:16:48',28000.00,'Baru'),
(9,2,7,'2026-11-30 09:19:58',32000.00,'Baru'),
(10,1,6,'2026-12-02 06:57:06',10000.00,'Baru');
/*!40000 ALTER TABLE `pesanan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `produk`
--

DROP TABLE IF EXISTS `produk`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `produk` (
  `id_produk` int(11) NOT NULL AUTO_INCREMENT,
  `nama_produk` varchar(100) NOT NULL,
  `harga` decimal(12,2) NOT NULL,
  `status_ketersediaan` varchar(10) NOT NULL DEFAULT 'Tersedia',
  PRIMARY KEY (`id_produk`),
  UNIQUE KEY `uq_produk_nama` (`nama_produk`),
  KEY `idx_produk_status` (`status_ketersediaan`),
  CONSTRAINT `chk_produk_harga` CHECK (`harga` > 0),
  CONSTRAINT `chk_produk_status` CHECK (`status_ketersediaan` in ('Tersedia','Habis'))
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `produk`
--

LOCK TABLES `produk` WRITE;
/*!40000 ALTER TABLE `produk` DISABLE KEYS */;
INSERT INTO `produk` VALUES
(1,'Matcha Latte',27000.00,'Tersedia'),
(2,'Matcha Coklat',28000.00,'Tersedia'),
(3,'Matcha Red Velvet',30000.00,'Tersedia'),
(4,'Matcha Strawberry',32000.00,'Tersedia'),
(5,'Hojicha Latte',27000.00,'Habis'),
(6,'Genius Matcha',10000.00,'Tersedia'),
(10,'Matchacih',15000.00,'Tersedia');
/*!40000 ALTER TABLE `produk` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-20 17:05:02
