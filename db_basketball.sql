-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 19, 2025 at 10:04 AM
-- Server version: 10.4.24-MariaDB
-- PHP Version: 7.4.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_basketball`
--

-- --------------------------------------------------------

--
-- Table structure for table `lapangan`
--

CREATE TABLE `lapangan` (
  `id` int(11) NOT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `nama_lapangan` varchar(100) NOT NULL,
  `deskripsi` text NOT NULL,
  `harga` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `lapangan`
--

INSERT INTO `lapangan` (`id`, `gambar`, `nama_lapangan`, `deskripsi`, `harga`, `created_at`, `updated_at`) VALUES
(11, 'uploads/services/684b37f0c7561.jpeg', 'Lapangan 1', 'Lapangan ini menawarkan nuansa bermain yang lebih santai dengan konsep outdoor semi-streetball. Permukaan lapangan dirancang untuk kenyamanan gerak, cocok untuk casual game, latihan ringan, atau sekadar ngumpul bareng komunitas. Dengan suasana terbuka dan area yang lebih fleksibel, Lapangan 2 juga sering dipakai untuk mini-event atau gathering olahraga.', '60000.00', '2025-06-11 16:12:02', '2025-06-14 04:39:02'),
(12, 'uploads/lapangan/684ce0afe7c30.jpg', 'Lapangan 2', 'Lapangan basket outdoor dengan permukaan aspal halus dan garis lapangan lengkap sesuai standar. Cocok buat kamu yang suka main basket sambil menikmati udara segar dan suasana terbuka. Dengan pencahayaan malam yang memadai, lapangan ini tetap nyaman digunakan hingga malam hari.', '60000.00', '2025-06-11 16:13:20', '2025-06-14 02:38:39'),
(13, 'uploads/services/684bc0a44467e.jpg', 'Lapangan 3', 'Lapangan outdoor yang dirancang untuk memberikan pengalaman bermain yang bebas dan menyenangkan di ruang terbuka. Dikelilingi oleh suasana alami dan udara segar, lapangan ini sangat cocok untuk sesi permainan santai maupun pertandingan kompetitif.', '50000.00', '2025-06-13 02:59:53', '2025-06-13 06:09:40'),
(15, 'uploads/lapangan/684cde693943f.jpg', 'Lapangan 4', 'Lapangan ini merupakan fasilitas eksklusif dengan standar turnamen yang dirancang untuk memberikan kenyamanan maksimal dalam berolahraga. Dilengkapi dengan pencahayaan LED yang terang, lantai kayu berkualitas tinggi yang aman untuk pergerakan intensif, serta sistem ventilasi yang menjaga sirkulasi udara tetap segar. Sangat cocok digunakan untuk latihan tim, pertandingan antar komunitas, maupun sesi latihan pribadi. Tersedia area tunggu yang nyaman, ruang ganti, serta akses mudah ke fasilitas lainnya.', '80000.00', '2025-06-14 02:28:57', '2025-06-14 02:29:35'),
(16, 'uploads/lapangan/68529b497ae85.jpg', 'Lapangan 5', 'Lapangan indoor yang nyaman dan bersih, cocok untuk berbagai aktivitas olahraga tanpa khawatir cuaca. Dilengkapi dengan pencahayaan yang memadai dan lantai berkualitas untuk keamanan dan kenyamanan pemain.', '45000.00', '2025-06-18 10:32:16', '2025-06-18 10:56:09'),
(17, 'uploads/lapangan/68529bef6239f.jpg', 'Lapangan 6', 'Lapangan basket indoor ini dirancang untuk memberikan kenyamanan dan performa maksimal bagi para pemain. Dilengkapi dengan lantai kayu berkualitas tinggi yang tidak licin dan sistem pencahayaan LED yang terang merata, lapangan ini sangat ideal untuk latihan maupun pertandingan. Lingkungan yang tertutup menjaga suhu tetap stabil dan bebas dari gangguan cuaca seperti hujan atau angin. Selain itu, tersedia tribun penonton, papan skor digital, serta fasilitas ruang ganti dan toilet yang bersih dan terawat.\r\n\r\n', '70000.00', '2025-06-18 10:58:55', '2025-06-19 07:07:14');

-- --------------------------------------------------------

--
-- Table structure for table `tb_profil`
--

CREATE TABLE `tb_profil` (
  `id_profil` int(11) NOT NULL,
  `judul_profil` varchar(255) NOT NULL,
  `deskripsi_profil` text NOT NULL,
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `gambar_profil_sambutan` varchar(255) NOT NULL,
  `gambar_profil_tentang` varchar(255) NOT NULL,
  `gambar_logo` varchar(255) NOT NULL,
  `teks_sambutan` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tb_profil`
--

INSERT INTO `tb_profil` (`id_profil`, `judul_profil`, `deskripsi_profil`, `updated_at`, `gambar_profil_sambutan`, `gambar_profil_tentang`, `gambar_logo`, `teks_sambutan`) VALUES
(1, 'About HoopTime!', 'Capek ribet booking lapangan basket? Sekarang gak perlu lagi! Di HoopTime!, lo bisa pesan lapangan dengan gampang langsung lewat HP — tanpa perlu tanya-tanya ke admin atau takut slotnya udah diambil orang. Mau main bareng temen atau bikin turnamen kecil, tinggal cek jadwalnya, pilih jam yang lo mau, dan langsung booking. Lokasinya strategis banget di Jalan Marumawijaya No. 4, tepat di seberang Puskesmas, jadi gampang diakses buat siapa aja yang pengen gerak, keringetan, dan seru-seruan bareng. Yuk, wujudkan main basket tanpa drama bareng HoopTime!', '2025-06-19 09:03:00', 'uploads/1750226882_bg_mainbasket.jpeg', 'uploads/1750226882_mainbasket.jpg', 'uploads/1750316580_logo_logo1.png', 'Selamat Datang di HoopTime!');

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` int(11) NOT NULL,
  `id_lapangan` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `customer_name` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `status` enum('PENDING','APPROVE','REJECT') DEFAULT 'PENDING',
  `bukti_pembayaran` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `jam` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`id`, `id_lapangan`, `tanggal`, `customer_name`, `email`, `status`, `bukti_pembayaran`, `created_at`, `jam`) VALUES
(39, 17, '2025-06-19', 'Jovan', 'jovan.vikesha@gmail.com', 'APPROVE', 'uploads/buktitf.jpg', '2025-06-18 11:01:30', '09:00 - 10:00'),
(40, 17, '2025-06-19', 'Rusdi', 'Rusdi@gmail.com', 'PENDING', 'uploads/buktitf.jpg', '2025-06-18 11:02:28', '10:00 - 11:00'),
(41, 17, '2025-06-19', 'Aang', 'Aang@gmail.com', 'REJECT', 'uploads/buktitf.jpg', '2025-06-18 11:03:16', '11:00 - 12:00'),
(42, 17, '2025-06-20', 'Arul', 'Arul@gmail.com', 'APPROVE', 'uploads/buktitf.jpg', '2025-06-19 03:14:13', '09:00 - 10:00'),
(43, 12, '2025-06-20', 'Mikel', 'Mikel@gmail.com', 'REJECT', 'uploads/buktitf.jpg', '2025-06-19 05:59:37', '09:00 - 10:00'),
(44, 13, '2025-06-20', 'Lola', 'Lola@gmail.com', 'APPROVE', 'uploads/mainbasket.jpg', '2025-06-19 06:08:06', '09:00 - 10:00'),
(45, 12, '2025-06-20', 'Ruru', 'Ruru@gmail.com', 'APPROVE', 'uploads/buktitf2.jpg', '2025-06-19 06:10:44', '10:00 - 11:00'),
(46, 11, '2025-06-20', 'pala', 'pala@gmail.com', 'APPROVE', '/buktitf.jpg', '2025-06-19 07:00:20', '09:00 - 10:00'),
(47, 11, '2025-06-20', 'pala', 'pala@gmail.com', 'REJECT', '/buktitf.jpg', '2025-06-19 07:01:53', '10:00 - 11:00'),
(48, 11, '2025-06-20', 'ali', 'ali@gmail.com', 'APPROVE', '/buktitf.jpg', '2025-06-19 07:04:55', '11:00 - 12:00'),
(49, 11, '2025-06-20', 'Arar', 'Arar@gmail.com', 'PENDING', 'uploads/buktitf.jpg', '2025-06-19 07:23:25', '10:00 - 11:00');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `email`, `password`) VALUES
(1, 'admin@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `lapangan`
--
ALTER TABLE `lapangan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_profil`
--
ALTER TABLE `tb_profil`
  ADD PRIMARY KEY (`id_profil`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_services` (`id_lapangan`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `lapangan`
--
ALTER TABLE `lapangan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `tb_profil`
--
ALTER TABLE `tb_profil`
  MODIFY `id_profil` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `transactions_ibfk_1` FOREIGN KEY (`id_lapangan`) REFERENCES `lapangan` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
