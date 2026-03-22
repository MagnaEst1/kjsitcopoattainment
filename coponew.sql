-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Mar 21, 2026 at 10:55 PM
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
-- Database: `coponew`
--
CREATE DATABASE IF NOT EXISTS `coponew` DEFAULT CHARACTER SET latin1 COLLATE latin1_swedish_ci;
USE `coponew`;

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

DROP TABLE IF EXISTS `departments`;
CREATE TABLE IF NOT EXISTS `departments` (
  `id` int(11) NOT NULL,
  `department_name` varchar(50) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `department_name` (`department_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `entries`
--

DROP TABLE IF EXISTS `entries`;
CREATE TABLE IF NOT EXISTS `entries` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `common_id` varchar(255) DEFAULT NULL,
  `department_id` int(11) DEFAULT NULL,
  `semester_id` int(11) DEFAULT NULL,
  `pattern` varchar(255) DEFAULT NULL,
  `username` varchar(255) DEFAULT NULL,
  `subject_id` int(11) DEFAULT NULL,
  `TT1` bit(1) DEFAULT NULL,
  `TT2` bit(1) DEFAULT NULL,
  `A1` bit(1) DEFAULT NULL,
  `A2` bit(1) DEFAULT NULL,
  `IA` bit(1) DEFAULT NULL,
  `ESE` bit(1) DEFAULT NULL,
  `CE` bit(1) DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `common_id` (`common_id`),
  KEY `department_name` (`department_id`),
  KEY `semester_id` (`semester_id`),
  KEY `fk_subject_id` (`subject_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `esepatterns`
--

DROP TABLE IF EXISTS `esepatterns`;
CREATE TABLE IF NOT EXISTS `esepatterns` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `qnumber` int(11) DEFAULT NULL,
  `subqnum` int(11) DEFAULT NULL,
  `labels` text DEFAULT NULL,
  `max_marks` int(11) DEFAULT NULL,
  `pattern_labels` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `experiments`
--

DROP TABLE IF EXISTS `experiments`;
CREATE TABLE IF NOT EXISTS `experiments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `common_id` int(11) DEFAULT NULL,
  `experiment_name` varchar(255) DEFAULT NULL,
  `lo_name` varchar(255) DEFAULT NULL,
  `level` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `common_id` (`common_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `patterns`
--

DROP TABLE IF EXISTS `patterns`;
CREATE TABLE IF NOT EXISTS `patterns` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `pattern_name` varchar(255) DEFAULT NULL,
  `num_questions` int(11) DEFAULT NULL,
  `labels` text DEFAULT NULL,
  `max_marks` varchar(255) DEFAULT NULL,
  `pattern_labels` varchar(255) DEFAULT NULL,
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
  `subject_id` int(11) DEFAULT NULL,
  `department_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `common_id` (`common_id`),
  KEY `fk_practicals_subjects` (`subject_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sat`
--

DROP TABLE IF EXISTS `sat`;
CREATE TABLE IF NOT EXISTS `sat` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `common_id` int(11) DEFAULT NULL,
  `experiment_name` varchar(255) DEFAULT NULL,
  `lo_name` varchar(255) DEFAULT NULL,
  `level` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `common_id` (`common_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `semesters`
--

DROP TABLE IF EXISTS `semesters`;
CREATE TABLE IF NOT EXISTS `semesters` (
  `semester_id` int(11) NOT NULL,
  `semester_name` varchar(50) NOT NULL,
  PRIMARY KEY (`semester_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `subjects`
--

DROP TABLE IF EXISTS `subjects`;
CREATE TABLE IF NOT EXISTS `subjects` (
  `subject_id` int(11) NOT NULL AUTO_INCREMENT,
  `subject_name` varchar(255) DEFAULT NULL,
  `semester_id` int(11) DEFAULT NULL,
  `department_id` int(11) DEFAULT NULL,
  `year` text DEFAULT NULL,
  PRIMARY KEY (`subject_id`),
  KEY `semester_id` (`semester_id`),
  KEY `department_id` (`department_id`),
  KEY `subject_name` (`subject_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Triggers `subjects`
--
DROP TRIGGER IF EXISTS `remove_newline_before_insert_subjects`;
DELIMITER $$
CREATE TRIGGER `remove_newline_before_insert_subjects` BEFORE INSERT ON `subjects` FOR EACH ROW BEGIN
    SET NEW.subject_name = REPLACE(NEW.subject_name, '\n', ' ');
END
$$
DELIMITER ;
DROP TRIGGER IF EXISTS `remove_newline_before_update_subjects`;
DELIMITER $$
CREATE TRIGGER `remove_newline_before_update_subjects` BEFORE UPDATE ON `subjects` FOR EACH ROW BEGIN
    SET NEW.subject_name = REPLACE(NEW.subject_name, '\n', ' ');
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `subjectspracticals`
--

DROP TABLE IF EXISTS `subjectspracticals`;
CREATE TABLE IF NOT EXISTS `subjectspracticals` (
  `subject_id` int(11) NOT NULL AUTO_INCREMENT,
  `subject_name` varchar(255) DEFAULT NULL,
  `semester_id` int(11) DEFAULT NULL,
  `department_id` int(11) DEFAULT NULL,
  `year` text DEFAULT NULL,
  PRIMARY KEY (`subject_id`),
  KEY `semester_id` (`semester_id`),
  KEY `department_id` (`department_id`),
  KEY `subject_name` (`subject_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Triggers `subjectspracticals`
--
DROP TRIGGER IF EXISTS `remove_newline_before_insert_subjects_practicals`;
DELIMITER $$
CREATE TRIGGER `remove_newline_before_insert_subjects_practicals` BEFORE INSERT ON `subjectspracticals` FOR EACH ROW BEGIN
    SET NEW.subject_name = REPLACE(NEW.subject_name, '\n', '');
END
$$
DELIMITER ;
DROP TRIGGER IF EXISTS `remove_newline_before_update_subjects_practicals`;
DELIMITER $$
CREATE TRIGGER `remove_newline_before_update_subjects_practicals` BEFORE UPDATE ON `subjectspracticals` FOR EACH ROW BEGIN
    SET NEW.subject_name = REPLACE(NEW.subject_name, '\n', ' ');
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `subjectssat`
--

DROP TABLE IF EXISTS `subjectssat`;
CREATE TABLE IF NOT EXISTS `subjectssat` (
  `subject_id` int(11) NOT NULL AUTO_INCREMENT,
  `subject_name` varchar(255) DEFAULT NULL,
  `semester_id` int(11) DEFAULT NULL,
  `department_id` int(11) DEFAULT NULL,
  `year` text DEFAULT NULL,
  PRIMARY KEY (`subject_id`),
  KEY `semester_id` (`semester_id`),
  KEY `department_id` (`department_id`),
  KEY `subject_name` (`subject_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Triggers `subjectssat`
--
DROP TRIGGER IF EXISTS `remove_newline_before_insert_subjects_sat`;
DELIMITER $$
CREATE TRIGGER `remove_newline_before_insert_subjects_sat` BEFORE INSERT ON `subjectssat` FOR EACH ROW BEGIN
    SET NEW.subject_name = REPLACE(NEW.subject_name, '\n', ' ');
END
$$
DELIMITER ;
DROP TRIGGER IF EXISTS `remove_newline_before_update_subjects_sat`;
DELIMITER $$
CREATE TRIGGER `remove_newline_before_update_subjects_sat` BEFORE UPDATE ON `subjectssat` FOR EACH ROW BEGIN
    SET NEW.subject_name = REPLACE(NEW.subject_name, '\n', ' ');
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` varchar(30) NOT NULL,
  `password` varchar(255) DEFAULT NULL,
  `name` varchar(100) DEFAULT NULL,
  `department_id` int(11) DEFAULT NULL,
  `role` varchar(20) NOT NULL DEFAULT 'user',
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_email` (`username`),
  KEY `fk_department_id` (`department_id`),
  KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_data`
--

DROP TABLE IF EXISTS `user_data`;
CREATE TABLE IF NOT EXISTS `user_data` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `common_id` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `department_name` varchar(255) NOT NULL,
  `avg_tt` float NOT NULL,
  `avg_ese` float NOT NULL,
  `average` float NOT NULL,
  `datetime` datetime DEFAULT current_timestamp(),
  `subject_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uc_common_id` (`common_id`),
  KEY `username` (`username`),
  KEY `department_name` (`department_name`),
  KEY `user_data_ibfk_4` (`subject_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `entries`
--
ALTER TABLE `entries`
  ADD CONSTRAINT `entries_ibfk_1` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`),
  ADD CONSTRAINT `entries_ibfk_3` FOREIGN KEY (`semester_id`) REFERENCES `semesters` (`semester_id`),
  ADD CONSTRAINT `fk_subject_id` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`subject_id`);

--
-- Constraints for table `practicals`
--
ALTER TABLE `practicals`
  ADD CONSTRAINT `fk_practicals_departments` FOREIGN KEY (`id`) REFERENCES `departments` (`id`),
  ADD CONSTRAINT `fk_practicals_subjects` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`subject_id`);

--
-- Constraints for table `subjects`
--
ALTER TABLE `subjects`
  ADD CONSTRAINT `subjects_ibfk_1` FOREIGN KEY (`semester_id`) REFERENCES `semesters` (`semester_id`),
  ADD CONSTRAINT `subjects_ibfk_2` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`);

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `fk_department_id` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`);

--
-- Constraints for table `user_data`
--
ALTER TABLE `user_data`
  ADD CONSTRAINT `user_data_ibfk_1` FOREIGN KEY (`username`) REFERENCES `users` (`username`),
  ADD CONSTRAINT `user_data_ibfk_3` FOREIGN KEY (`department_name`) REFERENCES `departments` (`department_name`),
  ADD CONSTRAINT `user_data_ibfk_4` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`subject_id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
