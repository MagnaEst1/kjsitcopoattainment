CREATE DATABASE  IF NOT EXISTS `ngs1` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `ngs1`;
-- MySQL dump 10.13  Distrib 8.0.38, for Win64 (x86_64)
--
-- Host: localhost    Database: ngs1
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `departments`
--

LOCK TABLES `departments` WRITE;
/*!40000 ALTER TABLE `departments` DISABLE KEYS */;
INSERT INTO `departments` VALUES (2,'AIDS'),(5,'BSH'),(1,'COMPS'),(4,'EXTC'),(3,'IT');
/*!40000 ALTER TABLE `departments` ENABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=36 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `entries`
--

LOCK TABLES `entries` WRITE;
/*!40000 ALTER TABLE `entries` DISABLE KEYS */;
INSERT INTO `entries` VALUES (29,'155026',5,1,'','chaitanya.katkar@somaiya.edu',60,_binary '',NULL,NULL,NULL,NULL,NULL,_binary '','2024-08-04 14:36:34'),(30,'376206',5,2,'','chaitanya.katkar@somaiya.edu',65,_binary '',NULL,NULL,NULL,NULL,NULL,NULL,'2024-08-04 14:42:22'),(31,'52421',5,2,'','username@somaiya.edu',65,_binary '',_binary '',_binary '',_binary '',_binary '',_binary '',_binary '','2024-08-04 15:09:20'),(32,'436172',5,2,'','chaitanya.katkar@somaiya.edu',66,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2024-08-04 16:18:55'),(33,'712659',5,1,'','chaitanya.katkar@somaiya.edu',62,_binary '',NULL,NULL,NULL,NULL,NULL,NULL,'2024-08-05 07:58:10'),(34,'20226',5,2,'','chaitanya.katkar@somaiya.edu',65,_binary '',NULL,NULL,NULL,NULL,NULL,NULL,'2024-08-05 08:29:01'),(35,'782050',5,2,'','chaitanya.katkar@somaiya.edu',65,_binary '',NULL,NULL,NULL,NULL,NULL,NULL,'2024-08-05 17:53:18');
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `experiments`
--

LOCK TABLES `experiments` WRITE;
/*!40000 ALTER TABLE `experiments` DISABLE KEYS */;
/*!40000 ALTER TABLE `experiments` ENABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `practicals`
--

LOCK TABLES `practicals` WRITE;
/*!40000 ALTER TABLE `practicals` DISABLE KEYS */;
/*!40000 ALTER TABLE `practicals` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `question_settings`
--

DROP TABLE IF EXISTS `question_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `question_settings` (
  `id` int NOT NULL AUTO_INCREMENT,
  `pattern_name` varchar(255) DEFAULT NULL,
  `num_questions` int DEFAULT NULL,
  `labels` text,
  `max_marks` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `question_settings`
--

LOCK TABLES `question_settings` WRITE;
/*!40000 ALTER TABLE `question_settings` DISABLE KEYS */;
INSERT INTO `question_settings` VALUES (1,'Pattern 3',8,'1a,1b,1c,2a,2b,2c,3a,3b','3,3,3,3,3,3,3,3'),(2,'Pattern 1',3,'1,2,3','10,10,10'),(3,'Pattern 2',3,'1,2,3','5,5,5');
/*!40000 ALTER TABLE `question_settings` ENABLE KEYS */;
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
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
) ENGINE=InnoDB AUTO_INCREMENT=70 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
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
) ENGINE=InnoDB AUTO_INCREMENT=51 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_data`
--

LOCK TABLES `user_data` WRITE;
/*!40000 ALTER TABLE `user_data` DISABLE KEYS */;
INSERT INTO `user_data` VALUES (50,'52421','username@somaiya.edu','Engineering Mathematics II','BSH',2.88833,1.88833,2.30966);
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
) ENGINE=InnoDB AUTO_INCREMENT=58 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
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

-- Dump completed on 2024-08-06  2:02:46
CREATE DATABASE  IF NOT EXISTS `save_data` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `save_data`;
-- MySQL dump 10.13  Distrib 8.0.38, for Win64 (x86_64)
--
-- Host: localhost    Database: save_data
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
-- Table structure for table `co_levels`
--

DROP TABLE IF EXISTS `co_levels`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `co_levels` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `Common_ID` int DEFAULT NULL,
  `CO` varchar(50) DEFAULT NULL,
  `TT1_Level` int DEFAULT NULL,
  `TT2_Level` int DEFAULT NULL,
  `Assignment` int DEFAULT NULL,
  `IA` int DEFAULT NULL,
  `Attained_Date` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `avg_row` decimal(10,2) DEFAULT NULL,
  `CE` float DEFAULT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=972 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `co_levels`
--

LOCK TABLES `co_levels` WRITE;
/*!40000 ALTER TABLE `co_levels` DISABLE KEYS */;
INSERT INTO `co_levels` VALUES (774,69938,'CO1',1,NULL,1,1,'2024-07-27 13:52:05',1.00,NULL),(775,69938,'CO2',1,NULL,2,1,'2024-07-27 13:52:05',1.33,NULL),(776,69938,'CO3',1,NULL,2,1,'2024-07-27 13:52:05',1.33,NULL),(777,69938,'CO4',NULL,1,2,1,'2024-07-27 13:52:20',1.33,NULL),(778,69938,'CO5',NULL,1,2,1,'2024-07-27 13:52:20',1.33,NULL),(779,69938,'CO6',NULL,1,2,1,'2024-07-27 13:52:20',1.33,NULL),(780,353581,'CO1',1,NULL,NULL,NULL,'2024-07-27 16:18:29',1.00,NULL),(781,353581,'CO2',1,NULL,NULL,NULL,'2024-07-27 16:18:29',1.00,NULL),(782,353581,'CO3',3,NULL,NULL,NULL,'2024-07-27 16:18:29',3.00,NULL),(783,694390,'CO1',1,NULL,NULL,NULL,'2024-07-27 16:49:09',1.00,NULL),(784,694390,'CO2',1,NULL,NULL,NULL,'2024-07-27 16:49:09',1.00,NULL),(785,694390,'CO3',1,NULL,NULL,NULL,'2024-07-27 16:49:09',1.00,NULL),(786,670374,'CO1',1,NULL,NULL,NULL,'2024-07-27 17:28:31',1.00,NULL),(787,670374,'CO2',1,NULL,NULL,NULL,'2024-07-27 17:28:31',1.00,NULL),(788,670374,'CO3',1,NULL,NULL,NULL,'2024-07-27 17:28:31',1.00,NULL),(789,40569,'CO1',1,NULL,NULL,NULL,'2024-07-27 17:28:56',1.00,NULL),(790,40569,'CO2',1,NULL,NULL,NULL,'2024-07-27 17:28:56',1.00,NULL),(791,40569,'CO3',1,NULL,NULL,NULL,'2024-07-27 17:28:56',1.00,NULL),(792,325291,'CO1',1,NULL,NULL,NULL,'2024-07-27 17:29:39',1.00,NULL),(793,325291,'CO2',1,NULL,NULL,NULL,'2024-07-27 17:29:39',1.00,NULL),(794,325291,'CO3',1,NULL,NULL,NULL,'2024-07-27 17:29:39',1.00,NULL),(795,608525,'CO1',1,NULL,NULL,NULL,'2024-07-27 17:32:17',1.00,NULL),(796,608525,'CO2',1,NULL,NULL,NULL,'2024-07-27 17:32:17',1.00,NULL),(797,608525,'CO3',1,NULL,NULL,NULL,'2024-07-27 17:32:17',1.00,NULL),(798,32856,'CO1',1,NULL,NULL,NULL,'2024-07-27 17:33:37',1.00,NULL),(799,32856,'CO2',1,NULL,NULL,NULL,'2024-07-27 17:33:37',1.00,NULL),(800,32856,'CO3',1,NULL,NULL,NULL,'2024-07-27 17:33:37',1.00,NULL),(801,993227,'CO1',2,NULL,NULL,NULL,'2024-07-27 18:05:36',2.00,NULL),(802,993227,'CO2',3,NULL,NULL,NULL,'2024-07-27 18:05:36',3.00,NULL),(803,993227,'CO3',1,NULL,NULL,NULL,'2024-07-27 18:05:36',1.00,NULL),(804,869745,'CO1',3,NULL,NULL,NULL,'2024-07-27 18:58:40',3.00,NULL),(805,869745,'CO2',3,NULL,NULL,NULL,'2024-07-27 18:58:40',3.00,NULL),(806,869745,'CO3',3,NULL,NULL,NULL,'2024-07-27 18:58:40',3.00,NULL),(807,36569,'CO1',3,NULL,1,1,'2024-07-27 19:42:09',1.67,NULL),(808,36569,'CO2',3,NULL,1,1,'2024-07-27 19:42:09',1.67,NULL),(809,36569,'CO3',3,NULL,1,1,'2024-07-27 19:42:09',1.67,NULL),(810,36569,'CO4',NULL,1,3,1,'2024-07-27 19:43:01',1.67,NULL),(811,36569,'CO5',NULL,1,3,1,'2024-07-27 19:43:01',1.67,NULL),(812,36569,'CO6',NULL,1,3,1,'2024-07-27 19:43:01',1.67,NULL),(813,226576,'CO1',1,NULL,NULL,NULL,'2024-07-27 19:46:12',1.00,NULL),(814,226576,'CO2',1,NULL,NULL,NULL,'2024-07-27 19:46:12',1.00,NULL),(815,226576,'CO3',1,NULL,NULL,NULL,'2024-07-27 19:46:12',1.00,NULL),(816,226576,'CO4',NULL,3,NULL,NULL,'2024-07-27 19:46:28',3.00,NULL),(817,226576,'CO5',NULL,3,NULL,NULL,'2024-07-27 19:46:28',3.00,NULL),(818,226576,'CO6',NULL,3,NULL,NULL,'2024-07-27 19:46:28',3.00,NULL),(819,92647,'CO1',1,NULL,1,1,'2024-07-27 19:47:06',1.00,NULL),(820,92647,'CO2',1,NULL,1,1,'2024-07-27 19:47:06',1.00,NULL),(821,92647,'CO3',1,NULL,1,1,'2024-07-27 19:47:06',1.00,NULL),(822,92647,'CO4',NULL,3,3,1,'2024-07-27 19:47:29',2.33,NULL),(823,92647,'CO5',NULL,3,3,1,'2024-07-27 19:47:29',2.33,NULL),(824,92647,'CO6',NULL,3,3,1,'2024-07-27 19:47:29',2.33,NULL),(825,464115,'CO1',1,NULL,3,1,'2024-07-27 20:46:13',1.67,NULL),(826,464115,'CO2',1,NULL,3,1,'2024-07-27 20:46:13',1.67,NULL),(827,464115,'CO3',1,NULL,3,1,'2024-07-27 20:46:13',1.67,NULL),(828,464115,'CO4',NULL,3,1,1,'2024-07-27 20:46:31',1.67,NULL),(829,464115,'CO5',NULL,3,1,1,'2024-07-27 20:46:31',1.67,NULL),(830,464115,'CO6',NULL,3,1,1,'2024-07-27 20:46:31',1.67,NULL),(831,538653,'CO1',3,NULL,NULL,NULL,'2024-07-28 14:49:47',3.00,NULL),(832,538653,'CO2',3,NULL,NULL,NULL,'2024-07-28 14:49:47',3.00,NULL),(833,538653,'CO3',3,NULL,NULL,NULL,'2024-07-28 14:49:47',3.00,NULL),(834,744434,'CO1',3,NULL,1,1,'2024-07-28 18:01:51',1.67,NULL),(835,744434,'CO2',3,NULL,1,1,'2024-07-28 18:01:51',1.67,NULL),(836,744434,'CO3',3,NULL,1,1,'2024-07-28 18:01:51',1.67,NULL),(837,744434,'CO4',NULL,3,3,1,'2024-07-28 18:03:44',2.33,NULL),(838,744434,'CO5',NULL,3,3,1,'2024-07-28 18:03:44',2.33,NULL),(839,744434,'CO6',NULL,3,3,1,'2024-07-28 18:03:44',2.33,NULL),(840,918674,'CO1',3,3,3,NULL,'2024-07-28 18:28:39',3.00,NULL),(841,918674,'CO2',3,NULL,3,NULL,'2024-07-28 18:28:39',3.00,NULL),(842,918674,'CO3',3,NULL,3,NULL,'2024-07-28 18:28:39',3.00,NULL),(843,918674,'CO4',NULL,3,1,NULL,'2024-07-28 18:29:22',2.00,NULL),(844,918674,'CO5',NULL,3,1,NULL,'2024-07-28 18:29:22',2.00,NULL),(845,918674,'CO6',NULL,3,1,NULL,'2024-07-28 18:29:22',2.00,NULL),(846,583520,'CO1',2,NULL,1,NULL,'2024-07-28 19:18:36',1.50,NULL),(847,583520,'CO2',1,NULL,1,NULL,'2024-07-28 19:18:36',1.00,NULL),(848,583520,'CO3',1,NULL,1,NULL,'2024-07-28 19:18:36',1.00,NULL),(849,583520,'CO4',NULL,2,1,NULL,'2024-07-28 19:18:56',1.50,NULL),(850,583520,'CO5',NULL,1,1,NULL,'2024-07-28 19:18:56',1.00,NULL),(851,583520,'CO6',NULL,1,1,NULL,'2024-07-28 19:18:56',1.00,NULL),(852,712408,'CO1',3,NULL,3,3,'2024-07-28 19:20:33',3.00,NULL),(853,712408,'CO2',3,NULL,3,3,'2024-07-28 19:20:33',3.00,NULL),(854,712408,'CO3',3,NULL,3,3,'2024-07-28 19:20:33',3.00,NULL),(855,712408,'CO4',NULL,3,3,3,'2024-07-28 19:20:49',3.00,NULL),(856,712408,'CO5',NULL,3,3,3,'2024-07-28 19:20:49',3.00,NULL),(857,712408,'CO6',NULL,3,3,3,'2024-07-28 19:20:49',3.00,NULL),(858,463854,'CO1',1,NULL,3,1,'2024-07-29 05:25:35',1.67,NULL),(859,463854,'CO2',1,NULL,3,1,'2024-07-29 05:25:35',1.67,NULL),(860,463854,'CO3',1,NULL,3,1,'2024-07-29 05:25:35',1.67,NULL),(861,194340,'CO1',1,NULL,NULL,NULL,'2024-07-29 05:32:02',1.00,NULL),(862,194340,'CO2',1,NULL,NULL,NULL,'2024-07-29 05:32:02',1.00,NULL),(863,194340,'CO3',1,NULL,NULL,NULL,'2024-07-29 05:32:02',1.00,NULL),(864,526611,'CO1',3,3,1,NULL,'2024-07-29 08:14:33',2.33,NULL),(865,526611,'CO2',3,NULL,1,NULL,'2024-07-29 08:14:33',2.00,NULL),(866,526611,'CO3',3,NULL,1,NULL,'2024-07-29 08:14:33',2.00,NULL),(867,526611,'CO4',NULL,3,1,NULL,'2024-07-29 08:22:38',2.00,NULL),(868,526611,'CO5',NULL,3,1,NULL,'2024-07-29 08:22:38',2.00,NULL),(869,526611,'CO6',NULL,3,1,NULL,'2024-07-29 08:22:38',2.00,NULL),(870,537730,'CO1',1,NULL,NULL,NULL,'2024-07-29 12:31:27',1.00,NULL),(871,537730,'CO2',1,NULL,NULL,NULL,'2024-07-29 12:31:27',1.00,NULL),(872,537730,'CO3',1,NULL,NULL,NULL,'2024-07-29 12:31:27',1.00,NULL),(873,468201,'CO1',1,NULL,NULL,NULL,'2024-07-29 12:49:24',1.00,NULL),(874,468201,'CO2',1,NULL,NULL,NULL,'2024-07-29 12:49:24',1.00,NULL),(875,468201,'CO3',1,NULL,NULL,NULL,'2024-07-29 12:49:24',1.00,NULL),(876,636230,'CO1',1,NULL,NULL,NULL,'2024-07-29 12:55:03',1.00,NULL),(877,636230,'CO2',1,NULL,NULL,NULL,'2024-07-29 12:55:03',1.00,NULL),(878,636230,'CO3',1,NULL,NULL,NULL,'2024-07-29 12:55:03',1.00,NULL),(879,10,'CO1',2,NULL,NULL,NULL,'2024-07-29 13:19:56',2.00,NULL),(880,10,'CO2',1,NULL,NULL,NULL,'2024-07-29 13:19:56',1.00,NULL),(881,10,'CO3',1,NULL,NULL,NULL,'2024-07-29 13:19:56',1.00,NULL),(882,592325,'CO1',1,NULL,NULL,NULL,'2024-07-29 18:02:10',1.00,NULL),(883,592325,'CO2',1,NULL,NULL,NULL,'2024-07-29 18:02:10',1.00,NULL),(884,592325,'CO3',1,NULL,NULL,NULL,'2024-07-29 18:02:10',1.00,NULL),(885,406715,'CO4',NULL,1,1,1,'2024-07-29 20:27:57',1.00,NULL),(886,406715,'CO5',NULL,1,1,1,'2024-07-29 20:27:57',1.00,NULL),(887,406715,'CO6',NULL,1,1,1,'2024-07-29 20:27:57',1.00,NULL),(888,406715,'CO1',1,NULL,1,1,'2024-07-29 20:39:29',1.00,NULL),(889,406715,'CO2',1,NULL,1,1,'2024-07-29 20:39:29',1.00,NULL),(890,406715,'CO3',1,NULL,1,1,'2024-07-29 20:39:29',1.00,NULL),(891,468962,'CO1',2,NULL,NULL,NULL,'2024-07-30 07:32:30',2.00,NULL),(892,468962,'CO2',1,NULL,NULL,NULL,'2024-07-30 07:32:30',1.00,NULL),(893,468962,'CO3',1,NULL,NULL,NULL,'2024-07-30 07:32:30',1.00,NULL),(894,775280,'CO1',2,NULL,3,2,'2024-07-30 08:35:39',2.33,NULL),(895,775280,'CO2',1,NULL,2,2,'2024-07-30 08:35:39',1.67,NULL),(896,775280,'CO3',1,NULL,2,2,'2024-07-30 08:35:39',1.67,NULL),(897,489891,'CO1',2,NULL,3,3,'2024-07-30 11:31:16',2.67,NULL),(898,489891,'CO2',1,NULL,3,3,'2024-07-30 11:31:16',2.33,NULL),(899,489891,'CO3',1,NULL,3,3,'2024-07-30 11:31:16',2.33,NULL),(900,489891,'CO4',NULL,2,3,3,'2024-07-30 15:56:35',2.67,NULL),(901,489891,'CO5',NULL,1,3,3,'2024-07-30 15:56:35',2.33,NULL),(902,489891,'CO6',NULL,1,3,3,'2024-07-30 15:56:35',2.33,NULL),(903,463854,'CO4',NULL,2,3,NULL,'2024-07-30 16:48:01',2.50,NULL),(904,463854,'CO5',NULL,1,3,NULL,'2024-07-30 16:48:01',2.00,NULL),(905,463854,'CO6',NULL,1,3,NULL,'2024-07-30 16:48:01',2.00,NULL),(906,309569,'CO1',2,NULL,3,3,'2024-07-30 18:25:56',2.67,1.2),(907,309569,'CO2',1,NULL,3,3,'2024-07-30 18:25:56',2.33,1.2),(908,309569,'CO3',1,NULL,3,3,'2024-07-30 18:25:56',2.33,1.2),(909,309569,'CO4',NULL,2,3,3,'2024-07-30 18:27:18',2.67,1.3),(910,309569,'CO5',NULL,1,3,3,'2024-07-30 18:27:18',2.33,1.2),(911,309569,'CO6',NULL,1,3,3,'2024-07-30 18:27:18',2.33,1.3),(912,454988,'CO1',2,NULL,3,1,'2024-07-30 19:32:04',2.00,1.2),(913,454988,'CO2',1,NULL,3,1,'2024-07-30 19:32:04',1.67,1.2),(914,454988,'CO3',1,NULL,3,1,'2024-07-30 19:32:04',1.67,1.2),(915,454988,'CO4',NULL,2,1,1,'2024-07-30 19:32:16',1.33,1.3),(916,454988,'CO5',NULL,1,1,1,'2024-07-30 19:32:16',1.00,1.2),(917,454988,'CO6',NULL,1,1,1,'2024-07-30 19:32:16',1.00,1.3),(918,619551,'CO1',2,NULL,2,3,'2024-07-31 10:11:35',2.33,2.38356),(919,619551,'CO2',2,NULL,2,3,'2024-07-31 10:11:35',2.33,2.35616),(920,619551,'CO3',3,NULL,2,3,'2024-07-31 10:11:35',2.67,2.41096),(921,619551,'CO4',NULL,3,3,3,'2024-07-31 10:30:49',3.00,2.38356),(922,619551,'CO5',NULL,2,3,3,'2024-07-31 10:30:49',2.67,2.45205),(923,619551,'CO6',NULL,3,3,3,'2024-07-31 10:30:49',3.00,2.38356),(924,838340,'CO1',3,NULL,NULL,NULL,'2024-07-31 10:43:29',3.00,NULL),(925,838340,'CO2',3,NULL,NULL,NULL,'2024-07-31 10:43:29',3.00,NULL),(926,838340,'CO3',3,NULL,NULL,NULL,'2024-07-31 10:43:29',3.00,NULL),(927,573105,'CO1',2,NULL,3,3,'2024-08-01 08:38:10',2.67,2.38356),(928,573105,'CO2',3,NULL,3,3,'2024-08-01 08:38:10',3.00,2.35616),(929,573105,'CO3',3,NULL,3,3,'2024-08-01 08:38:10',3.00,2.41096),(930,573105,'CO4',NULL,2,3,3,'2024-08-01 08:41:01',2.67,2.38356),(931,573105,'CO5',NULL,1,3,3,'2024-08-01 08:41:01',2.33,2.45205),(932,573105,'CO6',NULL,3,3,3,'2024-08-01 08:41:01',3.00,2.38356),(933,678812,'CO1',2,NULL,3,1,'2024-08-01 19:25:39',2.00,1.2),(934,678812,'CO2',1,NULL,3,1,'2024-08-01 19:25:39',1.67,1.2),(935,678812,'CO3',1,NULL,3,1,'2024-08-01 19:25:39',1.67,1.2),(936,678812,'CO4',NULL,2,1,1,'2024-08-01 19:26:12',1.33,1.3),(937,678812,'CO5',NULL,1,1,1,'2024-08-01 19:26:12',1.00,1.2),(938,678812,'CO6',NULL,1,1,1,'2024-08-01 19:26:12',1.00,1.3),(939,155026,'CO1',2,NULL,NULL,NULL,'2024-08-04 14:28:28',2.00,1.2),(940,155026,'CO2',1,NULL,NULL,NULL,'2024-08-04 14:28:28',1.00,1.2),(941,155026,'CO3',1,NULL,NULL,NULL,'2024-08-04 14:28:28',1.00,1.2),(942,155026,'CO4',NULL,NULL,NULL,NULL,'2024-08-04 14:36:35',NULL,1.3),(943,155026,'CO5',NULL,NULL,NULL,NULL,'2024-08-04 14:36:35',NULL,1.2),(944,155026,'CO6',NULL,NULL,NULL,NULL,'2024-08-04 14:36:35',NULL,1.3),(945,376206,'CO1',3,NULL,NULL,NULL,'2024-08-04 14:42:22',3.00,NULL),(946,376206,'CO2',3,NULL,NULL,NULL,'2024-08-04 14:42:22',3.00,NULL),(947,376206,'CO3',3,NULL,NULL,NULL,'2024-08-04 14:42:22',3.00,NULL),(948,52421,'CO1',3,3,3,3,'2024-08-04 15:06:25',3.00,2.38356),(949,52421,'CO2',3,NULL,3,3,'2024-08-04 15:06:25',3.00,2.35616),(950,52421,'CO3',3,NULL,3,3,'2024-08-04 15:06:25',3.00,2.41096),(951,52421,'CO4',NULL,3,3,3,'2024-08-04 15:06:35',3.00,2.38356),(952,52421,'CO5',NULL,1,3,3,'2024-08-04 15:06:35',2.33,2.45205),(953,52421,'CO6',NULL,3,3,3,'2024-08-04 15:06:35',3.00,2.38356),(954,712659,'CO1',3,NULL,NULL,NULL,'2024-08-05 07:58:10',NULL,NULL),(955,712659,'CO2',3,NULL,NULL,NULL,'2024-08-05 07:58:10',NULL,NULL),(956,712659,'CO3',3,NULL,NULL,NULL,'2024-08-05 07:58:10',NULL,NULL),(957,20226,'CO1',2,NULL,NULL,NULL,'2024-08-05 08:29:03',NULL,NULL),(958,20226,'CO2',2,NULL,NULL,NULL,'2024-08-05 08:29:03',NULL,NULL),(959,20226,'CO3',3,NULL,NULL,NULL,'2024-08-05 08:29:03',NULL,NULL),(960,782050,'CO1',2,NULL,NULL,NULL,'2024-08-05 17:53:19',NULL,NULL),(961,782050,'CO2',1,NULL,NULL,NULL,'2024-08-05 17:53:32',NULL,NULL),(962,782050,'CO3',1,NULL,NULL,NULL,'2024-08-05 17:53:32',NULL,NULL),(963,782050,'CO4',2,NULL,NULL,NULL,'2024-08-05 17:53:32',NULL,NULL),(964,782050,'CO5',1,NULL,NULL,NULL,'2024-08-05 17:59:03',NULL,NULL),(965,782050,'CO6',2,NULL,NULL,NULL,'2024-08-05 18:00:52',NULL,NULL),(966,571440,'CO1',3,NULL,NULL,NULL,'2024-08-05 19:29:29',NULL,NULL),(967,571440,'',3,NULL,NULL,NULL,'2024-08-05 19:29:37',NULL,NULL),(968,571440,'CO2',3,NULL,NULL,NULL,'2024-08-05 19:30:08',NULL,NULL),(969,571440,'CO3',3,NULL,NULL,NULL,'2024-08-05 19:30:08',NULL,NULL),(970,571440,'CO5',1,NULL,NULL,NULL,'2024-08-05 19:38:13',NULL,NULL),(971,571440,'CO6',1,NULL,NULL,NULL,'2024-08-05 19:38:16',NULL,NULL);
/*!40000 ALTER TABLE `co_levels` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `co_levelsese`
--

DROP TABLE IF EXISTS `co_levelsese`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `co_levelsese` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `Common_ID` int DEFAULT NULL,
  `CO` varchar(50) DEFAULT NULL,
  `ESEQ1` int DEFAULT NULL,
  `ESEQ2` int DEFAULT NULL,
  `ESEQ3` int DEFAULT NULL,
  `ESEQ4` int DEFAULT NULL,
  `Attained_Date` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `avg_row` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  UNIQUE KEY `unique_common_id_co` (`Common_ID`,`CO`)
) ENGINE=InnoDB AUTO_INCREMENT=440 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `co_levelsese`
--

LOCK TABLES `co_levelsese` WRITE;
/*!40000 ALTER TABLE `co_levelsese` DISABLE KEYS */;
INSERT INTO `co_levelsese` VALUES (379,112,'CO1',2,NULL,NULL,NULL,'2024-07-30 09:39:41',2.00),(380,112,'CO2',2,NULL,NULL,NULL,'2024-07-30 09:39:41',2.00),(381,112,'CO3',3,NULL,NULL,NULL,'2024-07-30 09:39:41',3.00),(382,112,'CO4',2,NULL,NULL,NULL,'2024-07-30 09:39:41',2.00),(383,112,'CO5',1,NULL,NULL,NULL,'2024-07-30 09:39:41',1.00),(384,112,'CO6',2,NULL,NULL,NULL,'2024-07-30 09:39:41',2.00),(391,489891,'CO1',2,2,1,NULL,'2024-07-30 13:23:00',1.67),(392,489891,'CO2',2,1,2,NULL,'2024-07-30 13:23:00',1.67),(393,489891,'CO3',3,1,2,NULL,'2024-07-30 13:23:00',2.00),(394,489891,'CO4',2,1,NULL,1,'2024-07-30 13:23:00',1.33),(395,489891,'CO5',1,1,NULL,2,'2024-07-30 13:23:00',1.33),(396,489891,'CO6',2,1,NULL,2,'2024-07-30 13:23:00',1.67),(398,463854,'CO1',2,2,1,NULL,'2024-07-30 16:48:42',1.67),(399,463854,'CO2',2,1,2,NULL,'2024-07-30 16:48:42',1.67),(400,463854,'CO3',3,1,2,NULL,'2024-07-30 16:48:42',2.00),(401,463854,'CO4',2,1,NULL,1,'2024-07-30 16:48:42',1.33),(402,463854,'CO5',1,1,NULL,2,'2024-07-30 16:48:42',1.33),(403,463854,'CO6',2,1,NULL,2,'2024-07-30 16:48:42',1.67),(404,309569,'CO1',2,2,1,NULL,'2024-07-30 18:34:09',1.67),(405,309569,'CO2',2,1,2,NULL,'2024-07-30 18:34:09',1.67),(406,309569,'CO3',3,1,2,NULL,'2024-07-30 18:34:09',2.00),(407,309569,'CO4',2,1,NULL,1,'2024-07-30 18:34:09',1.33),(408,309569,'CO5',1,1,NULL,2,'2024-07-30 18:34:09',1.33),(409,309569,'CO6',2,1,NULL,2,'2024-07-30 18:34:09',1.67),(410,454988,'CO1',2,2,1,NULL,'2024-07-30 19:33:59',1.67),(411,454988,'CO2',2,1,2,NULL,'2024-07-30 19:33:59',1.67),(412,454988,'CO3',3,1,2,NULL,'2024-07-30 19:33:59',2.00),(413,454988,'CO4',2,1,NULL,1,'2024-07-30 19:33:59',1.33),(414,454988,'CO5',1,1,NULL,2,'2024-07-30 19:33:59',1.33),(415,454988,'CO6',2,1,NULL,2,'2024-07-30 19:33:59',1.67),(416,619551,'CO1',2,1,3,NULL,'2024-07-31 10:39:08',2.00),(417,619551,'CO2',2,1,1,NULL,'2024-07-31 10:39:08',1.33),(418,619551,'CO3',3,1,3,NULL,'2024-07-31 10:39:08',2.33),(419,619551,'CO4',3,2,NULL,3,'2024-07-31 10:39:08',2.67),(420,619551,'CO5',1,1,NULL,3,'2024-07-31 10:39:08',1.67),(421,619551,'CO6',3,1,NULL,1,'2024-07-31 10:39:08',1.67),(422,573105,'CO1',3,1,2,NULL,'2024-08-01 08:43:47',2.00),(423,573105,'CO2',2,2,1,NULL,'2024-08-01 08:43:47',1.67),(424,573105,'CO3',2,1,3,NULL,'2024-08-01 08:43:47',2.00),(425,573105,'CO4',2,2,NULL,3,'2024-08-01 08:43:47',2.33),(426,573105,'CO5',2,1,NULL,2,'2024-08-01 08:43:47',1.67),(427,573105,'CO6',1,2,NULL,1,'2024-08-01 08:43:47',1.33),(428,678812,'CO1',2,1,3,NULL,'2024-08-01 19:24:07',2.00),(429,678812,'CO2',2,3,1,NULL,'2024-08-01 19:24:07',2.00),(430,678812,'CO3',3,1,3,NULL,'2024-08-01 19:24:07',2.33),(431,678812,'CO4',3,3,NULL,3,'2024-08-01 19:24:07',3.00),(432,678812,'CO5',1,1,NULL,3,'2024-08-01 19:24:07',1.67),(433,678812,'CO6',3,3,NULL,1,'2024-08-01 19:24:07',2.33),(434,52421,'CO1',3,1,2,NULL,'2024-08-04 15:07:46',2.00),(435,52421,'CO2',2,3,1,NULL,'2024-08-04 15:07:46',2.00),(436,52421,'CO3',2,1,3,NULL,'2024-08-04 15:07:46',2.00),(437,52421,'CO4',2,3,NULL,2,'2024-08-04 15:07:46',2.33),(438,52421,'CO5',2,1,NULL,1,'2024-08-04 15:07:46',1.33),(439,52421,'CO6',1,3,NULL,1,'2024-08-04 15:07:46',1.67);
/*!40000 ALTER TABLE `co_levelsese` ENABLE KEYS */;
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
  `username` varchar(255) DEFAULT NULL,
  `experiment_id` int DEFAULT NULL,
  `lo1` decimal(10,2) DEFAULT NULL,
  `lo2` decimal(10,2) DEFAULT NULL,
  `lo3` decimal(10,2) DEFAULT NULL,
  `lo4` decimal(10,2) DEFAULT NULL,
  `lo5` decimal(10,2) DEFAULT NULL,
  `lo6` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=212 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `experiments`
--

LOCK TABLES `experiments` WRITE;
/*!40000 ALTER TABLE `experiments` DISABLE KEYS */;
INSERT INTO `experiments` VALUES (85,338503,'username@somaiya.edu',1,3.00,NULL,NULL,3.00,3.00,3.00),(86,338503,'username@somaiya.edu',2,NULL,1.00,NULL,1.00,1.00,1.00),(87,338503,'username@somaiya.edu',3,3.00,NULL,3.00,NULL,NULL,3.00),(88,338503,'username@somaiya.edu',4,3.00,NULL,NULL,3.00,3.00,3.00),(89,338503,'username@somaiya.edu',5,1.00,NULL,NULL,1.00,1.00,1.00),(90,338503,'username@somaiya.edu',6,1.00,NULL,NULL,1.00,1.00,1.00),(91,338503,'username@somaiya.edu',7,3.00,NULL,NULL,3.00,3.00,3.00),(92,338503,'username@somaiya.edu',8,3.00,NULL,NULL,3.00,3.00,3.00),(93,338503,'username@somaiya.edu',9,3.00,NULL,NULL,3.00,3.00,3.00),(94,338503,'username@somaiya.edu',10,3.00,NULL,NULL,3.00,3.00,3.00),(95,338503,'username@somaiya.edu',11,3.00,NULL,NULL,3.00,3.00,3.00),(96,338503,'username@somaiya.edu',12,1.00,NULL,NULL,1.00,1.00,1.00),(97,338503,'username@somaiya.edu',13,3.00,NULL,NULL,3.00,3.00,3.00),(98,338503,'username@somaiya.edu',14,3.00,NULL,NULL,3.00,3.00,3.00),(99,244313,'username@somaiya.edu',1,3.00,NULL,NULL,3.00,3.00,3.00),(100,244313,'username@somaiya.edu',2,NULL,1.00,NULL,1.00,1.00,1.00),(101,244313,'username@somaiya.edu',3,3.00,NULL,3.00,NULL,NULL,3.00),(102,244313,'username@somaiya.edu',4,3.00,NULL,NULL,3.00,3.00,3.00),(103,244313,'username@somaiya.edu',5,1.00,NULL,NULL,1.00,1.00,1.00),(104,244313,'username@somaiya.edu',6,1.00,NULL,NULL,1.00,1.00,1.00),(105,244313,'username@somaiya.edu',7,3.00,NULL,NULL,3.00,3.00,3.00),(106,244313,'username@somaiya.edu',8,3.00,NULL,NULL,3.00,3.00,3.00),(107,244313,'username@somaiya.edu',9,3.00,NULL,NULL,3.00,3.00,3.00),(108,244313,'username@somaiya.edu',10,3.00,NULL,NULL,3.00,3.00,3.00),(109,244313,'username@somaiya.edu',11,3.00,NULL,NULL,3.00,3.00,3.00),(110,244313,'username@somaiya.edu',12,1.00,NULL,NULL,1.00,1.00,1.00),(111,244313,'username@somaiya.edu',13,3.00,NULL,NULL,3.00,3.00,3.00),(112,244313,'username@somaiya.edu',14,3.00,NULL,NULL,3.00,3.00,3.00),(113,779499,'chaitanya.katkar@somaiya.edu',1,3.00,NULL,NULL,3.00,3.00,3.00),(114,779499,'chaitanya.katkar@somaiya.edu',2,NULL,1.00,NULL,1.00,1.00,1.00),(115,779499,'chaitanya.katkar@somaiya.edu',3,2.00,NULL,2.00,NULL,NULL,2.00),(116,779499,'chaitanya.katkar@somaiya.edu',4,3.00,NULL,NULL,3.00,3.00,3.00),(117,779499,'chaitanya.katkar@somaiya.edu',5,1.00,NULL,NULL,1.00,1.00,1.00),(118,779499,'chaitanya.katkar@somaiya.edu',6,1.00,NULL,NULL,1.00,1.00,1.00),(119,779499,'chaitanya.katkar@somaiya.edu',7,3.00,NULL,NULL,3.00,3.00,3.00),(120,779499,'chaitanya.katkar@somaiya.edu',8,2.00,NULL,NULL,2.00,2.00,2.00),(121,779499,'chaitanya.katkar@somaiya.edu',9,2.00,NULL,NULL,2.00,2.00,2.00),(122,779499,'chaitanya.katkar@somaiya.edu',10,3.00,NULL,NULL,3.00,3.00,3.00),(123,779499,'chaitanya.katkar@somaiya.edu',11,3.00,NULL,NULL,3.00,3.00,3.00),(124,779499,'chaitanya.katkar@somaiya.edu',12,1.00,NULL,NULL,1.00,1.00,1.00),(125,779499,'chaitanya.katkar@somaiya.edu',13,2.00,NULL,NULL,2.00,2.00,2.00),(126,779499,'chaitanya.katkar@somaiya.edu',14,3.00,NULL,NULL,3.00,3.00,3.00),(127,981268,'chaitanya.katkar@somaiya.edu',1,3.00,NULL,NULL,3.00,3.00,3.00),(128,981268,'chaitanya.katkar@somaiya.edu',2,NULL,1.00,NULL,1.00,1.00,1.00),(129,981268,'chaitanya.katkar@somaiya.edu',3,2.00,NULL,2.00,NULL,NULL,2.00),(130,981268,'chaitanya.katkar@somaiya.edu',4,3.00,NULL,NULL,3.00,3.00,3.00),(131,981268,'chaitanya.katkar@somaiya.edu',5,1.00,NULL,NULL,1.00,1.00,1.00),(132,981268,'chaitanya.katkar@somaiya.edu',6,1.00,NULL,NULL,1.00,1.00,1.00),(133,981268,'chaitanya.katkar@somaiya.edu',7,3.00,NULL,NULL,3.00,3.00,3.00),(134,981268,'chaitanya.katkar@somaiya.edu',8,2.00,NULL,NULL,2.00,2.00,2.00),(135,981268,'chaitanya.katkar@somaiya.edu',9,2.00,NULL,NULL,2.00,2.00,2.00),(136,981268,'chaitanya.katkar@somaiya.edu',10,3.00,NULL,NULL,3.00,3.00,3.00),(137,981268,'chaitanya.katkar@somaiya.edu',11,3.00,NULL,NULL,3.00,3.00,3.00),(138,981268,'chaitanya.katkar@somaiya.edu',12,1.00,NULL,NULL,1.00,1.00,1.00),(139,981268,'chaitanya.katkar@somaiya.edu',13,2.00,NULL,NULL,2.00,2.00,2.00),(140,981268,'chaitanya.katkar@somaiya.edu',14,3.00,NULL,NULL,3.00,3.00,3.00),(141,712093,'chaitanya.katkar@somaiya.edu',1,3.00,NULL,NULL,3.00,3.00,3.00),(142,712093,'chaitanya.katkar@somaiya.edu',2,NULL,1.00,NULL,1.00,1.00,1.00),(143,712093,'chaitanya.katkar@somaiya.edu',3,3.00,NULL,3.00,NULL,NULL,3.00),(144,712093,'chaitanya.katkar@somaiya.edu',4,3.00,NULL,NULL,3.00,3.00,3.00),(145,712093,'chaitanya.katkar@somaiya.edu',5,1.00,NULL,NULL,1.00,1.00,1.00),(146,712093,'chaitanya.katkar@somaiya.edu',6,1.00,NULL,NULL,1.00,1.00,1.00),(147,712093,'chaitanya.katkar@somaiya.edu',7,3.00,NULL,NULL,3.00,3.00,3.00),(148,712093,'chaitanya.katkar@somaiya.edu',8,3.00,NULL,NULL,3.00,3.00,3.00),(149,712093,'chaitanya.katkar@somaiya.edu',9,3.00,NULL,NULL,3.00,3.00,3.00),(150,712093,'chaitanya.katkar@somaiya.edu',10,3.00,NULL,NULL,3.00,3.00,3.00),(151,712093,'chaitanya.katkar@somaiya.edu',11,3.00,NULL,NULL,3.00,3.00,3.00),(152,712093,'chaitanya.katkar@somaiya.edu',12,1.00,NULL,NULL,1.00,1.00,1.00),(153,712093,'chaitanya.katkar@somaiya.edu',13,3.00,NULL,NULL,3.00,3.00,3.00),(154,712093,'chaitanya.katkar@somaiya.edu',14,3.00,NULL,NULL,3.00,3.00,3.00),(155,115309,'chaitanya.katkar@somaiya.edu',1,3.00,NULL,NULL,3.00,3.00,3.00),(156,115309,'chaitanya.katkar@somaiya.edu',2,NULL,1.00,NULL,1.00,1.00,1.00),(157,115309,'chaitanya.katkar@somaiya.edu',3,2.00,NULL,2.00,NULL,NULL,2.00),(158,115309,'chaitanya.katkar@somaiya.edu',4,3.00,NULL,NULL,3.00,3.00,3.00),(159,115309,'chaitanya.katkar@somaiya.edu',5,1.00,NULL,NULL,1.00,1.00,1.00),(160,115309,'chaitanya.katkar@somaiya.edu',6,1.00,NULL,NULL,1.00,1.00,1.00),(161,115309,'chaitanya.katkar@somaiya.edu',7,3.00,NULL,NULL,3.00,3.00,3.00),(162,115309,'chaitanya.katkar@somaiya.edu',8,2.00,NULL,NULL,2.00,2.00,2.00),(163,115309,'chaitanya.katkar@somaiya.edu',9,2.00,NULL,NULL,2.00,2.00,2.00),(164,115309,'chaitanya.katkar@somaiya.edu',10,3.00,NULL,NULL,3.00,3.00,3.00),(165,115309,'chaitanya.katkar@somaiya.edu',11,3.00,NULL,NULL,3.00,3.00,3.00),(166,115309,'chaitanya.katkar@somaiya.edu',12,1.00,NULL,NULL,1.00,1.00,1.00),(167,115309,'chaitanya.katkar@somaiya.edu',13,2.00,NULL,NULL,2.00,2.00,2.00),(168,115309,'chaitanya.katkar@somaiya.edu',14,3.00,NULL,NULL,3.00,3.00,3.00),(169,938569,'username@somaiya.edu',1,3.00,3.00,3.00,3.00,3.00,3.00),(170,943451,'chaitanya.katkar@somaiya.edu',1,3.00,NULL,NULL,3.00,3.00,3.00),(171,943451,'chaitanya.katkar@somaiya.edu',2,NULL,1.00,NULL,1.00,1.00,1.00),(172,943451,'chaitanya.katkar@somaiya.edu',3,2.00,NULL,2.00,NULL,NULL,2.00),(173,943451,'chaitanya.katkar@somaiya.edu',4,3.00,NULL,NULL,3.00,3.00,3.00),(174,943451,'chaitanya.katkar@somaiya.edu',5,1.00,NULL,NULL,1.00,1.00,1.00),(175,943451,'chaitanya.katkar@somaiya.edu',6,1.00,NULL,NULL,1.00,1.00,1.00),(176,943451,'chaitanya.katkar@somaiya.edu',7,3.00,NULL,NULL,3.00,3.00,3.00),(177,943451,'chaitanya.katkar@somaiya.edu',8,2.00,NULL,NULL,2.00,2.00,2.00),(178,943451,'chaitanya.katkar@somaiya.edu',9,2.00,NULL,NULL,2.00,2.00,2.00),(179,943451,'chaitanya.katkar@somaiya.edu',10,3.00,NULL,NULL,3.00,3.00,3.00),(180,943451,'chaitanya.katkar@somaiya.edu',11,3.00,NULL,NULL,3.00,3.00,3.00),(181,943451,'chaitanya.katkar@somaiya.edu',12,1.00,NULL,NULL,1.00,1.00,1.00),(182,943451,'chaitanya.katkar@somaiya.edu',13,2.00,NULL,NULL,2.00,2.00,2.00),(183,943451,'chaitanya.katkar@somaiya.edu',14,3.00,NULL,NULL,3.00,3.00,3.00),(184,308905,'chaitanya.katkar@somaiya.edu',1,3.00,NULL,NULL,3.00,3.00,3.00),(185,308905,'chaitanya.katkar@somaiya.edu',2,NULL,1.00,NULL,1.00,1.00,1.00),(186,308905,'chaitanya.katkar@somaiya.edu',3,2.00,NULL,2.00,NULL,NULL,2.00),(187,308905,'chaitanya.katkar@somaiya.edu',4,3.00,NULL,NULL,3.00,3.00,3.00),(188,308905,'chaitanya.katkar@somaiya.edu',5,1.00,NULL,NULL,1.00,1.00,1.00),(189,308905,'chaitanya.katkar@somaiya.edu',6,1.00,NULL,NULL,1.00,1.00,1.00),(190,308905,'chaitanya.katkar@somaiya.edu',7,3.00,NULL,NULL,3.00,3.00,3.00),(191,308905,'chaitanya.katkar@somaiya.edu',8,2.00,NULL,NULL,2.00,2.00,2.00),(192,308905,'chaitanya.katkar@somaiya.edu',9,2.00,NULL,NULL,2.00,2.00,2.00),(193,308905,'chaitanya.katkar@somaiya.edu',10,3.00,NULL,NULL,3.00,3.00,3.00),(194,308905,'chaitanya.katkar@somaiya.edu',11,3.00,NULL,NULL,3.00,3.00,3.00),(195,308905,'chaitanya.katkar@somaiya.edu',12,1.00,NULL,NULL,1.00,1.00,1.00),(196,308905,'chaitanya.katkar@somaiya.edu',13,2.00,NULL,NULL,2.00,2.00,2.00),(197,308905,'chaitanya.katkar@somaiya.edu',14,3.00,NULL,NULL,3.00,3.00,3.00),(198,606360,'chaitanya.katkar@somaiya.edu',1,3.00,NULL,NULL,3.00,3.00,3.00),(199,606360,'chaitanya.katkar@somaiya.edu',2,NULL,1.00,NULL,1.00,1.00,1.00),(200,606360,'chaitanya.katkar@somaiya.edu',3,2.00,NULL,2.00,NULL,NULL,2.00),(201,606360,'chaitanya.katkar@somaiya.edu',4,3.00,NULL,NULL,3.00,3.00,3.00),(202,606360,'chaitanya.katkar@somaiya.edu',5,1.00,NULL,NULL,1.00,1.00,1.00),(203,606360,'chaitanya.katkar@somaiya.edu',6,1.00,NULL,NULL,1.00,1.00,1.00),(204,606360,'chaitanya.katkar@somaiya.edu',7,3.00,NULL,NULL,3.00,3.00,3.00),(205,606360,'chaitanya.katkar@somaiya.edu',8,2.00,NULL,NULL,2.00,2.00,2.00),(206,606360,'chaitanya.katkar@somaiya.edu',9,2.00,NULL,NULL,2.00,2.00,2.00),(207,606360,'chaitanya.katkar@somaiya.edu',10,3.00,NULL,NULL,3.00,3.00,3.00),(208,606360,'chaitanya.katkar@somaiya.edu',11,3.00,NULL,NULL,3.00,3.00,3.00),(209,606360,'chaitanya.katkar@somaiya.edu',12,1.00,NULL,NULL,1.00,1.00,1.00),(210,606360,'chaitanya.katkar@somaiya.edu',13,2.00,NULL,NULL,2.00,2.00,2.00),(211,606360,'chaitanya.katkar@somaiya.edu',14,3.00,NULL,NULL,3.00,3.00,3.00);
/*!40000 ALTER TABLE `experiments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `inputstt1`
--

DROP TABLE IF EXISTS `inputstt1`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `inputstt1` (
  `id` int NOT NULL AUTO_INCREMENT,
  `pattern` varchar(50) NOT NULL,
  `target_value_q1` float NOT NULL,
  `target_value_q2` float NOT NULL,
  `target_value_q3` float NOT NULL,
  `target_value_q4` int DEFAULT NULL,
  `target_value_q5` int DEFAULT NULL,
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
) ENGINE=InnoDB AUTO_INCREMENT=189 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `inputstt1`
--

LOCK TABLES `inputstt1` WRITE;
/*!40000 ALTER TABLE `inputstt1` DISABLE KEYS */;
INSERT INTO `inputstt1` VALUES (54,'Pattern 2',90,90,90,90,90,90,90,90,90,90,90,90,90,90,90),(55,'Pattern 2',90,90,90,90,90,90,90,90,90,90,90,90,90,90,90),(56,'Pattern 1',90,90,90,90,NULL,90,90,90,90,90,90,90,90,NULL,NULL),(57,'Pattern 1',90,90,90,90,NULL,90,90,90,90,90,90,90,90,NULL,NULL),(58,'Pattern 1',90,90,90,90,NULL,90,90,90,90,90,90,90,90,NULL,NULL),(59,'Pattern 1',0,90,90,90,NULL,1,0,90,90,90,90,90,90,NULL,NULL),(60,'Pattern 1',0,90,0,90,NULL,1,0,90,90,1,0,90,90,NULL,NULL),(61,'Pattern 1',0,90,0,90,NULL,1,0,90,90,1,0,90,90,NULL,NULL),(62,'Pattern 1',0,90,0,90,NULL,1,0,90,90,1,0,90,90,NULL,NULL),(63,'Pattern 1',0,90,0,90,NULL,1,0,90,90,1,0,90,90,NULL,NULL),(64,'Pattern 1',0,90,90,90,NULL,0,1,90,90,90,90,90,90,NULL,NULL),(65,'Pattern 1',0,90,90,90,NULL,0,1,90,90,90,90,90,90,NULL,NULL),(66,'Pattern 1',0,0,90,90,NULL,0,1,0,1,90,90,90,90,NULL,NULL),(67,'Pattern 1',0,0,90,90,NULL,0,1,0,1,90,90,90,90,NULL,NULL),(68,'Pattern 1',0,0,90,90,NULL,0,1,0,1,90,90,90,90,NULL,NULL),(69,'Pattern 1',0,0,90,90,NULL,0,1,0,1,90,90,90,90,NULL,NULL),(70,'Pattern 1',0,0,90,90,NULL,0,1,0,1,90,90,90,90,NULL,NULL),(71,'Pattern 1',0,0,90,90,NULL,0,1,0,1,90,90,90,90,NULL,NULL),(72,'Pattern 1',0,0,90,90,NULL,0,1,0,1,90,90,90,90,NULL,NULL),(73,'Pattern 1',0,0,90,90,NULL,0,1,0,1,90,90,90,90,NULL,NULL),(74,'Pattern 1',0,0,90,90,NULL,0,1,0,1,90,90,90,90,NULL,NULL),(75,'Pattern 1',0,0,90,90,NULL,0,1,0,1,90,90,90,90,NULL,NULL),(76,'Pattern 1',0,0,90,90,NULL,0,1,0,1,90,90,90,90,NULL,NULL),(77,'Pattern 1',0,0,90,90,NULL,0,1,0,1,90,90,90,90,NULL,NULL),(78,'Pattern 1',0,0,90,90,NULL,0,1,0,1,90,90,90,90,NULL,NULL),(79,'Pattern 1',0,0,90,90,NULL,0,1,0,1,90,90,90,90,NULL,NULL),(80,'Pattern 1',0,0,0,90,NULL,0,1,0,1,0,1,90,90,NULL,NULL),(81,'Pattern 1',0,0,0,90,NULL,0,1,0,1,0,1,90,90,NULL,NULL),(82,'Pattern 1',0,0,0,90,NULL,0,1,0,1,0,1,90,90,NULL,NULL),(83,'Pattern 1',0,0,0,90,NULL,0,1,0,1,0,1,90,90,NULL,NULL),(84,'Pattern 1',0,0,0,90,NULL,0,1,0,1,0,1,90,90,NULL,NULL),(85,'Pattern 1',0,0,0,90,NULL,0,1,0,1,0,1,90,90,NULL,NULL),(86,'Pattern 1',0,0,90,90,NULL,0,1,0,1,90,90,90,90,NULL,NULL),(87,'Pattern 1',0,0,90,90,NULL,0,1,0,1,90,90,90,90,NULL,NULL),(88,'Pattern 1',0,0,90,90,NULL,0,1,0,1,90,90,90,90,NULL,NULL),(89,'Pattern 1',0,0,90,90,NULL,0,1,0,1,90,90,90,90,NULL,NULL),(90,'Pattern 1',0,0,90,90,NULL,0,1,0,1,90,90,90,90,NULL,NULL),(91,'Pattern 1',0,0,90,90,NULL,0,1,0,1,90,90,90,90,NULL,NULL),(92,'Pattern 1',0,0,90,90,NULL,0,1,0,1,90,90,90,90,NULL,NULL),(93,'Pattern 1',0,0,90,90,NULL,0,1,0,1,90,90,90,90,NULL,NULL),(94,'Pattern 1',0,0,90,90,NULL,0,1,0,1,90,90,90,90,NULL,NULL),(95,'Pattern 1',0,0,90,90,NULL,0,1,0,1,90,90,90,90,NULL,NULL),(96,'Pattern 1',0,0,90,90,NULL,0,1,0,1,90,90,90,90,NULL,NULL),(97,'Pattern 1',0,0,90,90,NULL,0,1,0,1,90,90,90,90,NULL,NULL),(98,'Pattern 1',0,0,90,90,NULL,0,1,0,1,90,60,90,60,NULL,NULL),(99,'Pattern 1',0,0,90,90,NULL,0,1,0,1,90,60,90,60,NULL,NULL),(100,'Pattern 1',0,0,9,9,NULL,1,0,1,0,90,0,9,0,NULL,NULL),(101,'Pattern 1',70,70,80,90,NULL,80,70,80,70,10,9,60,50,NULL,NULL),(102,'Pattern 1',70,70,80,90,NULL,80,70,80,70,10,9,60,50,NULL,NULL),(103,'Pattern 1',70,70,80,90,NULL,80,70,80,70,10,9,60,50,NULL,NULL),(104,'Pattern 1',70,70,80,90,NULL,80,70,80,70,10,9,60,50,NULL,NULL),(105,'Pattern 1',70,70,80,90,NULL,80,70,80,70,10,9,60,50,NULL,NULL),(106,'Pattern 1',70,70,80,90,NULL,80,70,80,70,10,9,60,50,NULL,NULL),(107,'Pattern 1',70,70,80,90,NULL,80,70,80,70,10,9,60,50,NULL,NULL),(108,'Pattern 1',70,70,80,90,NULL,80,70,80,70,10,9,60,50,NULL,NULL),(109,'Pattern 1',70,70,80,90,NULL,80,70,80,70,10,9,60,50,NULL,NULL),(110,'Pattern 1',70,70,80,90,NULL,80,70,80,70,10,9,60,50,NULL,NULL),(111,'Pattern 1',70,70,80,90,NULL,80,70,80,70,10,9,60,50,NULL,NULL),(112,'Pattern 1',70,70,80,90,NULL,80,70,80,70,10,9,60,50,NULL,NULL),(113,'Pattern 1',70,70,80,90,NULL,80,70,80,70,10,9,60,50,NULL,NULL),(114,'Pattern 1',70,70,80,90,NULL,80,70,80,70,10,9,60,50,NULL,NULL),(115,'Pattern 1',70,70,80,90,NULL,80,70,80,70,10,9,60,50,NULL,NULL),(116,'Pattern 1',70,70,80,90,NULL,80,70,80,70,10,9,60,50,NULL,NULL),(117,'Pattern 1',90,90,90,90,NULL,90,90,90,90,90,90,90,90,NULL,NULL),(118,'Pattern 1',90,90,90,90,NULL,90,90,90,90,90,90,90,90,NULL,NULL),(119,'Pattern 1',90,90,90,90,NULL,90,90,90,90,90,90,90,90,NULL,NULL),(120,'Pattern 1',90,90,90,90,NULL,90,90,90,90,90,90,90,90,NULL,NULL),(121,'Pattern 1',90,90,90,90,NULL,90,90,90,90,90,90,90,90,NULL,NULL),(122,'Pattern 1',90,90,90,90,NULL,90,90,90,90,90,90,90,90,NULL,NULL),(123,'Pattern 1',90,90,90,90,NULL,90,90,90,90,90,90,90,90,NULL,NULL),(124,'Pattern 1',90,90,90,90,NULL,90,90,90,90,90,90,90,90,NULL,NULL),(125,'Pattern 1',90,90,90,90,NULL,90,90,90,90,90,90,90,90,NULL,NULL),(126,'Pattern 1',90,90,90,90,NULL,90,90,90,90,90,90,90,90,NULL,NULL),(127,'Pattern 1',90,90,90,90,NULL,90,90,90,90,90,90,90,90,NULL,NULL),(128,'Pattern 1',90,90,90,90,NULL,90,90,90,90,90,90,90,90,NULL,NULL),(129,'Pattern 1',90,90,90,90,NULL,90,90,90,90,90,90,90,90,NULL,NULL),(130,'Pattern 1',90,90,90,90,NULL,90,90,90,90,90,90,90,90,NULL,NULL),(131,'Pattern 1',90,90,90,90,NULL,90,90,90,90,90,90,90,90,NULL,NULL),(132,'Pattern 1',90,90,90,90,NULL,90,90,90,90,90,90,90,90,NULL,NULL),(133,'Pattern 1',90,90,90,90,NULL,90,90,90,90,90,90,90,90,NULL,NULL),(134,'Pattern 1',90,90,90,90,NULL,90,90,90,90,90,90,90,90,NULL,NULL),(135,'Pattern 1',90,90,90,90,NULL,90,90,90,90,90,90,90,90,NULL,NULL),(136,'Pattern 1',90,90,90,90,NULL,90,90,90,90,90,90,90,90,NULL,NULL),(137,'Pattern 1',90,90,90,90,NULL,90,90,90,90,90,90,90,90,NULL,NULL),(138,'Pattern 1',90,90,90,90,NULL,90,90,90,90,90,90,90,90,NULL,NULL),(139,'Pattern 1',0,0,0,0,NULL,0,0,0,0,0,0,0,0,NULL,NULL),(140,'Pattern 1',90,90,90,90,NULL,90,90,90,90,90,90,90,90,NULL,NULL),(141,'Pattern 1',0,0,0,0,NULL,0,0,0,0,0,0,0,0,NULL,NULL),(142,'Pattern 1',90,90,90,90,NULL,90,90,90,90,90,90,90,90,NULL,NULL),(143,'Pattern 1',0,0,0,0,NULL,0,0,0,0,0,0,0,0,NULL,NULL),(144,'Pattern 1',90,90,90,90,NULL,90,90,90,90,90,90,90,90,NULL,NULL),(145,'Pattern 1',0,0,0,0,NULL,0,0,0,0,0,0,0,0,NULL,NULL),(146,'Pattern 1',90,90,90,90,NULL,90,90,90,90,90,90,90,90,NULL,NULL),(147,'Pattern 1',90,90,90,90,NULL,90,90,90,90,90,90,90,90,NULL,NULL),(148,'Pattern 1',90,90,90,90,NULL,90,90,90,90,90,90,90,90,NULL,NULL),(149,'Pattern 1',90,90,90,90,NULL,90,90,90,90,90,90,90,90,NULL,NULL),(150,'Pattern 1',0,0,0,0,NULL,0,0,0,0,0,0,0,0,NULL,NULL),(151,'Pattern 1',90,90,90,90,NULL,90,90,90,90,90,90,90,90,NULL,NULL),(152,'Pattern 1',0,0,0,0,NULL,0,0,0,0,0,0,0,0,NULL,NULL),(153,'Pattern 1',90,90,90,90,NULL,90,90,90,90,90,90,90,90,NULL,NULL),(154,'Pattern 1',0,0,0,0,NULL,0,0,0,0,0,0,0,0,NULL,NULL),(155,'Pattern 1',90,90,90,90,NULL,90,90,90,90,90,90,90,90,NULL,NULL),(156,'Pattern 1',90,90,90,90,NULL,90,90,90,90,90,90,90,90,NULL,NULL),(157,'Pattern 1',90,90,90,90,NULL,90,90,90,90,90,90,90,90,NULL,NULL),(158,'Pattern 1',0,0,0,0,NULL,0,0,0,0,0,0,0,0,NULL,NULL),(159,'Pattern 1',0,0,0,0,NULL,0,0,0,0,0,0,0,0,NULL,NULL),(160,'Pattern 1',0,0,0,0,NULL,0,0,0,0,0,0,0,0,NULL,NULL),(161,'Pattern 1',0,0,0,0,NULL,0,0,0,0,0,0,0,0,NULL,NULL),(162,'Pattern 1',0,0,0,0,NULL,0,0,0,0,0,0,0,0,NULL,NULL),(163,'Pattern 1',0,0,0,0,NULL,0,0,0,0,0,0,0,0,NULL,NULL),(164,'Pattern 1',0,0,0,0,NULL,0,0,0,0,0,0,0,0,NULL,NULL),(165,'Pattern 1',0,0,0,0,NULL,0,0,0,0,0,0,0,0,NULL,NULL),(166,'Pattern 1',0,0,0,0,NULL,0,0,0,0,0,0,0,0,NULL,NULL),(167,'Pattern 1',10,10,10,10,NULL,10,10,10,10,10,10,10,10,NULL,NULL),(168,'Pattern 1',90,90,90,90,NULL,90,90,90,90,90,90,90,90,NULL,NULL),(169,'Pattern 1',0,0,0,0,NULL,0,0,0,0,0,0,0,0,NULL,NULL),(170,'Pattern 1',0,0,0,0,NULL,0,0,0,0,0,0,0,0,NULL,NULL),(171,'Pattern 1',90,90,90,90,NULL,90,90,90,90,90,90,90,90,NULL,NULL),(172,'Pattern 1',90,90,90,90,NULL,90,80,90,80,90,80,90,80,NULL,NULL),(173,'Pattern 1',90,90,90,90,NULL,90,80,90,80,90,80,90,80,NULL,NULL),(174,'Pattern 1',0,0,0,0,NULL,0,0,0,0,0,0,0,0,NULL,NULL),(175,'Pattern 1',90,90,90,90,NULL,90,80,90,80,90,80,90,80,NULL,NULL),(176,'Pattern 1',0,0,0,0,NULL,0,0,0,0,0,0,0,0,NULL,NULL),(177,'Pattern 1',90,90,90,90,NULL,90,90,90,90,90,90,90,90,NULL,NULL),(178,'Pattern 1',90,90,90,90,NULL,90,90,90,90,90,90,90,90,NULL,NULL),(179,'Pattern 1',90,90,90,90,NULL,90,90,90,90,90,90,90,90,NULL,NULL),(180,'Pattern 1',90,90,90,90,NULL,90,90,90,90,90,90,90,90,NULL,NULL),(181,'Pattern 1',9,9,9,9,NULL,9,9,9,9,9,9,9,9,NULL,NULL),(182,'Pattern 1',9,9,9,9,NULL,9,9,9,9,9,9,9,9,NULL,NULL),(183,'Pattern 1',9,9,9,9,NULL,9,9,9,9,9,9,9,9,NULL,NULL),(184,'Pattern 1',90,90,90,90,NULL,90,90,90,90,90,90,90,90,NULL,NULL),(185,'Pattern 1',0,0,0,0,NULL,0,0,0,0,0,0,0,0,NULL,NULL),(186,'Pattern 1',90,90,90,90,NULL,90,90,90,90,90,90,90,90,NULL,NULL),(187,'Pattern 1',0,0,0,0,NULL,0,0,0,0,0,0,0,0,NULL,NULL),(188,'Pattern 1',90,90,90,90,NULL,90,90,90,90,90,90,90,90,NULL,NULL);
/*!40000 ALTER TABLE `inputstt1` ENABLE KEYS */;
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
  `E_LO1` decimal(10,2) DEFAULT NULL,
  `E_LO2` decimal(10,2) DEFAULT NULL,
  `E_LO3` decimal(10,2) DEFAULT NULL,
  `E_LO4` decimal(10,2) DEFAULT NULL,
  `E_LO5` decimal(10,2) DEFAULT NULL,
  `E_LO6` decimal(10,2) DEFAULT NULL,
  `avg_row` decimal(10,2) GENERATED ALWAYS AS (((((((`lo1` + `lo2`) + `lo3`) + `lo4`) + `lo5`) + `lo6`) / 6)) VIRTUAL,
  `E_avg` decimal(10,2) GENERATED ALWAYS AS (((((((`E_LO1` + `E_LO2`) + `E_LO3`) + `E_LO4`) + `E_LO5`) + `E_LO6`) / 6)) VIRTUAL,
  `T_avg` decimal(10,2) GENERATED ALWAYS AS (((`avg_row` * 0.8) + (`E_avg` * 0.2))) VIRTUAL,
  `subject_name` varchar(255) DEFAULT NULL,
  `department_id` int DEFAULT NULL,
  `Avg_LO1` decimal(10,2) GENERATED ALWAYS AS (((`lo1` * 0.8) + (`E_LO1` * 0.2))) VIRTUAL,
  `Avg_LO2` decimal(10,2) GENERATED ALWAYS AS (((`lo2` * 0.8) + (`E_LO2` * 0.2))) VIRTUAL,
  `Avg_LO3` decimal(10,2) GENERATED ALWAYS AS (((`lo3` * 0.8) + (`E_LO3` * 0.2))) VIRTUAL,
  `Avg_LO4` decimal(10,2) GENERATED ALWAYS AS (((`lo4` * 0.8) + (`E_LO4` * 0.2))) VIRTUAL,
  `Avg_LO5` decimal(10,2) GENERATED ALWAYS AS (((`lo5` * 0.8) + (`E_LO5` * 0.2))) VIRTUAL,
  `Avg_LO6` decimal(10,2) GENERATED ALWAYS AS (((`lo6` * 0.8) + (`E_LO6` * 0.2))) VIRTUAL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `common_id` (`common_id`)
) ENGINE=InnoDB AUTO_INCREMENT=381 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `practicals`
--

LOCK TABLES `practicals` WRITE;
/*!40000 ALTER TABLE `practicals` DISABLE KEYS */;
INSERT INTO `practicals` (`id`, `common_id`, `lo1`, `lo2`, `lo3`, `lo4`, `lo5`, `lo6`, `username`, `E_LO1`, `E_LO2`, `E_LO3`, `E_LO4`, `E_LO5`, `E_LO6`, `subject_name`, `department_id`) VALUES (279,338503,2.54,1.00,3.00,2.38,2.38,2.43,'username@somaiya.edu',1.20,1.20,1.20,1.30,1.20,1.30,NULL,NULL),(291,244313,2.54,1.00,3.00,2.38,2.38,2.43,'username@somaiya.edu',1.20,1.20,1.20,1.30,1.20,1.30,'Engineering Physics',5),(297,981268,2.23,1.00,2.00,2.15,2.15,2.14,'chaitanya.katkar@somaiya.edu',1.20,1.20,1.20,1.30,1.20,1.30,'Engineering Physics',5),(303,712093,2.23,1.00,2.00,2.15,2.15,2.14,'chaitanya.katkar@somaiya.edu',1.20,1.20,1.20,1.30,1.20,1.30,'Engineering Physics',5),(315,115309,2.23,1.00,2.00,2.15,2.15,2.14,'chaitanya.katkar@somaiya.edu',NULL,NULL,NULL,NULL,NULL,NULL,'Engineering Physics',5),(321,938569,3.00,3.00,3.00,3.00,3.00,3.00,'username@somaiya.edu',NULL,NULL,NULL,NULL,NULL,NULL,'Engineering Mathematics II',5),(351,943451,2.23,1.00,2.00,2.15,2.15,2.14,'chaitanya.katkar@somaiya.edu',1.20,1.20,1.20,1.30,1.20,1.30,'Engineering Mathematics II',5),(363,308905,2.23,1.00,2.00,2.15,2.15,2.14,'chaitanya.katkar@somaiya.edu',1.20,1.20,1.20,1.30,1.20,1.30,'Engineering Mathematics II',5),(369,606360,2.23,1.00,2.00,2.15,2.15,2.14,'chaitanya.katkar@somaiya.edu',1.20,1.20,1.20,1.30,1.20,1.30,'Engineering Mathematics II',5);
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
  `username` varchar(255) DEFAULT NULL,
  `experiment_id` int DEFAULT NULL,
  `lo1` decimal(10,2) DEFAULT NULL,
  `lo2` decimal(10,2) DEFAULT NULL,
  `lo3` decimal(10,2) DEFAULT NULL,
  `lo4` decimal(10,2) DEFAULT NULL,
  `lo5` decimal(10,2) DEFAULT NULL,
  `lo6` decimal(10,2) DEFAULT NULL,
  `subject_name` varchar(255) DEFAULT NULL,
  `department_id` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sat`
--

LOCK TABLES `sat` WRITE;
/*!40000 ALTER TABLE `sat` DISABLE KEYS */;
INSERT INTO `sat` VALUES (2,938569,'username@somaiya.edu',1,3.00,3.00,3.00,3.00,3.00,3.00,NULL,NULL),(3,917637,'username@somaiya.edu',1,3.00,3.00,3.00,3.00,3.00,3.00,NULL,NULL),(4,210590,'username@somaiya.edu',1,3.00,3.00,3.00,3.00,3.00,3.00,'Engineering Mathematics II',5),(5,117380,'chaitanya.katkar@somaiya.edu',1,2.00,2.00,2.00,2.00,2.00,2.00,'Engineering Mathematics II',5),(6,971747,'chaitanya.katkar@somaiya.edu',1,1.00,1.00,1.00,1.00,1.00,1.00,'Engineering Physics',5),(7,863287,'chaitanya.katkar@somaiya.edu',1,3.00,3.00,3.00,3.00,3.00,3.00,'Engineering Mathematics II',5),(8,756083,'username@somaiya.edu',1,3.00,3.00,3.00,3.00,3.00,3.00,'Engineering Physics',5),(9,465575,'username@somaiya.edu',1,3.00,3.00,3.00,3.00,3.00,3.00,'Engineering Mathematics I',5),(10,940325,'chaitanya.katkar@somaiya.edu',1,3.00,3.00,3.00,3.00,3.00,3.00,'Engineering Chemistry',5),(11,755797,'chaitanya.katkar@somaiya.edu',1,3.00,3.00,3.00,3.00,3.00,3.00,'Engineering Mathematics I',5);
/*!40000 ALTER TABLE `sat` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `satw`
--

DROP TABLE IF EXISTS `satw`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `satw` (
  `id` int NOT NULL AUTO_INCREMENT,
  `common_id` int DEFAULT NULL,
  `username` varchar(255) DEFAULT NULL,
  `experiment_id` int DEFAULT NULL,
  `lo1` decimal(10,2) DEFAULT NULL,
  `lo2` decimal(10,2) DEFAULT NULL,
  `lo3` decimal(10,2) DEFAULT NULL,
  `lo4` decimal(10,2) DEFAULT NULL,
  `lo5` decimal(10,2) DEFAULT NULL,
  `lo6` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=155 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `satw`
--

LOCK TABLES `satw` WRITE;
/*!40000 ALTER TABLE `satw` DISABLE KEYS */;
INSERT INTO `satw` VALUES (1,210590,'username@somaiya.edu',1,3.00,NULL,NULL,3.00,3.00,3.00),(2,210590,'username@somaiya.edu',2,NULL,1.00,NULL,1.00,1.00,1.00),(3,210590,'username@somaiya.edu',3,3.00,NULL,3.00,NULL,NULL,3.00),(4,210590,'username@somaiya.edu',4,3.00,NULL,NULL,3.00,3.00,3.00),(5,210590,'username@somaiya.edu',5,1.00,NULL,NULL,1.00,1.00,1.00),(6,210590,'username@somaiya.edu',6,1.00,NULL,NULL,1.00,1.00,1.00),(7,210590,'username@somaiya.edu',7,3.00,NULL,NULL,3.00,3.00,3.00),(8,210590,'username@somaiya.edu',8,3.00,NULL,NULL,3.00,3.00,3.00),(9,210590,'username@somaiya.edu',9,3.00,NULL,NULL,3.00,3.00,3.00),(10,210590,'username@somaiya.edu',10,3.00,NULL,NULL,3.00,3.00,3.00),(11,210590,'username@somaiya.edu',11,3.00,NULL,NULL,3.00,3.00,3.00),(12,210590,'username@somaiya.edu',12,1.00,NULL,NULL,1.00,1.00,1.00),(13,210590,'username@somaiya.edu',13,3.00,NULL,NULL,3.00,3.00,3.00),(14,210590,'username@somaiya.edu',14,3.00,NULL,NULL,3.00,3.00,3.00),(15,273285,'chaitanya.katkar@somaiya.edu',1,3.00,NULL,NULL,3.00,3.00,3.00),(16,273285,'chaitanya.katkar@somaiya.edu',2,NULL,1.00,NULL,1.00,1.00,1.00),(17,273285,'chaitanya.katkar@somaiya.edu',3,2.00,NULL,2.00,NULL,NULL,2.00),(18,273285,'chaitanya.katkar@somaiya.edu',4,3.00,NULL,NULL,3.00,3.00,3.00),(19,273285,'chaitanya.katkar@somaiya.edu',5,1.00,NULL,NULL,1.00,1.00,1.00),(20,273285,'chaitanya.katkar@somaiya.edu',6,1.00,NULL,NULL,1.00,1.00,1.00),(21,273285,'chaitanya.katkar@somaiya.edu',7,3.00,NULL,NULL,3.00,3.00,3.00),(22,273285,'chaitanya.katkar@somaiya.edu',8,2.00,NULL,NULL,2.00,2.00,2.00),(23,273285,'chaitanya.katkar@somaiya.edu',9,2.00,NULL,NULL,2.00,2.00,2.00),(24,273285,'chaitanya.katkar@somaiya.edu',10,3.00,NULL,NULL,3.00,3.00,3.00),(25,273285,'chaitanya.katkar@somaiya.edu',11,3.00,NULL,NULL,3.00,3.00,3.00),(26,273285,'chaitanya.katkar@somaiya.edu',12,1.00,NULL,NULL,1.00,1.00,1.00),(27,273285,'chaitanya.katkar@somaiya.edu',13,2.00,NULL,NULL,2.00,2.00,2.00),(28,273285,'chaitanya.katkar@somaiya.edu',14,3.00,NULL,NULL,3.00,3.00,3.00),(29,556951,'chaitanya.katkar@somaiya.edu',1,3.00,NULL,NULL,3.00,3.00,3.00),(30,556951,'chaitanya.katkar@somaiya.edu',2,NULL,1.00,NULL,1.00,1.00,1.00),(31,556951,'chaitanya.katkar@somaiya.edu',3,3.00,NULL,3.00,NULL,NULL,3.00),(32,556951,'chaitanya.katkar@somaiya.edu',4,3.00,NULL,NULL,3.00,3.00,3.00),(33,556951,'chaitanya.katkar@somaiya.edu',5,1.00,NULL,NULL,1.00,1.00,1.00),(34,556951,'chaitanya.katkar@somaiya.edu',6,1.00,NULL,NULL,1.00,1.00,1.00),(35,556951,'chaitanya.katkar@somaiya.edu',7,3.00,NULL,NULL,3.00,3.00,3.00),(36,556951,'chaitanya.katkar@somaiya.edu',8,3.00,NULL,NULL,3.00,3.00,3.00),(37,556951,'chaitanya.katkar@somaiya.edu',9,3.00,NULL,NULL,3.00,3.00,3.00),(38,556951,'chaitanya.katkar@somaiya.edu',10,3.00,NULL,NULL,3.00,3.00,3.00),(39,556951,'chaitanya.katkar@somaiya.edu',11,3.00,NULL,NULL,3.00,3.00,3.00),(40,556951,'chaitanya.katkar@somaiya.edu',12,1.00,NULL,NULL,1.00,1.00,1.00),(41,556951,'chaitanya.katkar@somaiya.edu',13,3.00,NULL,NULL,3.00,3.00,3.00),(42,556951,'chaitanya.katkar@somaiya.edu',14,3.00,NULL,NULL,3.00,3.00,3.00),(43,560340,'chaitanya.katkar@somaiya.edu',1,3.00,NULL,NULL,3.00,3.00,3.00),(44,560340,'chaitanya.katkar@somaiya.edu',2,NULL,1.00,NULL,1.00,1.00,1.00),(45,560340,'chaitanya.katkar@somaiya.edu',3,3.00,NULL,3.00,NULL,NULL,3.00),(46,560340,'chaitanya.katkar@somaiya.edu',4,3.00,NULL,NULL,3.00,3.00,3.00),(47,560340,'chaitanya.katkar@somaiya.edu',5,1.00,NULL,NULL,1.00,1.00,1.00),(48,560340,'chaitanya.katkar@somaiya.edu',6,1.00,NULL,NULL,1.00,1.00,1.00),(49,560340,'chaitanya.katkar@somaiya.edu',7,3.00,NULL,NULL,3.00,3.00,3.00),(50,560340,'chaitanya.katkar@somaiya.edu',8,3.00,NULL,NULL,3.00,3.00,3.00),(51,560340,'chaitanya.katkar@somaiya.edu',9,3.00,NULL,NULL,3.00,3.00,3.00),(52,560340,'chaitanya.katkar@somaiya.edu',10,3.00,NULL,NULL,3.00,3.00,3.00),(53,560340,'chaitanya.katkar@somaiya.edu',11,3.00,NULL,NULL,3.00,3.00,3.00),(54,560340,'chaitanya.katkar@somaiya.edu',12,1.00,NULL,NULL,1.00,1.00,1.00),(55,560340,'chaitanya.katkar@somaiya.edu',13,3.00,NULL,NULL,3.00,3.00,3.00),(56,560340,'chaitanya.katkar@somaiya.edu',14,3.00,NULL,NULL,3.00,3.00,3.00),(57,2183,'username@somaiya.edu',1,3.00,NULL,NULL,3.00,3.00,3.00),(58,2183,'username@somaiya.edu',2,NULL,1.00,NULL,1.00,1.00,1.00),(59,2183,'username@somaiya.edu',3,3.00,NULL,3.00,NULL,NULL,3.00),(60,2183,'username@somaiya.edu',4,3.00,NULL,NULL,3.00,3.00,3.00),(61,2183,'username@somaiya.edu',5,1.00,NULL,NULL,1.00,1.00,1.00),(62,2183,'username@somaiya.edu',6,1.00,NULL,NULL,1.00,1.00,1.00),(63,2183,'username@somaiya.edu',7,3.00,NULL,NULL,3.00,3.00,3.00),(64,2183,'username@somaiya.edu',8,3.00,NULL,NULL,3.00,3.00,3.00),(65,2183,'username@somaiya.edu',9,3.00,NULL,NULL,3.00,3.00,3.00),(66,2183,'username@somaiya.edu',10,3.00,NULL,NULL,3.00,3.00,3.00),(67,2183,'username@somaiya.edu',11,3.00,NULL,NULL,3.00,3.00,3.00),(68,2183,'username@somaiya.edu',12,1.00,NULL,NULL,1.00,1.00,1.00),(69,2183,'username@somaiya.edu',13,3.00,NULL,NULL,3.00,3.00,3.00),(70,2183,'username@somaiya.edu',14,3.00,NULL,NULL,3.00,3.00,3.00),(71,30949,'chaitanya.katkar@somaiya.edu',1,3.00,NULL,NULL,3.00,3.00,3.00),(72,30949,'chaitanya.katkar@somaiya.edu',2,NULL,1.00,NULL,1.00,1.00,1.00),(73,30949,'chaitanya.katkar@somaiya.edu',3,1.00,NULL,1.00,NULL,NULL,1.00),(74,30949,'chaitanya.katkar@somaiya.edu',4,3.00,NULL,NULL,3.00,3.00,3.00),(75,30949,'chaitanya.katkar@somaiya.edu',5,1.00,NULL,NULL,1.00,1.00,1.00),(76,30949,'chaitanya.katkar@somaiya.edu',6,1.00,NULL,NULL,1.00,1.00,1.00),(77,30949,'chaitanya.katkar@somaiya.edu',7,2.00,NULL,NULL,2.00,2.00,2.00),(78,30949,'chaitanya.katkar@somaiya.edu',8,1.00,NULL,NULL,1.00,1.00,1.00),(79,30949,'chaitanya.katkar@somaiya.edu',9,1.00,NULL,NULL,1.00,1.00,1.00),(80,30949,'chaitanya.katkar@somaiya.edu',10,3.00,NULL,NULL,3.00,3.00,3.00),(81,30949,'chaitanya.katkar@somaiya.edu',11,2.00,NULL,NULL,2.00,2.00,2.00),(82,30949,'chaitanya.katkar@somaiya.edu',12,1.00,NULL,NULL,1.00,1.00,1.00),(83,30949,'chaitanya.katkar@somaiya.edu',13,1.00,NULL,NULL,1.00,1.00,1.00),(84,30949,'chaitanya.katkar@somaiya.edu',14,1.00,NULL,NULL,1.00,1.00,1.00),(85,747336,'username@somaiya.edu',1,3.00,NULL,NULL,3.00,3.00,3.00),(86,747336,'username@somaiya.edu',2,NULL,1.00,NULL,1.00,1.00,1.00),(87,747336,'username@somaiya.edu',3,1.00,NULL,1.00,NULL,NULL,1.00),(88,747336,'username@somaiya.edu',4,3.00,NULL,NULL,3.00,3.00,3.00),(89,747336,'username@somaiya.edu',5,1.00,NULL,NULL,1.00,1.00,1.00),(90,747336,'username@somaiya.edu',6,1.00,NULL,NULL,1.00,1.00,1.00),(91,747336,'username@somaiya.edu',7,2.00,NULL,NULL,2.00,2.00,2.00),(92,747336,'username@somaiya.edu',8,1.00,NULL,NULL,1.00,1.00,1.00),(93,747336,'username@somaiya.edu',9,1.00,NULL,NULL,1.00,1.00,1.00),(94,747336,'username@somaiya.edu',10,3.00,NULL,NULL,3.00,3.00,3.00),(95,747336,'username@somaiya.edu',11,2.00,NULL,NULL,2.00,2.00,2.00),(96,747336,'username@somaiya.edu',12,1.00,NULL,NULL,1.00,1.00,1.00),(97,747336,'username@somaiya.edu',13,1.00,NULL,NULL,1.00,1.00,1.00),(98,747336,'username@somaiya.edu',14,1.00,NULL,NULL,1.00,1.00,1.00),(99,889634,'username@somaiya.edu',1,3.00,NULL,NULL,3.00,3.00,3.00),(100,889634,'username@somaiya.edu',2,NULL,1.00,NULL,1.00,1.00,1.00),(101,889634,'username@somaiya.edu',3,3.00,NULL,3.00,NULL,NULL,3.00),(102,889634,'username@somaiya.edu',4,3.00,NULL,NULL,3.00,3.00,3.00),(103,889634,'username@somaiya.edu',5,1.00,NULL,NULL,1.00,1.00,1.00),(104,889634,'username@somaiya.edu',6,1.00,NULL,NULL,1.00,1.00,1.00),(105,889634,'username@somaiya.edu',7,3.00,NULL,NULL,3.00,3.00,3.00),(106,889634,'username@somaiya.edu',8,3.00,NULL,NULL,3.00,3.00,3.00),(107,889634,'username@somaiya.edu',9,3.00,NULL,NULL,3.00,3.00,3.00),(108,889634,'username@somaiya.edu',10,3.00,NULL,NULL,3.00,3.00,3.00),(109,889634,'username@somaiya.edu',11,3.00,NULL,NULL,3.00,3.00,3.00),(110,889634,'username@somaiya.edu',12,1.00,NULL,NULL,1.00,1.00,1.00),(111,889634,'username@somaiya.edu',13,3.00,NULL,NULL,3.00,3.00,3.00),(112,889634,'username@somaiya.edu',14,3.00,NULL,NULL,3.00,3.00,3.00),(113,269669,'username@somaiya.edu',1,3.00,NULL,NULL,3.00,3.00,3.00),(114,269669,'username@somaiya.edu',2,NULL,1.00,NULL,1.00,1.00,1.00),(115,269669,'username@somaiya.edu',3,1.00,NULL,1.00,NULL,NULL,1.00),(116,269669,'username@somaiya.edu',4,3.00,NULL,NULL,3.00,3.00,3.00),(117,269669,'username@somaiya.edu',5,1.00,NULL,NULL,1.00,1.00,1.00),(118,269669,'username@somaiya.edu',6,1.00,NULL,NULL,1.00,1.00,1.00),(119,269669,'username@somaiya.edu',7,2.00,NULL,NULL,2.00,2.00,2.00),(120,269669,'username@somaiya.edu',8,1.00,NULL,NULL,1.00,1.00,1.00),(121,269669,'username@somaiya.edu',9,1.00,NULL,NULL,1.00,1.00,1.00),(122,269669,'username@somaiya.edu',10,3.00,NULL,NULL,3.00,3.00,3.00),(123,269669,'username@somaiya.edu',11,2.00,NULL,NULL,2.00,2.00,2.00),(124,269669,'username@somaiya.edu',12,1.00,NULL,NULL,1.00,1.00,1.00),(125,269669,'username@somaiya.edu',13,1.00,NULL,NULL,1.00,1.00,1.00),(126,269669,'username@somaiya.edu',14,1.00,NULL,NULL,1.00,1.00,1.00),(127,823484,'username@somaiya.edu',1,2.00,NULL,NULL,2.00,2.00,2.00),(128,823484,'username@somaiya.edu',2,NULL,1.00,NULL,1.00,1.00,1.00),(129,823484,'username@somaiya.edu',3,1.00,NULL,1.00,NULL,NULL,1.00),(130,823484,'username@somaiya.edu',4,2.00,NULL,NULL,2.00,2.00,2.00),(131,823484,'username@somaiya.edu',5,1.00,NULL,NULL,1.00,1.00,1.00),(132,823484,'username@somaiya.edu',6,1.00,NULL,NULL,1.00,1.00,1.00),(133,823484,'username@somaiya.edu',7,2.00,NULL,NULL,2.00,2.00,2.00),(134,823484,'username@somaiya.edu',8,1.00,NULL,NULL,1.00,1.00,1.00),(135,823484,'username@somaiya.edu',9,1.00,NULL,NULL,1.00,1.00,1.00),(136,823484,'username@somaiya.edu',10,2.00,NULL,NULL,2.00,2.00,2.00),(137,823484,'username@somaiya.edu',11,2.00,NULL,NULL,2.00,2.00,2.00),(138,823484,'username@somaiya.edu',12,1.00,NULL,NULL,1.00,1.00,1.00),(139,823484,'username@somaiya.edu',13,1.00,NULL,NULL,1.00,1.00,1.00),(140,823484,'username@somaiya.edu',14,1.00,NULL,NULL,1.00,1.00,1.00),(141,275896,'chaitanya.katkar@somaiya.edu',1,3.00,NULL,NULL,3.00,3.00,3.00),(142,275896,'chaitanya.katkar@somaiya.edu',2,NULL,1.00,NULL,1.00,1.00,1.00),(143,275896,'chaitanya.katkar@somaiya.edu',3,2.00,NULL,2.00,NULL,NULL,2.00),(144,275896,'chaitanya.katkar@somaiya.edu',4,3.00,NULL,NULL,3.00,3.00,3.00),(145,275896,'chaitanya.katkar@somaiya.edu',5,1.00,NULL,NULL,1.00,1.00,1.00),(146,275896,'chaitanya.katkar@somaiya.edu',6,1.00,NULL,NULL,1.00,1.00,1.00),(147,275896,'chaitanya.katkar@somaiya.edu',7,3.00,NULL,NULL,3.00,3.00,3.00),(148,275896,'chaitanya.katkar@somaiya.edu',8,2.00,NULL,NULL,2.00,2.00,2.00),(149,275896,'chaitanya.katkar@somaiya.edu',9,2.00,NULL,NULL,2.00,2.00,2.00),(150,275896,'chaitanya.katkar@somaiya.edu',10,3.00,NULL,NULL,3.00,3.00,3.00),(151,275896,'chaitanya.katkar@somaiya.edu',11,3.00,NULL,NULL,3.00,3.00,3.00),(152,275896,'chaitanya.katkar@somaiya.edu',12,1.00,NULL,NULL,1.00,1.00,1.00),(153,275896,'chaitanya.katkar@somaiya.edu',13,2.00,NULL,NULL,2.00,2.00,2.00),(154,275896,'chaitanya.katkar@somaiya.edu',14,3.00,NULL,NULL,3.00,3.00,3.00);
/*!40000 ALTER TABLE `satw` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `satwavg`
--

DROP TABLE IF EXISTS `satwavg`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `satwavg` (
  `id` int NOT NULL AUTO_INCREMENT,
  `common_id` int DEFAULT NULL,
  `lo1` decimal(10,2) DEFAULT NULL,
  `lo2` decimal(10,2) DEFAULT NULL,
  `lo3` decimal(10,2) DEFAULT NULL,
  `lo4` decimal(10,2) DEFAULT NULL,
  `lo5` decimal(10,2) DEFAULT NULL,
  `lo6` decimal(10,2) DEFAULT NULL,
  `username` varchar(255) DEFAULT NULL,
  `avg_row` decimal(10,2) GENERATED ALWAYS AS (((((((`lo1` + `lo2`) + `lo3`) + `lo4`) + `lo5`) + `lo6`) / 6)) VIRTUAL,
  `subject_name` varchar(255) DEFAULT NULL,
  `department_id` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `common_id` (`common_id`)
) ENGINE=InnoDB AUTO_INCREMENT=115 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `satwavg`
--

LOCK TABLES `satwavg` WRITE;
/*!40000 ALTER TABLE `satwavg` DISABLE KEYS */;
INSERT INTO `satwavg` (`id`, `common_id`, `lo1`, `lo2`, `lo3`, `lo4`, `lo5`, `lo6`, `username`, `subject_name`, `department_id`) VALUES (1,210590,2.54,1.00,3.00,2.38,2.38,2.43,'username@somaiya.edu','Engineering Mathematics II',5),(13,273285,2.23,1.00,2.00,2.15,2.15,2.14,'chaitanya.katkar@somaiya.edu','Engineering Mathematics II',5),(19,556951,2.54,1.00,3.00,2.38,2.38,2.43,'chaitanya.katkar@somaiya.edu','Engineering Mathematics I',5),(25,560340,2.54,1.00,3.00,2.38,2.38,2.43,'chaitanya.katkar@somaiya.edu','Engineering Mathematics II',5),(31,2183,2.54,1.00,3.00,2.38,2.38,2.43,'username@somaiya.edu','Engineering Mathematics II',5),(37,30949,1.62,1.00,1.00,1.62,1.62,1.57,'chaitanya.katkar@somaiya.edu','Digital VLSI Design',4),(79,747336,1.62,1.00,1.00,1.62,1.62,1.57,'username@somaiya.edu','Engineering Mathematics II',5),(85,889634,2.54,1.00,3.00,2.38,2.38,2.43,'username@somaiya.edu','Engineering Mathematics II',5),(91,269669,1.62,1.00,1.00,1.62,1.62,1.57,'username@somaiya.edu','Engineering Mathematics II',5),(97,823484,1.38,1.00,1.00,1.38,1.38,1.36,'username@somaiya.edu','Engineering Mathematics II',5),(109,275896,2.23,1.00,2.00,2.15,2.15,2.14,'chaitanya.katkar@somaiya.edu','Engineering Mathematics I',5);
/*!40000 ALTER TABLE `satwavg` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tt1`
--

DROP TABLE IF EXISTS `tt1`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tt1` (
  `id` int NOT NULL AUTO_INCREMENT,
  `percentageQ1` float DEFAULT NULL,
  `percentageQ2` float DEFAULT NULL,
  `percentageQ3` float DEFAULT NULL,
  `percentageQ4` int DEFAULT NULL,
  `percentageQ5` int DEFAULT NULL,
  `levelQ1` int DEFAULT NULL,
  `levelQ2` int DEFAULT NULL,
  `levelQ3` int DEFAULT NULL,
  `levelQ4` int DEFAULT NULL,
  `levelQ5` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=195 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tt1`
--

LOCK TABLES `tt1` WRITE;
/*!40000 ALTER TABLE `tt1` DISABLE KEYS */;
INSERT INTO `tt1` VALUES (60,0,10,30,30,20,1,1,1,1,1),(61,0,10,30,30,20,1,1,1,1,1),(62,0,0,0,0,NULL,1,1,1,1,NULL),(63,0,0,0,0,NULL,1,1,1,1,NULL),(64,0,0,0,0,NULL,1,1,1,1,NULL),(65,100,0,0,0,NULL,3,1,1,1,NULL),(66,100,0,100,0,NULL,3,1,3,1,NULL),(67,100,0,100,0,NULL,3,1,3,1,NULL),(68,100,0,100,0,NULL,3,1,3,1,NULL),(69,100,0,100,0,NULL,3,1,3,1,NULL),(70,100,0,0,0,NULL,3,1,1,1,NULL),(71,100,0,0,0,NULL,3,1,1,1,NULL),(72,100,100,0,0,NULL,3,3,1,1,NULL),(73,100,100,0,0,NULL,3,3,1,1,NULL),(74,100,100,0,0,NULL,3,3,1,1,NULL),(75,100,100,0,0,NULL,3,3,1,1,NULL),(76,100,100,0,0,NULL,3,3,1,1,NULL),(77,100,100,0,0,NULL,3,3,1,1,NULL),(78,100,100,0,0,NULL,3,3,1,1,NULL),(79,100,100,0,0,NULL,3,3,1,1,NULL),(80,100,100,0,0,NULL,3,3,1,1,NULL),(81,100,100,0,0,NULL,3,3,1,1,NULL),(82,100,100,0,0,NULL,3,3,1,1,NULL),(83,100,100,0,0,NULL,3,3,1,1,NULL),(84,100,100,0,0,NULL,3,3,1,1,NULL),(85,100,100,0,0,NULL,3,3,1,1,NULL),(86,100,100,100,0,NULL,3,3,3,1,NULL),(87,100,100,100,0,NULL,3,3,3,1,NULL),(88,100,100,100,0,NULL,3,3,3,1,NULL),(89,100,100,100,0,NULL,3,3,3,1,NULL),(90,100,100,100,0,NULL,3,3,3,1,NULL),(91,100,100,100,0,NULL,3,3,3,1,NULL),(92,100,100,0,0,NULL,3,3,1,1,NULL),(93,100,100,0,0,NULL,3,3,1,1,NULL),(94,100,100,0,0,NULL,3,3,1,1,NULL),(95,100,100,0,0,NULL,3,3,1,1,NULL),(96,100,100,0,0,NULL,3,3,1,1,NULL),(97,100,100,0,0,NULL,3,3,1,1,NULL),(98,100,100,0,0,NULL,3,3,1,1,NULL),(99,100,100,0,0,NULL,3,3,1,1,NULL),(100,100,100,0,0,NULL,3,3,1,1,NULL),(101,100,100,0,0,NULL,3,3,1,1,NULL),(102,100,100,0,0,NULL,3,3,1,1,NULL),(103,100,100,0,0,NULL,3,3,1,1,NULL),(104,100,100,0,0,NULL,3,3,1,1,NULL),(105,100,100,0,0,NULL,3,3,1,1,NULL),(106,100,100,70,70,NULL,3,3,2,3,NULL),(107,0,10,0,0,NULL,1,1,1,1,NULL),(108,0,10,0,0,NULL,1,1,1,1,NULL),(109,0,10,0,0,NULL,1,1,1,1,NULL),(110,0,10,0,0,NULL,1,1,1,1,NULL),(111,0,10,0,0,NULL,1,1,1,1,NULL),(112,0,10,0,0,NULL,1,1,1,1,NULL),(113,0,10,0,0,NULL,1,1,1,1,NULL),(114,0,10,0,0,NULL,1,1,1,1,NULL),(115,0,10,0,0,NULL,1,1,1,1,NULL),(116,0,10,0,0,NULL,1,1,1,1,NULL),(117,0,10,0,0,NULL,1,1,1,1,NULL),(118,0,10,0,0,NULL,1,1,1,1,NULL),(119,0,10,0,0,NULL,1,1,1,1,NULL),(120,0,10,0,0,NULL,1,1,1,1,NULL),(121,0,10,0,0,NULL,1,1,1,1,NULL),(122,0,10,0,0,NULL,1,1,1,1,NULL),(123,0,0,0,0,NULL,1,1,1,1,NULL),(124,0,0,0,0,NULL,1,1,1,1,NULL),(125,0,0,0,0,NULL,1,1,1,1,NULL),(126,0,0,0,0,NULL,1,1,1,1,NULL),(127,0,0,0,0,NULL,1,1,1,1,NULL),(128,0,0,0,0,NULL,1,1,1,1,NULL),(129,0,0,0,0,NULL,1,1,1,1,NULL),(130,0,0,0,0,NULL,1,1,1,1,NULL),(131,0,0,0,0,NULL,1,1,1,1,NULL),(132,0,0,0,0,NULL,1,1,1,1,NULL),(133,0,0,0,0,NULL,1,1,1,1,NULL),(134,0,0,0,0,NULL,1,1,1,1,NULL),(135,0,0,0,0,NULL,1,1,1,1,NULL),(136,0,0,0,0,NULL,1,1,1,1,NULL),(137,0,0,0,0,NULL,1,1,1,1,NULL),(138,0,0,0,0,NULL,1,1,1,1,NULL),(139,0,0,0,0,NULL,1,1,1,1,NULL),(140,0,0,0,0,NULL,1,1,1,1,NULL),(141,0,0,0,0,NULL,1,1,1,1,NULL),(142,0,0,0,0,NULL,1,1,1,1,NULL),(143,0,0,0,0,NULL,1,1,1,1,NULL),(144,0,0,0,0,NULL,1,1,1,1,NULL),(145,100,100,100,100,NULL,3,3,3,3,NULL),(146,0,0,0,0,NULL,1,1,1,1,NULL),(147,100,100,100,100,NULL,3,3,3,3,NULL),(148,0,0,0,0,NULL,1,1,1,1,NULL),(149,100,100,100,100,NULL,3,3,3,3,NULL),(150,0,0,0,0,NULL,1,1,1,1,NULL),(151,100,100,100,100,NULL,3,3,3,3,NULL),(152,0,0,0,0,NULL,1,1,1,1,NULL),(153,0,0,0,0,NULL,1,1,1,1,NULL),(154,0,0,0,0,NULL,1,1,1,1,NULL),(155,0,0,0,0,NULL,1,1,1,1,NULL),(156,100,100,100,100,NULL,3,3,3,3,NULL),(157,0,0,0,0,NULL,1,1,1,1,NULL),(158,100,100,100,100,NULL,3,3,3,3,NULL),(159,0,0,0,0,NULL,1,1,1,1,NULL),(160,100,100,100,100,NULL,3,3,3,3,NULL),(161,0,0,0,0,NULL,1,1,1,1,NULL),(162,0,0,0,0,NULL,1,1,1,1,NULL),(163,0,0,0,0,NULL,1,1,1,1,NULL),(164,100,100,100,100,NULL,3,3,3,3,NULL),(165,100,100,100,100,NULL,3,3,3,3,NULL),(166,100,100,100,100,NULL,3,3,3,3,NULL),(167,100,100,100,100,NULL,3,3,3,3,NULL),(168,100,100,100,100,NULL,3,3,3,3,NULL),(169,100,100,100,100,NULL,3,3,3,3,NULL),(170,100,100,100,100,NULL,3,3,3,3,NULL),(171,100,100,100,100,NULL,3,3,3,3,NULL),(172,100,100,100,100,NULL,3,3,3,3,NULL),(173,100,100,70,70,NULL,3,3,3,3,NULL),(174,0,0,0,0,NULL,1,1,1,1,NULL),(175,100,100,100,100,NULL,3,3,3,3,NULL),(176,100,100,100,100,NULL,3,3,3,3,NULL),(177,0,0,0,0,NULL,1,1,1,1,NULL),(178,0,0,0,0,NULL,1,1,1,1,NULL),(179,0,0,0,0,NULL,1,1,1,1,NULL),(180,100,100,100,100,NULL,3,3,3,3,NULL),(181,0,0,0,0,NULL,1,1,1,1,NULL),(182,100,100,100,100,NULL,3,3,3,3,NULL),(183,0,0,0,0,NULL,1,1,1,1,NULL),(184,0,0,0,0,NULL,1,1,1,1,NULL),(185,0,0,0,0,NULL,1,1,1,1,NULL),(186,0,0,0,0,NULL,1,1,1,1,NULL),(187,100,100,70,70,NULL,3,3,3,3,NULL),(188,100,100,70,70,NULL,3,3,3,3,NULL),(189,100,100,70,70,NULL,3,3,3,3,NULL),(190,0,0,0,0,NULL,1,1,1,1,NULL),(191,100,100,100,100,NULL,3,3,3,3,NULL),(192,0,0,0,0,NULL,1,1,1,1,NULL),(193,100,100,100,100,NULL,3,3,3,3,NULL),(194,0,0,0,0,NULL,1,1,1,1,NULL);
/*!40000 ALTER TABLE `tt1` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2024-08-06  2:02:47
