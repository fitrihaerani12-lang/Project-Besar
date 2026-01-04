-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 04, 2026 at 05:01 PM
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
-- Database: `heyrashop`
--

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
-- Table structure for table `carts`
--

CREATE TABLE `carts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `carts`
--

INSERT INTO `carts` (`id`, `user_id`, `product_id`, `quantity`, `created_at`, `updated_at`) VALUES
(13, 2, 21, 1, '2026-01-04 08:50:57', '2026-01-04 08:50:57');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `nama`, `created_at`, `updated_at`) VALUES
(9, 'Korea', '2026-01-01 23:32:37', '2026-01-01 23:32:37'),
(10, 'Jepang', '2026-01-03 10:00:54', '2026-01-03 10:00:54'),
(11, 'China', '2026-01-03 10:01:57', '2026-01-03 10:01:57');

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
(4, '2025_12_27_101818_add_product_fields_to_products_table', 2),
(5, '2025_12_28_051554_create_categories_table', 3),
(6, '2026_01_01_162415_add_category_id_to_products_table', 4),
(7, '2026_01_02_061539_cleanup_database_schema', 5),
(8, '2026_01_02_140000_create_missing_cache_table', 6),
(9, '2026_01_02_104651_create_carts_table', 7),
(10, '2026_01_02_104652_create_orders_table', 7),
(11, '2026_01_02_104654_create_order_items_table', 7),
(12, '2026_01_02_124805_add_product_management_fields_to_products_table', 8),
(13, '2026_01_02_124805_create_order_status_history_table', 8),
(14, '2026_01_02_124805_create_product_images_table', 8),
(15, '2026_01_02_124806_add_tracking_fields_to_orders_table', 8),
(16, '2026_01_02_142435_drop_unused_tables', 9);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `total_price` decimal(12,2) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `shipping_address` text NOT NULL,
  `payment_method` varchar(255) DEFAULT NULL,
  `payment_status` varchar(255) NOT NULL DEFAULT 'unpaid',
  `tracking_number` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `total_price`, `status`, `shipping_address`, `payment_method`, `payment_status`, `tracking_number`, `created_at`, `updated_at`) VALUES
(1, 2, 167000.00, 'pending', 'bandung', NULL, 'unpaid', NULL, '2026-01-02 03:52:39', '2026-01-02 03:52:39'),
(2, 2, 618736.00, 'completed', 'eko', NULL, 'unpaid', NULL, '2026-01-02 03:59:54', '2026-01-02 06:52:50'),
(3, 2, 468.00, 'completed', 'Jl. Soekarno Hatta No. 60', NULL, 'paid', NULL, '2026-01-02 06:54:34', '2026-01-02 06:55:53'),
(4, 2, 835000.00, 'completed', 'Jl. Soekarno Hatta No. 60', NULL, 'paid', NULL, '2026-01-02 07:10:30', '2026-01-02 07:11:11'),
(5, 2, 167000.00, 'completed', 'Jl.Veteran No. 08 Purwakarta', NULL, 'paid', NULL, '2026-01-02 07:21:15', '2026-01-02 07:22:17'),
(6, 2, 780000.00, 'completed', 'asdfghjkl', NULL, 'paid', NULL, '2026-01-04 08:23:55', '2026-01-04 08:27:58');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(12,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `price`, `created_at`, `updated_at`) VALUES
(6, 6, 26, 1, 780000.00, '2026-01-04 08:23:56', '2026-01-04 08:23:56');

-- --------------------------------------------------------

--
-- Table structure for table `order_status_history`
--

CREATE TABLE `order_status_history` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `status` varchar(255) NOT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_status_history`
--

INSERT INTO `order_status_history` (`id`, `order_id`, `status`, `notes`, `created_at`, `updated_at`) VALUES
(1, 2, 'completed', NULL, '2026-01-02 06:52:50', '2026-01-02 06:52:50'),
(2, 3, 'pending', 'Order placed successfully', '2026-01-02 06:54:34', '2026-01-02 06:54:34'),
(3, 3, 'completed', NULL, '2026-01-02 06:55:53', '2026-01-02 06:55:53'),
(4, 4, 'pending', 'Order placed successfully', '2026-01-02 07:10:30', '2026-01-02 07:10:30'),
(5, 4, 'completed', NULL, '2026-01-02 07:11:11', '2026-01-02 07:11:11'),
(6, 5, 'pending', 'Order placed successfully', '2026-01-02 07:21:15', '2026-01-02 07:21:15'),
(7, 5, 'completed', NULL, '2026-01-02 07:22:17', '2026-01-02 07:22:17'),
(8, 6, 'pending', 'Order placed successfully', '2026-01-04 08:23:56', '2026-01-04 08:23:56'),
(9, 6, 'completed', NULL, '2026-01-04 08:27:58', '2026-01-04 08:27:58');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `sku` varchar(255) DEFAULT NULL,
  `category_id` bigint(20) UNSIGNED DEFAULT NULL,
  `nama` varchar(255) NOT NULL,
  `deskripsi` text NOT NULL,
  `harga` bigint(20) NOT NULL,
  `discount_price` decimal(12,2) DEFAULT NULL,
  `stok` int(11) NOT NULL DEFAULT 0,
  `weight` int(11) DEFAULT NULL COMMENT 'Weight in grams',
  `gambar` varchar(255) NOT NULL,
  `status` enum('draft','active','inactive') NOT NULL DEFAULT 'active',
  `tags` text DEFAULT NULL,
  `sold_count` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `sku`, `category_id`, `nama`, `deskripsi`, `harga`, `discount_price`, `stok`, `weight`, `gambar`, `status`, `tags`, `sold_count`, `created_at`, `updated_at`) VALUES
(20, NULL, 11, 'Top Stylish', 'Bahan premium dari china', 250000, NULL, 5, NULL, 'DmxPPAMaGLlFC0Q1EZDTbAdOUPl5biAJ7yErZJNv.jpg', 'active', NULL, 0, '2026-01-03 10:04:38', '2026-01-03 10:04:38'),
(21, NULL, 9, 'Set Casual', '2 in 1 dari korea berbahan premium', 470000, NULL, 3, NULL, 'Y0DKhxw2ptyJl6znJsqo6IOjb8LsN4E1XzUqg0WK.jpg', 'active', NULL, 0, '2026-01-03 10:06:20', '2026-01-03 10:06:20'),
(22, NULL, 10, 'Set Collection', 'Collection terbaru dari jepang', 600000, NULL, 4, NULL, 'TsaG7rCrw0tK4SPkMeT3FIYKANDxc2P5A9uAoDrV.jpg', 'active', NULL, 0, '2026-01-03 10:07:44', '2026-01-03 10:07:44'),
(23, NULL, 9, 'Korean skirt', 'Rok berkualitas dari korea', 150000, NULL, 8, NULL, 'LV7WjalAOrnkSTb0kHMtWp5nmfXHeccjJFqUUEpj.jpg', 'active', NULL, 0, '2026-01-03 10:09:24', '2026-01-03 10:09:24'),
(25, NULL, 11, 'Cardingan', 'free gift untuk 3 pembeli pertama', 148000, NULL, 12, NULL, 'd18SfTq2C3D7LtfAG2Ri2WeyWIEx1A4oFfl3car2.jpg', 'active', NULL, 0, '2026-01-03 23:36:41', '2026-01-04 07:51:02'),
(26, NULL, 10, 'Baju Adat', 'premium punya', 780000, NULL, 10, NULL, 'H0f7q8m8mFyRiOJCdhtXghdosCmbytdsLmv5iHcR.jpg', 'active', NULL, 0, '2026-01-04 06:17:12', '2026-01-04 07:52:42'),
(27, NULL, 10, 'Set Collection again', 'Set Collection again in japan', 740000, NULL, 6, NULL, 'VIs6fAbpQ1tHEqgNh1q1UcHZ0GEvhug7Ibk4B9oE.jpg', 'active', NULL, 0, '2026-01-04 07:49:04', '2026-01-04 07:49:04'),
(29, NULL, 9, 'Set Collection', 'free gift sesuatu', 450000, NULL, 6, NULL, 'l7qSNv8YF2WrqeDwgsuAv5VQ39s3tIfVN9YgiKDw.jpg', 'active', NULL, 0, '2026-01-04 07:50:11', '2026-01-04 08:30:17');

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
('tY8CqQYBSYimRNLUlBPTEvF0oBaKQM3inUSkgApT', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoicllDSTZhSTF6RzhoV0VmQm1mV085bVJiYk9Ya2FDbjRuY0UxRVhRdiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo3OiJsYW5kaW5nIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1767531438),
('vs8WrCGtOT1m6EzRMlyF3hf7Mvc4JcdvW1v1yjf2', 3, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiNXdmeE5UNFk0NDF4RmNWN1hpOEZjTHpYazZXNlFzc1Y1WERxczFhcCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzg6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9jYXRlZ29yaWVzIjtzOjU6InJvdXRlIjtzOjIyOiJhZG1pbi5jYXRlZ29yaWVzLmluZGV4Ijt9czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6Mzt9', 1767542160);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `remember_token`, `created_at`, `updated_at`, `role`) VALUES
(2, 'Fitri User', 'fitri@gmail.com', '$2y$12$V2pRZSjCYALdywvGTHZXMOVccbziYbqCU4QNmpdRSQzoVZXL3w4oO', NULL, '2025-12-27 03:33:39', '2025-12-27 03:33:39', 'user'),
(3, 'Heyra Admin', 'heyra@gmail.com', '$2y$12$K11VNHqhb32d.6lSBBF6QOJ2KEnKk72lQtimxFV8oEpPE55ENyZ4u', 'ZzfhKdNItv5CTed13g7GUJi5l8cmb4jDQykv5wwQIDE3p1rhOiaSgkndF78b', '2025-12-27 03:33:39', '2025-12-27 03:33:39', 'admin');

--
-- Indexes for dumped tables
--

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
-- Indexes for table `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `carts_user_id_foreign` (`user_id`),
  ADD KEY `carts_product_id_foreign` (`product_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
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
  ADD KEY `orders_user_id_foreign` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_items_order_id_foreign` (`order_id`),
  ADD KEY `order_items_product_id_foreign` (`product_id`);

--
-- Indexes for table `order_status_history`
--
ALTER TABLE `order_status_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_status_history_order_id_foreign` (`order_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `products_sku_unique` (`sku`),
  ADD KEY `products_category_id_foreign` (`category_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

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
-- AUTO_INCREMENT for table `carts`
--
ALTER TABLE `carts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `order_status_history`
--
ALTER TABLE `order_status_history`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `carts`
--
ALTER TABLE `carts`
  ADD CONSTRAINT `carts_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `carts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_status_history`
--
ALTER TABLE `order_status_history`
  ADD CONSTRAINT `order_status_history_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
