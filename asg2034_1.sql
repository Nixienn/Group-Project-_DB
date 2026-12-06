-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: db
-- Generation Time: Dec 06, 2026 at 11:33 AM
-- Server version: 8.0.46
-- PHP Version: 8.3.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `asg2034_1`
--

-- --------------------------------------------------------

--
-- Table structure for table `BORROWER`
--

CREATE TABLE `BORROWER` (
  `BorrowerID` varchar(100) NOT NULL,
  `BorrowerName` varchar(100) DEFAULT NULL,
  `BorrowerEmail` varchar(100) DEFAULT NULL,
  `BorrowerPhone` varchar(20) DEFAULT NULL,
  `BorrowerType` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `BORROWER`
--

INSERT INTO `BORROWER` (`BorrowerID`, `BorrowerName`, `BorrowerEmail`, `BorrowerPhone`, `BorrowerType`) VALUES
('B001', 'ARIZAN ZARIN ', 'izarinamuriyama@gmail.com', '0132686203', 'Student'),
('B002', 'Arbidul Madul', 'arbidul@gmail.com', '+601114087197', 'Staff');

-- --------------------------------------------------------

--
-- Table structure for table `EQUIPMENT`
--

CREATE TABLE `EQUIPMENT` (
  `EquipmentID` varchar(100) NOT NULL,
  `SerialNumber` varchar(100) DEFAULT NULL,
  `Model` varchar(100) DEFAULT NULL,
  `ConditionStatus` varchar(50) DEFAULT NULL,
  `TypeID` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `EQUIPMENT_TYPE`
--

CREATE TABLE `EQUIPMENT_TYPE` (
  `TypeID` varchar(20) NOT NULL,
  `TypeNAme` varchar(100) DEFAULT NULL,
  `StandardLoadDays` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `EQUIPMENT_TYPE`
--

INSERT INTO `EQUIPMENT_TYPE` (`TypeID`, `TypeNAme`, `StandardLoadDays`) VALUES
('T01', 'Penyapu', '2');

-- --------------------------------------------------------

--
-- Table structure for table `LOAN`
--

CREATE TABLE `LOAN` (
  `LoanID` varchar(20) NOT NULL,
  `LoanDate` varchar(50) DEFAULT NULL,
  `BorrowerID` varchar(100) DEFAULT NULL,
  `OfficerID` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `LOAN_ITEM`
--

CREATE TABLE `LOAN_ITEM` (
  `LoanID` varchar(20) NOT NULL,
  `EquipmentID` varchar(100) NOT NULL,
  `DueDate` varchar(20) DEFAULT NULL,
  `ReturnDate` varchar(50) DEFAULT NULL,
  `ReturnCondition` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `OFFICER`
--

CREATE TABLE `OFFICER` (
  `OfficerID` varchar(100) NOT NULL,
  `OfficerName` varchar(100) DEFAULT NULL,
  `OfficerEmail` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `OFFICER`
--

INSERT INTO `OFFICER` (`OfficerID`, `OfficerName`, `OfficerEmail`) VALUES
('O001', 'Anggit Warrior', 'kamarul@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `STAFF`
--

CREATE TABLE `STAFF` (
  `BorrowerID` varchar(100) NOT NULL,
  `Department` varchar(50) DEFAULT NULL,
  `OfficeExtension` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `STAFF`
--

INSERT INTO `STAFF` (`BorrowerID`, `Department`, `OfficeExtension`) VALUES
('B002', 'Kedai Runcit', 'tak tau');

-- --------------------------------------------------------

--
-- Table structure for table `STUDENT`
--

CREATE TABLE `STUDENT` (
  `BorrowerID` varchar(100) NOT NULL,
  `Programme` varchar(50) DEFAULT NULL,
  `YearOfStudy` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `STUDENT`
--

INSERT INTO `STUDENT` (`BorrowerID`, `Programme`, `YearOfStudy`) VALUES
('B001', '1234', 2);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `BORROWER`
--
ALTER TABLE `BORROWER`
  ADD PRIMARY KEY (`BorrowerID`);

--
-- Indexes for table `EQUIPMENT`
--
ALTER TABLE `EQUIPMENT`
  ADD PRIMARY KEY (`EquipmentID`),
  ADD KEY `TypeID` (`TypeID`);

--
-- Indexes for table `EQUIPMENT_TYPE`
--
ALTER TABLE `EQUIPMENT_TYPE`
  ADD PRIMARY KEY (`TypeID`);

--
-- Indexes for table `LOAN`
--
ALTER TABLE `LOAN`
  ADD PRIMARY KEY (`LoanID`),
  ADD KEY `BorrowerID` (`BorrowerID`),
  ADD KEY `OfficerID` (`OfficerID`);

--
-- Indexes for table `LOAN_ITEM`
--
ALTER TABLE `LOAN_ITEM`
  ADD PRIMARY KEY (`LoanID`,`EquipmentID`),
  ADD KEY `EquipmentID` (`EquipmentID`);

--
-- Indexes for table `OFFICER`
--
ALTER TABLE `OFFICER`
  ADD PRIMARY KEY (`OfficerID`);

--
-- Indexes for table `STAFF`
--
ALTER TABLE `STAFF`
  ADD PRIMARY KEY (`BorrowerID`);

--
-- Indexes for table `STUDENT`
--
ALTER TABLE `STUDENT`
  ADD PRIMARY KEY (`BorrowerID`);

--
-- Constraints for dumped tables
--

--
-- Constraints for table `EQUIPMENT`
--
ALTER TABLE `EQUIPMENT`
  ADD CONSTRAINT `EQUIPMENT_ibfk_1` FOREIGN KEY (`TypeID`) REFERENCES `EQUIPMENT_TYPE` (`TypeID`);

--
-- Constraints for table `LOAN`
--
ALTER TABLE `LOAN`
  ADD CONSTRAINT `LOAN_ibfk_1` FOREIGN KEY (`BorrowerID`) REFERENCES `BORROWER` (`BorrowerID`),
  ADD CONSTRAINT `LOAN_ibfk_2` FOREIGN KEY (`OfficerID`) REFERENCES `OFFICER` (`OfficerID`);

--
-- Constraints for table `LOAN_ITEM`
--
ALTER TABLE `LOAN_ITEM`
  ADD CONSTRAINT `LOAN_ITEM_ibfk_1` FOREIGN KEY (`LoanID`) REFERENCES `LOAN` (`LoanID`),
  ADD CONSTRAINT `LOAN_ITEM_ibfk_2` FOREIGN KEY (`EquipmentID`) REFERENCES `EQUIPMENT` (`EquipmentID`);

--
-- Constraints for table `STAFF`
--
ALTER TABLE `STAFF`
  ADD CONSTRAINT `STAFF_ibfk_1` FOREIGN KEY (`BorrowerID`) REFERENCES `BORROWER` (`BorrowerID`);

--
-- Constraints for table `STUDENT`
--
ALTER TABLE `STUDENT`
  ADD CONSTRAINT `STUDENT_ibfk_1` FOREIGN KEY (`BorrowerID`) REFERENCES `BORROWER` (`BorrowerID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
