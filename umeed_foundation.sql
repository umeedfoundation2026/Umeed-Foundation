-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 25, 2026 at 01:05 AM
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
-- Database: `umeed_foundation`
--

-- --------------------------------------------------------

--
-- Table structure for table `help_requests`
--

CREATE TABLE `help_requests` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `category` varchar(50) NOT NULL,
  `children` int(11) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `help_requests`
--

INSERT INTO `help_requests` (`id`, `full_name`, `phone`, `email`, `category`, `children`, `message`, `created_at`) VALUES
(1, 'ali khan', '03468324647', 'ahmad@gmail.com', 'education', 7, 'i have 5 children i have no job i am very poor i need to help for my children education ', '2026-08-22 17:51:23'),
(2, 'ahmad', '03432658734', 'saleem@gmail.com', 'basic_needs', 8, 'we need your help kindly support us.', '2026-08-23 08:28:12'),
(4, 'khan', '03439865742', 'xyz@gmail.com', 'education', 1, 'kindly help our children', '2026-08-24 20:44:59'),
(5, 'khan', '03439865742', 'xyz@gmail.com', 'education', 1, 'kindly help our children', '2026-08-24 20:48:52');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `subject` varchar(200) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `name`, `email`, `subject`, `message`, `created_at`) VALUES
(1, 'ali', 'ahmad@gmail.com', 'need help', 'we want to help', '2026-08-23 23:53:01'),
(2, 'ahmad', 'saleem@gmail.com', 'need help', 'i need help', '2026-08-24 21:05:37'),
(3, 'ahmad', 'saleem@gmail.com', 'need help', 'we need help', '2026-08-24 21:16:31'),
(4, 'ahmad', 'saleem@gmail.com', 'need help', 'we need help', '2026-08-24 21:32:48'),
(5, 'ahmad', 'saleem@gmail.com', 'need help', 'we need help', '2026-08-24 21:32:48'),
(6, 'ahmad', 'saleem@gmail.com', 'need help', 'we need help', '2026-08-24 21:32:48'),
(7, 'ahmad', 'saleem@gmail.com', 'need help', 'we need help', '2026-08-24 21:32:49');

-- --------------------------------------------------------

--
-- Table structure for table `supplies`
--

CREATE TABLE `supplies` (
  `id` int(11) NOT NULL,
  `item_name` varchar(100) NOT NULL,
  `category` varchar(50) NOT NULL,
  `available` int(11) NOT NULL,
  `required` int(11) NOT NULL,
  `supplier` varchar(100) NOT NULL,
  `source` varchar(100) NOT NULL,
  `date_received` date NOT NULL,
  `status` varchar(50) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `supplies`
--

INSERT INTO `supplies` (`id`, `item_name`, `category`, `available`, `required`, `supplier`, `source`, `date_received`, `status`, `description`, `created_at`) VALUES
(3, 'School Bags', 'education', 17, 18, 'xyz', 'Local Market', '2026-05-18', 'low_stock', 'i need educational support', '2026-08-24 21:00:22');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `created_at`) VALUES
(1, 'Ali Ahmed', 'Ali@gmail.com', '12345', '2026-08-24 00:37:03');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `help_requests`
--
ALTER TABLE `help_requests`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `supplies`
--
ALTER TABLE `supplies`
  ADD PRIMARY KEY (`id`);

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
-- AUTO_INCREMENT for table `help_requests`
--
ALTER TABLE `help_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `supplies`
--
ALTER TABLE `supplies`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
