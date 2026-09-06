-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: sushodb
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `activity_logs`
--

DROP TABLE IF EXISTS `activity_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `activity_logs` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned DEFAULT NULL,
  `module` varchar(50) DEFAULT NULL,
  `action` varchar(50) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `record_id` int(10) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `idx_log_module` (`module`),
  KEY `idx_log_created` (`created_at`),
  CONSTRAINT `activity_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=302 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `activity_logs`
--

LOCK TABLES `activity_logs` WRITE;
/*!40000 ALTER TABLE `activity_logs` DISABLE KEYS */;
INSERT INTO `activity_logs` VALUES (1,NULL,'customers','create','Created customer TechVision Pvt Ltd',1,'127.0.0.1',NULL,'2026-05-31 00:43:13'),(2,NULL,'quotations','create','Created quotation QT0001 for TechVision',1,'127.0.0.1',NULL,'2026-05-31 00:43:13'),(3,NULL,'orders','create','Converted quotation to order ORD0001',1,'127.0.0.1',NULL,'2026-05-31 00:43:13'),(4,NULL,'invoices','create','Generated invoice INV0001',1,'127.0.0.1',NULL,'2026-05-31 00:43:13'),(5,NULL,'prospects','create','Added new lead: Rohit Bansal',1,'127.0.0.1',NULL,'2026-05-31 00:43:13'),(6,NULL,'payments','create','Recorded payment from TechVision - Γé╣1,35,700',1,'127.0.0.1',NULL,'2026-05-31 00:43:13'),(7,1,'auth','login','User logged in: superadmin@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-05-31 00:47:01'),(8,1,'auth','update','User changed their password',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-05-31 00:56:01'),(9,1,'settings','restore','Program files restored from: files_backup_2026-05-19_182134.zip',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-05-31 00:57:15'),(10,1,'auth','login','User logged in: superadmin@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-05-31 03:32:45'),(11,1,'auth','login','User logged in: superadmin@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-05-31 14:20:03'),(12,1,'auth','login','User logged in: superadmin@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-05-31 14:30:07'),(13,1,'settings','restore','Program files restored from: files_backup_2026-05-13_122834.zip',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-05-31 14:30:56'),(14,1,'auth','login','User logged in: superadmin@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-05-31 16:50:55'),(15,1,'auth','login','User logged in: superadmin@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-05-31 16:51:45'),(16,1,'auth','login','User logged in: superadmin@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-05-31 16:52:53'),(17,1,'auth','login','User logged in: superadmin@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-05-31 18:26:23'),(18,1,'auth','login','User logged in: superadmin@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-05-31 18:27:19'),(19,1,'auth','login','User logged in: superadmin@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-05-31 19:49:11'),(20,1,'auth','logout','User logged out: superadmin@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-05-31 19:56:54'),(21,1,'auth','login','User logged in: superadmin@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-05-31 19:57:12'),(22,1,'auth','logout','User logged out: superadmin@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-05-31 20:23:08'),(23,1,'auth','login','User logged in: superadmin@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-05-31 20:23:35'),(24,1,'auth','login','User logged in: superadmin@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-05-31 21:24:17'),(25,1,'auth','logout','User logged out: superadmin@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-05-31 22:10:20'),(26,1,'auth','login','User logged in: superadmin@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-05-31 22:14:45'),(27,1,'auth','logout','User logged out: superadmin@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-05-31 22:17:15'),(28,1,'auth','login','User logged in: superadmin@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-05-31 22:24:24'),(29,1,'auth','login','User logged in: superadmin@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-05-31 23:50:09'),(30,1,'auth','login','User logged in: superadmin@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-01 07:24:57'),(31,1,'auth','login','User logged in: superadmin@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-01 08:39:24'),(32,1,'auth','login','User logged in: superadmin@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-01 09:45:22'),(33,1,'auth','login','User logged in: superadmin@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-01 10:49:14'),(34,1,'settings','backup','Full system backup created: 2026-06-01_163633',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-01 11:06:35'),(35,1,'settings','restore','Program files restored from: files_backup_2026-06-01_163633.zip',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-01 11:23:59'),(36,1,'settings','restore','Program files restored from: files_backup_2026-05-19_182134.zip',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-01 11:24:42'),(37,1,'auth','login','User logged in: superadmin@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-01 11:51:16'),(38,1,'auth','logout','User logged out: superadmin@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-01 11:58:04'),(39,1,'auth','login','User logged in: superadmin@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-01 11:58:20'),(40,1,'settings','restore','Program files restored from: files_backup_2026-06-01_163633.zip',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-01 11:58:40'),(41,1,'auth','logout','User logged out: superadmin@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-01 11:58:59'),(42,1,'auth','login','User logged in: superadmin@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-01 11:59:11'),(43,1,'auth','logout','User logged out: superadmin@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-01 12:02:47'),(44,1,'auth','login','User logged in: superadmin@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-01 12:02:57'),(45,1,'auth','login','User logged in: superadmin@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-01 13:34:42'),(46,1,'settings','backup','Full system backup created: 2026-06-01_194314',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-01 14:13:15'),(47,1,'auth','login','User logged in: superadmin@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-01 14:35:08'),(48,1,'auth','login','User logged in: superadmin@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-01 16:00:11'),(49,1,'auth','login','User logged in: superadmin@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-01 17:19:23'),(50,1,'auth','logout','User logged out: superadmin@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-01 17:21:54'),(51,1,'auth','login','User logged in: superadmin@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-01 17:22:06'),(52,1,'auth','logout','User logged out: superadmin@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-01 17:25:01'),(53,1,'auth','login','User logged in: superadmin@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-01 17:25:10'),(54,1,'settings','backup','Full system backup created: 2026-06-01_231357',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-01 17:43:59'),(55,1,'settings','download','Backup downloaded: files_backup_2026-06-01_231357.zip',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-01 17:44:08'),(56,1,'settings','download','Backup downloaded: files_backup_2026-06-01_231357.zip',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-01 17:44:08'),(57,1,'settings','download','Backup downloaded: files_backup_2026-06-01_231357.zip',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-01 17:44:08'),(58,1,'settings','download','Backup downloaded: files_backup_2026-06-01_231357.zip',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-01 17:44:08'),(59,1,'settings','download','Backup downloaded: db_backup_2026-06-01_231357.sql',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-01 17:44:16'),(60,1,'customers','create','Created customer: RAVIANT N PARMAR',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-01 17:54:14'),(61,1,'products','delete','Deleted product: Annual Maintenance Contract',8,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-01 18:03:30'),(62,1,'products','delete','Deleted product: CRM Software License',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-01 18:03:32'),(63,1,'products','delete','Deleted product: Dell Laptop i5',3,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-01 18:03:33'),(64,1,'products','delete','Deleted product: ERP Implementation',2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-01 18:03:34'),(65,1,'products','delete','Deleted product: HP LaserJet Printer',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-01 18:03:35'),(66,1,'products','delete','Deleted product: IT Consulting - Hourly',6,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-01 18:03:36'),(67,1,'invoices','delete','Deleted invoice: INV0002',2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-01 18:10:54'),(68,1,'quotations','delete','Deleted quotation: QT0001',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-01 18:11:12'),(69,1,'orders','delete','Deleted order: ORD0002',2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-01 18:11:19'),(70,1,'products','delete','Deleted product: Keyboard & Mouse Combo',12,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-01 18:11:26'),(71,1,'products','delete','Deleted product: Netgear WiFi Router',5,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-01 18:11:31'),(72,1,'products','delete','Deleted product: Samsung Monitor 24\"',11,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-01 18:11:33'),(73,1,'products','delete','Deleted product: SEO Package - Monthly',9,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-01 18:11:35'),(74,1,'products','update','Updated product: Social Media Management',10,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-01 18:25:02'),(75,1,'auth','login','User logged in: superadmin@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-01 18:37:29'),(76,1,'products','update','Updated product: Shower Enclousure',10,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-01 18:46:19'),(77,1,'products','update','Updated product: Flush Door',7,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-01 18:47:58'),(78,1,'products','create','Created product: Partition Systems',13,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-01 18:51:20'),(79,1,'products','update','Updated product: Flush Door',7,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-01 18:51:29'),(80,1,'products','update','Updated product: Flush Door',7,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-01 18:51:33'),(81,1,'products','update','Updated product: Shower Enclousure',10,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-01 18:51:57'),(82,1,'quotations','create','Created quotation: QT0006',6,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-01 19:24:04'),(83,1,'quotations','update','Updated quotation: QT0006',6,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-01 19:28:19'),(84,1,'quotations','create','Created quotation: QT0007',7,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-01 19:30:28'),(85,1,'auth','logout','User logged out: superadmin@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-01 19:35:00'),(86,1,'auth','login','User logged in: superadmin@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-01 19:36:28'),(87,1,'customers','create','Created customer: Mahendra Singh Rathore',2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-01 20:00:59'),(88,1,'auth','login','User logged in: superadmin@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-02 05:46:30'),(89,1,'quotations','create','Created quotation: QT0008',8,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-02 05:47:28'),(90,1,'quotations','create','Created quotation: QT0009',9,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-02 06:03:04'),(91,1,'quotations','delete','Deleted quotation: QT0008',8,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-02 06:03:37'),(92,1,'quotations','delete','Deleted quotation: QT0009',9,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-02 06:03:39'),(93,1,'quotations','delete','Deleted quotation: QT0007',7,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-02 06:03:40'),(94,1,'quotations','delete','Deleted quotation: QT0006',6,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-02 06:03:41'),(95,1,'quotations','create','Created quotation: QT0001',10,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-02 06:04:11'),(96,1,'products','update','Updated product: Flush Door',7,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-02 06:05:09'),(97,1,'quotations','create','Created quotation: QT0002',11,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-02 06:05:58'),(98,1,'auth','login','User logged in: superadmin@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-02 07:30:35'),(99,1,'customers','edit','Updated customer: spantiles.com',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-02 08:06:58'),(100,1,'auth','login','User logged in: superadmin@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-02 08:33:52'),(101,1,'quotations','update','Updated quotation: QT0001',13,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-02 09:15:08'),(102,1,'quotations','update','Updated quotation: QT0002',14,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-02 09:28:44'),(103,1,'settings','update','Reset password for user ID: 1',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-02 09:30:39'),(104,1,'auth','login','User logged in: superadmin@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-02 09:34:24'),(105,1,'settings','update','Updated user info: ravikaant@sushobha.com',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-02 09:35:25'),(106,1,'settings','update','Updated user info: parvez@sushobha.com',5,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-02 09:36:21'),(107,1,'settings','update','Updated user info: girish@sushobha.com',3,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-02 09:37:13'),(108,1,'settings','update','Updated user info: ranjit@sushobha.com',2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-02 09:38:32'),(109,1,'auth','logout','User logged out: superadmin@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-02 09:38:52'),(110,4,'auth','login','User logged in: ravikaant@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-02 09:39:05'),(111,4,'auth','login','User logged in: ravikaant@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-02 10:49:02'),(112,4,'auth','login','User logged in: ravikaant@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-02 12:25:06'),(113,4,'auth','login','User logged in: ravikaant@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-02 13:35:42'),(114,4,'auth','login','User logged in: ravikaant@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-02 15:07:23'),(115,4,'settings','backup','Full system backup created: 2026-06-02_205648',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-02 15:26:51'),(116,4,'settings','backup','Unified portable backup created: full_backup_2026-06-02_210531.zip',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-02 15:35:33'),(117,4,'settings','download','Backup downloaded: full_backup_2026-06-02_210531.zip',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-02 15:35:50'),(118,4,'settings','download','Backup downloaded: full_backup_2026-06-02_210531.zip',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-02 15:35:50'),(119,4,'settings','download','Backup downloaded: full_backup_2026-06-02_210531.zip',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-02 15:35:51'),(120,4,'settings','download','Backup downloaded: full_backup_2026-06-02_210531.zip',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-02 15:35:51'),(121,4,'auth','login','User logged in: ravikaant@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-02 16:25:04'),(122,4,'auth','login','User logged in: ravikaant@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-02 17:35:00'),(123,4,'auth','logout','User logged out: ravikaant@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-02 17:49:45'),(124,4,'auth','login','User logged in: ravikaant@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-02 17:49:47'),(125,4,'auth','login','User logged in: ravikaant@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-02 18:49:52'),(126,4,'quotations','approve','Updated approval status to \'approved\' for quotation: QT0002',14,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-02 18:56:11'),(127,4,'quotations','approve','Updated approval status to \'rejected\' for quotation: QT0001',13,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-02 18:57:06'),(128,4,'quotations','update','Updated quotation: QT0001',13,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-02 19:02:12'),(129,4,'quotations','approve','Updated approval status to \'approved\' for quotation: QT0001',13,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-02 19:02:47'),(130,4,'quotations','approve','Updated approval status to \'approved\' for quotation: QT0001',13,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-02 19:03:54'),(131,4,'quotations','approve','Updated approval status to \'under_review\' for quotation: QT0001',13,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-02 19:04:00'),(132,4,'quotations','approve','Updated approval status to \'approved\' for quotation: QT0001',13,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-02 19:04:09'),(133,4,'settings','create','Added user: dinesh@sushobha.com',6,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-02 19:06:08'),(134,4,'settings','update','Reset password for user ID: 6',6,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-02 19:06:20'),(135,4,'settings','create','Added user: nishant@sushobha.com',7,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-02 19:07:21'),(136,4,'settings','create','Added user: abhishek@sushobha.com',8,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-02 19:08:08'),(137,4,'settings','update','Reset password for user ID: 8',8,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-02 19:08:15'),(138,4,'settings','backup','Program files backup created: files_backup_2026-06-03_004124.zip',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-02 19:11:26'),(139,4,'settings','backup','Database backup created: db_backup_2026-06-03_004132.sql',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-02 19:11:32'),(140,4,'quotations','approve','Updated approval status to \'under_review\' for quotation: QT0001',13,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-02 19:12:59'),(141,4,'orders','create','Created order: ORD0006',8,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-02 19:21:42'),(142,4,'orders','create','Created order: ORD0007',9,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-02 19:47:42'),(143,4,'orders','delete','Deleted order: ORD0007',9,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-02 19:48:00'),(144,4,'auth','login','User logged in: ravikaant@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-02 19:53:06'),(145,4,'quotations','update','Updated quotation: QT0002',14,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-02 19:57:18'),(146,4,'quotations','approve','Updated approval status to \'approved\' for quotation: QT0002',14,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-02 19:57:53'),(147,4,'quotations','approve','Updated approval status to \'approved\' for quotation: QT0001',13,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-02 19:58:13'),(148,4,'settings','backup','Database backup created: db_backup_2026-06-03_013202.sql',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-02 20:02:02'),(149,4,'settings','backup','Program files backup created: files_backup_2026-06-03_013210.zip',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-02 20:02:12'),(150,4,'auth','logout','User logged out: ravikaant@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-02 20:02:20'),(151,4,'auth','login','User logged in: ravikaant@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 03:44:50'),(152,4,'auth','login','User logged in: ravikaant@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 03:45:25'),(153,4,'settings','backup','Database backup created: db_backup_2026-06-03_093037.sql',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 04:00:37'),(154,4,'settings','backup','Program files backup created: files_backup_2026-06-03_093053.zip',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 04:00:57'),(155,4,'settings','download','Backup downloaded: db_backup_2026-06-03_093037.sql',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 04:01:01'),(156,4,'settings','download','Backup downloaded: files_backup_2026-06-03_093053.zip',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 04:01:04'),(157,4,'settings','download','Backup downloaded: files_backup_2026-06-03_093053.zip',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 04:01:04'),(158,4,'settings','download','Backup downloaded: files_backup_2026-06-03_093053.zip',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 04:01:04'),(159,4,'settings','download','Backup downloaded: files_backup_2026-06-03_093053.zip',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 04:01:04'),(160,4,'settings','download','Backup downloaded: files_backup_2026-06-03_093053.zip',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 04:01:04'),(161,4,'auth','logout','User logged out: ravikaant@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 04:10:23'),(162,4,'auth','login','User logged in: ravikaant@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 04:10:25'),(163,4,'tasks','create','Created task: Meeting with Rajesh Bhai',6,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 04:16:43'),(164,4,'auth','login','User logged in: ravikaant@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 06:37:40'),(165,4,'invoices','create','Auto-generated invoice \'INV0001\' from Order #ORD0006',6,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 06:53:49'),(166,4,'settings','delete','Deleted user ID: 8',8,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 06:56:22'),(167,4,'settings','delete','Deleted user ID: 6',6,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 06:56:24'),(168,4,'settings','delete','Deleted user ID: 2',2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 06:56:32'),(169,4,'settings','delete','Deleted user ID: 3',3,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 06:56:41'),(170,4,'auth','login','User logged in: ravikaant@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 09:40:47'),(171,4,'settings','backup','Database backup created: db_backup_2026-06-03_151106.sql',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 09:41:06'),(172,4,'settings','backup','Program files backup created: files_backup_2026-06-03_151113.zip',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 09:41:15'),(173,4,'settings','download','Backup downloaded: db_backup_2026-06-03_151106.sql',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 09:41:21'),(174,4,'settings','download','Backup downloaded: files_backup_2026-06-03_151113.zip',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 09:41:22'),(175,4,'settings','download','Backup downloaded: files_backup_2026-06-03_151113.zip',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 09:41:23'),(176,4,'settings','download','Backup downloaded: files_backup_2026-06-03_151113.zip',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 09:41:23'),(177,4,'settings','download','Backup downloaded: files_backup_2026-06-03_151113.zip',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 09:41:23'),(178,4,'settings','backup','Database backup created: db_backup_2026-06-03_152831.sql',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 09:58:31'),(179,4,'settings','backup','Program files backup created: files_backup_2026-06-03_152834.zip',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 09:58:36'),(180,4,'settings','download','Backup downloaded: files_backup_2026-06-03_152834.zip',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 09:58:39'),(181,4,'settings','download','Backup downloaded: files_backup_2026-06-03_152834.zip',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 09:58:39'),(182,4,'settings','download','Backup downloaded: files_backup_2026-06-03_152834.zip',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 09:58:39'),(183,4,'settings','download','Backup downloaded: files_backup_2026-06-03_152834.zip',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 09:58:39'),(184,4,'settings','download','Backup downloaded: db_backup_2026-06-03_152831.sql',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 09:58:43'),(185,4,'auth','login','User logged in: ravikaant@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 12:01:36'),(186,4,'auth','login','User logged in: ravikaant@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 12:01:37'),(187,4,'settings','backup','Database backup created: db_backup_2026-06-03_173819.sql',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 12:08:20'),(188,4,'settings','backup','Program files backup created: files_backup_2026-06-03_173823.zip',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 12:08:25'),(189,4,'settings','download','Backup downloaded: files_backup_2026-06-03_173823.zip',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 12:08:26'),(190,4,'settings','download','Backup downloaded: files_backup_2026-06-03_173823.zip',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 12:08:27'),(191,4,'settings','download','Backup downloaded: files_backup_2026-06-03_173823.zip',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 12:08:27'),(192,4,'settings','download','Backup downloaded: files_backup_2026-06-03_173823.zip',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 12:08:27'),(193,4,'settings','download','Backup downloaded: db_backup_2026-06-03_173819.sql',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 12:08:42'),(194,4,'auth','logout','User logged out: ravikaant@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 12:10:13'),(195,4,'auth','login','User logged in: ravikaant@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 15:05:44'),(196,4,'auth','login','User logged in: ravikaant@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 16:11:50'),(197,4,'auth','login','User logged in: ravikaant@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0','2026-06-03 16:39:33'),(198,4,'auth','logout','User logged out: ravikaant@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0','2026-06-03 17:02:50'),(199,4,'auth','login','User logged in: ravikaant@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0','2026-06-03 17:04:18'),(200,4,'auth','login','User logged in: ravikaant@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 17:30:02'),(201,4,'settings','backup','Database backup created: db_backup_2026-06-03_231926.sql',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 17:49:26'),(202,4,'settings','backup','Program files backup created: files_backup_2026-06-03_231931.zip',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 17:49:33'),(203,4,'tasks','create','Created task TSK-0001: Meeting with Rajesh Kumar',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 18:02:58'),(204,4,'tasks','update','Updated progress to 80%',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 18:03:09'),(205,4,'tasks','update','Updated progress to 0%',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 18:03:12'),(206,4,'tasks','create','Created task TSK-0002: Meeting with Parimal Pareek sir',2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 18:06:43'),(207,4,'tasks','update','Updated progress to 10%',2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 18:08:06'),(208,4,'tasks','update','Updated progress to 70%',2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 18:08:10'),(209,4,'tasks','update','Updated progress to 100%',2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 18:08:11'),(210,4,'tasks','update','Updated progress to 15%',2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 18:08:14'),(211,4,'tasks','update','Updated progress to 25%',2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 18:08:17'),(212,4,'tasks','update','Changed task status to Completed',2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 18:08:20'),(213,4,'tasks','update','Changed task status to Pending',2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 18:08:23'),(214,4,'tasks','update','Changed task status to Assigned',2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 18:08:25'),(215,4,'tasks','update','Changed task status to In Progress',2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 18:08:27'),(216,4,'tasks','update','Changed task status to Completed',2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 18:08:29'),(217,4,'tasks','update','Changed task status to On Hold',2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 18:08:32'),(218,4,'tasks','update','Changed task status to Cancelled',2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 18:08:34'),(219,4,'tasks','update','Changed task status to Reopened',2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 18:08:37'),(220,4,'tasks','update','Changed task status to Pending',2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 18:08:39'),(221,4,'tasks','update','Updated task details',2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 18:09:05'),(222,4,'tasks','create','Created task TSK-0003: Meeting with Dinesh Agrawal',3,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 18:15:43'),(223,4,'tasks','update','Updated task details',3,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 18:19:27'),(224,4,'tasks','delete','Deleted task TSK-0003: Meeting with Dinesh Agrawal',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 18:22:26'),(225,4,'tasks','delete','Deleted task TSK-0002: Meeting with Parimal Pareek sir',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 18:22:28'),(226,4,'tasks','delete','Deleted task TSK-0001: Meeting with Rajesh Kumar',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 18:22:29'),(227,4,'tasks','create','Created task TSK-0001: Meeting with Parimal Sir',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 18:27:37'),(228,4,'tasks','update','Changed task status to Under Review',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 18:28:18'),(229,4,'tasks','update','Changed task status to Completed',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 18:28:31'),(230,4,'tasks','comment','Added a comment',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 18:29:21'),(231,4,'tasks','update','Changed task status to Under Review',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 18:29:53'),(232,4,'auth','login','User logged in: ravikaant@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 18:30:07'),(233,4,'auth','logout','User logged out: ravikaant@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 18:31:08'),(234,5,'auth','login','User logged in: parvez@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 18:31:17'),(235,5,'tasks','comment','Added a comment',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 18:31:49'),(236,5,'tasks','update','Updated task details',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 18:34:38'),(237,5,'tasks','update','Updated task details',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 18:34:55'),(238,5,'tasks','update','Changed task status to In Progress',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 18:35:48'),(239,5,'tasks','update','Updated task details',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 18:36:16'),(240,5,'settings','backup','Database backup created: db_backup_2026-06-04_003845.sql',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 19:08:45'),(241,5,'settings','backup','Program files backup created: files_backup_2026-06-04_003852.zip',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 19:08:54'),(242,5,'settings','download','Backup downloaded: files_backup_2026-06-04_003852.zip',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 19:09:06'),(243,5,'settings','download','Backup downloaded: files_backup_2026-06-04_003852.zip',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 19:09:07'),(244,5,'settings','download','Backup downloaded: files_backup_2026-06-04_003852.zip',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 19:09:07'),(245,5,'settings','download','Backup downloaded: files_backup_2026-06-04_003852.zip',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 19:09:07'),(246,5,'settings','download','Backup downloaded: db_backup_2026-06-04_003845.sql',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 19:09:11'),(247,5,'auth','login','User logged in: parvez@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 19:36:47'),(248,5,'auth','logout','User logged out: parvez@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 19:37:28'),(249,5,'auth','login','User logged in: parvez@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 19:46:20'),(250,5,'auth','logout','User logged out: parvez@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 19:55:04'),(251,5,'auth','login','User logged in: parvez@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 19:55:07'),(252,5,'auth','logout','User logged out: parvez@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 19:55:35'),(253,5,'auth','login','User logged in: parvez@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 19:56:03'),(254,5,'tasks','update','Updated progress to 45%',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 19:56:23'),(255,5,'tasks','update','Updated progress to 30%',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 19:56:28'),(256,5,'tasks','update','Changed task status to In Progress',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 19:56:30'),(257,5,'auth','logout','User logged out: parvez@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-03 19:56:53'),(258,4,'auth','login','User logged in: ravikaant@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-04 14:47:45'),(259,4,'auth','login','User logged in: ravikaant@sushobha.com',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-04 17:18:10'),(260,4,'settings','backup','Program files backup created: files_backup_2026-06-04_224905.zip',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-04 17:19:07'),(261,4,'settings','download','Backup downloaded: files_backup_2026-06-04_224905.zip',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-04 17:19:13'),(262,4,'settings','download','Backup downloaded: files_backup_2026-06-04_224905.zip',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-04 17:19:13'),(263,4,'settings','download','Backup downloaded: files_backup_2026-06-04_224905.zip',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-04 17:19:13'),(264,4,'settings','download','Backup downloaded: files_backup_2026-06-04_224905.zip',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-04 17:19:13'),(265,5,'auth','login','User logged in: parvez@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-04 19:50:03'),(266,5,'auth','login','User logged in: parvez@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-05 02:47:23'),(267,5,'auth','login','User logged in: parvez@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-05 04:36:47'),(268,5,'auth','logout','User logged out: parvez@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-05 04:39:02'),(269,4,'auth','login','User logged in: ravikaant@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-05 04:39:06'),(270,4,'settings','backup','Database backup created: db_backup_2026-06-05_100920.sql',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-05 04:39:20'),(271,4,'settings','backup','Program files backup created: files_backup_2026-06-05_100923.zip',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-05 04:39:31'),(272,4,'settings','download','Backup downloaded: files_backup_2026-06-05_100923.zip',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-05 04:39:34'),(273,4,'settings','download','Backup downloaded: files_backup_2026-06-05_100923.zip',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-05 04:39:35'),(274,4,'settings','download','Backup downloaded: files_backup_2026-06-05_100923.zip',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-05 04:39:35'),(275,4,'settings','download','Backup downloaded: files_backup_2026-06-05_100923.zip',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-05 04:39:35'),(276,4,'settings','download','Backup downloaded: db_backup_2026-06-05_100920.sql',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-05 04:39:39'),(277,4,'auth','login','User logged in: ravikaant@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-06 06:56:25'),(278,4,'auth','login_success','User logged in successfully: ravikaant@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-06 08:10:41'),(279,4,'System','Upload Success','File uploaded successfully: 999c8204fd2317714ed5b26902bfb982.png',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-06 09:06:48'),(280,4,'auth','login_success','User logged in successfully: ravikaant@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-06 09:26:47'),(281,4,'auth','logout','User logged out: ravikaant@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-06 09:30:01'),(282,NULL,'auth','forgot_password_failed','Reset requested for non-existent email: ravikaantnparmar@gmail.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-06 09:30:31'),(283,4,'auth','login_success','User logged in successfully: ravikaant@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-06 09:31:25'),(284,4,'auth','login_success','User logged in successfully: ravikaant@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-07 06:20:53'),(285,4,'settings','backup','Program files backup created: files_backup_2026-06-07_121631.zip',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-07 06:46:34'),(286,4,'settings','download','Backup downloaded: files_backup_2026-06-07_121631.zip',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-07 06:46:38'),(287,4,'settings','download','Backup downloaded: files_backup_2026-06-07_121631.zip',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-07 06:46:38'),(288,4,'settings','download','Backup downloaded: files_backup_2026-06-07_121631.zip',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-07 06:46:39'),(289,4,'settings','download','Backup downloaded: files_backup_2026-06-07_121631.zip',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','2026-06-07 06:46:39'),(290,5,'auth','login_success','User logged in successfully: parvez@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36','2026-09-06 07:49:22'),(291,4,'auth','login_success','User logged in successfully: ravikaant@sushobha.com',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36','2026-09-06 12:46:14'),(292,1,'settings','update','Reset password for user: superadmin (Emp: EMP-0001)',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36','2026-09-06 13:11:07'),(293,1,'settings','update','Updated system user credentials & permissions for: superadmin (superadmin@sushobha.com)',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36','2026-09-06 13:11:20'),(294,1,'employees','update','Updated employee record: Super Admin (EMP-0001)',6,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36','2026-09-06 13:11:20'),(295,1,'settings','update','Updated system user credentials & permissions for: nishant (nishant@sushobha.com)',7,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36','2026-09-06 13:12:41'),(296,1,'employees','update','Updated employee record: Markand Desai (EMP-0007)',7,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36','2026-09-06 13:12:41'),(297,1,'settings','update','Reset password for user: nishant (Emp: EMP-0007)',7,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36','2026-09-06 13:13:12'),(298,1,'settings','update','Updated system user credentials & permissions for: nishant (nishant@sushobha.com)',7,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36','2026-09-06 13:13:15'),(299,1,'employees','update','Updated employee record: Markand Desai (EMP-0007)',7,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36','2026-09-06 13:13:15'),(300,1,'settings','update','Updated system user credentials & permissions for: nishant (markand@sushobha.com)',7,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36','2026-09-06 13:14:18'),(301,1,'employees','update','Updated employee record: Markand Desai (EMP-0007)',7,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36','2026-09-06 13:14:18');
/*!40000 ALTER TABLE `activity_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `address_types`
--

DROP TABLE IF EXISTS `address_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `address_types` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `type_name` varchar(100) NOT NULL,
  `sort_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `type_name` (`type_name`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `address_types`
--

LOCK TABLES `address_types` WRITE;
/*!40000 ALTER TABLE `address_types` DISABLE KEYS */;
INSERT INTO `address_types` VALUES (1,'Site Address',1,1,'2026-05-31 18:21:17'),(2,'Office Address',2,1,'2026-05-31 18:21:17'),(3,'Home Address',3,1,'2026-05-31 18:21:17'),(4,'Billing Address',4,1,'2026-05-31 18:21:17'),(5,'Shipping Address',5,1,'2026-05-31 18:21:17'),(6,'Registered Address',6,1,'2026-05-31 18:21:17'),(7,'Warehouse Address',7,1,'2026-05-31 18:21:17');
/*!40000 ALTER TABLE `address_types` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `announcement_comments`
--

DROP TABLE IF EXISTS `announcement_comments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `announcement_comments` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `announcement_id` int(10) unsigned NOT NULL,
  `user_id` int(10) unsigned NOT NULL,
  `comment` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `announcement_id` (`announcement_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `announcement_comments_ibfk_1` FOREIGN KEY (`announcement_id`) REFERENCES `announcements` (`id`) ON DELETE CASCADE,
  CONSTRAINT `announcement_comments_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `announcement_comments`
--

LOCK TABLES `announcement_comments` WRITE;
/*!40000 ALTER TABLE `announcement_comments` DISABLE KEYS */;
/*!40000 ALTER TABLE `announcement_comments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `announcements`
--

DROP TABLE IF EXISTS `announcements`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `announcements` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `category` varchar(100) DEFAULT 'General',
  `priority` varchar(50) DEFAULT 'Normal',
  `is_active` tinyint(1) DEFAULT 1,
  `created_by` int(10) unsigned DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `created_by` (`created_by`),
  CONSTRAINT `announcements_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `announcements`
--

LOCK TABLES `announcements` WRITE;
/*!40000 ALTER TABLE `announcements` DISABLE KEYS */;
INSERT INTO `announcements` VALUES (1,'Welcome to SUSHOBHA CRM','Welcome to the newly updated dashboard! WeΓÇÖve enhanced the experience with a cleaner interface, improved navigation, faster performance, and powerful new features designed to boost productivity. Explore the latest tools, monitor key activities, access important information more efficiently, and streamline your daily workflow. Start exploring and make the most of everything available.','Announcement','High',1,1,'2026-05-31 00:53:59');
/*!40000 ALTER TABLE `announcements` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `attendance`
--

DROP TABLE IF EXISTS `attendance`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `attendance` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `employee_id` int(10) unsigned NOT NULL,
  `date` date NOT NULL,
  `status` enum('present','absent','half_day','leave','holiday') DEFAULT 'present',
  `check_in` time DEFAULT NULL,
  `check_out` time DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_attendance` (`employee_id`,`date`),
  CONSTRAINT `attendance_ibfk_1` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `attendance`
--

LOCK TABLES `attendance` WRITE;
/*!40000 ALTER TABLE `attendance` DISABLE KEYS */;
INSERT INTO `attendance` VALUES (1,1,'2026-05-30','present','09:02:00','18:10:00',NULL,'2026-05-31 00:43:13'),(2,2,'2026-05-30','present','09:15:00','18:05:00',NULL,'2026-05-31 00:43:13'),(3,3,'2026-05-30','present','09:30:00','18:00:00',NULL,'2026-05-31 00:43:13'),(4,4,'2026-05-30','leave',NULL,NULL,NULL,'2026-05-31 00:43:13'),(5,5,'2026-05-30','present','09:05:00','18:20:00',NULL,'2026-05-31 00:43:13'),(6,1,'2026-05-29','present','09:00:00','18:00:00',NULL,'2026-05-31 00:43:13'),(7,2,'2026-05-29','half_day','09:00:00','13:00:00',NULL,'2026-05-31 00:43:13'),(8,3,'2026-05-29','present','09:10:00','18:05:00',NULL,'2026-05-31 00:43:13'),(9,4,'2026-05-29','present','09:00:00','18:00:00',NULL,'2026-05-31 00:43:13'),(10,5,'2026-05-29','absent',NULL,NULL,NULL,'2026-05-31 00:43:13');
/*!40000 ALTER TABLE `attendance` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `branches`
--

DROP TABLE IF EXISTS `branches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `branches` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(20) NOT NULL,
  `name` varchar(100) NOT NULL,
  `city` varchar(100) DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `branches`
--

LOCK TABLES `branches` WRITE;
/*!40000 ALTER TABLE `branches` DISABLE KEYS */;
INSERT INTO `branches` VALUES (1,'HO-AHM','Ahmedabad Head Office','Ahmedabad','Gujarat',1,'2026-09-06 12:59:42'),(2,'BR-BLR','Bengaluru Branch','Bengaluru','Karnataka',1,'2026-09-06 12:59:42'),(3,'BR-MUM','Mumbai Branch','Mumbai','Maharashtra',1,'2026-09-06 12:59:42'),(4,'BR-DEL','Delhi Branch','New Delhi','Delhi',1,'2026-09-06 12:59:42');
/*!40000 ALTER TABLE `branches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `business_categories`
--

DROP TABLE IF EXISTS `business_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `business_categories` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `category_name` varchar(100) NOT NULL,
  `sort_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `category_name` (`category_name`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `business_categories`
--

LOCK TABLES `business_categories` WRITE;
/*!40000 ALTER TABLE `business_categories` DISABLE KEYS */;
INSERT INTO `business_categories` VALUES (1,'B2B',1,1,'2026-05-31 18:21:17'),(2,'B2C',2,1,'2026-05-31 18:21:17'),(3,'D2C',3,1,'2026-05-31 18:21:17'),(4,'Export',4,1,'2026-05-31 18:21:17'),(5,'Import',5,1,'2026-05-31 18:21:17'),(6,'B2G',6,1,'2026-05-31 18:21:17');
/*!40000 ALTER TABLE `business_categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `company_statuses`
--

DROP TABLE IF EXISTS `company_statuses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `company_statuses` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `status_name` varchar(100) NOT NULL,
  `color_code` varchar(20) DEFAULT '#64748b',
  `sort_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `status_name` (`status_name`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `company_statuses`
--

LOCK TABLES `company_statuses` WRITE;
/*!40000 ALTER TABLE `company_statuses` DISABLE KEYS */;
INSERT INTO `company_statuses` VALUES (1,'Active','#22c55e',1,1,'2026-05-31 18:21:17'),(2,'Inactive','#94a3b8',2,1,'2026-05-31 18:21:17'),(3,'Prospect','#3b82f6',3,1,'2026-05-31 18:21:17'),(4,'Blacklisted','#ef4444',4,1,'2026-05-31 18:21:17');
/*!40000 ALTER TABLE `company_statuses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `company_types`
--

DROP TABLE IF EXISTS `company_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `company_types` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `type_name` varchar(100) NOT NULL,
  `sort_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `type_name` (`type_name`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `company_types`
--

LOCK TABLES `company_types` WRITE;
/*!40000 ALTER TABLE `company_types` DISABLE KEYS */;
INSERT INTO `company_types` VALUES (1,'Individual',1,1,'2026-05-31 18:21:17'),(2,'Partnership',2,1,'2026-05-31 18:21:17'),(3,'Proprietorship\r\n',3,1,'2026-05-31 18:21:17'),(4,'Pvt Ltd',4,1,'2026-05-31 18:21:17'),(5,'Ltd (Public Limited)',5,1,'2026-05-31 18:21:17'),(6,'Government Organization',6,1,'2026-05-31 18:21:17'),(7,'Trust / NGO',7,1,'2026-05-31 18:21:17'),(8,'Other',8,1,'2026-05-31 18:21:17');
/*!40000 ALTER TABLE `company_types` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `contact_relations`
--

DROP TABLE IF EXISTS `contact_relations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `contact_relations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `contact_id` int(10) unsigned NOT NULL,
  `entity_type` varchar(50) NOT NULL,
  `entity_id` int(10) unsigned NOT NULL,
  `role` varchar(100) DEFAULT NULL,
  `is_primary` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `idx_relation_unique` (`contact_id`,`entity_type`,`entity_id`),
  CONSTRAINT `contact_relations_ibfk_1` FOREIGN KEY (`contact_id`) REFERENCES `contacts` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=39 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contact_relations`
--

LOCK TABLES `contact_relations` WRITE;
/*!40000 ALTER TABLE `contact_relations` DISABLE KEYS */;
INSERT INTO `contact_relations` VALUES (2,2,'lead',3,'Owner',0,'2026-06-02 10:29:32'),(6,1,'customer',1,'Owner',1,'2026-06-02 10:29:32'),(7,2,'customer',1,'Owner',0,'2026-06-02 10:29:32'),(8,3,'customer',2,'Owner',1,'2026-06-02 10:29:32'),(22,5,'lead',4,'Entrepreneur',0,'2026-06-02 15:13:06'),(23,6,'lead',4,'Architect',0,'2026-06-02 15:13:49'),(37,4,'lead',5,'Owner',1,'2026-06-02 17:37:11'),(38,3,'lead',5,'Owner',0,'2026-06-02 17:37:11');
/*!40000 ALTER TABLE `contact_relations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `contact_types`
--

DROP TABLE IF EXISTS `contact_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `contact_types` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `type_name` varchar(150) NOT NULL,
  `sort_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `type_name` (`type_name`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contact_types`
--

LOCK TABLES `contact_types` WRITE;
/*!40000 ALTER TABLE `contact_types` DISABLE KEYS */;
INSERT INTO `contact_types` VALUES (1,'Owner',1,1,'2026-05-31 18:21:17'),(2,'Entrepreneur',2,1,'2026-05-31 18:21:17'),(3,'Manager',3,1,'2026-05-31 18:21:17'),(4,'Architect',4,1,'2026-05-31 18:21:17'),(5,'Engineer',5,1,'2026-05-31 18:21:17'),(6,'Contractor',6,1,'2026-05-31 18:21:17'),(7,'Purchase Head',7,1,'2026-05-31 18:21:17'),(8,'Site Supervisor',8,1,'2026-05-31 18:21:17'),(9,'Interior Designer',9,1,'2026-05-31 18:21:17'),(10,'Builder',10,1,'2026-05-31 18:21:17'),(11,'Consultant',11,1,'2026-05-31 18:21:17'),(12,'Other',12,1,'2026-05-31 18:21:17');
/*!40000 ALTER TABLE `contact_types` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `contacts`
--

DROP TABLE IF EXISTS `contacts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `contacts` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `contact_type` varchar(100) DEFAULT 'Other',
  `name` varchar(255) NOT NULL,
  `organization_name` varchar(255) DEFAULT NULL,
  `designation` varchar(100) DEFAULT NULL,
  `mobile` varchar(20) DEFAULT NULL,
  `whatsapp` varchar(20) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL,
  `pincode` varchar(20) DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `gst_number` varchar(50) DEFAULT NULL,
  `visiting_card` text DEFAULT NULL,
  `social_links` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `idx_contact_mobile_name` (`mobile`,`name`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contacts`
--

LOCK TABLES `contacts` WRITE;
/*!40000 ALTER TABLE `contacts` DISABLE KEYS */;
INSERT INTO `contacts` VALUES (1,'Architect','RAVIANT N PARMAR','Global Traders',NULL,'09012548540','9898989999','krishna@gmail.com','A-102\r\nSwagat Status 2','Ahmedabad','Gujarat','382424',NULL,NULL,NULL,NULL,'2026-06-02 10:29:32','2026-06-02 13:54:11'),(2,'Owner','Dhruv Ravikant Parmar','MCL',NULL,'07043382023','9898989999','parmardhruv96@gmail.com','A-102, Swagat Status 2','Ahmedabad','Gujarat','382424','www.absolute.com',NULL,NULL,NULL,'2026-06-02 10:29:32','2026-06-03 03:51:31'),(3,'Owner','Mahendra Singh Rathore','ICICI Bank Ltd.','Employee','9887596515','9887596515','mahendra@gmail.com',NULL,NULL,NULL,NULL,'www.ICICI.com',NULL,'[\"uploads\\/leads\\/cards\\/6a1d619d69bd9_ChatGPT_Image_May_12__2026__02_48_17_PM.png\"]',NULL,'2026-06-02 10:29:32','2026-06-03 03:52:01'),(4,'Owner','Ranjit Srivastava','CamTeq','Owner','9855498542',NULL,'ranjit@camrola.com',NULL,NULL,NULL,NULL,'www.camteq.com',NULL,'[\"uploads\\/leads\\/cards\\/6a1de34897947_ChatGPT_Image_May_12__2026__02_48_17_PM.png\"]',NULL,'2026-06-02 10:29:32','2026-06-03 03:52:41'),(5,'Architect','Ravindra Gajjar','Global Traders',NULL,'09898098980','9898989999','ravikaantnparmar@gmail.com','A-102\r\nSwagat Status 2','Ahmedabad','Gujarat','382424','www.absolute.com',NULL,NULL,NULL,'2026-06-02 14:13:17','2026-06-03 03:51:01'),(6,'Architect','Vijay N Parmar','ABC Consultants','Owner','9898549898','9898549898','ravikant.parmar@ymail.com',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-06-02 15:13:49','2026-06-02 15:15:30');
/*!40000 ALTER TABLE `contacts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `customer_addresses`
--

DROP TABLE IF EXISTS `customer_addresses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `customer_addresses` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `customer_id` int(10) unsigned NOT NULL,
  `address_type` varchar(100) DEFAULT NULL,
  `address_line1` text DEFAULT NULL,
  `address_line2` text DEFAULT NULL,
  `area` varchar(255) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL,
  `country` varchar(100) DEFAULT 'India',
  `pincode` varchar(20) DEFAULT NULL,
  `lat` decimal(10,8) DEFAULT NULL,
  `lng` decimal(11,8) DEFAULT NULL,
  `google_location` text DEFAULT NULL,
  `google_address` text DEFAULT NULL,
  `google_maps_link` text DEFAULT NULL,
  `is_primary` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `customer_id` (`customer_id`),
  CONSTRAINT `fk_cust_address` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `customer_addresses`
--

LOCK TABLES `customer_addresses` WRITE;
/*!40000 ALTER TABLE `customer_addresses` DISABLE KEYS */;
/*!40000 ALTER TABLE `customer_addresses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `customer_contacts`
--

DROP TABLE IF EXISTS `customer_contacts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `customer_contacts` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `customer_id` int(10) unsigned NOT NULL,
  `contact_type` varchar(100) DEFAULT 'Primary',
  `name` varchar(255) NOT NULL,
  `designation` varchar(100) DEFAULT NULL,
  `mobile` varchar(20) DEFAULT NULL,
  `alt_mobile` varchar(20) DEFAULT NULL,
  `whatsapp` varchar(20) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `visiting_card` text DEFAULT NULL,
  `is_primary` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `organization_name` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL,
  `pincode` varchar(20) DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `customer_id` (`customer_id`),
  CONSTRAINT `fk_cust_contact` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `customer_contacts`
--

LOCK TABLES `customer_contacts` WRITE;
/*!40000 ALTER TABLE `customer_contacts` DISABLE KEYS */;
INSERT INTO `customer_contacts` VALUES (1,1,'Owner','RAVIANT N PARMAR',NULL,'9898549909',NULL,'9898549909','krishna@gmail.com',NULL,1,'2026-06-01 17:54:14',NULL,NULL,NULL,NULL,NULL,NULL),(2,1,'Owner','Dhruv Ravikant Parmar',NULL,'07043382023',NULL,NULL,'parmardhruv96@gmail.com',NULL,0,'2026-06-01 17:54:14',NULL,NULL,NULL,NULL,NULL,NULL),(3,2,'Owner','Mahendra Singh Rathore','Employee','9887596515',NULL,'9887596515','mahendra@gmail.com',NULL,1,'2026-06-01 20:00:59',NULL,NULL,NULL,NULL,NULL,NULL);
/*!40000 ALTER TABLE `customer_contacts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `customer_documents`
--

DROP TABLE IF EXISTS `customer_documents`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `customer_documents` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `customer_id` int(10) unsigned NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `file_name` varchar(255) NOT NULL,
  `file_type` varchar(100) DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `remark` text DEFAULT NULL,
  `uploaded_from` enum('Mobile','Device') DEFAULT 'Device',
  `uploaded_by` int(10) unsigned DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `customer_id` (`customer_id`),
  CONSTRAINT `fk_cust_doc` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `customer_documents`
--

LOCK TABLES `customer_documents` WRITE;
/*!40000 ALTER TABLE `customer_documents` DISABLE KEYS */;
/*!40000 ALTER TABLE `customer_documents` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `customer_meetings`
--

DROP TABLE IF EXISTS `customer_meetings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `customer_meetings` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `customer_id` int(10) unsigned NOT NULL,
  `status` varchar(50) DEFAULT 'Scheduled',
  `priority` varchar(20) DEFAULT 'Medium',
  `meeting_with` varchar(255) DEFAULT NULL,
  `type` varchar(100) DEFAULT NULL,
  `purpose` text DEFAULT NULL,
  `followup_date` date DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_by` int(10) unsigned DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `customer_id` (`customer_id`),
  CONSTRAINT `fk_cust_meeting` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `customer_meetings`
--

LOCK TABLES `customer_meetings` WRITE;
/*!40000 ALTER TABLE `customer_meetings` DISABLE KEYS */;
/*!40000 ALTER TABLE `customer_meetings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `customer_types`
--

DROP TABLE IF EXISTS `customer_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `customer_types` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `type_name` varchar(150) NOT NULL,
  `sort_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `type_name` (`type_name`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `customer_types`
--

LOCK TABLES `customer_types` WRITE;
/*!40000 ALTER TABLE `customer_types` DISABLE KEYS */;
INSERT INTO `customer_types` VALUES (1,'Dealer',1,1,'2026-05-31 18:21:17'),(2,'Distributor',2,1,'2026-05-31 18:21:17'),(3,'Architect',3,1,'2026-05-31 18:21:17'),(4,'Interior Designer',4,1,'2026-05-31 18:21:17'),(5,'Builder',5,1,'2026-05-31 18:21:17'),(6,'Contractor',6,1,'2026-05-31 18:21:17'),(7,'Retail Customer',7,1,'2026-05-31 18:21:17'),(8,'Corporate Client',8,1,'2026-05-31 18:21:17'),(9,'Vendor/Supplier',9,1,'2026-05-31 18:21:17'),(10,'Channel Partner',10,1,'2026-05-31 18:21:17'),(11,'End User',11,1,'2026-05-31 18:21:17');
/*!40000 ALTER TABLE `customer_types` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `customers`
--

DROP TABLE IF EXISTS `customers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `customers` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `source_lead_id` int(10) unsigned DEFAULT NULL,
  `customer_code` varchar(50) NOT NULL,
  `customer_date` date NOT NULL,
  `company_name` varchar(255) DEFAULT NULL,
  `company_type` varchar(100) DEFAULT NULL,
  `industry_type` varchar(100) DEFAULT NULL,
  `business_category` varchar(100) DEFAULT NULL,
  `company_email` varchar(255) DEFAULT NULL,
  `company_website` varchar(255) DEFAULT NULL,
  `gst_number` varchar(50) DEFAULT NULL,
  `tin_number` varchar(50) DEFAULT NULL,
  `company_status` varchar(50) DEFAULT 'Active',
  `address_line1` text DEFAULT NULL,
  `address_line2` text DEFAULT NULL,
  `area` varchar(255) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL,
  `country` varchar(100) DEFAULT 'India',
  `pincode` varchar(20) DEFAULT NULL,
  `lat` decimal(10,8) DEFAULT NULL,
  `lng` decimal(11,8) DEFAULT NULL,
  `google_location` text DEFAULT NULL,
  `google_address` text DEFAULT NULL,
  `google_maps_link` text DEFAULT NULL,
  `product_type` varchar(100) DEFAULT NULL,
  `requirement_description` text DEFAULT NULL,
  `converted_from_lead` tinyint(1) DEFAULT 1,
  `assigned_to` int(10) unsigned DEFAULT NULL,
  `created_by` int(10) unsigned DEFAULT NULL,
  `updated_by` int(10) unsigned DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `customer_code` (`customer_code`),
  KEY `source_lead_id` (`source_lead_id`),
  KEY `assigned_to` (`assigned_to`),
  CONSTRAINT `fk_cust_assigned` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_cust_lead` FOREIGN KEY (`source_lead_id`) REFERENCES `leads` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `customers`
--

LOCK TABLES `customers` WRITE;
/*!40000 ALTER TABLE `customers` DISABLE KEYS */;
INSERT INTO `customers` VALUES (1,3,'CUST0001','2026-06-01','spantiles.com','Retail Customer','Interior Design','B2B','krishna@gmail.com','shreepad.com','','','Active','A-102, Swagat Status 2\r\nOff New CG Road, Near Doon Blossom School',NULL,NULL,'Chandkheda Ahmedabad','Gujarat','India','382424',NULL,NULL,NULL,NULL,NULL,NULL,'Converted from Lead: LEAD000001',1,NULL,1,NULL,'2026-06-01 17:54:14','2026-06-01 17:54:14',NULL),(2,4,'CUST0002','2026-06-02','Absolute Consultatns Pvt Ltd.','Retail Customer','Manufacturing','B2C','vishal@absolute.com','www.absolute.com','AHD54857DFGA','','Active','Karaka Building, Navrangpura\r\nNear Farki Hotel',NULL,NULL,'Ahmedabad','Gujarat','India','380009',NULL,NULL,NULL,NULL,NULL,NULL,'Converted from Lead: LEAD000002\r\nThey want to close this deal very fast',1,NULL,1,NULL,'2026-06-01 20:00:59','2026-06-01 20:00:59',NULL);
/*!40000 ALTER TABLE `customers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `employees`
--

DROP TABLE IF EXISTS `employees`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `employees` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned DEFAULT NULL,
  `emp_code` varchar(20) DEFAULT NULL,
  `name` varchar(150) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `department` varchar(100) DEFAULT NULL,
  `branch` varchar(100) DEFAULT NULL,
  `designation` varchar(100) DEFAULT NULL,
  `reporting_manager_id` int(10) unsigned DEFAULT NULL,
  `join_date` date DEFAULT NULL,
  `salary` decimal(12,2) DEFAULT 0.00,
  `salary_type` enum('monthly','weekly','daily','hourly') DEFAULT 'monthly',
  `address` text DEFAULT NULL,
  `emergency_contact` varchar(100) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `bank_name` varchar(100) DEFAULT NULL,
  `bank_account` varchar(30) DEFAULT NULL,
  `bank_ifsc` varchar(15) DEFAULT NULL,
  `status` enum('active','inactive','terminated') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `emp_code` (`emp_code`),
  UNIQUE KEY `unique_employee_user` (`user_id`),
  KEY `user_id` (`user_id`),
  KEY `employees_ibfk_rm` (`reporting_manager_id`),
  CONSTRAINT `employees_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `employees_ibfk_rm` FOREIGN KEY (`reporting_manager_id`) REFERENCES `employees` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `employees`
--

LOCK TABLES `employees` WRITE;
/*!40000 ALTER TABLE `employees` DISABLE KEYS */;
INSERT INTO `employees` VALUES (1,NULL,'EMP0001','Ravi Kumar','ravi@sushobha.com','+91 98765 43210','Management',NULL,'General Manager',NULL,'2022-01-01',75000.00,'monthly',NULL,NULL,NULL,NULL,NULL,NULL,'active','2026-05-31 00:43:13','2026-05-31 00:43:13'),(2,NULL,'EMP0002','Priya Sharma','priya@sushobha.com','+91 91234 56789','Sales',NULL,'Sales Manager',NULL,'2022-06-01',55000.00,'monthly',NULL,NULL,NULL,NULL,NULL,NULL,'active','2026-05-31 00:43:13','2026-05-31 00:43:13'),(3,4,'EMP0003','Anita Nair','anita@sushobha.com','+91 80123 45678','Finance',NULL,'Senior Accountant',NULL,'2023-01-15',50000.00,'monthly',NULL,NULL,NULL,NULL,NULL,NULL,'active','2026-05-31 00:43:13','2026-05-31 00:43:13'),(4,5,'EMP0004','Suresh Reddy','suresh@sushobha.com','+91 70987 65432','IT',NULL,'Software Developer',NULL,'2023-07-01',45000.00,'monthly',NULL,NULL,NULL,NULL,NULL,NULL,'active','2026-05-31 00:43:13','2026-05-31 00:43:13'),(5,NULL,'EMP0005','Kiran Bhat','kiran@sushobha.com','+91 99887 76655','Sales',NULL,'Sales Executive',NULL,'2024-01-01',35000.00,'monthly',NULL,NULL,NULL,NULL,NULL,NULL,'active','2026-05-31 00:43:13','2026-05-31 00:43:13'),(6,1,'EMP-0001','Super Admin','superadmin@sushobha.com','+91 99999 00001','Management','','Super Administrator',NULL,'2026-09-06',0.00,'monthly','','',NULL,'','','','active','2026-09-06 12:59:48','2026-09-06 13:11:20'),(7,7,'EMP-0007','Markand Desai','markand@sushobha.com','','Management','','Administrator',NULL,'2026-09-06',0.00,'monthly','','',NULL,'','','','active','2026-09-06 12:59:48','2026-09-06 13:14:18');
/*!40000 ALTER TABLE `employees` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `expense_categories`
--

DROP TABLE IF EXISTS `expense_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `expense_categories` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `expense_categories`
--

LOCK TABLES `expense_categories` WRITE;
/*!40000 ALTER TABLE `expense_categories` DISABLE KEYS */;
INSERT INTO `expense_categories` VALUES (1,'Office Rent',NULL,'2026-05-31 00:43:13'),(2,'Salaries',NULL,'2026-05-31 00:43:13'),(3,'Utilities',NULL,'2026-05-31 00:43:13'),(4,'Travel & Conveyance',NULL,'2026-05-31 00:43:13'),(5,'Marketing & Advertising',NULL,'2026-05-31 00:43:13'),(6,'Software Subscriptions',NULL,'2026-05-31 00:43:13'),(7,'Office Supplies',NULL,'2026-05-31 00:43:13'),(8,'Miscellaneous',NULL,'2026-05-31 00:43:13');
/*!40000 ALTER TABLE `expense_categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `expenses`
--

DROP TABLE IF EXISTS `expenses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `expenses` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `category_id` int(10) unsigned DEFAULT NULL,
  `title` varchar(200) NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `expense_date` date NOT NULL,
  `payment_method` enum('cash','bank_transfer','card','cheque','other') DEFAULT 'cash',
  `reference` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `attachment` varchar(255) DEFAULT NULL,
  `created_by` int(10) unsigned DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `category_id` (`category_id`),
  KEY `created_by` (`created_by`),
  KEY `idx_expense_date` (`expense_date`),
  CONSTRAINT `expenses_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `expense_categories` (`id`) ON DELETE SET NULL,
  CONSTRAINT `expenses_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `expenses`
--

LOCK TABLES `expenses` WRITE;
/*!40000 ALTER TABLE `expenses` DISABLE KEYS */;
INSERT INTO `expenses` VALUES (1,1,'Office Rent - April 2026',25000.00,'2026-04-01','bank_transfer',NULL,'Monthly office rent',NULL,NULL,'2026-05-31 00:43:13','2026-05-31 00:43:13'),(2,3,'Electricity Bill - April',3500.00,'2026-04-05','bank_transfer',NULL,'Electricity charges',NULL,NULL,'2026-05-31 00:43:13','2026-05-31 00:43:13'),(3,4,'Team Dinner - Client Visit',4200.00,'2026-04-10','card',NULL,'Team dinner after client demo',NULL,NULL,'2026-05-31 00:43:13','2026-05-31 00:43:13'),(4,5,'Google Ads Campaign',15000.00,'2026-04-01','card',NULL,'April digital marketing budget',NULL,NULL,'2026-05-31 00:43:13','2026-05-31 00:43:13'),(5,6,'Adobe Creative Cloud',3540.00,'2026-04-01','card',NULL,'Annual subscription / 12',NULL,NULL,'2026-05-31 00:43:13','2026-05-31 00:43:13'),(6,7,'Printer Ink & Toner',1800.00,'2026-04-15','cash',NULL,'Office supplies',NULL,NULL,'2026-05-31 00:43:13','2026-05-31 00:43:13'),(7,1,'Office Rent - May 2026',25000.00,'2026-05-01','bank_transfer',NULL,'Monthly office rent',NULL,NULL,'2026-05-31 00:43:13','2026-05-31 00:43:13'),(8,3,'Internet Bill - April',1200.00,'2026-04-01','bank_transfer',NULL,'Broadband charges',NULL,NULL,'2026-05-31 00:43:13','2026-05-31 00:43:13'),(9,4,'Fuel Reimbursement',2500.00,'2026-04-20','cash',NULL,'Sales team travel',NULL,NULL,'2026-05-31 00:43:13','2026-05-31 00:43:13'),(10,8,'Miscellaneous Expenses',800.00,'2026-04-25','cash',NULL,'Petty cash expenses',NULL,NULL,'2026-05-31 00:43:13','2026-05-31 00:43:13');
/*!40000 ALTER TABLE `expenses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `industry_types`
--

DROP TABLE IF EXISTS `industry_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `industry_types` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `type_name` varchar(150) NOT NULL,
  `sort_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `type_name` (`type_name`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `industry_types`
--

LOCK TABLES `industry_types` WRITE;
/*!40000 ALTER TABLE `industry_types` DISABLE KEYS */;
INSERT INTO `industry_types` VALUES (1,'Manufacturing',1,1,'2026-05-31 18:21:17'),(2,'Trading',2,1,'2026-05-31 18:21:17'),(3,'Service',3,1,'2026-05-31 18:21:17'),(4,'Retail',4,1,'2026-05-31 18:21:17'),(5,'Wholesale',5,1,'2026-05-31 18:21:17'),(6,'Construction',6,1,'2026-05-31 18:21:17'),(7,'Interior Design',7,1,'2026-05-31 18:21:17'),(8,'Real Estate',8,1,'2026-05-31 18:21:17'),(9,'Furniture',9,1,'2026-05-31 18:21:17'),(10,'Luxury Products',10,1,'2026-05-31 18:21:17'),(11,'Architecture Firm',11,1,'2026-05-31 18:21:17'),(12,'Hospitality',12,1,'2026-05-31 18:21:17'),(13,'IT & Technology',13,1,'2026-05-31 18:21:17'),(14,'Healthcare',14,1,'2026-05-31 18:21:17'),(15,'Education',15,1,'2026-05-31 18:21:17');
/*!40000 ALTER TABLE `industry_types` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `interested_products`
--

DROP TABLE IF EXISTS `interested_products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `interested_products` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `product_name` varchar(200) NOT NULL,
  `sort_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `product_name` (`product_name`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `interested_products`
--

LOCK TABLES `interested_products` WRITE;
/*!40000 ALTER TABLE `interested_products` DISABLE KEYS */;
INSERT INTO `interested_products` VALUES (1,'Partition Systems',1,1,'2026-05-31 18:21:16'),(2,'Shower Enclosures',2,1,'2026-05-31 18:21:16'),(3,'Flush Doors',3,1,'2026-05-31 18:21:16'),(4,'Cabinets & Storage Solutions',4,1,'2026-05-31 18:21:16'),(5,'Illuminated Walls',5,1,'2026-05-31 18:21:16'),(6,'Glass Surface',6,1,'2026-05-31 18:21:16'),(7,'LED Mirrors',7,1,'2026-05-31 18:21:16'),(8,'Modular Kitchen',8,1,'2026-05-31 18:21:16'),(9,'Wardrobe',9,1,'2026-05-31 18:21:16'),(10,'Vanity Units',10,1,'2026-05-31 18:21:16'),(11,'Decorative Panels',11,1,'2026-05-31 18:21:16'),(12,'Office Partitions',12,1,'2026-05-31 18:21:16'),(13,'Sliding Doors',13,1,'2026-05-31 18:21:16'),(14,'Cladding Panels',14,1,'2026-05-31 18:21:16'),(15,'Handrails & Balustrades',15,1,'2026-05-31 18:21:16');
/*!40000 ALTER TABLE `interested_products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `invoice_items`
--

DROP TABLE IF EXISTS `invoice_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `invoice_items` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `invoice_id` int(10) unsigned NOT NULL,
  `product_id` int(10) unsigned DEFAULT NULL,
  `description` varchar(250) NOT NULL,
  `qty` decimal(10,2) NOT NULL DEFAULT 1.00,
  `unit` varchar(30) DEFAULT 'Nos',
  `unit_price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `tax_rate` decimal(5,2) DEFAULT 0.00,
  `tax_amount` decimal(12,2) DEFAULT 0.00,
  `discount` decimal(10,2) DEFAULT 0.00,
  `line_total` decimal(12,2) NOT NULL DEFAULT 0.00,
  `sort_order` int(11) DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `invoice_id` (`invoice_id`),
  KEY `product_id` (`product_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `invoice_items`
--

LOCK TABLES `invoice_items` WRITE;
/*!40000 ALTER TABLE `invoice_items` DISABLE KEYS */;
INSERT INTO `invoice_items` VALUES (1,6,7,'Flush Door',1.00,'Nos',1000000.00,12.00,114000.00,0.00,1000000.00,0),(2,6,10,'Shower Enclousure',1.00,'Nos',130500.00,18.00,22315.50,0.00,130500.00,1);
/*!40000 ALTER TABLE `invoice_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `invoices`
--

DROP TABLE IF EXISTS `invoices`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `invoices` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `invoice_number` varchar(30) NOT NULL,
  `order_id` int(10) unsigned NOT NULL,
  `customer_id` int(10) unsigned NOT NULL,
  `status` enum('draft','sent','paid','partial','overdue','cancelled') DEFAULT 'draft',
  `issued_date` date NOT NULL,
  `due_date` date DEFAULT NULL,
  `subtotal` decimal(12,2) DEFAULT 0.00,
  `discount_amount` decimal(12,2) DEFAULT 0.00,
  `tax_amount` decimal(12,2) DEFAULT 0.00,
  `total` decimal(12,2) DEFAULT 0.00,
  `paid_amount` decimal(12,2) DEFAULT 0.00,
  `balance_due` decimal(12,2) DEFAULT 0.00,
  `notes` text DEFAULT NULL,
  `created_by` int(10) unsigned DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `invoice_number` (`invoice_number`),
  KEY `order_id` (`order_id`),
  KEY `customer_id` (`customer_id`),
  KEY `created_by` (`created_by`),
  KEY `idx_invoice_status` (`status`),
  CONSTRAINT `invoices_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`),
  CONSTRAINT `invoices_ibfk_2` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`),
  CONSTRAINT `invoices_ibfk_3` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `invoices`
--

LOCK TABLES `invoices` WRITE;
/*!40000 ALTER TABLE `invoices` DISABLE KEYS */;
INSERT INTO `invoices` VALUES (6,'INV0001',8,2,'draft','2026-06-03','2026-06-10',1130500.00,56525.00,136315.50,1210290.50,0.00,1210290.50,'Auto-generated from Order #ORD0006',4,'2026-06-03 06:53:49','2026-06-03 06:53:49');
/*!40000 ALTER TABLE `invoices` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `lead_addresses`
--

DROP TABLE IF EXISTS `lead_addresses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `lead_addresses` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `lead_id` int(10) unsigned NOT NULL,
  `address_type` varchar(100) DEFAULT NULL,
  `address_line1` text DEFAULT NULL,
  `address_line2` text DEFAULT NULL,
  `area` varchar(255) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL,
  `country` varchar(100) DEFAULT 'India',
  `pincode` varchar(20) DEFAULT NULL,
  `lat` decimal(10,8) DEFAULT NULL,
  `lng` decimal(11,8) DEFAULT NULL,
  `google_location` text DEFAULT NULL,
  `google_address` text DEFAULT NULL,
  `google_maps_link` text DEFAULT NULL,
  `is_primary` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `lead_id` (`lead_id`),
  CONSTRAINT `lead_addresses_ibfk_1` FOREIGN KEY (`lead_id`) REFERENCES `leads` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=39 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lead_addresses`
--

LOCK TABLES `lead_addresses` WRITE;
/*!40000 ALTER TABLE `lead_addresses` DISABLE KEYS */;
INSERT INTO `lead_addresses` VALUES (30,3,'Office Address','A-102, Swagat Status 2','Off New CG Road, Near Doon Blossom School',NULL,'Chandkheda Ahmedabad','Gujarat','India','382424',23.11201398,72.59417376,'23.112014, 72.594174','Doom Blossom Road, SabarmatiTaluka, Ahmedabad, Gujarat, 382424, India','https://www.google.com/maps?q=23.112013977773106,72.59417376294273',1,'2026-06-01 16:15:00','2026-06-01 16:15:00'),(31,4,'Office Address','Karaka Building, Navrangpura','Near Farki Hotel','Navrangpura','Ahmedabad','Gujarat','India','380009',23.11201163,72.59416969,'23.112012, 72.594170','Doom Blossom Road, SabarmatiTaluka, Ahmedabad, Gujarat, 382424, India','https://www.google.com/maps?q=23.11201163388454,72.5941696900821',1,'2026-06-01 19:38:29','2026-06-01 19:38:29'),(38,5,'Office Address','516, Gala empire, Opp TV Tower, Metro Station, ','Drive In Road,','Thaltej','Ahmedabad','Gujarat','India','380054',23.11201163,72.59416969,'23.112012, 72.594170','Doom Blossom Road, SabarmatiTaluka, Ahmedabad, Gujarat, 382424, India','https://www.google.com/maps?q=23.11201163388454,72.5941696900821',1,'2026-06-02 17:37:11','2026-06-02 17:37:11');
/*!40000 ALTER TABLE `lead_addresses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `lead_contacts`
--

DROP TABLE IF EXISTS `lead_contacts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `lead_contacts` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `lead_id` int(10) unsigned NOT NULL,
  `contact_type` varchar(100) DEFAULT 'Primary',
  `name` varchar(255) NOT NULL,
  `designation` varchar(100) DEFAULT NULL,
  `mobile` varchar(20) DEFAULT NULL,
  `alt_mobile` varchar(20) DEFAULT NULL,
  `whatsapp` varchar(20) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `visiting_card` text DEFAULT NULL,
  `is_primary` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `organization_name` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL,
  `pincode` varchar(20) DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `lead_id` (`lead_id`),
  CONSTRAINT `lead_contacts_ibfk_1` FOREIGN KEY (`lead_id`) REFERENCES `leads` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=52 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lead_contacts`
--

LOCK TABLES `lead_contacts` WRITE;
/*!40000 ALTER TABLE `lead_contacts` DISABLE KEYS */;
INSERT INTO `lead_contacts` VALUES (47,3,'Owner','RAVIANT N PARMAR',NULL,'09012548540',NULL,NULL,'krishna@gmail.com','[\"uploads\\/leads\\/cards\\/\\/6a1d5f49546a3_ChatGPT_Image_May_12__2026__02_48_17_PM.png\",\"uploads\\/leads\\/cards\\/\\/6a1d5f6ed3c84_WhatsApp_Image_2026-05-07_at_9.39.08_PM.jpeg\"]',1,'2026-06-01 16:15:00',NULL,NULL,NULL,NULL,NULL,NULL),(48,3,'Owner','Dhruv Ravikant Parmar',NULL,'07043382023',NULL,NULL,'parmardhruv96@gmail.com',NULL,0,'2026-06-01 16:15:00',NULL,NULL,NULL,NULL,NULL,NULL),(49,4,'Owner','Mahendra Singh Rathore','Employee','9887596515',NULL,'9887596515','mahendra@gmail.com','[\"uploads\\/leads\\/cards\\/6a1d619d69bd9_ChatGPT_Image_May_12__2026__02_48_17_PM.png\"]',1,'2026-06-01 19:38:29',NULL,NULL,NULL,NULL,NULL,NULL),(50,5,'Owner','Ranjit Srivastava','Owner','9855498542',NULL,NULL,'ranjit@camrola.com','[\"uploads\\/leads\\/cards\\/6a1de34897947_ChatGPT_Image_May_12__2026__02_48_17_PM.png\"]',1,'2026-06-01 19:53:44',NULL,NULL,NULL,NULL,NULL,NULL),(51,5,'Architect','Mahendra Sandhu','Manager','9898989999',NULL,'9898989999','mahendra@gmail.com',NULL,0,'2026-06-02 09:58:15',NULL,NULL,NULL,NULL,NULL,NULL);
/*!40000 ALTER TABLE `lead_contacts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `lead_documents`
--

DROP TABLE IF EXISTS `lead_documents`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `lead_documents` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `lead_id` int(10) unsigned NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `file_name` varchar(255) NOT NULL,
  `file_type` varchar(100) DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `remark` text DEFAULT NULL,
  `uploaded_from` enum('Mobile','Device') DEFAULT 'Device',
  `uploaded_by` int(10) unsigned DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `lead_id` (`lead_id`),
  CONSTRAINT `lead_documents_ibfk_1` FOREIGN KEY (`lead_id`) REFERENCES `leads` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lead_documents`
--

LOCK TABLES `lead_documents` WRITE;
/*!40000 ALTER TABLE `lead_documents` DISABLE KEYS */;
INSERT INTO `lead_documents` VALUES (1,3,'uploads/leads/6a1ca67154aab_cv.jpeg','cv.jpeg','image/jpeg','Site Media','','Device',1,'2026-05-31 21:21:53'),(2,4,'uploads/leads/6a1d62577d0b5_shricjw.png','shricjw.png','image/png','Site Media','','Device',1,'2026-06-01 10:43:35'),(3,3,'uploads/leads/6a1d6274043d4_shricjw.png','shricjw.png','image/png','Site Media','','Mobile',1,'2026-06-01 10:44:04'),(4,4,'uploads/leads/999c8204fd2317714ed5b26902bfb982.png','logo.png','image/png','Site Media',NULL,'Device',NULL,'2026-06-06 09:06:48');
/*!40000 ALTER TABLE `lead_documents` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `lead_interested_products`
--

DROP TABLE IF EXISTS `lead_interested_products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `lead_interested_products` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `lead_id` int(10) unsigned NOT NULL,
  `product_name` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `lead_id` (`lead_id`),
  CONSTRAINT `lead_interested_products_ibfk_1` FOREIGN KEY (`lead_id`) REFERENCES `leads` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=125 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lead_interested_products`
--

LOCK TABLES `lead_interested_products` WRITE;
/*!40000 ALTER TABLE `lead_interested_products` DISABLE KEYS */;
INSERT INTO `lead_interested_products` VALUES (86,3,'Shower Enclosures'),(87,3,'LED Mirrors'),(88,3,'Modular Kitchen'),(89,4,'Partition Systems'),(90,4,'Glass Surface'),(91,4,'Vanity Units'),(121,5,'LED Mirrors'),(122,5,'Wardrobe'),(123,5,'Vanity Units'),(124,5,'Decorative Panels');
/*!40000 ALTER TABLE `lead_interested_products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `lead_meetings`
--

DROP TABLE IF EXISTS `lead_meetings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `lead_meetings` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `lead_id` int(10) unsigned NOT NULL,
  `status` varchar(50) DEFAULT 'Scheduled',
  `priority` varchar(20) DEFAULT 'Medium',
  `meeting_with` varchar(255) DEFAULT NULL,
  `type` varchar(100) DEFAULT NULL,
  `purpose` text DEFAULT NULL,
  `followup_date` datetime DEFAULT NULL,
  `project_start_date` date DEFAULT NULL,
  `expected_completion_date` date DEFAULT NULL,
  `sales_stage` varchar(100) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_by` int(10) unsigned DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `lead_id` (`lead_id`),
  KEY `created_by` (`created_by`),
  CONSTRAINT `lead_meetings_ibfk_1` FOREIGN KEY (`lead_id`) REFERENCES `leads` (`id`) ON DELETE CASCADE,
  CONSTRAINT `lead_meetings_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lead_meetings`
--

LOCK TABLES `lead_meetings` WRITE;
/*!40000 ALTER TABLE `lead_meetings` DISABLE KEYS */;
INSERT INTO `lead_meetings` VALUES (1,3,'High','Medium','Dhruv','Telephonic','Test','2026-06-10 12:00:00',NULL,NULL,'Stage 3',NULL,1,'2026-05-31 21:21:53'),(2,3,'High','Medium','Dhruv Ravikant Parmar','Telephonic','tuyty','2026-07-09 00:00:00',NULL,NULL,'Qualification',NULL,1,'2026-05-31 21:59:45'),(3,4,'High','Medium','Mahendra Singh Rathore','Office Meeting','Customer demainds many things with unwanted Rates','2026-06-10 00:00:00',NULL,NULL,'Proposal',NULL,1,'2026-06-01 10:40:29'),(4,4,'High','Medium','Mahendra Singh Rathore','Office Meeting','Meeting Completed','2026-06-03 00:00:00',NULL,NULL,'Proposal',NULL,1,'2026-06-01 14:11:30'),(9,5,'Urgent','Medium','Ranjit Srivastava','Quotation Review','We can win the Lead','2026-06-10 01:17:00',NULL,NULL,'Negotiation',NULL,1,'2026-06-01 19:53:44'),(10,5,'High','Medium','RAVIANT N PARMAR','Office Meeting','','2026-06-11 22:23:00',NULL,NULL,'Qualification',NULL,4,'2026-06-02 16:53:09');
/*!40000 ALTER TABLE `lead_meetings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `lead_priorities`
--

DROP TABLE IF EXISTS `lead_priorities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `lead_priorities` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `priority_name` varchar(100) NOT NULL,
  `color_code` varchar(20) DEFAULT '#64748b',
  `sort_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `priority_name` (`priority_name`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lead_priorities`
--

LOCK TABLES `lead_priorities` WRITE;
/*!40000 ALTER TABLE `lead_priorities` DISABLE KEYS */;
INSERT INTO `lead_priorities` VALUES (1,'Cold Lead','#93c5fd',1,1,'2026-05-31 18:21:16'),(2,'Warm Lead','#fdba74',2,1,'2026-05-31 18:21:16'),(3,'Hot Lead','#f87171',3,1,'2026-05-31 18:21:16'),(7,'Lost Lead','#94a3b8',7,1,'2026-05-31 18:21:16');
/*!40000 ALTER TABLE `lead_priorities` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `lead_product_types`
--

DROP TABLE IF EXISTS `lead_product_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `lead_product_types` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `type_name` varchar(150) NOT NULL,
  `sort_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `type_name` (`type_name`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lead_product_types`
--

LOCK TABLES `lead_product_types` WRITE;
/*!40000 ALTER TABLE `lead_product_types` DISABLE KEYS */;
INSERT INTO `lead_product_types` VALUES (1,'Bespoke',1,1,'2026-05-31 18:21:16'),(2,'Turnkey',2,1,'2026-05-31 18:21:16'),(3,'Supply Only',3,1,'2026-05-31 18:21:16'),(4,'Labour Only',4,1,'2026-05-31 18:21:16');
/*!40000 ALTER TABLE `lead_product_types` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `lead_sources`
--

DROP TABLE IF EXISTS `lead_sources`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `lead_sources` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `source_name` varchar(150) NOT NULL,
  `color_code` varchar(20) DEFAULT '#64748b',
  `sort_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `source_name` (`source_name`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lead_sources`
--

LOCK TABLES `lead_sources` WRITE;
/*!40000 ALTER TABLE `lead_sources` DISABLE KEYS */;
INSERT INTO `lead_sources` VALUES (1,'Website','#3b82f6',1,1,'2026-05-31 18:21:16'),(2,'Facebook','#8b5cf6',2,1,'2026-05-31 18:21:16'),(3,'WhatsApp','#f59e0b',3,1,'2026-05-31 18:21:16'),(4,'Instagram','#f97316',4,1,'2026-05-31 18:21:16'),(5,'Google','#4285F4',5,1,'2026-05-31 18:21:16'),(6,'Referral','#E1306C',6,1,'2026-05-31 18:21:16'),(7,'Exhibition','#1877F2',7,1,'2026-05-31 18:21:16'),(8,'Direct Call\r\n','#64748b',8,1,'2026-05-31 18:21:16');
/*!40000 ALTER TABLE `lead_sources` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `lead_statuses`
--

DROP TABLE IF EXISTS `lead_statuses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `lead_statuses` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `status_name` varchar(100) NOT NULL,
  `color_code` varchar(20) DEFAULT '#64748b',
  `sort_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `status_name` (`status_name`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lead_statuses`
--

LOCK TABLES `lead_statuses` WRITE;
/*!40000 ALTER TABLE `lead_statuses` DISABLE KEYS */;
INSERT INTO `lead_statuses` VALUES (1,'New Lead','#3b82f6',1,1,'2026-05-31 18:21:16'),(2,'Contact Attempted ','#6366f1',2,1,'2026-05-31 18:21:16'),(3,'Qualified','#64748b',3,1,'2026-06-01 13:46:54'),(4,'Warm Lead','#64748b',4,1,'2026-06-01 13:46:54'),(6,'Cold Lead','#64748b',6,1,'2026-06-01 13:47:45'),(7,'Lost Lead','#64748b',7,1,'2026-06-01 13:47:45'),(8,'Hot Lead','#64748b',8,1,'2026-06-01 13:48:00'),(10,'Proposal Sent','#22c55e',10,1,'2026-05-31 18:21:16'),(11,'Won','#16a34a',11,1,'2026-05-31 18:21:16'),(12,'Contacted','#ef4444',12,1,'2026-05-31 18:21:16');
/*!40000 ALTER TABLE `lead_statuses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `lead_timeline`
--

DROP TABLE IF EXISTS `lead_timeline`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `lead_timeline` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `lead_id` int(10) unsigned NOT NULL,
  `user_id` int(10) unsigned DEFAULT NULL,
  `action_type` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `metadata` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`metadata`)),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `lead_id` (`lead_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `lead_timeline_ibfk_1` FOREIGN KEY (`lead_id`) REFERENCES `leads` (`id`) ON DELETE CASCADE,
  CONSTRAINT `lead_timeline_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=66 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lead_timeline`
--

LOCK TABLES `lead_timeline` WRITE;
/*!40000 ALTER TABLE `lead_timeline` DISABLE KEYS */;
INSERT INTO `lead_timeline` VALUES (1,3,1,'Created','Lead LEAD000001 created.',NULL,'2026-05-31 21:21:53'),(2,3,1,'Updated','Lead details updated.',NULL,'2026-05-31 21:46:15'),(3,3,1,'Updated','Lead details updated.',NULL,'2026-05-31 21:47:10'),(4,3,1,'Updated','Lead details updated.',NULL,'2026-05-31 21:59:45'),(5,3,1,'Updated','Lead details updated.',NULL,'2026-05-31 22:09:47'),(6,3,1,'Updated','Lead details updated.',NULL,'2026-06-01 07:58:40'),(7,3,1,'Updated','Lead details updated.',NULL,'2026-06-01 08:12:54'),(8,3,1,'Updated','Lead details updated.',NULL,'2026-06-01 08:41:30'),(9,3,1,'Updated','Lead details updated.',NULL,'2026-06-01 08:49:31'),(10,3,1,'Updated','Lead details updated.',NULL,'2026-06-01 08:57:42'),(11,3,1,'Updated','Lead details updated.',NULL,'2026-06-01 09:03:31'),(12,3,1,'Updated','Lead details updated.',NULL,'2026-06-01 09:09:09'),(13,3,1,'Updated','Lead details updated.',NULL,'2026-06-01 09:09:36'),(14,3,1,'Updated','Lead details updated.',NULL,'2026-06-01 10:29:42'),(15,3,1,'Updated','Lead details updated.',NULL,'2026-06-01 10:31:45'),(16,3,1,'Updated','Lead details updated.',NULL,'2026-06-01 10:32:13'),(17,3,1,'Updated','Lead details updated.',NULL,'2026-06-01 10:33:34'),(18,3,1,'Updated','Lead details updated.',NULL,'2026-06-01 10:34:25'),(19,4,1,'Created','Lead LEAD000002 created.',NULL,'2026-06-01 10:40:29'),(20,4,1,'Updated','Lead details updated.',NULL,'2026-06-01 10:42:36'),(21,4,1,'Updated','Lead details updated.',NULL,'2026-06-01 10:43:35'),(22,3,1,'Updated','Lead details updated.',NULL,'2026-06-01 10:44:04'),(23,4,1,'Updated','Lead details updated.',NULL,'2026-06-01 11:20:22'),(24,4,1,'Updated','Lead details updated.',NULL,'2026-06-01 11:20:55'),(25,4,1,'Updated','Lead details updated.',NULL,'2026-06-01 11:21:32'),(26,4,1,'Updated','Lead details updated.',NULL,'2026-06-01 11:22:05'),(27,4,1,'Updated','Lead details updated.',NULL,'2026-06-01 13:35:16'),(28,4,1,'Updated','Lead details updated.',NULL,'2026-06-01 13:59:32'),(29,4,1,'Update','Meeting updated (Office Meeting). Status updated to: Qualified',NULL,'2026-06-01 14:10:18'),(30,4,1,'Meeting','Meeting recorded: Office Meeting with Mahendra Singh Rathore. Status ΓåÆ Won. Next follow-up: 2026-06-03',NULL,'2026-06-01 14:11:30'),(31,3,1,'Update','Meeting updated (Telephonic). Status updated to: New Lead',NULL,'2026-06-01 14:24:32'),(32,3,1,'Meeting','Meeting recorded: Telephonic with RAVIANT N PARMAR. Status ΓåÆ Warm Lead. Next follow-up: 2026-08-04T19:55',NULL,'2026-06-01 14:25:24'),(33,3,1,'Update','Meeting updated (Telephonic). Status updated to: Warm Lead',NULL,'2026-06-01 14:26:24'),(34,3,1,'Meeting','Meeting deleted: Telephonic',NULL,'2026-06-01 14:42:30'),(35,3,1,'Update','Meeting updated (Telephonic). Status updated to: Contact Attempted ',NULL,'2026-06-01 14:42:47'),(36,3,1,'Update','Meeting updated (Telephonic). Status updated to: Cold Lead',NULL,'2026-06-01 14:43:39'),(37,3,1,'Update','Meeting updated (Telephonic). Status updated to: Warm Lead',NULL,'2026-06-01 14:43:56'),(39,3,1,'Update','Meeting updated (Telephonic). Status updated to: Won',NULL,'2026-06-01 14:50:35'),(40,3,1,'Update','Meeting updated (Telephonic). Status updated to: Won',NULL,'2026-06-01 14:52:06'),(41,3,1,'Update','Meeting updated (Telephonic). Status updated to: Qualified',NULL,'2026-06-01 14:55:47'),(42,4,1,'Update','Meeting updated (Office Meeting). Status updated to: Hot Lead',NULL,'2026-06-01 14:56:33'),(43,4,1,'Update','Meeting updated (Office Meeting). Status updated to: Qualified',NULL,'2026-06-01 14:56:48'),(44,4,1,'Update','Meeting updated (Office Meeting). Status updated to: Hot Lead',NULL,'2026-06-01 14:57:01'),(45,4,1,'Update','Meeting updated (Office Meeting). Status updated to: Cold Lead',NULL,'2026-06-01 14:57:13'),(46,3,1,'Update','Meeting updated (Telephonic). Status updated to: Won',NULL,'2026-06-01 14:58:36'),(47,4,1,'Update','Meeting updated (Office Meeting). Status updated to: Qualified',NULL,'2026-06-01 15:01:58'),(48,4,1,'Update','Meeting updated (Office Meeting). Status updated to: Contact Attempted ',NULL,'2026-06-01 15:02:07'),(49,4,1,'Update','Meeting updated (Office Meeting). Status updated to: Hot Lead',NULL,'2026-06-01 15:02:19'),(50,4,1,'Update','Meeting updated (Office Meeting). Status updated to: Hot Lead',NULL,'2026-06-01 15:02:33'),(51,3,1,'Meeting','Meeting deleted: Demo',NULL,'2026-06-01 16:14:48'),(52,3,1,'Meeting','Meeting deleted: Demo',NULL,'2026-06-01 16:14:52'),(53,3,1,'Updated','Lead details updated.',NULL,'2026-06-01 16:15:00'),(54,3,1,'Update','Meeting updated (Telephonic). Status updated to: Won',NULL,'2026-06-01 16:15:29'),(55,4,1,'Updated','Lead details updated.',NULL,'2026-06-01 19:38:29'),(56,4,1,'Update','Meeting updated (Office Meeting). Status updated to: Won',NULL,'2026-06-01 19:39:02'),(57,5,1,'Created','Lead LEAD000003 created.',NULL,'2026-06-01 19:53:44'),(58,5,4,'Updated','Lead details updated.',NULL,'2026-06-02 16:30:22'),(59,5,4,'Updated','Lead details updated.',NULL,'2026-06-02 16:30:54'),(60,5,4,'Updated','Updated: Estimated Budget to 500000.',NULL,'2026-06-02 16:33:47'),(61,5,4,'Updated','Updated: Estimated Budget to 500000.',NULL,'2026-06-02 16:34:00'),(62,5,4,'Updated','Updated: Estimated Budget to 500000.',NULL,'2026-06-02 16:37:18'),(63,5,4,'Meeting','Meeting recorded: Office Meeting with RAVIANT N PARMAR. Status ΓåÆ Qualified. Next follow-up: 2026-06-11T22:23',NULL,'2026-06-02 16:53:09'),(64,5,4,'Updated','Updated: Status to None, Estimated Budget to 500000.',NULL,'2026-06-02 17:37:11'),(65,4,4,'Document','Uploaded 1 new document(s).',NULL,'2026-06-06 09:06:48');
/*!40000 ALTER TABLE `lead_timeline` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `lead_types`
--

DROP TABLE IF EXISTS `lead_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `lead_types` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `type_name` varchar(150) NOT NULL,
  `color_code` varchar(20) DEFAULT '#64748b',
  `sort_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `type_name` (`type_name`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lead_types`
--

LOCK TABLES `lead_types` WRITE;
/*!40000 ALTER TABLE `lead_types` DISABLE KEYS */;
INSERT INTO `lead_types` VALUES (1,'Website','#3b82f6',1,1,'2026-05-31 18:21:16'),(2,'Instagram','#E1306C',2,1,'2026-05-31 18:21:16'),(3,'Facebook','#1877F2',3,1,'2026-05-31 18:21:16'),(4,'Google Ads','#4285F4',4,1,'2026-05-31 18:21:16'),(5,'WhatsApp','#25D366',5,1,'2026-05-31 18:21:16'),(6,'Referral','#22c55e',6,1,'2026-05-31 18:21:16'),(7,'Dealer Network','#a78bfa',7,1,'2026-05-31 18:21:16'),(8,'Exhibition','#06b6d4',8,1,'2026-05-31 18:21:16'),(9,'Cold Calling','#94a3b8',9,1,'2026-05-31 18:21:16'),(10,'Export Inquiry','#0ea5e9',10,1,'2026-05-31 18:21:16');
/*!40000 ALTER TABLE `lead_types` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `leads`
--

DROP TABLE IF EXISTS `leads`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `leads` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `lead_code` varchar(50) NOT NULL,
  `lead_date` date NOT NULL,
  `site_stage` varchar(100) DEFAULT NULL,
  `project_type` varchar(100) DEFAULT NULL,
  `lead_type` varchar(100) DEFAULT NULL,
  `lead_source` varchar(100) DEFAULT NULL,
  `lead_priority` varchar(100) DEFAULT NULL,
  `lead_status` varchar(100) DEFAULT NULL,
  `expected_closing_date` date DEFAULT NULL,
  `next_followup_date` datetime DEFAULT NULL,
  `actual_followup_date` datetime DEFAULT NULL,
  `assigned_to` int(10) unsigned DEFAULT NULL,
  `company_name` varchar(255) DEFAULT NULL,
  `company_type` varchar(100) DEFAULT NULL,
  `industry_type` varchar(100) DEFAULT NULL,
  `business_category` varchar(100) DEFAULT NULL,
  `company_email` varchar(255) DEFAULT NULL,
  `company_website` varchar(255) DEFAULT NULL,
  `gst_number` varchar(50) DEFAULT NULL,
  `tin_number` varchar(50) DEFAULT NULL,
  `company_status` varchar(50) DEFAULT 'Active',
  `address_line1` text DEFAULT NULL,
  `address_line2` text DEFAULT NULL,
  `area` varchar(255) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL,
  `country` varchar(100) DEFAULT 'India',
  `pincode` varchar(20) DEFAULT NULL,
  `approx_area_sqft` decimal(15,2) DEFAULT NULL,
  `lat` decimal(10,8) DEFAULT NULL,
  `lng` decimal(11,8) DEFAULT NULL,
  `google_location` text DEFAULT NULL,
  `google_address` text DEFAULT NULL,
  `google_maps_link` text DEFAULT NULL,
  `product_type` varchar(100) DEFAULT NULL,
  `requirement_description` text DEFAULT NULL,
  `estimated_budget` decimal(15,2) DEFAULT 0.00,
  `purchase_timeline` varchar(100) DEFAULT NULL,
  `competitor_info` text DEFAULT NULL,
  `created_by` int(10) unsigned DEFAULT NULL,
  `updated_by` int(10) unsigned DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` timestamp NULL DEFAULT NULL,
  `converted_date` datetime DEFAULT NULL,
  `converted_by` int(10) unsigned DEFAULT NULL,
  `is_converted` tinyint(1) DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `lead_code` (`lead_code`),
  KEY `assigned_to` (`assigned_to`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`),
  KEY `idx_lead_status` (`lead_status`),
  KEY `idx_lead_priority` (`lead_priority`),
  KEY `idx_lead_date` (`lead_date`),
  CONSTRAINT `leads_ibfk_1` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `leads_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `leads_ibfk_3` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `leads`
--

LOCK TABLES `leads` WRITE;
/*!40000 ALTER TABLE `leads` DISABLE KEYS */;
INSERT INTO `leads` VALUES (3,'LEAD000001','2026-06-01','Flooring Work','Residential',NULL,'Facebook','Warm Lead','Won',NULL,'2026-06-04 00:00:00','2026-07-09 00:00:00',4,'spantiles.com','Individual','Interior Design','B2B','krishna@gmail.com','shreepad.com',NULL,NULL,'Inactive','A-102, Swagat Status 2','Off New CG Road, Near Doon Blossom School',NULL,'Chandkheda Ahmedabad','Gujarat','India','382424',0.00,23.11201398,72.59417376,'23.112014, 72.594174','Doom Blossom Road, SabarmatiTaluka, Ahmedabad, Gujarat, 382424, India','https://www.google.com/maps?q=23.112013977773106,72.59417376294273','Bespoke',NULL,120000.00,'2 months',NULL,1,1,'2026-05-31 21:21:53','2026-06-01 17:54:14',NULL,'2026-06-01 23:24:14',1,1),(4,'LEAD000002','2026-06-01','Structure Construction','Commercial',NULL,'Facebook','Warm Lead','Won',NULL,'2026-07-16 00:00:00','2026-06-03 00:00:00',NULL,'Absolute Consultatns Pvt Ltd.','Proprietorship\r\n','Manufacturing',NULL,'vishal@absolute.com','www.absolute.com','AHD54857DFGA',NULL,'Active','Karaka Building, Navrangpura','Near Farki Hotel','Navrangpura','Ahmedabad','Gujarat','India','380009',NULL,23.11201163,72.59416969,'23.112012, 72.594170','Doom Blossom Road, SabarmatiTaluka, Ahmedabad, Gujarat, 382424, India','https://www.google.com/maps?q=23.11201163388454,72.5941696900821','Bespoke','They want to close this deal very fast',5000000.00,'Immediate','Somani tiles already floated',1,1,'2026-06-01 10:40:29','2026-06-01 20:00:59',NULL,'2026-06-02 01:30:59',1,1),(5,'LEAD000003','2026-06-02','Plastering Stage','Residential',NULL,'WhatsApp','Hot Lead','',NULL,'2026-06-05 01:17:00',NULL,4,'Camrola Pvt Ltd.','Pvt Ltd','Construction',NULL,'rajesh@sushobha.com','sushobha.com','AHD54857DFGA',NULL,'Active','516, Gala empire, Opp TV Tower, Metro Station, ','Drive In Road,','Thaltej','Ahmedabad','Gujarat','India','380054',NULL,23.11201163,72.59416969,'23.112012, 72.594170','Doom Blossom Road, SabarmatiTaluka, Ahmedabad, Gujarat, 382424, India','https://www.google.com/maps?q=23.11201163388454,72.5941696900821','Bespoke','Inauguration Planning for this month only',500000.00,'Immediate','Somani Tiles is chasing for favorable price',1,4,'2026-06-01 19:53:44','2026-06-02 17:37:11',NULL,NULL,NULL,0);
/*!40000 ALTER TABLE `leads` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `meeting_statuses`
--

DROP TABLE IF EXISTS `meeting_statuses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `meeting_statuses` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `status_name` varchar(100) NOT NULL,
  `color_code` varchar(20) DEFAULT '#64748b',
  `sort_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `status_name` (`status_name`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `meeting_statuses`
--

LOCK TABLES `meeting_statuses` WRITE;
/*!40000 ALTER TABLE `meeting_statuses` DISABLE KEYS */;
INSERT INTO `meeting_statuses` VALUES (1,'Urgent','#3b82f6',1,1,'2026-05-31 18:21:17'),(2,'High','#22c55e',2,1,'2026-05-31 18:21:17'),(3,'Medium','#f59e0b',3,1,'2026-05-31 18:21:17'),(4,'Low','#ef4444',4,1,'2026-05-31 18:21:17'),(5,'Informal','#8b5cf6',5,1,'2026-05-31 18:21:17'),(6,'KYC','#8b5cf6',6,0,'2026-06-01 10:05:56');
/*!40000 ALTER TABLE `meeting_statuses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `meeting_types`
--

DROP TABLE IF EXISTS `meeting_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `meeting_types` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `type_name` varchar(150) NOT NULL,
  `sort_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `type_name` (`type_name`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `meeting_types`
--

LOCK TABLES `meeting_types` WRITE;
/*!40000 ALTER TABLE `meeting_types` DISABLE KEYS */;
INSERT INTO `meeting_types` VALUES (1,'Site Visit',1,1,'2026-05-31 18:21:17'),(2,'Office Meeting',2,1,'2026-05-31 18:21:17'),(3,'Telephonic',3,1,'2026-05-31 18:21:17'),(4,'Virtual Meeting',4,1,'2026-05-31 18:21:17'),(5,'Quotation Review',5,1,'2026-05-31 18:21:17'),(6,'Negotiation',6,1,'2026-05-31 18:21:17'),(7,'Project Review',7,1,'2026-05-31 18:21:17'),(8,'Follow-up',8,1,'2026-05-31 18:21:17'),(9,'Dealer Network',9,1,'2026-05-31 18:21:17'),(10,'Client Discussion',10,1,'2026-05-31 18:21:17'),(11,'Material Discussion',11,1,'2026-05-31 18:21:17'),(12,'Demo',12,1,'2026-05-31 18:21:17');
/*!40000 ALTER TABLE `meeting_types` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notes`
--

DROP TABLE IF EXISTS `notes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `notes` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned NOT NULL,
  `module` varchar(50) NOT NULL,
  `record_id` int(10) unsigned NOT NULL,
  `note` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `idx_notes_module` (`module`,`record_id`),
  CONSTRAINT `notes_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notes`
--

LOCK TABLES `notes` WRITE;
/*!40000 ALTER TABLE `notes` DISABLE KEYS */;
/*!40000 ALTER TABLE `notes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `notifications` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned DEFAULT NULL,
  `title` varchar(200) NOT NULL,
  `message` text DEFAULT NULL,
  `type` enum('info','success','warning','danger') DEFAULT 'info',
  `link` varchar(255) DEFAULT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notifications`
--

LOCK TABLES `notifications` WRITE;
/*!40000 ALTER TABLE `notifications` DISABLE KEYS */;
INSERT INTO `notifications` VALUES (6,4,'Approval Required','Quotation QT0001 has been updated and requires re-approval.','warning','/modules/quotations/view.php?id=13',0,'2026-06-02 19:02:12'),(7,1,'Approval Required','Quotation QT0001 has been updated and requires re-approval.','warning','/modules/quotations/view.php?id=13',0,'2026-06-02 19:02:12'),(8,5,'Approval Required','Quotation QT0001 has been updated and requires re-approval.','warning','/modules/quotations/view.php?id=13',0,'2026-06-02 19:02:12'),(9,4,'Approval Required','Quotation QT0002 has been updated and requires re-approval.','warning','/modules/quotations/view.php?id=14',0,'2026-06-02 19:57:18'),(11,7,'Approval Required','Quotation QT0002 has been updated and requires re-approval.','warning','/modules/quotations/view.php?id=14',0,'2026-06-02 19:57:18'),(13,1,'Approval Required','Quotation QT0002 has been updated and requires re-approval.','warning','/modules/quotations/view.php?id=14',0,'2026-06-02 19:57:18'),(14,5,'Approval Required','Quotation QT0002 has been updated and requires re-approval.','warning','/modules/quotations/view.php?id=14',0,'2026-06-02 19:57:18');
/*!40000 ALTER TABLE `notifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `order_items` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` int(10) unsigned NOT NULL,
  `product_id` int(10) unsigned DEFAULT NULL,
  `description` varchar(250) NOT NULL,
  `qty` decimal(10,2) NOT NULL DEFAULT 1.00,
  `unit` varchar(30) DEFAULT 'Nos',
  `unit_price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `tax_rate` decimal(5,2) DEFAULT 0.00,
  `tax_amount` decimal(12,2) DEFAULT 0.00,
  `discount` decimal(10,2) DEFAULT 0.00,
  `line_total` decimal(12,2) NOT NULL DEFAULT 0.00,
  `sort_order` int(11) DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_items`
--

LOCK TABLES `order_items` WRITE;
/*!40000 ALTER TABLE `order_items` DISABLE KEYS */;
INSERT INTO `order_items` VALUES (9,8,7,'Flush Door',1.00,'Nos',1000000.00,12.00,114000.00,0.00,1000000.00,0),(10,8,10,'Shower Enclousure',1.00,'Nos',130500.00,18.00,22315.50,0.00,130500.00,1);
/*!40000 ALTER TABLE `order_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `orders` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `order_number` varchar(30) NOT NULL,
  `quotation_id` int(10) unsigned DEFAULT NULL,
  `customer_id` int(10) unsigned NOT NULL,
  `status` enum('pending','processing','shipped','delivered','cancelled') DEFAULT 'pending',
  `delivery_date` date DEFAULT NULL,
  `payment_status` enum('unpaid','partial','paid') DEFAULT 'unpaid',
  `subtotal` decimal(12,2) DEFAULT 0.00,
  `discount_type` enum('fixed','percent') DEFAULT 'fixed',
  `discount_value` decimal(10,2) DEFAULT 0.00,
  `discount_amount` decimal(12,2) DEFAULT 0.00,
  `tax_amount` decimal(12,2) DEFAULT 0.00,
  `shipping_charges` decimal(10,2) DEFAULT 0.00,
  `total` decimal(12,2) DEFAULT 0.00,
  `paid_amount` decimal(12,2) DEFAULT 0.00,
  `notes` text DEFAULT NULL,
  `terms` text DEFAULT NULL,
  `shipping_address` text DEFAULT NULL,
  `created_by` int(10) unsigned DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `order_number` (`order_number`),
  KEY `customer_id` (`customer_id`),
  KEY `quotation_id` (`quotation_id`),
  KEY `created_by` (`created_by`),
  KEY `idx_order_status` (`status`),
  KEY `idx_order_payment` (`payment_status`),
  CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`),
  CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`quotation_id`) REFERENCES `quotations` (`id`) ON DELETE SET NULL,
  CONSTRAINT `orders_ibfk_3` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
INSERT INTO `orders` VALUES (8,'ORD0006',14,2,'pending',NULL,'unpaid',1130500.00,'percent',5.00,56525.00,136315.50,0.00,1210290.50,0.00,'','1. Quotation valid for 30 days.\r\n2. Payment: 100% advance.',NULL,4,'2026-06-02 19:21:42','2026-06-02 19:21:42');
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `payments`
--

DROP TABLE IF EXISTS `payments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `payments` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `invoice_id` int(10) unsigned NOT NULL,
  `customer_id` int(10) unsigned NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `payment_date` date NOT NULL,
  `method` enum('cash','bank_transfer','cheque','upi','card','other') DEFAULT 'cash',
  `reference` varchar(100) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_by` int(10) unsigned DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `invoice_id` (`invoice_id`),
  KEY `customer_id` (`customer_id`),
  KEY `created_by` (`created_by`),
  CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`id`),
  CONSTRAINT `payments_ibfk_2` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`),
  CONSTRAINT `payments_ibfk_3` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payments`
--

LOCK TABLES `payments` WRITE;
/*!40000 ALTER TABLE `payments` DISABLE KEYS */;
/*!40000 ALTER TABLE `payments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `product_categories`
--

DROP TABLE IF EXISTS `product_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `product_categories` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_categories`
--

LOCK TABLES `product_categories` WRITE;
/*!40000 ALTER TABLE `product_categories` DISABLE KEYS */;
INSERT INTO `product_categories` VALUES (1,'Engg Home Decor Products',NULL,'2026-05-31 00:43:13'),(2,'Wooden Furniture',NULL,'2026-05-31 00:43:13'),(3,'Ceramic Tiles',NULL,'2026-05-31 00:43:13'),(4,'Premium Statues',NULL,'2026-05-31 00:43:13');
/*!40000 ALTER TABLE `product_categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `products` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `category_id` int(10) unsigned DEFAULT NULL,
  `sku` varchar(50) DEFAULT NULL,
  `name` varchar(200) NOT NULL,
  `brand` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `type` enum('product','service') DEFAULT 'product',
  `unit` varchar(30) DEFAULT 'Nos',
  `package_qty` decimal(10,2) DEFAULT 1.00,
  `purchase_price` decimal(12,2) DEFAULT 0.00,
  `selling_price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `tax_rate` decimal(5,2) DEFAULT 18.00,
  `stock_qty` decimal(10,2) DEFAULT 0.00,
  `min_stock` decimal(10,2) DEFAULT 0.00,
  `image` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_by` int(10) unsigned DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `sku` (`sku`),
  KEY `category_id` (`category_id`),
  KEY `created_by` (`created_by`),
  KEY `idx_product_name` (`name`),
  KEY `idx_product_sku` (`sku`),
  CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `product_categories` (`id`) ON DELETE SET NULL,
  CONSTRAINT `products_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES (7,1,'CS-001','Flush Door','Susho','Flush Door','product','Nos',1.00,150000.00,210000.00,12.00,0.00,0.00,'uploads/products/6a1dd3de49ce2_2805202605.webp',1,NULL,'2026-05-31 00:43:13','2026-06-02 06:05:09'),(10,1,'DM-002','Shower Enclousure','Susho','3 platforms, 20 posts/month','product','Nos',1.00,100000.00,130500.00,18.00,0.00,0.00,'uploads/products/6a1dd37b29507_cg125.png',1,NULL,'2026-05-31 00:43:13','2026-06-01 18:51:57'),(13,1,'DM-003','Partition Systems','Enso','','product','Nos',1.00,180000.00,270000.00,18.00,0.00,0.00,'uploads/products/6a1dd4a83ffa9_cfdadfads.png',1,1,'2026-06-01 18:51:20','2026-06-01 18:51:20');
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `project_boq`
--

DROP TABLE IF EXISTS `project_boq`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `project_boq` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `project_id` int(10) unsigned NOT NULL,
  `item_description` text NOT NULL,
  `unit` varchar(30) DEFAULT NULL,
  `estimated_qty` decimal(10,2) DEFAULT 0.00,
  `estimated_rate` decimal(12,2) DEFAULT 0.00,
  `estimated_amount` decimal(15,2) DEFAULT 0.00,
  `actual_qty` decimal(10,2) DEFAULT 0.00,
  `actual_rate` decimal(12,2) DEFAULT 0.00,
  `actual_amount` decimal(15,2) DEFAULT 0.00,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `project_id` (`project_id`),
  CONSTRAINT `project_boq_ibfk_1` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `project_boq`
--

LOCK TABLES `project_boq` WRITE;
/*!40000 ALTER TABLE `project_boq` DISABLE KEYS */;
INSERT INTO `project_boq` VALUES (1,1,'Cement Bags','Bags',1000.00,400.00,400000.00,0.00,0.00,0.00,NULL,'2026-05-10 07:18:17','2026-05-10 07:18:17');
/*!40000 ALTER TABLE `project_boq` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `project_images`
--

DROP TABLE IF EXISTS `project_images`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `project_images` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `project_id` int(10) unsigned NOT NULL,
  `file_name` varchar(255) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `uploaded_by` int(10) unsigned DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `project_id` (`project_id`),
  KEY `uploaded_by` (`uploaded_by`),
  CONSTRAINT `project_images_ibfk_1` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE,
  CONSTRAINT `project_images_ibfk_2` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `project_images`
--

LOCK TABLES `project_images` WRITE;
/*!40000 ALTER TABLE `project_images` DISABLE KEYS */;
INSERT INTO `project_images` VALUES (1,1,'Location.jpg','uploads/projects/proj_1_1778399200_1994.jpg','Initial foundation and crane setup',NULL,'2026-05-10 07:46:40'),(2,1,'logo.jpg','uploads/projects/proj_1_1778399213_3868.jpg','',NULL,'2026-05-10 07:46:53'),(3,1,'WhatsApp Image 2026-04-24 at 11.49.07 PM.jpeg','uploads/projects/proj_1_1778399236_3829.jpeg','',NULL,'2026-05-10 07:47:16');
/*!40000 ALTER TABLE `project_images` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `project_types`
--

DROP TABLE IF EXISTS `project_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `project_types` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `type_name` varchar(150) NOT NULL,
  `sort_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `type_name` (`type_name`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `project_types`
--

LOCK TABLES `project_types` WRITE;
/*!40000 ALTER TABLE `project_types` DISABLE KEYS */;
INSERT INTO `project_types` VALUES (1,'Residential',1,1,'2026-05-31 18:21:16'),(2,'Commercial',2,1,'2026-05-31 18:21:16'),(3,'Industrial',3,1,'2026-05-31 18:21:16'),(4,'Institutional',4,1,'2026-05-31 18:21:16'),(5,'Real Estate',5,1,'2026-05-31 18:21:16'),(6,'Turnkey',6,1,'2026-05-31 18:21:16'),(7,'Hospitality',7,1,'2026-05-31 18:21:16'),(8,'Renovation',8,1,'2026-05-31 18:21:16'),(9,'Interior',9,1,'2026-05-31 18:21:16'),(10,'Landscape',10,1,'2026-05-31 18:21:16'),(11,'PMC',11,1,'2026-05-31 18:21:16'),(12,'Design Consultancy',12,1,'2026-05-31 18:21:16');
/*!40000 ALTER TABLE `project_types` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `projects`
--

DROP TABLE IF EXISTS `projects`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `projects` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `project_number` varchar(50) NOT NULL,
  `name` varchar(200) NOT NULL,
  `project_type` varchar(50) DEFAULT NULL,
  `project_category` varchar(50) DEFAULT NULL,
  `priority` enum('low','medium','high','urgent') DEFAULT 'medium',
  `stage` enum('planning','design','execution','finishing','handover','completed') DEFAULT 'planning',
  `description` text DEFAULT NULL,
  `customer_id` int(10) unsigned DEFAULT NULL,
  `status` enum('planning','in_progress','on_hold','completed','cancelled') DEFAULT 'planning',
  `start_date` date DEFAULT NULL,
  `target_end_date` date DEFAULT NULL,
  `actual_end_date` date DEFAULT NULL,
  `expected_duration` varchar(100) DEFAULT NULL,
  `completion_percentage` int(3) DEFAULT 0,
  `budget` decimal(15,2) DEFAULT 0.00,
  `project_cost` decimal(15,2) DEFAULT 0.00,
  `manager_id` int(10) unsigned DEFAULT NULL,
  `site_address` text DEFAULT NULL,
  `site_city` varchar(100) DEFAULT NULL,
  `site_state` varchar(100) DEFAULT NULL,
  `site_pincode` varchar(20) DEFAULT NULL,
  `google_maps_location` text DEFAULT NULL,
  `site_contact_person` varchar(100) DEFAULT NULL,
  `site_contact_number` varchar(50) DEFAULT NULL,
  `site_engineer_name_number` varchar(150) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_by` int(10) unsigned DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `project_number` (`project_number`),
  KEY `customer_id` (`customer_id`),
  KEY `manager_id` (`manager_id`),
  KEY `created_by` (`created_by`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `projects`
--

LOCK TABLES `projects` WRITE;
/*!40000 ALTER TABLE `projects` DISABLE KEYS */;
INSERT INTO `projects` VALUES (1,'PRJ-2026-001','Skyline Tower Construction',NULL,NULL,'medium','planning',NULL,NULL,'in_progress',NULL,NULL,NULL,NULL,0,5000000.00,0.00,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-05-10 07:18:17','2026-05-10 07:18:17'),(2,'Madhav Park','Madhav Park Industries','Commercial','Turnkey','high','design','',2,'in_progress','2026-05-10',NULL,NULL,NULL,0,0.00,0.00,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,2,'2026-05-10 08:33:45','2026-05-10 08:33:45'),(3,'PRJ-202605-636','Madhav Baug','Residential','Interior','medium','execution','45 house scheme',2,'in_progress','2026-05-10','2026-05-15',NULL,'6 months',20,0.00,0.00,NULL,'Sangath Scheme','Ahmedabad','Gujarat','382424',NULL,NULL,NULL,NULL,NULL,2,'2026-05-10 12:57:46','2026-05-10 12:57:46'),(4,'PRJ-202605-519','Pragati Nagar','Residential','Interior','high','planning','',2,'planning','2026-05-10',NULL,NULL,NULL,0,0.00,0.00,NULL,'A-102\r\nSwagat Status 2','Ahmedabad','Gujarat','382424','https://www.google.com/maps/dir/23.1204452,72.6056925/Sushobha,+1st+Floor,+Shayona+Silver+Estate,+12A,+near+Silver+Oak+University,+Gota,+Ahmedabad,+Gujarat+382481/@23.1237013,72.6032893,15z/data=!4m8!4m7!1m0!1m5!1m1!1s0x395e8329b768ad73:0x47c8a08d37c1ed7!2m2!1d72.5343935!2d23.0866934?entry=ttu&g_ep=EgoyMDI2MDUwNi4wIKXMDSoASAFQAw%3D%3D',NULL,NULL,NULL,NULL,2,'2026-05-10 13:17:44','2026-05-10 13:23:51');
/*!40000 ALTER TABLE `projects` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `prospect_followups`
--

DROP TABLE IF EXISTS `prospect_followups`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `prospect_followups` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `prospect_id` int(10) unsigned NOT NULL,
  `user_id` int(10) unsigned NOT NULL,
  `type` enum('call','email','meeting','demo','other') DEFAULT 'call',
  `notes` text DEFAULT NULL,
  `next_follow_up` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `prospect_id` (`prospect_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `prospect_followups_ibfk_1` FOREIGN KEY (`prospect_id`) REFERENCES `prospects` (`id`) ON DELETE CASCADE,
  CONSTRAINT `prospect_followups_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `prospect_followups`
--

LOCK TABLES `prospect_followups` WRITE;
/*!40000 ALTER TABLE `prospect_followups` DISABLE KEYS */;
/*!40000 ALTER TABLE `prospect_followups` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `prospects`
--

DROP TABLE IF EXISTS `prospects`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `prospects` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `company` varchar(150) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `source` enum('website','referral','cold_call','social_media','exhibition','other') DEFAULT 'other',
  `status` enum('new','contacted','qualified','proposal','negotiation','won','lost') DEFAULT 'new',
  `priority` enum('low','medium','high') DEFAULT 'medium',
  `expected_value` decimal(12,2) DEFAULT 0.00,
  `follow_up_date` date DEFAULT NULL,
  `assigned_to` int(10) unsigned DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `lost_reason` text DEFAULT NULL,
  `converted_customer_id` int(10) unsigned DEFAULT NULL,
  `converted_at` datetime DEFAULT NULL,
  `created_by` int(10) unsigned DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `assigned_to` (`assigned_to`),
  KEY `converted_customer_id` (`converted_customer_id`),
  KEY `created_by` (`created_by`),
  KEY `idx_prospect_status` (`status`),
  CONSTRAINT `prospects_ibfk_1` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `prospects_ibfk_2` FOREIGN KEY (`converted_customer_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL,
  CONSTRAINT `prospects_ibfk_3` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `prospects`
--

LOCK TABLES `prospects` WRITE;
/*!40000 ALTER TABLE `prospects` DISABLE KEYS */;
INSERT INTO `prospects` VALUES (1,'Rohit Bansal','StartUp Hub','rohit@startuphub.in','9876123450','referral','new','high',50000.00,'2026-05-15',NULL,'Interested in ERP implementation',NULL,NULL,NULL,NULL,'2026-05-31 00:43:13','2026-05-31 00:43:13'),(2,'Ananya Gupta','Green Energy Co','ananya@greenenergy.com','8766123450','website','contacted','medium',25000.00,'2026-05-12',NULL,'Demo scheduled for next week',NULL,NULL,NULL,NULL,'2026-05-31 00:43:13','2026-05-31 00:43:13'),(3,'Karan Malhotra','Prime Logistics','karan@primelogistics.in','7656123450','cold_call','qualified','high',80000.00,'2026-05-20',NULL,'Wants AMC contract + hardware',NULL,NULL,NULL,NULL,'2026-05-31 00:43:13','2026-05-31 00:43:13'),(4,'Sonal Verma','BlueSky Technologies','sonal@bluesky.tech','9546123450','social_media','proposal','medium',35000.00,'2026-05-18',5,'Sent proposal, waiting response',NULL,NULL,NULL,NULL,'2026-05-31 00:43:13','2026-05-31 00:43:13'),(5,'Manish Tiwari','RedStar Retail','manish@redstar.com','8436123450','exhibition','negotiation','high',120000.00,'2026-05-10',NULL,'Price negotiation in progress',NULL,NULL,NULL,NULL,'2026-05-31 00:43:13','2026-05-31 00:43:13'),(6,'Lakshmi Devi','Heritage Hotels','lakshmi@heritage.in','7326123450','referral','won','medium',45000.00,NULL,NULL,'Converted to customer',NULL,NULL,NULL,NULL,'2026-05-31 00:43:13','2026-05-31 00:43:13'),(7,'Nitin Kapoor','Metro Builders','nitin@metro.in','9216123450','cold_call','lost','low',30000.00,NULL,5,'Budget not approved this year',NULL,NULL,NULL,NULL,'2026-05-31 00:43:13','2026-05-31 00:43:13');
/*!40000 ALTER TABLE `prospects` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `purchase_items`
--

DROP TABLE IF EXISTS `purchase_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `purchase_items` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `purchase_id` int(10) unsigned NOT NULL,
  `product_id` int(10) unsigned DEFAULT NULL,
  `description` varchar(250) NOT NULL,
  `qty` decimal(10,2) NOT NULL DEFAULT 1.00,
  `unit` varchar(30) DEFAULT 'Nos',
  `unit_price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `tax_rate` decimal(5,2) DEFAULT 0.00,
  `tax_amount` decimal(12,2) DEFAULT 0.00,
  `line_total` decimal(12,2) NOT NULL DEFAULT 0.00,
  PRIMARY KEY (`id`),
  KEY `purchase_id` (`purchase_id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `purchase_items_ibfk_1` FOREIGN KEY (`purchase_id`) REFERENCES `purchases` (`id`) ON DELETE CASCADE,
  CONSTRAINT `purchase_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `purchase_items`
--

LOCK TABLES `purchase_items` WRITE;
/*!40000 ALTER TABLE `purchase_items` DISABLE KEYS */;
INSERT INTO `purchase_items` VALUES (1,1,NULL,'Dell Laptop i5',5.00,'Nos',45000.00,18.00,40500.00,265500.00),(2,2,NULL,'Keyboard & Mouse Combo',20.00,'Nos',1200.00,18.00,4320.00,28320.00),(3,3,NULL,'HP LaserJet Printer',5.00,'Nos',15000.00,18.00,13500.00,88500.00);
/*!40000 ALTER TABLE `purchase_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `purchases`
--

DROP TABLE IF EXISTS `purchases`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `purchases` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `purchase_number` varchar(30) NOT NULL,
  `vendor_id` int(10) unsigned NOT NULL,
  `status` enum('pending','received','partial','cancelled') DEFAULT 'pending',
  `payment_status` enum('unpaid','partial','paid') DEFAULT 'unpaid',
  `purchase_date` date NOT NULL,
  `subtotal` decimal(12,2) DEFAULT 0.00,
  `tax_amount` decimal(12,2) DEFAULT 0.00,
  `total` decimal(12,2) DEFAULT 0.00,
  `paid_amount` decimal(12,2) DEFAULT 0.00,
  `notes` text DEFAULT NULL,
  `created_by` int(10) unsigned DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `purchase_number` (`purchase_number`),
  KEY `vendor_id` (`vendor_id`),
  KEY `created_by` (`created_by`),
  CONSTRAINT `purchases_ibfk_1` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`),
  CONSTRAINT `purchases_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `purchases`
--

LOCK TABLES `purchases` WRITE;
/*!40000 ALTER TABLE `purchases` DISABLE KEYS */;
INSERT INTO `purchases` VALUES (1,'PUR0001',1,'received','paid','2026-04-05',225000.00,40500.00,265500.00,265500.00,NULL,NULL,'2026-05-31 00:43:13','2026-05-31 00:43:13'),(2,'PUR0002',3,'received','paid','2026-04-12',24000.00,4320.00,28320.00,28320.00,NULL,NULL,'2026-05-31 00:43:13','2026-05-31 00:43:13'),(3,'PUR0003',2,'pending','unpaid','2026-05-01',75000.00,13500.00,88500.00,0.00,NULL,NULL,'2026-05-31 00:43:13','2026-05-31 00:43:13');
/*!40000 ALTER TABLE `purchases` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `quotation_items`
--

DROP TABLE IF EXISTS `quotation_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `quotation_items` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `quotation_id` int(10) unsigned NOT NULL,
  `product_id` int(10) unsigned DEFAULT NULL,
  `description` varchar(250) NOT NULL,
  `qty` decimal(10,2) NOT NULL DEFAULT 1.00,
  `unit` varchar(30) DEFAULT 'Nos',
  `unit_price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `tax_rate` decimal(5,2) DEFAULT 0.00,
  `tax_amount` decimal(12,2) DEFAULT 0.00,
  `discount` decimal(10,2) DEFAULT 0.00,
  `line_total` decimal(12,2) NOT NULL DEFAULT 0.00,
  `sort_order` int(11) DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `quotation_id` (`quotation_id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `quotation_items_ibfk_1` FOREIGN KEY (`quotation_id`) REFERENCES `quotations` (`id`) ON DELETE CASCADE,
  CONSTRAINT `quotation_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=36 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `quotation_items`
--

LOCK TABLES `quotation_items` WRITE;
/*!40000 ALTER TABLE `quotation_items` DISABLE KEYS */;
INSERT INTO `quotation_items` VALUES (14,10,7,'Flush Door',1.00,'Nos',210000.00,18.00,35910.00,0.00,210000.00,0),(15,10,13,'Partition Systems',1.00,'Nos',270000.00,18.00,46170.00,0.00,270000.00,1),(16,10,10,'Shower Enclousure',1.00,'Nos',130500.00,18.00,22315.50,0.00,130500.00,2),(17,11,7,'Flush Door',1.00,'Nos',210000.00,12.00,23940.00,0.00,210000.00,0),(18,11,10,'Shower Enclousure',1.00,'Nos',130500.00,18.00,22315.50,0.00,130500.00,1),(19,12,7,'Flush Door',1.00,'Nos',210000.00,12.00,0.00,0.00,210000.00,0),(20,12,10,'Shower Enclousure',1.00,'Nos',130500.00,18.00,0.00,0.00,130500.00,1),(31,13,7,'Flush Door',1.00,'Nos',180000.00,18.00,30780.00,0.00,180000.00,0),(32,13,13,'Partition Systems',2.00,'Nos',200000.00,18.00,68400.00,0.00,400000.00,1),(33,13,10,'Shower Enclousure',1.00,'Nos',130500.00,18.00,22315.50,0.00,130500.00,2),(34,14,7,'Flush Door',1.00,'Nos',1000000.00,12.00,114000.00,0.00,1000000.00,0),(35,14,10,'Shower Enclousure',1.00,'Nos',130500.00,18.00,22315.50,0.00,130500.00,1);
/*!40000 ALTER TABLE `quotation_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `quotations`
--

DROP TABLE IF EXISTS `quotations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `quotations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `quote_number` varchar(30) NOT NULL,
  `version` int(11) DEFAULT 1,
  `revision_reason` varchar(255) DEFAULT NULL,
  `is_latest` tinyint(1) DEFAULT 1,
  `customer_id` int(10) unsigned NOT NULL,
  `project_name` varchar(255) DEFAULT NULL,
  `contact_person` varchar(255) DEFAULT NULL,
  `status` enum('draft','sent','accepted','rejected','converted','expired') DEFAULT 'draft',
  `approval_status` enum('pending','under_review','approved','rejected','on_hold') DEFAULT 'pending',
  `approval_remarks` text DEFAULT NULL,
  `valid_until` date DEFAULT NULL,
  `subtotal` decimal(12,2) DEFAULT 0.00,
  `discount_type` enum('fixed','percent') DEFAULT 'fixed',
  `discount_value` decimal(10,2) DEFAULT 0.00,
  `discount_amount` decimal(12,2) DEFAULT 0.00,
  `tax_amount` decimal(12,2) DEFAULT 0.00,
  `total` decimal(12,2) DEFAULT 0.00,
  `notes` text DEFAULT NULL,
  `revision_notes` text DEFAULT NULL,
  `terms` text DEFAULT NULL,
  `created_by` int(10) unsigned DEFAULT NULL,
  `sent_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `idx_quote_version` (`quote_number`,`version`),
  KEY `customer_id` (`customer_id`),
  KEY `created_by` (`created_by`),
  KEY `idx_quote_status` (`status`),
  CONSTRAINT `quotations_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`),
  CONSTRAINT `quotations_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `quotations`
--

LOCK TABLES `quotations` WRITE;
/*!40000 ALTER TABLE `quotations` DISABLE KEYS */;
INSERT INTO `quotations` VALUES (10,'QT0001',1,NULL,0,1,NULL,NULL,'sent','pending',NULL,'2026-07-02',610500.00,'percent',5.00,30525.00,104395.50,684370.50,'',NULL,'1. Quotation valid for 30 days.\r\n2. Payment: 100% advance.',1,NULL,'2026-06-02 06:04:11','2026-06-02 09:14:45'),(11,'QT0002',1,NULL,0,2,NULL,NULL,'draft','pending',NULL,'2026-07-02',340500.00,'percent',5.00,17025.00,46255.50,369730.50,'',NULL,'1. Quotation valid for 30 days.\r\n2. Payment: 100% advance.',1,NULL,'2026-06-02 06:05:58','2026-06-02 09:07:56'),(12,'QT0002',2,NULL,0,2,NULL,NULL,'draft','pending',NULL,'2026-07-02',340500.00,'percent',5.00,17025.00,46255.50,369730.50,'','Customer seems high price of the same','1. Quotation valid for 30 days.\r\n2. Payment: 100% advance.',1,NULL,'2026-06-02 09:07:56','2026-06-02 09:28:37'),(13,'QT0001',2,NULL,1,1,'','','draft','approved','Please check the rates','2026-07-02',710500.00,'percent',5.00,35525.00,121495.50,796470.50,'','Customer wants another discount','1. Quotation valid for 30 days.\r\n2. Payment: 100% advance.',1,NULL,'2026-06-02 09:14:45','2026-06-02 19:58:13'),(14,'QT0002',3,NULL,1,2,'','','sent','approved','','2026-07-02',1130500.00,'percent',5.00,56525.00,136315.50,1210290.50,'','Price change','1. Quotation valid for 30 days.\r\n2. Payment: 100% advance.',1,NULL,'2026-06-02 09:28:37','2026-06-02 19:57:53');
/*!40000 ALTER TABLE `quotations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `receipt_categories`
--

DROP TABLE IF EXISTS `receipt_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `receipt_categories` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `receipt_categories`
--

LOCK TABLES `receipt_categories` WRITE;
/*!40000 ALTER TABLE `receipt_categories` DISABLE KEYS */;
INSERT INTO `receipt_categories` VALUES (1,'Sales Receipt',1,'2026-05-10 20:20:54'),(2,'Advance Payment',1,'2026-05-10 20:20:54'),(3,'Service Income',1,'2026-05-10 20:20:54'),(4,'Consultancy Fee',1,'2026-05-10 20:20:54'),(5,'Other Income',1,'2026-05-10 20:20:54');
/*!40000 ALTER TABLE `receipt_categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `receipts`
--

DROP TABLE IF EXISTS `receipts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `receipts` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `customer_id` int(10) unsigned DEFAULT NULL,
  `category_id` int(10) unsigned DEFAULT NULL,
  `title` varchar(200) NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `receipt_date` date NOT NULL,
  `payment_method` enum('cash','bank_transfer','card','cheque','upi','other') DEFAULT 'cash',
  `reference` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `attachment` varchar(255) DEFAULT NULL,
  `created_by` int(10) unsigned DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `customer_id` (`customer_id`),
  KEY `category_id` (`category_id`),
  CONSTRAINT `receipts_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL,
  CONSTRAINT `receipts_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `receipt_categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `receipts`
--

LOCK TABLES `receipts` WRITE;
/*!40000 ALTER TABLE `receipts` DISABLE KEYS */;
/*!40000 ALTER TABLE `receipts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `roles` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `slug` varchar(50) NOT NULL,
  `permissions` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`permissions`)),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles`
--

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
INSERT INTO `roles` VALUES (1,'Super Admin','super_admin','{}','2026-05-31 00:43:12'),(2,'Admin','admin','{}','2026-05-31 00:43:12'),(3,'Manager','manager','{\"customers\":[\"view\",\"create\",\"edit\"],\"prospects\":[\"view\",\"create\",\"edit\",\"delete\"],\"quotations\":[\"view\",\"create\",\"edit\"],\"orders\":[\"view\",\"create\"],\"products\":[\"view\",\"create\"]}','2026-05-31 00:43:12'),(4,'Accountant','accountant','{\"accounts\":[\"view\",\"create\",\"edit\"],\"invoices\":[\"view\",\"create\",\"edit\"],\"expenses\":[\"view\",\"create\",\"edit\"],\"reports\":[\"view\"]}','2026-05-31 00:43:12'),(5,'User','user','{\"customers\":[\"view\"],\"quotations\":[\"view\"],\"orders\":[\"view\"]}','2026-05-31 00:43:12');
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `salary_records`
--

DROP TABLE IF EXISTS `salary_records`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `salary_records` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `employee_id` int(10) unsigned NOT NULL,
  `month` int(11) NOT NULL,
  `year` int(11) NOT NULL,
  `basic_salary` decimal(12,2) DEFAULT 0.00,
  `allowances` decimal(12,2) DEFAULT 0.00,
  `deductions` decimal(12,2) DEFAULT 0.00,
  `net_salary` decimal(12,2) DEFAULT 0.00,
  `payment_date` date DEFAULT NULL,
  `payment_method` enum('cash','bank_transfer','cheque') DEFAULT 'bank_transfer',
  `status` enum('pending','paid') DEFAULT 'pending',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_salary` (`employee_id`,`month`,`year`),
  CONSTRAINT `salary_records_ibfk_1` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `salary_records`
--

LOCK TABLES `salary_records` WRITE;
/*!40000 ALTER TABLE `salary_records` DISABLE KEYS */;
INSERT INTO `salary_records` VALUES (1,1,4,2026,75000.00,5000.00,8000.00,72000.00,'2026-05-01','bank_transfer','paid',NULL,'2026-05-31 00:43:13'),(2,2,4,2026,55000.00,3000.00,5500.00,52500.00,'2026-05-01','bank_transfer','paid',NULL,'2026-05-31 00:43:13'),(3,3,4,2026,50000.00,2500.00,5000.00,47500.00,'2026-05-01','bank_transfer','paid',NULL,'2026-05-31 00:43:13'),(4,4,4,2026,45000.00,2000.00,4500.00,42500.00,'2026-05-01','bank_transfer','paid',NULL,'2026-05-31 00:43:13'),(5,5,4,2026,35000.00,1500.00,3500.00,33000.00,'2026-05-01','bank_transfer','paid',NULL,'2026-05-31 00:43:13');
/*!40000 ALTER TABLE `salary_records` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `salary_slips`
--

DROP TABLE IF EXISTS `salary_slips`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `salary_slips` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `employee_id` int(11) NOT NULL,
  `salary_month` varchar(10) NOT NULL,
  `basic_salary` decimal(10,2) DEFAULT 0.00,
  `allowances` decimal(10,2) DEFAULT 0.00,
  `deductions` decimal(10,2) DEFAULT 0.00,
  `net_salary` decimal(10,2) DEFAULT 0.00,
  `status` varchar(20) DEFAULT 'generated',
  `payment_date` date DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `salary_slips`
--

LOCK TABLES `salary_slips` WRITE;
/*!40000 ALTER TABLE `salary_slips` DISABLE KEYS */;
/*!40000 ALTER TABLE `salary_slips` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sales_stages`
--

DROP TABLE IF EXISTS `sales_stages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sales_stages` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `stage_name` varchar(150) NOT NULL,
  `sort_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `stage_name` (`stage_name`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sales_stages`
--

LOCK TABLES `sales_stages` WRITE;
/*!40000 ALTER TABLE `sales_stages` DISABLE KEYS */;
INSERT INTO `sales_stages` VALUES (1,'Inquiry',1,1,'2026-05-31 18:21:17'),(2,'Qualification',2,1,'2026-05-31 18:21:17'),(3,'Requirement Gathering',3,1,'2026-05-31 18:21:17'),(4,'Proposal',4,1,'2026-05-31 18:21:17'),(5,'Negotiation',5,1,'2026-05-31 18:21:17'),(6,'Conversion',6,1,'2026-05-31 18:21:17'),(7,'Execution',7,1,'2026-05-31 18:21:17'),(8,'Completed',8,1,'2026-05-31 18:21:17');
/*!40000 ALTER TABLE `sales_stages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `settings`
--

DROP TABLE IF EXISTS `settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `settings` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(100) NOT NULL,
  `value` text DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `key` (`key`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `settings`
--

LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
INSERT INTO `settings` VALUES (1,'company_name','Sushobha Business Solutions','2026-05-31 00:43:13'),(2,'company_email','info@sushobha.com','2026-05-31 00:43:13'),(3,'company_phone','+91 98765 43210','2026-05-31 00:43:13'),(4,'company_address','123 Business Park, Bengaluru, Karnataka - 560001','2026-05-31 00:43:13'),(5,'company_gst','29ABCDE1234F1Z5','2026-05-31 00:43:13'),(6,'company_website','https://www.sushobha.com','2026-05-31 00:43:13'),(7,'currency_symbol','Γé╣','2026-05-31 00:43:13'),(8,'tax_name','GST','2026-05-31 00:43:13'),(9,'invoice_prefix','INV','2026-05-31 00:43:13'),(10,'order_prefix','ORD','2026-05-31 00:43:13'),(11,'quote_prefix','QT','2026-05-31 00:43:13');
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `site_stages`
--

DROP TABLE IF EXISTS `site_stages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `site_stages` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `stage_name` varchar(150) NOT NULL,
  `sort_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `stage_name` (`stage_name`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `site_stages`
--

LOCK TABLES `site_stages` WRITE;
/*!40000 ALTER TABLE `site_stages` DISABLE KEYS */;
INSERT INTO `site_stages` VALUES (1,'Planning Stage',1,1,'2026-05-31 18:21:16'),(2,'Design & Approval Stage',2,1,'2026-05-31 18:21:16'),(3,'Ready for Material Procurement',3,1,'2026-05-31 18:21:16'),(4,'Foundation Work',4,1,'2026-05-31 18:21:16'),(5,'Structure Construction',5,1,'2026-05-31 18:21:16'),(6,'Masonry & Wall Work',6,1,'2026-05-31 18:21:16'),(7,'Electrical & Plumbing Stage',7,1,'2026-05-31 18:21:16'),(8,'Plastering Stage',8,1,'2026-05-31 18:21:16'),(9,'Flooring Stage',9,1,'2026-05-31 18:21:16'),(10,'Glass Work',10,1,'2026-05-31 18:21:16'),(11,'Flooring Work',11,1,'2026-05-31 18:21:16'),(12,'Doors & Windows Installation',12,1,'2026-05-31 18:21:16'),(13,'Interior & Furniture Work',13,1,'2026-05-31 18:21:16'),(14,'Painting & Finishing Stage',14,1,'2026-05-31 18:21:16'),(15,'Final Finishing',15,1,'2026-05-31 18:21:16'),(16,'Project Near Completion',16,1,'2026-05-31 18:21:16'),(17,'Completed Project',17,1,'2026-05-31 18:21:16');
/*!40000 ALTER TABLE `site_stages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `task_activity_logs`
--

DROP TABLE IF EXISTS `task_activity_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `task_activity_logs` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `task_id` int(10) unsigned NOT NULL,
  `user_id` int(10) unsigned DEFAULT NULL,
  `action` varchar(50) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `task_id` (`task_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `task_activity_logs_ibfk_1` FOREIGN KEY (`task_id`) REFERENCES `tasks` (`id`) ON DELETE CASCADE,
  CONSTRAINT `task_activity_logs_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `task_activity_logs`
--

LOCK TABLES `task_activity_logs` WRITE;
/*!40000 ALTER TABLE `task_activity_logs` DISABLE KEYS */;
/*!40000 ALTER TABLE `task_activity_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `task_assignments`
--

DROP TABLE IF EXISTS `task_assignments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `task_assignments` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `task_id` int(10) unsigned NOT NULL,
  `user_id` int(10) unsigned NOT NULL,
  `is_watcher` tinyint(1) DEFAULT 0,
  `assigned_by` int(10) unsigned DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_task_user` (`task_id`,`user_id`,`is_watcher`),
  KEY `user_id` (`user_id`),
  KEY `assigned_by` (`assigned_by`),
  CONSTRAINT `task_assignments_ibfk_1` FOREIGN KEY (`task_id`) REFERENCES `tasks` (`id`) ON DELETE CASCADE,
  CONSTRAINT `task_assignments_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `task_assignments_ibfk_3` FOREIGN KEY (`assigned_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `task_assignments`
--

LOCK TABLES `task_assignments` WRITE;
/*!40000 ALTER TABLE `task_assignments` DISABLE KEYS */;
INSERT INTO `task_assignments` VALUES (17,4,5,0,5,'2026-06-03 18:36:16'),(18,4,4,0,5,'2026-06-03 18:36:16'),(19,4,4,1,5,'2026-06-03 18:36:16');
/*!40000 ALTER TABLE `task_assignments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `task_attachments`
--

DROP TABLE IF EXISTS `task_attachments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `task_attachments` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `task_id` int(10) unsigned NOT NULL,
  `user_id` int(10) unsigned NOT NULL,
  `file_name` varchar(255) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `file_type` varchar(50) DEFAULT NULL,
  `file_size` int(10) unsigned DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `task_id` (`task_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `task_attachments_ibfk_1` FOREIGN KEY (`task_id`) REFERENCES `tasks` (`id`) ON DELETE CASCADE,
  CONSTRAINT `task_attachments_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `task_attachments`
--

LOCK TABLES `task_attachments` WRITE;
/*!40000 ALTER TABLE `task_attachments` DISABLE KEYS */;
/*!40000 ALTER TABLE `task_attachments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `task_categories`
--

DROP TABLE IF EXISTS `task_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `task_categories` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `color` varchar(20) DEFAULT '#6c757d',
  `sort_order` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `task_categories`
--

LOCK TABLES `task_categories` WRITE;
/*!40000 ALTER TABLE `task_categories` DISABLE KEYS */;
INSERT INTO `task_categories` VALUES (1,'Sales','#0d6efd',1,'2026-06-03 17:55:13'),(2,'Follow-up','#198754',2,'2026-06-03 17:55:13'),(3,'Site Visit','#0dcaf0',3,'2026-06-03 17:55:13'),(4,'Proposal','#ffc107',4,'2026-06-03 17:55:13'),(5,'Quotation','#fd7e14',5,'2026-06-03 17:55:13'),(6,'Payment Collection','#dc3545',6,'2026-06-03 17:55:13'),(7,'Design','#6f42c1',7,'2026-06-03 17:55:13'),(8,'Procurement','#20c997',8,'2026-06-03 17:55:13'),(9,'Execution','#055160',9,'2026-06-03 17:55:13'),(10,'Installation','#842029',10,'2026-06-03 17:55:13'),(11,'Handover','#0f5132',11,'2026-06-03 17:55:13'),(12,'Support','#6610f2',12,'2026-06-03 17:55:13'),(13,'Maintenance','#d63384',13,'2026-06-03 17:55:13'),(14,'Administration','#6c757d',14,'2026-06-03 17:55:13');
/*!40000 ALTER TABLE `task_categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `task_checklists`
--

DROP TABLE IF EXISTS `task_checklists`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `task_checklists` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `task_id` int(10) unsigned NOT NULL,
  `title` varchar(255) NOT NULL,
  `is_completed` tinyint(1) DEFAULT 0,
  `sort_order` int(11) DEFAULT 0,
  `completed_by` int(10) unsigned DEFAULT NULL,
  `completed_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `task_id` (`task_id`),
  KEY `completed_by` (`completed_by`),
  CONSTRAINT `task_checklists_ibfk_1` FOREIGN KEY (`task_id`) REFERENCES `tasks` (`id`) ON DELETE CASCADE,
  CONSTRAINT `task_checklists_ibfk_2` FOREIGN KEY (`completed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `task_checklists`
--

LOCK TABLES `task_checklists` WRITE;
/*!40000 ALTER TABLE `task_checklists` DISABLE KEYS */;
INSERT INTO `task_checklists` VALUES (2,4,'Asking for more information',0,0,NULL,NULL,'2026-06-03 18:29:07'),(3,4,'asking for some more information',1,0,5,'2026-06-04 00:02:09','2026-06-03 18:32:06');
/*!40000 ALTER TABLE `task_checklists` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `task_comments`
--

DROP TABLE IF EXISTS `task_comments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `task_comments` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `task_id` int(10) unsigned NOT NULL,
  `user_id` int(10) unsigned NOT NULL,
  `comment` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `task_id` (`task_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `task_comments_ibfk_1` FOREIGN KEY (`task_id`) REFERENCES `tasks` (`id`) ON DELETE CASCADE,
  CONSTRAINT `task_comments_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `task_comments`
--

LOCK TABLES `task_comments` WRITE;
/*!40000 ALTER TABLE `task_comments` DISABLE KEYS */;
INSERT INTO `task_comments` VALUES (1,4,4,'to be done tomorrow','2026-06-03 18:29:21'),(2,4,5,'will be completed tomorrow','2026-06-03 18:31:49');
/*!40000 ALTER TABLE `task_comments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `task_links`
--

DROP TABLE IF EXISTS `task_links`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `task_links` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `task_id` int(10) unsigned NOT NULL,
  `entity_type` enum('lead','customer','contact','quotation','order','project','invoice','ticket') NOT NULL,
  `entity_id` int(10) unsigned NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_task_link` (`task_id`,`entity_type`,`entity_id`),
  CONSTRAINT `task_links_ibfk_1` FOREIGN KEY (`task_id`) REFERENCES `tasks` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `task_links`
--

LOCK TABLES `task_links` WRITE;
/*!40000 ALTER TABLE `task_links` DISABLE KEYS */;
INSERT INTO `task_links` VALUES (7,4,'contact',4,'2026-06-03 18:36:16');
/*!40000 ALTER TABLE `task_links` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `task_priorities`
--

DROP TABLE IF EXISTS `task_priorities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `task_priorities` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `color` varchar(20) DEFAULT '#6c757d',
  `level` int(11) DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `task_priorities`
--

LOCK TABLES `task_priorities` WRITE;
/*!40000 ALTER TABLE `task_priorities` DISABLE KEYS */;
INSERT INTO `task_priorities` VALUES (1,'Low','#198754',1),(2,'Medium','#0dcaf0',2),(3,'High','#fd7e14',3),(4,'Critical','#dc3545',4);
/*!40000 ALTER TABLE `task_priorities` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `task_reminders`
--

DROP TABLE IF EXISTS `task_reminders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `task_reminders` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `task_id` int(10) unsigned NOT NULL,
  `user_id` int(10) unsigned NOT NULL,
  `reminder_date` datetime NOT NULL,
  `is_sent` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `task_id` (`task_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `task_reminders_ibfk_1` FOREIGN KEY (`task_id`) REFERENCES `tasks` (`id`) ON DELETE CASCADE,
  CONSTRAINT `task_reminders_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `task_reminders`
--

LOCK TABLES `task_reminders` WRITE;
/*!40000 ALTER TABLE `task_reminders` DISABLE KEYS */;
/*!40000 ALTER TABLE `task_reminders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `task_statuses`
--

DROP TABLE IF EXISTS `task_statuses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `task_statuses` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `color` varchar(20) DEFAULT '#6c757d',
  `sort_order` int(11) DEFAULT 0,
  `is_default` tinyint(1) DEFAULT 0,
  `is_terminal` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `task_statuses`
--

LOCK TABLES `task_statuses` WRITE;
/*!40000 ALTER TABLE `task_statuses` DISABLE KEYS */;
INSERT INTO `task_statuses` VALUES (1,'Pending','#6c757d',1,1,0,'2026-06-03 17:55:13'),(2,'Assigned','#17a2b8',2,0,0,'2026-06-03 17:55:13'),(3,'In Progress','#007bff',3,0,0,'2026-06-03 17:55:13'),(4,'Under Review','#ffc107',4,0,0,'2026-06-03 17:55:13'),(5,'Completed','#28a745',5,0,1,'2026-06-03 17:55:13'),(6,'On Hold','#fd7e14',6,0,0,'2026-06-03 17:55:13'),(7,'Cancelled','#dc3545',7,0,1,'2026-06-03 17:55:13'),(8,'Reopened','#e83e8c',8,0,0,'2026-06-03 17:55:13');
/*!40000 ALTER TABLE `task_statuses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tasks`
--

DROP TABLE IF EXISTS `tasks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tasks` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `task_number` varchar(30) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `category_id` int(10) unsigned DEFAULT NULL,
  `priority_id` int(10) unsigned DEFAULT NULL,
  `status_id` int(10) unsigned DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `due_date` datetime DEFAULT NULL,
  `completion_date` datetime DEFAULT NULL,
  `estimated_hours` decimal(8,2) DEFAULT 0.00,
  `actual_hours` decimal(8,2) DEFAULT 0.00,
  `progress_percentage` int(11) DEFAULT 0,
  `is_recurring` tinyint(1) DEFAULT 0,
  `recurring_type` enum('daily','weekly','monthly','quarterly','yearly') DEFAULT NULL,
  `created_by` int(10) unsigned DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `task_number` (`task_number`),
  KEY `category_id` (`category_id`),
  KEY `priority_id` (`priority_id`),
  KEY `status_id` (`status_id`),
  KEY `created_by` (`created_by`),
  KEY `idx_task_dates` (`start_date`,`due_date`),
  CONSTRAINT `tasks_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `task_categories` (`id`) ON DELETE SET NULL,
  CONSTRAINT `tasks_ibfk_2` FOREIGN KEY (`priority_id`) REFERENCES `task_priorities` (`id`) ON DELETE SET NULL,
  CONSTRAINT `tasks_ibfk_3` FOREIGN KEY (`status_id`) REFERENCES `task_statuses` (`id`) ON DELETE SET NULL,
  CONSTRAINT `tasks_ibfk_4` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tasks`
--

LOCK TABLES `tasks` WRITE;
/*!40000 ALTER TABLE `tasks` DISABLE KEYS */;
INSERT INTO `tasks` VALUES (4,'TSK-0001','Meeting with Parimal Sir','Meeting with Parimal Sir',NULL,3,3,'2026-06-03','2026-06-04 10:00:00','2026-06-03 23:58:31',1.00,0.00,30,0,NULL,4,'2026-06-03 18:27:37','2026-06-03 19:56:30');
/*!40000 ALTER TABLE `tasks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `travel_documents`
--

DROP TABLE IF EXISTS `travel_documents`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `travel_documents` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `travel_id` int(10) unsigned NOT NULL,
  `document_type` enum('Travel Tickets','Hotel Bills','Food Bills','Fuel Receipts','Client Documents','MOM','Photos','Visiting Card','Expense Bills','Signed Documents','Other') NOT NULL,
  `file_name` varchar(255) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `uploaded_by` int(10) unsigned NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `travel_id` (`travel_id`),
  KEY `uploaded_by` (`uploaded_by`),
  CONSTRAINT `travel_documents_ibfk_1` FOREIGN KEY (`travel_id`) REFERENCES `travels` (`id`) ON DELETE CASCADE,
  CONSTRAINT `travel_documents_ibfk_2` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `travel_documents`
--

LOCK TABLES `travel_documents` WRITE;
/*!40000 ALTER TABLE `travel_documents` DISABLE KEYS */;
/*!40000 ALTER TABLE `travel_documents` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `travels`
--

DROP TABLE IF EXISTS `travels`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `travels` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `travel_number` varchar(50) NOT NULL,
  `employee_id` int(10) unsigned NOT NULL,
  `date_of_request` datetime DEFAULT current_timestamp(),
  `from_date` date DEFAULT NULL,
  `to_date` date DEFAULT NULL,
  `number_of_days` int(11) DEFAULT NULL,
  `travel_type` enum('Local','Domestic','International') DEFAULT NULL,
  `travel_priority` enum('Low','Medium','High') DEFAULT NULL,
  `purpose_category` enum('Client Meeting','Site Visit','Vendor','Exhibition','Other') DEFAULT NULL,
  `location_city` varchar(100) DEFAULT NULL,
  `location_state` varchar(100) DEFAULT NULL,
  `location_country` varchar(100) DEFAULT NULL,
  `multiple_locations` text DEFAULT NULL,
  `mode_of_travel` enum('Flight','Train','Car','Bus','Other') DEFAULT NULL,
  `travel_status` enum('Planned','Ongoing','Completed','Cancelled') DEFAULT 'Planned',
  `meeting_agenda` text DEFAULT NULL,
  `meeting_with_type` enum('Customer','Lead','Vendor','Internal') DEFAULT NULL,
  `meeting_datetime` datetime DEFAULT NULL,
  `meeting_venue` text DEFAULT NULL,
  `meeting_purpose` text DEFAULT NULL,
  `followup_datetime` datetime DEFAULT NULL,
  `meeting_outcome` enum('Successful','Pending','Rejected') DEFAULT NULL,
  `customer_interest_level` enum('Hot','Warm','Cold') DEFAULT NULL,
  `discussion_summary` text DEFAULT NULL,
  `client_requirement` text DEFAULT NULL,
  `quotation_required` enum('Yes','No') DEFAULT 'No',
  `expected_business_value` decimal(15,2) DEFAULT 0.00,
  `expected_closure_date` date DEFAULT NULL,
  `follow_up_needed` enum('Yes','No') DEFAULT 'No',
  `follow_up_date` date DEFAULT NULL,
  `follow_up_assigned_to` int(10) unsigned DEFAULT NULL,
  `next_action_plan` text DEFAULT NULL,
  `customer_feedback` text DEFAULT NULL,
  `deal_status` enum('Open','Negotiation','Won','Lost') DEFAULT NULL,
  `expense_booking_required` enum('Yes','No') DEFAULT 'No',
  `expense_category` enum('Travel','Food','Hotel','Fuel','Client Entertainment','Other') DEFAULT NULL,
  `estimated_budget` decimal(15,2) DEFAULT 0.00,
  `actual_expense_amount` decimal(15,2) DEFAULT 0.00,
  `advance_taken` decimal(15,2) DEFAULT 0.00,
  `payment_done_by` enum('Employee','Company') DEFAULT NULL,
  `reimbursement_required` enum('Yes','No') DEFAULT 'No',
  `expense_date` date DEFAULT NULL,
  `expense_vendor_name` varchar(255) DEFAULT NULL,
  `payment_method` enum('Cash','UPI','Card','Bank') DEFAULT NULL,
  `gst_applicable` enum('Yes','No') DEFAULT 'No',
  `gst_number` varchar(50) DEFAULT NULL,
  `expense_notes` text DEFAULT NULL,
  `expense_approval_status` enum('Pending','Approved','Rejected') DEFAULT 'Pending',
  `overall_approval_status` enum('Pending','Approved','Rejected') DEFAULT 'Pending',
  `approved_by` int(10) unsigned DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `employee_id` (`employee_id`),
  KEY `follow_up_assigned_to` (`follow_up_assigned_to`),
  KEY `approved_by` (`approved_by`),
  CONSTRAINT `travels_ibfk_1` FOREIGN KEY (`employee_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `travels_ibfk_2` FOREIGN KEY (`follow_up_assigned_to`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `travels_ibfk_3` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `travels`
--

LOCK TABLES `travels` WRITE;
/*!40000 ALTER TABLE `travels` DISABLE KEYS */;
/*!40000 ALTER TABLE `travels` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_preferences`
--

DROP TABLE IF EXISTS `user_preferences`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_preferences` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned NOT NULL,
  `preference_key` varchar(50) NOT NULL,
  `preference_value` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_user_pref` (`user_id`,`preference_key`),
  CONSTRAINT `user_preferences_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_preferences`
--

LOCK TABLES `user_preferences` WRITE;
/*!40000 ALTER TABLE `user_preferences` DISABLE KEYS */;
INSERT INTO `user_preferences` VALUES (1,5,'sidebar_order','[\"dashboard\",\"h_crm\",\"tasks\",\"leads\",\"customers\",\"contacts\",\"h_sales\",\"quotations\",\"orders\",\"invoices\",\"h_inventory\",\"products\",\"h_purchase\",\"vendors\",\"purchases\",\"h_work\",\"projects\",\"travels\",\"h_finance\",\"payments\",\"receipts\",\"expenses\",\"h_hr\",\"employees\",\"attendance\",\"salary\",\"h_reports\",\"reports\",\"h_admin\",\"approvals\",\"users\",\"announcements\",\"backup\",\"activity_logs\",\"settings\"]','2026-06-03 19:02:53','2026-06-03 19:06:42');
/*!40000 ALTER TABLE `user_preferences` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `username` varchar(100) DEFAULT NULL,
  `role_id` int(10) unsigned NOT NULL DEFAULT 5,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `workstation_id` varchar(100) DEFAULT NULL,
  `device_restriction` tinyint(1) NOT NULL DEFAULT 0,
  `allowed_ips` text DEFAULT NULL,
  `vpn_access` tinyint(1) NOT NULL DEFAULT 1,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `remember_token` varchar(100) DEFAULT NULL,
  `reset_token` varchar(100) DEFAULT NULL,
  `reset_token_expires` datetime DEFAULT NULL,
  `last_login` datetime DEFAULT NULL,
  `last_login_ip` varchar(45) DEFAULT NULL,
  `login_attempts` int(11) DEFAULT 0,
  `locked_until` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `access_rights` text DEFAULT NULL,
  `module_access` text DEFAULT NULL,
  `branch_access` text DEFAULT NULL,
  `primary_branch` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `unique_username` (`username`),
  KEY `role_id` (`role_id`),
  CONSTRAINT `users_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'superadmin',1,'Super Admin','superadmin@sushobha.com','$2y$10$xyYPYDj/1K0g1JYDLaG6VObOzFUSKAfFAltvEmGW8pYyYKJCxUAGu','+91 99999 00001',NULL,'',0,'',1,1,NULL,NULL,NULL,'2026-06-02 15:04:24',NULL,0,NULL,'2026-05-31 00:43:12','2026-09-06 13:11:20','[\"Read\",\"Write\",\"Modify\",\"Delete\",\"View\",\"Approve\"]','[\"prospects\",\"customers\",\"contacts\",\"quotations\",\"orders\",\"invoices\",\"products\",\"vendors\",\"purchases\",\"tasks\",\"projects\",\"travels\",\"payments\",\"receipts\",\"expenses\",\"employees\",\"attendance\",\"salary\",\"reports\",\"approvals\",\"settings\"]','[]',''),(4,'ravikaant',2,'Ravikant Parmar','ravikaant@sushobha.com','$2y$12$sqR4oPuMeUdXvbJSXJCes.CJOnf.YAShRRKoqMaMDbry34w0bupBG','+91 80123 45678',NULL,NULL,0,NULL,1,1,NULL,NULL,NULL,'2026-09-06 18:16:14',NULL,0,NULL,'2026-05-31 00:43:12','2026-09-06 12:59:48','[\"Read\",\"Write\",\"Modify\",\"Delete\",\"View\",\"Approve\"]',NULL,NULL,NULL),(5,'parvez',1,'Parvez Hashmi','parvez@sushobha.com','$2y$12$sqR4oPuMeUdXvbJSXJCes.CJOnf.YAShRRKoqMaMDbry34w0bupBG','+91 70987 65432',NULL,NULL,0,NULL,1,1,NULL,NULL,NULL,'2026-09-06 13:19:22',NULL,0,NULL,'2026-05-31 00:43:12','2026-09-06 12:59:48','[\"Read\",\"Write\",\"Modify\",\"Delete\",\"View\",\"Approve\"]',NULL,NULL,NULL),(7,'nishant',2,'Markand Desai','markand@sushobha.com','$2y$10$tTWQwGvCSUxaqp8cW46r2usfHKCQMIF65G27Krpgdpvj9ka59xpfe',NULL,NULL,'',0,'',1,1,NULL,NULL,NULL,NULL,NULL,0,NULL,'2026-06-02 19:07:21','2026-09-06 13:14:18','[\"Read\",\"Write\",\"Modify\",\"Delete\",\"View\"]','[\"prospects\",\"customers\",\"contacts\",\"quotations\",\"orders\",\"invoices\",\"products\",\"vendors\",\"purchases\",\"tasks\",\"projects\",\"travels\",\"payments\",\"receipts\",\"expenses\",\"employees\",\"attendance\",\"salary\",\"reports\",\"approvals\",\"settings\"]','[]','');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vendors`
--

DROP TABLE IF EXISTS `vendors`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `vendors` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `vendor_code` varchar(20) DEFAULT NULL,
  `name` varchar(150) NOT NULL,
  `company` varchar(150) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `gst_number` varchar(20) DEFAULT NULL,
  `pan_number` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL,
  `pincode` varchar(10) DEFAULT NULL,
  `bank_name` varchar(100) DEFAULT NULL,
  `bank_account` varchar(30) DEFAULT NULL,
  `bank_ifsc` varchar(15) DEFAULT NULL,
  `outstanding_balance` decimal(12,2) DEFAULT 0.00,
  `notes` text DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_by` int(10) unsigned DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `vendor_code` (`vendor_code`),
  KEY `created_by` (`created_by`),
  CONSTRAINT `vendors_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vendors`
--

LOCK TABLES `vendors` WRITE;
/*!40000 ALTER TABLE `vendors` DISABLE KEYS */;
INSERT INTO `vendors` VALUES (1,'VEN0001','Amit Jain','Dell India Pvt Ltd','amit.jain@dell.com','9111234567','07AAACL1234H1ZD',NULL,NULL,'Delhi','Delhi',NULL,NULL,NULL,NULL,0.00,NULL,'active',NULL,'2026-05-31 00:43:13','2026-05-31 00:43:13'),(2,'VEN0002','Pradeep Nair','HP India','pradeep@hp.com','9222345678','29AABCH1234A1ZN',NULL,NULL,'Bengaluru','Karnataka',NULL,NULL,NULL,NULL,0.00,NULL,'active',NULL,'2026-05-31 00:43:13','2026-05-31 00:43:13'),(3,'VEN0003','Ritu Agarwal','Logitech India','ritu@logitech.com','9333456789','27AAACL1234J1ZR',NULL,NULL,'Mumbai','Maharashtra',NULL,NULL,NULL,NULL,0.00,NULL,'active',NULL,'2026-05-31 00:43:13','2026-05-31 00:43:13'),(4,'VEN0004','Vijay Sharma','Netgear India','vijay@netgear.com','9444567890','24AABCN1234K1ZV',NULL,NULL,'Ahmedabad','Gujarat',NULL,NULL,NULL,NULL,0.00,NULL,'active',NULL,'2026-05-31 00:43:13','2026-05-31 00:43:13'),(5,'VEN0005','Sanjay Mehta','Samsung India Electronics','sanjay@samsung.com','9555678901','07AAACS1234L1ZS',NULL,NULL,'Delhi','Delhi',NULL,NULL,NULL,NULL,0.00,NULL,'active',NULL,'2026-05-31 00:43:13','2026-05-31 00:43:13');
/*!40000 ALTER TABLE `vendors` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-09-06 19:32:09
