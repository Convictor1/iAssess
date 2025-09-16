-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 11, 2025 at 09:21 AM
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
-- Table structure for table `administrative_divisions`
--

CREATE TABLE `administrative_divisions` (
  `id` int(10) UNSIGNED NOT NULL,
  `code` varchar(20) NOT NULL,
  `name` varchar(100) NOT NULL,
  `type` enum('province','municipality','barangay','section','zone','subdivision') NOT NULL,
  `parent_id` int(10) UNSIGNED DEFAULT NULL,
  `geometry` multipolygon NOT NULL,
  `area_sqm` decimal(18,2) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
(34, 'IRI202507307421', 'Assessment', 'new_house', 'sadsa', 'DSAD', 'dsadsa', 'dsa', 'dsa', 'dsa', 'dsa', 'dsa', 'SALVACION', NULL, NULL, NULL, NULL, 'dsadsadsa', 'dsadsa', '09951311038', 'dareyes@my.cspc.edu.ph', 'dsadsa', '', 'pending', 'normal', NULL, NULL, NULL, 0, NULL, '2025-07-30 19:01:32', NULL, '2025-07-30 19:01:32', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36');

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
(51, 1, 44, NULL, 'property_inspection', '2025-09-10', '14:00:00', 60, 'dsa', 'dwdsa', 'dsadw', 2, 'confirmed', 'urgent', 0, 'Related Property: td02323213 - dsadsaw, dsa\n\ndsadw', NULL, NULL, '2025-09-03 13:37:08', '2025-09-03 05:37:43');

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
-- Table structure for table `conversations`
--

CREATE TABLE `conversations` (
  `id` int(11) NOT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `context_type` enum('transaction','appointment','property','general') DEFAULT 'general',
  `context_id` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `conversation_participants`
--

CREATE TABLE `conversation_participants` (
  `id` int(11) NOT NULL,
  `conversation_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `role` enum('owner','assessor','admin') NOT NULL,
  `joined_at` datetime NOT NULL DEFAULT current_timestamp(),
  `last_read_message_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
(8, 1, 43, NULL, NULL, 'survey_plan', 'dsadw', 'Grammarian- Maam Ella.pdf', 'documents/1756488200_9fea626dddbd90c504f7.pdf', 199744, 'application/pdf', '085d66745346cb5747359e7882fdb9fae68b7623c4dcd1ba0cb37d37af2024d5', 'rejected', 2, '2025-08-30 09:17:03', NULL, 'ddsaw', 0, 1, 'dsadwdsa', '2025-08-30 01:23:20', '2025-08-30 01:17:03');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `conversation_id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `body` text DEFAULT NULL,
  `type` enum('text','image','file') NOT NULL DEFAULT 'text',
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `message_attachments`
--

CREATE TABLE `message_attachments` (
  `id` int(11) NOT NULL,
  `message_id` int(11) NOT NULL,
  `url` varchar(1024) DEFAULT NULL,
  `storage_path` varchar(1024) DEFAULT NULL,
  `mime` varchar(255) DEFAULT NULL,
  `size` int(11) DEFAULT NULL,
  `original_name` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `message_read_receipts`
--

CREATE TABLE `message_read_receipts` (
  `id` int(11) NOT NULL,
  `message_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `read_at` datetime NOT NULL DEFAULT current_timestamp()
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
(66, 1, '', 'Appointment Confirmed', 'An assessor has confirmed  on Sep 10, 2025 at 02:00 PM for \'dsa\'.', 51, 'appointment', 'normal', 1, 0, '2025-09-03 13:37:49', NULL, NULL, '2025-09-03 13:37:43', '2025-09-03 05:37:49');

-- --------------------------------------------------------

--
-- Table structure for table `parcels`
--

CREATE TABLE `parcels` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pin` varchar(50) NOT NULL,
  `td_no` varchar(50) DEFAULT NULL,
  `owner_id` int(10) UNSIGNED NOT NULL,
  `province_code` varchar(10) NOT NULL,
  `municipality_code` varchar(10) NOT NULL,
  `barangay_code` varchar(10) NOT NULL,
  `section_code` varchar(10) NOT NULL,
  `parcel_number` varchar(10) NOT NULL,
  `lot_number` varchar(50) DEFAULT NULL,
  `block_number` varchar(50) DEFAULT NULL,
  `survey_number` varchar(100) DEFAULT NULL,
  `title_number` varchar(100) DEFAULT NULL,
  `geometry` polygon NOT NULL,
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
  `boundaries_north` varchar(255) DEFAULT NULL,
  `boundaries_south` varchar(255) DEFAULT NULL,
  `boundaries_east` varchar(255) DEFAULT NULL,
  `boundaries_west` varchar(255) DEFAULT NULL,
  `year_constructed` smallint(6) DEFAULT NULL,
  `building_area_sqm` decimal(18,2) DEFAULT NULL,
  `no_of_floors` smallint(6) DEFAULT NULL,
  `property_images` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`property_images`)),
  `documents` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`documents`)),
  `remarks` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive','disputed','consolidated','subdivided') NOT NULL DEFAULT 'active',
  `mapped_by` int(11) DEFAULT NULL,
  `verified_by` int(11) DEFAULT NULL,
  `verified_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `parcel_history`
--

CREATE TABLE `parcel_history` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `parcel_id` bigint(20) UNSIGNED NOT NULL,
  `owner_id` int(10) UNSIGNED DEFAULT NULL,
  `action` enum('created','updated','owner_changed','geometry_updated','status_changed','merged','split') NOT NULL,
  `old_value` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`old_value`)),
  `new_value` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`new_value`)),
  `changed_by` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
  `last_assessment_date` date DEFAULT NULL,
  `next_assessment_date` date DEFAULT NULL,
  `occupancy_date` date DEFAULT NULL,
  `boundaries_north` varchar(255) DEFAULT NULL,
  `boundaries_south` varchar(255) DEFAULT NULL,
  `boundaries_east` varchar(255) DEFAULT NULL,
  `boundaries_west` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `metadata` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`metadata`)),
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `status` enum('active','pending','under_review','disputed','inactive') NOT NULL DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `properties`
--

INSERT INTO `properties` (`id`, `user_id`, `tax_declaration_no`, `title_number`, `property_type`, `property_classification`, `unit_no`, `lot_no`, `block_no`, `street`, `barangay`, `city_municipality`, `province`, `zip_code`, `full_address`, `land_area`, `floor_area`, `year_constructed`, `last_assessment_date`, `next_assessment_date`, `occupancy_date`, `boundaries_north`, `boundaries_south`, `boundaries_east`, `boundaries_west`, `notes`, `metadata`, `created_at`, `updated_at`, `status`) VALUES
(34, 1, '3213', '21321', 'institutional', '3213', '323', '232', '323', '32132', '1321321', '32132', '321321', '132', 'Unit 323, Block 323, Lot 232, 32132, Brgy. 1321321, 32132, 321321, 132', 321321.00, 3213.00, '0000', NULL, NULL, NULL, '3232', '323232', '', '', '', NULL, '2025-07-30 21:58:24', '2025-08-13 13:51:22', 'pending'),
(35, 1, 'dsadsadsadsadsa', 'dsadsadsa', 'commercial', 'sadsadsa', 'dsadsa', 'dsad', 'dsadw', 'dsad', 'sadsa', 'ds', 'dsadsa', 'dsadsa', 'Unit dsadsa, Block dsadw, Lot dsad, dsad, Brgy. sadsa, ds, dsadsa, dsadsa', 23.00, 32.00, '0000', NULL, NULL, NULL, '3232', '3232', '323', '323', '32323', NULL, '2025-08-02 20:33:22', '2025-08-02 12:33:22', 'pending'),
(36, 1, 'dsad', 'wd', 'industrial', 'sad', 'dsadw', 'dwds', 'dsa', 'adsa', 'dsadw', 'dsadw', 'dsa', 'dw', 'Unit dsadw, Block dsa, Lot dwds, adsa, Brgy. dsadw, dsadw, dsa, dw', 32.00, 32.00, '0000', NULL, NULL, NULL, 'dsa', 'dsa', 'dsa', 'dsad', 'dsadwdsa', NULL, '2025-08-06 13:45:32', '2025-08-06 05:45:32', 'pending'),
(38, 1, 'dsadsa', 'dsa', 'agricultural', 'dsadsa', 'dsad', 'sadsa', 'dsa', 'sadsa', 'dsd', 'dsa', 'dsad', '232', 'Unit dsad, Block dsa, Lot sadsa, sadsa, Brgy. dsd, dsa, dsad, 232', 3232.00, 3232.00, '0000', NULL, NULL, NULL, 'dsad', 'sadsa', 'dsads', 'dsa', 'dsadsa', NULL, '2025-08-21 13:01:08', '2025-08-21 05:01:08', 'pending'),
(39, 1, 'dsa', 'dsa', 'agricultural', 'dsad', 'dsa', 'dsa', 'dsadsa', 'dsad', 'sadsa', 'dsa', 'dsad', 'sadsa', 'Unit dsa, Block dsadsa, Lot dsa, dsad, Brgy. sadsa, dsa, dsad, sadsa', 32.00, 232.00, '0000', NULL, NULL, NULL, '2', '32', '32', '32', '323231232132', NULL, '2025-08-21 21:44:47', '2025-08-21 13:44:47', 'pending'),
(42, 1, 'TD-2202-223', 'TCT-267885', 'residential', 'single family residence', '26', '4404', 'unknown', 'iriga rd', 'san jose', 'nabua', 'camarines sur', '4434', 'Unit 26, Block unknown, Lot 4404, iriga rd, Brgy. san jose, nabua, camarines sur, 4434', 44.00, 22.00, '2015', NULL, NULL, NULL, 'unkown', 'unknown', 'unknown', 'unknown', 'my property is not for sale', NULL, '2025-08-24 01:48:40', '2025-08-23 17:48:40', 'pending'),
(43, 1, 'dcad2edsa', '312', 'residential', '3213', '32132', '321', '321', '321321', '32', 'adw', 'dsadw', '4444', 'Unit 32132, Block 321, Lot 321, 321321, Brgy. 32, adw, dsadw, 4444', 244.00, 1123.00, '2000', NULL, NULL, NULL, 'dsadw', 'dsa', 'dasd321d', 'adw', '', NULL, '2025-08-27 05:07:27', '2025-08-26 21:07:27', 'pending'),
(44, 1, 'td02323213', 'dsadw', 'agricultural', 'dsa', 'ds', 'dsa', 'dsa', 'dsadsaw', 'dsa', 'dwd', 'dsadw', '323', 'Unit ds, Block dsa, Lot dsa, dsadsaw, Brgy. dsa, dwd, dsadw, 323', 123213.00, 3213.00, '2004', NULL, NULL, NULL, '3232', '3213', '123', '23', 'dadw', NULL, '2025-08-28 19:12:22', '2025-08-28 11:12:22', 'pending'),
(45, 1, 'dsaddwdads', 'sadwdwadsa', 'agricultural', 'dsa', 'dsad', 'd', 'sadw', 'wdsa', 'dd', 'dcs', 'adw', 'ds', 'Unit dsad, Block sadw, Lot d, wdsa, Brgy. dd, dcs, adw, ds', 323.00, 0.00, '2000', NULL, NULL, NULL, 'dsa', 'sa', 'dsa', 'dsa', 'dsadw', NULL, '2025-08-29 02:29:04', '2025-08-28 18:29:04', 'pending');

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
(3, 38, '1755760363_4f57419db1408697c482.jpg', 'wallpaperflare.com_wallpaper (22).jpg', 'uploads/properties/38/1755760363_4f57419db1408697c482.jpg', 'exterior', 0, 349326, NULL, 0, NULL, NULL, NULL, 1, '2025-08-21 15:12:43', '2025-08-21 07:12:43'),
(4, 38, '1755760374_352ca0f323fdda3864d0.jpg', 'IMG_20250814_141131.jpg', 'uploads/properties/38/1755760374_352ca0f323fdda3864d0.jpg', 'exterior', 0, 4585097, NULL, 0, NULL, NULL, NULL, 1, '2025-08-21 15:12:54', '2025-08-21 07:12:54'),
(6, 42, '1755971381_815ffb1109568cbd2c26.jpg', 'irigamap_page-0001.jpg', 'uploads/properties/42/1755971381_815ffb1109568cbd2c26.jpg', 'exterior', 0, 2043597, NULL, 0, NULL, NULL, NULL, 1, '2025-08-24 01:49:41', '2025-08-23 17:49:41'),
(7, 42, '1755973982_473932aedc6e31e0356d.png', 'transactions.png', 'uploads/properties/42/1755973982_473932aedc6e31e0356d.png', 'exterior', 0, 113059, NULL, 0, NULL, NULL, NULL, 1, '2025-08-24 02:33:02', '2025-08-23 18:33:02'),
(8, 43, '1756244147_213433f0521e2975f200.png', 'certification flow.png', 'uploads/properties/43/1756244147_213433f0521e2975f200.png', 'exterior', 0, 50800, NULL, 0, NULL, NULL, NULL, 1, '2025-08-27 05:35:47', '2025-08-26 21:35:47');

-- --------------------------------------------------------

--
-- Table structure for table `property_owners`
--

CREATE TABLE `property_owners` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `name` varchar(200) NOT NULL,
  `first_name` varchar(100) DEFAULT NULL,
  `last_name` varchar(100) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `contact_number` varchar(30) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `id_type` varchar(50) DEFAULT NULL,
  `id_number` varchar(80) DEFAULT NULL,
  `tin` varchar(50) DEFAULT NULL,
  `owner_type` enum('individual','corporation','government','cooperative','association') NOT NULL DEFAULT 'individual',
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `property_parcel_links`
--

CREATE TABLE `property_parcel_links` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `property_id` int(11) NOT NULL,
  `parcel_id` bigint(20) UNSIGNED NOT NULL,
  `link_type` enum('primary','secondary','historical') NOT NULL DEFAULT 'primary',
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tax_payments`
--

CREATE TABLE `tax_payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `parcel_id` bigint(20) UNSIGNED NOT NULL,
  `tax_year` smallint(6) NOT NULL,
  `billing_date` date DEFAULT NULL,
  `due_date` date DEFAULT NULL,
  `payment_date` date DEFAULT NULL,
  `total_amount` decimal(18,2) NOT NULL DEFAULT 0.00,
  `paid_amount` decimal(18,2) NOT NULL DEFAULT 0.00,
  `balance` decimal(18,2) NOT NULL DEFAULT 0.00,
  `payment_status` enum('unpaid','partial','paid','delinquent') NOT NULL DEFAULT 'unpaid',
  `or_number` varchar(64) DEFAULT NULL,
  `remarks` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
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
(175, 1, 'TXN20250904182624', 'Assessment', 'New Declaration (Machineries)', 'darryl john', '', 'dsadw', 'dsadw', '', 'dsadw', 'dsad', 'wa', 'SALVACION', NULL, NULL, NULL, NULL, 'darryl john reyes', 'dsadwdsadw', '09951311038', 'dareyes@my.cspc.edu.ph', 'dsadwdsadw', 'Standard requirements as per service type', NULL, 'pending', 'normal', 2, '2025-09-04 18:26:24', NULL, '2025-09-04 10:26:24', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', NULL, NULL),
(176, 1, 'TXN20250904183012', 'Assessment', 'Transfer of Ownership', 'dsadw', 'dwd', 'dsadw', 'dsadsa', 'dsadsad', 'dsa', 'dsad', 'sads', 'SALVACION', NULL, NULL, NULL, NULL, 'darryl john reyes', 'dsadwdsad', '09951311038', 'dareyes@my.cspc.edu.ph', 'dsadw', 'Standard requirements as per service type', NULL, 'pending', 'normal', 2, '2025-09-04 18:30:12', NULL, '2025-09-04 10:30:12', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', NULL, NULL),
(177, 1, 'TXN20250904183018', 'Assessment', 'Transfer of Ownership', 'dsadw', 'dwd', 'dsadw', 'dsadsa', 'dsadsad', 'dsa', 'dsad', 'sads', 'SALVACION', NULL, NULL, NULL, NULL, 'darryl john reyes', 'dsadwdsad', '09951311038', 'dareyes@my.cspc.edu.ph', 'dsadw', 'Standard requirements as per service type', 'Transaction marked as processing', 'processing', 'normal', 2, '2025-09-04 18:30:18', NULL, '2025-09-07 06:01:22', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', NULL, NULL),
(178, 1, 'TXN20250904183021', 'Assessment', 'Transfer of Ownership', 'dsadw', 'dwd', 'dsadw', 'dsadsa', 'dsadsad', 'dsa', 'dsad', 'sads', 'SALVACION', NULL, NULL, NULL, NULL, 'darryl john reyes', 'dsadwdsad', '09951311038', 'dareyes@my.cspc.edu.ph', 'dsadw', 'Standard requirements as per service type', NULL, 'pending', 'normal', 2, '2025-09-04 18:30:21', NULL, '2025-09-04 10:30:21', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', NULL, NULL),
(179, 1, 'TXN20250904183444', 'Certification', 'CERTIFIED TRUE COPY OF TAX DECLARATION (1 copy - ₱50)', 'sadw', 'dsad', 'dsa', 'dsadsa', 'dsadsa', 'dsad', 'dsa', 'dsads', 'SAN ANDRES', '', '', '', NULL, 'darryl john reyes', 'dsadw', '09951311038', 'dareyes@my.cspc.edu.ph', 'dsadw', 'Standard requirements as per service type', NULL, 'pending', 'normal', 18, '2025-09-04 18:34:44', NULL, '2025-09-04 10:34:44', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', NULL, NULL),
(180, 1, 'TXN20250904183656', 'Certification', 'CERTIFICATE OF NO IMPROVEMENT (Vacant Lot) (1 copy - ₱50)', 'dsadw', 'dsadw', 'dsadw', 'dsadw', 'dsa', 'wadsadw', 'dsad', 'dsadw', 'PERPETUAL HELP', '', '', '', NULL, 'darryl john reyes', 'dsadw', '09951311038', 'dareyes@my.cspc.edu.ph', 'dsadw', 'Standard requirements as per service type', NULL, 'pending', 'normal', 18, '2025-09-04 18:36:56', NULL, '2025-09-04 10:36:56', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', NULL, NULL),
(181, 1, 'TXN20250904183937', 'Certification', 'CERTIFIED TRUE COPY OF TAX DECLARATION (1 copy - ₱50)', 'dsadw', 'dsadawd', 'dsadw', 'dsads', 'adsad', 'sads', 'adsadwdsadsa', 'dsadsadsa', 'DEL ROSARIO', '', '', '', NULL, 'darryl john reyes', 'dsadw', '09951311038', 'dareyes@my.cspc.edu.ph', 'dsadsadsa', 'Standard requirements as per service type', NULL, 'pending', 'normal', 18, '2025-09-04 18:39:37', NULL, '2025-09-04 10:39:37', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', NULL, NULL),
(182, 1, 'TXN20250904190137', 'Certification', 'CERTIFIED TRUE COPY OF TAX DECLARATION (1 copy - ₱50)', 'adsadsads', '', 'dsads', 'dsa', 'dsa', 'dsads', 'adsa', 'ddsadsadsa', 'DEL ROSARIO', '', '', '', NULL, 'darryl john reyes', 'dsadsa', '09951311038', 'dareyes@my.cspc.edu.ph', 'dsadsa', 'Standard requirements as per service type', 'Transaction marked as processing', 'processing', 'normal', 2, '2025-09-04 19:01:37', NULL, '2025-09-07 06:01:06', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', NULL, NULL),
(183, 1, 'TXN20250904193639', 'Certification', 'CERTIFICATE OF NO IMPROVEMENT (Vacant Lot) (1 copy - ₱50)', 'dsadsadsa', 'dsadw', 'dsadw', 'dsadw', 'dsad', 'sads', 'dsadsa', 'dsads', 'SAN ANTONIO', '', '', '', NULL, 'darryl john reyes', 'dsadw', '09951311038', 'dareyes@my.cspc.edu.ph', 'dsadw', 'Standard requirements as per service type', NULL, 'pending', 'normal', 18, '2025-09-04 19:36:39', NULL, '2025-09-04 11:36:39', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', NULL, NULL),
(184, 1, 'TXN20250904224424', 'Assessment', 'Transfer of Ownership', 'dsadw', 'dsadw', 'dsadw', 'dsa', 'dwdsad', 'sad', 'sadsa', 'dsad', 'SAN AGUSTIN', NULL, NULL, NULL, NULL, 'darryl john reyes', 'dsadwdsadw', '09951311038', 'dareyes@my.cspc.edu.ph', 'dsadw', 'Standard requirements as per service type', 'Transaction marked as processing', 'processing', 'normal', 2, '2025-09-04 22:44:24', NULL, '2025-09-07 06:01:01', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', NULL, NULL),
(185, 1, 'TXN20250905014700', 'Assessment', 'New Declaration (House/Building)', 'dsadw', 'dsad', 'dsadw', 'dsad', 'wdsadsa', 'dsad', 'sadsa', 'dsa', 'SAN FRANCISCO', NULL, NULL, NULL, NULL, 'darryl john reyes', 'dsadwdsa', '09951311038', 'dareyes@my.cspc.edu.ph', 'dsadsa', 'Standard requirements as per service type', NULL, 'pending', 'normal', 12, '2025-09-05 01:47:00', NULL, '2025-09-04 17:47:00', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', NULL, NULL),
(186, 1, 'TXN20250905030812', 'Assessment', 'Others: Correction', 'dsad', 'dsadw', 'dsadw', 'dsad', 'sadsa', 'dsa', 'dsadsa', 'dsadw', 'SAN JOSE', NULL, NULL, NULL, NULL, 'darryl john reyes', 'sadw', '09951311038', 'dareyes@my.cspc.edu.ph', 'dsadw', 'Standard requirements as per service type', NULL, 'pending', 'normal', 7, '2025-09-05 03:08:12', NULL, '2025-09-04 19:08:12', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', NULL, NULL),
(187, 1, 'TXN20250905134921', 'Assessment', 'Re-Assessment', 'yawa', 'dsadw', 'dsadw', 'dsa', 'dsa', 'dsa', 'dsa', 'dsa', 'SAN ANTONIO', NULL, NULL, NULL, NULL, 'darryl john reyes', 'dsadwdsadw', '09951311038', 'dareyes@my.cspc.edu.ph', 'dsadw', 'Standard requirements as per service type', 'Rejected: dsadw', 'rejected', 'normal', 2, '2025-09-05 13:49:21', NULL, '2025-09-07 05:09:21', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', NULL, NULL);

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
  `alt_phone` varchar(20) DEFAULT NULL,
  `address_line1` varchar(255) DEFAULT NULL,
  `address_line2` varchar(255) DEFAULT NULL,
  `barangay` varchar(100) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `province` varchar(100) DEFAULT NULL,
  `zip_code` varchar(10) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('owner','assessor','admin') NOT NULL,
  `department` enum('Assessment & Appraisal Division - Land','Assessment & Appraisal Division - Building','Assessment & Appraisal Division - Machinery','Appraisal & Assessment Division Land','Appraisal & Assessment Div.- Building','Property Transfer Services','Tax Declaration Services','Records & Documentation','Frontliners of the Office','Cash Receipt Division','General Administration','IT Support','Legal Affairs') DEFAULT NULL,
  `position` enum('City Assessor','Assistant City Assessor','LAOO IV (REA)','LAOO IV','LAOO III','LAOO I','Assessment Clerk I','Draftsman I','Draftsman II','Administrative Aide VI','Administrative Aide IV','Administrative Aide III','Administrative Aide I','Engineering Assistant','Licensing Officer II','Frontliner','Staff') DEFAULT NULL,
  `status` enum('active','inactive','suspended','retired') DEFAULT 'active',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `language` enum('en','tl','es') DEFAULT NULL,
  `timezone` varchar(50) DEFAULT 'Asia/Manila',
  `notifications` text DEFAULT NULL,
  `profile_picture` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `firstname`, `lastname`, `email`, `username`, `phone`, `alt_phone`, `address_line1`, `address_line2`, `barangay`, `city`, `province`, `zip_code`, `password`, `role`, `department`, `position`, `status`, `created_at`, `updated_at`, `language`, `timezone`, `notifications`, `profile_picture`) VALUES
(1, 'darryl john', 'reyes', 'dareyes@my.cspc.edu.ph', '', '09951311038', '', '', '', 'san  miguel', 'Iriga City', 'Camarines Sur', '', '$2y$10$x7mIMsdDIgtYDgGlkk4qmuxUs1GqKwANzivfDO1AtlitJr4qx2Fiq', 'owner', 'IT Support', 'Assistant City Assessor', 'active', '2025-07-09 03:51:17', '2025-09-09 12:35:49', 'en', 'Asia/Manila', NULL, 'profile_1_1757008278.jpg'),
(2, 'Darryl john', 'reyes', 'tingetsuka2@gmail.com', '', '09951311038', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '$2y$10$JCqyshaAuVfrYIDPXcaCIOemWwcCCy1ovGSqOTOrzMbHpY2e62VpC', 'assessor', 'Property Transfer Services', 'LAOO IV', 'active', '2025-07-13 01:44:36', '2025-08-19 22:54:56', NULL, 'Asia/Manila', NULL, NULL),
(3, 'Juan', 'Santos', 'assessor@iassess.local', '', '09123456789', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '$2y$10$DaI4tPqavXBcdRwUIvh5x.slL2bMD1U3gFvYCTIViO.OC5Bvc.wcC', 'assessor', 'Assessment & Appraisal Division - Land', 'LAOO III', 'active', '2025-07-13 05:42:07', '2025-07-15 00:51:23', NULL, 'Asia/Manila', NULL, NULL),
(4, 'Maria', 'Cruz', 'admin@iassess.local', '', '09123456788', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '$2y$10$N/kKFxtWTXUm.Jl1CrqsK.64.jk82SJ6MB1Az9OOjJ.VLqmAjLRw.', 'admin', 'General Administration', 'Administrative Aide IV', 'active', '2025-07-13 05:42:07', '2025-07-15 00:51:23', NULL, 'Asia/Manila', NULL, NULL),
(5, 'Maria', 'Santos', 'maria.santos@cityassessor.gov', 'maria.santos', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '482c811da5d5b4bc6d497ffa98491e38', 'admin', 'General Administration', 'City Assessor', 'active', '2025-07-15 01:04:19', '2025-07-15 01:04:19', NULL, 'Asia/Manila', NULL, NULL),
(6, 'Juan', 'Cruz', 'juan.cruz@cityassessor.gov', 'juan.cruz', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '482c811da5d5b4bc6d497ffa98491e38', 'admin', 'General Administration', 'Assistant City Assessor', 'active', '2025-07-15 01:04:19', '2025-07-15 01:04:19', NULL, 'Asia/Manila', NULL, NULL),
(7, 'Ana', 'Reyes', 'ana.reyes@cityassessor.gov', 'ana.reyes', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '482c811da5d5b4bc6d497ffa98491e38', 'assessor', 'Assessment & Appraisal Division - Land', 'LAOO IV (REA)', 'active', '2025-07-15 01:04:19', '2025-07-15 01:04:19', NULL, 'Asia/Manila', NULL, NULL),
(8, 'Pedro', 'Garcia', 'pedro.garcia@cityassessor.gov', 'pedro.garcia', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '482c811da5d5b4bc6d497ffa98491e38', 'assessor', 'Assessment & Appraisal Division - Land', 'LAOO IV', 'active', '2025-07-15 01:04:19', '2025-07-15 01:04:19', NULL, 'Asia/Manila', NULL, NULL),
(9, 'Rosa', 'Dela Cruz', 'rosa.delacruz@cityassessor.gov', 'rosa.delacruz', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '482c811da5d5b4bc6d497ffa98491e38', 'assessor', 'Assessment & Appraisal Division - Land', 'LAOO III', 'active', '2025-07-15 01:04:19', '2025-07-15 01:04:19', NULL, 'Asia/Manila', NULL, NULL),
(10, 'Carlos', 'Mendoza', 'carlos.mendoza@cityassessor.gov', 'carlos.mendoza', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '482c811da5d5b4bc6d497ffa98491e38', 'assessor', 'Assessment & Appraisal Division - Land', 'LAOO III', 'active', '2025-07-15 01:04:19', '2025-07-15 01:04:19', NULL, 'Asia/Manila', NULL, NULL),
(11, 'Elena', 'Torres', 'elena.torres@cityassessor.gov', 'elena.torres', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '482c811da5d5b4bc6d497ffa98491e38', 'assessor', 'Assessment & Appraisal Division - Building', 'LAOO III', 'active', '2025-07-15 01:04:19', '2025-07-15 01:04:19', NULL, 'Asia/Manila', NULL, NULL),
(12, 'Roberto', 'Flores', 'roberto.flores@cityassessor.gov', 'roberto.flores', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '482c811da5d5b4bc6d497ffa98491e38', 'assessor', 'Assessment & Appraisal Division - Building', 'Draftsman II', 'active', '2025-07-15 01:04:19', '2025-07-15 01:04:19', NULL, 'Asia/Manila', NULL, NULL),
(13, 'Carmen', 'Villanueva', 'carmen.villanueva@cityassessor.gov', 'carmen.villanueva', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '482c811da5d5b4bc6d497ffa98491e38', '', 'Assessment & Appraisal Division - Building', 'Administrative Aide III', 'active', '2025-07-15 01:04:19', '2025-07-15 01:04:19', NULL, 'Asia/Manila', NULL, NULL),
(14, 'Miguel', 'Ramos', 'miguel.ramos@cityassessor.gov', 'miguel.ramos', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '482c811da5d5b4bc6d497ffa98491e38', 'assessor', 'Assessment & Appraisal Division - Machinery', 'LAOO III', 'active', '2025-07-15 01:04:19', '2025-07-15 01:04:19', NULL, 'Asia/Manila', NULL, NULL),
(15, 'Linda', 'Morales', 'linda.morales@cityassessor.gov', 'linda.morales', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '482c811da5d5b4bc6d497ffa98491e38', 'assessor', 'Assessment & Appraisal Division - Machinery', 'Engineering Assistant', 'active', '2025-07-15 01:04:19', '2025-07-15 01:04:19', NULL, 'Asia/Manila', NULL, NULL),
(16, 'Jose', 'Hernandez', 'jose.hernandez@cityassessor.gov', 'jose.hernandez', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '482c811da5d5b4bc6d497ffa98491e38', 'assessor', 'Property Transfer Services', 'LAOO IV', 'active', '2025-07-15 01:04:19', '2025-07-15 01:04:19', NULL, 'Asia/Manila', NULL, NULL),
(17, 'Luz', 'Aquino', 'luz.aquino@cityassessor.gov', 'luz.aquino', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '482c811da5d5b4bc6d497ffa98491e38', '', 'Property Transfer Services', 'Assessment Clerk I', 'active', '2025-07-15 01:04:19', '2025-07-15 01:04:19', NULL, 'Asia/Manila', NULL, NULL),
(18, 'Rafael', 'Castro', 'rafael.castro@cityassessor.gov', 'rafael.castro', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '482c811da5d5b4bc6d497ffa98491e38', 'assessor', 'Tax Declaration Services', 'LAOO I', 'active', '2025-07-15 01:04:19', '2025-07-15 01:04:19', NULL, 'Asia/Manila', NULL, NULL),
(19, 'Gloria', 'Diaz', 'gloria.diaz@cityassessor.gov', 'gloria.diaz', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '482c811da5d5b4bc6d497ffa98491e38', '', 'Tax Declaration Services', 'Assessment Clerk I', 'active', '2025-07-15 01:04:19', '2025-07-15 01:04:19', NULL, 'Asia/Manila', NULL, NULL),
(20, 'Antonio', 'Lopez', 'antonio.lopez@cityassessor.gov', 'antonio.lopez', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '482c811da5d5b4bc6d497ffa98491e38', '', 'Records & Documentation', 'Administrative Aide IV', 'active', '2025-07-15 01:04:19', '2025-07-15 01:04:19', NULL, 'Asia/Manila', NULL, NULL),
(21, 'Teresa', 'Martinez', 'teresa.martinez@cityassessor.gov', 'teresa.martinez', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '482c811da5d5b4bc6d497ffa98491e38', '', 'Records & Documentation', 'Administrative Aide I', 'active', '2025-07-15 01:04:19', '2025-07-15 01:04:19', NULL, 'Asia/Manila', NULL, NULL),
(22, 'Diana', 'Gonzalez', 'diana.gonzalez@cityassessor.gov', 'diana.gonzalez', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '482c811da5d5b4bc6d497ffa98491e38', '', 'Frontliners of the Office', 'Draftsman I', 'active', '2025-07-15 01:04:19', '2025-07-15 01:04:19', NULL, 'Asia/Manila', NULL, NULL),
(23, 'Fernando', 'Rivera', 'fernando.rivera@cityassessor.gov', 'fernando.rivera', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '482c811da5d5b4bc6d497ffa98491e38', '', 'Frontliners of the Office', 'Administrative Aide I', 'active', '2025-07-15 01:04:19', '2025-07-15 01:04:19', NULL, 'Asia/Manila', NULL, NULL),
(24, 'Patricia', 'Vargas', 'patricia.vargas@cityassessor.gov', 'patricia.vargas', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '482c811da5d5b4bc6d497ffa98491e38', '', 'General Administration', 'Licensing Officer II', 'active', '2025-07-15 01:04:19', '2025-07-15 01:04:19', NULL, 'Asia/Manila', NULL, NULL),
(28, 'andrea', 'tores', 'yawa@gmail.com', '', '09951311039', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '$2y$10$wS3V.5fNimsAKG1bxavMM.3tDcKiNot8nHhpr4KxErVOcawfC.i1O', 'owner', NULL, NULL, 'inactive', '2025-08-26 20:15:37', '2025-08-26 20:16:48', NULL, 'Asia/Manila', NULL, NULL);

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_parcel_labels`
-- (See below for the actual view)
--
CREATE TABLE `v_parcel_labels` (
`id` bigint(20) unsigned
,`pin` varchar(50)
,`centroid_wkt` longtext
,`centroid_geojson` longtext
);

-- --------------------------------------------------------

--
-- Structure for view `v_parcel_labels`
--
DROP TABLE IF EXISTS `v_parcel_labels`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_parcel_labels`  AS SELECT `p`.`id` AS `id`, `p`.`pin` AS `pin`, st_astext(st_centroid(`p`.`geometry`)) AS `centroid_wkt`, st_asgeojson(st_centroid(`p`.`geometry`)) AS `centroid_geojson` FROM `parcels` AS `p` WHERE `p`.`status` = 'active' ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `administrative_divisions`
--
ALTER TABLE `administrative_divisions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_adm_code` (`code`),
  ADD KEY `ix_adm_type` (`type`),
  ADD KEY `ix_adm_status` (`status`),
  ADD KEY `ix_adm_parent` (`parent_id`),
  ADD SPATIAL KEY `sx_adm_geom` (`geometry`);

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
-- Indexes for table `conversations`
--
ALTER TABLE `conversations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_context` (`context_type`,`context_id`);

--
-- Indexes for table `conversation_participants`
--
ALTER TABLE `conversation_participants`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_convo_user` (`conversation_id`,`user_id`),
  ADD KEY `idx_convo` (`conversation_id`),
  ADD KEY `idx_user` (`user_id`),
  ADD KEY `idx_last_read` (`last_read_message_id`);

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
  ADD KEY `idx_convo_created` (`conversation_id`,`created_at`),
  ADD KEY `idx_sender` (`sender_id`);

--
-- Indexes for table `message_attachments`
--
ALTER TABLE `message_attachments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_msg` (`message_id`);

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
  ADD UNIQUE KEY `uq_parcel_td` (`td_no`),
  ADD KEY `ix_parcel_codes` (`province_code`,`municipality_code`,`barangay_code`,`section_code`),
  ADD KEY `ix_parcel_bar_type` (`barangay_code`,`property_type`),
  ADD KEY `ix_parcel_payment` (`payment_status`,`status`),
  ADD KEY `ix_parcel_value` (`assessed_value`),
  ADD KEY `ix_parcel_owner` (`owner_id`),
  ADD KEY `ix_parcel_mapped` (`mapped_by`),
  ADD KEY `ix_parcel_verified` (`verified_by`),
  ADD SPATIAL KEY `sx_parcel_geom` (`geometry`);

--
-- Indexes for table `parcel_history`
--
ALTER TABLE `parcel_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ix_hist_parcel` (`parcel_id`),
  ADD KEY `ix_hist_owner` (`owner_id`),
  ADD KEY `ix_hist_user` (`changed_by`);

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
-- Indexes for table `property_owners`
--
ALTER TABLE `property_owners`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_owner_name` (`name`),
  ADD KEY `ix_owner_email` (`email`),
  ADD KEY `ix_owner_type` (`owner_type`),
  ADD KEY `ix_owner_status` (`status`),
  ADD KEY `ix_owner_user` (`user_id`);

--
-- Indexes for table `property_parcel_links`
--
ALTER TABLE `property_parcel_links`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_property_parcel` (`property_id`,`parcel_id`),
  ADD KEY `ix_link_parcel` (`parcel_id`),
  ADD KEY `ix_link_property` (`property_id`);

--
-- Indexes for table `tax_payments`
--
ALTER TABLE `tax_payments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_tax_parcel_year` (`parcel_id`,`tax_year`),
  ADD KEY `ix_tax_status` (`payment_status`),
  ADD KEY `ix_tax_year` (`tax_year`),
  ADD KEY `ix_tax_parcel` (`parcel_id`);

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
-- AUTO_INCREMENT for table `administrative_divisions`
--
ALTER TABLE `administrative_divisions`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `applications`
--
ALTER TABLE `applications`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT for table `assessments`
--
ALTER TABLE `assessments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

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
-- AUTO_INCREMENT for table `conversations`
--
ALTER TABLE `conversations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `conversation_participants`
--
ALTER TABLE `conversation_participants`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `documents`
--
ALTER TABLE `documents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `message_attachments`
--
ALTER TABLE `message_attachments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `message_read_receipts`
--
ALTER TABLE `message_read_receipts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=67;

--
-- AUTO_INCREMENT for table `parcels`
--
ALTER TABLE `parcels`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `parcel_history`
--
ALTER TABLE `parcel_history`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `properties`
--
ALTER TABLE `properties`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `property_images`
--
ALTER TABLE `property_images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `property_owners`
--
ALTER TABLE `property_owners`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `property_parcel_links`
--
ALTER TABLE `property_parcel_links`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tax_payments`
--
ALTER TABLE `tax_payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=188;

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
-- Constraints for table `administrative_divisions`
--
ALTER TABLE `administrative_divisions`
  ADD CONSTRAINT `fk_adm_parent` FOREIGN KEY (`parent_id`) REFERENCES `administrative_divisions` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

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
  ADD CONSTRAINT `fk_cp_convo` FOREIGN KEY (`conversation_id`) REFERENCES `conversations` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_cp_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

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
-- Constraints for table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `fk_msg_convo` FOREIGN KEY (`conversation_id`) REFERENCES `conversations` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_msg_sender` FOREIGN KEY (`sender_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `message_attachments`
--
ALTER TABLE `message_attachments`
  ADD CONSTRAINT `fk_attach_msg` FOREIGN KEY (`message_id`) REFERENCES `messages` (`id`) ON DELETE CASCADE;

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
  ADD CONSTRAINT `fk_parcel_mapped_by` FOREIGN KEY (`mapped_by`) REFERENCES `users` (`user_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_parcel_owner` FOREIGN KEY (`owner_id`) REFERENCES `property_owners` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_parcel_verified_by` FOREIGN KEY (`verified_by`) REFERENCES `users` (`user_id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `parcel_history`
--
ALTER TABLE `parcel_history`
  ADD CONSTRAINT `fk_hist_owner` FOREIGN KEY (`owner_id`) REFERENCES `property_owners` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_hist_parcel` FOREIGN KEY (`parcel_id`) REFERENCES `parcels` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_hist_user` FOREIGN KEY (`changed_by`) REFERENCES `users` (`user_id`) ON DELETE SET NULL ON UPDATE CASCADE;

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
-- Constraints for table `property_owners`
--
ALTER TABLE `property_owners`
  ADD CONSTRAINT `fk_owner_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `property_parcel_links`
--
ALTER TABLE `property_parcel_links`
  ADD CONSTRAINT `fk_link_parcel` FOREIGN KEY (`parcel_id`) REFERENCES `parcels` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_link_property` FOREIGN KEY (`property_id`) REFERENCES `properties` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tax_payments`
--
ALTER TABLE `tax_payments`
  ADD CONSTRAINT `fk_tax_pay_parcel` FOREIGN KEY (`parcel_id`) REFERENCES `parcels` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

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
