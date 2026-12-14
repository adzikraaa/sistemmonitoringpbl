-- MySQL dump 10.13  Distrib 8.0.30, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: sim_pbl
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
-- Table structure for table `anggota_kelompok`
--

DROP TABLE IF EXISTS `anggota_kelompok`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `anggota_kelompok` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kelompok_id` bigint unsigned NOT NULL,
  `mahasiswa_id` bigint unsigned NOT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role_label` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_ketua` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `anggota_kelompok_kelompok_id_mahasiswa_id_unique` (`kelompok_id`,`mahasiswa_id`),
  KEY `anggota_kelompok_mahasiswa_id_foreign` (`mahasiswa_id`),
  CONSTRAINT `anggota_kelompok_kelompok_id_foreign` FOREIGN KEY (`kelompok_id`) REFERENCES `kelompok` (`id`) ON DELETE CASCADE,
  CONSTRAINT `anggota_kelompok_mahasiswa_id_foreign` FOREIGN KEY (`mahasiswa_id`) REFERENCES `mahasiswa` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `anggota_kelompok`
--

LOCK TABLES `anggota_kelompok` WRITE;
/*!40000 ALTER TABLE `anggota_kelompok` DISABLE KEYS */;
INSERT INTO `anggota_kelompok` VALUES (1,1,1,NULL,'PM',1,'2026-10-28 22:48:24','2026-10-28 22:48:24'),(2,3,2,NULL,'Ketua',1,'2026-11-19 04:32:28','2026-11-19 04:32:28'),(3,3,4,NULL,'Anggota',0,'2026-11-19 04:32:28','2026-11-19 04:32:28'),(4,3,5,NULL,'Anggota',0,'2026-11-19 04:32:29','2026-11-19 04:32:29'),(5,3,6,NULL,'Anggota',0,'2026-11-19 04:32:29','2026-11-19 04:32:29');
/*!40000 ALTER TABLE `anggota_kelompok` ENABLE KEYS */;
UNLOCK TABLES;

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
  `expiration` bigint NOT NULL,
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
-- Table structure for table `deliverable`
--

DROP TABLE IF EXISTS `deliverable`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `deliverable` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `milestone_id` bigint unsigned NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `urutan` tinyint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `deliverable_milestone_id_foreign` (`milestone_id`),
  CONSTRAINT `deliverable_milestone_id_foreign` FOREIGN KEY (`milestone_id`) REFERENCES `milestone` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `deliverable`
--

LOCK TABLES `deliverable` WRITE;
/*!40000 ALTER TABLE `deliverable` DISABLE KEYS */;
INSERT INTO `deliverable` VALUES (1,1,'Draf Proposal Proyek',1,'2026-10-28 22:48:19','2026-10-28 22:48:19'),(2,1,'Struktur WBS & Timeline Proyek',2,'2026-10-28 22:48:19','2026-10-28 22:48:19'),(3,1,'Pembagian Peran Anggota Tim',3,'2026-10-28 22:48:19','2026-10-28 22:48:19'),(4,2,'Prototype High-Fidelity UI/UX Figma',1,'2026-10-28 22:48:19','2026-10-28 22:48:19'),(5,2,'Diagram Use Case & Flowchart Sistem',2,'2026-10-28 22:48:19','2026-10-28 22:48:19'),(6,2,'ERD & Kamus Data Fisik (PostgreSQL)',3,'2026-10-28 22:48:19','2026-10-28 22:48:19'),(7,2,'Dokumen Spesifikasi Kebutuhan (SRS)',4,'2026-10-28 22:48:19','2026-10-28 22:48:19');
/*!40000 ALTER TABLE `deliverable` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `dosen`
--

DROP TABLE IF EXISTS `dosen`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `dosen` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nidn` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `koordinator_id` bigint unsigned DEFAULT NULL,
  `is_aktif` tinyint(1) NOT NULL DEFAULT '1',
  `last_login_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `dosen_email_unique` (`email`),
  UNIQUE KEY `dosen_nidn_unique` (`nidn`),
  KEY `dosen_koordinator_id_foreign` (`koordinator_id`),
  CONSTRAINT `dosen_koordinator_id_foreign` FOREIGN KEY (`koordinator_id`) REFERENCES `koordinator` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `dosen`
--

LOCK TABLES `dosen` WRITE;
/*!40000 ALTER TABLE `dosen` DISABLE KEYS */;
INSERT INTO `dosen` VALUES (1,'Dosen Test','dosen@test.com','$2y$12$vxESzFG0FR.aJuG6WaykJ.CXXrcWGwbM9.rzk4cVrH2YDlhH8ihQG','0099000002',1,1,NULL,'2026-10-08 00:56:27','2026-10-30 22:09:55',NULL),(2,'Rian Hidayat, S.Kom., M.Kom.','rian.hidayat.uat@sim-pbl.test','$2y$12$a3pHwRjxW7B35zAIOEFdSeD3YVIL8hNNmV.ykvT8WcVLUIsauAspe','UAT-DOSEN-001',NULL,1,NULL,'2026-11-24 17:36:42','2026-11-24 17:36:42',NULL),(3,'Siti Rahmawati, S.Kom., M.T.','siti.rahmawati.uat@sim-pbl.test','$2y$12$h/OZ5WMjYrpC2.0OgsmKOeAtFvP8/QbgocTynO3Rqvbr49fKQuUjO','UAT-DOSEN-002',NULL,1,NULL,'2026-11-24 17:36:43','2026-11-24 17:36:43',NULL),(4,'Budi Santoso, S.Kom., M.Kom.','budi.santoso.uat@sim-pbl.test','$2y$12$.78qqhwqoywm7HfG5z2LquaegL763auw3b3IjhSuY8I3O5nQXjPYa','UAT-DOSEN-003',NULL,1,NULL,'2026-11-24 17:36:43','2026-11-24 17:36:43',NULL),(5,'Dewi Lestari, S.Kom., M.Sc.','dewi.lestari.uat@sim-pbl.test','$2y$12$DM38tWs3/C4sud.XHT4n2eRkHprmW9oupxV/5aJ1k2CfzvUunXpXq','UAT-DOSEN-004',NULL,1,NULL,'2026-11-24 17:36:43','2026-11-24 17:36:43',NULL),(6,'Ahmad Fauzan, S.Kom., M.T.','ahmad.fauzan.uat@sim-pbl.test','$2y$12$wcOGqrlNb3gbA6SEazgg3OvuIhqCODKiqBFZfIBeq8IOeBEJYw0iy','UAT-DOSEN-005',NULL,1,NULL,'2026-11-24 17:36:43','2026-11-24 17:36:43',NULL);
/*!40000 ALTER TABLE `dosen` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `dosen_pengampu`
--

DROP TABLE IF EXISTS `dosen_pengampu`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `dosen_pengampu` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `dosen_id` bigint unsigned NOT NULL,
  `mata_kuliah_id` bigint unsigned NOT NULL,
  `kelas_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `dosen_pengampu_dosen_id_mata_kuliah_id_kelas_id_unique` (`dosen_id`,`mata_kuliah_id`,`kelas_id`),
  UNIQUE KEY `dosen_pengampu_dosen_unique` (`dosen_id`),
  KEY `dosen_pengampu_mata_kuliah_id_foreign` (`mata_kuliah_id`),
  KEY `dosen_pengampu_kelas_id_foreign` (`kelas_id`),
  CONSTRAINT `dosen_pengampu_dosen_id_foreign` FOREIGN KEY (`dosen_id`) REFERENCES `dosen` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `dosen_pengampu_kelas_id_foreign` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `dosen_pengampu_mata_kuliah_id_foreign` FOREIGN KEY (`mata_kuliah_id`) REFERENCES `mata_kuliah` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `dosen_pengampu`
--

LOCK TABLES `dosen_pengampu` WRITE;
/*!40000 ALTER TABLE `dosen_pengampu` DISABLE KEYS */;
INSERT INTO `dosen_pengampu` VALUES (1,1,1,1,'2026-10-28 22:48:24','2026-10-28 22:48:24'),(5,2,1,2,'2026-11-24 17:41:11','2026-11-24 17:41:11'),(6,3,2,1,'2026-11-24 17:41:35','2026-11-24 17:41:35'),(7,5,4,1,'2026-11-24 17:41:40','2026-11-24 17:41:40');
/*!40000 ALTER TABLE `dosen_pengampu` ENABLE KEYS */;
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

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `kelas`
--

DROP TABLE IF EXISTS `kelas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `kelas` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_kelas` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `prodi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `periode_id` bigint unsigned DEFAULT NULL,
  `is_aktif` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `kelas_periode_id_foreign` (`periode_id`),
  CONSTRAINT `kelas_periode_id_foreign` FOREIGN KEY (`periode_id`) REFERENCES `periode` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kelas`
--

LOCK TABLES `kelas` WRITE;
/*!40000 ALTER TABLE `kelas` DISABLE KEYS */;
INSERT INTO `kelas` VALUES (1,'SIB 3B','D4 Sistem Informasi Bisnis',1,1,'2026-10-28 22:48:18','2026-11-24 17:06:48'),(2,'SIB 3A','D4 Sistem Informasi Bisnis',1,1,'2026-11-24 17:06:30','2026-11-24 17:07:10');
/*!40000 ALTER TABLE `kelas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `kelompok`
--

DROP TABLE IF EXISTS `kelompok`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `kelompok` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_kelompok` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `judul_proyek` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dosen_id` bigint unsigned DEFAULT NULL,
  `kelas_id` bigint unsigned NOT NULL,
  `periode_id` bigint unsigned NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Aktif',
  `tanggal_dibuat` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `kelompok_dosen_id_foreign` (`dosen_id`),
  KEY `kelompok_kelas_id_foreign` (`kelas_id`),
  KEY `kelompok_periode_id_foreign` (`periode_id`),
  CONSTRAINT `kelompok_dosen_id_foreign` FOREIGN KEY (`dosen_id`) REFERENCES `dosen` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `kelompok_kelas_id_foreign` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `kelompok_periode_id_foreign` FOREIGN KEY (`periode_id`) REFERENCES `periode` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kelompok`
--

LOCK TABLES `kelompok` WRITE;
/*!40000 ALTER TABLE `kelompok` DISABLE KEYS */;
INSERT INTO `kelompok` VALUES (1,'Kelompok Contoh',NULL,1,1,1,'Aktif','2026-10-31','2026-10-28 22:48:24','2026-10-30 22:08:40'),(2,'Kelompok 99','TESTING',1,1,1,'Aktif','2026-11-15','2026-11-14 21:49:57','2026-11-24 11:53:12'),(3,'Kelompok Uji 244107060044','Sistem Monitoring Otomatis Playwright',1,1,1,'Aktif','2026-11-19','2026-11-19 04:32:28','2026-11-22 16:32:25');
/*!40000 ALTER TABLE `kelompok` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `koordinator`
--

DROP TABLE IF EXISTS `koordinator`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `koordinator` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nidn` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `dosen_id` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `koordinator_email_unique` (`email`),
  UNIQUE KEY `koordinator_nidn_unique` (`nidn`),
  UNIQUE KEY `koordinator_dosen_id_unique` (`dosen_id`),
  CONSTRAINT `koordinator_dosen_id_foreign` FOREIGN KEY (`dosen_id`) REFERENCES `dosen` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `koordinator`
--

LOCK TABLES `koordinator` WRITE;
/*!40000 ALTER TABLE `koordinator` DISABLE KEYS */;
INSERT INTO `koordinator` VALUES (1,'Koordinator Test','koordinator@test.com','$2y$12$tM2nTr0TCNomu9jB57slHuDniuXYkqDouuRC7z2csPk5Vybqev4cW','0099000001',NULL,'2026-10-08 00:56:27','2026-10-30 22:09:55','awNyJnGw5wHyHzDi6cpiOR5Cz8iRejhZISlxukqhkhHV5lqad5TgbBGIbidU');
/*!40000 ALTER TABLE `koordinator` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `logbook_milestone`
--

DROP TABLE IF EXISTS `logbook_milestone`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `logbook_milestone` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `milestone_id` bigint unsigned DEFAULT NULL,
  `kelompok_id` bigint unsigned NOT NULL,
  `mahasiswa_id` bigint unsigned NOT NULL,
  `tanggal` date NOT NULL,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Kegiatan',
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `kegiatan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `progress` tinyint unsigned NOT NULL DEFAULT '0',
  `hasil` text COLLATE utf8mb4_unicode_ci,
  `kendala` text COLLATE utf8mb4_unicode_ci,
  `rencana` text COLLATE utf8mb4_unicode_ci,
  `link_bukti` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file_bukti` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'diajukan',
  `feedback` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `logbook_milestone_kelompok_id_foreign` (`kelompok_id`),
  KEY `logbook_milestone_mahasiswa_id_foreign` (`mahasiswa_id`),
  KEY `logbook_milestone_milestone_id_foreign` (`milestone_id`),
  CONSTRAINT `logbook_milestone_kelompok_id_foreign` FOREIGN KEY (`kelompok_id`) REFERENCES `kelompok` (`id`) ON DELETE CASCADE,
  CONSTRAINT `logbook_milestone_mahasiswa_id_foreign` FOREIGN KEY (`mahasiswa_id`) REFERENCES `mahasiswa` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `logbook_milestone_milestone_id_foreign` FOREIGN KEY (`milestone_id`) REFERENCES `milestone` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `logbook_milestone`
--

LOCK TABLES `logbook_milestone` WRITE;
/*!40000 ALTER TABLE `logbook_milestone` DISABLE KEYS */;
INSERT INTO `logbook_milestone` VALUES (1,NULL,3,2,'2026-11-22','AKU NGETES','CEK 1 2 3','CEK 1 2 3',80,NULL,NULL,NULL,'https://github.com/MuhammadAdzikraPutraZen/sim-pbl','logbook-attachments/3/CV_Muhammad_Adzikra_Putra_Zen.pdf','disetujui',NULL,'2026-11-22 15:41:08','2026-11-22 17:38:22');
/*!40000 ALTER TABLE `logbook_milestone` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mahasiswa`
--

DROP TABLE IF EXISTS `mahasiswa`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `mahasiswa` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nim` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kelas_id` bigint unsigned DEFAULT NULL,
  `is_aktif` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `mahasiswa_email_unique` (`email`),
  UNIQUE KEY `mahasiswa_nim_unique` (`nim`),
  KEY `mahasiswa_kelas_id_foreign` (`kelas_id`),
  CONSTRAINT `mahasiswa_kelas_id_foreign` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mahasiswa`
--

LOCK TABLES `mahasiswa` WRITE;
/*!40000 ALTER TABLE `mahasiswa` DISABLE KEYS */;
INSERT INTO `mahasiswa` VALUES (1,'Mahasiswa Test','mahasiswa@test.com','$2y$12$vg9uR32M/PZFpo72sKfCe.VpWdfiIfApFUCL.X2VrYdowArEnFbDi',NULL,'2024001',1,1,'2026-10-08 00:56:28','2026-10-30 22:09:55'),(2,'Mahasiswa 244107060044','244107060044@student.polinema.ac.id','$2y$12$J/9LnaO4daRDWN10zhP4/e3oaerOkc8mfK/Xwa5D6u9STINBBtJNC','HLgTdX3lOcO6ADUqdHpZe2wob2X8cdnTWmu8wOwc361uGGQEo64s8izoVxVa','244107060044',1,1,'2026-10-14 08:30:31','2026-11-19 04:32:28'),(3,'Mahasiswa 244107060003','244107060003@student.polinema.ac.id','$2y$12$QbnpfBRqW3dFq8GL2FJkQegxzQWYQ78rc2n2HRNjsrK7fr4VQ661i',NULL,'244107060003',NULL,1,'2026-10-14 08:32:54','2026-10-14 08:32:54'),(4,'Anggota 2','dummy2_2@student.dummy.local','$2y$12$7VkRCiVINT8T34mTbpmN6ucCfbqX8S4/PAa.9pzrAZdvo3ehB.gtG',NULL,'DMY0000202',1,1,'2026-11-19 04:32:28','2026-11-19 04:32:28'),(5,'Anggota 3','dummy3_2@student.dummy.local','$2y$12$QS9bDE0yxOPFn.xNI8QDX.XIj4FhFKYSpY2/BQkvtqqLHrLnwD4XS',NULL,'DMY0000203',1,1,'2026-11-19 04:32:29','2026-11-19 04:32:29'),(6,'Anggota 4','dummy4_2@student.dummy.local','$2y$12$OYc8IpkzOzh05kgi4YZqb.Tx3TQWvmccRKN8DdEALz1PQtuK1r1X.',NULL,'DMY0000204',1,1,'2026-11-19 04:32:29','2026-11-19 04:32:29');
/*!40000 ALTER TABLE `mahasiswa` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mata_kuliah`
--

DROP TABLE IF EXISTS `mata_kuliah`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `mata_kuliah` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kode` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `semester` tinyint unsigned DEFAULT NULL,
  `nama_matkul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `prodi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sks` tinyint unsigned DEFAULT NULL,
  `is_aktif` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `mata_kuliah_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mata_kuliah`
--

LOCK TABLES `mata_kuliah` WRITE;
/*!40000 ALTER TABLE `mata_kuliah` DISABLE KEYS */;
INSERT INTO `mata_kuliah` VALUES (1,'PWL',5,'Pemrograman Web Lanjut','pemrograman-web-lanjut','Teknologi Informasi',3,1,'2026-10-28 22:48:18','2026-11-24 16:57:33'),(2,'MPSI',5,'Manajemen Proyek Sistem Informasi','manajemen-proyek-sistem-informasi','Teknologi Informasi',3,1,'2026-10-28 22:48:18','2026-11-24 16:58:02'),(3,'PMPL',5,'Penjaminan Mutu Perangkat Lunak','penjaminan-mutu-perangkat-lunak','Teknologi Informasi',3,1,'2026-10-28 22:48:18','2026-11-24 16:57:48'),(4,'MTP',5,'Metodologi Penelitian','metodologi-penelitian',NULL,3,1,'2026-11-24 17:03:12','2026-11-24 17:03:12');
/*!40000 ALTER TABLE `mata_kuliah` ENABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=53 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2024_01_01_000001_create_kelas_table',1),(5,'2024_01_01_000002_create_koordinator_table',1),(6,'2024_01_01_000003_create_dosen_table',1),(7,'2024_01_01_000004_create_mahasiswa_table',1),(8,'2026_10_06_025934_add_nidn_to_dosen_and_koordinator_tables',1),(9,'2026_10_06_025940_add_unique_to_mahasiswa_nim',1),(10,'2026_10_14_153918_add_remember_token_to_mahasiswa_table',2),(11,'2026_10_15_000001_create_periode_table',3),(12,'2026_10_15_000002_create_mata_kuliah_table',3),(13,'2026_10_15_000003_alter_kelas_table',3),(14,'2026_10_15_000004_alter_dosen_table',3),(15,'2026_10_15_000005_alter_koordinator_table',3),(16,'2026_10_15_000006_alter_mahasiswa_table',3),(17,'2026_10_15_000007_create_milestone_table',3),(18,'2026_10_15_000008_create_deliverable_table',3),(19,'2026_10_15_000009_create_dosen_pengampu_table',3),(20,'2026_10_15_000010_create_kelompok_table',3),(21,'2026_10_15_000011_create_anggota_kelompok_table',3),(22,'2026_10_15_000012_create_proposal_table',3),(23,'2026_10_15_000013_create_riwayat_proposal_table',3),(24,'2026_10_15_000014_create_logbook_milestone_table',3),(25,'2026_10_15_000015_create_milestone_kelompok_table',3),(26,'2026_10_15_000016_create_pengumpulan_deliverable_table',3),(27,'2026_10_15_000017_create_penilaian_kelompok_table',3),(28,'2026_10_15_000018_create_penilaian_individu_table',3),(29,'2026_10_15_000019_create_notifikasi_table',3),(30,'2026_10_29_075317_add_activity_fields_to_logbook_milestone_table',4),(31,'2026_10_29_080458_add_description_to_logbook_milestone_table',5),(32,'2026_10_30_122543_add_remember_token_to_dosen_table',6),(33,'2026_11_05_140000_create_riwayat_penugasan_dosen_table',7),(34,'2026_11_06_123653_add_kode_and_semester_to_mata_kuliah_table',8),(35,'2026_11_08_203500_add_remember_token_to_koordinator_table',9),(36,'2026_11_11_140000_add_status_to_kelompok_table',10),(37,'2026_11_11_130947_add_role_to_kelompok_pbl_mahasiswa_table',11),(38,'2026_11_17_000003_add_slug_to_mata_kuliah_table',12),(39,'2026_11_17_000001_create_pengumpulan_milestone_table',13),(40,'2026_11_17_000002_make_milestone_id_nullable_on_logbook_milestone_table',13),(41,'2026_11_17_000004_create_milestone_mata_kuliah_table',13),(42,'2026_11_17_000005_backfill_milestone_mata_kuliah_table',13),(43,'2026_11_17_000006_update_pengumpulan_milestone_identity',13),(44,'2026_11_17_000007_create_penyelesaian_milestone_table',13),(45,'2026_11_17_000008_create_riwayat_penyelesaian_milestone_table',13),(46,'2026_11_24_195526_rebalance_milestone_mata_kuliah_to_three_per_course',14),(47,'2026_11_24_203834_restore_global_milestone_mapping_for_all_courses',15),(48,'2026_11_25_000006_backfill_unambiguous_academic_relationships',16),(49,'2026_11_25_001514_restore_student_class_changed_by_automatic_backfill',17),(50,'2026_11_25_001928_enforce_one_assignment_per_lecturer',18),(51,'2026_11_25_002853_add_tanggal_mulai_to_milestone_table',19),(52,'2026_11_25_004929_remove_jadwal_bimbingan_from_kelompok_table',20);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `milestone`
--

DROP TABLE IF EXISTS `milestone`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `milestone` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `periode_id` bigint unsigned NOT NULL,
  `kode` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `urutan` tinyint unsigned NOT NULL,
  `tanggal_mulai` date DEFAULT NULL,
  `deadline` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `milestone_periode_id_urutan_unique` (`periode_id`,`urutan`),
  CONSTRAINT `milestone_periode_id_foreign` FOREIGN KEY (`periode_id`) REFERENCES `periode` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `milestone`
--

LOCK TABLES `milestone` WRITE;
/*!40000 ALTER TABLE `milestone` DISABLE KEYS */;
INSERT INTO `milestone` VALUES (1,1,'M02','MILESTONE 2','Pengajuan proposal, pemodelan lingkup masalah, dan persetujuan dosen pembimbing.',2,NULL,'2026-04-25','2026-10-28 22:48:19','2026-11-24 13:49:40'),(2,1,'M03','MILESTONE 3','Perencanaan UI/UX Figma, skema relasi database (ERD), Use Case, dan inisiasi modul backend.',3,NULL,'2026-05-30','2026-10-28 22:48:19','2026-11-24 13:49:47'),(9,1,'M01','MILESTONE 1',NULL,1,NULL,'2026-11-25','2026-11-14 22:08:47','2026-11-24 17:26:29');
/*!40000 ALTER TABLE `milestone` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `milestone_kelompok`
--

DROP TABLE IF EXISTS `milestone_kelompok`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `milestone_kelompok` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `milestone_id` bigint unsigned NOT NULL,
  `kelompok_id` bigint unsigned NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'belum dimulai',
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `milestone_kelompok_milestone_id_kelompok_id_unique` (`milestone_id`,`kelompok_id`),
  KEY `milestone_kelompok_kelompok_id_foreign` (`kelompok_id`),
  CONSTRAINT `milestone_kelompok_kelompok_id_foreign` FOREIGN KEY (`kelompok_id`) REFERENCES `kelompok` (`id`) ON DELETE CASCADE,
  CONSTRAINT `milestone_kelompok_milestone_id_foreign` FOREIGN KEY (`milestone_id`) REFERENCES `milestone` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `milestone_kelompok`
--

LOCK TABLES `milestone_kelompok` WRITE;
/*!40000 ALTER TABLE `milestone_kelompok` DISABLE KEYS */;
/*!40000 ALTER TABLE `milestone_kelompok` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `milestone_mata_kuliah`
--

DROP TABLE IF EXISTS `milestone_mata_kuliah`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `milestone_mata_kuliah` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `milestone_id` bigint unsigned NOT NULL,
  `mata_kuliah_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `milestone_mata_kuliah_pair_unique` (`milestone_id`,`mata_kuliah_id`),
  KEY `milestone_mata_kuliah_mata_kuliah_id_foreign` (`mata_kuliah_id`),
  CONSTRAINT `milestone_mata_kuliah_mata_kuliah_id_foreign` FOREIGN KEY (`mata_kuliah_id`) REFERENCES `mata_kuliah` (`id`) ON DELETE CASCADE,
  CONSTRAINT `milestone_mata_kuliah_milestone_id_foreign` FOREIGN KEY (`milestone_id`) REFERENCES `milestone` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=205 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `milestone_mata_kuliah`
--

LOCK TABLES `milestone_mata_kuliah` WRITE;
/*!40000 ALTER TABLE `milestone_mata_kuliah` DISABLE KEYS */;
INSERT INTO `milestone_mata_kuliah` VALUES (193,9,1,'2026-11-24 17:03:12','2026-11-24 17:03:12'),(194,9,2,'2026-11-24 17:03:12','2026-11-24 17:03:12'),(195,9,3,'2026-11-24 17:03:12','2026-11-24 17:03:12'),(196,9,4,'2026-11-24 17:03:12','2026-11-24 17:03:12'),(197,1,1,'2026-11-24 17:03:12','2026-11-24 17:03:12'),(198,1,2,'2026-11-24 17:03:12','2026-11-24 17:03:12'),(199,1,3,'2026-11-24 17:03:12','2026-11-24 17:03:12'),(200,1,4,'2026-11-24 17:03:12','2026-11-24 17:03:12'),(201,2,1,'2026-11-24 17:03:12','2026-11-24 17:03:12'),(202,2,2,'2026-11-24 17:03:12','2026-11-24 17:03:12'),(203,2,3,'2026-11-24 17:03:12','2026-11-24 17:03:12'),(204,2,4,'2026-11-24 17:03:12','2026-11-24 17:03:12');
/*!40000 ALTER TABLE `milestone_mata_kuliah` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notifikasi`
--

DROP TABLE IF EXISTS `notifikasi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `notifikasi` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `penerima_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `penerima_id` bigint unsigned NOT NULL,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `isi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `tautan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dibaca_pada` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notifikasi_penerima_type_penerima_id_index` (`penerima_type`,`penerima_id`)
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notifikasi`
--

LOCK TABLES `notifikasi` WRITE;
/*!40000 ALTER TABLE `notifikasi` DISABLE KEYS */;
INSERT INTO `notifikasi` VALUES (1,'App\\Models\\Mahasiswa',2,'Logbook Disetujui','Logbook \"AKU NGETES\" telah disetujui oleh dosen pembimbing.','http://127.0.0.1:8000/mahasiswa/logbook',NULL,'2026-11-22 16:06:27','2026-11-22 16:06:27'),(2,'App\\Models\\Mahasiswa',2,'Logbook Disetujui','Logbook \"AKU NGETES\" telah disetujui oleh dosen pembimbing.','http://127.0.0.1:8000/mahasiswa/logbook',NULL,'2026-11-22 16:06:33','2026-11-22 16:06:33'),(3,'App\\Models\\Mahasiswa',2,'Logbook Disetujui','Logbook \"AKU NGETES\" telah disetujui oleh dosen pembimbing.','http://127.0.0.1:8000/mahasiswa/logbook',NULL,'2026-11-22 16:06:38','2026-11-22 16:06:38'),(4,'App\\Models\\Mahasiswa',2,'Proposal Disetujui','Proposal proyek \"Sistem Monitoring Otomatis Playwright\" telah disetujui oleh dosen pembimbing.','http://127.0.0.1:8000/mahasiswa/proposal',NULL,'2026-11-22 16:32:25','2026-11-22 16:32:25'),(5,'App\\Models\\Mahasiswa',2,'Logbook Disetujui','Logbook \"AKU NGETES\" telah disetujui oleh dosen pembimbing.','http://127.0.0.1:8000/mahasiswa/logbook',NULL,'2026-11-22 17:18:48','2026-11-22 17:18:48'),(6,'App\\Models\\Dosen',1,'Pengajuan Proposal Proyek Baru','Kelompok \"Kelompok Uji 244107060044\" telah mengajukan proposal: \"Sistem Monitoring Otomatis Playwright\". Silakan tinjau proposal tersebut.','http://localhost:8000/dosen/laporan-aktivitas/proposal/1',NULL,'2026-11-22 17:49:36','2026-11-22 17:49:36'),(7,'App\\Models\\Dosen',1,'Entri Logbook Baru','Kelompok \"Kelompok Uji 244107060044\" menambahkan catatan logbook baru: \"AKU NGETES\".','http://localhost:8000/dosen/laporan-aktivitas/logbook/1',NULL,'2026-11-22 17:49:36','2026-11-22 17:49:36'),(8,'App\\Models\\Dosen',1,'Laporan Milestone Dikumpulkan','Kelompok \"Kelompok Uji 244107060044\" telah mengumpulkan laporan milestone untuk mata kuliah Pemrograman Web Lanjut.','http://localhost:8000/dosen/penyelesaian-milestone',NULL,'2026-11-22 17:49:36','2026-11-22 17:49:36'),(9,'App\\Models\\Mahasiswa',2,'Proposal Perlu Revisi','Proposal proyek \"Sistem Monitoring Otomatis Playwright\" memerlukan perbaikan: a','http://127.0.0.1:8000/mahasiswa/proposal',NULL,'2026-11-22 23:48:00','2026-11-22 23:48:00'),(10,'App\\Models\\Dosen',1,'Pembaruan Proposal Proyek','Kelompok \"Kelompok Uji 244107060044\" telah memperbarui proposal: \"Sistem Monitoring Otomatis Playwright\". Silakan tinjau kembali proposal tersebut.','http://127.0.0.1:8000/dosen/laporan-aktivitas/proposal/1',NULL,'2026-11-23 00:02:48','2026-11-23 00:02:48'),(11,'App\\Models\\Mahasiswa',2,'Milestone Disetujui: Desain Arsitektur & Basis Data','Laporan Desain Arsitektur & Basis Data untuk seluruh mata kuliah telah disetujui oleh dosen pembimbing.','http://127.0.0.1:8000/mahasiswa/milestone',NULL,'2026-11-23 07:16:41','2026-11-23 07:16:41'),(12,'App\\Models\\Mahasiswa',4,'Milestone Disetujui: Desain Arsitektur & Basis Data','Laporan Desain Arsitektur & Basis Data untuk seluruh mata kuliah telah disetujui oleh dosen pembimbing.','http://127.0.0.1:8000/mahasiswa/milestone',NULL,'2026-11-23 07:16:41','2026-11-23 07:16:41'),(13,'App\\Models\\Mahasiswa',5,'Milestone Disetujui: Desain Arsitektur & Basis Data','Laporan Desain Arsitektur & Basis Data untuk seluruh mata kuliah telah disetujui oleh dosen pembimbing.','http://127.0.0.1:8000/mahasiswa/milestone',NULL,'2026-11-23 07:16:41','2026-11-23 07:16:41'),(14,'App\\Models\\Mahasiswa',6,'Milestone Disetujui: Desain Arsitektur & Basis Data','Laporan Desain Arsitektur & Basis Data untuk seluruh mata kuliah telah disetujui oleh dosen pembimbing.','http://127.0.0.1:8000/mahasiswa/milestone',NULL,'2026-11-23 07:16:41','2026-11-23 07:16:41'),(15,'App\\Models\\Mahasiswa',2,'Milestone Disetujui: Desain Arsitektur & Basis Data','Laporan Desain Arsitektur & Basis Data untuk mata kuliah Penjaminan Mutu Perangkat Lunak telah disetujui oleh dosen pembimbing.','http://127.0.0.1:8000/mahasiswa/milestone',NULL,'2026-11-24 05:24:52','2026-11-24 05:24:52'),(16,'App\\Models\\Mahasiswa',4,'Milestone Disetujui: Desain Arsitektur & Basis Data','Laporan Desain Arsitektur & Basis Data untuk mata kuliah Penjaminan Mutu Perangkat Lunak telah disetujui oleh dosen pembimbing.','http://127.0.0.1:8000/mahasiswa/milestone',NULL,'2026-11-24 05:24:52','2026-11-24 05:24:52'),(17,'App\\Models\\Mahasiswa',5,'Milestone Disetujui: Desain Arsitektur & Basis Data','Laporan Desain Arsitektur & Basis Data untuk mata kuliah Penjaminan Mutu Perangkat Lunak telah disetujui oleh dosen pembimbing.','http://127.0.0.1:8000/mahasiswa/milestone',NULL,'2026-11-24 05:24:52','2026-11-24 05:24:52'),(18,'App\\Models\\Mahasiswa',6,'Milestone Disetujui: Desain Arsitektur & Basis Data','Laporan Desain Arsitektur & Basis Data untuk mata kuliah Penjaminan Mutu Perangkat Lunak telah disetujui oleh dosen pembimbing.','http://127.0.0.1:8000/mahasiswa/milestone',NULL,'2026-11-24 05:24:52','2026-11-24 05:24:52'),(19,'App\\Models\\Mahasiswa',2,'Milestone Disetujui: Desain Arsitektur & Basis Data','Laporan Desain Arsitektur & Basis Data untuk mata kuliah Pemrograman Web Lanjut telah disetujui oleh dosen pembimbing.','http://127.0.0.1:8000/mahasiswa/milestone',NULL,'2026-11-24 05:25:04','2026-11-24 05:25:04'),(20,'App\\Models\\Mahasiswa',4,'Milestone Disetujui: Desain Arsitektur & Basis Data','Laporan Desain Arsitektur & Basis Data untuk mata kuliah Pemrograman Web Lanjut telah disetujui oleh dosen pembimbing.','http://127.0.0.1:8000/mahasiswa/milestone',NULL,'2026-11-24 05:25:04','2026-11-24 05:25:04'),(21,'App\\Models\\Mahasiswa',5,'Milestone Disetujui: Desain Arsitektur & Basis Data','Laporan Desain Arsitektur & Basis Data untuk mata kuliah Pemrograman Web Lanjut telah disetujui oleh dosen pembimbing.','http://127.0.0.1:8000/mahasiswa/milestone',NULL,'2026-11-24 05:25:04','2026-11-24 05:25:04'),(22,'App\\Models\\Mahasiswa',6,'Milestone Disetujui: Desain Arsitektur & Basis Data','Laporan Desain Arsitektur & Basis Data untuk mata kuliah Pemrograman Web Lanjut telah disetujui oleh dosen pembimbing.','http://127.0.0.1:8000/mahasiswa/milestone',NULL,'2026-11-24 05:25:04','2026-11-24 05:25:04'),(23,'App\\Models\\Dosen',1,'Laporan Milestone Dikumpulkan','Kelompok \"Kelompok Uji 244107060044\" telah mengumpulkan laporan \"MILESTONE 1\" untuk mata kuliah Pemrograman Web Lanjut.','http://127.0.0.1:8000/dosen/laporan-aktivitas/milestone/3/9',NULL,'2026-11-24 13:51:47','2026-11-24 13:51:47');
/*!40000 ALTER TABLE `notifikasi` ENABLE KEYS */;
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
-- Table structure for table `pengumpulan_deliverable`
--

DROP TABLE IF EXISTS `pengumpulan_deliverable`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pengumpulan_deliverable` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `deliverable_id` bigint unsigned NOT NULL,
  `kelompok_id` bigint unsigned NOT NULL,
  `diunggah_oleh` bigint unsigned DEFAULT NULL,
  `file_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'belum dimulai',
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pengumpulan_deliverable_deliverable_id_kelompok_id_unique` (`deliverable_id`,`kelompok_id`),
  KEY `pengumpulan_deliverable_kelompok_id_foreign` (`kelompok_id`),
  KEY `pengumpulan_deliverable_diunggah_oleh_foreign` (`diunggah_oleh`),
  CONSTRAINT `pengumpulan_deliverable_deliverable_id_foreign` FOREIGN KEY (`deliverable_id`) REFERENCES `deliverable` (`id`) ON DELETE CASCADE,
  CONSTRAINT `pengumpulan_deliverable_diunggah_oleh_foreign` FOREIGN KEY (`diunggah_oleh`) REFERENCES `mahasiswa` (`id`) ON DELETE SET NULL,
  CONSTRAINT `pengumpulan_deliverable_kelompok_id_foreign` FOREIGN KEY (`kelompok_id`) REFERENCES `kelompok` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pengumpulan_deliverable`
--

LOCK TABLES `pengumpulan_deliverable` WRITE;
/*!40000 ALTER TABLE `pengumpulan_deliverable` DISABLE KEYS */;
/*!40000 ALTER TABLE `pengumpulan_deliverable` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pengumpulan_milestone`
--

DROP TABLE IF EXISTS `pengumpulan_milestone`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pengumpulan_milestone` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `milestone_id` bigint unsigned NOT NULL,
  `kelompok_id` bigint unsigned NOT NULL,
  `diunggah_oleh` bigint unsigned DEFAULT NULL,
  `mata_kuliah` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `link_bukti` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'diajukan',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pengumpulan_milestone_identitas_unique` (`kelompok_id`,`milestone_id`,`mata_kuliah`),
  KEY `pengumpulan_milestone_milestone_id_foreign` (`milestone_id`),
  KEY `pengumpulan_milestone_diunggah_oleh_foreign` (`diunggah_oleh`),
  KEY `pengumpulan_milestone_kelompok_id_index` (`kelompok_id`),
  KEY `pengumpulan_milestone_mata_kuliah_index` (`mata_kuliah`),
  CONSTRAINT `pengumpulan_milestone_diunggah_oleh_foreign` FOREIGN KEY (`diunggah_oleh`) REFERENCES `mahasiswa` (`id`) ON DELETE SET NULL,
  CONSTRAINT `pengumpulan_milestone_kelompok_id_foreign` FOREIGN KEY (`kelompok_id`) REFERENCES `kelompok` (`id`) ON DELETE CASCADE,
  CONSTRAINT `pengumpulan_milestone_mata_kuliah_foreign` FOREIGN KEY (`mata_kuliah`) REFERENCES `mata_kuliah` (`slug`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `pengumpulan_milestone_milestone_id_foreign` FOREIGN KEY (`milestone_id`) REFERENCES `milestone` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pengumpulan_milestone`
--

LOCK TABLES `pengumpulan_milestone` WRITE;
/*!40000 ALTER TABLE `pengumpulan_milestone` DISABLE KEYS */;
INSERT INTO `pengumpulan_milestone` VALUES (1,2,3,2,'pemrograman-web-lanjut','CV_Muhammad_Adzikra_Putra_Zen (1).pdf','milestone-submissions/3/2/pemrograman-web-lanjut/liGsng65fzn4WCufLDrM2IPyDlBnt4HToeRIkKwj.pdf',NULL,'tes lagi dan lagi','disetujui','2026-11-22 15:41:36','2026-11-24 05:25:04'),(2,9,3,2,'pemrograman-web-lanjut','Pertemuan 13-COBIT 2019 Design System.pdf','milestone-submissions/3/9/pemrograman-web-lanjut/RX152Bj4hGlutlw7qtK8NFPIrKGxvAHoRfw1XJej.pdf',NULL,'cek','diajukan','2026-11-24 13:51:47','2026-11-24 13:51:47');
/*!40000 ALTER TABLE `pengumpulan_milestone` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `penilaian_individu`
--

DROP TABLE IF EXISTS `penilaian_individu`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `penilaian_individu` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `mahasiswa_id` bigint unsigned NOT NULL,
  `kelompok_id` bigint unsigned NOT NULL,
  `milestone_id` bigint unsigned NOT NULL,
  `nilai` decimal(5,2) NOT NULL,
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `penilaian_individu_mahasiswa_id_kelompok_id_milestone_id_unique` (`mahasiswa_id`,`kelompok_id`,`milestone_id`),
  KEY `penilaian_individu_kelompok_id_foreign` (`kelompok_id`),
  KEY `penilaian_individu_milestone_id_foreign` (`milestone_id`),
  CONSTRAINT `penilaian_individu_kelompok_id_foreign` FOREIGN KEY (`kelompok_id`) REFERENCES `kelompok` (`id`) ON DELETE CASCADE,
  CONSTRAINT `penilaian_individu_mahasiswa_id_foreign` FOREIGN KEY (`mahasiswa_id`) REFERENCES `mahasiswa` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `penilaian_individu_milestone_id_foreign` FOREIGN KEY (`milestone_id`) REFERENCES `milestone` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `penilaian_individu`
--

LOCK TABLES `penilaian_individu` WRITE;
/*!40000 ALTER TABLE `penilaian_individu` DISABLE KEYS */;
/*!40000 ALTER TABLE `penilaian_individu` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `penilaian_kelompok`
--

DROP TABLE IF EXISTS `penilaian_kelompok`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `penilaian_kelompok` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kelompok_id` bigint unsigned NOT NULL,
  `milestone_id` bigint unsigned NOT NULL,
  `nilai` decimal(5,2) NOT NULL,
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `penilaian_kelompok_kelompok_id_milestone_id_unique` (`kelompok_id`,`milestone_id`),
  KEY `penilaian_kelompok_milestone_id_foreign` (`milestone_id`),
  CONSTRAINT `penilaian_kelompok_kelompok_id_foreign` FOREIGN KEY (`kelompok_id`) REFERENCES `kelompok` (`id`) ON DELETE CASCADE,
  CONSTRAINT `penilaian_kelompok_milestone_id_foreign` FOREIGN KEY (`milestone_id`) REFERENCES `milestone` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `penilaian_kelompok`
--

LOCK TABLES `penilaian_kelompok` WRITE;
/*!40000 ALTER TABLE `penilaian_kelompok` DISABLE KEYS */;
/*!40000 ALTER TABLE `penilaian_kelompok` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `penyelesaian_milestone`
--

DROP TABLE IF EXISTS `penyelesaian_milestone`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `penyelesaian_milestone` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kelompok_id` bigint unsigned NOT NULL,
  `milestone_id` bigint unsigned NOT NULL,
  `mata_kuliah_id` bigint unsigned NOT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'belum_dimulai',
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `diverifikasi_oleh` bigint unsigned DEFAULT NULL,
  `diverifikasi_pada` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `penyelesaian_milestone_identitas_unique` (`kelompok_id`,`milestone_id`,`mata_kuliah_id`),
  KEY `penyelesaian_milestone_milestone_id_foreign` (`milestone_id`),
  KEY `penyelesaian_milestone_diverifikasi_oleh_foreign` (`diverifikasi_oleh`),
  KEY `penyelesaian_milestone_matkul_status_index` (`mata_kuliah_id`,`status`),
  CONSTRAINT `penyelesaian_milestone_diverifikasi_oleh_foreign` FOREIGN KEY (`diverifikasi_oleh`) REFERENCES `dosen` (`id`) ON DELETE SET NULL,
  CONSTRAINT `penyelesaian_milestone_kelompok_id_foreign` FOREIGN KEY (`kelompok_id`) REFERENCES `kelompok` (`id`) ON DELETE CASCADE,
  CONSTRAINT `penyelesaian_milestone_mata_kuliah_id_foreign` FOREIGN KEY (`mata_kuliah_id`) REFERENCES `mata_kuliah` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `penyelesaian_milestone_milestone_id_foreign` FOREIGN KEY (`milestone_id`) REFERENCES `milestone` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `penyelesaian_milestone`
--

LOCK TABLES `penyelesaian_milestone` WRITE;
/*!40000 ALTER TABLE `penyelesaian_milestone` DISABLE KEYS */;
INSERT INTO `penyelesaian_milestone` VALUES (1,3,2,1,'selesai',NULL,1,'2026-11-24 05:25:04','2026-11-23 07:16:41','2026-11-24 05:25:04'),(2,3,2,2,'selesai',NULL,1,'2026-11-23 07:16:41','2026-11-23 07:16:41','2026-11-23 07:16:41'),(3,3,2,3,'selesai',NULL,1,'2026-11-24 05:24:51','2026-11-23 07:16:41','2026-11-24 05:24:51');
/*!40000 ALTER TABLE `penyelesaian_milestone` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `periode`
--

DROP TABLE IF EXISTS `periode`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `periode` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_periode` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tahun_akademik` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_mulai` date NOT NULL,
  `tanggal_selesai` date NOT NULL,
  `is_aktif` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `periode`
--

LOCK TABLES `periode` WRITE;
/*!40000 ALTER TABLE `periode` DISABLE KEYS */;
INSERT INTO `periode` VALUES (1,'Ganjil','2026/2027','2026-09-01','2027-01-31',1,'2026-10-28 22:48:18','2026-11-24 16:53:27'),(3,'Genap','2027/2028','2027-01-24','2027-07-24',0,'2026-11-24 15:19:45','2026-11-24 16:48:56');
/*!40000 ALTER TABLE `periode` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `proposal`
--

DROP TABLE IF EXISTS `proposal`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `proposal` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kelompok_id` bigint unsigned NOT NULL,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `latar_belakang` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `tujuan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `metode` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_proposal` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'diajukan',
  `catatan_revisi` text COLLATE utf8mb4_unicode_ci,
  `tanggal_pengajuan` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `proposal_kelompok_id_foreign` (`kelompok_id`),
  CONSTRAINT `proposal_kelompok_id_foreign` FOREIGN KEY (`kelompok_id`) REFERENCES `kelompok` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `proposal`
--

LOCK TABLES `proposal` WRITE;
/*!40000 ALTER TABLE `proposal` DISABLE KEYS */;
INSERT INTO `proposal` VALUES (1,3,'Sistem Monitoring Otomatis Playwright','Deskripsi proposal untuk pengujian interaktivitas.','-','Tujuan proposal pengujian.','-','proposals/oMjrU52ZmMxAdwuDrQcIudSWgRiDKY4Vy9495WVY.pdf','diajukan',NULL,'2026-11-23','2026-11-19 04:54:30','2026-11-23 00:02:48');
/*!40000 ALTER TABLE `proposal` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `riwayat_penugasan_dosen`
--

DROP TABLE IF EXISTS `riwayat_penugasan_dosen`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `riwayat_penugasan_dosen` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kelompok_id` bigint unsigned NOT NULL,
  `dosen_id` bigint unsigned DEFAULT NULL,
  `dosen_sebelumnya_id` bigint unsigned DEFAULT NULL,
  `periode_id` bigint unsigned NOT NULL,
  `koordinator_id` bigint unsigned DEFAULT NULL,
  `aksi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'penugasan',
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `riwayat_penugasan_dosen_kelompok_id_foreign` (`kelompok_id`),
  KEY `riwayat_penugasan_dosen_dosen_id_foreign` (`dosen_id`),
  KEY `riwayat_penugasan_dosen_dosen_sebelumnya_id_foreign` (`dosen_sebelumnya_id`),
  KEY `riwayat_penugasan_dosen_periode_id_foreign` (`periode_id`),
  KEY `riwayat_penugasan_dosen_koordinator_id_foreign` (`koordinator_id`),
  CONSTRAINT `riwayat_penugasan_dosen_dosen_id_foreign` FOREIGN KEY (`dosen_id`) REFERENCES `dosen` (`id`) ON DELETE SET NULL,
  CONSTRAINT `riwayat_penugasan_dosen_dosen_sebelumnya_id_foreign` FOREIGN KEY (`dosen_sebelumnya_id`) REFERENCES `dosen` (`id`) ON DELETE SET NULL,
  CONSTRAINT `riwayat_penugasan_dosen_kelompok_id_foreign` FOREIGN KEY (`kelompok_id`) REFERENCES `kelompok` (`id`) ON DELETE CASCADE,
  CONSTRAINT `riwayat_penugasan_dosen_koordinator_id_foreign` FOREIGN KEY (`koordinator_id`) REFERENCES `koordinator` (`id`) ON DELETE SET NULL,
  CONSTRAINT `riwayat_penugasan_dosen_periode_id_foreign` FOREIGN KEY (`periode_id`) REFERENCES `periode` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `riwayat_penugasan_dosen`
--

LOCK TABLES `riwayat_penugasan_dosen` WRITE;
/*!40000 ALTER TABLE `riwayat_penugasan_dosen` DISABLE KEYS */;
INSERT INTO `riwayat_penugasan_dosen` VALUES (1,2,1,NULL,1,1,'penugasan_baru','Penugasan dosen awal saat kelompok dibuat.','2026-11-14 21:49:57','2026-11-14 21:49:57');
/*!40000 ALTER TABLE `riwayat_penugasan_dosen` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `riwayat_penyelesaian_milestone`
--

DROP TABLE IF EXISTS `riwayat_penyelesaian_milestone`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `riwayat_penyelesaian_milestone` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `penyelesaian_milestone_id` bigint unsigned NOT NULL,
  `dosen_id` bigint unsigned DEFAULT NULL,
  `status_lama` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status_baru` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `riwayat_penyelesaian_milestone_dosen_id_foreign` (`dosen_id`),
  KEY `riwayat_penyelesaian_milestone_index` (`penyelesaian_milestone_id`,`created_at`),
  CONSTRAINT `riwayat_penyelesaian_milestone_dosen_id_foreign` FOREIGN KEY (`dosen_id`) REFERENCES `dosen` (`id`) ON DELETE SET NULL,
  CONSTRAINT `riwayat_penyelesaian_milestone_penyelesaian_milestone_id_foreign` FOREIGN KEY (`penyelesaian_milestone_id`) REFERENCES `penyelesaian_milestone` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `riwayat_penyelesaian_milestone`
--

LOCK TABLES `riwayat_penyelesaian_milestone` WRITE;
/*!40000 ALTER TABLE `riwayat_penyelesaian_milestone` DISABLE KEYS */;
/*!40000 ALTER TABLE `riwayat_penyelesaian_milestone` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `riwayat_proposal`
--

DROP TABLE IF EXISTS `riwayat_proposal`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `riwayat_proposal` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `proposal_id` bigint unsigned NOT NULL,
  `versi` smallint unsigned NOT NULL,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_proposal` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `riwayat_proposal_proposal_id_versi_unique` (`proposal_id`,`versi`),
  CONSTRAINT `riwayat_proposal_proposal_id_foreign` FOREIGN KEY (`proposal_id`) REFERENCES `proposal` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `riwayat_proposal`
--

LOCK TABLES `riwayat_proposal` WRITE;
/*!40000 ALTER TABLE `riwayat_proposal` DISABLE KEYS */;
INSERT INTO `riwayat_proposal` VALUES (1,1,1,'Sistem Monitoring Otomatis Playwright','proposals/EWXdNX0ylEgjkilGmH9otryzGdN5BF9CLyQLPa0b.pdf','diajukan','Pengajuan proposal awal (Versi 01)','2026-11-19 04:54:30','2026-11-19 04:54:30'),(2,1,2,'Sistem Monitoring Otomatis Playwright','proposals/oMjrU52ZmMxAdwuDrQcIudSWgRiDKY4Vy9495WVY.pdf','diajukan','Pembaruan proposal (Versi 02)','2026-11-23 00:02:48','2026-11-23 00:02:48');
/*!40000 ALTER TABLE `riwayat_proposal` ENABLE KEYS */;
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
INSERT INTO `sessions` VALUES ('8UxourvWTimZWYzbHDRcSCjg2t7oUDi80JLrZRFA',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.8078.4 Safari/537.36','eyJfdG9rZW4iOiJmMGFWYmt1bWV0MmdwU2t0eUlxaWlYekFZeFVyaUltazdUOHFiNm01IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==',1795568312),('BeKGO7P52Jz2aKk94pjNxqvoo4zg3vHOQ90nQSHP',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.8078.4 Safari/537.36','eyJfdG9rZW4iOiIyYm9RTmcxOWtkSXlGb0c2ZXBDblhra1BvUXhnbzVreU5wREN5cVI5IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==',1795568316),('dYeth4UK1zlqi8RoLUqajhd6XxXIkuBHtNzyMP3i',1,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJyNGtpd2pPcUFmMndyVHRMQWFqWDFQOUVROHpIRzRpQWdGZmV5MDE4IiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2Rvc2VuXC9rZWxvbXBvayIsInJvdXRlIjoiZG9zZW4ua2Vsb21wb2sifSwibG9naW5fZG9zZW5fNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MSwicGFzc3dvcmRfaGFzaF9kb3NlbiI6ImM2MWE2N2RlMTM1NjU1Mjg1YjUyNzJiYjJkY2MyYTNmOGFhOGYzY2E4ZjM2MDBiNjYxOWQxNTg5ZjU4MGU3MzQiLCJkb3NlbiI6eyJzZW1lc3Rlcl9pZCI6IjEifX0=',1795570823),('ecxivKljQeHunCeclIqiKw2jsZQczXyEIUTNFmnp',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.8078.4 Safari/537.36','eyJfdG9rZW4iOiJjR0dVV1N4OEFlQVkyY0tWWmpPRDJ6MGJyWWJoMUkzRGdwd211V0g4IiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL21haGFzaXN3YVwvZGFzaGJvYXJkIn0sIl9wcmV2aW91cyI6eyJ1cmwiOiJodHRwOlwvXC8xMjcuMC4wLjE6ODAwMFwvbG9naW4iLCJyb3V0ZSI6ImxvZ2luIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1795568302),('gX0gOMTUL4ucN3Sgwjk7i3rnUoOLN0PZExkBrsWp',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.8078.4 Safari/537.36','eyJfdG9rZW4iOiJtWjNWRnpDZUNJOGYwdTg4SHE3ZE5VSHVoeE1QQWh1WjZWdzRmTmpoIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==',1795568311),('LMnPexi9D4wM3JaqtSH9NbVja5tRlg5wPDdf5HKV',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.8078.4 Safari/537.36','eyJfdG9rZW4iOiJTWHRjaVVYajBOZzVnOElxYnRkT0VwMnNFemJVVW9BZ01OMnk1aGQ4IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==',1795568314),('Mt2SLRQPMJql7XnSaIbgeIvoVo64xgGm7stNh14M',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.8078.4 Safari/537.36','eyJfdG9rZW4iOiIwVnNITEtzdjZwVkJLV3NNek50VXBFOUNJblZsS1JOVkswa1dsSEVDIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL21haGFzaXN3YVwvcHJvcG9zYWwifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==',1795568309),('THalq8M2zdDh8odVB5fJd2ubPSNjZOZ2fkpJOzA3',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.8078.4 Safari/537.36','eyJfdG9rZW4iOiJXTmpUZDVCS2s2bE9jb3Z2S1Fhd1lXSGRpaDlBYTA2VDAzTG1kNHBpIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==',1795568313),('uEMLuDD1xGQmAQ3tdLfiJnopLaOxHyae3FsEwnrS',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.8078.4 Safari/537.36','eyJfdG9rZW4iOiI4UDJXdmczNm1wM2xxd1luMTgwcVV3cVBKYTEwejZSampCS3BER054IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==',1795568317),('v4OVpc0XoMl6k1q4SIcVZPoOfH91XgMH5cFIkCvd',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.8078.4 Safari/537.36','eyJfdG9rZW4iOiJQVU9QOEMxMVRJQmdmam45OWdUSXlvTnNjM0Rhb0FHQ29FNm56R1pJIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2Rvc2VuXC9kYXNoYm9hcmQifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==',1795568306),('VeZBjNPaSnnvS1Ol8gUBxMMLqZkPFfmco2bCSQFP',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.8078.4 Safari/537.36','eyJfdG9rZW4iOiJzUFNJVHJQVGZEbm11dzBvc2dEYVFjU1lmdmFWZ3h5TklUeTZ0Y0liIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2tvb3JkaW5hdG9yXC9kYXNoYm9hcmQifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==',1795568307),('VPpP0FWBgbvacTdmSRvv9kQPfaBFkFaOJhDXPtwd',NULL,'127.0.0.1','curl/8.22.0','eyJfdG9rZW4iOiJMQmlQNWczSXN1OHJIbnJhRG1QcndrWGZiZ2dOU2h1U0ZINlhJT3FYIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==',1795568264),('z1McVIj1fUQcUpyoLGw3Zj7EDieFxO1LTwMbdVin',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.8078.4 Safari/537.36','eyJfdG9rZW4iOiJXSnBYdThERlR1V3hsaW05eTlReG5reUVodzdHVDBwM1FwemJacUVyIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==',1795568310);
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
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Test User','test@example.com','2026-10-08 00:56:27','$2y$12$oDreb2SnmW7Iqt3E56PH5ukznlViYPoq8Iea5mjJaua8NGretOqle','Y2MiuVH5xm','2026-10-08 00:56:27','2026-10-08 00:56:27');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'sim_pbl'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-11-25  8:45:35
