-- ==========================================================
-- EVENTPARTNER FULL DATABASE SQL DUMP (InfinityFree Compatible)
-- Source Database: eventpartner (Local)
-- Target Hosting DB: if0_43639186_eventpartner
-- Cara Import di InfinityFree:
--   1. Buka phpMyAdmin -> pilih database if0_43639186_eventpartner
--   2. Klik tab Import -> pilih file ini -> Go
-- ==========================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET FOREIGN_KEY_CHECKS = 0;
SET time_zone = "+00:00";
SET NAMES utf8mb4;

-- MySQL dump 10.13  Distrib 8.0.46, for Linux (x86_64)
--
-- Host: localhost    Database: eventpartner
-- ------------------------------------------------------
-- Server version	8.0.40-0ubuntu0.22.04.1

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
-- Table structure for table `activity_logs`
--

DROP TABLE IF EXISTS `activity_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `activity_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `action` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subject_id` bigint unsigned DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `metadata` json DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `activity_logs_user_id_foreign` (`user_id`),
  KEY `activity_logs_subject_type_subject_id_index` (`subject_type`,`subject_id`),
  KEY `activity_logs_action_index` (`action`),
  CONSTRAINT `activity_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=43 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `activity_logs`
--

/*!40000 ALTER TABLE `activity_logs` DISABLE KEYS */;
INSERT INTO `activity_logs` VALUES (26,34,'auth.login',NULL,NULL,'Demo Sponsor (sponsor) masuk ke sistem.','[]','127.0.0.1','2026-12-07 23:46:44','2026-12-07 23:46:44'),(27,34,'submission.created','App\\Models\\SponsorshipSubmission',11,'Pengajuan SUB-PHNO3F dikirim ke Aceh Digital Innovation Summit 2027.','[]','127.0.0.1','2026-12-07 23:56:12','2026-12-07 23:56:12'),(28,34,'auth.logout',NULL,NULL,'Demo Sponsor keluar dari sistem.','[]','127.0.0.1','2026-12-07 23:56:35','2026-12-07 23:56:35'),(29,33,'auth.login',NULL,NULL,'Demo Organizer (organizer) masuk ke sistem.','[]','127.0.0.1','2026-12-07 23:57:57','2026-12-07 23:57:57'),(30,33,'auth.logout',NULL,NULL,'Demo Organizer keluar dari sistem.','[]','127.0.0.1','2026-12-07 23:58:39','2026-12-07 23:58:39'),(31,32,'auth.login',NULL,NULL,'Demo Admin EVENTPARTNER (admin) masuk ke sistem.','[]','127.0.0.1','2026-12-07 23:59:03','2026-12-07 23:59:03'),(32,32,'auth.logout',NULL,NULL,'Demo Admin EVENTPARTNER keluar dari sistem.','[]','127.0.0.1','2026-12-08 00:01:06','2026-12-08 00:01:06'),(33,34,'auth.login',NULL,NULL,'Demo Sponsor (sponsor) masuk ke sistem.','[]','127.0.0.1','2026-12-08 00:01:49','2026-12-08 00:01:49'),(34,34,'agreement.signed','App\\Models\\Agreement',5,'MoU MOU-DEMO-2026-001 ditandatangani oleh Demo Sponsor.','[]','127.0.0.1','2026-12-08 00:05:04','2026-12-08 00:05:04'),(35,34,'auth.logout',NULL,NULL,'Demo Sponsor keluar dari sistem.','[]','127.0.0.1','2026-12-08 00:06:33','2026-12-08 00:06:33'),(36,33,'auth.login',NULL,NULL,'Demo Organizer (organizer) masuk ke sistem.','[]','127.0.0.1','2026-12-08 00:07:10','2026-12-08 00:07:10'),(37,33,'realization.updated','App\\Models\\SponsorshipRealization',6,'Realisasi Pemasangan Logo di Website & Materi Promosi diperbarui ke 100%.','[]','127.0.0.1','2026-12-08 00:09:32','2026-12-08 00:09:32'),(38,33,'auth.logout',NULL,NULL,'Demo Organizer keluar dari sistem.','[]','127.0.0.1','2026-12-08 00:09:41','2026-12-08 00:09:41'),(39,34,'auth.login',NULL,NULL,'Demo Sponsor (sponsor) masuk ke sistem.','[]','127.0.0.1','2026-12-08 00:10:07','2026-12-08 00:10:07'),(40,34,'auth.logout',NULL,NULL,'Demo Sponsor keluar dari sistem.','[]','127.0.0.1','2026-12-08 00:11:12','2026-12-08 00:11:12'),(41,32,'auth.login',NULL,NULL,'Demo Admin EVENTPARTNER (admin) masuk ke sistem.','[]','127.0.0.1','2026-12-08 00:11:47','2026-12-08 00:11:47'),(42,32,'auth.logout',NULL,NULL,'Demo Admin EVENTPARTNER keluar dari sistem.','[]','127.0.0.1','2026-12-08 00:13:33','2026-12-08 00:13:33');
/*!40000 ALTER TABLE `activity_logs` ENABLE KEYS */;

--
-- Table structure for table `agreement_documents`
--

DROP TABLE IF EXISTS `agreement_documents`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `agreement_documents` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `agreement_id` bigint unsigned NOT NULL,
  `uploaded_by` bigint unsigned NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `original_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mime_type` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_size` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `agreement_documents_agreement_id_foreign` (`agreement_id`),
  KEY `agreement_documents_uploaded_by_foreign` (`uploaded_by`),
  CONSTRAINT `agreement_documents_agreement_id_foreign` FOREIGN KEY (`agreement_id`) REFERENCES `agreements` (`id`) ON DELETE CASCADE,
  CONSTRAINT `agreement_documents_uploaded_by_foreign` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `agreement_documents`
--

/*!40000 ALTER TABLE `agreement_documents` DISABLE KEYS */;
INSERT INTO `agreement_documents` VALUES (1,5,34,'hjaFDYA RDYU A6DW','agreements/5/B62Kdq19TuGzOWt6rtdAKJO809zt4lsFL83fiygL.docx','tugas materi 7 DIAN RAMADANI (24105111046).docx','application/vnd.openxmlformats-officedocument.wordprocessingml.document',18134,'2026-12-08 00:06:01','2026-12-08 00:06:01'),(2,5,33,'rearwesrdtf','agreements/5/os0ImAwYVfgwoArGG9MFVcGWp42zniInZPCWHjo8.jpg','Ragam Model Pembelajaran.jpeg','image/jpeg',221985,'2026-12-08 00:08:07','2026-12-08 00:08:07');
/*!40000 ALTER TABLE `agreement_documents` ENABLE KEYS */;

--
-- Table structure for table `agreements`
--

DROP TABLE IF EXISTS `agreements`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `agreements` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `agreement_number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `submission_id` bigint unsigned NOT NULL,
  `event_id` bigint unsigned NOT NULL,
  `package_id` bigint unsigned NOT NULL,
  `organizer_id` bigint unsigned NOT NULL,
  `sponsor_id` bigint unsigned NOT NULL,
  `agreed_amount` decimal(15,2) NOT NULL,
  `agreement_date` date NOT NULL,
  `deliverables` json DEFAULT NULL,
  `payment_terms` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `cancellation_terms` text COLLATE utf8mb4_unicode_ci,
  `additional_notes` text COLLATE utf8mb4_unicode_ci,
  `status` enum('draft','sent_to_sponsor','revision_requested','signed','active','completed','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `organizer_signatory_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `organizer_signatory_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `organizer_signature_data` longtext COLLATE utf8mb4_unicode_ci,
  `organizer_signed_at` timestamp NULL DEFAULT NULL,
  `sponsor_signatory_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sponsor_signatory_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sponsor_signature_data` longtext COLLATE utf8mb4_unicode_ci,
  `sponsor_signed_at` timestamp NULL DEFAULT NULL,
  `revision_notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `agreements_agreement_number_unique` (`agreement_number`),
  UNIQUE KEY `agreements_submission_id_unique` (`submission_id`),
  KEY `agreements_event_id_foreign` (`event_id`),
  KEY `agreements_package_id_foreign` (`package_id`),
  KEY `agreements_organizer_id_status_index` (`organizer_id`,`status`),
  KEY `agreements_sponsor_id_status_index` (`sponsor_id`,`status`),
  KEY `agreements_status_index` (`status`),
  CONSTRAINT `agreements_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE,
  CONSTRAINT `agreements_organizer_id_foreign` FOREIGN KEY (`organizer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `agreements_package_id_foreign` FOREIGN KEY (`package_id`) REFERENCES `sponsorship_packages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `agreements_sponsor_id_foreign` FOREIGN KEY (`sponsor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `agreements_submission_id_foreign` FOREIGN KEY (`submission_id`) REFERENCES `sponsorship_submissions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `agreements`
--

/*!40000 ALTER TABLE `agreements` DISABLE KEYS */;
INSERT INTO `agreements` VALUES (4,'MOU-TC24-GTC-001',9,7,6,29,31,150000000.00,'2026-12-08','[\"Mencantumkan logo PIHAK KEDUA pada seluruh materi promosi (Digital & Cetak) dengan ukuran Platinum.\", \"Menyediakan booth ukuran 6x6 meter di area utama pameran.\", \"Memberikan slot 30 menit presentasi pada main stage di hari kedua.\", \"Menyebutkan nama PIHAK KEDUA (Adlibs) oleh MC sebanyak 5 kali per hari.\"]','Tahap 1 (Down Payment 50%): Rp 75.000.000 selambatnya 3 hari kerja setelah MoU ditandatangani.\nTahap 2 (Pelunasan 50%): Rp 75.000.000 selambatnya 14 hari sebelum acara.','Apabila terjadi pembatalan oleh sepihak, maka pihak yang membatalkan dikenakan penalti sesuai ketentuan yang berlaku.',NULL,'sent_to_sponsor','Andi Pratama','Partnership Manager',NULL,'2026-12-07 22:42:49',NULL,NULL,NULL,NULL,NULL,'2026-12-07 23:42:49','2026-12-07 23:42:49',NULL),(5,'MOU-DEMO-2026-001',10,12,14,33,34,85000000.00,'2026-12-08','[\"Booth pameran ukuran 4x4m di area lobby utama\", \"Logo pada seluruh materi promosi digital dan cetak\", \"Slot presentasi 15 menit di main stage\"]','DP 50% setelah MoU ditandatangani, pelunasan 50% H-14 sebelum acara.','Pembatalan sepihak dikenakan penalti sesuai ketentuan MoU.',NULL,'completed','Demo Organizer','Event Director',NULL,'2026-12-07 21:42:50','Demo Sponsor','Brand Partnership Lead','data:image/png;base64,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','2026-12-08 00:05:04',NULL,'2026-12-07 23:42:50','2026-12-08 00:09:32',NULL);
/*!40000 ALTER TABLE `agreements` ENABLE KEYS */;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;

--
-- Table structure for table `event_categories`
--

DROP TABLE IF EXISTS `event_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `event_categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `icon` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `color` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'primary',
  `description` text COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `event_categories_slug_unique` (`slug`),
  KEY `event_categories_is_active_index` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `event_categories`
--

/*!40000 ALTER TABLE `event_categories` DISABLE KEYS */;
INSERT INTO `event_categories` VALUES (8,'Konferensi','konferensi','solar:microphone-3-bold-duotone','primary',NULL,1,'2026-12-07 23:42:48','2026-12-07 23:42:48'),(9,'Seminar','seminar','solar:presentation-graph-bold-duotone','tertiary',NULL,1,'2026-12-07 23:42:48','2026-12-07 23:42:48'),(10,'Festival','festival','solar:confetti-bold-duotone','secondary',NULL,1,'2026-12-07 23:42:48','2026-12-07 23:42:48'),(11,'Kompetisi','kompetisi','solar:cup-star-bold-duotone','warning',NULL,1,'2026-12-07 23:42:48','2026-12-07 23:42:48'),(12,'Workshop','workshop','solar:laptop-minimalistic-bold-duotone','success',NULL,1,'2026-12-07 23:42:48','2026-12-07 23:42:48'),(13,'Pameran','pameran','solar:shop-2-bold-duotone','primary',NULL,1,'2026-12-07 23:42:48','2026-12-07 23:42:48');
/*!40000 ALTER TABLE `event_categories` ENABLE KEYS */;

--
-- Table structure for table `events`
--

DROP TABLE IF EXISTS `events`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `events` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `organizer_id` bigint unsigned NOT NULL,
  `category_id` bigint unsigned NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `short_description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date DEFAULT NULL,
  `time_range` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `location` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `city` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expected_audience` int unsigned NOT NULL DEFAULT '0',
  `audience_stats` json DEFAULT NULL,
  `objectives` json DEFAULT NULL,
  `schedule` json DEFAULT NULL,
  `poster` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `proposal_deck` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('draft','pending_review','published','closed','completed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `sponsorship_open` tinyint(1) NOT NULL DEFAULT '1',
  `is_featured` tinyint(1) NOT NULL DEFAULT '0',
  `views_count` int unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `events_slug_unique` (`slug`),
  KEY `events_organizer_id_foreign` (`organizer_id`),
  KEY `events_category_id_foreign` (`category_id`),
  KEY `events_start_date_index` (`start_date`),
  KEY `events_city_index` (`city`),
  KEY `events_status_index` (`status`),
  KEY `events_sponsorship_open_index` (`sponsorship_open`),
  KEY `events_is_featured_index` (`is_featured`),
  CONSTRAINT `events_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `event_categories` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `events_organizer_id_foreign` FOREIGN KEY (`organizer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `events`
--

/*!40000 ALTER TABLE `events` DISABLE KEYS */;
INSERT INTO `events` VALUES (7,29,8,'TechCon Indonesia 2024','techcon-indonesia-2024','Konferensi teknologi terbesar di Indonesia mengumpulkan 5000+ developer, founders, dan tech enthusiast.','TechCon Indonesia 2024 adalah konferensi teknologi tahunan terbesar di Asia Tenggara yang mengumpulkan ribuan pengembang, pendiri startup, investor, dan penggemar teknologi. Mengusung tema \"Masa Depan AI dan Keberlanjutan\", acara ini akan mengeksplorasi bagaimana teknologi mutakhir dapat memecahkan tantangan dunia nyata.\n\nSelama tiga hari, peserta akan disuguhkan dengan keynote session dari pemimpin industri global, workshop teknikal mendalam, pameran inovasi produk, dan kesempatan networking eksklusif.','2027-01-12','2027-01-14','09:00 - 18:00 WIB','JCC, Jakarta Pusat','Jakarta',5000,'[{\"color\": \"primary\", \"label\": \"Peserta Hadir\", \"value\": \"5000+\"}, {\"color\": \"secondary\", \"label\": \"Pembicara Ahli\", \"value\": \"50+\"}, {\"color\": \"tertiary\", \"label\": \"Startup Eksebisi\", \"value\": \"150+\"}, {\"color\": \"success\", \"label\": \"Profesional IT\", \"value\": \"80%\"}]','[{\"title\": \"Networking Industri\", \"description\": \"Membangun ekosistem teknologi yang kuat dengan menghubungkan para pelaku industri.\"}, {\"title\": \"Transfer Pengetahuan\", \"description\": \"Membagikan insight terbaru seputar AI, Web3, dan keamanan siber.\"}]','[{\"day\": \"Hari 1\", \"title\": \"Pembukaan & Keynote AI\", \"description\": \"Sesi pembukaan dan paparan tren AI global.\"}, {\"day\": \"Hari 2\", \"title\": \"Developer Workshop & Startup Pitch\", \"description\": \"Lebih dari 20 kelas teknikal paralel dan sesi pitching startup inovatif.\"}, {\"day\": \"Hari 3\", \"title\": \"Career Fair & Awarding Night\", \"description\": \"Pameran bursa kerja teknologi dan malam penganugerahan TechCon Awards.\"}]','https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=1200&q=80',NULL,'published',1,1,0,'2026-12-07 23:42:49','2026-12-07 23:42:49',NULL),(8,30,9,'Digital Marketing Summit','digital-marketing-summit','Wadah bertemunya para digital marketer, agency, dan brand untuk membahas tren pemasaran 2025.','Digital Marketing Summit mempertemukan lebih dari 2.000 praktisi pemasaran digital, brand manager, dan agensi kreatif untuk membahas strategi pertumbuhan bisnis, AI dalam marketing, dan omnichannel engagement.','2027-01-22','2027-01-22','08:30 - 17:00 WIB','Grand City Convention, Surabaya','Surabaya',2000,'[{\"color\": \"primary\", \"label\": \"Marketer\", \"value\": \"2000+\"}, {\"color\": \"secondary\", \"label\": \"Pembicara\", \"value\": \"25+\"}, {\"color\": \"tertiary\", \"label\": \"Brand Partner\", \"value\": \"80+\"}, {\"color\": \"success\", \"label\": \"Decision Maker\", \"value\": \"75%\"}]','[{\"title\": \"Brand Awareness\", \"description\": \"Meningkatkan eksposur brand di kalangan decision maker pemasaran.\"}, {\"title\": \"Lead Generation\", \"description\": \"Membuka peluang B2B partnership langsung di area summit.\"}]','[{\"day\": \"Sesi Pagi\", \"title\": \"Future of Digital Growth\", \"description\": \"Keynote panel bersama CMO perusahaan nasional.\"}, {\"day\": \"Sesi Siang\", \"title\": \"Performance & Creative Lab\", \"description\": \"Diskusi mendalam mengenai AI content & conversion optimization.\"}]','https://images.unsplash.com/photo-1551818255-e6e10975bc17?auto=format&fit=crop&w=1200&q=80',NULL,'published',1,1,0,'2026-12-07 23:42:49','2026-12-07 23:42:49',NULL),(9,29,10,'Startup Fest Asia','startup-fest-asia','Festival startup tahunan yang menghubungkan 500+ startup dengan VCs dan angel investors dari seluruh Asia.','Startup Fest Asia adalah perayaan ekosistem inovasi di Bali yang mempertemukan ratusan founder, venture capital, inkubator, dan korporasi untuk berkolaborasi dan berinvestasi.','2027-02-06','2027-02-08','10:00 - 20:00 WITA','BICC, Nusa Dua, Bali','Bali',3500,'[{\"color\": \"primary\", \"label\": \"Peserta\", \"value\": \"3500+\"}, {\"color\": \"secondary\", \"label\": \"Investor & VC\", \"value\": \"100+\"}, {\"color\": \"tertiary\", \"label\": \"Startup\", \"value\": \"500+\"}, {\"color\": \"success\", \"label\": \"Negara\", \"value\": \"15+\"}]','[{\"title\": \"Ecosystem Connect\", \"description\": \"Menghubungkan korporasi sponsor dengan startup potensial.\"}, {\"title\": \"Global Exposure\", \"description\": \"Liputan media teknologi tingkat Asia Tenggara.\"}]','[{\"day\": \"Hari 1\", \"title\": \"Opening & Investor Speed Dating\", \"description\": \"Sesi matchmaking startup dan investor.\"}, {\"day\": \"Hari 2\", \"title\": \"Pitch Battle Finals\", \"description\": \"Kompetisi pitching memperebutkan pendanaan awal.\"}]','https://images.unsplash.com/photo-1511578314322-379afb476865?auto=format&fit=crop&w=1200&q=80',NULL,'published',1,1,0,'2026-12-07 23:42:49','2026-12-07 23:42:49',NULL),(10,30,11,'National Hackathon 2025','national-hackathon-2025','Ajang kompetisi pemrograman 48 jam bagi talenta digital terbaik Indonesia.','Kompetisi inovasi teknologi 48 jam nonstop yang diikuti oleh 300 tim developer dan desainer produk dari berbagai universitas dan komunitas teknologi.','2027-02-21','2027-02-23','08:00 - 21:00 WIB','Sabuga ITB, Bandung','Bandung',1500,NULL,NULL,NULL,'https://images.unsplash.com/photo-1504384308090-c894fdcc538d?auto=format&fit=crop&w=1200&q=80',NULL,'published',1,0,0,'2026-12-07 23:42:49','2026-12-07 23:42:49',NULL),(11,29,12,'UI/UX & Product Design Bootcamp','ui-ux-product-design-bootcamp','Workshop intensif desain produk digital bersama praktisi senior startup unicorn.','Pelatihan intensif 2 hari mengenai design system, user research, dan prototyping interaktif untuk desainer produk dan product manager.','2027-01-02','2027-01-03','09:00 - 16:30 WIB','Jogja Expo Center, Yogyakarta','Yogyakarta',600,NULL,NULL,NULL,'https://images.unsplash.com/photo-1531403009284-440f080d1e12?auto=format&fit=crop&w=1200&q=80',NULL,'published',1,0,0,'2026-12-07 23:42:49','2026-12-07 23:42:49',NULL),(12,33,8,'Nusantara Innovation Summit 2026','nusantara-innovation-summit-2026','Forum kolaborasi teknologi dan bisnis yang mempertemukan 3000+ pemimpin industri.','Nusantara Innovation Summit 2026 menghadirkan sesi keynote, pameran produk digital, dan ruang networking B2B bagi sponsor dan pelaku industri.','2027-01-17','2027-01-18','09:00 - 17:30 WIB','Balai Kartini, Jakarta Selatan','Jakarta',3000,NULL,NULL,NULL,'https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=1200&q=80',NULL,'published',1,1,1,'2026-12-07 23:42:50','2026-12-08 00:03:05',NULL),(13,29,8,'Aceh Digital Innovation Summit 2027','aceh-digital-innovation-summit-2027','Konferensi inovasi digital tingkat regional yang mempertemukan pelaku startup, akademisi, dan korporasi di Banda Aceh.','Aceh Digital Innovation Summit 2027 (contoh data demonstrasi) adalah forum tahunan yang membahas transformasi digital, ekonomi kreatif, dan pengembangan talenta teknologi di wilayah barat Indonesia.\n\nAcara mencakup sesi keynote, panel diskusi industri, pameran solusi teknologi, serta matchmaking bisnis antara penyelenggara inovasi dan mitra sponsor.','2027-02-18','2027-02-19','09:00 - 17:00 WIB','AAC Dayan Dawood, Banda Aceh','Banda Aceh',2500,NULL,NULL,NULL,'https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=1200&q=80',NULL,'published',1,0,1,'2026-12-07 23:42:51','2026-12-07 23:53:39',NULL),(14,29,10,'Nusantara Creative Festival 2027','nusantara-creative-festival-2027','Festival industri kreatif, desain, kriya, dan pertunjukan seni kontemporer berskala nasional di Bandung.','Nusantara Creative Festival 2027 (contoh data demonstrasi) menghadirkan ratusan kreator lokal, desainer produk, dan pelaku UMKM kreatif dalam satu ruang kolaborasi.\n\nSponsor berkesempatan menjangkau audiens muda, komunitas desain, dan keluarga urban melalui aktivasi booth interaktif.','2027-03-12','2027-03-14','10:00 - 21:00 WIB','Trans Studio Convention Center, Bandung','Bandung',6000,NULL,NULL,NULL,'https://images.unsplash.com/photo-1511578314322-379afb476865?auto=format&fit=crop&w=1200&q=80',NULL,'published',1,0,0,'2026-12-07 23:42:51','2026-12-07 23:42:51',NULL),(15,29,13,'Indonesia Youth Entrepreneurship Expo 2027','indonesia-youth-entrepreneurship-expo-2027','Pameran kewirausahaan pemuda, inkubator bisnis, dan jejaring investor untuk wirausaha muda Indonesia.','Indonesia Youth Entrepreneurship Expo 2027 (contoh data demonstrasi) dirancang untuk mempertemukan wirausaha muda, mahasiswa, mentor bisnis, serta lembaga pembiayaan dan sponsor korporasi.','2027-04-08','2027-04-10','09:00 - 18:00 WIB','JCC Senayan, Jakarta Pusat','Jakarta',4500,NULL,NULL,NULL,'https://images.unsplash.com/photo-1551818255-e6e10975bc17?auto=format&fit=crop&w=1200&q=80',NULL,'published',1,0,0,'2026-12-07 23:42:51','2026-12-07 23:42:51',NULL),(16,29,10,'Aceh Music and Culture Festival 2027','aceh-music-and-culture-festival-2027','Perayaan musik etnik, seni pertunjukan tradisi, dan panggung hiburan kreatif di Aceh.','Aceh Music and Culture Festival 2027 (contoh data demonstrasi) menampilkan kolaborasi musisi daerah, sanggar budaya, dan bazar ekonomi kreatif dengan dukungan brand sponsor.','2027-05-14','2027-05-16','15:00 - 22:00 WIB','Taman Ratu Safiatuddin, Banda Aceh','Banda Aceh',8000,NULL,NULL,NULL,'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?auto=format&fit=crop&w=1200&q=80',NULL,'published',1,0,1,'2026-12-07 23:42:51','2026-12-07 23:47:13',NULL),(17,29,8,'National Technology and Startup Conference 2027','national-technology-and-startup-conference-2027','Konferensi nasional teknologi cloud, AI terapan, dan ekosistem startup bagi founder dan engineer.','National Technology and Startup Conference 2027 (contoh data demonstrasi) menghadirkan pembicara teknologi, pameran SaaS, dan sesi networking bagi ribuan profesional IT dan startup.','2027-06-10','2027-06-11','08:30 - 17:30 WIB','ICE BSD, Tangerang','Tangerang',5000,NULL,NULL,NULL,'https://images.unsplash.com/photo-1504384308090-c894fdcc538d?auto=format&fit=crop&w=1200&q=80',NULL,'published',1,0,0,'2026-12-07 23:42:51','2026-12-07 23:42:51',NULL),(18,29,9,'Green Future Sustainability Forum 2027','green-future-sustainability-forum-2027','Forum keberlanjutan lingkungan, energi terbarukan, dan praktik ESG bagi korporasi dan komunitas.','Green Future Sustainability Forum 2027 (contoh data demonstrasi) mengundang praktisi ESG, perusahaan energi bersih, dan akademisi untuk berdiskusi mengenai transisi hijau di Indonesia.','2027-07-08','2027-07-09','09:00 - 16:30 WITA','BICC Nusa Dua, Bali','Bali',1800,NULL,NULL,NULL,'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1200&q=80',NULL,'published',1,0,0,'2026-12-07 23:42:51','2026-12-07 23:42:51',NULL),(19,29,13,'Indonesia Education and Scholarship Fair 2027','indonesia-education-and-scholarship-fair-2027','Pameran pendidikan tinggi, informasi beasiswa dalam dan luar negeri, serta seminar pengembangan karier.','Indonesia Education and Scholarship Fair 2027 (contoh data demonstrasi) mempertemukan universitas, lembaga beasiswa, edtech, dan ribuan pelajar pencari peluang studi.','2027-08-20','2027-08-22','09:00 - 18:00 WIB','Grand City Convention, Surabaya','Surabaya',7000,NULL,NULL,NULL,'https://images.unsplash.com/photo-1523580494863-6f3031224c94?auto=format&fit=crop&w=1200&q=80',NULL,'published',1,0,0,'2026-12-07 23:42:51','2026-12-07 23:42:51',NULL),(20,29,10,'Aceh Tourism and Culinary Festival 2027','aceh-tourism-and-culinary-festival-2027','Festival pariwisata dan kuliner khas Aceh yang mempromosikan destinasi unggulan dan UMKM kuliner.','Aceh Tourism and Culinary Festival 2027 (contoh data demonstrasi) menghadirkan pameran destinasi wisata, demo masak kuliner nusantara, dan bazar produk lokal.','2027-09-10','2027-09-12','10:00 - 21:00 WIB','Lapangan Blang Padang, Banda Aceh','Banda Aceh',9000,NULL,NULL,NULL,'https://images.unsplash.com/photo-1555939594-58d7cb561ad1?auto=format&fit=crop&w=1200&q=80',NULL,'published',1,0,0,'2026-12-07 23:42:51','2026-12-07 23:42:51',NULL),(21,29,13,'Digital Marketing and Business Expo 2027','digital-marketing-and-business-expo-2027','Ekspo pemasaran digital, martech, dan strategi pertumbuhan bisnis B2B & B2C.','Digital Marketing and Business Expo 2027 (contoh data demonstrasi) menghubungkan penyedia layanan SaaS, agensi pemasaran, dan pemilik merek untuk bertukar strategi dan menjalin kemitraan.','2027-10-14','2027-10-15','09:00 - 18:00 WIB','The Kasablanka Hall, Jakarta Selatan','Jakarta',3200,NULL,NULL,NULL,'https://images.unsplash.com/photo-1531403009284-440f080d1e12?auto=format&fit=crop&w=1200&q=80',NULL,'published',1,0,0,'2026-12-07 23:42:51','2026-12-07 23:42:51',NULL),(22,29,11,'National Student Innovation Competition 2027','national-student-innovation-competition-2027','Kompetisi inovasi teknologi dan riset terapan mahasiswa tingkat nasional di Yogyakarta.','National Student Innovation Competition 2027 (contoh data demonstrasi) mengundang tim mahasiswa dari seluruh Indonesia untuk mempresentasikan purwarupa teknologi dan solusi sosial.','2027-11-11','2027-11-13','08:00 - 17:00 WIB','Grha Sabha Pramana UGM, Yogyakarta','Yogyakarta',2200,NULL,NULL,NULL,'https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?auto=format&fit=crop&w=1200&q=80',NULL,'published',1,0,0,'2026-12-07 23:42:51','2026-12-07 23:42:51',NULL);
/*!40000 ALTER TABLE `events` ENABLE KEYS */;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_batches`
--

/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_12_07_000001_create_profiles_tables',1),(5,'2026_12_07_000002_create_events_and_packages_tables',1),(6,'2026_12_07_000003_create_submissions_and_negotiations_tables',1),(7,'2026_12_07_000004_create_agreements_and_realizations_tables',1),(8,'2026_12_07_000005_create_notifications_and_logs_tables',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;

--
-- Table structure for table `negotiation_messages`
--

DROP TABLE IF EXISTS `negotiation_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `negotiation_messages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `negotiation_id` bigint unsigned NOT NULL,
  `sender_id` bigint unsigned DEFAULT NULL,
  `message_type` enum('text','offer','system') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'text',
  `body` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `offer_amount` decimal(15,2) DEFAULT NULL,
  `attachment_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `attachment_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `attachment_size` bigint unsigned DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `negotiation_messages_sender_id_foreign` (`sender_id`),
  KEY `negotiation_messages_negotiation_id_created_at_index` (`negotiation_id`,`created_at`),
  KEY `negotiation_messages_is_read_index` (`is_read`),
  CONSTRAINT `negotiation_messages_negotiation_id_foreign` FOREIGN KEY (`negotiation_id`) REFERENCES `negotiations` (`id`) ON DELETE CASCADE,
  CONSTRAINT `negotiation_messages_sender_id_foreign` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `negotiation_messages`
--

/*!40000 ALTER TABLE `negotiation_messages` DISABLE KEYS */;
INSERT INTO `negotiation_messages` VALUES (6,4,31,'text','Halo Tim TechAsia, kami dari PT GoTech Solutions sangat tertarik dengan paket Platinum Sponsor untuk TechCon 2024.',NULL,NULL,NULL,NULL,1,'2026-12-05 23:42:49','2026-12-07 23:42:49'),(7,4,29,'text','Halo Ibu Anita, terima kasih atas ketertarikannya! Kami telah mereview proposal dari GoTech. Untuk paket Platinum, kami menawarkan booth 6x6m di area utama.',NULL,NULL,NULL,NULL,1,'2026-12-06 23:42:49','2026-12-07 23:42:49'),(8,4,31,'text','Apakah kami bisa mendapatkan eksklusivitas untuk kategori Software Development?',NULL,NULL,NULL,NULL,1,'2026-12-07 18:42:49','2026-12-07 23:42:49'),(9,4,29,'offer','Tentu, kami mengunci kategori Software Development untuk GoTech pada nilai Rp 150.000.000 dengan tambahan 1 slot speaking session.',150000000.00,NULL,NULL,NULL,1,'2026-12-07 20:42:49','2026-12-07 23:42:49'),(10,4,NULL,'system','Kesepakatan awal telah dicapai. Draft MoU telah disiapkan untuk ditinjau dan ditandatangani.',NULL,NULL,NULL,NULL,1,'2026-12-07 21:42:49','2026-12-07 23:42:49'),(11,5,34,'text','Halo tim EventPartner Demo Organizer, kami tertarik berpartisipasi sebagai Gold Partner.',NULL,NULL,NULL,NULL,1,'2026-12-07 23:42:50','2026-12-07 23:42:50'),(12,5,33,'offer','Terima kasih! Slot Gold Partner masih tersedia pada nilai Rp 85.000.000 dengan lokasi booth di lobby utama.',85000000.00,NULL,NULL,NULL,0,'2026-12-07 23:42:50','2026-12-07 23:42:50');
/*!40000 ALTER TABLE `negotiation_messages` ENABLE KEYS */;

--
-- Table structure for table `negotiations`
--

DROP TABLE IF EXISTS `negotiations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `negotiations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `submission_id` bigint unsigned NOT NULL,
  `status` enum('open','deal_reached','closed','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'open',
  `current_offer_amount` decimal(15,2) DEFAULT NULL,
  `agreed_terms_summary` text COLLATE utf8mb4_unicode_ci,
  `last_message_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `negotiations_submission_id_unique` (`submission_id`),
  KEY `negotiations_status_index` (`status`),
  KEY `negotiations_last_message_at_index` (`last_message_at`),
  CONSTRAINT `negotiations_submission_id_foreign` FOREIGN KEY (`submission_id`) REFERENCES `sponsorship_submissions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `negotiations`
--

/*!40000 ALTER TABLE `negotiations` DISABLE KEYS */;
INSERT INTO `negotiations` VALUES (4,9,'deal_reached',150000000.00,'Paket Platinum dengan eksklusivitas kategori Software Development dan 1 slot speaking session tambahan.','2026-12-07 21:42:49','2026-12-07 23:42:49','2026-12-07 23:42:49'),(5,10,'open',85000000.00,NULL,'2026-12-07 22:42:50','2026-12-07 23:42:50','2026-12-07 23:42:50');
/*!40000 ALTER TABLE `negotiations` ENABLE KEYS */;

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `notifications` (
  `id` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_id` bigint unsigned NOT NULL,
  `data` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notifications`
--

/*!40000 ALTER TABLE `notifications` DISABLE KEYS */;
INSERT INTO `notifications` VALUES ('1c43821f-36d8-47b0-b0e5-c224897ac283','App\\Notifications\\EventPartnerNotification','App\\Models\\User',33,'{\"title\":\"MoU Telah Ditandatangani\",\"message\":\"Demo Sponsor telah menandatangani MoU MOU-DEMO-2026-001.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/agreements\\/5\",\"icon\":\"solar:check-circle-bold-duotone\",\"color\":\"success\"}','2026-12-08 00:08:21','2026-12-08 00:05:04','2026-12-08 00:08:21'),('2bfae35b-c2ef-4c66-9a8f-0477dd6c80e3','App\\Notifications\\EventPartnerNotification','App\\Models\\User',34,'{\"title\":\"Progres Realisasi Diperbarui\",\"message\":\"Progres \\\"Pemasangan Logo di Website & Materi Promosi\\\" untuk Nusantara Innovation Summit 2026 kini 100%.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/sponsor\\/realizations\",\"icon\":\"solar:flag-bold-duotone\",\"color\":\"success\"}','2026-12-08 00:10:29','2026-12-08 00:09:32','2026-12-08 00:10:29'),('88294183-6143-4db0-90c3-e52d91361e3b','App\\Notifications\\EventPartnerNotification','App\\Models\\User',29,'{\"title\":\"Pengajuan Sponsorship Baru\",\"message\":\"PT Demo Mitra Nusantara mengajukan paket Platinum untuk Aceh Digital Innovation Summit 2027.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/organizer\\/submissions\\/11\",\"icon\":\"solar:document-add-bold-duotone\",\"color\":\"secondary\"}',NULL,'2026-12-07 23:56:12','2026-12-07 23:56:12');
/*!40000 ALTER TABLE `notifications` ENABLE KEYS */;

--
-- Table structure for table `organizer_profiles`
--

DROP TABLE IF EXISTS `organizer_profiles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `organizer_profiles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `organization_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `organization_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pic_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pic_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `website` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `description` text COLLATE utf8mb4_unicode_ci,
  `logo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_verified` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `organizer_profiles_user_id_unique` (`user_id`),
  KEY `organizer_profiles_is_verified_index` (`is_verified`),
  CONSTRAINT `organizer_profiles_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `organizer_profiles`
--

/*!40000 ALTER TABLE `organizer_profiles` DISABLE KEYS */;
INSERT INTO `organizer_profiles` VALUES (3,29,'TechAsia Organizer','Event Organizer','Andi Pratama','Partnership Manager','+62 812 8899 1122','https://techasia.id','Jakarta','Menara Sudirman Lt. 12, Jakarta Pusat','Penyelenggara konferensi dan eksebisi teknologi terkemuka di Asia Tenggara sejak 2018.',NULL,1,'2026-12-07 23:42:48','2026-12-07 23:42:48'),(4,30,'Marketeers ID','Media & Event','Siti Rahmawati','Event Director','+62 813 7766 5544','https://marketeers.id','Surabaya','Jl. Basuki Rahmat No. 88, Surabaya','Komunitas dan penyelenggara forum pemasaran digital terbesar di Indonesia.',NULL,1,'2026-12-07 23:42:48','2026-12-07 23:42:48'),(5,33,'EventPartner Demo Organizer','Event Organizer','Demo Organizer','Event Director','+62 812 2000 0002','https://eventpartner.test','Jakarta','Jl. Jend. Sudirman Kav. 52, Jakarta Selatan','Akun demo penyelenggara event untuk menguji alur manajemen event, paket sponsorship, negosiasi, MoU, dan realisasi.',NULL,1,'2026-12-07 23:42:50','2026-12-07 23:42:50');
/*!40000 ALTER TABLE `organizer_profiles` ENABLE KEYS */;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;

--
-- Table structure for table `realization_documents`
--

DROP TABLE IF EXISTS `realization_documents`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `realization_documents` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `realization_id` bigint unsigned NOT NULL,
  `uploaded_by` bigint unsigned NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `original_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mime_type` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_size` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `realization_documents_realization_id_foreign` (`realization_id`),
  KEY `realization_documents_uploaded_by_foreign` (`uploaded_by`),
  CONSTRAINT `realization_documents_realization_id_foreign` FOREIGN KEY (`realization_id`) REFERENCES `sponsorship_realizations` (`id`) ON DELETE CASCADE,
  CONSTRAINT `realization_documents_uploaded_by_foreign` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `realization_documents`
--

/*!40000 ALTER TABLE `realization_documents` DISABLE KEYS */;
/*!40000 ALTER TABLE `realization_documents` ENABLE KEYS */;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
INSERT INTO `sessions` VALUES ('tYwO78yq2qNAi9tG7h4SEDyuynUIN71IHVwdOStw',NULL,'127.0.0.1','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36','eyJfdG9rZW4iOiI5NTRCUXE2RG15U0NmaFdiYlhKaVNQbk1QaDU3dXpyMDhwelVzdnNYIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAiLCJyb3V0ZSI6ImhvbWUifX0=',1796714013);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;

--
-- Table structure for table `sponsor_profiles`
--

DROP TABLE IF EXISTS `sponsor_profiles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sponsor_profiles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `company_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `industry` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pic_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pic_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `website` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `description` text COLLATE utf8mb4_unicode_ci,
  `logo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `annual_budget_min` decimal(15,2) DEFAULT NULL,
  `annual_budget_max` decimal(15,2) DEFAULT NULL,
  `is_verified` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `sponsor_profiles_user_id_unique` (`user_id`),
  KEY `sponsor_profiles_is_verified_index` (`is_verified`),
  CONSTRAINT `sponsor_profiles_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sponsor_profiles`
--

/*!40000 ALTER TABLE `sponsor_profiles` DISABLE KEYS */;
INSERT INTO `sponsor_profiles` VALUES (3,31,'PT GoTech Solutions','Teknologi & Software Development','Anita Wijaya','Marketing Director','+62 811 9988 7766','https://gotech.id','Jakarta','SCBD Lot 14, Jakarta Selatan','Perusahaan teknologi penyedia solusi cloud enterprise dan pengembangan perangkat lunak.',NULL,100000000.00,750000000.00,1,'2026-12-07 23:42:49','2026-12-07 23:42:49'),(4,34,'PT Demo Mitra Nusantara','Teknologi & Inovasi Digital','Demo Sponsor','Brand Partnership Lead','+62 813 3000 0003','https://mitranusantara.test','Jakarta','Menara Karya Lt. 10, Jakarta Selatan','Akun demo perusahaan sponsor untuk menguji eksplorasi event, pengajuan proposal, negosiasi, dan MoU.',NULL,50000000.00,500000000.00,1,'2026-12-07 23:42:50','2026-12-07 23:42:50');
/*!40000 ALTER TABLE `sponsor_profiles` ENABLE KEYS */;

--
-- Table structure for table `sponsorship_packages`
--

DROP TABLE IF EXISTS `sponsorship_packages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sponsorship_packages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `event_id` bigint unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `badge_label` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tier_color` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'primary',
  `description` text COLLATE utf8mb4_unicode_ci,
  `amount` decimal(15,2) NOT NULL,
  `benefits` json NOT NULL,
  `quota` int unsigned NOT NULL DEFAULT '1',
  `slots_filled` int unsigned NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `sponsorship_packages_event_id_foreign` (`event_id`),
  KEY `sponsorship_packages_is_active_index` (`is_active`),
  CONSTRAINT `sponsorship_packages_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=45 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sponsorship_packages`
--

/*!40000 ALTER TABLE `sponsorship_packages` DISABLE KEYS */;
INSERT INTO `sponsorship_packages` VALUES (6,7,'Platinum','Eksklusif Utama','primary','Visibilitas maksimal dan eksklusivitas branding sepanjang acara.',150000000.00,'[\"Penyebutan nama brand sebagai \\\"Title Sponsor\\\"\", \"Booth ukuran 6x6 meter di area utama pameran\", \"Slot 30 menit presentasi pada main stage\", \"Logo pada seluruh materi promosi digital & cetak\", \"Adlibs oleh MC sebanyak 5 kali per hari\"]',2,1,1,1,'2026-12-07 23:42:49','2026-12-07 23:42:49',NULL),(7,7,'Gold','Populer','warning','Eksposur premium di area pameran dan materi publikasi.',75000000.00,'[\"Booth ukuran 4x4 meter di area strategis\", \"Logo pada backdrop panggung & media sosial\", \"Slot 15 menit product demo di stage kedua\", \"Akses 10 tiket VIP untuk tim perusahaan\"]',4,1,1,2,'2026-12-07 23:42:49','2026-12-07 23:42:49',NULL),(8,7,'Silver','Standar','tertiary','Paket kolaborasi efisien untuk menjangkau audiens tech.',35000000.00,'[\"Booth ukuran 2x2 meter di area eksebisi\", \"Logo pada website resmi & materi digital\", \"Akses 5 tiket VIP peserta\"]',6,2,1,3,'2026-12-07 23:42:49','2026-12-07 23:42:49',NULL),(9,8,'Main Partner','Utama','primary','Dominasi branding dan sesi panel eksklusif.',90000000.00,'[\"Co-branding pada seluruh materi acara\", \"Booth 4x4m di lobby utama\", \"1 slot panelis di main stage\"]',2,0,1,1,'2026-12-07 23:42:49','2026-12-07 23:42:49',NULL),(10,8,'Supporting Partner','Hemat','secondary','Eksposur logo dan booth pameran.',40000000.00,'[\"Booth 2x3m di area networking\", \"Logo pada LED panggung & media sosial\"]',5,1,1,2,'2026-12-07 23:42:49','2026-12-07 23:42:49',NULL),(11,9,'Platinum Partner','Hampir Penuh','primary','Title sponsor untuk panggung utama & investor lounge.',200000000.00,'[\"Branding eksklusif di Investor Lounge\", \"Booth 6x6m di area utama\", \"Keynote speech 20 menit\"]',2,1,1,1,'2026-12-07 23:42:49','2026-12-07 23:42:49',NULL),(12,10,'Challenge Sponsor','Khusus Industri','secondary','Sponsor kategori tantangan khusus sesuai kebutuhan produk Anda.',55000000.00,'[\"Menentukan topik/challenge kategori khusus\", \"Akses database CV talenta terbaik\", \"Booth rekrutmen selama 3 hari\"]',3,0,1,1,'2026-12-07 23:42:49','2026-12-07 23:42:49',NULL),(13,11,'Tools & Community Partner','Rekomendasi','tertiary','Cocok untuk brand SaaS, perangkat keras, dan platform edukasi.',25000000.00,'[\"Demo produk 15 menit di sesi workshop\", \"Penempatan merchandise kit untuk seluruh peserta\"]',4,1,1,1,'2026-12-07 23:42:49','2026-12-07 23:42:49',NULL),(14,12,'Gold Partner','Populer','warning','Paket sponsorship strategis dengan booth utama dan eksposur panggung.',85000000.00,'[\"Booth pameran ukuran 4x4m di area lobby utama\", \"Logo pada seluruh materi promosi digital dan cetak\", \"Slot presentasi 15 menit di main stage\"]',3,1,1,1,'2026-12-07 23:42:50','2026-12-07 23:42:50',NULL),(15,13,'Platinum','Utama','primary','Paket sponsorship Platinum untuk Aceh Digital Innovation Summit 2027',120000000.00,'[\"Title Sponsor branding\", \"Booth 6x6m area utama\", \"Keynote slot 20 menit\", \"Logo di seluruh materi digital & cetak\"]',2,0,1,1,'2026-12-07 23:42:51','2026-12-07 23:42:51',NULL),(16,13,'Gold','Populer','warning','Paket sponsorship Gold untuk Aceh Digital Innovation Summit 2027',65000000.00,'[\"Booth 4x4m area strategis\", \"Logo pada backdrop panggung\", \"Adlibs MC 4x/hari\"]',4,0,1,2,'2026-12-07 23:42:51','2026-12-07 23:42:51',NULL),(17,13,'Silver','Standar','tertiary','Paket sponsorship Silver untuk Aceh Digital Innovation Summit 2027',30000000.00,'[\"Booth 2x2m\", \"Logo pada website resmi\", \"5 tiket VIP\"]',6,0,1,3,'2026-12-07 23:42:51','2026-12-07 23:42:51',NULL),(18,14,'Platinum','Eksklusif','primary','Paket sponsorship Platinum untuk Nusantara Creative Festival 2027',150000000.00,'[\"Naming rights panggung utama\", \"Booth aktivasi 6x6m\", \"Liputan media partner resmi\"]',2,0,1,1,'2026-12-07 23:42:51','2026-12-07 23:42:51',NULL),(19,14,'Gold','Rekomendasi','warning','Paket sponsorship Gold untuk Nusantara Creative Festival 2027',80000000.00,'[\"Booth 4x4m\", \"Branding pada photobooth & media sosial\", \"10 tiket VIP\"]',4,0,1,2,'2026-12-07 23:42:51','2026-12-07 23:42:51',NULL),(20,14,'Bronze','Komunitas','secondary','Paket sponsorship Bronze untuk Nusantara Creative Festival 2027',20000000.00,'[\"Logo di materi digital\", \"Distribusi voucher di booth informasi\"]',8,0,1,3,'2026-12-07 23:42:51','2026-12-07 23:42:51',NULL),(21,15,'Platinum','Utama','primary','Paket sponsorship Platinum untuk Indonesia Youth Entrepreneurship Expo 2027',140000000.00,'[\"Co-host sesi Business Pitch\", \"Booth 5x5m di hall utama\", \"Akses database peserta opt-in\"]',2,0,1,1,'2026-12-07 23:42:51','2026-12-07 23:42:51',NULL),(22,15,'Gold','Populer','warning','Paket sponsorship Gold untuk Indonesia Youth Entrepreneurship Expo 2027',75000000.00,'[\"Booth 3x3m\", \"Logo pada backdrop & e-certificate\", \"Slot workshop 30 menit\"]',5,0,1,2,'2026-12-07 23:42:51','2026-12-07 23:42:51',NULL),(23,15,'Silver','Hemat','tertiary','Paket sponsorship Silver untuk Indonesia Youth Entrepreneurship Expo 2027',35000000.00,'[\"Booth 2x2m\", \"Logo pada website & buku panduan\"]',6,0,1,3,'2026-12-07 23:42:51','2026-12-07 23:42:51',NULL),(24,16,'Platinum','Panggung Utama','primary','Paket sponsorship Platinum untuk Aceh Music and Culture Festival 2027',110000000.00,'[\"Logo raksasa di panggung utama\", \"Booth 6x4m area VIP\", \"Adlibs MC setiap pergantian penampil\"]',2,0,1,1,'2026-12-07 23:42:51','2026-12-07 23:42:51',NULL),(25,16,'Gold','Populer','warning','Paket sponsorship Gold untuk Aceh Music and Culture Festival 2027',55000000.00,'[\"Booth 3x3m\", \"Logo pada tiket & umbul-umbul\", \"8 pass VIP\"]',4,0,1,2,'2026-12-07 23:42:51','2026-12-07 23:42:51',NULL),(26,16,'Bronze','Pendukung','secondary','Paket sponsorship Bronze untuk Aceh Music and Culture Festival 2027',18000000.00,'[\"Logo di LED panggung\", \"Booth sampling 2x2m\"]',10,0,1,3,'2026-12-07 23:42:51','2026-12-07 23:42:51',NULL),(27,17,'Platinum','Eksklusif Utama','primary','Paket sponsorship Platinum untuk National Technology and Startup Conference 2027',175000000.00,'[\"Title Sponsor konferensi\", \"Booth 6x6m di main foyer\", \"Slot Keynote 30 menit\"]',2,0,1,1,'2026-12-07 23:42:51','2026-12-07 23:42:51',NULL),(28,17,'Gold','Populer','warning','Paket sponsorship Gold untuk National Technology and Startup Conference 2027',90000000.00,'[\"Booth 4x4m\", \"Slot Tech Talk 15 menit\", \"12 tiket VIP\"]',4,0,1,2,'2026-12-07 23:42:51','2026-12-07 23:42:51',NULL),(29,17,'Silver','Standar','tertiary','Paket sponsorship Silver untuk National Technology and Startup Conference 2027',45000000.00,'[\"Booth 2x3m\", \"Logo pada website & lanyard\"]',6,0,1,3,'2026-12-07 23:42:51','2026-12-07 23:42:51',NULL),(30,18,'Platinum','ESG Partner','success','Paket sponsorship Platinum untuk Green Future Sustainability Forum 2027',130000000.00,'[\"Panelis utama forum ESG\", \"Booth 4x4m ramah lingkungan\", \"Publikasi studi kasus ESG\"]',2,0,1,1,'2026-12-07 23:42:51','2026-12-07 23:42:51',NULL),(31,18,'Gold','Populer','warning','Paket sponsorship Gold untuk Green Future Sustainability Forum 2027',65000000.00,'[\"Booth 3x3m\", \"Logo pada materi digital acara\"]',4,0,1,2,'2026-12-07 23:42:51','2026-12-07 23:42:51',NULL),(32,18,'Silver','Pendukung','tertiary','Paket sponsorship Silver untuk Green Future Sustainability Forum 2027',30000000.00,'[\"Logo pada backdrop\", \"4 tiket delegasi\"]',6,0,1,3,'2026-12-07 23:42:51','2026-12-07 23:42:51',NULL),(33,19,'Platinum','Utama','primary','Paket sponsorship Platinum untuk Indonesia Education and Scholarship Fair 2027',100000000.00,'[\"Booth 6x3m di pintu masuk utama\", \"Sesi seminar informasi 45 menit\", \"Logo pada tas seminar peserta\"]',2,0,1,1,'2026-12-07 23:42:51','2026-12-07 23:42:51',NULL),(34,19,'Gold','Populer','warning','Paket sponsorship Gold untuk Indonesia Education and Scholarship Fair 2027',50000000.00,'[\"Booth 3x3m\", \"Logo pada materi publikasi\"]',5,0,1,2,'2026-12-07 23:42:51','2026-12-07 23:42:51',NULL),(35,19,'Bronze','Standar','secondary','Paket sponsorship Bronze untuk Indonesia Education and Scholarship Fair 2027',20000000.00,'[\"Meja konsultasi 2x2m\", \"Logo pada website acara\"]',8,0,1,3,'2026-12-07 23:42:51','2026-12-07 23:42:51',NULL),(36,20,'Platinum','Utama','primary','Paket sponsorship Platinum untuk Aceh Tourism and Culinary Festival 2027',95000000.00,'[\"Branding area panggung kuliner\", \"Booth aktivasi 5x5m\", \"Adlibs MC sepanjang acara\"]',2,0,1,1,'2026-12-07 23:42:51','2026-12-07 23:42:51',NULL),(37,20,'Gold','Populer','warning','Paket sponsorship Gold untuk Aceh Tourism and Culinary Festival 2027',45000000.00,'[\"Booth 3x3m\", \"Logo pada gerbang masuk & media sosial\"]',5,0,1,2,'2026-12-07 23:42:51','2026-12-07 23:42:51',NULL),(38,20,'Silver','UMKM Partner','tertiary','Paket sponsorship Silver untuk Aceh Tourism and Culinary Festival 2027',22000000.00,'[\"Booth 2x2m\", \"Logo pada materi digital\"]',8,0,1,3,'2026-12-07 23:42:51','2026-12-07 23:42:51',NULL),(39,21,'Platinum','Eksklusif','primary','Paket sponsorship Platinum untuk Digital Marketing and Business Expo 2027',135000000.00,'[\"Keynote 25 menit di main hall\", \"Booth 5x4m area registrasi\", \"Branding di seluruh materi email & web\"]',2,0,1,1,'2026-12-07 23:42:51','2026-12-07 23:42:51',NULL),(40,21,'Gold','Populer','warning','Paket sponsorship Gold untuk Digital Marketing and Business Expo 2027',70000000.00,'[\"Booth 3x3m\", \"Sesi demo produk 15 menit\", \"8 tiket VIP\"]',4,0,1,2,'2026-12-07 23:42:51','2026-12-07 23:42:51',NULL),(41,21,'Silver','Standar','tertiary','Paket sponsorship Silver untuk Digital Marketing and Business Expo 2027',32000000.00,'[\"Booth 2x2m\", \"Logo pada backdrop & website\"]',6,0,1,3,'2026-12-07 23:42:51','2026-12-07 23:42:51',NULL),(42,22,'Platinum','Challenge Sponsor','primary','Paket sponsorship Platinum untuk National Student Innovation Competition 2027',85000000.00,'[\"Penentuan topik challenge khusus\", \"Kursi dewan juri industri\", \"Booth rekrutmen 3 hari\"]',2,0,1,1,'2026-12-07 23:42:51','2026-12-07 23:42:51',NULL),(43,22,'Gold','Populer','warning','Paket sponsorship Gold untuk National Student Innovation Competition 2027',45000000.00,'[\"Booth 3x3m\", \"Logo pada piala & sertifikat pemenang\"]',4,0,1,2,'2026-12-07 23:42:51','2026-12-07 23:42:51',NULL),(44,22,'Bronze','Pendukung','secondary','Paket sponsorship Bronze untuk National Student Innovation Competition 2027',15000000.00,'[\"Logo pada website & materi publikasi\"]',8,0,1,3,'2026-12-07 23:42:51','2026-12-07 23:42:51',NULL);
/*!40000 ALTER TABLE `sponsorship_packages` ENABLE KEYS */;

--
-- Table structure for table `sponsorship_realizations`
--

DROP TABLE IF EXISTS `sponsorship_realizations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sponsorship_realizations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `agreement_id` bigint unsigned NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `progress_percentage` tinyint unsigned NOT NULL DEFAULT '0',
  `status` enum('pending','in_progress','submitted_for_verification','completed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `due_date` date DEFAULT NULL,
  `completed_at` timestamp NULL DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `sponsorship_realizations_agreement_id_foreign` (`agreement_id`),
  KEY `sponsorship_realizations_updated_by_foreign` (`updated_by`),
  KEY `sponsorship_realizations_status_index` (`status`),
  CONSTRAINT `sponsorship_realizations_agreement_id_foreign` FOREIGN KEY (`agreement_id`) REFERENCES `agreements` (`id`) ON DELETE CASCADE,
  CONSTRAINT `sponsorship_realizations_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sponsorship_realizations`
--

/*!40000 ALTER TABLE `sponsorship_realizations` DISABLE KEYS */;
INSERT INTO `sponsorship_realizations` VALUES (4,4,'Penempatan Logo pada Media Digital & Website','Pemasangan logo GoTech Solutions sebagai Title Sponsor di website resmi dan media sosial.',100,'completed','2026-12-18','2026-12-07 23:42:49',29,'2026-12-07 23:42:49','2026-12-07 23:42:49'),(5,4,'Persiapan Booth 6x6m Area Utama','Koordinasi desain booth dan kelistrikan di JCC Jakarta Pusat.',45,'in_progress','2027-01-07',NULL,29,'2026-12-07 23:42:49','2026-12-07 23:42:49'),(6,5,'Pemasangan Logo di Website & Materi Promosi','Logo PT Demo Mitra Nusantara ditampilkan pada website resmi acara.',100,'completed','2026-12-23','2026-12-08 00:09:32',33,'2026-12-07 23:42:50','2026-12-08 00:09:32');
/*!40000 ALTER TABLE `sponsorship_realizations` ENABLE KEYS */;

--
-- Table structure for table `sponsorship_submissions`
--

DROP TABLE IF EXISTS `sponsorship_submissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sponsorship_submissions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `reference_code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `event_id` bigint unsigned NOT NULL,
  `package_id` bigint unsigned NOT NULL,
  `sponsor_id` bigint unsigned NOT NULL,
  `company_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `industry` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pic_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pic_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pic_email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pic_phone` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `proposed_amount` decimal(15,2) DEFAULT NULL,
  `cooperation_goals` text COLLATE utf8mb4_unicode_ci,
  `special_requests` text COLLATE utf8mb4_unicode_ci,
  `status` enum('submitted','under_review','negotiating','accepted','rejected','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'submitted',
  `review_notes` text COLLATE utf8mb4_unicode_ci,
  `reviewed_by` bigint unsigned DEFAULT NULL,
  `reviewed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `sponsorship_submissions_reference_code_unique` (`reference_code`),
  KEY `sponsorship_submissions_package_id_foreign` (`package_id`),
  KEY `sponsorship_submissions_reviewed_by_foreign` (`reviewed_by`),
  KEY `sponsorship_submissions_event_id_status_index` (`event_id`,`status`),
  KEY `sponsorship_submissions_sponsor_id_status_index` (`sponsor_id`,`status`),
  KEY `sponsorship_submissions_status_index` (`status`),
  CONSTRAINT `sponsorship_submissions_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE,
  CONSTRAINT `sponsorship_submissions_package_id_foreign` FOREIGN KEY (`package_id`) REFERENCES `sponsorship_packages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `sponsorship_submissions_reviewed_by_foreign` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `sponsorship_submissions_sponsor_id_foreign` FOREIGN KEY (`sponsor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sponsorship_submissions`
--

/*!40000 ALTER TABLE `sponsorship_submissions` DISABLE KEYS */;
INSERT INTO `sponsorship_submissions` VALUES (9,'SUB-TC24-001',7,6,31,'PT GoTech Solutions','Teknologi & Software Development','Anita Wijaya','Marketing Director','sponsor@gotech.id','+62 811 9988 7766',150000000.00,'Meningkatkan brand awareness GoTech Cloud di komunitas developer Indonesia dan membuka rekrutmen talenta IT.','Eksklusivitas kategori Software Development pada tier Platinum.','negotiating',NULL,29,'2026-12-05 23:42:49','2026-12-07 23:42:49','2026-12-07 23:42:49',NULL),(10,'SUB-DEMO-001',12,14,34,'PT Demo Mitra Nusantara','Teknologi & Inovasi Digital','Demo Sponsor','Brand Partnership Lead','sponsor@eventpartner.test','+62 813 3000 0003',85000000.00,'Memperkenalkan solusi digital perusahaan kepada pelaku industri nasional.',NULL,'negotiating',NULL,33,'2026-12-06 23:42:50','2026-12-07 23:42:50','2026-12-07 23:42:50',NULL),(11,'SUB-PHNO3F',13,15,34,'PT Demo Mitra Nusantara','Teknologi & Inovasi Digital','Demo Sponsor','Brand Partnership Lead','sponsor@eventpartner.test','+62 813 3000 0003',120000000.00,'hhh','hhhhh','submitted',NULL,NULL,NULL,'2026-12-07 23:56:12','2026-12-07 23:56:12',NULL);
/*!40000 ALTER TABLE `sponsorship_submissions` ENABLE KEYS */;

--
-- Table structure for table `submission_documents`
--

DROP TABLE IF EXISTS `submission_documents`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `submission_documents` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `submission_id` bigint unsigned NOT NULL,
  `uploaded_by` bigint unsigned NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `document_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'proposal',
  `file_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `original_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mime_type` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_size` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `submission_documents_submission_id_foreign` (`submission_id`),
  KEY `submission_documents_uploaded_by_foreign` (`uploaded_by`),
  CONSTRAINT `submission_documents_submission_id_foreign` FOREIGN KEY (`submission_id`) REFERENCES `sponsorship_submissions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `submission_documents_uploaded_by_foreign` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `submission_documents`
--

/*!40000 ALTER TABLE `submission_documents` DISABLE KEYS */;
INSERT INTO `submission_documents` VALUES (12,11,34,'Proposal Sponsorship','proposal','submissions/11/niQ3L4SgrUxw1aDICAZxo8wb4Gzg4CznTBtqE4ku.pptx','MISI_GUARD_Penjelasan_Karya.pptx','application/vnd.openxmlformats-officedocument.presentationml.presentation',52025,'2026-12-07 23:56:12','2026-12-07 23:56:12'),(13,11,34,'Dokumen Pendukung / Company Profile','supporting','submissions/11/nlWvE30ZgfEzHyQOy4nEyetYFEO1RGjH0Ajbzfnj.txt','shop2topup-backup-codes.txt','text/plain',228,'2026-12-07 23:56:12','2026-12-07 23:56:12');
/*!40000 ALTER TABLE `submission_documents` ENABLE KEYS */;

--
-- Table structure for table `system_settings`
--

DROP TABLE IF EXISTS `system_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `system_settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` text COLLATE utf8mb4_unicode_ci,
  `group` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'general',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `system_settings_key_unique` (`key`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `system_settings`
--

/*!40000 ALTER TABLE `system_settings` DISABLE KEYS */;
INSERT INTO `system_settings` VALUES (5,'platform_name','EVENTPARTNER','general','2026-12-07 23:42:47','2026-12-07 23:42:47'),(6,'contact_email','halo@eventpartner.id','contact','2026-12-07 23:42:47','2026-12-07 23:42:47'),(7,'contact_phone','+62 811 2345 6789','contact','2026-12-07 23:42:47','2026-12-07 23:42:47'),(8,'contact_address','Jl. Teknologi No. 123, Jakarta Selatan, 12345, Indonesia','contact','2026-12-07 23:42:47','2026-12-07 23:42:47'),(9,'require_event_approval','0','workflow','2026-12-07 23:42:47','2026-12-07 23:42:47');
/*!40000 ALTER TABLE `system_settings` ENABLE KEYS */;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','organizer','sponsor') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'sponsor',
  `phone` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `avatar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_role_index` (`role`),
  KEY `users_is_active_index` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=35 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (28,'Administrator EVENTPARTNER','admin@eventpartner.id','admin','+62 811 2345 6789',NULL,1,'2026-12-07 23:42:47','$2y$12$pqYc7GftfWT5Octo7/sfKOAMtqR/5oD6WcVSosQDipJHRIzyOdQNu',NULL,'2026-12-07 23:42:48','2026-12-07 23:42:48',NULL),(29,'Andi Pratama','organizer@techasia.id','organizer','+62 812 8899 1122',NULL,1,'2026-12-07 23:42:48','$2y$12$UFpI4a2TS2e.ri7FB3.7PujzltF0/Ns15f7AUzvqQ6pgUZ4CLAfMu',NULL,'2026-12-07 23:42:48','2026-12-07 23:42:48',NULL),(30,'Siti Rahmawati','organizer@marketeers.id','organizer','+62 813 7766 5544',NULL,1,'2026-12-07 23:42:48','$2y$12$iqWD8oMkCx/omBLc6fJFWeOqlp2nQ79Qjr5sdtLWG/Y0o4Rj/kK4S',NULL,'2026-12-07 23:42:48','2026-12-07 23:42:48',NULL),(31,'Anita Wijaya','sponsor@gotech.id','sponsor','+62 811 9988 7766',NULL,1,'2026-12-07 23:42:48','$2y$12$Ve5rFEaMDPZc6fg.fEDr4.o42ORaFlUyLtR84utFNo3n/j5reTQRa',NULL,'2026-12-07 23:42:49','2026-12-07 23:42:49',NULL),(32,'Demo Admin EVENTPARTNER','admin@eventpartner.test','admin','+62 811 1000 0001',NULL,1,'2026-12-07 23:42:49','$2y$12$.jVWkBPa4tzu4uL05obzMOe14ImJf.wAAAHKjFE6jVzjn5JVif2fC',NULL,'2026-12-07 23:42:49','2026-12-07 23:42:49',NULL),(33,'Demo Organizer','organizer@eventpartner.test','organizer','+62 812 2000 0002',NULL,1,'2026-12-07 23:42:49','$2y$12$lPr14y6j1sFuVAssoc12a.lkFpzktnIVBlybosC79Zt9rCPBWnizm',NULL,'2026-12-07 23:42:50','2026-12-07 23:42:50',NULL),(34,'Demo Sponsor','sponsor@eventpartner.test','sponsor','+62 813 3000 0003',NULL,1,'2026-12-07 23:42:50','$2y$12$RuEbfle7fNsKvnbrvrMV3eX1QKvGplYYnJg/nZNtENNmYoYpq8gUC',NULL,'2026-12-07 23:42:50','2026-12-07 23:42:50',NULL);
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-08 14:17:54

SET FOREIGN_KEY_CHECKS = 1;
-- END OF EVENTPARTNER FULL DUMP
