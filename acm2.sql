-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 09, 2026 at 05:52 PM
-- Server version: 10.11.16-MariaDB
-- PHP Version: 8.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `acmjonathan`
--

-- --------------------------------------------------------

--
-- Table structure for table `member`
--

CREATE TABLE `member` (
  `MemberNo` int(11) NOT NULL,
  `FirstName` varchar(50) NOT NULL,
  `LastName` varchar(50) NOT NULL,
  `Deposit` decimal(10,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `member`
--

INSERT INTO `member` (`MemberNo`, `FirstName`, `LastName`, `Deposit`) VALUES
(8, 'Jonathan', 'Harmon', 25.00);

-- --------------------------------------------------------

--
-- Table structure for table `memberpw`
--

CREATE TABLE `memberpw` (
  `MemberNo` int(11) NOT NULL,
  `UserName` varchar(50) NOT NULL,
  `PassWord` varchar(255) NOT NULL,
  `eMail` varchar(120) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `memberpw`
--

INSERT INTO `memberpw` (`MemberNo`, `UserName`, `PassWord`, `eMail`) VALUES
(1, 'Ray', '248510136410798c784ba702df249756ad286be4', NULL),
(2, 'Selva', 'c60266a8adad2f8ee67d793b4fd3fd0ffd73cc61', NULL),
(3, 'Jackie', 'WorldatWar420', NULL),
(4, 'Kate', 'NativeAmericanworld22', NULL),
(5, 'Rafa', 'wornnsslkdklsdmflkmmdkfm', NULL),
(8, 'jmh105', '4f370dc980f589eb9f3bbcb3dd53ee147100f050', 'jmh105@uncp.edu');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `member`
--
ALTER TABLE `member`
  ADD PRIMARY KEY (`MemberNo`);

--
-- Indexes for table `memberpw`
--
ALTER TABLE `memberpw`
  ADD PRIMARY KEY (`MemberNo`),
  ADD UNIQUE KEY `unique_username` (`UserName`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `memberpw`
--
ALTER TABLE `memberpw`
  MODIFY `MemberNo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `member`
--
ALTER TABLE `member`
  ADD CONSTRAINT `fk_member_memberpw` FOREIGN KEY (`MemberNo`) REFERENCES `memberpw` (`MemberNo`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
