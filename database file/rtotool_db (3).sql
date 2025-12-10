-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 09, 2025 at 02:34 PM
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
-- Database: `rtotool_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `applications`
--

CREATE TABLE `applications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `assigned_to` bigint(20) UNSIGNED DEFAULT NULL,
  `assigned_accessories_manager_id` bigint(20) UNSIGNED DEFAULT NULL,
  `assigned_section_manager_id` bigint(20) UNSIGNED DEFAULT NULL,
  `assigned_billing_manager_id` bigint(20) UNSIGNED DEFAULT NULL,
  `reference_number` varchar(20) DEFAULT NULL,
  `status` enum('draft','submitted','under_review','verified','completed','rejected') NOT NULL DEFAULT 'draft',
  `payment_status` enum('pending','paid','failed','refunded') NOT NULL DEFAULT 'pending',
  `payment_amount` decimal(10,2) DEFAULT NULL,
  `paid_at` timestamp NULL DEFAULT NULL,
  `submitted_at` timestamp NULL DEFAULT NULL,
  `completed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `applications`
--

INSERT INTO `applications` (`id`, `customer_id`, `assigned_to`, `assigned_accessories_manager_id`, `assigned_section_manager_id`, `assigned_billing_manager_id`, `reference_number`, `status`, `payment_status`, `payment_amount`, `paid_at`, `submitted_at`, `completed_at`, `created_at`, `updated_at`) VALUES
(20, 14, 14, 16, NULL, 15, 'APP20251208GNFF', 'completed', 'paid', 8520.00, '2025-12-08 09:51:25', '2025-12-08 08:08:07', '2025-12-08 09:51:25', '2025-12-08 08:05:35', '2025-12-09 11:12:01'),
(22, 14, 14, 16, NULL, 15, 'APP20251209TQR0', 'completed', 'paid', 4560.00, '2025-12-09 05:38:35', '2025-12-09 05:27:03', '2025-12-09 05:38:35', '2025-12-09 05:22:24', '2025-12-09 13:04:17'),
(23, 14, 14, 16, NULL, 15, 'APP20251209XVWC', 'completed', 'paid', 5600.00, '2025-12-09 13:10:43', '2025-12-09 06:23:16', '2025-12-09 13:10:43', '2025-12-09 06:15:42', '2025-12-09 13:10:43');

-- --------------------------------------------------------

--
-- Table structure for table `application_documents`
--

CREATE TABLE `application_documents` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `application_id` bigint(20) UNSIGNED NOT NULL,
  `category` varchar(30) NOT NULL,
  `label` varchar(30) DEFAULT NULL,
  `original_filename` varchar(255) NOT NULL,
  `stored_filename` varchar(255) NOT NULL,
  `file_path` varchar(500) NOT NULL,
  `file_type` varchar(20) NOT NULL,
  `file_size` int(10) UNSIGNED NOT NULL,
  `status` enum('pending','uploaded','verified','rejected') DEFAULT 'pending',
  `rejection_reason` text DEFAULT NULL,
  `verified_at` timestamp NULL DEFAULT NULL,
  `verified_by` bigint(20) UNSIGNED DEFAULT NULL,
  `version` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `parent_document_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `application_documents`
--

INSERT INTO `application_documents` (`id`, `application_id`, `category`, `label`, `original_filename`, `stored_filename`, `file_path`, `file_type`, `file_size`, `status`, `rejection_reason`, `verified_at`, `verified_by`, `version`, `parent_document_id`, `created_at`, `updated_at`) VALUES
(118, 20, 'vehicle_rc', NULL, 'car.jpg', '061b3a01-2f90-49ea-9774-308c5864b949.jpg', 'applications/20/documents/061b3a01-2f90-49ea-9774-308c5864b949.jpg', 'image/jpeg', 11465, 'uploaded', NULL, NULL, NULL, 1, NULL, '2025-12-08 08:05:35', '2025-12-08 08:05:35'),
(119, 20, 'insurance', NULL, 'car.jpg', '1f399d5b-5e1d-4b2e-b35d-485bf84987c5.jpg', 'applications/20/documents/1f399d5b-5e1d-4b2e-b35d-485bf84987c5.jpg', 'image/jpeg', 11465, 'uploaded', NULL, NULL, NULL, 1, NULL, '2025-12-08 08:05:35', '2025-12-08 08:05:35'),
(120, 20, 'pucc', NULL, 'car.jpg', '6dde74e4-6ca3-4010-aa89-0c0d5a99de5d.jpg', 'applications/20/documents/6dde74e4-6ca3-4010-aa89-0c0d5a99de5d.jpg', 'image/jpeg', 11465, 'uploaded', NULL, NULL, NULL, 1, NULL, '2025-12-08 08:05:35', '2025-12-08 08:05:35'),
(121, 20, 'aadhar', NULL, 'car.jpg', '9a031002-545d-44c3-bfa3-45db1ca01507.jpg', 'applications/20/documents/9a031002-545d-44c3-bfa3-45db1ca01507.jpg', 'image/jpeg', 11465, 'uploaded', NULL, NULL, NULL, 1, NULL, '2025-12-08 08:05:35', '2025-12-08 08:05:35'),
(122, 20, 'owner_photo', NULL, 'car.jpg', 'a7d10574-a389-418d-b024-8a62f1d4cd2a.jpg', 'applications/20/documents/a7d10574-a389-418d-b024-8a62f1d4cd2a.jpg', 'image/jpeg', 11465, 'uploaded', NULL, NULL, NULL, 1, NULL, '2025-12-08 08:05:35', '2025-12-08 08:05:35'),
(123, 20, 'driver_photo', NULL, 'car.jpg', 'a0671b61-5136-4901-abd8-7650847c6bb0.jpg', 'applications/20/documents/a0671b61-5136-4901-abd8-7650847c6bb0.jpg', 'image/jpeg', 11465, 'uploaded', NULL, NULL, NULL, 1, NULL, '2025-12-08 08:05:35', '2025-12-08 08:05:35'),
(124, 20, 'tax_receipt', NULL, 'car.jpg', '737e7673-9a37-4028-9dc2-cb39ecd72bff.jpg', 'applications/20/documents/737e7673-9a37-4028-9dc2-cb39ecd72bff.jpg', 'image/jpeg', 11465, 'uploaded', NULL, NULL, NULL, 1, NULL, '2025-12-08 08:05:35', '2025-12-08 08:05:35'),
(125, 20, 'chassis_video', NULL, '240_F_360465490_1KTvPgUAXOmLideKUIMrsCOHOwoht5Mk_ST.mp4', 'bd3e32f4-8024-4d41-b09a-1757342c4599.mp4', 'applications/20/documents/bd3e32f4-8024-4d41-b09a-1757342c4599.mp4', 'video/mp4', 328866, 'uploaded', NULL, NULL, NULL, 1, NULL, '2025-12-08 08:05:35', '2025-12-08 08:05:35'),
(126, 20, 'vehicle_photo', 'front', 'car.jpg', '91f1703a-096e-4a44-9387-6b00075a9aaf.jpg', 'applications/20/documents/91f1703a-096e-4a44-9387-6b00075a9aaf.jpg', 'image/jpeg', 11465, 'uploaded', NULL, NULL, NULL, 1, NULL, '2025-12-08 08:05:35', '2025-12-08 08:05:35'),
(127, 20, 'vehicle_photo', 'back', 'car.jpg', '21b54b42-4730-44d0-b9a5-4cc4b2b8cf41.jpg', 'applications/20/documents/21b54b42-4730-44d0-b9a5-4cc4b2b8cf41.jpg', 'image/jpeg', 11465, 'uploaded', NULL, NULL, NULL, 1, NULL, '2025-12-08 08:05:35', '2025-12-08 08:05:35'),
(128, 20, 'vehicle_photo', 'left_side', 'car.jpg', '671e729e-2196-43ea-b5c3-0c174aaa7824.jpg', 'applications/20/documents/671e729e-2196-43ea-b5c3-0c174aaa7824.jpg', 'image/jpeg', 11465, 'uploaded', NULL, NULL, NULL, 1, NULL, '2025-12-08 08:05:35', '2025-12-08 08:05:35'),
(129, 20, 'vehicle_photo', 'right_side', 'car.jpg', 'c891bdd9-420f-4d8f-8fdf-90466c589f99.jpg', 'applications/20/documents/c891bdd9-420f-4d8f-8fdf-90466c589f99.jpg', 'image/jpeg', 11465, 'uploaded', NULL, NULL, NULL, 1, NULL, '2025-12-08 08:05:35', '2025-12-08 08:05:35'),
(147, 22, 'vehicle_rc', NULL, 'car.jpg', '064166fc-aa79-4667-889d-872906787aa7.jpg', 'applications/22/documents/064166fc-aa79-4667-889d-872906787aa7.jpg', 'image/jpeg', 11465, 'uploaded', NULL, NULL, NULL, 1, NULL, '2025-12-09 05:22:24', '2025-12-09 05:27:03'),
(148, 22, 'insurance', NULL, 'car.jpg', 'a7571be9-8a0c-4653-9769-bde5eb3c08e0.jpg', 'applications/22/documents/a7571be9-8a0c-4653-9769-bde5eb3c08e0.jpg', 'image/jpeg', 11465, 'uploaded', NULL, NULL, NULL, 1, NULL, '2025-12-09 05:22:24', '2025-12-09 05:27:03'),
(149, 22, 'pucc', NULL, 'car.jpg', 'e4711388-5ce9-4912-91d1-66001d680ddd.jpg', 'applications/22/documents/e4711388-5ce9-4912-91d1-66001d680ddd.jpg', 'image/jpeg', 11465, 'uploaded', NULL, NULL, NULL, 1, NULL, '2025-12-09 05:22:24', '2025-12-09 05:27:03'),
(150, 22, 'aadhar', NULL, 'car.jpg', '8f99f924-4524-416e-a598-b29595704770.jpg', 'applications/22/documents/8f99f924-4524-416e-a598-b29595704770.jpg', 'image/jpeg', 11465, 'uploaded', NULL, NULL, NULL, 1, NULL, '2025-12-09 05:22:24', '2025-12-09 05:27:03'),
(151, 22, 'owner_photo', NULL, 'car.jpg', '30f6b969-e290-48e2-a41c-364d13c1bdc5.jpg', 'applications/22/documents/30f6b969-e290-48e2-a41c-364d13c1bdc5.jpg', 'image/jpeg', 11465, 'uploaded', NULL, NULL, NULL, 1, NULL, '2025-12-09 05:22:24', '2025-12-09 05:27:03'),
(152, 22, 'driver_photo', NULL, 'car.jpg', '53b6f28e-a598-4ff1-9156-3fcaafce88bf.jpg', 'applications/22/documents/53b6f28e-a598-4ff1-9156-3fcaafce88bf.jpg', 'image/jpeg', 11465, 'uploaded', NULL, NULL, NULL, 1, NULL, '2025-12-09 05:22:24', '2025-12-09 05:27:03'),
(153, 22, 'tax_receipt', NULL, 'car.jpg', '7973527d-08e1-4e47-b457-ce8a3e42c9ce.jpg', 'applications/22/documents/7973527d-08e1-4e47-b457-ce8a3e42c9ce.jpg', 'image/jpeg', 11465, 'uploaded', NULL, NULL, NULL, 1, NULL, '2025-12-09 05:22:24', '2025-12-09 05:27:03'),
(154, 22, 'chassis_video', NULL, '240_F_360465490_1KTvPgUAXOmLideKUIMrsCOHOwoht5Mk_ST.mp4', 'f5a3c15f-0625-438a-97ad-8b67b914929a.mp4', 'applications/22/documents/f5a3c15f-0625-438a-97ad-8b67b914929a.mp4', 'video/mp4', 328866, 'uploaded', NULL, NULL, NULL, 1, NULL, '2025-12-09 05:22:24', '2025-12-09 05:27:03'),
(155, 22, 'fitness_certificate', NULL, 'car.jpg', 'f8df2b4e-2747-4990-87f8-95c732f8a8d8.jpg', 'applications/22/documents/f8df2b4e-2747-4990-87f8-95c732f8a8d8.jpg', 'image/jpeg', 11465, 'uploaded', NULL, NULL, NULL, 1, NULL, '2025-12-09 05:22:24', '2025-12-09 05:27:03'),
(156, 22, 'gps_certificate', NULL, 'car.jpg', '3be57aec-6393-4d1c-bcaf-846ff2f0116d.jpg', 'applications/22/documents/3be57aec-6393-4d1c-bcaf-846ff2f0116d.jpg', 'image/jpeg', 11465, 'uploaded', NULL, NULL, NULL, 1, NULL, '2025-12-09 05:22:24', '2025-12-09 05:27:03'),
(157, 22, 'speed_control_certificate', NULL, 'car.jpg', '1d0b1c79-7622-4ed8-b039-6b6c2c524550.jpg', 'applications/22/documents/1d0b1c79-7622-4ed8-b039-6b6c2c524550.jpg', 'image/jpeg', 11465, 'uploaded', NULL, NULL, NULL, 1, NULL, '2025-12-09 05:22:24', '2025-12-09 05:27:03'),
(158, 22, 'old_fitness_certificate', NULL, 'car.jpg', '6254a2e0-291f-41c0-8243-57483f76bef8.jpg', 'applications/22/documents/6254a2e0-291f-41c0-8243-57483f76bef8.jpg', 'image/jpeg', 11465, 'uploaded', NULL, NULL, NULL, 1, NULL, '2025-12-09 05:22:24', '2025-12-09 05:27:03'),
(159, 22, 'chassis_photo', NULL, 'car.jpg', 'f63f42fb-3ebc-4123-a700-89508cde14af.jpg', 'applications/22/documents/f63f42fb-3ebc-4123-a700-89508cde14af.jpg', 'image/jpeg', 11465, 'uploaded', NULL, NULL, NULL, 1, NULL, '2025-12-09 05:22:24', '2025-12-09 05:27:03'),
(160, 22, 'vehicle_photo', 'front', 'car.jpg', '79574ded-6a26-4bf3-b066-c711dc9c8e91.jpg', 'applications/22/documents/79574ded-6a26-4bf3-b066-c711dc9c8e91.jpg', 'image/jpeg', 11465, 'uploaded', NULL, NULL, NULL, 1, NULL, '2025-12-09 05:22:24', '2025-12-09 05:27:03'),
(161, 22, 'vehicle_photo', 'back', 'car.jpg', '355304b0-ad1d-4105-889e-e340c1499fb5.jpg', 'applications/22/documents/355304b0-ad1d-4105-889e-e340c1499fb5.jpg', 'image/jpeg', 11465, 'uploaded', NULL, NULL, NULL, 1, NULL, '2025-12-09 05:22:24', '2025-12-09 05:27:03'),
(162, 22, 'vehicle_photo', 'left_side', 'car.jpg', 'e5670b37-ff4c-4eed-b27d-d3d22c25d83a.jpg', 'applications/22/documents/e5670b37-ff4c-4eed-b27d-d3d22c25d83a.jpg', 'image/jpeg', 11465, 'uploaded', NULL, NULL, NULL, 1, NULL, '2025-12-09 05:22:24', '2025-12-09 05:27:03'),
(163, 22, 'vehicle_photo', 'right_side', 'car.jpg', '1a2fe669-af23-460b-a650-09eff7007af8.jpg', 'applications/22/documents/1a2fe669-af23-460b-a650-09eff7007af8.jpg', 'image/jpeg', 11465, 'uploaded', NULL, NULL, NULL, 1, NULL, '2025-12-09 05:22:24', '2025-12-09 05:27:03'),
(164, 23, 'vehicle_rc', NULL, 'car.jpg', '69bb428d-4167-40e4-8909-7b86a690fa09.jpg', 'applications/23/documents/69bb428d-4167-40e4-8909-7b86a690fa09.jpg', 'image/jpeg', 11465, 'uploaded', NULL, NULL, NULL, 1, NULL, '2025-12-09 06:15:42', '2025-12-09 06:23:16'),
(165, 23, 'insurance', NULL, 'car.jpg', 'c7994916-9bcf-46e0-9264-e2879b1828ba.jpg', 'applications/23/documents/c7994916-9bcf-46e0-9264-e2879b1828ba.jpg', 'image/jpeg', 11465, 'uploaded', NULL, NULL, NULL, 1, NULL, '2025-12-09 06:15:42', '2025-12-09 06:23:16'),
(166, 23, 'pucc', NULL, 'car.jpg', '5c3dc8fb-2606-4ca4-8f8d-9d969b36def7.jpg', 'applications/23/documents/5c3dc8fb-2606-4ca4-8f8d-9d969b36def7.jpg', 'image/jpeg', 11465, 'uploaded', NULL, NULL, NULL, 1, NULL, '2025-12-09 06:15:42', '2025-12-09 06:23:16'),
(167, 23, 'aadhar', NULL, 'car.jpg', 'afc2243e-3dea-4f01-be03-e36782638e66.jpg', 'applications/23/documents/afc2243e-3dea-4f01-be03-e36782638e66.jpg', 'image/jpeg', 11465, 'uploaded', NULL, NULL, NULL, 1, NULL, '2025-12-09 06:15:42', '2025-12-09 06:23:16'),
(168, 23, 'owner_photo', NULL, 'car.jpg', '1d432731-578d-426f-9386-8da2e936fbf0.jpg', 'applications/23/documents/1d432731-578d-426f-9386-8da2e936fbf0.jpg', 'image/jpeg', 11465, 'uploaded', NULL, NULL, NULL, 1, NULL, '2025-12-09 06:15:42', '2025-12-09 06:23:16'),
(169, 23, 'driver_photo', NULL, 'car.jpg', '257d0b85-7b22-4f64-b4d6-b5fbeed0a8b5.jpg', 'applications/23/documents/257d0b85-7b22-4f64-b4d6-b5fbeed0a8b5.jpg', 'image/jpeg', 11465, 'uploaded', NULL, NULL, NULL, 1, NULL, '2025-12-09 06:15:42', '2025-12-09 06:23:16'),
(170, 23, 'tax_receipt', NULL, 'car.jpg', 'a4ce26a6-0225-4d4e-b58c-40b049b321cc.jpg', 'applications/23/documents/a4ce26a6-0225-4d4e-b58c-40b049b321cc.jpg', 'image/jpeg', 11465, 'uploaded', NULL, NULL, NULL, 1, NULL, '2025-12-09 06:15:42', '2025-12-09 06:23:16'),
(171, 23, 'chassis_video', NULL, '240_F_360465490_1KTvPgUAXOmLideKUIMrsCOHOwoht5Mk_ST.mp4', 'e3aca70b-8b1a-45e0-a4f5-7886a6ef6438.mp4', 'applications/23/documents/e3aca70b-8b1a-45e0-a4f5-7886a6ef6438.mp4', 'video/mp4', 328866, 'uploaded', NULL, NULL, NULL, 1, NULL, '2025-12-09 06:15:43', '2025-12-09 06:23:16'),
(172, 23, 'fitness_certificate', NULL, 'car.jpg', 'be6a867e-9433-44ba-aedf-7521612ac7c3.jpg', 'applications/23/documents/be6a867e-9433-44ba-aedf-7521612ac7c3.jpg', 'image/jpeg', 11465, 'uploaded', NULL, NULL, NULL, 1, NULL, '2025-12-09 06:15:43', '2025-12-09 06:23:16'),
(173, 23, 'gps_certificate', NULL, 'car.jpg', '710029d9-feef-4619-a586-924c44cae254.jpg', 'applications/23/documents/710029d9-feef-4619-a586-924c44cae254.jpg', 'image/jpeg', 11465, 'uploaded', NULL, NULL, NULL, 1, NULL, '2025-12-09 06:15:43', '2025-12-09 06:23:16'),
(174, 23, 'speed_control_certificate', NULL, 'car.jpg', 'e1627829-c2a0-4df1-b0b8-60ee088f32bd.jpg', 'applications/23/documents/e1627829-c2a0-4df1-b0b8-60ee088f32bd.jpg', 'image/jpeg', 11465, 'uploaded', NULL, NULL, NULL, 1, NULL, '2025-12-09 06:15:43', '2025-12-09 06:23:16'),
(175, 23, 'old_fitness_certificate', NULL, 'car.jpg', 'dfbb79ad-926e-4af0-800d-d7eebf136a21.jpg', 'applications/23/documents/dfbb79ad-926e-4af0-800d-d7eebf136a21.jpg', 'image/jpeg', 11465, 'uploaded', NULL, NULL, NULL, 1, NULL, '2025-12-09 06:15:43', '2025-12-09 06:23:16'),
(176, 23, 'chassis_photo', NULL, 'car.jpg', '84c46ec6-4747-47ea-af93-520aeaec8b64.jpg', 'applications/23/documents/84c46ec6-4747-47ea-af93-520aeaec8b64.jpg', 'image/jpeg', 11465, 'uploaded', NULL, NULL, NULL, 1, NULL, '2025-12-09 06:15:43', '2025-12-09 06:23:16'),
(177, 23, 'vehicle_photo', 'front', 'car.jpg', 'ccaa9e7c-5b14-4cc2-831e-0b7edf7050ae.jpg', 'applications/23/documents/ccaa9e7c-5b14-4cc2-831e-0b7edf7050ae.jpg', 'image/jpeg', 11465, 'uploaded', NULL, NULL, NULL, 1, NULL, '2025-12-09 06:15:43', '2025-12-09 06:23:16'),
(178, 23, 'vehicle_photo', 'back', 'car.jpg', 'e6d75633-acf6-4d3b-8bae-b32dcfa85f0d.jpg', 'applications/23/documents/e6d75633-acf6-4d3b-8bae-b32dcfa85f0d.jpg', 'image/jpeg', 11465, 'uploaded', NULL, NULL, NULL, 1, NULL, '2025-12-09 06:15:43', '2025-12-09 06:23:16'),
(179, 23, 'vehicle_photo', 'left_side', 'car.jpg', 'd1f4d6fd-8f83-4872-9fca-650136169dba.jpg', 'applications/23/documents/d1f4d6fd-8f83-4872-9fca-650136169dba.jpg', 'image/jpeg', 11465, 'uploaded', NULL, NULL, NULL, 1, NULL, '2025-12-09 06:15:43', '2025-12-09 06:23:16'),
(180, 23, 'vehicle_photo', 'right_side', 'car.jpg', '74eb4781-6a16-4dd2-882f-282250319adf.jpg', 'applications/23/documents/74eb4781-6a16-4dd2-882f-282250319adf.jpg', 'image/jpeg', 11465, 'uploaded', NULL, NULL, NULL, 1, NULL, '2025-12-09 06:15:43', '2025-12-09 06:23:16');

-- --------------------------------------------------------

--
-- Table structure for table `application_section_assignments`
--

CREATE TABLE `application_section_assignments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `application_id` bigint(20) UNSIGNED NOT NULL,
  `section_manager_id` bigint(20) UNSIGNED NOT NULL,
  `assigned_by` bigint(20) UNSIGNED DEFAULT NULL,
  `status` enum('pending','in_progress','completed','rejected') NOT NULL DEFAULT 'pending',
  `notes` text DEFAULT NULL,
  `completed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `application_section_assignments`
--

INSERT INTO `application_section_assignments` (`id`, `application_id`, `section_manager_id`, `assigned_by`, `status`, `notes`, `completed_at`, `created_at`, `updated_at`) VALUES
(26, 20, 28, 16, 'pending', NULL, NULL, '2025-12-08 09:50:33', '2025-12-08 09:50:33'),
(27, 20, 29, 16, 'pending', NULL, NULL, '2025-12-08 09:50:33', '2025-12-08 09:50:33'),
(28, 20, 30, 16, 'pending', NULL, NULL, '2025-12-08 09:50:33', '2025-12-08 09:50:33'),
(29, 20, 31, 16, 'pending', NULL, NULL, '2025-12-08 09:50:33', '2025-12-08 09:50:33'),
(30, 20, 32, 16, 'pending', NULL, NULL, '2025-12-08 09:50:33', '2025-12-08 09:50:33'),
(31, 20, 33, 16, 'pending', NULL, NULL, '2025-12-08 09:50:33', '2025-12-08 09:50:33'),
(32, 22, 28, 16, 'pending', NULL, NULL, '2025-12-09 05:28:44', '2025-12-09 05:28:44'),
(33, 22, 29, 16, 'pending', NULL, NULL, '2025-12-09 05:28:44', '2025-12-09 05:28:44'),
(34, 22, 30, 16, 'pending', NULL, NULL, '2025-12-09 05:28:44', '2025-12-09 05:28:44'),
(35, 22, 31, 16, 'pending', NULL, NULL, '2025-12-09 05:28:44', '2025-12-09 05:28:44'),
(36, 22, 32, 16, 'pending', NULL, NULL, '2025-12-09 05:28:44', '2025-12-09 05:28:44'),
(37, 22, 33, 16, 'pending', NULL, NULL, '2025-12-09 05:28:44', '2025-12-09 05:28:44'),
(38, 23, 28, 16, 'pending', NULL, NULL, '2025-12-09 06:27:48', '2025-12-09 06:27:48'),
(39, 23, 29, 16, 'pending', NULL, NULL, '2025-12-09 06:27:48', '2025-12-09 06:27:48'),
(40, 23, 30, 16, 'pending', NULL, NULL, '2025-12-09 06:27:48', '2025-12-09 06:27:48'),
(41, 23, 31, 16, 'pending', NULL, NULL, '2025-12-09 06:27:48', '2025-12-09 06:27:48'),
(42, 23, 32, 16, 'pending', NULL, NULL, '2025-12-09 06:27:48', '2025-12-09 06:27:48'),
(43, 23, 33, 16, 'pending', NULL, NULL, '2025-12-09 06:27:48', '2025-12-09 06:27:48');

-- --------------------------------------------------------

--
-- Table structure for table `application_status_history`
--

CREATE TABLE `application_status_history` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `application_id` bigint(20) UNSIGNED NOT NULL,
  `from_status` varchar(20) DEFAULT NULL,
  `to_status` varchar(20) NOT NULL,
  `changed_by` bigint(20) UNSIGNED DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `application_status_history`
--

INSERT INTO `application_status_history` (`id`, `application_id`, `from_status`, `to_status`, `changed_by`, `notes`, `created_at`) VALUES
(101, 20, NULL, 'draft', 14, NULL, '2025-12-08 08:05:35'),
(102, 20, 'draft', 'submitted', 14, NULL, '2025-12-08 08:08:07'),
(103, 20, 'submitted', 'under_review', 14, 'Assigned to Accessories Manager: Accessories Manager', '2025-12-08 09:49:34'),
(104, 20, 'under_review', 'under_review', 16, 'Assigned to Section Managers: Fitness Section, GPS Section, Speed Cam Section, Reflective Tape Section, Fire Cylinder Section, First Aid Section', '2025-12-08 09:50:33'),
(105, 20, 'under_review', 'verified', 16, 'Sent to Billing Manager: Billing Manager for payment processing', '2025-12-08 09:50:58'),
(106, 20, 'verified', 'completed', 15, 'Payment of ₹8520.00 received', '2025-12-08 09:51:25'),
(108, 22, NULL, 'draft', 14, NULL, '2025-12-09 05:22:24'),
(110, 22, 'draft', 'submitted', 14, NULL, '2025-12-09 05:27:03'),
(111, 22, 'submitted', 'under_review', 14, 'Assigned to Accessories Manager: Accessories Manager', '2025-12-09 05:27:10'),
(112, 22, 'under_review', 'under_review', 16, 'Assigned to Section Managers: Fitness Section, GPS Section, Speed Cam Section, Reflective Tape Section, Fire Cylinder Section, First Aid Section', '2025-12-09 05:28:44'),
(113, 22, 'under_review', 'verified', 16, 'Sent to Billing Manager: Billing Manager for payment processing', '2025-12-09 05:28:58'),
(114, 22, 'verified', 'verified', 15, 'Payment failed. Reason: Payment Failed', '2025-12-09 05:31:02'),
(115, 22, 'verified', 'verified', 16, 'Unassigned from Billing Manager: Billing Manager', '2025-12-09 05:32:21'),
(116, 22, 'verified', 'verified', 16, 'Sent to Billing Manager: Billing Manager for payment processing', '2025-12-09 05:32:29'),
(117, 22, 'verified', 'completed', 15, 'Payment of ₹4560.00 received', '2025-12-09 05:38:35'),
(118, 23, NULL, 'draft', 14, NULL, '2025-12-09 06:15:42'),
(119, 23, 'draft', 'submitted', 14, NULL, '2025-12-09 06:23:16'),
(120, 23, 'submitted', 'under_review', 14, 'Assigned to Accessories Manager: Accessories Manager', '2025-12-09 06:23:27'),
(121, 23, 'under_review', 'under_review', 16, 'Assigned to Section Managers: Fitness Section, GPS Section, Speed Cam Section, Reflective Tape Section, Fire Cylinder Section, First Aid Section', '2025-12-09 06:27:48'),
(122, 23, 'under_review', 'verified', 16, 'Sent to Billing Manager: Billing Manager for payment processing', '2025-12-09 06:28:28'),
(123, 23, 'verified', 'completed', 15, 'Payment of ₹5600.00 received', '2025-12-09 10:22:07'),
(124, 23, 'completed', 'completed', 16, 'Unassigned from Billing Manager: Billing Manager', '2025-12-09 13:09:40'),
(125, 23, 'completed', 'verified', 16, 'Sent to Billing Manager: Billing Manager for payment processing', '2025-12-09 13:10:04'),
(126, 23, 'verified', 'completed', 15, 'Payment of ₹5600.00 received', '2025-12-09 13:10:43');

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `action` varchar(255) NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `details` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `audit_logs`
--

INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `ip_address`, `details`, `created_at`) VALUES
(1, 1, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-11-28 05:43:44'),
(2, 1, 'logout', '127.0.0.1', NULL, '2025-11-28 05:44:13'),
(3, NULL, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-11-28 05:45:04'),
(4, NULL, 'logout', '127.0.0.1', NULL, '2025-11-28 05:45:28'),
(5, NULL, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-11-28 05:47:20'),
(6, NULL, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-11-28 23:12:16'),
(7, NULL, 'logout', '127.0.0.1', NULL, '2025-11-28 23:23:58'),
(8, 1, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-11-28 23:24:08'),
(9, 1, 'logout', '127.0.0.1', NULL, '2025-11-28 23:24:21'),
(10, NULL, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-11-28 23:24:33'),
(11, NULL, 'logout', '127.0.0.1', NULL, '2025-11-29 00:16:34'),
(12, 1, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-11-29 00:17:22'),
(13, 1, 'logout', '127.0.0.1', NULL, '2025-11-29 00:17:37'),
(14, NULL, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-11-29 00:17:46'),
(15, NULL, 'logout', '127.0.0.1', NULL, '2025-11-29 04:37:19'),
(16, NULL, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-11-29 04:37:36'),
(17, NULL, 'logout', '127.0.0.1', NULL, '2025-11-29 04:38:00'),
(18, NULL, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-11-29 04:38:04'),
(19, NULL, 'logout', '127.0.0.1', NULL, '2025-11-29 04:38:09'),
(20, NULL, 'account_created', '127.0.0.1', '{\"role\":\"customer\"}', '2025-11-29 04:40:40'),
(21, NULL, 'login_failed', '127.0.0.1', '{\"email\":\"ypanwar454@rtotool.com\"}', '2025-11-29 04:40:50'),
(22, NULL, 'login_failed', '127.0.0.1', '{\"email\":\"ypanwar454@rtotool.com\"}', '2025-11-29 04:40:59'),
(23, NULL, 'login_failed', '127.0.0.1', '{\"email\":\"ypanwar454@rtotool.com\"}', '2025-11-29 04:42:32'),
(24, NULL, 'login_failed', '127.0.0.1', '{\"email\":\"ypanwar454@rtotool.com\"}', '2025-11-29 04:42:43'),
(25, NULL, 'login_failed', '127.0.0.1', '{\"email\":\"ypanwar454@rtotool.com\"}', '2025-11-29 04:43:03'),
(26, NULL, 'account_created', '127.0.0.1', '{\"role\":\"customer\"}', '2025-11-29 04:51:29'),
(27, NULL, 'login_failed', '127.0.0.1', '{\"email\":\"harsh454@rtotool.com\"}', '2025-11-29 04:52:03'),
(28, NULL, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-11-29 04:53:42'),
(29, NULL, 'logout', '127.0.0.1', NULL, '2025-11-29 04:54:46'),
(30, NULL, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-11-29 04:55:24'),
(31, NULL, 'logout', '127.0.0.1', NULL, '2025-11-29 04:55:29'),
(32, NULL, 'account_created', '127.0.0.1', '{\"role\":\"customer\"}', '2025-11-29 05:00:23'),
(33, NULL, 'login_failed', '127.0.0.1', '{\"email\":\"yashpanwar.gms@gmail.com\"}', '2025-11-29 05:04:21'),
(34, NULL, 'login_failed', '127.0.0.1', '{\"email\":\"yashpanwar.gms@gmail.com\"}', '2025-11-29 05:04:43'),
(35, NULL, 'login_failed', '127.0.0.1', '{\"email\":\"yashpanwar.gms@gmail.com\"}', '2025-11-29 05:05:00'),
(36, NULL, 'login_failed', '127.0.0.1', '{\"email\":\"yashpanwar.gms@gmail.com\"}', '2025-11-29 05:05:02'),
(37, NULL, 'account_created', '127.0.0.1', '{\"role\":\"customer\"}', '2025-11-29 05:06:26'),
(38, NULL, 'account_created', '127.0.0.1', '{\"role\":\"customer\"}', '2025-11-29 05:08:27'),
(39, NULL, 'account_created', '127.0.0.1', '{\"role\":\"customer\"}', '2025-11-29 05:34:07'),
(40, NULL, 'account_created', '127.0.0.1', '{\"role\":\"customer\"}', '2025-11-29 05:37:27'),
(41, NULL, 'account_created', '127.0.0.1', '{\"role\":\"customer\"}', '2025-11-29 05:41:33'),
(42, NULL, 'account_created', '127.0.0.1', '{\"role\":\"customer\"}', '2025-11-29 05:50:36'),
(43, NULL, 'email_verified', '127.0.0.1', NULL, '2025-11-29 05:53:10'),
(44, NULL, 'login_failed', '127.0.0.1', '{\"email\":\"yashpanwar.gms@gmail.com\"}', '2025-11-29 05:53:14'),
(45, NULL, 'login_failed', '127.0.0.1', '{\"email\":\"vaibhavdhama.gms@gmail.com\"}', '2025-11-29 05:53:56'),
(46, NULL, 'password_change', '127.0.0.1', NULL, '2025-11-29 05:56:04'),
(47, NULL, 'password_reset', '127.0.0.1', NULL, '2025-11-29 05:56:04'),
(48, NULL, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-11-29 05:56:14'),
(49, NULL, 'logout', '127.0.0.1', NULL, '2025-11-29 06:00:00'),
(50, NULL, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-11-29 06:00:33'),
(51, NULL, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-11-30 07:15:22'),
(52, NULL, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-11-30 22:52:33'),
(53, NULL, 'logout', '127.0.0.1', NULL, '2025-11-30 22:56:20'),
(54, NULL, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-11-30 22:56:37'),
(55, NULL, 'logout', '127.0.0.1', NULL, '2025-11-30 23:19:04'),
(56, 12, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-11-30 23:22:43'),
(57, 12, 'logout', '127.0.0.1', NULL, '2025-11-30 23:27:45'),
(58, NULL, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-11-30 23:28:07'),
(59, NULL, 'logout', '127.0.0.1', NULL, '2025-11-30 23:28:22'),
(60, 1, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-11-30 23:28:42'),
(61, 1, 'logout', '127.0.0.1', NULL, '2025-11-30 23:29:00'),
(62, 14, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-11-30 23:29:19'),
(63, 14, 'logout', '127.0.0.1', NULL, '2025-11-30 23:29:26'),
(64, 15, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-11-30 23:29:43'),
(65, 15, 'logout', '127.0.0.1', NULL, '2025-11-30 23:30:05'),
(66, 16, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-11-30 23:30:11'),
(67, 16, 'logout', '127.0.0.1', NULL, '2025-11-30 23:30:17'),
(68, NULL, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-11-30 23:30:34'),
(69, NULL, 'logout', '127.0.0.1', NULL, '2025-11-30 23:33:06'),
(70, NULL, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-11-30 23:33:20'),
(71, NULL, 'logout', '127.0.0.1', NULL, '2025-11-30 23:33:28'),
(72, 12, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-11-30 23:34:01'),
(73, NULL, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-01 00:25:18'),
(74, 12, 'logout', '127.0.0.1', NULL, '2025-12-01 08:19:59'),
(75, NULL, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-01 08:20:11'),
(76, NULL, 'logout', '127.0.0.1', NULL, '2025-12-01 08:21:01'),
(77, NULL, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-01 08:21:11'),
(78, NULL, 'logout', '127.0.0.1', NULL, '2025-12-01 08:21:59'),
(79, NULL, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-01 08:23:22'),
(80, NULL, 'profile_update', '127.0.0.1', '{\"updated_fields\":[\"name\",\"phone\",\"address\"]}', '2025-12-01 08:25:04'),
(81, NULL, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-01 09:19:58'),
(82, NULL, 'logout', '127.0.0.1', NULL, '2025-12-01 09:20:27'),
(83, 12, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-01 09:20:42'),
(84, NULL, 'logout', '127.0.0.1', NULL, '2025-12-01 09:32:53'),
(85, NULL, 'account_created', '127.0.0.1', '{\"role\":\"customer\"}', '2025-12-01 09:34:29'),
(86, NULL, 'email_verified', '127.0.0.1', NULL, '2025-12-01 09:52:45'),
(87, NULL, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-01 09:53:56'),
(88, NULL, 'logout', '127.0.0.1', NULL, '2025-12-01 09:54:08'),
(89, NULL, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-01 10:02:57'),
(90, NULL, 'profile_update', '127.0.0.1', '{\"updated_fields\":[\"name\",\"phone\",\"address\",\"pincode\",\"profile_completed\"]}', '2025-12-01 10:41:55'),
(91, NULL, 'profile_update', '127.0.0.1', '{\"updated_fields\":[\"name\",\"phone\",\"address\",\"pincode\",\"profile_completed\"]}', '2025-12-01 10:42:31'),
(92, NULL, 'profile_update', '127.0.0.1', '{\"updated_fields\":[\"name\",\"phone\",\"address\",\"state_id\",\"district_id\",\"pincode\",\"profile_completed\"]}', '2025-12-01 10:57:54'),
(93, NULL, 'profile_update', '127.0.0.1', '{\"updated_fields\":[\"name\",\"phone\",\"address\",\"state_id\",\"district_id\",\"pincode\",\"profile_completed\"]}', '2025-12-01 11:07:23'),
(94, NULL, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-01 13:11:43'),
(95, NULL, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-02 05:09:59'),
(96, 12, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-02 05:10:22'),
(97, NULL, 'logout', '127.0.0.1', NULL, '2025-12-02 05:48:35'),
(98, NULL, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-02 05:49:03'),
(99, NULL, 'logout', '127.0.0.1', NULL, '2025-12-02 05:55:16'),
(100, NULL, 'login_failed', '127.0.0.1', '{\"email\":\"ypanwar454@rtotool.com\"}', '2025-12-02 05:55:26'),
(101, NULL, 'login_failed', '127.0.0.1', '{\"email\":\"yashpanwar.gms@gmail.com\"}', '2025-12-02 05:56:05'),
(102, NULL, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-02 05:59:35'),
(103, NULL, 'logout', '127.0.0.1', NULL, '2025-12-02 05:59:44'),
(104, NULL, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-02 05:59:53'),
(105, NULL, 'profile_update', '127.0.0.1', '{\"updated_fields\":[\"name\",\"phone\",\"address\",\"state_id\",\"district_id\",\"pincode\",\"profile_completed\"]}', '2025-12-02 06:04:56'),
(106, NULL, 'profile_update', '127.0.0.1', '{\"updated_fields\":[\"name\",\"phone\",\"address\",\"state_id\",\"district_id\",\"pincode\",\"profile_completed\"]}', '2025-12-02 06:05:17'),
(107, NULL, 'profile_update', '127.0.0.1', '{\"updated_fields\":[\"name\",\"phone\",\"address\",\"state_id\",\"district_id\",\"pincode\",\"profile_completed\"]}', '2025-12-02 06:05:18'),
(108, NULL, 'logout', '127.0.0.1', NULL, '2025-12-02 06:08:37'),
(109, NULL, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-02 06:08:47'),
(110, NULL, 'profile_update', '127.0.0.1', '{\"updated_fields\":[\"name\",\"phone\",\"address\",\"state_id\",\"district_id\",\"pincode\",\"profile_completed\"]}', '2025-12-02 06:10:20'),
(111, NULL, 'profile_update', '127.0.0.1', '{\"updated_fields\":[\"name\",\"phone\",\"address\",\"state_id\",\"district_id\",\"pincode\",\"profile_completed\"]}', '2025-12-02 06:14:47'),
(112, NULL, 'logout', '127.0.0.1', NULL, '2025-12-02 06:26:37'),
(113, NULL, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-02 06:26:46'),
(114, NULL, 'logout', '127.0.0.1', NULL, '2025-12-02 07:31:51'),
(115, NULL, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-02 07:32:38'),
(116, NULL, 'profile_update', '127.0.0.1', '{\"updated_fields\":[\"name\",\"phone\",\"address\",\"state_id\",\"district_id\",\"pincode\",\"profile_completed\"]}', '2025-12-02 07:36:09'),
(117, NULL, 'logout', '127.0.0.1', NULL, '2025-12-02 07:44:49'),
(118, NULL, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-02 07:46:14'),
(119, NULL, 'profile_update', '127.0.0.1', '{\"updated_fields\":[\"name\",\"phone\",\"address\",\"state_id\",\"district_id\",\"pincode\"]}', '2025-12-02 07:46:38'),
(120, NULL, 'logout', '127.0.0.1', NULL, '2025-12-02 07:59:36'),
(121, 1, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-02 07:59:48'),
(122, 1, 'logout', '127.0.0.1', NULL, '2025-12-02 08:00:11'),
(123, NULL, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-02 08:19:05'),
(124, NULL, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-02 08:19:05'),
(125, NULL, 'logout', '127.0.0.1', NULL, '2025-12-02 09:36:09'),
(126, 22, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-02 09:36:23'),
(127, 22, 'profile_update', '127.0.0.1', '{\"updated_fields\":[\"name\",\"phone\",\"address\",\"state_id\",\"district_id\",\"pincode\",\"profile_completed\"]}', '2025-12-02 09:38:26'),
(128, 22, 'logout', '127.0.0.1', NULL, '2025-12-02 09:42:36'),
(129, NULL, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-02 09:44:28'),
(130, NULL, 'profile_update', '127.0.0.1', '{\"updated_fields\":[\"name\",\"phone\",\"address\",\"state_id\",\"district_id\",\"pincode\",\"profile_completed\"]}', '2025-12-02 09:45:56'),
(131, NULL, 'logout', '127.0.0.1', NULL, '2025-12-02 10:48:18'),
(132, 14, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-02 10:48:27'),
(133, 14, 'logout', '127.0.0.1', NULL, '2025-12-02 11:18:08'),
(134, NULL, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-02 11:18:13'),
(135, NULL, 'logout', '127.0.0.1', NULL, '2025-12-02 11:18:41'),
(136, 14, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-02 11:18:51'),
(137, 12, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-03 04:23:16'),
(138, 14, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-03 04:24:40'),
(139, 12, 'logout', '127.0.0.1', NULL, '2025-12-03 06:03:21'),
(140, 12, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-03 06:03:29'),
(141, 14, 'logout', '127.0.0.1', NULL, '2025-12-03 06:04:42'),
(142, 12, 'logout', '127.0.0.1', NULL, '2025-12-03 06:14:31'),
(143, 23, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-03 06:14:36'),
(144, 23, 'logout', '127.0.0.1', NULL, '2025-12-03 06:16:24'),
(145, 23, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-03 06:17:11'),
(146, 23, 'logout', '127.0.0.1', NULL, '2025-12-03 06:32:55'),
(147, 23, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-03 06:32:58'),
(148, 23, 'logout', '127.0.0.1', NULL, '2025-12-03 06:40:04'),
(149, 12, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-03 06:40:17'),
(150, 12, 'logout', '127.0.0.1', NULL, '2025-12-03 07:42:05'),
(151, NULL, 'login_failed', '127.0.0.1', '{\"email\":\"partner@rtotool.com\"}', '2025-12-03 07:42:18'),
(152, 23, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-03 07:42:56'),
(153, 23, 'logout', '127.0.0.1', NULL, '2025-12-03 07:51:09'),
(154, 1, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-03 07:51:29'),
(155, 24, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-03 07:52:54'),
(156, 12, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-03 07:54:13'),
(157, 12, 'logout', '127.0.0.1', NULL, '2025-12-03 07:54:17'),
(158, 23, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-03 07:54:22'),
(159, 23, 'logout', '127.0.0.1', NULL, '2025-12-03 07:54:26'),
(160, 14, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-03 07:54:32'),
(161, 14, 'logout', '127.0.0.1', NULL, '2025-12-03 07:54:39'),
(162, 24, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-03 07:54:59'),
(163, 12, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-03 07:57:14'),
(164, 12, 'logout', '127.0.0.1', NULL, '2025-12-03 07:58:18'),
(165, 1, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-03 07:58:29'),
(166, 1, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-03 08:05:10'),
(167, 1, 'logout', '127.0.0.1', NULL, '2025-12-03 08:06:05'),
(168, 24, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-03 08:06:12'),
(169, 24, 'logout', '127.0.0.1', NULL, '2025-12-03 08:07:01'),
(170, 15, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-03 08:07:11'),
(171, 15, 'logout', '127.0.0.1', NULL, '2025-12-03 08:07:34'),
(172, 12, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-03 08:08:01'),
(173, 12, 'logout', '127.0.0.1', NULL, '2025-12-03 08:15:29'),
(174, 22, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-03 08:19:17'),
(175, 22, 'logout', '127.0.0.1', NULL, '2025-12-03 08:20:40'),
(176, 12, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-03 08:20:46'),
(177, 12, 'logout', '127.0.0.1', NULL, '2025-12-03 08:20:54'),
(178, 23, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-03 08:21:02'),
(179, 23, 'logout', '127.0.0.1', NULL, '2025-12-03 08:29:33'),
(180, 12, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-03 08:29:39'),
(181, 1, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-03 09:26:35'),
(182, 1, 'profile_update', '127.0.0.1', '{\"updated_fields\":[\"name\",\"phone\",\"address\",\"state_id\",\"district_id\",\"pincode\"]}', '2025-12-03 09:26:51'),
(183, 1, 'logout', '127.0.0.1', NULL, '2025-12-03 09:27:03'),
(184, 12, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-03 09:27:15'),
(185, 12, 'logout', '127.0.0.1', NULL, '2025-12-03 09:27:36'),
(186, 23, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-03 09:27:44'),
(187, 23, 'logout', '127.0.0.1', NULL, '2025-12-03 09:29:41'),
(188, 23, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-03 09:32:43'),
(189, 23, 'profile_update', '127.0.0.1', '{\"updated_fields\":[\"name\",\"phone\",\"address\",\"state_id\",\"district_id\",\"pincode\"]}', '2025-12-03 09:33:50'),
(190, 23, 'logout', '127.0.0.1', NULL, '2025-12-03 09:36:00'),
(191, 14, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-03 09:36:10'),
(192, 14, 'logout', '127.0.0.1', NULL, '2025-12-03 09:39:21'),
(193, 1, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-03 09:39:31'),
(194, 1, 'logout', '127.0.0.1', NULL, '2025-12-03 09:40:52'),
(195, 12, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-03 09:41:00'),
(196, 12, 'logout', '127.0.0.1', NULL, '2025-12-03 09:41:22'),
(197, 1, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-03 09:41:32'),
(198, 1, 'logout', '127.0.0.1', NULL, '2025-12-03 09:47:10'),
(199, 12, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-03 09:47:16'),
(200, 12, 'logout', '127.0.0.1', NULL, '2025-12-03 09:47:39'),
(201, 23, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-03 09:47:58'),
(202, 23, 'logout', '127.0.0.1', NULL, '2025-12-03 09:49:42'),
(203, 25, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-03 09:49:49'),
(204, 25, 'logout', '127.0.0.1', NULL, '2025-12-03 09:51:54'),
(205, 25, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-03 09:51:58'),
(206, 25, 'logout', '127.0.0.1', NULL, '2025-12-03 09:54:16'),
(207, 14, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-03 09:54:24'),
(208, 14, 'logout', '127.0.0.1', NULL, '2025-12-03 09:57:12'),
(209, 25, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-03 09:57:29'),
(210, 12, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-03 10:45:46'),
(211, 12, 'logout', '127.0.0.1', NULL, '2025-12-03 11:15:29'),
(212, 23, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-03 11:15:34'),
(213, 25, 'profile_update', '127.0.0.1', '{\"updated_fields\":[\"name\",\"phone\",\"address\",\"state_id\",\"district_id\",\"pincode\"]}', '2025-12-03 11:17:02'),
(214, 23, 'logout', '127.0.0.1', NULL, '2025-12-03 11:19:37'),
(215, 12, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-03 11:19:42'),
(216, 12, 'logout', '127.0.0.1', NULL, '2025-12-03 11:19:51'),
(217, 23, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-03 11:20:01'),
(218, 23, 'logout', '127.0.0.1', NULL, '2025-12-03 11:21:36'),
(219, 12, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-03 11:21:42'),
(220, 12, 'logout', '127.0.0.1', NULL, '2025-12-03 11:27:47'),
(221, 23, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-03 11:27:57'),
(222, 23, 'logout', '127.0.0.1', NULL, '2025-12-03 13:03:44'),
(223, 12, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-03 13:03:51'),
(224, 25, 'logout', '127.0.0.1', NULL, '2025-12-03 13:08:42'),
(225, 25, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-03 13:08:46'),
(226, 25, 'logout', '127.0.0.1', NULL, '2025-12-03 13:13:16'),
(227, 12, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-03 13:13:25'),
(228, 12, 'logout', '127.0.0.1', NULL, '2025-12-03 13:14:11'),
(229, 25, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-03 13:14:34'),
(230, 25, 'profile_update', '127.0.0.1', '{\"updated_fields\":[\"name\",\"phone\",\"address\",\"state_id\",\"district_id\",\"pincode\"]}', '2025-12-03 13:14:55'),
(231, 25, 'logout', '127.0.0.1', NULL, '2025-12-03 13:15:01'),
(232, 12, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-03 13:15:12'),
(233, 12, 'logout', '127.0.0.1', NULL, '2025-12-03 13:33:24'),
(234, 23, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-03 13:33:29'),
(235, 12, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-04 04:37:48'),
(236, 12, 'logout', '127.0.0.1', NULL, '2025-12-04 04:39:25'),
(237, 23, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-04 04:39:32'),
(238, 23, 'logout', '127.0.0.1', NULL, '2025-12-04 04:44:00'),
(239, 12, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-04 04:44:06'),
(240, 12, 'logout', '127.0.0.1', NULL, '2025-12-04 04:44:19'),
(241, 23, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-04 04:44:31'),
(242, 23, 'logout', '127.0.0.1', NULL, '2025-12-04 05:11:53'),
(243, 12, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-04 05:11:59'),
(244, 12, 'logout', '127.0.0.1', NULL, '2025-12-04 05:12:22'),
(245, 1, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-04 05:13:56'),
(246, 1, 'logout', '127.0.0.1', NULL, '2025-12-04 05:14:16'),
(247, 25, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-04 05:14:24'),
(248, 25, 'logout', '127.0.0.1', NULL, '2025-12-04 05:17:38'),
(249, 15, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-04 05:17:43'),
(250, 15, 'profile_update', '127.0.0.1', '{\"updated_fields\":[\"name\",\"phone\",\"address\",\"state_id\",\"district_id\",\"pincode\"]}', '2025-12-04 05:18:13'),
(251, 15, 'logout', '127.0.0.1', NULL, '2025-12-04 05:18:34'),
(252, 25, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-04 05:18:48'),
(253, 25, 'logout', '127.0.0.1', NULL, '2025-12-04 05:23:58'),
(254, 14, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-04 05:24:03'),
(255, 14, 'logout', '127.0.0.1', NULL, '2025-12-04 05:24:07'),
(256, 14, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-04 05:24:09'),
(257, 14, 'profile_update', '127.0.0.1', '{\"updated_fields\":[\"name\",\"phone\",\"address\",\"state_id\",\"district_id\",\"pincode\"]}', '2025-12-04 05:24:22'),
(258, 14, 'logout', '127.0.0.1', NULL, '2025-12-04 05:24:26'),
(259, 25, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-04 05:24:56'),
(260, 25, 'logout', '127.0.0.1', NULL, '2025-12-04 05:43:23'),
(261, 25, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-04 05:43:37'),
(262, 25, 'logout', '127.0.0.1', NULL, '2025-12-04 05:43:56'),
(263, 24, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-04 05:44:06'),
(264, 24, 'logout', '127.0.0.1', NULL, '2025-12-04 05:44:30'),
(265, 24, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-04 05:44:33'),
(266, 24, 'profile_update', '127.0.0.1', '{\"updated_fields\":[\"name\",\"phone\",\"address\",\"state_id\",\"district_id\",\"pincode\"]}', '2025-12-04 05:44:40'),
(267, 24, 'profile_update', '127.0.0.1', '{\"updated_fields\":[\"name\",\"phone\",\"address\",\"state_id\",\"district_id\",\"pincode\"]}', '2025-12-04 05:44:46'),
(268, 24, 'logout', '127.0.0.1', NULL, '2025-12-04 05:45:12'),
(269, 16, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-04 05:45:22'),
(270, 16, 'logout', '127.0.0.1', NULL, '2025-12-04 05:45:25'),
(271, 16, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-04 05:45:28'),
(272, 16, 'profile_update', '127.0.0.1', '{\"updated_fields\":[\"name\",\"phone\",\"address\",\"state_id\",\"district_id\",\"pincode\"]}', '2025-12-04 05:45:39'),
(273, 16, 'logout', '127.0.0.1', NULL, '2025-12-04 05:45:46'),
(274, 24, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-04 05:45:53'),
(275, 24, 'logout', '127.0.0.1', NULL, '2025-12-04 05:46:52'),
(276, 22, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-04 05:46:59'),
(277, 22, 'profile_update', '127.0.0.1', '{\"updated_fields\":[\"name\",\"phone\",\"address\",\"state_id\",\"district_id\",\"pincode\",\"profile_completed\"]}', '2025-12-04 05:47:09'),
(278, 22, 'logout', '127.0.0.1', NULL, '2025-12-04 05:47:15'),
(279, 12, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-04 05:47:21'),
(280, 12, 'logout', '127.0.0.1', NULL, '2025-12-04 05:47:51'),
(281, 23, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-04 05:48:08'),
(282, 23, 'logout', '127.0.0.1', NULL, '2025-12-04 05:49:09'),
(283, 25, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-04 05:49:15'),
(284, 25, 'logout', '127.0.0.1', NULL, '2025-12-04 05:58:16'),
(285, 24, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-04 05:58:33'),
(286, 24, 'logout', '127.0.0.1', NULL, '2025-12-04 05:59:25'),
(287, 25, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-04 05:59:32'),
(288, 25, 'logout', '127.0.0.1', NULL, '2025-12-04 05:59:35'),
(289, 24, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-04 05:59:50'),
(290, 25, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-04 06:00:57'),
(291, 24, 'logout', '127.0.0.1', NULL, '2025-12-04 07:19:32'),
(292, 14, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-04 07:19:45'),
(293, 14, 'profile_update', '127.0.0.1', '{\"updated_fields\":[\"name\",\"phone\",\"address\",\"state_id\",\"district_id\",\"pincode\"]}', '2025-12-04 07:20:10'),
(294, 14, 'logout', '127.0.0.1', NULL, '2025-12-04 07:26:18'),
(295, 16, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-04 07:26:57'),
(296, 16, 'profile_update', '127.0.0.1', '{\"updated_fields\":[\"name\",\"phone\",\"address\",\"state_id\",\"district_id\",\"pincode\"]}', '2025-12-04 08:03:27'),
(297, 16, 'logout', '127.0.0.1', NULL, '2025-12-04 08:17:11'),
(298, 16, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-04 08:17:13'),
(299, 16, 'profile_update', '127.0.0.1', '{\"updated_fields\":[\"name\",\"phone\",\"address\",\"state_id\",\"district_id\",\"pincode\"]}', '2025-12-04 08:17:21'),
(300, 16, 'profile_update', '127.0.0.1', '{\"updated_fields\":[\"name\",\"phone\",\"address\",\"state_id\",\"district_id\",\"pincode\"]}', '2025-12-04 08:17:42'),
(301, 16, 'logout', '127.0.0.1', NULL, '2025-12-04 08:29:25'),
(302, 15, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-04 08:29:32'),
(303, 15, 'profile_update', '127.0.0.1', '{\"updated_fields\":[\"name\",\"phone\",\"address\",\"state_id\",\"district_id\",\"pincode\"]}', '2025-12-04 08:29:48'),
(304, 15, 'logout', '127.0.0.1', NULL, '2025-12-04 09:17:25'),
(305, 16, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-04 09:17:35'),
(306, 25, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-04 09:31:33'),
(307, 25, 'logout', '127.0.0.1', NULL, '2025-12-04 10:26:29'),
(308, 14, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-04 10:26:46'),
(309, 16, 'logout', '127.0.0.1', NULL, '2025-12-04 11:43:23'),
(310, 24, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-04 11:43:30'),
(311, 24, 'logout', '127.0.0.1', NULL, '2025-12-04 11:52:44'),
(312, 25, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-04 11:52:50'),
(313, 25, 'logout', '127.0.0.1', NULL, '2025-12-04 11:53:24'),
(314, 12, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-04 11:53:35'),
(315, 12, 'logout', '127.0.0.1', NULL, '2025-12-04 11:54:04'),
(316, 14, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-04 11:54:27'),
(317, 14, 'logout', '127.0.0.1', NULL, '2025-12-04 11:54:52'),
(318, 16, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-04 11:55:14'),
(319, 16, 'logout', '127.0.0.1', NULL, '2025-12-04 11:55:40'),
(320, 15, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-04 11:55:51'),
(321, 15, 'logout', '127.0.0.1', NULL, '2025-12-04 11:56:08'),
(322, 25, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-04 11:56:16'),
(323, 25, 'logout', '127.0.0.1', NULL, '2025-12-04 11:59:27'),
(324, 12, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-04 11:59:40'),
(325, 12, 'logout', '127.0.0.1', NULL, '2025-12-04 12:55:31'),
(326, 23, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-04 12:56:10'),
(327, 23, 'logout', '127.0.0.1', NULL, '2025-12-04 13:03:35'),
(328, 12, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-04 13:03:42'),
(329, 12, 'logout', '127.0.0.1', NULL, '2025-12-04 13:29:52'),
(330, 14, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-04 13:29:58'),
(331, 14, 'logout', '127.0.0.1', NULL, '2025-12-04 13:31:24'),
(332, 16, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-04 13:31:33'),
(333, 16, 'logout', '127.0.0.1', NULL, '2025-12-04 13:32:06'),
(334, 14, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-04 13:32:15'),
(335, 14, 'logout', '127.0.0.1', NULL, '2025-12-04 13:34:01'),
(336, 14, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-04 13:34:10'),
(337, 14, 'logout', '127.0.0.1', NULL, '2025-12-04 13:34:32'),
(338, 16, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-04 13:34:39'),
(339, 16, 'logout', '127.0.0.1', NULL, '2025-12-04 13:34:58'),
(340, 15, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-04 13:35:03'),
(341, 12, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-05 04:31:35'),
(342, 12, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-05 05:04:56'),
(343, 12, 'logout', '127.0.0.1', NULL, '2025-12-05 05:28:13'),
(344, 23, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-05 05:28:18'),
(345, 23, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-05 05:29:55'),
(346, 23, 'logout', '127.0.0.1', NULL, '2025-12-05 06:24:16'),
(347, 1, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-05 06:24:27'),
(348, 1, 'logout', '127.0.0.1', NULL, '2025-12-05 06:24:35'),
(349, 25, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-05 06:24:40'),
(350, 25, 'logout', '127.0.0.1', NULL, '2025-12-05 06:55:35'),
(351, 24, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-05 06:55:47'),
(352, 24, 'logout', '127.0.0.1', NULL, '2025-12-05 06:57:32'),
(353, 1, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-05 06:57:49'),
(354, 1, 'logout', '127.0.0.1', NULL, '2025-12-05 07:03:39'),
(355, 1, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-05 07:03:42'),
(356, 1, 'logout', '127.0.0.1', NULL, '2025-12-05 07:04:03'),
(357, 24, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-05 07:04:14'),
(358, 24, 'logout', '127.0.0.1', NULL, '2025-12-05 07:15:22'),
(359, 14, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-05 07:15:29'),
(360, 14, 'logout', '127.0.0.1', NULL, '2025-12-05 07:31:54'),
(361, 16, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-05 07:32:06'),
(362, 16, 'logout', '127.0.0.1', NULL, '2025-12-05 07:38:17'),
(363, 15, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-05 07:38:22'),
(364, 15, 'logout', '127.0.0.1', NULL, '2025-12-05 07:39:58'),
(365, 14, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-05 07:40:04'),
(366, 14, 'logout', '127.0.0.1', NULL, '2025-12-05 07:46:06'),
(367, 16, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-05 07:46:38'),
(368, 16, 'logout', '127.0.0.1', NULL, '2025-12-05 07:54:36'),
(369, 16, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-05 07:54:39'),
(370, 28, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-05 08:06:36'),
(371, 28, 'logout', '127.0.0.1', NULL, '2025-12-05 08:07:15'),
(372, 14, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-05 08:07:21'),
(373, 14, 'logout', '127.0.0.1', NULL, '2025-12-05 08:07:46'),
(374, 16, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-05 08:07:53'),
(375, 16, 'logout', '127.0.0.1', NULL, '2025-12-05 08:09:43'),
(376, 28, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-05 08:11:00'),
(377, 28, 'logout', '127.0.0.1', NULL, '2025-12-05 08:11:09'),
(378, NULL, 'login_failed', '127.0.0.1', '{\"email\":\"fitness@rtotool.com\"}', '2025-12-05 08:11:51'),
(379, 28, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-05 08:12:06'),
(380, 28, 'logout', '127.0.0.1', NULL, '2025-12-05 08:14:24'),
(381, 15, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-05 08:14:31'),
(382, 16, 'logout', '127.0.0.1', NULL, '2025-12-05 09:41:14'),
(383, 12, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-05 09:41:21'),
(384, 12, 'logout', '127.0.0.1', NULL, '2025-12-05 09:43:41'),
(385, 23, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-05 09:43:49'),
(386, 23, 'logout', '127.0.0.1', NULL, '2025-12-05 09:44:06'),
(387, 14, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-05 09:45:57'),
(388, 14, 'logout', '127.0.0.1', NULL, '2025-12-05 09:46:21'),
(389, 16, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-05 09:46:27'),
(390, 16, 'logout', '127.0.0.1', NULL, '2025-12-05 09:52:39'),
(391, 16, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-05 10:05:01'),
(392, 16, 'logout', '127.0.0.1', NULL, '2025-12-05 10:07:19'),
(393, 12, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-05 10:07:24'),
(394, 12, 'logout', '127.0.0.1', NULL, '2025-12-05 10:09:24'),
(395, 14, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-05 10:09:31'),
(396, 14, 'logout', '127.0.0.1', NULL, '2025-12-05 11:01:00'),
(397, 16, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-05 11:01:08'),
(398, 16, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-05 11:02:04'),
(399, 16, 'logout', '127.0.0.1', NULL, '2025-12-05 11:02:09'),
(400, 14, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-05 11:02:18'),
(401, 14, 'logout', '127.0.0.1', NULL, '2025-12-05 11:54:55'),
(402, 28, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-05 11:55:53'),
(403, 28, 'logout', '127.0.0.1', NULL, '2025-12-05 11:57:05'),
(404, 32, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-05 11:57:10'),
(405, 32, 'logout', '127.0.0.1', NULL, '2025-12-05 11:58:12'),
(406, 28, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-05 11:58:24'),
(407, 16, 'logout', '127.0.0.1', NULL, '2025-12-05 12:19:27'),
(408, 15, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-05 12:19:44'),
(409, 28, 'logout', '127.0.0.1', NULL, '2025-12-05 12:29:38'),
(410, 16, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-05 12:29:44'),
(411, 16, 'logout', '127.0.0.1', NULL, '2025-12-05 12:32:53'),
(412, 16, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-05 12:32:56'),
(413, 16, 'logout', '127.0.0.1', NULL, '2025-12-05 12:32:58'),
(414, 14, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-05 12:33:07'),
(415, 14, 'logout', '127.0.0.1', NULL, '2025-12-05 12:33:57'),
(416, 16, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-05 12:34:06'),
(417, 16, 'logout', '127.0.0.1', NULL, '2025-12-05 12:57:26'),
(418, 14, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-05 12:57:32'),
(419, 14, 'logout', '127.0.0.1', NULL, '2025-12-05 12:58:12'),
(420, 16, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-05 12:58:21'),
(421, 16, 'logout', '127.0.0.1', NULL, '2025-12-05 13:05:28'),
(422, 14, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-05 13:05:34'),
(423, 14, 'logout', '127.0.0.1', NULL, '2025-12-05 13:06:01'),
(424, 16, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-05 13:06:09'),
(425, 16, 'logout', '127.0.0.1', NULL, '2025-12-05 13:07:17'),
(426, 14, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-05 13:07:27'),
(427, 14, 'logout', '127.0.0.1', NULL, '2025-12-05 13:07:51'),
(428, 16, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-05 13:07:59'),
(429, 16, 'logout', '127.0.0.1', NULL, '2025-12-05 13:14:26'),
(430, 16, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-05 13:14:35'),
(431, 12, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 04:52:47'),
(432, 12, 'logout', '127.0.0.1', NULL, '2025-12-08 05:05:02'),
(433, 22, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 05:05:09'),
(434, 22, 'logout', '127.0.0.1', NULL, '2025-12-08 05:05:28'),
(435, 23, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 05:05:36'),
(436, 23, 'logout', '127.0.0.1', NULL, '2025-12-08 05:05:55'),
(437, 28, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 05:06:02'),
(438, 28, 'logout', '127.0.0.1', NULL, '2025-12-08 05:07:18'),
(439, 1, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 05:07:32'),
(440, 1, 'logout', '127.0.0.1', NULL, '2025-12-08 05:09:00'),
(441, 25, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 05:09:08'),
(442, 25, 'logout', '127.0.0.1', NULL, '2025-12-08 05:10:32'),
(443, 23, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 05:10:38'),
(444, 23, 'logout', '127.0.0.1', NULL, '2025-12-08 05:11:10'),
(445, 12, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 05:11:16'),
(446, 12, 'logout', '127.0.0.1', NULL, '2025-12-08 05:18:48'),
(447, 23, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 05:18:54'),
(448, 23, 'logout', '127.0.0.1', NULL, '2025-12-08 05:19:41'),
(449, 23, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 05:25:50'),
(450, 23, 'logout', '127.0.0.1', NULL, '2025-12-08 05:27:44'),
(451, 14, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 05:28:04'),
(452, 14, 'logout', '127.0.0.1', NULL, '2025-12-08 05:28:22'),
(453, 12, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 05:28:28'),
(454, 12, 'logout', '127.0.0.1', NULL, '2025-12-08 05:31:23'),
(455, 25, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 05:31:27'),
(456, 25, 'logout', '127.0.0.1', NULL, '2025-12-08 05:32:14'),
(457, 12, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 05:32:26'),
(458, 12, 'logout', '127.0.0.1', NULL, '2025-12-08 05:35:28'),
(459, NULL, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 05:37:00'),
(460, NULL, 'logout', '127.0.0.1', NULL, '2025-12-08 05:37:33'),
(461, 12, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 05:37:35'),
(462, 12, 'logout', '127.0.0.1', NULL, '2025-12-08 05:37:40'),
(463, 25, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 05:37:54'),
(464, 25, 'logout', '127.0.0.1', NULL, '2025-12-08 05:38:14'),
(465, 12, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 05:38:20'),
(466, 12, 'logout', '127.0.0.1', NULL, '2025-12-08 05:40:27'),
(467, 22, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 05:41:46'),
(468, 22, 'logout', '127.0.0.1', NULL, '2025-12-08 05:51:12'),
(469, 14, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 05:51:20'),
(470, 14, 'logout', '127.0.0.1', NULL, '2025-12-08 06:09:06'),
(471, 22, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 06:09:11'),
(472, 22, 'logout', '127.0.0.1', NULL, '2025-12-08 06:09:51'),
(473, 14, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 06:09:56'),
(474, 22, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 06:25:28'),
(475, 14, 'logout', '127.0.0.1', NULL, '2025-12-08 06:57:56'),
(476, 16, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 06:58:06'),
(477, 16, 'logout', '127.0.0.1', NULL, '2025-12-08 06:58:35'),
(478, 15, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 06:58:41'),
(479, 15, 'logout', '127.0.0.1', NULL, '2025-12-08 07:00:08'),
(480, 12, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 07:00:13'),
(481, 12, 'logout', '127.0.0.1', NULL, '2025-12-08 07:02:17'),
(482, 15, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 07:02:25'),
(483, 15, 'logout', '127.0.0.1', NULL, '2025-12-08 07:02:50'),
(484, 12, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 07:03:11'),
(485, 12, 'logout', '127.0.0.1', NULL, '2025-12-08 07:05:46'),
(486, 16, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 07:05:54'),
(487, 16, 'logout', '127.0.0.1', NULL, '2025-12-08 07:06:43'),
(488, 15, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 07:22:09'),
(489, 15, 'logout', '127.0.0.1', NULL, '2025-12-08 07:24:43'),
(490, 14, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 07:24:55'),
(491, 14, 'logout', '127.0.0.1', NULL, '2025-12-08 07:25:31'),
(492, 14, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 07:35:23'),
(493, 14, 'logout', '127.0.0.1', NULL, '2025-12-08 07:36:20'),
(494, 24, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 07:36:35'),
(495, 24, 'logout', '127.0.0.1', NULL, '2025-12-08 07:44:14'),
(496, 12, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 07:44:21'),
(497, 22, 'logout', '127.0.0.1', NULL, '2025-12-08 07:47:28'),
(498, 1, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 07:47:37'),
(499, 1, 'logout', '127.0.0.1', NULL, '2025-12-08 07:48:56'),
(500, 24, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 07:49:20'),
(501, 24, 'logout', '127.0.0.1', NULL, '2025-12-08 07:49:26'),
(502, 12, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 07:49:36'),
(503, 12, 'logout', '127.0.0.1', NULL, '2025-12-08 07:49:52'),
(504, 12, 'logout', '127.0.0.1', NULL, '2025-12-08 07:52:11'),
(505, 12, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 07:52:18'),
(506, 12, 'logout', '127.0.0.1', NULL, '2025-12-08 07:52:55'),
(507, 23, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 07:54:34'),
(508, 23, 'logout', '127.0.0.1', NULL, '2025-12-08 07:56:05'),
(509, 25, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 07:56:15'),
(510, 25, 'logout', '127.0.0.1', NULL, '2025-12-08 07:57:45'),
(511, 24, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 07:57:55'),
(512, 24, 'logout', '127.0.0.1', NULL, '2025-12-08 07:58:43'),
(513, 16, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 07:58:56'),
(514, 16, 'logout', '127.0.0.1', NULL, '2025-12-08 07:59:38'),
(515, 14, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 07:59:47'),
(516, 14, 'logout', '127.0.0.1', NULL, '2025-12-08 08:05:54'),
(517, 12, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 08:06:01'),
(518, 14, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 08:06:59'),
(519, 12, 'logout', '127.0.0.1', NULL, '2025-12-08 08:17:30'),
(520, 12, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 08:17:47'),
(521, 12, 'logout', '127.0.0.1', NULL, '2025-12-08 08:20:54'),
(522, 23, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 08:21:06'),
(523, 23, 'logout', '127.0.0.1', NULL, '2025-12-08 08:21:36'),
(524, 12, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 08:21:44'),
(525, 12, 'logout', '127.0.0.1', NULL, '2025-12-08 08:22:39'),
(526, 25, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 08:22:46'),
(527, 25, 'logout', '127.0.0.1', NULL, '2025-12-08 08:23:12'),
(528, 23, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 08:23:19'),
(529, 23, 'logout', '127.0.0.1', NULL, '2025-12-08 08:23:52'),
(530, 25, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 08:23:59'),
(531, 25, 'logout', '127.0.0.1', NULL, '2025-12-08 08:24:29'),
(532, 24, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 08:24:40'),
(533, 24, 'profile_update', '127.0.0.1', '{\"updated_fields\":[\"name\",\"phone\",\"address\",\"state_id\",\"district_id\",\"pincode\"]}', '2025-12-08 08:26:05'),
(534, 24, 'logout', '127.0.0.1', NULL, '2025-12-08 08:26:55'),
(535, 25, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 08:27:02'),
(536, 14, 'logout', '127.0.0.1', NULL, '2025-12-08 08:27:33'),
(537, 12, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 08:30:01'),
(538, 25, 'logout', '127.0.0.1', NULL, '2025-12-08 09:31:33'),
(539, 23, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 09:31:39'),
(540, 23, 'logout', '127.0.0.1', NULL, '2025-12-08 09:31:56'),
(541, 24, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 09:32:07'),
(542, 24, 'logout', '127.0.0.1', NULL, '2025-12-08 09:48:50'),
(543, 16, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 09:49:11'),
(544, 16, 'logout', '127.0.0.1', NULL, '2025-12-08 09:49:20'),
(545, 14, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 09:49:26'),
(546, 14, 'logout', '127.0.0.1', NULL, '2025-12-08 09:50:05'),
(547, 16, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 09:50:14'),
(548, 16, 'logout', '127.0.0.1', NULL, '2025-12-08 09:51:09'),
(549, 15, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 09:51:16'),
(550, 15, 'logout', '127.0.0.1', NULL, '2025-12-08 09:52:05'),
(551, 32, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 09:52:11'),
(552, 32, 'logout', '127.0.0.1', NULL, '2025-12-08 09:52:59'),
(553, 35, 'account_created', '127.0.0.1', '{\"role\":\"customer\"}', '2025-12-08 09:54:31'),
(554, 35, 'email_verified', '127.0.0.1', NULL, '2025-12-08 09:55:05'),
(555, 35, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 09:55:10'),
(556, 35, 'profile_update', '127.0.0.1', '{\"updated_fields\":[\"name\",\"phone\",\"address\",\"state_id\",\"district_id\",\"pincode\",\"profile_completed\"]}', '2025-12-08 09:55:50'),
(557, 35, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 09:57:37'),
(558, 35, 'logout', '127.0.0.1', NULL, '2025-12-08 09:59:01'),
(559, 35, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 10:05:58'),
(560, 35, 'logout', '127.0.0.1', NULL, '2025-12-08 10:06:35'),
(561, 35, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 10:07:00'),
(562, 35, 'logout', '127.0.0.1', NULL, '2025-12-08 10:07:06'),
(563, 12, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 10:07:15'),
(564, 12, 'logout', '127.0.0.1', NULL, '2025-12-08 10:16:04'),
(565, 14, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 10:29:02'),
(566, 14, 'logout', '127.0.0.1', NULL, '2025-12-08 11:29:47'),
(567, 12, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 11:30:02'),
(568, 12, 'logout', '127.0.0.1', NULL, '2025-12-08 11:31:43'),
(569, 23, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 11:31:54'),
(570, 23, 'logout', '127.0.0.1', NULL, '2025-12-08 11:33:12'),
(571, 25, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 11:33:21'),
(572, 25, 'logout', '127.0.0.1', NULL, '2025-12-08 11:33:33'),
(573, 24, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 11:34:00'),
(574, 24, 'logout', '127.0.0.1', NULL, '2025-12-08 11:34:28'),
(575, 14, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 11:34:58'),
(576, 14, 'logout', '127.0.0.1', NULL, '2025-12-08 11:40:49'),
(577, 14, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 11:41:15'),
(578, 14, 'logout', '127.0.0.1', NULL, '2025-12-08 11:41:17'),
(579, 16, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 11:41:22'),
(580, 16, 'logout', '127.0.0.1', NULL, '2025-12-08 11:47:44'),
(581, 15, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 11:47:51'),
(582, 15, 'logout', '127.0.0.1', NULL, '2025-12-08 11:55:29'),
(583, 16, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 11:55:35'),
(584, 16, 'logout', '127.0.0.1', NULL, '2025-12-08 11:58:25'),
(585, 12, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 12:00:45'),
(586, 12, 'logout', '127.0.0.1', NULL, '2025-12-08 12:11:52'),
(587, 12, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 12:18:42'),
(588, 12, 'logout', '127.0.0.1', NULL, '2025-12-08 12:24:18'),
(589, 14, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 12:24:23'),
(590, 14, 'logout', '127.0.0.1', NULL, '2025-12-08 12:24:53'),
(591, 12, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 12:25:00'),
(592, 12, 'logout', '127.0.0.1', NULL, '2025-12-08 12:29:26'),
(593, 35, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 12:29:31'),
(594, 35, 'logout', '127.0.0.1', NULL, '2025-12-08 12:50:39'),
(595, 12, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 12:51:02'),
(596, 12, 'logout', '127.0.0.1', NULL, '2025-12-08 12:56:14'),
(597, 35, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 12:56:19'),
(598, 12, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 13:04:13'),
(599, 12, 'logout', '127.0.0.1', NULL, '2025-12-08 13:09:45'),
(600, 14, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 13:09:50'),
(601, 14, 'logout', '127.0.0.1', NULL, '2025-12-08 13:11:15'),
(602, 12, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-08 13:11:22'),
(603, 35, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 04:40:27'),
(604, 35, 'logout', '127.0.0.1', NULL, '2025-12-09 04:41:40'),
(605, 12, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 04:41:46'),
(606, 12, 'logout', '127.0.0.1', NULL, '2025-12-09 04:43:20'),
(607, 35, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 04:43:26'),
(608, 35, 'logout', '127.0.0.1', NULL, '2025-12-09 04:47:24'),
(609, 23, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 04:47:33'),
(610, 23, 'logout', '127.0.0.1', NULL, '2025-12-09 04:47:39'),
(611, 15, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 04:47:46'),
(612, 15, 'logout', '127.0.0.1', NULL, '2025-12-09 04:48:13'),
(613, 35, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 04:48:20'),
(614, 12, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 04:53:21'),
(615, 12, 'logout', '127.0.0.1', NULL, '2025-12-09 04:54:03'),
(616, 25, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 04:54:17'),
(617, 12, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 05:03:50'),
(618, 25, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 05:07:53'),
(619, 25, 'logout', '127.0.0.1', NULL, '2025-12-09 05:14:19'),
(620, 16, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 05:14:37'),
(621, 16, 'logout', '127.0.0.1', NULL, '2025-12-09 05:15:58'),
(622, 14, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 05:16:04'),
(623, 12, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 05:25:41');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `ip_address`, `details`, `created_at`) VALUES
(624, 14, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 05:26:01'),
(625, 14, 'logout', '127.0.0.1', NULL, '2025-12-09 05:27:47'),
(626, 16, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 05:28:05'),
(627, 16, 'logout', '127.0.0.1', NULL, '2025-12-09 05:29:14'),
(628, 15, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 05:29:21'),
(629, 15, 'logout', '127.0.0.1', NULL, '2025-12-09 05:31:32'),
(630, 16, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 05:31:38'),
(631, 16, 'logout', '127.0.0.1', NULL, '2025-12-09 05:38:15'),
(632, 15, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 05:38:27'),
(633, 15, 'logout', '127.0.0.1', NULL, '2025-12-09 06:08:21'),
(634, 14, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 06:08:26'),
(635, 14, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 06:08:26'),
(636, 12, 'logout', '127.0.0.1', NULL, '2025-12-09 06:19:21'),
(637, 14, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 06:19:37'),
(638, 14, 'logout', '127.0.0.1', NULL, '2025-12-09 06:19:45'),
(639, 16, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 06:20:12'),
(640, 16, 'logout', '127.0.0.1', NULL, '2025-12-09 06:22:27'),
(641, 15, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 06:22:37'),
(642, 15, 'logout', '127.0.0.1', NULL, '2025-12-09 06:22:41'),
(643, 25, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 06:22:56'),
(644, 25, 'logout', '127.0.0.1', NULL, '2025-12-09 06:23:58'),
(645, 14, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 06:24:05'),
(646, 14, 'logout', '127.0.0.1', NULL, '2025-12-09 06:24:10'),
(647, 16, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 06:24:16'),
(648, 16, 'logout', '127.0.0.1', NULL, '2025-12-09 06:29:23'),
(649, 15, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 06:29:31'),
(650, 15, 'logout', '127.0.0.1', NULL, '2025-12-09 06:32:07'),
(651, 12, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 06:49:11'),
(652, 14, 'logout', '127.0.0.1', NULL, '2025-12-09 07:09:26'),
(653, 23, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 07:10:24'),
(654, 23, 'logout', '127.0.0.1', NULL, '2025-12-09 07:10:28'),
(655, 35, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 07:15:28'),
(656, 35, 'logout', '127.0.0.1', NULL, '2025-12-09 07:15:55'),
(657, 25, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 07:16:04'),
(658, 25, 'logout', '127.0.0.1', NULL, '2025-12-09 07:17:14'),
(659, 14, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 07:17:19'),
(660, 14, 'logout', '127.0.0.1', NULL, '2025-12-09 07:17:49'),
(661, 12, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 07:17:55'),
(662, 12, 'logout', '127.0.0.1', NULL, '2025-12-09 07:19:12'),
(663, 23, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 07:19:17'),
(664, 23, 'logout', '127.0.0.1', NULL, '2025-12-09 07:19:33'),
(665, 25, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 07:19:37'),
(666, 25, 'logout', '127.0.0.1', NULL, '2025-12-09 07:20:14'),
(667, 24, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 07:20:33'),
(668, 24, 'logout', '127.0.0.1', NULL, '2025-12-09 07:21:31'),
(669, 25, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 07:21:37'),
(670, 25, 'logout', '127.0.0.1', NULL, '2025-12-09 07:26:20'),
(671, 24, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 07:27:47'),
(672, 24, 'logout', '127.0.0.1', NULL, '2025-12-09 07:29:11'),
(673, 14, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 07:29:20'),
(674, 14, 'logout', '127.0.0.1', NULL, '2025-12-09 07:29:25'),
(675, 16, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 07:39:47'),
(676, 16, 'logout', '127.0.0.1', NULL, '2025-12-09 07:39:56'),
(677, 12, 'logout', '127.0.0.1', NULL, '2025-12-09 07:50:25'),
(678, 23, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 07:50:31'),
(679, 23, 'logout', '127.0.0.1', NULL, '2025-12-09 07:59:55'),
(680, 12, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 07:59:59'),
(681, 12, 'logout', '127.0.0.1', NULL, '2025-12-09 08:00:20'),
(682, 25, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 08:00:25'),
(683, 25, 'logout', '127.0.0.1', NULL, '2025-12-09 08:12:12'),
(684, 24, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 08:12:18'),
(685, 25, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 08:16:28'),
(686, 25, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 08:16:28'),
(687, 24, 'logout', '127.0.0.1', NULL, '2025-12-09 09:22:51'),
(688, 14, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 09:23:04'),
(689, 25, 'logout', '127.0.0.1', NULL, '2025-12-09 09:24:38'),
(690, 12, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 09:24:45'),
(691, 12, 'logout', '127.0.0.1', NULL, '2025-12-09 09:25:03'),
(692, 15, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 09:25:11'),
(693, 14, 'logout', '127.0.0.1', NULL, '2025-12-09 09:40:45'),
(694, 16, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 09:40:57'),
(695, 16, 'logout', '127.0.0.1', NULL, '2025-12-09 09:50:41'),
(696, 14, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 09:50:46'),
(697, 14, 'logout', '127.0.0.1', NULL, '2025-12-09 09:51:31'),
(698, 16, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 09:51:44'),
(699, 15, 'logout', '127.0.0.1', NULL, '2025-12-09 10:22:52'),
(700, 25, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 10:23:04'),
(701, 25, 'logout', '127.0.0.1', NULL, '2025-12-09 10:23:28'),
(702, 12, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 10:23:37'),
(703, 16, 'logout', '127.0.0.1', NULL, '2025-12-09 10:47:08'),
(704, 12, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 10:47:19'),
(705, 12, 'logout', '127.0.0.1', NULL, '2025-12-09 10:58:05'),
(706, 23, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 10:58:22'),
(707, 23, 'password_change', '127.0.0.1', NULL, '2025-12-09 10:58:54'),
(708, 23, 'logout', '127.0.0.1', NULL, '2025-12-09 10:59:02'),
(709, 35, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 11:00:31'),
(710, 35, 'password_change', '127.0.0.1', NULL, '2025-12-09 11:01:13'),
(711, 35, 'logout', '127.0.0.1', NULL, '2025-12-09 11:01:41'),
(712, 12, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 11:01:49'),
(713, 12, 'logout', '127.0.0.1', NULL, '2025-12-09 11:13:33'),
(714, 23, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 11:13:41'),
(715, 23, 'logout', '127.0.0.1', NULL, '2025-12-09 11:24:54'),
(716, 25, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 11:25:03'),
(717, 25, 'logout', '127.0.0.1', NULL, '2025-12-09 11:26:04'),
(718, 12, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 11:26:09'),
(719, 12, 'logout', '127.0.0.1', NULL, '2025-12-09 11:26:35'),
(720, 23, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 11:26:41'),
(721, 23, 'logout', '127.0.0.1', NULL, '2025-12-09 11:28:13'),
(722, 24, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 11:28:36'),
(723, 24, 'logout', '127.0.0.1', NULL, '2025-12-09 11:29:54'),
(724, 14, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 11:30:03'),
(725, 14, 'logout', '127.0.0.1', NULL, '2025-12-09 11:31:40'),
(726, 16, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 11:31:54'),
(727, 16, 'logout', '127.0.0.1', NULL, '2025-12-09 11:32:26'),
(728, 15, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 11:32:36'),
(729, 15, 'logout', '127.0.0.1', NULL, '2025-12-09 11:33:05'),
(730, 35, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 11:33:35'),
(731, 35, 'logout', '127.0.0.1', NULL, '2025-12-09 11:33:42'),
(732, 35, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 11:46:04'),
(733, 35, 'logout', '127.0.0.1', NULL, '2025-12-09 11:56:47'),
(734, 23, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 11:57:34'),
(735, 23, 'logout', '127.0.0.1', NULL, '2025-12-09 11:58:04'),
(736, 25, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 11:58:41'),
(737, 25, 'logout', '127.0.0.1', NULL, '2025-12-09 12:01:52'),
(738, 23, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 12:01:56'),
(739, 12, 'logout', '127.0.0.1', NULL, '2025-12-09 12:46:03'),
(740, 16, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 12:46:10'),
(741, 16, 'logout', '127.0.0.1', NULL, '2025-12-09 12:47:07'),
(742, 15, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 12:47:22'),
(743, 15, 'logout', '127.0.0.1', NULL, '2025-12-09 12:47:26'),
(744, 14, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 12:47:38'),
(745, 14, 'logout', '127.0.0.1', NULL, '2025-12-09 12:51:43'),
(746, 25, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 12:54:42'),
(747, 25, 'logout', '127.0.0.1', NULL, '2025-12-09 12:59:44'),
(748, 12, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 12:59:53'),
(749, 12, 'logout', '127.0.0.1', NULL, '2025-12-09 13:00:45'),
(750, 12, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 13:02:35'),
(751, 12, 'logout', '127.0.0.1', NULL, '2025-12-09 13:03:00'),
(752, 23, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 13:03:11'),
(753, 23, 'logout', '127.0.0.1', NULL, '2025-12-09 13:04:24'),
(754, 25, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 13:04:32'),
(755, 23, 'logout', '127.0.0.1', NULL, '2025-12-09 13:06:27'),
(756, 24, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 13:06:36'),
(757, 24, 'logout', '127.0.0.1', NULL, '2025-12-09 13:08:19'),
(758, 14, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 13:08:32'),
(759, 14, 'logout', '127.0.0.1', NULL, '2025-12-09 13:09:07'),
(760, 16, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 13:09:21'),
(761, 16, 'logout', '127.0.0.1', NULL, '2025-12-09 13:10:30'),
(762, 15, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 13:10:35'),
(763, 15, 'logout', '127.0.0.1', NULL, '2025-12-09 13:12:04'),
(764, 35, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-09 13:12:12');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `districts`
--

CREATE TABLE `districts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `state_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `code` varchar(10) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `districts`
--

INSERT INTO `districts` (`id`, `state_id`, `name`, `code`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, 'Agra', NULL, 1, '2025-12-01 06:23:47', '2025-12-01 06:23:47'),
(2, 1, 'Aligarh', NULL, 1, '2025-12-01 06:23:47', '2025-12-01 06:23:47'),
(3, 1, 'Ambedkar Nagar', NULL, 1, '2025-12-01 06:23:47', '2025-12-01 06:23:47'),
(4, 1, 'Amethi', NULL, 1, '2025-12-01 06:23:47', '2025-12-01 06:23:47'),
(5, 1, 'Amroha', NULL, 1, '2025-12-01 06:23:47', '2025-12-01 06:23:47'),
(6, 1, 'Auraiya', NULL, 1, '2025-12-01 06:23:47', '2025-12-01 06:23:47'),
(7, 1, 'Ayodhya', NULL, 1, '2025-12-01 06:23:47', '2025-12-01 06:23:47'),
(8, 1, 'Azamgarh', NULL, 1, '2025-12-01 06:23:47', '2025-12-01 06:23:47'),
(9, 1, 'Baghpat', NULL, 1, '2025-12-01 06:23:47', '2025-12-01 06:23:47'),
(10, 1, 'Bahraich', NULL, 1, '2025-12-01 06:23:47', '2025-12-01 06:23:47'),
(11, 1, 'Ballia', NULL, 1, '2025-12-01 06:23:47', '2025-12-01 06:23:47'),
(12, 1, 'Balrampur', NULL, 1, '2025-12-01 06:23:47', '2025-12-01 06:23:47'),
(13, 1, 'Banda', NULL, 1, '2025-12-01 06:23:47', '2025-12-01 06:23:47'),
(14, 1, 'Barabanki', NULL, 1, '2025-12-01 06:23:47', '2025-12-01 06:23:47'),
(15, 1, 'Bareilly', NULL, 1, '2025-12-01 06:23:47', '2025-12-01 06:23:47'),
(16, 1, 'Basti', NULL, 1, '2025-12-01 06:23:47', '2025-12-01 06:23:47'),
(17, 1, 'Bhadohi', NULL, 1, '2025-12-01 06:23:47', '2025-12-01 06:23:47'),
(18, 1, 'Bijnor', NULL, 1, '2025-12-01 06:23:47', '2025-12-01 06:23:47'),
(19, 1, 'Budaun', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(20, 1, 'Bulandshahr', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(21, 1, 'Chandauli', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(22, 1, 'Chitrakoot', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(23, 1, 'Deoria', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(24, 1, 'Etah', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(25, 1, 'Etawah', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(26, 1, 'Farrukhabad', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(27, 1, 'Fatehpur', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(28, 1, 'Firozabad', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(29, 1, 'Gautam Buddha Nagar', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(30, 1, 'Ghaziabad', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(31, 1, 'Ghazipur', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(32, 1, 'Gonda', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(33, 1, 'Gorakhpur', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(34, 1, 'Hamirpur', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(35, 1, 'Hapur', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(36, 1, 'Hardoi', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(37, 1, 'Hathras', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(38, 1, 'Jalaun', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(39, 1, 'Jaunpur', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(40, 1, 'Jhansi', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(41, 1, 'Kannauj', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(42, 1, 'Kanpur Dehat', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(43, 1, 'Kanpur Nagar', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(44, 1, 'Kasganj', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(45, 1, 'Kaushambi', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(46, 1, 'Kushinagar', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(47, 1, 'Lakhimpur Kheri', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(48, 1, 'Lalitpur', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(49, 1, 'Lucknow', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(50, 1, 'Maharajganj', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(51, 1, 'Mahoba', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(52, 1, 'Mainpuri', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(53, 1, 'Mathura', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(54, 1, 'Mau', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(55, 1, 'Meerut', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(56, 1, 'Mirzapur', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(57, 1, 'Moradabad', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(58, 1, 'Muzaffarnagar', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(59, 1, 'Pilibhit', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(60, 1, 'Pratapgarh', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(61, 1, 'Prayagraj', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(62, 1, 'Raebareli', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(63, 1, 'Rampur', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(64, 1, 'Saharanpur', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(65, 1, 'Sambhal', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(66, 1, 'Sant Kabir Nagar', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(67, 1, 'Shahjahanpur', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(68, 1, 'Shamli', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(69, 1, 'Shravasti', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(70, 1, 'Siddharthnagar', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(71, 1, 'Sitapur', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(72, 1, 'Sonbhadra', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(73, 1, 'Sultanpur', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(74, 1, 'Unnao', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(75, 1, 'Varanasi', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(76, 2, 'Almora', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(77, 2, 'Bageshwar', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(78, 2, 'Chamoli', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(79, 2, 'Champawat', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(80, 2, 'Dehradun', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(81, 2, 'Haridwar', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(82, 2, 'Nainital', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(83, 2, 'Pauri Garhwal', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(84, 2, 'Pithoragarh', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(85, 2, 'Rudraprayag', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(86, 2, 'Tehri Garhwal', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(87, 2, 'Udham Singh Nagar', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(88, 2, 'Uttarkashi', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(89, 3, 'Bokaro', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(90, 3, 'Chatra', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(91, 3, 'Deoghar', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(92, 3, 'Dhanbad', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(93, 3, 'Dumka', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(94, 3, 'East Singhbhum', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(95, 3, 'Garhwa', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(96, 3, 'Giridih', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(97, 3, 'Godda', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(98, 3, 'Gumla', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(99, 3, 'Hazaribagh', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(100, 3, 'Jamtara', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(101, 3, 'Khunti', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(102, 3, 'Koderma', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(103, 3, 'Latehar', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(104, 3, 'Lohardaga', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(105, 3, 'Pakur', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(106, 3, 'Palamu', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(107, 3, 'Ramgarh', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(108, 3, 'Ranchi', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(109, 3, 'Sahebganj', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(110, 3, 'Seraikela Kharsawan', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(111, 3, 'Simdega', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(112, 3, 'West Singhbhum', NULL, 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48');

-- --------------------------------------------------------

--
-- Table structure for table `email_verification_tokens`
--

CREATE TABLE `email_verification_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `token` varchar(64) NOT NULL,
  `expires_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `login_attempts`
--

CREATE TABLE `login_attempts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `email` varchar(255) NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `successful` tinyint(1) NOT NULL DEFAULT 0,
  `attempted_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `login_attempts`
--

INSERT INTO `login_attempts` (`id`, `email`, `ip_address`, `successful`, `attempted_at`) VALUES
(1, 'admin@rtotool.com', '127.0.0.1', 1, '2025-11-28 05:43:44'),
(2, 'customer@example.com', '127.0.0.1', 1, '2025-11-28 05:45:04'),
(3, 'customer@example.com', '127.0.0.1', 1, '2025-11-28 05:47:20'),
(4, 'customer@example.com', '127.0.0.1', 1, '2025-11-28 23:12:16'),
(5, 'admin@rtotool.com', '127.0.0.1', 1, '2025-11-28 23:24:08'),
(6, 'customer@example.com', '127.0.0.1', 1, '2025-11-28 23:24:33'),
(7, 'admin@rtotool.com', '127.0.0.1', 1, '2025-11-29 00:17:22'),
(8, 'customer@example.com', '127.0.0.1', 1, '2025-11-29 00:17:46'),
(9, 'customer@example.com', '127.0.0.1', 1, '2025-11-29 04:37:36'),
(10, 'customer@example.com', '127.0.0.1', 1, '2025-11-29 04:38:04'),
(11, 'ypanwar454@rtotool.com', '127.0.0.1', 0, '2025-11-29 04:40:50'),
(12, 'ypanwar454@rtotool.com', '127.0.0.1', 0, '2025-11-29 04:40:59'),
(13, 'ypanwar454@rtotool.com', '127.0.0.1', 0, '2025-11-29 04:42:32'),
(14, 'ypanwar454@rtotool.com', '127.0.0.1', 0, '2025-11-29 04:42:43'),
(15, 'ypanwar454@rtotool.com', '127.0.0.1', 0, '2025-11-29 04:43:03'),
(16, 'harsh454@rtotool.com', '127.0.0.1', 0, '2025-11-29 04:52:03'),
(17, 'harsh454@rtotool.com', '127.0.0.1', 1, '2025-11-29 04:53:42'),
(18, 'harsh454@rtotool.com', '127.0.0.1', 1, '2025-11-29 04:55:24'),
(19, 'yashpanwar.gms@gmail.com', '127.0.0.1', 0, '2025-11-29 05:04:21'),
(20, 'yashpanwar.gms@gmail.com', '127.0.0.1', 0, '2025-11-29 05:04:43'),
(21, 'yashpanwar.gms@gmail.com', '127.0.0.1', 0, '2025-11-29 05:05:00'),
(22, 'yashpanwar.gms@gmail.com', '127.0.0.1', 0, '2025-11-29 05:05:02'),
(23, 'yashpanwar.gms@gmail.com', '127.0.0.1', 0, '2025-11-29 05:53:14'),
(24, 'vaibhavdhama.gms@gmail.com', '127.0.0.1', 0, '2025-11-29 05:53:56'),
(25, 'vaibhavdhama.gms@gmail.com', '127.0.0.1', 1, '2025-11-29 05:56:14'),
(26, 'customer@example.com', '127.0.0.1', 1, '2025-11-29 06:00:33'),
(27, 'customer@example.com', '127.0.0.1', 1, '2025-11-30 07:15:22'),
(28, 'customer@example.com', '127.0.0.1', 1, '2025-11-30 22:52:33'),
(29, 'customer@example.com', '127.0.0.1', 1, '2025-11-30 22:56:37'),
(30, 'superadmin@rtotool.com', '127.0.0.1', 1, '2025-11-30 23:22:43'),
(31, 'partner@rtotool.com', '127.0.0.1', 1, '2025-11-30 23:28:07'),
(32, 'admin@rtotool.com', '127.0.0.1', 1, '2025-11-30 23:28:42'),
(33, 'processor@rtotool.com', '127.0.0.1', 1, '2025-11-30 23:29:19'),
(34, 'billing@rtotool.com', '127.0.0.1', 1, '2025-11-30 23:29:43'),
(35, 'accessories@rtotool.com', '127.0.0.1', 1, '2025-11-30 23:30:11'),
(36, 'customer@rtotool.com', '127.0.0.1', 1, '2025-11-30 23:30:34'),
(37, 'customer@example.com', '127.0.0.1', 1, '2025-11-30 23:33:20'),
(38, 'superadmin@rtotool.com', '127.0.0.1', 1, '2025-11-30 23:34:01'),
(39, 'customer@example.com', '127.0.0.1', 1, '2025-12-01 00:25:18'),
(40, 'partner@rtotool.com', '127.0.0.1', 1, '2025-12-01 08:20:11'),
(41, 'customer@example.com', '127.0.0.1', 1, '2025-12-01 08:21:11'),
(42, 'customer@example.com', '127.0.0.1', 1, '2025-12-01 08:23:22'),
(43, 'customer@example.com', '127.0.0.1', 1, '2025-12-01 09:19:58'),
(44, 'superadmin@rtotool.com', '127.0.0.1', 1, '2025-12-01 09:20:42'),
(45, 'yashpanwar.gms+100@gmail.com', '127.0.0.1', 1, '2025-12-01 09:53:56'),
(46, 'customer@example.com', '127.0.0.1', 1, '2025-12-01 10:02:57'),
(47, 'customer@example.com', '127.0.0.1', 1, '2025-12-01 13:11:43'),
(48, 'customer@example.com', '127.0.0.1', 1, '2025-12-02 05:09:59'),
(49, 'superadmin@rtotool.com', '127.0.0.1', 1, '2025-12-02 05:10:22'),
(50, 'akhil@rtotool.com', '127.0.0.1', 1, '2025-12-02 05:49:03'),
(51, 'ypanwar454@rtotool.com', '127.0.0.1', 0, '2025-12-02 05:55:26'),
(52, 'yashpanwar.gms@gmail.com', '127.0.0.1', 0, '2025-12-02 05:56:05'),
(53, 'customer@example.com', '127.0.0.1', 1, '2025-12-02 05:59:35'),
(54, 'customer@rtotool.com', '127.0.0.1', 1, '2025-12-02 05:59:53'),
(55, 'vaibhavdhama.gms@gmail.com', '127.0.0.1', 1, '2025-12-02 06:08:47'),
(56, 'customer@example.com', '127.0.0.1', 1, '2025-12-02 06:26:46'),
(57, 'harsh454@rtotool.com', '127.0.0.1', 1, '2025-12-02 07:32:38'),
(58, 'kunal@rtotool.com', '127.0.0.1', 1, '2025-12-02 07:46:14'),
(59, 'admin@rtotool.com', '127.0.0.1', 1, '2025-12-02 07:59:48'),
(60, 'customer@example.com', '127.0.0.1', 1, '2025-12-02 08:19:05'),
(61, 'customer@example.com', '127.0.0.1', 1, '2025-12-02 08:19:05'),
(62, 'vasudev@rtotool.com', '127.0.0.1', 1, '2025-12-02 09:36:23'),
(63, 'yashpanwar.gms+100@gmail.com', '127.0.0.1', 1, '2025-12-02 09:44:28'),
(64, 'processor@rtotool.com', '127.0.0.1', 1, '2025-12-02 10:48:26'),
(65, 'customer@example.com', '127.0.0.1', 1, '2025-12-02 11:18:13'),
(66, 'processor@rtotool.com', '127.0.0.1', 1, '2025-12-02 11:18:51'),
(67, 'superadmin@rtotool.com', '127.0.0.1', 1, '2025-12-03 04:23:16'),
(68, 'processor@rtotool.com', '127.0.0.1', 1, '2025-12-03 04:24:40'),
(69, 'superadmin@rtotool.com', '127.0.0.1', 1, '2025-12-03 06:03:29'),
(70, 'partner@p.com', '127.0.0.1', 1, '2025-12-03 06:14:36'),
(71, 'partner@p.com', '127.0.0.1', 1, '2025-12-03 06:17:11'),
(72, 'partner@p.com', '127.0.0.1', 1, '2025-12-03 06:32:58'),
(73, 'superadmin@rtotool.com', '127.0.0.1', 1, '2025-12-03 06:40:17'),
(74, 'partner@rtotool.com', '127.0.0.1', 0, '2025-12-03 07:42:18'),
(75, 'partner@p.com', '127.0.0.1', 1, '2025-12-03 07:42:56'),
(76, 'admin@rtotool.com', '127.0.0.1', 1, '2025-12-03 07:51:29'),
(77, 'admindistrict@rtotool.com', '127.0.0.1', 1, '2025-12-03 07:52:54'),
(78, 'superadmin@rtotool.com', '127.0.0.1', 1, '2025-12-03 07:54:13'),
(79, 'partner@p.com', '127.0.0.1', 1, '2025-12-03 07:54:22'),
(80, 'processor@rtotool.com', '127.0.0.1', 1, '2025-12-03 07:54:32'),
(81, 'admindistrict@rtotool.com', '127.0.0.1', 1, '2025-12-03 07:54:59'),
(82, 'superadmin@rtotool.com', '127.0.0.1', 1, '2025-12-03 07:57:14'),
(83, 'admin@rtotool.com', '127.0.0.1', 1, '2025-12-03 07:58:29'),
(84, 'admin@rtotool.com', '127.0.0.1', 1, '2025-12-03 08:05:10'),
(85, 'admindistrict@rtotool.com', '127.0.0.1', 1, '2025-12-03 08:06:12'),
(86, 'billing@rtotool.com', '127.0.0.1', 1, '2025-12-03 08:07:11'),
(87, 'superadmin@rtotool.com', '127.0.0.1', 1, '2025-12-03 08:08:01'),
(88, 'vasudev@rtotool.com', '127.0.0.1', 1, '2025-12-03 08:19:17'),
(89, 'superadmin@rtotool.com', '127.0.0.1', 1, '2025-12-03 08:20:46'),
(90, 'partner@p.com', '127.0.0.1', 1, '2025-12-03 08:21:02'),
(91, 'superadmin@rtotool.com', '127.0.0.1', 1, '2025-12-03 08:29:39'),
(92, 'admin@rtotool.com', '127.0.0.1', 1, '2025-12-03 09:26:35'),
(93, 'superadmin@rtotool.com', '127.0.0.1', 1, '2025-12-03 09:27:15'),
(94, 'partner@p.com', '127.0.0.1', 1, '2025-12-03 09:27:44'),
(95, 'partner@p.com', '127.0.0.1', 1, '2025-12-03 09:32:43'),
(96, 'processor@rtotool.com', '127.0.0.1', 1, '2025-12-03 09:36:10'),
(97, 'admin@rtotool.com', '127.0.0.1', 1, '2025-12-03 09:39:31'),
(98, 'superadmin@rtotool.com', '127.0.0.1', 1, '2025-12-03 09:41:00'),
(99, 'admin@rtotool.com', '127.0.0.1', 1, '2025-12-03 09:41:32'),
(100, 'superadmin@rtotool.com', '127.0.0.1', 1, '2025-12-03 09:47:16'),
(101, 'partner@p.com', '127.0.0.1', 1, '2025-12-03 09:47:58'),
(102, 'upadmin@rto.com', '127.0.0.1', 1, '2025-12-03 09:49:49'),
(103, 'upadmin@rto.com', '127.0.0.1', 1, '2025-12-03 09:51:58'),
(104, 'processor@rtotool.com', '127.0.0.1', 1, '2025-12-03 09:54:24'),
(105, 'upadmin@rto.com', '127.0.0.1', 1, '2025-12-03 09:57:29'),
(106, 'superadmin@rtotool.com', '127.0.0.1', 1, '2025-12-03 10:45:46'),
(107, 'partner@p.com', '127.0.0.1', 1, '2025-12-03 11:15:34'),
(108, 'superadmin@rtotool.com', '127.0.0.1', 1, '2025-12-03 11:19:42'),
(109, 'partner@p.com', '127.0.0.1', 1, '2025-12-03 11:20:01'),
(110, 'superadmin@rtotool.com', '127.0.0.1', 1, '2025-12-03 11:21:42'),
(111, 'partner@p.com', '127.0.0.1', 1, '2025-12-03 11:27:57'),
(112, 'superadmin@rtotool.com', '127.0.0.1', 1, '2025-12-03 13:03:51'),
(113, 'upadmin@rto.com', '127.0.0.1', 1, '2025-12-03 13:08:46'),
(114, 'superadmin@rtotool.com', '127.0.0.1', 1, '2025-12-03 13:13:25'),
(115, 'upadmin@rto.com', '127.0.0.1', 1, '2025-12-03 13:14:34'),
(116, 'superadmin@rtotool.com', '127.0.0.1', 1, '2025-12-03 13:15:12'),
(117, 'partner@p.com', '127.0.0.1', 1, '2025-12-03 13:33:29'),
(118, 'superadmin@rtotool.com', '127.0.0.1', 1, '2025-12-04 04:37:47'),
(119, 'partner@p.com', '127.0.0.1', 1, '2025-12-04 04:39:32'),
(120, 'superadmin@rtotool.com', '127.0.0.1', 1, '2025-12-04 04:44:06'),
(121, 'partner@p.com', '127.0.0.1', 1, '2025-12-04 04:44:31'),
(122, 'superadmin@rtotool.com', '127.0.0.1', 1, '2025-12-04 05:11:59'),
(123, 'admin@rtotool.com', '127.0.0.1', 1, '2025-12-04 05:13:56'),
(124, 'upadmin@rto.com', '127.0.0.1', 1, '2025-12-04 05:14:24'),
(125, 'billing@rtotool.com', '127.0.0.1', 1, '2025-12-04 05:17:43'),
(126, 'upadmin@rto.com', '127.0.0.1', 1, '2025-12-04 05:18:48'),
(127, 'processor@rtotool.com', '127.0.0.1', 1, '2025-12-04 05:24:03'),
(128, 'processor@rtotool.com', '127.0.0.1', 1, '2025-12-04 05:24:09'),
(129, 'upadmin@rto.com', '127.0.0.1', 1, '2025-12-04 05:24:56'),
(130, 'upadmin@rto.com', '127.0.0.1', 1, '2025-12-04 05:43:37'),
(131, 'admindistrict@rtotool.com', '127.0.0.1', 1, '2025-12-04 05:44:06'),
(132, 'admindistrict@rtotool.com', '127.0.0.1', 1, '2025-12-04 05:44:33'),
(133, 'accessories@rtotool.com', '127.0.0.1', 1, '2025-12-04 05:45:22'),
(134, 'accessories@rtotool.com', '127.0.0.1', 1, '2025-12-04 05:45:28'),
(135, 'admindistrict@rtotool.com', '127.0.0.1', 1, '2025-12-04 05:45:53'),
(136, 'vasudev@rtotool.com', '127.0.0.1', 1, '2025-12-04 05:46:59'),
(137, 'superadmin@rtotool.com', '127.0.0.1', 1, '2025-12-04 05:47:21'),
(138, 'partner@p.com', '127.0.0.1', 1, '2025-12-04 05:48:08'),
(139, 'upadmin@rto.com', '127.0.0.1', 1, '2025-12-04 05:49:15'),
(140, 'admindistrict@rtotool.com', '127.0.0.1', 1, '2025-12-04 05:58:33'),
(141, 'upadmin@rto.com', '127.0.0.1', 1, '2025-12-04 05:59:32'),
(142, 'admindistrict@rtotool.com', '127.0.0.1', 1, '2025-12-04 05:59:50'),
(143, 'upadmin@rto.com', '127.0.0.1', 1, '2025-12-04 06:00:57'),
(144, 'processor@rtotool.com', '127.0.0.1', 1, '2025-12-04 07:19:45'),
(145, 'accessories@rtotool.com', '127.0.0.1', 1, '2025-12-04 07:26:57'),
(146, 'accessories@rtotool.com', '127.0.0.1', 1, '2025-12-04 08:17:13'),
(147, 'billing@rtotool.com', '127.0.0.1', 1, '2025-12-04 08:29:32'),
(148, 'accessories@rtotool.com', '127.0.0.1', 1, '2025-12-04 09:17:35'),
(149, 'upadmin@rto.com', '127.0.0.1', 1, '2025-12-04 09:31:33'),
(150, 'processor@rtotool.com', '127.0.0.1', 1, '2025-12-04 10:26:46'),
(151, 'admindistrict@rtotool.com', '127.0.0.1', 1, '2025-12-04 11:43:30'),
(152, 'upadmin@rto.com', '127.0.0.1', 1, '2025-12-04 11:52:50'),
(153, 'superadmin@rtotool.com', '127.0.0.1', 1, '2025-12-04 11:53:35'),
(154, 'processor@rtotool.com', '127.0.0.1', 1, '2025-12-04 11:54:27'),
(155, 'accessories@rtotool.com', '127.0.0.1', 1, '2025-12-04 11:55:14'),
(156, 'billing@rtotool.com', '127.0.0.1', 1, '2025-12-04 11:55:51'),
(157, 'upadmin@rto.com', '127.0.0.1', 1, '2025-12-04 11:56:16'),
(158, 'superadmin@rtotool.com', '127.0.0.1', 1, '2025-12-04 11:59:40'),
(159, 'partner@p.com', '127.0.0.1', 1, '2025-12-04 12:56:10'),
(160, 'superadmin@rtotool.com', '127.0.0.1', 1, '2025-12-04 13:03:42'),
(161, 'processor@rtotool.com', '127.0.0.1', 1, '2025-12-04 13:29:58'),
(162, 'accessories@rtotool.com', '127.0.0.1', 1, '2025-12-04 13:31:33'),
(163, 'processor@rtotool.com', '127.0.0.1', 1, '2025-12-04 13:32:15'),
(164, 'processor@rtotool.com', '127.0.0.1', 1, '2025-12-04 13:34:10'),
(165, 'accessories@rtotool.com', '127.0.0.1', 1, '2025-12-04 13:34:39'),
(166, 'billing@rtotool.com', '127.0.0.1', 1, '2025-12-04 13:35:03'),
(167, 'superadmin@rtotool.com', '127.0.0.1', 1, '2025-12-05 04:31:35'),
(168, 'superadmin@rtotool.com', '127.0.0.1', 1, '2025-12-05 05:04:56'),
(169, 'partner@p.com', '127.0.0.1', 1, '2025-12-05 05:28:18'),
(170, 'partner@p.com', '127.0.0.1', 1, '2025-12-05 05:29:55'),
(171, 'admin@rtotool.com', '127.0.0.1', 1, '2025-12-05 06:24:27'),
(172, 'upadmin@rto.com', '127.0.0.1', 1, '2025-12-05 06:24:40'),
(173, 'admindistrict@rtotool.com', '127.0.0.1', 1, '2025-12-05 06:55:47'),
(174, 'admin@rtotool.com', '127.0.0.1', 1, '2025-12-05 06:57:49'),
(175, 'admin@rtotool.com', '127.0.0.1', 1, '2025-12-05 07:03:42'),
(176, 'admindistrict@rtotool.com', '127.0.0.1', 1, '2025-12-05 07:04:14'),
(177, 'processor@rtotool.com', '127.0.0.1', 1, '2025-12-05 07:15:29'),
(178, 'accessories@rtotool.com', '127.0.0.1', 1, '2025-12-05 07:32:06'),
(179, 'billing@rtotool.com', '127.0.0.1', 1, '2025-12-05 07:38:22'),
(180, 'processor@rtotool.com', '127.0.0.1', 1, '2025-12-05 07:40:04'),
(181, 'accessories@rtotool.com', '127.0.0.1', 1, '2025-12-05 07:46:38'),
(182, 'accessories@rtotool.com', '127.0.0.1', 1, '2025-12-05 07:54:39'),
(183, 'fitness@rtotool.com', '127.0.0.1', 1, '2025-12-05 08:06:36'),
(184, 'processor@rtotool.com', '127.0.0.1', 1, '2025-12-05 08:07:21'),
(185, 'accessories@rtotool.com', '127.0.0.1', 1, '2025-12-05 08:07:53'),
(186, 'fitness@rtotool.com', '127.0.0.1', 1, '2025-12-05 08:11:00'),
(187, 'fitness@rtotool.com', '127.0.0.1', 0, '2025-12-05 08:11:51'),
(188, 'fitness@rtotool.com', '127.0.0.1', 1, '2025-12-05 08:12:06'),
(189, 'billing@rtotool.com', '127.0.0.1', 1, '2025-12-05 08:14:31'),
(190, 'superadmin@rtotool.com', '127.0.0.1', 1, '2025-12-05 09:41:21'),
(191, 'partner@p.com', '127.0.0.1', 1, '2025-12-05 09:43:49'),
(192, 'processor@rtotool.com', '127.0.0.1', 1, '2025-12-05 09:45:57'),
(193, 'accessories@rtotool.com', '127.0.0.1', 1, '2025-12-05 09:46:27'),
(194, 'accessories@rtotool.com', '127.0.0.1', 1, '2025-12-05 10:05:01'),
(195, 'superadmin@rtotool.com', '127.0.0.1', 1, '2025-12-05 10:07:24'),
(196, 'processor@rtotool.com', '127.0.0.1', 1, '2025-12-05 10:09:31'),
(197, 'accessories@rtotool.com', '127.0.0.1', 1, '2025-12-05 11:01:08'),
(198, 'accessories@rtotool.com', '127.0.0.1', 1, '2025-12-05 11:02:04'),
(199, 'processor@rtotool.com', '127.0.0.1', 1, '2025-12-05 11:02:18'),
(200, 'fitness@rtotool.com', '127.0.0.1', 1, '2025-12-05 11:55:53'),
(201, 'firecylinder@rtotool.com', '127.0.0.1', 1, '2025-12-05 11:57:10'),
(202, 'fitness@rtotool.com', '127.0.0.1', 1, '2025-12-05 11:58:24'),
(203, 'billing@rtotool.com', '127.0.0.1', 1, '2025-12-05 12:19:44'),
(204, 'accessories@rtotool.com', '127.0.0.1', 1, '2025-12-05 12:29:44'),
(205, 'accessories@rtotool.com', '127.0.0.1', 1, '2025-12-05 12:32:56'),
(206, 'processor@rtotool.com', '127.0.0.1', 1, '2025-12-05 12:33:07'),
(207, 'accessories@rtotool.com', '127.0.0.1', 1, '2025-12-05 12:34:06'),
(208, 'processor@rtotool.com', '127.0.0.1', 1, '2025-12-05 12:57:32'),
(209, 'accessories@rtotool.com', '127.0.0.1', 1, '2025-12-05 12:58:21'),
(210, 'processor@rtotool.com', '127.0.0.1', 1, '2025-12-05 13:05:34'),
(211, 'accessories@rtotool.com', '127.0.0.1', 1, '2025-12-05 13:06:09'),
(212, 'processor@rtotool.com', '127.0.0.1', 1, '2025-12-05 13:07:27'),
(213, 'accessories@rtotool.com', '127.0.0.1', 1, '2025-12-05 13:07:59'),
(214, 'accessories@rtotool.com', '127.0.0.1', 1, '2025-12-05 13:14:35'),
(215, 'superadmin@rtotool.com', '127.0.0.1', 1, '2025-12-08 04:52:46'),
(216, 'vasudev@rtotool.com', '127.0.0.1', 1, '2025-12-08 05:05:09'),
(217, 'partner@p.com', '127.0.0.1', 1, '2025-12-08 05:05:36'),
(218, 'fitness@rtotool.com', '127.0.0.1', 1, '2025-12-08 05:06:02'),
(219, 'admin@rtotool.com', '127.0.0.1', 1, '2025-12-08 05:07:32'),
(220, 'upadmin@rto.com', '127.0.0.1', 1, '2025-12-08 05:09:08'),
(221, 'partner@p.com', '127.0.0.1', 1, '2025-12-08 05:10:38'),
(222, 'superadmin@rtotool.com', '127.0.0.1', 1, '2025-12-08 05:11:16'),
(223, 'partner@p.com', '127.0.0.1', 1, '2025-12-08 05:18:54'),
(224, 'partner@p.com', '127.0.0.1', 1, '2025-12-08 05:25:50'),
(225, 'processor@rtotool.com', '127.0.0.1', 1, '2025-12-08 05:28:04'),
(226, 'superadmin@rtotool.com', '127.0.0.1', 1, '2025-12-08 05:28:28'),
(227, 'upadmin@rto.com', '127.0.0.1', 1, '2025-12-08 05:31:27'),
(228, 'superadmin@rtotool.com', '127.0.0.1', 1, '2025-12-08 05:32:26'),
(229, 'stateadmin@rtotool.com', '127.0.0.1', 1, '2025-12-08 05:36:59'),
(230, 'superadmin@rtotool.com', '127.0.0.1', 1, '2025-12-08 05:37:35'),
(231, 'upadmin@rto.com', '127.0.0.1', 1, '2025-12-08 05:37:54'),
(232, 'superadmin@rtotool.com', '127.0.0.1', 1, '2025-12-08 05:38:20'),
(233, 'vasudev@rtotool.com', '127.0.0.1', 1, '2025-12-08 05:41:46'),
(234, 'processor@rtotool.com', '127.0.0.1', 1, '2025-12-08 05:51:20'),
(235, 'vasudev@rtotool.com', '127.0.0.1', 1, '2025-12-08 06:09:11'),
(236, 'processor@rtotool.com', '127.0.0.1', 1, '2025-12-08 06:09:56'),
(237, 'vasudev@rtotool.com', '127.0.0.1', 1, '2025-12-08 06:25:28'),
(238, 'accessories@rtotool.com', '127.0.0.1', 1, '2025-12-08 06:58:06'),
(239, 'billing@rtotool.com', '127.0.0.1', 1, '2025-12-08 06:58:41'),
(240, 'superadmin@rtotool.com', '127.0.0.1', 1, '2025-12-08 07:00:13'),
(241, 'billing@rtotool.com', '127.0.0.1', 1, '2025-12-08 07:02:25'),
(242, 'superadmin@rtotool.com', '127.0.0.1', 1, '2025-12-08 07:03:11'),
(243, 'accessories@rtotool.com', '127.0.0.1', 1, '2025-12-08 07:05:54'),
(244, 'billing@rtotool.com', '127.0.0.1', 1, '2025-12-08 07:22:09'),
(245, 'processor@rtotool.com', '127.0.0.1', 1, '2025-12-08 07:24:55'),
(246, 'processor@rtotool.com', '127.0.0.1', 1, '2025-12-08 07:35:23'),
(247, 'admindistrict@rtotool.com', '127.0.0.1', 1, '2025-12-08 07:36:35'),
(248, 'superadmin@rtotool.com', '127.0.0.1', 1, '2025-12-08 07:44:21'),
(249, 'admin@rtotool.com', '127.0.0.1', 1, '2025-12-08 07:47:37'),
(250, 'admindistrict@rtotool.com', '127.0.0.1', 1, '2025-12-08 07:49:20'),
(251, 'superadmin@rtotool.com', '127.0.0.1', 1, '2025-12-08 07:49:36'),
(252, 'superadmin@rtotool.com', '127.0.0.1', 1, '2025-12-08 07:52:18'),
(253, 'partner@p.com', '127.0.0.1', 1, '2025-12-08 07:54:33'),
(254, 'upadmin@rto.com', '127.0.0.1', 1, '2025-12-08 07:56:15'),
(255, 'admindistrict@rtotool.com', '127.0.0.1', 1, '2025-12-08 07:57:55'),
(256, 'accessories@rtotool.com', '127.0.0.1', 1, '2025-12-08 07:58:56'),
(257, 'processor@rtotool.com', '127.0.0.1', 1, '2025-12-08 07:59:47'),
(258, 'superadmin@rtotool.com', '127.0.0.1', 1, '2025-12-08 08:06:01'),
(259, 'processor@rtotool.com', '127.0.0.1', 1, '2025-12-08 08:06:59'),
(260, 'superadmin@rtotool.com', '127.0.0.1', 1, '2025-12-08 08:17:47'),
(261, 'partner@p.com', '127.0.0.1', 1, '2025-12-08 08:21:06'),
(262, 'superadmin@rtotool.com', '127.0.0.1', 1, '2025-12-08 08:21:44'),
(263, 'upadmin@rto.com', '127.0.0.1', 1, '2025-12-08 08:22:46'),
(264, 'partner@p.com', '127.0.0.1', 1, '2025-12-08 08:23:18'),
(265, 'upadmin@rto.com', '127.0.0.1', 1, '2025-12-08 08:23:59'),
(266, 'admindistrict@rtotool.com', '127.0.0.1', 1, '2025-12-08 08:24:40'),
(267, 'upadmin@rto.com', '127.0.0.1', 1, '2025-12-08 08:27:02'),
(268, 'superadmin@rtotool.com', '127.0.0.1', 1, '2025-12-08 08:30:01'),
(269, 'partner@p.com', '127.0.0.1', 1, '2025-12-08 09:31:39'),
(270, 'admindistrict@rtotool.com', '127.0.0.1', 1, '2025-12-08 09:32:07'),
(271, 'accessories@rtotool.com', '127.0.0.1', 1, '2025-12-08 09:49:11'),
(272, 'processor@rtotool.com', '127.0.0.1', 1, '2025-12-08 09:49:25'),
(273, 'accessories@rtotool.com', '127.0.0.1', 1, '2025-12-08 09:50:14'),
(274, 'billing@rtotool.com', '127.0.0.1', 1, '2025-12-08 09:51:16'),
(275, 'firecylinder@rtotool.com', '127.0.0.1', 1, '2025-12-08 09:52:11'),
(276, 'yashpanwar.gms@gmail.com', '127.0.0.1', 1, '2025-12-08 09:55:10'),
(277, 'yashpanwar.gms@gmail.com', '127.0.0.1', 1, '2025-12-08 09:57:37'),
(278, 'yashpanwar.gms@gmail.com', '127.0.0.1', 1, '2025-12-08 10:05:58'),
(279, 'yashpanwar.gms@gmail.com', '127.0.0.1', 1, '2025-12-08 10:07:00'),
(280, 'superadmin@rtotool.com', '127.0.0.1', 1, '2025-12-08 10:07:15'),
(281, 'processor@rtotool.com', '127.0.0.1', 1, '2025-12-08 10:29:02'),
(282, 'superadmin@rtotool.com', '127.0.0.1', 1, '2025-12-08 11:30:02'),
(283, 'partner@p.com', '127.0.0.1', 1, '2025-12-08 11:31:54'),
(284, 'upadmin@rto.com', '127.0.0.1', 1, '2025-12-08 11:33:21'),
(285, 'admindistrict@rtotool.com', '127.0.0.1', 1, '2025-12-08 11:34:00'),
(286, 'processor@rtotool.com', '127.0.0.1', 1, '2025-12-08 11:34:58'),
(287, 'processor@rtotool.com', '127.0.0.1', 1, '2025-12-08 11:41:15'),
(288, 'accessories@rtotool.com', '127.0.0.1', 1, '2025-12-08 11:41:22'),
(289, 'billing@rtotool.com', '127.0.0.1', 1, '2025-12-08 11:47:51'),
(290, 'accessories@rtotool.com', '127.0.0.1', 1, '2025-12-08 11:55:35'),
(291, 'superadmin@rtotool.com', '127.0.0.1', 1, '2025-12-08 12:00:45'),
(292, 'superadmin@rtotool.com', '127.0.0.1', 1, '2025-12-08 12:18:42'),
(293, 'processor@rtotool.com', '127.0.0.1', 1, '2025-12-08 12:24:23'),
(294, 'superadmin@rtotool.com', '127.0.0.1', 1, '2025-12-08 12:25:00'),
(295, 'yashpanwar.gms@gmail.com', '127.0.0.1', 1, '2025-12-08 12:29:31'),
(296, 'superadmin@rtotool.com', '127.0.0.1', 1, '2025-12-08 12:51:02'),
(297, 'yashpanwar.gms@gmail.com', '127.0.0.1', 1, '2025-12-08 12:56:19'),
(298, 'superadmin@rtotool.com', '127.0.0.1', 1, '2025-12-08 13:04:13'),
(299, 'processor@rtotool.com', '127.0.0.1', 1, '2025-12-08 13:09:50'),
(300, 'superadmin@rtotool.com', '127.0.0.1', 1, '2025-12-08 13:11:22'),
(301, 'yashpanwar.gms@gmail.com', '127.0.0.1', 1, '2025-12-09 04:40:26'),
(302, 'superadmin@rtotool.com', '127.0.0.1', 1, '2025-12-09 04:41:46'),
(303, 'yashpanwar.gms@gmail.com', '127.0.0.1', 1, '2025-12-09 04:43:26'),
(304, 'partner@p.com', '127.0.0.1', 1, '2025-12-09 04:47:33'),
(305, 'billing@rtotool.com', '127.0.0.1', 1, '2025-12-09 04:47:46'),
(306, 'yashpanwar.gms@gmail.com', '127.0.0.1', 1, '2025-12-09 04:48:20'),
(307, 'superadmin@rtotool.com', '127.0.0.1', 1, '2025-12-09 04:53:21'),
(308, 'upadmin@rto.com', '127.0.0.1', 1, '2025-12-09 04:54:17'),
(309, 'superadmin@rtotool.com', '127.0.0.1', 1, '2025-12-09 05:03:50'),
(310, 'upadmin@rto.com', '127.0.0.1', 1, '2025-12-09 05:07:53'),
(311, 'accessories@rtotool.com', '127.0.0.1', 1, '2025-12-09 05:14:37'),
(312, 'processor@rtotool.com', '127.0.0.1', 1, '2025-12-09 05:16:04'),
(313, 'superadmin@rtotool.com', '127.0.0.1', 1, '2025-12-09 05:25:41'),
(314, 'processor@rtotool.com', '127.0.0.1', 1, '2025-12-09 05:26:01'),
(315, 'accessories@rtotool.com', '127.0.0.1', 1, '2025-12-09 05:28:05'),
(316, 'billing@rtotool.com', '127.0.0.1', 1, '2025-12-09 05:29:21'),
(317, 'accessories@rtotool.com', '127.0.0.1', 1, '2025-12-09 05:31:38'),
(318, 'billing@rtotool.com', '127.0.0.1', 1, '2025-12-09 05:38:27'),
(319, 'processor@rtotool.com', '127.0.0.1', 1, '2025-12-09 06:08:26'),
(320, 'processor@rtotool.com', '127.0.0.1', 1, '2025-12-09 06:08:26'),
(321, 'processor@rtotool.com', '127.0.0.1', 1, '2025-12-09 06:19:37'),
(322, 'accessories@rtotool.com', '127.0.0.1', 1, '2025-12-09 06:20:11'),
(323, 'billing@rtotool.com', '127.0.0.1', 1, '2025-12-09 06:22:37'),
(324, 'upadmin@rto.com', '127.0.0.1', 1, '2025-12-09 06:22:56'),
(325, 'processor@rtotool.com', '127.0.0.1', 1, '2025-12-09 06:24:05'),
(326, 'accessories@rtotool.com', '127.0.0.1', 1, '2025-12-09 06:24:16'),
(327, 'billing@rtotool.com', '127.0.0.1', 1, '2025-12-09 06:29:31'),
(328, 'superadmin@rtotool.com', '127.0.0.1', 1, '2025-12-09 06:49:11'),
(329, 'partner@p.com', '127.0.0.1', 1, '2025-12-09 07:10:24'),
(330, 'yashpanwar.gms@gmail.com', '127.0.0.1', 1, '2025-12-09 07:15:28'),
(331, 'upadmin@rto.com', '127.0.0.1', 1, '2025-12-09 07:16:04'),
(332, 'processor@rtotool.com', '127.0.0.1', 1, '2025-12-09 07:17:19'),
(333, 'superadmin@rtotool.com', '127.0.0.1', 1, '2025-12-09 07:17:55'),
(334, 'partner@p.com', '127.0.0.1', 1, '2025-12-09 07:19:17'),
(335, 'upadmin@rto.com', '127.0.0.1', 1, '2025-12-09 07:19:37'),
(336, 'admindistrict@rtotool.com', '127.0.0.1', 1, '2025-12-09 07:20:33'),
(337, 'upadmin@rto.com', '127.0.0.1', 1, '2025-12-09 07:21:37'),
(338, 'admindistrict@rtotool.com', '127.0.0.1', 1, '2025-12-09 07:27:47'),
(339, 'processor@rtotool.com', '127.0.0.1', 1, '2025-12-09 07:29:20'),
(340, 'accessories@rtotool.com', '127.0.0.1', 1, '2025-12-09 07:39:47'),
(341, 'partner@p.com', '127.0.0.1', 1, '2025-12-09 07:50:31'),
(342, 'superadmin@rtotool.com', '127.0.0.1', 1, '2025-12-09 07:59:59'),
(343, 'upadmin@rto.com', '127.0.0.1', 1, '2025-12-09 08:00:25'),
(344, 'admindistrict@rtotool.com', '127.0.0.1', 1, '2025-12-09 08:12:18'),
(345, 'upadmin@rto.com', '127.0.0.1', 1, '2025-12-09 08:16:28'),
(346, 'upadmin@rto.com', '127.0.0.1', 1, '2025-12-09 08:16:28'),
(347, 'processor@rtotool.com', '127.0.0.1', 1, '2025-12-09 09:23:04'),
(348, 'superadmin@rtotool.com', '127.0.0.1', 1, '2025-12-09 09:24:45'),
(349, 'billing@rtotool.com', '127.0.0.1', 1, '2025-12-09 09:25:11'),
(350, 'accessories@rtotool.com', '127.0.0.1', 1, '2025-12-09 09:40:57'),
(351, 'processor@rtotool.com', '127.0.0.1', 1, '2025-12-09 09:50:46'),
(352, 'accessories@rtotool.com', '127.0.0.1', 1, '2025-12-09 09:51:44'),
(353, 'upadmin@rto.com', '127.0.0.1', 1, '2025-12-09 10:23:04'),
(354, 'superadmin@rtotool.com', '127.0.0.1', 1, '2025-12-09 10:23:37'),
(355, 'superadmin@rtotool.com', '127.0.0.1', 1, '2025-12-09 10:47:19'),
(356, 'partner@p.com', '127.0.0.1', 1, '2025-12-09 10:58:22'),
(357, 'yashpanwar.gms@gmail.com', '127.0.0.1', 1, '2025-12-09 11:00:31'),
(358, 'superadmin@rtotool.com', '127.0.0.1', 1, '2025-12-09 11:01:49'),
(359, 'partner@p.com', '127.0.0.1', 1, '2025-12-09 11:13:41'),
(360, 'upadmin@rto.com', '127.0.0.1', 1, '2025-12-09 11:25:03'),
(361, 'superadmin@rtotool.com', '127.0.0.1', 1, '2025-12-09 11:26:09'),
(362, 'partner@p.com', '127.0.0.1', 1, '2025-12-09 11:26:41'),
(363, 'admindistrict@rtotool.com', '127.0.0.1', 1, '2025-12-09 11:28:36'),
(364, 'processor@rtotool.com', '127.0.0.1', 1, '2025-12-09 11:30:03'),
(365, 'accessories@rtotool.com', '127.0.0.1', 1, '2025-12-09 11:31:54'),
(366, 'billing@rtotool.com', '127.0.0.1', 1, '2025-12-09 11:32:36'),
(367, 'yashpanwar.gms@gmail.com', '127.0.0.1', 1, '2025-12-09 11:33:35'),
(368, 'yashpanwar.gms@gmail.com', '127.0.0.1', 1, '2025-12-09 11:46:04'),
(369, 'partner@p.com', '127.0.0.1', 1, '2025-12-09 11:57:34'),
(370, 'upadmin@rto.com', '127.0.0.1', 1, '2025-12-09 11:58:41'),
(371, 'partner@p.com', '127.0.0.1', 1, '2025-12-09 12:01:56'),
(372, 'accessories@rtotool.com', '127.0.0.1', 1, '2025-12-09 12:46:10'),
(373, 'billing@rtotool.com', '127.0.0.1', 1, '2025-12-09 12:47:22'),
(374, 'processor@rtotool.com', '127.0.0.1', 1, '2025-12-09 12:47:38'),
(375, 'upadmin@rto.com', '127.0.0.1', 1, '2025-12-09 12:54:42'),
(376, 'superadmin@rtotool.com', '127.0.0.1', 1, '2025-12-09 12:59:53'),
(377, 'superadmin@rtotool.com', '127.0.0.1', 1, '2025-12-09 13:02:35'),
(378, 'partner@p.com', '127.0.0.1', 1, '2025-12-09 13:03:11'),
(379, 'upadmin@rto.com', '127.0.0.1', 1, '2025-12-09 13:04:32'),
(380, 'admindistrict@rtotool.com', '127.0.0.1', 1, '2025-12-09 13:06:36'),
(381, 'processor@rtotool.com', '127.0.0.1', 1, '2025-12-09 13:08:32'),
(382, 'accessories@rtotool.com', '127.0.0.1', 1, '2025-12-09 13:09:21'),
(383, 'billing@rtotool.com', '127.0.0.1', 1, '2025-12-09 13:10:35'),
(384, 'yashpanwar.gms@gmail.com', '127.0.0.1', 1, '2025-12-09 13:12:12');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2024_01_01_000001_enhance_users_table', 1),
(5, '2024_01_01_000002_create_roles_permissions_tables', 1),
(6, '2024_01_01_000003_create_auth_support_tables', 1),
(7, '2024_01_02_000001_create_applications_table', 2),
(8, '2024_01_02_000002_create_vehicle_details_table', 2),
(9, '2024_01_02_000003_create_application_documents_table', 2),
(10, '2024_01_02_000004_create_application_status_history_table', 2),
(12, '2025_11_29_092605_add_tax_receipt_number_to_vehicle_details_table', 3),
(13, '2025_11_29_094715_add_coordinates_to_vehicle_details_table', 4),
(14, '2025_11_29_101703_add_email_verified_to_users_table', 5),
(15, '2025_12_01_115025_create_states_table', 6),
(16, '2025_12_01_115103_create_districts_table', 6),
(17, '2025_12_01_115909_add_state_district_to_users_table', 7),
(18, '2025_12_01_155045_add_location_fields_to_users_table', 8),
(19, '2025_12_01_164839_drop_location_and_city_from_users_table', 9),
(20, '2024_12_03_000001_replace_partner_role_with_admin', 10),
(21, '2024_12_03_000002_rename_admin_to_admin_state_and_add_admin_district', 11),
(22, '2024_12_04_000001_add_assigned_to_applications_table', 12),
(23, '2024_12_04_000002_expand_role_column_in_users_table', 13),
(24, '2025_12_04_000001_add_workflow_assignment_fields_to_applications', 14),
(25, '2025_12_04_000002_create_application_section_assignments_table', 15),
(26, '2025_12_08_000001_add_email_to_vehicle_details_table', 16),
(27, '2025_12_08_000002_add_uploaded_status_to_application_documents', 17),
(28, '2025_12_09_000001_update_assigned_to_for_existing_applications', 18);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `password_reset_tokens`
--

INSERT INTO `password_reset_tokens` (`email`, `token`, `created_at`) VALUES
('fitness@rtotool.com', '5c1e7214937e668829456ff4fae7503eadba6ca5c5e06777ffc322ed594b941f', '2025-12-05 08:01:45');

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `display_name` varchar(255) NOT NULL,
  `group` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `display_name`, `group`, `created_at`, `updated_at`) VALUES
(1, 'users.view', 'View Users', 'users', '2025-11-28 04:48:39', '2025-11-28 04:48:39'),
(2, 'users.create', 'Create Users', 'users', '2025-11-28 04:48:39', '2025-11-28 04:48:39'),
(3, 'users.edit', 'Edit Users', 'users', '2025-11-28 04:48:39', '2025-11-28 04:48:39'),
(4, 'users.delete', 'Delete Users', 'users', '2025-11-28 04:48:39', '2025-11-28 04:48:39'),
(5, 'users.manage_roles', 'Manage User Roles', 'users', '2025-11-28 04:48:39', '2025-11-28 04:48:39'),
(6, 'partners.view', 'View Partners', 'partners', '2025-11-28 04:48:39', '2025-11-28 04:48:39'),
(7, 'partners.create', 'Create Partners', 'partners', '2025-11-28 04:48:39', '2025-11-28 04:48:39'),
(8, 'partners.edit', 'Edit Partners', 'partners', '2025-11-28 04:48:39', '2025-11-28 04:48:39'),
(9, 'partners.delete', 'Delete Partners', 'partners', '2025-11-28 04:48:39', '2025-11-28 04:48:39'),
(10, 'applications.view', 'View Applications', 'applications', '2025-11-28 04:48:39', '2025-11-28 04:48:39'),
(11, 'applications.create', 'Create Applications', 'applications', '2025-11-28 04:48:39', '2025-11-28 04:48:39'),
(12, 'applications.edit', 'Edit Applications', 'applications', '2025-11-28 04:48:39', '2025-11-28 04:48:39'),
(13, 'applications.process', 'Process Applications', 'applications', '2025-11-28 04:48:39', '2025-11-28 04:48:39'),
(14, 'applications.approve', 'Approve Applications', 'applications', '2025-11-28 04:48:39', '2025-11-28 04:48:39'),
(15, 'billing.view', 'View Billing', 'billing', '2025-11-28 04:48:39', '2025-11-28 04:48:39'),
(16, 'billing.create', 'Create Invoices', 'billing', '2025-11-28 04:48:39', '2025-11-28 04:48:39'),
(17, 'billing.edit', 'Edit Invoices', 'billing', '2025-11-28 04:48:39', '2025-11-28 04:48:39'),
(18, 'billing.process_payments', 'Process Payments', 'billing', '2025-11-28 04:48:39', '2025-11-28 04:48:39'),
(19, 'accessories.view', 'View Accessories', 'accessories', '2025-11-28 04:48:39', '2025-11-28 04:48:39'),
(20, 'accessories.create', 'Create Accessories', 'accessories', '2025-11-28 04:48:39', '2025-11-28 04:48:39'),
(21, 'accessories.edit', 'Edit Accessories', 'accessories', '2025-11-28 04:48:39', '2025-11-28 04:48:39'),
(22, 'accessories.manage_inventory', 'Manage Inventory', 'accessories', '2025-11-28 04:48:39', '2025-11-28 04:48:39'),
(23, 'reports.view', 'View Reports', 'reports', '2025-11-28 04:48:39', '2025-11-28 04:48:39'),
(24, 'reports.export', 'Export Reports', 'reports', '2025-11-28 04:48:39', '2025-11-28 04:48:39'),
(25, 'reports.analytics', 'View Analytics', 'reports', '2025-11-28 04:48:39', '2025-11-28 04:48:39'),
(26, 'settings.view', 'View Settings', 'settings', '2025-11-28 04:48:39', '2025-11-28 04:48:39'),
(27, 'settings.edit', 'Edit Settings', 'settings', '2025-11-28 04:48:39', '2025-11-28 04:48:39'),
(28, 'settings.system', 'System Configuration', 'settings', '2025-11-28 04:48:39', '2025-11-28 04:48:39');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `display_name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `display_name`, `description`, `created_at`, `updated_at`) VALUES
(1, 'super_admin', 'Super Administrator', 'Full system access with all permissions', '2025-11-28 04:48:39', '2025-11-28 04:48:39'),
(3, 'admin_state', 'State Admin', 'Administrator with state-level access', '2025-11-28 04:48:39', '2025-12-03 06:23:48'),
(4, 'document_processor', 'Document Processor', 'Processes and verifies customer documents', '2025-11-28 04:48:39', '2025-11-28 04:48:39'),
(5, 'billing_manager', 'Billing Manager', 'Manages invoices and payments', '2025-11-28 04:48:39', '2025-11-28 04:48:39'),
(6, 'accessories_manager', 'Accessories Manager', 'Manages accessories inventory', '2025-11-28 04:48:39', '2025-11-28 04:48:39'),
(7, 'customer', 'Customer', 'End user customer', '2025-11-28 04:48:39', '2025-11-28 04:48:39'),
(8, 'partner', 'Partner', 'Full system access except deleting super admin', '2025-12-03 05:52:45', '2025-12-03 06:00:07'),
(9, 'admin_district', 'District Admin', 'Administrator with district-level access', '2025-12-03 06:26:24', '2025-12-03 06:26:24');

-- --------------------------------------------------------

--
-- Table structure for table `role_permissions`
--

CREATE TABLE `role_permissions` (
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `permission_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_permissions`
--

INSERT INTO `role_permissions` (`role_id`, `permission_id`) VALUES
(1, 1),
(1, 2),
(1, 3),
(1, 4),
(1, 5),
(1, 6),
(1, 7),
(1, 8),
(1, 9),
(1, 10),
(1, 11),
(1, 12),
(1, 13),
(1, 14),
(1, 15),
(1, 16),
(1, 17),
(1, 18),
(1, 19),
(1, 20),
(1, 21),
(1, 22),
(1, 23),
(1, 24),
(1, 25),
(1, 26),
(1, 27),
(1, 28),
(3, 1),
(3, 2),
(3, 3),
(3, 10),
(3, 12),
(3, 13),
(3, 15),
(3, 19),
(3, 23),
(4, 10),
(4, 13),
(4, 14),
(5, 15),
(5, 16),
(5, 17),
(5, 18),
(5, 23),
(6, 19),
(6, 20),
(6, 21),
(6, 22),
(6, 23),
(7, 10),
(7, 11),
(7, 15),
(9, 1),
(9, 2),
(9, 3),
(9, 10),
(9, 12),
(9, 13),
(9, 15),
(9, 19),
(9, 23);

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('1Q7MgmKlkldwk7HjJdChVpYnLQOIY7p2zcB7hPMQ', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZ2Z1M2ZENU1tSnlsSXluSjlZV2ZvRU9YNFd6UVJ1Y1ppOVRKd2JPVCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fX0=', 1765285747),
('4bCycftbH4kMYI08a4BcBFoa2EPujUPmgBYt0uvu', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiVWx0ZUdERjZPRXpjcnlzRHZNQ2d6dFRHOUxLUFN1QUgwcWkxb210aiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fX0=', 1765279794),
('57kbBVAtce6YoK2DOhhbjTQii2ryhfzWHadUWMTa', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMU5tM2NDZ2V0Y1NIVEVZbVVaWk01c1NnTFBtcERrbVUwallzdGcwNiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fX0=', 1765285464),
('6IdyqEsAzu130ckjHhhn5EVqI5nwrCdLY9wZlz26', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZXhhb2w3bVh5djBSaks1ejJxVXJXV1dXOVhJYk5XeXA5R0ZpM1BIdyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fX0=', 1765279494),
('8b5enTlpKvaEHUGcS2OEhSwel2vLFyCJpGckbLqF', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiclBHNmZ4SlcwcGVBYWNWbWZodURkcFgwVVl3d3ZXSlpmMjlFRkRWSSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fX0=', 1765284703),
('aKqyBDbhescHNTMQN3ywl03Dp6LrTarmZmkc2NRJ', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTGpKelNYZmtxajJhdzRHSnczOVpWUXVvZ2h0Z2I1SnZ6bktVdnRQRSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fX0=', 1765279947),
('aTiaJVRUcFHtV8jjhXvxvdJwYMlAU7h4AgDothsy', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoickhRajhJaklRd3VPaUhGcFk1eUtZSVJoeURhTElTTmZrYzJJeU5hQiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fX0=', 1765284363),
('aUuk5RgFu50EOowqiYl0mmeA3jbJto61ne6DHdKN', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiS1VVWkZOWVBON1VkQ0Z1ZTJjQ0FSeTZpV1M1UTJ2cGZrM21WaUIyTiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fX0=', 1765279900),
('BgIdpW2abkhPHvaqsvtNyEaWAmV1YGNdyKfSfh67', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiUUtkOTE1djdtRkVoWnNQaUN0OEdSM3lnY0Rla0RGRXREV3d0bmNZOSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fX0=', 1765279985),
('BYGsjFdUzp7d4KtEeqhy5uMKGG2mjAA4zH7R37MQ', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTmJkWWZNNWppU2xFUGZWMnBsaFdFYm5LMmZ1dlpMRFMwQUxyR3J1QyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fX0=', 1765285830),
('CxKUhmWn7JeHTviq8aZi3z1V4Xi4FvXymMAp8C1w', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoibVFUZTQwSjh6VGNPTzRuUGxmWDZ3YWZsckQxdXBSY2ZDZ29aampOVyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fX0=', 1765281407),
('DLpb4pE9Vd9TOwBCvVJS6IKrI5OVoXeFWyThPID2', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiVW5RZ0FEZjRhNkhvMk5XbU5OOWxHSlZiZ0VzcG4xa1ZhVldDQzdseCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fX0=', 1765279694),
('eb6QG87yew8SoPwmBbsLfA6GfkNqECKqNB0vIuQX', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSWhaOEtkd1VvYXFyZnZpYjRSdWJvV1lmSkprREh3OWRiZ1VWejVKdiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fX0=', 1765285246),
('fFz6Q22x8ht6KzX60daUYgtXk5HpRR8F6vLYxQ3a', 35, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiSzRSREpMSjBkalZpMGIxUWtlcXh5WHlyeHBwcEJZbXgycHlCbnkyMiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTU6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9jdXN0b21lci9hcHBsaWNhdGlvbnMvMjAvZG93bmxvYWQiO3M6NToicm91dGUiO3M6MzA6ImN1c3RvbWVyLmFwcGxpY2F0aW9ucy5kb3dubG9hZCI7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjM1O30=', 1765285947),
('fzrlQf5h8sow5E7MIBatkAQxEYm9UppD83li2IT8', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiWTlsV0hSem5HeFNJd1E0TzlMc1BRMnRPeVZlM1FVTWFBWlh6NkZtcyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fX0=', 1765279595),
('GNdhlZNVTPoGsxyXLZOce92MKnIdnSj6vvj7XmIa', 25, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiTEhoaUpFVUxTa0VmcVZBNGFWQk1FNXVaS2kxVWFDS2poUVQwYUNTeiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDk6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9zdGF0ZS1hZG1pbi9hcHBsaWNhdGlvbnMvMjAiO3M6NToicm91dGUiO3M6Mjk6InN0YXRlLWFkbWluLmFwcGxpY2F0aW9ucy5zaG93Ijt9czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MjU7fQ==', 1765286324),
('htKNf9zn9ISJMAGI0GhUFhRYnEP6r7R85EQowVN3', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiS2lqWTBuQUxJbGlwOExTVjY1cHhTZ0EzZ2phQjg4NmlweGVUQVlKYyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fX0=', 1765279564),
('jEXw2XDdFEZW9ed5GJNL1s8jOvHklUDG8uRJpswd', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoibWtQVGZWVDE4ekJyUFptR2dHMDBuVWR4T3RNZjU1YTdLcGJLYUFKSSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fX0=', 1765285381),
('jn1XaIifh5w4WNPZbSdc9eJrdjqV750HNgjwJm1i', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidk90TzdKdWpuWFRHSlFPc1RmSXV2NUtlMldMcXhleHhXSmdmWmI1OCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fX0=', 1765285924),
('l0boDzxrILOoCRWAG50xqikiw6FG7k6vMoY9RSq5', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoid0NiSVdVRVpuTU9odFNaaXFsbFgwc0d5Z3VyODZxbkNhaGpuVzNGSSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fX0=', 1765281484),
('NPTprgdaKZTCGTBJKspUCvvVCMARS5iKUhmCG0Xz', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiU2tCdzBjM3ZjMmlBc0VGVmxLZXpwVG1NYnZHaG1rYmx1NWxPYjByUCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fX0=', 1765285699),
('Q198eCb2DI8mZgwiWZwOlddfbVtV1Dv3Wp0wmiTY', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiOHd2U2ZyWkZHVmZxcEx6QWdJZnRscGtIeUIwVkdJQUpiWlhpMmJjYiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fX0=', 1765285184),
('tTXfdqvU7a8zjhVsmTi4IHZD3ySHIy5c1SssfglE', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSzYyMDZnNHRQbFhDbXFiMkNxWE9YeHFGejRBRFBNejJBMU9lVWNTWSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fX0=', 1765278814),
('U3u4wCVUpyg7fXV9NxxcrhewLyPkf91aLyJ2aZTw', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidnZPREhjYU5Ma3JwdzVzMjZkMlE3b1R5cWwxbGVtYWtBR2pheWJBSyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fX0=', 1765281712),
('ulvpedPPj7HUkI0uFVE7YDNnwI3jq7RWTXNF3Oty', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiaTN4c2pkQVI5WEtOQjZLV3dmcWtueTYyYjRvWHRjeDM1VHI3QWhUayI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fX0=', 1765284447),
('wEnqHaMSU0IsmroI8jq4hu0QzR4YSUKrEUI7VUR4', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiT3d0SHY1Z2VGMHc3cnhvSHg0TGk0VjJyYVRQT09UcW00NUJBS1NXSyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fX0=', 1765285588),
('y80wA1YY4FS0aJhl7F56Cr93PytOZT29M3ljDdh6', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNDZLelpCNFNmZVRma2pEeUFhVm1zVTlJdWtPYnFLa3E3NEQ0MDVZUCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fX0=', 1765284427),
('ZOe78Y7uc72esJl6KMNksoUDMn13ej8C5Jjy0UL6', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMmcxaTNrWWlXT21waTZadWVCRGc3MWhSamEyU3d1amZpdVl3Zm01TyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fX0=', 1765280022);

-- --------------------------------------------------------

--
-- Table structure for table `states`
--

CREATE TABLE `states` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `code` varchar(10) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `states`
--

INSERT INTO `states` (`id`, `name`, `code`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Uttar Pradesh', 'UP', 1, '2025-12-01 06:23:47', '2025-12-01 06:23:47'),
(2, 'Uttarakhand', 'UK', 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48'),
(3, 'Jharkhand', 'JH', 1, '2025-12-01 06:23:48', '2025-12-01 06:23:48');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `role` varchar(50) NOT NULL,
  `status` enum('active','inactive','suspended','pending') NOT NULL DEFAULT 'pending',
  `partner_id` bigint(20) UNSIGNED DEFAULT NULL,
  `state_id` bigint(20) UNSIGNED DEFAULT NULL,
  `district_id` bigint(20) UNSIGNED DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `pincode` varchar(10) DEFAULT NULL,
  `profile_completed` tinyint(1) NOT NULL DEFAULT 0,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `email_verified` tinyint(1) NOT NULL DEFAULT 0,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `last_login_at` timestamp NULL DEFAULT NULL,
  `last_login_ip` varchar(45) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `role`, `status`, `partner_id`, `state_id`, `district_id`, `phone`, `address`, `pincode`, `profile_completed`, `email_verified_at`, `email_verified`, `password`, `remember_token`, `last_login_at`, `last_login_ip`, `created_at`, `updated_at`) VALUES
(1, 'Admin User', 'admin@rtotool.com', 'admin_state', 'active', NULL, 3, 89, '9876543212', '943 Maeve FreewayHilberthaven, ND 74792', NULL, 0, '2025-11-30 23:17:46', 0, '$2y$12$fADRe4ozRRHlU3LbJCtF1eYoqmEXjff1sKjMxpt7SH39SZG5DNn5a', 'x3WsfaxSakCyRoz8op1FkCRIHulZf8RK2g5QxPG7U1OY8qlWNCPx4ztUrPcU', '2025-12-08 07:47:37', '127.0.0.1', '2025-11-28 04:48:40', '2025-12-08 07:47:37'),
(12, 'Super Admin', 'superadmin@rtotool.com', 'super_admin', 'active', NULL, NULL, NULL, '9876543210', NULL, NULL, 0, '2025-12-04 10:38:10', 0, '$2y$12$UjrXISOl2NcSvJjWSBA4p.J1cLPAsAsPoD6KGS.b/m/XxDe2cInZm', NULL, '2025-12-09 13:02:35', '127.0.0.1', '2025-11-30 23:17:44', '2025-12-09 13:02:35'),
(14, 'Document Processor', 'processor@rtotool.com', 'document_processor', 'active', NULL, 1, 55, '9876543213', NULL, NULL, 0, '2025-12-04 10:38:11', 0, '$2y$12$GZuHBMI4OhSUOhsdHY/JXO6jI0f0RUBE8koOxBYr1/78DO5YvK3Be', NULL, '2025-12-09 13:08:33', '127.0.0.1', '2025-11-30 23:17:44', '2025-12-09 13:08:33'),
(15, 'Billing Manager', 'billing@rtotool.com', 'billing_manager', 'active', NULL, 1, 55, '9876543214', NULL, '250001', 0, '2025-12-04 10:38:11', 0, '$2y$12$5aTPoAxXdG/Nlejn/CBvheEiiWpMJOMm0p0zzyd1XIMsmmzArtkQa', NULL, '2025-12-09 13:10:35', '127.0.0.1', '2025-11-30 23:17:44', '2025-12-09 13:10:35'),
(16, 'Accessories Manager', 'accessories@rtotool.com', 'accessories_manager', 'active', NULL, 1, 55, '9876543215', NULL, NULL, 0, '2025-12-04 10:38:12', 0, '$2y$12$2OaFVkmQlS1yljaKbxSF.eyHlCwIGp.XAo92/QPlae1ZdIN5ibYWq', NULL, '2025-12-09 13:09:21', '127.0.0.1', '2025-11-30 23:17:44', '2025-12-09 13:09:21'),
(22, 'vasudev', 'vasudev@rtotool.com', 'customer', 'active', NULL, 1, 55, '8975462131', 'Modinagar', '201204', 1, '2025-12-02 09:35:55', 0, '$2y$12$RdgK1XYxraCkjz4M6DwmCuhR9yvzHM1xgZiBv4wm5NLEtnQVz328W', NULL, '2025-12-08 06:25:28', '127.0.0.1', '2025-12-02 09:35:55', '2025-12-08 06:25:28'),
(23, 'yash', 'partner@p.com', 'partner', 'active', NULL, 2, 85, NULL, NULL, NULL, 0, '2025-12-03 06:13:48', 0, '$2y$12$aXFyfbBUYJMPX/EjAT8c8u9Eho4VH.NelMYXIN0ve9Afui.VBWjlm', NULL, '2025-12-09 13:03:11', '127.0.0.1', '2025-12-03 06:13:48', '2025-12-09 13:03:11'),
(24, 'Admin District', 'admindistrict@rtotool.com', 'admin_district', 'active', NULL, NULL, 55, '8978978978', NULL, '250001', 0, '2025-12-03 07:41:34', 0, '$2y$12$G9RuAjicDTZaNH/uiFdKce0tiTxhS4DgdWPK.WOA50VT7WsTlGqo.', NULL, '2025-12-09 13:06:36', '127.0.0.1', '2025-12-03 07:41:34', '2025-12-09 13:17:53'),
(25, 'Up Admin', 'upadmin@rto.com', 'admin_state', 'active', NULL, 1, 2, '7568594552', NULL, NULL, 0, '2025-12-03 09:49:21', 0, '$2y$12$k.cqOFRUd67Te4tKTQFLsen7BK7CCPG2sHvBScABYZSib/E6seOhK', NULL, '2025-12-09 13:04:32', '127.0.0.1', '2025-12-03 09:49:21', '2025-12-09 13:04:32'),
(28, 'Fitness Section', 'fitness@rtotool.com', 'section_fitness', 'active', NULL, 1, 55, '9876543217', NULL, NULL, 0, '2025-12-04 10:38:12', 0, '$2y$12$Y7qco7gMht1OVDt0OXZrBeK0IqCnRcWBCMyJUBYCqsoZ0ZQhe4TpC', NULL, '2025-12-08 05:06:02', '127.0.0.1', '2025-12-04 10:38:13', '2025-12-08 05:06:02'),
(29, 'GPS Section', 'gps@rtotool.com', 'section_gps', 'active', NULL, 1, 55, '9876543218', NULL, NULL, 0, '2025-12-04 10:38:12', 0, '$2y$12$48qXZU11Ozvu6eTf0KflXOtI0oShCZgQCzrEkmKVjnAcNWC3fLAJu', NULL, NULL, NULL, '2025-12-04 10:38:13', '2025-12-04 11:31:15'),
(30, 'Speed Cam Section', 'speedcam@rtotool.com', 'section_speed_cam', 'active', NULL, 1, 55, '9876543219', NULL, NULL, 0, '2025-12-04 10:38:12', 0, '$2y$12$Swn3eKbg6DFNq8yW4qXcIOXJ9HvWMcsEhgPHILwo9hr3w/HiQCV0G', NULL, NULL, NULL, '2025-12-04 10:38:13', '2025-12-04 11:31:15'),
(31, 'Reflective Tape Section', 'reflectivetape@rtotool.com', 'section_reflective_tape', 'active', NULL, 1, 55, '9876543220', NULL, NULL, 0, '2025-12-04 10:38:13', 0, '$2y$12$GxCDgP4baE16jq8.g4DNn.X/urWqcU4KfzysaBT5IyYHa.G0BAkba', NULL, NULL, NULL, '2025-12-04 10:38:13', '2025-12-04 11:31:15'),
(32, 'Fire Cylinder Section', 'firecylinder@rtotool.com', 'section_fire_cylinder', 'active', NULL, 1, 55, '9876543221', NULL, NULL, 0, '2025-12-04 10:38:13', 0, '$2y$12$Qtd2HW9IkHIesMav9WNTIu0anw35M//P5VdRCgO0Ck/3.9YRIRb.G', NULL, '2025-12-08 09:52:11', '127.0.0.1', '2025-12-04 10:38:13', '2025-12-08 09:52:11'),
(33, 'First Aid Section', 'firstaid@rtotool.com', 'section_first_aid', 'active', NULL, 1, 55, '9876543222', NULL, NULL, 0, '2025-12-04 10:38:13', 0, '$2y$12$82FV0gcGtHJTLHjLLCHL2uNs41xGodVZi7H9O4n9I0gD.AqjXuUk.', NULL, NULL, NULL, '2025-12-04 10:38:13', '2025-12-04 11:31:15'),
(35, 'YASH', 'yashpanwar.gms@gmail.com', 'customer', 'active', NULL, NULL, NULL, '7505992627', 'MEERUT', '250001', 1, '2025-12-08 09:55:05', 1, '$2y$12$iUlbaKCCyx34aZA7bvvn2.1yjmX.BJkCQf/qbUlWK/YMYaRpOXywC', NULL, '2025-12-09 13:12:12', '127.0.0.1', '2025-12-08 09:54:31', '2025-12-09 13:12:12');

-- --------------------------------------------------------

--
-- Table structure for table `vehicle_details`
--

CREATE TABLE `vehicle_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `application_id` bigint(20) UNSIGNED NOT NULL,
  `vehicle_rc` varchar(20) DEFAULT NULL,
  `insurance_policy` varchar(50) DEFAULT NULL,
  `insurance_expiry` date DEFAULT NULL,
  `pucc_number` varchar(30) DEFAULT NULL,
  `pucc_expiry` date DEFAULT NULL,
  `aadhar_number` varchar(12) DEFAULT NULL,
  `owner_name` varchar(100) DEFAULT NULL,
  `driver_name` varchar(100) DEFAULT NULL,
  `co_owner_name` varchar(100) DEFAULT NULL,
  `mobile_number` varchar(10) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL,
  `vehicle_number` varchar(20) DEFAULT NULL,
  `chassis_number` varchar(17) DEFAULT NULL,
  `engine_number` varchar(20) DEFAULT NULL,
  `registration_form_number` varchar(30) DEFAULT NULL,
  `tax_receipt_number` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `vehicle_details`
--

INSERT INTO `vehicle_details` (`id`, `application_id`, `vehicle_rc`, `insurance_policy`, `insurance_expiry`, `pucc_number`, `pucc_expiry`, `aadhar_number`, `owner_name`, `driver_name`, `co_owner_name`, `mobile_number`, `email`, `location`, `latitude`, `longitude`, `city`, `state`, `vehicle_number`, `chassis_number`, `engine_number`, `registration_form_number`, `tax_receipt_number`, `created_at`, `updated_at`) VALUES
(20, 20, 'AH45GD7856', '56546456121', '2025-11-30', '1231232312321', '2025-11-27', '123465897855', 'yash', 'sumit', 'depu', '7505992627', 'yashpanwar.gms@gmail.com', 'IIMT University, Kila Road, Meerut, Uttar Pradesh, 250001, India', 28.99908358, 77.76115537, 'Meerut', 'Uttar Pradesh', 'UP12AZ8010', '56456564564656456', '8797895465445', '7505992627', '7897998456456525', '2025-12-08 08:05:35', '2025-12-09 11:07:16'),
(22, 22, 'GH54JK3215', '85287044560', '2025-12-03', '7984159871323844', '2025-12-01', '872546314785', 'HARSH', 'SUMIT', 'DEEP', '7505992627', 'yashpanwar.gms@gmail.com', 'Chacha, Sardhana, Meerut, Uttar Pradesh, 250342, India', 29.14943276, 77.60381699, 'Meerut', 'Uttar Pradesh', 'UP17HG8201', '65478200321876145', '856408760522', '7505992627', '850255236655', '2025-12-09 05:22:24', '2025-12-09 05:22:24'),
(23, 23, 'JH56TR8754', '7894561235', NULL, '6587945623584', NULL, '460285812855', 'VISHAL', 'VANSH', 'VIVEK', '9630258777', 'yashpanwar2627@gmail.com', 'Lisari, Meerut, Uttar Pradesh, 250002, India', 28.93785536, 77.69877791, 'Meerut', 'Uttar Pradesh', 'UP17TH8795', '85555555555555555', '8923045896320', '9878644643', '85654144555', '2025-12-09 06:15:42', '2025-12-09 06:15:42');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `applications`
--
ALTER TABLE `applications`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `applications_reference_number_unique` (`reference_number`),
  ADD KEY `applications_customer_id_status_index` (`customer_id`,`status`),
  ADD KEY `applications_assigned_to_foreign` (`assigned_to`),
  ADD KEY `applications_assigned_accessories_manager_id_foreign` (`assigned_accessories_manager_id`),
  ADD KEY `applications_assigned_section_manager_id_foreign` (`assigned_section_manager_id`),
  ADD KEY `applications_assigned_billing_manager_id_foreign` (`assigned_billing_manager_id`);

--
-- Indexes for table `application_documents`
--
ALTER TABLE `application_documents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `application_documents_verified_by_foreign` (`verified_by`),
  ADD KEY `application_documents_parent_document_id_foreign` (`parent_document_id`),
  ADD KEY `application_documents_application_id_category_index` (`application_id`,`category`),
  ADD KEY `application_documents_status_index` (`status`);

--
-- Indexes for table `application_section_assignments`
--
ALTER TABLE `application_section_assignments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `app_section_unique` (`application_id`,`section_manager_id`),
  ADD KEY `application_section_assignments_section_manager_id_foreign` (`section_manager_id`),
  ADD KEY `application_section_assignments_assigned_by_foreign` (`assigned_by`);

--
-- Indexes for table `application_status_history`
--
ALTER TABLE `application_status_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `application_status_history_changed_by_foreign` (`changed_by`),
  ADD KEY `application_status_history_application_id_index` (`application_id`);

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `audit_logs_user_id_action_created_at_index` (`user_id`,`action`,`created_at`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `districts`
--
ALTER TABLE `districts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `districts_state_id_foreign` (`state_id`);

--
-- Indexes for table `email_verification_tokens`
--
ALTER TABLE `email_verification_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email_verification_tokens_token_unique` (`token`),
  ADD KEY `email_verification_tokens_user_id_foreign` (`user_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `login_attempts`
--
ALTER TABLE `login_attempts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `login_attempts_email_attempted_at_index` (`email`,`attempted_at`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_unique` (`name`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_unique` (`name`);

--
-- Indexes for table `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD PRIMARY KEY (`role_id`,`permission_id`),
  ADD KEY `role_permissions_permission_id_foreign` (`permission_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `states`
--
ALTER TABLE `states`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `states_code_unique` (`code`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_partner_id_foreign` (`partner_id`),
  ADD KEY `users_state_id_foreign` (`state_id`),
  ADD KEY `users_district_id_foreign` (`district_id`);

--
-- Indexes for table `vehicle_details`
--
ALTER TABLE `vehicle_details`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `vehicle_details_application_id_unique` (`application_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `applications`
--
ALTER TABLE `applications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `application_documents`
--
ALTER TABLE `application_documents`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=181;

--
-- AUTO_INCREMENT for table `application_section_assignments`
--
ALTER TABLE `application_section_assignments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `application_status_history`
--
ALTER TABLE `application_status_history`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=127;

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=765;

--
-- AUTO_INCREMENT for table `districts`
--
ALTER TABLE `districts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=113;

--
-- AUTO_INCREMENT for table `email_verification_tokens`
--
ALTER TABLE `email_verification_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `login_attempts`
--
ALTER TABLE `login_attempts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=385;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `states`
--
ALTER TABLE `states`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `vehicle_details`
--
ALTER TABLE `vehicle_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `applications`
--
ALTER TABLE `applications`
  ADD CONSTRAINT `applications_assigned_accessories_manager_id_foreign` FOREIGN KEY (`assigned_accessories_manager_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `applications_assigned_billing_manager_id_foreign` FOREIGN KEY (`assigned_billing_manager_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `applications_assigned_section_manager_id_foreign` FOREIGN KEY (`assigned_section_manager_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `applications_assigned_to_foreign` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `applications_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `application_documents`
--
ALTER TABLE `application_documents`
  ADD CONSTRAINT `application_documents_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `application_documents_parent_document_id_foreign` FOREIGN KEY (`parent_document_id`) REFERENCES `application_documents` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `application_documents_verified_by_foreign` FOREIGN KEY (`verified_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `application_section_assignments`
--
ALTER TABLE `application_section_assignments`
  ADD CONSTRAINT `application_section_assignments_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `application_section_assignments_assigned_by_foreign` FOREIGN KEY (`assigned_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `application_section_assignments_section_manager_id_foreign` FOREIGN KEY (`section_manager_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `application_status_history`
--
ALTER TABLE `application_status_history`
  ADD CONSTRAINT `application_status_history_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `application_status_history_changed_by_foreign` FOREIGN KEY (`changed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD CONSTRAINT `audit_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `districts`
--
ALTER TABLE `districts`
  ADD CONSTRAINT `districts_state_id_foreign` FOREIGN KEY (`state_id`) REFERENCES `states` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `email_verification_tokens`
--
ALTER TABLE `email_verification_tokens`
  ADD CONSTRAINT `email_verification_tokens_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD CONSTRAINT `role_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_district_id_foreign` FOREIGN KEY (`district_id`) REFERENCES `districts` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `users_partner_id_foreign` FOREIGN KEY (`partner_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `users_state_id_foreign` FOREIGN KEY (`state_id`) REFERENCES `states` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `vehicle_details`
--
ALTER TABLE `vehicle_details`
  ADD CONSTRAINT `vehicle_details_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
