-- MySQL dump 10.13  Distrib 8.4.7, for Win64 (x86_64)
--
-- Host: localhost    Database: wp_coverlore_phone_accessories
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
) ENGINE=MyISAM AUTO_INCREMENT=34 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_actionscheduler_actions`
--

LOCK TABLES `wp_actionscheduler_actions` WRITE;
/*!40000 ALTER TABLE `wp_actionscheduler_actions` DISABLE KEYS */;
INSERT INTO `wp_actionscheduler_actions` VALUES (7,'action_scheduler_run_recurring_actions_schedule_hook','pending','2026-11-16 03:00:00','2026-11-16 03:00:00',20,'[]','O:32:\"ActionScheduler_IntervalSchedule\":5:{s:22:\"\0*\0scheduled_timestamp\";i:1794798000;s:18:\"\0*\0first_timestamp\";i:1794798000;s:13:\"\0*\0recurrence\";i:86400;s:49:\"\0ActionScheduler_IntervalSchedule\0start_timestamp\";i:1794798000;s:53:\"\0ActionScheduler_IntervalSchedule\0interval_in_seconds\";i:86400;}',1,0,'0000-00-00 00:00:00','0000-00-00 00:00:00',0,NULL),(8,'woocommerce_run_update_callback','complete','2026-11-15 08:18:50','2026-11-15 08:18:50',10,'{\"update_callback\":[\"Automattic\\\\WooCommerce\\\\Internal\\\\VariationGallery\\\\Migration\",\"run\"]}','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794730730;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794730730;}',2,1,'2026-11-15 08:18:51','2026-11-15 08:18:51',1,NULL),(9,'action_scheduler/migration_hook','complete','2026-11-15 08:19:50','2026-11-15 08:19:50',10,'[]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794730790;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794730790;}',3,1,'2026-11-15 08:37:55','2026-11-15 08:37:55',3,NULL),(10,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 08:18:52','2026-11-15 08:18:52',10,'[12,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794730732;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794730732;}',2,1,'2026-11-15 08:37:54','2026-11-15 08:37:54',3,NULL),(11,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 08:18:52','2026-11-15 08:18:52',10,'[13,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794730732;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794730732;}',2,1,'2026-11-15 08:37:54','2026-11-15 08:37:54',3,NULL),(12,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 08:18:52','2026-11-15 08:18:52',10,'[14,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794730732;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794730732;}',2,1,'2026-11-15 08:37:54','2026-11-15 08:37:54',3,NULL),(13,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 08:18:53','2026-11-15 08:18:53',10,'[15,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794730733;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794730733;}',2,1,'2026-11-15 08:37:54','2026-11-15 08:37:54',3,NULL),(14,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 08:18:53','2026-11-15 08:18:53',10,'[16,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794730733;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794730733;}',2,1,'2026-11-15 08:37:54','2026-11-15 08:37:54',3,NULL),(15,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 08:18:53','2026-11-15 08:18:53',10,'[17,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794730733;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794730733;}',2,1,'2026-11-15 08:37:54','2026-11-15 08:37:54',3,NULL),(16,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 08:18:53','2026-11-15 08:18:53',10,'[18,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794730733;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794730733;}',2,1,'2026-11-15 08:37:54','2026-11-15 08:37:54',3,NULL),(17,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 08:18:53','2026-11-15 08:18:53',10,'[19,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794730733;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794730733;}',2,1,'2026-11-15 08:37:54','2026-11-15 08:37:54',3,NULL),(18,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 08:18:54','2026-11-15 08:18:54',10,'[20,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794730734;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794730734;}',2,1,'2026-11-15 08:37:54','2026-11-15 08:37:54',3,NULL),(19,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 08:18:54','2026-11-15 08:18:54',10,'[21,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794730734;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794730734;}',2,1,'2026-11-15 08:37:54','2026-11-15 08:37:54',3,NULL),(20,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 08:18:54','2026-11-15 08:18:54',10,'[22,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794730734;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794730734;}',2,1,'2026-11-15 08:37:54','2026-11-15 08:37:54',3,NULL),(21,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 08:18:54','2026-11-15 08:18:54',10,'[23,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794730734;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794730734;}',2,1,'2026-11-15 08:37:54','2026-11-15 08:37:54',3,NULL),(22,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 08:18:54','2026-11-15 08:18:54',10,'[24,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794730734;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794730734;}',2,1,'2026-11-15 08:37:54','2026-11-15 08:37:54',3,NULL),(23,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 08:18:55','2026-11-15 08:18:55',10,'[25,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794730735;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794730735;}',2,1,'2026-11-15 08:37:54','2026-11-15 08:37:54',3,NULL),(24,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 08:18:55','2026-11-15 08:18:55',10,'[26,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794730735;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794730735;}',2,1,'2026-11-15 08:37:55','2026-11-15 08:37:55',3,NULL),(25,'wc-admin_process_pending_orders_batch','complete','2026-11-15 08:18:54','2026-11-15 08:18:54',10,'[]','O:32:\"ActionScheduler_IntervalSchedule\":5:{s:22:\"\0*\0scheduled_timestamp\";i:1794730734;s:18:\"\0*\0first_timestamp\";i:1794730734;s:13:\"\0*\0recurrence\";i:43200;s:49:\"\0ActionScheduler_IntervalSchedule\0start_timestamp\";i:1794730734;s:53:\"\0ActionScheduler_IntervalSchedule\0interval_in_seconds\";i:43200;}',4,1,'2026-11-15 08:37:54','2026-11-15 08:37:54',3,NULL),(26,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 08:18:55','2026-11-15 08:18:55',10,'[27,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794730735;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794730735;}',2,1,'2026-11-15 08:37:55','2026-11-15 08:37:55',3,NULL),(27,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 08:18:55','2026-11-15 08:18:55',10,'[28,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794730735;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794730735;}',2,1,'2026-11-15 08:37:55','2026-11-15 08:37:55',3,NULL),(28,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 08:18:55','2026-11-15 08:18:55',10,'[29,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794730735;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794730735;}',2,1,'2026-11-15 08:37:55','2026-11-15 08:37:55',3,NULL),(29,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 08:18:56','2026-11-15 08:18:56',10,'[30,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794730736;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794730736;}',2,1,'2026-11-15 08:37:55','2026-11-15 08:37:55',3,NULL),(30,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 08:18:56','2026-11-15 08:18:56',10,'[31,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794730736;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794730736;}',2,1,'2026-11-15 08:37:55','2026-11-15 08:37:55',3,NULL),(31,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 08:18:56','2026-11-15 08:18:56',10,'[32,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794730736;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794730736;}',2,1,'2026-11-15 08:37:55','2026-11-15 08:37:55',3,NULL),(32,'wc-admin_process_pending_orders_batch','pending','2026-11-15 20:37:54','2026-11-15 20:37:54',10,'[]','O:32:\"ActionScheduler_IntervalSchedule\":5:{s:22:\"\0*\0scheduled_timestamp\";i:1794775074;s:18:\"\0*\0first_timestamp\";i:1794730734;s:13:\"\0*\0recurrence\";i:43200;s:49:\"\0ActionScheduler_IntervalSchedule\0start_timestamp\";i:1794775074;s:53:\"\0ActionScheduler_IntervalSchedule\0interval_in_seconds\";i:43200;}',4,0,'0000-00-00 00:00:00','0000-00-00 00:00:00',0,NULL),(33,'woocommerce_update_marketplace_suggestions','complete','2026-11-15 08:56:43','2026-11-15 08:56:43',10,'[]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794733003;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794733003;}',5,1,'2026-11-15 08:56:56','2026-11-15 08:56:56',12,NULL);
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
) ENGINE=MyISAM AUTO_INCREMENT=35 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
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
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_actionscheduler_groups`
--

LOCK TABLES `wp_actionscheduler_groups` WRITE;
/*!40000 ALTER TABLE `wp_actionscheduler_groups` DISABLE KEYS */;
INSERT INTO `wp_actionscheduler_groups` VALUES (1,'ActionScheduler'),(2,'woocommerce-db-updates'),(3,'action-scheduler-migration'),(4,'wc-admin-data'),(5,'');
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
) ENGINE=MyISAM AUTO_INCREMENT=78 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_actionscheduler_logs`
--

LOCK TABLES `wp_actionscheduler_logs` WRITE;
/*!40000 ALTER TABLE `wp_actionscheduler_logs` DISABLE KEYS */;
INSERT INTO `wp_actionscheduler_logs` VALUES (1,7,'action created','2026-11-15 08:17:51','2026-11-15 08:17:51'),(2,8,'action created','2026-11-15 08:18:50','2026-11-15 08:18:50'),(3,9,'action created','2026-11-15 08:18:50','2026-11-15 08:18:50'),(4,10,'action created','2026-11-15 08:18:51','2026-11-15 08:18:51'),(5,8,'action started via WP Cron','2026-11-15 08:18:51','2026-11-15 08:18:51'),(6,8,'action complete via WP Cron','2026-11-15 08:18:51','2026-11-15 08:18:51'),(7,11,'action created','2026-11-15 08:18:51','2026-11-15 08:18:51'),(8,12,'action created','2026-11-15 08:18:51','2026-11-15 08:18:51'),(9,13,'action created','2026-11-15 08:18:52','2026-11-15 08:18:52'),(10,14,'action created','2026-11-15 08:18:52','2026-11-15 08:18:52'),(11,15,'action created','2026-11-15 08:18:52','2026-11-15 08:18:52'),(12,16,'action created','2026-11-15 08:18:52','2026-11-15 08:18:52'),(13,17,'action created','2026-11-15 08:18:52','2026-11-15 08:18:52'),(14,18,'action created','2026-11-15 08:18:53','2026-11-15 08:18:53'),(15,19,'action created','2026-11-15 08:18:53','2026-11-15 08:18:53'),(16,20,'action created','2026-11-15 08:18:53','2026-11-15 08:18:53'),(17,21,'action created','2026-11-15 08:18:53','2026-11-15 08:18:53'),(18,22,'action created','2026-11-15 08:18:53','2026-11-15 08:18:53'),(19,23,'action created','2026-11-15 08:18:54','2026-11-15 08:18:54'),(20,24,'action created','2026-11-15 08:18:54','2026-11-15 08:18:54'),(21,25,'action created','2026-11-15 08:18:54','2026-11-15 08:18:54'),(22,26,'action created','2026-11-15 08:18:54','2026-11-15 08:18:54'),(23,27,'action created','2026-11-15 08:18:54','2026-11-15 08:18:54'),(24,28,'action created','2026-11-15 08:18:54','2026-11-15 08:18:54'),(25,29,'action created','2026-11-15 08:18:55','2026-11-15 08:18:55'),(26,30,'action created','2026-11-15 08:18:55','2026-11-15 08:18:55'),(27,31,'action created','2026-11-15 08:18:55','2026-11-15 08:18:55'),(28,10,'action started via WP Cron','2026-11-15 08:37:54','2026-11-15 08:37:54'),(29,10,'action complete via WP Cron','2026-11-15 08:37:54','2026-11-15 08:37:54'),(30,11,'action started via WP Cron','2026-11-15 08:37:54','2026-11-15 08:37:54'),(31,11,'action complete via WP Cron','2026-11-15 08:37:54','2026-11-15 08:37:54'),(32,12,'action started via WP Cron','2026-11-15 08:37:54','2026-11-15 08:37:54'),(33,12,'action complete via WP Cron','2026-11-15 08:37:54','2026-11-15 08:37:54'),(34,13,'action started via WP Cron','2026-11-15 08:37:54','2026-11-15 08:37:54'),(35,13,'action complete via WP Cron','2026-11-15 08:37:54','2026-11-15 08:37:54'),(36,14,'action started via WP Cron','2026-11-15 08:37:54','2026-11-15 08:37:54'),(37,14,'action complete via WP Cron','2026-11-15 08:37:54','2026-11-15 08:37:54'),(38,15,'action started via WP Cron','2026-11-15 08:37:54','2026-11-15 08:37:54'),(39,15,'action complete via WP Cron','2026-11-15 08:37:54','2026-11-15 08:37:54'),(40,16,'action started via WP Cron','2026-11-15 08:37:54','2026-11-15 08:37:54'),(41,16,'action complete via WP Cron','2026-11-15 08:37:54','2026-11-15 08:37:54'),(42,17,'action started via WP Cron','2026-11-15 08:37:54','2026-11-15 08:37:54'),(43,17,'action complete via WP Cron','2026-11-15 08:37:54','2026-11-15 08:37:54'),(44,18,'action started via WP Cron','2026-11-15 08:37:54','2026-11-15 08:37:54'),(45,18,'action complete via WP Cron','2026-11-15 08:37:54','2026-11-15 08:37:54'),(46,19,'action started via WP Cron','2026-11-15 08:37:54','2026-11-15 08:37:54'),(47,19,'action complete via WP Cron','2026-11-15 08:37:54','2026-11-15 08:37:54'),(48,20,'action started via WP Cron','2026-11-15 08:37:54','2026-11-15 08:37:54'),(49,20,'action complete via WP Cron','2026-11-15 08:37:54','2026-11-15 08:37:54'),(50,21,'action started via WP Cron','2026-11-15 08:37:54','2026-11-15 08:37:54'),(51,21,'action complete via WP Cron','2026-11-15 08:37:54','2026-11-15 08:37:54'),(52,22,'action started via WP Cron','2026-11-15 08:37:54','2026-11-15 08:37:54'),(53,22,'action complete via WP Cron','2026-11-15 08:37:54','2026-11-15 08:37:54'),(54,25,'action started via WP Cron','2026-11-15 08:37:54','2026-11-15 08:37:54'),(55,25,'action complete via WP Cron','2026-11-15 08:37:54','2026-11-15 08:37:54'),(56,32,'action created','2026-11-15 08:37:54','2026-11-15 08:37:54'),(57,23,'action started via WP Cron','2026-11-15 08:37:54','2026-11-15 08:37:54'),(58,23,'action complete via WP Cron','2026-11-15 08:37:54','2026-11-15 08:37:54'),(59,24,'action started via WP Cron','2026-11-15 08:37:54','2026-11-15 08:37:54'),(60,24,'action complete via WP Cron','2026-11-15 08:37:55','2026-11-15 08:37:55'),(61,26,'action started via WP Cron','2026-11-15 08:37:55','2026-11-15 08:37:55'),(62,26,'action complete via WP Cron','2026-11-15 08:37:55','2026-11-15 08:37:55'),(63,27,'action started via WP Cron','2026-11-15 08:37:55','2026-11-15 08:37:55'),(64,27,'action complete via WP Cron','2026-11-15 08:37:55','2026-11-15 08:37:55'),(65,28,'action started via WP Cron','2026-11-15 08:37:55','2026-11-15 08:37:55'),(66,28,'action complete via WP Cron','2026-11-15 08:37:55','2026-11-15 08:37:55'),(67,29,'action started via WP Cron','2026-11-15 08:37:55','2026-11-15 08:37:55'),(68,29,'action complete via WP Cron','2026-11-15 08:37:55','2026-11-15 08:37:55'),(69,30,'action started via WP Cron','2026-11-15 08:37:55','2026-11-15 08:37:55'),(70,30,'action complete via WP Cron','2026-11-15 08:37:55','2026-11-15 08:37:55'),(71,31,'action started via WP Cron','2026-11-15 08:37:55','2026-11-15 08:37:55'),(72,31,'action complete via WP Cron','2026-11-15 08:37:55','2026-11-15 08:37:55'),(73,9,'action started via WP Cron','2026-11-15 08:37:55','2026-11-15 08:37:55'),(74,9,'action complete via WP Cron','2026-11-15 08:37:55','2026-11-15 08:37:55'),(75,33,'action created','2026-11-15 08:56:43','2026-11-15 08:56:43'),(76,33,'action started via WP Cron','2026-11-15 08:56:55','2026-11-15 08:56:55'),(77,33,'action complete via WP Cron','2026-11-15 08:56:56','2026-11-15 08:56:56');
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
) ENGINE=MyISAM AUTO_INCREMENT=121 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_commentmeta`
--

LOCK TABLES `wp_commentmeta` WRITE;
/*!40000 ALTER TABLE `wp_commentmeta` DISABLE KEYS */;
INSERT INTO `wp_commentmeta` VALUES (1,2,'rating','5'),(2,2,'verified','0'),(3,2,'_cl_sample','1'),(4,3,'rating','5'),(5,3,'verified','0'),(6,3,'_cl_sample','1'),(7,4,'rating','4'),(8,4,'verified','0'),(9,4,'_cl_sample','1'),(10,5,'rating','5'),(11,5,'verified','0'),(12,5,'_cl_sample','1'),(13,6,'rating','4'),(14,6,'verified','0'),(15,6,'_cl_sample','1'),(16,7,'rating','5'),(17,7,'verified','0'),(18,7,'_cl_sample','1'),(19,8,'rating','3'),(20,8,'verified','0'),(21,8,'_cl_sample','1'),(22,9,'rating','5'),(23,9,'verified','0'),(24,9,'_cl_sample','1'),(25,10,'rating','5'),(26,10,'verified','0'),(27,10,'_cl_sample','1'),(28,11,'rating','5'),(29,11,'verified','0'),(30,11,'_cl_sample','1'),(31,12,'rating','4'),(32,12,'verified','0'),(33,12,'_cl_sample','1'),(34,13,'rating','5'),(35,13,'verified','0'),(36,13,'_cl_sample','1'),(37,14,'rating','4'),(38,14,'verified','0'),(39,14,'_cl_sample','1'),(40,15,'rating','5'),(41,15,'verified','0'),(42,15,'_cl_sample','1'),(43,16,'rating','3'),(44,16,'verified','0'),(45,16,'_cl_sample','1'),(46,17,'rating','5'),(47,17,'verified','0'),(48,17,'_cl_sample','1'),(49,18,'rating','5'),(50,18,'verified','0'),(51,18,'_cl_sample','1'),(52,19,'rating','5'),(53,19,'verified','0'),(54,19,'_cl_sample','1'),(55,20,'rating','4'),(56,20,'verified','0'),(57,20,'_cl_sample','1'),(58,21,'rating','5'),(59,21,'verified','0'),(60,21,'_cl_sample','1'),(61,22,'rating','4'),(62,22,'verified','0'),(63,22,'_cl_sample','1'),(64,23,'rating','5'),(65,23,'verified','0'),(66,23,'_cl_sample','1'),(67,24,'rating','3'),(68,24,'verified','0'),(69,24,'_cl_sample','1'),(70,25,'rating','5'),(71,25,'verified','0'),(72,25,'_cl_sample','1'),(73,26,'rating','5'),(74,26,'verified','0'),(75,26,'_cl_sample','1'),(76,27,'rating','5'),(77,27,'verified','0'),(78,27,'_cl_sample','1'),(79,28,'rating','4'),(80,28,'verified','0'),(81,28,'_cl_sample','1'),(82,29,'rating','5'),(83,29,'verified','0'),(84,29,'_cl_sample','1'),(85,30,'rating','4'),(86,30,'verified','0'),(87,30,'_cl_sample','1'),(88,31,'rating','5'),(89,31,'verified','0'),(90,31,'_cl_sample','1'),(91,32,'rating','3'),(92,32,'verified','0'),(93,32,'_cl_sample','1'),(94,33,'rating','5'),(95,33,'verified','0'),(96,33,'_cl_sample','1'),(97,34,'rating','5'),(98,34,'verified','0'),(99,34,'_cl_sample','1'),(100,35,'rating','5'),(101,35,'verified','0'),(102,35,'_cl_sample','1'),(103,36,'rating','4'),(104,36,'verified','0'),(105,36,'_cl_sample','1'),(106,37,'rating','5'),(107,37,'verified','0'),(108,37,'_cl_sample','1'),(109,38,'rating','4'),(110,38,'verified','0'),(111,38,'_cl_sample','1'),(112,39,'rating','5'),(113,39,'verified','0'),(114,39,'_cl_sample','1'),(115,40,'rating','3'),(116,40,'verified','0'),(117,40,'_cl_sample','1'),(118,41,'rating','5'),(119,41,'verified','0'),(120,41,'_cl_sample','1');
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
) ENGINE=MyISAM AUTO_INCREMENT=42 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_comments`
--

LOCK TABLES `wp_comments` WRITE;
/*!40000 ALTER TABLE `wp_comments` DISABLE KEYS */;
INSERT INTO `wp_comments` VALUES (1,1,'A WordPress Commenter','wapuu@wordpress.example','https://wordpress.org/','','2026-11-15 08:01:35','2026-11-15 08:01:35','Hi, this is a comment.\nTo get started with moderating, editing, and deleting comments, please visit the Comments screen in the dashboard.\nCommenter avatars come from <a href=\"https://gravatar.com/\">Gravatar</a>.',0,'post-trashed','','comment',0,0),(2,12,'Kai L.','sample-review@example.com','','','2026-11-12 08:18:55','2026-11-12 08:18:55','The first case that feels like an accessory, not an afterthought. The soft-touch finish still looks new after three months.',0,'1','','review',0,0),(3,12,'Priya S.','sample-review@example.com','','','2026-11-09 08:18:55','2026-11-09 08:18:55','Dropped my phone down the stairs on day two. Not a scratch on the phone, and only a scuff on the corner of the case.',0,'1','','review',0,0),(4,13,'Tom H.','sample-review@example.com','','','2026-11-06 08:18:55','2026-11-06 08:18:55','Fits perfectly and the magnets are strong. One star off because the buttons were a bit stiff for the first week.',0,'1','','review',0,0),(5,13,'Lena M.','sample-review@example.com','','','2026-11-03 08:18:55','2026-11-03 08:18:55','My initials came out crisp and the case arrived in three days. It made a lovely birthday present.',0,'1','','review',0,0),(6,13,'Jordan B.','sample-review@example.com','','','2026-10-31 08:18:56','2026-10-31 08:18:56','Clear case is still clear after two months, which never happened with my old one. Slightly slippery in the hand.',0,'1','','review',0,0),(7,14,'Aisha K.','sample-review@example.com','','','2026-10-28 08:18:56','2026-10-28 08:18:56','The design session was so helpful. They talked me out of a busy photo and the monogram looks far better.',0,'1','','review',0,0),(8,14,'Marco D.','sample-review@example.com','','','2026-10-25 08:18:56','2026-10-25 08:18:56','Nice case, but I ordered the wrong model. They swapped it quickly and paid for the return, so no complaints.',0,'1','','review',0,0),(9,15,'Ruth A.','sample-review@example.com','','','2026-10-22 08:18:56','2026-10-22 08:18:56','Used the Upgrade Pass when I changed phones and had the same design for my new one within a week.',0,'1','','review',0,0),(10,15,'Kai L.','sample-review@example.com','','','2026-10-19 08:18:56','2026-10-19 08:18:56','The first case that feels like an accessory, not an afterthought. The soft-touch finish still looks new after three months.',0,'1','','review',0,0),(11,15,'Priya S.','sample-review@example.com','','','2026-10-16 08:18:56','2026-10-16 08:18:56','Dropped my phone down the stairs on day two. Not a scratch on the phone, and only a scuff on the corner of the case.',0,'1','','review',0,0),(12,16,'Tom H.','sample-review@example.com','','','2026-10-13 08:18:56','2026-10-13 08:18:56','Fits perfectly and the magnets are strong. One star off because the buttons were a bit stiff for the first week.',0,'1','','review',0,0),(13,16,'Lena M.','sample-review@example.com','','','2026-10-10 08:18:56','2026-10-10 08:18:56','My initials came out crisp and the case arrived in three days. It made a lovely birthday present.',0,'1','','review',0,0),(14,17,'Jordan B.','sample-review@example.com','','','2026-10-07 08:18:57','2026-10-07 08:18:57','Clear case is still clear after two months, which never happened with my old one. Slightly slippery in the hand.',0,'1','','review',0,0),(15,17,'Aisha K.','sample-review@example.com','','','2026-10-04 08:18:57','2026-10-04 08:18:57','The design session was so helpful. They talked me out of a busy photo and the monogram looks far better.',0,'1','','review',0,0),(16,17,'Marco D.','sample-review@example.com','','','2026-10-01 08:18:57','2026-10-01 08:18:57','Nice case, but I ordered the wrong model. They swapped it quickly and paid for the return, so no complaints.',0,'1','','review',0,0),(17,18,'Ruth A.','sample-review@example.com','','','2026-09-28 08:18:57','2026-09-28 08:18:57','Used the Upgrade Pass when I changed phones and had the same design for my new one within a week.',0,'1','','review',0,0),(18,18,'Kai L.','sample-review@example.com','','','2026-09-25 08:18:57','2026-09-25 08:18:57','The first case that feels like an accessory, not an afterthought. The soft-touch finish still looks new after three months.',0,'1','','review',0,0),(19,19,'Priya S.','sample-review@example.com','','','2026-09-22 08:18:57','2026-09-22 08:18:57','Dropped my phone down the stairs on day two. Not a scratch on the phone, and only a scuff on the corner of the case.',0,'1','','review',0,0),(20,19,'Tom H.','sample-review@example.com','','','2026-09-19 08:18:57','2026-09-19 08:18:57','Fits perfectly and the magnets are strong. One star off because the buttons were a bit stiff for the first week.',0,'1','','review',0,0),(21,19,'Lena M.','sample-review@example.com','','','2026-09-16 08:18:57','2026-09-16 08:18:57','My initials came out crisp and the case arrived in three days. It made a lovely birthday present.',0,'1','','review',0,0),(22,20,'Jordan B.','sample-review@example.com','','','2026-09-13 08:18:57','2026-09-13 08:18:57','Clear case is still clear after two months, which never happened with my old one. Slightly slippery in the hand.',0,'1','','review',0,0),(23,20,'Aisha K.','sample-review@example.com','','','2026-09-10 08:18:57','2026-09-10 08:18:57','The design session was so helpful. They talked me out of a busy photo and the monogram looks far better.',0,'1','','review',0,0),(24,21,'Marco D.','sample-review@example.com','','','2026-09-07 08:18:58','2026-09-07 08:18:58','Nice case, but I ordered the wrong model. They swapped it quickly and paid for the return, so no complaints.',0,'1','','review',0,0),(25,21,'Ruth A.','sample-review@example.com','','','2026-09-04 08:18:58','2026-09-04 08:18:58','Used the Upgrade Pass when I changed phones and had the same design for my new one within a week.',0,'1','','review',0,0),(26,21,'Kai L.','sample-review@example.com','','','2026-09-01 08:18:58','2026-09-01 08:18:58','The first case that feels like an accessory, not an afterthought. The soft-touch finish still looks new after three months.',0,'1','','review',0,0),(27,22,'Priya S.','sample-review@example.com','','','2026-08-29 08:18:58','2026-08-29 08:18:58','Dropped my phone down the stairs on day two. Not a scratch on the phone, and only a scuff on the corner of the case.',0,'1','','review',0,0),(28,22,'Tom H.','sample-review@example.com','','','2026-08-26 08:18:58','2026-08-26 08:18:58','Fits perfectly and the magnets are strong. One star off because the buttons were a bit stiff for the first week.',0,'1','','review',0,0),(29,23,'Lena M.','sample-review@example.com','','','2026-08-23 08:18:58','2026-08-23 08:18:58','My initials came out crisp and the case arrived in three days. It made a lovely birthday present.',0,'1','','review',0,0),(30,23,'Jordan B.','sample-review@example.com','','','2026-08-20 08:18:58','2026-08-20 08:18:58','Clear case is still clear after two months, which never happened with my old one. Slightly slippery in the hand.',0,'1','','review',0,0),(31,23,'Aisha K.','sample-review@example.com','','','2026-08-17 08:18:58','2026-08-17 08:18:58','The design session was so helpful. They talked me out of a busy photo and the monogram looks far better.',0,'1','','review',0,0),(32,24,'Marco D.','sample-review@example.com','','','2026-08-14 08:18:58','2026-08-14 08:18:58','Nice case, but I ordered the wrong model. They swapped it quickly and paid for the return, so no complaints.',0,'1','','review',0,0),(33,24,'Ruth A.','sample-review@example.com','','','2026-08-11 08:18:58','2026-08-11 08:18:58','Used the Upgrade Pass when I changed phones and had the same design for my new one within a week.',0,'1','','review',0,0),(34,25,'Kai L.','sample-review@example.com','','','2026-08-08 08:18:59','2026-08-08 08:18:59','The first case that feels like an accessory, not an afterthought. The soft-touch finish still looks new after three months.',0,'1','','review',0,0),(35,25,'Priya S.','sample-review@example.com','','','2026-08-05 08:18:59','2026-08-05 08:18:59','Dropped my phone down the stairs on day two. Not a scratch on the phone, and only a scuff on the corner of the case.',0,'1','','review',0,0),(36,25,'Tom H.','sample-review@example.com','','','2026-08-02 08:18:59','2026-08-02 08:18:59','Fits perfectly and the magnets are strong. One star off because the buttons were a bit stiff for the first week.',0,'1','','review',0,0),(37,26,'Lena M.','sample-review@example.com','','','2026-07-30 08:18:59','2026-07-30 08:18:59','My initials came out crisp and the case arrived in three days. It made a lovely birthday present.',0,'1','','review',0,0),(38,26,'Jordan B.','sample-review@example.com','','','2026-07-27 08:18:59','2026-07-27 08:18:59','Clear case is still clear after two months, which never happened with my old one. Slightly slippery in the hand.',0,'1','','review',0,0),(39,27,'Aisha K.','sample-review@example.com','','','2026-07-24 08:18:59','2026-07-24 08:18:59','The design session was so helpful. They talked me out of a busy photo and the monogram looks far better.',0,'1','','review',0,0),(40,27,'Marco D.','sample-review@example.com','','','2026-07-21 08:18:59','2026-07-21 08:18:59','Nice case, but I ordered the wrong model. They swapped it quickly and paid for the return, so no complaints.',0,'1','','review',0,0),(41,27,'Ruth A.','sample-review@example.com','','','2026-07-18 08:18:59','2026-07-18 08:18:59','Used the Upgrade Pass when I changed phones and had the same design for my new one within a week.',0,'1','','review',0,0);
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
) ENGINE=MyISAM AUTO_INCREMENT=519 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_options`
--

LOCK TABLES `wp_options` WRITE;
/*!40000 ALTER TABLE `wp_options` DISABLE KEYS */;
INSERT INTO `wp_options` VALUES (1,'cron','a:15:{i:1794755929;a:2:{s:20:\"jetpack_clean_nonces\";a:1:{s:32:\"40cd750bba9870f18aada2478b24840a\";a:3:{s:8:\"schedule\";s:6:\"hourly\";s:4:\"args\";a:0:{}s:8:\"interval\";i:3600;}}s:33:\"wc_admin_process_orders_milestone\";a:1:{s:32:\"40cd750bba9870f18aada2478b24840a\";a:3:{s:8:\"schedule\";s:6:\"hourly\";s:4:\"args\";a:0:{}s:8:\"interval\";i:3600;}}}i:1794755931;a:1:{s:26:\"action_scheduler_run_queue\";a:1:{s:32:\"0d04ed39571b55704c122d726248bbac\";a:3:{s:8:\"schedule\";s:12:\"every_minute\";s:4:\"args\";a:1:{i:0;s:7:\"WP Cron\";}s:8:\"interval\";i:60;}}}i:1794757078;a:1:{s:29:\"wc_admin_unsnooze_admin_notes\";a:1:{s:32:\"40cd750bba9870f18aada2478b24840a\";a:3:{s:8:\"schedule\";s:6:\"hourly\";s:4:\"args\";a:0:{}s:8:\"interval\";i:3600;}}}i:1794758498;a:1:{s:34:\"wp_privacy_delete_old_export_files\";a:1:{s:32:\"40cd750bba9870f18aada2478b24840a\";a:3:{s:8:\"schedule\";s:6:\"hourly\";s:4:\"args\";a:0:{}s:8:\"interval\";i:3600;}}}i:1794773930;a:1:{s:45:\"woocommerce_marketplace_cron_fetch_promotions\";a:1:{s:32:\"40cd750bba9870f18aada2478b24840a\";a:3:{s:8:\"schedule\";s:10:\"twicedaily\";s:4:\"args\";a:0:{}s:8:\"interval\";i:43200;}}}i:1794775073;a:1:{s:21:\"wp_update_user_counts\";a:1:{s:32:\"40cd750bba9870f18aada2478b24840a\";a:3:{s:8:\"schedule\";s:10:\"twicedaily\";s:4:\"args\";a:0:{}s:8:\"interval\";i:43200;}}}i:1794776494;a:1:{s:16:\"wp_version_check\";a:1:{s:32:\"40cd750bba9870f18aada2478b24840a\";a:3:{s:8:\"schedule\";s:10:\"twicedaily\";s:4:\"args\";a:0:{}s:8:\"interval\";i:43200;}}}i:1794778294;a:1:{s:17:\"wp_update_plugins\";a:1:{s:32:\"40cd750bba9870f18aada2478b24840a\";a:3:{s:8:\"schedule\";s:10:\"twicedaily\";s:4:\"args\";a:0:{}s:8:\"interval\";i:43200;}}}i:1794780094;a:1:{s:16:\"wp_update_themes\";a:1:{s:32:\"40cd750bba9870f18aada2478b24840a\";a:3:{s:8:\"schedule\";s:10:\"twicedaily\";s:4:\"args\";a:0:{}s:8:\"interval\";i:43200;}}}i:1794816097;a:1:{s:32:\"recovery_mode_clean_expired_keys\";a:1:{s:32:\"40cd750bba9870f18aada2478b24840a\";a:3:{s:8:\"schedule\";s:5:\"daily\";s:4:\"args\";a:0:{}s:8:\"interval\";i:86400;}}}i:1794816098;a:2:{s:30:\"wp_site_health_scheduled_check\";a:1:{s:32:\"40cd750bba9870f18aada2478b24840a\";a:3:{s:8:\"schedule\";s:6:\"weekly\";s:4:\"args\";a:0:{}s:8:\"interval\";i:604800;}}s:41:\"wp_privacy_personal_data_cleanup_requests\";a:1:{s:32:\"40cd750bba9870f18aada2478b24840a\";a:3:{s:8:\"schedule\";s:5:\"daily\";s:4:\"args\";a:0:{}s:8:\"interval\";i:86400;}}}i:1794817129;a:1:{s:20:\"jetpack_v2_heartbeat\";a:1:{s:32:\"40cd750bba9870f18aada2478b24840a\";a:3:{s:8:\"schedule\";s:5:\"daily\";s:4:\"args\";a:0:{}s:8:\"interval\";i:86400;}}}i:1794818523;a:2:{s:19:\"wp_scheduled_delete\";a:1:{s:32:\"40cd750bba9870f18aada2478b24840a\";a:3:{s:8:\"schedule\";s:5:\"daily\";s:4:\"args\";a:0:{}s:8:\"interval\";i:86400;}}s:25:\"delete_expired_transients\";a:1:{s:32:\"40cd750bba9870f18aada2478b24840a\";a:3:{s:8:\"schedule\";s:5:\"daily\";s:4:\"args\";a:0:{}s:8:\"interval\";i:86400;}}}i:1794818530;a:1:{s:30:\"wp_scheduled_auto_draft_delete\";a:1:{s:32:\"40cd750bba9870f18aada2478b24840a\";a:3:{s:8:\"schedule\";s:5:\"daily\";s:4:\"args\";a:0:{}s:8:\"interval\";i:86400;}}}s:7:\"version\";i:2;}','on'),(2,'siteurl','http://localhost/sites/coverlore-phone-accessories/coverlore','on'),(3,'home','http://localhost/sites/coverlore-phone-accessories/coverlore','on'),(4,'blogname','Coverlore Phone Accessories','on'),(5,'blogdescription','','on'),(6,'users_can_register','0','on'),(7,'admin_email','admin@example.com','on'),(8,'start_of_week','1','on'),(9,'use_balanceTags','0','on'),(10,'use_smilies','1','on'),(11,'require_name_email','1','on'),(12,'comments_notify','1','on'),(13,'posts_per_rss','10','on'),(14,'rss_use_excerpt','0','on'),(15,'mailserver_url','mail.example.com','on'),(16,'mailserver_login','login@example.com','on'),(17,'mailserver_pass','','on'),(18,'mailserver_port','110','on'),(19,'default_category','1','on'),(20,'default_comment_status','open','on'),(21,'default_ping_status','open','on'),(22,'default_pingback_flag','0','on'),(23,'posts_per_page','10','on'),(24,'date_format','F j, Y','on'),(25,'time_format','g:i a','on'),(26,'links_updated_date_format','F j, Y g:i a','on'),(27,'comment_moderation','0','on'),(28,'moderation_notify','1','on'),(29,'permalink_structure','/%postname%/','on'),(31,'hack_file','0','on'),(32,'blog_charset','UTF-8','on'),(33,'moderation_keys','','off'),(34,'active_plugins','a:2:{i:0;s:33:\"coverlore-core/coverlore-core.php\";i:1;s:27:\"woocommerce/woocommerce.php\";}','on'),(35,'category_base','','on'),(36,'ping_sites','https://rpc.pingomatic.com/','on'),(37,'comment_max_links','2','on'),(38,'gmt_offset','0','on'),(39,'default_email_category','1','on'),(40,'recently_edited','','off'),(41,'template','coverlore','on'),(42,'stylesheet','coverlore','on'),(43,'comment_registration','0','on'),(44,'html_type','text/html','on'),(45,'use_trackback','0','on'),(46,'default_role','subscriber','on'),(47,'db_version','61833','on'),(48,'uploads_use_yearmonth_folders','1','on'),(49,'upload_path','','on'),(50,'blog_public','0','on'),(51,'default_link_category','2','on'),(52,'show_on_front','page','on'),(53,'tag_base','','on'),(54,'show_avatars','1','on'),(55,'avatar_rating','G','on'),(56,'upload_url_path','','on'),(57,'thumbnail_size_w','150','on'),(58,'thumbnail_size_h','150','on'),(59,'thumbnail_crop','1','on'),(60,'medium_size_w','300','on'),(61,'medium_size_h','300','on'),(62,'avatar_default','mystery','on'),(63,'large_size_w','1024','on'),(64,'large_size_h','1024','on'),(65,'image_default_link_type','none','on'),(66,'image_default_size','','on'),(67,'image_default_align','','on'),(68,'close_comments_for_old_posts','0','on'),(69,'close_comments_days_old','14','on'),(70,'thread_comments','1','on'),(71,'thread_comments_depth','5','on'),(72,'page_comments','0','on'),(73,'comments_per_page','50','on'),(74,'default_comments_page','newest','on'),(75,'comment_order','asc','on'),(76,'sticky_posts','a:0:{}','on'),(77,'widget_categories','a:2:{i:1;a:0:{}s:12:\"_multiwidget\";i:1;}','auto'),(78,'widget_text','a:2:{i:1;a:0:{}s:12:\"_multiwidget\";i:1;}','auto'),(79,'widget_rss','a:2:{i:1;a:0:{}s:12:\"_multiwidget\";i:1;}','auto'),(80,'uninstall_plugins','a:0:{}','off'),(81,'timezone_string','','on'),(82,'page_for_posts','40','on'),(83,'page_on_front','33','on'),(84,'default_post_format','0','on'),(85,'link_manager_enabled','0','on'),(86,'finished_splitting_shared_terms','1','on'),(87,'site_icon','0','on'),(88,'medium_large_size_w','768','on'),(89,'medium_large_size_h','0','on'),(90,'wp_page_for_privacy_policy','3','on'),(91,'show_comments_cookies_opt_in','1','on'),(92,'admin_email_lifespan','1810281694','on'),(93,'disallowed_keys','','off'),(94,'comment_previously_approved','1','on'),(95,'auto_plugin_theme_update_emails','a:0:{}','off'),(96,'auto_update_core_dev','enabled','on'),(97,'auto_update_core_minor','enabled','on'),(98,'auto_update_core_major','enabled','on'),(99,'wp_force_deactivated_plugins','a:0:{}','on'),(100,'wp_attachment_pages_enabled','0','on'),(101,'wp_notes_notify','1','on'),(102,'initial_db_version','61833','on'),(103,'wp_user_roles','a:7:{s:13:\"administrator\";a:2:{s:4:\"name\";s:13:\"Administrator\";s:12:\"capabilities\";a:115:{s:13:\"switch_themes\";b:1;s:11:\"edit_themes\";b:1;s:16:\"activate_plugins\";b:1;s:12:\"edit_plugins\";b:1;s:10:\"edit_users\";b:1;s:10:\"edit_files\";b:1;s:14:\"manage_options\";b:1;s:17:\"moderate_comments\";b:1;s:17:\"manage_categories\";b:1;s:12:\"manage_links\";b:1;s:12:\"upload_files\";b:1;s:6:\"import\";b:1;s:15:\"unfiltered_html\";b:1;s:10:\"edit_posts\";b:1;s:17:\"edit_others_posts\";b:1;s:20:\"edit_published_posts\";b:1;s:13:\"publish_posts\";b:1;s:10:\"edit_pages\";b:1;s:4:\"read\";b:1;s:8:\"level_10\";b:1;s:7:\"level_9\";b:1;s:7:\"level_8\";b:1;s:7:\"level_7\";b:1;s:7:\"level_6\";b:1;s:7:\"level_5\";b:1;s:7:\"level_4\";b:1;s:7:\"level_3\";b:1;s:7:\"level_2\";b:1;s:7:\"level_1\";b:1;s:7:\"level_0\";b:1;s:17:\"edit_others_pages\";b:1;s:20:\"edit_published_pages\";b:1;s:13:\"publish_pages\";b:1;s:12:\"delete_pages\";b:1;s:19:\"delete_others_pages\";b:1;s:22:\"delete_published_pages\";b:1;s:12:\"delete_posts\";b:1;s:19:\"delete_others_posts\";b:1;s:22:\"delete_published_posts\";b:1;s:20:\"delete_private_posts\";b:1;s:18:\"edit_private_posts\";b:1;s:18:\"read_private_posts\";b:1;s:20:\"delete_private_pages\";b:1;s:18:\"edit_private_pages\";b:1;s:18:\"read_private_pages\";b:1;s:12:\"delete_users\";b:1;s:12:\"create_users\";b:1;s:17:\"unfiltered_upload\";b:1;s:14:\"edit_dashboard\";b:1;s:14:\"update_plugins\";b:1;s:14:\"delete_plugins\";b:1;s:15:\"install_plugins\";b:1;s:13:\"update_themes\";b:1;s:14:\"install_themes\";b:1;s:11:\"update_core\";b:1;s:10:\"list_users\";b:1;s:12:\"remove_users\";b:1;s:13:\"promote_users\";b:1;s:18:\"edit_theme_options\";b:1;s:13:\"delete_themes\";b:1;s:6:\"export\";b:1;s:18:\"manage_woocommerce\";b:1;s:16:\"create_customers\";b:1;s:24:\"view_woocommerce_reports\";b:1;s:12:\"edit_product\";b:1;s:12:\"read_product\";b:1;s:14:\"delete_product\";b:1;s:13:\"edit_products\";b:1;s:20:\"edit_others_products\";b:1;s:16:\"publish_products\";b:1;s:21:\"read_private_products\";b:1;s:15:\"delete_products\";b:1;s:23:\"delete_private_products\";b:1;s:25:\"delete_published_products\";b:1;s:22:\"delete_others_products\";b:1;s:21:\"edit_private_products\";b:1;s:23:\"edit_published_products\";b:1;s:20:\"manage_product_terms\";b:1;s:18:\"edit_product_terms\";b:1;s:20:\"delete_product_terms\";b:1;s:20:\"assign_product_terms\";b:1;s:15:\"edit_shop_order\";b:1;s:15:\"read_shop_order\";b:1;s:17:\"delete_shop_order\";b:1;s:16:\"edit_shop_orders\";b:1;s:23:\"edit_others_shop_orders\";b:1;s:19:\"publish_shop_orders\";b:1;s:24:\"read_private_shop_orders\";b:1;s:18:\"delete_shop_orders\";b:1;s:26:\"delete_private_shop_orders\";b:1;s:28:\"delete_published_shop_orders\";b:1;s:25:\"delete_others_shop_orders\";b:1;s:24:\"edit_private_shop_orders\";b:1;s:26:\"edit_published_shop_orders\";b:1;s:23:\"manage_shop_order_terms\";b:1;s:21:\"edit_shop_order_terms\";b:1;s:23:\"delete_shop_order_terms\";b:1;s:23:\"assign_shop_order_terms\";b:1;s:16:\"edit_shop_coupon\";b:1;s:16:\"read_shop_coupon\";b:1;s:18:\"delete_shop_coupon\";b:1;s:17:\"edit_shop_coupons\";b:1;s:24:\"edit_others_shop_coupons\";b:1;s:20:\"publish_shop_coupons\";b:1;s:25:\"read_private_shop_coupons\";b:1;s:19:\"delete_shop_coupons\";b:1;s:27:\"delete_private_shop_coupons\";b:1;s:29:\"delete_published_shop_coupons\";b:1;s:26:\"delete_others_shop_coupons\";b:1;s:25:\"edit_private_shop_coupons\";b:1;s:27:\"edit_published_shop_coupons\";b:1;s:24:\"manage_shop_coupon_terms\";b:1;s:22:\"edit_shop_coupon_terms\";b:1;s:24:\"delete_shop_coupon_terms\";b:1;s:24:\"assign_shop_coupon_terms\";b:1;}}s:6:\"editor\";a:2:{s:4:\"name\";s:6:\"Editor\";s:12:\"capabilities\";a:34:{s:17:\"moderate_comments\";b:1;s:17:\"manage_categories\";b:1;s:12:\"manage_links\";b:1;s:12:\"upload_files\";b:1;s:15:\"unfiltered_html\";b:1;s:10:\"edit_posts\";b:1;s:17:\"edit_others_posts\";b:1;s:20:\"edit_published_posts\";b:1;s:13:\"publish_posts\";b:1;s:10:\"edit_pages\";b:1;s:4:\"read\";b:1;s:7:\"level_7\";b:1;s:7:\"level_6\";b:1;s:7:\"level_5\";b:1;s:7:\"level_4\";b:1;s:7:\"level_3\";b:1;s:7:\"level_2\";b:1;s:7:\"level_1\";b:1;s:7:\"level_0\";b:1;s:17:\"edit_others_pages\";b:1;s:20:\"edit_published_pages\";b:1;s:13:\"publish_pages\";b:1;s:12:\"delete_pages\";b:1;s:19:\"delete_others_pages\";b:1;s:22:\"delete_published_pages\";b:1;s:12:\"delete_posts\";b:1;s:19:\"delete_others_posts\";b:1;s:22:\"delete_published_posts\";b:1;s:20:\"delete_private_posts\";b:1;s:18:\"edit_private_posts\";b:1;s:18:\"read_private_posts\";b:1;s:20:\"delete_private_pages\";b:1;s:18:\"edit_private_pages\";b:1;s:18:\"read_private_pages\";b:1;}}s:6:\"author\";a:2:{s:4:\"name\";s:6:\"Author\";s:12:\"capabilities\";a:10:{s:12:\"upload_files\";b:1;s:10:\"edit_posts\";b:1;s:20:\"edit_published_posts\";b:1;s:13:\"publish_posts\";b:1;s:4:\"read\";b:1;s:7:\"level_2\";b:1;s:7:\"level_1\";b:1;s:7:\"level_0\";b:1;s:12:\"delete_posts\";b:1;s:22:\"delete_published_posts\";b:1;}}s:11:\"contributor\";a:2:{s:4:\"name\";s:11:\"Contributor\";s:12:\"capabilities\";a:5:{s:10:\"edit_posts\";b:1;s:4:\"read\";b:1;s:7:\"level_1\";b:1;s:7:\"level_0\";b:1;s:12:\"delete_posts\";b:1;}}s:10:\"subscriber\";a:2:{s:4:\"name\";s:10:\"Subscriber\";s:12:\"capabilities\";a:2:{s:4:\"read\";b:1;s:7:\"level_0\";b:1;}}s:8:\"customer\";a:2:{s:4:\"name\";s:8:\"Customer\";s:12:\"capabilities\";a:1:{s:4:\"read\";b:1;}}s:12:\"shop_manager\";a:2:{s:4:\"name\";s:12:\"Shop manager\";s:12:\"capabilities\";a:93:{s:7:\"level_9\";b:1;s:7:\"level_8\";b:1;s:7:\"level_7\";b:1;s:7:\"level_6\";b:1;s:7:\"level_5\";b:1;s:7:\"level_4\";b:1;s:7:\"level_3\";b:1;s:7:\"level_2\";b:1;s:7:\"level_1\";b:1;s:7:\"level_0\";b:1;s:4:\"read\";b:1;s:18:\"read_private_pages\";b:1;s:18:\"read_private_posts\";b:1;s:10:\"edit_posts\";b:1;s:10:\"edit_pages\";b:1;s:20:\"edit_published_posts\";b:1;s:20:\"edit_published_pages\";b:1;s:18:\"edit_private_pages\";b:1;s:18:\"edit_private_posts\";b:1;s:17:\"edit_others_posts\";b:1;s:17:\"edit_others_pages\";b:1;s:13:\"publish_posts\";b:1;s:13:\"publish_pages\";b:1;s:12:\"delete_posts\";b:1;s:12:\"delete_pages\";b:1;s:20:\"delete_private_pages\";b:1;s:20:\"delete_private_posts\";b:1;s:22:\"delete_published_pages\";b:1;s:22:\"delete_published_posts\";b:1;s:19:\"delete_others_posts\";b:1;s:19:\"delete_others_pages\";b:1;s:17:\"manage_categories\";b:1;s:12:\"manage_links\";b:1;s:17:\"moderate_comments\";b:1;s:12:\"upload_files\";b:1;s:6:\"export\";b:1;s:6:\"import\";b:1;s:10:\"list_users\";b:1;s:18:\"edit_theme_options\";b:1;s:18:\"manage_woocommerce\";b:1;s:16:\"create_customers\";b:1;s:24:\"view_woocommerce_reports\";b:1;s:12:\"edit_product\";b:1;s:12:\"read_product\";b:1;s:14:\"delete_product\";b:1;s:13:\"edit_products\";b:1;s:20:\"edit_others_products\";b:1;s:16:\"publish_products\";b:1;s:21:\"read_private_products\";b:1;s:15:\"delete_products\";b:1;s:23:\"delete_private_products\";b:1;s:25:\"delete_published_products\";b:1;s:22:\"delete_others_products\";b:1;s:21:\"edit_private_products\";b:1;s:23:\"edit_published_products\";b:1;s:20:\"manage_product_terms\";b:1;s:18:\"edit_product_terms\";b:1;s:20:\"delete_product_terms\";b:1;s:20:\"assign_product_terms\";b:1;s:15:\"edit_shop_order\";b:1;s:15:\"read_shop_order\";b:1;s:17:\"delete_shop_order\";b:1;s:16:\"edit_shop_orders\";b:1;s:23:\"edit_others_shop_orders\";b:1;s:19:\"publish_shop_orders\";b:1;s:24:\"read_private_shop_orders\";b:1;s:18:\"delete_shop_orders\";b:1;s:26:\"delete_private_shop_orders\";b:1;s:28:\"delete_published_shop_orders\";b:1;s:25:\"delete_others_shop_orders\";b:1;s:24:\"edit_private_shop_orders\";b:1;s:26:\"edit_published_shop_orders\";b:1;s:23:\"manage_shop_order_terms\";b:1;s:21:\"edit_shop_order_terms\";b:1;s:23:\"delete_shop_order_terms\";b:1;s:23:\"assign_shop_order_terms\";b:1;s:16:\"edit_shop_coupon\";b:1;s:16:\"read_shop_coupon\";b:1;s:18:\"delete_shop_coupon\";b:1;s:17:\"edit_shop_coupons\";b:1;s:24:\"edit_others_shop_coupons\";b:1;s:20:\"publish_shop_coupons\";b:1;s:25:\"read_private_shop_coupons\";b:1;s:19:\"delete_shop_coupons\";b:1;s:27:\"delete_private_shop_coupons\";b:1;s:29:\"delete_published_shop_coupons\";b:1;s:26:\"delete_others_shop_coupons\";b:1;s:25:\"edit_private_shop_coupons\";b:1;s:27:\"edit_published_shop_coupons\";b:1;s:24:\"manage_shop_coupon_terms\";b:1;s:22:\"edit_shop_coupon_terms\";b:1;s:24:\"delete_shop_coupon_terms\";b:1;s:24:\"assign_shop_coupon_terms\";b:1;}}}','on'),(104,'fresh_site','0','off'),(105,'user_count','1','off'),(106,'widget_block','a:6:{i:2;a:1:{s:7:\"content\";s:19:\"<!-- wp:search /-->\";}i:3;a:1:{s:7:\"content\";s:154:\"<!-- wp:group --><div class=\"wp-block-group\"><!-- wp:heading --><h2>Recent Posts</h2><!-- /wp:heading --><!-- wp:latest-posts /--></div><!-- /wp:group -->\";}i:4;a:1:{s:7:\"content\";s:227:\"<!-- wp:group --><div class=\"wp-block-group\"><!-- wp:heading --><h2>Recent Comments</h2><!-- /wp:heading --><!-- wp:latest-comments {\"displayAvatar\":false,\"displayDate\":false,\"displayExcerpt\":false} /--></div><!-- /wp:group -->\";}i:5;a:1:{s:7:\"content\";s:146:\"<!-- wp:group --><div class=\"wp-block-group\"><!-- wp:heading --><h2>Archives</h2><!-- /wp:heading --><!-- wp:archives /--></div><!-- /wp:group -->\";}i:6;a:1:{s:7:\"content\";s:150:\"<!-- wp:group --><div class=\"wp-block-group\"><!-- wp:heading --><h2>Categories</h2><!-- /wp:heading --><!-- wp:categories /--></div><!-- /wp:group -->\";}s:12:\"_multiwidget\";i:1;}','auto'),(107,'sidebars_widgets','a:3:{s:19:\"wp_inactive_widgets\";a:5:{i:0;s:7:\"block-2\";i:1;s:7:\"block-3\";i:2;s:7:\"block-4\";i:3;s:7:\"block-5\";i:4;s:7:\"block-6\";}s:12:\"shop-filters\";a:0:{}s:13:\"array_version\";i:3;}','auto'),(108,'widget_pages','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(109,'widget_calendar','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(110,'widget_archives','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(111,'widget_media_audio','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(112,'widget_media_image','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(113,'widget_media_gallery','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(114,'widget_media_video','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(115,'widget_meta','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(116,'widget_search','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(117,'widget_recent-posts','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(118,'widget_recent-comments','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(119,'widget_tag_cloud','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(120,'widget_nav_menu','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(121,'widget_custom_html','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(465,'_transient_product_query-transient-version','1794751000.894223','on'),(466,'_transient_timeout_wc_product_loop_e0801cdbb165bde4c5a46739616fe81c','1797343000','off'),(467,'_transient_wc_product_loop_e0801cdbb165bde4c5a46739616fe81c','a:2:{s:7:\"version\";s:17:\"1794751000.894223\";s:5:\"value\";O:8:\"stdClass\":5:{s:3:\"ids\";a:4:{i:0;i:12;i:1;i:20;i:2;i:16;i:3;i:13;}s:5:\"total\";i:4;s:11:\"total_pages\";i:1;s:8:\"per_page\";i:4;s:12:\"current_page\";i:1;}}','off'),(468,'_transient_timeout_wc_term_counts','1797347104','off'),(469,'_transient_wc_term_counts','a:8:{s:14:\"16_product_cat\";i:3;s:14:\"19_product_cat\";i:3;s:14:\"17_product_cat\";i:3;s:14:\"18_product_cat\";i:2;s:14:\"23_product_cat\";i:2;s:14:\"21_product_cat\";i:3;s:14:\"20_product_cat\";i:2;s:14:\"22_product_cat\";i:2;}','off'),(470,'_transient_wp_styles_for_blocks','a:2:{s:4:\"hash\";s:32:\"8c0c35498911f43de6ce86e1b602d2b8\";s:6:\"blocks\";a:10:{s:32:\"832dc2d864d79097d8b8b493ad93453b\";s:0:\"\";s:32:\"45d3e0c4afcbd8cf25cb1ba51abfb3d7\";s:46:\":root :where(.wp-block-icon svg){width: 24px;}\";s:32:\"feca6e996f694be2d29599793228e0d7\";s:0:\"\";s:32:\"5eef131663eddaf830554df656fc2968\";s:324:\":where(.wp-block-gallery.is-layout-flex){gap: var( --wp--style--gallery-gap-default, var( --gallery-block--gutter-size, var( --wp--style--block-gap, 0.5em ) ) );}:where(.wp-block-gallery.is-layout-grid){gap: var( --wp--style--gallery-gap-default, var( --gallery-block--gutter-size, var( --wp--style--block-gap, 0.5em ) ) );}\";s:32:\"c99c05932c6685777ec5b856698fcc7d\";s:118:\":where(.wp-block-latest-posts.is-layout-flex){gap: 1.25em;}:where(.wp-block-latest-posts.is-layout-grid){gap: 1.25em;}\";s:32:\"dec8d648f30b13caec8e61374591787d\";s:120:\":where(.wp-block-post-template.is-layout-flex){gap: 1.25em;}:where(.wp-block-post-template.is-layout-grid){gap: 1.25em;}\";s:32:\"6c35533f7a92cce94808323603db9fc8\";s:120:\":where(.wp-block-term-template.is-layout-flex){gap: 1.25em;}:where(.wp-block-term-template.is-layout-grid){gap: 1.25em;}\";s:32:\"6a0505cd5c78a87ed77570cda43c1132\";s:102:\":where(.wp-block-columns.is-layout-flex){gap: 2em;}:where(.wp-block-columns.is-layout-grid){gap: 2em;}\";s:32:\"25a66f156386551185570f72a9f7d44e\";s:69:\":root :where(.wp-block-pullquote){font-size: 1.5em;line-height: 1.6;}\";s:32:\"f0b0c0ec3de21a889b2f51ae0c91357a\";s:0:\"\";}}','on'),(471,'_transient_jetpack_autoloader_plugin_paths','a:1:{i:0;s:47:\"C:/wamp64/www/sites/_shared/plugins/woocommerce\";}','on'),(495,'_transient_timeout_clc_rating_counts','1794756696','off'),(496,'_transient_clc_rating_counts','a:5:{i:1;i:0;i:2;i:0;i:3;i:5;i:4;i:10;i:5;i:25;}','off'),(502,'_transient_timeout_wc_related_19','1794842202','off'),(503,'_transient_wc_related_19','a:1:{s:50:\"limit=4&exclude_ids%5B0%5D=0&exclude_ids%5B1%5D=19\";a:1:{i:0;s:2:\"18\";}}','off'),(504,'_transient_timeout_wc_blocks_query_5363a57d92ddac380bcea0733b79eaad','1797347131','off'),(505,'_transient_wc_blocks_query_5363a57d92ddac380bcea0733b79eaad','a:2:{s:7:\"version\";s:17:\"1794751000.894223\";s:5:\"value\";a:4:{i:0;i:31;i:1;i:30;i:2;i:29;i:3;i:28;}}','off'),(506,'_transient_shipping-transient-version','1794755131.636370','on'),(507,'_transient_timeout_wc_shipping_method_count','1797347131','off'),(508,'_transient_wc_shipping_method_count','a:4:{s:7:\"version\";s:17:\"1794755131.636370\";s:6:\"legacy\";i:0;s:7:\"enabled\";i:2;s:8:\"disabled\";i:0;}','off'),(129,'action_scheduler_hybrid_store_demarkation','6','auto'),(319,'woocommerce_onboarding_profile','a:1:{s:7:\"skipped\";b:1;}','auto'),(322,'action_scheduler_lock_async-request-runner','6af9ca564a8358.11880505|1794755218','no'),(323,'woocommerce_admin_notices','a:0:{}','auto'),(325,'woocommerce_maxmind_geolocation_settings','a:1:{s:15:\"database_prefix\";s:32:\"FTehFbJNwxyS0L0gggHqoUqt19vzsWqz\";}','on'),(327,'widget_woocommerce_widget_cart','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(328,'widget_woocommerce_layered_nav_filters','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(329,'widget_woocommerce_layered_nav','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(330,'widget_woocommerce_price_filter','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(331,'widget_woocommerce_product_categories','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(332,'widget_woocommerce_product_search','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(333,'widget_woocommerce_product_tag_cloud','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(334,'widget_woocommerce_products','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(335,'widget_woocommerce_recently_viewed_products','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(336,'widget_woocommerce_top_rated_products','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(337,'widget_woocommerce_recent_reviews','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(338,'widget_woocommerce_rating_filter','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(339,'widget_wc_brands_brand_description','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(340,'widget_woocommerce_brand_nav','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(341,'widget_wc_brands_brand_thumbnails','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(477,'_transient_timeout__woocommerce_helper_subscriptions','1794751905','off'),(478,'_transient__woocommerce_helper_subscriptions','a:0:{}','off'),(479,'_transient_timeout__woocommerce_helper_subscriptions_api_error','1794751905','off'),(480,'_transient__woocommerce_helper_subscriptions_api_error','a:2:{s:4:\"code\";i:401;s:7:\"message\";s:141:\"Authentication failed. Please try again after a few minutes. If the issue persists, disconnect your store from WooCommerce.com and reconnect.\";}','off'),(481,'_site_transient_timeout_theme_roots','1794752805','off'),(482,'_site_transient_theme_roots','a:4:{s:9:\"coverlore\";s:7:\"/themes\";s:16:\"twentytwentyfive\";s:7:\"/themes\";s:16:\"twentytwentyfour\";s:7:\"/themes\";s:17:\"twentytwentythree\";s:7:\"/themes\";}','off'),(483,'_site_transient_update_plugins','O:8:\"stdClass\":5:{s:12:\"last_checked\";i:1794751005;s:8:\"response\";a:0:{}s:12:\"translations\";a:0:{}s:9:\"no_update\";a:3:{s:19:\"akismet/akismet.php\";O:8:\"stdClass\":10:{s:2:\"id\";s:21:\"w.org/plugins/akismet\";s:4:\"slug\";s:7:\"akismet\";s:6:\"plugin\";s:19:\"akismet/akismet.php\";s:11:\"new_version\";s:5:\"5.7.2\";s:3:\"url\";s:38:\"https://wordpress.org/plugins/akismet/\";s:7:\"package\";s:56:\"https://downloads.wordpress.org/plugin/akismet.5.7.2.zip\";s:5:\"icons\";a:2:{s:2:\"2x\";s:60:\"https://ps.w.org/akismet/assets/icon-256x256.png?rev=2818463\";s:2:\"1x\";s:60:\"https://ps.w.org/akismet/assets/icon-128x128.png?rev=2818463\";}s:7:\"banners\";a:2:{s:2:\"2x\";s:63:\"https://ps.w.org/akismet/assets/banner-1544x500.png?rev=2900731\";s:2:\"1x\";s:62:\"https://ps.w.org/akismet/assets/banner-772x250.png?rev=2900731\";}s:11:\"banners_rtl\";a:0:{}s:8:\"requires\";s:3:\"5.8\";}s:9:\"hello.php\";O:8:\"stdClass\":10:{s:2:\"id\";s:25:\"w.org/plugins/hello-dolly\";s:4:\"slug\";s:11:\"hello-dolly\";s:6:\"plugin\";s:9:\"hello.php\";s:11:\"new_version\";s:5:\"1.7.2\";s:3:\"url\";s:42:\"https://wordpress.org/plugins/hello-dolly/\";s:7:\"package\";s:60:\"https://downloads.wordpress.org/plugin/hello-dolly.1.7.2.zip\";s:5:\"icons\";a:2:{s:2:\"2x\";s:64:\"https://ps.w.org/hello-dolly/assets/icon-256x256.jpg?rev=2052855\";s:2:\"1x\";s:64:\"https://ps.w.org/hello-dolly/assets/icon-128x128.jpg?rev=2052855\";}s:7:\"banners\";a:2:{s:2:\"2x\";s:67:\"https://ps.w.org/hello-dolly/assets/banner-1544x500.jpg?rev=2645582\";s:2:\"1x\";s:66:\"https://ps.w.org/hello-dolly/assets/banner-772x250.jpg?rev=2052855\";}s:11:\"banners_rtl\";a:0:{}s:8:\"requires\";s:3:\"4.6\";}s:27:\"woocommerce/woocommerce.php\";O:8:\"stdClass\":10:{s:2:\"id\";s:25:\"w.org/plugins/woocommerce\";s:4:\"slug\";s:11:\"woocommerce\";s:6:\"plugin\";s:27:\"woocommerce/woocommerce.php\";s:11:\"new_version\";s:6:\"11.3.0\";s:3:\"url\";s:42:\"https://wordpress.org/plugins/woocommerce/\";s:7:\"package\";s:61:\"https://downloads.wordpress.org/plugin/woocommerce.11.3.0.zip\";s:5:\"icons\";a:2:{s:2:\"1x\";s:56:\"https://ps.w.org/woocommerce/assets/icon.svg?rev=3640790\";s:3:\"svg\";s:56:\"https://ps.w.org/woocommerce/assets/icon.svg?rev=3640790\";}s:7:\"banners\";a:2:{s:2:\"2x\";s:67:\"https://ps.w.org/woocommerce/assets/banner-1544x500.png?rev=3640790\";s:2:\"1x\";s:66:\"https://ps.w.org/woocommerce/assets/banner-772x250.png?rev=3640790\";}s:11:\"banners_rtl\";a:0:{}s:8:\"requires\";s:3:\"7.0\";}}s:7:\"checked\";a:4:{s:19:\"akismet/akismet.php\";s:5:\"5.7.2\";s:33:\"coverlore-core/coverlore-core.php\";s:5:\"1.0.0\";s:9:\"hello.php\";s:5:\"1.7.2\";s:27:\"woocommerce/woocommerce.php\";s:6:\"11.3.0\";}}','off'),(484,'_site_transient_update_themes','O:8:\"stdClass\":5:{s:12:\"last_checked\";i:1794751006;s:7:\"checked\";a:4:{s:9:\"coverlore\";s:5:\"1.0.0\";s:16:\"twentytwentyfive\";s:3:\"1.5\";s:16:\"twentytwentyfour\";s:3:\"1.6\";s:17:\"twentytwentythree\";s:3:\"1.7\";}s:8:\"response\";a:0:{}s:9:\"no_update\";a:3:{s:16:\"twentytwentyfive\";a:6:{s:5:\"theme\";s:16:\"twentytwentyfive\";s:11:\"new_version\";s:3:\"1.5\";s:3:\"url\";s:46:\"https://wordpress.org/themes/twentytwentyfive/\";s:7:\"package\";s:62:\"https://downloads.wordpress.org/theme/twentytwentyfive.1.5.zip\";s:8:\"requires\";s:3:\"6.7\";s:12:\"requires_php\";s:3:\"7.2\";}s:16:\"twentytwentyfour\";a:6:{s:5:\"theme\";s:16:\"twentytwentyfour\";s:11:\"new_version\";s:3:\"1.6\";s:3:\"url\";s:46:\"https://wordpress.org/themes/twentytwentyfour/\";s:7:\"package\";s:62:\"https://downloads.wordpress.org/theme/twentytwentyfour.1.6.zip\";s:8:\"requires\";s:3:\"6.4\";s:12:\"requires_php\";s:3:\"7.0\";}s:17:\"twentytwentythree\";a:6:{s:5:\"theme\";s:17:\"twentytwentythree\";s:11:\"new_version\";s:3:\"1.7\";s:3:\"url\";s:47:\"https://wordpress.org/themes/twentytwentythree/\";s:7:\"package\";s:63:\"https://downloads.wordpress.org/theme/twentytwentythree.1.7.zip\";s:8:\"requires\";s:3:\"6.1\";s:12:\"requires_php\";s:3:\"5.6\";}}s:12:\"translations\";a:0:{}}','off'),(349,'woocommerce_catalog_rows','4','auto'),(350,'woocommerce_catalog_columns','3','auto'),(351,'woocommerce_maybe_regenerate_images_hash','580071c9ca8004494383d30df1525c25','auto'),(368,'wc_variation_gallery_migration_completed_at','1794730731','auto'),(369,'jetpack_options','a:1:{s:14:\"last_heartbeat\";i:1794730731;}','auto'),(372,'woocommerce_custom_orders_table_created','yes','auto'),(373,'woocommerce_coming_soon','no','auto'),(374,'woocommerce_store_pages_only','yes','auto'),(375,'woocommerce_email_improvements_default_enabled','yes','auto'),(376,'woocommerce_email_improvements_first_enabled_at','2026-11-15 08:18:54','auto'),(377,'woocommerce_email_improvements_last_enabled_at','2026-11-15 08:18:54','auto'),(378,'woocommerce_email_improvements_enabled_count','1','auto'),(379,'woocommerce_customer_stock_notifications_allow_signups','yes','auto'),(380,'woocommerce_analytics_scheduled_import','yes','auto'),(381,'woocommerce_admin_scheduler_last_processed_order_modified_date','2026-11-15 08:37:54','off'),(382,'woocommerce_admin_scheduler_last_processed_order_id','0','off'),(383,'woocommerce_use_legacy_get_variations_price_hash','no','on'),(384,'woocommerce_initial_installed_version','11.3.0','off'),(385,'wc_blocks_db_schema_version','260','auto'),(386,'wc_remote_inbox_notifications_stored_state','O:8:\"stdClass\":2:{s:22:\"there_were_no_products\";b:0;s:22:\"there_are_now_products\";b:1;}','off'),(458,'_transient_woocommerce_webhook_ids_status_active','a:0:{}','on'),(387,'wp_calendar_block_has_published_posts','1','auto'),(389,'woocommerce_flat_rate_1_settings','a:3:{s:5:\"title\";s:16:\"Tracked delivery\";s:10:\"tax_status\";s:7:\"taxable\";s:4:\"cost\";s:4:\"3.95\";}','auto'),(390,'woocommerce_free_shipping_2_settings','a:3:{s:5:\"title\";s:21:\"Free tracked delivery\";s:8:\"requires\";s:10:\"min_amount\";s:10:\"min_amount\";s:2:\"45\";}','auto'),(391,'coverlore_core_setup_done','1794730741','auto'),(394,'action_scheduler_migration_status','complete','auto'),(395,'as_has_wp_comment_logs','no','on'),(475,'_site_transient_update_core','O:8:\"stdClass\":4:{s:7:\"updates\";a:1:{i:0;O:8:\"stdClass\":10:{s:8:\"response\";s:6:\"latest\";s:8:\"download\";s:59:\"https://downloads.wordpress.org/release/wordpress-7.1.4.zip\";s:6:\"locale\";s:5:\"en_US\";s:8:\"packages\";O:8:\"stdClass\":5:{s:4:\"full\";s:59:\"https://downloads.wordpress.org/release/wordpress-7.1.4.zip\";s:10:\"no_content\";s:70:\"https://downloads.wordpress.org/release/wordpress-7.1.4-no-content.zip\";s:11:\"new_bundled\";s:71:\"https://downloads.wordpress.org/release/wordpress-7.1.4-new-bundled.zip\";s:7:\"partial\";s:0:\"\";s:8:\"rollback\";s:0:\"\";}s:7:\"current\";s:5:\"7.1.4\";s:7:\"version\";s:5:\"7.1.4\";s:11:\"php_version\";s:3:\"7.4\";s:13:\"mysql_version\";s:5:\"5.5.5\";s:11:\"new_bundled\";s:3:\"6.7\";s:15:\"partial_version\";s:0:\"\";}}s:12:\"last_checked\";i:1794751004;s:15:\"version_checked\";s:5:\"7.1.4\";s:12:\"translations\";a:0:{}}','off'),(400,'finished_updating_comment_type','1','auto'),(500,'_transient_timeout_as_is_ensure_recurring_actions_scheduled','1794758708','off'),(501,'_transient_as_is_ensure_recurring_actions_scheduled','1','off'),(404,'woocommerce_admin_pes_incentive_woopayments_store_had_woopayments','no','auto'),(405,'woocommerce_admin_pes_incentive_woopayments_store_had_woopayments_version','2','auto'),(408,'woocommerce_gateway_order','a:6:{s:19:\"_wc_pes_woopayments\";i:0;s:25:\"_wc_pes_paypal_full_stack\";i:1;s:33:\"_wc_offline_payment_methods_group\";i:2;s:4:\"bacs\";i:3;s:6:\"cheque\";i:4;s:3:\"cod\";i:5;}','auto'),(125,'theme_mods_twentytwentyfive','a:2:{s:18:\"custom_css_post_id\";i:-1;s:16:\"sidebars_widgets\";a:2:{s:4:\"time\";i:1794730725;s:4:\"data\";a:3:{s:19:\"wp_inactive_widgets\";a:0:{}s:9:\"sidebar-1\";a:3:{i:0;s:7:\"block-2\";i:1;s:7:\"block-3\";i:2;s:7:\"block-4\";}s:9:\"sidebar-2\";a:2:{i:0;s:7:\"block-5\";i:1;s:7:\"block-6\";}}}}','off'),(437,'woocommerce_checkout_phone_field','optional','auto'),(438,'woocommerce_checkout_company_field','hidden','auto'),(439,'woocommerce_checkout_address_2_field','optional','auto'),(441,'category_children','a:0:{}','auto'),(442,'product_brand_children','a:0:{}','auto'),(128,'recovery_keys','a:0:{}','off'),(131,'schema-ActionScheduler_LoggerSchema','3.0.1794730671','auto'),(130,'schema-ActionScheduler_StoreSchema','8.0.1794730671','auto'),(139,'woocommerce_order_stats_has_fulfillment_column','no','off'),(311,'woocommerce_admin_install_timestamp','1794730676','auto'),(138,'woocommerce_newly_installed','no','auto'),(140,'woocommerce_schema_version','920','auto'),(141,'woocommerce_store_address','','on'),(142,'woocommerce_store_address_2','','on'),(143,'woocommerce_store_city','','on'),(144,'woocommerce_default_country','US:CA','on'),(145,'woocommerce_store_postcode','','on'),(146,'woocommerce_allowed_countries','all','on'),(147,'woocommerce_all_except_countries','','on'),(148,'woocommerce_specific_allowed_countries','','on'),(149,'woocommerce_ship_to_countries','','on'),(150,'woocommerce_specific_ship_to_countries','','on'),(151,'woocommerce_default_customer_address','base','on'),(152,'woocommerce_address_autocomplete_enabled','no','on'),(153,'woocommerce_calc_taxes','no','on'),(154,'woocommerce_enable_coupons','yes','on'),(155,'woocommerce_calc_discounts_sequentially','no','off'),(156,'woocommerce_currency','USD','on'),(157,'woocommerce_currency_pos','left','on'),(158,'woocommerce_price_thousand_sep',',','on'),(159,'woocommerce_price_decimal_sep','.','on'),(160,'woocommerce_price_num_decimals','2','on'),(161,'woocommerce_shop_page_id','7','on'),(162,'woocommerce_cart_redirect_after_add','no','on'),(163,'woocommerce_enable_ajax_add_to_cart','yes','on'),(164,'woocommerce_placeholder_image','6','on'),(165,'woocommerce_weight_unit','lbs','on'),(166,'woocommerce_dimension_unit','in','on'),(167,'woocommerce_enable_reviews','yes','on'),(168,'woocommerce_review_rating_verification_label','yes','off'),(169,'woocommerce_review_rating_verification_required','no','off'),(170,'woocommerce_enable_review_rating','yes','on'),(171,'woocommerce_review_rating_required','yes','off'),(172,'woocommerce_manage_stock','yes','on'),(173,'woocommerce_hold_stock_minutes','60','off'),(174,'woocommerce_notify_low_stock','yes','off'),(175,'woocommerce_notify_no_stock','yes','off'),(176,'woocommerce_notify_backorder','yes','off'),(177,'woocommerce_stock_email_recipient','admin@example.com','off'),(178,'woocommerce_notify_low_stock_amount','2','off'),(179,'woocommerce_notify_no_stock_amount','0','on'),(180,'woocommerce_hide_out_of_stock_items','no','on'),(181,'woocommerce_stock_format','','on'),(182,'woocommerce_file_download_method','force','off'),(183,'woocommerce_downloads_redirect_fallback_allowed','no','off'),(184,'woocommerce_downloads_require_login','no','off'),(185,'woocommerce_downloads_grant_access_after_payment','yes','off'),(186,'woocommerce_downloads_deliver_inline','','off'),(187,'woocommerce_downloads_add_hash_to_filename','yes','on'),(188,'woocommerce_downloads_count_partial','yes','on'),(314,'woocommerce_attribute_lookup_enabled','no','auto'),(190,'woocommerce_attribute_lookup_direct_updates','no','on'),(191,'woocommerce_attribute_lookup_optimized_updates','no','on'),(192,'woocommerce_product_match_featured_image_by_sku','no','on'),(193,'woocommerce_prices_include_tax','no','on'),(194,'woocommerce_tax_based_on','shipping','on'),(195,'woocommerce_shipping_tax_class','inherit','on'),(196,'woocommerce_tax_round_at_subtotal','no','on'),(197,'woocommerce_tax_classes','','on'),(198,'woocommerce_tax_display_shop','excl','on'),(199,'woocommerce_tax_display_cart','excl','on'),(200,'woocommerce_price_display_suffix','','on'),(201,'woocommerce_tax_total_display','itemized','off'),(202,'woocommerce_enable_shipping_calc','yes','off'),(203,'woocommerce_shipping_cost_requires_address','no','on'),(204,'woocommerce_shipping_hide_rates_when_free','no','off'),(205,'woocommerce_ship_to_destination','billing','off'),(206,'woocommerce_shipping_debug_mode','no','on'),(207,'woocommerce_enable_guest_checkout','yes','off'),(208,'woocommerce_enable_checkout_login_reminder','no','off'),(209,'woocommerce_enable_delayed_account_creation','no','off'),(210,'woocommerce_enable_signup_and_login_from_checkout','no','off'),(211,'woocommerce_enable_myaccount_registration','no','off'),(212,'woocommerce_registration_generate_password','yes','off'),(213,'woocommerce_registration_generate_username','yes','off'),(214,'woocommerce_erasure_request_removes_order_data','no','off'),(215,'woocommerce_erasure_request_removes_download_data','no','off'),(216,'woocommerce_allow_bulk_remove_personal_data','no','off'),(217,'woocommerce_registration_privacy_policy_text','Your personal data will be used to support your experience throughout this website, to manage access to your account, and for other purposes described in our [privacy_policy].','on'),(218,'woocommerce_checkout_privacy_policy_text','Your personal data will be used to process your order, support your experience throughout this website, and for other purposes described in our [privacy_policy].','on'),(219,'woocommerce_delete_inactive_accounts','a:2:{s:6:\"number\";s:0:\"\";s:4:\"unit\";s:6:\"months\";}','off'),(220,'woocommerce_trash_pending_orders','','off'),(221,'woocommerce_trash_failed_orders','','off'),(222,'woocommerce_trash_cancelled_orders','','off'),(223,'woocommerce_anonymize_refunded_orders','a:2:{s:6:\"number\";s:0:\"\";s:4:\"unit\";s:6:\"months\";}','off'),(224,'woocommerce_anonymize_completed_orders','a:2:{s:6:\"number\";s:0:\"\";s:4:\"unit\";s:6:\"months\";}','off'),(225,'woocommerce_email_from_address','admin@example.com','off'),(226,'woocommerce_email_reply_to_enabled','no','off'),(227,'woocommerce_email_reply_to_name','','off'),(228,'woocommerce_email_reply_to_address','','off'),(229,'woocommerce_email_header_image','','off'),(230,'woocommerce_email_header_image_width','120','on'),(231,'woocommerce_email_header_alignment','left','on'),(232,'woocommerce_email_font_family','Helvetica','on'),(233,'woocommerce_email_footer_text','{site_title}<br />{store_address}','off'),(234,'woocommerce_email_base_color','#8526ff','off'),(235,'woocommerce_email_background_color','#ffffff','off'),(236,'woocommerce_email_body_background_color','#ffffff','off'),(237,'woocommerce_email_text_color','#1e1e1e','off'),(238,'woocommerce_email_footer_text_color','#787c82','off'),(239,'woocommerce_email_auto_sync_with_theme','yes','off'),(240,'woocommerce_pos_store_address','','on'),(241,'woocommerce_pos_store_phone','','on'),(242,'woocommerce_pos_store_email','admin@example.com','on'),(243,'woocommerce_pos_refund_returns_policy','','on'),(244,'woocommerce_cart_page_id','8','off'),(245,'woocommerce_checkout_page_id','9','off'),(246,'woocommerce_myaccount_page_id','10','off'),(247,'woocommerce_terms_page_id','','off'),(248,'woocommerce_refund_returns_page_id','11','off'),(249,'woocommerce_force_ssl_checkout','no','on'),(250,'woocommerce_unforce_ssl_checkout','no','on'),(251,'woocommerce_checkout_pay_endpoint','order-pay','on'),(252,'woocommerce_checkout_order_received_endpoint','order-received','on'),(253,'woocommerce_myaccount_add_payment_method_endpoint','add-payment-method','on'),(254,'woocommerce_myaccount_delete_payment_method_endpoint','delete-payment-method','on'),(255,'woocommerce_myaccount_set_default_payment_method_endpoint','set-default-payment-method','on'),(256,'woocommerce_myaccount_orders_endpoint','orders','on'),(257,'woocommerce_myaccount_view_order_endpoint','view-order','on'),(258,'woocommerce_myaccount_downloads_endpoint','downloads','on'),(259,'woocommerce_myaccount_edit_account_endpoint','edit-account','on'),(260,'woocommerce_myaccount_edit_address_endpoint','edit-address','on'),(261,'woocommerce_myaccount_payment_methods_endpoint','payment-methods','on'),(262,'woocommerce_myaccount_lost_password_endpoint','lost-password','on'),(263,'woocommerce_logout_endpoint','customer-logout','on'),(264,'woocommerce_allow_tracking','no','on'),(265,'woocommerce_show_marketplace_suggestions','yes','off'),(266,'woocommerce_custom_orders_table_enabled','yes','on'),(267,'woocommerce_analytics_enabled','yes','on'),(268,'woocommerce_feature_rate_limit_checkout_enabled','no','on'),(269,'woocommerce_feature_order_withdrawal_enabled','no','on'),(270,'woocommerce_queue_flush_rewrite_rules','no','auto'),(271,'woocommerce_feature_order_attribution_enabled','yes','on'),(272,'woocommerce_hpos_datastore_caching_enabled','no','on'),(273,'woocommerce_feature_remote_logging_enabled','yes','on'),(274,'woocommerce_feature_deferred_transactional_emails_enabled','no','on'),(275,'woocommerce_feature_customer_review_request_enabled','no','on'),(276,'woocommerce_feature_email_improvements_enabled','yes','on'),(279,'woocommerce_email_improvements_disabled_count','1','auto'),(280,'woocommerce_email_improvements_first_disabled_at','2026-11-15 08:17:54','auto'),(281,'woocommerce_email_improvements_last_disabled_at','2026-11-15 08:17:54','auto'),(282,'woocommerce_feature_blueprint_enabled','yes','on'),(283,'woocommerce_feature_cost_of_goods_sold_enabled','no','on'),(284,'woocommerce_feature_product_gallery_videos_enabled','no','on'),(285,'woocommerce_hpos_fts_index_enabled','no','on'),(286,'woocommerce_feature_block_email_editor_enabled','no','on'),(287,'woocommerce_feature_wc_visual_attribute_enabled','no','on'),(288,'woocommerce_feature_destroy-empty-sessions_enabled','no','on'),(289,'woocommerce_feature_rest_api_caching_enabled','no','on'),(290,'woocommerce_cart_save_for_later_enabled','no','on'),(291,'woocommerce_product_wishlist_enabled','no','on'),(292,'woocommerce_feature_product_instance_caching_enabled','yes','on'),(293,'woocommerce_feature_customer_stock_notifications_enabled','no','on'),(294,'woocommerce_feature_block_editor_unified_assets_enabled','no','on'),(295,'woocommerce_feature_extensible_abilities_enabled','no','on'),(296,'woocommerce_single_image_width','600','on'),(297,'woocommerce_thumbnail_image_width','300','on'),(298,'woocommerce_checkout_highlight_required_fields','yes','on'),(299,'woocommerce_demo_store','no','off'),(300,'wc_downloads_approved_directories_mode','enabled','auto'),(301,'woocommerce_permalinks','a:5:{s:12:\"product_base\";s:7:\"product\";s:13:\"category_base\";s:16:\"product-category\";s:8:\"tag_base\";s:11:\"product-tag\";s:14:\"attribute_base\";s:0:\"\";s:22:\"use_verbose_page_rules\";b:0;}','auto'),(302,'current_theme_supports_woocommerce','yes','auto'),(360,'product_cat_children','a:0:{}','auto'),(304,'default_product_cat','15','auto'),(307,'woocommerce_paypal_settings','a:25:{s:7:\"enabled\";s:2:\"no\";s:5:\"title\";s:6:\"PayPal\";s:11:\"description\";s:85:\"Pay via PayPal; you can pay with your credit card if you don\'t have a PayPal account.\";s:5:\"email\";s:17:\"admin@example.com\";s:8:\"advanced\";s:0:\"\";s:8:\"testmode\";s:2:\"no\";s:13:\"paymentaction\";s:4:\"sale\";s:14:\"paypal_buttons\";s:3:\"yes\";s:14:\"invoice_prefix\";s:3:\"WC-\";s:13:\"send_shipping\";s:3:\"yes\";s:16:\"address_override\";s:2:\"no\";s:5:\"debug\";s:2:\"no\";s:9:\"image_url\";s:0:\"\";s:16:\"ipn_notification\";s:3:\"yes\";s:14:\"receiver_email\";s:17:\"admin@example.com\";s:14:\"identity_token\";s:0:\"\";s:11:\"api_details\";s:0:\"\";s:12:\"api_username\";s:0:\"\";s:12:\"api_password\";s:0:\"\";s:13:\"api_signature\";s:0:\"\";s:20:\"sandbox_api_username\";s:0:\"\";s:20:\"sandbox_api_password\";s:0:\"\";s:21:\"sandbox_api_signature\";s:0:\"\";s:28:\"transact_onboarding_complete\";s:2:\"no\";s:12:\"_should_load\";s:2:\"no\";}','on'),(308,'woocommerce_version','11.3.0','auto'),(309,'woocommerce_db_version','11.3.0-1','auto'),(310,'woocommerce_store_id','cc80c705-16a1-4c21-aaca-7a024d5479ef','auto'),(464,'rewrite_rules','a:236:{s:24:\"^wc-auth/v([1]{1})/(.*)?\";s:63:\"index.php?wc-auth-version=$matches[1]&wc-auth-route=$matches[2]\";s:21:\"^wc/file/transient/?$\";s:33:\"index.php?wc-transient-file-name=\";s:24:\"^wc/file/transient/(.+)$\";s:44:\"index.php?wc-transient-file-name=$matches[1]\";s:22:\"^wc-api/v([1-3]{1})/?$\";s:51:\"index.php?wc-api-version=$matches[1]&wc-api-route=/\";s:24:\"^wc-api/v([1-3]{1})(.*)?\";s:61:\"index.php?wc-api-version=$matches[1]&wc-api-route=$matches[2]\";s:7:\"shop/?$\";s:27:\"index.php?post_type=product\";s:37:\"shop/feed/(feed|rdf|rss|rss2|atom)/?$\";s:44:\"index.php?post_type=product&feed=$matches[1]\";s:32:\"shop/(feed|rdf|rss|rss2|atom)/?$\";s:44:\"index.php?post_type=product&feed=$matches[1]\";s:24:\"shop/page/([0-9]{1,})/?$\";s:45:\"index.php?post_type=product&paged=$matches[1]\";s:11:\"^wp-json/?$\";s:22:\"index.php?rest_route=/\";s:14:\"^wp-json/(.*)?\";s:33:\"index.php?rest_route=/$matches[1]\";s:21:\"^index.php/wp-json/?$\";s:22:\"index.php?rest_route=/\";s:24:\"^index.php/wp-json/(.*)?\";s:33:\"index.php?rest_route=/$matches[1]\";s:17:\"^wp-sitemap\\.xml$\";s:23:\"index.php?sitemap=index\";s:17:\"^wp-sitemap\\.xsl$\";s:36:\"index.php?sitemap-stylesheet=sitemap\";s:23:\"^wp-sitemap-index\\.xsl$\";s:34:\"index.php?sitemap-stylesheet=index\";s:48:\"^wp-sitemap-([a-z]+?)-([a-z\\d_-]+?)-(\\d+?)\\.xml$\";s:75:\"index.php?sitemap=$matches[1]&sitemap-subtype=$matches[2]&paged=$matches[3]\";s:34:\"^wp-sitemap-([a-z]+?)-(\\d+?)\\.xml$\";s:47:\"index.php?sitemap=$matches[1]&paged=$matches[2]\";s:15:\"^checkout-link$\";s:28:\"index.php?checkout-link=true\";s:47:\"category/(.+?)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:52:\"index.php?category_name=$matches[1]&feed=$matches[2]\";s:42:\"category/(.+?)/(feed|rdf|rss|rss2|atom)/?$\";s:52:\"index.php?category_name=$matches[1]&feed=$matches[2]\";s:23:\"category/(.+?)/embed/?$\";s:46:\"index.php?category_name=$matches[1]&embed=true\";s:35:\"category/(.+?)/page/?([0-9]{1,})/?$\";s:53:\"index.php?category_name=$matches[1]&paged=$matches[2]\";s:43:\"category/(.+?)/wc/file/transient(/(.*))?/?$\";s:65:\"index.php?category_name=$matches[1]&wc/file/transient=$matches[3]\";s:32:\"category/(.+?)/wc-api(/(.*))?/?$\";s:54:\"index.php?category_name=$matches[1]&wc-api=$matches[3]\";s:17:\"category/(.+?)/?$\";s:35:\"index.php?category_name=$matches[1]\";s:44:\"tag/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:42:\"index.php?tag=$matches[1]&feed=$matches[2]\";s:39:\"tag/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:42:\"index.php?tag=$matches[1]&feed=$matches[2]\";s:20:\"tag/([^/]+)/embed/?$\";s:36:\"index.php?tag=$matches[1]&embed=true\";s:32:\"tag/([^/]+)/page/?([0-9]{1,})/?$\";s:43:\"index.php?tag=$matches[1]&paged=$matches[2]\";s:40:\"tag/([^/]+)/wc/file/transient(/(.*))?/?$\";s:55:\"index.php?tag=$matches[1]&wc/file/transient=$matches[3]\";s:29:\"tag/([^/]+)/wc-api(/(.*))?/?$\";s:44:\"index.php?tag=$matches[1]&wc-api=$matches[3]\";s:14:\"tag/([^/]+)/?$\";s:25:\"index.php?tag=$matches[1]\";s:45:\"type/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:50:\"index.php?post_format=$matches[1]&feed=$matches[2]\";s:40:\"type/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:50:\"index.php?post_format=$matches[1]&feed=$matches[2]\";s:21:\"type/([^/]+)/embed/?$\";s:44:\"index.php?post_format=$matches[1]&embed=true\";s:33:\"type/([^/]+)/page/?([0-9]{1,})/?$\";s:51:\"index.php?post_format=$matches[1]&paged=$matches[2]\";s:15:\"type/([^/]+)/?$\";s:33:\"index.php?post_format=$matches[1]\";s:47:\"device/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:48:\"index.php?cl_device=$matches[1]&feed=$matches[2]\";s:42:\"device/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:48:\"index.php?cl_device=$matches[1]&feed=$matches[2]\";s:23:\"device/([^/]+)/embed/?$\";s:42:\"index.php?cl_device=$matches[1]&embed=true\";s:35:\"device/([^/]+)/page/?([0-9]{1,})/?$\";s:49:\"index.php?cl_device=$matches[1]&paged=$matches[2]\";s:17:\"device/([^/]+)/?$\";s:31:\"index.php?cl_device=$matches[1]\";s:44:\"brand/(.+?)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:52:\"index.php?product_brand=$matches[1]&feed=$matches[2]\";s:39:\"brand/(.+?)/(feed|rdf|rss|rss2|atom)/?$\";s:52:\"index.php?product_brand=$matches[1]&feed=$matches[2]\";s:20:\"brand/(.+?)/embed/?$\";s:46:\"index.php?product_brand=$matches[1]&embed=true\";s:32:\"brand/(.+?)/page/?([0-9]{1,})/?$\";s:53:\"index.php?product_brand=$matches[1]&paged=$matches[2]\";s:14:\"brand/(.+?)/?$\";s:35:\"index.php?product_brand=$matches[1]\";s:55:\"product-category/(.+?)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:50:\"index.php?product_cat=$matches[1]&feed=$matches[2]\";s:50:\"product-category/(.+?)/(feed|rdf|rss|rss2|atom)/?$\";s:50:\"index.php?product_cat=$matches[1]&feed=$matches[2]\";s:31:\"product-category/(.+?)/embed/?$\";s:44:\"index.php?product_cat=$matches[1]&embed=true\";s:43:\"product-category/(.+?)/page/?([0-9]{1,})/?$\";s:51:\"index.php?product_cat=$matches[1]&paged=$matches[2]\";s:25:\"product-category/(.+?)/?$\";s:33:\"index.php?product_cat=$matches[1]\";s:52:\"product-tag/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:50:\"index.php?product_tag=$matches[1]&feed=$matches[2]\";s:47:\"product-tag/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:50:\"index.php?product_tag=$matches[1]&feed=$matches[2]\";s:28:\"product-tag/([^/]+)/embed/?$\";s:44:\"index.php?product_tag=$matches[1]&embed=true\";s:40:\"product-tag/([^/]+)/page/?([0-9]{1,})/?$\";s:51:\"index.php?product_tag=$matches[1]&paged=$matches[2]\";s:22:\"product-tag/([^/]+)/?$\";s:33:\"index.php?product_tag=$matches[1]\";s:35:\"product/[^/]+/attachment/([^/]+)/?$\";s:32:\"index.php?attachment=$matches[1]\";s:45:\"product/[^/]+/attachment/([^/]+)/trackback/?$\";s:37:\"index.php?attachment=$matches[1]&tb=1\";s:65:\"product/[^/]+/attachment/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:60:\"product/[^/]+/attachment/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:60:\"product/[^/]+/attachment/([^/]+)/comment-page-([0-9]{1,})/?$\";s:50:\"index.php?attachment=$matches[1]&cpage=$matches[2]\";s:41:\"product/[^/]+/attachment/([^/]+)/embed/?$\";s:43:\"index.php?attachment=$matches[1]&embed=true\";s:24:\"product/([^/]+)/embed/?$\";s:40:\"index.php?product=$matches[1]&embed=true\";s:28:\"product/([^/]+)/trackback/?$\";s:34:\"index.php?product=$matches[1]&tb=1\";s:48:\"product/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:46:\"index.php?product=$matches[1]&feed=$matches[2]\";s:43:\"product/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:46:\"index.php?product=$matches[1]&feed=$matches[2]\";s:36:\"product/([^/]+)/page/?([0-9]{1,})/?$\";s:47:\"index.php?product=$matches[1]&paged=$matches[2]\";s:43:\"product/([^/]+)/comment-page-([0-9]{1,})/?$\";s:47:\"index.php?product=$matches[1]&cpage=$matches[2]\";s:44:\"product/([^/]+)/wc/file/transient(/(.*))?/?$\";s:59:\"index.php?product=$matches[1]&wc/file/transient=$matches[3]\";s:33:\"product/([^/]+)/wc-api(/(.*))?/?$\";s:48:\"index.php?product=$matches[1]&wc-api=$matches[3]\";s:50:\"product/[^/]+/([^/]+)/wc/file/transient(/(.*))?/?$\";s:62:\"index.php?attachment=$matches[1]&wc/file/transient=$matches[3]\";s:61:\"product/[^/]+/attachment/([^/]+)/wc/file/transient(/(.*))?/?$\";s:62:\"index.php?attachment=$matches[1]&wc/file/transient=$matches[3]\";s:39:\"product/[^/]+/([^/]+)/wc-api(/(.*))?/?$\";s:51:\"index.php?attachment=$matches[1]&wc-api=$matches[3]\";s:50:\"product/[^/]+/attachment/([^/]+)/wc-api(/(.*))?/?$\";s:51:\"index.php?attachment=$matches[1]&wc-api=$matches[3]\";s:32:\"product/([^/]+)(?:/([0-9]+))?/?$\";s:46:\"index.php?product=$matches[1]&page=$matches[2]\";s:24:\"product/[^/]+/([^/]+)/?$\";s:32:\"index.php?attachment=$matches[1]\";s:34:\"product/[^/]+/([^/]+)/trackback/?$\";s:37:\"index.php?attachment=$matches[1]&tb=1\";s:54:\"product/[^/]+/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:49:\"product/[^/]+/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:49:\"product/[^/]+/([^/]+)/comment-page-([0-9]{1,})/?$\";s:50:\"index.php?attachment=$matches[1]&cpage=$matches[2]\";s:30:\"product/[^/]+/([^/]+)/embed/?$\";s:43:\"index.php?attachment=$matches[1]&embed=true\";s:38:\"cl_booking/[^/]+/attachment/([^/]+)/?$\";s:32:\"index.php?attachment=$matches[1]\";s:48:\"cl_booking/[^/]+/attachment/([^/]+)/trackback/?$\";s:37:\"index.php?attachment=$matches[1]&tb=1\";s:68:\"cl_booking/[^/]+/attachment/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:63:\"cl_booking/[^/]+/attachment/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:63:\"cl_booking/[^/]+/attachment/([^/]+)/comment-page-([0-9]{1,})/?$\";s:50:\"index.php?attachment=$matches[1]&cpage=$matches[2]\";s:44:\"cl_booking/[^/]+/attachment/([^/]+)/embed/?$\";s:43:\"index.php?attachment=$matches[1]&embed=true\";s:27:\"cl_booking/([^/]+)/embed/?$\";s:43:\"index.php?cl_booking=$matches[1]&embed=true\";s:31:\"cl_booking/([^/]+)/trackback/?$\";s:37:\"index.php?cl_booking=$matches[1]&tb=1\";s:39:\"cl_booking/([^/]+)/page/?([0-9]{1,})/?$\";s:50:\"index.php?cl_booking=$matches[1]&paged=$matches[2]\";s:46:\"cl_booking/([^/]+)/comment-page-([0-9]{1,})/?$\";s:50:\"index.php?cl_booking=$matches[1]&cpage=$matches[2]\";s:47:\"cl_booking/([^/]+)/wc/file/transient(/(.*))?/?$\";s:62:\"index.php?cl_booking=$matches[1]&wc/file/transient=$matches[3]\";s:36:\"cl_booking/([^/]+)/wc-api(/(.*))?/?$\";s:51:\"index.php?cl_booking=$matches[1]&wc-api=$matches[3]\";s:53:\"cl_booking/[^/]+/([^/]+)/wc/file/transient(/(.*))?/?$\";s:62:\"index.php?attachment=$matches[1]&wc/file/transient=$matches[3]\";s:64:\"cl_booking/[^/]+/attachment/([^/]+)/wc/file/transient(/(.*))?/?$\";s:62:\"index.php?attachment=$matches[1]&wc/file/transient=$matches[3]\";s:42:\"cl_booking/[^/]+/([^/]+)/wc-api(/(.*))?/?$\";s:51:\"index.php?attachment=$matches[1]&wc-api=$matches[3]\";s:53:\"cl_booking/[^/]+/attachment/([^/]+)/wc-api(/(.*))?/?$\";s:51:\"index.php?attachment=$matches[1]&wc-api=$matches[3]\";s:35:\"cl_booking/([^/]+)(?:/([0-9]+))?/?$\";s:49:\"index.php?cl_booking=$matches[1]&page=$matches[2]\";s:27:\"cl_booking/[^/]+/([^/]+)/?$\";s:32:\"index.php?attachment=$matches[1]\";s:37:\"cl_booking/[^/]+/([^/]+)/trackback/?$\";s:37:\"index.php?attachment=$matches[1]&tb=1\";s:57:\"cl_booking/[^/]+/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:52:\"cl_booking/[^/]+/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:52:\"cl_booking/[^/]+/([^/]+)/comment-page-([0-9]{1,})/?$\";s:50:\"index.php?attachment=$matches[1]&cpage=$matches[2]\";s:33:\"cl_booking/[^/]+/([^/]+)/embed/?$\";s:43:\"index.php?attachment=$matches[1]&embed=true\";s:41:\"cl_subscriber/[^/]+/attachment/([^/]+)/?$\";s:32:\"index.php?attachment=$matches[1]\";s:51:\"cl_subscriber/[^/]+/attachment/([^/]+)/trackback/?$\";s:37:\"index.php?attachment=$matches[1]&tb=1\";s:71:\"cl_subscriber/[^/]+/attachment/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:66:\"cl_subscriber/[^/]+/attachment/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:66:\"cl_subscriber/[^/]+/attachment/([^/]+)/comment-page-([0-9]{1,})/?$\";s:50:\"index.php?attachment=$matches[1]&cpage=$matches[2]\";s:47:\"cl_subscriber/[^/]+/attachment/([^/]+)/embed/?$\";s:43:\"index.php?attachment=$matches[1]&embed=true\";s:30:\"cl_subscriber/([^/]+)/embed/?$\";s:46:\"index.php?cl_subscriber=$matches[1]&embed=true\";s:34:\"cl_subscriber/([^/]+)/trackback/?$\";s:40:\"index.php?cl_subscriber=$matches[1]&tb=1\";s:42:\"cl_subscriber/([^/]+)/page/?([0-9]{1,})/?$\";s:53:\"index.php?cl_subscriber=$matches[1]&paged=$matches[2]\";s:49:\"cl_subscriber/([^/]+)/comment-page-([0-9]{1,})/?$\";s:53:\"index.php?cl_subscriber=$matches[1]&cpage=$matches[2]\";s:50:\"cl_subscriber/([^/]+)/wc/file/transient(/(.*))?/?$\";s:65:\"index.php?cl_subscriber=$matches[1]&wc/file/transient=$matches[3]\";s:39:\"cl_subscriber/([^/]+)/wc-api(/(.*))?/?$\";s:54:\"index.php?cl_subscriber=$matches[1]&wc-api=$matches[3]\";s:56:\"cl_subscriber/[^/]+/([^/]+)/wc/file/transient(/(.*))?/?$\";s:62:\"index.php?attachment=$matches[1]&wc/file/transient=$matches[3]\";s:67:\"cl_subscriber/[^/]+/attachment/([^/]+)/wc/file/transient(/(.*))?/?$\";s:62:\"index.php?attachment=$matches[1]&wc/file/transient=$matches[3]\";s:45:\"cl_subscriber/[^/]+/([^/]+)/wc-api(/(.*))?/?$\";s:51:\"index.php?attachment=$matches[1]&wc-api=$matches[3]\";s:56:\"cl_subscriber/[^/]+/attachment/([^/]+)/wc-api(/(.*))?/?$\";s:51:\"index.php?attachment=$matches[1]&wc-api=$matches[3]\";s:38:\"cl_subscriber/([^/]+)(?:/([0-9]+))?/?$\";s:52:\"index.php?cl_subscriber=$matches[1]&page=$matches[2]\";s:30:\"cl_subscriber/[^/]+/([^/]+)/?$\";s:32:\"index.php?attachment=$matches[1]\";s:40:\"cl_subscriber/[^/]+/([^/]+)/trackback/?$\";s:37:\"index.php?attachment=$matches[1]&tb=1\";s:60:\"cl_subscriber/[^/]+/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:55:\"cl_subscriber/[^/]+/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:55:\"cl_subscriber/[^/]+/([^/]+)/comment-page-([0-9]{1,})/?$\";s:50:\"index.php?attachment=$matches[1]&cpage=$matches[2]\";s:36:\"cl_subscriber/[^/]+/([^/]+)/embed/?$\";s:43:\"index.php?attachment=$matches[1]&embed=true\";s:48:\".*wp-(atom|rdf|rss|rss2|feed|commentsrss2)\\.php$\";s:18:\"index.php?feed=old\";s:20:\".*wp-app\\.php(/.*)?$\";s:19:\"index.php?error=403\";s:18:\".*wp-register.php$\";s:23:\"index.php?register=true\";s:32:\"feed/(feed|rdf|rss|rss2|atom)/?$\";s:27:\"index.php?&feed=$matches[1]\";s:27:\"(feed|rdf|rss|rss2|atom)/?$\";s:27:\"index.php?&feed=$matches[1]\";s:8:\"embed/?$\";s:21:\"index.php?&embed=true\";s:20:\"page/?([0-9]{1,})/?$\";s:28:\"index.php?&paged=$matches[1]\";s:27:\"comment-page-([0-9]{1,})/?$\";s:39:\"index.php?&page_id=33&cpage=$matches[1]\";s:28:\"wc/file/transient(/(.*))?/?$\";s:40:\"index.php?&wc/file/transient=$matches[2]\";s:17:\"wc-api(/(.*))?/?$\";s:29:\"index.php?&wc-api=$matches[2]\";s:41:\"comments/feed/(feed|rdf|rss|rss2|atom)/?$\";s:42:\"index.php?&feed=$matches[1]&withcomments=1\";s:36:\"comments/(feed|rdf|rss|rss2|atom)/?$\";s:42:\"index.php?&feed=$matches[1]&withcomments=1\";s:17:\"comments/embed/?$\";s:21:\"index.php?&embed=true\";s:37:\"comments/wc/file/transient(/(.*))?/?$\";s:40:\"index.php?&wc/file/transient=$matches[2]\";s:26:\"comments/wc-api(/(.*))?/?$\";s:29:\"index.php?&wc-api=$matches[2]\";s:44:\"search/(.+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:40:\"index.php?s=$matches[1]&feed=$matches[2]\";s:39:\"search/(.+)/(feed|rdf|rss|rss2|atom)/?$\";s:40:\"index.php?s=$matches[1]&feed=$matches[2]\";s:20:\"search/(.+)/embed/?$\";s:34:\"index.php?s=$matches[1]&embed=true\";s:32:\"search/(.+)/page/?([0-9]{1,})/?$\";s:41:\"index.php?s=$matches[1]&paged=$matches[2]\";s:40:\"search/(.+)/wc/file/transient(/(.*))?/?$\";s:53:\"index.php?s=$matches[1]&wc/file/transient=$matches[3]\";s:29:\"search/(.+)/wc-api(/(.*))?/?$\";s:42:\"index.php?s=$matches[1]&wc-api=$matches[3]\";s:14:\"search/(.+)/?$\";s:23:\"index.php?s=$matches[1]\";s:47:\"author/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:50:\"index.php?author_name=$matches[1]&feed=$matches[2]\";s:42:\"author/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:50:\"index.php?author_name=$matches[1]&feed=$matches[2]\";s:23:\"author/([^/]+)/embed/?$\";s:44:\"index.php?author_name=$matches[1]&embed=true\";s:35:\"author/([^/]+)/page/?([0-9]{1,})/?$\";s:51:\"index.php?author_name=$matches[1]&paged=$matches[2]\";s:43:\"author/([^/]+)/wc/file/transient(/(.*))?/?$\";s:63:\"index.php?author_name=$matches[1]&wc/file/transient=$matches[3]\";s:32:\"author/([^/]+)/wc-api(/(.*))?/?$\";s:52:\"index.php?author_name=$matches[1]&wc-api=$matches[3]\";s:17:\"author/([^/]+)/?$\";s:33:\"index.php?author_name=$matches[1]\";s:69:\"([0-9]{4})/([0-9]{1,2})/([0-9]{1,2})/feed/(feed|rdf|rss|rss2|atom)/?$\";s:80:\"index.php?year=$matches[1]&monthnum=$matches[2]&day=$matches[3]&feed=$matches[4]\";s:64:\"([0-9]{4})/([0-9]{1,2})/([0-9]{1,2})/(feed|rdf|rss|rss2|atom)/?$\";s:80:\"index.php?year=$matches[1]&monthnum=$matches[2]&day=$matches[3]&feed=$matches[4]\";s:45:\"([0-9]{4})/([0-9]{1,2})/([0-9]{1,2})/embed/?$\";s:74:\"index.php?year=$matches[1]&monthnum=$matches[2]&day=$matches[3]&embed=true\";s:57:\"([0-9]{4})/([0-9]{1,2})/([0-9]{1,2})/page/?([0-9]{1,})/?$\";s:81:\"index.php?year=$matches[1]&monthnum=$matches[2]&day=$matches[3]&paged=$matches[4]\";s:65:\"([0-9]{4})/([0-9]{1,2})/([0-9]{1,2})/wc/file/transient(/(.*))?/?$\";s:93:\"index.php?year=$matches[1]&monthnum=$matches[2]&day=$matches[3]&wc/file/transient=$matches[5]\";s:54:\"([0-9]{4})/([0-9]{1,2})/([0-9]{1,2})/wc-api(/(.*))?/?$\";s:82:\"index.php?year=$matches[1]&monthnum=$matches[2]&day=$matches[3]&wc-api=$matches[5]\";s:39:\"([0-9]{4})/([0-9]{1,2})/([0-9]{1,2})/?$\";s:63:\"index.php?year=$matches[1]&monthnum=$matches[2]&day=$matches[3]\";s:56:\"([0-9]{4})/([0-9]{1,2})/feed/(feed|rdf|rss|rss2|atom)/?$\";s:64:\"index.php?year=$matches[1]&monthnum=$matches[2]&feed=$matches[3]\";s:51:\"([0-9]{4})/([0-9]{1,2})/(feed|rdf|rss|rss2|atom)/?$\";s:64:\"index.php?year=$matches[1]&monthnum=$matches[2]&feed=$matches[3]\";s:32:\"([0-9]{4})/([0-9]{1,2})/embed/?$\";s:58:\"index.php?year=$matches[1]&monthnum=$matches[2]&embed=true\";s:44:\"([0-9]{4})/([0-9]{1,2})/page/?([0-9]{1,})/?$\";s:65:\"index.php?year=$matches[1]&monthnum=$matches[2]&paged=$matches[3]\";s:52:\"([0-9]{4})/([0-9]{1,2})/wc/file/transient(/(.*))?/?$\";s:77:\"index.php?year=$matches[1]&monthnum=$matches[2]&wc/file/transient=$matches[4]\";s:41:\"([0-9]{4})/([0-9]{1,2})/wc-api(/(.*))?/?$\";s:66:\"index.php?year=$matches[1]&monthnum=$matches[2]&wc-api=$matches[4]\";s:26:\"([0-9]{4})/([0-9]{1,2})/?$\";s:47:\"index.php?year=$matches[1]&monthnum=$matches[2]\";s:43:\"([0-9]{4})/feed/(feed|rdf|rss|rss2|atom)/?$\";s:43:\"index.php?year=$matches[1]&feed=$matches[2]\";s:38:\"([0-9]{4})/(feed|rdf|rss|rss2|atom)/?$\";s:43:\"index.php?year=$matches[1]&feed=$matches[2]\";s:19:\"([0-9]{4})/embed/?$\";s:37:\"index.php?year=$matches[1]&embed=true\";s:31:\"([0-9]{4})/page/?([0-9]{1,})/?$\";s:44:\"index.php?year=$matches[1]&paged=$matches[2]\";s:39:\"([0-9]{4})/wc/file/transient(/(.*))?/?$\";s:56:\"index.php?year=$matches[1]&wc/file/transient=$matches[3]\";s:28:\"([0-9]{4})/wc-api(/(.*))?/?$\";s:45:\"index.php?year=$matches[1]&wc-api=$matches[3]\";s:13:\"([0-9]{4})/?$\";s:26:\"index.php?year=$matches[1]\";s:27:\".?.+?/attachment/([^/]+)/?$\";s:32:\"index.php?attachment=$matches[1]\";s:37:\".?.+?/attachment/([^/]+)/trackback/?$\";s:37:\"index.php?attachment=$matches[1]&tb=1\";s:57:\".?.+?/attachment/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:52:\".?.+?/attachment/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:52:\".?.+?/attachment/([^/]+)/comment-page-([0-9]{1,})/?$\";s:50:\"index.php?attachment=$matches[1]&cpage=$matches[2]\";s:33:\".?.+?/attachment/([^/]+)/embed/?$\";s:43:\"index.php?attachment=$matches[1]&embed=true\";s:16:\"(.?.+?)/embed/?$\";s:41:\"index.php?pagename=$matches[1]&embed=true\";s:20:\"(.?.+?)/trackback/?$\";s:35:\"index.php?pagename=$matches[1]&tb=1\";s:40:\"(.?.+?)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:47:\"index.php?pagename=$matches[1]&feed=$matches[2]\";s:35:\"(.?.+?)/(feed|rdf|rss|rss2|atom)/?$\";s:47:\"index.php?pagename=$matches[1]&feed=$matches[2]\";s:28:\"(.?.+?)/page/?([0-9]{1,})/?$\";s:48:\"index.php?pagename=$matches[1]&paged=$matches[2]\";s:35:\"(.?.+?)/comment-page-([0-9]{1,})/?$\";s:48:\"index.php?pagename=$matches[1]&cpage=$matches[2]\";s:36:\"(.?.+?)/wc/file/transient(/(.*))?/?$\";s:60:\"index.php?pagename=$matches[1]&wc/file/transient=$matches[3]\";s:25:\"(.?.+?)/wc-api(/(.*))?/?$\";s:49:\"index.php?pagename=$matches[1]&wc-api=$matches[3]\";s:28:\"(.?.+?)/order-pay(/(.*))?/?$\";s:52:\"index.php?pagename=$matches[1]&order-pay=$matches[3]\";s:33:\"(.?.+?)/order-received(/(.*))?/?$\";s:57:\"index.php?pagename=$matches[1]&order-received=$matches[3]\";s:25:\"(.?.+?)/orders(/(.*))?/?$\";s:49:\"index.php?pagename=$matches[1]&orders=$matches[3]\";s:29:\"(.?.+?)/view-order(/(.*))?/?$\";s:53:\"index.php?pagename=$matches[1]&view-order=$matches[3]\";s:28:\"(.?.+?)/downloads(/(.*))?/?$\";s:52:\"index.php?pagename=$matches[1]&downloads=$matches[3]\";s:31:\"(.?.+?)/edit-account(/(.*))?/?$\";s:55:\"index.php?pagename=$matches[1]&edit-account=$matches[3]\";s:31:\"(.?.+?)/edit-address(/(.*))?/?$\";s:55:\"index.php?pagename=$matches[1]&edit-address=$matches[3]\";s:34:\"(.?.+?)/payment-methods(/(.*))?/?$\";s:58:\"index.php?pagename=$matches[1]&payment-methods=$matches[3]\";s:32:\"(.?.+?)/lost-password(/(.*))?/?$\";s:56:\"index.php?pagename=$matches[1]&lost-password=$matches[3]\";s:34:\"(.?.+?)/customer-logout(/(.*))?/?$\";s:58:\"index.php?pagename=$matches[1]&customer-logout=$matches[3]\";s:37:\"(.?.+?)/add-payment-method(/(.*))?/?$\";s:61:\"index.php?pagename=$matches[1]&add-payment-method=$matches[3]\";s:40:\"(.?.+?)/delete-payment-method(/(.*))?/?$\";s:64:\"index.php?pagename=$matches[1]&delete-payment-method=$matches[3]\";s:45:\"(.?.+?)/set-default-payment-method(/(.*))?/?$\";s:69:\"index.php?pagename=$matches[1]&set-default-payment-method=$matches[3]\";s:42:\".?.+?/([^/]+)/wc/file/transient(/(.*))?/?$\";s:62:\"index.php?attachment=$matches[1]&wc/file/transient=$matches[3]\";s:53:\".?.+?/attachment/([^/]+)/wc/file/transient(/(.*))?/?$\";s:62:\"index.php?attachment=$matches[1]&wc/file/transient=$matches[3]\";s:31:\".?.+?/([^/]+)/wc-api(/(.*))?/?$\";s:51:\"index.php?attachment=$matches[1]&wc-api=$matches[3]\";s:42:\".?.+?/attachment/([^/]+)/wc-api(/(.*))?/?$\";s:51:\"index.php?attachment=$matches[1]&wc-api=$matches[3]\";s:24:\"(.?.+?)(?:/([0-9]+))?/?$\";s:47:\"index.php?pagename=$matches[1]&page=$matches[2]\";s:27:\"[^/]+/attachment/([^/]+)/?$\";s:32:\"index.php?attachment=$matches[1]\";s:37:\"[^/]+/attachment/([^/]+)/trackback/?$\";s:37:\"index.php?attachment=$matches[1]&tb=1\";s:57:\"[^/]+/attachment/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:52:\"[^/]+/attachment/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:52:\"[^/]+/attachment/([^/]+)/comment-page-([0-9]{1,})/?$\";s:50:\"index.php?attachment=$matches[1]&cpage=$matches[2]\";s:33:\"[^/]+/attachment/([^/]+)/embed/?$\";s:43:\"index.php?attachment=$matches[1]&embed=true\";s:16:\"([^/]+)/embed/?$\";s:37:\"index.php?name=$matches[1]&embed=true\";s:20:\"([^/]+)/trackback/?$\";s:31:\"index.php?name=$matches[1]&tb=1\";s:40:\"([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:43:\"index.php?name=$matches[1]&feed=$matches[2]\";s:35:\"([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:43:\"index.php?name=$matches[1]&feed=$matches[2]\";s:28:\"([^/]+)/page/?([0-9]{1,})/?$\";s:44:\"index.php?name=$matches[1]&paged=$matches[2]\";s:35:\"([^/]+)/comment-page-([0-9]{1,})/?$\";s:44:\"index.php?name=$matches[1]&cpage=$matches[2]\";s:36:\"([^/]+)/wc/file/transient(/(.*))?/?$\";s:56:\"index.php?name=$matches[1]&wc/file/transient=$matches[3]\";s:25:\"([^/]+)/wc-api(/(.*))?/?$\";s:45:\"index.php?name=$matches[1]&wc-api=$matches[3]\";s:42:\"[^/]+/([^/]+)/wc/file/transient(/(.*))?/?$\";s:62:\"index.php?attachment=$matches[1]&wc/file/transient=$matches[3]\";s:53:\"[^/]+/attachment/([^/]+)/wc/file/transient(/(.*))?/?$\";s:62:\"index.php?attachment=$matches[1]&wc/file/transient=$matches[3]\";s:31:\"[^/]+/([^/]+)/wc-api(/(.*))?/?$\";s:51:\"index.php?attachment=$matches[1]&wc-api=$matches[3]\";s:42:\"[^/]+/attachment/([^/]+)/wc-api(/(.*))?/?$\";s:51:\"index.php?attachment=$matches[1]&wc-api=$matches[3]\";s:24:\"([^/]+)(?:/([0-9]+))?/?$\";s:43:\"index.php?name=$matches[1]&page=$matches[2]\";s:16:\"[^/]+/([^/]+)/?$\";s:32:\"index.php?attachment=$matches[1]\";s:26:\"[^/]+/([^/]+)/trackback/?$\";s:37:\"index.php?attachment=$matches[1]&tb=1\";s:46:\"[^/]+/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:41:\"[^/]+/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:41:\"[^/]+/([^/]+)/comment-page-([0-9]{1,})/?$\";s:50:\"index.php?attachment=$matches[1]&cpage=$matches[2]\";s:22:\"[^/]+/([^/]+)/embed/?$\";s:43:\"index.php?attachment=$matches[1]&embed=true\";}','auto'),(312,'woocommerce_inbox_variant_assignment','1','auto'),(313,'woocommerce_remote_variant_assignment','98','auto'),(459,'_transient_wc_attribute_taxonomies','a:0:{}','on'),(497,'_site_transient_timeout_wp_theme_files_patterns-3d0abfe2d71a6bf3e4ec193df0f13600','1794756902','off'),(498,'_site_transient_wp_theme_files_patterns-3d0abfe2d71a6bf3e4ec193df0f13600','a:2:{s:7:\"version\";s:5:\"1.0.0\";s:8:\"patterns\";a:0:{}}','off'),(462,'_site_transient_timeout_woocommerce_blocks_patterns','1797343000','off'),(463,'_site_transient_woocommerce_blocks_patterns','a:2:{s:7:\"version\";s:6:\"11.3.0\";s:8:\"patterns\";a:21:{i:0;a:10:{s:5:\"title\";s:23:\"Coming Soon Entire Site\";s:4:\"slug\";s:35:\"woocommerce/coming-soon-entire-site\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:0:\"\";s:8:\"inserter\";s:5:\"false\";s:13:\"templateTypes\";s:0:\"\";s:6:\"source\";s:27:\"coming-soon-entire-site.php\";}i:1;a:10:{s:5:\"title\";s:22:\"Coming Soon Store Only\";s:4:\"slug\";s:34:\"woocommerce/coming-soon-store-only\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:0:\"\";s:8:\"inserter\";s:5:\"false\";s:13:\"templateTypes\";s:0:\"\";s:6:\"source\";s:26:\"coming-soon-store-only.php\";}i:2;a:10:{s:5:\"title\";s:11:\"Coming Soon\";s:4:\"slug\";s:23:\"woocommerce/coming-soon\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:0:\"\";s:8:\"inserter\";s:5:\"false\";s:13:\"templateTypes\";s:0:\"\";s:6:\"source\";s:15:\"coming-soon.php\";}i:3;a:10:{s:5:\"title\";s:12:\"Large Footer\";s:4:\"slug\";s:31:\"woocommerce-blocks/footer-large\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:25:\"core/template-part/footer\";s:8:\"inserter\";s:0:\"\";s:13:\"templateTypes\";s:0:\"\";s:6:\"source\";s:16:\"footer-large.php\";}i:4;a:10:{s:5:\"title\";s:23:\"Footer with Simple Menu\";s:4:\"slug\";s:37:\"woocommerce-blocks/footer-simple-menu\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:25:\"core/template-part/footer\";s:8:\"inserter\";s:0:\"\";s:13:\"templateTypes\";s:0:\"\";s:6:\"source\";s:22:\"footer-simple-menu.php\";}i:5;a:10:{s:5:\"title\";s:19:\"Footer with 3 Menus\";s:4:\"slug\";s:38:\"woocommerce-blocks/footer-with-3-menus\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:25:\"core/template-part/footer\";s:8:\"inserter\";s:0:\"\";s:13:\"templateTypes\";s:0:\"\";s:6:\"source\";s:23:\"footer-with-3-menus.php\";}i:6;a:10:{s:5:\"title\";s:20:\"Centered Header Menu\";s:4:\"slug\";s:39:\"woocommerce-blocks/header-centered-menu\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:25:\"core/template-part/header\";s:8:\"inserter\";s:0:\"\";s:13:\"templateTypes\";s:0:\"\";s:6:\"source\";s:27:\"header-centered-pattern.php\";}i:7;a:10:{s:5:\"title\";s:23:\"Distraction Free Header\";s:4:\"slug\";s:42:\"woocommerce-blocks/header-distraction-free\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:25:\"core/template-part/header\";s:8:\"inserter\";s:0:\"\";s:13:\"templateTypes\";s:0:\"\";s:6:\"source\";s:27:\"header-distraction-free.php\";}i:8;a:10:{s:5:\"title\";s:16:\"Essential Header\";s:4:\"slug\";s:35:\"woocommerce-blocks/header-essential\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:25:\"core/template-part/header\";s:8:\"inserter\";s:0:\"\";s:13:\"templateTypes\";s:0:\"\";s:6:\"source\";s:20:\"header-essential.php\";}i:9;a:10:{s:5:\"title\";s:12:\"Large Header\";s:4:\"slug\";s:31:\"woocommerce-blocks/header-large\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:25:\"core/template-part/header\";s:8:\"inserter\";s:0:\"\";s:13:\"templateTypes\";s:0:\"\";s:6:\"source\";s:16:\"header-large.php\";}i:10;a:10:{s:5:\"title\";s:14:\"Minimal Header\";s:4:\"slug\";s:33:\"woocommerce-blocks/header-minimal\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:25:\"core/template-part/header\";s:8:\"inserter\";s:0:\"\";s:13:\"templateTypes\";s:0:\"\";s:6:\"source\";s:18:\"header-minimal.php\";}i:11;a:10:{s:5:\"title\";s:33:\"No Products Found - Clear Filters\";s:4:\"slug\";s:43:\"woocommerce/no-products-found-clear-filters\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:0:\"\";s:8:\"inserter\";s:2:\"no\";s:13:\"templateTypes\";s:0:\"\";s:6:\"source\";s:29:\"no-products-found-filters.php\";}i:12;a:10:{s:5:\"title\";s:17:\"No Products Found\";s:4:\"slug\";s:29:\"woocommerce/no-products-found\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:0:\"\";s:8:\"inserter\";s:2:\"no\";s:13:\"templateTypes\";s:0:\"\";s:6:\"source\";s:21:\"no-products-found.php\";}i:13;a:10:{s:5:\"title\";s:19:\"Default Coming Soon\";s:4:\"slug\";s:36:\"woocommerce/page-coming-soon-default\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:0:\"\";s:8:\"inserter\";s:5:\"false\";s:13:\"templateTypes\";s:11:\"coming-soon\";s:6:\"source\";s:28:\"page-coming-soon-default.php\";}i:14;a:10:{s:5:\"title\";s:25:\"Coming Soon Image Gallery\";s:4:\"slug\";s:42:\"woocommerce/page-coming-soon-image-gallery\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:0:\"\";s:8:\"inserter\";s:5:\"false\";s:13:\"templateTypes\";s:11:\"coming-soon\";s:6:\"source\";s:34:\"page-coming-soon-image-gallery.php\";}i:15;a:10:{s:5:\"title\";s:30:\"Coming Soon Minimal Left Image\";s:4:\"slug\";s:47:\"woocommerce/page-coming-soon-minimal-left-image\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:0:\"\";s:8:\"inserter\";s:5:\"false\";s:13:\"templateTypes\";s:11:\"coming-soon\";s:6:\"source\";s:39:\"page-coming-soon-minimal-left-image.php\";}i:16;a:10:{s:5:\"title\";s:24:\"Coming Soon Modern Black\";s:4:\"slug\";s:41:\"woocommerce/page-coming-soon-modern-black\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:0:\"\";s:8:\"inserter\";s:5:\"false\";s:13:\"templateTypes\";s:11:\"coming-soon\";s:6:\"source\";s:33:\"page-coming-soon-modern-black.php\";}i:17;a:10:{s:5:\"title\";s:29:\"Coming Soon Split Right Image\";s:4:\"slug\";s:46:\"woocommerce/page-coming-soon-split-right-image\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:0:\"\";s:8:\"inserter\";s:5:\"false\";s:13:\"templateTypes\";s:11:\"coming-soon\";s:6:\"source\";s:38:\"page-coming-soon-split-right-image.php\";}i:18;a:10:{s:5:\"title\";s:34:\"Coming Soon with Header and Footer\";s:4:\"slug\";s:47:\"woocommerce/page-coming-soon-with-header-footer\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:0:\"\";s:8:\"inserter\";s:5:\"false\";s:13:\"templateTypes\";s:11:\"coming-soon\";s:6:\"source\";s:39:\"page-coming-soon-with-header-footer.php\";}i:19;a:10:{s:5:\"title\";s:14:\"Product Search\";s:4:\"slug\";s:31:\"woocommerce/product-search-form\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:0:\"\";s:8:\"inserter\";s:2:\"no\";s:13:\"templateTypes\";s:0:\"\";s:6:\"source\";s:23:\"product-search-form.php\";}i:20;a:10:{s:5:\"title\";s:16:\"Related Products\";s:4:\"slug\";s:35:\"woocommerce-blocks/related-products\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:0:\"\";s:8:\"inserter\";s:5:\"false\";s:13:\"templateTypes\";s:0:\"\";s:6:\"source\";s:20:\"related-products.php\";}}}','off'),(364,'cl_device_children','a:0:{}','auto'),(367,'woocommerce_task_list_tracked_completed_tasks','a:1:{i:0;s:8:\"products\";}','auto'),(316,'current_theme','Coverlore','auto'),(317,'theme_mods_coverlore','a:3:{i:0;b:0;s:18:\"nav_menu_locations\";a:3:{s:7:\"primary\";i:28;s:11:\"footer-shop\";i:29;s:11:\"footer-help\";i:30;}s:18:\"custom_css_post_id\";i:-1;}','on'),(318,'theme_switched','','auto'),(451,'woocommerce_admin-extensions-without-subscription-last-plugins','a:0:{}','on'),(453,'woocommerce_marketplace_suggestions','a:2:{s:11:\"suggestions\";a:37:{i:0;a:1:{s:21:\"recommendations-count\";i:5;}i:1;a:4:{s:4:\"slug\";s:28:\"product-edit-meta-tab-header\";s:7:\"context\";a:1:{i:0;s:28:\"product-edit-meta-tab-header\";}s:5:\"title\";s:22:\"Recommended extensions\";s:13:\"allow-dismiss\";b:0;}i:2;a:7:{s:4:\"slug\";s:39:\"product-edit-meta-tab-footer-browse-all\";s:7:\"context\";a:1:{i:0;s:28:\"product-edit-meta-tab-footer\";}s:9:\"link-text\";s:21:\"Discover more options\";s:3:\"url\";s:64:\"https://woocommerce.com/product-category/woocommerce-extensions/\";s:7:\"iam-url\";s:55:\"admin.php?page=wc-admin&tab=extensions&path=/extensions\";s:8:\"promoted\";s:31:\"category-woocommerce-extensions\";s:13:\"allow-dismiss\";b:0;}i:3;a:4:{s:4:\"slug\";s:19:\"orders-empty-header\";s:7:\"context\";a:1:{i:0;s:24:\"orders-list-empty-header\";}s:5:\"title\";s:20:\"Tools for your store\";s:13:\"allow-dismiss\";b:0;}i:4;a:7:{s:4:\"slug\";s:30:\"orders-empty-footer-browse-all\";s:7:\"context\";a:1:{i:0;s:24:\"orders-list-empty-footer\";}s:9:\"link-text\";s:21:\"Discover more options\";s:3:\"url\";s:64:\"https://woocommerce.com/product-category/woocommerce-extensions/\";s:7:\"iam-url\";s:55:\"admin.php?page=wc-admin&tab=extensions&path=/extensions\";s:8:\"promoted\";s:31:\"category-woocommerce-extensions\";s:13:\"allow-dismiss\";b:0;}i:5;a:4:{s:4:\"slug\";s:35:\"products-empty-header-product-types\";s:7:\"context\";a:1:{i:0;s:26:\"products-list-empty-header\";}s:5:\"title\";s:23:\"Other types of products\";s:13:\"allow-dismiss\";b:0;}i:6;a:7:{s:4:\"slug\";s:32:\"products-empty-footer-browse-all\";s:7:\"context\";a:1:{i:0;s:26:\"products-list-empty-footer\";}s:9:\"link-text\";s:21:\"Discover more options\";s:3:\"url\";s:64:\"https://woocommerce.com/product-category/woocommerce-extensions/\";s:7:\"iam-url\";s:55:\"admin.php?page=wc-admin&tab=extensions&path=/extensions\";s:8:\"promoted\";s:31:\"category-woocommerce-extensions\";s:13:\"allow-dismiss\";b:0;}i:7;a:8:{s:4:\"slug\";s:48:\"products-list-empty-body-woocommerce-memberships\";s:7:\"context\";s:24:\"products-list-empty-body\";s:7:\"product\";s:23:\"woocommerce-memberships\";s:4:\"icon\";s:78:\"https://woocommerce.com/wp-content/uploads/2015/06/skyverge-wc-icon-b2vhw6.png\";s:5:\"title\";s:23:\"WooCommerce Memberships\";s:4:\"copy\";s:139:\"Power your membership association, online magazine, elearning sites, and more with access control to content/products and member discounts.\";s:11:\"button-text\";s:10:\"Learn More\";s:3:\"url\";s:57:\"https://woocommerce.com/products/woocommerce-memberships/\";}i:8;a:8:{s:4:\"slug\";s:40:\"products-list-empty-body-product-bundles\";s:7:\"context\";s:24:\"products-list-empty-body\";s:7:\"product\";s:27:\"woocommerce-product-bundles\";s:4:\"icon\";s:97:\"https://woocommerce.com/wp-content/uploads/2012/07/Product_Bundles_icon-marketplace-160x160-2.png\";s:5:\"title\";s:15:\"Product Bundles\";s:4:\"copy\";s:84:\"Offer personalized product bundles, bulk discount packages, and assembled products.\";s:11:\"button-text\";s:10:\"Learn More\";s:3:\"url\";s:49:\"https://woocommerce.com/products/product-bundles/\";}i:9;a:8:{s:4:\"slug\";s:50:\"products-list-empty-body-woocommerce-subscriptions\";s:7:\"context\";s:24:\"products-list-empty-body\";s:7:\"product\";s:25:\"woocommerce-subscriptions\";s:4:\"icon\";s:99:\"https://woocommerce.com/wp-content/uploads/2012/09/Woo_Subscriptions_icon-marketplace-160x160-2.png\";s:5:\"title\";s:25:\"WooCommerce Subscriptions\";s:4:\"copy\";s:514:\"WooCommerce Subscriptions is a WooCommerce extension that lets customers subscribe to your products or services and pay on a weekly, monthly, or annual basis. It integrates with over 25 payment gateways for automatic recurring payments and supports automatic rebilling on failed subscription payments. Subscribers can manage their own plan — upgrading, downgrading, suspending, or canceling — and update their shipping address or payment method. It\'s a paid annual extension with a 30-day money-back guarantee.\";s:11:\"button-text\";s:10:\"Learn More\";s:3:\"url\";s:59:\"https://woocommerce.com/products/woocommerce-subscriptions/\";}i:10;a:8:{s:4:\"slug\";s:45:\"products-list-empty-body-woocommerce-bookings\";s:7:\"context\";s:24:\"products-list-empty-body\";s:7:\"product\";s:20:\"woocommerce-bookings\";s:4:\"icon\";s:90:\"https://woocommerce.com/wp-content/uploads/2014/05/Bookings_icon-marketplace-160x160-1.png\";s:5:\"title\";s:20:\"WooCommerce Bookings\";s:4:\"copy\";s:497:\"WooCommerce Bookings is the official WooCommerce extension that lets store owners sell appointments, reservations, rentals, or classes with bookable time or date slots. It supports fixed time slots or flexible ranges, group and individual pricing, and resources — staff, rooms, or equipment — each with its own availability to prevent double-booking. It syncs with Google Calendar and works with any WooCommerce payment gateway. It\'s a paid annual extension with a 30-day money-back guarantee.\";s:11:\"button-text\";s:10:\"Learn More\";s:3:\"url\";s:54:\"https://woocommerce.com/products/woocommerce-bookings/\";}i:11;a:8:{s:4:\"slug\";s:43:\"products-list-empty-body-composite-products\";s:7:\"context\";s:24:\"products-list-empty-body\";s:7:\"product\";s:30:\"woocommerce-composite-products\";s:4:\"icon\";s:100:\"https://woocommerce.com/wp-content/uploads/2013/06/Composite_Products_icon-marketplace-160x160-1.png\";s:5:\"title\";s:18:\"Composite Products\";s:4:\"copy\";s:85:\"Create product kit builders and custom product configurators using existing products.\";s:11:\"button-text\";s:10:\"Learn More\";s:3:\"url\";s:52:\"https://woocommerce.com/products/composite-products/\";}i:12;a:8:{s:4:\"slug\";s:40:\"products-list-empty-body-dynamic-pricing\";s:7:\"context\";s:24:\"products-list-empty-body\";s:7:\"product\";s:27:\"woocommerce-dynamic-pricing\";s:4:\"icon\";s:94:\"https://woocommerce.com/wp-content/uploads/2012/02/woocommerce-dynamic-pricing-icon-upload.png\";s:5:\"title\";s:15:\"Dynamic Pricing\";s:4:\"copy\";s:135:\"Quantity discounts, tiered pricing, BOGO offers, wholesale and role-based pricing, and category and cart-total discounts in one engine.\";s:11:\"button-text\";s:10:\"Learn More\";s:3:\"url\";s:49:\"https://woocommerce.com/products/dynamic-pricing/\";}i:13;a:8:{s:4:\"slug\";s:40:\"products-list-empty-body-product-add-ons\";s:7:\"context\";s:24:\"products-list-empty-body\";s:7:\"product\";s:26:\"woocommerce-product-addons\";s:4:\"icon\";s:96:\"https://woocommerce.com/wp-content/uploads/2013/05/Product_Addons_icon-marketplace-160x160-2.png\";s:5:\"title\";s:15:\"Product Add-Ons\";s:4:\"copy\";s:94:\"Offer add-ons like gift wrapping, special messages or other special options for your products.\";s:11:\"button-text\";s:10:\"Learn More\";s:3:\"url\";s:49:\"https://woocommerce.com/products/product-add-ons/\";}i:14;a:8:{s:4:\"slug\";s:50:\"products-list-empty-body-wholesale-for-woocommerce\";s:7:\"context\";s:24:\"products-list-empty-body\";s:7:\"product\";s:29:\"woocommerce-wholesale-pricing\";s:4:\"icon\";s:82:\"https://woocommerce.com/wp-content/uploads/2019/09/Wholesale-For-WooCommerce-5.png\";s:5:\"title\";s:43:\"Wholesale For WooCommerce – B2B Ecommerce\";s:4:\"copy\";s:134:\"Run your B2C + B2B eCommerce store with the best AI-Powered WooCommerce B2B plugin for pricing, quotes, bulk orders, and sales agents.\";s:11:\"button-text\";s:10:\"Learn More\";s:3:\"url\";s:59:\"https://woocommerce.com/products/wholesale-for-woocommerce/\";}i:15;a:8:{s:4:\"slug\";s:54:\"products-list-empty-body-variation-swatches-and-photos\";s:7:\"context\";s:24:\"products-list-empty-body\";s:7:\"product\";s:41:\"woocommerce-variation-swatches-and-photos\";s:4:\"icon\";s:85:\"https://woocommerce.com/wp-content/uploads/2012/06/Variation_Swatches_Photos_Icon.png\";s:5:\"title\";s:29:\"Variation Swatches and Photos\";s:4:\"copy\";s:73:\"Show color and image swatches instead of dropdowns for variable products.\";s:11:\"button-text\";s:10:\"Learn More\";s:3:\"url\";s:63:\"https://woocommerce.com/products/variation-swatches-and-photos/\";}i:16;a:8:{s:4:\"slug\";s:49:\"products-list-empty-body-woocommerce-paid-courses\";s:7:\"context\";s:24:\"products-list-empty-body\";s:7:\"product\";s:16:\"woothemes-sensei\";s:4:\"icon\";s:78:\"https://woocommerce.com/wp-content/uploads/2019/01/SenseiProWooIcon-aut8wu.png\";s:5:\"title\";s:28:\"Sensei Pro (WC Paid Courses)\";s:4:\"copy\";s:143:\"Sell your online courses using Sensei LMS with WooCommerce — complete learning management with quizzes, certificates, content drip, and more.\";s:11:\"button-text\";s:10:\"Learn More\";s:3:\"url\";s:58:\"https://woocommerce.com/products/woocommerce-paid-courses/\";}i:17;a:9:{s:4:\"slug\";s:42:\"orders-list-empty-body-table-rate-shipping\";s:7:\"context\";s:22:\"orders-list-empty-body\";s:7:\"product\";s:31:\"woocommerce-table-rate-shipping\";s:4:\"icon\";s:101:\"https://woocommerce.com/wp-content/uploads/2012/07/Table_Rate_Shipping_icon-marketplace-160x160-2.png\";s:5:\"title\";s:19:\"Table Rate Shipping\";s:4:\"copy\";s:123:\"Advanced, flexible shipping. Define multiple shipping rates based on location, price, weight, shipping class or item count.\";s:11:\"button-text\";s:10:\"Learn More\";s:3:\"url\";s:53:\"https://woocommerce.com/products/table-rate-shipping/\";s:9:\"is_pinned\";b:1;}i:18;a:9:{s:4:\"slug\";s:40:\"orders-list-empty-body-shipment-tracking\";s:7:\"context\";s:22:\"orders-list-empty-body\";s:7:\"product\";s:29:\"woocommerce-shipment-tracking\";s:4:\"icon\";s:99:\"https://woocommerce.com/wp-content/uploads/2012/05/Shipment_Tracking_icon-marketplace-160x160-2.png\";s:5:\"title\";s:17:\"Shipment Tracking\";s:4:\"copy\";s:49:\"Add shipment tracking information to your orders.\";s:11:\"button-text\";s:10:\"Learn More\";s:3:\"url\";s:51:\"https://woocommerce.com/products/shipment-tracking/\";s:9:\"is_pinned\";b:1;}i:19;a:9:{s:4:\"slug\";s:56:\"orders-list-empty-body-conditional-shipping-and-payments\";s:7:\"context\";s:22:\"orders-list-empty-body\";s:7:\"product\";s:45:\"woocommerce-conditional-shipping-and-payments\";s:4:\"icon\";s:111:\"https://woocommerce.com/wp-content/uploads/2015/03/Conditional_Shipping_Payments_icon-marketplace-160x160-1.png\";s:5:\"title\";s:33:\"Conditional Shipping and Payments\";s:4:\"copy\";s:91:\"Use conditional logic to restrict the shipping and payment options available on your store.\";s:11:\"button-text\";s:10:\"Learn More\";s:3:\"url\";s:67:\"https://woocommerce.com/products/conditional-shipping-and-payments/\";s:9:\"is_pinned\";b:1;}i:20;a:9:{s:4:\"slug\";s:46:\"orders-list-empty-body-shipstation-integration\";s:7:\"context\";s:22:\"orders-list-empty-body\";s:7:\"product\";s:35:\"woocommerce-shipstation-integration\";s:4:\"icon\";s:73:\"https://woocommerce.com/wp-content/uploads/2012/08/ShipStation-Icon-1.png\";s:5:\"title\";s:11:\"ShipStation\";s:4:\"copy\";s:113:\"Ship your WooCommerce orders with confidence, save on top carriers, and automate your processes with ShipStation.\";s:11:\"button-text\";s:10:\"Learn More\";s:3:\"url\";s:57:\"https://woocommerce.com/products/shipstation-integration/\";s:9:\"is_pinned\";b:1;}i:21;a:9:{s:4:\"slug\";s:41:\"orders-list-empty-body-woocommerce-zapier\";s:7:\"context\";s:22:\"orders-list-empty-body\";s:7:\"product\";s:18:\"woocommerce-zapier\";s:4:\"icon\";s:76:\"https://woocommerce.com/wp-content/uploads/2013/09/Zapier-App-Icon-160-1.png\";s:5:\"title\";s:18:\"Zapier Integration\";s:4:\"copy\";s:153:\"WooCommerce connected to 9,000+ apps, with AI steps inside your workflows and plain-English store management through Claude or ChatGPT. No code required.\";s:11:\"button-text\";s:10:\"Learn More\";s:3:\"url\";s:52:\"https://woocommerce.com/products/woocommerce-zapier/\";s:9:\"is_pinned\";b:1;}i:22;a:9:{s:4:\"slug\";s:34:\"orders-list-empty-body-automatewoo\";s:7:\"context\";s:22:\"orders-list-empty-body\";s:7:\"product\";s:11:\"automatewoo\";s:4:\"icon\";s:70:\"https://woocommerce.com/wp-content/uploads/2019/10/woo-AutomateWoo.png\";s:5:\"title\";s:11:\"AutomateWoo\";s:4:\"copy\";s:121:\"Powerful marketing automation for WooCommerce. AutomateWoo has the tools you need to grow your store and make more money.\";s:11:\"button-text\";s:10:\"Learn More\";s:3:\"url\";s:45:\"https://woocommerce.com/products/automatewoo/\";s:9:\"is_pinned\";b:1;}i:23;a:9:{s:4:\"slug\";s:51:\"orders-list-empty-body-print-invoices-packing-lists\";s:7:\"context\";s:22:\"orders-list-empty-body\";s:7:\"product\";s:15:\"woocommerce-pip\";s:4:\"icon\";s:78:\"https://woocommerce.com/wp-content/uploads/2015/06/skyverge-wc-icon-b2vhw6.png\";s:5:\"title\";s:32:\"Print Invoices and Packing Lists\";s:4:\"copy\";s:77:\"Generate invoices, packing slips, and pick lists for your WooCommerce orders.\";s:11:\"button-text\";s:10:\"Learn More\";s:3:\"url\";s:62:\"https://woocommerce.com/products/print-invoices-packing-lists/\";s:9:\"is_pinned\";b:1;}i:24;a:9:{s:4:\"slug\";s:31:\"orders-list-empty-body-printful\";s:7:\"context\";s:22:\"orders-list-empty-body\";s:7:\"product\";s:33:\"printful-shipping-for-woocommerce\";s:4:\"icon\";s:77:\"https://woocommerce.com/wp-content/uploads/2024/07/Printful_Logo_icon_1-1.jpg\";s:5:\"title\";s:25:\"Printful: Print on Demand\";s:4:\"copy\";s:138:\"Sell premium embroidery and print products with no inventory or upfront costs. Printful handles production, packing, and shipping for you.\";s:11:\"button-text\";s:10:\"Learn More\";s:3:\"url\";s:42:\"https://woocommerce.com/products/printful/\";s:9:\"is_pinned\";b:1;}i:25;a:9:{s:4:\"slug\";s:53:\"orders-list-empty-body-envia-shipping-and-fulfillment\";s:7:\"context\";s:22:\"orders-list-empty-body\";s:7:\"product\";s:44:\"shipping-system-live-rates-fulfillment-envia\";s:4:\"icon\";s:84:\"https://woocommerce.com/wp-content/uploads/2022/09/icono-envia-color160x160.png?w=80\";s:5:\"title\";s:30:\"Envia Shipping and Fulfillment\";s:4:\"copy\";s:57:\"Streamline shipping worldwide with Envia for WooCommerce.\";s:11:\"button-text\";s:10:\"Learn More\";s:3:\"url\";s:64:\"https://woocommerce.com/products/envia-shipping-and-fulfillment/\";s:9:\"is_pinned\";b:1;}i:26;a:9:{s:4:\"slug\";s:31:\"orders-list-empty-body-picklist\";s:7:\"context\";s:22:\"orders-list-empty-body\";s:7:\"product\";s:12:\"woo-picklist\";s:4:\"icon\";s:75:\"https://woocommerce.com/wp-content/uploads/2023/11/pick-list-icon-160x.webp\";s:5:\"title\";s:9:\"Pick List\";s:4:\"copy\";s:138:\"Fast, accurate order fulfillment for WooCommerce — with batch picking, live picking, printable documents, and optional barcode scanning.\";s:11:\"button-text\";s:10:\"Learn More\";s:3:\"url\";s:42:\"https://woocommerce.com/products/picklist/\";s:9:\"is_pinned\";b:1;}i:27;a:9:{s:4:\"slug\";s:42:\"product-edit-meta-tab-body-product-add-ons\";s:7:\"context\";s:26:\"product-edit-meta-tab-body\";s:7:\"product\";s:26:\"woocommerce-product-addons\";s:4:\"icon\";s:96:\"https://woocommerce.com/wp-content/uploads/2013/05/Product_Addons_icon-marketplace-160x160-2.png\";s:5:\"title\";s:15:\"Product Add-Ons\";s:4:\"copy\";s:94:\"Offer add-ons like gift wrapping, special messages or other special options for your products.\";s:11:\"button-text\";s:10:\"Learn More\";s:3:\"url\";s:49:\"https://woocommerce.com/products/product-add-ons/\";s:9:\"is_pinned\";b:1;}i:28;a:9:{s:4:\"slug\";s:42:\"product-edit-meta-tab-body-product-bundles\";s:7:\"context\";s:26:\"product-edit-meta-tab-body\";s:7:\"product\";s:27:\"woocommerce-product-bundles\";s:4:\"icon\";s:97:\"https://woocommerce.com/wp-content/uploads/2012/07/Product_Bundles_icon-marketplace-160x160-2.png\";s:5:\"title\";s:15:\"Product Bundles\";s:4:\"copy\";s:84:\"Offer personalized product bundles, bulk discount packages, and assembled products.\";s:11:\"button-text\";s:10:\"Learn More\";s:3:\"url\";s:49:\"https://woocommerce.com/products/product-bundles/\";s:9:\"is_pinned\";b:1;}i:29;a:9:{s:4:\"slug\";s:47:\"product-edit-meta-tab-body-woocommerce-bookings\";s:7:\"context\";s:26:\"product-edit-meta-tab-body\";s:7:\"product\";s:20:\"woocommerce-bookings\";s:4:\"icon\";s:90:\"https://woocommerce.com/wp-content/uploads/2014/05/Bookings_icon-marketplace-160x160-1.png\";s:5:\"title\";s:20:\"WooCommerce Bookings\";s:4:\"copy\";s:497:\"WooCommerce Bookings is the official WooCommerce extension that lets store owners sell appointments, reservations, rentals, or classes with bookable time or date slots. It supports fixed time slots or flexible ranges, group and individual pricing, and resources — staff, rooms, or equipment — each with its own availability to prevent double-booking. It syncs with Google Calendar and works with any WooCommerce payment gateway. It\'s a paid annual extension with a 30-day money-back guarantee.\";s:11:\"button-text\";s:10:\"Learn More\";s:3:\"url\";s:54:\"https://woocommerce.com/products/woocommerce-bookings/\";s:9:\"is_pinned\";b:1;}i:30;a:9:{s:4:\"slug\";s:52:\"product-edit-meta-tab-body-woocommerce-subscriptions\";s:7:\"context\";s:26:\"product-edit-meta-tab-body\";s:7:\"product\";s:25:\"woocommerce-subscriptions\";s:4:\"icon\";s:99:\"https://woocommerce.com/wp-content/uploads/2012/09/Woo_Subscriptions_icon-marketplace-160x160-2.png\";s:5:\"title\";s:25:\"WooCommerce Subscriptions\";s:4:\"copy\";s:514:\"WooCommerce Subscriptions is a WooCommerce extension that lets customers subscribe to your products or services and pay on a weekly, monthly, or annual basis. It integrates with over 25 payment gateways for automatic recurring payments and supports automatic rebilling on failed subscription payments. Subscribers can manage their own plan — upgrading, downgrading, suspending, or canceling — and update their shipping address or payment method. It\'s a paid annual extension with a 30-day money-back guarantee.\";s:11:\"button-text\";s:10:\"Learn More\";s:3:\"url\";s:59:\"https://woocommerce.com/products/woocommerce-subscriptions/\";s:9:\"is_pinned\";b:1;}i:31;a:9:{s:4:\"slug\";s:45:\"product-edit-meta-tab-body-composite-products\";s:7:\"context\";s:26:\"product-edit-meta-tab-body\";s:7:\"product\";s:30:\"woocommerce-composite-products\";s:4:\"icon\";s:100:\"https://woocommerce.com/wp-content/uploads/2013/06/Composite_Products_icon-marketplace-160x160-1.png\";s:5:\"title\";s:18:\"Composite Products\";s:4:\"copy\";s:85:\"Create product kit builders and custom product configurators using existing products.\";s:11:\"button-text\";s:10:\"Learn More\";s:3:\"url\";s:52:\"https://woocommerce.com/products/composite-products/\";s:9:\"is_pinned\";b:1;}i:32;a:9:{s:4:\"slug\";s:50:\"product-edit-meta-tab-body-woocommerce-memberships\";s:7:\"context\";s:26:\"product-edit-meta-tab-body\";s:7:\"product\";s:23:\"woocommerce-memberships\";s:4:\"icon\";s:78:\"https://woocommerce.com/wp-content/uploads/2015/06/skyverge-wc-icon-b2vhw6.png\";s:5:\"title\";s:23:\"WooCommerce Memberships\";s:4:\"copy\";s:139:\"Power your membership association, online magazine, elearning sites, and more with access control to content/products and member discounts.\";s:11:\"button-text\";s:10:\"Learn More\";s:3:\"url\";s:57:\"https://woocommerce.com/products/woocommerce-memberships/\";s:9:\"is_pinned\";b:1;}i:33;a:9:{s:4:\"slug\";s:35:\"product-edit-meta-tab-body-printful\";s:7:\"context\";s:26:\"product-edit-meta-tab-body\";s:7:\"product\";s:33:\"printful-shipping-for-woocommerce\";s:4:\"icon\";s:77:\"https://woocommerce.com/wp-content/uploads/2024/07/Printful_Logo_icon_1-1.jpg\";s:5:\"title\";s:25:\"Printful: Print on Demand\";s:4:\"copy\";s:138:\"Sell premium embroidery and print products with no inventory or upfront costs. Printful handles production, packing, and shipping for you.\";s:11:\"button-text\";s:10:\"Learn More\";s:3:\"url\";s:42:\"https://woocommerce.com/products/printful/\";s:9:\"is_pinned\";b:1;}i:34;a:9:{s:4:\"slug\";s:37:\"product-edit-meta-tab-body-gift-cards\";s:7:\"context\";s:26:\"product-edit-meta-tab-body\";s:7:\"product\";s:22:\"woocommerce-gift-cards\";s:4:\"icon\";s:92:\"https://woocommerce.com/wp-content/uploads/2020/03/Gift_Cards_icon-marketplace-160x160-1.png\";s:5:\"title\";s:10:\"Gift Cards\";s:4:\"copy\";s:495:\"Gift Cards for WooCommerce is the official WooCommerce extension for selling prepaid, multi-purpose digital gift cards that customers redeem online. It supports Simple and Variable gift certificates, expiring codes, custom delivery dates, and multiple recipients, and lets store owners track, search, and report on issued, used, and expired codes. Unlike a coupon, it treats gift cards as prepaid balances for accurate accounting. It\'s a paid annual extension with a 30-day money-back guarantee.\";s:11:\"button-text\";s:10:\"Learn More\";s:3:\"url\";s:44:\"https://woocommerce.com/products/gift-cards/\";s:9:\"is_pinned\";b:1;}i:35;a:9:{s:4:\"slug\";s:52:\"product-edit-meta-tab-body-wholesale-for-woocommerce\";s:7:\"context\";s:26:\"product-edit-meta-tab-body\";s:7:\"product\";s:29:\"woocommerce-wholesale-pricing\";s:4:\"icon\";s:82:\"https://woocommerce.com/wp-content/uploads/2019/09/Wholesale-For-WooCommerce-5.png\";s:5:\"title\";s:41:\"Wholesale For WooCommerce - B2B Ecommerce\";s:4:\"copy\";s:134:\"Run your B2C + B2B eCommerce store with the best AI-Powered WooCommerce B2B plugin for pricing, quotes, bulk orders, and sales agents.\";s:11:\"button-text\";s:10:\"Learn More\";s:3:\"url\";s:59:\"https://woocommerce.com/products/wholesale-for-woocommerce/\";s:9:\"is_pinned\";b:1;}i:36;a:9:{s:4:\"slug\";s:69:\"product-edit-meta-tab-body-quantity-discounts-pricing-for-woocommerce\";s:7:\"context\";s:26:\"product-edit-meta-tab-body\";s:7:\"product\";s:42:\"quantity-discounts-pricing-for-woocommerce\";s:4:\"icon\";s:85:\"https://woocommerce.com/wp-content/uploads/2021/07/image_2022_08_12T13_26_36_952Z.png\";s:5:\"title\";s:28:\"Quantity Discounts & Pricing\";s:4:\"copy\";s:112:\"Enable discounts on quantity ranges or set price per quantity for specific products, categories, and user roles.\";s:11:\"button-text\";s:10:\"Learn More\";s:3:\"url\";s:76:\"https://woocommerce.com/products/quantity-discounts-pricing-for-woocommerce/\";s:9:\"is_pinned\";b:1;}}s:7:\"updated\";i:1794733015;}','off'),(455,'recently_activated','a:0:{}','off'),(456,'woocommerce_share_key','mZ10AjIzEZBcNqU1aN9s2Oi6cBjLQpRd','auto');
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
) ENGINE=MyISAM AUTO_INCREMENT=731 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_postmeta`
--

LOCK TABLES `wp_postmeta` WRITE;
/*!40000 ALTER TABLE `wp_postmeta` DISABLE KEYS */;
INSERT INTO `wp_postmeta` VALUES (1,2,'_wp_page_template','default'),(2,3,'_wp_page_template','default'),(3,6,'_wp_attached_file','woocommerce-placeholder.webp'),(4,6,'_wp_attachment_metadata','a:6:{s:5:\"width\";i:1200;s:6:\"height\";i:1200;s:4:\"file\";s:28:\"woocommerce-placeholder.webp\";s:8:\"filesize\";i:9892;s:5:\"sizes\";a:7:{s:21:\"woocommerce_thumbnail\";a:6:{s:4:\"file\";s:36:\"woocommerce-placeholder-640x640.webp\";s:5:\"width\";i:640;s:6:\"height\";i:640;s:9:\"mime-type\";s:10:\"image/webp\";s:8:\"filesize\";i:3218;s:9:\"uncropped\";b:0;}s:29:\"woocommerce_gallery_thumbnail\";a:5:{s:4:\"file\";s:36:\"woocommerce-placeholder-100x100.webp\";s:5:\"width\";i:100;s:6:\"height\";i:100;s:9:\"mime-type\";s:10:\"image/webp\";s:8:\"filesize\";i:430;}s:18:\"woocommerce_single\";a:5:{s:4:\"file\";s:38:\"woocommerce-placeholder-1000x1000.webp\";s:5:\"width\";i:1000;s:6:\"height\";i:1000;s:9:\"mime-type\";s:10:\"image/webp\";s:8:\"filesize\";i:5958;}s:6:\"medium\";a:5:{s:4:\"file\";s:36:\"woocommerce-placeholder-300x300.webp\";s:5:\"width\";i:300;s:6:\"height\";i:300;s:9:\"mime-type\";s:10:\"image/webp\";s:8:\"filesize\";i:1362;}s:5:\"large\";a:5:{s:4:\"file\";s:38:\"woocommerce-placeholder-1024x1024.webp\";s:5:\"width\";i:1024;s:6:\"height\";i:1024;s:9:\"mime-type\";s:10:\"image/webp\";s:8:\"filesize\";i:6032;}s:9:\"thumbnail\";a:5:{s:4:\"file\";s:36:\"woocommerce-placeholder-150x150.webp\";s:5:\"width\";i:150;s:6:\"height\";i:150;s:9:\"mime-type\";s:10:\"image/webp\";s:8:\"filesize\";i:662;}s:12:\"medium_large\";a:5:{s:4:\"file\";s:36:\"woocommerce-placeholder-768x768.webp\";s:5:\"width\";i:768;s:6:\"height\";i:768;s:9:\"mime-type\";s:10:\"image/webp\";s:8:\"filesize\";i:4240;}}s:10:\"image_meta\";a:13:{s:8:\"aperture\";s:1:\"0\";s:6:\"credit\";s:0:\"\";s:6:\"camera\";s:0:\"\";s:7:\"caption\";s:0:\"\";s:17:\"created_timestamp\";s:1:\"0\";s:9:\"copyright\";s:0:\"\";s:12:\"focal_length\";s:1:\"0\";s:3:\"iso\";s:1:\"0\";s:13:\"shutter_speed\";s:1:\"0\";s:5:\"title\";s:0:\"\";s:11:\"orientation\";s:1:\"0\";s:8:\"keywords\";a:0:{}s:3:\"alt\";s:0:\"\";}}'),(78,14,'_cl_badge','New'),(79,14,'_cl_style','everyday'),(80,14,'_cl_finish','Lilac with ridged side grips'),(81,14,'_cl_drop','12'),(82,14,'_cl_recycled','50'),(83,14,'_cl_features','Built-in magnet ring for MagSafe and Qi2 chargers and wallets\nRaised lip around the camera and screen\nClicky, easy-press buttons\nWireless charging works straight through\nRidged, non-slip side grips'),(84,14,'_cl_materials','Shell: 50% recycled TPU and polycarbonate\nGrips: plant-based TPE'),(5,12,'_sku','CL-EV-001'),(6,12,'_regular_price','38'),(7,12,'total_sales','520'),(8,12,'_tax_status','taxable'),(9,12,'_tax_class',''),(10,12,'_manage_stock','yes'),(11,12,'_backorders','no'),(12,12,'_sold_individually','no'),(13,12,'_weight','0.12'),(14,12,'_virtual','no'),(15,12,'_downloadable','no'),(16,12,'_download_limit','-1'),(17,12,'_download_expiry','-1'),(18,12,'_stock','80'),(19,12,'_stock_status','instock'),(20,12,'_wc_average_rating','5.00'),(21,12,'_wc_review_count','2'),(22,12,'_product_version','11.3.0'),(23,12,'_price','38'),(24,12,'_cl_badge','Best seller'),(25,12,'_cl_style','everyday'),(26,12,'_cl_finish','Buttercream, soft-touch matte'),(27,12,'_cl_drop','10'),(28,12,'_cl_recycled','60'),(29,12,'_cl_features','Built-in magnet ring for MagSafe and Qi2 chargers and wallets\nRaised lip around the camera and screen\nClicky, easy-press buttons\nWireless charging works straight through'),(30,12,'_cl_materials','Shell: 60% recycled TPU and polycarbonate\nLining: microfibre\nMagnets: N52 neodymium ring'),(31,12,'_cl_custom','yes'),(32,13,'_sku','CL-EV-002'),(33,13,'_regular_price','42'),(34,13,'total_sales','344'),(35,13,'_tax_status','taxable'),(36,13,'_tax_class',''),(37,13,'_manage_stock','yes'),(38,13,'_backorders','no'),(39,13,'_sold_individually','no'),(40,13,'_weight','0.12'),(41,13,'_virtual','no'),(42,13,'_downloadable','no'),(43,13,'_download_limit','-1'),(44,13,'_download_expiry','-1'),(45,13,'_stock','80'),(46,13,'_stock_status','instock'),(47,13,'_wc_average_rating','4.33'),(48,13,'_wc_review_count','3'),(49,13,'_product_version','11.3.0'),(50,13,'_price','42'),(51,13,'_cl_badge',''),(52,13,'_cl_style','everyday'),(53,13,'_cl_finish','Cherry and cream check, gloss'),(54,13,'_cl_drop','10'),(55,13,'_cl_recycled','55'),(56,13,'_cl_features','Built-in magnet ring for MagSafe and Qi2 chargers and wallets\nRaised lip around the camera and screen\nClicky, easy-press buttons\nWireless charging works straight through\nScratch-resistant UV print'),(57,13,'_cl_materials','Shell: 55% recycled TPU and polycarbonate\nInk: UV-cured, low-odour'),(58,13,'_cl_custom','yes'),(59,14,'_sku','CL-EV-003'),(60,14,'_regular_price','44'),(61,14,'total_sales','128'),(62,14,'_tax_status','taxable'),(63,14,'_tax_class',''),(64,14,'_manage_stock','yes'),(65,14,'_backorders','no'),(66,14,'_sold_individually','no'),(67,14,'_weight','0.12'),(68,14,'_virtual','no'),(69,14,'_downloadable','no'),(70,14,'_download_limit','-1'),(71,14,'_download_expiry','-1'),(72,14,'_stock','80'),(73,14,'_stock_status','instock'),(74,14,'_wc_average_rating','4.00'),(75,14,'_wc_review_count','2'),(76,14,'_product_version','11.3.0'),(77,14,'_price','44'),(85,14,'_cl_custom','yes'),(86,15,'_sku','CL-SC-001'),(87,15,'_regular_price','32'),(88,15,'total_sales','212'),(89,15,'_tax_status','taxable'),(90,15,'_tax_class',''),(91,15,'_manage_stock','yes'),(92,15,'_backorders','no'),(93,15,'_sold_individually','no'),(94,15,'_weight','0.12'),(95,15,'_virtual','no'),(96,15,'_downloadable','no'),(97,15,'_download_limit','-1'),(98,15,'_download_expiry','-1'),(99,15,'_stock','80'),(100,15,'_stock_status','instock'),(101,15,'_wc_average_rating','5.00'),(102,15,'_wc_review_count','3'),(103,15,'_product_version','11.3.0'),(104,15,'_price','32'),(105,15,'_cl_badge',''),(106,15,'_cl_style','slim'),(107,15,'_cl_finish','Smoke grey, frosted'),(108,15,'_cl_drop','6'),(109,15,'_cl_recycled','70'),(110,15,'_cl_features','Under 1.2 mm thin\nRaised camera lip\nWorks with wireless charging'),(111,15,'_cl_materials','70% recycled polycarbonate\nFrosted, fingerprint-resistant finish'),(112,15,'_cl_custom','no'),(113,16,'_sku','CL-SC-002'),(114,16,'_regular_price','36'),(115,16,'total_sales','401'),(116,16,'_tax_status','taxable'),(117,16,'_tax_class',''),(118,16,'_manage_stock','yes'),(119,16,'_backorders','no'),(120,16,'_sold_individually','no'),(121,16,'_weight','0.12'),(122,16,'_virtual','no'),(123,16,'_downloadable','no'),(124,16,'_download_limit','-1'),(125,16,'_download_expiry','-1'),(126,16,'_stock','80'),(127,16,'_stock_status','instock'),(128,16,'_wc_average_rating','4.50'),(129,16,'_wc_review_count','2'),(130,16,'_product_version','11.3.0'),(131,16,'_price','36'),(132,16,'_cl_badge','Stays clear'),(133,16,'_cl_style','clear'),(134,16,'_cl_finish','Crystal clear'),(135,16,'_cl_drop','8'),(136,16,'_cl_recycled','40'),(137,16,'_cl_features','Built-in magnet ring for MagSafe and Qi2 chargers and wallets\nRaised lip around the camera and screen\nClicky, easy-press buttons\nWireless charging works straight through\nAnti-yellowing coating'),(138,16,'_cl_materials','40% recycled polycarbonate back\nTPU bumper'),(139,16,'_cl_custom','no'),(140,17,'_sku','CL-SC-003'),(141,17,'_regular_price','46'),(142,17,'total_sales','163'),(143,17,'_tax_status','taxable'),(144,17,'_tax_class',''),(145,17,'_manage_stock','yes'),(146,17,'_backorders','no'),(147,17,'_sold_individually','no'),(148,17,'_weight','0.12'),(149,17,'_virtual','no'),(150,17,'_downloadable','no'),(151,17,'_download_limit','-1'),(152,17,'_download_expiry','-1'),(153,17,'_stock','80'),(154,17,'_stock_status','instock'),(155,17,'_wc_average_rating','4.00'),(156,17,'_wc_review_count','3'),(157,17,'_product_version','11.3.0'),(158,17,'_price','46'),(159,17,'_cl_badge',''),(160,17,'_cl_style','clear'),(161,17,'_cl_finish','Clear with printed wildflowers'),(162,17,'_cl_drop','8'),(163,17,'_cl_recycled','40'),(164,17,'_cl_features','Print sealed inside the case\nRaised camera lip\nWorks with wireless charging'),(165,17,'_cl_materials','40% recycled polycarbonate\nTPU bumper'),(166,17,'_cl_custom','no'),(167,18,'_sku','CL-RG-001'),(168,18,'_regular_price','52'),(169,18,'total_sales','287'),(170,18,'_tax_status','taxable'),(171,18,'_tax_class',''),(172,18,'_manage_stock','yes'),(173,18,'_backorders','no'),(174,18,'_sold_individually','no'),(175,18,'_weight','0.12'),(176,18,'_virtual','no'),(177,18,'_downloadable','no'),(178,18,'_download_limit','-1'),(179,18,'_download_expiry','-1'),(180,18,'_stock','80'),(181,18,'_stock_status','instock'),(182,18,'_wc_average_rating','5.00'),(183,18,'_wc_review_count','2'),(184,18,'_product_version','11.3.0'),(185,18,'_price','52'),(186,18,'_cl_badge','20 ft drop'),(187,18,'_cl_style','rugged'),(188,18,'_cl_finish','Moss green'),(189,18,'_cl_drop','20'),(190,18,'_cl_recycled','40'),(191,18,'_cl_features','Air-cushion corners\nSliding camera cover\nLanyard loop\nMagnet ring for MagSafe and Qi2'),(192,18,'_cl_materials','Outer: 40% recycled polycarbonate\nInner: shock-absorbing TPU'),(193,18,'_cl_custom','no'),(194,19,'_sku','CL-RG-002'),(195,19,'_regular_price','48'),(196,19,'total_sales','96'),(197,19,'_tax_status','taxable'),(198,19,'_tax_class',''),(199,19,'_manage_stock','yes'),(200,19,'_backorders','no'),(201,19,'_sold_individually','no'),(202,19,'_weight','0.12'),(203,19,'_virtual','no'),(204,19,'_downloadable','no'),(205,19,'_download_limit','-1'),(206,19,'_download_expiry','-1'),(207,19,'_stock','4'),(208,19,'_stock_status','instock'),(209,19,'_wc_average_rating','4.67'),(210,19,'_wc_review_count','3'),(211,19,'_product_version','11.3.0'),(212,19,'_price','48'),(213,19,'_cl_badge',''),(214,19,'_cl_style','rugged'),(215,19,'_cl_finish','Ink black with peach bumpers'),(216,19,'_cl_drop','16'),(217,19,'_cl_recycled','35'),(218,19,'_cl_features','Thick corner bumpers\nRaised lip around the camera and screen\nGrippy texture'),(219,19,'_cl_materials','35% recycled polycarbonate\nTPU bumpers'),(220,19,'_cl_custom','no'),(221,20,'_sku','CL-CU-001'),(222,20,'_regular_price','46'),(223,20,'total_sales','412'),(224,20,'_tax_status','taxable'),(225,20,'_tax_class',''),(226,20,'_manage_stock','yes'),(227,20,'_backorders','no'),(228,20,'_sold_individually','no'),(229,20,'_weight','0.12'),(230,20,'_virtual','no'),(231,20,'_downloadable','no'),(232,20,'_download_limit','-1'),(233,20,'_download_expiry','-1'),(234,20,'_stock','80'),(235,20,'_stock_status','instock'),(236,20,'_wc_average_rating','4.50'),(237,20,'_wc_review_count','2'),(238,20,'_product_version','11.3.0'),(239,20,'_price','46'),(240,20,'_cl_badge','Make it yours'),(241,20,'_cl_style','everyday'),(242,20,'_cl_finish','Cream with your initials in ink'),(243,20,'_cl_drop','10'),(244,20,'_cl_recycled','60'),(245,20,'_cl_features','Built-in magnet ring for MagSafe and Qi2 chargers and wallets\nRaised lip around the camera and screen\nClicky, easy-press buttons\nWireless charging works straight through\nPersonalised in our studio'),(246,20,'_cl_materials','Shell: 60% recycled TPU and polycarbonate\nInk: UV-cured, scratch-resistant'),(247,20,'_cl_custom','yes'),(248,21,'_sku','CL-CU-002'),(249,21,'_regular_price','54'),(250,21,'total_sales','230'),(251,21,'_tax_status','taxable'),(252,21,'_tax_class',''),(253,21,'_manage_stock','yes'),(254,21,'_backorders','no'),(255,21,'_sold_individually','no'),(256,21,'_weight','0.12'),(257,21,'_virtual','no'),(258,21,'_downloadable','no'),(259,21,'_download_limit','-1'),(260,21,'_download_expiry','-1'),(261,21,'_stock','80'),(262,21,'_stock_status','instock'),(263,21,'_wc_average_rating','4.33'),(264,21,'_wc_review_count','3'),(265,21,'_product_version','11.3.0'),(266,21,'_price','54'),(267,21,'_cl_badge',''),(268,21,'_cl_style','everyday'),(269,21,'_cl_finish','Your photo, gloss print'),(270,21,'_cl_drop','10'),(271,21,'_cl_recycled','55'),(272,21,'_cl_features','Built-in magnet ring for MagSafe and Qi2 chargers and wallets\nRaised lip around the camera and screen\nClicky, easy-press buttons\nWireless charging works straight through\nFree digital proof before printing'),(273,21,'_cl_materials','Shell: 55% recycled TPU and polycarbonate\nInk: UV-cured, scratch-resistant'),(274,21,'_cl_custom','yes'),(275,22,'_sku','CL-CU-003'),(276,22,'_regular_price','44'),(277,22,'total_sales','151'),(278,22,'_tax_status','taxable'),(279,22,'_tax_class',''),(280,22,'_manage_stock','yes'),(281,22,'_backorders','no'),(282,22,'_sold_individually','no'),(283,22,'_weight','0.12'),(284,22,'_virtual','no'),(285,22,'_downloadable','no'),(286,22,'_download_limit','-1'),(287,22,'_download_expiry','-1'),(288,22,'_stock','80'),(289,22,'_stock_status','instock'),(290,22,'_wc_average_rating','4.50'),(291,22,'_wc_review_count','2'),(292,22,'_product_version','11.3.0'),(293,22,'_price','44'),(294,22,'_cl_badge',''),(295,22,'_cl_style','clear'),(296,22,'_cl_finish','Clear with your name in script'),(297,22,'_cl_drop','8'),(298,22,'_cl_recycled','40'),(299,22,'_cl_features','Anti-yellowing coating\nPersonalised in our studio\nWorks with wireless charging'),(300,22,'_cl_materials','40% recycled polycarbonate\nTPU bumper'),(301,22,'_cl_custom','yes'),(302,23,'_sku','CL-WA-001'),(303,23,'_regular_price','34'),(304,23,'total_sales','266'),(305,23,'_tax_status','taxable'),(306,23,'_tax_class',''),(307,23,'_manage_stock','yes'),(308,23,'_backorders','no'),(309,23,'_sold_individually','no'),(310,23,'_weight','0.12'),(311,23,'_virtual','no'),(312,23,'_downloadable','no'),(313,23,'_download_limit','-1'),(314,23,'_download_expiry','-1'),(315,23,'_stock','80'),(316,23,'_stock_status','instock'),(317,23,'_wc_average_rating','4.67'),(318,23,'_wc_review_count','3'),(319,23,'_product_version','11.3.0'),(320,23,'_price','34'),(321,23,'_cl_badge',''),(322,23,'_cl_style','wallet'),(323,23,'_cl_finish','Peach vegan leather'),(324,23,'_cl_recycled','30'),(325,23,'_cl_features','Holds 3 cards\nStrong N52 magnets\nRFID-blocking layer'),(326,23,'_cl_materials','Plant-based vegan leather (30% cactus)\nRecycled polyester lining'),(327,23,'_cl_custom','yes'),(328,24,'_sku','CL-WA-002'),(329,24,'_regular_price','58'),(330,24,'total_sales','88'),(331,24,'_tax_status','taxable'),(332,24,'_tax_class',''),(333,24,'_manage_stock','yes'),(334,24,'_backorders','no'),(335,24,'_sold_individually','no'),(336,24,'_weight','0.12'),(337,24,'_virtual','no'),(338,24,'_downloadable','no'),(339,24,'_download_limit','-1'),(340,24,'_download_expiry','-1'),(341,24,'_stock','80'),(342,24,'_stock_status','instock'),(343,24,'_wc_average_rating','4.00'),(344,24,'_wc_review_count','2'),(345,24,'_product_version','11.3.0'),(346,24,'_price','58'),(347,24,'_cl_badge',''),(348,24,'_cl_style','wallet'),(349,24,'_cl_finish','Espresso brown'),(350,24,'_cl_drop','6'),(351,24,'_cl_recycled','30'),(352,24,'_cl_features','3 card slots and a cash pocket\nFolds into a viewing stand\nMagnetic clasp'),(353,24,'_cl_materials','Plant-based vegan leather (30% cactus)\nMicrofibre lining'),(354,24,'_cl_custom','yes'),(355,25,'_sku','CL-ST-001'),(356,25,'_regular_price','29'),(357,25,'total_sales','190'),(358,25,'_tax_status','taxable'),(359,25,'_tax_class',''),(360,25,'_manage_stock','yes'),(361,25,'_backorders','no'),(362,25,'_sold_individually','no'),(363,25,'_weight','0.12'),(364,25,'_virtual','no'),(365,25,'_downloadable','no'),(366,25,'_download_limit','-1'),(367,25,'_download_expiry','-1'),(368,25,'_stock','80'),(369,25,'_stock_status','instock'),(370,25,'_wc_average_rating','4.67'),(371,25,'_wc_review_count','3'),(372,25,'_product_version','11.3.0'),(373,25,'_price','29'),(374,25,'_cl_badge','New'),(375,25,'_cl_style','strap'),(376,25,'_cl_finish','Lilac and lime'),(377,25,'_cl_recycled','80'),(378,25,'_cl_features','Wrist loop and chain link\nUniversal strap tab included\nQuick-release clip'),(379,25,'_cl_materials','80% recycled polyester webbing\nZinc-alloy clip'),(380,25,'_cl_custom','no'),(381,26,'_sku','CL-ST-002'),(382,26,'_regular_price','18'),(383,26,'total_sales','205'),(384,26,'_tax_status','taxable'),(385,26,'_tax_class',''),(386,26,'_manage_stock','yes'),(387,26,'_backorders','no'),(388,26,'_sold_individually','no'),(389,26,'_weight','0.12'),(390,26,'_virtual','no'),(391,26,'_downloadable','no'),(392,26,'_download_limit','-1'),(393,26,'_download_expiry','-1'),(394,26,'_stock','80'),(395,26,'_stock_status','instock'),(396,26,'_wc_average_rating','4.50'),(397,26,'_wc_review_count','2'),(398,26,'_product_version','11.3.0'),(399,26,'_price','18'),(400,26,'_cl_badge',''),(401,26,'_cl_style','strap'),(402,26,'_cl_finish','Pastel beads'),(403,26,'_cl_features','Up to 8 letters\nStrung by hand\nFits any strap tab'),(404,26,'_cl_materials','Glass and acrylic beads\nNylon cord'),(405,26,'_cl_custom','yes'),(406,27,'_sku','CL-ST-003'),(407,27,'_regular_price','32'),(408,27,'total_sales','74'),(409,27,'_tax_status','taxable'),(410,27,'_tax_class',''),(411,27,'_manage_stock','yes'),(412,27,'_backorders','no'),(413,27,'_sold_individually','no'),(414,27,'_weight','0.12'),(415,27,'_virtual','no'),(416,27,'_downloadable','no'),(417,27,'_download_limit','-1'),(418,27,'_download_expiry','-1'),(419,27,'_stock','80'),(420,27,'_stock_status','instock'),(421,27,'_wc_average_rating','4.33'),(422,27,'_wc_review_count','3'),(423,27,'_product_version','11.3.0'),(424,27,'_price','32'),(425,27,'_cl_badge',''),(426,27,'_cl_style','strap'),(427,27,'_cl_finish','Ink black'),(428,27,'_cl_recycled','80'),(429,27,'_cl_features','Adjusts from 90 to 150 cm\nUniversal strap tab included'),(430,27,'_cl_materials','80% recycled polyester cord\nZinc-alloy hardware'),(431,27,'_cl_custom','no'),(432,28,'_sku','CL-PW-001'),(433,28,'_regular_price','45'),(434,28,'total_sales','140'),(435,28,'_tax_status','taxable'),(436,28,'_tax_class',''),(437,28,'_manage_stock','yes'),(438,28,'_backorders','no'),(439,28,'_sold_individually','no'),(440,28,'_weight','0.12'),(441,28,'_virtual','no'),(442,28,'_downloadable','no'),(443,28,'_download_limit','-1'),(444,28,'_download_expiry','-1'),(445,28,'_stock','80'),(446,28,'_stock_status','instock'),(447,28,'_wc_average_rating','0'),(448,28,'_wc_review_count','0'),(449,28,'_product_version','11.3.0'),(450,28,'_price','45'),(451,28,'_cl_badge',''),(452,28,'_cl_style','power'),(453,28,'_cl_finish','Cream'),(454,28,'_cl_recycled','20'),(455,28,'_cl_features','Qi2 certified, up to 15W\nWorks through Coverlore magnetic cases\n1 m braided USB-C cable'),(456,28,'_cl_materials','Aluminium and recycled plastic housing'),(457,28,'_cl_custom','no'),(458,29,'_sku','CL-PW-002'),(459,29,'_regular_price','22'),(460,29,'total_sales','118'),(461,29,'_tax_status','taxable'),(462,29,'_tax_class',''),(463,29,'_manage_stock','yes'),(464,29,'_backorders','no'),(465,29,'_sold_individually','no'),(466,29,'_weight','0.12'),(467,29,'_virtual','no'),(468,29,'_downloadable','no'),(469,29,'_download_limit','-1'),(470,29,'_download_expiry','-1'),(471,29,'_stock','80'),(472,29,'_stock_status','instock'),(473,29,'_wc_average_rating','0'),(474,29,'_wc_review_count','0'),(475,29,'_product_version','11.3.0'),(476,29,'_price','22'),(477,29,'_cl_badge',''),(478,29,'_cl_style','power'),(479,29,'_cl_finish','Lime'),(480,29,'_cl_features','Magnetic, no adhesive\nWorks as a stand in two directions'),(481,29,'_cl_materials','Zinc alloy and silicone'),(482,29,'_cl_custom','no'),(483,30,'_sku','CL-SP-001'),(484,30,'_regular_price','24'),(485,30,'total_sales','298'),(486,30,'_tax_status','taxable'),(487,30,'_tax_class',''),(488,30,'_manage_stock','yes'),(489,30,'_backorders','no'),(490,30,'_sold_individually','no'),(491,30,'_weight','0.12'),(492,30,'_virtual','no'),(493,30,'_downloadable','no'),(494,30,'_download_limit','-1'),(495,30,'_download_expiry','-1'),(496,30,'_stock','80'),(497,30,'_stock_status','instock'),(498,30,'_wc_average_rating','0'),(499,30,'_wc_review_count','0'),(500,30,'_product_version','11.3.0'),(501,30,'_price','24'),(502,30,'_cl_badge',''),(503,30,'_cl_style','screen'),(504,30,'_cl_finish','Clear, 9H tempered glass'),(505,30,'_cl_features','2 protectors in the pack\nAlignment frame included\nCase-friendly edges'),(506,30,'_cl_materials','9H tempered glass\nOleophobic coating'),(507,30,'_cl_custom','no'),(508,31,'_sku','CL-SP-002'),(509,31,'_regular_price','29'),(510,31,'total_sales','87'),(511,31,'_tax_status','taxable'),(512,31,'_tax_class',''),(513,31,'_manage_stock','yes'),(514,31,'_backorders','no'),(515,31,'_sold_individually','no'),(516,31,'_weight','0.12'),(517,31,'_virtual','no'),(518,31,'_downloadable','no'),(519,31,'_download_limit','-1'),(520,31,'_download_expiry','-1'),(521,31,'_stock','80'),(522,31,'_stock_status','instock'),(523,31,'_wc_average_rating','0'),(524,31,'_wc_review_count','0'),(525,31,'_product_version','11.3.0'),(526,31,'_price','29'),(527,31,'_cl_badge',''),(528,31,'_cl_style','screen'),(529,31,'_cl_finish','Privacy tint'),(530,31,'_cl_features','Privacy view from 30 degrees\nAlignment frame included\nCase-friendly edges'),(531,31,'_cl_materials','9H tempered glass with privacy filter'),(532,31,'_cl_custom','no'),(533,32,'_sku','CL-PASS-1'),(534,32,'_regular_price','12'),(535,32,'total_sales','0'),(536,32,'_tax_status','taxable'),(537,32,'_tax_class',''),(538,32,'_manage_stock','no'),(539,32,'_backorders','no'),(540,32,'_sold_individually','yes'),(541,32,'_virtual','yes'),(542,32,'_downloadable','no'),(543,32,'_download_limit','-1'),(544,32,'_download_expiry','-1'),(545,32,'_stock',NULL),(546,32,'_stock_status','instock'),(547,32,'_wc_average_rating','0'),(548,32,'_wc_review_count','0'),(549,32,'_product_version','11.3.0'),(550,32,'_price','12'),(551,32,'_cl_badge',''),(552,32,'_cl_style',''),(553,32,'_cl_finish',''),(554,32,'_cl_features',''),(555,32,'_cl_materials',''),(556,32,'_cl_custom','no'),(557,12,'_wc_rating_count','a:1:{i:5;i:2;}'),(558,13,'_wc_rating_count','a:2:{i:4;i:2;i:5;i:1;}'),(559,14,'_wc_rating_count','a:2:{i:5;i:1;i:3;i:1;}'),(560,15,'_wc_rating_count','a:1:{i:5;i:3;}'),(561,16,'_wc_rating_count','a:2:{i:4;i:1;i:5;i:1;}'),(562,17,'_wc_rating_count','a:3:{i:4;i:1;i:5;i:1;i:3;i:1;}'),(563,18,'_wc_rating_count','a:1:{i:5;i:2;}'),(564,19,'_wc_rating_count','a:2:{i:5;i:2;i:4;i:1;}'),(565,20,'_wc_rating_count','a:2:{i:4;i:1;i:5;i:1;}'),(566,21,'_wc_rating_count','a:2:{i:3;i:1;i:5;i:2;}'),(567,22,'_wc_rating_count','a:2:{i:5;i:1;i:4;i:1;}'),(568,23,'_wc_rating_count','a:2:{i:5;i:2;i:4;i:1;}'),(569,24,'_wc_rating_count','a:2:{i:3;i:1;i:5;i:1;}'),(570,25,'_wc_rating_count','a:2:{i:5;i:2;i:4;i:1;}'),(571,26,'_wc_rating_count','a:2:{i:5;i:1;i:4;i:1;}'),(572,27,'_wc_rating_count','a:2:{i:5;i:2;i:3;i:1;}'),(573,34,'_wp_page_template','page-templates/template-booking.php'),(574,35,'_wp_page_template','page-templates/template-pricing.php'),(575,36,'_wp_page_template','page-templates/template-reviews.php'),(576,37,'_wp_page_template','page-templates/template-compare.php'),(577,38,'_wp_page_template','page-templates/template-track-order.php'),(730,32,'_edit_lock','1794733061:1'),(729,33,'_edit_lock','1794733054:1'),(581,1,'_wp_trash_meta_status','publish'),(582,1,'_wp_trash_meta_time','1794730740'),(583,1,'_wp_desired_post_slug','hello-world'),(584,1,'_wp_trash_meta_comments_status','a:1:{i:1;s:1:\"1\";}'),(585,45,'_menu_item_type','post_type'),(586,45,'_menu_item_menu_item_parent','0'),(587,45,'_menu_item_object_id','7'),(588,45,'_menu_item_object','page'),(589,45,'_menu_item_target',''),(590,45,'_menu_item_classes','a:1:{i:0;s:0:\"\";}'),(591,45,'_menu_item_xfn',''),(592,45,'_menu_item_url',''),(593,46,'_menu_item_type','post_type'),(594,46,'_menu_item_menu_item_parent','0'),(595,46,'_menu_item_object_id','35'),(596,46,'_menu_item_object','page'),(597,46,'_menu_item_target',''),(598,46,'_menu_item_classes','a:1:{i:0;s:0:\"\";}'),(599,46,'_menu_item_xfn',''),(600,46,'_menu_item_url',''),(601,47,'_menu_item_type','post_type'),(602,47,'_menu_item_menu_item_parent','0'),(603,47,'_menu_item_object_id','37'),(604,47,'_menu_item_object','page'),(605,47,'_menu_item_target',''),(606,47,'_menu_item_classes','a:1:{i:0;s:0:\"\";}'),(607,47,'_menu_item_xfn',''),(608,47,'_menu_item_url',''),(609,48,'_menu_item_type','post_type'),(610,48,'_menu_item_menu_item_parent','0'),(611,48,'_menu_item_object_id','36'),(612,48,'_menu_item_object','page'),(613,48,'_menu_item_target',''),(614,48,'_menu_item_classes','a:1:{i:0;s:0:\"\";}'),(615,48,'_menu_item_xfn',''),(616,48,'_menu_item_url',''),(617,49,'_menu_item_type','post_type'),(618,49,'_menu_item_menu_item_parent','0'),(619,49,'_menu_item_object_id','34'),(620,49,'_menu_item_object','page'),(621,49,'_menu_item_target',''),(622,49,'_menu_item_classes','a:1:{i:0;s:0:\"\";}'),(623,49,'_menu_item_xfn',''),(624,49,'_menu_item_url',''),(625,50,'_menu_item_type','post_type'),(626,50,'_menu_item_menu_item_parent','0'),(627,50,'_menu_item_object_id','40'),(628,50,'_menu_item_object','page'),(629,50,'_menu_item_target',''),(630,50,'_menu_item_classes','a:1:{i:0;s:0:\"\";}'),(631,50,'_menu_item_xfn',''),(632,50,'_menu_item_url',''),(633,51,'_menu_item_type','taxonomy'),(634,51,'_menu_item_menu_item_parent','0'),(635,51,'_menu_item_object_id','16'),(636,51,'_menu_item_object','product_cat'),(637,51,'_menu_item_target',''),(638,51,'_menu_item_classes','a:1:{i:0;s:0:\"\";}'),(639,51,'_menu_item_xfn',''),(640,51,'_menu_item_url',''),(641,52,'_menu_item_type','taxonomy'),(642,52,'_menu_item_menu_item_parent','0'),(643,52,'_menu_item_object_id','17'),(644,52,'_menu_item_object','product_cat'),(645,52,'_menu_item_target',''),(646,52,'_menu_item_classes','a:1:{i:0;s:0:\"\";}'),(647,52,'_menu_item_xfn',''),(648,52,'_menu_item_url',''),(649,53,'_menu_item_type','taxonomy'),(650,53,'_menu_item_menu_item_parent','0'),(651,53,'_menu_item_object_id','18'),(652,53,'_menu_item_object','product_cat'),(653,53,'_menu_item_target',''),(654,53,'_menu_item_classes','a:1:{i:0;s:0:\"\";}'),(655,53,'_menu_item_xfn',''),(656,53,'_menu_item_url',''),(657,54,'_menu_item_type','taxonomy'),(658,54,'_menu_item_menu_item_parent','0'),(659,54,'_menu_item_object_id','19'),(660,54,'_menu_item_object','product_cat'),(661,54,'_menu_item_target',''),(662,54,'_menu_item_classes','a:1:{i:0;s:0:\"\";}'),(663,54,'_menu_item_xfn',''),(664,54,'_menu_item_url',''),(665,55,'_menu_item_type','taxonomy'),(666,55,'_menu_item_menu_item_parent','0'),(667,55,'_menu_item_object_id','20'),(668,55,'_menu_item_object','product_cat'),(669,55,'_menu_item_target',''),(670,55,'_menu_item_classes','a:1:{i:0;s:0:\"\";}'),(671,55,'_menu_item_xfn',''),(672,55,'_menu_item_url',''),(673,56,'_menu_item_type','taxonomy'),(674,56,'_menu_item_menu_item_parent','0'),(675,56,'_menu_item_object_id','21'),(676,56,'_menu_item_object','product_cat'),(677,56,'_menu_item_target',''),(678,56,'_menu_item_classes','a:1:{i:0;s:0:\"\";}'),(679,56,'_menu_item_xfn',''),(680,56,'_menu_item_url',''),(681,57,'_menu_item_type','taxonomy'),(682,57,'_menu_item_menu_item_parent','0'),(683,57,'_menu_item_object_id','22'),(684,57,'_menu_item_object','product_cat'),(685,57,'_menu_item_target',''),(686,57,'_menu_item_classes','a:1:{i:0;s:0:\"\";}'),(687,57,'_menu_item_xfn',''),(688,57,'_menu_item_url',''),(689,58,'_menu_item_type','post_type'),(690,58,'_menu_item_menu_item_parent','0'),(691,58,'_menu_item_object_id','38'),(692,58,'_menu_item_object','page'),(693,58,'_menu_item_target',''),(694,58,'_menu_item_classes','a:1:{i:0;s:0:\"\";}'),(695,58,'_menu_item_xfn',''),(696,58,'_menu_item_url',''),(697,59,'_menu_item_type','post_type'),(698,59,'_menu_item_menu_item_parent','0'),(699,59,'_menu_item_object_id','39'),(700,59,'_menu_item_object','page'),(701,59,'_menu_item_target',''),(702,59,'_menu_item_classes','a:1:{i:0;s:0:\"\";}'),(703,59,'_menu_item_xfn',''),(704,59,'_menu_item_url',''),(705,60,'_menu_item_type','post_type'),(706,60,'_menu_item_menu_item_parent','0'),(707,60,'_menu_item_object_id','34'),(708,60,'_menu_item_object','page'),(709,60,'_menu_item_target',''),(710,60,'_menu_item_classes','a:1:{i:0;s:0:\"\";}'),(711,60,'_menu_item_xfn',''),(712,60,'_menu_item_url',''),(713,61,'_menu_item_type','post_type'),(714,61,'_menu_item_menu_item_parent','0'),(715,61,'_menu_item_object_id','35'),(716,61,'_menu_item_object','page'),(717,61,'_menu_item_target',''),(718,61,'_menu_item_classes','a:1:{i:0;s:0:\"\";}'),(719,61,'_menu_item_xfn',''),(720,61,'_menu_item_url',''),(721,62,'_menu_item_type','post_type'),(722,62,'_menu_item_menu_item_parent','0'),(723,62,'_menu_item_object_id','10'),(724,62,'_menu_item_object','page'),(725,62,'_menu_item_target',''),(726,62,'_menu_item_classes','a:1:{i:0;s:0:\"\";}'),(727,62,'_menu_item_xfn',''),(728,62,'_menu_item_url','');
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
) ENGINE=MyISAM AUTO_INCREMENT=65 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_posts`
--

LOCK TABLES `wp_posts` WRITE;
/*!40000 ALTER TABLE `wp_posts` DISABLE KEYS */;
INSERT INTO `wp_posts` VALUES (1,1,'2026-11-15 08:01:35','2026-11-15 08:01:35','<!-- wp:paragraph -->\n<p>Welcome to WordPress. This is your first post. Edit or delete it, then start writing!</p>\n<!-- /wp:paragraph -->','Hello world!','','trash','open','open','','hello-world__trashed','','','2026-11-15 08:19:00','2026-11-15 08:19:00','',0,'http://localhost/sites/coverlore-phone-accessories/coverlore/?p=1',0,'post','',1),(2,1,'2026-11-15 08:01:35','2026-11-15 08:01:35','<!-- wp:paragraph -->\n<p>This is an example page. It\'s different from a blog post because it will stay in one place and will show up in your site navigation (in most themes). Most people start with an About page that introduces them to potential site visitors. It might say something like this:</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:quote -->\n<blockquote class=\"wp-block-quote\">\n<!-- wp:paragraph -->\n<p>Hi there! I\'m a bike messenger by day, aspiring actor by night, and this is my website. I live in Los Angeles, have a great dog named Jack, and I like pi&#241;a coladas. (And gettin\' caught in the rain.)</p>\n<!-- /wp:paragraph -->\n</blockquote>\n<!-- /wp:quote -->\n\n<!-- wp:paragraph -->\n<p>...or something like this:</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:quote -->\n<blockquote class=\"wp-block-quote\">\n<!-- wp:paragraph -->\n<p>The XYZ Doohickey Company was founded in 1971, and has been providing quality doohickeys to the public ever since. Located in Gotham City, XYZ employs over 2,000 people and does all kinds of awesome things for the Gotham community.</p>\n<!-- /wp:paragraph -->\n</blockquote>\n<!-- /wp:quote -->\n\n<!-- wp:paragraph -->\n<p>As a new WordPress user, you should go to <a href=\"http://localhost/sites/coverlore-phone-accessories/coverlore/wp-admin/\">your dashboard</a> to delete this page and create new pages for your content. Have fun!</p>\n<!-- /wp:paragraph -->','Sample Page','','publish','closed','open','','sample-page','','','2026-11-15 08:01:35','2026-11-15 08:01:35','',0,'http://localhost/sites/coverlore-phone-accessories/coverlore/?page_id=2',0,'page','',0),(3,1,'2026-11-15 08:01:35','2026-11-15 08:01:35','<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Who we are</h2>\n<!-- /wp:heading -->\n<!-- wp:paragraph -->\n<p><strong class=\"privacy-policy-tutorial\">Suggested text: </strong>Our website address is: http://localhost/sites/coverlore-phone-accessories/coverlore.</p>\n<!-- /wp:paragraph -->\n<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Comments</h2>\n<!-- /wp:heading -->\n<!-- wp:paragraph -->\n<p><strong class=\"privacy-policy-tutorial\">Suggested text: </strong>When visitors leave comments on the site we collect the data shown in the comments form, and also the visitor&#8217;s IP address and browser user agent string to help spam detection.</p>\n<!-- /wp:paragraph -->\n<!-- wp:paragraph -->\n<p>An anonymized string created from your email address (also called a hash) may be provided to the Gravatar service to see if you are using it. The Gravatar service privacy policy is available here: https://automattic.com/privacy/. After approval of your comment, your profile picture is visible to the public in the context of your comment.</p>\n<!-- /wp:paragraph -->\n<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Media</h2>\n<!-- /wp:heading -->\n<!-- wp:paragraph -->\n<p><strong class=\"privacy-policy-tutorial\">Suggested text: </strong>If you upload images to the website, you should avoid uploading images with embedded location data (EXIF GPS) included. Visitors to the website can download and extract any location data from images on the website.</p>\n<!-- /wp:paragraph -->\n<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Cookies</h2>\n<!-- /wp:heading -->\n<!-- wp:paragraph -->\n<p><strong class=\"privacy-policy-tutorial\">Suggested text: </strong>If you leave a comment on our site you may opt-in to saving your name, email address and website in cookies. These are for your convenience so that you do not have to fill in your details again when you leave another comment. These cookies will last for one year.</p>\n<!-- /wp:paragraph -->\n<!-- wp:paragraph -->\n<p>If you visit our login page, we will set a temporary cookie to determine if your browser accepts cookies. This cookie contains no personal data and is discarded when you close your browser.</p>\n<!-- /wp:paragraph -->\n<!-- wp:paragraph -->\n<p>When you log in, we will also set up several cookies to save your login information and your screen display choices. Login cookies last for two days, and screen options cookies last for a year. If you select &quot;Remember Me&quot;, your login will persist for two weeks. If you log out of your account, the login cookies will be removed.</p>\n<!-- /wp:paragraph -->\n<!-- wp:paragraph -->\n<p>If you edit or publish an article, an additional cookie will be saved in your browser. This cookie includes no personal data and simply indicates the post ID of the article you just edited. It expires after 1 day.</p>\n<!-- /wp:paragraph -->\n<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Embedded content from other websites</h2>\n<!-- /wp:heading -->\n<!-- wp:paragraph -->\n<p><strong class=\"privacy-policy-tutorial\">Suggested text: </strong>Articles on this site may include embedded content (e.g. videos, images, articles, etc.). Embedded content from other websites behaves in the exact same way as if the visitor has visited the other website.</p>\n<!-- /wp:paragraph -->\n<!-- wp:paragraph -->\n<p>These websites may collect data about you, use cookies, embed additional third-party tracking, and monitor your interaction with that embedded content, including tracking your interaction with the embedded content if you have an account and are logged in to that website.</p>\n<!-- /wp:paragraph -->\n<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Who we share your data with</h2>\n<!-- /wp:heading -->\n<!-- wp:paragraph -->\n<p><strong class=\"privacy-policy-tutorial\">Suggested text: </strong>If you request a password reset, your IP address will be included in the reset email.</p>\n<!-- /wp:paragraph -->\n<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">How long we retain your data</h2>\n<!-- /wp:heading -->\n<!-- wp:paragraph -->\n<p><strong class=\"privacy-policy-tutorial\">Suggested text: </strong>If you leave a comment, the comment and its metadata are retained indefinitely. This is so we can recognize and approve any follow-up comments automatically instead of holding them in a moderation queue.</p>\n<!-- /wp:paragraph -->\n<!-- wp:paragraph -->\n<p>For users that register on our website (if any), we also store the personal information they provide in their user profile. All users can see, edit, or delete their personal information at any time (except they cannot change their username). Website administrators can also see and edit that information.</p>\n<!-- /wp:paragraph -->\n<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">What rights you have over your data</h2>\n<!-- /wp:heading -->\n<!-- wp:paragraph -->\n<p><strong class=\"privacy-policy-tutorial\">Suggested text: </strong>If you have an account on this site, or have left comments, you can request to receive an exported file of the personal data we hold about you, including any data you have provided to us. You can also request that we erase any personal data we hold about you. This does not include any data we are obliged to keep for administrative, legal, or security purposes.</p>\n<!-- /wp:paragraph -->\n<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Where your data is sent</h2>\n<!-- /wp:heading -->\n<!-- wp:paragraph -->\n<p><strong class=\"privacy-policy-tutorial\">Suggested text: </strong>Visitor comments may be checked through an automated spam detection service.</p>\n<!-- /wp:paragraph -->\n','Privacy Policy','','draft','closed','open','','privacy-policy','','','2026-11-15 08:01:35','2026-11-15 08:01:35','',0,'http://localhost/sites/coverlore-phone-accessories/coverlore/?page_id=3',0,'page','',0),(4,0,'2026-11-15 08:01:43','2026-11-15 08:01:43','<!-- wp:page-list /-->','Navigation','','publish','closed','closed','','navigation','','','2026-11-15 08:01:43','2026-11-15 08:01:43','',0,'http://localhost/sites/coverlore-phone-accessories/coverlore/2026/11/15/navigation/',0,'wp_navigation','',0),(5,0,'2026-11-15 08:01:43','2026-11-15 08:01:43','<!-- wp:page-list /-->','Navigation','','publish','closed','closed','','navigation','','','2026-11-15 08:01:43','2026-11-15 08:01:43','',0,'http://localhost/sites/coverlore-phone-accessories/coverlore/index.php/2026/11/15/navigation/',0,'wp_navigation','',0),(6,1,'2026-11-15 08:17:54','2026-11-15 08:17:54','','woocommerce-placeholder','','inherit','open','closed','','woocommerce-placeholder','','','2026-11-15 08:17:54','2026-11-15 08:17:54','',0,'http://localhost/sites/coverlore-phone-accessories/coverlore/wp-content/uploads/2026/11/woocommerce-placeholder.webp',0,'attachment','image/webp',0),(7,1,'2026-11-15 08:17:56','2026-11-15 08:17:56','','Shop','','publish','closed','closed','','shop','','','2026-11-15 08:17:56','2026-11-15 08:17:56','',0,'http://localhost/sites/coverlore-phone-accessories/coverlore/index.php/shop/',0,'page','',0),(8,1,'2026-11-15 08:17:56','2026-11-15 08:17:56','<!-- wp:woocommerce/cart -->\n<div class=\"wp-block-woocommerce-cart alignwide is-loading\"><!-- wp:woocommerce/filled-cart-block -->\n<div class=\"wp-block-woocommerce-filled-cart-block\"><!-- wp:woocommerce/cart-items-block -->\n<div class=\"wp-block-woocommerce-cart-items-block\"><!-- wp:woocommerce/cart-line-items-block -->\n<div class=\"wp-block-woocommerce-cart-line-items-block\"></div>\n<!-- /wp:woocommerce/cart-line-items-block -->\n\n<!-- wp:woocommerce/product-collection {\"queryId\":0,\"query\":{\"perPage\":3,\"pages\":1,\"offset\":0,\"postType\":\"product\",\"order\":\"asc\",\"orderBy\":\"title\",\"search\":\"\",\"exclude\":[],\"inherit\":false,\"taxQuery\":{},\"isProductCollectionBlock\":true,\"featured\":false,\"woocommerceOnSale\":false,\"woocommerceStockStatus\":[\"instock\",\"outofstock\",\"onbackorder\"],\"woocommerceAttributes\":[],\"woocommerceHandPickedProducts\":[],\"filterable\":false,\"relatedBy\":{\"categories\":true,\"tags\":true}},\"tagName\":\"div\",\"displayLayout\":{\"type\":\"flex\",\"columns\":3,\"shrinkColumns\":true},\"dimensions\":{\"widthType\":\"fill\"},\"collection\":\"woocommerce/product-collection/cross-sells\",\"hideControls\":[\"filterable\"],\"queryContextIncludes\":[\"collection\"]} -->\n<div class=\"wp-block-woocommerce-product-collection\"><!-- wp:pattern {\"slug\":\"woocommerce/cart-cross-sells-message\"} /-->\n\n<!-- wp:woocommerce/product-template -->\n<!-- wp:woocommerce/product-image {\"showSaleBadge\":false,\"imageSizing\":\"thumbnail\"} -->\n<!-- wp:woocommerce/product-sale-badge {\"align\":\"right\"} /-->\n<!-- /wp:woocommerce/product-image -->\n\n<!-- wp:post-title {\"textAlign\":\"center\",\"isLink\":true,\"style\":{\"spacing\":{\"margin\":{\"bottom\":\"0.75rem\",\"top\":\"0\"}},\"typography\":{\"lineHeight\":\"1.4\"}},\"fontSize\":\"medium\",\"__woocommerceNamespace\":\"woocommerce/product-collection/product-title\"} /-->\n\n<!-- wp:woocommerce/product-price {\"textAlign\":\"center\",\"fontSize\":\"small\"} /-->\n\n<!-- wp:woocommerce/product-button {\"textAlign\":\"center\",\"fontSize\":\"small\"} /-->\n<!-- /wp:woocommerce/product-template --></div>\n<!-- /wp:woocommerce/product-collection --></div>\n\n<!-- /wp:woocommerce/cart-items-block -->\n\n<!-- wp:woocommerce/cart-totals-block -->\n<div class=\"wp-block-woocommerce-cart-totals-block\"><!-- wp:woocommerce/cart-order-summary-block -->\n<div class=\"wp-block-woocommerce-cart-order-summary-block\"><!-- wp:woocommerce/cart-order-summary-heading-block -->\n<div class=\"wp-block-woocommerce-cart-order-summary-heading-block\"></div>\n<!-- /wp:woocommerce/cart-order-summary-heading-block -->\n\n<!-- wp:woocommerce/cart-order-summary-coupon-form-block -->\n<div class=\"wp-block-woocommerce-cart-order-summary-coupon-form-block\"></div>\n<!-- /wp:woocommerce/cart-order-summary-coupon-form-block -->\n\n<!-- wp:woocommerce/cart-order-summary-subtotal-block -->\n<div class=\"wp-block-woocommerce-cart-order-summary-subtotal-block\"></div>\n<!-- /wp:woocommerce/cart-order-summary-subtotal-block -->\n\n<!-- wp:woocommerce/cart-order-summary-fee-block -->\n<div class=\"wp-block-woocommerce-cart-order-summary-fee-block\"></div>\n<!-- /wp:woocommerce/cart-order-summary-fee-block -->\n\n<!-- wp:woocommerce/cart-order-summary-discount-block -->\n<div class=\"wp-block-woocommerce-cart-order-summary-discount-block\"></div>\n<!-- /wp:woocommerce/cart-order-summary-discount-block -->\n\n<!-- wp:woocommerce/cart-order-summary-shipping-block -->\n<div class=\"wp-block-woocommerce-cart-order-summary-shipping-block\"></div>\n<!-- /wp:woocommerce/cart-order-summary-shipping-block -->\n\n<!-- wp:woocommerce/cart-order-summary-taxes-block -->\n<div class=\"wp-block-woocommerce-cart-order-summary-taxes-block\"></div>\n<!-- /wp:woocommerce/cart-order-summary-taxes-block --></div>\n<!-- /wp:woocommerce/cart-order-summary-block -->\n\n<!-- wp:woocommerce/cart-express-payment-block -->\n<div class=\"wp-block-woocommerce-cart-express-payment-block\"></div>\n<!-- /wp:woocommerce/cart-express-payment-block -->\n\n<!-- wp:woocommerce/proceed-to-checkout-block -->\n<div class=\"wp-block-woocommerce-proceed-to-checkout-block\"></div>\n<!-- /wp:woocommerce/proceed-to-checkout-block -->\n\n<!-- wp:woocommerce/cart-accepted-payment-methods-block -->\n<div class=\"wp-block-woocommerce-cart-accepted-payment-methods-block\"></div>\n<!-- /wp:woocommerce/cart-accepted-payment-methods-block --></div>\n<!-- /wp:woocommerce/cart-totals-block --></div>\n<!-- /wp:woocommerce/filled-cart-block -->\n\n<!-- wp:woocommerce/empty-cart-block -->\n<div class=\"wp-block-woocommerce-empty-cart-block\"><!-- wp:pattern {\"slug\":\"woocommerce/cart-empty-message\"} /-->\n\n<!-- wp:spacer {\"height\":\"40px\"} -->\n<div style=\"height:40px\" aria-hidden=\"true\" class=\"wp-block-spacer\"></div>\n<!-- /wp:spacer -->\n\n<!-- wp:pattern {\"slug\":\"woocommerce/cart-new-in-store-message\"} /-->\n\n<!-- wp:woocommerce/product-new {\"columns\":4,\"rows\":1} /--></div>\n<!-- /wp:woocommerce/empty-cart-block --></div>\n<!-- /wp:woocommerce/cart -->','Cart','','publish','closed','closed','','cart','','','2026-11-15 08:17:56','2026-11-15 08:17:56','',0,'http://localhost/sites/coverlore-phone-accessories/coverlore/index.php/cart/',0,'page','',0),(9,1,'2026-11-15 08:17:56','2026-11-15 08:17:56','<!-- wp:woocommerce/checkout -->\n<div class=\"wp-block-woocommerce-checkout alignwide wc-block-checkout is-loading\"><!-- wp:woocommerce/checkout-fields-block -->\n<div class=\"wp-block-woocommerce-checkout-fields-block\"><!-- wp:woocommerce/checkout-express-payment-block -->\n<div class=\"wp-block-woocommerce-checkout-express-payment-block\"></div>\n<!-- /wp:woocommerce/checkout-express-payment-block -->\n\n<!-- wp:woocommerce/checkout-contact-information-block -->\n<div class=\"wp-block-woocommerce-checkout-contact-information-block\"></div>\n<!-- /wp:woocommerce/checkout-contact-information-block -->\n\n<!-- wp:woocommerce/checkout-shipping-method-block -->\n<div class=\"wp-block-woocommerce-checkout-shipping-method-block\"></div>\n<!-- /wp:woocommerce/checkout-shipping-method-block -->\n\n<!-- wp:woocommerce/checkout-pickup-options-block -->\n<div class=\"wp-block-woocommerce-checkout-pickup-options-block\"></div>\n<!-- /wp:woocommerce/checkout-pickup-options-block -->\n\n<!-- wp:woocommerce/checkout-shipping-address-block -->\n<div class=\"wp-block-woocommerce-checkout-shipping-address-block\"></div>\n<!-- /wp:woocommerce/checkout-shipping-address-block -->\n\n<!-- wp:woocommerce/checkout-billing-address-block -->\n<div class=\"wp-block-woocommerce-checkout-billing-address-block\"></div>\n<!-- /wp:woocommerce/checkout-billing-address-block -->\n\n<!-- wp:woocommerce/checkout-shipping-methods-block -->\n<div class=\"wp-block-woocommerce-checkout-shipping-methods-block\"></div>\n<!-- /wp:woocommerce/checkout-shipping-methods-block -->\n\n<!-- wp:woocommerce/checkout-payment-block -->\n<div class=\"wp-block-woocommerce-checkout-payment-block\"></div>\n<!-- /wp:woocommerce/checkout-payment-block -->\n\n<!-- wp:woocommerce/checkout-additional-information-block -->\n<div class=\"wp-block-woocommerce-checkout-additional-information-block\"></div>\n<!-- /wp:woocommerce/checkout-additional-information-block -->\n\n<!-- wp:woocommerce/checkout-order-note-block -->\n<div class=\"wp-block-woocommerce-checkout-order-note-block\"></div>\n<!-- /wp:woocommerce/checkout-order-note-block -->\n\n<!-- wp:woocommerce/checkout-terms-block -->\n<div class=\"wp-block-woocommerce-checkout-terms-block\"></div>\n<!-- /wp:woocommerce/checkout-terms-block -->\n\n<!-- wp:woocommerce/checkout-actions-block -->\n<div class=\"wp-block-woocommerce-checkout-actions-block\"></div>\n<!-- /wp:woocommerce/checkout-actions-block --></div>\n<!-- /wp:woocommerce/checkout-fields-block -->\n\n<!-- wp:woocommerce/checkout-totals-block -->\n<div class=\"wp-block-woocommerce-checkout-totals-block\"><!-- wp:woocommerce/checkout-order-summary-block -->\n<div class=\"wp-block-woocommerce-checkout-order-summary-block\"><!-- wp:woocommerce/checkout-order-summary-cart-items-block -->\n<div class=\"wp-block-woocommerce-checkout-order-summary-cart-items-block\"></div>\n<!-- /wp:woocommerce/checkout-order-summary-cart-items-block -->\n\n<!-- wp:woocommerce/checkout-order-summary-coupon-form-block -->\n<div class=\"wp-block-woocommerce-checkout-order-summary-coupon-form-block\"></div>\n<!-- /wp:woocommerce/checkout-order-summary-coupon-form-block -->\n\n<!-- wp:woocommerce/checkout-order-summary-subtotal-block -->\n<div class=\"wp-block-woocommerce-checkout-order-summary-subtotal-block\"></div>\n<!-- /wp:woocommerce/checkout-order-summary-subtotal-block -->\n\n<!-- wp:woocommerce/checkout-order-summary-fee-block -->\n<div class=\"wp-block-woocommerce-checkout-order-summary-fee-block\"></div>\n<!-- /wp:woocommerce/checkout-order-summary-fee-block -->\n\n<!-- wp:woocommerce/checkout-order-summary-discount-block -->\n<div class=\"wp-block-woocommerce-checkout-order-summary-discount-block\"></div>\n<!-- /wp:woocommerce/checkout-order-summary-discount-block -->\n\n<!-- wp:woocommerce/checkout-order-summary-shipping-block -->\n<div class=\"wp-block-woocommerce-checkout-order-summary-shipping-block\"></div>\n<!-- /wp:woocommerce/checkout-order-summary-shipping-block -->\n\n<!-- wp:woocommerce/checkout-order-summary-taxes-block -->\n<div class=\"wp-block-woocommerce-checkout-order-summary-taxes-block\"></div>\n<!-- /wp:woocommerce/checkout-order-summary-taxes-block --></div>\n<!-- /wp:woocommerce/checkout-order-summary-block --></div>\n<!-- /wp:woocommerce/checkout-totals-block --></div>\n<!-- /wp:woocommerce/checkout -->','Checkout','','publish','closed','closed','','checkout','','','2026-11-15 08:17:56','2026-11-15 08:17:56','',0,'http://localhost/sites/coverlore-phone-accessories/coverlore/index.php/checkout/',0,'page','',0),(10,1,'2026-11-15 08:17:56','2026-11-15 08:17:56','<!-- wp:shortcode -->[woocommerce_my_account]<!-- /wp:shortcode -->','My account','','publish','closed','closed','','my-account','','','2026-11-15 08:17:56','2026-11-15 08:17:56','',0,'http://localhost/sites/coverlore-phone-accessories/coverlore/index.php/my-account/',0,'page','',0),(11,1,'2026-11-15 08:17:56','0000-00-00 00:00:00','<!-- wp:paragraph -->\n<p><b>This is a sample page.</b></p>\n<!-- /wp:paragraph -->\n\n<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Overview</h2>\n<!-- /wp:heading -->\n\n<!-- wp:paragraph -->\n<p>Our refund and returns policy lasts 30 days. If 30 days have passed since your purchase, we can’t offer you a full refund or exchange.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph -->\n<p>To be eligible for a return, your item must be unused and in the same condition that you received it. It must also be in the original packaging.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph -->\n<p>Several types of goods are exempt from being returned. Perishable goods such as food, flowers, newspapers or magazines cannot be returned. We also do not accept products that are intimate or sanitary goods, hazardous materials, or flammable liquids or gases.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph -->\n<p>Additional non-returnable items:</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:list -->\n<ul>\n<li>Gift cards</li>\n<li>Downloadable software products</li>\n<li>Some health and personal care items</li>\n</ul>\n<!-- /wp:list -->\n\n<!-- wp:paragraph -->\n<p>To complete your return, we require a receipt or proof of purchase.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph -->\n<p>Please do not send your purchase back to the manufacturer.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph -->\n<p>There are certain situations where only partial refunds are granted:</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:list -->\n<ul>\n<li>Book with obvious signs of use</li>\n<li>CD, DVD, VHS tape, software, video game, cassette tape, or vinyl record that has been opened.</li>\n<li>Any item not in its original condition, is damaged or missing parts for reasons not due to our error.</li>\n<li>Any item that is returned more than 30 days after delivery</li>\n</ul>\n<!-- /wp:list -->\n\n<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Refunds</h2>\n<!-- /wp:heading -->\n\n<!-- wp:paragraph -->\n<p>Once your return is received and inspected, we will send you an email to notify you that we have received your returned item. We will also notify you of the approval or rejection of your refund.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph -->\n<p>If you are approved, then your refund will be processed, and a credit will automatically be applied to your credit card or original method of payment, within a certain amount of days.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:heading {\"level\":3} -->\n<h3 class=\"wp-block-heading\">Late or missing refunds</h3>\n<!-- /wp:heading -->\n\n<!-- wp:paragraph -->\n<p>If you haven’t received a refund yet, first check your bank account again.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph -->\n<p>Then contact your credit card company, it may take some time before your refund is officially posted.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph -->\n<p>Next contact your bank. There is often some processing time before a refund is posted.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph -->\n<p>If you’ve done all of this and you still have not received your refund yet, please contact us at {email address}.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:heading {\"level\":3} -->\n<h3 class=\"wp-block-heading\">Sale items</h3>\n<!-- /wp:heading -->\n\n<!-- wp:paragraph -->\n<p>Only regular priced items may be refunded. Sale items cannot be refunded.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Exchanges</h2>\n<!-- /wp:heading -->\n\n<!-- wp:paragraph -->\n<p>We only replace items if they are defective or damaged. If you need to exchange it for the same item, send us an email at {email address} and send your item to: {physical address}.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Gifts</h2>\n<!-- /wp:heading -->\n\n<!-- wp:paragraph -->\n<p>If the item was marked as a gift when purchased and shipped directly to you, you’ll receive a gift credit for the value of your return. Once the returned item is received, a gift certificate will be mailed to you.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph -->\n<p>If the item wasn’t marked as a gift when purchased, or the gift giver had the order shipped to themselves to give to you later, we will send a refund to the gift giver and they will find out about your return.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Shipping returns</h2>\n<!-- /wp:heading -->\n\n<!-- wp:paragraph -->\n<p>To return your product, you should mail your product to: {physical address}.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph -->\n<p>You will be responsible for paying for your own shipping costs for returning your item. Shipping costs are non-refundable. If you receive a refund, the cost of return shipping will be deducted from your refund.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph -->\n<p>Depending on where you live, the time it may take for your exchanged product to reach you may vary.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph -->\n<p>If you are returning more expensive items, you may consider using a trackable shipping service or purchasing shipping insurance. We don’t guarantee that we will receive your returned item.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Need help?</h2>\n<!-- /wp:heading -->\n\n<!-- wp:paragraph -->\n<p>Contact us at {email} for questions related to refunds and returns.</p>\n<!-- /wp:paragraph -->','Refund and Returns Policy','','draft','closed','closed','','refund_returns','','','2026-11-15 08:17:56','0000-00-00 00:00:00','',0,'http://localhost/sites/coverlore-phone-accessories/coverlore/?page_id=11',0,'page','',0),(12,1,'2026-11-15 08:18:51','2026-11-15 08:18:51','<p>Our everyday favourite: a soft-touch case with a cushioned core, a magnetic ring and a raised camera lip. Add your initials for a few dollars more.</p><h3>Made to be carried</h3><ul><li>Cut for your exact phone model, with precise openings for cameras, buttons and ports.</li><li>Made with recycled and plant-based materials wherever we can, and shipped in a card box with no plastic.</li><li>Ordered the wrong model? We swap it free within 30 days.</li></ul><p>Designed in our studio. Personalised orders are printed by hand and ship in three working days.</p>','Soft Orbit Case','Our everyday favourite: a soft-touch case with a cushioned core, a magnetic ring and a raised camera lip. Add your initials for a few dollars more.','publish','open','closed','','soft-orbit-case','','','2026-11-15 08:18:55','2026-11-15 08:18:55','',0,'http://localhost/sites/coverlore-phone-accessories/coverlore/product/soft-orbit-case/',0,'product','',2),(13,1,'2026-11-15 08:18:51','2026-11-15 08:18:51','<p>A cheerful red-and-cream check, printed edge to edge so it never peels. Same protection as our Soft Orbit Case.</p><h3>Made to be carried</h3><ul><li>Cut for your exact phone model, with precise openings for cameras, buttons and ports.</li><li>Made with recycled and plant-based materials wherever we can, and shipped in a card box with no plastic.</li><li>Ordered the wrong model? We swap it free within 30 days.</li></ul><p>Designed in our studio. Personalised orders are printed by hand and ship in three working days.</p>','Cherry Check Case','A cheerful red-and-cream check, printed edge to edge so it never peels. Same protection as our Soft Orbit Case.','publish','open','closed','','cherry-check-case','','','2026-11-15 08:18:56','2026-11-15 08:18:56','',0,'http://localhost/sites/coverlore-phone-accessories/coverlore/product/cherry-check-case/',0,'product','',3),(14,1,'2026-11-15 08:18:51','2026-11-15 08:18:51','<p>Ridged sides you can feel without looking, for one-handed scrolling on the bus. Drop-tested to 12 ft.</p><h3>Made to be carried</h3><ul><li>Cut for your exact phone model, with precise openings for cameras, buttons and ports.</li><li>Made with recycled and plant-based materials wherever we can, and shipped in a card box with no plastic.</li><li>Ordered the wrong model? We swap it free within 30 days.</li></ul><p>Designed in our studio. Personalised orders are printed by hand and ship in three working days.</p>','Lilac Grip Case','Ridged sides you can feel without looking, for one-handed scrolling on the bus. Drop-tested to 12 ft.','publish','open','closed','','lilac-grip-case','','','2026-11-15 08:18:56','2026-11-15 08:18:56','',0,'http://localhost/sites/coverlore-phone-accessories/coverlore/product/lilac-grip-case/',0,'product','',2),(15,1,'2026-11-15 08:18:51','2026-11-15 08:18:51','<p>Just 1.1 mm thin and 18 g light. Keeps scratches and scuffs off without hiding the shape of your phone.</p><h3>Made to be carried</h3><ul><li>Cut for your exact phone model, with precise openings for cameras, buttons and ports.</li><li>Made with recycled and plant-based materials wherever we can, and shipped in a card box with no plastic.</li><li>Ordered the wrong model? We swap it free within 30 days.</li></ul><p>Designed in our studio. Personalised orders are printed by hand and ship in three working days.</p>','Featherweight Slim Case','Just 1.1 mm thin and 18 g light. Keeps scratches and scuffs off without hiding the shape of your phone.','publish','open','closed','','featherweight-slim-case','','','2026-11-15 08:18:56','2026-11-15 08:18:56','',0,'http://localhost/sites/coverlore-phone-accessories/coverlore/product/featherweight-slim-case/',0,'product','',3),(16,1,'2026-11-15 08:18:52','2026-11-15 08:18:52','<p>Show off your phone colour. An anti-yellowing coating keeps it clear for longer, and the magnet ring snaps onto MagSafe accessories.</p><h3>Made to be carried</h3><ul><li>Cut for your exact phone model, with precise openings for cameras, buttons and ports.</li><li>Made with recycled and plant-based materials wherever we can, and shipped in a card box with no plastic.</li><li>Ordered the wrong model? We swap it free within 30 days.</li></ul><p>Designed in our studio. Personalised orders are printed by hand and ship in three working days.</p>','Crystal Clear MagSafe Case','Show off your phone colour. An anti-yellowing coating keeps it clear for longer, and the magnet ring snaps onto MagSafe accessories.','publish','open','closed','','crystal-clear-magsafe-case','','','2026-11-15 08:18:57','2026-11-15 08:18:57','',0,'http://localhost/sites/coverlore-phone-accessories/coverlore/product/crystal-clear-magsafe-case/',0,'product','',2),(17,1,'2026-11-15 08:18:52','2026-11-15 08:18:52','<p>Hand-drawn meadow flowers printed inside a clear case, so the design sits safely under the surface.</p><h3>Made to be carried</h3><ul><li>Cut for your exact phone model, with precise openings for cameras, buttons and ports.</li><li>Made with recycled and plant-based materials wherever we can, and shipped in a card box with no plastic.</li><li>Ordered the wrong model? We swap it free within 30 days.</li></ul><p>Designed in our studio. Personalised orders are printed by hand and ship in three working days.</p>','Pressed Petals Clear Case','Hand-drawn meadow flowers printed inside a clear case, so the design sits safely under the surface.','publish','open','closed','','pressed-petals-clear-case','','','2026-11-15 08:18:57','2026-11-15 08:18:57','',0,'http://localhost/sites/coverlore-phone-accessories/coverlore/product/pressed-petals-clear-case/',0,'product','',3),(18,1,'2026-11-15 08:18:52','2026-11-15 08:18:52','<p>Two layers, air-cushion corners and a sliding camera cover. Built for trails, worksites and toddlers.</p><h3>Made to be carried</h3><ul><li>Cut for your exact phone model, with precise openings for cameras, buttons and ports.</li><li>Made with recycled and plant-based materials wherever we can, and shipped in a card box with no plastic.</li><li>Ordered the wrong model? We swap it free within 30 days.</li></ul><p>Designed in our studio. Personalised orders are printed by hand and ship in three working days.</p>','Trailproof Rugged Case','Two layers, air-cushion corners and a sliding camera cover. Built for trails, worksites and toddlers.','publish','open','closed','','trailproof-rugged-case','','','2026-11-15 08:18:57','2026-11-15 08:18:57','',0,'http://localhost/sites/coverlore-phone-accessories/coverlore/product/trailproof-rugged-case/',0,'product','',2),(19,1,'2026-11-15 08:18:52','2026-11-15 08:18:52','<p>Chunky colour-pop bumpers soak up knocks while the slim back stays pocketable.</p><h3>Made to be carried</h3><ul><li>Cut for your exact phone model, with precise openings for cameras, buttons and ports.</li><li>Made with recycled and plant-based materials wherever we can, and shipped in a card box with no plastic.</li><li>Ordered the wrong model? We swap it free within 30 days.</li></ul><p>Designed in our studio. Personalised orders are printed by hand and ship in three working days.</p>','Bumper Shield Case','Chunky colour-pop bumpers soak up knocks while the slim back stays pocketable.','publish','open','closed','','bumper-shield-case','','','2026-11-15 08:18:57','2026-11-15 08:18:57','',0,'http://localhost/sites/coverlore-phone-accessories/coverlore/product/bumper-shield-case/',0,'product','',3),(20,1,'2026-11-15 08:18:52','2026-11-15 08:18:52','<p>Your initials set in our serif or script, printed in our studio and shipped in three working days. Personalisation is included in the price.</p><h3>Made to be carried</h3><ul><li>Cut for your exact phone model, with precise openings for cameras, buttons and ports.</li><li>Made with recycled and plant-based materials wherever we can, and shipped in a card box with no plastic.</li><li>Ordered the wrong model? We swap it free within 30 days.</li></ul><p>Designed in our studio. Personalised orders are printed by hand and ship in three working days.</p>','Monogram Case','Your initials set in our serif or script, printed in our studio and shipped in three working days. Personalisation is included in the price.','publish','open','closed','','monogram-case','','','2026-11-15 08:18:58','2026-11-15 08:18:58','',0,'http://localhost/sites/coverlore-phone-accessories/coverlore/product/monogram-case/',0,'product','',2),(21,1,'2026-11-15 08:18:53','2026-11-15 08:18:53','<p>Your favourite photo, printed edge to edge. After checkout we email you a link to upload it and send a proof before we print.</p><h3>Made to be carried</h3><ul><li>Cut for your exact phone model, with precise openings for cameras, buttons and ports.</li><li>Made with recycled and plant-based materials wherever we can, and shipped in a card box with no plastic.</li><li>Ordered the wrong model? We swap it free within 30 days.</li></ul><p>Designed in our studio. Personalised orders are printed by hand and ship in three working days.</p>','Photo Print Case','Your favourite photo, printed edge to edge. After checkout we email you a link to upload it and send a proof before we print.','publish','open','closed','','photo-print-case','','','2026-11-15 08:18:58','2026-11-15 08:18:58','',0,'http://localhost/sites/coverlore-phone-accessories/coverlore/product/photo-print-case/',0,'product','',3),(22,1,'2026-11-15 08:18:53','2026-11-15 08:18:53','<p>Your name in flowing script on an anti-yellowing clear case. Choose the name at checkout.</p><h3>Made to be carried</h3><ul><li>Cut for your exact phone model, with precise openings for cameras, buttons and ports.</li><li>Made with recycled and plant-based materials wherever we can, and shipped in a card box with no plastic.</li><li>Ordered the wrong model? We swap it free within 30 days.</li></ul><p>Designed in our studio. Personalised orders are printed by hand and ship in three working days.</p>','Name Script Clear Case','Your name in flowing script on an anti-yellowing clear case. Choose the name at checkout.','publish','open','closed','','name-script-clear-case','','','2026-11-15 08:18:58','2026-11-15 08:18:58','',0,'http://localhost/sites/coverlore-phone-accessories/coverlore/product/name-script-clear-case/',0,'product','',2),(23,1,'2026-11-15 08:18:53','2026-11-15 08:18:53','<p>Holds three cards and snaps onto any MagSafe or Coverlore magnetic case. A thumb cut-out pushes cards out easily.</p><h3>Made to be carried</h3><ul><li>Cut for your exact phone model, with precise openings for cameras, buttons and ports.</li><li>Made with recycled and plant-based materials wherever we can, and shipped in a card box with no plastic.</li><li>Ordered the wrong model? We swap it free within 30 days.</li></ul><p>Designed in our studio. Personalised orders are printed by hand and ship in three working days.</p>','MagSafe Card Wallet','Holds three cards and snaps onto any MagSafe or Coverlore magnetic case. A thumb cut-out pushes cards out easily.','publish','open','closed','','magsafe-card-wallet','','','2026-11-15 08:18:58','2026-11-15 08:18:58','',0,'http://localhost/sites/coverlore-phone-accessories/coverlore/product/magsafe-card-wallet/',0,'product','',3),(24,1,'2026-11-15 08:18:53','2026-11-15 08:18:53','<p>A book-style folio with three card slots, a cash pocket and a cover that folds into a stand. We emboss your initials for free.</p><h3>Made to be carried</h3><ul><li>Cut for your exact phone model, with precise openings for cameras, buttons and ports.</li><li>Made with recycled and plant-based materials wherever we can, and shipped in a card box with no plastic.</li><li>Ordered the wrong model? We swap it free within 30 days.</li></ul><p>Designed in our studio. Personalised orders are printed by hand and ship in three working days.</p>','Vegan Leather Folio','A book-style folio with three card slots, a cash pocket and a cover that folds into a stand. We emboss your initials for free.','publish','open','closed','','vegan-leather-folio','','','2026-11-15 08:18:58','2026-11-15 08:18:58','',0,'http://localhost/sites/coverlore-phone-accessories/coverlore/product/vegan-leather-folio/',0,'product','',2),(25,1,'2026-11-15 08:18:53','2026-11-15 08:18:53','<p>A wrist loop and a detachable chain link that clip into the lanyard tab of any Coverlore case, or any case with a strap hole.</p><h3>Made to be carried</h3><ul><li>Cut for your exact phone model, with precise openings for cameras, buttons and ports.</li><li>Made with recycled and plant-based materials wherever we can, and shipped in a card box with no plastic.</li><li>Ordered the wrong model? We swap it free within 30 days.</li></ul><p>Designed in our studio. Personalised orders are printed by hand and ship in three working days.</p>','Loop & Link Strap Set','A wrist loop and a detachable chain link that clip into the lanyard tab of any Coverlore case, or any case with a strap hole.','publish','open','closed','','loop-and-link-strap-set','','','2026-11-15 08:18:59','2026-11-15 08:18:59','',0,'http://localhost/sites/coverlore-phone-accessories/coverlore/product/loop-and-link-strap-set/',0,'product','',3),(26,1,'2026-11-15 08:18:54','2026-11-15 08:18:54','<p>A short beaded charm spelling a name or word of up to 8 letters. Strung by hand in our studio.</p><h3>Made to be carried</h3><ul><li>Cut for your exact phone model, with precise openings for cameras, buttons and ports.</li><li>Made with recycled and plant-based materials wherever we can, and shipped in a card box with no plastic.</li><li>Ordered the wrong model? We swap it free within 30 days.</li></ul><p>Designed in our studio. Personalised orders are printed by hand and ship in three working days.</p>','Letter Bead Charm','A short beaded charm spelling a name or word of up to 8 letters. Strung by hand in our studio.','publish','open','closed','','letter-bead-charm','','','2026-11-15 08:18:59','2026-11-15 08:18:59','',0,'http://localhost/sites/coverlore-phone-accessories/coverlore/product/letter-bead-charm/',0,'product','',2),(27,1,'2026-11-15 08:18:54','2026-11-15 08:18:54','<p>An adjustable braided cord that turns your phone into a hands-free crossbody bag.</p><h3>Made to be carried</h3><ul><li>Cut for your exact phone model, with precise openings for cameras, buttons and ports.</li><li>Made with recycled and plant-based materials wherever we can, and shipped in a card box with no plastic.</li><li>Ordered the wrong model? We swap it free within 30 days.</li></ul><p>Designed in our studio. Personalised orders are printed by hand and ship in three working days.</p>','Crossbody Cord','An adjustable braided cord that turns your phone into a hands-free crossbody bag.','publish','open','closed','','crossbody-cord','','','2026-11-15 08:18:59','2026-11-15 08:18:59','',0,'http://localhost/sites/coverlore-phone-accessories/coverlore/product/crossbody-cord/',0,'product','',3),(28,1,'2026-11-15 08:18:54','2026-11-15 08:18:54','<p>A Qi2-certified magnetic charging puck that snaps into place and charges at up to 15W. USB-C cable included.</p><h3>Made to be carried</h3><ul><li>Cut for your exact phone model, with precise openings for cameras, buttons and ports.</li><li>Made with recycled and plant-based materials wherever we can, and shipped in a card box with no plastic.</li><li>Ordered the wrong model? We swap it free within 30 days.</li></ul><p>Designed in our studio. Personalised orders are printed by hand and ship in three working days.</p>','Orbit MagSafe Charger (15W)','A Qi2-certified magnetic charging puck that snaps into place and charges at up to 15W. USB-C cable included.','publish','open','closed','','orbit-magsafe-charger','','','2026-11-15 08:18:54','2026-11-15 08:18:54','',0,'http://localhost/sites/coverlore-phone-accessories/coverlore/product/orbit-magsafe-charger/',0,'product','',0),(29,1,'2026-11-15 08:18:54','2026-11-15 08:18:54','<p>A magnetic finger ring that doubles as a landscape or portrait stand. Pop it off before you charge.</p><h3>Made to be carried</h3><ul><li>Cut for your exact phone model, with precise openings for cameras, buttons and ports.</li><li>Made with recycled and plant-based materials wherever we can, and shipped in a card box with no plastic.</li><li>Ordered the wrong model? We swap it free within 30 days.</li></ul><p>Designed in our studio. Personalised orders are printed by hand and ship in three working days.</p>','Ring Grip Stand','A magnetic finger ring that doubles as a landscape or portrait stand. Pop it off before you charge.','publish','open','closed','','ring-grip-stand','','','2026-11-15 08:18:54','2026-11-15 08:18:54','',0,'http://localhost/sites/coverlore-phone-accessories/coverlore/product/ring-grip-stand/',0,'product','',0),(30,1,'2026-11-15 08:18:54','2026-11-15 08:18:54','<p>Two tempered-glass protectors with an alignment frame, so they go on straight and bubble-free first time.</p><h3>Made to be carried</h3><ul><li>Cut for your exact phone model, with precise openings for cameras, buttons and ports.</li><li>Made with recycled and plant-based materials wherever we can, and shipped in a card box with no plastic.</li><li>Ordered the wrong model? We swap it free within 30 days.</li></ul><p>Designed in our studio. Personalised orders are printed by hand and ship in three working days.</p>','Clear Glass Screen Protector (2 pack)','Two tempered-glass protectors with an alignment frame, so they go on straight and bubble-free first time.','publish','open','closed','','clear-glass-screen-protector','','','2026-11-15 08:18:54','2026-11-15 08:18:54','',0,'http://localhost/sites/coverlore-phone-accessories/coverlore/product/clear-glass-screen-protector/',0,'product','',0),(31,1,'2026-11-15 08:18:55','2026-11-15 08:18:55','<p>Looks clear head-on and dark from the side, so your messages stay yours on the train.</p><h3>Made to be carried</h3><ul><li>Cut for your exact phone model, with precise openings for cameras, buttons and ports.</li><li>Made with recycled and plant-based materials wherever we can, and shipped in a card box with no plastic.</li><li>Ordered the wrong model? We swap it free within 30 days.</li></ul><p>Designed in our studio. Personalised orders are printed by hand and ship in three working days.</p>','Privacy Glass Screen Protector','Looks clear head-on and dark from the side, so your messages stay yours on the train.','publish','open','closed','','privacy-glass-screen-protector','','','2026-11-15 08:18:55','2026-11-15 08:18:55','',0,'http://localhost/sites/coverlore-phone-accessories/coverlore/product/privacy-glass-screen-protector/',0,'product','',0),(32,1,'2026-11-15 08:18:55','2026-11-15 08:18:55','<p>Change phones within two years and swap your Coverlore case for a new one in the same design, free. Send the old case back and we recycle it.</p><h3>Made to be carried</h3><ul><li>Cut for your exact phone model, with precise openings for cameras, buttons and ports.</li><li>Made with recycled and plant-based materials wherever we can, and shipped in a card box with no plastic.</li><li>Ordered the wrong model? We swap it free within 30 days.</li></ul><p>Designed in our studio. Personalised orders are printed by hand and ship in three working days.</p>','Upgrade Pass (2 years)','Change phones within two years and swap your Coverlore case for a new one in the same design, free. Send the old case back and we recycle it.','publish','open','closed','','upgrade-pass','','','2026-11-15 08:18:55','2026-11-15 08:18:55','',0,'http://localhost/sites/coverlore-phone-accessories/coverlore/product/upgrade-pass/',0,'product','',0),(33,1,'2026-11-15 08:18:59','2026-11-15 08:18:59','','Home','','publish','closed','closed','','home','','','2026-11-15 08:18:59','2026-11-15 08:18:59','',0,'http://localhost/sites/coverlore-phone-accessories/coverlore/home/',0,'page','',0),(34,1,'2026-11-15 08:18:59','2026-11-15 08:18:59','','Book a Free Custom Phone Case Design Session','','publish','closed','closed','','case-studio','','','2026-11-15 08:18:59','2026-11-15 08:18:59','',0,'http://localhost/sites/coverlore-phone-accessories/coverlore/case-studio/',0,'page','',0),(35,1,'2026-11-15 08:18:59','2026-11-15 08:18:59','','Custom Phone Case Prices & the Upgrade Pass','','publish','closed','closed','','phone-case-prices','','','2026-11-15 08:18:59','2026-11-15 08:18:59','',0,'http://localhost/sites/coverlore-phone-accessories/coverlore/phone-case-prices/',0,'page','',0),(36,1,'2026-11-15 08:18:59','2026-11-15 08:18:59','','Phone Case Reviews from Real Customers','','publish','closed','closed','','phone-case-reviews','','','2026-11-15 08:18:59','2026-11-15 08:18:59','',0,'http://localhost/sites/coverlore-phone-accessories/coverlore/phone-case-reviews/',0,'page','',0),(37,1,'2026-11-15 08:18:59','2026-11-15 08:18:59','','Compare Phone Cases Side by Side','','publish','closed','closed','','compare-phone-cases','','','2026-11-15 08:18:59','2026-11-15 08:18:59','',0,'http://localhost/sites/coverlore-phone-accessories/coverlore/compare-phone-cases/',0,'page','',0),(38,1,'2026-11-15 08:18:59','2026-11-15 08:18:59','','Track Your Order','','publish','closed','closed','','track-order','','','2026-11-15 08:18:59','2026-11-15 08:18:59','',0,'http://localhost/sites/coverlore-phone-accessories/coverlore/track-order/',0,'page','',0),(39,1,'2026-11-15 08:18:59','2026-11-15 08:18:59','<!-- wp:paragraph {\"className\":\"lede\"} --><p class=\"lede\">A case should fit perfectly, last for years and be easy to send back if it is not right. These are the promises we make on every Coverlore order.</p><!-- /wp:paragraph --><!-- wp:heading --><h2>Perfect fit, or a free swap</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Ordered the wrong model or changed your mind about the colour? Tell us within 30 days and we send the right case free. Personalised cases are included.</p><!-- /wp:paragraph --><!-- wp:heading --><h2>One-year wear warranty</h2><!-- /wp:heading --><!-- wp:paragraph --><p>If a seam lifts, a print peels or a magnet weakens with normal use in the first year, we replace the case. No receipts needed.</p><!-- /wp:paragraph --><!-- wp:heading --><h2>30-day returns</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Return anything unused within 30 days for a full refund. We email a free return label.</p><!-- /wp:paragraph --><!-- wp:heading --><h2>Upgrade Pass and case recycling</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Changing phones? With the Upgrade Pass, swap your case for the same design in your new size, free. Without it, send any old case back and we recycle it and give you 15% off your next one.</p><!-- /wp:paragraph --><!-- wp:heading --><h2>Honest materials</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Every product page lists what the case is made of and how much is recycled. If we cannot document a figure, we do not print it.</p><!-- /wp:paragraph -->','The Coverlore Promise: Fit, Returns & Warranty','','publish','closed','closed','','coverlore-promise','','','2026-11-15 08:18:59','2026-11-15 08:18:59','',0,'http://localhost/sites/coverlore-phone-accessories/coverlore/coverlore-promise/',0,'page','',0),(40,1,'2026-11-15 08:18:59','2026-11-15 08:18:59','','Journal','','publish','closed','closed','','journal','','','2026-11-15 08:18:59','2026-11-15 08:18:59','',0,'http://localhost/sites/coverlore-phone-accessories/coverlore/journal/',0,'page','',0),(41,1,'2026-11-15 08:19:00','2026-11-15 08:19:00','<!-- wp:paragraph --><p>Phones in the same family can differ by a millimetre or two, and a camera bump that is slightly larger is enough to stop a case fitting. Check before you order.</p><!-- /wp:paragraph --><!-- wp:heading --><h2>On an iPhone</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Open Settings, then General, then About. The Model Name line shows exactly which iPhone you have.</p><!-- /wp:paragraph --><!-- wp:heading --><h2>On Android</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Open Settings, then About phone. Samsung lists the model name at the top, and Pixel shows it under Device name or Model.</p><!-- /wp:paragraph --><!-- wp:paragraph --><p>Still not sure? Book a free Case Studio call and we will check it with you.</p><!-- /wp:paragraph -->','How to Find Your Exact Phone Model in 10 Seconds','Cases are cut to the millimetre, so “iPhone 16” and “iPhone 16 Pro” are not the same. Here is how to check yours.','publish','open','open','','find-your-phone-model','','','2026-11-15 08:19:00','2026-11-15 08:19:00','',0,'http://localhost/sites/coverlore-phone-accessories/coverlore/find-your-phone-model/',0,'post','',0),(42,1,'2026-11-15 08:19:00','2026-11-15 08:19:00','<!-- wp:paragraph --><p>Most clear cases are made of TPU, a soft plastic that slowly yellows when UV light and heat break down its molecules. Oils from your hands speed it up.</p><!-- /wp:paragraph --><!-- wp:heading --><h2>What we do differently</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Our clear cases use a stiffer polycarbonate back with an anti-yellowing coating, and only the bumper is soft TPU, so there is far less material to discolour.</p><!-- /wp:paragraph --><!-- wp:heading --><h2>How to help it last</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Keep it out of a hot car, and wipe it weekly with mild soap and water. Avoid alcohol wipes, which strip the coating.</p><!-- /wp:paragraph -->','Why Clear Cases Turn Yellow (and How Ours Stay Clear)','Sunlight, heat and skin oils all play a part. Here is what actually happens and what we do about it.','publish','open','open','','why-clear-cases-turn-yellow','','','2026-11-15 08:19:00','2026-11-15 08:19:00','',0,'http://localhost/sites/coverlore-phone-accessories/coverlore/why-clear-cases-turn-yellow/',0,'post','',0),(43,1,'2026-11-15 08:19:00','2026-11-15 08:19:00','<!-- wp:paragraph --><p>Take the case off the phone first. Mix a drop of washing-up liquid into warm water and wipe the case inside and out with a soft cloth.</p><!-- /wp:paragraph --><!-- wp:paragraph --><p>Use a soft toothbrush on the corners and button cut-outs, rinse, and let the case dry fully before putting it back on.</p><!-- /wp:paragraph --><!-- wp:heading --><h2>What to avoid</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Skip bleach, nail-polish remover and abrasive sponges. They dull soft-touch finishes and can lift printed designs.</p><!-- /wp:paragraph -->','How to Clean Your Phone Case Without Ruining It','Phones pick up a surprising amount of grime. A two-minute clean that is gentle on prints and soft-touch finishes.','publish','open','open','','how-to-clean-your-phone-case','','','2026-11-15 08:19:00','2026-11-15 08:19:00','',0,'http://localhost/sites/coverlore-phone-accessories/coverlore/how-to-clean-your-phone-case/',0,'post','',0),(44,1,'2026-11-15 08:19:00','2026-11-15 08:19:00','<!-- wp:paragraph -->\n<p>Welcome to WordPress. This is your first post. Edit or delete it, then start writing!</p>\n<!-- /wp:paragraph -->','Hello world!','','inherit','closed','closed','','1-revision-v1','','','2026-11-15 08:19:00','2026-11-15 08:19:00','',1,'http://localhost/sites/coverlore-phone-accessories/coverlore/?p=44',0,'revision','',0),(45,1,'2026-11-15 08:19:00','2026-11-15 08:19:00',' ','','','publish','closed','closed','','45','','','2026-11-15 08:19:00','2026-11-15 08:19:00','',0,'http://localhost/sites/coverlore-phone-accessories/coverlore/45/',0,'nav_menu_item','',0),(46,1,'2026-11-15 08:19:00','2026-11-15 08:19:00','','Prices','','publish','closed','closed','','prices','','','2026-11-15 08:19:00','2026-11-15 08:19:00','',0,'http://localhost/sites/coverlore-phone-accessories/coverlore/prices/',2,'nav_menu_item','',0),(47,1,'2026-11-15 08:19:00','2026-11-15 08:19:00','','Compare','','publish','closed','closed','','compare','','','2026-11-15 08:19:00','2026-11-15 08:19:00','',0,'http://localhost/sites/coverlore-phone-accessories/coverlore/compare/',3,'nav_menu_item','',0),(48,1,'2026-11-15 08:19:00','2026-11-15 08:19:00','','Reviews','','publish','closed','closed','','reviews','','','2026-11-15 08:19:00','2026-11-15 08:19:00','',0,'http://localhost/sites/coverlore-phone-accessories/coverlore/reviews/',4,'nav_menu_item','',0),(49,1,'2026-11-15 08:19:00','2026-11-15 08:19:00','','Case Studio','','publish','closed','closed','','case-studio','','','2026-11-15 08:19:00','2026-11-15 08:19:00','',0,'http://localhost/sites/coverlore-phone-accessories/coverlore/case-studio/',5,'nav_menu_item','',0),(50,1,'2026-11-15 08:19:00','2026-11-15 08:19:00',' ','','','publish','closed','closed','','50','','','2026-11-15 08:19:00','2026-11-15 08:19:00','',0,'http://localhost/sites/coverlore-phone-accessories/coverlore/50/',6,'nav_menu_item','',0),(51,1,'2026-11-15 08:19:00','2026-11-15 08:19:00',' ','','','publish','closed','closed','','51','','','2026-11-15 08:19:00','2026-11-15 08:19:00','',0,'http://localhost/sites/coverlore-phone-accessories/coverlore/51/',0,'nav_menu_item','',0),(52,1,'2026-11-15 08:19:00','2026-11-15 08:19:00',' ','','','publish','closed','closed','','52','','','2026-11-15 08:19:00','2026-11-15 08:19:00','',0,'http://localhost/sites/coverlore-phone-accessories/coverlore/52/',2,'nav_menu_item','',0),(53,1,'2026-11-15 08:19:00','2026-11-15 08:19:00',' ','','','publish','closed','closed','','53','','','2026-11-15 08:19:00','2026-11-15 08:19:00','',0,'http://localhost/sites/coverlore-phone-accessories/coverlore/53/',3,'nav_menu_item','',0),(54,1,'2026-11-15 08:19:00','2026-11-15 08:19:00',' ','','','publish','closed','closed','','54','','','2026-11-15 08:19:00','2026-11-15 08:19:00','',0,'http://localhost/sites/coverlore-phone-accessories/coverlore/54/',4,'nav_menu_item','',0),(55,1,'2026-11-15 08:19:00','2026-11-15 08:19:00',' ','','','publish','closed','closed','','55','','','2026-11-15 08:19:00','2026-11-15 08:19:00','',0,'http://localhost/sites/coverlore-phone-accessories/coverlore/55/',5,'nav_menu_item','',0),(56,1,'2026-11-15 08:19:00','2026-11-15 08:19:00',' ','','','publish','closed','closed','','56','','','2026-11-15 08:19:00','2026-11-15 08:19:00','',0,'http://localhost/sites/coverlore-phone-accessories/coverlore/56/',6,'nav_menu_item','',0),(57,1,'2026-11-15 08:19:00','2026-11-15 08:19:00',' ','','','publish','closed','closed','','57','','','2026-11-15 08:19:00','2026-11-15 08:19:00','',0,'http://localhost/sites/coverlore-phone-accessories/coverlore/57/',7,'nav_menu_item','',0),(58,1,'2026-11-15 08:19:00','2026-11-15 08:19:00','','Track your order','','publish','closed','closed','','track-your-order','','','2026-11-15 08:19:00','2026-11-15 08:19:00','',0,'http://localhost/sites/coverlore-phone-accessories/coverlore/track-your-order/',0,'nav_menu_item','',0),(59,1,'2026-11-15 08:19:01','2026-11-15 08:19:01','','Returns & warranty','','publish','closed','closed','','returns-warranty','','','2026-11-15 08:19:01','2026-11-15 08:19:01','',0,'http://localhost/sites/coverlore-phone-accessories/coverlore/returns-warranty/',2,'nav_menu_item','',0),(60,1,'2026-11-15 08:19:01','2026-11-15 08:19:01','','Book a design session','','publish','closed','closed','','book-a-design-session','','','2026-11-15 08:19:01','2026-11-15 08:19:01','',0,'http://localhost/sites/coverlore-phone-accessories/coverlore/book-a-design-session/',3,'nav_menu_item','',0),(61,1,'2026-11-15 08:19:01','2026-11-15 08:19:01','','Prices & Upgrade Pass','','publish','closed','closed','','prices-upgrade-pass','','','2026-11-15 08:19:01','2026-11-15 08:19:01','',0,'http://localhost/sites/coverlore-phone-accessories/coverlore/prices-upgrade-pass/',4,'nav_menu_item','',0),(62,1,'2026-11-15 08:19:01','2026-11-15 08:19:01',' ','','','publish','closed','closed','','62','','','2026-11-15 08:19:01','2026-11-15 08:19:01','',0,'http://localhost/sites/coverlore-phone-accessories/coverlore/62/',5,'nav_menu_item','',0),(63,1,'2026-11-15 08:42:10','0000-00-00 00:00:00','','Auto Draft','','auto-draft','open','open','','','','','2026-11-15 08:42:10','0000-00-00 00:00:00','',0,'http://localhost/sites/coverlore-phone-accessories/coverlore/?p=63',0,'post','',0),(64,1,'2026-11-15 08:57:32','2026-11-15 08:57:32','{\"version\": 3, \"isGlobalStylesUserThemeJSON\": true }','Custom Styles','','publish','closed','closed','','wp-global-styles-coverlore','','','2026-11-15 08:57:32','2026-11-15 08:57:32','',0,'http://localhost/sites/coverlore-phone-accessories/coverlore/wp-global-styles-coverlore/',0,'wp_global_styles','',0);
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
INSERT INTO `wp_term_relationships` VALUES (1,1,0),(12,16,0),(12,8,0),(12,2,0),(12,24,0),(12,25,0),(12,26,0),(12,27,0),(13,16,0),(13,8,0),(13,2,0),(13,24,0),(13,25,0),(13,26,0),(13,27,0),(14,16,0),(14,2,0),(14,24,0),(14,25,0),(14,26,0),(14,27,0),(15,17,0),(15,2,0),(15,24,0),(15,25,0),(15,26,0),(15,27,0),(16,17,0),(16,8,0),(16,2,0),(16,24,0),(16,25,0),(16,26,0),(16,27,0),(17,17,0),(17,2,0),(17,24,0),(17,25,0),(17,26,0),(17,27,0),(18,18,0),(18,8,0),(18,2,0),(18,24,0),(18,25,0),(18,26,0),(18,27,0),(19,18,0),(19,2,0),(19,24,0),(19,25,0),(19,26,0),(19,27,0),(20,19,0),(20,8,0),(20,2,0),(20,24,0),(20,25,0),(20,26,0),(20,27,0),(21,19,0),(21,2,0),(21,24,0),(21,25,0),(21,26,0),(21,27,0),(22,19,0),(22,2,0),(22,24,0),(22,25,0),(22,26,0),(22,27,0),(23,20,0),(23,2,0),(24,20,0),(24,2,0),(24,24,0),(24,25,0),(24,26,0),(24,27,0),(25,21,0),(25,8,0),(25,2,0),(26,21,0),(26,2,0),(27,21,0),(27,2,0),(28,22,0),(28,2,0),(29,22,0),(29,2,0),(30,23,0),(30,2,0),(30,24,0),(30,25,0),(30,26,0),(30,27,0),(31,23,0),(31,2,0),(31,24,0),(31,25,0),(32,19,0),(32,7,0),(32,2,0),(12,14,0),(13,13,0),(15,14,0),(14,13,0),(17,13,0),(16,14,0),(18,14,0),(19,14,0),(22,14,0),(20,14,0),(21,13,0),(23,14,0),(25,14,0),(24,13,0),(26,14,0),(41,1,0),(27,13,0),(42,1,0),(43,1,0),(45,28,0),(46,28,0),(47,28,0),(48,28,0),(49,28,0),(50,28,0),(51,29,0),(52,29,0),(53,29,0),(54,29,0),(55,29,0),(56,29,0),(57,29,0),(58,30,0),(59,30,0),(60,30,0),(61,30,0),(62,30,0),(64,31,0);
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
) ENGINE=MyISAM AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_term_taxonomy`
--

LOCK TABLES `wp_term_taxonomy` WRITE;
/*!40000 ALTER TABLE `wp_term_taxonomy` DISABLE KEYS */;
INSERT INTO `wp_term_taxonomy` VALUES (1,1,'category','',0,3),(2,2,'product_type','',0,21),(3,3,'product_type','',0,0),(4,4,'product_type','',0,0),(5,5,'product_type','',0,0),(6,6,'product_visibility','',0,0),(7,7,'product_visibility','',0,1),(8,8,'product_visibility','',0,6),(9,9,'product_visibility','',0,0),(10,10,'product_visibility','',0,0),(11,11,'product_visibility','',0,0),(12,12,'product_visibility','',0,0),(13,13,'product_visibility','',0,6),(14,14,'product_visibility','',0,10),(15,15,'product_cat','',0,0),(16,16,'product_cat','Protective phone cases for everyday life: soft-touch, drop-tested to 10 ft and made with recycled materials, in colours you will want to show off.',0,3),(17,17,'product_cat','Slim phone cases and anti-yellowing clear cases that add almost no bulk but still guard corners, cameras and screens.',0,3),(18,18,'product_cat','Rugged phone cases drop-tested up to 20 ft, with raised camera lips and grippy sides for hikes, building sites and busy hands.',0,2),(19,19,'product_cat','Custom phone cases with your initials, name or a favourite photo. Personalised in our studio and shipped in three working days.',0,4),(20,20,'product_cat','MagSafe card wallets and vegan leather folio cases that carry your cards, cash and ID with your phone.',0,2),(21,21,'product_cat','Phone straps, crossbody cords and beaded phone charms that clip into any Coverlore case.',0,3),(22,22,'product_cat','MagSafe and Qi2 wireless chargers, magnetic grips and stands that work through every Coverlore magnetic case.',0,2),(23,23,'product_cat','Tempered-glass and privacy screen protectors with an alignment frame, so they go on straight and bubble-free first time.',0,2),(24,24,'cl_device','iPhone 16 Pro cases, MagSafe accessories and screen protectors, cut for the camera control button and the larger camera ring.',0,14),(25,25,'cl_device','iPhone 16 cases in slim, everyday and rugged styles, plus MagSafe wallets, grips and tempered-glass screen protectors.',0,14),(26,26,'cl_device','Samsung Galaxy S25 cases with raised camera lips, Qi2-ready magnetic rings and custom monogram designs.',0,13),(27,27,'cl_device','Google Pixel 9 cases shaped around the camera bar, with clear, printed and personalised options.',0,13),(28,28,'nav_menu','',0,6),(29,29,'nav_menu','',0,7),(30,30,'nav_menu','',0,5),(31,31,'wp_theme','',0,1);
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
) ENGINE=MyISAM AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_termmeta`
--

LOCK TABLES `wp_termmeta` WRITE;
/*!40000 ALTER TABLE `wp_termmeta` DISABLE KEYS */;
INSERT INTO `wp_termmeta` VALUES (1,16,'order','0'),(2,17,'order','0'),(3,18,'order','0'),(4,19,'order','0'),(5,20,'order','0'),(6,21,'order','0'),(7,22,'order','0'),(8,23,'order','0'),(9,16,'product_count_product_cat','3'),(10,17,'product_count_product_cat','3'),(11,18,'product_count_product_cat','2'),(12,19,'product_count_product_cat','3'),(13,20,'product_count_product_cat','2'),(14,21,'product_count_product_cat','3'),(15,22,'product_count_product_cat','2'),(16,23,'product_count_product_cat','2');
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
) ENGINE=MyISAM AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_terms`
--

LOCK TABLES `wp_terms` WRITE;
/*!40000 ALTER TABLE `wp_terms` DISABLE KEYS */;
INSERT INTO `wp_terms` VALUES (1,'Uncategorized','uncategorized',0),(2,'simple','simple',0),(3,'grouped','grouped',0),(4,'variable','variable',0),(5,'external','external',0),(6,'exclude-from-search','exclude-from-search',0),(7,'exclude-from-catalog','exclude-from-catalog',0),(8,'featured','featured',0),(9,'outofstock','outofstock',0),(10,'rated-1','rated-1',0),(11,'rated-2','rated-2',0),(12,'rated-3','rated-3',0),(13,'rated-4','rated-4',0),(14,'rated-5','rated-5',0),(15,'Uncategorized','uncategorized',0),(16,'Everyday cases','everyday-cases',0),(17,'Slim &amp; clear','slim-clear',0),(18,'Rugged cases','rugged-cases',0),(19,'Make it your own','custom-cases',0),(20,'Wallets &amp; folios','wallets-folios',0),(21,'Straps &amp; charms','straps-charms',0),(22,'Chargers &amp; MagSafe','chargers-magsafe',0),(23,'Screen protection','screen-protection',0),(24,'iPhone 16 Pro','iphone-16-pro',0),(25,'iPhone 16','iphone-16',0),(26,'Samsung Galaxy S25','galaxy-s25',0),(27,'Google Pixel 9','pixel-9',0),(28,'Coverlore primary','coverlore-primary',0),(29,'Coverlore footer shop','coverlore-footer-shop',0),(30,'Coverlore footer help','coverlore-footer-help',0),(31,'coverlore','coverlore',0);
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
) ENGINE=MyISAM AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_usermeta`
--

LOCK TABLES `wp_usermeta` WRITE;
/*!40000 ALTER TABLE `wp_usermeta` DISABLE KEYS */;
INSERT INTO `wp_usermeta` VALUES (1,1,'nickname','shashi'),(2,1,'first_name',''),(3,1,'last_name',''),(4,1,'description',''),(5,1,'rich_editing','true'),(6,1,'syntax_highlighting','true'),(7,1,'infinite_scrolling','true'),(8,1,'comment_shortcuts','false'),(9,1,'admin_color','modern'),(10,1,'use_ssl','0'),(11,1,'show_admin_bar_front','true'),(12,1,'locale',''),(13,1,'wp_capabilities','a:1:{s:13:\"administrator\";b:1;}'),(14,1,'wp_user_level','10'),(15,1,'dismissed_wp_pointers',''),(16,1,'show_welcome_panel','1'),(17,1,'session_tokens','a:3:{s:64:\"2b664f95ddb9db16382819ae4c664d808e9e6adf48d2787b025e68ac79f89b1f\";a:4:{s:10:\"expiration\";i:1794904771;s:2:\"ip\";s:3:\"::1\";s:2:\"ua\";s:81:\"Mozilla/5.0 (Windows NT; Windows NT 10.0; en-IN) WindowsPowerShell/5.1.26100.9818\";s:5:\"login\";i:1794731971;}s:64:\"9d73eb94b95947f5534648e0635aa60164a43267687c5798a4e5be0a88623af7\";a:4:{s:10:\"expiration\";i:1794904920;s:2:\"ip\";s:3:\"::1\";s:2:\"ua\";s:11:\"curl/8.22.0\";s:5:\"login\";i:1794732120;}s:64:\"d9c0f29a98a4f1e26cacd8532bc339f4e9a6ee1c708c0aadacffccb6832323fc\";a:4:{s:10:\"expiration\";i:1794905785;s:2:\"ip\";s:3:\"::1\";s:2:\"ua\";s:22:\"Mozilla/5.0 site-check\";s:5:\"login\";i:1794732985;}}'),(18,1,'wc_last_active','1794732985'),(20,1,'_woocommerce_persistent_cart_1','a:1:{s:4:\"cart\";a:0:{}}'),(22,1,'_woocommerce_tracks_anon_id','woo:P48vN58s+1iUyLoeVx5sBNFD'),(23,1,'wp_dashboard_quick_press_last_post_id','63'),(24,1,'nav_menu_recently_edited','30'),(25,1,'managenav-menuscolumnshidden','a:5:{i:0;s:11:\"link-target\";i:1;s:11:\"css-classes\";i:2;s:3:\"xfn\";i:3;s:11:\"description\";i:4;s:15:\"title-attribute\";}'),(26,1,'metaboxhidden_nav-menus','a:3:{i:0;s:21:\"add-post-type-product\";i:1;s:12:\"add-post_tag\";i:2;s:13:\"add-cl_device\";}'),(27,1,'meta-box-order_product','a:3:{s:4:\"side\";s:84:\"submitdiv,postimagediv,woocommerce-product-images,product_catdiv,tagsdiv-product_tag\";s:6:\"normal\";s:55:\"woocommerce-product-data,postcustom,slugdiv,postexcerpt\";s:8:\"advanced\";s:0:\"\";}');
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
INSERT INTO `wp_users` VALUES (1,'shashi','$wp$2y$10$CUc6eKHwt.MBOZ.fxxVHk.LM90cOgPJ2wRrshRzXVLPwHBRnXmWpG','shashi','admin@example.com','http://localhost/sites/coverlore-phone-accessories/coverlore','2026-11-15 08:01:35','',0,'shashi');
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
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_wc_admin_note_actions`
--

LOCK TABLES `wp_wc_admin_note_actions` WRITE;
/*!40000 ALTER TABLE `wp_wc_admin_note_actions` DISABLE KEYS */;
INSERT INTO `wp_wc_admin_note_actions` VALUES (1,1,'notify-refund-returns-page','Edit page','http://localhost/sites/coverlore-phone-accessories/coverlore/wp-admin/post.php?post=11&action=edit','actioned','',NULL,NULL);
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
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_wc_admin_notes`
--

LOCK TABLES `wp_wc_admin_notes` WRITE;
/*!40000 ALTER TABLE `wp_wc_admin_notes` DISABLE KEYS */;
INSERT INTO `wp_wc_admin_notes` VALUES (1,'wc-refund-returns-page','info','en_US','Setup a Refund and Returns Policy page to boost your store\'s credibility.','We have created a sample draft Refund and Returns Policy page for you. Please have a look and update it to fit your store.','{}','unactioned','woocommerce-core','2026-11-15 08:18:54',NULL,0,'plain','',0,0,'info');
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
INSERT INTO `wp_wc_category_lookup` VALUES (16,16),(17,17),(18,18),(19,19),(20,20),(21,21),(22,22),(23,23);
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
INSERT INTO `wp_wc_product_download_directories` VALUES (1,'file://C:/wamp64/www/sites/coverlore-phone-accessories/wp-content/uploads/woocommerce_uploads/',1),(2,'http://localhost/sites/coverlore-phone-accessories/coverlore/wp-content/uploads/woocommerce_uploads/',1);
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
INSERT INTO `wp_wc_product_meta_lookup` VALUES (12,'CL-EV-001','',0,0,38.0000,38.0000,0,80,'instock',1,5.00,520,'taxable',''),(13,'CL-EV-002','',0,0,42.0000,42.0000,0,80,'instock',3,4.33,344,'taxable',''),(14,'CL-EV-003','',0,0,44.0000,44.0000,0,80,'instock',2,4.00,128,'taxable',''),(15,'CL-SC-001','',0,0,32.0000,32.0000,0,80,'instock',1,5.00,212,'taxable',''),(16,'CL-SC-002','',0,0,36.0000,36.0000,0,80,'instock',2,4.50,401,'taxable',''),(17,'CL-SC-003','',0,0,46.0000,46.0000,0,80,'instock',3,4.00,163,'taxable',''),(18,'CL-RG-001','',0,0,52.0000,52.0000,0,80,'instock',1,5.00,287,'taxable',''),(19,'CL-RG-002','',0,0,48.0000,48.0000,0,4,'instock',3,4.67,96,'taxable',''),(20,'CL-CU-001','',0,0,46.0000,46.0000,0,80,'instock',2,4.50,412,'taxable',''),(21,'CL-CU-002','',0,0,54.0000,54.0000,0,80,'instock',3,4.33,230,'taxable',''),(22,'CL-CU-003','',0,0,44.0000,44.0000,0,80,'instock',2,4.50,151,'taxable',''),(23,'CL-WA-001','',0,0,34.0000,34.0000,0,80,'instock',3,4.67,266,'taxable',''),(24,'CL-WA-002','',0,0,58.0000,58.0000,0,80,'instock',2,4.00,88,'taxable',''),(25,'CL-ST-001','',0,0,29.0000,29.0000,0,80,'instock',3,4.67,190,'taxable',''),(26,'CL-ST-002','',0,0,18.0000,18.0000,0,80,'instock',2,4.50,205,'taxable',''),(27,'CL-ST-003','',0,0,32.0000,32.0000,0,80,'instock',3,4.33,74,'taxable',''),(28,'CL-PW-001','',0,0,45.0000,45.0000,0,80,'instock',0,0.00,0,'taxable',''),(29,'CL-PW-002','',0,0,22.0000,22.0000,0,80,'instock',0,0.00,0,'taxable',''),(30,'CL-SP-001','',0,0,24.0000,24.0000,0,80,'instock',0,0.00,0,'taxable',''),(31,'CL-SP-002','',0,0,29.0000,29.0000,0,80,'instock',0,0.00,0,'taxable',''),(32,'CL-PASS-1','',1,0,12.0000,12.0000,0,NULL,'instock',0,0.00,0,'taxable','');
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
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_woocommerce_sessions`
--

LOCK TABLES `wp_woocommerce_sessions` WRITE;
/*!40000 ALTER TABLE `wp_woocommerce_sessions` DISABLE KEYS */;
INSERT INTO `wp_woocommerce_sessions` VALUES (1,'1','a:1:{s:8:\"customer\";s:760:\"a:28:{s:2:\"id\";s:1:\"1\";s:13:\"date_modified\";s:0:\"\";s:10:\"first_name\";s:0:\"\";s:9:\"last_name\";s:0:\"\";s:7:\"company\";s:0:\"\";s:5:\"phone\";s:0:\"\";s:5:\"email\";s:17:\"admin@example.com\";s:7:\"address\";s:0:\"\";s:9:\"address_1\";s:0:\"\";s:9:\"address_2\";s:0:\"\";s:4:\"city\";s:0:\"\";s:5:\"state\";s:2:\"CA\";s:8:\"postcode\";s:0:\"\";s:7:\"country\";s:2:\"US\";s:19:\"shipping_first_name\";s:0:\"\";s:18:\"shipping_last_name\";s:0:\"\";s:16:\"shipping_company\";s:0:\"\";s:14:\"shipping_phone\";s:0:\"\";s:16:\"shipping_address\";s:0:\"\";s:18:\"shipping_address_1\";s:0:\"\";s:18:\"shipping_address_2\";s:0:\"\";s:13:\"shipping_city\";s:0:\"\";s:14:\"shipping_state\";s:2:\"CA\";s:17:\"shipping_postcode\";s:0:\"\";s:16:\"shipping_country\";s:2:\"US\";s:13:\"is_vat_exempt\";s:0:\"\";s:19:\"calculated_shipping\";s:0:\"\";s:9:\"meta_data\";a:0:{}}\";}',1795336779),(2,'t_0a79b932bd2a04a4e61f37a39efb9b','a:2:{s:11:\"cart_totals\";s:393:\"a:15:{s:8:\"subtotal\";s:2:\"12\";s:12:\"subtotal_tax\";d:0;s:14:\"shipping_total\";s:1:\"0\";s:12:\"shipping_tax\";d:0;s:14:\"shipping_taxes\";a:0:{}s:14:\"discount_total\";d:0;s:12:\"discount_tax\";d:0;s:19:\"cart_contents_total\";s:2:\"12\";s:17:\"cart_contents_tax\";i:0;s:19:\"cart_contents_taxes\";a:0:{}s:9:\"fee_total\";s:1:\"0\";s:7:\"fee_tax\";d:0;s:9:\"fee_taxes\";a:0:{}s:5:\"total\";s:5:\"12.00\";s:9:\"total_tax\";d:0;}\";s:4:\"cart\";s:410:\"a:1:{s:32:\"6364d3f0f495b6ab9dcf8d3b5c6e0b01\";a:11:{s:3:\"key\";s:32:\"6364d3f0f495b6ab9dcf8d3b5c6e0b01\";s:10:\"product_id\";i:32;s:12:\"variation_id\";i:0;s:9:\"variation\";a:0:{}s:8:\"quantity\";i:1;s:9:\"data_hash\";s:32:\"b5c1d5ca8bae6d4896cf1807cdf763f0\";s:13:\"line_tax_data\";a:2:{s:8:\"subtotal\";a:0:{}s:5:\"total\";a:0:{}}s:13:\"line_subtotal\";d:12;s:17:\"line_subtotal_tax\";d:0;s:10:\"line_total\";d:12;s:8:\"line_tax\";d:0;}}\";}',1794905764);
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
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_woocommerce_shipping_zone_methods`
--

LOCK TABLES `wp_woocommerce_shipping_zone_methods` WRITE;
/*!40000 ALTER TABLE `wp_woocommerce_shipping_zone_methods` DISABLE KEYS */;
INSERT INTO `wp_woocommerce_shipping_zone_methods` VALUES (0,1,'flat_rate',1,1),(0,2,'free_shipping',2,1);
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

-- Dump completed on 2026-11-19 22:14:14
