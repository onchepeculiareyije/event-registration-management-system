-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 18, 2026 at 08:01 PM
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
-- Database: `event_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` int(11) NOT NULL,
  `host_id` int(11) DEFAULT NULL,
  `event_name` varchar(150) DEFAULT NULL,
  `event_date` date DEFAULT NULL,
  `event_time` time DEFAULT NULL,
  `max_participant` int(11) DEFAULT NULL,
  `reg_start` date DEFAULT NULL,
  `reg_end` date DEFAULT NULL,
  `registration_link` varchar(255) DEFAULT NULL,
  `token` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`id`, `host_id`, `event_name`, `event_date`, `event_time`, `max_participant`, `reg_start`, `reg_end`, `registration_link`, `token`, `created_at`) VALUES
(1, 8, 'dancing', '2025-12-28', '05:15:00', 9999, '2026-01-01', '2026-01-16', '939c4e541227b308', NULL, '2026-01-16 16:20:31'),
(2, 10, 'dancing', '2025-12-28', '05:47:00', 14, '2025-12-30', '2026-01-22', 'f0cc65f82e3ab2a8', NULL, '2026-01-16 16:46:36'),
(3, 11, 'Wedding', '2025-12-28', '02:09:00', 150, '2026-01-02', '2026-01-28', '00e5b84d4f134ac4', NULL, '2026-01-18 13:08:41');

-- --------------------------------------------------------

--
-- Table structure for table `hosts`
--

CREATE TABLE `hosts` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(225) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hosts`
--

INSERT INTO `hosts` (`id`, `name`, `email`, `password`, `created_at`) VALUES
(1, NULL, 'onchepeculiar@gmail.com', '$2y$10$D6v6BzEiqehxqLzuv7SZ8u3O7.oZoYOTxqxKqEfrL.RQ3QFfENliq', '2026-01-16 12:03:36'),
(2, NULL, 'peculiaronche@gmail.com', '$2y$10$28WotYkPzwjST673aWPrSOPD6C.hTqfc8x.1roatuB4.buO0877fK', '2026-01-16 12:05:05'),
(3, NULL, 'abcd@gmail.com', '$2y$10$dhZtaHXHSySX0XN1j8ohxuaOp78.w7BTnse4BXHzmJEcG2fyRnVs6', '2026-01-16 12:08:21'),
(4, NULL, 'zxc@gmail.com', '$2y$10$XS2XiCMqoTnCtgBEH/WwCOL1rSZ9Vm3DZ5gWgGP66M0tsSfiMzq.q', '2026-01-16 12:52:12'),
(5, NULL, 'ppppp@gmail.com', '$2y$10$YRXHCmjO28adyOE2XKvIr.RcLMjqnX6h3xB7zNPrLP4pxWGOpawAK', '2026-01-16 12:57:48'),
(6, NULL, 'ocheeyije@gmail.com', '$2y$10$IsB6h0oy1yhr7X6hK0HFQuA7Ql5vH73ivTuI9/pP3K7tl.MV3St1q', '2026-01-16 13:00:45'),
(7, 'tomking eyije', 'tomking@gmail.com', '$2y$10$DUjcsni/SF9lq.RTSNDNOeCKdaSdLaKSPbQVi7B3yguvirdeAWRQK', '2026-01-16 13:08:06'),
(8, 'Oche Eyije', 'pppp@gmail.com', '$2y$10$sS9G/6Ro6mJozwNwa1yE2uBMJZyd/WeOYJxw2mBof2RmhqlmOKcsS', '2026-01-16 13:52:30'),
(9, 'Wonderful King', 'wonderful@gmail.com', '$2y$10$lMlrVYVlNvyjo9C3YnX2a.m/3EvREdwCY3zPZBsKnJ5wgioGuraiW', '2026-01-16 16:14:24'),
(10, 'Okoh Diamond', 'okohdiamon@gmail.com', '$2y$10$blqsiBtYzUTDbA4k1c4uJuNqJmusH4gS3v7C1tav1MYXV9alV.8b6', '2026-01-16 16:44:37'),
(11, 'John Oche', 'johnoche22@gmail.com', '$2y$10$72ctKoQ2LdgXzhgUXEStKe7Thnhanb4uW7d5cOQLklf2QLIxhbAoW', '2026-01-18 13:07:19');

-- --------------------------------------------------------

--
-- Table structure for table `registrations`
--

CREATE TABLE `registrations` (
  `id` int(11) NOT NULL,
  `event_id` int(11) DEFAULT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `gender` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `location` varchar(100) DEFAULT NULL,
  `expectation` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `token` (`token`),
  ADD KEY `host_id` (`host_id`);

--
-- Indexes for table `hosts`
--
ALTER TABLE `hosts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `registrations`
--
ALTER TABLE `registrations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `event_id` (`event_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `hosts`
--
ALTER TABLE `hosts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `registrations`
--
ALTER TABLE `registrations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `events`
--
ALTER TABLE `events`
  ADD CONSTRAINT `events_ibfk_1` FOREIGN KEY (`host_id`) REFERENCES `hosts` (`id`);

--
-- Constraints for table `registrations`
--
ALTER TABLE `registrations`
  ADD CONSTRAINT `registrations_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
