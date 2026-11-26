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


-- Dumping database structure for playzone_rental
CREATE DATABASE IF NOT EXISTS `playzone_rental` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `playzone_rental`;

-- Dumping structure for table playzone_rental.bookings
CREATE TABLE IF NOT EXISTS `bookings` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `ps_id` int NOT NULL,
  `tanggal` date NOT NULL,
  `jam_mulai` time NOT NULL,
  `durasi` int NOT NULL,
  `jam_selesai` time NOT NULL,
  `total_harga` int NOT NULL,
  `status` varchar(30) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `ps_id` (`ps_id`),
  CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`ps_id`) REFERENCES `ps` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table playzone_rental.bookings: ~8 rows (approximately)
INSERT INTO `bookings` (`id`, `user_id`, `ps_id`, `tanggal`, `jam_mulai`, `durasi`, `jam_selesai`, `total_harga`, `status`) VALUES
	(1, 4, 5, '2026-11-21', '19:00:00', 3, '22:00:00', 21000, 'menunggu'),
	(10, 5, 5, '2026-11-21', '22:00:00', 2, '00:00:00', 14000, 'sedang_bermain'),
	(11, 5, 5, '2026-11-22', '10:00:00', 3, '13:00:00', 21000, 'dikonfirmasi'),
	(12, 5, 6, '2026-11-23', '14:00:00', 2, '16:00:00', 20000, 'dibatalkan'),
	(13, 6, 2, '2026-11-28', '05:14:00', 3, '08:14:00', 9000, 'dikonfirmasi'),
	(14, 6, 1, '2026-12-01', '01:45:00', 4, '05:45:00', 12000, 'dikonfirmasi'),
	(15, 6, 3, '2026-11-30', '02:02:00', 6, '08:02:00', 30000, 'dibatalkan'),
	(16, 6, 4, '2026-11-28', '06:15:00', 5, '11:15:00', 35000, 'dikonfirmasi');

-- Dumping structure for table playzone_rental.payments
CREATE TABLE IF NOT EXISTS `payments` (
  `id` int NOT NULL AUTO_INCREMENT,
  `booking_id` int NOT NULL,
  `metode` varchar(30) NOT NULL,
  `bukti_pembayaran` varchar(255) DEFAULT NULL,
  `status` varchar(20) NOT NULL,
  `tanggal_bayar` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `booking_id` (`booking_id`),
  CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table playzone_rental.payments: ~4 rows (approximately)
INSERT INTO `payments` (`id`, `booking_id`, `metode`, `bukti_pembayaran`, `status`, `tanggal_bayar`) VALUES
	(5, 11, 'QRIS', '1795441998_Screenshot 2026-10-03 172815.png', 'diterima', '2026-11-23 13:53:18'),
	(6, 14, 'Cash', '1795708242_Screenshot 2026-10-09 222518.png', 'diterima', '2026-11-26 15:50:42'),
	(7, 15, 'Cash', NULL, 'ditolak', '2026-11-26 16:02:26'),
	(8, 16, 'E-Wallet', '1795709541_Screenshot 2026-10-18 183436.png', 'diterima', '2026-11-26 16:12:21');

-- Dumping structure for table playzone_rental.ps
CREATE TABLE IF NOT EXISTS `ps` (
  `id` int NOT NULL AUTO_INCREMENT,
  `kode_ps` varchar(20) NOT NULL,
  `jenis_ps` varchar(10) NOT NULL,
  `harga_per_jam` int NOT NULL,
  `status` varchar(20) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kode_ps` (`kode_ps`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table playzone_rental.ps: ~6 rows (approximately)
INSERT INTO `ps` (`id`, `kode_ps`, `jenis_ps`, `harga_per_jam`, `status`) VALUES
	(1, 'PS2-01', 'PS2', 3000, 'tersedia'),
	(2, 'PS2-02', 'PS2', 3000, 'tersedia'),
	(3, 'PS3-01', 'PS3', 5000, 'tersedia'),
	(4, 'PS4-01', 'PS4', 7000, 'tersedia'),
	(5, 'PS4-02', 'PS4', 7000, 'tersedia'),
	(6, 'PS5-01', 'PS5', 10000, 'tersedia'),
	(7, 'PS5-02', 'PS5', 12000, 'tersedia');

-- Dumping structure for table playzone_rental.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `foto_profil` varchar(255) DEFAULT NULL,
  `role` varchar(20) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table playzone_rental.users: ~4 rows (approximately)
INSERT INTO `users` (`id`, `nama`, `username`, `password`, `no_hp`, `foto_profil`, `role`) VALUES
	(1, 'Customer Test', 'customer1', '123456', '081234567890', NULL, 'customer'),
	(2, 'Admin Playzone', 'admin1', '$2y$10$.dn4fcs6LPjcJr8sAJsX/uoyD8vXaJBQwSur3sr.howjgaBXwpdem', '081234567891', NULL, 'admin'),
	(3, 'Budi', 'budi', '$2y$10$PKV7cDjBn8XVo6brXOaQbOCQCft.AYT9wVzUz0Worn2wr0/WDtXuS', '081234567890', NULL, 'customer'),
	(4, 'Budi Test', 'budi2', '$2y$10$PggV3HXW9oMvaNhg3ZeDN.ZDt/mNMkw/Mer7XzaNH3Y7vDNqSiZCu', '08123456474', NULL, 'customer'),
	(5, 'Agung Ganteng', 'agung', '$2y$10$zeCERqHYkmrmLt4AgB14a.3zpTaZDT5pu3YCWmZDZmDHngq8jCnVa', '084456633223', '', 'customer'),
	(6, 'Nabil Rizqullah', 'Bllrrysshh_', '$2y$10$vNo2TYqH.Ke1O4uscCQm0.nN4cJIw3EWpxyCy0SkTHwH1pKhXleCa', '085242452678', '1795629145_WhatsApp Image 2026-11-26 at 00.51.57.jpeg', 'customer');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
