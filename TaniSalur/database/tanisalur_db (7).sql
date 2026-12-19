-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 19, 2026 at 04:13 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `tanisalur_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `panen_beras`
--

CREATE TABLE `panen_beras` (
  `id_beras` int NOT NULL,
  `id_petani` int NOT NULL,
  `jenis_beras` varchar(50) DEFAULT NULL,
  `varietas` varchar(50) DEFAULT NULL,
  `tanggal_masuk` date DEFAULT NULL,
  `berat_masuk` decimal(10,2) DEFAULT NULL,
  `stok_tersedia` decimal(10,2) DEFAULT NULL,
  `status` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `panen_beras`
--

INSERT INTO `panen_beras` (`id_beras`, `id_petani`, `jenis_beras`, `varietas`, `tanggal_masuk`, `berat_masuk`, `stok_tersedia`, `status`) VALUES
(1, 6, 'Beras Medium', 'Ciherang', '2026-12-03', 400.00, 350.00, 'Tersedia'),
(2, 9, 'Beras Premium', 'IR64', '2026-12-06', 500.00, 500.00, 'Tersedia'),
(3, 7, 'Beras Medium', 'Mekongga', '2026-12-08', 350.00, 350.00, 'Tersedia'),
(4, 10, 'Beras Premium', 'Ciherang', '2026-12-10', 600.00, 600.00, 'Tersedia'),
(5, 8, 'Beras Medium', 'Inpari 32', '2026-12-14', 450.00, 450.00, 'Tersedia');

-- --------------------------------------------------------

--
-- Table structure for table `panen_gabah`
--

CREATE TABLE `panen_gabah` (
  `id_panen` int NOT NULL,
  `id_petani` int NOT NULL,
  `jenis_gabah` varchar(50) NOT NULL,
  `varietas` varchar(100) NOT NULL,
  `tanggal_panen` date DEFAULT NULL,
  `berat_panen` decimal(10,2) NOT NULL,
  `stok_tersedia` decimal(10,2) NOT NULL,
  `status` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `panen_gabah`
--

INSERT INTO `panen_gabah` (`id_panen`, `id_petani`, `jenis_gabah`, `varietas`, `tanggal_panen`, `berat_panen`, `stok_tersedia`, `status`) VALUES
(31, 6, 'Gabah Kering Panen (GKP)', 'Ciherang', '2026-12-02', 850.00, 750.00, 'Tersedia'),
(32, 9, 'Gabah Kering Panen (GKP)', 'Inpari 32', '2026-12-05', 700.00, 700.00, 'Tersedia'),
(33, 7, 'Gabah Kering Giling (GKG)', 'IR64', '2026-12-07', 950.00, 950.00, 'Tersedia'),
(34, 10, 'Gabah Kering Panen (GKP)', 'Mekongga', '2026-12-09', 600.00, 600.00, 'Tersedia'),
(35, 8, 'Gabah Kering Giling (GKG)', 'Ciherang', '2026-12-11', 1200.00, 1200.00, 'Tersedia'),
(36, 7, 'Gabah Kering Panen (GKP)', 'Inpari 32', '2026-12-13', 500.00, 500.00, 'Tersedia');

-- --------------------------------------------------------

--
-- Table structure for table `permintaan`
--

CREATE TABLE `permintaan` (
  `id_permintaan` int NOT NULL,
  `id_user` int NOT NULL,
  `id_panen` int DEFAULT NULL,
  `id_beras` int DEFAULT NULL,
  `jumlah_diminta` decimal(10,2) NOT NULL,
  `tanggal_permintaan` date NOT NULL,
  `status` enum('Menunggu','Disetujui','Tidak Disetujui') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `permintaan`
--

INSERT INTO `permintaan` (`id_permintaan`, `id_user`, `id_panen`, `id_beras`, `jumlah_diminta`, `tanggal_permintaan`, `status`) VALUES
(1, 6, 31, NULL, 100.00, '2026-12-15', 'Disetujui'),
(2, 7, 35, NULL, 150.00, '2026-12-16', 'Menunggu'),
(3, 8, 33, NULL, 200.00, '2026-12-16', 'Tidak Disetujui'),
(4, 5, NULL, 1, 50.00, '2026-12-17', 'Disetujui'),
(5, 6, NULL, 2, 75.00, '2026-12-18', 'Menunggu');

-- --------------------------------------------------------

--
-- Table structure for table `petani`
--

CREATE TABLE `petani` (
  `id_petani` int NOT NULL,
  `nama` varchar(100) NOT NULL,
  `alamat` text NOT NULL,
  `no_hp` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `petani`
--

INSERT INTO `petani` (`id_petani`, `nama`, `alamat`, `no_hp`) VALUES
(6, 'Suyatno', 'Desa Kembaran, Kecamatan Sokaraja, Banyumas', '081234560101'),
(7, 'Warto', 'Desa Kembaran, Kecamatan Sokaraja, Banyumas', '081234560102'),
(8, 'Slamet', 'Desa Kembaran, Kecamatan Sokaraja, Banyumas', '081234560103'),
(9, 'Kasmadi', 'Desa Kembaran, Kecamatan Sokaraja, Banyumas', '081234560104'),
(10, 'Sumarno', 'Desa Kembaran, Kecamatan Sokaraja, Banyumas', '081234560105');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(225) NOT NULL,
  `role` enum('operator','buyer') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `nama`, `email`, `password`, `role`) VALUES
(5, 'Operator Gapoktan', 'admin123@gmail.com', '0192023a7bbd73250516f069df18b500', 'operator'),
(6, 'Bulog Sokaraja', 'bulogskj@gmail.com', '7f65e5e2ef4b6bf5ae0c06ef115ae6f2', 'buyer'),
(7, 'Toko Beras Sinar Maju', 'sinarmaju@gmail.com', '0a0c2f5122c7e794c45d640e6f3e481f', 'buyer'),
(8, 'UD Berkah Tani', 'berkahtani@gmail.com', '2f6c5679fdfaf0023bb396feb3433a6e', 'buyer');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `panen_beras`
--
ALTER TABLE `panen_beras`
  ADD PRIMARY KEY (`id_beras`),
  ADD KEY `id_petani` (`id_petani`);

--
-- Indexes for table `panen_gabah`
--
ALTER TABLE `panen_gabah`
  ADD PRIMARY KEY (`id_panen`),
  ADD KEY `id_petani` (`id_petani`);

--
-- Indexes for table `permintaan`
--
ALTER TABLE `permintaan`
  ADD PRIMARY KEY (`id_permintaan`),
  ADD KEY `id_user` (`id_user`),
  ADD KEY `id_panen` (`id_panen`),
  ADD KEY `id_beras` (`id_beras`);

--
-- Indexes for table `petani`
--
ALTER TABLE `petani`
  ADD PRIMARY KEY (`id_petani`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `panen_beras`
--
ALTER TABLE `panen_beras`
  MODIFY `id_beras` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `panen_gabah`
--
ALTER TABLE `panen_gabah`
  MODIFY `id_panen` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `permintaan`
--
ALTER TABLE `permintaan`
  MODIFY `id_permintaan` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `petani`
--
ALTER TABLE `petani`
  MODIFY `id_petani` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `panen_beras`
--
ALTER TABLE `panen_beras`
  ADD CONSTRAINT `panen_beras_ibfk_1` FOREIGN KEY (`id_petani`) REFERENCES `petani` (`id_petani`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Constraints for table `panen_gabah`
--
ALTER TABLE `panen_gabah`
  ADD CONSTRAINT `panen_gabah_ibfk_1` FOREIGN KEY (`id_petani`) REFERENCES `petani` (`id_petani`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Constraints for table `permintaan`
--
ALTER TABLE `permintaan`
  ADD CONSTRAINT `permintaan_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `permintaan_ibfk_2` FOREIGN KEY (`id_panen`) REFERENCES `panen_gabah` (`id_panen`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `permintaan_ibfk_3` FOREIGN KEY (`id_beras`) REFERENCES `panen_beras` (`id_beras`) ON DELETE RESTRICT ON UPDATE RESTRICT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
