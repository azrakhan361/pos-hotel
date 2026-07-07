-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 25, 2026 at 06:53 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `hotel_pos_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Tea & Beverages', 'active', '2026-06-23 11:44:10', '2026-06-23 11:44:10'),
(2, 'Breakfast', 'active', '2026-06-23 11:44:10', '2026-06-23 11:44:10'),
(3, 'Lunch', 'active', '2026-06-23 11:44:10', '2026-06-23 11:44:10'),
(4, 'Dinner', 'active', '2026-06-23 11:44:10', '2026-06-23 11:44:10'),
(5, 'Snacks', 'active', '2026-06-23 11:44:10', '2026-06-23 11:44:10'),
(6, 'Desserts', 'active', '2026-06-23 11:44:10', '2026-06-23 11:44:10'),
(7, 'bar b q', 'active', '2026-06-24 02:51:38', '2026-06-24 02:51:50');

-- --------------------------------------------------------

--
-- Table structure for table `expenses`
--

CREATE TABLE `expenses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `category` varchar(255) DEFAULT NULL,
  `date` date NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `expenses`
--

INSERT INTO `expenses` (`id`, `title`, `amount`, `category`, `date`, `description`, `created_at`, `updated_at`) VALUES
(1, 'new table', 30000.00, 'furniture', '2026-06-24', NULL, '2026-06-24 02:52:46', '2026-06-24 02:52:46');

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
-- Table structure for table `hotel_tables`
--

CREATE TABLE `hotel_tables` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `capacity` int(11) NOT NULL DEFAULT 4,
  `status` varchar(255) NOT NULL DEFAULT 'available',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `hotel_tables`
--

INSERT INTO `hotel_tables` (`id`, `name`, `capacity`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Table 1', 4, 'occupied', '2026-06-23 11:44:10', '2026-06-24 03:17:51'),
(2, 'Table 2', 4, 'available', '2026-06-23 11:44:10', '2026-06-24 12:59:43'),
(3, 'Table 3', 4, 'available', '2026-06-23 11:44:10', '2026-06-23 11:44:10'),
(4, 'Table 4', 4, 'available', '2026-06-23 11:44:10', '2026-06-23 11:44:10'),
(5, 'Table 5', 4, 'available', '2026-06-23 11:44:10', '2026-06-23 11:44:10'),
(6, 'Table 6', 4, 'available', '2026-06-23 11:44:10', '2026-06-23 11:44:10'),
(7, 'Table 7', 4, 'available', '2026-06-23 11:44:10', '2026-06-23 11:44:10'),
(8, 'Table 8', 4, 'available', '2026-06-23 11:44:10', '2026-06-24 03:03:36'),
(9, 'Table 9', 4, 'available', '2026-06-23 11:44:10', '2026-06-23 11:44:10'),
(10, 'Table 10', 4, 'available', '2026-06-23 11:44:10', '2026-06-23 11:44:10'),
(11, 'VIP Room', 8, 'available', '2026-06-23 11:44:10', '2026-06-23 11:44:10'),
(12, 'Banquet Hall', 50, 'available', '2026-06-23 11:44:10', '2026-06-23 11:44:10');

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
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2026_06_23_153457_create_categories_table', 1),
(6, '2026_06_23_153513_create_products_table', 1),
(7, '2026_06_23_153530_create_hotel_tables_table', 1),
(8, '2026_06_23_153554_create_orders_table', 1),
(9, '2026_06_23_153612_create_order_items_table', 1),
(10, '2026_06_23_153629_create_expenses_table', 1),
(11, '2026_06_23_153645_create_staff_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `invoice_no` varchar(255) NOT NULL,
  `table_id` bigint(20) UNSIGNED DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `subtotal` decimal(10,2) NOT NULL DEFAULT 0.00,
  `discount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `tax` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total` decimal(10,2) NOT NULL DEFAULT 0.00,
  `paid_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `change_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `payment_method` varchar(255) NOT NULL DEFAULT 'cash',
  `note` text DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'completed',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `invoice_no`, `table_id`, `user_id`, `subtotal`, `discount`, `tax`, `total`, `paid_amount`, `change_amount`, `payment_method`, `note`, `status`, `created_at`, `updated_at`) VALUES
(1, 'INV-20260623-3264', NULL, 1, 1130.00, 0.00, 0.00, 1130.00, 3000.00, 1870.00, 'cash', NULL, 'completed', '2026-06-23 12:08:16', '2026-06-23 12:08:16'),
(2, 'INV-20260623-2609', NULL, 1, 1210.00, 0.00, 0.00, 1210.00, 3000.00, 1790.00, 'cash', NULL, 'completed', '2026-06-23 12:10:02', '2026-06-23 12:10:02'),
(3, 'INV-20260624-0712', NULL, 1, 1410.00, 0.00, 0.00, 1410.00, 1500.00, 90.00, 'cash', NULL, 'completed', '2026-06-24 02:33:15', '2026-06-24 02:33:15'),
(4, 'INV-20260624-2475', 8, 1, 490.00, 0.00, 0.00, 490.00, 490.00, 0.00, 'online', NULL, 'completed', '2026-06-24 03:03:36', '2026-06-24 03:03:36'),
(5, 'INV-20260624-1416', NULL, 1, 630.00, 0.00, 0.00, 630.00, 700.00, 70.00, 'cash', NULL, 'completed', '2026-06-24 05:30:17', '2026-06-24 05:30:17'),
(6, 'INV-20260624-0321', NULL, 1, 550.00, 0.00, 0.00, 550.00, 600.00, 50.00, 'cash', NULL, 'completed', '2026-06-24 05:33:08', '2026-06-24 05:33:08'),
(7, 'INV-20260624-9981', NULL, 1, 370.00, 0.00, 0.00, 370.00, 500.00, 130.00, 'cash', NULL, 'completed', '2026-06-24 05:38:16', '2026-06-24 05:38:16'),
(8, 'INV-20260624-2712', 2, 1, 1150.00, 0.00, 0.00, 1150.00, 1500.00, 350.00, 'cash', NULL, 'completed', '2026-06-24 12:59:43', '2026-06-24 12:59:43'),
(9, 'INV-20260624-8318', NULL, 1, 430.00, 0.00, 0.00, 430.00, 500.00, 70.00, 'cash', NULL, 'completed', '2026-06-24 13:07:01', '2026-06-24 13:07:01'),
(10, 'INV-20260624-5395', NULL, 1, 720.00, 0.00, 0.00, 720.00, 1000.00, 280.00, 'cash', NULL, 'completed', '2026-06-24 13:14:22', '2026-06-24 13:14:22'),
(11, 'INV-20260624-1111', NULL, 1, 2760.00, 0.00, 0.00, 2760.00, 3000.00, 240.00, 'cash', NULL, 'completed', '2026-06-24 13:30:48', '2026-06-24 13:30:48'),
(12, 'INV-20260625-1577', NULL, 1, 1470.00, 0.00, 0.00, 1470.00, 1500.00, 30.00, 'cash', NULL, 'completed', '2026-06-25 10:52:40', '2026-06-25 10:52:40'),
(13, 'INV-20260625-1463', NULL, 1, 1150.00, 0.00, 0.00, 1150.00, 1200.00, 50.00, 'cash', NULL, 'completed', '2026-06-25 10:54:22', '2026-06-25 10:54:22'),
(14, 'INV-20260625-5363', NULL, 1, 900.00, 0.00, 0.00, 900.00, 1000.00, 100.00, 'cash', NULL, 'completed', '2026-06-25 10:56:37', '2026-06-25 10:56:37'),
(15, 'INV-20260625-5294', NULL, 1, 1010.00, 0.00, 0.00, 1010.00, 1100.00, 90.00, 'cash', NULL, 'completed', '2026-06-25 11:02:12', '2026-06-25 11:02:12'),
(16, 'INV-20260625-4277', NULL, 1, 570.00, 0.00, 0.00, 570.00, 600.00, 30.00, 'cash', NULL, 'completed', '2026-06-25 11:03:35', '2026-06-25 11:03:35'),
(17, 'INV-20260625-5239', NULL, 1, 530.00, 0.00, 0.00, 530.00, 600.00, 70.00, 'cash', NULL, 'completed', '2026-06-25 11:04:47', '2026-06-25 11:04:47'),
(18, 'INV-20260625-4486', NULL, 1, 240.00, 0.00, 0.00, 240.00, 300.00, 60.00, 'cash', NULL, 'completed', '2026-06-25 11:06:02', '2026-06-25 11:06:02'),
(19, 'INV-20260625-4278', NULL, 1, 1100.00, 0.00, 0.00, 1100.00, 1200.00, 100.00, 'cash', NULL, 'completed', '2026-06-25 11:09:35', '2026-06-25 11:09:35'),
(20, 'INV-20260625-3322', NULL, 1, 1150.00, 0.00, 0.00, 1150.00, 1200.00, 50.00, 'cash', NULL, 'completed', '2026-06-25 11:10:38', '2026-06-25 11:10:38'),
(21, 'INV-20260625-8708', NULL, 1, 1660.00, 0.00, 0.00, 1660.00, 2000.00, 340.00, 'cash', NULL, 'completed', '2026-06-25 11:22:44', '2026-06-25 11:22:44'),
(22, 'INV-20260625-0338', NULL, 1, 400.00, 0.00, 0.00, 400.00, 500.00, 100.00, 'cash', NULL, 'completed', '2026-06-25 11:23:46', '2026-06-25 11:23:46');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED DEFAULT NULL,
  `product_name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_name`, `price`, `quantity`, `subtotal`, `created_at`, `updated_at`) VALUES
(1, 1, 6, 'Anda (Egg)', 30.00, 1, 30.00, '2026-06-23 12:08:16', '2026-06-23 12:08:16'),
(2, 1, 7, 'Halwa Puri', 120.00, 1, 120.00, '2026-06-23 12:08:16', '2026-06-23 12:08:16'),
(3, 1, 8, 'Chicken Karahi', 350.00, 1, 350.00, '2026-06-23 12:08:16', '2026-06-23 12:08:16'),
(4, 1, 12, 'BBQ Platter', 600.00, 1, 600.00, '2026-06-23 12:08:16', '2026-06-23 12:08:16'),
(5, 1, 15, 'Pakora', 30.00, 1, 30.00, '2026-06-23 12:08:16', '2026-06-23 12:08:16'),
(6, 2, 4, 'Cold Drink', 60.00, 1, 60.00, '2026-06-23 12:10:02', '2026-06-23 12:10:02'),
(7, 2, 8, 'Chicken Karahi', 350.00, 1, 350.00, '2026-06-23 12:10:02', '2026-06-23 12:10:02'),
(8, 2, 12, 'BBQ Platter', 600.00, 1, 600.00, '2026-06-23 12:10:02', '2026-06-23 12:10:02'),
(9, 2, 11, 'Biryani (Half)', 200.00, 1, 200.00, '2026-06-23 12:10:02', '2026-06-23 12:10:02'),
(10, 3, 2, 'Green Tea', 80.00, 2, 160.00, '2026-06-24 02:33:15', '2026-06-24 02:33:15'),
(11, 3, 3, 'Coffee', 100.00, 1, 100.00, '2026-06-24 02:33:15', '2026-06-24 02:33:15'),
(12, 3, 8, 'Chicken Karahi', 350.00, 1, 350.00, '2026-06-24 02:33:15', '2026-06-24 02:33:15'),
(13, 3, 11, 'Biryani (Half)', 200.00, 1, 200.00, '2026-06-24 02:33:15', '2026-06-24 02:33:15'),
(14, 3, 14, 'Samosa', 20.00, 1, 20.00, '2026-06-24 02:33:15', '2026-06-24 02:33:15'),
(15, 3, 9, 'Mutton Karahi', 500.00, 1, 500.00, '2026-06-24 02:33:15', '2026-06-24 02:33:15'),
(16, 3, 16, 'Kheer', 80.00, 1, 80.00, '2026-06-24 02:33:15', '2026-06-24 02:33:15'),
(17, 4, 15, 'Pakora', 30.00, 1, 30.00, '2026-06-24 03:03:36', '2026-06-24 03:03:36'),
(18, 4, 11, 'Biryani (Half)', 200.00, 1, 200.00, '2026-06-24 03:03:36', '2026-06-24 03:03:36'),
(19, 4, 10, 'Dal Chawal', 180.00, 1, 180.00, '2026-06-24 03:03:36', '2026-06-24 03:03:36'),
(20, 4, 16, 'Kheer', 80.00, 1, 80.00, '2026-06-24 03:03:36', '2026-06-24 03:03:36'),
(21, 5, 6, 'Anda (Egg)', 30.00, 1, 30.00, '2026-06-24 05:30:17', '2026-06-24 05:30:17'),
(22, 5, 12, 'BBQ Platter', 600.00, 1, 600.00, '2026-06-24 05:30:17', '2026-06-24 05:30:17'),
(23, 6, 15, 'Pakora', 30.00, 1, 30.00, '2026-06-24 05:33:08', '2026-06-24 05:33:08'),
(24, 6, 14, 'Samosa', 20.00, 1, 20.00, '2026-06-24 05:33:08', '2026-06-24 05:33:08'),
(25, 6, 9, 'Mutton Karahi', 500.00, 1, 500.00, '2026-06-24 05:33:08', '2026-06-24 05:33:08'),
(26, 7, 11, 'Biryani (Half)', 200.00, 1, 200.00, '2026-06-24 05:38:16', '2026-06-24 05:38:16'),
(27, 7, 3, 'Coffee', 100.00, 1, 100.00, '2026-06-24 05:38:16', '2026-06-24 05:38:16'),
(28, 7, 6, 'Anda (Egg)', 30.00, 1, 30.00, '2026-06-24 05:38:16', '2026-06-24 05:38:16'),
(29, 7, 5, 'Paratha', 40.00, 1, 40.00, '2026-06-24 05:38:16', '2026-06-24 05:38:16'),
(30, 8, 2, 'Green Tea', 80.00, 1, 80.00, '2026-06-24 12:59:43', '2026-06-24 12:59:43'),
(31, 8, 3, 'Coffee', 100.00, 6, 600.00, '2026-06-24 12:59:43', '2026-06-24 12:59:43'),
(32, 8, 8, 'Chicken Karahi', 350.00, 1, 350.00, '2026-06-24 12:59:43', '2026-06-24 12:59:43'),
(33, 8, 4, 'Cold Drink', 60.00, 2, 120.00, '2026-06-24 12:59:43', '2026-06-24 12:59:43'),
(34, 9, 14, 'Samosa', 20.00, 1, 20.00, '2026-06-24 13:07:01', '2026-06-24 13:07:01'),
(35, 9, 15, 'Pakora', 30.00, 1, 30.00, '2026-06-24 13:07:01', '2026-06-24 13:07:01'),
(36, 9, 11, 'Biryani (Half)', 200.00, 1, 200.00, '2026-06-24 13:07:01', '2026-06-24 13:07:01'),
(37, 9, 10, 'Dal Chawal', 180.00, 1, 180.00, '2026-06-24 13:07:01', '2026-06-24 13:07:01'),
(38, 10, 1, 'Doodh Pati Chai', 60.00, 1, 60.00, '2026-06-24 13:14:22', '2026-06-24 13:14:22'),
(39, 10, 2, 'Green Tea', 80.00, 1, 80.00, '2026-06-24 13:14:22', '2026-06-24 13:14:22'),
(40, 10, 6, 'Anda (Egg)', 30.00, 1, 30.00, '2026-06-24 13:14:22', '2026-06-24 13:14:22'),
(41, 10, 11, 'Biryani (Half)', 200.00, 1, 200.00, '2026-06-24 13:14:22', '2026-06-24 13:14:22'),
(42, 10, 8, 'Chicken Karahi', 350.00, 1, 350.00, '2026-06-24 13:14:22', '2026-06-24 13:14:22'),
(43, 11, 8, 'Chicken Karahi', 350.00, 1, 350.00, '2026-06-24 13:30:48', '2026-06-24 13:30:48'),
(44, 11, 7, 'Halwa Puri', 120.00, 1, 120.00, '2026-06-24 13:30:48', '2026-06-24 13:30:48'),
(45, 11, 6, 'Anda (Egg)', 30.00, 1, 30.00, '2026-06-24 13:30:48', '2026-06-24 13:30:48'),
(46, 11, 5, 'Paratha', 40.00, 1, 40.00, '2026-06-24 13:30:48', '2026-06-24 13:30:48'),
(47, 11, 1, 'Doodh Pati Chai', 60.00, 1, 60.00, '2026-06-24 13:30:48', '2026-06-24 13:30:48'),
(48, 11, 2, 'Green Tea', 80.00, 1, 80.00, '2026-06-24 13:30:48', '2026-06-24 13:30:48'),
(49, 11, 3, 'Coffee', 100.00, 1, 100.00, '2026-06-24 13:30:48', '2026-06-24 13:30:48'),
(50, 11, 4, 'Cold Drink', 60.00, 1, 60.00, '2026-06-24 13:30:48', '2026-06-24 13:30:48'),
(51, 11, 11, 'Biryani (Half)', 200.00, 1, 200.00, '2026-06-24 13:30:48', '2026-06-24 13:30:48'),
(52, 11, 10, 'Dal Chawal', 180.00, 1, 180.00, '2026-06-24 13:30:48', '2026-06-24 13:30:48'),
(53, 11, 9, 'Mutton Karahi', 500.00, 1, 500.00, '2026-06-24 13:30:48', '2026-06-24 13:30:48'),
(54, 11, 13, 'Seekh Kabab', 250.00, 1, 250.00, '2026-06-24 13:30:48', '2026-06-24 13:30:48'),
(55, 11, 17, 'Gulab Jamun', 60.00, 1, 60.00, '2026-06-24 13:30:48', '2026-06-24 13:30:48'),
(56, 11, 14, 'Samosa', 20.00, 1, 20.00, '2026-06-24 13:30:48', '2026-06-24 13:30:48'),
(57, 11, 15, 'Pakora', 30.00, 1, 30.00, '2026-06-24 13:30:48', '2026-06-24 13:30:48'),
(58, 11, 16, 'Kheer', 80.00, 1, 80.00, '2026-06-24 13:30:48', '2026-06-24 13:30:48'),
(59, 11, 12, 'BBQ Platter', 600.00, 1, 600.00, '2026-06-24 13:30:48', '2026-06-24 13:30:48'),
(60, 12, 8, 'Chicken Karahi', 350.00, 1, 350.00, '2026-06-25 10:52:40', '2026-06-25 10:52:40'),
(61, 12, 7, 'Halwa Puri', 120.00, 1, 120.00, '2026-06-25 10:52:40', '2026-06-25 10:52:40'),
(62, 12, 12, 'BBQ Platter', 600.00, 1, 600.00, '2026-06-25 10:52:40', '2026-06-25 10:52:40'),
(63, 12, 11, 'Biryani (Half)', 200.00, 2, 400.00, '2026-06-25 10:52:40', '2026-06-25 10:52:40'),
(64, 13, 7, 'Halwa Puri', 120.00, 1, 120.00, '2026-06-25 10:54:22', '2026-06-25 10:54:22'),
(65, 13, 2, 'Green Tea', 80.00, 1, 80.00, '2026-06-25 10:54:22', '2026-06-25 10:54:22'),
(66, 13, 8, 'Chicken Karahi', 350.00, 1, 350.00, '2026-06-25 10:54:22', '2026-06-25 10:54:22'),
(67, 13, 12, 'BBQ Platter', 600.00, 1, 600.00, '2026-06-25 10:54:22', '2026-06-25 10:54:22'),
(68, 14, 2, 'Green Tea', 80.00, 1, 80.00, '2026-06-25 10:56:37', '2026-06-25 10:56:37'),
(69, 14, 7, 'Halwa Puri', 120.00, 1, 120.00, '2026-06-25 10:56:37', '2026-06-25 10:56:37'),
(70, 14, 8, 'Chicken Karahi', 350.00, 2, 700.00, '2026-06-25 10:56:37', '2026-06-25 10:56:37'),
(71, 15, 4, 'Cold Drink', 60.00, 1, 60.00, '2026-06-25 11:02:12', '2026-06-25 11:02:12'),
(72, 15, 8, 'Chicken Karahi', 350.00, 1, 350.00, '2026-06-25 11:02:12', '2026-06-25 11:02:12'),
(73, 15, 12, 'BBQ Platter', 600.00, 1, 600.00, '2026-06-25 11:02:12', '2026-06-25 11:02:12'),
(74, 16, 7, 'Halwa Puri', 120.00, 1, 120.00, '2026-06-25 11:03:35', '2026-06-25 11:03:35'),
(75, 16, 3, 'Coffee', 100.00, 1, 100.00, '2026-06-25 11:03:35', '2026-06-25 11:03:35'),
(76, 16, 8, 'Chicken Karahi', 350.00, 1, 350.00, '2026-06-25 11:03:35', '2026-06-25 11:03:35'),
(77, 17, 7, 'Halwa Puri', 120.00, 1, 120.00, '2026-06-25 11:04:47', '2026-06-25 11:04:47'),
(78, 17, 8, 'Chicken Karahi', 350.00, 1, 350.00, '2026-06-25 11:04:47', '2026-06-25 11:04:47'),
(79, 17, 4, 'Cold Drink', 60.00, 1, 60.00, '2026-06-25 11:04:47', '2026-06-25 11:04:47'),
(80, 18, 1, 'Doodh Pati Chai', 60.00, 1, 60.00, '2026-06-25 11:06:02', '2026-06-25 11:06:02'),
(81, 18, 2, 'Green Tea', 80.00, 1, 80.00, '2026-06-25 11:06:02', '2026-06-25 11:06:02'),
(82, 18, 3, 'Coffee', 100.00, 1, 100.00, '2026-06-25 11:06:02', '2026-06-25 11:06:02'),
(83, 19, 4, 'Cold Drink', 60.00, 1, 60.00, '2026-06-25 11:09:35', '2026-06-25 11:09:35'),
(84, 19, 8, 'Chicken Karahi', 350.00, 1, 350.00, '2026-06-25 11:09:35', '2026-06-25 11:09:35'),
(85, 19, 12, 'BBQ Platter', 600.00, 1, 600.00, '2026-06-25 11:09:35', '2026-06-25 11:09:35'),
(86, 19, 6, 'Anda (Egg)', 30.00, 1, 30.00, '2026-06-25 11:09:35', '2026-06-25 11:09:35'),
(87, 19, 1, 'Doodh Pati Chai', 60.00, 1, 60.00, '2026-06-25 11:09:35', '2026-06-25 11:09:35'),
(88, 20, 2, 'Green Tea', 80.00, 1, 80.00, '2026-06-25 11:10:38', '2026-06-25 11:10:38'),
(89, 20, 7, 'Halwa Puri', 120.00, 1, 120.00, '2026-06-25 11:10:38', '2026-06-25 11:10:38'),
(90, 20, 8, 'Chicken Karahi', 350.00, 1, 350.00, '2026-06-25 11:10:38', '2026-06-25 11:10:38'),
(91, 20, 12, 'BBQ Platter', 600.00, 1, 600.00, '2026-06-25 11:10:38', '2026-06-25 11:10:38'),
(92, 21, 4, 'Cold Drink', 60.00, 1, 60.00, '2026-06-25 11:22:44', '2026-06-25 11:22:44'),
(93, 21, 7, 'Halwa Puri', 120.00, 1, 120.00, '2026-06-25 11:22:44', '2026-06-25 11:22:44'),
(94, 21, 9, 'Mutton Karahi', 500.00, 1, 500.00, '2026-06-25 11:22:44', '2026-06-25 11:22:44'),
(95, 21, 10, 'Dal Chawal', 180.00, 1, 180.00, '2026-06-25 11:22:44', '2026-06-25 11:22:44'),
(96, 21, 11, 'Biryani (Half)', 200.00, 1, 200.00, '2026-06-25 11:22:44', '2026-06-25 11:22:44'),
(97, 21, 12, 'BBQ Platter', 600.00, 1, 600.00, '2026-06-25 11:22:44', '2026-06-25 11:22:44'),
(98, 22, 2, 'Green Tea', 80.00, 1, 80.00, '2026-06-25 11:23:46', '2026-06-25 11:23:46'),
(99, 22, 7, 'Halwa Puri', 120.00, 1, 120.00, '2026-06-25 11:23:46', '2026-06-25 11:23:46'),
(100, 22, 11, 'Biryani (Half)', 200.00, 1, 200.00, '2026-06-25 11:23:46', '2026-06-25 11:23:46');

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `name`, `price`, `image`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'Doodh Pati Chai', 60.00, 'products/1ljTnD8hoSgpT6IgNdnp2dlg02Qy4OSpnMGZYgbT.png', 'active', '2026-06-23 11:44:10', '2026-06-24 02:58:29'),
(2, 1, 'Green Tea', 80.00, NULL, 'active', '2026-06-23 11:44:10', '2026-06-23 11:44:10'),
(3, 1, 'Coffee', 100.00, NULL, 'active', '2026-06-23 11:44:10', '2026-06-23 11:44:10'),
(4, 1, 'Cold Drink', 60.00, NULL, 'active', '2026-06-23 11:44:10', '2026-06-23 11:44:10'),
(5, 2, 'Paratha', 40.00, NULL, 'active', '2026-06-23 11:44:10', '2026-06-23 11:44:10'),
(6, 2, 'Anda (Egg)', 30.00, NULL, 'active', '2026-06-23 11:44:10', '2026-06-23 11:44:10'),
(7, 2, 'Halwa Puri', 120.00, NULL, 'active', '2026-06-23 11:44:10', '2026-06-23 11:44:10'),
(8, 3, 'Chicken Karahi', 350.00, NULL, 'active', '2026-06-23 11:44:10', '2026-06-23 11:44:10'),
(9, 3, 'Mutton Karahi', 500.00, NULL, 'active', '2026-06-23 11:44:10', '2026-06-23 11:44:10'),
(10, 3, 'Dal Chawal', 180.00, NULL, 'active', '2026-06-23 11:44:10', '2026-06-23 11:44:10'),
(11, 3, 'Biryani (Half)', 200.00, NULL, 'active', '2026-06-23 11:44:10', '2026-06-23 11:44:10'),
(12, 4, 'BBQ Platter', 600.00, NULL, 'active', '2026-06-23 11:44:10', '2026-06-23 11:44:10'),
(13, 4, 'Seekh Kabab', 250.00, NULL, 'active', '2026-06-23 11:44:10', '2026-06-23 11:44:10'),
(14, 5, 'Samosa', 20.00, NULL, 'active', '2026-06-23 11:44:10', '2026-06-23 11:44:10'),
(15, 5, 'Pakora', 30.00, NULL, 'active', '2026-06-23 11:44:10', '2026-06-23 11:44:10'),
(16, 6, 'Kheer', 80.00, NULL, 'active', '2026-06-23 11:44:10', '2026-06-23 11:44:10'),
(17, 6, 'Gulab Jamun', 60.00, NULL, 'active', '2026-06-23 11:44:10', '2026-06-23 11:44:10');

-- --------------------------------------------------------

--
-- Table structure for table `staff`
--

CREATE TABLE `staff` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `salary` decimal(10,2) DEFAULT NULL,
  `joined_date` date DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `staff`
--

INSERT INTO `staff` (`id`, `name`, `role`, `phone`, `salary`, `joined_date`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Muhammad Ali', 'Manager', '0300-1234567', 35000.00, '2024-01-01', 'active', '2026-06-23 11:44:10', '2026-06-23 11:44:10'),
(2, 'Ahmed Khan', 'Head Chef', '0301-2345678', 28000.00, '2024-01-01', 'active', '2026-06-23 11:44:10', '2026-06-23 11:44:10'),
(3, 'Bilal Hussain', 'Waiter', '0302-3456789', 18000.00, '2024-01-01', 'active', '2026-06-23 11:44:10', '2026-06-23 11:44:10'),
(4, 'Usman Raza', 'Waiter', '0303-4567890', 18000.00, '2024-01-01', 'active', '2026-06-23 11:44:10', '2026-06-23 11:44:10'),
(5, 'Farhan Malik', 'Cashier', '0304-5678901', 22000.00, '2024-01-01', 'active', '2026-06-23 11:44:10', '2026-06-23 11:44:10'),
(6, 'azrakhan', 'Owner', '03123456778', 1000000.00, '2026-06-24', 'active', '2026-06-24 02:57:17', '2026-06-24 02:57:17');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'admin@royalgrand.com', NULL, '$2y$10$xJYx8DgDNaJ84nIBHE/NBOWc7jlKSsoZcaj2SRz4RWiIgQmw11oqi', NULL, '2026-06-23 11:44:10', '2026-06-23 11:44:10');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `expenses`
--
ALTER TABLE `expenses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `hotel_tables`
--
ALTER TABLE `hotel_tables`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `orders_invoice_no_unique` (`invoice_no`),
  ADD KEY `orders_table_id_foreign` (`table_id`),
  ADD KEY `orders_user_id_foreign` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_items_order_id_foreign` (`order_id`),
  ADD KEY `order_items_product_id_foreign` (`product_id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `products_category_id_foreign` (`category_id`);

--
-- Indexes for table `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `expenses`
--
ALTER TABLE `expenses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `hotel_tables`
--
ALTER TABLE `hotel_tables`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=101;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `staff`
--
ALTER TABLE `staff`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_table_id_foreign` FOREIGN KEY (`table_id`) REFERENCES `hotel_tables` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
