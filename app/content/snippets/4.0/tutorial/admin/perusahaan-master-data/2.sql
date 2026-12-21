SET FOREIGN_KEY_CHECKS=0;
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";

DROP TABLE IF EXISTS `a_company`;

CREATE TABLE `a_company` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `utype` enum('Pusat','Cabang') NOT NULL DEFAULT 'Pusat',
  `kode` varchar(16) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `negara` varchar(128) DEFAULT NULL,
  `provinsi` varchar(78) DEFAULT NULL,
  `kabkota` varchar(150) DEFAULT NULL,
  `kecamatan` varchar(78) DEFAULT NULL,
  `desakel` varchar(78) DEFAULT NULL,
  `telp` varchar(24) DEFAULT NULL,
  `is_active` int(1) unsigned NOT NULL DEFAULT 1,
  `is_deleted` int(1) unsigned NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

SET FOREIGN_KEY_CHECKS=1;
