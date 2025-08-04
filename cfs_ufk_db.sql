-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 02, 2025 at 07:17 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `cfs_ufk_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `applicationform`
--

CREATE TABLE `applicationform` (
  `aplid` int(11) NOT NULL,
  `aplname` varchar(50) NOT NULL,
  `aplemail` varchar(100) NOT NULL,
  `aplcontact` bigint(20) NOT NULL,
  `aplcourse` varchar(50) NOT NULL,
  `aplbranch` varchar(100) NOT NULL,
  `apldate` varchar(50) NOT NULL,
  `aplstatus` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `applicationform`
--


-- --------------------------------------------------------

--
-- Table structure for table `brochuredownload`
--

CREATE TABLE `brochuredownload` (
  `broid` int(11) NOT NULL,
  `broname` varchar(50) NOT NULL,
  `brocontact` bigint(20) NOT NULL,
  `broemail` varchar(100) NOT NULL,
  `brodate` varchar(50) NOT NULL,
  `brocourse` varchar(50) NOT NULL,
  `brocareer` varchar(50) NOT NULL,
  `broothers` varchar(50) NOT NULL,
  `brostatus` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `brochuredownload`
--


-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

CREATE TABLE `contact` (
  `conid` int(11) NOT NULL,
  `conname` varchar(50) NOT NULL,
  `consubject` varchar(50) NOT NULL,
  `conemail` varchar(100) NOT NULL,
  `conmessage` text NOT NULL,
  `condate` varchar(50) NOT NULL,
  `constatus` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `contact`
--


--
-- Indexes for dumped tables
--

--
-- Indexes for table `applicationform`
--
ALTER TABLE `applicationform`
  ADD PRIMARY KEY (`aplid`);

--
-- Indexes for table `brochuredownload`
--
ALTER TABLE `brochuredownload`
  ADD PRIMARY KEY (`broid`);

--
-- Indexes for table `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`conid`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `applicationform`
--
ALTER TABLE `applicationform`
  MODIFY `aplid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `brochuredownload`
--
ALTER TABLE `brochuredownload`
  MODIFY `broid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `contact`
--
ALTER TABLE `contact`
  MODIFY `conid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
