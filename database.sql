-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 08, 2025 at 06:27 AM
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
-- Database: `security_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

CREATE TABLE `attendance` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `date` date NOT NULL,
  `status` enum('Present','Absent') NOT NULL,
  `username` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `attendance`
--

INSERT INTO `attendance` (`id`, `user_id`, `date`, `status`, `username`) VALUES
(6, 6, '2025-03-06', 'Present', NULL),
(7, 6, '2025-03-07', 'Absent', NULL),
(8, 6, '2025-03-08', 'Absent', NULL),
(9, 6, '2025-03-21', 'Absent', NULL),
(10, 6, '2025-03-24', 'Present', NULL),
(11, 6, '2025-03-26', 'Present', NULL),
(12, 6, '2025-03-29', 'Present', NULL),
(13, 6, '2025-03-20', 'Absent', NULL),
(14, 6, '2025-03-03', 'Present', NULL),
(15, 6, '2025-03-28', 'Absent', NULL),
(16, 6, '2025-05-05', 'Present', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `duties`
--

CREATE TABLE `duties` (
  `id` int(11) NOT NULL,
  `security_id` int(11) NOT NULL,
  `location` varchar(255) NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `break_time` time NOT NULL,
  `notes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `duties`
--

INSERT INTO `duties` (`id`, `security_id`, `location`, `start_time`, `end_time`, `break_time`, `notes`) VALUES
(16, 6, 'Admin block', '21:56:00', '21:56:00', '21:56:00', ''),
(19, 6, 'Admin block', '22:06:00', '22:06:00', '22:06:00', ''),
(20, 6, 'M gate', '22:12:00', '22:12:00', '22:12:00', ''),
(21, 6, 'M gate', '22:39:00', '22:39:00', '22:40:00', ''),
(24, 6, 'M gate', '18:51:00', '18:53:00', '18:50:00', ''),
(25, 6, 'Admin block', '18:49:00', '18:49:00', '18:49:00', 'Hello'),
(26, 6, 'hghg', '14:20:00', '14:21:00', '14:21:00', 'jkh'),
(27, 6, 'dfff', '14:28:00', '14:28:00', '14:28:00', ''),
(28, 6, 'eref', '14:31:00', '14:31:00', '14:31:00', 'ewrwr'),
(29, 6, 'Admin block', '14:32:00', '14:32:00', '14:32:00', 'rt5ryry'),
(30, 6, 'M gate', '14:15:00', '14:15:00', '14:15:00', 'kkk');

-- --------------------------------------------------------

--
-- Table structure for table `leave_requests`
--

CREATE TABLE `leave_requests` (
  `id` int(11) NOT NULL,
  `security_id` int(11) DEFAULT NULL,
  `leave_type` enum('sick_leave','normal_leave','overduty') DEFAULT NULL,
  `start_date` datetime DEFAULT NULL,
  `end_date` datetime DEFAULT NULL,
  `proof` varchar(255) DEFAULT NULL,
  `status` enum('pending','approved','declined') DEFAULT 'pending',
  `justification` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `leave_requests`
--

INSERT INTO `leave_requests` (`id`, `security_id`, `leave_type`, `start_date`, `end_date`, `proof`, `status`, `justification`) VALUES
(12, 6, 'normal_leave', '2025-03-02 21:36:00', '2025-03-02 21:36:00', 'uploads/Online Campus Security Management System.pdf', 'approved', NULL),
(14, 6, 'normal_leave', '2025-03-07 17:47:00', '2025-03-07 17:47:00', 'uploads/Online Campus Security Management System.pdf', 'declined', NULL),
(16, 6, 'normal_leave', '2025-03-07 18:52:00', '2025-03-07 18:52:00', 'uploads/Online Campus Security Management System.pdf', 'approved', NULL),
(17, 6, 'normal_leave', '2025-03-24 11:22:00', '2025-03-24 11:22:00', '', 'declined', 'None'),
(18, 6, 'sick_leave', '2025-03-24 11:39:00', '2025-03-24 11:39:00', '', 'approved', 'none'),
(19, 6, 'normal_leave', '2025-03-24 11:39:00', '2025-03-24 11:39:00', '', 'declined', 'no'),
(20, 6, 'overduty', '2025-03-24 11:39:00', '2025-03-24 11:39:00', '', 'approved', 'okay'),
(21, 6, 'sick_leave', '2025-03-20 14:22:00', '2025-03-29 14:22:00', '', 'approved', 'fg'),
(22, 6, 'sick_leave', '2025-03-04 14:21:00', '2025-04-04 14:21:00', 'uploads/Java connectivity with MongoDB - EX9.pdf', 'approved', 'kk');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('Security','Manager','Administrator') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `role`) VALUES
(6, 'User', 'user@gmail.com', '$2y$10$3aIfwT0fa0zn7PCIjgUS5OHa0rUuJ6qAs7UIOMxwlSlchMqGLnh8C', 'Security'),
(7, 'manager', 'manager@gmail.com', '$2y$10$HyRJaT.mJiM5ZW0sQAdwgOuZD95TLcfPR538xZJGHggWJf3/F1wc.', 'Manager'),
(10, 'hhhh', 'hhh@gmail.com', '$2y$10$0UpCe7Il6A5jiWObfZsAR.zKS/yfxGYID0wOrwYZlao/.xA2/7Vua', 'Manager'),
(11, 'admin', 'admin@gmail.com', '$2y$10$VjW4DGHtSnGBLlWO1hu0EOwvqC519xzME3S6mkf3LQbg.n9KzfQmu', 'Administrator'),
(12, 'SXYZ', 'security@gmail.com', '$2y$10$LHMXTmxHGOKoyFpgk93RJeNmUe0JATtKJ2Ww/uRWL38Oq9tVqq4fC', 'Security'),
(13, 'MXYZ', 'manager1@gmail.com', '$2y$10$0CmAVrd4EZVQVuaFnKW0eevLiAR4vPHxVwvpcSo/bJC8Yc0MGf4K2', 'Manager');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_user` (`user_id`);

--
-- Indexes for table `duties`
--
ALTER TABLE `duties`
  ADD PRIMARY KEY (`id`),
  ADD KEY `security_id` (`security_id`);

--
-- Indexes for table `leave_requests`
--
ALTER TABLE `leave_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `security_id` (`security_id`);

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
-- AUTO_INCREMENT for table `attendance`
--
ALTER TABLE `attendance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `duties`
--
ALTER TABLE `duties`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `leave_requests`
--
ALTER TABLE `leave_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `attendance`
--
ALTER TABLE `attendance`
  ADD CONSTRAINT `attendance_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `duties`
--
ALTER TABLE `duties`
  ADD CONSTRAINT `duties_ibfk_1` FOREIGN KEY (`security_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `leave_requests`
--
ALTER TABLE `leave_requests`
  ADD CONSTRAINT `leave_requests_ibfk_1` FOREIGN KEY (`security_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
