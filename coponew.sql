-- MySQL dump 10.13  Distrib 8.0.38, for Win64 (x86_64)
--
-- Host: localhost    Database: coponew
-- ------------------------------------------------------
-- Server version	8.0.38

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `departments`
--

DROP TABLE IF EXISTS `departments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `departments` (
  `id` int NOT NULL,
  `department_name` varchar(50) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `department_name` (`department_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `departments`
--

LOCK TABLES `attainment_data` WRITE;
/*!40000 ALTER TABLE `attainment_data` DISABLE KEYS */;
INSERT INTO `attainment_data` VALUES ('507211','chaitanya.katkar@somaiya.edu','CO1','0','2.05','A'),('507211','chaitanya.katkar@somaiya.edu','CO2','0','2.16','B'),('507211','chaitanya.katkar@somaiya.edu','CO3','0','2.32','C'),('507211','chaitanya.katkar@somaiya.edu','CO4','0','2.45','D'),('507211','chaitanya.katkar@somaiya.edu','CO5','0','1.79','E'),('507211','chaitanya.katkar@somaiya.edu','CO6','0','2.12','A'),('523829','chaitanya.katkar@somaiya.edu','CO1','1','1.95','A'),('523829','chaitanya.katkar@somaiya.edu','CO2','1','1.95','B'),('523829','chaitanya.katkar@somaiya.edu','CO3','1','2.10','C'),('523829','chaitanya.katkar@somaiya.edu','CO4','1','2.66','D'),('523829','chaitanya.katkar@somaiya.edu','CO5','1','2.00','E'),('523829','chaitanya.katkar@somaiya.edu','CO6','1','2.34','A');
/*!40000 ALTER TABLE `attainment_data` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `entries`
--

DROP TABLE IF EXISTS `entries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `entries` (
  `id` int NOT NULL AUTO_INCREMENT,
  `common_id` varchar(255) DEFAULT NULL,
  `department_id` int DEFAULT NULL,
  `semester_id` int DEFAULT NULL,
  `pattern` varchar(255) DEFAULT NULL,
  `username` varchar(255) DEFAULT NULL,
  `subject_id` int DEFAULT NULL,
  `TT1` bit(1) DEFAULT NULL,
  `TT2` bit(1) DEFAULT NULL,
  `A1` bit(1) DEFAULT NULL,
  `A2` bit(1) DEFAULT NULL,
  `IA` bit(1) DEFAULT NULL,
  `ESE` bit(1) DEFAULT NULL,
  `CE` bit(1) DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `common_id` (`common_id`),
  KEY `department_name` (`department_id`),
  KEY `semester_id` (`semester_id`),
  KEY `fk_subject_id` (`subject_id`),
  CONSTRAINT `entries_ibfk_1` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`),
  CONSTRAINT `entries_ibfk_3` FOREIGN KEY (`semester_id`) REFERENCES `semesters` (`semester_id`),
  CONSTRAINT `fk_subject_id` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`subject_id`)
) ENGINE=InnoDB AUTO_INCREMENT=49 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `entries`
--

LOCK TABLES `entries` WRITE;
/*!40000 ALTER TABLE `entries` DISABLE KEYS */;
INSERT INTO `entries` VALUES (29,'155026',5,1,'','chaitanya.katkar@somaiya.edu',60,_binary '',NULL,NULL,NULL,NULL,NULL,_binary '','2024-08-04 14:36:34'),(30,'376206',5,2,'','chaitanya.katkar@somaiya.edu',65,_binary '',NULL,NULL,NULL,NULL,NULL,NULL,'2024-08-04 14:42:22'),(31,'52421',5,2,'','username@somaiya.edu',65,_binary '',_binary '',_binary '',_binary '',_binary '',_binary '',_binary '','2024-08-04 15:09:20'),(32,'436172',5,2,'','chaitanya.katkar@somaiya.edu',66,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2024-08-04 16:18:55'),(33,'712659',5,1,'','chaitanya.katkar@somaiya.edu',62,_binary '',NULL,NULL,NULL,NULL,NULL,NULL,'2024-08-05 07:58:10'),(34,'20226',5,2,'','chaitanya.katkar@somaiya.edu',65,_binary '',NULL,NULL,NULL,NULL,NULL,NULL,'2024-08-05 08:29:01'),(35,'782050',5,2,'','chaitanya.katkar@somaiya.edu',65,_binary '',NULL,NULL,NULL,NULL,NULL,NULL,'2024-08-05 17:53:18'),(36,'686249',5,1,'','chaitanya.katkar@somaiya.edu',60,_binary '',_binary '',_binary '',_binary '',_binary '',_binary '',_binary '','2024-08-06 10:41:23'),(37,'61680',5,2,'','chaitanya.katkar@somaiya.edu',65,_binary '',_binary '',_binary '',_binary '',_binary '',_binary '',_binary '','2024-08-06 10:46:15'),(38,'815408',5,1,'','chaitanya.katkar@somaiya.edu',60,_binary '',_binary '',_binary '',_binary '',_binary '',_binary '',_binary '','2024-08-06 10:57:16'),(39,'507211',5,2,'','chaitanya.katkar@somaiya.edu',65,_binary '',_binary '',_binary '',_binary '',_binary '',_binary '',_binary '','2024-08-06 11:05:07'),(40,'653400',5,2,'','',65,_binary '',NULL,NULL,NULL,NULL,NULL,NULL,'2024-08-06 12:14:49'),(41,'847353',5,1,'','username@somaiya.edu',60,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2024-08-11 07:22:15'),(42,'892136',5,2,'','username@somaiya.edu',65,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2024-08-11 07:26:49'),(43,'571965',5,2,'','username@somaiya.edu',65,_binary '',_binary '',NULL,_binary '',NULL,NULL,NULL,'2024-08-11 07:52:28'),(44,'847749',5,2,'','username@somaiya.edu',65,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2024-08-11 08:13:39'),(45,'963408',5,2,'','chaitanya.katkar@somaiya.edu',65,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2024-08-11 17:56:48'),(46,'859892',5,2,'','chaitanya.katkar@somaiya.edu',65,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2024-08-11 18:05:13'),(47,'588405',5,2,'','chaitanya.katkar@somaiya.edu',65,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2024-08-11 18:09:59'),(48,'54887',5,1,'','chaitanya.katkar@somaiya.edu',60,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2024-08-11 18:10:33');
/*!40000 ALTER TABLE `entries` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `experiments`
--

DROP TABLE IF EXISTS `experiments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `experiments` (
  `id` int NOT NULL AUTO_INCREMENT,
  `common_id` int DEFAULT NULL,
  `experiment_name` varchar(255) DEFAULT NULL,
  `lo_name` varchar(255) DEFAULT NULL,
  `level` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `common_id` (`common_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `experiments`
--

LOCK TABLES `experiments` WRITE;
/*!40000 ALTER TABLE `experiments` DISABLE KEYS */;
/*!40000 ALTER TABLE `experiments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `patterns`
--

DROP TABLE IF EXISTS `patterns`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `patterns` (
  `id` int NOT NULL AUTO_INCREMENT,
  `pattern_name` varchar(255) DEFAULT NULL,
  `num_questions` int DEFAULT NULL,
  `labels` text,
  `max_marks` varchar(255) DEFAULT NULL,
  `pattern_labels` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=33 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `patterns`
--

LOCK TABLES `patterns` WRITE;
/*!40000 ALTER TABLE `patterns` DISABLE KEYS */;
INSERT INTO `patterns` VALUES (1,'Pattern 3',8,'Q1a,Q1b,Q1c,Q2a,Q2b,Q2c,Q3a,Q3b','3,3,3,3,3,3,3,3','15 Marks NEP'),(2,'Pattern 1',3,'Q1,Q2,Q3','10,10,10','30 Marks'),(3,'Pattern 2',3,'Q1,Q2,Q3','5,5,5','15 Marks'),(4,'Pattern 4',8,'1a,1b,1c,2a,2b,2c,3a,3b','4,4,4,4,4,4,4,4','20 Marks NEP');
/*!40000 ALTER TABLE `patterns` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `practicals`
--

DROP TABLE IF EXISTS `practicals`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `practicals` (
  `id` int NOT NULL AUTO_INCREMENT,
  `common_id` int DEFAULT NULL,
  `lo1` decimal(10,2) DEFAULT NULL,
  `lo2` decimal(10,2) DEFAULT NULL,
  `lo3` decimal(10,2) DEFAULT NULL,
  `lo4` decimal(10,2) DEFAULT NULL,
  `lo5` decimal(10,2) DEFAULT NULL,
  `lo6` decimal(10,2) DEFAULT NULL,
  `username` varchar(255) DEFAULT NULL,
  `subject_id` int DEFAULT NULL,
  `department_id` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `common_id` (`common_id`),
  KEY `fk_practicals_subjects` (`subject_id`),
  CONSTRAINT `fk_practicals_departments` FOREIGN KEY (`id`) REFERENCES `departments` (`id`),
  CONSTRAINT `fk_practicals_subjects` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`subject_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `practicals`
--

LOCK TABLES `practicals` WRITE;
/*!40000 ALTER TABLE `practicals` DISABLE KEYS */;
/*!40000 ALTER TABLE `practicals` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sat`
--

DROP TABLE IF EXISTS `sat`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sat` (
  `id` int NOT NULL AUTO_INCREMENT,
  `common_id` int DEFAULT NULL,
  `experiment_name` varchar(255) DEFAULT NULL,
  `lo_name` varchar(255) DEFAULT NULL,
  `level` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `common_id` (`common_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sat`
--

LOCK TABLES `sat` WRITE;
/*!40000 ALTER TABLE `sat` DISABLE KEYS */;
/*!40000 ALTER TABLE `sat` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `semesters`
--

DROP TABLE IF EXISTS `semesters`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `semesters` (
  `semester_id` int NOT NULL,
  `semester_name` varchar(50) NOT NULL,
  PRIMARY KEY (`semester_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `semesters`
--

LOCK TABLES `semesters` WRITE;
/*!40000 ALTER TABLE `semesters` DISABLE KEYS */;
INSERT INTO `semesters` VALUES (1,'Semester 1'),(2,'Semester 2'),(3,'Semester 3'),(4,'Semester 4'),(5,'Semester 5'),(6,'Semester 6'),(7,'Semester 7'),(8,'Semester 8'),(9,'Semester 9'),(10,'Semester 10');
/*!40000 ALTER TABLE `semesters` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `subjects`
--

DROP TABLE IF EXISTS `subjects`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `subjects` (
  `subject_id` int NOT NULL AUTO_INCREMENT,
  `subject_name` varchar(50) NOT NULL,
  `semester_id` int DEFAULT NULL,
  `department_id` int DEFAULT NULL,
  PRIMARY KEY (`subject_id`),
  KEY `semester_id` (`semester_id`),
  KEY `department_id` (`department_id`),
  KEY `subject_name` (`subject_name`),
  CONSTRAINT `subjects_ibfk_1` FOREIGN KEY (`semester_id`) REFERENCES `semesters` (`semester_id`),
  CONSTRAINT `subjects_ibfk_2` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=71 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `subjects`
--

LOCK TABLES `subjects` WRITE;
/*!40000 ALTER TABLE `subjects` DISABLE KEYS */;
INSERT INTO `subjects` VALUES (20,'Applications of Mathematics in Engineering-I',3,1),(21,'Discrete Structures and Graph Theory',3,1),(22,'Data Structure',3,1),(23,'Digital Logic & Computer Architecture',3,1),(24,'Computer Graphics',3,1),(25,'Database Management Systems',3,1),(26,'Applications of Mathematics in Engineering-II',4,1),(27,'Analysis of Algorithm',4,1),(28,'Database Management System',4,1),(29,'Operating Systems',4,1),(30,'Microprocessor',4,1),(31,'Theory of Computer Science',5,1),(32,'Software Engineering',5,1),(33,'Computer Network',5,1),(34,'Data Warehousing and Mining',5,1),(35,'System Programming & Compiler Construction',6,1),(36,'Cryptography & System Security',6,1),(37,'Mobile Computing',6,1),(38,'Artificial Intelligence',6,1),(39,'Machine Learning',7,1),(40,'Big Data Analytics',7,1),(41,'Distributed Computing',8,1),(42,'Applications of Mathematics in Engineering-I',3,4),(43,'Digital Logic Design',3,4),(44,'Electronic Devices & Linear Integrated Circuits',3,4),(45,'Electronic Instrumentation and Control System',3,4),(46,'Electrical Network Theory',3,4),(47,'Applications of Mathematics in Engineering-II',4,4),(48,'Analog and Digital Communication Engineering',4,4),(49,'Microcontrollers',4,4),(50,'Signals and Systems',4,4),(51,'Digital VLSI Design',5,4),(52,'Discrete Time Signal Processing',5,4),(53,'Computer Communication Networks',5,4),(54,'Image Processing and Machine Vision',6,4),(55,'Electromagnetics and Antenna',6,4),(56,'Microwave Engineering',7,4),(57,'Mobile Communication Systems',7,4),(58,'Optical Communication Networks',8,4),(59,'Machine & Deep Learning',8,4),(60,'Engineering Mathematics I',1,5),(61,'Engineering Physics',1,5),(62,'Engineering Chemistry',1,5),(63,'Engineering Mechanics',1,5),(64,'Basics of Electrical Engineering',1,5),(65,'Engineering Mathematics II',2,5),(66,'Physics and Nanotechnology',2,5),(67,'Materials Chemistry',2,5),(68,'Engineering Graphics',2,5),(69,'Computer Programming',2,5);
/*!40000 ALTER TABLE `subjects` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_data`
--

DROP TABLE IF EXISTS `user_data`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_data` (
  `id` int NOT NULL AUTO_INCREMENT,
  `common_id` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `subject_name` varchar(255) NOT NULL,
  `department_name` varchar(255) NOT NULL,
  `avg_tt` float NOT NULL,
  `avg_ese` float NOT NULL,
  `average` float NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uc_common_id` (`common_id`),
  KEY `username` (`username`),
  KEY `subject_name` (`subject_name`),
  KEY `department_name` (`department_name`),
  CONSTRAINT `user_data_ibfk_1` FOREIGN KEY (`username`) REFERENCES `users` (`username`),
  CONSTRAINT `user_data_ibfk_2` FOREIGN KEY (`subject_name`) REFERENCES `subjects` (`subject_name`),
  CONSTRAINT `user_data_ibfk_3` FOREIGN KEY (`department_name`) REFERENCES `departments` (`department_name`)
) ENGINE=InnoDB AUTO_INCREMENT=55 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_data`
--

LOCK TABLES `user_data` WRITE;
/*!40000 ALTER TABLE `user_data` DISABLE KEYS */;
INSERT INTO `user_data` VALUES (50,'52421','username@somaiya.edu','Engineering Mathematics II','BSH',2.88833,1.88833,2.30966),(51,'686249','chaitanya.katkar@somaiya.edu','Engineering Mathematics I','BSH',2.68333,2.22167,2.17173),(52,'61680','chaitanya.katkar@somaiya.edu','Engineering Mathematics II','BSH',2.55667,2.22167,2.1312),(53,'815408','chaitanya.katkar@somaiya.edu','Engineering Mathematics I','BSH',1.44333,2.22167,1.77493),(54,'507211','chaitanya.katkar@somaiya.edu','Engineering Mathematics II','BSH',2.945,2.22167,2.25547);
/*!40000 ALTER TABLE `user_data` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `username` varchar(30) NOT NULL,
  `password` varchar(255) DEFAULT NULL,
  `name` varchar(100) DEFAULT NULL,
  `department_id` int DEFAULT NULL,
  `role` varchar(20) NOT NULL DEFAULT 'user',
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_email` (`username`),
  KEY `fk_department_id` (`department_id`),
  KEY `username` (`username`),
  CONSTRAINT `fk_department_id` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=58 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (39,'admin@somaiya.edu','$2y$10$PsXIyG7nAhFIG0.6eFv2juN29voAohzy7FUFyIV2Pme7VwQMTfbdy','Admin',NULL,'admin'),(40,'username@somaiya.edu','$2y$10$w8/arHGJXW89pk3B2Z9ptOLHz7vK0.v5fuFA/NRIJogPNuz0l2rFu','User',1,'user'),(41,'username1@somaiya.edu','$2y$10$HfhI1hZw9ICAX.zTQ1y/z.8sE.RRB.ApB8EMK7It6xfmrOozrqa.O','User1',1,'user'),(44,'adminnew@somaiya.edu','$2y$10$VTyYi8qOcr2AY910kN9ck.EV.c.sJpvF0qiotRrKTJM3NjW725oB2',NULL,NULL,'admin'),(50,'aarti.sahitya@somaiya.edu','$2y$10$2CAuMQfEa5a7r7VUXGLsoeOX29tC7vpVngs5U1aVI1FtCkyd0nXWK','Comp_Aarti',1,'user'),(55,'chaitanya.katkar@somaiya.edu',NULL,'Chaitanya',1,'user'),(56,'soham.kadam@somaiya.edu',NULL,'soham chiku sucks at valorant',2,'user'),(57,'nayan.dodia@somaiya.edu',NULL,'nayan ka chota hai muh mein le',3,'user');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2024-08-13  9:14:43
