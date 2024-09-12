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
-- Table structure for table `attainment_data`
--

DROP TABLE IF EXISTS `attainment_data`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `attainment_data` (
  `commonid` varchar(50) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `co` varchar(10) NOT NULL,
  `prevyr_attainment` varchar(50) DEFAULT NULL,
  `current_attainment` varchar(50) DEFAULT NULL,
  `reason` text,
  PRIMARY KEY (`commonid`,`co`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `attainment_data`
--

LOCK TABLES `attainment_data` WRITE;
/*!40000 ALTER TABLE `attainment_data` DISABLE KEYS */;
INSERT INTO `attainment_data` VALUES ('507211','chaitanya.katkar@somaiya.edu','CO1','0','2.05','A'),('507211','chaitanya.katkar@somaiya.edu','CO2','0','2.16','B'),('507211','chaitanya.katkar@somaiya.edu','CO3','0','2.32','C'),('507211','chaitanya.katkar@somaiya.edu','CO4','0','2.45','D'),('507211','chaitanya.katkar@somaiya.edu','CO5','0','1.79','E'),('507211','chaitanya.katkar@somaiya.edu','CO6','0','2.12','A'),('523829','chaitanya.katkar@somaiya.edu','CO1','1','1.95','A'),('523829','chaitanya.katkar@somaiya.edu','CO2','1','1.95','B'),('523829','chaitanya.katkar@somaiya.edu','CO3','1','2.10','C'),('523829','chaitanya.katkar@somaiya.edu','CO4','1','2.66','D'),('523829','chaitanya.katkar@somaiya.edu','CO5','1','2.00','E'),('523829','chaitanya.katkar@somaiya.edu','CO6','1','2.34','A');
/*!40000 ALTER TABLE `attainment_data` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `co_pso_data`
--

DROP TABLE IF EXISTS `co_pso_data`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `co_pso_data` (
  `commonid` int NOT NULL,
  `co` varchar(255) NOT NULL,
  `po1` int DEFAULT NULL,
  `po2` int DEFAULT NULL,
  `po3` int DEFAULT NULL,
  `po4` int DEFAULT NULL,
  `po5` int DEFAULT NULL,
  `po6` int DEFAULT NULL,
  `po7` int DEFAULT NULL,
  `po8` int DEFAULT NULL,
  `po9` int DEFAULT NULL,
  `po10` int DEFAULT NULL,
  `po11` int DEFAULT NULL,
  `po12` int DEFAULT NULL,
  `pso1` int DEFAULT NULL,
  `pso2` int DEFAULT NULL,
  `pso3` int DEFAULT NULL,
  `sum` int DEFAULT NULL,
  PRIMARY KEY (`commonid`,`co`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `co_pso_data`
--

LOCK TABLES `co_pso_data` WRITE;
/*!40000 ALTER TABLE `co_pso_data` DISABLE KEYS */;
INSERT INTO `co_pso_data` VALUES (523829,'CO1',0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0),(523829,'CO2',0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0),(523829,'CO3',0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0),(523829,'CO4',0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0),(523829,'CO5',0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0),(523829,'CO6',0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0),(736400,'CO1',0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0),(736400,'CO2',0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0),(736400,'CO3',0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0),(736400,'CO4',0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0),(736400,'CO5',0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0),(736400,'CO6',0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0);
/*!40000 ALTER TABLE `co_pso_data` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `coattainment`
--

DROP TABLE IF EXISTS `coattainment`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `coattainment` (
  `id` int NOT NULL AUTO_INCREMENT,
  `CO` varchar(50) NOT NULL,
  `username` varchar(255) DEFAULT NULL,
  `commonid` int NOT NULL,
  `attainment` float DEFAULT NULL,
  PRIMARY KEY (`id`,`CO`,`commonid`),
  UNIQUE KEY `idx_unique_combination` (`CO`,`username`,`commonid`),
  UNIQUE KEY `idx_co_username_commonid` (`CO`,`username`,`commonid`)
) ENGINE=InnoDB AUTO_INCREMENT=115 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `coattainment`
--

LOCK TABLES `coattainment` WRITE;
/*!40000 ALTER TABLE `coattainment` DISABLE KEYS */;
INSERT INTO `coattainment` VALUES (1,'CO1','chaitanya.katkar@somaiya.edu',507211,2.0544),(2,'CO2','chaitanya.katkar@somaiya.edu',507211,2.16),(3,'CO3','chaitanya.katkar@somaiya.edu',507211,2.3184),(4,'CO4','chaitanya.katkar@somaiya.edu',507211,2.4456),(5,'CO5','chaitanya.katkar@somaiya.edu',507211,1.7872),(6,'CO6','chaitanya.katkar@somaiya.edu',507211,2.124),(43,'CO1','chaitanya.katkar@somaiya.edu',686249,2.08),(44,'CO2','chaitanya.katkar@somaiya.edu',686249,2.0544),(45,'CO3','chaitanya.katkar@somaiya.edu',686249,2.2128),(46,'CO4','chaitanya.katkar@somaiya.edu',686249,2.5544),(47,'CO5','chaitanya.katkar@somaiya.edu',686249,1.896),(48,'CO6','chaitanya.katkar@somaiya.edu',686249,2.2328),(49,'CO1','chaitanya.katkar@somaiya.edu',523829,1.9456),(50,'CO2','chaitanya.katkar@somaiya.edu',523829,1.9456),(51,'CO3','chaitanya.katkar@somaiya.edu',523829,2.104),(52,'CO4','chaitanya.katkar@somaiya.edu',523829,2.66),(53,'CO5','chaitanya.katkar@somaiya.edu',523829,2.0016),(54,'CO6','chaitanya.katkar@somaiya.edu',523829,2.3384);
/*!40000 ALTER TABLE `coattainment` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2024-08-28 12:08:44
