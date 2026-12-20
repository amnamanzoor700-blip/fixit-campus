-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 20, 2026 at 08:10 PM
-- Server version: 10.11.20-MariaDB
-- PHP Version: 8.2.37

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `fixit_campus`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`) VALUES
(1, 'Classroom'),
(4, 'Electricity'),
(3, 'Furniture'),
(5, 'Internet Connectivity'),
(2, 'Laboratory'),
(6, 'Other');

-- --------------------------------------------------------

--
-- Table structure for table `complaints`
--

CREATE TABLE `complaints` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `title` varchar(120) NOT NULL,
  `location` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `priority` enum('Low','Medium','High') NOT NULL DEFAULT 'Medium',
  `status` enum('Pending','In Progress','Resolved','Rejected') NOT NULL DEFAULT 'Pending',
  `admin_remarks` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `complaints`
--

INSERT INTO `complaints` (`id`, `user_id`, `category_id`, `title`, `location`, `description`, `priority`, `status`, `admin_remarks`, `created_at`, `updated_at`) VALUES
(1, 2, 5, 'Wi-Fi not working', 'Library, 1st floor', 'The Wi-Fi keeps disconnecting every few minutes.', 'High', 'In Progress', 'IT team checking the access point in Remarks.', '2026-12-20 22:26:02', '2026-12-20 22:29:39'),
(2, 3, 3, 'Broken chair', 'Room C-12', 'Two chairs in the third row have broken legs.', 'Medium', 'Pending', NULL, '2026-12-20 23:44:09', '2026-12-20 23:44:09'),
(3, 4, 4, 'Fan not working', 'Lab 3, CS Department', 'The ceiling fan near the window does not turn on.', 'Low', 'Pending', NULL, '2026-12-20 23:46:34', '2026-12-20 23:46:34'),
(4, 5, 2, 'Projector not working', 'Lab 2, CS Department', 'The projector in Lab 2 shows no display during lectures.', 'High', 'Pending', NULL, '2026-12-20 23:49:53', '2026-12-20 23:49:53'),
(5, 6, 1, 'Whiteboard damaged', 'Room A-05, Academic Block', 'The whiteboard has deep scratches and markers do not erase properly.', 'Medium', 'Pending', NULL, '2026-12-20 23:51:47', '2026-12-20 23:51:47');

-- --------------------------------------------------------

--
-- Table structure for table `status_history`
--

CREATE TABLE `status_history` (
  `id` int(11) NOT NULL,
  `complaint_id` int(11) NOT NULL,
  `old_status` varchar(20) DEFAULT NULL,
  `new_status` varchar(20) NOT NULL,
  `changed_by` int(11) NOT NULL,
  `remarks` varchar(255) DEFAULT NULL,
  `changed_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `status_history`
--

INSERT INTO `status_history` (`id`, `complaint_id`, `old_status`, `new_status`, `changed_by`, `remarks`, `changed_at`) VALUES
(1, 1, NULL, 'Pending', 2, 'Complaint submitted', '2026-12-20 22:26:02'),
(2, 1, 'Pending', 'In Progress', 1, 'IT team checking the access point in Remarks.', '2026-12-20 22:29:39'),
(3, 2, NULL, 'Pending', 3, 'Complaint submitted', '2026-12-20 23:44:09'),
(4, 3, NULL, 'Pending', 4, 'Complaint submitted', '2026-12-20 23:46:34'),
(5, 4, NULL, 'Pending', 5, 'Complaint submitted', '2026-12-20 23:49:53'),
(6, 5, NULL, 'Pending', 6, 'Complaint submitted', '2026-12-20 23:51:47');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `reg_no` varchar(40) NOT NULL,
  `email` varchar(120) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('student','admin') NOT NULL DEFAULT 'student',
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `reg_no`, `email`, `password_hash`, `role`, `created_at`) VALUES
(1, 'Maintenance Admin', 'ADMIN-001', 'admin@cuisahiwal.edu.pk', '$2y$10$DjbG.d.Rfli1FJsrIxOPI.yH6h7xhuEfZhP.hUZ5YhpeZeTaR6zsC', 'admin', '2026-12-20 22:02:43'),
(2, 'Shahzadi Amna Manzoor', 'FA23-BSE-077', 'amnamanzoor700@gmail.com', '$2y$10$K0OATvu2Dr85zkB6JXHkcOLFIu9L1hBrKCoyDgsLCS4CCaKPaYGoW', 'student', '2026-12-20 22:22:25'),
(3, 'Taiba Manzoor', 'FA23-BSE-07', 'taibamanzoor1424@gmail.com', '$2y$10$bJ7LdDQto1g3BtpRKNBPK.vUfY17Yu6typT00Dhp3l5.Eqc1mrHdG', 'student', '2026-12-20 23:42:08'),
(4, 'Aqsa', 'FA23-BSE-068', 'Aqsa@gmail.com', '$2y$10$XM5Eam7KPk5BFeC5pBxp9.bjyCqdSnge3dHpI8QcmuM1LjHLNa6He', 'student', '2026-12-20 23:45:29'),
(5, 'Abdullah', 'FA23-BSE-051', 'abdullah@gmail.com', '$2y$10$ZuBgJoDDAN1STRGkFusFO.AmyhLKYGuW6CsaP8tAdSnnCErpM92vm', 'student', '2026-12-20 23:49:06'),
(6, 'M. Tayyab', 'FA23-BSE-012', 'tayyab@gmail.com', '$2y$10$ZoqdEM8XwzIJsZx1gHQrhuVEY/ACe.ommXrHk7xVJM80CE7GAVxRO', 'student', '2026-12-20 23:50:44');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `complaints`
--
ALTER TABLE `complaints`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `status_history`
--
ALTER TABLE `status_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `complaint_id` (`complaint_id`),
  ADD KEY `changed_by` (`changed_by`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `reg_no` (`reg_no`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `complaints`
--
ALTER TABLE `complaints`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `status_history`
--
ALTER TABLE `status_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `complaints`
--
ALTER TABLE `complaints`
  ADD CONSTRAINT `complaints_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `complaints_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);

--
-- Constraints for table `status_history`
--
ALTER TABLE `status_history`
  ADD CONSTRAINT `status_history_ibfk_1` FOREIGN KEY (`complaint_id`) REFERENCES `complaints` (`id`),
  ADD CONSTRAINT `status_history_ibfk_2` FOREIGN KEY (`changed_by`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
