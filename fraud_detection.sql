-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 07, 2025 at 04:01 PM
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
-- Database: `fraud_detection`
--

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` int(11) NOT NULL,
  `transaction_type` varchar(20) NOT NULL,
  `amount` decimal(15,2) NOT NULL,
  `old_balance` decimal(15,2) NOT NULL,
  `new_balance` decimal(15,2) NOT NULL,
  `is_fraud` tinyint(1) DEFAULT 0,
  `date_uploaded` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`id`, `transaction_type`, `amount`, `old_balance`, `new_balance`, `is_fraud`, `date_uploaded`) VALUES
(1, 'CASH_OUT', 1500000.00, 2000000.00, 0.00, 1, '2025-11-07 15:37:21'),
(2, 'TRANSFER', 50000.00, 0.00, 50000.00, 1, '2025-11-07 15:37:21'),
(3, 'PAYMENT', 25000.00, 100000.00, 75000.00, 0, '2025-11-07 15:37:21'),
(4, 'CASH_OUT', 500000.00, 800000.00, 300000.00, 0, '2025-11-07 15:37:22'),
(5, 'TRANSFER', 75000.00, 150000.00, 75000.00, 0, '2025-11-07 15:37:22'),
(6, 'CASH_OUT', 2000000.00, 2500000.00, 0.00, 1, '2025-11-07 15:37:22'),
(7, 'DEBIT', 10000.00, 50000.00, 40000.00, 0, '2025-11-07 15:37:22'),
(8, 'CASH_IN', 100000.00, 200000.00, 300000.00, 0, '2025-11-07 15:37:22'),
(9, 'TRANSFER', 30000.00, 0.00, 30000.00, 1, '2025-11-07 15:37:23'),
(10, 'PAYMENT', 15000.00, 80000.00, 65000.00, 0, '2025-11-07 15:37:23'),
(11, 'CASH_OUT', 1200000.00, 1200000.00, 0.00, 1, '2025-11-07 15:37:23'),
(12, 'TRANSFER', 200000.00, 500000.00, 300000.00, 0, '2025-11-07 15:37:23'),
(13, 'TRANSFER', 3000.00, 2000.00, 1000.00, 0, '2025-11-07 15:46:48');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `created_at`) VALUES
(1, 'admin', '$2y$10$mbvJ7xqlL9S/U8c1BrW8E.lc8MbYGedfeMsOXBwA2nUW1fcyBT8Ha', 'admin', '2025-11-07 15:43:04'),
(2, 'Maluta', '$2y$10$dlNuvHgHVY3/QbyHNJVXxu5CuKWv/MdL61ZQIPf6JTWsibg13.Q..', 'user', '2025-11-07 15:48:10');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
