-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 19, 2025 at 01:39 AM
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
  `user_id` int(11) DEFAULT NULL,
  `transaction_code` varchar(50) NOT NULL,
  `reference_number` varchar(100) DEFAULT NULL,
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

INSERT INTO `applications` (`id`, `user_id`, `transaction_code`, `reference_number`, `transaction_type`, `sub_transaction`, `owner_name`, `tax_declaration_nos`, `title_number`, `unit_no`, `lot_no`, `block_no`, `street`, `location`, `barangay`, `cert_types`, `cert_copies`, `traceback_year`, `names_to_search`, `requestor_name`, `requestor_address`, `contact_number`, `email_address`, `purpose`, `requirements`, `status`, `priority`, `assigned_to`, `estimated_completion`, `actual_completion`, `rating`, `remarks`, `created_at`, `processed_at`, `updated_at`, `ip_address`, `user_agent`) VALUES
(23, NULL, 'IRI202507082474', NULL, 'Certification', NULL, 'dsadsa', 'DSADSA', 'dsad', 'dsa', 'dsa', 'dsa', 'dsadsa', 'dsadsa', 'SAN AGUSTIN', 'Tax Copy', 0, '', NULL, 'sadsadsa', 'dsad', '09951311038', 'dareyes@my.cspc.edu.ph', 'dsadsa', '', 'pending', 'normal', NULL, NULL, NULL, 0, NULL, '2025-07-08 19:43:33', NULL, '2025-07-08 19:43:33', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36'),
(24, NULL, 'IRI202507121290', NULL, 'Assessment', 'new_house', 'sadsa', 'DSAD', 'dsa', 'dsa', 'dsa', 'dsa', 'dsa', 'dsa', 'SAN ANDRES', NULL, NULL, NULL, NULL, 'dsa', 'dsa', '09951311038', 'dareyes@my.cspc.edu.ph', 'dsawdsadw', '', 'pending', 'normal', NULL, NULL, NULL, 0, NULL, '2025-07-12 05:31:52', NULL, '2025-07-12 05:31:52', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36');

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
  `assigned_assessor` int(11) DEFAULT NULL,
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

INSERT INTO `appointments` (`id`, `user_id`, `property_id`, `transaction_id`, `appointment_type`, `appointment_date`, `appointment_time`, `duration_minutes`, `title`, `description`, `location`, `assigned_assessor`, `status`, `priority`, `reminder_sent`, `notes`, `cancellation_reason`, `rescheduled_from`, `created_at`, `updated_at`) VALUES
(10, 1, NULL, NULL, 'property_inspection', '2025-07-14', '10:00:00', 60, 'dsawdsa', 'dsadwads', 'dsadw', NULL, 'pending', 'urgent', 0, 'dsadw', NULL, NULL, '2025-07-14 03:23:14', '2025-07-13 19:23:14'),
(12, 1, 6, NULL, 'document_submission', '2025-07-17', '09:00:00', 60, 'dsawd', 'dsawdsa', 'dsads', 15, 'cancelled', 'urgent', 0, 'Related Property: TD-D211752537507 - zone 2, san miguel\n\ndsawdsa', 'Cancelled by user', NULL, '2025-07-16 16:49:05', '2025-07-17 12:36:53'),
(13, 1, 6, NULL, 'property_inspection', '2025-07-17', '14:00:00', 60, 'dsads', 'dsa', 'dsads', 14, 'cancelled', 'high', 0, 'Related Property: TD-D211752537507 - zone 2, san miguel', 'Cancelled by user', NULL, '2025-07-16 17:30:47', '2025-07-17 11:42:46'),
(14, 1, 7, NULL, 'consultation', '2025-07-23', '14:00:00', 30, 'dsadw', 'dsadsadw', 'dsaw', 18, 'pending', 'high', 0, 'Related Property: TTD23213 - dsadsa, dsa\n\ndsawdsdsadwadsad', NULL, NULL, '2025-07-17 15:30:51', '2025-07-17 07:30:51'),
(15, 1, 7, NULL, 'consultation', '2025-07-18', '15:00:00', 60, 'dsawd', 'dsadwdsa', 'dsads', 8, 'cancelled', 'normal', 0, 'Related Property: TTD23213 - dsadsa, dsa\n\ndsadw', 'Cancelled by user', NULL, '2025-07-17 16:08:23', '2025-07-17 11:32:11'),
(16, 1, 6, NULL, 'property_inspection', '2025-07-19', '14:00:00', 60, 'dsawd', 'dsadw', 'dsadsa', 18, 'cancelled', 'urgent', 0, 'Related Property: TD-D211752537507 - zone 2, san miguel\n\ndsadwads', 'Cancelled by user', NULL, '2025-07-17 16:09:59', '2025-07-17 11:31:00'),
(17, 1, 7, NULL, 'document_submission', '2025-07-18', '14:00:00', 60, 'dsa', 'dsadw', 'dsadwdsa', 14, 'cancelled', 'urgent', 0, 'Related Property: TTD23213 - dsadsa, dsa\n\ndsawdsa', 'Cancelled by user', NULL, '2025-07-17 19:04:10', '2025-07-17 11:36:56'),
(18, 1, 4, NULL, 'property_inspection', '2025-07-18', '08:00:00', 60, 'dsa', 'dsa', 'dsads', 7, 'pending', 'urgent', 0, 'Related Property: 2321321 - dsa, dsadsa', NULL, NULL, '2025-07-17 20:38:30', '2025-07-17 12:38:30');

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
(1, 1, NULL, NULL, 'tax_declaration', 'DSADW', 'Application-development-emerging-technologies-Rubric-1.pdf', 'documents/1752746550_4b1471baae6b5695f3b3.pdf', 145982, 'application/pdf', 'bd4456b81faccf842eb8ff4490bdb41b7acadc9fc38971f29a0155934e6936a7', 'pending', NULL, NULL, NULL, NULL, 0, 1, NULL, '2025-07-17 10:02:30', '2025-07-17 02:02:30'),
(2, 1, NULL, NULL, 'tax_declaration', 'this is for tax declaration ', 'Araneae_Chapter-1-2-3.pdf', 'documents/1752753594_a9c25da74c4fff72fe4d.pdf', 1073042, 'application/pdf', 'a08eb806030a8ef2a13914bafd0deb4f6bc1f3b24973fb124be58813a0eb0330', 'pending', NULL, NULL, NULL, NULL, 0, 0, 'this tax declaration document is for my heir', '2025-07-17 11:59:54', '2025-07-17 03:59:54'),
(3, 1, NULL, NULL, 'other', 'dsadw', 'IMG_20250228_113155.jpg', 'documents/1752769006_cc3a8dd246561199538d.jpg', 2941647, 'image/jpeg', 'aa45b49f40dd565bb11a2484bb7dc354da337ccbaea1cdb067292517f33ebbd2', 'pending', NULL, NULL, NULL, NULL, 0, 0, 'dsadsadsa', '2025-07-17 16:16:47', '2025-07-17 08:16:47'),
(4, 1, NULL, NULL, 'title', 'dsawdsa', 'transactions.png', 'documents/1752771186_396a7320dfba44da9e9e.png', 100293, 'image/png', 'f2e4ad4d146e3bc158d2386f406d9919df537e6201b62da5149e4f80675d6e9d', 'pending', NULL, NULL, NULL, NULL, 0, 1, 'dsad', '2025-07-17 16:53:06', '2025-07-17 08:53:06');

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
(10, 1, '', 'Appointment Confirmed', 'Your appointment for property inspection has been confirmed', NULL, NULL, 'normal', 0, 0, NULL, NULL, NULL, '2025-07-13 05:17:05', '2025-07-12 21:17:05'),
(11, 2, '', 'New Appointment Scheduled', 'A new property inspection appointment has been scheduled for tomorrow', NULL, NULL, 'normal', 0, 0, NULL, NULL, NULL, '2025-07-13 05:47:05', '2025-07-12 21:47:05'),
(12, 1, '', 'Appointment Reminder', 'Reminder: You have a document verification appointment tomorrow at 2:00 PM', NULL, NULL, 'normal', 0, 0, NULL, NULL, NULL, '2025-07-13 06:02:05', '2025-07-12 22:02:05'),
(13, 1, 'appointment_reminder', 'Appointment created', 'Your appointment \'dsadw\' has been appointment created.', 9, 'appointment', 'normal', 0, 0, NULL, NULL, NULL, '2025-07-14 03:22:27', '2025-07-13 19:22:27'),
(14, 1, 'appointment_reminder', 'Appointment created', 'Your appointment \'dsawdsa\' has been appointment created.', 10, 'appointment', 'normal', 0, 0, NULL, NULL, NULL, '2025-07-14 03:23:14', '2025-07-13 19:23:14'),
(15, 1, 'appointment_reminder', 'Appointment created', 'Your appointment \'dsawd\' has been appointment created.', 12, 'appointment', 'normal', 0, 0, NULL, NULL, NULL, '2025-07-16 16:49:05', '2025-07-16 08:49:05'),
(16, 1, 'appointment_reminder', 'Appointment created', 'Your appointment \'dsads\' has been appointment created.', 13, 'appointment', 'normal', 0, 0, NULL, NULL, NULL, '2025-07-16 17:30:47', '2025-07-16 09:30:47'),
(17, 1, 'document_verification', 'Document Uploaded', 'Your document \'DSADW\' has been uploaded successfully.', 1, 'document', 'normal', 0, 0, NULL, NULL, NULL, '2025-07-17 10:02:30', '2025-07-17 02:02:30'),
(18, 1, 'document_verification', 'Document Uploaded', 'Your document \'this is for tax declaration \' has been uploaded successfully.', 2, 'document', 'normal', 0, 0, NULL, NULL, NULL, '2025-07-17 11:59:54', '2025-07-17 03:59:54'),
(19, 1, 'appointment_reminder', 'Appointment created', 'Your appointment \'dsadw\' has been appointment created.', 14, 'appointment', 'normal', 0, 0, NULL, NULL, NULL, '2025-07-17 15:30:51', '2025-07-17 07:30:51'),
(20, 1, 'appointment_reminder', 'Appointment created', 'Your appointment \'dsawd\' has been appointment created.', 15, 'appointment', 'normal', 0, 0, NULL, NULL, NULL, '2025-07-17 16:08:23', '2025-07-17 08:08:23'),
(21, 1, 'appointment_reminder', 'Appointment created', 'Your appointment \'dsawd\' has been appointment created.', 16, 'appointment', 'normal', 0, 0, NULL, NULL, NULL, '2025-07-17 16:09:59', '2025-07-17 08:09:59'),
(22, 1, 'document_verification', 'Document Uploaded', 'Your document \'dsadw\' has been uploaded successfully.', 3, 'document', 'normal', 0, 0, NULL, NULL, NULL, '2025-07-17 16:16:47', '2025-07-17 08:16:47'),
(23, 1, 'document_verification', 'Document Uploaded', 'Your document \'dsawdsa\' has been uploaded successfully.', 4, 'document', 'normal', 0, 0, NULL, NULL, NULL, '2025-07-17 16:53:06', '2025-07-17 08:53:06'),
(24, 1, 'appointment_reminder', 'Appointment created', 'Your appointment \'dsa\' has been appointment created.', 17, 'appointment', 'normal', 0, 0, NULL, NULL, NULL, '2025-07-17 19:04:10', '2025-07-17 11:04:10'),
(25, 1, 'appointment_reminder', 'Appointment created', 'Your appointment \'dsa\' has been appointment created.', 18, 'appointment', 'normal', 0, 0, NULL, NULL, NULL, '2025-07-17 20:38:30', '2025-07-17 12:38:30');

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
(4, 1, '2321321', 'wdsa', 'industrial', 'dsad', 'dsa', 'dsa', 'dsa', 'dsa', 'dsadsa', 'dsa', 'sdadwa', '3232', 'Unit dsa, Block dsa, Lot dsa, dsa, Brgy. dsadsa, dsa, sdadwa, 3232', 32.00, 32.00, 3232.00, NULL, NULL, NULL, '0000', NULL, '32', '321', '23dsds', '32', 'active', 'adadsads', NULL, '2025-07-12 22:50:58', '2025-07-12 14:50:58'),
(5, 2, 'fff22dsa', 'da2323', 'institutional', 'dsada', '33', '22', '11', 'dsadsadsa', 'dwdsa', 'dsadw', 'dwa', 'dsa', 'Unit 33, Block 11, Lot 22, dsadsadsa, Brgy. dwdsa, dsadw, dwa, dsa', 0.00, 34.00, 22.00, NULL, NULL, NULL, '2007', NULL, 'cs', 'wd', '', 'sa', 'active', 'ddsa', NULL, '2025-07-14 22:35:21', '2025-07-14 14:35:21'),
(6, 1, 'TD-D211752537507', 'F22441133', 'residential', 'dsad', 'dsa', 'dsa', 'dsadd', 'zone 2', 'san miguel', 'iriga city', 'camarines sur', '3232', 'Unit dsa, Block dsadd, Lot dsa, zone 2, Brgy. san miguel, iriga city, camarines sur, 3232', 22.00, 43.00, 111132.07, 190000.00, NULL, NULL, '0000', NULL, '32', '321', '23dsds', '322222', 'active', 'adadsads', NULL, '2025-07-14 23:58:27', '2025-07-16 05:03:35'),
(7, 1, 'TTD23213', 'dsad2c', 'commercial', 'dsad2', 'dsa2d', 'dsads', 'dsads', 'dsadsa', 'dsa', 'dsad', 'sad', 'sadsa', 'Unit dsa2d, Block dsads, Lot dsads, dsadsa, Brgy. dsa, dsad, sad, sadsa', 23.00, 232323.00, 3232.00, NULL, NULL, NULL, '0000', NULL, 'dsadsa', 'ds', 'ds', 'adsa', 'active', 'dsad', NULL, '2025-07-16 13:28:56', '2025-07-16 05:28:56');

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `transaction_code` varchar(50) NOT NULL,
  `reference_number` varchar(100) DEFAULT NULL,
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
  `status` varchar(50) DEFAULT 'pending',
  `priority` enum('low','normal','high','urgent') DEFAULT 'normal',
  `assigned_to` int(11) DEFAULT NULL,
  `estimated_completion` date DEFAULT NULL,
  `actual_completion` date DEFAULT NULL,
  `rating` int(11) DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `processed_at` datetime DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`id`, `user_id`, `transaction_code`, `reference_number`, `transaction_type`, `sub_transaction`, `owner_name`, `tax_declaration_nos`, `title_number`, `unit_no`, `lot_no`, `block_no`, `street`, `location`, `barangay`, `cert_types`, `cert_copies`, `traceback_year`, `names_to_search`, `requestor_name`, `requestor_address`, `contact_number`, `email_address`, `purpose`, `requirements`, `status`, `priority`, `assigned_to`, `estimated_completion`, `actual_completion`, `rating`, `remarks`, `created_at`, `processed_at`, `updated_at`, `ip_address`, `user_agent`) VALUES
(14, 1, 'TXN2025070014', NULL, 'certification', 'tax_clearance', NULL, 'darryljohn', 'reyes', 'dsa', 'dsa', 'dsa', 'dsadsadsa', NULL, 'dsa', 'zonal_valuation', 3, NULL, NULL, 'darryl john reyes', 'dsadwdsadwadsadw', '09951311038', 'dareyes@my.cspc.edu.ph', 'dsadwdsadwdsadsa', 'dwdsa', 'pending', 'urgent', NULL, NULL, NULL, NULL, 'dsawdsa', '2025-07-16 20:48:23', NULL, '2025-07-16 12:48:23', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36'),
(15, 1, 'TXN2025070015', NULL, 'assessment', 'revaluation', NULL, 'darryljohn', 'reyes', 'dsa', 'dsa', 'dsa', 'dsadsadsa', NULL, 'dsa', 'certified_copy', 3, NULL, NULL, 'darryl john reyes', 'dsadwdsadwadsadw', '09951311038', 'dareyes@my.cspc.edu.ph', 'dsadwdsadwdsadsa', 'dwdsa', 'pending', 'urgent', NULL, NULL, NULL, NULL, 'dsawdsa', '2025-07-16 20:49:17', NULL, '2025-07-16 12:49:17', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36');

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
(1, 'darryl john', 'reyes', 'dareyes@my.cspc.edu.ph', '', '09951311038', '$2y$10$x7mIMsdDIgtYDgGlkk4qmuxUs1GqKwANzivfDO1AtlitJr4qx2Fiq', 'assessor', NULL, NULL, 'active', '2025-07-09 03:51:17', '2025-07-18 09:45:57', NULL, NULL, NULL),
(2, 'admin', 'reyes', 'tingetsuka2@gmail.com', '', '09951311038', '$2y$10$JCqyshaAuVfrYIDPXcaCIOemWwcCCy1ovGSqOTOrzMbHpY2e62VpC', 'owner', 'Assessment & Appraisal Division - Land', 'LAOO III', 'active', '2025-07-13 01:44:36', '2025-07-15 03:52:30', NULL, NULL, NULL),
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
  ADD UNIQUE KEY `reference_number` (`reference_number`),
  ADD KEY `idx_user_id` (`user_id`),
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
  ADD KEY `idx_appointments_assigned_assessor` (`assigned_assessor`),
  ADD KEY `idx_appointments_priority` (`priority`),
  ADD KEY `idx_appointments_date` (`appointment_date`),
  ADD KEY `idx_appointments_created_at` (`created_at`),
  ADD KEY `idx_appointments_user_date` (`user_id`,`appointment_date`),
  ADD KEY `idx_appointments_assessor_date` (`assigned_assessor`,`appointment_date`);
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
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `transaction_code` (`transaction_code`),
  ADD KEY `idx_transactions_user_id` (`user_id`),
  ADD KEY `idx_transactions_status` (`status`),
  ADD KEY `idx_transactions_created_at` (`created_at`),
  ADD KEY `idx_transactions_priority` (`priority`),
  ADD KEY `idx_transactions_assigned_to` (`assigned_to`),
  ADD KEY `idx_transactions_updated_at` (`updated_at`),
  ADD KEY `idx_transactions_type` (`transaction_type`),
  ADD KEY `idx_transactions_property_status` (`status`);
ALTER TABLE `transactions` ADD FULLTEXT KEY `purpose` (`purpose`,`requirements`,`remarks`);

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
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `properties`
--
ALTER TABLE `properties`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `transaction_types`
--
ALTER TABLE `transaction_types`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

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
  ADD CONSTRAINT `fk_appointments_assigned_assessor` FOREIGN KEY (`assigned_assessor`) REFERENCES `users` (`user_id`) ON DELETE SET NULL ON UPDATE CASCADE,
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
-- Constraints for table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `transactions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL,
  ADD CONSTRAINT `transactions_ibfk_2` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`user_id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
