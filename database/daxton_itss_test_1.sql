-- Daxton ITSS (Test 1) — Clean Ready-to-Import MySQL Database Dump
-- Excludes live session/cache rows for security.
CREATE DATABASE IF NOT EXISTS `daxton_itss_test_1` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `daxton_itss_test_1`;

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
DROP TABLE IF EXISTS `agency_campaigns`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `agency_campaigns` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `agency_client_id` bigint(20) unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `platform` varchar(255) NOT NULL DEFAULT 'Meta / Instagram',
  `budget` decimal(12,2) NOT NULL DEFAULT 0.00,
  `spent` decimal(12,2) NOT NULL DEFAULT 0.00,
  `impressions` int(10) unsigned NOT NULL DEFAULT 0,
  `clicks` int(10) unsigned NOT NULL DEFAULT 0,
  `leads_generated` int(10) unsigned NOT NULL DEFAULT 0,
  `status` varchar(255) NOT NULL DEFAULT 'live',
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `agency_campaigns_agency_client_id_foreign` (`agency_client_id`),
  CONSTRAINT `agency_campaigns_agency_client_id_foreign` FOREIGN KEY (`agency_client_id`) REFERENCES `agency_clients` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `agency_clients`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `agency_clients` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `industry` varchar(255) DEFAULT NULL,
  `contact_name` varchar(255) DEFAULT NULL,
  `contact_phone` varchar(255) DEFAULT NULL,
  `instagram_handle` varchar(255) DEFAULT NULL,
  `website_url` varchar(255) DEFAULT NULL,
  `monthly_retainer` decimal(12,2) NOT NULL DEFAULT 0.00,
  `services_scope` varchar(255) DEFAULT NULL,
  `account_manager` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'active',
  `renewal_date` date DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `ai_builders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `ai_builders` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `target_role` varchar(255) NOT NULL,
  `utr_number` varchar(255) DEFAULT NULL,
  `payment_status` varchar(255) NOT NULL DEFAULT 'pending',
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `ai_evaluations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `ai_evaluations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `designation` varchar(255) DEFAULT NULL,
  `experience_years` varchar(255) DEFAULT NULL,
  `ai_score` tinyint(3) unsigned NOT NULL DEFAULT 0,
  `ip_location` varchar(255) DEFAULT NULL,
  `utr_number` varchar(255) DEFAULT NULL,
  `payment_status` varchar(255) NOT NULL DEFAULT 'pending',
  `suitability_summary` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `appi_chat_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `appi_chat_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `session_id` varchar(80) NOT NULL,
  `topic` varchar(255) NOT NULL DEFAULT 'general',
  `user_message` text NOT NULL,
  `bot_reply` text NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `captured_lead` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `appi_chat_logs_session_id_index` (`session_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `audit_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `audit_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `actor_name` varchar(255) NOT NULL DEFAULT 'System',
  `action` varchar(255) NOT NULL,
  `target_type` varchar(255) DEFAULT NULL,
  `target_id` varchar(255) DEFAULT NULL,
  `details` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `audit_logs_user_id_foreign` (`user_id`),
  CONSTRAINT `audit_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `blogs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `blogs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `category` varchar(255) NOT NULL DEFAULT 'Enterprise AI',
  `cover_image` varchar(255) DEFAULT NULL,
  `excerpt` varchar(400) DEFAULT NULL,
  `content` longtext NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'published',
  `published_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `blogs_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `career_applications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `career_applications` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `role` varchar(255) NOT NULL,
  `training_course` varchar(255) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `city` varchar(255) DEFAULT NULL,
  `experience` varchar(255) DEFAULT NULL,
  `graduation_degree` varchar(255) DEFAULT NULL,
  `training_mode` varchar(255) DEFAULT NULL,
  `interested_in_ppo` tinyint(1) NOT NULL DEFAULT 0,
  `portfolio_url` varchar(255) DEFAULT NULL,
  `resume_original_name` varchar(255) DEFAULT NULL,
  `resume_path` varchar(255) DEFAULT NULL,
  `note` text DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'received',
  `interview_score` tinyint(3) unsigned DEFAULT NULL,
  `interviewer_notes` text DEFAULT NULL,
  `interview_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `content_calendar_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `content_calendar_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `agency_client_id` bigint(20) unsigned DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `platform` varchar(255) NOT NULL DEFAULT 'Instagram',
  `content_type` varchar(255) NOT NULL DEFAULT 'Reel',
  `publish_date` date NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'idea',
  `owner` varchar(255) DEFAULT NULL,
  `asset_link` varchar(255) DEFAULT NULL,
  `caption_notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `content_calendar_items_agency_client_id_foreign` (`agency_client_id`),
  CONSTRAINT `content_calendar_items_agency_client_id_foreign` FOREIGN KEY (`agency_client_id`) REFERENCES `agency_clients` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `expenses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `expenses` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `type` varchar(255) NOT NULL DEFAULT 'expense',
  `title` varchar(255) NOT NULL,
  `category` varchar(255) NOT NULL DEFAULT 'Operations',
  `amount` decimal(12,2) NOT NULL,
  `gst_rate` decimal(5,2) NOT NULL DEFAULT 18.00,
  `gst_type` varchar(255) NOT NULL DEFAULT 'intra',
  `gst_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `is_itc_eligible` tinyint(1) NOT NULL DEFAULT 1,
  `sac_hsn` varchar(255) NOT NULL DEFAULT '998314',
  `payment_method` varchar(255) NOT NULL DEFAULT 'UPI',
  `office` varchar(255) NOT NULL DEFAULT 'Pune',
  `vendor` varchar(255) DEFAULT NULL,
  `reference_no` varchar(255) DEFAULT NULL,
  `txn_date` date NOT NULL,
  `notes` text DEFAULT NULL,
  `recorded_by` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `inquiries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `inquiries` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `company` varchar(255) DEFAULT NULL,
  `service_interest` varchar(255) NOT NULL DEFAULT 'Enterprise AI',
  `source_page` varchar(255) NOT NULL DEFAULT 'contact',
  `utm_source` varchar(255) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `internal_notes` text DEFAULT NULL,
  `metadata` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`metadata`)),
  `status` varchar(255) NOT NULL DEFAULT 'new',
  `assigned_to` varchar(255) DEFAULT NULL,
  `follow_up_date` date DEFAULT NULL,
  `estimated_value` decimal(12,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `instagram_posts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `instagram_posts` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `image_path` varchar(255) NOT NULL,
  `category` varchar(255) NOT NULL DEFAULT 'Inside Daxton',
  `tag` varchar(255) NOT NULL DEFAULT 'STUDIO',
  `caption` text NOT NULL,
  `likes_label` varchar(255) NOT NULL DEFAULT '0',
  `posted_label` varchar(255) NOT NULL DEFAULT 'Today',
  `permalink` varchar(255) DEFAULT NULL,
  `sort_order` int(10) unsigned NOT NULL DEFAULT 0,
  `is_visible` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `job_openings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `job_openings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `team` varchar(255) NOT NULL DEFAULT 'Product Engineering',
  `location` varchar(255) NOT NULL DEFAULT 'Pune / Satara / Hybrid',
  `type` varchar(255) NOT NULL DEFAULT 'Full-Time',
  `experience` varchar(255) DEFAULT NULL,
  `summary` text NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `newsletter_subscribers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `newsletter_subscribers` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `email` varchar(255) NOT NULL,
  `source` varchar(255) NOT NULL DEFAULT 'footer',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `newsletter_subscribers_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `site_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `site_settings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(255) NOT NULL,
  `value` text DEFAULT NULL,
  `group` varchar(255) NOT NULL DEFAULT 'general',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `site_settings_key_unique` (`key`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'super_admin',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;



/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

LOCK TABLES `agency_campaigns` WRITE;
/*!40000 ALTER TABLE `agency_campaigns` DISABLE KEYS */;
INSERT INTO `agency_campaigns` VALUES (1,1,'Pune Winter Sale Reels Boost','Meta / Instagram',40000.00,28400.00,184500,6420,168,'live','2026-12-14','2027-01-13','2026-12-25 22:26:15','2026-12-25 22:26:15'),(2,2,'Dealer Franchise Search Ads','Google Ads',50000.00,31200.00,42900,2140,74,'live','2026-12-11','2027-01-10','2026-12-25 22:26:15','2026-12-25 22:26:15'),(3,3,'Launch Teaser Story Ads','Meta / Instagram',20000.00,6800.00,51200,1890,43,'live','2026-12-21','2027-01-20','2026-12-25 22:26:15','2026-12-25 22:26:15');
/*!40000 ALTER TABLE `agency_campaigns` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `agency_clients` WRITE;
/*!40000 ALTER TABLE `agency_clients` DISABLE KEYS */;
INSERT INTO `agency_clients` VALUES (1,'Sahyadri Retail Group','Retail & FMCG','Sneha Patil','+91 98901 33445','@sahyadriretail','https://daxtonitss.com',65000.00,'Instagram Reels, Meta Ads, Local SEO','Aarav Joshi (Marketing)','active','2027-01-19','Scaling festive offers across Pune & Satara stores.','2026-12-25 22:26:15','2026-12-25 22:26:15'),(2,'Kaveri Agro Tech','AgriTech B2B','Prasad Mane','+91 97654 22109','@kaveriagrotech',NULL,45000.00,'Google Ads, Lead Gen Landing Page, YouTube','Aarav Joshi (Marketing)','active','2027-01-10',NULL,'2026-12-25 22:26:15','2026-12-25 22:26:15'),(3,'Indraneel Pets / Daxton Store','E-Commerce','Rohan More','+91 92092 77079','@daxtonitss',NULL,35000.00,'Instagram Shop, Performance Ads, Influencer Collabs','Daxton Admin','onboarding','2027-01-26',NULL,'2026-12-25 22:26:15','2026-12-25 22:26:15');
/*!40000 ALTER TABLE `agency_clients` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `ai_builders` WRITE;
/*!40000 ALTER TABLE `ai_builders` DISABLE KEYS */;
INSERT INTO `ai_builders` VALUES (1,'Neha Chavan','neha.chavan@yahoo.com','+91 91452 33098','QA Analyst — Voice & Email','UTR435920045118','pending','generated','Generated ATS-friendly resume emphasizing QualDX-style rubric auditing.','2026-12-25 13:26:13','2026-12-25 13:26:13'),(2,'Omkar Salunkhe','omkar.s@gmail.com','+91 97640 12098','Data Engineer (ETL)','UTR435812398445','verified','verified','Finalized resume exported for BigQuery / Snowflake roles.','2026-12-22 22:26:13','2026-12-23 22:26:13');
/*!40000 ALTER TABLE `ai_builders` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `ai_evaluations` WRITE;
/*!40000 ALTER TABLE `ai_evaluations` DISABLE KEYS */;
INSERT INTO `ai_evaluations` VALUES (1,'Tanvi Gokhale','tanvi.g@mail.com','+91 98225 44109','Operations Team Lead','6 yrs',84,'Pune, MH, IN','UTR435912880142','pending','Strong WFM & SLA governance background; recommended to highlight Erlang-C forecasting metrics.','2026-12-25 17:26:13','2026-12-25 17:26:13'),(2,'Karan Mehta','karan.mehta@gmail.com','+91 99700 66231','Full-Stack Developer','2.5 yrs',78,'Mumbai, MH, IN','UTR435899114023','verified','Solid Laravel + React portfolio; add automated testing & CI/CD outcomes for higher ATS score.','2026-12-23 22:26:13','2026-12-24 22:26:13');
/*!40000 ALTER TABLE `ai_evaluations` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `appi_chat_logs` WRITE;
/*!40000 ALTER TABLE `appi_chat_logs` DISABLE KEYS */;
INSERT INTO `appi_chat_logs` VALUES (1,'demo-s1','manplandx','Can ManPlanDx handle 1,000 BPO seats across 2 cities?','Yes! ManPlanDx handles multi-site ODC seat planning, locked Erlang-C formulas, and 52-week LTCP forecasting.','103.21.58.12',1,'2026-12-25 18:26:15','2026-12-25 18:26:15'),(2,'demo-s2','digital-marketing','Do you run Instagram ads and SEO for businesses?','Yes! Daxton Digital Marketing Agency manages Instagram Reels, Meta/Google Ads, Technical SEO, and full lead-gen funnels.','122.170.44.9',0,'2026-12-25 20:26:15','2026-12-25 20:26:15'),(3,'demo-s3','offices','Where is your Satara office located?','Our Operations Hub is at Office No. 5, Generation Building, Ajinkya Colony, Powai Naka, Satara – 415001.','49.36.112.44',0,'2026-12-25 21:41:15','2026-12-25 21:41:15');
/*!40000 ALTER TABLE `appi_chat_logs` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `audit_logs` WRITE;
/*!40000 ALTER TABLE `audit_logs` DISABLE KEYS */;
INSERT INTO `audit_logs` VALUES (1,NULL,'System','suite.initialized','Database',NULL,'Enterprise Admin Suite, Daxfyn Finance Tracker & Digital Marketing Agency Hub seeded in MySQL daxton_itss_test_1.','127.0.0.1','2026-12-25 22:26:15','2026-12-25 22:26:15'),(2,1,'Daxton Admin','auth.login','User','1','Signed into Admin Portal.','127.0.0.1','2026-12-25 22:40:12','2026-12-25 22:40:12'),(3,1,'Daxton Admin','auth.login','User','1','Signed into Admin Portal.','127.0.0.1','2026-12-25 22:42:43','2026-12-25 22:42:43');
/*!40000 ALTER TABLE `audit_logs` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `blogs` WRITE;
/*!40000 ALTER TABLE `blogs` DISABLE KEYS */;
INSERT INTO `blogs` VALUES (1,'Replacing Fragile Spreadsheets with Governed 52-Week Capacity Planning','governed-52-week-capacity-planning','Workforce Intelligence','/images/editorial-workstation.jpg','How multi-site BPOs eliminate ODC seat shortages and spreadsheet formula drift using locked Erlang-C forecasting in ManPlanDx.','Enterprise contact centers operate across volatile volumes, attrition curves, and dedicated client ODCs. By migrating from ad-hoc Excel trackers to a governed WFM platform like ManPlanDx, operations leaders align headcount, classroom capacity, and physical desk supply 52 weeks out with complete auditability.','published','2026-12-21 22:26:13','2026-12-21 22:26:13','2026-12-21 22:26:13'),(2,'Deploying Tenant-Isolated Appi AI Copilots Without Exposing Enterprise Data','tenant-isolated-appi-ai-copilots','Enterprise AI','/images/ai-hardware-macro.jpg','A Zero-Trust blueprint for running retrieval-augmented copilots inside AWS Bedrock, Azure OpenAI, and Google Vertex AI VPCs.','Security leaders rightly hesitate to connect proprietary SOPs and customer records to public models. Daxton ITSS architects tenant-isolated RAG pipelines with role-based access control, full prompt audit trails, and zero external model training.','published','2026-12-15 22:26:13','2026-12-15 22:26:13','2026-12-15 22:26:13');
/*!40000 ALTER TABLE `blogs` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `career_applications` WRITE;
/*!40000 ALTER TABLE `career_applications` DISABLE KEYS */;
INSERT INTO `career_applications` VALUES (1,'Senior Laravel & Full-Stack Engineer',NULL,'Aditya Pawar','aditya.pawar@devmail.in','+91 95450 22110','Pune','4.5 yrs','B.E. Computer Engineering','Hybrid',0,'https://github.com/adityapawar-dev','Aditya_Pawar_Laravel_CV.pdf',NULL,'Built multi-tenant SaaS billing and queue systems in Laravel 11 + MySQL.','shortlisted',NULL,NULL,NULL,'2026-12-24 22:26:13','2026-12-25 16:26:13',NULL),(2,'Software Development & AI Intern','Full-Stack + Appi AI Track','Prachi Shinde','prachi.shinde@outlook.com','+91 88061 77442','Satara','Fresher','B.Tech AI & Data Science','On-Site',1,'https://linkedin.com/in/prachi-shinde','Prachi_Shinde_Resume.pdf',NULL,'Interested in Daxton Academy internship leading to PPO.','received',NULL,NULL,NULL,'2026-12-25 14:26:13','2026-12-25 14:26:13',NULL),(3,'Cloud & Cybersecurity Analyst (SOC / VAPT)',NULL,'Siddharth Kale','skale.sec@proton.me','+91 99220 55678','Pune','3 yrs','MCA Cybersecurity','On-Site',0,'https://linkedin.com/in/siddharthkale-sec','Siddharth_Kale_VAPT.pdf',NULL,'CEH certified with hands-on OWASP API pentesting & Sentinel SIEM experience.','interviewed',NULL,NULL,NULL,'2026-12-21 22:26:13','2026-12-24 22:26:13',NULL);
/*!40000 ALTER TABLE `career_applications` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `content_calendar_items` WRITE;
/*!40000 ALTER TABLE `content_calendar_items` DISABLE KEYS */;
INSERT INTO `content_calendar_items` VALUES (1,1,'Store Walkthrough 30s Reel','Instagram','Reel','2026-12-27','scheduled','Aarav',NULL,NULL,'2026-12-25 22:26:15','2026-12-25 22:26:15'),(2,2,'5 Tips for Modern Drip Irrigation','LinkedIn','Carousel','2026-12-29','design','Riya',NULL,NULL,'2026-12-25 22:26:15','2026-12-25 22:26:15'),(3,3,'Customer Unboxing UGC Video','Instagram','Reel','2026-12-31','review','Aarav',NULL,NULL,'2026-12-25 22:26:15','2026-12-25 22:26:15'),(4,1,'New Year Offer Static Ad Set','Meta Ads','Ad','2027-01-01','idea','Meera',NULL,NULL,'2026-12-25 22:26:15','2026-12-25 22:26:15');
/*!40000 ALTER TABLE `content_calendar_items` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `expenses` WRITE;
/*!40000 ALTER TABLE `expenses` DISABLE KEYS */;
INSERT INTO `expenses` VALUES (1,'income','ManPlanDx Annual Retainer — Vertex BPO','SaaS Subscription',240000.00,18.00,'intra',0.00,1,'998314','Bank','Pune','Vertex Global BPO','INV-2026-104','2026-12-24','Q4 license tranche','Daxton Admin','2026-12-25 22:26:15','2026-12-25 22:26:15'),(2,'income','Digital Marketing Retainer — Sahyadri Retail','Agency Retainer',65000.00,18.00,'intra',0.00,1,'998314','UPI','Satara','Sahyadri Retail Group','INV-2026-109','2026-12-22','SEO + Instagram Reels package','Aarav Joshi (Marketing)','2026-12-25 22:26:15','2026-12-25 22:26:15'),(3,'income','Custom Portal Milestone — Kaveri Agro','Project Billing',115000.00,18.00,'intra',0.00,1,'998314','Bank','Satara','Kaveri Agro Tech','INV-2026-112','2026-12-17','Phase 2 sign-off','Daxton Admin','2026-12-25 22:26:15','2026-12-25 22:26:15'),(4,'expense','Pune HQ Office Rent — Bramha Skyone','Office Rent',68000.00,18.00,'intra',0.00,1,'998314','Bank','Pune','Bramha Realty','EXP-882','2026-12-25','Monthly lease','Daxton Admin','2026-12-25 22:26:15','2026-12-25 22:26:15'),(5,'expense','Satara Ops Hub Rent & Electricity','Office Rent',24500.00,18.00,'intra',0.00,1,'998314','UPI','Satara','Generation Building Trust','EXP-885','2026-12-23','Powai Naka office','Daxton Admin','2026-12-25 22:26:15','2026-12-25 22:26:15'),(6,'expense','AWS / Azure OpenAI Cloud Infrastructure','Cloud & Infra',42800.00,18.00,'intra',0.00,1,'998314','Card','Shared','Amazon Web Services','AWS-DEC-26','2026-12-21','Production SaaS & Appi AI inference','Daxton Admin','2026-12-25 22:26:15','2026-12-25 22:26:15'),(7,'expense','Meta & Google Ads Spend — Agency Pool','Marketing Ads',38500.00,18.00,'intra',0.00,1,'998314','Card','Shared','Meta Platforms / Google','ADS-901','2026-12-20','Daxton brand + client test creatives','Aarav Joshi (Marketing)','2026-12-25 22:26:15','2026-12-25 22:26:15'),(8,'expense','Team Offsite Travel & Studio Coffee','Operations',9200.00,18.00,'intra',0.00,1,'998314','UPI','Satara','Local Vendors','EXP-891','2026-12-19','Pune-Satara sprint sync','Meera Deshpande (HR)','2026-12-25 22:26:15','2026-12-25 22:26:15'),(9,'expense','Figma, Workspace & GitHub Seats','Software Tools',14900.00,18.00,'intra',0.00,1,'998314','Card','Shared','Google / GitHub / Figma','SaaS-412','2026-12-15','Monthly team tools','Daxton Admin','2026-12-25 22:26:15','2026-12-25 22:26:15');
/*!40000 ALTER TABLE `expenses` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `inquiries` WRITE;
/*!40000 ALTER TABLE `inquiries` DISABLE KEYS */;
INSERT INTO `inquiries` VALUES (1,'Rohan Deshmukh','rohan.d@vertexbpo.in','+91 98230 11223','Vertex Global BPO','ManPlanDx (SaaS)','contact','linkedin-campaign','Evaluating 52-week LTCP and multi-site seat planning across Pune and Hyderabad ODC floors (1,400 seats).',NULL,NULL,'new','Riya Kulkarni (Sales)','2026-12-28',450000.00,'2026-12-25 19:26:13','2026-12-25 22:26:15',NULL),(2,'Ananya Kulkarni','ananya@fincorecloud.com','+91 97650 88991','FinCore Cloud Systems','Enterprise AI','home-roi','roi-studio','Looking for tenant-isolated Appi AI copilots connected to Salesforce and internal compliance SOPs.',NULL,NULL,'contacted','Riya Kulkarni (Sales)','2026-12-27',680000.00,'2026-12-24 22:26:13','2026-12-25 22:26:15',NULL),(3,'Vikram Joshi','v.joshi@meridianhealth.org','+91 90112 44556','Meridian Care Desk','QualDX (SaaS)','products','sumwave-referral','Need automated transaction quality audits across 650 voice & email agents with defect loss tracking.',NULL,NULL,'qualified','Daxton Admin',NULL,920000.00,'2026-12-22 22:26:13','2026-12-25 22:26:15',NULL),(4,'Sneha Patil','sneha@sahaydrimart.in','+91 98901 33445','Sahyadri Retail Group','Website Development & Design','smb','instagram-bio','Rebuilding corporate site and B2B dealer portal in Laravel with SEO and Instagram funnel.',NULL,NULL,'won','Aarav Joshi (Marketing)',NULL,185000.00,'2026-12-20 22:26:13','2026-12-25 22:26:15',NULL);
/*!40000 ALTER TABLE `inquiries` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `instagram_posts` WRITE;
/*!40000 ALTER TABLE `instagram_posts` DISABLE KEYS */;
INSERT INTO `instagram_posts` VALUES (1,'/images/culture-whiteboard.jpg','AI Lab','ARCHITECTURE','Mapping multi-agent orchestration paths for Appi AI enterprise copilots inside the studio.','428','2 days ago','https://www.instagram.com/daxtonitss',1,1,'2026-12-25 22:26:15','2026-12-25 22:26:15'),(2,'/images/office-exterior.jpg','Inside Daxton','CAMPUS','Golden hour over our Maharashtra engineering hubs — Pune HQ & Satara Operations.','612','5 days ago','https://www.instagram.com/daxtonitss',2,1,'2026-12-25 22:26:15','2026-12-25 22:26:15'),(3,'/images/insta-desk-detail.jpg','Products','CRAFT','Quiet mornings before release sprints. Shipping ManPlanDx & QualDX with precision.','509','1 week ago','https://www.instagram.com/daxtonitss',3,1,'2026-12-25 22:26:15','2026-12-25 22:26:15'),(4,'/images/team-studio.jpg','Culture','TEAM','Cross-functional architecture reviews around the oak table — zero bloat, pure shipping.','743','2 weeks ago','https://www.instagram.com/daxtonitss',4,1,'2026-12-25 22:26:15','2026-12-25 22:26:15'),(5,'/images/ai-hardware-macro.jpg','AI Lab','INFRA','Tenant-isolated inference infrastructure engineered for zero-leakage enterprise governance.','389','3 weeks ago','https://www.instagram.com/daxtonitss',5,1,'2026-12-25 22:26:15','2026-12-25 22:26:15'),(6,'/images/hero-campus.jpg','Inside Daxton','OPERATIONS','After hours in the command atrium. Building systems that stay online at 99.99%.','814','1 month ago','https://www.instagram.com/daxtonitss',6,1,'2026-12-25 22:26:15','2026-12-25 22:26:15');
/*!40000 ALTER TABLE `instagram_posts` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `job_openings` WRITE;
/*!40000 ALTER TABLE `job_openings` DISABLE KEYS */;
INSERT INTO `job_openings` VALUES (1,'Senior Laravel & Full-Stack Engineer','Product Engineering','Pune / Satara / Hybrid','Full-Time','2–5 yrs','Architect multi-tenant SaaS backends powering ManPlanDx, DaxaTrail, and QualDX with PHP 8.2+, Laravel, queues, and clean API contracts.',1,'2026-12-25 22:26:15','2026-12-25 22:26:15'),(2,'AI / LLM Systems Engineer','Appi AI Lab','Pune / Hybrid','Full-Time','2–5 yrs','Build RAG pipelines, agentic workflows, OCR/ICR extractors, and evaluation harnesses across Azure OpenAI, Bedrock, and Vertex AI.',1,'2026-12-25 22:26:15','2026-12-25 22:26:15'),(3,'Frontend Motion & UI Engineer','Design Engineering','Satara / Remote','Full-Time','2–5 yrs','Craft ultra-responsive, animated web experiences and executive BI interfaces with obsessive attention to typography and performance.',1,'2026-12-25 22:26:15','2026-12-25 22:26:15'),(4,'Cloud & Cybersecurity Analyst (SOC / VAPT)','Trust & Infra','Pune / On-Site','Full-Time','2–5 yrs','Run web/API penetration tests, tune Sentinel SIEM rules, and harden Zero-Trust IAM deployments for enterprise BPO environments.',1,'2026-12-25 22:26:15','2026-12-25 22:26:15'),(5,'Software Development & AI Intern','Daxton Academy','Satara / Pune','Internship','0–1 yr','Structured hands-on training and live product engineering mentorship in Full-Stack Web, AI Automation, Data Science, or Digital Growth.',1,'2026-12-25 22:26:15','2026-12-25 22:26:15');
/*!40000 ALTER TABLE `job_openings` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_12_25_000001_create_daxton_tables',1),(5,'2026_12_25_000002_create_admin_portal_tables',1),(6,'2026_12_25_000003_create_enterprise_admin_suite',1),(7,'2026_12_25_000004_add_gst_fields_to_expenses',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `newsletter_subscribers` WRITE;
/*!40000 ALTER TABLE `newsletter_subscribers` DISABLE KEYS */;
INSERT INTO `newsletter_subscribers` VALUES (1,'ops-lead@enterprise-demo.in','footer','2026-12-25 22:26:13','2026-12-25 22:26:13');
/*!40000 ALTER TABLE `newsletter_subscribers` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `site_settings` WRITE;
/*!40000 ALTER TABLE `site_settings` DISABLE KEYS */;
INSERT INTO `site_settings` VALUES (1,'phone','+91 92092 77079','contact','2026-12-25 22:26:15','2026-12-25 22:26:15'),(2,'email','contact@daxtonitss.com','contact','2026-12-25 22:26:15','2026-12-25 22:26:15'),(3,'instagram_url','https://www.instagram.com/daxtonitss','social','2026-12-25 22:26:15','2026-12-25 22:26:15'),(4,'linkedin_url','https://www.linkedin.com/company/daxton-it-services-solutions-pvt-ltd-2021','social','2026-12-25 22:26:15','2026-12-25 22:26:15'),(5,'x_url','https://x.com/DaxtonItssPvt','social','2026-12-25 22:26:15','2026-12-25 22:26:15'),(6,'facebook_url','https://www.facebook.com/daxtonitss','social','2026-12-25 22:26:15','2026-12-25 22:26:15'),(7,'announcement_banner','','general','2026-12-25 22:26:15','2026-12-25 22:26:15'),(8,'monthly_expense_budget','350000','finance','2026-12-25 22:26:15','2026-12-25 22:26:15'),(9,'pune_hours','Mon – Sat · 09:30 – 19:00 IST','contact','2026-12-25 22:26:15','2026-12-25 22:26:15'),(10,'satara_hours','Mon – Sat · 09:30 – 19:00 IST','contact','2026-12-25 22:26:15','2026-12-25 22:26:15');
/*!40000 ALTER TABLE `site_settings` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Daxton Admin','admin@daxtonitss.com','super_admin',1,'2026-12-25 22:26:12','$2y$12$pZp4sOgiETLf3YTELGs34.bXB.CO36RDs2z8D.bBqOI2e.v1DJhGW',NULL,'2026-12-25 22:26:13','2026-12-25 22:26:13'),(2,'Riya Kulkarni (Sales)','sales@daxtonitss.com','sales',1,NULL,'$2y$12$0q1aPTLiBtChWB04BQ9HBeUN6n6Z3UJ/g78ZwbvI1AzhZHR3B3w6.',NULL,'2026-12-25 22:26:14','2026-12-25 22:26:14'),(3,'Meera Deshpande (HR)','hr@daxtonitss.com','hr',1,NULL,'$2y$12$4o3zuk/qNcjYP2y3gLNMTe3vPQTs0jOJjUPnUg845rSct8pJdzVJa',NULL,'2026-12-25 22:26:14','2026-12-25 22:26:14'),(4,'Aarav Joshi (Marketing)','agency@daxtonitss.com','marketing',1,NULL,'$2y$12$R1zhvk/kIp8itZaWwLkXFOKk9jmoBS8DDsvUypopHIkZWs1oqmuAq',NULL,'2026-12-25 22:26:15','2026-12-25 22:26:15');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

