-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 05, 2025 at 02:29 PM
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
(10, 14, NULL, NULL, NULL, NULL, 'APP20251202AMPM', 'submitted', 'pending', NULL, NULL, NULL, '2025-12-04 06:30:40', '2025-12-02 11:08:19', '2025-12-05 10:09:15'),
(11, 14, NULL, NULL, NULL, NULL, 'APP202512024RAD', 'submitted', 'pending', NULL, NULL, NULL, NULL, '2025-12-02 11:08:20', '2025-12-05 10:08:27'),
(12, 14, NULL, NULL, NULL, NULL, 'APP20251202TA6P', 'submitted', 'pending', NULL, NULL, NULL, '2025-12-05 10:08:38', '2025-12-02 11:08:20', '2025-12-05 10:08:47'),
(13, 14, NULL, 16, NULL, 15, 'APP20251202LU4B', 'completed', 'paid', 8520.00, '2025-12-05 12:59:15', NULL, '2025-12-05 12:59:15', '2025-12-02 11:12:50', '2025-12-05 12:59:15'),
(14, 14, NULL, 16, NULL, 15, 'APP20251202WSA8', 'verified', 'pending', 8010.00, NULL, '2025-12-03 04:27:46', NULL, '2025-12-02 11:18:01', '2025-12-05 13:11:19'),
(16, 14, NULL, 16, NULL, 15, 'APP20251204ZD8G', 'completed', 'paid', 4500.00, '2025-12-05 13:06:45', '2025-12-05 07:45:43', '2025-12-05 13:06:45', '2025-12-04 07:24:27', '2025-12-05 13:06:45'),
(17, 14, 14, 16, NULL, 15, 'APP20251204LSG8', 'completed', 'paid', 5000.00, '2025-12-05 13:08:27', '2025-12-05 07:31:38', '2025-12-05 13:08:27', '2025-12-04 10:28:35', '2025-12-05 13:08:27'),
(18, 14, NULL, 16, NULL, 15, 'APP20251205NFDZ', 'completed', 'paid', 6512.00, '2025-12-05 13:09:39', '2025-12-05 10:23:55', '2025-12-05 13:09:39', '2025-12-05 10:22:24', '2025-12-05 13:09:39');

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
  `status` enum('pending','verified','rejected') NOT NULL DEFAULT 'pending',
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
(46, 14, 'vehicle_rc', NULL, 'hoodie.jpg', 'b97e126e-f61a-4fef-84c9-51a7621162b4.jpg', 'applications/14/documents/b97e126e-f61a-4fef-84c9-51a7621162b4.jpg', 'image/jpeg', 7802, 'pending', NULL, NULL, NULL, 1, NULL, '2025-12-02 11:44:25', '2025-12-02 11:44:25'),
(47, 14, 'insurance', NULL, 'car.jpg', '33bd06cc-195d-491e-8d9b-6c83e982efc7.jpg', 'applications/14/documents/33bd06cc-195d-491e-8d9b-6c83e982efc7.jpg', 'image/jpeg', 11465, 'pending', NULL, NULL, NULL, 1, NULL, '2025-12-02 11:59:44', '2025-12-02 11:59:44'),
(48, 14, 'pucc', NULL, 'car.jpg', '6f6feedb-c94a-4e0e-a367-ca8c59b73956.jpg', 'applications/14/documents/6f6feedb-c94a-4e0e-a367-ca8c59b73956.jpg', 'image/jpeg', 11465, 'pending', NULL, NULL, NULL, 1, NULL, '2025-12-02 11:59:44', '2025-12-02 11:59:44'),
(49, 14, 'aadhar', NULL, 'car.jpg', '3ccbed12-6f44-4b8f-a615-a888184d3826.jpg', 'applications/14/documents/3ccbed12-6f44-4b8f-a615-a888184d3826.jpg', 'image/jpeg', 11465, 'pending', NULL, NULL, NULL, 1, NULL, '2025-12-02 11:59:44', '2025-12-02 11:59:44'),
(50, 14, 'owner_photo', NULL, 'cargoo.jpg', 'c1093e23-cb74-45fc-98b7-51830b9ddd7d.jpg', 'applications/14/documents/c1093e23-cb74-45fc-98b7-51830b9ddd7d.jpg', 'image/jpeg', 618892, 'pending', NULL, NULL, NULL, 1, NULL, '2025-12-02 11:59:44', '2025-12-02 11:59:44'),
(51, 14, 'driver_photo', NULL, 'car.jpg', '67860f62-1d2d-4c17-a092-eead774718c7.jpg', 'applications/14/documents/67860f62-1d2d-4c17-a092-eead774718c7.jpg', 'image/jpeg', 11465, 'pending', NULL, NULL, NULL, 1, NULL, '2025-12-02 11:59:44', '2025-12-02 11:59:44'),
(52, 14, 'tax_receipt', NULL, 'car.jpg', 'a3f155b4-649a-4761-8617-c59a32dcaf42.jpg', 'applications/14/documents/a3f155b4-649a-4761-8617-c59a32dcaf42.jpg', 'image/jpeg', 11465, 'pending', NULL, NULL, NULL, 1, NULL, '2025-12-02 11:59:44', '2025-12-02 11:59:44'),
(53, 14, 'chassis_video', NULL, '240_F_360465490_1KTvPgUAXOmLideKUIMrsCOHOwoht5Mk_ST.mp4', 'bb489893-9417-4e87-8d08-78f5f620f8e0.mp4', 'applications/14/documents/bb489893-9417-4e87-8d08-78f5f620f8e0.mp4', 'video/mp4', 328866, 'pending', NULL, NULL, NULL, 1, NULL, '2025-12-02 11:59:44', '2025-12-02 11:59:44'),
(54, 14, 'vehicle_photo', 'front', 'car.jpg', 'e5e37136-a394-4d2a-accd-7178df9f01d4.jpg', 'applications/14/documents/e5e37136-a394-4d2a-accd-7178df9f01d4.jpg', 'image/jpeg', 11465, 'pending', NULL, NULL, NULL, 1, NULL, '2025-12-02 11:59:44', '2025-12-02 11:59:44'),
(55, 14, 'vehicle_photo', 'back', 'car.jpg', '8f878a90-9cd8-4e32-9a21-87ef7f890567.jpg', 'applications/14/documents/8f878a90-9cd8-4e32-9a21-87ef7f890567.jpg', 'image/jpeg', 11465, 'pending', NULL, NULL, NULL, 1, NULL, '2025-12-02 11:59:44', '2025-12-02 11:59:44'),
(56, 14, 'vehicle_photo', 'left_side', 'car.jpg', '9aedeeee-a274-452a-8fe8-23c99339cdd4.jpg', 'applications/14/documents/9aedeeee-a274-452a-8fe8-23c99339cdd4.jpg', 'image/jpeg', 11465, 'pending', NULL, NULL, NULL, 1, NULL, '2025-12-02 11:59:44', '2025-12-02 11:59:44'),
(57, 14, 'vehicle_photo', 'right_side', 'car.jpg', '48ce5abd-4878-47d9-b555-fa2ea2c37916.jpg', 'applications/14/documents/48ce5abd-4878-47d9-b555-fa2ea2c37916.jpg', 'image/jpeg', 11465, 'pending', NULL, NULL, NULL, 1, NULL, '2025-12-02 11:59:44', '2025-12-02 11:59:44'),
(66, 14, 'vehicle_photo', 'front', 'hoodie.jpg', 'da368746-e610-4a6d-908c-beb52dff2d51.jpg', 'applications/14/documents/da368746-e610-4a6d-908c-beb52dff2d51.jpg', 'image/jpeg', 7802, 'pending', NULL, NULL, NULL, 1, NULL, '2025-12-02 13:07:14', '2025-12-02 13:07:14'),
(67, 14, 'vehicle_photo', 'back', 'car.jpg', '4a9d075d-a750-4a25-b3be-bcae1463ef51.jpg', 'applications/14/documents/4a9d075d-a750-4a25-b3be-bcae1463ef51.jpg', 'image/jpeg', 11465, 'pending', NULL, NULL, NULL, 1, NULL, '2025-12-02 13:07:14', '2025-12-02 13:07:14'),
(68, 14, 'vehicle_photo', 'left_side', 'car.jpg', 'd3170870-a2de-4431-98b5-fa63c2d9e97d.jpg', 'applications/14/documents/d3170870-a2de-4431-98b5-fa63c2d9e97d.jpg', 'image/jpeg', 11465, 'pending', NULL, NULL, NULL, 1, NULL, '2025-12-02 13:07:14', '2025-12-02 13:07:14'),
(69, 14, 'vehicle_photo', 'right_side', 'car.jpg', '829e58d5-9000-495f-8d27-c6f97c78d1fb.jpg', 'applications/14/documents/829e58d5-9000-495f-8d27-c6f97c78d1fb.jpg', 'image/jpeg', 11465, 'pending', NULL, NULL, NULL, 1, NULL, '2025-12-02 13:07:15', '2025-12-02 13:07:15'),
(70, 17, 'vehicle_rc', NULL, 'car.jpg', 'cc144167-e365-45ae-8526-305d6917c513.jpg', 'applications/17/documents/cc144167-e365-45ae-8526-305d6917c513.jpg', 'image/jpeg', 11465, 'pending', NULL, NULL, NULL, 1, NULL, '2025-12-05 07:31:26', '2025-12-05 07:31:26'),
(71, 17, 'insurance', NULL, 'car.jpg', 'f8becb7b-1664-45b3-9ae2-d66873f75aea.jpg', 'applications/17/documents/f8becb7b-1664-45b3-9ae2-d66873f75aea.jpg', 'image/jpeg', 11465, 'pending', NULL, NULL, NULL, 1, NULL, '2025-12-05 07:31:26', '2025-12-05 07:31:26'),
(72, 17, 'pucc', NULL, 'car.jpg', '0a4429ef-c58e-42af-8f27-c9b1bc9fa1d5.jpg', 'applications/17/documents/0a4429ef-c58e-42af-8f27-c9b1bc9fa1d5.jpg', 'image/jpeg', 11465, 'pending', NULL, NULL, NULL, 1, NULL, '2025-12-05 07:31:26', '2025-12-05 07:31:26'),
(73, 17, 'aadhar', NULL, 'car.jpg', '55fcde75-8b08-47d0-abf8-8598e13bbe9f.jpg', 'applications/17/documents/55fcde75-8b08-47d0-abf8-8598e13bbe9f.jpg', 'image/jpeg', 11465, 'pending', NULL, NULL, NULL, 1, NULL, '2025-12-05 07:31:26', '2025-12-05 07:31:26'),
(74, 17, 'owner_photo', NULL, 'car.jpg', '574a6e76-936e-4966-ba04-18bc316cde63.jpg', 'applications/17/documents/574a6e76-936e-4966-ba04-18bc316cde63.jpg', 'image/jpeg', 11465, 'pending', NULL, NULL, NULL, 1, NULL, '2025-12-05 07:31:26', '2025-12-05 07:31:26'),
(75, 17, 'driver_photo', NULL, 'car.jpg', '3c8d4ea4-8cf8-4a82-9e2f-4f9af0290d6e.jpg', 'applications/17/documents/3c8d4ea4-8cf8-4a82-9e2f-4f9af0290d6e.jpg', 'image/jpeg', 11465, 'pending', NULL, NULL, NULL, 1, NULL, '2025-12-05 07:31:26', '2025-12-05 07:31:26'),
(76, 17, 'tax_receipt', NULL, 'car.jpg', '8406bd57-bad8-44ce-942c-38528002a864.jpg', 'applications/17/documents/8406bd57-bad8-44ce-942c-38528002a864.jpg', 'image/jpeg', 11465, 'pending', NULL, NULL, NULL, 1, NULL, '2025-12-05 07:31:26', '2025-12-05 07:31:26'),
(77, 17, 'chassis_video', NULL, '240_F_360465490_1KTvPgUAXOmLideKUIMrsCOHOwoht5Mk_ST.mp4', 'ba841d6b-21dd-442d-894d-05b1d867081f.mp4', 'applications/17/documents/ba841d6b-21dd-442d-894d-05b1d867081f.mp4', 'video/mp4', 328866, 'pending', NULL, NULL, NULL, 1, NULL, '2025-12-05 07:31:26', '2025-12-05 07:31:26'),
(78, 17, 'vehicle_photo', 'front', 'car.jpg', '65761e56-238e-47bf-8f22-ed5361f4d50e.jpg', 'applications/17/documents/65761e56-238e-47bf-8f22-ed5361f4d50e.jpg', 'image/jpeg', 11465, 'pending', NULL, NULL, NULL, 1, NULL, '2025-12-05 07:31:26', '2025-12-05 07:31:26'),
(79, 17, 'vehicle_photo', 'back', 'car.jpg', '057b01ea-0f3e-4f60-9ee1-60ed6a67d9ac.jpg', 'applications/17/documents/057b01ea-0f3e-4f60-9ee1-60ed6a67d9ac.jpg', 'image/jpeg', 11465, 'pending', NULL, NULL, NULL, 1, NULL, '2025-12-05 07:31:26', '2025-12-05 07:31:26'),
(80, 17, 'vehicle_photo', 'left_side', 'car.jpg', 'd78ca0ad-54cc-4986-ae76-75f6776b7c23.jpg', 'applications/17/documents/d78ca0ad-54cc-4986-ae76-75f6776b7c23.jpg', 'image/jpeg', 11465, 'pending', NULL, NULL, NULL, 1, NULL, '2025-12-05 07:31:26', '2025-12-05 07:31:26'),
(81, 17, 'vehicle_photo', 'right_side', 'car.jpg', 'fd481e4f-7471-4f6d-a8eb-f5a69a63b43c.jpg', 'applications/17/documents/fd481e4f-7471-4f6d-a8eb-f5a69a63b43c.jpg', 'image/jpeg', 11465, 'pending', NULL, NULL, NULL, 1, NULL, '2025-12-05 07:31:26', '2025-12-05 07:31:26'),
(82, 16, 'vehicle_rc', NULL, 'car.jpg', 'aa6393b7-9d26-463d-8746-6ff8d3218c87.jpg', 'applications/16/documents/aa6393b7-9d26-463d-8746-6ff8d3218c87.jpg', 'image/jpeg', 11465, 'pending', NULL, NULL, NULL, 1, NULL, '2025-12-05 07:42:10', '2025-12-05 07:42:10'),
(83, 16, 'insurance', NULL, 'car.jpg', 'b1aeb008-6048-45fc-8915-c92ee2ee423b.jpg', 'applications/16/documents/b1aeb008-6048-45fc-8915-c92ee2ee423b.jpg', 'image/jpeg', 11465, 'pending', NULL, NULL, NULL, 1, NULL, '2025-12-05 07:42:10', '2025-12-05 07:42:10'),
(84, 16, 'pucc', NULL, 'car.jpg', 'bb699276-2144-4853-aeea-5e50ff2491e2.jpg', 'applications/16/documents/bb699276-2144-4853-aeea-5e50ff2491e2.jpg', 'image/jpeg', 11465, 'pending', NULL, NULL, NULL, 1, NULL, '2025-12-05 07:42:10', '2025-12-05 07:42:10'),
(85, 16, 'aadhar', NULL, 'car.jpg', 'afa9cf92-ce05-4b6b-a9ab-1e030449ef64.jpg', 'applications/16/documents/afa9cf92-ce05-4b6b-a9ab-1e030449ef64.jpg', 'image/jpeg', 11465, 'pending', NULL, NULL, NULL, 1, NULL, '2025-12-05 07:42:10', '2025-12-05 07:42:10'),
(86, 16, 'owner_photo', NULL, 'car.jpg', '229b6a74-8b11-4c5c-97cf-661aeacdacef.jpg', 'applications/16/documents/229b6a74-8b11-4c5c-97cf-661aeacdacef.jpg', 'image/jpeg', 11465, 'pending', NULL, NULL, NULL, 1, NULL, '2025-12-05 07:42:10', '2025-12-05 07:42:10'),
(87, 16, 'driver_photo', NULL, 'car.jpg', '775680d5-0f5b-4375-b953-658310fa5293.jpg', 'applications/16/documents/775680d5-0f5b-4375-b953-658310fa5293.jpg', 'image/jpeg', 11465, 'pending', NULL, NULL, NULL, 1, NULL, '2025-12-05 07:42:10', '2025-12-05 07:42:10'),
(88, 16, 'tax_receipt', NULL, 'car.jpg', 'b0cc9fd0-7cc5-4261-97d3-2361784b5599.jpg', 'applications/16/documents/b0cc9fd0-7cc5-4261-97d3-2361784b5599.jpg', 'image/jpeg', 11465, 'pending', NULL, NULL, NULL, 1, NULL, '2025-12-05 07:42:10', '2025-12-05 07:42:10'),
(89, 16, 'chassis_video', NULL, '240_F_360465490_1KTvPgUAXOmLideKUIMrsCOHOwoht5Mk_ST.mp4', '671a8540-bd96-4755-9bec-2ba048b57193.mp4', 'applications/16/documents/671a8540-bd96-4755-9bec-2ba048b57193.mp4', 'video/mp4', 328866, 'pending', NULL, NULL, NULL, 1, NULL, '2025-12-05 07:42:10', '2025-12-05 07:42:10'),
(90, 16, 'vehicle_photo', 'front', 'car.jpg', 'a39d6ca6-6c55-44dc-8a23-a43c37dc8c59.jpg', 'applications/16/documents/a39d6ca6-6c55-44dc-8a23-a43c37dc8c59.jpg', 'image/jpeg', 11465, 'pending', NULL, NULL, NULL, 1, NULL, '2025-12-05 07:42:10', '2025-12-05 07:42:10'),
(91, 16, 'vehicle_photo', 'back', 'car.jpg', '2be84306-e02f-478f-b56d-cc8565a4d142.jpg', 'applications/16/documents/2be84306-e02f-478f-b56d-cc8565a4d142.jpg', 'image/jpeg', 11465, 'pending', NULL, NULL, NULL, 1, NULL, '2025-12-05 07:42:10', '2025-12-05 07:42:10'),
(92, 16, 'vehicle_photo', 'left_side', 'car.jpg', '41dd5d4b-0c4a-4d7f-9906-61ed29003901.jpg', 'applications/16/documents/41dd5d4b-0c4a-4d7f-9906-61ed29003901.jpg', 'image/jpeg', 11465, 'pending', NULL, NULL, NULL, 1, NULL, '2025-12-05 07:42:10', '2025-12-05 07:42:10'),
(93, 16, 'vehicle_photo', 'right_side', 'car.jpg', '36d00bac-6833-4b03-8cdd-4a5922b10112.jpg', 'applications/16/documents/36d00bac-6833-4b03-8cdd-4a5922b10112.jpg', 'image/jpeg', 11465, 'pending', NULL, NULL, NULL, 1, NULL, '2025-12-05 07:42:10', '2025-12-05 07:42:10'),
(94, 18, 'vehicle_rc', NULL, 'car.jpg', '251798f8-5ec3-44e9-921b-aaf13e72465e.jpg', 'applications/18/documents/251798f8-5ec3-44e9-921b-aaf13e72465e.jpg', 'image/jpeg', 11465, 'pending', NULL, NULL, NULL, 1, NULL, '2025-12-05 10:22:24', '2025-12-05 10:22:24'),
(95, 18, 'insurance', NULL, 'car.jpg', '330f804a-89cf-4205-aedb-aeea5b97b101.jpg', 'applications/18/documents/330f804a-89cf-4205-aedb-aeea5b97b101.jpg', 'image/jpeg', 11465, 'pending', NULL, NULL, NULL, 1, NULL, '2025-12-05 10:22:24', '2025-12-05 10:22:24'),
(96, 18, 'pucc', NULL, 'car.jpg', '418bbae3-baf0-4e41-8efb-f6d1fc30305f.jpg', 'applications/18/documents/418bbae3-baf0-4e41-8efb-f6d1fc30305f.jpg', 'image/jpeg', 11465, 'pending', NULL, NULL, NULL, 1, NULL, '2025-12-05 10:22:24', '2025-12-05 10:22:24'),
(97, 18, 'aadhar', NULL, 'car.jpg', '3f803799-cef2-4a74-88c6-3fa6b477d999.jpg', 'applications/18/documents/3f803799-cef2-4a74-88c6-3fa6b477d999.jpg', 'image/jpeg', 11465, 'pending', NULL, NULL, NULL, 1, NULL, '2025-12-05 10:22:24', '2025-12-05 10:22:24'),
(98, 18, 'owner_photo', NULL, 'car.jpg', 'b08760c0-374c-4a2f-8b38-5a7e40b1f3eb.jpg', 'applications/18/documents/b08760c0-374c-4a2f-8b38-5a7e40b1f3eb.jpg', 'image/jpeg', 11465, 'pending', NULL, NULL, NULL, 1, NULL, '2025-12-05 10:22:24', '2025-12-05 10:22:24'),
(99, 18, 'driver_photo', NULL, 'car.jpg', 'e0603c61-504a-497e-a102-655a569698d0.jpg', 'applications/18/documents/e0603c61-504a-497e-a102-655a569698d0.jpg', 'image/jpeg', 11465, 'pending', NULL, NULL, NULL, 1, NULL, '2025-12-05 10:22:24', '2025-12-05 10:22:24'),
(100, 18, 'tax_receipt', NULL, 'car.jpg', 'e73839df-42e2-49a9-ab9f-50377de42ed6.jpg', 'applications/18/documents/e73839df-42e2-49a9-ab9f-50377de42ed6.jpg', 'image/jpeg', 11465, 'pending', NULL, NULL, NULL, 1, NULL, '2025-12-05 10:22:24', '2025-12-05 10:22:24'),
(101, 18, 'chassis_video', NULL, '240_F_360465490_1KTvPgUAXOmLideKUIMrsCOHOwoht5Mk_ST.mp4', 'f92cfc0a-f081-4a31-8d99-f96d56511049.mp4', 'applications/18/documents/f92cfc0a-f081-4a31-8d99-f96d56511049.mp4', 'video/mp4', 328866, 'pending', NULL, NULL, NULL, 1, NULL, '2025-12-05 10:22:24', '2025-12-05 10:22:24'),
(102, 18, 'vehicle_photo', 'front', 'car.jpg', 'bd20d4ac-6ef1-4709-b3ad-5591e8cdeffd.jpg', 'applications/18/documents/bd20d4ac-6ef1-4709-b3ad-5591e8cdeffd.jpg', 'image/jpeg', 11465, 'pending', NULL, NULL, NULL, 1, NULL, '2025-12-05 10:22:24', '2025-12-05 10:22:24'),
(103, 18, 'vehicle_photo', 'back', 'car.jpg', 'e660b376-2d72-49a2-984f-89b85dbab1b2.jpg', 'applications/18/documents/e660b376-2d72-49a2-984f-89b85dbab1b2.jpg', 'image/jpeg', 11465, 'pending', NULL, NULL, NULL, 1, NULL, '2025-12-05 10:22:24', '2025-12-05 10:22:24'),
(104, 18, 'vehicle_photo', 'left_side', 'car.jpg', 'f8ced1b1-ae1d-4a26-96ca-c32918cfd4cb.jpg', 'applications/18/documents/f8ced1b1-ae1d-4a26-96ca-c32918cfd4cb.jpg', 'image/jpeg', 11465, 'pending', NULL, NULL, NULL, 1, NULL, '2025-12-05 10:22:24', '2025-12-05 10:22:24'),
(105, 18, 'vehicle_photo', 'right_side', 'car.jpg', '7e74cf2c-aec5-4ceb-beda-186bcaa8dc48.jpg', 'applications/18/documents/7e74cf2c-aec5-4ceb-beda-186bcaa8dc48.jpg', 'image/jpeg', 11465, 'pending', NULL, NULL, NULL, 1, NULL, '2025-12-05 10:22:24', '2025-12-05 10:22:24');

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
(1, 14, 28, 16, 'pending', NULL, NULL, '2025-12-04 11:39:38', '2025-12-04 11:39:38'),
(2, 14, 29, 16, 'pending', NULL, NULL, '2025-12-04 11:39:38', '2025-12-04 11:39:38'),
(3, 14, 30, 16, 'pending', NULL, NULL, '2025-12-04 11:39:38', '2025-12-04 11:39:38'),
(4, 14, 31, 16, 'pending', NULL, NULL, '2025-12-04 11:39:38', '2025-12-04 11:39:38'),
(5, 14, 32, 16, 'pending', NULL, NULL, '2025-12-04 11:39:38', '2025-12-04 11:39:38'),
(6, 14, 33, 16, 'pending', NULL, NULL, '2025-12-04 11:39:38', '2025-12-04 11:39:38'),
(7, 17, 28, 16, 'pending', NULL, NULL, '2025-12-05 07:36:15', '2025-12-05 07:36:15'),
(8, 17, 29, 16, 'pending', NULL, NULL, '2025-12-05 07:36:15', '2025-12-05 07:36:15'),
(9, 17, 30, 16, 'pending', NULL, NULL, '2025-12-05 07:36:15', '2025-12-05 07:36:15'),
(10, 17, 31, 16, 'pending', NULL, NULL, '2025-12-05 07:36:15', '2025-12-05 07:36:15'),
(11, 17, 32, 16, 'pending', NULL, NULL, '2025-12-05 07:36:15', '2025-12-05 07:36:15'),
(12, 17, 33, 16, 'pending', NULL, NULL, '2025-12-05 07:36:15', '2025-12-05 07:36:15'),
(13, 16, 28, 16, 'pending', NULL, NULL, '2025-12-05 07:54:27', '2025-12-05 07:54:27'),
(14, 16, 29, 16, 'pending', NULL, NULL, '2025-12-05 08:08:55', '2025-12-05 08:08:55'),
(15, 16, 30, 16, 'pending', NULL, NULL, '2025-12-05 08:08:55', '2025-12-05 08:08:55'),
(16, 16, 31, 16, 'pending', NULL, NULL, '2025-12-05 08:08:55', '2025-12-05 08:08:55'),
(17, 16, 32, 16, 'pending', NULL, NULL, '2025-12-05 08:08:55', '2025-12-05 08:08:55'),
(18, 16, 33, 16, 'pending', NULL, NULL, '2025-12-05 08:08:55', '2025-12-05 08:08:55'),
(20, 18, 28, 16, 'pending', NULL, NULL, '2025-12-05 12:18:41', '2025-12-05 12:18:41'),
(21, 18, 29, 16, 'pending', NULL, NULL, '2025-12-05 12:18:41', '2025-12-05 12:18:41'),
(22, 18, 30, 16, 'pending', NULL, NULL, '2025-12-05 12:18:41', '2025-12-05 12:18:41'),
(23, 18, 31, 16, 'pending', NULL, NULL, '2025-12-05 12:18:41', '2025-12-05 12:18:41'),
(24, 18, 32, 16, 'pending', NULL, NULL, '2025-12-05 12:18:41', '2025-12-05 12:18:41'),
(25, 18, 33, 16, 'pending', NULL, NULL, '2025-12-05 12:18:41', '2025-12-05 12:18:41');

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
(24, 10, NULL, 'draft', 14, NULL, '2025-12-02 11:08:19'),
(25, 11, NULL, 'draft', 14, NULL, '2025-12-02 11:08:20'),
(26, 12, NULL, 'draft', 14, NULL, '2025-12-02 11:08:20'),
(27, 13, NULL, 'draft', 14, NULL, '2025-12-02 11:12:50'),
(28, 14, NULL, 'draft', 14, NULL, '2025-12-02 11:18:01'),
(29, 14, 'draft', 'submitted', 14, NULL, '2025-12-03 04:27:46'),
(30, 13, 'draft', 'under_review', 12, 'Application reserved by admin', '2025-12-03 07:04:26'),
(31, 11, 'draft', 'verified', 12, NULL, '2025-12-03 07:04:46'),
(33, 12, 'draft', 'under_review', 25, 'Reserved by State Admin', '2025-12-04 06:30:35'),
(34, 10, 'draft', 'completed', 25, 'Confirmed by State Admin', '2025-12-04 06:30:40'),
(35, 16, NULL, 'draft', 14, NULL, '2025-12-04 07:24:27'),
(36, 17, NULL, 'draft', 14, NULL, '2025-12-04 10:28:35'),
(37, 17, 'draft', 'draft', 16, 'Assigned to Document Processor', '2025-12-04 10:29:01'),
(38, 14, 'submitted', 'submitted', 14, 'Assigned to Accessories Manager: Accessories Manager', '2025-12-04 11:27:56'),
(39, 14, 'submitted', 'submitted', 16, 'Assigned to Section Manager: Fire Cylinder Section', '2025-12-04 11:31:41'),
(40, 14, 'submitted', 'submitted', 16, 'Section reassigned to First Aid Section', '2025-12-04 11:31:48'),
(41, 14, 'submitted', 'submitted', 16, 'Unassigned from Section Manager: First Aid Section', '2025-12-04 11:32:23'),
(42, 14, 'submitted', 'submitted', 16, 'Assigned to Section Managers: Fitness Section, GPS Section, Speed Cam Section, Reflective Tape Section, Fire Cylinder Section, First Aid Section', '2025-12-04 11:39:38'),
(43, 13, 'under_review', 'under_review', 14, 'Assigned to Accessories Manager: Accessories Manager', '2025-12-04 13:33:31'),
(44, 13, 'under_review', 'under_review', 14, 'Assigned to Accessories Manager: Accessories Manager', '2025-12-05 07:27:46'),
(45, 13, 'under_review', 'under_review', 14, 'Assigned to Accessories Manager: Accessories Manager', '2025-12-05 07:28:26'),
(46, 17, 'draft', 'submitted', 14, NULL, '2025-12-05 07:31:38'),
(47, 17, 'submitted', 'submitted', 14, 'Assigned to Accessories Manager: Accessories Manager', '2025-12-05 07:31:46'),
(48, 17, 'submitted', 'submitted', 16, 'Assigned to Section Managers: Fitness Section, GPS Section, Speed Cam Section, Reflective Tape Section, Fire Cylinder Section, First Aid Section', '2025-12-05 07:36:15'),
(49, 17, 'submitted', 'submitted', 16, 'Sent to Billing Manager: Billing Manager for payment processing', '2025-12-05 07:38:01'),
(50, 17, 'submitted', 'submitted', 15, 'Payment of ₹5000.00 received', '2025-12-05 07:38:43'),
(51, 17, 'submitted', 'submitted', 14, 'Assigned to Accessories Manager: Accessories Manager', '2025-12-05 07:40:34'),
(52, 13, 'under_review', 'under_review', 14, 'Assigned to Accessories Manager: Accessories Manager', '2025-12-05 07:40:48'),
(53, 14, 'submitted', 'submitted', 14, 'Assigned to Accessories Manager: Accessories Manager', '2025-12-05 07:41:01'),
(54, 16, 'draft', 'submitted', 14, NULL, '2025-12-05 07:45:43'),
(55, 16, 'submitted', 'submitted', 14, 'Assigned to Accessories Manager: Accessories Manager', '2025-12-05 07:45:53'),
(56, 16, 'submitted', 'submitted', 16, 'Assigned to Section Managers: Fitness Section', '2025-12-05 07:54:27'),
(57, 16, 'submitted', 'submitted', 16, 'Assigned to Section Managers: GPS Section, Speed Cam Section, Reflective Tape Section, Fire Cylinder Section, First Aid Section', '2025-12-05 08:08:55'),
(58, 16, 'submitted', 'submitted', 16, 'Sent to Billing Manager: Billing Manager for payment processing', '2025-12-05 08:16:15'),
(59, 13, 'under_review', 'completed', 12, 'Application confirmed by admin', '2025-12-05 10:07:44'),
(60, 13, 'completed', 'submitted', 12, NULL, '2025-12-05 10:07:55'),
(61, 11, 'verified', 'submitted', 12, NULL, '2025-12-05 10:08:27'),
(62, 12, 'under_review', 'completed', 12, 'Application confirmed by admin', '2025-12-05 10:08:38'),
(63, 12, 'completed', 'submitted', 12, NULL, '2025-12-05 10:08:47'),
(64, 10, 'completed', 'submitted', 12, NULL, '2025-12-05 10:09:15'),
(65, 18, NULL, 'draft', 14, NULL, '2025-12-05 10:22:24'),
(66, 18, 'draft', 'submitted', 14, NULL, '2025-12-05 10:23:55'),
(67, 18, 'submitted', 'submitted', 14, 'Assigned to Accessories Manager: Accessories Manager', '2025-12-05 10:24:40'),
(68, 18, 'submitted', 'under_review', 14, 'Assigned to Accessories Manager: Accessories Manager', '2025-12-05 11:00:51'),
(69, 18, 'under_review', 'under_review', 16, 'Assigned to Section Managers: Fire Cylinder Section', '2025-12-05 11:07:46'),
(70, 18, 'under_review', 'under_review', 16, 'Unassigned from Section Manager: Fire Cylinder Section', '2025-12-05 12:18:27'),
(71, 18, 'under_review', 'under_review', 16, 'Assigned to Section Managers: Fitness Section, GPS Section, Speed Cam Section, Reflective Tape Section, Fire Cylinder Section, First Aid Section', '2025-12-05 12:18:41'),
(72, 13, 'submitted', 'submitted', 16, 'Sent to Billing Manager: Billing Manager for payment processing', '2025-12-05 12:19:20'),
(73, 16, 'submitted', 'submitted', 15, 'Payment of ₹4500.00 received', '2025-12-05 12:20:28'),
(74, 18, 'under_review', 'verified', 16, 'Sent to Billing Manager: Billing Manager for payment processing', '2025-12-05 12:46:49'),
(75, 18, 'verified', 'verified', 15, 'Payment of ₹6512.00 received', '2025-12-05 12:48:05'),
(76, 13, 'submitted', 'under_review', 14, 'Assigned to Accessories Manager: Accessories Manager', '2025-12-05 12:58:03'),
(77, 13, 'under_review', 'under_review', 16, 'Unassigned from Billing Manager: Billing Manager', '2025-12-05 12:58:53'),
(78, 13, 'under_review', 'verified', 16, 'Sent to Billing Manager: Billing Manager for payment processing', '2025-12-05 12:59:03'),
(79, 13, 'verified', 'completed', 15, 'Payment of ₹8520.00 received', '2025-12-05 12:59:15'),
(80, 16, 'submitted', 'under_review', 14, 'Assigned to Accessories Manager: Accessories Manager', '2025-12-05 13:05:54'),
(81, 16, 'under_review', 'under_review', 16, 'Unassigned from Billing Manager: Billing Manager', '2025-12-05 13:06:24'),
(82, 16, 'under_review', 'verified', 16, 'Sent to Billing Manager: Billing Manager for payment processing', '2025-12-05 13:06:32'),
(83, 16, 'verified', 'completed', 15, 'Payment of ₹4500.00 received', '2025-12-05 13:06:45'),
(84, 17, 'submitted', 'under_review', 14, 'Assigned to Accessories Manager: Accessories Manager', '2025-12-05 13:07:47'),
(85, 17, 'under_review', 'under_review', 16, 'Unassigned from Billing Manager: Billing Manager', '2025-12-05 13:08:10'),
(86, 17, 'under_review', 'verified', 16, 'Sent to Billing Manager: Billing Manager for payment processing', '2025-12-05 13:08:18'),
(87, 17, 'verified', 'completed', 15, 'Payment of ₹5000.00 received', '2025-12-05 13:08:27'),
(88, 18, 'verified', 'verified', 16, 'Unassigned from Billing Manager: Billing Manager', '2025-12-05 13:09:27'),
(89, 18, 'verified', 'verified', 16, 'Sent to Billing Manager: Billing Manager for payment processing', '2025-12-05 13:09:33'),
(90, 18, 'verified', 'completed', 15, 'Payment of ₹6512.00 received', '2025-12-05 13:09:39'),
(91, 14, 'submitted', 'verified', 16, 'Sent to Billing Manager: Billing Manager for payment processing', '2025-12-05 13:11:19');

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
(430, 16, 'login_success', '127.0.0.1', '{\"remember\":false}', '2025-12-05 13:14:35');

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
(214, 'accessories@rtotool.com', '127.0.0.1', 1, '2025-12-05 13:14:35');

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
(25, '2025_12_04_000002_create_application_section_assignments_table', 15);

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
('0lyiPgSFZqoRSCuCYLqDE1b8FjOzwazjEC4OT20P', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoid0tZOWdvM2dXQ0NaZ29LT3BvZ2tGZUpVaXhrQnM5bVI5eE9BMmU1QiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fX0=', 1764939929),
('1rgTeUtZ9jTm0xHzxv4ke8DleFxTb4Q9hJz4sgVH', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZDBCZmtGUDRlRWlpaVVEVU9kTndzRGh3Z1VDNlJqbHdpVnF2aVhGbCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fX0=', 1764937778),
('1WLkPY3FaXXTCev7aUDetP3ayxij6BZkFAJEnERA', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiUVVIejZIVnFIVWJBc2s5WDJqaGhmYUc3OW10TE5wZlZMOFZnSXJqUCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fX0=', 1764940071),
('7dRbGeFVTPJjVW2ViWGHLgRgLbg9hps5LEsZIUNm', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQ0hvZTVtRFdvY0Fib3RydGxtdWNaeHFpcWU1RjNaVXhmSWlmVEl1NCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fX0=', 1764938038),
('99OTVtQiXbK37tMlxeLtL0DmuW1XJ0kVWVUF3os8', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRXJwWEJFbFc5T08xMEl4RlNLRlFCVE1kbTRnMk9aV2E3cVNpSWoxeiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fX0=', 1764937179),
('aK7nml0RBFWBu1LmfUQ80h6ZxIxvdhRPxaheOJVZ', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiUGdseWVXMGFHb2RlZlFLOEFLZFI4cWJBQWM2MEpCS3QxRGlkWTQ2VCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fX0=', 1764939961),
('CpoGEtDUxsIRBix1fwX5OuwONTxOhU9phvEdHHVI', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiemR4OEl3d01IbXAwb0taSUF4eTZPanE5Q3VGOFNDek41TDZWT0pucyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fX0=', 1764939447),
('DE4UR7g61lm36FbuN5Uxs0J3WtqdEy88nP4qGZit', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiUWo2cnJsU1kzcndhV3RxbEo0VW01WDFHZHFVTDlhMnc5eURzMDFiUiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fX0=', 1764937974),
('DgfBuqZdv654TDe2RA50yJXQBIwVxe5QOkI6HOIx', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQmpZRG1uVWdOMU8ySUkwN3FETkphZWpTcFN5OWNMcXBzZHp0NnlPdiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fX0=', 1764940467),
('dMwy3aSzTIpLnoVasoPVZNnKnHnJdg2nthd1bjLk', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoick9lWU5DZzFpM1djUkpjd3pkWTBUQUdHM1RhNFJ2ejVVVFg5MFA4UyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fX0=', 1764935893),
('mV6je6Y89OJ0Q0a7lgApI4wvwFUQpO7vCPZggKKH', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoib1BmUWlFSUMwbDY5QmVQSzZkYWtYZjVqcWM2c0o3M2FEMEJDd0lWNSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fX0=', 1764937978),
('o9dzSx5N1bsZiqIX4lidl8Cc8ZzP4CxpH82VvpGT', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiUjRQSGNQR3BkWXJ2NHR1cFI3OFlvQmZ4aWlBR2lRYzJJTE1NYnk0aCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fX0=', 1764940038),
('r1MZx6MdaTPRIZKqTzUWLPYf3exQLb5zth21IfDO', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRU1qalp1UTVTSUVtSWlUc2JRQmxmZk9POFl0WUpzUmx6ZXM2RVJDUiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fX0=', 1764935696),
('TmV667abzypjkwHK41HKJoshy68WEvs7Qa9Wt47H', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRDZkTGc2T1hFOGdNSEQzMWx3bHBGeVU2cEZNN2FjbjljTllKUHhkUSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fX0=', 1764939493),
('X6F22YO19AAadfbTqPKoSCS0JYdH3AfPAwGdMytb', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQ2VBQkc1djVWQkZZcFUxTFpSSG0zMk1XZWZJblo1a2M0R2I2TzR4MyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fX0=', 1764935825),
('Y94mNxVe7XJfcHC3MCV78RblPaN2BXIjZ5XDe9kv', 15, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiSkc3aEtkaVhwejlSMzFQSVNqcVJSZ3hoVTlaZWF0UlpQaFdhc3VHVyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzk6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9iaWxsaW5nL2Rhc2hib2FyZCI7czo1OiJyb3V0ZSI7czoxNzoiYmlsbGluZy5kYXNoYm9hcmQiO31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxNTt9', 1764941216),
('ZaCEa1uxclEu94knLU3humt29ET7plVWB4VSGURI', 16, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiaGdyOHBPNEVqcFRtNG11WGVrajQ1MkdZTEc5Ynp6Q3M0elhwbGpEViI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDY6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hY2Nlc3Nvcmllcy9hcHBsaWNhdGlvbnMiO3M6NToicm91dGUiO3M6MzA6ImFjY2Vzc29yaWVzLmFwcGxpY2F0aW9ucy5pbmRleCI7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE2O30=', 1764940872);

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
(1, 'Admin User', 'admin@rtotool.com', 'admin_state', 'active', NULL, 3, 89, '9876543212', '943 Maeve FreewayHilberthaven, ND 74792', NULL, 0, '2025-11-30 23:17:46', 0, '$2y$12$fADRe4ozRRHlU3LbJCtF1eYoqmEXjff1sKjMxpt7SH39SZG5DNn5a', 'HIHV5CSDlTvcZ5X4E69RRqbkN6r1q4eifoQYFb7X1c16i5NvJANZUvYRAADA', '2025-12-05 07:03:42', '127.0.0.1', '2025-11-28 04:48:40', '2025-12-05 07:03:42'),
(12, 'Super Admin', 'superadmin@rtotool.com', 'super_admin', 'active', NULL, NULL, NULL, '9876543210', NULL, NULL, 0, '2025-12-04 10:38:10', 0, '$2y$12$UjrXISOl2NcSvJjWSBA4p.J1cLPAsAsPoD6KGS.b/m/XxDe2cInZm', NULL, '2025-12-05 10:07:24', '127.0.0.1', '2025-11-30 23:17:44', '2025-12-05 10:07:24'),
(14, 'Document Processor', 'processor@rtotool.com', 'document_processor', 'active', NULL, 1, 55, '9876543213', NULL, NULL, 0, '2025-12-04 10:38:11', 0, '$2y$12$GZuHBMI4OhSUOhsdHY/JXO6jI0f0RUBE8koOxBYr1/78DO5YvK3Be', NULL, '2025-12-05 13:07:27', '127.0.0.1', '2025-11-30 23:17:44', '2025-12-05 13:07:27'),
(15, 'Billing Manager', 'billing@rtotool.com', 'billing_manager', 'active', NULL, 1, 55, '9876543214', NULL, '250001', 0, '2025-12-04 10:38:11', 0, '$2y$12$5aTPoAxXdG/Nlejn/CBvheEiiWpMJOMm0p0zzyd1XIMsmmzArtkQa', NULL, '2025-12-05 12:19:44', '127.0.0.1', '2025-11-30 23:17:44', '2025-12-05 12:19:44'),
(16, 'Accessories Manager', 'accessories@rtotool.com', 'accessories_manager', 'active', NULL, 1, 55, '9876543215', NULL, NULL, 0, '2025-12-04 10:38:12', 0, '$2y$12$2OaFVkmQlS1yljaKbxSF.eyHlCwIGp.XAo92/QPlae1ZdIN5ibYWq', NULL, '2025-12-05 13:14:35', '127.0.0.1', '2025-11-30 23:17:44', '2025-12-05 13:14:35'),
(22, 'vasudev', 'vasudev@rtotool.com', 'customer', 'active', NULL, 1, 55, '8975462131', 'Modinagar', '201204', 1, '2025-12-02 09:35:55', 0, '$2y$12$RdgK1XYxraCkjz4M6DwmCuhR9yvzHM1xgZiBv4wm5NLEtnQVz328W', NULL, '2025-12-04 05:46:59', '127.0.0.1', '2025-12-02 09:35:55', '2025-12-04 05:47:09'),
(23, 'yash', 'partner@p.com', 'partner', 'active', NULL, 2, 85, NULL, NULL, NULL, 0, '2025-12-03 06:13:48', 0, '$2y$12$T7IKmYziCJehZ7PRC3USau1p7.H.hO38M8i67UWIbu4g4CwpY6CNu', NULL, '2025-12-05 09:43:49', '127.0.0.1', '2025-12-03 06:13:48', '2025-12-05 09:43:49'),
(24, 'Admin District', 'admindistrict@rtotool.com', 'admin_district', 'active', NULL, 1, 55, '8978978978', NULL, NULL, 0, '2025-12-03 07:41:34', 0, '$2y$12$G9RuAjicDTZaNH/uiFdKce0tiTxhS4DgdWPK.WOA50VT7WsTlGqo.', NULL, '2025-12-05 07:04:14', '127.0.0.1', '2025-12-03 07:41:34', '2025-12-05 07:04:14'),
(25, 'Up Admin', 'upadmin@rto.com', 'admin_state', 'active', NULL, 1, 2, '7568594552', NULL, NULL, 0, '2025-12-03 09:49:21', 0, '$2y$12$k.cqOFRUd67Te4tKTQFLsen7BK7CCPG2sHvBScABYZSib/E6seOhK', NULL, '2025-12-05 06:24:40', '127.0.0.1', '2025-12-03 09:49:21', '2025-12-05 06:24:40'),
(26, 'State Admin', 'stateadmin@rtotool.com', 'admin_state', 'active', NULL, 1, 55, '9876543211', NULL, NULL, 0, '2025-12-04 10:38:11', 0, '$2y$12$3n6uEifYto8cKr985mO4meUrWCWVQJayaDPCLlHAtkmfHlycFknMC', NULL, NULL, NULL, '2025-12-04 10:36:33', '2025-12-04 10:38:13'),
(27, 'District Admin', 'districtadmin@rtotool.com', 'admin_district', 'active', NULL, NULL, 55, '9876543212', NULL, NULL, 0, '2025-12-04 10:38:11', 0, '$2y$12$ZzvhXxpAdQ2M.8vKMGYfEOBvGp3iXWTsx4msNNY5i6PSLSekX7SA6', NULL, NULL, NULL, '2025-12-04 10:36:33', '2025-12-04 10:38:13'),
(28, 'Fitness Section', 'fitness@rtotool.com', 'section_fitness', 'active', NULL, 1, 55, '9876543217', NULL, NULL, 0, '2025-12-04 10:38:12', 0, '$2y$12$Y7qco7gMht1OVDt0OXZrBeK0IqCnRcWBCMyJUBYCqsoZ0ZQhe4TpC', NULL, '2025-12-05 11:58:24', '127.0.0.1', '2025-12-04 10:38:13', '2025-12-05 11:58:24'),
(29, 'GPS Section', 'gps@rtotool.com', 'section_gps', 'active', NULL, 1, 55, '9876543218', NULL, NULL, 0, '2025-12-04 10:38:12', 0, '$2y$12$48qXZU11Ozvu6eTf0KflXOtI0oShCZgQCzrEkmKVjnAcNWC3fLAJu', NULL, NULL, NULL, '2025-12-04 10:38:13', '2025-12-04 11:31:15'),
(30, 'Speed Cam Section', 'speedcam@rtotool.com', 'section_speed_cam', 'active', NULL, 1, 55, '9876543219', NULL, NULL, 0, '2025-12-04 10:38:12', 0, '$2y$12$Swn3eKbg6DFNq8yW4qXcIOXJ9HvWMcsEhgPHILwo9hr3w/HiQCV0G', NULL, NULL, NULL, '2025-12-04 10:38:13', '2025-12-04 11:31:15'),
(31, 'Reflective Tape Section', 'reflectivetape@rtotool.com', 'section_reflective_tape', 'active', NULL, 1, 55, '9876543220', NULL, NULL, 0, '2025-12-04 10:38:13', 0, '$2y$12$GxCDgP4baE16jq8.g4DNn.X/urWqcU4KfzysaBT5IyYHa.G0BAkba', NULL, NULL, NULL, '2025-12-04 10:38:13', '2025-12-04 11:31:15'),
(32, 'Fire Cylinder Section', 'firecylinder@rtotool.com', 'section_fire_cylinder', 'active', NULL, 1, 55, '9876543221', NULL, NULL, 0, '2025-12-04 10:38:13', 0, '$2y$12$Qtd2HW9IkHIesMav9WNTIu0anw35M//P5VdRCgO0Ck/3.9YRIRb.G', NULL, '2025-12-05 11:57:10', '127.0.0.1', '2025-12-04 10:38:13', '2025-12-05 11:57:10'),
(33, 'First Aid Section', 'firstaid@rtotool.com', 'section_first_aid', 'active', NULL, 1, 55, '9876543222', NULL, NULL, 0, '2025-12-04 10:38:13', 0, '$2y$12$82FV0gcGtHJTLHjLLCHL2uNs41xGodVZi7H9O4n9I0gD.AqjXuUk.', NULL, NULL, NULL, '2025-12-04 10:38:13', '2025-12-04 11:31:15');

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

INSERT INTO `vehicle_details` (`id`, `application_id`, `vehicle_rc`, `insurance_policy`, `insurance_expiry`, `pucc_number`, `pucc_expiry`, `aadhar_number`, `owner_name`, `driver_name`, `co_owner_name`, `mobile_number`, `location`, `latitude`, `longitude`, `city`, `state`, `vehicle_number`, `chassis_number`, `engine_number`, `registration_form_number`, `tax_receipt_number`, `created_at`, `updated_at`) VALUES
(10, 10, 'MH12AB45656', '78945621317', '2025-12-19', '123123231298', '2025-12-01', '123465897456', 'yash', 'VANSH', 'kapil', '7894561237', 'Sambalpur, Odisha, 768001, India', 21.47070598, 83.98498535, 'Meerut', 'Uttar Pradesh', 'UP15DB3221', '98745621201444444', '', NULL, '789799845656456', '2025-12-02 11:08:19', '2025-12-02 11:08:19'),
(11, 11, 'MH12AB45656', '78945621317', '2025-12-19', '123123231298', '2025-12-01', '123465897456', 'yash', 'VANSH', 'kapil', '7894561237', 'Sambalpur, Odisha, 768001, India', 21.47070598, 83.98498535, 'Meerut', 'Uttar Pradesh', 'UP15DB3221', '98745621201444444', '', NULL, '789799845656456', '2025-12-02 11:08:20', '2025-12-02 11:08:20'),
(12, 12, 'MH12AB45656', '78945621317', '2025-12-19', '123123231298', '2025-12-01', '123465897456', 'yash', 'VANSH', 'kapil', '7894561237', 'Sambalpur, Odisha, 768001, India', 21.47070598, 83.98498535, 'Meerut', 'Uttar Pradesh', 'UP15DB3221', '98745621201444444', '89789898998989', '8956456156', '789799845656456', '2025-12-02 11:08:20', '2025-12-03 09:38:56'),
(13, 13, 'MH12AB45614', '7894562131', '2025-12-01', '123123231238', '2025-12-12', '123465897857', 'HARSH', 'vaibhav', 'kapilp', '7894561237', 'Bandarupally, Velmapally, Duggondi mandal, Warangal, Telangana, India', 18.02190704, 79.80661869, 'Meerut', 'Uttar Pradesh', 'up12az8010', '78945642133212317', '8797895465445', '8798895645', '7897998456487', '2025-12-02 11:12:50', '2025-12-02 11:12:50'),
(14, 14, 'MH12AB45614', '7894562130', '2025-12-04', '123123231234', '2025-12-19', '123465897856', 'yashp', 'vaibhavp', 'VIVEK', '7894561237', 'Tibetian Market Main Bazaar, Old Fort Road, Matsik Chulung, Leh, Leh district, Ladakh, India', 34.16207384, 77.58390427, 'Pakur', 'Jharkhand', 'up12az8010', '98745621201444444', '8797895465445', '7894561238', '7897998456452', '2025-12-02 11:18:01', '2025-12-02 11:18:01'),
(16, 16, 'AH45GD7856', '56546456121', '2025-12-02', '1231232312321', '2025-12-14', '123465897855', 'vishal', 'sumit', 'depu', '7894556456', 'Jharkhand, India', 23.45598090, 85.25573010, 'Pakur', 'Jharkhand', 'up12az8054', '78945642133218989', '8978989899898', '6455656545', '7897998456458', '2025-12-04 07:24:27', '2025-12-04 07:24:27'),
(17, 17, '5645645645645', '5654645618', '2025-12-15', '7894651230', '2025-12-09', '123465897855', 'vishal', 'VANSH', 'VIVEKd', '5655664646', 'Meerut, Uttar Pradesh, India', 29.00185570, 77.76796710, 'Meerut', 'Uttar Pradesh', 'up12az8058', '98745621201444425', '879789546544589', '7894561238', '7897998456456', '2025-12-04 10:28:35', '2025-12-04 10:28:35'),
(18, 18, 'MH12AB45614', '7894562130', '2025-12-20', '123123231231', '2026-01-03', '123465897857', 'HARSH', 'SUMIT', 'DEEP', '6233232355', 'Shiv Lok, Meerut, Uttar Pradesh, 250001, India', 28.99531876, 77.70569801, 'Meerut', 'Uttar Pradesh', 'UP15DB3278', '56456564564656456', '875465623234', '8866899865', '7897998456456525', '2025-12-05 10:22:24', '2025-12-05 10:22:24');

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `application_documents`
--
ALTER TABLE `application_documents`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=106;

--
-- AUTO_INCREMENT for table `application_section_assignments`
--
ALTER TABLE `application_section_assignments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `application_status_history`
--
ALTER TABLE `application_status_history`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=92;

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=431;

--
-- AUTO_INCREMENT for table `districts`
--
ALTER TABLE `districts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=113;

--
-- AUTO_INCREMENT for table `email_verification_tokens`
--
ALTER TABLE `email_verification_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=215;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `vehicle_details`
--
ALTER TABLE `vehicle_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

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
