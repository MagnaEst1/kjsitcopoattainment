-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Mar 21, 2026 at 10:54 PM
-- Server version: 10.6.24-MariaDB-cll-lve
-- PHP Version: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `coposave_data`
--
CREATE DATABASE IF NOT EXISTS `coposave_data` DEFAULT CHARACTER SET latin1 COLLATE latin1_swedish_ci;
USE `coposave_data`;

-- --------------------------------------------------------

--
-- Table structure for table `attainment_data`
--

DROP TABLE IF EXISTS `attainment_data`;
CREATE TABLE IF NOT EXISTS `attainment_data` (
  `commonid` varchar(50) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `co` varchar(10) NOT NULL,
  `prevyr_attainment` varchar(50) DEFAULT NULL,
  `current_attainment` varchar(50) DEFAULT NULL,
  `reason` text DEFAULT NULL,
  PRIMARY KEY (`commonid`,`co`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `coattainment`
--

DROP TABLE IF EXISTS `coattainment`;
CREATE TABLE IF NOT EXISTS `coattainment` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `CO` varchar(50) NOT NULL,
  `username` varchar(255) DEFAULT NULL,
  `commonid` int(11) NOT NULL,
  `attainment` float DEFAULT NULL,
  PRIMARY KEY (`id`,`CO`,`commonid`),
  UNIQUE KEY `idx_unique_combination` (`CO`,`username`,`commonid`),
  UNIQUE KEY `idx_co_username_commonid` (`CO`,`username`,`commonid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `co_levels`
--

DROP TABLE IF EXISTS `co_levels`;
CREATE TABLE IF NOT EXISTS `co_levels` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `Common_ID` int(11) DEFAULT NULL,
  `CO` varchar(50) DEFAULT NULL,
  `TT1_Level` int(11) DEFAULT NULL,
  `TT2_Level` int(11) DEFAULT NULL,
  `Assignment` int(11) DEFAULT NULL,
  `IA` int(11) DEFAULT NULL,
  `Attained_Date` timestamp NULL DEFAULT current_timestamp(),
  `avg_row` decimal(10,2) DEFAULT NULL,
  `CE` float DEFAULT NULL,
  `ESE` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `co_levelsese`
--

DROP TABLE IF EXISTS `co_levelsese`;
CREATE TABLE IF NOT EXISTS `co_levelsese` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `Common_ID` int(11) DEFAULT NULL,
  `CO` varchar(50) DEFAULT NULL,
  `ESEQ1` int(11) DEFAULT NULL,
  `ESEQ2` int(11) DEFAULT NULL,
  `ESEQ3` int(11) DEFAULT NULL,
  `ESEQ4` int(11) DEFAULT NULL,
  `Attained_Date` timestamp NULL DEFAULT current_timestamp(),
  `avg_row` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  UNIQUE KEY `unique_common_id_co` (`Common_ID`,`CO`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `co_pso_data`
--

DROP TABLE IF EXISTS `co_pso_data`;
CREATE TABLE IF NOT EXISTS `co_pso_data` (
  `commonid` int(11) NOT NULL,
  `co` varchar(255) NOT NULL,
  `po1` int(11) DEFAULT NULL,
  `po2` int(11) DEFAULT NULL,
  `po3` int(11) DEFAULT NULL,
  `po4` int(11) DEFAULT NULL,
  `po5` int(11) DEFAULT NULL,
  `po6` int(11) DEFAULT NULL,
  `po7` int(11) DEFAULT NULL,
  `po8` int(11) DEFAULT NULL,
  `po9` int(11) DEFAULT NULL,
  `po10` int(11) DEFAULT NULL,
  `po11` int(11) DEFAULT NULL,
  `po12` int(11) DEFAULT NULL,
  `pso1` int(11) DEFAULT NULL,
  `pso2` int(11) DEFAULT NULL,
  `pso3` int(11) DEFAULT NULL,
  `sum` int(11) DEFAULT NULL,
  PRIMARY KEY (`commonid`,`co`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `experiments`
--

DROP TABLE IF EXISTS `experiments`;
CREATE TABLE IF NOT EXISTS `experiments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `common_id` int(11) DEFAULT NULL,
  `username` varchar(255) DEFAULT NULL,
  `experiment_id` int(11) DEFAULT NULL,
  `lo1` decimal(10,2) DEFAULT NULL,
  `lo2` decimal(10,2) DEFAULT NULL,
  `lo3` decimal(10,2) DEFAULT NULL,
  `lo4` decimal(10,2) DEFAULT NULL,
  `lo5` decimal(10,2) DEFAULT NULL,
  `lo6` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `indirect`
--

DROP TABLE IF EXISTS `indirect`;
CREATE TABLE IF NOT EXISTS `indirect` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `common_id` int(11) DEFAULT NULL,
  `CO` varchar(7) DEFAULT NULL,
  `levels` int(11) DEFAULT NULL,
  `subject_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `common_id` (`common_id`,`CO`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `inputstt1`
--

DROP TABLE IF EXISTS `inputstt1`;
CREATE TABLE IF NOT EXISTS `inputstt1` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `pattern` varchar(50) NOT NULL,
  `target_value_q1` float NOT NULL,
  `target_value_q2` float NOT NULL,
  `target_value_q3` float NOT NULL,
  `target_value_q4` int(11) DEFAULT NULL,
  `target_value_q5` int(11) DEFAULT NULL,
  `upper_range_q1` float NOT NULL,
  `lower_range_q1` float NOT NULL,
  `upper_range_q2` float NOT NULL,
  `lower_range_q2` float NOT NULL,
  `upper_range_q3` float NOT NULL,
  `lower_range_q3` float NOT NULL,
  `upper_range_q4` float DEFAULT NULL,
  `lower_range_q4` float DEFAULT NULL,
  `upper_range_q5` float DEFAULT NULL,
  `lower_range_q5` float DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `practicals`
--

DROP TABLE IF EXISTS `practicals`;
CREATE TABLE IF NOT EXISTS `practicals` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `common_id` int(11) DEFAULT NULL,
  `lo1` decimal(10,2) DEFAULT NULL,
  `lo2` decimal(10,2) DEFAULT NULL,
  `lo3` decimal(10,2) DEFAULT NULL,
  `lo4` decimal(10,2) DEFAULT NULL,
  `lo5` decimal(10,2) DEFAULT NULL,
  `lo6` decimal(10,2) DEFAULT NULL,
  `username` varchar(255) DEFAULT NULL,
  `E_LO1` decimal(10,2) DEFAULT NULL,
  `E_LO2` decimal(10,2) DEFAULT NULL,
  `E_LO3` decimal(10,2) DEFAULT NULL,
  `E_LO4` decimal(10,2) DEFAULT NULL,
  `E_LO5` decimal(10,2) DEFAULT NULL,
  `E_LO6` decimal(10,2) DEFAULT NULL,
  `avg_row` decimal(10,2) GENERATED ALWAYS AS ((`lo1` + `lo2` + `lo3` + `lo4` + `lo5` + `lo6`) / 6) VIRTUAL,
  `E_avg` decimal(10,2) GENERATED ALWAYS AS ((`E_LO1` + `E_LO2` + `E_LO3` + `E_LO4` + `E_LO5` + `E_LO6`) / 6) VIRTUAL,
  `department_id` int(11) DEFAULT NULL,
  `Avg_LO1` decimal(10,2) GENERATED ALWAYS AS (if(ifnull(`Assgn_LO`,0) = 0,`lo1` * 0.8 + `E_LO1` * 0.2,`lo1` * 0.6 + `Assgn_LO` * 0.2 + `E_LO1` * 0.2)) VIRTUAL,
  `Avg_LO2` decimal(10,2) GENERATED ALWAYS AS (if(ifnull(`Assgn_LO`,0) = 0,`lo2` * 0.8 + `E_LO2` * 0.2,`lo2` * 0.6 + `Assgn_LO` * 0.2 + `E_LO2` * 0.2)) VIRTUAL,
  `Avg_LO3` decimal(10,2) GENERATED ALWAYS AS (if(ifnull(`Assgn_LO`,0) = 0,`lo3` * 0.8 + `E_LO3` * 0.2,`lo3` * 0.6 + `Assgn_LO` * 0.2 + `E_LO3` * 0.2)) VIRTUAL,
  `Avg_LO4` decimal(10,2) GENERATED ALWAYS AS (if(ifnull(`Assgn_LO`,0) = 0,`lo4` * 0.8 + `E_LO4` * 0.2,`lo4` * 0.6 + `Assgn_LO` * 0.2 + `E_LO4` * 0.2)) VIRTUAL,
  `Avg_LO5` decimal(10,2) GENERATED ALWAYS AS (if(ifnull(`Assgn_LO`,0) = 0,`lo5` * 0.8 + `E_LO5` * 0.2,`lo5` * 0.6 + `Assgn_LO` * 0.2 + `E_LO5` * 0.2)) VIRTUAL,
  `Avg_LO6` decimal(10,2) GENERATED ALWAYS AS (if(ifnull(`Assgn_LO`,0) = 0,`lo6` * 0.8 + `E_LO6` * 0.2,`lo6` * 0.6 + `Assgn_LO` * 0.2 + `E_LO6` * 0.2)) VIRTUAL,
  `datetime` datetime DEFAULT current_timestamp(),
  `O_LO` int(11) DEFAULT NULL,
  `subject_id` int(11) DEFAULT NULL,
  `Assgn_LO` int(11) DEFAULT NULL,
  `T_avg` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `common_id` (`common_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sat`
--

DROP TABLE IF EXISTS `sat`;
CREATE TABLE IF NOT EXISTS `sat` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `common_id` int(11) DEFAULT NULL,
  `username` varchar(255) DEFAULT NULL,
  `experiment_id` int(11) DEFAULT NULL,
  `lo1` decimal(10,2) DEFAULT NULL,
  `lo2` decimal(10,2) DEFAULT NULL,
  `lo3` decimal(10,2) DEFAULT NULL,
  `lo4` decimal(10,2) DEFAULT NULL,
  `lo5` decimal(10,2) DEFAULT NULL,
  `lo6` decimal(10,2) DEFAULT NULL,
  `department_id` int(11) DEFAULT NULL,
  `datetime` datetime DEFAULT current_timestamp(),
  `subject_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `satw`
--

DROP TABLE IF EXISTS `satw`;
CREATE TABLE IF NOT EXISTS `satw` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `common_id` int(11) DEFAULT NULL,
  `username` varchar(255) DEFAULT NULL,
  `experiment_id` int(11) DEFAULT NULL,
  `lo1` decimal(10,2) DEFAULT NULL,
  `lo2` decimal(10,2) DEFAULT NULL,
  `lo3` decimal(10,2) DEFAULT NULL,
  `lo4` decimal(10,2) DEFAULT NULL,
  `lo5` decimal(10,2) DEFAULT NULL,
  `lo6` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `satwavg`
--

DROP TABLE IF EXISTS `satwavg`;
CREATE TABLE IF NOT EXISTS `satwavg` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `common_id` int(11) DEFAULT NULL,
  `lo1` decimal(10,2) DEFAULT NULL,
  `lo2` decimal(10,2) DEFAULT NULL,
  `lo3` decimal(10,2) DEFAULT NULL,
  `lo4` decimal(10,2) DEFAULT NULL,
  `lo5` decimal(10,2) DEFAULT NULL,
  `lo6` decimal(10,2) DEFAULT NULL,
  `username` varchar(255) DEFAULT NULL,
  `avg_row` decimal(10,2) GENERATED ALWAYS AS ((`lo1` + `lo2` + `lo3` + `lo4` + `lo5` + `lo6`) / 6) VIRTUAL,
  `subject_name` varchar(255) DEFAULT NULL,
  `department_id` int(11) DEFAULT NULL,
  `datetime` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `common_id` (`common_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tt1`
--

DROP TABLE IF EXISTS `tt1`;
CREATE TABLE IF NOT EXISTS `tt1` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `percentageQ1` float DEFAULT NULL,
  `percentageQ2` float DEFAULT NULL,
  `percentageQ3` float DEFAULT NULL,
  `percentageQ4` int(11) DEFAULT NULL,
  `percentageQ5` int(11) DEFAULT NULL,
  `levelQ1` int(11) DEFAULT NULL,
  `levelQ2` int(11) DEFAULT NULL,
  `levelQ3` int(11) DEFAULT NULL,
  `levelQ4` int(11) DEFAULT NULL,
  `levelQ5` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
