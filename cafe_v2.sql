-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 28, 2026 at 07:39 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.16

CREATE DATABASE IF NOT EXISTS `cafe_v2` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `cafe_v2`;

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `cafe_v2`
-- Fresh import only; original cafe/cafe_clean not modified.
--

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

CREATE TABLE `attendance` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `shift_id` bigint UNSIGNED DEFAULT NULL,
  `shift_assignment_id` bigint UNSIGNED DEFAULT NULL,
  `work_date` date NOT NULL,
  `check_in` datetime DEFAULT NULL,
  `check_out` datetime DEFAULT NULL,
  `break_minutes` int UNSIGNED NOT NULL DEFAULT '0',
  `worked_minutes` int UNSIGNED NOT NULL DEFAULT '0',
  `approved_minutes` int UNSIGNED DEFAULT NULL,
  `status` enum('open','submitted','approved','rejected') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'open',
  `approved_by` bigint UNSIGNED DEFAULT NULL,
  `approved_at` datetime DEFAULT NULL,
  `note` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `overtime_minutes` int UNSIGNED NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `attendance`
--


-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `action` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `entity_type` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `entity_id` bigint UNSIGNED DEFAULT NULL,
  `old_values` json DEFAULT NULL,
  `new_values` json DEFAULT NULL,
  `reason` text COLLATE utf8mb4_unicode_ci,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `barista_order_state`
--

CREATE TABLE `barista_order_state` (
  `id` bigint UNSIGNED NOT NULL,
  `order_id` bigint UNSIGNED NOT NULL,
  `preparation_status` enum('queue','brewing','ready') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'queue',
  `started_at` datetime DEFAULT NULL,
  `completed_at` datetime DEFAULT NULL,
  `served_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `barista_order_state`
--

INSERT INTO `barista_order_state` (`id`, `order_id`, `preparation_status`, `started_at`, `completed_at`, `served_at`, `created_at`, `updated_at`) VALUES
(1, 10302673, 'ready', '2026-12-27 12:53:22', '2026-12-27 12:53:26', '2026-12-27 12:55:14', '2026-12-27 05:52:35', '2026-12-27 05:55:14');

-- --------------------------------------------------------

--
-- Table structure for table `cafe_tables`
--

CREATE TABLE `cafe_tables` (
  `id` bigint UNSIGNED NOT NULL,
  `table_number` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `capacity` int UNSIGNED NOT NULL DEFAULT '4',
  `status` enum('available','occupied','reserved','inactive') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'available',
  `qr_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cafe_tables`
--

INSERT INTO `cafe_tables` (`id`, `table_number`, `capacity`, `status`, `qr_token`, `created_at`, `updated_at`) VALUES
(100001, 'BAN-001', 3, 'available', 'ban-qr-001', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100002, 'BAN-002', 4, 'available', 'ban-qr-002', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100003, 'BAN-003', 5, 'available', 'ban-qr-003', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100004, 'BAN-004', 6, 'available', 'ban-qr-004', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100005, 'BAN-005', 2, 'available', 'ban-qr-005', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100006, 'BAN-006', 3, 'available', 'ban-qr-006', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100007, 'BAN-007', 4, 'available', 'ban-qr-007', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100008, 'BAN-008', 5, 'available', 'ban-qr-008', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100009, 'BAN-009', 6, 'available', 'ban-qr-009', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100010, 'BAN-010', 2, 'available', 'ban-qr-010', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100011, 'BAN-011', 3, 'available', 'ban-qr-011', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100012, 'BAN-012', 4, 'available', 'ban-qr-012', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100013, 'BAN-013', 5, 'available', 'ban-qr-013', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100014, 'BAN-014', 6, 'available', 'ban-qr-014', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100015, 'BAN-015', 2, 'available', 'ban-qr-015', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100016, 'BAN-016', 3, 'available', 'ban-qr-016', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100017, 'BAN-017', 4, 'available', 'ban-qr-017', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100018, 'BAN-018', 5, 'available', 'ban-qr-018', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100019, 'BAN-019', 6, 'available', 'ban-qr-019', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100020, 'BAN-020', 2, 'available', 'ban-qr-020', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100021, 'BAN-021', 3, 'available', 'ban-qr-021', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100022, 'BAN-022', 4, 'available', 'ban-qr-022', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100023, 'BAN-023', 5, 'available', 'ban-qr-023', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100024, 'BAN-024', 6, 'available', 'ban-qr-024', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100025, 'BAN-025', 2, 'available', 'ban-qr-025', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100026, 'BAN-026', 3, 'available', 'ban-qr-026', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100027, 'BAN-027', 4, 'available', 'ban-qr-027', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100028, 'BAN-028', 5, 'available', 'ban-qr-028', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100029, 'BAN-029', 6, 'available', 'ban-qr-029', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100030, 'BAN-030', 2, 'available', 'ban-qr-030', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100031, 'BAN-031', 3, 'available', 'ban-qr-031', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100032, 'BAN-032', 4, 'available', 'ban-qr-032', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100033, 'BAN-033', 5, 'available', 'ban-qr-033', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100034, 'BAN-034', 6, 'available', 'ban-qr-034', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100035, 'BAN-035', 2, 'available', 'ban-qr-035', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100036, 'BAN-036', 3, 'available', 'ban-qr-036', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100037, 'BAN-037', 4, 'available', 'ban-qr-037', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100038, 'BAN-038', 5, 'available', 'ban-qr-038', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100039, 'BAN-039', 6, 'available', 'ban-qr-039', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100040, 'BAN-040', 2, 'available', 'ban-qr-040', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100041, 'BAN-041', 3, 'available', 'ban-qr-041', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100042, 'BAN-042', 4, 'available', 'ban-qr-042', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100043, 'BAN-043', 5, 'available', 'ban-qr-043', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100044, 'BAN-044', 6, 'available', 'ban-qr-044', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100045, 'BAN-045', 2, 'available', 'ban-qr-045', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100046, 'BAN-046', 3, 'available', 'ban-qr-046', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100047, 'BAN-047', 4, 'available', 'ban-qr-047', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100048, 'BAN-048', 5, 'available', 'ban-qr-048', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100049, 'BAN-049', 6, 'available', 'ban-qr-049', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100050, 'BAN-050', 2, 'available', 'ban-qr-050', '2026-11-21 02:00:00', '2026-11-21 02:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`, `image`, `is_active`, `created_at`, `updated_at`) VALUES
(100001, 'Cà phê Việt', 'Nhóm sản phẩm cà phê việt', NULL, 1, '2026-11-21 02:00:00', '2026-11-21 19:22:48'),
(100002, 'Cà phê pha máy', 'Nhóm sản phẩm cà phê pha máy', NULL, 1, '2026-11-21 02:00:00', '2026-11-21 19:22:48'),
(100003, 'Trà trái cây', 'Nhóm sản phẩm trà trái cây', NULL, 1, '2026-11-21 02:00:00', '2026-11-21 19:22:48'),
(100004, 'Trà sữa', 'Nhóm sản phẩm trà sữa', NULL, 1, '2026-11-21 02:00:00', '2026-11-21 19:22:48'),
(100005, 'Matcha', 'Nhóm sản phẩm matcha', NULL, 1, '2026-11-21 02:00:00', '2026-11-21 19:22:48'),
(100006, 'Đá xay', 'Nhóm sản phẩm đá xay', NULL, 1, '2026-11-21 02:00:00', '2026-11-21 19:22:48'),
(100007, 'Nước ép', 'Nhóm sản phẩm nước ép', NULL, 1, '2026-11-21 02:00:00', '2026-11-21 19:22:48'),
(100008, 'Sinh tố', 'Nhóm sản phẩm sinh tố', NULL, 1, '2026-11-21 02:00:00', '2026-11-21 19:22:48'),
(100009, 'Soda', 'Nhóm sản phẩm soda', NULL, 1, '2026-11-21 02:00:00', '2026-11-21 19:22:48'),
(100010, 'Bánh ngọt', 'Nhóm sản phẩm bánh ngọt', NULL, 1, '2026-11-21 02:00:00', '2026-11-21 19:22:48'),
(100011, 'Cold brew', 'Nhóm sản phẩm cold brew', NULL, 1, '2026-11-21 02:00:00', '2026-11-21 19:22:48'),
(100012, 'Ca cao', 'Nhóm sản phẩm ca cao', NULL, 1, '2026-11-21 02:00:00', '2026-11-21 19:22:48'),
(100013, 'Sữa tươi', 'Nhóm sản phẩm sữa tươi', NULL, 1, '2026-11-21 02:00:00', '2026-11-21 19:22:48');

-- --------------------------------------------------------

--
-- Table structure for table `ingredients`
--

CREATE TABLE `ingredients` (
  `id` bigint UNSIGNED NOT NULL,
  `barcode` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `unit` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `stock_quantity` decimal(12,3) NOT NULL DEFAULT '0.000',
  `min_stock` decimal(12,3) NOT NULL DEFAULT '0.000',
  `cost_per_unit` decimal(12,2) NOT NULL DEFAULT '0.00',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ingredients`
--

INSERT INTO `ingredients` (`id`, `barcode`, `name`, `unit`, `stock_quantity`, `min_stock`, `cost_per_unit`, `is_active`, `created_at`, `updated_at`) VALUES
(100001, '8939000000001', 'Hạt cà phê Arabica', 'g', 10012.500, 7.000, 10000.00, 1, '2026-11-21 02:00:00', '2026-12-28 07:35:32'),
(100002, '8939000000002', 'Hạt cà phê Robusta', 'g', 15.000, 9.000, 10000.00, 1, '2026-11-21 02:00:00', '2026-12-28 07:35:32'),
(100003, '8939000000003', 'Sữa tươi', 'ml', 17.500, 11.000, 10000.00, 1, '2026-11-21 02:00:00', '2026-12-28 07:35:32'),
(100004, '8939000000004', 'Sữa đặc', 'ml', 20.000, 5.000, 10000.00, 1, '2026-11-21 02:00:00', '2026-12-28 07:35:32'),
(100005, '8939000000005', 'Đường', 'g', 22.500, 7.000, 10000.00, 1, '2026-11-21 02:00:00', '2026-12-28 07:35:32'),
(100006, '8939000000006', 'Trà đen', 'g', 25.000, 9.000, 10000.00, 1, '2026-11-21 02:00:00', '2026-12-28 07:35:32'),
(100007, '8939000000007', 'Trà xanh', 'g', 27.500, 11.000, 10000.00, 1, '2026-11-21 02:00:00', '2026-12-28 07:35:32'),
(100008, '8939000000008', 'Bột matcha', 'g', 30.000, 5.000, 10000.00, 1, '2026-11-21 02:00:00', '2026-12-28 07:35:32'),
(100009, '8939000000009', 'Siro vanilla', 'ml', 32.500, 7.000, 10000.00, 1, '2026-11-21 02:00:00', '2026-12-28 07:35:32'),
(100010, '8939000000010', 'Siro caramel', 'ml', 35.000, 9.000, 10000.00, 1, '2026-11-21 02:00:00', '2026-12-28 07:35:32'),
(100011, '8939000000011', 'Đá viên', 'g', 37.500, 11.000, 10000.00, 1, '2026-11-21 02:00:00', '2026-12-28 07:35:32'),
(100012, '8939000000012', 'Kem béo', 'ml', 40.000, 5.000, 10000.00, 1, '2026-11-21 02:00:00', '2026-12-28 07:35:32'),
(100013, '8939000000013', 'Bột cacao', 'g', 42.500, 7.000, 10000.00, 1, '2026-11-21 02:00:00', '2026-12-28 07:35:32'),
(100014, '8939000000014', 'Nước ép cam', 'ml', 45.000, 9.000, 10000.00, 1, '2026-11-21 02:00:00', '2026-12-28 07:35:32'),
(100015, '8939000000015', 'Trân châu', 'g', 10.000, 11.000, 10000.00, 1, '2026-11-21 02:00:00', '2026-12-28 07:35:32');

-- --------------------------------------------------------

--
-- Table structure for table `ingredients_units_backup_before_test`
--


--
-- Dumping data for table `ingredients_units_backup_before_test`
--


-- --------------------------------------------------------

--
-- Table structure for table `inventory`
--

CREATE TABLE `inventory` (
  `id` bigint UNSIGNED NOT NULL,
  `ingredient_id` bigint UNSIGNED NOT NULL,
  `stock_quantity` decimal(18,3) NOT NULL DEFAULT '0.000',
  `min_stock` decimal(18,3) NOT NULL DEFAULT '0.000',
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `inventory`
--

INSERT INTO `inventory` (`id`, `ingredient_id`, `stock_quantity`, `min_stock`, `updated_at`) VALUES
(100001, 100001, 10012.500, 7.000, '2026-11-22 01:02:41'),
(100002, 100002, 15.000, 9.000, '2026-11-21 02:00:00'),
(100003, 100003, 17.500, 11.000, '2026-11-21 02:00:00'),
(100004, 100004, 20.000, 5.000, '2026-11-21 02:00:00'),
(100005, 100005, 22.500, 7.000, '2026-11-21 02:00:00'),
(100006, 100006, 25.000, 9.000, '2026-11-21 02:00:00'),
(100007, 100007, 27.500, 11.000, '2026-11-21 02:00:00'),
(100008, 100008, 30.000, 5.000, '2026-11-21 02:00:00'),
(100009, 100009, 32.500, 7.000, '2026-11-21 02:00:00'),
(100010, 100010, 35.000, 9.000, '2026-11-21 02:00:00'),
(100011, 100011, 37.500, 11.000, '2026-11-21 02:00:00'),
(100012, 100012, 40.000, 5.000, '2026-11-21 02:00:00'),
(100013, 100013, 42.500, 7.000, '2026-11-21 02:00:00'),
(100014, 100014, 45.000, 9.000, '2026-11-21 02:00:00'),
(100015, 100015, 10.000, 11.000, '2026-11-21 02:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `inventory_transactions`
--

CREATE TABLE `inventory_transactions` (
  `id` bigint UNSIGNED NOT NULL,
  `ingredient_id` bigint UNSIGNED NOT NULL,
  `order_item_id` bigint UNSIGNED DEFAULT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `type` enum('import','export','adjustment') COLLATE utf8mb4_unicode_ci NOT NULL,
  `quantity_change` decimal(12,3) NOT NULL,
  `stock_before` decimal(12,3) NOT NULL,
  `stock_after` decimal(12,3) NOT NULL,
  `note` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `inventory_transactions`
--

INSERT INTO `inventory_transactions` (`id`, `ingredient_id`, `order_item_id`, `user_id`, `type`, `quantity_change`, `stock_before`, `stock_after`, `note`, `created_at`) VALUES
(100001, 100001, NULL, 100001, 'import', 100.000, 0.000, 100.000, 'Nhập kho theo PN-0001', '2026-11-01 02:00:00'),
(100002, 100002, NULL, 100002, 'import', 100.000, 0.000, 100.000, 'Nhập kho theo PN-0002', '2026-11-02 02:00:00'),
(100003, 100003, NULL, 100003, 'import', 100.000, 0.000, 100.000, 'Nhập kho theo PN-0003', '2026-11-03 02:00:00'),
(100004, 100004, NULL, 100004, 'import', 100.000, 0.000, 100.000, 'Nhập kho theo PN-0004', '2026-11-04 02:00:00'),
(100005, 100005, NULL, 100005, 'import', 100.000, 0.000, 100.000, 'Nhập kho theo PN-0005', '2026-11-05 02:00:00'),
(100006, 100006, NULL, 100006, 'import', 100.000, 0.000, 100.000, 'Nhập kho theo PN-0006', '2026-11-06 02:00:00'),
(100007, 100007, NULL, 100007, 'import', 100.000, 0.000, 100.000, 'Nhập kho theo PN-0007', '2026-11-07 02:00:00'),
(100008, 100008, NULL, 100008, 'import', 100.000, 0.000, 100.000, 'Nhập kho theo PN-0008', '2026-11-08 02:00:00'),
(100009, 100009, NULL, 100009, 'import', 100.000, 0.000, 100.000, 'Nhập kho theo PN-0009', '2026-11-09 02:00:00'),
(100010, 100010, NULL, 100010, 'import', 100.000, 0.000, 100.000, 'Nhập kho theo PN-0010', '2026-11-10 02:00:00'),
(100011, 100011, NULL, 100011, 'import', 100.000, 0.000, 100.000, 'Nhập kho theo PN-0011', '2026-11-11 02:00:00'),
(100012, 100012, NULL, 100012, 'import', 100.000, 0.000, 100.000, 'Nhập kho theo PN-0012', '2026-11-12 02:00:00'),
(100013, 100013, NULL, 100013, 'import', 100.000, 0.000, 100.000, 'Nhập kho theo PN-0013', '2026-11-13 02:00:00'),
(100014, 100014, NULL, 100014, 'import', 100.000, 0.000, 100.000, 'Nhập kho theo PN-0014', '2026-11-14 02:00:00'),
(100015, 100015, NULL, 100015, 'import', 100.000, 0.000, 100.000, 'Nhập kho theo PN-0015', '2026-11-15 02:00:00'),
(100051, 100001, NULL, 100051, 'import', 10000.000, 12.500, 10012.500, 'Điều chỉnh kho từ Admin', '2026-11-22 01:02:41');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `option_groups`
--

CREATE TABLE `option_groups` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `selection_type` enum('single','multiple') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'single',
  `is_required` tinyint(1) NOT NULL DEFAULT '0',
  `min_select` int UNSIGNED NOT NULL DEFAULT '0',
  `max_select` int UNSIGNED DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `option_groups`
--

INSERT INTO `option_groups` (`id`, `name`, `selection_type`, `is_required`, `min_select`, `max_select`, `is_active`, `created_at`, `updated_at`) VALUES
(100002, 'Mức đường', 'single', 0, 0, 1, 1, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100003, 'Mức đá', 'single', 0, 0, 1, 1, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100004, 'Loại sữa', 'single', 0, 0, 1, 0, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100005, 'Thêm topping', 'single', 0, 0, 1, 0, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100006, 'Nhiệt độ', 'single', 0, 0, 1, 1, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100007, 'Loại hạt cà phê', 'single', 0, 0, 1, 0, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100008, 'Độ đậm cà phê', 'single', 0, 0, 1, 1, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100009, 'Loại trà', 'single', 0, 0, 1, 0, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100010, 'Thêm kem', 'single', 0, 0, 1, 0, '2026-11-21 02:00:00', '2026-11-21 02:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `option_values`
--

CREATE TABLE `option_values` (
  `id` bigint UNSIGNED NOT NULL,
  `option_group_id` bigint UNSIGNED NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `extra_price` decimal(12,2) NOT NULL DEFAULT '0.00',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `option_values`
--

INSERT INTO `option_values` (`id`, `option_group_id`, `name`, `extra_price`, `is_active`, `created_at`, `updated_at`) VALUES
(100002, 100002, 'Ít đường', 0.00, 1, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100003, 100003, 'Ít đá', 0.00, 1, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100004, 100004, 'Sữa tươi', 0.00, 0, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100005, 100005, 'Trân châu đen', 0.00, 0, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100006, 100006, 'Dùng lạnh', 0.00, 1, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100007, 100007, 'Arabica', 0.00, 0, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100008, 100008, 'Đậm vừa', 0.00, 1, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100009, 100009, 'Trà lài', 0.00, 0, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100010, 100010, 'Kem cheese', 0.00, 0, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100051, 100002, 'Không đường', 0.00, 1, NULL, NULL),
(100052, 100002, 'Đường thường', 0.00, 1, NULL, NULL),
(100053, 100003, 'Không đá', 0.00, 1, NULL, NULL),
(100054, 100003, 'Đá thường', 0.00, 1, NULL, NULL),
(100055, 100006, 'Dùng nóng', 0.00, 1, NULL, NULL),
(100056, 100008, 'Đậm nhẹ', 0.00, 1, NULL, NULL),
(100057, 100008, 'Đậm nhiều', 0.00, 1, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint UNSIGNED NOT NULL,
  `order_code` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `table_id` bigint UNSIGNED DEFAULT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `order_type` enum('dine_in','takeaway','delivery') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'dine_in',
  `source` enum('cashier','qr') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'cashier',
  `status` enum('pending','confirmed','preparing','ready','completed','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `subtotal` decimal(12,2) NOT NULL DEFAULT '0.00',
  `discount_total` decimal(12,2) NOT NULL DEFAULT '0.00',
  `total_amount` decimal(12,2) NOT NULL DEFAULT '0.00',
  `note` text COLLATE utf8mb4_unicode_ci,
  `completed_at` datetime DEFAULT NULL,
  `cancelled_at` datetime DEFAULT NULL,
  `cancellation_reason` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `customer_name` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `order_code`, `table_id`, `user_id`, `order_type`, `source`, `status`, `subtotal`, `discount_total`, `total_amount`, `note`, `completed_at`, `cancelled_at`, `cancellation_reason`, `created_at`, `updated_at`, `customer_name`) VALUES
(100001, 'HD-000001', 100001, 100001, 'dine_in', 'cashier', 'completed', 40000.00, 5000.00, 35000.00, 'Khách dùng tại quán', '2026-11-01 12:00:00', NULL, NULL, '2026-11-01 04:30:00', '2026-11-21 02:00:00', NULL),
(100002, 'HD-000002', 100002, 100002, 'dine_in', 'cashier', 'completed', 40000.00, 5000.00, 35000.00, 'Khách dùng tại quán', '2026-11-02 12:00:00', NULL, NULL, '2026-11-02 04:30:00', '2026-11-21 02:00:00', NULL),
(100003, 'HD-000003', 100003, 100003, 'dine_in', 'cashier', 'completed', 40000.00, 5000.00, 35000.00, 'Khách dùng tại quán', '2026-11-03 12:00:00', NULL, NULL, '2026-11-03 04:30:00', '2026-11-21 02:00:00', NULL),
(100004, 'HD-000004', 100004, 100004, 'dine_in', 'cashier', 'completed', 40000.00, 5000.00, 35000.00, 'Khách dùng tại quán', '2026-11-04 12:00:00', NULL, NULL, '2026-11-04 04:30:00', '2026-11-21 02:00:00', NULL),
(100005, 'HD-000005', 100005, 100005, 'dine_in', 'cashier', 'completed', 40000.00, 5000.00, 35000.00, 'Khách dùng tại quán', '2026-11-05 12:00:00', NULL, NULL, '2026-11-05 04:30:00', '2026-11-21 02:00:00', NULL),
(100006, 'HD-000006', 100006, 100006, 'dine_in', 'cashier', 'completed', 40000.00, 5000.00, 35000.00, 'Khách dùng tại quán', '2026-11-06 12:00:00', NULL, NULL, '2026-11-06 04:30:00', '2026-11-21 02:00:00', NULL),
(100007, 'HD-000007', 100007, 100007, 'dine_in', 'cashier', 'completed', 40000.00, 5000.00, 35000.00, 'Khách dùng tại quán', '2026-11-07 12:00:00', NULL, NULL, '2026-11-07 04:30:00', '2026-11-21 02:00:00', NULL),
(100008, 'HD-000008', 100008, 100008, 'dine_in', 'cashier', 'completed', 40000.00, 5000.00, 35000.00, 'Khách dùng tại quán', '2026-11-08 12:00:00', NULL, NULL, '2026-11-08 04:30:00', '2026-11-21 02:00:00', NULL),
(100009, 'HD-000009', 100009, 100009, 'dine_in', 'cashier', 'completed', 40000.00, 5000.00, 35000.00, 'Khách dùng tại quán', '2026-11-09 12:00:00', NULL, NULL, '2026-11-09 04:30:00', '2026-11-21 02:00:00', NULL),
(100010, 'HD-000010', 100010, 100010, 'dine_in', 'cashier', 'completed', 40000.00, 5000.00, 35000.00, 'Khách dùng tại quán', '2026-11-10 12:00:00', NULL, NULL, '2026-11-10 04:30:00', '2026-11-21 02:00:00', NULL),
(100011, 'HD-000011', 100011, 100011, 'dine_in', 'cashier', 'completed', 40000.00, 5000.00, 35000.00, 'Khách dùng tại quán', '2026-11-11 12:00:00', NULL, NULL, '2026-11-11 04:30:00', '2026-11-21 02:00:00', NULL),
(100012, 'HD-000012', 100012, 100012, 'dine_in', 'cashier', 'completed', 40000.00, 5000.00, 35000.00, 'Khách dùng tại quán', '2026-11-12 12:00:00', NULL, NULL, '2026-11-12 04:30:00', '2026-11-21 02:00:00', NULL),
(100013, 'HD-000013', 100013, 100013, 'dine_in', 'cashier', 'completed', 40000.00, 5000.00, 35000.00, 'Khách dùng tại quán', '2026-11-13 12:00:00', NULL, NULL, '2026-11-13 04:30:00', '2026-11-21 02:00:00', NULL),
(100014, 'HD-000014', 100014, 100014, 'dine_in', 'cashier', 'completed', 40000.00, 5000.00, 35000.00, 'Khách dùng tại quán', '2026-11-14 12:00:00', NULL, NULL, '2026-11-14 04:30:00', '2026-11-21 02:00:00', NULL),
(100015, 'HD-000015', 100015, 100015, 'dine_in', 'cashier', 'completed', 40000.00, 5000.00, 35000.00, 'Khách dùng tại quán', '2026-11-15 12:00:00', NULL, NULL, '2026-11-15 04:30:00', '2026-11-21 02:00:00', NULL),
(100016, 'HD-000016', 100016, 100016, 'dine_in', 'cashier', 'completed', 40000.00, 5000.00, 35000.00, 'Khách dùng tại quán', '2026-11-16 12:00:00', NULL, NULL, '2026-11-16 04:30:00', '2026-11-21 02:00:00', NULL),
(100017, 'HD-000017', 100017, 100017, 'dine_in', 'cashier', 'completed', 40000.00, 5000.00, 35000.00, 'Khách dùng tại quán', '2026-11-17 12:00:00', NULL, NULL, '2026-11-17 04:30:00', '2026-11-21 02:00:00', NULL),
(100018, 'HD-000018', 100018, 100018, 'dine_in', 'cashier', 'completed', 40000.00, 5000.00, 35000.00, 'Khách dùng tại quán', '2026-11-18 12:00:00', NULL, NULL, '2026-11-18 04:30:00', '2026-11-21 02:00:00', NULL),
(100019, 'HD-000019', 100019, 100019, 'dine_in', 'cashier', 'completed', 40000.00, 5000.00, 35000.00, 'Khách dùng tại quán', '2026-11-19 12:00:00', NULL, NULL, '2026-11-19 04:30:00', '2026-11-21 02:00:00', NULL),
(100020, 'HD-000020', 100020, 100020, 'dine_in', 'cashier', 'completed', 40000.00, 5000.00, 35000.00, 'Khách dùng tại quán', '2026-11-20 12:00:00', NULL, NULL, '2026-11-20 04:30:00', '2026-11-21 02:00:00', NULL),
(100021, 'HD-000021', 100021, 100021, 'dine_in', 'cashier', 'completed', 40000.00, 5000.00, 35000.00, 'Khách dùng tại quán', '2026-11-01 12:00:00', NULL, NULL, '2026-11-01 04:30:00', '2026-11-21 02:00:00', NULL),
(100022, 'HD-000022', 100022, 100022, 'dine_in', 'cashier', 'completed', 40000.00, 5000.00, 35000.00, 'Khách dùng tại quán', '2026-11-02 12:00:00', NULL, NULL, '2026-11-02 04:30:00', '2026-11-21 02:00:00', NULL),
(100023, 'HD-000023', 100023, 100023, 'dine_in', 'cashier', 'completed', 40000.00, 5000.00, 35000.00, 'Khách dùng tại quán', '2026-11-03 12:00:00', NULL, NULL, '2026-11-03 04:30:00', '2026-11-21 02:00:00', NULL),
(100024, 'HD-000024', 100024, 100024, 'dine_in', 'cashier', 'completed', 40000.00, 5000.00, 35000.00, 'Khách dùng tại quán', '2026-11-04 12:00:00', NULL, NULL, '2026-11-04 04:30:00', '2026-11-21 02:00:00', NULL),
(100025, 'HD-000025', 100025, 100025, 'dine_in', 'cashier', 'completed', 40000.00, 5000.00, 35000.00, 'Khách dùng tại quán', '2026-11-05 12:00:00', NULL, NULL, '2026-11-05 04:30:00', '2026-11-21 02:00:00', NULL),
(100026, 'HD-000026', 100026, 100026, 'dine_in', 'cashier', 'completed', 40000.00, 5000.00, 35000.00, 'Khách dùng tại quán', '2026-11-06 12:00:00', NULL, NULL, '2026-11-06 04:30:00', '2026-11-21 02:00:00', NULL),
(100027, 'HD-000027', 100027, 100027, 'dine_in', 'cashier', 'completed', 40000.00, 5000.00, 35000.00, 'Khách dùng tại quán', '2026-11-07 12:00:00', NULL, NULL, '2026-11-07 04:30:00', '2026-11-21 02:00:00', NULL),
(100028, 'HD-000028', 100028, 100028, 'dine_in', 'cashier', 'completed', 40000.00, 5000.00, 35000.00, 'Khách dùng tại quán', '2026-11-08 12:00:00', NULL, NULL, '2026-11-08 04:30:00', '2026-11-21 02:00:00', NULL),
(100029, 'HD-000029', 100029, 100029, 'dine_in', 'cashier', 'completed', 40000.00, 5000.00, 35000.00, 'Khách dùng tại quán', '2026-11-09 12:00:00', NULL, NULL, '2026-11-09 04:30:00', '2026-11-21 02:00:00', NULL),
(100030, 'HD-000030', 100030, 100030, 'dine_in', 'cashier', 'completed', 40000.00, 5000.00, 35000.00, 'Khách dùng tại quán', '2026-11-10 12:00:00', NULL, NULL, '2026-11-10 04:30:00', '2026-11-21 02:00:00', NULL),
(100031, 'HD-000031', 100031, 100031, 'dine_in', 'cashier', 'completed', 40000.00, 5000.00, 35000.00, 'Khách dùng tại quán', '2026-11-11 12:00:00', NULL, NULL, '2026-11-11 04:30:00', '2026-11-21 02:00:00', NULL),
(100032, 'HD-000032', 100032, 100032, 'dine_in', 'cashier', 'completed', 40000.00, 5000.00, 35000.00, 'Khách dùng tại quán', '2026-11-12 12:00:00', NULL, NULL, '2026-11-12 04:30:00', '2026-11-21 02:00:00', NULL),
(100033, 'HD-000033', 100033, 100033, 'dine_in', 'cashier', 'completed', 40000.00, 5000.00, 35000.00, 'Khách dùng tại quán', '2026-11-13 12:00:00', NULL, NULL, '2026-11-13 04:30:00', '2026-11-21 02:00:00', NULL),
(100034, 'HD-000034', 100034, 100034, 'dine_in', 'cashier', 'completed', 40000.00, 5000.00, 35000.00, 'Khách dùng tại quán', '2026-11-14 12:00:00', NULL, NULL, '2026-11-14 04:30:00', '2026-11-21 02:00:00', NULL),
(100035, 'HD-000035', 100035, 100035, 'dine_in', 'cashier', 'completed', 40000.00, 5000.00, 35000.00, 'Khách dùng tại quán', '2026-11-15 12:00:00', NULL, NULL, '2026-11-15 04:30:00', '2026-11-21 02:00:00', NULL),
(100036, 'HD-000036', 100036, 100036, 'dine_in', 'cashier', 'completed', 40000.00, 5000.00, 35000.00, 'Khách dùng tại quán', '2026-11-16 12:00:00', NULL, NULL, '2026-11-16 04:30:00', '2026-11-21 02:00:00', NULL),
(100037, 'HD-000037', 100037, 100037, 'dine_in', 'cashier', 'completed', 40000.00, 5000.00, 35000.00, 'Khách dùng tại quán', '2026-11-17 12:00:00', NULL, NULL, '2026-11-17 04:30:00', '2026-11-21 02:00:00', NULL),
(100038, 'HD-000038', 100038, 100038, 'dine_in', 'cashier', 'completed', 40000.00, 5000.00, 35000.00, 'Khách dùng tại quán', '2026-11-18 12:00:00', NULL, NULL, '2026-11-18 04:30:00', '2026-11-21 02:00:00', NULL),
(100039, 'HD-000039', 100039, 100039, 'dine_in', 'cashier', 'completed', 40000.00, 5000.00, 35000.00, 'Khách dùng tại quán', '2026-11-19 12:00:00', NULL, NULL, '2026-11-19 04:30:00', '2026-11-21 02:00:00', NULL),
(100040, 'HD-000040', 100040, 100040, 'dine_in', 'cashier', 'completed', 40000.00, 5000.00, 35000.00, 'Khách dùng tại quán', '2026-11-20 12:00:00', NULL, NULL, '2026-11-20 04:30:00', '2026-11-21 02:00:00', NULL),
(100041, 'HD-000041', 100041, 100041, 'dine_in', 'cashier', 'completed', 40000.00, 5000.00, 35000.00, 'Khách dùng tại quán', '2026-11-01 12:00:00', NULL, NULL, '2026-11-01 04:30:00', '2026-11-21 02:00:00', NULL),
(100042, 'HD-000042', 100042, 100042, 'dine_in', 'cashier', 'completed', 40000.00, 5000.00, 35000.00, 'Khách dùng tại quán', '2026-11-02 12:00:00', NULL, NULL, '2026-11-02 04:30:00', '2026-11-21 02:00:00', NULL),
(100043, 'HD-000043', 100043, 100043, 'dine_in', 'cashier', 'completed', 40000.00, 5000.00, 35000.00, 'Khách dùng tại quán', '2026-11-03 12:00:00', NULL, NULL, '2026-11-03 04:30:00', '2026-11-21 02:00:00', NULL),
(100044, 'HD-000044', 100044, 100044, 'dine_in', 'cashier', 'completed', 40000.00, 5000.00, 35000.00, 'Khách dùng tại quán', '2026-11-04 12:00:00', NULL, NULL, '2026-11-04 04:30:00', '2026-11-21 02:00:00', NULL),
(100045, 'HD-000045', 100045, 100045, 'dine_in', 'cashier', 'completed', 40000.00, 5000.00, 35000.00, 'Khách dùng tại quán', '2026-11-05 12:00:00', NULL, NULL, '2026-11-05 04:30:00', '2026-11-21 02:00:00', NULL),
(100046, 'HD-000046', 100046, 100046, 'dine_in', 'cashier', 'completed', 40000.00, 5000.00, 35000.00, 'Khách dùng tại quán', '2026-11-06 12:00:00', NULL, NULL, '2026-11-06 04:30:00', '2026-11-21 02:00:00', NULL),
(100047, 'HD-000047', 100047, 100047, 'dine_in', 'cashier', 'completed', 40000.00, 5000.00, 35000.00, 'Khách dùng tại quán', '2026-11-07 12:00:00', NULL, NULL, '2026-11-07 04:30:00', '2026-11-21 02:00:00', NULL),
(100048, 'HD-000048', 100048, 100048, 'dine_in', 'cashier', 'completed', 40000.00, 5000.00, 35000.00, 'Khách dùng tại quán', '2026-11-08 12:00:00', NULL, NULL, '2026-11-08 04:30:00', '2026-11-21 02:00:00', NULL),
(100049, 'HD-000049', 100049, 100049, 'dine_in', 'cashier', 'completed', 40000.00, 5000.00, 35000.00, 'Khách dùng tại quán', '2026-11-09 12:00:00', NULL, NULL, '2026-11-09 04:30:00', '2026-11-21 02:00:00', NULL),
(100050, 'HD-000050', 100050, 100050, 'dine_in', 'cashier', 'completed', 40000.00, 5000.00, 35000.00, 'Khách dùng tại quán', '2026-11-10 12:00:00', NULL, NULL, '2026-11-10 04:30:00', '2026-11-21 02:00:00', NULL),
(10302670, 'QR-P83JGBFK68LG', 100001, NULL, 'dine_in', 'qr', 'pending', 35000.00, 0.00, 35000.00, 'Khách: Bình Đinh Thái', NULL, NULL, NULL, '2026-11-22 06:23:52', '2026-11-22 06:23:52', NULL),
(10302671, 'QR-1CDQHAGVHTP3', 100001, NULL, 'dine_in', 'qr', 'pending', 78000.00, 0.00, 78000.00, 'Khách: Bình Đinh Thái', NULL, NULL, NULL, '2026-12-27 05:42:20', '2026-12-27 05:42:20', 'Bình Đinh Thái'),
(10302672, 'QR-1TO9UXIVHFTJ', 100001, NULL, 'dine_in', 'qr', 'pending', 39000.00, 0.00, 39000.00, 'Khách: Bình Đinh Thái', NULL, NULL, NULL, '2026-12-27 05:42:57', '2026-12-27 05:42:57', 'Bình Đinh Thái'),
(10302673, 'QR-DBQW7EWVHFGL', 100001, NULL, 'dine_in', 'qr', 'completed', 39000.00, 0.00, 39000.00, 'Khách: Bình Đinh Thái', '2026-12-27 12:53:26', NULL, NULL, '2026-12-27 05:43:17', '2026-12-27 05:53:26', 'Bình Đinh Thái'),
(10302674, 'QR-YYTIVY1RNUEC', 100001, NULL, 'dine_in', 'qr', 'pending', 39000.00, 0.00, 39000.00, 'Khách: Bình Đinh Thái', NULL, NULL, NULL, '2026-12-27 05:54:54', '2026-12-27 05:54:54', 'Bình Đinh Thái');

-- --------------------------------------------------------

--
-- Table structure for table `order_discounts`
--

CREATE TABLE `order_discounts` (
  `id` bigint UNSIGNED NOT NULL,
  `order_id` bigint UNSIGNED NOT NULL,
  `order_item_id` bigint UNSIGNED DEFAULT NULL,
  `promotion_id` bigint UNSIGNED DEFAULT NULL,
  `promotion_name` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `promotion_code` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `discount_amount` decimal(12,2) NOT NULL,
  `status` enum('reserved','applied','reversed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'reserved',
  `applied_by` bigint UNSIGNED DEFAULT NULL,
  `applied_at` datetime DEFAULT NULL,
  `reversed_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_discounts`
--

INSERT INTO `order_discounts` (`id`, `order_id`, `order_item_id`, `promotion_id`, `promotion_name`, `promotion_code`, `discount_amount`, `status`, `applied_by`, `applied_at`, `reversed_at`, `created_at`, `updated_at`) VALUES
(100001, 100001, 100001, 100001, 'Giảm 5.000đ cho đồ uống - đợt 01', 'UUDAI001', 5000.00, 'applied', 100001, '2026-11-01 11:40:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100002, 100002, 100002, 100002, 'Ưu đãi giờ sáng - đợt 02', 'UUDAI002', 5000.00, 'applied', 100002, '2026-11-02 11:40:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100003, 100003, 100003, 100003, 'Khuyến mãi khách thân thiết - đợt 03', 'UUDAI003', 5000.00, 'applied', 100003, '2026-11-03 11:40:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100004, 100004, 100004, 100004, 'Giảm giá mua mang đi - đợt 04', 'UUDAI004', 5000.00, 'applied', 100004, '2026-11-04 11:40:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100005, 100005, 100005, 100005, 'Ưu đãi cuối tuần - đợt 05', 'UUDAI005', 5000.00, 'applied', 100005, '2026-11-05 11:40:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100006, 100006, 100006, 100006, 'Ưu đãi trà trái cây - đợt 06', 'UUDAI006', 5000.00, 'applied', 100006, '2026-11-06 11:40:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100007, 100007, 100007, 100007, 'Giảm giá cà phê sáng - đợt 07', 'UUDAI007', 5000.00, 'applied', 100007, '2026-11-07 11:40:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100008, 100008, 100008, 100008, 'Khuyến mãi bánh và nước - đợt 08', 'UUDAI008', 5000.00, 'applied', 100008, '2026-11-08 11:40:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100009, 100009, 100009, 100009, 'Ưu đãi thanh toán tiền mặt - đợt 09', 'UUDAI009', 5000.00, 'applied', 100009, '2026-11-09 11:40:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100010, 100010, 100010, 100010, 'Ưu đãi buổi chiều - đợt 10', 'UUDAI010', 5000.00, 'applied', 100010, '2026-11-10 11:40:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100011, 100011, 100011, 100011, 'Giảm 5.000đ cho đồ uống - đợt 11', 'UUDAI011', 5000.00, 'applied', 100011, '2026-11-11 11:40:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100012, 100012, 100012, 100012, 'Ưu đãi giờ sáng - đợt 12', 'UUDAI012', 5000.00, 'applied', 100012, '2026-11-12 11:40:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100013, 100013, 100013, 100013, 'Khuyến mãi khách thân thiết - đợt 13', 'UUDAI013', 5000.00, 'applied', 100013, '2026-11-13 11:40:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100014, 100014, 100014, 100014, 'Giảm giá mua mang đi - đợt 14', 'UUDAI014', 5000.00, 'applied', 100014, '2026-11-14 11:40:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100015, 100015, 100015, 100015, 'Ưu đãi cuối tuần - đợt 15', 'UUDAI015', 5000.00, 'applied', 100015, '2026-11-15 11:40:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100016, 100016, 100016, 100016, 'Ưu đãi trà trái cây - đợt 16', 'UUDAI016', 5000.00, 'applied', 100016, '2026-11-16 11:40:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100017, 100017, 100017, 100017, 'Giảm giá cà phê sáng - đợt 17', 'UUDAI017', 5000.00, 'applied', 100017, '2026-11-17 11:40:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100018, 100018, 100018, 100018, 'Khuyến mãi bánh và nước - đợt 18', 'UUDAI018', 5000.00, 'applied', 100018, '2026-11-18 11:40:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100019, 100019, 100019, 100019, 'Ưu đãi thanh toán tiền mặt - đợt 19', 'UUDAI019', 5000.00, 'applied', 100019, '2026-11-19 11:40:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100020, 100020, 100020, 100020, 'Ưu đãi buổi chiều - đợt 20', 'UUDAI020', 5000.00, 'applied', 100020, '2026-11-20 11:40:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100021, 100021, 100021, 100021, 'Giảm 5.000đ cho đồ uống - đợt 21', 'UUDAI021', 5000.00, 'applied', 100021, '2026-11-01 11:40:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100022, 100022, 100022, 100022, 'Ưu đãi giờ sáng - đợt 22', 'UUDAI022', 5000.00, 'applied', 100022, '2026-11-02 11:40:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100023, 100023, 100023, 100023, 'Khuyến mãi khách thân thiết - đợt 23', 'UUDAI023', 5000.00, 'applied', 100023, '2026-11-03 11:40:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100024, 100024, 100024, 100024, 'Giảm giá mua mang đi - đợt 24', 'UUDAI024', 5000.00, 'applied', 100024, '2026-11-04 11:40:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100025, 100025, 100025, 100025, 'Ưu đãi cuối tuần - đợt 25', 'UUDAI025', 5000.00, 'applied', 100025, '2026-11-05 11:40:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100026, 100026, 100026, 100026, 'Ưu đãi trà trái cây - đợt 26', 'UUDAI026', 5000.00, 'applied', 100026, '2026-11-06 11:40:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100027, 100027, 100027, 100027, 'Giảm giá cà phê sáng - đợt 27', 'UUDAI027', 5000.00, 'applied', 100027, '2026-11-07 11:40:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100028, 100028, 100028, 100028, 'Khuyến mãi bánh và nước - đợt 28', 'UUDAI028', 5000.00, 'applied', 100028, '2026-11-08 11:40:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100029, 100029, 100029, 100029, 'Ưu đãi thanh toán tiền mặt - đợt 29', 'UUDAI029', 5000.00, 'applied', 100029, '2026-11-09 11:40:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100030, 100030, 100030, 100030, 'Ưu đãi buổi chiều - đợt 30', 'UUDAI030', 5000.00, 'applied', 100030, '2026-11-10 11:40:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100031, 100031, 100031, 100031, 'Giảm 5.000đ cho đồ uống - đợt 31', 'UUDAI031', 5000.00, 'applied', 100031, '2026-11-11 11:40:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100032, 100032, 100032, 100032, 'Ưu đãi giờ sáng - đợt 32', 'UUDAI032', 5000.00, 'applied', 100032, '2026-11-12 11:40:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100033, 100033, 100033, 100033, 'Khuyến mãi khách thân thiết - đợt 33', 'UUDAI033', 5000.00, 'applied', 100033, '2026-11-13 11:40:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100034, 100034, 100034, 100034, 'Giảm giá mua mang đi - đợt 34', 'UUDAI034', 5000.00, 'applied', 100034, '2026-11-14 11:40:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100035, 100035, 100035, 100035, 'Ưu đãi cuối tuần - đợt 35', 'UUDAI035', 5000.00, 'applied', 100035, '2026-11-15 11:40:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100036, 100036, 100036, 100036, 'Ưu đãi trà trái cây - đợt 36', 'UUDAI036', 5000.00, 'applied', 100036, '2026-11-16 11:40:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100037, 100037, 100037, 100037, 'Giảm giá cà phê sáng - đợt 37', 'UUDAI037', 5000.00, 'applied', 100037, '2026-11-17 11:40:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100038, 100038, 100038, 100038, 'Khuyến mãi bánh và nước - đợt 38', 'UUDAI038', 5000.00, 'applied', 100038, '2026-11-18 11:40:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100039, 100039, 100039, 100039, 'Ưu đãi thanh toán tiền mặt - đợt 39', 'UUDAI039', 5000.00, 'applied', 100039, '2026-11-19 11:40:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100040, 100040, 100040, 100040, 'Ưu đãi buổi chiều - đợt 40', 'UUDAI040', 5000.00, 'applied', 100040, '2026-11-20 11:40:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100041, 100041, 100041, 100041, 'Giảm 5.000đ cho đồ uống - đợt 41', 'UUDAI041', 5000.00, 'applied', 100041, '2026-11-01 11:40:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100042, 100042, 100042, 100042, 'Ưu đãi giờ sáng - đợt 42', 'UUDAI042', 5000.00, 'applied', 100042, '2026-11-02 11:40:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100043, 100043, 100043, 100043, 'Khuyến mãi khách thân thiết - đợt 43', 'UUDAI043', 5000.00, 'applied', 100043, '2026-11-03 11:40:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100044, 100044, 100044, 100044, 'Giảm giá mua mang đi - đợt 44', 'UUDAI044', 5000.00, 'applied', 100044, '2026-11-04 11:40:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100045, 100045, 100045, 100045, 'Ưu đãi cuối tuần - đợt 45', 'UUDAI045', 5000.00, 'applied', 100045, '2026-11-05 11:40:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100046, 100046, 100046, 100046, 'Ưu đãi trà trái cây - đợt 46', 'UUDAI046', 5000.00, 'applied', 100046, '2026-11-06 11:40:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100047, 100047, 100047, 100047, 'Giảm giá cà phê sáng - đợt 47', 'UUDAI047', 5000.00, 'applied', 100047, '2026-11-07 11:40:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100048, 100048, 100048, 100048, 'Khuyến mãi bánh và nước - đợt 48', 'UUDAI048', 5000.00, 'applied', 100048, '2026-11-08 11:40:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100049, 100049, 100049, 100049, 'Ưu đãi thanh toán tiền mặt - đợt 49', 'UUDAI049', 5000.00, 'applied', 100049, '2026-11-09 11:40:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100050, 100050, 100050, 100050, 'Ưu đãi buổi chiều - đợt 50', 'UUDAI050', 5000.00, 'applied', 100050, '2026-11-10 11:40:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint UNSIGNED NOT NULL,
  `order_id` bigint UNSIGNED NOT NULL,
  `product_variant_id` bigint UNSIGNED DEFAULT NULL,
  `product_name` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `variant_name` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `quantity` int UNSIGNED NOT NULL DEFAULT '1',
  `unit_price` decimal(12,2) NOT NULL DEFAULT '0.00',
  `options_total` decimal(12,2) NOT NULL DEFAULT '0.00',
  `discount_amount` decimal(12,2) NOT NULL DEFAULT '0.00',
  `line_total` decimal(12,2) NOT NULL DEFAULT '0.00',
  `status` enum('pending','preparing','ready','served','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `note` text COLLATE utf8mb4_unicode_ci,
  `prepared_at` datetime DEFAULT NULL,
  `completed_at` datetime DEFAULT NULL,
  `stock_deducted_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_variant_id`, `product_name`, `variant_name`, `quantity`, `unit_price`, `options_total`, `discount_amount`, `line_total`, `status`, `note`, `prepared_at`, `completed_at`, `stock_deducted_at`, `created_at`, `updated_at`) VALUES
(100001, 100001, 100001, 'Cà phê sữa đá', 'Size M', 1, 40000.00, 0.00, 5000.00, 35000.00, 'served', NULL, NULL, '2026-11-01 12:00:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100002, 100002, 100002, 'Bạc xỉu', 'Size M', 1, 40000.00, 0.00, 5000.00, 35000.00, 'served', NULL, NULL, '2026-11-02 12:00:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100003, 100003, 100003, 'Americano', 'Size M', 1, 40000.00, 0.00, 5000.00, 35000.00, 'served', NULL, NULL, '2026-11-03 12:00:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100004, 100004, 100004, 'Latte', 'Size M', 1, 40000.00, 0.00, 5000.00, 35000.00, 'served', NULL, NULL, '2026-11-04 12:00:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100005, 100005, 100005, 'Cappuccino', 'Size M', 1, 40000.00, 0.00, 5000.00, 35000.00, 'served', NULL, NULL, '2026-11-05 12:00:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100006, 100006, 100006, 'Espresso', 'Size M', 1, 40000.00, 0.00, 5000.00, 35000.00, 'served', NULL, NULL, '2026-11-06 12:00:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100007, 100007, 100007, 'Trà đào', 'Size M', 1, 40000.00, 0.00, 5000.00, 35000.00, 'served', NULL, NULL, '2026-11-07 12:00:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100008, 100008, 100008, 'Trà vải', 'Size M', 1, 40000.00, 0.00, 5000.00, 35000.00, 'served', NULL, NULL, '2026-11-08 12:00:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100009, 100009, 100009, 'Trà chanh', 'Size M', 1, 40000.00, 0.00, 5000.00, 35000.00, 'served', NULL, NULL, '2026-11-09 12:00:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100010, 100010, 100010, 'Matcha latte', 'Size M', 1, 40000.00, 0.00, 5000.00, 35000.00, 'served', NULL, NULL, '2026-11-10 12:00:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100011, 100011, 100011, 'Ca cao nóng', 'Size M', 1, 40000.00, 0.00, 5000.00, 35000.00, 'served', NULL, NULL, '2026-11-11 12:00:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100012, 100012, 100012, 'Cold brew', 'Size M', 1, 40000.00, 0.00, 5000.00, 35000.00, 'served', NULL, NULL, '2026-11-12 12:00:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100013, 100013, 100013, 'Sữa tươi trân châu', 'Size M', 1, 40000.00, 0.00, 5000.00, 35000.00, 'served', NULL, NULL, '2026-11-13 12:00:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100014, 100014, 100014, 'Trà sữa truyền thống', 'Size M', 1, 40000.00, 0.00, 5000.00, 35000.00, 'served', NULL, NULL, '2026-11-14 12:00:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100015, 100015, 100015, 'Nước cam', 'Size M', 1, 40000.00, 0.00, 5000.00, 35000.00, 'served', NULL, NULL, '2026-11-15 12:00:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100016, 100016, 100001, 'Cà phê sữa đá', 'Size M', 1, 40000.00, 0.00, 5000.00, 35000.00, 'served', NULL, NULL, '2026-11-16 12:00:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100017, 100017, 100002, 'Bạc xỉu', 'Size M', 1, 40000.00, 0.00, 5000.00, 35000.00, 'served', NULL, NULL, '2026-11-17 12:00:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100018, 100018, 100003, 'Americano', 'Size M', 1, 40000.00, 0.00, 5000.00, 35000.00, 'served', NULL, NULL, '2026-11-18 12:00:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100019, 100019, 100004, 'Latte', 'Size M', 1, 40000.00, 0.00, 5000.00, 35000.00, 'served', NULL, NULL, '2026-11-19 12:00:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100020, 100020, 100005, 'Cappuccino', 'Size M', 1, 40000.00, 0.00, 5000.00, 35000.00, 'served', NULL, NULL, '2026-11-20 12:00:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100021, 100021, 100006, 'Espresso', 'Size M', 1, 40000.00, 0.00, 5000.00, 35000.00, 'served', NULL, NULL, '2026-11-01 12:00:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100022, 100022, 100007, 'Trà đào', 'Size M', 1, 40000.00, 0.00, 5000.00, 35000.00, 'served', NULL, NULL, '2026-11-02 12:00:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100023, 100023, 100008, 'Trà vải', 'Size M', 1, 40000.00, 0.00, 5000.00, 35000.00, 'served', NULL, NULL, '2026-11-03 12:00:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100024, 100024, 100009, 'Trà chanh', 'Size M', 1, 40000.00, 0.00, 5000.00, 35000.00, 'served', NULL, NULL, '2026-11-04 12:00:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100025, 100025, 100010, 'Matcha latte', 'Size M', 1, 40000.00, 0.00, 5000.00, 35000.00, 'served', NULL, NULL, '2026-11-05 12:00:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100026, 100026, 100011, 'Ca cao nóng', 'Size M', 1, 40000.00, 0.00, 5000.00, 35000.00, 'served', NULL, NULL, '2026-11-06 12:00:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100027, 100027, 100012, 'Cold brew', 'Size M', 1, 40000.00, 0.00, 5000.00, 35000.00, 'served', NULL, NULL, '2026-11-07 12:00:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100028, 100028, 100013, 'Sữa tươi trân châu', 'Size M', 1, 40000.00, 0.00, 5000.00, 35000.00, 'served', NULL, NULL, '2026-11-08 12:00:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100029, 100029, 100014, 'Trà sữa truyền thống', 'Size M', 1, 40000.00, 0.00, 5000.00, 35000.00, 'served', NULL, NULL, '2026-11-09 12:00:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100030, 100030, 100015, 'Nước cam', 'Size M', 1, 40000.00, 0.00, 5000.00, 35000.00, 'served', NULL, NULL, '2026-11-10 12:00:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100031, 100031, 100001, 'Cà phê sữa đá', 'Size M', 1, 40000.00, 0.00, 5000.00, 35000.00, 'served', NULL, NULL, '2026-11-11 12:00:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100032, 100032, 100002, 'Bạc xỉu', 'Size M', 1, 40000.00, 0.00, 5000.00, 35000.00, 'served', NULL, NULL, '2026-11-12 12:00:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100033, 100033, 100003, 'Americano', 'Size M', 1, 40000.00, 0.00, 5000.00, 35000.00, 'served', NULL, NULL, '2026-11-13 12:00:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100034, 100034, 100004, 'Latte', 'Size M', 1, 40000.00, 0.00, 5000.00, 35000.00, 'served', NULL, NULL, '2026-11-14 12:00:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100035, 100035, 100005, 'Cappuccino', 'Size M', 1, 40000.00, 0.00, 5000.00, 35000.00, 'served', NULL, NULL, '2026-11-15 12:00:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100036, 100036, 100006, 'Espresso', 'Size M', 1, 40000.00, 0.00, 5000.00, 35000.00, 'served', NULL, NULL, '2026-11-16 12:00:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100037, 100037, 100007, 'Trà đào', 'Size M', 1, 40000.00, 0.00, 5000.00, 35000.00, 'served', NULL, NULL, '2026-11-17 12:00:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100038, 100038, 100008, 'Trà vải', 'Size M', 1, 40000.00, 0.00, 5000.00, 35000.00, 'served', NULL, NULL, '2026-11-18 12:00:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100039, 100039, 100009, 'Trà chanh', 'Size M', 1, 40000.00, 0.00, 5000.00, 35000.00, 'served', NULL, NULL, '2026-11-19 12:00:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100040, 100040, 100010, 'Matcha latte', 'Size M', 1, 40000.00, 0.00, 5000.00, 35000.00, 'served', NULL, NULL, '2026-11-20 12:00:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100041, 100041, 100011, 'Ca cao nóng', 'Size M', 1, 40000.00, 0.00, 5000.00, 35000.00, 'served', NULL, NULL, '2026-11-01 12:00:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100042, 100042, 100012, 'Cold brew', 'Size M', 1, 40000.00, 0.00, 5000.00, 35000.00, 'served', NULL, NULL, '2026-11-02 12:00:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100043, 100043, 100013, 'Sữa tươi trân châu', 'Size M', 1, 40000.00, 0.00, 5000.00, 35000.00, 'served', NULL, NULL, '2026-11-03 12:00:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100044, 100044, 100014, 'Trà sữa truyền thống', 'Size M', 1, 40000.00, 0.00, 5000.00, 35000.00, 'served', NULL, NULL, '2026-11-04 12:00:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100045, 100045, 100015, 'Nước cam', 'Size M', 1, 40000.00, 0.00, 5000.00, 35000.00, 'served', NULL, NULL, '2026-11-05 12:00:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100046, 100046, 100001, 'Cà phê sữa đá', 'Size M', 1, 40000.00, 0.00, 5000.00, 35000.00, 'served', NULL, NULL, '2026-11-06 12:00:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100047, 100047, 100002, 'Bạc xỉu', 'Size M', 1, 40000.00, 0.00, 5000.00, 35000.00, 'served', NULL, NULL, '2026-11-07 12:00:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100048, 100048, 100003, 'Americano', 'Size M', 1, 40000.00, 0.00, 5000.00, 35000.00, 'served', NULL, NULL, '2026-11-08 12:00:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100049, 100049, 100004, 'Latte', 'Size M', 1, 40000.00, 0.00, 5000.00, 35000.00, 'served', NULL, NULL, '2026-11-09 12:00:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100050, 100050, 100005, 'Cappuccino', 'Size M', 1, 40000.00, 0.00, 5000.00, 35000.00, 'served', NULL, NULL, '2026-11-10 12:00:00', NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100051, 10302670, 100001, 'Cà phê sữa đá', 'Size M', 1, 35000.00, 0.00, 0.00, 35000.00, 'pending', NULL, NULL, NULL, NULL, '2026-11-22 06:23:52', '2026-11-22 06:23:52'),
(100052, 10302671, 100002, 'Bạc xỉu', 'Size M', 1, 39000.00, 0.00, 0.00, 39000.00, 'pending', NULL, NULL, NULL, NULL, '2026-12-27 05:42:20', '2026-12-27 05:42:20'),
(100053, 10302671, 100002, 'Bạc xỉu', 'Size M', 1, 39000.00, 0.00, 0.00, 39000.00, 'pending', NULL, NULL, NULL, NULL, '2026-12-27 05:42:20', '2026-12-27 05:42:20'),
(100054, 10302672, 100003, 'Americano', 'Size M', 1, 39000.00, 0.00, 0.00, 39000.00, 'pending', NULL, NULL, NULL, NULL, '2026-12-27 05:42:57', '2026-12-27 05:42:57'),
(100055, 10302673, 100002, 'Bạc xỉu', 'Size M', 1, 39000.00, 0.00, 0.00, 39000.00, 'served', NULL, '2026-12-27 12:53:22', '2026-12-27 12:53:26', NULL, '2026-12-27 05:43:17', '2026-12-27 05:55:14'),
(100056, 10302674, 100002, 'Bạc xỉu', 'Size M', 1, 39000.00, 0.00, 0.00, 39000.00, 'pending', NULL, NULL, NULL, NULL, '2026-12-27 05:54:54', '2026-12-27 05:54:54');

-- --------------------------------------------------------

--
-- Table structure for table `order_item_options`
--

CREATE TABLE `order_item_options` (
  `id` bigint UNSIGNED NOT NULL,
  `order_item_id` bigint UNSIGNED NOT NULL,
  `option_value_id` bigint UNSIGNED DEFAULT NULL,
  `option_group_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `option_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `extra_price` decimal(12,2) NOT NULL DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_item_options`
--

INSERT INTO `order_item_options` (`id`, `order_item_id`, `option_value_id`, `option_group_name`, `option_name`, `extra_price`, `created_at`, `updated_at`) VALUES
(100001, 100001, NULL, 'Kích cỡ - 01', 'Size M', 0.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100002, 100002, 100002, 'Mức đường - 02', 'Ít đường', 0.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100003, 100003, 100003, 'Mức đá - 03', 'Ít đá', 0.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100004, 100004, 100004, 'Loại sữa - 04', 'Sữa tươi', 0.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100005, 100005, 100005, 'Thêm topping - 05', 'Trân châu đen', 0.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100006, 100006, 100006, 'Nhiệt độ - 06', 'Dùng lạnh', 0.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100007, 100007, 100007, 'Loại hạt cà phê - 07', 'Arabica', 0.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100008, 100008, 100008, 'Độ đậm cà phê - 08', 'Đậm vừa', 0.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100009, 100009, 100009, 'Loại trà - 09', 'Trà lài', 0.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100010, 100010, 100010, 'Thêm kem - 10', 'Kem cheese', 0.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100011, 100011, NULL, 'Kích cỡ - 11', 'Size M', 0.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100012, 100012, 100002, 'Mức đường - 12', 'Ít đường', 0.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100013, 100013, 100003, 'Mức đá - 13', 'Ít đá', 0.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100014, 100014, 100004, 'Loại sữa - 14', 'Sữa tươi', 0.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100015, 100015, 100005, 'Thêm topping - 15', 'Trân châu đen', 0.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100016, 100016, 100006, 'Nhiệt độ - 16', 'Dùng lạnh', 0.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100017, 100017, 100007, 'Loại hạt cà phê - 17', 'Arabica', 0.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100018, 100018, 100008, 'Độ đậm cà phê - 18', 'Đậm vừa', 0.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100019, 100019, 100009, 'Loại trà - 19', 'Trà lài', 0.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100020, 100020, 100010, 'Thêm kem - 20', 'Kem cheese', 0.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100021, 100021, NULL, 'Kích cỡ - 21', 'Size M', 0.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100022, 100022, 100002, 'Mức đường - 22', 'Ít đường', 0.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100023, 100023, 100003, 'Mức đá - 23', 'Ít đá', 0.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100024, 100024, 100004, 'Loại sữa - 24', 'Sữa tươi', 0.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100025, 100025, 100005, 'Thêm topping - 25', 'Trân châu đen', 0.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100026, 100026, 100006, 'Nhiệt độ - 26', 'Dùng lạnh', 0.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100027, 100027, 100007, 'Loại hạt cà phê - 27', 'Arabica', 0.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100028, 100028, 100008, 'Độ đậm cà phê - 28', 'Đậm vừa', 0.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100029, 100029, 100009, 'Loại trà - 29', 'Trà lài', 0.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100030, 100030, 100010, 'Thêm kem - 30', 'Kem cheese', 0.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100031, 100031, NULL, 'Kích cỡ - 31', 'Size M', 0.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100032, 100032, 100002, 'Mức đường - 32', 'Ít đường', 0.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100033, 100033, 100003, 'Mức đá - 33', 'Ít đá', 0.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100034, 100034, 100004, 'Loại sữa - 34', 'Sữa tươi', 0.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100035, 100035, 100005, 'Thêm topping - 35', 'Trân châu đen', 0.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100036, 100036, 100006, 'Nhiệt độ - 36', 'Dùng lạnh', 0.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100037, 100037, 100007, 'Loại hạt cà phê - 37', 'Arabica', 0.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100038, 100038, 100008, 'Độ đậm cà phê - 38', 'Đậm vừa', 0.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100039, 100039, 100009, 'Loại trà - 39', 'Trà lài', 0.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100040, 100040, 100010, 'Thêm kem - 40', 'Kem cheese', 0.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100041, 100041, NULL, 'Kích cỡ - 41', 'Size M', 0.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100042, 100042, 100002, 'Mức đường - 42', 'Ít đường', 0.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100043, 100043, 100003, 'Mức đá - 43', 'Ít đá', 0.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100044, 100044, 100004, 'Loại sữa - 44', 'Sữa tươi', 0.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100045, 100045, 100005, 'Thêm topping - 45', 'Trân châu đen', 0.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100046, 100046, 100006, 'Nhiệt độ - 46', 'Dùng lạnh', 0.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100047, 100047, 100007, 'Loại hạt cà phê - 47', 'Arabica', 0.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100048, 100048, 100008, 'Độ đậm cà phê - 48', 'Đậm vừa', 0.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100049, 100049, 100009, 'Loại trà - 49', 'Trà lài', 0.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100050, 100050, 100010, 'Thêm kem - 50', 'Kem cheese', 0.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100051, 100051, NULL, 'Kích cỡ - 01', 'Size M', 0.00, '2026-11-22 06:23:52', '2026-11-22 06:23:52'),
(100052, 100051, 100006, 'Nhiệt độ - 16', 'Dùng lạnh', 0.00, '2026-11-22 06:23:52', '2026-11-22 06:23:52'),
(100053, 100052, 100002, 'Mức đường - 02', 'Ít đường', 0.00, '2026-12-27 05:42:20', '2026-12-27 05:42:20'),
(100054, 100053, 100002, 'Mức đường - 32', 'Ít đường', 0.00, '2026-12-27 05:42:20', '2026-12-27 05:42:20'),
(100055, 100055, 100002, 'Mức đường - 02', 'Ít đường', 0.00, '2026-12-27 05:43:17', '2026-12-27 05:43:17'),
(100056, 100055, 100007, 'Loại hạt cà phê - 47', 'Arabica', 0.00, '2026-12-27 05:43:17', '2026-12-27 05:43:17'),
(100057, 100056, 100002, 'Mức đường - 02', 'Ít đường', 0.00, '2026-12-27 05:54:54', '2026-12-27 05:54:54'),
(100058, 100056, 100007, 'Loại hạt cà phê - 17', 'Arabica', 0.00, '2026-12-27 05:54:54', '2026-12-27 05:54:54');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` bigint UNSIGNED NOT NULL,
  `order_id` bigint UNSIGNED NOT NULL,
  `payment_code` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `method` enum('cash','vietqr') COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('pending','completed','failed','cancelled','refunded') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `amount` decimal(12,2) NOT NULL,
  `cash_received` decimal(12,2) DEFAULT NULL,
  `change_amount` decimal(12,2) DEFAULT NULL,
  `provider` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `provider_transaction_id` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `qr_content` text COLLATE utf8mb4_unicode_ci,
  `paid_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `order_id`, `payment_code`, `method`, `status`, `amount`, `cash_received`, `change_amount`, `provider`, `provider_transaction_id`, `qr_content`, `paid_at`, `created_at`, `updated_at`) VALUES
(100001, 100001, 'TT-0001', 'cash', 'completed', 35000.00, 40000.00, 5000.00, NULL, NULL, NULL, '2026-11-01 12:00:00', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100002, 100002, 'TT-0002', 'cash', 'completed', 35000.00, 40000.00, 5000.00, NULL, NULL, NULL, '2026-11-02 12:00:00', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100003, 100003, 'TT-0003', 'cash', 'completed', 35000.00, 40000.00, 5000.00, NULL, NULL, NULL, '2026-11-03 12:00:00', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100004, 100004, 'TT-0004', 'cash', 'completed', 35000.00, 40000.00, 5000.00, NULL, NULL, NULL, '2026-11-04 12:00:00', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100005, 100005, 'TT-0005', 'cash', 'completed', 35000.00, 40000.00, 5000.00, NULL, NULL, NULL, '2026-11-05 12:00:00', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100006, 100006, 'TT-0006', 'cash', 'completed', 35000.00, 40000.00, 5000.00, NULL, NULL, NULL, '2026-11-06 12:00:00', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100007, 100007, 'TT-0007', 'cash', 'completed', 35000.00, 40000.00, 5000.00, NULL, NULL, NULL, '2026-11-07 12:00:00', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100008, 100008, 'TT-0008', 'cash', 'completed', 35000.00, 40000.00, 5000.00, NULL, NULL, NULL, '2026-11-08 12:00:00', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100009, 100009, 'TT-0009', 'cash', 'completed', 35000.00, 40000.00, 5000.00, NULL, NULL, NULL, '2026-11-09 12:00:00', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100010, 100010, 'TT-0010', 'cash', 'completed', 35000.00, 40000.00, 5000.00, NULL, NULL, NULL, '2026-11-10 12:00:00', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100011, 100011, 'TT-0011', 'cash', 'completed', 35000.00, 40000.00, 5000.00, NULL, NULL, NULL, '2026-11-11 12:00:00', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100012, 100012, 'TT-0012', 'cash', 'completed', 35000.00, 40000.00, 5000.00, NULL, NULL, NULL, '2026-11-12 12:00:00', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100013, 100013, 'TT-0013', 'cash', 'completed', 35000.00, 40000.00, 5000.00, NULL, NULL, NULL, '2026-11-13 12:00:00', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100014, 100014, 'TT-0014', 'cash', 'completed', 35000.00, 40000.00, 5000.00, NULL, NULL, NULL, '2026-11-14 12:00:00', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100015, 100015, 'TT-0015', 'cash', 'completed', 35000.00, 40000.00, 5000.00, NULL, NULL, NULL, '2026-11-15 12:00:00', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100016, 100016, 'TT-0016', 'cash', 'completed', 35000.00, 40000.00, 5000.00, NULL, NULL, NULL, '2026-11-16 12:00:00', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100017, 100017, 'TT-0017', 'cash', 'completed', 35000.00, 40000.00, 5000.00, NULL, NULL, NULL, '2026-11-17 12:00:00', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100018, 100018, 'TT-0018', 'cash', 'completed', 35000.00, 40000.00, 5000.00, NULL, NULL, NULL, '2026-11-18 12:00:00', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100019, 100019, 'TT-0019', 'cash', 'completed', 35000.00, 40000.00, 5000.00, NULL, NULL, NULL, '2026-11-19 12:00:00', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100020, 100020, 'TT-0020', 'cash', 'completed', 35000.00, 40000.00, 5000.00, NULL, NULL, NULL, '2026-11-20 12:00:00', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100021, 100021, 'TT-0021', 'cash', 'completed', 35000.00, 40000.00, 5000.00, NULL, NULL, NULL, '2026-11-01 12:00:00', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100022, 100022, 'TT-0022', 'cash', 'completed', 35000.00, 40000.00, 5000.00, NULL, NULL, NULL, '2026-11-02 12:00:00', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100023, 100023, 'TT-0023', 'cash', 'completed', 35000.00, 40000.00, 5000.00, NULL, NULL, NULL, '2026-11-03 12:00:00', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100024, 100024, 'TT-0024', 'cash', 'completed', 35000.00, 40000.00, 5000.00, NULL, NULL, NULL, '2026-11-04 12:00:00', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100025, 100025, 'TT-0025', 'cash', 'completed', 35000.00, 40000.00, 5000.00, NULL, NULL, NULL, '2026-11-05 12:00:00', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100026, 100026, 'TT-0026', 'cash', 'completed', 35000.00, 40000.00, 5000.00, NULL, NULL, NULL, '2026-11-06 12:00:00', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100027, 100027, 'TT-0027', 'cash', 'completed', 35000.00, 40000.00, 5000.00, NULL, NULL, NULL, '2026-11-07 12:00:00', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100028, 100028, 'TT-0028', 'cash', 'completed', 35000.00, 40000.00, 5000.00, NULL, NULL, NULL, '2026-11-08 12:00:00', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100029, 100029, 'TT-0029', 'cash', 'completed', 35000.00, 40000.00, 5000.00, NULL, NULL, NULL, '2026-11-09 12:00:00', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100030, 100030, 'TT-0030', 'cash', 'completed', 35000.00, 40000.00, 5000.00, NULL, NULL, NULL, '2026-11-10 12:00:00', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100031, 100031, 'TT-0031', 'cash', 'completed', 35000.00, 40000.00, 5000.00, NULL, NULL, NULL, '2026-11-11 12:00:00', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100032, 100032, 'TT-0032', 'cash', 'completed', 35000.00, 40000.00, 5000.00, NULL, NULL, NULL, '2026-11-12 12:00:00', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100033, 100033, 'TT-0033', 'cash', 'completed', 35000.00, 40000.00, 5000.00, NULL, NULL, NULL, '2026-11-13 12:00:00', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100034, 100034, 'TT-0034', 'cash', 'completed', 35000.00, 40000.00, 5000.00, NULL, NULL, NULL, '2026-11-14 12:00:00', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100035, 100035, 'TT-0035', 'cash', 'completed', 35000.00, 40000.00, 5000.00, NULL, NULL, NULL, '2026-11-15 12:00:00', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100036, 100036, 'TT-0036', 'cash', 'completed', 35000.00, 40000.00, 5000.00, NULL, NULL, NULL, '2026-11-16 12:00:00', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100037, 100037, 'TT-0037', 'cash', 'completed', 35000.00, 40000.00, 5000.00, NULL, NULL, NULL, '2026-11-17 12:00:00', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100038, 100038, 'TT-0038', 'cash', 'completed', 35000.00, 40000.00, 5000.00, NULL, NULL, NULL, '2026-11-18 12:00:00', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100039, 100039, 'TT-0039', 'cash', 'completed', 35000.00, 40000.00, 5000.00, NULL, NULL, NULL, '2026-11-19 12:00:00', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100040, 100040, 'TT-0040', 'cash', 'completed', 35000.00, 40000.00, 5000.00, NULL, NULL, NULL, '2026-11-20 12:00:00', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100041, 100041, 'TT-0041', 'cash', 'completed', 35000.00, 40000.00, 5000.00, NULL, NULL, NULL, '2026-11-01 12:00:00', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100042, 100042, 'TT-0042', 'cash', 'completed', 35000.00, 40000.00, 5000.00, NULL, NULL, NULL, '2026-11-02 12:00:00', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100043, 100043, 'TT-0043', 'cash', 'completed', 35000.00, 40000.00, 5000.00, NULL, NULL, NULL, '2026-11-03 12:00:00', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100044, 100044, 'TT-0044', 'cash', 'completed', 35000.00, 40000.00, 5000.00, NULL, NULL, NULL, '2026-11-04 12:00:00', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100045, 100045, 'TT-0045', 'cash', 'completed', 35000.00, 40000.00, 5000.00, NULL, NULL, NULL, '2026-11-05 12:00:00', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100046, 100046, 'TT-0046', 'cash', 'completed', 35000.00, 40000.00, 5000.00, NULL, NULL, NULL, '2026-11-06 12:00:00', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100047, 100047, 'TT-0047', 'cash', 'completed', 35000.00, 40000.00, 5000.00, NULL, NULL, NULL, '2026-11-07 12:00:00', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100048, 100048, 'TT-0048', 'cash', 'completed', 35000.00, 40000.00, 5000.00, NULL, NULL, NULL, '2026-11-08 12:00:00', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100049, 100049, 'TT-0049', 'cash', 'completed', 35000.00, 40000.00, 5000.00, NULL, NULL, NULL, '2026-11-09 12:00:00', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100050, 100050, 'TT-0050', 'cash', 'completed', 35000.00, 40000.00, 5000.00, NULL, NULL, NULL, '2026-11-10 12:00:00', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(9735212, 10302673, 'PAY-HUTZMBOJVVF8MXVQ', 'cash', 'completed', 39000.00, 39000.00, 0.00, NULL, NULL, NULL, '2026-12-27 12:52:35', '2026-12-27 05:52:35', '2026-12-27 05:52:35');

-- --------------------------------------------------------

--
-- Table structure for table `payment_events`
--

CREATE TABLE `payment_events` (
  `id` bigint UNSIGNED NOT NULL,
  `payment_id` bigint UNSIGNED DEFAULT NULL,
  `provider` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `event_id` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `event_type` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payload` json NOT NULL,
  `is_verified` tinyint(1) NOT NULL DEFAULT '0',
  `processed_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payment_events`
--

INSERT INTO `payment_events` (`id`, `payment_id`, `provider`, `event_id`, `event_type`, `payload`, `is_verified`, `processed_at`, `created_at`) VALUES
(100001, 100001, 'local-payment-test', 'EVT-MAU-0001', 'payment.completed', '{\"source\": \"local_test\", \"verified\": false}', 0, NULL, '2026-11-21 02:00:00'),
(100002, 100002, 'local-payment-test', 'EVT-MAU-0002', 'payment.completed', '{\"source\": \"local_test\", \"verified\": false}', 0, NULL, '2026-11-21 02:00:00'),
(100003, 100003, 'local-payment-test', 'EVT-MAU-0003', 'payment.completed', '{\"source\": \"local_test\", \"verified\": false}', 0, NULL, '2026-11-21 02:00:00'),
(100004, 100004, 'local-payment-test', 'EVT-MAU-0004', 'payment.completed', '{\"source\": \"local_test\", \"verified\": false}', 0, NULL, '2026-11-21 02:00:00'),
(100005, 100005, 'local-payment-test', 'EVT-MAU-0005', 'payment.completed', '{\"source\": \"local_test\", \"verified\": false}', 0, NULL, '2026-11-21 02:00:00'),
(100006, 100006, 'local-payment-test', 'EVT-MAU-0006', 'payment.completed', '{\"source\": \"local_test\", \"verified\": false}', 0, NULL, '2026-11-21 02:00:00'),
(100007, 100007, 'local-payment-test', 'EVT-MAU-0007', 'payment.completed', '{\"source\": \"local_test\", \"verified\": false}', 0, NULL, '2026-11-21 02:00:00'),
(100008, 100008, 'local-payment-test', 'EVT-MAU-0008', 'payment.completed', '{\"source\": \"local_test\", \"verified\": false}', 0, NULL, '2026-11-21 02:00:00'),
(100009, 100009, 'local-payment-test', 'EVT-MAU-0009', 'payment.completed', '{\"source\": \"local_test\", \"verified\": false}', 0, NULL, '2026-11-21 02:00:00'),
(100010, 100010, 'local-payment-test', 'EVT-MAU-0010', 'payment.completed', '{\"source\": \"local_test\", \"verified\": false}', 0, NULL, '2026-11-21 02:00:00'),
(100011, 100011, 'local-payment-test', 'EVT-MAU-0011', 'payment.completed', '{\"source\": \"local_test\", \"verified\": false}', 0, NULL, '2026-11-21 02:00:00'),
(100012, 100012, 'local-payment-test', 'EVT-MAU-0012', 'payment.completed', '{\"source\": \"local_test\", \"verified\": false}', 0, NULL, '2026-11-21 02:00:00'),
(100013, 100013, 'local-payment-test', 'EVT-MAU-0013', 'payment.completed', '{\"source\": \"local_test\", \"verified\": false}', 0, NULL, '2026-11-21 02:00:00'),
(100014, 100014, 'local-payment-test', 'EVT-MAU-0014', 'payment.completed', '{\"source\": \"local_test\", \"verified\": false}', 0, NULL, '2026-11-21 02:00:00'),
(100015, 100015, 'local-payment-test', 'EVT-MAU-0015', 'payment.completed', '{\"source\": \"local_test\", \"verified\": false}', 0, NULL, '2026-11-21 02:00:00'),
(100016, 100016, 'local-payment-test', 'EVT-MAU-0016', 'payment.completed', '{\"source\": \"local_test\", \"verified\": false}', 0, NULL, '2026-11-21 02:00:00'),
(100017, 100017, 'local-payment-test', 'EVT-MAU-0017', 'payment.completed', '{\"source\": \"local_test\", \"verified\": false}', 0, NULL, '2026-11-21 02:00:00'),
(100018, 100018, 'local-payment-test', 'EVT-MAU-0018', 'payment.completed', '{\"source\": \"local_test\", \"verified\": false}', 0, NULL, '2026-11-21 02:00:00'),
(100019, 100019, 'local-payment-test', 'EVT-MAU-0019', 'payment.completed', '{\"source\": \"local_test\", \"verified\": false}', 0, NULL, '2026-11-21 02:00:00'),
(100020, 100020, 'local-payment-test', 'EVT-MAU-0020', 'payment.completed', '{\"source\": \"local_test\", \"verified\": false}', 0, NULL, '2026-11-21 02:00:00'),
(100021, 100021, 'local-payment-test', 'EVT-MAU-0021', 'payment.completed', '{\"source\": \"local_test\", \"verified\": false}', 0, NULL, '2026-11-21 02:00:00'),
(100022, 100022, 'local-payment-test', 'EVT-MAU-0022', 'payment.completed', '{\"source\": \"local_test\", \"verified\": false}', 0, NULL, '2026-11-21 02:00:00'),
(100023, 100023, 'local-payment-test', 'EVT-MAU-0023', 'payment.completed', '{\"source\": \"local_test\", \"verified\": false}', 0, NULL, '2026-11-21 02:00:00'),
(100024, 100024, 'local-payment-test', 'EVT-MAU-0024', 'payment.completed', '{\"source\": \"local_test\", \"verified\": false}', 0, NULL, '2026-11-21 02:00:00'),
(100025, 100025, 'local-payment-test', 'EVT-MAU-0025', 'payment.completed', '{\"source\": \"local_test\", \"verified\": false}', 0, NULL, '2026-11-21 02:00:00'),
(100026, 100026, 'local-payment-test', 'EVT-MAU-0026', 'payment.completed', '{\"source\": \"local_test\", \"verified\": false}', 0, NULL, '2026-11-21 02:00:00'),
(100027, 100027, 'local-payment-test', 'EVT-MAU-0027', 'payment.completed', '{\"source\": \"local_test\", \"verified\": false}', 0, NULL, '2026-11-21 02:00:00'),
(100028, 100028, 'local-payment-test', 'EVT-MAU-0028', 'payment.completed', '{\"source\": \"local_test\", \"verified\": false}', 0, NULL, '2026-11-21 02:00:00'),
(100029, 100029, 'local-payment-test', 'EVT-MAU-0029', 'payment.completed', '{\"source\": \"local_test\", \"verified\": false}', 0, NULL, '2026-11-21 02:00:00'),
(100030, 100030, 'local-payment-test', 'EVT-MAU-0030', 'payment.completed', '{\"source\": \"local_test\", \"verified\": false}', 0, NULL, '2026-11-21 02:00:00'),
(100031, 100031, 'local-payment-test', 'EVT-MAU-0031', 'payment.completed', '{\"source\": \"local_test\", \"verified\": false}', 0, NULL, '2026-11-21 02:00:00'),
(100032, 100032, 'local-payment-test', 'EVT-MAU-0032', 'payment.completed', '{\"source\": \"local_test\", \"verified\": false}', 0, NULL, '2026-11-21 02:00:00'),
(100033, 100033, 'local-payment-test', 'EVT-MAU-0033', 'payment.completed', '{\"source\": \"local_test\", \"verified\": false}', 0, NULL, '2026-11-21 02:00:00'),
(100034, 100034, 'local-payment-test', 'EVT-MAU-0034', 'payment.completed', '{\"source\": \"local_test\", \"verified\": false}', 0, NULL, '2026-11-21 02:00:00'),
(100035, 100035, 'local-payment-test', 'EVT-MAU-0035', 'payment.completed', '{\"source\": \"local_test\", \"verified\": false}', 0, NULL, '2026-11-21 02:00:00'),
(100036, 100036, 'local-payment-test', 'EVT-MAU-0036', 'payment.completed', '{\"source\": \"local_test\", \"verified\": false}', 0, NULL, '2026-11-21 02:00:00'),
(100037, 100037, 'local-payment-test', 'EVT-MAU-0037', 'payment.completed', '{\"source\": \"local_test\", \"verified\": false}', 0, NULL, '2026-11-21 02:00:00'),
(100038, 100038, 'local-payment-test', 'EVT-MAU-0038', 'payment.completed', '{\"source\": \"local_test\", \"verified\": false}', 0, NULL, '2026-11-21 02:00:00'),
(100039, 100039, 'local-payment-test', 'EVT-MAU-0039', 'payment.completed', '{\"source\": \"local_test\", \"verified\": false}', 0, NULL, '2026-11-21 02:00:00'),
(100040, 100040, 'local-payment-test', 'EVT-MAU-0040', 'payment.completed', '{\"source\": \"local_test\", \"verified\": false}', 0, NULL, '2026-11-21 02:00:00'),
(100041, 100041, 'local-payment-test', 'EVT-MAU-0041', 'payment.completed', '{\"source\": \"local_test\", \"verified\": false}', 0, NULL, '2026-11-21 02:00:00'),
(100042, 100042, 'local-payment-test', 'EVT-MAU-0042', 'payment.completed', '{\"source\": \"local_test\", \"verified\": false}', 0, NULL, '2026-11-21 02:00:00'),
(100043, 100043, 'local-payment-test', 'EVT-MAU-0043', 'payment.completed', '{\"source\": \"local_test\", \"verified\": false}', 0, NULL, '2026-11-21 02:00:00'),
(100044, 100044, 'local-payment-test', 'EVT-MAU-0044', 'payment.completed', '{\"source\": \"local_test\", \"verified\": false}', 0, NULL, '2026-11-21 02:00:00'),
(100045, 100045, 'local-payment-test', 'EVT-MAU-0045', 'payment.completed', '{\"source\": \"local_test\", \"verified\": false}', 0, NULL, '2026-11-21 02:00:00'),
(100046, 100046, 'local-payment-test', 'EVT-MAU-0046', 'payment.completed', '{\"source\": \"local_test\", \"verified\": false}', 0, NULL, '2026-11-21 02:00:00'),
(100047, 100047, 'local-payment-test', 'EVT-MAU-0047', 'payment.completed', '{\"source\": \"local_test\", \"verified\": false}', 0, NULL, '2026-11-21 02:00:00'),
(100048, 100048, 'local-payment-test', 'EVT-MAU-0048', 'payment.completed', '{\"source\": \"local_test\", \"verified\": false}', 0, NULL, '2026-11-21 02:00:00'),
(100049, 100049, 'local-payment-test', 'EVT-MAU-0049', 'payment.completed', '{\"source\": \"local_test\", \"verified\": false}', 0, NULL, '2026-11-21 02:00:00'),
(100050, 100050, 'local-payment-test', 'EVT-MAU-0050', 'payment.completed', '{\"source\": \"local_test\", \"verified\": false}', 0, NULL, '2026-11-21 02:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `payrolls`
--

CREATE TABLE `payrolls` (
  `id` bigint UNSIGNED NOT NULL,
  `period_start` date NOT NULL,
  `period_end` date NOT NULL,
  `status` enum('draft','approved','paid') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `total_amount` decimal(14,2) NOT NULL DEFAULT '0.00',
  `approved_by` bigint UNSIGNED DEFAULT NULL,
  `approved_at` datetime DEFAULT NULL,
  `paid_at` datetime DEFAULT NULL,
  `note` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payrolls`
--


-- --------------------------------------------------------

--
-- Table structure for table `payroll_attendance`
--

CREATE TABLE `payroll_attendance` (
  `payroll_item_id` bigint UNSIGNED NOT NULL,
  `attendance_id` bigint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payroll_items`
--

CREATE TABLE `payroll_items` (
  `id` bigint UNSIGNED NOT NULL,
  `payroll_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `working_minutes` int UNSIGNED DEFAULT NULL,
  `hourly_rate` decimal(12,2) DEFAULT NULL,
  `base_salary` decimal(14,2) DEFAULT NULL,
  `overtime_minutes` int UNSIGNED NOT NULL DEFAULT '0',
  `overtime_rate` decimal(12,2) DEFAULT NULL,
  `overtime_salary` decimal(14,2) DEFAULT NULL,
  `split_shift_days` int UNSIGNED NOT NULL DEFAULT '0',
  `split_shift_allowance` decimal(14,2) NOT NULL DEFAULT '0.00',
  `bonus` decimal(14,2) NOT NULL DEFAULT '0.00',
  `deduction` decimal(14,2) NOT NULL DEFAULT '0.00',
  `total_salary` decimal(14,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payroll_items`
--


-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint UNSIGNED NOT NULL,
  `category_id` bigint UNSIGNED NOT NULL,
  `name` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `base_price` decimal(12,2) NOT NULL DEFAULT '0.00',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_available` tinyint(1) NOT NULL DEFAULT '1',
  `stop_reason` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `name`, `description`, `image`, `base_price`, `is_active`, `created_at`, `updated_at`, `is_available`, `stop_reason`) VALUES
(100001, 100001, 'Cà phê sữa đá', 'Cà phê sữa đá pha chế tại quầy', NULL, 35000.00, 1, '2026-11-21 02:00:00', '2026-12-28 06:56:47', 1, NULL),
(100002, 100001, 'Bạc xỉu', 'Bạc xỉu pha chế tại quầy', NULL, 39000.00, 1, '2026-11-21 02:00:00', '2026-12-28 06:51:03', 0, NULL),
(100003, 100002, 'Americano', 'Americano pha chế tại quầy', NULL, 39000.00, 1, '2026-11-21 02:00:00', '2026-12-28 06:51:24', 1, NULL),
(100004, 100002, 'Latte', 'Latte pha chế tại quầy', NULL, 49000.00, 1, '2026-11-21 02:00:00', '2026-11-21 19:27:49', 1, NULL),
(100005, 100002, 'Cappuccino', 'Cappuccino pha chế tại quầy', NULL, 49000.00, 1, '2026-11-21 02:00:00', '2026-11-21 19:27:49', 1, NULL),
(100006, 100002, 'Espresso', 'Espresso pha chế tại quầy', NULL, 35000.00, 1, '2026-11-21 02:00:00', '2026-11-21 19:27:49', 1, NULL),
(100007, 100003, 'Trà đào', 'Trà đào pha chế tại quầy', NULL, 45000.00, 1, '2026-11-21 02:00:00', '2026-11-21 19:27:49', 1, NULL),
(100008, 100003, 'Trà vải', 'Trà vải pha chế tại quầy', NULL, 45000.00, 1, '2026-11-21 02:00:00', '2026-11-21 19:27:49', 1, NULL),
(100009, 100003, 'Trà chanh', 'Trà chanh pha chế tại quầy', NULL, 29000.00, 1, '2026-11-21 02:00:00', '2026-11-21 19:27:49', 1, NULL),
(100010, 100005, 'Matcha latte', 'Matcha latte pha chế tại quầy', NULL, 55000.00, 1, '2026-11-21 02:00:00', '2026-11-21 19:27:49', 1, NULL),
(100011, 100012, 'Ca cao nóng', 'Ca cao nóng pha chế tại quầy', NULL, 45000.00, 1, '2026-11-21 02:00:00', '2026-11-21 19:27:49', 1, NULL),
(100012, 100011, 'Cold brew', 'Cold brew pha chế tại quầy', NULL, 55000.00, 1, '2026-11-21 02:00:00', '2026-11-21 19:27:49', 1, NULL),
(100013, 100013, 'Sữa tươi trân châu', 'Sữa tươi trân châu pha chế tại quầy', NULL, 49000.00, 1, '2026-11-21 02:00:00', '2026-11-21 19:27:49', 1, NULL),
(100014, 100004, 'Trà sữa truyền thống', 'Trà sữa truyền thống pha chế tại quầy', NULL, 45000.00, 1, '2026-11-21 02:00:00', '2026-11-21 19:27:49', 1, NULL),
(100015, 100007, 'Nước cam', 'Nước cam pha chế tại quầy', NULL, 39000.00, 1, '2026-11-21 02:00:00', '2026-11-21 19:27:49', 1, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `product_option_groups`
--

CREATE TABLE `product_option_groups` (
  `id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED NOT NULL,
  `option_group_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_option_groups`
--

INSERT INTO `product_option_groups` (`id`, `product_id`, `option_group_id`, `created_at`) VALUES
(100051, 100001, 100002, NULL),
(100052, 100002, 100002, NULL),
(100053, 100004, 100002, NULL),
(100054, 100005, 100002, NULL),
(100055, 100007, 100002, NULL),
(100056, 100008, 100002, NULL),
(100057, 100009, 100002, NULL),
(100058, 100010, 100002, NULL),
(100059, 100011, 100002, NULL),
(100060, 100012, 100002, NULL),
(100061, 100013, 100002, NULL),
(100062, 100014, 100002, NULL),
(100063, 100015, 100002, NULL),
(100064, 100001, 100003, NULL),
(100065, 100002, 100003, NULL),
(100066, 100003, 100003, NULL),
(100067, 100004, 100003, NULL),
(100068, 100005, 100003, NULL),
(100069, 100007, 100003, NULL),
(100070, 100008, 100003, NULL),
(100071, 100009, 100003, NULL),
(100072, 100010, 100003, NULL),
(100073, 100012, 100003, NULL),
(100074, 100013, 100003, NULL),
(100075, 100014, 100003, NULL),
(100076, 100015, 100003, NULL),
(100077, 100002, 100006, NULL),
(100078, 100003, 100006, NULL),
(100079, 100004, 100006, NULL),
(100080, 100005, 100006, NULL),
(100081, 100001, 100008, NULL),
(100082, 100002, 100008, NULL),
(100083, 100003, 100008, NULL),
(100084, 100004, 100008, NULL),
(100085, 100005, 100008, NULL),
(100086, 100006, 100008, NULL),
(100087, 100012, 100008, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `product_variants`
--

CREATE TABLE `product_variants` (
  `id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `extra_price` decimal(12,2) NOT NULL DEFAULT '0.00',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_variants`
--

INSERT INTO `product_variants` (`id`, `product_id`, `name`, `extra_price`, `is_active`, `created_at`, `updated_at`) VALUES
(100001, 100001, 'Size M', 0.00, 1, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100002, 100002, 'Size M', 0.00, 1, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100003, 100003, 'Size M', 0.00, 1, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100004, 100004, 'Size M', 0.00, 1, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100005, 100005, 'Size M', 0.00, 1, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100006, 100006, 'Size M', 0.00, 1, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100007, 100007, 'Size M', 0.00, 1, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100008, 100008, 'Size M', 0.00, 1, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100009, 100009, 'Size M', 0.00, 1, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100010, 100010, 'Size M', 0.00, 1, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100011, 100011, 'Size M', 0.00, 1, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100012, 100012, 'Size M', 0.00, 1, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100013, 100013, 'Size M', 0.00, 1, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100014, 100014, 'Size M', 0.00, 1, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100015, 100015, 'Size M', 0.00, 1, '2026-11-21 02:00:00', '2026-11-21 02:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `promotions`
--

CREATE TABLE `promotions` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `discount_type` enum('percentage','fixed') COLLATE utf8mb4_unicode_ci NOT NULL,
  `discount_value` decimal(12,2) NOT NULL,
  `scope` enum('order','product') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'order',
  `min_order_amount` decimal(12,2) NOT NULL DEFAULT '0.00',
  `max_discount_amount` decimal(12,2) DEFAULT NULL,
  `usage_limit` int UNSIGNED DEFAULT NULL,
  `per_customer_limit` int UNSIGNED DEFAULT NULL,
  `start_at` datetime NOT NULL,
  `end_at` datetime NOT NULL,
  `daily_start_time` time DEFAULT NULL,
  `daily_end_time` time DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_by` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `promotions`
--

INSERT INTO `promotions` (`id`, `name`, `code`, `description`, `discount_type`, `discount_value`, `scope`, `min_order_amount`, `max_discount_amount`, `usage_limit`, `per_customer_limit`, `start_at`, `end_at`, `daily_start_time`, `daily_end_time`, `is_active`, `created_by`, `created_at`, `updated_at`) VALUES
(100001, 'Giảm 5.000đ cho đồ uống - đợt 01', 'UUDAI001', 'Ưu đãi dành cho khách mua tại quán', 'fixed', 5000.00, 'product', 0.00, 5000.00, 1000, 10, '2026-01-01 00:00:00', '2027-12-31 23:59:59', NULL, NULL, 1, NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100002, 'Ưu đãi giờ sáng - đợt 02', 'UUDAI002', 'Ưu đãi dành cho khách mua tại quán', 'fixed', 5000.00, 'product', 0.00, 5000.00, 1000, 10, '2026-01-01 00:00:00', '2027-12-31 23:59:59', NULL, NULL, 1, NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100003, 'Khuyến mãi khách thân thiết - đợt 03', 'UUDAI003', 'Ưu đãi dành cho khách mua tại quán', 'fixed', 5000.00, 'product', 0.00, 5000.00, 1000, 10, '2026-01-01 00:00:00', '2027-12-31 23:59:59', NULL, NULL, 1, NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100004, 'Giảm giá mua mang đi - đợt 04', 'UUDAI004', 'Ưu đãi dành cho khách mua tại quán', 'fixed', 5000.00, 'product', 0.00, 5000.00, 1000, 10, '2026-01-01 00:00:00', '2027-12-31 23:59:59', NULL, NULL, 1, NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100005, 'Ưu đãi cuối tuần - đợt 05', 'UUDAI005', 'Ưu đãi dành cho khách mua tại quán', 'fixed', 5000.00, 'product', 0.00, 5000.00, 1000, 10, '2026-01-01 00:00:00', '2027-12-31 23:59:59', NULL, NULL, 1, NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100006, 'Ưu đãi trà trái cây - đợt 06', 'UUDAI006', 'Ưu đãi dành cho khách mua tại quán', 'fixed', 5000.00, 'product', 0.00, 5000.00, 1000, 10, '2026-01-01 00:00:00', '2027-12-31 23:59:59', NULL, NULL, 1, NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100007, 'Giảm giá cà phê sáng - đợt 07', 'UUDAI007', 'Ưu đãi dành cho khách mua tại quán', 'fixed', 5000.00, 'product', 0.00, 5000.00, 1000, 10, '2026-01-01 00:00:00', '2027-12-31 23:59:59', NULL, NULL, 1, NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100008, 'Khuyến mãi bánh và nước - đợt 08', 'UUDAI008', 'Ưu đãi dành cho khách mua tại quán', 'fixed', 5000.00, 'product', 0.00, 5000.00, 1000, 10, '2026-01-01 00:00:00', '2027-12-31 23:59:59', NULL, NULL, 1, NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100009, 'Ưu đãi thanh toán tiền mặt - đợt 09', 'UUDAI009', 'Ưu đãi dành cho khách mua tại quán', 'fixed', 5000.00, 'product', 0.00, 5000.00, 1000, 10, '2026-01-01 00:00:00', '2027-12-31 23:59:59', NULL, NULL, 1, NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100010, 'Ưu đãi buổi chiều - đợt 10', 'UUDAI010', 'Ưu đãi dành cho khách mua tại quán', 'fixed', 5000.00, 'product', 0.00, 5000.00, 1000, 10, '2026-01-01 00:00:00', '2027-12-31 23:59:59', NULL, NULL, 1, NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100011, 'Giảm 5.000đ cho đồ uống - đợt 11', 'UUDAI011', 'Ưu đãi dành cho khách mua tại quán', 'fixed', 5000.00, 'product', 0.00, 5000.00, 1000, 10, '2026-01-01 00:00:00', '2027-12-31 23:59:59', NULL, NULL, 1, NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100012, 'Ưu đãi giờ sáng - đợt 12', 'UUDAI012', 'Ưu đãi dành cho khách mua tại quán', 'fixed', 5000.00, 'product', 0.00, 5000.00, 1000, 10, '2026-01-01 00:00:00', '2027-12-31 23:59:59', NULL, NULL, 1, NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100013, 'Khuyến mãi khách thân thiết - đợt 13', 'UUDAI013', 'Ưu đãi dành cho khách mua tại quán', 'fixed', 5000.00, 'product', 0.00, 5000.00, 1000, 10, '2026-01-01 00:00:00', '2027-12-31 23:59:59', NULL, NULL, 1, NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100014, 'Giảm giá mua mang đi - đợt 14', 'UUDAI014', 'Ưu đãi dành cho khách mua tại quán', 'fixed', 5000.00, 'product', 0.00, 5000.00, 1000, 10, '2026-01-01 00:00:00', '2027-12-31 23:59:59', NULL, NULL, 1, NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100015, 'Ưu đãi cuối tuần - đợt 15', 'UUDAI015', 'Ưu đãi dành cho khách mua tại quán', 'fixed', 5000.00, 'product', 0.00, 5000.00, 1000, 10, '2026-01-01 00:00:00', '2027-12-31 23:59:59', NULL, NULL, 1, NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100016, 'Ưu đãi trà trái cây - đợt 16', 'UUDAI016', 'Ưu đãi dành cho khách mua tại quán', 'fixed', 5000.00, 'product', 0.00, 5000.00, 1000, 10, '2026-01-01 00:00:00', '2027-12-31 23:59:59', NULL, NULL, 1, NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100017, 'Giảm giá cà phê sáng - đợt 17', 'UUDAI017', 'Ưu đãi dành cho khách mua tại quán', 'fixed', 5000.00, 'product', 0.00, 5000.00, 1000, 10, '2026-01-01 00:00:00', '2027-12-31 23:59:59', NULL, NULL, 1, NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100018, 'Khuyến mãi bánh và nước - đợt 18', 'UUDAI018', 'Ưu đãi dành cho khách mua tại quán', 'fixed', 5000.00, 'product', 0.00, 5000.00, 1000, 10, '2026-01-01 00:00:00', '2027-12-31 23:59:59', NULL, NULL, 1, NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100019, 'Ưu đãi thanh toán tiền mặt - đợt 19', 'UUDAI019', 'Ưu đãi dành cho khách mua tại quán', 'fixed', 5000.00, 'product', 0.00, 5000.00, 1000, 10, '2026-01-01 00:00:00', '2027-12-31 23:59:59', NULL, NULL, 1, NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100020, 'Ưu đãi buổi chiều - đợt 20', 'UUDAI020', 'Ưu đãi dành cho khách mua tại quán', 'fixed', 5000.00, 'product', 0.00, 5000.00, 1000, 10, '2026-01-01 00:00:00', '2027-12-31 23:59:59', NULL, NULL, 1, NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100021, 'Giảm 5.000đ cho đồ uống - đợt 21', 'UUDAI021', 'Ưu đãi dành cho khách mua tại quán', 'fixed', 5000.00, 'product', 0.00, 5000.00, 1000, 10, '2026-01-01 00:00:00', '2027-12-31 23:59:59', NULL, NULL, 1, NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100022, 'Ưu đãi giờ sáng - đợt 22', 'UUDAI022', 'Ưu đãi dành cho khách mua tại quán', 'fixed', 5000.00, 'product', 0.00, 5000.00, 1000, 10, '2026-01-01 00:00:00', '2027-12-31 23:59:59', NULL, NULL, 1, NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100023, 'Khuyến mãi khách thân thiết - đợt 23', 'UUDAI023', 'Ưu đãi dành cho khách mua tại quán', 'fixed', 5000.00, 'product', 0.00, 5000.00, 1000, 10, '2026-01-01 00:00:00', '2027-12-31 23:59:59', NULL, NULL, 1, NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100024, 'Giảm giá mua mang đi - đợt 24', 'UUDAI024', 'Ưu đãi dành cho khách mua tại quán', 'fixed', 5000.00, 'product', 0.00, 5000.00, 1000, 10, '2026-01-01 00:00:00', '2027-12-31 23:59:59', NULL, NULL, 1, NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100025, 'Ưu đãi cuối tuần - đợt 25', 'UUDAI025', 'Ưu đãi dành cho khách mua tại quán', 'fixed', 5000.00, 'product', 0.00, 5000.00, 1000, 10, '2026-01-01 00:00:00', '2027-12-31 23:59:59', NULL, NULL, 1, NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100026, 'Ưu đãi trà trái cây - đợt 26', 'UUDAI026', 'Ưu đãi dành cho khách mua tại quán', 'fixed', 5000.00, 'product', 0.00, 5000.00, 1000, 10, '2026-01-01 00:00:00', '2027-12-31 23:59:59', NULL, NULL, 1, NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100027, 'Giảm giá cà phê sáng - đợt 27', 'UUDAI027', 'Ưu đãi dành cho khách mua tại quán', 'fixed', 5000.00, 'product', 0.00, 5000.00, 1000, 10, '2026-01-01 00:00:00', '2027-12-31 23:59:59', NULL, NULL, 1, NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100028, 'Khuyến mãi bánh và nước - đợt 28', 'UUDAI028', 'Ưu đãi dành cho khách mua tại quán', 'fixed', 5000.00, 'product', 0.00, 5000.00, 1000, 10, '2026-01-01 00:00:00', '2027-12-31 23:59:59', NULL, NULL, 1, NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100029, 'Ưu đãi thanh toán tiền mặt - đợt 29', 'UUDAI029', 'Ưu đãi dành cho khách mua tại quán', 'fixed', 5000.00, 'product', 0.00, 5000.00, 1000, 10, '2026-01-01 00:00:00', '2027-12-31 23:59:59', NULL, NULL, 1, NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100030, 'Ưu đãi buổi chiều - đợt 30', 'UUDAI030', 'Ưu đãi dành cho khách mua tại quán', 'fixed', 5000.00, 'product', 0.00, 5000.00, 1000, 10, '2026-01-01 00:00:00', '2027-12-31 23:59:59', NULL, NULL, 1, NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100031, 'Giảm 5.000đ cho đồ uống - đợt 31', 'UUDAI031', 'Ưu đãi dành cho khách mua tại quán', 'fixed', 5000.00, 'product', 0.00, 5000.00, 1000, 10, '2026-01-01 00:00:00', '2027-12-31 23:59:59', NULL, NULL, 1, NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100032, 'Ưu đãi giờ sáng - đợt 32', 'UUDAI032', 'Ưu đãi dành cho khách mua tại quán', 'fixed', 5000.00, 'product', 0.00, 5000.00, 1000, 10, '2026-01-01 00:00:00', '2027-12-31 23:59:59', NULL, NULL, 1, NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100033, 'Khuyến mãi khách thân thiết - đợt 33', 'UUDAI033', 'Ưu đãi dành cho khách mua tại quán', 'fixed', 5000.00, 'product', 0.00, 5000.00, 1000, 10, '2026-01-01 00:00:00', '2027-12-31 23:59:59', NULL, NULL, 1, NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100034, 'Giảm giá mua mang đi - đợt 34', 'UUDAI034', 'Ưu đãi dành cho khách mua tại quán', 'fixed', 5000.00, 'product', 0.00, 5000.00, 1000, 10, '2026-01-01 00:00:00', '2027-12-31 23:59:59', NULL, NULL, 1, NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100035, 'Ưu đãi cuối tuần - đợt 35', 'UUDAI035', 'Ưu đãi dành cho khách mua tại quán', 'fixed', 5000.00, 'product', 0.00, 5000.00, 1000, 10, '2026-01-01 00:00:00', '2027-12-31 23:59:59', NULL, NULL, 1, NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100036, 'Ưu đãi trà trái cây - đợt 36', 'UUDAI036', 'Ưu đãi dành cho khách mua tại quán', 'fixed', 5000.00, 'product', 0.00, 5000.00, 1000, 10, '2026-01-01 00:00:00', '2027-12-31 23:59:59', NULL, NULL, 1, NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100037, 'Giảm giá cà phê sáng - đợt 37', 'UUDAI037', 'Ưu đãi dành cho khách mua tại quán', 'fixed', 5000.00, 'product', 0.00, 5000.00, 1000, 10, '2026-01-01 00:00:00', '2027-12-31 23:59:59', NULL, NULL, 1, NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100038, 'Khuyến mãi bánh và nước - đợt 38', 'UUDAI038', 'Ưu đãi dành cho khách mua tại quán', 'fixed', 5000.00, 'product', 0.00, 5000.00, 1000, 10, '2026-01-01 00:00:00', '2027-12-31 23:59:59', NULL, NULL, 1, NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100039, 'Ưu đãi thanh toán tiền mặt - đợt 39', 'UUDAI039', 'Ưu đãi dành cho khách mua tại quán', 'fixed', 5000.00, 'product', 0.00, 5000.00, 1000, 10, '2026-01-01 00:00:00', '2027-12-31 23:59:59', NULL, NULL, 1, NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100040, 'Ưu đãi buổi chiều - đợt 40', 'UUDAI040', 'Ưu đãi dành cho khách mua tại quán', 'fixed', 5000.00, 'product', 0.00, 5000.00, 1000, 10, '2026-01-01 00:00:00', '2027-12-31 23:59:59', NULL, NULL, 1, NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100041, 'Giảm 5.000đ cho đồ uống - đợt 41', 'UUDAI041', 'Ưu đãi dành cho khách mua tại quán', 'fixed', 5000.00, 'product', 0.00, 5000.00, 1000, 10, '2026-01-01 00:00:00', '2027-12-31 23:59:59', NULL, NULL, 1, NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100042, 'Ưu đãi giờ sáng - đợt 42', 'UUDAI042', 'Ưu đãi dành cho khách mua tại quán', 'fixed', 5000.00, 'product', 0.00, 5000.00, 1000, 10, '2026-01-01 00:00:00', '2027-12-31 23:59:59', NULL, NULL, 1, NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100043, 'Khuyến mãi khách thân thiết - đợt 43', 'UUDAI043', 'Ưu đãi dành cho khách mua tại quán', 'fixed', 5000.00, 'product', 0.00, 5000.00, 1000, 10, '2026-01-01 00:00:00', '2027-12-31 23:59:59', NULL, NULL, 1, NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100044, 'Giảm giá mua mang đi - đợt 44', 'UUDAI044', 'Ưu đãi dành cho khách mua tại quán', 'fixed', 5000.00, 'product', 0.00, 5000.00, 1000, 10, '2026-01-01 00:00:00', '2027-12-31 23:59:59', NULL, NULL, 1, NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100045, 'Ưu đãi cuối tuần - đợt 45', 'UUDAI045', 'Ưu đãi dành cho khách mua tại quán', 'fixed', 5000.00, 'product', 0.00, 5000.00, 1000, 10, '2026-01-01 00:00:00', '2027-12-31 23:59:59', NULL, NULL, 1, NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100046, 'Ưu đãi trà trái cây - đợt 46', 'UUDAI046', 'Ưu đãi dành cho khách mua tại quán', 'fixed', 5000.00, 'product', 0.00, 5000.00, 1000, 10, '2026-01-01 00:00:00', '2027-12-31 23:59:59', NULL, NULL, 1, NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100047, 'Giảm giá cà phê sáng - đợt 47', 'UUDAI047', 'Ưu đãi dành cho khách mua tại quán', 'fixed', 5000.00, 'product', 0.00, 5000.00, 1000, 10, '2026-01-01 00:00:00', '2027-12-31 23:59:59', NULL, NULL, 1, NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100048, 'Khuyến mãi bánh và nước - đợt 48', 'UUDAI048', 'Ưu đãi dành cho khách mua tại quán', 'fixed', 5000.00, 'product', 0.00, 5000.00, 1000, 10, '2026-01-01 00:00:00', '2027-12-31 23:59:59', NULL, NULL, 1, NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100049, 'Ưu đãi thanh toán tiền mặt - đợt 49', 'UUDAI049', 'Ưu đãi dành cho khách mua tại quán', 'fixed', 5000.00, 'product', 0.00, 5000.00, 1000, 10, '2026-01-01 00:00:00', '2027-12-31 23:59:59', NULL, NULL, 1, NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100050, 'Ưu đãi buổi chiều - đợt 50', 'UUDAI050', 'Ưu đãi dành cho khách mua tại quán', 'fixed', 5000.00, 'product', 0.00, 5000.00, 1000, 10, '2026-01-01 00:00:00', '2027-12-31 23:59:59', NULL, NULL, 1, NULL, '2026-11-21 02:00:00', '2026-11-21 02:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `promotion_products`
--

CREATE TABLE `promotion_products` (
  `id` bigint UNSIGNED NOT NULL,
  `promotion_id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `promotion_products`
--

INSERT INTO `promotion_products` (`id`, `promotion_id`, `product_id`, `created_at`) VALUES
(100001, 100001, 100001, '2026-11-21 02:00:00'),
(100002, 100002, 100002, '2026-11-21 02:00:00'),
(100003, 100003, 100003, '2026-11-21 02:00:00'),
(100004, 100004, 100004, '2026-11-21 02:00:00'),
(100005, 100005, 100005, '2026-11-21 02:00:00'),
(100006, 100006, 100006, '2026-11-21 02:00:00'),
(100007, 100007, 100007, '2026-11-21 02:00:00'),
(100008, 100008, 100008, '2026-11-21 02:00:00'),
(100009, 100009, 100009, '2026-11-21 02:00:00'),
(100010, 100010, 100010, '2026-11-21 02:00:00'),
(100011, 100011, 100011, '2026-11-21 02:00:00'),
(100012, 100012, 100012, '2026-11-21 02:00:00'),
(100013, 100013, 100013, '2026-11-21 02:00:00'),
(100014, 100014, 100014, '2026-11-21 02:00:00'),
(100015, 100015, 100015, '2026-11-21 02:00:00'),
(100016, 100016, 100001, '2026-11-21 02:00:00'),
(100017, 100017, 100002, '2026-11-21 02:00:00'),
(100018, 100018, 100003, '2026-11-21 02:00:00'),
(100019, 100019, 100004, '2026-11-21 02:00:00'),
(100020, 100020, 100005, '2026-11-21 02:00:00'),
(100021, 100021, 100006, '2026-11-21 02:00:00'),
(100022, 100022, 100007, '2026-11-21 02:00:00'),
(100023, 100023, 100008, '2026-11-21 02:00:00'),
(100024, 100024, 100009, '2026-11-21 02:00:00'),
(100025, 100025, 100010, '2026-11-21 02:00:00'),
(100026, 100026, 100011, '2026-11-21 02:00:00'),
(100027, 100027, 100012, '2026-11-21 02:00:00'),
(100028, 100028, 100013, '2026-11-21 02:00:00'),
(100029, 100029, 100014, '2026-11-21 02:00:00'),
(100030, 100030, 100015, '2026-11-21 02:00:00'),
(100031, 100031, 100001, '2026-11-21 02:00:00'),
(100032, 100032, 100002, '2026-11-21 02:00:00'),
(100033, 100033, 100003, '2026-11-21 02:00:00'),
(100034, 100034, 100004, '2026-11-21 02:00:00'),
(100035, 100035, 100005, '2026-11-21 02:00:00'),
(100036, 100036, 100006, '2026-11-21 02:00:00'),
(100037, 100037, 100007, '2026-11-21 02:00:00'),
(100038, 100038, 100008, '2026-11-21 02:00:00'),
(100039, 100039, 100009, '2026-11-21 02:00:00'),
(100040, 100040, 100010, '2026-11-21 02:00:00'),
(100041, 100041, 100011, '2026-11-21 02:00:00'),
(100042, 100042, 100012, '2026-11-21 02:00:00'),
(100043, 100043, 100013, '2026-11-21 02:00:00'),
(100044, 100044, 100014, '2026-11-21 02:00:00'),
(100045, 100045, 100015, '2026-11-21 02:00:00'),
(100046, 100046, 100001, '2026-11-21 02:00:00'),
(100047, 100047, 100002, '2026-11-21 02:00:00'),
(100048, 100048, 100003, '2026-11-21 02:00:00'),
(100049, 100049, 100004, '2026-11-21 02:00:00'),
(100050, 100050, 100005, '2026-11-21 02:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `purchase_invoices`
--

CREATE TABLE `purchase_invoices` (
  `id` bigint UNSIGNED NOT NULL,
  `invoice_code` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `supplier_id` bigint UNSIGNED NOT NULL,
  `created_by` bigint UNSIGNED DEFAULT NULL,
  `invoice_date` date NOT NULL,
  `status` enum('draft','received','cancelled') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `subtotal` decimal(14,2) NOT NULL DEFAULT '0.00',
  `discount_amount` decimal(14,2) NOT NULL DEFAULT '0.00',
  `total_amount` decimal(14,2) NOT NULL DEFAULT '0.00',
  `received_at` datetime DEFAULT NULL,
  `note` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `purchase_invoices`
--

INSERT INTO `purchase_invoices` (`id`, `invoice_code`, `supplier_id`, `created_by`, `invoice_date`, `status`, `subtotal`, `discount_amount`, `total_amount`, `received_at`, `note`, `created_at`, `updated_at`) VALUES
(100001, 'PN-0001', 100001, 100001, '2026-11-01', 'received', 1000000.00, 0.00, 1000000.00, '2026-11-01 09:00:00', 'Đã nhận hàng và kiểm đếm', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100002, 'PN-0002', 100002, 100002, '2026-11-02', 'received', 1000000.00, 0.00, 1000000.00, '2026-11-02 09:00:00', 'Đã nhận hàng và kiểm đếm', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100003, 'PN-0003', 100003, 100003, '2026-11-03', 'received', 1000000.00, 0.00, 1000000.00, '2026-11-03 09:00:00', 'Đã nhận hàng và kiểm đếm', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100004, 'PN-0004', 100004, 100004, '2026-11-04', 'received', 1000000.00, 0.00, 1000000.00, '2026-11-04 09:00:00', 'Đã nhận hàng và kiểm đếm', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100005, 'PN-0005', 100005, 100005, '2026-11-05', 'received', 1000000.00, 0.00, 1000000.00, '2026-11-05 09:00:00', 'Đã nhận hàng và kiểm đếm', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100006, 'PN-0006', 100006, 100006, '2026-11-06', 'received', 1000000.00, 0.00, 1000000.00, '2026-11-06 09:00:00', 'Đã nhận hàng và kiểm đếm', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100007, 'PN-0007', 100007, 100007, '2026-11-07', 'received', 1000000.00, 0.00, 1000000.00, '2026-11-07 09:00:00', 'Đã nhận hàng và kiểm đếm', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100008, 'PN-0008', 100008, 100008, '2026-11-08', 'received', 1000000.00, 0.00, 1000000.00, '2026-11-08 09:00:00', 'Đã nhận hàng và kiểm đếm', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100009, 'PN-0009', 100009, 100009, '2026-11-09', 'received', 1000000.00, 0.00, 1000000.00, '2026-11-09 09:00:00', 'Đã nhận hàng và kiểm đếm', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100010, 'PN-0010', 100010, 100010, '2026-11-10', 'received', 1000000.00, 0.00, 1000000.00, '2026-11-10 09:00:00', 'Đã nhận hàng và kiểm đếm', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100011, 'PN-0011', 100011, 100011, '2026-11-11', 'received', 1000000.00, 0.00, 1000000.00, '2026-11-11 09:00:00', 'Đã nhận hàng và kiểm đếm', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100012, 'PN-0012', 100012, 100012, '2026-11-12', 'received', 1000000.00, 0.00, 1000000.00, '2026-11-12 09:00:00', 'Đã nhận hàng và kiểm đếm', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100013, 'PN-0013', 100013, 100013, '2026-11-13', 'received', 1000000.00, 0.00, 1000000.00, '2026-11-13 09:00:00', 'Đã nhận hàng và kiểm đếm', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100014, 'PN-0014', 100014, 100014, '2026-11-14', 'received', 1000000.00, 0.00, 1000000.00, '2026-11-14 09:00:00', 'Đã nhận hàng và kiểm đếm', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100015, 'PN-0015', 100015, 100015, '2026-11-15', 'received', 1000000.00, 0.00, 1000000.00, '2026-11-15 09:00:00', 'Đã nhận hàng và kiểm đếm', '2026-11-21 02:00:00', '2026-11-21 02:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `purchase_invoice_items`
--

CREATE TABLE `purchase_invoice_items` (
  `id` bigint UNSIGNED NOT NULL,
  `purchase_invoice_id` bigint UNSIGNED NOT NULL,
  `ingredient_id` bigint UNSIGNED NOT NULL,
  `quantity` decimal(12,3) NOT NULL,
  `unit_cost` decimal(12,2) NOT NULL,
  `line_total` decimal(14,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `purchase_invoice_items`
--

INSERT INTO `purchase_invoice_items` (`id`, `purchase_invoice_id`, `ingredient_id`, `quantity`, `unit_cost`, `line_total`, `created_at`, `updated_at`) VALUES
(100001, 100001, 100001, 100.000, 10000.00, 1000000.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100002, 100002, 100002, 100.000, 10000.00, 1000000.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100003, 100003, 100003, 100.000, 10000.00, 1000000.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100004, 100004, 100004, 100.000, 10000.00, 1000000.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100005, 100005, 100005, 100.000, 10000.00, 1000000.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100006, 100006, 100006, 100.000, 10000.00, 1000000.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100007, 100007, 100007, 100.000, 10000.00, 1000000.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100008, 100008, 100008, 100.000, 10000.00, 1000000.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100009, 100009, 100009, 100.000, 10000.00, 1000000.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100010, 100010, 100010, 100.000, 10000.00, 1000000.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100011, 100011, 100011, 100.000, 10000.00, 1000000.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100012, 100012, 100012, 100.000, 10000.00, 1000000.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100013, 100013, 100013, 100.000, 10000.00, 1000000.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100014, 100014, 100014, 100.000, 10000.00, 1000000.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100015, 100015, 100015, 100.000, 10000.00, 1000000.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `recipes`
--

CREATE TABLE `recipes` (
  `id` bigint UNSIGNED NOT NULL,
  `product_variant_id` bigint UNSIGNED NOT NULL,
  `ingredient_id` bigint UNSIGNED NOT NULL,
  `quantity` decimal(12,3) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `recipes`
--

INSERT INTO `recipes` (`id`, `product_variant_id`, `ingredient_id`, `quantity`, `created_at`, `updated_at`) VALUES
(100051, 100001, 100002, 20.000, '2026-11-22 08:19:03', '2026-11-22 08:19:03'),
(100052, 100001, 100004, 35.000, '2026-11-22 08:19:03', '2026-11-22 08:19:03'),
(100053, 100001, 100011, 150.000, '2026-11-22 08:19:03', '2026-11-22 08:19:03'),
(100054, 100002, 100002, 12.000, '2026-11-22 08:19:03', '2026-11-22 08:19:03'),
(100055, 100002, 100003, 100.000, '2026-11-22 08:19:03', '2026-11-22 08:19:03'),
(100056, 100002, 100004, 30.000, '2026-11-22 08:19:03', '2026-11-22 08:19:03'),
(100057, 100002, 100011, 120.000, '2026-11-22 08:19:03', '2026-11-22 08:19:03'),
(100058, 100003, 100001, 18.000, '2026-11-22 08:19:03', '2026-11-22 08:19:03'),
(100059, 100004, 100001, 18.000, '2026-11-22 08:19:03', '2026-11-22 08:19:03'),
(100060, 100004, 100003, 180.000, '2026-11-22 08:19:03', '2026-11-22 08:19:03'),
(100061, 100005, 100001, 18.000, '2026-11-22 08:19:03', '2026-11-22 08:19:03'),
(100062, 100005, 100003, 130.000, '2026-11-22 08:19:03', '2026-11-22 08:19:03'),
(100063, 100006, 100002, 18.000, '2026-11-22 08:19:03', '2026-11-22 08:19:03'),
(100064, 100007, 100006, 5.000, '2026-11-22 08:19:03', '2026-11-22 08:19:03'),
(100065, 100007, 100005, 15.000, '2026-11-22 08:19:03', '2026-11-22 08:19:03'),
(100066, 100007, 100011, 120.000, '2026-11-22 08:19:03', '2026-11-22 08:19:03'),
(100067, 100008, 100007, 5.000, '2026-11-22 08:19:03', '2026-11-22 08:19:03'),
(100068, 100008, 100005, 15.000, '2026-11-22 08:19:03', '2026-11-22 08:19:03'),
(100069, 100008, 100011, 120.000, '2026-11-22 08:19:03', '2026-11-22 08:19:03'),
(100070, 100009, 100006, 5.000, '2026-11-22 08:19:03', '2026-11-22 08:19:03'),
(100071, 100009, 100005, 15.000, '2026-11-22 08:19:03', '2026-11-22 08:19:03'),
(100072, 100009, 100011, 120.000, '2026-11-22 08:19:03', '2026-11-22 08:19:03'),
(100073, 100010, 100008, 5.000, '2026-11-22 08:19:03', '2026-11-22 08:19:03'),
(100074, 100010, 100003, 180.000, '2026-11-22 08:19:03', '2026-11-22 08:19:03'),
(100075, 100010, 100005, 10.000, '2026-11-22 08:19:03', '2026-11-22 08:19:03'),
(100076, 100011, 100013, 20.000, '2026-11-22 08:19:03', '2026-11-22 08:19:03'),
(100077, 100011, 100003, 180.000, '2026-11-22 08:19:03', '2026-11-22 08:19:03'),
(100078, 100011, 100005, 10.000, '2026-11-22 08:19:03', '2026-11-22 08:19:03'),
(100079, 100012, 100001, 25.000, '2026-11-22 08:19:03', '2026-11-22 08:19:03'),
(100080, 100012, 100011, 120.000, '2026-11-22 08:19:03', '2026-11-22 08:19:03'),
(100081, 100013, 100003, 200.000, '2026-11-22 08:19:03', '2026-11-22 08:19:03'),
(100082, 100013, 100015, 50.000, '2026-11-22 08:19:03', '2026-11-22 08:19:03'),
(100083, 100013, 100005, 15.000, '2026-11-22 08:19:03', '2026-11-22 08:19:03'),
(100084, 100014, 100006, 6.000, '2026-11-22 08:19:03', '2026-11-22 08:19:03'),
(100085, 100014, 100003, 150.000, '2026-11-22 08:19:03', '2026-11-22 08:19:03'),
(100086, 100014, 100004, 25.000, '2026-11-22 08:19:03', '2026-11-22 08:19:03'),
(100087, 100014, 100015, 40.000, '2026-11-22 08:19:03', '2026-11-22 08:19:03'),
(100088, 100015, 100014, 250.000, '2026-11-22 08:19:03', '2026-11-22 08:19:03'),
(100089, 100015, 100011, 80.000, '2026-11-22 08:19:03', '2026-11-22 08:19:03');

-- --------------------------------------------------------

--
-- Table structure for table `recipes_backup_before_test`
--


--
-- Dumping data for table `recipes_backup_before_test`
--


-- --------------------------------------------------------

--
-- Table structure for table `refresh_tokens`
--

CREATE TABLE `refresh_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `token_hash` char(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expires_at` datetime NOT NULL,
  `revoked_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `revenue_targets`
--

CREATE TABLE `revenue_targets` (
  `id` bigint UNSIGNED NOT NULL,
  `target_amount` decimal(18,2) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `status` enum('draft','active','closed','cancelled') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `note` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint UNSIGNED DEFAULT NULL,
  `updated_by` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `revenue_targets`
--

INSERT INTO `revenue_targets` (`id`, `target_amount`, `start_date`, `end_date`, `status`, `note`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(9200001, 5198000000.00, '2026-01-01', '2026-01-31', 'closed', 'Tổng hợp 50 chỉ tiêu cùng kỳ từ dữ liệu cũ; tổng giữ nguyên, cần Admin xác nhận lại mức KPI một quán.', NULL, NULL, '2025-12-31 17:00:00', '2026-11-21 18:51:23'),
(9200051, 5208000000.00, '2026-02-01', '2026-02-28', 'closed', 'Tổng hợp 50 chỉ tiêu cùng kỳ từ dữ liệu cũ; tổng giữ nguyên, cần Admin xác nhận lại mức KPI một quán.', NULL, NULL, '2025-12-31 17:00:00', '2026-11-21 18:51:23'),
(9200101, 5202000000.00, '2026-03-01', '2026-03-31', 'closed', 'Tổng hợp 50 chỉ tiêu cùng kỳ từ dữ liệu cũ; tổng giữ nguyên, cần Admin xác nhận lại mức KPI một quán.', NULL, NULL, '2025-12-31 17:00:00', '2026-11-21 18:51:23'),
(9200151, 5196000000.00, '2026-04-01', '2026-04-30', 'closed', 'Tổng hợp 50 chỉ tiêu cùng kỳ từ dữ liệu cũ; tổng giữ nguyên, cần Admin xác nhận lại mức KPI một quán.', NULL, NULL, '2025-12-31 17:00:00', '2026-11-21 18:51:23'),
(9200201, 5190000000.00, '2026-05-01', '2026-05-31', 'closed', 'Tổng hợp 50 chỉ tiêu cùng kỳ từ dữ liệu cũ; tổng giữ nguyên, cần Admin xác nhận lại mức KPI một quán.', NULL, NULL, '2025-12-31 17:00:00', '2026-11-21 18:51:23'),
(9200251, 5200000000.00, '2026-06-01', '2026-06-30', 'closed', 'Tổng hợp 50 chỉ tiêu cùng kỳ từ dữ liệu cũ; tổng giữ nguyên, cần Admin xác nhận lại mức KPI một quán.', NULL, NULL, '2025-12-31 17:00:00', '2026-11-21 18:51:23'),
(9200301, 5210000000.00, '2026-07-01', '2026-07-31', 'closed', 'Tổng hợp 50 chỉ tiêu cùng kỳ từ dữ liệu cũ; tổng giữ nguyên, cần Admin xác nhận lại mức KPI một quán.', NULL, NULL, '2025-12-31 17:00:00', '2026-11-21 18:51:23'),
(9200351, 5204000000.00, '2026-08-01', '2026-08-31', 'closed', 'Tổng hợp 50 chỉ tiêu cùng kỳ từ dữ liệu cũ; tổng giữ nguyên, cần Admin xác nhận lại mức KPI một quán.', NULL, NULL, '2025-12-31 17:00:00', '2026-11-21 18:51:23'),
(9200401, 5198000000.00, '2026-09-01', '2026-09-30', 'closed', 'Tổng hợp 50 chỉ tiêu cùng kỳ từ dữ liệu cũ; tổng giữ nguyên, cần Admin xác nhận lại mức KPI một quán.', NULL, NULL, '2025-12-31 17:00:00', '2026-11-21 18:51:23'),
(9200451, 5192000000.00, '2026-10-01', '2026-10-31', 'closed', 'Tổng hợp 50 chỉ tiêu cùng kỳ từ dữ liệu cũ; tổng giữ nguyên, cần Admin xác nhận lại mức KPI một quán.', NULL, NULL, '2025-12-31 17:00:00', '2026-11-21 18:51:23'),
(9200505, 4870000000.00, '2026-11-01', '2026-11-30', 'active', 'Tổng hợp 46 chỉ tiêu cùng kỳ từ dữ liệu cũ; tổng giữ nguyên, cần Admin xác nhận lại mức KPI một quán.', NULL, NULL, '2025-12-31 17:00:00', '2026-11-21 18:51:23');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `description`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'Quản trị quán', '2026-10-30 09:53:51', '2026-10-30 09:53:51'),
(2, 'cashier', 'Nhân viên thu ngân', '2026-10-30 09:53:51', '2026-10-30 09:53:51'),
(3, 'barista', 'Nhân viên pha chế', '2026-10-30 09:53:51', '2026-10-30 09:53:51');

-- --------------------------------------------------------

--
-- Table structure for table `role_hourly_rates`
--

CREATE TABLE `role_hourly_rates` (
  `id` bigint UNSIGNED NOT NULL,
  `role_id` bigint UNSIGNED NOT NULL,
  `hourly_rate` decimal(12,2) NOT NULL,
  `effective_from` date NOT NULL,
  `effective_to` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_hourly_rates`
--

INSERT INTO `role_hourly_rates` (`id`, `role_id`, `hourly_rate`, `effective_from`, `effective_to`, `created_at`, `updated_at`) VALUES
(1, 2, 25000.00, '2026-11-01', NULL, '2026-11-21 10:18:17', '2026-11-21 10:18:17'),
(2, 3, 30000.00, '2026-11-01', NULL, '2026-11-21 10:18:17', '2026-11-21 10:18:17');

-- --------------------------------------------------------

--
-- Table structure for table `shifts`
--

CREATE TABLE `shifts` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `shifts`
--

INSERT INTO `shifts` (`id`, `name`, `start_time`, `end_time`, `is_active`, `created_at`, `updated_at`) VALUES
(100001, 'Ca sáng', '07:00:00', '15:00:00', 1, '2026-10-31 17:00:00', '2026-10-31 17:00:00'),
(100002, 'Ca chiều', '14:00:00', '22:00:00', 1, '2026-10-31 17:00:00', '2026-10-31 17:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `shift_assignments`
--

CREATE TABLE `shift_assignments` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `shift_id` bigint UNSIGNED NOT NULL,
  `work_date` date NOT NULL,
  `status` enum('scheduled','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'scheduled',
  `assigned_by` bigint UNSIGNED DEFAULT NULL,
  `note` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `shift_assignments`
--

INSERT INTO `shift_assignments` (`id`, `user_id`, `shift_id`, `work_date`, `status`, `assigned_by`, `note`, `created_at`, `updated_at`) VALUES
(1, 100001, 100001, '2026-11-22', 'cancelled', 100051, NULL, '2026-11-22 07:26:55', '2026-11-22 00:30:39'),
(2, 100001, 100001, '2026-11-16', 'scheduled', 100051, NULL, '2026-11-22 08:36:43', '2026-11-22 01:36:43'),
(3, 100004, 100002, '2026-12-25', 'scheduled', 1, NULL, '2026-12-27 00:48:11', '2026-12-28 05:02:14'),
(4, 100004, 100002, '2026-12-22', 'scheduled', 1, NULL, '2026-12-27 00:48:21', '2026-12-28 05:02:14'),
(5, 100008, 100001, '2026-12-28', 'cancelled', 1, NULL, '2026-12-28 04:18:48', '2026-12-28 05:02:50'),
(6, 100001, 100001, '2026-12-29', 'cancelled', 1, NULL, '2026-12-28 05:40:35', '2026-12-28 05:42:52'),
(7, 100001, 100001, '2026-12-30', 'scheduled', 1, NULL, '2026-12-28 05:40:35', '2026-12-28 05:40:35'),
(8, 100001, 100001, '2026-12-31', 'scheduled', 1, NULL, '2026-12-28 05:40:35', '2026-12-28 05:40:35'),
(9, 100001, 100001, '2027-01-01', 'scheduled', 1, NULL, '2026-12-28 05:40:35', '2026-12-28 05:40:35'),
(10, 100001, 100001, '2027-01-02', 'cancelled', 1, NULL, '2026-12-28 05:40:35', '2026-12-28 06:06:56'),
(11, 100001, 100001, '2027-01-03', 'scheduled', 1, NULL, '2026-12-28 05:40:35', '2026-12-28 05:40:35'),
(12, 100004, 100001, '2026-12-29', 'scheduled', 1, NULL, '2026-12-28 05:40:35', '2026-12-28 05:40:35'),
(13, 100004, 100001, '2026-12-30', 'scheduled', 1, NULL, '2026-12-28 05:40:35', '2026-12-28 05:40:35'),
(14, 100004, 100001, '2026-12-31', 'scheduled', 1, NULL, '2026-12-28 05:40:35', '2026-12-28 05:40:35'),
(15, 100004, 100001, '2027-01-01', 'scheduled', 1, NULL, '2026-12-28 05:40:35', '2026-12-28 05:40:35'),
(16, 100004, 100001, '2027-01-02', 'scheduled', 1, NULL, '2026-12-28 05:40:35', '2026-12-28 05:40:35'),
(17, 100004, 100001, '2027-01-03', 'scheduled', 1, NULL, '2026-12-28 05:40:35', '2026-12-28 05:40:35'),
(18, 100006, 100001, '2026-12-29', 'scheduled', 1, NULL, '2026-12-28 05:40:35', '2026-12-28 05:40:35'),
(19, 100006, 100001, '2026-12-30', 'scheduled', 1, NULL, '2026-12-28 05:40:35', '2026-12-28 05:40:35'),
(20, 100006, 100001, '2026-12-31', 'scheduled', 1, NULL, '2026-12-28 05:40:35', '2026-12-28 05:40:35'),
(21, 100006, 100001, '2027-01-01', 'scheduled', 1, NULL, '2026-12-28 05:40:35', '2026-12-28 05:40:35'),
(22, 100006, 100001, '2027-01-02', 'scheduled', 1, NULL, '2026-12-28 05:40:35', '2026-12-28 05:40:35'),
(23, 100006, 100001, '2027-01-03', 'scheduled', 1, NULL, '2026-12-28 05:40:35', '2026-12-28 05:40:35'),
(24, 100008, 100001, '2026-12-29', 'scheduled', 1, NULL, '2026-12-28 05:40:35', '2026-12-28 05:40:35'),
(25, 100008, 100001, '2026-12-30', 'scheduled', 1, NULL, '2026-12-28 05:40:35', '2026-12-28 05:40:35'),
(26, 100008, 100001, '2026-12-31', 'scheduled', 1, NULL, '2026-12-28 05:40:35', '2026-12-28 05:40:35'),
(27, 100008, 100001, '2027-01-01', 'scheduled', 1, NULL, '2026-12-28 05:40:35', '2026-12-28 05:40:35'),
(28, 100008, 100001, '2027-01-02', 'scheduled', 1, NULL, '2026-12-28 05:40:35', '2026-12-28 05:40:35'),
(29, 100008, 100001, '2027-01-03', 'scheduled', 1, NULL, '2026-12-28 05:40:35', '2026-12-28 05:40:35'),
(30, 100010, 100001, '2026-12-29', 'scheduled', 1, NULL, '2026-12-28 05:40:35', '2026-12-28 05:40:35'),
(31, 100010, 100001, '2026-12-30', 'scheduled', 1, NULL, '2026-12-28 05:40:35', '2026-12-28 05:40:35'),
(32, 100010, 100001, '2026-12-31', 'scheduled', 1, NULL, '2026-12-28 05:40:35', '2026-12-28 05:40:35'),
(33, 100010, 100001, '2027-01-01', 'scheduled', 1, NULL, '2026-12-28 05:40:35', '2026-12-28 05:40:35'),
(34, 100010, 100001, '2027-01-02', 'scheduled', 1, NULL, '2026-12-28 05:40:35', '2026-12-28 05:40:35'),
(35, 100010, 100001, '2027-01-03', 'scheduled', 1, NULL, '2026-12-28 05:40:35', '2026-12-28 05:40:35'),
(36, 100012, 100001, '2026-12-29', 'scheduled', 1, NULL, '2026-12-28 05:40:35', '2026-12-28 05:40:35'),
(37, 100012, 100001, '2026-12-30', 'scheduled', 1, NULL, '2026-12-28 05:40:35', '2026-12-28 05:40:35'),
(38, 100012, 100001, '2026-12-31', 'scheduled', 1, NULL, '2026-12-28 05:40:35', '2026-12-28 05:40:35'),
(39, 100012, 100001, '2027-01-01', 'scheduled', 1, NULL, '2026-12-28 05:40:35', '2026-12-28 05:40:35'),
(40, 100012, 100001, '2027-01-02', 'scheduled', 1, NULL, '2026-12-28 05:40:35', '2026-12-28 05:40:35'),
(41, 100012, 100001, '2027-01-03', 'scheduled', 1, NULL, '2026-12-28 05:40:35', '2026-12-28 05:40:35'),
(42, 100014, 100001, '2026-12-29', 'scheduled', 1, NULL, '2026-12-28 05:40:35', '2026-12-28 05:40:35'),
(43, 100014, 100001, '2026-12-30', 'scheduled', 1, NULL, '2026-12-28 05:40:35', '2026-12-28 05:40:35'),
(44, 100014, 100001, '2026-12-31', 'scheduled', 1, NULL, '2026-12-28 05:40:35', '2026-12-28 05:40:35'),
(45, 100014, 100001, '2027-01-01', 'scheduled', 1, NULL, '2026-12-28 05:40:35', '2026-12-28 05:40:35'),
(46, 100014, 100001, '2027-01-02', 'scheduled', 1, NULL, '2026-12-28 05:40:35', '2026-12-28 05:40:35'),
(47, 100014, 100001, '2027-01-03', 'scheduled', 1, NULL, '2026-12-28 05:40:35', '2026-12-28 05:40:35'),
(48, 100016, 100001, '2026-12-29', 'scheduled', 1, NULL, '2026-12-28 05:40:35', '2026-12-28 05:40:35'),
(49, 100016, 100001, '2026-12-30', 'scheduled', 1, NULL, '2026-12-28 05:40:35', '2026-12-28 05:40:35'),
(50, 100016, 100001, '2026-12-31', 'scheduled', 1, NULL, '2026-12-28 05:40:35', '2026-12-28 05:40:35'),
(51, 100016, 100001, '2027-01-01', 'scheduled', 1, NULL, '2026-12-28 05:40:35', '2026-12-28 05:40:35'),
(52, 100016, 100001, '2027-01-02', 'scheduled', 1, NULL, '2026-12-28 05:40:35', '2026-12-28 05:40:35'),
(53, 100016, 100001, '2027-01-03', 'scheduled', 1, NULL, '2026-12-28 05:40:35', '2026-12-28 05:40:35'),
(54, 100018, 100001, '2026-12-28', 'scheduled', 1, NULL, '2026-12-28 05:40:35', '2026-12-28 05:40:35'),
(55, 100018, 100001, '2026-12-30', 'scheduled', 1, NULL, '2026-12-28 05:40:35', '2026-12-28 05:40:35'),
(56, 100018, 100001, '2026-12-31', 'scheduled', 1, NULL, '2026-12-28 05:40:35', '2026-12-28 05:40:35'),
(57, 100018, 100001, '2027-01-01', 'scheduled', 1, NULL, '2026-12-28 05:40:35', '2026-12-28 05:40:35'),
(58, 100018, 100001, '2027-01-02', 'scheduled', 1, NULL, '2026-12-28 05:40:35', '2026-12-28 05:40:35'),
(59, 100018, 100001, '2027-01-03', 'scheduled', 1, NULL, '2026-12-28 05:40:35', '2026-12-28 05:40:35'),
(60, 100020, 100001, '2026-12-28', 'scheduled', 1, NULL, '2026-12-28 05:40:35', '2026-12-28 05:40:35'),
(61, 100020, 100001, '2026-12-30', 'scheduled', 1, NULL, '2026-12-28 05:40:35', '2026-12-28 05:40:35'),
(62, 100020, 100001, '2026-12-31', 'scheduled', 1, NULL, '2026-12-28 05:40:35', '2026-12-28 05:40:35'),
(63, 100020, 100001, '2027-01-01', 'scheduled', 1, NULL, '2026-12-28 05:40:35', '2026-12-28 05:40:35'),
(64, 100020, 100001, '2027-01-02', 'scheduled', 1, NULL, '2026-12-28 05:40:35', '2026-12-28 05:40:35'),
(65, 100020, 100001, '2027-01-03', 'scheduled', 1, NULL, '2026-12-28 05:40:35', '2026-12-28 05:40:35'),
(66, 100022, 100001, '2026-12-28', 'scheduled', 1, NULL, '2026-12-28 05:40:35', '2026-12-28 05:40:35'),
(67, 100022, 100001, '2026-12-30', 'scheduled', 1, NULL, '2026-12-28 05:40:35', '2026-12-28 05:40:35'),
(68, 100022, 100001, '2026-12-31', 'scheduled', 1, NULL, '2026-12-28 05:40:35', '2026-12-28 05:40:35'),
(69, 100022, 100001, '2027-01-01', 'scheduled', 1, NULL, '2026-12-28 05:40:35', '2026-12-28 05:40:35'),
(70, 100022, 100001, '2027-01-02', 'scheduled', 1, NULL, '2026-12-28 05:40:35', '2026-12-28 05:40:35'),
(71, 100022, 100001, '2027-01-03', 'scheduled', 1, NULL, '2026-12-28 05:40:35', '2026-12-28 05:40:35'),
(72, 100024, 100001, '2026-12-28', 'scheduled', 1, NULL, '2026-12-28 05:40:35', '2026-12-28 05:40:35'),
(73, 100024, 100001, '2026-12-30', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(74, 100024, 100001, '2026-12-31', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(75, 100024, 100001, '2027-01-01', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(76, 100024, 100001, '2027-01-02', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(77, 100024, 100001, '2027-01-03', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(78, 100026, 100001, '2026-12-28', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(79, 100026, 100001, '2026-12-30', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(80, 100026, 100001, '2026-12-31', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(81, 100026, 100001, '2027-01-01', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(82, 100026, 100001, '2027-01-02', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(83, 100026, 100001, '2027-01-03', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(84, 100028, 100001, '2026-12-28', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(85, 100028, 100001, '2026-12-30', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(86, 100028, 100001, '2026-12-31', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(87, 100028, 100001, '2027-01-01', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(88, 100028, 100001, '2027-01-02', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(89, 100028, 100001, '2027-01-03', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(90, 100030, 100001, '2026-12-28', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(91, 100030, 100001, '2026-12-30', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(92, 100030, 100001, '2026-12-31', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(93, 100030, 100001, '2027-01-01', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(94, 100030, 100001, '2027-01-02', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(95, 100030, 100001, '2027-01-03', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(96, 100032, 100001, '2026-12-28', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(97, 100032, 100001, '2026-12-29', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(98, 100032, 100001, '2026-12-31', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(99, 100032, 100001, '2027-01-01', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(100, 100032, 100001, '2027-01-02', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(101, 100032, 100001, '2027-01-03', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(102, 100034, 100001, '2026-12-28', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(103, 100034, 100001, '2026-12-29', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(104, 100034, 100001, '2026-12-31', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(105, 100034, 100001, '2027-01-01', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(106, 100034, 100001, '2027-01-02', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(107, 100034, 100001, '2027-01-03', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(108, 100036, 100001, '2026-12-28', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(109, 100036, 100001, '2026-12-29', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(110, 100036, 100001, '2026-12-31', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(111, 100036, 100001, '2027-01-01', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(112, 100036, 100001, '2027-01-02', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(113, 100036, 100001, '2027-01-03', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(114, 100038, 100001, '2026-12-28', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(115, 100038, 100001, '2026-12-29', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(116, 100038, 100001, '2026-12-31', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(117, 100038, 100001, '2027-01-01', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(118, 100038, 100001, '2027-01-02', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(119, 100038, 100001, '2027-01-03', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(120, 100040, 100001, '2026-12-28', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(121, 100040, 100001, '2026-12-29', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(122, 100040, 100001, '2026-12-31', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(123, 100040, 100001, '2027-01-01', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(124, 100040, 100001, '2027-01-02', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(125, 100040, 100001, '2027-01-03', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(126, 100042, 100001, '2026-12-28', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(127, 100042, 100001, '2026-12-29', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(128, 100042, 100001, '2026-12-31', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(129, 100042, 100001, '2027-01-01', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(130, 100042, 100001, '2027-01-02', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(131, 100042, 100001, '2027-01-03', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(132, 100044, 100001, '2026-12-28', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(133, 100044, 100001, '2026-12-29', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(134, 100044, 100001, '2026-12-31', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(135, 100044, 100001, '2027-01-01', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(136, 100044, 100001, '2027-01-02', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(137, 100044, 100001, '2027-01-03', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(138, 100046, 100001, '2026-12-28', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(139, 100046, 100001, '2026-12-29', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(140, 100046, 100001, '2026-12-30', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(141, 100046, 100001, '2027-01-01', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(142, 100046, 100001, '2027-01-02', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(143, 100046, 100001, '2027-01-03', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(144, 100048, 100001, '2026-12-28', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(145, 100048, 100001, '2026-12-29', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(146, 100048, 100001, '2026-12-30', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(147, 100048, 100001, '2027-01-01', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(148, 100048, 100001, '2027-01-02', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(149, 100048, 100001, '2027-01-03', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(150, 100050, 100001, '2026-12-28', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(151, 100050, 100001, '2026-12-29', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(152, 100050, 100001, '2026-12-30', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(153, 100050, 100001, '2027-01-01', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(154, 100050, 100001, '2027-01-02', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(155, 100050, 100001, '2027-01-03', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(156, 100002, 100001, '2026-12-28', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(157, 100002, 100001, '2026-12-29', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(158, 100002, 100001, '2026-12-30', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(159, 100002, 100001, '2027-01-01', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(160, 100002, 100001, '2027-01-02', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(161, 100002, 100001, '2027-01-03', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(162, 100003, 100001, '2026-12-28', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(163, 100003, 100001, '2026-12-29', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(164, 100003, 100001, '2026-12-30', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(165, 100003, 100001, '2027-01-01', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(166, 100003, 100001, '2027-01-02', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(167, 100003, 100001, '2027-01-03', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(168, 100005, 100001, '2026-12-28', 'scheduled', 1, NULL, '2026-12-28 05:40:36', '2026-12-28 05:40:36'),
(169, 100005, 100001, '2026-12-29', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(170, 100005, 100001, '2026-12-30', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(171, 100005, 100001, '2027-01-01', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(172, 100005, 100001, '2027-01-02', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(173, 100005, 100001, '2027-01-03', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(174, 100007, 100001, '2026-12-28', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(175, 100007, 100001, '2026-12-29', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(176, 100007, 100001, '2026-12-30', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(177, 100007, 100001, '2027-01-01', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(178, 100007, 100001, '2027-01-02', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(179, 100007, 100001, '2027-01-03', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(180, 100009, 100001, '2026-12-28', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(181, 100009, 100001, '2026-12-29', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(182, 100009, 100001, '2026-12-30', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(183, 100009, 100001, '2026-12-31', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(184, 100009, 100001, '2027-01-02', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(185, 100009, 100001, '2027-01-03', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(186, 100011, 100001, '2026-12-28', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(187, 100011, 100001, '2026-12-29', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(188, 100011, 100001, '2026-12-30', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(189, 100011, 100001, '2026-12-31', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(190, 100011, 100001, '2027-01-02', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(191, 100011, 100001, '2027-01-03', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(192, 100013, 100001, '2026-12-28', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(193, 100013, 100001, '2026-12-29', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(194, 100013, 100001, '2026-12-30', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(195, 100013, 100001, '2026-12-31', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(196, 100013, 100001, '2027-01-02', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(197, 100013, 100001, '2027-01-03', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(198, 100015, 100001, '2026-12-28', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(199, 100015, 100001, '2026-12-29', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(200, 100015, 100001, '2026-12-30', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(201, 100015, 100001, '2026-12-31', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(202, 100015, 100001, '2027-01-02', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(203, 100015, 100001, '2027-01-03', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(204, 100017, 100001, '2026-12-28', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(205, 100017, 100001, '2026-12-29', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(206, 100017, 100001, '2026-12-30', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(207, 100017, 100001, '2026-12-31', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(208, 100017, 100001, '2027-01-02', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(209, 100017, 100001, '2027-01-03', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(210, 100019, 100001, '2026-12-28', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(211, 100019, 100001, '2026-12-29', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(212, 100019, 100001, '2026-12-30', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(213, 100019, 100001, '2026-12-31', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(214, 100019, 100001, '2027-01-02', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(215, 100019, 100001, '2027-01-03', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(216, 100021, 100001, '2026-12-28', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(217, 100021, 100001, '2026-12-29', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(218, 100021, 100001, '2026-12-30', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(219, 100021, 100001, '2026-12-31', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(220, 100021, 100001, '2027-01-02', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(221, 100021, 100001, '2027-01-03', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(222, 100023, 100001, '2026-12-28', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(223, 100023, 100001, '2026-12-29', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(224, 100023, 100001, '2026-12-30', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(225, 100023, 100001, '2026-12-31', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(226, 100023, 100001, '2027-01-01', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(227, 100023, 100001, '2027-01-03', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(228, 100025, 100001, '2026-12-28', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(229, 100025, 100001, '2026-12-29', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(230, 100025, 100001, '2026-12-30', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(231, 100025, 100001, '2026-12-31', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(232, 100025, 100001, '2027-01-01', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(233, 100025, 100001, '2027-01-03', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(234, 100027, 100001, '2026-12-28', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(235, 100027, 100001, '2026-12-29', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(236, 100027, 100001, '2026-12-30', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(237, 100027, 100001, '2026-12-31', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(238, 100027, 100001, '2027-01-01', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(239, 100027, 100001, '2027-01-03', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(240, 100029, 100001, '2026-12-28', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(241, 100029, 100001, '2026-12-29', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(242, 100029, 100001, '2026-12-30', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(243, 100029, 100001, '2026-12-31', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(244, 100029, 100001, '2027-01-01', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(245, 100029, 100001, '2027-01-03', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(246, 100031, 100001, '2026-12-28', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(247, 100031, 100001, '2026-12-29', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(248, 100031, 100001, '2026-12-30', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(249, 100031, 100001, '2026-12-31', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(250, 100031, 100001, '2027-01-01', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(251, 100031, 100001, '2027-01-03', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(252, 100033, 100001, '2026-12-28', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(253, 100033, 100001, '2026-12-29', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(254, 100033, 100001, '2026-12-30', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(255, 100033, 100001, '2026-12-31', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(256, 100033, 100001, '2027-01-01', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(257, 100033, 100001, '2027-01-03', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(258, 100035, 100001, '2026-12-28', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(259, 100035, 100001, '2026-12-29', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(260, 100035, 100001, '2026-12-30', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(261, 100035, 100001, '2026-12-31', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(262, 100035, 100001, '2027-01-01', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(263, 100035, 100001, '2027-01-03', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(264, 100037, 100001, '2026-12-28', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(265, 100037, 100001, '2026-12-29', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(266, 100037, 100001, '2026-12-30', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(267, 100037, 100001, '2026-12-31', 'scheduled', 1, NULL, '2026-12-28 05:40:37', '2026-12-28 05:40:37'),
(268, 100037, 100001, '2027-01-01', 'scheduled', 1, NULL, '2026-12-28 05:40:38', '2026-12-28 05:40:38'),
(269, 100037, 100001, '2027-01-02', 'scheduled', 1, NULL, '2026-12-28 05:40:38', '2026-12-28 05:40:38'),
(270, 100039, 100001, '2026-12-28', 'scheduled', 1, NULL, '2026-12-28 05:40:38', '2026-12-28 05:40:38'),
(271, 100039, 100001, '2026-12-29', 'scheduled', 1, NULL, '2026-12-28 05:40:38', '2026-12-28 05:40:38'),
(272, 100039, 100001, '2026-12-30', 'scheduled', 1, NULL, '2026-12-28 05:40:38', '2026-12-28 05:40:38'),
(273, 100039, 100001, '2026-12-31', 'scheduled', 1, NULL, '2026-12-28 05:40:38', '2026-12-28 05:40:38'),
(274, 100039, 100001, '2027-01-01', 'scheduled', 1, NULL, '2026-12-28 05:40:38', '2026-12-28 05:40:38'),
(275, 100039, 100001, '2027-01-02', 'scheduled', 1, NULL, '2026-12-28 05:40:38', '2026-12-28 05:40:38'),
(276, 100041, 100001, '2026-12-28', 'scheduled', 1, NULL, '2026-12-28 05:40:38', '2026-12-28 05:40:38'),
(277, 100041, 100001, '2026-12-29', 'scheduled', 1, NULL, '2026-12-28 05:40:38', '2026-12-28 05:40:38'),
(278, 100041, 100001, '2026-12-30', 'scheduled', 1, NULL, '2026-12-28 05:40:38', '2026-12-28 05:40:38'),
(279, 100041, 100001, '2026-12-31', 'scheduled', 1, NULL, '2026-12-28 05:40:38', '2026-12-28 05:40:38'),
(280, 100041, 100001, '2027-01-01', 'scheduled', 1, NULL, '2026-12-28 05:40:38', '2026-12-28 05:40:38'),
(281, 100041, 100001, '2027-01-02', 'scheduled', 1, NULL, '2026-12-28 05:40:38', '2026-12-28 05:40:38'),
(282, 100043, 100001, '2026-12-28', 'scheduled', 1, NULL, '2026-12-28 05:40:38', '2026-12-28 05:40:38'),
(283, 100043, 100001, '2026-12-29', 'scheduled', 1, NULL, '2026-12-28 05:40:38', '2026-12-28 05:40:38'),
(284, 100043, 100001, '2026-12-30', 'scheduled', 1, NULL, '2026-12-28 05:40:38', '2026-12-28 05:40:38'),
(285, 100043, 100001, '2026-12-31', 'scheduled', 1, NULL, '2026-12-28 05:40:38', '2026-12-28 05:40:38'),
(286, 100043, 100001, '2027-01-01', 'scheduled', 1, NULL, '2026-12-28 05:40:38', '2026-12-28 05:40:38'),
(287, 100043, 100001, '2027-01-02', 'scheduled', 1, NULL, '2026-12-28 05:40:38', '2026-12-28 05:40:38'),
(288, 100045, 100001, '2026-12-28', 'scheduled', 1, NULL, '2026-12-28 05:40:38', '2026-12-28 05:40:38'),
(289, 100045, 100001, '2026-12-29', 'scheduled', 1, NULL, '2026-12-28 05:40:38', '2026-12-28 05:40:38'),
(290, 100045, 100001, '2026-12-30', 'scheduled', 1, NULL, '2026-12-28 05:40:38', '2026-12-28 05:40:38'),
(291, 100045, 100001, '2026-12-31', 'scheduled', 1, NULL, '2026-12-28 05:40:38', '2026-12-28 05:40:38'),
(292, 100045, 100001, '2027-01-01', 'scheduled', 1, NULL, '2026-12-28 05:40:38', '2026-12-28 05:40:38'),
(293, 100045, 100001, '2027-01-02', 'scheduled', 1, NULL, '2026-12-28 05:40:38', '2026-12-28 05:40:38'),
(294, 100047, 100001, '2026-12-28', 'scheduled', 1, NULL, '2026-12-28 05:40:38', '2026-12-28 05:40:38'),
(295, 100047, 100001, '2026-12-29', 'scheduled', 1, NULL, '2026-12-28 05:40:38', '2026-12-28 05:40:38'),
(296, 100047, 100001, '2026-12-30', 'scheduled', 1, NULL, '2026-12-28 05:40:38', '2026-12-28 05:40:38'),
(297, 100047, 100001, '2026-12-31', 'scheduled', 1, NULL, '2026-12-28 05:40:38', '2026-12-28 05:40:38'),
(298, 100047, 100001, '2027-01-01', 'scheduled', 1, NULL, '2026-12-28 05:40:38', '2026-12-28 05:40:38'),
(299, 100047, 100001, '2027-01-02', 'scheduled', 1, NULL, '2026-12-28 05:40:38', '2026-12-28 05:40:38'),
(300, 100049, 100001, '2026-12-28', 'scheduled', 1, NULL, '2026-12-28 05:40:38', '2026-12-28 05:40:38'),
(301, 100049, 100001, '2026-12-29', 'scheduled', 1, NULL, '2026-12-28 05:40:38', '2026-12-28 05:40:38'),
(302, 100049, 100001, '2026-12-30', 'scheduled', 1, NULL, '2026-12-28 05:40:38', '2026-12-28 05:40:38'),
(303, 100049, 100001, '2026-12-31', 'scheduled', 1, NULL, '2026-12-28 05:40:38', '2026-12-28 05:40:38'),
(304, 100049, 100001, '2027-01-01', 'scheduled', 1, NULL, '2026-12-28 05:40:38', '2026-12-28 05:40:38'),
(305, 100049, 100001, '2027-01-02', 'scheduled', 1, NULL, '2026-12-28 05:40:38', '2026-12-28 05:40:38'),
(306, 100001, 100002, '2026-12-29', 'scheduled', 1, NULL, '2026-12-28 05:42:52', '2026-12-28 05:42:52'),
(307, 100001, 100002, '2027-01-02', 'scheduled', 1, NULL, '2026-12-28 06:06:56', '2026-12-28 06:06:56');

-- --------------------------------------------------------

--
-- Table structure for table `shift_preferences`
--

CREATE TABLE `shift_preferences` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `shift_id` bigint UNSIGNED NOT NULL,
  `work_date` date NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `suppliers`
--

CREATE TABLE `suppliers` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `contact_name` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tax_code` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `note` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `suppliers`
--

INSERT INTO `suppliers` (`id`, `name`, `contact_name`, `phone`, `email`, `address`, `tax_code`, `note`, `is_active`, `created_at`, `updated_at`) VALUES
(100001, 'Công ty Thực phẩm Mộc 01', 'Hoàng Minh Tuấn', '0912000001', 'nhacungcap01@example.test', 'Kho hàng khu vực Cầu Giấy, Hà Nội', 'MST-MAU-000001', 'Nhà cung cấp nguyên liệu và vật tư đồ uống', 1, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100002, 'Công ty Thực phẩm An Nhiên 02', 'Vũ Thanh Hương', '0912000002', 'nhacungcap02@example.test', 'Kho hàng khu vực Ba Đình, Hà Nội', 'MST-MAU-000002', 'Nhà cung cấp nguyên liệu và vật tư đồ uống', 1, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100003, 'Công ty Thực phẩm Lá 03', 'Đặng Gia Trung', '0912000003', 'nhacungcap03@example.test', 'Kho hàng khu vực Tây Hồ, Hà Nội', 'MST-MAU-000003', 'Nhà cung cấp nguyên liệu và vật tư đồ uống', 1, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100004, 'Công ty Thực phẩm Hương Phố 04', 'Bùi Thị Mai', '0912000004', 'nhacungcap04@example.test', 'Kho hàng khu vực Hoàn Kiếm, Hà Nội', 'MST-MAU-000004', 'Nhà cung cấp nguyên liệu và vật tư đồ uống', 1, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100005, 'Công ty Thực phẩm Nắng 05', 'Đỗ Quốc Duy', '0912000005', 'nhacungcap05@example.test', 'Kho hàng khu vực Đống Đa, Hà Nội', 'MST-MAU-000005', 'Nhà cung cấp nguyên liệu và vật tư đồ uống', 1, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100006, 'Công ty Thực phẩm Góc Nhỏ 06', 'Ngô Hoài Lan', '0912000006', 'nhacungcap06@example.test', 'Kho hàng khu vực Hai Bà Trưng, Hà Nội', 'MST-MAU-000006', 'Nhà cung cấp nguyên liệu và vật tư đồ uống', 1, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100007, 'Công ty Thực phẩm Ban Mai 07', 'Nguyễn Văn Huy', '0912000007', 'nhacungcap07@example.test', 'Kho hàng khu vực Thanh Xuân, Hà Nội', 'MST-MAU-000007', 'Nhà cung cấp nguyên liệu và vật tư đồ uống', 1, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100008, 'Công ty Thực phẩm Nhà Gỗ 08', 'Trần Ngọc Trâm', '0912000008', 'nhacungcap08@example.test', 'Kho hàng khu vực Hà Đông, Hà Nội', 'MST-MAU-000008', 'Nhà cung cấp nguyên liệu và vật tư đồ uống', 1, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100009, 'Công ty Thực phẩm Sương Mai 09', 'Lê Đức Tú', '0912000009', 'nhacungcap09@example.test', 'Kho hàng khu vực Long Biên, Hà Nội', 'MST-MAU-000009', 'Nhà cung cấp nguyên liệu và vật tư đồ uống', 1, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100010, 'Công ty Thực phẩm Thềm Xưa 10', 'Phạm Hữu Trang', '0912000010', 'nhacungcap10@example.test', 'Kho hàng khu vực Nam Từ Liêm, Hà Nội', 'MST-MAU-000010', 'Nhà cung cấp nguyên liệu và vật tư đồ uống', 1, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100011, 'Công ty Thực phẩm Mộc 11', 'Hoàng Minh Long', '0912000011', 'nhacungcap11@example.test', 'Kho hàng khu vực Cầu Giấy, Hà Nội', 'MST-MAU-000011', 'Nhà cung cấp nguyên liệu và vật tư đồ uống', 1, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100012, 'Công ty Thực phẩm An Nhiên 12', 'Vũ Thanh Linh', '0912000012', 'nhacungcap12@example.test', 'Kho hàng khu vực Ba Đình, Hà Nội', 'MST-MAU-000012', 'Nhà cung cấp nguyên liệu và vật tư đồ uống', 1, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100013, 'Công ty Thực phẩm Lá 13', 'Đặng Gia Việt', '0912000013', 'nhacungcap13@example.test', 'Kho hàng khu vực Tây Hồ, Hà Nội', 'MST-MAU-000013', 'Nhà cung cấp nguyên liệu và vật tư đồ uống', 1, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100014, 'Công ty Thực phẩm Hương Phố 14', 'Bùi Thị Nhung', '0912000014', 'nhacungcap14@example.test', 'Kho hàng khu vực Hoàn Kiếm, Hà Nội', 'MST-MAU-000014', 'Nhà cung cấp nguyên liệu và vật tư đồ uống', 1, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100015, 'Công ty Thực phẩm Nắng 15', 'Đỗ Quốc Kiên', '0912000015', 'nhacungcap15@example.test', 'Kho hàng khu vực Đống Đa, Hà Nội', 'MST-MAU-000015', 'Nhà cung cấp nguyên liệu và vật tư đồ uống', 1, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100016, 'Công ty Thực phẩm Góc Nhỏ 16', 'Ngô Hoài Yến', '0912000016', 'nhacungcap16@example.test', 'Kho hàng khu vực Hai Bà Trưng, Hà Nội', 'MST-MAU-000016', 'Nhà cung cấp nguyên liệu và vật tư đồ uống', 1, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100017, 'Công ty Thực phẩm Ban Mai 17', 'Nguyễn Văn Nam', '0912000017', 'nhacungcap17@example.test', 'Kho hàng khu vực Thanh Xuân, Hà Nội', 'MST-MAU-000017', 'Nhà cung cấp nguyên liệu và vật tư đồ uống', 1, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100018, 'Công ty Thực phẩm Nhà Gỗ 18', 'Trần Ngọc Hà', '0912000018', 'nhacungcap18@example.test', 'Kho hàng khu vực Hà Đông, Hà Nội', 'MST-MAU-000018', 'Nhà cung cấp nguyên liệu và vật tư đồ uống', 1, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100019, 'Công ty Thực phẩm Sương Mai 19', 'Lê Đức Sơn', '0912000019', 'nhacungcap19@example.test', 'Kho hàng khu vực Long Biên, Hà Nội', 'MST-MAU-000019', 'Nhà cung cấp nguyên liệu và vật tư đồ uống', 1, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100020, 'Công ty Thực phẩm Thềm Xưa 20', 'Phạm Hữu My', '0912000020', 'nhacungcap20@example.test', 'Kho hàng khu vực Nam Từ Liêm, Hà Nội', 'MST-MAU-000020', 'Nhà cung cấp nguyên liệu và vật tư đồ uống', 1, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100021, 'Công ty Thực phẩm Mộc 21', 'Hoàng Minh Tùng', '0912000021', 'nhacungcap21@example.test', 'Kho hàng khu vực Cầu Giấy, Hà Nội', 'MST-MAU-000021', 'Nhà cung cấp nguyên liệu và vật tư đồ uống', 1, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100022, 'Công ty Thực phẩm An Nhiên 22', 'Vũ Thanh Vân', '0912000022', 'nhacungcap22@example.test', 'Kho hàng khu vực Ba Đình, Hà Nội', 'MST-MAU-000022', 'Nhà cung cấp nguyên liệu và vật tư đồ uống', 1, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100023, 'Công ty Thực phẩm Lá 23', 'Đặng Gia Phúc', '0912000023', 'nhacungcap23@example.test', 'Kho hàng khu vực Tây Hồ, Hà Nội', 'MST-MAU-000023', 'Nhà cung cấp nguyên liệu và vật tư đồ uống', 1, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100024, 'Công ty Thực phẩm Hương Phố 24', 'Bùi Thị Hiền', '0912000024', 'nhacungcap24@example.test', 'Kho hàng khu vực Hoàn Kiếm, Hà Nội', 'MST-MAU-000024', 'Nhà cung cấp nguyên liệu và vật tư đồ uống', 1, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100025, 'Công ty Thực phẩm Nắng 25', 'Đỗ Quốc Đạt', '0912000025', 'nhacungcap25@example.test', 'Kho hàng khu vực Đống Đa, Hà Nội', 'MST-MAU-000025', 'Nhà cung cấp nguyên liệu và vật tư đồ uống', 1, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100026, 'Công ty Thực phẩm Góc Nhỏ 26', 'Ngô Hoài Nhi', '0912000026', 'nhacungcap26@example.test', 'Kho hàng khu vực Hai Bà Trưng, Hà Nội', 'MST-MAU-000026', 'Nhà cung cấp nguyên liệu và vật tư đồ uống', 1, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100027, 'Công ty Thực phẩm Ban Mai 27', 'Nguyễn Văn Khoa', '0912000027', 'nhacungcap27@example.test', 'Kho hàng khu vực Thanh Xuân, Hà Nội', 'MST-MAU-000027', 'Nhà cung cấp nguyên liệu và vật tư đồ uống', 1, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100028, 'Công ty Thực phẩm Nhà Gỗ 28', 'Trần Ngọc Hạnh', '0912000028', 'nhacungcap28@example.test', 'Kho hàng khu vực Hà Đông, Hà Nội', 'MST-MAU-000028', 'Nhà cung cấp nguyên liệu và vật tư đồ uống', 1, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100029, 'Công ty Thực phẩm Sương Mai 29', 'Lê Đức Phong', '0912000029', 'nhacungcap29@example.test', 'Kho hàng khu vực Long Biên, Hà Nội', 'MST-MAU-000029', 'Nhà cung cấp nguyên liệu và vật tư đồ uống', 1, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100030, 'Công ty Thực phẩm Thềm Xưa 30', 'Phạm Hữu Uyên', '0912000030', 'nhacungcap30@example.test', 'Kho hàng khu vực Nam Từ Liêm, Hà Nội', 'MST-MAU-000030', 'Nhà cung cấp nguyên liệu và vật tư đồ uống', 1, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100031, 'Công ty Thực phẩm Mộc 31', 'Hoàng Minh Tâm', '0912000031', 'nhacungcap31@example.test', 'Kho hàng khu vực Cầu Giấy, Hà Nội', 'MST-MAU-000031', 'Nhà cung cấp nguyên liệu và vật tư đồ uống', 1, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100032, 'Công ty Thực phẩm An Nhiên 32', 'Vũ Thanh Vy', '0912000032', 'nhacungcap32@example.test', 'Kho hàng khu vực Ba Đình, Hà Nội', 'MST-MAU-000032', 'Nhà cung cấp nguyên liệu và vật tư đồ uống', 1, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100033, 'Công ty Thực phẩm Lá 33', 'Đặng Gia Hiếu', '0912000033', 'nhacungcap33@example.test', 'Kho hàng khu vực Tây Hồ, Hà Nội', 'MST-MAU-000033', 'Nhà cung cấp nguyên liệu và vật tư đồ uống', 1, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100034, 'Công ty Thực phẩm Hương Phố 34', 'Bùi Thị Oanh', '0912000034', 'nhacungcap34@example.test', 'Kho hàng khu vực Hoàn Kiếm, Hà Nội', 'MST-MAU-000034', 'Nhà cung cấp nguyên liệu và vật tư đồ uống', 1, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100035, 'Công ty Thực phẩm Nắng 35', 'Đỗ Quốc Bình', '0912000035', 'nhacungcap35@example.test', 'Kho hàng khu vực Đống Đa, Hà Nội', 'MST-MAU-000035', 'Nhà cung cấp nguyên liệu và vật tư đồ uống', 1, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100036, 'Công ty Thực phẩm Góc Nhỏ 36', 'Ngô Hoài Diệp', '0912000036', 'nhacungcap36@example.test', 'Kho hàng khu vực Hai Bà Trưng, Hà Nội', 'MST-MAU-000036', 'Nhà cung cấp nguyên liệu và vật tư đồ uống', 1, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100037, 'Công ty Thực phẩm Ban Mai 37', 'Nguyễn Văn Minh', '0912000037', 'nhacungcap37@example.test', 'Kho hàng khu vực Thanh Xuân, Hà Nội', 'MST-MAU-000037', 'Nhà cung cấp nguyên liệu và vật tư đồ uống', 1, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100038, 'Công ty Thực phẩm Nhà Gỗ 38', 'Trần Ngọc Anh', '0912000038', 'nhacungcap38@example.test', 'Kho hàng khu vực Hà Đông, Hà Nội', 'MST-MAU-000038', 'Nhà cung cấp nguyên liệu và vật tư đồ uống', 1, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100039, 'Công ty Thực phẩm Sương Mai 39', 'Lê Đức Ngọc', '0912000039', 'nhacungcap39@example.test', 'Kho hàng khu vực Long Biên, Hà Nội', 'MST-MAU-000039', 'Nhà cung cấp nguyên liệu và vật tư đồ uống', 1, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100040, 'Công ty Thực phẩm Thềm Xưa 40', 'Phạm Hữu Thanh', '0912000040', 'nhacungcap40@example.test', 'Kho hàng khu vực Nam Từ Liêm, Hà Nội', 'MST-MAU-000040', 'Nhà cung cấp nguyên liệu và vật tư đồ uống', 1, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100041, 'Công ty Thực phẩm Mộc 41', 'Hoàng Minh Quang', '0912000041', 'nhacungcap41@example.test', 'Kho hàng khu vực Cầu Giấy, Hà Nội', 'MST-MAU-000041', 'Nhà cung cấp nguyên liệu và vật tư đồ uống', 1, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100042, 'Công ty Thực phẩm An Nhiên 42', 'Vũ Thanh Hoàng', '0912000042', 'nhacungcap42@example.test', 'Kho hàng khu vực Ba Đình, Hà Nội', 'MST-MAU-000042', 'Nhà cung cấp nguyên liệu và vật tư đồ uống', 1, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100043, 'Công ty Thực phẩm Lá 43', 'Đặng Gia Thu', '0912000043', 'nhacungcap43@example.test', 'Kho hàng khu vực Tây Hồ, Hà Nội', 'MST-MAU-000043', 'Nhà cung cấp nguyên liệu và vật tư đồ uống', 1, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100044, 'Công ty Thực phẩm Hương Phố 44', 'Bùi Thị Đức', '0912000044', 'nhacungcap44@example.test', 'Kho hàng khu vực Hoàn Kiếm, Hà Nội', 'MST-MAU-000044', 'Nhà cung cấp nguyên liệu và vật tư đồ uống', 1, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100045, 'Công ty Thực phẩm Nắng 45', 'Đỗ Quốc Phương', '0912000045', 'nhacungcap45@example.test', 'Kho hàng khu vực Đống Đa, Hà Nội', 'MST-MAU-000045', 'Nhà cung cấp nguyên liệu và vật tư đồ uống', 1, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100046, 'Công ty Thực phẩm Góc Nhỏ 46', 'Ngô Hoài Khánh', '0912000046', 'nhacungcap46@example.test', 'Kho hàng khu vực Hai Bà Trưng, Hà Nội', 'MST-MAU-000046', 'Nhà cung cấp nguyên liệu và vật tư đồ uống', 1, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100047, 'Công ty Thực phẩm Ban Mai 47', 'Nguyễn Văn Gia', '0912000047', 'nhacungcap47@example.test', 'Kho hàng khu vực Thanh Xuân, Hà Nội', 'MST-MAU-000047', 'Nhà cung cấp nguyên liệu và vật tư đồ uống', 1, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100048, 'Công ty Thực phẩm Nhà Gỗ 48', 'Trần Ngọc Bảo', '0912000048', 'nhacungcap48@example.test', 'Kho hàng khu vực Hà Đông, Hà Nội', 'MST-MAU-000048', 'Nhà cung cấp nguyên liệu và vật tư đồ uống', 1, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100049, 'Công ty Thực phẩm Sương Mai 49', 'Lê Đức Hải', '0912000049', 'nhacungcap49@example.test', 'Kho hàng khu vực Long Biên, Hà Nội', 'MST-MAU-000049', 'Nhà cung cấp nguyên liệu và vật tư đồ uống', 1, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100050, 'Công ty Thực phẩm Thềm Xưa 50', 'Phạm Hữu Thảo', '0912000050', 'nhacungcap50@example.test', 'Kho hàng khu vực Nam Từ Liêm, Hà Nội', 'MST-MAU-000050', 'Nhà cung cấp nguyên liệu và vật tư đồ uống', 1, '2026-11-21 02:00:00', '2026-11-21 02:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `supplier_ingredients`
--

CREATE TABLE `supplier_ingredients` (
  `id` bigint UNSIGNED NOT NULL,
  `supplier_id` bigint UNSIGNED NOT NULL,
  `ingredient_id` bigint UNSIGNED NOT NULL,
  `last_unit_cost` decimal(12,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `supplier_ingredients`
--

INSERT INTO `supplier_ingredients` (`id`, `supplier_id`, `ingredient_id`, `last_unit_cost`, `created_at`, `updated_at`) VALUES
(100001, 100001, 100001, 10000.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100002, 100002, 100002, 10000.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100003, 100003, 100003, 10000.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100004, 100004, 100004, 10000.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100005, 100005, 100005, 10000.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100006, 100006, 100006, 10000.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100007, 100007, 100007, 10000.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100008, 100008, 100008, 10000.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100009, 100009, 100009, 10000.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100010, 100010, 100010, 10000.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100011, 100011, 100011, 10000.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100012, 100012, 100012, 10000.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100013, 100013, 100013, 10000.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100014, 100014, 100014, 10000.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100015, 100015, 100015, 10000.00, '2026-11-21 02:00:00', '2026-11-21 02:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('active','inactive','locked') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `remember_token` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pin_code` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `phone`, `status`, `remember_token`, `pin_code`, `created_at`, `updated_at`) VALUES
(1, 'binh', 'dz.thaibinh2305@gmail.com', '2026-11-20 13:41:21', '$2y$12$ZKJR4zsdYqRJib5LCOc90OVGagM4EV9is4JkCMSndbl6JLTJ3u/Ci', '0338484263', 'active', NULL, '290909', '2026-11-20 13:41:21', '2026-11-20 08:01:58'),
(100001, 'Nguyễn Văn Minhr', 'nhanvien001@example.test', '2026-11-21 02:00:00', '$2y$12$R3aOk5FGThDixeVT916Yy.likWgGg7XPnkIedxtQ/259EIXblJbBe', '0338484263', 'active', NULL, '600001', '2026-11-21 02:00:00', '2026-12-28 04:53:26'),
(100002, 'Trần Ngọc Anh', 'nhanvien002@example.test', '2026-11-21 02:00:00', '$2y$12$ysxukPs4x5hIl3esH9lRgOYwzDZvIE1b5NGeizVhQe4sTUJWPLYeW', '0923000002', 'active', NULL, '600002', '2026-11-21 02:00:00', '2026-11-22 04:04:26'),
(100003, 'Lê Đức Ngọc', 'nhanvien003@example.test', '2026-11-21 02:00:00', '$2y$12$R3aOk5FGThDixeVT916Yy.likWgGg7XPnkIedxtQ/259EIXblJbBe', '0923000003', 'active', NULL, '600003', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100004, 'Phạm Hữu Thanh', 'nhanvien004@example.test', '2026-11-21 02:00:00', '$2y$12$pXI0Q9NdcAwMOM50S7LSb.wXk1CxFQQkStzRsa5YTZzmyNbU1x5UC', '09230000042', 'active', NULL, '600004', '2026-11-21 02:00:00', '2026-12-28 04:14:08'),
(100005, 'Hoàng Minh Quang', 'nhanvien005@example.test', '2026-11-21 02:00:00', '$2y$12$R3aOk5FGThDixeVT916Yy.likWgGg7XPnkIedxtQ/259EIXblJbBe', '0923000005', 'active', NULL, '600005', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100006, 'Vũ Thanh Hoàng', 'nhanvien006@example.test', '2026-11-21 02:00:00', '$2y$12$R3aOk5FGThDixeVT916Yy.likWgGg7XPnkIedxtQ/259EIXblJbBe', '09230000063', 'active', NULL, '600006', '2026-11-21 02:00:00', '2026-12-28 04:14:36'),
(100007, 'Đặng Gia Thu', 'nhanvien007@example.test', '2026-11-21 02:00:00', '$2y$12$R3aOk5FGThDixeVT916Yy.likWgGg7XPnkIedxtQ/259EIXblJbBe', '0923000007', 'active', NULL, '600007', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100008, 'Bùi Thị Đức', 'nhanvien008@example.test', '2026-11-21 02:00:00', '$2y$12$R3aOk5FGThDixeVT916Yy.likWgGg7XPnkIedxtQ/259EIXblJbBe', '0923000008', 'active', NULL, '600008', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100009, 'Đỗ Quốc Phương', 'nhanvien009@example.test', '2026-11-21 02:00:00', '$2y$12$R3aOk5FGThDixeVT916Yy.likWgGg7XPnkIedxtQ/259EIXblJbBe', '0923000009', 'active', NULL, '600009', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100010, 'Ngô Hoài Khánh', 'nhanvien010@example.test', '2026-11-21 02:00:00', '$2y$12$R3aOk5FGThDixeVT916Yy.likWgGg7XPnkIedxtQ/259EIXblJbBe', '0923000010', 'active', NULL, '600010', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100011, 'Nguyễn Văn Gia', 'nhanvien011@example.test', '2026-11-21 02:00:00', '$2y$12$R3aOk5FGThDixeVT916Yy.likWgGg7XPnkIedxtQ/259EIXblJbBe', '0923000011', 'active', NULL, '600011', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100012, 'Trần Ngọc Bảo', 'nhanvien012@example.test', '2026-11-21 02:00:00', '$2y$12$R3aOk5FGThDixeVT916Yy.likWgGg7XPnkIedxtQ/259EIXblJbBe', '0923000012', 'active', NULL, '600012', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100013, 'Lê Đức Hải', 'nhanvien013@example.test', '2026-11-21 02:00:00', '$2y$12$R3aOk5FGThDixeVT916Yy.likWgGg7XPnkIedxtQ/259EIXblJbBe', '0923000013', 'active', NULL, '600013', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100014, 'Phạm Hữu Thảo', 'nhanvien014@example.test', '2026-11-21 02:00:00', '$2y$12$R3aOk5FGThDixeVT916Yy.likWgGg7XPnkIedxtQ/259EIXblJbBe', '0923000014', 'active', NULL, '600014', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100015, 'Hoàng Minh Tuấn', 'nhanvien015@example.test', '2026-11-21 02:00:00', '$2y$12$R3aOk5FGThDixeVT916Yy.likWgGg7XPnkIedxtQ/259EIXblJbBe', '0923000015', 'active', NULL, '600015', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100016, 'Vũ Thanh Hương', 'nhanvien016@example.test', '2026-11-21 02:00:00', '$2y$12$R3aOk5FGThDixeVT916Yy.likWgGg7XPnkIedxtQ/259EIXblJbBe', '0923000016', 'active', NULL, '600016', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100017, 'Đặng Gia Trung', 'nhanvien017@example.test', '2026-11-21 02:00:00', '$2y$12$R3aOk5FGThDixeVT916Yy.likWgGg7XPnkIedxtQ/259EIXblJbBe', '0923000017', 'active', NULL, '600017', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100018, 'Bùi Thị Mai', 'nhanvien018@example.test', '2026-11-21 02:00:00', '$2y$12$R3aOk5FGThDixeVT916Yy.likWgGg7XPnkIedxtQ/259EIXblJbBe', '0923000018', 'active', NULL, '600018', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100019, 'Đỗ Quốc Duy', 'nhanvien019@example.test', '2026-11-21 02:00:00', '$2y$12$R3aOk5FGThDixeVT916Yy.likWgGg7XPnkIedxtQ/259EIXblJbBe', '0923000019', 'active', NULL, '600019', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100020, 'Ngô Hoài Lan', 'nhanvien020@example.test', '2026-11-21 02:00:00', '$2y$12$R3aOk5FGThDixeVT916Yy.likWgGg7XPnkIedxtQ/259EIXblJbBe', '0923000020', 'active', NULL, '600020', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100021, 'Nguyễn Văn Huy', 'nhanvien021@example.test', '2026-11-21 02:00:00', '$2y$12$R3aOk5FGThDixeVT916Yy.likWgGg7XPnkIedxtQ/259EIXblJbBe', '0923000021', 'active', NULL, '600021', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100022, 'Trần Ngọc Trâm', 'nhanvien022@example.test', '2026-11-21 02:00:00', '$2y$12$R3aOk5FGThDixeVT916Yy.likWgGg7XPnkIedxtQ/259EIXblJbBe', '0923000022', 'active', NULL, '600022', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100023, 'Lê Đức Tú', 'nhanvien023@example.test', '2026-11-21 02:00:00', '$2y$12$R3aOk5FGThDixeVT916Yy.likWgGg7XPnkIedxtQ/259EIXblJbBe', '0923000023', 'active', NULL, '600023', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100024, 'Phạm Hữu Trang', 'nhanvien024@example.test', '2026-11-21 02:00:00', '$2y$12$R3aOk5FGThDixeVT916Yy.likWgGg7XPnkIedxtQ/259EIXblJbBe', '0923000024', 'active', NULL, '600024', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100025, 'Hoàng Minh Long', 'nhanvien025@example.test', '2026-11-21 02:00:00', '$2y$12$R3aOk5FGThDixeVT916Yy.likWgGg7XPnkIedxtQ/259EIXblJbBe', '0923000025', 'active', NULL, '600025', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100026, 'Vũ Thanh Linh', 'nhanvien026@example.test', '2026-11-21 02:00:00', '$2y$12$R3aOk5FGThDixeVT916Yy.likWgGg7XPnkIedxtQ/259EIXblJbBe', '0923000026', 'active', NULL, '600026', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100027, 'Đặng Gia Việt', 'nhanvien027@example.test', '2026-11-21 02:00:00', '$2y$12$R3aOk5FGThDixeVT916Yy.likWgGg7XPnkIedxtQ/259EIXblJbBe', '0923000027', 'active', NULL, '600027', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100028, 'Bùi Thị Nhung', 'nhanvien028@example.test', '2026-11-21 02:00:00', '$2y$12$R3aOk5FGThDixeVT916Yy.likWgGg7XPnkIedxtQ/259EIXblJbBe', '0923000028', 'active', NULL, '600028', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100029, 'Đỗ Quốc Kiên', 'nhanvien029@example.test', '2026-11-21 02:00:00', '$2y$12$R3aOk5FGThDixeVT916Yy.likWgGg7XPnkIedxtQ/259EIXblJbBe', '0923000029', 'active', NULL, '600029', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100030, 'Ngô Hoài Yến', 'nhanvien030@example.test', '2026-11-21 02:00:00', '$2y$12$R3aOk5FGThDixeVT916Yy.likWgGg7XPnkIedxtQ/259EIXblJbBe', '0923000030', 'active', NULL, '600030', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100031, 'Nguyễn Văn Nam', 'nhanvien031@example.test', '2026-11-21 02:00:00', '$2y$12$R3aOk5FGThDixeVT916Yy.likWgGg7XPnkIedxtQ/259EIXblJbBe', '0923000031', 'active', NULL, '600031', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100032, 'Trần Ngọc Hà', 'nhanvien032@example.test', '2026-11-21 02:00:00', '$2y$12$R3aOk5FGThDixeVT916Yy.likWgGg7XPnkIedxtQ/259EIXblJbBe', '0923000032', 'active', NULL, '600032', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100033, 'Lê Đức Sơn', 'nhanvien033@example.test', '2026-11-21 02:00:00', '$2y$12$R3aOk5FGThDixeVT916Yy.likWgGg7XPnkIedxtQ/259EIXblJbBe', '0923000033', 'active', NULL, '600033', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100034, 'Phạm Hữu My', 'nhanvien034@example.test', '2026-11-21 02:00:00', '$2y$12$R3aOk5FGThDixeVT916Yy.likWgGg7XPnkIedxtQ/259EIXblJbBe', '0923000034', 'active', NULL, '600034', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100035, 'Hoàng Minh Tùng', 'nhanvien035@example.test', '2026-11-21 02:00:00', '$2y$12$R3aOk5FGThDixeVT916Yy.likWgGg7XPnkIedxtQ/259EIXblJbBe', '0923000035', 'active', NULL, '600035', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100036, 'Vũ Thanh Vân', 'nhanvien036@example.test', '2026-11-21 02:00:00', '$2y$12$R3aOk5FGThDixeVT916Yy.likWgGg7XPnkIedxtQ/259EIXblJbBe', '0923000036', 'active', NULL, '600036', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100037, 'Đặng Gia Phúc', 'nhanvien037@example.test', '2026-11-21 02:00:00', '$2y$12$R3aOk5FGThDixeVT916Yy.likWgGg7XPnkIedxtQ/259EIXblJbBe', '0923000037', 'active', NULL, '600037', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100038, 'Bùi Thị Hiền', 'nhanvien038@example.test', '2026-11-21 02:00:00', '$2y$12$R3aOk5FGThDixeVT916Yy.likWgGg7XPnkIedxtQ/259EIXblJbBe', '0923000038', 'active', NULL, '600038', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100039, 'Đỗ Quốc Đạt', 'nhanvien039@example.test', '2026-11-21 02:00:00', '$2y$12$R3aOk5FGThDixeVT916Yy.likWgGg7XPnkIedxtQ/259EIXblJbBe', '0923000039', 'active', NULL, '600039', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100040, 'Ngô Hoài Nhi', 'nhanvien040@example.test', '2026-11-21 02:00:00', '$2y$12$R3aOk5FGThDixeVT916Yy.likWgGg7XPnkIedxtQ/259EIXblJbBe', '0923000040', 'active', NULL, '600040', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100041, 'Nguyễn Văn Khoa', 'nhanvien041@example.test', '2026-11-21 02:00:00', '$2y$12$R3aOk5FGThDixeVT916Yy.likWgGg7XPnkIedxtQ/259EIXblJbBe', '0923000041', 'active', NULL, '600041', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100042, 'Trần Ngọc Hạnh', 'nhanvien042@example.test', '2026-11-21 02:00:00', '$2y$12$R3aOk5FGThDixeVT916Yy.likWgGg7XPnkIedxtQ/259EIXblJbBe', '0923000042', 'active', NULL, '600042', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100043, 'Lê Đức Phong', 'nhanvien043@example.test', '2026-11-21 02:00:00', '$2y$12$R3aOk5FGThDixeVT916Yy.likWgGg7XPnkIedxtQ/259EIXblJbBe', '0923000043', 'active', NULL, '600043', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100044, 'Phạm Hữu Uyên', 'nhanvien044@example.test', '2026-11-21 02:00:00', '$2y$12$R3aOk5FGThDixeVT916Yy.likWgGg7XPnkIedxtQ/259EIXblJbBe', '0923000044', 'active', NULL, '600044', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100045, 'Hoàng Minh Tâm', 'nhanvien045@example.test', '2026-11-21 02:00:00', '$2y$12$R3aOk5FGThDixeVT916Yy.likWgGg7XPnkIedxtQ/259EIXblJbBe', '0923000045', 'active', NULL, '600045', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100046, 'Vũ Thanh Vy', 'nhanvien046@example.test', '2026-11-21 02:00:00', '$2y$12$R3aOk5FGThDixeVT916Yy.likWgGg7XPnkIedxtQ/259EIXblJbBe', '0923000046', 'active', NULL, '600046', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100047, 'Đặng Gia Hiếu', 'nhanvien047@example.test', '2026-11-21 02:00:00', '$2y$12$R3aOk5FGThDixeVT916Yy.likWgGg7XPnkIedxtQ/259EIXblJbBe', '0923000047', 'active', NULL, '600047', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100048, 'Bùi Thị Oanh', 'nhanvien048@example.test', '2026-11-21 02:00:00', '$2y$12$R3aOk5FGThDixeVT916Yy.likWgGg7XPnkIedxtQ/259EIXblJbBe', '0923000048', 'active', NULL, '600048', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100049, 'Đỗ Quốc Bình', 'nhanvien049@example.test', '2026-11-21 02:00:00', '$2y$12$R3aOk5FGThDixeVT916Yy.likWgGg7XPnkIedxtQ/259EIXblJbBe', '0923000049', 'active', NULL, '600049', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100050, 'Ngô Hoài Diệp', 'nhanvien050@example.test', '2026-11-21 02:00:00', '$2y$12$R3aOk5FGThDixeVT916Yy.likWgGg7XPnkIedxtQ/259EIXblJbBe', '0923000050', 'active', NULL, '600050', '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100051, 'Admin - CN001', 'admin001@smartcafe.test', NULL, '$2y$12$EwRbfy1iJ4tSBo916Xg7t.MCalFRmxfIt7wCiGm.jwPjzDAr.7UVy', NULL, 'inactive', NULL, '810001', '2026-11-22 06:01:32', '2026-11-22 03:55:27'),
(100052, 'Admin - CN002', 'admin002@smartcafe.test', NULL, '$2y$12$9t1/ujBE6UR5UfFNVxo2NuCEe7h.pXj6jLMHDKfLAlXZWhRj3Qf7y', NULL, 'inactive', NULL, '810002', '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100053, 'Admin - CN003', 'admin003@smartcafe.test', NULL, '$2y$12$9t1/ujBE6UR5UfFNVxo2NuCEe7h.pXj6jLMHDKfLAlXZWhRj3Qf7y', NULL, 'inactive', NULL, '810003', '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100054, 'Admin - CN004', 'admin004@smartcafe.test', NULL, '$2y$12$9t1/ujBE6UR5UfFNVxo2NuCEe7h.pXj6jLMHDKfLAlXZWhRj3Qf7y', NULL, 'inactive', NULL, '810004', '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100055, 'Admin - CN005', 'admin005@smartcafe.test', NULL, '$2y$12$9t1/ujBE6UR5UfFNVxo2NuCEe7h.pXj6jLMHDKfLAlXZWhRj3Qf7y', NULL, 'inactive', NULL, '810005', '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100056, 'Admin - CN006', 'admin006@smartcafe.test', NULL, '$2y$12$9t1/ujBE6UR5UfFNVxo2NuCEe7h.pXj6jLMHDKfLAlXZWhRj3Qf7y', NULL, 'inactive', NULL, '810006', '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100057, 'Admin - CN007', 'admin007@smartcafe.test', NULL, '$2y$12$9t1/ujBE6UR5UfFNVxo2NuCEe7h.pXj6jLMHDKfLAlXZWhRj3Qf7y', NULL, 'inactive', NULL, '810007', '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100058, 'Admin - CN008', 'admin008@smartcafe.test', NULL, '$2y$12$9t1/ujBE6UR5UfFNVxo2NuCEe7h.pXj6jLMHDKfLAlXZWhRj3Qf7y', NULL, 'inactive', NULL, '810008', '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100059, 'Admin - CN009', 'admin009@smartcafe.test', NULL, '$2y$12$9t1/ujBE6UR5UfFNVxo2NuCEe7h.pXj6jLMHDKfLAlXZWhRj3Qf7y', NULL, 'inactive', NULL, '810009', '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100060, 'Admin - CN010', 'admin010@smartcafe.test', NULL, '$2y$12$9t1/ujBE6UR5UfFNVxo2NuCEe7h.pXj6jLMHDKfLAlXZWhRj3Qf7y', NULL, 'inactive', NULL, '810010', '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100061, 'Admin - CN011', 'admin011@smartcafe.test', NULL, '$2y$12$9t1/ujBE6UR5UfFNVxo2NuCEe7h.pXj6jLMHDKfLAlXZWhRj3Qf7y', NULL, 'inactive', NULL, '810011', '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100062, 'Admin - CN012', 'admin012@smartcafe.test', NULL, '$2y$12$9t1/ujBE6UR5UfFNVxo2NuCEe7h.pXj6jLMHDKfLAlXZWhRj3Qf7y', NULL, 'inactive', NULL, '810012', '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100063, 'Admin - CN013', 'admin013@smartcafe.test', NULL, '$2y$12$9t1/ujBE6UR5UfFNVxo2NuCEe7h.pXj6jLMHDKfLAlXZWhRj3Qf7y', NULL, 'inactive', NULL, '810013', '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100064, 'Admin - CN014', 'admin014@smartcafe.test', NULL, '$2y$12$9t1/ujBE6UR5UfFNVxo2NuCEe7h.pXj6jLMHDKfLAlXZWhRj3Qf7y', NULL, 'inactive', NULL, '810014', '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100065, 'Admin - CN015', 'admin015@smartcafe.test', NULL, '$2y$12$9t1/ujBE6UR5UfFNVxo2NuCEe7h.pXj6jLMHDKfLAlXZWhRj3Qf7y', NULL, 'inactive', NULL, '810015', '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100066, 'Admin - CN016', 'admin016@smartcafe.test', NULL, '$2y$12$9t1/ujBE6UR5UfFNVxo2NuCEe7h.pXj6jLMHDKfLAlXZWhRj3Qf7y', NULL, 'inactive', NULL, '810016', '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100067, 'Admin - CN017', 'admin017@smartcafe.test', NULL, '$2y$12$9t1/ujBE6UR5UfFNVxo2NuCEe7h.pXj6jLMHDKfLAlXZWhRj3Qf7y', NULL, 'inactive', NULL, '810017', '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100068, 'Admin - CN018', 'admin018@smartcafe.test', NULL, '$2y$12$9t1/ujBE6UR5UfFNVxo2NuCEe7h.pXj6jLMHDKfLAlXZWhRj3Qf7y', NULL, 'inactive', NULL, '810018', '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100069, 'Admin - CN019', 'admin019@smartcafe.test', NULL, '$2y$12$9t1/ujBE6UR5UfFNVxo2NuCEe7h.pXj6jLMHDKfLAlXZWhRj3Qf7y', NULL, 'inactive', NULL, '810019', '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100070, 'Admin - CN020', 'admin020@smartcafe.test', NULL, '$2y$12$9t1/ujBE6UR5UfFNVxo2NuCEe7h.pXj6jLMHDKfLAlXZWhRj3Qf7y', NULL, 'inactive', NULL, '810020', '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100071, 'Admin - CN021', 'admin021@smartcafe.test', NULL, '$2y$12$9t1/ujBE6UR5UfFNVxo2NuCEe7h.pXj6jLMHDKfLAlXZWhRj3Qf7y', NULL, 'inactive', NULL, '810021', '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100072, 'Admin - CN022', 'admin022@smartcafe.test', NULL, '$2y$12$9t1/ujBE6UR5UfFNVxo2NuCEe7h.pXj6jLMHDKfLAlXZWhRj3Qf7y', NULL, 'inactive', NULL, '810022', '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100073, 'Admin - CN023', 'admin023@smartcafe.test', NULL, '$2y$12$9t1/ujBE6UR5UfFNVxo2NuCEe7h.pXj6jLMHDKfLAlXZWhRj3Qf7y', NULL, 'inactive', NULL, '810023', '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100074, 'Admin - CN024', 'admin024@smartcafe.test', NULL, '$2y$12$9t1/ujBE6UR5UfFNVxo2NuCEe7h.pXj6jLMHDKfLAlXZWhRj3Qf7y', NULL, 'inactive', NULL, '810024', '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100075, 'Admin - CN025', 'admin025@smartcafe.test', NULL, '$2y$12$9t1/ujBE6UR5UfFNVxo2NuCEe7h.pXj6jLMHDKfLAlXZWhRj3Qf7y', NULL, 'inactive', NULL, '810025', '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100076, 'Admin - CN026', 'admin026@smartcafe.test', NULL, '$2y$12$9t1/ujBE6UR5UfFNVxo2NuCEe7h.pXj6jLMHDKfLAlXZWhRj3Qf7y', NULL, 'inactive', NULL, '810026', '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100077, 'Admin - CN027', 'admin027@smartcafe.test', NULL, '$2y$12$9t1/ujBE6UR5UfFNVxo2NuCEe7h.pXj6jLMHDKfLAlXZWhRj3Qf7y', NULL, 'inactive', NULL, '810027', '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100078, 'Admin - CN028', 'admin028@smartcafe.test', NULL, '$2y$12$9t1/ujBE6UR5UfFNVxo2NuCEe7h.pXj6jLMHDKfLAlXZWhRj3Qf7y', NULL, 'inactive', NULL, '810028', '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100079, 'Admin - CN029', 'admin029@smartcafe.test', NULL, '$2y$12$9t1/ujBE6UR5UfFNVxo2NuCEe7h.pXj6jLMHDKfLAlXZWhRj3Qf7y', NULL, 'inactive', NULL, '810029', '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100080, 'Admin - CN030', 'admin030@smartcafe.test', NULL, '$2y$12$9t1/ujBE6UR5UfFNVxo2NuCEe7h.pXj6jLMHDKfLAlXZWhRj3Qf7y', NULL, 'inactive', NULL, '810030', '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100081, 'Admin - CN031', 'admin031@smartcafe.test', NULL, '$2y$12$9t1/ujBE6UR5UfFNVxo2NuCEe7h.pXj6jLMHDKfLAlXZWhRj3Qf7y', NULL, 'inactive', NULL, '810031', '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100082, 'Admin - CN032', 'admin032@smartcafe.test', NULL, '$2y$12$9t1/ujBE6UR5UfFNVxo2NuCEe7h.pXj6jLMHDKfLAlXZWhRj3Qf7y', NULL, 'inactive', NULL, '810032', '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100083, 'Admin - CN033', 'admin033@smartcafe.test', NULL, '$2y$12$9t1/ujBE6UR5UfFNVxo2NuCEe7h.pXj6jLMHDKfLAlXZWhRj3Qf7y', NULL, 'inactive', NULL, '810033', '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100084, 'Admin - CN034', 'admin034@smartcafe.test', NULL, '$2y$12$9t1/ujBE6UR5UfFNVxo2NuCEe7h.pXj6jLMHDKfLAlXZWhRj3Qf7y', NULL, 'inactive', NULL, '810034', '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100085, 'Admin - CN035', 'admin035@smartcafe.test', NULL, '$2y$12$9t1/ujBE6UR5UfFNVxo2NuCEe7h.pXj6jLMHDKfLAlXZWhRj3Qf7y', NULL, 'inactive', NULL, '810035', '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100086, 'Admin - CN036', 'admin036@smartcafe.test', NULL, '$2y$12$9t1/ujBE6UR5UfFNVxo2NuCEe7h.pXj6jLMHDKfLAlXZWhRj3Qf7y', NULL, 'inactive', NULL, '810036', '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100087, 'Admin - CN037', 'admin037@smartcafe.test', NULL, '$2y$12$9t1/ujBE6UR5UfFNVxo2NuCEe7h.pXj6jLMHDKfLAlXZWhRj3Qf7y', NULL, 'inactive', NULL, '810037', '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100088, 'Admin - CN038', 'admin038@smartcafe.test', NULL, '$2y$12$9t1/ujBE6UR5UfFNVxo2NuCEe7h.pXj6jLMHDKfLAlXZWhRj3Qf7y', NULL, 'inactive', NULL, '810038', '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100089, 'Admin - CN039', 'admin039@smartcafe.test', NULL, '$2y$12$9t1/ujBE6UR5UfFNVxo2NuCEe7h.pXj6jLMHDKfLAlXZWhRj3Qf7y', NULL, 'inactive', NULL, '810039', '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100090, 'Admin - CN040', 'admin040@smartcafe.test', NULL, '$2y$12$9t1/ujBE6UR5UfFNVxo2NuCEe7h.pXj6jLMHDKfLAlXZWhRj3Qf7y', NULL, 'inactive', NULL, '810040', '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100091, 'Admin - CN041', 'admin041@smartcafe.test', NULL, '$2y$12$9t1/ujBE6UR5UfFNVxo2NuCEe7h.pXj6jLMHDKfLAlXZWhRj3Qf7y', NULL, 'inactive', NULL, '810041', '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100092, 'Admin - CN042', 'admin042@smartcafe.test', NULL, '$2y$12$9t1/ujBE6UR5UfFNVxo2NuCEe7h.pXj6jLMHDKfLAlXZWhRj3Qf7y', NULL, 'inactive', NULL, '810042', '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100093, 'Admin - CN043', 'admin043@smartcafe.test', NULL, '$2y$12$9t1/ujBE6UR5UfFNVxo2NuCEe7h.pXj6jLMHDKfLAlXZWhRj3Qf7y', NULL, 'inactive', NULL, '810043', '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100094, 'Admin - CN044', 'admin044@smartcafe.test', NULL, '$2y$12$9t1/ujBE6UR5UfFNVxo2NuCEe7h.pXj6jLMHDKfLAlXZWhRj3Qf7y', NULL, 'inactive', NULL, '810044', '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100095, 'Admin - CN045', 'admin045@smartcafe.test', NULL, '$2y$12$9t1/ujBE6UR5UfFNVxo2NuCEe7h.pXj6jLMHDKfLAlXZWhRj3Qf7y', NULL, 'inactive', NULL, '810045', '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100096, 'Admin - CN046', 'admin046@smartcafe.test', NULL, '$2y$12$9t1/ujBE6UR5UfFNVxo2NuCEe7h.pXj6jLMHDKfLAlXZWhRj3Qf7y', NULL, 'inactive', NULL, '810046', '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100097, 'Admin - CN047', 'admin047@smartcafe.test', NULL, '$2y$12$9t1/ujBE6UR5UfFNVxo2NuCEe7h.pXj6jLMHDKfLAlXZWhRj3Qf7y', NULL, 'inactive', NULL, '810047', '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100098, 'Admin - CN048', 'admin048@smartcafe.test', NULL, '$2y$12$9t1/ujBE6UR5UfFNVxo2NuCEe7h.pXj6jLMHDKfLAlXZWhRj3Qf7y', NULL, 'inactive', NULL, '810048', '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100099, 'Admin - CN049', 'admin049@smartcafe.test', NULL, '$2y$12$9t1/ujBE6UR5UfFNVxo2NuCEe7h.pXj6jLMHDKfLAlXZWhRj3Qf7y', NULL, 'inactive', NULL, '810049', '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100100, 'Admin - CN050', 'admin050@smartcafe.test', NULL, '$2y$12$9t1/ujBE6UR5UfFNVxo2NuCEe7h.pXj6jLMHDKfLAlXZWhRj3Qf7y', NULL, 'inactive', NULL, '810050', '2026-11-22 06:01:32', '2026-11-22 06:01:32');

-- --------------------------------------------------------

--
-- Table structure for table `user_roles`
--

CREATE TABLE `user_roles` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `role_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_roles`
--

INSERT INTO `user_roles` (`id`, `user_id`, `role_id`, `created_at`, `updated_at`) VALUES
(1, 1, 1, '2026-11-20 13:42:03', '2026-11-20 13:42:03'),
(100002, 100002, 2, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100003, 100003, 2, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100005, 100005, 2, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100007, 100007, 2, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100008, 100008, 3, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100009, 100009, 2, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100010, 100010, 3, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100011, 100011, 2, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100012, 100012, 3, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100013, 100013, 2, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100014, 100014, 3, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100015, 100015, 2, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100016, 100016, 3, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100017, 100017, 2, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100018, 100018, 3, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100019, 100019, 2, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100020, 100020, 3, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100021, 100021, 2, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100022, 100022, 3, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100023, 100023, 2, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100024, 100024, 3, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100025, 100025, 2, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100026, 100026, 3, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100027, 100027, 2, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100028, 100028, 3, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100029, 100029, 2, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100030, 100030, 3, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100031, 100031, 2, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100032, 100032, 3, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100033, 100033, 2, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100034, 100034, 3, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100035, 100035, 2, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100036, 100036, 3, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100037, 100037, 2, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100038, 100038, 3, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100039, 100039, 2, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100040, 100040, 3, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100041, 100041, 2, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100042, 100042, 3, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100043, 100043, 2, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100044, 100044, 3, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100045, 100045, 2, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100046, 100046, 3, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100047, 100047, 2, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100048, 100048, 3, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100049, 100049, 2, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100050, 100050, 3, '2026-11-21 02:00:00', '2026-11-21 02:00:00'),
(100051, 100051, 1, '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100052, 100052, 1, '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100053, 100053, 1, '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100054, 100054, 1, '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100055, 100055, 1, '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100056, 100056, 1, '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100057, 100057, 1, '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100058, 100058, 1, '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100059, 100059, 1, '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100060, 100060, 1, '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100061, 100061, 1, '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100062, 100062, 1, '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100063, 100063, 1, '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100064, 100064, 1, '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100065, 100065, 1, '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100066, 100066, 1, '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100067, 100067, 1, '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100068, 100068, 1, '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100069, 100069, 1, '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100070, 100070, 1, '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100071, 100071, 1, '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100072, 100072, 1, '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100073, 100073, 1, '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100074, 100074, 1, '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100075, 100075, 1, '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100076, 100076, 1, '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100077, 100077, 1, '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100078, 100078, 1, '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100079, 100079, 1, '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100080, 100080, 1, '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100081, 100081, 1, '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100082, 100082, 1, '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100083, 100083, 1, '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100084, 100084, 1, '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100085, 100085, 1, '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100086, 100086, 1, '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100087, 100087, 1, '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100088, 100088, 1, '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100089, 100089, 1, '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100090, 100090, 1, '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100091, 100091, 1, '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100092, 100092, 1, '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100093, 100093, 1, '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100094, 100094, 1, '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100095, 100095, 1, '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100096, 100096, 1, '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100097, 100097, 1, '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100098, 100098, 1, '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100099, 100099, 1, '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100100, 100100, 1, '2026-11-22 06:01:32', '2026-11-22 06:01:32'),
(100115, 100004, 3, '2026-12-28 04:14:08', '2026-12-28 04:14:08'),
(100116, 100006, 3, '2026-12-28 04:14:36', '2026-12-28 04:14:36'),
(100121, 100001, 3, '2026-12-28 04:53:26', '2026-12-28 04:53:26');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_att_assignment` (`shift_assignment_id`),
  ADD KEY `idx_att_user_date` (`user_id`,`work_date`),
  ADD KEY `idx_att_date` (`work_date`),
  ADD KEY `idx_att_status_date` (`status`,`work_date`),
  ADD KEY `idx_att_shift` (`shift_id`),
  ADD KEY `idx_att_approver` (`approved_by`);

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_audit_entity` (`entity_type`,`entity_id`),
  ADD KEY `idx_audit_user` (`user_id`);

--
-- Indexes for table `barista_order_state`
--
ALTER TABLE `barista_order_state`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_barista_order` (`order_id`),
  ADD KEY `idx_preparation_status` (`preparation_status`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- Indexes for table `cafe_tables`
--
ALTER TABLE `cafe_tables`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `table_number` (`table_number`),
  ADD UNIQUE KEY `qr_token` (`qr_token`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ingredients`
--
ALTER TABLE `ingredients`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_ingredients_barcode` (`barcode`);

--
-- Indexes for table `inventory`
--
ALTER TABLE `inventory`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_inventory_ingredient` (`ingredient_id`),
  ADD KEY `idx_bi_ingredient` (`ingredient_id`);

--
-- Indexes for table `inventory_transactions`
--
ALTER TABLE `inventory_transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_inventory_ingredient` (`ingredient_id`),
  ADD KEY `idx_inventory_order_item` (`order_item_id`),
  ADD KEY `fk_inventory_user` (`user_id`),
  ADD KEY `idx_it_date` (`created_at`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `option_groups`
--
ALTER TABLE `option_groups`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `option_values`
--
ALTER TABLE `option_values`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_option_value` (`option_group_id`,`name`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_code` (`order_code`),
  ADD KEY `idx_orders_status_created` (`status`,`created_at`),
  ADD KEY `idx_orders_table` (`table_id`),
  ADD KEY `idx_orders_user` (`user_id`);

--
-- Indexes for table `order_discounts`
--
ALTER TABLE `order_discounts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_discounts_order` (`order_id`),
  ADD KEY `idx_discounts_promotion_status` (`promotion_id`,`status`),
  ADD KEY `fk_discounts_order_item` (`order_item_id`),
  ADD KEY `fk_discounts_user` (`applied_by`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_order_items_order` (`order_id`),
  ADD KEY `idx_order_items_status` (`status`),
  ADD KEY `idx_order_items_variant` (`product_variant_id`);

--
-- Indexes for table `order_item_options`
--
ALTER TABLE `order_item_options`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_item_options_item` (`order_item_id`),
  ADD KEY `fk_item_options_value` (`option_value_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `payment_code` (`payment_code`),
  ADD UNIQUE KEY `uq_payment_provider_txn` (`provider`,`provider_transaction_id`),
  ADD KEY `idx_payments_order` (`order_id`),
  ADD KEY `idx_payments_status` (`status`);

--
-- Indexes for table `payment_events`
--
ALTER TABLE `payment_events`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_provider_event` (`provider`,`event_id`),
  ADD KEY `fk_payment_events_payment` (`payment_id`);

--
-- Indexes for table `payrolls`
--
ALTER TABLE `payrolls`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_payroll_period` (`period_start`,`period_end`),
  ADD KEY `idx_payroll_approver` (`approved_by`);

--
-- Indexes for table `payroll_attendance`
--
ALTER TABLE `payroll_attendance`
  ADD PRIMARY KEY (`payroll_item_id`,`attendance_id`),
  ADD UNIQUE KEY `uq_pa_attendance` (`attendance_id`);

--
-- Indexes for table `payroll_items`
--
ALTER TABLE `payroll_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_products_category` (`category_id`);

--
-- Indexes for table `product_option_groups`
--
ALTER TABLE `product_option_groups`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_product_option_group` (`product_id`,`option_group_id`),
  ADD KEY `fk_pog_option_group` (`option_group_id`);

--
-- Indexes for table `product_variants`
--
ALTER TABLE `product_variants`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_product_variant` (`product_id`,`name`);

--
-- Indexes for table `promotions`
--
ALTER TABLE `promotions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`),
  ADD KEY `idx_promotions_active_dates` (`is_active`,`start_at`,`end_at`),
  ADD KEY `fk_promotions_creator` (`created_by`);

--
-- Indexes for table `promotion_products`
--
ALTER TABLE `promotion_products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_promotion_product` (`promotion_id`,`product_id`),
  ADD KEY `fk_promotion_products_product` (`product_id`);

--
-- Indexes for table `purchase_invoices`
--
ALTER TABLE `purchase_invoices`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_pi_code` (`invoice_code`),
  ADD KEY `idx_pi_supplier` (`supplier_id`),
  ADD KEY `idx_pi_date` (`invoice_date`),
  ADD KEY `idx_pi_created_by` (`created_by`);

--
-- Indexes for table `purchase_invoice_items`
--
ALTER TABLE `purchase_invoice_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_pii_invoice` (`purchase_invoice_id`),
  ADD KEY `idx_pii_ingredient` (`ingredient_id`);

--
-- Indexes for table `recipes`
--
ALTER TABLE `recipes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_recipe_ingredient` (`product_variant_id`,`ingredient_id`),
  ADD KEY `fk_recipes_ingredient` (`ingredient_id`);

--
-- Indexes for table `recipes_backup_before_test`
--

--
-- Indexes for table `refresh_tokens`
--
ALTER TABLE `refresh_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `token_hash` (`token_hash`),
  ADD KEY `idx_refresh_user` (`user_id`);

--
-- Indexes for table `revenue_targets`
--
ALTER TABLE `revenue_targets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_kpi_period` (`start_date`,`end_date`),
  ADD KEY `idx_kpi_status` (`status`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `role_hourly_rates`
--
ALTER TABLE `role_hourly_rates`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_rate_role_start` (`role_id`,`effective_from`);

--
-- Indexes for table `shifts`
--
ALTER TABLE `shifts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `shift_assignments`
--
ALTER TABLE `shift_assignments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_sa_user_shift_date` (`user_id`,`shift_id`,`work_date`),
  ADD KEY `idx_sa_date` (`work_date`),
  ADD KEY `shift_id` (`shift_id`),
  ADD KEY `assigned_by` (`assigned_by`);

--
-- Indexes for table `shift_preferences`
--
ALTER TABLE `shift_preferences`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_pref` (`user_id`,`shift_id`,`work_date`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `shift_id` (`shift_id`);

--
-- Indexes for table `suppliers`
--
ALTER TABLE `suppliers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `supplier_ingredients`
--
ALTER TABLE `supplier_ingredients`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_supplier_ingredient` (`supplier_id`,`ingredient_id`),
  ADD KEY `idx_si_ingredient` (`ingredient_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_users_status` (`status`),
  ADD KEY `idx_users_phone` (`phone`);

--
-- Indexes for table `user_roles`
--
ALTER TABLE `user_roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_user_role` (`user_id`,`role_id`),
  ADD KEY `fk_user_roles_role` (`role_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `attendance`
--
ALTER TABLE `attendance`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=100051;

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `barista_order_state`
--
ALTER TABLE `barista_order_state`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `cafe_tables`
--
ALTER TABLE `cafe_tables`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=100051;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=100051;

--
-- AUTO_INCREMENT for table `ingredients`
--
ALTER TABLE `ingredients`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=100051;

--
-- AUTO_INCREMENT for table `inventory`
--
ALTER TABLE `inventory`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=100052;

--
-- AUTO_INCREMENT for table `inventory_transactions`
--
ALTER TABLE `inventory_transactions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=100052;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `option_groups`
--
ALTER TABLE `option_groups`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=100051;

--
-- AUTO_INCREMENT for table `option_values`
--
ALTER TABLE `option_values`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=100058;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10302675;

--
-- AUTO_INCREMENT for table `order_discounts`
--
ALTER TABLE `order_discounts`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=100051;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=100057;

--
-- AUTO_INCREMENT for table `order_item_options`
--
ALTER TABLE `order_item_options`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=100059;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9735213;

--
-- AUTO_INCREMENT for table `payment_events`
--
ALTER TABLE `payment_events`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=100051;

--
-- AUTO_INCREMENT for table `payrolls`
--
ALTER TABLE `payrolls`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=100051;

--
-- AUTO_INCREMENT for table `payroll_items`
--
ALTER TABLE `payroll_items`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=100051;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=100051;

--
-- AUTO_INCREMENT for table `product_option_groups`
--
ALTER TABLE `product_option_groups`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=100088;

--
-- AUTO_INCREMENT for table `product_variants`
--
ALTER TABLE `product_variants`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=100051;

--
-- AUTO_INCREMENT for table `promotions`
--
ALTER TABLE `promotions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=100051;

--
-- AUTO_INCREMENT for table `promotion_products`
--
ALTER TABLE `promotion_products`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=100051;

--
-- AUTO_INCREMENT for table `purchase_invoices`
--
ALTER TABLE `purchase_invoices`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=100051;

--
-- AUTO_INCREMENT for table `purchase_invoice_items`
--
ALTER TABLE `purchase_invoice_items`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=100051;

--
-- AUTO_INCREMENT for table `recipes`
--
ALTER TABLE `recipes`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=100090;

--
-- AUTO_INCREMENT for table `recipes_backup_before_test`
--

--
-- AUTO_INCREMENT for table `refresh_tokens`
--
ALTER TABLE `refresh_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `revenue_targets`
--
ALTER TABLE `revenue_targets`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9200551;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `role_hourly_rates`
--
ALTER TABLE `role_hourly_rates`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `shifts`
--
ALTER TABLE `shifts`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=100051;

--
-- AUTO_INCREMENT for table `shift_assignments`
--
ALTER TABLE `shift_assignments`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=308;

--
-- AUTO_INCREMENT for table `shift_preferences`
--
ALTER TABLE `shift_preferences`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=100051;

--
-- AUTO_INCREMENT for table `supplier_ingredients`
--
ALTER TABLE `supplier_ingredients`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=100051;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=100114;

--
-- AUTO_INCREMENT for table `user_roles`
--
ALTER TABLE `user_roles`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=100122;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `attendance`
--
ALTER TABLE `attendance`
  ADD CONSTRAINT `fk_att_approver` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_att_assignment` FOREIGN KEY (`shift_assignment_id`) REFERENCES `shift_assignments` (`id`),
  ADD CONSTRAINT `fk_att_shift` FOREIGN KEY (`shift_id`) REFERENCES `shifts` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_att_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD CONSTRAINT `fk_audit_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `inventory`
--
ALTER TABLE `inventory`
  ADD CONSTRAINT `fk_bi_ingredient` FOREIGN KEY (`ingredient_id`) REFERENCES `ingredients` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `inventory_transactions`
--
ALTER TABLE `inventory_transactions`
  ADD CONSTRAINT `fk_inventory_ingredient` FOREIGN KEY (`ingredient_id`) REFERENCES `ingredients` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `fk_inventory_order_item` FOREIGN KEY (`order_item_id`) REFERENCES `order_items` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_inventory_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `option_values`
--
ALTER TABLE `option_values`
  ADD CONSTRAINT `fk_option_values_group` FOREIGN KEY (`option_group_id`) REFERENCES `option_groups` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_orders_table` FOREIGN KEY (`table_id`) REFERENCES `cafe_tables` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_orders_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `order_discounts`
--
ALTER TABLE `order_discounts`
  ADD CONSTRAINT `fk_discounts_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `fk_discounts_order_item` FOREIGN KEY (`order_item_id`) REFERENCES `order_items` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_discounts_promotion` FOREIGN KEY (`promotion_id`) REFERENCES `promotions` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_discounts_user` FOREIGN KEY (`applied_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `fk_order_items_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `fk_order_items_variant` FOREIGN KEY (`product_variant_id`) REFERENCES `product_variants` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `order_item_options`
--
ALTER TABLE `order_item_options`
  ADD CONSTRAINT `fk_item_options_item` FOREIGN KEY (`order_item_id`) REFERENCES `order_items` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_item_options_value` FOREIGN KEY (`option_value_id`) REFERENCES `option_values` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `fk_payments_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `payment_events`
--
ALTER TABLE `payment_events`
  ADD CONSTRAINT `fk_payment_events_payment` FOREIGN KEY (`payment_id`) REFERENCES `payments` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `payrolls`
--
ALTER TABLE `payrolls`
  ADD CONSTRAINT `fk_payroll_approver` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `payroll_attendance`
--
ALTER TABLE `payroll_attendance`
  ADD CONSTRAINT `payroll_attendance_ibfk_1` FOREIGN KEY (`payroll_item_id`) REFERENCES `payroll_items` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `payroll_attendance_ibfk_2` FOREIGN KEY (`attendance_id`) REFERENCES `attendance` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `fk_products_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `product_option_groups`
--
ALTER TABLE `product_option_groups`
  ADD CONSTRAINT `fk_pog_option_group` FOREIGN KEY (`option_group_id`) REFERENCES `option_groups` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_pog_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_variants`
--
ALTER TABLE `product_variants`
  ADD CONSTRAINT `fk_variants_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `promotions`
--
ALTER TABLE `promotions`
  ADD CONSTRAINT `fk_promotions_creator` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `promotion_products`
--
ALTER TABLE `promotion_products`
  ADD CONSTRAINT `fk_promotion_products_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_promotion_products_promotion` FOREIGN KEY (`promotion_id`) REFERENCES `promotions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `purchase_invoices`
--
ALTER TABLE `purchase_invoices`
  ADD CONSTRAINT `fk_pi_supplier` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `fk_pi_user` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `purchase_invoice_items`
--
ALTER TABLE `purchase_invoice_items`
  ADD CONSTRAINT `fk_pii_ingredient` FOREIGN KEY (`ingredient_id`) REFERENCES `ingredients` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `fk_pii_invoice` FOREIGN KEY (`purchase_invoice_id`) REFERENCES `purchase_invoices` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `recipes`
--
ALTER TABLE `recipes`
  ADD CONSTRAINT `fk_recipes_ingredient` FOREIGN KEY (`ingredient_id`) REFERENCES `ingredients` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `fk_recipes_variant` FOREIGN KEY (`product_variant_id`) REFERENCES `product_variants` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `refresh_tokens`
--
ALTER TABLE `refresh_tokens`
  ADD CONSTRAINT `fk_refresh_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `role_hourly_rates`
--
ALTER TABLE `role_hourly_rates`
  ADD CONSTRAINT `fk_rate_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `shift_assignments`
--
ALTER TABLE `shift_assignments`
  ADD CONSTRAINT `shift_assignments_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `shift_assignments_ibfk_3` FOREIGN KEY (`shift_id`) REFERENCES `shifts` (`id`),
  ADD CONSTRAINT `shift_assignments_ibfk_4` FOREIGN KEY (`assigned_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `shift_preferences`
--
ALTER TABLE `shift_preferences`
  ADD CONSTRAINT `shift_preferences_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `shift_preferences_ibfk_3` FOREIGN KEY (`shift_id`) REFERENCES `shifts` (`id`);

--
-- Constraints for table `supplier_ingredients`
--
ALTER TABLE `supplier_ingredients`
  ADD CONSTRAINT `fk_si_ingredient` FOREIGN KEY (`ingredient_id`) REFERENCES `ingredients` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `fk_si_supplier` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `user_roles`
--
ALTER TABLE `user_roles`
  ADD CONSTRAINT `fk_user_roles_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_user_roles_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;


-- ======================================================


/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
