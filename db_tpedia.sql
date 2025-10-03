-- DROP ALL TABLES JIKA ADA
DROP TABLE IF EXISTS `cache`;
DROP TABLE IF EXISTS `cache_locks`;
DROP TABLE IF EXISTS `failed_jobs`;
DROP TABLE IF EXISTS `job_batches`;
DROP TABLE IF EXISTS `jobs`;
DROP TABLE IF EXISTS `m_dokumen_pengertian`;
DROP TABLE IF EXISTS `m_pengertian`;
DROP TABLE IF EXISTS `m_user`;
DROP TABLE IF EXISTS `migrations`;
DROP TABLE IF EXISTS `password_reset_tokens`;
DROP TABLE IF EXISTS `sessions`;

-- CACHE
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `cache` VALUES 
('5c785c036466adea360111aa28563bfd556b5fba','i:1;',1747108194),
('5c785c036466adea360111aa28563bfd556b5fba:timer','i:1747108194;',1747108194);

-- CACHE LOCKS
CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- FAILED JOBS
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

-- JOB BATCHES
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

-- JOBS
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

-- m_pengertian HARUS DIBUAT SEBELUM m_dokumen_pengertian
CREATE TABLE `m_pengertian` (
  `id_pengertian` BIGINT NOT NULL AUTO_INCREMENT,
  `kata` VARCHAR(255) DEFAULT NULL,
  `deskripsi` TEXT,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_pengertian`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `m_pengertian` VALUES 
(2,'Accu','Accu, adalah sumber tenaga listrik DC','2025-05-11 11:44:23','2025-05-11 15:27:56'),
(4,'AC','AC pendingin cabin mobil','2025-05-11 12:07:55','2025-05-13 04:35:02'),
(5,'Crocodile','Adalah bagian utama untuk sistem bonding','2025-05-11 13:31:00','2025-05-11 15:28:36');

-- m_dokumen_pengertian (SETELAH m_pengertian)
CREATE TABLE `m_dokumen_pengertian` (
  `id_dokumen_pengertian` BIGINT NOT NULL AUTO_INCREMENT,
  `id_pengertian` BIGINT NOT NULL,
  `file_dokumen` VARCHAR(255) DEFAULT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_dokumen_pengertian`),
  KEY `id_pengertian` (`id_pengertian`),
  CONSTRAINT `m_dokumen_pengertian_ibfk_1` 
    FOREIGN KEY (`id_pengertian`) REFERENCES `m_pengertian` (`id_pengertian`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `m_dokumen_pengertian` VALUES 
(13,4,'dokumen-pengertian/B9uPPeWWBcs7qipIcdUVSImTkGSG89pa3KmhA5dR.jpg','2025-05-11 15:29:31','2025-05-11 15:29:31'),
(14,2,'dokumen-pengertian/JOeRHhe0FMlDQu6WLSv5t7tTZpPEkzStRApVp739.jpg','2025-05-11 15:30:05','2025-05-11 15:30:05'),
(15,5,'dokumen-pengertian/pWZm54r1KXxk5LevboMKQvBw3F63IlYicGKKTKkB.jpg','2025-05-11 15:30:48','2025-05-11 15:30:48');

-- m_user
CREATE TABLE `m_user` (
  `id_user` bigint NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('ADMIN','USER') DEFAULT 'USER',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `m_user` VALUES 
(1,'Rendi','admin@gmail.com','$2y$12$SBOGRfjBKN7TWagu4/nhgu9YgU8NHVEtyTU3sKas75z557eb67OrK','ADMIN','2025-05-08 18:38:44','2025-05-13 04:13:14'),
(4,'Sunny Jhonin','sunny@gmail.com','$2y$12$aFRpiGMTWOMEp/m4JfNuZ..PgbQm4ioqjkNo7J93iTIHg8LAyt2Xq','USER','2025-05-11 13:27:32','2025-05-13 04:37:18');

-- migrations
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `migrations` VALUES 
(4,'0001_01_01_000000_create_users_table',1),
(5,'0001_01_01_000001_create_cache_table',1),
(6,'0001_01_01_000002_create_jobs_table',1);

-- password_reset_tokens
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- sessions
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

DROP TABLE IF EXISTS `t_trouble`;
CREATE TABLE `t_trouble` (
  `id_trouble` BIGINT NOT NULL AUTO_INCREMENT,
  `kerusakan` VARCHAR(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tructive` VARCHAR(255) DEFAULT NULL,
  `sistem_operasi` VARCHAR(255) DEFAULT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_trouble`)
) ENGINE=InnoDB AUTO_INCREMENT=14 
  DEFAULT CHARSET=utf8mb4 
  COLLATE=utf8mb4_unicode_ci;

LOCK TABLES `t_trouble` WRITE;
INSERT INTO `t_trouble` (`id_trouble`, `kerusakan`, `tructive`, `sistem_operasi`, `created_at`, `updated_at`) VALUES
  (7, 'Lampu Indikator Interlock Statick Underwing Coupler nyala, Underwing Coupler sudah dikembalikan (stowed)', 'Hino', 'SSB', '2025-05-11 14:29:06', '2025-05-11 14:29:06'),
  (8, 'Lampu Indikator Interlock Statick reel nyala, bonding cable sudah dikembalikan (stowed)', 'Hino', 'SSB', '2025-05-11 15:14:37', '2025-05-11 15:14:37');
UNLOCK TABLES;

DROP TABLE IF EXISTS `t_langkah_periksa`;
CREATE TABLE `t_langkah_periksa` (
  `id_langkah_periksa` BIGINT NOT NULL AUTO_INCREMENT,
  `id_trouble` BIGINT NOT NULL,
  `langkah_periksa` TEXT,
  `hasil` TEXT,
  `diagnosa` TEXT,
  `langkah_perbaikan` TEXT,
  `status` ENUM('YA','TIDAK') NOT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_langkah_periksa`),
  KEY `fk_trouble` (`id_trouble`),
  CONSTRAINT `fk_trouble` FOREIGN KEY (`id_trouble`) 
    REFERENCES `t_trouble` (`id_trouble`) 
    ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=38 
  DEFAULT CHARSET=utf8mb4 
  COLLATE=utf8mb4_unicode_ci;

LOCK TABLES `t_langkah_periksa` WRITE;
INSERT INTO `t_langkah_periksa` (`id_langkah_periksa`, `id_trouble`, `langkah_periksa`, `hasil`, `diagnosa`, `langkah_perbaikan`, `status`, `created_at`, `updated_at`) VALUES
(28, 7, 'Pastikan pin pada UWC menyentuh body sensor', 'Misal, untuk langkah periksa 1: ditemukan/tidak/ada/tidak', 'Tidak menyentuh body, lampu indikator tidak menyala, atur ring proxy sampai menyentuh body pin UWC', '-', 'YA', '2025-05-11 14:32:07', '2025-05-11 14:33:40'),
(29, 7, 'Pastikan lampu indikator pada proximity masih aktif', '-', 'Tidak aktif, proxy rusak, ganti proxy', '-', 'YA', '2025-05-11 14:32:07', '2025-05-13 04:02:13'),
(30, 7, 'Periksa jalur micro smart relay tidak dalam keadaan fault', '-', 'Fault, terdapat short pada jalur pin proxy/ cable proximity, ganti cable proximity', '-', 'TIDAK', '2025-05-11 14:32:07', '2025-05-11 17:17:06'),
(31, 7, 'Periksa jalur ray out PLC apakah terdapat indikator fault', '-', 'Fault, jalur cable dari micro smart relay kemungkinan mengalami korosi atau lembab, bersihkan cable', '-', 'TIDAK', '2025-05-11 14:32:07', '2025-05-11 17:17:13'),
(32, 8, 'Pastikan crocodilenya tidak mengalami korosi', 'Misal, untuk langkah periksa 1: ditemukan/tidak/ada/tidak', 'Per hasil langkah periksa, misal: untuk langkah 1: terjadinya penghambatan arus akibat korosi', 'Per hasil diagnosa, misal langkah 1: Bersihkan korosi atau ganti crocodile', 'YA', '2025-05-11 15:19:20', '2025-05-11 15:19:20'),
(33, 8, 'Pastikan resistansi cable terhubung atau tidak terjadi perubahan hasil yang signifikan saat melakukan pengukuran (pastikan skun cable tidak dalam keadaan korosi, pada sisi crocodile dan pada bodi roll cable/serat cable tidak mengalami putus)', '-', '-', '-', 'TIDAK', '2025-05-11 15:19:20', '2025-05-11 15:19:20'),
(34, 8, 'Pastikan pin pada roll cable masih panjang/belum mengalami keausan (lepas baut pengancing cable pada bodi roll cable)', '-', '-', '-', 'TIDAK', '2025-05-11 15:19:20', '2025-05-11 15:19:20'),
(35, 8, 'Pastikan indikator interface masih aktif (lampu led merah)', '-', '-', '-', 'TIDAK', '2025-05-11 15:19:20', '2025-05-11 15:19:39'),
(36, 8, 'Pastikan tidak terdapat short bonding cable yang mengarah pada jalur PLC (terdapat aliran arus yang tidak normal mengarah ke PLC)', '-', '-', '-', 'TIDAK', '2025-05-11 15:19:20', '2025-05-11 15:19:20'),
(37, 7, 'Pastikan tidak terdapat short bonding cable yang mengarah pada jalur PLC (terdapat aliran arus yang tidak normal mengarah ke PLC)', 'Misal, untuk langkah periksa 1: ditemukan/tidak/ada/tidak', 'Misal, untuk langkah periksa 1: ditemukan/tidak/ada/tidak', 'ditemukan/tidak/ada/tidak', 'YA', '2025-05-13 04:03:54', '2025-05-13 04:12:21');
UNLOCK TABLES;

DROP TABLE IF EXISTS `t_dokumen_periksa`;
CREATE TABLE `t_dokumen_periksa` (
  `id_dokumen_periksa` BIGINT NOT NULL AUTO_INCREMENT,
  `id_langkah_periksa` BIGINT NOT NULL,
  `file_dokumen` VARCHAR(255) DEFAULT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_dokumen_periksa`),
  KEY `fk_langkah_periksa` (`id_langkah_periksa`),
  CONSTRAINT `fk_langkah_periksa` FOREIGN KEY (`id_langkah_periksa`) 
    REFERENCES `t_langkah_periksa` (`id_langkah_periksa`) 
    ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=28 
  DEFAULT CHARSET=utf8mb4 
  COLLATE=utf8mb4_unicode_ci;

LOCK TABLES `t_dokumen_periksa` WRITE;
INSERT INTO `t_dokumen_periksa` (`id_dokumen_periksa`, `id_langkah_periksa`, `file_dokumen`, `created_at`, `updated_at`) VALUES
  (24, 28, 'dokumen-periksa/Pi8AveSuSorKMOQ3aSMrnUOmOGQfwWwzyKMdZ9A2.jpg', '2025-05-11 14:40:50', '2025-05-11 14:40:50'),
  (25, 29, 'dokumen-periksa/hGybFVTe4DSbQHqRshxzz29nlM56L8yKz92SPTLa.png', '2025-05-11 14:41:24', '2025-05-11 14:41:24'),
  (27, 37, 'dokumen-periksa/bjE9EaRWvr1gprYc9AKtOHpETFMFh6u9krnWlhg6.png', '2025-05-13 04:10:55', '2025-05-13 04:10:55');
UNLOCK TABLES;