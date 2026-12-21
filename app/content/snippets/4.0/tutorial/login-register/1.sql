SET FOREIGN_KEY_CHECKS=0;
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";

DROP TABLE IF EXISTS `b_user`;
CREATE TABLE `b_user` (
  `id` int(6) unsigned NOT NULL AUTO_INCREMENT,
  `email` varchar(255) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `nama` varchar(78) DEFAULT NULL,
  `alamat` varchar(78) DEFAULT NULL,
  `cdate` datetime DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `is_active` int(1) unsigned DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=70 DEFAULT CHARSET=utf8mb4;
SET FOREIGN_KEY_CHECKS=1;
