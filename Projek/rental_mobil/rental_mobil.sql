-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: May 25, 2026 at 02:30 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `rental_mobil`
--

-- --------------------------------------------------------

--
-- Table structure for table `mobil`
--

CREATE TABLE `mobil` (
  `id` int NOT NULL,
  `nama_mobil` varchar(100) DEFAULT NULL,
  `harga` int DEFAULT NULL,
  `gambar` varchar(100) DEFAULT NULL,
  `status` varchar(20) DEFAULT NULL,
  `merk` varchar(50) DEFAULT NULL,
  `tahun` int DEFAULT NULL,
  `bahan_bakar` varchar(20) DEFAULT NULL,
  `transmisi` varchar(20) DEFAULT NULL,
  `kursi` int DEFAULT NULL,
  `deskripsi` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `mobil`
--

INSERT INTO `mobil` (`id`, `nama_mobil`, `harga`, `gambar`, `status`, `merk`, `tahun`, `bahan_bakar`, `transmisi`, `kursi`, `deskripsi`) VALUES
(1, 'Toyota Avanza', 350000, 'avanza.jpg', 'Tersedia', NULL, NULL, NULL, NULL, NULL, NULL),
(2, 'Mitsubishi Xpander', 400000, 'xpander.jpg', 'Tersedia', 'Mitsubishi', 2020, 'Solar', 'Manual', 8, ''),
(3, 'Toyota Innova', 500000, 'innova.jpg', 'Tersedia', NULL, NULL, NULL, NULL, NULL, NULL),
(4, 'Toyota Avanza', 350000, 'avanza.jpg', 'Tersedia', NULL, NULL, NULL, NULL, NULL, NULL),
(5, 'Mitsubishi Xpander', 400000, 'xpander.jpg', 'Tersedia', NULL, NULL, NULL, NULL, NULL, NULL),
(6, 'Toyota Innova', 500000, 'innova.jpg', 'Tersedia', NULL, NULL, NULL, NULL, NULL, NULL),
(9, 'icikiwir', 500000, 'icikiwir.jpg', 'Tersedia', NULL, NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `sewa`
--

CREATE TABLE `sewa` (
  `id` int NOT NULL,
  `nama_penyewa` varchar(100) DEFAULT NULL,
  `mobil_id` int DEFAULT NULL,
  `tanggal_sewa` date DEFAULT NULL,
  `tanggal_kembali` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `transaksi`
--

CREATE TABLE `transaksi` (
  `id` int NOT NULL,
  `id_mobil` int DEFAULT NULL,
  `nama_penyewa` varchar(100) DEFAULT NULL,
  `tanggal_sewa` date DEFAULT NULL,
  `lama_sewa` int DEFAULT NULL,
  `total_harga` int DEFAULT NULL,
  `status` varchar(20) DEFAULT NULL,
  `status_pembayaran` varchar(20) DEFAULT NULL,
  `bukti_transfer` varchar(100) DEFAULT NULL,
  `kode_invoice` varchar(50) DEFAULT NULL,
  `tanggal_kembali` date DEFAULT NULL,
  `id_user` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `transaksi`
--

INSERT INTO `transaksi` (`id`, `id_mobil`, `nama_penyewa`, `tanggal_sewa`, `lama_sewa`, `total_harga`, `status`, `status_pembayaran`, `bukti_transfer`, `kode_invoice`, `tanggal_kembali`, `id_user`) VALUES
(1, 3, 'zidan', '2026-03-29', 5, 2500000, 'Selesai', NULL, NULL, NULL, NULL, NULL),
(3, 5, 'blud', '2026-03-29', 2, 800000, 'Selesai', 'Lunas', 'ENDFIELD_SHARE_1770381889.png', 'INV-1774762092', '2026-03-31', NULL),
(4, 4, 'blud', '2026-03-30', 3, 1050000, 'Selesai', 'Lunas', 'ENDFIELD_SHARE_1770381889.png', 'INV-1774856196', '2026-04-02', NULL),
(5, 5, 'bepe', '2026-03-30', 3, 1200000, 'Selesai', 'Lunas', 'ENDFIELD_SHARE_1770381948.png', 'INV-1774863467', '2026-04-02', 4),
(7, 1, 'bepe', '2026-04-04', 4, 1400000, 'Selesai', 'Lunas', '', 'INV-1774868621', '2026-04-08', 4),
(8, 2, 'bepe', '2026-04-02', 4, 1600000, 'Selesai', 'Lunas', '', 'INV-1774870922', '2026-04-06', 4),
(9, 3, 'bepe', '2026-03-30', 3, 1500000, 'Selesai', 'Lunas', '', 'INV-1774871363', '2026-04-02', 4),
(10, 2, 'bepe', '2026-03-31', 2, 800000, 'Selesai', 'Belum Bayar', '', 'INV-1774917907', '2026-04-02', 4),
(11, 4, 'bepe', '2026-03-31', 4, 1400000, 'Selesai', 'Lunas', '', 'INV-1774918877', '2026-04-04', 4),
(12, 3, 'bepe', '2026-04-16', 4, 2000000, 'Selesai', 'Belum Bayar', '', 'INV-1776319536', '2026-04-20', 4),
(13, 4, 'bepe', '2026-04-16', 1, 350000, 'Selesai', 'Belum Bayar', '', 'INV-1776322224', '2026-04-17', 4),
(14, 5, 'bepe', '2026-04-16', 1, 400000, 'Selesai', 'Belum Bayar', '', 'INV-1776323076', '2026-04-17', 4),
(15, 1, 'bepe', '2026-04-16', 1, 350000, 'Selesai', 'Belum Bayar', '', 'INV-1776324654', '2026-04-17', 4),
(16, 1, 'bepe', '2026-04-16', 1, 350000, 'Selesai', 'Belum Bayar', '', 'INV-1776324918', '2026-04-17', 4),
(18, 2, 'bepe', '2026-04-27', 2, 800000, 'Selesai', 'Belum Bayar', '', 'INV-1777258953', '2026-04-29', 4),
(19, 5, 'bepe', '2026-05-20', 1, 400000, 'Selesai', 'Belum Bayar', '', 'INV-1778548650', '2026-05-21', 4),
(20, 2, 'bepe', '2026-05-14', 2, 800000, 'Selesai', 'Belum Bayar', '', 'INV-1778549105', '2026-05-16', 4);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `reset_token` varchar(255) DEFAULT NULL,
  `reset_expires` datetime DEFAULT NULL,
  `role` varchar(20) DEFAULT NULL,
  `telepon` varchar(20) DEFAULT NULL,
  `alamat` text,
  `tanggal_lahir` date DEFAULT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') DEFAULT NULL,
  `no_ktp` varchar(20) DEFAULT NULL,
  `foto_ktp` varchar(255) DEFAULT NULL,
  `no_sim` varchar(20) DEFAULT NULL,
  `foto_sim` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `username`, `password`, `email`, `reset_token`, `reset_expires`, `role`, `telepon`, `alamat`, `tanggal_lahir`, `jenis_kelamin`, `no_ktp`, `foto_ktp`, `no_sim`, `foto_sim`) VALUES
(3, 'blud', 'blud', '123', NULL, NULL, NULL, 'user', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(4, 'bepe', 'bepe123', '123', NULL, NULL, NULL, 'user', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(5, 'zidan', 'admin', '123', NULL, NULL, NULL, 'admin', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `mobil`
--
ALTER TABLE `mobil`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sewa`
--
ALTER TABLE `sewa`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `mobil`
--
ALTER TABLE `mobil`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `sewa`
--
ALTER TABLE `sewa`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
