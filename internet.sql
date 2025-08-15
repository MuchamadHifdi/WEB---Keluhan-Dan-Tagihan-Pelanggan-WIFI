-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 09, 2024 at 03:22 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `internet`
--

-- --------------------------------------------------------

--
-- Table structure for table `tb_bulan`
--

CREATE TABLE `tb_bulan` (
  `id_bulan` varchar(2) NOT NULL,
  `bulan` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tb_bulan`
--

INSERT INTO `tb_bulan` (`id_bulan`, `bulan`) VALUES
('01', 'Januari'),
('02', 'Februari'),
('03', 'Maret'),
('04', 'April'),
('05', 'Mei'),
('06', 'Juni'),
('07', 'Juli'),
('08', 'Agustus'),
('09', 'September'),
('10', 'Oktober'),
('11', 'November'),
('12', 'Desember');

-- --------------------------------------------------------

--
-- Table structure for table `tb_keluhanplg`
--

CREATE TABLE `tb_keluhanplg` (
  `id_keluhan` int(11) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `alamat` text NOT NULL,
  `keluhan` text NOT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'Menunggu',
  `tanggal_keluhan` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_keluhanplg`
--

INSERT INTO `tb_keluhanplg` (`id_keluhan`, `nama`, `alamat`, `keluhan`, `status`, `tanggal_keluhan`) VALUES
(1, 'pelanggan1', 'alamat plg 1', 'wayawwwwww', 'Selesai', '2024-11-19 19:19:55'),
(2, 'pelanggan1', 'alamat plg 1', 'wayawwwwww', 'Selesai', '2024-11-19 19:19:55'),
(3, 'pelanggan1', 'alamat plg 1', 'testttt', 'Menunggu', '2024-11-19 19:19:55'),
(4, 'pelanggan1', 'alamat plg 1', 'laggggg gaa sihhh', 'Menunggu', '2024-11-19 19:25:08'),
(5, 'pelanggan1', 'alamat plg 1', 'laggggg gaa sihhh', 'Menunggu', '2024-11-19 20:11:02'),
(6, 'pelanggan2', 'alamat plg 2', 'wifinya lagg banget pak tolong perbaiki', 'Diproses', '2024-11-19 20:32:29'),
(7, 'pelanggan2', 'alamat plg 2', 'lagggg', 'Selesai', '2024-11-19 20:38:51'),
(8, 'pelanggan1', 'alamat plg 1', 'hshsh', 'Menunggu', '2024-11-20 14:52:05'),
(9, 'pelanggan1', 'alamat plg 1', 'hshsh', 'Menunggu', '2024-11-20 14:54:11'),
(10, 'pelanggan1', 'alamat plg 1', 'lag banget', 'Menunggu', '2024-11-20 14:56:14'),
(11, 'pelanggan1', 'alamat plg 1', 'lag banget', 'Menunggu', '2024-11-20 14:56:45');

-- --------------------------------------------------------

--
-- Table structure for table `tb_paket`
--

CREATE TABLE `tb_paket` (
  `id_paket` varchar(6) NOT NULL,
  `paket` varchar(20) NOT NULL,
  `tarif` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tb_paket`
--

INSERT INTO `tb_paket` (`id_paket`, `paket`, `tarif`) VALUES
('P001', '10 Mbps', 130000),
('P002', '15 Mbps', 165000),
('P003', '20 Mbps', 220000),
('P004', '25 Mbps', 260000);

-- --------------------------------------------------------

--
-- Table structure for table `tb_pelanggan`
--

CREATE TABLE `tb_pelanggan` (
  `id_pelanggan` varchar(6) NOT NULL,
  `nama` varchar(20) NOT NULL,
  `alamat` text NOT NULL,
  `no_hp` varchar(15) NOT NULL,
  `email` varchar(30) NOT NULL,
  `password` varchar(15) NOT NULL,
  `level` varchar(5) NOT NULL DEFAULT 'PLG',
  `id_paket` varchar(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tb_pelanggan`
--

INSERT INTO `tb_pelanggan` (`id_pelanggan`, `nama`, `alamat`, `no_hp`, `email`, `password`, `level`, `id_paket`) VALUES
('C001', 'pelanggan1', 'alamat plg 1', '6289987789098', 'pelanggan1@gmail.com', 'pelanggan1', 'PLG', 'P001'),
('C002', 'pelanggan2', 'alamat plg 2', '089987789098', 'pelanggan2@gmail.com', 'pelanggan2', 'PLG', 'P002'),
('C003', 'pelanggan3', 'alamat pelanggan 3', '6287789987654', 'pelanggan3@gmail.com', 'pelanggan3', 'PLG', 'P003');

-- --------------------------------------------------------

--
-- Table structure for table `tb_pengguna`
--

CREATE TABLE `tb_pengguna` (
  `id_pengguna` int(11) NOT NULL,
  `nama_pengguna` varchar(20) NOT NULL,
  `username` varchar(20) NOT NULL,
  `password` varchar(20) NOT NULL,
  `level` varchar(50) NOT NULL DEFAULT 'Administrator'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tb_pengguna`
--

INSERT INTO `tb_pengguna` (`id_pengguna`, `nama_pengguna`, `username`, `password`, `level`) VALUES
(3, 'Admin AZZAM NET', 'admin', 'admin', 'Administrator'),
(4, 'Teknisi AZZAM NET', 'teknisi', 'teknisi1', 'Teknisi');

-- --------------------------------------------------------

--
-- Table structure for table `tb_tagihan`
--

CREATE TABLE `tb_tagihan` (
  `id_tagihan` int(11) NOT NULL,
  `bulan` varchar(3) NOT NULL,
  `tahun` year(4) NOT NULL,
  `id_pelanggan` varchar(6) NOT NULL,
  `tagihan` int(11) NOT NULL,
  `status` enum('BL','LS') NOT NULL,
  `tgl_bayar` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tb_tagihan`
--

INSERT INTO `tb_tagihan` (`id_tagihan`, `bulan`, `tahun`, `id_pelanggan`, `tagihan`, `status`, `tgl_bayar`) VALUES
(36, '03', '2024', 'C003', 220000, 'BL', '0000-00-00'),
(37, '12', '2024', 'C001', 130000, 'BL', '0000-00-00'),
(38, '12', '2024', 'C002', 165000, 'BL', '0000-00-00'),
(39, '12', '2024', 'C003', 220000, 'BL', '0000-00-00'),
(40, '01', '2024', 'C001', 130000, 'BL', '0000-00-00'),
(41, '01', '2024', 'C002', 165000, 'BL', '0000-00-00'),
(42, '01', '2024', 'C003', 220000, 'BL', '0000-00-00'),
(43, '12', '2024', 'C001', 130000, 'BL', '0000-00-00'),
(44, '12', '2024', 'C002', 165000, 'BL', '0000-00-00'),
(45, '12', '2024', 'C003', 220000, 'BL', '0000-00-00'),
(46, '02', '2024', 'C001', 130000, 'LS', '2024-11-23'),
(47, '02', '2024', 'C002', 165000, 'LS', '2024-11-23'),
(48, '02', '2024', 'C003', 220000, 'BL', '0000-00-00'),
(49, '02', '2024', 'C001', 130000, 'LS', '2024-11-23'),
(50, '02', '2024', 'C002', 165000, 'LS', '2024-11-24'),
(51, '02', '2024', 'C003', 220000, 'BL', '0000-00-00'),
(52, '11', '2024', 'C001', 130000, 'BL', '0000-00-00'),
(53, '11', '2024', 'C002', 165000, 'BL', '0000-00-00'),
(54, '11', '2024', 'C003', 220000, 'BL', '0000-00-00');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tb_bulan`
--
ALTER TABLE `tb_bulan`
  ADD PRIMARY KEY (`id_bulan`);

--
-- Indexes for table `tb_keluhanplg`
--
ALTER TABLE `tb_keluhanplg`
  ADD PRIMARY KEY (`id_keluhan`);

--
-- Indexes for table `tb_paket`
--
ALTER TABLE `tb_paket`
  ADD PRIMARY KEY (`id_paket`);

--
-- Indexes for table `tb_pelanggan`
--
ALTER TABLE `tb_pelanggan`
  ADD PRIMARY KEY (`id_pelanggan`),
  ADD KEY `id_kamar` (`id_paket`);

--
-- Indexes for table `tb_pengguna`
--
ALTER TABLE `tb_pengguna`
  ADD PRIMARY KEY (`id_pengguna`);

--
-- Indexes for table `tb_tagihan`
--
ALTER TABLE `tb_tagihan`
  ADD PRIMARY KEY (`id_tagihan`),
  ADD KEY `id_penghuni` (`id_pelanggan`),
  ADD KEY `bulan` (`bulan`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tb_keluhanplg`
--
ALTER TABLE `tb_keluhanplg`
  MODIFY `id_keluhan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `tb_pengguna`
--
ALTER TABLE `tb_pengguna`
  MODIFY `id_pengguna` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tb_tagihan`
--
ALTER TABLE `tb_tagihan`
  MODIFY `id_tagihan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tb_pelanggan`
--
ALTER TABLE `tb_pelanggan`
  ADD CONSTRAINT `tb_pelanggan_ibfk_1` FOREIGN KEY (`id_paket`) REFERENCES `tb_paket` (`id_paket`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tb_tagihan`
--
ALTER TABLE `tb_tagihan`
  ADD CONSTRAINT `tb_tagihan_ibfk_1` FOREIGN KEY (`id_pelanggan`) REFERENCES `tb_pelanggan` (`id_pelanggan`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tb_tagihan_ibfk_2` FOREIGN KEY (`bulan`) REFERENCES `tb_bulan` (`id_bulan`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
