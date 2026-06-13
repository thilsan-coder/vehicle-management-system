-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 01, 2026 at 04:08 PM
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
-- Database: `vehicle_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `drivers`
--

CREATE TABLE `drivers` (
  `id` int(11) NOT NULL,
  `full_name` varchar(255) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `contact_number` varchar(50) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `profile_photo` varchar(255) DEFAULT NULL,
  `driving_licence_no` varchar(100) DEFAULT NULL,
  `nic` varchar(100) DEFAULT NULL,
  `licence_type` varchar(100) DEFAULT NULL,
  `licence_copy` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `drivers`
--

INSERT INTO `drivers` (`id`, `full_name`, `dob`, `contact_number`, `address`, `status`, `profile_photo`, `driving_licence_no`, `nic`, `licence_type`, `licence_copy`) VALUES
(1, 'Sritharan', '1968-10-29', '0765508847', 'Kurumankadu, Vavuniya.', 'Permanent', 'profile1.jpg', '00567899', '1968785322v', 'AAAAA', 'licence1.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `fuel_usage`
--

CREATE TABLE `fuel_usage` (
  `id` int(11) NOT NULL,
  `vehicle_reg_no` varchar(50) NOT NULL,
  `fuel_type` enum('Petrol','Diesel','Electric') NOT NULL,
  `total_usage` decimal(10,2) NOT NULL,
  `cost` decimal(10,2) NOT NULL,
  `month` tinyint(4) NOT NULL,
  `year` smallint(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `fuel_usage`
--

INSERT INTO `fuel_usage` (`id`, `vehicle_reg_no`, `fuel_type`, `total_usage`, `cost`, `month`, `year`) VALUES
(1, 'AU/001', 'Petrol', 62.00, 41000.00, 2, 2026);

-- --------------------------------------------------------

--
-- Table structure for table `repairs`
--

CREATE TABLE `repairs` (
  `id` int(11) NOT NULL,
  `repair_id` varchar(100) NOT NULL,
  `vehicle_reg_no` varchar(100) NOT NULL,
  `repair_date` date NOT NULL,
  `repair_photo` varchar(255) DEFAULT NULL,
  `repair_description` text NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `bill_photo` varchar(255) DEFAULT NULL,
  `location` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `repairs`
--

INSERT INTO `repairs` (`id`, `repair_id`, `vehicle_reg_no`, `repair_date`, `repair_photo`, `repair_description`, `total_amount`, `bill_photo`, `location`) VALUES
(1, 'RD/001', 'AU/001', '2026-01-21', 'bike_damage.jpg', 'Guhguidjsd hbsjydyaedf bssjhcgdyfg jzbcuagdc', 1000.00, 'bill1.jpg', 'Vavuniya');

-- --------------------------------------------------------

--
-- Table structure for table `repair_details`
--

CREATE TABLE `repair_details` (
  `id` int(11) NOT NULL,
  `vehicle_reg_no` varchar(50) NOT NULL,
  `number_of_services` int(11) NOT NULL,
  `service_cost` decimal(10,2) NOT NULL,
  `repair_cost` decimal(10,2) NOT NULL,
  `spare_parts_cost` decimal(10,2) NOT NULL,
  `month` tinyint(4) NOT NULL,
  `year` smallint(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `repair_details`
--

INSERT INTO `repair_details` (`id`, `vehicle_reg_no`, `number_of_services`, `service_cost`, `repair_cost`, `spare_parts_cost`, `month`, `year`) VALUES
(1, 'AU/001', 4, 546.00, 9320.00, 8200.00, 3, 2026);

-- --------------------------------------------------------

--
-- Table structure for table `running_details`
--

CREATE TABLE `running_details` (
  `id` int(11) NOT NULL,
  `vehicle_reg_no` varchar(50) NOT NULL,
  `month` tinyint(4) NOT NULL,
  `year` smallint(6) NOT NULL,
  `opening_km` int(11) NOT NULL,
  `closing_km` int(11) NOT NULL,
  `total_km` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `running_details`
--

INSERT INTO `running_details` (`id`, `vehicle_reg_no`, `month`, `year`, `opening_km`, `closing_km`, `total_km`) VALUES
(1, 'BK/001', 6, 2026, 27, 50, 23);

-- --------------------------------------------------------

--
-- Table structure for table `running_vehicles`
--

CREATE TABLE `running_vehicles` (
  `id` int(11) NOT NULL,
  `vehicle_reg_no` varchar(50) NOT NULL,
  `office` enum('RM Office','OIC Office','MCE Office') NOT NULL,
  `division` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `running_vehicles`
--

INSERT INTO `running_vehicles` (`id`, `vehicle_reg_no`, `office`, `division`) VALUES
(1, 'AU/001', 'MCE Office', 'main');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`) VALUES
(1, 'admin', '827ccb0eea8a706c4c34a16891f84e7b');

-- --------------------------------------------------------

--
-- Table structure for table `vehicles`
--

CREATE TABLE `vehicles` (
  `id` int(11) NOT NULL,
  `vehicle_no` varchar(50) DEFAULT NULL,
  `reg_no` varchar(50) DEFAULT NULL,
  `type` varchar(50) DEFAULT NULL,
  `model` varchar(50) DEFAULT NULL,
  `fuel_type` varchar(50) DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `licence_copy` varchar(255) DEFAULT NULL,
  `insurance_copy` varchar(255) DEFAULT NULL,
  `vehicle_photo` varchar(255) DEFAULT NULL,
  `cr_book` varchar(255) DEFAULT NULL,
  `licence_renew` date DEFAULT NULL,
  `licence_end` date DEFAULT NULL,
  `office` varchar(50) DEFAULT NULL,
  `section` varchar(100) DEFAULT NULL,
  `driver_name` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vehicles`
--

INSERT INTO `vehicles` (`id`, `vehicle_no`, `reg_no`, `type`, `model`, `fuel_type`, `status`, `licence_copy`, `insurance_copy`, `vehicle_photo`, `cr_book`, `licence_renew`, `licence_end`, `office`, `section`, `driver_name`) VALUES
(2, 'ABK 5540', 'Au/001', 'Bike', 'honda', 'Petrol', 'Active', '1769937402_licence1.jpg', '1769937115_img1.png', '1769937115_bike.jpg', '1769937115_document.pdf', '2026-02-27', '2026-02-26', 'MCE', 'Electrical', 'Sri'),
(3, 'KBF 6972', 'BK/002', 'Bike', 'Hero', 'Petrol', 'Active', '1769954974_licence2.jpg', '1769954974_img2.jpeg', '1769954974_bike.jpg', '1769954974_document.pdf', '2026-02-13', '2026-02-06', 'RM', 'Mechanical', 'Sasi');

-- --------------------------------------------------------

--
-- Table structure for table `vehicle_operator`
--

CREATE TABLE `vehicle_operator` (
  `id` int(11) NOT NULL,
  `driver_id` varchar(50) NOT NULL,
  `licence_number` varchar(50) NOT NULL,
  `vehicle_reg_no` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vehicle_operator`
--

INSERT INTO `vehicle_operator` (`id`, `driver_id`, `licence_number`, `vehicle_reg_no`) VALUES
(1, '001', '1478521', 'AU/001');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `drivers`
--
ALTER TABLE `drivers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `fuel_usage`
--
ALTER TABLE `fuel_usage`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `repairs`
--
ALTER TABLE `repairs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `repair_details`
--
ALTER TABLE `repair_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `running_details`
--
ALTER TABLE `running_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `running_vehicles`
--
ALTER TABLE `running_vehicles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `vehicles`
--
ALTER TABLE `vehicles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `vehicle_operator`
--
ALTER TABLE `vehicle_operator`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `drivers`
--
ALTER TABLE `drivers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `fuel_usage`
--
ALTER TABLE `fuel_usage`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `repairs`
--
ALTER TABLE `repairs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `repair_details`
--
ALTER TABLE `repair_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `running_details`
--
ALTER TABLE `running_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `running_vehicles`
--
ALTER TABLE `running_vehicles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `vehicles`
--
ALTER TABLE `vehicles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `vehicle_operator`
--
ALTER TABLE `vehicle_operator`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
