-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 11, 2025 at 12:11 AM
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
-- Database: `damsmsdb`
--

-- --------------------------------------------------------

--
-- Table structure for table `tblappointment`
--

CREATE TABLE `tblappointment` (
  `ID` int(10) NOT NULL,
  `AppointmentNumber` int(10) NOT NULL,
  `Name` varchar(250) NOT NULL,
  `MobileNumber` varchar(14) NOT NULL,
  `Email` varchar(250) NOT NULL,
  `AppointmentDate` date NOT NULL,
  `AppointmentTime` time NOT NULL,
  `Specialization` varchar(250) NOT NULL,
  `Doctor` int(5) NOT NULL,
  `Message` mediumtext NOT NULL,
  `ApplyDate` timestamp NOT NULL DEFAULT current_timestamp(),
  `Remark` varchar(250) NOT NULL,
  `CancelReason` mediumtext NOT NULL,
  `Status` enum('Pending','Approved','Canceled','Rescheduled') NOT NULL DEFAULT 'Pending',
  `approved_at` timestamp NULL DEFAULT NULL,
  `UpdationDate` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `security` varchar(255) NOT NULL,
  `RescheduleDate` date DEFAULT NULL,
  `RescheduleTime` varchar(10) DEFAULT NULL,
  `resetKey` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tblappointment`
--

INSERT INTO `tblappointment` (`ID`, `AppointmentNumber`, `Name`, `MobileNumber`, `Email`, `AppointmentDate`, `AppointmentTime`, `Specialization`, `Doctor`, `Message`, `ApplyDate`, `Remark`, `CancelReason`, `Status`, `approved_at`, `UpdationDate`, `security`, `RescheduleDate`, `RescheduleTime`, `resetKey`) VALUES
(1, 724026319, 'Kevin NDAYIZEYE', '0786591604', 'ndayizeyekevin6@gmail.com', '2025-10-09', '08:45:00', '9', 1, '', '2025-05-08 22:32:23', '', '', 'Approved', NULL, '2025-05-09 20:17:01', '$2y$10$KHLJkm7NwtVmhK2tPBCgpehnmsCLHS.NwAraCBrnFInY2KhYKG/02', '0000-00-00', '', NULL),
(2, 710629603, 'KARANGANWA Jean De Dieu', '0780516533', 'mayikissyou2twice@gmail.com', '2025-05-11', '17:45:00', '9', 1, '', '2025-05-09 16:52:03', '', '', 'Pending', NULL, NULL, '$2y$10$SjXVJ9URpzkAHaB9kf49ZeL.qgCNZExJKP64XEOaRtCqOHyLVsmDW', NULL, NULL, NULL),
(3, 182861779, 'KAMIKAZI Faith', '0784902399', 'ndayizeyesanchez8@gmail.com', '2025-05-15', '09:40:00', '9', 1, '', '2025-05-09 19:42:55', '', '', 'Approved', NULL, '2025-05-09 23:22:02', '$2y$10$FlHpTfitkciHD08DTKBynu/oAsPkJntLgttZ53b0Ve6ltgb90s52m', '0000-00-00', '', NULL),
(4, 737394477, 'KAMIKAZI Faith', '0788765432', 'ndayizeyesanchez8@gmail.com', '2025-05-11', '11:45:00', '9', 1, '', '2025-05-09 19:46:04', '', '', 'Pending', NULL, NULL, '$2y$10$S5w1akLglfDlkcuPOw9u/ucAKYSyWtBxACBA71zm3.lQNgcdzMpXa', NULL, NULL, NULL),
(5, 923138341, 'UMURUNGI Mamie', '0788763490', 'ndayizeye.kevin@outlook.com', '2025-05-17', '09:50:00', '9', 1, '', '2025-05-09 20:00:30', '', 'I won\'t be in the country by this date, but if the reschedule date works for you, please accept it and come at that date.', 'Canceled', NULL, '2025-05-09 20:22:08', '$2y$10$BrpkBuLuqYWapJq6XU1FP.q3GDYwJiAcFSzNEMGb4FmkLrMY.p88q', '2025-05-16', '9:45 AM', NULL),
(6, 724373672, 'UMUHIRE Gilberte', '0789808999', 'katameya250@gmail.com', '2025-05-13', '23:45:00', '9', 1, '', '2025-05-09 20:03:45', '', '', 'Approved', NULL, '2025-05-09 20:20:36', '$2y$10$PxV2azATBVSO59PpzK5IWerYFYIR9VNdD7waH9ZUxz.FX2NGK5yHi', '0000-00-00', '', NULL),
(7, 334506045, 'GATABAZI Serge', '0789078221', 'karuranga250@gmail.com', '2025-05-15', '10:40:00', '9', 1, '', '2025-05-09 20:13:02', '', '', 'Approved', NULL, '2025-05-09 20:18:50', '$2y$10$oNBgrjNLh5YhlMcCgXHFHOMTO6bRJ5uRiG9Kf8qlFUmPq82MDtz/y', '0000-00-00', '', NULL),
(8, 379888214, 'GATERA Kevin', '0788978223', 'ndayizeyekevin@yahoo.com', '2025-05-25', '22:45:00', '9', 1, '', '2025-05-09 20:27:22', '', 'I won\'t be in the country by this date, but if the reschedule date works for you, please accept it and come at that date.', 'Rescheduled', NULL, '2025-05-09 20:28:33', '$2y$10$3Y4yGLABjoxjITtaJ5/I4OL3akG364vBL3qWledyxGCSUYhjt1nj6', '2025-05-23', '3:35 PM', NULL),
(9, 859546191, 'MUSIRIKARE Frank', '0786591604', 'ndayizeyekevin6@gmail.com', '2025-05-23', '09:40:00', '9', 1, '', '2025-05-09 22:34:42', '', 'Unfortunately, I will not be available. If the rescheduled would work for you, accept the new proposed schedule to confirm our appointment.', 'Rescheduled', NULL, '2025-05-09 23:24:34', '$2y$10$VSqEGNBce1JGrPqeKxr1A.48xEUHpk62mtr4NHio07tTISP743/aW', '2025-05-22', '9:30 AM', NULL),
(10, 839935061, 'NSHUTI Agape', '0780987309', '21RP00824@stud.rp.ac.rw', '2025-06-01', '08:50:00', '14', 2, '', '2025-05-09 22:44:41', '', '', 'Approved', NULL, '2025-05-09 22:54:05', '$2y$10$EiHeLuQCVzll9BKPeBam6.ag/trOgBsTL5zzB49uIsdp3aputg5V2', '0000-00-00', '', NULL),
(11, 648411895, 'UMWIZA Rachel', '0785271902', 'katameya250@gmail.com', '2025-05-16', '14:05:00', '14', 2, 'I have a tooth that aches so bad, when the pain comes it comes with headache. So, before my appointment please let me know if there is any pain relief medication I could be using to decrease my pain.', '2025-05-09 22:50:31', '', '', 'Pending', NULL, NULL, '$2y$10$XdUkUT0QwY0pU0cru0uLSeDEYbMSNzM.kAPtCFLpjVaJIsByOt2Iy', NULL, NULL, NULL),
(12, 583770115, 'KAMANZI Kenny', '0786591604', 'mayikissyou2twice@gmail.com', '2025-12-05', '14:05:00', '14', 2, '', '2025-05-09 22:52:51', '', '', 'Pending', NULL, NULL, '$2y$10$emvSD52M2DZ13G0nCaGN.eeg6khRoTFoVbipTG8GXRmHTsnVuojPe', NULL, NULL, NULL),
(13, 773761122, 'UMWERE Christian', '0784025490', 'ndayizeyesanchez8@gmail.com', '2025-05-20', '17:40:00', '14', 2, '', '2025-05-09 22:59:58', '', '', 'Pending', NULL, NULL, '$2y$10$NfTz1ETfcjxSQFpVwUMF0ezijgyBk7Vu8F/PSR/eDCguFkG75Ep.2', NULL, NULL, NULL),
(14, 791782288, 'MUGABO Kelly', '0786591604', 'ndayizeyekevin6@gmail.com', '2025-05-22', '21:30:00', '14', 2, '', '2025-05-09 23:01:23', '', '', 'Pending', NULL, NULL, '$2y$10$TK3/lL7ghBqyvST1s2RNJ.Bzz.UOXWsVznmJIPPxW24wPMpy84.26', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbldoctor`
--

CREATE TABLE `tbldoctor` (
  `ID` int(5) NOT NULL,
  `Title` varchar(5) NOT NULL DEFAULT 'Dr.',
  `FullName` varchar(250) NOT NULL,
  `MobileNumber` varchar(10) NOT NULL,
  `Gender` enum('Male','Female') NOT NULL,
  `DateOfBirth` date NOT NULL,
  `Email` varchar(250) NOT NULL,
  `Username` varchar(80) NOT NULL,
  `SpecializationID` int(5) NOT NULL,
  `Password` varchar(255) DEFAULT NULL,
  `Status` enum('active','inactive','disabled') NOT NULL DEFAULT 'inactive',
  `createdBy` int(11) NOT NULL,
  `CreationDate` timestamp NULL DEFAULT current_timestamp(),
  `restoredBy` int(11) DEFAULT NULL,
  `restoreDate` timestamp NULL DEFAULT current_timestamp(),
  `resetKey` varchar(255) DEFAULT NULL,
  `passwordRecovery` varchar(255) DEFAULT NULL,
  `passwordRecoveryExpiry` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbldoctor`
--

INSERT INTO `tbldoctor` (`ID`, `Title`, `FullName`, `MobileNumber`, `Gender`, `DateOfBirth`, `Email`, `Username`, `SpecializationID`, `Password`, `Status`, `createdBy`, `CreationDate`, `restoredBy`, `restoreDate`, `resetKey`, `passwordRecovery`, `passwordRecoveryExpiry`) VALUES
(1, 'Dr.', 'Vanessa UMUTONI', '0791099968', 'Female', '2002-06-15', 'ndayizeyekevin6@gmail.com', 'vanessa', 9, '$2y$10$SfX7i2noa6SqIbrS//qWu.xuIFPnYvwfYRJZPic1E966rLLmvYdmu', 'active', 1, '2025-05-08 21:58:34', NULL, '2025-05-08 21:58:34', NULL, NULL, NULL),
(2, 'Dr.', 'Kevin NDAYIZEYE', '0786591604', 'Male', '2001-07-15', 'ndayizeye.kevin@outlook.com', 'kevin', 14, '$2y$10$C3tNOaUSYpEyGFoVdqvKyeHUCkOwoB5LQNHX6P9zA.guLTG7B8JAa', 'active', 1, '2025-05-09 22:37:47', NULL, '2025-05-09 22:37:47', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tblspecialization`
--

CREATE TABLE `tblspecialization` (
  `ID` int(5) NOT NULL,
  `Specialization` varchar(250) DEFAULT NULL,
  `CreationDate` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tblspecialization`
--

INSERT INTO `tblspecialization` (`ID`, `Specialization`, `CreationDate`) VALUES
(1, 'Orthopedics', '2022-11-09 14:22:33'),
(2, 'Internal Medicine', '2022-11-09 14:23:42'),
(3, 'Obstetrics and Gynecology', '2022-11-09 14:24:14'),
(4, 'Dermatology', '2022-11-09 14:24:42'),
(5, 'Pediatrics', '2022-11-09 14:25:06'),
(6, 'Radiology', '2022-11-09 14:25:31'),
(7, 'General Surgery', '2022-11-09 14:25:52'),
(8, 'Ophthalmology', '2022-11-09 14:27:18'),
(9, 'Family Medicine', '2022-11-09 14:27:52'),
(10, 'Chest Medicine', '2022-11-09 14:28:32'),
(11, 'Anesthesia', '2022-11-09 14:29:12'),
(12, 'Pathology', '2022-11-09 14:29:51'),
(13, 'ENT', '2022-11-09 14:30:13'),
(14, 'Dentist', '2025-03-03 13:40:30');

-- --------------------------------------------------------

--
-- Table structure for table `tempdoctors`
--

CREATE TABLE `tempdoctors` (
  `tempDoctorId` int(11) NOT NULL,
  `ID` int(5) NOT NULL,
  `Title` varchar(5) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL DEFAULT 'Dr.',
  `FullName` varchar(250) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `MobileNumber` varchar(10) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `Gender` enum('Male','Female') CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `DateOfBirth` date NOT NULL,
  `Email` varchar(250) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `Username` varchar(80) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `SpecializationID` int(5) NOT NULL,
  `Password` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `Status` enum('active','inactive','disabled') CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL DEFAULT 'inactive',
  `createdBy` int(11) NOT NULL,
  `CreationDate` timestamp NULL DEFAULT current_timestamp(),
  `deletedBy` int(11) NOT NULL,
  `dateOfDeletion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tempusers`
--

CREATE TABLE `tempusers` (
  `tempUserId` int(11) NOT NULL,
  `userId` int(11) NOT NULL,
  `firstName` varchar(50) NOT NULL,
  `lastName` varchar(50) NOT NULL,
  `dateOfBirth` date NOT NULL,
  `gender` enum('Male','Female','Other') NOT NULL,
  `username` varchar(50) NOT NULL,
  `telephone` varchar(15) NOT NULL,
  `email` varchar(100) NOT NULL,
  `role` enum('admin','appointment_verifier') NOT NULL,
  `Password` varchar(255) DEFAULT NULL,
  `resetKey` varchar(255) DEFAULT NULL,
  `passwordRecovery` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive','disabled') NOT NULL,
  `created_by` int(11) NOT NULL,
  `created_at` datetime NOT NULL,
  `deleted_by` int(11) NOT NULL,
  `deleted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `userId` int(11) NOT NULL,
  `firstName` varchar(50) NOT NULL,
  `lastName` varchar(50) NOT NULL,
  `dateOfBirth` date NOT NULL,
  `gender` enum('Male','Female','Other') NOT NULL,
  `username` varchar(50) NOT NULL,
  `telephone` varchar(15) NOT NULL,
  `email` varchar(100) NOT NULL,
  `role` enum('admin','appointment_verifier') NOT NULL,
  `Password` varchar(255) DEFAULT NULL,
  `resetKey` varchar(255) DEFAULT NULL,
  `passwordRecovery` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive','disabled') NOT NULL DEFAULT 'inactive',
  `created_by` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `restoredBy` int(11) DEFAULT NULL,
  `restoreDate` timestamp NULL DEFAULT NULL,
  `passwordRecoveryExpiry` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`userId`, `firstName`, `lastName`, `dateOfBirth`, `gender`, `username`, `telephone`, `email`, `role`, `Password`, `resetKey`, `passwordRecovery`, `status`, `created_by`, `created_at`, `restoredBy`, `restoreDate`, `passwordRecoveryExpiry`) VALUES
(1, 'Kevin', 'NDAYIZEYE', '2002-07-15', 'Male', 'admin', '0786591604', 'ndayizeyekevin6@gmail.com', 'admin', '$2y$10$K9qwSvi4sX8JBGopeIj25Ov.VANFTr.AqiDCLPKjlG1uRyQHPr.IG', NULL, NULL, 'active', 1, '2025-04-07 20:25:12', NULL, NULL, NULL),
(2, 'Moses', 'MANZI', '2000-08-03', 'Female', 'manzi', '0781633064', 'mayikissyou2twice@gmail.com', 'admin', '$2y$10$MLbuHlG2ltTwg1FaKtNrFu/zRO1ZW0hCS3XEadFQuJM7utm82LNmq', NULL, NULL, 'inactive', 1, '2025-04-07 20:48:16', 1, '2025-04-23 23:13:45', NULL),
(3, 'Kelly', 'MUGABO', '2002-03-06', 'Male', 'kelly', '0784901912', 'e-clinics@hotmail.com', 'appointment_verifier', '$2y$10$Vr3NaQhLw6WXplfcmjzQc.aCY8N.fCS5sYvOt1Gmo5Wxyzrr853py', '$2y$10$/e24sAMkMsNAYTH3CgKrhuasEszJ52OyduQUwlUurgfYPVvJUXvvW', NULL, 'active', 1, '2025-04-14 12:29:01', 1, '2025-04-24 14:16:30', NULL),
(4, 'Ornella', 'KAMIKAZI', '2002-09-03', 'Female', 'kamikazi', '0784290290', 'katameya250@gmail.com', 'appointment_verifier', '$2y$10$fVVmqsjTKl2vYOfupnPu4OKzVP0jJSbTRnLQ.Xfv3Nv8TgKYUFl8.', '$2y$10$6VVXWXrLsnPAlCiY.YijZOPCA1rV9593DWK8moZMZ68BUSpLkY3lu', NULL, 'active', 1, '2025-04-26 13:25:22', 1, '2025-04-29 23:52:35', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tblappointment`
--
ALTER TABLE `tblappointment`
  ADD PRIMARY KEY (`ID`),
  ADD UNIQUE KEY `AppointmentNumber` (`AppointmentNumber`),
  ADD KEY `Doctor` (`Doctor`);

--
-- Indexes for table `tbldoctor`
--
ALTER TABLE `tbldoctor`
  ADD PRIMARY KEY (`ID`),
  ADD UNIQUE KEY `Email` (`Email`),
  ADD UNIQUE KEY `Username` (`Username`),
  ADD UNIQUE KEY `resetKey` (`resetKey`),
  ADD KEY `SpecializationID` (`SpecializationID`),
  ADD KEY `createdBy` (`createdBy`);

--
-- Indexes for table `tblspecialization`
--
ALTER TABLE `tblspecialization`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `ID` (`ID`);

--
-- Indexes for table `tempdoctors`
--
ALTER TABLE `tempdoctors`
  ADD PRIMARY KEY (`tempDoctorId`),
  ADD KEY `deletedBy` (`deletedBy`);

--
-- Indexes for table `tempusers`
--
ALTER TABLE `tempusers`
  ADD PRIMARY KEY (`tempUserId`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `userId` (`userId`),
  ADD KEY `deleted_by` (`deleted_by`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`userId`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `created_by` (`created_by`),
  ADD KEY `userId` (`userId`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tblappointment`
--
ALTER TABLE `tblappointment`
  MODIFY `ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `tbldoctor`
--
ALTER TABLE `tbldoctor`
  MODIFY `ID` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tblspecialization`
--
ALTER TABLE `tblspecialization`
  MODIFY `ID` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `tempdoctors`
--
ALTER TABLE `tempdoctors`
  MODIFY `tempDoctorId` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tempusers`
--
ALTER TABLE `tempusers`
  MODIFY `tempUserId` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `userId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tblappointment`
--
ALTER TABLE `tblappointment`
  ADD CONSTRAINT `tblappointment_ibfk_1` FOREIGN KEY (`Doctor`) REFERENCES `tbldoctor` (`ID`);

--
-- Constraints for table `tbldoctor`
--
ALTER TABLE `tbldoctor`
  ADD CONSTRAINT `tbldoctor_ibfk_1` FOREIGN KEY (`SpecializationID`) REFERENCES `tblspecialization` (`ID`),
  ADD CONSTRAINT `tbldoctor_ibfk_2` FOREIGN KEY (`createdBy`) REFERENCES `users` (`userId`);

--
-- Constraints for table `tempdoctors`
--
ALTER TABLE `tempdoctors`
  ADD CONSTRAINT `tempdoctors_ibfk_1` FOREIGN KEY (`deletedBy`) REFERENCES `users` (`userId`);

--
-- Constraints for table `tempusers`
--
ALTER TABLE `tempusers`
  ADD CONSTRAINT `tempusers_ibfk_1` FOREIGN KEY (`deleted_by`) REFERENCES `users` (`userId`);

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `users` (`userId`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
