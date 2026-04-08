-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 22, 2026 at 03:55 PM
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
-- Database: `taxi_dispatch_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `drivers`
--

CREATE TABLE `drivers` (
  `driver_id` int(11) NOT NULL,
  `license_number` varchar(20) NOT NULL,
  `status` varchar(20) DEFAULT 'Offline',
  `national_id` varchar(20) NOT NULL,
  `plate_number` varchar(20) NOT NULL,
  `current_status` enum('Available','Busy','Offline') DEFAULT 'Offline',
  `current_location` point DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `drivers`
--

INSERT INTO `drivers` (`driver_id`, `license_number`, `status`, `national_id`, `plate_number`, `current_status`, `current_location`) VALUES
(12, '09890809', 'Active', '657853322', 'KCD 777R', 'Available', 0x00000000010100000021b0726891edf2bf6666666666764240),
(19, '28782298', 'Offline', '67828729', 'KCF 005A', 'Offline', 0x00000000010100000000000000000000000000000000000000);

-- --------------------------------------------------------

--
-- Table structure for table `emergency_alerts`
--

CREATE TABLE `emergency_alerts` (
  `alert_id` int(11) NOT NULL,
  `driver_id` int(11) DEFAULT NULL,
  `location_coords` varchar(100) DEFAULT NULL,
  `alert_time` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` varchar(20) DEFAULT 'Unresolved'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `emergency_alerts`
--

INSERT INTO `emergency_alerts` (`alert_id`, `driver_id`, `location_coords`, `alert_time`, `status`) VALUES
(1, 10, '-1.1533967862772039,36.962764563020066', '2026-03-09 06:08:08', 'Unresolved'),
(2, 13, '-1.1532684236252544,36.962965927698576', '2026-03-10 12:13:43', 'Unresolved'),
(3, 13, '-1.1532684236252544,36.962965927698576', '2026-03-10 12:13:43', 'Unresolved'),
(4, 13, '-1.1532684236252544,36.962965927698576', '2026-03-10 12:13:54', 'Unresolved');

-- --------------------------------------------------------

--
-- Table structure for table `payments_and_ratings`
--

CREATE TABLE `payments_and_ratings` (
  `payment_id` int(11) NOT NULL,
  `trip_id` int(11) NOT NULL,
  `amount_paid` decimal(10,2) NOT NULL,
  `mpesa_receipt_code` varchar(20) DEFAULT NULL,
  `star_rating` tinyint(4) DEFAULT NULL,
  `comments` text DEFAULT NULL
) ;

-- --------------------------------------------------------

--
-- Table structure for table `trips`
--

CREATE TABLE `trips` (
  `trip_id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `driver_id` int(11) NOT NULL,
  `pickup_point` varchar(255) NOT NULL,
  `destination` varchar(255) NOT NULL,
  `pickup_coords` varchar(255) DEFAULT NULL,
  `fare_amount` decimal(10,2) NOT NULL,
  `trip_status` enum('Pending','In-Progress','Arrived','Completed','Cancelled') DEFAULT NULL,
  `rating` int(1) DEFAULT 0,
  `trip_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `accepted_at` datetime DEFAULT NULL,
  `completed_at` datetime DEFAULT NULL,
  `cancelled_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `trips`
--

INSERT INTO `trips` (`trip_id`, `customer_id`, `driver_id`, `pickup_point`, `destination`, `pickup_coords`, `fare_amount`, `trip_status`, `rating`, `trip_date`, `accepted_at`, `completed_at`, `cancelled_at`) VALUES
(1, 9, 3, 'Theta ward', 'Fat Rain Films, Mbabane Road, Kilimani location, Kilimani ward, Kilimani division, Westlands, Nairobi, Nairobi County, 54102, Kenya', NULL, 1549.85, 'Cancelled', 5, '2026-03-08 17:21:01', NULL, '2026-03-17 00:26:48', NULL),
(2, 9, 3, '1st Sunrise Avenue, Gatongora ward', 'Marble Arch Hotel, Lagos Road, City Centre sublocation, Starehe location, CBD division, Starehe, Nairobi, Nairobi County, 00600, Kenya', NULL, 1118.05, 'Cancelled', 5, '2026-03-09 06:09:22', NULL, '2026-03-17 00:26:48', NULL),
(3, 9, 3, '1st Sunrise Avenue, Gatongora ward', 'Vine Arch, Kiambu Road, Roysambu sublocation, Roysambu location, Roysambu division, Kasarani, Nairobi, Nairobi County, 00621, Kenya', NULL, 1005.67, 'Cancelled', 5, '2026-03-09 08:09:24', NULL, '2026-03-17 00:26:48', NULL),
(4, 9, 3, '1st Sunrise Avenue, Gatongora ward', 'Custom Point', NULL, 590.06, 'Cancelled', 5, '2026-03-09 08:13:56', NULL, '2026-03-17 00:26:48', NULL),
(6, 9, 12, 'Kwa Kairu Road, Theta ward', 'KICC Tower, Harambee Avenue, Central Business District, Starehe location, CBD division, Starehe, Nairobi, Nairobi County, 00200, Kenya', '-1.1426458415672336,36.97797920408591', 1300.96, 'Completed', 5, '2026-03-13 12:09:46', '2026-03-15 15:11:28', '2026-03-15 15:12:55', NULL),
(7, 9, 12, 'Theta ward', 'KICC Tower, Harambee Avenue, Central Business District, Starehe location, CBD division, Starehe, Nairobi, Nairobi County, 00200, Kenya', '-1.1418823743243423,36.970605832820624', 1266.75, 'Completed', 5, '2026-03-15 14:31:33', '2026-03-15 15:34:45', '2026-03-15 15:35:20', NULL),
(8, 9, 12, 'My Location', 'KICC Tower, Harambee Avenue, Central Business District, Starehe location, CBD division, Starehe, Nairobi, Nairobi County, 00200, Kenya', '-1.141950391544766,36.970603996611146', 1267.08, 'Completed', 5, '2026-03-16 18:04:29', '2026-03-16 19:05:07', '2026-03-16 19:06:52', NULL),
(9, 9, 12, 'My Location', 'KICC Tower, Harambee Avenue, Central Business District, Starehe location, CBD division, Starehe, Nairobi, Nairobi County, 00200, Kenya', '-1.1417989736039613,36.97064037376307', 1266.25, 'Completed', 5, '2026-03-16 18:13:19', '2026-03-16 19:14:30', '2026-03-16 21:15:49', NULL),
(10, 9, 12, 'My Location', 'KICC Tower, Harambee Avenue, Central Business District, Starehe location, CBD division, Starehe, Nairobi, Nairobi County, 00200, Kenya', '-1.1420430000000001,36.970600000000005', 0.00, 'Completed', 5, '2026-03-16 18:24:20', '2026-03-16 19:24:52', '2026-03-16 21:25:19', NULL),
(11, 9, 12, 'My Location', 'KICC Tower, Harambee Avenue, Central Business District, Starehe location, CBD division, Starehe, Nairobi, Nairobi County, 00200, Kenya', '-1.1419517220636715,36.970654885240506', 0.00, 'Completed', 5, '2026-03-16 18:40:45', '2026-03-16 19:41:21', '2026-03-16 19:41:29', NULL),
(12, 9, 12, 'My Location', 'KICC Tower, Harambee Avenue, Central Business District, Starehe location, CBD division, Starehe, Nairobi, Nairobi County, 00200, Kenya', '-1.1420651048539578,36.97064510318246', 1267.26, 'Completed', 4, '2026-03-16 19:03:52', '2026-03-16 20:04:28', '2026-03-16 23:04:30', NULL),
(13, 9, 12, 'My Location', 'KICC Tower, Harambee Avenue, Central Business District, Starehe location, CBD division, Starehe, Nairobi, Nairobi County, 00200, Kenya', '-1.1419593333333333,36.970619666666664', 1267.08, 'Completed', 3, '2026-03-16 20:05:13', '2026-03-16 21:06:02', '2026-03-16 23:07:04', NULL),
(14, 9, 12, 'My Location', 'KICC Tower, Harambee Avenue, Central Business District, Starehe location, CBD division, Starehe, Nairobi, Nairobi County, 00200, Kenya', '-1.1419612945885789,36.97060832171632', 1267.13, 'Completed', 3, '2026-03-16 20:28:21', '2026-03-16 21:28:54', '2026-03-16 23:35:08', NULL),
(15, 9, 12, 'My Location', 'KICC Tower, Harambee Avenue, Central Business District, Starehe location, CBD division, Starehe, Nairobi, Nairobi County, 00200, Kenya', '-1.1418470279554893,36.97067246961303', 1266.40, 'Completed', 4, '2026-03-16 21:55:35', '2026-03-16 22:56:23', '2026-03-17 00:57:03', NULL),
(16, 18, 12, '1st Sunrise Avenue', 'Jomo Kenyatta International Airport, Freight Terminal Road, Embakasi, Nairobi, Nairobi County, 74416, Kenya', '-1.153373,36.963078', 1227.00, '', 3, '2026-03-17 13:16:41', '2026-03-17 14:17:59', '2026-03-17 16:19:11', NULL),
(17, 20, 12, 'Theta ward', 'KICC Tower, Harambee Avenue, Central Business District, Starehe location, CBD division, Starehe, Nairobi, Nairobi County, 00200, Kenya', '-1.1416879105514013,36.970700501972225', 1265.55, 'Completed', 4, '2026-03-18 15:31:50', '2026-03-18 16:32:39', '2026-03-18 16:32:46', NULL),
(18, 20, 12, 'Theta ward', 'KICC Tower, Harambee Avenue, Central Business District, Starehe location, CBD division, Starehe, Nairobi, Nairobi County, 00200, Kenya', '-1.1419904807167003,36.97058226944322', 1267.26, 'Completed', 0, '2026-03-18 19:57:24', '2026-03-18 20:58:01', '2026-03-18 20:58:36', NULL),
(19, 20, 12, 'Theta ward', 'Jom timber hardware, Nderi road, Laini Saba ward, Kibra, Nairobi, Nairobi County, 00202, Kenya', '-1.1419873977982635,36.970584686408785', 1561.18, 'Completed', 0, '2026-03-18 20:03:40', '2026-03-18 21:04:16', '2026-03-18 21:04:28', NULL),
(20, 20, 12, 'Theta ward', 'KICC Tower, Harambee Avenue, Central Business District, Starehe location, CBD division, Starehe, Nairobi, Nairobi County, 00200, Kenya', '-1.1419914855815365,36.97060928338599', 1267.26, 'Completed', 0, '2026-03-18 20:16:41', '2026-03-18 21:17:17', '2026-03-18 21:17:33', NULL),
(21, 20, 12, 'Theta ward', 'KICC Tower, Harambee Avenue, Central Business District, Starehe location, CBD division, Starehe, Nairobi, Nairobi County, 00200, Kenya', '-1.1419548944098519,36.970600736757234', 1267.12, '', 0, '2026-03-18 20:26:22', '2026-03-18 21:26:47', '2026-03-18 21:26:54', NULL),
(22, 20, 12, 'Theta ward', 'KICC Tower, Harambee Avenue, Central Business District, Starehe location, CBD division, Starehe, Nairobi, Nairobi County, 00200, Kenya', '-1.1419635368042818,36.97059604623325', 1267.17, 'Completed', 4, '2026-03-18 20:33:31', '2026-03-18 21:34:04', '2026-03-18 21:34:15', NULL),
(23, 20, 12, 'Theta ward', 'KICC Tower, Harambee Avenue, Central Business District, Starehe location, CBD division, Starehe, Nairobi, Nairobi County, 00200, Kenya', '-1.1419831663536846,36.970587344717295', 1267.26, 'Cancelled', 0, '2026-03-19 13:04:08', '2026-03-19 14:15:07', NULL, NULL),
(24, 20, 12, '1st Sunrise Avenue, Gatongora ward', 'Zetech University - Nairobi City Campus, Moi Avenue, Central Business District, Starehe location, CBD division, Starehe, Nairobi, Nairobi County, 00300, Kenya', '-1.1533231069957082,36.963096638240344', 1199.48, 'Completed', 4, '2026-03-19 13:18:57', '2026-03-19 14:21:01', '2026-03-19 14:21:11', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `phone_number` varchar(15) NOT NULL,
  `email` varchar(100) NOT NULL,
  `national_id` varchar(50) DEFAULT NULL,
  `license_number` varchar(50) DEFAULT NULL,
  `plate_number` varchar(20) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `user_role` enum('Admin','Driver','Customer') NOT NULL,
  `status` varchar(20) DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `fullname`, `phone_number`, `email`, `national_id`, `license_number`, `plate_number`, `password`, `user_role`, `status`, `created_at`) VALUES
(1, 'Admin User', '0710632901', 'jared@gmail.com', NULL, NULL, NULL, '$2y$10$e0MYzXy..6L.EdbWzqK3ue5ZJzN7W.V8H.D8rM.U.Z.Z.Z.Z.Z.Z.', 'Admin', 'Active', '2026-03-03 12:45:57'),
(9, 'admin', '0745637822', 'admin@gamil.com', NULL, NULL, NULL, '$2y$10$MsFu3L4bJooQ6YpiSmNOcOdlK2llJpJUuWmmIJilJuBDE98xTLkGq', 'Customer', 'Active', '2026-03-03 13:05:21'),
(10, 'admin', '0745637821', 'admin@gmail.com', NULL, NULL, NULL, '$2y$10$Mp8b9yNQGWm8YoEIfdUPhOIVtV7I27AHfni7bcS2qVfd5qZr2YuIG', 'Admin', 'Offline', '2026-03-03 13:06:05'),
(12, 'luca mk', '0798654321', 'luca@gmail.com', NULL, NULL, NULL, '$2y$10$6X4MrgKh8CgSPvAQ5X/MGeL0HPIQUuc60YE6GbP.VJbkRF0wKYOcy', 'Driver', 'Active', '2026-03-08 14:49:49'),
(18, 'Levis Nduka Muasa', '0710632933', 'levis@gmail.com', NULL, NULL, NULL, '$2y$10$7jSAn35.FdZ8hfgC68A/me5eRLi0PRlNrMsnQ0DVR1OkmKcS2AmsO', 'Customer', 'Pending', '2026-03-17 13:15:38'),
(19, 'jen k', '0766442211', 'jen@gmail.com', NULL, NULL, NULL, '$2y$10$pzmMWsezvjSX8oEFmKgSQ.DXkxxFu9bEdHRbcH3pVEe0qC8p86cbi', 'Driver', 'Active', '2026-03-18 13:08:29'),
(20, 'Levis Muasa', '0765432718', 'levisnduka@gmail.com', NULL, NULL, NULL, '$2y$10$U.UQLc..g4z.NBOkp/ewWeJJPdtXXEXrRAtCUoXNytpp9XRPKS0MS', 'Customer', 'Pending', '2026-03-18 13:52:11');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `drivers`
--
ALTER TABLE `drivers`
  ADD PRIMARY KEY (`driver_id`),
  ADD UNIQUE KEY `license_number` (`license_number`),
  ADD UNIQUE KEY `national_id` (`national_id`),
  ADD UNIQUE KEY `plate_number` (`plate_number`);

--
-- Indexes for table `emergency_alerts`
--
ALTER TABLE `emergency_alerts`
  ADD PRIMARY KEY (`alert_id`);

--
-- Indexes for table `payments_and_ratings`
--
ALTER TABLE `payments_and_ratings`
  ADD PRIMARY KEY (`payment_id`),
  ADD UNIQUE KEY `mpesa_receipt_code` (`mpesa_receipt_code`),
  ADD KEY `trip_id` (`trip_id`);

--
-- Indexes for table `trips`
--
ALTER TABLE `trips`
  ADD PRIMARY KEY (`trip_id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `driver_id` (`driver_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `phone_number` (`phone_number`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `emergency_alerts`
--
ALTER TABLE `emergency_alerts`
  MODIFY `alert_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `payments_and_ratings`
--
ALTER TABLE `payments_and_ratings`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `trips`
--
ALTER TABLE `trips`
  MODIFY `trip_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `drivers`
--
ALTER TABLE `drivers`
  ADD CONSTRAINT `drivers_ibfk_1` FOREIGN KEY (`driver_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `payments_and_ratings`
--
ALTER TABLE `payments_and_ratings`
  ADD CONSTRAINT `payments_and_ratings_ibfk_1` FOREIGN KEY (`trip_id`) REFERENCES `trips` (`trip_id`) ON DELETE CASCADE;

--
-- Constraints for table `trips`
--
ALTER TABLE `trips`
  ADD CONSTRAINT `trips_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `trips_ibfk_2` FOREIGN KEY (`driver_id`) REFERENCES `users` (`user_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
