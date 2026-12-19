-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: keuangan_rayon
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `detail_pelayan_pk`
--

DROP TABLE IF EXISTS `detail_pelayan_pk`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `detail_pelayan_pk` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `ibadah_id` int(11) NOT NULL,
  `peran_pelayan` varchar(100) NOT NULL,
  `nama_pelayan` varchar(150) NOT NULL,
  `jumlah_nominal` decimal(12,2) NOT NULL DEFAULT 0.00,
  PRIMARY KEY (`id`),
  KEY `ibadah_id` (`ibadah_id`),
  CONSTRAINT `detail_pelayan_pk_ibfk_1` FOREIGN KEY (`ibadah_id`) REFERENCES `ibadah_rayon` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `detail_pelayan_pk`
--

LOCK TABLES `detail_pelayan_pk` WRITE;
/*!40000 ALTER TABLE `detail_pelayan_pk` DISABLE KEYS */;
INSERT INTO `detail_pelayan_pk` VALUES (4,3,'PK Pel. Firman','Bpk Wanma',50000.00),(5,3,'PK Pel. Pujian','Anet Wanma',25000.00);
/*!40000 ALTER TABLE `detail_pelayan_pk` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ibadah_rayon`
--

DROP TABLE IF EXISTS `ibadah_rayon`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `ibadah_rayon` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tanggal` date NOT NULL,
  `lokasi_tuan_rumah` varchar(150) NOT NULL,
  `alamat_ibadah` varchar(255) DEFAULT NULL,
  `nama_rayon` varchar(100) NOT NULL,
  `hadir_dewasa` int(11) NOT NULL DEFAULT 0,
  `hadir_anak_anak` int(11) NOT NULL DEFAULT 0,
  `kehadiran_laki_laki` int(11) DEFAULT 0,
  `kehadiran_perempuan` int(11) DEFAULT 0,
  `total_kehadiran` int(11) GENERATED ALWAYS AS (`kehadiran_laki_laki` + `kehadiran_perempuan`) STORED,
  `total_persembahan` decimal(12,2) NOT NULL DEFAULT 0.00,
  `kas_rayon_nominal` decimal(12,2) NOT NULL DEFAULT 0.00,
  `kas_jemaat_nominal` decimal(12,2) NOT NULL DEFAULT 0.00,
  `kas_pembangunan` decimal(12,2) NOT NULL DEFAULT 0.00,
  `sisa_saldo` decimal(12,2) NOT NULL DEFAULT 0.00,
  `akhir_dari_potong_pk` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total_keseluruhan` decimal(12,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ibadah_rayon`
--

LOCK TABLES `ibadah_rayon` WRITE;
/*!40000 ALTER TABLE `ibadah_rayon` DISABLE KEYS */;
INSERT INTO `ibadah_rayon` VALUES (3,'2026-12-03','Kel. L B Raweyai',NULL,'IBADAH RAYON 2 GBI PATMOS KLOOFKAMP JPR',12,11,0,0,0,250000.00,200000.00,50000.00,100000.00,200000.00,125000.00,0.00,'2026-12-02 05:13:49');
/*!40000 ALTER TABLE `ibadah_rayon` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pengeluaran_kas_rayon`
--

DROP TABLE IF EXISTS `pengeluaran_kas_rayon`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `pengeluaran_kas_rayon` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `tanggal` date NOT NULL,
  `nama_barang` varchar(150) NOT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  `jumlah_unit` int(11) NOT NULL DEFAULT 1,
  `nominal_pengeluaran` decimal(15,2) NOT NULL DEFAULT 0.00,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pengeluaran_kas_rayon`
--

LOCK TABLES `pengeluaran_kas_rayon` WRITE;
/*!40000 ALTER TABLE `pengeluaran_kas_rayon` DISABLE KEYS */;
/*!40000 ALTER TABLE `pengeluaran_kas_rayon` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-19  9:35:31
