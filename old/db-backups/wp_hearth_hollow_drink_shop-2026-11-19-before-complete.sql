-- MySQL dump 10.13  Distrib 8.4.7, for Win64 (x86_64)
--
-- Host: localhost    Database: wp_hearth_hollow_drink_shop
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
) ENGINE=MyISAM AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_actionscheduler_actions`
--

LOCK TABLES `wp_actionscheduler_actions` WRITE;
/*!40000 ALTER TABLE `wp_actionscheduler_actions` DISABLE KEYS */;
INSERT INTO `wp_actionscheduler_actions` VALUES (7,'woocommerce_run_update_callback','complete','2026-11-15 15:53:56','2026-11-15 15:53:56',10,'{\"update_callback\":[\"Automattic\\\\WooCommerce\\\\Internal\\\\VariationGallery\\\\Migration\",\"run\"]}','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794758036;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794758036;}',1,1,'2026-11-15 15:53:57','2026-11-15 15:53:57',1,NULL),(8,'action_scheduler/migration_hook','complete','2026-11-15 15:54:56','2026-11-15 15:54:56',10,'[]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794758096;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794758096;}',2,1,'2026-11-15 15:57:32','2026-11-15 07:57:32',3,NULL),(9,'action_scheduler_run_recurring_actions_schedule_hook','pending','2026-11-16 03:00:00','2026-11-16 03:00:00',20,'[]','O:32:\"ActionScheduler_IntervalSchedule\":5:{s:22:\"\0*\0scheduled_timestamp\";i:1794798000;s:18:\"\0*\0first_timestamp\";i:1794798000;s:13:\"\0*\0recurrence\";i:86400;s:49:\"\0ActionScheduler_IntervalSchedule\0start_timestamp\";i:1794798000;s:53:\"\0ActionScheduler_IntervalSchedule\0interval_in_seconds\";i:86400;}',3,0,'0000-00-00 00:00:00','0000-00-00 00:00:00',0,NULL),(10,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 15:56:14','2026-11-15 07:56:14',10,'[24,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794758174;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794758174;}',1,1,'2026-11-15 15:57:32','2026-11-15 07:57:32',3,NULL),(11,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 15:56:19','2026-11-15 07:56:19',10,'[26,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794758179;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794758179;}',1,1,'2026-11-15 15:57:32','2026-11-15 07:57:32',3,NULL),(12,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 15:56:25','2026-11-15 07:56:25',10,'[28,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794758185;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794758185;}',1,1,'2026-11-15 15:57:32','2026-11-15 07:57:32',3,NULL),(13,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 15:56:30','2026-11-15 07:56:30',10,'[30,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794758190;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794758190;}',1,1,'2026-11-15 15:57:32','2026-11-15 07:57:32',3,NULL),(14,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 15:56:35','2026-11-15 07:56:35',10,'[32,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794758195;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794758195;}',1,1,'2026-11-15 15:57:32','2026-11-15 07:57:32',3,NULL),(15,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 15:56:41','2026-11-15 07:56:41',10,'[34,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794758201;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794758201;}',1,1,'2026-11-15 15:57:32','2026-11-15 07:57:32',3,NULL),(16,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 15:56:46','2026-11-15 07:56:46',10,'[36,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794758206;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794758206;}',1,1,'2026-11-15 15:57:32','2026-11-15 07:57:32',3,NULL),(17,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 15:56:52','2026-11-15 07:56:52',10,'[38,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794758212;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794758212;}',1,1,'2026-11-15 15:57:32','2026-11-15 07:57:32',3,NULL),(18,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 15:56:56','2026-11-15 07:56:56',10,'[40,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794758216;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794758216;}',1,1,'2026-11-15 15:57:32','2026-11-15 07:57:32',3,NULL),(19,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 15:56:58','2026-11-15 07:56:58',10,'[42,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794758218;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794758218;}',1,1,'2026-11-15 15:57:32','2026-11-15 07:57:32',3,NULL),(20,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 15:56:59','2026-11-15 07:56:59',10,'[44,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794758219;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794758219;}',1,1,'2026-11-15 15:57:32','2026-11-15 07:57:32',3,NULL),(21,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 15:57:04','2026-11-15 07:57:04',10,'[46,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794758224;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794758224;}',1,1,'2026-11-15 15:57:32','2026-11-15 07:57:32',3,NULL),(22,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 15:57:09','2026-11-15 07:57:09',10,'[48,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794758229;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794758229;}',1,1,'2026-11-15 15:57:32','2026-11-15 07:57:32',3,NULL),(23,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 15:57:13','2026-11-15 07:57:13',10,'[50,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794758233;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794758233;}',1,1,'2026-11-15 15:57:32','2026-11-15 07:57:32',3,NULL),(24,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 15:57:19','2026-11-15 07:57:19',10,'[52,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794758239;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794758239;}',1,1,'2026-11-15 15:57:32','2026-11-15 07:57:32',3,NULL),(25,'woocommerce_run_product_attribute_lookup_regeneration_callback','pending','2026-11-15 16:08:15','2026-11-15 08:08:15',10,'[]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794758895;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794758895;}',1,0,'0000-00-00 00:00:00','0000-00-00 00:00:00',0,NULL);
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
) ENGINE=MyISAM AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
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
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_actionscheduler_groups`
--

LOCK TABLES `wp_actionscheduler_groups` WRITE;
/*!40000 ALTER TABLE `wp_actionscheduler_groups` DISABLE KEYS */;
INSERT INTO `wp_actionscheduler_groups` VALUES (1,'woocommerce-db-updates'),(2,'action-scheduler-migration'),(3,'ActionScheduler');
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
) ENGINE=MyISAM AUTO_INCREMENT=54 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_actionscheduler_logs`
--

LOCK TABLES `wp_actionscheduler_logs` WRITE;
/*!40000 ALTER TABLE `wp_actionscheduler_logs` DISABLE KEYS */;
INSERT INTO `wp_actionscheduler_logs` VALUES (1,7,'action created','2026-11-15 15:53:56','2026-11-15 15:53:56'),(2,8,'action created','2026-11-15 15:53:56','2026-11-15 15:53:56'),(3,9,'action created','2026-11-15 15:53:56','2026-11-15 15:53:56'),(4,7,'action started via WP Cron','2026-11-15 15:53:56','2026-11-15 15:53:56'),(5,7,'action complete via WP Cron','2026-11-15 15:53:57','2026-11-15 15:53:57'),(6,10,'action created','2026-11-15 15:56:13','2026-11-15 07:56:13'),(7,11,'action created','2026-11-15 15:56:18','2026-11-15 07:56:18'),(8,12,'action created','2026-11-15 15:56:24','2026-11-15 07:56:24'),(9,13,'action created','2026-11-15 15:56:29','2026-11-15 07:56:29'),(10,14,'action created','2026-11-15 15:56:34','2026-11-15 07:56:34'),(11,15,'action created','2026-11-15 15:56:40','2026-11-15 07:56:40'),(12,16,'action created','2026-11-15 15:56:46','2026-11-15 07:56:46'),(13,17,'action created','2026-11-15 15:56:51','2026-11-15 07:56:51'),(14,18,'action created','2026-11-15 15:56:55','2026-11-15 07:56:55'),(15,19,'action created','2026-11-15 15:56:57','2026-11-15 07:56:57'),(16,20,'action created','2026-11-15 15:56:58','2026-11-15 07:56:58'),(17,21,'action created','2026-11-15 15:57:03','2026-11-15 07:57:03'),(18,22,'action created','2026-11-15 15:57:08','2026-11-15 07:57:08'),(19,23,'action created','2026-11-15 15:57:12','2026-11-15 07:57:12'),(20,24,'action created','2026-11-15 15:57:18','2026-11-15 07:57:18'),(21,8,'action started via WP Cron','2026-11-15 15:57:31','2026-11-15 07:57:31'),(22,8,'action complete via WP Cron','2026-11-15 15:57:32','2026-11-15 07:57:32'),(23,10,'action started via WP Cron','2026-11-15 15:57:32','2026-11-15 07:57:32'),(24,10,'action complete via WP Cron','2026-11-15 15:57:32','2026-11-15 07:57:32'),(25,11,'action started via WP Cron','2026-11-15 15:57:32','2026-11-15 07:57:32'),(26,11,'action complete via WP Cron','2026-11-15 15:57:32','2026-11-15 07:57:32'),(27,12,'action started via WP Cron','2026-11-15 15:57:32','2026-11-15 07:57:32'),(28,12,'action complete via WP Cron','2026-11-15 15:57:32','2026-11-15 07:57:32'),(29,13,'action started via WP Cron','2026-11-15 15:57:32','2026-11-15 07:57:32'),(30,13,'action complete via WP Cron','2026-11-15 15:57:32','2026-11-15 07:57:32'),(31,14,'action started via WP Cron','2026-11-15 15:57:32','2026-11-15 07:57:32'),(32,14,'action complete via WP Cron','2026-11-15 15:57:32','2026-11-15 07:57:32'),(33,15,'action started via WP Cron','2026-11-15 15:57:32','2026-11-15 07:57:32'),(34,15,'action complete via WP Cron','2026-11-15 15:57:32','2026-11-15 07:57:32'),(35,16,'action started via WP Cron','2026-11-15 15:57:32','2026-11-15 07:57:32'),(36,16,'action complete via WP Cron','2026-11-15 15:57:32','2026-11-15 07:57:32'),(37,17,'action started via WP Cron','2026-11-15 15:57:32','2026-11-15 07:57:32'),(38,17,'action complete via WP Cron','2026-11-15 15:57:32','2026-11-15 07:57:32'),(39,18,'action started via WP Cron','2026-11-15 15:57:32','2026-11-15 07:57:32'),(40,18,'action complete via WP Cron','2026-11-15 15:57:32','2026-11-15 07:57:32'),(41,19,'action started via WP Cron','2026-11-15 15:57:32','2026-11-15 07:57:32'),(42,19,'action complete via WP Cron','2026-11-15 15:57:32','2026-11-15 07:57:32'),(43,20,'action started via WP Cron','2026-11-15 15:57:32','2026-11-15 07:57:32'),(44,20,'action complete via WP Cron','2026-11-15 15:57:32','2026-11-15 07:57:32'),(45,21,'action started via WP Cron','2026-11-15 15:57:32','2026-11-15 07:57:32'),(46,21,'action complete via WP Cron','2026-11-15 15:57:32','2026-11-15 07:57:32'),(47,22,'action started via WP Cron','2026-11-15 15:57:32','2026-11-15 07:57:32'),(48,22,'action complete via WP Cron','2026-11-15 15:57:32','2026-11-15 07:57:32'),(49,23,'action started via WP Cron','2026-11-15 15:57:32','2026-11-15 07:57:32'),(50,23,'action complete via WP Cron','2026-11-15 15:57:32','2026-11-15 07:57:32'),(51,24,'action started via WP Cron','2026-11-15 15:57:32','2026-11-15 07:57:32'),(52,24,'action complete via WP Cron','2026-11-15 15:57:32','2026-11-15 07:57:32'),(53,25,'action created','2026-11-15 16:08:15','2026-11-15 08:08:15');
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
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_commentmeta`
--

LOCK TABLES `wp_commentmeta` WRITE;
/*!40000 ALTER TABLE `wp_commentmeta` DISABLE KEYS */;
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
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_comments`
--

LOCK TABLES `wp_comments` WRITE;
/*!40000 ALTER TABLE `wp_comments` DISABLE KEYS */;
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
) ENGINE=MyISAM AUTO_INCREMENT=438 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_options`
--

LOCK TABLES `wp_options` WRITE;
/*!40000 ALTER TABLE `wp_options` DISABLE KEYS */;
INSERT INTO `wp_options` VALUES (1,'cron','a:12:{i:1794758935;a:1:{s:26:\"action_scheduler_run_queue\";a:1:{s:32:\"0d04ed39571b55704c122d726248bbac\";a:3:{s:8:\"schedule\";s:12:\"every_minute\";s:4:\"args\";a:1:{i:0;s:7:\"WP Cron\";}s:8:\"interval\";i:60;}}}i:1794761579;a:1:{s:16:\"wp_version_check\";a:1:{s:32:\"40cd750bba9870f18aada2478b24840a\";a:3:{s:8:\"schedule\";s:10:\"twicedaily\";s:4:\"args\";a:0:{}s:8:\"interval\";i:43200;}}}i:1794761592;a:1:{s:34:\"wp_privacy_delete_old_export_files\";a:1:{s:32:\"40cd750bba9870f18aada2478b24840a\";a:3:{s:8:\"schedule\";s:6:\"hourly\";s:4:\"args\";a:0:{}s:8:\"interval\";i:3600;}}}i:1794761635;a:2:{s:20:\"jetpack_clean_nonces\";a:1:{s:32:\"40cd750bba9870f18aada2478b24840a\";a:3:{s:8:\"schedule\";s:6:\"hourly\";s:4:\"args\";a:0:{}s:8:\"interval\";i:3600;}}s:33:\"wc_admin_process_orders_milestone\";a:1:{s:32:\"40cd750bba9870f18aada2478b24840a\";a:3:{s:8:\"schedule\";s:6:\"hourly\";s:4:\"args\";a:0:{}s:8:\"interval\";i:3600;}}}i:1794763379;a:1:{s:17:\"wp_update_plugins\";a:1:{s:32:\"40cd750bba9870f18aada2478b24840a\";a:3:{s:8:\"schedule\";s:10:\"twicedaily\";s:4:\"args\";a:0:{}s:8:\"interval\";i:43200;}}}i:1794765179;a:1:{s:16:\"wp_update_themes\";a:1:{s:32:\"40cd750bba9870f18aada2478b24840a\";a:3:{s:8:\"schedule\";s:10:\"twicedaily\";s:4:\"args\";a:0:{}s:8:\"interval\";i:43200;}}}i:1794801812;a:1:{s:45:\"woocommerce_marketplace_cron_fetch_promotions\";a:1:{s:32:\"40cd750bba9870f18aada2478b24840a\";a:3:{s:8:\"schedule\";s:10:\"twicedaily\";s:4:\"args\";a:0:{}s:8:\"interval\";i:43200;}}}i:1794844387;a:1:{s:32:\"recovery_mode_clean_expired_keys\";a:1:{s:32:\"40cd750bba9870f18aada2478b24840a\";a:3:{s:8:\"schedule\";s:5:\"daily\";s:4:\"args\";a:0:{}s:8:\"interval\";i:86400;}}}i:1794844389;a:1:{s:30:\"wp_site_health_scheduled_check\";a:1:{s:32:\"40cd750bba9870f18aada2478b24840a\";a:3:{s:8:\"schedule\";s:6:\"weekly\";s:4:\"args\";a:0:{}s:8:\"interval\";i:604800;}}}i:1794844392;a:1:{s:41:\"wp_privacy_personal_data_cleanup_requests\";a:1:{s:32:\"40cd750bba9870f18aada2478b24840a\";a:3:{s:8:\"schedule\";s:5:\"daily\";s:4:\"args\";a:0:{}s:8:\"interval\";i:86400;}}}i:1794844435;a:1:{s:20:\"jetpack_v2_heartbeat\";a:1:{s:32:\"40cd750bba9870f18aada2478b24840a\";a:3:{s:8:\"schedule\";s:5:\"daily\";s:4:\"args\";a:0:{}s:8:\"interval\";i:86400;}}}s:7:\"version\";i:2;}','on'),(2,'siteurl','http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow','on'),(3,'home','http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow','on'),(4,'blogname','Hearth &amp; Hollow','on'),(5,'blogdescription','Artisan tea &amp; coffee, roasted and packed fresh each week','on'),(6,'users_can_register','0','on'),(7,'admin_email','admin@example.com','on'),(8,'start_of_week','1','on'),(9,'use_balanceTags','0','on'),(10,'use_smilies','1','on'),(11,'require_name_email','1','on'),(12,'comments_notify','1','on'),(13,'posts_per_rss','10','on'),(14,'rss_use_excerpt','0','on'),(15,'mailserver_url','mail.example.com','on'),(16,'mailserver_login','login@example.com','on'),(17,'mailserver_pass','','on'),(18,'mailserver_port','110','on'),(19,'default_category','1','on'),(20,'default_comment_status','open','on'),(21,'default_ping_status','open','on'),(22,'default_pingback_flag','0','on'),(23,'posts_per_page','10','on'),(24,'date_format','F j, Y','on'),(25,'time_format','g:i a','on'),(26,'links_updated_date_format','F j, Y g:i a','on'),(27,'comment_moderation','0','on'),(28,'moderation_notify','1','on'),(29,'permalink_structure','/%postname%/','on'),(30,'rewrite_rules','a:185:{s:24:\"^wc-auth/v([1]{1})/(.*)?\";s:63:\"index.php?wc-auth-version=$matches[1]&wc-auth-route=$matches[2]\";s:21:\"^wc/file/transient/?$\";s:33:\"index.php?wc-transient-file-name=\";s:24:\"^wc/file/transient/(.+)$\";s:44:\"index.php?wc-transient-file-name=$matches[1]\";s:22:\"^wc-api/v([1-3]{1})/?$\";s:51:\"index.php?wc-api-version=$matches[1]&wc-api-route=/\";s:24:\"^wc-api/v([1-3]{1})(.*)?\";s:61:\"index.php?wc-api-version=$matches[1]&wc-api-route=$matches[2]\";s:7:\"shop/?$\";s:27:\"index.php?post_type=product\";s:37:\"shop/feed/(feed|rdf|rss|rss2|atom)/?$\";s:44:\"index.php?post_type=product&feed=$matches[1]\";s:32:\"shop/(feed|rdf|rss|rss2|atom)/?$\";s:44:\"index.php?post_type=product&feed=$matches[1]\";s:24:\"shop/page/([0-9]{1,})/?$\";s:45:\"index.php?post_type=product&paged=$matches[1]\";s:11:\"^wp-json/?$\";s:22:\"index.php?rest_route=/\";s:14:\"^wp-json/(.*)?\";s:33:\"index.php?rest_route=/$matches[1]\";s:21:\"^index.php/wp-json/?$\";s:22:\"index.php?rest_route=/\";s:24:\"^index.php/wp-json/(.*)?\";s:33:\"index.php?rest_route=/$matches[1]\";s:17:\"^wp-sitemap\\.xml$\";s:23:\"index.php?sitemap=index\";s:17:\"^wp-sitemap\\.xsl$\";s:36:\"index.php?sitemap-stylesheet=sitemap\";s:23:\"^wp-sitemap-index\\.xsl$\";s:34:\"index.php?sitemap-stylesheet=index\";s:48:\"^wp-sitemap-([a-z]+?)-([a-z\\d_-]+?)-(\\d+?)\\.xml$\";s:75:\"index.php?sitemap=$matches[1]&sitemap-subtype=$matches[2]&paged=$matches[3]\";s:34:\"^wp-sitemap-([a-z]+?)-(\\d+?)\\.xml$\";s:47:\"index.php?sitemap=$matches[1]&paged=$matches[2]\";s:15:\"^checkout-link$\";s:28:\"index.php?checkout-link=true\";s:47:\"category/(.+?)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:52:\"index.php?category_name=$matches[1]&feed=$matches[2]\";s:42:\"category/(.+?)/(feed|rdf|rss|rss2|atom)/?$\";s:52:\"index.php?category_name=$matches[1]&feed=$matches[2]\";s:23:\"category/(.+?)/embed/?$\";s:46:\"index.php?category_name=$matches[1]&embed=true\";s:35:\"category/(.+?)/page/?([0-9]{1,})/?$\";s:53:\"index.php?category_name=$matches[1]&paged=$matches[2]\";s:43:\"category/(.+?)/wc/file/transient(/(.*))?/?$\";s:65:\"index.php?category_name=$matches[1]&wc/file/transient=$matches[3]\";s:32:\"category/(.+?)/wc-api(/(.*))?/?$\";s:54:\"index.php?category_name=$matches[1]&wc-api=$matches[3]\";s:17:\"category/(.+?)/?$\";s:35:\"index.php?category_name=$matches[1]\";s:44:\"tag/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:42:\"index.php?tag=$matches[1]&feed=$matches[2]\";s:39:\"tag/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:42:\"index.php?tag=$matches[1]&feed=$matches[2]\";s:20:\"tag/([^/]+)/embed/?$\";s:36:\"index.php?tag=$matches[1]&embed=true\";s:32:\"tag/([^/]+)/page/?([0-9]{1,})/?$\";s:43:\"index.php?tag=$matches[1]&paged=$matches[2]\";s:40:\"tag/([^/]+)/wc/file/transient(/(.*))?/?$\";s:55:\"index.php?tag=$matches[1]&wc/file/transient=$matches[3]\";s:29:\"tag/([^/]+)/wc-api(/(.*))?/?$\";s:44:\"index.php?tag=$matches[1]&wc-api=$matches[3]\";s:14:\"tag/([^/]+)/?$\";s:25:\"index.php?tag=$matches[1]\";s:45:\"type/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:50:\"index.php?post_format=$matches[1]&feed=$matches[2]\";s:40:\"type/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:50:\"index.php?post_format=$matches[1]&feed=$matches[2]\";s:21:\"type/([^/]+)/embed/?$\";s:44:\"index.php?post_format=$matches[1]&embed=true\";s:33:\"type/([^/]+)/page/?([0-9]{1,})/?$\";s:51:\"index.php?post_format=$matches[1]&paged=$matches[2]\";s:15:\"type/([^/]+)/?$\";s:33:\"index.php?post_format=$matches[1]\";s:44:\"brand/(.+?)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:52:\"index.php?product_brand=$matches[1]&feed=$matches[2]\";s:39:\"brand/(.+?)/(feed|rdf|rss|rss2|atom)/?$\";s:52:\"index.php?product_brand=$matches[1]&feed=$matches[2]\";s:20:\"brand/(.+?)/embed/?$\";s:46:\"index.php?product_brand=$matches[1]&embed=true\";s:32:\"brand/(.+?)/page/?([0-9]{1,})/?$\";s:53:\"index.php?product_brand=$matches[1]&paged=$matches[2]\";s:14:\"brand/(.+?)/?$\";s:35:\"index.php?product_brand=$matches[1]\";s:55:\"product-category/(.+?)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:50:\"index.php?product_cat=$matches[1]&feed=$matches[2]\";s:50:\"product-category/(.+?)/(feed|rdf|rss|rss2|atom)/?$\";s:50:\"index.php?product_cat=$matches[1]&feed=$matches[2]\";s:31:\"product-category/(.+?)/embed/?$\";s:44:\"index.php?product_cat=$matches[1]&embed=true\";s:43:\"product-category/(.+?)/page/?([0-9]{1,})/?$\";s:51:\"index.php?product_cat=$matches[1]&paged=$matches[2]\";s:25:\"product-category/(.+?)/?$\";s:33:\"index.php?product_cat=$matches[1]\";s:52:\"product-tag/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:50:\"index.php?product_tag=$matches[1]&feed=$matches[2]\";s:47:\"product-tag/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:50:\"index.php?product_tag=$matches[1]&feed=$matches[2]\";s:28:\"product-tag/([^/]+)/embed/?$\";s:44:\"index.php?product_tag=$matches[1]&embed=true\";s:40:\"product-tag/([^/]+)/page/?([0-9]{1,})/?$\";s:51:\"index.php?product_tag=$matches[1]&paged=$matches[2]\";s:22:\"product-tag/([^/]+)/?$\";s:33:\"index.php?product_tag=$matches[1]\";s:35:\"product/[^/]+/attachment/([^/]+)/?$\";s:32:\"index.php?attachment=$matches[1]\";s:45:\"product/[^/]+/attachment/([^/]+)/trackback/?$\";s:37:\"index.php?attachment=$matches[1]&tb=1\";s:65:\"product/[^/]+/attachment/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:60:\"product/[^/]+/attachment/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:60:\"product/[^/]+/attachment/([^/]+)/comment-page-([0-9]{1,})/?$\";s:50:\"index.php?attachment=$matches[1]&cpage=$matches[2]\";s:41:\"product/[^/]+/attachment/([^/]+)/embed/?$\";s:43:\"index.php?attachment=$matches[1]&embed=true\";s:24:\"product/([^/]+)/embed/?$\";s:40:\"index.php?product=$matches[1]&embed=true\";s:28:\"product/([^/]+)/trackback/?$\";s:34:\"index.php?product=$matches[1]&tb=1\";s:48:\"product/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:46:\"index.php?product=$matches[1]&feed=$matches[2]\";s:43:\"product/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:46:\"index.php?product=$matches[1]&feed=$matches[2]\";s:36:\"product/([^/]+)/page/?([0-9]{1,})/?$\";s:47:\"index.php?product=$matches[1]&paged=$matches[2]\";s:43:\"product/([^/]+)/comment-page-([0-9]{1,})/?$\";s:47:\"index.php?product=$matches[1]&cpage=$matches[2]\";s:44:\"product/([^/]+)/wc/file/transient(/(.*))?/?$\";s:59:\"index.php?product=$matches[1]&wc/file/transient=$matches[3]\";s:33:\"product/([^/]+)/wc-api(/(.*))?/?$\";s:48:\"index.php?product=$matches[1]&wc-api=$matches[3]\";s:50:\"product/[^/]+/([^/]+)/wc/file/transient(/(.*))?/?$\";s:62:\"index.php?attachment=$matches[1]&wc/file/transient=$matches[3]\";s:61:\"product/[^/]+/attachment/([^/]+)/wc/file/transient(/(.*))?/?$\";s:62:\"index.php?attachment=$matches[1]&wc/file/transient=$matches[3]\";s:39:\"product/[^/]+/([^/]+)/wc-api(/(.*))?/?$\";s:51:\"index.php?attachment=$matches[1]&wc-api=$matches[3]\";s:50:\"product/[^/]+/attachment/([^/]+)/wc-api(/(.*))?/?$\";s:51:\"index.php?attachment=$matches[1]&wc-api=$matches[3]\";s:32:\"product/([^/]+)(?:/([0-9]+))?/?$\";s:46:\"index.php?product=$matches[1]&page=$matches[2]\";s:24:\"product/[^/]+/([^/]+)/?$\";s:32:\"index.php?attachment=$matches[1]\";s:34:\"product/[^/]+/([^/]+)/trackback/?$\";s:37:\"index.php?attachment=$matches[1]&tb=1\";s:54:\"product/[^/]+/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:49:\"product/[^/]+/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:49:\"product/[^/]+/([^/]+)/comment-page-([0-9]{1,})/?$\";s:50:\"index.php?attachment=$matches[1]&cpage=$matches[2]\";s:30:\"product/[^/]+/([^/]+)/embed/?$\";s:43:\"index.php?attachment=$matches[1]&embed=true\";s:48:\".*wp-(atom|rdf|rss|rss2|feed|commentsrss2)\\.php$\";s:18:\"index.php?feed=old\";s:20:\".*wp-app\\.php(/.*)?$\";s:19:\"index.php?error=403\";s:18:\".*wp-register.php$\";s:23:\"index.php?register=true\";s:32:\"feed/(feed|rdf|rss|rss2|atom)/?$\";s:27:\"index.php?&feed=$matches[1]\";s:27:\"(feed|rdf|rss|rss2|atom)/?$\";s:27:\"index.php?&feed=$matches[1]\";s:8:\"embed/?$\";s:21:\"index.php?&embed=true\";s:20:\"page/?([0-9]{1,})/?$\";s:28:\"index.php?&paged=$matches[1]\";s:27:\"comment-page-([0-9]{1,})/?$\";s:39:\"index.php?&page_id=12&cpage=$matches[1]\";s:28:\"wc/file/transient(/(.*))?/?$\";s:40:\"index.php?&wc/file/transient=$matches[2]\";s:17:\"wc-api(/(.*))?/?$\";s:29:\"index.php?&wc-api=$matches[2]\";s:41:\"comments/feed/(feed|rdf|rss|rss2|atom)/?$\";s:42:\"index.php?&feed=$matches[1]&withcomments=1\";s:36:\"comments/(feed|rdf|rss|rss2|atom)/?$\";s:42:\"index.php?&feed=$matches[1]&withcomments=1\";s:17:\"comments/embed/?$\";s:21:\"index.php?&embed=true\";s:37:\"comments/wc/file/transient(/(.*))?/?$\";s:40:\"index.php?&wc/file/transient=$matches[2]\";s:26:\"comments/wc-api(/(.*))?/?$\";s:29:\"index.php?&wc-api=$matches[2]\";s:44:\"search/(.+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:40:\"index.php?s=$matches[1]&feed=$matches[2]\";s:39:\"search/(.+)/(feed|rdf|rss|rss2|atom)/?$\";s:40:\"index.php?s=$matches[1]&feed=$matches[2]\";s:20:\"search/(.+)/embed/?$\";s:34:\"index.php?s=$matches[1]&embed=true\";s:32:\"search/(.+)/page/?([0-9]{1,})/?$\";s:41:\"index.php?s=$matches[1]&paged=$matches[2]\";s:40:\"search/(.+)/wc/file/transient(/(.*))?/?$\";s:53:\"index.php?s=$matches[1]&wc/file/transient=$matches[3]\";s:29:\"search/(.+)/wc-api(/(.*))?/?$\";s:42:\"index.php?s=$matches[1]&wc-api=$matches[3]\";s:14:\"search/(.+)/?$\";s:23:\"index.php?s=$matches[1]\";s:47:\"author/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:50:\"index.php?author_name=$matches[1]&feed=$matches[2]\";s:42:\"author/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:50:\"index.php?author_name=$matches[1]&feed=$matches[2]\";s:23:\"author/([^/]+)/embed/?$\";s:44:\"index.php?author_name=$matches[1]&embed=true\";s:35:\"author/([^/]+)/page/?([0-9]{1,})/?$\";s:51:\"index.php?author_name=$matches[1]&paged=$matches[2]\";s:43:\"author/([^/]+)/wc/file/transient(/(.*))?/?$\";s:63:\"index.php?author_name=$matches[1]&wc/file/transient=$matches[3]\";s:32:\"author/([^/]+)/wc-api(/(.*))?/?$\";s:52:\"index.php?author_name=$matches[1]&wc-api=$matches[3]\";s:17:\"author/([^/]+)/?$\";s:33:\"index.php?author_name=$matches[1]\";s:69:\"([0-9]{4})/([0-9]{1,2})/([0-9]{1,2})/feed/(feed|rdf|rss|rss2|atom)/?$\";s:80:\"index.php?year=$matches[1]&monthnum=$matches[2]&day=$matches[3]&feed=$matches[4]\";s:64:\"([0-9]{4})/([0-9]{1,2})/([0-9]{1,2})/(feed|rdf|rss|rss2|atom)/?$\";s:80:\"index.php?year=$matches[1]&monthnum=$matches[2]&day=$matches[3]&feed=$matches[4]\";s:45:\"([0-9]{4})/([0-9]{1,2})/([0-9]{1,2})/embed/?$\";s:74:\"index.php?year=$matches[1]&monthnum=$matches[2]&day=$matches[3]&embed=true\";s:57:\"([0-9]{4})/([0-9]{1,2})/([0-9]{1,2})/page/?([0-9]{1,})/?$\";s:81:\"index.php?year=$matches[1]&monthnum=$matches[2]&day=$matches[3]&paged=$matches[4]\";s:65:\"([0-9]{4})/([0-9]{1,2})/([0-9]{1,2})/wc/file/transient(/(.*))?/?$\";s:93:\"index.php?year=$matches[1]&monthnum=$matches[2]&day=$matches[3]&wc/file/transient=$matches[5]\";s:54:\"([0-9]{4})/([0-9]{1,2})/([0-9]{1,2})/wc-api(/(.*))?/?$\";s:82:\"index.php?year=$matches[1]&monthnum=$matches[2]&day=$matches[3]&wc-api=$matches[5]\";s:39:\"([0-9]{4})/([0-9]{1,2})/([0-9]{1,2})/?$\";s:63:\"index.php?year=$matches[1]&monthnum=$matches[2]&day=$matches[3]\";s:56:\"([0-9]{4})/([0-9]{1,2})/feed/(feed|rdf|rss|rss2|atom)/?$\";s:64:\"index.php?year=$matches[1]&monthnum=$matches[2]&feed=$matches[3]\";s:51:\"([0-9]{4})/([0-9]{1,2})/(feed|rdf|rss|rss2|atom)/?$\";s:64:\"index.php?year=$matches[1]&monthnum=$matches[2]&feed=$matches[3]\";s:32:\"([0-9]{4})/([0-9]{1,2})/embed/?$\";s:58:\"index.php?year=$matches[1]&monthnum=$matches[2]&embed=true\";s:44:\"([0-9]{4})/([0-9]{1,2})/page/?([0-9]{1,})/?$\";s:65:\"index.php?year=$matches[1]&monthnum=$matches[2]&paged=$matches[3]\";s:52:\"([0-9]{4})/([0-9]{1,2})/wc/file/transient(/(.*))?/?$\";s:77:\"index.php?year=$matches[1]&monthnum=$matches[2]&wc/file/transient=$matches[4]\";s:41:\"([0-9]{4})/([0-9]{1,2})/wc-api(/(.*))?/?$\";s:66:\"index.php?year=$matches[1]&monthnum=$matches[2]&wc-api=$matches[4]\";s:26:\"([0-9]{4})/([0-9]{1,2})/?$\";s:47:\"index.php?year=$matches[1]&monthnum=$matches[2]\";s:43:\"([0-9]{4})/feed/(feed|rdf|rss|rss2|atom)/?$\";s:43:\"index.php?year=$matches[1]&feed=$matches[2]\";s:38:\"([0-9]{4})/(feed|rdf|rss|rss2|atom)/?$\";s:43:\"index.php?year=$matches[1]&feed=$matches[2]\";s:19:\"([0-9]{4})/embed/?$\";s:37:\"index.php?year=$matches[1]&embed=true\";s:31:\"([0-9]{4})/page/?([0-9]{1,})/?$\";s:44:\"index.php?year=$matches[1]&paged=$matches[2]\";s:39:\"([0-9]{4})/wc/file/transient(/(.*))?/?$\";s:56:\"index.php?year=$matches[1]&wc/file/transient=$matches[3]\";s:28:\"([0-9]{4})/wc-api(/(.*))?/?$\";s:45:\"index.php?year=$matches[1]&wc-api=$matches[3]\";s:13:\"([0-9]{4})/?$\";s:26:\"index.php?year=$matches[1]\";s:27:\".?.+?/attachment/([^/]+)/?$\";s:32:\"index.php?attachment=$matches[1]\";s:37:\".?.+?/attachment/([^/]+)/trackback/?$\";s:37:\"index.php?attachment=$matches[1]&tb=1\";s:57:\".?.+?/attachment/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:52:\".?.+?/attachment/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:52:\".?.+?/attachment/([^/]+)/comment-page-([0-9]{1,})/?$\";s:50:\"index.php?attachment=$matches[1]&cpage=$matches[2]\";s:33:\".?.+?/attachment/([^/]+)/embed/?$\";s:43:\"index.php?attachment=$matches[1]&embed=true\";s:16:\"(.?.+?)/embed/?$\";s:41:\"index.php?pagename=$matches[1]&embed=true\";s:20:\"(.?.+?)/trackback/?$\";s:35:\"index.php?pagename=$matches[1]&tb=1\";s:40:\"(.?.+?)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:47:\"index.php?pagename=$matches[1]&feed=$matches[2]\";s:35:\"(.?.+?)/(feed|rdf|rss|rss2|atom)/?$\";s:47:\"index.php?pagename=$matches[1]&feed=$matches[2]\";s:28:\"(.?.+?)/page/?([0-9]{1,})/?$\";s:48:\"index.php?pagename=$matches[1]&paged=$matches[2]\";s:35:\"(.?.+?)/comment-page-([0-9]{1,})/?$\";s:48:\"index.php?pagename=$matches[1]&cpage=$matches[2]\";s:36:\"(.?.+?)/wc/file/transient(/(.*))?/?$\";s:60:\"index.php?pagename=$matches[1]&wc/file/transient=$matches[3]\";s:25:\"(.?.+?)/wc-api(/(.*))?/?$\";s:49:\"index.php?pagename=$matches[1]&wc-api=$matches[3]\";s:28:\"(.?.+?)/order-pay(/(.*))?/?$\";s:52:\"index.php?pagename=$matches[1]&order-pay=$matches[3]\";s:33:\"(.?.+?)/order-received(/(.*))?/?$\";s:57:\"index.php?pagename=$matches[1]&order-received=$matches[3]\";s:25:\"(.?.+?)/orders(/(.*))?/?$\";s:49:\"index.php?pagename=$matches[1]&orders=$matches[3]\";s:29:\"(.?.+?)/view-order(/(.*))?/?$\";s:53:\"index.php?pagename=$matches[1]&view-order=$matches[3]\";s:28:\"(.?.+?)/downloads(/(.*))?/?$\";s:52:\"index.php?pagename=$matches[1]&downloads=$matches[3]\";s:31:\"(.?.+?)/edit-account(/(.*))?/?$\";s:55:\"index.php?pagename=$matches[1]&edit-account=$matches[3]\";s:31:\"(.?.+?)/edit-address(/(.*))?/?$\";s:55:\"index.php?pagename=$matches[1]&edit-address=$matches[3]\";s:34:\"(.?.+?)/payment-methods(/(.*))?/?$\";s:58:\"index.php?pagename=$matches[1]&payment-methods=$matches[3]\";s:32:\"(.?.+?)/lost-password(/(.*))?/?$\";s:56:\"index.php?pagename=$matches[1]&lost-password=$matches[3]\";s:34:\"(.?.+?)/customer-logout(/(.*))?/?$\";s:58:\"index.php?pagename=$matches[1]&customer-logout=$matches[3]\";s:37:\"(.?.+?)/add-payment-method(/(.*))?/?$\";s:61:\"index.php?pagename=$matches[1]&add-payment-method=$matches[3]\";s:40:\"(.?.+?)/delete-payment-method(/(.*))?/?$\";s:64:\"index.php?pagename=$matches[1]&delete-payment-method=$matches[3]\";s:45:\"(.?.+?)/set-default-payment-method(/(.*))?/?$\";s:69:\"index.php?pagename=$matches[1]&set-default-payment-method=$matches[3]\";s:42:\".?.+?/([^/]+)/wc/file/transient(/(.*))?/?$\";s:62:\"index.php?attachment=$matches[1]&wc/file/transient=$matches[3]\";s:53:\".?.+?/attachment/([^/]+)/wc/file/transient(/(.*))?/?$\";s:62:\"index.php?attachment=$matches[1]&wc/file/transient=$matches[3]\";s:31:\".?.+?/([^/]+)/wc-api(/(.*))?/?$\";s:51:\"index.php?attachment=$matches[1]&wc-api=$matches[3]\";s:42:\".?.+?/attachment/([^/]+)/wc-api(/(.*))?/?$\";s:51:\"index.php?attachment=$matches[1]&wc-api=$matches[3]\";s:24:\"(.?.+?)(?:/([0-9]+))?/?$\";s:47:\"index.php?pagename=$matches[1]&page=$matches[2]\";s:27:\"[^/]+/attachment/([^/]+)/?$\";s:32:\"index.php?attachment=$matches[1]\";s:37:\"[^/]+/attachment/([^/]+)/trackback/?$\";s:37:\"index.php?attachment=$matches[1]&tb=1\";s:57:\"[^/]+/attachment/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:52:\"[^/]+/attachment/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:52:\"[^/]+/attachment/([^/]+)/comment-page-([0-9]{1,})/?$\";s:50:\"index.php?attachment=$matches[1]&cpage=$matches[2]\";s:33:\"[^/]+/attachment/([^/]+)/embed/?$\";s:43:\"index.php?attachment=$matches[1]&embed=true\";s:16:\"([^/]+)/embed/?$\";s:37:\"index.php?name=$matches[1]&embed=true\";s:20:\"([^/]+)/trackback/?$\";s:31:\"index.php?name=$matches[1]&tb=1\";s:40:\"([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:43:\"index.php?name=$matches[1]&feed=$matches[2]\";s:35:\"([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:43:\"index.php?name=$matches[1]&feed=$matches[2]\";s:28:\"([^/]+)/page/?([0-9]{1,})/?$\";s:44:\"index.php?name=$matches[1]&paged=$matches[2]\";s:35:\"([^/]+)/comment-page-([0-9]{1,})/?$\";s:44:\"index.php?name=$matches[1]&cpage=$matches[2]\";s:36:\"([^/]+)/wc/file/transient(/(.*))?/?$\";s:56:\"index.php?name=$matches[1]&wc/file/transient=$matches[3]\";s:25:\"([^/]+)/wc-api(/(.*))?/?$\";s:45:\"index.php?name=$matches[1]&wc-api=$matches[3]\";s:42:\"[^/]+/([^/]+)/wc/file/transient(/(.*))?/?$\";s:62:\"index.php?attachment=$matches[1]&wc/file/transient=$matches[3]\";s:53:\"[^/]+/attachment/([^/]+)/wc/file/transient(/(.*))?/?$\";s:62:\"index.php?attachment=$matches[1]&wc/file/transient=$matches[3]\";s:31:\"[^/]+/([^/]+)/wc-api(/(.*))?/?$\";s:51:\"index.php?attachment=$matches[1]&wc-api=$matches[3]\";s:42:\"[^/]+/attachment/([^/]+)/wc-api(/(.*))?/?$\";s:51:\"index.php?attachment=$matches[1]&wc-api=$matches[3]\";s:24:\"([^/]+)(?:/([0-9]+))?/?$\";s:43:\"index.php?name=$matches[1]&page=$matches[2]\";s:16:\"[^/]+/([^/]+)/?$\";s:32:\"index.php?attachment=$matches[1]\";s:26:\"[^/]+/([^/]+)/trackback/?$\";s:37:\"index.php?attachment=$matches[1]&tb=1\";s:46:\"[^/]+/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:41:\"[^/]+/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:41:\"[^/]+/([^/]+)/comment-page-([0-9]{1,})/?$\";s:50:\"index.php?attachment=$matches[1]&cpage=$matches[2]\";s:22:\"[^/]+/([^/]+)/embed/?$\";s:43:\"index.php?attachment=$matches[1]&embed=true\";}','on'),(31,'hack_file','0','on'),(32,'blog_charset','UTF-8','on'),(33,'moderation_keys','','off'),(34,'active_plugins','a:2:{i:0;s:41:\"hearth-hollow-core/hearth-hollow-core.php\";i:1;s:27:\"woocommerce/woocommerce.php\";}','on'),(35,'category_base','','on'),(36,'ping_sites','https://rpc.pingomatic.com/','on'),(37,'comment_max_links','2','on'),(38,'gmt_offset','0','on'),(39,'default_email_category','1','on'),(40,'recently_edited','','off'),(41,'template','hearth-hollow','on'),(42,'stylesheet','hearth-hollow','on'),(43,'comment_registration','0','on'),(44,'html_type','text/html','on'),(45,'use_trackback','0','on'),(46,'default_role','subscriber','on'),(47,'db_version','61833','on'),(48,'uploads_use_yearmonth_folders','1','on'),(49,'upload_path','','on'),(50,'blog_public','0','on'),(51,'default_link_category','2','on'),(52,'show_on_front','page','on'),(53,'tag_base','','on'),(54,'show_avatars','1','on'),(55,'avatar_rating','G','on'),(56,'upload_url_path','','on'),(57,'thumbnail_size_w','150','on'),(58,'thumbnail_size_h','150','on'),(59,'thumbnail_crop','1','on'),(60,'medium_size_w','300','on'),(61,'medium_size_h','300','on'),(62,'avatar_default','mystery','on'),(63,'large_size_w','1024','on'),(64,'large_size_h','1024','on'),(65,'image_default_link_type','none','on'),(66,'image_default_size','','on'),(67,'image_default_align','','on'),(68,'close_comments_for_old_posts','0','on'),(69,'close_comments_days_old','14','on'),(70,'thread_comments','1','on'),(71,'thread_comments_depth','5','on'),(72,'page_comments','0','on'),(73,'comments_per_page','50','on'),(74,'default_comments_page','newest','on'),(75,'comment_order','asc','on'),(76,'sticky_posts','a:0:{}','on'),(77,'widget_categories','a:0:{}','on'),(78,'widget_text','a:0:{}','on'),(79,'widget_rss','a:0:{}','on'),(80,'uninstall_plugins','a:0:{}','off'),(81,'timezone_string','America/Los_Angeles','on'),(82,'page_for_posts','13','on'),(83,'page_on_front','12','on'),(84,'default_post_format','0','on'),(85,'link_manager_enabled','0','on'),(86,'finished_splitting_shared_terms','1','on'),(87,'site_icon','0','on'),(88,'medium_large_size_w','768','on'),(89,'medium_large_size_h','0','on'),(90,'wp_page_for_privacy_policy','3','on'),(91,'show_comments_cookies_opt_in','1','on'),(92,'admin_email_lifespan','1810309979','on'),(93,'disallowed_keys','','off'),(94,'comment_previously_approved','1','on'),(95,'auto_plugin_theme_update_emails','a:0:{}','off'),(96,'auto_update_core_dev','enabled','on'),(97,'auto_update_core_minor','enabled','on'),(98,'auto_update_core_major','enabled','on'),(99,'wp_force_deactivated_plugins','a:0:{}','on'),(100,'wp_attachment_pages_enabled','0','on'),(101,'wp_notes_notify','1','on'),(102,'initial_db_version','61833','on'),(103,'wp_user_roles','a:7:{s:13:\"administrator\";a:2:{s:4:\"name\";s:13:\"Administrator\";s:12:\"capabilities\";a:115:{s:13:\"switch_themes\";b:1;s:11:\"edit_themes\";b:1;s:16:\"activate_plugins\";b:1;s:12:\"edit_plugins\";b:1;s:10:\"edit_users\";b:1;s:10:\"edit_files\";b:1;s:14:\"manage_options\";b:1;s:17:\"moderate_comments\";b:1;s:17:\"manage_categories\";b:1;s:12:\"manage_links\";b:1;s:12:\"upload_files\";b:1;s:6:\"import\";b:1;s:15:\"unfiltered_html\";b:1;s:10:\"edit_posts\";b:1;s:17:\"edit_others_posts\";b:1;s:20:\"edit_published_posts\";b:1;s:13:\"publish_posts\";b:1;s:10:\"edit_pages\";b:1;s:4:\"read\";b:1;s:8:\"level_10\";b:1;s:7:\"level_9\";b:1;s:7:\"level_8\";b:1;s:7:\"level_7\";b:1;s:7:\"level_6\";b:1;s:7:\"level_5\";b:1;s:7:\"level_4\";b:1;s:7:\"level_3\";b:1;s:7:\"level_2\";b:1;s:7:\"level_1\";b:1;s:7:\"level_0\";b:1;s:17:\"edit_others_pages\";b:1;s:20:\"edit_published_pages\";b:1;s:13:\"publish_pages\";b:1;s:12:\"delete_pages\";b:1;s:19:\"delete_others_pages\";b:1;s:22:\"delete_published_pages\";b:1;s:12:\"delete_posts\";b:1;s:19:\"delete_others_posts\";b:1;s:22:\"delete_published_posts\";b:1;s:20:\"delete_private_posts\";b:1;s:18:\"edit_private_posts\";b:1;s:18:\"read_private_posts\";b:1;s:20:\"delete_private_pages\";b:1;s:18:\"edit_private_pages\";b:1;s:18:\"read_private_pages\";b:1;s:12:\"delete_users\";b:1;s:12:\"create_users\";b:1;s:17:\"unfiltered_upload\";b:1;s:14:\"edit_dashboard\";b:1;s:14:\"update_plugins\";b:1;s:14:\"delete_plugins\";b:1;s:15:\"install_plugins\";b:1;s:13:\"update_themes\";b:1;s:14:\"install_themes\";b:1;s:11:\"update_core\";b:1;s:10:\"list_users\";b:1;s:12:\"remove_users\";b:1;s:13:\"promote_users\";b:1;s:18:\"edit_theme_options\";b:1;s:13:\"delete_themes\";b:1;s:6:\"export\";b:1;s:18:\"manage_woocommerce\";b:1;s:16:\"create_customers\";b:1;s:24:\"view_woocommerce_reports\";b:1;s:12:\"edit_product\";b:1;s:12:\"read_product\";b:1;s:14:\"delete_product\";b:1;s:13:\"edit_products\";b:1;s:20:\"edit_others_products\";b:1;s:16:\"publish_products\";b:1;s:21:\"read_private_products\";b:1;s:15:\"delete_products\";b:1;s:23:\"delete_private_products\";b:1;s:25:\"delete_published_products\";b:1;s:22:\"delete_others_products\";b:1;s:21:\"edit_private_products\";b:1;s:23:\"edit_published_products\";b:1;s:20:\"manage_product_terms\";b:1;s:18:\"edit_product_terms\";b:1;s:20:\"delete_product_terms\";b:1;s:20:\"assign_product_terms\";b:1;s:15:\"edit_shop_order\";b:1;s:15:\"read_shop_order\";b:1;s:17:\"delete_shop_order\";b:1;s:16:\"edit_shop_orders\";b:1;s:23:\"edit_others_shop_orders\";b:1;s:19:\"publish_shop_orders\";b:1;s:24:\"read_private_shop_orders\";b:1;s:18:\"delete_shop_orders\";b:1;s:26:\"delete_private_shop_orders\";b:1;s:28:\"delete_published_shop_orders\";b:1;s:25:\"delete_others_shop_orders\";b:1;s:24:\"edit_private_shop_orders\";b:1;s:26:\"edit_published_shop_orders\";b:1;s:23:\"manage_shop_order_terms\";b:1;s:21:\"edit_shop_order_terms\";b:1;s:23:\"delete_shop_order_terms\";b:1;s:23:\"assign_shop_order_terms\";b:1;s:16:\"edit_shop_coupon\";b:1;s:16:\"read_shop_coupon\";b:1;s:18:\"delete_shop_coupon\";b:1;s:17:\"edit_shop_coupons\";b:1;s:24:\"edit_others_shop_coupons\";b:1;s:20:\"publish_shop_coupons\";b:1;s:25:\"read_private_shop_coupons\";b:1;s:19:\"delete_shop_coupons\";b:1;s:27:\"delete_private_shop_coupons\";b:1;s:29:\"delete_published_shop_coupons\";b:1;s:26:\"delete_others_shop_coupons\";b:1;s:25:\"edit_private_shop_coupons\";b:1;s:27:\"edit_published_shop_coupons\";b:1;s:24:\"manage_shop_coupon_terms\";b:1;s:22:\"edit_shop_coupon_terms\";b:1;s:24:\"delete_shop_coupon_terms\";b:1;s:24:\"assign_shop_coupon_terms\";b:1;}}s:6:\"editor\";a:2:{s:4:\"name\";s:6:\"Editor\";s:12:\"capabilities\";a:34:{s:17:\"moderate_comments\";b:1;s:17:\"manage_categories\";b:1;s:12:\"manage_links\";b:1;s:12:\"upload_files\";b:1;s:15:\"unfiltered_html\";b:1;s:10:\"edit_posts\";b:1;s:17:\"edit_others_posts\";b:1;s:20:\"edit_published_posts\";b:1;s:13:\"publish_posts\";b:1;s:10:\"edit_pages\";b:1;s:4:\"read\";b:1;s:7:\"level_7\";b:1;s:7:\"level_6\";b:1;s:7:\"level_5\";b:1;s:7:\"level_4\";b:1;s:7:\"level_3\";b:1;s:7:\"level_2\";b:1;s:7:\"level_1\";b:1;s:7:\"level_0\";b:1;s:17:\"edit_others_pages\";b:1;s:20:\"edit_published_pages\";b:1;s:13:\"publish_pages\";b:1;s:12:\"delete_pages\";b:1;s:19:\"delete_others_pages\";b:1;s:22:\"delete_published_pages\";b:1;s:12:\"delete_posts\";b:1;s:19:\"delete_others_posts\";b:1;s:22:\"delete_published_posts\";b:1;s:20:\"delete_private_posts\";b:1;s:18:\"edit_private_posts\";b:1;s:18:\"read_private_posts\";b:1;s:20:\"delete_private_pages\";b:1;s:18:\"edit_private_pages\";b:1;s:18:\"read_private_pages\";b:1;}}s:6:\"author\";a:2:{s:4:\"name\";s:6:\"Author\";s:12:\"capabilities\";a:10:{s:12:\"upload_files\";b:1;s:10:\"edit_posts\";b:1;s:20:\"edit_published_posts\";b:1;s:13:\"publish_posts\";b:1;s:4:\"read\";b:1;s:7:\"level_2\";b:1;s:7:\"level_1\";b:1;s:7:\"level_0\";b:1;s:12:\"delete_posts\";b:1;s:22:\"delete_published_posts\";b:1;}}s:11:\"contributor\";a:2:{s:4:\"name\";s:11:\"Contributor\";s:12:\"capabilities\";a:5:{s:10:\"edit_posts\";b:1;s:4:\"read\";b:1;s:7:\"level_1\";b:1;s:7:\"level_0\";b:1;s:12:\"delete_posts\";b:1;}}s:10:\"subscriber\";a:2:{s:4:\"name\";s:10:\"Subscriber\";s:12:\"capabilities\";a:2:{s:4:\"read\";b:1;s:7:\"level_0\";b:1;}}s:8:\"customer\";a:2:{s:4:\"name\";s:8:\"Customer\";s:12:\"capabilities\";a:1:{s:4:\"read\";b:1;}}s:12:\"shop_manager\";a:2:{s:4:\"name\";s:12:\"Shop manager\";s:12:\"capabilities\";a:93:{s:7:\"level_9\";b:1;s:7:\"level_8\";b:1;s:7:\"level_7\";b:1;s:7:\"level_6\";b:1;s:7:\"level_5\";b:1;s:7:\"level_4\";b:1;s:7:\"level_3\";b:1;s:7:\"level_2\";b:1;s:7:\"level_1\";b:1;s:7:\"level_0\";b:1;s:4:\"read\";b:1;s:18:\"read_private_pages\";b:1;s:18:\"read_private_posts\";b:1;s:10:\"edit_posts\";b:1;s:10:\"edit_pages\";b:1;s:20:\"edit_published_posts\";b:1;s:20:\"edit_published_pages\";b:1;s:18:\"edit_private_pages\";b:1;s:18:\"edit_private_posts\";b:1;s:17:\"edit_others_posts\";b:1;s:17:\"edit_others_pages\";b:1;s:13:\"publish_posts\";b:1;s:13:\"publish_pages\";b:1;s:12:\"delete_posts\";b:1;s:12:\"delete_pages\";b:1;s:20:\"delete_private_pages\";b:1;s:20:\"delete_private_posts\";b:1;s:22:\"delete_published_pages\";b:1;s:22:\"delete_published_posts\";b:1;s:19:\"delete_others_posts\";b:1;s:19:\"delete_others_pages\";b:1;s:17:\"manage_categories\";b:1;s:12:\"manage_links\";b:1;s:17:\"moderate_comments\";b:1;s:12:\"upload_files\";b:1;s:6:\"export\";b:1;s:6:\"import\";b:1;s:10:\"list_users\";b:1;s:18:\"edit_theme_options\";b:1;s:18:\"manage_woocommerce\";b:1;s:16:\"create_customers\";b:1;s:24:\"view_woocommerce_reports\";b:1;s:12:\"edit_product\";b:1;s:12:\"read_product\";b:1;s:14:\"delete_product\";b:1;s:13:\"edit_products\";b:1;s:20:\"edit_others_products\";b:1;s:16:\"publish_products\";b:1;s:21:\"read_private_products\";b:1;s:15:\"delete_products\";b:1;s:23:\"delete_private_products\";b:1;s:25:\"delete_published_products\";b:1;s:22:\"delete_others_products\";b:1;s:21:\"edit_private_products\";b:1;s:23:\"edit_published_products\";b:1;s:20:\"manage_product_terms\";b:1;s:18:\"edit_product_terms\";b:1;s:20:\"delete_product_terms\";b:1;s:20:\"assign_product_terms\";b:1;s:15:\"edit_shop_order\";b:1;s:15:\"read_shop_order\";b:1;s:17:\"delete_shop_order\";b:1;s:16:\"edit_shop_orders\";b:1;s:23:\"edit_others_shop_orders\";b:1;s:19:\"publish_shop_orders\";b:1;s:24:\"read_private_shop_orders\";b:1;s:18:\"delete_shop_orders\";b:1;s:26:\"delete_private_shop_orders\";b:1;s:28:\"delete_published_shop_orders\";b:1;s:25:\"delete_others_shop_orders\";b:1;s:24:\"edit_private_shop_orders\";b:1;s:26:\"edit_published_shop_orders\";b:1;s:23:\"manage_shop_order_terms\";b:1;s:21:\"edit_shop_order_terms\";b:1;s:23:\"delete_shop_order_terms\";b:1;s:23:\"assign_shop_order_terms\";b:1;s:16:\"edit_shop_coupon\";b:1;s:16:\"read_shop_coupon\";b:1;s:18:\"delete_shop_coupon\";b:1;s:17:\"edit_shop_coupons\";b:1;s:24:\"edit_others_shop_coupons\";b:1;s:20:\"publish_shop_coupons\";b:1;s:25:\"read_private_shop_coupons\";b:1;s:19:\"delete_shop_coupons\";b:1;s:27:\"delete_private_shop_coupons\";b:1;s:29:\"delete_published_shop_coupons\";b:1;s:26:\"delete_others_shop_coupons\";b:1;s:25:\"edit_private_shop_coupons\";b:1;s:27:\"edit_published_shop_coupons\";b:1;s:24:\"manage_shop_coupon_terms\";b:1;s:22:\"edit_shop_coupon_terms\";b:1;s:24:\"delete_shop_coupon_terms\";b:1;s:24:\"assign_shop_coupon_terms\";b:1;}}}','on'),(104,'fresh_site','0','off'),(105,'user_count','1','off'),(106,'widget_block','a:6:{i:2;a:1:{s:7:\"content\";s:19:\"<!-- wp:search /-->\";}i:3;a:1:{s:7:\"content\";s:154:\"<!-- wp:group --><div class=\"wp-block-group\"><!-- wp:heading --><h2>Recent Posts</h2><!-- /wp:heading --><!-- wp:latest-posts /--></div><!-- /wp:group -->\";}i:4;a:1:{s:7:\"content\";s:227:\"<!-- wp:group --><div class=\"wp-block-group\"><!-- wp:heading --><h2>Recent Comments</h2><!-- /wp:heading --><!-- wp:latest-comments {\"displayAvatar\":false,\"displayDate\":false,\"displayExcerpt\":false} /--></div><!-- /wp:group -->\";}i:5;a:1:{s:7:\"content\";s:146:\"<!-- wp:group --><div class=\"wp-block-group\"><!-- wp:heading --><h2>Archives</h2><!-- /wp:heading --><!-- wp:archives /--></div><!-- /wp:group -->\";}i:6;a:1:{s:7:\"content\";s:150:\"<!-- wp:group --><div class=\"wp-block-group\"><!-- wp:heading --><h2>Categories</h2><!-- /wp:heading --><!-- wp:categories /--></div><!-- /wp:group -->\";}s:12:\"_multiwidget\";i:1;}','auto'),(107,'sidebars_widgets','a:2:{s:19:\"wp_inactive_widgets\";a:5:{i:0;s:7:\"block-2\";i:1;s:7:\"block-3\";i:2;s:7:\"block-4\";i:3;s:7:\"block-5\";i:4;s:7:\"block-6\";}s:13:\"array_version\";i:3;}','auto'),(122,'_transient_wp_core_block_css_files','a:2:{s:7:\"version\";s:5:\"7.1.4\";s:5:\"files\";a:624:{i:0;s:31:\"accordion-heading/style-rtl.css\";i:1;s:35:\"accordion-heading/style-rtl.min.css\";i:2;s:27:\"accordion-heading/style.css\";i:3;s:31:\"accordion-heading/style.min.css\";i:4;s:28:\"accordion-item/style-rtl.css\";i:5;s:32:\"accordion-item/style-rtl.min.css\";i:6;s:24:\"accordion-item/style.css\";i:7;s:28:\"accordion-item/style.min.css\";i:8;s:29:\"accordion-panel/style-rtl.css\";i:9;s:33:\"accordion-panel/style-rtl.min.css\";i:10;s:25:\"accordion-panel/style.css\";i:11;s:29:\"accordion-panel/style.min.css\";i:12;s:23:\"accordion/style-rtl.css\";i:13;s:27:\"accordion/style-rtl.min.css\";i:14;s:19:\"accordion/style.css\";i:15;s:23:\"accordion/style.min.css\";i:16;s:22:\"archives/style-rtl.css\";i:17;s:26:\"archives/style-rtl.min.css\";i:18;s:18:\"archives/style.css\";i:19;s:22:\"archives/style.min.css\";i:20;s:20:\"audio/editor-rtl.css\";i:21;s:24:\"audio/editor-rtl.min.css\";i:22;s:16:\"audio/editor.css\";i:23;s:20:\"audio/editor.min.css\";i:24;s:19:\"audio/style-rtl.css\";i:25;s:23:\"audio/style-rtl.min.css\";i:26;s:15:\"audio/style.css\";i:27;s:19:\"audio/style.min.css\";i:28;s:19:\"audio/theme-rtl.css\";i:29;s:23:\"audio/theme-rtl.min.css\";i:30;s:15:\"audio/theme.css\";i:31;s:19:\"audio/theme.min.css\";i:32;s:21:\"avatar/editor-rtl.css\";i:33;s:25:\"avatar/editor-rtl.min.css\";i:34;s:17:\"avatar/editor.css\";i:35;s:21:\"avatar/editor.min.css\";i:36;s:20:\"avatar/style-rtl.css\";i:37;s:24:\"avatar/style-rtl.min.css\";i:38;s:16:\"avatar/style.css\";i:39;s:20:\"avatar/style.min.css\";i:40;s:25:\"breadcrumbs/style-rtl.css\";i:41;s:29:\"breadcrumbs/style-rtl.min.css\";i:42;s:21:\"breadcrumbs/style.css\";i:43;s:25:\"breadcrumbs/style.min.css\";i:44;s:21:\"button/editor-rtl.css\";i:45;s:25:\"button/editor-rtl.min.css\";i:46;s:17:\"button/editor.css\";i:47;s:21:\"button/editor.min.css\";i:48;s:20:\"button/style-rtl.css\";i:49;s:24:\"button/style-rtl.min.css\";i:50;s:16:\"button/style.css\";i:51;s:20:\"button/style.min.css\";i:52;s:22:\"buttons/editor-rtl.css\";i:53;s:26:\"buttons/editor-rtl.min.css\";i:54;s:18:\"buttons/editor.css\";i:55;s:22:\"buttons/editor.min.css\";i:56;s:21:\"buttons/style-rtl.css\";i:57;s:25:\"buttons/style-rtl.min.css\";i:58;s:17:\"buttons/style.css\";i:59;s:21:\"buttons/style.min.css\";i:60;s:22:\"calendar/style-rtl.css\";i:61;s:26:\"calendar/style-rtl.min.css\";i:62;s:18:\"calendar/style.css\";i:63;s:22:\"calendar/style.min.css\";i:64;s:25:\"categories/editor-rtl.css\";i:65;s:29:\"categories/editor-rtl.min.css\";i:66;s:21:\"categories/editor.css\";i:67;s:25:\"categories/editor.min.css\";i:68;s:24:\"categories/style-rtl.css\";i:69;s:28:\"categories/style-rtl.min.css\";i:70;s:20:\"categories/style.css\";i:71;s:24:\"categories/style.min.css\";i:72;s:19:\"code/editor-rtl.css\";i:73;s:23:\"code/editor-rtl.min.css\";i:74;s:15:\"code/editor.css\";i:75;s:19:\"code/editor.min.css\";i:76;s:18:\"code/style-rtl.css\";i:77;s:22:\"code/style-rtl.min.css\";i:78;s:14:\"code/style.css\";i:79;s:18:\"code/style.min.css\";i:80;s:18:\"code/theme-rtl.css\";i:81;s:22:\"code/theme-rtl.min.css\";i:82;s:14:\"code/theme.css\";i:83;s:18:\"code/theme.min.css\";i:84;s:22:\"columns/editor-rtl.css\";i:85;s:26:\"columns/editor-rtl.min.css\";i:86;s:18:\"columns/editor.css\";i:87;s:22:\"columns/editor.min.css\";i:88;s:21:\"columns/style-rtl.css\";i:89;s:25:\"columns/style-rtl.min.css\";i:90;s:17:\"columns/style.css\";i:91;s:21:\"columns/style.min.css\";i:92;s:33:\"comment-author-name/style-rtl.css\";i:93;s:37:\"comment-author-name/style-rtl.min.css\";i:94;s:29:\"comment-author-name/style.css\";i:95;s:33:\"comment-author-name/style.min.css\";i:96;s:29:\"comment-content/style-rtl.css\";i:97;s:33:\"comment-content/style-rtl.min.css\";i:98;s:25:\"comment-content/style.css\";i:99;s:29:\"comment-content/style.min.css\";i:100;s:26:\"comment-date/style-rtl.css\";i:101;s:30:\"comment-date/style-rtl.min.css\";i:102;s:22:\"comment-date/style.css\";i:103;s:26:\"comment-date/style.min.css\";i:104;s:31:\"comment-edit-link/style-rtl.css\";i:105;s:35:\"comment-edit-link/style-rtl.min.css\";i:106;s:27:\"comment-edit-link/style.css\";i:107;s:31:\"comment-edit-link/style.min.css\";i:108;s:32:\"comment-reply-link/style-rtl.css\";i:109;s:36:\"comment-reply-link/style-rtl.min.css\";i:110;s:28:\"comment-reply-link/style.css\";i:111;s:32:\"comment-reply-link/style.min.css\";i:112;s:30:\"comment-template/style-rtl.css\";i:113;s:34:\"comment-template/style-rtl.min.css\";i:114;s:26:\"comment-template/style.css\";i:115;s:30:\"comment-template/style.min.css\";i:116;s:42:\"comments-pagination-numbers/editor-rtl.css\";i:117;s:46:\"comments-pagination-numbers/editor-rtl.min.css\";i:118;s:38:\"comments-pagination-numbers/editor.css\";i:119;s:42:\"comments-pagination-numbers/editor.min.css\";i:120;s:34:\"comments-pagination/editor-rtl.css\";i:121;s:38:\"comments-pagination/editor-rtl.min.css\";i:122;s:30:\"comments-pagination/editor.css\";i:123;s:34:\"comments-pagination/editor.min.css\";i:124;s:33:\"comments-pagination/style-rtl.css\";i:125;s:37:\"comments-pagination/style-rtl.min.css\";i:126;s:29:\"comments-pagination/style.css\";i:127;s:33:\"comments-pagination/style.min.css\";i:128;s:29:\"comments-title/editor-rtl.css\";i:129;s:33:\"comments-title/editor-rtl.min.css\";i:130;s:25:\"comments-title/editor.css\";i:131;s:29:\"comments-title/editor.min.css\";i:132;s:23:\"comments/editor-rtl.css\";i:133;s:27:\"comments/editor-rtl.min.css\";i:134;s:19:\"comments/editor.css\";i:135;s:23:\"comments/editor.min.css\";i:136;s:22:\"comments/style-rtl.css\";i:137;s:26:\"comments/style-rtl.min.css\";i:138;s:18:\"comments/style.css\";i:139;s:22:\"comments/style.min.css\";i:140;s:20:\"cover/editor-rtl.css\";i:141;s:24:\"cover/editor-rtl.min.css\";i:142;s:16:\"cover/editor.css\";i:143;s:20:\"cover/editor.min.css\";i:144;s:19:\"cover/style-rtl.css\";i:145;s:23:\"cover/style-rtl.min.css\";i:146;s:15:\"cover/style.css\";i:147;s:19:\"cover/style.min.css\";i:148;s:22:\"details/editor-rtl.css\";i:149;s:26:\"details/editor-rtl.min.css\";i:150;s:18:\"details/editor.css\";i:151;s:22:\"details/editor.min.css\";i:152;s:21:\"details/style-rtl.css\";i:153;s:25:\"details/style-rtl.min.css\";i:154;s:17:\"details/style.css\";i:155;s:21:\"details/style.min.css\";i:156;s:20:\"embed/editor-rtl.css\";i:157;s:24:\"embed/editor-rtl.min.css\";i:158;s:16:\"embed/editor.css\";i:159;s:20:\"embed/editor.min.css\";i:160;s:19:\"embed/style-rtl.css\";i:161;s:23:\"embed/style-rtl.min.css\";i:162;s:15:\"embed/style.css\";i:163;s:19:\"embed/style.min.css\";i:164;s:19:\"embed/theme-rtl.css\";i:165;s:23:\"embed/theme-rtl.min.css\";i:166;s:15:\"embed/theme.css\";i:167;s:19:\"embed/theme.min.css\";i:168;s:19:\"file/editor-rtl.css\";i:169;s:23:\"file/editor-rtl.min.css\";i:170;s:15:\"file/editor.css\";i:171;s:19:\"file/editor.min.css\";i:172;s:18:\"file/style-rtl.css\";i:173;s:22:\"file/style-rtl.min.css\";i:174;s:14:\"file/style.css\";i:175;s:18:\"file/style.min.css\";i:176;s:23:\"footnotes/style-rtl.css\";i:177;s:27:\"footnotes/style-rtl.min.css\";i:178;s:19:\"footnotes/style.css\";i:179;s:23:\"footnotes/style.min.css\";i:180;s:23:\"freeform/editor-rtl.css\";i:181;s:27:\"freeform/editor-rtl.min.css\";i:182;s:19:\"freeform/editor.css\";i:183;s:23:\"freeform/editor.min.css\";i:184;s:22:\"gallery/editor-rtl.css\";i:185;s:26:\"gallery/editor-rtl.min.css\";i:186;s:18:\"gallery/editor.css\";i:187;s:22:\"gallery/editor.min.css\";i:188;s:21:\"gallery/style-rtl.css\";i:189;s:25:\"gallery/style-rtl.min.css\";i:190;s:17:\"gallery/style.css\";i:191;s:21:\"gallery/style.min.css\";i:192;s:21:\"gallery/theme-rtl.css\";i:193;s:25:\"gallery/theme-rtl.min.css\";i:194;s:17:\"gallery/theme.css\";i:195;s:21:\"gallery/theme.min.css\";i:196;s:20:\"group/editor-rtl.css\";i:197;s:24:\"group/editor-rtl.min.css\";i:198;s:16:\"group/editor.css\";i:199;s:20:\"group/editor.min.css\";i:200;s:19:\"group/style-rtl.css\";i:201;s:23:\"group/style-rtl.min.css\";i:202;s:15:\"group/style.css\";i:203;s:19:\"group/style.min.css\";i:204;s:19:\"group/theme-rtl.css\";i:205;s:23:\"group/theme-rtl.min.css\";i:206;s:15:\"group/theme.css\";i:207;s:19:\"group/theme.min.css\";i:208;s:21:\"heading/style-rtl.css\";i:209;s:25:\"heading/style-rtl.min.css\";i:210;s:17:\"heading/style.css\";i:211;s:21:\"heading/style.min.css\";i:212;s:19:\"html/editor-rtl.css\";i:213;s:23:\"html/editor-rtl.min.css\";i:214;s:15:\"html/editor.css\";i:215;s:19:\"html/editor.min.css\";i:216;s:19:\"icon/editor-rtl.css\";i:217;s:23:\"icon/editor-rtl.min.css\";i:218;s:15:\"icon/editor.css\";i:219;s:19:\"icon/editor.min.css\";i:220;s:18:\"icon/style-rtl.css\";i:221;s:22:\"icon/style-rtl.min.css\";i:222;s:14:\"icon/style.css\";i:223;s:18:\"icon/style.min.css\";i:224;s:20:\"image/editor-rtl.css\";i:225;s:24:\"image/editor-rtl.min.css\";i:226;s:16:\"image/editor.css\";i:227;s:20:\"image/editor.min.css\";i:228;s:19:\"image/style-rtl.css\";i:229;s:23:\"image/style-rtl.min.css\";i:230;s:15:\"image/style.css\";i:231;s:19:\"image/style.min.css\";i:232;s:19:\"image/theme-rtl.css\";i:233;s:23:\"image/theme-rtl.min.css\";i:234;s:15:\"image/theme.css\";i:235;s:19:\"image/theme.min.css\";i:236;s:29:\"latest-comments/style-rtl.css\";i:237;s:33:\"latest-comments/style-rtl.min.css\";i:238;s:25:\"latest-comments/style.css\";i:239;s:29:\"latest-comments/style.min.css\";i:240;s:27:\"latest-posts/editor-rtl.css\";i:241;s:31:\"latest-posts/editor-rtl.min.css\";i:242;s:23:\"latest-posts/editor.css\";i:243;s:27:\"latest-posts/editor.min.css\";i:244;s:26:\"latest-posts/style-rtl.css\";i:245;s:30:\"latest-posts/style-rtl.min.css\";i:246;s:22:\"latest-posts/style.css\";i:247;s:26:\"latest-posts/style.min.css\";i:248;s:18:\"list/style-rtl.css\";i:249;s:22:\"list/style-rtl.min.css\";i:250;s:14:\"list/style.css\";i:251;s:18:\"list/style.min.css\";i:252;s:22:\"loginout/style-rtl.css\";i:253;s:26:\"loginout/style-rtl.min.css\";i:254;s:18:\"loginout/style.css\";i:255;s:22:\"loginout/style.min.css\";i:256;s:19:\"math/editor-rtl.css\";i:257;s:23:\"math/editor-rtl.min.css\";i:258;s:15:\"math/editor.css\";i:259;s:19:\"math/editor.min.css\";i:260;s:18:\"math/style-rtl.css\";i:261;s:22:\"math/style-rtl.min.css\";i:262;s:14:\"math/style.css\";i:263;s:18:\"math/style.min.css\";i:264;s:25:\"media-text/editor-rtl.css\";i:265;s:29:\"media-text/editor-rtl.min.css\";i:266;s:21:\"media-text/editor.css\";i:267;s:25:\"media-text/editor.min.css\";i:268;s:24:\"media-text/style-rtl.css\";i:269;s:28:\"media-text/style-rtl.min.css\";i:270;s:20:\"media-text/style.css\";i:271;s:24:\"media-text/style.min.css\";i:272;s:19:\"more/editor-rtl.css\";i:273;s:23:\"more/editor-rtl.min.css\";i:274;s:15:\"more/editor.css\";i:275;s:19:\"more/editor.min.css\";i:276;s:30:\"navigation-link/editor-rtl.css\";i:277;s:34:\"navigation-link/editor-rtl.min.css\";i:278;s:26:\"navigation-link/editor.css\";i:279;s:30:\"navigation-link/editor.min.css\";i:280;s:29:\"navigation-link/style-rtl.css\";i:281;s:33:\"navigation-link/style-rtl.min.css\";i:282;s:25:\"navigation-link/style.css\";i:283;s:29:\"navigation-link/style.min.css\";i:284;s:38:\"navigation-overlay-close/style-rtl.css\";i:285;s:42:\"navigation-overlay-close/style-rtl.min.css\";i:286;s:34:\"navigation-overlay-close/style.css\";i:287;s:38:\"navigation-overlay-close/style.min.css\";i:288;s:33:\"navigation-submenu/editor-rtl.css\";i:289;s:37:\"navigation-submenu/editor-rtl.min.css\";i:290;s:29:\"navigation-submenu/editor.css\";i:291;s:33:\"navigation-submenu/editor.min.css\";i:292;s:25:\"navigation/editor-rtl.css\";i:293;s:29:\"navigation/editor-rtl.min.css\";i:294;s:21:\"navigation/editor.css\";i:295;s:25:\"navigation/editor.min.css\";i:296;s:24:\"navigation/style-rtl.css\";i:297;s:28:\"navigation/style-rtl.min.css\";i:298;s:20:\"navigation/style.css\";i:299;s:24:\"navigation/style.min.css\";i:300;s:23:\"nextpage/editor-rtl.css\";i:301;s:27:\"nextpage/editor-rtl.min.css\";i:302;s:19:\"nextpage/editor.css\";i:303;s:23:\"nextpage/editor.min.css\";i:304;s:24:\"page-list/editor-rtl.css\";i:305;s:28:\"page-list/editor-rtl.min.css\";i:306;s:20:\"page-list/editor.css\";i:307;s:24:\"page-list/editor.min.css\";i:308;s:23:\"page-list/style-rtl.css\";i:309;s:27:\"page-list/style-rtl.min.css\";i:310;s:19:\"page-list/style.css\";i:311;s:23:\"page-list/style.min.css\";i:312;s:24:\"paragraph/editor-rtl.css\";i:313;s:28:\"paragraph/editor-rtl.min.css\";i:314;s:20:\"paragraph/editor.css\";i:315;s:24:\"paragraph/editor.min.css\";i:316;s:23:\"paragraph/style-rtl.css\";i:317;s:27:\"paragraph/style-rtl.min.css\";i:318;s:19:\"paragraph/style.css\";i:319;s:23:\"paragraph/style.min.css\";i:320;s:28:\"playlist-track/style-rtl.css\";i:321;s:32:\"playlist-track/style-rtl.min.css\";i:322;s:24:\"playlist-track/style.css\";i:323;s:28:\"playlist-track/style.min.css\";i:324;s:23:\"playlist/editor-rtl.css\";i:325;s:27:\"playlist/editor-rtl.min.css\";i:326;s:19:\"playlist/editor.css\";i:327;s:23:\"playlist/editor.min.css\";i:328;s:22:\"playlist/style-rtl.css\";i:329;s:26:\"playlist/style-rtl.min.css\";i:330;s:18:\"playlist/style.css\";i:331;s:22:\"playlist/style.min.css\";i:332;s:35:\"post-author-biography/style-rtl.css\";i:333;s:39:\"post-author-biography/style-rtl.min.css\";i:334;s:31:\"post-author-biography/style.css\";i:335;s:35:\"post-author-biography/style.min.css\";i:336;s:30:\"post-author-name/style-rtl.css\";i:337;s:34:\"post-author-name/style-rtl.min.css\";i:338;s:26:\"post-author-name/style.css\";i:339;s:30:\"post-author-name/style.min.css\";i:340;s:26:\"post-author/editor-rtl.css\";i:341;s:30:\"post-author/editor-rtl.min.css\";i:342;s:22:\"post-author/editor.css\";i:343;s:26:\"post-author/editor.min.css\";i:344;s:25:\"post-author/style-rtl.css\";i:345;s:29:\"post-author/style-rtl.min.css\";i:346;s:21:\"post-author/style.css\";i:347;s:25:\"post-author/style.min.css\";i:348;s:33:\"post-comments-count/style-rtl.css\";i:349;s:37:\"post-comments-count/style-rtl.min.css\";i:350;s:29:\"post-comments-count/style.css\";i:351;s:33:\"post-comments-count/style.min.css\";i:352;s:33:\"post-comments-form/editor-rtl.css\";i:353;s:37:\"post-comments-form/editor-rtl.min.css\";i:354;s:29:\"post-comments-form/editor.css\";i:355;s:33:\"post-comments-form/editor.min.css\";i:356;s:32:\"post-comments-form/style-rtl.css\";i:357;s:36:\"post-comments-form/style-rtl.min.css\";i:358;s:28:\"post-comments-form/style.css\";i:359;s:32:\"post-comments-form/style.min.css\";i:360;s:32:\"post-comments-link/style-rtl.css\";i:361;s:36:\"post-comments-link/style-rtl.min.css\";i:362;s:28:\"post-comments-link/style.css\";i:363;s:32:\"post-comments-link/style.min.css\";i:364;s:26:\"post-content/style-rtl.css\";i:365;s:30:\"post-content/style-rtl.min.css\";i:366;s:22:\"post-content/style.css\";i:367;s:26:\"post-content/style.min.css\";i:368;s:23:\"post-date/style-rtl.css\";i:369;s:27:\"post-date/style-rtl.min.css\";i:370;s:19:\"post-date/style.css\";i:371;s:23:\"post-date/style.min.css\";i:372;s:27:\"post-excerpt/editor-rtl.css\";i:373;s:31:\"post-excerpt/editor-rtl.min.css\";i:374;s:23:\"post-excerpt/editor.css\";i:375;s:27:\"post-excerpt/editor.min.css\";i:376;s:26:\"post-excerpt/style-rtl.css\";i:377;s:30:\"post-excerpt/style-rtl.min.css\";i:378;s:22:\"post-excerpt/style.css\";i:379;s:26:\"post-excerpt/style.min.css\";i:380;s:34:\"post-featured-image/editor-rtl.css\";i:381;s:38:\"post-featured-image/editor-rtl.min.css\";i:382;s:30:\"post-featured-image/editor.css\";i:383;s:34:\"post-featured-image/editor.min.css\";i:384;s:33:\"post-featured-image/style-rtl.css\";i:385;s:37:\"post-featured-image/style-rtl.min.css\";i:386;s:29:\"post-featured-image/style.css\";i:387;s:33:\"post-featured-image/style.min.css\";i:388;s:34:\"post-navigation-link/style-rtl.css\";i:389;s:38:\"post-navigation-link/style-rtl.min.css\";i:390;s:30:\"post-navigation-link/style.css\";i:391;s:34:\"post-navigation-link/style.min.css\";i:392;s:27:\"post-template/style-rtl.css\";i:393;s:31:\"post-template/style-rtl.min.css\";i:394;s:23:\"post-template/style.css\";i:395;s:27:\"post-template/style.min.css\";i:396;s:24:\"post-terms/style-rtl.css\";i:397;s:28:\"post-terms/style-rtl.min.css\";i:398;s:20:\"post-terms/style.css\";i:399;s:24:\"post-terms/style.min.css\";i:400;s:31:\"post-time-to-read/style-rtl.css\";i:401;s:35:\"post-time-to-read/style-rtl.min.css\";i:402;s:27:\"post-time-to-read/style.css\";i:403;s:31:\"post-time-to-read/style.min.css\";i:404;s:24:\"post-title/style-rtl.css\";i:405;s:28:\"post-title/style-rtl.min.css\";i:406;s:20:\"post-title/style.css\";i:407;s:24:\"post-title/style.min.css\";i:408;s:26:\"preformatted/style-rtl.css\";i:409;s:30:\"preformatted/style-rtl.min.css\";i:410;s:22:\"preformatted/style.css\";i:411;s:26:\"preformatted/style.min.css\";i:412;s:24:\"pullquote/editor-rtl.css\";i:413;s:28:\"pullquote/editor-rtl.min.css\";i:414;s:20:\"pullquote/editor.css\";i:415;s:24:\"pullquote/editor.min.css\";i:416;s:23:\"pullquote/style-rtl.css\";i:417;s:27:\"pullquote/style-rtl.min.css\";i:418;s:19:\"pullquote/style.css\";i:419;s:23:\"pullquote/style.min.css\";i:420;s:23:\"pullquote/theme-rtl.css\";i:421;s:27:\"pullquote/theme-rtl.min.css\";i:422;s:19:\"pullquote/theme.css\";i:423;s:23:\"pullquote/theme.min.css\";i:424;s:39:\"query-pagination-numbers/editor-rtl.css\";i:425;s:43:\"query-pagination-numbers/editor-rtl.min.css\";i:426;s:35:\"query-pagination-numbers/editor.css\";i:427;s:39:\"query-pagination-numbers/editor.min.css\";i:428;s:31:\"query-pagination/editor-rtl.css\";i:429;s:35:\"query-pagination/editor-rtl.min.css\";i:430;s:27:\"query-pagination/editor.css\";i:431;s:31:\"query-pagination/editor.min.css\";i:432;s:30:\"query-pagination/style-rtl.css\";i:433;s:34:\"query-pagination/style-rtl.min.css\";i:434;s:26:\"query-pagination/style.css\";i:435;s:30:\"query-pagination/style.min.css\";i:436;s:25:\"query-title/style-rtl.css\";i:437;s:29:\"query-title/style-rtl.min.css\";i:438;s:21:\"query-title/style.css\";i:439;s:25:\"query-title/style.min.css\";i:440;s:25:\"query-total/style-rtl.css\";i:441;s:29:\"query-total/style-rtl.min.css\";i:442;s:21:\"query-total/style.css\";i:443;s:25:\"query-total/style.min.css\";i:444;s:20:\"query/editor-rtl.css\";i:445;s:24:\"query/editor-rtl.min.css\";i:446;s:16:\"query/editor.css\";i:447;s:20:\"query/editor.min.css\";i:448;s:19:\"quote/style-rtl.css\";i:449;s:23:\"quote/style-rtl.min.css\";i:450;s:15:\"quote/style.css\";i:451;s:19:\"quote/style.min.css\";i:452;s:19:\"quote/theme-rtl.css\";i:453;s:23:\"quote/theme-rtl.min.css\";i:454;s:15:\"quote/theme.css\";i:455;s:19:\"quote/theme.min.css\";i:456;s:23:\"read-more/style-rtl.css\";i:457;s:27:\"read-more/style-rtl.min.css\";i:458;s:19:\"read-more/style.css\";i:459;s:23:\"read-more/style.min.css\";i:460;s:18:\"rss/editor-rtl.css\";i:461;s:22:\"rss/editor-rtl.min.css\";i:462;s:14:\"rss/editor.css\";i:463;s:18:\"rss/editor.min.css\";i:464;s:17:\"rss/style-rtl.css\";i:465;s:21:\"rss/style-rtl.min.css\";i:466;s:13:\"rss/style.css\";i:467;s:17:\"rss/style.min.css\";i:468;s:21:\"search/editor-rtl.css\";i:469;s:25:\"search/editor-rtl.min.css\";i:470;s:17:\"search/editor.css\";i:471;s:21:\"search/editor.min.css\";i:472;s:20:\"search/style-rtl.css\";i:473;s:24:\"search/style-rtl.min.css\";i:474;s:16:\"search/style.css\";i:475;s:20:\"search/style.min.css\";i:476;s:20:\"search/theme-rtl.css\";i:477;s:24:\"search/theme-rtl.min.css\";i:478;s:16:\"search/theme.css\";i:479;s:20:\"search/theme.min.css\";i:480;s:24:\"separator/editor-rtl.css\";i:481;s:28:\"separator/editor-rtl.min.css\";i:482;s:20:\"separator/editor.css\";i:483;s:24:\"separator/editor.min.css\";i:484;s:23:\"separator/style-rtl.css\";i:485;s:27:\"separator/style-rtl.min.css\";i:486;s:19:\"separator/style.css\";i:487;s:23:\"separator/style.min.css\";i:488;s:23:\"separator/theme-rtl.css\";i:489;s:27:\"separator/theme-rtl.min.css\";i:490;s:19:\"separator/theme.css\";i:491;s:23:\"separator/theme.min.css\";i:492;s:24:\"shortcode/editor-rtl.css\";i:493;s:28:\"shortcode/editor-rtl.min.css\";i:494;s:20:\"shortcode/editor.css\";i:495;s:24:\"shortcode/editor.min.css\";i:496;s:24:\"site-logo/editor-rtl.css\";i:497;s:28:\"site-logo/editor-rtl.min.css\";i:498;s:20:\"site-logo/editor.css\";i:499;s:24:\"site-logo/editor.min.css\";i:500;s:23:\"site-logo/style-rtl.css\";i:501;s:27:\"site-logo/style-rtl.min.css\";i:502;s:19:\"site-logo/style.css\";i:503;s:23:\"site-logo/style.min.css\";i:504;s:27:\"site-tagline/editor-rtl.css\";i:505;s:31:\"site-tagline/editor-rtl.min.css\";i:506;s:23:\"site-tagline/editor.css\";i:507;s:27:\"site-tagline/editor.min.css\";i:508;s:26:\"site-tagline/style-rtl.css\";i:509;s:30:\"site-tagline/style-rtl.min.css\";i:510;s:22:\"site-tagline/style.css\";i:511;s:26:\"site-tagline/style.min.css\";i:512;s:25:\"site-title/editor-rtl.css\";i:513;s:29:\"site-title/editor-rtl.min.css\";i:514;s:21:\"site-title/editor.css\";i:515;s:25:\"site-title/editor.min.css\";i:516;s:24:\"site-title/style-rtl.css\";i:517;s:28:\"site-title/style-rtl.min.css\";i:518;s:20:\"site-title/style.css\";i:519;s:24:\"site-title/style.min.css\";i:520;s:26:\"social-link/editor-rtl.css\";i:521;s:30:\"social-link/editor-rtl.min.css\";i:522;s:22:\"social-link/editor.css\";i:523;s:26:\"social-link/editor.min.css\";i:524;s:27:\"social-links/editor-rtl.css\";i:525;s:31:\"social-links/editor-rtl.min.css\";i:526;s:23:\"social-links/editor.css\";i:527;s:27:\"social-links/editor.min.css\";i:528;s:26:\"social-links/style-rtl.css\";i:529;s:30:\"social-links/style-rtl.min.css\";i:530;s:22:\"social-links/style.css\";i:531;s:26:\"social-links/style.min.css\";i:532;s:21:\"spacer/editor-rtl.css\";i:533;s:25:\"spacer/editor-rtl.min.css\";i:534;s:17:\"spacer/editor.css\";i:535;s:21:\"spacer/editor.min.css\";i:536;s:20:\"spacer/style-rtl.css\";i:537;s:24:\"spacer/style-rtl.min.css\";i:538;s:16:\"spacer/style.css\";i:539;s:20:\"spacer/style.min.css\";i:540;s:23:\"tab-list/editor-rtl.css\";i:541;s:27:\"tab-list/editor-rtl.min.css\";i:542;s:19:\"tab-list/editor.css\";i:543;s:23:\"tab-list/editor.min.css\";i:544;s:22:\"tab-list/style-rtl.css\";i:545;s:26:\"tab-list/style-rtl.min.css\";i:546;s:18:\"tab-list/style.css\";i:547;s:22:\"tab-list/style.min.css\";i:548;s:23:\"tab-panel/style-rtl.css\";i:549;s:27:\"tab-panel/style-rtl.min.css\";i:550;s:19:\"tab-panel/style.css\";i:551;s:23:\"tab-panel/style.min.css\";i:552;s:20:\"table/editor-rtl.css\";i:553;s:24:\"table/editor-rtl.min.css\";i:554;s:16:\"table/editor.css\";i:555;s:20:\"table/editor.min.css\";i:556;s:19:\"table/style-rtl.css\";i:557;s:23:\"table/style-rtl.min.css\";i:558;s:15:\"table/style.css\";i:559;s:19:\"table/style.min.css\";i:560;s:19:\"table/theme-rtl.css\";i:561;s:23:\"table/theme-rtl.min.css\";i:562;s:15:\"table/theme.css\";i:563;s:19:\"table/theme.min.css\";i:564;s:18:\"tabs/style-rtl.css\";i:565;s:22:\"tabs/style-rtl.min.css\";i:566;s:14:\"tabs/style.css\";i:567;s:18:\"tabs/style.min.css\";i:568;s:23:\"tag-cloud/style-rtl.css\";i:569;s:27:\"tag-cloud/style-rtl.min.css\";i:570;s:19:\"tag-cloud/style.css\";i:571;s:23:\"tag-cloud/style.min.css\";i:572;s:28:\"template-part/editor-rtl.css\";i:573;s:32:\"template-part/editor-rtl.min.css\";i:574;s:24:\"template-part/editor.css\";i:575;s:28:\"template-part/editor.min.css\";i:576;s:27:\"template-part/theme-rtl.css\";i:577;s:31:\"template-part/theme-rtl.min.css\";i:578;s:23:\"template-part/theme.css\";i:579;s:27:\"template-part/theme.min.css\";i:580;s:24:\"term-count/style-rtl.css\";i:581;s:28:\"term-count/style-rtl.min.css\";i:582;s:20:\"term-count/style.css\";i:583;s:24:\"term-count/style.min.css\";i:584;s:30:\"term-description/style-rtl.css\";i:585;s:34:\"term-description/style-rtl.min.css\";i:586;s:26:\"term-description/style.css\";i:587;s:30:\"term-description/style.min.css\";i:588;s:23:\"term-name/style-rtl.css\";i:589;s:27:\"term-name/style-rtl.min.css\";i:590;s:19:\"term-name/style.css\";i:591;s:23:\"term-name/style.min.css\";i:592;s:28:\"term-template/editor-rtl.css\";i:593;s:32:\"term-template/editor-rtl.min.css\";i:594;s:24:\"term-template/editor.css\";i:595;s:28:\"term-template/editor.min.css\";i:596;s:27:\"term-template/style-rtl.css\";i:597;s:31:\"term-template/style-rtl.min.css\";i:598;s:23:\"term-template/style.css\";i:599;s:27:\"term-template/style.min.css\";i:600;s:27:\"text-columns/editor-rtl.css\";i:601;s:31:\"text-columns/editor-rtl.min.css\";i:602;s:23:\"text-columns/editor.css\";i:603;s:27:\"text-columns/editor.min.css\";i:604;s:26:\"text-columns/style-rtl.css\";i:605;s:30:\"text-columns/style-rtl.min.css\";i:606;s:22:\"text-columns/style.css\";i:607;s:26:\"text-columns/style.min.css\";i:608;s:19:\"verse/style-rtl.css\";i:609;s:23:\"verse/style-rtl.min.css\";i:610;s:15:\"verse/style.css\";i:611;s:19:\"verse/style.min.css\";i:612;s:20:\"video/editor-rtl.css\";i:613;s:24:\"video/editor-rtl.min.css\";i:614;s:16:\"video/editor.css\";i:615;s:20:\"video/editor.min.css\";i:616;s:19:\"video/style-rtl.css\";i:617;s:23:\"video/style-rtl.min.css\";i:618;s:15:\"video/style.css\";i:619;s:19:\"video/style.min.css\";i:620;s:19:\"video/theme-rtl.css\";i:621;s:23:\"video/theme-rtl.min.css\";i:622;s:15:\"video/theme.css\";i:623;s:19:\"video/theme.min.css\";}}','on'),(108,'widget_pages','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(109,'widget_calendar','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(110,'widget_archives','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(111,'widget_media_audio','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(112,'widget_media_image','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(113,'widget_media_gallery','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(114,'widget_media_video','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(115,'widget_meta','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(116,'widget_search','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(117,'widget_recent-posts','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(118,'widget_recent-comments','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(119,'widget_tag_cloud','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(120,'widget_nav_menu','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(121,'widget_custom_html','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(128,'action_scheduler_hybrid_store_demarkation','6','auto'),(131,'_transient_wp_styles_for_blocks','a:2:{s:4:\"hash\";s:32:\"8c0c35498911f43de6ce86e1b602d2b8\";s:6:\"blocks\";a:10:{s:32:\"832dc2d864d79097d8b8b493ad93453b\";s:0:\"\";s:32:\"45d3e0c4afcbd8cf25cb1ba51abfb3d7\";s:46:\":root :where(.wp-block-icon svg){width: 24px;}\";s:32:\"feca6e996f694be2d29599793228e0d7\";s:0:\"\";s:32:\"5eef131663eddaf830554df656fc2968\";s:324:\":where(.wp-block-gallery.is-layout-flex){gap: var( --wp--style--gallery-gap-default, var( --gallery-block--gutter-size, var( --wp--style--block-gap, 0.5em ) ) );}:where(.wp-block-gallery.is-layout-grid){gap: var( --wp--style--gallery-gap-default, var( --gallery-block--gutter-size, var( --wp--style--block-gap, 0.5em ) ) );}\";s:32:\"c99c05932c6685777ec5b856698fcc7d\";s:118:\":where(.wp-block-latest-posts.is-layout-flex){gap: 1.25em;}:where(.wp-block-latest-posts.is-layout-grid){gap: 1.25em;}\";s:32:\"dec8d648f30b13caec8e61374591787d\";s:120:\":where(.wp-block-post-template.is-layout-flex){gap: 1.25em;}:where(.wp-block-post-template.is-layout-grid){gap: 1.25em;}\";s:32:\"6c35533f7a92cce94808323603db9fc8\";s:120:\":where(.wp-block-term-template.is-layout-flex){gap: 1.25em;}:where(.wp-block-term-template.is-layout-grid){gap: 1.25em;}\";s:32:\"6a0505cd5c78a87ed77570cda43c1132\";s:102:\":where(.wp-block-columns.is-layout-flex){gap: 2em;}:where(.wp-block-columns.is-layout-grid){gap: 2em;}\";s:32:\"25a66f156386551185570f72a9f7d44e\";s:69:\":root :where(.wp-block-pullquote){font-size: 1.5em;line-height: 1.6;}\";s:32:\"f0b0c0ec3de21a889b2f51ae0c91357a\";s:0:\"\";}}','on'),(406,'product_brand_children','a:0:{}','auto'),(437,'_transient_wc_attribute_taxonomies','a:0:{}','on'),(409,'woocommerce_checkout_phone_field','optional','auto'),(410,'woocommerce_checkout_company_field','hidden','auto'),(411,'woocommerce_checkout_address_2_field','optional','auto'),(412,'_transient_timeout_wc_blocks_query_5363a57d92ddac380bcea0733b79eaad','1797350381','off'),(413,'_transient_wc_blocks_query_5363a57d92ddac380bcea0733b79eaad','a:2:{s:7:\"version\";s:17:\"1794758239.724357\";s:5:\"value\";a:4:{i:0;i:52;i:1;i:50;i:2;i:48;i:3;i:46;}}','off'),(414,'_transient_timeout_wc_shipping_method_count','1797350383','off'),(415,'_transient_wc_shipping_method_count','a:4:{s:7:\"version\";s:17:\"1794758167.584753\";s:6:\"legacy\";i:0;s:7:\"enabled\";i:2;s:8:\"disabled\";i:0;}','off'),(419,'category_children','a:0:{}','auto'),(421,'action_scheduler_lock_async-request-runner','6af9d7d58be896.19218411|1794758673','no'),(425,'_transient_timeout_woocommerce_block_asset_resource_hints','1795363434','off'),(423,'_transient_timeout_woocommerce_marketplace_promotions_v2','1794845028','off'),(424,'_transient_woocommerce_marketplace_promotions_v2','a:1:{s:6:\"promos\";a:1:{i:0;a:10:{s:2:\"id\";s:22:\"product-bundles-orders\";s:6:\"format\";s:21:\"rule-based-promo-card\";s:13:\"date_from_gmt\";s:16:\"2026-11-09 00:00\";s:11:\"date_to_gmt\";s:16:\"2026-11-23 23:59\";s:5:\"pages\";a:1:{i:0;a:1:{s:4:\"page\";s:9:\"wc-orders\";}}s:5:\"title\";a:1:{s:5:\"en_US\";s:34:\"Sell products together as a bundle\";}s:7:\"content\";a:1:{s:5:\"en_US\";s:101:\"Turn products you already sell into kits, gift sets, or multipacks, with an optional bundle discount.\";}s:9:\"cta_label\";a:1:{s:5:\"en_US\";s:21:\"Start selling bundles\";}s:8:\"cta_link\";s:94:\"https://woocommerce.com/products/product-bundles/?utm_source=ordersscreen&utm_campaign=bundles\";s:11:\"local_rules\";a:5:{i:0;a:4:{s:4:\"type\";s:6:\"option\";s:11:\"option_name\";s:26:\"woocommerce_allow_tracking\";s:9:\"operation\";s:1:\"=\";s:5:\"value\";s:3:\"yes\";}i:1;a:3:{s:4:\"type\";s:11:\"order_count\";s:9:\"operation\";s:2:\">=\";s:5:\"value\";i:100;}i:2;a:3:{s:4:\"type\";s:11:\"order_count\";s:9:\"operation\";s:1:\"<\";s:5:\"value\";i:500;}i:3;a:3:{s:4:\"type\";s:13:\"product_count\";s:9:\"operation\";s:2:\">=\";s:5:\"value\";i:10;}i:4;a:2:{s:4:\"type\";s:3:\"not\";s:7:\"operand\";a:2:{s:4:\"type\";s:2:\"or\";s:8:\"operands\";a:6:{i:0;a:2:{s:4:\"type\";s:17:\"plugins_activated\";s:7:\"plugins\";a:1:{i:0;s:27:\"woocommerce-product-bundles\";}}i:1;a:2:{s:4:\"type\";s:17:\"plugins_activated\";s:7:\"plugins\";a:1:{i:0;s:30:\"woocommerce-composite-products\";}}i:2;a:2:{s:4:\"type\";s:17:\"plugins_activated\";s:7:\"plugins\";a:1:{i:0;s:18:\"woo-product-bundle\";}}i:3;a:2:{s:4:\"type\";s:17:\"plugins_activated\";s:7:\"plugins\";a:1:{i:0;s:26:\"woo-product-bundle-premium\";}}i:4;a:2:{s:4:\"type\";s:17:\"plugins_activated\";s:7:\"plugins\";a:1:{i:0;s:32:\"yith-woocommerce-product-bundles\";}}i:5;a:2:{s:4:\"type\";s:17:\"plugins_activated\";s:7:\"plugins\";a:1:{i:0;s:24:\"yith-woocommerce-bundles\";}}}}}}}}}','off'),(426,'_transient_woocommerce_block_asset_resource_hints','a:2:{s:5:\"files\";a:2:{s:13:\"cart-frontend\";a:51:{i:0;a:2:{s:4:\"href\";s:155:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-content/plugins/woocommerce/assets/client/blocks/cart-frontend.js?ver=cb3e04ed7b4dc4c2910d\";s:2:\"as\";s:6:\"script\";}i:1;a:2:{s:4:\"href\";s:175:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-content/plugins/woocommerce/assets/client/blocks/wc-cart-checkout-vendors-frontend.js?ver=b30c28d821dad8a78a5f\";s:2:\"as\";s:6:\"script\";}i:2;a:2:{s:4:\"href\";s:118:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-includes/js/dist/vendor/wp-polyfill.min.js?ver=3.15.0\";s:2:\"as\";s:6:\"script\";}i:3;a:2:{s:4:\"href\";s:118:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-includes/js/dist/i18n.min.js?ver=1dfe7db3940c23ea9216\";s:2:\"as\";s:6:\"script\";}i:4;a:2:{s:4:\"href\";s:119:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-includes/js/dist/hooks.min.js?ver=f0f188028580e8dc1255\";s:2:\"as\";s:6:\"script\";}i:5;a:2:{s:4:\"href\";s:172:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-content/plugins/woocommerce/assets/client/blocks/wc-cart-checkout-base-frontend.js?ver=8f32341b999ba2f92aa6\";s:2:\"as\";s:6:\"script\";}i:6;a:2:{s:4:\"href\";s:114:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-includes/js/dist/vendor/react.min.js?ver=18.3.1.1\";s:2:\"as\";s:6:\"script\";}i:7;a:2:{s:4:\"href\";s:124:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-includes/js/dist/vendor/react-jsx-runtime.min.js?ver=18.3.1\";s:2:\"as\";s:6:\"script\";}i:8;a:2:{s:4:\"href\";s:157:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-content/plugins/woocommerce/assets/client/blocks/blocks-checkout.js?ver=b15fd6f6c74090a7cde5\";s:2:\"as\";s:6:\"script\";}i:9;a:2:{s:4:\"href\";s:118:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-includes/js/dist/vendor/react-dom.min.js?ver=18.3.1.1\";s:2:\"as\";s:6:\"script\";}i:10;a:2:{s:4:\"href\";s:164:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-content/plugins/woocommerce/assets/client/blocks/blocks-checkout-events.js?ver=1cd9ffa6e3cff96ad1b2\";s:2:\"as\";s:6:\"script\";}i:11;a:2:{s:4:\"href\";s:150:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-content/plugins/woocommerce/assets/client/blocks/wc-types.js?ver=9de734d905df5d5a164b\";s:2:\"as\";s:6:\"script\";}i:12;a:2:{s:4:\"href\";s:159:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-content/plugins/woocommerce/assets/client/blocks/blocks-components.js?ver=b5582e02dd0942e65d3f\";s:2:\"as\";s:6:\"script\";}i:13;a:2:{s:4:\"href\";s:156:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-content/plugins/woocommerce/assets/client/blocks/wc-blocks-data.js?ver=797abc4f118b1098ecd2\";s:2:\"as\";s:6:\"script\";}i:14;a:2:{s:4:\"href\";s:160:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-content/plugins/woocommerce/assets/client/blocks/wc-blocks-registry.js?ver=a4f892e7d2998e55dd17\";s:2:\"as\";s:6:\"script\";}i:15;a:2:{s:4:\"href\";s:153:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-content/plugins/woocommerce/assets/client/blocks/wc-settings.js?ver=39ec5ab05e9783d0d5a5\";s:2:\"as\";s:6:\"script\";}i:16;a:2:{s:4:\"href\";s:123:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-includes/js/dist/api-fetch.min.js?ver=6f2a4faeee3c722b1e57\";s:2:\"as\";s:6:\"script\";}i:17;a:2:{s:4:\"href\";s:126:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-includes/js/dist/private-apis.min.js?ver=eb85f28c4c729bb4f002\";s:2:\"as\";s:6:\"script\";}i:18;a:2:{s:4:\"href\";s:117:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-includes/js/dist/url.min.js?ver=7b0de086d4ae11d55704\";s:2:\"as\";s:6:\"script\";}i:19;a:2:{s:4:\"href\";s:118:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-includes/js/dist/data.min.js?ver=14a216e0932d72c22976\";s:2:\"as\";s:6:\"script\";}i:20;a:2:{s:4:\"href\";s:121:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-includes/js/dist/compose.min.js?ver=0e8bde2a499ea6073b42\";s:2:\"as\";s:6:\"script\";}i:21;a:2:{s:4:\"href\";s:124:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-includes/js/dist/deprecated.min.js?ver=fe587bac92b7d0ef760e\";s:2:\"as\";s:6:\"script\";}i:22;a:2:{s:4:\"href\";s:117:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-includes/js/dist/dom.min.js?ver=c95f94cbbc1ac3fde84f\";s:2:\"as\";s:6:\"script\";}i:23;a:2:{s:4:\"href\";s:121:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-includes/js/dist/element.min.js?ver=4a4370b2b349066fd440\";s:2:\"as\";s:6:\"script\";}i:24;a:2:{s:4:\"href\";s:125:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-includes/js/dist/escape-html.min.js?ver=87ebe53e97bba59805a5\";s:2:\"as\";s:6:\"script\";}i:25;a:2:{s:4:\"href\";s:130:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-includes/js/dist/is-shallow-equal.min.js?ver=7ad271045c1fe60f5496\";s:2:\"as\";s:6:\"script\";}i:26;a:2:{s:4:\"href\";s:122:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-includes/js/dist/keycodes.min.js?ver=d0b4204e4bbeb412df6e\";s:2:\"as\";s:6:\"script\";}i:27;a:2:{s:4:\"href\";s:128:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-includes/js/dist/priority-queue.min.js?ver=6c0aa59b65d55dfd509b\";s:2:\"as\";s:6:\"script\";}i:28;a:2:{s:4:\"href\";s:126:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-includes/js/dist/undo-manager.min.js?ver=4554fce6276d8910a4ae\";s:2:\"as\";s:6:\"script\";}i:29;a:2:{s:4:\"href\";s:127:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-includes/js/dist/redux-routine.min.js?ver=acca2b4857d83ad1790e\";s:2:\"as\";s:6:\"script\";}i:30;a:2:{s:4:\"href\";s:127:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-includes/js/dist/data-controls.min.js?ver=7e8f932da184d5537725\";s:2:\"as\";s:6:\"script\";}i:31;a:2:{s:4:\"href\";s:127:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-includes/js/dist/html-entities.min.js?ver=a976ff3a0f00bc2999a3\";s:2:\"as\";s:6:\"script\";}i:32;a:2:{s:4:\"href\";s:121:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-includes/js/dist/notices.min.js?ver=c09a068fdab0eb465e14\";s:2:\"as\";s:6:\"script\";}i:33;a:2:{s:4:\"href\";s:124:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-includes/js/dist/components.min.js?ver=9b751f17060211272a5c\";s:2:\"as\";s:6:\"script\";}i:34;a:2:{s:4:\"href\";s:118:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-includes/js/dist/a11y.min.js?ver=31c6cec5a4ff7aff483d\";s:2:\"as\";s:6:\"script\";}i:35;a:2:{s:4:\"href\";s:123:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-includes/js/dist/dom-ready.min.js?ver=3fe927cab37bf38d6a23\";s:2:\"as\";s:6:\"script\";}i:36;a:2:{s:4:\"href\";s:118:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-includes/js/dist/date.min.js?ver=8173fc0fc12b7bb7eaf0\";s:2:\"as\";s:6:\"script\";}i:37;a:2:{s:4:\"href\";s:113:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-includes/js/dist/vendor/moment.min.js?ver=2.30.1\";s:2:\"as\";s:6:\"script\";}i:38;a:2:{s:4:\"href\";s:124:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-includes/js/dist/primitives.min.js?ver=44cc5a35c7b9fe07a838\";s:2:\"as\";s:6:\"script\";}i:39;a:2:{s:4:\"href\";s:123:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-includes/js/dist/rich-text.min.js?ver=3e5852e42cee1c239bae\";s:2:\"as\";s:6:\"script\";}i:40;a:2:{s:4:\"href\";s:119:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-includes/js/dist/theme.min.js?ver=56a75cc08ae66c1fcb7a\";s:2:\"as\";s:6:\"script\";}i:41;a:2:{s:4:\"href\";s:121:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-includes/js/dist/warning.min.js?ver=a0978839debc564a6608\";s:2:\"as\";s:6:\"script\";}i:42;a:2:{s:4:\"href\";s:162:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-content/plugins/woocommerce/assets/client/blocks/wc-blocks-middleware.js?ver=2c049fe250c153b7cac8\";s:2:\"as\";s:6:\"script\";}i:43;a:2:{s:4:\"href\";s:155:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-content/plugins/woocommerce/assets/client/admin/sanitize/index.js?ver=fb82060d3ed111fad545\";s:2:\"as\";s:6:\"script\";}i:44;a:2:{s:4:\"href\";s:166:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-content/plugins/woocommerce/assets/client/blocks/wc-blocks-shared-context.js?ver=621353d8a3a7c8d44b41\";s:2:\"as\";s:6:\"script\";}i:45;a:2:{s:4:\"href\";s:163:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-content/plugins/woocommerce/assets/client/blocks/wc-blocks-shared-hocs.js?ver=781196b1e16b60e862cb\";s:2:\"as\";s:6:\"script\";}i:46;a:2:{s:4:\"href\";s:154:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-content/plugins/woocommerce/assets/client/blocks/price-format.js?ver=0df720e448f7ab3c5d0d\";s:2:\"as\";s:6:\"script\";}i:47;a:2:{s:4:\"href\";s:119:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-includes/js/dist/autop.min.js?ver=4e10a18cb6f21a043fc0\";s:2:\"as\";s:6:\"script\";}i:48;a:2:{s:4:\"href\";s:121:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-includes/js/dist/plugins.min.js?ver=673d1e05ca49004ab160\";s:2:\"as\";s:6:\"script\";}i:49;a:2:{s:4:\"href\";s:126:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-includes/js/dist/style-engine.min.js?ver=914befb08774033e6265\";s:2:\"as\";s:6:\"script\";}i:50;a:2:{s:4:\"href\";s:123:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-includes/js/dist/wordcount.min.js?ver=f0b1f0e977b2ff6e0132\";s:2:\"as\";s:6:\"script\";}}s:17:\"checkout-frontend\";a:50:{i:0;a:2:{s:4:\"href\";s:159:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-content/plugins/woocommerce/assets/client/blocks/checkout-frontend.js?ver=54f60916fe6b1068e4c7\";s:2:\"as\";s:6:\"script\";}i:1;a:2:{s:4:\"href\";s:175:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-content/plugins/woocommerce/assets/client/blocks/wc-cart-checkout-vendors-frontend.js?ver=b30c28d821dad8a78a5f\";s:2:\"as\";s:6:\"script\";}i:2;a:2:{s:4:\"href\";s:118:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-includes/js/dist/vendor/wp-polyfill.min.js?ver=3.15.0\";s:2:\"as\";s:6:\"script\";}i:3;a:2:{s:4:\"href\";s:118:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-includes/js/dist/i18n.min.js?ver=1dfe7db3940c23ea9216\";s:2:\"as\";s:6:\"script\";}i:4;a:2:{s:4:\"href\";s:119:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-includes/js/dist/hooks.min.js?ver=f0f188028580e8dc1255\";s:2:\"as\";s:6:\"script\";}i:5;a:2:{s:4:\"href\";s:172:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-content/plugins/woocommerce/assets/client/blocks/wc-cart-checkout-base-frontend.js?ver=8f32341b999ba2f92aa6\";s:2:\"as\";s:6:\"script\";}i:6;a:2:{s:4:\"href\";s:114:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-includes/js/dist/vendor/react.min.js?ver=18.3.1.1\";s:2:\"as\";s:6:\"script\";}i:7;a:2:{s:4:\"href\";s:124:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-includes/js/dist/vendor/react-jsx-runtime.min.js?ver=18.3.1\";s:2:\"as\";s:6:\"script\";}i:8;a:2:{s:4:\"href\";s:157:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-content/plugins/woocommerce/assets/client/blocks/blocks-checkout.js?ver=b15fd6f6c74090a7cde5\";s:2:\"as\";s:6:\"script\";}i:9;a:2:{s:4:\"href\";s:118:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-includes/js/dist/vendor/react-dom.min.js?ver=18.3.1.1\";s:2:\"as\";s:6:\"script\";}i:10;a:2:{s:4:\"href\";s:164:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-content/plugins/woocommerce/assets/client/blocks/blocks-checkout-events.js?ver=1cd9ffa6e3cff96ad1b2\";s:2:\"as\";s:6:\"script\";}i:11;a:2:{s:4:\"href\";s:150:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-content/plugins/woocommerce/assets/client/blocks/wc-types.js?ver=9de734d905df5d5a164b\";s:2:\"as\";s:6:\"script\";}i:12;a:2:{s:4:\"href\";s:159:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-content/plugins/woocommerce/assets/client/blocks/blocks-components.js?ver=b5582e02dd0942e65d3f\";s:2:\"as\";s:6:\"script\";}i:13;a:2:{s:4:\"href\";s:156:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-content/plugins/woocommerce/assets/client/blocks/wc-blocks-data.js?ver=797abc4f118b1098ecd2\";s:2:\"as\";s:6:\"script\";}i:14;a:2:{s:4:\"href\";s:160:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-content/plugins/woocommerce/assets/client/blocks/wc-blocks-registry.js?ver=a4f892e7d2998e55dd17\";s:2:\"as\";s:6:\"script\";}i:15;a:2:{s:4:\"href\";s:153:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-content/plugins/woocommerce/assets/client/blocks/wc-settings.js?ver=39ec5ab05e9783d0d5a5\";s:2:\"as\";s:6:\"script\";}i:16;a:2:{s:4:\"href\";s:123:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-includes/js/dist/api-fetch.min.js?ver=6f2a4faeee3c722b1e57\";s:2:\"as\";s:6:\"script\";}i:17;a:2:{s:4:\"href\";s:126:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-includes/js/dist/private-apis.min.js?ver=eb85f28c4c729bb4f002\";s:2:\"as\";s:6:\"script\";}i:18;a:2:{s:4:\"href\";s:117:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-includes/js/dist/url.min.js?ver=7b0de086d4ae11d55704\";s:2:\"as\";s:6:\"script\";}i:19;a:2:{s:4:\"href\";s:118:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-includes/js/dist/data.min.js?ver=14a216e0932d72c22976\";s:2:\"as\";s:6:\"script\";}i:20;a:2:{s:4:\"href\";s:121:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-includes/js/dist/compose.min.js?ver=0e8bde2a499ea6073b42\";s:2:\"as\";s:6:\"script\";}i:21;a:2:{s:4:\"href\";s:124:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-includes/js/dist/deprecated.min.js?ver=fe587bac92b7d0ef760e\";s:2:\"as\";s:6:\"script\";}i:22;a:2:{s:4:\"href\";s:117:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-includes/js/dist/dom.min.js?ver=c95f94cbbc1ac3fde84f\";s:2:\"as\";s:6:\"script\";}i:23;a:2:{s:4:\"href\";s:121:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-includes/js/dist/element.min.js?ver=4a4370b2b349066fd440\";s:2:\"as\";s:6:\"script\";}i:24;a:2:{s:4:\"href\";s:125:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-includes/js/dist/escape-html.min.js?ver=87ebe53e97bba59805a5\";s:2:\"as\";s:6:\"script\";}i:25;a:2:{s:4:\"href\";s:130:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-includes/js/dist/is-shallow-equal.min.js?ver=7ad271045c1fe60f5496\";s:2:\"as\";s:6:\"script\";}i:26;a:2:{s:4:\"href\";s:122:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-includes/js/dist/keycodes.min.js?ver=d0b4204e4bbeb412df6e\";s:2:\"as\";s:6:\"script\";}i:27;a:2:{s:4:\"href\";s:128:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-includes/js/dist/priority-queue.min.js?ver=6c0aa59b65d55dfd509b\";s:2:\"as\";s:6:\"script\";}i:28;a:2:{s:4:\"href\";s:126:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-includes/js/dist/undo-manager.min.js?ver=4554fce6276d8910a4ae\";s:2:\"as\";s:6:\"script\";}i:29;a:2:{s:4:\"href\";s:127:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-includes/js/dist/redux-routine.min.js?ver=acca2b4857d83ad1790e\";s:2:\"as\";s:6:\"script\";}i:30;a:2:{s:4:\"href\";s:127:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-includes/js/dist/data-controls.min.js?ver=7e8f932da184d5537725\";s:2:\"as\";s:6:\"script\";}i:31;a:2:{s:4:\"href\";s:127:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-includes/js/dist/html-entities.min.js?ver=a976ff3a0f00bc2999a3\";s:2:\"as\";s:6:\"script\";}i:32;a:2:{s:4:\"href\";s:121:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-includes/js/dist/notices.min.js?ver=c09a068fdab0eb465e14\";s:2:\"as\";s:6:\"script\";}i:33;a:2:{s:4:\"href\";s:124:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-includes/js/dist/components.min.js?ver=9b751f17060211272a5c\";s:2:\"as\";s:6:\"script\";}i:34;a:2:{s:4:\"href\";s:118:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-includes/js/dist/a11y.min.js?ver=31c6cec5a4ff7aff483d\";s:2:\"as\";s:6:\"script\";}i:35;a:2:{s:4:\"href\";s:123:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-includes/js/dist/dom-ready.min.js?ver=3fe927cab37bf38d6a23\";s:2:\"as\";s:6:\"script\";}i:36;a:2:{s:4:\"href\";s:118:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-includes/js/dist/date.min.js?ver=8173fc0fc12b7bb7eaf0\";s:2:\"as\";s:6:\"script\";}i:37;a:2:{s:4:\"href\";s:113:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-includes/js/dist/vendor/moment.min.js?ver=2.30.1\";s:2:\"as\";s:6:\"script\";}i:38;a:2:{s:4:\"href\";s:124:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-includes/js/dist/primitives.min.js?ver=44cc5a35c7b9fe07a838\";s:2:\"as\";s:6:\"script\";}i:39;a:2:{s:4:\"href\";s:123:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-includes/js/dist/rich-text.min.js?ver=3e5852e42cee1c239bae\";s:2:\"as\";s:6:\"script\";}i:40;a:2:{s:4:\"href\";s:119:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-includes/js/dist/theme.min.js?ver=56a75cc08ae66c1fcb7a\";s:2:\"as\";s:6:\"script\";}i:41;a:2:{s:4:\"href\";s:121:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-includes/js/dist/warning.min.js?ver=a0978839debc564a6608\";s:2:\"as\";s:6:\"script\";}i:42;a:2:{s:4:\"href\";s:162:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-content/plugins/woocommerce/assets/client/blocks/wc-blocks-middleware.js?ver=2c049fe250c153b7cac8\";s:2:\"as\";s:6:\"script\";}i:43;a:2:{s:4:\"href\";s:155:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-content/plugins/woocommerce/assets/client/admin/sanitize/index.js?ver=fb82060d3ed111fad545\";s:2:\"as\";s:6:\"script\";}i:44;a:2:{s:4:\"href\";s:163:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-content/plugins/woocommerce/assets/client/blocks/wc-blocks-shared-hocs.js?ver=781196b1e16b60e862cb\";s:2:\"as\";s:6:\"script\";}i:45;a:2:{s:4:\"href\";s:166:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-content/plugins/woocommerce/assets/client/blocks/wc-blocks-shared-context.js?ver=621353d8a3a7c8d44b41\";s:2:\"as\";s:6:\"script\";}i:46;a:2:{s:4:\"href\";s:154:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-content/plugins/woocommerce/assets/client/blocks/price-format.js?ver=0df720e448f7ab3c5d0d\";s:2:\"as\";s:6:\"script\";}i:47;a:2:{s:4:\"href\";s:119:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-includes/js/dist/autop.min.js?ver=4e10a18cb6f21a043fc0\";s:2:\"as\";s:6:\"script\";}i:48;a:2:{s:4:\"href\";s:121:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-includes/js/dist/plugins.min.js?ver=673d1e05ca49004ab160\";s:2:\"as\";s:6:\"script\";}i:49;a:2:{s:4:\"href\";s:123:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-includes/js/dist/wordcount.min.js?ver=f0b1f0e977b2ff6e0132\";s:2:\"as\";s:6:\"script\";}}}s:7:\"version\";a:3:{s:11:\"woocommerce\";s:6:\"11.3.0\";s:9:\"wordpress\";s:5:\"7.1.4\";s:8:\"site_url\";s:61:\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow\";}}','off'),(314,'woocommerce_admin_install_timestamp','1794758030','auto'),(315,'woocommerce_inbox_variant_assignment','3','auto'),(316,'woocommerce_remote_variant_assignment','119','auto'),(135,'woocommerce_newly_installed','yes','auto'),(353,'woocommerce_coming_soon','no','auto'),(137,'woocommerce_order_stats_has_fulfillment_column','no','off'),(138,'woocommerce_schema_version','920','auto'),(139,'woocommerce_store_address','214 Hollow Lane','on'),(140,'woocommerce_store_address_2','','on'),(141,'woocommerce_store_city','Sacramento','on'),(142,'woocommerce_default_country','US:CA','on'),(143,'woocommerce_store_postcode','95814','on'),(144,'woocommerce_allowed_countries','all','on'),(145,'woocommerce_all_except_countries','','on'),(146,'woocommerce_specific_allowed_countries','','on'),(147,'woocommerce_ship_to_countries','','on'),(148,'woocommerce_specific_ship_to_countries','','on'),(149,'woocommerce_default_customer_address','base','on'),(150,'woocommerce_address_autocomplete_enabled','no','on'),(151,'woocommerce_calc_taxes','no','on'),(152,'woocommerce_enable_coupons','yes','on'),(153,'woocommerce_calc_discounts_sequentially','no','off'),(154,'woocommerce_currency','USD','on'),(155,'woocommerce_currency_pos','left','on'),(156,'woocommerce_price_thousand_sep',',','on'),(157,'woocommerce_price_decimal_sep','.','on'),(158,'woocommerce_price_num_decimals','2','on'),(159,'woocommerce_shop_page_id','7','on'),(160,'woocommerce_cart_redirect_after_add','no','on'),(161,'woocommerce_enable_ajax_add_to_cart','yes','on'),(162,'woocommerce_placeholder_image','6','on'),(163,'woocommerce_weight_unit','lbs','on'),(164,'woocommerce_dimension_unit','in','on'),(165,'woocommerce_enable_reviews','yes','on'),(166,'woocommerce_review_rating_verification_label','yes','off'),(167,'woocommerce_review_rating_verification_required','no','off'),(168,'woocommerce_enable_review_rating','yes','on'),(169,'woocommerce_review_rating_required','yes','off'),(170,'woocommerce_manage_stock','yes','on'),(171,'woocommerce_hold_stock_minutes','60','off'),(172,'woocommerce_notify_low_stock','yes','off'),(173,'woocommerce_notify_no_stock','yes','off'),(174,'woocommerce_notify_backorder','yes','off'),(175,'woocommerce_stock_email_recipient','admin@example.com','off'),(176,'woocommerce_notify_low_stock_amount','2','off'),(177,'woocommerce_notify_no_stock_amount','0','on'),(178,'woocommerce_hide_out_of_stock_items','no','on'),(179,'woocommerce_stock_format','','on'),(180,'woocommerce_file_download_method','force','off'),(181,'woocommerce_downloads_redirect_fallback_allowed','no','off'),(182,'woocommerce_downloads_require_login','no','off'),(183,'woocommerce_downloads_grant_access_after_payment','yes','off'),(184,'woocommerce_downloads_deliver_inline','','off'),(185,'woocommerce_downloads_add_hash_to_filename','yes','on'),(186,'woocommerce_downloads_count_partial','yes','on'),(434,'woocommerce_attribute_lookup_last_product_id_to_process','52','auto'),(188,'woocommerce_attribute_lookup_direct_updates','no','on'),(189,'woocommerce_attribute_lookup_optimized_updates','no','on'),(190,'woocommerce_product_match_featured_image_by_sku','no','on'),(191,'woocommerce_prices_include_tax','no','on'),(192,'woocommerce_tax_based_on','shipping','on'),(193,'woocommerce_shipping_tax_class','inherit','on'),(194,'woocommerce_tax_round_at_subtotal','no','on'),(195,'woocommerce_tax_classes','','on'),(196,'woocommerce_tax_display_shop','excl','on'),(197,'woocommerce_tax_display_cart','excl','on'),(198,'woocommerce_price_display_suffix','','on'),(199,'woocommerce_tax_total_display','itemized','off'),(200,'woocommerce_enable_shipping_calc','yes','off'),(201,'woocommerce_shipping_cost_requires_address','no','on'),(202,'woocommerce_shipping_hide_rates_when_free','no','off'),(203,'woocommerce_ship_to_destination','billing','off'),(204,'woocommerce_shipping_debug_mode','no','on'),(205,'woocommerce_enable_guest_checkout','yes','off'),(206,'woocommerce_enable_checkout_login_reminder','no','off'),(207,'woocommerce_enable_signup_and_login_from_checkout','no','off'),(208,'woocommerce_enable_myaccount_registration','no','off'),(209,'woocommerce_registration_generate_password','yes','off'),(210,'woocommerce_registration_generate_username','yes','off'),(211,'woocommerce_erasure_request_removes_order_data','no','off'),(212,'woocommerce_erasure_request_removes_download_data','no','off'),(213,'woocommerce_allow_bulk_remove_personal_data','no','off'),(214,'woocommerce_registration_privacy_policy_text','Your personal data will be used to support your experience throughout this website, to manage access to your account, and for other purposes described in our [privacy_policy].','on'),(215,'woocommerce_checkout_privacy_policy_text','Your personal data will be used to process your order, support your experience throughout this website, and for other purposes described in our [privacy_policy].','on'),(216,'woocommerce_delete_inactive_accounts','a:2:{s:6:\"number\";s:0:\"\";s:4:\"unit\";s:6:\"months\";}','off'),(217,'woocommerce_trash_pending_orders','','off'),(218,'woocommerce_trash_failed_orders','','off'),(219,'woocommerce_trash_cancelled_orders','','off'),(220,'woocommerce_anonymize_refunded_orders','a:2:{s:6:\"number\";s:0:\"\";s:4:\"unit\";s:6:\"months\";}','off'),(221,'woocommerce_anonymize_completed_orders','a:2:{s:6:\"number\";s:0:\"\";s:4:\"unit\";s:6:\"months\";}','off'),(222,'woocommerce_email_from_address','admin@example.com','off'),(223,'woocommerce_email_reply_to_enabled','no','off'),(224,'woocommerce_email_reply_to_name','','off'),(225,'woocommerce_email_reply_to_address','','off'),(226,'woocommerce_email_header_image','','off'),(227,'woocommerce_email_header_image_width','120','on'),(228,'woocommerce_email_header_alignment','left','on'),(229,'woocommerce_email_font_family','Helvetica','on'),(230,'woocommerce_email_footer_text','{site_title}<br />{store_address}','off'),(231,'woocommerce_email_base_color','#720eec','off'),(232,'woocommerce_email_background_color','#f7f7f7','off'),(233,'woocommerce_email_body_background_color','#ffffff','off'),(234,'woocommerce_email_text_color','#3c3c3c','off'),(235,'woocommerce_email_footer_text_color','#3c3c3c','off'),(236,'woocommerce_email_auto_sync_with_theme','no','off'),(237,'woocommerce_pos_store_address','','on'),(238,'woocommerce_pos_store_phone','','on'),(239,'woocommerce_pos_store_email','admin@example.com','on'),(240,'woocommerce_pos_refund_returns_policy','','on'),(241,'woocommerce_cart_page_id','8','off'),(242,'woocommerce_checkout_page_id','9','off'),(243,'woocommerce_myaccount_page_id','10','off'),(244,'woocommerce_terms_page_id','','off'),(245,'woocommerce_refund_returns_page_id','11','off'),(246,'woocommerce_force_ssl_checkout','no','on'),(247,'woocommerce_unforce_ssl_checkout','no','on'),(248,'woocommerce_checkout_pay_endpoint','order-pay','on'),(249,'woocommerce_checkout_order_received_endpoint','order-received','on'),(250,'woocommerce_myaccount_add_payment_method_endpoint','add-payment-method','on'),(251,'woocommerce_myaccount_delete_payment_method_endpoint','delete-payment-method','on'),(252,'woocommerce_myaccount_set_default_payment_method_endpoint','set-default-payment-method','on'),(253,'woocommerce_myaccount_orders_endpoint','orders','on'),(254,'woocommerce_myaccount_view_order_endpoint','view-order','on'),(255,'woocommerce_myaccount_downloads_endpoint','downloads','on'),(256,'woocommerce_myaccount_edit_account_endpoint','edit-account','on'),(257,'woocommerce_myaccount_edit_address_endpoint','edit-address','on'),(258,'woocommerce_myaccount_payment_methods_endpoint','payment-methods','on'),(259,'woocommerce_myaccount_lost_password_endpoint','lost-password','on'),(260,'woocommerce_logout_endpoint','customer-logout','on'),(261,'woocommerce_allow_tracking','no','on'),(262,'woocommerce_show_marketplace_suggestions','no','off'),(263,'woocommerce_custom_orders_table_enabled','no','on'),(264,'woocommerce_analytics_enabled','yes','on'),(265,'woocommerce_feature_rate_limit_checkout_enabled','no','on'),(266,'woocommerce_feature_order_withdrawal_enabled','no','on'),(267,'woocommerce_queue_flush_rewrite_rules','no','auto'),(268,'woocommerce_feature_order_attribution_enabled','yes','on'),(269,'woocommerce_hpos_datastore_caching_enabled','no','on'),(270,'woocommerce_feature_remote_logging_enabled','yes','on'),(271,'woocommerce_feature_deferred_transactional_emails_enabled','no','on'),(272,'woocommerce_feature_customer_review_request_enabled','no','on'),(273,'woocommerce_feature_email_improvements_enabled','no','on'),(276,'woocommerce_email_improvements_disabled_count','1','auto'),(277,'woocommerce_email_improvements_first_disabled_at','2026-11-15 15:53:47','auto'),(278,'woocommerce_email_improvements_last_disabled_at','2026-11-15 15:53:47','auto'),(279,'woocommerce_feature_blueprint_enabled','yes','on'),(280,'woocommerce_feature_cost_of_goods_sold_enabled','no','on'),(281,'woocommerce_feature_product_gallery_videos_enabled','no','on'),(282,'woocommerce_hpos_fts_index_enabled','no','on'),(283,'woocommerce_feature_block_email_editor_enabled','no','on'),(284,'woocommerce_feature_destroy-empty-sessions_enabled','no','on'),(285,'woocommerce_feature_rest_api_caching_enabled','no','on'),(286,'woocommerce_cart_save_for_later_enabled','no','on'),(287,'woocommerce_product_wishlist_enabled','no','on'),(288,'woocommerce_feature_product_instance_caching_enabled','no','on'),(289,'woocommerce_feature_customer_stock_notifications_enabled','no','on'),(290,'woocommerce_feature_block_editor_unified_assets_enabled','no','on'),(291,'woocommerce_feature_extensible_abilities_enabled','no','on'),(292,'woocommerce_single_image_width','600','on'),(293,'woocommerce_thumbnail_image_width','300','on'),(294,'woocommerce_checkout_highlight_required_fields','yes','on'),(295,'woocommerce_demo_store','no','off'),(296,'wc_downloads_approved_directories_mode','enabled','auto'),(297,'woocommerce_permalinks','a:5:{s:12:\"product_base\";s:7:\"product\";s:13:\"category_base\";s:16:\"product-category\";s:8:\"tag_base\";s:11:\"product-tag\";s:14:\"attribute_base\";s:0:\"\";s:22:\"use_verbose_page_rules\";b:0;}','auto'),(298,'current_theme_supports_woocommerce','yes','auto'),(351,'woocommerce_custom_orders_table_created','yes','auto'),(398,'_transient_timeout_wc_term_counts','1797350252','off'),(399,'_transient_wc_term_counts','a:5:{s:14:\"20_product_cat\";i:2;s:14:\"16_product_cat\";i:5;s:14:\"17_product_cat\";i:4;s:14:\"18_product_cat\";i:2;s:14:\"19_product_cat\";i:2;}','off'),(368,'product_cat_children','a:0:{}','auto'),(303,'default_product_cat','15','auto'),(304,'_site_transient_timeout_wp_theme_files_patterns-ff44684c3ca86926bdc3e7885390da8a','1794759829','off'),(305,'_site_transient_wp_theme_files_patterns-ff44684c3ca86926bdc3e7885390da8a','a:2:{s:7:\"version\";s:5:\"1.0.0\";s:8:\"patterns\";a:0:{}}','off'),(306,'theme_mods_hearth-hollow','a:2:{s:18:\"nav_menu_locations\";a:2:{s:7:\"primary\";i:23;s:6:\"footer\";i:24;}s:18:\"custom_css_post_id\";i:-1;}','auto'),(125,'theme_mods_twentytwentyfive','a:1:{s:18:\"custom_css_post_id\";i:-1;}','auto'),(129,'schema-ActionScheduler_StoreSchema','8.0.1794758021','auto'),(130,'schema-ActionScheduler_LoggerSchema','3.0.1794758021','auto'),(126,'current_theme','Hearth &amp; Hollow','auto'),(127,'theme_switched','','auto'),(307,'recovery_keys','a:0:{}','off'),(354,'woocommerce_store_pages_only','no','auto'),(310,'woocommerce_paypal_settings','a:25:{s:7:\"enabled\";s:2:\"no\";s:5:\"title\";s:6:\"PayPal\";s:11:\"description\";s:85:\"Pay via PayPal; you can pay with your credit card if you don\'t have a PayPal account.\";s:5:\"email\";s:17:\"admin@example.com\";s:8:\"advanced\";s:0:\"\";s:8:\"testmode\";s:2:\"no\";s:13:\"paymentaction\";s:4:\"sale\";s:14:\"paypal_buttons\";s:3:\"yes\";s:14:\"invoice_prefix\";s:3:\"WC-\";s:13:\"send_shipping\";s:3:\"yes\";s:16:\"address_override\";s:2:\"no\";s:5:\"debug\";s:2:\"no\";s:9:\"image_url\";s:0:\"\";s:16:\"ipn_notification\";s:3:\"yes\";s:14:\"receiver_email\";s:17:\"admin@example.com\";s:14:\"identity_token\";s:0:\"\";s:11:\"api_details\";s:0:\"\";s:12:\"api_username\";s:0:\"\";s:12:\"api_password\";s:0:\"\";s:13:\"api_signature\";s:0:\"\";s:20:\"sandbox_api_username\";s:0:\"\";s:20:\"sandbox_api_password\";s:0:\"\";s:21:\"sandbox_api_signature\";s:0:\"\";s:28:\"transact_onboarding_complete\";s:2:\"no\";s:12:\"_should_load\";s:2:\"no\";}','on'),(311,'woocommerce_version','11.3.0','auto'),(312,'woocommerce_db_version','11.3.0-1','auto'),(313,'woocommerce_store_id','98dedad8-df0f-4c6d-a054-8d9f69a4023e','auto'),(346,'_site_transient_timeout_woocommerce_blocks_patterns','1797350151','off'),(320,'_transient_jetpack_autoloader_plugin_paths','a:1:{i:0;s:47:\"C:/wamp64/www/sites/_shared/plugins/woocommerce\";}','on'),(321,'woocommerce_admin_notices','a:0:{}','auto'),(322,'woocommerce_maxmind_geolocation_settings','a:1:{s:15:\"database_prefix\";s:32:\"TvfpDOJC2r0Cyt5wEg7ZGFxywvU6wifX\";}','on'),(323,'_transient_woocommerce_webhook_ids_status_active','a:0:{}','on'),(324,'widget_woocommerce_widget_cart','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(325,'widget_woocommerce_layered_nav_filters','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(326,'widget_woocommerce_layered_nav','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(327,'widget_woocommerce_price_filter','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(328,'widget_woocommerce_product_categories','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(329,'widget_woocommerce_product_search','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(330,'widget_woocommerce_product_tag_cloud','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(331,'widget_woocommerce_products','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(332,'widget_woocommerce_recently_viewed_products','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(333,'widget_woocommerce_top_rated_products','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(334,'widget_woocommerce_recent_reviews','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(335,'widget_woocommerce_rating_filter','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(336,'widget_wc_brands_brand_description','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(337,'widget_woocommerce_brand_nav','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(338,'widget_wc_brands_brand_thumbnails','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(339,'_transient_woocommerce_product_task_has_product_transient','no','on'),(340,'_transient_timeout_as-post-store-dependencies-met','1794844436','off'),(341,'_transient_as-post-store-dependencies-met','yes','off'),(342,'jetpack_options','a:1:{s:14:\"last_heartbeat\";i:1794758036;}','auto'),(343,'_transient_timeout_as_is_ensure_recurring_actions_scheduled','1794761636','off'),(344,'_transient_as_is_ensure_recurring_actions_scheduled','1','off'),(345,'wc_variation_gallery_migration_completed_at','1794758037','auto'),(347,'_site_transient_woocommerce_blocks_patterns','a:2:{s:7:\"version\";s:6:\"11.3.0\";s:8:\"patterns\";a:21:{i:0;a:10:{s:5:\"title\";s:23:\"Coming Soon Entire Site\";s:4:\"slug\";s:35:\"woocommerce/coming-soon-entire-site\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:0:\"\";s:8:\"inserter\";s:5:\"false\";s:13:\"templateTypes\";s:0:\"\";s:6:\"source\";s:27:\"coming-soon-entire-site.php\";}i:1;a:10:{s:5:\"title\";s:22:\"Coming Soon Store Only\";s:4:\"slug\";s:34:\"woocommerce/coming-soon-store-only\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:0:\"\";s:8:\"inserter\";s:5:\"false\";s:13:\"templateTypes\";s:0:\"\";s:6:\"source\";s:26:\"coming-soon-store-only.php\";}i:2;a:10:{s:5:\"title\";s:11:\"Coming Soon\";s:4:\"slug\";s:23:\"woocommerce/coming-soon\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:0:\"\";s:8:\"inserter\";s:5:\"false\";s:13:\"templateTypes\";s:0:\"\";s:6:\"source\";s:15:\"coming-soon.php\";}i:3;a:10:{s:5:\"title\";s:12:\"Large Footer\";s:4:\"slug\";s:31:\"woocommerce-blocks/footer-large\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:25:\"core/template-part/footer\";s:8:\"inserter\";s:0:\"\";s:13:\"templateTypes\";s:0:\"\";s:6:\"source\";s:16:\"footer-large.php\";}i:4;a:10:{s:5:\"title\";s:23:\"Footer with Simple Menu\";s:4:\"slug\";s:37:\"woocommerce-blocks/footer-simple-menu\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:25:\"core/template-part/footer\";s:8:\"inserter\";s:0:\"\";s:13:\"templateTypes\";s:0:\"\";s:6:\"source\";s:22:\"footer-simple-menu.php\";}i:5;a:10:{s:5:\"title\";s:19:\"Footer with 3 Menus\";s:4:\"slug\";s:38:\"woocommerce-blocks/footer-with-3-menus\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:25:\"core/template-part/footer\";s:8:\"inserter\";s:0:\"\";s:13:\"templateTypes\";s:0:\"\";s:6:\"source\";s:23:\"footer-with-3-menus.php\";}i:6;a:10:{s:5:\"title\";s:20:\"Centered Header Menu\";s:4:\"slug\";s:39:\"woocommerce-blocks/header-centered-menu\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:25:\"core/template-part/header\";s:8:\"inserter\";s:0:\"\";s:13:\"templateTypes\";s:0:\"\";s:6:\"source\";s:27:\"header-centered-pattern.php\";}i:7;a:10:{s:5:\"title\";s:23:\"Distraction Free Header\";s:4:\"slug\";s:42:\"woocommerce-blocks/header-distraction-free\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:25:\"core/template-part/header\";s:8:\"inserter\";s:0:\"\";s:13:\"templateTypes\";s:0:\"\";s:6:\"source\";s:27:\"header-distraction-free.php\";}i:8;a:10:{s:5:\"title\";s:16:\"Essential Header\";s:4:\"slug\";s:35:\"woocommerce-blocks/header-essential\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:25:\"core/template-part/header\";s:8:\"inserter\";s:0:\"\";s:13:\"templateTypes\";s:0:\"\";s:6:\"source\";s:20:\"header-essential.php\";}i:9;a:10:{s:5:\"title\";s:12:\"Large Header\";s:4:\"slug\";s:31:\"woocommerce-blocks/header-large\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:25:\"core/template-part/header\";s:8:\"inserter\";s:0:\"\";s:13:\"templateTypes\";s:0:\"\";s:6:\"source\";s:16:\"header-large.php\";}i:10;a:10:{s:5:\"title\";s:14:\"Minimal Header\";s:4:\"slug\";s:33:\"woocommerce-blocks/header-minimal\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:25:\"core/template-part/header\";s:8:\"inserter\";s:0:\"\";s:13:\"templateTypes\";s:0:\"\";s:6:\"source\";s:18:\"header-minimal.php\";}i:11;a:10:{s:5:\"title\";s:33:\"No Products Found - Clear Filters\";s:4:\"slug\";s:43:\"woocommerce/no-products-found-clear-filters\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:0:\"\";s:8:\"inserter\";s:2:\"no\";s:13:\"templateTypes\";s:0:\"\";s:6:\"source\";s:29:\"no-products-found-filters.php\";}i:12;a:10:{s:5:\"title\";s:17:\"No Products Found\";s:4:\"slug\";s:29:\"woocommerce/no-products-found\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:0:\"\";s:8:\"inserter\";s:2:\"no\";s:13:\"templateTypes\";s:0:\"\";s:6:\"source\";s:21:\"no-products-found.php\";}i:13;a:10:{s:5:\"title\";s:19:\"Default Coming Soon\";s:4:\"slug\";s:36:\"woocommerce/page-coming-soon-default\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:0:\"\";s:8:\"inserter\";s:5:\"false\";s:13:\"templateTypes\";s:11:\"coming-soon\";s:6:\"source\";s:28:\"page-coming-soon-default.php\";}i:14;a:10:{s:5:\"title\";s:25:\"Coming Soon Image Gallery\";s:4:\"slug\";s:42:\"woocommerce/page-coming-soon-image-gallery\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:0:\"\";s:8:\"inserter\";s:5:\"false\";s:13:\"templateTypes\";s:11:\"coming-soon\";s:6:\"source\";s:34:\"page-coming-soon-image-gallery.php\";}i:15;a:10:{s:5:\"title\";s:30:\"Coming Soon Minimal Left Image\";s:4:\"slug\";s:47:\"woocommerce/page-coming-soon-minimal-left-image\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:0:\"\";s:8:\"inserter\";s:5:\"false\";s:13:\"templateTypes\";s:11:\"coming-soon\";s:6:\"source\";s:39:\"page-coming-soon-minimal-left-image.php\";}i:16;a:10:{s:5:\"title\";s:24:\"Coming Soon Modern Black\";s:4:\"slug\";s:41:\"woocommerce/page-coming-soon-modern-black\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:0:\"\";s:8:\"inserter\";s:5:\"false\";s:13:\"templateTypes\";s:11:\"coming-soon\";s:6:\"source\";s:33:\"page-coming-soon-modern-black.php\";}i:17;a:10:{s:5:\"title\";s:29:\"Coming Soon Split Right Image\";s:4:\"slug\";s:46:\"woocommerce/page-coming-soon-split-right-image\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:0:\"\";s:8:\"inserter\";s:5:\"false\";s:13:\"templateTypes\";s:11:\"coming-soon\";s:6:\"source\";s:38:\"page-coming-soon-split-right-image.php\";}i:18;a:10:{s:5:\"title\";s:34:\"Coming Soon with Header and Footer\";s:4:\"slug\";s:47:\"woocommerce/page-coming-soon-with-header-footer\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:0:\"\";s:8:\"inserter\";s:5:\"false\";s:13:\"templateTypes\";s:11:\"coming-soon\";s:6:\"source\";s:39:\"page-coming-soon-with-header-footer.php\";}i:19;a:10:{s:5:\"title\";s:14:\"Product Search\";s:4:\"slug\";s:31:\"woocommerce/product-search-form\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:0:\"\";s:8:\"inserter\";s:2:\"no\";s:13:\"templateTypes\";s:0:\"\";s:6:\"source\";s:23:\"product-search-form.php\";}i:20;a:10:{s:5:\"title\";s:16:\"Related Products\";s:4:\"slug\";s:35:\"woocommerce-blocks/related-products\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:0:\"\";s:8:\"inserter\";s:5:\"false\";s:13:\"templateTypes\";s:0:\"\";s:6:\"source\";s:20:\"related-products.php\";}}}','off'),(355,'woocommerce_task_list_hidden','yes','auto'),(356,'woocommerce_onboarding_profile','a:2:{s:7:\"skipped\";b:1;s:9:\"completed\";b:1;}','auto'),(357,'woocommerce_cod_settings','a:6:{s:7:\"enabled\";s:3:\"yes\";s:5:\"title\";s:16:\"Cash on delivery\";s:11:\"description\";s:28:\"Pay when your order arrives.\";s:12:\"instructions\";s:28:\"Pay with cash upon delivery.\";s:18:\"enable_for_methods\";a:0:{}s:18:\"enable_for_virtual\";s:3:\"yes\";}','auto'),(358,'woocommerce_bacs_settings','a:4:{s:7:\"enabled\";s:3:\"yes\";s:5:\"title\";s:20:\"Direct bank transfer\";s:11:\"description\";s:77:\"Use your order number as the payment reference. Orders ship once funds clear.\";s:12:\"instructions\";s:0:\"\";}','auto'),(359,'_transient_shipping-transient-version','1794758167.584753','on'),(360,'woocommerce_flat_rate_1_settings','a:3:{s:5:\"title\";s:17:\"Standard shipping\";s:10:\"tax_status\";s:4:\"none\";s:4:\"cost\";s:1:\"6\";}','auto'),(361,'woocommerce_free_shipping_2_settings','a:4:{s:5:\"title\";s:13:\"Free shipping\";s:8:\"requires\";s:10:\"min_amount\";s:10:\"min_amount\";s:2:\"45\";s:16:\"ignore_discounts\";s:2:\"no\";}','auto'),(362,'_transient_product_query-transient-version','1794758911.608289','on'),(363,'wp_calendar_block_has_published_posts','1','auto'),(371,'_transient_product-transient-version','1794758911.605769','on'),(402,'action_scheduler_migration_status','complete','auto'),(403,'as_has_wp_comment_logs','no','on'),(435,'woocommerce_attribute_lookup_processed_count','0','auto'),(436,'woocommerce_attribute_lookup_regeneration_in_progress','yes','auto');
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
) ENGINE=MyISAM AUTO_INCREMENT=699 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_postmeta`
--

LOCK TABLES `wp_postmeta` WRITE;
/*!40000 ALTER TABLE `wp_postmeta` DISABLE KEYS */;
INSERT INTO `wp_postmeta` VALUES (5,16,'_wp_page_template','template-tasting-table.php'),(2,3,'_wp_page_template','default'),(3,6,'_wp_attached_file','woocommerce-placeholder.webp'),(4,6,'_wp_attachment_metadata','a:6:{s:5:\"width\";i:1200;s:6:\"height\";i:1200;s:4:\"file\";s:28:\"woocommerce-placeholder.webp\";s:8:\"filesize\";i:9892;s:5:\"sizes\";a:4:{s:6:\"medium\";a:5:{s:4:\"file\";s:36:\"woocommerce-placeholder-300x300.webp\";s:5:\"width\";i:300;s:6:\"height\";i:300;s:9:\"mime-type\";s:10:\"image/webp\";s:8:\"filesize\";i:1362;}s:5:\"large\";a:5:{s:4:\"file\";s:38:\"woocommerce-placeholder-1024x1024.webp\";s:5:\"width\";i:1024;s:6:\"height\";i:1024;s:9:\"mime-type\";s:10:\"image/webp\";s:8:\"filesize\";i:6032;}s:9:\"thumbnail\";a:5:{s:4:\"file\";s:36:\"woocommerce-placeholder-150x150.webp\";s:5:\"width\";i:150;s:6:\"height\";i:150;s:9:\"mime-type\";s:10:\"image/webp\";s:8:\"filesize\";i:662;}s:12:\"medium_large\";a:5:{s:4:\"file\";s:36:\"woocommerce-placeholder-768x768.webp\";s:5:\"width\";i:768;s:6:\"height\";i:768;s:9:\"mime-type\";s:10:\"image/webp\";s:8:\"filesize\";i:4240;}}s:10:\"image_meta\";a:13:{s:8:\"aperture\";s:1:\"0\";s:6:\"credit\";s:0:\"\";s:6:\"camera\";s:0:\"\";s:7:\"caption\";s:0:\"\";s:17:\"created_timestamp\";s:1:\"0\";s:9:\"copyright\";s:0:\"\";s:12:\"focal_length\";s:1:\"0\";s:3:\"iso\";s:1:\"0\";s:13:\"shutter_speed\";s:1:\"0\";s:5:\"title\";s:0:\"\";s:11:\"orientation\";s:1:\"0\";s:8:\"keywords\";a:0:{}s:3:\"alt\";s:0:\"\";}}'),(6,17,'_wp_page_template','template-find-your-cup.php'),(598,79,'_wp_attached_file','2026/11/hand-burr-grinder.png'),(599,79,'_wp_attachment_metadata','a:6:{s:5:\"width\";i:900;s:6:\"height\";i:900;s:4:\"file\";s:29:\"2026/11/hand-burr-grinder.png\";s:8:\"filesize\";i:18975;s:5:\"sizes\";a:6:{s:6:\"medium\";a:5:{s:4:\"file\";s:29:\"hand-burr-grinder-300x300.png\";s:5:\"width\";i:300;s:6:\"height\";i:300;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:6159;}s:9:\"thumbnail\";a:5:{s:4:\"file\";s:29:\"hand-burr-grinder-150x150.png\";s:5:\"width\";i:150;s:6:\"height\";i:150;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:2769;}s:12:\"medium_large\";a:5:{s:4:\"file\";s:29:\"hand-burr-grinder-768x768.png\";s:5:\"width\";i:768;s:6:\"height\";i:768;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:24082;}s:21:\"woocommerce_thumbnail\";a:6:{s:4:\"file\";s:29:\"hand-burr-grinder-300x300.png\";s:5:\"width\";i:300;s:6:\"height\";i:300;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:6159;s:9:\"uncropped\";b:0;}s:18:\"woocommerce_single\";a:5:{s:4:\"file\";s:29:\"hand-burr-grinder-600x600.png\";s:5:\"width\";i:600;s:6:\"height\";i:600;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:14807;}s:29:\"woocommerce_gallery_thumbnail\";a:5:{s:4:\"file\";s:29:\"hand-burr-grinder-100x100.png\";s:5:\"width\";i:100;s:6:\"height\";i:100;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:1762;}}s:10:\"image_meta\";a:13:{s:8:\"aperture\";s:1:\"0\";s:6:\"credit\";s:0:\"\";s:6:\"camera\";s:0:\"\";s:7:\"caption\";s:0:\"\";s:17:\"created_timestamp\";s:1:\"0\";s:9:\"copyright\";s:0:\"\";s:12:\"focal_length\";s:1:\"0\";s:3:\"iso\";s:1:\"0\";s:13:\"shutter_speed\";s:1:\"0\";s:5:\"title\";s:0:\"\";s:11:\"orientation\";s:1:\"0\";s:8:\"keywords\";a:0:{}s:3:\"alt\";s:0:\"\";}}'),(530,65,'_hh_sku','HH-C01'),(529,65,'_wp_attachment_metadata','a:6:{s:5:\"width\";i:900;s:6:\"height\";i:900;s:4:\"file\";s:34:\"2026/11/hearthside-house-blend.png\";s:8:\"filesize\";i:22728;s:5:\"sizes\";a:6:{s:6:\"medium\";a:5:{s:4:\"file\";s:34:\"hearthside-house-blend-300x300.png\";s:5:\"width\";i:300;s:6:\"height\";i:300;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:7852;}s:9:\"thumbnail\";a:5:{s:4:\"file\";s:34:\"hearthside-house-blend-150x150.png\";s:5:\"width\";i:150;s:6:\"height\";i:150;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:3841;}s:12:\"medium_large\";a:5:{s:4:\"file\";s:34:\"hearthside-house-blend-768x768.png\";s:5:\"width\";i:768;s:6:\"height\";i:768;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:29463;}s:21:\"woocommerce_thumbnail\";a:6:{s:4:\"file\";s:34:\"hearthside-house-blend-300x300.png\";s:5:\"width\";i:300;s:6:\"height\";i:300;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:7852;s:9:\"uncropped\";b:0;}s:18:\"woocommerce_single\";a:5:{s:4:\"file\";s:34:\"hearthside-house-blend-600x600.png\";s:5:\"width\";i:600;s:6:\"height\";i:600;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:18376;}s:29:\"woocommerce_gallery_thumbnail\";a:5:{s:4:\"file\";s:34:\"hearthside-house-blend-100x100.png\";s:5:\"width\";i:100;s:6:\"height\";i:100;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:2516;}}s:10:\"image_meta\";a:13:{s:8:\"aperture\";s:1:\"0\";s:6:\"credit\";s:0:\"\";s:6:\"camera\";s:0:\"\";s:7:\"caption\";s:0:\"\";s:17:\"created_timestamp\";s:1:\"0\";s:9:\"copyright\";s:0:\"\";s:12:\"focal_length\";s:1:\"0\";s:3:\"iso\";s:1:\"0\";s:13:\"shutter_speed\";s:1:\"0\";s:5:\"title\";s:0:\"\";s:11:\"orientation\";s:1:\"0\";s:8:\"keywords\";a:0:{}s:3:\"alt\";s:0:\"\";}}'),(528,65,'_wp_attached_file','2026/11/hearthside-house-blend.png'),(14,24,'_sku','HH-C01'),(15,24,'_regular_price','16'),(16,24,'total_sales','0'),(17,24,'_tax_status','taxable'),(18,24,'_tax_class',''),(19,24,'_manage_stock','yes'),(20,24,'_backorders','no'),(21,24,'_sold_individually','no'),(22,24,'_weight','0.35'),(23,24,'_virtual','no'),(24,24,'_downloadable','no'),(25,24,'_download_limit','-1'),(26,24,'_download_expiry','-1'),(531,65,'_wp_attachment_image_alt','Hearthside House Blend packaging'),(28,24,'_stock','60'),(29,24,'_stock_status','instock'),(30,24,'_wc_average_rating','0'),(31,24,'_wc_review_count','0'),(32,24,'_product_version','11.3.0'),(33,24,'_price','16'),(34,24,'_hearth_badge','Fan favorite'),(35,24,'_hearth_origin','Mogiana, Brazil & Huila, Colombia'),(36,24,'_hearth_notes','Milk chocolate · caramel · toasted almond'),(37,24,'_hearth_brew','Drip or French press, 1:15 ratio, 93°C water.'),(533,66,'_wp_attached_file','2026/11/narino-single-origin.png'),(534,66,'_wp_attachment_metadata','a:6:{s:5:\"width\";i:900;s:6:\"height\";i:900;s:4:\"file\";s:32:\"2026/11/narino-single-origin.png\";s:8:\"filesize\";i:23032;s:5:\"sizes\";a:6:{s:6:\"medium\";a:5:{s:4:\"file\";s:32:\"narino-single-origin-300x300.png\";s:5:\"width\";i:300;s:6:\"height\";i:300;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:7829;}s:9:\"thumbnail\";a:5:{s:4:\"file\";s:32:\"narino-single-origin-150x150.png\";s:5:\"width\";i:150;s:6:\"height\";i:150;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:3792;}s:12:\"medium_large\";a:5:{s:4:\"file\";s:32:\"narino-single-origin-768x768.png\";s:5:\"width\";i:768;s:6:\"height\";i:768;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:30130;}s:21:\"woocommerce_thumbnail\";a:6:{s:4:\"file\";s:32:\"narino-single-origin-300x300.png\";s:5:\"width\";i:300;s:6:\"height\";i:300;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:7829;s:9:\"uncropped\";b:0;}s:18:\"woocommerce_single\";a:5:{s:4:\"file\";s:32:\"narino-single-origin-600x600.png\";s:5:\"width\";i:600;s:6:\"height\";i:600;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:18917;}s:29:\"woocommerce_gallery_thumbnail\";a:5:{s:4:\"file\";s:32:\"narino-single-origin-100x100.png\";s:5:\"width\";i:100;s:6:\"height\";i:100;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:2472;}}s:10:\"image_meta\";a:13:{s:8:\"aperture\";s:1:\"0\";s:6:\"credit\";s:0:\"\";s:6:\"camera\";s:0:\"\";s:7:\"caption\";s:0:\"\";s:17:\"created_timestamp\";s:1:\"0\";s:9:\"copyright\";s:0:\"\";s:12:\"focal_length\";s:1:\"0\";s:3:\"iso\";s:1:\"0\";s:13:\"shutter_speed\";s:1:\"0\";s:5:\"title\";s:0:\"\";s:11:\"orientation\";s:1:\"0\";s:8:\"keywords\";a:0:{}s:3:\"alt\";s:0:\"\";}}'),(532,24,'_thumbnail_id','65'),(42,26,'_sku','HH-C02'),(43,26,'_regular_price','19.50'),(44,26,'_sale_price','17'),(45,26,'total_sales','0'),(46,26,'_tax_status','taxable'),(47,26,'_tax_class',''),(48,26,'_manage_stock','yes'),(49,26,'_backorders','no'),(50,26,'_sold_individually','no'),(51,26,'_weight','0.35'),(52,26,'_virtual','no'),(53,26,'_downloadable','no'),(54,26,'_download_limit','-1'),(55,26,'_download_expiry','-1'),(57,26,'_stock','40'),(58,26,'_stock_status','instock'),(59,26,'_wc_average_rating','0'),(60,26,'_wc_review_count','0'),(61,26,'_product_version','11.3.0'),(62,26,'_price','17'),(63,26,'_hearth_badge','New roast'),(64,26,'_hearth_origin','La Unión, Nariño, Colombia'),(65,26,'_hearth_notes','Apricot · honey · black tea'),(66,26,'_hearth_brew','Best as pour-over, 94°C water, 1:16 ratio.'),(536,66,'_wp_attachment_image_alt','Nariño Single Origin packaging'),(537,26,'_thumbnail_id','66'),(538,67,'_wp_attached_file','2026/11/ember-espresso.png'),(539,67,'_wp_attachment_metadata','a:6:{s:5:\"width\";i:900;s:6:\"height\";i:900;s:4:\"file\";s:26:\"2026/11/ember-espresso.png\";s:8:\"filesize\";i:18760;s:5:\"sizes\";a:6:{s:6:\"medium\";a:5:{s:4:\"file\";s:26:\"ember-espresso-300x300.png\";s:5:\"width\";i:300;s:6:\"height\";i:300;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:6943;}s:9:\"thumbnail\";a:5:{s:4:\"file\";s:26:\"ember-espresso-150x150.png\";s:5:\"width\";i:150;s:6:\"height\";i:150;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:3435;}s:12:\"medium_large\";a:5:{s:4:\"file\";s:26:\"ember-espresso-768x768.png\";s:5:\"width\";i:768;s:6:\"height\";i:768;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:25409;}s:21:\"woocommerce_thumbnail\";a:6:{s:4:\"file\";s:26:\"ember-espresso-300x300.png\";s:5:\"width\";i:300;s:6:\"height\";i:300;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:6943;s:9:\"uncropped\";b:0;}s:18:\"woocommerce_single\";a:5:{s:4:\"file\";s:26:\"ember-espresso-600x600.png\";s:5:\"width\";i:600;s:6:\"height\";i:600;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:15841;}s:29:\"woocommerce_gallery_thumbnail\";a:5:{s:4:\"file\";s:26:\"ember-espresso-100x100.png\";s:5:\"width\";i:100;s:6:\"height\";i:100;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:2248;}}s:10:\"image_meta\";a:13:{s:8:\"aperture\";s:1:\"0\";s:6:\"credit\";s:0:\"\";s:6:\"camera\";s:0:\"\";s:7:\"caption\";s:0:\"\";s:17:\"created_timestamp\";s:1:\"0\";s:9:\"copyright\";s:0:\"\";s:12:\"focal_length\";s:1:\"0\";s:3:\"iso\";s:1:\"0\";s:13:\"shutter_speed\";s:1:\"0\";s:5:\"title\";s:0:\"\";s:11:\"orientation\";s:1:\"0\";s:8:\"keywords\";a:0:{}s:3:\"alt\";s:0:\"\";}}'),(535,66,'_hh_sku','HH-C02'),(71,28,'_sku','HH-C03'),(72,28,'_regular_price','18'),(73,28,'total_sales','0'),(74,28,'_tax_status','taxable'),(75,28,'_tax_class',''),(76,28,'_manage_stock','yes'),(77,28,'_backorders','no'),(78,28,'_sold_individually','no'),(79,28,'_weight','0.35'),(80,28,'_virtual','no'),(81,28,'_downloadable','no'),(82,28,'_download_limit','-1'),(83,28,'_download_expiry','-1'),(85,28,'_stock','55'),(86,28,'_stock_status','instock'),(87,28,'_wc_average_rating','0'),(88,28,'_wc_review_count','0'),(89,28,'_product_version','11.3.0'),(90,28,'_price','18'),(91,28,'_hearth_badge',''),(92,28,'_hearth_origin','Cerrado, Brazil & Sidama, Ethiopia'),(93,28,'_hearth_notes','Dark cocoa · molasses · cherry'),(94,28,'_hearth_brew','Espresso: 18 g in, 36 g out, 27–30 seconds.'),(540,67,'_hh_sku','HH-C03'),(541,67,'_wp_attachment_image_alt','Ember Espresso packaging'),(542,28,'_thumbnail_id','67'),(543,68,'_wp_attached_file','2026/11/yirgacheffe-washed.png'),(544,68,'_wp_attachment_metadata','a:6:{s:5:\"width\";i:900;s:6:\"height\";i:900;s:4:\"file\";s:30:\"2026/11/yirgacheffe-washed.png\";s:8:\"filesize\";i:22567;s:5:\"sizes\";a:6:{s:6:\"medium\";a:5:{s:4:\"file\";s:30:\"yirgacheffe-washed-300x300.png\";s:5:\"width\";i:300;s:6:\"height\";i:300;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:7773;}s:9:\"thumbnail\";a:5:{s:4:\"file\";s:30:\"yirgacheffe-washed-150x150.png\";s:5:\"width\";i:150;s:6:\"height\";i:150;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:3828;}s:12:\"medium_large\";a:5:{s:4:\"file\";s:30:\"yirgacheffe-washed-768x768.png\";s:5:\"width\";i:768;s:6:\"height\";i:768;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:29249;}s:21:\"woocommerce_thumbnail\";a:6:{s:4:\"file\";s:30:\"yirgacheffe-washed-300x300.png\";s:5:\"width\";i:300;s:6:\"height\";i:300;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:7773;s:9:\"uncropped\";b:0;}s:18:\"woocommerce_single\";a:5:{s:4:\"file\";s:30:\"yirgacheffe-washed-600x600.png\";s:5:\"width\";i:600;s:6:\"height\";i:600;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:18030;}s:29:\"woocommerce_gallery_thumbnail\";a:5:{s:4:\"file\";s:30:\"yirgacheffe-washed-100x100.png\";s:5:\"width\";i:100;s:6:\"height\";i:100;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:2440;}}s:10:\"image_meta\";a:13:{s:8:\"aperture\";s:1:\"0\";s:6:\"credit\";s:0:\"\";s:6:\"camera\";s:0:\"\";s:7:\"caption\";s:0:\"\";s:17:\"created_timestamp\";s:1:\"0\";s:9:\"copyright\";s:0:\"\";s:12:\"focal_length\";s:1:\"0\";s:3:\"iso\";s:1:\"0\";s:13:\"shutter_speed\";s:1:\"0\";s:5:\"title\";s:0:\"\";s:11:\"orientation\";s:1:\"0\";s:8:\"keywords\";a:0:{}s:3:\"alt\";s:0:\"\";}}'),(99,30,'_sku','HH-C04'),(100,30,'_regular_price','21'),(101,30,'total_sales','0'),(102,30,'_tax_status','taxable'),(103,30,'_tax_class',''),(104,30,'_manage_stock','yes'),(105,30,'_backorders','no'),(106,30,'_sold_individually','no'),(107,30,'_weight','0.35'),(108,30,'_virtual','no'),(109,30,'_downloadable','no'),(110,30,'_download_limit','-1'),(111,30,'_download_expiry','-1'),(113,30,'_stock','18'),(114,30,'_stock_status','instock'),(115,30,'_wc_average_rating','0'),(116,30,'_wc_review_count','0'),(117,30,'_product_version','11.3.0'),(118,30,'_price','21'),(119,30,'_hearth_badge','Limited lot'),(120,30,'_hearth_origin','Gedeo, Yirgacheffe, Ethiopia'),(121,30,'_hearth_notes','Jasmine · lemon · bergamot'),(122,30,'_hearth_brew','Pour-over, 93°C water, 1:16.5 ratio.'),(545,68,'_hh_sku','HH-C04'),(546,68,'_wp_attachment_image_alt','Yirgacheffe Washed packaging'),(547,30,'_thumbnail_id','68'),(548,69,'_wp_attached_file','2026/11/midnight-decaf.png'),(549,69,'_wp_attachment_metadata','a:6:{s:5:\"width\";i:900;s:6:\"height\";i:900;s:4:\"file\";s:26:\"2026/11/midnight-decaf.png\";s:8:\"filesize\";i:22300;s:5:\"sizes\";a:6:{s:6:\"medium\";a:5:{s:4:\"file\";s:26:\"midnight-decaf-300x300.png\";s:5:\"width\";i:300;s:6:\"height\";i:300;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:7858;}s:9:\"thumbnail\";a:5:{s:4:\"file\";s:26:\"midnight-decaf-150x150.png\";s:5:\"width\";i:150;s:6:\"height\";i:150;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:3776;}s:12:\"medium_large\";a:5:{s:4:\"file\";s:26:\"midnight-decaf-768x768.png\";s:5:\"width\";i:768;s:6:\"height\";i:768;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:30557;}s:21:\"woocommerce_thumbnail\";a:6:{s:4:\"file\";s:26:\"midnight-decaf-300x300.png\";s:5:\"width\";i:300;s:6:\"height\";i:300;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:7858;s:9:\"uncropped\";b:0;}s:18:\"woocommerce_single\";a:5:{s:4:\"file\";s:26:\"midnight-decaf-600x600.png\";s:5:\"width\";i:600;s:6:\"height\";i:600;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:18666;}s:29:\"woocommerce_gallery_thumbnail\";a:5:{s:4:\"file\";s:26:\"midnight-decaf-100x100.png\";s:5:\"width\";i:100;s:6:\"height\";i:100;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:2449;}}s:10:\"image_meta\";a:13:{s:8:\"aperture\";s:1:\"0\";s:6:\"credit\";s:0:\"\";s:6:\"camera\";s:0:\"\";s:7:\"caption\";s:0:\"\";s:17:\"created_timestamp\";s:1:\"0\";s:9:\"copyright\";s:0:\"\";s:12:\"focal_length\";s:1:\"0\";s:3:\"iso\";s:1:\"0\";s:13:\"shutter_speed\";s:1:\"0\";s:5:\"title\";s:0:\"\";s:11:\"orientation\";s:1:\"0\";s:8:\"keywords\";a:0:{}s:3:\"alt\";s:0:\"\";}}'),(127,32,'_sku','HH-C05'),(128,32,'_regular_price','17'),(129,32,'total_sales','0'),(130,32,'_tax_status','taxable'),(131,32,'_tax_class',''),(132,32,'_manage_stock','yes'),(133,32,'_backorders','no'),(134,32,'_sold_individually','no'),(135,32,'_weight','0.35'),(136,32,'_virtual','no'),(137,32,'_downloadable','no'),(138,32,'_download_limit','-1'),(139,32,'_download_expiry','-1'),(141,32,'_stock','35'),(142,32,'_stock_status','instock'),(143,32,'_wc_average_rating','0'),(144,32,'_wc_review_count','0'),(145,32,'_product_version','11.3.0'),(146,32,'_price','17'),(147,32,'_hearth_badge',''),(148,32,'_hearth_origin','Huila, Colombia (Swiss Water process)'),(149,32,'_hearth_notes','Cocoa · brown sugar · walnut'),(150,32,'_hearth_brew','Any brewer; French press is our favorite, 1:15.'),(550,69,'_hh_sku','HH-C05'),(551,69,'_wp_attachment_image_alt','Midnight Decaf packaging'),(552,32,'_thumbnail_id','69'),(553,70,'_wp_attached_file','2026/11/hollow-breakfast-black.png'),(554,70,'_wp_attachment_metadata','a:6:{s:5:\"width\";i:900;s:6:\"height\";i:900;s:4:\"file\";s:34:\"2026/11/hollow-breakfast-black.png\";s:8:\"filesize\";i:19388;s:5:\"sizes\";a:6:{s:6:\"medium\";a:5:{s:4:\"file\";s:34:\"hollow-breakfast-black-300x300.png\";s:5:\"width\";i:300;s:6:\"height\";i:300;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:6109;}s:9:\"thumbnail\";a:5:{s:4:\"file\";s:34:\"hollow-breakfast-black-150x150.png\";s:5:\"width\";i:150;s:6:\"height\";i:150;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:3006;}s:12:\"medium_large\";a:5:{s:4:\"file\";s:34:\"hollow-breakfast-black-768x768.png\";s:5:\"width\";i:768;s:6:\"height\";i:768;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:25175;}s:21:\"woocommerce_thumbnail\";a:6:{s:4:\"file\";s:34:\"hollow-breakfast-black-300x300.png\";s:5:\"width\";i:300;s:6:\"height\";i:300;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:6109;s:9:\"uncropped\";b:0;}s:18:\"woocommerce_single\";a:5:{s:4:\"file\";s:34:\"hollow-breakfast-black-600x600.png\";s:5:\"width\";i:600;s:6:\"height\";i:600;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:14754;}s:29:\"woocommerce_gallery_thumbnail\";a:5:{s:4:\"file\";s:34:\"hollow-breakfast-black-100x100.png\";s:5:\"width\";i:100;s:6:\"height\";i:100;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:2010;}}s:10:\"image_meta\";a:13:{s:8:\"aperture\";s:1:\"0\";s:6:\"credit\";s:0:\"\";s:6:\"camera\";s:0:\"\";s:7:\"caption\";s:0:\"\";s:17:\"created_timestamp\";s:1:\"0\";s:9:\"copyright\";s:0:\"\";s:12:\"focal_length\";s:1:\"0\";s:3:\"iso\";s:1:\"0\";s:13:\"shutter_speed\";s:1:\"0\";s:5:\"title\";s:0:\"\";s:11:\"orientation\";s:1:\"0\";s:8:\"keywords\";a:0:{}s:3:\"alt\";s:0:\"\";}}'),(155,34,'_sku','HH-T01'),(156,34,'_regular_price','14'),(157,34,'total_sales','0'),(158,34,'_tax_status','taxable'),(159,34,'_tax_class',''),(160,34,'_manage_stock','yes'),(161,34,'_backorders','no'),(162,34,'_sold_individually','no'),(163,34,'_weight','0.35'),(164,34,'_virtual','no'),(165,34,'_downloadable','no'),(166,34,'_download_limit','-1'),(167,34,'_download_expiry','-1'),(169,34,'_stock','70'),(170,34,'_stock_status','instock'),(171,34,'_wc_average_rating','0'),(172,34,'_wc_review_count','0'),(173,34,'_product_version','11.3.0'),(174,34,'_price','14'),(175,34,'_hearth_badge','Fan favorite'),(176,34,'_hearth_origin','Assam, India'),(177,34,'_hearth_notes','Malt · honey · warm spice'),(178,34,'_hearth_brew','3 g per 250 ml, 95°C, 3–4 minutes.'),(555,70,'_hh_sku','HH-T01'),(556,70,'_wp_attachment_image_alt','Hollow Breakfast Black packaging'),(557,34,'_thumbnail_id','70'),(558,71,'_wp_attached_file','2026/11/silver-needle-white.png'),(559,71,'_wp_attachment_metadata','a:6:{s:5:\"width\";i:900;s:6:\"height\";i:900;s:4:\"file\";s:31:\"2026/11/silver-needle-white.png\";s:8:\"filesize\";i:19369;s:5:\"sizes\";a:6:{s:6:\"medium\";a:5:{s:4:\"file\";s:31:\"silver-needle-white-300x300.png\";s:5:\"width\";i:300;s:6:\"height\";i:300;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:6509;}s:9:\"thumbnail\";a:5:{s:4:\"file\";s:31:\"silver-needle-white-150x150.png\";s:5:\"width\";i:150;s:6:\"height\";i:150;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:3219;}s:12:\"medium_large\";a:5:{s:4:\"file\";s:31:\"silver-needle-white-768x768.png\";s:5:\"width\";i:768;s:6:\"height\";i:768;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:26362;}s:21:\"woocommerce_thumbnail\";a:6:{s:4:\"file\";s:31:\"silver-needle-white-300x300.png\";s:5:\"width\";i:300;s:6:\"height\";i:300;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:6509;s:9:\"uncropped\";b:0;}s:18:\"woocommerce_single\";a:5:{s:4:\"file\";s:31:\"silver-needle-white-600x600.png\";s:5:\"width\";i:600;s:6:\"height\";i:600;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:15624;}s:29:\"woocommerce_gallery_thumbnail\";a:5:{s:4:\"file\";s:31:\"silver-needle-white-100x100.png\";s:5:\"width\";i:100;s:6:\"height\";i:100;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:2225;}}s:10:\"image_meta\";a:13:{s:8:\"aperture\";s:1:\"0\";s:6:\"credit\";s:0:\"\";s:6:\"camera\";s:0:\"\";s:7:\"caption\";s:0:\"\";s:17:\"created_timestamp\";s:1:\"0\";s:9:\"copyright\";s:0:\"\";s:12:\"focal_length\";s:1:\"0\";s:3:\"iso\";s:1:\"0\";s:13:\"shutter_speed\";s:1:\"0\";s:5:\"title\";s:0:\"\";s:11:\"orientation\";s:1:\"0\";s:8:\"keywords\";a:0:{}s:3:\"alt\";s:0:\"\";}}'),(183,36,'_sku','HH-T02'),(184,36,'_regular_price','24'),(185,36,'total_sales','0'),(186,36,'_tax_status','taxable'),(187,36,'_tax_class',''),(188,36,'_manage_stock','yes'),(189,36,'_backorders','no'),(190,36,'_sold_individually','no'),(191,36,'_weight','0.35'),(192,36,'_virtual','no'),(193,36,'_downloadable','no'),(194,36,'_download_limit','-1'),(195,36,'_download_expiry','-1'),(197,36,'_stock','20'),(198,36,'_stock_status','instock'),(199,36,'_wc_average_rating','0'),(200,36,'_wc_review_count','0'),(201,36,'_product_version','11.3.0'),(202,36,'_price','24'),(203,36,'_hearth_badge','Limited lot'),(204,36,'_hearth_origin','Fuding, Fujian, China'),(205,36,'_hearth_notes','Melon · hay · soft florals'),(206,36,'_hearth_brew','4 g per 250 ml, 80°C, 4–5 minutes.'),(560,71,'_hh_sku','HH-T02'),(561,71,'_wp_attachment_image_alt','Silver Needle White packaging'),(562,36,'_thumbnail_id','71'),(563,72,'_wp_attached_file','2026/11/alishan-high-mountain-oolong.png'),(564,72,'_wp_attachment_metadata','a:6:{s:5:\"width\";i:900;s:6:\"height\";i:900;s:4:\"file\";s:40:\"2026/11/alishan-high-mountain-oolong.png\";s:8:\"filesize\";i:22583;s:5:\"sizes\";a:6:{s:6:\"medium\";a:5:{s:4:\"file\";s:40:\"alishan-high-mountain-oolong-300x300.png\";s:5:\"width\";i:300;s:6:\"height\";i:300;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:7140;}s:9:\"thumbnail\";a:5:{s:4:\"file\";s:40:\"alishan-high-mountain-oolong-150x150.png\";s:5:\"width\";i:150;s:6:\"height\";i:150;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:3423;}s:12:\"medium_large\";a:5:{s:4:\"file\";s:40:\"alishan-high-mountain-oolong-768x768.png\";s:5:\"width\";i:768;s:6:\"height\";i:768;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:29159;}s:21:\"woocommerce_thumbnail\";a:6:{s:4:\"file\";s:40:\"alishan-high-mountain-oolong-300x300.png\";s:5:\"width\";i:300;s:6:\"height\";i:300;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:7140;s:9:\"uncropped\";b:0;}s:18:\"woocommerce_single\";a:5:{s:4:\"file\";s:40:\"alishan-high-mountain-oolong-600x600.png\";s:5:\"width\";i:600;s:6:\"height\";i:600;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:17428;}s:29:\"woocommerce_gallery_thumbnail\";a:5:{s:4:\"file\";s:40:\"alishan-high-mountain-oolong-100x100.png\";s:5:\"width\";i:100;s:6:\"height\";i:100;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:2213;}}s:10:\"image_meta\";a:13:{s:8:\"aperture\";s:1:\"0\";s:6:\"credit\";s:0:\"\";s:6:\"camera\";s:0:\"\";s:7:\"caption\";s:0:\"\";s:17:\"created_timestamp\";s:1:\"0\";s:9:\"copyright\";s:0:\"\";s:12:\"focal_length\";s:1:\"0\";s:3:\"iso\";s:1:\"0\";s:13:\"shutter_speed\";s:1:\"0\";s:5:\"title\";s:0:\"\";s:11:\"orientation\";s:1:\"0\";s:8:\"keywords\";a:0:{}s:3:\"alt\";s:0:\"\";}}'),(211,38,'_sku','HH-T03'),(212,38,'_regular_price','19'),(213,38,'total_sales','0'),(214,38,'_tax_status','taxable'),(215,38,'_tax_class',''),(216,38,'_manage_stock','yes'),(217,38,'_backorders','no'),(218,38,'_sold_individually','no'),(219,38,'_weight','0.35'),(220,38,'_virtual','no'),(221,38,'_downloadable','no'),(222,38,'_download_limit','-1'),(223,38,'_download_expiry','-1'),(225,38,'_stock','30'),(226,38,'_stock_status','instock'),(227,38,'_wc_average_rating','0'),(228,38,'_wc_review_count','0'),(229,38,'_product_version','11.3.0'),(230,38,'_price','19'),(231,38,'_hearth_badge',''),(232,38,'_hearth_origin','Alishan, Taiwan'),(233,38,'_hearth_notes','Orchid · butter · stone fruit'),(234,38,'_hearth_brew','5 g per 200 ml, 90°C, 1 minute; re-steep 4–5 times.'),(565,72,'_hh_sku','HH-T03'),(566,72,'_wp_attachment_image_alt','Alishan High Mountain Oolong packaging'),(567,38,'_thumbnail_id','72'),(568,73,'_wp_attached_file','2026/11/chamomile-honeybush.png'),(569,73,'_wp_attachment_metadata','a:6:{s:5:\"width\";i:900;s:6:\"height\";i:900;s:4:\"file\";s:31:\"2026/11/chamomile-honeybush.png\";s:8:\"filesize\";i:24604;s:5:\"sizes\";a:6:{s:6:\"medium\";a:5:{s:4:\"file\";s:31:\"chamomile-honeybush-300x300.png\";s:5:\"width\";i:300;s:6:\"height\";i:300;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:7590;}s:9:\"thumbnail\";a:5:{s:4:\"file\";s:31:\"chamomile-honeybush-150x150.png\";s:5:\"width\";i:150;s:6:\"height\";i:150;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:3564;}s:12:\"medium_large\";a:5:{s:4:\"file\";s:31:\"chamomile-honeybush-768x768.png\";s:5:\"width\";i:768;s:6:\"height\";i:768;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:30828;}s:21:\"woocommerce_thumbnail\";a:6:{s:4:\"file\";s:31:\"chamomile-honeybush-300x300.png\";s:5:\"width\";i:300;s:6:\"height\";i:300;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:7590;s:9:\"uncropped\";b:0;}s:18:\"woocommerce_single\";a:5:{s:4:\"file\";s:31:\"chamomile-honeybush-600x600.png\";s:5:\"width\";i:600;s:6:\"height\";i:600;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:19027;}s:29:\"woocommerce_gallery_thumbnail\";a:5:{s:4:\"file\";s:31:\"chamomile-honeybush-100x100.png\";s:5:\"width\";i:100;s:6:\"height\";i:100;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:2426;}}s:10:\"image_meta\";a:13:{s:8:\"aperture\";s:1:\"0\";s:6:\"credit\";s:0:\"\";s:6:\"camera\";s:0:\"\";s:7:\"caption\";s:0:\"\";s:17:\"created_timestamp\";s:1:\"0\";s:9:\"copyright\";s:0:\"\";s:12:\"focal_length\";s:1:\"0\";s:3:\"iso\";s:1:\"0\";s:13:\"shutter_speed\";s:1:\"0\";s:5:\"title\";s:0:\"\";s:11:\"orientation\";s:1:\"0\";s:8:\"keywords\";a:0:{}s:3:\"alt\";s:0:\"\";}}'),(239,40,'_sku','HH-T04'),(240,40,'_regular_price','12'),(241,40,'total_sales','0'),(242,40,'_tax_status','taxable'),(243,40,'_tax_class',''),(244,40,'_manage_stock','yes'),(245,40,'_backorders','no'),(246,40,'_sold_individually','no'),(247,40,'_weight','0.35'),(248,40,'_virtual','no'),(249,40,'_downloadable','no'),(250,40,'_download_limit','-1'),(251,40,'_download_expiry','-1'),(253,40,'_stock','45'),(254,40,'_stock_status','instock'),(255,40,'_wc_average_rating','0'),(256,40,'_wc_review_count','0'),(257,40,'_product_version','11.3.0'),(258,40,'_price','12'),(259,40,'_hearth_badge','Caffeine free'),(260,40,'_hearth_origin','Egypt & Eastern Cape, South Africa'),(261,40,'_hearth_notes','Apple · honey · soft vanilla'),(262,40,'_hearth_brew','3 g per 250 ml, just off the boil, 5–7 minutes.'),(570,73,'_hh_sku','HH-T04'),(571,73,'_wp_attachment_image_alt','Chamomile & Honeybush packaging'),(572,40,'_thumbnail_id','73'),(573,74,'_wp_attached_file','2026/11/ceremonial-uji-matcha.png'),(574,74,'_wp_attachment_metadata','a:6:{s:5:\"width\";i:900;s:6:\"height\";i:900;s:4:\"file\";s:33:\"2026/11/ceremonial-uji-matcha.png\";s:8:\"filesize\";i:21170;s:5:\"sizes\";a:6:{s:6:\"medium\";a:5:{s:4:\"file\";s:33:\"ceremonial-uji-matcha-300x300.png\";s:5:\"width\";i:300;s:6:\"height\";i:300;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:6996;}s:9:\"thumbnail\";a:5:{s:4:\"file\";s:33:\"ceremonial-uji-matcha-150x150.png\";s:5:\"width\";i:150;s:6:\"height\";i:150;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:3436;}s:12:\"medium_large\";a:5:{s:4:\"file\";s:33:\"ceremonial-uji-matcha-768x768.png\";s:5:\"width\";i:768;s:6:\"height\";i:768;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:28058;}s:21:\"woocommerce_thumbnail\";a:6:{s:4:\"file\";s:33:\"ceremonial-uji-matcha-300x300.png\";s:5:\"width\";i:300;s:6:\"height\";i:300;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:6996;s:9:\"uncropped\";b:0;}s:18:\"woocommerce_single\";a:5:{s:4:\"file\";s:33:\"ceremonial-uji-matcha-600x600.png\";s:5:\"width\";i:600;s:6:\"height\";i:600;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:17140;}s:29:\"woocommerce_gallery_thumbnail\";a:5:{s:4:\"file\";s:33:\"ceremonial-uji-matcha-100x100.png\";s:5:\"width\";i:100;s:6:\"height\";i:100;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:2278;}}s:10:\"image_meta\";a:13:{s:8:\"aperture\";s:1:\"0\";s:6:\"credit\";s:0:\"\";s:6:\"camera\";s:0:\"\";s:7:\"caption\";s:0:\"\";s:17:\"created_timestamp\";s:1:\"0\";s:9:\"copyright\";s:0:\"\";s:12:\"focal_length\";s:1:\"0\";s:3:\"iso\";s:1:\"0\";s:13:\"shutter_speed\";s:1:\"0\";s:5:\"title\";s:0:\"\";s:11:\"orientation\";s:1:\"0\";s:8:\"keywords\";a:0:{}s:3:\"alt\";s:0:\"\";}}'),(267,42,'_sku','HH-M01'),(268,42,'_regular_price','32'),(269,42,'total_sales','0'),(270,42,'_tax_status','taxable'),(271,42,'_tax_class',''),(272,42,'_manage_stock','yes'),(273,42,'_backorders','no'),(274,42,'_sold_individually','no'),(275,42,'_weight','0.35'),(276,42,'_virtual','no'),(277,42,'_downloadable','no'),(278,42,'_download_limit','-1'),(279,42,'_download_expiry','-1'),(281,42,'_stock','25'),(282,42,'_stock_status','instock'),(283,42,'_wc_average_rating','0'),(284,42,'_wc_review_count','0'),(285,42,'_product_version','11.3.0'),(286,42,'_price','32'),(287,42,'_hearth_badge','New harvest'),(288,42,'_hearth_origin','Uji, Kyoto, Japan'),(289,42,'_hearth_notes','Umami · sweet cream · fresh greens'),(290,42,'_hearth_brew','2 g matcha, 70 ml water at 80°C, whisk until frothy.'),(575,74,'_hh_sku','HH-M01'),(576,74,'_wp_attachment_image_alt','Ceremonial Uji Matcha packaging'),(577,42,'_thumbnail_id','74'),(578,75,'_wp_attached_file','2026/11/everyday-latte-matcha.png'),(579,75,'_wp_attachment_metadata','a:6:{s:5:\"width\";i:900;s:6:\"height\";i:900;s:4:\"file\";s:33:\"2026/11/everyday-latte-matcha.png\";s:8:\"filesize\";i:19945;s:5:\"sizes\";a:6:{s:6:\"medium\";a:5:{s:4:\"file\";s:33:\"everyday-latte-matcha-300x300.png\";s:5:\"width\";i:300;s:6:\"height\";i:300;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:7104;}s:9:\"thumbnail\";a:5:{s:4:\"file\";s:33:\"everyday-latte-matcha-150x150.png\";s:5:\"width\";i:150;s:6:\"height\";i:150;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:3387;}s:12:\"medium_large\";a:5:{s:4:\"file\";s:33:\"everyday-latte-matcha-768x768.png\";s:5:\"width\";i:768;s:6:\"height\";i:768;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:28276;}s:21:\"woocommerce_thumbnail\";a:6:{s:4:\"file\";s:33:\"everyday-latte-matcha-300x300.png\";s:5:\"width\";i:300;s:6:\"height\";i:300;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:7104;s:9:\"uncropped\";b:0;}s:18:\"woocommerce_single\";a:5:{s:4:\"file\";s:33:\"everyday-latte-matcha-600x600.png\";s:5:\"width\";i:600;s:6:\"height\";i:600;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:17435;}s:29:\"woocommerce_gallery_thumbnail\";a:5:{s:4:\"file\";s:33:\"everyday-latte-matcha-100x100.png\";s:5:\"width\";i:100;s:6:\"height\";i:100;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:2326;}}s:10:\"image_meta\";a:13:{s:8:\"aperture\";s:1:\"0\";s:6:\"credit\";s:0:\"\";s:6:\"camera\";s:0:\"\";s:7:\"caption\";s:0:\"\";s:17:\"created_timestamp\";s:1:\"0\";s:9:\"copyright\";s:0:\"\";s:12:\"focal_length\";s:1:\"0\";s:3:\"iso\";s:1:\"0\";s:13:\"shutter_speed\";s:1:\"0\";s:5:\"title\";s:0:\"\";s:11:\"orientation\";s:1:\"0\";s:8:\"keywords\";a:0:{}s:3:\"alt\";s:0:\"\";}}'),(295,44,'_sku','HH-M02'),(296,44,'_regular_price','22'),(297,44,'total_sales','0'),(298,44,'_tax_status','taxable'),(299,44,'_tax_class',''),(300,44,'_manage_stock','yes'),(301,44,'_backorders','no'),(302,44,'_sold_individually','no'),(303,44,'_weight','0.35'),(304,44,'_virtual','no'),(305,44,'_downloadable','no'),(306,44,'_download_limit','-1'),(307,44,'_download_expiry','-1'),(309,44,'_stock','40'),(310,44,'_stock_status','instock'),(311,44,'_wc_average_rating','0'),(312,44,'_wc_review_count','0'),(313,44,'_product_version','11.3.0'),(314,44,'_price','22'),(315,44,'_hearth_badge',''),(316,44,'_hearth_origin','Kagoshima, Japan'),(317,44,'_hearth_notes','Grassy · nutty · smooth'),(318,44,'_hearth_brew','3 g matcha, 40 ml hot water, top with 200 ml steamed milk.'),(580,75,'_hh_sku','HH-M02'),(581,75,'_wp_attachment_image_alt','Everyday Latte Matcha packaging'),(582,44,'_thumbnail_id','75'),(583,76,'_wp_attached_file','2026/11/slow-morning-gift-box.png'),(584,76,'_wp_attachment_metadata','a:6:{s:5:\"width\";i:900;s:6:\"height\";i:900;s:4:\"file\";s:33:\"2026/11/slow-morning-gift-box.png\";s:8:\"filesize\";i:22952;s:5:\"sizes\";a:6:{s:6:\"medium\";a:5:{s:4:\"file\";s:33:\"slow-morning-gift-box-300x300.png\";s:5:\"width\";i:300;s:6:\"height\";i:300;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:7780;}s:9:\"thumbnail\";a:5:{s:4:\"file\";s:33:\"slow-morning-gift-box-150x150.png\";s:5:\"width\";i:150;s:6:\"height\";i:150;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:3550;}s:12:\"medium_large\";a:5:{s:4:\"file\";s:33:\"slow-morning-gift-box-768x768.png\";s:5:\"width\";i:768;s:6:\"height\";i:768;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:30546;}s:21:\"woocommerce_thumbnail\";a:6:{s:4:\"file\";s:33:\"slow-morning-gift-box-300x300.png\";s:5:\"width\";i:300;s:6:\"height\";i:300;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:7780;s:9:\"uncropped\";b:0;}s:18:\"woocommerce_single\";a:5:{s:4:\"file\";s:33:\"slow-morning-gift-box-600x600.png\";s:5:\"width\";i:600;s:6:\"height\";i:600;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:18511;}s:29:\"woocommerce_gallery_thumbnail\";a:5:{s:4:\"file\";s:33:\"slow-morning-gift-box-100x100.png\";s:5:\"width\";i:100;s:6:\"height\";i:100;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:2414;}}s:10:\"image_meta\";a:13:{s:8:\"aperture\";s:1:\"0\";s:6:\"credit\";s:0:\"\";s:6:\"camera\";s:0:\"\";s:7:\"caption\";s:0:\"\";s:17:\"created_timestamp\";s:1:\"0\";s:9:\"copyright\";s:0:\"\";s:12:\"focal_length\";s:1:\"0\";s:3:\"iso\";s:1:\"0\";s:13:\"shutter_speed\";s:1:\"0\";s:5:\"title\";s:0:\"\";s:11:\"orientation\";s:1:\"0\";s:8:\"keywords\";a:0:{}s:3:\"alt\";s:0:\"\";}}'),(323,46,'_sku','HH-G01'),(324,46,'_regular_price','48'),(325,46,'_sale_price','42'),(326,46,'total_sales','0'),(327,46,'_tax_status','taxable'),(328,46,'_tax_class',''),(329,46,'_manage_stock','yes'),(330,46,'_backorders','no'),(331,46,'_sold_individually','no'),(332,46,'_weight','0.35'),(333,46,'_virtual','no'),(334,46,'_downloadable','no'),(335,46,'_download_limit','-1'),(336,46,'_download_expiry','-1'),(338,46,'_stock','15'),(339,46,'_stock_status','instock'),(340,46,'_wc_average_rating','0'),(341,46,'_wc_review_count','0'),(342,46,'_product_version','11.3.0'),(343,46,'_price','42'),(344,46,'_hearth_badge','Gift ready'),(345,46,'_hearth_origin',''),(346,46,'_hearth_notes','House Blend · Breakfast Black · stoneware mug'),(347,46,'_hearth_brew','Includes a printed brew card for each.'),(585,76,'_hh_sku','HH-G01'),(586,76,'_wp_attachment_image_alt','Slow Morning Gift Box packaging'),(587,46,'_thumbnail_id','76'),(588,77,'_wp_attached_file','2026/11/tea-explorer-sampler.png'),(589,77,'_wp_attachment_metadata','a:6:{s:5:\"width\";i:900;s:6:\"height\";i:900;s:4:\"file\";s:32:\"2026/11/tea-explorer-sampler.png\";s:8:\"filesize\";i:22030;s:5:\"sizes\";a:6:{s:6:\"medium\";a:5:{s:4:\"file\";s:32:\"tea-explorer-sampler-300x300.png\";s:5:\"width\";i:300;s:6:\"height\";i:300;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:7279;}s:9:\"thumbnail\";a:5:{s:4:\"file\";s:32:\"tea-explorer-sampler-150x150.png\";s:5:\"width\";i:150;s:6:\"height\";i:150;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:3458;}s:12:\"medium_large\";a:5:{s:4:\"file\";s:32:\"tea-explorer-sampler-768x768.png\";s:5:\"width\";i:768;s:6:\"height\";i:768;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:28975;}s:21:\"woocommerce_thumbnail\";a:6:{s:4:\"file\";s:32:\"tea-explorer-sampler-300x300.png\";s:5:\"width\";i:300;s:6:\"height\";i:300;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:7279;s:9:\"uncropped\";b:0;}s:18:\"woocommerce_single\";a:5:{s:4:\"file\";s:32:\"tea-explorer-sampler-600x600.png\";s:5:\"width\";i:600;s:6:\"height\";i:600;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:17177;}s:29:\"woocommerce_gallery_thumbnail\";a:5:{s:4:\"file\";s:32:\"tea-explorer-sampler-100x100.png\";s:5:\"width\";i:100;s:6:\"height\";i:100;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:2344;}}s:10:\"image_meta\";a:13:{s:8:\"aperture\";s:1:\"0\";s:6:\"credit\";s:0:\"\";s:6:\"camera\";s:0:\"\";s:7:\"caption\";s:0:\"\";s:17:\"created_timestamp\";s:1:\"0\";s:9:\"copyright\";s:0:\"\";s:12:\"focal_length\";s:1:\"0\";s:3:\"iso\";s:1:\"0\";s:13:\"shutter_speed\";s:1:\"0\";s:5:\"title\";s:0:\"\";s:11:\"orientation\";s:1:\"0\";s:8:\"keywords\";a:0:{}s:3:\"alt\";s:0:\"\";}}'),(352,48,'_sku','HH-G02'),(353,48,'_regular_price','28'),(354,48,'total_sales','0'),(355,48,'_tax_status','taxable'),(356,48,'_tax_class',''),(357,48,'_manage_stock','yes'),(358,48,'_backorders','no'),(359,48,'_sold_individually','no'),(360,48,'_weight','0.35'),(361,48,'_virtual','no'),(362,48,'_downloadable','no'),(363,48,'_download_limit','-1'),(364,48,'_download_expiry','-1'),(366,48,'_stock','22'),(367,48,'_stock_status','instock'),(368,48,'_wc_average_rating','0'),(369,48,'_wc_review_count','0'),(370,48,'_product_version','11.3.0'),(371,48,'_price','28'),(372,48,'_hearth_badge',''),(373,48,'_hearth_origin',''),(374,48,'_hearth_notes','Six teas · 25 g each'),(375,48,'_hearth_brew','Brew notes for every tea inside the lid.'),(593,78,'_wp_attached_file','2026/11/glass-pour-over-set.png'),(590,77,'_hh_sku','HH-G02'),(591,77,'_wp_attachment_image_alt','Tea Explorer Sampler packaging'),(592,48,'_thumbnail_id','77'),(380,50,'_sku','HH-E01'),(381,50,'_regular_price','38'),(382,50,'total_sales','0'),(383,50,'_tax_status','taxable'),(384,50,'_tax_class',''),(385,50,'_manage_stock','yes'),(386,50,'_backorders','no'),(387,50,'_sold_individually','no'),(388,50,'_weight','0.8'),(389,50,'_virtual','no'),(390,50,'_downloadable','no'),(391,50,'_download_limit','-1'),(392,50,'_download_expiry','-1'),(594,78,'_wp_attachment_metadata','a:6:{s:5:\"width\";i:900;s:6:\"height\";i:900;s:4:\"file\";s:31:\"2026/11/glass-pour-over-set.png\";s:8:\"filesize\";i:20414;s:5:\"sizes\";a:6:{s:6:\"medium\";a:5:{s:4:\"file\";s:31:\"glass-pour-over-set-300x300.png\";s:5:\"width\";i:300;s:6:\"height\";i:300;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:6560;}s:9:\"thumbnail\";a:5:{s:4:\"file\";s:31:\"glass-pour-over-set-150x150.png\";s:5:\"width\";i:150;s:6:\"height\";i:150;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:2967;}s:12:\"medium_large\";a:5:{s:4:\"file\";s:31:\"glass-pour-over-set-768x768.png\";s:5:\"width\";i:768;s:6:\"height\";i:768;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:26277;}s:21:\"woocommerce_thumbnail\";a:6:{s:4:\"file\";s:31:\"glass-pour-over-set-300x300.png\";s:5:\"width\";i:300;s:6:\"height\";i:300;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:6560;s:9:\"uncropped\";b:0;}s:18:\"woocommerce_single\";a:5:{s:4:\"file\";s:31:\"glass-pour-over-set-600x600.png\";s:5:\"width\";i:600;s:6:\"height\";i:600;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:16290;}s:29:\"woocommerce_gallery_thumbnail\";a:5:{s:4:\"file\";s:31:\"glass-pour-over-set-100x100.png\";s:5:\"width\";i:100;s:6:\"height\";i:100;s:9:\"mime-type\";s:9:\"image/png\";s:8:\"filesize\";i:1814;}}s:10:\"image_meta\";a:13:{s:8:\"aperture\";s:1:\"0\";s:6:\"credit\";s:0:\"\";s:6:\"camera\";s:0:\"\";s:7:\"caption\";s:0:\"\";s:17:\"created_timestamp\";s:1:\"0\";s:9:\"copyright\";s:0:\"\";s:12:\"focal_length\";s:1:\"0\";s:3:\"iso\";s:1:\"0\";s:13:\"shutter_speed\";s:1:\"0\";s:5:\"title\";s:0:\"\";s:11:\"orientation\";s:1:\"0\";s:8:\"keywords\";a:0:{}s:3:\"alt\";s:0:\"\";}}'),(394,50,'_stock','18'),(395,50,'_stock_status','instock'),(396,50,'_wc_average_rating','0'),(397,50,'_wc_review_count','0'),(398,50,'_product_version','11.3.0'),(399,50,'_price','38'),(400,50,'_hearth_badge',''),(401,50,'_hearth_origin',''),(402,50,'_hearth_notes','Borosilicate dripper · 600 ml server · 40 filters'),(403,50,'_hearth_brew','Fits 1–3 cups. Dishwasher safe.'),(595,78,'_hh_sku','HH-E01'),(596,78,'_wp_attachment_image_alt','Glass Pour-Over Set packaging'),(408,52,'_sku','HH-E02'),(409,52,'_regular_price','64'),(410,52,'total_sales','0'),(411,52,'_tax_status','taxable'),(412,52,'_tax_class',''),(413,52,'_manage_stock','yes'),(414,52,'_backorders','no'),(415,52,'_sold_individually','no'),(416,52,'_weight','0.8'),(417,52,'_virtual','no'),(418,52,'_downloadable','no'),(419,52,'_download_limit','-1'),(420,52,'_download_expiry','-1'),(597,50,'_thumbnail_id','78'),(422,52,'_stock','12'),(423,52,'_stock_status','instock'),(424,52,'_wc_average_rating','0'),(425,52,'_wc_review_count','0'),(426,52,'_product_version','11.3.0'),(427,52,'_price','64'),(428,52,'_hearth_badge','Staff pick'),(429,52,'_hearth_origin',''),(430,52,'_hearth_notes','Stainless conical burrs · 30 grind settings'),(431,52,'_hearth_brew','Grind fresh, just before brewing.'),(637,84,'_menu_item_object_id','19'),(636,84,'_menu_item_menu_item_parent','0'),(635,84,'_menu_item_type','taxonomy'),(634,83,'_menu_item_url',''),(633,83,'_menu_item_xfn',''),(632,83,'_menu_item_classes','a:1:{i:0;s:0:\"\";}'),(631,83,'_menu_item_target',''),(630,83,'_menu_item_object','product_cat'),(629,83,'_menu_item_object_id','18'),(628,83,'_menu_item_menu_item_parent','0'),(627,83,'_menu_item_type','taxonomy'),(626,82,'_menu_item_url',''),(625,82,'_menu_item_xfn',''),(624,82,'_menu_item_classes','a:1:{i:0;s:0:\"\";}'),(623,82,'_menu_item_target',''),(622,82,'_menu_item_object','product_cat'),(621,82,'_menu_item_object_id','17'),(620,82,'_menu_item_menu_item_parent','0'),(619,82,'_menu_item_type','taxonomy'),(618,81,'_menu_item_url',''),(617,81,'_menu_item_xfn',''),(616,81,'_menu_item_classes','a:1:{i:0;s:0:\"\";}'),(615,81,'_menu_item_target',''),(614,81,'_menu_item_object','product_cat'),(613,81,'_menu_item_object_id','16'),(612,81,'_menu_item_menu_item_parent','0'),(611,81,'_menu_item_type','taxonomy'),(610,80,'_menu_item_url',''),(609,80,'_menu_item_xfn',''),(608,80,'_menu_item_classes','a:1:{i:0;s:0:\"\";}'),(607,80,'_menu_item_target',''),(606,80,'_menu_item_object','page'),(605,80,'_menu_item_object_id','7'),(604,80,'_menu_item_menu_item_parent','0'),(603,80,'_menu_item_type','post_type'),(685,90,'_menu_item_object_id','18'),(684,90,'_menu_item_menu_item_parent','0'),(683,90,'_menu_item_type','post_type'),(682,89,'_menu_item_url',''),(681,89,'_menu_item_xfn',''),(680,89,'_menu_item_classes','a:1:{i:0;s:0:\"\";}'),(679,89,'_menu_item_target',''),(678,89,'_menu_item_object','page'),(677,89,'_menu_item_object_id','19'),(676,89,'_menu_item_menu_item_parent','0'),(675,89,'_menu_item_type','post_type'),(674,88,'_menu_item_url',''),(673,88,'_menu_item_xfn',''),(672,88,'_menu_item_classes','a:1:{i:0;s:0:\"\";}'),(671,88,'_menu_item_target',''),(670,88,'_menu_item_object','page'),(669,88,'_menu_item_object_id','17'),(668,88,'_menu_item_menu_item_parent','0'),(667,88,'_menu_item_type','post_type'),(666,87,'_menu_item_url',''),(665,87,'_menu_item_xfn',''),(664,87,'_menu_item_classes','a:1:{i:0;s:0:\"\";}'),(663,87,'_menu_item_target',''),(662,87,'_menu_item_object','page'),(661,87,'_menu_item_object_id','15'),(660,87,'_menu_item_menu_item_parent','0'),(659,87,'_menu_item_type','post_type'),(658,86,'_menu_item_url',''),(657,86,'_menu_item_xfn',''),(656,86,'_menu_item_classes','a:1:{i:0;s:0:\"\";}'),(655,86,'_menu_item_target',''),(654,86,'_menu_item_object','page'),(653,86,'_menu_item_object_id','14'),(652,86,'_menu_item_menu_item_parent','0'),(651,86,'_menu_item_type','post_type'),(600,79,'_hh_sku','HH-E02'),(601,79,'_wp_attachment_image_alt','Hand Burr Grinder packaging'),(602,52,'_thumbnail_id','79'),(638,84,'_menu_item_object','product_cat'),(639,84,'_menu_item_target',''),(640,84,'_menu_item_classes','a:1:{i:0;s:0:\"\";}'),(641,84,'_menu_item_xfn',''),(642,84,'_menu_item_url',''),(643,85,'_menu_item_type','post_type'),(644,85,'_menu_item_menu_item_parent','0'),(645,85,'_menu_item_object_id','16'),(646,85,'_menu_item_object','page'),(647,85,'_menu_item_target',''),(648,85,'_menu_item_classes','a:1:{i:0;s:0:\"\";}'),(649,85,'_menu_item_xfn',''),(650,85,'_menu_item_url',''),(686,90,'_menu_item_object','page'),(687,90,'_menu_item_target',''),(688,90,'_menu_item_classes','a:1:{i:0;s:0:\"\";}'),(689,90,'_menu_item_xfn',''),(690,90,'_menu_item_url',''),(691,91,'_menu_item_type','post_type'),(692,91,'_menu_item_menu_item_parent','0'),(693,91,'_menu_item_object_id','13'),(694,91,'_menu_item_object','page'),(695,91,'_menu_item_target',''),(696,91,'_menu_item_classes','a:1:{i:0;s:0:\"\";}'),(697,91,'_menu_item_xfn',''),(698,91,'_menu_item_url','');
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
) ENGINE=MyISAM AUTO_INCREMENT=92 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_posts`
--

LOCK TABLES `wp_posts` WRITE;
/*!40000 ALTER TABLE `wp_posts` DISABLE KEYS */;
INSERT INTO `wp_posts` VALUES (15,1,'2026-11-15 07:56:07','2026-11-15 15:56:07','<!-- wp:paragraph --><p>Fresh coffee or tea on your schedule. Choose a roast or leaf, pick a rhythm, and skip, swap or pause any time from your account.</p><!-- /wp:paragraph --><!-- wp:heading --><h2 class=\"wp-block-heading\">How it works</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Every 2, 3 or 4 weeks we roast or pack your order and ship it the same day. Subscribers save 12% and always ship free.</p><!-- /wp:paragraph --><!-- wp:heading --><h2 class=\"wp-block-heading\">Roaster’s Choice</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Let us surprise you with a rotating single origin, chosen at the cupping table each month.</p><!-- /wp:paragraph -->','Subscriptions','','publish','closed','closed','','subscriptions','','','2026-11-15 07:56:07','2026-11-15 15:56:07','',0,'http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/?page_id=15',0,'page','',0),(12,1,'2026-11-15 07:56:07','2026-11-15 15:56:07','','Home','','publish','closed','closed','','home','','','2026-11-15 07:56:07','2026-11-15 15:56:07','',0,'http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/?page_id=12',0,'page','',0),(13,1,'2026-11-15 07:56:07','2026-11-15 15:56:07','','Journal','','publish','closed','closed','','journal','','','2026-11-15 07:56:07','2026-11-15 15:56:07','',0,'http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/?page_id=13',0,'page','',0),(14,1,'2026-11-15 07:56:07','2026-11-15 15:56:07','<!-- wp:paragraph --><p>We buy green coffee and loose-leaf tea directly from a small circle of growers we visit, taste with, and pay well above commodity price.</p><!-- /wp:paragraph --><!-- wp:heading --><h2 class=\"wp-block-heading\">Coffee</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Our coffees come from family farms and washing stations in Colombia, Ethiopia and Brazil. Every lot is cupped before we commit, then roasted in small batches every Tuesday and Friday.</p><!-- /wp:paragraph --><!-- wp:heading --><h2 class=\"wp-block-heading\">Tea</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Our teas are picked in Assam, Fujian, Alishan and Uji, and shipped in nitrogen-flushed bags so the leaf arrives as fresh as it left the garden.</p><!-- /wp:paragraph --><!-- wp:heading --><h2 class=\"wp-block-heading\">Packaging</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Bags are home-compostable, tins are refillable, and every shipping box is recycled cardboard.</p><!-- /wp:paragraph -->','Our Sourcing','','publish','closed','closed','','our-sourcing','','','2026-11-15 07:56:07','2026-11-15 15:56:07','',0,'http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/?page_id=14',0,'page','',0),(3,1,'2026-11-15 15:52:59','2026-11-15 15:52:59','<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Who we are</h2>\n<!-- /wp:heading -->\n<!-- wp:paragraph -->\n<p><strong class=\"privacy-policy-tutorial\">Suggested text: </strong>Our website address is: http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow.</p>\n<!-- /wp:paragraph -->\n<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Comments</h2>\n<!-- /wp:heading -->\n<!-- wp:paragraph -->\n<p><strong class=\"privacy-policy-tutorial\">Suggested text: </strong>When visitors leave comments on the site we collect the data shown in the comments form, and also the visitor&#8217;s IP address and browser user agent string to help spam detection.</p>\n<!-- /wp:paragraph -->\n<!-- wp:paragraph -->\n<p>An anonymized string created from your email address (also called a hash) may be provided to the Gravatar service to see if you are using it. The Gravatar service privacy policy is available here: https://automattic.com/privacy/. After approval of your comment, your profile picture is visible to the public in the context of your comment.</p>\n<!-- /wp:paragraph -->\n<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Media</h2>\n<!-- /wp:heading -->\n<!-- wp:paragraph -->\n<p><strong class=\"privacy-policy-tutorial\">Suggested text: </strong>If you upload images to the website, you should avoid uploading images with embedded location data (EXIF GPS) included. Visitors to the website can download and extract any location data from images on the website.</p>\n<!-- /wp:paragraph -->\n<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Cookies</h2>\n<!-- /wp:heading -->\n<!-- wp:paragraph -->\n<p><strong class=\"privacy-policy-tutorial\">Suggested text: </strong>If you leave a comment on our site you may opt-in to saving your name, email address and website in cookies. These are for your convenience so that you do not have to fill in your details again when you leave another comment. These cookies will last for one year.</p>\n<!-- /wp:paragraph -->\n<!-- wp:paragraph -->\n<p>If you visit our login page, we will set a temporary cookie to determine if your browser accepts cookies. This cookie contains no personal data and is discarded when you close your browser.</p>\n<!-- /wp:paragraph -->\n<!-- wp:paragraph -->\n<p>When you log in, we will also set up several cookies to save your login information and your screen display choices. Login cookies last for two days, and screen options cookies last for a year. If you select &quot;Remember Me&quot;, your login will persist for two weeks. If you log out of your account, the login cookies will be removed.</p>\n<!-- /wp:paragraph -->\n<!-- wp:paragraph -->\n<p>If you edit or publish an article, an additional cookie will be saved in your browser. This cookie includes no personal data and simply indicates the post ID of the article you just edited. It expires after 1 day.</p>\n<!-- /wp:paragraph -->\n<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Embedded content from other websites</h2>\n<!-- /wp:heading -->\n<!-- wp:paragraph -->\n<p><strong class=\"privacy-policy-tutorial\">Suggested text: </strong>Articles on this site may include embedded content (e.g. videos, images, articles, etc.). Embedded content from other websites behaves in the exact same way as if the visitor has visited the other website.</p>\n<!-- /wp:paragraph -->\n<!-- wp:paragraph -->\n<p>These websites may collect data about you, use cookies, embed additional third-party tracking, and monitor your interaction with that embedded content, including tracking your interaction with the embedded content if you have an account and are logged in to that website.</p>\n<!-- /wp:paragraph -->\n<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Who we share your data with</h2>\n<!-- /wp:heading -->\n<!-- wp:paragraph -->\n<p><strong class=\"privacy-policy-tutorial\">Suggested text: </strong>If you request a password reset, your IP address will be included in the reset email.</p>\n<!-- /wp:paragraph -->\n<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">How long we retain your data</h2>\n<!-- /wp:heading -->\n<!-- wp:paragraph -->\n<p><strong class=\"privacy-policy-tutorial\">Suggested text: </strong>If you leave a comment, the comment and its metadata are retained indefinitely. This is so we can recognize and approve any follow-up comments automatically instead of holding them in a moderation queue.</p>\n<!-- /wp:paragraph -->\n<!-- wp:paragraph -->\n<p>For users that register on our website (if any), we also store the personal information they provide in their user profile. All users can see, edit, or delete their personal information at any time (except they cannot change their username). Website administrators can also see and edit that information.</p>\n<!-- /wp:paragraph -->\n<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">What rights you have over your data</h2>\n<!-- /wp:heading -->\n<!-- wp:paragraph -->\n<p><strong class=\"privacy-policy-tutorial\">Suggested text: </strong>If you have an account on this site, or have left comments, you can request to receive an exported file of the personal data we hold about you, including any data you have provided to us. You can also request that we erase any personal data we hold about you. This does not include any data we are obliged to keep for administrative, legal, or security purposes.</p>\n<!-- /wp:paragraph -->\n<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Where your data is sent</h2>\n<!-- /wp:heading -->\n<!-- wp:paragraph -->\n<p><strong class=\"privacy-policy-tutorial\">Suggested text: </strong>Visitor comments may be checked through an automated spam detection service.</p>\n<!-- /wp:paragraph -->\n','Privacy Policy','','draft','closed','open','','privacy-policy','','','2026-11-15 15:52:59','2026-11-15 15:52:59','',0,'http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/?page_id=3',0,'page','',0),(4,0,'2026-11-15 15:53:39','2026-11-15 15:53:39','<!-- wp:page-list /-->','Navigation','','publish','closed','closed','','navigation','','','2026-11-15 15:53:39','2026-11-15 15:53:39','',0,'http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/2026/11/15/navigation/',0,'wp_navigation','',0),(5,0,'2026-11-15 15:53:39','2026-11-15 15:53:39','<!-- wp:page-list /-->','Navigation','','publish','closed','closed','','navigation-2','','','2026-11-15 15:53:39','2026-11-15 15:53:39','',0,'http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/index.php/2026/11/15/navigation-2/',0,'wp_navigation','',0),(6,0,'2026-11-15 15:53:48','2026-11-15 15:53:48','','woocommerce-placeholder','','inherit','open','closed','','woocommerce-placeholder','','','2026-11-15 15:53:48','2026-11-15 15:53:48','',0,'http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-content/uploads/2026/11/woocommerce-placeholder.webp',0,'attachment','image/webp',0),(7,1,'2026-11-15 15:53:49','2026-11-15 15:53:49','','Shop','','publish','closed','closed','','shop','','','2026-11-15 15:53:49','2026-11-15 15:53:49','',0,'http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/?page_id=7',0,'page','',0),(8,1,'2026-11-15 15:53:49','2026-11-15 15:53:49','<!-- wp:woocommerce/cart -->\n<div class=\"wp-block-woocommerce-cart alignwide is-loading\"><!-- wp:woocommerce/filled-cart-block -->\n<div class=\"wp-block-woocommerce-filled-cart-block\"><!-- wp:woocommerce/cart-items-block -->\n<div class=\"wp-block-woocommerce-cart-items-block\"><!-- wp:woocommerce/cart-line-items-block -->\n<div class=\"wp-block-woocommerce-cart-line-items-block\"></div>\n<!-- /wp:woocommerce/cart-line-items-block -->\n\n<!-- wp:woocommerce/product-collection {\"queryId\":0,\"query\":{\"perPage\":3,\"pages\":1,\"offset\":0,\"postType\":\"product\",\"order\":\"asc\",\"orderBy\":\"title\",\"search\":\"\",\"exclude\":[],\"inherit\":false,\"taxQuery\":[],\"isProductCollectionBlock\":true,\"featured\":false,\"woocommerceOnSale\":false,\"woocommerceStockStatus\":[\"instock\",\"outofstock\",\"onbackorder\"],\"woocommerceAttributes\":[],\"woocommerceHandPickedProducts\":[],\"filterable\":false,\"relatedBy\":{\"categories\":true,\"tags\":true}},\"tagName\":\"div\",\"displayLayout\":{\"type\":\"flex\",\"columns\":3,\"shrinkColumns\":true},\"dimensions\":{\"widthType\":\"fill\"},\"collection\":\"woocommerce/product-collection/cross-sells\",\"hideControls\":[\"filterable\"],\"queryContextIncludes\":[\"collection\"]} -->\n<div class=\"wp-block-woocommerce-product-collection\"><!-- wp:pattern {\"slug\":\"woocommerce/cart-cross-sells-message\"} /-->\n\n<!-- wp:woocommerce/product-template -->\n<!-- wp:woocommerce/product-image {\"showSaleBadge\":false,\"imageSizing\":\"thumbnail\"} -->\n<!-- wp:woocommerce/product-sale-badge {\"align\":\"right\"} /-->\n<!-- /wp:woocommerce/product-image -->\n\n<!-- wp:post-title {\"textAlign\":\"center\",\"isLink\":true,\"style\":{\"spacing\":{\"margin\":{\"bottom\":\"0.75rem\",\"top\":\"0\"}},\"typography\":{\"lineHeight\":\"1.4\"}},\"fontSize\":\"medium\",\"__woocommerceNamespace\":\"woocommerce/product-collection/product-title\"} /-->\n\n<!-- wp:woocommerce/product-price {\"textAlign\":\"center\",\"fontSize\":\"small\"} /-->\n\n<!-- wp:woocommerce/product-button {\"textAlign\":\"center\",\"fontSize\":\"small\"} /-->\n<!-- /wp:woocommerce/product-template --></div>\n<!-- /wp:woocommerce/product-collection --></div>\n\n<!-- /wp:woocommerce/cart-items-block -->\n\n<!-- wp:woocommerce/cart-totals-block -->\n<div class=\"wp-block-woocommerce-cart-totals-block\"><!-- wp:woocommerce/cart-order-summary-block -->\n<div class=\"wp-block-woocommerce-cart-order-summary-block\"><!-- wp:woocommerce/cart-order-summary-heading-block -->\n<div class=\"wp-block-woocommerce-cart-order-summary-heading-block\"></div>\n<!-- /wp:woocommerce/cart-order-summary-heading-block -->\n\n<!-- wp:woocommerce/cart-order-summary-coupon-form-block -->\n<div class=\"wp-block-woocommerce-cart-order-summary-coupon-form-block\"></div>\n<!-- /wp:woocommerce/cart-order-summary-coupon-form-block -->\n\n<!-- wp:woocommerce/cart-order-summary-subtotal-block -->\n<div class=\"wp-block-woocommerce-cart-order-summary-subtotal-block\"></div>\n<!-- /wp:woocommerce/cart-order-summary-subtotal-block -->\n\n<!-- wp:woocommerce/cart-order-summary-fee-block -->\n<div class=\"wp-block-woocommerce-cart-order-summary-fee-block\"></div>\n<!-- /wp:woocommerce/cart-order-summary-fee-block -->\n\n<!-- wp:woocommerce/cart-order-summary-discount-block -->\n<div class=\"wp-block-woocommerce-cart-order-summary-discount-block\"></div>\n<!-- /wp:woocommerce/cart-order-summary-discount-block -->\n\n<!-- wp:woocommerce/cart-order-summary-shipping-block -->\n<div class=\"wp-block-woocommerce-cart-order-summary-shipping-block\"></div>\n<!-- /wp:woocommerce/cart-order-summary-shipping-block -->\n\n<!-- wp:woocommerce/cart-order-summary-taxes-block -->\n<div class=\"wp-block-woocommerce-cart-order-summary-taxes-block\"></div>\n<!-- /wp:woocommerce/cart-order-summary-taxes-block --></div>\n<!-- /wp:woocommerce/cart-order-summary-block -->\n\n<!-- wp:woocommerce/cart-express-payment-block -->\n<div class=\"wp-block-woocommerce-cart-express-payment-block\"></div>\n<!-- /wp:woocommerce/cart-express-payment-block -->\n\n<!-- wp:woocommerce/proceed-to-checkout-block -->\n<div class=\"wp-block-woocommerce-proceed-to-checkout-block\"></div>\n<!-- /wp:woocommerce/proceed-to-checkout-block -->\n\n<!-- wp:woocommerce/cart-accepted-payment-methods-block -->\n<div class=\"wp-block-woocommerce-cart-accepted-payment-methods-block\"></div>\n<!-- /wp:woocommerce/cart-accepted-payment-methods-block --></div>\n<!-- /wp:woocommerce/cart-totals-block --></div>\n<!-- /wp:woocommerce/filled-cart-block -->\n\n<!-- wp:woocommerce/empty-cart-block -->\n<div class=\"wp-block-woocommerce-empty-cart-block\"><!-- wp:pattern {\"slug\":\"woocommerce/cart-empty-message\"} /-->\n\n<!-- wp:spacer {\"height\":\"40px\"} -->\n<div style=\"height:40px\" aria-hidden=\"true\" class=\"wp-block-spacer\"></div>\n<!-- /wp:spacer -->\n\n<!-- wp:pattern {\"slug\":\"woocommerce/cart-new-in-store-message\"} /-->\n\n<!-- wp:woocommerce/product-new {\"columns\":4,\"rows\":1} /--></div>\n<!-- /wp:woocommerce/empty-cart-block --></div>\n<!-- /wp:woocommerce/cart -->','Cart','','publish','closed','closed','','cart','','','2026-11-15 15:53:49','2026-11-15 15:53:49','',0,'http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/?page_id=8',0,'page','',0),(9,1,'2026-11-15 15:53:49','2026-11-15 15:53:49','<!-- wp:woocommerce/checkout -->\n<div class=\"wp-block-woocommerce-checkout alignwide wc-block-checkout is-loading\"><!-- wp:woocommerce/checkout-fields-block -->\n<div class=\"wp-block-woocommerce-checkout-fields-block\"><!-- wp:woocommerce/checkout-express-payment-block -->\n<div class=\"wp-block-woocommerce-checkout-express-payment-block\"></div>\n<!-- /wp:woocommerce/checkout-express-payment-block -->\n\n<!-- wp:woocommerce/checkout-contact-information-block -->\n<div class=\"wp-block-woocommerce-checkout-contact-information-block\"></div>\n<!-- /wp:woocommerce/checkout-contact-information-block -->\n\n<!-- wp:woocommerce/checkout-shipping-method-block -->\n<div class=\"wp-block-woocommerce-checkout-shipping-method-block\"></div>\n<!-- /wp:woocommerce/checkout-shipping-method-block -->\n\n<!-- wp:woocommerce/checkout-pickup-options-block -->\n<div class=\"wp-block-woocommerce-checkout-pickup-options-block\"></div>\n<!-- /wp:woocommerce/checkout-pickup-options-block -->\n\n<!-- wp:woocommerce/checkout-shipping-address-block -->\n<div class=\"wp-block-woocommerce-checkout-shipping-address-block\"></div>\n<!-- /wp:woocommerce/checkout-shipping-address-block -->\n\n<!-- wp:woocommerce/checkout-billing-address-block -->\n<div class=\"wp-block-woocommerce-checkout-billing-address-block\"></div>\n<!-- /wp:woocommerce/checkout-billing-address-block -->\n\n<!-- wp:woocommerce/checkout-shipping-methods-block -->\n<div class=\"wp-block-woocommerce-checkout-shipping-methods-block\"></div>\n<!-- /wp:woocommerce/checkout-shipping-methods-block -->\n\n<!-- wp:woocommerce/checkout-payment-block -->\n<div class=\"wp-block-woocommerce-checkout-payment-block\"></div>\n<!-- /wp:woocommerce/checkout-payment-block -->\n\n<!-- wp:woocommerce/checkout-additional-information-block -->\n<div class=\"wp-block-woocommerce-checkout-additional-information-block\"></div>\n<!-- /wp:woocommerce/checkout-additional-information-block -->\n\n<!-- wp:woocommerce/checkout-order-note-block -->\n<div class=\"wp-block-woocommerce-checkout-order-note-block\"></div>\n<!-- /wp:woocommerce/checkout-order-note-block -->\n\n<!-- wp:woocommerce/checkout-terms-block -->\n<div class=\"wp-block-woocommerce-checkout-terms-block\"></div>\n<!-- /wp:woocommerce/checkout-terms-block -->\n\n<!-- wp:woocommerce/checkout-actions-block -->\n<div class=\"wp-block-woocommerce-checkout-actions-block\"></div>\n<!-- /wp:woocommerce/checkout-actions-block --></div>\n<!-- /wp:woocommerce/checkout-fields-block -->\n\n<!-- wp:woocommerce/checkout-totals-block -->\n<div class=\"wp-block-woocommerce-checkout-totals-block\"><!-- wp:woocommerce/checkout-order-summary-block -->\n<div class=\"wp-block-woocommerce-checkout-order-summary-block\"><!-- wp:woocommerce/checkout-order-summary-cart-items-block -->\n<div class=\"wp-block-woocommerce-checkout-order-summary-cart-items-block\"></div>\n<!-- /wp:woocommerce/checkout-order-summary-cart-items-block -->\n\n<!-- wp:woocommerce/checkout-order-summary-coupon-form-block -->\n<div class=\"wp-block-woocommerce-checkout-order-summary-coupon-form-block\"></div>\n<!-- /wp:woocommerce/checkout-order-summary-coupon-form-block -->\n\n<!-- wp:woocommerce/checkout-order-summary-subtotal-block -->\n<div class=\"wp-block-woocommerce-checkout-order-summary-subtotal-block\"></div>\n<!-- /wp:woocommerce/checkout-order-summary-subtotal-block -->\n\n<!-- wp:woocommerce/checkout-order-summary-fee-block -->\n<div class=\"wp-block-woocommerce-checkout-order-summary-fee-block\"></div>\n<!-- /wp:woocommerce/checkout-order-summary-fee-block -->\n\n<!-- wp:woocommerce/checkout-order-summary-discount-block -->\n<div class=\"wp-block-woocommerce-checkout-order-summary-discount-block\"></div>\n<!-- /wp:woocommerce/checkout-order-summary-discount-block -->\n\n<!-- wp:woocommerce/checkout-order-summary-shipping-block -->\n<div class=\"wp-block-woocommerce-checkout-order-summary-shipping-block\"></div>\n<!-- /wp:woocommerce/checkout-order-summary-shipping-block -->\n\n<!-- wp:woocommerce/checkout-order-summary-taxes-block -->\n<div class=\"wp-block-woocommerce-checkout-order-summary-taxes-block\"></div>\n<!-- /wp:woocommerce/checkout-order-summary-taxes-block --></div>\n<!-- /wp:woocommerce/checkout-order-summary-block --></div>\n<!-- /wp:woocommerce/checkout-totals-block --></div>\n<!-- /wp:woocommerce/checkout -->','Checkout','','publish','closed','closed','','checkout','','','2026-11-15 15:53:49','2026-11-15 15:53:49','',0,'http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/?page_id=9',0,'page','',0),(10,1,'2026-11-15 15:53:50','2026-11-15 15:53:50','<!-- wp:shortcode -->[woocommerce_my_account]<!-- /wp:shortcode -->','My account','','publish','closed','closed','','my-account','','','2026-11-15 15:53:50','2026-11-15 15:53:50','',0,'http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/?page_id=10',0,'page','',0),(11,1,'2026-11-15 15:53:50','0000-00-00 00:00:00','<!-- wp:paragraph -->\n<p><b>This is a sample page.</b></p>\n<!-- /wp:paragraph -->\n\n<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Overview</h2>\n<!-- /wp:heading -->\n\n<!-- wp:paragraph -->\n<p>Our refund and returns policy lasts 30 days. If 30 days have passed since your purchase, we can’t offer you a full refund or exchange.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph -->\n<p>To be eligible for a return, your item must be unused and in the same condition that you received it. It must also be in the original packaging.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph -->\n<p>Several types of goods are exempt from being returned. Perishable goods such as food, flowers, newspapers or magazines cannot be returned. We also do not accept products that are intimate or sanitary goods, hazardous materials, or flammable liquids or gases.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph -->\n<p>Additional non-returnable items:</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:list -->\n<ul>\n<li>Gift cards</li>\n<li>Downloadable software products</li>\n<li>Some health and personal care items</li>\n</ul>\n<!-- /wp:list -->\n\n<!-- wp:paragraph -->\n<p>To complete your return, we require a receipt or proof of purchase.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph -->\n<p>Please do not send your purchase back to the manufacturer.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph -->\n<p>There are certain situations where only partial refunds are granted:</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:list -->\n<ul>\n<li>Book with obvious signs of use</li>\n<li>CD, DVD, VHS tape, software, video game, cassette tape, or vinyl record that has been opened.</li>\n<li>Any item not in its original condition, is damaged or missing parts for reasons not due to our error.</li>\n<li>Any item that is returned more than 30 days after delivery</li>\n</ul>\n<!-- /wp:list -->\n\n<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Refunds</h2>\n<!-- /wp:heading -->\n\n<!-- wp:paragraph -->\n<p>Once your return is received and inspected, we will send you an email to notify you that we have received your returned item. We will also notify you of the approval or rejection of your refund.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph -->\n<p>If you are approved, then your refund will be processed, and a credit will automatically be applied to your credit card or original method of payment, within a certain amount of days.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:heading {\"level\":3} -->\n<h3 class=\"wp-block-heading\">Late or missing refunds</h3>\n<!-- /wp:heading -->\n\n<!-- wp:paragraph -->\n<p>If you haven’t received a refund yet, first check your bank account again.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph -->\n<p>Then contact your credit card company, it may take some time before your refund is officially posted.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph -->\n<p>Next contact your bank. There is often some processing time before a refund is posted.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph -->\n<p>If you’ve done all of this and you still have not received your refund yet, please contact us at {email address}.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:heading {\"level\":3} -->\n<h3 class=\"wp-block-heading\">Sale items</h3>\n<!-- /wp:heading -->\n\n<!-- wp:paragraph -->\n<p>Only regular priced items may be refunded. Sale items cannot be refunded.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Exchanges</h2>\n<!-- /wp:heading -->\n\n<!-- wp:paragraph -->\n<p>We only replace items if they are defective or damaged. If you need to exchange it for the same item, send us an email at {email address} and send your item to: {physical address}.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Gifts</h2>\n<!-- /wp:heading -->\n\n<!-- wp:paragraph -->\n<p>If the item was marked as a gift when purchased and shipped directly to you, you’ll receive a gift credit for the value of your return. Once the returned item is received, a gift certificate will be mailed to you.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph -->\n<p>If the item wasn’t marked as a gift when purchased, or the gift giver had the order shipped to themselves to give to you later, we will send a refund to the gift giver and they will find out about your return.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Shipping returns</h2>\n<!-- /wp:heading -->\n\n<!-- wp:paragraph -->\n<p>To return your product, you should mail your product to: {physical address}.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph -->\n<p>You will be responsible for paying for your own shipping costs for returning your item. Shipping costs are non-refundable. If you receive a refund, the cost of return shipping will be deducted from your refund.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph -->\n<p>Depending on where you live, the time it may take for your exchanged product to reach you may vary.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph -->\n<p>If you are returning more expensive items, you may consider using a trackable shipping service or purchasing shipping insurance. We don’t guarantee that we will receive your returned item.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Need help?</h2>\n<!-- /wp:heading -->\n\n<!-- wp:paragraph -->\n<p>Contact us at {email} for questions related to refunds and returns.</p>\n<!-- /wp:paragraph -->','Refund and Returns Policy','','draft','closed','closed','','refund_returns','','','2026-11-15 15:53:50','0000-00-00 00:00:00','',0,'http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/?page_id=11',0,'page','',0),(16,1,'2026-11-15 07:56:07','2026-11-15 15:56:07','<!-- wp:paragraph --><p>Book a free 30-minute virtual tasting with our roaster. We will help you find a coffee or tea you love before you buy.</p><!-- /wp:paragraph --><!-- wp:paragraph --><p>Booking form coming soon. In the meantime, email <a href=\"mailto:hello@example.com\">hello@example.com</a> with two or three times that suit you.</p><!-- /wp:paragraph -->','Tasting Table','','publish','closed','closed','','tasting-table','','','2026-11-15 07:56:07','2026-11-15 15:56:07','',0,'http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/?page_id=16',0,'page','',0),(17,1,'2026-11-15 07:56:07','2026-11-15 15:56:07','','Find Your Cup','','publish','closed','closed','','find-your-cup','','','2026-11-15 07:56:07','2026-11-15 15:56:07','',0,'http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/?page_id=17',0,'page','',0),(18,1,'2026-11-15 07:56:07','2026-11-15 15:56:07','<!-- wp:paragraph --><p>Not in love with your cup? Tell us within 30 days and we will send a different roast or tea, or refund you in full. No need to send anything back.</p><!-- /wp:paragraph --><!-- wp:heading --><h2 class=\"wp-block-heading\">Damaged or late orders</h2><!-- /wp:heading --><!-- wp:paragraph --><p>If a parcel arrives damaged or is more than five days late, we will reship it free of charge.</p><!-- /wp:paragraph -->','Returns & Freshness Promise','','publish','closed','closed','','returns','','','2026-11-15 07:56:07','2026-11-15 15:56:07','',0,'http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/?page_id=18',0,'page','',0),(19,1,'2026-11-15 07:56:07','2026-11-15 15:56:07','<!-- wp:heading --><h2 class=\"wp-block-heading\">Pour-over</h2><!-- /wp:heading --><!-- wp:paragraph --><p>20 g coffee, 320 g water at 94°C. Bloom for 40 seconds, then pour in slow circles. Aim to finish around 3:00.</p><!-- /wp:paragraph --><!-- wp:heading --><h2 class=\"wp-block-heading\">French press</h2><!-- /wp:heading --><!-- wp:paragraph --><p>30 g coarse coffee, 500 g water just off the boil. Steep 4 minutes, break the crust, wait 5 more, then pour gently.</p><!-- /wp:paragraph --><!-- wp:heading --><h2 class=\"wp-block-heading\">Black tea</h2><!-- /wp:heading --><!-- wp:paragraph --><p>3 g leaf per 250 ml at 95°C for 3–4 minutes.</p><!-- /wp:paragraph --><!-- wp:heading --><h2 class=\"wp-block-heading\">Matcha</h2><!-- /wp:heading --><!-- wp:paragraph --><p>2 g matcha, 70 ml water at 80°C. Whisk briskly in a W shape until a fine foam forms.</p><!-- /wp:paragraph -->','Brewing Guides','','publish','closed','closed','','brewing-guides','','','2026-11-15 07:56:07','2026-11-15 15:56:07','',0,'http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/?page_id=19',0,'page','',0),(20,1,'2026-11-15 07:56:07','2026-11-15 15:56:07','<!-- wp:paragraph --><p>Every new coffee starts on the cupping table. Here is what we taste for, and why only one in ten samples makes it into a bag.</p><!-- /wp:paragraph --><!-- wp:paragraph --><p>Thanks for reading. Find the beans and leaves from this story in the shop.</p><!-- /wp:paragraph -->','How we choose a new roast','Every new coffee starts on the cupping table. Here is what we taste for, and why only one in ten samples makes it into a bag.','publish','open','open','','how-we-choose-a-new-roast','','','2026-11-15 07:56:07','2026-11-15 15:56:07','',0,'http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/how-we-choose-a-new-roast',0,'post','',0),(21,1,'2026-11-15 07:56:08','2026-11-15 15:56:08','<!-- wp:paragraph --><p>Five minutes, one pot and a good black tea. A small ritual that makes the whole day feel calmer.</p><!-- /wp:paragraph --><!-- wp:paragraph --><p>Thanks for reading. Find the beans and leaves from this story in the shop.</p><!-- /wp:paragraph -->','A slower morning with loose-leaf tea','Five minutes, one pot and a good black tea. A small ritual that makes the whole day feel calmer.','publish','open','open','','a-slower-morning-with-loose-leaf-tea','','','2026-11-15 07:56:08','2026-11-15 15:56:08','',0,'http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/a-slower-morning-with-loose-leaf-tea',0,'post','',0),(22,1,'2026-11-15 07:56:08','2026-11-15 15:56:08','<!-- wp:paragraph --><p>We spent a week with the family that grows our ceremonial matcha. Shade-growing, stone-milling and a lot of tea.</p><!-- /wp:paragraph --><!-- wp:paragraph --><p>Thanks for reading. Find the beans and leaves from this story in the shop.</p><!-- /wp:paragraph -->','Matcha from Uji: the harvest diary','We spent a week with the family that grows our ceremonial matcha. Shade-growing, stone-milling and a lot of tea.','publish','open','open','','matcha-from-uji-the-harvest-diary','','','2026-11-15 07:56:08','2026-11-15 15:56:08','',0,'http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/matcha-from-uji-the-harvest-diary',0,'post','',0),(65,1,'2026-11-15 08:08:15','2026-11-15 16:08:15','','Hearthside House Blend','','inherit','open','closed','','hearthside-house-blend-2','','','2026-11-15 08:08:15','2026-11-15 16:08:15','',0,'http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/hearthside-house-blend-2/',0,'attachment','image/png',0),(24,1,'2026-11-15 07:56:13','2026-11-15 15:56:13','<p>Our everyday blend: round, sweet and comforting, black or with milk.</p><p>Tasting notes: Milk chocolate · caramel · toasted almond.</p>','Hearthside House Blend','Our everyday blend: round, sweet and comforting, black or with milk.','publish','open','closed','','hearthside-house-blend','','','2026-11-15 08:08:16','2026-11-15 16:08:16','',0,'http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/?product=hearthside-house-blend',0,'product','',0),(66,1,'2026-11-15 08:08:16','2026-11-15 16:08:16','','Nariño Single Origin','','inherit','open','closed','','narino-single-origin-2','','','2026-11-15 08:08:16','2026-11-15 16:08:16','',0,'http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/narino-single-origin-2/',0,'attachment','image/png',0),(26,1,'2026-11-15 07:56:17','2026-11-15 15:56:17','<p>A bright, juicy light roast from high-altitude farms in southern Colombia.</p><p>Tasting notes: Apricot · honey · black tea.</p>','Nariño Single Origin','A bright, juicy light roast from high-altitude farms in southern Colombia.','publish','open','closed','','narino-single-origin','','','2026-11-15 08:08:17','2026-11-15 16:08:17','',0,'http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/?product=narino-single-origin',0,'product','',0),(67,1,'2026-11-15 08:08:17','2026-11-15 16:08:17','','Ember Espresso','','inherit','open','closed','','ember-espresso-2','','','2026-11-15 08:08:17','2026-11-15 16:08:17','',0,'http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/ember-espresso-2/',0,'attachment','image/png',0),(28,1,'2026-11-15 07:56:23','2026-11-15 15:56:23','<p>A syrupy espresso roast that sings through milk.</p><p>Tasting notes: Dark cocoa · molasses · cherry.</p>','Ember Espresso','A syrupy espresso roast that sings through milk.','publish','open','closed','','ember-espresso','','','2026-11-15 08:08:18','2026-11-15 16:08:18','',0,'http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/?product=ember-espresso',0,'product','',0),(68,1,'2026-11-15 08:08:18','2026-11-15 16:08:18','','Yirgacheffe Washed','','inherit','open','closed','','yirgacheffe-washed-2','','','2026-11-15 08:08:18','2026-11-15 16:08:18','',0,'http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/yirgacheffe-washed-2/',0,'attachment','image/png',0),(30,1,'2026-11-15 07:56:29','2026-11-15 15:56:29','<p>Floral and tea-like: a classic washed Ethiopian, roasted light.</p><p>Tasting notes: Jasmine · lemon · bergamot.</p>','Yirgacheffe Washed','Floral and tea-like: a classic washed Ethiopian, roasted light.','publish','open','closed','','yirgacheffe-washed','','','2026-11-15 08:08:19','2026-11-15 16:08:19','',0,'http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/?product=yirgacheffe-washed',0,'product','',0),(69,1,'2026-11-15 08:08:19','2026-11-15 16:08:19','','Midnight Decaf','','inherit','open','closed','','midnight-decaf-2','','','2026-11-15 08:08:19','2026-11-15 16:08:19','',0,'http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/midnight-decaf-2/',0,'attachment','image/png',0),(32,1,'2026-11-15 07:56:34','2026-11-15 15:56:34','<p>All the comfort of a cup after dinner, none of the caffeine.</p><p>Tasting notes: Cocoa · brown sugar · walnut.</p>','Midnight Decaf','All the comfort of a cup after dinner, none of the caffeine.','publish','open','closed','','midnight-decaf','','','2026-11-15 08:08:20','2026-11-15 16:08:20','',0,'http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/?product=midnight-decaf',0,'product','',0),(70,1,'2026-11-15 08:08:20','2026-11-15 16:08:20','','Hollow Breakfast Black','','inherit','open','closed','','hollow-breakfast-black-2','','','2026-11-15 08:08:20','2026-11-15 16:08:20','',0,'http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/hollow-breakfast-black-2/',0,'attachment','image/png',0),(34,1,'2026-11-15 07:56:40','2026-11-15 15:56:40','<p>A brisk, full-bodied morning tea that takes milk beautifully.</p><p>Tasting notes: Malt · honey · warm spice.</p>','Hollow Breakfast Black','A brisk, full-bodied morning tea that takes milk beautifully.','publish','open','closed','','hollow-breakfast-black','','','2026-11-15 08:08:21','2026-11-15 16:08:21','',0,'http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/?product=hollow-breakfast-black',0,'product','',0),(36,1,'2026-11-15 07:56:45','2026-11-15 15:56:45','<p>Hand-picked downy buds with a delicate, honeyed sweetness.</p><p>Tasting notes: Melon · hay · soft florals.</p>','Silver Needle White','Hand-picked downy buds with a delicate, honeyed sweetness.','publish','open','closed','','silver-needle-white','','','2026-11-15 08:08:22','2026-11-15 16:08:22','',0,'http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/?product=silver-needle-white',0,'product','',0),(71,1,'2026-11-15 08:08:21','2026-11-15 16:08:21','','Silver Needle White','','inherit','open','closed','','silver-needle-white-2','','','2026-11-15 08:08:21','2026-11-15 16:08:21','',0,'http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/silver-needle-white-2/',0,'attachment','image/png',0),(38,1,'2026-11-15 07:56:51','2026-11-15 15:56:51','<p>A creamy, floral oolong grown above 1,000 m.</p><p>Tasting notes: Orchid · butter · stone fruit.</p>','Alishan High Mountain Oolong','A creamy, floral oolong grown above 1,000 m.','publish','open','closed','','alishan-high-mountain-oolong','','','2026-11-15 08:08:23','2026-11-15 16:08:23','',0,'http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/?product=alishan-high-mountain-oolong',0,'product','',0),(72,1,'2026-11-15 08:08:22','2026-11-15 16:08:22','','Alishan High Mountain Oolong','','inherit','open','closed','','alishan-high-mountain-oolong-2','','','2026-11-15 08:08:22','2026-11-15 16:08:22','',0,'http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/alishan-high-mountain-oolong-2/',0,'attachment','image/png',0),(40,1,'2026-11-15 07:56:54','2026-11-15 15:56:54','<p>A soothing evening blend of whole chamomile flowers and honeybush.</p><p>Tasting notes: Apple · honey · soft vanilla.</p>','Chamomile & Honeybush','A soothing evening blend of whole chamomile flowers and honeybush.','publish','open','closed','','chamomile-honeybush','','','2026-11-15 08:08:24','2026-11-15 16:08:24','',0,'http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/?product=chamomile-honeybush',0,'product','',0),(73,1,'2026-11-15 08:08:23','2026-11-15 16:08:23','','Chamomile & Honeybush','','inherit','open','closed','','chamomile-honeybush-2','','','2026-11-15 08:08:23','2026-11-15 16:08:23','',0,'http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/chamomile-honeybush-2/',0,'attachment','image/png',0),(42,1,'2026-11-15 07:56:57','2026-11-15 15:56:57','<p>Shade-grown, stone-milled first-flush matcha for whisking straight.</p><p>Tasting notes: Umami · sweet cream · fresh greens.</p>','Ceremonial Uji Matcha','Shade-grown, stone-milled first-flush matcha for whisking straight.','publish','open','closed','','ceremonial-uji-matcha','','','2026-11-15 08:08:25','2026-11-15 16:08:25','',0,'http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/?product=ceremonial-uji-matcha',0,'product','',0),(74,1,'2026-11-15 08:08:24','2026-11-15 16:08:24','','Ceremonial Uji Matcha','','inherit','open','closed','','ceremonial-uji-matcha-2','','','2026-11-15 08:08:24','2026-11-15 16:08:24','',0,'http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/ceremonial-uji-matcha-2/',0,'attachment','image/png',0),(44,1,'2026-11-15 07:56:58','2026-11-15 15:56:58','<p>A vibrant, forgiving matcha made for lattes and iced drinks.</p><p>Tasting notes: Grassy · nutty · smooth.</p>','Everyday Latte Matcha','A vibrant, forgiving matcha made for lattes and iced drinks.','publish','open','closed','','everyday-latte-matcha','','','2026-11-15 08:08:26','2026-11-15 16:08:26','',0,'http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/?product=everyday-latte-matcha',0,'product','',0),(75,1,'2026-11-15 08:08:25','2026-11-15 16:08:25','','Everyday Latte Matcha','','inherit','open','closed','','everyday-latte-matcha-2','','','2026-11-15 08:08:25','2026-11-15 16:08:25','',0,'http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/everyday-latte-matcha-2/',0,'attachment','image/png',0),(46,1,'2026-11-15 07:57:03','2026-11-15 15:57:03','<p>Our best-loved coffee and tea with a hand-thrown stoneware mug, wrapped and ready to give.</p><p>Tasting notes: House Blend · Breakfast Black · stoneware mug.</p>','Slow Morning Gift Box','Our best-loved coffee and tea with a hand-thrown stoneware mug, wrapped and ready to give.','publish','open','closed','','slow-morning-gift-box','','','2026-11-15 08:08:27','2026-11-15 16:08:27','',0,'http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/?product=slow-morning-gift-box',0,'product','',0),(76,1,'2026-11-15 08:08:26','2026-11-15 16:08:26','','Slow Morning Gift Box','','inherit','open','closed','','slow-morning-gift-box-2','','','2026-11-15 08:08:26','2026-11-15 16:08:26','',0,'http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/slow-morning-gift-box-2/',0,'attachment','image/png',0),(48,1,'2026-11-15 07:57:08','2026-11-15 15:57:08','<p>Six of our favorite loose-leaf teas in small tins: the easiest way to find your cup.</p><p>Tasting notes: Six teas · 25 g each.</p>','Tea Explorer Sampler','Six of our favorite loose-leaf teas in small tins: the easiest way to find your cup.','publish','open','closed','','tea-explorer-sampler','','','2026-11-15 08:08:28','2026-11-15 16:08:28','',0,'http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/?product=tea-explorer-sampler',0,'product','',0),(50,1,'2026-11-15 07:57:12','2026-11-15 15:57:12','<p>Everything you need to brew a clean, sweet cup of pour-over at home.</p><p>Tasting notes: Borosilicate dripper · 600 ml server · 40 filters.</p>','Glass Pour-Over Set','Everything you need to brew a clean, sweet cup of pour-over at home.','publish','open','closed','','glass-pour-over-set','','','2026-11-15 08:08:29','2026-11-15 16:08:29','',0,'http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/?product=glass-pour-over-set',0,'product','',0),(77,1,'2026-11-15 08:08:27','2026-11-15 16:08:27','','Tea Explorer Sampler','','inherit','open','closed','','tea-explorer-sampler-2','','','2026-11-15 08:08:27','2026-11-15 16:08:27','',0,'http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/tea-explorer-sampler-2/',0,'attachment','image/png',0),(52,1,'2026-11-15 07:57:18','2026-11-15 15:57:18','<p>A compact grinder with steel burrs for an even grind from espresso to French press.</p><p>Tasting notes: Stainless conical burrs · 30 grind settings.</p>','Hand Burr Grinder','A compact grinder with steel burrs for an even grind from espresso to French press.','publish','open','closed','','hand-burr-grinder','','','2026-11-15 08:08:30','2026-11-15 16:08:30','',0,'http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/?product=hand-burr-grinder',0,'product','',0),(84,1,'2026-11-15 08:08:30','2026-11-15 16:08:30',' ','','','publish','closed','closed','','84','','','2026-11-15 08:08:30','2026-11-15 16:08:30','',0,'http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/84/',5,'nav_menu_item','',0),(83,1,'2026-11-15 08:08:30','2026-11-15 16:08:30',' ','','','publish','closed','closed','','83','','','2026-11-15 08:08:30','2026-11-15 16:08:30','',0,'http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/83/',4,'nav_menu_item','',0),(82,1,'2026-11-15 08:08:30','2026-11-15 16:08:30',' ','','','publish','closed','closed','','82','','','2026-11-15 08:08:30','2026-11-15 16:08:30','',0,'http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/82/',3,'nav_menu_item','',0),(81,1,'2026-11-15 08:08:30','2026-11-15 16:08:30',' ','','','publish','closed','closed','','81','','','2026-11-15 08:08:30','2026-11-15 16:08:30','',0,'http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/81/',2,'nav_menu_item','',0),(80,1,'2026-11-15 08:08:30','2026-11-15 16:08:30',' ','','','publish','closed','closed','','80','','','2026-11-15 08:08:30','2026-11-15 16:08:30','',0,'http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/80/',1,'nav_menu_item','',0),(90,1,'2026-11-15 08:08:31','2026-11-15 16:08:31','','Returns','','publish','closed','closed','','returns','','','2026-11-15 08:08:31','2026-11-15 16:08:31','',0,'http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/returns/',5,'nav_menu_item','',0),(89,1,'2026-11-15 08:08:31','2026-11-15 16:08:31','','Brewing guides','','publish','closed','closed','','brewing-guides','','','2026-11-15 08:08:31','2026-11-15 16:08:31','',0,'http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/brewing-guides/',4,'nav_menu_item','',0),(88,1,'2026-11-15 08:08:31','2026-11-15 16:08:31','','Find your cup','','publish','closed','closed','','find-your-cup','','','2026-11-15 08:08:31','2026-11-15 16:08:31','',0,'http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/find-your-cup/',3,'nav_menu_item','',0),(87,1,'2026-11-15 08:08:31','2026-11-15 16:08:31',' ','','','publish','closed','closed','','87','','','2026-11-15 08:08:31','2026-11-15 16:08:31','',0,'http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/87/',2,'nav_menu_item','',0),(86,1,'2026-11-15 08:08:31','2026-11-15 16:08:31','','Our sourcing','','publish','closed','closed','','our-sourcing','','','2026-11-15 08:08:31','2026-11-15 16:08:31','',0,'http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/our-sourcing/',1,'nav_menu_item','',0),(78,1,'2026-11-15 08:08:28','2026-11-15 16:08:28','','Glass Pour-Over Set','','inherit','open','closed','','glass-pour-over-set-2','','','2026-11-15 08:08:28','2026-11-15 16:08:28','',0,'http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/glass-pour-over-set-2/',0,'attachment','image/png',0),(79,1,'2026-11-15 08:08:29','2026-11-15 16:08:29','','Hand Burr Grinder','','inherit','open','closed','','hand-burr-grinder-2','','','2026-11-15 08:08:29','2026-11-15 16:08:29','',0,'http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/hand-burr-grinder-2/',0,'attachment','image/png',0),(85,1,'2026-11-15 08:08:30','2026-11-15 16:08:30',' ','','','publish','closed','closed','','85','','','2026-11-15 08:08:30','2026-11-15 16:08:30','',0,'http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/85/',6,'nav_menu_item','',0),(91,1,'2026-11-15 08:08:31','2026-11-15 16:08:31',' ','','','publish','closed','closed','','91','','','2026-11-15 08:08:31','2026-11-15 16:08:31','',0,'http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/91/',6,'nav_menu_item','',0);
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
INSERT INTO `wp_term_relationships` VALUES (20,1,0),(21,1,0),(22,1,0),(24,16,0),(24,2,0),(26,16,0),(26,2,0),(28,16,0),(28,2,0),(30,16,0),(30,2,0),(32,16,0),(32,2,0),(34,17,0),(34,2,0),(36,17,0),(36,2,0),(38,17,0),(38,2,0),(40,17,0),(40,2,0),(42,18,0),(42,2,0),(44,18,0),(44,2,0),(46,19,0),(46,2,0),(48,19,0),(48,2,0),(50,20,0),(50,2,0),(52,20,0),(52,2,0),(85,23,0),(84,23,0),(83,23,0),(82,23,0),(81,23,0),(80,23,0),(91,24,0),(90,24,0),(89,24,0),(88,24,0),(87,24,0),(86,24,0);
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
) ENGINE=MyISAM AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_term_taxonomy`
--

LOCK TABLES `wp_term_taxonomy` WRITE;
/*!40000 ALTER TABLE `wp_term_taxonomy` DISABLE KEYS */;
INSERT INTO `wp_term_taxonomy` VALUES (1,1,'category','',0,3),(2,2,'product_type','',0,15),(3,3,'product_type','',0,0),(4,4,'product_type','',0,0),(5,5,'product_type','',0,0),(6,6,'product_visibility','',0,0),(7,7,'product_visibility','',0,0),(8,8,'product_visibility','',0,0),(9,9,'product_visibility','',0,0),(10,10,'product_visibility','',0,0),(11,11,'product_visibility','',0,0),(12,12,'product_visibility','',0,0),(13,13,'product_visibility','',0,0),(14,14,'product_visibility','',0,0),(15,15,'product_cat','',0,0),(16,16,'product_cat','Small-batch roasts, from comforting blends to bright single origins.',0,5),(17,17,'product_cat','Loose-leaf black, white, oolong and herbal teas.',0,4),(18,18,'product_cat','Stone-milled green tea from Uji and Kagoshima.',0,2),(19,19,'product_cat','Ready-to-give boxes and samplers.',0,2),(20,20,'product_cat','Simple tools for a better cup at home.',0,2),(23,23,'nav_menu','',0,6),(24,24,'nav_menu','',0,6);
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
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_termmeta`
--

LOCK TABLES `wp_termmeta` WRITE;
/*!40000 ALTER TABLE `wp_termmeta` DISABLE KEYS */;
INSERT INTO `wp_termmeta` VALUES (1,16,'product_count_product_cat','5'),(2,17,'product_count_product_cat','4'),(3,18,'product_count_product_cat','2'),(4,19,'product_count_product_cat','2'),(5,20,'product_count_product_cat','2');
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
) ENGINE=MyISAM AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_terms`
--

LOCK TABLES `wp_terms` WRITE;
/*!40000 ALTER TABLE `wp_terms` DISABLE KEYS */;
INSERT INTO `wp_terms` VALUES (1,'Uncategorized','uncategorized',0),(2,'simple','simple',0),(3,'grouped','grouped',0),(4,'variable','variable',0),(5,'external','external',0),(6,'exclude-from-search','exclude-from-search',0),(7,'exclude-from-catalog','exclude-from-catalog',0),(8,'featured','featured',0),(9,'outofstock','outofstock',0),(10,'rated-1','rated-1',0),(11,'rated-2','rated-2',0),(12,'rated-3','rated-3',0),(13,'rated-4','rated-4',0),(14,'rated-5','rated-5',0),(15,'Uncategorized','uncategorized',0),(16,'Coffee','coffee',0),(17,'Tea','tea',0),(18,'Matcha','matcha',0),(19,'Gifts','gifts',0),(20,'Equipment','equipment',0),(23,'Primary','primary',0),(24,'Footer','footer',0);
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
INSERT INTO `wp_usermeta` VALUES (1,1,'nickname','shashi'),(2,1,'first_name',''),(3,1,'last_name',''),(4,1,'description',''),(5,1,'rich_editing','true'),(6,1,'syntax_highlighting','true'),(7,1,'infinite_scrolling','true'),(8,1,'comment_shortcuts','false'),(9,1,'admin_color','modern'),(10,1,'use_ssl','0'),(11,1,'show_admin_bar_front','true'),(12,1,'locale',''),(13,1,'wp_capabilities','a:1:{s:13:\"administrator\";b:1;}'),(14,1,'wp_user_level','10'),(15,1,'dismissed_wp_pointers',''),(16,1,'show_welcome_panel','1');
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
INSERT INTO `wp_users` VALUES (1,'shashi','$wp$2y$10$ykYJJoVwErpeDTnimX8bI.6XzghL4rIkfwNZwp5ZAhdjEOHkqcI1i','shashi','admin@example.com','http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow','2026-11-15 15:52:59','',0,'shashi');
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
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_wc_admin_note_actions`
--

LOCK TABLES `wp_wc_admin_note_actions` WRITE;
/*!40000 ALTER TABLE `wp_wc_admin_note_actions` DISABLE KEYS */;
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
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_wc_admin_notes`
--

LOCK TABLES `wp_wc_admin_notes` WRITE;
/*!40000 ALTER TABLE `wp_wc_admin_notes` DISABLE KEYS */;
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
INSERT INTO `wp_wc_category_lookup` VALUES (16,16),(17,17),(18,18),(19,19),(20,20);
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
INSERT INTO `wp_wc_product_download_directories` VALUES (1,'file://C:/wamp64/www/sites/hearth-hollow-drink-shop/hearth-hollow/wp-content/uploads/woocommerce_uploads/',1),(2,'http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/wp-content/uploads/woocommerce_uploads/',1);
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
INSERT INTO `wp_wc_product_meta_lookup` VALUES (24,'HH-C01','',0,0,16.0000,16.0000,0,60,'instock',0,0.00,0,'taxable',''),(26,'HH-C02','',0,0,17.0000,17.0000,1,40,'instock',0,0.00,0,'taxable',''),(28,'HH-C03','',0,0,18.0000,18.0000,0,55,'instock',0,0.00,0,'taxable',''),(30,'HH-C04','',0,0,21.0000,21.0000,0,18,'instock',0,0.00,0,'taxable',''),(32,'HH-C05','',0,0,17.0000,17.0000,0,35,'instock',0,0.00,0,'taxable',''),(34,'HH-T01','',0,0,14.0000,14.0000,0,70,'instock',0,0.00,0,'taxable',''),(36,'HH-T02','',0,0,24.0000,24.0000,0,20,'instock',0,0.00,0,'taxable',''),(38,'HH-T03','',0,0,19.0000,19.0000,0,30,'instock',0,0.00,0,'taxable',''),(40,'HH-T04','',0,0,12.0000,12.0000,0,45,'instock',0,0.00,0,'taxable',''),(42,'HH-M01','',0,0,32.0000,32.0000,0,25,'instock',0,0.00,0,'taxable',''),(44,'HH-M02','',0,0,22.0000,22.0000,0,40,'instock',0,0.00,0,'taxable',''),(46,'HH-G01','',0,0,42.0000,42.0000,1,15,'instock',0,0.00,0,'taxable',''),(48,'HH-G02','',0,0,28.0000,28.0000,0,22,'instock',0,0.00,0,'taxable',''),(50,'HH-E01','',0,0,38.0000,38.0000,0,18,'instock',0,0.00,0,'taxable',''),(52,'HH-E02','',0,0,64.0000,64.0000,0,12,'instock',0,0.00,0,'taxable','');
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
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_woocommerce_sessions`
--

LOCK TABLES `wp_woocommerce_sessions` WRITE;
/*!40000 ALTER TABLE `wp_woocommerce_sessions` DISABLE KEYS */;
INSERT INTO `wp_woocommerce_sessions` VALUES (1,'t_74ed00b28401fbadf369293e6036d6','a:1:{s:8:\"customer\";s:742:\"a:28:{s:2:\"id\";s:1:\"0\";s:13:\"date_modified\";s:0:\"\";s:10:\"first_name\";s:0:\"\";s:9:\"last_name\";s:0:\"\";s:7:\"company\";s:0:\"\";s:5:\"phone\";s:0:\"\";s:5:\"email\";s:0:\"\";s:7:\"address\";s:0:\"\";s:9:\"address_1\";s:0:\"\";s:9:\"address_2\";s:0:\"\";s:4:\"city\";s:0:\"\";s:5:\"state\";s:2:\"CA\";s:8:\"postcode\";s:0:\"\";s:7:\"country\";s:2:\"US\";s:19:\"shipping_first_name\";s:0:\"\";s:18:\"shipping_last_name\";s:0:\"\";s:16:\"shipping_company\";s:0:\"\";s:14:\"shipping_phone\";s:0:\"\";s:16:\"shipping_address\";s:0:\"\";s:18:\"shipping_address_1\";s:0:\"\";s:18:\"shipping_address_2\";s:0:\"\";s:13:\"shipping_city\";s:0:\"\";s:14:\"shipping_state\";s:2:\"CA\";s:17:\"shipping_postcode\";s:0:\"\";s:16:\"shipping_country\";s:2:\"US\";s:13:\"is_vat_exempt\";s:0:\"\";s:19:\"calculated_shipping\";s:0:\"\";s:9:\"meta_data\";a:0:{}}\";}',1794930947),(2,'t_8fd4c7330e258084f57d43d5be5116','a:7:{s:22:\"shipping_for_package_0\";s:477:\"a:2:{s:12:\"package_hash\";s:40:\"wc_ship_e4e23db73be50ba0d95255892e437935\";s:5:\"rates\";a:1:{s:11:\"flat_rate:1\";O:16:\"WC_Shipping_Rate\":2:{s:7:\"\0*\0data\";a:9:{s:2:\"id\";s:11:\"flat_rate:1\";s:9:\"method_id\";s:9:\"flat_rate\";s:11:\"instance_id\";i:1;s:5:\"label\";s:17:\"Standard shipping\";s:4:\"cost\";s:1:\"6\";s:5:\"taxes\";a:0:{}s:10:\"tax_status\";s:4:\"none\";s:11:\"description\";s:0:\"\";s:13:\"delivery_time\";s:0:\"\";}s:12:\"\0*\0meta_data\";a:1:{s:5:\"Items\";s:32:\"Hearthside House Blend &times; 1\";}}}}\";s:25:\"previous_shipping_methods\";s:39:\"a:1:{i:0;a:1:{i:0;s:11:\"flat_rate:1\";}}\";s:23:\"chosen_shipping_methods\";s:29:\"a:1:{i:0;s:11:\"flat_rate:1\";}\";s:22:\"shipping_method_counts\";s:14:\"a:1:{i:0;i:1;}\";s:11:\"cart_totals\";s:393:\"a:15:{s:8:\"subtotal\";s:2:\"16\";s:12:\"subtotal_tax\";d:0;s:14:\"shipping_total\";s:1:\"6\";s:12:\"shipping_tax\";d:0;s:14:\"shipping_taxes\";a:0:{}s:14:\"discount_total\";d:0;s:12:\"discount_tax\";d:0;s:19:\"cart_contents_total\";s:2:\"16\";s:17:\"cart_contents_tax\";i:0;s:19:\"cart_contents_taxes\";a:0:{}s:9:\"fee_total\";s:1:\"0\";s:7:\"fee_tax\";d:0;s:9:\"fee_taxes\";a:0:{}s:5:\"total\";s:5:\"22.00\";s:9:\"total_tax\";d:0;}\";s:4:\"cart\";s:410:\"a:1:{s:32:\"1ff1de774005f8da13f42943881c655f\";a:11:{s:3:\"key\";s:32:\"1ff1de774005f8da13f42943881c655f\";s:10:\"product_id\";i:24;s:12:\"variation_id\";i:0;s:9:\"variation\";a:0:{}s:8:\"quantity\";i:1;s:9:\"data_hash\";s:32:\"b5c1d5ca8bae6d4896cf1807cdf763f0\";s:13:\"line_tax_data\";a:2:{s:8:\"subtotal\";a:0:{}s:5:\"total\";a:0:{}}s:13:\"line_subtotal\";d:16;s:17:\"line_subtotal_tax\";d:0;s:10:\"line_total\";d:16;s:8:\"line_tax\";d:0;}}\";s:10:\"wc_notices\";s:258:\"a:1:{s:7:\"success\";a:1:{i:0;a:2:{s:6:\"notice\";s:183:\"&ldquo;Hearthside House Blend&rdquo; has been added to your cart. <a href=\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/cart/\" class=\"button wc-forward\">View cart</a>\";s:4:\"data\";a:0:{}}}}\";}',1794931426),(3,'t_eec9b62d20d3e0015eb2328499d939','a:7:{s:22:\"shipping_for_package_0\";s:476:\"a:2:{s:12:\"package_hash\";s:40:\"wc_ship_8ba74b7db3139c159f831435fe4df303\";s:5:\"rates\";a:1:{s:11:\"flat_rate:1\";O:16:\"WC_Shipping_Rate\":2:{s:7:\"\0*\0data\";a:9:{s:2:\"id\";s:11:\"flat_rate:1\";s:9:\"method_id\";s:9:\"flat_rate\";s:11:\"instance_id\";i:1;s:5:\"label\";s:17:\"Standard shipping\";s:4:\"cost\";s:1:\"6\";s:5:\"taxes\";a:0:{}s:10:\"tax_status\";s:4:\"none\";s:11:\"description\";s:0:\"\";s:13:\"delivery_time\";s:0:\"\";}s:12:\"\0*\0meta_data\";a:1:{s:5:\"Items\";s:31:\"Nariño Single Origin &times; 1\";}}}}\";s:25:\"previous_shipping_methods\";s:39:\"a:1:{i:0;a:1:{i:0;s:11:\"flat_rate:1\";}}\";s:23:\"chosen_shipping_methods\";s:29:\"a:1:{i:0;s:11:\"flat_rate:1\";}\";s:22:\"shipping_method_counts\";s:14:\"a:1:{i:0;i:1;}\";s:11:\"cart_totals\";s:393:\"a:15:{s:8:\"subtotal\";s:2:\"17\";s:12:\"subtotal_tax\";d:0;s:14:\"shipping_total\";s:1:\"6\";s:12:\"shipping_tax\";d:0;s:14:\"shipping_taxes\";a:0:{}s:14:\"discount_total\";d:0;s:12:\"discount_tax\";d:0;s:19:\"cart_contents_total\";s:2:\"17\";s:17:\"cart_contents_tax\";i:0;s:19:\"cart_contents_taxes\";a:0:{}s:9:\"fee_total\";s:1:\"0\";s:7:\"fee_tax\";d:0;s:9:\"fee_taxes\";a:0:{}s:5:\"total\";s:5:\"23.00\";s:9:\"total_tax\";d:0;}\";s:4:\"cart\";s:410:\"a:1:{s:32:\"4e732ced3463d06de0ca9a15b6153677\";a:11:{s:3:\"key\";s:32:\"4e732ced3463d06de0ca9a15b6153677\";s:10:\"product_id\";i:26;s:12:\"variation_id\";i:0;s:9:\"variation\";a:0:{}s:8:\"quantity\";i:1;s:9:\"data_hash\";s:32:\"b5c1d5ca8bae6d4896cf1807cdf763f0\";s:13:\"line_tax_data\";a:2:{s:8:\"subtotal\";a:0:{}s:5:\"total\";a:0:{}}s:13:\"line_subtotal\";d:17;s:17:\"line_subtotal_tax\";d:0;s:10:\"line_total\";d:17;s:8:\"line_tax\";d:0;}}\";s:10:\"wc_notices\";s:257:\"a:1:{s:7:\"success\";a:1:{i:0;a:2:{s:6:\"notice\";s:182:\"&ldquo;Nariño Single Origin&rdquo; has been added to your cart. <a href=\"http://localhost/sites/hearth-hollow-drink-shop/hearth-hollow/cart/\" class=\"button wc-forward\">View cart</a>\";s:4:\"data\";a:0:{}}}}\";}',1794931480),(4,'t_704c17ff859a93ec2e3c5c26f318b4','a:1:{s:8:\"customer\";s:742:\"a:28:{s:2:\"id\";s:1:\"0\";s:13:\"date_modified\";s:0:\"\";s:10:\"first_name\";s:0:\"\";s:9:\"last_name\";s:0:\"\";s:7:\"company\";s:0:\"\";s:5:\"phone\";s:0:\"\";s:5:\"email\";s:0:\"\";s:7:\"address\";s:0:\"\";s:9:\"address_1\";s:0:\"\";s:9:\"address_2\";s:0:\"\";s:4:\"city\";s:0:\"\";s:5:\"state\";s:2:\"CA\";s:8:\"postcode\";s:0:\"\";s:7:\"country\";s:2:\"US\";s:19:\"shipping_first_name\";s:0:\"\";s:18:\"shipping_last_name\";s:0:\"\";s:16:\"shipping_company\";s:0:\"\";s:14:\"shipping_phone\";s:0:\"\";s:16:\"shipping_address\";s:0:\"\";s:18:\"shipping_address_1\";s:0:\"\";s:18:\"shipping_address_2\";s:0:\"\";s:13:\"shipping_city\";s:0:\"\";s:14:\"shipping_state\";s:2:\"CA\";s:17:\"shipping_postcode\";s:0:\"\";s:16:\"shipping_country\";s:2:\"US\";s:13:\"is_vat_exempt\";s:0:\"\";s:19:\"calculated_shipping\";s:0:\"\";s:9:\"meta_data\";a:0:{}}\";}',1794931685);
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

-- Dump completed on 2026-11-19 22:47:11
