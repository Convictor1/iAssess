-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 22, 2025 at 03:32 AM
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
-- Database: `iassess_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `properties`
--

CREATE TABLE `properties` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `tax_declaration_no` varchar(100) DEFAULT NULL,
  `title_number` varchar(100) DEFAULT NULL,
  `property_type` enum('residential','commercial','industrial','agricultural','institutional','other') NOT NULL,
  `property_classification` varchar(100) DEFAULT NULL,
  `unit_no` varchar(50) DEFAULT NULL,
  `lot_no` varchar(50) DEFAULT NULL,
  `block_no` varchar(50) DEFAULT NULL,
  `street` varchar(100) DEFAULT NULL,
  `barangay` varchar(100) DEFAULT NULL,
  `city_municipality` varchar(100) DEFAULT NULL,
  `province` varchar(100) DEFAULT NULL,
  `zip_code` varchar(20) DEFAULT NULL,
  `full_address` text DEFAULT NULL,
  `land_area` decimal(15,2) DEFAULT NULL,
  `floor_area` decimal(15,2) DEFAULT NULL,
  `year_constructed` year(4) DEFAULT NULL,
  `occupancy_date` date DEFAULT NULL,
  `boundaries_north` varchar(255) DEFAULT NULL,
  `boundaries_south` varchar(255) DEFAULT NULL,
  `boundaries_east` varchar(255) DEFAULT NULL,
  `boundaries_west` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive','disputed','under_review') DEFAULT 'active',
  `notes` text DEFAULT NULL,
  `metadata` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`metadata`)),
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `properties`
--

INSERT INTO `properties` (`id`, `user_id`, `tax_declaration_no`, `title_number`, `property_type`, `property_classification`, `unit_no`, `lot_no`, `block_no`, `street`, `barangay`, `city_municipality`, `province`, `zip_code`, `full_address`, `land_area`, `floor_area`, `year_constructed`, `occupancy_date`, `boundaries_north`, `boundaries_south`, `boundaries_east`, `boundaries_west`, `status`, `notes`, `metadata`, `created_at`, `updated_at`) VALUES
(34, 1, '3213', '21321', 'institutional', '3213', '323', '232', '323', '32132', '1321321', '32132', '321321', '132', 'Unit 323, Block 323, Lot 232, 32132, Brgy. 1321321, 32132, 321321, 132', 321321.00, 3213.00, '0000', NULL, '3232', '323232', '', '', 'under_review', '', NULL, '2025-07-30 21:58:24', '2025-08-13 13:51:22'),
(35, 1, 'dsadsadsadsadsa', 'dsadsadsa', 'commercial', 'sadsadsa', 'dsadsa', 'dsad', 'dsadw', 'dsad', 'sadsa', 'ds', 'dsadsa', 'dsadsa', 'Unit dsadsa, Block dsadw, Lot dsad, dsad, Brgy. sadsa, ds, dsadsa, dsadsa', 23.00, 32.00, '0000', NULL, '3232', '3232', '323', '323', 'active', '32323', NULL, '2025-08-02 20:33:22', '2025-08-02 12:33:22'),
(36, 1, 'dsad', 'wd', 'industrial', 'sad', 'dsadw', 'dwds', 'dsa', 'adsa', 'dsadw', 'dsadw', 'dsa', 'dw', 'Unit dsadw, Block dsa, Lot dwds, adsa, Brgy. dsadw, dsadw, dsa, dw', 32.00, 32.00, '0000', NULL, 'dsa', 'dsa', 'dsa', 'dsad', 'active', 'dsadwdsa', NULL, '2025-08-06 13:45:32', '2025-08-06 05:45:32'),
(38, 1, 'dsadsa', 'dsa', 'agricultural', 'dsadsa', 'dsad', 'sadsa', 'dsa', 'sadsa', 'dsd', 'dsa', 'dsad', '232', 'Unit dsad, Block dsa, Lot sadsa, sadsa, Brgy. dsd, dsa, dsad, 232', 3232.00, 3232.00, '0000', NULL, 'dsad', 'sadsa', 'dsads', 'dsa', 'active', 'dsadsa', NULL, '2025-08-21 13:01:08', '2025-08-21 05:01:08'),
(39, 1, 'dsa', 'dsa', 'agricultural', 'dsad', 'dsa', 'dsa', 'dsadsa', 'dsad', 'sadsa', 'dsa', 'dsad', 'sadsa', 'Unit dsa, Block dsadsa, Lot dsa, dsad, Brgy. sadsa, dsa, dsad, sadsa', 32.00, 232.00, '0000', NULL, '2', '32', '32', '32', 'active', '323231232132', NULL, '2025-08-21 21:44:47', '2025-08-21 13:44:47');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `properties`
--
ALTER TABLE `properties`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tax_declaration_no` (`tax_declaration_no`),
  ADD KEY `idx_properties_owner_id` (`user_id`),
  ADD KEY `idx_properties_tax_declaration_no` (`tax_declaration_no`),
  ADD KEY `idx_properties_status` (`status`),
  ADD KEY `idx_properties_user_id` (`user_id`),
  ADD KEY `idx_properties_title_number` (`title_number`),
  ADD KEY `idx_properties_property_type` (`property_type`),
  ADD KEY `idx_properties_created_at` (`created_at`),
  ADD KEY `idx_properties_updated_at` (`updated_at`),
  ADD KEY `idx_properties_user_status` (`user_id`,`status`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `properties`
--
ALTER TABLE `properties`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `properties`
--
ALTER TABLE `properties`
  ADD CONSTRAINT `fk_properties_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `properties_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
