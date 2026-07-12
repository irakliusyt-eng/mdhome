/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19-11.4.12-MariaDB, for debian-linux-gnu (x86_64)
--
-- Host: 127.0.0.1    Database: Admin_mdhome
-- ------------------------------------------------------
-- Server version	11.4.12-MariaDB-ubu2404

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*M!100616 SET @OLD_NOTE_VERBOSITY=@@NOTE_VERBOSITY, NOTE_VERBOSITY=0 */;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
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

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `featured_products`
--

DROP TABLE IF EXISTS `featured_products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `featured_products` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `slot_key` varchar(255) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `product_id` bigint(20) unsigned DEFAULT NULL,
  `sort_order` int(10) unsigned NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `featured_products_slot_key_unique` (`slot_key`),
  KEY `featured_products_product_id_foreign` (`product_id`),
  CONSTRAINT `featured_products_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `featured_products`
--

LOCK TABLES `featured_products` WRITE;
/*!40000 ALTER TABLE `featured_products` DISABLE KEYS */;
INSERT INTO `featured_products` VALUES
(1,'slot_1','სარბენი ბილიკი პადი',18,1,1,'2026-06-25 09:09:04','2026-06-25 09:19:35'),
(2,'slot_2','სარბენი ბილიკი (130კგ-მდე)A2',19,2,1,'2026-06-25 09:09:04','2026-06-25 09:24:55'),
(3,'slot_3','სარბენი ბილიკი (100კგ-მდე)S1',20,3,1,'2026-06-25 09:09:04','2026-06-25 09:28:53');
/*!40000 ALTER TABLE `featured_products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `homepage_slides`
--

DROP TABLE IF EXISTS `homepage_slides`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `homepage_slides` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(255) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `mobile_image` varchar(255) DEFAULT NULL,
  `product_1_id` bigint(20) unsigned DEFAULT NULL,
  `product_2_id` bigint(20) unsigned DEFAULT NULL,
  `product_3_id` bigint(20) unsigned DEFAULT NULL,
  `product_4_id` bigint(20) unsigned DEFAULT NULL,
  `popular_massage_product_id` bigint(20) unsigned DEFAULT NULL,
  `popular_tennis_product_id` bigint(20) unsigned DEFAULT NULL,
  `popular_billiard_product_id` bigint(20) unsigned DEFAULT NULL,
  `popular_basketball_product_id` bigint(20) unsigned DEFAULT NULL,
  `sort_order` int(10) unsigned NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `homepage_slides_key_unique` (`key`),
  KEY `homepage_slides_product_1_id_foreign` (`product_1_id`),
  KEY `homepage_slides_product_2_id_foreign` (`product_2_id`),
  KEY `homepage_slides_product_3_id_foreign` (`product_3_id`),
  KEY `homepage_slides_product_4_id_foreign` (`product_4_id`),
  KEY `homepage_slides_popular_massage_product_id_foreign` (`popular_massage_product_id`),
  KEY `homepage_slides_popular_tennis_product_id_foreign` (`popular_tennis_product_id`),
  KEY `homepage_slides_popular_billiard_product_id_foreign` (`popular_billiard_product_id`),
  KEY `homepage_slides_popular_basketball_product_id_foreign` (`popular_basketball_product_id`),
  CONSTRAINT `homepage_slides_popular_basketball_product_id_foreign` FOREIGN KEY (`popular_basketball_product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL,
  CONSTRAINT `homepage_slides_popular_billiard_product_id_foreign` FOREIGN KEY (`popular_billiard_product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL,
  CONSTRAINT `homepage_slides_popular_massage_product_id_foreign` FOREIGN KEY (`popular_massage_product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL,
  CONSTRAINT `homepage_slides_popular_tennis_product_id_foreign` FOREIGN KEY (`popular_tennis_product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL,
  CONSTRAINT `homepage_slides_product_1_id_foreign` FOREIGN KEY (`product_1_id`) REFERENCES `products` (`id`) ON DELETE SET NULL,
  CONSTRAINT `homepage_slides_product_2_id_foreign` FOREIGN KEY (`product_2_id`) REFERENCES `products` (`id`) ON DELETE SET NULL,
  CONSTRAINT `homepage_slides_product_3_id_foreign` FOREIGN KEY (`product_3_id`) REFERENCES `products` (`id`) ON DELETE SET NULL,
  CONSTRAINT `homepage_slides_product_4_id_foreign` FOREIGN KEY (`product_4_id`) REFERENCES `products` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `homepage_slides`
--

LOCK TABLES `homepage_slides` WRITE;
/*!40000 ALTER TABLE `homepage_slides` DISABLE KEYS */;
INSERT INTO `homepage_slides` VALUES
(1,'slide_treadmill','Treadmill Slide',NULL,'homepage-slides/2JtYpaVCt47m3ecLXnLSey23TdTRX1TbfSueyFsG.png',19,20,14,16,NULL,NULL,NULL,NULL,1,1,'2026-06-25 08:13:37','2026-06-25 11:26:53'),
(2,'slide_massage','Massage Slide',NULL,NULL,14,NULL,NULL,NULL,NULL,NULL,NULL,NULL,2,1,'2026-06-25 08:13:37','2026-06-25 09:30:57'),
(3,'slide_gameroom','Game Room Slide',NULL,NULL,15,17,NULL,NULL,NULL,NULL,NULL,NULL,3,1,'2026-06-25 08:13:37','2026-06-25 09:36:53');
/*!40000 ALTER TABLE `homepage_slides` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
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

--
-- Dumping data for table `job_batches`
--

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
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

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `landing_leads`
--

DROP TABLE IF EXISTS `landing_leads`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `landing_leads` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `landing_page_id` bigint(20) unsigned DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `landing_title` varchar(255) DEFAULT NULL,
  `landing_slug` varchar(255) DEFAULT NULL,
  `product_title` varchar(255) DEFAULT NULL,
  `page_url` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'new',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `landing_leads_landing_page_id_foreign` (`landing_page_id`),
  CONSTRAINT `landing_leads_landing_page_id_foreign` FOREIGN KEY (`landing_page_id`) REFERENCES `landing_pages` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `landing_leads`
--

LOCK TABLES `landing_leads` WRITE;
/*!40000 ALTER TABLE `landing_leads` DISABLE KEYS */;
INSERT INTO `landing_leads` VALUES
(3,6,'სატესტო ახალ დამატებული','555939393','სარბენიბილიკი','sarbenibiliki','სარბენი ბილიკი (130კგ-მდე)A2','https://mdhome.ge/landing/sarbenibiliki','new','2026-07-12 11:04:29','2026-07-12 11:04:29');
/*!40000 ALTER TABLE `landing_leads` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `landing_pages`
--

DROP TABLE IF EXISTS `landing_pages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `landing_pages` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint(20) unsigned DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `template` varchar(255) NOT NULL DEFAULT 'premium',
  `kicker` varchar(255) DEFAULT NULL,
  `subtitle` text DEFAULT NULL,
  `hero_image` varchar(255) DEFAULT NULL,
  `badge_1` varchar(255) DEFAULT NULL,
  `badge_2` varchar(255) DEFAULT NULL,
  `badge_3` varchar(255) DEFAULT NULL,
  `cta_text` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `lead_form_enabled` tinyint(1) NOT NULL DEFAULT 1,
  `lead_form_title` varchar(255) DEFAULT NULL,
  `lead_form_button_text` varchar(255) DEFAULT NULL,
  `lead_form_success_text` varchar(255) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `landing_pages_slug_unique` (`slug`),
  KEY `landing_pages_product_id_foreign` (`product_id`),
  CONSTRAINT `landing_pages_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `landing_pages`
--

LOCK TABLES `landing_pages` WRITE;
/*!40000 ALTER TABLE `landing_pages` DISABLE KEYS */;
INSERT INTO `landing_pages` VALUES
(1,NULL,'პირველი სატესტო ლენდინგი','pirveli-satesto-lendingi','premium','კიქერი',NULL,'landings/VPkNX9V4rIw4Yv94c4OR4TO69RKSW5C0S8fwrPqF.png',NULL,NULL,NULL,'შეკვეთა',1,1,NULL,NULL,NULL,0,'2026-06-24 11:50:44','2026-06-24 11:50:44'),
(2,NULL,'მეორე სატესტო ლენდინგი','meore-satesto-lendingi','premium','კიკერი','gamarjoba','landings/DQTMRouRG0picM5BwIgJ8zOoTfMjO98JPM2Vddsd.png',NULL,NULL,NULL,'შეკვეთა',1,1,NULL,NULL,NULL,0,'2026-06-24 11:58:03','2026-06-24 11:58:03'),
(3,3,'სარბენი პადი','sarbeni-padi','premium',NULL,'სადასდადე',NULL,NULL,NULL,NULL,'შეკვეთა',1,1,NULL,NULL,NULL,0,'2026-06-25 17:13:07','2026-06-25 17:13:07'),
(6,19,'სარბენიბილიკი','sarbenibiliki','premium',NULL,NULL,NULL,NULL,NULL,NULL,'შეკვეთა',1,1,NULL,NULL,NULL,0,'2026-07-12 11:04:07','2026-07-12 11:04:07');
/*!40000 ALTER TABLE `landing_pages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=33 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES
(1,'0001_01_01_000000_create_users_table',1),
(2,'0001_01_01_000001_create_cache_table',1),
(3,'0001_01_01_000002_create_jobs_table',1),
(4,'2026_06_23_120853_create_news_table',1),
(5,'2026_06_23_120853_create_products_table',1),
(6,'2026_06_23_120853_create_reviews_table',1),
(7,'2026_06_23_120853_create_stories_table',1),
(8,'2026_06_24_075506_add_category_key_to_products_table',2),
(9,'2026_06_24_105047_add_old_price_to_products_table',3),
(10,'2026_06_24_113850_add_landing_fields_to_products_table',4),
(11,'2026_06_24_113857_add_landing_fields_to_products_table',5),
(12,'2026_06_24_114341_create_landing_pages_table',6),
(13,'2026_06_24_120612_create_orders_table',7),
(14,'2026_06_24_122256_add_delivery_address_to_orders_table',8),
(15,'2026_06_25_081102_create_homepage_slides_table',9),
(16,'2026_06_25_081713_add_products_to_homepage_slides_table',10),
(17,'2026_06_25_083846_add_popular_categories_to_homepage_slides_table',11),
(18,'2026_06_25_084628_create_popular_categories_table',12),
(19,'2026_06_25_090903_create_featured_products_table',13),
(20,'2026_06_25_095436_create_other_categories_table',14),
(21,'2026_06_25_102945_create_mobile_hero_slides_table',15),
(22,'2026_06_25_103513_add_mobile_image_to_homepage_slides_table',16),
(23,'2026_06_25_115117_add_mobile_product_id_to_other_categories_table',17),
(24,'2026_06_25_115357_add_mobile_product_id_to_other_categories_table',18),
(25,'2026_07_05_000019_add_translations_to_news_table',19),
(26,'2026_07_05_002345_add_translations_to_products_table',20),
(27,'2026_07_06_190000_add_payment_fields_to_orders_table',21),
(28,'2026_07_06_200000_add_bog_order_id_to_orders_table',22),
(29,'2026_07_06_210000_add_credo_order_code_to_orders_table',23),
(30,'2026_07_07_120000_add_tbc_session_id_to_orders_table',24),
(31,'2026_07_12_100000_add_lead_form_fields_to_landing_pages_table',25),
(32,'2026_07_12_100001_create_landing_leads_table',25);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mobile_hero_slides`
--

DROP TABLE IF EXISTS `mobile_hero_slides`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `mobile_hero_slides` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `badge` varchar(255) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `button_text` varchar(255) DEFAULT NULL,
  `button_link` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mobile_hero_slides`
--

LOCK TABLES `mobile_hero_slides` WRITE;
/*!40000 ALTER TABLE `mobile_hero_slides` DISABLE KEYS */;
/*!40000 ALTER TABLE `mobile_hero_slides` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `news`
--

DROP TABLE IF EXISTS `news`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `news` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `title_en` varchar(255) DEFAULT NULL,
  `title_ru` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `excerpt` text DEFAULT NULL,
  `excerpt_en` text DEFAULT NULL,
  `excerpt_ru` text DEFAULT NULL,
  `content` longtext DEFAULT NULL,
  `content_en` longtext DEFAULT NULL,
  `content_ru` longtext DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `published_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `news_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `news`
--

LOCK TABLES `news` WRITE;
/*!40000 ALTER TABLE `news` DISABLE KEYS */;
INSERT INTO `news` VALUES
(1,'პირველი სატესტო ნიუსი','First Test News','Первая тестовая новость','md/news','news/MduZ5emJWT3GuQAuoSxlHNIPxTwA6GodujMILcfz.png','ახალი ამბავი სარბენბილიკებზე','News about treadmills','Новость о беговых дорожках','ახალი ამბავი სარბენბილიკებზეახალი ამბავი სარბენბილიკებზეახალი ამბავი სარბენბილიკებზეახალი ამბავი სარბენბილიკებზეახალი ამბავი სარბენბილიკებზეახალი ამბავი სარბენბილიკებზეახალი ამბავი სარბენბილიკებზეახალი ამბავი სარბენბილიკებზეახალი ამბავი სარბენბილიკებზეახალი ამბავი სარბენბილიკებზეახალი ამბავი სარბენბილიკებზეახალი ამბავი სარბენბილიკებზეახალი ამბავი სარბენბილიკებზეახალი ამბავი სარბენბილიკებზეახალი ამბავი სარბენბილიკებზეახალი ამბავი სარბენბილიკებზეახალი ამბავი სარბენბილიკებზეახალი ამბავი სარბენბილიკებზეახალი ამბავი სარბენბილიკებზეახალი ამბავი სარბენბილიკებზეახალი ამბავი სარბენბილიკებზეახალი ამბავი სარბენბილიკებზეახალი ამბავი სარბენბილიკებზე','News about treadmillsNews about treadmillsNews about treadmillsNews about treadmillsNews about treadmillsNews about treadmillsNews about treadmillsNews about treadmillsNews about treadmillsNews about treadmillsNews about treadmillsNews about treadmillsNews about treadmillsNews about treadmillsNews about treadmillsNews about treadmillsNews about treadmillsNews about treadmillsNews about treadmillsNews about treadmillsNews about treadmillsNews about treadmillsNews about treadmills','Новость о беговых дорожкахНовость о беговых дорожкахНовость о беговых дорожкахНовость о беговых дорожкахНовость о беговых дорожкахНовость о беговых дорожкахНовость о беговых дорожкахНовость о беговых дорожкахНовость о беговых дорожкахНовость о беговых дорожкахНовость о беговых дорожкахНовость о беговых дорожкахНовость о беговых дорожкахНовость о беговых дорожкахНовость о беговых дорожкахНовость о беговых дорожкахНовость о беговых дорожкахНовость о беговых дорожкахНовость о беговых дорожкахНовость о беговых дорожкахНовость о беговых дорожкахНовость о беговых дорожкахНовость о беговых дорожках',0,1,'2026-06-24 22:22:00','2026-06-24 09:28:29','2026-07-05 00:09:42'),
(2,'ნიუსი','News','Новость','admin/news','news/tvUhn8ljvdwYRyIVFvYLmoNUQhry6MMkl8RWYhyj.png','axali bilikebi','New treadmills','Новые беговые дорожки','axali bilikebiaxali bilikebiaxali bilikebiaxali bilikebiaxali bilikebiaxali bilikebiaxali bilikebiaxali bilikebiaxali bilikebiaxali bilikebiaxali bilikebi','New treadmillsNew treadmillsNew treadmillsNew treadmillsNew treadmillsNew treadmillsNew treadmillsNew treadmillsNew treadmillsNew treadmillsNew treadmills','Новые беговые дорожкиНовые беговые дорожкиНовые беговые дорожкиНовые беговые дорожкиНовые беговые дорожкиНовые беговые дорожкиНовые беговые дорожкиНовые беговые дорожкиНовые беговые дорожкиНовые беговые дорожкиНовые беговые дорожки',0,1,'2026-06-24 09:33:20','2026-06-24 09:33:20','2026-07-05 00:09:42'),
(3,'როგორ ავირჩიოთ სარბენი ბილიკი სახლისთვის','How to Choose a Treadmill for Your Home','Как выбрать беговую дорожку для дома','rogor-avirchiot-sarbeni-biliki-sakhlistvis','news/bTatNpTVJRfUI0SEJIoZp4LMvSpin5xP0QKTKS67.png','თუ სახლისთვის სარბენი ბილიკის შეძენას გეგმავთ, გაიგეთ რომელ მახასიათებლებს უნდა მიაქციოთ ყურადღება და როგორ აირჩიოთ თქვენი საჭიროებისთვის საუკეთესო მოდელი.','If you\'re planning to buy a treadmill for your home, learn which features to pay attention to and how to choose the best model for your needs.','Если вы планируете купить беговую дорожку для дома, узнайте, на какие характеристики стоит обратить внимание и как выбрать лучшую модель для ваших потребностей.','სარბენი ბილიკი ერთ-ერთი ყველაზე პოპულარული სავარჯიშო მოწყობილობაა, რომელიც საშუალებას გაძლევთ ნებისმიერ სეზონზე ივარჯიშოთ სახლიდან გაუსვლელად.\r\n\r\nშერჩევისას ყურადღება მიაქციეთ ძრავის სიმძლავრეს, მაქსიმალურ დატვირთვას, სარბენი ზედაპირის ზომას და დახრის ფუნქციას. თუ ყოველდღიურად აპირებთ გამოყენებას, რეკომენდებულია ძლიერი ძრავის მქონე მოდელის არჩევა.\r\n\r\nასევე მნიშვნელოვანია ამორტიზაციის სისტემა, რომელიც ამცირებს დატვირთვას მუხლებსა და სახსრებზე.\r\n\r\nთანამედროვე მოდელების უმეტესობას აქვს Bluetooth, სხვადასხვა სავარჯიშო პროგრამები, პულსის სენსორები და LED ეკრანი, რაც ვარჯიშს უფრო კომფორტულსა და ეფექტურს ხდის.\r\n\r\nსწორად შერჩეული სარბენი ბილიკი მრავალი წლის განმავლობაში იქნება თქვენი ყოველდღიური ფიტნეს პარტნიორი.','A treadmill is one of the most popular exercise machines, letting you work out at home in any season without having to go outside.\n\nWhen choosing one, pay attention to motor power, maximum load capacity, the size of the running surface, and the incline function. If you plan to use it daily, it\'s recommended to choose a model with a powerful motor.\n\nThe cushioning system is also important, as it reduces impact on the knees and joints.\n\nMost modern models come with Bluetooth, various workout programs, heart rate sensors, and an LED display, making your workout more comfortable and effective.\n\nA well-chosen treadmill will be your everyday fitness partner for many years to come.','Беговая дорожка — один из самых популярных тренажеров, позволяющий заниматься дома в любое время года, не выходя на улицу.\n\nПри выборе обратите внимание на мощность двигателя, максимальную нагрузку, размер беговой поверхности и функцию наклона. Если вы планируете ежедневное использование, рекомендуется выбрать модель с мощным двигателем.\n\nТакже важна система амортизации, которая снижает нагрузку на колени и суставы.\n\nБольшинство современных моделей оснащены Bluetooth, различными программами тренировок, датчиками пульса и LED-экраном, что делает тренировку более комфортной и эффективной.\n\nПравильно подобранная беговая дорожка будет вашим ежедневным фитнес-партнером на протяжении многих лет.',0,1,'2026-06-25 12:04:00','2026-06-25 12:04:56','2026-07-05 00:09:42'),
(4,'ყოველდღიური სიარულის 5 მთავარი სარგებელი','5 Main Benefits of Daily Walking','5 главных преимуществ ежедневной ходьбы','yoveldghiuri-siarulis-5-mtavari-sargebeli','news/Jw4MZHdc9e3B1ymgFoDxUREzXr0pPEHdHhf7GewC.png','მხოლოდ 30 წუთიანი ყოველდღიური სიარული აუმჯობესებს ჯანმრთელობას, ამაღლებს ენერგიას და ხელს უწყობს წონის კონტროლს.','Just 30 minutes of daily walking improves your health, boosts energy, and helps with weight control.','Всего 30 минут ежедневной ходьбы улучшают здоровье, повышают энергию и помогают контролировать вес.','სიარული ყველაზე მარტივი და უსაფრთხო ფიზიკური აქტივობაა, რომლის დაწყება ნებისმიერ ასაკშია შესაძლებელი.\r\n\r\nდღეში 30 წუთიანი სწრაფი სიარული ხელს უწყობს გულ-სისხლძარღვთა სისტემის გაძლიერებას, აუმჯობესებს სისხლის მიმოქცევას და ზრდის გამძლეობას.\r\n\r\nრეგულარული მოძრაობა ასევე ამცირებს სტრესს, აუმჯობესებს ძილის ხარისხს და ხელს უწყობს კალორიების დაწვას.\r\n\r\nთუ გარეთ გასვლის შესაძლებლობა არ გაქვთ, იგივე შედეგის მიღწევა შესაძლებელია სახლის პირობებში სარბენი ბილიკის გამოყენებით.\r\n\r\nმთავარია რეგულარულობა — მცირე ნაბიჯებიც კი დროთა განმავლობაში დიდ შედეგს იძლევა.','Walking is the simplest and safest physical activity, one that anyone can start at any age.\n\nA brisk 30-minute walk each day helps strengthen the cardiovascular system, improves blood circulation, and increases endurance.\n\nRegular movement also reduces stress, improves sleep quality, and helps burn calories.\n\nIf you don\'t have the chance to go outside, you can achieve the same results at home using a treadmill.\n\nConsistency is key — even small steps add up to big results over time.','Ходьба — самый простой и безопасный вид физической активности, начать которую можно в любом возрасте.\n\n30 минут быстрой ходьбы в день укрепляют сердечно-сосудистую систему, улучшают кровообращение и повышают выносливость.\n\nРегулярное движение также снижает стресс, улучшает качество сна и способствует сжиганию калорий.\n\nЕсли у вас нет возможности выйти на улицу, того же результата можно достичь дома с помощью беговой дорожки.\n\nГлавное — регулярность: даже небольшие шаги со временем приводят к большим результатам.',0,1,'2026-06-25 12:16:56','2026-06-25 12:16:56','2026-07-05 00:09:42'),
(5,'სახლის ფიტნესი — როგორ არ დაკარგოთ მოტივაცია','Home Fitness — How to Not Lose Motivation','Домашний фитнес — как не потерять мотивацию','sakhlis-fitnesi-rogor-ar-dakargot-motivatsia','news/bmpusWs92PumQj3MxMh4iAt9JEzTNAbAmfEDR8AD.png','მოტივაციის შენარჩუნება რეგულარული ვარჯიშის მთავარი საიდუმლოა. რამდენიმე მარტივი რჩევა დაგეხმარებათ მიზნის მიღწევაში.','Staying motivated is the main secret to consistent exercise. A few simple tips will help you reach your goal.','Сохранение мотивации — главный секрет регулярных тренировок. Несколько простых советов помогут вам достичь цели.','ბევრი ადამიანი ვარჯიშს დიდი მოტივაციით იწყებს, თუმცა რამდენიმე კვირაში ინტერესს კარგავს.\r\n\r\nსპეციალისტები გვირჩევენ, რომ თავიდანვე დაისახოთ რეალისტური მიზნები და პროგრესი ეტაპობრივად აკონტროლოთ.\r\n\r\nკარგი შედეგისთვის სასურველია კვირაში მინიმუმ ოთხჯერ 30-45 წუთიანი ვარჯიში.\r\n\r\nთანამედროვე ფიტნეს მოწყობილობები საშუალებას გაძლევთ აკონტროლოთ გავლილი მანძილი, დახარჯული კალორიები, პულსი და სხვა მნიშვნელოვანი მონაცემები, რაც დამატებით მოტივაციას ქმნის.\r\n\r\nყველაზე მნიშვნელოვანი კი არის რეგულარულობა — მცირე, მაგრამ მუდმივი პროგრესი ყოველთვის უკეთეს შედეგს იძლევა, ვიდრე იშვიათი და ინტენსიური დატვირთვა.','Many people start exercising with great motivation, but lose interest within a few weeks.\n\nExperts recommend setting realistic goals from the start and tracking your progress step by step.\n\nFor good results, it\'s best to exercise at least four times a week for 30-45 minutes.\n\nModern fitness equipment lets you track distance covered, calories burned, heart rate, and other important data, which creates additional motivation.\n\nMost importantly, consistency matters most — small but steady progress always gives better results than rare, intense workouts.','Многие люди начинают тренироваться с большим энтузиазмом, но через несколько недель теряют интерес.\n\nСпециалисты рекомендуют с самого начала ставить реалистичные цели и постепенно отслеживать прогресс.\n\nДля хорошего результата рекомендуется тренироваться минимум четыре раза в неделю по 30-45 минут.\n\nСовременное фитнес-оборудование позволяет отслеживать пройденное расстояние, сожженные калории, пульс и другие важные показатели, что создает дополнительную мотивацию.\n\nСамое главное — регулярность: небольшой, но постоянный прогресс всегда дает лучший результат, чем редкие интенсивные нагрузки.',0,1,'2026-06-25 12:18:20','2026-06-25 12:18:20','2026-07-05 00:09:42');
/*!40000 ALTER TABLE `news` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `orders` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint(20) unsigned DEFAULT NULL,
  `landing_page_id` bigint(20) unsigned DEFAULT NULL,
  `source` varchar(255) NOT NULL DEFAULT 'website',
  `type` varchar(255) NOT NULL DEFAULT 'order',
  `status` varchar(255) NOT NULL DEFAULT 'new',
  `product_title` varchar(255) DEFAULT NULL,
  `customer_name` varchar(255) DEFAULT NULL,
  `customer_phone` varchar(255) NOT NULL,
  `customer_city` varchar(255) DEFAULT NULL,
  `delivery_address` text DEFAULT NULL,
  `payment_method` varchar(255) DEFAULT NULL,
  `bank` varchar(255) DEFAULT NULL,
  `months` int(11) DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `currency` varchar(3) DEFAULT NULL,
  `flitt_order_id` varchar(255) DEFAULT NULL,
  `flitt_payment_id` varchar(255) DEFAULT NULL,
  `bog_order_id` varchar(255) DEFAULT NULL,
  `credo_order_code` varchar(255) DEFAULT NULL,
  `tbc_session_id` varchar(255) DEFAULT NULL,
  `payment_status` varchar(255) DEFAULT NULL,
  `paid_at` timestamp NULL DEFAULT NULL,
  `comment` text DEFAULT NULL,
  `admin_note` text DEFAULT NULL,
  `sms_status` varchar(255) DEFAULT NULL,
  `called_at` timestamp NULL DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `rejected_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `orders_flitt_order_id_unique` (`flitt_order_id`),
  UNIQUE KEY `orders_bog_order_id_unique` (`bog_order_id`),
  UNIQUE KEY `orders_credo_order_code_unique` (`credo_order_code`),
  UNIQUE KEY `orders_tbc_session_id_unique` (`tbc_session_id`),
  KEY `orders_product_id_foreign` (`product_id`),
  KEY `orders_landing_page_id_foreign` (`landing_page_id`),
  KEY `orders_status_type_index` (`status`,`type`),
  KEY `orders_customer_phone_index` (`customer_phone`),
  KEY `orders_created_at_index` (`created_at`),
  CONSTRAINT `orders_landing_page_id_foreign` FOREIGN KEY (`landing_page_id`) REFERENCES `landing_pages` (`id`) ON DELETE SET NULL,
  CONSTRAINT `orders_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=73 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
INSERT INTO `orders` VALUES
(1,2,NULL,'website','order','new','MDSHOP X6 Pro','სახელი','55523232','ბათუმი',NULL,NULL,'TBC',18,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'ასდასდ',NULL,NULL,NULL,NULL,NULL,'2026-06-24 12:20:20','2026-06-24 12:20:20'),
(2,2,NULL,'website','installment','new','MDSHOP X6 Pro','სახელი','55232','გასდა',NULL,NULL,'TBC',18,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-06-24 12:20:42','2026-06-24 12:20:42'),
(3,2,NULL,'website','order','new','MDSHOP X6 Pro','ირაკლი სატესტო','555929393',NULL,NULL,NULL,'TBC',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'დამიკავშირდით სწრაფად',NULL,NULL,NULL,NULL,NULL,'2026-06-25 08:06:59','2026-06-25 08:06:59'),
(4,14,NULL,'website','installment','new','მასაჟორი სავარძელი T100','ირაკლი','505050444',NULL,NULL,NULL,'TBC',24,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'განვადებით მინდა',NULL,NULL,NULL,NULL,NULL,'2026-06-25 12:29:00','2026-06-25 12:29:00'),
(5,18,NULL,'website','installment','new','სარბენი ბილიკი პადი','ირაკლი','555923939',NULL,NULL,NULL,NULL,18,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'საჯასჯდ',NULL,NULL,NULL,NULL,NULL,'2026-06-25 17:03:29','2026-06-25 17:03:29'),
(6,18,NULL,'website','installment','new','სარბენი ბილიკი პადი','სადასდ','555232323',NULL,NULL,NULL,'TBC',36,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'213123',NULL,NULL,NULL,NULL,NULL,'2026-06-25 17:03:44','2026-06-25 17:03:44'),
(7,18,NULL,'website','order','new','სარბენი ბილიკი პადი','saba demurishvili','551124513',NULL,NULL,NULL,'TBC',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'droulad damireke',NULL,NULL,NULL,NULL,NULL,'2026-06-25 17:08:03','2026-06-25 17:08:03'),
(8,1,NULL,'website','order','new','სატესტო პროდუქტი','Test Buyer','555000111',NULL,NULL,'flitt',NULL,NULL,100.00,'GEL','mdhome-8-a3e3d6fb','997319633',NULL,NULL,NULL,'pending',NULL,'automated key-test, no real payment',NULL,NULL,NULL,NULL,NULL,'2026-07-06 18:58:28','2026-07-06 18:58:28'),
(10,2,NULL,'website','installment','new','MDSHOP X6 Pro','ლუკა','555555555',NULL,'FSDSDSDSD',NULL,'TBC',12,2999.00,'GEL',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-07-06 19:07:14','2026-07-06 19:07:14'),
(11,2,NULL,'website','installment','new','MDSHOP X6 Pro','ლუკა','555555555',NULL,'DJASJF',NULL,'TBC',18,2999.00,'GEL',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-07-06 19:07:33','2026-07-06 19:07:33'),
(12,2,NULL,'website','order','new','MDSHOP X6 Pro','ლუკა','555555555',NULL,'FSDSDSDSD','flitt','TBC',NULL,2999.00,'GEL','mdhome-12-c790502e','997321593',NULL,NULL,NULL,'expired',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-07-06 19:08:57','2026-07-07 05:08:58'),
(13,1,NULL,'website','order','new','სატესტო პროდუქტი','Test Buyer BOG','555000222',NULL,NULL,'bog','BOG',NULL,0.01,'GEL',NULL,NULL,'a04ca27e-742a-4cea-b6e4-9440e72aebfb',NULL,NULL,'rejected',NULL,'automated BOG key-test, no real payment',NULL,NULL,NULL,NULL,NULL,'2026-07-06 19:19:46','2026-07-06 19:36:00'),
(14,1,NULL,'website','order','new','სატესტო პროდუქტი','პაპუნა','598757596',NULL,'ფქწქფწქწფ','bog','BOG',NULL,0.01,'GEL',NULL,NULL,'700181c1-3257-48ff-8a21-e390dca8ecc6',NULL,NULL,'rejected',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-07-06 19:24:56','2026-07-06 19:40:00'),
(15,1,NULL,'website','installment','new','სატესტო პროდუქტი','Test Buyer Credo','555000333',NULL,NULL,'credo','Credo',12,0.01,'GEL',NULL,NULL,NULL,'mdhome-15-573f381d',NULL,'pending',NULL,'automated Credo key-test, no real application intended',NULL,NULL,NULL,NULL,NULL,'2026-07-06 19:39:15','2026-07-06 19:39:15'),
(16,1,NULL,'website','order','new','სატესტო პროდუქტი','papuna','tseretl',NULL,NULL,'flitt','Credo',NULL,0.01,'GEL','mdhome-16-79207ec2','997327867',NULL,NULL,NULL,'expired',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-07-06 19:43:43','2026-07-07 05:43:45'),
(17,1,NULL,'website','order','new','სატესტო პროდუქტი','papuna','tseretl',NULL,NULL,'flitt','Credo',NULL,0.01,'GEL','mdhome-17-d853f8f4','997327892',NULL,NULL,NULL,'expired',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-07-06 19:43:52','2026-07-07 05:43:53'),
(18,1,NULL,'website','installment','new','სატესტო პროდუქტი','wqfqw','qfwqfw',NULL,'qfwqfw','credo','Credo',NULL,0.01,'GEL',NULL,NULL,NULL,'mdhome-18-80e9bc96',NULL,'pending',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-07-06 19:44:11','2026-07-06 19:44:12'),
(19,1,NULL,'website','order','new','სატესტო პროდუქტი','qfwqfw','fwqqfw',NULL,'qfwqfw','flitt','Credo',NULL,0.01,'GEL','mdhome-19-4828191c','997328009',NULL,NULL,NULL,'expired',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-07-06 19:44:27','2026-07-07 05:44:29'),
(20,1,NULL,'website','order','new','სატესტო პროდუქტი','qfwqfw','fwqqfw',NULL,'qfwqfw','flitt','TBC',NULL,0.01,'GEL','mdhome-20-872661fe','997328024',NULL,NULL,NULL,'expired',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-07-06 19:44:32','2026-07-07 05:44:35'),
(21,1,NULL,'website','order','new','სატესტო პროდუქტი','Hardening Test','555000444',NULL,NULL,'flitt','BOG',NULL,0.01,'GEL','mdhome-21-5bb74311','997328678',NULL,NULL,NULL,'expired',NULL,'hardening check',NULL,NULL,NULL,NULL,NULL,'2026-07-06 19:48:20','2026-07-07 05:48:23'),
(22,1,NULL,'website','installment','new','სატესტო პროდუქტი','ფქწქფწ','ქწფქფწ',NULL,'ქფწწფქ','credo','Credo',12,0.01,'GEL',NULL,NULL,NULL,'mdhome-22-0b241e25',NULL,'pending',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-07-06 19:49:17','2026-07-06 19:49:17'),
(23,19,NULL,'website','installment','new','სარბენი ბილიკი (130კგ-მდე)A2','ქქფ','ქფწფწქ',NULL,'ქფწფქწ',NULL,'BOG',18,1900.00,'GEL',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-07-06 19:51:41','2026-07-06 19:51:41'),
(24,19,NULL,'website','installment','new','სარბენი ბილიკი (130კგ-მდე)A2','წქფფქწ','ქწფქფწ',NULL,'წფქქწფ','credo','Credo',18,1900.00,'GEL',NULL,NULL,NULL,'mdhome-24-7e07b99a',NULL,'pending',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-07-06 19:51:49','2026-07-06 19:51:49'),
(25,19,NULL,'website','order','new','სარბენი ბილიკი (130კგ-მდე)A2','asdasd','asdas',NULL,'sad','flitt','BOG',NULL,1900.00,'GEL','mdhome-25-5c338279','997331936',NULL,NULL,NULL,'expired',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-07-06 20:06:29','2026-07-07 06:06:31'),
(26,19,NULL,'website','installment','new','სარბენი ბილიკი (130კგ-მდე)A2','fghjk','555543344',NULL,'თბილისი წერეთლის 111',NULL,'BOG',NULL,1900.00,'GEL',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-07-06 20:25:38','2026-07-06 20:25:38'),
(27,19,NULL,'website','installment','new','სარბენი ბილიკი (130კგ-მდე)A2','tjgjugjghbjgh','444444444',NULL,NULL,'credo','Credo',NULL,1900.00,'GEL',NULL,NULL,NULL,'mdhome-27-db50bf7e',NULL,'pending',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-07-06 20:25:48','2026-07-06 20:25:48'),
(28,19,NULL,'website','installment','new','სარბენი ბილიკი (130კგ-მდე)A2','tjgjugjghbjgh','444444444',NULL,NULL,NULL,'BOG',NULL,1900.00,'GEL',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-07-06 20:25:55','2026-07-06 20:25:55'),
(29,19,NULL,'website','installment','new','სარბენი ბილიკი (130კგ-მდე)A2','876t7688768','55555',NULL,'asdasdas',NULL,'BOG',NULL,1900.00,'GEL',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-07-06 20:26:05','2026-07-06 20:26:05'),
(30,19,NULL,'website','installment','new','სარბენი ბილიკი (130კგ-მდე)A2','asdasdasdas','555555',NULL,NULL,NULL,'BOG',12,1900.00,'GEL',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-07-06 20:26:13','2026-07-06 20:26:13'),
(31,19,NULL,'website','order','approved','სარბენი ბილიკი (130კგ-მდე)A2','ujhkhkhkjh','5564554545',NULL,NULL,'flitt','TBC',NULL,1900.00,'GEL','mdhome-31-551f5107','997335460',NULL,NULL,NULL,'approved','2026-07-06 20:27:01',NULL,NULL,NULL,NULL,NULL,NULL,'2026-07-06 20:26:48','2026-07-06 20:27:01'),
(32,19,NULL,'website','order','new','სარბენი ბილიკი (130კგ-მდე)A2','ujhkhkhkjh','5564554545',NULL,NULL,'flitt','TBC',NULL,1900.00,'GEL','mdhome-32-e083f8b9','997335515',NULL,NULL,NULL,'expired',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-07-06 20:27:11','2026-07-07 06:27:12'),
(33,19,NULL,'website','installment','new','სარბენი ბილიკი (130კგ-მდე)A2','fwq','qfw',NULL,'qwffqw',NULL,'BOG',NULL,1900.00,'GEL',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-07-06 20:27:17','2026-07-06 20:27:17'),
(34,20,NULL,'website','order','new','სარბენი ბილიკი (100კგ-მდე)S1','J','599893507',NULL,'Hbbh','flitt','TBC',NULL,1400.00,'GEL','mdhome-34-eb2777ba','997335542',NULL,NULL,NULL,'expired',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-07-06 20:27:21','2026-07-07 06:27:22'),
(35,19,NULL,'website','installment','new','სარბენი ბილიკი (130კგ-მდე)A2','fqwqfw','qw',NULL,'qwfqfw',NULL,'BOG',18,1900.00,'GEL',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-07-06 20:27:24','2026-07-06 20:27:24'),
(36,18,NULL,'website','order','new','სარბენი ბილიკი პადი','jhbjhhgjhhkjhkj','55523232',NULL,NULL,'flitt','TBC',NULL,999.00,'GEL','mdhome-36-5133b404','997335781',NULL,NULL,NULL,'expired',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-07-06 20:28:57','2026-07-07 06:29:00'),
(37,20,NULL,'website','installment','new','სარბენი ბილიკი (100კგ-მდე)S1','J','599893507',NULL,'B',NULL,'BOG',12,1400.00,'GEL',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-07-06 20:29:11','2026-07-06 20:29:11'),
(38,18,NULL,'website','installment','new','სარბენი ბილიკი პადი','jhbjhhgjhhkjhkj','55523232',NULL,NULL,'credo','Credo',NULL,999.00,'GEL',NULL,NULL,NULL,'mdhome-38-18b0f4a2',NULL,'pending',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-07-06 20:29:16','2026-07-06 20:29:17'),
(39,18,NULL,'website','installment','new','სარბენი ბილიკი პადი','jhbjhhgjhhkjhkj','55523232',NULL,NULL,NULL,'BOG',NULL,999.00,'GEL',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-07-06 20:29:38','2026-07-06 20:29:38'),
(40,20,NULL,'website','installment','new','სარბენი ბილიკი (100კგ-მდე)S1','J','599893507',NULL,'Ndjdhdjd',NULL,'BOG',12,1400.00,'GEL',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-07-06 20:30:01','2026-07-06 20:30:01'),
(41,20,NULL,'website','installment','new','სარბენი ბილიკი (100კგ-მდე)S1','J','599893507',NULL,'Ndjdhdjd','credo','Credo',12,1400.00,'GEL',NULL,NULL,NULL,'mdhome-41-da3449ea',NULL,'pending',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-07-06 20:30:05','2026-07-06 20:30:05'),
(42,19,NULL,'website','installment','new','სარბენი ბილიკი (130კგ-მდე)A2','gukghuihiu','5555565656',NULL,NULL,NULL,'BOG',NULL,1900.00,'GEL',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-07-06 20:45:43','2026-07-06 20:45:43'),
(43,19,NULL,'website','installment','new','სარბენი ბილიკი (130კგ-მდე)A2','ჯჰკგჯჰგჰჯგ','44455566786786ტ',NULL,NULL,NULL,'BOG',18,1900.00,'GEL',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-07-06 20:45:58','2026-07-06 20:45:58'),
(44,19,NULL,'website','installment','new','სარბენი ბილიკი (130კგ-მდე)A2','sadasdsa','521342',NULL,'asdas','credo','Credo',NULL,1900.00,'GEL',NULL,NULL,NULL,'mdhome-44-ef645f0d',NULL,'pending',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-07-07 07:23:11','2026-07-07 07:23:12'),
(45,19,NULL,'website','order','new','სარბენი ბილიკი (130კგ-მდე)A2','sadasdsa','521342',NULL,'asdas','flitt','TBC',NULL,1900.00,'GEL','mdhome-45-634e00e9','997395103',NULL,NULL,NULL,'expired',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-07-07 07:23:24','2026-07-07 17:23:25'),
(46,19,NULL,'website','order','new','სარბენი ბილიკი (130კგ-მდე)A2','asdasd','55555123213',NULL,'3434','flitt','TBC',NULL,1900.00,'GEL','mdhome-46-bccb0763','997398857',NULL,NULL,NULL,'expired',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-07-07 07:40:59','2026-07-07 17:41:02'),
(47,1,NULL,'website','installment','new','სატესტო პროდუქტი','Test Buyer BOG Installment','555000555',NULL,NULL,'bog','BOG',12,500.00,'GEL',NULL,NULL,'e217b08b-4f63-474f-84a3-e2ce99fb1f5c',NULL,NULL,'rejected',NULL,'automated BOG installment test',NULL,NULL,NULL,NULL,NULL,'2026-07-07 09:46:52','2026-07-07 10:02:00'),
(48,18,NULL,'website','order','new','სარბენი ბილიკი პადი','ასდასდას','55123123',NULL,NULL,'flitt','TBC',NULL,999.00,'GEL','mdhome-48-157f0d73','997428615',NULL,NULL,NULL,'expired',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-07-07 09:54:32','2026-07-07 19:54:35'),
(49,18,NULL,'website','installment','new','სარბენი ბილიკი პადი','QWFQFW','QWFQFW',NULL,'WFQQFW','bog','BOG',12,999.00,'GEL',NULL,NULL,'45c70d7f-afb4-4c90-864f-3c5058acf4ee',NULL,NULL,'rejected',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-07-07 09:55:24','2026-07-07 10:12:00'),
(50,1,NULL,'website','installment','new','სატესტო პროდუქტი','Test Buyer TBC Installment','555000666',NULL,NULL,NULL,'TBC',12,0.01,'GEL',NULL,NULL,NULL,NULL,NULL,'error',NULL,'automated TBC installment test (expect No available payment systems)',NULL,NULL,NULL,NULL,NULL,'2026-07-07 10:29:59','2026-07-07 10:29:59'),
(51,1,NULL,'website','installment','new','სატესტო პროდუქტი','Test Buyer TBC Real','555000777',NULL,NULL,'tbc_installment','TBC',12,500.00,'GEL',NULL,NULL,NULL,NULL,'7903be40-fa0b-45d0-a577-8cadf4d4119b','pending',NULL,'automated real TBC installment test',NULL,NULL,NULL,NULL,NULL,'2026-07-07 10:46:49','2026-07-07 10:46:49'),
(52,19,NULL,'website','installment','new','სარბენი ბილიკი (130კგ-მდე)A2','fqwqfw','qwfqfw',NULL,'wfqfqw','tbc_installment','TBC',18,1900.00,'GEL',NULL,NULL,NULL,NULL,'d4fd390e-c70e-455a-9297-26d8bd5fd848','pending',NULL,'qfw',NULL,NULL,NULL,NULL,NULL,'2026-07-07 10:49:28','2026-07-07 10:49:28'),
(53,19,NULL,'website','installment','new','სარბენი ბილიკი (130კგ-მდე)A2','asdasdas','51324124',NULL,'wwqqweqw','tbc_installment','TBC',NULL,1900.00,'GEL',NULL,NULL,NULL,NULL,'881c76ee-25ee-4d49-bc73-146fc210859f','pending',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-07-07 10:49:56','2026-07-07 10:49:56'),
(54,19,NULL,'website','installment','new','სარბენი ბილიკი (130კგ-მდე)A2','asdasdas','51324124',NULL,'wwqqweqw','bog','BOG',NULL,1900.00,'GEL',NULL,NULL,'db2833c8-59f9-4198-a190-edbc391b2983',NULL,NULL,'rejected',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-07-07 10:50:06','2026-07-07 11:06:00'),
(55,19,NULL,'website','installment','new','სარბენი ბილიკი (130კგ-მდე)A2','asdasdas','51324124',NULL,'wwqqweqw','bog','BOG',NULL,1900.00,'GEL',NULL,NULL,'1e53388b-9a23-43fb-9aef-ebca9403c696',NULL,NULL,'rejected',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-07-07 10:50:13','2026-07-07 11:06:00'),
(56,19,NULL,'website','installment','new','სარბენი ბილიკი (130კგ-მდე)A2','asdas','532423',NULL,NULL,'tbc_installment','TBC',NULL,1900.00,'GEL',NULL,NULL,NULL,NULL,'6710f3cc-d9ff-4713-ac0e-e86e36b870a4','pending',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-07-07 12:37:17','2026-07-07 12:37:17'),
(57,19,NULL,'website','installment','new','სარბენი ბილიკი (130კგ-მდე)A2','asdas','532423',NULL,NULL,'bog','BOG',NULL,1900.00,'GEL',NULL,NULL,'13ec195a-558d-4ff9-b427-21f0a57fe41a',NULL,NULL,'rejected',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-07-07 12:37:22','2026-07-07 12:54:00'),
(58,19,NULL,'website','installment','new','სარბენი ბილიკი (130კგ-მდე)A2','asdas','532423',NULL,NULL,'credo','Credo',NULL,1900.00,'GEL',NULL,NULL,NULL,'mdhome-58-0be5c9e3',NULL,'pending',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-07-07 12:37:29','2026-07-07 12:37:30'),
(59,19,NULL,'website','order','new','სარბენი ბილიკი (130კგ-მდე)A2','asdas','532423',NULL,NULL,'flitt','TBC',NULL,1900.00,'GEL','mdhome-59-92e6237b','997465304',NULL,NULL,NULL,'expired',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-07-07 12:37:37','2026-07-07 22:37:38'),
(60,19,NULL,'website','installment','new','სარბენი ბილიკი (130კგ-მდე)A2','Shjsjs','4664',NULL,NULL,'credo','Credo',NULL,1900.00,'GEL',NULL,NULL,NULL,'mdhome-60-34449f21',NULL,'pending',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-07-07 12:49:30','2026-07-07 12:49:31'),
(61,19,NULL,'website','installment','new','სარბენი ბილიკი (130კგ-მდე)A2','Shjsjs','4664',NULL,NULL,'bog','BOG',NULL,1900.00,'GEL',NULL,NULL,'6ff08deb-f736-42d6-8eae-677727e57339',NULL,NULL,'rejected',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-07-07 12:49:37','2026-07-07 13:06:00'),
(62,19,NULL,'website','installment','new','სარბენი ბილიკი (130კგ-მდე)A2','Shjsjs','4664',NULL,NULL,'tbc_installment','TBC',NULL,1900.00,'GEL',NULL,NULL,NULL,NULL,'3b18776b-a032-4325-987c-563e59c1635f','pending',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-07-07 12:49:52','2026-07-07 12:49:52'),
(63,19,NULL,'website','order','new','სარბენი ბილიკი (130კგ-მდე)A2','asdasd','5555',NULL,'1231asdsa','flitt','TBC',NULL,1900.00,'GEL','mdhome-63-cf662f2d','997867210',NULL,NULL,NULL,'expired',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-07-09 08:29:24','2026-07-09 18:29:26'),
(64,19,NULL,'website','installment','new','სარბენი ბილიკი (130კგ-მდე)A2','asdasd','5555',NULL,'1231asdsa','tbc_installment','TBC',NULL,1900.00,'GEL',NULL,NULL,NULL,NULL,'e299686c-78a3-4ef3-a863-21fba96bf103','pending',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-07-09 08:29:32','2026-07-09 08:29:32'),
(65,18,NULL,'website','order','new','სარბენი ბილიკი პადი','qe23','234234',NULL,'234234','flitt','TBC',NULL,999.00,'GEL','mdhome-65-70caff9d','997876939',NULL,NULL,NULL,'expired',NULL,'234',NULL,NULL,NULL,NULL,NULL,'2026-07-09 09:07:47','2026-07-09 19:07:49'),
(66,19,NULL,'website','order','new','სარბენი ბილიკი (130კგ-მდე)A2','sadasdas','5124512412',NULL,'asdasdasdas','flitt','TBC',NULL,1900.00,'GEL','mdhome-66-8f77273b','998001890',NULL,NULL,NULL,'expired',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-07-09 18:06:30','2026-07-10 04:06:32'),
(67,19,NULL,'website','order','new','სარბენი ბილიკი (130კგ-მდე)A2','irakli','551212312312',NULL,'asdasdasdas','flitt','TBC',NULL,1900.00,'GEL','mdhome-67-44e48a98','998002091',NULL,NULL,NULL,'expired',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-07-09 18:07:27','2026-07-10 04:07:28'),
(68,19,NULL,'website','installment','new','სარბენი ბილიკი (130კგ-მდე)A2','irakli','551212312312',NULL,'asdasdasdas','tbc_installment','TBC',NULL,1900.00,'GEL',NULL,NULL,NULL,NULL,'298f0aaf-2e93-468a-b5d6-c5a8df29b071','pending',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-07-09 18:08:03','2026-07-09 18:08:03'),
(69,19,NULL,'website','installment','new','სარბენი ბილიკი (130კგ-მდე)A2','irakli','551212312312',NULL,'asdasdasdas','bog','BOG',NULL,1900.00,'GEL',NULL,NULL,'a10d691a-87e1-4bf9-8614-9a90e0b3c274',NULL,NULL,'rejected',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-07-09 18:08:12','2026-07-09 18:24:00'),
(70,19,NULL,'website','installment','new','სარბენი ბილიკი (130კგ-მდე)A2','irakli','551212312312',NULL,'asdasdasdas','credo','Credo',NULL,1900.00,'GEL',NULL,NULL,NULL,'mdhome-70-534c3f9c',NULL,'pending',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-07-09 18:08:23','2026-07-09 18:08:23'),
(71,20,NULL,'website','order','new','სარბენი ბილიკი (100კგ-მდე)S1','nino','595084194',NULL,'grigol robakidze 51','flitt','TBC',NULL,1400.00,'GEL','mdhome-71-be8548d0','998261184',NULL,NULL,NULL,'expired',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-07-10 19:17:05','2026-07-11 05:17:07'),
(72,20,NULL,'website','installment','new','სარბენი ბილიკი (100კგ-მდე)S1','ნინო ვარშანიძე','595084194',NULL,'ბათუმი, გრიგოლ რობაქიძის 51','bog','BOG',36,1400.00,'GEL',NULL,NULL,'6cfd4fd9-6777-4dab-b64f-33fc5e40709d',NULL,NULL,'rejected',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-07-10 19:17:54','2026-07-10 19:34:00');
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `other_categories`
--

DROP TABLE IF EXISTS `other_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `other_categories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(255) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `product_id` bigint(20) unsigned DEFAULT NULL,
  `mobile_product_id` bigint(20) unsigned DEFAULT NULL,
  `sort_order` int(10) unsigned NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `other_categories_key_unique` (`key`),
  KEY `other_categories_product_id_foreign` (`product_id`),
  KEY `other_categories_mobile_product_id_foreign` (`mobile_product_id`),
  CONSTRAINT `other_categories_mobile_product_id_foreign` FOREIGN KEY (`mobile_product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL,
  CONSTRAINT `other_categories_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `other_categories`
--

LOCK TABLES `other_categories` WRITE;
/*!40000 ALTER TABLE `other_categories` DISABLE KEYS */;
INSERT INTO `other_categories` VALUES
(1,'massage','მასაჟორი სავარძელი',14,14,1,1,'2026-06-25 09:54:37','2026-06-25 11:52:05'),
(2,'tennis','ტენისის მაგიდა',15,NULL,2,1,'2026-06-25 09:54:37','2026-06-25 09:57:20'),
(3,'billiard','ბილიარდი',16,16,3,1,'2026-06-25 09:54:37','2026-06-25 11:59:35'),
(4,'basketball','კალათბურთის სათამაშო',17,NULL,4,1,'2026-06-25 09:54:37','2026-06-25 09:57:35');
/*!40000 ALTER TABLE `other_categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `popular_categories`
--

DROP TABLE IF EXISTS `popular_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `popular_categories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(255) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `product_id` bigint(20) unsigned DEFAULT NULL,
  `sort_order` int(10) unsigned NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `popular_categories_key_unique` (`key`),
  KEY `popular_categories_product_id_foreign` (`product_id`),
  CONSTRAINT `popular_categories_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `popular_categories`
--

LOCK TABLES `popular_categories` WRITE;
/*!40000 ALTER TABLE `popular_categories` DISABLE KEYS */;
INSERT INTO `popular_categories` VALUES
(1,'massage','Massage',14,1,1,'2026-06-25 08:46:29','2026-06-25 08:48:53'),
(2,'tennis','Tennis',15,2,1,'2026-06-25 08:46:29','2026-06-25 08:57:49'),
(3,'billiard','ბილიარდის მაგიდა',16,3,1,'2026-06-25 08:46:29','2026-06-25 09:04:45'),
(4,'basketball','კალათბურთის სათამაშო',17,4,1,'2026-06-25 08:46:29','2026-06-25 09:06:11');
/*!40000 ALTER TABLE `popular_categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `products` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `name_en` varchar(255) DEFAULT NULL,
  `name_ru` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `category_key` varchar(255) DEFAULT NULL,
  `price` varchar(255) DEFAULT NULL,
  `old_price` varchar(255) DEFAULT NULL,
  `monthly_price` varchar(255) DEFAULT NULL,
  `tbc_monthly` varchar(255) DEFAULT NULL,
  `bog_monthly` varchar(255) DEFAULT NULL,
  `credo_monthly` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `gallery` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`gallery`)),
  `short_description` text DEFAULT NULL,
  `description` longtext DEFAULT NULL,
  `specs` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`specs`)),
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `landing_enabled` tinyint(1) NOT NULL DEFAULT 0,
  `landing_template` varchar(255) DEFAULT NULL,
  `landing_title` varchar(255) DEFAULT NULL,
  `landing_subtitle` text DEFAULT NULL,
  `landing_hero_image` varchar(255) DEFAULT NULL,
  `landing_cta_text` varchar(255) DEFAULT NULL,
  `landing_badge_1` varchar(255) DEFAULT NULL,
  `landing_badge_2` varchar(255) DEFAULT NULL,
  `landing_badge_3` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `products_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES
(1,'სატესტო პროდუქტი',NULL,NULL,'test-product',NULL,'0.01₾',NULL,'10₾',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,1,1,1,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-06-24 07:56:06','2026-07-07 10:47:06'),
(2,'MDSHOP X6 Pro',NULL,NULL,'x6-pro',NULL,'2,999₾',NULL,'79₾',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,1,1,1,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-06-24 08:36:52','2026-06-24 08:36:52'),
(3,'სარბენი პადი 150 კგმდე',NULL,NULL,'x10-pro','treadmills','1,999.00 ₾',NULL,'79','75','67','49','products/Dyd6PPiDScJ3B4H8ErPhV4LuCqKQRv9idYzbxfh5.png','[\"products\\/gallery\\/LpRuv8rxANuZseUDozdEu0qeCv6dPSx3xVtmpxm1.png\",\"products\\/gallery\\/tlzpj0jq7mtUyAZeHIfFkuYg6GRD0wBmqChvfuVr.png\",\"products\\/gallery\\/7aj10JO3Nh752svE5451gSP0JzAcaQ1iBENhBgc9.png\"]','პრემიუმ სარბენი ბილიკი ახალი თაობის ფუნქციებით.','MDSHOP X10 Pro არის პრემიუმ სარბენი ბილიკი სახლისთვის, ძლიერი ძრავით, კომფორტული ზედაპირით და თანამედროვე დიზაინით.','{\"\\u10e1\\u10d8\\u10e9\\u10e5\\u10d0\\u10e0\\u10d4\":\"0\\u201318 \\u10d9\\u10db\\/\\u10e1\\u10d7\",\"\\u10d3\\u10d0\\u10ee\\u10e0\\u10d0\":\"15%\",\"\\u10d3\\u10d0\\u10e2\\u10d5\\u10d8\\u10e0\\u10d7\\u10d5\\u10d0\":\"150 \\u10d9\\u10d2\",\"\\u10d4\\u10d9\\u10e0\\u10d0\\u10dc\\u10d8\":\"LED Display\",\"Active\":\"\\u10e9\\u10d0\\u10e0\\u10d7\\u10e3\\u10da\\u10d8\",\"Featured\":\"\\u10e9\\u10d0\\u10e0\\u10d7\\u10e3\\u10da\\u10d8\"}',0,1,100,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-06-24 08:54:45','2026-06-24 09:00:52'),
(4,'MDSHOP Aura Relax Pro',NULL,NULL,'aura-relax-pro','massage','2499₾',NULL,'69₾',NULL,'72₾','67₾','https://images.unsplash.com/photo-1600334129128-685c5582fd35?auto=format&fit=crop&w=1200&q=90','[\"https:\\/\\/images.unsplash.com\\/photo-1600334129128-685c5582fd35?auto=format&fit=crop&w=1200&q=90\",\"https:\\/\\/images.unsplash.com\\/photo-1540555700478-4be289fbecef?auto=format&fit=crop&w=1200&q=90\"]','პრემიუმ მასაჟორი სახლისთვის — კომფორტული რეჟიმები, ღრმა განტვირთვა და თანამედროვე დიზაინი.','MDSHOP Aura Relax Pro შექმნილია ყოველდღიური განტვირთვისთვის. იდეალურია სახლში, ოფისში ან დასასვენებელ სივრცეში.','{\"\\u10e0\\u10d4\\u10df\\u10d8\\u10db\\u10d4\\u10d1\\u10d8\":\"3D Massage\",\"\\u10d2\\u10d0\\u10db\\u10dd\\u10e7\\u10d4\\u10dc\\u10d4\\u10d1\\u10d0\":\"\\u10e1\\u10d0\\u10ee\\u10da\\u10d8 \\/ \\u10dd\\u10e4\\u10d8\\u10e1\\u10d8\",\"\\u10d2\\u10d0\\u10dc\\u10d5\\u10d0\\u10d3\\u10d4\\u10d1\\u10d0\":\"24 \\u10d7\\u10d5\\u10d4\\u10db\\u10d3\\u10d4\"}',0,1,0,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-06-24 09:43:02','2026-06-24 09:43:02'),
(5,'MDSHOP Zero Gravity Spa',NULL,NULL,'zero-gravity-spa','massage','3199₾',NULL,'89₾',NULL,'92₾','86₾','products/8qdwtsjgBee4YcjVMwgJ9XfUyWX8HwZQnj7NkeO4.png','[\"https:\\/\\/images.unsplash.com\\/photo-1540555700478-4be289fbecef?auto=format&fit=crop&w=1200&q=90\",\"https:\\/\\/images.unsplash.com\\/photo-1600334129128-685c5582fd35?auto=format&fit=crop&w=1200&q=90\"]','Zero Gravity სტილის მასაჟორი სრული რელაქსისთვის, რბილი პოზიციებით და პრემიუმ ვიზუალით.','MDSHOP Zero Gravity Spa არის პრემიუმ მოდელი მათთვის, ვისაც სურს სახლში SPA გამოცდილება.','{\"\\u10de\\u10dd\\u10d6\\u10d8\\u10ea\\u10d8\\u10d0\":\"Zero Gravity\",\"\\u10d9\\u10dd\\u10db\\u10e4\\u10dd\\u10e0\\u10e2\\u10d8\":\"Premium Soft Touch\",\"\\u10d2\\u10d0\\u10dc\\u10d5\\u10d0\\u10d3\\u10d4\\u10d1\\u10d0\":\"24 \\u10d7\\u10d5\\u10d4\\u10db\\u10d3\\u10d4\"}',0,1,0,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-06-24 09:43:02','2026-06-25 09:50:30'),
(6,'MDSHOP Pro Tennis Table',NULL,NULL,'pro-tennis-table','tennis','1899₾',NULL,'59₾',NULL,'62₾','57₾','https://images.unsplash.com/photo-1611251135345-18c56206b863?auto=format&fit=crop&w=1200&q=90','[\"https:\\/\\/images.unsplash.com\\/photo-1611251135345-18c56206b863?auto=format&fit=crop&w=1200&q=90\",\"https:\\/\\/images.unsplash.com\\/photo-1534158914592-062992fbe900?auto=format&fit=crop&w=1200&q=90\"]','პროფესიონალური ტენისის მაგიდა დასაკეცი სისტემით და ძლიერი კონსტრუქციით.','პრემიუმ ტენისის მაგიდა სახლისთვის, ოფისისთვის ან გასართობი სივრცისთვის. დასაკეცი სისტემა, ბორბლები და ძლიერი ჩარჩო.','{\"\\u10d6\\u10d4\\u10d3\\u10d0\\u10de\\u10d8\\u10e0\\u10d8\":\"Competition Surface\",\"\\u10e9\\u10d0\\u10e0\\u10e9\\u10dd\":\"Steel Frame\",\"\\u10e1\\u10d8\\u10e1\\u10e2\\u10d4\\u10db\\u10d0\":\"Foldable\",\"\\u10d1\\u10dd\\u10e0\\u10d1\\u10da\\u10d4\\u10d1\\u10d8\":\"Lock Wheels\"}',0,1,0,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-06-24 09:49:58','2026-06-24 09:49:58'),
(7,'MDSHOP Pro Billiard Table',NULL,NULL,'pro-billiard-table','billiard','2799₾',NULL,'79₾',NULL,'82₾','76₾','https://images.unsplash.com/photo-1606167668584-78701c57f13d?auto=format&fit=crop&w=1200&q=90','[\"https:\\/\\/images.unsplash.com\\/photo-1606167668584-78701c57f13d?auto=format&fit=crop&w=1200&q=90\",\"https:\\/\\/images.unsplash.com\\/photo-1519861531473-9200262188bf?auto=format&fit=crop&w=1200&q=90\"]','პრემიუმ ბილიარდის მაგიდა სახლისთვის, ოფისისთვის ან გასართობი სივრცისთვის.','პრემიუმ ბილიარდის მაგიდა ძლიერი ჩარჩოთი, ელეგანტური ვიზუალით და კომფორტული თამაშისთვის.','{\"\\u10d6\\u10d4\\u10d3\\u10d0\\u10de\\u10d8\\u10e0\\u10d8\":\"Premium Felt\",\"\\u10e9\\u10d0\\u10e0\\u10e9\\u10dd\":\"Strong Frame\",\"\\u10d2\\u10d0\\u10db\\u10dd\\u10e7\\u10d4\\u10dc\\u10d4\\u10d1\\u10d0\":\"Home \\/ Office\",\"\\u10d2\\u10d0\\u10dc\\u10d5\\u10d0\\u10d3\\u10d4\\u10d1\\u10d0\":\"24 \\u10d7\\u10d5\\u10d4\\u10db\\u10d3\\u10d4\"}',0,1,0,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-06-24 10:42:03','2026-06-24 10:42:03'),
(8,'მეტალოდეტექტორი X37',NULL,NULL,'metal-detector-x37','metal-detectors','1800₾','1900₾','50₾',NULL,NULL,NULL,'https://images.unsplash.com/photo-1606765962248-7ff407b51667?auto=format&fit=crop&w=1200&q=90',NULL,'ძლიერი მეტალოდეტექტორი სხვადასხვა ტიპის ძიებისთვის.','ძლიერი მეტალოდეტექტორი სხვადასხვა ტიპის ძიებისთვის.',NULL,0,1,0,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-06-24 10:50:48','2026-06-24 10:50:48'),
(9,'მეტალოდეტექტორი K24',NULL,NULL,'metal-detector-k24','metal-detectors','3500₾','4500₾','98₾',NULL,NULL,NULL,'https://images.unsplash.com/photo-1581092334651-ddf26d9a09d0?auto=format&fit=crop&w=1200&q=90',NULL,'პრემიუმ მოდელი უფრო ღრმა და ზუსტი ძიებისთვის.','პრემიუმ მოდელი უფრო ღრმა და ზუსტი ძიებისთვის.',NULL,0,1,0,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-06-24 10:50:48','2026-06-24 10:50:48'),
(10,'მეტალოდეტექტორი S63',NULL,NULL,'metal-detector-s63','metal-detectors','2500₾','2800₾','70₾',NULL,NULL,NULL,'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=1200&q=90',NULL,'გამძლე მოდელი აქტიური გამოყენებისთვის.','გამძლე მოდელი აქტიური გამოყენებისთვის.',NULL,0,1,0,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-06-24 10:50:48','2026-06-24 10:50:48'),
(11,'მეტალოდეტექტორი X13 Pro',NULL,NULL,'metal-detector-x13-pro','metal-detectors','1300₾','1800₾','37₾',NULL,NULL,NULL,'https://images.unsplash.com/photo-1519681393784-d120267933ba?auto=format&fit=crop&w=1200&q=90',NULL,'კომპაქტური Pro მოდელი კარგი ფასით.','კომპაქტური Pro მოდელი კარგი ფასით.',NULL,0,1,0,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-06-24 10:50:48','2026-06-24 10:50:48'),
(12,'მეტალოდეტექტორი MD 3028',NULL,NULL,'metal-detector-md-3028','metal-detectors','500₾','550₾','15₾',NULL,NULL,NULL,'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=1200&q=90',NULL,'ბიუჯეტური მეტალოდეტექტორი დამწყებთათვის.','ბიუჯეტური მეტალოდეტექტორი დამწყებთათვის.',NULL,0,1,0,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-06-24 10:50:48','2026-06-24 10:50:48'),
(13,'მეტალოდეტექტორი MD 6350',NULL,NULL,'metal-detector-md-6350','metal-detectors','750₾','850₾','22₾',NULL,NULL,NULL,'https://images.unsplash.com/photo-1500534314209-a25ddb2bd429?auto=format&fit=crop&w=1200&q=90',NULL,'საშუალო კლასის მოდელი კარგი შესაძლებლობებით.','საშუალო კლასის მოდელი კარგი შესაძლებლობებით.',NULL,0,1,0,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-06-24 10:50:48','2026-06-24 10:50:48'),
(14,'მასაჟორი სავარძელი T100','Massage Chair T100','Массажное кресло T100','masazhori-savardzeli-t100','massage','6900',NULL,'293','295','298','301','products/NTMS6pd9KwmmhxEmWp4CWrq9tplpSMcDwaQxVXKm.png','[\"products\\/gallery\\/3RLF9LhUJLT1FJNPVOXJHQwS6cKz6yffx3KxkdjD.png\"]',NULL,NULL,'[]',0,1,1,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-06-25 08:33:13','2026-07-05 00:25:44'),
(15,'სტანდარტული ტენისის მაგიდა',NULL,NULL,'standartuli-tenisis-magida','game_room','1500',NULL,'90','123','123','111','products/ZCiYjmg1dU7y9bNPasaBnaQW2aUhbGMLfqMnoPYP.png','[]',NULL,NULL,'[]',0,1,1,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-06-25 08:57:19','2026-06-25 08:57:19'),
(16,'ბილიარდის მაგიდა','Billiard Table','Бильярдный стол','biliardis-magida','game_room','5000',NULL,'24','149','150','243','products/Eu2O4aux1p9WIu6rRNkxOmVRQOeFrz5MQri1qjkQ.png','[]',NULL,NULL,'[]',0,1,1,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-06-25 09:04:33','2026-07-05 00:25:44'),
(17,'კალათბურთის სათამაშო',NULL,NULL,'kalatburtis-satamasho','game_room','500',NULL,'49','51','49','54','products/rcAbzS92iwmQAxYvEitJCyhCE82rzsBjIQtT9tyx.png','[]',NULL,NULL,'[]',0,1,1,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-06-25 09:06:00','2026-06-25 09:06:00'),
(18,'სარბენი ბილიკი პადი',NULL,NULL,'sarbeni-biliki-padi','treadmills','999₾',NULL,'133','50','59','57','products/GCGnrjXUAS0BweI5R1kvrJ7f2HTPMUSZivxAnjS0.png','[]',NULL,NULL,'[]',0,1,1,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-06-25 09:19:21','2026-06-25 09:21:43'),
(19,'სარბენი ბილიკი (130კგ-მდე)A2','Treadmill (up to 130kg) A2','Беговая дорожка (до 130кг) A2','sarbeni-biliki-130kg-mdea2','treadmills','1,900.00 ₾',NULL,'24','148','148','143','products/gj2sS45jbcALoT0CwZOKiuaDKU8IsbkvkLuIkV51.png','[]',NULL,NULL,'[]',0,1,0,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-06-25 09:24:19','2026-07-05 00:25:44'),
(20,'სარბენი ბილიკი (100კგ-მდე)S1','Treadmill (up to 100kg) S1','Беговая дорожка (до 100кг) S1','sarbeni-biliki-100kg-mdes1','treadmills','1,400.00 ₾',NULL,'123','67','77','68','products/fZ8mVWuYWEBnHlju8HtKZY7tAaTMzrXhqFrXAkgM.png','[]',NULL,NULL,'[]',0,1,0,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-06-25 09:28:39','2026-07-05 00:25:44');
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reviews`
--

DROP TABLE IF EXISTS `reviews`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `reviews` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `city` varchar(255) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `rating` tinyint(3) unsigned NOT NULL DEFAULT 5,
  `comment` text NOT NULL,
  `product_id` bigint(20) unsigned DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `reviews_product_id_foreign` (`product_id`),
  CONSTRAINT `reviews_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reviews`
--

LOCK TABLES `reviews` WRITE;
/*!40000 ALTER TABLE `reviews` DISABLE KEYS */;
INSERT INTO `reviews` VALUES
(1,'ადმინიდან დამატებული','თბილისი',NULL,5,'ეს review დამატებულია MDADMIN-იდან და ჩანს პროდუქტის შიდა გვერდზე.',2,1,1,'2026-06-24 08:36:52','2026-06-24 08:36:52'),
(2,'ნიკა','ბათუმი',NULL,5,'ძალიან მაგარია',2,1,1,'2026-06-24 08:40:00','2026-06-24 08:40:00'),
(3,'ნიკოლოზი','ქუთაისი','storage/reviews/9e9gg4h7T7l1PmpgsNeUzIKbNlvRSSbop6vWqCAa.png',5,'ძალიან მაგარი ბილიკია',2,1,1,'2026-06-24 08:44:00','2026-06-24 08:44:00');
/*!40000 ALTER TABLE `reviews` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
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

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `stories`
--

DROP TABLE IF EXISTS `stories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `stories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `button_text` varchar(255) DEFAULT NULL,
  `button_url` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `stories`
--

LOCK TABLES `stories` WRITE;
/*!40000 ALTER TABLE `stories` DISABLE KEYS */;
INSERT INTO `stories` VALUES
(1,'სახლიდან ვარჯიში','ახალი Story','https://images.unsplash.com/photo-1576678927484-cc907957088c?auto=format&fit=crop&w=1100&q=90','ნახე პროდუქტი','/product/x6-pro',1,1,'2026-06-24 08:19:13','2026-06-24 08:19:13'),
(2,'ახალი Story','საიტზე ჩანს','https://images.unsplash.com/photo-1534438327276-14e5300c3a48?auto=format&fit=crop&w=500&q=85','ნახე','/product/x6-pro',1,1,'2026-06-24 08:21:49','2026-06-24 08:21:49'),
(3,'პირველი ადმინკის სთორი','55','storage/stories/PRFwrSyGdUsSv7XdNEIeXlMtuwckMAE4XgSJXwWb.png','ფასდაკლებით','products/x6/pro',1,100,'2026-06-24 08:33:16','2026-06-24 08:33:16');
/*!40000 ALTER TABLE `stories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*M!100616 SET NOTE_VERBOSITY=@OLD_NOTE_VERBOSITY */;

-- Dump completed on 2026-07-12 11:17:33
