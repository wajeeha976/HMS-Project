-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 31, 2025 at 12:45 AM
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
-- Database: `hotel_redisson`
--

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `customer_id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `room_id` int(11) DEFAULT NULL,
  `checkin_date` date DEFAULT NULL,
  `checkout_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`customer_id`, `name`, `phone`, `room_id`, `checkin_date`, `checkout_date`) VALUES
(2, 'Sara Ahmed', '03007654321', 2, '2025-10-29', '2025-11-03'),
(3, 'Ali Khan', '03001234567', 1, '2025-01-05', '2025-01-10'),
(4, 'Sara Ahmed', '03012345678', 2, '2025-01-07', '2025-01-12'),
(5, 'Hassan Raza', '03111223344', 3, '2025-01-03', '2025-01-09'),
(6, 'Fatima Noor', '03214567890', 4, '2025-01-08', '2025-01-14'),
(7, 'Umar Sheikh', '03332334455', 5, '2025-01-01', '2025-01-06'),
(8, 'Ayesha Malik', '03099887766', 1, '2025-01-10', '2025-01-15'),
(9, 'Bilal Hussain', '03451239876', 2, '2025-01-02', '2025-01-08'),
(10, 'Maryam Khan', '03114567890', 3, '2025-01-11', '2025-01-18'),
(11, 'Zain Ali', '03019876543', 4, '2025-01-05', '2025-01-09'),
(12, 'Noor Fatima', '03214445566', 5, '2025-01-06', '2025-01-13'),
(13, 'Hamza Tariq', '03334445566', 6, '2025-01-04', '2025-01-09'),
(14, 'Iqra Shah', '03012223344', 7, '2025-01-02', '2025-01-07'),
(15, 'Shoaib Akhtar', '03440011223', 8, '2025-01-09', '2025-01-14'),
(16, 'Khadija Rehman', '03111224455', 9, '2025-01-12', '2025-01-17'),
(17, 'Ahmed Faraz', '03219998877', 10, '2025-01-13', '2025-01-20'),
(18, 'Hira Saeed', '03334442211', 6, '2025-01-06', '2025-01-11'),
(19, 'Musa Khan', '03017778889', 7, '2025-01-14', '2025-01-19'),
(20, 'Laiba Malik', '03451112233', 8, '2025-01-03', '2025-01-08'),
(21, 'Rizwan Ahmed', '03115556677', 9, '2025-01-10', '2025-01-15'),
(22, 'Areeba Zahid', '03213334455', 10, '2025-01-07', '2025-01-12'),
(23, 'Daniyal Khan', '03018889900', 3, '2025-01-15', '2025-01-22'),
(24, 'Sana Javed', '03456667788', 2, '2025-01-11', '2025-01-16'),
(25, 'Abdul Samad', '03119990011', 1, '2025-01-08', '2025-01-13'),
(26, 'Mehwish Ali', '03214443322', 6, '2025-01-09', '2025-01-14'),
(27, 'Tahir Mehmood', '03017776655', 7, '2025-01-04', '2025-01-09'),
(28, 'Zoya Khan', '03458887766', 8, '2025-01-05', '2025-01-10'),
(29, 'Osama Bin Ijaz', '03113335566', 9, '2025-01-16', '2025-01-21'),
(30, 'Hafsa Anwar', '03016667788', 10, '2025-01-10', '2025-01-15'),
(31, 'Talha Siddiqui', '03217773344', 5, '2025-01-02', '2025-01-07'),
(32, 'Aqsa Ahmed', '03331112221', 4, '2025-01-06', '2025-01-11');

-- --------------------------------------------------------

--
-- Table structure for table `customer_services`
--

CREATE TABLE `customer_services` (
  `id` int(11) NOT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `service_id` int(11) DEFAULT NULL,
  `date_added` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer_services`
--

INSERT INTO `customer_services` (`id`, `customer_id`, `service_id`, `date_added`) VALUES
(10, 2, 2, '2025-10-30'),
(11, 2, 3, '2025-10-30'),
(14, 2, 1, '2025-10-30'),
(16, 30, 2, '2025-10-31'),
(17, 6, 4, '2025-10-31'),
(18, 16, 8, '2025-10-31');

-- --------------------------------------------------------

--
-- Table structure for table `rooms`
--

CREATE TABLE `rooms` (
  `room_id` int(11) NOT NULL,
  `room_number` varchar(10) DEFAULT NULL,
  `room_type` varchar(50) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'Occupied'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rooms`
--

INSERT INTO `rooms` (`room_id`, `room_number`, `room_type`, `status`) VALUES
(1, '101', 'Deluxe King', 'Occupied'),
(2, '102', 'Executive Suite', 'Occupied'),
(3, '103', 'Standard Twin', 'Vacant'),
(4, '101', 'Standard', 'Available'),
(5, '102', 'Standard', 'Occupied'),
(6, '103', 'Standard', 'Cleaning'),
(7, '104', 'Standard', 'Available'),
(8, '105', 'Standard', 'Occupied'),
(9, '201', 'Deluxe', 'Available'),
(10, '202', 'Deluxe', 'Occupied'),
(11, '203', 'Deluxe', 'Available'),
(12, '204', 'Deluxe', 'Cleaning'),
(13, '205', 'Deluxe', 'Available'),
(14, '301', 'Executive Suite', 'Available'),
(15, '302', 'Executive Suite', 'Occupied'),
(16, '303', 'Executive Suite', 'Available'),
(17, '304', 'Executive Suite', 'Maintenance'),
(18, '305', 'Executive Suite', 'Available'),
(19, '401', 'Presidential Suite', 'Available'),
(20, '402', 'Presidential Suite', 'Occupied');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `service_id` int(11) NOT NULL,
  `service_name` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`service_id`, `service_name`) VALUES
(1, 'Laundry Service'),
(2, 'Room Service Meal'),
(3, 'Spa Massage'),
(4, 'Room Cleaning'),
(5, 'Spa'),
(6, 'Gym Access'),
(7, 'Breakfast'),
(8, 'Airport Pickup'),
(9, 'Swimming Pool'),
(10, 'Mini Bar');

-- --------------------------------------------------------

--
-- Table structure for table `staff`
--

CREATE TABLE `staff` (
  `staff_id` int(11) NOT NULL,
  `staff_name` varchar(100) DEFAULT NULL,
  `department` varchar(100) DEFAULT NULL,
  `photo` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `staff`
--

INSERT INTO `staff` (`staff_id`, `staff_name`, `department`, `photo`) VALUES
(4, 'Ali Khan', 'Front Desk', 'ali.jpg'),
(5, 'Sara Ahmed', 'Housekeeping', 'sara.jpg'),
(6, 'Hamza Malik', 'Security', 'hamza.jpg'),
(7, 'Ayesha Noor', 'Management', 'ayesha.jpg'),
(8, 'Bilal Hussain', 'Kitchen', 'bilal.jpg'),
(9, 'Farah Sheikh', 'Room Service', 'farah.jpg'),
(10, 'Usman Tariq', 'Maintenance', 'usman.jpg'),
(11, 'Hira Shah', 'Front Desk', 'hira.jpg'),
(12, 'Rizwan Siddiqui', 'Security', 'rizwan.jpg'),
(13, 'Nimra Javed', 'Laundry', 'nimra.jpg'),
(14, 'Kamran Ali', 'Kitchen', 'kamran.jpg'),
(15, 'Mehwish Iqbal', 'Management', 'mehwish.jpg'),
(16, 'Shahid Mehmood', 'Room Service', 'shahid.jpg'),
(17, 'Zara Aftab', 'Front Desk', 'zara.jpg'),
(18, 'Imran Qureshi', 'Maintenance', 'imran.jpg'),
(19, 'Sidra Khan', 'Housekeeping', 'sidra.jpg'),
(20, 'Junaid Hafeez', 'Security', 'junaid.jpg'),
(21, 'Mariam Raza', 'Kitchen', 'mariam.jpg'),
(22, 'Adeel Ansari', 'Front Desk', 'adeel.jpg'),
(23, 'Fatima Shah', 'Laundry', 'fatima.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`customer_id`);

--
-- Indexes for table `customer_services`
--
ALTER TABLE `customer_services`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `service_id` (`service_id`);

--
-- Indexes for table `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`room_id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`service_id`);

--
-- Indexes for table `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`staff_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `customer_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `customer_services`
--
ALTER TABLE `customer_services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `rooms`
--
ALTER TABLE `rooms`
  MODIFY `room_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `service_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `staff`
--
ALTER TABLE `staff`
  MODIFY `staff_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `customer_services`
--
ALTER TABLE `customer_services`
  ADD CONSTRAINT `customer_services_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`customer_id`),
  ADD CONSTRAINT `customer_services_ibfk_2` FOREIGN KEY (`service_id`) REFERENCES `services` (`service_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
