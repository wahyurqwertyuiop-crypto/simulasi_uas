-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 19, 2026 at 01:30 PM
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
-- Database: `pmb_university`
--

-- --------------------------------------------------------

--
-- Table structure for table `hasil_ujian`
--

CREATE TABLE `hasil_ujian` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `nilai` int(11) DEFAULT NULL,
  `tanggal` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hasil_ujian`
--

INSERT INTO `hasil_ujian` (`id`, `user_id`, `nilai`, `tanggal`) VALUES
(1, 2, 30, '2026-05-19 08:18:08'),
(2, 2, 20, '2026-05-19 08:18:33');

-- --------------------------------------------------------

--
-- Table structure for table `pendaftaran`
--

CREATE TABLE `pendaftaran` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `nik` varchar(20) DEFAULT NULL,
  `asal_sekolah` varchar(100) DEFAULT NULL,
  `jurusan` varchar(100) DEFAULT NULL,
  `status_berkas` enum('Pending','Lolos','Ditolak') DEFAULT 'Pending',
  `nilai_ujian` int(11) DEFAULT 0,
  `status_kelulusan` enum('Belum','Lulus','Tidak Lulus') DEFAULT 'Belum',
  `daftar_ulang` enum('Belum','Sudah') DEFAULT 'Belum',
  `foto` varchar(255) DEFAULT NULL,
  `berkas_pdf` varchar(255) DEFAULT NULL,
  `bukti_pembayaran` varchar(255) DEFAULT NULL,
  `status_pembayaran` enum('Belum Bayar','Menunggu Verifikasi','Lunas') DEFAULT 'Belum Bayar'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `soal`
--

CREATE TABLE `soal` (
  `id` int(11) NOT NULL,
  `pertanyaan` text DEFAULT NULL,
  `opsi_a` varchar(255) DEFAULT NULL,
  `opsi_b` varchar(255) DEFAULT NULL,
  `opsi_c` varchar(255) DEFAULT NULL,
  `opsi_d` varchar(255) DEFAULT NULL,
  `jawaban` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `soal`
--

INSERT INTO `soal` (`id`, `pertanyaan`, `opsi_a`, `opsi_b`, `opsi_c`, `opsi_d`, `jawaban`) VALUES
(1, 'Apa kepanjangan HTML?', 'Hyper Text Markup Language', 'Home Tool Markup Language', 'Hyperlinks Text Main Language', 'High Text Machine Language', 'A'),
(2, 'Bahasa pemrograman web?', 'PHP', 'HTML', 'CSS', 'Figma', 'A'),
(3, 'Database populer untuk PHP?', 'MySQL', 'Canva', 'Capcut', 'Excel', 'A');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('admin','mahasiswa') DEFAULT 'mahasiswa'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `email`, `password`, `role`) VALUES
(1, 'Himawari', 'Himawari.lll123@gmail.com', '$2y$10$2CgxRw3PKUwPPnGskN95SuonLq2AYyVfmaT2bhOgKB0mMjxw5QVeS', 'mahasiswa'),
(2, 'Dhiyaul Haque', 'Dhiyaul.Haque123@gmail.com', '$2y$10$ykv0Z2Hp/dRLp7KDRvZJu.WiLRcGMOFm.pRR1BMp0hCQ/OwpieOOK', 'mahasiswa'),
(3, 'Admin', 'admin@gmail.com', '123', 'admin'),
(4, 'Admin2', 'admin2@gmail.com', '202cb962ac59075b964b07152d234b70', 'admin'),
(5, 'User ngawi', 'ngawi@gmail.com', '8b3f22bde0dac0cfe5e036bc426a8d9b', 'mahasiswa'),
(6, 'User Ngawi', 'ngawi1@gmail.com', '$2y$10$c948GykS9SpZEruI.l8/9uc1gqMuPPV44//1/2E9axHNY.FuuboEm', 'mahasiswa'),
(7, 'Fadheel', 'Fadheel123@gmail.com', '$2y$10$xDJBtV/46srCNjtMHdgO6OFLkkYEYZue9eDntGqe2Hx..VqSogKlW', ''),
(8, 'dani', 'dani123@gmail.com', '$2y$10$.hu9xByBaJ30QwuFwtbDfOqcVxSfyPA0S0ZX33UI3KbM8CLkAnNCK', ''),
(9, 'wahyyu', 'wahyu.1234@gmail.com', 'wahyu1234', '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `hasil_ujian`
--
ALTER TABLE `hasil_ujian`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pendaftaran`
--
ALTER TABLE `pendaftaran`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `soal`
--
ALTER TABLE `soal`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `hasil_ujian`
--
ALTER TABLE `hasil_ujian`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `pendaftaran`
--
ALTER TABLE `pendaftaran`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `soal`
--
ALTER TABLE `soal`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
