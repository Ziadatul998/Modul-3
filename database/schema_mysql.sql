-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Dec 03, 2026 at 11:07 AM
-- Server version: 8.4.7
-- PHP Version: 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `fuzzy_cabai`
--

-- --------------------------------------------------------

--
-- Table structure for table `aturan`
--

DROP TABLE IF EXISTS `aturan`;
CREATE TABLE IF NOT EXISTS `aturan` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `panjang_id` int UNSIGNED NOT NULL,
  `kesegaran_id` int UNSIGNED NOT NULL,
  `cacat_id` int UNSIGNED NOT NULL,
  `harga_id` int UNSIGNED NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kode` (`kode`),
  UNIQUE KEY `uq_kombinasi` (`panjang_id`,`kesegaran_id`,`cacat_id`),
  KEY `kesegaran_id` (`kesegaran_id`),
  KEY `cacat_id` (`cacat_id`),
  KEY `harga_id` (`harga_id`)
) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `aturan`
--

INSERT INTO `aturan` (`id`, `kode`, `panjang_id`, `kesegaran_id`, `cacat_id`, `harga_id`) VALUES
(1, 'R1', 1, 6, 7, 10),
(2, 'R2', 1, 6, 8, 10),
(3, 'R3', 1, 6, 9, 10),
(4, 'R4', 2, 6, 7, 10),
(5, 'R5', 2, 6, 8, 10),
(6, 'R6', 2, 6, 9, 10),
(7, 'R7', 3, 6, 7, 11),
(8, 'R8', 3, 6, 8, 10),
(9, 'R9', 3, 6, 9, 10),
(10, 'R10', 1, 5, 7, 11),
(11, 'R11', 1, 5, 8, 10),
(12, 'R12', 1, 5, 9, 10),
(13, 'R13', 2, 5, 7, 11),
(14, 'R14', 2, 5, 8, 11),
(15, 'R15', 2, 5, 9, 10),
(16, 'R16', 3, 5, 7, 12),
(17, 'R17', 3, 5, 8, 11),
(18, 'R18', 3, 5, 9, 10),
(19, 'R19', 1, 4, 7, 11),
(20, 'R20', 1, 4, 8, 11),
(21, 'R21', 1, 4, 9, 10),
(22, 'R22', 2, 4, 7, 12),
(23, 'R23', 2, 4, 8, 11),
(24, 'R24', 2, 4, 9, 11),
(25, 'R25', 3, 4, 7, 12),
(26, 'R26', 3, 4, 8, 12),
(27, 'R27', 3, 4, 9, 11);

-- --------------------------------------------------------

--
-- Table structure for table `himpunan`
--

DROP TABLE IF EXISTS `himpunan`;
CREATE TABLE IF NOT EXISTS `himpunan` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `variabel_id` int UNSIGNED NOT NULL,
  `label` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `urutan` tinyint NOT NULL,
  `a` decimal(12,2) NOT NULL,
  `b` decimal(12,2) NOT NULL,
  `c` decimal(12,2) NOT NULL,
  `d` decimal(12,2) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_var_label` (`variabel_id`,`label`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `himpunan`
--

INSERT INTO `himpunan` (`id`, `variabel_id`, `label`, `urutan`, `a`, `b`, `c`, `d`) VALUES
(1, 1, 'Kecil', 1, 0.00, 0.00, 3.00, 6.00),
(2, 1, 'Sedang', 2, 5.00, 7.00, 7.00, 9.00),
(3, 1, 'Besar', 3, 8.00, 12.00, 14.00, 14.00),
(4, 2, 'Sangat Segar', 1, 0.00, 0.00, 0.50, 1.50),
(5, 2, 'Cukup Segar', 2, 0.50, 1.50, 1.50, 3.00),
(6, 2, 'Layu', 3, 2.00, 3.50, 7.00, 7.00),
(7, 3, 'Sedikit', 1, 0.00, 0.00, 5.00, 10.00),
(8, 3, 'Sedang', 2, 8.00, 16.00, 16.00, 25.00),
(9, 3, 'Banyak', 3, 20.00, 30.00, 50.00, 50.00),
(10, 4, 'Murah', 1, 15000.00, 15000.00, 18000.00, 25000.00),
(11, 4, 'Sedang', 2, 22000.00, 30000.00, 30000.00, 38000.00),
(12, 4, 'Mahal', 3, 35000.00, 42000.00, 50000.00, 50000.00);

-- --------------------------------------------------------

--
-- Table structure for table `kasus_uji`
--

DROP TABLE IF EXISTS `kasus_uji`;
CREATE TABLE IF NOT EXISTS `kasus_uji` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `panjang` decimal(6,2) NOT NULL,
  `kesegaran` decimal(6,2) NOT NULL,
  `cacat` decimal(6,2) NOT NULL,
  `harga_aktual` decimal(12,2) NOT NULL,
  `keterangan` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  PRIMARY KEY (`id`),
  UNIQUE KEY `kode` (`kode`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kasus_uji`
--

INSERT INTO `kasus_uji` (`id`, `kode`, `panjang`, `kesegaran`, `cacat`, `harga_aktual`, `keterangan`) VALUES
(1, 'K01', 12.00, 0.30, 2.00, 41500.00, 'Panen baru, besar, mulus'),
(2, 'K02', 11.50, 0.50, 4.00, 42000.00, 'Besar, sangat segar, cacat sedikit'),
(3, 'K03', 10.00, 0.80, 6.00, 39500.00, 'Besar, segar, cacat sedikit'),
(4, 'K04', 9.00, 1.00, 8.00, 39500.00, 'Sedang-besar, segar'),
(5, 'K05', 8.30, 1.20, 9.00, 34500.00, 'Hampir prima, cacat awal'),
(6, 'K06', 7.00, 1.50, 12.00, 32500.00, 'Ukuran sedang, cukup segar'),
(7, 'K07', 7.50, 2.20, 14.00, 32000.00, 'Sedang, mulai layu'),
(8, 'K08', 6.00, 1.00, 22.00, 32000.00, 'Segar tetapi cacat banyak'),
(9, 'K09', 5.00, 2.50, 18.00, 29500.00, 'Kecil-sedang, mulai layu'),
(10, 'K10', 4.00, 1.20, 10.00, 34000.00, 'Kecil, cukup segar'),
(11, 'K11', 3.00, 0.50, 5.00, 38000.00, 'Kecil tetapi sangat segar'),
(12, 'K12', 11.00, 2.80, 6.00, 36000.00, 'Besar tetapi hampir layu'),
(13, 'K13', 8.00, 3.50, 20.00, 27500.00, 'Layu, cacat sedang-banyak'),
(14, 'K14', 4.00, 4.50, 30.00, 20000.00, 'Kecil, layu, cacat banyak'),
(15, 'K15', 2.50, 5.00, 35.00, 17000.00, 'Kualitas sangat rendah'),
(16, 'K16', 9.50, 0.40, 28.00, 34000.00, 'Segar, besar, cacat banyak'),
(17, 'K17', 10.50, 1.60, 15.00, 33000.00, 'Besar, cukup segar, cacat sedang'),
(18, 'K18', 6.50, 0.70, 3.00, 40500.00, 'Sedang, segar, mulus');

-- --------------------------------------------------------

--
-- Table structure for table `riwayat_prediksi`
--

DROP TABLE IF EXISTS `riwayat_prediksi`;
CREATE TABLE IF NOT EXISTS `riwayat_prediksi` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `waktu` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `panjang` decimal(6,2) NOT NULL,
  `kesegaran` decimal(6,2) NOT NULL,
  `cacat` decimal(6,2) NOT NULL,
  `harga` decimal(12,2) NOT NULL,
  `kategori` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alpha_murah` decimal(6,4) NOT NULL,
  `alpha_sedang` decimal(6,4) NOT NULL,
  `alpha_mahal` decimal(6,4) NOT NULL,
  `aturan_aktif` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `riwayat_prediksi`
--

INSERT INTO `riwayat_prediksi` (`id`, `waktu`, `panjang`, `kesegaran`, `cacat`, `harga`, `kategori`, `alpha_murah`, `alpha_sedang`, `alpha_mahal`, `aturan_aktif`) VALUES
(1, '2026-11-24 05:23:58', 12.30, 3.10, 5.00, 30000.00, 'Sedang', 0.0000, 0.7333, 0.0000, 'R7');

-- --------------------------------------------------------

--
-- Table structure for table `variabel`
--

DROP TABLE IF EXISTS `variabel`;
CREATE TABLE IF NOT EXISTS `variabel` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `satuan` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `peran` enum('input','output') COLLATE utf8mb4_unicode_ci NOT NULL,
  `semesta_min` decimal(12,2) NOT NULL,
  `semesta_maks` decimal(12,2) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kode` (`kode`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `variabel`
--

INSERT INTO `variabel` (`id`, `kode`, `nama`, `satuan`, `peran`, `semesta_min`, `semesta_maks`) VALUES
(1, 'panjang', 'Ukuran Panjang Cabai', 'cm', 'input', 0.00, 14.00),
(2, 'kesegaran', 'Tingkat Kesegaran', 'hari setelah panen', 'input', 0.00, 7.00),
(3, 'cacat', 'Persentase Cacat / Bintik Hitam', '%', 'input', 0.00, 50.00),
(4, 'harga', 'Harga Jual Cabai', 'Rp/kg', 'output', 15000.00, 50000.00);

--
-- Constraints for dumped tables
--

--
-- Constraints for table `aturan`
--
ALTER TABLE `aturan`
  ADD CONSTRAINT `aturan_ibfk_1` FOREIGN KEY (`panjang_id`) REFERENCES `himpunan` (`id`),
  ADD CONSTRAINT `aturan_ibfk_2` FOREIGN KEY (`kesegaran_id`) REFERENCES `himpunan` (`id`),
  ADD CONSTRAINT `aturan_ibfk_3` FOREIGN KEY (`cacat_id`) REFERENCES `himpunan` (`id`),
  ADD CONSTRAINT `aturan_ibfk_4` FOREIGN KEY (`harga_id`) REFERENCES `himpunan` (`id`);

--
-- Constraints for table `himpunan`
--
ALTER TABLE `himpunan`
  ADD CONSTRAINT `fk_him_var` FOREIGN KEY (`variabel_id`) REFERENCES `variabel` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
