-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 28, 2025 at 02:02 PM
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
-- Database: `project`
--

-- --------------------------------------------------------

--
-- Table structure for table `addproject`
--

CREATE TABLE `addproject` (
  `ProjectID` varchar(50) NOT NULL,
  `ProjectTitle` varchar(255) NOT NULL,
  `ProjectDescription` text NOT NULL,
  `CustomerName` varchar(255) NOT NULL,
  `TotalBudget` decimal(15,2) NOT NULL,
  `StartDate` date NOT NULL,
  `EndDate` date NOT NULL,
  `Document1Title` varchar(255) DEFAULT NULL,
  `Document1Path` varchar(500) DEFAULT NULL,
  `Document2Title` varchar(255) DEFAULT NULL,
  `Document2Path` varchar(500) DEFAULT NULL,
  `Document3Title` varchar(255) DEFAULT NULL,
  `Document3Path` varchar(500) DEFAULT NULL,
  `UsersID` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `addproject`
--

INSERT INTO `addproject` (`ProjectID`, `ProjectTitle`, `ProjectDescription`, `CustomerName`, `TotalBudget`, `StartDate`, `EndDate`, `Document1Title`, `Document1Path`, `Document2Title`, `Document2Path`, `Document3Title`, `Document3Path`, `UsersID`) VALUES
('AYAA-12345', 'aya', 'nothing', 'aya', 200.00, '2024-12-09', '2025-01-16', 'Arc', 'uploads/doc_677fba7a7ed43_Arc.png', NULL, NULL, NULL, NULL, 6),
('HALA-12345', 'HALA', 'no', 'hala', 234.00, '2025-01-08', '2025-01-15', '', NULL, NULL, NULL, NULL, NULL, NULL),
('MOON-12345', 'MOON', 'moon', 'sun', 2300.00, '2025-01-07', '2025-01-30', '', NULL, NULL, NULL, NULL, NULL, 6),
('NOOR-12345', 'noor', 'noor', 'ayosh', 3000.00, '2025-01-07', '2025-01-22', '', NULL, NULL, NULL, NULL, NULL, 6);

-- --------------------------------------------------------

--
-- Table structure for table `tasks`
--

CREATE TABLE `tasks` (
  `TaskID` int(11) NOT NULL,
  `TaskName` varchar(255) NOT NULL,
  `Description` text NOT NULL,
  `ProjectID` varchar(50) DEFAULT NULL,
  `StartDate` date NOT NULL,
  `EndDate` date NOT NULL,
  `Effort` decimal(10,2) NOT NULL,
  `Priority` enum('Low','Medium','High') DEFAULT 'Low',
  `Status` enum('Pending','In Progress','Completed','Active') DEFAULT 'Pending',
  `Role` varchar(255) DEFAULT NULL,
  `ContributionPercentage` int(11) DEFAULT NULL,
  `UsersID` int(11) DEFAULT NULL,
  `Progress` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tasks`
--

INSERT INTO `tasks` (`TaskID`, `TaskName`, `Description`, `ProjectID`, `StartDate`, `EndDate`, `Effort`, `Priority`, `Status`, `Role`, `ContributionPercentage`, `UsersID`, `Progress`) VALUES
(18, 'Aya', 'noth', 'AYAA-12345', '2025-01-07', '2025-01-13', 2.00, 'Low', 'Pending', 'Developer', 100, 8, 0),
(22, 'Honey', 'honey', 'MOON-12345', '2025-01-16', '2025-01-16', 2.00, 'High', 'In Progress', NULL, NULL, NULL, 0),
(23, 'Layan', 'lole', 'AYAA-12345', '2025-01-15', '2025-01-16', 3.00, 'Medium', 'Pending', 'Designer', 100, 7, 0),
(24, 'yoyo', 'i dont know', 'HALA-12345', '2025-01-09', '2025-01-14', 3.00, 'Medium', 'Pending', 'Tester', 100, 9, 0);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `UsersID` int(11) NOT NULL,
  `Name` varchar(100) NOT NULL,
  `Address` varchar(255) NOT NULL,
  `DateOfBirth` date NOT NULL,
  `NationalID` varchar(20) NOT NULL,
  `Email` varchar(100) NOT NULL,
  `Telephone` varchar(20) NOT NULL,
  `role` varchar(20) NOT NULL,
  `qualification` varchar(100) NOT NULL,
  `skills` varchar(100) NOT NULL,
  `Photo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`UsersID`, `Name`, `Address`, `DateOfBirth`, `NationalID`, `Email`, `Telephone`, `role`, `qualification`, `skills`, `Photo`) VALUES
(5, 'Aya', 'Flat 101 5th Ave, ramllah, USA', '2024-12-10', '1234567891', 'manager1@web.com', '3048830403', 'manager', 'MBA', 'Leadership', NULL),
(6, 'Alex Johnson', 'Flat 101 5th Ave, ramllah, USA', '2025-01-01', '1234567891', 'manager@web.com', '3048830403', 'project_leader', 'MBA', 'Leadership', NULL),
(7, 'Moon', 'Flat 101 5th Ave, ramllah, USA', '2025-01-01', '1234567891', 'cust@maktoob.com', '3048830403', 'team_member', 'Bac', 'Leadership', NULL),
(8, 'Bisan', '123 5th Ave, Springfield, USA', '2025-01-15', '1234567891', 'aya@ju.com', '3048830403', 'team_member', 'MBA', 'QA', NULL),
(9, 'Bayan', 'Flat 101 5th Ave, Ramllah, palestine', '2025-01-02', '1234567891', 'ayaju@outlook.com', '3048830403', 'team_member', 'Bac', 'Programmer', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `usersaccounts`
--

CREATE TABLE `usersaccounts` (
  `AccountID` int(11) NOT NULL,
  `UsersID` int(11) NOT NULL,
  `Username` varchar(255) NOT NULL,
  `Password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `usersaccounts`
--

INSERT INTO `usersaccounts` (`AccountID`, `UsersID`, `Username`, `Password`) VALUES
(5, 5, 'Ayajumah', '12341234'),
(6, 6, 'alexjumah', '12341234'),
(7, 7, 'MoonAya', '12341234'),
(8, 8, 'Bisanju', '12341234'),
(9, 9, 'Bayanju', '12341234');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `addproject`
--
ALTER TABLE `addproject`
  ADD PRIMARY KEY (`ProjectID`),
  ADD KEY `fk_users_addproject` (`UsersID`);

--
-- Indexes for table `tasks`
--
ALTER TABLE `tasks`
  ADD PRIMARY KEY (`TaskID`),
  ADD KEY `ProjectID` (`ProjectID`),
  ADD KEY `FK_Users` (`UsersID`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`UsersID`);

--
-- Indexes for table `usersaccounts`
--
ALTER TABLE `usersaccounts`
  ADD PRIMARY KEY (`AccountID`),
  ADD UNIQUE KEY `Username` (`Username`),
  ADD KEY `UsersID` (`UsersID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tasks`
--
ALTER TABLE `tasks`
  MODIFY `TaskID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `UsersID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `usersaccounts`
--
ALTER TABLE `usersaccounts`
  MODIFY `AccountID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `addproject`
--
ALTER TABLE `addproject`
  ADD CONSTRAINT `fk_users_addproject` FOREIGN KEY (`UsersID`) REFERENCES `users` (`UsersID`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `tasks`
--
ALTER TABLE `tasks`
  ADD CONSTRAINT `FK_Users` FOREIGN KEY (`UsersID`) REFERENCES `users` (`UsersID`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `tasks_ibfk_1` FOREIGN KEY (`ProjectID`) REFERENCES `addproject` (`ProjectID`);

--
-- Constraints for table `usersaccounts`
--
ALTER TABLE `usersaccounts`
  ADD CONSTRAINT `usersaccounts_ibfk_1` FOREIGN KEY (`UsersID`) REFERENCES `users` (`UsersID`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
