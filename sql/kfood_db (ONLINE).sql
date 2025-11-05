-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 05, 2025 at 11:11 PM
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
-- Database: `kfood_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart_items`
--

CREATE TABLE `cart_items` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `added_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `delivery_addresses`
--

CREATE TABLE `delivery_addresses` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `street_address` varchar(255) NOT NULL,
  `barangay` varchar(100) NOT NULL,
  `city` varchar(100) NOT NULL,
  `province` varchar(100) NOT NULL,
  `zip_code` varchar(10) NOT NULL,
  `is_default` tinyint(1) DEFAULT 0,
  `label` varchar(50) DEFAULT 'Home',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `delivery_addresses`
--

INSERT INTO `delivery_addresses` (`id`, `user_id`, `street_address`, `barangay`, `city`, `province`, `zip_code`, `is_default`, `label`, `created_at`) VALUES
(3, 28, 'Unit 12, 12th Floor, AD Building', ' San Antonio Village', 'Makati City', 'Metro Manila', '1250', 0, 'Office', '2025-10-06 14:37:40'),
(4, 28, 'Sti Building', 'Fairmont', 'Quezon City', 'Metro Manila', '4245', 0, 'School', '2025-10-06 14:38:35'),
(5, 30, 'Sti Building', 'Fairmont', 'Quezon City', 'Metro Manila', '4245', 0, 'School', '2025-10-06 16:38:55'),
(6, 31, '241 Kaypian Hills', 'Kaypian', 'San Jose Del Monte', 'Bulacan', '3023', 0, 'Home', '2025-10-06 19:04:21'),
(7, 32, 'Sti Building', 'Fairmont', 'Quezon City', 'Metro Manila', '4245', 0, 'School', '2025-10-08 17:01:26'),
(8, 32, 'Unit 12, 12th Floor, AD Building', ' San Antonio Village', 'Makati City', 'Metro Manila', '1250', 0, 'Office', '2025-10-08 17:28:47'),
(9, 33, 'Unit 12, 12th Floor, AD Building', 'Fairmont', 'Makati City', 'Metro Manila', '3024', 0, 'Home', '2025-10-08 19:10:43'),
(10, 33, 'Astoria Building', 'Mabini', 'Ermita', 'Metro Manila', '1250', 0, 'Office', '2025-10-08 19:18:47'),
(11, 36, '423', 'Fairmont', 'Quezpm City', 'Bulacan', '3245', 0, 'Home', '2025-10-25 12:44:12'),
(12, 36, '2341', 'Makati', 'Pasig City', 'Manila', '2454', 0, 'Office', '2025-10-25 12:44:39');

-- --------------------------------------------------------

--
-- Table structure for table `delivery_tracking`
--

CREATE TABLE `delivery_tracking` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `plate_number` varchar(20) NOT NULL,
  `transaction_number` varchar(50) NOT NULL,
  `tracking_link` varchar(500) DEFAULT NULL,
  `driver_name` varchar(100) DEFAULT NULL,
  `driver_contact` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `delivery_tracking`
--

INSERT INTO `delivery_tracking` (`id`, `order_id`, `plate_number`, `transaction_number`, `tracking_link`, `driver_name`, `driver_contact`, `created_at`, `updated_at`) VALUES
(1, 136, '2345443', 'txn-43243534', 'https://open.spotify.com/?flow_ctx=6fe4a601-015b', 'rolando arabis', '0953456677', '2025-11-05 13:53:37', '2025-11-05 13:53:37'),
(2, 137, '465645', 'Txn-65466', 'https://maps.google.com/', 'Paul', '09784565', '2025-11-05 21:02:31', '2025-11-05 21:02:31'),
(3, 138, '64566', 'TXN-645654', 'https://www.google.com/maps', 'Paul', '7867456', '2025-11-05 21:10:58', '2025-11-05 21:10:58'),
(4, 139, '4255654', 'TXN-6456465', 'https://www.google.com/maps', 'Jays', '096455345', '2025-11-05 21:23:27', '2025-11-05 21:23:27'),
(5, 140, '8768556', 'TXN-996745', 'https://www.google.com/maps', 'Paul', '096784546', '2025-11-05 21:34:09', '2025-11-05 21:34:09'),
(6, 141, '67786', 'TXN-6546', 'https://www.google.com/maps', 'Pauls', '079798879', '2025-11-05 21:39:51', '2025-11-05 21:39:51'),
(7, 142, '579857657', 'TXN-062122', 'https://www.google.com/maps', 'Loras', '09867878', '2025-11-05 22:09:47', '2025-11-05 22:09:47');

-- --------------------------------------------------------

--
-- Table structure for table `landing_settings`
--

CREATE TABLE `landing_settings` (
  `id` int(11) NOT NULL,
  `restaurant_name` varchar(255) DEFAULT NULL,
  `tagline` text DEFAULT NULL,
  `logo_path` varchar(255) DEFAULT NULL,
  `favicon_path` varchar(255) DEFAULT NULL,
  `hero_title` varchar(255) DEFAULT NULL,
  `hero_subtitle` text DEFAULT NULL,
  `hero_image_path` varchar(255) DEFAULT NULL,
  `about_story` text DEFAULT NULL,
  `features` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`features`)),
  `address` text DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `operating_hours` text DEFAULT NULL,
  `social_facebook` varchar(255) DEFAULT NULL,
  `social_instagram` varchar(255) DEFAULT NULL,
  `social_tiktok` varchar(255) DEFAULT NULL,
  `primary_color` varchar(10) DEFAULT NULL,
  `secondary_color` varchar(10) DEFAULT NULL,
  `font_style` varchar(50) DEFAULT NULL,
  `layout_style` varchar(50) DEFAULT NULL,
  `newsletter_enabled` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `new_products`
--

CREATE TABLE `new_products` (
  `id` int(11) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `markup_value` decimal(10,2) NOT NULL,
  `category_id` int(11) NOT NULL,
  `category_name` varchar(255) NOT NULL,
  `unit_measurement` enum('piece','pack','kg','g','ml','l') NOT NULL,
  `image` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `new_products`
--

INSERT INTO `new_products` (`id`, `product_name`, `markup_value`, `category_id`, `category_name`, `unit_measurement`, `image`, `created_at`, `updated_at`) VALUES
(1, 'Pastil', 20.00, 2, 'Side Dishes', 'piece', '68f97d566d114.jpg', '2025-10-23 00:56:54', '2025-10-23 00:56:54'),
(2, 'Sushi', 50.00, 2, 'Side Dishes', 'pack', '68f97dc9e467f.jpg', '2025-10-23 00:58:49', '2025-10-23 00:58:49'),
(3, 'Lasagna', 30.00, 5, 'Apetizer', 'pack', '68f97e4238201.jpg', '2025-10-23 01:00:50', '2025-10-23 01:00:50'),
(4, 'Pancit', 20.00, 5, 'Apetizer', 'pack', '68f99938df0e6.jpg', '2025-10-23 02:55:52', '2025-10-23 02:55:52'),
(5, 'Nachos', 30.00, 6, 'Snacks', 'pack', '68fcc9e2bb6ff.jpg', '2025-10-25 13:00:18', '2025-10-25 13:00:18'),
(6, 'Atchara', 30.00, 2, 'Side Dishes', 'piece', '68fe89be5d1a7.jpg', '2025-10-26 20:51:10', '2025-10-26 20:51:10'),
(7, 'Ice Cream', 20.00, 3, 'Desserts', 'piece', '68ffd9785c34d.jpg', '2025-10-27 20:43:36', '2025-10-27 20:43:36'),
(8, 'Musubi', 20.00, 5, 'Apetizer', 'piece', '69004d3bc2c11.jpg', '2025-10-28 04:57:31', '2025-10-28 04:57:31'),
(9, 'Samyang', 20.00, 5, 'Apetizer', 'kg', '69009f9f995d6.jpg', '2025-10-28 10:49:03', '2025-10-28 10:49:03'),
(10, 'Kare-kare', 30.00, 1, 'Main Dishes', 'piece', '6900ac97ad2d0.jpg', '2025-10-28 11:44:23', '2025-10-28 11:44:23'),
(11, 'Steak', 40.00, 1, 'Main Dishes', 'piece', '690b6afe490f7.jpg', '2025-11-05 15:19:26', '2025-11-05 15:23:19'),
(13, 'Takoyaki', 20.00, 6, 'Snacks', 'piece', '690ba86f092a1.jpg', '2025-11-05 19:41:35', '2025-11-05 19:41:35');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `address` varchar(255) NOT NULL,
  `method` varchar(50) NOT NULL,
  `total_products` int(11) NOT NULL,
  `item_name` text DEFAULT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `status` varchar(20) DEFAULT 'pending',
  `order_time` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `delivery_instructions` text DEFAULT NULL,
  `delivery_time` timestamp NULL DEFAULT NULL COMMENT 'When the order status changed to out for delivery',
  `completion_time` timestamp NULL DEFAULT NULL COMMENT 'When the order was completed',
  `last_updated` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `name`, `user_id`, `address`, `method`, `total_products`, `item_name`, `total_price`, `status`, `order_time`, `updated_at`, `delivery_instructions`, `delivery_time`, `completion_time`, `last_updated`) VALUES
(1, 'denisead Wonwoo', 8, 'Kaypian', 'cod', 1, 'Lasagna (1)', 900.00, 'completed', '2025-09-28 19:51:48', '2025-09-28 19:55:08', NULL, NULL, NULL, '2025-10-26 13:46:39'),
(2, 'denisead Wonwoo', 8, 'Kaypian', 'cod', 1, 'Pastilan (1)', 126.00, 'completed', '2025-09-28 19:51:58', '2025-09-28 19:55:18', NULL, NULL, NULL, '2025-10-26 13:46:39'),
(3, 'denisead Wonwoo', 8, 'Kaypian', 'cod', 1, 'Crinkles (1)', 100.00, 'completed', '2025-09-28 19:52:06', '2025-09-28 19:55:27', NULL, NULL, NULL, '2025-10-26 13:46:39'),
(4, 'denisead Wonwoo', 8, 'Kaypian', 'cod', 1, 'fishda (1)', 200.00, 'completed', '2025-09-28 19:52:16', '2025-09-28 19:55:35', NULL, NULL, NULL, '2025-10-26 13:46:39'),
(5, 'denisead Wonwoo', 8, 'Kaypian', 'gcash', 2, 'itlog  (2)', 40.00, 'pending_verification', '2025-09-28 19:52:28', '2025-10-16 23:53:48', NULL, NULL, NULL, '2025-10-26 13:46:39'),
(6, 'Cora Feliciano', 16, 'HONGKONG', 'cod', 3, 'Pastilan (2)\nCrinkles (1)', 352.00, 'completed', '2025-09-29 14:38:25', '2025-09-29 20:58:09', NULL, NULL, NULL, '2025-10-26 13:46:39'),
(7, 'Cora Feliciano', 16, 'HONGKONG', 'cod', 2, 'Pastilan (1)\nfishda (1)', 326.00, 'out for delivery', '2025-09-29 14:38:55', '2025-10-01 12:18:03', NULL, NULL, NULL, '2025-10-26 13:46:39'),
(8, 'Cora Feliciano', 16, 'HONGKONG', 'cod', 2, 'Lasagna (1)\nitlog  (1)', 920.00, 'completed', '2025-09-29 14:39:06', '2025-09-29 18:37:14', NULL, NULL, NULL, '2025-10-26 13:46:39'),
(9, 'Cora Feliciano', 16, 'HONGKONG', 'cod', 1, 'Lasagna (1)', 900.00, 'completed', '2025-09-29 14:39:15', '2025-09-29 14:42:55', NULL, NULL, NULL, '2025-10-26 13:46:39'),
(10, 'denisead Wonwoo', 8, 'Kaypian', 'cod', 1, 'Crinkles (1)', 100.00, 'completed', '2025-09-29 17:34:57', '2025-09-29 17:36:29', NULL, NULL, NULL, '2025-10-26 13:46:39'),
(11, 'Cora Feliciano', 16, 'HONGKONG', 'cod', 1, 'Crinkles (1)', 100.00, 'completed', '2025-09-29 17:42:35', '2025-09-29 17:43:19', NULL, NULL, NULL, '2025-10-26 13:46:39'),
(12, 'raven pablo', 15, 'kaypian', 'cod', 2, 'Crinkles (2)', 200.00, 'completed', '2025-09-29 17:50:49', '2025-09-29 17:51:42', NULL, NULL, NULL, '2025-10-26 13:46:39'),
(13, 'Cora Feliciano', 16, 'HONGKONG', 'gcash', 1, 'Crinkles (1)', 100.00, 'pending_verification', '2025-09-29 18:03:37', '2025-10-16 23:53:48', NULL, NULL, NULL, '2025-10-26 13:46:39'),
(14, 'denisead Wonwoo', 8, 'Kaypian', 'gcash', 1, 'Crinkles (1)', 100.00, 'pending_verification', '2025-09-29 18:15:53', '2025-10-16 23:53:48', NULL, NULL, NULL, '2025-10-26 13:46:39'),
(15, 'denisead Wonwoo', 8, 'Kaypian', 'cod', 1, 'Crinkles (1)', 100.00, 'completed', '2025-09-29 18:22:05', '2025-09-29 18:22:49', NULL, NULL, NULL, '2025-10-26 13:46:39'),
(16, 'Cora Feliciano', 16, 'HONGKONG', 'cod', 1, 'Crinkles (1)', 100.00, 'completed', '2025-09-29 18:37:45', '2025-09-29 20:58:00', NULL, NULL, NULL, '2025-10-26 13:46:39'),
(17, 'Cora Feliciano', 16, 'HONGKONG', 'cod', 1, 'Crinkles (1)', 100.00, 'completed', '2025-09-29 18:56:47', '2025-09-29 20:57:52', NULL, NULL, NULL, '2025-10-26 13:46:39'),
(18, 'Cora Feliciano', 16, 'HONGKONG', 'gcash', 1, 'Crinkles (1)', 100.00, 'pending_verification', '2025-09-29 18:59:58', '2025-10-16 23:53:48', NULL, NULL, NULL, '2025-10-26 13:46:39'),
(19, 'Cora Feliciano', 16, 'HONGKONG', 'cod', 25, 'itlog  (25)', 500.00, 'completed', '2025-09-29 20:14:55', '2025-09-29 20:15:33', NULL, NULL, NULL, '2025-10-26 13:46:39'),
(20, 'Cora Feliciano', 16, 'HONGKONG', 'cod', 1, 'Crinkles (1)', 100.00, 'completed', '2025-09-29 20:53:40', '2025-09-29 20:54:18', NULL, NULL, NULL, '2025-10-26 13:46:39'),
(21, 'denisead Wonwoo', 8, 'Kaypian', 'cod', 1, 'Pastilan (1)', 126.00, 'completed', '2025-10-01 12:16:27', '2025-10-01 12:18:48', NULL, NULL, NULL, '2025-10-26 13:46:39'),
(22, 'jay galang', 17, 'Bagong Silang, QC', 'cod', 7, 'Pastilan (1)\nManga (2)\nCrinkles (3)\nitlog  (1)', 486.00, 'completed', '2025-10-01 14:41:26', '2025-10-01 15:37:04', NULL, NULL, NULL, '2025-10-26 13:46:39'),
(23, 'jay galang', 17, 'Bagong Silang, QC', 'gcash', 1, 'Lasagna (1)', 900.00, 'pending_verification', '2025-10-01 14:47:36', '2025-10-16 23:53:48', NULL, NULL, NULL, '2025-10-26 13:46:39'),
(24, 'jay galang', 17, 'Bagong Silang, QC', 'cod', 1, 'Atchara (1)', 30.00, 'completed', '2025-10-01 15:42:27', '2025-10-01 15:43:40', NULL, NULL, NULL, '2025-10-26 13:46:39'),
(25, 'denisead Wonwoo', 8, 'Kaypian', 'cod', 3, 'Manga (1)\nPastilan (1)\nCrinkles (1)', 246.00, 'completed', '2025-10-01 15:47:37', '2025-10-01 15:50:18', NULL, NULL, NULL, '2025-10-26 13:46:39'),
(26, 'denisead Wonwoo', 8, 'Kaypian', 'cod', 1, 'Atchara (1)', 30.00, 'out for delivery', '2025-10-01 17:26:52', '2025-10-01 17:27:48', NULL, NULL, NULL, '2025-10-26 13:46:39'),
(27, 'raven pablo', 15, 'kaypian', 'cod', 8, 'Lasagna (1)\nPastilan (1)\nCrinkles (1)\nfishda (1)\nitlog  (1)\nAtchara (1)\nManga (1)\nSinigang (1)', 1496.00, 'out for delivery', '2025-10-01 17:33:22', '2025-10-01 17:37:50', NULL, NULL, NULL, '2025-10-26 13:46:39'),
(28, 'Aira Feliciano', 18, 'Kaypian Hills, San Jose Bulacan', 'cod', 2, 'Crinkles (2)', 200.00, 'out for delivery', '2025-10-03 11:20:05', '2025-10-05 23:16:27', NULL, NULL, NULL, '2025-10-26 13:46:39'),
(29, 'Cedric Feliciano', 21, 'Kaypian Huills', 'cod', 1, 'Crinkles (1)', 100.00, 'out for delivery', '2025-10-03 15:00:37', '2025-10-05 23:16:24', NULL, NULL, NULL, '2025-10-26 13:46:39'),
(30, 'Mudeok Yeon', 26, 'Bulacan , Palmera', 'cod', 1, 'Crinkles (1)', 100.00, 'out for delivery', '2025-10-04 16:45:02', '2025-10-05 23:16:30', NULL, NULL, NULL, '2025-10-26 13:46:39'),
(31, 'Mudeok Yeon', 26, 'Bulacan , Palmera', 'cod', 2, 'Crinkles (1)\nPastilan (1)', 226.00, 'out for delivery', '2025-10-04 16:57:37', '2025-10-05 23:16:30', NULL, NULL, NULL, '2025-10-26 13:46:39'),
(32, 'Jay Mon', 28, 'Bulcan, Sanjose', 'cod', 2, 'Lasagna (1)\nPastilan (1)', 1026.00, 'completed', '2025-10-05 22:07:52', '2025-10-05 23:22:06', NULL, NULL, NULL, '2025-10-26 13:46:39'),
(33, 'Jay Mon', 28, 'Bulcan, Sanjose', 'cod', 1, 'fishda (1)', 200.00, 'completed', '2025-10-05 22:11:05', '2025-10-05 23:21:57', NULL, NULL, NULL, '2025-10-26 13:46:39'),
(34, 'Jay Mon', 28, 'Bulcan, Sanjose', 'cod', 1, 'Crinkles (1)', 100.00, 'completed', '2025-10-05 22:24:04', '2025-10-05 23:22:26', NULL, NULL, NULL, '2025-10-26 13:46:39'),
(35, 'Jay Mon', 28, 'Bulcan, Sanjose', 'gcash', 1, 'Crinkles (1)', 100.00, 'pending_verification', '2025-10-05 22:24:43', '2025-10-16 23:53:48', NULL, NULL, NULL, '2025-10-26 13:46:39'),
(36, 'Jay Mon', 28, 'Bulcan, Sanjose', 'cod', 1, 'Crinkles (1)', 100.00, 'completed', '2025-10-05 22:28:00', '2025-10-05 23:21:50', NULL, NULL, NULL, '2025-10-26 13:46:39'),
(37, 'Jay Mon', 28, 'Bulcan, Sanjose', 'cod', 1, 'fishda (1)', 200.00, 'completed', '2025-10-05 22:32:09', '2025-10-05 23:21:32', NULL, NULL, NULL, '2025-10-26 13:46:39'),
(38, 'Jay Mon', 28, 'Bulcan, Sanjose', 'gcash', 1, 'Crinkles (1)', 100.00, 'pending_verification', '2025-10-05 22:32:47', '2025-10-16 23:53:48', NULL, NULL, NULL, '2025-10-26 13:46:39'),
(39, 'Jay Mon', 28, 'Bulcan, Sanjose', 'cod', 1, 'Crinkles (1)', 100.00, 'completed', '2025-10-05 22:35:52', '2025-10-05 23:21:14', NULL, NULL, NULL, '2025-10-26 13:46:39'),
(40, 'Jay Mon', 28, 'Bulcan, Sanjose', 'gcash', 1, 'Pastilan (1)', 126.00, 'pending_verification', '2025-10-05 22:36:34', '2025-10-16 23:53:48', NULL, NULL, NULL, '2025-10-26 13:46:39'),
(41, 'Jay Mon', 28, 'Bulcan, Sanjose', 'gcash', 1, 'Lasagna (1)', 900.00, 'pending_verification', '2025-10-05 22:39:11', '2025-10-16 23:53:48', NULL, NULL, NULL, '2025-10-26 13:46:39'),
(42, 'Jay Mon', 28, 'Bulcan, Sanjose', 'gcash', 1, 'Crinkles (1)', 100.00, 'pending_verification', '2025-10-05 22:41:41', '2025-10-16 23:53:48', NULL, NULL, NULL, '2025-10-26 13:46:39'),
(43, 'Jay Mon', 28, 'Bulcan, Sanjose', 'gcash', 1, 'Atchara (1)', 30.00, 'pending_verification', '2025-10-05 22:45:03', '2025-10-16 23:53:48', NULL, NULL, NULL, '2025-10-26 13:46:39'),
(44, 'Jay Mon', 28, 'Bulcan, Sanjose', 'cod', 1, 'Crinkles (1)', 100.00, 'completed', '2025-10-05 22:45:19', '2025-10-05 23:19:47', NULL, NULL, NULL, '2025-10-26 13:46:39'),
(45, 'Jay Mon', 28, 'Bulcan, Sanjose', 'gcash', 2, 'fishda (2)', 400.00, 'pending_verification', '2025-10-05 22:51:24', '2025-10-16 23:53:48', NULL, NULL, NULL, '2025-10-26 13:46:39'),
(46, 'Jay Mon', 28, 'Bulcan, Sanjose', 'cod', 1, 'Pastilan (1)', 126.00, 'completed', '2025-10-05 22:53:58', '2025-10-05 23:20:39', NULL, NULL, NULL, '2025-10-26 13:46:39'),
(47, 'Jay Mon', 28, 'Bulcan, Sanjose', 'cod', 1, 'Manga (1)', 20.00, 'completed', '2025-10-05 22:57:29', '2025-10-05 23:20:17', NULL, NULL, NULL, '2025-10-26 13:46:39'),
(48, 'Jay Mon', 28, 'Bulcan, Sanjose', 'cod', 1, 'Lasagna (1)', 900.00, 'completed', '2025-10-05 23:01:11', '2025-10-05 23:20:24', NULL, NULL, NULL, '2025-10-26 13:46:39'),
(49, 'Jay Mon', 28, 'Bulcan, Sanjose', 'cod', 1, 'Pastilan (1)', 126.00, 'completed', '2025-10-05 23:02:46', '2025-10-05 23:20:10', NULL, NULL, NULL, '2025-10-26 13:46:39'),
(50, 'Jay Mon', 28, 'Bulcan, Sanjose', 'cod', 1, 'Crinkles (1)', 100.00, 'completed', '2025-10-05 23:09:41', '2025-10-05 23:19:57', NULL, NULL, NULL, '2025-10-26 13:46:39'),
(51, 'Jay Mon', 28, 'Bulcan, Sanjose', 'cod', 1, 'Pastilan (1)', 126.00, 'completed', '2025-10-05 23:10:04', '2025-10-05 23:19:37', NULL, NULL, NULL, '2025-10-26 13:46:39'),
(52, 'Jay Mon', 28, 'Bulcan, Sanjose', 'cod', 1, 'fishda (1)', 200.00, 'completed', '2025-10-05 23:12:01', '2025-10-05 23:19:28', NULL, NULL, NULL, '2025-10-26 13:46:39'),
(53, 'Jay Mon', 28, 'Bulcan, Sanjose', 'cod', 1, 'Pastilan (1)', 126.00, 'completed', '2025-10-05 23:12:11', '2025-10-05 23:19:17', NULL, NULL, NULL, '2025-10-26 13:46:39'),
(54, 'Jay Mon', 28, 'Bulcan, Sanjose', 'cod', 1, 'Crinkles (1)', 100.00, 'completed', '2025-10-05 23:14:35', '2025-10-05 23:19:08', NULL, NULL, NULL, '2025-10-26 13:46:39'),
(55, 'Jay Mon', 28, 'Bulcan, Sanjose', 'gcash', 1, 'Pastilan (1)', 126.00, 'pending_verification', '2025-10-05 23:14:50', '2025-10-16 23:53:48', NULL, NULL, NULL, '2025-10-26 13:46:39'),
(56, 'Jay Mon', 28, '241 Kaypian Hills, Kaypian, San Jose Del Monte, Bulacan, 3023, Philippines', 'cod', 1, 'Pastilan (1)', 126.00, 'preparing', '2025-10-06 14:47:50', '2025-10-16 22:51:19', NULL, NULL, NULL, '2025-10-26 13:46:39'),
(57, 'Jay Mon', 28, '241 Kaypian Hills, Kaypian, San Jose Del Monte, Bulacan, 3023, Philippines', 'cod', 1, 'Crinkles (1)', 100.00, 'preparing', '2025-10-06 14:55:11', '2025-10-06 15:53:52', NULL, NULL, NULL, '2025-10-26 13:46:39'),
(58, 'Jay Mon', 28, 'Sti Building, Fairmont, Quezon City, Metro Manila 4245', 'cod', 1, 'Atchara (1)', 30.00, 'out for delivery', '2025-10-06 15:02:12', '2025-10-28 20:38:38', '', NULL, NULL, '2025-10-28 20:38:38'),
(59, 'Jay Mon', 28, 'Sti Building, Fairmont, Quezon City, Metro Manila 4245', 'cod', 1, 'itlog  (1)', 20.00, 'preparing', '2025-10-06 15:03:26', '2025-10-06 15:53:57', 'Paiwan po sa guard', NULL, NULL, '2025-10-26 13:46:39'),
(60, 'Seolran Jin', 31, '241 Kaypian Hills, Kaypian, San Jose Del Monte, Bulacan 3023', 'cod', 1, 'Pastilan (1)', 126.00, 'preparing', '2025-10-06 19:04:54', '2025-10-16 22:51:25', '', NULL, NULL, '2025-10-26 13:46:39'),
(61, 'Aira Araneta', 32, 'Sti Building, Fairmont, Quezon City, Metro Manila 4245', 'cod', 1, 'fishda (1)', 200.00, 'preparing', '2025-10-08 19:00:24', '2025-10-16 18:45:11', '', NULL, NULL, '2025-10-26 13:46:39'),
(62, 'Aira Araneta', 32, 'Sti Building, Fairmont, Quezon City, Metro Manila 4245', 'gcash', 1, 'Lasagna (1)', 900.00, 'pending_verification', '2025-10-08 19:32:25', '2025-10-16 23:53:48', '', NULL, NULL, '2025-10-26 13:46:39'),
(63, 'Aira Araneta', 32, 'Sti Building, Fairmont, Quezon City, Metro Manila 4245', 'gcash', 1, 'Pastilan (1)', 126.00, 'pending_verification', '2025-10-08 19:32:52', '2025-10-16 23:53:48', '', NULL, NULL, '2025-10-26 13:46:39'),
(64, 'Aira Araneta', 32, 'Sti Building, Fairmont, Quezon City, Metro Manila 4245', 'cod', 2, 'fishda (1)\nCrinkles (1)', 300.00, 'out for delivery', '2025-10-08 20:36:00', '2025-10-16 22:51:45', '', NULL, NULL, '2025-10-26 13:46:39'),
(65, 'Aira Araneta', 32, 'Sti Building, Fairmont, Quezon City, Metro Manila 4245', 'cod', 2, 'Manga (2)', 40.00, 'preparing', '2025-10-16 16:25:04', '2025-10-28 20:47:31', '', NULL, NULL, '2025-10-28 20:47:31'),
(66, 'Aira Araneta', 32, 'Sti Building, Fairmont, Quezon City, Metro Manila 4245', 'cod', 1, 'fishda (1)', 200.00, 'preparing', '2025-10-16 16:41:50', '2025-10-16 22:40:22', '', NULL, NULL, '2025-10-26 13:46:39'),
(69, 'Aira Araneta', 32, 'Sti Building, Fairmont, Quezon City, Metro Manila 4245', 'gcash', 1, 'Pastilan (1)', 126.00, 'pending_verification', '2025-10-16 17:06:26', '2025-10-16 23:53:48', '', NULL, NULL, '2025-10-26 13:46:39'),
(74, 'Aira Araneta', 32, 'Sti Building, Fairmont, Quezon City, Metro Manila 4245', 'gcash', 1, 'Crinkles (1)', 100.00, 'pending_verification', '2025-10-16 17:54:01', '2025-10-16 23:53:48', '', NULL, NULL, '2025-10-26 13:46:39'),
(75, 'Aira Araneta', 32, 'Sti Building, Fairmont, Quezon City, Metro Manila 4245', 'gcash', 1, 'Crinkles (1)', 100.00, 'pending_verification', '2025-10-16 18:25:03', '2025-10-16 23:53:48', '', NULL, NULL, '2025-10-26 13:46:39'),
(76, 'Aira Araneta', 32, 'Unit 12, 12th Floor, AD Building,  San Antonio Village, Makati City, Metro Manila 1250', 'gcash', 1, 'Pastilan (1)', 126.00, 'pending_verification', '2025-10-16 18:27:00', '2025-10-16 23:53:48', '', NULL, NULL, '2025-10-26 13:46:39'),
(77, 'Aira Araneta', 32, 'Sti Building, Fairmont, Quezon City, Metro Manila 4245', 'gcash', 1, 'Lasagna (1)', 900.00, 'pending_verification', '2025-10-16 18:47:54', '2025-10-16 23:53:48', '', NULL, NULL, '2025-10-26 13:46:39'),
(78, 'Aira Araneta', 32, 'Sti Building, Fairmont, Quezon City, Metro Manila 4245', 'gcash', 1, 'Atchara (1)', 30.00, 'pending', '2025-10-16 18:56:09', '2025-10-16 23:53:48', '', NULL, NULL, '2025-10-26 13:46:39'),
(79, 'Aira Araneta', 32, 'Sti Building, Fairmont, Quezon City, Metro Manila 4245', 'gcash', 3, 'Crinkles (1)\nPastilan (2)', 352.00, 'pending', '2025-10-16 20:05:10', '2025-10-16 23:53:48', '', NULL, NULL, '2025-10-26 13:46:39'),
(80, 'Aira Araneta', 32, 'Sti Building, Fairmont, Quezon City, Metro Manila 4245', 'gcash', 2, 'fishda (1)\nLasagna (1)', 1100.00, 'pending', '2025-10-16 20:35:29', '2025-10-16 23:53:48', '', NULL, NULL, '2025-10-26 13:46:39'),
(81, 'Aira Araneta', 32, 'Unit 12, 12th Floor, AD Building,  San Antonio Village, Makati City, Metro Manila 1250', 'gcash', 1, 'Pastilan (1)', 126.00, 'pending', '2025-10-16 20:46:13', '2025-10-16 23:53:48', '', NULL, NULL, '2025-10-26 13:46:39'),
(82, 'Aira Araneta', 32, 'Unit 12, 12th Floor, AD Building,  San Antonio Village, Makati City, Metro Manila 1250', 'gcash', 1, 'Pastilan (1)', 126.00, 'pending', '2025-10-16 20:50:11', '2025-10-16 23:53:48', '', NULL, NULL, '2025-10-26 13:46:39'),
(83, 'Aira Araneta', 32, 'Unit 12, 12th Floor, AD Building,  San Antonio Village, Makati City, Metro Manila 1250', 'gcash', 1, 'Lasagna (1)', 900.00, 'pending', '2025-10-16 20:51:41', '2025-10-16 23:53:48', '', NULL, NULL, '2025-10-26 13:46:39'),
(84, 'Aira Araneta', 32, 'Sti Building, Fairmont, Quezon City, Metro Manila 4245', 'gcash', 1, 'itlog  (1)', 20.00, 'pending', '2025-10-16 21:15:39', '2025-10-16 23:53:48', '', NULL, NULL, '2025-10-26 13:46:39'),
(85, 'Aira Araneta', 32, 'Unit 12, 12th Floor, AD Building,  San Antonio Village, Makati City, Metro Manila 1250', 'gcash', 1, 'Pastilan (1)', 126.00, 'cancelled', '2025-10-16 21:32:11', '2025-11-05 13:35:30', '', NULL, NULL, '2025-11-05 13:35:30'),
(86, 'Aira Araneta', 32, 'Sti Building, Fairmont, Quezon City, Metro Manila 4245', 'gcash', 1, 'Pastilan (1)', 126.00, 'cancelled', '2025-10-16 22:23:11', '2025-11-05 13:35:56', '', NULL, NULL, '2025-11-05 13:35:56'),
(87, 'Aira Araneta', 32, 'Unit 12, 12th Floor, AD Building,  San Antonio Village, Makati City, Metro Manila 1250', 'gcash', 1, 'Crinkles (1)', 100.00, '', '2025-10-16 22:31:48', '2025-10-16 23:53:48', '', NULL, NULL, '2025-10-26 13:46:39'),
(88, 'Aira Araneta', 32, 'Sti Building, Fairmont, Quezon City, Metro Manila 4245', 'gcash', 1, 'Pastilan (1)', 126.00, 'cancelled', '2025-10-16 22:35:02', '2025-11-05 13:30:19', '', NULL, NULL, '2025-11-05 13:30:19'),
(89, 'Aira Araneta', 32, 'Sti Building, Fairmont, Quezon City, Metro Manila 4245', 'gcash', 1, 'Crinkles (1)', 100.00, 'cancelled', '2025-10-16 22:36:51', '2025-11-05 13:26:07', '', NULL, NULL, '2025-11-05 13:26:07'),
(90, 'Aira Araneta', 32, 'Sti Building, Fairmont, Quezon City, Metro Manila 4245', 'gcash', 1, 'Pastilan (1)', 126.00, '', '2025-10-16 22:40:50', '2025-10-16 23:53:48', '', NULL, NULL, '2025-10-26 13:46:39'),
(91, 'Aira Araneta', 32, 'Sti Building, Fairmont, Quezon City, Metro Manila 4245', 'gcash', 1, 'Crinkles (1)', 100.00, '', '2025-10-16 22:45:13', '2025-10-16 23:53:48', '', NULL, NULL, '2025-10-26 13:46:39'),
(92, 'Aira Araneta', 32, 'Unit 12, 12th Floor, AD Building,  San Antonio Village, Makati City, Metro Manila 1250', 'gcash', 1, 'itlog  (1)', 20.00, 'cancelled', '2025-10-16 22:53:00', '2025-10-17 00:03:00', '', NULL, NULL, '2025-10-26 13:46:39'),
(93, 'Aira Araneta', 32, 'Sti Building, Fairmont, Quezon City, Metro Manila 4245', 'gcash', 1, 'Crinkles (1)', 100.00, '', '2025-10-16 22:53:42', '2025-10-16 23:53:48', '', NULL, NULL, '2025-10-26 13:46:39'),
(94, 'Aira Araneta', 32, 'Sti Building, Fairmont, Quezon City, Metro Manila 4245', 'gcash', 1, 'Pastilan (1)', 126.00, '', '2025-10-16 22:58:13', '2025-10-16 23:53:48', '', NULL, NULL, '2025-10-26 13:46:39'),
(95, 'Aira Araneta', 32, 'Unit 12, 12th Floor, AD Building,  San Antonio Village, Makati City, Metro Manila 1250', 'gcash', 1, 'itlog  (1)', 20.00, '', '2025-10-16 22:59:43', '2025-10-16 23:53:48', '', NULL, NULL, '2025-10-26 13:46:39'),
(96, 'Aira Araneta', 32, 'Sti Building, Fairmont, Quezon City, Metro Manila 4245', 'gcash', 1, 'Manga (1)', 20.00, '', '2025-10-16 23:16:14', '2025-10-16 23:53:48', '', NULL, NULL, '2025-10-26 13:46:39'),
(97, 'Aira Araneta', 32, 'Sti Building, Fairmont, Quezon City, Metro Manila 4245', 'gcash', 1, 'itlog  (1)', 20.00, '', '2025-10-16 23:25:50', '2025-10-16 23:53:48', '', NULL, NULL, '2025-10-26 13:46:39'),
(98, 'Aira Araneta', 32, 'Sti Building, Fairmont, Quezon City, Metro Manila 4245', 'gcash', 1, 'Sinigang (1)', 100.00, '', '2025-10-16 23:31:42', '2025-10-16 23:53:48', '', NULL, NULL, '2025-10-26 13:46:39'),
(99, 'Aira Araneta', 32, 'Sti Building, Fairmont, Quezon City, Metro Manila 4245', 'gcash', 1, 'Atchara (1)', 30.00, 'cancelled', '2025-10-16 23:36:11', '2025-10-16 23:56:58', '', NULL, NULL, '2025-10-26 13:46:39'),
(100, 'Aira Araneta', 32, 'Unit 12, 12th Floor, AD Building,  San Antonio Village, Makati City, Metro Manila 1250', 'gcash', 1, 'Pastilan (1)', 126.00, 'cancelled', '2025-10-16 23:43:43', '2025-10-16 23:56:58', '', NULL, NULL, '2025-10-26 13:46:39'),
(101, 'Aira Araneta', 32, 'Unit 12, 12th Floor, AD Building,  San Antonio Village, Makati City, Metro Manila 1250', 'gcash', 1, 'Manga (1)', 20.00, 'cancelled', '2025-10-16 23:46:22', '2025-10-17 00:03:04', '', NULL, NULL, '2025-10-26 13:46:39'),
(102, 'Aira Araneta', 32, 'Sti Building, Fairmont, Quezon City, Metro Manila 4245', 'gcash', 1, 'Crinkles (1)', 100.00, 'cancelled', '2025-10-16 23:48:04', '2025-10-17 00:02:56', '', NULL, NULL, '2025-10-26 13:46:39'),
(103, 'Aira Araneta', 32, 'Unit 12, 12th Floor, AD Building,  San Antonio Village, Makati City, Metro Manila 1250', 'gcash', 1, 'Manga (1)', 20.00, 'pending_verification', '2025-10-17 00:03:29', '2025-10-17 00:03:29', '', NULL, NULL, '2025-10-26 13:46:39'),
(104, 'Aira Araneta', 32, 'Sti Building, Fairmont, Quezon City, Metro Manila 4245', 'gcash', 1, 'itlog  (1)', 20.00, 'pending_verification', '2025-10-17 00:07:17', '2025-10-17 00:07:17', '', NULL, NULL, '2025-10-26 13:46:39'),
(105, 'Aira Araneta', 32, 'Sti Building, Fairmont, Quezon City, Metro Manila 4245', 'gcash', 1, 'itlog  (1)', 20.00, 'awaiting_payment_ver', '2025-10-17 00:09:23', '2025-10-17 00:09:23', '', NULL, NULL, '2025-10-26 13:46:39'),
(106, 'Aira Araneta', 32, 'Sti Building, Fairmont, Quezon City, Metro Manila 4245', 'gcash', 1, 'itlog  (1)', 20.00, 'awaiting_payment_ver', '2025-10-17 00:18:48', '2025-10-17 00:18:48', '', NULL, NULL, '2025-10-26 13:46:39'),
(107, 'Aira Araneta', 32, 'Sti Building, Fairmont, Quezon City, Metro Manila 4245', 'gcash', 1, 'Crinkles (1)', 100.00, 'awaiting_payment_ver', '2025-10-17 00:20:17', '2025-10-17 00:20:17', '', NULL, NULL, '2025-10-26 13:46:39'),
(108, 'Aira Araneta', 32, 'Unit 12, 12th Floor, AD Building,  San Antonio Village, Makati City, Metro Manila 1250', 'gcash', 1, 'fishda (1)', 200.00, 'awaiting_payment_ver', '2025-10-17 00:27:33', '2025-10-17 00:27:33', '', NULL, NULL, '2025-10-26 13:46:39'),
(110, 'Aira Araneta', 32, 'Sti Building, Fairmont, Quezon City, Metro Manila 4245', 'gcash', 2, 'Atchara (2)', 60.00, 'preparing', '2025-10-17 00:34:42', '2025-10-17 00:34:51', '', NULL, NULL, '2025-10-26 13:46:39'),
(111, 'Aira Araneta', 32, 'Sti Building, Fairmont, Quezon City, Metro Manila 4245', 'gcash', 1, 'Crinkles (1)', 100.00, 'cancelled', '2025-10-17 00:36:10', '2025-10-17 00:41:00', '', NULL, NULL, '2025-10-26 13:46:39'),
(112, 'Aira Araneta', 32, 'Unit 12, 12th Floor, AD Building,  San Antonio Village, Makati City, Metro Manila 1250', 'gcash', 1, 'Pastilan (1)', 126.00, 'preparing', '2025-10-17 00:53:59', '2025-10-28 20:37:57', '', NULL, NULL, '2025-10-28 20:37:57'),
(113, 'Aira Araneta', 32, 'Unit 12, 12th Floor, AD Building,  San Antonio Village, Makati City, Metro Manila 1250', 'gcash', 1, 'fishda (1)', 200.00, 'preparing', '2025-10-17 01:04:39', '2025-10-23 03:21:13', '', NULL, NULL, '2025-10-26 13:46:39'),
(114, 'Aira Araneta', 32, 'Sti Building, Fairmont, Quezon City, Metro Manila 4245', 'gcash', 1, 'Pastilan (1)', 126.00, 'completed', '2025-10-17 15:23:30', '2025-10-18 14:45:20', '', NULL, '2025-10-18 14:45:20', '2025-10-26 13:46:39'),
(115, 'Jay Mon', 28, 'Sti Building, Fairmont, Quezon City, Metro Manila 4245', 'gcash', 2, 'Lasagna (1)\nCrinkles (1)', 1000.00, 'completed', '2025-10-18 14:02:28', '2025-10-18 14:06:41', '', NULL, NULL, '2025-10-26 13:46:39'),
(116, 'Aira Araneta', 32, 'Unit 12, 12th Floor, AD Building,  San Antonio Village, Makati City, Metro Manila 1250', 'gcash', 1, 'Pastil (1)', 90.00, 'out for delivery', '2025-10-23 03:18:58', '2025-10-23 03:22:46', '', NULL, NULL, '2025-10-26 13:46:39'),
(117, 'Aira Araneta', 32, 'Sti Building, Fairmont, Quezon City, Metro Manila 4245', 'cod', 1, 'Pastil (1)', 90.00, 'completed', '2025-10-23 03:28:21', '2025-10-28 20:39:30', '', NULL, '2025-10-28 20:39:30', '2025-10-28 20:39:30'),
(118, 'Aira Araneta', 32, 'Unit 12, 12th Floor, AD Building,  San Antonio Village, Makati City, Metro Manila 1250', 'cod', 1, 'Pastil (1)', 90.00, 'completed', '2025-10-23 03:36:07', '2025-10-28 20:39:24', '', NULL, '2025-10-28 20:39:24', '2025-10-28 20:39:24'),
(119, 'Aira Araneta', 32, 'Unit 12, 12th Floor, AD Building,  San Antonio Village, Makati City, Metro Manila 1250', 'cod', 1, 'Pastil (1)', 90.00, 'completed', '2025-10-23 03:52:35', '2025-10-28 20:39:17', '', NULL, '2025-10-28 20:39:17', '2025-10-28 20:39:17'),
(120, 'Aira Araneta', 32, 'Sti Building, Fairmont, Quezon City, Metro Manila 4245', 'cod', 1, 'Pancit (1)', 90.00, 'completed', '2025-10-24 17:14:26', '2025-10-28 20:39:11', '', NULL, '2025-10-28 20:39:11', '2025-10-28 20:39:11'),
(121, 'Jay  Galang', 36, '2341, Makati, Pasig City, Manila 2454', 'gcash', 19, 'Sushi (19)', 2280.00, 'completed', '2025-10-25 12:51:36', '2025-10-25 12:57:08', '', NULL, '2025-10-25 12:57:08', '2025-10-26 13:46:39'),
(122, 'Aira Araneta', 32, 'Sti Building, Fairmont, Quezon City, Metro Manila 4245', 'cod', 2, 'Samyang (2)', 160.00, 'completed', '2025-10-28 20:47:16', '2025-10-28 20:48:53', '', NULL, '2025-10-28 20:48:53', '2025-10-28 20:48:53'),
(123, 'Aira Araneta', 32, 'Unit 12, 12th Floor, AD Building,  San Antonio Village, Makati City, Metro Manila 1250', 'gcash', 1, 'Lasagna (1)', 120.00, 'preparing', '2025-11-02 09:53:46', '2025-11-05 13:20:35', '', NULL, NULL, '2025-11-05 13:20:35'),
(124, 'Aira Araneta', 32, 'Sti Building, Fairmont, Quezon City, Metro Manila 4245', 'gcash', 1, 'Ice Cream (1)', 120.00, 'preparing', '2025-11-02 10:15:57', '2025-11-05 13:20:04', '', NULL, NULL, '2025-11-05 13:20:04'),
(125, 'Aira Araneta', 32, 'Unit 12, 12th Floor, AD Building,  San Antonio Village, Makati City, Metro Manila 1250', 'gcash', 1, 'Atchara (1)', 109.00, 'preparing', '2025-11-02 10:17:42', '2025-11-05 13:19:57', '', NULL, NULL, '2025-11-05 13:19:57'),
(126, 'Aira Araneta', 32, 'Sti Building, Fairmont, Quezon City, Metro Manila 4245', 'gcash', 1, 'Musubi (1)', 100.00, 'preparing', '2025-11-02 10:23:27', '2025-11-05 13:19:41', '', NULL, NULL, '2025-11-05 13:19:41'),
(127, 'Aira Araneta', 32, 'Unit 12, 12th Floor, AD Building,  San Antonio Village, Makati City, Metro Manila 1250', 'gcash', 1, 'Musubi (1)', 100.00, 'preparing', '2025-11-02 10:23:59', '2025-11-05 13:19:36', '', NULL, NULL, '2025-11-05 13:19:36'),
(128, 'Aira Araneta', 32, 'Unit 12, 12th Floor, AD Building,  San Antonio Village, Makati City, Metro Manila 1250', 'gcash', 1, 'Musubi (1)', 100.00, 'preparing', '2025-11-02 10:29:17', '2025-11-05 13:19:29', '', NULL, NULL, '2025-11-05 13:19:29'),
(129, 'Aira Araneta', 32, 'Unit 12, 12th Floor, AD Building,  San Antonio Village, Makati City, Metro Manila 1250', 'gcash', 1, 'Musubi (1)', 100.00, 'preparing', '2025-11-02 10:29:32', '2025-11-05 13:17:55', '', NULL, NULL, '2025-11-05 13:17:55'),
(130, 'Aira Araneta', 32, 'Sti Building, Fairmont, Quezon City, Metro Manila 4245', 'gcash', 1, 'Sushi (1)', 120.00, 'preparing', '2025-11-02 10:41:17', '2025-11-05 13:17:44', '', NULL, NULL, '2025-11-05 13:17:44'),
(131, 'Aira Araneta', 32, 'Sti Building, Fairmont, Quezon City, Metro Manila 4245', 'gcash', 1, 'Ice Cream (1)', 120.00, 'preparing', '2025-11-02 11:04:07', '2025-11-05 13:17:40', '', NULL, NULL, '2025-11-05 13:17:40'),
(132, 'Aira Araneta', 32, 'Sti Building, Fairmont, Quezon City, Metro Manila 4245', 'gcash', 1, 'Ice Cream (1)', 120.00, 'preparing', '2025-11-02 11:06:43', '2025-11-04 21:39:20', '', NULL, NULL, '2025-11-04 21:39:20'),
(133, 'Aira Araneta', 32, 'Unit 12, 12th Floor, AD Building,  San Antonio Village, Makati City, Metro Manila 1250', 'gcash', 1, 'Lasagna (1)', 120.00, 'cancelled', '2025-11-02 11:11:05', '2025-11-02 11:41:38', '', NULL, NULL, '2025-11-02 11:41:38'),
(134, 'Aira Araneta', 32, 'Unit 12, 12th Floor, AD Building,  San Antonio Village, Makati City, Metro Manila 1250', 'gcash', 1, 'Ice Cream (1)', 120.00, 'preparing', '2025-11-04 19:51:21', '2025-11-04 20:26:27', '', NULL, NULL, '2025-11-04 20:26:27'),
(135, 'Aira Araneta', 32, 'Sti Building, Fairmont, Quezon City, Metro Manila 4245', 'cod', 2, 'Sushi (2)', 240.00, 'out for delivery', '2025-11-04 19:54:49', '2025-11-04 19:56:21', '', NULL, NULL, '2025-11-04 19:56:21'),
(136, 'Aira Araneta', 32, 'Sti Building, Fairmont, Quezon City, Metro Manila 4245', 'gcash', 1, 'Atchara (1)', 109.00, 'out for delivery', '2025-11-04 21:41:13', '2025-11-05 13:53:37', '', NULL, NULL, '2025-11-05 13:53:37'),
(137, 'Aira Araneta', 32, 'Unit 12, 12th Floor, AD Building,  San Antonio Village, Makati City, Metro Manila 1250', 'cod', 3, 'Takoyaki (3)', 630.00, 'completed', '2025-11-05 21:00:23', '2025-11-05 21:05:00', '', NULL, '2025-11-05 21:05:00', '2025-11-05 21:05:00'),
(138, 'Aira Araneta', 32, 'Unit 12, 12th Floor, AD Building,  San Antonio Village, Makati City, Metro Manila 1250', 'gcash', 1, 'Sushi (1)', 120.00, 'completed', '2025-11-05 21:09:58', '2025-11-05 21:11:21', '', NULL, '2025-11-05 21:11:21', '2025-11-05 21:11:21'),
(139, 'Aira Araneta', 32, 'Sti Building, Fairmont, Quezon City, Metro Manila 4245', 'cod', 2, 'Takoyaki (2)', 420.00, 'completed', '2025-11-05 21:15:31', '2025-11-05 21:23:41', '', NULL, '2025-11-05 21:23:41', '2025-11-05 21:23:41'),
(140, 'Aira Araneta', 32, 'Unit 12, 12th Floor, AD Building,  San Antonio Village, Makati City, Metro Manila 1250', 'cod', 2, 'Ice Cream (2)', 240.00, 'completed', '2025-11-05 21:33:03', '2025-11-05 21:34:21', '', NULL, '2025-11-05 21:34:21', '2025-11-05 21:34:21'),
(141, 'Aira Araneta', 32, 'Unit 12, 12th Floor, AD Building,  San Antonio Village, Makati City, Metro Manila 1250', 'cod', 1, 'Takoyaki (1)', 210.00, 'completed', '2025-11-05 21:39:11', '2025-11-05 21:40:00', '', NULL, '2025-11-05 21:40:00', '2025-11-05 21:40:00'),
(142, 'Aira Araneta', 32, 'Unit 12, 12th Floor, AD Building,  San Antonio Village, Makati City, Metro Manila 1250', 'cod', 3, 'Takoyaki (3)', 630.00, 'completed', '2025-11-05 22:09:15', '2025-11-05 22:10:03', '', NULL, '2025-11-05 22:10:03', '2025-11-05 22:10:03');

-- --------------------------------------------------------

--
-- Table structure for table `order_status_logs`
--

CREATE TABLE `order_status_logs` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `status` varchar(20) NOT NULL,
  `crew_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `otp_codes`
--

CREATE TABLE `otp_codes` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `otp_code` varchar(6) NOT NULL,
  `verified` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `expires_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `otp_codes`
--

INSERT INTO `otp_codes` (`id`, `email`, `otp_code`, `verified`, `created_at`, `expires_at`) VALUES
(1, 'naksujin024@gmail.com', '980397', 0, '2025-10-04 17:19:26', '2025-10-05 01:29:26'),
(2, 'naksujin024@gmail.com', '790952', 0, '2025-10-04 17:21:37', '2025-10-05 01:31:37'),
(3, 'naksujin024@gmail.com', '103722', 0, '2025-10-04 17:24:48', '2025-10-05 01:34:48'),
(4, 'naksujin024@gmail.com', '170006', 0, '2025-10-04 17:28:54', '2025-10-05 01:38:54'),
(5, 'naksujin024@gmail.com', '152139', 0, '2025-10-04 17:28:56', '2025-10-05 01:38:56'),
(6, 'naksujin024@gmail.com', '156103', 0, '2025-10-04 17:29:03', '2025-10-05 01:39:03'),
(7, 'naksujin024@gmail.com', '103308', 0, '2025-10-04 17:29:05', '2025-10-05 01:39:05'),
(8, 'naksujin024@gmail.com', '613488', 0, '2025-10-04 17:29:17', '2025-10-05 01:39:17'),
(9, 'naksujin024@gmail.com', '277980', 0, '2025-10-04 17:29:30', '2025-10-05 01:39:30'),
(10, 'naksujin024@gmail.com', '442529', 0, '2025-10-04 17:31:16', '2025-10-05 01:41:16'),
(11, 'naksujin024@gmail.com', '328482', 0, '2025-10-04 17:31:41', '2025-10-05 01:41:41'),
(12, 'naksujin024@gmail.com', '155205', 0, '2025-10-04 17:31:43', '2025-10-05 01:41:43'),
(13, 'naksujin024@gmail.com', '591829', 0, '2025-10-04 17:31:45', '2025-10-05 01:41:45'),
(14, 'naksujin024@gmail.com', '429072', 0, '2025-10-04 17:31:47', '2025-10-05 01:41:47'),
(15, 'naksujin024@gmail.com', '157532', 0, '2025-10-04 17:31:49', '2025-10-05 01:41:49'),
(16, 'naksujin024@gmail.com', '904900', 0, '2025-10-04 17:31:51', '2025-10-05 01:41:51'),
(17, 'naksujin024@gmail.com', '679605', 0, '2025-10-04 17:31:52', '2025-10-05 01:41:52'),
(18, 'naksujin024@gmail.com', '757414', 0, '2025-10-04 17:31:54', '2025-10-05 01:41:54'),
(19, 'naksujin024@gmail.com', '443483', 0, '2025-10-04 17:54:28', '2025-10-05 02:04:28'),
(20, 'naksujin024@gmail.com', '303053', 1, '2025-10-04 17:54:51', '2025-10-05 02:04:51'),
(21, 'soyeaji24@gmail.com', '528575', 1, '2025-10-04 18:00:36', '2025-10-05 02:10:36'),
(22, 'Koricsvagabond@gmail.com', '471632', 0, '2025-10-04 18:08:25', '2025-10-05 02:18:25'),
(23, 'Koricsvagabond@gmail.com', '978754', 0, '2025-10-04 18:08:28', '2025-10-05 02:18:28'),
(24, 'Koricsvagabond@gmail.com', '840490', 0, '2025-10-04 18:11:34', '2025-10-05 02:21:34'),
(25, 'Koricsvagabond@gmail.com', '224680', 1, '2025-10-04 18:14:07', '2025-10-05 02:24:07'),
(26, 'jffrsnfeliciano0000@gmail.com', '647276', 1, '2025-10-06 16:36:50', '2025-10-07 00:46:50'),
(27, 'corafeliciano09@gmail.com', '487571', 1, '2025-10-06 18:03:08', '2025-10-07 02:13:08'),
(28, 'aywaaraneta@gmail.com', '069854', 1, '2025-10-08 16:58:10', '2025-10-09 01:08:10'),
(29, 'Vicenzocassano@gmail.com', '177859', 0, '2025-10-08 19:01:17', '2025-10-09 03:11:17'),
(30, 'Vicenzocassano24@gmail.com', '576371', 0, '2025-10-08 19:02:37', '2025-10-09 03:12:37'),
(31, 'Vicenzocasaano24@gmail.com', '348568', 0, '2025-10-08 19:03:07', '2025-10-09 03:13:07'),
(32, 'vincenzocasaano24@gmail.com', '421454', 1, '2025-10-08 19:03:42', '2025-10-09 03:13:42'),
(33, 'graceanneee25@gmail.com', '041702', 1, '2025-10-17 14:45:18', '2025-10-17 22:55:18'),
(34, 'daxal44183@fixwap.com', '511505', 1, '2025-10-17 17:43:42', '2025-10-18 01:53:42'),
(36, 'jjhayngalang@gmail.com', '088460', 1, '2025-10-25 12:30:48', '2025-10-25 20:40:48'),
(38, 'pnina0114@gmail.com', '355603', 1, '2025-11-05 18:56:24', '2025-11-06 03:06:24');

-- --------------------------------------------------------

--
-- Table structure for table `payment_records`
--

CREATE TABLE `payment_records` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `e-wallet` varchar(50) NOT NULL,
  `reference_number` varchar(100) DEFAULT NULL,
  `payment_proof` varchar(255) DEFAULT NULL,
  `payment_status` enum('pending_verification','verified','invalid') DEFAULT 'pending_verification',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payment_records`
--

INSERT INTO `payment_records` (`id`, `order_id`, `e-wallet`, `reference_number`, `payment_proof`, `payment_status`, `created_at`, `updated_at`) VALUES
(1, 74, '', '4234 4235 656', 'payment_74_1760637241.jpg', 'pending_verification', '2025-10-16 17:54:01', '2025-10-16 17:54:01'),
(2, 75, '', '423 545 543', 'payment_75_1760639103.jpg', 'pending_verification', '2025-10-16 18:25:03', '2025-10-16 18:25:03'),
(3, 76, '', '4443 665 334', 'payment_76_1760639220.jpg', 'pending_verification', '2025-10-16 18:27:00', '2025-10-16 18:27:00'),
(4, 77, '', '23424 423424 43566', 'payment_77_1760640474.jpg', 'pending_verification', '2025-10-16 18:47:54', '2025-10-16 18:47:54'),
(5, 78, '', '4443 665 334', 'payment_78_1760640969.jpg', 'verified', '2025-10-16 18:56:09', '2025-10-16 19:00:40'),
(6, 79, '', '634 5344 5654', 'payment_79_1760645110.jpg', 'verified', '2025-10-16 20:05:10', '2025-10-16 20:44:27'),
(7, 80, '', '3243 4234324 42342', 'payment_80_1760646930.jpg', 'verified', '2025-10-16 20:35:30', '2025-10-16 20:44:39'),
(8, 81, '', '324 656 9809', 'payment_81_1760647573.jpg', 'verified', '2025-10-16 20:46:13', '2025-10-16 20:46:35'),
(9, 82, '', '4 765 657', 'payment_82_1760647811.jpg', 'verified', '2025-10-16 20:50:11', '2025-10-16 20:50:16'),
(10, 83, '', '5565677', 'payment_83_1760647901.jpg', 'verified', '2025-10-16 20:51:41', '2025-10-16 20:51:50'),
(11, 84, '', '5646', 'payment_84_1760649339.jpg', 'verified', '2025-10-16 21:15:39', '2025-10-16 21:15:57'),
(12, 85, '', '967459456', 'payment_85_1760650331.jpg', '', '2025-10-16 21:32:11', '2025-11-05 13:35:30'),
(13, 86, '', '96345 5654654', 'payment_86_1760653391.jpg', '', '2025-10-16 22:23:11', '2025-11-05 13:35:56'),
(14, 87, '', '9856745', 'payment_87_1760653908.jpg', '', '2025-10-16 22:31:48', '2025-10-16 22:32:32'),
(15, 88, '', '63466867', 'payment_88_1760654102.jpg', '', '2025-10-16 22:35:02', '2025-11-05 13:30:19'),
(16, 89, '', '9856745', 'payment_89_1760654211.jpg', '', '2025-10-16 22:36:51', '2025-11-05 13:26:07'),
(17, 90, '', '28947234', 'payment_90_1760654450.jpg', '', '2025-10-16 22:40:50', '2025-10-16 22:41:13'),
(18, 91, '', '09954657', 'payment_91_1760654713.jpg', '', '2025-10-16 22:45:13', '2025-10-16 22:45:26'),
(19, 92, '', '534534', 'payment_92_1760655180.jpg', '', '2025-10-16 22:53:00', '2025-10-17 00:03:00'),
(20, 93, '', '953545', 'payment_93_1760655222.jpg', '', '2025-10-16 22:53:42', '2025-10-16 22:59:04'),
(21, 94, '', '8978342565', 'payment_94_1760655493.jpg', '', '2025-10-16 22:58:13', '2025-10-16 22:58:34'),
(22, 95, '', '85656 34536', 'payment_95_1760655583.jpg', '', '2025-10-16 22:59:43', '2025-10-16 23:29:18'),
(23, 96, '', '09756', 'payment_96_1760656574.jpg', '', '2025-10-16 23:16:14', '2025-10-16 23:29:08'),
(24, 97, '', '9576764', 'payment_97_1760657150.jpg', '', '2025-10-16 23:25:50', '2025-10-16 23:29:03'),
(25, 98, '', '765890', 'payment_98_1760657502.jpg', '', '2025-10-16 23:31:42', '2025-10-16 23:32:08'),
(26, 99, '', '435435', 'payment_99_1760657771.jpg', '', '2025-10-16 23:36:11', '2025-10-16 23:36:23'),
(27, 100, '', '345345', 'payment_100_1760658223.jpg', '', '2025-10-16 23:43:43', '2025-10-16 23:43:59'),
(28, 101, '', '5435435', 'payment_101_1760658382.jpg', '', '2025-10-16 23:46:22', '2025-10-17 00:03:04'),
(29, 102, '', '75663345', 'payment_102_1760658484.jpg', '', '2025-10-16 23:48:04', '2025-10-17 00:02:56'),
(30, 103, '', '54399869', 'payment_103_1760659409.jpg', 'pending_verification', '2025-10-17 00:03:29', '2025-10-17 00:03:29'),
(31, 104, '', '878', 'payment_104_1760659637.jpg', 'pending_verification', '2025-10-17 00:07:17', '2025-10-17 00:07:17'),
(32, 105, '', '556456', 'payment_105_1760659763.jpg', 'pending_verification', '2025-10-17 00:09:23', '2025-10-17 00:09:23'),
(33, 106, '', '978645 64564', 'payment_106_1760660328.jpg', 'pending_verification', '2025-10-17 00:18:48', '2025-10-17 00:18:48'),
(34, 107, '', '6546 6546', 'payment_107_1760660417.jpg', 'pending_verification', '2025-10-17 00:20:17', '2025-10-17 00:20:17'),
(35, 108, '', '654 6547', 'payment_108_1760660853.jpg', 'pending_verification', '2025-10-17 00:27:33', '2025-10-17 00:27:33'),
(36, 110, '', '9856745', 'payment_110_1760661282.jpg', 'verified', '2025-10-17 00:34:42', '2025-10-17 00:34:51'),
(37, 111, '', '28947234', 'payment_111_1760661370.jpg', '', '2025-10-17 00:36:10', '2025-10-17 00:41:00'),
(38, 112, '', '63466867', 'payment_112_1760662439.jpg', 'verified', '2025-10-17 00:53:59', '2025-10-28 20:37:57'),
(39, 113, '', '28947234', 'payment_113_1760663079.jpg', 'verified', '2025-10-17 01:04:39', '2025-10-23 03:21:13'),
(40, 114, '', '63466867', 'payment_114_1760714610.jpg', 'verified', '2025-10-17 15:23:30', '2025-10-17 15:24:39'),
(41, 115, '', '1244346 546', 'payment_115_1760796148.jpg', 'verified', '2025-10-18 14:02:28', '2025-10-18 14:04:07'),
(42, 116, '', '53466799789', 'payment_116_1761189538.jpg', 'verified', '2025-10-23 03:18:58', '2025-10-23 03:20:54'),
(43, 121, '', '96345 5654654', 'payment_121_1761396696.png', 'verified', '2025-10-25 12:51:36', '2025-10-25 12:51:51'),
(44, 123, 'GCash', '96345 5654654', 'payment_121_1761396696.png', 'verified', '2025-11-04 20:36:36', '2025-11-05 13:20:35'),
(90, 124, 'GCash', '96345 5654654', 'payment_121_1761396696.png', 'verified', '2025-11-04 20:41:44', '2025-11-05 13:20:04'),
(91, 125, 'GCash', '96345 5654654', 'payment_121_1761396696.png', 'verified', '2025-11-04 20:41:44', '2025-11-05 13:19:57'),
(92, 126, 'GCash', '96345 5654654', 'payment_121_1761396696.png', 'verified', '2025-11-04 20:41:44', '2025-11-05 13:19:41'),
(93, 127, 'GCash', '96345 5654654', 'payment_121_1761396696.png', 'verified', '2025-11-04 20:41:44', '2025-11-05 13:19:36'),
(94, 128, 'GCash', '96345 5654654', 'payment_121_1761396696.png', 'verified', '2025-11-04 20:41:44', '2025-11-05 13:19:29'),
(95, 129, 'GCash', '96345 5654654', 'payment_121_1761396696.png', 'verified', '2025-11-04 20:41:44', '2025-11-05 13:17:55'),
(96, 130, 'GCash', '96345 5654654', 'payment_121_1761396696.png', 'verified', '2025-11-04 20:41:44', '2025-11-05 13:17:44'),
(97, 131, 'GCash', '96345 5654654', 'payment_121_1761396696.png', 'verified', '2025-11-04 20:41:44', '2025-11-05 13:17:40'),
(98, 132, 'GCash', '96345 5654654', 'payment_121_1761396696.png', 'verified', '2025-11-04 20:41:44', '2025-11-04 21:39:20'),
(99, 133, 'GCash', '96345 5654654', 'payment_121_1761396696.png', 'pending_verification', '2025-11-04 20:41:44', '2025-11-04 20:41:44'),
(100, 134, 'GCash', '96345 5654654', 'payment_121_1761396696.png', 'pending_verification', '2025-11-04 20:41:44', '2025-11-04 20:41:44'),
(101, 136, 'GCash', '67574456', 'payment_136_1762292473.jpg', 'verified', '2025-11-04 21:41:14', '2025-11-05 13:17:28'),
(102, 138, 'GCash', '534665465', 'payment_138_1762376998.png', 'verified', '2025-11-05 21:09:58', '2025-11-05 21:10:23');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(200) NOT NULL,
  `name` varchar(200) NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `price` int(200) NOT NULL,
  `stock` int(11) DEFAULT 0,
  `image` varchar(200) DEFAULT NULL,
  `uom` varchar(20) DEFAULT NULL,
  `movement_category` enum('fast-moving','slow-moving','non-moving') DEFAULT NULL,
  `stock_status` enum('out-of-stock','low-stock','sufficient','overstocked') DEFAULT 'sufficient',
  `markup_value` decimal(10,2) DEFAULT 20.00,
  `expiry_date` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `category`, `category_id`, `price`, `stock`, `image`, `uom`, `movement_category`, `stock_status`, `markup_value`, `expiry_date`, `created_at`) VALUES
(1, 'Pastil', 'Side Dishes', 2, 90, 70, '68f97d566d114.jpg', 'piece', NULL, 'sufficient', 20.00, NULL, '2025-10-29 09:18:35'),
(2, 'Sushi', 'Side Dishes', 2, 120, 70, '68f97dc9e467f.jpg', 'pack', NULL, 'sufficient', 20.00, NULL, '2025-10-29 09:18:35'),
(3, 'Lasagna', 'Apetizer', 5, 120, 30, '68f97e4238201.jpg', 'pack', NULL, 'sufficient', 20.00, NULL, '2025-10-29 09:18:35'),
(4, 'Pancit', 'Apetizer', 5, 90, 40, '68f99938df0e6.jpg', 'pack', NULL, 'sufficient', 20.00, NULL, '2025-10-29 09:18:35'),
(5, 'Atchara', 'Snacks', 6, 109, 80, 'atchara.jpg', 'pack', NULL, 'sufficient', 20.00, NULL, '2025-10-29 09:18:35'),
(6, 'Ice Cream', 'Desserts', 2, 120, 2, 'download (1).jpg', 'piece', NULL, 'sufficient', 20.00, NULL, '2025-10-29 09:18:35'),
(7, 'Nachos', 'Snacks', 3, 90, 40, 'proxy-image (1).jpg', 'piece', NULL, 'sufficient', 20.00, NULL, '2025-10-29 09:18:35'),
(8, 'Musubi', 'Apetizer', 5, 100, 20, '69004d3bc2c11.jpg', 'piece', NULL, 'sufficient', 20.00, NULL, '2025-10-29 09:18:35'),
(9, 'Samyang', 'Apetizer', 5, 80, 70, '69009f9f995d6.jpg', 'kg', NULL, 'sufficient', 20.00, NULL, '2025-10-29 09:18:35'),
(10, 'Kare-kare', 'Main Dishes', 1, 150, 75, '6900ac97ad2d0.jpg', 'piece', NULL, '', 20.00, NULL, '2025-11-05 16:07:28'),
(11, 'Steak', 'Main Dishes', 1, 440, 27, '690b6afe490f7.jpg', 'piece', NULL, 'sufficient', 20.00, NULL, '2025-11-05 16:07:28'),
(13, 'Takoyaki', 'Snacks', 6, 210, 12, '690ba86f092a1.jpg', 'piece', NULL, 'sufficient', 20.00, NULL, '2025-11-05 20:43:01');

-- --------------------------------------------------------

--
-- Table structure for table `products_backup`
--

CREATE TABLE `products_backup` (
  `id` int(200) NOT NULL DEFAULT 0,
  `name` varchar(200) NOT NULL,
  `category` enum('Main Dishes','Side Dishes','Desserts') NOT NULL,
  `price` int(200) NOT NULL,
  `stock` int(11) DEFAULT 0,
  `image` varchar(200) DEFAULT NULL,
  `stock_status` varchar(20) DEFAULT 'normal',
  `expiry_date` date DEFAULT NULL,
  `uom` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products_backup`
--

INSERT INTO `products_backup` (`id`, `name`, `category`, `price`, `stock`, `image`, `stock_status`, `expiry_date`, `uom`) VALUES
(13, 'Lasagna', 'Main Dishes', 900, 45, 'web1.jpg', 'normal', NULL, NULL),
(14, 'Pastilan', 'Main Dishes', 126, 31, 'web2.jpg', 'normal', NULL, NULL),
(15, 'Crinkles', 'Desserts', 100, 15, 'web5.jpg', 'normal', NULL, NULL),
(18, 'fishda', 'Main Dishes', 200, 37, '550884818_1066900732318507_1897651687058388133_n.jpg', 'normal', NULL, NULL),
(19, 'itlog ', 'Side Dishes', 20, 20, 'newprofile.png', 'normal', NULL, NULL),
(20, 'Sinigang', 'Main Dishes', 100, 49, 'amberjack-hamachi.jpg', 'normal', NULL, NULL),
(21, 'Manga', 'Desserts', 20, 44, 'manga.jpg', 'normal', NULL, NULL),
(22, 'Atchara', 'Side Dishes', 30, 31, 'atchara.jpg', 'normal', NULL, NULL),
(23, 'Sushi', 'Side Dishes', 345, 0, 'sushi.jpg', 'normal', NULL, NULL),
(24, 'Musubi', 'Side Dishes', 60, 50, 'images.jpg', 'normal', NULL, NULL),
(25, 'Samyang', 'Main Dishes', 120, 20, 'images (1).jpg', 'normal', '2029-12-20', '50 grams');

-- --------------------------------------------------------

--
-- Table structure for table `product_categories`
--

CREATE TABLE `product_categories` (
  `id` int(11) NOT NULL,
  `category_name` varchar(100) NOT NULL,
  `is_custom` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_categories`
--

INSERT INTO `product_categories` (`id`, `category_name`, `is_custom`, `created_at`) VALUES
(1, 'Main Dishes', 0, '2025-10-17 20:33:56'),
(2, 'Side Dishes', 0, '2025-10-17 20:33:56'),
(3, 'Desserts', 0, '2025-10-17 20:33:56'),
(4, 'drinks', 0, '2025-10-18 08:41:05'),
(5, 'Apetizer', 0, '2025-10-18 08:46:37'),
(6, 'Snacks', 0, '2025-10-25 12:59:31');

-- --------------------------------------------------------

--
-- Table structure for table `restocking`
--

CREATE TABLE `restocking` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `current_stock` decimal(10,2) DEFAULT NULL,
  `restock_quantity` decimal(10,2) NOT NULL,
  `cost_per_unit` decimal(10,2) NOT NULL,
  `final_price` decimal(10,2) NOT NULL,
  `expiration_date` date NOT NULL,
  `status` varchar(20) DEFAULT 'completed',
  `restock_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `restocking`
--

INSERT INTO `restocking` (`id`, `product_id`, `product_name`, `current_stock`, `restock_quantity`, `cost_per_unit`, `final_price`, `expiration_date`, `status`, `restock_date`) VALUES
(1, 1, 'Pastil', 50.00, 50.00, 90.00, 110.00, '2025-10-30', 'completed', '2025-10-23 00:57:19'),
(2, 1, 'Pastil', 20.00, 20.00, 70.00, 90.00, '2025-10-30', 'completed', '2025-10-23 00:57:42'),
(3, 2, 'Sushi', 50.00, 50.00, 100.00, 150.00, '2025-10-30', 'completed', '2025-10-23 00:59:43'),
(4, 2, 'Sushi', 20.00, 20.00, 70.00, 120.00, '2025-10-30', 'completed', '2025-10-23 01:00:03'),
(5, 3, 'Lasagna', 30.00, 30.00, 90.00, 120.00, '2025-10-29', 'completed', '2025-10-23 01:01:06'),
(6, 4, 'Pancit', 40.00, 40.00, 70.00, 90.00, '2025-10-30', 'completed', '2025-10-23 02:56:08'),
(9, 7, 'Ice Cream', 2.00, 2.00, 70.00, 90.00, '2025-10-30', 'completed', '2025-10-27 21:04:26'),
(10, 6, 'Atchara', 20.00, 20.00, 90.00, 120.00, '2025-10-30', 'completed', '2025-10-27 21:36:23'),
(11, 6, 'Atchara', 30.00, 30.00, 90.00, 120.00, '2025-10-30', 'completed', '2025-10-27 21:37:00'),
(12, 5, 'Nachos', 10.00, 10.00, 80.00, 110.00, '2025-10-30', 'completed', '2025-10-28 04:29:56'),
(13, 5, 'Nachos', 30.00, 30.00, 79.00, 109.00, '2026-01-29', 'completed', '2025-10-28 04:55:03'),
(14, 8, 'Musubi', 20.00, 20.00, 80.00, 100.00, '2026-01-29', 'completed', '2025-10-28 04:57:54'),
(15, 9, 'Samyang', 20.00, 20.00, 60.00, 80.00, '2026-01-29', 'completed', '2025-10-28 10:49:27'),
(16, 9, 'Samyang', 20.00, 20.00, 10.00, 30.00, '2026-01-27', 'completed', '2025-10-28 11:08:23'),
(17, 9, 'Samyang', 30.00, 30.00, 70.00, 90.00, '2026-01-29', 'completed', '2025-10-28 11:41:01'),
(18, 10, 'Kare-kare', 5.00, 5.00, 80.00, 110.00, '2026-01-30', 'completed', '2025-10-28 11:44:50'),
(19, 6, 'Atchara', 10.00, 10.00, 70.00, 100.00, '2026-01-29', 'completed', '2025-10-28 12:00:04'),
(20, 6, 'Atchara', 10.00, 10.00, 80.00, 110.00, '2026-01-28', 'completed', '2025-10-28 12:04:57'),
(21, 6, 'Atchara', 10.00, 10.00, 60.00, 90.00, '2026-01-30', 'completed', '2025-10-28 12:12:21'),
(22, 10, 'Kare-kare', 20.00, 20.00, 90.00, 120.00, '2026-01-30', 'completed', '2025-10-28 14:04:48'),
(29, 10, 'Kare-kare', 50.00, 50.00, 120.00, 150.00, '2026-01-28', 'completed', '2025-10-28 14:52:00'),
(30, 11, 'Steak', 20.00, 20.00, 120.00, 160.00, '2026-02-05', 'completed', '2025-11-05 15:29:04'),
(31, 11, 'Steak', 2.00, 2.00, 150.00, 190.00, '2026-02-19', 'completed', '2025-11-05 19:19:38'),
(32, 13, 'Takoyaki', 4.00, 4.00, 20.00, 40.00, '2026-02-17', 'completed', '2025-11-05 19:42:51'),
(33, 11, 'Steak', 5.00, 5.00, 400.00, 440.00, '2026-02-18', 'completed', '2025-11-05 20:38:53'),
(34, 13, 'Takoyaki', 5.00, 5.00, 56.00, 76.00, '2026-02-28', 'completed', '2025-11-05 20:43:01'),
(35, 13, 'Takoyaki', 3.00, 3.00, 190.00, 210.00, '2026-02-21', 'completed', '2025-11-05 20:43:40');

-- --------------------------------------------------------

--
-- Table structure for table `stock_history`
--

CREATE TABLE `stock_history` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `type` enum('stock_in','stock_out') NOT NULL,
  `quantity` decimal(10,2) NOT NULL,
  `previous_stock` decimal(10,2) DEFAULT NULL,
  `new_stock` decimal(10,2) DEFAULT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp(),
  `expiration_batch` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `stock_history`
--

INSERT INTO `stock_history` (`id`, `product_id`, `type`, `quantity`, `previous_stock`, `new_stock`, `date`, `expiration_batch`) VALUES
(1, 1, 'stock_in', 50.00, 0.00, 50.00, '2025-10-23 00:57:19', NULL),
(2, 1, 'stock_in', 20.00, 0.00, 20.00, '2025-10-23 00:57:42', NULL),
(3, 2, 'stock_in', 50.00, 0.00, 50.00, '2025-10-23 00:59:43', NULL),
(4, 2, 'stock_in', 20.00, 0.00, 20.00, '2025-10-23 01:00:03', NULL),
(5, 3, 'stock_in', 30.00, 0.00, 30.00, '2025-10-23 01:01:06', NULL),
(6, 4, 'stock_in', 40.00, 0.00, 40.00, '2025-10-23 02:56:08', NULL),
(7, 1, 'stock_out', 1.00, 70.00, 69.00, '2025-10-23 03:22:46', NULL),
(8, 1, 'stock_out', 1.00, 69.00, 68.00, '2025-10-23 03:28:38', NULL),
(9, 1, 'stock_out', 1.00, 68.00, 67.00, '2025-10-23 03:53:05', NULL),
(10, 2, 'stock_out', 19.00, 70.00, 51.00, '2025-10-25 12:54:37', NULL),
(11, 1, 'stock_out', 1.00, 70.00, 69.00, '2025-10-28 20:38:25', NULL),
(12, 4, 'stock_out', 1.00, 40.00, 39.00, '2025-10-28 20:38:27', NULL),
(13, 5, 'stock_out', 1.00, 40.00, 39.00, '2025-10-28 20:38:38', NULL),
(14, 9, 'stock_out', 2.00, 20.00, 18.00, '2025-10-28 20:47:37', NULL),
(0, 2, 'stock_out', 2.00, 70.00, 68.00, '2025-11-04 19:56:21', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `super_admin_users`
--

CREATE TABLE `super_admin_users` (
  `super_admin_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `last_login` timestamp NULL DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `role_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `super_admin_users`
--

INSERT INTO `super_admin_users` (`super_admin_id`, `username`, `password`, `email`, `full_name`, `created_at`, `last_login`, `is_active`, `role_id`) VALUES
(1, 'admin', '$2y$10$gBR26WV9yIsLqnw1b/Q10OqcmxfCkZFAvT5dzAqaO4WbQL5Mi.uVa', 'admin01@gmail.com', 'Jeff Feliciano', '2025-09-26 19:27:17', NULL, 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `Id` int(10) NOT NULL,
  `FirstName` varchar(50) NOT NULL,
  `LastName` varchar(50) NOT NULL,
  `Email` varchar(50) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `Password` varchar(255) DEFAULT NULL,
  `role_id` int(11) NOT NULL DEFAULT 4,
  `profile_picture` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `id_document` varchar(255) DEFAULT NULL,
  `verification_status` enum('pending','approved','rejected') DEFAULT NULL,
  `verification_date` datetime DEFAULT NULL,
  `verification_notes` text DEFAULT NULL,
  `discount_type` enum('none','pwd','senior') DEFAULT 'none',
  `discount_rate` decimal(5,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`Id`, `FirstName`, `LastName`, `Email`, `username`, `Password`, `role_id`, `profile_picture`, `phone`, `address`, `id_document`, `verification_status`, `verification_date`, `verification_notes`, `discount_type`, `discount_rate`) VALUES
(1, 'jeff', 'feliciano', 'jeje@gmail.com', NULL, '202cb962ac59075b964b07152d234b70', 4, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'none', 0.00),
(2, 'jeff', 'feliciano', 'admins@gmail.com', NULL, '9ed6a5571323d50fd224af605b4ae077', 4, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'none', 0.00),
(3, 'Jeff', 'Feliciano', 'anne@gmail.com', NULL, '7440da479f6533e79ab58fc153307c3b', 4, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'none', 0.00),
(4, 'jeffer', 'ciano', 'jeffreidastory@gmail.com', 'jeff1', '$2y$10$XzrsMlnXr7urxqnDSoWpcO75IIDUfi240Dt21/YR/ZU', 4, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'none', 0.00),
(5, 'nat', 'tnatna', 'ann@gmail.com', 'nath', '$2y$10$LLVlAHJr2N.lYkPhRZLmMudDYitHCWEQGd8.fj7MV3BYG.mZ/vED6', 4, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'none', 0.00),
(6, 'eto', 'sample', 'janidscefchua19@gmail.com', 'sample', '$2y$10$oEo40L1TFIEsMWF6QW/Q1OHcgWx4l44mHs8hKBG0b2c7qfp.03WIm', 4, '68dfc70b943b8_pfp.png', '09787856555', 'Kaypian, bulacan Sanjose', '68dfcac6b238c_sampol.jpg', 'approved', '2025-10-03 15:08:42', '', 'none', 0.00),
(8, 'denisead', 'Wonwoo', 'den@gmail.com', 'Den', '$2y$10$1DRsavAY1t7yyllGWvQhVux4MUkrVQ2rkssAaH.FdWBAnm5cCZgsu', 4, '68d8135dc5de2_newprofile.png', '09455423535', 'Kaypian', '68e1444bee310_sampol.jpg', 'approved', '2025-10-04 17:59:30', '', 'none', 0.00),
(11, 'Grace', 'anta', 'admin01@gmail.com', 'admin01', '$2y$10$XB5FM5jBa46ka3hkDMOJIOwZllyfyxI8RD29TQ0OxwIhHn3oL6zyK', 2, '68dccfb5aabbb_profile.png', '0935444234', 'Mexico', NULL, NULL, NULL, NULL, 'none', 0.00),
(12, 'jays', 'yajs', 'crew01@gmail.com', 'crew01', '$2y$10$YxcOsHCx6v29SmAb.HldyusuGj3xxQYMU6.XniZOfWQBEbcmHP4Mq', 3, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'none', 0.00),
(13, 'adsyui', 'qweert', 'qwer@gmail.com', 'qwer', '$2y$10$bEKHHy1.XQICUjkin60dCOzhtZTJ.tgG6BnYHu9SNLDUgFCd9QaBa', 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'none', 0.00),
(14, 'jaysss', 'yajss', 'jeffreidastoryasd@gmail.com', 'Jaysss', '$2y$10$yEZ.bnsQJDYnLksEYohkaew6dlrzFHfbfyuO/EvFnuYMae1y30JQe', 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'none', 0.00),
(15, 'raven', 'pablo', 'rjven@gmail.com', 'rjven', '$2y$10$CQhYy33l3MhE/qJLQY5XZOpBNfa64sfy4NDIaE9HZSuD02pO.nHly', 4, '68d82d95ace6e_profile.jpg', '09455423535', 'kaypian', '68dfbca300f47_sample.jpg', 'approved', '2025-10-03 14:08:22', '', 'none', 0.00),
(16, 'Cora', 'Feliciano', 'Cora@gmail.com', 'Cora', '$2y$10$T7QAY1ErPnG2hdnR0uXUUuo.e.XX0K8mrtdJo6U0pCxStf7TAdyHm', 4, '68dab83d6c452_profile.jpg', '09654634523', 'HONGKONG', '68dfb935f1659_sampol.jpg', 'approved', '2025-10-03 13:58:19', '', 'none', 0.00),
(17, 'jay', 'galang', 'jay@gmail.com', 'jay123', '$2y$10$pTGPaEep0nQ1ogGfHCFGRuF4IBhcMWkB2QDNgTKr5vpCtqTYbiqHS', 4, '68dd3d51e75e0_pfp.png', '09275604562', 'Bagong Silang, QC', '68dfbdee1287f_sampol.jpg', 'approved', '2025-10-03 14:23:32', '', 'none', 0.00),
(18, 'Aira', 'Feliciano', 'aira@gmail.com', 'Aira', '$2y$10$Y6h.kLaoh0NKOrLyn2wugOt5yZftM1dzCCOTdiY8V3fV4zDwYJ6d6', 4, '68df889e8f405_seo yeaji.jpg', '09944767382', 'Kaypian Hills, San Jose Bulacan', '68dfb224185e3_sample.jpg', 'approved', '2025-10-03 13:51:04', '', 'none', 0.00),
(19, 'Jeff', 'Feliciano', 'Jeff@gmail.com', 'Jeff123', '$2y$10$3qAmFTLgYdgy.F9f2L/Gpe1FljNLcB76fdI1OuKQxRMLVGKj2DLLm', 4, '68dfc6ac79765_pfp.png', '09944767542', 'Kaypian, bulacan', '68dfc693d51bc_sampol.jpg', 'approved', '2025-10-03 14:51:10', '', 'none', 0.00),
(20, 'Grace', 'Arcella', 'Grace@gmail.com', 'Grace', '$2y$10$p5NYtambNiyJUNsw0rd.ou2dh9jp2qRpKd8D2WtmtQLv9SNTmWywG', 4, NULL, NULL, NULL, '68dfdc92ddb3b_sample.jpg', 'approved', '2025-10-03 16:24:32', '', 'none', 0.00),
(21, 'Cedric', 'Feliciano', 'Ced@gmail.com', 'Ced', '$2y$10$eYfulcFwBCZOg/gAZGVNludjXCD38d.tX93Pww8mRR8z0PaAkcnEy', 4, NULL, '09324232544', 'Kaypian Huills', '68dfee0e599f7_sampol.jpg', 'approved', '2025-10-03 17:39:01', '', 'none', 0.00),
(22, 'Yeaji', 'Seo', 'seoyeji@gmail.com', 'Seo', '$2y$10$/aHrMQAE7UV0fy8AimTjau5NNP75zAOHdq4IlMjOp6sPFNGcSY52K', 4, NULL, NULL, NULL, '68dff0eebb750_sampol.jpg', 'approved', '2025-10-03 17:51:21', '', 'none', 0.00),
(23, 'Naksu', 'Go', 'Nakse@gmail.com', 'Nakse', '$2y$10$sW4nBxi83ltVsi.7ptoVh.bdV0DwPjup6tv3uUy8UOR40u2c4ZOeG', 4, NULL, NULL, NULL, '68dff1fed55e0_sampol.jpg', 'approved', '2025-10-03 17:55:47', '', 'none', 0.00),
(24, 'Jang', 'Uk', 'jang@gmail.com', 'Jang', '$2y$10$Xtq5647sOt0V0YqvSQE/KO5e5h6cTMP05C7uvRFIdFW3kq5ALghzC', 4, NULL, NULL, NULL, '68dff432c0c29_sample.jpg', 'approved', '2025-10-03 18:05:19', '', 'none', 0.00),
(25, 'Seo', 'Yul', 'Yul@gmail.com', 'Yul', '$2y$10$6fBfu.I.qdrdCcgO96a1M.dnPD6yw6ZOdprkTv9JbG47tNLm/SAei', 4, NULL, NULL, NULL, '68e045a654488_sampol.jpg', 'approved', '2025-10-04 17:41:13', '', 'none', 0.00),
(26, 'Mudeok', 'Yeon', 'Muds@gmail.com', 'Muds', '$2y$10$tHBJ5mndp97C2NMSBt8r1OkuCzm2etxNNtBr71BDNRctExae/XpDi', 4, '68e14f0402cbf_seo yeaji.jpg', '09786785535', 'Bulacan , Palmera', '68e151dad1eb4_sample.jpg', 'approved', '2025-10-04 18:57:19', NULL, 'none', 0.00),
(27, 'Vince', 'Nagal', 'naksujin024@gmail.com', 'Nathy', '$2y$10$3eiTSnEcqdz06gmveGpF.uZ1NYMlLbxvbnICJjyJhimYf.PG808tO', 4, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'none', 0.00),
(28, 'Jay', 'Mon', 'soyeaji24@gmail.com', 'Mon', '$2y$10$IkElPbyzUHJuAZaMYsYWhefzipYQr99.IDkvIyoShLR5OLLWlDq/a', 4, '68e2ea019d8d2_image-removebg-preview.png', '09455423535', '241 Kaypian Hills, Kaypian, San Jose Del Monte, Bulacan, 3023, Philippines', '68e2eb0d1b2fe_sampol.jpg', 'approved', '2025-10-06 00:07:24', NULL, 'none', 0.00),
(29, 'Graces', 'Wonwoo', 'Koricsvagabond@gmail.com', 'Gr0123', '$2y$10$DnNGAl0sLPShf579C0Poaeo1Yt8DRR9VSvnSq.a.snhZvYC2ZXzT2', 4, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'none', 0.00),
(30, 'Vincenzo', 'Cassano', 'jffrsnfeliciano0000@gmail.com', 'Mafia', '$2y$10$YW2JKNrqxTzpq6FPwz3/X.YB22aAPzc7dLzglAnx3SYzzDsisAKb2', 4, NULL, '09944767382', '241 Kaypian Hills, Kaypian, San Jose Del Monte, Bulacan, 3023, Philippines', '68e3f653480a6_sample_pwd.png', 'approved', '2025-10-06 19:03:31', NULL, NULL, NULL),
(31, 'Seolran', 'Jin', 'corafeliciano09@gmail.com', 'Jin', '$2y$10$oGmVNT4o0hECPJ1jPNuxgOGN/vKg7ApmvTnl.ZlpYXk4m8pQs9XqG', 4, NULL, '09944767382', 'Unit 12, 12th Floor, AD Building,  San Antonio Village, Makati City, Metro Manila, 4245, Philippines', '68e4048da9967_sample_pwd.png', 'approved', '2025-10-06 21:02:46', NULL, 'none', 0.00),
(32, 'Aira', 'Araneta', 'aywaaraneta@gmail.com', 'Aira24', '$2y$10$Wd/JyNZm3iq3Rgm3OVisu.YH/yEzOxoGW/9BDcpkKLXY31qRJlXAe', 4, '68f274d48c127_1760720084.jpg', '09445663366', '256 Kaypian Hills, Carrisa, San Jose Del Monte, Bulacan, 3023', '68e69883ce225_sample_pwd.png', 'approved', '2025-10-08 20:46:50', NULL, 'none', 0.00),
(33, 'Romeo', 'Feliciano', 'vincenzocasaano24@gmail.com', 'Roms', '$2y$10$4244l6Z93yvhVjSCT8jUCOCT5YIE3n.5IGWqHdnlTwmqPh1rfWS6W', 4, NULL, '09944767333', '223 Kaypian Hills, Phase 5, San Jose Del Monte, Bulacan, 3024', NULL, NULL, NULL, NULL, 'none', 0.00),
(34, 'Ced', 'Felic', 'graceanneee25@gmail.com', 'Cedric', '$2y$10$4/.GT5qYu6.TPigbuFWZRuRZY5aPP/VVqtGlULcyEy3cdeZdjTBAi', 4, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'none', 0.00),
(35, 'Lubian', 'Gener', 'daxal44183@fixwap.com', 'Galang', '$2y$10$4RzbgrIxTkDV9B7Thkrl/.TT4xS.Aok7WC18mAUUSMQ/bfTWz9r3a', 4, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'none', 0.00),
(36, 'Jay ', 'Galang', 'jjhayngalang@gmail.com', 'Muds01', '$2y$10$HUcbqNXpUuPAiB.TPSxBNuf.ePtgbaaUiMu4i3rjx7YczwAGc.Uuq', 4, NULL, '09654234545', '342, Kaypian, San Jose, Bulacam, 2032', '68fcc74ee08a1_sampol.jpg', 'approved', '2025-10-25 14:49:49', NULL, 'none', 0.00),
(0, 'denise', 'feliciano', 'nshirly05@gmail.com', 'Denise', '$2y$10$WnIOw02wF5oOtqiE1kDD5enuUHKwOkQqCucg9uzzaT0q.XLyNPuXW', 4, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'none', 0.00),
(0, 'Lubiansy', 'Galangsy', 'pnina0114@gmail.com', 'Lars', '$2y$10$UFlTggz38Sga8ABwJ3BKA.oAP9YeOHIeE6W8IoSkii.W3dWlUbMRa', 4, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'none', 0.00);

-- --------------------------------------------------------

--
-- Table structure for table `user_roles`
--

CREATE TABLE `user_roles` (
  `role_id` int(11) NOT NULL,
  `role_name` varchar(50) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_roles`
--

INSERT INTO `user_roles` (`role_id`, `role_name`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Super Admin', 'Full system access with all permissions', '2025-09-26 21:32:16', '2025-09-26 21:32:16'),
(2, 'Admin', 'Administrative access with elevated permissions', '2025-09-26 21:32:16', '2025-09-26 21:32:16'),
(3, 'Crew', 'Staff/crew access with limited permissions', '2025-09-26 21:32:16', '2025-09-26 21:32:16'),
(4, 'Customer', 'Access for customers with basic functionality', '2025-09-26 21:32:16', '2025-09-26 21:32:16');

-- --------------------------------------------------------

--
-- Table structure for table `verification_history`
--

CREATE TABLE `verification_history` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `status` enum('pending','approved','rejected') NOT NULL,
  `created_at` datetime NOT NULL,
  `user_name` varchar(255) DEFAULT NULL,
  `id_document` varchar(255) DEFAULT NULL,
  `admin_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `verification_history`
--

INSERT INTO `verification_history` (`id`, `user_id`, `status`, `created_at`, `user_name`, `id_document`, `admin_name`) VALUES
(2, 21, 'approved', '2025-10-03 17:32:52', NULL, NULL, 'Grace anta'),
(4, 21, 'approved', '2025-10-03 17:39:01', 'Cedric Feliciano', '68dfee0e599f7_sampol.jpg', 'Grace anta'),
(5, 22, 'approved', '2025-10-03 17:51:21', NULL, '68dff0eebb750_sampol.jpg', 'Grace anta'),
(7, 23, 'approved', '2025-10-03 17:55:47', NULL, '68dff1fed55e0_sampol.jpg', 'Grace anta'),
(8, 24, 'approved', '2025-10-03 18:05:19', 'Jang Uk (Jang)', '68dff432c0c29_sample.jpg', 'Grace anta'),
(9, 24, 'approved', '2025-10-03 18:05:19', 'Jang Uk (Jang)', '68dff432c0c29_sample.jpg', 'Grace anta'),
(10, 24, 'approved', '2025-10-03 18:05:19', 'Jang Uk (Jang)', '68dff432c0c29_sample.jpg', 'Grace anta'),
(11, 25, 'approved', '2025-10-04 17:41:13', 'Seo Yul (Yul)', '68e045a654488_sampol.jpg', 'Grace anta'),
(12, 25, 'approved', '2025-10-04 17:41:13', 'Seo Yul (Yul)', '68e045a654488_sampol.jpg', 'Grace anta'),
(13, 25, 'approved', '2025-10-04 17:41:13', 'Seo Yul (Yul)', '68e045a654488_sampol.jpg', 'Grace anta'),
(14, 25, 'approved', '2025-10-04 17:41:13', 'Seo Yul (Yul)', '68e045a654488_sampol.jpg', 'Grace anta'),
(15, 25, 'approved', '2025-10-04 17:41:13', 'Seo Yul (Yul)', '68e045a654488_sampol.jpg', 'Grace anta'),
(16, 25, 'approved', '2025-10-04 17:41:13', 'Seo Yul (Yul)', '68e045a654488_sampol.jpg', 'Grace anta'),
(18, 25, 'approved', '2025-10-04 17:41:13', 'Seo Yul (Yul)', '68e045a654488_sampol.jpg', 'Grace anta'),
(19, 25, 'approved', '2025-10-04 17:41:13', 'Seo Yul (Yul)', '68e045a654488_sampol.jpg', 'Grace anta'),
(20, 25, 'approved', '2025-10-04 17:41:13', 'Seo Yul (Yul)', '68e045a654488_sampol.jpg', 'Grace anta'),
(21, 25, 'approved', '2025-10-04 17:41:13', 'Seo Yul (Yul)', '68e045a654488_sampol.jpg', 'Grace anta'),
(22, 25, 'approved', '2025-10-04 17:41:13', 'Seo Yul (Yul)', '68e045a654488_sampol.jpg', 'Grace anta'),
(23, 25, 'approved', '2025-10-04 17:41:13', 'Seo Yul (Yul)', '68e045a654488_sampol.jpg', 'Grace anta'),
(24, 25, 'approved', '2025-10-04 17:41:13', 'Seo Yul (Yul)', '68e045a654488_sampol.jpg', 'Grace anta'),
(25, 25, 'approved', '2025-10-04 17:41:13', 'Seo Yul (Yul)', '68e045a654488_sampol.jpg', 'Grace anta'),
(26, 25, 'approved', '2025-10-04 17:41:13', 'Seo Yul (Yul)', '68e045a654488_sampol.jpg', 'Grace anta'),
(27, 25, 'approved', '2025-10-04 17:41:13', 'Seo Yul (Yul)', '68e045a654488_sampol.jpg', 'Grace anta'),
(28, 8, 'approved', '2025-10-04 17:59:30', 'denisead Wonwoo (Den)', '68e1444bee310_sampol.jpg', 'Grace anta'),
(29, 26, 'approved', '2025-10-04 18:57:19', 'Mudeok Yeon (Muds)', '68e151dad1eb4_sample.jpg', 'Grace anta'),
(30, 26, 'approved', '2025-10-04 18:57:19', 'Mudeok Yeon (Muds)', '68e151dad1eb4_sample.jpg', 'Grace anta'),
(31, 28, 'approved', '2025-10-06 00:07:24', 'Jay Mon (Mon)', '68e2eb0d1b2fe_sampol.jpg', 'Grace anta'),
(32, 30, 'pending', '0000-00-00 00:00:00', NULL, NULL, ''),
(33, 31, 'approved', '2025-10-06 21:02:46', 'Seolran Jin (Jin)', '68e4048da9967_sample_pwd.png', 'Grace anta'),
(34, 32, 'approved', '2025-10-08 20:46:50', 'Aira Araneta (Aira24)', '68e69883ce225_sample_pwd.png', 'Grace anta'),
(35, 36, 'approved', '2025-10-25 14:49:49', 'Jay  Galang (Muds01)', '68fcc74ee08a1_sampol.jpg', 'Grace anta');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_user_product` (`user_id`,`product_id`),
  ADD KEY `cart_items_ibfk_2` (`product_id`);

--
-- Indexes for table `delivery_addresses`
--
ALTER TABLE `delivery_addresses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `delivery_tracking`
--
ALTER TABLE `delivery_tracking`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_id` (`order_id`);

--
-- Indexes for table `landing_settings`
--
ALTER TABLE `landing_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `idx_single_record` (`id`);

--
-- Indexes for table `new_products`
--
ALTER TABLE `new_products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_status_logs`
--
ALTER TABLE `order_status_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `crew_id` (`crew_id`);

--
-- Indexes for table `otp_codes`
--
ALTER TABLE `otp_codes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_email` (`email`),
  ADD KEY `idx_otp` (`otp_code`);

--
-- Indexes for table `payment_records`
--
ALTER TABLE `payment_records`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_id_unique` (`order_id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_product_category` (`category_id`);

--
-- Indexes for table `product_categories`
--
ALTER TABLE `product_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `category_name` (`category_name`);

--
-- Indexes for table `restocking`
--
ALTER TABLE `restocking`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `delivery_tracking`
--
ALTER TABLE `delivery_tracking`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `new_products`
--
ALTER TABLE `new_products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=143;

--
-- AUTO_INCREMENT for table `otp_codes`
--
ALTER TABLE `otp_codes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `payment_records`
--
ALTER TABLE `payment_records`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=103;

--
-- AUTO_INCREMENT for table `restocking`
--
ALTER TABLE `restocking`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `delivery_tracking`
--
ALTER TABLE `delivery_tracking`
  ADD CONSTRAINT `fk_delivery_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
