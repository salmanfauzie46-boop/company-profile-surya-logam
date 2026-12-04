-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.0.30 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.1.0.6537
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for db_surya_logam
CREATE DATABASE IF NOT EXISTS `db_surya_logam` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `db_surya_logam`;

-- Dumping structure for table db_surya_logam.articles
CREATE TABLE IF NOT EXISTS `articles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `articles_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_surya_logam.articles: ~3 rows (approximately)
INSERT INTO `articles` (`id`, `title`, `slug`, `content`, `image`, `created_at`, `updated_at`) VALUES
	(1, 'Mengenal Perbedaan Stainless Steel 201 dan 304', 'mengenal-perbedaan-stainless-steel-201-dan-304', 'Stainless steel 304 memiliki kandungan nikel lebih tinggi dibanding 201, sehingga ketahanan korosinya lebih baik.\n\nGrade 201 lebih ekonomis dan cocok untuk pemakaian dalam ruangan yang kering. Grade 304 lebih sesuai untuk area lembap dan peralatan makanan.', 'assets/img/plat.jpg', '2026-12-04 08:28:45', '2026-12-04 08:28:45'),
	(2, 'Tips Memilih Pipa untuk Kebutuhan Proyek', 'tips-memilih-pipa-untuk-kebutuhan-proyek', 'Sebelum memesan pipa, tentukan fluida yang dialirkan, tekanan kerja, suhu, dan lingkungan pemasangan.\n\nSesuaikan juga ukuran, ketebalan (schedule), dan jenis sambungan dengan gambar teknik proyek.', 'assets/img/pipa-baja.jpg', '2026-12-04 08:28:45', '2026-12-04 08:28:45'),
	(3, 'Pentingnya Quality Control Sebelum Pengiriman', 'pentingnya-quality-control-sebelum-pengiriman', 'Kami menerapkan quality control atas barang yang masuk maupun keluar gudang sebelum pengiriman ke alamat customer.\n\nPemeriksaan mencakup kesesuaian jenis, ukuran, jumlah, dan kondisi fisik material.', 'assets/img/gudang.jpg', '2026-12-04 08:28:45', '2026-12-04 08:28:45');

-- Dumping structure for table db_surya_logam.cache
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_surya_logam.cache: ~0 rows (approximately)

-- Dumping structure for table db_surya_logam.cache_locks
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_surya_logam.cache_locks: ~0 rows (approximately)

-- Dumping structure for table db_surya_logam.company_profiles
CREATE TABLE IF NOT EXISTS `company_profiles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tagline` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `about` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `vision` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `mission` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `founded_year` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `website` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nib` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sppkp` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_surya_logam.company_profiles: ~0 rows (approximately)
INSERT INTO `company_profiles` (`id`, `name`, `tagline`, `about`, `vision`, `mission`, `founded_year`, `address`, `phone`, `website`, `nib`, `sppkp`, `created_at`, `updated_at`) VALUES
	(1, 'PT. Surya Logam Universal', 'Supplier Logam dan Baja untuk Industri Indonesia', 'PT. Surya Logam Universal adalah mitra terpercaya dan penyedia utama (supplier) berbagai macam produk logam dan baja berkualitas tinggi untuk kebutuhan industri, manufaktur, konstruksi, dan infrastruktur di Indonesia.\n\nDidirikan pada tahun 2014, kami telah mendedikasikan diri selama lebih dari satu dekade untuk menyediakan material logistik yang tangguh, presisi, dan sesuai dengan standar industri. Kami memahami bahwa material berkualitas adalah fondasi utama dari setiap proyek yang sukses. Oleh karena itu, PT. Surya Logam Universal hadir untuk memberikan solusi material terbaik dengan layanan yang andal dan kompetitif.', 'Menjadi perusahaan terdepan dalam penyediaan produk stainless steel di Indonesia dengan fokus pada inovasi, kualitas, dan layanan pelanggan yang unggul.', 'Menyediakan produk stainless steel berkualitas tinggi yang memenuhi standar internasional.\nMembangun hubungan jangka panjang dengan pelanggan melalui layanan yang responsif dan terpercaya.\nBerkontribusi pada pengembangan industri stainless steel di Indonesia.', '2014', 'Jl. Komp. Pergudangan Nusa Indah Blok B No. 62, RT.003/RW.003, Jurumudi, Kec. Benda, Kota Tangerang, Banten 15124', '0811-9007-2002', 'www.suryalogam.com', '8120212012692', 'S-34PKP/WPJ.05/KP.0303/2014', '2026-12-04 08:28:45', '2026-12-04 08:28:45');

-- Dumping structure for table db_surya_logam.failed_jobs
CREATE TABLE IF NOT EXISTS `failed_jobs` (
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

-- Dumping data for table db_surya_logam.failed_jobs: ~0 rows (approximately)

-- Dumping structure for table db_surya_logam.galleries
CREATE TABLE IF NOT EXISTS `galleries` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_surya_logam.galleries: ~8 rows (approximately)
INSERT INTO `galleries` (`id`, `title`, `image`, `created_at`, `updated_at`) VALUES
	(1, 'Gudang Penyimpanan', 'assets/img/gudang.jpg', '2026-12-04 08:28:45', '2026-12-04 08:28:45'),
	(2, 'Siku Aluminium', 'assets/img/siku.jpg', '2026-12-04 08:28:45', '2026-12-04 08:28:45'),
	(3, 'Flange Stainless', 'assets/img/flange.jpg', '2026-12-04 08:28:45', '2026-12-04 08:28:45'),
	(4, 'Fitting Pipa', 'assets/img/fitting.jpg', '2026-12-04 08:28:45', '2026-12-04 08:28:45'),
	(5, 'Hollow', 'assets/img/hollow.jpg', '2026-12-04 08:28:45', '2026-12-04 08:28:45'),
	(6, 'Flange', 'assets/img/flange-2.jpg', '2026-12-04 08:28:45', '2026-12-04 08:28:45'),
	(7, 'Pipa Baja', 'assets/img/pipa-baja.jpg', '2026-12-04 08:28:45', '2026-12-04 08:28:45'),
	(8, 'Pipa Stainless', 'assets/img/pipa-stainless.jpg', '2026-12-04 08:28:45', '2026-12-04 08:28:45');

-- Dumping structure for table db_surya_logam.jobs
CREATE TABLE IF NOT EXISTS `jobs` (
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

-- Dumping data for table db_surya_logam.jobs: ~0 rows (approximately)

-- Dumping structure for table db_surya_logam.job_batches
CREATE TABLE IF NOT EXISTS `job_batches` (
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

-- Dumping data for table db_surya_logam.job_batches: ~0 rows (approximately)

-- Dumping structure for table db_surya_logam.migrations
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_surya_logam.migrations: ~0 rows (approximately)
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
	(1, '0001_01_01_000000_create_users_table', 1),
	(2, '0001_01_01_000001_create_cache_table', 1),
	(3, '0001_01_01_000002_create_jobs_table', 1),
	(4, '2026_12_04_000001_create_company_profiles_table', 1),
	(5, '2026_12_04_000002_create_products_table', 1),
	(6, '2026_12_04_000003_create_articles_table', 1),
	(7, '2026_12_04_000004_create_galleries_table', 1);

-- Dumping structure for table db_surya_logam.password_reset_tokens
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_surya_logam.password_reset_tokens: ~0 rows (approximately)

-- Dumping structure for table db_surya_logam.products
CREATE TABLE IF NOT EXISTS `products` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `items` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `products_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_surya_logam.products: ~9 rows (approximately)
INSERT INTO `products` (`id`, `name`, `slug`, `description`, `items`, `image`, `created_at`, `updated_at`) VALUES
	(1, 'Aluminium', 'aluminium', 'Profil, pipa, dan plat aluminium yang ringan dan tahan korosi.', 'Hollow\nPipa\nPlat Strip\nSiku\nPlat Bordes\nRound Bar\nSquare Bar\nPlat 1100, 5052, 5083, 6061, 7075\nKawat Lunak', 'assets/img/siku.jpg', '2026-12-04 08:28:45', '2026-12-04 08:28:45'),
	(2, 'Stainless Steel', 'stainless-steel', 'Plat, batang, pipa, dan fitting stainless steel berbagai grade.', 'Plat SS 201, 304, 316L, 310S, 410\nPlat Bordes SS 201, 304\nPlat Lubang SS 201, 304\nRound Bar SS 201, 304, 316L, 310S\nHexa Bar 201, 304\nSquare Bar 201, 304\nUNP Bendingan dan Non Bendingan SS 304, 316\nSiku SS 201, 304, 316L\nPlat Strip SS 201, 304\nPipa Schedule SS, Fittings dan Flange 304/304L, 316/316L, 310S\nPipa Sanitary SS, Fittings dan Valve 304/304L, 316/316L\nPipa Ornamen SS 201, 304\nPipa Tubing SS 304/304L, 316/316L', 'assets/img/pipa-stainless.jpg', '2026-12-04 08:28:45', '2026-12-04 08:28:45'),
	(3, 'Kuningan', 'kuningan', 'Batang kuningan berbagai penampang.', 'Round Bar (AS Bulat)\nHexa Bar (AS Segi Enam)\nFlat Bar (Plat Strip)\nSquare Bar (AS Kotak)', NULL, '2026-12-04 08:28:45', '2026-12-04 08:28:45'),
	(4, 'Round Bar Baja', 'round-bar-baja', 'Baja batang bulat untuk permesinan dan manufaktur.', 'S45C\nSCM 440\nAISI 4340\nST41', NULL, '2026-12-04 08:28:45', '2026-12-04 08:28:45'),
	(5, 'Bronze', 'bronze', 'Material bronze untuk komponen industri.', 'Bronze LG2\nAluminium Bronze AB2', NULL, '2026-12-04 08:28:45', '2026-12-04 08:28:45'),
	(6, 'Tembaga', 'tembaga', 'Batang dan strip tembaga.', 'Round Bar\nBush Bar (Plat Strip)\nSquare Bar (AS Kotak)', NULL, '2026-12-04 08:28:45', '2026-12-04 08:28:45'),
	(7, 'Galvanis', 'galvanis', 'Pipa, sambungan, dan plat berlapis galvanis.', 'Pipa\nFittings\nFlange\nPlat Galvanis Lokfom', 'assets/img/fitting.jpg', '2026-12-04 08:28:45', '2026-12-04 08:28:45'),
	(8, 'Carbon Steel / Black Steel', 'carbon-steel-black-steel', 'Pipa dan sambungan baja karbon.', 'Pipa\nFittings\nFlange', 'assets/img/pipa-baja.jpg', '2026-12-04 08:28:45', '2026-12-04 08:28:45'),
	(9, 'CuCrZr', 'cucrzr', 'Paduan tembaga, kromium, dan zirkonium.', 'Round Bar\nPlat', NULL, '2026-12-04 08:28:45', '2026-12-04 08:28:45');

-- Dumping structure for table db_surya_logam.sessions
CREATE TABLE IF NOT EXISTS `sessions` (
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

-- Dumping data for table db_surya_logam.sessions: ~0 rows (approximately)

-- Dumping structure for table db_surya_logam.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_surya_logam.users: ~0 rows (approximately)
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
	(1, 'Administrator', 'admin@suryalogam.com', NULL, '$2y$12$wyiYL7g/p3CF14nxtHNMq.pOQ7Ibw3pRakd4dszBRZ2YyIQ.a6f7i', NULL, '2026-12-04 08:28:45', '2026-12-04 08:28:45');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
