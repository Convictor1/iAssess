-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 20, 2025 at 09:35 AM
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
(39, 'IRI202510161964', 'Assessment', 'consolidation', 'dsadw', 'DSADW', 'dsadwdsa', 'ds', 'adsad', 'dsadsa', 'dsadsa', 'dsadsa', 'SAN ANTONIO', NULL, NULL, NULL, NULL, 'dsadw', 'dsadsadsa', '09951311038', 'dareyes@my.cspc.edu.ph', 'hihingi ng request form ', '', 'pending', 'normal', NULL, NULL, NULL, 0, NULL, '2025-10-16 15:49:54', NULL, '2025-10-16 07:49:54', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36');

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
(12, 44, 188, NULL, 'initial', 32.00, 32.00, 32.00, 51.20, 64.00, '2025-09-24', '2025', 'cost', NULL, 'approved', NULL, NULL, NULL, '', NULL, '2025-09-23 22:19:57', '2025-09-23 22:19:57');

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
-- Table structure for table `conversations`
--

CREATE TABLE `conversations` (
  `id` int(11) UNSIGNED NOT NULL,
  `subject` varchar(255) NOT NULL,
  `context_type` varchar(50) DEFAULT 'general',
  `context_id` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime DEFAULT NULL,
  `is_archived` tinyint(1) NOT NULL DEFAULT 0 COMMENT 'Archive flag for conversations',
  `archived_at` datetime DEFAULT NULL COMMENT 'When conversation was archived',
  `unread_count` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `conversations`
--

INSERT INTO `conversations` (`id`, `subject`, `context_type`, `context_id`, `created_at`, `updated_at`, `is_archived`, `archived_at`, `unread_count`) VALUES
(5, 'dsad', 'general', NULL, '2025-09-23 02:45:14', '2025-09-23 02:45:14', 0, NULL, 0),
(6, 'dsad', 'transaction', NULL, '2025-09-29 02:46:00', '2025-09-29 02:46:00', 0, NULL, 1);

-- --------------------------------------------------------

--
-- Table structure for table `conversation_participants`
--

CREATE TABLE `conversation_participants` (
  `id` int(11) UNSIGNED NOT NULL,
  `conversation_id` int(11) UNSIGNED NOT NULL,
  `user_id` int(11) UNSIGNED NOT NULL,
  `role` enum('owner','assessor') NOT NULL,
  `joined_at` datetime NOT NULL,
  `last_read_message_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `conversation_participants`
--

INSERT INTO `conversation_participants` (`id`, `conversation_id`, `user_id`, `role`, `joined_at`, `last_read_message_id`) VALUES
(9, 5, 1, 'owner', '2025-09-23 02:45:14', 37),
(10, 5, 2, 'assessor', '2025-09-23 02:45:14', 37),
(11, 6, 1, 'owner', '2025-09-29 02:46:00', 29),
(12, 6, 7, 'assessor', '2025-09-29 02:46:00', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `documents`
--

CREATE TABLE `documents` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `property_id` int(11) DEFAULT NULL,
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

INSERT INTO `documents` (`id`, `user_id`, `property_id`, `transaction_id`, `appointment_id`, `document_type`, `document_name`, `original_filename`, `file_path`, `file_size`, `file_type`, `file_hash`, `verification_status`, `verified_by`, `verified_at`, `expiry_date`, `rejection_reason`, `is_required`, `is_public`, `notes`, `created_at`, `updated_at`) VALUES
(6, 1, 34, NULL, NULL, 'survey_plan', 'dsadw', 'TD-Hearing-Form.pdf', 'documents/1755602757_71e0b99c1c0443203a38.pdf', 197442, 'application/pdf', '3b3e5da65df3120ba3b73e71cdad495d671dd324092999d3f8c44dad01743f8a', 'verified', 2, '2025-08-31 08:48:19', NULL, NULL, 0, 1, 'Document verified by assessor', '2025-08-19 19:25:57', '2025-08-31 00:48:19'),
(7, 1, 34, NULL, NULL, 'title', 'dsadw', 'Iriga City_photo_map.jpg', 'documents/1755602935_0c13844c4fbefb8f43a6.jpg', 196326, 'image/jpeg', '46cc6b1e2938937cd36377b3694ecbb89f3250d81a032f42d308224f7e74e011', 'verified', 2, '2025-08-31 08:50:14', NULL, NULL, 0, 1, 'Document verified by assessor', '2025-08-19 19:28:55', '2025-08-31 00:50:14'),
(8, 1, 43, NULL, NULL, 'survey_plan', 'dsadw', 'Grammarian- Maam Ella.pdf', 'documents/1756488200_9fea626dddbd90c504f7.pdf', 199744, 'application/pdf', '085d66745346cb5747359e7882fdb9fae68b7623c4dcd1ba0cb37d37af2024d5', 'rejected', 2, '2025-08-30 09:17:03', NULL, 'ddsaw', 0, 1, 'dsadwdsa', '2025-08-30 01:23:20', '2025-08-30 01:17:03'),
(9, 1, 44, NULL, NULL, 'tax_declaration', 'dsadw', 'admin.png', 'documents/1758571126_55cbf25e311ef442d040.png', 185258, 'image/png', 'f33f15f5bf8ba2129b796564be25c1304c571b7cd22d76ed30869a6766eedc61', 'pending', NULL, NULL, NULL, NULL, 0, 1, 'dsadw', '2025-09-23 03:58:46', '2025-09-22 19:58:46'),
(10, 1, 45, NULL, NULL, 'authorization_letter', 'dsadw', 'about.pdf', 'documents/1758571153_ad462d611060d62fbba7.pdf', 578061, 'application/pdf', '2f11079d4cd2b2b4f122b6e07ea5e0b68ff068023047fa88d1db8c54361eb150', 'pending', NULL, NULL, NULL, NULL, 0, 1, 'dsadw', '2025-09-23 03:59:13', '2025-09-22 19:59:13'),
(11, 1, 42, NULL, NULL, 'id_document', 'dsadw', 'Araneae_Chapter-1-2-3.pdf', 'documents/1758606535_8c3b188ec41da0fb122b.pdf', 1073042, 'application/pdf', 'a08eb806030a8ef2a13914bafd0deb4f6bc1f3b24973fb124be58813a0eb0330', 'verified', 2, '2025-10-16 17:24:40', NULL, NULL, 0, 0, 'Document verified by assessor', '2025-09-23 13:48:55', '2025-10-16 09:24:40'),
(12, 1, 43, NULL, NULL, 'tax_declaration', 'dsadsa', 'assessor 1.drawio.png', 'documents/1758635180_6e13cbe27310f533b66d.png', 56649, 'image/png', '06f45ec76026b691504810d61490c5bcb523f2dfd12fe1431f2d5fb49749a53f', 'pending', NULL, NULL, NULL, NULL, 0, 1, 'dsad', '2025-09-23 21:46:20', '2025-09-23 13:46:20');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) UNSIGNED NOT NULL,
  `conversation_id` int(11) UNSIGNED NOT NULL,
  `sender_id` int(11) UNSIGNED NOT NULL,
  `body` text DEFAULT NULL,
  `type` enum('text','image','file') DEFAULT 'text',
  `status` enum('sent','delivered','read','unsent','failed') DEFAULT 'sent' COMMENT 'Message delivery and read status',
  `created_at` datetime NOT NULL,
  `is_deleted` tinyint(1) NOT NULL DEFAULT 0 COMMENT 'Soft delete flag for messages',
  `deleted_at` datetime DEFAULT NULL COMMENT 'When message was deleted'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `conversation_id`, `sender_id`, `body`, `type`, `status`, `created_at`, `is_deleted`, `deleted_at`) VALUES
(20, 5, 1, 'wew', 'text', 'read', '2025-09-28 04:31:41', 0, NULL),
(21, 5, 2, 'dsadw', 'text', 'sent', '2025-09-28 04:43:42', 0, NULL),
(22, 5, 1, 'wewew', 'text', 'read', '2025-09-28 05:37:21', 0, NULL),
(23, 5, 1, 'ccdsadw', 'text', 'read', '2025-09-28 05:37:28', 0, NULL),
(24, 5, 1, 'ccdsadw', 'text', 'read', '2025-09-28 05:37:30', 0, NULL),
(25, 5, 1, '📎 iriga_correction_form.pdf', 'file', 'read', '2025-09-28 05:56:17', 0, NULL),
(26, 5, 2, 'wewewew', 'text', 'sent', '2025-09-29 01:45:36', 0, NULL),
(27, 5, 2, 'wwww', 'text', 'sent', '2025-09-29 01:51:30', 0, NULL),
(28, 5, 1, 'dsadw', 'text', 'read', '2025-09-29 02:20:07', 0, NULL),
(29, 6, 1, 'dsadw', 'text', 'sent', '2025-09-29 02:46:00', 0, NULL),
(30, 5, 2, 'New test message from assessor', 'text', 'read', '2025-09-29 03:14:07', 0, NULL),
(31, 5, 2, 'dsadwdsa', 'text', 'read', '2025-09-29 03:20:12', 0, NULL),
(32, 5, 2, 'dsadw', 'text', 'read', '2025-09-29 04:27:01', 0, NULL),
(33, 5, 2, 'dsadw', 'text', 'read', '2025-09-29 04:28:41', 0, NULL),
(34, 5, 2, '32132132', 'text', 'read', '2025-09-29 04:28:44', 0, NULL),
(35, 5, 2, '📎 correction_form.pdf', 'file', 'read', '2025-09-29 04:30:57', 0, NULL),
(36, 5, 2, 'dwww', 'text', 'read', '2025-10-11 14:29:05', 0, NULL),
(37, 5, 1, 'ok', 'text', 'read', '2025-10-11 14:30:27', 0, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `message_attachments`
--

CREATE TABLE `message_attachments` (
  `id` int(11) UNSIGNED NOT NULL,
  `message_id` int(11) UNSIGNED NOT NULL,
  `url` varchar(500) NOT NULL,
  `storage_path` varchar(500) NOT NULL,
  `mime` varchar(100) NOT NULL,
  `size` int(11) UNSIGNED NOT NULL,
  `original_name` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `message_attachments`
--

INSERT INTO `message_attachments` (`id`, `message_id`, `url`, `storage_path`, `mime`, `size`, `original_name`, `created_at`) VALUES
(3, 25, 'http://localhost/iassess/uploads/chat/5/1759010177_910e200321c61a96a0be.pdf', 'public/uploads/chat/5/1759010177_910e200321c61a96a0be.pdf', 'application/pdf', 467688, 'iriga_correction_form.pdf', '2025-09-28 05:56:17'),
(4, 35, 'http://localhost/iassess/uploads/chat/5/1759091457_6c9d2bdc48e20bfb3a40.pdf', 'public/uploads/chat/5/1759091457_6c9d2bdc48e20bfb3a40.pdf', 'application/pdf', 564752, 'correction_form.pdf', '2025-09-29 04:30:57');

-- --------------------------------------------------------

--
-- Table structure for table `message_read_receipts`
--

CREATE TABLE `message_read_receipts` (
  `id` int(11) NOT NULL,
  `message_id` int(11) UNSIGNED NOT NULL,
  `user_id` int(11) NOT NULL,
  `read_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `message_read_receipts`
--

INSERT INTO `message_read_receipts` (`id`, `message_id`, `user_id`, `read_at`) VALUES
(245, 21, 1, '2025-09-29 03:13:36'),
(246, 26, 1, '2025-09-29 03:13:54'),
(247, 27, 1, '2025-09-29 03:13:54'),
(248, 30, 1, '2025-09-29 03:19:41'),
(249, 20, 2, '2025-09-29 03:19:59'),
(250, 22, 2, '2025-09-29 03:19:59'),
(251, 23, 2, '2025-09-29 03:19:59'),
(252, 24, 2, '2025-09-29 03:19:59'),
(253, 25, 2, '2025-09-29 03:19:59'),
(254, 28, 2, '2025-09-29 03:19:59'),
(255, 31, 1, '2025-09-29 03:20:24'),
(256, 32, 1, '2025-09-29 04:28:34'),
(257, 33, 1, '2025-09-29 04:28:52'),
(258, 34, 1, '2025-09-29 04:28:52'),
(259, 35, 1, '2025-09-29 04:38:52'),
(260, 36, 1, '2025-10-11 14:30:07'),
(261, 37, 2, '2025-10-11 14:30:37');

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
(72, 1, '', 'Appointment Confirmed', 'An assessor has confirmed  on Sep 24, 2025 at 10:00 AM for \'dsad\'.', 53, 'appointment', 'normal', 1, 0, '2025-09-23 22:15:46', NULL, NULL, '2025-09-23 22:15:37', '2025-09-23 14:15:46'),
(74, 1, '', 'Appointment Completed', 'An assessor has completed  on Sep 24, 2025 at 09:00 AM for \'dsadw\'.', 52, 'appointment', 'normal', 1, 0, '2025-09-24 00:36:57', NULL, NULL, '2025-09-23 22:21:21', '2025-09-23 16:36:57'),
(77, 1, 'transaction_update', 'Transaction Status Updated', 'Your transaction TXN20250905134921 is being processed. You can view the details in your transaction history.', 187, 'transaction', 'normal', 1, 0, '2025-09-23 23:27:51', NULL, NULL, '2025-09-23 22:29:46', '2025-09-23 15:27:51'),
(79, 1, 'transaction_update', 'Transaction Status Updated', 'Your transaction TXN20250904190137 is being processed. You can view the details in your transaction history.', 182, 'transaction', 'normal', 1, 0, '2025-09-24 00:51:27', NULL, NULL, '2025-09-23 23:40:42', '2025-09-23 16:51:27'),
(80, 1, 'transaction_update', 'Transaction Status Updated', 'Your transaction TXN20250904190137 has been completed. You can view the details in your transaction history.', 182, 'transaction', 'normal', 1, 0, '2025-09-24 00:36:36', NULL, NULL, '2025-09-23 23:40:55', '2025-09-23 16:36:36'),
(81, 1, 'transaction_update', 'Transaction Status Updated', 'Your transaction TXN20250905134921 is being processed. You can view the details in your transaction history.', 187, 'transaction', 'normal', 1, 0, '2025-10-11 14:29:52', NULL, NULL, '2025-09-26 12:51:27', '2025-10-11 06:29:52'),
(82, 1, 'transaction_update', 'Transaction Status Updated', 'Your transaction TXN20250904190137 is being processed. You can view the details in your transaction history.', 182, 'transaction', 'normal', 1, 0, '2025-10-17 10:27:08', NULL, NULL, '2025-10-16 17:08:20', '2025-10-17 02:27:08'),
(83, 1, 'transaction_update', 'Transaction Status Updated', 'Your transaction TXN20250905134921 has been completed. You can view the details in your transaction history.', 187, 'transaction', 'normal', 1, 0, '2025-10-17 10:27:08', NULL, NULL, '2025-10-16 17:32:05', '2025-10-17 02:27:08'),
(84, 1, 'transaction_update', 'Transaction Status Updated', 'Your transaction TXN20250904190137 has been completed. You can view the details in your transaction history.', 182, 'transaction', 'normal', 1, 0, '2025-10-17 10:27:08', NULL, NULL, '2025-10-16 17:40:33', '2025-10-17 02:27:08'),
(85, 1, 'transaction_update', 'Transaction Status Updated', 'Your transaction TXN20250904183021 has been completed. You can view the details in your transaction history.', 178, 'transaction', 'normal', 1, 0, '2025-10-17 10:27:08', NULL, NULL, '2025-10-16 17:48:31', '2025-10-17 02:27:08'),
(86, 1, 'transaction_update', 'Transaction Status Updated', 'Your transaction TXN20250904182624 is being processed. You can view the details in your transaction history.', 175, 'transaction', 'normal', 1, 0, '2025-10-17 10:27:08', NULL, NULL, '2025-10-16 18:06:00', '2025-10-17 02:27:08'),
(87, 1, 'transaction_update', 'Transaction Status Updated', 'Your transaction TXN20250904182624 has been rejected. You can view the details in your transaction history.', 175, 'transaction', 'high', 1, 0, '2025-10-17 10:27:08', NULL, NULL, '2025-10-16 18:28:05', '2025-10-17 02:27:08');

-- --------------------------------------------------------

--
-- Table structure for table `parcels`
--

CREATE TABLE `parcels` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pin` varchar(50) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `property_id` int(11) DEFAULT NULL,
  `barangay` varchar(100) DEFAULT NULL,
  `lot_number` varchar(50) DEFAULT NULL,
  `block_number` varchar(50) DEFAULT NULL,
  `survey_number` varchar(100) DEFAULT NULL,
  `title_number` varchar(100) DEFAULT NULL,
  `geometry` polygon NOT NULL,
  `coordinates` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL COMMENT 'Polygon coordinates in JSON format' CHECK (json_valid(`coordinates`)),
  `bearing_distance_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL COMMENT 'Survey bearing and distance data' CHECK (json_valid(`bearing_distance_data`)),
  `area_sqm` decimal(18,2) NOT NULL,
  `perimeter_m` decimal(18,2) DEFAULT NULL,
  `land_use` varchar(50) NOT NULL,
  `zoning_classification` varchar(100) DEFAULT NULL,
  `property_type` enum('residential','commercial','industrial','agricultural','institutional','recreational','other') NOT NULL,
  `market_value` decimal(18,2) NOT NULL DEFAULT 0.00,
  `assessed_value` decimal(18,2) NOT NULL DEFAULT 0.00,
  `assessment_level` decimal(5,2) NOT NULL DEFAULT 0.00,
  `tax_amount` decimal(18,2) NOT NULL DEFAULT 0.00,
  `payment_status` enum('paid','unpaid','partial','delinquent') DEFAULT 'unpaid',
  `last_payment_date` date DEFAULT NULL,
  `years_unpaid` smallint(6) DEFAULT NULL,
  `delinquent_amount` decimal(18,2) DEFAULT NULL,
  `street_address` varchar(255) DEFAULT NULL,
  `year_constructed` smallint(6) DEFAULT NULL,
  `building_area_sqm` decimal(18,2) DEFAULT NULL,
  `no_of_floors` smallint(6) DEFAULT NULL,
  `documents` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`documents`)),
  `remarks` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive','disputed','consolidated','subdivided') NOT NULL DEFAULT 'active',
  `assignment_status` enum('unassigned','assigned','pending_verification') DEFAULT 'unassigned',
  `mapped_by` int(11) DEFAULT NULL,
  `verified_by` int(11) DEFAULT NULL,
  `created_by_user_id` int(11) DEFAULT NULL COMMENT 'User who created this parcel',
  `verified_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `property_images` int(11) DEFAULT NULL COMMENT 'Reference to property_images table'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `parcels`
--

INSERT INTO `parcels` (`id`, `pin`, `user_id`, `property_id`, `barangay`, `lot_number`, `block_number`, `survey_number`, `title_number`, `geometry`, `coordinates`, `bearing_distance_data`, `area_sqm`, `perimeter_m`, `land_use`, `zoning_classification`, `property_type`, `market_value`, `assessed_value`, `assessment_level`, `tax_amount`, `payment_status`, `last_payment_date`, `years_unpaid`, `delinquent_amount`, `street_address`, `year_constructed`, `building_area_sqm`, `no_of_floors`, `documents`, `remarks`, `status`, `assignment_status`, `mapped_by`, `verified_by`, `created_by_user_id`, `verified_at`, `created_at`, `updated_at`, `property_images`) VALUES
(44, 'IRG-2025-4457', 1, 45, 'SAN ANDRES', '33', '22', NULL, 'tct-92234', 0x0000000001030000000100000005000000c93d5dddb1da5e40b8cb7edde9d62a400470b378b1da5e40c6f8307bd9d62a40791edc9db5da5e4077a22424d2d62a4085984baab6da5e4079ac1919e4d62a40c93d5dddb1da5e40b8cb7edde9d62a40, NULL, NULL, 456.85, NULL, '44', NULL, 'residential', 223.00, 33423.00, 0.00, 0.00, 'unpaid', NULL, NULL, NULL, 'wdsa, dd', NULL, NULL, NULL, NULL, NULL, 'active', 'unassigned', NULL, NULL, 2, NULL, NULL, NULL, NULL),
(45, 'IRG-2025-9600', 4, 46, 'SAN FRANCI', '33', '44', NULL, 'tct-97745511', 0x000000000103000000010000000500000085984baab6da5e4079ac1919e4d62a40791edc9db5da5e4077a22424d2d62a405a83f755b9da5e4044fd2e6ccdd62a4053927538bada5e40ff5a5eb9ded62a4085984baab6da5e4079ac1919e4d62a40, NULL, NULL, 386.61, NULL, 'ss', NULL, 'agricultural', 3323.00, 232.00, 0.00, 0.00, 'unpaid', NULL, NULL, NULL, 'sadsa, 32', NULL, NULL, NULL, NULL, NULL, 'active', 'unassigned', NULL, NULL, 2, NULL, NULL, NULL, NULL),
(46, '046-20-001-01-829', 1, 45, NULL, '123', '666', NULL, 'TCT-977455223', 0x0000000001030000000100000005000000fcdf1115aada5e407c4276dec6d62a40f165a208a9da5e403849f3c7b4d62a403db5faeaaada5e4044c362d4b5d62a403d9b559fabda5e40f7764b72c0d62a40fcdf1115aada5e407c4276dec6d62a40, NULL, NULL, 151.32, NULL, '442', NULL, 'agricultural', 0.00, 0.00, 0.00, 0.00, 'unpaid', NULL, NULL, NULL, 'wdsa, dd', NULL, NULL, NULL, NULL, NULL, 'active', 'unassigned', NULL, NULL, 2, NULL, NULL, NULL, NULL),
(47, '046-20-001-01-0032325', 1, 44, NULL, '3213', '4', NULL, '232', 0x0000000001030000000100000005000000999f1b9ab2da5e40f793313eccd62a40649291b3b0da5e4077853e58c6d62a408df161f6b2da5e403866d993c0d62a40cee0ef17b3da5e40b5a4a31cccd62a40999f1b9ab2da5e40f793313eccd62a40, NULL, NULL, 84.41, NULL, '323', NULL, 'residential', 0.00, 0.00, 0.00, 0.00, 'unpaid', NULL, NULL, NULL, 'dsadsaw, dsa', NULL, NULL, NULL, NULL, NULL, 'active', 'unassigned', NULL, NULL, 2, NULL, NULL, NULL, NULL),
(48, '046-20-001-01-170', 1, 43, NULL, '2321', '7', NULL, '323', 0x0000000001030000000100000006000000d369dd06b5da5e40a73d25e7c4d62a409e5c5320b3da5e407d08aa46afd62a401a3048fab4da5e407a1b9b1da9d62a40a2630795b8da5e40b66ad784b4d62a402a1900aab8da5e40ebfcdb65bfd62a40d369dd06b5da5e40a73d25e7c4d62a40, NULL, NULL, 535.14, NULL, '323', NULL, 'industrial', 0.00, 0.00, 0.00, 0.00, 'unpaid', NULL, NULL, NULL, '321321, 32', NULL, NULL, NULL, NULL, NULL, 'active', 'unassigned', NULL, NULL, 2, NULL, NULL, NULL, NULL),
(49, '046-20-001-01-499', 1, 42, NULL, 'dar', '4', NULL, 'tct-977455', 0x0000000001030000000100000006000000199128b4acda5e40a4a7c821e2d62a40cc0d863aacda5e407c5f5caad2d62a40ffe6c589afda5e4032c687d9cbd62a40170fef39b0da5e40e6797077d6d62a406b8313d1afda5e40414aecdaded62a40199128b4acda5e40a4a7c821e2d62a40, NULL, NULL, 348.16, NULL, 'dsadsa', NULL, 'residential', 0.00, 0.00, 0.00, 0.00, 'unpaid', NULL, NULL, NULL, 'iriga rd, san josedsa', NULL, NULL, NULL, NULL, NULL, 'active', 'unassigned', NULL, NULL, 2, NULL, NULL, NULL, NULL),
(50, '046-20-001-01-417', 1, 39, NULL, '34343', '434', NULL, '432432', 0x0000000001030000000100000005000000e5d18db0a8da5e40ff774485ead62a40800c1d3ba8da5e40992d5915e1d62a40618bdd3eabda5e4032005471e3d62a4055f7c8e6aada5e407c992842ead62a40e5d18db0a8da5e40ff774485ead62a40, NULL, NULL, 118.09, NULL, '43', NULL, '', 0.00, 0.00, 0.00, 0.00, 'unpaid', NULL, NULL, NULL, 'dsad, sadsa', NULL, NULL, NULL, NULL, NULL, 'active', 'unassigned', NULL, NULL, 2, NULL, NULL, NULL, NULL);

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
  `notes` text DEFAULT NULL,
  `geometry` polygon DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `status` enum('active','pending','under_review','disputed','inactive') NOT NULL DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `properties`
--

INSERT INTO `properties` (`id`, `user_id`, `tax_declaration_no`, `title_number`, `property_type`, `property_classification`, `unit_no`, `lot_no`, `block_no`, `street`, `barangay`, `city_municipality`, `province`, `zip_code`, `full_address`, `land_area`, `floor_area`, `notes`, `geometry`, `created_at`, `updated_at`, `status`) VALUES
(34, 1, '3213', '21321', 'institutional', '3213', '323', '232', '323', '32132', '1321321', '32132', '321321', '132', 'Unit 323, Block 323, Lot 232, 32132, Brgy. 1321321, 32132, 321321, 132', 321321.00, 3213.00, '', 0x, '2025-07-30 21:58:24', '2025-08-13 13:51:22', 'pending'),
(35, 1, 'dsadsadsadsadsa', 'dsadsadsa', 'commercial', 'sadsadsa', 'dsadsa', 'dsad', 'dsadw', 'dsad', 'sadsa', 'ds', 'dsadsa', 'dsadsa', 'Unit dsadsa, Block dsadw, Lot dsad, dsad, Brgy. sadsa, ds, dsadsa, dsadsa', 23.00, 32.00, '32323', 0x, '2025-08-02 20:33:22', '2025-08-02 12:33:22', 'pending'),
(36, 1, 'dsad', 'wd', 'industrial', 'sad', 'dsadw', 'dwds', 'dsa', 'adsa', 'dsadw', 'dsadw', 'dsa', 'dw', 'Unit dsadw, Block dsa, Lot dwds, adsa, Brgy. dsadw, dsadw, dsa, dw', 32.00, 32.00, 'dsadwdsa', 0x, '2025-08-06 13:45:32', '2025-08-06 05:45:32', 'pending'),
(38, 1, 'dsadsa', 'dsa', 'agricultural', 'dsadsa', 'dsad', 'sadsa', 'dsa', 'sadsa', 'dsd', 'dsa', 'dsad', '232', 'Unit dsad, Block dsa, Lot sadsa, sadsa, Brgy. dsd, dsa, dsad, 232', 3232.00, 3232.00, 'dsadsa', 0x, '2025-08-21 13:01:08', '2025-08-21 05:01:08', 'pending'),
(39, 1, 'dsa', 'dsa', 'agricultural', 'dsad', 'dsa', 'dsa', 'dsadsa', 'dsad', 'sadsa', 'dsa', 'dsad', 'sadsa', 'Unit dsa, Block dsadsa, Lot dsa, dsad, Brgy. sadsa, dsa, dsad, sadsa', 32.00, 232.00, '323231232132', 0x, '2025-08-21 21:44:47', '2025-08-21 13:44:47', 'pending'),
(42, 1, 'TD-2202-223', 'TCT-267885', 'residential', 'single family residence', '26', '4404', 'unknown', 'iriga rd', 'san jose', 'nabua', 'camarines sur', '4434', 'Unit 26, Block unknown, Lot 4404, iriga rd, Brgy. san jose, nabua, camarines sur, 4434', 44.00, 22.00, 'my property is not for sale', 0x, '2025-08-24 01:48:40', '2025-08-23 17:48:40', 'pending'),
(43, 1, 'dcad2edsa', '312', 'residential', '3213', '32132', '321', '321', '321321', '32', 'adw', 'dsadw', '4444', 'Unit 32132, Block 321, Lot 321, 321321, Brgy. 32, adw, dsadw, 4444', 244.00, 1123.00, '', 0x, '2025-08-27 05:07:27', '2025-08-26 21:07:27', 'pending'),
(44, 1, 'td02323213', 'dsadw', 'agricultural', 'dsa', 'ds', 'dsa', 'dsa', 'dsadsaw', 'dsa', 'dwd', 'dsadw', '323', 'Unit ds, Block dsa, Lot dsa, dsadsaw, Brgy. dsa, dwd, dsadw, 323', 123213.00, 3213.00, 'dadw', 0x, '2025-08-28 19:12:22', '2025-08-28 11:12:22', 'pending'),
(45, 1, 'dsaddwdads', 'sadwdwadsa', 'agricultural', 'dsa', 'dsad', 'd', 'sadw', 'wdsa', 'dd', 'dcs', 'adw', 'ds', 'Unit dsad, Block sadw, Lot d, wdsa, Brgy. dd, dcs, adw, ds', 323.00, 0.00, 'dsadw', 0x, '2025-08-29 02:29:04', '2025-08-28 18:29:04', 'pending'),
(46, 4, 'TD-daniel-cruz', 'TCT-test', 'commercial', 'dsad', '32132', 'sadsa', 'sadsa', 'sadsa', '32', 'dwd', 'dsadw', '4434', 'Unit 32132, Block sadsa, Lot sadsa, sadsa, Brgy. 32, dwd, dsadw, 4434', 100.00, 18.00, 'i dont know', NULL, '2025-10-09 19:40:35', '2025-10-09 11:40:35', 'pending');

-- --------------------------------------------------------

--
-- Table structure for table `property_images`
--

CREATE TABLE `property_images` (
  `id` int(11) NOT NULL,
  `property_id` int(11) NOT NULL,
  `image_filename` varchar(255) NOT NULL,
  `original_filename` varchar(255) NOT NULL,
  `image_path` varchar(500) NOT NULL,
  `image_category` enum('exterior','interior','documents','aerial','other') DEFAULT 'other',
  `image_order` int(2) DEFAULT 0 COMMENT 'Order for display (0-9 for max 10 images)',
  `file_size` int(11) DEFAULT NULL COMMENT 'File size in bytes',
  `image_dimensions` varchar(50) DEFAULT NULL COMMENT 'Width x Height format',
  `is_approved` tinyint(1) DEFAULT 0 COMMENT 'Approved by assessor',
  `approved_by` int(11) DEFAULT NULL COMMENT 'User ID of assessor who approved',
  `approved_at` datetime DEFAULT NULL,
  `rejection_reason` text DEFAULT NULL COMMENT 'Reason if image was rejected',
  `uploaded_by` int(11) NOT NULL COMMENT 'User ID who uploaded the image',
  `created_at` datetime DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `property_images`
--

INSERT INTO `property_images` (`id`, `property_id`, `image_filename`, `original_filename`, `image_path`, `image_category`, `image_order`, `file_size`, `image_dimensions`, `is_approved`, `approved_by`, `approved_at`, `rejection_reason`, `uploaded_by`, `created_at`, `updated_at`) VALUES
(10, 45, '1760076399_51266291220bc2754905.png', 'ERD.png', 'uploads/properties/45/1760076399_51266291220bc2754905.png', 'exterior', 0, 144688, NULL, 0, NULL, NULL, NULL, 1, '2025-10-10 14:06:39', '2025-10-10 06:06:39'),
(11, 45, '1760079274_bd9ec7816b55bbf5228e.png', 'ERD.png', 'uploads/properties/45/1760079274_bd9ec7816b55bbf5228e.png', 'exterior', 0, 144688, NULL, 0, NULL, NULL, NULL, 1, '2025-10-10 14:54:34', '2025-10-10 06:54:34'),
(12, 45, '1760614249_6247f3c7.png', 'Picture4.png', 'uploads/properties/45/1760614249_6247f3c7.png', 'documents', 4, 183645, '723x1688', 0, NULL, NULL, NULL, 2, '2025-10-16 19:30:49', '2025-10-16 11:30:49'),
(18, 46, '1760619364_9e598b8c.png', 'assessor 3.drawio.png', 'uploads/properties/46/1760619364_9e598b8c.png', 'documents', 5, 643825, '704x1831', 1, 2, '2025-10-16 20:56:50', NULL, 2, '2025-10-16 20:56:04', '2025-10-16 12:56:50'),
(20, 46, '1760619365_d0e79aaf.png', 'assessor tax map.drawio.png', 'uploads/properties/46/1760619365_d0e79aaf.png', 'documents', 7, 579845, '690x1772', 0, NULL, NULL, NULL, 2, '2025-10-16 20:56:05', '2025-10-16 12:56:05'),
(21, 46, '1760619365_3a322b0d.png', 'data flow diagram.png', 'uploads/properties/46/1760619365_3a322b0d.png', 'documents', 8, 189053, '1106x1381', 0, NULL, NULL, NULL, 2, '2025-10-16 20:56:05', '2025-10-16 12:56:05'),
(23, 44, '1760677476_575caa40.jpg', 'assessor all flowchart.jpg', 'uploads/properties/44/1760677476_575caa40.jpg', 'exterior', 4, 447337, '3911x1405', 0, NULL, NULL, NULL, 2, '2025-10-17 13:04:36', '2025-10-17 05:04:36');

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
  `remarks` varchar(250) DEFAULT NULL,
  `status` varchar(50) DEFAULT 'pending',
  `priority` enum('low','normal','high','urgent') DEFAULT 'normal',
  `assigned_to` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `processed_at` datetime DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `cancellation_reason` text DEFAULT NULL COMMENT 'Reason for transaction cancellation',
  `cancelled_at` datetime DEFAULT NULL COMMENT 'Timestamp when transaction was cancelled'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`id`, `user_id`, `transaction_code`, `transaction_type`, `sub_transaction`, `owner_name`, `tax_declaration_nos`, `title_number`, `unit_no`, `lot_no`, `block_no`, `street`, `location`, `barangay`, `cert_types`, `cert_copies`, `traceback_year`, `names_to_search`, `requestor_name`, `requestor_address`, `contact_number`, `email_address`, `purpose`, `requirements`, `remarks`, `status`, `priority`, `assigned_to`, `created_at`, `processed_at`, `updated_at`, `ip_address`, `user_agent`, `cancellation_reason`, `cancelled_at`) VALUES
(170, 1, 'TXN20250904143818', 'Certification', 'CERTIFIED TRUE COPY OF TAX DECLARATION (1 copy - ₱50)', 'dsad', 'dsa', 'dsad', 'adsa', 'sads', 'dsa', 'dsa', 'dsa', 'SAN FRANCISCO', '', '', '', NULL, 'darryl john reyes', 'wdsadw', '09951311038', 'dareyes@my.cspc.edu.ph', 'dsadw', 'Standard requirements as per service type', NULL, 'pending', 'normal', 18, '2025-09-04 14:38:18', NULL, '2025-09-04 06:38:18', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', NULL, NULL),
(171, 1, 'TXN20250904181748', 'Assessment', 'Consolidation', 'darryl john', 'F3321ds D2', 'dsadw', 'dsad', 'wdsa', 'dsadw', 'dsa', 'dsadw', 'SAN ANTONIO', NULL, NULL, NULL, NULL, 'darryl john reyes', 'dsadwdsadw', '09951311038', 'dareyes@my.cspc.edu.ph', 'dsadw', 'Standard requirements as per service type', NULL, 'pending', 'normal', 10, '2025-09-04 18:17:48', NULL, '2025-09-04 10:17:48', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', NULL, NULL),
(172, 1, 'TXN20250904181840', 'Assessment', 'New Declaration (Machineries)', 'darryl john reeyes', 'dsadw', ' dsadw', 'dsadsad', 'sd', 'adsa', 'dsadsadsadsads', 'dsad', 'SAGRADA', NULL, NULL, NULL, NULL, 'darryl john reyes', 'dsadsadsa', '09951311038', 'dareyes@my.cspc.edu.ph', 'dwadsdw', 'Standard requirements as per service type', NULL, 'pending', 'normal', 3, '2025-09-04 18:18:40', NULL, '2025-09-04 10:18:40', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', NULL, NULL),
(173, 1, 'TXN20250904181958', 'Assessment', 'New Declaration (Machineries)', 'darryl john reyes', 'dsadwd', 'dsadw', 'dsa', 'dw', 'dsadw', 'dsadw', 'dsadw', 'SAN ANDRES', NULL, NULL, NULL, NULL, 'darryl john reyes', 'dsadwdsa', '09951311038', 'dareyes@my.cspc.edu.ph', 'dsadw', 'Standard requirements as per service type', NULL, 'pending', 'normal', 7, '2025-09-04 18:19:58', NULL, '2025-09-04 10:19:58', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', NULL, NULL),
(174, 1, 'TXN20250904182212', 'Assessment', 'Consolidation', 'darryl john ree', 'dsadw', 'sadw', 'dsadw', 'dsad', 'dsad', 'wdsad', 'wdsa', 'SAN AGUSTIN', NULL, NULL, NULL, NULL, 'darryl john reyes', 'dsadwdsadw', '09951311038', 'dareyes@my.cspc.edu.ph', 'dsadwdsadw', 'Standard requirements as per service type', NULL, 'pending', 'normal', 2, '2025-09-04 18:22:12', NULL, '2025-09-04 10:22:12', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', NULL, NULL),
(175, 1, 'TXN20250904182624', 'Assessment', 'New Declaration (Machineries)', 'darryl john', '', 'dsadw', 'dsadw', '', 'dsadw', 'dsad', 'wa', 'SALVACION', NULL, NULL, NULL, NULL, 'darryl john reyes', 'dsadwdsadw', '09951311038', 'dareyes@my.cspc.edu.ph', 'dsadwdsadw', 'Standard requirements as per service type', 'Rejected: 111', 'rejected', 'normal', 2, '2025-09-04 18:26:24', NULL, '2025-10-16 10:28:05', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', NULL, NULL),
(176, 1, 'TXN20250904183012', 'Assessment', 'Transfer of Ownership', 'dsadw', 'dwd', 'dsadw', 'dsadsa', 'dsadsad', 'dsa', 'dsad', 'sads', 'SALVACION', NULL, NULL, NULL, NULL, 'darryl john reyes', 'dsadwdsad', '09951311038', 'dareyes@my.cspc.edu.ph', 'dsadw', 'Standard requirements as per service type', 'Transaction completed by assessor', 'completed', 'normal', 2, '2025-09-04 18:30:12', NULL, '2025-09-22 08:05:02', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', NULL, NULL),
(177, 1, 'TXN20250904183018', 'Assessment', 'Transfer of Ownership', 'dsadw', 'dwd', 'dsadw', 'dsadsa', 'dsadsad', 'dsa', 'dsad', 'sads', 'SALVACION', NULL, NULL, NULL, NULL, 'darryl john reyes', 'dsadwdsad', '09951311038', 'dareyes@my.cspc.edu.ph', 'dsadw', 'Standard requirements as per service type', 'Transaction completed by assessor', 'completed', 'normal', 2, '2025-09-04 18:30:18', NULL, '2025-10-16 10:05:53', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', NULL, NULL),
(178, 1, 'TXN20250904183021', 'Assessment', 'Transfer of Ownership', 'dsadw', 'dwd', 'dsadw', 'dsadsa', 'dsadsad', 'dsa', 'dsad', 'sads', 'SALVACION', NULL, NULL, NULL, NULL, 'darryl john reyes', 'dsadwdsad', '09951311038', 'dareyes@my.cspc.edu.ph', 'dsadw', 'Standard requirements as per service type', 'Transaction completed by assessor', 'completed', 'normal', 2, '2025-09-04 18:30:21', NULL, '2025-10-16 09:48:31', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', NULL, NULL),
(179, 1, 'TXN20250904183444', 'Certification', 'CERTIFIED TRUE COPY OF TAX DECLARATION (1 copy - ₱50)', 'sadw', 'dsad', 'dsa', 'dsadsa', 'dsadsa', 'dsad', 'dsa', 'dsads', 'SAN ANDRES', '', '', '', NULL, 'darryl john reyes', 'dsadw', '09951311038', 'dareyes@my.cspc.edu.ph', 'dsadw', 'Standard requirements as per service type', NULL, 'pending', 'normal', 18, '2025-09-04 18:34:44', NULL, '2025-09-04 10:34:44', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', NULL, NULL),
(180, 1, 'TXN20250904183656', 'Certification', 'CERTIFICATE OF NO IMPROVEMENT (Vacant Lot) (1 copy - ₱50)', 'dsadw', 'dsadw', 'dsadw', 'dsadw', 'dsa', 'wadsadw', 'dsad', 'dsadw', 'PERPETUAL HELP', '', '', '', NULL, 'darryl john reyes', 'dsadw', '09951311038', 'dareyes@my.cspc.edu.ph', 'dsadw', 'Standard requirements as per service type', NULL, 'pending', 'normal', 18, '2025-09-04 18:36:56', NULL, '2025-09-04 10:36:56', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', NULL, NULL),
(181, 1, 'TXN20250904183937', 'Certification', 'CERTIFIED TRUE COPY OF TAX DECLARATION (1 copy - ₱50)', 'dsadw', 'dsadawd', 'dsadw', 'dsads', 'adsad', 'sads', 'adsadwdsadsa', 'dsadsadsa', 'DEL ROSARIO', '', '', '', NULL, 'darryl john reyes', 'dsadw', '09951311038', 'dareyes@my.cspc.edu.ph', 'dsadsadsa', 'Standard requirements as per service type', NULL, 'pending', 'normal', 18, '2025-09-04 18:39:37', NULL, '2025-09-04 10:39:37', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', NULL, NULL),
(182, 1, 'TXN20250904190137', 'Certification', 'CERTIFIED TRUE COPY OF TAX DECLARATION (1 copy - ₱50)', 'adsadsads', '', 'dsads', 'dsa', 'dsa', 'dsads', 'adsa', 'ddsadsadsa', 'DEL ROSARIO', '', '', '', NULL, 'darryl john reyes', 'dsadsa', '09951311038', 'dareyes@my.cspc.edu.ph', 'dsadsa', 'Standard requirements as per service type', 'Transaction completed by assessor', 'completed', 'normal', 2, '2025-09-04 19:01:37', NULL, '2025-10-16 09:40:33', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', NULL, NULL),
(183, 1, 'TXN20250904193639', 'Certification', 'CERTIFICATE OF NO IMPROVEMENT (Vacant Lot) (1 copy - ₱50)', 'dsadsadsa', 'dsadw', 'dsadw', 'dsadw', 'dsad', 'sads', 'dsadsa', 'dsads', 'SAN ANTONIO', '', '', '', NULL, 'darryl john reyes', 'dsadw', '09951311038', 'dareyes@my.cspc.edu.ph', 'dsadw', 'Standard requirements as per service type', NULL, 'pending', 'normal', 18, '2025-09-04 19:36:39', NULL, '2025-09-04 11:36:39', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', NULL, NULL),
(184, 1, 'TXN20250904224424', 'Assessment', 'Transfer of Ownership', 'dsadw', 'dsadw', 'dsadw', 'dsa', 'dwdsad', 'sad', 'sadsa', 'dsad', 'SAN AGUSTIN', NULL, NULL, NULL, NULL, 'darryl john reyes', 'dsadwdsadw', '09951311038', 'dareyes@my.cspc.edu.ph', 'dsadw', 'Standard requirements as per service type', 'Transaction completed by assessor', 'completed', 'normal', 2, '2025-09-04 22:44:24', NULL, '2025-09-22 09:12:41', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', NULL, NULL),
(185, 1, 'TXN20250905014700', 'Assessment', 'New Declaration (House/Building)', 'dsadw', 'dsad', 'dsadw', 'dsad', 'wdsadsa', 'dsad', 'sadsa', 'dsa', 'SAN FRANCISCO', NULL, NULL, NULL, NULL, 'darryl john reyes', 'dsadwdsa', '09951311038', 'dareyes@my.cspc.edu.ph', 'dsadsa', 'Standard requirements as per service type', NULL, 'pending', 'normal', 12, '2025-09-05 01:47:00', NULL, '2025-09-04 17:47:00', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', NULL, NULL),
(186, 1, 'TXN20250905030812', 'Assessment', 'Others: Correction', 'dsad', 'dsadw', 'dsadw', 'dsad', 'sadsa', 'dsa', 'dsadsa', 'dsadw', 'SAN JOSE', NULL, NULL, NULL, NULL, 'darryl john reyes', 'sadw', '09951311038', 'dareyes@my.cspc.edu.ph', 'dsadw', 'Standard requirements as per service type', NULL, 'pending', 'normal', 7, '2025-09-05 03:08:12', NULL, '2025-09-04 19:08:12', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', NULL, NULL),
(187, 1, 'TXN20250905134921', 'Assessment', 'Re-Assessment', 'yawa', 'dsadw', 'dsadw', 'dsa', 'dsa', 'dsa', 'dsa', 'dsa', 'SAN ANTONIO', NULL, NULL, NULL, NULL, 'darryl john reyes', 'dsadwdsadw', '09951311038', 'dareyes@my.cspc.edu.ph', 'dsadw', 'Standard requirements as per service type', 'Transaction completed by assessor', 'completed', 'normal', 2, '2025-09-05 13:49:21', NULL, '2025-10-16 09:32:05', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', NULL, NULL),
(188, NULL, 'TXN-2025-000001', 'property_assessment', 'initial', NULL, 'td02323213', 'dsadw', NULL, NULL, NULL, 'dsadsaw', NULL, 'dsa', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Property Assessment - initial', NULL, 'Transaction marked as processing', 'processing', 'normal', 2, '2025-09-23 22:19:56', NULL, '2025-09-23 14:29:43', NULL, NULL, NULL, NULL);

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
  `alt_phone` varchar(20) DEFAULT NULL,
  `address_line1` varchar(255) DEFAULT NULL,
  `address_line2` varchar(255) DEFAULT NULL,
  `barangay` varchar(100) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `province` varchar(100) DEFAULT NULL,
  `zip_code` varchar(10) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `reset_token` varchar(255) DEFAULT NULL,
  `reset_token_expires` datetime DEFAULT NULL,
  `role` enum('owner','assessor','admin') NOT NULL,
  `department` enum('Assessment & Appraisal Division - Land','Assessment & Appraisal Division - Building','Assessment & Appraisal Division - Machinery','Appraisal & Assessment Division Land','Appraisal & Assessment Div.- Building','Property Transfer Services','Tax Declaration Services','Records & Documentation','Frontliners of the Office','Cash Receipt Division','General Administration','IT Support','Legal Affairs') DEFAULT NULL,
  `position` enum('City Assessor','Assistant City Assessor','LAOO IV (REA)','LAOO IV','LAOO III','LAOO I','Assessment Clerk I','Draftsman I','Draftsman II','Administrative Aide VI','Administrative Aide IV','Administrative Aide III','Administrative Aide I','Engineering Assistant','Licensing Officer II','Frontliner','Staff') DEFAULT NULL,
  `status` enum('active','inactive','suspended','retired') DEFAULT 'active',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `language` enum('en','tl','es') DEFAULT NULL,
  `timezone` varchar(50) DEFAULT 'Asia/Manila',
  `profile_picture` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `firstname`, `lastname`, `email`, `username`, `phone`, `alt_phone`, `address_line1`, `address_line2`, `barangay`, `city`, `province`, `zip_code`, `password`, `reset_token`, `reset_token_expires`, `role`, `department`, `position`, `status`, `created_at`, `updated_at`, `language`, `timezone`, `profile_picture`) VALUES
(1, 'darryl john', 'reyes', 'dareyes@my.cspc.edu.ph', '', '09951311038', '', '', '', 'san  miguel', 'Iriga City', 'Camarines Sur', '', '$2y$10$oJKSQ63ZDmaVeEvazciVseN4/YbkHdT0kk9E.vipRj9II93cTD0OK', NULL, NULL, 'owner', 'IT Support', 'Assistant City Assessor', 'active', '2025-07-09 03:51:17', '2025-10-14 23:31:24', 'en', 'Asia/Manila', 'profile_1_1758319216.jpg'),
(2, 'Darryl john', 'reyes', 'tingetsuka2@gmail.com', '', '09951311038', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '$2y$10$JCqyshaAuVfrYIDPXcaCIOemWwcCCy1ovGSqOTOrzMbHpY2e62VpC', NULL, NULL, 'assessor', 'Property Transfer Services', 'LAOO IV', 'active', '2025-07-13 01:44:36', '2025-08-19 22:54:56', NULL, 'Asia/Manila', NULL),
(3, 'Juan', 'Santos', 'tingetsuka1@gmail.com', '', '09123456789', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '$2y$10$x7mIMsdDIgtYDgGlkk4qmuxUs1GqKwANzivfDO1AtlitJr4qx2Fiq', NULL, NULL, 'admin', 'IT Support', 'LAOO III', 'active', '2025-07-13 05:42:07', '2025-09-30 12:06:05', NULL, 'Asia/Manila', NULL),
(4, 'daniel', 'Cruz', 'admin@iassess.local', '', '09123456788', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '$2y$10$JCqyshaAuVfrYIDPXcaCIOemWwcCCy1ovGSqOTOrzMbHpY2e62VpC', NULL, NULL, 'owner', 'General Administration', 'Administrative Aide IV', 'active', '2025-07-13 05:42:07', '2025-10-09 19:39:02', NULL, 'Asia/Manila', 'profile_4_1760009942.png'),
(5, 'Maria', 'Santos', 'maria.santos@cityassessor.gov', 'maria.santos', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '482c811da5d5b4bc6d497ffa98491e38', NULL, NULL, 'owner', 'General Administration', 'City Assessor', 'active', '2025-07-15 01:04:19', '2025-10-09 07:45:37', NULL, 'Asia/Manila', NULL),
(6, 'Juan', 'Cruz', 'juan.cruz@cityassessor.gov', 'juan.cruz', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '482c811da5d5b4bc6d497ffa98491e38', NULL, NULL, 'owner', 'General Administration', 'Assistant City Assessor', 'active', '2025-07-15 01:04:19', '2025-10-09 07:45:44', NULL, 'Asia/Manila', NULL),
(7, 'Ana', 'Reyes', 'ana.reyes@cityassessor.gov', 'ana.reyes', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '482c811da5d5b4bc6d497ffa98491e38', NULL, NULL, 'owner', 'Assessment & Appraisal Division - Land', 'LAOO IV (REA)', 'active', '2025-07-15 01:04:19', '2025-10-09 07:45:49', NULL, 'Asia/Manila', NULL),
(8, 'Pedro', 'Garcia', 'pedro.garcia@cityassessor.gov', 'pedro.garcia', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '482c811da5d5b4bc6d497ffa98491e38', NULL, NULL, 'owner', 'Assessment & Appraisal Division - Land', 'LAOO IV', 'active', '2025-07-15 01:04:19', '2025-10-09 07:45:56', NULL, 'Asia/Manila', NULL),
(9, 'Rosa', 'Dela Cruz', 'rosa.delacruz@cityassessor.gov', 'rosa.delacruz', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '482c811da5d5b4bc6d497ffa98491e38', NULL, NULL, 'owner', 'Assessment & Appraisal Division - Land', 'LAOO III', 'active', '2025-07-15 01:04:19', '2025-10-09 07:46:03', NULL, 'Asia/Manila', NULL),
(10, 'Carlos', 'Mendoza', 'carlos.mendoza@cityassessor.gov', 'carlos.mendoza', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '482c811da5d5b4bc6d497ffa98491e38', NULL, NULL, 'assessor', 'Assessment & Appraisal Division - Land', 'LAOO III', 'active', '2025-07-15 01:04:19', '2025-07-15 01:04:19', NULL, 'Asia/Manila', NULL),
(11, 'Elena', 'Torres', 'elena.torres@cityassessor.gov', 'elena.torres', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '482c811da5d5b4bc6d497ffa98491e38', NULL, NULL, 'assessor', 'Assessment & Appraisal Division - Building', 'LAOO III', 'active', '2025-07-15 01:04:19', '2025-07-15 01:04:19', NULL, 'Asia/Manila', NULL),
(12, 'Roberto', 'Flores', 'roberto.flores@cityassessor.gov', 'roberto.flores', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '482c811da5d5b4bc6d497ffa98491e38', NULL, NULL, 'assessor', 'Assessment & Appraisal Division - Building', 'Draftsman II', 'active', '2025-07-15 01:04:19', '2025-07-15 01:04:19', NULL, 'Asia/Manila', NULL),
(13, 'Carmen', 'Villanueva', 'carmen.villanueva@cityassessor.gov', 'carmen.villanueva', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '482c811da5d5b4bc6d497ffa98491e38', NULL, NULL, '', 'Assessment & Appraisal Division - Building', 'Administrative Aide III', 'active', '2025-07-15 01:04:19', '2025-07-15 01:04:19', NULL, 'Asia/Manila', NULL),
(14, 'Miguel', 'Ramos', 'miguel.ramos@cityassessor.gov', 'miguel.ramos', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '482c811da5d5b4bc6d497ffa98491e38', NULL, NULL, 'assessor', 'Assessment & Appraisal Division - Machinery', 'LAOO III', 'active', '2025-07-15 01:04:19', '2025-07-15 01:04:19', NULL, 'Asia/Manila', NULL),
(15, 'Linda', 'Morales', 'linda.morales@cityassessor.gov', 'linda.morales', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '482c811da5d5b4bc6d497ffa98491e38', NULL, NULL, 'assessor', 'Assessment & Appraisal Division - Machinery', 'Engineering Assistant', 'active', '2025-07-15 01:04:19', '2025-07-15 01:04:19', NULL, 'Asia/Manila', NULL),
(16, 'Jose', 'Hernandez', 'jose.hernandez@cityassessor.gov', 'jose.hernandez', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '482c811da5d5b4bc6d497ffa98491e38', NULL, NULL, 'assessor', 'Property Transfer Services', 'LAOO IV', 'active', '2025-07-15 01:04:19', '2025-07-15 01:04:19', NULL, 'Asia/Manila', NULL),
(17, 'Luz', 'Aquino', 'luz.aquino@cityassessor.gov', 'luz.aquino', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '482c811da5d5b4bc6d497ffa98491e38', NULL, NULL, '', 'Property Transfer Services', 'Assessment Clerk I', 'active', '2025-07-15 01:04:19', '2025-07-15 01:04:19', NULL, 'Asia/Manila', NULL),
(18, 'Rafael', 'Castro', 'rafael.castro@cityassessor.gov', 'rafael.castro', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '482c811da5d5b4bc6d497ffa98491e38', NULL, NULL, 'assessor', 'Tax Declaration Services', 'LAOO I', 'active', '2025-07-15 01:04:19', '2025-07-15 01:04:19', NULL, 'Asia/Manila', NULL),
(19, 'Gloria', 'Diaz', 'gloria.diaz@cityassessor.gov', 'gloria.diaz', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '482c811da5d5b4bc6d497ffa98491e38', NULL, NULL, '', 'Tax Declaration Services', 'Assessment Clerk I', 'active', '2025-07-15 01:04:19', '2025-07-15 01:04:19', NULL, 'Asia/Manila', NULL),
(20, 'Antonio', 'Lopez', 'antonio.lopez@cityassessor.gov', 'antonio.lopez', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '482c811da5d5b4bc6d497ffa98491e38', NULL, NULL, '', 'Records & Documentation', 'Administrative Aide IV', 'active', '2025-07-15 01:04:19', '2025-07-15 01:04:19', NULL, 'Asia/Manila', NULL),
(21, 'Teresa', 'Martinez', 'teresa.martinez@cityassessor.gov', 'teresa.martinez', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '482c811da5d5b4bc6d497ffa98491e38', NULL, NULL, '', 'Records & Documentation', 'Administrative Aide I', 'active', '2025-07-15 01:04:19', '2025-07-15 01:04:19', NULL, 'Asia/Manila', NULL),
(22, 'Diana', 'Gonzalez', 'diana.gonzalez@cityassessor.gov', 'diana.gonzalez', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '482c811da5d5b4bc6d497ffa98491e38', NULL, NULL, '', 'Frontliners of the Office', 'Draftsman I', 'active', '2025-07-15 01:04:19', '2025-07-15 01:04:19', NULL, 'Asia/Manila', NULL),
(23, 'Fernando', 'Rivera', 'fernando.rivera@cityassessor.gov', 'fernando.rivera', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '482c811da5d5b4bc6d497ffa98491e38', NULL, NULL, '', 'Frontliners of the Office', 'Administrative Aide I', 'active', '2025-07-15 01:04:19', '2025-07-15 01:04:19', NULL, 'Asia/Manila', NULL),
(24, 'Patricia', 'Vargas', 'patricia.vargas@cityassessor.gov', 'patricia.vargas', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '482c811da5d5b4bc6d497ffa98491e38', NULL, NULL, 'owner', 'General Administration', 'Licensing Officer II', 'active', '2025-07-15 01:04:19', '2025-10-16 15:15:04', NULL, 'Asia/Manila', NULL),
(28, 'andrea', 'tores', 'yawa@gmail.com', '', '09951311039', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '$2y$10$wS3V.5fNimsAKG1bxavMM.3tDcKiNot8nHhpr4KxErVOcawfC.i1O', NULL, NULL, 'owner', NULL, NULL, 'inactive', '2025-08-26 20:15:37', '2025-08-26 20:16:48', NULL, 'Asia/Manila', NULL),
(29, 'wew', 'dsa', 'dsa@gmail.com', '', '099898786', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '$2y$10$W1YwMjwX3IBDTeSIb/eW4e/MiQohCinftVot3zscGkzi8iJ9ezIHC', NULL, NULL, 'owner', NULL, NULL, 'active', '2025-09-29 13:00:04', '2025-09-29 13:00:04', NULL, 'Asia/Manila', NULL);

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
  ADD KEY `idx_appointments_assessor_date` (`assigned_to`,`appointment_date`),
  ADD KEY `idx_appt_assigned_to` (`assigned_to`);
ALTER TABLE `appointments` ADD FULLTEXT KEY `title` (`title`,`description`,`notes`);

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
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_audit_logs_user_id` (`user_id`),
  ADD KEY `idx_audit_logs_table_name` (`table_name`),
  ADD KEY `idx_audit_logs_created_at` (`created_at`);

--
-- Indexes for table `conversations`
--
ALTER TABLE `conversations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_context` (`context_type`,`context_id`),
  ADD KEY `idx_is_archived` (`is_archived`),
  ADD KEY `idx_archived_at` (`archived_at`),
  ADD KEY `idx_unread_count` (`unread_count`);

--
-- Indexes for table `conversation_participants`
--
ALTER TABLE `conversation_participants`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_participant` (`conversation_id`,`user_id`),
  ADD KEY `idx_user_role` (`user_id`,`role`),
  ADD KEY `idx_last_read_message_id` (`last_read_message_id`);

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
  ADD KEY `idx_documents_transaction_status` (`transaction_id`,`verification_status`),
  ADD KEY `fk_documents_property_id` (`property_id`);
ALTER TABLE `documents` ADD FULLTEXT KEY `document_name` (`document_name`,`notes`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_conversation_created` (`conversation_id`,`created_at`),
  ADD KEY `idx_sender` (`sender_id`),
  ADD KEY `idx_status_created` (`status`,`created_at`),
  ADD KEY `idx_is_deleted` (`is_deleted`),
  ADD KEY `idx_deleted_at` (`deleted_at`);

--
-- Indexes for table `message_attachments`
--
ALTER TABLE `message_attachments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_message` (`message_id`);

--
-- Indexes for table `message_read_receipts`
--
ALTER TABLE `message_read_receipts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_msg_user` (`message_id`,`user_id`),
  ADD KEY `idx_user` (`user_id`);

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
-- Indexes for table `parcels`
--
ALTER TABLE `parcels`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_parcel_pin` (`pin`),
  ADD KEY `ix_parcel_codes` (`barangay`),
  ADD KEY `ix_parcel_bar_type` (`barangay`,`property_type`),
  ADD KEY `ix_parcel_payment` (`payment_status`,`status`),
  ADD KEY `ix_parcel_value` (`assessed_value`),
  ADD KEY `ix_parcel_owner` (`user_id`),
  ADD KEY `ix_parcel_mapped` (`mapped_by`),
  ADD KEY `ix_parcel_verified` (`verified_by`),
  ADD SPATIAL KEY `sx_parcel_geom` (`geometry`),
  ADD KEY `idx_parcel_created_by` (`created_by_user_id`),
  ADD KEY `idx_parcels_user_id` (`user_id`),
  ADD KEY `idx_parcels_property_id` (`property_id`),
  ADD KEY `idx_parcels_property_images` (`property_images`);

--
-- Indexes for table `properties`
--
ALTER TABLE `properties`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tax_declaration_no` (`tax_declaration_no`),
  ADD KEY `idx_properties_owner_id` (`user_id`),
  ADD KEY `idx_properties_tax_declaration_no` (`tax_declaration_no`),
  ADD KEY `idx_properties_user_id` (`user_id`),
  ADD KEY `idx_properties_title_number` (`title_number`),
  ADD KEY `idx_properties_property_type` (`property_type`),
  ADD KEY `idx_properties_created_at` (`created_at`),
  ADD KEY `idx_properties_updated_at` (`updated_at`),
  ADD KEY `idx_properties_user_status` (`user_id`);

--
-- Indexes for table `property_images`
--
ALTER TABLE `property_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `property_id` (`property_id`),
  ADD KEY `image_category` (`image_category`),
  ADD KEY `is_approved` (`is_approved`),
  ADD KEY `idx_property_images_property_id` (`property_id`),
  ADD KEY `idx_property_images_category` (`image_category`),
  ADD KEY `idx_property_images_approved` (`is_approved`),
  ADD KEY `fk_property_images_uploaded_by` (`uploaded_by`),
  ADD KEY `fk_property_images_approved_by` (`approved_by`);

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
  ADD KEY `idx_transactions_assigned_to` (`assigned_to`) USING BTREE,
  ADD KEY `idx_tx_assigned_to` (`assigned_to`);
ALTER TABLE `transactions` ADD FULLTEXT KEY `purpose` (`purpose`,`requirements`);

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
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- AUTO_INCREMENT for table `assessments`
--
ALTER TABLE `assessments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `conversations`
--
ALTER TABLE `conversations`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `conversation_participants`
--
ALTER TABLE `conversation_participants`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `documents`
--
ALTER TABLE `documents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `message_attachments`
--
ALTER TABLE `message_attachments`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `message_read_receipts`
--
ALTER TABLE `message_read_receipts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=262;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=88;

--
-- AUTO_INCREMENT for table `parcels`
--
ALTER TABLE `parcels`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT for table `properties`
--
ALTER TABLE `properties`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `property_images`
--
ALTER TABLE `property_images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=189;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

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
  ADD CONSTRAINT `fk_appointments_property_id` FOREIGN KEY (`property_id`) REFERENCES `properties` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_appt_assigned_to` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`user_id`) ON DELETE SET NULL;

--
-- Constraints for table `assessments`
--
ALTER TABLE `assessments`
  ADD CONSTRAINT `assessments_ibfk_1` FOREIGN KEY (`property_id`) REFERENCES `properties` (`id`),
  ADD CONSTRAINT `assessments_ibfk_2` FOREIGN KEY (`transaction_id`) REFERENCES `transactions` (`id`),
  ADD CONSTRAINT `assessments_ibfk_3` FOREIGN KEY (`approved_by`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD CONSTRAINT `audit_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL;

--
-- Constraints for table `conversation_participants`
--
ALTER TABLE `conversation_participants`
  ADD CONSTRAINT `conversation_participants_ibfk_1` FOREIGN KEY (`conversation_id`) REFERENCES `conversations` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_conversation_participants_conversation` FOREIGN KEY (`conversation_id`) REFERENCES `conversations` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `documents`
--
ALTER TABLE `documents`
  ADD CONSTRAINT `documents_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `documents_ibfk_2` FOREIGN KEY (`transaction_id`) REFERENCES `transactions` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `documents_ibfk_3` FOREIGN KEY (`appointment_id`) REFERENCES `appointments` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `documents_ibfk_4` FOREIGN KEY (`verified_by`) REFERENCES `users` (`user_id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_documents_property_id` FOREIGN KEY (`property_id`) REFERENCES `properties` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `message_read_receipts`
--
ALTER TABLE `message_read_receipts`
  ADD CONSTRAINT `fk_rr_msg` FOREIGN KEY (`message_id`) REFERENCES `messages` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_rr_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `parcels`
--
ALTER TABLE `parcels`
  ADD CONSTRAINT `fk_parcel_created_by` FOREIGN KEY (`created_by_user_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_parcel_mapped_by` FOREIGN KEY (`mapped_by`) REFERENCES `users` (`user_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_parcel_verified_by` FOREIGN KEY (`verified_by`) REFERENCES `users` (`user_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_parcels_property` FOREIGN KEY (`property_id`) REFERENCES `properties` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_parcels_property_id` FOREIGN KEY (`property_id`) REFERENCES `properties` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_parcels_property_images` FOREIGN KEY (`property_images`) REFERENCES `property_images` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_parcels_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL ON UPDATE CASCADE;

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
  ADD CONSTRAINT `fk_property_images_approved_by` FOREIGN KEY (`approved_by`) REFERENCES `users` (`user_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_property_images_property_id` FOREIGN KEY (`property_id`) REFERENCES `properties` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_property_images_uploaded_by` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `fk_tx_assigned_to` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`user_id`) ON DELETE SET NULL,
  ADD CONSTRAINT `transactions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL,
  ADD CONSTRAINT `transactions_ibfk_2` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`user_id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
