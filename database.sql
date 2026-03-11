-- Database Export for Arsip Data
-- Silakan import file ini melalui phpMyAdmin

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `users` (Default Admin: admin/admin123)
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `created_at`, `updated_at`) VALUES
(1, 'admin', '$2y$10$8v8z8z8z8z8z8z8z8z8z8u5u8z8z8z8z8z8z8z8z8z8z8z8z8z8z', 'admin', NOW(), NOW());
-- Note: Password di atas adalah placeholder, silakan ganti jika perlu. 
-- Disarankan register user baru melalui aplikasi.

-- --------------------------------------------------------

--
-- Struktur dari tabel `pendaftaran`
--

CREATE TABLE `pendaftaran` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` varchar(50) DEFAULT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `nik` char(16) NOT NULL,
  `nip` varchar(20) DEFAULT NULL,
  `jenis_kelamin` enum('L','P') NOT NULL,
  `agama` varchar(50) DEFAULT NULL,
  `kabupaten` varchar(100) DEFAULT NULL,
  `kecamatan` varchar(100) DEFAULT NULL,
  `desa_kelurahan` varchar(100) DEFAULT NULL,
  `alamat_lengkap` text DEFAULT NULL,
  `jenis_pendaftaran` varchar(50) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `nomor_hp` varchar(20) DEFAULT NULL,
  `ktp_file` varchar(255) DEFAULT NULL,
  `ijazah_file` varchar(255) DEFAULT NULL,
  `transkrip_file` varchar(255) DEFAULT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `nilai` int(11) DEFAULT NULL,
  `keterangan_ktp` text DEFAULT NULL,
  `keterangan_ijazah` text DEFAULT NULL,
  `keterangan_transkrip` text DEFAULT NULL,
  `lokasi_tes` varchar(255) DEFAULT NULL,
  `waktu_tes` varchar(100) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `c1` int(11) DEFAULT 0,
  `c2` int(11) DEFAULT 0,
  `c3` int(11) DEFAULT 0,
  `c4` int(11) DEFAULT 0,
  `nilai_ktp` int(11) DEFAULT 0,
  `nilai_ijazah` int(11) DEFAULT 0,
  `nilai_transkrip` int(11) DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `upload_documents`
--

CREATE TABLE `upload_documents` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` varchar(50) DEFAULT NULL,
  `user_id` int(11) UNSIGNED DEFAULT NULL,
  `dokumen1_keterangan` text DEFAULT NULL,
  `dokumen1_bobot` int(11) DEFAULT 0,
  `dokumen1_file` varchar(255) DEFAULT NULL,
  `dokumen1_status` varchar(20) DEFAULT NULL,
  `dokumen2_keterangan` text DEFAULT NULL,
  `dokumen2_bobot` int(11) DEFAULT 0,
  `dokumen2_file` varchar(255) DEFAULT NULL,
  `dokumen2_status` varchar(20) DEFAULT NULL,
  `dokumen3_keterangan` text DEFAULT NULL,
  `dokumen3_bobot` int(11) DEFAULT 0,
  `dokumen3_file` varchar(255) DEFAULT NULL,
  `dokumen3_status` varchar(20) DEFAULT NULL,
  `dokumen4_keterangan` text DEFAULT NULL,
  `dokumen4_bobot` int(11) DEFAULT 0,
  `dokumen4_file` varchar(255) DEFAULT NULL,
  `dokumen4_status` varchar(20) DEFAULT NULL,
  `dokumen5_keterangan` text DEFAULT NULL,
  `dokumen5_bobot` int(11) DEFAULT 0,
  `dokumen5_file` varchar(255) DEFAULT NULL,
  `dokumen5_status` varchar(20) DEFAULT NULL,
  `dokumen6_keterangan` text DEFAULT NULL,
  `dokumen6_bobot` int(11) DEFAULT 0,
  `dokumen6_file` varchar(255) DEFAULT NULL,
  `dokumen6_status` varchar(20) DEFAULT NULL,
  `dokumen7_keterangan` text DEFAULT NULL,
  `dokumen7_bobot` int(11) DEFAULT 0,
  `dokumen7_file` varchar(255) DEFAULT NULL,
  `dokumen7_status` varchar(20) DEFAULT NULL,
  `dokumen8_keterangan` text DEFAULT NULL,
  `dokumen8_bobot` int(11) DEFAULT 0,
  `dokumen8_file` varchar(255) DEFAULT NULL,
  `dokumen8_status` varchar(20) DEFAULT NULL,
  `dokumen9_keterangan` text DEFAULT NULL,
  `dokumen9_bobot` int(11) DEFAULT 0,
  `dokumen9_file` varchar(255) DEFAULT NULL,
  `dokumen9_status` varchar(20) DEFAULT NULL,
  `dokumen10_keterangan` text DEFAULT NULL,
  `dokumen10_bobot` int(11) DEFAULT 0,
  `dokumen10_file` varchar(255) DEFAULT NULL,
  `dokumen10_status` varchar(20) DEFAULT NULL,
  `dokumen11_keterangan` text DEFAULT NULL,
  `dokumen11_bobot` int(11) DEFAULT 0,
  `dokumen11_file` varchar(255) DEFAULT NULL,
  `dokumen11_status` varchar(20) DEFAULT NULL,
  `dokumen12_keterangan` text DEFAULT NULL,
  `dokumen12_bobot` int(11) DEFAULT 0,
  `dokumen12_file` varchar(255) DEFAULT NULL,
  `dokumen12_status` varchar(20) DEFAULT NULL,
  `dokumen13_keterangan` text DEFAULT NULL,
  `dokumen13_bobot` int(11) DEFAULT 0,
  `dokumen13_file` varchar(255) DEFAULT NULL,
  `dokumen13_status` varchar(20) DEFAULT NULL,
  `dokumen14_keterangan` text DEFAULT NULL,
  `dokumen14_bobot` int(11) DEFAULT 0,
  `dokumen14_file` varchar(255) DEFAULT NULL,
  `dokumen14_status` varchar(20) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

ALTER TABLE `upload_documents` ADD CONSTRAINT `fk_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

COMMIT;
