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


-- Dumping database structure for sistem-pengaduan-ict
CREATE DATABASE IF NOT EXISTS `sistem-pengaduan-ict` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `sistem-pengaduan-ict`;

-- Dumping structure for table sistem-pengaduan-ict.cache
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table sistem-pengaduan-ict.cache: ~0 rows (approximately)
INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
	('dajlfkda|127.0.0.1', 'i:5;', 1770980271),
	('dajlfkda|127.0.0.1:timer', 'i:1770980271;', 1770980271),
	('fdsfsdf|127.0.0.1', 'i:1;', 1770988094),
	('fdsfsdf|127.0.0.1:timer', 'i:1770988094;', 1770988094),
	('fdsfsfdffdsfsd|127.0.0.1', 'i:5;', 1770988098),
	('fdsfsfdffdsfsd|127.0.0.1:timer', 'i:1770988098;', 1770988098),
	('fsdafsdf232|127.0.0.1', 'i:2;', 1770980624),
	('fsdafsdf232|127.0.0.1:timer', 'i:1770980624;', 1770980624),
	('tik|127.0.0.1', 'i:1;', 1770983498),
	('tik|127.0.0.1:timer', 'i:1770983498;', 1770983498),
	('tika|127.0.0.1', 'i:2;', 1770984497),
	('tika|127.0.0.1:timer', 'i:1770984497;', 1770984497),
	('username|127.0.0.1', 'i:1;', 1770983546),
	('username|127.0.0.1:timer', 'i:1770983546;', 1770983546);

-- Dumping structure for table sistem-pengaduan-ict.cache_locks
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table sistem-pengaduan-ict.cache_locks: ~0 rows (approximately)

-- Dumping structure for table sistem-pengaduan-ict.failed_jobs
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table sistem-pengaduan-ict.failed_jobs: ~0 rows (approximately)

-- Dumping structure for table sistem-pengaduan-ict.jobs
CREATE TABLE IF NOT EXISTS `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table sistem-pengaduan-ict.jobs: ~0 rows (approximately)

-- Dumping structure for table sistem-pengaduan-ict.job_batches
CREATE TABLE IF NOT EXISTS `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table sistem-pengaduan-ict.job_batches: ~0 rows (approximately)

-- Dumping structure for table sistem-pengaduan-ict.migrations
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table sistem-pengaduan-ict.migrations: ~5 rows (approximately)
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
	(1, '0001_01_01_000000_create_users_table', 1),
	(2, '0001_01_01_000001_create_cache_table', 1),
	(3, '0001_01_01_000002_create_jobs_table', 1),
	(4, '2025_10_11_080304_pengaduan', 1),
	(5, '2025_10_11_141651_role', 1),
	(6, '2026_02_13_171753_create_permission_tables', 2);

-- Dumping structure for table sistem-pengaduan-ict.model_has_permissions
CREATE TABLE IF NOT EXISTS `model_has_permissions` (
  `permission_id` bigint unsigned NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`),
  CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table sistem-pengaduan-ict.model_has_permissions: ~0 rows (approximately)

-- Dumping structure for table sistem-pengaduan-ict.model_has_roles
CREATE TABLE IF NOT EXISTS `model_has_roles` (
  `role_id` bigint unsigned NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`),
  CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table sistem-pengaduan-ict.model_has_roles: ~2 rows (approximately)
INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
	(1, 'App\\Models\\UserModel', 1),
	(2, 'App\\Models\\UserModel', 4),
	(3, 'App\\Models\\UserModel', 12),
	(3, 'App\\Models\\UserModel', 13),
	(2, 'App\\Models\\UserModel', 18);

-- Dumping structure for table sistem-pengaduan-ict.password_reset_tokens
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table sistem-pengaduan-ict.password_reset_tokens: ~0 rows (approximately)

-- Dumping structure for table sistem-pengaduan-ict.pengaduan
CREATE TABLE IF NOT EXISTS `pengaduan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `teknisi_id` int DEFAULT NULL COMMENT 'Teknisi yang bertugas menangani pengaduan',
  `subjek` varchar(255) NOT NULL,
  `kategori` varchar(255) NOT NULL,
  `nomor_urut` int NOT NULL DEFAULT '0',
  `keterangan` varchar(255) NOT NULL,
  `prioritas` enum('High','Medium','Low') NOT NULL,
  `status` enum('Request','Waiting','Proses','Done') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL DEFAULT 'Request',
  `keterangan_teknisi` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `foto` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `kode_pengaduan` varchar(255) DEFAULT NULL,
  `tanggal_selesai` timestamp NULL DEFAULT NULL,
  `ulasan` text,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=33 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table sistem-pengaduan-ict.pengaduan: ~5 rows (approximately)
INSERT INTO `pengaduan` (`id`, `user_id`, `teknisi_id`, `subjek`, `kategori`, `nomor_urut`, `keterangan`, `prioritas`, `status`, `keterangan_teknisi`, `foto`, `kode_pengaduan`, `tanggal_selesai`, `ulasan`, `created_at`, `updated_at`, `deleted_at`) VALUES
	(28, 12, 3, 'Jaringan', 'Software', 1, 'fdfd', 'Medium', 'Done', 'Selesai', NULL, 'ICT-100126-SOFT-M- ', '2026-01-10 09:32:36', NULL, '2026-01-10 09:30:56', '2026-02-13 12:46:29', NULL),
	(29, 12, 4, 'Jaringan', 'Jaringan', 1, 'fdfd', 'Medium', 'Done', 'Selesai', NULL, 'ICT-100126-SOFT-M- ', '2026-01-10 09:32:36', NULL, '2026-01-10 09:30:56', '2026-01-10 09:32:36', NULL),
	(30, 15, 4, 'software rusak', 'Software', 2, 'word crash', 'Medium', 'Done', 'aman', NULL, 'ICT-110126-SOFT-M- ', '2026-01-30 17:45:04', NULL, '2026-01-11 13:42:27', '2026-01-30 17:45:04', NULL),
	(31, 13, 4, 'Jaringan', 'Jaringan', 2, 'KJFKDJ', 'Medium', 'Done', 'Terkendali', NULL, 'ICT-310126-JAR-M- ', '2026-01-30 17:42:47', 'Kinerja yang bagus', '2026-01-30 17:42:10', '2026-02-13 12:59:14', NULL),
	(32, 13, 16, 'Jaringan', 'Software', 3, 'Tolong saya', 'Medium', 'Request', NULL, NULL, 'ICT-130226-SOFT-M- ', NULL, NULL, '2026-02-13 12:19:27', '2026-02-13 12:45:29', NULL);

-- Dumping structure for table sistem-pengaduan-ict.permissions
CREATE TABLE IF NOT EXISTS `permissions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table sistem-pengaduan-ict.permissions: ~0 rows (approximately)

-- Dumping structure for table sistem-pengaduan-ict.role
CREATE TABLE IF NOT EXISTS `role` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `role` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table sistem-pengaduan-ict.role: ~3 rows (approximately)
INSERT INTO `role` (`id`, `role`) VALUES
	(1, 'Admin'),
	(2, 'User'),
	(3, 'Teknisi');

-- Dumping structure for table sistem-pengaduan-ict.roles
CREATE TABLE IF NOT EXISTS `roles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table sistem-pengaduan-ict.roles: ~3 rows (approximately)
INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
	(1, 'admin', 'web', '2026-02-13 10:21:23', '2026-02-13 10:21:23'),
	(2, 'teknisi', 'web', '2026-02-13 10:21:23', '2026-02-13 10:21:23'),
	(3, 'user', 'web', '2026-02-13 10:21:23', '2026-02-13 10:21:23');

-- Dumping structure for table sistem-pengaduan-ict.role_has_permissions
CREATE TABLE IF NOT EXISTS `role_has_permissions` (
  `permission_id` bigint unsigned NOT NULL,
  `role_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`role_id`),
  KEY `role_has_permissions_role_id_foreign` (`role_id`),
  CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table sistem-pengaduan-ict.role_has_permissions: ~0 rows (approximately)

-- Dumping structure for table sistem-pengaduan-ict.sessions
CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text,
  `payload` longtext NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table sistem-pengaduan-ict.sessions: ~4 rows (approximately)
INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
	('06OzwMe2mhAtAXzyB7GahR2XXx3jkJ7uhOEkYfxg', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', 'YTo0OntzOjk6Il9wcmV2aW91cyI7YToxOntzOjM6InVybCI7czozNzoiaHR0cDovL2xvY2FsaG9zdDo4MDAwL2FkbWluL2Rhc2hib2FyZCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NjoiX3Rva2VuIjtzOjQwOiJjcldCSUVmbFB4SExROFpEaERpUUlYOTdXTjd6TDhRUWJZRElkYXRjIjtzOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO30=', 1770981449),
	('82dmhwfsIs0wrYVNYrwrNgIcLIo19wGDUloaXGv5', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', 'YTo0OntzOjk6Il9wcmV2aW91cyI7YToxOntzOjM6InVybCI7czozNzoiaHR0cDovL2xvY2FsaG9zdDo4MDAwL2FkbWluL2Rhc2hib2FyZCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NjoiX3Rva2VuIjtzOjQwOiJsSFR4alJRY3ZwQ2NKVVlWZTJUQ2hXbXk4WWpPSmZVbEtpZ01EdFBHIjtzOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO30=', 1770981457),
	('8P3skBcvIFx6zO7TZCHP7Fep3vyzBGy4PhQvjWRk', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiajVPbG84TmlkbnN2NWVKVjBZU2txN1cwRUp2NmdtOWVIYnRLUzhQViI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1770988381),
	('d7k5LS4lBb8R6MWGXLFWonhlTttkhfVIXudMZtOg', 4, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', 'YTo0OntzOjk6Il9wcmV2aW91cyI7YToxOntzOjM6InVybCI7czozOToiaHR0cDovL2xvY2FsaG9zdDo4MDAwL3Rla25pc2kvZGFzaGJvYXJkIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo2OiJfdG9rZW4iO3M6NDA6IjNZRWJOMzJnbFdmNVQ4NTVrVXVTRzdLYlp6SmNxc0F2elFQaUpzMWgiO3M6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjQ7fQ==', 1770981979),
	('GCDDZpOGDtWCfeAkhG3z4lrWCnYLbw5VZIqoBtQW', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', 'YTo0OntzOjk6Il9wcmV2aW91cyI7YToxOntzOjM6InVybCI7czoyMToiaHR0cDovL2xvY2FsaG9zdDo4MDAwIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo2OiJfdG9rZW4iO3M6NDA6InJrek1uZG9jMzh6NDk1bUFDNlRXQTljb1NyMzVIek1PbVg5VHp6YzkiO3M6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7fQ==', 1770983088),
	('kM2J8bq7XHpZecl1eLmpgiFtJabpX2Zzm4gbSiHQ', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', 'YTo0OntzOjk6Il9wcmV2aW91cyI7YToxOntzOjM6InVybCI7czozNzoiaHR0cDovL2xvY2FsaG9zdDo4MDAwL2FkbWluL2Rhc2hib2FyZCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NjoiX3Rva2VuIjtzOjQwOiJiZmQ3aEc1Y2t1elBDaUxoUmpjbzh3VmVMdGszVEdSb0FjRk5TOTZJIjtzOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO30=', 1770981969),
	('NgfLcRZ3zir2lI0BO7u0TDY1yBSoOCnZGjAmWXCF', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiSEZ5aW5LNHM3U3BkTGxFTjJKU1JuZjl4SU93UUxrcmwxT3RNN290eSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9kYXNoYm9hcmQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO30=', 1770983078),
	('PLK3h7e2UsPfnB9QNjgZ7pjqvnOrB5Bf8IqGn1ix', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', 'YTo0OntzOjk6Il9wcmV2aW91cyI7YToxOntzOjM6InVybCI7czozNzoiaHR0cDovL2xvY2FsaG9zdDo4MDAwL2FkbWluL2Rhc2hib2FyZCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NjoiX3Rva2VuIjtzOjQwOiJGbGlYb2FBeUJxQXN5TGdUZmZLYVBNVWJ3aUs4R2NXeTJVNWJKb0RZIjtzOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO30=', 1770981557),
	('qeJMLUi7xBlI9BHucZj2kH2FZND2jYIr9EID3QYU', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', 'YTo0OntzOjk6Il9wcmV2aW91cyI7YToxOntzOjM6InVybCI7czoyMToiaHR0cDovL2xvY2FsaG9zdDo4MDAwIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo2OiJfdG9rZW4iO3M6NDA6InV1cG9zSHJ0YjhIajhQOVZJV1JpTmFnRG9qazZUVjQzY3BZdWFLMWwiO3M6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7fQ==', 1770983176),
	('rHjACcmgFCBCTkcnNuzCtFzXuPiUZJ3gbNRLZxXe', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', 'YTo0OntzOjk6Il9wcmV2aW91cyI7YToxOntzOjM6InVybCI7czozNzoiaHR0cDovL2xvY2FsaG9zdDo4MDAwL2FkbWluL2Rhc2hib2FyZCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NjoiX3Rva2VuIjtzOjQwOiJFeW1kNlRSZURUamRMSDJZQkZBSHc1V1Z6UEtQRkttaHN2MjludEVpIjtzOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO30=', 1770981687),
	('RUPfkzmqJrOnOr6NGO4OFOyw8LElc24y3pgdj6jj', 16, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', 'YTo0OntzOjk6Il9wcmV2aW91cyI7YToxOntzOjM6InVybCI7czozMToiaHR0cDovL2xvY2FsaG9zdDo4MDAwL2Rhc2hib2FyZCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NjoiX3Rva2VuIjtzOjQwOiJxNkh1WmxMOUtJTFFnM3BUYzFybXhkckljaGFWNWZtWmlVRGpSZGl6IjtzOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxNjt9', 1770981868),
	('T2j7UHAcUXrSnTdIzsZ6TQ3Q46xEAZSPkKhJBbDR', 4, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', 'YTo0OntzOjk6Il9wcmV2aW91cyI7YToxOntzOjM6InVybCI7czozOToiaHR0cDovL2xvY2FsaG9zdDo4MDAwL3Rla25pc2kvZGFzaGJvYXJkIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo2OiJfdG9rZW4iO3M6NDA6Ik5FV21OeEVGUDJudWxTVGxQWTFZajIzYlBrcktNR1hINEd2WlJZRDYiO3M6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjQ7fQ==', 1770981714),
	('t9yDn7B7PLq7Tj6B5Whgk6wTTmLBpWSpbGbaFAHH', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', 'YTo0OntzOjk6Il9wcmV2aW91cyI7YToxOntzOjM6InVybCI7czozNzoiaHR0cDovL2xvY2FsaG9zdDo4MDAwL2FkbWluL2Rhc2hib2FyZCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NjoiX3Rva2VuIjtzOjQwOiJTb1BoemFncFJ4ck1YNVpkbVpiTDJ5eUF0cGh4eGF2NzNRVXRYb3h3IjtzOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO30=', 1770980813),
	('Tx4T6pt4RAbeG7sgmxoWbCNJwjuKFASg7il4ckNd', 4, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', 'YTo0OntzOjk6Il9wcmV2aW91cyI7YToxOntzOjM6InVybCI7czozOToiaHR0cDovL2xvY2FsaG9zdDo4MDAwL3Rla25pc2kvZGFzaGJvYXJkIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo2OiJfdG9rZW4iO3M6NDA6IktISnQ4SEh3ZGVwZWo1Vk9pZE4xNlVtVW5oZU5DY3l1Yk91clRVN3MiO3M6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjQ7fQ==', 1770981574),
	('WiV7JykRV1S7tdcQMCwXSQaQvrpa4luBmenIkz5L', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', 'YTo0OntzOjk6Il9wcmV2aW91cyI7YToxOntzOjM6InVybCI7czozNzoiaHR0cDovL2xvY2FsaG9zdDo4MDAwL2FkbWluL2Rhc2hib2FyZCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NjoiX3Rva2VuIjtzOjQwOiJoMEtMaXNLV29xRFJ1elRGcHR3WEhZZnV2eUo5dHdIeHcyeThnTUNjIjtzOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO30=', 1770981565);

-- Dumping structure for table sistem-pengaduan-ict.teknisi
CREATE TABLE IF NOT EXISTS `teknisi` (
  `id` int DEFAULT NULL,
  `users_id` int DEFAULT NULL,
  `nama` varchar(50) DEFAULT NULL,
  `job` enum('Software','Jaringan') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table sistem-pengaduan-ict.teknisi: ~2 rows (approximately)
INSERT INTO `teknisi` (`id`, `users_id`, `nama`, `job`) VALUES
	(1, 3, 'Teknisi 1', 'Software'),
	(2, 4, 'Teknisi 2', 'Jaringan');

-- Dumping structure for table sistem-pengaduan-ict.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `role_id` int NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `nip` varchar(255) NOT NULL,
  `nama_lengkap` varchar(255) NOT NULL,
  `no_hp` varchar(255) NOT NULL,
  `unit_kerja` varchar(50) NOT NULL DEFAULT '',
  `status` enum('Login','Logout') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table sistem-pengaduan-ict.users: ~8 rows (approximately)
INSERT INTO `users` (`id`, `role_id`, `username`, `email`, `nip`, `nama_lengkap`, `no_hp`, `unit_kerja`, `status`, `password`, `created_at`, `updated_at`, `deleted_at`) VALUES
	(1, 1, 'admin', 'admin@gmail.com', '', '', '', '', 'Logout', '$2y$12$ZXcUu8HG38A/Iiv5svigre.VPnVFq681uDGrFwFU2oyF98RlY.1H6', '2026-01-30 17:38:23', '2026-02-13 13:06:32', NULL),
	(3, 3, 'Jundi', 'teknisi1@gmail.com', '', '', '', '', 'Logout', '$2y$12$ZXcUu8HG38A/Iiv5svigre.VPnVFq681uDGrFwFU2oyF98RlY.1H6', '2026-01-30 17:38:23', '2026-01-11 13:34:12', NULL),
	(4, 3, 'Dani', 'teknisi2@gmail.com', '', '', '', '', 'Logout', '$2y$12$ZXcUu8HG38A/Iiv5svigre.VPnVFq681uDGrFwFU2oyF98RlY.1H6', '2026-01-30 17:38:22', '2026-02-13 12:06:26', NULL),
	(12, 3, 'tika', 'tika@gmail.com', '123456', 'Shertika Rahmah', '123456', 'humas', 'Logout', '$2y$12$ZXcUu8HG38A/Iiv5svigre.VPnVFq681uDGrFwFU2oyF98RlY.1H6', '2026-01-10 09:28:45', '2026-01-10 09:36:35', '2026-01-10 09:36:35'),
	(13, 2, 'yuni', 'yuni@gmail.com', '123456', 'yuni', '123456', 'akademik', 'Logout', '$2y$12$ZXcUu8HG38A/Iiv5svigre.VPnVFq681uDGrFwFU2oyF98RlY.1H6', '2026-01-10 13:19:14', '2026-02-13 13:13:01', NULL),
	(15, 2, 'username', 'email@gmail.com', '123456', 'nama lengkap', '123456', 'humas', 'Logout', '$2y$12$ZXcUu8HG38A/Iiv5svigre.VPnVFq681uDGrFwFU2oyF98RlY.1H6', '2026-01-11 11:52:38', '2026-02-13 10:35:29', '2026-02-13 10:35:29'),
	(16, 3, 'teknisi', 'teknisi@gmail.com', '1234566', 'teknisi', '234234', 'ict', 'Logout', '$2y$12$ZXcUu8HG38A/Iiv5svigre.VPnVFq681uDGrFwFU2oyF98RlY.1H6', '2026-01-17 07:59:34', '2026-02-13 12:05:38', NULL),
	(17, 1, 'admin2', 'admin2@gmail.com', '1231132341', 'admin2', '123131', 'ict', 'Logout', '$2y$12$AcNwhuY/p7T0lvAhEZ3ApenjRcd7ZJXMLTbVrXypCdNeGITXTpF7W', '2026-01-17 08:00:09', '2026-01-17 08:00:09', NULL),
	(18, 3, 'fdsfsdf', 'fdfd@gmail.com', '12344', 'fdfsfd', '234234', 'fdafsda', 'Logout', '$2y$12$NRnpKb2tWy1tPrSArgwDEezvvjB7UFciahC4KLAUgkxb0kwlRMzdu', '2026-02-13 13:06:05', '2026-02-13 13:06:05', NULL);

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
