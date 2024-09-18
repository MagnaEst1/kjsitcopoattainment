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
-- Table structure for table `subjectyears`
--

DROP TABLE IF EXISTS `subjectyears`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `subjectyears` (
  `ys_id` int NOT NULL AUTO_INCREMENT,
  `year` varchar(255) DEFAULT NULL,
  `subject_id` int DEFAULT NULL,
  PRIMARY KEY (`ys_id`),
  KEY `subject_id` (`subject_id`),
  CONSTRAINT `subjectyears_ibfk_1` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`subject_id`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `subjectyears`
--

LOCK TABLES `subjectyears` WRITE;
/*!40000 ALTER TABLE `subjectyears` DISABLE KEYS */;
INSERT INTO `subjectyears` VALUES (4,'2024-2025',60),(5,'2023-2024',60),(7,'2024-2025',65),(8,'2023-24',43),(9,'2023-24',44),(10,'2023-24',46),(11,'2023-24',48),(12,'2023-24',51),(13,'2024-25',43),(14,'2024-25',44),(15,'2024-25',46),(16,'2024-25',48);
/*!40000 ALTER TABLE `subjectyears` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ysuser`
--

DROP TABLE IF EXISTS `ysuser`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ysuser` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `commonid` varchar(255) NOT NULL,
  `ys_id` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `ysuser_ibfk_1` (`username`),
  KEY `ysuser_ibfk_2` (`commonid`),
  KEY `ysuser_ibfk_3` (`ys_id`),
  CONSTRAINT `ysuser_ibfk_1` FOREIGN KEY (`username`) REFERENCES `users` (`username`) ON DELETE CASCADE,
  CONSTRAINT `ysuser_ibfk_2` FOREIGN KEY (`commonid`) REFERENCES `user_data` (`common_id`) ON DELETE CASCADE,
  CONSTRAINT `ysuser_ibfk_3` FOREIGN KEY (`ys_id`) REFERENCES `subjectyears` (`ys_id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ysuser`
--

LOCK TABLES `ysuser` WRITE;
/*!40000 ALTER TABLE `ysuser` DISABLE KEYS */;
INSERT INTO `ysuser` VALUES (1,'chaitanya.katkar@somaiya.edu','647712',7),(13,'chaitanya.katkar@somaiya.edu','686249',5),(14,'chaitanya.katkar@somaiya.edu','815408',5),(15,'chaitanya.katkar@somaiya.edu','243425',5),(16,'chaitanya.katkar@somaiya.edu','61680',7),(17,'chaitanya.katkar@somaiya.edu','507211',7),(18,'chaitanya.katkar@somaiya.edu','523829',7);
/*!40000 ALTER TABLE `ysuser` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2024-09-18 21:09:41
