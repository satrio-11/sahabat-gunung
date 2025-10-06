-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jun 24, 2025 at 01:32 PM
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
-- Database: `sahabat_gunung`
--

-- --------------------------------------------------------

--
-- Table structure for table `forum`
--

CREATE TABLE `forum` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `nama` varchar(64) NOT NULL,
  `komentar` text NOT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `forum`
--

INSERT INTO `forum` (`id`, `user_id`, `nama`, `komentar`, `created_at`) VALUES
(3, 8, 'Dodo', 'prau sih worth it untuk pemula', '2025-06-23 15:19:58'),
(8, 8, 'dodo', 'merbabru sgt indah', '2025-06-23 17:47:19');

-- --------------------------------------------------------

--
-- Table structure for table `jalur_pendakian`
--

CREATE TABLE `jalur_pendakian` (
  `id` int NOT NULL,
  `gunung` varchar(50) NOT NULL,
  `jalur` varchar(100) NOT NULL,
  `harga` int NOT NULL,
  `maps_url` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `jalur_pendakian`
--

INSERT INTO `jalur_pendakian` (`id`, `gunung`, `jalur`, `harga`, `maps_url`) VALUES
(1, 'Gunung Sindoro', 'Kledung', 85000, 'https://www.google.com/maps?q=-7.3100416,109.9869621&z=15&output=embed'),
(2, 'Gunung Sindoro', 'Alang-alang Sewu', 80000, 'https://www.google.com/maps?q=-7.287173,110.017765&z=15&output=embed'),
(3, 'Gunung Sindoro', 'Sigedang', 75000, 'https://www.google.com/maps?q=-7.300523,110.010437&z=15&output=embed'),
(4, 'Gunung Slamet', 'Bambangan', 75000, 'https://www.google.com/maps?q=-7.2770762,109.2193126&z=15&output=embed'),
(5, 'Gunung Slamet', 'Dukuhliwung', 72000, 'https://www.google.com/maps?q=-7.245288,109.185942&z=15&output=embed'),
(6, 'Gunung Slamet', 'Kaligua', 75000, 'https://www.google.com/maps?q=-7.274102,109.130839&z=15&output=embed'),
(7, 'Gunung Sumbing', 'Garung', 70000, 'https://www.google.com/maps?q=-7.356849,109.967796&z=15&output=embed'),
(8, 'Gunung Sumbing', 'Bowongso', 65000, 'https://www.google.com/maps?q=-7.341677,109.972282&z=15&output=embed'),
(9, 'Gunung Sumbing', 'Cepit Parakan', 65000, 'https://www.google.com/maps?q=-7.390863,110.011955&z=15&output=embed'),
(10, 'Gunung Merbabu', 'Suwanting', 90000, 'https://www.google.com/maps?q=-7.4738744,110.3396096&z=15&output=embed'),
(11, 'Gunung Merbabu', 'Wekas', 88000, 'https://www.google.com/maps?q=-7.416742,110.342009&z=15&output=embed'),
(12, 'Gunung Merbabu', 'Cunthel', 88000, 'https://www.google.com/maps?q=-7.397621,110.407147&z=15&output=embed'),
(13, 'Gunung Merbabu', 'Selo', 90000, 'https://www.google.com/maps?q=-7.520462,110.448339&z=15&output=embed'),
(14, 'Gunung Lawu', 'Cetho', 60000, 'https://www.google.com/maps?q=-7.653799,111.145591&z=15&output=embed'),
(15, 'Gunung Lawu', 'Sukuh', 60000, 'https://www.google.com/maps?q=-7.659725,111.127585&z=15&output=embed'),
(16, 'Gunung Lawu', 'Cemoro Sewu', 62000, 'https://www.google.com/maps?q=-7.693187,111.185374&z=15&output=embed'),
(17, 'Gunung Lawu', 'Cemoro Kandang', 62000, 'https://www.google.com/maps?q=-7.690272,111.187484&z=15&output=embed'),
(18, 'Gunung Prau', 'Patak Banteng', 50000, 'https://www.google.com/maps?q=-7.212168,109.921436&z=15&output=embed'),
(19, 'Gunung Prau', 'Dieng', 50000, 'https://www.google.com/maps?q=-7.206165,109.920203&z=15&output=embed'),
(20, 'Gunung Prau', 'Kalilembu', 45000, 'https://www.google.com/maps?q=-7.232805,109.931282&z=15&output=embed'),
(21, 'Gunung Ungaran', 'Perantunan', 55000, 'https://www.google.com/maps?q=-7.166638,110.395027&z=15&output=embed'),
(22, 'Gunung Muria', 'Rahtawu', 40000, 'https://www.google.com/maps?q=-6.6728332,110.9856125&z=15&output=embed'),
(26, 'Gunung Prau', 'Dwarawati', 45000, 'https://maps.google.com/maps?q=-7.241239,109.927548&hl=id&z=16&output=embed');

-- --------------------------------------------------------

--
-- Table structure for table `tiket`
--

CREATE TABLE `tiket` (
  `id` int NOT NULL,
  `nama` varchar(100) NOT NULL,
  `tanggal` date NOT NULL,
  `gunung` varchar(100) NOT NULL,
  `jalur` varchar(100) NOT NULL,
  `harga` int NOT NULL DEFAULT '0',
  `created_at` datetime NOT NULL,
  `user_id` int NOT NULL,
  `status` varchar(12) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tiket`
--

INSERT INTO `tiket` (`id`, `nama`, `tanggal`, `gunung`, `jalur`, `harga`, `created_at`, `user_id`, `status`) VALUES
(7, 'user simajutak', '2025-06-29', 'Gunung Slamet', 'Bambangan', 75000, '2025-06-23 07:12:53', 3, 'disetujui'),
(18, 'dodo', '2025-06-27', 'Gunung Slamet', 'Dukuhliwung', 72000, '2025-06-23 10:40:50', 8, 'disetujui'),
(19, 'Dody Putra Samapta', '2026-06-01', 'Gunung Prau', 'Patak Banteng', 50000, '2025-06-23 10:44:45', 8, 'Menunggu');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','admin') NOT NULL DEFAULT 'user',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `status` varchar(20) NOT NULL DEFAULT 'aktif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `role`, `created_at`, `status`) VALUES
(1, 'satrio', 'satriolp221@gmail.com', '$2y$10$6DoJ.zF2bujwFlUZcev4euf9d2WxvHo1Ti9W3gZ9JbGeaHblFZbDK', 'user', '2025-06-23 14:19:40', 'aktif'),
(2, 'admin', 'admin@gmail.com', '$2y$10$iLJ0kew3fS8fSUzJzF3UfuDKVvIT1joeeXw3et4vb/RTTGlNEYedu', 'admin', '2025-06-23 14:19:40', 'aktif'),
(3, 'user', 'user@gmail.com', '$2y$10$Aui7dsoTPTio12gJ0Afbsuio.dqZ4bkhWBmmVHvu0598anVts3PQy', 'user', '2025-06-23 14:19:40', 'nonaktif'),
(8, 'Dodo', 'dodoganteng12@gmail.com', '$2y$10$kksONPq./Qd58M0mCIzcjugex1AvfbZgyDfJSMFVPWoorXfZspdDO', 'user', '2025-06-23 15:16:03', 'aktif');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `forum`
--
ALTER TABLE `forum`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `jalur_pendakian`
--
ALTER TABLE `jalur_pendakian`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `gunung` (`gunung`,`jalur`);

--
-- Indexes for table `tiket`
--
ALTER TABLE `tiket`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_tiket_user` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `forum`
--
ALTER TABLE `forum`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `jalur_pendakian`
--
ALTER TABLE `jalur_pendakian`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `tiket`
--
ALTER TABLE `tiket`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `forum`
--
ALTER TABLE `forum`
  ADD CONSTRAINT `forum_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `tiket`
--
ALTER TABLE `tiket`
  ADD CONSTRAINT `fk_tiket_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `tiket_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
