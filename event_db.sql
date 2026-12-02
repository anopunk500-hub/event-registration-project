-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 01, 2026 at 07:48 PM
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
-- Database: `event_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `event_date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`id`, `title`, `event_date`, `start_time`, `end_time`, `created_at`) VALUES
(1, 'Ai and web workshop', '2026-12-01', '14:00:00', '16:00:00', '2026-12-01 07:32:45'),
(2, 'coding competition', '2026-12-02', '14:30:00', '15:00:00', '2026-12-01 16:54:22');

-- --------------------------------------------------------

--
-- Table structure for table `registrations`
--

CREATE TABLE `registrations` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `otp` varchar(6) NOT NULL,
  `is_verified` tinyint(1) DEFAULT 0,
  `token` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `registrations`
--

INSERT INTO `registrations` (`id`, `user_id`, `event_id`, `otp`, `is_verified`, `token`, `created_at`) VALUES
(1, 1, 1, '398894', 1, 'EVT-2026-3237', '2026-12-01 07:33:06'),
(2, 5, 1, '583248', 0, NULL, '2026-12-01 07:35:35'),
(3, 1, 2, '511999', 0, NULL, '2026-12-01 16:54:48'),
(4, 1, 2, '762810', 0, NULL, '2026-12-01 16:54:53'),
(5, 1, 2, '854585', 0, NULL, '2026-12-01 16:54:59'),
(6, 1, 2, '637389', 1, 'EVT-2026-1093', '2026-12-01 16:55:04'),
(7, 5, 2, '423716', 1, 'EVT-2026-6131', '2026-12-01 16:56:57'),
(8, 8, 2, '524104', 0, NULL, '2026-12-01 18:39:45'),
(9, 8, 2, '115002', 0, NULL, '2026-12-01 18:39:51'),
(10, 8, 2, '298859', 0, NULL, '2026-12-01 18:39:56'),
(11, 8, 2, '948426', 0, NULL, '2026-12-01 18:40:02'),
(12, 8, 2, '512044', 0, NULL, '2026-12-01 18:40:36'),
(13, 8, 2, '659657', 0, NULL, '2026-12-01 18:40:41'),
(14, 8, 2, '462617', 0, NULL, '2026-12-01 18:42:52'),
(15, 8, 2, '174426', 1, 'EVT-2026-3959', '2026-12-01 18:42:57');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','admin') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'Hossain_Semon', 'hossainsemon555@gmail.com', '$2y$10$vMS/2lGJHvkrFVopmf.1J.PLMtWi/sgX.ZIWUS5JZGgTSiu2nLVRu', 'admin', '2026-12-01 07:14:09'),
(5, 'helen roberts', 'mhsemon861@gmail.com', '$2y$10$dA7x2zplVdZI5u7nykCaXegRPRMb3f7IMedBFLUtV1dOTuflqFVKe', 'user', '2026-12-01 07:35:08'),
(7, 'semon', 'semonhossain731@gmail.com', '$2y$10$vx90zBwBVCkQ2SWKDsweBuPwXJxNsUp6roEkf86XXn/Krzp7vXNKK', 'user', '2026-12-01 07:42:13'),
(8, 'John Wick', 'mehedihasann02223@gmail.com', '$2y$10$VEsXTq3vU1VE1Fq/Z6qJ7.HfmPXVjCFnh1SUidIRwdljw5ICDo.yO', 'user', '2026-12-01 18:38:53');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `registrations`
--
ALTER TABLE `registrations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `event_id` (`event_id`);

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
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `registrations`
--
ALTER TABLE `registrations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `registrations`
--
ALTER TABLE `registrations`
  ADD CONSTRAINT `registrations_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `registrations_ibfk_2` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
