-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 30, 2025 at 08:32 PM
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
-- Database: `velvet_vouge_admin`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_users`
--

CREATE TABLE `admin_users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `last_login` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_users`
--

INSERT INTO `admin_users` (`id`, `username`, `password`, `full_name`, `email`, `created_at`, `last_login`) VALUES
(1, 'admin', 'admin123', 'Admin User', 'admin@velvetvogue.com', '2025-06-29 12:31:59', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `created_at`) VALUES
(1, 'Men\'s', '2025-06-29 12:11:45'),
(2, 'Women\'s', '2025-06-29 12:11:45'),
(3, 'T-Shirts', '2025-06-29 12:11:45'),
(4, 'Shirts', '2025-06-29 12:11:45'),
(5, 'Jackets', '2025-06-29 12:11:45'),
(6, 'Jeans', '2025-06-29 12:11:45'),
(7, 'Tops', '2025-06-29 12:11:45'),
(8, 'Maxi', '2025-06-29 12:11:45'),
(9, 'Blouses', '2025-06-29 12:11:45'),
(10, 'Skirts', '2025-06-29 12:11:45');

-- --------------------------------------------------------

--
-- Table structure for table `inquiries`
--

CREATE TABLE `inquiries` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `status` enum('new','in_progress','resolved') DEFAULT 'new',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `resolved_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `status` enum('pending','processing','shipped','delivered','cancelled') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `size` varchar(20) DEFAULT NULL,
  `colour` varchar(50) DEFAULT NULL,
  `is_new_arrival` enum('yes','no') DEFAULT 'no',
  `is_top_product` enum('yes','no') DEFAULT 'no',
  `is_hot_deal` enum('yes','no') DEFAULT 'no',
  `discount_percentage` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products`
(`id`, `name`, `description`, `price`, `image_path`, `size`, `colour`,
 `is_new_arrival`, `is_top_product`, `is_hot_deal`,
 `discount_percentage`, `created_at`, `updated_at`)
VALUES
(10, 'Red Casual Shirt', 'Comfortable red casual shirt', 9500.00, 'uploads/1.jpg', 'M', 'Red', 'yes', 'no', 'no', 0, NOW(), NULL),

(11, 'Black Formal Shirt', 'Slim fit black formal shirt', 11000.00, 'uploads/2.jpg', 'L', 'Black', 'no', 'yes', 'no', 10, NOW(), NULL),

(12, 'White T-Shirt', 'Classic white cotton t-shirt', 4500.00, 'uploads/3.jpg', 'M', 'White', 'yes', 'no', 'yes', 15, NOW(), NULL),

(13, 'Blue Denim Jacket', 'Stylish blue denim jacket', 19500.00, 'uploads/4.jpg', 'L', 'Blue', 'no', 'yes', 'no', 0, NOW(), NULL),

(14, 'Green Polo Shirt', 'Green polo shirt for casual wear', 7000.00, 'uploads/5.jpg', 'S', 'Green', 'yes', 'no', 'no', 0, NOW(), NULL),

(15, 'Grey Hoodie', 'Warm grey hoodie', 16000.00, 'uploads/6.jpg', 'XL', 'Grey', 'no', 'yes', 'yes', 20, NOW(), NULL),

(16, 'Black Jeans', 'Regular fit black jeans', 14000.00, 'uploads/7.jpg', 'M', 'Black', 'no', 'no', 'no', 0, NOW(), NULL),

(17, 'Blue Skinny Jeans', 'Skinny fit blue jeans', 15000.00, 'uploads/8.jpg', 'L', 'Blue', 'yes', 'yes', 'no', 5, NOW(), NULL),

(18, 'Red Hoodie', 'Trendy red hoodie', 16500.00, 'uploads/9.jpg', 'M', 'Red', 'yes', 'no', 'yes', 25, NOW(), NULL),

(19, 'White Formal Shirt', 'Office wear white shirt', 10500.00, 'uploads/10.jpg', 'L', 'White', 'no', 'yes', 'no', 0, NOW(), NULL),

(20, 'Checked Casual Shirt', 'Checked shirt for daily wear', 8500.00, 'uploads/11.jpg', 'M', 'Multi', 'yes', 'no', 'no', 0, NOW(), NULL),

(21, 'Blue Kurta', 'Traditional blue kurta', 12500.00, 'uploads/12.jpg', 'L', 'Blue', 'no', 'yes', 'yes', 15, NOW(), NULL),

(22, 'Black Kurta', 'Elegant black kurta', 13000.00, 'uploads/13.jpg', 'XL', 'Black', 'yes', 'no', 'no', 0, NOW(), NULL),

(23, 'Printed T-Shirt', 'Printed casual t-shirt', 5500.00, 'uploads/14.jpg', 'S', 'Multi', 'no', 'no', 'yes', 10, NOW(), NULL),

(24, 'Brown Chinos', 'Slim fit brown chinos', 13500.00, 'uploads/15.jpg', 'M', 'Brown', 'no', 'yes', 'no', 0, NOW(), NULL),

(25, 'Navy Blue Blazer', 'Formal navy blue blazer', 28000.00, 'uploads/16.jpg', 'L', 'Navy', 'yes', 'yes', 'no', 5, NOW(), NULL),

(26, 'Pink Casual Shirt', 'Light pink casual shirt', 9000.00, 'uploads/17.jpg', 'M', 'Pink', 'no', 'no', 'no', 0, NOW(), NULL),

(27, 'Olive Cargo Pants', 'Comfortable olive cargo pants', 14500.00, 'uploads/18.jpg', 'L', 'Olive', 'yes', 'no', 'yes', 20, NOW(), NULL),

(28, 'Black Leather Jacket', 'Premium black leather jacket', 35000.00, 'uploads/19.jpg', 'XL', 'Black', 'no', 'yes', 'no', 0, NOW(), NULL),

(29, 'Blue Sports T-Shirt', 'Breathable sports t-shirt', 6500.00, 'uploads/20.jpg', 'M', 'Blue', 'yes', 'no', 'no', 0, NOW(), NULL),

(30, 'White Sneakers', 'Casual white sneakers', 22000.00, 'uploads/21.jpg', 'L', 'White', 'no', 'yes', 'yes', 30, NOW(), NULL),

(31, 'Black Sneakers', 'Everyday black sneakers', 21000.00, 'uploads/22.jpg', 'M', 'Black', 'yes', 'no', 'no', 0, NOW(), NULL),

(32, 'Blue Shorts', 'Comfortable summer shorts', 6000.00, 'uploads/23.jpg', 'S', 'Blue', 'no', 'no', 'no', 0, NOW(), NULL),

(33, 'Red Kurti', 'Stylish red kurti', 11500.00, 'uploads/24.jpg', 'M', 'Red', 'yes', 'yes', 'no', 10, NOW(), NULL),

(34, 'Floral Dress', 'Women floral casual dress', 17500.00, 'uploads/25.jpg', 'L', 'Multi', 'no', 'no', 'yes', 20, NOW(), NULL),

(35, 'Denim Skirt', 'Blue denim skirt', 9500.00, 'uploads/26t.jpg', 'M', 'Blue', 'yes', 'no', 'no', 0, NOW(), NULL),

(36, 'Black Abaya', 'Elegant black abaya', 30000.00, 'uploads/27.jpg', 'XL', 'Black', 'no', 'yes', 'no', 0, NOW(), NULL),

(37, 'Kids T-Shirt', 'Kids colorful t-shirt', 4000.00, 'uploads/28.jpg', 'S', 'Multi', 'yes', 'no', 'no', 0, NOW(), NULL),

(38, 'Kids Jeans', 'Kids blue jeans', 7000.00, 'uploads/29.jpg', 'S', 'Blue', 'no', 'no', 'yes', 15, NOW(), NULL),

(39, 'Summer Hat', 'Lightweight summer hat', 3500.00, 'uploads/30.jpg', 'M', 'Beige', 'yes', 'no', 'no', 0, NOW(), NULL);

-- --------------------------------------------------------

--
-- Table structure for table `product_categories`
--

CREATE TABLE `product_categories` (
  `product_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_categories`
--

INSERT INTO `product_categories` (`product_id`, `category_id`) VALUES
(27, 1),
(28, 6),
(29, 2),
(30, 9);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

ALTER TABLE orders
ADD COLUMN payment_method VARCHAR(50) NULL AFTER total_amount,
ADD COLUMN shipping_address TEXT NULL AFTER payment_method;


--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_users`
--
ALTER TABLE `admin_users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `inquiries`
--
ALTER TABLE `inquiries`
  ADD PRIMARY KEY (`id`);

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
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product_categories`
--
ALTER TABLE `product_categories`
  ADD PRIMARY KEY (`product_id`,`category_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_users`
--
ALTER TABLE `admin_users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `inquiries`
--
ALTER TABLE `inquiries`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_categories`
--
ALTER TABLE `product_categories`
  ADD CONSTRAINT `product_categories_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `product_categories_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
