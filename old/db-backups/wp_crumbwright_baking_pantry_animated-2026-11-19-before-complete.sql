-- MySQL dump 10.13  Distrib 8.4.7, for Win64 (x86_64)
--
-- Host: localhost    Database: wp_crumbwright_baking_pantry_animated
-- ------------------------------------------------------
-- Server version	8.4.7

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `wp_actionscheduler_actions`
--

DROP TABLE IF EXISTS `wp_actionscheduler_actions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `wp_actionscheduler_actions` (
  `action_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `hook` varchar(191) COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `scheduled_date_gmt` datetime DEFAULT '0000-00-00 00:00:00',
  `scheduled_date_local` datetime DEFAULT '0000-00-00 00:00:00',
  `priority` tinyint unsigned NOT NULL DEFAULT '10',
  `args` varchar(191) COLLATE utf8mb4_unicode_520_ci DEFAULT NULL,
  `schedule` longtext COLLATE utf8mb4_unicode_520_ci,
  `group_id` bigint unsigned NOT NULL DEFAULT '0',
  `attempts` int NOT NULL DEFAULT '0',
  `last_attempt_gmt` datetime DEFAULT '0000-00-00 00:00:00',
  `last_attempt_local` datetime DEFAULT '0000-00-00 00:00:00',
  `claim_id` bigint unsigned NOT NULL DEFAULT '0',
  `extended_args` varchar(8000) COLLATE utf8mb4_unicode_520_ci DEFAULT NULL,
  PRIMARY KEY (`action_id`),
  KEY `hook_status_scheduled_date_gmt` (`hook`(163),`status`,`scheduled_date_gmt`),
  KEY `status_scheduled_date_gmt` (`status`,`scheduled_date_gmt`),
  KEY `scheduled_date_gmt` (`scheduled_date_gmt`),
  KEY `args` (`args`),
  KEY `group_id` (`group_id`),
  KEY `last_attempt_gmt` (`last_attempt_gmt`),
  KEY `claim_id_status_priority_scheduled_date_gmt` (`claim_id`,`status`,`priority`,`scheduled_date_gmt`),
  KEY `status_last_attempt_gmt` (`status`,`last_attempt_gmt`),
  KEY `status_claim_id` (`status`,`claim_id`)
) ENGINE=MyISAM AUTO_INCREMENT=46 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_actionscheduler_actions`
--

LOCK TABLES `wp_actionscheduler_actions` WRITE;
/*!40000 ALTER TABLE `wp_actionscheduler_actions` DISABLE KEYS */;
INSERT INTO `wp_actionscheduler_actions` VALUES (5,'woocommerce_run_update_callback','complete','2026-11-15 15:13:59','2026-11-15 15:13:59',10,'{\"update_callback\":[\"Automattic\\\\WooCommerce\\\\Internal\\\\VariationGallery\\\\Migration\",\"run\"]}','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794755639;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794755639;}',1,1,'2026-11-15 15:14:01','2026-11-15 15:14:01',1,NULL),(6,'action_scheduler/migration_hook','complete','2026-11-15 15:15:01','2026-11-15 15:15:01',10,'[]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794755701;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794755701;}',2,1,'2026-11-15 15:15:50','2026-11-15 15:15:50',5,NULL),(7,'action_scheduler_run_recurring_actions_schedule_hook','pending','2026-11-16 03:00:00','2026-11-16 03:00:00',20,'[]','O:32:\"ActionScheduler_IntervalSchedule\":5:{s:22:\"\0*\0scheduled_timestamp\";i:1794798000;s:18:\"\0*\0first_timestamp\";i:1794798000;s:13:\"\0*\0recurrence\";i:86400;s:49:\"\0ActionScheduler_IntervalSchedule\0start_timestamp\";i:1794798000;s:53:\"\0ActionScheduler_IntervalSchedule\0interval_in_seconds\";i:86400;}',3,0,'0000-00-00 00:00:00','0000-00-00 00:00:00',0,NULL),(8,'wc-admin_process_pending_orders_batch','complete','2026-11-15 15:14:12','2026-11-15 15:14:12',10,'[]','O:32:\"ActionScheduler_IntervalSchedule\":5:{s:22:\"\0*\0scheduled_timestamp\";i:1794755652;s:18:\"\0*\0first_timestamp\";i:1794755652;s:13:\"\0*\0recurrence\";i:43200;s:49:\"\0ActionScheduler_IntervalSchedule\0start_timestamp\";i:1794755652;s:53:\"\0ActionScheduler_IntervalSchedule\0interval_in_seconds\";i:43200;}',4,1,'2026-11-15 15:14:28','2026-11-15 15:14:28',3,NULL),(9,'wc-admin_process_pending_orders_batch','pending','2026-11-16 03:14:28','2026-11-16 03:14:28',10,'[]','O:32:\"ActionScheduler_IntervalSchedule\":5:{s:22:\"\0*\0scheduled_timestamp\";i:1794798868;s:18:\"\0*\0first_timestamp\";i:1794755652;s:13:\"\0*\0recurrence\";i:43200;s:49:\"\0ActionScheduler_IntervalSchedule\0start_timestamp\";i:1794798868;s:53:\"\0ActionScheduler_IntervalSchedule\0interval_in_seconds\";i:43200;}',4,0,'0000-00-00 00:00:00','0000-00-00 00:00:00',0,NULL),(10,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 15:15:21','2026-11-15 15:15:21',10,'[11,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794755721;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794755721;}',1,1,'2026-11-15 15:15:50','2026-11-15 15:15:50',5,NULL),(11,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 15:15:22','2026-11-15 15:15:22',10,'[12,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794755722;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794755722;}',1,1,'2026-11-15 15:15:50','2026-11-15 15:15:50',5,NULL),(12,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 15:15:22','2026-11-15 15:15:22',10,'[13,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794755722;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794755722;}',1,1,'2026-11-15 15:15:50','2026-11-15 15:15:50',5,NULL),(13,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 15:15:23','2026-11-15 15:15:23',10,'[14,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794755723;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794755723;}',1,1,'2026-11-15 15:15:50','2026-11-15 15:15:50',5,NULL),(14,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 15:15:23','2026-11-15 15:15:23',10,'[15,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794755723;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794755723;}',1,1,'2026-11-15 15:15:50','2026-11-15 15:15:50',5,NULL),(15,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 15:15:24','2026-11-15 15:15:24',10,'[16,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794755724;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794755724;}',1,1,'2026-11-15 15:15:51','2026-11-15 15:15:51',5,NULL),(16,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 15:15:24','2026-11-15 15:15:24',10,'[17,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794755724;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794755724;}',1,1,'2026-11-15 15:15:51','2026-11-15 15:15:51',5,NULL),(17,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 15:15:25','2026-11-15 15:15:25',10,'[18,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794755725;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794755725;}',1,1,'2026-11-15 15:15:51','2026-11-15 15:15:51',5,NULL),(18,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 15:15:25','2026-11-15 15:15:25',10,'[19,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794755725;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794755725;}',1,1,'2026-11-15 15:15:51','2026-11-15 15:15:51',5,NULL),(19,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 15:15:26','2026-11-15 15:15:26',10,'[20,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794755726;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794755726;}',1,1,'2026-11-15 15:15:51','2026-11-15 15:15:51',5,NULL),(20,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 15:15:26','2026-11-15 15:15:26',10,'[21,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794755726;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794755726;}',1,1,'2026-11-15 15:15:51','2026-11-15 15:15:51',5,NULL),(21,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 15:15:27','2026-11-15 15:15:27',10,'[22,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794755727;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794755727;}',1,1,'2026-11-15 15:15:51','2026-11-15 15:15:51',5,NULL),(22,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 15:15:28','2026-11-15 15:15:28',10,'[23,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794755728;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794755728;}',1,1,'2026-11-15 15:15:51','2026-11-15 15:15:51',5,NULL),(23,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 15:15:28','2026-11-15 15:15:28',10,'[24,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794755728;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794755728;}',1,1,'2026-11-15 15:15:51','2026-11-15 15:15:51',5,NULL),(24,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 15:15:28','2026-11-15 15:15:28',10,'[25,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794755728;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794755728;}',1,1,'2026-11-15 15:15:51','2026-11-15 15:15:51',5,NULL),(25,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 15:15:29','2026-11-15 15:15:29',10,'[26,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794755729;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794755729;}',1,1,'2026-11-15 15:15:51','2026-11-15 15:15:51',5,NULL),(26,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 15:15:30','2026-11-15 15:15:30',10,'[27,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794755730;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794755730;}',1,1,'2026-11-15 15:15:51','2026-11-15 15:15:51',5,NULL),(27,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 15:15:31','2026-11-15 15:15:31',10,'[28,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794755731;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794755731;}',1,1,'2026-11-15 15:15:51','2026-11-15 15:15:51',5,NULL),(28,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 15:15:31','2026-11-15 15:15:31',10,'[29,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794755731;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794755731;}',1,1,'2026-11-15 15:15:51','2026-11-15 15:15:51',5,NULL),(29,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 15:15:32','2026-11-15 15:15:32',10,'[30,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794755732;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794755732;}',1,1,'2026-11-15 15:15:51','2026-11-15 15:15:51',5,NULL),(30,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 15:15:32','2026-11-15 15:15:32',10,'[31,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794755732;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794755732;}',1,1,'2026-11-15 15:15:51','2026-11-15 15:15:51',5,NULL),(31,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 15:15:33','2026-11-15 15:15:33',10,'[32,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794755733;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794755733;}',1,1,'2026-11-15 15:15:51','2026-11-15 15:15:51',5,NULL),(32,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 15:15:33','2026-11-15 15:15:33',10,'[33,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794755733;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794755733;}',1,1,'2026-11-15 15:15:51','2026-11-15 15:15:51',5,NULL),(33,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 15:15:33','2026-11-15 15:15:33',10,'[34,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794755733;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794755733;}',1,1,'2026-11-15 15:15:51','2026-11-15 15:15:51',5,NULL),(34,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 15:15:34','2026-11-15 15:15:34',10,'[35,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794755734;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794755734;}',1,1,'2026-11-15 15:15:52','2026-11-15 15:15:52',6,NULL),(35,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 15:15:34','2026-11-15 15:15:34',10,'[36,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794755734;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794755734;}',1,1,'2026-11-15 15:15:52','2026-11-15 15:15:52',6,NULL),(36,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 15:15:35','2026-11-15 15:15:35',10,'[37,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794755735;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794755735;}',1,1,'2026-11-15 15:15:52','2026-11-15 15:15:52',6,NULL),(37,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 15:15:35','2026-11-15 15:15:35',10,'[38,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794755735;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794755735;}',1,1,'2026-11-15 15:15:52','2026-11-15 15:15:52',6,NULL),(38,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 15:15:36','2026-11-15 15:15:36',10,'[39,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794755736;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794755736;}',1,1,'2026-11-15 15:15:52','2026-11-15 15:15:52',6,NULL),(39,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 15:15:36','2026-11-15 15:15:36',10,'[40,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794755736;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794755736;}',1,1,'2026-11-15 15:15:52','2026-11-15 15:15:52',6,NULL),(40,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 15:15:37','2026-11-15 15:15:37',10,'[41,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794755737;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794755737;}',1,1,'2026-11-15 15:15:52','2026-11-15 15:15:52',6,NULL),(41,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 15:15:37','2026-11-15 15:15:37',10,'[42,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794755737;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794755737;}',1,1,'2026-11-15 15:15:52','2026-11-15 15:15:52',6,NULL),(42,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 15:15:37','2026-11-15 15:15:37',10,'[43,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794755737;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794755737;}',1,1,'2026-11-15 15:15:52','2026-11-15 15:15:52',6,NULL),(43,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 15:15:38','2026-11-15 15:15:38',10,'[44,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794755738;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794755738;}',1,1,'2026-11-15 15:15:52','2026-11-15 15:15:52',6,NULL),(44,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 15:15:38','2026-11-15 15:15:38',10,'[45,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794755738;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794755738;}',1,1,'2026-11-15 15:15:52','2026-11-15 15:15:52',6,NULL),(45,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 15:15:38','2026-11-15 15:15:38',10,'[46,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794755738;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794755738;}',1,1,'2026-11-15 15:15:52','2026-11-15 15:15:52',6,NULL);
/*!40000 ALTER TABLE `wp_actionscheduler_actions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wp_actionscheduler_claims`
--

DROP TABLE IF EXISTS `wp_actionscheduler_claims`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `wp_actionscheduler_claims` (
  `claim_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `date_created_gmt` datetime DEFAULT '0000-00-00 00:00:00',
  PRIMARY KEY (`claim_id`),
  KEY `date_created_gmt` (`date_created_gmt`)
) ENGINE=MyISAM AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_actionscheduler_claims`
--

LOCK TABLES `wp_actionscheduler_claims` WRITE;
/*!40000 ALTER TABLE `wp_actionscheduler_claims` DISABLE KEYS */;
/*!40000 ALTER TABLE `wp_actionscheduler_claims` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wp_actionscheduler_groups`
--

DROP TABLE IF EXISTS `wp_actionscheduler_groups`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `wp_actionscheduler_groups` (
  `group_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(255) COLLATE utf8mb4_unicode_520_ci NOT NULL,
  PRIMARY KEY (`group_id`),
  KEY `slug` (`slug`(191))
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_actionscheduler_groups`
--

LOCK TABLES `wp_actionscheduler_groups` WRITE;
/*!40000 ALTER TABLE `wp_actionscheduler_groups` DISABLE KEYS */;
INSERT INTO `wp_actionscheduler_groups` VALUES (1,'woocommerce-db-updates'),(2,'action-scheduler-migration'),(3,'ActionScheduler'),(4,'wc-admin-data');
/*!40000 ALTER TABLE `wp_actionscheduler_groups` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wp_actionscheduler_logs`
--

DROP TABLE IF EXISTS `wp_actionscheduler_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `wp_actionscheduler_logs` (
  `log_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `action_id` bigint unsigned NOT NULL,
  `message` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `log_date_gmt` datetime DEFAULT '0000-00-00 00:00:00',
  `log_date_local` datetime DEFAULT '0000-00-00 00:00:00',
  PRIMARY KEY (`log_id`),
  KEY `action_id` (`action_id`),
  KEY `log_date_gmt` (`log_date_gmt`)
) ENGINE=MyISAM AUTO_INCREMENT=120 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_actionscheduler_logs`
--

LOCK TABLES `wp_actionscheduler_logs` WRITE;
/*!40000 ALTER TABLE `wp_actionscheduler_logs` DISABLE KEYS */;
INSERT INTO `wp_actionscheduler_logs` VALUES (1,5,'action created','2026-11-15 15:13:59','2026-11-15 15:13:59'),(2,6,'action created','2026-11-15 15:14:01','2026-11-15 15:14:01'),(3,7,'action created','2026-11-15 15:14:01','2026-11-15 15:14:01'),(4,5,'action started via WP Cron','2026-11-15 15:14:01','2026-11-15 15:14:01'),(5,5,'action complete via WP Cron','2026-11-15 15:14:01','2026-11-15 15:14:01'),(6,8,'action created','2026-11-15 15:14:12','2026-11-15 15:14:12'),(7,8,'action started via Async Request','2026-11-15 15:14:28','2026-11-15 15:14:28'),(8,8,'action complete via Async Request','2026-11-15 15:14:28','2026-11-15 15:14:28'),(9,9,'action created','2026-11-15 15:14:28','2026-11-15 15:14:28'),(10,10,'action created','2026-11-15 15:15:20','2026-11-15 15:15:20'),(11,11,'action created','2026-11-15 15:15:21','2026-11-15 15:15:21'),(12,12,'action created','2026-11-15 15:15:21','2026-11-15 15:15:21'),(13,13,'action created','2026-11-15 15:15:22','2026-11-15 15:15:22'),(14,14,'action created','2026-11-15 15:15:22','2026-11-15 15:15:22'),(15,15,'action created','2026-11-15 15:15:23','2026-11-15 15:15:23'),(16,16,'action created','2026-11-15 15:15:23','2026-11-15 15:15:23'),(17,17,'action created','2026-11-15 15:15:24','2026-11-15 15:15:24'),(18,18,'action created','2026-11-15 15:15:24','2026-11-15 15:15:24'),(19,19,'action created','2026-11-15 15:15:25','2026-11-15 15:15:25'),(20,20,'action created','2026-11-15 15:15:25','2026-11-15 15:15:25'),(21,21,'action created','2026-11-15 15:15:26','2026-11-15 15:15:26'),(22,22,'action created','2026-11-15 15:15:27','2026-11-15 15:15:27'),(23,23,'action created','2026-11-15 15:15:27','2026-11-15 15:15:27'),(24,24,'action created','2026-11-15 15:15:27','2026-11-15 15:15:27'),(25,25,'action created','2026-11-15 15:15:28','2026-11-15 15:15:28'),(26,26,'action created','2026-11-15 15:15:29','2026-11-15 15:15:29'),(27,27,'action created','2026-11-15 15:15:30','2026-11-15 15:15:30'),(28,28,'action created','2026-11-15 15:15:30','2026-11-15 15:15:30'),(29,29,'action created','2026-11-15 15:15:31','2026-11-15 15:15:31'),(30,30,'action created','2026-11-15 15:15:31','2026-11-15 15:15:31'),(31,31,'action created','2026-11-15 15:15:32','2026-11-15 15:15:32'),(32,32,'action created','2026-11-15 15:15:32','2026-11-15 15:15:32'),(33,33,'action created','2026-11-15 15:15:32','2026-11-15 15:15:32'),(34,34,'action created','2026-11-15 15:15:33','2026-11-15 15:15:33'),(35,35,'action created','2026-11-15 15:15:33','2026-11-15 15:15:33'),(36,36,'action created','2026-11-15 15:15:34','2026-11-15 15:15:34'),(37,37,'action created','2026-11-15 15:15:34','2026-11-15 15:15:34'),(38,38,'action created','2026-11-15 15:15:35','2026-11-15 15:15:35'),(39,39,'action created','2026-11-15 15:15:35','2026-11-15 15:15:35'),(40,40,'action created','2026-11-15 15:15:36','2026-11-15 15:15:36'),(41,41,'action created','2026-11-15 15:15:36','2026-11-15 15:15:36'),(42,42,'action created','2026-11-15 15:15:36','2026-11-15 15:15:36'),(43,43,'action created','2026-11-15 15:15:37','2026-11-15 15:15:37'),(44,44,'action created','2026-11-15 15:15:37','2026-11-15 15:15:37'),(45,45,'action created','2026-11-15 15:15:37','2026-11-15 15:15:37'),(46,6,'action started via WP Cron','2026-11-15 15:15:50','2026-11-15 15:15:50'),(47,6,'action complete via WP Cron','2026-11-15 15:15:50','2026-11-15 15:15:50'),(48,10,'action started via WP Cron','2026-11-15 15:15:50','2026-11-15 15:15:50'),(49,10,'action complete via WP Cron','2026-11-15 15:15:50','2026-11-15 15:15:50'),(50,11,'action started via WP Cron','2026-11-15 15:15:50','2026-11-15 15:15:50'),(51,11,'action complete via WP Cron','2026-11-15 15:15:50','2026-11-15 15:15:50'),(52,12,'action started via WP Cron','2026-11-15 15:15:50','2026-11-15 15:15:50'),(53,12,'action complete via WP Cron','2026-11-15 15:15:50','2026-11-15 15:15:50'),(54,13,'action started via WP Cron','2026-11-15 15:15:50','2026-11-15 15:15:50'),(55,13,'action complete via WP Cron','2026-11-15 15:15:50','2026-11-15 15:15:50'),(56,14,'action started via WP Cron','2026-11-15 15:15:50','2026-11-15 15:15:50'),(57,14,'action complete via WP Cron','2026-11-15 15:15:50','2026-11-15 15:15:50'),(58,15,'action started via WP Cron','2026-11-15 15:15:50','2026-11-15 15:15:50'),(59,15,'action complete via WP Cron','2026-11-15 15:15:51','2026-11-15 15:15:51'),(60,16,'action started via WP Cron','2026-11-15 15:15:51','2026-11-15 15:15:51'),(61,16,'action complete via WP Cron','2026-11-15 15:15:51','2026-11-15 15:15:51'),(62,17,'action started via WP Cron','2026-11-15 15:15:51','2026-11-15 15:15:51'),(63,17,'action complete via WP Cron','2026-11-15 15:15:51','2026-11-15 15:15:51'),(64,18,'action started via WP Cron','2026-11-15 15:15:51','2026-11-15 15:15:51'),(65,18,'action complete via WP Cron','2026-11-15 15:15:51','2026-11-15 15:15:51'),(66,19,'action started via WP Cron','2026-11-15 15:15:51','2026-11-15 15:15:51'),(67,19,'action complete via WP Cron','2026-11-15 15:15:51','2026-11-15 15:15:51'),(68,20,'action started via WP Cron','2026-11-15 15:15:51','2026-11-15 15:15:51'),(69,20,'action complete via WP Cron','2026-11-15 15:15:51','2026-11-15 15:15:51'),(70,21,'action started via WP Cron','2026-11-15 15:15:51','2026-11-15 15:15:51'),(71,21,'action complete via WP Cron','2026-11-15 15:15:51','2026-11-15 15:15:51'),(72,22,'action started via WP Cron','2026-11-15 15:15:51','2026-11-15 15:15:51'),(73,22,'action complete via WP Cron','2026-11-15 15:15:51','2026-11-15 15:15:51'),(74,23,'action started via WP Cron','2026-11-15 15:15:51','2026-11-15 15:15:51'),(75,23,'action complete via WP Cron','2026-11-15 15:15:51','2026-11-15 15:15:51'),(76,24,'action started via WP Cron','2026-11-15 15:15:51','2026-11-15 15:15:51'),(77,24,'action complete via WP Cron','2026-11-15 15:15:51','2026-11-15 15:15:51'),(78,25,'action started via WP Cron','2026-11-15 15:15:51','2026-11-15 15:15:51'),(79,25,'action complete via WP Cron','2026-11-15 15:15:51','2026-11-15 15:15:51'),(80,26,'action started via WP Cron','2026-11-15 15:15:51','2026-11-15 15:15:51'),(81,26,'action complete via WP Cron','2026-11-15 15:15:51','2026-11-15 15:15:51'),(82,27,'action started via WP Cron','2026-11-15 15:15:51','2026-11-15 15:15:51'),(83,27,'action complete via WP Cron','2026-11-15 15:15:51','2026-11-15 15:15:51'),(84,28,'action started via WP Cron','2026-11-15 15:15:51','2026-11-15 15:15:51'),(85,28,'action complete via WP Cron','2026-11-15 15:15:51','2026-11-15 15:15:51'),(86,29,'action started via WP Cron','2026-11-15 15:15:51','2026-11-15 15:15:51'),(87,29,'action complete via WP Cron','2026-11-15 15:15:51','2026-11-15 15:15:51'),(88,30,'action started via WP Cron','2026-11-15 15:15:51','2026-11-15 15:15:51'),(89,30,'action complete via WP Cron','2026-11-15 15:15:51','2026-11-15 15:15:51'),(90,31,'action started via WP Cron','2026-11-15 15:15:51','2026-11-15 15:15:51'),(91,31,'action complete via WP Cron','2026-11-15 15:15:51','2026-11-15 15:15:51'),(92,32,'action started via WP Cron','2026-11-15 15:15:51','2026-11-15 15:15:51'),(93,32,'action complete via WP Cron','2026-11-15 15:15:51','2026-11-15 15:15:51'),(94,33,'action started via WP Cron','2026-11-15 15:15:51','2026-11-15 15:15:51'),(95,33,'action complete via WP Cron','2026-11-15 15:15:51','2026-11-15 15:15:51'),(96,34,'action started via WP Cron','2026-11-15 15:15:52','2026-11-15 15:15:52'),(97,34,'action complete via WP Cron','2026-11-15 15:15:52','2026-11-15 15:15:52'),(98,35,'action started via WP Cron','2026-11-15 15:15:52','2026-11-15 15:15:52'),(99,35,'action complete via WP Cron','2026-11-15 15:15:52','2026-11-15 15:15:52'),(100,36,'action started via WP Cron','2026-11-15 15:15:52','2026-11-15 15:15:52'),(101,36,'action complete via WP Cron','2026-11-15 15:15:52','2026-11-15 15:15:52'),(102,37,'action started via WP Cron','2026-11-15 15:15:52','2026-11-15 15:15:52'),(103,37,'action complete via WP Cron','2026-11-15 15:15:52','2026-11-15 15:15:52'),(104,38,'action started via WP Cron','2026-11-15 15:15:52','2026-11-15 15:15:52'),(105,38,'action complete via WP Cron','2026-11-15 15:15:52','2026-11-15 15:15:52'),(106,39,'action started via WP Cron','2026-11-15 15:15:52','2026-11-15 15:15:52'),(107,39,'action complete via WP Cron','2026-11-15 15:15:52','2026-11-15 15:15:52'),(108,40,'action started via WP Cron','2026-11-15 15:15:52','2026-11-15 15:15:52'),(109,40,'action complete via WP Cron','2026-11-15 15:15:52','2026-11-15 15:15:52'),(110,41,'action started via WP Cron','2026-11-15 15:15:52','2026-11-15 15:15:52'),(111,41,'action complete via WP Cron','2026-11-15 15:15:52','2026-11-15 15:15:52'),(112,42,'action started via WP Cron','2026-11-15 15:15:52','2026-11-15 15:15:52'),(113,42,'action complete via WP Cron','2026-11-15 15:15:52','2026-11-15 15:15:52'),(114,43,'action started via WP Cron','2026-11-15 15:15:52','2026-11-15 15:15:52'),(115,43,'action complete via WP Cron','2026-11-15 15:15:52','2026-11-15 15:15:52'),(116,44,'action started via WP Cron','2026-11-15 15:15:52','2026-11-15 15:15:52'),(117,44,'action complete via WP Cron','2026-11-15 15:15:52','2026-11-15 15:15:52'),(118,45,'action started via WP Cron','2026-11-15 15:15:52','2026-11-15 15:15:52'),(119,45,'action complete via WP Cron','2026-11-15 15:15:52','2026-11-15 15:15:52');
/*!40000 ALTER TABLE `wp_actionscheduler_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wp_commentmeta`
--

DROP TABLE IF EXISTS `wp_commentmeta`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `wp_commentmeta` (
  `meta_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `comment_id` bigint unsigned NOT NULL DEFAULT '0',
  `meta_key` varchar(255) COLLATE utf8mb4_unicode_520_ci DEFAULT NULL,
  `meta_value` longtext COLLATE utf8mb4_unicode_520_ci,
  PRIMARY KEY (`meta_id`),
  KEY `comment_id` (`comment_id`),
  KEY `meta_key` (`meta_key`(191))
) ENGINE=MyISAM AUTO_INCREMENT=118 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_commentmeta`
--

LOCK TABLES `wp_commentmeta` WRITE;
/*!40000 ALTER TABLE `wp_commentmeta` DISABLE KEYS */;
INSERT INTO `wp_commentmeta` VALUES (1,2,'rating','5'),(2,2,'verified','0'),(3,2,'cw_bake_made','Country sourdough'),(4,3,'rating','4'),(5,3,'verified','0'),(6,3,'cw_bake_made','Pizza night dough'),(7,4,'rating','5'),(8,4,'verified','0'),(9,4,'cw_bake_made','Country sourdough'),(10,5,'rating','4'),(11,5,'verified','0'),(12,5,'cw_bake_made','Pizza night dough'),(13,6,'rating','5'),(14,6,'verified','0'),(15,6,'cw_bake_made','Country sourdough'),(16,7,'rating','4'),(17,7,'verified','0'),(18,7,'cw_bake_made','Pizza night dough'),(19,8,'rating','5'),(20,8,'verified','0'),(21,8,'cw_bake_made','Country sourdough'),(22,9,'rating','5'),(23,9,'verified','0'),(24,9,'cw_bake_made','First-ever sourdough'),(25,10,'rating','5'),(26,10,'verified','0'),(27,10,'cw_bake_made','Brioche buns'),(28,11,'rating','5'),(29,11,'verified','0'),(30,11,'cw_bake_made','First-ever sourdough'),(31,12,'rating','5'),(32,12,'verified','0'),(33,12,'cw_bake_made','Brioche buns'),(34,13,'rating','5'),(35,13,'verified','0'),(36,13,'cw_bake_made','First-ever sourdough'),(37,14,'rating','5'),(38,14,'verified','0'),(39,14,'cw_bake_made','Bonbons'),(40,15,'rating','5'),(41,15,'verified','0'),(42,15,'cw_bake_made','Brown-butter cookies'),(43,16,'rating','4'),(44,16,'verified','0'),(45,16,'cw_bake_made','Devil’s food cake'),(46,17,'rating','5'),(47,17,'verified','0'),(48,17,'cw_bake_made','Bonbons'),(49,18,'rating','5'),(50,18,'verified','0'),(51,18,'cw_bake_made','Brown-butter cookies'),(52,19,'rating','4'),(53,19,'verified','0'),(54,19,'cw_bake_made','Devil’s food cake'),(55,20,'rating','5'),(56,20,'verified','0'),(57,20,'cw_bake_made','Bonbons'),(58,21,'rating','5'),(59,21,'verified','0'),(60,21,'cw_bake_made','Crème brûlée'),(61,22,'rating','5'),(62,22,'verified','0'),(63,22,'cw_bake_made','Vanilla bean cupcakes'),(64,23,'rating','5'),(65,23,'verified','0'),(66,23,'cw_bake_made','Crème brûlée'),(67,24,'rating','5'),(68,24,'verified','0'),(69,24,'cw_bake_made','Vanilla bean cupcakes'),(70,25,'rating','5'),(71,25,'verified','0'),(72,25,'cw_bake_made','Brownies'),(73,26,'rating','5'),(74,26,'verified','0'),(75,26,'cw_bake_made','Brownies'),(76,27,'rating','5'),(77,27,'verified','0'),(78,27,'cw_bake_made','Raspberry macarons'),(79,28,'rating','5'),(80,28,'verified','0'),(81,28,'cw_bake_made','Pistachio croissants'),(82,29,'rating','5'),(83,29,'verified','0'),(84,29,'cw_bake_made','Raspberry macarons'),(85,30,'rating','5'),(86,30,'verified','0'),(87,30,'cw_bake_made','Pistachio croissants'),(88,31,'rating','5'),(89,31,'verified','0'),(90,31,'cw_bake_made','Raspberry macarons'),(91,32,'rating','4'),(92,32,'verified','0'),(93,32,'cw_bake_made','Birthday cake'),(94,33,'rating','4'),(95,33,'verified','0'),(96,33,'cw_bake_made','Birthday cake'),(97,34,'rating','5'),(98,34,'verified','0'),(99,34,'cw_bake_made','Entremet'),(100,35,'rating','5'),(101,35,'verified','0'),(102,35,'cw_bake_made','Entremet'),(103,36,'rating','5'),(104,36,'verified','0'),(105,36,'cw_bake_made','Entremet'),(106,37,'rating','5'),(107,37,'verified','0'),(108,37,'cw_bake_made','Entremet'),(109,38,'rating','5'),(110,38,'verified','0'),(111,38,'cw_bake_made','Croissants'),(112,39,'rating','4'),(113,39,'verified','0'),(114,39,'cw_bake_made','Pain au chocolat'),(115,40,'rating','5'),(116,40,'verified','0'),(117,40,'cw_bake_made','Croissants');
/*!40000 ALTER TABLE `wp_commentmeta` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wp_comments`
--

DROP TABLE IF EXISTS `wp_comments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `wp_comments` (
  `comment_ID` bigint unsigned NOT NULL AUTO_INCREMENT,
  `comment_post_ID` bigint unsigned NOT NULL DEFAULT '0',
  `comment_author` tinytext COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `comment_author_email` varchar(100) COLLATE utf8mb4_unicode_520_ci NOT NULL DEFAULT '',
  `comment_author_url` varchar(200) COLLATE utf8mb4_unicode_520_ci NOT NULL DEFAULT '',
  `comment_author_IP` varchar(100) COLLATE utf8mb4_unicode_520_ci NOT NULL DEFAULT '',
  `comment_date` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `comment_date_gmt` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `comment_content` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `comment_karma` int NOT NULL DEFAULT '0',
  `comment_approved` varchar(20) COLLATE utf8mb4_unicode_520_ci NOT NULL DEFAULT '1',
  `comment_agent` varchar(255) COLLATE utf8mb4_unicode_520_ci NOT NULL DEFAULT '',
  `comment_type` varchar(20) COLLATE utf8mb4_unicode_520_ci NOT NULL DEFAULT 'comment',
  `comment_parent` bigint unsigned NOT NULL DEFAULT '0',
  `user_id` bigint unsigned NOT NULL DEFAULT '0',
  PRIMARY KEY (`comment_ID`),
  KEY `comment_post_ID` (`comment_post_ID`),
  KEY `comment_approved_date_gmt` (`comment_approved`,`comment_date_gmt`),
  KEY `comment_date_gmt` (`comment_date_gmt`),
  KEY `comment_parent` (`comment_parent`),
  KEY `comment_author_email` (`comment_author_email`(10)),
  KEY `woo_idx_comment_type` (`comment_type`),
  KEY `woo_idx_comment_date_type` (`comment_date_gmt`,`comment_type`,`comment_approved`,`comment_post_ID`),
  KEY `woo_idx_comment_approved_type` (`comment_approved`,`comment_type`,`comment_post_ID`)
) ENGINE=MyISAM AUTO_INCREMENT=41 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_comments`
--

LOCK TABLES `wp_comments` WRITE;
/*!40000 ALTER TABLE `wp_comments` DISABLE KEYS */;
INSERT INTO `wp_comments` VALUES (2,11,'Hannah P.','hannah-p@example.com','','','2026-10-04 15:15:21','2026-10-04 15:15:21','Noticeably more flavour than supermarket flour, and my sourdough finally has that blistered, crackly crust. The protein % on the label made it easy to adjust my hydration.',0,'1','','review',0,0),(3,11,'Marcus L.','marcus-l@example.com','','','2026-09-28 15:15:21','2026-09-28 15:15:21','Great flour. It drinks more water than I expected, so read the baker’s notes first.',0,'1','','review',0,0),(4,12,'Hannah P.','hannah-p@example.com','','','2026-10-29 15:15:21','2026-10-29 15:15:21','Noticeably more flavour than supermarket flour, and my sourdough finally has that blistered, crackly crust. The protein % on the label made it easy to adjust my hydration.',0,'1','','review',0,0),(5,13,'Marcus L.','marcus-l@example.com','','','2026-09-09 15:15:22','2026-09-09 15:15:22','Great flour. It drinks more water than I expected, so read the baker’s notes first.',0,'1','','review',0,0),(6,13,'Hannah P.','hannah-p@example.com','','','2026-09-23 15:15:22','2026-09-23 15:15:22','Noticeably more flavour than supermarket flour, and my sourdough finally has that blistered, crackly crust. The protein % on the label made it easy to adjust my hydration.',0,'1','','review',0,0),(7,14,'Marcus L.','marcus-l@example.com','','','2026-09-09 15:15:22','2026-09-09 15:15:22','Great flour. It drinks more water than I expected, so read the baker’s notes first.',0,'1','','review',0,0),(8,15,'Hannah P.','hannah-p@example.com','','','2026-08-13 15:15:22','2026-08-13 15:15:22','Noticeably more flavour than supermarket flour, and my sourdough finally has that blistered, crackly crust. The protein % on the label made it easy to adjust my hydration.',0,'1','','review',0,0),(9,16,'Priya S.','priya-s@example.com','','','2026-09-09 15:15:23','2026-09-09 15:15:23','Revived in four days in a chilly kitchen. Doubling like clockwork now.',0,'1','','review',0,0),(10,16,'Tom W.','tom-w@example.com','','','2026-09-09 15:15:23','2026-09-09 15:15:23','The gold yeast fixed my sluggish brioche overnight. Wish I’d found it years ago.',0,'1','','review',0,0),(11,17,'Priya S.','priya-s@example.com','','','2026-10-01 15:15:23','2026-10-01 15:15:23','Revived in four days in a chilly kitchen. Doubling like clockwork now.',0,'1','','review',0,0),(12,18,'Tom W.','tom-w@example.com','','','2026-08-20 15:15:24','2026-08-20 15:15:24','The gold yeast fixed my sluggish brioche overnight. Wish I’d found it years ago.',0,'1','','review',0,0),(13,19,'Priya S.','priya-s@example.com','','','2026-07-25 15:15:24','2026-07-25 15:15:24','Revived in four days in a chilly kitchen. Doubling like clockwork now.',0,'1','','review',0,0),(14,20,'Elena R.','elena-r@example.com','','','2026-09-09 15:15:25','2026-09-09 15:15:25','Tempers beautifully and tastes like red berries. Arrived perfectly fine in July thanks to the cold pack.',0,'1','','review',0,0),(15,20,'Jordan K.','jordan-k@example.com','','','2026-10-23 15:15:25','2026-10-23 15:15:25','These callets made the best cookies I’ve ever baked — big glossy puddles.',0,'1','','review',0,0),(16,21,'Sam O.','sam-o@example.com','','','2026-10-09 15:15:25','2026-10-09 15:15:25','Deep, dark and smooth. The price per 100 g is better than the fancy grocery store.',0,'1','','review',0,0),(17,21,'Elena R.','elena-r@example.com','','','2026-07-21 15:15:26','2026-07-21 15:15:26','Tempers beautifully and tastes like red berries. Arrived perfectly fine in July thanks to the cold pack.',0,'1','','review',0,0),(18,22,'Jordan K.','jordan-k@example.com','','','2026-11-01 15:15:26','2026-11-01 15:15:26','These callets made the best cookies I’ve ever baked — big glossy puddles.',0,'1','','review',0,0),(19,23,'Sam O.','sam-o@example.com','','','2026-09-16 15:15:27','2026-09-16 15:15:27','Deep, dark and smooth. The price per 100 g is better than the fancy grocery store.',0,'1','','review',0,0),(20,24,'Elena R.','elena-r@example.com','','','2026-07-27 15:15:27','2026-07-27 15:15:27','Tempers beautifully and tastes like red berries. Arrived perfectly fine in July thanks to the cold pack.',0,'1','','review',0,0),(21,25,'Aiko T.','aiko-t@example.com','','','2026-09-08 15:15:28','2026-09-08 15:15:28','Plump, oily beans that smell incredible. Each one is packed with seeds.',0,'1','','review',0,0),(22,25,'Rachel M.','rachel-m@example.com','','','2026-08-30 15:15:28','2026-08-30 15:15:28','The paste is my weeknight shortcut. Little black flecks in everything.',0,'1','','review',0,0),(23,26,'Aiko T.','aiko-t@example.com','','','2026-09-02 15:15:28','2026-09-02 15:15:28','Plump, oily beans that smell incredible. Each one is packed with seeds.',0,'1','','review',0,0),(24,27,'Rachel M.','rachel-m@example.com','','','2026-10-13 15:15:29','2026-10-13 15:15:29','The paste is my weeknight shortcut. Little black flecks in everything.',0,'1','','review',0,0),(25,28,'Ben D.','ben-d@example.com','','','2026-09-27 15:15:30','2026-09-27 15:15:30','Muscovado changed my brownies — fudgy, caramel-y and dark.',0,'1','','review',0,0),(26,29,'Ben D.','ben-d@example.com','','','2026-08-16 15:15:30','2026-08-16 15:15:30','Muscovado changed my brownies — fudgy, caramel-y and dark.',0,'1','','review',0,0),(27,30,'Claire F.','claire-f@example.com','','','2026-09-08 15:15:31','2026-09-08 15:15:31','Finally smooth macaron shells! Barely anything left in the sieve.',0,'1','','review',0,0),(28,30,'Luca B.','luca-b@example.com','','','2026-08-21 15:15:31','2026-08-21 15:15:31','The pistachio paste tastes like Sicily. Pricey but a little goes a long way.',0,'1','','review',0,0),(29,31,'Claire F.','claire-f@example.com','','','2026-09-23 15:15:31','2026-09-23 15:15:31','Finally smooth macaron shells! Barely anything left in the sieve.',0,'1','','review',0,0),(30,31,'Luca B.','luca-b@example.com','','','2026-08-09 15:15:31','2026-08-09 15:15:31','The pistachio paste tastes like Sicily. Pricey but a little goes a long way.',0,'1','','review',0,0),(31,32,'Claire F.','claire-f@example.com','','','2026-09-17 15:15:32','2026-09-17 15:15:32','Finally smooth macaron shells! Barely anything left in the sieve.',0,'1','','review',0,0),(32,33,'Mia H.','mia-h@example.com','','','2026-07-24 15:15:32','2026-07-24 15:15:32','Gorgeous natural pink and real raspberry taste in my buttercream.',0,'1','','review',0,0),(33,34,'Mia H.','mia-h@example.com','','','2026-08-03 15:15:33','2026-08-03 15:15:33','Gorgeous natural pink and real raspberry taste in my buttercream.',0,'1','','review',0,0),(34,35,'Oscar N.','oscar-n@example.com','','','2026-11-08 15:15:33','2026-11-08 15:15:33','Proper pastry-kitchen gelatin in a home size. My mirror glaze set perfectly.',0,'1','','review',0,0),(35,36,'Oscar N.','oscar-n@example.com','','','2026-09-30 15:15:33','2026-09-30 15:15:33','Proper pastry-kitchen gelatin in a home size. My mirror glaze set perfectly.',0,'1','','review',0,0),(36,37,'Oscar N.','oscar-n@example.com','','','2026-08-19 15:15:34','2026-08-19 15:15:34','Proper pastry-kitchen gelatin in a home size. My mirror glaze set perfectly.',0,'1','','review',0,0),(37,38,'Oscar N.','oscar-n@example.com','','','2026-11-03 15:15:34','2026-11-03 15:15:34','Proper pastry-kitchen gelatin in a home size. My mirror glaze set perfectly.',0,'1','','review',0,0),(38,39,'Grace A.','grace-a@example.com','','','2026-08-20 15:15:35','2026-08-20 15:15:35','Gave this to my dad and he’s now laminating every weekend. The guide is excellent.',0,'1','','review',0,0),(39,39,'Noah C.','noah-c@example.com','','','2026-10-01 15:15:35','2026-10-01 15:15:35','Clear instructions and everything pre-weighed. Day three was a triumph.',0,'1','','review',0,0),(40,40,'Grace A.','grace-a@example.com','','','2026-08-23 15:15:35','2026-08-23 15:15:35','Gave this to my dad and he’s now laminating every weekend. The guide is excellent.',0,'1','','review',0,0);
/*!40000 ALTER TABLE `wp_comments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wp_links`
--

DROP TABLE IF EXISTS `wp_links`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `wp_links` (
  `link_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `link_url` varchar(255) COLLATE utf8mb4_unicode_520_ci NOT NULL DEFAULT '',
  `link_name` varchar(255) COLLATE utf8mb4_unicode_520_ci NOT NULL DEFAULT '',
  `link_image` varchar(255) COLLATE utf8mb4_unicode_520_ci NOT NULL DEFAULT '',
  `link_target` varchar(25) COLLATE utf8mb4_unicode_520_ci NOT NULL DEFAULT '',
  `link_description` varchar(255) COLLATE utf8mb4_unicode_520_ci NOT NULL DEFAULT '',
  `link_visible` varchar(20) COLLATE utf8mb4_unicode_520_ci NOT NULL DEFAULT 'Y',
  `link_owner` bigint unsigned NOT NULL DEFAULT '1',
  `link_rating` int NOT NULL DEFAULT '0',
  `link_updated` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `link_rel` varchar(255) COLLATE utf8mb4_unicode_520_ci NOT NULL DEFAULT '',
  `link_notes` mediumtext COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `link_rss` varchar(255) COLLATE utf8mb4_unicode_520_ci NOT NULL DEFAULT '',
  PRIMARY KEY (`link_id`),
  KEY `link_visible` (`link_visible`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_links`
--

LOCK TABLES `wp_links` WRITE;
/*!40000 ALTER TABLE `wp_links` DISABLE KEYS */;
/*!40000 ALTER TABLE `wp_links` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wp_options`
--

DROP TABLE IF EXISTS `wp_options`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `wp_options` (
  `option_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `option_name` varchar(191) COLLATE utf8mb4_unicode_520_ci NOT NULL DEFAULT '',
  `option_value` longtext COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `autoload` varchar(20) COLLATE utf8mb4_unicode_520_ci NOT NULL DEFAULT 'yes',
  PRIMARY KEY (`option_id`),
  UNIQUE KEY `option_name` (`option_name`),
  KEY `autoload` (`autoload`)
) ENGINE=MyISAM AUTO_INCREMENT=437 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_options`
--

LOCK TABLES `wp_options` WRITE;
/*!40000 ALTER TABLE `wp_options` DISABLE KEYS */;
INSERT INTO `wp_options` VALUES (1,'cron','a:13:{i:1794756116;a:1:{s:26:\"action_scheduler_run_queue\";a:1:{s:32:\"0d04ed39571b55704c122d726248bbac\";a:3:{s:8:\"schedule\";s:12:\"every_minute\";s:4:\"args\";a:1:{i:0;s:7:\"WP Cron\";}s:8:\"interval\";i:60;}}}i:1794759183;a:1:{s:16:\"wp_version_check\";a:1:{s:32:\"40cd750bba9870f18aada2478b24840a\";a:3:{s:8:\"schedule\";s:10:\"twicedaily\";s:4:\"args\";a:0:{}s:8:\"interval\";i:43200;}}}i:1794759191;a:1:{s:34:\"wp_privacy_delete_old_export_files\";a:1:{s:32:\"40cd750bba9870f18aada2478b24840a\";a:3:{s:8:\"schedule\";s:6:\"hourly\";s:4:\"args\";a:0:{}s:8:\"interval\";i:3600;}}}i:1794759235;a:1:{s:20:\"jetpack_clean_nonces\";a:1:{s:32:\"40cd750bba9870f18aada2478b24840a\";a:3:{s:8:\"schedule\";s:6:\"hourly\";s:4:\"args\";a:0:{}s:8:\"interval\";i:3600;}}}i:1794759236;a:1:{s:33:\"wc_admin_process_orders_milestone\";a:1:{s:32:\"40cd750bba9870f18aada2478b24840a\";a:3:{s:8:\"schedule\";s:6:\"hourly\";s:4:\"args\";a:0:{}s:8:\"interval\";i:3600;}}}i:1794759355;a:1:{s:29:\"wc_admin_unsnooze_admin_notes\";a:1:{s:32:\"40cd750bba9870f18aada2478b24840a\";a:3:{s:8:\"schedule\";s:6:\"hourly\";s:4:\"args\";a:0:{}s:8:\"interval\";i:3600;}}}i:1794760983;a:1:{s:17:\"wp_update_plugins\";a:1:{s:32:\"40cd750bba9870f18aada2478b24840a\";a:3:{s:8:\"schedule\";s:10:\"twicedaily\";s:4:\"args\";a:0:{}s:8:\"interval\";i:43200;}}}i:1794762783;a:1:{s:16:\"wp_update_themes\";a:1:{s:32:\"40cd750bba9870f18aada2478b24840a\";a:3:{s:8:\"schedule\";s:10:\"twicedaily\";s:4:\"args\";a:0:{}s:8:\"interval\";i:43200;}}}i:1794798915;a:1:{s:45:\"woocommerce_marketplace_cron_fetch_promotions\";a:1:{s:32:\"40cd750bba9870f18aada2478b24840a\";a:3:{s:8:\"schedule\";s:10:\"twicedaily\";s:4:\"args\";a:0:{}s:8:\"interval\";i:43200;}}}i:1794798950;a:1:{s:21:\"wp_update_user_counts\";a:1:{s:32:\"40cd750bba9870f18aada2478b24840a\";a:3:{s:8:\"schedule\";s:10:\"twicedaily\";s:4:\"args\";a:0:{}s:8:\"interval\";i:43200;}}}i:1794841991;a:3:{s:30:\"wp_site_health_scheduled_check\";a:1:{s:32:\"40cd750bba9870f18aada2478b24840a\";a:3:{s:8:\"schedule\";s:6:\"weekly\";s:4:\"args\";a:0:{}s:8:\"interval\";i:604800;}}s:32:\"recovery_mode_clean_expired_keys\";a:1:{s:32:\"40cd750bba9870f18aada2478b24840a\";a:3:{s:8:\"schedule\";s:5:\"daily\";s:4:\"args\";a:0:{}s:8:\"interval\";i:86400;}}s:41:\"wp_privacy_personal_data_cleanup_requests\";a:1:{s:32:\"40cd750bba9870f18aada2478b24840a\";a:3:{s:8:\"schedule\";s:5:\"daily\";s:4:\"args\";a:0:{}s:8:\"interval\";i:86400;}}}i:1794842035;a:1:{s:20:\"jetpack_v2_heartbeat\";a:1:{s:32:\"40cd750bba9870f18aada2478b24840a\";a:3:{s:8:\"schedule\";s:5:\"daily\";s:4:\"args\";a:0:{}s:8:\"interval\";i:86400;}}}s:7:\"version\";i:2;}','on'),(2,'siteurl','http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright','on'),(3,'home','http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright','on'),(4,'blogname','Crumbwright Motion','on'),(5,'blogdescription','Specialty baking ingredients, sold in home-baker sizes','on'),(6,'users_can_register','0','on'),(7,'admin_email','admin@example.com','on'),(8,'start_of_week','1','on'),(9,'use_balanceTags','0','on'),(10,'use_smilies','1','on'),(11,'require_name_email','1','on'),(12,'comments_notify','1','on'),(13,'posts_per_rss','10','on'),(14,'rss_use_excerpt','0','on'),(15,'mailserver_url','mail.example.com','on'),(16,'mailserver_login','login@example.com','on'),(17,'mailserver_pass','','on'),(18,'mailserver_port','110','on'),(19,'default_category','1','on'),(20,'default_comment_status','open','on'),(21,'default_ping_status','open','on'),(22,'default_pingback_flag','0','on'),(23,'posts_per_page','10','on'),(24,'date_format','F j, Y','on'),(25,'time_format','g:i a','on'),(26,'links_updated_date_format','F j, Y g:i a','on'),(27,'comment_moderation','0','on'),(28,'moderation_notify','1','on'),(29,'permalink_structure','/%postname%/','on'),(30,'rewrite_rules','a:218:{s:24:\"^wc-auth/v([1]{1})/(.*)?\";s:63:\"index.php?wc-auth-version=$matches[1]&wc-auth-route=$matches[2]\";s:21:\"^wc/file/transient/?$\";s:33:\"index.php?wc-transient-file-name=\";s:24:\"^wc/file/transient/(.+)$\";s:44:\"index.php?wc-transient-file-name=$matches[1]\";s:22:\"^wc-api/v([1-3]{1})/?$\";s:51:\"index.php?wc-api-version=$matches[1]&wc-api-route=/\";s:24:\"^wc-api/v([1-3]{1})(.*)?\";s:61:\"index.php?wc-api-version=$matches[1]&wc-api-route=$matches[2]\";s:7:\"shop/?$\";s:27:\"index.php?post_type=product\";s:37:\"shop/feed/(feed|rdf|rss|rss2|atom)/?$\";s:44:\"index.php?post_type=product&feed=$matches[1]\";s:32:\"shop/(feed|rdf|rss|rss2|atom)/?$\";s:44:\"index.php?post_type=product&feed=$matches[1]\";s:24:\"shop/page/([0-9]{1,})/?$\";s:45:\"index.php?post_type=product&paged=$matches[1]\";s:11:\"^wp-json/?$\";s:22:\"index.php?rest_route=/\";s:14:\"^wp-json/(.*)?\";s:33:\"index.php?rest_route=/$matches[1]\";s:21:\"^index.php/wp-json/?$\";s:22:\"index.php?rest_route=/\";s:24:\"^index.php/wp-json/(.*)?\";s:33:\"index.php?rest_route=/$matches[1]\";s:17:\"^wp-sitemap\\.xml$\";s:23:\"index.php?sitemap=index\";s:17:\"^wp-sitemap\\.xsl$\";s:36:\"index.php?sitemap-stylesheet=sitemap\";s:23:\"^wp-sitemap-index\\.xsl$\";s:34:\"index.php?sitemap-stylesheet=index\";s:48:\"^wp-sitemap-([a-z]+?)-([a-z\\d_-]+?)-(\\d+?)\\.xml$\";s:75:\"index.php?sitemap=$matches[1]&sitemap-subtype=$matches[2]&paged=$matches[3]\";s:34:\"^wp-sitemap-([a-z]+?)-(\\d+?)\\.xml$\";s:47:\"index.php?sitemap=$matches[1]&paged=$matches[2]\";s:15:\"^checkout-link$\";s:28:\"index.php?checkout-link=true\";s:47:\"category/(.+?)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:52:\"index.php?category_name=$matches[1]&feed=$matches[2]\";s:42:\"category/(.+?)/(feed|rdf|rss|rss2|atom)/?$\";s:52:\"index.php?category_name=$matches[1]&feed=$matches[2]\";s:23:\"category/(.+?)/embed/?$\";s:46:\"index.php?category_name=$matches[1]&embed=true\";s:35:\"category/(.+?)/page/?([0-9]{1,})/?$\";s:53:\"index.php?category_name=$matches[1]&paged=$matches[2]\";s:43:\"category/(.+?)/wc/file/transient(/(.*))?/?$\";s:65:\"index.php?category_name=$matches[1]&wc/file/transient=$matches[3]\";s:32:\"category/(.+?)/wc-api(/(.*))?/?$\";s:54:\"index.php?category_name=$matches[1]&wc-api=$matches[3]\";s:17:\"category/(.+?)/?$\";s:35:\"index.php?category_name=$matches[1]\";s:44:\"tag/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:42:\"index.php?tag=$matches[1]&feed=$matches[2]\";s:39:\"tag/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:42:\"index.php?tag=$matches[1]&feed=$matches[2]\";s:20:\"tag/([^/]+)/embed/?$\";s:36:\"index.php?tag=$matches[1]&embed=true\";s:32:\"tag/([^/]+)/page/?([0-9]{1,})/?$\";s:43:\"index.php?tag=$matches[1]&paged=$matches[2]\";s:40:\"tag/([^/]+)/wc/file/transient(/(.*))?/?$\";s:55:\"index.php?tag=$matches[1]&wc/file/transient=$matches[3]\";s:29:\"tag/([^/]+)/wc-api(/(.*))?/?$\";s:44:\"index.php?tag=$matches[1]&wc-api=$matches[3]\";s:14:\"tag/([^/]+)/?$\";s:25:\"index.php?tag=$matches[1]\";s:45:\"type/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:50:\"index.php?post_format=$matches[1]&feed=$matches[2]\";s:40:\"type/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:50:\"index.php?post_format=$matches[1]&feed=$matches[2]\";s:21:\"type/([^/]+)/embed/?$\";s:44:\"index.php?post_format=$matches[1]&embed=true\";s:33:\"type/([^/]+)/page/?([0-9]{1,})/?$\";s:51:\"index.php?post_format=$matches[1]&paged=$matches[2]\";s:15:\"type/([^/]+)/?$\";s:33:\"index.php?post_format=$matches[1]\";s:44:\"brand/(.+?)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:52:\"index.php?product_brand=$matches[1]&feed=$matches[2]\";s:39:\"brand/(.+?)/(feed|rdf|rss|rss2|atom)/?$\";s:52:\"index.php?product_brand=$matches[1]&feed=$matches[2]\";s:20:\"brand/(.+?)/embed/?$\";s:46:\"index.php?product_brand=$matches[1]&embed=true\";s:32:\"brand/(.+?)/page/?([0-9]{1,})/?$\";s:53:\"index.php?product_brand=$matches[1]&paged=$matches[2]\";s:14:\"brand/(.+?)/?$\";s:35:\"index.php?product_brand=$matches[1]\";s:55:\"product-category/(.+?)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:50:\"index.php?product_cat=$matches[1]&feed=$matches[2]\";s:50:\"product-category/(.+?)/(feed|rdf|rss|rss2|atom)/?$\";s:50:\"index.php?product_cat=$matches[1]&feed=$matches[2]\";s:31:\"product-category/(.+?)/embed/?$\";s:44:\"index.php?product_cat=$matches[1]&embed=true\";s:43:\"product-category/(.+?)/page/?([0-9]{1,})/?$\";s:51:\"index.php?product_cat=$matches[1]&paged=$matches[2]\";s:25:\"product-category/(.+?)/?$\";s:33:\"index.php?product_cat=$matches[1]\";s:52:\"product-tag/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:50:\"index.php?product_tag=$matches[1]&feed=$matches[2]\";s:47:\"product-tag/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:50:\"index.php?product_tag=$matches[1]&feed=$matches[2]\";s:28:\"product-tag/([^/]+)/embed/?$\";s:44:\"index.php?product_tag=$matches[1]&embed=true\";s:40:\"product-tag/([^/]+)/page/?([0-9]{1,})/?$\";s:51:\"index.php?product_tag=$matches[1]&paged=$matches[2]\";s:22:\"product-tag/([^/]+)/?$\";s:33:\"index.php?product_tag=$matches[1]\";s:35:\"product/[^/]+/attachment/([^/]+)/?$\";s:32:\"index.php?attachment=$matches[1]\";s:45:\"product/[^/]+/attachment/([^/]+)/trackback/?$\";s:37:\"index.php?attachment=$matches[1]&tb=1\";s:65:\"product/[^/]+/attachment/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:60:\"product/[^/]+/attachment/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:60:\"product/[^/]+/attachment/([^/]+)/comment-page-([0-9]{1,})/?$\";s:50:\"index.php?attachment=$matches[1]&cpage=$matches[2]\";s:41:\"product/[^/]+/attachment/([^/]+)/embed/?$\";s:43:\"index.php?attachment=$matches[1]&embed=true\";s:24:\"product/([^/]+)/embed/?$\";s:40:\"index.php?product=$matches[1]&embed=true\";s:28:\"product/([^/]+)/trackback/?$\";s:34:\"index.php?product=$matches[1]&tb=1\";s:48:\"product/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:46:\"index.php?product=$matches[1]&feed=$matches[2]\";s:43:\"product/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:46:\"index.php?product=$matches[1]&feed=$matches[2]\";s:36:\"product/([^/]+)/page/?([0-9]{1,})/?$\";s:47:\"index.php?product=$matches[1]&paged=$matches[2]\";s:43:\"product/([^/]+)/comment-page-([0-9]{1,})/?$\";s:47:\"index.php?product=$matches[1]&cpage=$matches[2]\";s:44:\"product/([^/]+)/wc/file/transient(/(.*))?/?$\";s:59:\"index.php?product=$matches[1]&wc/file/transient=$matches[3]\";s:33:\"product/([^/]+)/wc-api(/(.*))?/?$\";s:48:\"index.php?product=$matches[1]&wc-api=$matches[3]\";s:50:\"product/[^/]+/([^/]+)/wc/file/transient(/(.*))?/?$\";s:62:\"index.php?attachment=$matches[1]&wc/file/transient=$matches[3]\";s:61:\"product/[^/]+/attachment/([^/]+)/wc/file/transient(/(.*))?/?$\";s:62:\"index.php?attachment=$matches[1]&wc/file/transient=$matches[3]\";s:39:\"product/[^/]+/([^/]+)/wc-api(/(.*))?/?$\";s:51:\"index.php?attachment=$matches[1]&wc-api=$matches[3]\";s:50:\"product/[^/]+/attachment/([^/]+)/wc-api(/(.*))?/?$\";s:51:\"index.php?attachment=$matches[1]&wc-api=$matches[3]\";s:32:\"product/([^/]+)(?:/([0-9]+))?/?$\";s:46:\"index.php?product=$matches[1]&page=$matches[2]\";s:24:\"product/[^/]+/([^/]+)/?$\";s:32:\"index.php?attachment=$matches[1]\";s:34:\"product/[^/]+/([^/]+)/trackback/?$\";s:37:\"index.php?attachment=$matches[1]&tb=1\";s:54:\"product/[^/]+/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:49:\"product/[^/]+/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:49:\"product/[^/]+/([^/]+)/comment-page-([0-9]{1,})/?$\";s:50:\"index.php?attachment=$matches[1]&cpage=$matches[2]\";s:30:\"product/[^/]+/([^/]+)/embed/?$\";s:43:\"index.php?attachment=$matches[1]&embed=true\";s:48:\"dietary/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:60:\"index.php?taxonomy=cw_diet&term=$matches[1]&feed=$matches[2]\";s:43:\"dietary/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:60:\"index.php?taxonomy=cw_diet&term=$matches[1]&feed=$matches[2]\";s:24:\"dietary/([^/]+)/embed/?$\";s:54:\"index.php?taxonomy=cw_diet&term=$matches[1]&embed=true\";s:36:\"dietary/([^/]+)/page/?([0-9]{1,})/?$\";s:61:\"index.php?taxonomy=cw_diet&term=$matches[1]&paged=$matches[2]\";s:18:\"dietary/([^/]+)/?$\";s:43:\"index.php?taxonomy=cw_diet&term=$matches[1]\";s:45:\"bake/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:60:\"index.php?taxonomy=cw_bake&term=$matches[1]&feed=$matches[2]\";s:40:\"bake/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:60:\"index.php?taxonomy=cw_bake&term=$matches[1]&feed=$matches[2]\";s:21:\"bake/([^/]+)/embed/?$\";s:54:\"index.php?taxonomy=cw_bake&term=$matches[1]&embed=true\";s:33:\"bake/([^/]+)/page/?([0-9]{1,})/?$\";s:61:\"index.php?taxonomy=cw_bake&term=$matches[1]&paged=$matches[2]\";s:15:\"bake/([^/]+)/?$\";s:43:\"index.php?taxonomy=cw_bake&term=$matches[1]\";s:38:\"cw_booking/[^/]+/attachment/([^/]+)/?$\";s:32:\"index.php?attachment=$matches[1]\";s:48:\"cw_booking/[^/]+/attachment/([^/]+)/trackback/?$\";s:37:\"index.php?attachment=$matches[1]&tb=1\";s:68:\"cw_booking/[^/]+/attachment/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:63:\"cw_booking/[^/]+/attachment/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:63:\"cw_booking/[^/]+/attachment/([^/]+)/comment-page-([0-9]{1,})/?$\";s:50:\"index.php?attachment=$matches[1]&cpage=$matches[2]\";s:44:\"cw_booking/[^/]+/attachment/([^/]+)/embed/?$\";s:43:\"index.php?attachment=$matches[1]&embed=true\";s:27:\"cw_booking/([^/]+)/embed/?$\";s:43:\"index.php?cw_booking=$matches[1]&embed=true\";s:31:\"cw_booking/([^/]+)/trackback/?$\";s:37:\"index.php?cw_booking=$matches[1]&tb=1\";s:39:\"cw_booking/([^/]+)/page/?([0-9]{1,})/?$\";s:50:\"index.php?cw_booking=$matches[1]&paged=$matches[2]\";s:46:\"cw_booking/([^/]+)/comment-page-([0-9]{1,})/?$\";s:50:\"index.php?cw_booking=$matches[1]&cpage=$matches[2]\";s:47:\"cw_booking/([^/]+)/wc/file/transient(/(.*))?/?$\";s:62:\"index.php?cw_booking=$matches[1]&wc/file/transient=$matches[3]\";s:36:\"cw_booking/([^/]+)/wc-api(/(.*))?/?$\";s:51:\"index.php?cw_booking=$matches[1]&wc-api=$matches[3]\";s:53:\"cw_booking/[^/]+/([^/]+)/wc/file/transient(/(.*))?/?$\";s:62:\"index.php?attachment=$matches[1]&wc/file/transient=$matches[3]\";s:64:\"cw_booking/[^/]+/attachment/([^/]+)/wc/file/transient(/(.*))?/?$\";s:62:\"index.php?attachment=$matches[1]&wc/file/transient=$matches[3]\";s:42:\"cw_booking/[^/]+/([^/]+)/wc-api(/(.*))?/?$\";s:51:\"index.php?attachment=$matches[1]&wc-api=$matches[3]\";s:53:\"cw_booking/[^/]+/attachment/([^/]+)/wc-api(/(.*))?/?$\";s:51:\"index.php?attachment=$matches[1]&wc-api=$matches[3]\";s:35:\"cw_booking/([^/]+)(?:/([0-9]+))?/?$\";s:49:\"index.php?cw_booking=$matches[1]&page=$matches[2]\";s:27:\"cw_booking/[^/]+/([^/]+)/?$\";s:32:\"index.php?attachment=$matches[1]\";s:37:\"cw_booking/[^/]+/([^/]+)/trackback/?$\";s:37:\"index.php?attachment=$matches[1]&tb=1\";s:57:\"cw_booking/[^/]+/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:52:\"cw_booking/[^/]+/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:52:\"cw_booking/[^/]+/([^/]+)/comment-page-([0-9]{1,})/?$\";s:50:\"index.php?attachment=$matches[1]&cpage=$matches[2]\";s:33:\"cw_booking/[^/]+/([^/]+)/embed/?$\";s:43:\"index.php?attachment=$matches[1]&embed=true\";s:48:\".*wp-(atom|rdf|rss|rss2|feed|commentsrss2)\\.php$\";s:18:\"index.php?feed=old\";s:20:\".*wp-app\\.php(/.*)?$\";s:19:\"index.php?error=403\";s:18:\".*wp-register.php$\";s:23:\"index.php?register=true\";s:32:\"feed/(feed|rdf|rss|rss2|atom)/?$\";s:27:\"index.php?&feed=$matches[1]\";s:27:\"(feed|rdf|rss|rss2|atom)/?$\";s:27:\"index.php?&feed=$matches[1]\";s:8:\"embed/?$\";s:21:\"index.php?&embed=true\";s:20:\"page/?([0-9]{1,})/?$\";s:28:\"index.php?&paged=$matches[1]\";s:27:\"comment-page-([0-9]{1,})/?$\";s:39:\"index.php?&page_id=54&cpage=$matches[1]\";s:28:\"wc/file/transient(/(.*))?/?$\";s:40:\"index.php?&wc/file/transient=$matches[2]\";s:17:\"wc-api(/(.*))?/?$\";s:29:\"index.php?&wc-api=$matches[2]\";s:41:\"comments/feed/(feed|rdf|rss|rss2|atom)/?$\";s:42:\"index.php?&feed=$matches[1]&withcomments=1\";s:36:\"comments/(feed|rdf|rss|rss2|atom)/?$\";s:42:\"index.php?&feed=$matches[1]&withcomments=1\";s:17:\"comments/embed/?$\";s:21:\"index.php?&embed=true\";s:37:\"comments/wc/file/transient(/(.*))?/?$\";s:40:\"index.php?&wc/file/transient=$matches[2]\";s:26:\"comments/wc-api(/(.*))?/?$\";s:29:\"index.php?&wc-api=$matches[2]\";s:44:\"search/(.+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:40:\"index.php?s=$matches[1]&feed=$matches[2]\";s:39:\"search/(.+)/(feed|rdf|rss|rss2|atom)/?$\";s:40:\"index.php?s=$matches[1]&feed=$matches[2]\";s:20:\"search/(.+)/embed/?$\";s:34:\"index.php?s=$matches[1]&embed=true\";s:32:\"search/(.+)/page/?([0-9]{1,})/?$\";s:41:\"index.php?s=$matches[1]&paged=$matches[2]\";s:40:\"search/(.+)/wc/file/transient(/(.*))?/?$\";s:53:\"index.php?s=$matches[1]&wc/file/transient=$matches[3]\";s:29:\"search/(.+)/wc-api(/(.*))?/?$\";s:42:\"index.php?s=$matches[1]&wc-api=$matches[3]\";s:14:\"search/(.+)/?$\";s:23:\"index.php?s=$matches[1]\";s:47:\"author/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:50:\"index.php?author_name=$matches[1]&feed=$matches[2]\";s:42:\"author/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:50:\"index.php?author_name=$matches[1]&feed=$matches[2]\";s:23:\"author/([^/]+)/embed/?$\";s:44:\"index.php?author_name=$matches[1]&embed=true\";s:35:\"author/([^/]+)/page/?([0-9]{1,})/?$\";s:51:\"index.php?author_name=$matches[1]&paged=$matches[2]\";s:43:\"author/([^/]+)/wc/file/transient(/(.*))?/?$\";s:63:\"index.php?author_name=$matches[1]&wc/file/transient=$matches[3]\";s:32:\"author/([^/]+)/wc-api(/(.*))?/?$\";s:52:\"index.php?author_name=$matches[1]&wc-api=$matches[3]\";s:17:\"author/([^/]+)/?$\";s:33:\"index.php?author_name=$matches[1]\";s:69:\"([0-9]{4})/([0-9]{1,2})/([0-9]{1,2})/feed/(feed|rdf|rss|rss2|atom)/?$\";s:80:\"index.php?year=$matches[1]&monthnum=$matches[2]&day=$matches[3]&feed=$matches[4]\";s:64:\"([0-9]{4})/([0-9]{1,2})/([0-9]{1,2})/(feed|rdf|rss|rss2|atom)/?$\";s:80:\"index.php?year=$matches[1]&monthnum=$matches[2]&day=$matches[3]&feed=$matches[4]\";s:45:\"([0-9]{4})/([0-9]{1,2})/([0-9]{1,2})/embed/?$\";s:74:\"index.php?year=$matches[1]&monthnum=$matches[2]&day=$matches[3]&embed=true\";s:57:\"([0-9]{4})/([0-9]{1,2})/([0-9]{1,2})/page/?([0-9]{1,})/?$\";s:81:\"index.php?year=$matches[1]&monthnum=$matches[2]&day=$matches[3]&paged=$matches[4]\";s:65:\"([0-9]{4})/([0-9]{1,2})/([0-9]{1,2})/wc/file/transient(/(.*))?/?$\";s:93:\"index.php?year=$matches[1]&monthnum=$matches[2]&day=$matches[3]&wc/file/transient=$matches[5]\";s:54:\"([0-9]{4})/([0-9]{1,2})/([0-9]{1,2})/wc-api(/(.*))?/?$\";s:82:\"index.php?year=$matches[1]&monthnum=$matches[2]&day=$matches[3]&wc-api=$matches[5]\";s:39:\"([0-9]{4})/([0-9]{1,2})/([0-9]{1,2})/?$\";s:63:\"index.php?year=$matches[1]&monthnum=$matches[2]&day=$matches[3]\";s:56:\"([0-9]{4})/([0-9]{1,2})/feed/(feed|rdf|rss|rss2|atom)/?$\";s:64:\"index.php?year=$matches[1]&monthnum=$matches[2]&feed=$matches[3]\";s:51:\"([0-9]{4})/([0-9]{1,2})/(feed|rdf|rss|rss2|atom)/?$\";s:64:\"index.php?year=$matches[1]&monthnum=$matches[2]&feed=$matches[3]\";s:32:\"([0-9]{4})/([0-9]{1,2})/embed/?$\";s:58:\"index.php?year=$matches[1]&monthnum=$matches[2]&embed=true\";s:44:\"([0-9]{4})/([0-9]{1,2})/page/?([0-9]{1,})/?$\";s:65:\"index.php?year=$matches[1]&monthnum=$matches[2]&paged=$matches[3]\";s:52:\"([0-9]{4})/([0-9]{1,2})/wc/file/transient(/(.*))?/?$\";s:77:\"index.php?year=$matches[1]&monthnum=$matches[2]&wc/file/transient=$matches[4]\";s:41:\"([0-9]{4})/([0-9]{1,2})/wc-api(/(.*))?/?$\";s:66:\"index.php?year=$matches[1]&monthnum=$matches[2]&wc-api=$matches[4]\";s:26:\"([0-9]{4})/([0-9]{1,2})/?$\";s:47:\"index.php?year=$matches[1]&monthnum=$matches[2]\";s:43:\"([0-9]{4})/feed/(feed|rdf|rss|rss2|atom)/?$\";s:43:\"index.php?year=$matches[1]&feed=$matches[2]\";s:38:\"([0-9]{4})/(feed|rdf|rss|rss2|atom)/?$\";s:43:\"index.php?year=$matches[1]&feed=$matches[2]\";s:19:\"([0-9]{4})/embed/?$\";s:37:\"index.php?year=$matches[1]&embed=true\";s:31:\"([0-9]{4})/page/?([0-9]{1,})/?$\";s:44:\"index.php?year=$matches[1]&paged=$matches[2]\";s:39:\"([0-9]{4})/wc/file/transient(/(.*))?/?$\";s:56:\"index.php?year=$matches[1]&wc/file/transient=$matches[3]\";s:28:\"([0-9]{4})/wc-api(/(.*))?/?$\";s:45:\"index.php?year=$matches[1]&wc-api=$matches[3]\";s:13:\"([0-9]{4})/?$\";s:26:\"index.php?year=$matches[1]\";s:27:\".?.+?/attachment/([^/]+)/?$\";s:32:\"index.php?attachment=$matches[1]\";s:37:\".?.+?/attachment/([^/]+)/trackback/?$\";s:37:\"index.php?attachment=$matches[1]&tb=1\";s:57:\".?.+?/attachment/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:52:\".?.+?/attachment/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:52:\".?.+?/attachment/([^/]+)/comment-page-([0-9]{1,})/?$\";s:50:\"index.php?attachment=$matches[1]&cpage=$matches[2]\";s:33:\".?.+?/attachment/([^/]+)/embed/?$\";s:43:\"index.php?attachment=$matches[1]&embed=true\";s:16:\"(.?.+?)/embed/?$\";s:41:\"index.php?pagename=$matches[1]&embed=true\";s:20:\"(.?.+?)/trackback/?$\";s:35:\"index.php?pagename=$matches[1]&tb=1\";s:40:\"(.?.+?)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:47:\"index.php?pagename=$matches[1]&feed=$matches[2]\";s:35:\"(.?.+?)/(feed|rdf|rss|rss2|atom)/?$\";s:47:\"index.php?pagename=$matches[1]&feed=$matches[2]\";s:28:\"(.?.+?)/page/?([0-9]{1,})/?$\";s:48:\"index.php?pagename=$matches[1]&paged=$matches[2]\";s:35:\"(.?.+?)/comment-page-([0-9]{1,})/?$\";s:48:\"index.php?pagename=$matches[1]&cpage=$matches[2]\";s:36:\"(.?.+?)/wc/file/transient(/(.*))?/?$\";s:60:\"index.php?pagename=$matches[1]&wc/file/transient=$matches[3]\";s:25:\"(.?.+?)/wc-api(/(.*))?/?$\";s:49:\"index.php?pagename=$matches[1]&wc-api=$matches[3]\";s:28:\"(.?.+?)/order-pay(/(.*))?/?$\";s:52:\"index.php?pagename=$matches[1]&order-pay=$matches[3]\";s:33:\"(.?.+?)/order-received(/(.*))?/?$\";s:57:\"index.php?pagename=$matches[1]&order-received=$matches[3]\";s:25:\"(.?.+?)/orders(/(.*))?/?$\";s:49:\"index.php?pagename=$matches[1]&orders=$matches[3]\";s:29:\"(.?.+?)/view-order(/(.*))?/?$\";s:53:\"index.php?pagename=$matches[1]&view-order=$matches[3]\";s:28:\"(.?.+?)/downloads(/(.*))?/?$\";s:52:\"index.php?pagename=$matches[1]&downloads=$matches[3]\";s:31:\"(.?.+?)/edit-account(/(.*))?/?$\";s:55:\"index.php?pagename=$matches[1]&edit-account=$matches[3]\";s:31:\"(.?.+?)/edit-address(/(.*))?/?$\";s:55:\"index.php?pagename=$matches[1]&edit-address=$matches[3]\";s:34:\"(.?.+?)/payment-methods(/(.*))?/?$\";s:58:\"index.php?pagename=$matches[1]&payment-methods=$matches[3]\";s:32:\"(.?.+?)/lost-password(/(.*))?/?$\";s:56:\"index.php?pagename=$matches[1]&lost-password=$matches[3]\";s:34:\"(.?.+?)/customer-logout(/(.*))?/?$\";s:58:\"index.php?pagename=$matches[1]&customer-logout=$matches[3]\";s:37:\"(.?.+?)/add-payment-method(/(.*))?/?$\";s:61:\"index.php?pagename=$matches[1]&add-payment-method=$matches[3]\";s:40:\"(.?.+?)/delete-payment-method(/(.*))?/?$\";s:64:\"index.php?pagename=$matches[1]&delete-payment-method=$matches[3]\";s:45:\"(.?.+?)/set-default-payment-method(/(.*))?/?$\";s:69:\"index.php?pagename=$matches[1]&set-default-payment-method=$matches[3]\";s:42:\".?.+?/([^/]+)/wc/file/transient(/(.*))?/?$\";s:62:\"index.php?attachment=$matches[1]&wc/file/transient=$matches[3]\";s:53:\".?.+?/attachment/([^/]+)/wc/file/transient(/(.*))?/?$\";s:62:\"index.php?attachment=$matches[1]&wc/file/transient=$matches[3]\";s:31:\".?.+?/([^/]+)/wc-api(/(.*))?/?$\";s:51:\"index.php?attachment=$matches[1]&wc-api=$matches[3]\";s:42:\".?.+?/attachment/([^/]+)/wc-api(/(.*))?/?$\";s:51:\"index.php?attachment=$matches[1]&wc-api=$matches[3]\";s:24:\"(.?.+?)(?:/([0-9]+))?/?$\";s:47:\"index.php?pagename=$matches[1]&page=$matches[2]\";s:27:\"[^/]+/attachment/([^/]+)/?$\";s:32:\"index.php?attachment=$matches[1]\";s:37:\"[^/]+/attachment/([^/]+)/trackback/?$\";s:37:\"index.php?attachment=$matches[1]&tb=1\";s:57:\"[^/]+/attachment/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:52:\"[^/]+/attachment/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:52:\"[^/]+/attachment/([^/]+)/comment-page-([0-9]{1,})/?$\";s:50:\"index.php?attachment=$matches[1]&cpage=$matches[2]\";s:33:\"[^/]+/attachment/([^/]+)/embed/?$\";s:43:\"index.php?attachment=$matches[1]&embed=true\";s:16:\"([^/]+)/embed/?$\";s:37:\"index.php?name=$matches[1]&embed=true\";s:20:\"([^/]+)/trackback/?$\";s:31:\"index.php?name=$matches[1]&tb=1\";s:40:\"([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:43:\"index.php?name=$matches[1]&feed=$matches[2]\";s:35:\"([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:43:\"index.php?name=$matches[1]&feed=$matches[2]\";s:28:\"([^/]+)/page/?([0-9]{1,})/?$\";s:44:\"index.php?name=$matches[1]&paged=$matches[2]\";s:35:\"([^/]+)/comment-page-([0-9]{1,})/?$\";s:44:\"index.php?name=$matches[1]&cpage=$matches[2]\";s:36:\"([^/]+)/wc/file/transient(/(.*))?/?$\";s:56:\"index.php?name=$matches[1]&wc/file/transient=$matches[3]\";s:25:\"([^/]+)/wc-api(/(.*))?/?$\";s:45:\"index.php?name=$matches[1]&wc-api=$matches[3]\";s:42:\"[^/]+/([^/]+)/wc/file/transient(/(.*))?/?$\";s:62:\"index.php?attachment=$matches[1]&wc/file/transient=$matches[3]\";s:53:\"[^/]+/attachment/([^/]+)/wc/file/transient(/(.*))?/?$\";s:62:\"index.php?attachment=$matches[1]&wc/file/transient=$matches[3]\";s:31:\"[^/]+/([^/]+)/wc-api(/(.*))?/?$\";s:51:\"index.php?attachment=$matches[1]&wc-api=$matches[3]\";s:42:\"[^/]+/attachment/([^/]+)/wc-api(/(.*))?/?$\";s:51:\"index.php?attachment=$matches[1]&wc-api=$matches[3]\";s:24:\"([^/]+)(?:/([0-9]+))?/?$\";s:43:\"index.php?name=$matches[1]&page=$matches[2]\";s:16:\"[^/]+/([^/]+)/?$\";s:32:\"index.php?attachment=$matches[1]\";s:26:\"[^/]+/([^/]+)/trackback/?$\";s:37:\"index.php?attachment=$matches[1]&tb=1\";s:46:\"[^/]+/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:41:\"[^/]+/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:41:\"[^/]+/([^/]+)/comment-page-([0-9]{1,})/?$\";s:50:\"index.php?attachment=$matches[1]&cpage=$matches[2]\";s:22:\"[^/]+/([^/]+)/embed/?$\";s:43:\"index.php?attachment=$matches[1]&embed=true\";}','on'),(31,'hack_file','0','on'),(32,'blog_charset','UTF-8','on'),(33,'moderation_keys','','off'),(34,'active_plugins','a:2:{i:0;s:37:\"crumbwright-core/crumbwright-core.php\";i:1;s:27:\"woocommerce/woocommerce.php\";}','on'),(35,'category_base','','on'),(36,'ping_sites','https://rpc.pingomatic.com/','on'),(37,'comment_max_links','2','on'),(38,'gmt_offset','0','on'),(39,'default_email_category','1','on'),(40,'recently_edited','','off'),(41,'template','crumbwright','on'),(42,'stylesheet','crumbwright','on'),(43,'comment_registration','0','on'),(44,'html_type','text/html','on'),(45,'use_trackback','0','on'),(46,'default_role','subscriber','on'),(47,'db_version','61833','on'),(48,'uploads_use_yearmonth_folders','1','on'),(49,'upload_path','','on'),(50,'blog_public','0','on'),(51,'default_link_category','2','on'),(52,'show_on_front','page','on'),(53,'tag_base','','on'),(54,'show_avatars','1','on'),(55,'avatar_rating','G','on'),(56,'upload_url_path','','on'),(57,'thumbnail_size_w','150','on'),(58,'thumbnail_size_h','150','on'),(59,'thumbnail_crop','1','on'),(60,'medium_size_w','300','on'),(61,'medium_size_h','300','on'),(62,'avatar_default','mystery','on'),(63,'large_size_w','1024','on'),(64,'large_size_h','1024','on'),(65,'image_default_link_type','none','on'),(66,'image_default_size','','on'),(67,'image_default_align','','on'),(68,'close_comments_for_old_posts','0','on'),(69,'close_comments_days_old','14','on'),(70,'thread_comments','1','on'),(71,'thread_comments_depth','5','on'),(72,'page_comments','0','on'),(73,'comments_per_page','50','on'),(74,'default_comments_page','newest','on'),(75,'comment_order','asc','on'),(76,'sticky_posts','a:0:{}','on'),(77,'widget_categories','a:0:{}','on'),(78,'widget_text','a:0:{}','on'),(79,'widget_rss','a:0:{}','on'),(80,'uninstall_plugins','a:0:{}','off'),(81,'timezone_string','','on'),(82,'page_for_posts','55','on'),(83,'page_on_front','54','on'),(84,'default_post_format','0','on'),(85,'link_manager_enabled','0','on'),(86,'finished_splitting_shared_terms','1','on'),(87,'site_icon','0','on'),(88,'medium_large_size_w','768','on'),(89,'medium_large_size_h','0','on'),(90,'wp_page_for_privacy_policy','3','on'),(91,'show_comments_cookies_opt_in','1','on'),(92,'admin_email_lifespan','1810307583','on'),(93,'disallowed_keys','','off'),(94,'comment_previously_approved','1','on'),(95,'auto_plugin_theme_update_emails','a:0:{}','off'),(96,'auto_update_core_dev','enabled','on'),(97,'auto_update_core_minor','enabled','on'),(98,'auto_update_core_major','enabled','on'),(99,'wp_force_deactivated_plugins','a:0:{}','on'),(100,'wp_attachment_pages_enabled','0','on'),(101,'wp_notes_notify','1','on'),(102,'initial_db_version','61833','on'),(103,'wp_user_roles','a:7:{s:13:\"administrator\";a:2:{s:4:\"name\";s:13:\"Administrator\";s:12:\"capabilities\";a:115:{s:13:\"switch_themes\";b:1;s:11:\"edit_themes\";b:1;s:16:\"activate_plugins\";b:1;s:12:\"edit_plugins\";b:1;s:10:\"edit_users\";b:1;s:10:\"edit_files\";b:1;s:14:\"manage_options\";b:1;s:17:\"moderate_comments\";b:1;s:17:\"manage_categories\";b:1;s:12:\"manage_links\";b:1;s:12:\"upload_files\";b:1;s:6:\"import\";b:1;s:15:\"unfiltered_html\";b:1;s:10:\"edit_posts\";b:1;s:17:\"edit_others_posts\";b:1;s:20:\"edit_published_posts\";b:1;s:13:\"publish_posts\";b:1;s:10:\"edit_pages\";b:1;s:4:\"read\";b:1;s:8:\"level_10\";b:1;s:7:\"level_9\";b:1;s:7:\"level_8\";b:1;s:7:\"level_7\";b:1;s:7:\"level_6\";b:1;s:7:\"level_5\";b:1;s:7:\"level_4\";b:1;s:7:\"level_3\";b:1;s:7:\"level_2\";b:1;s:7:\"level_1\";b:1;s:7:\"level_0\";b:1;s:17:\"edit_others_pages\";b:1;s:20:\"edit_published_pages\";b:1;s:13:\"publish_pages\";b:1;s:12:\"delete_pages\";b:1;s:19:\"delete_others_pages\";b:1;s:22:\"delete_published_pages\";b:1;s:12:\"delete_posts\";b:1;s:19:\"delete_others_posts\";b:1;s:22:\"delete_published_posts\";b:1;s:20:\"delete_private_posts\";b:1;s:18:\"edit_private_posts\";b:1;s:18:\"read_private_posts\";b:1;s:20:\"delete_private_pages\";b:1;s:18:\"edit_private_pages\";b:1;s:18:\"read_private_pages\";b:1;s:12:\"delete_users\";b:1;s:12:\"create_users\";b:1;s:17:\"unfiltered_upload\";b:1;s:14:\"edit_dashboard\";b:1;s:14:\"update_plugins\";b:1;s:14:\"delete_plugins\";b:1;s:15:\"install_plugins\";b:1;s:13:\"update_themes\";b:1;s:14:\"install_themes\";b:1;s:11:\"update_core\";b:1;s:10:\"list_users\";b:1;s:12:\"remove_users\";b:1;s:13:\"promote_users\";b:1;s:18:\"edit_theme_options\";b:1;s:13:\"delete_themes\";b:1;s:6:\"export\";b:1;s:18:\"manage_woocommerce\";b:1;s:16:\"create_customers\";b:1;s:24:\"view_woocommerce_reports\";b:1;s:12:\"edit_product\";b:1;s:12:\"read_product\";b:1;s:14:\"delete_product\";b:1;s:13:\"edit_products\";b:1;s:20:\"edit_others_products\";b:1;s:16:\"publish_products\";b:1;s:21:\"read_private_products\";b:1;s:15:\"delete_products\";b:1;s:23:\"delete_private_products\";b:1;s:25:\"delete_published_products\";b:1;s:22:\"delete_others_products\";b:1;s:21:\"edit_private_products\";b:1;s:23:\"edit_published_products\";b:1;s:20:\"manage_product_terms\";b:1;s:18:\"edit_product_terms\";b:1;s:20:\"delete_product_terms\";b:1;s:20:\"assign_product_terms\";b:1;s:15:\"edit_shop_order\";b:1;s:15:\"read_shop_order\";b:1;s:17:\"delete_shop_order\";b:1;s:16:\"edit_shop_orders\";b:1;s:23:\"edit_others_shop_orders\";b:1;s:19:\"publish_shop_orders\";b:1;s:24:\"read_private_shop_orders\";b:1;s:18:\"delete_shop_orders\";b:1;s:26:\"delete_private_shop_orders\";b:1;s:28:\"delete_published_shop_orders\";b:1;s:25:\"delete_others_shop_orders\";b:1;s:24:\"edit_private_shop_orders\";b:1;s:26:\"edit_published_shop_orders\";b:1;s:23:\"manage_shop_order_terms\";b:1;s:21:\"edit_shop_order_terms\";b:1;s:23:\"delete_shop_order_terms\";b:1;s:23:\"assign_shop_order_terms\";b:1;s:16:\"edit_shop_coupon\";b:1;s:16:\"read_shop_coupon\";b:1;s:18:\"delete_shop_coupon\";b:1;s:17:\"edit_shop_coupons\";b:1;s:24:\"edit_others_shop_coupons\";b:1;s:20:\"publish_shop_coupons\";b:1;s:25:\"read_private_shop_coupons\";b:1;s:19:\"delete_shop_coupons\";b:1;s:27:\"delete_private_shop_coupons\";b:1;s:29:\"delete_published_shop_coupons\";b:1;s:26:\"delete_others_shop_coupons\";b:1;s:25:\"edit_private_shop_coupons\";b:1;s:27:\"edit_published_shop_coupons\";b:1;s:24:\"manage_shop_coupon_terms\";b:1;s:22:\"edit_shop_coupon_terms\";b:1;s:24:\"delete_shop_coupon_terms\";b:1;s:24:\"assign_shop_coupon_terms\";b:1;}}s:6:\"editor\";a:2:{s:4:\"name\";s:6:\"Editor\";s:12:\"capabilities\";a:34:{s:17:\"moderate_comments\";b:1;s:17:\"manage_categories\";b:1;s:12:\"manage_links\";b:1;s:12:\"upload_files\";b:1;s:15:\"unfiltered_html\";b:1;s:10:\"edit_posts\";b:1;s:17:\"edit_others_posts\";b:1;s:20:\"edit_published_posts\";b:1;s:13:\"publish_posts\";b:1;s:10:\"edit_pages\";b:1;s:4:\"read\";b:1;s:7:\"level_7\";b:1;s:7:\"level_6\";b:1;s:7:\"level_5\";b:1;s:7:\"level_4\";b:1;s:7:\"level_3\";b:1;s:7:\"level_2\";b:1;s:7:\"level_1\";b:1;s:7:\"level_0\";b:1;s:17:\"edit_others_pages\";b:1;s:20:\"edit_published_pages\";b:1;s:13:\"publish_pages\";b:1;s:12:\"delete_pages\";b:1;s:19:\"delete_others_pages\";b:1;s:22:\"delete_published_pages\";b:1;s:12:\"delete_posts\";b:1;s:19:\"delete_others_posts\";b:1;s:22:\"delete_published_posts\";b:1;s:20:\"delete_private_posts\";b:1;s:18:\"edit_private_posts\";b:1;s:18:\"read_private_posts\";b:1;s:20:\"delete_private_pages\";b:1;s:18:\"edit_private_pages\";b:1;s:18:\"read_private_pages\";b:1;}}s:6:\"author\";a:2:{s:4:\"name\";s:6:\"Author\";s:12:\"capabilities\";a:10:{s:12:\"upload_files\";b:1;s:10:\"edit_posts\";b:1;s:20:\"edit_published_posts\";b:1;s:13:\"publish_posts\";b:1;s:4:\"read\";b:1;s:7:\"level_2\";b:1;s:7:\"level_1\";b:1;s:7:\"level_0\";b:1;s:12:\"delete_posts\";b:1;s:22:\"delete_published_posts\";b:1;}}s:11:\"contributor\";a:2:{s:4:\"name\";s:11:\"Contributor\";s:12:\"capabilities\";a:5:{s:10:\"edit_posts\";b:1;s:4:\"read\";b:1;s:7:\"level_1\";b:1;s:7:\"level_0\";b:1;s:12:\"delete_posts\";b:1;}}s:10:\"subscriber\";a:2:{s:4:\"name\";s:10:\"Subscriber\";s:12:\"capabilities\";a:2:{s:4:\"read\";b:1;s:7:\"level_0\";b:1;}}s:8:\"customer\";a:2:{s:4:\"name\";s:8:\"Customer\";s:12:\"capabilities\";a:1:{s:4:\"read\";b:1;}}s:12:\"shop_manager\";a:2:{s:4:\"name\";s:12:\"Shop manager\";s:12:\"capabilities\";a:93:{s:7:\"level_9\";b:1;s:7:\"level_8\";b:1;s:7:\"level_7\";b:1;s:7:\"level_6\";b:1;s:7:\"level_5\";b:1;s:7:\"level_4\";b:1;s:7:\"level_3\";b:1;s:7:\"level_2\";b:1;s:7:\"level_1\";b:1;s:7:\"level_0\";b:1;s:4:\"read\";b:1;s:18:\"read_private_pages\";b:1;s:18:\"read_private_posts\";b:1;s:10:\"edit_posts\";b:1;s:10:\"edit_pages\";b:1;s:20:\"edit_published_posts\";b:1;s:20:\"edit_published_pages\";b:1;s:18:\"edit_private_pages\";b:1;s:18:\"edit_private_posts\";b:1;s:17:\"edit_others_posts\";b:1;s:17:\"edit_others_pages\";b:1;s:13:\"publish_posts\";b:1;s:13:\"publish_pages\";b:1;s:12:\"delete_posts\";b:1;s:12:\"delete_pages\";b:1;s:20:\"delete_private_pages\";b:1;s:20:\"delete_private_posts\";b:1;s:22:\"delete_published_pages\";b:1;s:22:\"delete_published_posts\";b:1;s:19:\"delete_others_posts\";b:1;s:19:\"delete_others_pages\";b:1;s:17:\"manage_categories\";b:1;s:12:\"manage_links\";b:1;s:17:\"moderate_comments\";b:1;s:12:\"upload_files\";b:1;s:6:\"export\";b:1;s:6:\"import\";b:1;s:10:\"list_users\";b:1;s:18:\"edit_theme_options\";b:1;s:18:\"manage_woocommerce\";b:1;s:16:\"create_customers\";b:1;s:24:\"view_woocommerce_reports\";b:1;s:12:\"edit_product\";b:1;s:12:\"read_product\";b:1;s:14:\"delete_product\";b:1;s:13:\"edit_products\";b:1;s:20:\"edit_others_products\";b:1;s:16:\"publish_products\";b:1;s:21:\"read_private_products\";b:1;s:15:\"delete_products\";b:1;s:23:\"delete_private_products\";b:1;s:25:\"delete_published_products\";b:1;s:22:\"delete_others_products\";b:1;s:21:\"edit_private_products\";b:1;s:23:\"edit_published_products\";b:1;s:20:\"manage_product_terms\";b:1;s:18:\"edit_product_terms\";b:1;s:20:\"delete_product_terms\";b:1;s:20:\"assign_product_terms\";b:1;s:15:\"edit_shop_order\";b:1;s:15:\"read_shop_order\";b:1;s:17:\"delete_shop_order\";b:1;s:16:\"edit_shop_orders\";b:1;s:23:\"edit_others_shop_orders\";b:1;s:19:\"publish_shop_orders\";b:1;s:24:\"read_private_shop_orders\";b:1;s:18:\"delete_shop_orders\";b:1;s:26:\"delete_private_shop_orders\";b:1;s:28:\"delete_published_shop_orders\";b:1;s:25:\"delete_others_shop_orders\";b:1;s:24:\"edit_private_shop_orders\";b:1;s:26:\"edit_published_shop_orders\";b:1;s:23:\"manage_shop_order_terms\";b:1;s:21:\"edit_shop_order_terms\";b:1;s:23:\"delete_shop_order_terms\";b:1;s:23:\"assign_shop_order_terms\";b:1;s:16:\"edit_shop_coupon\";b:1;s:16:\"read_shop_coupon\";b:1;s:18:\"delete_shop_coupon\";b:1;s:17:\"edit_shop_coupons\";b:1;s:24:\"edit_others_shop_coupons\";b:1;s:20:\"publish_shop_coupons\";b:1;s:25:\"read_private_shop_coupons\";b:1;s:19:\"delete_shop_coupons\";b:1;s:27:\"delete_private_shop_coupons\";b:1;s:29:\"delete_published_shop_coupons\";b:1;s:26:\"delete_others_shop_coupons\";b:1;s:25:\"edit_private_shop_coupons\";b:1;s:27:\"edit_published_shop_coupons\";b:1;s:24:\"manage_shop_coupon_terms\";b:1;s:22:\"edit_shop_coupon_terms\";b:1;s:24:\"delete_shop_coupon_terms\";b:1;s:24:\"assign_shop_coupon_terms\";b:1;}}}','on'),(104,'fresh_site','0','off'),(105,'user_count','1','off'),(106,'widget_block','a:6:{i:2;a:1:{s:7:\"content\";s:19:\"<!-- wp:search /-->\";}i:3;a:1:{s:7:\"content\";s:154:\"<!-- wp:group --><div class=\"wp-block-group\"><!-- wp:heading --><h2>Recent Posts</h2><!-- /wp:heading --><!-- wp:latest-posts /--></div><!-- /wp:group -->\";}i:4;a:1:{s:7:\"content\";s:227:\"<!-- wp:group --><div class=\"wp-block-group\"><!-- wp:heading --><h2>Recent Comments</h2><!-- /wp:heading --><!-- wp:latest-comments {\"displayAvatar\":false,\"displayDate\":false,\"displayExcerpt\":false} /--></div><!-- /wp:group -->\";}i:5;a:1:{s:7:\"content\";s:146:\"<!-- wp:group --><div class=\"wp-block-group\"><!-- wp:heading --><h2>Archives</h2><!-- /wp:heading --><!-- wp:archives /--></div><!-- /wp:group -->\";}i:6;a:1:{s:7:\"content\";s:150:\"<!-- wp:group --><div class=\"wp-block-group\"><!-- wp:heading --><h2>Categories</h2><!-- /wp:heading --><!-- wp:categories /--></div><!-- /wp:group -->\";}s:12:\"_multiwidget\";i:1;}','auto'),(107,'sidebars_widgets','a:3:{s:19:\"wp_inactive_widgets\";a:5:{i:0;s:7:\"block-2\";i:1;s:7:\"block-3\";i:2;s:7:\"block-4\";i:3;s:7:\"block-5\";i:4;s:7:\"block-6\";}s:12:\"shop-filters\";a:0:{}s:13:\"array_version\";i:3;}','auto'),(111,'widget_media_audio','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(112,'widget_media_image','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(113,'widget_media_gallery','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(114,'widget_media_video','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(115,'widget_meta','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(116,'widget_search','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(117,'widget_recent-posts','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(118,'widget_recent-comments','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(119,'widget_tag_cloud','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(120,'widget_nav_menu','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(121,'widget_custom_html','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(122,'_transient_wp_core_block_css_files','a:2:{s:7:\"version\";s:5:\"7.1.4\";s:5:\"files\";a:624:{i:0;s:31:\"accordion-heading/style-rtl.css\";i:1;s:35:\"accordion-heading/style-rtl.min.css\";i:2;s:27:\"accordion-heading/style.css\";i:3;s:31:\"accordion-heading/style.min.css\";i:4;s:28:\"accordion-item/style-rtl.css\";i:5;s:32:\"accordion-item/style-rtl.min.css\";i:6;s:24:\"accordion-item/style.css\";i:7;s:28:\"accordion-item/style.min.css\";i:8;s:29:\"accordion-panel/style-rtl.css\";i:9;s:33:\"accordion-panel/style-rtl.min.css\";i:10;s:25:\"accordion-panel/style.css\";i:11;s:29:\"accordion-panel/style.min.css\";i:12;s:23:\"accordion/style-rtl.css\";i:13;s:27:\"accordion/style-rtl.min.css\";i:14;s:19:\"accordion/style.css\";i:15;s:23:\"accordion/style.min.css\";i:16;s:22:\"archives/style-rtl.css\";i:17;s:26:\"archives/style-rtl.min.css\";i:18;s:18:\"archives/style.css\";i:19;s:22:\"archives/style.min.css\";i:20;s:20:\"audio/editor-rtl.css\";i:21;s:24:\"audio/editor-rtl.min.css\";i:22;s:16:\"audio/editor.css\";i:23;s:20:\"audio/editor.min.css\";i:24;s:19:\"audio/style-rtl.css\";i:25;s:23:\"audio/style-rtl.min.css\";i:26;s:15:\"audio/style.css\";i:27;s:19:\"audio/style.min.css\";i:28;s:19:\"audio/theme-rtl.css\";i:29;s:23:\"audio/theme-rtl.min.css\";i:30;s:15:\"audio/theme.css\";i:31;s:19:\"audio/theme.min.css\";i:32;s:21:\"avatar/editor-rtl.css\";i:33;s:25:\"avatar/editor-rtl.min.css\";i:34;s:17:\"avatar/editor.css\";i:35;s:21:\"avatar/editor.min.css\";i:36;s:20:\"avatar/style-rtl.css\";i:37;s:24:\"avatar/style-rtl.min.css\";i:38;s:16:\"avatar/style.css\";i:39;s:20:\"avatar/style.min.css\";i:40;s:25:\"breadcrumbs/style-rtl.css\";i:41;s:29:\"breadcrumbs/style-rtl.min.css\";i:42;s:21:\"breadcrumbs/style.css\";i:43;s:25:\"breadcrumbs/style.min.css\";i:44;s:21:\"button/editor-rtl.css\";i:45;s:25:\"button/editor-rtl.min.css\";i:46;s:17:\"button/editor.css\";i:47;s:21:\"button/editor.min.css\";i:48;s:20:\"button/style-rtl.css\";i:49;s:24:\"button/style-rtl.min.css\";i:50;s:16:\"button/style.css\";i:51;s:20:\"button/style.min.css\";i:52;s:22:\"buttons/editor-rtl.css\";i:53;s:26:\"buttons/editor-rtl.min.css\";i:54;s:18:\"buttons/editor.css\";i:55;s:22:\"buttons/editor.min.css\";i:56;s:21:\"buttons/style-rtl.css\";i:57;s:25:\"buttons/style-rtl.min.css\";i:58;s:17:\"buttons/style.css\";i:59;s:21:\"buttons/style.min.css\";i:60;s:22:\"calendar/style-rtl.css\";i:61;s:26:\"calendar/style-rtl.min.css\";i:62;s:18:\"calendar/style.css\";i:63;s:22:\"calendar/style.min.css\";i:64;s:25:\"categories/editor-rtl.css\";i:65;s:29:\"categories/editor-rtl.min.css\";i:66;s:21:\"categories/editor.css\";i:67;s:25:\"categories/editor.min.css\";i:68;s:24:\"categories/style-rtl.css\";i:69;s:28:\"categories/style-rtl.min.css\";i:70;s:20:\"categories/style.css\";i:71;s:24:\"categories/style.min.css\";i:72;s:19:\"code/editor-rtl.css\";i:73;s:23:\"code/editor-rtl.min.css\";i:74;s:15:\"code/editor.css\";i:75;s:19:\"code/editor.min.css\";i:76;s:18:\"code/style-rtl.css\";i:77;s:22:\"code/style-rtl.min.css\";i:78;s:14:\"code/style.css\";i:79;s:18:\"code/style.min.css\";i:80;s:18:\"code/theme-rtl.css\";i:81;s:22:\"code/theme-rtl.min.css\";i:82;s:14:\"code/theme.css\";i:83;s:18:\"code/theme.min.css\";i:84;s:22:\"columns/editor-rtl.css\";i:85;s:26:\"columns/editor-rtl.min.css\";i:86;s:18:\"columns/editor.css\";i:87;s:22:\"columns/editor.min.css\";i:88;s:21:\"columns/style-rtl.css\";i:89;s:25:\"columns/style-rtl.min.css\";i:90;s:17:\"columns/style.css\";i:91;s:21:\"columns/style.min.css\";i:92;s:33:\"comment-author-name/style-rtl.css\";i:93;s:37:\"comment-author-name/style-rtl.min.css\";i:94;s:29:\"comment-author-name/style.css\";i:95;s:33:\"comment-author-name/style.min.css\";i:96;s:29:\"comment-content/style-rtl.css\";i:97;s:33:\"comment-content/style-rtl.min.css\";i:98;s:25:\"comment-content/style.css\";i:99;s:29:\"comment-content/style.min.css\";i:100;s:26:\"comment-date/style-rtl.css\";i:101;s:30:\"comment-date/style-rtl.min.css\";i:102;s:22:\"comment-date/style.css\";i:103;s:26:\"comment-date/style.min.css\";i:104;s:31:\"comment-edit-link/style-rtl.css\";i:105;s:35:\"comment-edit-link/style-rtl.min.css\";i:106;s:27:\"comment-edit-link/style.css\";i:107;s:31:\"comment-edit-link/style.min.css\";i:108;s:32:\"comment-reply-link/style-rtl.css\";i:109;s:36:\"comment-reply-link/style-rtl.min.css\";i:110;s:28:\"comment-reply-link/style.css\";i:111;s:32:\"comment-reply-link/style.min.css\";i:112;s:30:\"comment-template/style-rtl.css\";i:113;s:34:\"comment-template/style-rtl.min.css\";i:114;s:26:\"comment-template/style.css\";i:115;s:30:\"comment-template/style.min.css\";i:116;s:42:\"comments-pagination-numbers/editor-rtl.css\";i:117;s:46:\"comments-pagination-numbers/editor-rtl.min.css\";i:118;s:38:\"comments-pagination-numbers/editor.css\";i:119;s:42:\"comments-pagination-numbers/editor.min.css\";i:120;s:34:\"comments-pagination/editor-rtl.css\";i:121;s:38:\"comments-pagination/editor-rtl.min.css\";i:122;s:30:\"comments-pagination/editor.css\";i:123;s:34:\"comments-pagination/editor.min.css\";i:124;s:33:\"comments-pagination/style-rtl.css\";i:125;s:37:\"comments-pagination/style-rtl.min.css\";i:126;s:29:\"comments-pagination/style.css\";i:127;s:33:\"comments-pagination/style.min.css\";i:128;s:29:\"comments-title/editor-rtl.css\";i:129;s:33:\"comments-title/editor-rtl.min.css\";i:130;s:25:\"comments-title/editor.css\";i:131;s:29:\"comments-title/editor.min.css\";i:132;s:23:\"comments/editor-rtl.css\";i:133;s:27:\"comments/editor-rtl.min.css\";i:134;s:19:\"comments/editor.css\";i:135;s:23:\"comments/editor.min.css\";i:136;s:22:\"comments/style-rtl.css\";i:137;s:26:\"comments/style-rtl.min.css\";i:138;s:18:\"comments/style.css\";i:139;s:22:\"comments/style.min.css\";i:140;s:20:\"cover/editor-rtl.css\";i:141;s:24:\"cover/editor-rtl.min.css\";i:142;s:16:\"cover/editor.css\";i:143;s:20:\"cover/editor.min.css\";i:144;s:19:\"cover/style-rtl.css\";i:145;s:23:\"cover/style-rtl.min.css\";i:146;s:15:\"cover/style.css\";i:147;s:19:\"cover/style.min.css\";i:148;s:22:\"details/editor-rtl.css\";i:149;s:26:\"details/editor-rtl.min.css\";i:150;s:18:\"details/editor.css\";i:151;s:22:\"details/editor.min.css\";i:152;s:21:\"details/style-rtl.css\";i:153;s:25:\"details/style-rtl.min.css\";i:154;s:17:\"details/style.css\";i:155;s:21:\"details/style.min.css\";i:156;s:20:\"embed/editor-rtl.css\";i:157;s:24:\"embed/editor-rtl.min.css\";i:158;s:16:\"embed/editor.css\";i:159;s:20:\"embed/editor.min.css\";i:160;s:19:\"embed/style-rtl.css\";i:161;s:23:\"embed/style-rtl.min.css\";i:162;s:15:\"embed/style.css\";i:163;s:19:\"embed/style.min.css\";i:164;s:19:\"embed/theme-rtl.css\";i:165;s:23:\"embed/theme-rtl.min.css\";i:166;s:15:\"embed/theme.css\";i:167;s:19:\"embed/theme.min.css\";i:168;s:19:\"file/editor-rtl.css\";i:169;s:23:\"file/editor-rtl.min.css\";i:170;s:15:\"file/editor.css\";i:171;s:19:\"file/editor.min.css\";i:172;s:18:\"file/style-rtl.css\";i:173;s:22:\"file/style-rtl.min.css\";i:174;s:14:\"file/style.css\";i:175;s:18:\"file/style.min.css\";i:176;s:23:\"footnotes/style-rtl.css\";i:177;s:27:\"footnotes/style-rtl.min.css\";i:178;s:19:\"footnotes/style.css\";i:179;s:23:\"footnotes/style.min.css\";i:180;s:23:\"freeform/editor-rtl.css\";i:181;s:27:\"freeform/editor-rtl.min.css\";i:182;s:19:\"freeform/editor.css\";i:183;s:23:\"freeform/editor.min.css\";i:184;s:22:\"gallery/editor-rtl.css\";i:185;s:26:\"gallery/editor-rtl.min.css\";i:186;s:18:\"gallery/editor.css\";i:187;s:22:\"gallery/editor.min.css\";i:188;s:21:\"gallery/style-rtl.css\";i:189;s:25:\"gallery/style-rtl.min.css\";i:190;s:17:\"gallery/style.css\";i:191;s:21:\"gallery/style.min.css\";i:192;s:21:\"gallery/theme-rtl.css\";i:193;s:25:\"gallery/theme-rtl.min.css\";i:194;s:17:\"gallery/theme.css\";i:195;s:21:\"gallery/theme.min.css\";i:196;s:20:\"group/editor-rtl.css\";i:197;s:24:\"group/editor-rtl.min.css\";i:198;s:16:\"group/editor.css\";i:199;s:20:\"group/editor.min.css\";i:200;s:19:\"group/style-rtl.css\";i:201;s:23:\"group/style-rtl.min.css\";i:202;s:15:\"group/style.css\";i:203;s:19:\"group/style.min.css\";i:204;s:19:\"group/theme-rtl.css\";i:205;s:23:\"group/theme-rtl.min.css\";i:206;s:15:\"group/theme.css\";i:207;s:19:\"group/theme.min.css\";i:208;s:21:\"heading/style-rtl.css\";i:209;s:25:\"heading/style-rtl.min.css\";i:210;s:17:\"heading/style.css\";i:211;s:21:\"heading/style.min.css\";i:212;s:19:\"html/editor-rtl.css\";i:213;s:23:\"html/editor-rtl.min.css\";i:214;s:15:\"html/editor.css\";i:215;s:19:\"html/editor.min.css\";i:216;s:19:\"icon/editor-rtl.css\";i:217;s:23:\"icon/editor-rtl.min.css\";i:218;s:15:\"icon/editor.css\";i:219;s:19:\"icon/editor.min.css\";i:220;s:18:\"icon/style-rtl.css\";i:221;s:22:\"icon/style-rtl.min.css\";i:222;s:14:\"icon/style.css\";i:223;s:18:\"icon/style.min.css\";i:224;s:20:\"image/editor-rtl.css\";i:225;s:24:\"image/editor-rtl.min.css\";i:226;s:16:\"image/editor.css\";i:227;s:20:\"image/editor.min.css\";i:228;s:19:\"image/style-rtl.css\";i:229;s:23:\"image/style-rtl.min.css\";i:230;s:15:\"image/style.css\";i:231;s:19:\"image/style.min.css\";i:232;s:19:\"image/theme-rtl.css\";i:233;s:23:\"image/theme-rtl.min.css\";i:234;s:15:\"image/theme.css\";i:235;s:19:\"image/theme.min.css\";i:236;s:29:\"latest-comments/style-rtl.css\";i:237;s:33:\"latest-comments/style-rtl.min.css\";i:238;s:25:\"latest-comments/style.css\";i:239;s:29:\"latest-comments/style.min.css\";i:240;s:27:\"latest-posts/editor-rtl.css\";i:241;s:31:\"latest-posts/editor-rtl.min.css\";i:242;s:23:\"latest-posts/editor.css\";i:243;s:27:\"latest-posts/editor.min.css\";i:244;s:26:\"latest-posts/style-rtl.css\";i:245;s:30:\"latest-posts/style-rtl.min.css\";i:246;s:22:\"latest-posts/style.css\";i:247;s:26:\"latest-posts/style.min.css\";i:248;s:18:\"list/style-rtl.css\";i:249;s:22:\"list/style-rtl.min.css\";i:250;s:14:\"list/style.css\";i:251;s:18:\"list/style.min.css\";i:252;s:22:\"loginout/style-rtl.css\";i:253;s:26:\"loginout/style-rtl.min.css\";i:254;s:18:\"loginout/style.css\";i:255;s:22:\"loginout/style.min.css\";i:256;s:19:\"math/editor-rtl.css\";i:257;s:23:\"math/editor-rtl.min.css\";i:258;s:15:\"math/editor.css\";i:259;s:19:\"math/editor.min.css\";i:260;s:18:\"math/style-rtl.css\";i:261;s:22:\"math/style-rtl.min.css\";i:262;s:14:\"math/style.css\";i:263;s:18:\"math/style.min.css\";i:264;s:25:\"media-text/editor-rtl.css\";i:265;s:29:\"media-text/editor-rtl.min.css\";i:266;s:21:\"media-text/editor.css\";i:267;s:25:\"media-text/editor.min.css\";i:268;s:24:\"media-text/style-rtl.css\";i:269;s:28:\"media-text/style-rtl.min.css\";i:270;s:20:\"media-text/style.css\";i:271;s:24:\"media-text/style.min.css\";i:272;s:19:\"more/editor-rtl.css\";i:273;s:23:\"more/editor-rtl.min.css\";i:274;s:15:\"more/editor.css\";i:275;s:19:\"more/editor.min.css\";i:276;s:30:\"navigation-link/editor-rtl.css\";i:277;s:34:\"navigation-link/editor-rtl.min.css\";i:278;s:26:\"navigation-link/editor.css\";i:279;s:30:\"navigation-link/editor.min.css\";i:280;s:29:\"navigation-link/style-rtl.css\";i:281;s:33:\"navigation-link/style-rtl.min.css\";i:282;s:25:\"navigation-link/style.css\";i:283;s:29:\"navigation-link/style.min.css\";i:284;s:38:\"navigation-overlay-close/style-rtl.css\";i:285;s:42:\"navigation-overlay-close/style-rtl.min.css\";i:286;s:34:\"navigation-overlay-close/style.css\";i:287;s:38:\"navigation-overlay-close/style.min.css\";i:288;s:33:\"navigation-submenu/editor-rtl.css\";i:289;s:37:\"navigation-submenu/editor-rtl.min.css\";i:290;s:29:\"navigation-submenu/editor.css\";i:291;s:33:\"navigation-submenu/editor.min.css\";i:292;s:25:\"navigation/editor-rtl.css\";i:293;s:29:\"navigation/editor-rtl.min.css\";i:294;s:21:\"navigation/editor.css\";i:295;s:25:\"navigation/editor.min.css\";i:296;s:24:\"navigation/style-rtl.css\";i:297;s:28:\"navigation/style-rtl.min.css\";i:298;s:20:\"navigation/style.css\";i:299;s:24:\"navigation/style.min.css\";i:300;s:23:\"nextpage/editor-rtl.css\";i:301;s:27:\"nextpage/editor-rtl.min.css\";i:302;s:19:\"nextpage/editor.css\";i:303;s:23:\"nextpage/editor.min.css\";i:304;s:24:\"page-list/editor-rtl.css\";i:305;s:28:\"page-list/editor-rtl.min.css\";i:306;s:20:\"page-list/editor.css\";i:307;s:24:\"page-list/editor.min.css\";i:308;s:23:\"page-list/style-rtl.css\";i:309;s:27:\"page-list/style-rtl.min.css\";i:310;s:19:\"page-list/style.css\";i:311;s:23:\"page-list/style.min.css\";i:312;s:24:\"paragraph/editor-rtl.css\";i:313;s:28:\"paragraph/editor-rtl.min.css\";i:314;s:20:\"paragraph/editor.css\";i:315;s:24:\"paragraph/editor.min.css\";i:316;s:23:\"paragraph/style-rtl.css\";i:317;s:27:\"paragraph/style-rtl.min.css\";i:318;s:19:\"paragraph/style.css\";i:319;s:23:\"paragraph/style.min.css\";i:320;s:28:\"playlist-track/style-rtl.css\";i:321;s:32:\"playlist-track/style-rtl.min.css\";i:322;s:24:\"playlist-track/style.css\";i:323;s:28:\"playlist-track/style.min.css\";i:324;s:23:\"playlist/editor-rtl.css\";i:325;s:27:\"playlist/editor-rtl.min.css\";i:326;s:19:\"playlist/editor.css\";i:327;s:23:\"playlist/editor.min.css\";i:328;s:22:\"playlist/style-rtl.css\";i:329;s:26:\"playlist/style-rtl.min.css\";i:330;s:18:\"playlist/style.css\";i:331;s:22:\"playlist/style.min.css\";i:332;s:35:\"post-author-biography/style-rtl.css\";i:333;s:39:\"post-author-biography/style-rtl.min.css\";i:334;s:31:\"post-author-biography/style.css\";i:335;s:35:\"post-author-biography/style.min.css\";i:336;s:30:\"post-author-name/style-rtl.css\";i:337;s:34:\"post-author-name/style-rtl.min.css\";i:338;s:26:\"post-author-name/style.css\";i:339;s:30:\"post-author-name/style.min.css\";i:340;s:26:\"post-author/editor-rtl.css\";i:341;s:30:\"post-author/editor-rtl.min.css\";i:342;s:22:\"post-author/editor.css\";i:343;s:26:\"post-author/editor.min.css\";i:344;s:25:\"post-author/style-rtl.css\";i:345;s:29:\"post-author/style-rtl.min.css\";i:346;s:21:\"post-author/style.css\";i:347;s:25:\"post-author/style.min.css\";i:348;s:33:\"post-comments-count/style-rtl.css\";i:349;s:37:\"post-comments-count/style-rtl.min.css\";i:350;s:29:\"post-comments-count/style.css\";i:351;s:33:\"post-comments-count/style.min.css\";i:352;s:33:\"post-comments-form/editor-rtl.css\";i:353;s:37:\"post-comments-form/editor-rtl.min.css\";i:354;s:29:\"post-comments-form/editor.css\";i:355;s:33:\"post-comments-form/editor.min.css\";i:356;s:32:\"post-comments-form/style-rtl.css\";i:357;s:36:\"post-comments-form/style-rtl.min.css\";i:358;s:28:\"post-comments-form/style.css\";i:359;s:32:\"post-comments-form/style.min.css\";i:360;s:32:\"post-comments-link/style-rtl.css\";i:361;s:36:\"post-comments-link/style-rtl.min.css\";i:362;s:28:\"post-comments-link/style.css\";i:363;s:32:\"post-comments-link/style.min.css\";i:364;s:26:\"post-content/style-rtl.css\";i:365;s:30:\"post-content/style-rtl.min.css\";i:366;s:22:\"post-content/style.css\";i:367;s:26:\"post-content/style.min.css\";i:368;s:23:\"post-date/style-rtl.css\";i:369;s:27:\"post-date/style-rtl.min.css\";i:370;s:19:\"post-date/style.css\";i:371;s:23:\"post-date/style.min.css\";i:372;s:27:\"post-excerpt/editor-rtl.css\";i:373;s:31:\"post-excerpt/editor-rtl.min.css\";i:374;s:23:\"post-excerpt/editor.css\";i:375;s:27:\"post-excerpt/editor.min.css\";i:376;s:26:\"post-excerpt/style-rtl.css\";i:377;s:30:\"post-excerpt/style-rtl.min.css\";i:378;s:22:\"post-excerpt/style.css\";i:379;s:26:\"post-excerpt/style.min.css\";i:380;s:34:\"post-featured-image/editor-rtl.css\";i:381;s:38:\"post-featured-image/editor-rtl.min.css\";i:382;s:30:\"post-featured-image/editor.css\";i:383;s:34:\"post-featured-image/editor.min.css\";i:384;s:33:\"post-featured-image/style-rtl.css\";i:385;s:37:\"post-featured-image/style-rtl.min.css\";i:386;s:29:\"post-featured-image/style.css\";i:387;s:33:\"post-featured-image/style.min.css\";i:388;s:34:\"post-navigation-link/style-rtl.css\";i:389;s:38:\"post-navigation-link/style-rtl.min.css\";i:390;s:30:\"post-navigation-link/style.css\";i:391;s:34:\"post-navigation-link/style.min.css\";i:392;s:27:\"post-template/style-rtl.css\";i:393;s:31:\"post-template/style-rtl.min.css\";i:394;s:23:\"post-template/style.css\";i:395;s:27:\"post-template/style.min.css\";i:396;s:24:\"post-terms/style-rtl.css\";i:397;s:28:\"post-terms/style-rtl.min.css\";i:398;s:20:\"post-terms/style.css\";i:399;s:24:\"post-terms/style.min.css\";i:400;s:31:\"post-time-to-read/style-rtl.css\";i:401;s:35:\"post-time-to-read/style-rtl.min.css\";i:402;s:27:\"post-time-to-read/style.css\";i:403;s:31:\"post-time-to-read/style.min.css\";i:404;s:24:\"post-title/style-rtl.css\";i:405;s:28:\"post-title/style-rtl.min.css\";i:406;s:20:\"post-title/style.css\";i:407;s:24:\"post-title/style.min.css\";i:408;s:26:\"preformatted/style-rtl.css\";i:409;s:30:\"preformatted/style-rtl.min.css\";i:410;s:22:\"preformatted/style.css\";i:411;s:26:\"preformatted/style.min.css\";i:412;s:24:\"pullquote/editor-rtl.css\";i:413;s:28:\"pullquote/editor-rtl.min.css\";i:414;s:20:\"pullquote/editor.css\";i:415;s:24:\"pullquote/editor.min.css\";i:416;s:23:\"pullquote/style-rtl.css\";i:417;s:27:\"pullquote/style-rtl.min.css\";i:418;s:19:\"pullquote/style.css\";i:419;s:23:\"pullquote/style.min.css\";i:420;s:23:\"pullquote/theme-rtl.css\";i:421;s:27:\"pullquote/theme-rtl.min.css\";i:422;s:19:\"pullquote/theme.css\";i:423;s:23:\"pullquote/theme.min.css\";i:424;s:39:\"query-pagination-numbers/editor-rtl.css\";i:425;s:43:\"query-pagination-numbers/editor-rtl.min.css\";i:426;s:35:\"query-pagination-numbers/editor.css\";i:427;s:39:\"query-pagination-numbers/editor.min.css\";i:428;s:31:\"query-pagination/editor-rtl.css\";i:429;s:35:\"query-pagination/editor-rtl.min.css\";i:430;s:27:\"query-pagination/editor.css\";i:431;s:31:\"query-pagination/editor.min.css\";i:432;s:30:\"query-pagination/style-rtl.css\";i:433;s:34:\"query-pagination/style-rtl.min.css\";i:434;s:26:\"query-pagination/style.css\";i:435;s:30:\"query-pagination/style.min.css\";i:436;s:25:\"query-title/style-rtl.css\";i:437;s:29:\"query-title/style-rtl.min.css\";i:438;s:21:\"query-title/style.css\";i:439;s:25:\"query-title/style.min.css\";i:440;s:25:\"query-total/style-rtl.css\";i:441;s:29:\"query-total/style-rtl.min.css\";i:442;s:21:\"query-total/style.css\";i:443;s:25:\"query-total/style.min.css\";i:444;s:20:\"query/editor-rtl.css\";i:445;s:24:\"query/editor-rtl.min.css\";i:446;s:16:\"query/editor.css\";i:447;s:20:\"query/editor.min.css\";i:448;s:19:\"quote/style-rtl.css\";i:449;s:23:\"quote/style-rtl.min.css\";i:450;s:15:\"quote/style.css\";i:451;s:19:\"quote/style.min.css\";i:452;s:19:\"quote/theme-rtl.css\";i:453;s:23:\"quote/theme-rtl.min.css\";i:454;s:15:\"quote/theme.css\";i:455;s:19:\"quote/theme.min.css\";i:456;s:23:\"read-more/style-rtl.css\";i:457;s:27:\"read-more/style-rtl.min.css\";i:458;s:19:\"read-more/style.css\";i:459;s:23:\"read-more/style.min.css\";i:460;s:18:\"rss/editor-rtl.css\";i:461;s:22:\"rss/editor-rtl.min.css\";i:462;s:14:\"rss/editor.css\";i:463;s:18:\"rss/editor.min.css\";i:464;s:17:\"rss/style-rtl.css\";i:465;s:21:\"rss/style-rtl.min.css\";i:466;s:13:\"rss/style.css\";i:467;s:17:\"rss/style.min.css\";i:468;s:21:\"search/editor-rtl.css\";i:469;s:25:\"search/editor-rtl.min.css\";i:470;s:17:\"search/editor.css\";i:471;s:21:\"search/editor.min.css\";i:472;s:20:\"search/style-rtl.css\";i:473;s:24:\"search/style-rtl.min.css\";i:474;s:16:\"search/style.css\";i:475;s:20:\"search/style.min.css\";i:476;s:20:\"search/theme-rtl.css\";i:477;s:24:\"search/theme-rtl.min.css\";i:478;s:16:\"search/theme.css\";i:479;s:20:\"search/theme.min.css\";i:480;s:24:\"separator/editor-rtl.css\";i:481;s:28:\"separator/editor-rtl.min.css\";i:482;s:20:\"separator/editor.css\";i:483;s:24:\"separator/editor.min.css\";i:484;s:23:\"separator/style-rtl.css\";i:485;s:27:\"separator/style-rtl.min.css\";i:486;s:19:\"separator/style.css\";i:487;s:23:\"separator/style.min.css\";i:488;s:23:\"separator/theme-rtl.css\";i:489;s:27:\"separator/theme-rtl.min.css\";i:490;s:19:\"separator/theme.css\";i:491;s:23:\"separator/theme.min.css\";i:492;s:24:\"shortcode/editor-rtl.css\";i:493;s:28:\"shortcode/editor-rtl.min.css\";i:494;s:20:\"shortcode/editor.css\";i:495;s:24:\"shortcode/editor.min.css\";i:496;s:24:\"site-logo/editor-rtl.css\";i:497;s:28:\"site-logo/editor-rtl.min.css\";i:498;s:20:\"site-logo/editor.css\";i:499;s:24:\"site-logo/editor.min.css\";i:500;s:23:\"site-logo/style-rtl.css\";i:501;s:27:\"site-logo/style-rtl.min.css\";i:502;s:19:\"site-logo/style.css\";i:503;s:23:\"site-logo/style.min.css\";i:504;s:27:\"site-tagline/editor-rtl.css\";i:505;s:31:\"site-tagline/editor-rtl.min.css\";i:506;s:23:\"site-tagline/editor.css\";i:507;s:27:\"site-tagline/editor.min.css\";i:508;s:26:\"site-tagline/style-rtl.css\";i:509;s:30:\"site-tagline/style-rtl.min.css\";i:510;s:22:\"site-tagline/style.css\";i:511;s:26:\"site-tagline/style.min.css\";i:512;s:25:\"site-title/editor-rtl.css\";i:513;s:29:\"site-title/editor-rtl.min.css\";i:514;s:21:\"site-title/editor.css\";i:515;s:25:\"site-title/editor.min.css\";i:516;s:24:\"site-title/style-rtl.css\";i:517;s:28:\"site-title/style-rtl.min.css\";i:518;s:20:\"site-title/style.css\";i:519;s:24:\"site-title/style.min.css\";i:520;s:26:\"social-link/editor-rtl.css\";i:521;s:30:\"social-link/editor-rtl.min.css\";i:522;s:22:\"social-link/editor.css\";i:523;s:26:\"social-link/editor.min.css\";i:524;s:27:\"social-links/editor-rtl.css\";i:525;s:31:\"social-links/editor-rtl.min.css\";i:526;s:23:\"social-links/editor.css\";i:527;s:27:\"social-links/editor.min.css\";i:528;s:26:\"social-links/style-rtl.css\";i:529;s:30:\"social-links/style-rtl.min.css\";i:530;s:22:\"social-links/style.css\";i:531;s:26:\"social-links/style.min.css\";i:532;s:21:\"spacer/editor-rtl.css\";i:533;s:25:\"spacer/editor-rtl.min.css\";i:534;s:17:\"spacer/editor.css\";i:535;s:21:\"spacer/editor.min.css\";i:536;s:20:\"spacer/style-rtl.css\";i:537;s:24:\"spacer/style-rtl.min.css\";i:538;s:16:\"spacer/style.css\";i:539;s:20:\"spacer/style.min.css\";i:540;s:23:\"tab-list/editor-rtl.css\";i:541;s:27:\"tab-list/editor-rtl.min.css\";i:542;s:19:\"tab-list/editor.css\";i:543;s:23:\"tab-list/editor.min.css\";i:544;s:22:\"tab-list/style-rtl.css\";i:545;s:26:\"tab-list/style-rtl.min.css\";i:546;s:18:\"tab-list/style.css\";i:547;s:22:\"tab-list/style.min.css\";i:548;s:23:\"tab-panel/style-rtl.css\";i:549;s:27:\"tab-panel/style-rtl.min.css\";i:550;s:19:\"tab-panel/style.css\";i:551;s:23:\"tab-panel/style.min.css\";i:552;s:20:\"table/editor-rtl.css\";i:553;s:24:\"table/editor-rtl.min.css\";i:554;s:16:\"table/editor.css\";i:555;s:20:\"table/editor.min.css\";i:556;s:19:\"table/style-rtl.css\";i:557;s:23:\"table/style-rtl.min.css\";i:558;s:15:\"table/style.css\";i:559;s:19:\"table/style.min.css\";i:560;s:19:\"table/theme-rtl.css\";i:561;s:23:\"table/theme-rtl.min.css\";i:562;s:15:\"table/theme.css\";i:563;s:19:\"table/theme.min.css\";i:564;s:18:\"tabs/style-rtl.css\";i:565;s:22:\"tabs/style-rtl.min.css\";i:566;s:14:\"tabs/style.css\";i:567;s:18:\"tabs/style.min.css\";i:568;s:23:\"tag-cloud/style-rtl.css\";i:569;s:27:\"tag-cloud/style-rtl.min.css\";i:570;s:19:\"tag-cloud/style.css\";i:571;s:23:\"tag-cloud/style.min.css\";i:572;s:28:\"template-part/editor-rtl.css\";i:573;s:32:\"template-part/editor-rtl.min.css\";i:574;s:24:\"template-part/editor.css\";i:575;s:28:\"template-part/editor.min.css\";i:576;s:27:\"template-part/theme-rtl.css\";i:577;s:31:\"template-part/theme-rtl.min.css\";i:578;s:23:\"template-part/theme.css\";i:579;s:27:\"template-part/theme.min.css\";i:580;s:24:\"term-count/style-rtl.css\";i:581;s:28:\"term-count/style-rtl.min.css\";i:582;s:20:\"term-count/style.css\";i:583;s:24:\"term-count/style.min.css\";i:584;s:30:\"term-description/style-rtl.css\";i:585;s:34:\"term-description/style-rtl.min.css\";i:586;s:26:\"term-description/style.css\";i:587;s:30:\"term-description/style.min.css\";i:588;s:23:\"term-name/style-rtl.css\";i:589;s:27:\"term-name/style-rtl.min.css\";i:590;s:19:\"term-name/style.css\";i:591;s:23:\"term-name/style.min.css\";i:592;s:28:\"term-template/editor-rtl.css\";i:593;s:32:\"term-template/editor-rtl.min.css\";i:594;s:24:\"term-template/editor.css\";i:595;s:28:\"term-template/editor.min.css\";i:596;s:27:\"term-template/style-rtl.css\";i:597;s:31:\"term-template/style-rtl.min.css\";i:598;s:23:\"term-template/style.css\";i:599;s:27:\"term-template/style.min.css\";i:600;s:27:\"text-columns/editor-rtl.css\";i:601;s:31:\"text-columns/editor-rtl.min.css\";i:602;s:23:\"text-columns/editor.css\";i:603;s:27:\"text-columns/editor.min.css\";i:604;s:26:\"text-columns/style-rtl.css\";i:605;s:30:\"text-columns/style-rtl.min.css\";i:606;s:22:\"text-columns/style.css\";i:607;s:26:\"text-columns/style.min.css\";i:608;s:19:\"verse/style-rtl.css\";i:609;s:23:\"verse/style-rtl.min.css\";i:610;s:15:\"verse/style.css\";i:611;s:19:\"verse/style.min.css\";i:612;s:20:\"video/editor-rtl.css\";i:613;s:24:\"video/editor-rtl.min.css\";i:614;s:16:\"video/editor.css\";i:615;s:20:\"video/editor.min.css\";i:616;s:19:\"video/style-rtl.css\";i:617;s:23:\"video/style-rtl.min.css\";i:618;s:15:\"video/style.css\";i:619;s:19:\"video/style.min.css\";i:620;s:19:\"video/theme-rtl.css\";i:621;s:23:\"video/theme-rtl.min.css\";i:622;s:15:\"video/theme.css\";i:623;s:19:\"video/theme.min.css\";}}','on'),(108,'widget_pages','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(109,'widget_calendar','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(110,'widget_archives','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(319,'_transient_jetpack_autoloader_plugin_paths','a:1:{i:0;s:47:\"C:/wamp64/www/sites/_shared/plugins/woocommerce\";}','on'),(320,'woocommerce_admin_notices','a:0:{}','auto'),(321,'woocommerce_maxmind_geolocation_settings','a:1:{s:15:\"database_prefix\";s:32:\"M5Q4FMhYm4Lgv1eZN9BCVxTdCaFQgkoP\";}','on'),(322,'_transient_woocommerce_webhook_ids_status_active','a:0:{}','on'),(323,'widget_woocommerce_widget_cart','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(324,'widget_woocommerce_layered_nav_filters','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(325,'widget_woocommerce_layered_nav','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(326,'widget_woocommerce_price_filter','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(327,'widget_woocommerce_product_categories','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(328,'widget_woocommerce_product_search','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(329,'widget_woocommerce_product_tag_cloud','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(330,'widget_woocommerce_products','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(331,'widget_woocommerce_recently_viewed_products','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(332,'widget_woocommerce_top_rated_products','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(333,'widget_woocommerce_recent_reviews','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(334,'widget_woocommerce_rating_filter','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(335,'widget_wc_brands_brand_description','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(336,'widget_woocommerce_brand_nav','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(337,'widget_wc_brands_brand_thumbnails','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(338,'_transient_woocommerce_product_task_has_product_transient','yes','on'),(339,'_site_transient_timeout_wp_theme_files_patterns-9f03bd0d53ae41958880f3e611e37bc9','1794757439','off'),(340,'_site_transient_wp_theme_files_patterns-9f03bd0d53ae41958880f3e611e37bc9','a:2:{s:7:\"version\";s:5:\"1.1.0\";s:8:\"patterns\";a:0:{}}','off'),(341,'_transient_timeout_as-post-store-dependencies-met','1794842039','off'),(342,'_transient_as-post-store-dependencies-met','yes','off'),(343,'theme_mods_crumbwright','a:2:{s:18:\"nav_menu_locations\";a:2:{s:7:\"primary\";i:37;s:6:\"footer\";i:38;}s:18:\"custom_css_post_id\";i:-1;}','auto'),(344,'woocommerce_catalog_rows','4','auto'),(345,'woocommerce_catalog_columns','3','auto'),(346,'woocommerce_maybe_regenerate_images_hash','c0ecec82a3b7afcef5b81f7d00b8f5fe','auto'),(348,'jetpack_options','a:1:{s:14:\"last_heartbeat\";i:1794755641;}','auto'),(349,'_transient_timeout_as_is_ensure_recurring_actions_scheduled','1794759241','off'),(350,'_transient_as_is_ensure_recurring_actions_scheduled','1','off'),(351,'wc_variation_gallery_migration_completed_at','1794755641','auto'),(354,'woocommerce_custom_orders_table_created','yes','auto'),(355,'woocommerce_coming_soon','no','auto'),(356,'woocommerce_store_pages_only','yes','auto'),(357,'woocommerce_email_improvements_default_enabled','yes','auto'),(358,'woocommerce_email_improvements_first_enabled_at','2026-11-15 15:14:12','auto'),(359,'woocommerce_email_improvements_last_enabled_at','2026-11-15 15:14:12','auto'),(360,'woocommerce_email_improvements_enabled_count','1','auto'),(361,'woocommerce_customer_stock_notifications_allow_signups','yes','auto'),(362,'woocommerce_analytics_scheduled_import','yes','auto'),(363,'woocommerce_admin_scheduler_last_processed_order_modified_date','2026-11-15 15:14:28','off'),(364,'woocommerce_admin_scheduler_last_processed_order_id','0','off'),(365,'woocommerce_use_legacy_get_variations_price_hash','no','on'),(366,'woocommerce_initial_installed_version','11.3.0','off'),(400,'wp_calendar_block_has_published_posts','1','auto'),(367,'wc_blocks_db_schema_version','260','auto'),(368,'wc_remote_inbox_notifications_stored_state','O:8:\"stdClass\":2:{s:22:\"there_were_no_products\";b:1;s:22:\"there_are_now_products\";b:0;}','off'),(369,'action_scheduler_lock_async-request-runner','6af9cc9bd3b0e7.87713898|1794755799','no'),(370,'_site_transient_timeout_woocommerce_blocks_patterns','1797347688','off'),(371,'_site_transient_woocommerce_blocks_patterns','a:2:{s:7:\"version\";s:6:\"11.3.0\";s:8:\"patterns\";a:21:{i:0;a:10:{s:5:\"title\";s:23:\"Coming Soon Entire Site\";s:4:\"slug\";s:35:\"woocommerce/coming-soon-entire-site\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:0:\"\";s:8:\"inserter\";s:5:\"false\";s:13:\"templateTypes\";s:0:\"\";s:6:\"source\";s:27:\"coming-soon-entire-site.php\";}i:1;a:10:{s:5:\"title\";s:22:\"Coming Soon Store Only\";s:4:\"slug\";s:34:\"woocommerce/coming-soon-store-only\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:0:\"\";s:8:\"inserter\";s:5:\"false\";s:13:\"templateTypes\";s:0:\"\";s:6:\"source\";s:26:\"coming-soon-store-only.php\";}i:2;a:10:{s:5:\"title\";s:11:\"Coming Soon\";s:4:\"slug\";s:23:\"woocommerce/coming-soon\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:0:\"\";s:8:\"inserter\";s:5:\"false\";s:13:\"templateTypes\";s:0:\"\";s:6:\"source\";s:15:\"coming-soon.php\";}i:3;a:10:{s:5:\"title\";s:12:\"Large Footer\";s:4:\"slug\";s:31:\"woocommerce-blocks/footer-large\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:25:\"core/template-part/footer\";s:8:\"inserter\";s:0:\"\";s:13:\"templateTypes\";s:0:\"\";s:6:\"source\";s:16:\"footer-large.php\";}i:4;a:10:{s:5:\"title\";s:23:\"Footer with Simple Menu\";s:4:\"slug\";s:37:\"woocommerce-blocks/footer-simple-menu\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:25:\"core/template-part/footer\";s:8:\"inserter\";s:0:\"\";s:13:\"templateTypes\";s:0:\"\";s:6:\"source\";s:22:\"footer-simple-menu.php\";}i:5;a:10:{s:5:\"title\";s:19:\"Footer with 3 Menus\";s:4:\"slug\";s:38:\"woocommerce-blocks/footer-with-3-menus\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:25:\"core/template-part/footer\";s:8:\"inserter\";s:0:\"\";s:13:\"templateTypes\";s:0:\"\";s:6:\"source\";s:23:\"footer-with-3-menus.php\";}i:6;a:10:{s:5:\"title\";s:20:\"Centered Header Menu\";s:4:\"slug\";s:39:\"woocommerce-blocks/header-centered-menu\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:25:\"core/template-part/header\";s:8:\"inserter\";s:0:\"\";s:13:\"templateTypes\";s:0:\"\";s:6:\"source\";s:27:\"header-centered-pattern.php\";}i:7;a:10:{s:5:\"title\";s:23:\"Distraction Free Header\";s:4:\"slug\";s:42:\"woocommerce-blocks/header-distraction-free\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:25:\"core/template-part/header\";s:8:\"inserter\";s:0:\"\";s:13:\"templateTypes\";s:0:\"\";s:6:\"source\";s:27:\"header-distraction-free.php\";}i:8;a:10:{s:5:\"title\";s:16:\"Essential Header\";s:4:\"slug\";s:35:\"woocommerce-blocks/header-essential\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:25:\"core/template-part/header\";s:8:\"inserter\";s:0:\"\";s:13:\"templateTypes\";s:0:\"\";s:6:\"source\";s:20:\"header-essential.php\";}i:9;a:10:{s:5:\"title\";s:12:\"Large Header\";s:4:\"slug\";s:31:\"woocommerce-blocks/header-large\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:25:\"core/template-part/header\";s:8:\"inserter\";s:0:\"\";s:13:\"templateTypes\";s:0:\"\";s:6:\"source\";s:16:\"header-large.php\";}i:10;a:10:{s:5:\"title\";s:14:\"Minimal Header\";s:4:\"slug\";s:33:\"woocommerce-blocks/header-minimal\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:25:\"core/template-part/header\";s:8:\"inserter\";s:0:\"\";s:13:\"templateTypes\";s:0:\"\";s:6:\"source\";s:18:\"header-minimal.php\";}i:11;a:10:{s:5:\"title\";s:33:\"No Products Found - Clear Filters\";s:4:\"slug\";s:43:\"woocommerce/no-products-found-clear-filters\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:0:\"\";s:8:\"inserter\";s:2:\"no\";s:13:\"templateTypes\";s:0:\"\";s:6:\"source\";s:29:\"no-products-found-filters.php\";}i:12;a:10:{s:5:\"title\";s:17:\"No Products Found\";s:4:\"slug\";s:29:\"woocommerce/no-products-found\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:0:\"\";s:8:\"inserter\";s:2:\"no\";s:13:\"templateTypes\";s:0:\"\";s:6:\"source\";s:21:\"no-products-found.php\";}i:13;a:10:{s:5:\"title\";s:19:\"Default Coming Soon\";s:4:\"slug\";s:36:\"woocommerce/page-coming-soon-default\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:0:\"\";s:8:\"inserter\";s:5:\"false\";s:13:\"templateTypes\";s:11:\"coming-soon\";s:6:\"source\";s:28:\"page-coming-soon-default.php\";}i:14;a:10:{s:5:\"title\";s:25:\"Coming Soon Image Gallery\";s:4:\"slug\";s:42:\"woocommerce/page-coming-soon-image-gallery\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:0:\"\";s:8:\"inserter\";s:5:\"false\";s:13:\"templateTypes\";s:11:\"coming-soon\";s:6:\"source\";s:34:\"page-coming-soon-image-gallery.php\";}i:15;a:10:{s:5:\"title\";s:30:\"Coming Soon Minimal Left Image\";s:4:\"slug\";s:47:\"woocommerce/page-coming-soon-minimal-left-image\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:0:\"\";s:8:\"inserter\";s:5:\"false\";s:13:\"templateTypes\";s:11:\"coming-soon\";s:6:\"source\";s:39:\"page-coming-soon-minimal-left-image.php\";}i:16;a:10:{s:5:\"title\";s:24:\"Coming Soon Modern Black\";s:4:\"slug\";s:41:\"woocommerce/page-coming-soon-modern-black\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:0:\"\";s:8:\"inserter\";s:5:\"false\";s:13:\"templateTypes\";s:11:\"coming-soon\";s:6:\"source\";s:33:\"page-coming-soon-modern-black.php\";}i:17;a:10:{s:5:\"title\";s:29:\"Coming Soon Split Right Image\";s:4:\"slug\";s:46:\"woocommerce/page-coming-soon-split-right-image\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:0:\"\";s:8:\"inserter\";s:5:\"false\";s:13:\"templateTypes\";s:11:\"coming-soon\";s:6:\"source\";s:38:\"page-coming-soon-split-right-image.php\";}i:18;a:10:{s:5:\"title\";s:34:\"Coming Soon with Header and Footer\";s:4:\"slug\";s:47:\"woocommerce/page-coming-soon-with-header-footer\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:0:\"\";s:8:\"inserter\";s:5:\"false\";s:13:\"templateTypes\";s:11:\"coming-soon\";s:6:\"source\";s:39:\"page-coming-soon-with-header-footer.php\";}i:19;a:10:{s:5:\"title\";s:14:\"Product Search\";s:4:\"slug\";s:31:\"woocommerce/product-search-form\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:0:\"\";s:8:\"inserter\";s:2:\"no\";s:13:\"templateTypes\";s:0:\"\";s:6:\"source\";s:23:\"product-search-form.php\";}i:20;a:10:{s:5:\"title\";s:16:\"Related Products\";s:4:\"slug\";s:35:\"woocommerce-blocks/related-products\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:0:\"\";s:8:\"inserter\";s:5:\"false\";s:13:\"templateTypes\";s:0:\"\";s:6:\"source\";s:20:\"related-products.php\";}}}','off'),(401,'crumbwright_demo_log','a:2:{s:4:\"date\";s:19:\"2026-11-15 15:15:38\";s:7:\"summary\";s:48:\"30 products, 39 reviews, 5 landing pages created\";}','off'),(402,'woocommerce_onboarding_profile','a:1:{s:7:\"skipped\";b:1;}','auto'),(403,'_transient_wc_attribute_taxonomies','a:0:{}','on'),(424,'finished_updating_comment_type','1','auto'),(404,'action_scheduler_migration_status','complete','auto'),(405,'as_has_wp_comment_logs','no','on'),(406,'_transient_timeout_wc_term_counts','1797347752','off'),(407,'_transient_wc_term_counts','a:10:{s:14:\"16_product_cat\";i:5;s:14:\"17_product_cat\";i:4;s:14:\"18_product_cat\";i:5;s:14:\"19_product_cat\";i:3;s:14:\"20_product_cat\";i:2;s:14:\"21_product_cat\";i:3;s:14:\"22_product_cat\";i:2;s:14:\"23_product_cat\";i:4;s:14:\"24_product_cat\";i:2;s:14:\"15_product_cat\";i:0;}','off'),(408,'_transient_timeout_woocommerce_marketplace_promotions_v2','1794842162','off'),(409,'_transient_woocommerce_marketplace_promotions_v2','a:1:{s:6:\"promos\";a:1:{i:0;a:10:{s:2:\"id\";s:22:\"product-bundles-orders\";s:6:\"format\";s:21:\"rule-based-promo-card\";s:13:\"date_from_gmt\";s:16:\"2026-11-09 00:00\";s:11:\"date_to_gmt\";s:16:\"2026-11-23 23:59\";s:5:\"pages\";a:1:{i:0;a:1:{s:4:\"page\";s:9:\"wc-orders\";}}s:5:\"title\";a:1:{s:5:\"en_US\";s:34:\"Sell products together as a bundle\";}s:7:\"content\";a:1:{s:5:\"en_US\";s:101:\"Turn products you already sell into kits, gift sets, or multipacks, with an optional bundle discount.\";}s:9:\"cta_label\";a:1:{s:5:\"en_US\";s:21:\"Start selling bundles\";}s:8:\"cta_link\";s:94:\"https://woocommerce.com/products/product-bundles/?utm_source=ordersscreen&utm_campaign=bundles\";s:11:\"local_rules\";a:5:{i:0;a:4:{s:4:\"type\";s:6:\"option\";s:11:\"option_name\";s:26:\"woocommerce_allow_tracking\";s:9:\"operation\";s:1:\"=\";s:5:\"value\";s:3:\"yes\";}i:1;a:3:{s:4:\"type\";s:11:\"order_count\";s:9:\"operation\";s:2:\">=\";s:5:\"value\";i:100;}i:2;a:3:{s:4:\"type\";s:11:\"order_count\";s:9:\"operation\";s:1:\"<\";s:5:\"value\";i:500;}i:3;a:3:{s:4:\"type\";s:13:\"product_count\";s:9:\"operation\";s:2:\">=\";s:5:\"value\";i:10;}i:4;a:2:{s:4:\"type\";s:3:\"not\";s:7:\"operand\";a:2:{s:4:\"type\";s:2:\"or\";s:8:\"operands\";a:6:{i:0;a:2:{s:4:\"type\";s:17:\"plugins_activated\";s:7:\"plugins\";a:1:{i:0;s:27:\"woocommerce-product-bundles\";}}i:1;a:2:{s:4:\"type\";s:17:\"plugins_activated\";s:7:\"plugins\";a:1:{i:0;s:30:\"woocommerce-composite-products\";}}i:2;a:2:{s:4:\"type\";s:17:\"plugins_activated\";s:7:\"plugins\";a:1:{i:0;s:18:\"woo-product-bundle\";}}i:3;a:2:{s:4:\"type\";s:17:\"plugins_activated\";s:7:\"plugins\";a:1:{i:0;s:26:\"woo-product-bundle-premium\";}}i:4;a:2:{s:4:\"type\";s:17:\"plugins_activated\";s:7:\"plugins\";a:1:{i:0;s:32:\"yith-woocommerce-product-bundles\";}}i:5;a:2:{s:4:\"type\";s:17:\"plugins_activated\";s:7:\"plugins\";a:1:{i:0;s:24:\"yith-woocommerce-bundles\";}}}}}}}}}','off'),(412,'_transient_timeout_wc_product_loop_2f9f57deba628ce430794a60c59d1aae','1797347787','off'),(413,'_transient_wc_product_loop_2f9f57deba628ce430794a60c59d1aae','a:2:{s:7:\"version\";s:17:\"1794755738.854689\";s:5:\"value\";O:8:\"stdClass\":5:{s:3:\"ids\";a:8:{i:0;i:39;i:1;i:31;i:2;i:30;i:3;i:25;i:4;i:21;i:5;i:20;i:6;i:16;i:7;i:13;}s:5:\"total\";i:8;s:11:\"total_pages\";i:1;s:8:\"per_page\";i:8;s:12:\"current_page\";i:1;}}','off'),(125,'action_scheduler_hybrid_store_demarkation','4','auto'),(126,'schema-ActionScheduler_StoreSchema','8.0.1794755593','auto'),(127,'schema-ActionScheduler_LoggerSchema','3.0.1794755593','auto'),(135,'woocommerce_newly_installed','no','auto'),(128,'theme_mods_twentytwentyfive','a:1:{s:16:\"sidebars_widgets\";a:2:{s:4:\"time\";i:1794755628;s:4:\"data\";a:3:{s:19:\"wp_inactive_widgets\";a:0:{}s:9:\"sidebar-1\";a:3:{i:0;s:7:\"block-2\";i:1;s:7:\"block-3\";i:2;s:7:\"block-4\";}s:9:\"sidebar-2\";a:2:{i:0;s:7:\"block-5\";i:1;s:7:\"block-6\";}}}}','off'),(129,'_transient_wp_styles_for_blocks','a:2:{s:4:\"hash\";s:32:\"8c0c35498911f43de6ce86e1b602d2b8\";s:6:\"blocks\";a:10:{s:32:\"832dc2d864d79097d8b8b493ad93453b\";s:0:\"\";s:32:\"45d3e0c4afcbd8cf25cb1ba51abfb3d7\";s:46:\":root :where(.wp-block-icon svg){width: 24px;}\";s:32:\"feca6e996f694be2d29599793228e0d7\";s:0:\"\";s:32:\"5eef131663eddaf830554df656fc2968\";s:324:\":where(.wp-block-gallery.is-layout-flex){gap: var( --wp--style--gallery-gap-default, var( --gallery-block--gutter-size, var( --wp--style--block-gap, 0.5em ) ) );}:where(.wp-block-gallery.is-layout-grid){gap: var( --wp--style--gallery-gap-default, var( --gallery-block--gutter-size, var( --wp--style--block-gap, 0.5em ) ) );}\";s:32:\"c99c05932c6685777ec5b856698fcc7d\";s:118:\":where(.wp-block-latest-posts.is-layout-flex){gap: 1.25em;}:where(.wp-block-latest-posts.is-layout-grid){gap: 1.25em;}\";s:32:\"dec8d648f30b13caec8e61374591787d\";s:120:\":where(.wp-block-post-template.is-layout-flex){gap: 1.25em;}:where(.wp-block-post-template.is-layout-grid){gap: 1.25em;}\";s:32:\"6c35533f7a92cce94808323603db9fc8\";s:120:\":where(.wp-block-term-template.is-layout-flex){gap: 1.25em;}:where(.wp-block-term-template.is-layout-grid){gap: 1.25em;}\";s:32:\"6a0505cd5c78a87ed77570cda43c1132\";s:102:\":where(.wp-block-columns.is-layout-flex){gap: 2em;}:where(.wp-block-columns.is-layout-grid){gap: 2em;}\";s:32:\"25a66f156386551185570f72a9f7d44e\";s:69:\":root :where(.wp-block-pullquote){font-size: 1.5em;line-height: 1.6;}\";s:32:\"f0b0c0ec3de21a889b2f51ae0c91357a\";s:0:\"\";}}','on'),(414,'woocommerce_checkout_phone_field','optional','auto'),(415,'woocommerce_checkout_company_field','hidden','auto'),(416,'woocommerce_checkout_address_2_field','optional','auto'),(417,'_transient_timeout_wc_blocks_query_5363a57d92ddac380bcea0733b79eaad','1797347814','off'),(418,'_transient_wc_blocks_query_5363a57d92ddac380bcea0733b79eaad','a:2:{s:7:\"version\";s:17:\"1794755738.854689\";s:5:\"value\";a:4:{i:0;i:40;i:1;i:39;i:2;i:38;i:3;i:37;}}','off'),(419,'_transient_shipping-transient-version','1794755817.103840','on'),(420,'_transient_timeout_wc_shipping_method_count','1797347817','off'),(421,'_transient_wc_shipping_method_count','a:4:{s:7:\"version\";s:17:\"1794755817.103840\";s:6:\"legacy\";i:0;s:7:\"enabled\";i:0;s:8:\"disabled\";i:0;}','off'),(426,'category_children','a:0:{}','auto'),(428,'product_brand_children','a:0:{}','auto'),(429,'_transient_timeout_wc_related_13','1794842364','off'),(430,'_transient_wc_related_13','a:1:{s:50:\"limit=4&exclude_ids%5B0%5D=0&exclude_ids%5B1%5D=13\";a:4:{i:0;s:2:\"11\";i:1;s:2:\"12\";i:2;s:2:\"14\";i:3;s:2:\"15\";}}','off'),(431,'_transient_timeout_wc_related_12','1794842372','off'),(432,'_transient_wc_related_12','a:1:{s:50:\"limit=4&exclude_ids%5B0%5D=0&exclude_ids%5B1%5D=12\";a:4:{i:0;s:2:\"11\";i:1;s:2:\"13\";i:2;s:2:\"14\";i:3;s:2:\"15\";}}','off'),(433,'_transient_timeout_wc_related_11','1794842383','off'),(434,'_transient_wc_related_11','a:1:{s:50:\"limit=4&exclude_ids%5B0%5D=0&exclude_ids%5B1%5D=11\";a:4:{i:0;s:2:\"12\";i:1;s:2:\"13\";i:2;s:2:\"14\";i:3;s:2:\"15\";}}','off'),(311,'woocommerce_admin_install_timestamp','1794755627','auto'),(131,'recovery_keys','a:0:{}','off'),(137,'woocommerce_schema_version','920','auto'),(138,'woocommerce_store_address','','on'),(136,'woocommerce_order_stats_has_fulfillment_column','no','off'),(139,'woocommerce_store_address_2','','on'),(140,'woocommerce_store_city','','on'),(141,'woocommerce_default_country','US:CA','on'),(142,'woocommerce_store_postcode','','on'),(143,'woocommerce_allowed_countries','all','on'),(144,'woocommerce_all_except_countries','','on'),(145,'woocommerce_specific_allowed_countries','','on'),(146,'woocommerce_ship_to_countries','','on'),(147,'woocommerce_specific_ship_to_countries','','on'),(148,'woocommerce_default_customer_address','base','on'),(149,'woocommerce_address_autocomplete_enabled','no','on'),(150,'woocommerce_calc_taxes','no','on'),(151,'woocommerce_enable_coupons','yes','on'),(152,'woocommerce_calc_discounts_sequentially','no','off'),(153,'woocommerce_currency','USD','on'),(154,'woocommerce_currency_pos','left','on'),(155,'woocommerce_price_thousand_sep',',','on'),(156,'woocommerce_price_decimal_sep','.','on'),(157,'woocommerce_price_num_decimals','2','on'),(158,'woocommerce_shop_page_id','6','on'),(159,'woocommerce_cart_redirect_after_add','no','on'),(160,'woocommerce_enable_ajax_add_to_cart','yes','on'),(161,'woocommerce_placeholder_image','5','on'),(162,'woocommerce_weight_unit','lbs','on'),(163,'woocommerce_dimension_unit','in','on'),(164,'woocommerce_enable_reviews','yes','on'),(165,'woocommerce_review_rating_verification_label','yes','off'),(166,'woocommerce_review_rating_verification_required','no','off'),(167,'woocommerce_enable_review_rating','yes','on'),(168,'woocommerce_review_rating_required','yes','off'),(169,'woocommerce_manage_stock','yes','on'),(170,'woocommerce_hold_stock_minutes','60','off'),(171,'woocommerce_notify_low_stock','yes','off'),(172,'woocommerce_notify_no_stock','yes','off'),(173,'woocommerce_notify_backorder','yes','off'),(174,'woocommerce_stock_email_recipient','admin@example.com','off'),(175,'woocommerce_notify_low_stock_amount','2','off'),(176,'woocommerce_notify_no_stock_amount','0','on'),(177,'woocommerce_hide_out_of_stock_items','no','on'),(178,'woocommerce_stock_format','','on'),(179,'woocommerce_file_download_method','force','off'),(180,'woocommerce_downloads_redirect_fallback_allowed','no','off'),(181,'woocommerce_downloads_require_login','no','off'),(182,'woocommerce_downloads_grant_access_after_payment','yes','off'),(183,'woocommerce_downloads_deliver_inline','','off'),(184,'woocommerce_downloads_add_hash_to_filename','yes','on'),(185,'woocommerce_downloads_count_partial','yes','on'),(375,'woocommerce_attribute_lookup_enabled','no','auto'),(187,'woocommerce_attribute_lookup_direct_updates','no','on'),(188,'woocommerce_attribute_lookup_optimized_updates','no','on'),(189,'woocommerce_product_match_featured_image_by_sku','no','on'),(190,'woocommerce_prices_include_tax','no','on'),(191,'woocommerce_tax_based_on','shipping','on'),(192,'woocommerce_shipping_tax_class','inherit','on'),(193,'woocommerce_tax_round_at_subtotal','no','on'),(194,'woocommerce_tax_classes','','on'),(195,'woocommerce_tax_display_shop','excl','on'),(196,'woocommerce_tax_display_cart','excl','on'),(197,'woocommerce_price_display_suffix','','on'),(198,'woocommerce_tax_total_display','itemized','off'),(199,'woocommerce_enable_shipping_calc','yes','off'),(200,'woocommerce_shipping_cost_requires_address','no','on'),(201,'woocommerce_shipping_hide_rates_when_free','no','off'),(202,'woocommerce_ship_to_destination','billing','off'),(203,'woocommerce_shipping_debug_mode','no','on'),(204,'woocommerce_enable_guest_checkout','yes','off'),(205,'woocommerce_enable_checkout_login_reminder','no','off'),(206,'woocommerce_enable_delayed_account_creation','no','off'),(207,'woocommerce_enable_signup_and_login_from_checkout','no','off'),(208,'woocommerce_enable_myaccount_registration','no','off'),(209,'woocommerce_registration_generate_password','yes','off'),(210,'woocommerce_registration_generate_username','yes','off'),(211,'woocommerce_erasure_request_removes_order_data','no','off'),(212,'woocommerce_erasure_request_removes_download_data','no','off'),(213,'woocommerce_allow_bulk_remove_personal_data','no','off'),(214,'woocommerce_registration_privacy_policy_text','Your personal data will be used to support your experience throughout this website, to manage access to your account, and for other purposes described in our [privacy_policy].','on'),(215,'woocommerce_checkout_privacy_policy_text','Your personal data will be used to process your order, support your experience throughout this website, and for other purposes described in our [privacy_policy].','on'),(216,'woocommerce_delete_inactive_accounts','a:2:{s:6:\"number\";s:0:\"\";s:4:\"unit\";s:6:\"months\";}','off'),(217,'woocommerce_trash_pending_orders','','off'),(218,'woocommerce_trash_failed_orders','','off'),(219,'woocommerce_trash_cancelled_orders','','off'),(220,'woocommerce_anonymize_refunded_orders','a:2:{s:6:\"number\";s:0:\"\";s:4:\"unit\";s:6:\"months\";}','off'),(221,'woocommerce_anonymize_completed_orders','a:2:{s:6:\"number\";s:0:\"\";s:4:\"unit\";s:6:\"months\";}','off'),(222,'woocommerce_email_from_address','admin@example.com','off'),(223,'woocommerce_email_reply_to_enabled','no','off'),(224,'woocommerce_email_reply_to_name','','off'),(225,'woocommerce_email_reply_to_address','','off'),(226,'woocommerce_email_header_image','','off'),(227,'woocommerce_email_header_image_width','120','on'),(228,'woocommerce_email_header_alignment','left','on'),(229,'woocommerce_email_font_family','Helvetica','on'),(230,'woocommerce_email_footer_text','{site_title}<br />{store_address}','off'),(231,'woocommerce_email_base_color','#3b241a','off'),(232,'woocommerce_email_background_color','#f4ead8','off'),(233,'woocommerce_email_body_background_color','#fffaf1','off'),(234,'woocommerce_email_text_color','#2a1d16','off'),(235,'woocommerce_email_footer_text_color','#7a6455','off'),(236,'woocommerce_email_auto_sync_with_theme','yes','off'),(237,'woocommerce_pos_store_address','','on'),(238,'woocommerce_pos_store_phone','','on'),(239,'woocommerce_pos_store_email','admin@example.com','on'),(240,'woocommerce_pos_refund_returns_policy','','on'),(241,'woocommerce_cart_page_id','7','off'),(242,'woocommerce_checkout_page_id','8','off'),(243,'woocommerce_myaccount_page_id','9','off'),(244,'woocommerce_terms_page_id','','off'),(245,'woocommerce_refund_returns_page_id','10','off'),(246,'woocommerce_force_ssl_checkout','no','on'),(247,'woocommerce_unforce_ssl_checkout','no','on'),(248,'woocommerce_checkout_pay_endpoint','order-pay','on'),(249,'woocommerce_checkout_order_received_endpoint','order-received','on'),(250,'woocommerce_myaccount_add_payment_method_endpoint','add-payment-method','on'),(251,'woocommerce_myaccount_delete_payment_method_endpoint','delete-payment-method','on'),(252,'woocommerce_myaccount_set_default_payment_method_endpoint','set-default-payment-method','on'),(253,'woocommerce_myaccount_orders_endpoint','orders','on'),(254,'woocommerce_myaccount_view_order_endpoint','view-order','on'),(255,'woocommerce_myaccount_downloads_endpoint','downloads','on'),(256,'woocommerce_myaccount_edit_account_endpoint','edit-account','on'),(257,'woocommerce_myaccount_edit_address_endpoint','edit-address','on'),(258,'woocommerce_myaccount_payment_methods_endpoint','payment-methods','on'),(259,'woocommerce_myaccount_lost_password_endpoint','lost-password','on'),(260,'woocommerce_logout_endpoint','customer-logout','on'),(261,'woocommerce_allow_tracking','no','on'),(262,'woocommerce_show_marketplace_suggestions','yes','off'),(263,'woocommerce_custom_orders_table_enabled','yes','on'),(264,'woocommerce_analytics_enabled','yes','on'),(265,'woocommerce_feature_rate_limit_checkout_enabled','no','on'),(266,'woocommerce_feature_order_withdrawal_enabled','no','on'),(267,'woocommerce_queue_flush_rewrite_rules','no','auto'),(268,'woocommerce_feature_order_attribution_enabled','yes','on'),(269,'woocommerce_hpos_datastore_caching_enabled','no','on'),(270,'woocommerce_feature_remote_logging_enabled','yes','on'),(271,'woocommerce_feature_deferred_transactional_emails_enabled','no','on'),(272,'woocommerce_feature_customer_review_request_enabled','no','on'),(273,'woocommerce_feature_email_improvements_enabled','yes','on'),(397,'_transient_product_query-transient-version','1794756088.163587','on'),(399,'woocommerce_task_list_tracked_completed_tasks','a:1:{i:0;s:8:\"products\";}','auto'),(276,'woocommerce_email_improvements_disabled_count','1','auto'),(277,'woocommerce_email_improvements_first_disabled_at','2026-11-15 15:13:40','auto'),(278,'woocommerce_email_improvements_last_disabled_at','2026-11-15 15:13:40','auto'),(279,'woocommerce_feature_blueprint_enabled','yes','on'),(280,'woocommerce_feature_cost_of_goods_sold_enabled','no','on'),(281,'woocommerce_feature_product_gallery_videos_enabled','no','on'),(282,'woocommerce_hpos_fts_index_enabled','no','on'),(283,'woocommerce_feature_block_email_editor_enabled','no','on'),(284,'woocommerce_feature_wc_visual_attribute_enabled','no','on'),(285,'woocommerce_feature_destroy-empty-sessions_enabled','no','on'),(286,'woocommerce_feature_rest_api_caching_enabled','no','on'),(287,'woocommerce_cart_save_for_later_enabled','no','on'),(288,'woocommerce_product_wishlist_enabled','no','on'),(289,'woocommerce_feature_product_instance_caching_enabled','yes','on'),(290,'woocommerce_feature_customer_stock_notifications_enabled','no','on'),(291,'woocommerce_feature_block_editor_unified_assets_enabled','no','on'),(292,'woocommerce_feature_extensible_abilities_enabled','no','on'),(293,'woocommerce_single_image_width','600','on'),(294,'woocommerce_thumbnail_image_width','300','on'),(295,'woocommerce_checkout_highlight_required_fields','yes','on'),(296,'woocommerce_demo_store','no','off'),(297,'wc_downloads_approved_directories_mode','enabled','auto'),(298,'woocommerce_permalinks','a:5:{s:12:\"product_base\";s:7:\"product\";s:13:\"category_base\";s:16:\"product-category\";s:8:\"tag_base\";s:11:\"product-tag\";s:14:\"attribute_base\";s:0:\"\";s:22:\"use_verbose_page_rules\";b:0;}','auto'),(299,'current_theme_supports_woocommerce','yes','auto'),(398,'_transient_product-transient-version','1794755737.594473','on'),(384,'product_cat_children','a:0:{}','auto'),(304,'default_product_cat','15','auto'),(390,'cw_diet_children','a:0:{}','auto'),(396,'cw_bake_children','a:0:{}','auto'),(307,'woocommerce_paypal_settings','a:25:{s:7:\"enabled\";s:2:\"no\";s:5:\"title\";s:6:\"PayPal\";s:11:\"description\";s:85:\"Pay via PayPal; you can pay with your credit card if you don\'t have a PayPal account.\";s:5:\"email\";s:17:\"admin@example.com\";s:8:\"advanced\";s:0:\"\";s:8:\"testmode\";s:2:\"no\";s:13:\"paymentaction\";s:4:\"sale\";s:14:\"paypal_buttons\";s:3:\"yes\";s:14:\"invoice_prefix\";s:3:\"WC-\";s:13:\"send_shipping\";s:3:\"yes\";s:16:\"address_override\";s:2:\"no\";s:5:\"debug\";s:2:\"no\";s:9:\"image_url\";s:0:\"\";s:16:\"ipn_notification\";s:3:\"yes\";s:14:\"receiver_email\";s:17:\"admin@example.com\";s:14:\"identity_token\";s:0:\"\";s:11:\"api_details\";s:0:\"\";s:12:\"api_username\";s:0:\"\";s:12:\"api_password\";s:0:\"\";s:13:\"api_signature\";s:0:\"\";s:20:\"sandbox_api_username\";s:0:\"\";s:20:\"sandbox_api_password\";s:0:\"\";s:21:\"sandbox_api_signature\";s:0:\"\";s:28:\"transact_onboarding_complete\";s:2:\"no\";s:12:\"_should_load\";s:2:\"no\";}','on'),(308,'woocommerce_version','11.3.0','auto'),(309,'woocommerce_db_version','11.3.0-1','auto'),(310,'woocommerce_store_id','9f4ee629-43a2-436c-8a40-271bae8b8899','auto'),(312,'woocommerce_inbox_variant_assignment','5','auto'),(313,'woocommerce_remote_variant_assignment','89','auto'),(316,'current_theme','Crumbwright Motion','auto'),(317,'theme_switched','','auto');
/*!40000 ALTER TABLE `wp_options` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wp_postmeta`
--

DROP TABLE IF EXISTS `wp_postmeta`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `wp_postmeta` (
  `meta_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `post_id` bigint unsigned NOT NULL DEFAULT '0',
  `meta_key` varchar(255) COLLATE utf8mb4_unicode_520_ci DEFAULT NULL,
  `meta_value` longtext COLLATE utf8mb4_unicode_520_ci,
  PRIMARY KEY (`meta_id`),
  KEY `post_id` (`post_id`),
  KEY `meta_key` (`meta_key`(191))
) ENGINE=MyISAM AUTO_INCREMENT=1203 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_postmeta`
--

LOCK TABLES `wp_postmeta` WRITE;
/*!40000 ALTER TABLE `wp_postmeta` DISABLE KEYS */;
INSERT INTO `wp_postmeta` VALUES (2,3,'_wp_page_template','default'),(3,5,'_wp_attached_file','woocommerce-placeholder.webp'),(4,5,'_wp_attachment_metadata','a:6:{s:5:\"width\";i:1200;s:6:\"height\";i:1200;s:4:\"file\";s:28:\"woocommerce-placeholder.webp\";s:8:\"filesize\";i:9892;s:5:\"sizes\";a:7:{s:21:\"woocommerce_thumbnail\";a:6:{s:4:\"file\";s:36:\"woocommerce-placeholder-500x500.webp\";s:5:\"width\";i:500;s:6:\"height\";i:500;s:9:\"mime-type\";s:10:\"image/webp\";s:8:\"filesize\";i:2408;s:9:\"uncropped\";b:0;}s:29:\"woocommerce_gallery_thumbnail\";a:5:{s:4:\"file\";s:36:\"woocommerce-placeholder-100x100.webp\";s:5:\"width\";i:100;s:6:\"height\";i:100;s:9:\"mime-type\";s:10:\"image/webp\";s:8:\"filesize\";i:430;}s:18:\"woocommerce_single\";a:5:{s:4:\"file\";s:36:\"woocommerce-placeholder-900x900.webp\";s:5:\"width\";i:900;s:6:\"height\";i:900;s:9:\"mime-type\";s:10:\"image/webp\";s:8:\"filesize\";i:5248;}s:6:\"medium\";a:5:{s:4:\"file\";s:36:\"woocommerce-placeholder-300x300.webp\";s:5:\"width\";i:300;s:6:\"height\";i:300;s:9:\"mime-type\";s:10:\"image/webp\";s:8:\"filesize\";i:1362;}s:5:\"large\";a:5:{s:4:\"file\";s:38:\"woocommerce-placeholder-1024x1024.webp\";s:5:\"width\";i:1024;s:6:\"height\";i:1024;s:9:\"mime-type\";s:10:\"image/webp\";s:8:\"filesize\";i:6032;}s:9:\"thumbnail\";a:5:{s:4:\"file\";s:36:\"woocommerce-placeholder-150x150.webp\";s:5:\"width\";i:150;s:6:\"height\";i:150;s:9:\"mime-type\";s:10:\"image/webp\";s:8:\"filesize\";i:662;}s:12:\"medium_large\";a:5:{s:4:\"file\";s:36:\"woocommerce-placeholder-768x768.webp\";s:5:\"width\";i:768;s:6:\"height\";i:768;s:9:\"mime-type\";s:10:\"image/webp\";s:8:\"filesize\";i:4240;}}s:10:\"image_meta\";a:13:{s:8:\"aperture\";s:1:\"0\";s:6:\"credit\";s:0:\"\";s:6:\"camera\";s:0:\"\";s:7:\"caption\";s:0:\"\";s:17:\"created_timestamp\";s:1:\"0\";s:9:\"copyright\";s:0:\"\";s:12:\"focal_length\";s:1:\"0\";s:3:\"iso\";s:1:\"0\";s:13:\"shutter_speed\";s:1:\"0\";s:5:\"title\";s:0:\"\";s:11:\"orientation\";s:1:\"0\";s:8:\"keywords\";a:0:{}s:3:\"alt\";s:0:\"\";}}'),(5,11,'_sku','CW-FLR-BREAD'),(6,11,'_regular_price','9.50'),(7,11,'total_sales','0'),(8,11,'_tax_status','taxable'),(9,11,'_tax_class',''),(10,11,'_manage_stock','yes'),(11,11,'_backorders','no'),(12,11,'_sold_individually','no'),(13,11,'_weight','4.41'),(14,11,'_virtual','no'),(15,11,'_downloadable','no'),(16,11,'_download_limit','-1'),(17,11,'_download_expiry','-1'),(18,11,'_stock','120'),(19,11,'_stock_status','instock'),(20,11,'_wc_average_rating','4.50'),(21,11,'_wc_review_count','2'),(22,11,'_product_version','11.3.0'),(23,11,'_price','9.50'),(24,11,'_cw_badge','Best seller'),(25,11,'_cw_keyspec','13.2% protein'),(26,11,'_cw_origin','Skagit Valley, Washington'),(27,11,'_cw_size','2 kg bag'),(28,11,'_cw_net_grams','2000'),(29,11,'_cw_unit','g'),(30,11,'_cw_storage','airtight'),(31,11,'_cw_shelf','6 months (store cool)'),(32,11,'_cw_allergens','Contains: wheat.'),(33,11,'_cw_heat','no'),(34,11,'_cw_restock','yes'),(35,11,'_cw_notes','Stone-milled flour absorbs more water: start at 75% hydration for sourdough and adjust. Autolyse 30–60 minutes for the most extensible dough.'),(36,11,'_wc_rating_count','a:2:{i:5;i:1;i:4;i:1;}'),(37,12,'_sku','CW-FLR-00'),(38,12,'_regular_price','7.95'),(39,12,'total_sales','0'),(40,12,'_tax_status','taxable'),(41,12,'_tax_class',''),(42,12,'_manage_stock','yes'),(43,12,'_backorders','no'),(44,12,'_sold_individually','no'),(45,12,'_weight','2.20'),(46,12,'_virtual','no'),(47,12,'_downloadable','no'),(48,12,'_download_limit','-1'),(49,12,'_download_expiry','-1'),(50,12,'_stock','90'),(51,12,'_stock_status','instock'),(52,12,'_wc_average_rating','5.00'),(53,12,'_wc_review_count','1'),(54,12,'_product_version','11.3.0'),(55,12,'_price','7.95'),(56,12,'_cw_badge',''),(57,12,'_cw_keyspec','W300 · 12.5% protein'),(58,12,'_cw_origin','Emilia-Romagna, Italy'),(59,12,'_cw_size','1 kg bag'),(60,12,'_cw_net_grams','1000'),(61,12,'_cw_unit','g'),(62,12,'_cw_storage','airtight'),(63,12,'_cw_shelf','12 months unopened'),(64,12,'_cw_allergens','Contains: wheat.'),(65,12,'_cw_heat','no'),(66,12,'_cw_restock','yes'),(67,12,'_cw_notes','For a 48-hour cold-fermented pizza dough: 62% water, 2.8% salt, 0.1% instant yeast. Ball after 24 hours.'),(68,12,'_wc_rating_count','a:1:{i:5;i:1;}'),(69,13,'_sku','CW-FLR-EINK'),(70,13,'_regular_price','12.95'),(71,13,'total_sales','0'),(72,13,'_tax_status','taxable'),(73,13,'_tax_class',''),(74,13,'_manage_stock','yes'),(75,13,'_backorders','no'),(76,13,'_sold_individually','no'),(77,13,'_weight','2.20'),(78,13,'_virtual','no'),(79,13,'_downloadable','no'),(80,13,'_download_limit','-1'),(81,13,'_download_expiry','-1'),(82,13,'_stock','40'),(83,13,'_stock_status','instock'),(84,13,'_wc_average_rating','4.50'),(85,13,'_wc_review_count','2'),(86,13,'_product_version','11.3.0'),(87,13,'_price','12.95'),(88,13,'_cw_badge','New harvest'),(89,13,'_cw_keyspec','Ancient grain · 15% protein'),(90,13,'_cw_origin','Montana, USA'),(91,13,'_cw_size','1 kg bag'),(92,13,'_cw_net_grams','1000'),(93,13,'_cw_unit','g'),(94,13,'_cw_storage','freezer'),(95,13,'_cw_shelf','4 months (freeze for longer)'),(96,13,'_cw_allergens','Contains: wheat (einkorn).'),(97,13,'_cw_heat','no'),(98,13,'_cw_restock','no'),(99,13,'_cw_notes','Use 15% less water than with modern wheat and mix gently. In cookies, swap up to 50% of the all-purpose flour 1:1.'),(100,13,'_wc_rating_count','a:2:{i:4;i:1;i:5;i:1;}'),(101,14,'_sku','CW-FLR-T65'),(102,14,'_regular_price','8.95'),(103,14,'total_sales','0'),(104,14,'_tax_status','taxable'),(105,14,'_tax_class',''),(106,14,'_manage_stock','yes'),(107,14,'_backorders','no'),(108,14,'_sold_individually','no'),(109,14,'_weight','2.20'),(110,14,'_virtual','no'),(111,14,'_downloadable','no'),(112,14,'_download_limit','-1'),(113,14,'_download_expiry','-1'),(114,14,'_stock','70'),(115,14,'_stock_status','instock'),(116,14,'_wc_average_rating','4.00'),(117,14,'_wc_review_count','1'),(118,14,'_product_version','11.3.0'),(119,14,'_price','8.95'),(120,14,'_cw_badge',''),(121,14,'_cw_keyspec','11.5% protein · ash 0.65'),(122,14,'_cw_origin','Beauce, France'),(123,14,'_cw_size','1 kg bag'),(124,14,'_cw_net_grams','1000'),(125,14,'_cw_unit','g'),(126,14,'_cw_storage','airtight'),(127,14,'_cw_shelf','9 months unopened'),(128,14,'_cw_allergens','Contains: wheat.'),(129,14,'_cw_heat','no'),(130,14,'_cw_restock','yes'),(131,14,'_cw_notes','For croissants, combine 70% T65 with 30% bread flour for extra lift. Keep the dough and butter at 4–6 °C while laminating.'),(132,14,'_wc_rating_count','a:1:{i:4;i:1;}'),(133,15,'_sku','CW-FLR-GF'),(134,15,'_regular_price','11.50'),(135,15,'_sale_price','9.95'),(136,15,'total_sales','0'),(137,15,'_tax_status','taxable'),(138,15,'_tax_class',''),(139,15,'_manage_stock','yes'),(140,15,'_backorders','no'),(141,15,'_sold_individually','no'),(142,15,'_weight','2.65'),(143,15,'_virtual','no'),(144,15,'_downloadable','no'),(145,15,'_download_limit','-1'),(146,15,'_download_expiry','-1'),(147,15,'_stock','60'),(148,15,'_stock_status','instock'),(149,15,'_wc_average_rating','5.00'),(150,15,'_wc_review_count','1'),(151,15,'_product_version','11.3.0'),(152,15,'_price','9.95'),(153,15,'_cw_badge',''),(154,15,'_cw_keyspec','Certified GF · with psyllium'),(155,15,'_cw_origin','Blended in Oregon'),(156,15,'_cw_size','1.2 kg bag'),(157,15,'_cw_net_grams','1200'),(158,15,'_cw_unit','g'),(159,15,'_cw_storage','airtight'),(160,15,'_cw_shelf','12 months unopened'),(161,15,'_cw_allergens','Packed in a dedicated gluten-free facility.'),(162,15,'_cw_heat','no'),(163,15,'_cw_restock','yes'),(164,15,'_cw_notes','Rest batters 20 minutes before baking so the starches hydrate — it removes any grittiness.'),(165,15,'_wc_rating_count','a:1:{i:5;i:1;}'),(166,16,'_sku','CW-LEV-SOUR'),(167,16,'_regular_price','9.00'),(168,16,'total_sales','0'),(169,16,'_tax_status','taxable'),(170,16,'_tax_class',''),(171,16,'_manage_stock','yes'),(172,16,'_backorders','no'),(173,16,'_sold_individually','no'),(174,16,'_weight','0.11'),(175,16,'_virtual','no'),(176,16,'_downloadable','no'),(177,16,'_download_limit','-1'),(178,16,'_download_expiry','-1'),(179,16,'_stock','150'),(180,16,'_stock_status','instock'),(181,16,'_wc_average_rating','5.00'),(182,16,'_wc_review_count','2'),(183,16,'_product_version','11.3.0'),(184,16,'_price','9.00'),(185,16,'_cw_badge','Chef’s pick'),(186,16,'_cw_keyspec','Revives in ~5 days'),(187,16,'_cw_origin','Kept in our kitchen since 2014'),(188,16,'_cw_size','15 g sachet'),(189,16,'_cw_net_grams','15'),(190,16,'_cw_unit','g'),(191,16,'_cw_storage','pantry'),(192,16,'_cw_shelf','12 months dried'),(193,16,'_cw_allergens','Contains: wheat.'),(194,16,'_cw_heat','no'),(195,16,'_cw_restock','no'),(196,16,'_cw_notes','Day 1: mix the starter with 25 g flour and 25 g water at 24–26 °C. Feed 1:1:1 every 24 hours until it doubles within 6 hours.'),(197,16,'_wc_rating_count','a:1:{i:5;i:2;}'),(198,17,'_sku','CW-LEV-GOLD'),(199,17,'_regular_price','6.50'),(200,17,'total_sales','0'),(201,17,'_tax_status','taxable'),(202,17,'_tax_class',''),(203,17,'_manage_stock','yes'),(204,17,'_backorders','no'),(205,17,'_sold_individually','no'),(206,17,'_weight','1.10'),(207,17,'_virtual','no'),(208,17,'_downloadable','no'),(209,17,'_download_limit','-1'),(210,17,'_download_expiry','-1'),(211,17,'_stock','80'),(212,17,'_stock_status','instock'),(213,17,'_wc_average_rating','5.00'),(214,17,'_wc_review_count','1'),(215,17,'_product_version','11.3.0'),(216,17,'_price','6.50'),(217,17,'_cw_badge',''),(218,17,'_cw_keyspec','For doughs with >10% sugar'),(219,17,'_cw_origin','France'),(220,17,'_cw_size','500 g vacuum brick'),(221,17,'_cw_net_grams','500'),(222,17,'_cw_unit','g'),(223,17,'_cw_storage','fridge'),(224,17,'_cw_shelf','24 months sealed · 4 months opened'),(225,17,'_cw_allergens',''),(226,17,'_cw_heat','no'),(227,17,'_cw_restock','yes'),(228,17,'_cw_notes','Use the same weight as regular instant yeast. Once opened, keep the brick sealed in the fridge or freezer.'),(229,17,'_wc_rating_count','a:1:{i:5;i:1;}'),(230,18,'_sku','CW-LEV-MALT'),(231,18,'_regular_price','7.25'),(232,18,'total_sales','0'),(233,18,'_tax_status','taxable'),(234,18,'_tax_class',''),(235,18,'_manage_stock','yes'),(236,18,'_backorders','no'),(237,18,'_sold_individually','no'),(238,18,'_weight','0.50'),(239,18,'_virtual','no'),(240,18,'_downloadable','no'),(241,18,'_download_limit','-1'),(242,18,'_download_expiry','-1'),(243,18,'_stock','45'),(244,18,'_stock_status','instock'),(245,18,'_wc_average_rating','5.00'),(246,18,'_wc_review_count','1'),(247,18,'_product_version','11.3.0'),(248,18,'_price','7.25'),(249,18,'_cw_badge',''),(250,18,'_cw_keyspec','60° Lintner'),(251,18,'_cw_origin','Wisconsin, USA'),(252,18,'_cw_size','227 g pouch'),(253,18,'_cw_net_grams','227'),(254,18,'_cw_unit','g'),(255,18,'_cw_storage','airtight'),(256,18,'_cw_shelf','12 months'),(257,18,'_cw_allergens','Contains: barley.'),(258,18,'_cw_heat','no'),(259,18,'_cw_restock','no'),(260,18,'_cw_notes','Add 0.5–1% of flour weight. More makes a gummy crumb — a little goes a long way.'),(261,18,'_wc_rating_count','a:1:{i:5;i:1;}'),(262,19,'_sku','CW-LEV-BP'),(263,19,'_regular_price','5.50'),(264,19,'total_sales','0'),(265,19,'_tax_status','taxable'),(266,19,'_tax_class',''),(267,19,'_manage_stock','yes'),(268,19,'_backorders','no'),(269,19,'_sold_individually','no'),(270,19,'_weight','0.50'),(271,19,'_virtual','no'),(272,19,'_downloadable','no'),(273,19,'_download_limit','-1'),(274,19,'_download_expiry','-1'),(275,19,'_stock','100'),(276,19,'_stock_status','instock'),(277,19,'_wc_average_rating','5.00'),(278,19,'_wc_review_count','1'),(279,19,'_product_version','11.3.0'),(280,19,'_price','5.50'),(281,19,'_cw_badge',''),(282,19,'_cw_keyspec','Double-acting'),(283,19,'_cw_origin','USA'),(284,19,'_cw_size','227 g tin'),(285,19,'_cw_net_grams','227'),(286,19,'_cw_unit','g'),(287,19,'_cw_storage','airtight'),(288,19,'_cw_shelf','18 months'),(289,19,'_cw_allergens',''),(290,19,'_cw_heat','no'),(291,19,'_cw_restock','yes'),(292,19,'_cw_notes','Test freshness: stir ½ tsp into hot water. It should fizz immediately.'),(293,19,'_wc_rating_count','a:1:{i:5;i:1;}'),(294,20,'_sku','CW-CHO-70'),(295,20,'_regular_price','22.00'),(296,20,'total_sales','0'),(297,20,'_tax_status','taxable'),(298,20,'_tax_class',''),(299,20,'_manage_stock','yes'),(300,20,'_backorders','no'),(301,20,'_sold_individually','no'),(302,20,'_weight','2.20'),(303,20,'_virtual','no'),(304,20,'_downloadable','no'),(305,20,'_download_limit','-1'),(306,20,'_download_expiry','-1'),(307,20,'_stock','70'),(308,20,'_stock_status','instock'),(309,20,'_wc_average_rating','5.00'),(310,20,'_wc_review_count','2'),(311,20,'_product_version','11.3.0'),(312,20,'_price','22.00'),(313,20,'_cw_badge','Best seller'),(314,20,'_cw_keyspec','70% cacao · 38% cocoa butter'),(315,20,'_cw_origin','Tumaco, Colombia'),(316,20,'_cw_size','1 kg bag'),(317,20,'_cw_net_grams','1000'),(318,20,'_cw_unit','g'),(319,20,'_cw_storage','cool'),(320,20,'_cw_shelf','18 months'),(321,20,'_cw_allergens','May contain milk.'),(322,20,'_cw_heat','yes'),(323,20,'_cw_restock','yes'),(324,20,'_cw_notes','Tempering curve: melt to 50–55 °C, cool to 28–29 °C, rework to 31–32 °C. In cookies, chop half and leave half whole for puddles and shards.'),(325,20,'_wc_rating_count','a:1:{i:5;i:2;}'),(326,21,'_sku','CW-CHO-BLOND'),(327,21,'_regular_price','14.50'),(328,21,'total_sales','0'),(329,21,'_tax_status','taxable'),(330,21,'_tax_class',''),(331,21,'_manage_stock','yes'),(332,21,'_backorders','no'),(333,21,'_sold_individually','no'),(334,21,'_weight','1.10'),(335,21,'_virtual','no'),(336,21,'_downloadable','no'),(337,21,'_download_limit','-1'),(338,21,'_download_expiry','-1'),(339,21,'_stock','40'),(340,21,'_stock_status','instock'),(341,21,'_wc_average_rating','4.50'),(342,21,'_wc_review_count','2'),(343,21,'_product_version','11.3.0'),(344,21,'_price','14.50'),(345,21,'_cw_badge','New'),(346,21,'_cw_keyspec','35% cocoa butter'),(347,21,'_cw_origin','Rhône Valley, France'),(348,21,'_cw_size','500 g bag'),(349,21,'_cw_net_grams','500'),(350,21,'_cw_unit','g'),(351,21,'_cw_storage','cool'),(352,21,'_cw_shelf','12 months'),(353,21,'_cw_allergens','Contains: milk. May contain tree nuts.'),(354,21,'_cw_heat','yes'),(355,21,'_cw_restock','no'),(356,21,'_cw_notes','Temper at 26–27 °C working temperature. For ganache, use 1:1 with cream for a pipeable set.'),(357,21,'_wc_rating_count','a:2:{i:4;i:1;i:5;i:1;}'),(358,22,'_sku','CW-CHO-DUTCH'),(359,22,'_regular_price','12.00'),(360,22,'total_sales','0'),(361,22,'_tax_status','taxable'),(362,22,'_tax_class',''),(363,22,'_manage_stock','yes'),(364,22,'_backorders','no'),(365,22,'_sold_individually','no'),(366,22,'_weight','1.10'),(367,22,'_virtual','no'),(368,22,'_downloadable','no'),(369,22,'_download_limit','-1'),(370,22,'_download_expiry','-1'),(371,22,'_stock','85'),(372,22,'_stock_status','instock'),(373,22,'_wc_average_rating','5.00'),(374,22,'_wc_review_count','1'),(375,22,'_product_version','11.3.0'),(376,22,'_price','12.00'),(377,22,'_cw_badge',''),(378,22,'_cw_keyspec','22–24% fat · alkalised'),(379,22,'_cw_origin','Zaandam, Netherlands'),(380,22,'_cw_size','500 g tub'),(381,22,'_cw_net_grams','500'),(382,22,'_cw_unit','g'),(383,22,'_cw_storage','airtight'),(384,22,'_cw_shelf','24 months'),(385,22,'_cw_allergens',''),(386,22,'_cw_heat','no'),(387,22,'_cw_restock','yes'),(388,22,'_cw_notes','Pairs with baking powder (it is neutral, not acidic). Bloom it in hot coffee or water for the deepest chocolate flavour.'),(389,22,'_wc_rating_count','a:1:{i:5;i:1;}'),(390,23,'_sku','CW-CHO-NAT'),(391,23,'_regular_price','9.95'),(392,23,'total_sales','0'),(393,23,'_tax_status','taxable'),(394,23,'_tax_class',''),(395,23,'_manage_stock','yes'),(396,23,'_backorders','no'),(397,23,'_sold_individually','no'),(398,23,'_weight','1.10'),(399,23,'_virtual','no'),(400,23,'_downloadable','no'),(401,23,'_download_limit','-1'),(402,23,'_download_expiry','-1'),(403,23,'_stock','55'),(404,23,'_stock_status','instock'),(405,23,'_wc_average_rating','4.00'),(406,23,'_wc_review_count','1'),(407,23,'_product_version','11.3.0'),(408,23,'_price','9.95'),(409,23,'_cw_badge',''),(410,23,'_cw_keyspec','10–12% fat · pH ~5.5'),(411,23,'_cw_origin','Ghana'),(412,23,'_cw_size','500 g tub'),(413,23,'_cw_net_grams','500'),(414,23,'_cw_unit','g'),(415,23,'_cw_storage','airtight'),(416,23,'_cw_shelf','24 months'),(417,23,'_cw_allergens',''),(418,23,'_cw_heat','no'),(419,23,'_cw_restock','no'),(420,23,'_cw_notes','Reacts with baking soda — don’t swap for Dutch-process 1:1 without adjusting the leavening.'),(421,23,'_wc_rating_count','a:1:{i:4;i:1;}'),(422,24,'_sku','CW-CHO-NIBS'),(423,24,'_regular_price','10.50'),(424,24,'total_sales','0'),(425,24,'_tax_status','taxable'),(426,24,'_tax_class',''),(427,24,'_manage_stock','yes'),(428,24,'_backorders','no'),(429,24,'_sold_individually','no'),(430,24,'_weight','0.55'),(431,24,'_virtual','no'),(432,24,'_downloadable','no'),(433,24,'_download_limit','-1'),(434,24,'_download_expiry','-1'),(435,24,'_stock','50'),(436,24,'_stock_status','instock'),(437,24,'_wc_average_rating','5.00'),(438,24,'_wc_review_count','1'),(439,24,'_product_version','11.3.0'),(440,24,'_price','10.50'),(441,24,'_cw_badge',''),(442,24,'_cw_keyspec','100% cacao'),(443,24,'_cw_origin','Chiapas, Mexico'),(444,24,'_cw_size','250 g pouch'),(445,24,'_cw_net_grams','250'),(446,24,'_cw_unit','g'),(447,24,'_cw_storage','airtight'),(448,24,'_cw_shelf','12 months'),(449,24,'_cw_allergens',''),(450,24,'_cw_heat','no'),(451,24,'_cw_restock','no'),(452,24,'_cw_notes','Toast at 150 °C for 5 minutes to wake up the aroma before folding in.'),(453,24,'_wc_rating_count','a:1:{i:5;i:1;}'),(454,25,'_sku','CW-VAN-BEAN5'),(455,25,'_regular_price','18.00'),(456,25,'total_sales','0'),(457,25,'_tax_status','taxable'),(458,25,'_tax_class',''),(459,25,'_manage_stock','yes'),(460,25,'_backorders','no'),(461,25,'_sold_individually','no'),(462,25,'_weight','0.11'),(463,25,'_virtual','no'),(464,25,'_downloadable','no'),(465,25,'_download_limit','-1'),(466,25,'_download_expiry','-1'),(467,25,'_stock','60'),(468,25,'_stock_status','instock'),(469,25,'_wc_average_rating','5.00'),(470,25,'_wc_review_count','2'),(471,25,'_product_version','11.3.0'),(472,25,'_price','18.00'),(473,25,'_cw_badge','Chef’s pick'),(474,25,'_cw_keyspec','16–18 cm · 30%+ moisture'),(475,25,'_cw_origin','Sambava, Madagascar'),(476,25,'_cw_size','5 beans (~20 g)'),(477,25,'_cw_net_grams','20'),(478,25,'_cw_unit','g'),(479,25,'_cw_storage','airtight'),(480,25,'_cw_shelf','18 months in the tube'),(481,25,'_cw_allergens',''),(482,25,'_cw_heat','no'),(483,25,'_cw_restock','no'),(484,25,'_cw_notes','Split lengthways and scrape. Dry the spent pod, then bury it in sugar for vanilla sugar.'),(485,25,'_wc_rating_count','a:1:{i:5;i:2;}'),(486,26,'_sku','CW-VAN-PASTE'),(487,26,'_regular_price','16.50'),(488,26,'total_sales','0'),(489,26,'_tax_status','taxable'),(490,26,'_tax_class',''),(491,26,'_manage_stock','yes'),(492,26,'_backorders','no'),(493,26,'_sold_individually','no'),(494,26,'_weight','0.22'),(495,26,'_virtual','no'),(496,26,'_downloadable','no'),(497,26,'_download_limit','-1'),(498,26,'_download_expiry','-1'),(499,26,'_stock','75'),(500,26,'_stock_status','instock'),(501,26,'_wc_average_rating','5.00'),(502,26,'_wc_review_count','1'),(503,26,'_product_version','11.3.0'),(504,26,'_price','16.50'),(505,26,'_cw_badge',''),(506,26,'_cw_keyspec','1 tsp = 1 bean'),(507,26,'_cw_origin','Madagascar'),(508,26,'_cw_size','100 ml jar'),(509,26,'_cw_net_grams','100'),(510,26,'_cw_unit','ml'),(511,26,'_cw_storage','pantry'),(512,26,'_cw_shelf','36 months'),(513,26,'_cw_allergens',''),(514,26,'_cw_heat','no'),(515,26,'_cw_restock','yes'),(516,26,'_cw_notes','Use 1 tsp in place of 1 vanilla bean or 1 tsp extract.'),(517,26,'_wc_rating_count','a:1:{i:5;i:1;}'),(518,27,'_sku','CW-VAN-EXT2'),(519,27,'_regular_price','21.00'),(520,27,'total_sales','0'),(521,27,'_tax_status','taxable'),(522,27,'_tax_class',''),(523,27,'_manage_stock','yes'),(524,27,'_backorders','no'),(525,27,'_sold_individually','no'),(526,27,'_weight','0.26'),(527,27,'_virtual','no'),(528,27,'_downloadable','no'),(529,27,'_download_limit','-1'),(530,27,'_download_expiry','-1'),(531,27,'_stock','65'),(532,27,'_stock_status','instock'),(533,27,'_wc_average_rating','5.00'),(534,27,'_wc_review_count','1'),(535,27,'_product_version','11.3.0'),(536,27,'_price','21.00'),(537,27,'_cw_badge',''),(538,27,'_cw_keyspec','2-fold · 35% alcohol'),(539,27,'_cw_origin','Madagascar beans, aged in Vermont'),(540,27,'_cw_size','118 ml bottle'),(541,27,'_cw_net_grams','118'),(542,27,'_cw_unit','ml'),(543,27,'_cw_storage','pantry'),(544,27,'_cw_shelf','Indefinite'),(545,27,'_cw_allergens',''),(546,27,'_cw_heat','no'),(547,27,'_cw_restock','yes'),(548,27,'_cw_notes','Use half the amount of single-fold extract called for in a recipe.'),(549,27,'_wc_rating_count','a:1:{i:5;i:1;}'),(550,28,'_sku','CW-SUG-MUSC'),(551,28,'_regular_price','6.95'),(552,28,'total_sales','0'),(553,28,'_tax_status','taxable'),(554,28,'_tax_class',''),(555,28,'_manage_stock','yes'),(556,28,'_backorders','no'),(557,28,'_sold_individually','no'),(558,28,'_weight','1.10'),(559,28,'_virtual','no'),(560,28,'_downloadable','no'),(561,28,'_download_limit','-1'),(562,28,'_download_expiry','-1'),(563,28,'_stock','90'),(564,28,'_stock_status','instock'),(565,28,'_wc_average_rating','5.00'),(566,28,'_wc_review_count','1'),(567,28,'_product_version','11.3.0'),(568,28,'_price','6.95'),(569,28,'_cw_badge',''),(570,28,'_cw_keyspec','Unrefined · full molasses'),(571,28,'_cw_origin','Mauritius'),(572,28,'_cw_size','500 g bag'),(573,28,'_cw_net_grams','500'),(574,28,'_cw_unit','g'),(575,28,'_cw_storage','airtight'),(576,28,'_cw_shelf','24 months'),(577,28,'_cw_allergens',''),(578,28,'_cw_heat','no'),(579,28,'_cw_restock','yes'),(580,28,'_cw_notes','Swap for brown sugar 1:1 for chewier cookies. If it hardens, seal with a slice of bread overnight.'),(581,28,'_wc_rating_count','a:1:{i:5;i:1;}'),(582,29,'_sku','CW-SUG-PEARL'),(583,29,'_regular_price','8.50'),(584,29,'total_sales','0'),(585,29,'_tax_status','taxable'),(586,29,'_tax_class',''),(587,29,'_manage_stock','yes'),(588,29,'_backorders','no'),(589,29,'_sold_individually','no'),(590,29,'_weight','1.10'),(591,29,'_virtual','no'),(592,29,'_downloadable','no'),(593,29,'_download_limit','-1'),(594,29,'_download_expiry','-1'),(595,29,'_stock','45'),(596,29,'_stock_status','instock'),(597,29,'_wc_average_rating','5.00'),(598,29,'_wc_review_count','1'),(599,29,'_product_version','11.3.0'),(600,29,'_price','8.50'),(601,29,'_cw_badge',''),(602,29,'_cw_keyspec','Size P4 (4–6 mm)'),(603,29,'_cw_origin','Tienen, Belgium'),(604,29,'_cw_size','500 g bag'),(605,29,'_cw_net_grams','500'),(606,29,'_cw_unit','g'),(607,29,'_cw_storage','pantry'),(608,29,'_cw_shelf','36 months'),(609,29,'_cw_allergens',''),(610,29,'_cw_heat','no'),(611,29,'_cw_restock','no'),(612,29,'_cw_notes','Fold into brioche dough during the last minute of mixing so the pearls stay whole.'),(613,29,'_wc_rating_count','a:1:{i:5;i:1;}'),(614,30,'_sku','CW-NUT-ALM'),(615,30,'_regular_price','15.50'),(616,30,'total_sales','0'),(617,30,'_tax_status','taxable'),(618,30,'_tax_class',''),(619,30,'_manage_stock','yes'),(620,30,'_backorders','no'),(621,30,'_sold_individually','no'),(622,30,'_weight','2.20'),(623,30,'_virtual','no'),(624,30,'_downloadable','no'),(625,30,'_download_limit','-1'),(626,30,'_download_expiry','-1'),(627,30,'_stock','80'),(628,30,'_stock_status','instock'),(629,30,'_wc_average_rating','5.00'),(630,30,'_wc_review_count','2'),(631,30,'_product_version','11.3.0'),(632,30,'_price','15.50'),(633,30,'_cw_badge','Best seller'),(634,30,'_cw_keyspec','<0.5 mm · blanched'),(635,30,'_cw_origin','Central Valley, California'),(636,30,'_cw_size','1 kg bag'),(637,30,'_cw_net_grams','1000'),(638,30,'_cw_unit','g'),(639,30,'_cw_storage','fridge'),(640,30,'_cw_shelf','9 months refrigerated'),(641,30,'_cw_allergens','Contains: almonds.'),(642,30,'_cw_heat','no'),(643,30,'_cw_restock','yes'),(644,30,'_cw_notes','For macarons, blitz with powdered sugar and sift — discard anything that won’t pass through.'),(645,30,'_wc_rating_count','a:1:{i:5;i:2;}'),(646,31,'_sku','CW-NUT-PIST'),(647,31,'_regular_price','24.00'),(648,31,'total_sales','0'),(649,31,'_tax_status','taxable'),(650,31,'_tax_class',''),(651,31,'_manage_stock','yes'),(652,31,'_backorders','no'),(653,31,'_sold_individually','no'),(654,31,'_weight','0.44'),(655,31,'_virtual','no'),(656,31,'_downloadable','no'),(657,31,'_download_limit','-1'),(658,31,'_download_expiry','-1'),(659,31,'_stock','30'),(660,31,'_stock_status','instock'),(661,31,'_wc_average_rating','5.00'),(662,31,'_wc_review_count','2'),(663,31,'_product_version','11.3.0'),(664,31,'_price','24.00'),(665,31,'_cw_badge','Small batch'),(666,31,'_cw_keyspec','100% pistachio'),(667,31,'_cw_origin','Bronte, Sicily'),(668,31,'_cw_size','200 g jar'),(669,31,'_cw_net_grams','200'),(670,31,'_cw_unit','g'),(671,31,'_cw_storage','fridge'),(672,31,'_cw_shelf','12 months · 2 months opened'),(673,31,'_cw_allergens','Contains: pistachios.'),(674,31,'_cw_heat','no'),(675,31,'_cw_restock','no'),(676,31,'_cw_notes','Stir before using — oil separation is natural. Use 10–15% of the cream weight for pistachio crème pâtissière.'),(677,31,'_wc_rating_count','a:1:{i:5;i:2;}'),(678,32,'_sku','CW-NUT-PRAL'),(679,32,'_regular_price','16.00'),(680,32,'total_sales','0'),(681,32,'_tax_status','taxable'),(682,32,'_tax_class',''),(683,32,'_manage_stock','yes'),(684,32,'_backorders','no'),(685,32,'_sold_individually','no'),(686,32,'_weight','0.88'),(687,32,'_virtual','no'),(688,32,'_downloadable','no'),(689,32,'_download_limit','-1'),(690,32,'_download_expiry','-1'),(691,32,'_stock','35'),(692,32,'_stock_status','instock'),(693,32,'_wc_average_rating','5.00'),(694,32,'_wc_review_count','1'),(695,32,'_product_version','11.3.0'),(696,32,'_price','16.00'),(697,32,'_cw_badge',''),(698,32,'_cw_keyspec','50% hazelnut'),(699,32,'_cw_origin','Piedmont, Italy'),(700,32,'_cw_size','400 g jar'),(701,32,'_cw_net_grams','400'),(702,32,'_cw_unit','g'),(703,32,'_cw_storage','cool'),(704,32,'_cw_shelf','12 months'),(705,32,'_cw_allergens','Contains: hazelnuts.'),(706,32,'_cw_heat','no'),(707,32,'_cw_restock','no'),(708,32,'_cw_notes','Mix 2:1 with melted milk chocolate and feuilletine for a crunchy praliné insert.'),(709,32,'_wc_rating_count','a:1:{i:5;i:1;}'),(710,33,'_sku','CW-DEC-RASP'),(711,33,'_regular_price','13.50'),(712,33,'total_sales','0'),(713,33,'_tax_status','taxable'),(714,33,'_tax_class',''),(715,33,'_manage_stock','yes'),(716,33,'_backorders','no'),(717,33,'_sold_individually','no'),(718,33,'_weight','0.18'),(719,33,'_virtual','no'),(720,33,'_downloadable','no'),(721,33,'_download_limit','-1'),(722,33,'_download_expiry','-1'),(723,33,'_stock','50'),(724,33,'_stock_status','instock'),(725,33,'_wc_average_rating','4.00'),(726,33,'_wc_review_count','1'),(727,33,'_product_version','11.3.0'),(728,33,'_price','13.50'),(729,33,'_cw_badge',''),(730,33,'_cw_keyspec','100% fruit · no added sugar'),(731,33,'_cw_origin','Oregon, USA'),(732,33,'_cw_size','80 g pouch'),(733,33,'_cw_net_grams','80'),(734,33,'_cw_unit','g'),(735,33,'_cw_storage','airtight'),(736,33,'_cw_shelf','12 months'),(737,33,'_cw_allergens',''),(738,33,'_cw_heat','no'),(739,33,'_cw_restock','no'),(740,33,'_cw_notes','Add 5–8% of the buttercream weight for flavour and a natural pink.'),(741,33,'_wc_rating_count','a:1:{i:4;i:1;}'),(742,34,'_sku','CW-DEC-TRIO'),(743,34,'_regular_price','15.00'),(744,34,'total_sales','0'),(745,34,'_tax_status','taxable'),(746,34,'_tax_class',''),(747,34,'_manage_stock','yes'),(748,34,'_backorders','no'),(749,34,'_sold_individually','no'),(750,34,'_weight','0.17'),(751,34,'_virtual','no'),(752,34,'_downloadable','no'),(753,34,'_download_limit','-1'),(754,34,'_download_expiry','-1'),(755,34,'_stock','45'),(756,34,'_stock_status','instock'),(757,34,'_wc_average_rating','4.00'),(758,34,'_wc_review_count','1'),(759,34,'_product_version','11.3.0'),(760,34,'_price','15.00'),(761,34,'_cw_badge',''),(762,34,'_cw_keyspec','Plant-based · no synthetic dyes'),(763,34,'_cw_origin','Blended in France'),(764,34,'_cw_size','3 × 25 g jars'),(765,34,'_cw_net_grams','75'),(766,34,'_cw_unit','g'),(767,34,'_cw_storage','airtight'),(768,34,'_cw_shelf','18 months'),(769,34,'_cw_allergens',''),(770,34,'_cw_heat','no'),(771,34,'_cw_restock','no'),(772,34,'_cw_notes','Mix with a few drops of water to a paste before adding to icing for streak-free colour.'),(773,34,'_wc_rating_count','a:1:{i:4;i:1;}'),(774,35,'_sku','CW-PAS-GEL'),(775,35,'_regular_price','9.95'),(776,35,'total_sales','0'),(777,35,'_tax_status','taxable'),(778,35,'_tax_class',''),(779,35,'_manage_stock','yes'),(780,35,'_backorders','no'),(781,35,'_sold_individually','no'),(782,35,'_weight','0.22'),(783,35,'_virtual','no'),(784,35,'_downloadable','no'),(785,35,'_download_limit','-1'),(786,35,'_download_expiry','-1'),(787,35,'_stock','60'),(788,35,'_stock_status','instock'),(789,35,'_wc_average_rating','5.00'),(790,35,'_wc_review_count','1'),(791,35,'_product_version','11.3.0'),(792,35,'_price','9.95'),(793,35,'_cw_badge',''),(794,35,'_cw_keyspec','160 bloom · 2 g sheets'),(795,35,'_cw_origin','Germany'),(796,35,'_cw_size','50 sheets (100 g)'),(797,35,'_cw_net_grams','100'),(798,35,'_cw_unit','g'),(799,35,'_cw_storage','pantry'),(800,35,'_cw_shelf','36 months'),(801,35,'_cw_allergens','Bovine origin.'),(802,35,'_cw_heat','no'),(803,35,'_cw_restock','no'),(804,35,'_cw_notes','Bloom in ice water for 5 minutes, squeeze, then melt into warm (not boiling) liquid.'),(805,35,'_wc_rating_count','a:1:{i:5;i:1;}'),(806,36,'_sku','CW-PAS-PECT'),(807,36,'_regular_price','11.00'),(808,36,'total_sales','0'),(809,36,'_tax_status','taxable'),(810,36,'_tax_class',''),(811,36,'_manage_stock','yes'),(812,36,'_backorders','no'),(813,36,'_sold_individually','no'),(814,36,'_weight','0.22'),(815,36,'_virtual','no'),(816,36,'_downloadable','no'),(817,36,'_download_limit','-1'),(818,36,'_download_expiry','-1'),(819,36,'_stock','40'),(820,36,'_stock_status','instock'),(821,36,'_wc_average_rating','5.00'),(822,36,'_wc_review_count','1'),(823,36,'_product_version','11.3.0'),(824,36,'_price','11.00'),(825,36,'_cw_badge',''),(826,36,'_cw_keyspec','Thermo-reversible'),(827,36,'_cw_origin','France'),(828,36,'_cw_size','100 g tub'),(829,36,'_cw_net_grams','100'),(830,36,'_cw_unit','g'),(831,36,'_cw_storage','airtight'),(832,36,'_cw_shelf','24 months'),(833,36,'_cw_allergens',''),(834,36,'_cw_heat','no'),(835,36,'_cw_restock','no'),(836,36,'_cw_notes','Always mix with 5× its weight of sugar before adding to fruit purée to avoid lumps.'),(837,36,'_wc_rating_count','a:1:{i:5;i:1;}'),(838,37,'_sku','CW-PAS-CBUT'),(839,37,'_regular_price','13.00'),(840,37,'total_sales','0'),(841,37,'_tax_status','taxable'),(842,37,'_tax_class',''),(843,37,'_manage_stock','yes'),(844,37,'_backorders','no'),(845,37,'_sold_individually','no'),(846,37,'_weight','0.55'),(847,37,'_virtual','no'),(848,37,'_downloadable','no'),(849,37,'_download_limit','-1'),(850,37,'_download_expiry','-1'),(851,37,'_stock','35'),(852,37,'_stock_status','instock'),(853,37,'_wc_average_rating','5.00'),(854,37,'_wc_review_count','1'),(855,37,'_product_version','11.3.0'),(856,37,'_price','13.00'),(857,37,'_cw_badge',''),(858,37,'_cw_keyspec','100% cocoa butter'),(859,37,'_cw_origin','Netherlands'),(860,37,'_cw_size','250 g bag'),(861,37,'_cw_net_grams','250'),(862,37,'_cw_unit','g'),(863,37,'_cw_storage','cool'),(864,37,'_cw_shelf','24 months'),(865,37,'_cw_allergens',''),(866,37,'_cw_heat','yes'),(867,37,'_cw_restock','no'),(868,37,'_cw_notes','For silk tempering, add 1% of the chocolate weight as finely grated cocoa butter at 34 °C.'),(869,37,'_wc_rating_count','a:1:{i:5;i:1;}'),(870,38,'_sku','CW-PAS-GLUC'),(871,38,'_regular_price','8.50'),(872,38,'total_sales','0'),(873,38,'_tax_status','taxable'),(874,38,'_tax_class',''),(875,38,'_manage_stock','yes'),(876,38,'_backorders','no'),(877,38,'_sold_individually','no'),(878,38,'_weight','1.10'),(879,38,'_virtual','no'),(880,38,'_downloadable','no'),(881,38,'_download_limit','-1'),(882,38,'_download_expiry','-1'),(883,38,'_stock','55'),(884,38,'_stock_status','instock'),(885,38,'_wc_average_rating','5.00'),(886,38,'_wc_review_count','1'),(887,38,'_product_version','11.3.0'),(888,38,'_price','8.50'),(889,38,'_cw_badge',''),(890,38,'_cw_keyspec','DE 42'),(891,38,'_cw_origin','France'),(892,38,'_cw_size','500 g tub'),(893,38,'_cw_net_grams','500'),(894,38,'_cw_unit','g'),(895,38,'_cw_storage','pantry'),(896,38,'_cw_shelf','24 months'),(897,38,'_cw_allergens',''),(898,38,'_cw_heat','no'),(899,38,'_cw_restock','yes'),(900,38,'_cw_notes','Wet your spoon to scoop it cleanly. Swap 10% of the sugar in caramel for glucose to prevent graining.'),(901,38,'_wc_rating_count','a:1:{i:5;i:1;}'),(902,39,'_sku','CW-KIT-CROI'),(903,39,'_regular_price','39.00'),(904,39,'_sale_price','34.00'),(905,39,'total_sales','0'),(906,39,'_tax_status','taxable'),(907,39,'_tax_class',''),(908,39,'_manage_stock','yes'),(909,39,'_backorders','no'),(910,39,'_sold_individually','no'),(911,39,'_weight','4.85'),(912,39,'_virtual','no'),(913,39,'_downloadable','no'),(914,39,'_download_limit','-1'),(915,39,'_download_expiry','-1'),(916,39,'_stock','25'),(917,39,'_stock_status','instock'),(918,39,'_wc_average_rating','4.50'),(919,39,'_wc_review_count','2'),(920,39,'_product_version','11.3.0'),(921,39,'_price','34.00'),(922,39,'_cw_badge','Gift pick'),(923,39,'_cw_keyspec','Makes 24 croissants'),(924,39,'_cw_origin','Packed in our kitchen'),(925,39,'_cw_size','Kit (2.2 kg)'),(926,39,'_cw_net_grams','2200'),(927,39,'_cw_unit','g'),(928,39,'_cw_storage','pantry'),(929,39,'_cw_shelf','6 months'),(930,39,'_cw_allergens','Contains: wheat, barley.'),(931,39,'_cw_heat','no'),(932,39,'_cw_restock','no'),(933,39,'_cw_notes','Plan for three days: mix on Friday, laminate on Saturday, bake Sunday morning.'),(934,39,'_wc_rating_count','a:2:{i:5;i:1;i:4;i:1;}'),(935,40,'_sku','CW-KIT-MAC'),(936,40,'_regular_price','34.00'),(937,40,'total_sales','0'),(938,40,'_tax_status','taxable'),(939,40,'_tax_class',''),(940,40,'_manage_stock','yes'),(941,40,'_backorders','no'),(942,40,'_sold_individually','no'),(943,40,'_weight','3.09'),(944,40,'_virtual','no'),(945,40,'_downloadable','no'),(946,40,'_download_limit','-1'),(947,40,'_download_expiry','-1'),(948,40,'_stock','20'),(949,40,'_stock_status','instock'),(950,40,'_wc_average_rating','5.00'),(951,40,'_wc_review_count','1'),(952,40,'_product_version','11.3.0'),(953,40,'_price','34.00'),(954,40,'_cw_badge',''),(955,40,'_cw_keyspec','Makes ~60 shells'),(956,40,'_cw_origin','Packed in our kitchen'),(957,40,'_cw_size','Kit (1.4 kg)'),(958,40,'_cw_net_grams','1400'),(959,40,'_cw_unit','g'),(960,40,'_cw_storage','airtight'),(961,40,'_cw_shelf','9 months'),(962,40,'_cw_allergens','Contains: almonds.'),(963,40,'_cw_heat','no'),(964,40,'_cw_restock','no'),(965,40,'_cw_notes','Age your egg whites 24 hours in the fridge and bring to room temperature before whipping.'),(966,40,'_wc_rating_count','a:1:{i:5;i:1;}'),(967,41,'_sku','CW-PLAN-STARTER-M'),(968,41,'_regular_price','24'),(969,41,'total_sales','0'),(970,41,'_tax_status','taxable'),(971,41,'_tax_class',''),(972,41,'_manage_stock','no'),(973,41,'_backorders','no'),(974,41,'_sold_individually','yes'),(975,41,'_virtual','no'),(976,41,'_downloadable','no'),(977,41,'_download_limit','-1'),(978,41,'_download_expiry','-1'),(979,41,'_stock',NULL),(980,41,'_stock_status','instock'),(981,41,'_wc_average_rating','0'),(982,41,'_wc_review_count','0'),(983,41,'_product_version','11.3.0'),(984,41,'_price','24'),(985,42,'_sku','CW-PLAN-STARTER-Q'),(986,42,'_regular_price','65'),(987,42,'total_sales','0'),(988,42,'_tax_status','taxable'),(989,42,'_tax_class',''),(990,42,'_manage_stock','no'),(991,42,'_backorders','no'),(992,42,'_sold_individually','yes'),(993,42,'_virtual','no'),(994,42,'_downloadable','no'),(995,42,'_download_limit','-1'),(996,42,'_download_expiry','-1'),(997,42,'_stock',NULL),(998,42,'_stock_status','instock'),(999,42,'_wc_average_rating','0'),(1000,42,'_wc_review_count','0'),(1001,42,'_product_version','11.3.0'),(1002,42,'_price','65'),(1003,43,'_sku','CW-PLAN-BREAD-M'),(1004,43,'_regular_price','39'),(1005,43,'total_sales','0'),(1006,43,'_tax_status','taxable'),(1007,43,'_tax_class',''),(1008,43,'_manage_stock','no'),(1009,43,'_backorders','no'),(1010,43,'_sold_individually','yes'),(1011,43,'_virtual','no'),(1012,43,'_downloadable','no'),(1013,43,'_download_limit','-1'),(1014,43,'_download_expiry','-1'),(1015,43,'_stock',NULL),(1016,43,'_stock_status','instock'),(1017,43,'_wc_average_rating','0'),(1018,43,'_wc_review_count','0'),(1019,43,'_product_version','11.3.0'),(1020,43,'_price','39'),(1021,44,'_sku','CW-PLAN-BREAD-Q'),(1022,44,'_regular_price','105'),(1023,44,'total_sales','0'),(1024,44,'_tax_status','taxable'),(1025,44,'_tax_class',''),(1026,44,'_manage_stock','no'),(1027,44,'_backorders','no'),(1028,44,'_sold_individually','yes'),(1029,44,'_virtual','no'),(1030,44,'_downloadable','no'),(1031,44,'_download_limit','-1'),(1032,44,'_download_expiry','-1'),(1033,44,'_stock',NULL),(1034,44,'_stock_status','instock'),(1035,44,'_wc_average_rating','0'),(1036,44,'_wc_review_count','0'),(1037,44,'_product_version','11.3.0'),(1038,44,'_price','105'),(1039,45,'_sku','CW-PLAN-PASTRY-M'),(1040,45,'_regular_price','59'),(1041,45,'total_sales','0'),(1042,45,'_tax_status','taxable'),(1043,45,'_tax_class',''),(1044,45,'_manage_stock','no'),(1045,45,'_backorders','no'),(1046,45,'_sold_individually','yes'),(1047,45,'_virtual','no'),(1048,45,'_downloadable','no'),(1049,45,'_download_limit','-1'),(1050,45,'_download_expiry','-1'),(1051,45,'_stock',NULL),(1052,45,'_stock_status','instock'),(1053,45,'_wc_average_rating','0'),(1054,45,'_wc_review_count','0'),(1055,45,'_product_version','11.3.0'),(1056,45,'_price','59'),(1057,46,'_sku','CW-PLAN-PASTRY-Q'),(1058,46,'_regular_price','159'),(1059,46,'total_sales','0'),(1060,46,'_tax_status','taxable'),(1061,46,'_tax_class',''),(1062,46,'_manage_stock','no'),(1063,46,'_backorders','no'),(1064,46,'_sold_individually','yes'),(1065,46,'_virtual','no'),(1066,46,'_downloadable','no'),(1067,46,'_download_limit','-1'),(1068,46,'_download_expiry','-1'),(1069,46,'_stock',NULL),(1070,46,'_stock_status','instock'),(1071,46,'_wc_average_rating','0'),(1072,46,'_wc_review_count','0'),(1073,46,'_product_version','11.3.0'),(1074,46,'_price','159'),(1075,47,'_wp_page_template','page-templates/template-booking.php'),(1076,48,'_wp_page_template','page-templates/template-pricing.php'),(1077,49,'_wp_page_template','page-templates/template-reviews.php'),(1078,50,'_wp_page_template','page-templates/template-compare.php'),(1079,51,'_wp_page_template','page-templates/template-order-status.php'),(1083,59,'_menu_item_type','custom'),(1084,59,'_menu_item_menu_item_parent','0'),(1085,59,'_menu_item_object_id','59'),(1086,59,'_menu_item_object','custom'),(1087,59,'_menu_item_target',''),(1088,59,'_menu_item_classes','a:1:{i:0;s:0:\"\";}'),(1089,59,'_menu_item_xfn',''),(1090,59,'_menu_item_url','http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/product-category/flours-grains/'),(1091,60,'_menu_item_type','custom'),(1092,60,'_menu_item_menu_item_parent','0'),(1093,60,'_menu_item_object_id','60'),(1094,60,'_menu_item_object','custom'),(1095,60,'_menu_item_target',''),(1096,60,'_menu_item_classes','a:1:{i:0;s:0:\"\";}'),(1097,60,'_menu_item_xfn',''),(1098,60,'_menu_item_url','http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/product-category/chocolate-cocoa/'),(1099,61,'_menu_item_type','custom'),(1100,61,'_menu_item_menu_item_parent','0'),(1101,61,'_menu_item_object_id','61'),(1102,61,'_menu_item_object','custom'),(1103,61,'_menu_item_target',''),(1104,61,'_menu_item_classes','a:1:{i:0;s:0:\"\";}'),(1105,61,'_menu_item_xfn',''),(1106,61,'_menu_item_url','http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/product-category/vanilla-extracts/'),(1107,62,'_menu_item_type','custom'),(1108,62,'_menu_item_menu_item_parent','0'),(1109,62,'_menu_item_object_id','62'),(1110,62,'_menu_item_object','custom'),(1111,62,'_menu_item_target',''),(1112,62,'_menu_item_classes','a:1:{i:0;s:0:\"\";}'),(1113,62,'_menu_item_xfn',''),(1114,62,'_menu_item_url','http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/product-category/leaveners-cultures/'),(1115,63,'_menu_item_type','custom'),(1116,63,'_menu_item_menu_item_parent','0'),(1117,63,'_menu_item_object_id','63'),(1118,63,'_menu_item_object','custom'),(1119,63,'_menu_item_target',''),(1120,63,'_menu_item_classes','a:1:{i:0;s:0:\"\";}'),(1121,63,'_menu_item_xfn',''),(1122,63,'_menu_item_url','http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/product-category/nuts-pastes/'),(1123,64,'_menu_item_type','custom'),(1124,64,'_menu_item_menu_item_parent','0'),(1125,64,'_menu_item_object_id','64'),(1126,64,'_menu_item_object','custom'),(1127,64,'_menu_item_target',''),(1128,64,'_menu_item_classes','a:1:{i:0;s:0:\"\";}'),(1129,64,'_menu_item_xfn',''),(1130,64,'_menu_item_url','http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/product-category/pastry-essentials/'),(1131,65,'_menu_item_type','custom'),(1132,65,'_menu_item_menu_item_parent','0'),(1133,65,'_menu_item_object_id','65'),(1134,65,'_menu_item_object','custom'),(1135,65,'_menu_item_target',''),(1136,65,'_menu_item_classes','a:1:{i:0;s:0:\"\";}'),(1137,65,'_menu_item_xfn',''),(1138,65,'_menu_item_url','http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/product-category/baking-kits/'),(1139,66,'_menu_item_type','custom'),(1140,66,'_menu_item_menu_item_parent','0'),(1141,66,'_menu_item_object_id','66'),(1142,66,'_menu_item_object','custom'),(1143,66,'_menu_item_target',''),(1144,66,'_menu_item_classes','a:1:{i:0;s:0:\"\";}'),(1145,66,'_menu_item_xfn',''),(1146,66,'_menu_item_url','http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/baking-classes/'),(1147,67,'_menu_item_type','custom'),(1148,67,'_menu_item_menu_item_parent','0'),(1149,67,'_menu_item_object_id','67'),(1150,67,'_menu_item_object','custom'),(1151,67,'_menu_item_target',''),(1152,67,'_menu_item_classes','a:1:{i:0;s:0:\"\";}'),(1153,67,'_menu_item_xfn',''),(1154,67,'_menu_item_url','http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/compare/'),(1155,68,'_menu_item_type','custom'),(1156,68,'_menu_item_menu_item_parent','0'),(1157,68,'_menu_item_object_id','68'),(1158,68,'_menu_item_object','custom'),(1159,68,'_menu_item_target',''),(1160,68,'_menu_item_classes','a:1:{i:0;s:0:\"\";}'),(1161,68,'_menu_item_xfn',''),(1162,68,'_menu_item_url','http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/shipping-cold-packs/'),(1163,69,'_menu_item_type','custom'),(1164,69,'_menu_item_menu_item_parent','0'),(1165,69,'_menu_item_object_id','69'),(1166,69,'_menu_item_object','custom'),(1167,69,'_menu_item_target',''),(1168,69,'_menu_item_classes','a:1:{i:0;s:0:\"\";}'),(1169,69,'_menu_item_xfn',''),(1170,69,'_menu_item_url','http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/track-order/'),(1171,70,'_menu_item_type','custom'),(1172,70,'_menu_item_menu_item_parent','0'),(1173,70,'_menu_item_object_id','70'),(1174,70,'_menu_item_object','custom'),(1175,70,'_menu_item_target',''),(1176,70,'_menu_item_classes','a:1:{i:0;s:0:\"\";}'),(1177,70,'_menu_item_xfn',''),(1178,70,'_menu_item_url','http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/pricing/'),(1179,71,'_menu_item_type','custom'),(1180,71,'_menu_item_menu_item_parent','0'),(1181,71,'_menu_item_object_id','71'),(1182,71,'_menu_item_object','custom'),(1183,71,'_menu_item_target',''),(1184,71,'_menu_item_classes','a:1:{i:0;s:0:\"\";}'),(1185,71,'_menu_item_xfn',''),(1186,71,'_menu_item_url','http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/reviews/'),(1187,72,'_menu_item_type','custom'),(1188,72,'_menu_item_menu_item_parent','0'),(1189,72,'_menu_item_object_id','72'),(1190,72,'_menu_item_object','custom'),(1191,72,'_menu_item_target',''),(1192,72,'_menu_item_classes','a:1:{i:0;s:0:\"\";}'),(1193,72,'_menu_item_xfn',''),(1194,72,'_menu_item_url','http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/compare/'),(1195,73,'_menu_item_type','custom'),(1196,73,'_menu_item_menu_item_parent','0'),(1197,73,'_menu_item_object_id','73'),(1198,73,'_menu_item_object','custom'),(1199,73,'_menu_item_target',''),(1200,73,'_menu_item_classes','a:1:{i:0;s:0:\"\";}'),(1201,73,'_menu_item_xfn',''),(1202,73,'_menu_item_url','http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/our-sourcing/');
/*!40000 ALTER TABLE `wp_postmeta` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wp_posts`
--

DROP TABLE IF EXISTS `wp_posts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `wp_posts` (
  `ID` bigint unsigned NOT NULL AUTO_INCREMENT,
  `post_author` bigint unsigned NOT NULL DEFAULT '0',
  `post_date` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `post_date_gmt` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `post_content` longtext COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `post_title` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `post_excerpt` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `post_status` varchar(20) COLLATE utf8mb4_unicode_520_ci NOT NULL DEFAULT 'publish',
  `comment_status` varchar(20) COLLATE utf8mb4_unicode_520_ci NOT NULL DEFAULT 'open',
  `ping_status` varchar(20) COLLATE utf8mb4_unicode_520_ci NOT NULL DEFAULT 'open',
  `post_password` varchar(255) COLLATE utf8mb4_unicode_520_ci NOT NULL DEFAULT '',
  `post_name` varchar(200) COLLATE utf8mb4_unicode_520_ci NOT NULL DEFAULT '',
  `to_ping` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `pinged` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `post_modified` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `post_modified_gmt` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `post_content_filtered` longtext COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `post_parent` bigint unsigned NOT NULL DEFAULT '0',
  `guid` varchar(255) COLLATE utf8mb4_unicode_520_ci NOT NULL DEFAULT '',
  `menu_order` int NOT NULL DEFAULT '0',
  `post_type` varchar(20) COLLATE utf8mb4_unicode_520_ci NOT NULL DEFAULT 'post',
  `post_mime_type` varchar(100) COLLATE utf8mb4_unicode_520_ci NOT NULL DEFAULT '',
  `comment_count` bigint NOT NULL DEFAULT '0',
  PRIMARY KEY (`ID`),
  KEY `post_name` (`post_name`(191)),
  KEY `type_status_date` (`post_type`,`post_status`,`post_date`,`ID`),
  KEY `post_parent` (`post_parent`),
  KEY `post_author` (`post_author`),
  KEY `type_status_author` (`post_type`,`post_status`,`post_author`)
) ENGINE=MyISAM AUTO_INCREMENT=75 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_posts`
--

LOCK TABLES `wp_posts` WRITE;
/*!40000 ALTER TABLE `wp_posts` DISABLE KEYS */;
INSERT INTO `wp_posts` VALUES (3,1,'2026-11-15 15:13:03','2026-11-15 15:13:03','<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Who we are</h2>\n<!-- /wp:heading -->\n<!-- wp:paragraph -->\n<p><strong class=\"privacy-policy-tutorial\">Suggested text: </strong>Our website address is: http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright.</p>\n<!-- /wp:paragraph -->\n<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Comments</h2>\n<!-- /wp:heading -->\n<!-- wp:paragraph -->\n<p><strong class=\"privacy-policy-tutorial\">Suggested text: </strong>When visitors leave comments on the site we collect the data shown in the comments form, and also the visitor&#8217;s IP address and browser user agent string to help spam detection.</p>\n<!-- /wp:paragraph -->\n<!-- wp:paragraph -->\n<p>An anonymized string created from your email address (also called a hash) may be provided to the Gravatar service to see if you are using it. The Gravatar service privacy policy is available here: https://automattic.com/privacy/. After approval of your comment, your profile picture is visible to the public in the context of your comment.</p>\n<!-- /wp:paragraph -->\n<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Media</h2>\n<!-- /wp:heading -->\n<!-- wp:paragraph -->\n<p><strong class=\"privacy-policy-tutorial\">Suggested text: </strong>If you upload images to the website, you should avoid uploading images with embedded location data (EXIF GPS) included. Visitors to the website can download and extract any location data from images on the website.</p>\n<!-- /wp:paragraph -->\n<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Cookies</h2>\n<!-- /wp:heading -->\n<!-- wp:paragraph -->\n<p><strong class=\"privacy-policy-tutorial\">Suggested text: </strong>If you leave a comment on our site you may opt-in to saving your name, email address and website in cookies. These are for your convenience so that you do not have to fill in your details again when you leave another comment. These cookies will last for one year.</p>\n<!-- /wp:paragraph -->\n<!-- wp:paragraph -->\n<p>If you visit our login page, we will set a temporary cookie to determine if your browser accepts cookies. This cookie contains no personal data and is discarded when you close your browser.</p>\n<!-- /wp:paragraph -->\n<!-- wp:paragraph -->\n<p>When you log in, we will also set up several cookies to save your login information and your screen display choices. Login cookies last for two days, and screen options cookies last for a year. If you select &quot;Remember Me&quot;, your login will persist for two weeks. If you log out of your account, the login cookies will be removed.</p>\n<!-- /wp:paragraph -->\n<!-- wp:paragraph -->\n<p>If you edit or publish an article, an additional cookie will be saved in your browser. This cookie includes no personal data and simply indicates the post ID of the article you just edited. It expires after 1 day.</p>\n<!-- /wp:paragraph -->\n<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Embedded content from other websites</h2>\n<!-- /wp:heading -->\n<!-- wp:paragraph -->\n<p><strong class=\"privacy-policy-tutorial\">Suggested text: </strong>Articles on this site may include embedded content (e.g. videos, images, articles, etc.). Embedded content from other websites behaves in the exact same way as if the visitor has visited the other website.</p>\n<!-- /wp:paragraph -->\n<!-- wp:paragraph -->\n<p>These websites may collect data about you, use cookies, embed additional third-party tracking, and monitor your interaction with that embedded content, including tracking your interaction with the embedded content if you have an account and are logged in to that website.</p>\n<!-- /wp:paragraph -->\n<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Who we share your data with</h2>\n<!-- /wp:heading -->\n<!-- wp:paragraph -->\n<p><strong class=\"privacy-policy-tutorial\">Suggested text: </strong>If you request a password reset, your IP address will be included in the reset email.</p>\n<!-- /wp:paragraph -->\n<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">How long we retain your data</h2>\n<!-- /wp:heading -->\n<!-- wp:paragraph -->\n<p><strong class=\"privacy-policy-tutorial\">Suggested text: </strong>If you leave a comment, the comment and its metadata are retained indefinitely. This is so we can recognize and approve any follow-up comments automatically instead of holding them in a moderation queue.</p>\n<!-- /wp:paragraph -->\n<!-- wp:paragraph -->\n<p>For users that register on our website (if any), we also store the personal information they provide in their user profile. All users can see, edit, or delete their personal information at any time (except they cannot change their username). Website administrators can also see and edit that information.</p>\n<!-- /wp:paragraph -->\n<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">What rights you have over your data</h2>\n<!-- /wp:heading -->\n<!-- wp:paragraph -->\n<p><strong class=\"privacy-policy-tutorial\">Suggested text: </strong>If you have an account on this site, or have left comments, you can request to receive an exported file of the personal data we hold about you, including any data you have provided to us. You can also request that we erase any personal data we hold about you. This does not include any data we are obliged to keep for administrative, legal, or security purposes.</p>\n<!-- /wp:paragraph -->\n<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Where your data is sent</h2>\n<!-- /wp:heading -->\n<!-- wp:paragraph -->\n<p><strong class=\"privacy-policy-tutorial\">Suggested text: </strong>Visitor comments may be checked through an automated spam detection service.</p>\n<!-- /wp:paragraph -->\n','Privacy Policy','','draft','closed','open','','privacy-policy','','','2026-11-15 15:13:03','2026-11-15 15:13:03','',0,'http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/?page_id=3',0,'page','',0),(4,0,'2026-11-15 15:13:13','2026-11-15 15:13:13','<!-- wp:page-list /-->','Navigation','','publish','closed','closed','','navigation','','','2026-11-15 15:13:13','2026-11-15 15:13:13','',0,'http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/index.php/2026/11/15/navigation/',0,'wp_navigation','',0),(5,0,'2026-11-15 15:13:41','2026-11-15 15:13:41','','woocommerce-placeholder','','inherit','open','closed','','woocommerce-placeholder','','','2026-11-15 15:13:41','2026-11-15 15:13:41','',0,'http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/wp-content/uploads/2026/11/woocommerce-placeholder.webp',0,'attachment','image/webp',0),(6,1,'2026-11-15 15:13:46','2026-11-15 15:13:46','','Shop','','publish','closed','closed','','shop','','','2026-11-15 15:13:46','2026-11-15 15:13:46','',0,'http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/shop/',0,'page','',0),(7,1,'2026-11-15 15:13:46','2026-11-15 15:13:46','<!-- wp:woocommerce/cart -->\n<div class=\"wp-block-woocommerce-cart alignwide is-loading\"><!-- wp:woocommerce/filled-cart-block -->\n<div class=\"wp-block-woocommerce-filled-cart-block\"><!-- wp:woocommerce/cart-items-block -->\n<div class=\"wp-block-woocommerce-cart-items-block\"><!-- wp:woocommerce/cart-line-items-block -->\n<div class=\"wp-block-woocommerce-cart-line-items-block\"></div>\n<!-- /wp:woocommerce/cart-line-items-block -->\n\n<!-- wp:woocommerce/product-collection {\"queryId\":0,\"query\":{\"perPage\":3,\"pages\":1,\"offset\":0,\"postType\":\"product\",\"order\":\"asc\",\"orderBy\":\"title\",\"search\":\"\",\"exclude\":[],\"inherit\":false,\"taxQuery\":[],\"isProductCollectionBlock\":true,\"featured\":false,\"woocommerceOnSale\":false,\"woocommerceStockStatus\":[\"instock\",\"outofstock\",\"onbackorder\"],\"woocommerceAttributes\":[],\"woocommerceHandPickedProducts\":[],\"filterable\":false,\"relatedBy\":{\"categories\":true,\"tags\":true}},\"tagName\":\"div\",\"displayLayout\":{\"type\":\"flex\",\"columns\":3,\"shrinkColumns\":true},\"dimensions\":{\"widthType\":\"fill\"},\"collection\":\"woocommerce/product-collection/cross-sells\",\"hideControls\":[\"filterable\"],\"queryContextIncludes\":[\"collection\"]} -->\n<div class=\"wp-block-woocommerce-product-collection\"><!-- wp:pattern {\"slug\":\"woocommerce/cart-cross-sells-message\"} /-->\n\n<!-- wp:woocommerce/product-template -->\n<!-- wp:woocommerce/product-image {\"showSaleBadge\":false,\"imageSizing\":\"thumbnail\"} -->\n<!-- wp:woocommerce/product-sale-badge {\"align\":\"right\"} /-->\n<!-- /wp:woocommerce/product-image -->\n\n<!-- wp:post-title {\"textAlign\":\"center\",\"isLink\":true,\"style\":{\"spacing\":{\"margin\":{\"bottom\":\"0.75rem\",\"top\":\"0\"}},\"typography\":{\"lineHeight\":\"1.4\"}},\"fontSize\":\"medium\",\"__woocommerceNamespace\":\"woocommerce/product-collection/product-title\"} /-->\n\n<!-- wp:woocommerce/product-price {\"textAlign\":\"center\",\"fontSize\":\"small\"} /-->\n\n<!-- wp:woocommerce/product-button {\"textAlign\":\"center\",\"fontSize\":\"small\"} /-->\n<!-- /wp:woocommerce/product-template --></div>\n<!-- /wp:woocommerce/product-collection --></div>\n\n<!-- /wp:woocommerce/cart-items-block -->\n\n<!-- wp:woocommerce/cart-totals-block -->\n<div class=\"wp-block-woocommerce-cart-totals-block\"><!-- wp:woocommerce/cart-order-summary-block -->\n<div class=\"wp-block-woocommerce-cart-order-summary-block\"><!-- wp:woocommerce/cart-order-summary-heading-block -->\n<div class=\"wp-block-woocommerce-cart-order-summary-heading-block\"></div>\n<!-- /wp:woocommerce/cart-order-summary-heading-block -->\n\n<!-- wp:woocommerce/cart-order-summary-coupon-form-block -->\n<div class=\"wp-block-woocommerce-cart-order-summary-coupon-form-block\"></div>\n<!-- /wp:woocommerce/cart-order-summary-coupon-form-block -->\n\n<!-- wp:woocommerce/cart-order-summary-subtotal-block -->\n<div class=\"wp-block-woocommerce-cart-order-summary-subtotal-block\"></div>\n<!-- /wp:woocommerce/cart-order-summary-subtotal-block -->\n\n<!-- wp:woocommerce/cart-order-summary-fee-block -->\n<div class=\"wp-block-woocommerce-cart-order-summary-fee-block\"></div>\n<!-- /wp:woocommerce/cart-order-summary-fee-block -->\n\n<!-- wp:woocommerce/cart-order-summary-discount-block -->\n<div class=\"wp-block-woocommerce-cart-order-summary-discount-block\"></div>\n<!-- /wp:woocommerce/cart-order-summary-discount-block -->\n\n<!-- wp:woocommerce/cart-order-summary-shipping-block -->\n<div class=\"wp-block-woocommerce-cart-order-summary-shipping-block\"></div>\n<!-- /wp:woocommerce/cart-order-summary-shipping-block -->\n\n<!-- wp:woocommerce/cart-order-summary-taxes-block -->\n<div class=\"wp-block-woocommerce-cart-order-summary-taxes-block\"></div>\n<!-- /wp:woocommerce/cart-order-summary-taxes-block --></div>\n<!-- /wp:woocommerce/cart-order-summary-block -->\n\n<!-- wp:woocommerce/cart-express-payment-block -->\n<div class=\"wp-block-woocommerce-cart-express-payment-block\"></div>\n<!-- /wp:woocommerce/cart-express-payment-block -->\n\n<!-- wp:woocommerce/proceed-to-checkout-block -->\n<div class=\"wp-block-woocommerce-proceed-to-checkout-block\"></div>\n<!-- /wp:woocommerce/proceed-to-checkout-block -->\n\n<!-- wp:woocommerce/cart-accepted-payment-methods-block -->\n<div class=\"wp-block-woocommerce-cart-accepted-payment-methods-block\"></div>\n<!-- /wp:woocommerce/cart-accepted-payment-methods-block --></div>\n<!-- /wp:woocommerce/cart-totals-block --></div>\n<!-- /wp:woocommerce/filled-cart-block -->\n\n<!-- wp:woocommerce/empty-cart-block -->\n<div class=\"wp-block-woocommerce-empty-cart-block\"><!-- wp:pattern {\"slug\":\"woocommerce/cart-empty-message\"} /-->\n\n<!-- wp:spacer {\"height\":\"40px\"} -->\n<div style=\"height:40px\" aria-hidden=\"true\" class=\"wp-block-spacer\"></div>\n<!-- /wp:spacer -->\n\n<!-- wp:pattern {\"slug\":\"woocommerce/cart-new-in-store-message\"} /-->\n\n<!-- wp:woocommerce/product-new {\"columns\":4,\"rows\":1} /--></div>\n<!-- /wp:woocommerce/empty-cart-block --></div>\n<!-- /wp:woocommerce/cart -->','Cart','','publish','closed','closed','','cart','','','2026-11-15 15:15:39','2026-11-15 15:15:39','',0,'http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/cart/',0,'page','',0),(8,1,'2026-11-15 15:13:46','2026-11-15 15:13:46','<!-- wp:woocommerce/checkout -->\n<div class=\"wp-block-woocommerce-checkout alignwide wc-block-checkout is-loading\"><!-- wp:woocommerce/checkout-fields-block -->\n<div class=\"wp-block-woocommerce-checkout-fields-block\"><!-- wp:woocommerce/checkout-express-payment-block -->\n<div class=\"wp-block-woocommerce-checkout-express-payment-block\"></div>\n<!-- /wp:woocommerce/checkout-express-payment-block -->\n\n<!-- wp:woocommerce/checkout-contact-information-block -->\n<div class=\"wp-block-woocommerce-checkout-contact-information-block\"></div>\n<!-- /wp:woocommerce/checkout-contact-information-block -->\n\n<!-- wp:woocommerce/checkout-shipping-method-block -->\n<div class=\"wp-block-woocommerce-checkout-shipping-method-block\"></div>\n<!-- /wp:woocommerce/checkout-shipping-method-block -->\n\n<!-- wp:woocommerce/checkout-pickup-options-block -->\n<div class=\"wp-block-woocommerce-checkout-pickup-options-block\"></div>\n<!-- /wp:woocommerce/checkout-pickup-options-block -->\n\n<!-- wp:woocommerce/checkout-shipping-address-block -->\n<div class=\"wp-block-woocommerce-checkout-shipping-address-block\"></div>\n<!-- /wp:woocommerce/checkout-shipping-address-block -->\n\n<!-- wp:woocommerce/checkout-billing-address-block -->\n<div class=\"wp-block-woocommerce-checkout-billing-address-block\"></div>\n<!-- /wp:woocommerce/checkout-billing-address-block -->\n\n<!-- wp:woocommerce/checkout-shipping-methods-block -->\n<div class=\"wp-block-woocommerce-checkout-shipping-methods-block\"></div>\n<!-- /wp:woocommerce/checkout-shipping-methods-block -->\n\n<!-- wp:woocommerce/checkout-payment-block -->\n<div class=\"wp-block-woocommerce-checkout-payment-block\"></div>\n<!-- /wp:woocommerce/checkout-payment-block -->\n\n<!-- wp:woocommerce/checkout-additional-information-block -->\n<div class=\"wp-block-woocommerce-checkout-additional-information-block\"></div>\n<!-- /wp:woocommerce/checkout-additional-information-block -->\n\n<!-- wp:woocommerce/checkout-order-note-block -->\n<div class=\"wp-block-woocommerce-checkout-order-note-block\"></div>\n<!-- /wp:woocommerce/checkout-order-note-block -->\n\n<!-- wp:woocommerce/checkout-terms-block -->\n<div class=\"wp-block-woocommerce-checkout-terms-block\"></div>\n<!-- /wp:woocommerce/checkout-terms-block -->\n\n<!-- wp:woocommerce/checkout-actions-block -->\n<div class=\"wp-block-woocommerce-checkout-actions-block\"></div>\n<!-- /wp:woocommerce/checkout-actions-block --></div>\n<!-- /wp:woocommerce/checkout-fields-block -->\n\n<!-- wp:woocommerce/checkout-totals-block -->\n<div class=\"wp-block-woocommerce-checkout-totals-block\"><!-- wp:woocommerce/checkout-order-summary-block -->\n<div class=\"wp-block-woocommerce-checkout-order-summary-block\"><!-- wp:woocommerce/checkout-order-summary-cart-items-block -->\n<div class=\"wp-block-woocommerce-checkout-order-summary-cart-items-block\"></div>\n<!-- /wp:woocommerce/checkout-order-summary-cart-items-block -->\n\n<!-- wp:woocommerce/checkout-order-summary-coupon-form-block -->\n<div class=\"wp-block-woocommerce-checkout-order-summary-coupon-form-block\"></div>\n<!-- /wp:woocommerce/checkout-order-summary-coupon-form-block -->\n\n<!-- wp:woocommerce/checkout-order-summary-subtotal-block -->\n<div class=\"wp-block-woocommerce-checkout-order-summary-subtotal-block\"></div>\n<!-- /wp:woocommerce/checkout-order-summary-subtotal-block -->\n\n<!-- wp:woocommerce/checkout-order-summary-fee-block -->\n<div class=\"wp-block-woocommerce-checkout-order-summary-fee-block\"></div>\n<!-- /wp:woocommerce/checkout-order-summary-fee-block -->\n\n<!-- wp:woocommerce/checkout-order-summary-discount-block -->\n<div class=\"wp-block-woocommerce-checkout-order-summary-discount-block\"></div>\n<!-- /wp:woocommerce/checkout-order-summary-discount-block -->\n\n<!-- wp:woocommerce/checkout-order-summary-shipping-block -->\n<div class=\"wp-block-woocommerce-checkout-order-summary-shipping-block\"></div>\n<!-- /wp:woocommerce/checkout-order-summary-shipping-block -->\n\n<!-- wp:woocommerce/checkout-order-summary-taxes-block -->\n<div class=\"wp-block-woocommerce-checkout-order-summary-taxes-block\"></div>\n<!-- /wp:woocommerce/checkout-order-summary-taxes-block --></div>\n<!-- /wp:woocommerce/checkout-order-summary-block --></div>\n<!-- /wp:woocommerce/checkout-totals-block --></div>\n<!-- /wp:woocommerce/checkout -->','Checkout','','publish','closed','closed','','checkout','','','2026-11-15 15:13:46','2026-11-15 15:13:46','',0,'http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/checkout/',0,'page','',0),(9,1,'2026-11-15 15:13:46','2026-11-15 15:13:46','<!-- wp:shortcode -->[woocommerce_my_account]<!-- /wp:shortcode -->','My account','','publish','closed','closed','','my-account','','','2026-11-15 15:13:46','2026-11-15 15:13:46','',0,'http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/my-account/',0,'page','',0),(10,1,'2026-11-15 15:13:46','0000-00-00 00:00:00','<!-- wp:paragraph -->\n<p><b>This is a sample page.</b></p>\n<!-- /wp:paragraph -->\n\n<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Overview</h2>\n<!-- /wp:heading -->\n\n<!-- wp:paragraph -->\n<p>Our refund and returns policy lasts 30 days. If 30 days have passed since your purchase, we can’t offer you a full refund or exchange.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph -->\n<p>To be eligible for a return, your item must be unused and in the same condition that you received it. It must also be in the original packaging.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph -->\n<p>Several types of goods are exempt from being returned. Perishable goods such as food, flowers, newspapers or magazines cannot be returned. We also do not accept products that are intimate or sanitary goods, hazardous materials, or flammable liquids or gases.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph -->\n<p>Additional non-returnable items:</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:list -->\n<ul>\n<li>Gift cards</li>\n<li>Downloadable software products</li>\n<li>Some health and personal care items</li>\n</ul>\n<!-- /wp:list -->\n\n<!-- wp:paragraph -->\n<p>To complete your return, we require a receipt or proof of purchase.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph -->\n<p>Please do not send your purchase back to the manufacturer.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph -->\n<p>There are certain situations where only partial refunds are granted:</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:list -->\n<ul>\n<li>Book with obvious signs of use</li>\n<li>CD, DVD, VHS tape, software, video game, cassette tape, or vinyl record that has been opened.</li>\n<li>Any item not in its original condition, is damaged or missing parts for reasons not due to our error.</li>\n<li>Any item that is returned more than 30 days after delivery</li>\n</ul>\n<!-- /wp:list -->\n\n<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Refunds</h2>\n<!-- /wp:heading -->\n\n<!-- wp:paragraph -->\n<p>Once your return is received and inspected, we will send you an email to notify you that we have received your returned item. We will also notify you of the approval or rejection of your refund.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph -->\n<p>If you are approved, then your refund will be processed, and a credit will automatically be applied to your credit card or original method of payment, within a certain amount of days.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:heading {\"level\":3} -->\n<h3 class=\"wp-block-heading\">Late or missing refunds</h3>\n<!-- /wp:heading -->\n\n<!-- wp:paragraph -->\n<p>If you haven’t received a refund yet, first check your bank account again.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph -->\n<p>Then contact your credit card company, it may take some time before your refund is officially posted.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph -->\n<p>Next contact your bank. There is often some processing time before a refund is posted.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph -->\n<p>If you’ve done all of this and you still have not received your refund yet, please contact us at {email address}.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:heading {\"level\":3} -->\n<h3 class=\"wp-block-heading\">Sale items</h3>\n<!-- /wp:heading -->\n\n<!-- wp:paragraph -->\n<p>Only regular priced items may be refunded. Sale items cannot be refunded.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Exchanges</h2>\n<!-- /wp:heading -->\n\n<!-- wp:paragraph -->\n<p>We only replace items if they are defective or damaged. If you need to exchange it for the same item, send us an email at {email address} and send your item to: {physical address}.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Gifts</h2>\n<!-- /wp:heading -->\n\n<!-- wp:paragraph -->\n<p>If the item was marked as a gift when purchased and shipped directly to you, you’ll receive a gift credit for the value of your return. Once the returned item is received, a gift certificate will be mailed to you.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph -->\n<p>If the item wasn’t marked as a gift when purchased, or the gift giver had the order shipped to themselves to give to you later, we will send a refund to the gift giver and they will find out about your return.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Shipping returns</h2>\n<!-- /wp:heading -->\n\n<!-- wp:paragraph -->\n<p>To return your product, you should mail your product to: {physical address}.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph -->\n<p>You will be responsible for paying for your own shipping costs for returning your item. Shipping costs are non-refundable. If you receive a refund, the cost of return shipping will be deducted from your refund.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph -->\n<p>Depending on where you live, the time it may take for your exchanged product to reach you may vary.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph -->\n<p>If you are returning more expensive items, you may consider using a trackable shipping service or purchasing shipping insurance. We don’t guarantee that we will receive your returned item.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Need help?</h2>\n<!-- /wp:heading -->\n\n<!-- wp:paragraph -->\n<p>Contact us at {email} for questions related to refunds and returns.</p>\n<!-- /wp:paragraph -->','Refund and Returns Policy','','draft','closed','closed','','refund_returns','','','2026-11-15 15:13:46','0000-00-00 00:00:00','',0,'http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/?page_id=10',0,'page','',0),(11,1,'2026-11-15 15:15:20','2026-11-15 15:15:20','<p>High-protein hard red wheat, stone-milled to order and sifted to keep the flavourful germ. Strong, extensible dough with a nutty, sweet crumb.</p><h3>Why bakers choose it</h3><p>Sourced from Skagit Valley, Washington and checked lot by lot in our test kitchen (13.2% protein). We only list ingredients we bake with ourselves, in sizes that make sense for a home kitchen.</p><h3>Quick tip</h3><p>Stone-milled flour absorbs more water: start at 75% hydration for sourdough and adjust. Autolyse 30–60 minutes for the most extensible dough.</p>','Stone-Milled Bread Flour','High-protein hard red wheat, stone-milled to order and sifted to keep the flavourful germ. Strong, extensible dough with a nutty, sweet crumb.','publish','open','closed','','stone-milled-bread-flour','','','2026-11-15 15:15:21','2026-11-15 15:15:21','',0,'http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/product/stone-milled-bread-flour/',0,'product','',2),(12,1,'2026-11-15 15:15:21','2026-11-15 15:15:21','<p>Finely milled soft-wheat flour with a W300 strength rating for silky Neapolitan pizza and fresh pasta.</p><h3>Why bakers choose it</h3><p>Sourced from Emilia-Romagna, Italy and checked lot by lot in our test kitchen (W300 · 12.5% protein). We only list ingredients we bake with ourselves, in sizes that make sense for a home kitchen.</p><h3>Quick tip</h3><p>For a 48-hour cold-fermented pizza dough: 62% water, 2.8% salt, 0.1% instant yeast. Ball after 24 hours.</p>','Italian Tipo “00” Pizza Flour','Finely milled soft-wheat flour with a W300 strength rating for silky Neapolitan pizza and fresh pasta.','publish','open','closed','','italian-tipo-00-pizza-flour','','','2026-11-15 15:15:21','2026-11-15 15:15:21','',0,'http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/product/italian-tipo-00-pizza-flour/',0,'product','',1),(13,1,'2026-11-15 15:15:21','2026-11-15 15:15:21','<p>The original wheat: golden, buttery and sweet. Einkorn has a weak gluten network, so it shines in cookies, quick breads and as 20–30% of a sourdough.</p><h3>Why bakers choose it</h3><p>Sourced from Montana, USA and checked lot by lot in our test kitchen (Ancient grain · 15% protein). We only list ingredients we bake with ourselves, in sizes that make sense for a home kitchen.</p><h3>Quick tip</h3><p>Use 15% less water than with modern wheat and mix gently. In cookies, swap up to 50% of the all-purpose flour 1:1.</p>','Heritage Einkorn Whole-Grain Flour','The original wheat: golden, buttery and sweet. Einkorn has a weak gluten network, so it shines in cookies, quick breads and as 20–30% of a sourdough.','publish','open','closed','','heritage-einkorn-whole-grain-flour','','','2026-11-15 15:15:22','2026-11-15 15:15:22','',0,'http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/product/heritage-einkorn-whole-grain-flour/',0,'product','',2),(14,1,'2026-11-15 15:15:22','2026-11-15 15:15:22','<p>The flour behind Paris baguettes and croissants. Slightly higher ash for flavour, moderate protein for a crisp, shattering crust.</p><h3>Why bakers choose it</h3><p>Sourced from Beauce, France and checked lot by lot in our test kitchen (11.5% protein · ash 0.65). We only list ingredients we bake with ourselves, in sizes that make sense for a home kitchen.</p><h3>Quick tip</h3><p>For croissants, combine 70% T65 with 30% bread flour for extra lift. Keep the dough and butter at 4–6 °C while laminating.</p>','French T65 Baguette & Pastry Flour','The flour behind Paris baguettes and croissants. Slightly higher ash for flavour, moderate protein for a crisp, shattering crust.','publish','open','closed','','french-t65-baguette-pastry-flour','','','2026-11-15 15:15:22','2026-11-15 15:15:22','',0,'http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/product/french-t65-baguette-pastry-flour/',0,'product','',1),(15,1,'2026-11-15 15:15:22','2026-11-15 15:15:22','<p>Brown rice, sorghum and tapioca with psyllium for structure. Swap cup-for-cup into cakes, cookies and muffins.</p><h3>Why bakers choose it</h3><p>Sourced from Blended in Oregon and checked lot by lot in our test kitchen (Certified GF · with psyllium). We only list ingredients we bake with ourselves, in sizes that make sense for a home kitchen.</p><h3>Quick tip</h3><p>Rest batters 20 minutes before baking so the starches hydrate — it removes any grittiness.</p>','Gluten-Free 1:1 Baking Blend','Brown rice, sorghum and tapioca with psyllium for structure. Swap cup-for-cup into cakes, cookies and muffins.','publish','open','closed','','gluten-free-11-baking-blend','','','2026-11-15 15:15:23','2026-11-15 15:15:23','',0,'http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/product/gluten-free-11-baking-blend/',0,'product','',1),(16,1,'2026-11-15 15:15:23','2026-11-15 15:15:23','<p>A lively, mildly tangy culture kept alive since the 1850s, dried at low temperature. Revives in about five days with any flour.</p><h3>Why bakers choose it</h3><p>Sourced from Kept in our kitchen since 2014 and checked lot by lot in our test kitchen (Revives in ~5 days). We only list ingredients we bake with ourselves, in sizes that make sense for a home kitchen.</p><h3>Quick tip</h3><p>Day 1: mix the starter with 25 g flour and 25 g water at 24–26 °C. Feed 1:1:1 every 24 hours until it doubles within 6 hours.</p>','Heirloom Sourdough Starter (Dried)','A lively, mildly tangy culture kept alive since the 1850s, dried at low temperature. Revives in about five days with any flour.','publish','open','closed','','heirloom-sourdough-starter-dried','','','2026-11-15 15:15:23','2026-11-15 15:15:23','',0,'http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/product/heirloom-sourdough-starter-dried/',0,'product','',2),(17,1,'2026-11-15 15:15:23','2026-11-15 15:15:23','<p>Instant yeast built for sweet doughs over 10% sugar — brioche, panettone and croissants rise on time instead of stalling.</p><h3>Why bakers choose it</h3><p>Sourced from France and checked lot by lot in our test kitchen (For doughs with &gt;10% sugar). We only list ingredients we bake with ourselves, in sizes that make sense for a home kitchen.</p><h3>Quick tip</h3><p>Use the same weight as regular instant yeast. Once opened, keep the brick sealed in the fridge or freezer.</p>','Osmotolerant Gold Instant Yeast','Instant yeast built for sweet doughs over 10% sugar — brioche, panettone and croissants rise on time instead of stalling.','publish','open','closed','','osmotolerant-gold-instant-yeast','','','2026-11-15 15:15:23','2026-11-15 15:15:23','',0,'http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/product/osmotolerant-gold-instant-yeast/',0,'product','',1),(18,1,'2026-11-15 15:15:24','2026-11-15 15:15:24','<p>Active enzymes convert starch to sugar for better browning, a crisper crust and a more open crumb.</p><h3>Why bakers choose it</h3><p>Sourced from Wisconsin, USA and checked lot by lot in our test kitchen (60° Lintner). We only list ingredients we bake with ourselves, in sizes that make sense for a home kitchen.</p><h3>Quick tip</h3><p>Add 0.5–1% of flour weight. More makes a gummy crumb — a little goes a long way.</p>','Diastatic Malt Powder','Active enzymes convert starch to sugar for better browning, a crisper crust and a more open crumb.','publish','open','closed','','diastatic-malt-powder','','','2026-11-15 15:15:24','2026-11-15 15:15:24','',0,'http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/product/diastatic-malt-powder/',0,'product','',1),(19,1,'2026-11-15 15:15:24','2026-11-15 15:15:24','<p>Double-acting baking powder without aluminium, so no metallic aftertaste in delicate cakes.</p><h3>Why bakers choose it</h3><p>Sourced from USA and checked lot by lot in our test kitchen (Double-acting). We only list ingredients we bake with ourselves, in sizes that make sense for a home kitchen.</p><h3>Quick tip</h3><p>Test freshness: stir ½ tsp into hot water. It should fizz immediately.</p>','Aluminium-Free Baking Powder','Double-acting baking powder without aluminium, so no metallic aftertaste in delicate cakes.','publish','open','closed','','aluminium-free-baking-powder','','','2026-11-15 15:15:24','2026-11-15 15:15:24','',0,'http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/product/aluminium-free-baking-powder/',0,'product','',1),(20,1,'2026-11-15 15:15:24','2026-11-15 15:15:24','<p>Single-origin Colombian cacao with notes of red fruit and roasted nuts. High cocoa butter for fluid tempering and glossy snap.</p><h3>Why bakers choose it</h3><p>Sourced from Tumaco, Colombia and checked lot by lot in our test kitchen (70% cacao · 38% cocoa butter). We only list ingredients we bake with ourselves, in sizes that make sense for a home kitchen.</p><h3>Quick tip</h3><p>Tempering curve: melt to 50–55 °C, cool to 28–29 °C, rework to 31–32 °C. In cookies, chop half and leave half whole for puddles and shards.</p>','70% Dark Couverture Callets','Single-origin Colombian cacao with notes of red fruit and roasted nuts. High cocoa butter for fluid tempering and glossy snap.','publish','open','closed','','70-dark-couverture-callets','','','2026-11-15 15:15:25','2026-11-15 15:15:25','',0,'http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/product/70-dark-couverture-callets/',0,'product','',2),(21,1,'2026-11-15 15:15:25','2026-11-15 15:15:25','<p>White chocolate slowly caramelised for a toasty, shortbread-and-dulce-de-leche flavour. Spectacular in cookies and ganache.</p><h3>Why bakers choose it</h3><p>Sourced from Rhône Valley, France and checked lot by lot in our test kitchen (35% cocoa butter). We only list ingredients we bake with ourselves, in sizes that make sense for a home kitchen.</p><h3>Quick tip</h3><p>Temper at 26–27 °C working temperature. For ganache, use 1:1 with cream for a pipeable set.</p>','Blond Caramelised White Chocolate 35%','White chocolate slowly caramelised for a toasty, shortbread-and-dulce-de-leche flavour. Spectacular in cookies and ganache.','publish','open','closed','','blond-caramelised-white-chocolate-35','','','2026-11-15 15:15:26','2026-11-15 15:15:26','',0,'http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/product/blond-caramelised-white-chocolate-35/',0,'product','',2),(22,1,'2026-11-15 15:15:26','2026-11-15 15:15:26','<p>Rich, high-fat alkalised cocoa with a deep red-brown colour and smooth, mellow chocolate flavour.</p><h3>Why bakers choose it</h3><p>Sourced from Zaandam, Netherlands and checked lot by lot in our test kitchen (22–24% fat · alkalised). We only list ingredients we bake with ourselves, in sizes that make sense for a home kitchen.</p><h3>Quick tip</h3><p>Pairs with baking powder (it is neutral, not acidic). Bloom it in hot coffee or water for the deepest chocolate flavour.</p>','Dutch-Process Cocoa Powder 22/24','Rich, high-fat alkalised cocoa with a deep red-brown colour and smooth, mellow chocolate flavour.','publish','open','closed','','dutch-process-cocoa-powder-22-24','','','2026-11-15 15:15:26','2026-11-15 15:15:26','',0,'http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/product/dutch-process-cocoa-powder-22-24/',0,'product','',1),(23,1,'2026-11-15 15:15:26','2026-11-15 15:15:26','<p>Non-alkalised cocoa with bright, fruity acidity — the right choice for recipes leavened with baking soda, like devil’s food cake.</p><h3>Why bakers choose it</h3><p>Sourced from Ghana and checked lot by lot in our test kitchen (10–12% fat · pH ~5.5). We only list ingredients we bake with ourselves, in sizes that make sense for a home kitchen.</p><h3>Quick tip</h3><p>Reacts with baking soda — don’t swap for Dutch-process 1:1 without adjusting the leavening.</p>','Natural Cocoa Powder','Non-alkalised cocoa with bright, fruity acidity — the right choice for recipes leavened with baking soda, like devil’s food cake.','publish','open','closed','','natural-cocoa-powder','','','2026-11-15 15:15:27','2026-11-15 15:15:27','',0,'http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/product/natural-cocoa-powder/',0,'product','',1),(24,1,'2026-11-15 15:15:27','2026-11-15 15:15:27','<p>Crunchy, bittersweet pieces of roasted cacao bean. Fold into cookies and sourdough, or infuse into cream.</p><h3>Why bakers choose it</h3><p>Sourced from Chiapas, Mexico and checked lot by lot in our test kitchen (100% cacao). We only list ingredients we bake with ourselves, in sizes that make sense for a home kitchen.</p><h3>Quick tip</h3><p>Toast at 150 °C for 5 minutes to wake up the aroma before folding in.</p>','Roasted Cacao Nibs','Crunchy, bittersweet pieces of roasted cacao bean. Fold into cookies and sourdough, or infuse into cream.','publish','open','closed','','roasted-cacao-nibs','','','2026-11-15 15:15:27','2026-11-15 15:15:27','',0,'http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/product/roasted-cacao-nibs/',0,'product','',1),(25,1,'2026-11-15 15:15:27','2026-11-15 15:15:27','<p>Plump, oily 16–18 cm beans cured by a growers’ cooperative in the SAVA region. Thousands of seeds per pod.</p><h3>Why bakers choose it</h3><p>Sourced from Sambava, Madagascar and checked lot by lot in our test kitchen (16–18 cm · 30%+ moisture). We only list ingredients we bake with ourselves, in sizes that make sense for a home kitchen.</p><h3>Quick tip</h3><p>Split lengthways and scrape. Dry the spent pod, then bury it in sugar for vanilla sugar.</p>','Madagascar Bourbon Vanilla Beans, Grade A','Plump, oily 16–18 cm beans cured by a growers’ cooperative in the SAVA region. Thousands of seeds per pod.','publish','open','closed','','madagascar-bourbon-vanilla-beans-grade-a','','','2026-11-15 15:15:28','2026-11-15 15:15:28','',0,'http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/product/madagascar-bourbon-vanilla-beans-grade-a/',0,'product','',2),(26,1,'2026-11-15 15:15:28','2026-11-15 15:15:28','<p>Concentrated extract thickened with natural gum and packed with real vanilla seeds — the look of a bean, the ease of a spoon.</p><h3>Why bakers choose it</h3><p>Sourced from Madagascar and checked lot by lot in our test kitchen (1 tsp = 1 bean). We only list ingredients we bake with ourselves, in sizes that make sense for a home kitchen.</p><h3>Quick tip</h3><p>Use 1 tsp in place of 1 vanilla bean or 1 tsp extract.</p>','Vanilla Bean Paste','Concentrated extract thickened with natural gum and packed with real vanilla seeds — the look of a bean, the ease of a spoon.','publish','open','closed','','vanilla-bean-paste','','','2026-11-15 15:15:28','2026-11-15 15:15:28','',0,'http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/product/vanilla-bean-paste/',0,'product','',1),(27,1,'2026-11-15 15:15:29','2026-11-15 15:15:29','<p>Twice the beans per litre of a standard extract, aged for 12 months. Bold enough to survive long bakes.</p><h3>Why bakers choose it</h3><p>Sourced from Madagascar beans, aged in Vermont and checked lot by lot in our test kitchen (2-fold · 35% alcohol). We only list ingredients we bake with ourselves, in sizes that make sense for a home kitchen.</p><h3>Quick tip</h3><p>Use half the amount of single-fold extract called for in a recipe.</p>','Pure Vanilla Extract, Double-Fold','Twice the beans per litre of a standard extract, aged for 12 months. Bold enough to survive long bakes.','publish','open','closed','','pure-vanilla-extract-double-fold','','','2026-11-15 15:15:29','2026-11-15 15:15:29','',0,'http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/product/pure-vanilla-extract-double-fold/',0,'product','',1),(28,1,'2026-11-15 15:15:29','2026-11-15 15:15:29','<p>Unrefined cane sugar with all its molasses — sticky, treacle-dark and wonderful in gingerbread, brownies and caramel.</p><h3>Why bakers choose it</h3><p>Sourced from Mauritius and checked lot by lot in our test kitchen (Unrefined · full molasses). We only list ingredients we bake with ourselves, in sizes that make sense for a home kitchen.</p><h3>Quick tip</h3><p>Swap for brown sugar 1:1 for chewier cookies. If it hardens, seal with a slice of bread overnight.</p>','Dark Muscovado Sugar','Unrefined cane sugar with all its molasses — sticky, treacle-dark and wonderful in gingerbread, brownies and caramel.','publish','open','closed','','dark-muscovado-sugar','','','2026-11-15 15:15:30','2026-11-15 15:15:30','',0,'http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/product/dark-muscovado-sugar/',0,'product','',1),(29,1,'2026-11-15 15:15:30','2026-11-15 15:15:30','<p>Dense nibs of compressed sugar that don’t melt in the oven — the crunchy secret of Liège waffles and chouquettes.</p><h3>Why bakers choose it</h3><p>Sourced from Tienen, Belgium and checked lot by lot in our test kitchen (Size P4 (4–6 mm)). We only list ingredients we bake with ourselves, in sizes that make sense for a home kitchen.</p><h3>Quick tip</h3><p>Fold into brioche dough during the last minute of mixing so the pearls stay whole.</p>','Belgian Pearl Sugar P4','Dense nibs of compressed sugar that don’t melt in the oven — the crunchy secret of Liège waffles and chouquettes.','publish','open','closed','','belgian-pearl-sugar-p4','','','2026-11-15 15:15:30','2026-11-15 15:15:30','',0,'http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/product/belgian-pearl-sugar-p4/',0,'product','',1),(30,1,'2026-11-15 15:15:30','2026-11-15 15:15:30','<p>Macaron-grade flour from blanched Californian almonds, milled under 0.5 mm so shells come out smooth.</p><h3>Why bakers choose it</h3><p>Sourced from Central Valley, California and checked lot by lot in our test kitchen (&lt;0.5 mm · blanched). We only list ingredients we bake with ourselves, in sizes that make sense for a home kitchen.</p><h3>Quick tip</h3><p>For macarons, blitz with powdered sugar and sift — discard anything that won’t pass through.</p>','Super-Fine Blanched Almond Flour','Macaron-grade flour from blanched Californian almonds, milled under 0.5 mm so shells come out smooth.','publish','open','closed','','super-fine-blanched-almond-flour','','','2026-11-15 15:15:31','2026-11-15 15:15:31','',0,'http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/product/super-fine-blanched-almond-flour/',0,'product','',2),(31,1,'2026-11-15 15:15:31','2026-11-15 15:15:31','<p>100% Bronte pistachios, lightly roasted and stone-ground. No sugar, no colouring — just intensely green, savoury-sweet pistachio.</p><h3>Why bakers choose it</h3><p>Sourced from Bronte, Sicily and checked lot by lot in our test kitchen (100% pistachio). We only list ingredients we bake with ourselves, in sizes that make sense for a home kitchen.</p><h3>Quick tip</h3><p>Stir before using — oil separation is natural. Use 10–15% of the cream weight for pistachio crème pâtissière.</p>','Pure Sicilian Pistachio Paste','100% Bronte pistachios, lightly roasted and stone-ground. No sugar, no colouring — just intensely green, savoury-sweet pistachio.','publish','open','closed','','pure-sicilian-pistachio-paste','','','2026-11-15 15:15:31','2026-11-15 15:15:31','',0,'http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/product/pure-sicilian-pistachio-paste/',0,'product','',2),(32,1,'2026-11-15 15:15:31','2026-11-15 15:15:31','<p>Roasted Piedmont IGP hazelnuts and caramelised sugar ground to a smooth, pourable paste.</p><h3>Why bakers choose it</h3><p>Sourced from Piedmont, Italy and checked lot by lot in our test kitchen (50% hazelnut). We only list ingredients we bake with ourselves, in sizes that make sense for a home kitchen.</p><h3>Quick tip</h3><p>Mix 2:1 with melted milk chocolate and feuilletine for a crunchy praliné insert.</p>','Piedmont Hazelnut Praliné 50%','Roasted Piedmont IGP hazelnuts and caramelised sugar ground to a smooth, pourable paste.','publish','open','closed','','piedmont-hazelnut-praline-50','','','2026-11-15 15:15:32','2026-11-15 15:15:32','',0,'http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/product/piedmont-hazelnut-praline-50/',0,'product','',1),(33,1,'2026-11-15 15:15:32','2026-11-15 15:15:32','<p>100% raspberries, freeze-dried and milled. Intense colour and real fruit tang without adding moisture.</p><h3>Why bakers choose it</h3><p>Sourced from Oregon, USA and checked lot by lot in our test kitchen (100% fruit · no added sugar). We only list ingredients we bake with ourselves, in sizes that make sense for a home kitchen.</p><h3>Quick tip</h3><p>Add 5–8% of the buttercream weight for flavour and a natural pink.</p>','Freeze-Dried Raspberry Powder','100% raspberries, freeze-dried and milled. Intense colour and real fruit tang without adding moisture.','publish','open','closed','','freeze-dried-raspberry-powder','','','2026-11-15 15:15:32','2026-11-15 15:15:32','',0,'http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/product/freeze-dried-raspberry-powder/',0,'product','',1),(34,1,'2026-11-15 15:15:32','2026-11-15 15:15:32','<p>Spirulina blue, beetroot pink and turmeric gold — plant-based powders that stay bright in buttercream and icing.</p><h3>Why bakers choose it</h3><p>Sourced from Blended in France and checked lot by lot in our test kitchen (Plant-based · no synthetic dyes). We only list ingredients we bake with ourselves, in sizes that make sense for a home kitchen.</p><h3>Quick tip</h3><p>Mix with a few drops of water to a paste before adding to icing for streak-free colour.</p>','Natural Colour Powder Trio','Spirulina blue, beetroot pink and turmeric gold — plant-based powders that stay bright in buttercream and icing.','publish','open','closed','','natural-colour-powder-trio','','','2026-11-15 15:15:33','2026-11-15 15:15:33','',0,'http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/product/natural-colour-powder-trio/',0,'product','',1),(35,1,'2026-11-15 15:15:33','2026-11-15 15:15:33','<p>Clear, odourless leaf gelatin for mousses, bavarois and mirror glazes — the pastry-chef standard.</p><h3>Why bakers choose it</h3><p>Sourced from Germany and checked lot by lot in our test kitchen (160 bloom · 2 g sheets). We only list ingredients we bake with ourselves, in sizes that make sense for a home kitchen.</p><h3>Quick tip</h3><p>Bloom in ice water for 5 minutes, squeeze, then melt into warm (not boiling) liquid.</p>','Silver Gelatin Sheets (160 Bloom)','Clear, odourless leaf gelatin for mousses, bavarois and mirror glazes — the pastry-chef standard.','publish','open','closed','','silver-gelatin-sheets-160-bloom','','','2026-11-15 15:15:33','2026-11-15 15:15:33','',0,'http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/product/silver-gelatin-sheets-160-bloom/',0,'product','',1),(36,1,'2026-11-15 15:15:33','2026-11-15 15:15:33','<p>Thermo-reversible pectin for shiny fruit glazes and nappage that can be melted and reset.</p><h3>Why bakers choose it</h3><p>Sourced from France and checked lot by lot in our test kitchen (Thermo-reversible). We only list ingredients we bake with ourselves, in sizes that make sense for a home kitchen.</p><h3>Quick tip</h3><p>Always mix with 5× its weight of sugar before adding to fruit purée to avoid lumps.</p>','Pectin NH for Glazes','Thermo-reversible pectin for shiny fruit glazes and nappage that can be melted and reset.','publish','open','closed','','pectin-nh-for-glazes','','','2026-11-15 15:15:33','2026-11-15 15:15:33','',0,'http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/product/pectin-nh-for-glazes/',0,'product','',1),(37,1,'2026-11-15 15:15:34','2026-11-15 15:15:34','<p>Pure cocoa butter for tempering with the seeding method, colouring bonbon shells and making chocolate spray.</p><h3>Why bakers choose it</h3><p>Sourced from Netherlands and checked lot by lot in our test kitchen (100% cocoa butter). We only list ingredients we bake with ourselves, in sizes that make sense for a home kitchen.</p><h3>Quick tip</h3><p>For silk tempering, add 1% of the chocolate weight as finely grated cocoa butter at 34 °C.</p>','Deodorised Cocoa Butter Callets','Pure cocoa butter for tempering with the seeding method, colouring bonbon shells and making chocolate spray.','publish','open','closed','','deodorised-cocoa-butter-callets','','','2026-11-15 15:15:34','2026-11-15 15:15:34','',0,'http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/product/deodorised-cocoa-butter-callets/',0,'product','',1),(38,1,'2026-11-15 15:15:34','2026-11-15 15:15:34','<p>Neutral syrup that keeps ganache silky, caramels chewy and sorbets scoopable by stopping sugar from crystallising.</p><h3>Why bakers choose it</h3><p>Sourced from France and checked lot by lot in our test kitchen (DE 42). We only list ingredients we bake with ourselves, in sizes that make sense for a home kitchen.</p><h3>Quick tip</h3><p>Wet your spoon to scoop it cleanly. Swap 10% of the sugar in caramel for glucose to prevent graining.</p>','Glucose Syrup DE 42','Neutral syrup that keeps ganache silky, caramels chewy and sorbets scoopable by stopping sugar from crystallising.','publish','open','closed','','glucose-syrup-de-42','','','2026-11-15 15:15:34','2026-11-15 15:15:34','',0,'http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/product/glucose-syrup-de-42/',0,'product','',1),(39,1,'2026-11-15 15:15:34','2026-11-15 15:15:34','<p>Everything except the butter for 24 croissants: T65 + bread flour, gold yeast, diastatic malt and a step-by-step lamination guide.</p><h3>Why bakers choose it</h3><p>Sourced from Packed in our kitchen and checked lot by lot in our test kitchen (Makes 24 croissants). We only list ingredients we bake with ourselves, in sizes that make sense for a home kitchen.</p><h3>Quick tip</h3><p>Plan for three days: mix on Friday, laminate on Saturday, bake Sunday morning.</p>','Croissant Weekend Kit','Everything except the butter for 24 croissants: T65 + bread flour, gold yeast, diastatic malt and a step-by-step lamination guide.','publish','open','closed','','croissant-weekend-kit','','','2026-11-15 15:15:35','2026-11-15 15:15:35','',0,'http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/product/croissant-weekend-kit/',0,'product','',2),(40,1,'2026-11-15 15:15:35','2026-11-15 15:15:35','<p>Super-fine almond flour, natural colour trio, freeze-dried raspberry and a silicone mat — with our no-fail Italian meringue method.</p><h3>Why bakers choose it</h3><p>Sourced from Packed in our kitchen and checked lot by lot in our test kitchen (Makes ~60 shells). We only list ingredients we bake with ourselves, in sizes that make sense for a home kitchen.</p><h3>Quick tip</h3><p>Age your egg whites 24 hours in the fridge and bring to room temperature before whipping.</p>','Macaron Starter Kit','Super-fine almond flour, natural colour trio, freeze-dried raspberry and a silicone mat — with our no-fail Italian meringue method.','publish','open','closed','','macaron-starter-kit','','','2026-11-15 15:15:35','2026-11-15 15:15:35','',0,'http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/product/macaron-starter-kit/',0,'product','',1),(41,1,'2026-11-15 15:15:35','2026-11-15 15:15:35','','Pantry Box: Weekend Baker (monthly)','Two specialty ingredients and a tested recipe card each month.','publish','closed','closed','','pantry-box-weekend-baker-monthly','','','2026-11-15 15:15:35','2026-11-15 15:15:35','',0,'http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/product/pantry-box-weekend-baker-monthly/',0,'product','',0),(42,1,'2026-11-15 15:15:36','2026-11-15 15:15:36','','Pantry Box: Weekend Baker (quarterly)','Two specialty ingredients and a tested recipe card each month.','publish','closed','closed','','pantry-box-weekend-baker-quarterly','','','2026-11-15 15:15:36','2026-11-15 15:15:36','',0,'http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/product/pantry-box-weekend-baker-quarterly/',0,'product','',0),(43,1,'2026-11-15 15:15:36','2026-11-15 15:15:36','','Pantry Box: Bread Bench (monthly)','Heritage flours, a rotating grain of the month and starter support.','publish','closed','closed','','pantry-box-bread-bench-monthly','','','2026-11-15 15:15:36','2026-11-15 15:15:36','',0,'http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/product/pantry-box-bread-bench-monthly/',0,'product','',0),(44,1,'2026-11-15 15:15:36','2026-11-15 15:15:36','','Pantry Box: Bread Bench (quarterly)','Heritage flours, a rotating grain of the month and starter support.','publish','closed','closed','','pantry-box-bread-bench-quarterly','','','2026-11-15 15:15:36','2026-11-15 15:15:36','',0,'http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/product/pantry-box-bread-bench-quarterly/',0,'product','',0),(45,1,'2026-11-15 15:15:37','2026-11-15 15:15:37','','Pantry Box: Pastry Pro (monthly)','Couverture, real vanilla and pastry essentials in pro quantities.','publish','closed','closed','','pantry-box-pastry-pro-monthly','','','2026-11-15 15:15:37','2026-11-15 15:15:37','',0,'http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/product/pantry-box-pastry-pro-monthly/',0,'product','',0),(46,1,'2026-11-15 15:15:37','2026-11-15 15:15:37','','Pantry Box: Pastry Pro (quarterly)','Couverture, real vanilla and pastry essentials in pro quantities.','publish','closed','closed','','pantry-box-pastry-pro-quarterly','','','2026-11-15 15:15:37','2026-11-15 15:15:37','',0,'http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/product/pantry-box-pastry-pro-quarterly/',0,'product','',0),(47,1,'2026-11-15 15:15:37','2026-11-15 15:15:37','<p>Book a free 20-minute call with a pastry chef, join a sourdough starter clinic, or spend a Saturday morning laminating croissants in our kitchen. Small groups, all ingredients included.</p>','Baking Classes & Chef Consults','Book baking classes near you: croissant & lamination classes, sourdough starter clinics and free video consults with a pastry chef. Small groups, ingredients included.','publish','closed','closed','','baking-classes','','','2026-11-15 15:15:37','2026-11-15 15:15:37','',0,'http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/baking-classes/',0,'page','',0),(48,1,'2026-11-15 15:15:37','2026-11-15 15:15:37','<p>Honest, per-100 g pricing on every ingredient, automatic bulk savings when you stock up, and a monthly Pantry Box for bakers who like a surprise.</p>','Pricing, Pantry Box & Bulk Savings','Crumbwright pricing: price per 100 g on every baking ingredient, automatic 5–10% bulk savings, Pantry Box subscription plans and shipping rates.','publish','closed','closed','','pricing','','','2026-11-15 15:15:37','2026-11-15 15:15:37','',0,'http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/pricing/',0,'page','',0),(49,1,'2026-11-15 15:15:37','2026-11-15 15:15:37','<p>Every review comes from a baker who bought the ingredient — and most tell you what they baked with it.</p>','Baker Reviews','Read honest reviews of specialty baking ingredients — couverture chocolate, vanilla, almond flour and heritage flours — and see what other bakers made with them.','publish','closed','closed','','reviews','','','2026-11-15 15:15:37','2026-11-15 15:15:37','',0,'http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/reviews/',0,'page','',0),(50,1,'2026-11-15 15:15:37','2026-11-15 15:15:37','<p>Side-by-side guides to the swaps bakers ask about most, plus a tool to compare any four products by price per 100 g, key spec and dietary needs.</p>','Compare Baking Ingredients','Compare baking ingredients side by side: Dutch-process vs natural cocoa, vanilla bean vs paste vs extract, bread flour vs “00” vs T65 — with price per 100 g.','publish','closed','closed','','compare','','','2026-11-15 15:15:37','2026-11-15 15:15:37','',0,'http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/compare/',0,'page','',0),(51,1,'2026-11-15 15:15:37','2026-11-15 15:15:37','','Track Your Order','Track your Crumbwright order without signing in — see when it’s weighed, packed, shipped and on its way to your kitchen.','publish','closed','closed','','track-order','','','2026-11-15 15:15:37','2026-11-15 15:15:37','',0,'http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/track-order/',0,'page','',0),(52,1,'2026-11-15 15:15:37','2026-11-15 15:15:37','<!-- wp:heading --><h2>Rates</h2><!-- /wp:heading -->\n<!-- wp:paragraph --><p>Flat-rate shipping is $6.95, free on orders over $59. Local kitchen-door pickup is always free — book a pickup slot on our Classes page.</p><!-- /wp:paragraph -->\n<!-- wp:heading --><h2>Chocolate in summer</h2><!-- /wp:heading -->\n<!-- wp:paragraph --><p>From May to September, heat-sensitive ingredients (marked ❄) travel with a compostable cold pack for $3.95 per order, and we ship them Monday to Wednesday only so nothing sits in a warm depot over the weekend.</p><!-- /wp:paragraph -->\n<!-- wp:heading --><h2>Bake-Happy Promise</h2><!-- /wp:heading -->\n<!-- wp:paragraph --><p>If an ingredient arrives damaged, bloomed or simply doesn’t perform, tell us within 30 days and we’ll replace or refund it.</p><!-- /wp:paragraph -->','Shipping & Cold Packs','Crumbwright shipping rates, free shipping over $59, summer cold packs for chocolate and our 30-day Bake-Happy Promise.','publish','closed','closed','','shipping-cold-packs','','','2026-11-15 15:15:37','2026-11-15 15:15:37','',0,'http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/shipping-cold-packs/',0,'page','',0),(53,1,'2026-11-15 15:15:37','2026-11-15 15:15:37','<!-- wp:paragraph --><p>We buy from 40-odd mills, cooperatives and small producers, and we publish where every ingredient comes from on its product page. If we wouldn’t bake with it, we don’t sell it.</p><!-- /wp:paragraph -->\n<!-- wp:list --><ul><li>Vanilla bought directly from a growers’ cooperative in Sambava, Madagascar, at a published price above the market floor.</li><li>Cacao from a farmer-owned fermentary in Tumaco, Colombia.</li><li>Heritage wheat grown and stone-milled in Washington’s Skagit Valley.</li></ul><!-- /wp:list -->','Our Sourcing','Where Crumbwright’s specialty baking ingredients come from: traceable vanilla, direct-trade cacao and heritage wheat from small mills and cooperatives.','publish','closed','closed','','our-sourcing','','','2026-11-15 15:15:37','2026-11-15 15:15:37','',0,'http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/our-sourcing/',0,'page','',0),(54,1,'2026-11-15 15:15:37','2026-11-15 15:15:37','','Home','','publish','closed','closed','','home','','','2026-11-15 15:15:37','2026-11-15 15:15:37','',0,'http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/home/',0,'page','',0),(55,1,'2026-11-15 15:15:37','2026-11-15 15:15:37','','Journal','Recipes, ingredient guides and baking science from the Crumbwright test kitchen.','publish','closed','closed','','journal','','','2026-11-15 15:15:37','2026-11-15 15:15:37','',0,'http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/journal/',0,'page','',0),(56,1,'2026-11-15 15:15:37','2026-11-15 15:15:37','<!-- wp:paragraph --><p>The short answer: it’s all about the leavening. Natural cocoa is acidic and reacts with baking soda; Dutch-process cocoa is neutral and needs baking powder. Swap one for the other without adjusting and you get a flat, soapy or overly dense cake. Here’s our cheat sheet, plus the recipes where it doesn’t matter at all.</p><!-- /wp:paragraph -->','Dutch-process vs natural cocoa: when the swap matters','The short answer: it’s all about the leavening. Natural cocoa is acidic and reacts with baking soda; Dutch-process cocoa is neutral and needs baking powder. Swap one for the other without adjusting and you get a flat, soapy or overly dense cake. Here’s our cheat sheet, plus the recipes where it doesn’t matter at all.','publish','open','open','','dutch-process-vs-natural-cocoa','','','2026-11-15 15:15:37','2026-11-15 15:15:37','',0,'http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/dutch-process-vs-natural-cocoa/',0,'post','',0),(57,1,'2026-11-15 15:15:37','2026-11-15 15:15:37','<!-- wp:paragraph --><p>A dried starter is a sleeping starter. Keep it warm (24–26 °C), feed it on a schedule and don’t panic on day two when it goes quiet — that’s normal. Our day-by-day log, with photos of what “ready” really looks like.</p><!-- /wp:paragraph -->','How to revive a dried sourdough starter in five days','A dried starter is a sleeping starter. Keep it warm (24–26 °C), feed it on a schedule and don’t panic on day two when it goes quiet — that’s normal. Our day-by-day log, with photos of what “ready” really looks like.','publish','open','open','','revive-dried-sourdough-starter','','','2026-11-15 15:15:37','2026-11-15 15:15:37','',0,'http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/revive-dried-sourdough-starter/',0,'post','',0),(58,1,'2026-11-15 15:15:37','2026-11-15 15:15:37','<!-- wp:paragraph --><p>Vanilla comes in beans, pastes and bottles; chocolate in 200 g bars and 1 kg bags. The only fair way to compare is per 100 g, so we calculate it for every product — and you’ll find it on every card, product page and comparison.</p><!-- /wp:paragraph -->','Why we show the price per 100 g on everything','Vanilla comes in beans, pastes and bottles; chocolate in 200 g bars and 1 kg bags. The only fair way to compare is per 100 g, so we calculate it for every product — and you’ll find it on every card, product page and comparison.','publish','open','open','','why-we-show-price-per-100g','','','2026-11-15 15:15:37','2026-11-15 15:15:37','',0,'http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/why-we-show-price-per-100g/',0,'post','',0),(59,1,'2026-11-15 15:15:37','2026-11-15 15:15:37','','Flours','','publish','closed','closed','','flours','','','2026-11-15 15:15:37','2026-11-15 15:15:37','',0,'http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/flours/',1,'nav_menu_item','',0),(60,1,'2026-11-15 15:15:38','2026-11-15 15:15:38','','Chocolate','','publish','closed','closed','','chocolate','','','2026-11-15 15:15:38','2026-11-15 15:15:38','',0,'http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/chocolate/',2,'nav_menu_item','',0),(61,1,'2026-11-15 15:15:38','2026-11-15 15:15:38','','Vanilla','','publish','closed','closed','','vanilla','','','2026-11-15 15:15:38','2026-11-15 15:15:38','',0,'http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/vanilla/',3,'nav_menu_item','',0),(62,1,'2026-11-15 15:15:38','2026-11-15 15:15:38','','Yeast & Cultures','','publish','closed','closed','','yeast-cultures','','','2026-11-15 15:15:38','2026-11-15 15:15:38','',0,'http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/yeast-cultures/',4,'nav_menu_item','',0),(63,1,'2026-11-15 15:15:38','2026-11-15 15:15:38','','Nut Pastes','','publish','closed','closed','','nut-pastes','','','2026-11-15 15:15:38','2026-11-15 15:15:38','',0,'http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/nut-pastes/',5,'nav_menu_item','',0),(64,1,'2026-11-15 15:15:38','2026-11-15 15:15:38','','Pastry Essentials','','publish','closed','closed','','pastry-essentials','','','2026-11-15 15:15:38','2026-11-15 15:15:38','',0,'http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/pastry-essentials/',6,'nav_menu_item','',0),(65,1,'2026-11-15 15:15:38','2026-11-15 15:15:38','','Kits & Gifts','','publish','closed','closed','','kits-gifts','','','2026-11-15 15:15:38','2026-11-15 15:15:38','',0,'http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/kits-gifts/',7,'nav_menu_item','',0),(66,1,'2026-11-15 15:15:38','2026-11-15 15:15:38','','Classes','','publish','closed','closed','','classes','','','2026-11-15 15:15:38','2026-11-15 15:15:38','',0,'http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/classes/',8,'nav_menu_item','',0),(67,1,'2026-11-15 15:15:38','2026-11-15 15:15:38','','Compare','','publish','closed','closed','','compare','','','2026-11-15 15:15:38','2026-11-15 15:15:38','',0,'http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/compare/',9,'nav_menu_item','',0),(68,1,'2026-11-15 15:15:38','2026-11-15 15:15:38','','Shipping & cold packs','','publish','closed','closed','','shipping-cold-packs','','','2026-11-15 15:15:38','2026-11-15 15:15:38','',0,'http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/shipping-cold-packs/',1,'nav_menu_item','',0),(69,1,'2026-11-15 15:15:38','2026-11-15 15:15:38','','Track your order','','publish','closed','closed','','track-your-order','','','2026-11-15 15:15:38','2026-11-15 15:15:38','',0,'http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/track-your-order/',2,'nav_menu_item','',0),(70,1,'2026-11-15 15:15:38','2026-11-15 15:15:38','','Pricing & Pantry Box','','publish','closed','closed','','pricing-pantry-box','','','2026-11-15 15:15:38','2026-11-15 15:15:38','',0,'http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/pricing-pantry-box/',3,'nav_menu_item','',0),(71,1,'2026-11-15 15:15:38','2026-11-15 15:15:38','','Baker reviews','','publish','closed','closed','','baker-reviews','','','2026-11-15 15:15:38','2026-11-15 15:15:38','',0,'http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/baker-reviews/',4,'nav_menu_item','',0),(72,1,'2026-11-15 15:15:38','2026-11-15 15:15:38','','Compare ingredients','','publish','closed','closed','','compare-ingredients','','','2026-11-15 15:15:38','2026-11-15 15:15:38','',0,'http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/compare-ingredients/',5,'nav_menu_item','',0),(73,1,'2026-11-15 15:15:38','2026-11-15 15:15:38','','Our sourcing','','publish','closed','closed','','our-sourcing','','','2026-11-15 15:15:38','2026-11-15 15:15:38','',0,'http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/our-sourcing/',6,'nav_menu_item','',0),(74,1,'2026-11-15 15:15:39','2026-11-15 15:15:39','<!-- wp:woocommerce/cart -->\n<div class=\"wp-block-woocommerce-cart alignwide is-loading\"><!-- wp:woocommerce/filled-cart-block -->\n<div class=\"wp-block-woocommerce-filled-cart-block\"><!-- wp:woocommerce/cart-items-block -->\n<div class=\"wp-block-woocommerce-cart-items-block\"><!-- wp:woocommerce/cart-line-items-block -->\n<div class=\"wp-block-woocommerce-cart-line-items-block\"></div>\n<!-- /wp:woocommerce/cart-line-items-block -->\n\n<!-- wp:woocommerce/product-collection {\"queryId\":0,\"query\":{\"perPage\":3,\"pages\":1,\"offset\":0,\"postType\":\"product\",\"order\":\"asc\",\"orderBy\":\"title\",\"search\":\"\",\"exclude\":[],\"inherit\":false,\"taxQuery\":[],\"isProductCollectionBlock\":true,\"featured\":false,\"woocommerceOnSale\":false,\"woocommerceStockStatus\":[\"instock\",\"outofstock\",\"onbackorder\"],\"woocommerceAttributes\":[],\"woocommerceHandPickedProducts\":[],\"filterable\":false,\"relatedBy\":{\"categories\":true,\"tags\":true}},\"tagName\":\"div\",\"displayLayout\":{\"type\":\"flex\",\"columns\":3,\"shrinkColumns\":true},\"dimensions\":{\"widthType\":\"fill\"},\"collection\":\"woocommerce/product-collection/cross-sells\",\"hideControls\":[\"filterable\"],\"queryContextIncludes\":[\"collection\"]} -->\n<div class=\"wp-block-woocommerce-product-collection\"><!-- wp:pattern {\"slug\":\"woocommerce/cart-cross-sells-message\"} /-->\n\n<!-- wp:woocommerce/product-template -->\n<!-- wp:woocommerce/product-image {\"showSaleBadge\":false,\"imageSizing\":\"thumbnail\"} -->\n<!-- wp:woocommerce/product-sale-badge {\"align\":\"right\"} /-->\n<!-- /wp:woocommerce/product-image -->\n\n<!-- wp:post-title {\"textAlign\":\"center\",\"isLink\":true,\"style\":{\"spacing\":{\"margin\":{\"bottom\":\"0.75rem\",\"top\":\"0\"}},\"typography\":{\"lineHeight\":\"1.4\"}},\"fontSize\":\"medium\",\"__woocommerceNamespace\":\"woocommerce/product-collection/product-title\"} /-->\n\n<!-- wp:woocommerce/product-price {\"textAlign\":\"center\",\"fontSize\":\"small\"} /-->\n\n<!-- wp:woocommerce/product-button {\"textAlign\":\"center\",\"fontSize\":\"small\"} /-->\n<!-- /wp:woocommerce/product-template --></div>\n<!-- /wp:woocommerce/product-collection --></div>\n\n<!-- /wp:woocommerce/cart-items-block -->\n\n<!-- wp:woocommerce/cart-totals-block -->\n<div class=\"wp-block-woocommerce-cart-totals-block\"><!-- wp:woocommerce/cart-order-summary-block -->\n<div class=\"wp-block-woocommerce-cart-order-summary-block\"><!-- wp:woocommerce/cart-order-summary-heading-block -->\n<div class=\"wp-block-woocommerce-cart-order-summary-heading-block\"></div>\n<!-- /wp:woocommerce/cart-order-summary-heading-block -->\n\n<!-- wp:woocommerce/cart-order-summary-coupon-form-block -->\n<div class=\"wp-block-woocommerce-cart-order-summary-coupon-form-block\"></div>\n<!-- /wp:woocommerce/cart-order-summary-coupon-form-block -->\n\n<!-- wp:woocommerce/cart-order-summary-subtotal-block -->\n<div class=\"wp-block-woocommerce-cart-order-summary-subtotal-block\"></div>\n<!-- /wp:woocommerce/cart-order-summary-subtotal-block -->\n\n<!-- wp:woocommerce/cart-order-summary-fee-block -->\n<div class=\"wp-block-woocommerce-cart-order-summary-fee-block\"></div>\n<!-- /wp:woocommerce/cart-order-summary-fee-block -->\n\n<!-- wp:woocommerce/cart-order-summary-discount-block -->\n<div class=\"wp-block-woocommerce-cart-order-summary-discount-block\"></div>\n<!-- /wp:woocommerce/cart-order-summary-discount-block -->\n\n<!-- wp:woocommerce/cart-order-summary-shipping-block -->\n<div class=\"wp-block-woocommerce-cart-order-summary-shipping-block\"></div>\n<!-- /wp:woocommerce/cart-order-summary-shipping-block -->\n\n<!-- wp:woocommerce/cart-order-summary-taxes-block -->\n<div class=\"wp-block-woocommerce-cart-order-summary-taxes-block\"></div>\n<!-- /wp:woocommerce/cart-order-summary-taxes-block --></div>\n<!-- /wp:woocommerce/cart-order-summary-block -->\n\n<!-- wp:woocommerce/cart-express-payment-block -->\n<div class=\"wp-block-woocommerce-cart-express-payment-block\"></div>\n<!-- /wp:woocommerce/cart-express-payment-block -->\n\n<!-- wp:woocommerce/proceed-to-checkout-block -->\n<div class=\"wp-block-woocommerce-proceed-to-checkout-block\"></div>\n<!-- /wp:woocommerce/proceed-to-checkout-block -->\n\n<!-- wp:woocommerce/cart-accepted-payment-methods-block -->\n<div class=\"wp-block-woocommerce-cart-accepted-payment-methods-block\"></div>\n<!-- /wp:woocommerce/cart-accepted-payment-methods-block --></div>\n<!-- /wp:woocommerce/cart-totals-block --></div>\n<!-- /wp:woocommerce/filled-cart-block -->\n\n<!-- wp:woocommerce/empty-cart-block -->\n<div class=\"wp-block-woocommerce-empty-cart-block\"><!-- wp:pattern {\"slug\":\"woocommerce/cart-empty-message\"} /-->\n\n<!-- wp:spacer {\"height\":\"40px\"} -->\n<div style=\"height:40px\" aria-hidden=\"true\" class=\"wp-block-spacer\"></div>\n<!-- /wp:spacer -->\n\n<!-- wp:pattern {\"slug\":\"woocommerce/cart-new-in-store-message\"} /-->\n\n<!-- wp:woocommerce/product-new {\"columns\":4,\"rows\":1} /--></div>\n<!-- /wp:woocommerce/empty-cart-block --></div>\n<!-- /wp:woocommerce/cart -->','Cart','','inherit','closed','closed','','7-revision-v1','','','2026-11-15 15:15:39','2026-11-15 15:15:39','',7,'http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/?p=74',0,'revision','',0);
/*!40000 ALTER TABLE `wp_posts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wp_term_relationships`
--

DROP TABLE IF EXISTS `wp_term_relationships`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `wp_term_relationships` (
  `object_id` bigint unsigned NOT NULL DEFAULT '0',
  `term_taxonomy_id` bigint unsigned NOT NULL DEFAULT '0',
  `term_order` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`object_id`,`term_taxonomy_id`),
  KEY `term_taxonomy_id` (`term_taxonomy_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_term_relationships`
--

LOCK TABLES `wp_term_relationships` WRITE;
/*!40000 ALTER TABLE `wp_term_relationships` DISABLE KEYS */;
INSERT INTO `wp_term_relationships` VALUES (11,16,0),(11,8,0),(11,2,0),(11,27,0),(11,26,0),(11,28,0),(11,31,0),(11,32,0),(11,14,0),(12,16,0),(12,2,0),(12,26,0),(12,28,0),(12,31,0),(12,14,0),(13,16,0),(13,8,0),(13,2,0),(13,27,0),(13,26,0),(13,28,0),(13,31,0),(13,34,0),(14,16,0),(13,14,0),(14,2,0),(14,26,0),(14,28,0),(14,31,0),(14,32,0),(14,13,0),(15,16,0),(15,2,0),(15,25,0),(15,26,0),(15,28,0),(15,33,0),(15,34,0),(15,14,0),(16,17,0),(16,8,0),(16,2,0),(16,27,0),(16,26,0),(16,28,0),(16,31,0),(16,14,0),(17,17,0),(17,2,0),(17,26,0),(17,25,0),(17,28,0),(17,30,0),(17,32,0),(17,31,0),(17,14,0),(18,17,0),(18,2,0),(18,26,0),(18,28,0),(18,31,0),(18,32,0),(18,14,0),(19,17,0),(19,2,0),(19,25,0),(19,26,0),(19,28,0),(19,30,0),(19,33,0),(19,34,0),(19,14,0),(20,18,0),(20,8,0),(20,2,0),(20,26,0),(20,25,0),(20,29,0),(20,36,0),(20,34,0),(20,33,0),(20,14,0),(21,18,0),(21,8,0),(21,2,0),(21,25,0),(21,36,0),(21,34,0),(22,18,0),(21,14,0),(22,2,0),(22,26,0),(22,25,0),(22,29,0),(22,28,0),(22,33,0),(22,34,0),(22,14,0),(23,18,0),(23,2,0),(23,26,0),(23,25,0),(23,29,0),(23,28,0),(23,33,0),(23,34,0),(23,13,0),(24,18,0),(24,2,0),(24,27,0),(24,26,0),(24,25,0),(24,34,0),(24,31,0),(24,14,0),(25,19,0),(25,8,0),(25,2,0),(25,27,0),(25,26,0),(25,25,0),(25,29,0),(25,33,0),(25,35,0),(25,32,0),(25,14,0),(26,19,0),(26,2,0),(26,26,0),(26,25,0),(26,33,0),(26,35,0),(26,34,0),(26,14,0),(27,19,0),(27,2,0),(27,26,0),(27,25,0),(27,33,0),(27,34,0),(27,14,0),(28,20,0),(28,2,0),(28,26,0),(28,25,0),(28,29,0),(28,28,0),(28,34,0),(28,33,0),(28,14,0),(29,20,0),(29,2,0),(29,26,0),(29,25,0),(29,28,0),(29,32,0),(29,33,0),(29,14,0),(30,21,0),(30,8,0),(30,2,0),(30,26,0),(30,25,0),(30,35,0),(30,33,0),(30,14,0),(31,21,0),(31,8,0),(31,2,0),(31,26,0),(31,25,0),(31,32,0),(31,35,0),(31,33,0),(31,14,0),(32,21,0),(32,2,0),(32,25,0),(32,26,0),(32,36,0),(32,32,0),(32,14,0),(33,22,0),(33,2,0),(33,26,0),(33,25,0),(33,28,0),(33,35,0),(33,33,0),(33,13,0),(34,22,0),(34,2,0),(34,26,0),(34,25,0),(34,28,0),(34,35,0),(34,33,0),(34,34,0),(34,13,0),(35,23,0),(35,2,0),(35,25,0),(35,28,0),(35,33,0),(35,36,0),(35,14,0),(36,23,0),(36,2,0),(36,26,0),(36,25,0),(36,28,0),(36,33,0),(36,32,0),(36,14,0),(37,23,0),(37,2,0),(37,26,0),(37,25,0),(37,28,0),(37,36,0),(37,14,0),(38,23,0),(38,2,0),(38,26,0),(38,25,0),(38,28,0),(38,36,0),(38,33,0),(38,14,0),(39,24,0),(39,8,0),(39,2,0),(39,26,0),(39,28,0),(39,32,0),(39,14,0),(40,24,0),(40,2,0),(40,25,0),(40,26,0),(40,35,0),(40,14,0),(41,15,0),(41,6,0),(41,7,0),(41,2,0),(42,15,0),(42,6,0),(42,7,0),(42,2,0),(43,15,0),(43,6,0),(43,7,0),(43,2,0),(44,15,0),(44,6,0),(44,7,0),(44,2,0),(45,15,0),(45,6,0),(45,7,0),(45,2,0),(46,15,0),(46,6,0),(46,7,0),(46,2,0),(56,1,0),(57,1,0),(58,1,0),(59,37,0),(60,37,0),(61,37,0),(62,37,0),(63,37,0),(64,37,0),(65,37,0),(66,37,0),(67,37,0),(68,38,0),(69,38,0),(70,38,0),(71,38,0),(72,38,0),(73,38,0);
/*!40000 ALTER TABLE `wp_term_relationships` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wp_term_taxonomy`
--

DROP TABLE IF EXISTS `wp_term_taxonomy`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `wp_term_taxonomy` (
  `term_taxonomy_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `term_id` bigint unsigned NOT NULL DEFAULT '0',
  `taxonomy` varchar(32) COLLATE utf8mb4_unicode_520_ci NOT NULL DEFAULT '',
  `description` longtext COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `parent` bigint unsigned NOT NULL DEFAULT '0',
  `count` bigint NOT NULL DEFAULT '0',
  PRIMARY KEY (`term_taxonomy_id`),
  UNIQUE KEY `term_id_taxonomy` (`term_id`,`taxonomy`),
  KEY `taxonomy` (`taxonomy`)
) ENGINE=MyISAM AUTO_INCREMENT=39 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_term_taxonomy`
--

LOCK TABLES `wp_term_taxonomy` WRITE;
/*!40000 ALTER TABLE `wp_term_taxonomy` DISABLE KEYS */;
INSERT INTO `wp_term_taxonomy` VALUES (1,1,'category','',0,3),(2,2,'product_type','',0,36),(3,3,'product_type','',0,0),(4,4,'product_type','',0,0),(5,5,'product_type','',0,0),(6,6,'product_visibility','',0,6),(7,7,'product_visibility','',0,6),(8,8,'product_visibility','',0,9),(9,9,'product_visibility','',0,0),(10,10,'product_visibility','',0,0),(11,11,'product_visibility','',0,0),(12,12,'product_visibility','',0,0),(13,13,'product_visibility','',0,4),(14,14,'product_visibility','',0,26),(15,15,'product_cat','',0,6),(16,16,'product_cat','Stone-milled bread flour, Italian “00”, French T65, heritage einkorn and a gluten-free 1:1 blend — every flour listed with its protein %, origin and price per 100 g.',0,5),(17,17,'product_cat','Heirloom sourdough starter, osmotolerant gold yeast for sweet doughs, diastatic malt and aluminium-free baking powder.',0,4),(18,18,'product_cat','Couverture callets by cacao %, blond chocolate, Dutch-process and natural cocoa powders. Ships with a cold pack in warm months.',0,5),(19,19,'product_cat','Grade A Madagascar vanilla beans, vanilla bean paste and double-fold extract — real vanilla, never vanillin.',0,3),(20,20,'product_cat','Unrefined muscovado, Belgian pearl sugar and specialty sugars that change how a bake tastes, spreads and browns.',0,2),(21,21,'product_cat','Macaron-grade almond flour, pure Sicilian pistachio paste and Piedmont hazelnut praliné.',0,3),(22,22,'product_cat','Freeze-dried fruit powders and plant-based colours — bright bakes without synthetic dyes.',0,2),(23,23,'product_cat','The ingredients pastry kitchens rely on: gelatin sheets, pectin NH, cocoa butter and glucose syrup, in home-baker sizes.',0,4),(24,24,'product_cat','Weekend project kits with every specialty ingredient pre-weighed and a tested recipe — great gifts for bakers.',0,2),(25,25,'cw_diet','Certified gluten-free or naturally free of gluten-containing grains, packed away from wheat.',0,23),(26,26,'cw_diet','No animal-derived ingredients.',0,28),(27,27,'cw_diet','Certified organic ingredients.',0,5),(28,28,'cw_diet','Contains no tree nuts or peanuts and is packed in a nut-free area.',0,20),(29,29,'cw_diet','Fair-trade certified or direct-trade with published farmgate prices.',0,5),(30,30,'cw_diet','Kosher certified.',0,2),(31,31,'cw_bake','Flours, cultures and improvers for open-crumb loaves, baguettes and pizza.',0,8),(32,32,'cw_bake','Everything for laminated doughs: strong flour, gold yeast, malt and fillings.',0,10),(33,33,'cw_bake','Cocoa, vanilla, leaveners and flours for tender, even crumbs.',0,17),(34,34,'cw_bake','Chocolate, sugars and nut flours for chewy, crisp and everything-in-between cookies.',0,12),(35,35,'cw_bake','Super-fine almond flour, fruit powders and natural colours for macarons that rise with feet.',0,7),(36,36,'cw_bake','Couverture, cocoa butter and pralinés for tempering, bonbons and ganache.',0,6),(37,37,'nav_menu','',0,9),(38,38,'nav_menu','',0,6);
/*!40000 ALTER TABLE `wp_term_taxonomy` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wp_termmeta`
--

DROP TABLE IF EXISTS `wp_termmeta`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `wp_termmeta` (
  `meta_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `term_id` bigint unsigned NOT NULL DEFAULT '0',
  `meta_key` varchar(255) COLLATE utf8mb4_unicode_520_ci DEFAULT NULL,
  `meta_value` longtext COLLATE utf8mb4_unicode_520_ci,
  PRIMARY KEY (`meta_id`),
  KEY `term_id` (`term_id`),
  KEY `meta_key` (`meta_key`(191))
) ENGINE=MyISAM AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_termmeta`
--

LOCK TABLES `wp_termmeta` WRITE;
/*!40000 ALTER TABLE `wp_termmeta` DISABLE KEYS */;
INSERT INTO `wp_termmeta` VALUES (1,16,'order','0'),(2,17,'order','0'),(3,18,'order','0'),(4,19,'order','0'),(5,20,'order','0'),(6,21,'order','0'),(7,22,'order','0'),(8,23,'order','0'),(9,24,'order','0'),(10,16,'product_count_product_cat','5'),(11,17,'product_count_product_cat','4'),(12,18,'product_count_product_cat','5'),(13,19,'product_count_product_cat','3'),(14,20,'product_count_product_cat','2'),(15,21,'product_count_product_cat','3'),(16,22,'product_count_product_cat','2'),(17,23,'product_count_product_cat','4'),(18,24,'product_count_product_cat','2'),(19,15,'product_count_product_cat','0');
/*!40000 ALTER TABLE `wp_termmeta` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wp_terms`
--

DROP TABLE IF EXISTS `wp_terms`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `wp_terms` (
  `term_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(200) COLLATE utf8mb4_unicode_520_ci NOT NULL DEFAULT '',
  `slug` varchar(200) COLLATE utf8mb4_unicode_520_ci NOT NULL DEFAULT '',
  `term_group` bigint NOT NULL DEFAULT '0',
  PRIMARY KEY (`term_id`),
  KEY `slug` (`slug`(191)),
  KEY `name` (`name`(191))
) ENGINE=MyISAM AUTO_INCREMENT=39 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_terms`
--

LOCK TABLES `wp_terms` WRITE;
/*!40000 ALTER TABLE `wp_terms` DISABLE KEYS */;
INSERT INTO `wp_terms` VALUES (1,'Uncategorized','uncategorized',0),(2,'simple','simple',0),(3,'grouped','grouped',0),(4,'variable','variable',0),(5,'external','external',0),(6,'exclude-from-search','exclude-from-search',0),(7,'exclude-from-catalog','exclude-from-catalog',0),(8,'featured','featured',0),(9,'outofstock','outofstock',0),(10,'rated-1','rated-1',0),(11,'rated-2','rated-2',0),(12,'rated-3','rated-3',0),(13,'rated-4','rated-4',0),(14,'rated-5','rated-5',0),(15,'Uncategorized','uncategorized',0),(16,'Flours &amp; Grains','flours-grains',0),(17,'Yeast, Leaveners &amp; Cultures','leaveners-cultures',0),(18,'Chocolate &amp; Cocoa','chocolate-cocoa',0),(19,'Vanilla &amp; Extracts','vanilla-extracts',0),(20,'Sugars &amp; Syrups','sugars-syrups',0),(21,'Nut Flours &amp; Pastes','nuts-pastes',0),(22,'Colours &amp; Decorating','decorating',0),(23,'Pastry Essentials','pastry-essentials',0),(24,'Bake Kits &amp; Gifts','baking-kits',0),(25,'Gluten-free','gluten-free',0),(26,'Vegan','vegan',0),(27,'Organic','organic',0),(28,'Nut-free','nut-free',0),(29,'Fair trade','fair-trade',0),(30,'Kosher','kosher',0),(31,'Bread &amp; Sourdough','bread-sourdough',0),(32,'Croissants &amp; Viennoiserie','viennoiserie',0),(33,'Cakes &amp; Cupcakes','cakes',0),(34,'Cookies &amp; Bars','cookies-bars',0),(35,'Macarons &amp; Meringues','macarons-meringues',0),(36,'Chocolate Work','chocolate-work',0),(37,'Crumbwright category bar','crumbwright-category-bar',0),(38,'Crumbwright help','crumbwright-help',0);
/*!40000 ALTER TABLE `wp_terms` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wp_usermeta`
--

DROP TABLE IF EXISTS `wp_usermeta`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `wp_usermeta` (
  `umeta_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL DEFAULT '0',
  `meta_key` varchar(255) COLLATE utf8mb4_unicode_520_ci DEFAULT NULL,
  `meta_value` longtext COLLATE utf8mb4_unicode_520_ci,
  PRIMARY KEY (`umeta_id`),
  KEY `user_id` (`user_id`),
  KEY `meta_key` (`meta_key`(191))
) ENGINE=MyISAM AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_usermeta`
--

LOCK TABLES `wp_usermeta` WRITE;
/*!40000 ALTER TABLE `wp_usermeta` DISABLE KEYS */;
INSERT INTO `wp_usermeta` VALUES (1,1,'nickname','admin'),(2,1,'first_name',''),(3,1,'last_name',''),(4,1,'description',''),(5,1,'rich_editing','true'),(6,1,'syntax_highlighting','true'),(7,1,'infinite_scrolling','true'),(8,1,'comment_shortcuts','false'),(9,1,'admin_color','modern'),(10,1,'use_ssl','0'),(11,1,'show_admin_bar_front','true'),(12,1,'locale',''),(13,1,'wp_capabilities','a:1:{s:13:\"administrator\";b:1;}'),(14,1,'wp_user_level','10'),(15,1,'dismissed_wp_pointers',''),(16,1,'show_welcome_panel','1');
/*!40000 ALTER TABLE `wp_usermeta` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wp_users`
--

DROP TABLE IF EXISTS `wp_users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `wp_users` (
  `ID` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_login` varchar(60) COLLATE utf8mb4_unicode_520_ci NOT NULL DEFAULT '',
  `user_pass` varchar(255) COLLATE utf8mb4_unicode_520_ci NOT NULL DEFAULT '',
  `user_nicename` varchar(50) COLLATE utf8mb4_unicode_520_ci NOT NULL DEFAULT '',
  `user_email` varchar(100) COLLATE utf8mb4_unicode_520_ci NOT NULL DEFAULT '',
  `user_url` varchar(100) COLLATE utf8mb4_unicode_520_ci NOT NULL DEFAULT '',
  `user_registered` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `user_activation_key` varchar(255) COLLATE utf8mb4_unicode_520_ci NOT NULL DEFAULT '',
  `user_status` int NOT NULL DEFAULT '0',
  `display_name` varchar(250) COLLATE utf8mb4_unicode_520_ci NOT NULL DEFAULT '',
  PRIMARY KEY (`ID`),
  KEY `user_login_key` (`user_login`),
  KEY `user_nicename` (`user_nicename`),
  KEY `user_email` (`user_email`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_users`
--

LOCK TABLES `wp_users` WRITE;
/*!40000 ALTER TABLE `wp_users` DISABLE KEYS */;
INSERT INTO `wp_users` VALUES (1,'admin','$wp$2y$10$rRiktvg.E11AJJQQECWOduFcft2PfRmbUfPuW5J6fcih52ngFNRze','admin','admin@example.com','http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright','2026-11-15 15:13:03','',0,'admin');
/*!40000 ALTER TABLE `wp_users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wp_wc_admin_note_actions`
--

DROP TABLE IF EXISTS `wp_wc_admin_note_actions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `wp_wc_admin_note_actions` (
  `action_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `note_id` bigint unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `label` varchar(255) COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `query` longtext COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `actioned_text` varchar(255) COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `nonce_action` varchar(255) COLLATE utf8mb4_unicode_520_ci DEFAULT NULL,
  `nonce_name` varchar(255) COLLATE utf8mb4_unicode_520_ci DEFAULT NULL,
  PRIMARY KEY (`action_id`),
  KEY `note_id` (`note_id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_wc_admin_note_actions`
--

LOCK TABLES `wp_wc_admin_note_actions` WRITE;
/*!40000 ALTER TABLE `wp_wc_admin_note_actions` DISABLE KEYS */;
INSERT INTO `wp_wc_admin_note_actions` VALUES (1,1,'notify-refund-returns-page','Edit page','http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/wp-admin/post.php?post=10&action=edit','actioned','',NULL,NULL),(2,2,'review-feature-settings','Get started','http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/wp-admin/admin.php?page=wc-settings&tab=advanced&section=features','actioned','',NULL,NULL),(3,2,'learn-more','Learn more','https://woocommerce.com/document/customer-order-withdrawal/','unactioned','',NULL,NULL);
/*!40000 ALTER TABLE `wp_wc_admin_note_actions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wp_wc_admin_notes`
--

DROP TABLE IF EXISTS `wp_wc_admin_notes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `wp_wc_admin_notes` (
  `note_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `type` varchar(20) COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `locale` varchar(20) COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `title` longtext COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `content` longtext COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `content_data` longtext COLLATE utf8mb4_unicode_520_ci,
  `status` varchar(200) COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `source` varchar(200) COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `date_created` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `date_reminder` datetime DEFAULT NULL,
  `is_snoozable` tinyint(1) NOT NULL DEFAULT '0',
  `layout` varchar(20) COLLATE utf8mb4_unicode_520_ci NOT NULL DEFAULT '',
  `image` varchar(200) COLLATE utf8mb4_unicode_520_ci DEFAULT NULL,
  `is_deleted` tinyint(1) NOT NULL DEFAULT '0',
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `icon` varchar(200) COLLATE utf8mb4_unicode_520_ci NOT NULL DEFAULT 'info',
  PRIMARY KEY (`note_id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_wc_admin_notes`
--

LOCK TABLES `wp_wc_admin_notes` WRITE;
/*!40000 ALTER TABLE `wp_wc_admin_notes` DISABLE KEYS */;
INSERT INTO `wp_wc_admin_notes` VALUES (1,'wc-refund-returns-page','info','en_US','Setup a Refund and Returns Policy page to boost your store\'s credibility.','We have created a sample draft Refund and Returns Policy page for you. Please have a look and update it to fit your store.','{}','unactioned','woocommerce-core','2026-11-15 15:14:11',NULL,0,'plain','',0,0,'info'),(2,'wc-admin-order-withdrawal-feature','info','en_US','Enable order withdrawal for EU regulatory requirements','Stores selling to EU countries may need to offer customers a way to withdraw from qualifying orders. Review how to enable the order withdrawal feature in the Advanced settings.','{}','unactioned','woocommerce-admin','2026-11-15 15:15:39',NULL,0,'plain','',0,0,'info');
/*!40000 ALTER TABLE `wp_wc_admin_notes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wp_wc_category_lookup`
--

DROP TABLE IF EXISTS `wp_wc_category_lookup`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `wp_wc_category_lookup` (
  `category_tree_id` bigint unsigned NOT NULL,
  `category_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`category_tree_id`,`category_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_wc_category_lookup`
--

LOCK TABLES `wp_wc_category_lookup` WRITE;
/*!40000 ALTER TABLE `wp_wc_category_lookup` DISABLE KEYS */;
INSERT INTO `wp_wc_category_lookup` VALUES (16,16),(17,17),(18,18),(19,19),(20,20),(21,21),(22,22),(23,23),(24,24);
/*!40000 ALTER TABLE `wp_wc_category_lookup` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wp_wc_customer_lookup`
--

DROP TABLE IF EXISTS `wp_wc_customer_lookup`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `wp_wc_customer_lookup` (
  `customer_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `username` varchar(60) COLLATE utf8mb4_unicode_520_ci NOT NULL DEFAULT '',
  `first_name` varchar(255) COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `last_name` varchar(255) COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_520_ci DEFAULT NULL,
  `date_last_active` timestamp NULL DEFAULT NULL,
  `date_registered` timestamp NULL DEFAULT NULL,
  `country` char(2) COLLATE utf8mb4_unicode_520_ci NOT NULL DEFAULT '',
  `postcode` varchar(20) COLLATE utf8mb4_unicode_520_ci NOT NULL DEFAULT '',
  `city` varchar(100) COLLATE utf8mb4_unicode_520_ci NOT NULL DEFAULT '',
  `state` varchar(100) COLLATE utf8mb4_unicode_520_ci NOT NULL DEFAULT '',
  `billing_phone` varchar(100) COLLATE utf8mb4_unicode_520_ci NOT NULL DEFAULT '',
  `shipping_phone` varchar(100) COLLATE utf8mb4_unicode_520_ci NOT NULL DEFAULT '',
  PRIMARY KEY (`customer_id`),
  UNIQUE KEY `user_id` (`user_id`),
  KEY `email` (`email`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_wc_customer_lookup`
--

LOCK TABLES `wp_wc_customer_lookup` WRITE;
/*!40000 ALTER TABLE `wp_wc_customer_lookup` DISABLE KEYS */;
/*!40000 ALTER TABLE `wp_wc_customer_lookup` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wp_wc_download_log`
--

DROP TABLE IF EXISTS `wp_wc_download_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `wp_wc_download_log` (
  `download_log_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `timestamp` datetime NOT NULL,
  `permission_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `user_ip_address` varchar(100) COLLATE utf8mb4_unicode_520_ci DEFAULT '',
  PRIMARY KEY (`download_log_id`),
  KEY `permission_id` (`permission_id`),
  KEY `timestamp` (`timestamp`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_wc_download_log`
--

LOCK TABLES `wp_wc_download_log` WRITE;
/*!40000 ALTER TABLE `wp_wc_download_log` DISABLE KEYS */;
/*!40000 ALTER TABLE `wp_wc_download_log` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wp_wc_order_addresses`
--

DROP TABLE IF EXISTS `wp_wc_order_addresses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `wp_wc_order_addresses` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint unsigned NOT NULL,
  `address_type` varchar(20) COLLATE utf8mb4_unicode_520_ci DEFAULT NULL,
  `first_name` text COLLATE utf8mb4_unicode_520_ci,
  `last_name` text COLLATE utf8mb4_unicode_520_ci,
  `company` text COLLATE utf8mb4_unicode_520_ci,
  `address_1` text COLLATE utf8mb4_unicode_520_ci,
  `address_2` text COLLATE utf8mb4_unicode_520_ci,
  `city` text COLLATE utf8mb4_unicode_520_ci,
  `state` text COLLATE utf8mb4_unicode_520_ci,
  `postcode` text COLLATE utf8mb4_unicode_520_ci,
  `country` text COLLATE utf8mb4_unicode_520_ci,
  `email` varchar(320) COLLATE utf8mb4_unicode_520_ci DEFAULT NULL,
  `phone` varchar(100) COLLATE utf8mb4_unicode_520_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `address_type_order_id` (`address_type`,`order_id`),
  KEY `order_id` (`order_id`),
  KEY `email` (`email`(191)),
  KEY `phone` (`phone`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_wc_order_addresses`
--

LOCK TABLES `wp_wc_order_addresses` WRITE;
/*!40000 ALTER TABLE `wp_wc_order_addresses` DISABLE KEYS */;
/*!40000 ALTER TABLE `wp_wc_order_addresses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wp_wc_order_coupon_lookup`
--

DROP TABLE IF EXISTS `wp_wc_order_coupon_lookup`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `wp_wc_order_coupon_lookup` (
  `order_id` bigint unsigned NOT NULL,
  `coupon_id` bigint NOT NULL,
  `date_created` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `discount_amount` double NOT NULL DEFAULT '0',
  PRIMARY KEY (`order_id`,`coupon_id`),
  KEY `coupon_id` (`coupon_id`),
  KEY `date_created` (`date_created`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_wc_order_coupon_lookup`
--

LOCK TABLES `wp_wc_order_coupon_lookup` WRITE;
/*!40000 ALTER TABLE `wp_wc_order_coupon_lookup` DISABLE KEYS */;
/*!40000 ALTER TABLE `wp_wc_order_coupon_lookup` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wp_wc_order_operational_data`
--

DROP TABLE IF EXISTS `wp_wc_order_operational_data`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `wp_wc_order_operational_data` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint unsigned DEFAULT NULL,
  `created_via` varchar(100) COLLATE utf8mb4_unicode_520_ci DEFAULT NULL,
  `woocommerce_version` varchar(20) COLLATE utf8mb4_unicode_520_ci DEFAULT NULL,
  `prices_include_tax` tinyint(1) DEFAULT NULL,
  `coupon_usages_are_counted` tinyint(1) DEFAULT NULL,
  `download_permission_granted` tinyint(1) DEFAULT NULL,
  `cart_hash` varchar(100) COLLATE utf8mb4_unicode_520_ci DEFAULT NULL,
  `new_order_email_sent` tinyint(1) DEFAULT NULL,
  `order_key` varchar(100) COLLATE utf8mb4_unicode_520_ci DEFAULT NULL,
  `order_stock_reduced` tinyint(1) DEFAULT NULL,
  `date_paid_gmt` datetime DEFAULT NULL,
  `date_completed_gmt` datetime DEFAULT NULL,
  `shipping_tax_amount` decimal(26,8) DEFAULT NULL,
  `shipping_total_amount` decimal(26,8) DEFAULT NULL,
  `discount_tax_amount` decimal(26,8) DEFAULT NULL,
  `discount_total_amount` decimal(26,8) DEFAULT NULL,
  `recorded_sales` tinyint(1) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `order_id` (`order_id`),
  KEY `order_key` (`order_key`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_wc_order_operational_data`
--

LOCK TABLES `wp_wc_order_operational_data` WRITE;
/*!40000 ALTER TABLE `wp_wc_order_operational_data` DISABLE KEYS */;
/*!40000 ALTER TABLE `wp_wc_order_operational_data` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wp_wc_order_product_lookup`
--

DROP TABLE IF EXISTS `wp_wc_order_product_lookup`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `wp_wc_order_product_lookup` (
  `order_item_id` bigint unsigned NOT NULL,
  `order_id` bigint unsigned NOT NULL,
  `product_id` bigint unsigned NOT NULL,
  `variation_id` bigint unsigned NOT NULL,
  `customer_id` bigint unsigned DEFAULT NULL,
  `date_created` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `product_qty` int NOT NULL,
  `product_net_revenue` double NOT NULL DEFAULT '0',
  `product_gross_revenue` double NOT NULL DEFAULT '0',
  `coupon_amount` double NOT NULL DEFAULT '0',
  `tax_amount` double NOT NULL DEFAULT '0',
  `shipping_amount` double NOT NULL DEFAULT '0',
  `shipping_tax_amount` double NOT NULL DEFAULT '0',
  PRIMARY KEY (`order_item_id`,`order_id`),
  KEY `order_id` (`order_id`),
  KEY `product_id` (`product_id`),
  KEY `customer_id` (`customer_id`),
  KEY `date_created` (`date_created`),
  KEY `customer_product_date` (`customer_id`,`product_id`,`date_created`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_wc_order_product_lookup`
--

LOCK TABLES `wp_wc_order_product_lookup` WRITE;
/*!40000 ALTER TABLE `wp_wc_order_product_lookup` DISABLE KEYS */;
/*!40000 ALTER TABLE `wp_wc_order_product_lookup` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wp_wc_order_stats`
--

DROP TABLE IF EXISTS `wp_wc_order_stats`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `wp_wc_order_stats` (
  `order_id` bigint unsigned NOT NULL,
  `parent_id` bigint unsigned NOT NULL DEFAULT '0',
  `date_created` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `date_created_gmt` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `date_paid` datetime DEFAULT '0000-00-00 00:00:00',
  `date_completed` datetime DEFAULT '0000-00-00 00:00:00',
  `num_items_sold` int NOT NULL DEFAULT '0',
  `total_sales` double NOT NULL DEFAULT '0',
  `tax_total` double NOT NULL DEFAULT '0',
  `shipping_total` double NOT NULL DEFAULT '0',
  `net_total` double NOT NULL DEFAULT '0',
  `returning_customer` tinyint(1) DEFAULT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `customer_id` bigint unsigned NOT NULL,
  `payment_method` varchar(100) COLLATE utf8mb4_unicode_520_ci DEFAULT NULL,
  PRIMARY KEY (`order_id`),
  KEY `date_created` (`date_created`),
  KEY `customer_id` (`customer_id`),
  KEY `status` (`status`),
  KEY `idx_date_paid_status_parent` (`date_paid`,`status`,`parent_id`),
  KEY `idx_payment_method_date_paid_status` (`payment_method`,`date_paid`,`status`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_wc_order_stats`
--

LOCK TABLES `wp_wc_order_stats` WRITE;
/*!40000 ALTER TABLE `wp_wc_order_stats` DISABLE KEYS */;
/*!40000 ALTER TABLE `wp_wc_order_stats` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wp_wc_order_tax_lookup`
--

DROP TABLE IF EXISTS `wp_wc_order_tax_lookup`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `wp_wc_order_tax_lookup` (
  `order_id` bigint unsigned NOT NULL,
  `tax_rate_id` bigint unsigned NOT NULL,
  `order_item_id` bigint unsigned NOT NULL DEFAULT '0',
  `date_created` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `shipping_tax` double NOT NULL DEFAULT '0',
  `order_tax` double NOT NULL DEFAULT '0',
  `total_tax` double NOT NULL DEFAULT '0',
  `taxable_amount` double NOT NULL DEFAULT '0',
  `order_taxable_amount` double DEFAULT NULL,
  `shipping_taxable_amount` double DEFAULT NULL,
  PRIMARY KEY (`order_id`,`tax_rate_id`,`order_item_id`),
  KEY `tax_rate_id` (`tax_rate_id`),
  KEY `date_created` (`date_created`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_wc_order_tax_lookup`
--

LOCK TABLES `wp_wc_order_tax_lookup` WRITE;
/*!40000 ALTER TABLE `wp_wc_order_tax_lookup` DISABLE KEYS */;
/*!40000 ALTER TABLE `wp_wc_order_tax_lookup` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wp_wc_orders`
--

DROP TABLE IF EXISTS `wp_wc_orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `wp_wc_orders` (
  `id` bigint unsigned NOT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_520_ci DEFAULT NULL,
  `currency` varchar(10) COLLATE utf8mb4_unicode_520_ci DEFAULT NULL,
  `type` varchar(20) COLLATE utf8mb4_unicode_520_ci DEFAULT NULL,
  `tax_amount` decimal(26,8) DEFAULT NULL,
  `total_amount` decimal(26,8) DEFAULT NULL,
  `customer_id` bigint unsigned DEFAULT NULL,
  `billing_email` varchar(320) COLLATE utf8mb4_unicode_520_ci DEFAULT NULL,
  `date_created_gmt` datetime DEFAULT NULL,
  `date_updated_gmt` datetime DEFAULT NULL,
  `parent_order_id` bigint unsigned DEFAULT NULL,
  `payment_method` varchar(100) COLLATE utf8mb4_unicode_520_ci DEFAULT NULL,
  `payment_method_title` text COLLATE utf8mb4_unicode_520_ci,
  `transaction_id` varchar(100) COLLATE utf8mb4_unicode_520_ci DEFAULT NULL,
  `ip_address` varchar(100) COLLATE utf8mb4_unicode_520_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_520_ci,
  `customer_note` text COLLATE utf8mb4_unicode_520_ci,
  PRIMARY KEY (`id`),
  KEY `status` (`status`),
  KEY `date_created` (`date_created_gmt`),
  KEY `customer_id_billing_email` (`customer_id`,`billing_email`(171)),
  KEY `customer_id_status` (`customer_id`,`status`),
  KEY `billing_email` (`billing_email`(191)),
  KEY `transaction_id` (`transaction_id`(20)),
  KEY `type_status_date` (`type`,`status`,`date_created_gmt`),
  KEY `parent_order_id` (`parent_order_id`),
  KEY `date_updated` (`date_updated_gmt`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_wc_orders`
--

LOCK TABLES `wp_wc_orders` WRITE;
/*!40000 ALTER TABLE `wp_wc_orders` DISABLE KEYS */;
/*!40000 ALTER TABLE `wp_wc_orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wp_wc_orders_meta`
--

DROP TABLE IF EXISTS `wp_wc_orders_meta`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `wp_wc_orders_meta` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint unsigned DEFAULT NULL,
  `meta_key` varchar(255) COLLATE utf8mb4_unicode_520_ci DEFAULT NULL,
  `meta_value` text COLLATE utf8mb4_unicode_520_ci,
  PRIMARY KEY (`id`),
  KEY `meta_key_value` (`meta_key`(50),`meta_value`(20)),
  KEY `order_id_meta_key_meta_value` (`order_id`,`meta_key`(100),`meta_value`(82))
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_wc_orders_meta`
--

LOCK TABLES `wp_wc_orders_meta` WRITE;
/*!40000 ALTER TABLE `wp_wc_orders_meta` DISABLE KEYS */;
/*!40000 ALTER TABLE `wp_wc_orders_meta` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wp_wc_product_attributes_lookup`
--

DROP TABLE IF EXISTS `wp_wc_product_attributes_lookup`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `wp_wc_product_attributes_lookup` (
  `product_id` bigint NOT NULL,
  `product_or_parent_id` bigint NOT NULL,
  `taxonomy` varchar(32) COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `term_id` bigint NOT NULL,
  `is_variation_attribute` tinyint(1) NOT NULL,
  `in_stock` tinyint(1) NOT NULL,
  PRIMARY KEY (`product_or_parent_id`,`term_id`,`product_id`,`taxonomy`),
  KEY `is_variation_attribute_term_id` (`is_variation_attribute`,`term_id`),
  KEY `taxonomy_term_id_in_stock_product_or_parent_id` (`taxonomy`,`term_id`,`in_stock`,`product_or_parent_id`),
  KEY `product_id` (`product_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_wc_product_attributes_lookup`
--

LOCK TABLES `wp_wc_product_attributes_lookup` WRITE;
/*!40000 ALTER TABLE `wp_wc_product_attributes_lookup` DISABLE KEYS */;
/*!40000 ALTER TABLE `wp_wc_product_attributes_lookup` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wp_wc_product_download_directories`
--

DROP TABLE IF EXISTS `wp_wc_product_download_directories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `wp_wc_product_download_directories` (
  `url_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `url` varchar(256) COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `enabled` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`url_id`),
  KEY `url` (`url`(191))
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_wc_product_download_directories`
--

LOCK TABLES `wp_wc_product_download_directories` WRITE;
/*!40000 ALTER TABLE `wp_wc_product_download_directories` DISABLE KEYS */;
INSERT INTO `wp_wc_product_download_directories` VALUES (1,'file://C:/wamp64/www/sites/crumbwright-baking-pantry-animated/crumbwright/wp-content/uploads/woocommerce_uploads/',1),(2,'http://localhost/sites/crumbwright-baking-pantry-animated/crumbwright/wp-content/uploads/woocommerce_uploads/',1);
/*!40000 ALTER TABLE `wp_wc_product_download_directories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wp_wc_product_meta_lookup`
--

DROP TABLE IF EXISTS `wp_wc_product_meta_lookup`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `wp_wc_product_meta_lookup` (
  `product_id` bigint NOT NULL,
  `sku` varchar(100) COLLATE utf8mb4_unicode_520_ci DEFAULT '',
  `global_unique_id` varchar(100) COLLATE utf8mb4_unicode_520_ci DEFAULT '',
  `virtual` tinyint(1) DEFAULT '0',
  `downloadable` tinyint(1) DEFAULT '0',
  `min_price` decimal(19,4) DEFAULT NULL,
  `max_price` decimal(19,4) DEFAULT NULL,
  `onsale` tinyint(1) DEFAULT '0',
  `stock_quantity` double DEFAULT NULL,
  `stock_status` varchar(100) COLLATE utf8mb4_unicode_520_ci DEFAULT 'instock',
  `rating_count` bigint DEFAULT '0',
  `average_rating` decimal(3,2) DEFAULT '0.00',
  `total_sales` bigint DEFAULT '0',
  `tax_status` varchar(100) COLLATE utf8mb4_unicode_520_ci DEFAULT 'taxable',
  `tax_class` varchar(100) COLLATE utf8mb4_unicode_520_ci DEFAULT '',
  PRIMARY KEY (`product_id`),
  KEY `virtual` (`virtual`),
  KEY `downloadable` (`downloadable`),
  KEY `stock_status` (`stock_status`),
  KEY `stock_quantity` (`stock_quantity`),
  KEY `onsale` (`onsale`),
  KEY `min_max_price` (`min_price`,`max_price`),
  KEY `sku` (`sku`(50)),
  KEY `global_unique_id` (`global_unique_id`(50))
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_wc_product_meta_lookup`
--

LOCK TABLES `wp_wc_product_meta_lookup` WRITE;
/*!40000 ALTER TABLE `wp_wc_product_meta_lookup` DISABLE KEYS */;
INSERT INTO `wp_wc_product_meta_lookup` VALUES (11,'CW-FLR-BREAD','',0,0,9.5000,9.5000,0,120,'instock',2,4.50,0,'taxable',''),(12,'CW-FLR-00','',0,0,7.9500,7.9500,0,90,'instock',1,5.00,0,'taxable',''),(13,'CW-FLR-EINK','',0,0,12.9500,12.9500,0,40,'instock',2,4.50,0,'taxable',''),(14,'CW-FLR-T65','',0,0,8.9500,8.9500,0,70,'instock',1,4.00,0,'taxable',''),(15,'CW-FLR-GF','',0,0,9.9500,9.9500,1,60,'instock',1,5.00,0,'taxable',''),(16,'CW-LEV-SOUR','',0,0,9.0000,9.0000,0,150,'instock',1,5.00,0,'taxable',''),(17,'CW-LEV-GOLD','',0,0,6.5000,6.5000,0,80,'instock',1,5.00,0,'taxable',''),(18,'CW-LEV-MALT','',0,0,7.2500,7.2500,0,45,'instock',1,5.00,0,'taxable',''),(19,'CW-LEV-BP','',0,0,5.5000,5.5000,0,100,'instock',1,5.00,0,'taxable',''),(20,'CW-CHO-70','',0,0,22.0000,22.0000,0,70,'instock',1,5.00,0,'taxable',''),(21,'CW-CHO-BLOND','',0,0,14.5000,14.5000,0,40,'instock',2,4.50,0,'taxable',''),(22,'CW-CHO-DUTCH','',0,0,12.0000,12.0000,0,85,'instock',1,5.00,0,'taxable',''),(23,'CW-CHO-NAT','',0,0,9.9500,9.9500,0,55,'instock',1,4.00,0,'taxable',''),(24,'CW-CHO-NIBS','',0,0,10.5000,10.5000,0,50,'instock',1,5.00,0,'taxable',''),(25,'CW-VAN-BEAN5','',0,0,18.0000,18.0000,0,60,'instock',1,5.00,0,'taxable',''),(26,'CW-VAN-PASTE','',0,0,16.5000,16.5000,0,75,'instock',1,5.00,0,'taxable',''),(27,'CW-VAN-EXT2','',0,0,21.0000,21.0000,0,65,'instock',1,5.00,0,'taxable',''),(28,'CW-SUG-MUSC','',0,0,6.9500,6.9500,0,90,'instock',1,5.00,0,'taxable',''),(29,'CW-SUG-PEARL','',0,0,8.5000,8.5000,0,45,'instock',1,5.00,0,'taxable',''),(30,'CW-NUT-ALM','',0,0,15.5000,15.5000,0,80,'instock',1,5.00,0,'taxable',''),(31,'CW-NUT-PIST','',0,0,24.0000,24.0000,0,30,'instock',1,5.00,0,'taxable',''),(32,'CW-NUT-PRAL','',0,0,16.0000,16.0000,0,35,'instock',1,5.00,0,'taxable',''),(33,'CW-DEC-RASP','',0,0,13.5000,13.5000,0,50,'instock',1,4.00,0,'taxable',''),(34,'CW-DEC-TRIO','',0,0,15.0000,15.0000,0,45,'instock',1,4.00,0,'taxable',''),(35,'CW-PAS-GEL','',0,0,9.9500,9.9500,0,60,'instock',1,5.00,0,'taxable',''),(36,'CW-PAS-PECT','',0,0,11.0000,11.0000,0,40,'instock',1,5.00,0,'taxable',''),(37,'CW-PAS-CBUT','',0,0,13.0000,13.0000,0,35,'instock',1,5.00,0,'taxable',''),(38,'CW-PAS-GLUC','',0,0,8.5000,8.5000,0,55,'instock',1,5.00,0,'taxable',''),(39,'CW-KIT-CROI','',0,0,34.0000,34.0000,1,25,'instock',2,4.50,0,'taxable',''),(40,'CW-KIT-MAC','',0,0,34.0000,34.0000,0,20,'instock',1,5.00,0,'taxable',''),(41,'CW-PLAN-STARTER-M','',0,0,24.0000,24.0000,0,NULL,'instock',0,0.00,0,'taxable',''),(42,'CW-PLAN-STARTER-Q','',0,0,65.0000,65.0000,0,NULL,'instock',0,0.00,0,'taxable',''),(43,'CW-PLAN-BREAD-M','',0,0,39.0000,39.0000,0,NULL,'instock',0,0.00,0,'taxable',''),(44,'CW-PLAN-BREAD-Q','',0,0,105.0000,105.0000,0,NULL,'instock',0,0.00,0,'taxable',''),(45,'CW-PLAN-PASTRY-M','',0,0,59.0000,59.0000,0,NULL,'instock',0,0.00,0,'taxable',''),(46,'CW-PLAN-PASTRY-Q','',0,0,159.0000,159.0000,0,NULL,'instock',0,0.00,0,'taxable','');
/*!40000 ALTER TABLE `wp_wc_product_meta_lookup` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wp_wc_rate_limits`
--

DROP TABLE IF EXISTS `wp_wc_rate_limits`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `wp_wc_rate_limits` (
  `rate_limit_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `rate_limit_key` varchar(200) COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `rate_limit_expiry` bigint unsigned NOT NULL,
  `rate_limit_remaining` smallint NOT NULL DEFAULT '0',
  PRIMARY KEY (`rate_limit_id`),
  UNIQUE KEY `rate_limit_key` (`rate_limit_key`(191))
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_wc_rate_limits`
--

LOCK TABLES `wp_wc_rate_limits` WRITE;
/*!40000 ALTER TABLE `wp_wc_rate_limits` DISABLE KEYS */;
/*!40000 ALTER TABLE `wp_wc_rate_limits` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wp_wc_reserved_stock`
--

DROP TABLE IF EXISTS `wp_wc_reserved_stock`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `wp_wc_reserved_stock` (
  `order_id` bigint NOT NULL,
  `product_id` bigint NOT NULL,
  `stock_quantity` double NOT NULL DEFAULT '0',
  `timestamp` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `expires` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  PRIMARY KEY (`order_id`,`product_id`),
  KEY `product_id_expires` (`product_id`,`expires`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_wc_reserved_stock`
--

LOCK TABLES `wp_wc_reserved_stock` WRITE;
/*!40000 ALTER TABLE `wp_wc_reserved_stock` DISABLE KEYS */;
/*!40000 ALTER TABLE `wp_wc_reserved_stock` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wp_wc_stock_notificationmeta`
--

DROP TABLE IF EXISTS `wp_wc_stock_notificationmeta`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `wp_wc_stock_notificationmeta` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `notification_id` bigint unsigned NOT NULL,
  `meta_key` varchar(255) COLLATE utf8mb4_unicode_520_ci DEFAULT NULL,
  `meta_value` longtext COLLATE utf8mb4_unicode_520_ci,
  PRIMARY KEY (`id`),
  KEY `notification_id` (`notification_id`),
  KEY `meta_key` (`meta_key`(191))
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_wc_stock_notificationmeta`
--

LOCK TABLES `wp_wc_stock_notificationmeta` WRITE;
/*!40000 ALTER TABLE `wp_wc_stock_notificationmeta` DISABLE KEYS */;
/*!40000 ALTER TABLE `wp_wc_stock_notificationmeta` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wp_wc_stock_notifications`
--

DROP TABLE IF EXISTS `wp_wc_stock_notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `wp_wc_stock_notifications` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `user_email` varchar(100) COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_520_ci NOT NULL DEFAULT 'pending',
  `date_created_gmt` datetime DEFAULT NULL,
  `date_modified_gmt` datetime DEFAULT NULL,
  `date_confirmed_gmt` datetime DEFAULT NULL,
  `date_last_attempt_gmt` datetime DEFAULT NULL,
  `date_notified_gmt` datetime DEFAULT NULL,
  `date_cancelled_gmt` datetime DEFAULT NULL,
  `cancellation_source` varchar(30) COLLATE utf8mb4_unicode_520_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `product_status_attempt` (`product_id`,`status`,`date_last_attempt_gmt`,`id`),
  KEY `user_lookup` (`user_id`,`product_id`,`status`),
  KEY `email_lookup` (`user_email`,`product_id`,`status`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_wc_stock_notifications`
--

LOCK TABLES `wp_wc_stock_notifications` WRITE;
/*!40000 ALTER TABLE `wp_wc_stock_notifications` DISABLE KEYS */;
/*!40000 ALTER TABLE `wp_wc_stock_notifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wp_wc_tax_rate_classes`
--

DROP TABLE IF EXISTS `wp_wc_tax_rate_classes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `wp_wc_tax_rate_classes` (
  `tax_rate_class_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(200) COLLATE utf8mb4_unicode_520_ci NOT NULL DEFAULT '',
  `slug` varchar(200) COLLATE utf8mb4_unicode_520_ci NOT NULL DEFAULT '',
  PRIMARY KEY (`tax_rate_class_id`),
  UNIQUE KEY `slug` (`slug`(191))
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_wc_tax_rate_classes`
--

LOCK TABLES `wp_wc_tax_rate_classes` WRITE;
/*!40000 ALTER TABLE `wp_wc_tax_rate_classes` DISABLE KEYS */;
INSERT INTO `wp_wc_tax_rate_classes` VALUES (1,'Reduced rate','reduced-rate'),(2,'Zero rate','zero-rate');
/*!40000 ALTER TABLE `wp_wc_tax_rate_classes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wp_wc_webhooks`
--

DROP TABLE IF EXISTS `wp_wc_webhooks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `wp_wc_webhooks` (
  `webhook_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `status` varchar(200) COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `name` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `delivery_url` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `secret` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `topic` varchar(200) COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `date_created` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `date_created_gmt` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `date_modified` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `date_modified_gmt` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `api_version` smallint NOT NULL,
  `failure_count` smallint NOT NULL DEFAULT '0',
  `pending_delivery` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`webhook_id`),
  KEY `user_id` (`user_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_wc_webhooks`
--

LOCK TABLES `wp_wc_webhooks` WRITE;
/*!40000 ALTER TABLE `wp_wc_webhooks` DISABLE KEYS */;
/*!40000 ALTER TABLE `wp_wc_webhooks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wp_woocommerce_api_keys`
--

DROP TABLE IF EXISTS `wp_woocommerce_api_keys`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `wp_woocommerce_api_keys` (
  `key_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `description` varchar(200) COLLATE utf8mb4_unicode_520_ci DEFAULT NULL,
  `permissions` varchar(10) COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `consumer_key` char(64) COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `consumer_secret` char(43) COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `nonces` longtext COLLATE utf8mb4_unicode_520_ci,
  `truncated_key` char(7) COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `last_access` datetime DEFAULT NULL,
  PRIMARY KEY (`key_id`),
  KEY `consumer_key` (`consumer_key`),
  KEY `consumer_secret` (`consumer_secret`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_woocommerce_api_keys`
--

LOCK TABLES `wp_woocommerce_api_keys` WRITE;
/*!40000 ALTER TABLE `wp_woocommerce_api_keys` DISABLE KEYS */;
/*!40000 ALTER TABLE `wp_woocommerce_api_keys` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wp_woocommerce_attribute_taxonomies`
--

DROP TABLE IF EXISTS `wp_woocommerce_attribute_taxonomies`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `wp_woocommerce_attribute_taxonomies` (
  `attribute_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `attribute_name` varchar(200) COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `attribute_label` varchar(200) COLLATE utf8mb4_unicode_520_ci DEFAULT NULL,
  `attribute_type` varchar(20) COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `attribute_orderby` varchar(20) COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `attribute_public` int NOT NULL DEFAULT '1',
  PRIMARY KEY (`attribute_id`),
  KEY `attribute_name` (`attribute_name`(20))
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_woocommerce_attribute_taxonomies`
--

LOCK TABLES `wp_woocommerce_attribute_taxonomies` WRITE;
/*!40000 ALTER TABLE `wp_woocommerce_attribute_taxonomies` DISABLE KEYS */;
/*!40000 ALTER TABLE `wp_woocommerce_attribute_taxonomies` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wp_woocommerce_downloadable_product_permissions`
--

DROP TABLE IF EXISTS `wp_woocommerce_downloadable_product_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `wp_woocommerce_downloadable_product_permissions` (
  `permission_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `download_id` varchar(36) COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `product_id` bigint unsigned NOT NULL,
  `order_id` bigint unsigned NOT NULL DEFAULT '0',
  `order_key` varchar(200) COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `user_email` varchar(200) COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `downloads_remaining` varchar(9) COLLATE utf8mb4_unicode_520_ci DEFAULT NULL,
  `access_granted` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `access_expires` datetime DEFAULT NULL,
  `download_count` bigint unsigned NOT NULL DEFAULT '0',
  PRIMARY KEY (`permission_id`),
  KEY `download_order_key_product` (`product_id`,`order_id`,`order_key`(16),`download_id`),
  KEY `download_order_product` (`download_id`,`order_id`,`product_id`),
  KEY `order_id` (`order_id`),
  KEY `user_order_remaining_expires` (`user_id`,`order_id`,`downloads_remaining`,`access_expires`),
  KEY `idx_user_email` (`user_email`(100))
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_woocommerce_downloadable_product_permissions`
--

LOCK TABLES `wp_woocommerce_downloadable_product_permissions` WRITE;
/*!40000 ALTER TABLE `wp_woocommerce_downloadable_product_permissions` DISABLE KEYS */;
/*!40000 ALTER TABLE `wp_woocommerce_downloadable_product_permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wp_woocommerce_log`
--

DROP TABLE IF EXISTS `wp_woocommerce_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `wp_woocommerce_log` (
  `log_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `timestamp` datetime NOT NULL,
  `level` smallint NOT NULL,
  `source` varchar(200) COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `message` longtext COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `context` longtext COLLATE utf8mb4_unicode_520_ci,
  PRIMARY KEY (`log_id`),
  KEY `level` (`level`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_woocommerce_log`
--

LOCK TABLES `wp_woocommerce_log` WRITE;
/*!40000 ALTER TABLE `wp_woocommerce_log` DISABLE KEYS */;
/*!40000 ALTER TABLE `wp_woocommerce_log` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wp_woocommerce_order_itemmeta`
--

DROP TABLE IF EXISTS `wp_woocommerce_order_itemmeta`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `wp_woocommerce_order_itemmeta` (
  `meta_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_item_id` bigint unsigned NOT NULL,
  `meta_key` varchar(255) COLLATE utf8mb4_unicode_520_ci DEFAULT NULL,
  `meta_value` longtext COLLATE utf8mb4_unicode_520_ci,
  PRIMARY KEY (`meta_id`),
  KEY `order_item_id` (`order_item_id`),
  KEY `meta_key` (`meta_key`(32))
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_woocommerce_order_itemmeta`
--

LOCK TABLES `wp_woocommerce_order_itemmeta` WRITE;
/*!40000 ALTER TABLE `wp_woocommerce_order_itemmeta` DISABLE KEYS */;
/*!40000 ALTER TABLE `wp_woocommerce_order_itemmeta` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wp_woocommerce_order_items`
--

DROP TABLE IF EXISTS `wp_woocommerce_order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `wp_woocommerce_order_items` (
  `order_item_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_item_name` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `order_item_type` varchar(200) COLLATE utf8mb4_unicode_520_ci NOT NULL DEFAULT '',
  `order_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`order_item_id`),
  KEY `order_id` (`order_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_woocommerce_order_items`
--

LOCK TABLES `wp_woocommerce_order_items` WRITE;
/*!40000 ALTER TABLE `wp_woocommerce_order_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `wp_woocommerce_order_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wp_woocommerce_payment_tokenmeta`
--

DROP TABLE IF EXISTS `wp_woocommerce_payment_tokenmeta`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `wp_woocommerce_payment_tokenmeta` (
  `meta_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `payment_token_id` bigint unsigned NOT NULL,
  `meta_key` varchar(255) COLLATE utf8mb4_unicode_520_ci DEFAULT NULL,
  `meta_value` longtext COLLATE utf8mb4_unicode_520_ci,
  PRIMARY KEY (`meta_id`),
  KEY `payment_token_id` (`payment_token_id`),
  KEY `meta_key` (`meta_key`(32))
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_woocommerce_payment_tokenmeta`
--

LOCK TABLES `wp_woocommerce_payment_tokenmeta` WRITE;
/*!40000 ALTER TABLE `wp_woocommerce_payment_tokenmeta` DISABLE KEYS */;
/*!40000 ALTER TABLE `wp_woocommerce_payment_tokenmeta` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wp_woocommerce_payment_tokens`
--

DROP TABLE IF EXISTS `wp_woocommerce_payment_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `wp_woocommerce_payment_tokens` (
  `token_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `gateway_id` varchar(200) COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `token` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `user_id` bigint unsigned NOT NULL DEFAULT '0',
  `type` varchar(200) COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`token_id`),
  KEY `user_id` (`user_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_woocommerce_payment_tokens`
--

LOCK TABLES `wp_woocommerce_payment_tokens` WRITE;
/*!40000 ALTER TABLE `wp_woocommerce_payment_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `wp_woocommerce_payment_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wp_woocommerce_sessions`
--

DROP TABLE IF EXISTS `wp_woocommerce_sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `wp_woocommerce_sessions` (
  `session_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `session_key` char(32) COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `session_value` longtext COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `session_expiry` bigint unsigned NOT NULL,
  PRIMARY KEY (`session_id`),
  UNIQUE KEY `session_key` (`session_key`),
  KEY `session_expiry` (`session_expiry`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_woocommerce_sessions`
--

LOCK TABLES `wp_woocommerce_sessions` WRITE;
/*!40000 ALTER TABLE `wp_woocommerce_sessions` DISABLE KEYS */;
/*!40000 ALTER TABLE `wp_woocommerce_sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wp_woocommerce_shipping_zone_locations`
--

DROP TABLE IF EXISTS `wp_woocommerce_shipping_zone_locations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `wp_woocommerce_shipping_zone_locations` (
  `location_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `zone_id` bigint unsigned NOT NULL,
  `location_code` varchar(200) COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `location_type` varchar(40) COLLATE utf8mb4_unicode_520_ci NOT NULL,
  PRIMARY KEY (`location_id`),
  KEY `zone_id` (`zone_id`),
  KEY `location_type_code` (`location_type`(10),`location_code`(20))
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_woocommerce_shipping_zone_locations`
--

LOCK TABLES `wp_woocommerce_shipping_zone_locations` WRITE;
/*!40000 ALTER TABLE `wp_woocommerce_shipping_zone_locations` DISABLE KEYS */;
/*!40000 ALTER TABLE `wp_woocommerce_shipping_zone_locations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wp_woocommerce_shipping_zone_methods`
--

DROP TABLE IF EXISTS `wp_woocommerce_shipping_zone_methods`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `wp_woocommerce_shipping_zone_methods` (
  `zone_id` bigint unsigned NOT NULL,
  `instance_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `method_id` varchar(200) COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `method_order` bigint unsigned NOT NULL,
  `is_enabled` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`instance_id`),
  KEY `zone_id` (`zone_id`),
  KEY `method_id` (`method_id`(20))
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_woocommerce_shipping_zone_methods`
--

LOCK TABLES `wp_woocommerce_shipping_zone_methods` WRITE;
/*!40000 ALTER TABLE `wp_woocommerce_shipping_zone_methods` DISABLE KEYS */;
/*!40000 ALTER TABLE `wp_woocommerce_shipping_zone_methods` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wp_woocommerce_shipping_zones`
--

DROP TABLE IF EXISTS `wp_woocommerce_shipping_zones`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `wp_woocommerce_shipping_zones` (
  `zone_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `zone_name` varchar(200) COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `zone_order` bigint unsigned NOT NULL,
  PRIMARY KEY (`zone_id`),
  KEY `zone_order_id` (`zone_order`,`zone_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_woocommerce_shipping_zones`
--

LOCK TABLES `wp_woocommerce_shipping_zones` WRITE;
/*!40000 ALTER TABLE `wp_woocommerce_shipping_zones` DISABLE KEYS */;
/*!40000 ALTER TABLE `wp_woocommerce_shipping_zones` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wp_woocommerce_tax_rate_locations`
--

DROP TABLE IF EXISTS `wp_woocommerce_tax_rate_locations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `wp_woocommerce_tax_rate_locations` (
  `location_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `location_code` varchar(200) COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `tax_rate_id` bigint unsigned NOT NULL,
  `location_type` varchar(40) COLLATE utf8mb4_unicode_520_ci NOT NULL,
  PRIMARY KEY (`location_id`),
  KEY `tax_rate_id` (`tax_rate_id`),
  KEY `location_type_code` (`location_type`(10),`location_code`(20))
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_woocommerce_tax_rate_locations`
--

LOCK TABLES `wp_woocommerce_tax_rate_locations` WRITE;
/*!40000 ALTER TABLE `wp_woocommerce_tax_rate_locations` DISABLE KEYS */;
/*!40000 ALTER TABLE `wp_woocommerce_tax_rate_locations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wp_woocommerce_tax_rates`
--

DROP TABLE IF EXISTS `wp_woocommerce_tax_rates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `wp_woocommerce_tax_rates` (
  `tax_rate_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tax_rate_country` varchar(2) COLLATE utf8mb4_unicode_520_ci NOT NULL DEFAULT '',
  `tax_rate_state` varchar(200) COLLATE utf8mb4_unicode_520_ci NOT NULL DEFAULT '',
  `tax_rate` varchar(8) COLLATE utf8mb4_unicode_520_ci NOT NULL DEFAULT '',
  `tax_rate_name` varchar(200) COLLATE utf8mb4_unicode_520_ci NOT NULL DEFAULT '',
  `tax_rate_priority` bigint unsigned NOT NULL,
  `tax_rate_compound` int NOT NULL DEFAULT '0',
  `tax_rate_shipping` int NOT NULL DEFAULT '1',
  `tax_rate_order` bigint unsigned NOT NULL,
  `tax_rate_class` varchar(200) COLLATE utf8mb4_unicode_520_ci NOT NULL DEFAULT '',
  PRIMARY KEY (`tax_rate_id`),
  KEY `tax_rate_country` (`tax_rate_country`),
  KEY `tax_rate_state` (`tax_rate_state`(2)),
  KEY `tax_rate_class` (`tax_rate_class`(10)),
  KEY `tax_rate_priority` (`tax_rate_priority`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_woocommerce_tax_rates`
--

LOCK TABLES `wp_woocommerce_tax_rates` WRITE;
/*!40000 ALTER TABLE `wp_woocommerce_tax_rates` DISABLE KEYS */;
/*!40000 ALTER TABLE `wp_woocommerce_tax_rates` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-11-19 22:47:23
