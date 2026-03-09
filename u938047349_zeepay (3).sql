-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Mar 09, 2026 at 05:05 AM
-- Server version: 11.8.3-MariaDB-log
-- PHP Version: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `u938047349_zeepay`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_users`
--

CREATE TABLE `admin_users` (
  `id` int(11) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_users`
--

INSERT INTO `admin_users` (`id`, `email`, `password`, `created_at`) VALUES
(1, 'zeepaycompany@gmail.com', 'Ravinder@70156', '2026-03-06 19:19:16');

-- --------------------------------------------------------

--
-- Table structure for table `banners`
--

CREATE TABLE `banners` (
  `id` int(11) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `deposits`
--

CREATE TABLE `deposits` (
  `id` int(11) NOT NULL,
  `order_id` varchar(50) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `amount` decimal(18,8) DEFAULT NULL,
  `trx_hash` varchar(200) DEFAULT NULL,
  `status` varchar(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `deposits`
--

INSERT INTO `deposits` (`id`, `order_id`, `user_id`, `amount`, `trx_hash`, `status`, `created_at`) VALUES
(1, 'DEP756315', 4, 100.00000000, '', 'completed', '2026-03-08 07:28:25'),
(2, 'DEP987539', 4, 100.00000000, '', 'completed', '2026-03-08 07:36:47'),
(3, 'DEP939008', 4, 100.00000000, '', 'completed', '2026-03-08 07:38:38'),
(4, 'DEP960641', 4, 500.00000000, '', 'completed', '2026-03-08 08:02:19'),
(5, 'DEP942689', 4, 500.00000000, '', 'completed', '2026-03-08 11:03:45'),
(6, 'DEP552640', 4, 100.00000000, '', 'completed', '2026-03-08 11:38:36'),
(7, 'DEP208443', 4, 500.00000000, '', 'completed', '2026-03-08 14:42:06');

-- --------------------------------------------------------

--
-- Table structure for table `disputes`
--

CREATE TABLE `disputes` (
  `id` int(11) NOT NULL,
  `order_id` varchar(50) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `proof` varchar(255) DEFAULT NULL,
  `admin_reply` text DEFAULT NULL,
  `status` varchar(50) DEFAULT 'open',
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `disputes`
--

INSERT INTO `disputes` (`id`, `order_id`, `user_id`, `message`, `proof`, `admin_reply`, `status`, `created_at`) VALUES
(1, '7', 4, 'No payment recieved', 'image-1772983443325.jpg', 'payment sended', 'resolved', '2026-03-08 15:52:22');

-- --------------------------------------------------------

--
-- Table structure for table `dispute_messages`
--

CREATE TABLE `dispute_messages` (
  `id` int(11) NOT NULL,
  `dispute_id` int(11) DEFAULT NULL,
  `sender` varchar(20) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `fund_prices`
--

CREATE TABLE `fund_prices` (
  `id` int(11) NOT NULL,
  `fund_type` varchar(50) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `fund_prices`
--

INSERT INTO `fund_prices` (`id`, `fund_type`, `price`) VALUES
(1, 'Gaming Fund', 102.00),
(2, 'Mix Fund', 108.00),
(3, 'Stock Fund', 110.00),
(4, 'Loan Repayment', 106.00);

-- --------------------------------------------------------

--
-- Table structure for table `notices`
--

CREATE TABLE `notices` (
  `id` int(11) NOT NULL,
  `message` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `otp_verification`
--

CREATE TABLE `otp_verification` (
  `id` int(11) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `otp` varchar(10) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `otp_verification`
--

INSERT INTO `otp_verification` (`id`, `phone`, `otp`, `created_at`) VALUES
(1, '9928803249', '722416', '2026-03-06 21:23:58'),
(2, '9928803249', '646549', '2026-03-06 21:25:17'),
(3, '9928803249', '102232', '2026-03-06 21:26:23'),
(4, '9928803249', '509986', '2026-03-06 21:29:26'),
(5, '9928803249', '823825', '2026-03-06 21:29:46'),
(6, '919928803249', '495714', '2026-03-06 21:36:40'),
(7, '919928803249', '770981', '2026-03-06 21:39:13'),
(8, '919928803249', '859140', '2026-03-06 21:44:13'),
(9, '919928803249', '910844', '2026-03-06 21:49:05'),
(10, '919928803249', '756555', '2026-03-06 21:50:45'),
(11, '919928803249', '146958', '2026-03-06 21:55:43'),
(12, '919928803249', '684933', '2026-03-06 22:01:24'),
(13, '919928803249', '310235', '2026-03-06 22:05:13'),
(14, '919928803249', '338255', '2026-03-06 22:09:16'),
(15, '919928803249', '869505', '2026-03-06 22:15:35'),
(16, '919928803249', '737428', '2026-03-06 22:17:20'),
(17, '919928803249', '319294', '2026-03-06 22:20:18'),
(18, '919928803249', '694814', '2026-03-06 22:23:17'),
(19, '9928803249', '783469', '2026-03-06 22:28:15'),
(20, '9928803249', '838324', '2026-03-06 23:01:07'),
(21, '9928803249', '443752', '2026-03-06 23:01:45'),
(22, '9928803249', '226425', '2026-03-06 23:02:11'),
(23, '9928803249', '362902', '2026-03-06 23:05:24'),
(24, '9928803249', '236574', '2026-03-06 23:08:19'),
(25, '9928803249', '937408', '2026-03-06 23:11:31'),
(26, '9001691080', '930241', '2026-03-07 06:51:54'),
(27, '9001691080', '604111', '2026-03-08 07:54:09'),
(28, '9001691080', '456257', '2026-03-08 07:54:56');

-- --------------------------------------------------------

--
-- Table structure for table `payment_methods`
--

CREATE TABLE `payment_methods` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `type` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `name` varchar(100) DEFAULT NULL,
  `account` varchar(255) DEFAULT NULL,
  `extra` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payment_methods`
--

INSERT INTO `payment_methods` (`id`, `user_id`, `type`, `created_at`, `name`, `account`, `extra`) VALUES
(1, 4, 'UPI', '2026-03-07 01:38:16', 'Ravinder', '7015641223@ybl', ''),
(3, 4, 'Bank', '2026-03-07 01:40:02', 'Ravinder', '7015641223@ybl', 'hghgjvh');

-- --------------------------------------------------------

--
-- Table structure for table `referrals`
--

CREATE TABLE `referrals` (
  `id` int(11) NOT NULL,
  `referrer_id` int(11) DEFAULT NULL,
  `referred_user` int(11) DEFAULT NULL,
  `reward` decimal(18,8) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sell_orders`
--

CREATE TABLE `sell_orders` (
  `id` int(11) NOT NULL,
  `order_id` varchar(50) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `fund_type` varchar(50) DEFAULT NULL,
  `quantity` decimal(18,6) NOT NULL,
  `amount` decimal(18,8) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `payment_method` int(11) DEFAULT NULL,
  `status` varchar(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `screenshot` varchar(255) DEFAULT NULL,
  `user_action` varchar(20) DEFAULT 'waiting'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sell_orders`
--

INSERT INTO `sell_orders` (`id`, `order_id`, `user_id`, `fund_type`, `quantity`, `amount`, `price`, `payment_method`, `status`, `created_at`, `screenshot`, `user_action`) VALUES
(1, 'ORD1772957501', 4, '108.00', 0.000000, 300.00000000, 108.00, 3, 'cancelled', '2026-03-08 08:11:41', NULL, 'waiting'),
(2, 'ORD1772969935615', 4, 'Gaming Fund', 100.000000, 10200.00000000, 102.00, 0, 'completed', '2026-03-08 11:38:55', '1000138860.png', 'waiting'),
(3, 'ORD1772980977171', 4, 'Gaming Fund', 100.000000, 10200.00000000, 102.00, 0, 'cancelled', '2026-03-08 14:42:57', NULL, 'waiting'),
(4, 'ORD1772982711767', 4, 'Gaming Fund', 100.000000, 10200.00000000, 102.00, 3, 'cancelled', '2026-03-08 15:11:51', NULL, 'waiting'),
(5, 'ORD1772983361704', 4, 'Mix Fund', 100.000000, 10800.00000000, 108.00, 1, 'completed', '2026-03-08 15:22:41', 'icons8-tether-144.png', 'waiting'),
(6, 'ORD1772983960278', 4, 'Mix Fund', 200.000000, 21600.00000000, 108.00, 1, 'completed', '2026-03-08 15:32:40', '1000140682.png', 'released'),
(7, 'ORD1772985095135', 4, 'Mix Fund', 100.000000, 10800.00000000, 108.00, 3, 'completed', '2026-03-08 15:51:35', '1000138858.png', 'released'),
(8, 'ORD1772994439700', 4, 'Gaming Fund', 100.000000, 10200.00000000, 102.00, 3, 'cancelled', '2026-03-08 18:27:19', NULL, 'waiting');

-- --------------------------------------------------------

--
-- Table structure for table `support_settings`
--

CREATE TABLE `support_settings` (
  `id` int(11) NOT NULL,
  `telegram` text DEFAULT NULL,
  `whatsapp` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `referral_code` varchar(20) DEFAULT NULL,
  `referred_by` varchar(20) DEFAULT NULL,
  `total_balance` decimal(18,8) DEFAULT 0.00000000,
  `hold_balance` decimal(18,8) DEFAULT 0.00000000,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `status` int(11) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `phone`, `password`, `referral_code`, `referred_by`, `total_balance`, `hold_balance`, `created_at`, `status`) VALUES
(1, '9999999999', '$2y$10$z9XREndFrTGjglxUHeSesuB7udQmxz3zmUrAcWJIfYVHwciL0dhMC', 'e3ebb4', '', 0.00000000, 0.00000000, '2026-03-06 19:36:59', 1),
(4, '9928803249', '$2y$10$N6hxh5VoBiwRHdVKQ.hL8un4pQu9soacv/sTV9okJm6E0s0hpVVsm', NULL, NULL, 200.00000000, 100.00000000, '2026-03-06 23:08:43', 1),
(5, '9001691080', '$2y$10$y5RJVDpL4NiWRw1Y72Emf.x.J5OdRCeveHhkBcefbKyQ8xc7SIzM2', NULL, NULL, 0.00000000, 0.00000000, '2026-03-08 07:54:19', 1);

-- --------------------------------------------------------

--
-- Table structure for table `wallet_settings`
--

CREATE TABLE `wallet_settings` (
  `id` int(11) NOT NULL,
  `trc20_wallet` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `wallet_settings`
--

INSERT INTO `wallet_settings` (`id`, `trc20_wallet`) VALUES
(1, 'acvvbshjskhkjsjhgsjhskjhskjs');

-- --------------------------------------------------------

--
-- Table structure for table `withdrawals`
--

CREATE TABLE `withdrawals` (
  `id` int(11) NOT NULL,
  `order_id` varchar(50) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `amount` decimal(18,8) DEFAULT NULL,
  `payment_method` int(11) DEFAULT NULL,
  `status` varchar(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_users`
--
ALTER TABLE `admin_users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `banners`
--
ALTER TABLE `banners`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `deposits`
--
ALTER TABLE `deposits`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `disputes`
--
ALTER TABLE `disputes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `dispute_messages`
--
ALTER TABLE `dispute_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `fund_prices`
--
ALTER TABLE `fund_prices`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notices`
--
ALTER TABLE `notices`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `otp_verification`
--
ALTER TABLE `otp_verification`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payment_methods`
--
ALTER TABLE `payment_methods`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `referrals`
--
ALTER TABLE `referrals`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sell_orders`
--
ALTER TABLE `sell_orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `support_settings`
--
ALTER TABLE `support_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `phone` (`phone`);

--
-- Indexes for table `wallet_settings`
--
ALTER TABLE `wallet_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `withdrawals`
--
ALTER TABLE `withdrawals`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_users`
--
ALTER TABLE `admin_users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `banners`
--
ALTER TABLE `banners`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `deposits`
--
ALTER TABLE `deposits`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `disputes`
--
ALTER TABLE `disputes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `dispute_messages`
--
ALTER TABLE `dispute_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `fund_prices`
--
ALTER TABLE `fund_prices`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `notices`
--
ALTER TABLE `notices`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `otp_verification`
--
ALTER TABLE `otp_verification`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `payment_methods`
--
ALTER TABLE `payment_methods`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `referrals`
--
ALTER TABLE `referrals`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sell_orders`
--
ALTER TABLE `sell_orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `support_settings`
--
ALTER TABLE `support_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `withdrawals`
--
ALTER TABLE `withdrawals`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
