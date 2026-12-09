-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:8889
-- Generation Time: Dec 09, 2026 at 09:22 AM
-- Server version: 8.0.46
-- PHP Version: 8.3.36

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `payment_task`
--

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `customer_id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `mobile_code` varchar(5) NOT NULL DEFAULT '973',
  `mobile` varchar(20) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`customer_id`, `name`, `email`, `mobile_code`, `mobile`, `created_at`) VALUES
(1, 'Zainab', 'Zmadhoob@hotmail.com', '973', '36338867', '2026-12-08 00:58:04'),
(2, 'sara', 'sara@abc.com', '973', '36338867', '2026-12-08 01:05:51'),
(3, 'Hadi', 'zxasxdd@njmnsdh.cv', '973', '5643211', '2026-12-08 02:05:19'),
(4, 'z sm', 'zainab.madhoob@gmail.com', '973', '5643211', '2026-12-08 02:18:30'),
(5, 'Mahdi', 'mahdi@alkamel.com', '973', '435345555555', '2026-12-08 11:17:12'),
(6, 'ali', 'a@b.co', '973', '234325', '2026-12-08 11:19:28'),
(7, 'Sayed Hadi', 'shadi@123.ci', '973', '1234567', '2026-12-09 11:25:36'),
(8, 'Safa', 's@b.c', '973', '2222222', '2026-12-09 12:04:23');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `payment_id` int NOT NULL,
  `customer_id` int NOT NULL,
  `code` varchar(50) NOT NULL,
  `gateway_payment_id` varchar(30) DEFAULT NULL,
  `amount` decimal(10,3) NOT NULL,
  `currency` varchar(3) NOT NULL DEFAULT 'BHD',
  `status` varchar(20) NOT NULL DEFAULT 'initiated',
  `payment_link` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`payment_id`, `customer_id`, `code`, `gateway_payment_id`, `amount`, `currency`, `status`, `payment_link`, `created_at`, `updated_at`) VALUES
(1, 1, 'PAY-6b172bec25018', '10117966806850003', 50.000, 'BHD', 'unpaid', 'https://api01.gate-e.net/10117966806850003', '2026-12-08 00:58:04', '2026-12-08 10:03:44'),
(2, 1, 'PAY-6b172cc0f3c83', '10117966808970003', 50.000, 'BHD', 'unpaid', 'https://api01.gate-e.net/10117966808970003', '2026-12-08 01:01:36', '2026-12-08 10:07:18'),
(3, 1, 'PAY-6b172cc72e794', '10117966809040003', 50.000, 'BHD', 'initiated', 'https://api01.gate-e.net/10117966809040003', '2026-12-08 01:01:43', '2026-12-08 01:01:43'),
(4, 1, 'PAY-6b172cf3c7d30', '10117966809480001', 50.000, 'BHD', 'initiated', 'https://api01.gate-e.net/10117966809480001', '2026-12-08 01:02:27', '2026-12-08 01:02:28'),
(5, 1, 'PAY-6b172d540ec96', '10117966810440003', 50.000, 'BHD', 'initiated', 'https://api01.gate-e.net/10117966810440003', '2026-12-08 01:04:04', '2026-12-08 01:04:04'),
(6, 1, 'PAY-6b172d57bd4ca', '10117966810480003', 50.000, 'BHD', 'initiated', 'https://api01.gate-e.net/10117966810480003', '2026-12-08 01:04:07', '2026-12-08 01:04:08'),
(7, 1, 'PAY-6b172d5c1f1a4', '10117966810520003', 50.000, 'BHD', 'initiated', 'https://api01.gate-e.net/10117966810520003', '2026-12-08 01:04:12', '2026-12-08 01:04:12'),
(8, 2, 'PAY-6b172dbfa5b1a', '10117966811520003', 50.000, 'BHD', 'initiated', 'https://api01.gate-e.net/10117966811520003', '2026-12-08 01:05:51', '2026-12-08 01:05:52'),
(9, 2, 'PAY-6b172dc4225e3', '10117966811560003', 50.000, 'BHD', 'initiated', 'https://api01.gate-e.net/10117966811560003', '2026-12-08 01:05:56', '2026-12-08 01:05:56'),
(10, 2, 'PAY-6b172dc91d9c6', '10117966811610003', 50.000, 'BHD', 'initiated', 'https://api01.gate-e.net/10117966811610003', '2026-12-08 01:06:01', '2026-12-08 01:06:01'),
(11, 3, 'PAY-6b173bafc3ca4', '10117966847190005', 50.000, 'BHD', 'initiated', 'https://api01.gate-e.net/10117966847190005', '2026-12-08 02:05:19', '2026-12-08 02:05:20'),
(12, 1, 'PAY-6b173d6bdae63', '10117966851640004', 50.000, 'BHD', 'initiated', 'https://api01.gate-e.net/10117966851640004', '2026-12-08 02:12:43', '2026-12-08 02:12:44'),
(13, 4, 'PAY-6b173ec6dd04d', '10117966855110003', 50.000, 'BHD', 'initiated', 'https://api01.gate-e.net/10117966855110003', '2026-12-08 02:18:30', '2026-12-08 02:18:31'),
(14, 4, 'PAY-6b17ae99e4f2c', '10117967141390005', 50.000, 'BHD', 'paid', 'https://api01.gate-e.net/10117967141390005', '2026-12-08 10:15:37', '2026-12-08 10:16:04'),
(15, 5, 'PAY-6b17bd0843476', '10117967178320002', 50.000, 'BHD', 'paid', 'https://api01.gate-e.net/10117967178320002', '2026-12-08 11:17:12', '2026-12-08 11:17:34'),
(16, 6, 'PAY-6b17bd90d5e6b', '10117967179690005', 50.000, 'BHD', 'unpaid', 'https://api01.gate-e.net/10117967179690005', '2026-12-08 11:19:28', '2026-12-08 11:19:53'),
(17, 7, 'PAY-6b191080da2a2', '10117968047370005', 50.000, 'BHD', 'paid', 'https://api01.gate-e.net/10117968047370005', '2026-12-09 11:25:36', '2026-12-09 11:25:58'),
(18, 1, 'PAY-6b1912957091d', '10117968052690009', 50.000, 'BHD', 'paid', 'https://api01.gate-e.net/10117968052690009', '2026-12-09 11:34:29', '2026-12-09 11:40:38'),
(19, 8, 'PAY-6b19199786f19', '10117968070640001', 50.000, 'BHD', 'unpaid', 'https://api01.gate-e.net/10117968070640001', '2026-12-09 12:04:23', '2026-12-09 12:04:57');

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `transaction_id` int NOT NULL,
  `payment_id` int NOT NULL,
  `gateway_transaction_id` varchar(30) NOT NULL,
  `amount` decimal(10,3) NOT NULL,
  `currency` varchar(3) NOT NULL DEFAULT 'BHD',
  `status` varchar(20) NOT NULL,
  `response_code` varchar(20) NOT NULL,
  `response_message` varchar(255) NOT NULL,
  `rrn` varchar(30) DEFAULT NULL,
  `authorization_code` varchar(30) DEFAULT NULL,
  `card_last_digits` varchar(4) DEFAULT NULL,
  `payment_date` datetime NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`transaction_id`, `payment_id`, `gateway_transaction_id`, `amount`, `currency`, `status`, `response_code`, `response_message`, `rrn`, `authorization_code`, `card_last_digits`, `payment_date`, `created_at`) VALUES
(1, 14, '10117967141590001', 50.000, 'BHD', 'paid', 'GATEE#0000', 'Successful payment.', '4350218', '5RWE2G', '4444', '2026-12-08 10:15:40', '2026-12-08 10:44:18'),
(5, 15, '10117967178490005', 50.000, 'BHD', 'paid', 'GATEE#0000', 'Successful payment.', '4831182', 'WJKV3H', '4444', '2026-12-08 11:17:14', '2026-12-08 11:17:34'),
(6, 16, '10117967179890002', 50.000, 'BHD', 'failed', '400', 'Invalid CVV', NULL, NULL, NULL, '2026-12-08 11:19:49', '2026-12-08 11:19:53'),
(7, 17, '10117968047530006', 50.000, 'BHD', 'paid', 'GATEE#0000', 'Successful payment.', '9344644', 'ZGDRTJ', '4444', '2026-12-09 11:25:39', '2026-12-09 11:25:58'),
(8, 18, '10117968054830002', 50.000, 'BHD', 'failed', '400', 'Invalid CVV', NULL, NULL, NULL, '2026-12-09 11:38:03', '2026-12-09 11:38:07'),
(11, 18, '10117968056330008', 50.000, 'BHD', 'paid', 'GATEE#0000', 'Successful payment.', '2796395', 'VQ84UA', '4444', '2026-12-09 11:34:31', '2026-12-09 11:58:50'),
(12, 19, '10117968070930005', 50.000, 'BHD', 'failed', '400', 'Invalid CVV', NULL, NULL, NULL, '2026-12-09 12:04:53', '2026-12-09 12:04:57');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`customer_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`payment_id`),
  ADD UNIQUE KEY `code` (`code`),
  ADD UNIQUE KEY `gateway_payment_id` (`gateway_payment_id`),
  ADD KEY `customer_id` (`customer_id`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`transaction_id`),
  ADD UNIQUE KEY `gateway_transaction_id` (`gateway_transaction_id`),
  ADD KEY `payment_id` (`payment_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `customer_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `payment_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `transaction_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`customer_id`);

--
-- Constraints for table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `transactions_ibfk_1` FOREIGN KEY (`payment_id`) REFERENCES `payments` (`payment_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
