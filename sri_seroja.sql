-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 29, 2025 at 01:44 PM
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
-- Database: `sri_seroja`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `category_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`category_id`, `category_name`) VALUES
(1, 'Bodymist'),
(2, 'Colognemist'),
(3, 'Eau De Toilette'),
(4, 'Eau De Parfum');

-- --------------------------------------------------------

--
-- Table structure for table `delivery`
--

CREATE TABLE `delivery` (
  `delivery_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `address` varchar(255) NOT NULL,
  `delivery_status` varchar(50) DEFAULT 'Pending',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `delivery`
--

INSERT INTO `delivery` (`delivery_id`, `order_id`, `address`, `delivery_status`, `created_at`, `updated_at`) VALUES
(5, 48, 'Alamat pelanggan di sini', 'Pending', '2025-10-18 02:00:37', '2025-10-18 02:00:37'),
(6, 49, 'Alamat pelanggan di sini', 'Pending', '2025-10-18 02:19:30', '2025-10-18 02:19:30'),
(7, 50, 'Alamat pelanggan di sini', 'Shipped', '2025-10-18 02:31:18', '2025-10-18 02:40:58'),
(8, 51, 'Alamat pelanggan di sini', 'Delivered', '2025-10-18 02:37:29', '2025-10-18 02:41:20'),
(9, 53, 'Alamat pelanggan di sini', 'Pending', '2025-10-19 20:18:13', '2025-10-19 20:18:13'),
(10, 55, 'Alamat pelanggan di sini', 'Pending', '2025-10-19 20:26:18', '2025-10-19 20:26:18'),
(11, 57, 'Alamat pelanggan di sini', 'Shipped', '2025-10-23 15:05:19', '2025-10-23 15:31:38');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `payment_status` varchar(50) DEFAULT 'Pending',
  `delivery_status` varchar(50) DEFAULT 'Processing',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `total_amount`, `payment_status`, `delivery_status`, `created_at`, `updated_at`) VALUES
(48, 1, 260.00, 'Paid', 'Processing', '2025-10-17 17:59:25', '2025-10-17 18:00:37'),
(49, 2, 260.00, 'Paid', 'Processing', '2025-10-17 18:18:58', '2025-10-17 18:19:30'),
(50, 1, 529.00, 'Paid', 'Processing', '2025-10-17 18:30:38', '2025-10-17 18:31:18'),
(51, 1, 130.00, 'Paid', 'Processing', '2025-10-17 18:37:01', '2025-10-17 18:37:29'),
(52, 2, 130.00, 'Pending', 'Processing', '2025-10-17 18:47:15', '2025-10-17 18:47:15'),
(53, 1, 390.00, 'Paid', 'Processing', '2025-10-19 12:17:35', '2025-10-19 12:18:13'),
(54, 1, 130.00, 'Pending', 'Processing', '2025-10-19 12:25:38', '2025-10-19 12:25:38'),
(55, 1, 130.00, 'Paid', 'Processing', '2025-10-19 12:25:50', '2025-10-19 12:26:18'),
(56, 1, 650.00, 'Pending', 'Processing', '2025-10-19 15:27:36', '2025-10-19 15:27:36'),
(57, 1, 130.00, 'Paid', 'Processing', '2025-10-23 07:04:42', '2025-10-23 07:05:19'),
(58, 1, 130.00, 'Pending', 'Processing', '2025-10-23 07:56:04', '2025-10-23 07:56:04'),
(59, 1, 260.00, 'Pending', 'Processing', '2025-10-23 07:56:55', '2025-10-23 07:56:55');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`) VALUES
(79, 48, 0, 1),
(80, 48, 0, 1),
(81, 49, 0, 1),
(82, 49, 0, 1),
(83, 50, 0, 1),
(84, 50, 0, 1),
(85, 51, 0, 1),
(86, 52, 0, 1),
(87, 53, 0, 1),
(88, 53, 0, 1),
(89, 53, 0, 1),
(90, 54, 0, 1),
(91, 55, 0, 1),
(92, 56, 0, 1),
(93, 56, 0, 4),
(94, 57, 2, 1),
(95, 58, 2, 1),
(96, 59, 1, 1),
(97, 59, 2, 1);

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `payment_id` bigint(20) UNSIGNED NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL,
  `method` varchar(50) DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `payment_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`payment_id`, `order_id`, `amount`, `method`, `status`, `payment_date`) VALUES
(1, 17, 130.00, 'Stripe', 'Success', '2025-10-13 13:10:55'),
(2, 17, 130.00, 'Stripe', 'Success', '2025-10-13 13:14:12'),
(3, 18, 130.00, 'Stripe', 'Success', '2025-10-13 13:15:20'),
(4, 18, 130.00, 'Stripe', 'Success', '2025-10-13 13:15:52'),
(5, 19, 299.00, 'Stripe', 'Success', '2025-10-13 13:25:56'),
(6, 20, 429.00, 'Stripe', 'Success', '2025-10-13 13:27:39'),
(7, 22, 130.00, 'Stripe', 'Success', '2025-10-14 11:03:57'),
(8, 5, 260.00, 'Stripe', 'Success', '2025-10-14 11:09:16'),
(9, 27, 429.00, 'Stripe', 'Success', '2025-10-14 11:38:26'),
(10, 30, 529.00, 'Stripe', 'Success', '2025-10-14 11:48:40'),
(11, 39, 529.00, 'Stripe', 'Success', '2025-10-16 00:09:35'),
(12, 40, 260.00, 'Stripe', 'Success', '2025-10-16 00:13:09'),
(13, 44, 260.00, 'Stripe', 'Success', '2025-10-16 06:59:41'),
(14, 47, 988.00, 'Stripe', 'Success', '2025-10-17 17:41:21'),
(15, 48, 260.00, 'Stripe', 'Success', '2025-10-17 18:00:37'),
(16, 49, 260.00, 'Stripe', 'Success', '2025-10-17 18:19:30'),
(17, 50, 529.00, 'Stripe', 'Success', '2025-10-17 18:31:18'),
(18, 51, 130.00, 'Stripe', 'Success', '2025-10-17 18:37:29'),
(19, 53, 390.00, 'Stripe', 'Success', '2025-10-19 12:18:13'),
(20, 55, 130.00, 'Stripe', 'Success', '2025-10-19 12:26:18'),
(21, 57, 130.00, 'Stripe', 'Success', '2025-10-23 07:05:19');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `product_name` varchar(150) NOT NULL,
  `type` varchar(100) DEFAULT NULL,
  `gender` varchar(20) DEFAULT NULL,
  `size` varchar(50) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `image` varchar(255) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `update_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`product_id`, `product_name`, `type`, `gender`, `size`, `price`, `stock`, `image`, `category_id`, `created_at`, `update_at`) VALUES
(1, 'Sea Salt Coast', 'Bodymist', 'Men', '236ml', 130.00, 5, 'sea.jpg', NULL, '2025-10-08 18:44:07', '2025-10-29 12:43:32'),
(2, 'Lost in Santal', 'Bodymist', 'Men', '236ml', 130.00, 17, 'lostinsantal.jpg', NULL, '2025-10-08 18:44:07', '2025-10-29 12:43:32'),
(3, 'Ocean', 'Colognemist', 'Men', '236ml', 130.00, 0, 'ocean.jpg', NULL, '2025-10-08 18:44:07', '2025-10-29 12:43:32'),
(4, 'Noir', 'Colognemist', 'Men', '236ml', 130.00, 0, 'noir.jpg', NULL, '2025-10-08 18:44:07', '2025-10-29 12:43:32'),
(5, 'Into the Night', 'Bodymist', 'Men', '236ml', 130.00, 0, 'into.jpg', NULL, '2025-10-08 18:44:07', '2025-10-29 12:43:32'),
(6, 'Hello Beautiful', 'Bodymist', 'Women', '236ml', 130.00, 0, 'hello.jpg', NULL, '2025-10-08 18:44:07', '2025-10-29 12:43:32'),
(7, 'Champagne Toast', 'Bodymist', 'Women', '236ml', 130.00, 0, 'champagne.jpg', NULL, '2025-10-08 18:44:07', '2025-10-29 12:43:32'),
(8, 'At The Beach', 'Bodymist', 'Women', '236ml', 130.00, 0, 'atthebeach.jpg', NULL, '2025-10-08 18:44:07', '2025-10-29 12:43:32'),
(9, 'Japanese Cherry Blossom', 'Bodymist', 'Women', '236ml', 130.00, 0, 'japanese.jpg', NULL, '2025-10-08 18:44:07', '2025-10-29 12:43:32'),
(10, 'Chasing Fireflies', 'Bodymist', 'Women', '236ml', 130.00, 0, 'chasing.jpg', NULL, '2025-10-08 18:44:07', '2025-10-29 12:43:32'),
(11, 'Luminous', 'Bodymist', 'Women', '236ml', 130.00, 0, 'luminous.jpg', NULL, '2025-10-08 18:44:07', '2025-10-29 12:43:32'),
(12, 'Man Blue Spirit', 'Eau De Toilette', 'Men', '236ml', 399.00, 0, 'blue.jpg', NULL, '2025-10-08 18:44:07', '2025-10-29 12:43:32'),
(13, 'Man Gold', 'Eau De Toilette', 'Men', '90ml', 399.00, 0, 'man.jpg', NULL, '2025-10-08 18:44:07', '2025-10-29 12:43:32'),
(14, 'Man 800 Black', 'Eau De Toilette', 'Men', '90ml', 399.00, 0, 'zara800black.jpg', NULL, '2025-10-08 18:44:07', '2025-10-29 12:43:32'),
(15, 'Navy Black', 'Eau De Toilette', 'Men', '90ml', 399.00, 12, 'navy-black.jpg', NULL, '2025-10-08 18:44:07', '2025-10-29 12:43:32'),
(16, 'Zara Wonder Rose', 'Eau De Toilette', 'Women', '90ml', 299.00, 90, 'wonder-rose.jpg', NULL, '2025-10-08 18:44:07', '2025-10-29 12:43:32'),
(17, 'Zara Violet Blossom', 'Eau De Parfum', 'Women', '90ml', 299.00, 78, 'violet-blossom.jpg', NULL, '2025-10-08 18:44:07', '2025-10-29 12:43:32'),
(18, 'Zara Gardenia', 'Eau De Parfum', 'Women', '90ml', 299.00, 31, 'gardenia.jpg', NULL, '2025-10-08 18:44:07', '2025-10-29 12:43:32'),
(19, 'Zara Orchid Bloom', 'Eau De Toilette', 'Women', '90ml', 299.00, 100, 'orchid.jpg', NULL, '2025-10-08 18:44:07', '2025-10-29 12:43:32');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `role` enum('user','admin') NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `fullname`, `email`, `password`, `phone`, `address`, `created_at`, `updated_at`, `role`) VALUES
(1, 'YonZxx', 'iskandarar15689@gmail.com', '$2y$10$e5dFpkKXZU8ylA99DBFBEuBDRtrqkHfH2bj89rD9XoK1BuJZIeK32', '0185752076', 'qrdqdqdqdq qwdqdqdq dqdqdqdw', '2025-10-17 16:03:54', '2025-10-17 18:46:21', 'user'),
(2, 'gajs hoifoiweew', 'aresgate15689@gmail.com', '$2y$10$yLGnyHIo8FkQG/suMso5U.zJvzt3aQYCBIYjbkq5jl4NhydNMrS3G', '0185752076', 'qdqdqwdqwdqwd', '2025-10-17 17:56:53', '2025-10-19 15:28:19', 'user'),
(3, 'Admin', 'admin@sri-seroja.com', '$2y$10$ZMQT8Q6IcnIiBqwhUZRreeXkHR0inYWFSvBfhNN6bG4APe/aTLkVu', '0185752076', '', '2025-10-23 07:14:10', '2025-10-23 07:14:50', 'admin');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `delivery`
--
ALTER TABLE `delivery`
  ADD PRIMARY KEY (`delivery_id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`payment_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `delivery`
--
ALTER TABLE `delivery`
  MODIFY `delivery_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=60;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=98;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `payment_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `product_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `delivery`
--
ALTER TABLE `delivery`
  ADD CONSTRAINT `delivery_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`);

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
