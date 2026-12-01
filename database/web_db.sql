-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 01, 2026 at 12:26 PM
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
-- Database: `web_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `sayuran`
--

CREATE TABLE `sayuran` (
  `id` int(11) NOT NULL,
  `nama_sayuran` varchar(100) NOT NULL,
  `kategori` varchar(50) NOT NULL,
  `harga` decimal(12,2) NOT NULL,
  `stok` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `password` varchar(255) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `role` enum('admin','editor','viewer') DEFAULT 'viewer'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `email`, `created_at`, `password`, `username`, `role`) VALUES
(1, 'andi', 'a@mail.com', '2026-11-12 04:29:09', 'xx', NULL, 'viewer'),
(2, 'yuyun', 'y@mail.com', '2026-11-12 05:24:07', '$2y$10$Ufllu.KjTTCR6UAZmfF7lO5GVg.rbjAfThHnqKfJQbWvfy8LKnPMq', NULL, 'viewer'),
(5, 'nana', 'n@mail.com', '2026-11-12 05:29:57', '$2y$10$seU/M9Mv5REFYFQjI8ykTuk.e8cyC4cn4kcgjhRIxr85kZHvM5.dG', NULL, 'viewer'),
(9, 'nina', 'i@mail.com', '2026-11-12 05:41:59', '$2y$10$9vOfwJDcGKbUGUnzZZJX7.Uh2xeblmRveUOLIAS.fkY6KzOhwNR6i', NULL, 'viewer'),
(13, 'nona', 'o@mail.com', '2026-11-12 05:42:52', '$2y$10$zMI.2SEn48wyoxs9sgUTDefbcKcZhOYqtsa04RKs01XYvysdP6qs2', NULL, 'viewer'),
(17, 'Administrator', 'admin@gmail.com', '2026-11-26 04:39:07', '123', NULL, 'viewer'),
(18, 'Administrator', 'admin@contoh.com', '2026-12-01 09:52:33', '$2y$10$V96Ffnjn6PYROLciLXPcQ.G6oM03ljNMh3Au54EH6gMbLJ05Yu3MK', 'admin', 'admin'),
(19, 'Editor Konten', 'editor@contoh.com', '2026-12-01 09:52:33', '$2y$10$AqVWvVNuBKt/Yh8BNZMFMO8antTVqcDuoAUcF9B6xgfrBBvCnJrsS', 'editor', 'editor'),
(20, 'Pengguna Biasa', 'viewer@contoh.com', '2026-12-01 09:52:34', '$2y$10$qPX2sKNx8JsAMJ3QJNJzWuO77zXYOWT.guVZchucpBZOQDCVw3k/i', 'viewer', 'viewer');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `sayuran`
--
ALTER TABLE `sayuran`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `sayuran`
--
ALTER TABLE `sayuran`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
