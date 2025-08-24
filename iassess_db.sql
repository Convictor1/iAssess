-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 24, 2025 at 06:08 AM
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
-- Table structure for table `assessments`
--

CREATE TABLE `assessments` (
  `id` int(11) NOT NULL,
  `property_id` int(11) NOT NULL,
  `transaction_id` int(11) NOT NULL,
  `assessment_number` varchar(50) DEFAULT NULL,
  `assessment_type` enum('initial','revaluation','appeal') DEFAULT 'initial',
  `market_value` decimal(15,2) DEFAULT NULL,
  `land_value` decimal(15,2) DEFAULT NULL,
  `improvement_value` decimal(15,2) DEFAULT NULL,
  `assessed_value` decimal(15,2) DEFAULT NULL,
  `total_value` decimal(15,2) DEFAULT NULL,
  `assessment_level` decimal(5,2) GENERATED ALWAYS AS (case when `market_value` > 0 then `assessed_value` / `market_value` * 100 else NULL end) STORED,
  `tax_amount` decimal(15,2) GENERATED ALWAYS AS (`assessed_value` * 0.02) STORED,
  `assessment_date` date DEFAULT NULL,
  `effectivity_year` year(4) DEFAULT NULL,
  `assessment_method` enum('cost','income','sales_comparison','hybrid') DEFAULT 'cost',
  `next_reassessment_date` date DEFAULT NULL,
  `status` enum('draft','pending_approval','approved','rejected','revised') DEFAULT 'draft',
  `approved_by` int(11) DEFAULT NULL,
  `approved_at` datetime DEFAULT NULL,
  `admin_comments` text DEFAULT NULL,
  `assessor_notes` text DEFAULT NULL,
  `revision_reason` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `assessments`
--

INSERT INTO `assessments` (`id`, `property_id`, `transaction_id`, `assessment_number`, `assessment_type`, `market_value`, `land_value`, `improvement_value`, `assessed_value`, `total_value`, `assessment_date`, `effectivity_year`, `assessment_method`, `next_reassessment_date`, `status`, `approved_by`, `approved_at`, `admin_comments`, `assessor_notes`, `revision_reason`, `created_at`, `updated_at`) VALUES
(1, 39, 155, 'ASS-2025-000039-1755836248', 'initial', 1133.00, 3113.00, 311233.00, 1133.00, 312366.00, '2025-08-22', '2025', 'cost', NULL, 'approved', 2, '2025-08-22 12:46:55', 'Approved by assessor', '323232', NULL, '2025-08-22 12:17:28', '2025-08-24 03:16:28'),
(2, 38, 156, 'ASS-2025-000038-1755838408', 'initial', 32111.00, 321111.00, 32111.00, 32111.00, 64222.00, '2025-08-22', '2025', 'cost', NULL, 'approved', NULL, NULL, NULL, '32131232', NULL, '2025-08-22 12:53:28', '2025-08-24 03:16:28'),
(3, 34, 157, 'ASS-2025-000034-1755842651', 'revaluation', 4199.00, 133.00, 32.00, 4199.00, 4231.00, '2025-08-22', '2025', 'cost', NULL, 'pending_approval', NULL, NULL, NULL, 'dsadw', NULL, '2025-08-22 14:04:11', '2025-08-24 03:16:28'),
(4, 42, 158, 'ASS-2025-000042-1755974586', 'revaluation', 200000.00, 233000.00, 23333.00, 200000.00, 223333.00, '2025-08-23', '2025', 'cost', NULL, 'approved', NULL, NULL, NULL, 'wag ka matulog ', NULL, '2025-08-24 02:43:06', '2025-08-24 03:16:28');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `assessments`
--
ALTER TABLE `assessments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `assessment_number` (`assessment_number`),
  ADD UNIQUE KEY `unique_property_transaction_type` (`property_id`,`transaction_id`,`assessment_type`),
  ADD KEY `approved_by` (`approved_by`),
  ADD KEY `idx_assessments_property_status` (`property_id`,`status`),
  ADD KEY `idx_assessments_transaction` (`transaction_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `assessments`
--
ALTER TABLE `assessments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `assessments`
--
ALTER TABLE `assessments`
  ADD CONSTRAINT `assessments_ibfk_1` FOREIGN KEY (`property_id`) REFERENCES `properties` (`id`),
  ADD CONSTRAINT `assessments_ibfk_2` FOREIGN KEY (`transaction_id`) REFERENCES `transactions` (`id`),
  ADD CONSTRAINT `assessments_ibfk_3` FOREIGN KEY (`approved_by`) REFERENCES `users` (`user_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
