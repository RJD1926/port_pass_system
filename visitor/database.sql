-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 26, 2026 at 05:22 PM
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
-- Database: `port_pass_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `passes`
--

CREATE TABLE `passes` (
  `id` int(11) NOT NULL,
  `visitor_id` int(11) NOT NULL,
  `pass_number` varchar(30) NOT NULL,
  `purpose` varchar(255) NOT NULL,
  `destination` varchar(100) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `vehicle_number` varchar(20) DEFAULT NULL,
  `status` enum('Pending','Approved','Rejected','Used','Expired') DEFAULT 'Pending',
  `remarks` text DEFAULT NULL,
  `check_in` datetime DEFAULT NULL,
  `check_out` datetime DEFAULT NULL,
  `applied_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `visit_count` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `passes`
--

INSERT INTO `passes` (`id`, `visitor_id`, `pass_number`, `purpose`, `destination`, `start_date`, `end_date`, `vehicle_number`, `status`, `remarks`, `check_in`, `check_out`, `applied_at`, `visit_count`) VALUES
(5, 6, 'PP-20260927-1214', '1', 'Main Harbor Gate', '2026-09-27', '2026-10-04', 'mh-0001', 'Expired', NULL, NULL, NULL, '2026-09-27 08:20:09', 2),
(6, 6, 'PP-20260927-3702', '3', 'Warehousing & Logistics Zone A', '0000-00-00', '0000-00-00', 'mh-0002', 'Rejected', 'date is note proper', NULL, NULL, '2026-09-27 15:02:42', 1),
(7, 6, 'PP-20260928-2835', 'date', 'Main Harbor Gate', '2026-09-28', '2026-10-05', 'mh-0002', 'Rejected', 'd', NULL, NULL, '2026-09-28 08:28:52', 0),
(8, 6, 'PP-20260928-1987', 'w', 'Main Harbor Gate', '2026-09-28', '2026-10-05', 'mh-0002', 'Expired', NULL, NULL, NULL, '2026-09-28 08:53:05', 0),
(9, 6, 'PP-20260928-7332', 'q', 'Main Harbor Gate', '2026-09-28', '2026-10-05', 'mh-0002', 'Expired', NULL, NULL, NULL, '2026-09-28 08:53:32', 0),
(10, 6, 'PP-20260928-7806', 'a', 'Warehousing & Logistics Zone A', '2026-09-28', '2026-11-05', 'mh-0002', 'Expired', NULL, NULL, NULL, '2026-09-28 08:56:42', 0),
(11, 6, 'PP-20260928-6256', 'q', 'Warehousing & Logistics Zone A', '0000-00-00', '0000-00-00', 'mh-0002', 'Pending', NULL, NULL, NULL, '2026-09-28 09:44:55', 0),
(12, 6, 'PP-20260928-2485', 'a', 'Main Harbor Gate', '0000-00-00', '0000-00-00', 'mh-0003a', 'Pending', NULL, NULL, NULL, '2026-09-28 09:57:55', 0),
(13, 6, 'PP-20260928-6649', 'a', 'Warehousing & Logistics Zone A', '0000-00-00', '0000-00-00', 'mh-0001a', 'Pending', NULL, NULL, NULL, '2026-09-28 09:58:29', 0),
(14, 6, 'PP-20260928-2732', 'aa', 'Dry Dock Operations Yard', '2026-10-26', '2026-11-02', 'mh-0002a', 'Expired', NULL, NULL, NULL, '2026-09-28 09:58:47', 0),
(15, 6, 'PP-20260928-9743', 'q', 'Dry Dock Operations Yard', '0000-00-00', '0000-00-00', 'mh-0002q', 'Pending', NULL, NULL, NULL, '2026-09-28 09:59:41', 0),
(16, 6, 'PP-20260928-5984', 'qqq', 'Terminal 1 (Passenger/Cruise)', '0000-00-00', '0000-00-00', 'mh-0004', 'Pending', NULL, NULL, NULL, '2026-09-28 09:59:56', 0),
(17, 6, 'PP-20260928-8269', 'qq', 'Terminal 2 (Cargo/Berth)', '0000-00-00', '0000-00-00', 'mh-0005', 'Pending', NULL, NULL, NULL, '2026-09-28 10:00:05', 0),
(18, 6, 'PP-20260928-5367', 'qq', 'Warehousing & Logistics Zone A', '0000-00-00', '0000-00-00', 'mh-0006', 'Pending', NULL, NULL, NULL, '2026-09-28 10:00:16', 0),
(19, 6, 'PP-20260928-8250', 'q', 'Terminal 2 (Cargo/Berth)', '0000-00-00', '0000-00-00', 'ww', 'Pending', NULL, NULL, NULL, '2026-09-28 10:13:57', 0),
(20, 6, 'PP-20260928-7795', 'qqqqqqqq', 'Warehousing & Logistics Zone A', '0000-00-00', '0000-00-00', 'mh-0003', 'Pending', NULL, NULL, NULL, '2026-09-28 10:14:03', 0),
(21, 6, 'PP-20260928-7958', 'qqqqqqqqqqqqqqqq`', 'Main Harbor Gate', '0000-00-00', '0000-00-00', 'mh-0001', 'Rejected', 'haf payment and also duey date is gone', NULL, NULL, '2026-09-28 10:14:12', 0),
(22, 6, 'PP-20260928-5380', 'qqqqqqqqqqq', 'Terminal 1 (Passenger/Cruise)', '2026-08-28', '2026-08-05', 'mh-0002', 'Expired', NULL, NULL, NULL, '2026-09-28 10:14:27', 0),
(25, 6, 'PP-20261023-9242', 'shcb', 'Terminal 1 (Passenger/Cruise)', '2026-10-23', '2026-10-30', 'mh-0002', 'Expired', NULL, NULL, NULL, '2026-10-23 04:47:18', 1),
(26, 6, 'PP-20261023-7075', 'ddcce', 'Main Harbor Gate', '2026-10-23', '2026-10-30', 'mh-0001', 'Expired', NULL, NULL, NULL, '2026-10-23 05:17:01', 2),
(27, 10, 'PP-20261026-2410', 'cargo', 'Main Harbor Gate', '2026-10-26', '2026-11-02', 'gj05-m-8909', 'Expired', NULL, NULL, NULL, '2026-10-26 05:47:32', 2),
(28, 6, 'PP-20261126-7565', 'aa', 'Main Harbor Gate', '2026-11-26', '2026-12-03', 'mh-0001', 'Approved', NULL, NULL, NULL, '2026-11-26 16:19:50', 0);

-- --------------------------------------------------------

--
-- Table structure for table `pass_visits`
--

CREATE TABLE `pass_visits` (
  `id` int(11) NOT NULL,
  `pass_id` int(11) NOT NULL,
  `check_in` datetime DEFAULT NULL,
  `check_out` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pass_visits`
--

INSERT INTO `pass_visits` (`id`, `pass_id`, `check_in`, `check_out`) VALUES
(9, 5, '2026-09-27 17:17:00', '2026-09-27 17:20:00'),
(10, 5, '2026-09-28 14:00:29', '2026-09-28 14:00:30'),
(11, 6, '2026-09-28 14:01:27', '2026-09-28 14:01:28'),
(14, 25, '2026-10-23 10:19:43', '2026-10-23 10:19:51'),
(15, 26, '2026-10-23 10:48:07', '2026-10-23 10:48:10'),
(16, 26, '2026-10-23 10:48:38', '2026-10-23 10:48:40'),
(18, 27, '2026-10-26 11:24:44', '2026-10-26 11:24:48'),
(19, 27, '2026-10-26 11:25:17', '2026-10-26 11:25:19');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('visitor','admin','guard') NOT NULL DEFAULT 'visitor',
  `gender` varchar(10) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `address` text DEFAULT NULL,
  `id_proof_type` varchar(50) DEFAULT NULL,
  `id_proof_number` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `password`, `role`, `gender`, `dob`, `address`, `id_proof_type`, `id_proof_number`, `created_at`) VALUES
(6, 'Bhavik Patel ', 'bhavikd1600@gmail.com', '8734951971', '$2y$10$e3UgtN4R2kFlReRBAi.MSuIuaQLEQAvo9QXhuVsiU1zNs/6Sp7km2', 'visitor', 'Male', '2007-03-14', 'G-508,Suman vandan p-2, jahangirpura, surat.', 'Passport', 'dcscefds23232xd1', '2026-09-27 08:19:26'),
(7, 'Jignesh Parate', 'jignesh@gmail.com', '8734951971', '$2y$10$UBfHFr1T19i9LBrxGavTTeOLqKy51gzWlQ2k1yqTmC5WVWidIgIfO', 'guard', 'Male', '2007-08-28', 'G-508,Suman vandan p-2, jahangirpura, surat', 'PAN Card', 'dcscefds23232xd1', '2026-09-27 11:46:46'),
(10, 'abc', 'abc@gmail.com', '7890987654', '$2y$10$Rs8YEGGo0G9zImdk6a8gHOjr8tCwDcb0SM16BHc99LeLEOzXZ8zWu', 'visitor', 'Female', '2026-10-14', 'hajira port,surat', 'Passport', '1234566', '2026-10-26 05:45:43');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `passes`
--
ALTER TABLE `passes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pass_number` (`pass_number`),
  ADD KEY `visitor_id` (`visitor_id`);

--
-- Indexes for table `pass_visits`
--
ALTER TABLE `pass_visits`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pass_id` (`pass_id`);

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
-- AUTO_INCREMENT for table `passes`
--
ALTER TABLE `passes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `pass_visits`
--
ALTER TABLE `pass_visits`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `passes`
--
ALTER TABLE `passes`
  ADD CONSTRAINT `passes_ibfk_1` FOREIGN KEY (`visitor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pass_visits`
--
ALTER TABLE `pass_visits`
  ADD CONSTRAINT `pass_visits_ibfk_1` FOREIGN KEY (`pass_id`) REFERENCES `passes` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
