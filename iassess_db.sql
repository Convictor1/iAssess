-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 14, 2025 at 10:02 AM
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
-- Table structure for table `applications`
--

CREATE TABLE `applications` (
  `id` int(11) UNSIGNED NOT NULL,
  `transaction_code` varchar(50) NOT NULL,
  `transaction_type` varchar(50) NOT NULL,
  `sub_transaction` varchar(50) DEFAULT NULL,
  `owner_name` varchar(100) DEFAULT NULL,
  `tax_declaration_nos` varchar(100) DEFAULT NULL,
  `title_number` varchar(100) DEFAULT NULL,
  `unit_no` varchar(50) DEFAULT NULL,
  `lot_no` varchar(50) DEFAULT NULL,
  `block_no` varchar(50) DEFAULT NULL,
  `street` varchar(100) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `barangay` varchar(100) DEFAULT NULL,
  `cert_types` varchar(255) DEFAULT NULL,
  `cert_copies` int(11) DEFAULT NULL,
  `traceback_year` varchar(50) DEFAULT NULL,
  `names_to_search` varchar(255) DEFAULT NULL,
  `requestor_name` varchar(100) DEFAULT NULL,
  `requestor_address` varchar(255) DEFAULT NULL,
  `contact_number` varchar(30) DEFAULT NULL,
  `email_address` varchar(100) DEFAULT NULL,
  `purpose` varchar(255) DEFAULT NULL,
  `requirements` text DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `priority` enum('low','normal','high','urgent') DEFAULT 'normal',
  `assigned_to` int(11) DEFAULT NULL,
  `estimated_completion` date DEFAULT NULL,
  `actual_completion` date DEFAULT NULL,
  `rating` int(11) DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `processed_at` datetime DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `applications`
--

INSERT INTO `applications` (`id`, `transaction_code`, `transaction_type`, `sub_transaction`, `owner_name`, `tax_declaration_nos`, `title_number`, `unit_no`, `lot_no`, `block_no`, `street`, `location`, `barangay`, `cert_types`, `cert_copies`, `traceback_year`, `names_to_search`, `requestor_name`, `requestor_address`, `contact_number`, `email_address`, `purpose`, `requirements`, `status`, `priority`, `assigned_to`, `estimated_completion`, `actual_completion`, `rating`, `remarks`, `created_at`, `processed_at`, `updated_at`, `ip_address`, `user_agent`) VALUES
(23, 'IRI202507082474', 'Certification', NULL, 'dsadsa', 'DSADSA', 'dsad', 'dsa', 'dsa', 'dsa', 'dsadsa', 'dsadsa', 'SAN AGUSTIN', 'Tax Copy', 0, '', NULL, 'sadsadsa', 'dsad', '09951311038', 'dareyes@my.cspc.edu.ph', 'dsadsa', '', 'pending', 'normal', NULL, NULL, NULL, 0, NULL, '2025-07-08 19:43:33', NULL, '2025-07-08 19:43:33', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36'),
(24, 'IRI202507121290', 'Assessment', 'new_house', 'sadsa', 'DSAD', 'dsa', 'dsa', 'dsa', 'dsa', 'dsa', 'dsa', 'SAN ANDRES', NULL, NULL, NULL, NULL, 'dsa', 'dsa', '09951311038', 'dareyes@my.cspc.edu.ph', 'dsawdsadw', '', 'pending', 'normal', NULL, NULL, NULL, 0, NULL, '2025-07-12 05:31:52', NULL, '2025-07-12 05:31:52', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36'),
(25, 'IRI202507241398', 'Certification', NULL, 'darryl john reyes', 'DTADS', 'dsadsa', 'dsad', 'dsa', 'dsad', 'dsads', 'dsadsa', 'SAN ANDRES', 'Tax Copy', 0, '', NULL, 'darryl john reyes', 'san miguel nabua camarines sur', '09951311038', 'dareyes@my.cspc.edu.ph', 'dsadsad', '', 'pending', 'normal', NULL, NULL, NULL, 0, NULL, '2025-07-24 09:33:44', NULL, '2025-07-24 09:33:44', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36'),
(26, 'IRI202507243847', 'Assessment', 'consolidation', 'dsaw', 'DSAWDSA', 'dsadsa', 'adsa', 'dsa', 'dsa', 'ds', 'dsad', 'SAN AGUSTIN', NULL, NULL, NULL, NULL, 'darryl john reyes', 'dsadsa', '09951311038', 'dareyes@my.cspc.edu.ph', 'dsadwdsa', '', 'pending', 'normal', NULL, NULL, NULL, 0, NULL, '2025-07-24 09:37:35', NULL, '2025-07-24 09:37:35', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36'),
(27, 'IRI202507241369', 'Certificate of No Property', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'dsads', 'dsad', 'darr', '09951311038', 'dareyes@my.cspc.edu.ph', 'dsadsa', '', 'pending', 'normal', NULL, NULL, NULL, 0, NULL, '2025-07-24 23:16:53', NULL, '2025-07-24 23:16:53', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36'),
(28, '', 'Certificate of No Property', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'dsdsadsadsa', 'dsad', 'darr', '09951311038', 'dareyes@my.cspc.edu.ph', 'dsadwdsadw', '', 'pending', 'normal', NULL, NULL, NULL, 0, NULL, '2025-07-24 23:26:57', NULL, '2025-07-24 23:26:57', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36'),
(29, 'IRI202507281184', 'Assessment', 'new_machinery', 'adsadsa', 'DSADS', 'dsadsa', 'dsad', 'sadsa', 'dsadsa', 'dsadsa', 'dsadsa', 'SAN ISIDRO', NULL, NULL, NULL, NULL, 'dsad', 'darr', '09951311038', 'dareyes@my.cspc.edu.ph', 'dsadwdsadw', '', 'pending', 'normal', NULL, NULL, NULL, 0, NULL, '2025-07-28 21:53:48', NULL, '2025-07-28 21:53:48', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36'),
(30, 'IRI202507285363', 'Certification', NULL, 'dsadsa', 'DSADSA', 'dsadsadsa', 'dsd', 'dsa', 'dsadsa', 'dsadsa', 'dsadsa', 'SAN ANDRES', 'Taxmap', 0, '', NULL, 'dsada', 'darr', '09951311038', 'dareyes@my.cspc.edu.ph', 'dsadwdsadw', '', 'pending', 'normal', NULL, NULL, NULL, 0, NULL, '2025-07-28 21:55:21', NULL, '2025-07-28 21:55:21', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36'),
(31, 'IRI202507301754', 'Assessment', 'new_house', 'dsadsa', 'DSDSA', 'dsadsa', 'sadsa', 'dsadsa', 'dsad', 'dsadsa', 'dsadsa', 'SAN FRANCISCO', NULL, NULL, NULL, NULL, 'dsada', 'darr', '09951311038', 'dareyes@my.cspc.edu.ph', 'dsadwdsadw', '', 'pending', 'normal', NULL, NULL, NULL, 0, NULL, '2025-07-30 15:43:51', NULL, '2025-07-30 15:43:51', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36'),
(32, 'IRI202507306150', 'Certificate of No Property', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'dsadsd', 'dsada', 'darr', '09951311038', 'dareyes@my.cspc.edu.ph', 'dsadwdsadw', '', 'pending', 'normal', NULL, NULL, NULL, 0, NULL, '2025-07-30 18:45:36', NULL, '2025-07-30 18:45:36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36'),
(33, 'IRI202507307542', 'Assessment', 'new_machinery', 'dsadsa', 'DSA', 'dsa', 'dsa', 'dsa', 'sa', 'dsa', 'dsa', 'SAN JOSE', NULL, NULL, NULL, NULL, 'dsad', 'dsa', '09951311038', 'dareyes@my.cspc.edu.ph', 'dsada', '', 'pending', 'normal', NULL, NULL, NULL, 0, NULL, '2025-07-30 18:46:26', NULL, '2025-07-30 18:46:26', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36'),
(34, 'IRI202507307421', 'Assessment', 'new_house', 'sadsa', 'DSAD', 'dsadsa', 'dsa', 'dsa', 'dsa', 'dsa', 'dsa', 'SALVACION', NULL, NULL, NULL, NULL, 'dsadsadsa', 'dsadsa', '09951311038', 'dareyes@my.cspc.edu.ph', 'dsadsa', '', 'pending', 'normal', NULL, NULL, NULL, 0, NULL, '2025-07-30 19:01:32', NULL, '2025-07-30 19:01:32', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36'),
(35, 'IRI202507308542', 'Certificate of No Property', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ddaarr', 'dsada', 'dsa', '09951311038', 'dareyes@my.cspc.edu.ph', 'dsadwdsadw', '', 'pending', 'normal', NULL, NULL, NULL, 0, NULL, '2025-07-30 19:02:06', NULL, '2025-07-30 19:02:06', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36'),
(36, 'IRI202508046311', 'Assessment', 'new_house', 'dsadw', 'DSADW, DSADWDSADW', 'dsad', 'dsad', 's', 'adsa', 'dsa', 'dsad', 'SALVACION', NULL, NULL, NULL, NULL, 'dsada', 'darr', '09951311038', 'dareyes@my.cspc.edu.ph', 'dsadwdsadw', '', 'pending', 'normal', NULL, NULL, NULL, 0, NULL, '2025-08-04 23:58:21', NULL, '2025-08-04 23:58:21', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36'),
(37, 'IRI202508074597', 'Assessment', 'new_house', 'andrea reyes', 'HDIUSADAD, DSADWDSADS', 'sdfrgthyujkl;', '233', '23', '122', 'san miguel reyes', 'dsadw', 'STO. DOMINGO', NULL, NULL, NULL, NULL, 'andrea', 'dsadw', '09951311038', 'dareyes@my.cspc.edu.ph', 'dsadw', '', 'pending', 'normal', NULL, NULL, NULL, 0, NULL, '2025-08-07 15:12:42', NULL, '2025-08-07 07:12:42', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36');

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `property_id` int(11) DEFAULT NULL,
  `transaction_id` int(11) DEFAULT NULL,
  `appointment_type` enum('consultation','document_submission','property_inspection','meeting','other') NOT NULL,
  `appointment_date` date NOT NULL,
  `appointment_time` time NOT NULL,
  `duration_minutes` int(11) DEFAULT 30,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `assigned_to` int(11) DEFAULT NULL,
  `status` enum('pending','confirmed','rescheduled','completed','cancelled','no_show') DEFAULT 'pending',
  `priority` enum('low','normal','high','urgent') DEFAULT 'normal',
  `reminder_sent` tinyint(1) DEFAULT 0,
  `notes` text DEFAULT NULL,
  `cancellation_reason` varchar(255) DEFAULT NULL,
  `rescheduled_from` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `user_id`, `property_id`, `transaction_id`, `appointment_type`, `appointment_date`, `appointment_time`, `duration_minutes`, `title`, `description`, `location`, `assigned_to`, `status`, `priority`, `reminder_sent`, `notes`, `cancellation_reason`, `rescheduled_from`, `created_at`, `updated_at`) VALUES
(37, 1, 36, NULL, 'property_inspection', '2025-08-09', '14:30:00', 60, 'daw', 'dsadw', 'duran', 2, 'rescheduled', 'urgent', 0, 'Related Property: dsad - adsa, dsadw\n\ndddd', 'dsawdsa', NULL, '2025-08-09 08:42:36', '2025-08-09 02:31:59'),
(38, 1, 35, NULL, 'property_inspection', '2025-08-09', '12:00:00', 90, 'dsad', 'dsadw', 'duran balatan', 2, 'rescheduled', 'normal', 0, 'Related Property: dsadsadsadsadsa - dsad, sadsa', 'dsadw', NULL, '2025-08-09 10:44:59', '2025-08-09 02:45:39'),
(39, 1, 36, NULL, 'consultation', '2025-08-10', '10:30:00', 90, 'da', 'wdsad', 'adwdsa', 2, 'rescheduled', 'high', 0, 'Related Property: dsad - adsa, dsadw', 'dwdsad', NULL, '2025-08-09 10:48:09', '2025-08-09 02:48:43'),
(40, 1, 35, NULL, 'document_submission', '2025-08-09', '16:00:00', 60, 'dsadw', 'dsa', 'dsadwd', 2, 'cancelled', 'urgent', 0, 'Related Property: dsadsadsadsadsa - dsad, sadsa\n\ndsadw', 'dwdsadw', NULL, '2025-08-09 11:02:48', '2025-08-09 03:05:03'),
(41, 1, NULL, NULL, 'property_inspection', '2025-08-11', '15:00:00', 120, 'dsadw', 'dsadw', '', NULL, 'pending', 'normal', 0, 'dwadsa', NULL, NULL, '2025-08-11 07:13:58', '2025-08-10 23:13:58'),
(42, 1, 36, NULL, 'consultation', '2025-08-14', '10:00:00', 60, 'dsad', 'wdsad', 'dsadwdsadsa', 2, 'pending', 'urgent', 0, 'Related Property: dsad - adsa, dsadw\n\ndsadwds', NULL, NULL, '2025-08-13 19:50:38', '2025-08-13 11:50:38');

-- --------------------------------------------------------

--
-- Table structure for table `assessments`
--

CREATE TABLE `assessments` (
  `id` int(11) NOT NULL,
  `property_id` int(11) NOT NULL,
  `assessor_id` int(11) NOT NULL,
  `transaction_id` int(11) DEFAULT NULL,
  `assessment_type` enum('initial','revaluation','appeal') NOT NULL DEFAULT 'initial',
  `market_value` decimal(15,2) DEFAULT NULL,
  `assessed_value` decimal(15,2) DEFAULT NULL,
  `improvement_value` decimal(15,2) DEFAULT NULL,
  `land_value` decimal(15,2) DEFAULT NULL,
  `total_value` decimal(15,2) DEFAULT NULL,
  `assessment_date` date DEFAULT NULL,
  `effectivity_year` year(4) DEFAULT NULL,
  `status` enum('draft','pending_approval','approved','rejected','revised') NOT NULL DEFAULT 'draft',
  `approved_by` int(11) DEFAULT NULL,
  `approved_at` datetime DEFAULT NULL,
  `admin_comments` text DEFAULT NULL,
  `assessor_notes` text DEFAULT NULL,
  `revision_reason` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `assessments`
--

INSERT INTO `assessments` (`id`, `property_id`, `assessor_id`, `transaction_id`, `assessment_type`, `market_value`, `assessed_value`, `improvement_value`, `land_value`, `total_value`, `assessment_date`, `effectivity_year`, `status`, `approved_by`, `approved_at`, `admin_comments`, `assessor_notes`, `revision_reason`, `created_at`, `updated_at`) VALUES
(1, 1, 2, NULL, 'initial', 1500000.00, 1200000.00, NULL, NULL, NULL, '2024-07-10', '2024', 'pending_approval', NULL, NULL, NULL, 'Initial assessment for new property registration', NULL, '2025-07-15 03:24:48', '2025-07-15 03:24:48'),
(2, 2, 2, NULL, 'revaluation', 2200000.00, 1760000.00, NULL, NULL, NULL, '2024-07-08', '2024', 'approved', NULL, NULL, NULL, 'Property revaluation due to improvements', NULL, '2025-07-15 03:24:48', '2025-07-15 03:24:48'),
(3, 3, 3, NULL, 'appeal', 1800000.00, 1440000.00, NULL, NULL, NULL, '2024-07-12', '2024', 'pending_approval', NULL, NULL, NULL, 'Assessment appeal review - owner disputes valuation', NULL, '2025-07-15 03:24:48', '2025-07-15 03:24:48');

-- --------------------------------------------------------

--
-- Table structure for table `assessment_items`
--

CREATE TABLE `assessment_items` (
  `id` int(11) NOT NULL,
  `assessment_id` int(11) NOT NULL,
  `item_type` enum('land','building','machinery','other') NOT NULL,
  `description` varchar(255) NOT NULL,
  `quantity` decimal(10,2) DEFAULT NULL,
  `unit` varchar(50) DEFAULT NULL,
  `unit_value` decimal(15,2) DEFAULT NULL,
  `total_value` decimal(15,2) DEFAULT NULL,
  `depreciation_rate` decimal(5,2) DEFAULT NULL,
  `depreciated_value` decimal(15,2) DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(100) NOT NULL,
  `table_name` varchar(100) NOT NULL,
  `record_id` int(11) DEFAULT NULL,
  `old_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`old_values`)),
  `new_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`new_values`)),
  `affected_columns` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`affected_columns`)),
  `description` text DEFAULT NULL,
  `severity` enum('low','medium','high','critical') DEFAULT 'medium',
  `category` enum('authentication','authorization','data_modification','system_access','configuration','security') DEFAULT 'data_modification',
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(500) DEFAULT NULL,
  `request_method` varchar(10) DEFAULT NULL,
  `request_url` varchar(500) DEFAULT NULL,
  `session_id` varchar(128) DEFAULT NULL,
  `metadata` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`metadata`)),
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `documents`
--

CREATE TABLE `documents` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `transaction_id` int(11) DEFAULT NULL,
  `appointment_id` int(11) DEFAULT NULL,
  `document_type` enum('tax_declaration','title','survey_plan','id_document','authorization_letter','other') NOT NULL,
  `document_name` varchar(255) NOT NULL,
  `original_filename` varchar(255) NOT NULL,
  `file_path` varchar(500) NOT NULL,
  `file_size` bigint(20) NOT NULL,
  `file_type` varchar(50) NOT NULL,
  `file_hash` varchar(64) NOT NULL,
  `verification_status` enum('pending','verified','rejected','expired') DEFAULT 'pending',
  `verified_by` int(11) DEFAULT NULL,
  `verified_at` datetime DEFAULT NULL,
  `expiry_date` date DEFAULT NULL,
  `rejection_reason` text DEFAULT NULL,
  `is_required` tinyint(1) DEFAULT 0,
  `is_public` tinyint(1) DEFAULT 0,
  `notes` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `documents`
--

INSERT INTO `documents` (`id`, `user_id`, `transaction_id`, `appointment_id`, `document_type`, `document_name`, `original_filename`, `file_path`, `file_size`, `file_type`, `file_hash`, `verification_status`, `verified_by`, `verified_at`, `expiry_date`, `rejection_reason`, `is_required`, `is_public`, `notes`, `created_at`, `updated_at`) VALUES
(1, 1, NULL, NULL, 'tax_declaration', 'DSADW22222', 'Application-development-emerging-technologies-Rubric-1.pdf', 'documents/1752746550_4b1471baae6b5695f3b3.pdf', 145982, 'application/pdf', 'bd4456b81faccf842eb8ff4490bdb41b7acadc9fc38971f29a0155934e6936a7', 'pending', NULL, NULL, NULL, NULL, 0, 1, NULL, '2025-07-17 10:02:30', '2025-07-20 14:03:18'),
(2, 1, NULL, NULL, 'tax_declaration', 'this is for tax declaration ', 'Araneae_Chapter-1-2-3.pdf', 'documents/1752753594_a9c25da74c4fff72fe4d.pdf', 1073042, 'application/pdf', 'a08eb806030a8ef2a13914bafd0deb4f6bc1f3b24973fb124be58813a0eb0330', 'pending', NULL, NULL, NULL, NULL, 0, 0, 'this tax declaration document is for my heir', '2025-07-17 11:59:54', '2025-07-17 03:59:54'),
(3, 1, NULL, NULL, 'survey_plan', 'dsadw2222', 'IMG_20250228_113155.jpg', 'documents/1752769006_cc3a8dd246561199538d.jpg', 2941647, 'image/jpeg', 'aa45b49f40dd565bb11a2484bb7dc354da337ccbaea1cdb067292517f33ebbd2', 'pending', NULL, NULL, NULL, NULL, 0, 0, 'dsadsadsa', '2025-07-17 16:16:47', '2025-07-20 14:03:35'),
(5, 1, NULL, NULL, 'title', 'dsadsa', 'flow of iassess.png', 'documents/1753309459_f2a76e0f690e188d12cc.png', 181151, 'image/png', 'ac94194c4419c67983ea2d2b7cc24574ea3674d7fd3a9da0ab789eaac9bc7479', 'pending', NULL, NULL, NULL, NULL, 0, 1, 'wala laangdd', '2025-07-23 22:24:19', '2025-07-23 14:25:07');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `version` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `group` varchar(255) NOT NULL,
  `namespace` varchar(255) NOT NULL,
  `time` int(11) NOT NULL,
  `batch` int(11) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `type` enum('transaction_update','appointment_reminder','document_verification','system_announcement','payment_reminder','other') NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `related_id` int(11) DEFAULT NULL,
  `related_type` enum('transaction','appointment','document','user') DEFAULT NULL,
  `priority` enum('low','normal','high','urgent') DEFAULT 'normal',
  `is_read` tinyint(1) DEFAULT 0,
  `is_archived` tinyint(1) DEFAULT 0,
  `read_at` datetime DEFAULT NULL,
  `expires_at` datetime DEFAULT NULL,
  `metadata` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`metadata`)),
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `type`, `title`, `message`, `related_id`, `related_type`, `priority`, `is_read`, `is_archived`, `read_at`, `expires_at`, `metadata`, `created_at`, `updated_at`) VALUES
(1, 4, '', 'System Alert: High Transaction Volume', 'Transaction volume is 15% higher than usual today. Consider adding more assessors.', NULL, NULL, 'normal', 0, 0, NULL, NULL, NULL, '2025-07-13 04:01:49', '2025-07-12 20:01:49'),
(2, 4, '', 'Approval Required: Property Assessment', 'A property assessment by Juan Santos requires your approval.', NULL, NULL, 'normal', 0, 0, NULL, NULL, NULL, '2025-07-13 05:01:49', '2025-07-12 21:01:49'),
(3, 4, '', 'Monthly Report Available', 'The system has generated the monthly performance report.', NULL, NULL, 'normal', 1, 0, NULL, NULL, NULL, '2025-07-12 06:01:49', '2025-07-11 22:01:49'),
(4, 4, '', 'System Alert: High Transaction Volume', 'Transaction volume is 15% higher than usual today. Consider adding more assessors.', NULL, NULL, 'normal', 0, 0, NULL, NULL, NULL, '2025-07-13 04:02:55', '2025-07-12 20:02:55'),
(5, 4, '', 'Approval Required: Property Assessment', 'A property assessment by Juan Santos requires your approval.', NULL, NULL, 'normal', 0, 0, NULL, NULL, NULL, '2025-07-13 05:02:55', '2025-07-12 21:02:55'),
(6, 4, '', 'Monthly Report Available', 'The system has generated the monthly performance report.', NULL, NULL, 'normal', 1, 0, NULL, NULL, NULL, '2025-07-12 06:02:55', '2025-07-11 22:02:55'),
(7, 4, '', 'System Alert: High Transaction Volume', 'Transaction volume is 15% higher than usual today. Consider adding more assessors.', NULL, NULL, 'normal', 0, 0, NULL, NULL, NULL, '2025-07-13 04:05:48', '2025-07-12 20:05:48'),
(8, 4, '', 'Approval Required: Property Assessment', 'A property assessment by Juan Santos requires your approval.', NULL, NULL, 'normal', 0, 0, NULL, NULL, NULL, '2025-07-13 05:05:48', '2025-07-12 21:05:48'),
(9, 4, '', 'Monthly Report Available', 'The system has generated the monthly performance report.', NULL, NULL, 'normal', 1, 0, NULL, NULL, NULL, '2025-07-12 06:05:48', '2025-07-11 22:05:48'),
(10, 1, '', 'Appointment Confirmed', 'Your appointment for property inspection has been confirmed', NULL, NULL, 'normal', 1, 0, '2025-08-14 15:24:56', NULL, NULL, '2025-07-13 05:17:05', '2025-08-14 07:24:56'),
(11, 2, '', 'New Appointment Scheduled', 'A new property inspection appointment has been scheduled for tomorrow', NULL, NULL, 'normal', 0, 0, NULL, NULL, NULL, '2025-07-13 05:47:05', '2025-07-12 21:47:05'),
(12, 1, '', 'Appointment Reminder', 'Reminder: You have a document verification appointment tomorrow at 2:00 PM', NULL, NULL, 'normal', 1, 0, '2025-08-14 15:24:56', NULL, NULL, '2025-07-13 06:02:05', '2025-08-14 07:24:56'),
(13, 1, 'appointment_reminder', 'Appointment created', 'Your appointment \'dsadw\' has been appointment created.', 9, 'appointment', 'normal', 1, 0, '2025-08-14 15:24:56', NULL, NULL, '2025-07-14 03:22:27', '2025-08-14 07:24:56'),
(14, 1, 'appointment_reminder', 'Appointment created', 'Your appointment \'dsawdsa\' has been appointment created.', 10, 'appointment', 'normal', 1, 0, '2025-08-14 15:24:56', NULL, NULL, '2025-07-14 03:23:14', '2025-08-14 07:24:56'),
(15, 1, 'appointment_reminder', 'Appointment created', 'Your appointment \'dsawd\' has been appointment created.', 12, 'appointment', 'normal', 1, 0, '2025-08-14 15:24:56', NULL, NULL, '2025-07-16 16:49:05', '2025-08-14 07:24:56'),
(16, 1, 'appointment_reminder', 'Appointment created', 'Your appointment \'dsads\' has been appointment created.', 13, 'appointment', 'normal', 1, 0, '2025-08-14 15:24:56', NULL, NULL, '2025-07-16 17:30:47', '2025-08-14 07:24:56'),
(17, 1, 'document_verification', 'Document Uploaded', 'Your document \'DSADW\' has been uploaded successfully.', 1, 'document', 'normal', 1, 0, '2025-08-14 15:24:56', NULL, NULL, '2025-07-17 10:02:30', '2025-08-14 07:24:56'),
(18, 1, 'document_verification', 'Document Uploaded', 'Your document \'this is for tax declaration \' has been uploaded successfully.', 2, 'document', 'normal', 1, 0, '2025-08-14 15:24:56', NULL, NULL, '2025-07-17 11:59:54', '2025-08-14 07:24:56'),
(19, 1, 'appointment_reminder', 'Appointment created', 'Your appointment \'dsadw\' has been appointment created.', 14, 'appointment', 'normal', 1, 0, '2025-08-14 15:24:56', NULL, NULL, '2025-07-17 15:30:51', '2025-08-14 07:24:56'),
(20, 1, 'appointment_reminder', 'Appointment created', 'Your appointment \'dsawd\' has been appointment created.', 15, 'appointment', 'normal', 1, 0, '2025-08-14 15:24:56', NULL, NULL, '2025-07-17 16:08:23', '2025-08-14 07:24:56'),
(21, 1, 'appointment_reminder', 'Appointment created', 'Your appointment \'dsawd\' has been appointment created.', 16, 'appointment', 'normal', 1, 0, '2025-08-14 15:24:56', NULL, NULL, '2025-07-17 16:09:59', '2025-08-14 07:24:56'),
(22, 1, 'document_verification', 'Document Uploaded', 'Your document \'dsadw\' has been uploaded successfully.', 3, 'document', 'normal', 1, 0, '2025-08-14 15:24:56', NULL, NULL, '2025-07-17 16:16:47', '2025-08-14 07:24:56'),
(23, 1, 'document_verification', 'Document Uploaded', 'Your document \'dsawdsa\' has been uploaded successfully.', 4, 'document', 'normal', 1, 0, '2025-08-14 15:24:56', NULL, NULL, '2025-07-17 16:53:06', '2025-08-14 07:24:56'),
(24, 1, 'appointment_reminder', 'Appointment created', 'Your appointment \'dsa\' has been appointment created.', 17, 'appointment', 'normal', 1, 0, '2025-08-14 15:24:56', NULL, NULL, '2025-07-17 19:04:10', '2025-08-14 07:24:56'),
(25, 1, 'appointment_reminder', 'Appointment created', 'Your appointment \'dsa\' has been appointment created.', 18, 'appointment', 'normal', 1, 0, '2025-08-14 15:24:56', NULL, NULL, '2025-07-17 20:38:30', '2025-08-14 07:24:56'),
(26, 1, 'appointment_reminder', 'Appointment created', 'Your appointment \'dsadw\' has been appointment created.', 19, 'appointment', 'normal', 1, 0, '2025-08-14 15:24:56', NULL, NULL, '2025-07-21 19:07:49', '2025-08-14 07:24:56'),
(27, 1, 'appointment_reminder', 'Appointment created', 'Your appointment \'dsadsadsa\' has been appointment created.', 20, 'appointment', 'normal', 1, 0, '2025-08-14 15:24:56', NULL, NULL, '2025-07-21 19:08:34', '2025-08-14 07:24:56'),
(28, 1, 'appointment_reminder', 'Appointment created', 'Your appointment \'ase\' has been appointment created.', 21, 'appointment', 'normal', 1, 0, '2025-08-14 15:24:56', NULL, NULL, '2025-07-21 22:49:42', '2025-08-14 07:24:56'),
(29, 1, 'appointment_reminder', 'Appointment created', 'Your appointment \'dsad\' has been appointment created.', 22, 'appointment', 'normal', 1, 0, '2025-08-14 15:24:56', NULL, NULL, '2025-07-23 22:19:02', '2025-08-14 07:24:56'),
(30, 1, 'document_verification', 'Document Uploaded', 'Your document \'dsadsa\' has been uploaded successfully.', 5, 'document', 'normal', 1, 0, '2025-08-14 15:24:56', NULL, NULL, '2025-07-23 22:24:19', '2025-08-14 07:24:56'),
(31, 1, 'appointment_reminder', 'Appointment created', 'Your appointment \'dsadsa\' has been appointment created.', 23, 'appointment', 'normal', 1, 0, '2025-08-14 15:24:56', NULL, NULL, '2025-07-28 21:33:49', '2025-08-14 07:24:56'),
(32, 1, 'appointment_reminder', 'Appointment created', 'Your appointment \'dsads\' has been appointment created.', 24, 'appointment', 'normal', 1, 0, '2025-08-14 15:24:56', NULL, NULL, '2025-07-28 22:56:13', '2025-08-14 07:24:56'),
(33, 1, 'appointment_reminder', 'Appointment created', 'Your appointment \'dsad\' has been appointment created.', 25, 'appointment', 'normal', 1, 0, '2025-08-14 15:24:56', NULL, NULL, '2025-07-30 22:00:02', '2025-08-14 07:24:56'),
(34, 1, 'appointment_reminder', 'Appointment created', 'Your appointment \'dsadsa\' has been appointment created.', 26, 'appointment', 'normal', 1, 0, '2025-08-14 15:24:56', NULL, NULL, '2025-07-30 22:10:00', '2025-08-14 07:24:56'),
(35, 1, 'appointment_reminder', 'Appointment created', 'Your appointment \'asedsa\' has been appointment created.', 27, 'appointment', 'normal', 1, 0, '2025-08-14 15:24:56', NULL, NULL, '2025-07-30 22:14:40', '2025-08-14 07:24:56'),
(36, 1, 'appointment_reminder', 'Appointment created', 'Your appointment \'wawa\' has been appointment created.', 28, 'appointment', 'normal', 1, 0, '2025-08-14 15:24:56', NULL, NULL, '2025-07-30 22:25:58', '2025-08-14 07:24:56'),
(37, 1, 'appointment_reminder', 'Appointment created', 'Your appointment \'wawa\' has been appointment created.', 29, 'appointment', 'normal', 1, 0, '2025-08-14 15:24:56', NULL, NULL, '2025-07-30 22:28:19', '2025-08-14 07:24:56'),
(38, 1, 'appointment_reminder', 'Appointment created', 'Your appointment \'wawa\' has been appointment created.', 30, 'appointment', 'normal', 1, 0, '2025-08-14 15:24:56', NULL, NULL, '2025-07-30 22:29:23', '2025-08-14 07:24:56'),
(39, 1, 'appointment_reminder', 'Appointment created', 'Your appointment \'gggg\' has been appointment created.', 31, 'appointment', 'normal', 1, 0, '2025-08-14 15:24:56', NULL, NULL, '2025-07-30 22:50:25', '2025-08-14 07:24:56'),
(40, 1, 'appointment_reminder', 'Appointment created', 'Your appointment \'dsadw\' has been appointment created.', 32, 'appointment', 'normal', 1, 0, '2025-08-14 15:24:56', NULL, NULL, '2025-08-03 20:49:53', '2025-08-14 07:24:56'),
(41, 1, 'appointment_reminder', 'Appointment created', 'Your appointment \'dsad\' has been appointment created.', 33, 'appointment', 'normal', 1, 0, '2025-08-14 15:24:56', NULL, NULL, '2025-08-06 23:55:43', '2025-08-14 07:24:56'),
(42, 1, 'appointment_reminder', 'Appointment created', 'Your appointment \'dawdsadw\' has been appointment created.', 34, 'appointment', 'normal', 1, 0, '2025-08-14 15:24:56', NULL, NULL, '2025-08-06 23:56:53', '2025-08-14 07:24:56'),
(43, 1, 'appointment_reminder', 'Appointment created', 'Your appointment \'dsadw\' has been appointment created.', 35, 'appointment', 'normal', 1, 0, '2025-08-14 15:24:56', NULL, NULL, '2025-08-06 23:58:02', '2025-08-14 07:24:56'),
(44, 1, 'appointment_reminder', 'Appointment created', 'Your appointment \'dsad\' has been appointment created.', 36, 'appointment', 'normal', 1, 0, '2025-08-14 15:24:56', NULL, NULL, '2025-08-09 07:30:02', '2025-08-14 07:24:56'),
(45, 1, 'appointment_reminder', 'Appointment created', 'Your appointment \'daw\' has been appointment created.', 37, 'appointment', 'normal', 1, 0, '2025-08-14 15:24:56', NULL, NULL, '2025-08-09 08:42:36', '2025-08-14 07:24:56'),
(46, 1, 'appointment_reminder', 'Appointment updated', 'Your appointment \'daw\' has been appointment updated.', 37, 'appointment', 'normal', 1, 0, '2025-08-14 15:24:56', NULL, NULL, '2025-08-09 10:31:59', '2025-08-14 07:24:56'),
(47, 1, 'appointment_reminder', 'Appointment created', 'Your appointment \'dsad\' has been appointment created.', 38, 'appointment', 'normal', 1, 0, '2025-08-14 15:24:56', NULL, NULL, '2025-08-09 10:44:59', '2025-08-14 07:24:56'),
(48, 1, 'appointment_reminder', 'Appointment created', 'Your appointment \'da\' has been appointment created.', 39, 'appointment', 'normal', 1, 0, '2025-08-14 15:24:50', NULL, NULL, '2025-08-09 10:48:09', '2025-08-14 07:24:50'),
(49, 1, 'appointment_reminder', 'Appointment created', 'Your appointment \'dsadw\' has been appointment created.', 40, 'appointment', 'normal', 1, 0, '2025-08-14 15:24:56', NULL, NULL, '2025-08-09 11:02:48', '2025-08-14 07:24:56'),
(50, 1, 'appointment_reminder', 'Appointment created', 'Your appointment \'dsadw\' has been appointment created.', 41, 'appointment', 'normal', 1, 0, '2025-08-14 15:24:56', NULL, NULL, '2025-08-11 07:13:58', '2025-08-14 07:24:56'),
(51, 1, 'appointment_reminder', 'Appointment created', 'Your appointment \'dsad\' has been appointment created.', 42, 'appointment', 'normal', 1, 0, '2025-08-14 15:24:53', NULL, NULL, '2025-08-13 19:50:38', '2025-08-14 07:24:53');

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
  `market_value` decimal(15,2) DEFAULT NULL,
  `assessed_value` decimal(15,2) DEFAULT NULL,
  `assessment_level` decimal(5,2) DEFAULT NULL,
  `tax_amount` decimal(15,2) DEFAULT NULL,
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

INSERT INTO `properties` (`id`, `user_id`, `tax_declaration_no`, `title_number`, `property_type`, `property_classification`, `unit_no`, `lot_no`, `block_no`, `street`, `barangay`, `city_municipality`, `province`, `zip_code`, `full_address`, `land_area`, `floor_area`, `market_value`, `assessed_value`, `assessment_level`, `tax_amount`, `year_constructed`, `occupancy_date`, `boundaries_north`, `boundaries_south`, `boundaries_east`, `boundaries_west`, `status`, `notes`, `metadata`, `created_at`, `updated_at`) VALUES
(34, 1, '3213', '21321', 'institutional', '3213', '323', '232', '323', '32132', '1321321', '32132', '321321', '132', 'Unit 323, Block 323, Lot 232, 32132, Brgy. 1321321, 32132, 321321, 132', 321321.00, 3213.00, NULL, 100.00, NULL, NULL, '0000', NULL, '3232', '323232', '', '', 'under_review', '', NULL, '2025-07-30 21:58:24', '2025-08-13 13:51:22'),
(35, 1, 'dsadsadsadsadsa', 'dsadsadsa', 'commercial', 'sadsadsa', 'dsadsa', 'dsad', 'dsadw', 'dsad', 'sadsa', 'ds', 'dsadsa', 'dsadsa', 'Unit dsadsa, Block dsadw, Lot dsad, dsad, Brgy. sadsa, ds, dsadsa, dsadsa', 23.00, 32.00, NULL, NULL, NULL, NULL, '0000', NULL, '3232', '3232', '323', '323', 'active', '32323', NULL, '2025-08-02 20:33:22', '2025-08-02 12:33:22'),
(36, 1, 'dsad', 'wd', 'industrial', 'sad', 'dsadw', 'dwds', 'dsa', 'adsa', 'dsadw', 'dsadw', 'dsa', 'dw', 'Unit dsadw, Block dsa, Lot dwds, adsa, Brgy. dsadw, dsadw, dsa, dw', 32.00, 32.00, NULL, NULL, NULL, NULL, '0000', NULL, 'dsa', 'dsa', 'dsa', 'dsad', 'active', 'dsadwdsa', NULL, '2025-08-06 13:45:32', '2025-08-06 05:45:32'),
(37, 1, 'dsa', 'dsa', 'agricultural', 'dsa', 'adsa', 'dsa', 'ds', 'dsa', 'dsa', 'ddsad', 'dsa', 'dsa', 'Unit adsa, Block ds, Lot dsa, dsa, Brgy. dsa, ddsad, dsa, dsa', 32.00, 323.00, NULL, NULL, NULL, NULL, '0000', NULL, 'dsa', 'dsa', 'dsads', 'dsa', 'under_review', 'adsadsa', NULL, '2025-08-11 14:15:15', '2025-08-11 06:15:15');

-- --------------------------------------------------------

--
-- Table structure for table `property_images`
--

CREATE TABLE `property_images` (
  `id` int(11) NOT NULL,
  `property_id` int(11) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `uploaded_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `transaction_code` varchar(50) NOT NULL,
  `transaction_type` varchar(50) NOT NULL,
  `sub_transaction` varchar(255) DEFAULT NULL,
  `owner_name` varchar(100) DEFAULT NULL,
  `tax_declaration_nos` varchar(100) DEFAULT NULL,
  `title_number` varchar(100) DEFAULT NULL,
  `unit_no` varchar(50) DEFAULT NULL,
  `lot_no` varchar(50) DEFAULT NULL,
  `block_no` varchar(50) DEFAULT NULL,
  `street` varchar(100) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `barangay` varchar(100) DEFAULT NULL,
  `cert_types` varchar(255) DEFAULT NULL,
  `cert_copies` text DEFAULT NULL,
  `traceback_year` varchar(50) DEFAULT NULL,
  `names_to_search` varchar(255) DEFAULT NULL,
  `requestor_name` varchar(100) DEFAULT NULL,
  `requestor_address` varchar(255) DEFAULT NULL,
  `contact_number` varchar(30) DEFAULT NULL,
  `email_address` varchar(100) DEFAULT NULL,
  `purpose` varchar(255) DEFAULT NULL,
  `requirements` text DEFAULT NULL,
  `status` varchar(50) DEFAULT 'pending',
  `priority` enum('low','normal','high','urgent') DEFAULT 'normal',
  `assigned_to` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `processed_at` datetime DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`id`, `user_id`, `transaction_code`, `transaction_type`, `sub_transaction`, `owner_name`, `tax_declaration_nos`, `title_number`, `unit_no`, `lot_no`, `block_no`, `street`, `location`, `barangay`, `cert_types`, `cert_copies`, `traceback_year`, `names_to_search`, `requestor_name`, `requestor_address`, `contact_number`, `email_address`, `purpose`, `requirements`, `status`, `priority`, `assigned_to`, `created_at`, `processed_at`, `updated_at`, `ip_address`, `user_agent`) VALUES
(141, 1, 'TXN20250806142121', 'Assessment', 'Segregation', 'adw', '', 'dsad', 'ds', 'adsa', 'dsa', 'dsa', 'dsadw', 'SAN ANTONIO', NULL, NULL, NULL, NULL, 'darryl john reyes', 'dsadw', '09951311038', 'dareyes@my.cspc.edu.ph', 'dawd', 'Standard requirements as per service type', 'pending', 'normal', 8, '2025-08-06 14:21:21', NULL, '2025-08-06 06:21:21', '::1', 'Mozilla/5.0 (Linux; Android 6.0; Nexus 5 Build/MRA58N) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Mobile Safari/537.36'),
(142, 1, 'TXN20250806142233', 'Assessment', 'Segregation', 'dsadw', 'dsadw', 'dsa', 'dsa', 'dsa', 'dsa', 'dsa', 'dsa', 'SAN ANTONIO', NULL, NULL, NULL, NULL, 'darryl john reyes', 'dsawdsa', '09951311038', 'dareyes@my.cspc.edu.ph', 'dsawdsa', 'Standard requirements as per service type', 'pending', 'normal', 9, '2025-08-06 14:22:33', NULL, '2025-08-06 06:22:33', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36'),
(143, 1, 'TXN20250806142546', 'Assessment', 'Segregation', 'wdsadw', 'dsad', 'dsads', 'adsa', 'dsadsa', 'dsa', 'dsa', 'dsa', 'SAN ISIDRO', NULL, NULL, NULL, NULL, 'darryl john reyes', 'dsadwdsa', '09951311038', 'dareyes@my.cspc.edu.ph', 'dsadw', 'Standard requirements as per service type', 'pending', 'normal', 10, '2025-08-06 14:25:46', NULL, '2025-08-06 06:25:46', '::1', 'Mozilla/5.0 (Linux; Android 6.0; Nexus 5 Build/MRA58N) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Mobile Safari/537.36'),
(144, 1, 'TXN20250806143717', 'Assessment', 'Segregation', 'dsa', 'dsadsa', 'dsadsa', 'dsa', 'dsa', 'ds', 'dsadsa', 'dsa', 'SAN ANDRES', NULL, NULL, NULL, NULL, 'darryl john reyes', 'dsawdsa', '09951311038', 'dareyes@my.cspc.edu.ph', 'dsadw', 'Standard requirements as per service type', 'pending', 'normal', 7, '2025-08-06 14:37:17', NULL, '2025-08-06 06:37:17', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36'),
(145, 1, 'TXN20250806145146', 'Assessment', 'Segregation', 'dsadw', 'dsadw', 'dsa', 'wdsadw', 'dsadw', 'dsadw', 'dsadw', 'dsadw', 'SAN AGUSTIN', NULL, NULL, NULL, NULL, 'darryl john reyes', 'dsadwdsad', '09951311038', 'dareyes@my.cspc.edu.ph', 'dsadw', 'Standard requirements as per service type', 'pending', 'normal', 3, '2025-08-06 14:51:46', NULL, '2025-08-06 06:51:46', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36'),
(146, 1, 'TXN20250806145155', 'Assessment', 'Segregation', 'dsadw', 'dsadw', 'dsa', 'wdsadw', 'dsadw', 'dsadw', 'dsadw', 'dsadw', 'SAN AGUSTIN', NULL, NULL, NULL, NULL, 'darryl john reyes', 'dsadwdsad', '09951311038', 'dareyes@my.cspc.edu.ph', 'dsadw', 'Standard requirements as per service type', 'cancelled', 'normal', 9, '2025-08-06 14:51:55', NULL, '2025-08-06 16:02:55', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36'),
(147, 1, 'TXN20250806150413', 'Assessment', 'Others: Correction', 'dsa', 'wdsa', 'dsaw', 'ds', 'adw', 'dsa', 'dwds', 'dsad', 'SAN AGUSTIN', NULL, NULL, NULL, NULL, 'darryl john reyes', 'dsaw', '09951311038', 'dareyes@my.cspc.edu.ph', 'dsaw', 'Standard requirements as per service type', 'pending', 'normal', NULL, '2025-08-06 15:04:13', NULL, '2025-08-06 07:04:13', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36'),
(148, 1, 'TXN20250806150549', 'Assessment', 'Others: Untagging of Idle Land', 'dsadw', '', 'dsadw', 'dsadw', 'dsa', 'dsa', 'dsa', 'dsa', 'SAN AGUSTIN', NULL, NULL, NULL, NULL, 'darryl john reyes', 'dsadwsa', '09951311038', 'dareyes@my.cspc.edu.ph', 'dsadwds', 'Standard requirements as per service type', 'pending', 'normal', 10, '2025-08-06 15:05:49', NULL, '2025-08-06 07:05:49', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36'),
(149, 1, 'TXN20250806151129', 'Assessment', 'New Declaration (Machineries)', 'dsadw', '', 'dsa', 'dsa', 'dsa', 'dsa', 'dsads', 'dsa', 'SAN ANTONIO', NULL, NULL, NULL, NULL, 'darryl john reyes', 'dawdsa', '09951311038', 'dareyes@my.cspc.edu.ph', 'dsadw', 'Standard requirements as per service type', 'pending', 'normal', 3, '2025-08-06 15:11:29', NULL, '2025-08-06 07:11:29', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36'),
(150, 1, 'TXN20250806231909', 'Assessment', 'Segregation', 'dsa', '', 'dsadw', 'dsa', 'dsa', 'dsa', 'dsa', 'dsa', 'SAGRADA', NULL, NULL, NULL, NULL, 'darryl john reyes', 'dsadwdddd', '09951311038', 'dareyes@my.cspc.edu.ph', 'dsadw', 'Standard requirements as per service type', 'pending', 'normal', 10, '2025-08-06 23:19:09', NULL, '2025-08-08 23:21:45', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36'),
(151, 1, 'TXN20250807011010', 'Certification', 'CERTIFIED TRUE COPY OF TAX DECLARATION (1 copy - ₱50)', 'wdsa', 'dsad', 'dsads', 'dsa', 'dsa', 'dsad', 'dsa', 'dsadw', 'SAN ANTONIO', '', '', '', NULL, 'darryl john reyes', 'dsadwdsa', '09951311038', 'dareyes@my.cspc.edu.ph', 'dsadw', 'Standard requirements as per service type', 'cancelled', 'normal', 18, '2025-08-07 01:10:10', NULL, '2025-08-08 22:56:17', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36'),
(152, 1, 'TXN20250808003302', 'Assessment', 'Re-Assessment', 'dsa', 'wdsa', 'dsad', 'wdsa', 'dsa', 'dsadsadsa', 'dsa', 'dsa', 'SAN AGUSTIN', NULL, NULL, NULL, NULL, 'darryl john reyes', 'dsadw', '09951311038', 'dareyes@my.cspc.edu.ph', 'dsawd', 'Standard requirements as per service type', 'cancelled', 'normal', 7, '2025-08-08 00:33:02', NULL, '2025-08-08 21:34:02', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36');

-- --------------------------------------------------------

--
-- Table structure for table `transaction_types`
--

CREATE TABLE `transaction_types` (
  `id` int(11) NOT NULL,
  `code` varchar(20) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `department` varchar(255) DEFAULT NULL,
  `classification` enum('Simple','Complex') DEFAULT 'Simple',
  `processing_fee` decimal(10,2) DEFAULT 0.00,
  `estimated_processing_time` varchar(100) DEFAULT NULL,
  `requirements` text DEFAULT NULL,
  `responsible_positions` text DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transaction_types`
--

INSERT INTO `transaction_types` (`id`, `code`, `name`, `description`, `department`, `classification`, `processing_fee`, `estimated_processing_time`, `requirements`, `responsible_positions`, `status`, `created_at`, `updated_at`) VALUES
(1, 'TO-001', 'Transfer of Ownership of Real Property', 'The transfer or change of ownership to the new property owner and update the records of the office.', 'Assessment & Appraisal Division - Land', 'Simple', 100.00, '2 Hours, 50 Minutes', '1. Duly accomplished request form, 2. 1 copy of Deed of Conveyance duly registered with the Register of Deeds, 3. 1 Electronic copy of the Title, 4. Transfer tax fee, 5. Processing Fee, 6. 1 copy of sketch/subdivision Plan (if necessary), 7. Latest Tax Declaration, 8. 1 copy of Special Power of Attorney (if necessary), 9. 1 copy of Certificate Authorizing Registration', 'LAOO IV, LAOO III, Licensing Officer II, Draftsman I, Administrative Aide IV', 'active', '2025-07-15 01:08:27', '2025-07-14 17:08:27'),
(2, 'AL-002', 'Annotation of Levy/Attachment/Lis Pendens', 'This is the act of reflecting on the face of the tax declaration that the real property is subject of levy/attachment/lis pendens by virtue of a court order and notice of lis pendens.', 'Frontliners of the Office', 'Simple', 100.00, '30 Minutes', '1. Duly accomplished request form, 2. 1 copy of Court Order duly registered with the Register of Deeds, 3. 1 valid identification card, 4. Processing Fee', 'Draftsman I, Administrative Aide IV, Administrative Aide I, Licensing Officer II', 'active', '2025-07-15 01:08:27', '2025-07-14 17:08:27'),
(3, 'ABM-003', 'Assessment of Building and Machinery', 'This pertains to the assessment of newly constructed buildings and newly installed machineries.', 'Assessment & Appraisal Division - Building', 'Simple', 300.00, '8 Hours', '1. Duly accomplished request form, 2. 1 copy Building Permit/Occupancy Permit, 3. 1 copy Sworn Statement of the Owner of the Building/Machinery, 4. 1 copy Latest Tax Declaration of the Lot where the building is constructed or machinery is installed, 5. Processing Fee', 'LAOO III, Draftsman II, Administrative Aide III, LAOO I, Assessment Clerk I, LAOO IV (REA), City Assessor', 'active', '2025-07-15 01:08:27', '2025-07-14 17:08:27'),
(4, 'CL-004', 'Cancellation of Levy/Attachment/Lis Pendens', 'This is the act of removing the annotation of levy/attachment/lis pendens from the face of the tax declaration.', 'Frontliners of the Office', 'Simple', 100.00, '30 Minutes', '1. Duly accomplished request form, 2. 1 copy of Court Order duly registered with the Register of Deeds, 3. 1 valid identification card, 4. Processing Fee', 'Draftsman I, Administrative Aide IV, Administrative Aide I, Licensing Officer II', 'active', '2025-07-15 01:08:27', '2025-07-14 17:08:27'),
(5, 'CRB-005', 'Cancellation of Real Property-Building', 'This is the act of cancelling the tax declaration of the real property-building from the roll of real property assessment.', 'Assessment & Appraisal Division - Building', 'Simple', 300.00, '8 Hours', '1. Duly accomplished request form, 2. Inspection Report, 3. 1 valid identification card, 4. Processing Fee', 'LAOO III, Draftsman II, Administrative Aide I, Licensing Officer II', 'active', '2025-07-15 01:08:27', '2025-07-14 17:08:27'),
(6, 'CLH-006', 'Certificate of Landholding', 'This certificate provides information that a particular person is the declared owner of aggregate real properties.', 'Records & Documentation', 'Simple', 200.00, '15 Minutes', '1. Duly accomplished request form, 2. 1 copy of Authorization from property owner, 3. 1 valid identification card, 4. Processing Fee', 'Draftsman I, Administrative Aide IV, Administrative Aide I, Licensing Officer II', 'active', '2025-07-15 01:08:27', '2025-07-14 17:08:27'),
(7, 'CLI-007', 'Certificate of Land with Improvements', 'This certifies that based from the existing records of the office there is a building constructed and/or machinery is installed on the land of the declared owner.', 'Records & Documentation', 'Simple', 200.00, '15 Minutes', '1. Duly accomplished request form, 2. 1 copy of Authorization from property owner, 3. 1 valid identification card, 4. Processing Fee', 'Draftsman I, Administrative Aide IV, Administrative Aide I, Licensing Officer II', 'active', '2025-07-15 01:08:27', '2025-07-14 17:08:27'),
(8, 'CLETD-008', 'Certificate of Latest and Existing Tax Declaration', 'This certification attests that a certain tax declaration still exists and considered the latest and still applicable until the general revision of assessment.', 'Tax Declaration Services', 'Simple', 200.00, '15 Minutes', '1. Duly accomplished request form, 2. 1 copy of Authorization from property owner, 3. 1 valid identification card, 4. Processing Fee', 'Draftsman I, Administrative Aide IV, Administrative Aide I, Licensing Officer II', 'active', '2025-07-15 01:08:27', '2025-07-14 17:08:27'),
(9, 'CNI-009', 'Certificate of No Improvement', 'This certification shows that there is no building or any improvements erected on the lot covered by a certain tax declaration.', 'Records & Documentation', 'Simple', 200.00, '15 Minutes', '1. Duly accomplished request form, 2. 1 copy of Authorization from property owner, 3. 1 valid identification card, 4. Processing Fee', 'Draftsman I, Administrative Aide IV, Administrative Aide I, Licensing Officer II', 'active', '2025-07-15 01:08:27', '2025-07-14 17:08:27'),
(10, 'CTCTD-010', 'Certified True Copy of Tax Declaration of Real Property', 'Tax declaration is a secondary proof of ownership which is issued for taxation purposes. It is needed in computation of the capital gain tax, estate tax, donor\'s tax and documentary stamp tax.', 'Tax Declaration Services', 'Simple', 200.00, '15 Minutes', '1. Duly accomplished request form, 2. 1 copy of Authorization from property owner, 3. 1 valid identification card, 4. Processing Fee', 'Draftsman I, Administrative Aide IV, Administrative Aide I, Licensing Officer II', 'active', '2025-07-15 01:08:27', '2025-07-14 17:08:27'),
(11, 'CNRP-011', 'Certificate of No Real Property', 'This certification provides information that as to date of its issuance no real property is declared in the name of the particular person within the city.', 'Records & Documentation', 'Simple', 200.00, '15 Minutes', '1. Duly accomplished request form, 2. 1 copy of Authorization from property owner, 3. 1 valid identification card, 4. Processing Fee', 'Draftsman I, Administrative Aide IV, Administrative Aide I, Licensing Officer II', 'active', '2025-07-15 01:08:27', '2025-07-14 17:08:27'),
(12, 'HTTD-012', 'History Trace Tax Declaration', 'It provides the chronological order of the tax declaration of a certain real property from its first assessment up to the present.', 'Tax Declaration Services', 'Simple', 200.00, '5 Days', '1. Duly accomplished request form, 2. 1 copy of Authorization from property owner, 3. 1 valid identification card, 4. Processing Fee', 'LAOO I, Assessment Clerk I, LAOO IV (REA), Assistant City Assessor', 'active', '2025-07-15 01:08:27', '2025-07-14 17:08:27');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `firstname` varchar(255) NOT NULL,
  `lastname` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('owner','assessor','admin') NOT NULL,
  `department` enum('Assessment & Appraisal Division - Land','Assessment & Appraisal Division - Building','Assessment & Appraisal Division - Machinery','Appraisal & Assessment Division Land','Appraisal & Assessment Div.- Building','Property Transfer Services','Tax Declaration Services','Records & Documentation','Frontliners of the Office','Cash Receipt Division','General Administration','IT Support','Legal Affairs') DEFAULT NULL,
  `position` enum('City Assessor','Assistant City Assessor','LAOO IV (REA)','LAOO IV','LAOO III','LAOO I','Assessment Clerk I','Draftsman I','Draftsman II','Administrative Aide VI','Administrative Aide IV','Administrative Aide III','Administrative Aide I','Engineering Assistant','Licensing Officer II','Frontliner','Staff') DEFAULT NULL,
  `status` enum('active','inactive','suspended','retired') DEFAULT 'active',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `language` enum('en','tl','es') DEFAULT NULL,
  `notifications` text DEFAULT NULL,
  `profile_picture` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `firstname`, `lastname`, `email`, `username`, `phone`, `password`, `role`, `department`, `position`, `status`, `created_at`, `updated_at`, `language`, `notifications`, `profile_picture`) VALUES
(1, 'darryl john', 'reyes', 'dareyes@my.cspc.edu.ph', '', '09951311038', '$2y$10$x7mIMsdDIgtYDgGlkk4qmuxUs1GqKwANzivfDO1AtlitJr4qx2Fiq', 'owner', 'IT Support', 'Assistant City Assessor', 'active', '2025-07-09 03:51:17', '2025-08-14 09:17:10', NULL, NULL, 'profile_1_1755134230.jpg'),
(2, 'Darryl john', 'reyes', 'tingetsuka2@gmail.com', '', '09951311038', '$2y$10$JCqyshaAuVfrYIDPXcaCIOemWwcCCy1ovGSqOTOrzMbHpY2e62VpC', 'assessor', 'Property Transfer Services', 'Assistant City Assessor', 'active', '2025-07-13 01:44:36', '2025-07-28 08:18:39', NULL, NULL, NULL),
(3, 'Juan', 'Santos', 'assessor@iassess.local', '', '09123456789', '$2y$10$DaI4tPqavXBcdRwUIvh5x.slL2bMD1U3gFvYCTIViO.OC5Bvc.wcC', 'assessor', 'Assessment & Appraisal Division - Land', 'LAOO III', 'active', '2025-07-13 05:42:07', '2025-07-15 00:51:23', NULL, NULL, NULL),
(4, 'Maria', 'Cruz', 'admin@iassess.local', '', '09123456788', '$2y$10$N/kKFxtWTXUm.Jl1CrqsK.64.jk82SJ6MB1Az9OOjJ.VLqmAjLRw.', 'admin', 'General Administration', 'Administrative Aide IV', 'active', '2025-07-13 05:42:07', '2025-07-15 00:51:23', NULL, NULL, NULL),
(5, 'Maria', 'Santos', 'maria.santos@cityassessor.gov', 'maria.santos', NULL, '482c811da5d5b4bc6d497ffa98491e38', 'admin', 'General Administration', 'City Assessor', 'active', '2025-07-15 01:04:19', '2025-07-15 01:04:19', NULL, NULL, NULL),
(6, 'Juan', 'Cruz', 'juan.cruz@cityassessor.gov', 'juan.cruz', NULL, '482c811da5d5b4bc6d497ffa98491e38', 'admin', 'General Administration', 'Assistant City Assessor', 'active', '2025-07-15 01:04:19', '2025-07-15 01:04:19', NULL, NULL, NULL),
(7, 'Ana', 'Reyes', 'ana.reyes@cityassessor.gov', 'ana.reyes', NULL, '482c811da5d5b4bc6d497ffa98491e38', 'assessor', 'Assessment & Appraisal Division - Land', 'LAOO IV (REA)', 'active', '2025-07-15 01:04:19', '2025-07-15 01:04:19', NULL, NULL, NULL),
(8, 'Pedro', 'Garcia', 'pedro.garcia@cityassessor.gov', 'pedro.garcia', NULL, '482c811da5d5b4bc6d497ffa98491e38', 'assessor', 'Assessment & Appraisal Division - Land', 'LAOO IV', 'active', '2025-07-15 01:04:19', '2025-07-15 01:04:19', NULL, NULL, NULL),
(9, 'Rosa', 'Dela Cruz', 'rosa.delacruz@cityassessor.gov', 'rosa.delacruz', NULL, '482c811da5d5b4bc6d497ffa98491e38', 'assessor', 'Assessment & Appraisal Division - Land', 'LAOO III', 'active', '2025-07-15 01:04:19', '2025-07-15 01:04:19', NULL, NULL, NULL),
(10, 'Carlos', 'Mendoza', 'carlos.mendoza@cityassessor.gov', 'carlos.mendoza', NULL, '482c811da5d5b4bc6d497ffa98491e38', 'assessor', 'Assessment & Appraisal Division - Land', 'LAOO III', 'active', '2025-07-15 01:04:19', '2025-07-15 01:04:19', NULL, NULL, NULL),
(11, 'Elena', 'Torres', 'elena.torres@cityassessor.gov', 'elena.torres', NULL, '482c811da5d5b4bc6d497ffa98491e38', 'assessor', 'Assessment & Appraisal Division - Building', 'LAOO III', 'active', '2025-07-15 01:04:19', '2025-07-15 01:04:19', NULL, NULL, NULL),
(12, 'Roberto', 'Flores', 'roberto.flores@cityassessor.gov', 'roberto.flores', NULL, '482c811da5d5b4bc6d497ffa98491e38', 'assessor', 'Assessment & Appraisal Division - Building', 'Draftsman II', 'active', '2025-07-15 01:04:19', '2025-07-15 01:04:19', NULL, NULL, NULL),
(13, 'Carmen', 'Villanueva', 'carmen.villanueva@cityassessor.gov', 'carmen.villanueva', NULL, '482c811da5d5b4bc6d497ffa98491e38', '', 'Assessment & Appraisal Division - Building', 'Administrative Aide III', 'active', '2025-07-15 01:04:19', '2025-07-15 01:04:19', NULL, NULL, NULL),
(14, 'Miguel', 'Ramos', 'miguel.ramos@cityassessor.gov', 'miguel.ramos', NULL, '482c811da5d5b4bc6d497ffa98491e38', 'assessor', 'Assessment & Appraisal Division - Machinery', 'LAOO III', 'active', '2025-07-15 01:04:19', '2025-07-15 01:04:19', NULL, NULL, NULL),
(15, 'Linda', 'Morales', 'linda.morales@cityassessor.gov', 'linda.morales', NULL, '482c811da5d5b4bc6d497ffa98491e38', 'assessor', 'Assessment & Appraisal Division - Machinery', 'Engineering Assistant', 'active', '2025-07-15 01:04:19', '2025-07-15 01:04:19', NULL, NULL, NULL),
(16, 'Jose', 'Hernandez', 'jose.hernandez@cityassessor.gov', 'jose.hernandez', NULL, '482c811da5d5b4bc6d497ffa98491e38', 'assessor', 'Property Transfer Services', 'LAOO IV', 'active', '2025-07-15 01:04:19', '2025-07-15 01:04:19', NULL, NULL, NULL),
(17, 'Luz', 'Aquino', 'luz.aquino@cityassessor.gov', 'luz.aquino', NULL, '482c811da5d5b4bc6d497ffa98491e38', '', 'Property Transfer Services', 'Assessment Clerk I', 'active', '2025-07-15 01:04:19', '2025-07-15 01:04:19', NULL, NULL, NULL),
(18, 'Rafael', 'Castro', 'rafael.castro@cityassessor.gov', 'rafael.castro', NULL, '482c811da5d5b4bc6d497ffa98491e38', 'assessor', 'Tax Declaration Services', 'LAOO I', 'active', '2025-07-15 01:04:19', '2025-07-15 01:04:19', NULL, NULL, NULL),
(19, 'Gloria', 'Diaz', 'gloria.diaz@cityassessor.gov', 'gloria.diaz', NULL, '482c811da5d5b4bc6d497ffa98491e38', '', 'Tax Declaration Services', 'Assessment Clerk I', 'active', '2025-07-15 01:04:19', '2025-07-15 01:04:19', NULL, NULL, NULL),
(20, 'Antonio', 'Lopez', 'antonio.lopez@cityassessor.gov', 'antonio.lopez', NULL, '482c811da5d5b4bc6d497ffa98491e38', '', 'Records & Documentation', 'Administrative Aide IV', 'active', '2025-07-15 01:04:19', '2025-07-15 01:04:19', NULL, NULL, NULL),
(21, 'Teresa', 'Martinez', 'teresa.martinez@cityassessor.gov', 'teresa.martinez', NULL, '482c811da5d5b4bc6d497ffa98491e38', '', 'Records & Documentation', 'Administrative Aide I', 'active', '2025-07-15 01:04:19', '2025-07-15 01:04:19', NULL, NULL, NULL),
(22, 'Diana', 'Gonzalez', 'diana.gonzalez@cityassessor.gov', 'diana.gonzalez', NULL, '482c811da5d5b4bc6d497ffa98491e38', '', 'Frontliners of the Office', 'Draftsman I', 'active', '2025-07-15 01:04:19', '2025-07-15 01:04:19', NULL, NULL, NULL),
(23, 'Fernando', 'Rivera', 'fernando.rivera@cityassessor.gov', 'fernando.rivera', NULL, '482c811da5d5b4bc6d497ffa98491e38', '', 'Frontliners of the Office', 'Administrative Aide I', 'active', '2025-07-15 01:04:19', '2025-07-15 01:04:19', NULL, NULL, NULL),
(24, 'Patricia', 'Vargas', 'patricia.vargas@cityassessor.gov', 'patricia.vargas', NULL, '482c811da5d5b4bc6d497ffa98491e38', '', 'General Administration', 'Licensing Officer II', 'active', '2025-07-15 01:04:19', '2025-07-15 01:04:19', NULL, NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `applications`
--
ALTER TABLE `applications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_transaction_type` (`transaction_type`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `rescheduled_from` (`rescheduled_from`),
  ADD KEY `idx_appointments_user_id` (`user_id`),
  ADD KEY `idx_appointments_date_time` (`appointment_date`,`appointment_time`),
  ADD KEY `idx_appointments_status` (`status`),
  ADD KEY `idx_appointments_property` (`property_id`),
  ADD KEY `idx_appointments_property_id` (`property_id`),
  ADD KEY `idx_appointments_transaction_id` (`transaction_id`),
  ADD KEY `idx_appointments_assigned_assessor` (`assigned_to`),
  ADD KEY `idx_appointments_priority` (`priority`),
  ADD KEY `idx_appointments_date` (`appointment_date`),
  ADD KEY `idx_appointments_created_at` (`created_at`),
  ADD KEY `idx_appointments_user_date` (`user_id`,`appointment_date`),
  ADD KEY `idx_appointments_assessor_date` (`assigned_to`,`appointment_date`);
ALTER TABLE `appointments` ADD FULLTEXT KEY `title` (`title`,`description`,`notes`);

--
-- Indexes for table `assessments`
--
ALTER TABLE `assessments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_property_id` (`property_id`),
  ADD KEY `idx_assessor_id` (`assessor_id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_assessment_date` (`assessment_date`);

--
-- Indexes for table `assessment_items`
--
ALTER TABLE `assessment_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_assessment_id` (`assessment_id`),
  ADD KEY `idx_item_type` (`item_type`);

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_audit_logs_user_id` (`user_id`),
  ADD KEY `idx_audit_logs_table_name` (`table_name`),
  ADD KEY `idx_audit_logs_created_at` (`created_at`);

--
-- Indexes for table `documents`
--
ALTER TABLE `documents`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `file_hash` (`file_hash`),
  ADD KEY `idx_documents_user_id` (`user_id`),
  ADD KEY `idx_documents_transaction_id` (`transaction_id`),
  ADD KEY `idx_documents_verification_status` (`verification_status`),
  ADD KEY `idx_documents_appointment_id` (`appointment_id`),
  ADD KEY `idx_documents_document_type` (`document_type`),
  ADD KEY `idx_documents_verified_by` (`verified_by`),
  ADD KEY `idx_documents_created_at` (`created_at`),
  ADD KEY `idx_documents_transaction_status` (`transaction_id`,`verification_status`);
ALTER TABLE `documents` ADD FULLTEXT KEY `document_name` (`document_name`,`notes`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_notifications_user_id` (`user_id`),
  ADD KEY `idx_notifications_is_read` (`is_read`),
  ADD KEY `idx_notifications_created_at` (`created_at`),
  ADD KEY `idx_notifications_type` (`type`),
  ADD KEY `idx_notifications_related_id` (`related_id`),
  ADD KEY `idx_notifications_related_type` (`related_type`),
  ADD KEY `idx_notifications_priority` (`priority`),
  ADD KEY `idx_notifications_user_read` (`user_id`,`is_read`);
ALTER TABLE `notifications` ADD FULLTEXT KEY `title` (`title`,`message`);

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
-- Indexes for table `property_images`
--
ALTER TABLE `property_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `property_id` (`property_id`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `transaction_code` (`transaction_code`),
  ADD KEY `idx_transactions_user_id` (`user_id`),
  ADD KEY `idx_transactions_status` (`status`),
  ADD KEY `idx_transactions_created_at` (`created_at`),
  ADD KEY `idx_transactions_priority` (`priority`),
  ADD KEY `idx_transactions_updated_at` (`updated_at`),
  ADD KEY `idx_transactions_type` (`transaction_type`),
  ADD KEY `idx_transactions_property_status` (`status`),
  ADD KEY `idx_transactions_assigned_to` (`assigned_to`) USING BTREE;
ALTER TABLE `transactions` ADD FULLTEXT KEY `purpose` (`purpose`,`requirements`);

--
-- Indexes for table `transaction_types`
--
ALTER TABLE `transaction_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`),
  ADD KEY `idx_transaction_types_code` (`code`),
  ADD KEY `idx_transaction_types_department` (`department`),
  ADD KEY `idx_transaction_types_status` (`status`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_users_department` (`department`),
  ADD KEY `idx_users_position` (`position`),
  ADD KEY `idx_users_status` (`status`),
  ADD KEY `idx_users_username` (`username`),
  ADD KEY `idx_users_role` (`role`),
  ADD KEY `idx_users_created_at` (`created_at`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `applications`
--
ALTER TABLE `applications`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `assessments`
--
ALTER TABLE `assessments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `assessment_items`
--
ALTER TABLE `assessment_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `documents`
--
ALTER TABLE `documents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT for table `properties`
--
ALTER TABLE `properties`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `property_images`
--
ALTER TABLE `property_images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=153;

--
-- AUTO_INCREMENT for table `transaction_types`
--
ALTER TABLE `transaction_types`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `appointments_ibfk_2` FOREIGN KEY (`transaction_id`) REFERENCES `transactions` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `appointments_ibfk_4` FOREIGN KEY (`rescheduled_from`) REFERENCES `appointments` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_appointments_assigned_assessor` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`user_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_appointments_property_id` FOREIGN KEY (`property_id`) REFERENCES `properties` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD CONSTRAINT `audit_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL;

--
-- Constraints for table `documents`
--
ALTER TABLE `documents`
  ADD CONSTRAINT `documents_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `documents_ibfk_2` FOREIGN KEY (`transaction_id`) REFERENCES `transactions` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `documents_ibfk_3` FOREIGN KEY (`appointment_id`) REFERENCES `appointments` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `documents_ibfk_4` FOREIGN KEY (`verified_by`) REFERENCES `users` (`user_id`) ON DELETE SET NULL;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `properties`
--
ALTER TABLE `properties`
  ADD CONSTRAINT `fk_properties_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `properties_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL;

--
-- Constraints for table `property_images`
--
ALTER TABLE `property_images`
  ADD CONSTRAINT `property_images_ibfk_1` FOREIGN KEY (`property_id`) REFERENCES `properties` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `transactions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL,
  ADD CONSTRAINT `transactions_ibfk_2` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`user_id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
