-- MySQL dump 10.13  Distrib 8.0.30, for Win64 (x86_64)
--
-- Host: localhost    Database: techstore
-- ------------------------------------------------------
-- Server version	8.0.30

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
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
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
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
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
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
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

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;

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
  `attempts` tinyint unsigned NOT NULL,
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

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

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
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_01_01_000001_add_fields_to_users_table',1),(5,'2026_01_01_000002_create_products_table',1),(6,'2026_01_01_000003_create_orders_table',1),(7,'2026_12_15_165439_create_personal_access_tokens_table',2);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `orders` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `product_id` bigint unsigned NOT NULL,
  `quantity` int NOT NULL,
  `total` int NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PENDING',
  `payment_url` text COLLATE utf8mb4_unicode_ci,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `orders_user_id_foreign` (`user_id`),
  KEY `orders_product_id_foreign` (`product_id`),
  CONSTRAINT `orders_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
INSERT INTO `orders` VALUES (1,2,1,1,1499000,'PAID','https://wa.me/6281234567890?text=Halo%20Admin%20TechStore%2C%20saya%20ingin%20mengonfirmasi%20pesanan%3A%0A%0A%2AOrder%20ID%3A%2A%20%23ORD-0001%0A%2ANama%3A%2A%20Dimas%20Pratama%0A%2AProduk%3A%2A%20Keychron%20K2%20Pro%20Wireless%20Mechanical%20Keyboard%0A%2AJumlah%3A%2A%201%20unit%0A%2ATotal%20Harga%3A%2A%20Rp%201.499.000%0A%2AAlamat%3A%2A%20Jl.%20Soekarno%20Hatta%2C%20No.%2012A%2C%20Semarang%0A%0AMohon%20informasi%20rekening%20untuk%20pembayaran.%20Terima%20kasih%21',NULL,'2026-12-02 12:39:18','2026-12-02 12:39:18'),(2,2,2,2,3098000,'PENDING','https://wa.me/6281234567890?text=Halo%20Admin%20TechStore%2C%20saya%20ingin%20mengonfirmasi%20pesanan%3A%0A%0A%2AOrder%20ID%3A%2A%20%23ORD-0002%0A%2ANama%3A%2A%20Dimas%20Pratama%0A%2AProduk%3A%2A%20Logitech%20MX%20Master%203S%20Wireless%20Mouse%0A%2AJumlah%3A%2A%202%20unit%0A%2ATotal%20Harga%3A%2A%20Rp%203.098.000%0A%2AAlamat%3A%2A%20Jl.%20Soekarno%20Hatta%2C%20No.%2012A%2C%20Semarang%0A%0AMohon%20informasi%20rekening%20untuk%20pembayaran.%20Terima%20kasih%21',NULL,'2026-12-02 12:39:18','2026-12-02 12:39:18'),(3,3,1,1,1499000,'PAID','https://wa.me/628983553660?text=Halo%20Admin%20TechStore%2C%20saya%20ingin%20mengonfirmasi%20pesanan%3A%0A%0A%2AOrder%20ID%3A%2A%20%23ORD-0003%0A%2ANama%3A%2A%20Firman%20kurniawan%0A%2AProduk%3A%2A%20Keychron%20K2%20Pro%20Wireless%20Mechanical%20Keyboard%0A%2AJumlah%3A%2A%201%20unit%0A%2ATotal%20Harga%3A%2A%20Rp%201.499.000%0A%2AAlamat%3A%2A%20KP.%20KEDUNG%20DS.%20PLAMONGANSARI%20PEDURUNGAN%20SEMARANG%20RT.%20003%2F%20RW.%20012%2C%20Kota%20Semarang%0A%0AMohon%20informasi%20rekening%20untuk%20pembayaran.%20Terima%20kasih%21',NULL,'2026-12-02 13:41:01','2026-12-02 13:44:47'),(4,3,11,2,1398000,'PAID','https://wa.me/628983553660?text=Halo%20Admin%20TechStore%2C%20saya%20ingin%20mengonfirmasi%20pesanan%3A%0A%0A%2AOrder%20ID%3A%2A%20%23ORD-0004%0A%2ANama%3A%2A%20Firman%20Kurniawan%0A%2AProduk%3A%2A%20Anker%20735%20Nano%20II%2065W%203-Port%20GaN%20Charger%0A%2AJumlah%3A%2A%202%20unit%0A%2ATotal%20Harga%3A%2A%20Rp%201.398.000%0A%2AAlamat%3A%2A%20KP.%20KEDUNG%20DS.%20PLAMONGANSARI%20PEDURUNGAN%20SEMARANG%20RT.%20003%2F%20RW.%20012%2C%20No.%2012%2C%20Kota%20Semarang%0A%0AMohon%20informasi%20rekening%20untuk%20pembayaran.%20Terima%20kasih%21',NULL,'2026-12-04 09:56:13','2026-12-04 12:17:22'),(5,3,12,1,999000,'SHIPPED','https://wa.me/628983553660?text=Halo%20Admin%20TechStore%2C%20saya%20ingin%20mengonfirmasi%20pesanan%3A%0A%0A%2AOrder%20ID%3A%2A%20%23ORD-0005%0A%2ANama%3A%2A%20Firman%20Kurniawan%0A%2AProduk%3A%2A%20Soundcore%20by%20Anker%20Liberty%204%20NC%20ANC%20TWS%0A%2AJumlah%3A%2A%201%20unit%0A%2ATotal%20Harga%3A%2A%20Rp%20999.000%0A%2AAlamat%3A%2A%20KP.%20KEDUNG%20DS.%20PLAMONGANSARI%20PEDURUNGAN%20SEMARANG%20RT.%20003%2F%20RW.%20012%2C%20No.%2014%2C%20Kota%20Semarang%0A%0AMohon%20informasi%20rekening%20untuk%20pembayaran.%20Terima%20kasih%21',NULL,'2026-12-06 02:23:36','2026-12-06 02:39:37'),(6,3,12,1,999000,'PENDING','https://wa.me/628983553660?text=Halo%20Admin%20TechStore%2C%20saya%20ingin%20mengonfirmasi%20pesanan%3A%0A%0A%2AOrder%20ID%3A%2A%20%23ORD-0006%0A%2ANama%3A%2A%20Firman%20Kurniawan%0A%2AProduk%3A%2A%20Soundcore%20by%20Anker%20Liberty%204%20NC%20ANC%20TWS%0A%2AJumlah%3A%2A%201%20unit%0A%2ATotal%20Harga%3A%2A%20Rp%20999.000%0A%2AAlamat%3A%2A%20KP.%20KEDUNG%20DS.%20PLAMONGANSARI%20PEDURUNGAN%20SEMARANG%20RT.%20003%2F%20RW.%20012%2C%20No.%2014%2C%20Kota%20Semarang%0A%0AMohon%20informasi%20rekening%20untuk%20pembayaran.%20Terima%20kasih%21',NULL,'2026-12-06 04:13:48','2026-12-06 04:13:48'),(7,4,7,1,3199000,'PENDING','https://wa.me/628983553660?text=Halo%20Admin%20TechStore%2C%20saya%20ingin%20mengonfirmasi%20pesanan%3A%0A%0A%2AOrder%20ID%3A%2A%20%23ORD-0007%0A%2ANama%3A%2A%20Hasan%20Najib%20Novantoni%0A%2AProduk%3A%2A%20Logitech%20Brio%204K%20Ultra%20HD%20Pro%20Webcam%0A%2AJumlah%3A%2A%201%20unit%0A%2ATotal%20Harga%3A%2A%20Rp%203.199.000%0A%2AAlamat%3A%2A%20Jl%20Kedungmundu%2C%20No.%2013%2C%20Kota%20Semarang%0A%0AMohon%20informasi%20rekening%20untuk%20pembayaran.%20Terima%20kasih%21',NULL,'2026-12-06 04:16:13','2026-12-06 04:16:13');
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;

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

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `personal_access_tokens`
--

DROP TABLE IF EXISTS `personal_access_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `personal_access_tokens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint unsigned NOT NULL,
  `name` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  KEY `personal_access_tokens_expires_at_index` (`expires_at`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `personal_access_tokens`
--

LOCK TABLES `personal_access_tokens` WRITE;
/*!40000 ALTER TABLE `personal_access_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `personal_access_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `products` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `product_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `specifications` text COLLATE utf8mb4_unicode_ci,
  `price` int NOT NULL,
  `stock` int NOT NULL DEFAULT '0',
  `category` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `picture_path` text COLLATE utf8mb4_unicode_ci,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES (1,'Keychron K2 Pro QMK/VIA Wireless Mechanical Keyboard','Keyboard mekanikal 75% (84 tombol) yang mendukung pemetaan ulang tombol lewat QMK/VIA. Menggunakan keycaps PBT double-shot profil OSA, stabilizer screw-in pada PCB, serta lapisan peredam suara dan bantalan silikon di bagian dalam bodi.','Layout: 75% Compact (84 tombol + baris F-Row)\nKonektivitas: Bluetooth 5.1 (hingga 3 perangkat) & USB-C Wired\nSwitch: Keychron K Pro Red Linear (Hot-Swappable 3/5-pin)\nKeycaps: Double-shot PBT profil OSA (South-facing LED)\nBaterai: 4000 mAh Li-Polymer (hingga 100 jam backlight aktif)\nKompatibilitas: macOS, Windows, Linux',1899000,14,'Keyboard','images/products/keychron-k2-pro.jpg',NULL,'2026-12-02 05:39:18','2026-12-03 06:56:29'),(2,'Logitech MX Master 3S Wireless Performance Mouse','Mouse wireless ergonomis berwarna Graphite dengan sensor Darkfield 8000 DPI yang tetap melacak di atas permukaan kaca minimal 4 mm. Dilengkapi klik senyap Quiet Clicks, roda gulir elektromagnetik MagSpeed, dan thumbwheel horizontal.','Sensor: Darkfield High Precision 200 – 8000 DPI\nScroll Wheel: MagSpeed Electromagnetic (hingga 1000 baris/detik)\nTombol: 7 tombol (Quiet Clicks 90% lebih senyap + Thumbwheel)\nKonektivitas: Bluetooth Low Energy & Logi Bolt USB Receiver\nBaterai: Li-Po 500 mAh USB-C (hingga 70 hari, 1 menit cas = 3 jam)\nBerat: 141 gram',1549000,18,'Mouse','images/products/logitech-mx-master-3s.png',NULL,'2026-12-02 05:39:18','2026-12-03 06:56:29'),(3,'UGREEN Nexode 100W GaN 4-Port Fast Charger','Adaptor pengisi daya 4 port berteknologi GaN II dengan output total hingga 100W. Cukup untuk mengisi MacBook Pro 14 inci atau laptop USB-C bersamaan dengan tablet dan ponsel, dilengkapi pemantau suhu Thermal Guard.','Total Output: 100W Max (Smart Power Distribution)\nPort: 3x USB-C PD 3.0 + 1x USB-A QC 3.0\nOutput 1 Port: USB-C1/C2 hingga 100W\nProtokol: PD 3.0, PPS, QC 4+, Samsung SFC 45W, SCP\nInput: 100-240V ~ 50/60Hz 2.5A Max\nKeamanan: Thermal Guard + proteksi arus pendek & tegangan berlebih',649000,22,'Charger','images/products/ugreen-nexode-100w.webp',NULL,'2026-12-02 05:39:18','2026-12-03 06:56:29'),(4,'Sony WF-1000XM5 Truly Wireless Noise Cancelling TWS','Earbuds TWS dengan prosesor ganda Integrated Processor V2 dan QN2e serta 3 mikrofon di tiap sisi untuk peredaman bising aktif yang akurat. Menggunakan Dynamic Driver X 8,4 mm, mendukung codec LDAC, dan multipoint Bluetooth 5.3.','Driver: 8,4 mm Dynamic Driver X\nProsesor: Integrated Processor V2 + HD Noise Cancelling QN2e\nCodec Audio: SBC, AAC, LDAC, LC3 (Hi-Res Audio Wireless)\nBaterai: 8 jam ANC aktif + 16 jam casing (Qi Wireless Charging)\nKetahanan: Sertifikasi IPX4 tahan percikan air\nBerat: 5,9 gram per earbud / 39 gram casing',3599000,4,'TWS','images/products/sony-wf-1000xm5.png',NULL,'2026-12-02 05:39:18','2026-12-03 06:56:29'),(5,'Anker 555 USB-C Hub (8-in-1) 10Gbps PD','Hub ekspansi USB-C berbodi aluminium untuk laptop dengan port terbatas. Menyediakan output monitor HDMI 4K 60Hz, port LAN Gigabit Ethernet, pembaca kartu SD/microSD, transfer data 10 Gbps, dan pass-through daya 85W.','Model: Anker 555 (A8383) 8-in-1 USB-C Hub\nOutput Video: 1x HDMI hingga 4K @ 60Hz (DP 1.4)\nPower Delivery: USB-C PD Input 100W (hingga 85W ke laptop)\nTransfer Data: 2x USB-A 3.2 Gen 2 (10 Gbps) + 1x USB-C 10 Gbps\nJaringan & Media: 1x RJ45 Gigabit Ethernet + Slot SD & microSD\nKompatibilitas: macOS, Windows, iPadOS (USB-C DP Alt Mode)',1099000,16,'USB Hub','images/products/anker-555-usb-c-hub.png',NULL,'2026-12-02 05:39:18','2026-12-03 06:56:29'),(6,'HyperX Cloud III Wired Gaming Headset','Headset berkabel berkerangka aluminium dengan driver miring 53 mm dan bantalan memory foam yang tetap nyaman dipakai berjam-jam. Dilengkapi mikrofon 10 mm lepas-pasang dengan indikator lampu mute serta adaptor USB-C dan USB-A.','Driver: 53 mm Angled Dynamic Neodymium\nSpatial Audio: DTS Headphone:X (aktivasi permanen via PC)\nMikrofon: Detachable 10 mm Noise-Cancelling + LED Mute\nKonektivitas: Jack 3,5 mm + Dongle USB-C & USB-A\nMaterial: Rangka full aluminum + bantalan memory foam\nKompatibilitas: PC, Mac, PS5, Xbox Series X|S, Switch, Mobile',1199000,11,'Headset','images/products/hyperx-cloud-iii.jpg',NULL,'2026-12-02 05:39:18','2026-12-03 06:56:29'),(7,'Logitech Brio 4K Ultra HD Pro Webcam','Webcam 4K Ultra HD dengan teknologi RightLight 3 dan HDR untuk menjaga pencahayaan wajah tetap jelas meski membelakangi jendela. Mendukung sudut pandang yang bisa dipilih, sensor inframerah Windows Hello, dan penutup lensa fisik.','Resolusi: 4K Ultra HD @ 30 fps / 1080p @ 60 fps / 720p @ 90 fps\nTeknologi Cahaya: RightLight 3 dengan HDR otomatis\nSudut Pandang (dFoV): 65°, 78°, dan 90° (dapat diatur)\nZoom: 5x Digital HD Zoom\nMikrofon: Dual omni-directional terintegrasi dengan noise reduction\nFitur Keamanan: Privacy shutter fisik & sensor IR Windows Hello',3199000,4,'Webcam','images/products/logitech-brio-4k.png',NULL,'2026-12-02 05:39:18','2026-12-06 04:16:13'),(8,'UGREEN LP451 Foldable Aluminum Laptop Stand','Stand laptop lipat berbahan paduan aluminium kokoh dengan bantalan silikon anti-selip di seluruh titik kontak. Membantu menaikkan layar laptop sejajar mata dengan 5 tingkat ketinggian sekaligus melancarkan aliran udara di bawah bodi.','Model: UGREEN LP451 (40289)\nMaterial: Aluminum Alloy + bantalan silikon anti-selip\nUkuran Laptop: 13 inci hingga 17,3 inci (termasuk tablet)\nKapasitas Beban: Hingga 5 kg\nPenyesuaian: 5 tingkat ketinggian ergonomis\nKelengkapan: Desain lipat portabel + pouch penyimpanan',369000,28,'Aksesoris','images/products/ugreen-lp451-laptop-stand.webp',NULL,'2026-12-02 05:39:18','2026-12-03 06:56:29'),(9,'Logitech MX Keys Mini Wireless Illuminated Keyboard','Keyboard wireless ringkas tanpa numpad dengan tombol cekung Perfect Stroke yang senyap dan stabil. Dilengkapi lampu latar otomatis yang menyala saat tangan mendekat serta Easy-Switch untuk berpindah antar 3 perangkat.','Layout: Compact Minimalist (Graphite, US-Intl)\nKonektivitas: Bluetooth Low Energy (kompatibel Logi Bolt Receiver)\nBacklight: Smart Illumination otomatis dengan sensor jarak\nMulti-Device: Easy-Switch hingga 3 perangkat\nBaterai: Isi ulang USB-C (10 hari backlight aktif / 5 bulan nonaktif)\nKompatibilitas: Windows, macOS, Linux, ChromeOS, iPadOS, Android',1949000,9,'Keyboard','images/products/logitech-mx-keys-mini.png',NULL,'2026-12-03 06:56:29','2026-12-03 06:56:29'),(10,'Logitech G304 Lightspeed Wireless Gaming Mouse','Mouse gaming wireless ringan berbobot 99 gram dengan sensor optik HERO 12.000 DPI dan koneksi LIGHTSPEED 1 ms tanpa jeda. Menggunakan 1 baterai AA yang bertahan hingga 250 jam pemakaian di mode performa.','Sensor: HERO Optical 200 – 12.000 DPI\nKonektivitas: LIGHTSPEED Wireless USB Nano Receiver (1 ms / 1000 Hz)\nTombol: 6 tombol dapat diprogram lewat Logitech G HUB\nDaya: 1x baterai AA (hingga 250 jam mode Performance)\nDimensi: 116,6 x 62,15 x 38,2 mm\nBerat: 99 gram (termasuk baterai)',549000,24,'Mouse','images/products/logitech-g304-lightspeed.png',NULL,'2026-12-03 06:56:29','2026-12-03 06:56:29'),(11,'Anker 735 Nano II 65W 3-Port GaN Charger','Charger dinding ringkas 3 port berteknologi GaN II dengan output maksimal 65W pada satu port USB-C. Mudah dimasukkan ke tas kerja untuk menggantikan adaptor bawaan laptop, tablet, dan ponsel sekaligus.','Model: Anker 735 Charger (A2667) GaN II\nTotal Output: 65W Max\nPort: 2x USB-C PowerIQ 3.0 + 1x USB-A (22.5W Max)\nDistribusi 3 Port: USB-C1 40W + USB-C2 12W + USB-A 12W\nKeamanan: ActiveShield pemantau suhu otomatis\nKompatibilitas: MacBook Air/Pro, Dell XPS, iPad, iPhone, Android',699000,13,'Charger','images/products/anker-735-nano-ii-65w.png',NULL,'2026-12-03 06:56:29','2026-12-04 02:56:13'),(12,'Soundcore by Anker Liberty 4 NC ANC TWS','TWS harian dengan Adaptive ANC 2.0 yang menyesuaikan tingkat peredaman bising secara otomatis terhadap kondisi sekitar. Dibekali driver 11 mm berdukungan LDAC, 6 mikrofon untuk rapat online, serta total daya tahan baterai hingga 50 jam.','Peredam Bising: Adaptive ANC 2.0 (hingga 98,5% reduksi bising)\nDriver: 11 mm Custom Tuned Dynamic Driver\nCodec & Koneksi: Bluetooth 5.3, Multipoint, Hi-Res LDAC\nBaterai: Hingga 10 jam earbud / 50 jam total dengan casing\nPengisian: USB-C Fast Charging & Wireless Charging\nMikrofon: 6 mikrofon dengan peredam bising panggilan',999000,17,'TWS','images/products/soundcore-liberty-4-nc.png',NULL,'2026-12-03 06:56:29','2026-12-06 04:13:48'),(13,'Razer blade','mouse gaming',NULL,350000,10,'Mouse',NULL,NULL,'2026-12-14 11:17:35','2026-12-14 11:17:35');
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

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

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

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
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `house_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `roles` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'USER',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Admin TechStore','admin@techstore.test',NULL,'$2y$12$NC1WnQPrg.e2lfXmYX9IC.TKJ0u3m/.LvBRCgjcvoWHagTJratxYe','Jl. Pemuda No. 100','100','081234567890','Semarang','ADMIN',NULL,'2026-12-02 05:39:17','2026-12-02 05:39:17'),(2,'Dimas Pratama','dimas.pratama@example.com',NULL,'$2y$12$YWw9ALSNVL3AMCNeSSZFmOhdWvqsmv7MEpD1ddIhSDPzaFOjPbLbm','Jl. Soekarno Hatta','12A','081398765432','Semarang','USER',NULL,'2026-12-02 05:39:17','2026-12-02 05:39:17'),(3,'Firman Kurniawan','firmankurniawan609@gmail.com',NULL,'$2y$12$tH9G95USluimzXtuwg3OleS9vDDT1nhx3ImzvK2c.vqsm5eOSHP5m','KP. KEDUNG DS. PLAMONGANSARI PEDURUNGAN SEMARANG RT. 003/ RW. 012','14','08983553660','Kota Semarang','USER',NULL,'2026-12-02 06:41:01','2026-12-05 19:23:36'),(4,'Hasan Najib Novantoni','hasannajib1932@gmail.com',NULL,'$2y$12$KYQialguI7.JCvyHUAECtOkqVTD6ubTMK2dW9gasWCafpSJ1ohdH6','Jl Kedungmundu','13','089876677877','Kota Semarang','USER',NULL,'2026-12-06 04:16:13','2026-12-06 04:16:13');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'techstore'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-15 19:35:18
