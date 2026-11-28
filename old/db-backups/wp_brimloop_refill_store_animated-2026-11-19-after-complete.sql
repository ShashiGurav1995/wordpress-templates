-- MySQL dump 10.13  Distrib 8.4.7, for Win64 (x86_64)
--
-- Host: localhost    Database: wp_brimloop_refill_store_animated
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
) ENGINE=MyISAM AUTO_INCREMENT=52 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_actionscheduler_actions`
--

LOCK TABLES `wp_actionscheduler_actions` WRITE;
/*!40000 ALTER TABLE `wp_actionscheduler_actions` DISABLE KEYS */;
INSERT INTO `wp_actionscheduler_actions` VALUES (6,'action_scheduler_run_recurring_actions_schedule_hook','complete','2026-11-16 03:00:00','2026-11-16 03:00:00',20,'[]','O:32:\"ActionScheduler_IntervalSchedule\":5:{s:22:\"\0*\0scheduled_timestamp\";i:1794798000;s:18:\"\0*\0first_timestamp\";i:1794798000;s:13:\"\0*\0recurrence\";i:86400;s:49:\"\0ActionScheduler_IntervalSchedule\0start_timestamp\";i:1794798000;s:53:\"\0ActionScheduler_IntervalSchedule\0interval_in_seconds\";i:86400;}',1,1,'2026-11-19 16:41:02','2026-11-19 16:41:02',27,NULL),(7,'woocommerce_run_update_callback','complete','2026-11-15 08:08:25','2026-11-15 08:08:25',10,'{\"update_callback\":[\"Automattic\\\\WooCommerce\\\\Internal\\\\VariationGallery\\\\Migration\",\"run\"]}','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794730105;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794730105;}',2,1,'2026-11-15 08:08:27','2026-11-15 08:08:27',1,NULL),(8,'action_scheduler/migration_hook','complete','2026-11-15 08:09:26','2026-11-15 08:09:26',10,'[]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794730166;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794730166;}',3,1,'2026-11-15 08:33:55','2026-11-15 08:33:55',3,NULL),(9,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 08:08:29','2026-11-15 08:08:29',10,'[11,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794730109;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794730109;}',2,1,'2026-11-15 08:33:54','2026-11-15 08:33:54',3,NULL),(10,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 08:08:29','2026-11-15 08:08:29',10,'[12,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794730109;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794730109;}',2,1,'2026-11-15 08:33:54','2026-11-15 08:33:54',3,NULL),(11,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 08:08:30','2026-11-15 08:08:30',10,'[13,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794730110;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794730110;}',2,1,'2026-11-15 08:33:54','2026-11-15 08:33:54',3,NULL),(12,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 08:08:30','2026-11-15 08:08:30',10,'[14,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794730110;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794730110;}',2,1,'2026-11-15 08:33:54','2026-11-15 08:33:54',3,NULL),(13,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 08:08:30','2026-11-15 08:08:30',10,'[15,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794730110;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794730110;}',2,1,'2026-11-15 08:33:54','2026-11-15 08:33:54',3,NULL),(14,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 08:08:30','2026-11-15 08:08:30',10,'[16,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794730110;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794730110;}',2,1,'2026-11-15 08:33:54','2026-11-15 08:33:54',3,NULL),(15,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 08:08:30','2026-11-15 08:08:30',10,'[17,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794730110;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794730110;}',2,1,'2026-11-15 08:33:54','2026-11-15 08:33:54',3,NULL),(16,'wc-admin_process_pending_orders_batch','complete','2026-11-15 08:08:29','2026-11-15 08:08:29',10,'[]','O:32:\"ActionScheduler_IntervalSchedule\":5:{s:22:\"\0*\0scheduled_timestamp\";i:1794730109;s:18:\"\0*\0first_timestamp\";i:1794730109;s:13:\"\0*\0recurrence\";i:43200;s:49:\"\0ActionScheduler_IntervalSchedule\0start_timestamp\";i:1794730109;s:53:\"\0ActionScheduler_IntervalSchedule\0interval_in_seconds\";i:43200;}',4,1,'2026-11-15 08:33:54','2026-11-15 08:33:54',3,NULL),(17,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 08:08:31','2026-11-15 08:08:31',10,'[18,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794730111;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794730111;}',2,1,'2026-11-15 08:33:54','2026-11-15 08:33:54',3,NULL),(18,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 08:08:31','2026-11-15 08:08:31',10,'[19,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794730111;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794730111;}',2,1,'2026-11-15 08:33:54','2026-11-15 08:33:54',3,NULL),(19,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 08:08:31','2026-11-15 08:08:31',10,'[20,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794730111;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794730111;}',2,1,'2026-11-15 08:33:54','2026-11-15 08:33:54',3,NULL),(20,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 08:08:31','2026-11-15 08:08:31',10,'[21,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794730111;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794730111;}',2,1,'2026-11-15 08:33:54','2026-11-15 08:33:54',3,NULL),(21,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 08:08:31','2026-11-15 08:08:31',10,'[22,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794730111;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794730111;}',2,1,'2026-11-15 08:33:55','2026-11-15 08:33:55',3,NULL),(22,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 08:08:32','2026-11-15 08:08:32',10,'[23,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794730112;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794730112;}',2,1,'2026-11-15 08:33:55','2026-11-15 08:33:55',3,NULL),(23,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 08:08:32','2026-11-15 08:08:32',10,'[24,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794730112;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794730112;}',2,1,'2026-11-15 08:33:55','2026-11-15 08:33:55',3,NULL),(24,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 08:08:32','2026-11-15 08:08:32',10,'[25,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794730112;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794730112;}',2,1,'2026-11-15 08:33:55','2026-11-15 08:33:55',3,NULL),(25,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 08:08:32','2026-11-15 08:08:32',10,'[26,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794730112;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794730112;}',2,1,'2026-11-15 08:33:55','2026-11-15 08:33:55',3,NULL),(26,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 08:08:32','2026-11-15 08:08:32',10,'[27,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794730112;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794730112;}',2,1,'2026-11-15 08:33:55','2026-11-15 08:33:55',3,NULL),(27,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 08:08:33','2026-11-15 08:08:33',10,'[28,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794730113;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794730113;}',2,1,'2026-11-15 08:33:55','2026-11-15 08:33:55',3,NULL),(28,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 08:08:33','2026-11-15 08:08:33',10,'[29,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794730113;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794730113;}',2,1,'2026-11-15 08:33:55','2026-11-15 08:33:55',3,NULL),(29,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 08:08:33','2026-11-15 08:08:33',10,'[30,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794730113;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794730113;}',2,1,'2026-11-15 08:33:55','2026-11-15 08:33:55',3,NULL),(30,'woocommerce_run_product_attribute_lookup_update_callback','complete','2026-11-15 08:08:33','2026-11-15 08:08:33',10,'[31,1]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794730113;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794730113;}',2,1,'2026-11-15 08:33:55','2026-11-15 08:33:55',3,NULL),(31,'wc-admin_process_pending_orders_batch','complete','2026-11-15 20:33:54','2026-11-15 20:33:54',10,'[]','O:32:\"ActionScheduler_IntervalSchedule\":5:{s:22:\"\0*\0scheduled_timestamp\";i:1794774834;s:18:\"\0*\0first_timestamp\";i:1794730109;s:13:\"\0*\0recurrence\";i:43200;s:49:\"\0ActionScheduler_IntervalSchedule\0start_timestamp\";i:1794774834;s:53:\"\0ActionScheduler_IntervalSchedule\0interval_in_seconds\";i:43200;}',4,1,'2026-11-19 16:41:02','2026-11-19 16:41:02',27,NULL),(32,'action_scheduler/migration_hook','failed','2026-11-15 08:34:56','2026-11-15 08:34:56',10,'[]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1794731696;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1794731696;}',3,1,'2026-11-15 08:35:38','2026-11-15 08:35:38',7,NULL),(33,'wc-admin_process_pending_orders_batch','pending','2026-11-20 04:41:02','2026-11-20 04:41:02',10,'[]','O:32:\"ActionScheduler_IntervalSchedule\":5:{s:22:\"\0*\0scheduled_timestamp\";i:1795149662;s:18:\"\0*\0first_timestamp\";i:1794730109;s:13:\"\0*\0recurrence\";i:43200;s:49:\"\0ActionScheduler_IntervalSchedule\0start_timestamp\";i:1795149662;s:53:\"\0ActionScheduler_IntervalSchedule\0interval_in_seconds\";i:43200;}',4,0,'0000-00-00 00:00:00','0000-00-00 00:00:00',0,NULL),(34,'woocommerce_scheduled_sales','pending','2026-11-20 00:00:00','2026-11-20 00:00:00',10,'[]','O:32:\"ActionScheduler_IntervalSchedule\":5:{s:22:\"\0*\0scheduled_timestamp\";i:1795132800;s:18:\"\0*\0first_timestamp\";i:1795132800;s:13:\"\0*\0recurrence\";i:86400;s:49:\"\0ActionScheduler_IntervalSchedule\0start_timestamp\";i:1795132800;s:53:\"\0ActionScheduler_IntervalSchedule\0interval_in_seconds\";i:86400;}',5,0,'0000-00-00 00:00:00','0000-00-00 00:00:00',0,NULL),(35,'woocommerce_cancel_unpaid_orders','pending','2026-11-19 17:41:02','2026-11-19 17:41:02',10,'[]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1795110062;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1795110062;}',5,0,'0000-00-00 00:00:00','0000-00-00 00:00:00',0,NULL),(36,'woocommerce_cleanup_personal_data','complete','2026-11-19 16:41:12','2026-11-19 16:41:12',10,'[]','O:32:\"ActionScheduler_IntervalSchedule\":5:{s:22:\"\0*\0scheduled_timestamp\";i:1795106472;s:18:\"\0*\0first_timestamp\";i:1795106472;s:13:\"\0*\0recurrence\";i:86400;s:49:\"\0ActionScheduler_IntervalSchedule\0start_timestamp\";i:1795106472;s:53:\"\0ActionScheduler_IntervalSchedule\0interval_in_seconds\";i:86400;}',5,1,'2026-11-19 16:46:41','2026-11-19 16:46:41',29,NULL),(37,'woocommerce_cleanup_logs','pending','2026-11-20 03:00:00','2026-11-20 03:00:00',10,'[]','O:32:\"ActionScheduler_IntervalSchedule\":5:{s:22:\"\0*\0scheduled_timestamp\";i:1795143600;s:18:\"\0*\0first_timestamp\";i:1795143600;s:13:\"\0*\0recurrence\";i:86400;s:49:\"\0ActionScheduler_IntervalSchedule\0start_timestamp\";i:1795143600;s:53:\"\0ActionScheduler_IntervalSchedule\0interval_in_seconds\";i:86400;}',5,0,'0000-00-00 00:00:00','0000-00-00 00:00:00',0,NULL),(38,'woocommerce_cleanup_sessions','pending','2026-11-20 06:00:00','2026-11-20 06:00:00',10,'[]','O:32:\"ActionScheduler_IntervalSchedule\":5:{s:22:\"\0*\0scheduled_timestamp\";i:1795154400;s:18:\"\0*\0first_timestamp\";i:1795154400;s:13:\"\0*\0recurrence\";i:43200;s:49:\"\0ActionScheduler_IntervalSchedule\0start_timestamp\";i:1795154400;s:53:\"\0ActionScheduler_IntervalSchedule\0interval_in_seconds\";i:43200;}',5,0,'0000-00-00 00:00:00','0000-00-00 00:00:00',0,NULL),(39,'woocommerce_geoip_updater','pending','2026-11-20 06:00:00','2026-11-20 06:00:00',10,'[]','O:32:\"ActionScheduler_IntervalSchedule\":5:{s:22:\"\0*\0scheduled_timestamp\";i:1795154400;s:18:\"\0*\0first_timestamp\";i:1795154400;s:13:\"\0*\0recurrence\";i:1296000;s:49:\"\0ActionScheduler_IntervalSchedule\0start_timestamp\";i:1795154400;s:53:\"\0ActionScheduler_IntervalSchedule\0interval_in_seconds\";i:1296000;}',5,0,'0000-00-00 00:00:00','0000-00-00 00:00:00',0,NULL),(40,'woocommerce_cleanup_rate_limits_wrapper','pending','2026-11-20 03:00:00','2026-11-20 03:00:00',10,'[]','O:32:\"ActionScheduler_IntervalSchedule\":5:{s:22:\"\0*\0scheduled_timestamp\";i:1795143600;s:18:\"\0*\0first_timestamp\";i:1795143600;s:13:\"\0*\0recurrence\";i:86400;s:49:\"\0ActionScheduler_IntervalSchedule\0start_timestamp\";i:1795143600;s:53:\"\0ActionScheduler_IntervalSchedule\0interval_in_seconds\";i:86400;}',5,0,'0000-00-00 00:00:00','0000-00-00 00:00:00',0,NULL),(41,'wc_admin_daily_wrapper','pending','2026-11-20 03:00:00','2026-11-20 03:00:00',10,'[]','O:32:\"ActionScheduler_IntervalSchedule\":5:{s:22:\"\0*\0scheduled_timestamp\";i:1795143600;s:18:\"\0*\0first_timestamp\";i:1795143600;s:13:\"\0*\0recurrence\";i:86400;s:49:\"\0ActionScheduler_IntervalSchedule\0start_timestamp\";i:1795143600;s:53:\"\0ActionScheduler_IntervalSchedule\0interval_in_seconds\";i:86400;}',5,0,'0000-00-00 00:00:00','0000-00-00 00:00:00',0,NULL),(42,'generate_category_lookup_table_wrapper','complete','2026-11-19 16:41:12','2026-11-19 16:41:12',10,'[]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1795106472;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1795106472;}',5,1,'2026-11-19 16:47:10','2026-11-19 16:47:10',30,NULL),(43,'woocommerce_refresh_order_count_cache','pending','2026-11-20 04:41:02','2026-11-20 04:41:02',10,'[\"shop_order\"]','O:32:\"ActionScheduler_IntervalSchedule\":5:{s:22:\"\0*\0scheduled_timestamp\";i:1795149662;s:18:\"\0*\0first_timestamp\";i:1795149662;s:13:\"\0*\0recurrence\";i:43200;s:49:\"\0ActionScheduler_IntervalSchedule\0start_timestamp\";i:1795149662;s:53:\"\0ActionScheduler_IntervalSchedule\0interval_in_seconds\";i:43200;}',6,0,'0000-00-00 00:00:00','0000-00-00 00:00:00',0,NULL),(44,'woocommerce_refresh_product_count_cache','pending','2026-11-20 04:41:02','2026-11-20 04:41:02',10,'[\"product\"]','O:32:\"ActionScheduler_IntervalSchedule\":5:{s:22:\"\0*\0scheduled_timestamp\";i:1795149662;s:18:\"\0*\0first_timestamp\";i:1795149662;s:13:\"\0*\0recurrence\";i:43200;s:49:\"\0ActionScheduler_IntervalSchedule\0start_timestamp\";i:1795149662;s:53:\"\0ActionScheduler_IntervalSchedule\0interval_in_seconds\";i:43200;}',6,0,'0000-00-00 00:00:00','0000-00-00 00:00:00',0,NULL),(45,'action_scheduler_run_actions_cleanup_hook','pending','2026-11-20 03:00:00','2026-11-20 03:00:00',0,'[]','O:32:\"ActionScheduler_IntervalSchedule\":5:{s:22:\"\0*\0scheduled_timestamp\";i:1795143600;s:18:\"\0*\0first_timestamp\";i:1795143600;s:13:\"\0*\0recurrence\";i:86400;s:49:\"\0ActionScheduler_IntervalSchedule\0start_timestamp\";i:1795143600;s:53:\"\0ActionScheduler_IntervalSchedule\0interval_in_seconds\";i:86400;}',1,0,'0000-00-00 00:00:00','0000-00-00 00:00:00',0,NULL),(46,'action_scheduler_run_recurring_actions_schedule_hook','pending','2026-11-20 16:41:02','2026-11-20 16:41:02',20,'[]','O:32:\"ActionScheduler_IntervalSchedule\":5:{s:22:\"\0*\0scheduled_timestamp\";i:1795192862;s:18:\"\0*\0first_timestamp\";i:1794798000;s:13:\"\0*\0recurrence\";i:86400;s:49:\"\0ActionScheduler_IntervalSchedule\0start_timestamp\";i:1795192862;s:53:\"\0ActionScheduler_IntervalSchedule\0interval_in_seconds\";i:86400;}',1,0,'0000-00-00 00:00:00','0000-00-00 00:00:00',0,NULL),(47,'woocommerce_cleanup_personal_data','pending','2026-11-20 16:46:41','2026-11-20 16:46:41',10,'[]','O:32:\"ActionScheduler_IntervalSchedule\":5:{s:22:\"\0*\0scheduled_timestamp\";i:1795193201;s:18:\"\0*\0first_timestamp\";i:1795106472;s:13:\"\0*\0recurrence\";i:86400;s:49:\"\0ActionScheduler_IntervalSchedule\0start_timestamp\";i:1795193201;s:53:\"\0ActionScheduler_IntervalSchedule\0interval_in_seconds\";i:86400;}',5,0,'0000-00-00 00:00:00','0000-00-00 00:00:00',0,NULL),(48,'woocommerce_delete_legacy_report_transients','complete','2026-11-19 16:52:11','2026-11-19 16:52:11',10,'[69,false]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1795107131;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1795107131;}',5,1,'2026-11-19 16:52:40','2026-11-19 16:52:40',41,NULL),(49,'wc_schedule_pending_batch_processes','complete','2026-11-19 16:51:54','2026-11-19 16:51:54',10,'[]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1795107114;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1795107114;}',7,1,'2026-11-19 16:52:03','2026-11-19 16:52:03',37,NULL),(50,'wc_run_batch_process','complete','2026-11-19 16:52:03','2026-11-19 16:52:03',10,'[\"Automattic\\\\WooCommerce\\\\Internal\\\\Logging\\\\OrderLogsDeletionProcessor\"]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1795107123;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1795107123;}',8,1,'2026-11-19 16:52:03','2026-11-19 16:52:03',38,NULL),(51,'woocommerce_delete_legacy_report_transients','pending','2026-11-19 16:55:28','2026-11-19 16:55:28',10,'[69,false]','O:30:\"ActionScheduler_SimpleSchedule\":2:{s:22:\"\0*\0scheduled_timestamp\";i:1795107328;s:41:\"\0ActionScheduler_SimpleSchedule\0timestamp\";i:1795107328;}',5,0,'0000-00-00 00:00:00','0000-00-00 00:00:00',0,NULL);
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
) ENGINE=MyISAM AUTO_INCREMENT=44 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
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
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_actionscheduler_groups`
--

LOCK TABLES `wp_actionscheduler_groups` WRITE;
/*!40000 ALTER TABLE `wp_actionscheduler_groups` DISABLE KEYS */;
INSERT INTO `wp_actionscheduler_groups` VALUES (1,'ActionScheduler'),(2,'woocommerce-db-updates'),(3,'action-scheduler-migration'),(4,'wc-admin-data'),(5,'woocommerce'),(6,'count'),(7,'wc_batch_processes'),(8,'');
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
) ENGINE=MyISAM AUTO_INCREMENT=111 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_actionscheduler_logs`
--

LOCK TABLES `wp_actionscheduler_logs` WRITE;
/*!40000 ALTER TABLE `wp_actionscheduler_logs` DISABLE KEYS */;
INSERT INTO `wp_actionscheduler_logs` VALUES (1,6,'action created','2026-11-15 08:07:34','2026-11-15 08:07:34'),(2,7,'action created','2026-11-15 08:08:25','2026-11-15 08:08:25'),(3,8,'action created','2026-11-15 08:08:26','2026-11-15 08:08:26'),(4,7,'action started via WP Cron','2026-11-15 08:08:27','2026-11-15 08:08:27'),(5,7,'action complete via WP Cron','2026-11-15 08:08:27','2026-11-15 08:08:27'),(6,9,'action created','2026-11-15 08:08:28','2026-11-15 08:08:28'),(7,10,'action created','2026-11-15 08:08:28','2026-11-15 08:08:28'),(8,11,'action created','2026-11-15 08:08:29','2026-11-15 08:08:29'),(9,12,'action created','2026-11-15 08:08:29','2026-11-15 08:08:29'),(10,13,'action created','2026-11-15 08:08:29','2026-11-15 08:08:29'),(11,14,'action created','2026-11-15 08:08:29','2026-11-15 08:08:29'),(12,15,'action created','2026-11-15 08:08:29','2026-11-15 08:08:29'),(13,16,'action created','2026-11-15 08:08:29','2026-11-15 08:08:29'),(14,17,'action created','2026-11-15 08:08:30','2026-11-15 08:08:30'),(15,18,'action created','2026-11-15 08:08:30','2026-11-15 08:08:30'),(16,19,'action created','2026-11-15 08:08:30','2026-11-15 08:08:30'),(17,20,'action created','2026-11-15 08:08:30','2026-11-15 08:08:30'),(18,21,'action created','2026-11-15 08:08:30','2026-11-15 08:08:30'),(19,22,'action created','2026-11-15 08:08:31','2026-11-15 08:08:31'),(20,23,'action created','2026-11-15 08:08:31','2026-11-15 08:08:31'),(21,24,'action created','2026-11-15 08:08:31','2026-11-15 08:08:31'),(22,25,'action created','2026-11-15 08:08:31','2026-11-15 08:08:31'),(23,26,'action created','2026-11-15 08:08:31','2026-11-15 08:08:31'),(24,27,'action created','2026-11-15 08:08:32','2026-11-15 08:08:32'),(25,28,'action created','2026-11-15 08:08:32','2026-11-15 08:08:32'),(26,29,'action created','2026-11-15 08:08:32','2026-11-15 08:08:32'),(27,30,'action created','2026-11-15 08:08:32','2026-11-15 08:08:32'),(28,9,'action started via WP Cron','2026-11-15 08:33:54','2026-11-15 08:33:54'),(29,9,'action complete via WP Cron','2026-11-15 08:33:54','2026-11-15 08:33:54'),(30,10,'action started via WP Cron','2026-11-15 08:33:54','2026-11-15 08:33:54'),(31,10,'action complete via WP Cron','2026-11-15 08:33:54','2026-11-15 08:33:54'),(32,16,'action started via WP Cron','2026-11-15 08:33:54','2026-11-15 08:33:54'),(33,16,'action complete via WP Cron','2026-11-15 08:33:54','2026-11-15 08:33:54'),(34,31,'action created','2026-11-15 08:33:54','2026-11-15 08:33:54'),(35,11,'action started via WP Cron','2026-11-15 08:33:54','2026-11-15 08:33:54'),(36,11,'action complete via WP Cron','2026-11-15 08:33:54','2026-11-15 08:33:54'),(37,12,'action started via WP Cron','2026-11-15 08:33:54','2026-11-15 08:33:54'),(38,12,'action complete via WP Cron','2026-11-15 08:33:54','2026-11-15 08:33:54'),(39,13,'action started via WP Cron','2026-11-15 08:33:54','2026-11-15 08:33:54'),(40,13,'action complete via WP Cron','2026-11-15 08:33:54','2026-11-15 08:33:54'),(41,14,'action started via WP Cron','2026-11-15 08:33:54','2026-11-15 08:33:54'),(42,14,'action complete via WP Cron','2026-11-15 08:33:54','2026-11-15 08:33:54'),(43,15,'action started via WP Cron','2026-11-15 08:33:54','2026-11-15 08:33:54'),(44,15,'action complete via WP Cron','2026-11-15 08:33:54','2026-11-15 08:33:54'),(45,17,'action started via WP Cron','2026-11-15 08:33:54','2026-11-15 08:33:54'),(46,17,'action complete via WP Cron','2026-11-15 08:33:54','2026-11-15 08:33:54'),(47,18,'action started via WP Cron','2026-11-15 08:33:54','2026-11-15 08:33:54'),(48,18,'action complete via WP Cron','2026-11-15 08:33:54','2026-11-15 08:33:54'),(49,19,'action started via WP Cron','2026-11-15 08:33:54','2026-11-15 08:33:54'),(50,19,'action complete via WP Cron','2026-11-15 08:33:54','2026-11-15 08:33:54'),(51,20,'action started via WP Cron','2026-11-15 08:33:54','2026-11-15 08:33:54'),(52,20,'action complete via WP Cron','2026-11-15 08:33:54','2026-11-15 08:33:54'),(53,21,'action started via WP Cron','2026-11-15 08:33:54','2026-11-15 08:33:54'),(54,21,'action complete via WP Cron','2026-11-15 08:33:55','2026-11-15 08:33:55'),(55,22,'action started via WP Cron','2026-11-15 08:33:55','2026-11-15 08:33:55'),(56,22,'action complete via WP Cron','2026-11-15 08:33:55','2026-11-15 08:33:55'),(57,23,'action started via WP Cron','2026-11-15 08:33:55','2026-11-15 08:33:55'),(58,23,'action complete via WP Cron','2026-11-15 08:33:55','2026-11-15 08:33:55'),(59,24,'action started via WP Cron','2026-11-15 08:33:55','2026-11-15 08:33:55'),(60,24,'action complete via WP Cron','2026-11-15 08:33:55','2026-11-15 08:33:55'),(61,25,'action started via WP Cron','2026-11-15 08:33:55','2026-11-15 08:33:55'),(62,25,'action complete via WP Cron','2026-11-15 08:33:55','2026-11-15 08:33:55'),(63,26,'action started via WP Cron','2026-11-15 08:33:55','2026-11-15 08:33:55'),(64,26,'action complete via WP Cron','2026-11-15 08:33:55','2026-11-15 08:33:55'),(65,27,'action started via WP Cron','2026-11-15 08:33:55','2026-11-15 08:33:55'),(66,27,'action complete via WP Cron','2026-11-15 08:33:55','2026-11-15 08:33:55'),(67,28,'action started via WP Cron','2026-11-15 08:33:55','2026-11-15 08:33:55'),(68,28,'action complete via WP Cron','2026-11-15 08:33:55','2026-11-15 08:33:55'),(69,29,'action started via WP Cron','2026-11-15 08:33:55','2026-11-15 08:33:55'),(70,29,'action complete via WP Cron','2026-11-15 08:33:55','2026-11-15 08:33:55'),(71,30,'action started via WP Cron','2026-11-15 08:33:55','2026-11-15 08:33:55'),(72,30,'action complete via WP Cron','2026-11-15 08:33:55','2026-11-15 08:33:55'),(73,8,'action started via WP Cron','2026-11-15 08:33:55','2026-11-15 08:33:55'),(74,8,'action complete via WP Cron','2026-11-15 08:33:55','2026-11-15 08:33:55'),(75,32,'action created','2026-11-15 08:33:56','2026-11-15 08:33:56'),(76,32,'action started via WP Cron','2026-11-15 08:35:38','2026-11-15 08:35:38'),(77,32,'action failed via WP Cron: Scheduled action for action_scheduler/migration_hook will not be executed as no callbacks are registered.','2026-11-15 08:35:38','2026-11-15 08:35:38'),(78,31,'action started via WP Cron','2026-11-19 16:41:01','2026-11-19 16:41:01'),(79,31,'action complete via WP Cron','2026-11-19 16:41:02','2026-11-19 16:41:02'),(80,33,'action created','2026-11-19 16:41:02','2026-11-19 16:41:02'),(81,6,'action started via WP Cron','2026-11-19 16:41:02','2026-11-19 16:41:02'),(82,34,'action created','2026-11-19 16:41:02','2026-11-19 16:41:02'),(83,35,'action created','2026-11-19 16:41:02','2026-11-19 16:41:02'),(84,36,'action created','2026-11-19 16:41:02','2026-11-19 16:41:02'),(85,37,'action created','2026-11-19 16:41:02','2026-11-19 16:41:02'),(86,38,'action created','2026-11-19 16:41:02','2026-11-19 16:41:02'),(87,39,'action created','2026-11-19 16:41:02','2026-11-19 16:41:02'),(88,40,'action created','2026-11-19 16:41:02','2026-11-19 16:41:02'),(89,41,'action created','2026-11-19 16:41:02','2026-11-19 16:41:02'),(90,42,'action created','2026-11-19 16:41:02','2026-11-19 16:41:02'),(91,43,'action created','2026-11-19 16:41:02','2026-11-19 16:41:02'),(92,44,'action created','2026-11-19 16:41:02','2026-11-19 16:41:02'),(93,45,'action created','2026-11-19 16:41:02','2026-11-19 16:41:02'),(94,6,'action complete via WP Cron','2026-11-19 16:41:02','2026-11-19 16:41:02'),(95,46,'action created','2026-11-19 16:41:02','2026-11-19 16:41:02'),(96,36,'action started via WP Cron','2026-11-19 16:46:40','2026-11-19 16:46:40'),(97,36,'action complete via WP Cron','2026-11-19 16:46:41','2026-11-19 16:46:41'),(98,47,'action created','2026-11-19 16:46:41','2026-11-19 16:46:41'),(99,42,'action started via Async Request','2026-11-19 16:47:09','2026-11-19 16:47:09'),(100,42,'action complete via Async Request','2026-11-19 16:47:10','2026-11-19 16:47:10'),(101,48,'action created','2026-11-19 16:51:11','2026-11-19 16:51:11'),(102,49,'action created','2026-11-19 16:51:54','2026-11-19 16:51:54'),(103,49,'action started via WP Cron','2026-11-19 16:52:03','2026-11-19 16:52:03'),(104,50,'action created','2026-11-19 16:52:03','2026-11-19 16:52:03'),(105,49,'action complete via WP Cron','2026-11-19 16:52:03','2026-11-19 16:52:03'),(106,50,'action started via WP Cron','2026-11-19 16:52:03','2026-11-19 16:52:03'),(107,50,'action complete via WP Cron','2026-11-19 16:52:03','2026-11-19 16:52:03'),(108,48,'action started via Async Request','2026-11-19 16:52:40','2026-11-19 16:52:40'),(109,48,'action complete via Async Request','2026-11-19 16:52:40','2026-11-19 16:52:40'),(110,51,'action created','2026-11-19 16:54:28','2026-11-19 16:54:28');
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
) ENGINE=MyISAM AUTO_INCREMENT=126 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_commentmeta`
--

LOCK TABLES `wp_commentmeta` WRITE;
/*!40000 ALTER TABLE `wp_commentmeta` DISABLE KEYS */;
INSERT INTO `wp_commentmeta` VALUES (1,2,'rating','5'),(2,2,'verified','0'),(3,2,'_bl_sample','1'),(4,3,'rating','5'),(5,3,'verified','0'),(6,3,'_bl_sample','1'),(7,4,'rating','4'),(8,4,'verified','0'),(9,4,'_bl_sample','1'),(10,5,'rating','5'),(11,5,'verified','0'),(12,5,'_bl_sample','1'),(13,6,'rating','4'),(14,6,'verified','0'),(15,6,'_bl_sample','1'),(16,7,'rating','5'),(17,7,'verified','0'),(18,7,'_bl_sample','1'),(19,8,'rating','3'),(20,8,'verified','0'),(21,8,'_bl_sample','1'),(22,9,'rating','5'),(23,9,'verified','0'),(24,9,'_bl_sample','1'),(25,10,'rating','5'),(26,10,'verified','0'),(27,10,'_bl_sample','1'),(28,11,'rating','5'),(29,11,'verified','0'),(30,11,'_bl_sample','1'),(31,12,'rating','4'),(32,12,'verified','0'),(33,12,'_bl_sample','1'),(34,13,'rating','5'),(35,13,'verified','0'),(36,13,'_bl_sample','1'),(37,14,'rating','4'),(38,14,'verified','0'),(39,14,'_bl_sample','1'),(40,15,'rating','5'),(41,15,'verified','0'),(42,15,'_bl_sample','1'),(43,16,'rating','3'),(44,16,'verified','0'),(45,16,'_bl_sample','1'),(46,17,'rating','5'),(47,17,'verified','0'),(48,17,'_bl_sample','1'),(49,18,'rating','5'),(50,18,'verified','0'),(51,18,'_bl_sample','1'),(52,19,'rating','5'),(53,19,'verified','0'),(54,19,'_bl_sample','1'),(55,20,'rating','4'),(56,20,'verified','0'),(57,20,'_bl_sample','1'),(58,21,'rating','5'),(59,21,'verified','0'),(60,21,'_bl_sample','1'),(61,22,'rating','4'),(62,22,'verified','0'),(63,22,'_bl_sample','1'),(64,23,'rating','5'),(65,23,'verified','0'),(66,23,'_bl_sample','1'),(67,24,'rating','3'),(68,24,'verified','0'),(69,24,'_bl_sample','1'),(70,25,'rating','5'),(71,25,'verified','0'),(72,25,'_bl_sample','1'),(73,26,'rating','5'),(74,26,'verified','0'),(75,26,'_bl_sample','1'),(76,27,'rating','5'),(77,27,'verified','0'),(78,27,'_bl_sample','1'),(79,28,'rating','4'),(80,28,'verified','0'),(81,28,'_bl_sample','1'),(82,29,'rating','5'),(83,29,'verified','0'),(84,29,'_bl_sample','1'),(85,30,'rating','4'),(86,30,'verified','0'),(87,30,'_bl_sample','1'),(88,31,'rating','5'),(89,31,'verified','0'),(90,31,'_bl_sample','1'),(91,32,'rating','3'),(92,32,'verified','0'),(93,32,'_bl_sample','1'),(94,33,'rating','5'),(95,33,'verified','0'),(96,33,'_bl_sample','1'),(97,34,'rating','5'),(98,34,'verified','0'),(99,34,'_bl_sample','1'),(100,35,'rating','5'),(101,35,'verified','0'),(102,35,'_bl_sample','1'),(103,36,'rating','4'),(104,36,'verified','0'),(105,36,'_bl_sample','1'),(106,37,'rating','5'),(107,37,'verified','0'),(108,37,'_bl_sample','1'),(109,38,'rating','4'),(110,38,'verified','0'),(111,38,'_bl_sample','1'),(112,39,'rating','5'),(113,39,'verified','0'),(114,39,'_bl_sample','1'),(115,40,'rating','3'),(116,40,'verified','0'),(117,40,'_bl_sample','1'),(118,41,'rating','5'),(119,41,'verified','0'),(120,41,'_bl_sample','1');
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
) ENGINE=MyISAM AUTO_INCREMENT=47 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_comments`
--

LOCK TABLES `wp_comments` WRITE;
/*!40000 ALTER TABLE `wp_comments` DISABLE KEYS */;
INSERT INTO `wp_comments` VALUES (1,1,'A WordPress Commenter','wapuu@wordpress.example','https://wordpress.org/','','2026-11-15 07:57:24','2026-11-15 07:57:24','Hi, this is a comment.\nTo get started with moderating, editing, and deleting comments, please visit the Comments screen in the dashboard.\nCommenter avatars come from <a href=\"https://gravatar.com/\">Gravatar</a>.',0,'post-trashed','','comment',0,0),(2,11,'Maya R.','sample-review@example.com','','','2026-11-12 08:08:32','2026-11-12 08:08:32','Finally, cleaning products I do not feel the need to hide under the sink. The bottle looks lovely on the counter.',0,'1','','review',0,0),(3,11,'Daniel P.','sample-review@example.com','','','2026-11-09 08:08:32','2026-11-09 08:08:32','The tablets dissolved in about ten minutes and the spray works as well as the big-brand one I used before.',0,'1','','review',0,0),(4,12,'Sofia L.','sample-review@example.com','','','2026-11-06 08:08:32','2026-11-06 08:08:32','Gentle scent, cleans well. I knocked a star off because the trigger was a little stiff for the first week.',0,'1','','review',0,0),(5,12,'Grace O.','sample-review@example.com','','','2026-11-03 08:08:32','2026-11-03 08:08:32','I have cut a whole recycling bag of plastic a month. The return mailer for pouches is such a simple idea.',0,'1','','review',0,0),(6,12,'Ben T.','sample-review@example.com','','','2026-10-31 08:08:33','2026-10-31 08:08:33','Great on glass and steel. Needed two sprays on greasy hob marks, but no streaks at all.',0,'1','','review',0,0),(7,13,'Amara N.','sample-review@example.com','','','2026-10-28 08:08:33','2026-10-28 08:08:33','Fragrance-free option is perfect for my eczema. No itchy hands after washing up for the first time in years.',0,'1','','review',0,0),(8,13,'Liam K.','sample-review@example.com','','','2026-10-25 08:08:33','2026-10-25 08:08:33','Cleans fine, but I prefer a stronger scent. Customer service offered to swap it for lemon leaf, which was kind.',0,'1','','review',0,0),(9,14,'Hannah W.','sample-review@example.com','','','2026-10-22 08:08:33','2026-10-22 08:08:33','Signed up to Refill Club and forgot about it, in a good way. Refills just turn up before I run out.',0,'1','','review',0,0),(10,14,'Maya R.','sample-review@example.com','','','2026-10-19 08:08:33','2026-10-19 08:08:33','Finally, cleaning products I do not feel the need to hide under the sink. The bottle looks lovely on the counter.',0,'1','','review',0,0),(11,14,'Daniel P.','sample-review@example.com','','','2026-10-16 08:08:33','2026-10-16 08:08:33','The tablets dissolved in about ten minutes and the spray works as well as the big-brand one I used before.',0,'1','','review',0,0),(12,15,'Sofia L.','sample-review@example.com','','','2026-10-13 08:08:33','2026-10-13 08:08:33','Gentle scent, cleans well. I knocked a star off because the trigger was a little stiff for the first week.',0,'1','','review',0,0),(13,15,'Grace O.','sample-review@example.com','','','2026-10-10 08:08:33','2026-10-10 08:08:33','I have cut a whole recycling bag of plastic a month. The return mailer for pouches is such a simple idea.',0,'1','','review',0,0),(14,16,'Ben T.','sample-review@example.com','','','2026-10-07 08:08:33','2026-10-07 08:08:33','Great on glass and steel. Needed two sprays on greasy hob marks, but no streaks at all.',0,'1','','review',0,0),(15,16,'Amara N.','sample-review@example.com','','','2026-10-04 08:08:33','2026-10-04 08:08:33','Fragrance-free option is perfect for my eczema. No itchy hands after washing up for the first time in years.',0,'1','','review',0,0),(16,16,'Liam K.','sample-review@example.com','','','2026-10-01 08:08:34','2026-10-01 08:08:34','Cleans fine, but I prefer a stronger scent. Customer service offered to swap it for lemon leaf, which was kind.',0,'1','','review',0,0),(17,17,'Hannah W.','sample-review@example.com','','','2026-09-28 08:08:34','2026-09-28 08:08:34','Signed up to Refill Club and forgot about it, in a good way. Refills just turn up before I run out.',0,'1','','review',0,0),(18,17,'Maya R.','sample-review@example.com','','','2026-09-25 08:08:34','2026-09-25 08:08:34','Finally, cleaning products I do not feel the need to hide under the sink. The bottle looks lovely on the counter.',0,'1','','review',0,0),(19,18,'Daniel P.','sample-review@example.com','','','2026-09-22 08:08:34','2026-09-22 08:08:34','The tablets dissolved in about ten minutes and the spray works as well as the big-brand one I used before.',0,'1','','review',0,0),(20,18,'Sofia L.','sample-review@example.com','','','2026-09-19 08:08:34','2026-09-19 08:08:34','Gentle scent, cleans well. I knocked a star off because the trigger was a little stiff for the first week.',0,'1','','review',0,0),(21,18,'Grace O.','sample-review@example.com','','','2026-09-16 08:08:34','2026-09-16 08:08:34','I have cut a whole recycling bag of plastic a month. The return mailer for pouches is such a simple idea.',0,'1','','review',0,0),(22,19,'Ben T.','sample-review@example.com','','','2026-09-13 08:08:34','2026-09-13 08:08:34','Great on glass and steel. Needed two sprays on greasy hob marks, but no streaks at all.',0,'1','','review',0,0),(23,19,'Amara N.','sample-review@example.com','','','2026-09-10 08:08:34','2026-09-10 08:08:34','Fragrance-free option is perfect for my eczema. No itchy hands after washing up for the first time in years.',0,'1','','review',0,0),(24,20,'Liam K.','sample-review@example.com','','','2026-09-07 08:08:34','2026-09-07 08:08:34','Cleans fine, but I prefer a stronger scent. Customer service offered to swap it for lemon leaf, which was kind.',0,'1','','review',0,0),(25,20,'Hannah W.','sample-review@example.com','','','2026-09-04 08:08:34','2026-09-04 08:08:34','Signed up to Refill Club and forgot about it, in a good way. Refills just turn up before I run out.',0,'1','','review',0,0),(26,20,'Maya R.','sample-review@example.com','','','2026-09-01 08:08:35','2026-09-01 08:08:35','Finally, cleaning products I do not feel the need to hide under the sink. The bottle looks lovely on the counter.',0,'1','','review',0,0),(27,21,'Daniel P.','sample-review@example.com','','','2026-08-29 08:08:35','2026-08-29 08:08:35','The tablets dissolved in about ten minutes and the spray works as well as the big-brand one I used before.',0,'1','','review',0,0),(28,21,'Sofia L.','sample-review@example.com','','','2026-08-26 08:08:35','2026-08-26 08:08:35','Gentle scent, cleans well. I knocked a star off because the trigger was a little stiff for the first week.',0,'1','','review',0,0),(29,22,'Grace O.','sample-review@example.com','','','2026-08-23 08:08:35','2026-08-23 08:08:35','I have cut a whole recycling bag of plastic a month. The return mailer for pouches is such a simple idea.',0,'1','','review',0,0),(30,22,'Ben T.','sample-review@example.com','','','2026-08-20 08:08:35','2026-08-20 08:08:35','Great on glass and steel. Needed two sprays on greasy hob marks, but no streaks at all.',0,'1','','review',0,0),(31,22,'Amara N.','sample-review@example.com','','','2026-08-17 08:08:35','2026-08-17 08:08:35','Fragrance-free option is perfect for my eczema. No itchy hands after washing up for the first time in years.',0,'1','','review',0,0),(32,23,'Liam K.','sample-review@example.com','','','2026-08-14 08:08:35','2026-08-14 08:08:35','Cleans fine, but I prefer a stronger scent. Customer service offered to swap it for lemon leaf, which was kind.',0,'1','','review',0,0),(33,23,'Hannah W.','sample-review@example.com','','','2026-08-11 08:08:35','2026-08-11 08:08:35','Signed up to Refill Club and forgot about it, in a good way. Refills just turn up before I run out.',0,'1','','review',0,0),(34,24,'Maya R.','sample-review@example.com','','','2026-08-08 08:08:35','2026-08-08 08:08:35','Finally, cleaning products I do not feel the need to hide under the sink. The bottle looks lovely on the counter.',0,'1','','review',0,0),(35,24,'Daniel P.','sample-review@example.com','','','2026-08-05 08:08:36','2026-08-05 08:08:36','The tablets dissolved in about ten minutes and the spray works as well as the big-brand one I used before.',0,'1','','review',0,0),(36,24,'Sofia L.','sample-review@example.com','','','2026-08-02 08:08:36','2026-08-02 08:08:36','Gentle scent, cleans well. I knocked a star off because the trigger was a little stiff for the first week.',0,'1','','review',0,0),(37,25,'Grace O.','sample-review@example.com','','','2026-07-30 08:08:36','2026-07-30 08:08:36','I have cut a whole recycling bag of plastic a month. The return mailer for pouches is such a simple idea.',0,'1','','review',0,0),(38,25,'Ben T.','sample-review@example.com','','','2026-07-27 08:08:36','2026-07-27 08:08:36','Great on glass and steel. Needed two sprays on greasy hob marks, but no streaks at all.',0,'1','','review',0,0),(39,26,'Amara N.','sample-review@example.com','','','2026-07-24 08:08:36','2026-07-24 08:08:36','Fragrance-free option is perfect for my eczema. No itchy hands after washing up for the first time in years.',0,'1','','review',0,0),(40,26,'Liam K.','sample-review@example.com','','','2026-07-21 08:08:36','2026-07-21 08:08:36','Cleans fine, but I prefer a stronger scent. Customer service offered to swap it for lemon leaf, which was kind.',0,'1','','review',0,0),(41,26,'Hannah W.','sample-review@example.com','','','2026-07-18 08:08:36','2026-07-18 08:08:36','Signed up to Refill Club and forgot about it, in a good way. Refills just turn up before I run out.',0,'1','','review',0,0);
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
) ENGINE=MyISAM AUTO_INCREMENT=571 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_options`
--

LOCK TABLES `wp_options` WRITE;
/*!40000 ALTER TABLE `wp_options` DISABLE KEYS */;
INSERT INTO `wp_options` VALUES (1,'cron','a:17:{i:1795107274;a:1:{s:26:\"action_scheduler_run_queue\";a:1:{s:32:\"0d04ed39571b55704c122d726248bbac\";a:3:{s:8:\"schedule\";s:12:\"every_minute\";s:4:\"args\";a:1:{i:0;s:7:\"WP Cron\";}s:8:\"interval\";i:60;}}}i:1795107446;a:1:{s:34:\"wp_privacy_delete_old_export_files\";a:1:{s:32:\"40cd750bba9870f18aada2478b24840a\";a:3:{s:8:\"schedule\";s:6:\"hourly\";s:4:\"args\";a:0:{}s:8:\"interval\";i:3600;}}}i:1795108106;a:1:{s:20:\"jetpack_clean_nonces\";a:1:{s:32:\"40cd750bba9870f18aada2478b24840a\";a:3:{s:8:\"schedule\";s:6:\"hourly\";s:4:\"args\";a:0:{}s:8:\"interval\";i:3600;}}}i:1795108107;a:1:{s:33:\"wc_admin_process_orders_milestone\";a:1:{s:32:\"40cd750bba9870f18aada2478b24840a\";a:3:{s:8:\"schedule\";s:6:\"hourly\";s:4:\"args\";a:0:{}s:8:\"interval\";i:3600;}}}i:1795109638;a:1:{s:29:\"wc_admin_unsnooze_admin_notes\";a:1:{s:32:\"40cd750bba9870f18aada2478b24840a\";a:3:{s:8:\"schedule\";s:6:\"hourly\";s:4:\"args\";a:0:{}s:8:\"interval\";i:3600;}}}i:1795118908;a:1:{s:45:\"woocommerce_marketplace_cron_fetch_promotions\";a:1:{s:32:\"40cd750bba9870f18aada2478b24840a\";a:3:{s:8:\"schedule\";s:10:\"twicedaily\";s:4:\"args\";a:0:{}s:8:\"interval\";i:43200;}}}i:1795120433;a:1:{s:21:\"wp_update_user_counts\";a:1:{s:32:\"40cd750bba9870f18aada2478b24840a\";a:3:{s:8:\"schedule\";s:10:\"twicedaily\";s:4:\"args\";a:0:{}s:8:\"interval\";i:43200;}}}i:1795121844;a:1:{s:16:\"wp_version_check\";a:1:{s:32:\"40cd750bba9870f18aada2478b24840a\";a:3:{s:8:\"schedule\";s:10:\"twicedaily\";s:4:\"args\";a:0:{}s:8:\"interval\";i:43200;}}}i:1795123644;a:1:{s:17:\"wp_update_plugins\";a:1:{s:32:\"40cd750bba9870f18aada2478b24840a\";a:3:{s:8:\"schedule\";s:10:\"twicedaily\";s:4:\"args\";a:0:{}s:8:\"interval\";i:43200;}}}i:1795125444;a:1:{s:16:\"wp_update_themes\";a:1:{s:32:\"40cd750bba9870f18aada2478b24840a\";a:3:{s:8:\"schedule\";s:10:\"twicedaily\";s:4:\"args\";a:0:{}s:8:\"interval\";i:43200;}}}i:1795161446;a:2:{s:32:\"recovery_mode_clean_expired_keys\";a:1:{s:32:\"40cd750bba9870f18aada2478b24840a\";a:3:{s:8:\"schedule\";s:5:\"daily\";s:4:\"args\";a:0:{}s:8:\"interval\";i:86400;}}s:41:\"wp_privacy_personal_data_cleanup_requests\";a:1:{s:32:\"40cd750bba9870f18aada2478b24840a\";a:3:{s:8:\"schedule\";s:5:\"daily\";s:4:\"args\";a:0:{}s:8:\"interval\";i:86400;}}}i:1795162106;a:1:{s:20:\"jetpack_v2_heartbeat\";a:1:{s:32:\"40cd750bba9870f18aada2478b24840a\";a:3:{s:8:\"schedule\";s:5:\"daily\";s:4:\"args\";a:0:{}s:8:\"interval\";i:86400;}}}i:1795164051;a:2:{s:19:\"wp_scheduled_delete\";a:1:{s:32:\"40cd750bba9870f18aada2478b24840a\";a:3:{s:8:\"schedule\";s:5:\"daily\";s:4:\"args\";a:0:{}s:8:\"interval\";i:86400;}}s:25:\"delete_expired_transients\";a:1:{s:32:\"40cd750bba9870f18aada2478b24840a\";a:3:{s:8:\"schedule\";s:5:\"daily\";s:4:\"args\";a:0:{}s:8:\"interval\";i:86400;}}}i:1795164057;a:1:{s:30:\"wp_scheduled_auto_draft_delete\";a:1:{s:32:\"40cd750bba9870f18aada2478b24840a\";a:3:{s:8:\"schedule\";s:5:\"daily\";s:4:\"args\";a:0:{}s:8:\"interval\";i:86400;}}}i:1795420646;a:1:{s:30:\"wp_site_health_scheduled_check\";a:1:{s:32:\"40cd750bba9870f18aada2478b24840a\";a:3:{s:8:\"schedule\";s:6:\"weekly\";s:4:\"args\";a:0:{}s:8:\"interval\";i:604800;}}}i:1795711306;a:1:{s:30:\"wp_delete_temp_updater_backups\";a:1:{s:32:\"40cd750bba9870f18aada2478b24840a\";a:3:{s:8:\"schedule\";s:6:\"weekly\";s:4:\"args\";a:0:{}s:8:\"interval\";i:604800;}}}s:7:\"version\";i:2;}','on'),(2,'siteurl','http://localhost/sites/brimloop-refill-store-animated/brimloop','on'),(3,'home','http://localhost/sites/brimloop-refill-store-animated/brimloop','on'),(4,'blogname','Brimloop Refill Store Animated','on'),(5,'blogdescription','','on'),(6,'users_can_register','0','on'),(7,'admin_email','admin@example.com','on'),(8,'start_of_week','1','on'),(9,'use_balanceTags','0','on'),(10,'use_smilies','1','on'),(11,'require_name_email','1','on'),(12,'comments_notify','1','on'),(13,'posts_per_rss','10','on'),(14,'rss_use_excerpt','0','on'),(15,'mailserver_url','mail.example.com','on'),(16,'mailserver_login','login@example.com','on'),(17,'mailserver_pass','','on'),(18,'mailserver_port','110','on'),(19,'default_category','1','on'),(20,'default_comment_status','open','on'),(21,'default_ping_status','open','on'),(22,'default_pingback_flag','0','on'),(23,'posts_per_page','10','on'),(24,'date_format','F j, Y','on'),(25,'time_format','g:i a','on'),(26,'links_updated_date_format','F j, Y g:i a','on'),(27,'comment_moderation','0','on'),(28,'moderation_notify','1','on'),(29,'permalink_structure','/%postname%/','on'),(30,'rewrite_rules','a:236:{s:24:\"^wc-auth/v([1]{1})/(.*)?\";s:63:\"index.php?wc-auth-version=$matches[1]&wc-auth-route=$matches[2]\";s:21:\"^wc/file/transient/?$\";s:33:\"index.php?wc-transient-file-name=\";s:24:\"^wc/file/transient/(.+)$\";s:44:\"index.php?wc-transient-file-name=$matches[1]\";s:22:\"^wc-api/v([1-3]{1})/?$\";s:51:\"index.php?wc-api-version=$matches[1]&wc-api-route=/\";s:24:\"^wc-api/v([1-3]{1})(.*)?\";s:61:\"index.php?wc-api-version=$matches[1]&wc-api-route=$matches[2]\";s:7:\"shop/?$\";s:27:\"index.php?post_type=product\";s:37:\"shop/feed/(feed|rdf|rss|rss2|atom)/?$\";s:44:\"index.php?post_type=product&feed=$matches[1]\";s:32:\"shop/(feed|rdf|rss|rss2|atom)/?$\";s:44:\"index.php?post_type=product&feed=$matches[1]\";s:24:\"shop/page/([0-9]{1,})/?$\";s:45:\"index.php?post_type=product&paged=$matches[1]\";s:11:\"^wp-json/?$\";s:22:\"index.php?rest_route=/\";s:14:\"^wp-json/(.*)?\";s:33:\"index.php?rest_route=/$matches[1]\";s:21:\"^index.php/wp-json/?$\";s:22:\"index.php?rest_route=/\";s:24:\"^index.php/wp-json/(.*)?\";s:33:\"index.php?rest_route=/$matches[1]\";s:17:\"^wp-sitemap\\.xml$\";s:23:\"index.php?sitemap=index\";s:17:\"^wp-sitemap\\.xsl$\";s:36:\"index.php?sitemap-stylesheet=sitemap\";s:23:\"^wp-sitemap-index\\.xsl$\";s:34:\"index.php?sitemap-stylesheet=index\";s:48:\"^wp-sitemap-([a-z]+?)-([a-z\\d_-]+?)-(\\d+?)\\.xml$\";s:75:\"index.php?sitemap=$matches[1]&sitemap-subtype=$matches[2]&paged=$matches[3]\";s:34:\"^wp-sitemap-([a-z]+?)-(\\d+?)\\.xml$\";s:47:\"index.php?sitemap=$matches[1]&paged=$matches[2]\";s:15:\"^checkout-link$\";s:28:\"index.php?checkout-link=true\";s:47:\"category/(.+?)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:52:\"index.php?category_name=$matches[1]&feed=$matches[2]\";s:42:\"category/(.+?)/(feed|rdf|rss|rss2|atom)/?$\";s:52:\"index.php?category_name=$matches[1]&feed=$matches[2]\";s:23:\"category/(.+?)/embed/?$\";s:46:\"index.php?category_name=$matches[1]&embed=true\";s:35:\"category/(.+?)/page/?([0-9]{1,})/?$\";s:53:\"index.php?category_name=$matches[1]&paged=$matches[2]\";s:43:\"category/(.+?)/wc/file/transient(/(.*))?/?$\";s:65:\"index.php?category_name=$matches[1]&wc/file/transient=$matches[3]\";s:32:\"category/(.+?)/wc-api(/(.*))?/?$\";s:54:\"index.php?category_name=$matches[1]&wc-api=$matches[3]\";s:17:\"category/(.+?)/?$\";s:35:\"index.php?category_name=$matches[1]\";s:44:\"tag/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:42:\"index.php?tag=$matches[1]&feed=$matches[2]\";s:39:\"tag/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:42:\"index.php?tag=$matches[1]&feed=$matches[2]\";s:20:\"tag/([^/]+)/embed/?$\";s:36:\"index.php?tag=$matches[1]&embed=true\";s:32:\"tag/([^/]+)/page/?([0-9]{1,})/?$\";s:43:\"index.php?tag=$matches[1]&paged=$matches[2]\";s:40:\"tag/([^/]+)/wc/file/transient(/(.*))?/?$\";s:55:\"index.php?tag=$matches[1]&wc/file/transient=$matches[3]\";s:29:\"tag/([^/]+)/wc-api(/(.*))?/?$\";s:44:\"index.php?tag=$matches[1]&wc-api=$matches[3]\";s:14:\"tag/([^/]+)/?$\";s:25:\"index.php?tag=$matches[1]\";s:45:\"type/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:50:\"index.php?post_format=$matches[1]&feed=$matches[2]\";s:40:\"type/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:50:\"index.php?post_format=$matches[1]&feed=$matches[2]\";s:21:\"type/([^/]+)/embed/?$\";s:44:\"index.php?post_format=$matches[1]&embed=true\";s:33:\"type/([^/]+)/page/?([0-9]{1,})/?$\";s:51:\"index.php?post_format=$matches[1]&paged=$matches[2]\";s:15:\"type/([^/]+)/?$\";s:33:\"index.php?post_format=$matches[1]\";s:46:\"scent/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:47:\"index.php?bl_scent=$matches[1]&feed=$matches[2]\";s:41:\"scent/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:47:\"index.php?bl_scent=$matches[1]&feed=$matches[2]\";s:22:\"scent/([^/]+)/embed/?$\";s:41:\"index.php?bl_scent=$matches[1]&embed=true\";s:34:\"scent/([^/]+)/page/?([0-9]{1,})/?$\";s:48:\"index.php?bl_scent=$matches[1]&paged=$matches[2]\";s:16:\"scent/([^/]+)/?$\";s:30:\"index.php?bl_scent=$matches[1]\";s:44:\"brand/(.+?)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:52:\"index.php?product_brand=$matches[1]&feed=$matches[2]\";s:39:\"brand/(.+?)/(feed|rdf|rss|rss2|atom)/?$\";s:52:\"index.php?product_brand=$matches[1]&feed=$matches[2]\";s:20:\"brand/(.+?)/embed/?$\";s:46:\"index.php?product_brand=$matches[1]&embed=true\";s:32:\"brand/(.+?)/page/?([0-9]{1,})/?$\";s:53:\"index.php?product_brand=$matches[1]&paged=$matches[2]\";s:14:\"brand/(.+?)/?$\";s:35:\"index.php?product_brand=$matches[1]\";s:55:\"product-category/(.+?)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:50:\"index.php?product_cat=$matches[1]&feed=$matches[2]\";s:50:\"product-category/(.+?)/(feed|rdf|rss|rss2|atom)/?$\";s:50:\"index.php?product_cat=$matches[1]&feed=$matches[2]\";s:31:\"product-category/(.+?)/embed/?$\";s:44:\"index.php?product_cat=$matches[1]&embed=true\";s:43:\"product-category/(.+?)/page/?([0-9]{1,})/?$\";s:51:\"index.php?product_cat=$matches[1]&paged=$matches[2]\";s:25:\"product-category/(.+?)/?$\";s:33:\"index.php?product_cat=$matches[1]\";s:52:\"product-tag/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:50:\"index.php?product_tag=$matches[1]&feed=$matches[2]\";s:47:\"product-tag/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:50:\"index.php?product_tag=$matches[1]&feed=$matches[2]\";s:28:\"product-tag/([^/]+)/embed/?$\";s:44:\"index.php?product_tag=$matches[1]&embed=true\";s:40:\"product-tag/([^/]+)/page/?([0-9]{1,})/?$\";s:51:\"index.php?product_tag=$matches[1]&paged=$matches[2]\";s:22:\"product-tag/([^/]+)/?$\";s:33:\"index.php?product_tag=$matches[1]\";s:35:\"product/[^/]+/attachment/([^/]+)/?$\";s:32:\"index.php?attachment=$matches[1]\";s:45:\"product/[^/]+/attachment/([^/]+)/trackback/?$\";s:37:\"index.php?attachment=$matches[1]&tb=1\";s:65:\"product/[^/]+/attachment/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:60:\"product/[^/]+/attachment/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:60:\"product/[^/]+/attachment/([^/]+)/comment-page-([0-9]{1,})/?$\";s:50:\"index.php?attachment=$matches[1]&cpage=$matches[2]\";s:41:\"product/[^/]+/attachment/([^/]+)/embed/?$\";s:43:\"index.php?attachment=$matches[1]&embed=true\";s:24:\"product/([^/]+)/embed/?$\";s:40:\"index.php?product=$matches[1]&embed=true\";s:28:\"product/([^/]+)/trackback/?$\";s:34:\"index.php?product=$matches[1]&tb=1\";s:48:\"product/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:46:\"index.php?product=$matches[1]&feed=$matches[2]\";s:43:\"product/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:46:\"index.php?product=$matches[1]&feed=$matches[2]\";s:36:\"product/([^/]+)/page/?([0-9]{1,})/?$\";s:47:\"index.php?product=$matches[1]&paged=$matches[2]\";s:43:\"product/([^/]+)/comment-page-([0-9]{1,})/?$\";s:47:\"index.php?product=$matches[1]&cpage=$matches[2]\";s:44:\"product/([^/]+)/wc/file/transient(/(.*))?/?$\";s:59:\"index.php?product=$matches[1]&wc/file/transient=$matches[3]\";s:33:\"product/([^/]+)/wc-api(/(.*))?/?$\";s:48:\"index.php?product=$matches[1]&wc-api=$matches[3]\";s:50:\"product/[^/]+/([^/]+)/wc/file/transient(/(.*))?/?$\";s:62:\"index.php?attachment=$matches[1]&wc/file/transient=$matches[3]\";s:61:\"product/[^/]+/attachment/([^/]+)/wc/file/transient(/(.*))?/?$\";s:62:\"index.php?attachment=$matches[1]&wc/file/transient=$matches[3]\";s:39:\"product/[^/]+/([^/]+)/wc-api(/(.*))?/?$\";s:51:\"index.php?attachment=$matches[1]&wc-api=$matches[3]\";s:50:\"product/[^/]+/attachment/([^/]+)/wc-api(/(.*))?/?$\";s:51:\"index.php?attachment=$matches[1]&wc-api=$matches[3]\";s:32:\"product/([^/]+)(?:/([0-9]+))?/?$\";s:46:\"index.php?product=$matches[1]&page=$matches[2]\";s:24:\"product/[^/]+/([^/]+)/?$\";s:32:\"index.php?attachment=$matches[1]\";s:34:\"product/[^/]+/([^/]+)/trackback/?$\";s:37:\"index.php?attachment=$matches[1]&tb=1\";s:54:\"product/[^/]+/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:49:\"product/[^/]+/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:49:\"product/[^/]+/([^/]+)/comment-page-([0-9]{1,})/?$\";s:50:\"index.php?attachment=$matches[1]&cpage=$matches[2]\";s:30:\"product/[^/]+/([^/]+)/embed/?$\";s:43:\"index.php?attachment=$matches[1]&embed=true\";s:38:\"bl_booking/[^/]+/attachment/([^/]+)/?$\";s:32:\"index.php?attachment=$matches[1]\";s:48:\"bl_booking/[^/]+/attachment/([^/]+)/trackback/?$\";s:37:\"index.php?attachment=$matches[1]&tb=1\";s:68:\"bl_booking/[^/]+/attachment/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:63:\"bl_booking/[^/]+/attachment/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:63:\"bl_booking/[^/]+/attachment/([^/]+)/comment-page-([0-9]{1,})/?$\";s:50:\"index.php?attachment=$matches[1]&cpage=$matches[2]\";s:44:\"bl_booking/[^/]+/attachment/([^/]+)/embed/?$\";s:43:\"index.php?attachment=$matches[1]&embed=true\";s:27:\"bl_booking/([^/]+)/embed/?$\";s:43:\"index.php?bl_booking=$matches[1]&embed=true\";s:31:\"bl_booking/([^/]+)/trackback/?$\";s:37:\"index.php?bl_booking=$matches[1]&tb=1\";s:39:\"bl_booking/([^/]+)/page/?([0-9]{1,})/?$\";s:50:\"index.php?bl_booking=$matches[1]&paged=$matches[2]\";s:46:\"bl_booking/([^/]+)/comment-page-([0-9]{1,})/?$\";s:50:\"index.php?bl_booking=$matches[1]&cpage=$matches[2]\";s:47:\"bl_booking/([^/]+)/wc/file/transient(/(.*))?/?$\";s:62:\"index.php?bl_booking=$matches[1]&wc/file/transient=$matches[3]\";s:36:\"bl_booking/([^/]+)/wc-api(/(.*))?/?$\";s:51:\"index.php?bl_booking=$matches[1]&wc-api=$matches[3]\";s:53:\"bl_booking/[^/]+/([^/]+)/wc/file/transient(/(.*))?/?$\";s:62:\"index.php?attachment=$matches[1]&wc/file/transient=$matches[3]\";s:64:\"bl_booking/[^/]+/attachment/([^/]+)/wc/file/transient(/(.*))?/?$\";s:62:\"index.php?attachment=$matches[1]&wc/file/transient=$matches[3]\";s:42:\"bl_booking/[^/]+/([^/]+)/wc-api(/(.*))?/?$\";s:51:\"index.php?attachment=$matches[1]&wc-api=$matches[3]\";s:53:\"bl_booking/[^/]+/attachment/([^/]+)/wc-api(/(.*))?/?$\";s:51:\"index.php?attachment=$matches[1]&wc-api=$matches[3]\";s:35:\"bl_booking/([^/]+)(?:/([0-9]+))?/?$\";s:49:\"index.php?bl_booking=$matches[1]&page=$matches[2]\";s:27:\"bl_booking/[^/]+/([^/]+)/?$\";s:32:\"index.php?attachment=$matches[1]\";s:37:\"bl_booking/[^/]+/([^/]+)/trackback/?$\";s:37:\"index.php?attachment=$matches[1]&tb=1\";s:57:\"bl_booking/[^/]+/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:52:\"bl_booking/[^/]+/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:52:\"bl_booking/[^/]+/([^/]+)/comment-page-([0-9]{1,})/?$\";s:50:\"index.php?attachment=$matches[1]&cpage=$matches[2]\";s:33:\"bl_booking/[^/]+/([^/]+)/embed/?$\";s:43:\"index.php?attachment=$matches[1]&embed=true\";s:41:\"bl_subscriber/[^/]+/attachment/([^/]+)/?$\";s:32:\"index.php?attachment=$matches[1]\";s:51:\"bl_subscriber/[^/]+/attachment/([^/]+)/trackback/?$\";s:37:\"index.php?attachment=$matches[1]&tb=1\";s:71:\"bl_subscriber/[^/]+/attachment/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:66:\"bl_subscriber/[^/]+/attachment/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:66:\"bl_subscriber/[^/]+/attachment/([^/]+)/comment-page-([0-9]{1,})/?$\";s:50:\"index.php?attachment=$matches[1]&cpage=$matches[2]\";s:47:\"bl_subscriber/[^/]+/attachment/([^/]+)/embed/?$\";s:43:\"index.php?attachment=$matches[1]&embed=true\";s:30:\"bl_subscriber/([^/]+)/embed/?$\";s:46:\"index.php?bl_subscriber=$matches[1]&embed=true\";s:34:\"bl_subscriber/([^/]+)/trackback/?$\";s:40:\"index.php?bl_subscriber=$matches[1]&tb=1\";s:42:\"bl_subscriber/([^/]+)/page/?([0-9]{1,})/?$\";s:53:\"index.php?bl_subscriber=$matches[1]&paged=$matches[2]\";s:49:\"bl_subscriber/([^/]+)/comment-page-([0-9]{1,})/?$\";s:53:\"index.php?bl_subscriber=$matches[1]&cpage=$matches[2]\";s:50:\"bl_subscriber/([^/]+)/wc/file/transient(/(.*))?/?$\";s:65:\"index.php?bl_subscriber=$matches[1]&wc/file/transient=$matches[3]\";s:39:\"bl_subscriber/([^/]+)/wc-api(/(.*))?/?$\";s:54:\"index.php?bl_subscriber=$matches[1]&wc-api=$matches[3]\";s:56:\"bl_subscriber/[^/]+/([^/]+)/wc/file/transient(/(.*))?/?$\";s:62:\"index.php?attachment=$matches[1]&wc/file/transient=$matches[3]\";s:67:\"bl_subscriber/[^/]+/attachment/([^/]+)/wc/file/transient(/(.*))?/?$\";s:62:\"index.php?attachment=$matches[1]&wc/file/transient=$matches[3]\";s:45:\"bl_subscriber/[^/]+/([^/]+)/wc-api(/(.*))?/?$\";s:51:\"index.php?attachment=$matches[1]&wc-api=$matches[3]\";s:56:\"bl_subscriber/[^/]+/attachment/([^/]+)/wc-api(/(.*))?/?$\";s:51:\"index.php?attachment=$matches[1]&wc-api=$matches[3]\";s:38:\"bl_subscriber/([^/]+)(?:/([0-9]+))?/?$\";s:52:\"index.php?bl_subscriber=$matches[1]&page=$matches[2]\";s:30:\"bl_subscriber/[^/]+/([^/]+)/?$\";s:32:\"index.php?attachment=$matches[1]\";s:40:\"bl_subscriber/[^/]+/([^/]+)/trackback/?$\";s:37:\"index.php?attachment=$matches[1]&tb=1\";s:60:\"bl_subscriber/[^/]+/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:55:\"bl_subscriber/[^/]+/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:55:\"bl_subscriber/[^/]+/([^/]+)/comment-page-([0-9]{1,})/?$\";s:50:\"index.php?attachment=$matches[1]&cpage=$matches[2]\";s:36:\"bl_subscriber/[^/]+/([^/]+)/embed/?$\";s:43:\"index.php?attachment=$matches[1]&embed=true\";s:48:\".*wp-(atom|rdf|rss|rss2|feed|commentsrss2)\\.php$\";s:18:\"index.php?feed=old\";s:20:\".*wp-app\\.php(/.*)?$\";s:19:\"index.php?error=403\";s:18:\".*wp-register.php$\";s:23:\"index.php?register=true\";s:32:\"feed/(feed|rdf|rss|rss2|atom)/?$\";s:27:\"index.php?&feed=$matches[1]\";s:27:\"(feed|rdf|rss|rss2|atom)/?$\";s:27:\"index.php?&feed=$matches[1]\";s:8:\"embed/?$\";s:21:\"index.php?&embed=true\";s:20:\"page/?([0-9]{1,})/?$\";s:28:\"index.php?&paged=$matches[1]\";s:27:\"comment-page-([0-9]{1,})/?$\";s:39:\"index.php?&page_id=32&cpage=$matches[1]\";s:28:\"wc/file/transient(/(.*))?/?$\";s:40:\"index.php?&wc/file/transient=$matches[2]\";s:17:\"wc-api(/(.*))?/?$\";s:29:\"index.php?&wc-api=$matches[2]\";s:41:\"comments/feed/(feed|rdf|rss|rss2|atom)/?$\";s:42:\"index.php?&feed=$matches[1]&withcomments=1\";s:36:\"comments/(feed|rdf|rss|rss2|atom)/?$\";s:42:\"index.php?&feed=$matches[1]&withcomments=1\";s:17:\"comments/embed/?$\";s:21:\"index.php?&embed=true\";s:37:\"comments/wc/file/transient(/(.*))?/?$\";s:40:\"index.php?&wc/file/transient=$matches[2]\";s:26:\"comments/wc-api(/(.*))?/?$\";s:29:\"index.php?&wc-api=$matches[2]\";s:44:\"search/(.+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:40:\"index.php?s=$matches[1]&feed=$matches[2]\";s:39:\"search/(.+)/(feed|rdf|rss|rss2|atom)/?$\";s:40:\"index.php?s=$matches[1]&feed=$matches[2]\";s:20:\"search/(.+)/embed/?$\";s:34:\"index.php?s=$matches[1]&embed=true\";s:32:\"search/(.+)/page/?([0-9]{1,})/?$\";s:41:\"index.php?s=$matches[1]&paged=$matches[2]\";s:40:\"search/(.+)/wc/file/transient(/(.*))?/?$\";s:53:\"index.php?s=$matches[1]&wc/file/transient=$matches[3]\";s:29:\"search/(.+)/wc-api(/(.*))?/?$\";s:42:\"index.php?s=$matches[1]&wc-api=$matches[3]\";s:14:\"search/(.+)/?$\";s:23:\"index.php?s=$matches[1]\";s:47:\"author/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:50:\"index.php?author_name=$matches[1]&feed=$matches[2]\";s:42:\"author/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:50:\"index.php?author_name=$matches[1]&feed=$matches[2]\";s:23:\"author/([^/]+)/embed/?$\";s:44:\"index.php?author_name=$matches[1]&embed=true\";s:35:\"author/([^/]+)/page/?([0-9]{1,})/?$\";s:51:\"index.php?author_name=$matches[1]&paged=$matches[2]\";s:43:\"author/([^/]+)/wc/file/transient(/(.*))?/?$\";s:63:\"index.php?author_name=$matches[1]&wc/file/transient=$matches[3]\";s:32:\"author/([^/]+)/wc-api(/(.*))?/?$\";s:52:\"index.php?author_name=$matches[1]&wc-api=$matches[3]\";s:17:\"author/([^/]+)/?$\";s:33:\"index.php?author_name=$matches[1]\";s:69:\"([0-9]{4})/([0-9]{1,2})/([0-9]{1,2})/feed/(feed|rdf|rss|rss2|atom)/?$\";s:80:\"index.php?year=$matches[1]&monthnum=$matches[2]&day=$matches[3]&feed=$matches[4]\";s:64:\"([0-9]{4})/([0-9]{1,2})/([0-9]{1,2})/(feed|rdf|rss|rss2|atom)/?$\";s:80:\"index.php?year=$matches[1]&monthnum=$matches[2]&day=$matches[3]&feed=$matches[4]\";s:45:\"([0-9]{4})/([0-9]{1,2})/([0-9]{1,2})/embed/?$\";s:74:\"index.php?year=$matches[1]&monthnum=$matches[2]&day=$matches[3]&embed=true\";s:57:\"([0-9]{4})/([0-9]{1,2})/([0-9]{1,2})/page/?([0-9]{1,})/?$\";s:81:\"index.php?year=$matches[1]&monthnum=$matches[2]&day=$matches[3]&paged=$matches[4]\";s:65:\"([0-9]{4})/([0-9]{1,2})/([0-9]{1,2})/wc/file/transient(/(.*))?/?$\";s:93:\"index.php?year=$matches[1]&monthnum=$matches[2]&day=$matches[3]&wc/file/transient=$matches[5]\";s:54:\"([0-9]{4})/([0-9]{1,2})/([0-9]{1,2})/wc-api(/(.*))?/?$\";s:82:\"index.php?year=$matches[1]&monthnum=$matches[2]&day=$matches[3]&wc-api=$matches[5]\";s:39:\"([0-9]{4})/([0-9]{1,2})/([0-9]{1,2})/?$\";s:63:\"index.php?year=$matches[1]&monthnum=$matches[2]&day=$matches[3]\";s:56:\"([0-9]{4})/([0-9]{1,2})/feed/(feed|rdf|rss|rss2|atom)/?$\";s:64:\"index.php?year=$matches[1]&monthnum=$matches[2]&feed=$matches[3]\";s:51:\"([0-9]{4})/([0-9]{1,2})/(feed|rdf|rss|rss2|atom)/?$\";s:64:\"index.php?year=$matches[1]&monthnum=$matches[2]&feed=$matches[3]\";s:32:\"([0-9]{4})/([0-9]{1,2})/embed/?$\";s:58:\"index.php?year=$matches[1]&monthnum=$matches[2]&embed=true\";s:44:\"([0-9]{4})/([0-9]{1,2})/page/?([0-9]{1,})/?$\";s:65:\"index.php?year=$matches[1]&monthnum=$matches[2]&paged=$matches[3]\";s:52:\"([0-9]{4})/([0-9]{1,2})/wc/file/transient(/(.*))?/?$\";s:77:\"index.php?year=$matches[1]&monthnum=$matches[2]&wc/file/transient=$matches[4]\";s:41:\"([0-9]{4})/([0-9]{1,2})/wc-api(/(.*))?/?$\";s:66:\"index.php?year=$matches[1]&monthnum=$matches[2]&wc-api=$matches[4]\";s:26:\"([0-9]{4})/([0-9]{1,2})/?$\";s:47:\"index.php?year=$matches[1]&monthnum=$matches[2]\";s:43:\"([0-9]{4})/feed/(feed|rdf|rss|rss2|atom)/?$\";s:43:\"index.php?year=$matches[1]&feed=$matches[2]\";s:38:\"([0-9]{4})/(feed|rdf|rss|rss2|atom)/?$\";s:43:\"index.php?year=$matches[1]&feed=$matches[2]\";s:19:\"([0-9]{4})/embed/?$\";s:37:\"index.php?year=$matches[1]&embed=true\";s:31:\"([0-9]{4})/page/?([0-9]{1,})/?$\";s:44:\"index.php?year=$matches[1]&paged=$matches[2]\";s:39:\"([0-9]{4})/wc/file/transient(/(.*))?/?$\";s:56:\"index.php?year=$matches[1]&wc/file/transient=$matches[3]\";s:28:\"([0-9]{4})/wc-api(/(.*))?/?$\";s:45:\"index.php?year=$matches[1]&wc-api=$matches[3]\";s:13:\"([0-9]{4})/?$\";s:26:\"index.php?year=$matches[1]\";s:27:\".?.+?/attachment/([^/]+)/?$\";s:32:\"index.php?attachment=$matches[1]\";s:37:\".?.+?/attachment/([^/]+)/trackback/?$\";s:37:\"index.php?attachment=$matches[1]&tb=1\";s:57:\".?.+?/attachment/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:52:\".?.+?/attachment/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:52:\".?.+?/attachment/([^/]+)/comment-page-([0-9]{1,})/?$\";s:50:\"index.php?attachment=$matches[1]&cpage=$matches[2]\";s:33:\".?.+?/attachment/([^/]+)/embed/?$\";s:43:\"index.php?attachment=$matches[1]&embed=true\";s:16:\"(.?.+?)/embed/?$\";s:41:\"index.php?pagename=$matches[1]&embed=true\";s:20:\"(.?.+?)/trackback/?$\";s:35:\"index.php?pagename=$matches[1]&tb=1\";s:40:\"(.?.+?)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:47:\"index.php?pagename=$matches[1]&feed=$matches[2]\";s:35:\"(.?.+?)/(feed|rdf|rss|rss2|atom)/?$\";s:47:\"index.php?pagename=$matches[1]&feed=$matches[2]\";s:28:\"(.?.+?)/page/?([0-9]{1,})/?$\";s:48:\"index.php?pagename=$matches[1]&paged=$matches[2]\";s:35:\"(.?.+?)/comment-page-([0-9]{1,})/?$\";s:48:\"index.php?pagename=$matches[1]&cpage=$matches[2]\";s:36:\"(.?.+?)/wc/file/transient(/(.*))?/?$\";s:60:\"index.php?pagename=$matches[1]&wc/file/transient=$matches[3]\";s:25:\"(.?.+?)/wc-api(/(.*))?/?$\";s:49:\"index.php?pagename=$matches[1]&wc-api=$matches[3]\";s:28:\"(.?.+?)/order-pay(/(.*))?/?$\";s:52:\"index.php?pagename=$matches[1]&order-pay=$matches[3]\";s:33:\"(.?.+?)/order-received(/(.*))?/?$\";s:57:\"index.php?pagename=$matches[1]&order-received=$matches[3]\";s:25:\"(.?.+?)/orders(/(.*))?/?$\";s:49:\"index.php?pagename=$matches[1]&orders=$matches[3]\";s:29:\"(.?.+?)/view-order(/(.*))?/?$\";s:53:\"index.php?pagename=$matches[1]&view-order=$matches[3]\";s:28:\"(.?.+?)/downloads(/(.*))?/?$\";s:52:\"index.php?pagename=$matches[1]&downloads=$matches[3]\";s:31:\"(.?.+?)/edit-account(/(.*))?/?$\";s:55:\"index.php?pagename=$matches[1]&edit-account=$matches[3]\";s:31:\"(.?.+?)/edit-address(/(.*))?/?$\";s:55:\"index.php?pagename=$matches[1]&edit-address=$matches[3]\";s:34:\"(.?.+?)/payment-methods(/(.*))?/?$\";s:58:\"index.php?pagename=$matches[1]&payment-methods=$matches[3]\";s:32:\"(.?.+?)/lost-password(/(.*))?/?$\";s:56:\"index.php?pagename=$matches[1]&lost-password=$matches[3]\";s:34:\"(.?.+?)/customer-logout(/(.*))?/?$\";s:58:\"index.php?pagename=$matches[1]&customer-logout=$matches[3]\";s:37:\"(.?.+?)/add-payment-method(/(.*))?/?$\";s:61:\"index.php?pagename=$matches[1]&add-payment-method=$matches[3]\";s:40:\"(.?.+?)/delete-payment-method(/(.*))?/?$\";s:64:\"index.php?pagename=$matches[1]&delete-payment-method=$matches[3]\";s:45:\"(.?.+?)/set-default-payment-method(/(.*))?/?$\";s:69:\"index.php?pagename=$matches[1]&set-default-payment-method=$matches[3]\";s:42:\".?.+?/([^/]+)/wc/file/transient(/(.*))?/?$\";s:62:\"index.php?attachment=$matches[1]&wc/file/transient=$matches[3]\";s:53:\".?.+?/attachment/([^/]+)/wc/file/transient(/(.*))?/?$\";s:62:\"index.php?attachment=$matches[1]&wc/file/transient=$matches[3]\";s:31:\".?.+?/([^/]+)/wc-api(/(.*))?/?$\";s:51:\"index.php?attachment=$matches[1]&wc-api=$matches[3]\";s:42:\".?.+?/attachment/([^/]+)/wc-api(/(.*))?/?$\";s:51:\"index.php?attachment=$matches[1]&wc-api=$matches[3]\";s:24:\"(.?.+?)(?:/([0-9]+))?/?$\";s:47:\"index.php?pagename=$matches[1]&page=$matches[2]\";s:27:\"[^/]+/attachment/([^/]+)/?$\";s:32:\"index.php?attachment=$matches[1]\";s:37:\"[^/]+/attachment/([^/]+)/trackback/?$\";s:37:\"index.php?attachment=$matches[1]&tb=1\";s:57:\"[^/]+/attachment/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:52:\"[^/]+/attachment/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:52:\"[^/]+/attachment/([^/]+)/comment-page-([0-9]{1,})/?$\";s:50:\"index.php?attachment=$matches[1]&cpage=$matches[2]\";s:33:\"[^/]+/attachment/([^/]+)/embed/?$\";s:43:\"index.php?attachment=$matches[1]&embed=true\";s:16:\"([^/]+)/embed/?$\";s:37:\"index.php?name=$matches[1]&embed=true\";s:20:\"([^/]+)/trackback/?$\";s:31:\"index.php?name=$matches[1]&tb=1\";s:40:\"([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:43:\"index.php?name=$matches[1]&feed=$matches[2]\";s:35:\"([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:43:\"index.php?name=$matches[1]&feed=$matches[2]\";s:28:\"([^/]+)/page/?([0-9]{1,})/?$\";s:44:\"index.php?name=$matches[1]&paged=$matches[2]\";s:35:\"([^/]+)/comment-page-([0-9]{1,})/?$\";s:44:\"index.php?name=$matches[1]&cpage=$matches[2]\";s:36:\"([^/]+)/wc/file/transient(/(.*))?/?$\";s:56:\"index.php?name=$matches[1]&wc/file/transient=$matches[3]\";s:25:\"([^/]+)/wc-api(/(.*))?/?$\";s:45:\"index.php?name=$matches[1]&wc-api=$matches[3]\";s:42:\"[^/]+/([^/]+)/wc/file/transient(/(.*))?/?$\";s:62:\"index.php?attachment=$matches[1]&wc/file/transient=$matches[3]\";s:53:\"[^/]+/attachment/([^/]+)/wc/file/transient(/(.*))?/?$\";s:62:\"index.php?attachment=$matches[1]&wc/file/transient=$matches[3]\";s:31:\"[^/]+/([^/]+)/wc-api(/(.*))?/?$\";s:51:\"index.php?attachment=$matches[1]&wc-api=$matches[3]\";s:42:\"[^/]+/attachment/([^/]+)/wc-api(/(.*))?/?$\";s:51:\"index.php?attachment=$matches[1]&wc-api=$matches[3]\";s:24:\"([^/]+)(?:/([0-9]+))?/?$\";s:43:\"index.php?name=$matches[1]&page=$matches[2]\";s:16:\"[^/]+/([^/]+)/?$\";s:32:\"index.php?attachment=$matches[1]\";s:26:\"[^/]+/([^/]+)/trackback/?$\";s:37:\"index.php?attachment=$matches[1]&tb=1\";s:46:\"[^/]+/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:41:\"[^/]+/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=$matches[1]&feed=$matches[2]\";s:41:\"[^/]+/([^/]+)/comment-page-([0-9]{1,})/?$\";s:50:\"index.php?attachment=$matches[1]&cpage=$matches[2]\";s:22:\"[^/]+/([^/]+)/embed/?$\";s:43:\"index.php?attachment=$matches[1]&embed=true\";}','on'),(31,'hack_file','0','on'),(32,'blog_charset','UTF-8','on'),(33,'moderation_keys','','off'),(34,'active_plugins','a:2:{i:0;s:31:\"brimloop-core/brimloop-core.php\";i:1;s:27:\"woocommerce/woocommerce.php\";}','on'),(35,'category_base','','on'),(36,'ping_sites','https://rpc.pingomatic.com/','on'),(37,'comment_max_links','2','on'),(38,'gmt_offset','0','on'),(39,'default_email_category','1','on'),(40,'recently_edited','','off'),(41,'template','brimloop','on'),(42,'stylesheet','brimloop','on'),(43,'comment_registration','0','on'),(44,'html_type','text/html','on'),(45,'use_trackback','0','on'),(46,'default_role','subscriber','on'),(47,'db_version','61833','on'),(48,'uploads_use_yearmonth_folders','1','on'),(49,'upload_path','','on'),(50,'blog_public','0','on'),(51,'default_link_category','2','on'),(52,'show_on_front','page','on'),(53,'tag_base','','on'),(54,'show_avatars','1','on'),(55,'avatar_rating','G','on'),(56,'upload_url_path','','on'),(57,'thumbnail_size_w','150','on'),(58,'thumbnail_size_h','150','on'),(59,'thumbnail_crop','1','on'),(60,'medium_size_w','300','on'),(61,'medium_size_h','300','on'),(62,'avatar_default','mystery','on'),(63,'large_size_w','1024','on'),(64,'large_size_h','1024','on'),(65,'image_default_link_type','none','on'),(66,'image_default_size','','on'),(67,'image_default_align','','on'),(68,'close_comments_for_old_posts','0','on'),(69,'close_comments_days_old','14','on'),(70,'thread_comments','1','on'),(71,'thread_comments_depth','5','on'),(72,'page_comments','0','on'),(73,'comments_per_page','50','on'),(74,'default_comments_page','newest','on'),(75,'comment_order','asc','on'),(76,'sticky_posts','a:0:{}','on'),(77,'widget_categories','a:0:{}','on'),(78,'widget_text','a:0:{}','on'),(79,'widget_rss','a:0:{}','on'),(80,'uninstall_plugins','a:0:{}','off'),(81,'timezone_string','','on'),(82,'page_for_posts','39','on'),(83,'page_on_front','32','on'),(84,'default_post_format','0','on'),(85,'link_manager_enabled','0','on'),(86,'finished_splitting_shared_terms','1','on'),(87,'site_icon','0','on'),(88,'medium_large_size_w','768','on'),(89,'medium_large_size_h','0','on'),(90,'wp_page_for_privacy_policy','3','on'),(91,'show_comments_cookies_opt_in','1','on'),(92,'admin_email_lifespan','1810281444','on'),(93,'disallowed_keys','','off'),(94,'comment_previously_approved','1','on'),(95,'auto_plugin_theme_update_emails','a:0:{}','off'),(96,'auto_update_core_dev','enabled','on'),(97,'auto_update_core_minor','enabled','on'),(98,'auto_update_core_major','enabled','on'),(99,'wp_force_deactivated_plugins','a:0:{}','on'),(100,'wp_attachment_pages_enabled','0','on'),(101,'wp_notes_notify','1','on'),(102,'initial_db_version','61833','on'),(103,'wp_user_roles','a:7:{s:13:\"administrator\";a:2:{s:4:\"name\";s:13:\"Administrator\";s:12:\"capabilities\";a:115:{s:13:\"switch_themes\";b:1;s:11:\"edit_themes\";b:1;s:16:\"activate_plugins\";b:1;s:12:\"edit_plugins\";b:1;s:10:\"edit_users\";b:1;s:10:\"edit_files\";b:1;s:14:\"manage_options\";b:1;s:17:\"moderate_comments\";b:1;s:17:\"manage_categories\";b:1;s:12:\"manage_links\";b:1;s:12:\"upload_files\";b:1;s:6:\"import\";b:1;s:15:\"unfiltered_html\";b:1;s:10:\"edit_posts\";b:1;s:17:\"edit_others_posts\";b:1;s:20:\"edit_published_posts\";b:1;s:13:\"publish_posts\";b:1;s:10:\"edit_pages\";b:1;s:4:\"read\";b:1;s:8:\"level_10\";b:1;s:7:\"level_9\";b:1;s:7:\"level_8\";b:1;s:7:\"level_7\";b:1;s:7:\"level_6\";b:1;s:7:\"level_5\";b:1;s:7:\"level_4\";b:1;s:7:\"level_3\";b:1;s:7:\"level_2\";b:1;s:7:\"level_1\";b:1;s:7:\"level_0\";b:1;s:17:\"edit_others_pages\";b:1;s:20:\"edit_published_pages\";b:1;s:13:\"publish_pages\";b:1;s:12:\"delete_pages\";b:1;s:19:\"delete_others_pages\";b:1;s:22:\"delete_published_pages\";b:1;s:12:\"delete_posts\";b:1;s:19:\"delete_others_posts\";b:1;s:22:\"delete_published_posts\";b:1;s:20:\"delete_private_posts\";b:1;s:18:\"edit_private_posts\";b:1;s:18:\"read_private_posts\";b:1;s:20:\"delete_private_pages\";b:1;s:18:\"edit_private_pages\";b:1;s:18:\"read_private_pages\";b:1;s:12:\"delete_users\";b:1;s:12:\"create_users\";b:1;s:17:\"unfiltered_upload\";b:1;s:14:\"edit_dashboard\";b:1;s:14:\"update_plugins\";b:1;s:14:\"delete_plugins\";b:1;s:15:\"install_plugins\";b:1;s:13:\"update_themes\";b:1;s:14:\"install_themes\";b:1;s:11:\"update_core\";b:1;s:10:\"list_users\";b:1;s:12:\"remove_users\";b:1;s:13:\"promote_users\";b:1;s:18:\"edit_theme_options\";b:1;s:13:\"delete_themes\";b:1;s:6:\"export\";b:1;s:18:\"manage_woocommerce\";b:1;s:16:\"create_customers\";b:1;s:24:\"view_woocommerce_reports\";b:1;s:12:\"edit_product\";b:1;s:12:\"read_product\";b:1;s:14:\"delete_product\";b:1;s:13:\"edit_products\";b:1;s:20:\"edit_others_products\";b:1;s:16:\"publish_products\";b:1;s:21:\"read_private_products\";b:1;s:15:\"delete_products\";b:1;s:23:\"delete_private_products\";b:1;s:25:\"delete_published_products\";b:1;s:22:\"delete_others_products\";b:1;s:21:\"edit_private_products\";b:1;s:23:\"edit_published_products\";b:1;s:20:\"manage_product_terms\";b:1;s:18:\"edit_product_terms\";b:1;s:20:\"delete_product_terms\";b:1;s:20:\"assign_product_terms\";b:1;s:15:\"edit_shop_order\";b:1;s:15:\"read_shop_order\";b:1;s:17:\"delete_shop_order\";b:1;s:16:\"edit_shop_orders\";b:1;s:23:\"edit_others_shop_orders\";b:1;s:19:\"publish_shop_orders\";b:1;s:24:\"read_private_shop_orders\";b:1;s:18:\"delete_shop_orders\";b:1;s:26:\"delete_private_shop_orders\";b:1;s:28:\"delete_published_shop_orders\";b:1;s:25:\"delete_others_shop_orders\";b:1;s:24:\"edit_private_shop_orders\";b:1;s:26:\"edit_published_shop_orders\";b:1;s:23:\"manage_shop_order_terms\";b:1;s:21:\"edit_shop_order_terms\";b:1;s:23:\"delete_shop_order_terms\";b:1;s:23:\"assign_shop_order_terms\";b:1;s:16:\"edit_shop_coupon\";b:1;s:16:\"read_shop_coupon\";b:1;s:18:\"delete_shop_coupon\";b:1;s:17:\"edit_shop_coupons\";b:1;s:24:\"edit_others_shop_coupons\";b:1;s:20:\"publish_shop_coupons\";b:1;s:25:\"read_private_shop_coupons\";b:1;s:19:\"delete_shop_coupons\";b:1;s:27:\"delete_private_shop_coupons\";b:1;s:29:\"delete_published_shop_coupons\";b:1;s:26:\"delete_others_shop_coupons\";b:1;s:25:\"edit_private_shop_coupons\";b:1;s:27:\"edit_published_shop_coupons\";b:1;s:24:\"manage_shop_coupon_terms\";b:1;s:22:\"edit_shop_coupon_terms\";b:1;s:24:\"delete_shop_coupon_terms\";b:1;s:24:\"assign_shop_coupon_terms\";b:1;}}s:6:\"editor\";a:2:{s:4:\"name\";s:6:\"Editor\";s:12:\"capabilities\";a:34:{s:17:\"moderate_comments\";b:1;s:17:\"manage_categories\";b:1;s:12:\"manage_links\";b:1;s:12:\"upload_files\";b:1;s:15:\"unfiltered_html\";b:1;s:10:\"edit_posts\";b:1;s:17:\"edit_others_posts\";b:1;s:20:\"edit_published_posts\";b:1;s:13:\"publish_posts\";b:1;s:10:\"edit_pages\";b:1;s:4:\"read\";b:1;s:7:\"level_7\";b:1;s:7:\"level_6\";b:1;s:7:\"level_5\";b:1;s:7:\"level_4\";b:1;s:7:\"level_3\";b:1;s:7:\"level_2\";b:1;s:7:\"level_1\";b:1;s:7:\"level_0\";b:1;s:17:\"edit_others_pages\";b:1;s:20:\"edit_published_pages\";b:1;s:13:\"publish_pages\";b:1;s:12:\"delete_pages\";b:1;s:19:\"delete_others_pages\";b:1;s:22:\"delete_published_pages\";b:1;s:12:\"delete_posts\";b:1;s:19:\"delete_others_posts\";b:1;s:22:\"delete_published_posts\";b:1;s:20:\"delete_private_posts\";b:1;s:18:\"edit_private_posts\";b:1;s:18:\"read_private_posts\";b:1;s:20:\"delete_private_pages\";b:1;s:18:\"edit_private_pages\";b:1;s:18:\"read_private_pages\";b:1;}}s:6:\"author\";a:2:{s:4:\"name\";s:6:\"Author\";s:12:\"capabilities\";a:10:{s:12:\"upload_files\";b:1;s:10:\"edit_posts\";b:1;s:20:\"edit_published_posts\";b:1;s:13:\"publish_posts\";b:1;s:4:\"read\";b:1;s:7:\"level_2\";b:1;s:7:\"level_1\";b:1;s:7:\"level_0\";b:1;s:12:\"delete_posts\";b:1;s:22:\"delete_published_posts\";b:1;}}s:11:\"contributor\";a:2:{s:4:\"name\";s:11:\"Contributor\";s:12:\"capabilities\";a:5:{s:10:\"edit_posts\";b:1;s:4:\"read\";b:1;s:7:\"level_1\";b:1;s:7:\"level_0\";b:1;s:12:\"delete_posts\";b:1;}}s:10:\"subscriber\";a:2:{s:4:\"name\";s:10:\"Subscriber\";s:12:\"capabilities\";a:2:{s:4:\"read\";b:1;s:7:\"level_0\";b:1;}}s:8:\"customer\";a:2:{s:4:\"name\";s:8:\"Customer\";s:12:\"capabilities\";a:1:{s:4:\"read\";b:1;}}s:12:\"shop_manager\";a:2:{s:4:\"name\";s:12:\"Shop manager\";s:12:\"capabilities\";a:93:{s:7:\"level_9\";b:1;s:7:\"level_8\";b:1;s:7:\"level_7\";b:1;s:7:\"level_6\";b:1;s:7:\"level_5\";b:1;s:7:\"level_4\";b:1;s:7:\"level_3\";b:1;s:7:\"level_2\";b:1;s:7:\"level_1\";b:1;s:7:\"level_0\";b:1;s:4:\"read\";b:1;s:18:\"read_private_pages\";b:1;s:18:\"read_private_posts\";b:1;s:10:\"edit_posts\";b:1;s:10:\"edit_pages\";b:1;s:20:\"edit_published_posts\";b:1;s:20:\"edit_published_pages\";b:1;s:18:\"edit_private_pages\";b:1;s:18:\"edit_private_posts\";b:1;s:17:\"edit_others_posts\";b:1;s:17:\"edit_others_pages\";b:1;s:13:\"publish_posts\";b:1;s:13:\"publish_pages\";b:1;s:12:\"delete_posts\";b:1;s:12:\"delete_pages\";b:1;s:20:\"delete_private_pages\";b:1;s:20:\"delete_private_posts\";b:1;s:22:\"delete_published_pages\";b:1;s:22:\"delete_published_posts\";b:1;s:19:\"delete_others_posts\";b:1;s:19:\"delete_others_pages\";b:1;s:17:\"manage_categories\";b:1;s:12:\"manage_links\";b:1;s:17:\"moderate_comments\";b:1;s:12:\"upload_files\";b:1;s:6:\"export\";b:1;s:6:\"import\";b:1;s:10:\"list_users\";b:1;s:18:\"edit_theme_options\";b:1;s:18:\"manage_woocommerce\";b:1;s:16:\"create_customers\";b:1;s:24:\"view_woocommerce_reports\";b:1;s:12:\"edit_product\";b:1;s:12:\"read_product\";b:1;s:14:\"delete_product\";b:1;s:13:\"edit_products\";b:1;s:20:\"edit_others_products\";b:1;s:16:\"publish_products\";b:1;s:21:\"read_private_products\";b:1;s:15:\"delete_products\";b:1;s:23:\"delete_private_products\";b:1;s:25:\"delete_published_products\";b:1;s:22:\"delete_others_products\";b:1;s:21:\"edit_private_products\";b:1;s:23:\"edit_published_products\";b:1;s:20:\"manage_product_terms\";b:1;s:18:\"edit_product_terms\";b:1;s:20:\"delete_product_terms\";b:1;s:20:\"assign_product_terms\";b:1;s:15:\"edit_shop_order\";b:1;s:15:\"read_shop_order\";b:1;s:17:\"delete_shop_order\";b:1;s:16:\"edit_shop_orders\";b:1;s:23:\"edit_others_shop_orders\";b:1;s:19:\"publish_shop_orders\";b:1;s:24:\"read_private_shop_orders\";b:1;s:18:\"delete_shop_orders\";b:1;s:26:\"delete_private_shop_orders\";b:1;s:28:\"delete_published_shop_orders\";b:1;s:25:\"delete_others_shop_orders\";b:1;s:24:\"edit_private_shop_orders\";b:1;s:26:\"edit_published_shop_orders\";b:1;s:23:\"manage_shop_order_terms\";b:1;s:21:\"edit_shop_order_terms\";b:1;s:23:\"delete_shop_order_terms\";b:1;s:23:\"assign_shop_order_terms\";b:1;s:16:\"edit_shop_coupon\";b:1;s:16:\"read_shop_coupon\";b:1;s:18:\"delete_shop_coupon\";b:1;s:17:\"edit_shop_coupons\";b:1;s:24:\"edit_others_shop_coupons\";b:1;s:20:\"publish_shop_coupons\";b:1;s:25:\"read_private_shop_coupons\";b:1;s:19:\"delete_shop_coupons\";b:1;s:27:\"delete_private_shop_coupons\";b:1;s:29:\"delete_published_shop_coupons\";b:1;s:26:\"delete_others_shop_coupons\";b:1;s:25:\"edit_private_shop_coupons\";b:1;s:27:\"edit_published_shop_coupons\";b:1;s:24:\"manage_shop_coupon_terms\";b:1;s:22:\"edit_shop_coupon_terms\";b:1;s:24:\"delete_shop_coupon_terms\";b:1;s:24:\"assign_shop_coupon_terms\";b:1;}}}','on'),(104,'fresh_site','0','off'),(105,'user_count','1','off'),(106,'widget_block','a:6:{i:2;a:1:{s:7:\"content\";s:19:\"<!-- wp:search /-->\";}i:3;a:1:{s:7:\"content\";s:154:\"<!-- wp:group --><div class=\"wp-block-group\"><!-- wp:heading --><h2>Recent Posts</h2><!-- /wp:heading --><!-- wp:latest-posts /--></div><!-- /wp:group -->\";}i:4;a:1:{s:7:\"content\";s:227:\"<!-- wp:group --><div class=\"wp-block-group\"><!-- wp:heading --><h2>Recent Comments</h2><!-- /wp:heading --><!-- wp:latest-comments {\"displayAvatar\":false,\"displayDate\":false,\"displayExcerpt\":false} /--></div><!-- /wp:group -->\";}i:5;a:1:{s:7:\"content\";s:146:\"<!-- wp:group --><div class=\"wp-block-group\"><!-- wp:heading --><h2>Archives</h2><!-- /wp:heading --><!-- wp:archives /--></div><!-- /wp:group -->\";}i:6;a:1:{s:7:\"content\";s:150:\"<!-- wp:group --><div class=\"wp-block-group\"><!-- wp:heading --><h2>Categories</h2><!-- /wp:heading --><!-- wp:categories /--></div><!-- /wp:group -->\";}s:12:\"_multiwidget\";i:1;}','auto'),(107,'sidebars_widgets','a:3:{s:19:\"wp_inactive_widgets\";a:5:{i:0;s:7:\"block-2\";i:1;s:7:\"block-3\";i:2;s:7:\"block-4\";i:3;s:7:\"block-5\";i:4;s:7:\"block-6\";}s:12:\"shop-filters\";a:0:{}s:13:\"array_version\";i:3;}','auto'),(108,'widget_pages','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(109,'widget_calendar','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(110,'widget_archives','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(111,'widget_media_audio','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(112,'widget_media_image','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(113,'widget_media_gallery','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(114,'widget_media_video','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(115,'widget_meta','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(116,'widget_search','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(117,'widget_recent-posts','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(118,'widget_recent-comments','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(119,'widget_tag_cloud','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(120,'widget_nav_menu','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(121,'widget_custom_html','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(122,'_transient_wp_core_block_css_files','a:2:{s:7:\"version\";s:5:\"7.1.4\";s:5:\"files\";a:624:{i:0;s:31:\"accordion-heading/style-rtl.css\";i:1;s:35:\"accordion-heading/style-rtl.min.css\";i:2;s:27:\"accordion-heading/style.css\";i:3;s:31:\"accordion-heading/style.min.css\";i:4;s:28:\"accordion-item/style-rtl.css\";i:5;s:32:\"accordion-item/style-rtl.min.css\";i:6;s:24:\"accordion-item/style.css\";i:7;s:28:\"accordion-item/style.min.css\";i:8;s:29:\"accordion-panel/style-rtl.css\";i:9;s:33:\"accordion-panel/style-rtl.min.css\";i:10;s:25:\"accordion-panel/style.css\";i:11;s:29:\"accordion-panel/style.min.css\";i:12;s:23:\"accordion/style-rtl.css\";i:13;s:27:\"accordion/style-rtl.min.css\";i:14;s:19:\"accordion/style.css\";i:15;s:23:\"accordion/style.min.css\";i:16;s:22:\"archives/style-rtl.css\";i:17;s:26:\"archives/style-rtl.min.css\";i:18;s:18:\"archives/style.css\";i:19;s:22:\"archives/style.min.css\";i:20;s:20:\"audio/editor-rtl.css\";i:21;s:24:\"audio/editor-rtl.min.css\";i:22;s:16:\"audio/editor.css\";i:23;s:20:\"audio/editor.min.css\";i:24;s:19:\"audio/style-rtl.css\";i:25;s:23:\"audio/style-rtl.min.css\";i:26;s:15:\"audio/style.css\";i:27;s:19:\"audio/style.min.css\";i:28;s:19:\"audio/theme-rtl.css\";i:29;s:23:\"audio/theme-rtl.min.css\";i:30;s:15:\"audio/theme.css\";i:31;s:19:\"audio/theme.min.css\";i:32;s:21:\"avatar/editor-rtl.css\";i:33;s:25:\"avatar/editor-rtl.min.css\";i:34;s:17:\"avatar/editor.css\";i:35;s:21:\"avatar/editor.min.css\";i:36;s:20:\"avatar/style-rtl.css\";i:37;s:24:\"avatar/style-rtl.min.css\";i:38;s:16:\"avatar/style.css\";i:39;s:20:\"avatar/style.min.css\";i:40;s:25:\"breadcrumbs/style-rtl.css\";i:41;s:29:\"breadcrumbs/style-rtl.min.css\";i:42;s:21:\"breadcrumbs/style.css\";i:43;s:25:\"breadcrumbs/style.min.css\";i:44;s:21:\"button/editor-rtl.css\";i:45;s:25:\"button/editor-rtl.min.css\";i:46;s:17:\"button/editor.css\";i:47;s:21:\"button/editor.min.css\";i:48;s:20:\"button/style-rtl.css\";i:49;s:24:\"button/style-rtl.min.css\";i:50;s:16:\"button/style.css\";i:51;s:20:\"button/style.min.css\";i:52;s:22:\"buttons/editor-rtl.css\";i:53;s:26:\"buttons/editor-rtl.min.css\";i:54;s:18:\"buttons/editor.css\";i:55;s:22:\"buttons/editor.min.css\";i:56;s:21:\"buttons/style-rtl.css\";i:57;s:25:\"buttons/style-rtl.min.css\";i:58;s:17:\"buttons/style.css\";i:59;s:21:\"buttons/style.min.css\";i:60;s:22:\"calendar/style-rtl.css\";i:61;s:26:\"calendar/style-rtl.min.css\";i:62;s:18:\"calendar/style.css\";i:63;s:22:\"calendar/style.min.css\";i:64;s:25:\"categories/editor-rtl.css\";i:65;s:29:\"categories/editor-rtl.min.css\";i:66;s:21:\"categories/editor.css\";i:67;s:25:\"categories/editor.min.css\";i:68;s:24:\"categories/style-rtl.css\";i:69;s:28:\"categories/style-rtl.min.css\";i:70;s:20:\"categories/style.css\";i:71;s:24:\"categories/style.min.css\";i:72;s:19:\"code/editor-rtl.css\";i:73;s:23:\"code/editor-rtl.min.css\";i:74;s:15:\"code/editor.css\";i:75;s:19:\"code/editor.min.css\";i:76;s:18:\"code/style-rtl.css\";i:77;s:22:\"code/style-rtl.min.css\";i:78;s:14:\"code/style.css\";i:79;s:18:\"code/style.min.css\";i:80;s:18:\"code/theme-rtl.css\";i:81;s:22:\"code/theme-rtl.min.css\";i:82;s:14:\"code/theme.css\";i:83;s:18:\"code/theme.min.css\";i:84;s:22:\"columns/editor-rtl.css\";i:85;s:26:\"columns/editor-rtl.min.css\";i:86;s:18:\"columns/editor.css\";i:87;s:22:\"columns/editor.min.css\";i:88;s:21:\"columns/style-rtl.css\";i:89;s:25:\"columns/style-rtl.min.css\";i:90;s:17:\"columns/style.css\";i:91;s:21:\"columns/style.min.css\";i:92;s:33:\"comment-author-name/style-rtl.css\";i:93;s:37:\"comment-author-name/style-rtl.min.css\";i:94;s:29:\"comment-author-name/style.css\";i:95;s:33:\"comment-author-name/style.min.css\";i:96;s:29:\"comment-content/style-rtl.css\";i:97;s:33:\"comment-content/style-rtl.min.css\";i:98;s:25:\"comment-content/style.css\";i:99;s:29:\"comment-content/style.min.css\";i:100;s:26:\"comment-date/style-rtl.css\";i:101;s:30:\"comment-date/style-rtl.min.css\";i:102;s:22:\"comment-date/style.css\";i:103;s:26:\"comment-date/style.min.css\";i:104;s:31:\"comment-edit-link/style-rtl.css\";i:105;s:35:\"comment-edit-link/style-rtl.min.css\";i:106;s:27:\"comment-edit-link/style.css\";i:107;s:31:\"comment-edit-link/style.min.css\";i:108;s:32:\"comment-reply-link/style-rtl.css\";i:109;s:36:\"comment-reply-link/style-rtl.min.css\";i:110;s:28:\"comment-reply-link/style.css\";i:111;s:32:\"comment-reply-link/style.min.css\";i:112;s:30:\"comment-template/style-rtl.css\";i:113;s:34:\"comment-template/style-rtl.min.css\";i:114;s:26:\"comment-template/style.css\";i:115;s:30:\"comment-template/style.min.css\";i:116;s:42:\"comments-pagination-numbers/editor-rtl.css\";i:117;s:46:\"comments-pagination-numbers/editor-rtl.min.css\";i:118;s:38:\"comments-pagination-numbers/editor.css\";i:119;s:42:\"comments-pagination-numbers/editor.min.css\";i:120;s:34:\"comments-pagination/editor-rtl.css\";i:121;s:38:\"comments-pagination/editor-rtl.min.css\";i:122;s:30:\"comments-pagination/editor.css\";i:123;s:34:\"comments-pagination/editor.min.css\";i:124;s:33:\"comments-pagination/style-rtl.css\";i:125;s:37:\"comments-pagination/style-rtl.min.css\";i:126;s:29:\"comments-pagination/style.css\";i:127;s:33:\"comments-pagination/style.min.css\";i:128;s:29:\"comments-title/editor-rtl.css\";i:129;s:33:\"comments-title/editor-rtl.min.css\";i:130;s:25:\"comments-title/editor.css\";i:131;s:29:\"comments-title/editor.min.css\";i:132;s:23:\"comments/editor-rtl.css\";i:133;s:27:\"comments/editor-rtl.min.css\";i:134;s:19:\"comments/editor.css\";i:135;s:23:\"comments/editor.min.css\";i:136;s:22:\"comments/style-rtl.css\";i:137;s:26:\"comments/style-rtl.min.css\";i:138;s:18:\"comments/style.css\";i:139;s:22:\"comments/style.min.css\";i:140;s:20:\"cover/editor-rtl.css\";i:141;s:24:\"cover/editor-rtl.min.css\";i:142;s:16:\"cover/editor.css\";i:143;s:20:\"cover/editor.min.css\";i:144;s:19:\"cover/style-rtl.css\";i:145;s:23:\"cover/style-rtl.min.css\";i:146;s:15:\"cover/style.css\";i:147;s:19:\"cover/style.min.css\";i:148;s:22:\"details/editor-rtl.css\";i:149;s:26:\"details/editor-rtl.min.css\";i:150;s:18:\"details/editor.css\";i:151;s:22:\"details/editor.min.css\";i:152;s:21:\"details/style-rtl.css\";i:153;s:25:\"details/style-rtl.min.css\";i:154;s:17:\"details/style.css\";i:155;s:21:\"details/style.min.css\";i:156;s:20:\"embed/editor-rtl.css\";i:157;s:24:\"embed/editor-rtl.min.css\";i:158;s:16:\"embed/editor.css\";i:159;s:20:\"embed/editor.min.css\";i:160;s:19:\"embed/style-rtl.css\";i:161;s:23:\"embed/style-rtl.min.css\";i:162;s:15:\"embed/style.css\";i:163;s:19:\"embed/style.min.css\";i:164;s:19:\"embed/theme-rtl.css\";i:165;s:23:\"embed/theme-rtl.min.css\";i:166;s:15:\"embed/theme.css\";i:167;s:19:\"embed/theme.min.css\";i:168;s:19:\"file/editor-rtl.css\";i:169;s:23:\"file/editor-rtl.min.css\";i:170;s:15:\"file/editor.css\";i:171;s:19:\"file/editor.min.css\";i:172;s:18:\"file/style-rtl.css\";i:173;s:22:\"file/style-rtl.min.css\";i:174;s:14:\"file/style.css\";i:175;s:18:\"file/style.min.css\";i:176;s:23:\"footnotes/style-rtl.css\";i:177;s:27:\"footnotes/style-rtl.min.css\";i:178;s:19:\"footnotes/style.css\";i:179;s:23:\"footnotes/style.min.css\";i:180;s:23:\"freeform/editor-rtl.css\";i:181;s:27:\"freeform/editor-rtl.min.css\";i:182;s:19:\"freeform/editor.css\";i:183;s:23:\"freeform/editor.min.css\";i:184;s:22:\"gallery/editor-rtl.css\";i:185;s:26:\"gallery/editor-rtl.min.css\";i:186;s:18:\"gallery/editor.css\";i:187;s:22:\"gallery/editor.min.css\";i:188;s:21:\"gallery/style-rtl.css\";i:189;s:25:\"gallery/style-rtl.min.css\";i:190;s:17:\"gallery/style.css\";i:191;s:21:\"gallery/style.min.css\";i:192;s:21:\"gallery/theme-rtl.css\";i:193;s:25:\"gallery/theme-rtl.min.css\";i:194;s:17:\"gallery/theme.css\";i:195;s:21:\"gallery/theme.min.css\";i:196;s:20:\"group/editor-rtl.css\";i:197;s:24:\"group/editor-rtl.min.css\";i:198;s:16:\"group/editor.css\";i:199;s:20:\"group/editor.min.css\";i:200;s:19:\"group/style-rtl.css\";i:201;s:23:\"group/style-rtl.min.css\";i:202;s:15:\"group/style.css\";i:203;s:19:\"group/style.min.css\";i:204;s:19:\"group/theme-rtl.css\";i:205;s:23:\"group/theme-rtl.min.css\";i:206;s:15:\"group/theme.css\";i:207;s:19:\"group/theme.min.css\";i:208;s:21:\"heading/style-rtl.css\";i:209;s:25:\"heading/style-rtl.min.css\";i:210;s:17:\"heading/style.css\";i:211;s:21:\"heading/style.min.css\";i:212;s:19:\"html/editor-rtl.css\";i:213;s:23:\"html/editor-rtl.min.css\";i:214;s:15:\"html/editor.css\";i:215;s:19:\"html/editor.min.css\";i:216;s:19:\"icon/editor-rtl.css\";i:217;s:23:\"icon/editor-rtl.min.css\";i:218;s:15:\"icon/editor.css\";i:219;s:19:\"icon/editor.min.css\";i:220;s:18:\"icon/style-rtl.css\";i:221;s:22:\"icon/style-rtl.min.css\";i:222;s:14:\"icon/style.css\";i:223;s:18:\"icon/style.min.css\";i:224;s:20:\"image/editor-rtl.css\";i:225;s:24:\"image/editor-rtl.min.css\";i:226;s:16:\"image/editor.css\";i:227;s:20:\"image/editor.min.css\";i:228;s:19:\"image/style-rtl.css\";i:229;s:23:\"image/style-rtl.min.css\";i:230;s:15:\"image/style.css\";i:231;s:19:\"image/style.min.css\";i:232;s:19:\"image/theme-rtl.css\";i:233;s:23:\"image/theme-rtl.min.css\";i:234;s:15:\"image/theme.css\";i:235;s:19:\"image/theme.min.css\";i:236;s:29:\"latest-comments/style-rtl.css\";i:237;s:33:\"latest-comments/style-rtl.min.css\";i:238;s:25:\"latest-comments/style.css\";i:239;s:29:\"latest-comments/style.min.css\";i:240;s:27:\"latest-posts/editor-rtl.css\";i:241;s:31:\"latest-posts/editor-rtl.min.css\";i:242;s:23:\"latest-posts/editor.css\";i:243;s:27:\"latest-posts/editor.min.css\";i:244;s:26:\"latest-posts/style-rtl.css\";i:245;s:30:\"latest-posts/style-rtl.min.css\";i:246;s:22:\"latest-posts/style.css\";i:247;s:26:\"latest-posts/style.min.css\";i:248;s:18:\"list/style-rtl.css\";i:249;s:22:\"list/style-rtl.min.css\";i:250;s:14:\"list/style.css\";i:251;s:18:\"list/style.min.css\";i:252;s:22:\"loginout/style-rtl.css\";i:253;s:26:\"loginout/style-rtl.min.css\";i:254;s:18:\"loginout/style.css\";i:255;s:22:\"loginout/style.min.css\";i:256;s:19:\"math/editor-rtl.css\";i:257;s:23:\"math/editor-rtl.min.css\";i:258;s:15:\"math/editor.css\";i:259;s:19:\"math/editor.min.css\";i:260;s:18:\"math/style-rtl.css\";i:261;s:22:\"math/style-rtl.min.css\";i:262;s:14:\"math/style.css\";i:263;s:18:\"math/style.min.css\";i:264;s:25:\"media-text/editor-rtl.css\";i:265;s:29:\"media-text/editor-rtl.min.css\";i:266;s:21:\"media-text/editor.css\";i:267;s:25:\"media-text/editor.min.css\";i:268;s:24:\"media-text/style-rtl.css\";i:269;s:28:\"media-text/style-rtl.min.css\";i:270;s:20:\"media-text/style.css\";i:271;s:24:\"media-text/style.min.css\";i:272;s:19:\"more/editor-rtl.css\";i:273;s:23:\"more/editor-rtl.min.css\";i:274;s:15:\"more/editor.css\";i:275;s:19:\"more/editor.min.css\";i:276;s:30:\"navigation-link/editor-rtl.css\";i:277;s:34:\"navigation-link/editor-rtl.min.css\";i:278;s:26:\"navigation-link/editor.css\";i:279;s:30:\"navigation-link/editor.min.css\";i:280;s:29:\"navigation-link/style-rtl.css\";i:281;s:33:\"navigation-link/style-rtl.min.css\";i:282;s:25:\"navigation-link/style.css\";i:283;s:29:\"navigation-link/style.min.css\";i:284;s:38:\"navigation-overlay-close/style-rtl.css\";i:285;s:42:\"navigation-overlay-close/style-rtl.min.css\";i:286;s:34:\"navigation-overlay-close/style.css\";i:287;s:38:\"navigation-overlay-close/style.min.css\";i:288;s:33:\"navigation-submenu/editor-rtl.css\";i:289;s:37:\"navigation-submenu/editor-rtl.min.css\";i:290;s:29:\"navigation-submenu/editor.css\";i:291;s:33:\"navigation-submenu/editor.min.css\";i:292;s:25:\"navigation/editor-rtl.css\";i:293;s:29:\"navigation/editor-rtl.min.css\";i:294;s:21:\"navigation/editor.css\";i:295;s:25:\"navigation/editor.min.css\";i:296;s:24:\"navigation/style-rtl.css\";i:297;s:28:\"navigation/style-rtl.min.css\";i:298;s:20:\"navigation/style.css\";i:299;s:24:\"navigation/style.min.css\";i:300;s:23:\"nextpage/editor-rtl.css\";i:301;s:27:\"nextpage/editor-rtl.min.css\";i:302;s:19:\"nextpage/editor.css\";i:303;s:23:\"nextpage/editor.min.css\";i:304;s:24:\"page-list/editor-rtl.css\";i:305;s:28:\"page-list/editor-rtl.min.css\";i:306;s:20:\"page-list/editor.css\";i:307;s:24:\"page-list/editor.min.css\";i:308;s:23:\"page-list/style-rtl.css\";i:309;s:27:\"page-list/style-rtl.min.css\";i:310;s:19:\"page-list/style.css\";i:311;s:23:\"page-list/style.min.css\";i:312;s:24:\"paragraph/editor-rtl.css\";i:313;s:28:\"paragraph/editor-rtl.min.css\";i:314;s:20:\"paragraph/editor.css\";i:315;s:24:\"paragraph/editor.min.css\";i:316;s:23:\"paragraph/style-rtl.css\";i:317;s:27:\"paragraph/style-rtl.min.css\";i:318;s:19:\"paragraph/style.css\";i:319;s:23:\"paragraph/style.min.css\";i:320;s:28:\"playlist-track/style-rtl.css\";i:321;s:32:\"playlist-track/style-rtl.min.css\";i:322;s:24:\"playlist-track/style.css\";i:323;s:28:\"playlist-track/style.min.css\";i:324;s:23:\"playlist/editor-rtl.css\";i:325;s:27:\"playlist/editor-rtl.min.css\";i:326;s:19:\"playlist/editor.css\";i:327;s:23:\"playlist/editor.min.css\";i:328;s:22:\"playlist/style-rtl.css\";i:329;s:26:\"playlist/style-rtl.min.css\";i:330;s:18:\"playlist/style.css\";i:331;s:22:\"playlist/style.min.css\";i:332;s:35:\"post-author-biography/style-rtl.css\";i:333;s:39:\"post-author-biography/style-rtl.min.css\";i:334;s:31:\"post-author-biography/style.css\";i:335;s:35:\"post-author-biography/style.min.css\";i:336;s:30:\"post-author-name/style-rtl.css\";i:337;s:34:\"post-author-name/style-rtl.min.css\";i:338;s:26:\"post-author-name/style.css\";i:339;s:30:\"post-author-name/style.min.css\";i:340;s:26:\"post-author/editor-rtl.css\";i:341;s:30:\"post-author/editor-rtl.min.css\";i:342;s:22:\"post-author/editor.css\";i:343;s:26:\"post-author/editor.min.css\";i:344;s:25:\"post-author/style-rtl.css\";i:345;s:29:\"post-author/style-rtl.min.css\";i:346;s:21:\"post-author/style.css\";i:347;s:25:\"post-author/style.min.css\";i:348;s:33:\"post-comments-count/style-rtl.css\";i:349;s:37:\"post-comments-count/style-rtl.min.css\";i:350;s:29:\"post-comments-count/style.css\";i:351;s:33:\"post-comments-count/style.min.css\";i:352;s:33:\"post-comments-form/editor-rtl.css\";i:353;s:37:\"post-comments-form/editor-rtl.min.css\";i:354;s:29:\"post-comments-form/editor.css\";i:355;s:33:\"post-comments-form/editor.min.css\";i:356;s:32:\"post-comments-form/style-rtl.css\";i:357;s:36:\"post-comments-form/style-rtl.min.css\";i:358;s:28:\"post-comments-form/style.css\";i:359;s:32:\"post-comments-form/style.min.css\";i:360;s:32:\"post-comments-link/style-rtl.css\";i:361;s:36:\"post-comments-link/style-rtl.min.css\";i:362;s:28:\"post-comments-link/style.css\";i:363;s:32:\"post-comments-link/style.min.css\";i:364;s:26:\"post-content/style-rtl.css\";i:365;s:30:\"post-content/style-rtl.min.css\";i:366;s:22:\"post-content/style.css\";i:367;s:26:\"post-content/style.min.css\";i:368;s:23:\"post-date/style-rtl.css\";i:369;s:27:\"post-date/style-rtl.min.css\";i:370;s:19:\"post-date/style.css\";i:371;s:23:\"post-date/style.min.css\";i:372;s:27:\"post-excerpt/editor-rtl.css\";i:373;s:31:\"post-excerpt/editor-rtl.min.css\";i:374;s:23:\"post-excerpt/editor.css\";i:375;s:27:\"post-excerpt/editor.min.css\";i:376;s:26:\"post-excerpt/style-rtl.css\";i:377;s:30:\"post-excerpt/style-rtl.min.css\";i:378;s:22:\"post-excerpt/style.css\";i:379;s:26:\"post-excerpt/style.min.css\";i:380;s:34:\"post-featured-image/editor-rtl.css\";i:381;s:38:\"post-featured-image/editor-rtl.min.css\";i:382;s:30:\"post-featured-image/editor.css\";i:383;s:34:\"post-featured-image/editor.min.css\";i:384;s:33:\"post-featured-image/style-rtl.css\";i:385;s:37:\"post-featured-image/style-rtl.min.css\";i:386;s:29:\"post-featured-image/style.css\";i:387;s:33:\"post-featured-image/style.min.css\";i:388;s:34:\"post-navigation-link/style-rtl.css\";i:389;s:38:\"post-navigation-link/style-rtl.min.css\";i:390;s:30:\"post-navigation-link/style.css\";i:391;s:34:\"post-navigation-link/style.min.css\";i:392;s:27:\"post-template/style-rtl.css\";i:393;s:31:\"post-template/style-rtl.min.css\";i:394;s:23:\"post-template/style.css\";i:395;s:27:\"post-template/style.min.css\";i:396;s:24:\"post-terms/style-rtl.css\";i:397;s:28:\"post-terms/style-rtl.min.css\";i:398;s:20:\"post-terms/style.css\";i:399;s:24:\"post-terms/style.min.css\";i:400;s:31:\"post-time-to-read/style-rtl.css\";i:401;s:35:\"post-time-to-read/style-rtl.min.css\";i:402;s:27:\"post-time-to-read/style.css\";i:403;s:31:\"post-time-to-read/style.min.css\";i:404;s:24:\"post-title/style-rtl.css\";i:405;s:28:\"post-title/style-rtl.min.css\";i:406;s:20:\"post-title/style.css\";i:407;s:24:\"post-title/style.min.css\";i:408;s:26:\"preformatted/style-rtl.css\";i:409;s:30:\"preformatted/style-rtl.min.css\";i:410;s:22:\"preformatted/style.css\";i:411;s:26:\"preformatted/style.min.css\";i:412;s:24:\"pullquote/editor-rtl.css\";i:413;s:28:\"pullquote/editor-rtl.min.css\";i:414;s:20:\"pullquote/editor.css\";i:415;s:24:\"pullquote/editor.min.css\";i:416;s:23:\"pullquote/style-rtl.css\";i:417;s:27:\"pullquote/style-rtl.min.css\";i:418;s:19:\"pullquote/style.css\";i:419;s:23:\"pullquote/style.min.css\";i:420;s:23:\"pullquote/theme-rtl.css\";i:421;s:27:\"pullquote/theme-rtl.min.css\";i:422;s:19:\"pullquote/theme.css\";i:423;s:23:\"pullquote/theme.min.css\";i:424;s:39:\"query-pagination-numbers/editor-rtl.css\";i:425;s:43:\"query-pagination-numbers/editor-rtl.min.css\";i:426;s:35:\"query-pagination-numbers/editor.css\";i:427;s:39:\"query-pagination-numbers/editor.min.css\";i:428;s:31:\"query-pagination/editor-rtl.css\";i:429;s:35:\"query-pagination/editor-rtl.min.css\";i:430;s:27:\"query-pagination/editor.css\";i:431;s:31:\"query-pagination/editor.min.css\";i:432;s:30:\"query-pagination/style-rtl.css\";i:433;s:34:\"query-pagination/style-rtl.min.css\";i:434;s:26:\"query-pagination/style.css\";i:435;s:30:\"query-pagination/style.min.css\";i:436;s:25:\"query-title/style-rtl.css\";i:437;s:29:\"query-title/style-rtl.min.css\";i:438;s:21:\"query-title/style.css\";i:439;s:25:\"query-title/style.min.css\";i:440;s:25:\"query-total/style-rtl.css\";i:441;s:29:\"query-total/style-rtl.min.css\";i:442;s:21:\"query-total/style.css\";i:443;s:25:\"query-total/style.min.css\";i:444;s:20:\"query/editor-rtl.css\";i:445;s:24:\"query/editor-rtl.min.css\";i:446;s:16:\"query/editor.css\";i:447;s:20:\"query/editor.min.css\";i:448;s:19:\"quote/style-rtl.css\";i:449;s:23:\"quote/style-rtl.min.css\";i:450;s:15:\"quote/style.css\";i:451;s:19:\"quote/style.min.css\";i:452;s:19:\"quote/theme-rtl.css\";i:453;s:23:\"quote/theme-rtl.min.css\";i:454;s:15:\"quote/theme.css\";i:455;s:19:\"quote/theme.min.css\";i:456;s:23:\"read-more/style-rtl.css\";i:457;s:27:\"read-more/style-rtl.min.css\";i:458;s:19:\"read-more/style.css\";i:459;s:23:\"read-more/style.min.css\";i:460;s:18:\"rss/editor-rtl.css\";i:461;s:22:\"rss/editor-rtl.min.css\";i:462;s:14:\"rss/editor.css\";i:463;s:18:\"rss/editor.min.css\";i:464;s:17:\"rss/style-rtl.css\";i:465;s:21:\"rss/style-rtl.min.css\";i:466;s:13:\"rss/style.css\";i:467;s:17:\"rss/style.min.css\";i:468;s:21:\"search/editor-rtl.css\";i:469;s:25:\"search/editor-rtl.min.css\";i:470;s:17:\"search/editor.css\";i:471;s:21:\"search/editor.min.css\";i:472;s:20:\"search/style-rtl.css\";i:473;s:24:\"search/style-rtl.min.css\";i:474;s:16:\"search/style.css\";i:475;s:20:\"search/style.min.css\";i:476;s:20:\"search/theme-rtl.css\";i:477;s:24:\"search/theme-rtl.min.css\";i:478;s:16:\"search/theme.css\";i:479;s:20:\"search/theme.min.css\";i:480;s:24:\"separator/editor-rtl.css\";i:481;s:28:\"separator/editor-rtl.min.css\";i:482;s:20:\"separator/editor.css\";i:483;s:24:\"separator/editor.min.css\";i:484;s:23:\"separator/style-rtl.css\";i:485;s:27:\"separator/style-rtl.min.css\";i:486;s:19:\"separator/style.css\";i:487;s:23:\"separator/style.min.css\";i:488;s:23:\"separator/theme-rtl.css\";i:489;s:27:\"separator/theme-rtl.min.css\";i:490;s:19:\"separator/theme.css\";i:491;s:23:\"separator/theme.min.css\";i:492;s:24:\"shortcode/editor-rtl.css\";i:493;s:28:\"shortcode/editor-rtl.min.css\";i:494;s:20:\"shortcode/editor.css\";i:495;s:24:\"shortcode/editor.min.css\";i:496;s:24:\"site-logo/editor-rtl.css\";i:497;s:28:\"site-logo/editor-rtl.min.css\";i:498;s:20:\"site-logo/editor.css\";i:499;s:24:\"site-logo/editor.min.css\";i:500;s:23:\"site-logo/style-rtl.css\";i:501;s:27:\"site-logo/style-rtl.min.css\";i:502;s:19:\"site-logo/style.css\";i:503;s:23:\"site-logo/style.min.css\";i:504;s:27:\"site-tagline/editor-rtl.css\";i:505;s:31:\"site-tagline/editor-rtl.min.css\";i:506;s:23:\"site-tagline/editor.css\";i:507;s:27:\"site-tagline/editor.min.css\";i:508;s:26:\"site-tagline/style-rtl.css\";i:509;s:30:\"site-tagline/style-rtl.min.css\";i:510;s:22:\"site-tagline/style.css\";i:511;s:26:\"site-tagline/style.min.css\";i:512;s:25:\"site-title/editor-rtl.css\";i:513;s:29:\"site-title/editor-rtl.min.css\";i:514;s:21:\"site-title/editor.css\";i:515;s:25:\"site-title/editor.min.css\";i:516;s:24:\"site-title/style-rtl.css\";i:517;s:28:\"site-title/style-rtl.min.css\";i:518;s:20:\"site-title/style.css\";i:519;s:24:\"site-title/style.min.css\";i:520;s:26:\"social-link/editor-rtl.css\";i:521;s:30:\"social-link/editor-rtl.min.css\";i:522;s:22:\"social-link/editor.css\";i:523;s:26:\"social-link/editor.min.css\";i:524;s:27:\"social-links/editor-rtl.css\";i:525;s:31:\"social-links/editor-rtl.min.css\";i:526;s:23:\"social-links/editor.css\";i:527;s:27:\"social-links/editor.min.css\";i:528;s:26:\"social-links/style-rtl.css\";i:529;s:30:\"social-links/style-rtl.min.css\";i:530;s:22:\"social-links/style.css\";i:531;s:26:\"social-links/style.min.css\";i:532;s:21:\"spacer/editor-rtl.css\";i:533;s:25:\"spacer/editor-rtl.min.css\";i:534;s:17:\"spacer/editor.css\";i:535;s:21:\"spacer/editor.min.css\";i:536;s:20:\"spacer/style-rtl.css\";i:537;s:24:\"spacer/style-rtl.min.css\";i:538;s:16:\"spacer/style.css\";i:539;s:20:\"spacer/style.min.css\";i:540;s:23:\"tab-list/editor-rtl.css\";i:541;s:27:\"tab-list/editor-rtl.min.css\";i:542;s:19:\"tab-list/editor.css\";i:543;s:23:\"tab-list/editor.min.css\";i:544;s:22:\"tab-list/style-rtl.css\";i:545;s:26:\"tab-list/style-rtl.min.css\";i:546;s:18:\"tab-list/style.css\";i:547;s:22:\"tab-list/style.min.css\";i:548;s:23:\"tab-panel/style-rtl.css\";i:549;s:27:\"tab-panel/style-rtl.min.css\";i:550;s:19:\"tab-panel/style.css\";i:551;s:23:\"tab-panel/style.min.css\";i:552;s:20:\"table/editor-rtl.css\";i:553;s:24:\"table/editor-rtl.min.css\";i:554;s:16:\"table/editor.css\";i:555;s:20:\"table/editor.min.css\";i:556;s:19:\"table/style-rtl.css\";i:557;s:23:\"table/style-rtl.min.css\";i:558;s:15:\"table/style.css\";i:559;s:19:\"table/style.min.css\";i:560;s:19:\"table/theme-rtl.css\";i:561;s:23:\"table/theme-rtl.min.css\";i:562;s:15:\"table/theme.css\";i:563;s:19:\"table/theme.min.css\";i:564;s:18:\"tabs/style-rtl.css\";i:565;s:22:\"tabs/style-rtl.min.css\";i:566;s:14:\"tabs/style.css\";i:567;s:18:\"tabs/style.min.css\";i:568;s:23:\"tag-cloud/style-rtl.css\";i:569;s:27:\"tag-cloud/style-rtl.min.css\";i:570;s:19:\"tag-cloud/style.css\";i:571;s:23:\"tag-cloud/style.min.css\";i:572;s:28:\"template-part/editor-rtl.css\";i:573;s:32:\"template-part/editor-rtl.min.css\";i:574;s:24:\"template-part/editor.css\";i:575;s:28:\"template-part/editor.min.css\";i:576;s:27:\"template-part/theme-rtl.css\";i:577;s:31:\"template-part/theme-rtl.min.css\";i:578;s:23:\"template-part/theme.css\";i:579;s:27:\"template-part/theme.min.css\";i:580;s:24:\"term-count/style-rtl.css\";i:581;s:28:\"term-count/style-rtl.min.css\";i:582;s:20:\"term-count/style.css\";i:583;s:24:\"term-count/style.min.css\";i:584;s:30:\"term-description/style-rtl.css\";i:585;s:34:\"term-description/style-rtl.min.css\";i:586;s:26:\"term-description/style.css\";i:587;s:30:\"term-description/style.min.css\";i:588;s:23:\"term-name/style-rtl.css\";i:589;s:27:\"term-name/style-rtl.min.css\";i:590;s:19:\"term-name/style.css\";i:591;s:23:\"term-name/style.min.css\";i:592;s:28:\"term-template/editor-rtl.css\";i:593;s:32:\"term-template/editor-rtl.min.css\";i:594;s:24:\"term-template/editor.css\";i:595;s:28:\"term-template/editor.min.css\";i:596;s:27:\"term-template/style-rtl.css\";i:597;s:31:\"term-template/style-rtl.min.css\";i:598;s:23:\"term-template/style.css\";i:599;s:27:\"term-template/style.min.css\";i:600;s:27:\"text-columns/editor-rtl.css\";i:601;s:31:\"text-columns/editor-rtl.min.css\";i:602;s:23:\"text-columns/editor.css\";i:603;s:27:\"text-columns/editor.min.css\";i:604;s:26:\"text-columns/style-rtl.css\";i:605;s:30:\"text-columns/style-rtl.min.css\";i:606;s:22:\"text-columns/style.css\";i:607;s:26:\"text-columns/style.min.css\";i:608;s:19:\"verse/style-rtl.css\";i:609;s:23:\"verse/style-rtl.min.css\";i:610;s:15:\"verse/style.css\";i:611;s:19:\"verse/style.min.css\";i:612;s:20:\"video/editor-rtl.css\";i:613;s:24:\"video/editor-rtl.min.css\";i:614;s:16:\"video/editor.css\";i:615;s:20:\"video/editor.min.css\";i:616;s:19:\"video/style-rtl.css\";i:617;s:23:\"video/style-rtl.min.css\";i:618;s:15:\"video/style.css\";i:619;s:19:\"video/style.min.css\";i:620;s:19:\"video/theme-rtl.css\";i:621;s:23:\"video/theme-rtl.min.css\";i:622;s:15:\"video/theme.css\";i:623;s:19:\"video/theme.min.css\";}}','on'),(319,'woocommerce_onboarding_profile','a:1:{s:7:\"skipped\";b:1;}','auto'),(322,'action_scheduler_lock_async-request-runner','6aff2951e7fb43.31764175|1795107213','no'),(323,'woocommerce_admin_notices','a:0:{}','auto'),(324,'woocommerce_maxmind_geolocation_settings','a:1:{s:15:\"database_prefix\";s:32:\"2miz2UBwuGSk6HlHufaS6vPl9HSwmIma\";}','on'),(325,'_transient_woocommerce_webhook_ids_status_active','a:0:{}','on'),(326,'widget_woocommerce_widget_cart','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(327,'widget_woocommerce_layered_nav_filters','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(328,'widget_woocommerce_layered_nav','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(329,'widget_woocommerce_price_filter','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(330,'widget_woocommerce_product_categories','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(331,'widget_woocommerce_product_search','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(332,'widget_woocommerce_product_tag_cloud','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(333,'widget_woocommerce_products','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(334,'widget_woocommerce_recently_viewed_products','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(335,'widget_woocommerce_top_rated_products','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(336,'widget_woocommerce_recent_reviews','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(337,'widget_woocommerce_rating_filter','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(338,'widget_wc_brands_brand_description','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(339,'widget_woocommerce_brand_nav','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(340,'widget_wc_brands_brand_thumbnails','a:1:{s:12:\"_multiwidget\";i:1;}','auto'),(341,'_transient_woocommerce_product_task_has_product_transient','yes','on'),(342,'_transient_wc_attribute_taxonomies','a:0:{}','on'),(570,'_transient_woocommerce_reports-transient-version','1795107268.820054','on'),(568,'_transient_timeout_blc_rl_booking_45229b29e1710bb5dbf57f9a888d927c','1795107772','off'),(509,'woocommerce_cod_settings','a:6:{s:7:\"enabled\";s:3:\"yes\";s:5:\"title\";s:16:\"Cash on delivery\";s:11:\"description\";s:57:\"Pay with cash or card when your plastic-free box arrives.\";s:12:\"instructions\";s:65:\"Please have the order total ready when your Brimloop box arrives.\";s:18:\"enable_for_methods\";a:0:{}s:18:\"enable_for_virtual\";s:3:\"yes\";}','auto'),(510,'woocommerce_bacs_settings','a:4:{s:7:\"enabled\";s:3:\"yes\";s:5:\"title\";s:20:\"Direct bank transfer\";s:11:\"description\";s:129:\"Pay straight from your bank account. Use your order number as the payment reference; we ship your refills once the money arrives.\";s:12:\"instructions\";s:100:\"Use your order number as the payment reference. We ship your refills as soon as the transfer clears.\";}','auto'),(347,'woocommerce_catalog_rows','4','auto'),(348,'woocommerce_catalog_columns','3','auto'),(349,'woocommerce_maybe_regenerate_images_hash','580071c9ca8004494383d30df1525c25','auto'),(351,'wc_variation_gallery_migration_completed_at','1794730107','auto'),(368,'bl_scent_children','a:0:{}','auto'),(352,'jetpack_options','a:1:{s:14:\"last_heartbeat\";i:1795106799;}','auto'),(370,'_transient_product-transient-version','1795107072.238713','on'),(371,'woocommerce_task_list_tracked_completed_tasks','a:1:{i:0;s:8:\"products\";}','auto'),(355,'_site_transient_timeout_woocommerce_blocks_patterns','1797322107','off'),(356,'_site_transient_woocommerce_blocks_patterns','a:2:{s:7:\"version\";s:6:\"11.3.0\";s:8:\"patterns\";a:21:{i:0;a:10:{s:5:\"title\";s:23:\"Coming Soon Entire Site\";s:4:\"slug\";s:35:\"woocommerce/coming-soon-entire-site\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:0:\"\";s:8:\"inserter\";s:5:\"false\";s:13:\"templateTypes\";s:0:\"\";s:6:\"source\";s:27:\"coming-soon-entire-site.php\";}i:1;a:10:{s:5:\"title\";s:22:\"Coming Soon Store Only\";s:4:\"slug\";s:34:\"woocommerce/coming-soon-store-only\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:0:\"\";s:8:\"inserter\";s:5:\"false\";s:13:\"templateTypes\";s:0:\"\";s:6:\"source\";s:26:\"coming-soon-store-only.php\";}i:2;a:10:{s:5:\"title\";s:11:\"Coming Soon\";s:4:\"slug\";s:23:\"woocommerce/coming-soon\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:0:\"\";s:8:\"inserter\";s:5:\"false\";s:13:\"templateTypes\";s:0:\"\";s:6:\"source\";s:15:\"coming-soon.php\";}i:3;a:10:{s:5:\"title\";s:12:\"Large Footer\";s:4:\"slug\";s:31:\"woocommerce-blocks/footer-large\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:25:\"core/template-part/footer\";s:8:\"inserter\";s:0:\"\";s:13:\"templateTypes\";s:0:\"\";s:6:\"source\";s:16:\"footer-large.php\";}i:4;a:10:{s:5:\"title\";s:23:\"Footer with Simple Menu\";s:4:\"slug\";s:37:\"woocommerce-blocks/footer-simple-menu\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:25:\"core/template-part/footer\";s:8:\"inserter\";s:0:\"\";s:13:\"templateTypes\";s:0:\"\";s:6:\"source\";s:22:\"footer-simple-menu.php\";}i:5;a:10:{s:5:\"title\";s:19:\"Footer with 3 Menus\";s:4:\"slug\";s:38:\"woocommerce-blocks/footer-with-3-menus\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:25:\"core/template-part/footer\";s:8:\"inserter\";s:0:\"\";s:13:\"templateTypes\";s:0:\"\";s:6:\"source\";s:23:\"footer-with-3-menus.php\";}i:6;a:10:{s:5:\"title\";s:20:\"Centered Header Menu\";s:4:\"slug\";s:39:\"woocommerce-blocks/header-centered-menu\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:25:\"core/template-part/header\";s:8:\"inserter\";s:0:\"\";s:13:\"templateTypes\";s:0:\"\";s:6:\"source\";s:27:\"header-centered-pattern.php\";}i:7;a:10:{s:5:\"title\";s:23:\"Distraction Free Header\";s:4:\"slug\";s:42:\"woocommerce-blocks/header-distraction-free\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:25:\"core/template-part/header\";s:8:\"inserter\";s:0:\"\";s:13:\"templateTypes\";s:0:\"\";s:6:\"source\";s:27:\"header-distraction-free.php\";}i:8;a:10:{s:5:\"title\";s:16:\"Essential Header\";s:4:\"slug\";s:35:\"woocommerce-blocks/header-essential\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:25:\"core/template-part/header\";s:8:\"inserter\";s:0:\"\";s:13:\"templateTypes\";s:0:\"\";s:6:\"source\";s:20:\"header-essential.php\";}i:9;a:10:{s:5:\"title\";s:12:\"Large Header\";s:4:\"slug\";s:31:\"woocommerce-blocks/header-large\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:25:\"core/template-part/header\";s:8:\"inserter\";s:0:\"\";s:13:\"templateTypes\";s:0:\"\";s:6:\"source\";s:16:\"header-large.php\";}i:10;a:10:{s:5:\"title\";s:14:\"Minimal Header\";s:4:\"slug\";s:33:\"woocommerce-blocks/header-minimal\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:25:\"core/template-part/header\";s:8:\"inserter\";s:0:\"\";s:13:\"templateTypes\";s:0:\"\";s:6:\"source\";s:18:\"header-minimal.php\";}i:11;a:10:{s:5:\"title\";s:33:\"No Products Found - Clear Filters\";s:4:\"slug\";s:43:\"woocommerce/no-products-found-clear-filters\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:0:\"\";s:8:\"inserter\";s:2:\"no\";s:13:\"templateTypes\";s:0:\"\";s:6:\"source\";s:29:\"no-products-found-filters.php\";}i:12;a:10:{s:5:\"title\";s:17:\"No Products Found\";s:4:\"slug\";s:29:\"woocommerce/no-products-found\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:0:\"\";s:8:\"inserter\";s:2:\"no\";s:13:\"templateTypes\";s:0:\"\";s:6:\"source\";s:21:\"no-products-found.php\";}i:13;a:10:{s:5:\"title\";s:19:\"Default Coming Soon\";s:4:\"slug\";s:36:\"woocommerce/page-coming-soon-default\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:0:\"\";s:8:\"inserter\";s:5:\"false\";s:13:\"templateTypes\";s:11:\"coming-soon\";s:6:\"source\";s:28:\"page-coming-soon-default.php\";}i:14;a:10:{s:5:\"title\";s:25:\"Coming Soon Image Gallery\";s:4:\"slug\";s:42:\"woocommerce/page-coming-soon-image-gallery\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:0:\"\";s:8:\"inserter\";s:5:\"false\";s:13:\"templateTypes\";s:11:\"coming-soon\";s:6:\"source\";s:34:\"page-coming-soon-image-gallery.php\";}i:15;a:10:{s:5:\"title\";s:30:\"Coming Soon Minimal Left Image\";s:4:\"slug\";s:47:\"woocommerce/page-coming-soon-minimal-left-image\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:0:\"\";s:8:\"inserter\";s:5:\"false\";s:13:\"templateTypes\";s:11:\"coming-soon\";s:6:\"source\";s:39:\"page-coming-soon-minimal-left-image.php\";}i:16;a:10:{s:5:\"title\";s:24:\"Coming Soon Modern Black\";s:4:\"slug\";s:41:\"woocommerce/page-coming-soon-modern-black\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:0:\"\";s:8:\"inserter\";s:5:\"false\";s:13:\"templateTypes\";s:11:\"coming-soon\";s:6:\"source\";s:33:\"page-coming-soon-modern-black.php\";}i:17;a:10:{s:5:\"title\";s:29:\"Coming Soon Split Right Image\";s:4:\"slug\";s:46:\"woocommerce/page-coming-soon-split-right-image\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:0:\"\";s:8:\"inserter\";s:5:\"false\";s:13:\"templateTypes\";s:11:\"coming-soon\";s:6:\"source\";s:38:\"page-coming-soon-split-right-image.php\";}i:18;a:10:{s:5:\"title\";s:34:\"Coming Soon with Header and Footer\";s:4:\"slug\";s:47:\"woocommerce/page-coming-soon-with-header-footer\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:0:\"\";s:8:\"inserter\";s:5:\"false\";s:13:\"templateTypes\";s:11:\"coming-soon\";s:6:\"source\";s:39:\"page-coming-soon-with-header-footer.php\";}i:19;a:10:{s:5:\"title\";s:14:\"Product Search\";s:4:\"slug\";s:31:\"woocommerce/product-search-form\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:0:\"\";s:8:\"inserter\";s:2:\"no\";s:13:\"templateTypes\";s:0:\"\";s:6:\"source\";s:23:\"product-search-form.php\";}i:20;a:10:{s:5:\"title\";s:16:\"Related Products\";s:4:\"slug\";s:35:\"woocommerce-blocks/related-products\";s:11:\"description\";s:0:\"\";s:13:\"viewportWidth\";s:0:\"\";s:10:\"categories\";s:11:\"WooCommerce\";s:8:\"keywords\";s:0:\"\";s:10:\"blockTypes\";s:0:\"\";s:8:\"inserter\";s:5:\"false\";s:13:\"templateTypes\";s:0:\"\";s:6:\"source\";s:20:\"related-products.php\";}}}','off'),(372,'woocommerce_custom_orders_table_created','yes','auto'),(373,'woocommerce_coming_soon','no','auto'),(374,'woocommerce_store_pages_only','yes','auto'),(375,'woocommerce_email_improvements_default_enabled','yes','auto'),(376,'woocommerce_email_improvements_first_enabled_at','2026-11-15 08:08:29','auto'),(377,'woocommerce_email_improvements_last_enabled_at','2026-11-15 08:08:29','auto'),(378,'woocommerce_email_improvements_enabled_count','1','auto'),(379,'woocommerce_customer_stock_notifications_allow_signups','yes','auto'),(380,'woocommerce_analytics_scheduled_import','yes','auto'),(381,'woocommerce_admin_scheduler_last_processed_order_modified_date','2026-11-19 16:41:02','off'),(382,'woocommerce_admin_scheduler_last_processed_order_id','0','off'),(383,'woocommerce_use_legacy_get_variations_price_hash','no','on'),(384,'woocommerce_initial_installed_version','11.3.0','off'),(388,'_transient_shipping-transient-version','1794730117.919861','on'),(385,'wc_blocks_db_schema_version','260','auto'),(386,'wc_remote_inbox_notifications_stored_state','O:8:\"stdClass\":2:{s:22:\"there_were_no_products\";b:0;s:22:\"there_are_now_products\";b:1;}','off'),(387,'wp_calendar_block_has_published_posts','1','auto'),(389,'woocommerce_flat_rate_1_settings','a:3:{s:5:\"title\";s:29:\"Plastic-free tracked delivery\";s:10:\"tax_status\";s:7:\"taxable\";s:4:\"cost\";s:4:\"4.95\";}','auto'),(390,'woocommerce_free_shipping_2_settings','a:3:{s:5:\"title\";s:26:\"Free plastic-free delivery\";s:8:\"requires\";s:10:\"min_amount\";s:10:\"min_amount\";s:2:\"40\";}','auto'),(391,'brimloop_core_setup_done','1794730117','auto'),(532,'_transient_timeout_wc_related_19','1795193529','off'),(533,'_transient_wc_related_19','a:1:{s:50:\"limit=4&exclude_ids%5B0%5D=0&exclude_ids%5B1%5D=19\";a:2:{i:0;s:2:\"16\";i:1;s:2:\"18\";}}','off'),(394,'woocommerce_admin_pes_incentive_woopayments_store_had_woopayments','no','auto'),(395,'woocommerce_admin_pes_incentive_woopayments_store_had_woopayments_version','2','auto'),(556,'_transient_timeout_wc_related_18','1795193628','off'),(515,'_transient_timeout_wc_related_16','1795193461','off'),(516,'_transient_wc_related_16','a:1:{s:50:\"limit=4&exclude_ids%5B0%5D=0&exclude_ids%5B1%5D=16\";a:2:{i:0;s:2:\"18\";i:1;s:2:\"19\";}}','off'),(517,'_transient_timeout_wc_related_17','1795193438','off'),(518,'_transient_wc_related_17','a:1:{s:50:\"limit=4&exclude_ids%5B0%5D=0&exclude_ids%5B1%5D=17\";a:4:{i:0;s:2:\"12\";i:1;s:2:\"13\";i:2;s:2:\"22\";i:3;s:2:\"26\";}}','off'),(519,'_transient_timeout_wc_related_14','1795193460','off'),(520,'_transient_wc_related_14','a:1:{s:50:\"limit=4&exclude_ids%5B0%5D=0&exclude_ids%5B1%5D=14\";a:2:{i:0;s:2:\"11\";i:1;s:2:\"15\";}}','off'),(521,'_transient_orders-transient-version','1795107268.836311','on'),(522,'_transient_timeout_wc_related_29','1795193474','off'),(523,'_transient_wc_related_29','a:1:{s:50:\"limit=4&exclude_ids%5B0%5D=0&exclude_ids%5B1%5D=29\";a:1:{i:0;s:2:\"30\";}}','off'),(526,'_transient_timeout_wc_related_11','1795193494','off'),(527,'_transient_wc_related_11','a:1:{s:50:\"limit=4&exclude_ids%5B0%5D=0&exclude_ids%5B1%5D=11\";a:2:{i:0;s:2:\"14\";i:1;s:2:\"15\";}}','off'),(528,'_transient_timeout_wc_related_23','1795193504','off'),(529,'_transient_wc_related_23','a:1:{s:50:\"limit=4&exclude_ids%5B0%5D=0&exclude_ids%5B1%5D=23\";a:1:{i:0;s:2:\"24\";}}','off'),(530,'_transient_timeout_wc_related_25','1795193515','off'),(531,'_transient_wc_related_25','a:1:{s:50:\"limit=4&exclude_ids%5B0%5D=0&exclude_ids%5B1%5D=25\";a:0:{}}','off'),(398,'woocommerce_gateway_order','a:6:{s:19:\"_wc_pes_woopayments\";i:0;s:25:\"_wc_pes_paypal_full_stack\";i:1;s:33:\"_wc_offline_payment_methods_group\";i:2;s:4:\"bacs\";i:3;s:6:\"cheque\";i:4;s:3:\"cod\";i:5;}','auto'),(512,'woocommerce_email_from_name','Brimloop','auto'),(401,'_transient_timeout_wc_term_counts','1797323635','off'),(402,'_transient_wc_term_counts','a:8:{s:14:\"16_product_cat\";i:3;s:14:\"21_product_cat\";i:5;s:14:\"17_product_cat\";i:3;s:14:\"18_product_cat\";i:2;s:14:\"19_product_cat\";i:2;s:14:\"20_product_cat\";i:1;s:14:\"22_product_cat\";i:2;s:14:\"23_product_cat\";i:2;}','off'),(403,'action_scheduler_migration_status','complete','auto'),(404,'as_has_wp_comment_logs','no','on'),(419,'finished_updating_comment_type','1','auto'),(405,'_transient_timeout_wc_product_loop_e0801cdbb165bde4c5a46739616fe81c','1797342130','off'),(406,'_transient_wc_product_loop_e0801cdbb165bde4c5a46739616fe81c','a:2:{s:7:\"version\";s:17:\"1794732057.391948\";s:5:\"value\";O:8:\"stdClass\":5:{s:3:\"ids\";a:4:{i:0;i:11;i:1;i:13;i:2;i:20;i:3;i:14;}s:5:\"total\";i:4;s:11:\"total_pages\";i:1;s:8:\"per_page\";i:4;s:12:\"current_page\";i:1;}}','off'),(407,'_transient_timeout_woocommerce_marketplace_promotions_v2','1795192863','off'),(408,'_transient_woocommerce_marketplace_promotions_v2','a:1:{s:6:\"promos\";a:1:{i:0;a:10:{s:2:\"id\";s:22:\"product-bundles-orders\";s:6:\"format\";s:21:\"rule-based-promo-card\";s:13:\"date_from_gmt\";s:16:\"2026-11-09 00:00\";s:11:\"date_to_gmt\";s:16:\"2026-11-23 23:59\";s:5:\"pages\";a:1:{i:0;a:1:{s:4:\"page\";s:9:\"wc-orders\";}}s:5:\"title\";a:1:{s:5:\"en_US\";s:34:\"Sell products together as a bundle\";}s:7:\"content\";a:1:{s:5:\"en_US\";s:101:\"Turn products you already sell into kits, gift sets, or multipacks, with an optional bundle discount.\";}s:9:\"cta_label\";a:1:{s:5:\"en_US\";s:21:\"Start selling bundles\";}s:8:\"cta_link\";s:94:\"https://woocommerce.com/products/product-bundles/?utm_source=ordersscreen&utm_campaign=bundles\";s:11:\"local_rules\";a:5:{i:0;a:4:{s:4:\"type\";s:6:\"option\";s:11:\"option_name\";s:26:\"woocommerce_allow_tracking\";s:9:\"operation\";s:1:\"=\";s:5:\"value\";s:3:\"yes\";}i:1;a:3:{s:4:\"type\";s:11:\"order_count\";s:9:\"operation\";s:2:\">=\";s:5:\"value\";i:100;}i:2;a:3:{s:4:\"type\";s:11:\"order_count\";s:9:\"operation\";s:1:\"<\";s:5:\"value\";i:500;}i:3;a:3:{s:4:\"type\";s:13:\"product_count\";s:9:\"operation\";s:2:\">=\";s:5:\"value\";i:10;}i:4;a:2:{s:4:\"type\";s:3:\"not\";s:7:\"operand\";a:2:{s:4:\"type\";s:2:\"or\";s:8:\"operands\";a:6:{i:0;a:2:{s:4:\"type\";s:17:\"plugins_activated\";s:7:\"plugins\";a:1:{i:0;s:27:\"woocommerce-product-bundles\";}}i:1;a:2:{s:4:\"type\";s:17:\"plugins_activated\";s:7:\"plugins\";a:1:{i:0;s:30:\"woocommerce-composite-products\";}}i:2;a:2:{s:4:\"type\";s:17:\"plugins_activated\";s:7:\"plugins\";a:1:{i:0;s:18:\"woo-product-bundle\";}}i:3;a:2:{s:4:\"type\";s:17:\"plugins_activated\";s:7:\"plugins\";a:1:{i:0;s:26:\"woo-product-bundle-premium\";}}i:4;a:2:{s:4:\"type\";s:17:\"plugins_activated\";s:7:\"plugins\";a:1:{i:0;s:32:\"yith-woocommerce-product-bundles\";}}i:5;a:2:{s:4:\"type\";s:17:\"plugins_activated\";s:7:\"plugins\";a:1:{i:0;s:24:\"yith-woocommerce-bundles\";}}}}}}}}}','off'),(564,'_transient_timeout_blc_rl_news_45229b29e1710bb5dbf57f9a888d927c','1795107748','off'),(565,'_transient_blc_rl_news_45229b29e1710bb5dbf57f9a888d927c','1','off'),(129,'action_scheduler_hybrid_store_demarkation','5','auto'),(125,'theme_mods_twentytwentyfive','a:2:{s:18:\"custom_css_post_id\";i:-1;s:16:\"sidebars_widgets\";a:2:{s:4:\"time\";i:1794730102;s:4:\"data\";a:3:{s:19:\"wp_inactive_widgets\";a:0:{}s:9:\"sidebar-1\";a:3:{i:0;s:7:\"block-2\";i:1;s:7:\"block-3\";i:2;s:7:\"block-4\";}s:9:\"sidebar-2\";a:2:{i:0;s:7:\"block-5\";i:1;s:7:\"block-6\";}}}}','off'),(126,'_transient_wp_styles_for_blocks','a:2:{s:4:\"hash\";s:32:\"8c0c35498911f43de6ce86e1b602d2b8\";s:6:\"blocks\";a:10:{s:32:\"832dc2d864d79097d8b8b493ad93453b\";s:0:\"\";s:32:\"45d3e0c4afcbd8cf25cb1ba51abfb3d7\";s:46:\":root :where(.wp-block-icon svg){width: 24px;}\";s:32:\"feca6e996f694be2d29599793228e0d7\";s:0:\"\";s:32:\"5eef131663eddaf830554df656fc2968\";s:324:\":where(.wp-block-gallery.is-layout-flex){gap: var( --wp--style--gallery-gap-default, var( --gallery-block--gutter-size, var( --wp--style--block-gap, 0.5em ) ) );}:where(.wp-block-gallery.is-layout-grid){gap: var( --wp--style--gallery-gap-default, var( --gallery-block--gutter-size, var( --wp--style--block-gap, 0.5em ) ) );}\";s:32:\"c99c05932c6685777ec5b856698fcc7d\";s:118:\":where(.wp-block-latest-posts.is-layout-flex){gap: 1.25em;}:where(.wp-block-latest-posts.is-layout-grid){gap: 1.25em;}\";s:32:\"dec8d648f30b13caec8e61374591787d\";s:120:\":where(.wp-block-post-template.is-layout-flex){gap: 1.25em;}:where(.wp-block-post-template.is-layout-grid){gap: 1.25em;}\";s:32:\"6c35533f7a92cce94808323603db9fc8\";s:120:\":where(.wp-block-term-template.is-layout-flex){gap: 1.25em;}:where(.wp-block-term-template.is-layout-grid){gap: 1.25em;}\";s:32:\"6a0505cd5c78a87ed77570cda43c1132\";s:102:\":where(.wp-block-columns.is-layout-flex){gap: 2em;}:where(.wp-block-columns.is-layout-grid){gap: 2em;}\";s:32:\"25a66f156386551185570f72a9f7d44e\";s:69:\":root :where(.wp-block-pullquote){font-size: 1.5em;line-height: 1.6;}\";s:32:\"f0b0c0ec3de21a889b2f51ae0c91357a\";s:0:\"\";}}','on'),(525,'_transient_wc_related_12','a:1:{s:50:\"limit=4&exclude_ids%5B0%5D=0&exclude_ids%5B1%5D=12\";a:4:{i:0;s:2:\"13\";i:1;s:2:\"17\";i:2;s:2:\"22\";i:3;s:2:\"26\";}}','off'),(412,'woocommerce_checkout_phone_field','optional','auto'),(413,'woocommerce_checkout_company_field','hidden','auto'),(414,'woocommerce_checkout_address_2_field','optional','auto'),(416,'category_children','a:0:{}','auto'),(420,'product_brand_children','a:0:{}','auto'),(424,'_transient_timeout_wc_shipping_method_count','1797323875','off'),(425,'_transient_wc_shipping_method_count','a:4:{s:7:\"version\";s:17:\"1794730117.919861\";s:6:\"legacy\";i:0;s:7:\"enabled\";i:2;s:8:\"disabled\";i:0;}','off'),(426,'_transient_timeout_woocommerce_block_asset_resource_hints','1795336680','off'),(427,'_transient_woocommerce_block_asset_resource_hints','a:2:{s:5:\"files\";a:2:{s:13:\"cart-frontend\";a:51:{i:0;a:2:{s:4:\"href\";s:156:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-content/plugins/woocommerce/assets/client/blocks/cart-frontend.js?ver=cb3e04ed7b4dc4c2910d\";s:2:\"as\";s:6:\"script\";}i:1;a:2:{s:4:\"href\";s:176:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-content/plugins/woocommerce/assets/client/blocks/wc-cart-checkout-vendors-frontend.js?ver=b30c28d821dad8a78a5f\";s:2:\"as\";s:6:\"script\";}i:2;a:2:{s:4:\"href\";s:119:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-includes/js/dist/vendor/wp-polyfill.min.js?ver=3.15.0\";s:2:\"as\";s:6:\"script\";}i:3;a:2:{s:4:\"href\";s:119:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-includes/js/dist/i18n.min.js?ver=1dfe7db3940c23ea9216\";s:2:\"as\";s:6:\"script\";}i:4;a:2:{s:4:\"href\";s:120:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-includes/js/dist/hooks.min.js?ver=f0f188028580e8dc1255\";s:2:\"as\";s:6:\"script\";}i:5;a:2:{s:4:\"href\";s:173:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-content/plugins/woocommerce/assets/client/blocks/wc-cart-checkout-base-frontend.js?ver=8f32341b999ba2f92aa6\";s:2:\"as\";s:6:\"script\";}i:6;a:2:{s:4:\"href\";s:115:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-includes/js/dist/vendor/react.min.js?ver=18.3.1.1\";s:2:\"as\";s:6:\"script\";}i:7;a:2:{s:4:\"href\";s:125:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-includes/js/dist/vendor/react-jsx-runtime.min.js?ver=18.3.1\";s:2:\"as\";s:6:\"script\";}i:8;a:2:{s:4:\"href\";s:158:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-content/plugins/woocommerce/assets/client/blocks/blocks-checkout.js?ver=b15fd6f6c74090a7cde5\";s:2:\"as\";s:6:\"script\";}i:9;a:2:{s:4:\"href\";s:119:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-includes/js/dist/vendor/react-dom.min.js?ver=18.3.1.1\";s:2:\"as\";s:6:\"script\";}i:10;a:2:{s:4:\"href\";s:165:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-content/plugins/woocommerce/assets/client/blocks/blocks-checkout-events.js?ver=1cd9ffa6e3cff96ad1b2\";s:2:\"as\";s:6:\"script\";}i:11;a:2:{s:4:\"href\";s:151:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-content/plugins/woocommerce/assets/client/blocks/wc-types.js?ver=9de734d905df5d5a164b\";s:2:\"as\";s:6:\"script\";}i:12;a:2:{s:4:\"href\";s:160:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-content/plugins/woocommerce/assets/client/blocks/blocks-components.js?ver=b5582e02dd0942e65d3f\";s:2:\"as\";s:6:\"script\";}i:13;a:2:{s:4:\"href\";s:157:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-content/plugins/woocommerce/assets/client/blocks/wc-blocks-data.js?ver=797abc4f118b1098ecd2\";s:2:\"as\";s:6:\"script\";}i:14;a:2:{s:4:\"href\";s:161:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-content/plugins/woocommerce/assets/client/blocks/wc-blocks-registry.js?ver=a4f892e7d2998e55dd17\";s:2:\"as\";s:6:\"script\";}i:15;a:2:{s:4:\"href\";s:154:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-content/plugins/woocommerce/assets/client/blocks/wc-settings.js?ver=39ec5ab05e9783d0d5a5\";s:2:\"as\";s:6:\"script\";}i:16;a:2:{s:4:\"href\";s:124:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-includes/js/dist/api-fetch.min.js?ver=6f2a4faeee3c722b1e57\";s:2:\"as\";s:6:\"script\";}i:17;a:2:{s:4:\"href\";s:127:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-includes/js/dist/private-apis.min.js?ver=eb85f28c4c729bb4f002\";s:2:\"as\";s:6:\"script\";}i:18;a:2:{s:4:\"href\";s:118:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-includes/js/dist/url.min.js?ver=7b0de086d4ae11d55704\";s:2:\"as\";s:6:\"script\";}i:19;a:2:{s:4:\"href\";s:119:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-includes/js/dist/data.min.js?ver=14a216e0932d72c22976\";s:2:\"as\";s:6:\"script\";}i:20;a:2:{s:4:\"href\";s:122:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-includes/js/dist/compose.min.js?ver=0e8bde2a499ea6073b42\";s:2:\"as\";s:6:\"script\";}i:21;a:2:{s:4:\"href\";s:125:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-includes/js/dist/deprecated.min.js?ver=fe587bac92b7d0ef760e\";s:2:\"as\";s:6:\"script\";}i:22;a:2:{s:4:\"href\";s:118:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-includes/js/dist/dom.min.js?ver=c95f94cbbc1ac3fde84f\";s:2:\"as\";s:6:\"script\";}i:23;a:2:{s:4:\"href\";s:122:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-includes/js/dist/element.min.js?ver=4a4370b2b349066fd440\";s:2:\"as\";s:6:\"script\";}i:24;a:2:{s:4:\"href\";s:126:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-includes/js/dist/escape-html.min.js?ver=87ebe53e97bba59805a5\";s:2:\"as\";s:6:\"script\";}i:25;a:2:{s:4:\"href\";s:131:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-includes/js/dist/is-shallow-equal.min.js?ver=7ad271045c1fe60f5496\";s:2:\"as\";s:6:\"script\";}i:26;a:2:{s:4:\"href\";s:123:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-includes/js/dist/keycodes.min.js?ver=d0b4204e4bbeb412df6e\";s:2:\"as\";s:6:\"script\";}i:27;a:2:{s:4:\"href\";s:129:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-includes/js/dist/priority-queue.min.js?ver=6c0aa59b65d55dfd509b\";s:2:\"as\";s:6:\"script\";}i:28;a:2:{s:4:\"href\";s:127:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-includes/js/dist/undo-manager.min.js?ver=4554fce6276d8910a4ae\";s:2:\"as\";s:6:\"script\";}i:29;a:2:{s:4:\"href\";s:128:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-includes/js/dist/redux-routine.min.js?ver=acca2b4857d83ad1790e\";s:2:\"as\";s:6:\"script\";}i:30;a:2:{s:4:\"href\";s:128:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-includes/js/dist/data-controls.min.js?ver=7e8f932da184d5537725\";s:2:\"as\";s:6:\"script\";}i:31;a:2:{s:4:\"href\";s:128:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-includes/js/dist/html-entities.min.js?ver=a976ff3a0f00bc2999a3\";s:2:\"as\";s:6:\"script\";}i:32;a:2:{s:4:\"href\";s:122:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-includes/js/dist/notices.min.js?ver=c09a068fdab0eb465e14\";s:2:\"as\";s:6:\"script\";}i:33;a:2:{s:4:\"href\";s:125:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-includes/js/dist/components.min.js?ver=9b751f17060211272a5c\";s:2:\"as\";s:6:\"script\";}i:34;a:2:{s:4:\"href\";s:119:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-includes/js/dist/a11y.min.js?ver=31c6cec5a4ff7aff483d\";s:2:\"as\";s:6:\"script\";}i:35;a:2:{s:4:\"href\";s:124:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-includes/js/dist/dom-ready.min.js?ver=3fe927cab37bf38d6a23\";s:2:\"as\";s:6:\"script\";}i:36;a:2:{s:4:\"href\";s:119:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-includes/js/dist/date.min.js?ver=8173fc0fc12b7bb7eaf0\";s:2:\"as\";s:6:\"script\";}i:37;a:2:{s:4:\"href\";s:114:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-includes/js/dist/vendor/moment.min.js?ver=2.30.1\";s:2:\"as\";s:6:\"script\";}i:38;a:2:{s:4:\"href\";s:125:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-includes/js/dist/primitives.min.js?ver=44cc5a35c7b9fe07a838\";s:2:\"as\";s:6:\"script\";}i:39;a:2:{s:4:\"href\";s:124:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-includes/js/dist/rich-text.min.js?ver=3e5852e42cee1c239bae\";s:2:\"as\";s:6:\"script\";}i:40;a:2:{s:4:\"href\";s:120:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-includes/js/dist/theme.min.js?ver=56a75cc08ae66c1fcb7a\";s:2:\"as\";s:6:\"script\";}i:41;a:2:{s:4:\"href\";s:122:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-includes/js/dist/warning.min.js?ver=a0978839debc564a6608\";s:2:\"as\";s:6:\"script\";}i:42;a:2:{s:4:\"href\";s:163:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-content/plugins/woocommerce/assets/client/blocks/wc-blocks-middleware.js?ver=2c049fe250c153b7cac8\";s:2:\"as\";s:6:\"script\";}i:43;a:2:{s:4:\"href\";s:156:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-content/plugins/woocommerce/assets/client/admin/sanitize/index.js?ver=fb82060d3ed111fad545\";s:2:\"as\";s:6:\"script\";}i:44;a:2:{s:4:\"href\";s:167:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-content/plugins/woocommerce/assets/client/blocks/wc-blocks-shared-context.js?ver=621353d8a3a7c8d44b41\";s:2:\"as\";s:6:\"script\";}i:45;a:2:{s:4:\"href\";s:164:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-content/plugins/woocommerce/assets/client/blocks/wc-blocks-shared-hocs.js?ver=781196b1e16b60e862cb\";s:2:\"as\";s:6:\"script\";}i:46;a:2:{s:4:\"href\";s:155:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-content/plugins/woocommerce/assets/client/blocks/price-format.js?ver=0df720e448f7ab3c5d0d\";s:2:\"as\";s:6:\"script\";}i:47;a:2:{s:4:\"href\";s:120:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-includes/js/dist/autop.min.js?ver=4e10a18cb6f21a043fc0\";s:2:\"as\";s:6:\"script\";}i:48;a:2:{s:4:\"href\";s:122:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-includes/js/dist/plugins.min.js?ver=673d1e05ca49004ab160\";s:2:\"as\";s:6:\"script\";}i:49;a:2:{s:4:\"href\";s:127:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-includes/js/dist/style-engine.min.js?ver=914befb08774033e6265\";s:2:\"as\";s:6:\"script\";}i:50;a:2:{s:4:\"href\";s:124:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-includes/js/dist/wordcount.min.js?ver=f0b1f0e977b2ff6e0132\";s:2:\"as\";s:6:\"script\";}}s:17:\"checkout-frontend\";a:50:{i:0;a:2:{s:4:\"href\";s:160:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-content/plugins/woocommerce/assets/client/blocks/checkout-frontend.js?ver=54f60916fe6b1068e4c7\";s:2:\"as\";s:6:\"script\";}i:1;a:2:{s:4:\"href\";s:176:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-content/plugins/woocommerce/assets/client/blocks/wc-cart-checkout-vendors-frontend.js?ver=b30c28d821dad8a78a5f\";s:2:\"as\";s:6:\"script\";}i:2;a:2:{s:4:\"href\";s:119:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-includes/js/dist/vendor/wp-polyfill.min.js?ver=3.15.0\";s:2:\"as\";s:6:\"script\";}i:3;a:2:{s:4:\"href\";s:119:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-includes/js/dist/i18n.min.js?ver=1dfe7db3940c23ea9216\";s:2:\"as\";s:6:\"script\";}i:4;a:2:{s:4:\"href\";s:120:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-includes/js/dist/hooks.min.js?ver=f0f188028580e8dc1255\";s:2:\"as\";s:6:\"script\";}i:5;a:2:{s:4:\"href\";s:173:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-content/plugins/woocommerce/assets/client/blocks/wc-cart-checkout-base-frontend.js?ver=8f32341b999ba2f92aa6\";s:2:\"as\";s:6:\"script\";}i:6;a:2:{s:4:\"href\";s:115:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-includes/js/dist/vendor/react.min.js?ver=18.3.1.1\";s:2:\"as\";s:6:\"script\";}i:7;a:2:{s:4:\"href\";s:125:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-includes/js/dist/vendor/react-jsx-runtime.min.js?ver=18.3.1\";s:2:\"as\";s:6:\"script\";}i:8;a:2:{s:4:\"href\";s:158:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-content/plugins/woocommerce/assets/client/blocks/blocks-checkout.js?ver=b15fd6f6c74090a7cde5\";s:2:\"as\";s:6:\"script\";}i:9;a:2:{s:4:\"href\";s:119:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-includes/js/dist/vendor/react-dom.min.js?ver=18.3.1.1\";s:2:\"as\";s:6:\"script\";}i:10;a:2:{s:4:\"href\";s:165:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-content/plugins/woocommerce/assets/client/blocks/blocks-checkout-events.js?ver=1cd9ffa6e3cff96ad1b2\";s:2:\"as\";s:6:\"script\";}i:11;a:2:{s:4:\"href\";s:151:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-content/plugins/woocommerce/assets/client/blocks/wc-types.js?ver=9de734d905df5d5a164b\";s:2:\"as\";s:6:\"script\";}i:12;a:2:{s:4:\"href\";s:160:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-content/plugins/woocommerce/assets/client/blocks/blocks-components.js?ver=b5582e02dd0942e65d3f\";s:2:\"as\";s:6:\"script\";}i:13;a:2:{s:4:\"href\";s:157:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-content/plugins/woocommerce/assets/client/blocks/wc-blocks-data.js?ver=797abc4f118b1098ecd2\";s:2:\"as\";s:6:\"script\";}i:14;a:2:{s:4:\"href\";s:161:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-content/plugins/woocommerce/assets/client/blocks/wc-blocks-registry.js?ver=a4f892e7d2998e55dd17\";s:2:\"as\";s:6:\"script\";}i:15;a:2:{s:4:\"href\";s:154:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-content/plugins/woocommerce/assets/client/blocks/wc-settings.js?ver=39ec5ab05e9783d0d5a5\";s:2:\"as\";s:6:\"script\";}i:16;a:2:{s:4:\"href\";s:124:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-includes/js/dist/api-fetch.min.js?ver=6f2a4faeee3c722b1e57\";s:2:\"as\";s:6:\"script\";}i:17;a:2:{s:4:\"href\";s:127:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-includes/js/dist/private-apis.min.js?ver=eb85f28c4c729bb4f002\";s:2:\"as\";s:6:\"script\";}i:18;a:2:{s:4:\"href\";s:118:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-includes/js/dist/url.min.js?ver=7b0de086d4ae11d55704\";s:2:\"as\";s:6:\"script\";}i:19;a:2:{s:4:\"href\";s:119:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-includes/js/dist/data.min.js?ver=14a216e0932d72c22976\";s:2:\"as\";s:6:\"script\";}i:20;a:2:{s:4:\"href\";s:122:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-includes/js/dist/compose.min.js?ver=0e8bde2a499ea6073b42\";s:2:\"as\";s:6:\"script\";}i:21;a:2:{s:4:\"href\";s:125:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-includes/js/dist/deprecated.min.js?ver=fe587bac92b7d0ef760e\";s:2:\"as\";s:6:\"script\";}i:22;a:2:{s:4:\"href\";s:118:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-includes/js/dist/dom.min.js?ver=c95f94cbbc1ac3fde84f\";s:2:\"as\";s:6:\"script\";}i:23;a:2:{s:4:\"href\";s:122:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-includes/js/dist/element.min.js?ver=4a4370b2b349066fd440\";s:2:\"as\";s:6:\"script\";}i:24;a:2:{s:4:\"href\";s:126:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-includes/js/dist/escape-html.min.js?ver=87ebe53e97bba59805a5\";s:2:\"as\";s:6:\"script\";}i:25;a:2:{s:4:\"href\";s:131:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-includes/js/dist/is-shallow-equal.min.js?ver=7ad271045c1fe60f5496\";s:2:\"as\";s:6:\"script\";}i:26;a:2:{s:4:\"href\";s:123:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-includes/js/dist/keycodes.min.js?ver=d0b4204e4bbeb412df6e\";s:2:\"as\";s:6:\"script\";}i:27;a:2:{s:4:\"href\";s:129:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-includes/js/dist/priority-queue.min.js?ver=6c0aa59b65d55dfd509b\";s:2:\"as\";s:6:\"script\";}i:28;a:2:{s:4:\"href\";s:127:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-includes/js/dist/undo-manager.min.js?ver=4554fce6276d8910a4ae\";s:2:\"as\";s:6:\"script\";}i:29;a:2:{s:4:\"href\";s:128:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-includes/js/dist/redux-routine.min.js?ver=acca2b4857d83ad1790e\";s:2:\"as\";s:6:\"script\";}i:30;a:2:{s:4:\"href\";s:128:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-includes/js/dist/data-controls.min.js?ver=7e8f932da184d5537725\";s:2:\"as\";s:6:\"script\";}i:31;a:2:{s:4:\"href\";s:128:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-includes/js/dist/html-entities.min.js?ver=a976ff3a0f00bc2999a3\";s:2:\"as\";s:6:\"script\";}i:32;a:2:{s:4:\"href\";s:122:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-includes/js/dist/notices.min.js?ver=c09a068fdab0eb465e14\";s:2:\"as\";s:6:\"script\";}i:33;a:2:{s:4:\"href\";s:125:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-includes/js/dist/components.min.js?ver=9b751f17060211272a5c\";s:2:\"as\";s:6:\"script\";}i:34;a:2:{s:4:\"href\";s:119:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-includes/js/dist/a11y.min.js?ver=31c6cec5a4ff7aff483d\";s:2:\"as\";s:6:\"script\";}i:35;a:2:{s:4:\"href\";s:124:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-includes/js/dist/dom-ready.min.js?ver=3fe927cab37bf38d6a23\";s:2:\"as\";s:6:\"script\";}i:36;a:2:{s:4:\"href\";s:119:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-includes/js/dist/date.min.js?ver=8173fc0fc12b7bb7eaf0\";s:2:\"as\";s:6:\"script\";}i:37;a:2:{s:4:\"href\";s:114:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-includes/js/dist/vendor/moment.min.js?ver=2.30.1\";s:2:\"as\";s:6:\"script\";}i:38;a:2:{s:4:\"href\";s:125:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-includes/js/dist/primitives.min.js?ver=44cc5a35c7b9fe07a838\";s:2:\"as\";s:6:\"script\";}i:39;a:2:{s:4:\"href\";s:124:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-includes/js/dist/rich-text.min.js?ver=3e5852e42cee1c239bae\";s:2:\"as\";s:6:\"script\";}i:40;a:2:{s:4:\"href\";s:120:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-includes/js/dist/theme.min.js?ver=56a75cc08ae66c1fcb7a\";s:2:\"as\";s:6:\"script\";}i:41;a:2:{s:4:\"href\";s:122:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-includes/js/dist/warning.min.js?ver=a0978839debc564a6608\";s:2:\"as\";s:6:\"script\";}i:42;a:2:{s:4:\"href\";s:163:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-content/plugins/woocommerce/assets/client/blocks/wc-blocks-middleware.js?ver=2c049fe250c153b7cac8\";s:2:\"as\";s:6:\"script\";}i:43;a:2:{s:4:\"href\";s:156:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-content/plugins/woocommerce/assets/client/admin/sanitize/index.js?ver=fb82060d3ed111fad545\";s:2:\"as\";s:6:\"script\";}i:44;a:2:{s:4:\"href\";s:164:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-content/plugins/woocommerce/assets/client/blocks/wc-blocks-shared-hocs.js?ver=781196b1e16b60e862cb\";s:2:\"as\";s:6:\"script\";}i:45;a:2:{s:4:\"href\";s:167:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-content/plugins/woocommerce/assets/client/blocks/wc-blocks-shared-context.js?ver=621353d8a3a7c8d44b41\";s:2:\"as\";s:6:\"script\";}i:46;a:2:{s:4:\"href\";s:155:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-content/plugins/woocommerce/assets/client/blocks/price-format.js?ver=0df720e448f7ab3c5d0d\";s:2:\"as\";s:6:\"script\";}i:47;a:2:{s:4:\"href\";s:120:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-includes/js/dist/autop.min.js?ver=4e10a18cb6f21a043fc0\";s:2:\"as\";s:6:\"script\";}i:48;a:2:{s:4:\"href\";s:122:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-includes/js/dist/plugins.min.js?ver=673d1e05ca49004ab160\";s:2:\"as\";s:6:\"script\";}i:49;a:2:{s:4:\"href\";s:124:\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-includes/js/dist/wordcount.min.js?ver=f0b1f0e977b2ff6e0132\";s:2:\"as\";s:6:\"script\";}}}s:7:\"version\";a:3:{s:11:\"woocommerce\";s:6:\"11.3.0\";s:9:\"wordpress\";s:5:\"7.1.4\";s:8:\"site_url\";s:62:\"http://localhost/sites/brimloop-refill-store-animated/brimloop\";}}','off'),(128,'recovery_keys','a:0:{}','off'),(131,'schema-ActionScheduler_LoggerSchema','3.0.1794730054','auto'),(130,'schema-ActionScheduler_StoreSchema','8.0.1794730054','auto'),(490,'_transient_timeout_as_is_ensure_recurring_actions_scheduled','1795110061','off'),(491,'_transient_as_is_ensure_recurring_actions_scheduled','1','off'),(139,'woocommerce_order_stats_has_fulfillment_column','no','off'),(311,'woocommerce_admin_install_timestamp','1794730059','auto'),(138,'woocommerce_newly_installed','no','auto'),(140,'woocommerce_schema_version','920','auto'),(141,'woocommerce_store_address','88 Market Row','on'),(142,'woocommerce_store_address_2','','on'),(143,'woocommerce_store_city','Asheville','on'),(144,'woocommerce_default_country','US:NC','on'),(145,'woocommerce_store_postcode','28801','on'),(146,'woocommerce_allowed_countries','all','on'),(147,'woocommerce_all_except_countries','','on'),(148,'woocommerce_specific_allowed_countries','','on'),(149,'woocommerce_ship_to_countries','','on'),(150,'woocommerce_specific_ship_to_countries','','on'),(151,'woocommerce_default_customer_address','base','on'),(152,'woocommerce_address_autocomplete_enabled','no','on'),(153,'woocommerce_calc_taxes','no','on'),(154,'woocommerce_enable_coupons','yes','on'),(155,'woocommerce_calc_discounts_sequentially','no','off'),(156,'woocommerce_currency','USD','on'),(157,'woocommerce_currency_pos','left','on'),(158,'woocommerce_price_thousand_sep',',','on'),(159,'woocommerce_price_decimal_sep','.','on'),(160,'woocommerce_price_num_decimals','2','on'),(161,'woocommerce_shop_page_id','6','on'),(162,'woocommerce_cart_redirect_after_add','no','on'),(163,'woocommerce_enable_ajax_add_to_cart','yes','on'),(164,'woocommerce_placeholder_image','5','on'),(165,'woocommerce_weight_unit','lbs','on'),(166,'woocommerce_dimension_unit','in','on'),(167,'woocommerce_enable_reviews','yes','on'),(168,'woocommerce_review_rating_verification_label','yes','off'),(169,'woocommerce_review_rating_verification_required','no','off'),(170,'woocommerce_enable_review_rating','yes','on'),(171,'woocommerce_review_rating_required','yes','off'),(172,'woocommerce_manage_stock','yes','on'),(173,'woocommerce_hold_stock_minutes','60','off'),(174,'woocommerce_notify_low_stock','yes','off'),(175,'woocommerce_notify_no_stock','yes','off'),(176,'woocommerce_notify_backorder','yes','off'),(177,'woocommerce_stock_email_recipient','admin@example.com','off'),(178,'woocommerce_notify_low_stock_amount','2','off'),(179,'woocommerce_notify_no_stock_amount','0','on'),(180,'woocommerce_hide_out_of_stock_items','no','on'),(181,'woocommerce_stock_format','','on'),(182,'woocommerce_file_download_method','force','off'),(183,'woocommerce_downloads_redirect_fallback_allowed','no','off'),(184,'woocommerce_downloads_require_login','no','off'),(185,'woocommerce_downloads_grant_access_after_payment','yes','off'),(186,'woocommerce_downloads_deliver_inline','','off'),(187,'woocommerce_downloads_add_hash_to_filename','yes','on'),(188,'woocommerce_downloads_count_partial','yes','on'),(314,'woocommerce_attribute_lookup_enabled','no','auto'),(190,'woocommerce_attribute_lookup_direct_updates','no','on'),(191,'woocommerce_attribute_lookup_optimized_updates','no','on'),(192,'woocommerce_product_match_featured_image_by_sku','no','on'),(193,'woocommerce_prices_include_tax','no','on'),(194,'woocommerce_tax_based_on','shipping','on'),(195,'woocommerce_shipping_tax_class','inherit','on'),(196,'woocommerce_tax_round_at_subtotal','no','on'),(197,'woocommerce_tax_classes','','on'),(198,'woocommerce_tax_display_shop','excl','on'),(199,'woocommerce_tax_display_cart','excl','on'),(200,'woocommerce_price_display_suffix','','on'),(201,'woocommerce_tax_total_display','itemized','off'),(202,'woocommerce_enable_shipping_calc','yes','off'),(203,'woocommerce_shipping_cost_requires_address','no','on'),(204,'woocommerce_shipping_hide_rates_when_free','no','off'),(205,'woocommerce_ship_to_destination','billing','off'),(206,'woocommerce_shipping_debug_mode','no','on'),(207,'woocommerce_enable_guest_checkout','yes','off'),(208,'woocommerce_enable_checkout_login_reminder','yes','off'),(209,'woocommerce_enable_delayed_account_creation','no','off'),(210,'woocommerce_enable_signup_and_login_from_checkout','yes','off'),(211,'woocommerce_enable_myaccount_registration','yes','off'),(212,'woocommerce_registration_generate_password','yes','off'),(213,'woocommerce_registration_generate_username','yes','off'),(214,'woocommerce_erasure_request_removes_order_data','no','off'),(215,'woocommerce_erasure_request_removes_download_data','no','off'),(216,'woocommerce_allow_bulk_remove_personal_data','no','off'),(217,'woocommerce_registration_privacy_policy_text','Your personal data will be used to support your experience throughout this website, to manage access to your account, and for other purposes described in our [privacy_policy].','on'),(218,'woocommerce_checkout_privacy_policy_text','Your personal data will be used to process your order, support your experience throughout this website, and for other purposes described in our [privacy_policy].','on'),(219,'woocommerce_delete_inactive_accounts','a:2:{s:6:\"number\";s:0:\"\";s:4:\"unit\";s:6:\"months\";}','off'),(220,'woocommerce_trash_pending_orders','','off'),(221,'woocommerce_trash_failed_orders','','off'),(222,'woocommerce_trash_cancelled_orders','','off'),(223,'woocommerce_anonymize_refunded_orders','a:2:{s:6:\"number\";s:0:\"\";s:4:\"unit\";s:6:\"months\";}','off'),(224,'woocommerce_anonymize_completed_orders','a:2:{s:6:\"number\";s:0:\"\";s:4:\"unit\";s:6:\"months\";}','off'),(225,'woocommerce_email_from_address','admin@example.com','off'),(226,'woocommerce_email_reply_to_enabled','no','off'),(227,'woocommerce_email_reply_to_name','','off'),(228,'woocommerce_email_reply_to_address','','off'),(229,'woocommerce_email_header_image','','off'),(230,'woocommerce_email_header_image_width','120','on'),(231,'woocommerce_email_header_alignment','left','on'),(232,'woocommerce_email_font_family','Helvetica','on'),(233,'woocommerce_email_footer_text','{site_title}<br />{store_address}','off'),(234,'woocommerce_email_base_color','#8526ff','off'),(235,'woocommerce_email_background_color','#ffffff','off'),(236,'woocommerce_email_body_background_color','#ffffff','off'),(237,'woocommerce_email_text_color','#1e1e1e','off'),(238,'woocommerce_email_footer_text_color','#787c82','off'),(239,'woocommerce_email_auto_sync_with_theme','yes','off'),(240,'woocommerce_pos_store_address','','on'),(241,'woocommerce_pos_store_phone','','on'),(242,'woocommerce_pos_store_email','admin@example.com','on'),(243,'woocommerce_pos_refund_returns_policy','','on'),(244,'woocommerce_cart_page_id','7','off'),(245,'woocommerce_checkout_page_id','8','off'),(246,'woocommerce_myaccount_page_id','9','off'),(247,'woocommerce_terms_page_id','67','off'),(248,'woocommerce_refund_returns_page_id','10','off'),(249,'woocommerce_force_ssl_checkout','no','on'),(250,'woocommerce_unforce_ssl_checkout','no','on'),(251,'woocommerce_checkout_pay_endpoint','order-pay','on'),(252,'woocommerce_checkout_order_received_endpoint','order-received','on'),(253,'woocommerce_myaccount_add_payment_method_endpoint','add-payment-method','on'),(254,'woocommerce_myaccount_delete_payment_method_endpoint','delete-payment-method','on'),(255,'woocommerce_myaccount_set_default_payment_method_endpoint','set-default-payment-method','on'),(256,'woocommerce_myaccount_orders_endpoint','orders','on'),(257,'woocommerce_myaccount_view_order_endpoint','view-order','on'),(258,'woocommerce_myaccount_downloads_endpoint','downloads','on'),(259,'woocommerce_myaccount_edit_account_endpoint','edit-account','on'),(260,'woocommerce_myaccount_edit_address_endpoint','edit-address','on'),(261,'woocommerce_myaccount_payment_methods_endpoint','payment-methods','on'),(262,'woocommerce_myaccount_lost_password_endpoint','lost-password','on'),(263,'woocommerce_logout_endpoint','customer-logout','on'),(264,'woocommerce_allow_tracking','no','on'),(265,'woocommerce_show_marketplace_suggestions','yes','off'),(266,'woocommerce_custom_orders_table_enabled','yes','on'),(267,'woocommerce_analytics_enabled','yes','on'),(268,'woocommerce_feature_rate_limit_checkout_enabled','no','on'),(269,'woocommerce_feature_order_withdrawal_enabled','no','on'),(270,'woocommerce_queue_flush_rewrite_rules','no','auto'),(271,'woocommerce_feature_order_attribution_enabled','yes','on'),(272,'woocommerce_hpos_datastore_caching_enabled','no','on'),(273,'woocommerce_feature_remote_logging_enabled','yes','on'),(274,'woocommerce_feature_deferred_transactional_emails_enabled','no','on'),(275,'woocommerce_feature_customer_review_request_enabled','no','on'),(276,'woocommerce_feature_email_improvements_enabled','yes','on'),(279,'woocommerce_email_improvements_disabled_count','1','auto'),(280,'woocommerce_email_improvements_first_disabled_at','2026-11-15 08:07:36','auto'),(281,'woocommerce_email_improvements_last_disabled_at','2026-11-15 08:07:36','auto'),(282,'woocommerce_feature_blueprint_enabled','yes','on'),(283,'woocommerce_feature_cost_of_goods_sold_enabled','no','on'),(284,'woocommerce_feature_product_gallery_videos_enabled','no','on'),(285,'woocommerce_hpos_fts_index_enabled','no','on'),(286,'woocommerce_feature_block_email_editor_enabled','no','on'),(287,'woocommerce_feature_wc_visual_attribute_enabled','no','on'),(288,'woocommerce_feature_destroy-empty-sessions_enabled','no','on'),(289,'woocommerce_feature_rest_api_caching_enabled','no','on'),(290,'woocommerce_cart_save_for_later_enabled','no','on'),(291,'woocommerce_product_wishlist_enabled','no','on'),(292,'woocommerce_feature_product_instance_caching_enabled','yes','on'),(293,'woocommerce_feature_customer_stock_notifications_enabled','no','on'),(294,'woocommerce_feature_block_editor_unified_assets_enabled','no','on'),(295,'woocommerce_feature_extensible_abilities_enabled','no','on'),(296,'woocommerce_single_image_width','600','on'),(297,'woocommerce_thumbnail_image_width','300','on'),(298,'woocommerce_checkout_highlight_required_fields','yes','on'),(299,'woocommerce_demo_store','no','off'),(300,'wc_downloads_approved_directories_mode','enabled','auto'),(301,'woocommerce_permalinks','a:5:{s:12:\"product_base\";s:7:\"product\";s:13:\"category_base\";s:16:\"product-category\";s:8:\"tag_base\";s:11:\"product-tag\";s:14:\"attribute_base\";s:0:\"\";s:22:\"use_verbose_page_rules\";b:0;}','auto'),(302,'current_theme_supports_woocommerce','yes','auto'),(304,'default_product_cat','15','auto'),(524,'_transient_timeout_wc_related_12','1795193476','off'),(321,'_transient_jetpack_autoloader_plugin_paths','a:1:{i:0;s:47:\"C:/wamp64/www/sites/_shared/plugins/woocommerce\";}','on'),(307,'woocommerce_paypal_settings','a:25:{s:7:\"enabled\";s:2:\"no\";s:5:\"title\";s:6:\"PayPal\";s:11:\"description\";s:85:\"Pay via PayPal; you can pay with your credit card if you don\'t have a PayPal account.\";s:5:\"email\";s:17:\"admin@example.com\";s:8:\"advanced\";s:0:\"\";s:8:\"testmode\";s:2:\"no\";s:13:\"paymentaction\";s:4:\"sale\";s:14:\"paypal_buttons\";s:3:\"yes\";s:14:\"invoice_prefix\";s:3:\"WC-\";s:13:\"send_shipping\";s:3:\"yes\";s:16:\"address_override\";s:2:\"no\";s:5:\"debug\";s:2:\"no\";s:9:\"image_url\";s:0:\"\";s:16:\"ipn_notification\";s:3:\"yes\";s:14:\"receiver_email\";s:17:\"admin@example.com\";s:14:\"identity_token\";s:0:\"\";s:11:\"api_details\";s:0:\"\";s:12:\"api_username\";s:0:\"\";s:12:\"api_password\";s:0:\"\";s:13:\"api_signature\";s:0:\"\";s:20:\"sandbox_api_username\";s:0:\"\";s:20:\"sandbox_api_password\";s:0:\"\";s:21:\"sandbox_api_signature\";s:0:\"\";s:28:\"transact_onboarding_complete\";s:2:\"no\";s:12:\"_should_load\";s:2:\"no\";}','on'),(308,'woocommerce_version','11.3.0','auto'),(309,'woocommerce_db_version','11.3.0-1','auto'),(310,'woocommerce_store_id','f2caba36-ad55-4470-ace8-3deefca09214','auto'),(312,'woocommerce_inbox_variant_assignment','5','auto'),(313,'woocommerce_remote_variant_assignment','29','auto'),(364,'product_cat_children','a:0:{}','auto'),(369,'_transient_product_query-transient-version','1795107072.242684','on'),(316,'current_theme','Brimloop Motion','auto'),(317,'theme_mods_brimloop','a:3:{i:0;b:0;s:18:\"nav_menu_locations\";a:3:{s:7:\"primary\";i:28;s:11:\"footer-shop\";i:29;s:11:\"footer-help\";i:30;}s:18:\"custom_css_post_id\";i:-1;}','on'),(318,'theme_switched','','auto'),(569,'_transient_blc_rl_booking_45229b29e1710bb5dbf57f9a888d927c','1','off'),(493,'_transient_timeout__woocommerce_helper_subscriptions','1795107403','off'),(494,'_transient__woocommerce_helper_subscriptions','a:0:{}','off'),(435,'_transient_timeout__woocommerce_helper_subscriptions_api_error','1795107403','off'),(436,'_transient__woocommerce_helper_subscriptions_api_error','a:2:{s:4:\"code\";i:401;s:7:\"message\";s:141:\"Authentication failed. Please try again after a few minutes. If the issue persists, disconnect your store from WooCommerce.com and reconnect.\";}','off'),(495,'_site_transient_timeout_theme_roots','1795108303','off'),(496,'_site_transient_theme_roots','a:4:{s:8:\"brimloop\";s:7:\"/themes\";s:16:\"twentytwentyfive\";s:7:\"/themes\";s:16:\"twentytwentyfour\";s:7:\"/themes\";s:17:\"twentytwentythree\";s:7:\"/themes\";}','off'),(439,'_site_transient_update_plugins','O:8:\"stdClass\":5:{s:12:\"last_checked\";i:1795106505;s:8:\"response\";a:0:{}s:12:\"translations\";a:0:{}s:9:\"no_update\";a:3:{s:19:\"akismet/akismet.php\";O:8:\"stdClass\":10:{s:2:\"id\";s:21:\"w.org/plugins/akismet\";s:4:\"slug\";s:7:\"akismet\";s:6:\"plugin\";s:19:\"akismet/akismet.php\";s:11:\"new_version\";s:5:\"5.7.2\";s:3:\"url\";s:38:\"https://wordpress.org/plugins/akismet/\";s:7:\"package\";s:56:\"https://downloads.wordpress.org/plugin/akismet.5.7.2.zip\";s:5:\"icons\";a:2:{s:2:\"2x\";s:60:\"https://ps.w.org/akismet/assets/icon-256x256.png?rev=2818463\";s:2:\"1x\";s:60:\"https://ps.w.org/akismet/assets/icon-128x128.png?rev=2818463\";}s:7:\"banners\";a:2:{s:2:\"2x\";s:63:\"https://ps.w.org/akismet/assets/banner-1544x500.png?rev=2900731\";s:2:\"1x\";s:62:\"https://ps.w.org/akismet/assets/banner-772x250.png?rev=2900731\";}s:11:\"banners_rtl\";a:0:{}s:8:\"requires\";s:3:\"5.8\";}s:9:\"hello.php\";O:8:\"stdClass\":10:{s:2:\"id\";s:25:\"w.org/plugins/hello-dolly\";s:4:\"slug\";s:11:\"hello-dolly\";s:6:\"plugin\";s:9:\"hello.php\";s:11:\"new_version\";s:5:\"1.7.2\";s:3:\"url\";s:42:\"https://wordpress.org/plugins/hello-dolly/\";s:7:\"package\";s:60:\"https://downloads.wordpress.org/plugin/hello-dolly.1.7.2.zip\";s:5:\"icons\";a:2:{s:2:\"2x\";s:64:\"https://ps.w.org/hello-dolly/assets/icon-256x256.jpg?rev=2052855\";s:2:\"1x\";s:64:\"https://ps.w.org/hello-dolly/assets/icon-128x128.jpg?rev=2052855\";}s:7:\"banners\";a:2:{s:2:\"2x\";s:67:\"https://ps.w.org/hello-dolly/assets/banner-1544x500.jpg?rev=2645582\";s:2:\"1x\";s:66:\"https://ps.w.org/hello-dolly/assets/banner-772x250.jpg?rev=2052855\";}s:11:\"banners_rtl\";a:0:{}s:8:\"requires\";s:3:\"4.6\";}s:27:\"woocommerce/woocommerce.php\";O:8:\"stdClass\":10:{s:2:\"id\";s:25:\"w.org/plugins/woocommerce\";s:4:\"slug\";s:11:\"woocommerce\";s:6:\"plugin\";s:27:\"woocommerce/woocommerce.php\";s:11:\"new_version\";s:6:\"11.3.0\";s:3:\"url\";s:42:\"https://wordpress.org/plugins/woocommerce/\";s:7:\"package\";s:61:\"https://downloads.wordpress.org/plugin/woocommerce.11.3.0.zip\";s:5:\"icons\";a:2:{s:2:\"1x\";s:56:\"https://ps.w.org/woocommerce/assets/icon.svg?rev=3640790\";s:3:\"svg\";s:56:\"https://ps.w.org/woocommerce/assets/icon.svg?rev=3640790\";}s:7:\"banners\";a:2:{s:2:\"2x\";s:67:\"https://ps.w.org/woocommerce/assets/banner-1544x500.png?rev=3640790\";s:2:\"1x\";s:66:\"https://ps.w.org/woocommerce/assets/banner-772x250.png?rev=3640790\";}s:11:\"banners_rtl\";a:0:{}s:8:\"requires\";s:3:\"7.0\";}}s:7:\"checked\";a:4:{s:19:\"akismet/akismet.php\";s:5:\"5.7.2\";s:31:\"brimloop-core/brimloop-core.php\";s:5:\"1.0.0\";s:9:\"hello.php\";s:5:\"1.7.2\";s:27:\"woocommerce/woocommerce.php\";s:6:\"11.3.0\";}}','off'),(440,'_site_transient_update_themes','O:8:\"stdClass\":5:{s:12:\"last_checked\";i:1795106506;s:7:\"checked\";a:4:{s:8:\"brimloop\";s:5:\"1.1.0\";s:16:\"twentytwentyfive\";s:3:\"1.5\";s:16:\"twentytwentyfour\";s:3:\"1.6\";s:17:\"twentytwentythree\";s:3:\"1.7\";}s:8:\"response\";a:0:{}s:9:\"no_update\";a:3:{s:16:\"twentytwentyfive\";a:6:{s:5:\"theme\";s:16:\"twentytwentyfive\";s:11:\"new_version\";s:3:\"1.5\";s:3:\"url\";s:46:\"https://wordpress.org/themes/twentytwentyfive/\";s:7:\"package\";s:62:\"https://downloads.wordpress.org/theme/twentytwentyfive.1.5.zip\";s:8:\"requires\";s:3:\"6.7\";s:12:\"requires_php\";s:3:\"7.2\";}s:16:\"twentytwentyfour\";a:6:{s:5:\"theme\";s:16:\"twentytwentyfour\";s:11:\"new_version\";s:3:\"1.6\";s:3:\"url\";s:46:\"https://wordpress.org/themes/twentytwentyfour/\";s:7:\"package\";s:62:\"https://downloads.wordpress.org/theme/twentytwentyfour.1.6.zip\";s:8:\"requires\";s:3:\"6.4\";s:12:\"requires_php\";s:3:\"7.0\";}s:17:\"twentytwentythree\";a:6:{s:5:\"theme\";s:17:\"twentytwentythree\";s:11:\"new_version\";s:3:\"1.7\";s:3:\"url\";s:47:\"https://wordpress.org/themes/twentytwentythree/\";s:7:\"package\";s:63:\"https://downloads.wordpress.org/theme/twentytwentythree.1.7.zip\";s:8:\"requires\";s:3:\"6.1\";s:12:\"requires_php\";s:3:\"5.6\";}}s:12:\"translations\";a:0:{}}','off'),(441,'_site_transient_timeout_browser_5b0da9ed8a15d7b4c5dd9aa5613cc1b1','1795336855','off'),(442,'_site_transient_browser_5b0da9ed8a15d7b4c5dd9aa5613cc1b1','a:10:{s:4:\"name\";s:7:\"unknown\";s:7:\"version\";s:0:\"\";s:8:\"platform\";s:0:\"\";s:10:\"update_url\";s:0:\"\";s:7:\"img_src\";s:0:\"\";s:11:\"img_src_ssl\";s:0:\"\";s:15:\"current_version\";s:0:\"\";s:7:\"upgrade\";b:0;s:8:\"insecure\";b:0;s:6:\"mobile\";b:0;}','off'),(443,'_site_transient_timeout_php_check_9ab7d1d0aab5d0d9977e61657de2d018','1795336856','off'),(444,'_site_transient_php_check_9ab7d1d0aab5d0d9977e61657de2d018','a:5:{s:19:\"recommended_version\";s:3:\"8.3\";s:15:\"minimum_version\";s:3:\"7.4\";s:12:\"is_supported\";b:1;s:9:\"is_secure\";b:1;s:13:\"is_acceptable\";b:1;}','off'),(447,'_transient_woocommerce_shipping_task_zone_count_transient','0','on'),(487,'_site_transient_timeout_wp_theme_files_patterns-3743b36e92a70b51704456bfbc3cc8e4','1795108253','off'),(488,'_site_transient_wp_theme_files_patterns-3743b36e92a70b51704456bfbc3cc8e4','a:2:{s:7:\"version\";s:5:\"1.1.0\";s:8:\"patterns\";a:0:{}}','off'),(534,'_transient_timeout_wc_related_26','1795193493','off'),(535,'_transient_wc_related_26','a:1:{s:50:\"limit=4&exclude_ids%5B0%5D=0&exclude_ids%5B1%5D=26\";a:4:{i:0;s:2:\"12\";i:1;s:2:\"13\";i:2;s:2:\"17\";i:3;s:2:\"22\";}}','off'),(485,'_transient_timeout_wc_blocks_query_5363a57d92ddac380bcea0733b79eaad','1797346915','off'),(486,'_transient_wc_blocks_query_5363a57d92ddac380bcea0733b79eaad','a:2:{s:7:\"version\";s:17:\"1794732057.391948\";s:5:\"value\";a:4:{i:0;i:30;i:1;i:29;i:2;i:28;i:3;i:27;}}','off'),(500,'_site_transient_update_core','O:8:\"stdClass\":4:{s:7:\"updates\";a:1:{i:0;O:8:\"stdClass\":10:{s:8:\"response\";s:6:\"latest\";s:8:\"download\";s:59:\"https://downloads.wordpress.org/release/wordpress-7.1.5.zip\";s:6:\"locale\";s:5:\"en_US\";s:8:\"packages\";O:8:\"stdClass\":5:{s:4:\"full\";s:59:\"https://downloads.wordpress.org/release/wordpress-7.1.5.zip\";s:10:\"no_content\";s:70:\"https://downloads.wordpress.org/release/wordpress-7.1.5-no-content.zip\";s:11:\"new_bundled\";s:71:\"https://downloads.wordpress.org/release/wordpress-7.1.5-new-bundled.zip\";s:7:\"partial\";s:0:\"\";s:8:\"rollback\";s:0:\"\";}s:7:\"current\";s:5:\"7.1.5\";s:7:\"version\";s:5:\"7.1.5\";s:11:\"php_version\";s:3:\"7.4\";s:13:\"mysql_version\";s:5:\"5.5.5\";s:11:\"new_bundled\";s:3:\"6.7\";s:15:\"partial_version\";s:0:\"\";}}s:12:\"last_checked\";i:1795107148;s:15:\"version_checked\";s:5:\"7.1.5\";s:12:\"translations\";a:0:{}}','off'),(511,'woocommerce_bacs_accounts','a:1:{i:0;a:6:{s:12:\"account_name\";s:19:\"Brimloop Refill Co.\";s:14:\"account_number\";s:8:\"00000000\";s:9:\"bank_name\";s:36:\"Example Bank (replace before launch)\";s:9:\"sort_code\";s:0:\"\";s:4:\"iban\";s:0:\"\";s:3:\"bic\";s:0:\"\";}}','auto'),(501,'auto_core_update_notified','a:4:{s:4:\"type\";s:7:\"success\";s:5:\"email\";s:17:\"admin@example.com\";s:7:\"version\";s:5:\"7.1.5\";s:9:\"timestamp\";i:1795106742;}','off'),(502,'_transient_health-check-site-status-result','{\"good\":16,\"recommended\":5,\"critical\":2}','on'),(536,'_transient_timeout_wc_related_28','1795193551','off'),(537,'_transient_wc_related_28','a:1:{s:50:\"limit=4&exclude_ids%5B0%5D=0&exclude_ids%5B1%5D=28\";a:1:{i:0;s:2:\"27\";}}','off'),(538,'_transient_timeout_wc_related_21','1795193563','off'),(539,'_transient_wc_related_21','a:1:{s:50:\"limit=4&exclude_ids%5B0%5D=0&exclude_ids%5B1%5D=21\";a:1:{i:0;s:2:\"20\";}}','off'),(540,'_transient_timeout_wc_related_30','1795193582','off'),(541,'_transient_wc_related_30','a:1:{s:50:\"limit=4&exclude_ids%5B0%5D=0&exclude_ids%5B1%5D=30\";a:1:{i:0;s:2:\"29\";}}','off'),(542,'_transient_timeout_wc_related_31','1795193505','off'),(543,'_transient_wc_related_31','a:1:{s:50:\"limit=4&exclude_ids%5B0%5D=0&exclude_ids%5B1%5D=31\";a:5:{i:0;s:2:\"12\";i:1;s:2:\"13\";i:2;s:2:\"17\";i:3;s:2:\"22\";i:4;s:2:\"26\";}}','off'),(544,'_transient_timeout_wc_related_22','1795193505','off'),(545,'_transient_wc_related_22','a:1:{s:50:\"limit=4&exclude_ids%5B0%5D=0&exclude_ids%5B1%5D=22\";a:4:{i:0;s:2:\"12\";i:1;s:2:\"13\";i:2;s:2:\"17\";i:3;s:2:\"26\";}}','off'),(546,'_transient_timeout_wc_related_15','1795193604','off'),(547,'_transient_wc_related_15','a:1:{s:50:\"limit=4&exclude_ids%5B0%5D=0&exclude_ids%5B1%5D=15\";a:2:{i:0;s:2:\"11\";i:1;s:2:\"14\";}}','off'),(550,'_transient_timeout_wc_related_13','1795193515','off'),(549,'wc_pending_batch_processes','a:0:{}','off'),(560,'_transient_timeout_wc_related_24','1795193649','off'),(551,'_transient_wc_related_13','a:1:{s:50:\"limit=4&exclude_ids%5B0%5D=0&exclude_ids%5B1%5D=13\";a:4:{i:0;s:2:\"12\";i:1;s:2:\"17\";i:2;s:2:\"22\";i:3;s:2:\"26\";}}','off'),(552,'_transient_timeout_wc_related_20','1795193612','off'),(553,'_transient_wc_related_20','a:1:{s:50:\"limit=4&exclude_ids%5B0%5D=0&exclude_ids%5B1%5D=20\";a:1:{i:0;s:2:\"21\";}}','off'),(559,'_transient_wc_related_27','a:1:{s:50:\"limit=4&exclude_ids%5B0%5D=0&exclude_ids%5B1%5D=27\";a:1:{i:0;s:2:\"28\";}}','off'),(557,'_transient_wc_related_18','a:1:{s:50:\"limit=4&exclude_ids%5B0%5D=0&exclude_ids%5B1%5D=18\";a:2:{i:0;s:2:\"16\";i:1;s:2:\"19\";}}','off'),(558,'_transient_timeout_wc_related_27','1795193639','off'),(561,'_transient_wc_related_24','a:1:{s:50:\"limit=4&exclude_ids%5B0%5D=0&exclude_ids%5B1%5D=24\";a:1:{i:0;s:2:\"23\";}}','off'),(562,'_transient_timeout_blc_rl_track_45229b29e1710bb5dbf57f9a888d927c','1795107808','off'),(563,'_transient_blc_rl_track_45229b29e1710bb5dbf57f9a888d927c','2','off');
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
) ENGINE=MyISAM AUTO_INCREMENT=734 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_postmeta`
--

LOCK TABLES `wp_postmeta` WRITE;
/*!40000 ALTER TABLE `wp_postmeta` DISABLE KEYS */;
INSERT INTO `wp_postmeta` VALUES (1,2,'_wp_page_template','default'),(2,3,'_wp_page_template','default'),(3,5,'_wp_attached_file','woocommerce-placeholder.webp'),(4,5,'_wp_attachment_metadata','a:6:{s:5:\"width\";i:1200;s:6:\"height\";i:1200;s:4:\"file\";s:28:\"woocommerce-placeholder.webp\";s:8:\"filesize\";i:9892;s:5:\"sizes\";a:7:{s:21:\"woocommerce_thumbnail\";a:6:{s:4:\"file\";s:36:\"woocommerce-placeholder-640x640.webp\";s:5:\"width\";i:640;s:6:\"height\";i:640;s:9:\"mime-type\";s:10:\"image/webp\";s:8:\"filesize\";i:3218;s:9:\"uncropped\";b:0;}s:29:\"woocommerce_gallery_thumbnail\";a:5:{s:4:\"file\";s:36:\"woocommerce-placeholder-100x100.webp\";s:5:\"width\";i:100;s:6:\"height\";i:100;s:9:\"mime-type\";s:10:\"image/webp\";s:8:\"filesize\";i:430;}s:18:\"woocommerce_single\";a:5:{s:4:\"file\";s:38:\"woocommerce-placeholder-1000x1000.webp\";s:5:\"width\";i:1000;s:6:\"height\";i:1000;s:9:\"mime-type\";s:10:\"image/webp\";s:8:\"filesize\";i:5958;}s:6:\"medium\";a:5:{s:4:\"file\";s:36:\"woocommerce-placeholder-300x300.webp\";s:5:\"width\";i:300;s:6:\"height\";i:300;s:9:\"mime-type\";s:10:\"image/webp\";s:8:\"filesize\";i:1362;}s:5:\"large\";a:5:{s:4:\"file\";s:38:\"woocommerce-placeholder-1024x1024.webp\";s:5:\"width\";i:1024;s:6:\"height\";i:1024;s:9:\"mime-type\";s:10:\"image/webp\";s:8:\"filesize\";i:6032;}s:9:\"thumbnail\";a:5:{s:4:\"file\";s:36:\"woocommerce-placeholder-150x150.webp\";s:5:\"width\";i:150;s:6:\"height\";i:150;s:9:\"mime-type\";s:10:\"image/webp\";s:8:\"filesize\";i:662;}s:12:\"medium_large\";a:5:{s:4:\"file\";s:36:\"woocommerce-placeholder-768x768.webp\";s:5:\"width\";i:768;s:6:\"height\";i:768;s:9:\"mime-type\";s:10:\"image/webp\";s:8:\"filesize\";i:4240;}}s:10:\"image_meta\";a:13:{s:8:\"aperture\";s:1:\"0\";s:6:\"credit\";s:0:\"\";s:6:\"camera\";s:0:\"\";s:7:\"caption\";s:0:\"\";s:17:\"created_timestamp\";s:1:\"0\";s:9:\"copyright\";s:0:\"\";s:12:\"focal_length\";s:1:\"0\";s:3:\"iso\";s:1:\"0\";s:13:\"shutter_speed\";s:1:\"0\";s:5:\"title\";s:0:\"\";s:11:\"orientation\";s:1:\"0\";s:8:\"keywords\";a:0:{}s:3:\"alt\";s:0:\"\";}}'),(5,11,'_sku','BL-KI-001'),(6,11,'_regular_price','12'),(7,11,'total_sales','412'),(8,11,'_tax_status','taxable'),(9,11,'_tax_class',''),(10,11,'_manage_stock','yes'),(11,11,'_backorders','no'),(12,11,'_sold_individually','no'),(13,11,'_weight','0.6'),(14,11,'_virtual','no'),(15,11,'_downloadable','no'),(16,11,'_download_limit','-1'),(17,11,'_download_expiry','-1'),(18,11,'_stock','58'),(19,11,'_stock_status','instock'),(20,11,'_wc_average_rating','5.00'),(21,11,'_wc_review_count','2'),(22,11,'_product_version','11.3.0'),(23,11,'_price','12'),(24,11,'_bl_badge','Best seller'),(25,11,'_bl_format','spray'),(26,11,'_bl_size','16 fl oz / 473 ml'),(27,11,'_bl_surfaces','Counters and sealed stone\nStovetops and splashbacks\nTables and high chairs\nFridges and cupboard doors'),(28,11,'_bl_ingredients','Plant-derived surfactant (from coconut)\nCitric acid\nLemon peel and lemon-leaf essential oils\nWater'),(29,11,'_bl_refillable','yes'),(30,12,'_sku','BL-RF-001'),(31,12,'_regular_price','14'),(32,12,'total_sales','288'),(33,12,'_tax_status','taxable'),(34,12,'_tax_class',''),(35,12,'_manage_stock','yes'),(36,12,'_backorders','no'),(37,12,'_sold_individually','no'),(38,12,'_weight','0.6'),(39,12,'_virtual','no'),(40,12,'_downloadable','no'),(41,12,'_download_limit','-1'),(42,12,'_download_expiry','-1'),(43,12,'_stock','60'),(44,12,'_stock_status','instock'),(45,12,'_wc_average_rating','4.33'),(46,12,'_wc_review_count','3'),(47,12,'_product_version','11.3.0'),(48,12,'_price','14'),(49,12,'_bl_badge','Refill'),(50,12,'_bl_format','concentrate'),(51,12,'_bl_size','32 fl oz / 946 ml'),(52,12,'_bl_makes','2'),(53,12,'_bl_plastic_saved','90'),(54,12,'_bl_surfaces','Counters and sealed stone\nStovetops and splashbacks\nTables and high chairs\nFridges and cupboard doors'),(55,12,'_bl_ingredients','Plant-derived surfactant (from coconut)\nCitric acid\nLemon peel and lemon-leaf essential oils\nWater'),(56,12,'_bl_refillable','yes'),(57,13,'_sku','BL-RF-002'),(58,13,'_regular_price','16'),(59,13,'total_sales','356'),(60,13,'_tax_status','taxable'),(61,13,'_tax_class',''),(62,13,'_manage_stock','yes'),(63,13,'_backorders','no'),(64,13,'_sold_individually','no'),(65,13,'_weight','0.6'),(66,13,'_virtual','no'),(67,13,'_downloadable','no'),(68,13,'_download_limit','-1'),(69,13,'_download_expiry','-1'),(70,13,'_stock','60'),(71,13,'_stock_status','instock'),(72,13,'_wc_average_rating','4.00'),(73,13,'_wc_review_count','2'),(74,13,'_product_version','11.3.0'),(75,13,'_price','16'),(76,13,'_bl_badge','Least plastic'),(77,13,'_bl_format','tablet'),(78,13,'_bl_size','10 tablets'),(79,13,'_bl_makes','10'),(80,13,'_bl_plastic_saved','450'),(81,13,'_bl_surfaces','Counters and sealed stone\nStovetops and splashbacks\nTables and high chairs\nFridges and cupboard doors'),(82,13,'_bl_ingredients','Sodium bicarbonate\nCitric acid\nPlant-derived surfactant\nLemon-leaf essential oil'),(83,13,'_bl_refillable','yes'),(84,14,'_sku','BL-KI-002'),(85,14,'_regular_price','14'),(86,14,'total_sales','301'),(87,14,'_tax_status','taxable'),(88,14,'_tax_class',''),(89,14,'_manage_stock','yes'),(90,14,'_backorders','no'),(91,14,'_sold_individually','no'),(92,14,'_weight','0.6'),(93,14,'_virtual','no'),(94,14,'_downloadable','no'),(95,14,'_download_limit','-1'),(96,14,'_download_expiry','-1'),(97,14,'_stock','60'),(98,14,'_stock_status','instock'),(99,14,'_wc_average_rating','5.00'),(100,14,'_wc_review_count','3'),(101,14,'_product_version','11.3.0'),(102,14,'_price','14'),(103,14,'_bl_badge',''),(104,14,'_bl_format','liquid'),(105,14,'_bl_size','16 fl oz / 473 ml'),(106,14,'_bl_surfaces','Dishes and glassware\nPots and pans (including cast iron, rinsed and dried)\nReusable bottles and lunch boxes'),(107,14,'_bl_ingredients','Plant-derived surfactants\nGlycerin\nBergamot and eucalyptus essential oils\nWater'),(108,14,'_bl_refillable','yes'),(109,15,'_sku','BL-KI-003'),(110,15,'_regular_price','9'),(111,15,'total_sales','174'),(112,15,'_tax_status','taxable'),(113,15,'_tax_class',''),(114,15,'_manage_stock','yes'),(115,15,'_backorders','no'),(116,15,'_sold_individually','no'),(117,15,'_weight','0.6'),(118,15,'_virtual','no'),(119,15,'_downloadable','no'),(120,15,'_download_limit','-1'),(121,15,'_download_expiry','-1'),(122,15,'_stock','60'),(123,15,'_stock_status','instock'),(124,15,'_wc_average_rating','4.50'),(125,15,'_wc_review_count','2'),(126,15,'_product_version','11.3.0'),(127,15,'_price','9'),(128,15,'_bl_badge',''),(129,15,'_bl_format','bar'),(130,15,'_bl_size','6 oz / 170 g'),(131,15,'_bl_plastic_saved','60'),(132,15,'_bl_surfaces','Dishes and pans\nStained mugs\nSink and draining board'),(133,15,'_bl_ingredients','Saponified coconut and rapeseed oils\nSodium bicarbonate\nNo added fragrance'),(134,15,'_bl_refillable','no'),(135,16,'_sku','BL-BA-001'),(136,16,'_regular_price','12'),(137,16,'total_sales','244'),(138,16,'_tax_status','taxable'),(139,16,'_tax_class',''),(140,16,'_manage_stock','yes'),(141,16,'_backorders','no'),(142,16,'_sold_individually','no'),(143,16,'_weight','0.6'),(144,16,'_virtual','no'),(145,16,'_downloadable','no'),(146,16,'_download_limit','-1'),(147,16,'_download_expiry','-1'),(148,16,'_stock','60'),(149,16,'_stock_status','instock'),(150,16,'_wc_average_rating','4.00'),(151,16,'_wc_review_count','3'),(152,16,'_product_version','11.3.0'),(153,16,'_price','12'),(154,16,'_bl_badge','New'),(155,16,'_bl_format','spray'),(156,16,'_bl_size','16 fl oz / 473 ml'),(157,16,'_bl_surfaces','Taps and shower screens\nTiles and grout\nSinks, baths and toilets (outside)'),(158,16,'_bl_ingredients','Lactic acid (plant-derived)\nPlant-derived surfactant\nSpearmint essential oil\nWater'),(159,16,'_bl_refillable','yes'),(160,17,'_sku','BL-RF-003'),(161,17,'_regular_price','11'),(162,17,'total_sales','198'),(163,17,'_tax_status','taxable'),(164,17,'_tax_class',''),(165,17,'_manage_stock','yes'),(166,17,'_backorders','no'),(167,17,'_sold_individually','no'),(168,17,'_weight','0.6'),(169,17,'_virtual','no'),(170,17,'_downloadable','no'),(171,17,'_download_limit','-1'),(172,17,'_download_expiry','-1'),(173,17,'_stock','60'),(174,17,'_stock_status','instock'),(175,17,'_wc_average_rating','5.00'),(176,17,'_wc_review_count','2'),(177,17,'_product_version','11.3.0'),(178,17,'_price','11'),(179,17,'_bl_badge','Refill'),(180,17,'_bl_format','tablet'),(181,17,'_bl_size','6 tablets'),(182,17,'_bl_makes','6'),(183,17,'_bl_plastic_saved','270'),(184,17,'_bl_surfaces','Taps and shower screens\nTiles and grout\nSinks and baths'),(185,17,'_bl_ingredients','Lactic acid\nSodium bicarbonate\nSpearmint essential oil'),(186,17,'_bl_refillable','yes'),(187,18,'_sku','BL-BA-002'),(188,18,'_regular_price','13'),(189,18,'total_sales','167'),(190,18,'_tax_status','taxable'),(191,18,'_tax_class',''),(192,18,'_manage_stock','yes'),(193,18,'_backorders','no'),(194,18,'_sold_individually','no'),(195,18,'_weight','0.6'),(196,18,'_virtual','no'),(197,18,'_downloadable','no'),(198,18,'_download_limit','-1'),(199,18,'_download_expiry','-1'),(200,18,'_stock','5'),(201,18,'_stock_status','instock'),(202,18,'_wc_average_rating','4.67'),(203,18,'_wc_review_count','3'),(204,18,'_product_version','11.3.0'),(205,18,'_price','13'),(206,18,'_bl_badge',''),(207,18,'_bl_format','tablet'),(208,18,'_bl_size','30 tabs in a card tube'),(209,18,'_bl_plastic_saved','140'),(210,18,'_bl_surfaces','Toilet bowls'),(211,18,'_bl_ingredients','Citric acid\nSodium bicarbonate\nSpearmint essential oil'),(212,18,'_bl_refillable','yes'),(213,19,'_sku','BL-BA-003'),(214,19,'_regular_price','12'),(215,19,'total_sales','133'),(216,19,'_tax_status','taxable'),(217,19,'_tax_class',''),(218,19,'_manage_stock','yes'),(219,19,'_backorders','no'),(220,19,'_sold_individually','no'),(221,19,'_weight','0.6'),(222,19,'_virtual','no'),(223,19,'_downloadable','no'),(224,19,'_download_limit','-1'),(225,19,'_download_expiry','-1'),(226,19,'_stock','60'),(227,19,'_stock_status','instock'),(228,19,'_wc_average_rating','4.50'),(229,19,'_wc_review_count','2'),(230,19,'_product_version','11.3.0'),(231,19,'_price','12'),(232,19,'_bl_badge',''),(233,19,'_bl_format','spray'),(234,19,'_bl_size','16 fl oz / 473 ml'),(235,19,'_bl_surfaces','Mirrors and windows\nGlass shower screens\nStainless steel'),(236,19,'_bl_ingredients','Plant-derived alcohol\nPlant-derived surfactant\nWater'),(237,19,'_bl_refillable','yes'),(238,20,'_sku','BL-LA-001'),(239,20,'_regular_price','18'),(240,20,'total_sales','339'),(241,20,'_tax_status','taxable'),(242,20,'_tax_class',''),(243,20,'_manage_stock','yes'),(244,20,'_backorders','no'),(245,20,'_sold_individually','no'),(246,20,'_weight','0.6'),(247,20,'_virtual','no'),(248,20,'_downloadable','no'),(249,20,'_download_limit','-1'),(250,20,'_download_expiry','-1'),(251,20,'_stock','60'),(252,20,'_stock_status','instock'),(253,20,'_wc_average_rating','4.33'),(254,20,'_wc_review_count','3'),(255,20,'_product_version','11.3.0'),(256,20,'_price','18'),(257,20,'_bl_badge','Best seller'),(258,20,'_bl_format','liquid'),(259,20,'_bl_size','32 fl oz / 946 ml · 64 loads'),(260,20,'_bl_surfaces','Everyday cottons and synthetics\nBaby clothes\nGym kit (add an extra half-dose)'),(261,20,'_bl_ingredients','Plant-derived surfactants\nEnzymes\nBergamot essential oil\nWater'),(262,20,'_bl_refillable','yes'),(263,21,'_sku','BL-LA-002'),(264,21,'_regular_price','22'),(265,21,'total_sales','112'),(266,21,'_tax_status','taxable'),(267,21,'_tax_class',''),(268,21,'_manage_stock','yes'),(269,21,'_backorders','no'),(270,21,'_sold_individually','no'),(271,21,'_weight','0.6'),(272,21,'_virtual','no'),(273,21,'_downloadable','no'),(274,21,'_download_limit','-1'),(275,21,'_download_expiry','-1'),(276,21,'_stock','60'),(277,21,'_stock_status','instock'),(278,21,'_wc_average_rating','4.50'),(279,21,'_wc_review_count','2'),(280,21,'_product_version','11.3.0'),(281,21,'_price','22'),(282,21,'_bl_badge',''),(283,21,'_bl_format','powder'),(284,21,'_bl_size','2.2 lb / 1 kg · 50 loads'),(285,21,'_bl_plastic_saved','120'),(286,21,'_bl_surfaces','Whites and light colours\nTowels and bedding\nSensitive skin'),(287,21,'_bl_ingredients','Sodium carbonate\nSodium percarbonate\nPlant-derived surfactant'),(288,21,'_bl_refillable','yes'),(289,22,'_sku','BL-RF-004'),(290,22,'_regular_price','34'),(291,22,'_sale_price','30'),(292,22,'total_sales','151'),(293,22,'_tax_status','taxable'),(294,22,'_tax_class',''),(295,22,'_manage_stock','yes'),(296,22,'_backorders','no'),(297,22,'_sold_individually','no'),(298,22,'_weight','0.6'),(299,22,'_virtual','no'),(300,22,'_downloadable','no'),(301,22,'_download_limit','-1'),(302,22,'_download_expiry','-1'),(303,22,'_stock','60'),(304,22,'_stock_status','instock'),(305,22,'_wc_average_rating','4.67'),(306,22,'_wc_review_count','3'),(307,22,'_product_version','11.3.0'),(308,22,'_price','30'),(309,22,'_bl_badge','Refill'),(310,22,'_bl_format','concentrate'),(311,22,'_bl_size','96 fl oz / 2.8 l · 192 loads'),(312,22,'_bl_makes','3'),(313,22,'_bl_plastic_saved','180'),(314,22,'_bl_surfaces','Everyday cottons and synthetics\nBaby clothes'),(315,22,'_bl_ingredients','Plant-derived surfactants\nEnzymes\nBergamot essential oil\nWater'),(316,22,'_bl_refillable','yes'),(317,23,'_sku','BL-FL-001'),(318,23,'_regular_price','16'),(319,23,'total_sales','126'),(320,23,'_tax_status','taxable'),(321,23,'_tax_class',''),(322,23,'_manage_stock','yes'),(323,23,'_backorders','no'),(324,23,'_sold_individually','no'),(325,23,'_weight','0.6'),(326,23,'_virtual','no'),(327,23,'_downloadable','no'),(328,23,'_download_limit','-1'),(329,23,'_download_expiry','-1'),(330,23,'_stock','60'),(331,23,'_stock_status','instock'),(332,23,'_wc_average_rating','4.00'),(333,23,'_wc_review_count','2'),(334,23,'_product_version','11.3.0'),(335,23,'_price','16'),(336,23,'_bl_badge',''),(337,23,'_bl_format','concentrate'),(338,23,'_bl_size','16 fl oz / 473 ml · 40 buckets'),(339,23,'_bl_surfaces','Sealed wood and laminate\nTile and vinyl\nSealed stone'),(340,23,'_bl_ingredients','Plant-derived surfactant\nCitric acid\nLemon-leaf essential oil\nWater'),(341,23,'_bl_refillable','yes'),(342,24,'_sku','BL-FL-002'),(343,24,'_regular_price','15'),(344,24,'total_sales','84'),(345,24,'_tax_status','taxable'),(346,24,'_tax_class',''),(347,24,'_manage_stock','yes'),(348,24,'_backorders','no'),(349,24,'_sold_individually','no'),(350,24,'_weight','0.6'),(351,24,'_virtual','no'),(352,24,'_downloadable','no'),(353,24,'_download_limit','-1'),(354,24,'_download_expiry','-1'),(355,24,'_stock','60'),(356,24,'_stock_status','instock'),(357,24,'_wc_average_rating','4.67'),(358,24,'_wc_review_count','3'),(359,24,'_product_version','11.3.0'),(360,24,'_price','15'),(361,24,'_bl_badge',''),(362,24,'_bl_format','spray'),(363,24,'_bl_size','12 fl oz / 355 ml'),(364,24,'_bl_surfaces','Sealed wooden furniture\nStone worktops\nDoors and banisters'),(365,24,'_bl_ingredients','Plant-derived oils\nPlant-derived surfactant\nBergamot essential oil\nWater'),(366,24,'_bl_refillable','no'),(367,25,'_sku','BL-HS-001'),(368,25,'_regular_price','14'),(369,25,'total_sales','222'),(370,25,'_tax_status','taxable'),(371,25,'_tax_class',''),(372,25,'_manage_stock','yes'),(373,25,'_backorders','no'),(374,25,'_sold_individually','no'),(375,25,'_weight','0.6'),(376,25,'_virtual','no'),(377,25,'_downloadable','no'),(378,25,'_download_limit','-1'),(379,25,'_download_expiry','-1'),(380,25,'_stock','60'),(381,25,'_stock_status','instock'),(382,25,'_wc_average_rating','4.50'),(383,25,'_wc_review_count','2'),(384,25,'_product_version','11.3.0'),(385,25,'_price','14'),(386,25,'_bl_badge',''),(387,25,'_bl_format','liquid'),(388,25,'_bl_size','9 fl oz / 266 ml glass'),(389,25,'_bl_surfaces','Hands (kitchen and bathroom)'),(390,25,'_bl_ingredients','Plant-derived surfactants\nGlycerin\nAloe vera\nBergamot essential oil'),(391,25,'_bl_refillable','yes'),(392,26,'_sku','BL-RF-005'),(393,26,'_regular_price','9'),(394,26,'total_sales','205'),(395,26,'_tax_status','taxable'),(396,26,'_tax_class',''),(397,26,'_manage_stock','yes'),(398,26,'_backorders','no'),(399,26,'_sold_individually','no'),(400,26,'_weight','0.6'),(401,26,'_virtual','no'),(402,26,'_downloadable','no'),(403,26,'_download_limit','-1'),(404,26,'_download_expiry','-1'),(405,26,'_stock','60'),(406,26,'_stock_status','instock'),(407,26,'_wc_average_rating','4.33'),(408,26,'_wc_review_count','3'),(409,26,'_product_version','11.3.0'),(410,26,'_price','9'),(411,26,'_bl_badge','Refill'),(412,26,'_bl_format','tablet'),(413,26,'_bl_size','4 tablets'),(414,26,'_bl_makes','4'),(415,26,'_bl_plastic_saved','160'),(416,26,'_bl_surfaces','Hands'),(417,26,'_bl_ingredients','Plant-derived surfactants\nGlycerin\nSpearmint essential oil'),(418,26,'_bl_refillable','yes'),(419,27,'_sku','BL-KIT-001'),(420,27,'_regular_price','64'),(421,27,'_sale_price','56'),(422,27,'total_sales','263'),(423,27,'_tax_status','taxable'),(424,27,'_tax_class',''),(425,27,'_manage_stock','yes'),(426,27,'_backorders','no'),(427,27,'_sold_individually','no'),(428,27,'_weight','0.6'),(429,27,'_virtual','no'),(430,27,'_downloadable','no'),(431,27,'_download_limit','-1'),(432,27,'_download_expiry','-1'),(433,27,'_stock','60'),(434,27,'_stock_status','instock'),(435,27,'_wc_average_rating','0'),(436,27,'_wc_review_count','0'),(437,27,'_product_version','11.3.0'),(438,27,'_price','56'),(439,27,'_bl_badge','Gift-ready'),(440,27,'_bl_format','kit'),(441,27,'_bl_size','3 bottles + 6 tablets'),(442,27,'_bl_makes','6'),(443,27,'_bl_plastic_saved','270'),(444,27,'_bl_surfaces','Kitchen\nBathroom\nGlass and mirrors'),(445,27,'_bl_ingredients','See each product page for full ingredients.'),(446,27,'_bl_refillable','no'),(447,28,'_sku','BL-KIT-002'),(448,28,'_regular_price','32'),(449,28,'total_sales','141'),(450,28,'_tax_status','taxable'),(451,28,'_tax_class',''),(452,28,'_manage_stock','yes'),(453,28,'_backorders','no'),(454,28,'_sold_individually','no'),(455,28,'_weight','0.6'),(456,28,'_virtual','no'),(457,28,'_downloadable','no'),(458,28,'_download_limit','-1'),(459,28,'_download_expiry','-1'),(460,28,'_stock','60'),(461,28,'_stock_status','instock'),(462,28,'_wc_average_rating','0'),(463,28,'_wc_review_count','0'),(464,28,'_product_version','11.3.0'),(465,28,'_price','32'),(466,28,'_bl_badge',''),(467,28,'_bl_format','kit'),(468,28,'_bl_size','2 bottles + 2 tablets'),(469,28,'_bl_makes','2'),(470,28,'_bl_plastic_saved','90'),(471,28,'_bl_surfaces','Kitchen surfaces\nDishes'),(472,28,'_bl_ingredients','See each product page for full ingredients.'),(473,28,'_bl_refillable','no'),(474,29,'_sku','BL-TL-001'),(475,29,'_regular_price','9'),(476,29,'total_sales','119'),(477,29,'_tax_status','taxable'),(478,29,'_tax_class',''),(479,29,'_manage_stock','yes'),(480,29,'_backorders','no'),(481,29,'_sold_individually','no'),(482,29,'_weight','0.6'),(483,29,'_virtual','no'),(484,29,'_downloadable','no'),(485,29,'_download_limit','-1'),(486,29,'_download_expiry','-1'),(487,29,'_stock','60'),(488,29,'_stock_status','instock'),(489,29,'_wc_average_rating','0'),(490,29,'_wc_review_count','0'),(491,29,'_product_version','11.3.0'),(492,29,'_price','9'),(493,29,'_bl_badge',''),(494,29,'_bl_format','tool'),(495,29,'_bl_size','Beech handle, replaceable head'),(496,29,'_bl_surfaces','Dishes and pans\nVeg scrubbing'),(497,29,'_bl_ingredients','FSC beech wood\nCoconut fibre\nGalvanised wire'),(498,29,'_bl_refillable','no'),(499,30,'_sku','BL-TL-002'),(500,30,'_regular_price','10'),(501,30,'total_sales','97'),(502,30,'_tax_status','taxable'),(503,30,'_tax_class',''),(504,30,'_manage_stock','yes'),(505,30,'_backorders','no'),(506,30,'_sold_individually','no'),(507,30,'_weight','0.6'),(508,30,'_virtual','no'),(509,30,'_downloadable','no'),(510,30,'_download_limit','-1'),(511,30,'_download_expiry','-1'),(512,30,'_stock','60'),(513,30,'_stock_status','instock'),(514,30,'_wc_average_rating','0'),(515,30,'_wc_review_count','0'),(516,30,'_product_version','11.3.0'),(517,30,'_price','10'),(518,30,'_bl_badge',''),(519,30,'_bl_format','tool'),(520,30,'_bl_size','5 cloths, 7 × 8 in'),(521,30,'_bl_surfaces','Counters and spills\nGlass and mirrors'),(522,30,'_bl_ingredients','Plant cellulose\nCotton'),(523,30,'_bl_refillable','no'),(524,31,'_sku','BL-CLUB-1'),(525,31,'_regular_price','29'),(526,31,'total_sales','0'),(527,31,'_tax_status','taxable'),(528,31,'_tax_class',''),(529,31,'_manage_stock','no'),(530,31,'_backorders','no'),(531,31,'_sold_individually','yes'),(532,31,'_virtual','yes'),(533,31,'_downloadable','no'),(534,31,'_download_limit','-1'),(535,31,'_download_expiry','-1'),(536,31,'_stock',NULL),(537,31,'_stock_status','instock'),(538,31,'_wc_average_rating','0'),(539,31,'_wc_review_count','0'),(540,31,'_product_version','11.3.0'),(541,31,'_price','29'),(542,31,'_bl_badge',''),(543,31,'_bl_format',''),(544,31,'_bl_size',''),(545,31,'_bl_surfaces',''),(546,31,'_bl_ingredients',''),(547,31,'_bl_refillable','no'),(548,11,'_wc_rating_count','a:1:{i:5;i:2;}'),(549,12,'_wc_rating_count','a:2:{i:4;i:2;i:5;i:1;}'),(550,13,'_wc_rating_count','a:2:{i:5;i:1;i:3;i:1;}'),(551,14,'_wc_rating_count','a:1:{i:5;i:3;}'),(552,15,'_wc_rating_count','a:2:{i:4;i:1;i:5;i:1;}'),(553,16,'_wc_rating_count','a:3:{i:4;i:1;i:5;i:1;i:3;i:1;}'),(554,17,'_wc_rating_count','a:1:{i:5;i:2;}'),(555,18,'_wc_rating_count','a:2:{i:5;i:2;i:4;i:1;}'),(556,19,'_wc_rating_count','a:2:{i:4;i:1;i:5;i:1;}'),(557,20,'_wc_rating_count','a:2:{i:3;i:1;i:5;i:2;}'),(558,21,'_wc_rating_count','a:2:{i:5;i:1;i:4;i:1;}'),(559,22,'_wc_rating_count','a:2:{i:5;i:2;i:4;i:1;}'),(560,23,'_wc_rating_count','a:2:{i:3;i:1;i:5;i:1;}'),(561,24,'_wc_rating_count','a:2:{i:5;i:2;i:4;i:1;}'),(562,25,'_wc_rating_count','a:2:{i:5;i:1;i:4;i:1;}'),(563,26,'_wc_rating_count','a:2:{i:5;i:2;i:3;i:1;}'),(564,33,'_wp_page_template','page-templates/template-booking.php'),(565,34,'_wp_page_template','page-templates/template-pricing.php'),(566,35,'_wp_page_template','page-templates/template-reviews.php'),(567,36,'_wp_page_template','page-templates/template-compare.php'),(568,37,'_wp_page_template','page-templates/template-track-order.php'),(721,2,'_wp_trash_meta_time','1795106945'),(720,2,'_wp_trash_meta_status','publish'),(572,1,'_wp_trash_meta_status','publish'),(573,1,'_wp_trash_meta_time','1794730116'),(574,1,'_wp_desired_post_slug','hello-world'),(575,1,'_wp_trash_meta_comments_status','a:1:{i:1;s:1:\"1\";}'),(576,44,'_menu_item_type','post_type'),(577,44,'_menu_item_menu_item_parent','0'),(578,44,'_menu_item_object_id','6'),(579,44,'_menu_item_object','page'),(580,44,'_menu_item_target',''),(581,44,'_menu_item_classes','a:1:{i:0;s:0:\"\";}'),(582,44,'_menu_item_xfn',''),(583,44,'_menu_item_url',''),(584,45,'_menu_item_type','post_type'),(585,45,'_menu_item_menu_item_parent','0'),(586,45,'_menu_item_object_id','34'),(587,45,'_menu_item_object','page'),(588,45,'_menu_item_target',''),(589,45,'_menu_item_classes','a:1:{i:0;s:0:\"\";}'),(590,45,'_menu_item_xfn',''),(591,45,'_menu_item_url',''),(592,46,'_menu_item_type','post_type'),(593,46,'_menu_item_menu_item_parent','0'),(594,46,'_menu_item_object_id','36'),(595,46,'_menu_item_object','page'),(596,46,'_menu_item_target',''),(597,46,'_menu_item_classes','a:1:{i:0;s:0:\"\";}'),(598,46,'_menu_item_xfn',''),(599,46,'_menu_item_url',''),(600,47,'_menu_item_type','post_type'),(601,47,'_menu_item_menu_item_parent','0'),(602,47,'_menu_item_object_id','35'),(603,47,'_menu_item_object','page'),(604,47,'_menu_item_target',''),(605,47,'_menu_item_classes','a:1:{i:0;s:0:\"\";}'),(606,47,'_menu_item_xfn',''),(607,47,'_menu_item_url',''),(608,48,'_menu_item_type','post_type'),(609,48,'_menu_item_menu_item_parent','0'),(610,48,'_menu_item_object_id','33'),(611,48,'_menu_item_object','page'),(612,48,'_menu_item_target',''),(613,48,'_menu_item_classes','a:1:{i:0;s:0:\"\";}'),(614,48,'_menu_item_xfn',''),(615,48,'_menu_item_url',''),(616,49,'_menu_item_type','post_type'),(617,49,'_menu_item_menu_item_parent','0'),(618,49,'_menu_item_object_id','39'),(619,49,'_menu_item_object','page'),(620,49,'_menu_item_target',''),(621,49,'_menu_item_classes','a:1:{i:0;s:0:\"\";}'),(622,49,'_menu_item_xfn',''),(623,49,'_menu_item_url',''),(624,50,'_menu_item_type','taxonomy'),(625,50,'_menu_item_menu_item_parent','0'),(626,50,'_menu_item_object_id','16'),(627,50,'_menu_item_object','product_cat'),(628,50,'_menu_item_target',''),(629,50,'_menu_item_classes','a:1:{i:0;s:0:\"\";}'),(630,50,'_menu_item_xfn',''),(631,50,'_menu_item_url',''),(632,51,'_menu_item_type','taxonomy'),(633,51,'_menu_item_menu_item_parent','0'),(634,51,'_menu_item_object_id','17'),(635,51,'_menu_item_object','product_cat'),(636,51,'_menu_item_target',''),(637,51,'_menu_item_classes','a:1:{i:0;s:0:\"\";}'),(638,51,'_menu_item_xfn',''),(639,51,'_menu_item_url',''),(640,52,'_menu_item_type','taxonomy'),(641,52,'_menu_item_menu_item_parent','0'),(642,52,'_menu_item_object_id','18'),(643,52,'_menu_item_object','product_cat'),(644,52,'_menu_item_target',''),(645,52,'_menu_item_classes','a:1:{i:0;s:0:\"\";}'),(646,52,'_menu_item_xfn',''),(647,52,'_menu_item_url',''),(648,53,'_menu_item_type','taxonomy'),(649,53,'_menu_item_menu_item_parent','0'),(650,53,'_menu_item_object_id','19'),(651,53,'_menu_item_object','product_cat'),(652,53,'_menu_item_target',''),(653,53,'_menu_item_classes','a:1:{i:0;s:0:\"\";}'),(654,53,'_menu_item_xfn',''),(655,53,'_menu_item_url',''),(656,54,'_menu_item_type','taxonomy'),(657,54,'_menu_item_menu_item_parent','0'),(658,54,'_menu_item_object_id','20'),(659,54,'_menu_item_object','product_cat'),(660,54,'_menu_item_target',''),(661,54,'_menu_item_classes','a:1:{i:0;s:0:\"\";}'),(662,54,'_menu_item_xfn',''),(663,54,'_menu_item_url',''),(664,55,'_menu_item_type','taxonomy'),(665,55,'_menu_item_menu_item_parent','0'),(666,55,'_menu_item_object_id','21'),(667,55,'_menu_item_object','product_cat'),(668,55,'_menu_item_target',''),(669,55,'_menu_item_classes','a:1:{i:0;s:0:\"\";}'),(670,55,'_menu_item_xfn',''),(671,55,'_menu_item_url',''),(672,56,'_menu_item_type','taxonomy'),(673,56,'_menu_item_menu_item_parent','0'),(674,56,'_menu_item_object_id','22'),(675,56,'_menu_item_object','product_cat'),(676,56,'_menu_item_target',''),(677,56,'_menu_item_classes','a:1:{i:0;s:0:\"\";}'),(678,56,'_menu_item_xfn',''),(679,56,'_menu_item_url',''),(680,57,'_menu_item_type','post_type'),(681,57,'_menu_item_menu_item_parent','0'),(682,57,'_menu_item_object_id','37'),(683,57,'_menu_item_object','page'),(684,57,'_menu_item_target',''),(685,57,'_menu_item_classes','a:1:{i:0;s:0:\"\";}'),(686,57,'_menu_item_xfn',''),(687,57,'_menu_item_url',''),(688,58,'_menu_item_type','post_type'),(689,58,'_menu_item_menu_item_parent','0'),(690,58,'_menu_item_object_id','38'),(691,58,'_menu_item_object','page'),(692,58,'_menu_item_target',''),(693,58,'_menu_item_classes','a:1:{i:0;s:0:\"\";}'),(694,58,'_menu_item_xfn',''),(695,58,'_menu_item_url',''),(696,59,'_menu_item_type','post_type'),(697,59,'_menu_item_menu_item_parent','0'),(698,59,'_menu_item_object_id','33'),(699,59,'_menu_item_object','page'),(700,59,'_menu_item_target',''),(701,59,'_menu_item_classes','a:1:{i:0;s:0:\"\";}'),(702,59,'_menu_item_xfn',''),(703,59,'_menu_item_url',''),(704,60,'_menu_item_type','post_type'),(705,60,'_menu_item_menu_item_parent','0'),(706,60,'_menu_item_object_id','34'),(707,60,'_menu_item_object','page'),(708,60,'_menu_item_target',''),(709,60,'_menu_item_classes','a:1:{i:0;s:0:\"\";}'),(710,60,'_menu_item_xfn',''),(711,60,'_menu_item_url',''),(712,61,'_menu_item_type','post_type'),(713,61,'_menu_item_menu_item_parent','0'),(714,61,'_menu_item_object_id','9'),(715,61,'_menu_item_object','page'),(716,61,'_menu_item_target',''),(717,61,'_menu_item_classes','a:1:{i:0;s:0:\"\";}'),(718,61,'_menu_item_xfn',''),(719,61,'_menu_item_url',''),(722,2,'_wp_desired_post_slug','sample-page');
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
) ENGINE=MyISAM AUTO_INCREMENT=72 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_posts`
--

LOCK TABLES `wp_posts` WRITE;
/*!40000 ALTER TABLE `wp_posts` DISABLE KEYS */;
INSERT INTO `wp_posts` VALUES (1,1,'2026-11-15 07:57:24','2026-11-15 07:57:24','<!-- wp:paragraph -->\n<p>Welcome to WordPress. This is your first post. Edit or delete it, then start writing!</p>\n<!-- /wp:paragraph -->','Hello world!','','trash','open','open','','hello-world__trashed','','','2026-11-15 08:08:36','2026-11-15 08:08:36','',0,'http://localhost/sites/brimloop-refill-store-animated/brimloop/?p=1',0,'post','',1),(2,1,'2026-11-15 07:57:24','2026-11-15 07:57:24','<!-- wp:paragraph -->\n<p>This is an example page. It\'s different from a blog post because it will stay in one place and will show up in your site navigation (in most themes). Most people start with an About page that introduces them to potential site visitors. It might say something like this:</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:quote -->\n<blockquote class=\"wp-block-quote\">\n<!-- wp:paragraph -->\n<p>Hi there! I\'m a bike messenger by day, aspiring actor by night, and this is my website. I live in Los Angeles, have a great dog named Jack, and I like pi&#241;a coladas. (And gettin\' caught in the rain.)</p>\n<!-- /wp:paragraph -->\n</blockquote>\n<!-- /wp:quote -->\n\n<!-- wp:paragraph -->\n<p>...or something like this:</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:quote -->\n<blockquote class=\"wp-block-quote\">\n<!-- wp:paragraph -->\n<p>The XYZ Doohickey Company was founded in 1971, and has been providing quality doohickeys to the public ever since. Located in Gotham City, XYZ employs over 2,000 people and does all kinds of awesome things for the Gotham community.</p>\n<!-- /wp:paragraph -->\n</blockquote>\n<!-- /wp:quote -->\n\n<!-- wp:paragraph -->\n<p>As a new WordPress user, you should go to <a href=\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-admin/\">your dashboard</a> to delete this page and create new pages for your content. Have fun!</p>\n<!-- /wp:paragraph -->','Sample Page','','trash','closed','open','','sample-page__trashed','','','2026-11-19 16:49:05','2026-11-19 16:49:05','',0,'http://localhost/sites/brimloop-refill-store-animated/brimloop/?page_id=2',0,'page','',0),(3,1,'2026-11-15 07:57:24','2026-11-15 07:57:24','<!-- wp:paragraph {\"className\":\"lede\"} --><p class=\"lede\"><em>Template policy: replace this text with your own reviewed policy before launch.</em></p><!-- /wp:paragraph --><!-- wp:heading --><h2 class=\"wp-block-heading\">Who we are</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Brimloop sells plant-powered cleaning products in forever bottles, with refills that ship plastic-free. Our refill bar is at Refill Bar, 88 Market Row, Asheville, NC. You can reach us at <a href=\"mailto:hello@brimloop.example\">hello@brimloop.example</a>.</p><!-- /wp:paragraph --><!-- wp:heading --><h2 class=\"wp-block-heading\">What we collect</h2><!-- /wp:heading --><!-- wp:paragraph --><p>When you order, we collect your name, email, phone number, billing and delivery address and what you bought. Payments are handled by our payment provider; we never see or store your full card number.</p><!-- /wp:paragraph --><!-- wp:paragraph --><p>When you book a refill consultation or workshop we keep your name, email, phone, chosen time and any notes you give us. When you join The Refill Note we keep your email address and the date you signed up.</p><!-- /wp:paragraph --><!-- wp:heading --><h2 class=\"wp-block-heading\">How we use it</h2><!-- /wp:heading --><!-- wp:paragraph --><p>To deliver your order, send order and shipping emails, run your Refill Club deliveries, answer questions, run consultations and, if you opted in, send refill reminders and tips. We do not sell your data.</p><!-- /wp:paragraph --><!-- wp:heading --><h2 class=\"wp-block-heading\">Cookies</h2><!-- /wp:heading --><!-- wp:paragraph --><p>We use essential cookies to keep your bag and account working. Your compare list and the \"pause animations\" choice are stored only in your own browser.</p><!-- /wp:paragraph --><!-- wp:heading --><h2 class=\"wp-block-heading\">Reviews</h2><!-- /wp:heading --><!-- wp:paragraph --><p>If you leave a review, your name, rating and review text are shown publicly on the product. Your email address is never shown.</p><!-- /wp:paragraph --><!-- wp:heading --><h2 class=\"wp-block-heading\">How long we keep it</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Order records are kept for as long as tax law requires. Consultation bookings are kept for 2 years. You can unsubscribe from emails at any time with the link in every email.</p><!-- /wp:paragraph --><!-- wp:heading --><h2 class=\"wp-block-heading\">Your rights</h2><!-- /wp:heading --><!-- wp:paragraph --><p>You can ask for a copy of the data we hold about you, or ask us to correct or erase it. Email <a href=\"mailto:hello@brimloop.example\">hello@brimloop.example</a> and we will reply within 30 days.</p><!-- /wp:paragraph -->','Privacy Policy','','publish','closed','open','','privacy-policy','','','2026-11-19 16:49:04','2026-11-19 16:49:04','',0,'http://localhost/sites/brimloop-refill-store-animated/brimloop/?page_id=3',0,'page','',0),(4,0,'2026-11-15 07:57:30','2026-11-15 07:57:30','<!-- wp:page-list /-->','Navigation','','publish','closed','closed','','navigation','','','2026-11-15 07:57:30','2026-11-15 07:57:30','',0,'http://localhost/sites/brimloop-refill-store-animated/brimloop/2026/11/15/navigation/',0,'wp_navigation','',0),(5,1,'2026-11-15 08:07:37','2026-11-15 08:07:37','','woocommerce-placeholder','','inherit','open','closed','','woocommerce-placeholder','','','2026-11-15 08:07:37','2026-11-15 08:07:37','',0,'http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-content/uploads/2026/11/woocommerce-placeholder.webp',0,'attachment','image/webp',0),(6,1,'2026-11-15 08:07:39','2026-11-15 08:07:39','','Shop','','publish','closed','closed','','shop','','','2026-11-15 08:07:39','2026-11-15 08:07:39','',0,'http://localhost/sites/brimloop-refill-store-animated/brimloop/index.php/shop/',0,'page','',0),(7,1,'2026-11-15 08:07:39','2026-11-15 08:07:39','<!-- wp:shortcode -->[woocommerce_cart]<!-- /wp:shortcode -->','Cart','','publish','closed','closed','','cart','','','2026-11-19 16:49:04','2026-11-19 16:49:04','',0,'http://localhost/sites/brimloop-refill-store-animated/brimloop/index.php/cart/',0,'page','',0),(8,1,'2026-11-15 08:07:39','2026-11-15 08:07:39','<!-- wp:shortcode -->[woocommerce_checkout]<!-- /wp:shortcode -->','Checkout','','publish','closed','closed','','checkout','','','2026-11-19 16:49:04','2026-11-19 16:49:04','',0,'http://localhost/sites/brimloop-refill-store-animated/brimloop/index.php/checkout/',0,'page','',0),(68,0,'2026-11-19 16:49:05','2026-11-19 16:49:05','<!-- wp:paragraph -->\n<p>This is an example page. It\'s different from a blog post because it will stay in one place and will show up in your site navigation (in most themes). Most people start with an About page that introduces them to potential site visitors. It might say something like this:</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:quote -->\n<blockquote class=\"wp-block-quote\">\n<!-- wp:paragraph -->\n<p>Hi there! I\'m a bike messenger by day, aspiring actor by night, and this is my website. I live in Los Angeles, have a great dog named Jack, and I like pi&#241;a coladas. (And gettin\' caught in the rain.)</p>\n<!-- /wp:paragraph -->\n</blockquote>\n<!-- /wp:quote -->\n\n<!-- wp:paragraph -->\n<p>...or something like this:</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:quote -->\n<blockquote class=\"wp-block-quote\">\n<!-- wp:paragraph -->\n<p>The XYZ Doohickey Company was founded in 1971, and has been providing quality doohickeys to the public ever since. Located in Gotham City, XYZ employs over 2,000 people and does all kinds of awesome things for the Gotham community.</p>\n<!-- /wp:paragraph -->\n</blockquote>\n<!-- /wp:quote -->\n\n<!-- wp:paragraph -->\n<p>As a new WordPress user, you should go to <a href=\"http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-admin/\">your dashboard</a> to delete this page and create new pages for your content. Have fun!</p>\n<!-- /wp:paragraph -->','Sample Page','','inherit','closed','closed','','2-revision-v1','','','2026-11-19 16:49:05','2026-11-19 16:49:05','',2,'http://localhost/sites/brimloop-refill-store-animated/brimloop/?p=68',0,'revision','',0),(9,1,'2026-11-15 08:07:39','2026-11-15 08:07:39','<!-- wp:shortcode -->[woocommerce_my_account]<!-- /wp:shortcode -->','My account','','publish','closed','closed','','my-account','','','2026-11-15 08:07:39','2026-11-15 08:07:39','',0,'http://localhost/sites/brimloop-refill-store-animated/brimloop/index.php/my-account/',0,'page','',0),(10,1,'2026-11-19 16:49:04','2026-11-19 16:49:04','<!-- wp:paragraph {\"className\":\"lede\"} --><p class=\"lede\"><em>Template policy: replace this text with your own reviewed policy before launch.</em></p><!-- /wp:paragraph --><!-- wp:heading --><h2 class=\"wp-block-heading\">30-day happy home promise</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Not in love with a scent or a formula? Tell us within 30 days of delivery and we will refund it or swap it, even if it has been opened.</p><!-- /wp:paragraph --><!-- wp:heading --><h2 class=\"wp-block-heading\">Bottles for life</h2><!-- /wp:heading --><!-- wp:paragraph --><p>If a Brimloop forever bottle or trigger breaks with normal use, tell us and we send a new one free. No receipt or photos needed.</p><!-- /wp:paragraph --><!-- wp:heading --><h2 class=\"wp-block-heading\">Pouches back free</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Every refill box doubles as a return mailer. Post your empty pouches and liners back to us for free and we clean and reuse them, or recycle them properly. This is not a refund return; it is part of the refill loop.</p><!-- /wp:paragraph --><!-- wp:heading --><h2 class=\"wp-block-heading\">How to start a return</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Email <a href=\"mailto:hello@brimloop.example\">hello@brimloop.example</a> with your order number and what you would like to return. We reply within one working day with a free return label. Refunds go back to the original payment method within 5 working days of the return reaching us.</p><!-- /wp:paragraph --><!-- wp:heading --><h2 class=\"wp-block-heading\">Refill Club</h2><!-- /wp:heading --><!-- wp:paragraph --><p>You can skip, pause or cancel your Refill Club delivery at any time before it ships, from your account or by emailing us. There is no cancellation fee.</p><!-- /wp:paragraph --><!-- wp:heading --><h2 class=\"wp-block-heading\">Damaged or missing items</h2><!-- /wp:heading --><!-- wp:paragraph --><p>If something arrives damaged or is missing, let us know within 14 days and we will send a replacement right away.</p><!-- /wp:paragraph -->','Refund and Returns Policy','','publish','closed','closed','','returns','','','2026-11-19 16:49:04','2026-11-19 16:49:04','',0,'http://localhost/sites/brimloop-refill-store-animated/brimloop/?page_id=10',0,'page','',0),(67,0,'2026-11-19 16:49:04','2026-11-19 16:49:04','<!-- wp:paragraph {\"className\":\"lede\"} --><p class=\"lede\"><em>Template policy: replace this text with your own reviewed policy before launch.</em></p><!-- /wp:paragraph --><!-- wp:heading --><h2 class=\"wp-block-heading\">About these terms</h2><!-- /wp:heading --><!-- wp:paragraph --><p>These terms apply to orders placed on the Brimloop online store. By placing an order you agree to them.</p><!-- /wp:paragraph --><!-- wp:heading --><h2 class=\"wp-block-heading\">Orders and prices</h2><!-- /wp:heading --><!-- wp:paragraph --><p>All prices are in US dollars. We confirm your order by email; the contract is formed when we send your shipping confirmation. If a price is shown incorrectly, we will contact you before shipping.</p><!-- /wp:paragraph --><!-- wp:heading --><h2 class=\"wp-block-heading\">Delivery</h2><!-- /wp:heading --><!-- wp:paragraph --><p>We ship in plastic-free packaging with tracked delivery. Delivery is free over the threshold shown in your bag. Delivery times are estimates.</p><!-- /wp:paragraph --><!-- wp:heading --><h2 class=\"wp-block-heading\">Refill Club</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Refill Club members receive a refill box every 8 weeks at the member price. You can skip, pause or cancel at any time before a box ships.</p><!-- /wp:paragraph --><!-- wp:heading --><h2 class=\"wp-block-heading\">Consultations and workshops</h2><!-- /wp:heading --><!-- wp:paragraph --><p>The refill-plan video call is free. Workshop seats are paid at the refill bar on the day; please tell us at least 24 hours ahead if you cannot make it.</p><!-- /wp:paragraph --><!-- wp:heading --><h2 class=\"wp-block-heading\">Using our products</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Follow the directions on each label. Keep cleaning products out of reach of children and pets. Patch-test on delicate surfaces first.</p><!-- /wp:paragraph --><!-- wp:heading --><h2 class=\"wp-block-heading\">Returns</h2><!-- /wp:heading --><!-- wp:paragraph --><p>See our <a href=\"http://localhost/sites/brimloop-refill-store-animated/brimloop/returns/\">Refund and Returns Policy</a>.</p><!-- /wp:paragraph --><!-- wp:heading --><h2 class=\"wp-block-heading\">Contact</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Brimloop, Refill Bar, 88 Market Row, Asheville, NC. <a href=\"mailto:hello@brimloop.example\">hello@brimloop.example</a>.</p><!-- /wp:paragraph -->','Terms and Conditions','','publish','closed','closed','','terms-and-conditions','','','2026-11-19 16:49:04','2026-11-19 16:49:04','',0,'http://localhost/sites/brimloop-refill-store-animated/brimloop/terms-and-conditions/',0,'page','',0),(11,1,'2026-11-15 08:08:28','2026-11-15 08:08:28','<p>Our all-purpose spray in a forever aluminium bottle. Cuts grease and grime on almost every surface, then refills from a tablet or pouch.</p><h3>Why it is better</h3><ul><li>Plant-powered formulas, tested to clean as well as the products they replace.</li><li>Forever bottles in aluminium or glass: buy once, refill for years.</li><li>Refills ship in paper and card, and empty pouches come back to us free.</li></ul><p>Not tested on animals. Packed by hand and shipped plastic-free.</p>','Everyday Surface Spray','Our all-purpose spray in a forever aluminium bottle. Cuts grease and grime on almost every surface, then refills from a tablet or pouch.','publish','open','closed','','everyday-surface-spray','','','2026-11-19 16:51:12','2026-11-19 16:51:12','',0,'http://localhost/sites/brimloop-refill-store-animated/brimloop/product/everyday-surface-spray/',0,'product','',2),(12,1,'2026-11-15 08:08:28','2026-11-15 08:08:28','<p>Two full refills of Everyday Surface Spray in one lightweight pouch. Send the empty pouch back free and we clean and reuse it.</p><h3>Why it is better</h3><ul><li>Plant-powered formulas, tested to clean as well as the products they replace.</li><li>Forever bottles in aluminium or glass: buy once, refill for years.</li><li>Refills ship in paper and card, and empty pouches come back to us free.</li></ul><p>Not tested on animals. Packed by hand and shipped plastic-free.</p>','Everyday Surface Refill Pouch','Two full refills of Everyday Surface Spray in one lightweight pouch. Send the empty pouch back free and we clean and reuse it.','publish','open','closed','','everyday-surface-refill-pouch','','','2026-11-15 08:08:33','2026-11-15 08:08:33','',0,'http://localhost/sites/brimloop-refill-store-animated/brimloop/product/everyday-surface-refill-pouch/',0,'product','',3),(13,1,'2026-11-15 08:08:28','2026-11-15 08:08:28','<p>Drop one tablet in warm water, wait ten minutes and you have a full bottle of surface spray. Ten refills in a paper envelope that fits in your letterbox.</p><h3>Why it is better</h3><ul><li>Plant-powered formulas, tested to clean as well as the products they replace.</li><li>Forever bottles in aluminium or glass: buy once, refill for years.</li><li>Refills ship in paper and card, and empty pouches come back to us free.</li></ul><p>Not tested on animals. Packed by hand and shipped plastic-free.</p>','Surface Concentrate Tablets (10 pack)','Drop one tablet in warm water, wait ten minutes and you have a full bottle of surface spray. Ten refills in a paper envelope that fits in your letterbox.','publish','open','closed','','surface-concentrate-tablets','','','2026-11-15 08:08:33','2026-11-15 08:08:33','',0,'http://localhost/sites/brimloop-refill-store-animated/brimloop/product/surface-concentrate-tablets/',0,'product','',2),(14,1,'2026-11-15 08:08:29','2026-11-15 08:08:29','<p>A thick, gentle washing-up liquid with bergamot and eucalyptus. Lifts baked-on grease, rinses clean and is kind to hands.</p><h3>Why it is better</h3><ul><li>Plant-powered formulas, tested to clean as well as the products they replace.</li><li>Forever bottles in aluminium or glass: buy once, refill for years.</li><li>Refills ship in paper and card, and empty pouches come back to us free.</li></ul><p>Not tested on animals. Packed by hand and shipped plastic-free.</p>','Cloudy Day Dish Soap','A thick, gentle washing-up liquid with bergamot and eucalyptus. Lifts baked-on grease, rinses clean and is kind to hands.','publish','open','closed','','cloudy-day-dish-soap','','','2026-11-15 08:08:33','2026-11-15 08:08:33','',0,'http://localhost/sites/brimloop-refill-store-animated/brimloop/product/cloudy-day-dish-soap/',0,'product','',3),(15,1,'2026-11-15 08:08:29','2026-11-15 08:08:29','<p>A zero-waste dish soap block that lasts about as long as three bottles of liquid. Rub a damp brush across it and scrub.</p><h3>Why it is better</h3><ul><li>Plant-powered formulas, tested to clean as well as the products they replace.</li><li>Forever bottles in aluminium or glass: buy once, refill for years.</li><li>Refills ship in paper and card, and empty pouches come back to us free.</li></ul><p>Not tested on animals. Packed by hand and shipped plastic-free.</p>','Solid Dish Block','A zero-waste dish soap block that lasts about as long as three bottles of liquid. Rub a damp brush across it and scrub.','publish','open','closed','','solid-dish-block','','','2026-11-15 08:08:33','2026-11-15 08:08:33','',0,'http://localhost/sites/brimloop-refill-store-animated/brimloop/product/solid-dish-block/',0,'product','',2),(16,1,'2026-11-15 08:08:29','2026-11-15 08:08:29','<p>A limescale-lifting bathroom cleaner with lactic acid and spearmint. Leaves taps shining and the room smelling fresh, not perfumed.</p><h3>Why it is better</h3><ul><li>Plant-powered formulas, tested to clean as well as the products they replace.</li><li>Forever bottles in aluminium or glass: buy once, refill for years.</li><li>Refills ship in paper and card, and empty pouches come back to us free.</li></ul><p>Not tested on animals. Packed by hand and shipped plastic-free.</p>','Bathroom Reset Spray','A limescale-lifting bathroom cleaner with lactic acid and spearmint. Leaves taps shining and the room smelling fresh, not perfumed.','publish','open','closed','','bathroom-reset-spray','','','2026-11-15 08:08:34','2026-11-15 08:08:34','',0,'http://localhost/sites/brimloop-refill-store-animated/brimloop/product/bathroom-reset-spray/',0,'product','',3),(17,1,'2026-11-15 08:08:29','2026-11-15 08:08:29','<p>Six refills of Bathroom Reset Spray. Each tablet dissolves in warm tap water in about ten minutes.</p><h3>Why it is better</h3><ul><li>Plant-powered formulas, tested to clean as well as the products they replace.</li><li>Forever bottles in aluminium or glass: buy once, refill for years.</li><li>Refills ship in paper and card, and empty pouches come back to us free.</li></ul><p>Not tested on animals. Packed by hand and shipped plastic-free.</p>','Bathroom Reset Tablets (6 pack)','Six refills of Bathroom Reset Spray. Each tablet dissolves in warm tap water in about ten minutes.','publish','open','closed','','bathroom-reset-tablets','','','2026-11-15 08:08:34','2026-11-15 08:08:34','',0,'http://localhost/sites/brimloop-refill-store-animated/brimloop/product/bathroom-reset-tablets/',0,'product','',2),(18,1,'2026-11-15 08:08:29','2026-11-15 08:08:29','<p>Drop one in, wait five minutes, brush and flush. A month of fizzing, limescale-busting cleans with no plastic bottle at all.</p><h3>Why it is better</h3><ul><li>Plant-powered formulas, tested to clean as well as the products they replace.</li><li>Forever bottles in aluminium or glass: buy once, refill for years.</li><li>Refills ship in paper and card, and empty pouches come back to us free.</li></ul><p>Not tested on animals. Packed by hand and shipped plastic-free.</p>','Toilet Bowl Tabs (30)','Drop one in, wait five minutes, brush and flush. A month of fizzing, limescale-busting cleans with no plastic bottle at all.','publish','open','closed','','toilet-bowl-tabs','','','2026-11-15 08:08:34','2026-11-15 08:08:34','',0,'http://localhost/sites/brimloop-refill-store-animated/brimloop/product/toilet-bowl-tabs/',0,'product','',3),(19,1,'2026-11-15 08:08:30','2026-11-15 08:08:30','<p>A streak-free glass cleaner with no added scent. Great on mirrors, windows and screens (spray the cloth, not the screen).</p><h3>Why it is better</h3><ul><li>Plant-powered formulas, tested to clean as well as the products they replace.</li><li>Forever bottles in aluminium or glass: buy once, refill for years.</li><li>Refills ship in paper and card, and empty pouches come back to us free.</li></ul><p>Not tested on animals. Packed by hand and shipped plastic-free.</p>','Glass & Mirror Spray','A streak-free glass cleaner with no added scent. Great on mirrors, windows and screens (spray the cloth, not the screen).','publish','open','closed','','glass-and-mirror-spray','','','2026-11-15 08:08:34','2026-11-15 08:08:34','',0,'http://localhost/sites/brimloop-refill-store-animated/brimloop/product/glass-and-mirror-spray/',0,'product','',2),(20,1,'2026-11-15 08:08:30','2026-11-15 08:08:30','<p>Concentrated laundry liquid that works from 30°C. Cleans brilliantly, rinses out fully and smells softly of bergamot.</p><h3>Why it is better</h3><ul><li>Plant-powered formulas, tested to clean as well as the products they replace.</li><li>Forever bottles in aluminium or glass: buy once, refill for years.</li><li>Refills ship in paper and card, and empty pouches come back to us free.</li></ul><p>Not tested on animals. Packed by hand and shipped plastic-free.</p>','Sunny Laundry Liquid','Concentrated laundry liquid that works from 30°C. Cleans brilliantly, rinses out fully and smells softly of bergamot.','publish','open','closed','','sunny-laundry-liquid','','','2026-11-15 08:08:35','2026-11-15 08:08:35','',0,'http://localhost/sites/brimloop-refill-store-animated/brimloop/product/sunny-laundry-liquid/',0,'product','',3),(21,1,'2026-11-15 08:08:30','2026-11-15 08:08:30','<p>A fragrance-free, non-bio laundry powder in a steel tin with a wooden scoop. Refill it from our paper refill sacks.</p><h3>Why it is better</h3><ul><li>Plant-powered formulas, tested to clean as well as the products they replace.</li><li>Forever bottles in aluminium or glass: buy once, refill for years.</li><li>Refills ship in paper and card, and empty pouches come back to us free.</li></ul><p>Not tested on animals. Packed by hand and shipped plastic-free.</p>','Laundry Powder Tin','A fragrance-free, non-bio laundry powder in a steel tin with a wooden scoop. Refill it from our paper refill sacks.','publish','open','closed','','laundry-powder-tin','','','2026-11-15 08:08:35','2026-11-15 08:08:35','',0,'http://localhost/sites/brimloop-refill-store-animated/brimloop/product/laundry-powder-tin/',0,'product','',2),(22,1,'2026-11-15 08:08:30','2026-11-15 08:08:30','<p>Three refills of Sunny Laundry Liquid in a card box with a tap. The liner inside goes back to us in the free return mailer.</p><h3>Why it is better</h3><ul><li>Plant-powered formulas, tested to clean as well as the products they replace.</li><li>Forever bottles in aluminium or glass: buy once, refill for years.</li><li>Refills ship in paper and card, and empty pouches come back to us free.</li></ul><p>Not tested on animals. Packed by hand and shipped plastic-free.</p>','Laundry Refill Box','Three refills of Sunny Laundry Liquid in a card box with a tap. The liner inside goes back to us in the free return mailer.','publish','open','closed','','laundry-refill-box','','','2026-11-15 08:08:35','2026-11-15 08:08:35','',0,'http://localhost/sites/brimloop-refill-store-animated/brimloop/product/laundry-refill-box/',0,'product','',3),(23,1,'2026-11-15 08:08:30','2026-11-15 08:08:30','<p>One capful in a bucket of warm water cleans a whole floor. Safe on sealed wood, tile, vinyl and laminate.</p><h3>Why it is better</h3><ul><li>Plant-powered formulas, tested to clean as well as the products they replace.</li><li>Forever bottles in aluminium or glass: buy once, refill for years.</li><li>Refills ship in paper and card, and empty pouches come back to us free.</li></ul><p>Not tested on animals. Packed by hand and shipped plastic-free.</p>','Floor Wash Concentrate','One capful in a bucket of warm water cleans a whole floor. Safe on sealed wood, tile, vinyl and laminate.','publish','open','closed','','floor-wash-concentrate','','','2026-11-15 08:08:35','2026-11-15 08:08:35','',0,'http://localhost/sites/brimloop-refill-store-animated/brimloop/product/floor-wash-concentrate/',0,'product','',2),(24,1,'2026-11-15 08:08:31','2026-11-15 08:08:31','<p>A light beeswax-free polish that cleans and adds a soft sheen to sealed wood and stone in one wipe.</p><h3>Why it is better</h3><ul><li>Plant-powered formulas, tested to clean as well as the products they replace.</li><li>Forever bottles in aluminium or glass: buy once, refill for years.</li><li>Refills ship in paper and card, and empty pouches come back to us free.</li></ul><p>Not tested on animals. Packed by hand and shipped plastic-free.</p>','Wood & Stone Polish','A light beeswax-free polish that cleans and adds a soft sheen to sealed wood and stone in one wipe.','publish','open','closed','','wood-and-stone-polish','','','2026-11-15 08:08:36','2026-11-15 08:08:36','',0,'http://localhost/sites/brimloop-refill-store-animated/brimloop/product/wood-and-stone-polish/',0,'product','',3),(25,1,'2026-11-15 08:08:31','2026-11-15 08:08:31','<p>A soft, creamy foam in a heavy glass pump bottle that looks lovely by the sink. Refill it from a tablet and tap water.</p><h3>Why it is better</h3><ul><li>Plant-powered formulas, tested to clean as well as the products they replace.</li><li>Forever bottles in aluminium or glass: buy once, refill for years.</li><li>Refills ship in paper and card, and empty pouches come back to us free.</li></ul><p>Not tested on animals. Packed by hand and shipped plastic-free.</p>','Foaming Hand Soap','A soft, creamy foam in a heavy glass pump bottle that looks lovely by the sink. Refill it from a tablet and tap water.','publish','open','closed','','foaming-hand-soap','','','2026-11-15 08:08:36','2026-11-15 08:08:36','',0,'http://localhost/sites/brimloop-refill-store-animated/brimloop/product/foaming-hand-soap/',0,'product','',2),(26,1,'2026-11-15 08:08:31','2026-11-15 08:08:31','<p>Four refills of foaming hand soap in spearmint. Each tablet makes a full bottle in about fifteen minutes.</p><h3>Why it is better</h3><ul><li>Plant-powered formulas, tested to clean as well as the products they replace.</li><li>Forever bottles in aluminium or glass: buy once, refill for years.</li><li>Refills ship in paper and card, and empty pouches come back to us free.</li></ul><p>Not tested on animals. Packed by hand and shipped plastic-free.</p>','Hand Soap Refill Tablets (4 pack)','Four refills of foaming hand soap in spearmint. Each tablet makes a full bottle in about fifteen minutes.','publish','open','closed','','hand-soap-refill-tablets','','','2026-11-15 08:08:36','2026-11-15 08:08:36','',0,'http://localhost/sites/brimloop-refill-store-animated/brimloop/product/hand-soap-refill-tablets/',0,'product','',3),(27,1,'2026-11-15 08:08:31','2026-11-15 08:08:31','<p>Everything you need to clear the plastic from under your sink: three forever bottles (surface, bathroom, glass) and six refill tablets.</p><h3>Why it is better</h3><ul><li>Plant-powered formulas, tested to clean as well as the products they replace.</li><li>Forever bottles in aluminium or glass: buy once, refill for years.</li><li>Refills ship in paper and card, and empty pouches come back to us free.</li></ul><p>Not tested on animals. Packed by hand and shipped plastic-free.</p>','Whole-Home Starter Kit','Everything you need to clear the plastic from under your sink: three forever bottles (surface, bathroom, glass) and six refill tablets.','publish','open','closed','','whole-home-starter-kit','','','2026-11-15 08:08:31','2026-11-15 08:08:31','',0,'http://localhost/sites/brimloop-refill-store-animated/brimloop/product/whole-home-starter-kit/',0,'product','',0),(28,1,'2026-11-15 08:08:31','2026-11-15 08:08:31','<p>Everyday Surface Spray and Cloudy Day Dish Soap in their forever bottles, plus two surface refill tablets to get you started.</p><h3>Why it is better</h3><ul><li>Plant-powered formulas, tested to clean as well as the products they replace.</li><li>Forever bottles in aluminium or glass: buy once, refill for years.</li><li>Refills ship in paper and card, and empty pouches come back to us free.</li></ul><p>Not tested on animals. Packed by hand and shipped plastic-free.</p>','Kitchen Starter Duo','Everyday Surface Spray and Cloudy Day Dish Soap in their forever bottles, plus two surface refill tablets to get you started.','publish','open','closed','','kitchen-starter-duo','','','2026-11-15 08:08:31','2026-11-15 08:08:31','',0,'http://localhost/sites/brimloop-refill-store-animated/brimloop/product/kitchen-starter-duo/',0,'product','',0),(29,1,'2026-11-15 08:08:32','2026-11-15 08:08:32','<p>A sturdy beech-handled dish brush with coconut-fibre bristles. Swap the head when it wears out and compost the old one.</p><h3>Why it is better</h3><ul><li>Plant-powered formulas, tested to clean as well as the products they replace.</li><li>Forever bottles in aluminium or glass: buy once, refill for years.</li><li>Refills ship in paper and card, and empty pouches come back to us free.</li></ul><p>Not tested on animals. Packed by hand and shipped plastic-free.</p>','Coconut-Fibre Dish Brush','A sturdy beech-handled dish brush with coconut-fibre bristles. Swap the head when it wears out and compost the old one.','publish','open','closed','','coconut-fibre-dish-brush','','','2026-11-15 08:08:32','2026-11-15 08:08:32','',0,'http://localhost/sites/brimloop-refill-store-animated/brimloop/product/coconut-fibre-dish-brush/',0,'product','',0),(30,1,'2026-11-15 08:08:32','2026-11-15 08:08:32','<p>Super-absorbent cloths made from cellulose and cotton. Each one replaces stacks of paper towel and goes in the compost at the end.</p><h3>Why it is better</h3><ul><li>Plant-powered formulas, tested to clean as well as the products they replace.</li><li>Forever bottles in aluminium or glass: buy once, refill for years.</li><li>Refills ship in paper and card, and empty pouches come back to us free.</li></ul><p>Not tested on animals. Packed by hand and shipped plastic-free.</p>','Plant-Cellulose Sponge Cloths (5)','Super-absorbent cloths made from cellulose and cotton. Each one replaces stacks of paper towel and goes in the compost at the end.','publish','open','closed','','plant-cellulose-sponge-cloths','','','2026-11-15 08:08:32','2026-11-15 08:08:32','',0,'http://localhost/sites/brimloop-refill-store-animated/brimloop/product/plant-cellulose-sponge-cloths/',0,'product','',0),(31,1,'2026-11-15 08:08:32','2026-11-15 08:08:32','<p>Your favourite refills delivered every 8 weeks at 15% off, with free shipping, a free return mailer and the option to skip or pause any time.</p><h3>Why it is better</h3><ul><li>Plant-powered formulas, tested to clean as well as the products they replace.</li><li>Forever bottles in aluminium or glass: buy once, refill for years.</li><li>Refills ship in paper and card, and empty pouches come back to us free.</li></ul><p>Not tested on animals. Packed by hand and shipped plastic-free.</p>','Refill Club (Every 8 Weeks)','Your favourite refills delivered every 8 weeks at 15% off, with free shipping, a free return mailer and the option to skip or pause any time.','publish','open','closed','','refill-club','','','2026-11-15 08:08:32','2026-11-15 08:08:32','',0,'http://localhost/sites/brimloop-refill-store-animated/brimloop/product/refill-club/',0,'product','',0),(32,1,'2026-11-15 08:08:36','2026-11-15 08:08:36','','Home','','publish','closed','closed','','home','','','2026-11-15 08:08:36','2026-11-15 08:08:36','',0,'http://localhost/sites/brimloop-refill-store-animated/brimloop/home/',0,'page','',0),(33,1,'2026-11-15 08:08:36','2026-11-15 08:08:36','','Book a Free Low-Waste Home Consultation','','publish','closed','closed','','refill-consultation','','','2026-11-15 08:08:36','2026-11-15 08:08:36','',0,'http://localhost/sites/brimloop-refill-store-animated/brimloop/refill-consultation/',0,'page','',0),(34,1,'2026-11-15 08:08:36','2026-11-15 08:08:36','','Refill Cleaning Prices & Refill Club Subscription','','publish','closed','closed','','refill-pricing','','','2026-11-15 08:08:36','2026-11-15 08:08:36','',0,'http://localhost/sites/brimloop-refill-store-animated/brimloop/refill-pricing/',0,'page','',0),(35,1,'2026-11-15 08:08:36','2026-11-15 08:08:36','','Eco Cleaning Product Reviews from Real Homes','','publish','closed','closed','','eco-cleaning-reviews','','','2026-11-15 08:08:36','2026-11-15 08:08:36','',0,'http://localhost/sites/brimloop-refill-store-animated/brimloop/eco-cleaning-reviews/',0,'page','',0),(36,1,'2026-11-15 08:08:36','2026-11-15 08:08:36','','Compare Refillable Cleaning Products','','publish','closed','closed','','compare-refills','','','2026-11-15 08:08:36','2026-11-15 08:08:36','',0,'http://localhost/sites/brimloop-refill-store-animated/brimloop/compare-refills/',0,'page','',0),(37,1,'2026-11-15 08:08:36','2026-11-15 08:08:36','','Track Your Order','','publish','closed','closed','','track-order','','','2026-11-15 08:08:36','2026-11-15 08:08:36','',0,'http://localhost/sites/brimloop-refill-store-animated/brimloop/track-order/',0,'page','',0),(38,1,'2026-11-15 08:08:36','2026-11-15 08:08:36','<!-- wp:paragraph {\"className\":\"lede\"} --><p class=\"lede\">Switching to refills only works if it is easy and it lasts. These are the promises we make on every Brimloop order.</p><!-- /wp:paragraph --><!-- wp:heading --><h2>Bottles for life</h2><!-- /wp:heading --><!-- wp:paragraph --><p>If a Brimloop bottle or trigger ever breaks with normal use, tell us and we send a new one free. No receipts and no photos needed.</p><!-- /wp:paragraph --><!-- wp:heading --><h2>Pouches back free</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Every refill box doubles as a return mailer. Post your empty pouches and liners back to us for free and we clean and reuse them, or recycle them properly.</p><!-- /wp:paragraph --><!-- wp:heading --><h2>Plastic-free shipping</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Card boxes, paper tape and paper padding. Everything we ship in can go in your home recycling.</p><!-- /wp:paragraph --><!-- wp:heading --><h2>30-day happy home promise</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Not in love with a scent or a formula? Tell us within 30 days and we refund it or swap it, even if it is opened.</p><!-- /wp:paragraph --><!-- wp:heading --><h2>Honest ingredients</h2><!-- /wp:heading --><!-- wp:paragraph --><p>We list every key ingredient on every product page, in plain words. If you have a question about one, just ask.</p><!-- /wp:paragraph -->','The Refill Promise: Bottles for Life','','publish','closed','closed','','refill-promise','','','2026-11-15 08:08:36','2026-11-15 08:08:36','',0,'http://localhost/sites/brimloop-refill-store-animated/brimloop/refill-promise/',0,'page','',0),(39,1,'2026-11-15 08:08:36','2026-11-15 08:08:36','','Journal','','publish','closed','closed','','journal','','','2026-11-15 08:08:36','2026-11-15 08:08:36','',0,'http://localhost/sites/brimloop-refill-store-animated/brimloop/journal/',0,'page','',0),(40,1,'2026-11-15 08:08:36','2026-11-15 08:08:36','<!-- wp:paragraph --><p>The greenest bottle is the one you already own. Finish what is under the sink first, then replace each product with a refillable one as it runs out.</p><!-- /wp:paragraph --><!-- wp:heading --><h2>Start with the product you use most</h2><!-- /wp:heading --><!-- wp:paragraph --><p>For most homes that is the kitchen spray. One forever bottle and a pack of tablets replaces about ten plastic bottles a year.</p><!-- /wp:paragraph --><!-- wp:heading --><h2>Set a refill reminder</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Refill Club sends your refills every eight weeks, or you can pop a reminder in your calendar. Either way, you never run out mid-clean.</p><!-- /wp:paragraph -->','How to Switch to Refillable Cleaning Products (Without Wasting What You Have)','Use up, then refill: a calm, room-by-room plan for swapping single-use plastic bottles for forever bottles.','publish','open','open','','switch-to-refillable-cleaning-products','','','2026-11-15 08:08:36','2026-11-15 08:08:36','',0,'http://localhost/sites/brimloop-refill-store-animated/brimloop/switch-to-refillable-cleaning-products/',0,'post','',0),(41,1,'2026-11-15 08:08:36','2026-11-15 08:08:36','<!-- wp:paragraph --><p>All three refill the same forever bottle. The difference is how much you carry, store and send back.</p><!-- /wp:paragraph --><!-- wp:list --><ul><li>Tablets: the least packaging and they fit through a letterbox. Wait ten minutes for them to dissolve.</li><li>Pouches: pour and go. Send the empty pouch back free.</li><li>Concentrates: best for floors and laundry, where you use a little at a time.</li></ul><!-- /wp:list -->','Tablets, Concentrates or Pouches: Which Refill Is Right for You?','Tablets are lightest, pouches are quickest and concentrates go furthest. Here is how to choose.','publish','open','open','','tablets-concentrates-or-pouches','','','2026-11-15 08:08:36','2026-11-15 08:08:36','',0,'http://localhost/sites/brimloop-refill-store-animated/brimloop/tablets-concentrates-or-pouches/',0,'post','',0),(42,1,'2026-11-15 08:08:36','2026-11-15 08:08:36','<!-- wp:paragraph --><p>Set a timer for fifteen minutes and work from the top of each room down: shelves, counters, then floors. Open a window while you go.</p><!-- /wp:paragraph --><!-- wp:paragraph --><p>Keep one spray and one cloth per room so nothing has to be fetched. It is the small habit that makes the reset stick.</p><!-- /wp:paragraph -->','The 15-Minute Sunday Reset','Three rooms, one playlist and a timer. How to make your home feel lighter before the week starts.','publish','open','open','','fifteen-minute-sunday-reset','','','2026-11-15 08:08:36','2026-11-15 08:08:36','',0,'http://localhost/sites/brimloop-refill-store-animated/brimloop/fifteen-minute-sunday-reset/',0,'post','',0),(43,1,'2026-11-15 08:08:36','2026-11-15 08:08:36','<!-- wp:paragraph -->\n<p>Welcome to WordPress. This is your first post. Edit or delete it, then start writing!</p>\n<!-- /wp:paragraph -->','Hello world!','','inherit','closed','closed','','1-revision-v1','','','2026-11-15 08:08:36','2026-11-15 08:08:36','',1,'http://localhost/sites/brimloop-refill-store-animated/brimloop/?p=43',0,'revision','',0),(44,1,'2026-11-15 08:08:36','2026-11-15 08:08:36',' ','','','publish','closed','closed','','44','','','2026-11-15 08:08:36','2026-11-15 08:08:36','',0,'http://localhost/sites/brimloop-refill-store-animated/brimloop/44/',0,'nav_menu_item','',0),(45,1,'2026-11-15 08:08:37','2026-11-15 08:08:37','','Refill Club','','publish','closed','closed','','refill-club','','','2026-11-15 08:08:37','2026-11-15 08:08:37','',0,'http://localhost/sites/brimloop-refill-store-animated/brimloop/refill-club/',2,'nav_menu_item','',0),(46,1,'2026-11-15 08:08:37','2026-11-15 08:08:37','','Compare','','publish','closed','closed','','compare','','','2026-11-15 08:08:37','2026-11-15 08:08:37','',0,'http://localhost/sites/brimloop-refill-store-animated/brimloop/compare/',3,'nav_menu_item','',0),(47,1,'2026-11-15 08:08:37','2026-11-15 08:08:37','','Reviews','','publish','closed','closed','','reviews','','','2026-11-15 08:08:37','2026-11-15 08:08:37','',0,'http://localhost/sites/brimloop-refill-store-animated/brimloop/reviews/',4,'nav_menu_item','',0),(48,1,'2026-11-15 08:08:37','2026-11-15 08:08:37','','Free consult','','publish','closed','closed','','free-consult','','','2026-11-15 08:08:37','2026-11-15 08:08:37','',0,'http://localhost/sites/brimloop-refill-store-animated/brimloop/free-consult/',5,'nav_menu_item','',0),(49,1,'2026-11-15 08:08:37','2026-11-15 08:08:37',' ','','','publish','closed','closed','','49','','','2026-11-15 08:08:37','2026-11-15 08:08:37','',0,'http://localhost/sites/brimloop-refill-store-animated/brimloop/49/',6,'nav_menu_item','',0),(50,1,'2026-11-15 08:08:37','2026-11-15 08:08:37',' ','','','publish','closed','closed','','50','','','2026-11-15 08:08:37','2026-11-15 08:08:37','',0,'http://localhost/sites/brimloop-refill-store-animated/brimloop/50/',0,'nav_menu_item','',0),(51,1,'2026-11-15 08:08:37','2026-11-15 08:08:37',' ','','','publish','closed','closed','','51','','','2026-11-15 08:08:37','2026-11-15 08:08:37','',0,'http://localhost/sites/brimloop-refill-store-animated/brimloop/51/',2,'nav_menu_item','',0),(52,1,'2026-11-15 08:08:37','2026-11-15 08:08:37',' ','','','publish','closed','closed','','52','','','2026-11-15 08:08:37','2026-11-15 08:08:37','',0,'http://localhost/sites/brimloop-refill-store-animated/brimloop/52/',3,'nav_menu_item','',0),(53,1,'2026-11-15 08:08:37','2026-11-15 08:08:37',' ','','','publish','closed','closed','','53','','','2026-11-15 08:08:37','2026-11-15 08:08:37','',0,'http://localhost/sites/brimloop-refill-store-animated/brimloop/53/',4,'nav_menu_item','',0),(54,1,'2026-11-15 08:08:37','2026-11-15 08:08:37',' ','','','publish','closed','closed','','54','','','2026-11-15 08:08:37','2026-11-15 08:08:37','',0,'http://localhost/sites/brimloop-refill-store-animated/brimloop/54/',5,'nav_menu_item','',0),(55,1,'2026-11-15 08:08:37','2026-11-15 08:08:37',' ','','','publish','closed','closed','','55','','','2026-11-15 08:08:37','2026-11-15 08:08:37','',0,'http://localhost/sites/brimloop-refill-store-animated/brimloop/55/',6,'nav_menu_item','',0),(56,1,'2026-11-15 08:08:37','2026-11-15 08:08:37',' ','','','publish','closed','closed','','56','','','2026-11-15 08:08:37','2026-11-15 08:08:37','',0,'http://localhost/sites/brimloop-refill-store-animated/brimloop/56/',7,'nav_menu_item','',0),(57,1,'2026-11-15 08:08:37','2026-11-15 08:08:37','','Track your order','','publish','closed','closed','','track-your-order','','','2026-11-15 08:08:37','2026-11-15 08:08:37','',0,'http://localhost/sites/brimloop-refill-store-animated/brimloop/track-your-order/',0,'nav_menu_item','',0),(58,1,'2026-11-15 08:08:37','2026-11-15 08:08:37','','Refill promise & returns','','publish','closed','closed','','refill-promise-returns','','','2026-11-15 08:08:37','2026-11-15 08:08:37','',0,'http://localhost/sites/brimloop-refill-store-animated/brimloop/refill-promise-returns/',2,'nav_menu_item','',0),(59,1,'2026-11-15 08:08:37','2026-11-15 08:08:37','','Book a free consultation','','publish','closed','closed','','book-a-free-consultation','','','2026-11-15 08:08:37','2026-11-15 08:08:37','',0,'http://localhost/sites/brimloop-refill-store-animated/brimloop/book-a-free-consultation/',3,'nav_menu_item','',0),(60,1,'2026-11-15 08:08:37','2026-11-15 08:08:37','','Pricing & Refill Club','','publish','closed','closed','','pricing-refill-club','','','2026-11-15 08:08:37','2026-11-15 08:08:37','',0,'http://localhost/sites/brimloop-refill-store-animated/brimloop/pricing-refill-club/',4,'nav_menu_item','',0),(61,1,'2026-11-15 08:08:37','2026-11-15 08:08:37',' ','','','publish','closed','closed','','61','','','2026-11-15 08:08:37','2026-11-15 08:08:37','',0,'http://localhost/sites/brimloop-refill-store-animated/brimloop/61/',5,'nav_menu_item','',0),(62,1,'2026-11-15 08:40:57','0000-00-00 00:00:00','','Auto Draft','','auto-draft','open','open','','','','','2026-11-15 08:40:57','0000-00-00 00:00:00','',0,'http://localhost/sites/brimloop-refill-store-animated/brimloop/?p=62',0,'post','',0),(65,0,'2026-11-19 16:49:04','2026-11-19 16:49:04','<!-- wp:paragraph {\"className\":\"lede\"} --><p class=\"lede\"><em>Template policy: replace this text with your own reviewed policy before launch.</em></p><!-- /wp:paragraph --><!-- wp:heading --><h2 class=\"wp-block-heading\">Who we are</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Brimloop sells plant-powered cleaning products in forever bottles, with refills that ship plastic-free. Our refill bar is at Refill Bar, 88 Market Row, Asheville, NC. You can reach us at <a href=\"mailto:hello@brimloop.example\">hello@brimloop.example</a>.</p><!-- /wp:paragraph --><!-- wp:heading --><h2 class=\"wp-block-heading\">What we collect</h2><!-- /wp:heading --><!-- wp:paragraph --><p>When you order, we collect your name, email, phone number, billing and delivery address and what you bought. Payments are handled by our payment provider; we never see or store your full card number.</p><!-- /wp:paragraph --><!-- wp:paragraph --><p>When you book a refill consultation or workshop we keep your name, email, phone, chosen time and any notes you give us. When you join The Refill Note we keep your email address and the date you signed up.</p><!-- /wp:paragraph --><!-- wp:heading --><h2 class=\"wp-block-heading\">How we use it</h2><!-- /wp:heading --><!-- wp:paragraph --><p>To deliver your order, send order and shipping emails, run your Refill Club deliveries, answer questions, run consultations and, if you opted in, send refill reminders and tips. We do not sell your data.</p><!-- /wp:paragraph --><!-- wp:heading --><h2 class=\"wp-block-heading\">Cookies</h2><!-- /wp:heading --><!-- wp:paragraph --><p>We use essential cookies to keep your bag and account working. Your compare list and the \"pause animations\" choice are stored only in your own browser.</p><!-- /wp:paragraph --><!-- wp:heading --><h2 class=\"wp-block-heading\">Reviews</h2><!-- /wp:heading --><!-- wp:paragraph --><p>If you leave a review, your name, rating and review text are shown publicly on the product. Your email address is never shown.</p><!-- /wp:paragraph --><!-- wp:heading --><h2 class=\"wp-block-heading\">How long we keep it</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Order records are kept for as long as tax law requires. Consultation bookings are kept for 2 years. You can unsubscribe from emails at any time with the link in every email.</p><!-- /wp:paragraph --><!-- wp:heading --><h2 class=\"wp-block-heading\">Your rights</h2><!-- /wp:heading --><!-- wp:paragraph --><p>You can ask for a copy of the data we hold about you, or ask us to correct or erase it. Email <a href=\"mailto:hello@brimloop.example\">hello@brimloop.example</a> and we will reply within 30 days.</p><!-- /wp:paragraph -->','Privacy Policy','','inherit','closed','closed','','3-revision-v1','','','2026-11-19 16:49:04','2026-11-19 16:49:04','',3,'http://localhost/sites/brimloop-refill-store-animated/brimloop/?p=65',0,'revision','',0),(63,0,'2026-11-19 16:49:04','2026-11-19 16:49:04','<!-- wp:shortcode -->[woocommerce_cart]<!-- /wp:shortcode -->','Cart','','inherit','closed','closed','','7-revision-v1','','','2026-11-19 16:49:04','2026-11-19 16:49:04','',7,'http://localhost/sites/brimloop-refill-store-animated/brimloop/?p=63',0,'revision','',0),(64,0,'2026-11-19 16:49:04','2026-11-19 16:49:04','<!-- wp:shortcode -->[woocommerce_checkout]<!-- /wp:shortcode -->','Checkout','','inherit','closed','closed','','8-revision-v1','','','2026-11-19 16:49:04','2026-11-19 16:49:04','',8,'http://localhost/sites/brimloop-refill-store-animated/brimloop/?p=64',0,'revision','',0),(66,0,'2026-11-19 16:49:04','2026-11-19 16:49:04','<!-- wp:paragraph {\"className\":\"lede\"} --><p class=\"lede\"><em>Template policy: replace this text with your own reviewed policy before launch.</em></p><!-- /wp:paragraph --><!-- wp:heading --><h2 class=\"wp-block-heading\">30-day happy home promise</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Not in love with a scent or a formula? Tell us within 30 days of delivery and we will refund it or swap it, even if it has been opened.</p><!-- /wp:paragraph --><!-- wp:heading --><h2 class=\"wp-block-heading\">Bottles for life</h2><!-- /wp:heading --><!-- wp:paragraph --><p>If a Brimloop forever bottle or trigger breaks with normal use, tell us and we send a new one free. No receipt or photos needed.</p><!-- /wp:paragraph --><!-- wp:heading --><h2 class=\"wp-block-heading\">Pouches back free</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Every refill box doubles as a return mailer. Post your empty pouches and liners back to us for free and we clean and reuse them, or recycle them properly. This is not a refund return; it is part of the refill loop.</p><!-- /wp:paragraph --><!-- wp:heading --><h2 class=\"wp-block-heading\">How to start a return</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Email <a href=\"mailto:hello@brimloop.example\">hello@brimloop.example</a> with your order number and what you would like to return. We reply within one working day with a free return label. Refunds go back to the original payment method within 5 working days of the return reaching us.</p><!-- /wp:paragraph --><!-- wp:heading --><h2 class=\"wp-block-heading\">Refill Club</h2><!-- /wp:heading --><!-- wp:paragraph --><p>You can skip, pause or cancel your Refill Club delivery at any time before it ships, from your account or by emailing us. There is no cancellation fee.</p><!-- /wp:paragraph --><!-- wp:heading --><h2 class=\"wp-block-heading\">Damaged or missing items</h2><!-- /wp:heading --><!-- wp:paragraph --><p>If something arrives damaged or is missing, let us know within 14 days and we will send a replacement right away.</p><!-- /wp:paragraph -->','Refund and Returns Policy','','inherit','closed','closed','','10-revision-v1','','','2026-11-19 16:49:04','2026-11-19 16:49:04','',10,'http://localhost/sites/brimloop-refill-store-animated/brimloop/?p=66',0,'revision','',0);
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
INSERT INTO `wp_term_relationships` VALUES (1,1,0),(11,16,0),(11,8,0),(11,2,0),(11,24,0),(12,21,0),(12,2,0),(12,24,0),(13,21,0),(13,8,0),(13,2,0),(13,24,0),(14,16,0),(14,8,0),(14,2,0),(14,26,0),(15,16,0),(15,2,0),(15,27,0),(16,17,0),(16,8,0),(16,2,0),(16,25,0),(17,21,0),(17,2,0),(17,25,0),(18,17,0),(18,2,0),(18,25,0),(19,17,0),(19,2,0),(19,27,0),(20,18,0),(20,8,0),(20,2,0),(20,26,0),(21,18,0),(21,2,0),(21,27,0),(22,21,0),(22,2,0),(22,26,0),(23,19,0),(23,2,0),(23,24,0),(24,19,0),(24,2,0),(24,26,0),(25,20,0),(25,2,0),(25,26,0),(26,21,0),(26,2,0),(26,25,0),(27,22,0),(27,8,0),(27,2,0),(28,22,0),(28,2,0),(28,24,0),(29,23,0),(29,2,0),(30,23,0),(30,2,0),(31,21,0),(31,7,0),(31,2,0),(11,14,0),(12,13,0),(14,14,0),(13,13,0),(16,13,0),(15,14,0),(17,14,0),(18,14,0),(21,14,0),(19,14,0),(20,13,0),(22,14,0),(24,14,0),(23,13,0),(25,14,0),(40,1,0),(26,13,0),(41,1,0),(42,1,0),(44,28,0),(45,28,0),(46,28,0),(47,28,0),(48,28,0),(49,28,0),(50,29,0),(51,29,0),(52,29,0),(53,29,0),(54,29,0),(55,29,0),(56,29,0),(57,30,0),(58,30,0),(59,30,0),(60,30,0),(61,30,0);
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
) ENGINE=MyISAM AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_term_taxonomy`
--

LOCK TABLES `wp_term_taxonomy` WRITE;
/*!40000 ALTER TABLE `wp_term_taxonomy` DISABLE KEYS */;
INSERT INTO `wp_term_taxonomy` VALUES (1,1,'category','',0,3),(2,2,'product_type','',0,21),(3,3,'product_type','',0,0),(4,4,'product_type','',0,0),(5,5,'product_type','',0,0),(6,6,'product_visibility','',0,0),(7,7,'product_visibility','',0,1),(8,8,'product_visibility','',0,6),(9,9,'product_visibility','',0,0),(10,10,'product_visibility','',0,0),(11,11,'product_visibility','',0,0),(12,12,'product_visibility','',0,0),(13,13,'product_visibility','',0,6),(14,14,'product_visibility','',0,10),(15,15,'product_cat','',0,0),(16,16,'product_cat','Refillable kitchen cleaning products: plant-based surface spray, dish soap and solid dish blocks in forever bottles you never throw away.',0,3),(17,17,'product_cat','Eco bathroom cleaners that refill from tablets: limescale-busting bathroom spray, glass and mirror cleaner and plastic-free toilet tabs.',0,3),(18,18,'product_cat','Refillable laundry liquid and powder that is gentle on fabrics and skin, with refill boxes that ship plastic-free.',0,2),(19,19,'product_cat','Floor wash concentrate and wood and stone polish for a calm, streak-free home without a cupboard full of plastic.',0,2),(20,20,'product_cat','Foaming hand soap in glass bottles that you refill with dissolving tablets and tap water.',0,1),(21,21,'product_cat','Cleaning refills: concentrate tablets, compostable-lined pouches and refill boxes for every Brimloop bottle.',0,6),(22,22,'product_cat','Low-waste cleaning starter kits with forever bottles and first refills, ready to replace the plastic under your sink.',0,2),(23,23,'product_cat','Plastic-free cleaning tools: coconut-fibre brushes, compostable sponge cloths and bottle accessories.',0,2),(24,24,'bl_scent','Bright, green and zesty refillable cleaners scented with lemon peel and lemon-leaf essential oils. Our kitchen favourite.',0,5),(25,25,'bl_scent','Cool spearmint with a clean mineral note. Plant-based bathroom and glass cleaners that leave rooms smelling fresh, not perfumed.',0,4),(26,26,'bl_scent','Soft bergamot, eucalyptus and a little lavender. Calm, herby refills for dishes, laundry and hand washing.',0,5),(27,27,'bl_scent','Unscented refillable cleaning products with no added fragrance or essential oils. Kind to sensitive noses, babies and pets.',0,3),(28,28,'nav_menu','',0,6),(29,29,'nav_menu','',0,7),(30,30,'nav_menu','',0,5);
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
INSERT INTO `wp_termmeta` VALUES (1,16,'order','0'),(2,17,'order','0'),(3,18,'order','0'),(4,19,'order','0'),(5,20,'order','0'),(6,21,'order','0'),(7,22,'order','0'),(8,23,'order','0'),(9,16,'product_count_product_cat','3'),(10,21,'product_count_product_cat','5'),(11,17,'product_count_product_cat','3'),(12,18,'product_count_product_cat','2'),(13,19,'product_count_product_cat','2'),(14,20,'product_count_product_cat','1'),(15,22,'product_count_product_cat','2'),(16,23,'product_count_product_cat','2');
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
) ENGINE=MyISAM AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_terms`
--

LOCK TABLES `wp_terms` WRITE;
/*!40000 ALTER TABLE `wp_terms` DISABLE KEYS */;
INSERT INTO `wp_terms` VALUES (1,'Uncategorized','uncategorized',0),(2,'simple','simple',0),(3,'grouped','grouped',0),(4,'variable','variable',0),(5,'external','external',0),(6,'exclude-from-search','exclude-from-search',0),(7,'exclude-from-catalog','exclude-from-catalog',0),(8,'featured','featured',0),(9,'outofstock','outofstock',0),(10,'rated-1','rated-1',0),(11,'rated-2','rated-2',0),(12,'rated-3','rated-3',0),(13,'rated-4','rated-4',0),(14,'rated-5','rated-5',0),(15,'Uncategorized','uncategorized',0),(16,'Kitchen','kitchen',0),(17,'Bathroom','bathroom',0),(18,'Laundry','laundry',0),(19,'Floors &amp; surfaces','floors-surfaces',0),(20,'Hand soap','hand-soap',0),(21,'Refill pouches &amp; tablets','refills',0),(22,'Starter kits','starter-kits',0),(23,'Brushes &amp; tools','tools-accessories',0),(24,'Lemon leaf','lemon-leaf',0),(25,'Mint &amp; mineral','mint-mineral',0),(26,'Bergamot garden','bergamot-garden',0),(27,'Fragrance-free','fragrance-free',0),(28,'Brimloop primary','brimloop-primary',0),(29,'Brimloop footer shop','brimloop-footer-shop',0),(30,'Brimloop footer help','brimloop-footer-help',0);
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
) ENGINE=MyISAM AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_usermeta`
--

LOCK TABLES `wp_usermeta` WRITE;
/*!40000 ALTER TABLE `wp_usermeta` DISABLE KEYS */;
INSERT INTO `wp_usermeta` VALUES (1,1,'nickname','shashi'),(2,1,'first_name',''),(3,1,'last_name',''),(4,1,'description',''),(5,1,'rich_editing','true'),(6,1,'syntax_highlighting','true'),(7,1,'infinite_scrolling','true'),(8,1,'comment_shortcuts','false'),(9,1,'admin_color','modern'),(10,1,'use_ssl','0'),(11,1,'show_admin_bar_front','true'),(12,1,'locale',''),(13,1,'wp_capabilities','a:1:{s:13:\"administrator\";b:1;}'),(14,1,'wp_user_level','10'),(15,1,'dismissed_wp_pointers',''),(16,1,'show_welcome_panel','1'),(17,1,'session_tokens','a:2:{s:64:\"0a2da5372c17178910c69abfb8d9827023f38efd986a58131ac32fa247fd48c8\";a:4:{s:10:\"expiration\";i:1794904716;s:2:\"ip\";s:3:\"::1\";s:2:\"ua\";s:81:\"Mozilla/5.0 (Windows NT; Windows NT 10.0; en-IN) WindowsPowerShell/5.1.26100.9818\";s:5:\"login\";i:1794731916;}s:64:\"b87e8df1fc3bd59b519f9fb4b720e900506fef3de4d5ffcbd619c653da9c4b00\";a:4:{s:10:\"expiration\";i:1794904848;s:2:\"ip\";s:3:\"::1\";s:2:\"ua\";s:11:\"curl/8.22.0\";s:5:\"login\";i:1794732048;}}'),(18,1,'wc_last_active','1794732048'),(20,1,'_woocommerce_persistent_cart_1','a:1:{s:4:\"cart\";a:0:{}}'),(21,1,'_woocommerce_load_saved_cart_after_login','1'),(22,1,'_woocommerce_tracks_anon_id','woo:HCLAhqlqnX/45mttlz9KXiIy'),(23,1,'wp_dashboard_quick_press_last_post_id','62');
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
INSERT INTO `wp_users` VALUES (1,'shashi','$wp$2y$10$ZP8Irdj45TTRSznqSZCxKOwDlcu4N0Kp9vzeTU3VtjMXKV9K6whIC','shashi','admin@example.com','http://localhost/sites/brimloop-refill-store-animated/brimloop','2026-11-15 07:57:24','',0,'shashi');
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
INSERT INTO `wp_wc_admin_note_actions` VALUES (1,1,'notify-refund-returns-page','Edit page','http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-admin/post.php?post=10&action=edit','actioned','',NULL,NULL);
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
INSERT INTO `wp_wc_admin_notes` VALUES (1,'wc-refund-returns-page','info','en_US','Setup a Refund and Returns Policy page to boost your store\'s credibility.','We have created a sample draft Refund and Returns Policy page for you. Please have a look and update it to fit your store.','{}','unactioned','woocommerce-core','2026-11-15 08:08:29',NULL,0,'plain','',0,0,'info');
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
INSERT INTO `wp_wc_category_lookup` VALUES (15,15),(16,16),(17,17),(18,18),(19,19),(20,20),(21,21),(22,22),(23,23);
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
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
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
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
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
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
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
INSERT INTO `wp_wc_product_download_directories` VALUES (1,'file://C:/wamp64/www/sites/brimloop-refill-store-animated/wp-content/uploads/woocommerce_uploads/',1),(2,'http://localhost/sites/brimloop-refill-store-animated/brimloop/wp-content/uploads/woocommerce_uploads/',1);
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
INSERT INTO `wp_wc_product_meta_lookup` VALUES (11,'BL-KI-001','',0,0,12.0000,12.0000,0,58,'instock',2,5.00,412,'taxable',''),(12,'BL-RF-001','',0,0,14.0000,14.0000,0,60,'instock',3,4.33,288,'taxable',''),(13,'BL-RF-002','',0,0,16.0000,16.0000,0,60,'instock',2,4.00,356,'taxable',''),(14,'BL-KI-002','',0,0,14.0000,14.0000,0,60,'instock',1,5.00,301,'taxable',''),(15,'BL-KI-003','',0,0,9.0000,9.0000,0,60,'instock',2,4.50,174,'taxable',''),(16,'BL-BA-001','',0,0,12.0000,12.0000,0,60,'instock',3,4.00,244,'taxable',''),(17,'BL-RF-003','',0,0,11.0000,11.0000,0,60,'instock',1,5.00,198,'taxable',''),(18,'BL-BA-002','',0,0,13.0000,13.0000,0,5,'instock',3,4.67,167,'taxable',''),(19,'BL-BA-003','',0,0,12.0000,12.0000,0,60,'instock',2,4.50,133,'taxable',''),(20,'BL-LA-001','',0,0,18.0000,18.0000,0,60,'instock',3,4.33,339,'taxable',''),(21,'BL-LA-002','',0,0,22.0000,22.0000,0,60,'instock',2,4.50,112,'taxable',''),(22,'BL-RF-004','',0,0,30.0000,30.0000,1,60,'instock',3,4.67,151,'taxable',''),(23,'BL-FL-001','',0,0,16.0000,16.0000,0,60,'instock',2,4.00,126,'taxable',''),(24,'BL-FL-002','',0,0,15.0000,15.0000,0,60,'instock',3,4.67,84,'taxable',''),(25,'BL-HS-001','',0,0,14.0000,14.0000,0,60,'instock',2,4.50,222,'taxable',''),(26,'BL-RF-005','',0,0,9.0000,9.0000,0,60,'instock',3,4.33,205,'taxable',''),(27,'BL-KIT-001','',0,0,56.0000,56.0000,1,60,'instock',0,0.00,0,'taxable',''),(28,'BL-KIT-002','',0,0,32.0000,32.0000,0,60,'instock',0,0.00,0,'taxable',''),(29,'BL-TL-001','',0,0,9.0000,9.0000,0,60,'instock',0,0.00,0,'taxable',''),(30,'BL-TL-002','',0,0,10.0000,10.0000,0,60,'instock',0,0.00,0,'taxable',''),(31,'BL-CLUB-1','',1,0,29.0000,29.0000,0,NULL,'instock',0,0.00,0,'taxable','');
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
) ENGINE=MyISAM AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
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
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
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
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wp_woocommerce_sessions`
--

LOCK TABLES `wp_woocommerce_sessions` WRITE;
/*!40000 ALTER TABLE `wp_woocommerce_sessions` DISABLE KEYS */;
INSERT INTO `wp_woocommerce_sessions` VALUES (1,'t_66f1b61fff2e01918c42343b40aac2','a:2:{s:11:\"cart_totals\";s:393:\"a:15:{s:8:\"subtotal\";s:2:\"29\";s:12:\"subtotal_tax\";d:0;s:14:\"shipping_total\";s:1:\"0\";s:12:\"shipping_tax\";d:0;s:14:\"shipping_taxes\";a:0:{}s:14:\"discount_total\";d:0;s:12:\"discount_tax\";d:0;s:19:\"cart_contents_total\";s:2:\"29\";s:17:\"cart_contents_tax\";i:0;s:19:\"cart_contents_taxes\";a:0:{}s:9:\"fee_total\";s:1:\"0\";s:7:\"fee_tax\";d:0;s:9:\"fee_taxes\";a:0:{}s:5:\"total\";s:5:\"29.00\";s:9:\"total_tax\";d:0;}\";s:4:\"cart\";s:410:\"a:1:{s:32:\"c16a5320fa475530d9583c34fd356ef5\";a:11:{s:3:\"key\";s:32:\"c16a5320fa475530d9583c34fd356ef5\";s:10:\"product_id\";i:31;s:12:\"variation_id\";i:0;s:9:\"variation\";a:0:{}s:8:\"quantity\";i:1;s:9:\"data_hash\";s:32:\"b5c1d5ca8bae6d4896cf1807cdf763f0\";s:13:\"line_tax_data\";a:2:{s:8:\"subtotal\";a:0:{}s:5:\"total\";a:0:{}}s:13:\"line_subtotal\";d:29;s:17:\"line_subtotal_tax\";d:0;s:10:\"line_total\";d:29;s:8:\"line_tax\";d:0;}}\";}',1794904675),(2,'1','a:1:{s:8:\"customer\";s:760:\"a:28:{s:2:\"id\";s:1:\"1\";s:13:\"date_modified\";s:0:\"\";s:10:\"first_name\";s:0:\"\";s:9:\"last_name\";s:0:\"\";s:7:\"company\";s:0:\"\";s:5:\"phone\";s:0:\"\";s:5:\"email\";s:17:\"admin@example.com\";s:7:\"address\";s:0:\"\";s:9:\"address_1\";s:0:\"\";s:9:\"address_2\";s:0:\"\";s:4:\"city\";s:0:\"\";s:5:\"state\";s:2:\"CA\";s:8:\"postcode\";s:0:\"\";s:7:\"country\";s:2:\"US\";s:19:\"shipping_first_name\";s:0:\"\";s:18:\"shipping_last_name\";s:0:\"\";s:16:\"shipping_company\";s:0:\"\";s:14:\"shipping_phone\";s:0:\"\";s:16:\"shipping_address\";s:0:\"\";s:18:\"shipping_address_1\";s:0:\"\";s:18:\"shipping_address_2\";s:0:\"\";s:13:\"shipping_city\";s:0:\"\";s:14:\"shipping_state\";s:2:\"CA\";s:17:\"shipping_postcode\";s:0:\"\";s:16:\"shipping_country\";s:2:\"US\";s:13:\"is_vat_exempt\";s:0:\"\";s:19:\"calculated_shipping\";s:0:\"\";s:9:\"meta_data\";a:0:{}}\";}',1795336723),(3,'t_db2fc9981469e982750fdcacfe9bca','a:3:{s:8:\"customer\";s:871:\"a:28:{s:2:\"id\";s:1:\"0\";s:13:\"date_modified\";s:0:\"\";s:10:\"first_name\";s:4:\"Test\";s:9:\"last_name\";s:7:\"Shopper\";s:7:\"company\";s:0:\"\";s:5:\"phone\";s:10:\"5555550100\";s:5:\"email\";s:20:\"e2e-test@example.com\";s:7:\"address\";s:9:\"12 Elm St\";s:9:\"address_1\";s:9:\"12 Elm St\";s:9:\"address_2\";s:0:\"\";s:4:\"city\";s:9:\"Asheville\";s:5:\"state\";s:2:\"NC\";s:8:\"postcode\";s:5:\"28801\";s:7:\"country\";s:2:\"US\";s:19:\"shipping_first_name\";s:4:\"Test\";s:18:\"shipping_last_name\";s:7:\"Shopper\";s:16:\"shipping_company\";s:0:\"\";s:14:\"shipping_phone\";s:10:\"5555550100\";s:16:\"shipping_address\";s:9:\"12 Elm St\";s:18:\"shipping_address_1\";s:9:\"12 Elm St\";s:18:\"shipping_address_2\";s:0:\"\";s:13:\"shipping_city\";s:9:\"Asheville\";s:14:\"shipping_state\";s:2:\"NC\";s:17:\"shipping_postcode\";s:5:\"28801\";s:16:\"shipping_country\";s:2:\"US\";s:13:\"is_vat_exempt\";s:0:\"\";s:19:\"calculated_shipping\";s:0:\"\";s:9:\"meta_data\";a:0:{}}\";s:21:\"chosen_payment_method\";s:3:\"cod\";s:20:\"stock_holding_orders\";s:92:\"a:2:{s:8:\"customer\";s:32:\"t_db2fc9981469e982750fdcacfe9bca\";s:9:\"order_ids\";a:1:{i:0;i:69;}}\";}',1795279792);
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

-- Dump completed on 2026-11-19 22:24:31
