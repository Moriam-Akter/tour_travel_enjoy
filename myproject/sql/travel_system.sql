-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 06, 2026 at 02:26 PM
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
-- Database: `travel_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `booking`
--

CREATE TABLE `booking` (
  `BookingID` int(11) NOT NULL,
  `CustomerID` int(11) NOT NULL,
  `DestinationID` int(11) NOT NULL,
  `TransportID` int(11) NOT NULL,
  `Date` date NOT NULL,
  `NumPeople` int(11) NOT NULL,
  `Status` varchar(20) NOT NULL DEFAULT 'Pending',
  `PaymentMethod` varchar(50) DEFAULT NULL,
  `Total` decimal(10,2) DEFAULT NULL,
  `Cancelled` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `budget`
--

CREATE TABLE `budget` (
  `BudgetID` int(11) NOT NULL,
  `EmployeeID` int(11) NOT NULL,
  `Range` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `CustomerID` int(11) NOT NULL,
  `UserID` int(11) NOT NULL,
  `Age` int(11) DEFAULT NULL,
  `NID` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`CustomerID`, `UserID`, `Age`, `NID`) VALUES
(1, 1, 25, '1234567890'),
(2, 1, 25, '1234567890'),
(3, 3, 25, '1234567890'),
(4, 5, 28, '987654321');

-- --------------------------------------------------------

--
-- Table structure for table `destination`
--

CREATE TABLE `destination` (
  `DestinationID` int(11) NOT NULL,
  `City` varchar(50) DEFAULT NULL,
  `Country` varchar(50) DEFAULT NULL,
  `Duration` varchar(50) NOT NULL,
  `BasePrice` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `destination`
--

INSERT INTO `destination` (`DestinationID`, `City`, `Country`, `Duration`, `BasePrice`) VALUES
(3, 'Goa', 'India', '4', 15000),
(5, 'Dhaka', 'Bangladesh', '3 days 2 nights', 5000),
(6, 'Cox\'s Bazar', 'Bangladesh', '2 days 1 night', 7000),
(7, 'Goa', 'India', '4 days 3 nights', 15000),
(8, 'Bangkok', 'Thailand', '5 days 4 nights', 20000),
(9, 'Khulna', 'Bangladesh', '7days 8 nights', 1000),
(10, 'Khulna', 'Bangladesh', '2 days 3 nights', 700),
(11, 'Khulna', 'Bangladesh', '2 days 3 nights', 700);

-- --------------------------------------------------------

--
-- Table structure for table `employee`
--

CREATE TABLE `employee` (
  `EmployeeID` int(11) NOT NULL,
  `UserID` int(11) NOT NULL,
  `JoiningDate` date DEFAULT NULL,
  `Salary` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `employee`
--

INSERT INTO `employee` (`EmployeeID`, `UserID`, `JoiningDate`, `Salary`) VALUES
(1, 6, '2025-01-10', 25000.00),
(2, 7, '2025-03-15', 28000.00),
(3, 8, '2025-06-01', 30000.00),
(4, 9, '2025-08-20', 32000.00),
(5, 10, '2025-11-05', 35000.00);

-- --------------------------------------------------------

--
-- Table structure for table `payment`
--

CREATE TABLE `payment` (
  `PaymentID` int(11) NOT NULL,
  `BookingID` int(11) NOT NULL,
  `EmployeeID` int(11) DEFAULT NULL,
  `Method` enum('Cash','Card','Mobile') NOT NULL,
  `Status` enum('Paid','Pending') NOT NULL,
  `Amount` decimal(10,2) DEFAULT NULL,
  `PaymentTime` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `transport`
--

CREATE TABLE `transport` (
  `TransportID` int(11) NOT NULL,
  `Type` enum('Bus','Plane','Train','Other') NOT NULL,
  `LicenseNumber` varchar(50) DEFAULT NULL,
  `SeatAvailability` int(11) DEFAULT NULL,
  `Schedule` date DEFAULT NULL,
  `Cost` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transport`
--

INSERT INTO `transport` (`TransportID`, `Type`, `LicenseNumber`, `SeatAvailability`, `Schedule`, `Cost`) VALUES
(1, 'Bus', 'BUS-1234', 40, '2026-01-10', 500.00),
(2, 'Train', 'TRN-5678', 120, '0000-00-00', 800.00),
(3, 'Plane', 'FLT-9999', 60, '0000-00-00', 5000.00);

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `UserID` int(11) NOT NULL,
  `Name` varchar(100) NOT NULL,
  `Email` varchar(100) NOT NULL,
  `Number` varchar(20) DEFAULT NULL,
  `Address` varchar(255) DEFAULT NULL,
  `Password` varchar(255) NOT NULL,
  `Role` enum('customer','employee') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`UserID`, `Name`, `Email`, `Number`, `Address`, `Password`, `Role`) VALUES
(1, 'fgnhbhg', 'asdfdfg@gmail.com', '09876543215', 'khulna', '$2y$10$AJ8F7uwULH8P0a0j0tKIxem/GtxaHJE/pZfbX0iCaF.gp2Xx4hjJi', 'customer'),
(3, 'Bob Johnson', 'bobs@example.com', '0987654321', '456 Oak Ave', '1234', 'customer'),
(4, 'Charlie Employee', 'charlie@company.com', '0111222333', '789 Pine Rd', '1234', 'employee'),
(5, 'Diana Employee', 'diana@company.com', '0445566777', '321 Maple St', '1234', 'employee'),
(6, 'Rahim', 'rahim@example.com', '01711111111', 'Dhaka', '1234', 'employee'),
(7, 'Karim', 'karim@example.com', '01722222222', 'Dhaka', '1234', 'employee'),
(8, 'Salma', 'salma@example.com', '01733333333', 'Dhaka', '1234', 'employee'),
(9, 'Asif', 'asif@example.com', '01744444444', 'Dhaka', '1234', 'employee'),
(10, 'Nabila', 'nabila@example.com', '01755555555', 'Dhaka', '1234', 'employee'),
(11, 'Moriam', 'moriam@example.com', '0176666689', 'Dhaka', '1234', 'customer'),
(12, 'John', 'john@example.com', '01777777777', 'Dhaka', '1234', 'customer'),
(13, 'vbhgghhbn', 'vbhgghhbn@gmail.com', '09871234569', 'sylhet', '$2y$10$DfWbBG3.SJOonmJJrqX7M.nkBNxazFFtJi3tsWG8nV/0JkYZICppS', 'customer'),
(14, 'wery', 'wery@gmail.com', '09812346789', 'sylhet', '$2y$10$frJ6gFk/OFrX9EjIPnqW7.Ug.oji4W4hLsX.XhFs6RCgB3Ro2L9s2', 'customer');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `booking`
--
ALTER TABLE `booking`
  ADD PRIMARY KEY (`BookingID`),
  ADD KEY `CustomerID` (`CustomerID`),
  ADD KEY `DestinationID` (`DestinationID`),
  ADD KEY `TransportID` (`TransportID`);

--
-- Indexes for table `budget`
--
ALTER TABLE `budget`
  ADD PRIMARY KEY (`BudgetID`),
  ADD KEY `EmployeeID` (`EmployeeID`);

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`CustomerID`),
  ADD KEY `UserID` (`UserID`);

--
-- Indexes for table `destination`
--
ALTER TABLE `destination`
  ADD PRIMARY KEY (`DestinationID`);

--
-- Indexes for table `employee`
--
ALTER TABLE `employee`
  ADD PRIMARY KEY (`EmployeeID`),
  ADD KEY `UserID` (`UserID`);

--
-- Indexes for table `payment`
--
ALTER TABLE `payment`
  ADD PRIMARY KEY (`PaymentID`),
  ADD KEY `BookingID` (`BookingID`),
  ADD KEY `EmployeeID` (`EmployeeID`);

--
-- Indexes for table `transport`
--
ALTER TABLE `transport`
  ADD PRIMARY KEY (`TransportID`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`UserID`),
  ADD UNIQUE KEY `Email` (`Email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `booking`
--
ALTER TABLE `booking`
  MODIFY `BookingID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `budget`
--
ALTER TABLE `budget`
  MODIFY `BudgetID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `customer`
--
ALTER TABLE `customer`
  MODIFY `CustomerID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `destination`
--
ALTER TABLE `destination`
  MODIFY `DestinationID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `employee`
--
ALTER TABLE `employee`
  MODIFY `EmployeeID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `payment`
--
ALTER TABLE `payment`
  MODIFY `PaymentID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `transport`
--
ALTER TABLE `transport`
  MODIFY `TransportID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `UserID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `booking`
--
ALTER TABLE `booking`
  ADD CONSTRAINT `booking_ibfk_1` FOREIGN KEY (`CustomerID`) REFERENCES `customer` (`CustomerID`) ON DELETE CASCADE,
  ADD CONSTRAINT `booking_ibfk_2` FOREIGN KEY (`DestinationID`) REFERENCES `destination` (`DestinationID`) ON DELETE CASCADE,
  ADD CONSTRAINT `booking_ibfk_3` FOREIGN KEY (`TransportID`) REFERENCES `transport` (`TransportID`) ON DELETE CASCADE;

--
-- Constraints for table `budget`
--
ALTER TABLE `budget`
  ADD CONSTRAINT `budget_ibfk_1` FOREIGN KEY (`EmployeeID`) REFERENCES `employee` (`EmployeeID`) ON DELETE CASCADE;

--
-- Constraints for table `customer`
--
ALTER TABLE `customer`
  ADD CONSTRAINT `customer_ibfk_1` FOREIGN KEY (`UserID`) REFERENCES `user` (`UserID`) ON DELETE CASCADE;

--
-- Constraints for table `employee`
--
ALTER TABLE `employee`
  ADD CONSTRAINT `employee_ibfk_1` FOREIGN KEY (`UserID`) REFERENCES `user` (`UserID`) ON DELETE CASCADE;

--
-- Constraints for table `payment`
--
ALTER TABLE `payment`
  ADD CONSTRAINT `payment_ibfk_1` FOREIGN KEY (`BookingID`) REFERENCES `booking` (`BookingID`) ON DELETE CASCADE,
  ADD CONSTRAINT `payment_ibfk_2` FOREIGN KEY (`EmployeeID`) REFERENCES `employee` (`EmployeeID`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
