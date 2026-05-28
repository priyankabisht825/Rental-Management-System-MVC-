-- MySQL dump 10.13  Distrib 8.0.46, for Win64 (x86_64)
--
-- Host: localhost    Database: rental_system1
-- ------------------------------------------------------
-- Server version	8.0.46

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
-- Table structure for table `admin_password_resets`
--

DROP TABLE IF EXISTS `admin_password_resets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `admin_password_resets` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `admin_user_id` int unsigned NOT NULL,
  `token_hash` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expires_at` datetime NOT NULL,
  `used_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_admin_password_reset_token` (`token_hash`),
  KEY `idx_admin_password_reset_user` (`admin_user_id`),
  CONSTRAINT `fk_admin_password_resets_user` FOREIGN KEY (`admin_user_id`) REFERENCES `admin_users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `admin_password_resets`
--

LOCK TABLES `admin_password_resets` WRITE;
/*!40000 ALTER TABLE `admin_password_resets` DISABLE KEYS */;
INSERT INTO `admin_password_resets` VALUES (1,1,'5756b78297c1e0f2c4791b988f8d1a3c7986ec7c44288a5cb3b9277ba7dde852','2026-05-12 17:28:03','2026-05-12 16:59:00','2026-05-12 11:28:03'),(2,1,'da78b733d03cc4865d98622a6e5a5903994d639da1ddddf8f77901330ff7e3cd','2026-05-22 01:50:55','2026-05-22 01:21:28','2026-05-21 19:50:55'),(3,1,'81f88c0481f378cbc0e3de9fe9adb9ca0789b00f16eb55e9f5288bba8cbbcb5b','2026-05-22 01:51:28','2026-05-22 01:21:35','2026-05-21 19:51:28'),(4,1,'83ee26f14ee06d1d8e37ae1f3142efce4d4019f2c90b39b6cbace948d219def3','2026-05-22 01:51:35','2026-05-22 01:21:42','2026-05-21 19:51:35'),(5,1,'0a15d40d1e12ca66ea05baebd2317da582cddaae88d78f47a9c12a287cc88af9','2026-05-22 01:51:42',NULL,'2026-05-21 19:51:42');
/*!40000 ALTER TABLE `admin_password_resets` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `admin_users`
--

DROP TABLE IF EXISTS `admin_users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `admin_users` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bio` text COLLATE utf8mb4_unicode_ci,
  `avatar_url` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `theme` enum('light','dark') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'light',
  `notif_email` tinyint(1) NOT NULL DEFAULT '1',
  `notif_booking` tinyint(1) NOT NULL DEFAULT '1',
  `notif_payment` tinyint(1) NOT NULL DEFAULT '0',
  `notif_system` tinyint(1) NOT NULL DEFAULT '1',
  `two_factor` tinyint(1) NOT NULL DEFAULT '0',
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'admin',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  KEY `idx_email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `admin_users`
--

LOCK TABLES `admin_users` WRITE;
/*!40000 ALTER TABLE `admin_users` DISABLE KEYS */;
INSERT INTO `admin_users` VALUES (1,'Priyanka Bisht','pb035242@gmail.com','','','uploads/avatars/admin_1_1779543071.jpeg','light',1,1,1,1,0,'2026-05-23 13:31:11','$2y$10$hijtsTHc1yxrbYZpcmw1VeeDnc3vjf.UgzpB.7GxzKjVD03sbt736','admin','2026-05-10 12:33:30');
/*!40000 ALTER TABLE `admin_users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `agents`
--

DROP TABLE IF EXISTS `agents`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `agents` (
  `agent_id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `title` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Real Estate Agent',
  `bio` text COLLATE utf8mb4_unicode_ci,
  `phone` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `photo_url` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `expertise` json DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`agent_id`),
  UNIQUE KEY `uq_agent_user` (`user_id`),
  CONSTRAINT `fk_agents_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=39 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `agents`
--

LOCK TABLES `agents` WRITE;
/*!40000 ALTER TABLE `agents` DISABLE KEYS */;
INSERT INTO `agents` VALUES (1,1,'Senior Real Estate Expert','Experienced real estate professional with 10+ years in luxury market.','+91 98765 43210',NULL,'[\"Luxury Homes\", \"Villas\", \"Investment Properties\"]',1,'2026-05-19 02:46:27'),(2,30,'Real Estate Agent',NULL,NULL,NULL,NULL,1,'2026-05-19 11:20:11'),(7,34,'Real Estate Agent',NULL,NULL,NULL,NULL,1,'2026-05-21 03:03:21'),(8,2,'Real Estate Agent',NULL,NULL,NULL,NULL,1,'2026-05-21 09:15:28'),(9,5,'Real Estate Agent',NULL,NULL,NULL,NULL,1,'2026-05-21 09:15:28'),(10,4,'Real Estate Agent',NULL,NULL,NULL,NULL,1,'2026-05-21 09:15:28'),(11,21,'Real Estate Agent',NULL,NULL,NULL,NULL,1,'2026-05-21 09:15:28'),(12,18,'Real Estate Agent',NULL,NULL,NULL,NULL,1,'2026-05-21 09:15:28'),(13,28,'Real Estate Agent',NULL,NULL,NULL,NULL,1,'2026-05-21 09:15:28'),(15,35,'Real Estate Agent',NULL,NULL,NULL,NULL,1,'2026-05-21 09:15:28'),(16,14,'Real Estate Agent',NULL,NULL,NULL,NULL,1,'2026-05-21 09:15:28'),(17,19,'Real Estate Agent',NULL,NULL,NULL,NULL,1,'2026-05-21 09:15:28'),(18,22,'Real Estate Agent',NULL,NULL,NULL,NULL,1,'2026-05-21 09:15:28'),(19,7,'Real Estate Agent',NULL,NULL,NULL,NULL,1,'2026-05-21 09:15:28'),(20,3,'Real Estate Agent',NULL,NULL,NULL,NULL,1,'2026-05-21 09:15:28'),(21,16,'Real Estate Agent',NULL,NULL,NULL,NULL,1,'2026-05-21 09:15:28'),(22,11,'Real Estate Agent','hey! im priyanka bisht',NULL,'http://myserver.com/workingproject/real-spaces-bootstrap-mvc-host-separated/real-spaces-bootstrap-mvc-updated/public/uploads/avatars/avatar_11_1779359226.jpeg',NULL,1,'2026-05-21 09:15:28'),(25,8,'Real Estate Agent',NULL,NULL,NULL,NULL,1,'2026-05-21 09:15:28'),(26,17,'Real Estate Agent',NULL,NULL,NULL,NULL,1,'2026-05-21 09:15:28'),(27,27,'Real Estate Agent',NULL,NULL,NULL,NULL,1,'2026-05-21 09:15:28'),(28,15,'Real Estate Agent',NULL,NULL,NULL,NULL,1,'2026-05-21 09:15:28'),(29,23,'Real Estate Agent',NULL,NULL,NULL,NULL,1,'2026-05-21 09:15:28'),(30,26,'Real Estate Agent',NULL,NULL,NULL,NULL,1,'2026-05-21 09:15:28'),(31,9,'Real Estate Agent',NULL,NULL,NULL,NULL,1,'2026-05-21 09:15:28'),(32,10,'Real Estate Agent',NULL,NULL,NULL,NULL,1,'2026-05-21 09:15:28'),(33,29,'Real Estate Agent',NULL,NULL,NULL,NULL,1,'2026-05-21 09:15:28'),(34,32,'Real Estate Agent',NULL,NULL,NULL,NULL,1,'2026-05-21 09:15:28'),(35,24,'Real Estate Agent',NULL,NULL,NULL,NULL,1,'2026-05-21 09:15:28'),(36,25,'Real Estate Agent',NULL,NULL,NULL,NULL,1,'2026-05-21 09:15:28'),(37,31,'Real Estate Agent',NULL,NULL,NULL,NULL,1,'2026-05-21 09:15:28'),(38,6,'Real Estate Agent',NULL,NULL,NULL,NULL,1,'2026-05-21 09:15:28');
/*!40000 ALTER TABLE `agents` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bookings`
--

DROP TABLE IF EXISTS `bookings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `bookings` (
  `booking_id` int NOT NULL AUTO_INCREMENT,
  `guest_id` int NOT NULL,
  `property_id` int NOT NULL,
  `check_in` date NOT NULL,
  `check_out` date NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `status` enum('pending','confirmed','cancelled','completed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `booked_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`booking_id`),
  KEY `fk_bookings_guest` (`guest_id`),
  KEY `fk_bookings_property` (`property_id`),
  CONSTRAINT `fk_bookings_guest` FOREIGN KEY (`guest_id`) REFERENCES `users` (`user_id`),
  CONSTRAINT `fk_bookings_property` FOREIGN KEY (`property_id`) REFERENCES `properties` (`property_id`)
) ENGINE=InnoDB AUTO_INCREMENT=29 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bookings`
--

LOCK TABLES `bookings` WRITE;
/*!40000 ALTER TABLE `bookings` DISABLE KEYS */;
INSERT INTO `bookings` VALUES (1,4,6,'2026-05-14','2026-05-17',2550.00,'completed','2026-05-01 03:40:00'),(2,5,1,'2026-05-18','2026-05-23',12250.00,'confirmed','2026-05-02 04:50:00'),(3,6,5,'2026-05-21','2026-05-24',5250.00,'completed','2026-05-03 06:00:00'),(4,7,3,'2026-04-24','2026-04-28',12800.00,'completed','2026-04-18 07:10:00'),(5,8,2,'2026-04-15','2026-04-18',5700.00,'cancelled','2026-04-10 08:20:00'),(6,4,1,'2026-04-04','2026-04-09',12250.00,'completed','2026-03-28 09:30:00'),(7,11,6,'2026-05-18','2026-05-19',2800.00,'completed','2026-05-18 02:13:59'),(8,11,5,'2026-05-18','2026-05-19',3500.00,'completed','2026-05-18 04:55:44'),(9,28,14,'2026-05-17','2026-05-18',5000.00,'completed','2026-05-19 09:37:26'),(10,28,1,'2026-05-23','2026-05-24',8500.00,'cancelled','2026-05-19 10:35:06'),(11,28,1,'2026-05-25','2026-05-26',8500.00,'pending','2026-05-19 10:44:19'),(12,28,16,'2026-05-19','2026-05-20',3000.00,'cancelled','2026-05-19 12:26:48'),(13,31,2,'2026-05-20','2026-05-21',6500.00,'pending','2026-05-20 02:02:03'),(14,28,14,'2026-05-20','2026-05-21',5000.00,'pending','2026-05-20 12:40:51'),(15,11,16,'2026-05-20','2026-05-21',3000.00,'pending','2026-05-20 17:43:57'),(17,35,14,'2026-05-23','2026-05-24',5000.00,'completed','2026-05-21 10:14:25'),(18,35,25,'2026-05-21','2026-05-22',8000.00,'cancelled','2026-05-21 16:43:19'),(19,35,19,'2026-05-22','2026-05-23',2000.00,'cancelled','2026-05-21 20:33:40'),(20,35,16,'2026-05-22','2026-05-23',3000.00,'pending','2026-05-21 20:54:16'),(21,35,25,'2026-05-22','2026-05-23',8000.00,'completed','2026-05-21 21:00:00'),(22,35,19,'2026-05-30','2026-05-31',2000.00,'cancelled','2026-05-21 21:40:13'),(23,35,24,'2026-05-22','2026-05-23',10000.00,'cancelled','2026-05-21 21:52:15'),(24,35,19,'2026-05-22','2026-05-23',2000.00,'cancelled','2026-05-21 22:00:28'),(25,35,19,'2026-05-22','2026-05-23',2000.00,'confirmed','2026-05-22 01:45:19'),(26,36,24,'2026-05-22','2026-05-23',10000.00,'confirmed','2026-05-22 01:53:05'),(27,36,25,'2026-05-24','2026-05-25',8000.00,'cancelled','2026-05-22 03:57:25'),(28,38,25,'2026-05-23','2026-05-24',8000.00,'cancelled','2026-05-23 10:14:51');
/*!40000 ALTER TABLE `bookings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `chat_messages`
--

DROP TABLE IF EXISTS `chat_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `chat_messages` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `sender_id` int unsigned NOT NULL,
  `receiver_id` int unsigned NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_chat_sender` (`sender_id`),
  KEY `idx_chat_receiver` (`receiver_id`),
  KEY `idx_chat_convo` (`sender_id`,`receiver_id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `chat_messages`
--

LOCK TABLES `chat_messages` WRITE;
/*!40000 ALTER TABLE `chat_messages` DISABLE KEYS */;
INSERT INTO `chat_messages` VALUES (1,35,11,'hello',1,'2026-05-22 00:09:47'),(2,35,11,'hello',1,'2026-05-22 00:09:48'),(3,11,35,'hii what can i help you?',1,'2026-05-22 00:17:09'),(4,35,2,'hii Aarav',0,'2026-05-22 00:35:52'),(5,35,2,'hii Aarav',0,'2026-05-22 00:35:52'),(6,35,11,'what is price of your hotel min to max',1,'2026-05-22 00:41:53'),(7,35,11,'what is price of your hotel min to max',1,'2026-05-22 00:41:53'),(8,35,11,'hi',1,'2026-05-22 00:41:58'),(9,35,11,'hi',1,'2026-05-22 00:41:58'),(10,35,11,'want some more about your rent',1,'2026-05-22 00:54:36'),(11,11,35,'ok',0,'2026-05-22 09:31:54'),(12,38,11,'hello i have booked your room could you pls confirmed it',0,'2026-05-23 15:46:48');
/*!40000 ALTER TABLE `chat_messages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `locations`
--

DROP TABLE IF EXISTS `locations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `locations` (
  `location_id` int NOT NULL AUTO_INCREMENT,
  `city` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `state` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `country` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pincode` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`location_id`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `locations`
--

LOCK TABLES `locations` WRITE;
/*!40000 ALTER TABLE `locations` DISABLE KEYS */;
INSERT INTO `locations` VALUES (1,'Goa','Goa','India','987678'),(2,'Manali','Himachal Pradesh','India','175131'),(3,'Jaipur','Rajasthan','India','302001'),(4,'Udaipur','Rajasthan','India','313001'),(5,'Rishikesh','Uttarakhand','India','249201'),(6,'Shimla','Himachal Pradesh','India','171001'),(17,'Dehradun','Uttarakhand','India',NULL),(18,'NAINITAL','Uttarakhand','India','263128'),(19,'Haldwani','Uttarakhand','India','263129'),(20,'mussoorie','Uttarakhand','India','263135');
/*!40000 ALTER TABLE `locations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notif_types`
--

DROP TABLE IF EXISTS `notif_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `notif_types` (
  `type_id` int NOT NULL AUTO_INCREMENT,
  `type_name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`type_id`),
  UNIQUE KEY `type_name` (`type_name`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notif_types`
--

LOCK TABLES `notif_types` WRITE;
/*!40000 ALTER TABLE `notif_types` DISABLE KEYS */;
INSERT INTO `notif_types` VALUES (1,'booking'),(2,'payment'),(3,'review');
/*!40000 ALTER TABLE `notif_types` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `notifications` (
  `notif_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `booking_id` int DEFAULT NULL,
  `type_id` int NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `sent_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`notif_id`),
  KEY `fk_notifications_user` (`user_id`),
  KEY `fk_notifications_booking` (`booking_id`),
  KEY `fk_notifications_type` (`type_id`),
  CONSTRAINT `fk_notifications_booking` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`booking_id`),
  CONSTRAINT `fk_notifications_type` FOREIGN KEY (`type_id`) REFERENCES `notif_types` (`type_id`),
  CONSTRAINT `fk_notifications_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notifications`
--

LOCK TABLES `notifications` WRITE;
/*!40000 ALTER TABLE `notifications` DISABLE KEYS */;
INSERT INTO `notifications` VALUES (1,2,2,1,'New confirmed booking for The Azure Heights.',0,'2026-05-02 04:55:00'),(2,6,3,2,'Payment is pending for The Geometric Retreat.',0,'2026-05-03 06:06:00'),(3,3,4,3,'A new five-star review was submitted for Penthouse Onyx.',1,'2026-04-29 04:40:00');
/*!40000 ALTER TABLE `notifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `payments`
--

DROP TABLE IF EXISTS `payments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `payments` (
  `payment_id` int NOT NULL AUTO_INCREMENT,
  `booking_id` int NOT NULL,
  `payer_id` int NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `method` enum('dummy','card','upi') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'card',
  `card_name` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `card_number` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `card_expiry` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `upi_id` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('pending','success','failed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `paid_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`payment_id`),
  UNIQUE KEY `uq_payment_booking` (`booking_id`),
  KEY `fk_payments_payer` (`payer_id`),
  CONSTRAINT `fk_payments_booking` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`booking_id`),
  CONSTRAINT `fk_payments_payer` FOREIGN KEY (`payer_id`) REFERENCES `users` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payments`
--

LOCK TABLES `payments` WRITE;
/*!40000 ALTER TABLE `payments` DISABLE KEYS */;
INSERT INTO `payments` VALUES (1,1,4,2550.00,'card',NULL,NULL,NULL,NULL,'success','2026-05-01 03:42:00'),(2,2,5,12250.00,'card',NULL,NULL,NULL,NULL,'success','2026-05-02 04:52:00'),(3,3,6,5250.00,'upi',NULL,NULL,NULL,NULL,'pending','2026-05-03 06:05:00'),(4,4,7,12800.00,'card',NULL,NULL,NULL,NULL,'success','2026-04-18 07:12:00'),(5,5,8,5700.00,'dummy',NULL,NULL,NULL,NULL,'failed','2026-04-10 08:30:00'),(6,6,4,12250.00,'card',NULL,NULL,NULL,NULL,'success','2026-03-28 09:33:00'),(7,7,11,2800.00,'card',NULL,NULL,NULL,NULL,'success','2026-05-18 02:14:42'),(8,9,28,5000.00,'card',NULL,NULL,NULL,NULL,'success','2026-05-19 09:37:49'),(9,10,28,8500.00,'card',NULL,NULL,NULL,NULL,'success','2026-05-19 10:35:47'),(10,12,28,3000.00,'card',NULL,NULL,NULL,NULL,'success','2026-05-19 12:27:12'),(12,17,35,5000.00,'card',NULL,NULL,NULL,NULL,'success','2026-05-21 10:14:50'),(13,18,35,8000.00,'card',NULL,NULL,NULL,NULL,'success','2026-05-21 16:48:18'),(14,23,35,10000.00,'card','gunjan','****6432','12/26',NULL,'success','2026-05-21 21:52:45'),(15,24,35,2000.00,'card','gunjan','****6789','12/26',NULL,'success','2026-05-21 22:00:43'),(16,25,35,2000.00,'card','gunjan','****6789','12/26',NULL,'success','2026-05-22 01:45:43'),(17,26,36,10000.00,'card','priyanka user','****9876','12/26',NULL,'success','2026-05-22 01:53:24'),(18,27,36,8000.00,'card','priyanka user','****6789','12/26',NULL,'success','2026-05-22 03:57:49'),(19,28,38,8000.00,'card','rashi tyagi','****8910','12/26',NULL,'success','2026-05-23 10:15:12');
/*!40000 ALTER TABLE `payments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `properties`
--

DROP TABLE IF EXISTS `properties`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `properties` (
  `property_id` int NOT NULL AUTO_INCREMENT,
  `host_id` int NOT NULL,
  `location_id` int NOT NULL,
  `title` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `property_type` enum('Villa','Apartment','Family House','Studio','Penthouse','Condo') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Apartment',
  `listing_status` enum('For Rent','For Sale') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'For Rent',
  `beds` tinyint unsigned NOT NULL DEFAULT '2',
  `baths` tinyint unsigned NOT NULL DEFAULT '1',
  `area_sqft` mediumint unsigned NOT NULL DEFAULT '900',
  `amenities` json DEFAULT NULL,
  `image_url` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT '',
  `price_per_night` decimal(10,2) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`property_id`),
  KEY `fk_properties_host` (`host_id`),
  KEY `fk_properties_location` (`location_id`),
  CONSTRAINT `fk_properties_host` FOREIGN KEY (`host_id`) REFERENCES `users` (`user_id`),
  CONSTRAINT `fk_properties_location` FOREIGN KEY (`location_id`) REFERENCES `locations` (`location_id`)
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `properties`
--

LOCK TABLES `properties` WRITE;
/*!40000 ALTER TABLE `properties` DISABLE KEYS */;
INSERT INTO `properties` VALUES (1,2,1,'Luxury Villa in Goa','Beautiful beachside villa with private pool and modern amenities.','Apartment','For Rent',2,1,900,NULL,'https://images.unsplash.com/photo-1512917774080-9991f1c4c750',8500.00,1,'2026-04-08 04:30:00'),(2,2,2,'Heritage Haveli Jaipur','Traditional royal stay with heritage interiors and cultural ambiance.','Apartment','For Rent',3,2,900,NULL,'https://images.unsplash.com/photo-1572120360610-d971b9d7767c',6500.00,1,'2026-04-09 05:30:00'),(3,3,3,'Mountain View Cottage Manali','Cozy mountain cottage with scenic valley views and peaceful surroundings.','Apartment','For Rent',2,1,900,NULL,'https://images.unsplash.com/photo-1506744038136-46273834b3fb',4200.00,1,'2026-04-10 06:30:00'),(4,3,4,'Lake Palace Stay Udaipur','Luxury lakeside stay with rooftop dining and city palace views.','Apartment','For Rent',3,2,900,NULL,'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267',7800.00,1,'2026-04-11 07:30:00'),(5,2,5,'Rishikesh Riverside Retreat','Peaceful yoga retreat near the Ganga river with mountain atmosphere.','Apartment','For Rent',2,1,900,NULL,'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85',3500.00,1,'2026-04-12 08:30:00'),(6,3,6,'Shimla Pinewood Homestay','Warm wooden homestay surrounded by pine forests and mountain air.','Apartment','For Rent',2,1,900,NULL,'https://images.unsplash.com/photo-1494526585095-c41746248156',2800.00,1,'2026-04-13 09:30:00'),(14,21,17,'New  Bango House Dehradun','perfect Studio type propety','Studio','For Sale',1,1,502,'[\"WiFi\", \"Air Conditioning\", \"Cable TV\", \"Smart Home\"]','http://myserver.com/assessment/real-spaces-bootstrap-mvc-updated/public/uploads/properties/property_1779156645_3edcbdce.png',5000.00,0,'2026-05-19 02:10:45'),(15,21,17,'New  Bango House Dehradun','perfect Studio type propety','Studio','For Sale',1,1,502,'[\"WiFi\", \"Air Conditioning\", \"Cable TV\", \"Smart Home\"]','http://myserver.com/assessment/real-spaces-bootstrap-mvc-updated/public/uploads/properties/property_1779156745_0d17626f.png',5000.00,0,'2026-05-19 02:12:25'),(16,30,18,'The bisht House','the village house','Family House','For Rent',2,1,800,'[\"WiFi\", \"Air Conditioning\", \"Garden\"]','http://myserver.com/workingproject/real-spaces-bootstrap-mvc-updated/public/uploads/properties/property_1779190508_eb697dc1.png',3000.00,1,'2026-05-19 11:35:08'),(19,11,18,'The Bisht Penthouse','the perfect place','Penthouse','For Rent',2,1,500,'[\"WiFi\", \"Air Conditioning\", \"Garden\"]','',2000.00,1,'2026-05-21 10:10:29'),(21,11,19,'New Town House','perfect weather, perfect place!','Condo','For Rent',2,1,800,'[\"WiFi\", \"Parking\", \"Pool\", \"Air Conditioning\"]','',5000.00,1,'2026-05-21 10:23:59'),(24,11,1,'The Rawat House','perfect Weather!!1','Family House','For Rent',3,3,900,'[\"Air Conditioning\", \"Security\", \"Smart Home\"]','',10000.00,1,'2026-05-21 10:56:19'),(25,11,20,'New Modern House Mussoorie','The hill station','Condo','For Rent',2,2,1000,'[\"WiFi\", \"Parking\", \"Security\", \"Smart Home\"]','',8000.00,1,'2026-05-21 11:15:56');
/*!40000 ALTER TABLE `properties` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `property_availability`
--

DROP TABLE IF EXISTS `property_availability`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `property_availability` (
  `avail_id` int NOT NULL AUTO_INCREMENT,
  `property_id` int NOT NULL,
  `date` date NOT NULL,
  `is_available` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`avail_id`),
  UNIQUE KEY `uq_property_date` (`property_id`,`date`),
  CONSTRAINT `fk_availability_property` FOREIGN KEY (`property_id`) REFERENCES `properties` (`property_id`)
) ENGINE=InnoDB AUTO_INCREMENT=425 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `property_availability`
--

LOCK TABLES `property_availability` WRITE;
/*!40000 ALTER TABLE `property_availability` DISABLE KEYS */;
INSERT INTO `property_availability` VALUES (1,1,'2026-05-18',1),(2,1,'2026-05-19',1),(3,3,'2026-05-28',1),(4,6,'2026-05-14',1),(5,4,'2026-05-19',1),(6,4,'2026-05-20',1),(7,4,'2026-05-21',1),(8,4,'2026-05-22',1),(9,4,'2026-05-23',1),(10,4,'2026-05-24',1),(11,4,'2026-05-25',1),(12,4,'2026-05-26',1),(13,4,'2026-05-27',1),(14,4,'2026-05-28',1),(15,4,'2026-05-29',1),(16,4,'2026-05-30',1),(17,4,'2026-05-31',1),(18,4,'2026-06-01',1),(19,4,'2026-06-02',1),(20,4,'2026-06-03',1),(21,4,'2026-06-04',1),(22,4,'2026-06-05',1),(23,4,'2026-06-06',1),(24,4,'2026-06-07',1),(25,4,'2026-06-08',1),(26,4,'2026-06-09',1),(27,4,'2026-06-10',1),(28,4,'2026-06-11',1),(29,4,'2026-06-12',1),(30,4,'2026-06-13',1),(31,4,'2026-06-14',1),(32,4,'2026-06-15',1),(33,4,'2026-06-16',1),(34,4,'2026-06-17',1),(35,4,'2026-06-18',1),(36,4,'2026-06-19',1),(37,4,'2026-06-20',1),(38,4,'2026-06-21',1),(39,4,'2026-06-22',1),(40,4,'2026-06-23',1),(41,4,'2026-06-24',1),(42,4,'2026-06-25',1),(43,4,'2026-06-26',1),(44,4,'2026-06-27',1),(45,4,'2026-06-28',1),(46,4,'2026-06-29',1),(47,4,'2026-06-30',1),(48,4,'2026-07-01',1),(49,4,'2026-07-02',1),(50,4,'2026-07-03',1),(51,4,'2026-07-04',1),(52,4,'2026-07-05',1),(53,4,'2026-07-06',1),(54,4,'2026-07-07',1),(55,4,'2026-07-08',1),(56,4,'2026-07-09',1),(57,4,'2026-07-10',1),(58,4,'2026-07-11',1),(59,4,'2026-07-12',1),(60,4,'2026-07-13',1),(61,4,'2026-07-14',1),(62,4,'2026-07-15',1),(63,4,'2026-07-16',1),(64,4,'2026-07-17',1),(65,16,'2026-05-19',1),(66,16,'2026-05-20',1),(67,16,'2026-05-21',1),(68,16,'2026-05-22',1),(69,16,'2026-05-23',1),(70,16,'2026-05-24',1),(71,16,'2026-05-25',1),(72,16,'2026-05-26',1),(73,16,'2026-05-27',1),(74,16,'2026-05-28',1),(75,16,'2026-05-29',1),(76,16,'2026-05-30',1),(77,16,'2026-05-31',1),(78,16,'2026-06-01',1),(79,16,'2026-06-02',1),(80,16,'2026-06-03',1),(81,16,'2026-06-04',1),(82,16,'2026-06-05',1),(83,16,'2026-06-06',1),(84,16,'2026-06-07',1),(85,16,'2026-06-08',1),(86,16,'2026-06-09',1),(87,16,'2026-06-10',1),(88,16,'2026-06-11',1),(89,16,'2026-06-12',1),(90,16,'2026-06-13',1),(91,16,'2026-06-14',1),(92,16,'2026-06-15',1),(93,16,'2026-06-16',1),(94,16,'2026-06-17',1),(95,16,'2026-06-18',1),(96,16,'2026-06-19',1),(97,16,'2026-06-20',1),(98,16,'2026-06-21',1),(99,16,'2026-06-22',1),(100,16,'2026-06-23',1),(101,16,'2026-06-24',1),(102,16,'2026-06-25',1),(103,16,'2026-06-26',1),(104,16,'2026-06-27',1),(105,16,'2026-06-28',1),(106,16,'2026-06-29',1),(107,16,'2026-06-30',1),(108,16,'2026-07-01',1),(109,16,'2026-07-02',1),(110,16,'2026-07-03',1),(111,16,'2026-07-04',1),(112,16,'2026-07-05',1),(113,16,'2026-07-06',1),(114,16,'2026-07-07',1),(115,16,'2026-07-08',1),(116,16,'2026-07-09',1),(117,16,'2026-07-10',1),(118,16,'2026-07-11',1),(119,16,'2026-07-12',1),(120,16,'2026-07-13',1),(121,16,'2026-07-14',1),(122,16,'2026-07-15',1),(123,16,'2026-07-16',1),(124,16,'2026-07-17',1),(185,19,'2026-05-21',1),(186,19,'2026-05-22',0),(187,19,'2026-05-23',1),(188,19,'2026-05-24',1),(189,19,'2026-05-25',1),(190,19,'2026-05-26',1),(191,19,'2026-05-27',1),(192,19,'2026-05-28',1),(193,19,'2026-05-29',1),(194,19,'2026-05-30',1),(195,19,'2026-05-31',1),(196,19,'2026-06-01',1),(197,19,'2026-06-02',1),(198,19,'2026-06-03',1),(199,19,'2026-06-04',1),(200,19,'2026-06-05',1),(201,19,'2026-06-06',1),(202,19,'2026-06-07',1),(203,19,'2026-06-08',1),(204,19,'2026-06-09',1),(205,19,'2026-06-10',1),(206,19,'2026-06-11',1),(207,19,'2026-06-12',1),(208,19,'2026-06-13',1),(209,19,'2026-06-14',1),(210,19,'2026-06-15',1),(211,19,'2026-06-16',1),(212,19,'2026-06-17',1),(213,19,'2026-06-18',1),(214,19,'2026-06-19',1),(215,19,'2026-06-20',1),(216,19,'2026-06-21',1),(217,19,'2026-06-22',1),(218,19,'2026-06-23',1),(219,19,'2026-06-24',1),(220,19,'2026-06-25',1),(221,19,'2026-06-26',1),(222,19,'2026-06-27',1),(223,19,'2026-06-28',1),(224,19,'2026-06-29',1),(225,19,'2026-06-30',1),(226,19,'2026-07-01',1),(227,19,'2026-07-02',1),(228,19,'2026-07-03',1),(229,19,'2026-07-04',1),(230,19,'2026-07-05',1),(231,19,'2026-07-06',1),(232,19,'2026-07-07',1),(233,19,'2026-07-08',1),(234,19,'2026-07-09',1),(235,19,'2026-07-10',1),(236,19,'2026-07-11',1),(237,19,'2026-07-12',1),(238,19,'2026-07-13',1),(239,19,'2026-07-14',1),(240,19,'2026-07-15',1),(241,19,'2026-07-16',1),(242,19,'2026-07-17',1),(243,19,'2026-07-18',1),(244,19,'2026-07-19',1),(245,21,'2026-05-21',1),(246,21,'2026-05-22',1),(247,21,'2026-05-23',1),(248,21,'2026-05-24',1),(249,21,'2026-05-25',1),(250,21,'2026-05-26',1),(251,21,'2026-05-27',1),(252,21,'2026-05-28',1),(253,21,'2026-05-29',1),(254,21,'2026-05-30',1),(255,21,'2026-05-31',1),(256,21,'2026-06-01',1),(257,21,'2026-06-02',1),(258,21,'2026-06-03',1),(259,21,'2026-06-04',1),(260,21,'2026-06-05',1),(261,21,'2026-06-06',1),(262,21,'2026-06-07',1),(263,21,'2026-06-08',1),(264,21,'2026-06-09',1),(265,21,'2026-06-10',1),(266,21,'2026-06-11',1),(267,21,'2026-06-12',1),(268,21,'2026-06-13',1),(269,21,'2026-06-14',1),(270,21,'2026-06-15',1),(271,21,'2026-06-16',1),(272,21,'2026-06-17',1),(273,21,'2026-06-18',1),(274,21,'2026-06-19',1),(275,21,'2026-06-20',1),(276,21,'2026-06-21',1),(277,21,'2026-06-22',1),(278,21,'2026-06-23',1),(279,21,'2026-06-24',1),(280,21,'2026-06-25',1),(281,21,'2026-06-26',1),(282,21,'2026-06-27',1),(283,21,'2026-06-28',1),(284,21,'2026-06-29',1),(285,21,'2026-06-30',1),(286,21,'2026-07-01',1),(287,21,'2026-07-02',1),(288,21,'2026-07-03',1),(289,21,'2026-07-04',1),(290,21,'2026-07-05',1),(291,21,'2026-07-06',1),(292,21,'2026-07-07',1),(293,21,'2026-07-08',1),(294,21,'2026-07-09',1),(295,21,'2026-07-10',1),(296,21,'2026-07-11',1),(297,21,'2026-07-12',1),(298,21,'2026-07-13',1),(299,21,'2026-07-14',1),(300,21,'2026-07-15',1),(301,21,'2026-07-16',1),(302,21,'2026-07-17',1),(303,21,'2026-07-18',1),(304,21,'2026-07-19',1),(305,24,'2026-05-21',1),(306,24,'2026-05-22',0),(307,24,'2026-05-23',1),(308,24,'2026-05-24',1),(309,24,'2026-05-25',1),(310,24,'2026-05-26',1),(311,24,'2026-05-27',1),(312,24,'2026-05-28',1),(313,24,'2026-05-29',1),(314,24,'2026-05-30',1),(315,24,'2026-05-31',1),(316,24,'2026-06-01',1),(317,24,'2026-06-02',1),(318,24,'2026-06-03',1),(319,24,'2026-06-04',1),(320,24,'2026-06-05',1),(321,24,'2026-06-06',1),(322,24,'2026-06-07',1),(323,24,'2026-06-08',1),(324,24,'2026-06-09',1),(325,24,'2026-06-10',1),(326,24,'2026-06-11',1),(327,24,'2026-06-12',1),(328,24,'2026-06-13',1),(329,24,'2026-06-14',1),(330,24,'2026-06-15',1),(331,24,'2026-06-16',1),(332,24,'2026-06-17',1),(333,24,'2026-06-18',1),(334,24,'2026-06-19',1),(335,24,'2026-06-20',1),(336,24,'2026-06-21',1),(337,24,'2026-06-22',1),(338,24,'2026-06-23',1),(339,24,'2026-06-24',1),(340,24,'2026-06-25',1),(341,24,'2026-06-26',1),(342,24,'2026-06-27',1),(343,24,'2026-06-28',1),(344,24,'2026-06-29',1),(345,24,'2026-06-30',1),(346,24,'2026-07-01',1),(347,24,'2026-07-02',1),(348,24,'2026-07-03',1),(349,24,'2026-07-04',1),(350,24,'2026-07-05',1),(351,24,'2026-07-06',1),(352,24,'2026-07-07',1),(353,24,'2026-07-08',1),(354,24,'2026-07-09',1),(355,24,'2026-07-10',1),(356,24,'2026-07-11',1),(357,24,'2026-07-12',1),(358,24,'2026-07-13',1),(359,24,'2026-07-14',1),(360,24,'2026-07-15',1),(361,24,'2026-07-16',1),(362,24,'2026-07-17',1),(363,24,'2026-07-18',1),(364,24,'2026-07-19',1),(365,25,'2026-05-21',0),(366,25,'2026-05-22',0),(367,25,'2026-05-23',1),(368,25,'2026-05-24',0),(369,25,'2026-05-25',1),(370,25,'2026-05-26',1),(371,25,'2026-05-27',1),(372,25,'2026-05-28',1),(373,25,'2026-05-29',1),(374,25,'2026-05-30',1),(375,25,'2026-05-31',1),(376,25,'2026-06-01',1),(377,25,'2026-06-02',1),(378,25,'2026-06-03',1),(379,25,'2026-06-04',1),(380,25,'2026-06-05',1),(381,25,'2026-06-06',1),(382,25,'2026-06-07',1),(383,25,'2026-06-08',1),(384,25,'2026-06-09',1),(385,25,'2026-06-10',1),(386,25,'2026-06-11',1),(387,25,'2026-06-12',1),(388,25,'2026-06-13',1),(389,25,'2026-06-14',1),(390,25,'2026-06-15',1),(391,25,'2026-06-16',1),(392,25,'2026-06-17',1),(393,25,'2026-06-18',1),(394,25,'2026-06-19',1),(395,25,'2026-06-20',1),(396,25,'2026-06-21',1),(397,25,'2026-06-22',1),(398,25,'2026-06-23',1),(399,25,'2026-06-24',1),(400,25,'2026-06-25',1),(401,25,'2026-06-26',1),(402,25,'2026-06-27',1),(403,25,'2026-06-28',1),(404,25,'2026-06-29',1),(405,25,'2026-06-30',1),(406,25,'2026-07-01',1),(407,25,'2026-07-02',1),(408,25,'2026-07-03',1),(409,25,'2026-07-04',1),(410,25,'2026-07-05',1),(411,25,'2026-07-06',1),(412,25,'2026-07-07',1),(413,25,'2026-07-08',1),(414,25,'2026-07-09',1),(415,25,'2026-07-10',1),(416,25,'2026-07-11',1),(417,25,'2026-07-12',1),(418,25,'2026-07-13',1),(419,25,'2026-07-14',1),(420,25,'2026-07-15',1),(421,25,'2026-07-16',1),(422,25,'2026-07-17',1),(423,25,'2026-07-18',1),(424,25,'2026-07-19',1);
/*!40000 ALTER TABLE `property_availability` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `property_images`
--

DROP TABLE IF EXISTS `property_images`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `property_images` (
  `image_id` int NOT NULL AUTO_INCREMENT,
  `property_id` int NOT NULL,
  `image_url` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_primary` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`image_id`),
  KEY `fk_property_images_property` (`property_id`),
  CONSTRAINT `fk_property_images_property` FOREIGN KEY (`property_id`) REFERENCES `properties` (`property_id`)
) ENGINE=InnoDB AUTO_INCREMENT=41 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `property_images`
--

LOCK TABLES `property_images` WRITE;
/*!40000 ALTER TABLE `property_images` DISABLE KEYS */;
INSERT INTO `property_images` VALUES (1,1,'https://images.unsplash.com/photo-1512917774080-9991f1c4c750',1),(2,2,'https://images.unsplash.com/photo-1572120360610-d971b9d7767c',1),(3,3,'https://images.unsplash.com/photo-1506744038136-46273834b3fb',1),(4,4,'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267',1),(5,5,'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85',1),(6,6,'https://images.unsplash.com/photo-1494526585095-c41746248156',1),(13,14,'http://myserver.com/assessment/real-spaces-bootstrap-mvc-updated/public/uploads/properties/property_1779156645_3edcbdce.png',1),(14,15,'http://myserver.com/assessment/real-spaces-bootstrap-mvc-updated/public/uploads/properties/property_1779156745_0d17626f.png',1),(15,16,'http://myserver.com/workingproject/real-spaces-bootstrap-mvc-updated/public/uploads/properties/property_1779190508_eb697dc1.png',1),(22,19,'http://myserver.com/workingproject/real-spaces-bootstrap-mvc-host-separated/real-spaces-bootstrap-mvc-updated/public/uploads/properties/property_1779358229_ae2ed620.jpg',1),(27,21,'http://myserver.com/workingproject/real-spaces-bootstrap-mvc-host-separated/real-spaces-bootstrap-mvc-updated/public/uploads/properties/property_1779360392_0_98009603.jpg',1),(30,21,'http://myserver.com/workingproject/real-spaces-bootstrap-mvc-host-separated/real-spaces-bootstrap-mvc-updated/public/uploads/properties/property_1779360406_1_e0fc5e64.jpg',0),(34,24,'http://myserver.com/workingproject/real-spaces-bootstrap-mvc-host-separated/real-spaces-bootstrap-mvc-updated/public/uploads/properties/property_1779360979_0_b64f02dd.jpg',1),(35,24,'http://myserver.com/workingproject/real-spaces-bootstrap-mvc-host-separated/real-spaces-bootstrap-mvc-updated/public/uploads/properties/property_1779360979_1_6bf12a6e.jpg',0),(36,24,'http://myserver.com/workingproject/real-spaces-bootstrap-mvc-host-separated/real-spaces-bootstrap-mvc-updated/public/uploads/properties/property_1779360979_2_4c347afa.jpg',0),(37,25,'http://myserver.com/workingproject/real-spaces-bootstrap-mvc-host-separated/real-spaces-bootstrap-mvc-updated/public/uploads/properties/property_1779362156_0_4cf7ba83.jpg',1),(38,25,'http://myserver.com/workingproject/real-spaces-bootstrap-mvc-host-separated/real-spaces-bootstrap-mvc-updated/public/uploads/properties/property_1779362156_1_240e0e2b.jpg',0);
/*!40000 ALTER TABLE `property_images` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `refunds`
--

DROP TABLE IF EXISTS `refunds`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `refunds` (
  `refund_id` int NOT NULL AUTO_INCREMENT,
  `booking_id` int NOT NULL,
  `payment_id` int NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `status` enum('pending','processed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `refunded_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`refund_id`),
  KEY `fk_refunds_booking` (`booking_id`),
  KEY `fk_refunds_payment` (`payment_id`),
  CONSTRAINT `fk_refunds_booking` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`booking_id`),
  CONSTRAINT `fk_refunds_payment` FOREIGN KEY (`payment_id`) REFERENCES `payments` (`payment_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `refunds`
--

LOCK TABLES `refunds` WRITE;
/*!40000 ALTER TABLE `refunds` DISABLE KEYS */;
INSERT INTO `refunds` VALUES (1,24,15,2000.00,'processed','2026-05-21 22:01:32'),(2,23,14,10000.00,'processed','2026-05-22 01:41:53'),(3,27,18,8000.00,'processed','2026-05-22 03:59:19'),(4,28,19,8000.00,'processed','2026-05-23 10:41:26');
/*!40000 ALTER TABLE `refunds` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reviews`
--

DROP TABLE IF EXISTS `reviews`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `reviews` (
  `review_id` int NOT NULL AUTO_INCREMENT,
  `booking_id` int NOT NULL,
  `reviewer_id` int NOT NULL,
  `property_id` int NOT NULL,
  `rating` tinyint NOT NULL,
  `review_text` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `is_hidden` tinyint(1) NOT NULL DEFAULT '0',
  `admin_reply` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`review_id`),
  UNIQUE KEY `uq_review_booking` (`booking_id`),
  KEY `fk_reviews_reviewer` (`reviewer_id`),
  KEY `fk_reviews_property` (`property_id`),
  CONSTRAINT `fk_reviews_booking` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`booking_id`),
  CONSTRAINT `fk_reviews_property` FOREIGN KEY (`property_id`) REFERENCES `properties` (`property_id`),
  CONSTRAINT `fk_reviews_reviewer` FOREIGN KEY (`reviewer_id`) REFERENCES `users` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reviews`
--

LOCK TABLES `reviews` WRITE;
/*!40000 ALTER TABLE `reviews` DISABLE KEYS */;
INSERT INTO `reviews` VALUES (1,4,7,3,5,'Amazing villa stay in Goa with beautiful beach vibes and excellent hospitality.','2026-04-29 04:30:00',0,'Thank you for staying with RealSpace.'),(2,6,4,1,5,'Perfect heritage experience in Jaipur. The property was clean and beautifully maintained.','2026-04-10 03:30:00',0,'We are glad you enjoyed your stay.'),(3,5,8,2,4,'Loved the peaceful mountain view and cozy atmosphere in Manali.','2026-04-19 06:00:00',0,'Thank you for your valuable feedback.'),(4,9,28,14,4,'brilliant  experience in beutifull house','2026-05-19 10:19:22',0,NULL);
/*!40000 ALTER TABLE `reviews` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `session_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `login_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `expires_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`session_id`),
  KEY `fk_sessions_user` (`user_id`),
  CONSTRAINT `fk_sessions_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_password_resets`
--

DROP TABLE IF EXISTS `user_password_resets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_password_resets` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `token_hash` varchar(64) NOT NULL,
  `expires_at` datetime NOT NULL,
  `used_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_token` (`token_hash`),
  KEY `idx_user` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_password_resets`
--

LOCK TABLES `user_password_resets` WRITE;
/*!40000 ALTER TABLE `user_password_resets` DISABLE KEYS */;
INSERT INTO `user_password_resets` VALUES (1,11,'402a63caf4c0d051376393cf8dc20925826167aa9e13acecd54d666549c3d4d6','2026-05-20 19:19:07','2026-05-20 22:39:45','2026-05-20 13:19:07'),(2,33,'121b5b352543b251a78847cfc8042273ef2699ef3fb2f0387fa51d0754ecb369','2026-05-20 22:45:08','2026-05-20 22:36:44','2026-05-20 16:45:08'),(3,33,'469c10f9c2caf28944c661c145444321c898d7ef6b666c75088427985f2e7e36','2026-05-20 23:06:44','2026-05-20 22:36:51','2026-05-20 17:06:44'),(4,33,'49d8a149be46322b797859526c7fe390711dfccc510e78cdfd52b876ab2069e6','2026-05-20 23:06:51','2026-05-20 22:38:20','2026-05-20 17:06:51'),(5,33,'480eda65f1dcd03e53484f9b55ef5eb1a0cfc04f995ec527ebd7cc4b9495a0c9','2026-05-20 23:08:20',NULL,'2026-05-20 17:08:20'),(6,11,'6ea4f9be684ca768896ac151ac0d0b6f9a40fe7dc3b9a4166ead835a7a4cc294','2026-05-20 23:09:45','2026-05-20 23:12:19','2026-05-20 17:09:45'),(7,11,'f45ef7c15f6e0c8d213fc12140c18c64803e4fc7a1103b0e4d36f76751b491c9','2026-05-20 23:42:19','2026-05-20 23:13:28','2026-05-20 17:42:19'),(8,11,'281e5a046b156b48c49b40b2a3b82cb7870e4c1d7339f8a821b071719f16daad','2026-05-21 08:49:38','2026-05-21 08:20:19','2026-05-21 02:49:38');
/*!40000 ALTER TABLE `user_password_resets` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_roles`
--

DROP TABLE IF EXISTS `user_roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_roles` (
  `role_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `role` enum('guest','host','admin') COLLATE utf8mb4_unicode_ci NOT NULL,
  `assigned_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`role_id`),
  UNIQUE KEY `uq_user_role` (`user_id`,`role`),
  CONSTRAINT `fk_user_roles_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=77 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_roles`
--

LOCK TABLES `user_roles` WRITE;
/*!40000 ALTER TABLE `user_roles` DISABLE KEYS */;
INSERT INTO `user_roles` VALUES (1,1,'admin','2026-05-10 12:36:07'),(2,2,'host','2026-05-10 12:36:07'),(3,3,'host','2026-05-10 12:36:07'),(4,4,'host','2026-05-10 12:36:07'),(5,5,'guest','2026-05-10 12:36:07'),(6,6,'guest','2026-05-10 12:36:07'),(7,7,'guest','2026-05-10 12:36:07'),(8,8,'guest','2026-05-10 12:36:07'),(9,9,'guest','2026-05-18 00:52:45'),(10,1,'host','2026-05-18 02:56:55'),(11,5,'host','2026-05-18 02:56:55'),(12,6,'host','2026-05-18 02:56:55'),(13,7,'host','2026-05-18 02:56:55'),(14,8,'host','2026-05-18 02:56:55'),(15,9,'host','2026-05-18 02:56:55'),(16,10,'host','2026-05-18 02:56:55'),(17,11,'host','2026-05-18 02:56:55'),(29,18,'guest','2026-05-18 10:53:13'),(30,19,'guest','2026-05-18 11:05:53'),(36,21,'guest','2026-05-18 11:22:30'),(37,21,'host','2026-05-18 11:22:59'),(40,22,'guest','2026-05-18 11:26:12'),(41,22,'host','2026-05-18 11:28:07'),(44,23,'guest','2026-05-18 11:40:52'),(45,23,'host','2026-05-18 11:40:52'),(47,24,'guest','2026-05-18 11:50:04'),(48,25,'guest','2026-05-18 11:52:54'),(49,25,'host','2026-05-18 11:52:54'),(51,26,'guest','2026-05-18 11:57:22'),(52,26,'host','2026-05-18 11:57:22'),(54,27,'guest','2026-05-18 12:01:58'),(55,27,'host','2026-05-18 12:01:58'),(58,28,'guest','2026-05-19 09:11:30'),(59,29,'guest','2026-05-19 09:40:06'),(60,30,'guest','2026-05-19 11:15:33'),(61,30,'host','2026-05-19 11:15:33'),(67,31,'guest','2026-05-20 01:51:58'),(68,32,'guest','2026-05-20 16:43:31'),(70,34,'guest','2026-05-21 02:56:46'),(71,35,'guest','2026-05-21 03:02:07'),(72,34,'host','2026-05-21 03:02:23'),(74,36,'guest','2026-05-22 01:51:52'),(75,37,'guest','2026-05-22 05:29:54'),(76,38,'guest','2026-05-23 10:12:47');
/*!40000 ALTER TABLE `user_roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `user_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `avatar_url` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gender` enum('male','female','other') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `id_proof_type` enum('aadhaar','passport','driving_license','voter_id') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_proof_number` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_proof_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address_line` text COLLATE utf8mb4_unicode_ci,
  `city` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `state` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pincode` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_blocked` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `host_status` enum('pending','approved','rejected') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=39 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Priyanka Bisht','pb035242@gmail.com','$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',NULL,'+91 98765 43210',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-04-01 03:30:00','approved'),(2,'Aarav Sharma','aarav.sharma@gmail.com','$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',NULL,'+91 9876543210',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-04-04 04:45:00','approved'),(3,'Priya Kapoor','pb402519@gmail.com','$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',NULL,'+91 9812345678',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-04-05 06:50:00','approved'),(4,'Anjali Joshi','anjali.joshi200409@gmail.com','$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',NULL,'+1 415 555 0104',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-04-20 08:15:00','rejected'),(5,'Ananya Verma','ananya.verma@gmail.com','$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',NULL,'+91 9765432101',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-04-21 03:00:00','pending'),(6,'Vikram Singh','vikram.singh@gmail.com','$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',NULL,'+91 9123456780',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-04-22 10:40:00','pending'),(7,'Neha Joshi','neha.joshi@gmail.com','$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',NULL,'+91 9988776655',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-04-25 13:10:00','pending'),(8,'Neha Rawat','rawat.nehai@gmail.com','$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',NULL,'+39 06 555 0108',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,1,'2026-03-18 05:30:00','pending'),(9,'Test User','test@gmail.com','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',NULL,'9999999999',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-05-18 00:51:18','pending'),(10,'Test','test2@gmail.com','abc',NULL,'1234567890',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-05-18 01:18:03','pending'),(11,'Priyanka Bisht','priyankabisht1977@gmail.com','$2y$10$ftTHoY8vhlBgTQG5LLkaRORUEwtqBp6bbjL7Wsykudp.ConczzSZe','http://myserver.com/real-spaces-project - Copy/uploads/avatars/avatar_1779529001_477138b6.jpg','+919837388186','female','2003-12-17','aadhaar','944421718012','uploads/guest-ids/guest_id_1779529001_4609b00b.jpg','koon,baldiyakhan nainital 263128 uttarakhand','Dehradun','Uttarakhand','India','248002',0,'2026-05-18 01:56:59','approved'),(14,'Gunjan Suyal','gunjansuyal496@gamail.com','$2y$10$80nlDhG5u4h3ryveUy0/A.nQ5S9/qhYoeCCzteyhdqEik4u3K3bNq',NULL,'9876545556',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-05-18 04:27:33','pending'),(15,'shikha rawat','shikha@gmail.com','$2y$10$RwDJeWDHEy4ohqgNH58U2OlcCVWLMJelB9QDjqzfjPnpdqtF0Vt4W',NULL,'9876543456',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-05-18 04:38:35','pending'),(16,'Priya Verma','priya.verma1904@gmail.com','$2y$10$0IG0Y1EjxVFzxNorhYxYrOsA5AC2gXQ5956E3KDTjVttCC0zxPHmK',NULL,'+91 9876543210',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-05-18 10:22:27','pending'),(17,'Ritika Joshi','ritikajoshi@gmail.com','$2y$10$bCzyUK61dVbQBMw7T6Sw6endRpGz/6O1p3jQc8DyfFtKxlaiLPpcO',NULL,'9876765556',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-05-18 10:30:41','pending'),(18,'vishakha Arya','aryavishakha@gmail.com','$2y$10$tJmyd3kYa25aSYreczeqAe5jD6uAZOoki/yt.zHL1qRTYI2mqmXXC',NULL,'9876543212',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-05-18 10:53:13','pending'),(19,'Unnati Kanwal','kanwalunnati@gmail.com','$2y$10$1YZgAqWbRES4jntzTT6cUOxwJgJGT0deaFEAcIiwkwUCiH4yulYXi',NULL,'9462543567',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-05-18 11:05:53',NULL),(21,'Anjali','anjalijoshi.200409@gmai.com','$2y$10$OkZkU.2maXgKuBa188bej.tHCKflK4CqXKoO7EIXuagT3tdD9d39O',NULL,'+919837388186',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-05-18 11:22:30','approved'),(22,'mohan','mohan123@gmail.com','$2y$10$ZheBZk9Fa74FOBEpegoqlO9gyQzO6AA88EMeOTVOR4qp5Og/H7eTm',NULL,'9876567898',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-05-18 11:26:12',NULL),(23,'shweta','shwetakumari@gmail.com','$2y$10$6aRsD.uYZxcR8aM.PGbyN.oF1hA7TkgPKXXNAP3H4CuJdemArR4Li',NULL,'9898989898',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-05-18 11:40:52',NULL),(24,'tushar bisht','tushar@gmail.com','$2y$10$/BGudyX3JPECQSL3EDrElezoVE4hiR4s3LH9bhRslPqDmpKdUFbJm',NULL,'9809890989',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-05-18 11:50:04',NULL),(25,'urmila','urmi@gmail.com','$2y$10$Q.csGnnXGSvZJF.0cppT1.8U66GOXeIaEgRHd3AmYoupnxYZj5uOa',NULL,'98989877876',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-05-18 11:52:54',NULL),(26,'tanuja jalal','tanuja123@gmail.com','$2y$10$p33btbuEn0gM.bErEdut7OtGuVdh.E0MBZwCp0b2wwF3HdV4bA/6q',NULL,'9876765676',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-05-18 11:57:22',NULL),(27,'sachin','s123@gmail.com','$2y$10$3ImMt/nw.TFlBK6nVXrSJuF5.4JaVQKkDVKYhRd0MF/4O4sgAnDpO',NULL,'9878787677',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-05-18 12:01:58','pending'),(28,'diya samant','diya124@gmail.com','$2y$10$KIq.ZPIV6ZmGtIT1R3SI8.gGsguDv3jbz4M2Tcchys2Pz0fnKAmMS',NULL,'9878767879',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-05-19 09:11:30',NULL),(29,'tester1','tester1@gmail.com','$2y$10$XjIWMdSnTVseTbwR1Tmzp.1b2Wg5QDFa8mR8fPWMoFHTkgeKzd3eO',NULL,'9887878979',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-05-19 09:40:06',NULL),(30,'tester2','tester2@gmail.com','$2y$10$YAr7Nd/AObSNXaqXMdmmGeox/lN3UAjwPKwuNN.w9QOZy9U8fdaVK',NULL,'9898900000',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-05-19 11:15:33','approved'),(31,'user1','user1@gmail.com','$2y$10$m9awKESd3EBLt84bAxyChOA3c1bPE.neuGi7LoXDXk8eGPRww7yBO',NULL,'9890989098',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-05-20 01:51:58',NULL),(32,'Tester3','tester3@gmail.com','$2y$10$aFKiucIy9JLCm.gs4C2SseXknxQPu8FnYNYka0NKZI0UmZ5SjGHQa',NULL,'',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-05-20 16:43:31',NULL),(34,'gunjan','gunjan1@gmail.com','$2y$10$iKgvk4PUcLIvsxblqi5Lsulwufn7SHDbQpfu.0vwtqPKjFW8vrIdC',NULL,'7060457702',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-05-21 02:56:46','approved'),(35,'gunjan','gunjan11@gmail.com','$2y$10$sQI0yNopv5pO3TVdPV2iKO5DbkE2COowvtTg8Z6ANpeX01kTCsqsC',NULL,'',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-05-21 03:02:07',NULL),(36,'priyanka user','pb402518@gmail.com','$2y$10$2zjRmpGYtDxU5hk1TAV3henIXOVnqHKQ9LUIIRfyXlZNr77bpPlC.','http://myserver.com/real-spaces-project - Copy/uploads/avatars/avatar_1779528430_212f658c.jpg','9898789878',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-05-22 01:51:52',NULL),(37,'aman rawat','amanrawat135790@gmail.com','$2y$10$LPOZKO2jBx0lnHqUUTT3H.VBnuo25aOfAssvBWCaXOeptLloTc3ii',NULL,'9878767899',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-05-22 05:29:54',NULL),(38,'rashi tyagi','rashityagi2501@gmail.com','$2y$10$mh57GIGGxZB9F8zYfHLUfe.RjPUgVgV0zoP4k72Fs9Hk6teYVtQwS','','9878908765','female','2002-07-06','aadhaar','944421718012','uploads/guest-ids/guest_id_1779531167_109bc9c6.jpg','13c junior gallery shubash nagar clement town 248002\r\nkoon,baldiyakhan nainital 263128 uttarakhand','Dehradun','Uttarakhand','India','248002',0,'2026-05-23 10:12:47',NULL);
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wishlists`
--

DROP TABLE IF EXISTS `wishlists`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `wishlists` (
  `wishlist_id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `property_id` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`wishlist_id`),
  UNIQUE KEY `uq_wishlist_user_property` (`user_id`,`property_id`),
  KEY `idx_wishlist_user` (`user_id`),
  KEY `idx_wishlist_property` (`property_id`),
  CONSTRAINT `fk_wishlists_property` FOREIGN KEY (`property_id`) REFERENCES `properties` (`property_id`) ON DELETE CASCADE,
  CONSTRAINT `fk_wishlists_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wishlists`
--

LOCK TABLES `wishlists` WRITE;
/*!40000 ALTER TABLE `wishlists` DISABLE KEYS */;
INSERT INTO `wishlists` VALUES (1,35,19,'2026-05-21 20:12:58'),(2,35,16,'2026-05-21 20:54:06'),(3,36,16,'2026-05-23 09:40:09'),(4,36,19,'2026-05-23 09:40:14');
/*!40000 ALTER TABLE `wishlists` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-05-23 20:12:28
