CREATE DATABASE  IF NOT EXISTS `ngs` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `ngs`;
-- MySQL dump 10.13  Distrib 8.0.38, for Win64 (x86_64)
--
-- Host: localhost    Database: ngs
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
-- Table structure for table `posts`
--

DROP TABLE IF EXISTS `posts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `posts` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `image_url` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `posts`
--

LOCK TABLES `posts` WRITE;
/*!40000 ALTER TABLE `posts` DISABLE KEYS */;
INSERT INTO `posts` VALUES (1,'Hello World','Hello this is a paragraph \r\n(A) Books: Our best friends\r\nOur choice of books reflects our personality and our intellect. Books tell us about new things and enrich our knowledge. They open the doors to a beautiful world and quicken our imagination. They give us company and drive away our boredom. They are friends to the ones who are lonely. They also act as companions to the deserted. They brighten our lives by giving joy to the ones who are joyless and give happiness and pleasure. Books are our true friends because they make us better, wiser and happier.','uploads/images.jpg','2024-07-23 03:46:50'),(2,'Books','(A) Books: Our best friends\r\nOur choice of books reflects our personality and our intellect. Books tell us about new things and enrich our knowledge. They open the doors to a beautiful world and quicken our imagination. They give us company and drive away our boredom. They are friends to the ones who are lonely. They also act as companions to the deserted. They brighten our lives by giving joy to the ones who are joyless and give happiness and pleasure. Books are our true friends because they make us better, wiser and happier.','uploads/images.jpg','2024-07-23 03:48:36'),(3,'H','H','','2024-07-23 03:49:45'),(4,'H','H','','2024-07-23 03:50:47'),(5,'H','H','','2024-07-23 03:52:21'),(6,'H','H','','2024-07-23 03:54:32'),(7,'H','H','','2024-07-23 03:56:21'),(8,'H','H','','2024-07-23 03:57:17'),(9,'H','<h4 style=\"box-sizing: border-box; font-family: georgia, times-new-roman, serif; font-size: 18px; letter-spacing: -0.5px; line-height: 28px; font-weight: 400; overflow: auto hidden; background-color: rgb(239, 250, 227);\"><span style=\"box-sizing: border-box;\"><b>(A) Books: Our best friends</b></span></h4><h4 style=\"box-sizing: border-box; font-family: georgia, times-new-roman, serif; font-size: 18px; letter-spacing: -0.5px; line-height: 28px; font-weight: 400; overflow: auto hidden; background-color: rgb(239, 250, 227);\"><span style=\"box-sizing: border-box;\"><i>Our choice of books reflects our personality and our intellect.&nbsp;</i><u>Books tell us about new things and enrich our knowledge.&nbsp;</u>They open the doors to a beautiful world and quicken our imagination. They give us company and drive away our boredom. They are friends to the ones who are lonely. They also act as companions to the deserted. They brighten our lives by giving joy to the ones who are joyless and give happiness and pleasure. Books are our true friends because they make us better, wiser and happier.</span></h4>','uploads/images.jpg','2024-07-23 03:58:05'),(10,'H','<h4 style=\"box-sizing: border-box; font-family: georgia, times-new-roman, serif; font-size: 18px; letter-spacing: -0.5px; line-height: 28px; font-weight: 400; overflow: auto hidden; background-color: rgb(239, 250, 227);\"><span style=\"box-sizing: border-box;\"><b>(A) Books: Our best friends</b></span></h4><h4 style=\"box-sizing: border-box; font-family: georgia, times-new-roman, serif; font-size: 18px; letter-spacing: -0.5px; line-height: 28px; font-weight: 400; overflow: auto hidden; background-color: rgb(239, 250, 227);\"><span style=\"box-sizing: border-box;\"><i>Our choice of books reflects our personality and our intellect.&nbsp;</i><u>Books tell us about new things and enrich our knowledge.&nbsp;</u>They open the doors to a beautiful world and quicken our imagination. They give us company and drive away our boredom. They are friends to the ones who are lonely. They also act as companions to the deserted. They brighten our lives by giving joy to the ones who are joyless and give happiness and pleasure. Books are our true friends because they make us better, wiser and happier.</span></h4>','uploads/images.jpg','2024-07-23 03:58:56'),(11,'H','<div><font face=\"georgia, times-new-roman, serif\"><span style=\"font-size: 18px; letter-spacing: -0.5px;\">Books: Our best friends</span></font></div><div><font face=\"georgia, times-new-roman, serif\"><span style=\"font-size: 18px; letter-spacing: -0.5px;\">Our choice of books reflects our personality and our intellect. Books tell us about new things and enrich our knowledge. They open the doors to a beautiful world and quicken our imagination. They give us company and drive away our boredom. They are friends to the ones who are lonely. They also act as companions to the deserted. They brighten our lives by giving joy to the ones who are joyless and give happiness and pleasure. Books are our true friends because they make us better, wiser and happier</span></font></div>','uploads/images.jpg','2024-07-23 04:47:26'),(12,'H','<div><b>Books: Our best friends</b></div><div><i>Our choice of books reflects our personality and our intellect. Books tell us about new things and enrich our knowledge.</i>They open the doors to a beautiful world and quicken our imagination. They give us company and drive away our boredom. They are friends to the ones who are lonely. They also act as companions to the deserted. They brighten our lives by giving joy to the ones who are joyless and give happiness and pleasure. Books are our true friends because they make us better, wiser and happier</div>','uploads/images.jpg','2024-07-23 04:51:42');
/*!40000 ALTER TABLE `posts` ENABLE KEYS */;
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
  `password_hashed` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_email` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=38 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (7,'admin@somaiya.edu','$2y$10$wxOKSdtA/CzSbfv6TTl5puwx/m7PewH.LBhytbfemq57OhhI8HJX.',1),(8,'username@somaiya.edu','$2y$10$1nIJxu6/aR18tdMqrMAleOgrVk2Rbv1uQ.or0cf6YUVTnUQFFwzk6',1),(13,'john@somaiya.edu','$2y$10$OlHueNkr/fI7EUKektp0YuuwequW3P2QjQpqIU3.8HFkVhrKBjN0a',1),(37,'username1@somaiya.edu','$2y$10$fnMvNYoqZTO.dgwi2hw0s.PenRAsggKzYTLQdB1FyV7En/uSz7SoO',0);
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

-- Dump completed on 2024-07-25 23:50:48
CREATE DATABASE  IF NOT EXISTS `coponew` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `coponew`;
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
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `departments`
--

LOCK TABLES `departments` WRITE;
/*!40000 ALTER TABLE `departments` DISABLE KEYS */;
INSERT INTO `departments` VALUES (1,'COMPS'),(2,'AIDS'),(3,'IT'),(4,'EXTC'),(5,'BSH');
/*!40000 ALTER TABLE `departments` ENABLE KEYS */;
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
  CONSTRAINT `subjects_ibfk_1` FOREIGN KEY (`semester_id`) REFERENCES `semesters` (`semester_id`),
  CONSTRAINT `subjects_ibfk_2` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `subjects`
--

LOCK TABLES `subjects` WRITE;
/*!40000 ALTER TABLE `subjects` DISABLE KEYS */;
INSERT INTO `subjects` VALUES (6,'Engineering Physics',2,5),(7,'IoT',4,1),(8,'Signals',4,4),(9,'Signals1',5,4),(12,'Computer Programming',2,5);
/*!40000 ALTER TABLE `subjects` ENABLE KEYS */;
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
  `Name` varchar(50) DEFAULT NULL,
  `semester` int DEFAULT NULL,
  `department_id` int DEFAULT NULL,
  `subjects` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_email` (`username`),
  KEY `fk_department_id` (`department_id`),
  CONSTRAINT `fk_department_id` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=42 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (39,'admin@somaiya.edu','$2y$10$PsXIyG7nAhFIG0.6eFv2juN29voAohzy7FUFyIV2Pme7VwQMTfbdy',NULL,NULL,NULL,NULL),(40,'username@somaiya.edu','$2y$10$w8/arHGJXW89pk3B2Z9ptOLHz7vK0.v5fuFA/NRIJogPNuz0l2rFu',NULL,NULL,NULL,NULL),(41,'username1@somaiya.edu','$2y$10$HfhI1hZw9ICAX.zTQ1y/z.8sE.RRB.ApB8EMK7It6xfmrOozrqa.O',NULL,NULL,NULL,NULL);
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

-- Dump completed on 2024-07-25 23:50:48
CREATE DATABASE  IF NOT EXISTS `coposave_data` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `coposave_data`;
-- MySQL dump 10.13  Distrib 8.0.38, for Win64 (x86_64)
--
-- Host: localhost    Database: coposave_data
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
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=669 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `co_levels`
--

LOCK TABLES `co_levels` WRITE;
/*!40000 ALTER TABLE `co_levels` DISABLE KEYS */;
INSERT INTO `co_levels` VALUES (224,780524,'CO1',1,NULL,1,1,'2024-07-22 19:01:32',1.00),(225,780524,'CO2',1,NULL,1,1,'2024-07-22 19:01:32',1.00),(226,780524,'CO3',1,NULL,1,1,'2024-07-22 19:01:32',1.00),(227,780524,'CO4',NULL,3,1,1,'2024-07-22 19:01:51',1.67),(228,780524,'CO5',NULL,3,1,1,'2024-07-22 19:01:51',1.67),(229,780524,'CO6',NULL,3,1,1,'2024-07-22 19:01:51',1.67),(230,304471,'CO1',1,NULL,2,3,'2024-07-22 19:15:18',2.00),(231,304471,'CO2',1,NULL,2,3,'2024-07-22 19:15:18',2.00),(232,304471,'CO3',1,NULL,2,3,'2024-07-22 19:15:18',2.00),(233,304471,'CO4',NULL,3,2,3,'2024-07-22 19:15:31',2.67),(234,304471,'CO5',NULL,3,2,3,'2024-07-22 19:15:31',2.67),(235,304471,'CO6',NULL,3,2,3,'2024-07-22 19:15:31',2.67),(236,57115,'CO1',1,NULL,3,3,'2024-07-22 19:25:12',2.33),(237,57115,'CO2',1,NULL,3,3,'2024-07-22 19:25:12',2.33),(238,57115,'CO3',1,NULL,3,3,'2024-07-22 19:25:12',2.33),(239,57115,'CO4',NULL,3,3,3,'2024-07-22 19:25:23',3.00),(240,57115,'CO5',NULL,3,3,3,'2024-07-22 19:25:23',3.00),(241,57115,'CO6',NULL,3,3,3,'2024-07-22 19:25:23',3.00),(257,574185,'CO1',3,NULL,3,3,'2024-07-22 20:11:25',3.00),(258,574185,'CO2',3,NULL,3,3,'2024-07-22 20:11:25',3.00),(259,574185,'CO3',3,NULL,3,3,'2024-07-22 20:11:25',3.00),(260,574185,'CO4',NULL,3,1,3,'2024-07-22 20:11:36',2.33),(261,574185,'CO5',NULL,3,1,3,'2024-07-22 20:11:36',2.33),(262,574185,'CO6',NULL,3,1,3,'2024-07-22 20:11:36',2.33),(263,450104,'CO1',3,NULL,3,3,'2024-07-22 20:34:11',3.00),(264,450104,'CO2',3,NULL,3,3,'2024-07-22 20:34:11',3.00),(265,450104,'CO3',3,NULL,3,3,'2024-07-22 20:34:11',3.00),(266,450104,'CO4',NULL,3,1,3,'2024-07-22 20:34:22',2.33),(267,450104,'CO5',NULL,3,1,3,'2024-07-22 20:34:22',2.33),(268,450104,'CO6',NULL,3,1,3,'2024-07-22 20:34:22',2.33),(269,714974,'CO1',3,NULL,3,3,'2024-07-22 20:35:41',3.00),(270,714974,'CO2',3,NULL,3,3,'2024-07-22 20:35:41',3.00),(271,714974,'CO3',3,NULL,3,3,'2024-07-22 20:35:41',3.00),(272,714974,'CO4',NULL,3,1,3,'2024-07-22 20:36:09',2.33),(273,714974,'CO5',NULL,3,1,3,'2024-07-22 20:36:09',2.33),(274,714974,'CO6',NULL,3,1,3,'2024-07-22 20:36:09',2.33),(275,68584,'CO1',3,NULL,1,1,'2024-07-23 08:01:17',1.67),(276,68584,'CO2',3,NULL,1,1,'2024-07-23 08:01:17',1.67),(277,68584,'CO3',3,NULL,1,1,'2024-07-23 08:01:17',1.67),(278,68584,'CO4',NULL,1,3,1,'2024-07-23 08:01:59',1.67),(279,68584,'CO5',NULL,1,3,1,'2024-07-23 08:01:59',1.67),(280,68584,'CO6',NULL,1,3,1,'2024-07-23 08:01:59',1.67),(281,995416,'CO1',3,NULL,NULL,NULL,'2024-07-23 09:00:28',3.00),(282,995416,'CO2',3,NULL,NULL,NULL,'2024-07-23 09:00:28',3.00),(283,995416,'CO3',3,NULL,NULL,NULL,'2024-07-23 09:00:28',3.00),(284,838912,'CO1',3,NULL,1,1,'2024-07-23 09:00:43',1.67),(285,838912,'CO2',3,NULL,1,1,'2024-07-23 09:00:43',1.67),(286,838912,'CO3',3,NULL,1,1,'2024-07-23 09:00:43',1.67),(287,838912,'CO4',NULL,1,NULL,1,'2024-07-23 09:01:33',1.00),(288,838912,'CO5',NULL,1,NULL,1,'2024-07-23 09:01:33',1.00),(289,838912,'CO6',NULL,1,NULL,1,'2024-07-23 09:01:33',1.00),(290,838912,'CO4',NULL,1,NULL,1,'2024-07-23 09:02:28',1.00),(291,838912,'CO5',NULL,1,NULL,1,'2024-07-23 09:02:28',1.00),(292,838912,'CO6',NULL,1,NULL,1,'2024-07-23 09:02:28',1.00),(293,838912,'CO4',NULL,1,NULL,NULL,'2024-07-23 09:03:24',1.00),(294,838912,'CO5',NULL,1,NULL,NULL,'2024-07-23 09:03:24',1.00),(295,838912,'CO6',NULL,1,NULL,NULL,'2024-07-23 09:03:24',1.00),(296,338285,'CO1',3,NULL,NULL,NULL,'2024-07-23 09:03:30',3.00),(297,338285,'CO2',3,NULL,NULL,NULL,'2024-07-23 09:03:30',3.00),(298,338285,'CO3',3,NULL,NULL,NULL,'2024-07-23 09:03:30',3.00),(299,807220,'CO1',1,NULL,1,1,'2024-07-23 09:03:54',1.00),(300,807220,'CO2',1,NULL,1,1,'2024-07-23 09:03:54',1.00),(301,807220,'CO3',1,NULL,1,1,'2024-07-23 09:03:54',1.00),(302,807220,'CO4',NULL,3,3,1,'2024-07-23 09:04:10',2.33),(303,807220,'CO5',NULL,3,3,1,'2024-07-23 09:04:10',2.33),(304,807220,'CO6',NULL,3,3,1,'2024-07-23 09:04:10',2.33),(305,941574,'CO1',1,NULL,NULL,NULL,'2024-07-23 12:14:28',1.00),(306,941574,'CO2',1,NULL,NULL,NULL,'2024-07-23 12:14:28',1.00),(307,941574,'CO3',1,NULL,NULL,NULL,'2024-07-23 12:14:28',1.00),(308,89994,'CO1',1,NULL,NULL,NULL,'2024-07-23 12:14:31',1.00),(309,89994,'CO2',1,NULL,NULL,NULL,'2024-07-23 12:14:31',1.00),(310,89994,'CO3',1,NULL,NULL,NULL,'2024-07-23 12:14:31',1.00),(311,109981,'CO1',1,NULL,NULL,NULL,'2024-07-23 12:14:35',1.00),(312,109981,'CO2',1,NULL,NULL,NULL,'2024-07-23 12:14:35',1.00),(313,109981,'CO3',1,NULL,NULL,NULL,'2024-07-23 12:14:35',1.00),(314,170977,'CO1',1,NULL,1,1,'2024-07-23 12:14:38',1.00),(315,170977,'CO2',1,NULL,1,1,'2024-07-23 12:14:38',1.00),(316,170977,'CO3',1,NULL,1,1,'2024-07-23 12:14:38',1.00),(317,170977,'CO4',NULL,3,1,1,'2024-07-23 12:17:03',1.67),(318,170977,'CO5',NULL,3,1,1,'2024-07-23 12:17:03',1.67),(319,170977,'CO6',NULL,3,1,1,'2024-07-23 12:17:03',1.67),(320,170977,'CO4',NULL,3,1,1,'2024-07-23 12:17:47',1.67),(321,170977,'CO5',NULL,3,1,1,'2024-07-23 12:17:48',1.67),(322,170977,'CO6',NULL,3,1,1,'2024-07-23 12:17:48',1.67),(323,170977,'CO4',NULL,3,1,1,'2024-07-23 12:19:59',1.67),(324,170977,'CO5',NULL,3,1,1,'2024-07-23 12:19:59',1.67),(325,170977,'CO6',NULL,3,1,1,'2024-07-23 12:19:59',1.67),(326,754752,'CO1',1,NULL,1,1,'2024-07-23 12:23:54',1.00),(327,754752,'CO2',1,NULL,1,1,'2024-07-23 12:23:54',1.00),(328,754752,'CO3',1,NULL,1,1,'2024-07-23 12:23:54',1.00),(329,754752,'CO4',NULL,3,1,1,'2024-07-23 12:24:12',1.67),(330,754752,'CO5',NULL,3,1,1,'2024-07-23 12:24:12',1.67),(331,754752,'CO6',NULL,3,1,1,'2024-07-23 12:24:12',1.67),(332,931313,'CO1',1,NULL,1,1,'2024-07-23 12:24:54',1.00),(333,931313,'CO2',1,NULL,1,1,'2024-07-23 12:24:54',1.00),(334,931313,'CO3',1,NULL,1,1,'2024-07-23 12:24:54',1.00),(335,931313,'CO4',NULL,1,1,1,'2024-07-23 12:25:19',1.00),(336,931313,'CO5',NULL,1,1,1,'2024-07-23 12:25:19',1.00),(337,931313,'CO6',NULL,1,1,1,'2024-07-23 12:25:19',1.00),(338,432558,'CO1',1,NULL,1,1,'2024-07-23 12:31:00',1.00),(339,432558,'CO2',1,NULL,1,1,'2024-07-23 12:31:00',1.00),(340,432558,'CO3',1,NULL,1,1,'2024-07-23 12:31:00',1.00),(341,432558,'CO4',NULL,3,1,1,'2024-07-23 12:33:00',1.67),(342,432558,'CO5',NULL,3,1,1,'2024-07-23 12:33:00',1.67),(343,432558,'CO6',NULL,3,1,1,'2024-07-23 12:33:00',1.67),(645,927848,'CO1',1,NULL,1,1,'2024-07-25 17:28:52',1.00),(646,927848,'CO2',1,NULL,1,1,'2024-07-25 17:28:52',1.00),(647,927848,'CO3',1,NULL,1,1,'2024-07-25 17:28:52',1.00),(648,927848,'CO4',NULL,3,3,1,'2024-07-25 17:29:09',2.33),(649,927848,'CO5',NULL,3,3,1,'2024-07-25 17:29:09',2.33),(650,927848,'CO6',NULL,3,3,1,'2024-07-25 17:29:09',2.33),(651,717573,'CO1',1,NULL,1,1,'2024-07-25 17:36:00',1.00),(652,717573,'CO2',1,NULL,1,1,'2024-07-25 17:36:00',1.00),(653,717573,'CO3',1,NULL,1,1,'2024-07-25 17:36:00',1.00),(654,717573,'CO4',NULL,3,3,1,'2024-07-25 17:36:20',2.33),(655,717573,'CO5',NULL,3,3,1,'2024-07-25 17:36:20',2.33),(656,717573,'CO6',NULL,3,3,1,'2024-07-25 17:36:20',2.33),(657,155733,'CO1',1,NULL,1,1,'2024-07-25 17:53:08',1.00),(658,155733,'CO2',1,NULL,1,1,'2024-07-25 17:53:08',1.00),(659,155733,'CO3',1,NULL,1,1,'2024-07-25 17:53:08',1.00),(660,155733,'CO4',NULL,3,3,1,'2024-07-25 17:53:28',2.33),(661,155733,'CO5',NULL,3,3,1,'2024-07-25 17:53:28',2.33),(662,155733,'CO6',NULL,3,3,1,'2024-07-25 17:53:28',2.33),(663,213304,'CO1',1,NULL,1,1,'2024-07-25 17:56:37',1.00),(664,213304,'CO2',1,NULL,1,1,'2024-07-25 17:56:37',1.00),(665,213304,'CO3',1,NULL,1,1,'2024-07-25 17:56:37',1.00),(666,213304,'CO4',NULL,3,3,1,'2024-07-25 17:56:54',2.33),(667,213304,'CO5',NULL,3,3,1,'2024-07-25 17:56:54',2.33),(668,213304,'CO6',NULL,3,3,1,'2024-07-25 17:56:54',2.33);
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
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=37 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `co_levelsese`
--

LOCK TABLES `co_levelsese` WRITE;
/*!40000 ALTER TABLE `co_levelsese` DISABLE KEYS */;
INSERT INTO `co_levelsese` VALUES (1,784338,'CO1',2,2,1,1,'2024-07-25 15:48:08',1.50),(2,784338,'CO2',3,1,2,2,'2024-07-25 15:48:08',2.00),(3,784338,'CO3',2,1,2,2,'2024-07-25 15:48:08',1.75),(4,784338,'CO4',1,1,NULL,NULL,'2024-07-25 15:48:08',1.00),(5,784338,'CO5',2,1,NULL,NULL,'2024-07-25 15:48:08',1.50),(6,784338,'CO6',2,1,NULL,NULL,'2024-07-25 15:48:08',1.50),(7,26388,'CO1',2,2,1,NULL,'2024-07-25 15:56:46',1.67),(8,26388,'CO2',3,1,2,NULL,'2024-07-25 15:56:46',2.00),(9,26388,'CO3',2,1,2,NULL,'2024-07-25 15:56:46',1.67),(10,26388,'CO4',1,1,NULL,1,'2024-07-25 15:56:46',1.00),(11,26388,'CO5',2,1,NULL,2,'2024-07-25 15:56:46',1.67),(12,26388,'CO6',2,1,NULL,2,'2024-07-25 15:56:46',1.67),(13,30271,'CO1',2,2,1,NULL,'2024-07-25 17:30:06',1.67),(14,30271,'CO2',2,1,2,NULL,'2024-07-25 17:30:06',1.67),(15,30271,'CO3',3,1,2,NULL,'2024-07-25 17:30:06',2.00),(16,30271,'CO4',2,1,NULL,1,'2024-07-25 17:30:06',1.33),(17,30271,'CO5',1,1,NULL,2,'2024-07-25 17:30:06',1.33),(18,30271,'CO6',2,1,NULL,2,'2024-07-25 17:30:06',1.67),(19,717573,'CO1',2,2,1,NULL,'2024-07-25 17:37:48',1.67),(20,717573,'CO2',2,1,2,NULL,'2024-07-25 17:37:48',1.67),(21,717573,'CO3',3,1,2,NULL,'2024-07-25 17:37:48',2.00),(22,717573,'CO4',2,1,NULL,1,'2024-07-25 17:37:48',1.33),(23,717573,'CO5',1,1,NULL,2,'2024-07-25 17:37:48',1.33),(24,717573,'CO6',2,1,NULL,2,'2024-07-25 17:37:48',1.67),(25,155733,'CO1',2,2,1,NULL,'2024-07-25 17:54:22',1.67),(26,155733,'CO2',2,1,2,NULL,'2024-07-25 17:54:22',1.67),(27,155733,'CO3',3,1,2,NULL,'2024-07-25 17:54:22',2.00),(28,155733,'CO4',2,1,NULL,1,'2024-07-25 17:54:22',1.33),(29,155733,'CO5',1,1,NULL,2,'2024-07-25 17:54:22',1.33),(30,155733,'CO6',2,1,NULL,2,'2024-07-25 17:54:22',1.67),(31,213304,'CO1',2,2,1,NULL,'2024-07-25 17:57:36',1.67),(32,213304,'CO2',2,1,2,NULL,'2024-07-25 17:57:36',1.67),(33,213304,'CO3',3,1,2,NULL,'2024-07-25 17:57:36',2.00),(34,213304,'CO4',2,1,NULL,1,'2024-07-25 17:57:36',1.33),(35,213304,'CO5',1,1,NULL,2,'2024-07-25 17:57:36',1.33),(36,213304,'CO6',2,1,NULL,2,'2024-07-25 17:57:36',1.67);
/*!40000 ALTER TABLE `co_levelsese` ENABLE KEYS */;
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

-- Dump completed on 2024-07-25 23:50:48
