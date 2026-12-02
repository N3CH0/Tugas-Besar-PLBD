-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 02, 2026 at 12:30 PM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_toko_ikan`
--

-- --------------------------------------------------------

--
-- Table structure for table `barang`
--

CREATE TABLE `barang` (
  `id_barang` int NOT NULL,
  `id_kategori` int NOT NULL,
  `nama_barang` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `harga_jual` decimal(12,2) NOT NULL DEFAULT '0.00',
  `stok` int NOT NULL DEFAULT '0',
  `stok_minimum` int NOT NULL DEFAULT '0'
) ;

--
-- Dumping data for table `barang`
--

INSERT INTO `barang` (`id_barang`, `id_kategori`, `nama_barang`, `harga_jual`, `stok`, `stok_minimum`) VALUES
(1, 1, 'Moley', 20000.00, 23, 5),
(2, 1, 'Cupang', 25000.00, 19, 5),
(3, 1, 'Koki Panda', 30000.00, 10, 3),
(4, 1, 'Koi', 20000.00, 7, 3),
(5, 2, 'Pakan Ikan', 3000.00, 42, 10),
(6, 3, 'Lampu Aquarium', 40000.00, 4, 2),
(7, 3, 'Pompa Aquarium', 65000.00, 2, 1),
(8, 5, 'Obat Ikan', 14000.00, 12, 3),
(9, 4, 'Batu Hias', 14000.00, 19, 5),
(10, 1, 'Seluang', 10000.00, 5, 2),
(11, 3, 'Serok', 10000.00, 3, 1),
(12, 1, 'Channa', 50000.00, 14, 2),
(13, 1, 'Peacock Bass', 200000.00, 4, 1),
(14, 3, 'Busa', 10000.00, 19, 3),
(15, 1, 'Ikan Mas', 65000.00, 8, 2);

-- --------------------------------------------------------

--
-- Table structure for table `detail_penjualan`
--

CREATE TABLE `detail_penjualan` (
  `id_penjualan` int NOT NULL,
  `id_barang` int NOT NULL,
  `jumlah` int NOT NULL,
  `harga_satuan` decimal(12,2) NOT NULL,
  `subtotal` decimal(12,2) NOT NULL
) ;

--
-- Dumping data for table `detail_penjualan`
--

INSERT INTO `detail_penjualan` (`id_penjualan`, `id_barang`, `jumlah`, `harga_satuan`, `subtotal`) VALUES
(6, 11, 1, 10000.00, 10000.00),
(7, 10, 2, 10000.00, 20000.00),
(8, 1, 1, 20000.00, 20000.00),
(9, 1, 1, 20000.00, 20000.00),
(10, 12, 1, 50000.00, 50000.00),
(11, 10, 1, 10000.00, 10000.00),
(12, 5, 4, 3000.00, 12000.00),
(13, 4, 1, 20000.00, 20000.00),
(13, 9, 1, 14000.00, 14000.00),
(14, 1, 1, 20000.00, 20000.00),
(14, 14, 1, 10000.00, 10000.00),
(15, 5, 3, 3000.00, 9000.00),
(16, 10, 1, 10000.00, 10000.00),
(17, 13, 1, 200000.00, 200000.00),
(18, 10, 3, 10000.00, 30000.00),
(19, 11, 1, 10000.00, 10000.00),
(20, 14, 1, 10000.00, 10000.00),
(21, 12, 1, 50000.00, 50000.00),
(22, 10, 1, 10000.00, 10000.00),
(23, 1, 1, 20000.00, 20000.00),
(24, 15, 1, 65000.00, 65000.00),
(25, 14, 1, 10000.00, 10000.00);

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` int NOT NULL,
  `nama_kategori` varchar(30) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `nama_kategori`) VALUES
(4, 'aksesoris'),
(1, 'ikan'),
(5, 'obat'),
(2, 'pakan'),
(3, 'perlengkapan');

-- --------------------------------------------------------

--
-- Table structure for table `pengguna`
--

CREATE TABLE `pengguna` (
  `id_pengguna` int NOT NULL,
  `nama` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `username` varchar(30) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `peran` enum('pemilik','karyawan') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'karyawan'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengguna`
--

INSERT INTO `pengguna` (`id_pengguna`, `nama`, `username`, `password`, `peran`) VALUES
(1, 'Azhar Maulani', 'pemilik', 'pemilik', 'pemilik'),
(2, 'Karyawan Toko', 'karyawan', 'karyawan', 'karyawan');

-- --------------------------------------------------------

--
-- Table structure for table `penjualan`
--

CREATE TABLE `penjualan` (
  `id_penjualan` int NOT NULL,
  `id_pengguna` int NOT NULL,
  `tanggal` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `metode_bayar` enum('tunai','transfer','qris') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'tunai',
  `total` decimal(12,2) NOT NULL DEFAULT '0.00'
) ;

--
-- Dumping data for table `penjualan`
--

INSERT INTO `penjualan` (`id_penjualan`, `id_pengguna`, `tanggal`, `metode_bayar`, `total`) VALUES
(6, 1, '2026-12-02 20:20:30', 'tunai', 10000.00),
(7, 1, '2026-12-02 20:20:53', 'tunai', 20000.00),
(8, 1, '2026-12-02 20:21:11', 'qris', 20000.00),
(9, 1, '2026-12-02 20:21:21', 'tunai', 20000.00),
(10, 1, '2026-12-02 20:21:35', 'tunai', 50000.00),
(11, 1, '2026-12-02 20:21:47', 'tunai', 10000.00),
(12, 1, '2026-12-02 20:22:17', 'tunai', 12000.00),
(13, 1, '2026-12-02 20:23:18', 'qris', 34000.00),
(14, 1, '2026-12-02 20:23:49', 'tunai', 30000.00),
(15, 1, '2026-12-02 20:24:04', 'tunai', 9000.00),
(16, 1, '2026-12-02 20:24:28', 'tunai', 10000.00),
(17, 1, '2026-12-02 20:24:38', 'transfer', 200000.00),
(18, 1, '2026-12-02 20:24:49', 'qris', 30000.00),
(19, 1, '2026-12-02 20:25:27', 'tunai', 10000.00),
(20, 1, '2026-12-02 20:25:45', 'tunai', 10000.00),
(21, 1, '2026-12-02 20:26:03', 'transfer', 50000.00),
(22, 1, '2026-12-02 20:26:23', 'tunai', 10000.00),
(23, 1, '2026-12-02 20:27:17', 'tunai', 20000.00),
(24, 1, '2026-12-02 20:27:33', 'transfer', 65000.00),
(25, 1, '2026-12-02 20:27:44', 'qris', 10000.00);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `barang`
--
ALTER TABLE `barang`
  ADD PRIMARY KEY (`id_barang`),
  ADD UNIQUE KEY `uq_barang_nama` (`nama_barang`),
  ADD KEY `fk_barang_kategori` (`id_kategori`);

--
-- Indexes for table `detail_penjualan`
--
ALTER TABLE `detail_penjualan`
  ADD PRIMARY KEY (`id_penjualan`,`id_barang`),
  ADD KEY `fk_dp_barang` (`id_barang`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`),
  ADD UNIQUE KEY `uq_kategori_nama` (`nama_kategori`);

--
-- Indexes for table `pengguna`
--
ALTER TABLE `pengguna`
  ADD PRIMARY KEY (`id_pengguna`),
  ADD UNIQUE KEY `uq_pengguna_username` (`username`);

--
-- Indexes for table `penjualan`
--
ALTER TABLE `penjualan`
  ADD PRIMARY KEY (`id_penjualan`),
  ADD KEY `fk_penjualan_pengguna` (`id_pengguna`),
  ADD KEY `idx_penjualan_tanggal` (`tanggal`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `barang`
--
ALTER TABLE `barang`
  MODIFY `id_barang` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `pengguna`
--
ALTER TABLE `pengguna`
  MODIFY `id_pengguna` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `penjualan`
--
ALTER TABLE `penjualan`
  MODIFY `id_penjualan` int NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `barang`
--
ALTER TABLE `barang`
  ADD CONSTRAINT `fk_barang_kategori` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `detail_penjualan`
--
ALTER TABLE `detail_penjualan`
  ADD CONSTRAINT `fk_dp_barang` FOREIGN KEY (`id_barang`) REFERENCES `barang` (`id_barang`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_dp_penjualan` FOREIGN KEY (`id_penjualan`) REFERENCES `penjualan` (`id_penjualan`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `penjualan`
--
ALTER TABLE `penjualan`
  ADD CONSTRAINT `fk_penjualan_pengguna` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`) ON DELETE RESTRICT ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
