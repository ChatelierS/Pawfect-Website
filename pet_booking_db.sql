-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 20, 2026 at 08:44 PM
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
-- Database: `pet_booking_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `booking_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `contact_full_name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `preferred_datetime` datetime NOT NULL,
  `branch_id` int(11) NOT NULL,
  `pet_type` varchar(50) NOT NULL,
  `message_details` text DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`booking_id`, `user_id`, `contact_full_name`, `email`, `preferred_datetime`, `branch_id`, `pet_type`, `message_details`, `status`, `created_at`) VALUES
(8, NULL, 'sia', 'sia@gmail.com', '2026-12-25 03:12:00', 1, 'Dog', 'I want this services', 'Confirmed', '2026-12-20 19:12:43'),
(9, NULL, 'ssl', 'ssl@gmail.com', '2026-12-22 03:13:00', 2, 'Cat', 'Hi! I want to get this tomorrow!', 'Completed', '2026-12-20 19:13:09'),
(14, 1, 'test', 'test@gmail.com', '2026-12-21 03:34:00', 1, 'Dog', 'test', 'Pending', '2026-12-20 19:34:33'),
(17, 1, 'test2', 'test2@gmail.com', '2027-01-01 03:37:00', 1, 'Dog', 'testettest', 'Pending', '2026-12-20 19:37:38');

-- --------------------------------------------------------

--
-- Table structure for table `booking_services`
--

CREATE TABLE `booking_services` (
  `booking_id` int(11) NOT NULL,
  `service_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `booking_services`
--

INSERT INTO `booking_services` (`booking_id`, `service_id`) VALUES
(17, 3),
(17, 4);

-- --------------------------------------------------------

--
-- Table structure for table `branches`
--

CREATE TABLE `branches` (
  `branch_id` int(11) NOT NULL,
  `branch_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `branches`
--

INSERT INTO `branches` (`branch_id`, `branch_name`) VALUES
(2, 'Kuala Lumpur Main Hub'),
(1, 'Selangor Branch (Kajang Hub)');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_name` varchar(150) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `branch_id` int(11) NOT NULL,
  `pickup_datetime` datetime NOT NULL,
  `notes` text DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `user_id`, `product_name`, `quantity`, `branch_id`, `pickup_datetime`, `notes`, `status`, `created_at`) VALUES
(2, 1, 'ACANA Adult Dog Recipe 2kg', 1, 1, '2026-12-20 07:08:00', '', 'Pending', '2026-12-19 23:03:06'),
(3, 1, 'OMEGAPETS Multivitamin Nutritional Paste 60ml', 1, 1, '2026-12-21 03:17:00', '', 'Pending', '2026-12-20 19:17:49');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `product_id` int(11) NOT NULL,
  `category` varchar(50) NOT NULL,
  `title` varchar(150) NOT NULL,
  `brand` varchar(100) NOT NULL,
  `modal_category` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`product_id`, `category`, `title`, `brand`, `modal_category`, `description`, `price`, `image_path`, `created_at`) VALUES
(8, 'dog', 'ACANA Adult Dog Recipe 2kg', 'Brand: ACANA', 'Brand: ACANA (Dog Food)', '60% quality animal ingredients including fresh free-run chicken & raw hake.', 113.00, 'images/acana adult dog.png', '2026-12-20 19:05:22'),
(9, 'dog', 'ACANA Small Breed Adult Dog Recipe 2kg', 'Brand: ACANA', 'Brand: ACANA (Dog Food)', 'Protein-rich small kibble crafted for small breed dogs (7-35lbs).', 115.00, 'images/acana small breed adult dog.png', '2026-12-20 19:05:22'),
(10, 'cat', 'ACANA Grasslands Cat 1.8kg', 'Brand: ACANA', 'Brand: ACANA (Cat Food)', '75% animal ingredients including duck, free-run chicken, turkey, and eggs.', 131.00, 'images/acana grassland cat 1.8.png', '2026-12-20 19:05:22'),
(11, 'health', 'OMEGAPETS Multivitamin Nutritional Paste 60ml', 'Brand: OMEGAPET', 'Brand: OMEGAPET (Healthcare)', 'Nutritional paste packed with essential vitamins and prebiotics for cats and dogs.', 42.00, 'images/omegapet multivitamin.png', '2026-12-20 19:05:22'),
(12, 'grooming', 'Basic Oatmeal Bath & Brush', 'Service Package', 'Category: Grooming Service', 'Tear-free botanical shampoo bath, blow-dry, ear cleaning & coat comb-out.', 38.00, 'images/dog grooming.jpeg', '2026-12-20 19:05:22'),
(13, 'grooming', 'Full Spa & Styling Session', 'Service Package', 'Category: Grooming Service', '90-minute full treatment: medicated bath, sanitary trim, nail clipping & styling.', 65.00, 'images/cat grooming.jpeg', '2026-12-20 19:05:22');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `service_id` int(11) NOT NULL,
  `service_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`service_id`, `service_name`) VALUES
(4, 'Grooming & Spa'),
(3, 'Pet Food & Supplies');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(20) NOT NULL DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `full_name`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'sia', 'sia@gmail.com', '$2y$10$O3xe6sIG58Y.0sTr68rU3e1Dw3EdEvJ8yH42bet4FB3XitMLBRqw.', 'user', '2026-12-19 22:15:57');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`booking_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `branch_id` (`branch_id`);

--
-- Indexes for table `booking_services`
--
ALTER TABLE `booking_services`
  ADD PRIMARY KEY (`booking_id`,`service_id`),
  ADD KEY `service_id` (`service_id`);

--
-- Indexes for table `branches`
--
ALTER TABLE `branches`
  ADD PRIMARY KEY (`branch_id`),
  ADD UNIQUE KEY `branch_name` (`branch_name`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `branch_id` (`branch_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`service_id`),
  ADD UNIQUE KEY `service_name` (`service_name`);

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
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `booking_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `branches`
--
ALTER TABLE `branches`
  MODIFY `branch_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `service_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL,
  ADD CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`branch_id`);

--
-- Constraints for table `booking_services`
--
ALTER TABLE `booking_services`
  ADD CONSTRAINT `booking_services_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`booking_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `booking_services_ibfk_2` FOREIGN KEY (`service_id`) REFERENCES `services` (`service_id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`branch_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
