-- phpMyAdmin SQL Dump
-- version 4.9.0.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 18, 2022 at 10:27 AM
-- Server version: 10.4.6-MariaDB
-- PHP Version: 7.3.8

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bus_ticket`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(5) NOT NULL,
  `name` varchar(250) NOT NULL,
  `email` varchar(250) NOT NULL,
  `password` varchar(250) NOT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `name`, `email`, `password`, `status`, `created_at`) VALUES
(1, 'admin', 'admin@gmail.com', '202cb962ac59075b964b07152d234b70', 'active', '2022-07-15 04:37:28');

-- --------------------------------------------------------

--
-- Table structure for table `booking`
--

CREATE TABLE `booking` (
  `id` int(5) NOT NULL,
  `route_id` int(5) NOT NULL,
  `pnr` varchar(250) NOT NULL,
  `user_mail` varchar(250) NOT NULL,
  `user_name` varchar(250) NOT NULL,
  `contact` bigint(10) NOT NULL,
  `bus` varchar(250) NOT NULL,
  `route` varchar(250) NOT NULL,
  `amount` int(10) NOT NULL,
  `departure_date` varchar(250) NOT NULL,
  `departure_time` varchar(250) NOT NULL,
  `booking_date` varchar(250) NOT NULL,
  `booking_status` varchar(100) NOT NULL DEFAULT 'Pending',
  `no_of_seats` int(10) NOT NULL,
  `total_amount` int(10) NOT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'Active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `booking`
--

INSERT INTO `booking` (`id`, `route_id`, `pnr`, `user_mail`, `user_name`, `contact`, `bus`, `route`, `amount`, `departure_date`, `departure_time`, `booking_date`, `booking_status`, `no_of_seats`, `total_amount`, `status`, `created_at`) VALUES
(4, 1, 'PNR1970920533', 'jankii@gmail.com', 'Jankii Singh', 8989090908, 'Pb-08 144037', 'jalandhar ludhaina', 120, '2022-07-19', '12:00', '07-18-22', 'Accepted', 10, 1200, 'Active', '2022-07-18 05:46:54'),
(5, 6, 'PNR839077458', 'jankii@gmail.com', 'Jankii Singh', 8989090908, 'UP-2434', 'lucknow godhra', 700, '2022-07-19', '17:20', '07-18-22', 'Rejected', 20, 14000, 'Active', '2022-07-18 05:49:20'),
(6, 4, 'PNR1568475694', 'jankii@gmail.com', 'Jankii Singh', 8989090908, 'Pb-08 144037', 'jalandhar cantt dasuya', 200, '2022-07-19', '13:30', '07-18-22', 'Rejected', 10, 2000, 'Active', '2022-07-18 06:26:45'),
(7, 5, 'PNR2094600946', 'jankii@gmail.com', 'Janki rajput', 8989090909, 'Pb-08 144037', 'jalandhar amritsar', 120, '2022-07-19', '16:45', '07-18-22', 'Accepted', 40, 4800, 'Active', '2022-07-18 08:22:38');

-- --------------------------------------------------------

--
-- Table structure for table `bus`
--

CREATE TABLE `bus` (
  `id` int(5) NOT NULL,
  `bus_number` varchar(250) NOT NULL,
  `description` varchar(250) NOT NULL,
  `slots` int(5) NOT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'Active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `bus`
--

INSERT INTO `bus` (`id`, `bus_number`, `description`, `slots`, `status`, `created_at`) VALUES
(2, 'Pb-08 144037', 'AC - 2 window', 40, 'Active', '2022-07-15 05:18:58'),
(4, 'UK-4533', 'sleeper', 50, 'Active', '2022-07-16 10:45:27'),
(6, 'JK-2433', 'windows', 15, 'Active', '2022-07-16 10:48:39'),
(7, 'bus-1', 'ac split', 30, 'Active', '2022-07-18 08:06:08');

-- --------------------------------------------------------

--
-- Table structure for table `enquiry`
--

CREATE TABLE `enquiry` (
  `id` int(5) NOT NULL,
  `email` varchar(255) NOT NULL,
  `contact` bigint(10) NOT NULL,
  `name` varchar(255) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` longtext NOT NULL,
  `status` varchar(100) NOT NULL DEFAULT 'Active',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `enquiry`
--

INSERT INTO `enquiry` (`id`, `email`, `contact`, `name`, `subject`, `message`, `status`, `created_at`) VALUES
(1, 'janki@gmail.com', 8989090909, 'Janki', 'cloud', 'aSDFGHJ', 'Active', '2022-07-18 07:19:06'),
(2, 'admin@gmail.com', 8989090909, 'Janki', 'cloud', 'wersteryt', 'Active', '2022-07-18 07:20:31');

-- --------------------------------------------------------

--
-- Table structure for table `routes`
--

CREATE TABLE `routes` (
  `id` int(5) NOT NULL,
  `start_city` varchar(255) NOT NULL,
  `end_city` varchar(255) NOT NULL,
  `bus` varchar(250) NOT NULL,
  `slots` int(10) NOT NULL,
  `booked` int(10) NOT NULL DEFAULT 0,
  `mode` varchar(50) NOT NULL,
  `departure_date` varchar(250) NOT NULL,
  `departure_time` varchar(250) NOT NULL,
  `fare` int(5) NOT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'Active',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `routes`
--

INSERT INTO `routes` (`id`, `start_city`, `end_city`, `bus`, `slots`, `booked`, `mode`, `departure_date`, `departure_time`, `fare`, `status`, `created_at`) VALUES
(1, 'jalandhar', 'ludhaina', 'Pb-08 144037', 50, 15, 'Regular', 'Regular', '12:00', 120, 'Active', '2022-07-16 05:32:45'),
(4, 'jalandhar cantt', 'dasuya', 'Pb-08 144037', 40, 0, 'Fixed', '08-18-2022', '13:30', 200, 'Active', '2022-07-16 05:59:15'),
(5, 'jalandhar', 'amritsar', 'Pb-08 144037', 40, 40, 'Fixed', '08-17-2022', '16:45', 120, 'Active', '2022-07-16 06:09:21'),
(6, 'lucknow', 'godhra', 'UP-2434', 20, 0, 'Regular', 'Regular', '17:20', 700, 'Active', '2022-07-16 10:49:26'),
(7, 'ambala', 'delhi', 'UK-4533', 50, 0, 'Fixed', '08-28-2022', '17:20', 300, 'Active', '2022-07-16 10:49:53'),
(8, 'amritsar', 'jalandhar', 'Pb-08 144037', 40, 0, 'Fixed', '2022-08-12', '23:50', 120, 'Active', '2022-07-18 04:16:45'),
(11, 'jalandhar', 'amritsar', 'UK-4533', 50, 0, 'Regular', 'Regular', '11:00', 120, 'Active', '2022-07-18 05:34:15'),
(12, 'jalandhar', 'ambala', 'bus-1', 35, 5, 'Fixed', '2022-07-19', '14:31', 122, 'Active', '2022-07-18 08:07:25');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(5) NOT NULL,
  `first_name` varchar(250) NOT NULL,
  `last_name` varchar(250) NOT NULL,
  `contact` bigint(10) NOT NULL,
  `email` varchar(250) NOT NULL,
  `password` varchar(250) NOT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'Active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `first_name`, `last_name`, `contact`, `email`, `password`, `status`, `created_at`) VALUES
(1, 'Jankii', 'Singh', 8989090908, 'jankii@gmail.com', '81dc9bdb52d04dc20036dbd8313ed055', 'Active', '2022-07-15 05:06:16');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `booking`
--
ALTER TABLE `booking`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bus`
--
ALTER TABLE `bus`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `bus_number` (`bus_number`);

--
-- Indexes for table `enquiry`
--
ALTER TABLE `enquiry`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `routes`
--
ALTER TABLE `routes`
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
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `booking`
--
ALTER TABLE `booking`
  MODIFY `id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `bus`
--
ALTER TABLE `bus`
  MODIFY `id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `enquiry`
--
ALTER TABLE `enquiry`
  MODIFY `id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `routes`
--
ALTER TABLE `routes`
  MODIFY `id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
