-- --------------------------------------------------------
-- Host:                         localhost
-- Versi server:                 5.7.24 - MySQL Community Server (GPL)
-- OS Server:                    Win64
-- HeidiSQL Versi:               10.2.0.5599
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;

-- membuang struktur untuk view skripsipro_inventaris_bhakti_semesta_qrcode_r1.tbv_barang
-- Membuat tabel sementara untuk menangani kesalahan ketergantungan VIEW
CREATE TABLE `tbv_barang` (
	`id_` INT(11) NOT NULL,
	`jenisRuangan` VARCHAR(2) NOT NULL COLLATE 'utf8mb4_general_ci',
	`detailLab` VARCHAR(2) NOT NULL COLLATE 'utf8mb4_general_ci',
	`idRuang` VARCHAR(2) NOT NULL COMMENT 'diisi khusus ruang kelas dari id tb_ruang' COLLATE 'utf8mb4_general_ci',
	`kodeBarang` VARCHAR(20) NOT NULL COLLATE 'utf8mb4_general_ci',
	`namaBarang` TEXT NOT NULL COLLATE 'utf8mb4_general_ci',
	`jmlSemua` VARCHAR(15) NOT NULL COLLATE 'utf8mb4_general_ci',
	`jmlBaik` VARCHAR(15) NOT NULL COLLATE 'utf8mb4_general_ci',
	`jmlRskRingan` VARCHAR(15) NOT NULL COLLATE 'utf8mb4_general_ci',
	`jmlRskBerat` VARCHAR(15) NOT NULL COLLATE 'utf8mb4_general_ci',
	`jmlPerlu` VARCHAR(15) NOT NULL COLLATE 'utf8mb4_general_ci',
	`created_at` TIMESTAMP NOT NULL,
	`updated_at` TIMESTAMP NULL,
	`namaJenisRuang` VARCHAR(100) NULL COLLATE 'utf8mb4_general_ci',
	`namaSubRuang` VARCHAR(100) NULL COLLATE 'utf8mb4_general_ci',
	`identitasPengelola` VARCHAR(50) NULL COLLATE 'utf8mb4_general_ci',
	`namaPengelola` VARCHAR(100) NULL COLLATE 'latin1_swedish_ci'
) ENGINE=MyISAM;

-- membuang struktur untuk view skripsipro_inventaris_bhakti_semesta_qrcode_r1.tbv_laporanbarang
-- Membuat tabel sementara untuk menangani kesalahan ketergantungan VIEW
CREATE TABLE `tbv_laporanbarang` (
	`id_` INT(11) NOT NULL,
	`jenisRuangan` VARCHAR(2) NOT NULL COLLATE 'utf8mb4_general_ci',
	`detailLab` VARCHAR(2) NOT NULL COLLATE 'utf8mb4_general_ci',
	`idRuang` VARCHAR(2) NOT NULL COMMENT 'diisi khusus ruang kelas dari id tb_ruang' COLLATE 'utf8mb4_general_ci',
	`kodeBarang` VARCHAR(20) NOT NULL COLLATE 'utf8mb4_general_ci',
	`namaBarang` TEXT NOT NULL COLLATE 'utf8mb4_general_ci',
	`jmlSemua` VARCHAR(15) NOT NULL COLLATE 'utf8mb4_general_ci',
	`jmlBaik` VARCHAR(15) NOT NULL COLLATE 'utf8mb4_general_ci',
	`jmlRskRingan` VARCHAR(15) NOT NULL COLLATE 'utf8mb4_general_ci',
	`jmlRskBerat` VARCHAR(15) NOT NULL COLLATE 'utf8mb4_general_ci',
	`jmlPerlu` VARCHAR(15) NOT NULL COLLATE 'utf8mb4_general_ci',
	`created_at` TIMESTAMP NOT NULL,
	`updated_at` TIMESTAMP NULL,
	`namaJenisRuang` VARCHAR(100) NULL COLLATE 'utf8mb4_general_ci',
	`namaSubRuang` VARCHAR(100) NULL COLLATE 'utf8mb4_general_ci'
) ENGINE=MyISAM;

-- membuang struktur untuk view skripsipro_inventaris_bhakti_semesta_qrcode_r1.tbv_laporanruang
-- Membuat tabel sementara untuk menangani kesalahan ketergantungan VIEW
CREATE TABLE `tbv_laporanruang` (
	`id_` INT(11) NOT NULL,
	`jenisRuang` ENUM('1','2','3','4','5','6','7','8','9','10','11','12','13','14') NOT NULL COMMENT '1 = R. Kepsek, 2 = R. Wakasek, 3 = R. TU 4 = R. Kep. Lab/Perpus, 5 = R. Perpus, 6 = R. Laboratorium, 7 = R. Kelas' COLLATE 'utf8mb4_general_ci',
	`detailLabo` VARCHAR(2) NOT NULL COMMENT 'detail lab ' COLLATE 'utf8mb4_general_ci',
	`kodeRuang` VARCHAR(20) NOT NULL COLLATE 'utf8mb4_general_ci',
	`namaRuang` VARCHAR(50) NOT NULL COLLATE 'utf8mb4_general_ci',
	`pengelola` VARCHAR(50) NOT NULL COLLATE 'utf8mb4_general_ci',
	`created_at` TIMESTAMP NOT NULL,
	`updated_at` TIMESTAMP NULL,
	`namaJenisRuang` VARCHAR(100) NULL COLLATE 'utf8mb4_general_ci',
	`namaPengelola` VARCHAR(100) NULL COLLATE 'latin1_swedish_ci',
	`namaSubRuang` VARCHAR(100) NULL COLLATE 'utf8mb4_general_ci'
) ENGINE=MyISAM;

-- membuang struktur untuk view skripsipro_inventaris_bhakti_semesta_qrcode_r1.tbv_pindahbarang
-- Membuat tabel sementara untuk menangani kesalahan ketergantungan VIEW
CREATE TABLE `tbv_pindahbarang` (
	`idUsulan` INT(11) NOT NULL,
	`kodeBarang` VARCHAR(20) NULL COLLATE 'latin1_swedish_ci',
	`namaBarang` MEDIUMTEXT NULL COLLATE 'utf8mb4_general_ci',
	`jmlBaik` INT(4) NULL,
	`validasiBaik` ENUM('Y','N') NULL COMMENT 'N=belum ada;Y=valid' COLLATE 'latin1_swedish_ci',
	`jmlRskRingan` INT(4) NULL,
	`validasiRskRingan` ENUM('Y','N') NULL COMMENT 'N=belum ada;Y=valid' COLLATE 'latin1_swedish_ci',
	`jmlRskBerat` INT(4) NULL,
	`validasiRskBerat` ENUM('Y','N') NULL COMMENT 'N=belum ada;Y=valid' COLLATE 'latin1_swedish_ci',
	`identitasPengusul` VARCHAR(40) NULL COLLATE 'latin1_swedish_ci',
	`namaPengusul` VARCHAR(100) NULL COLLATE 'latin1_swedish_ci',
	`prevJenisRuang` VARCHAR(2) NULL COLLATE 'latin1_swedish_ci',
	`namaPrevJenisRuang` VARCHAR(100) NULL COLLATE 'utf8mb4_general_ci',
	`prevSubRuang` VARCHAR(2) NULL COMMENT 'khusus jenis ruang 6(lab) dan 7(kelas)' COLLATE 'latin1_swedish_ci',
	`namaPrevSubRuang` VARCHAR(100) NULL COLLATE 'utf8mb4_general_ci',
	`nextJenisRuang` VARCHAR(2) NULL COLLATE 'latin1_swedish_ci',
	`namaNextJenisRuang` VARCHAR(100) NULL COLLATE 'utf8mb4_general_ci',
	`namaNextSubRuang` VARCHAR(100) NULL COLLATE 'utf8mb4_general_ci',
	`persetujuan` ENUM('0','1','2','3') NULL COMMENT '0=diusulkan,1=disetujui,2=valid,3=ditolak' COLLATE 'latin1_swedish_ci'
) ENGINE=MyISAM;

-- membuang struktur untuk table skripsipro_inventaris_bhakti_semesta_qrcode_r1.tb_barang
CREATE TABLE IF NOT EXISTS `tb_barang` (
  `id_` int(11) NOT NULL AUTO_INCREMENT,
  `jenisRuangan` varchar(2) NOT NULL,
  `detailLab` varchar(2) NOT NULL,
  `idRuang` varchar(2) NOT NULL COMMENT 'diisi khusus ruang kelas dari id tb_ruang',
  `kodeBarang` varchar(20) NOT NULL,
  `namaBarang` text NOT NULL,
  `jmlSemua` varchar(15) NOT NULL DEFAULT '0',
  `jmlBaik` varchar(15) NOT NULL DEFAULT '0',
  `jmlRskRingan` varchar(15) NOT NULL DEFAULT '0',
  `jmlRskBerat` varchar(15) NOT NULL DEFAULT '0',
  `jmlPerlu` varchar(15) NOT NULL DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_`),
  UNIQUE KEY `Index 2` (`kodeBarang`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COMMENT='sebagai master data barang';

-- Membuang data untuk tabel skripsipro_inventaris_bhakti_semesta_qrcode_r1.tb_barang: ~6 rows (lebih kurang)
/*!40000 ALTER TABLE `tb_barang` DISABLE KEYS */;
INSERT INTO `tb_barang` (`id_`, `jenisRuangan`, `detailLab`, `idRuang`, `kodeBarang`, `namaBarang`, `jmlSemua`, `jmlBaik`, `jmlRskRingan`, `jmlRskBerat`, `jmlPerlu`, `created_at`, `updated_at`) VALUES
	(2, '6', '4', '', '1155505', 'Headset belajar', '5', '2', '2', '1', '3', '2025-12-12 04:50:54', NULL),
	(3, '6', '4', '', '1191350', 'Meja pengajar', '2', '2', '0', '0', '0', '2025-12-12 04:50:54', NULL),
	(4, '6', '5', '', '1189328', 'Mouse kabel', '6', '3', '2', '1', '10', '2025-12-12 04:50:54', NULL),
	(5, '7', '', '4', '1129513', 'Meja dosen', '0', '0', '0', '0', '0', '2025-12-12 04:50:54', NULL),
	(6, '6', '5', '', '1129609', 'Mouse optik logitech', '0', '0', '0', '0', '0', '2025-12-12 04:50:54', NULL),
	(7, '1', '', '', '1157170', 'Meja utama direksi 1', '0', '0', '0', '0', '0', '2025-12-12 04:50:54', NULL);
/*!40000 ALTER TABLE `tb_barang` ENABLE KEYS */;

-- membuang struktur untuk table skripsipro_inventaris_bhakti_semesta_qrcode_r1.tb_datarekap
CREATE TABLE IF NOT EXISTS `tb_datarekap` (
  `id_` int(11) NOT NULL AUTO_INCREMENT,
  `namaBarang` text NOT NULL,
  `kodeBarang` varchar(20) NOT NULL,
  `jenisRuangan` varchar(3) NOT NULL,
  `detailLab` varchar(3) NOT NULL,
  `detailKelas` varchar(20) NOT NULL COMMENT 'kode kelas',
  `jmlSemua` varchar(15) NOT NULL,
  `jmlBaik` varchar(15) NOT NULL,
  `jmlRskRingan` varchar(15) NOT NULL,
  `jmlRskBerat` varchar(15) NOT NULL,
  `jmlPerlu` varchar(15) NOT NULL,
  `ceksnp` varchar(1) NOT NULL,
  PRIMARY KEY (`id_`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='sebagai detail data stok';

-- Membuang data untuk tabel skripsipro_inventaris_bhakti_semesta_qrcode_r1.tb_datarekap: ~0 rows (lebih kurang)
/*!40000 ALTER TABLE `tb_datarekap` DISABLE KEYS */;
/*!40000 ALTER TABLE `tb_datarekap` ENABLE KEYS */;

-- membuang struktur untuk table skripsipro_inventaris_bhakti_semesta_qrcode_r1.tb_listruang
CREATE TABLE IF NOT EXISTS `tb_listruang` (
  `id_` int(11) NOT NULL AUTO_INCREMENT,
  `idRuang` varchar(2) DEFAULT NULL,
  `lab` varchar(2) DEFAULT NULL,
  `jnsRuang` varchar(100) NOT NULL,
  PRIMARY KEY (`id_`)
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COMMENT='sebagai master ruang';

-- Membuang data untuk tabel skripsipro_inventaris_bhakti_semesta_qrcode_r1.tb_listruang: ~18 rows (lebih kurang)
/*!40000 ALTER TABLE `tb_listruang` DISABLE KEYS */;
INSERT INTO `tb_listruang` (`id_`, `idRuang`, `lab`, `jnsRuang`) VALUES
	(1, '1', '', 'Ruang Direksi'),
	(2, '2', '', 'Ruang Wakil Direksi'),
	(3, '3', '', 'Ruang Tata Usaha'),
	(4, '4', '', 'Ruang Kepala Laboratorium'),
	(5, '5', '', 'Ruang Perpustakaan'),
	(6, '6', '', 'Ruang Laboratorium'),
	(7, '7', '', 'Ruang Kelas'),
	(8, '8', '', 'Ruang Dosen'),
	(9, '9', '', 'Tempat Ibadah'),
	(10, '10', '', 'Ruang Bimbingan Konseling'),
	(13, '13', '', 'Toilet'),
	(14, '14', '', 'Gudang'),
	(16, '', '2', 'Laboratorium Kimia'),
	(17, '', '3', 'Laboratorium Fisika'),
	(18, '', '4', 'Laboratorium Bahasa'),
	(19, '', '5', 'Laboratorium Komputer'),
	(20, '', '6', 'Laboratorium Elektronika'),
	(22, '15', NULL, 'Ruang Operator');
/*!40000 ALTER TABLE `tb_listruang` ENABLE KEYS */;

-- membuang struktur untuk table skripsipro_inventaris_bhakti_semesta_qrcode_r1.tb_obrolan
CREATE TABLE IF NOT EXISTS `tb_obrolan` (
  `id_` int(11) NOT NULL AUTO_INCREMENT,
  `id_user` varchar(40) NOT NULL,
  `pesan` text NOT NULL,
  `waktu` varchar(40) NOT NULL,
  PRIMARY KEY (`id_`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COMMENT='tidak digunakan';

-- Membuang data untuk tabel skripsipro_inventaris_bhakti_semesta_qrcode_r1.tb_obrolan: ~5 rows (lebih kurang)
/*!40000 ALTER TABLE `tb_obrolan` DISABLE KEYS */;
INSERT INTO `tb_obrolan` (`id_`, `id_user`, `pesan`, `waktu`) VALUES
	(1, 'Priyadi Admin', 'tes', '2024-10-30 17:10:32'),
	(2, '12123', 'jajal', '2025-12-12 06:12:41'),
	(3, '12123', 'tes', '2025-12-12 06:12:47'),
	(4, '12123', 'meneh', '2025-12-12 06:12:06'),
	(5, '12123', 'satu', '2025-12-12 06:12:58');
/*!40000 ALTER TABLE `tb_obrolan` ENABLE KEYS */;

-- membuang struktur untuk table skripsipro_inventaris_bhakti_semesta_qrcode_r1.tb_pengguna
CREATE TABLE IF NOT EXISTS `tb_pengguna` (
  `id_` int(11) NOT NULL AUTO_INCREMENT,
  `identitas` varchar(40) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `xuser` varchar(50) NOT NULL,
  `xpass` varchar(70) NOT NULL,
  `status` enum('1','0') DEFAULT NULL,
  `level` enum('1','2','3','4','5','6','7','8','9','10','11','12','100') DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id_`),
  UNIQUE KEY `identitas` (`identitas`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=latin1;

-- Membuang data untuk tabel skripsipro_inventaris_bhakti_semesta_qrcode_r1.tb_pengguna: ~8 rows (lebih kurang)
/*!40000 ALTER TABLE `tb_pengguna` DISABLE KEYS */;
INSERT INTO `tb_pengguna` (`id_`, `identitas`, `nama`, `xuser`, `xpass`, `status`, `level`, `created_at`) VALUES
	(1, '12123', 'User Admin', 'user_admin', '$2y$10$nylJaHnqe0FSlz4eIKUqAefAA2/NoQdpHHrCRCOyS/SZoPs35qH2i', '1', '100', NULL),
	(2, '123', 'User Direksi', 'user_direksi', '$2y$10$wtdvevPNdZg3bbCsAxwYQexMNoxFpi/acCu.JJyyoUbcXYpELHj8u', '1', '1', NULL),
	(4, '1234', 'User Dosen 2', 'user_dosen2', '$2y$10$ficMGCh9ugSjlql2Wc3cOepemKv3SV6wmLPuNi08B59UAvnGWH7oW', '1', '8', NULL),
	(6, '1235', 'User Dosen 1', 'user_dosen1', '$2y$10$NCioRZT27nWF/YHDcwQcMeS11bST9jK0hGas7lGy81lMrz0UsGKnG', '1', '8', NULL),
	(7, '1231', 'User Dosen 3', 'user_dosen3', '$2y$10$NCioRZT27nWF/YHDcwQcMeS11bST9jK0hGas7lGy81lMrz0UsGKnG', '1', '8', NULL),
	(8, '123213', 'Aditya Bagus', 'aditya_bagus', '$2y$10$fBGBxGS9zOVMbnOdNV1AFOFowEnIiZOY0vAGV7DMTuaMf9R.LueQ6', '1', '8', NULL),
	(9, '4123123', 'Priyadi', 'priyadi', '$2y$10$8xAreCb1SJhEs71OqZiyhOKEjdOJKzTFEfMWoEb.aSx0I3rOXz0By', '1', '8', '2025-11-02 07:12:03'),
	(10, '31231', 'Aditya', 'aditya_123', '$2y$10$StoYTxbfbwD5WJSIera4jeNbIh.bkVP1IelzGTiKW2L6fpBC4V9R2', '1', '2', '2025-12-18 22:49:03'),
	(11, '412312', 'Aditya_2', 'aditya_direksi_2', '$2y$10$Is3Fd..zEAa/XDqHqBKR5OizJwKdBt28doWj8aGEJkyFIbOGoOzwi', '0', '2', '2025-12-18 22:52:57');
/*!40000 ALTER TABLE `tb_pengguna` ENABLE KEYS */;

-- membuang struktur untuk table skripsipro_inventaris_bhakti_semesta_qrcode_r1.tb_pindahbarang
CREATE TABLE IF NOT EXISTS `tb_pindahbarang` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `kodeBarang` varchar(20) DEFAULT NULL,
  `prevJenisRuang` varchar(2) DEFAULT NULL,
  `nextJenisRuang` varchar(2) DEFAULT NULL,
  `prevSubRuang` varchar(2) DEFAULT NULL COMMENT 'khusus jenis ruang 6(lab) dan 7(kelas)',
  `nextSubRuang` varchar(2) DEFAULT NULL COMMENT 'khusus jenis ruang 6(lab) dan 7(kelas)',
  `jmlBaik` int(4) DEFAULT NULL,
  `validasiBaik` enum('Y','N') DEFAULT NULL COMMENT 'N=belum ada;Y=valid',
  `jmlRskRingan` int(4) DEFAULT NULL,
  `validasiRskRingan` enum('Y','N') DEFAULT NULL COMMENT 'N=belum ada;Y=valid',
  `jmlRskBerat` int(4) DEFAULT NULL,
  `validasiRskBerat` enum('Y','N') DEFAULT NULL COMMENT 'N=belum ada;Y=valid',
  `keterangan` varchar(50) DEFAULT NULL,
  `persetujuan` enum('0','1','2','3') DEFAULT NULL COMMENT '0=diusulkan,1=disetujui,2=valid,3=ditolak',
  `identitasPengusul` varchar(40) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=latin1;

-- Membuang data untuk tabel skripsipro_inventaris_bhakti_semesta_qrcode_r1.tb_pindahbarang: ~3 rows (lebih kurang)
/*!40000 ALTER TABLE `tb_pindahbarang` DISABLE KEYS */;
INSERT INTO `tb_pindahbarang` (`id`, `kodeBarang`, `prevJenisRuang`, `nextJenisRuang`, `prevSubRuang`, `nextSubRuang`, `jmlBaik`, `validasiBaik`, `jmlRskRingan`, `validasiRskRingan`, `jmlRskBerat`, `validasiRskBerat`, `keterangan`, `persetujuan`, `identitasPengusul`, `created_at`, `updated_at`) VALUES
	(8, '1155505', '6', '7', '4', '4', 2, 'Y', 1, 'Y', 1, 'N', 'untuk acara', '1', '1235', '2025-12-12 04:57:56', NULL),
	(9, '1155505', '6', '6', '4', '4', 2, 'N', 2, 'N', 1, 'N', 'Pengembalian', '3', '1235', '2025-12-12 04:57:56', '2025-12-18 21:46:39'),
	(10, '1189328', '6', '6', '5', '4', 3, 'Y', 0, 'N', 0, 'N', 'Untuk kegiatan pelatihan', '1', '1234', '2025-12-12 04:57:56', '2025-12-18 21:47:13');
/*!40000 ALTER TABLE `tb_pindahbarang` ENABLE KEYS */;

-- membuang struktur untuk table skripsipro_inventaris_bhakti_semesta_qrcode_r1.tb_ruang
CREATE TABLE IF NOT EXISTS `tb_ruang` (
  `id_` int(11) NOT NULL AUTO_INCREMENT,
  `jenisRuang` enum('1','2','3','4','5','6','7','8','9','10','11','12','13','14') NOT NULL COMMENT '1 = R. Kepsek, 2 = R. Wakasek, 3 = R. TU 4 = R. Kep. Lab/Perpus, 5 = R. Perpus, 6 = R. Laboratorium, 7 = R. Kelas',
  `detailLabo` varchar(2) NOT NULL COMMENT 'detail lab ',
  `kodeRuang` varchar(20) NOT NULL,
  `namaRuang` varchar(50) NOT NULL,
  `pengelola` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_`),
  UNIQUE KEY `kodeKelas` (`kodeRuang`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4;

-- Membuang data untuk tabel skripsipro_inventaris_bhakti_semesta_qrcode_r1.tb_ruang: ~6 rows (lebih kurang)
/*!40000 ALTER TABLE `tb_ruang` DISABLE KEYS */;
INSERT INTO `tb_ruang` (`id_`, `jenisRuang`, `detailLabo`, `kodeRuang`, `namaRuang`, `pengelola`, `created_at`, `updated_at`) VALUES
	(1, '1', '', '1111111', 'Ruang utama direktur', '123', '2025-12-12 04:49:58', NULL),
	(2, '6', '6', '1174934', 'Laboratorium elektronika dasar', '1234', '2025-12-12 04:49:58', NULL),
	(3, '6', '3', '1193750', 'Ruang pak Ali', '1235', '2025-12-12 04:49:58', NULL),
	(4, '7', '', '1176485', '1.2', '1234', '2025-12-12 04:49:58', NULL),
	(5, '3', '', '1122432', 'Ruang TU umum', '1234', '2025-12-12 04:49:58', NULL),
	(6, '6', '5', '1125489', 'Lab Komputer 1.3', '1234', '2025-12-12 04:49:58', NULL);
/*!40000 ALTER TABLE `tb_ruang` ENABLE KEYS */;

-- membuang struktur untuk table skripsipro_inventaris_bhakti_semesta_qrcode_r1.tb_snplab
CREATE TABLE IF NOT EXISTS `tb_snplab` (
  `id_` int(11) NOT NULL AUTO_INCREMENT,
  `detailRuang` enum('1','2','3','4','5','6') NOT NULL COMMENT '1 = Bio, 2 = Kim, 3 = Fis, 4 = Bhs, 5 = Komp, 6 = IPS',
  `namaDetail` varchar(100) NOT NULL,
  PRIMARY KEY (`id_`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Membuang data untuk tabel skripsipro_inventaris_bhakti_semesta_qrcode_r1.tb_snplab: ~0 rows (lebih kurang)
/*!40000 ALTER TABLE `tb_snplab` DISABLE KEYS */;
/*!40000 ALTER TABLE `tb_snplab` ENABLE KEYS */;

-- membuang struktur untuk table skripsipro_inventaris_bhakti_semesta_qrcode_r1.tb_usulan
CREATE TABLE IF NOT EXISTS `tb_usulan` (
  `id_` int(11) NOT NULL AUTO_INCREMENT,
  `id_pengusul` varchar(40) NOT NULL,
  `namaBarang` text NOT NULL,
  `jmlBarang` varchar(12) NOT NULL,
  `kiraHarga` varchar(15) NOT NULL,
  `jmlHarga` varchar(15) NOT NULL,
  `keperluan` text NOT NULL,
  `status` enum('1','2','3','0') NOT NULL,
  PRIMARY KEY (`id_`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Membuang data untuk tabel skripsipro_inventaris_bhakti_semesta_qrcode_r1.tb_usulan: ~0 rows (lebih kurang)
/*!40000 ALTER TABLE `tb_usulan` DISABLE KEYS */;
/*!40000 ALTER TABLE `tb_usulan` ENABLE KEYS */;

-- membuang struktur untuk table skripsipro_inventaris_bhakti_semesta_qrcode_r1.tb_wakalist
CREATE TABLE IF NOT EXISTS `tb_wakalist` (
  `id_` int(11) NOT NULL AUTO_INCREMENT,
  `namaJabatan` varchar(50) NOT NULL,
  `id_waka` varchar(1) NOT NULL,
  PRIMARY KEY (`id_`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4;

-- Membuang data untuk tabel skripsipro_inventaris_bhakti_semesta_qrcode_r1.tb_wakalist: ~3 rows (lebih kurang)
/*!40000 ALTER TABLE `tb_wakalist` DISABLE KEYS */;
INSERT INTO `tb_wakalist` (`id_`, `namaJabatan`, `id_waka`) VALUES
	(1, 'Waka Kurikulum', '1'),
	(2, 'Waka Kemahasiswaan', '2'),
	(3, 'Waka Sarpras', '3');
/*!40000 ALTER TABLE `tb_wakalist` ENABLE KEYS */;

-- membuang struktur untuk view skripsipro_inventaris_bhakti_semesta_qrcode_r1.tbv_barang
-- Menghapus tabel sementara dan menciptakan struktur VIEW terakhir
DROP TABLE IF EXISTS `tbv_barang`;
CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `tbv_barang` AS SELECT *,
(select jnsRuang from tb_listRuang where idRuang = tb_barang.jenisRuangan) as namaJenisRuang,
CASE 
      WHEN tb_barang.jenisRuangan = 6 THEN 
		  (select jnsRuang from tb_listRuang where tb_listRuang.lab = tb_barang.detailLab)
      WHEN tb_barang.jenisRuangan = 7 THEN 
		  (select namaRuang from tb_ruang where tb_ruang.id_ = tb_barang.idRuang limit 1) 
      ELSE '-'
END AS namaSubRuang,

CASE 
      WHEN tb_barang.jenisRuangan = 6 THEN 
		  (select pengelola from tb_ruang where tb_ruang.detailLabo = tb_barang.detailLab limit 1)
      WHEN tb_barang.jenisRuangan = 7 THEN 
		  (select pengelola from tb_ruang where tb_ruang.id_ = tb_barang.idRuang limit 1) 
      ELSE 
      (select pengelola from tb_ruang where tb_ruang.jenisRuang = tb_barang.jenisRuangan limit 1)
END AS identitasPengelola,

(select nama from tb_pengguna where tb_pengguna.identitas = identitasPengelola) as namaPengelola

from tb_barang ;

-- membuang struktur untuk view skripsipro_inventaris_bhakti_semesta_qrcode_r1.tbv_laporanbarang
-- Menghapus tabel sementara dan menciptakan struktur VIEW terakhir
DROP TABLE IF EXISTS `tbv_laporanbarang`;
CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `tbv_laporanbarang` AS SELECT *,
(select jnsRuang from tb_listRuang where idRuang = tb_barang.jenisRuangan) as namaJenisRuang,

CASE 
      WHEN tb_barang.jenisRuangan = 6 THEN 
		  (select jnsRuang from tb_listRuang where tb_listRuang.lab = tb_barang.detailLab)
      WHEN tb_barang.jenisRuangan = 7 THEN 
		  (select namaRuang from tb_ruang where tb_ruang.id_ = tb_barang.idRuang limit 1) 
      ELSE '-'
END AS namaSubRuang

 from tb_barang ;

-- membuang struktur untuk view skripsipro_inventaris_bhakti_semesta_qrcode_r1.tbv_laporanruang
-- Menghapus tabel sementara dan menciptakan struktur VIEW terakhir
DROP TABLE IF EXISTS `tbv_laporanruang`;
CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `tbv_laporanruang` AS SELECT *,

(select jnsRuang from tb_listRuang where tb_listRuang.idRuang = tb_ruang.jenisRuang) as namaJenisRuang,
(select nama from tb_pengguna where tb_pengguna.identitas = tb_ruang.pengelola) as namaPengelola,

CASE 
      WHEN tb_ruang.jenisRuang = 6 THEN 
		  (select jnsRuang from tb_listRuang where tb_listRuang.lab = tb_ruang.detailLabo)
      WHEN tb_ruang.jenisRuang = 7 THEN 
		  tb_ruang.namaRuang 
      ELSE '-'
END AS namaSubRuang


 from tb_ruang ;

-- membuang struktur untuk view skripsipro_inventaris_bhakti_semesta_qrcode_r1.tbv_pindahbarang
-- Menghapus tabel sementara dan menciptakan struktur VIEW terakhir
DROP TABLE IF EXISTS `tbv_pindahbarang`;
CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `tbv_pindahbarang` AS SELECT 
tb_pindahbarang.id as idUsulan,
tb_pindahbarang.kodeBarang,
(select namaBarang from tb_barang where kodeBarang = tb_pindahbarang.kodeBarang) as namaBarang,

tb_pindahbarang.jmlBaik,
tb_pindahbarang.validasiBaik,
tb_pindahbarang.jmlRskRingan,
tb_pindahbarang.validasiRskRingan,
tb_pindahbarang.jmlRskBerat,
tb_pindahbarang.validasiRskBerat,

tb_pindahbarang.identitasPengusul,
(select nama from tb_pengguna where tb_pengguna.identitas = tb_pindahbarang.identitasPengusul) as namaPengusul,

tb_pindahbarang.prevJenisRuang,
(select jnsRuang from tb_listRuang where idRuang = tb_pindahbarang.prevJenisRuang) as namaPrevJenisRuang,

tb_pindahbarang.prevSubRuang,
		CASE 
        WHEN tb_pindahbarang.prevJenisRuang = 6 THEN (select jnsRuang from tb_listRuang where lab = tb_pindahbarang.prevSubRuang)
        WHEN tb_pindahbarang.prevJenisRuang = 7 THEN (select namaRuang from tb_ruang where tb_ruang.id_ = tb_pindahbarang.prevSubRuang limit 1) 
        ELSE '-'
    END AS namaPrevSubRuang,
    
    tb_pindahbarang.nextJenisRuang,
(select jnsRuang from tb_listRuang where idRuang = tb_pindahbarang.nextJenisRuang) as namaNextJenisRuang,

CASE 
        WHEN tb_pindahbarang.nextJenisRuang = 6 THEN (select jnsRuang from tb_listRuang where lab = tb_pindahbarang.nextSubRuang limit 1)
        WHEN tb_pindahbarang.nextJenisRuang = 7 THEN (select namaRuang from tb_ruang where tb_ruang.id_ = tb_pindahbarang.nextSubRuang limit 1) 
        ELSE '-'
    END AS namaNextSubRuang,
    

    tb_pindahbarang.persetujuan

 
from tb_pindahBarang ;

/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IF(@OLD_FOREIGN_KEY_CHECKS IS NULL, 1, @OLD_FOREIGN_KEY_CHECKS) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
