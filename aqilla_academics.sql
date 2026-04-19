-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 06, 2026 at 06:55 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 7.3.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `aqilla_academics`
--

-- --------------------------------------------------------

--
-- Table structure for table `absen_guru`
--

CREATE TABLE `absen_guru` (
  `id_absen` int(11) NOT NULL,
  `id_guru` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `jam_masuk` time DEFAULT NULL,
  `jam_pulang` time DEFAULT NULL,
  `status` enum('hadir','izin','sakit','alpha') DEFAULT 'hadir',
  `keterangan` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `absen_guru`
--

INSERT INTO `absen_guru` (`id_absen`, `id_guru`, `tanggal`, `jam_masuk`, `jam_pulang`, `status`, `keterangan`, `created_at`) VALUES
(1, 1, '2026-04-05', '00:00:00', '00:00:00', 'hadir', '', '2026-04-05 23:13:21'),
(2, 1, '2026-04-06', '09:08:24', NULL, 'hadir', '', '2026-04-06 09:08:24');

-- --------------------------------------------------------

--
-- Table structure for table `absen_siswa`
--

CREATE TABLE `absen_siswa` (
  `id_absen` int(11) NOT NULL,
  `id_siswa` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `jam_masuk` time DEFAULT NULL,
  `status` enum('hadir','izin','sakit','alpha') DEFAULT 'hadir',
  `keterangan` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `absen_siswa`
--

INSERT INTO `absen_siswa` (`id_absen`, `id_siswa`, `tanggal`, `jam_masuk`, `status`, `keterangan`, `created_at`) VALUES
(1, 1, '2026-04-05', '00:00:00', 'hadir', '', '2026-04-05 23:13:33'),
(2, 5, '2026-04-06', '14:20:15', 'hadir', '', '2026-04-06 14:20:15');

-- --------------------------------------------------------

--
-- Table structure for table `bank_soal`
--

CREATE TABLE `bank_soal` (
  `id_soal` int(11) NOT NULL,
  `id_guru` int(11) NOT NULL,
  `id_cabang` int(11) NOT NULL,
  `mata_pelajaran` varchar(100) NOT NULL,
  `kelas` varchar(20) NOT NULL,
  `pertanyaan` text NOT NULL,
  `pilihan_a` varchar(500) NOT NULL,
  `pilihan_b` varchar(500) NOT NULL,
  `pilihan_c` varchar(500) NOT NULL,
  `pilihan_d` varchar(500) NOT NULL,
  `pilihan_e` varchar(500) DEFAULT NULL,
  `jawaban_benar` enum('A','B','C','D','E') NOT NULL,
  `bobot_nilai` int(11) DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bank_soal`
--

INSERT INTO `bank_soal` (`id_soal`, `id_guru`, `id_cabang`, `mata_pelajaran`, `kelas`, `pertanyaan`, `pilihan_a`, `pilihan_b`, `pilihan_c`, `pilihan_d`, `pilihan_e`, `jawaban_benar`, `bobot_nilai`, `created_at`) VALUES
(1, 1, 2, 'Matematika', '10 A', '5+34', '39', '37', '38', '36', '41', 'A', 10, '2026-04-05 23:09:07'),
(2, 5, 1, 'Mengaji Azqi', '1', 'Huruf hijaiyah berikut dibaca…  بَ', 'Bi', 'Ba', 'Bu', 'Ban', '', 'B', 10, '2026-04-06 14:11:03'),
(3, 5, 1, 'Mengaji Azqi', '1', 'Huruf hijaiyah berikut dibaca…   تِ', 'ta', 'ti', 'tu', 'tan', '', 'B', 10, '2026-04-06 14:12:56'),
(4, 5, 1, 'Mengaji Azqi', '1', 'Huruf berikut bernama…  ج', 'ha', 'jim', 'kha', 'dza', '', 'B', 10, '2026-04-06 14:16:53');

-- --------------------------------------------------------

--
-- Table structure for table `cabang`
--

CREATE TABLE `cabang` (
  `id_cabang` int(11) NOT NULL,
  `kode_cabang` varchar(10) NOT NULL,
  `nama_cabang` varchar(100) NOT NULL,
  `alamat` text NOT NULL,
  `telepon` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `tanggal_berdiri` date DEFAULT NULL,
  `status` tinyint(1) DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cabang`
--

INSERT INTO `cabang` (`id_cabang`, `kode_cabang`, `nama_cabang`, `alamat`, `telepon`, `email`, `tanggal_berdiri`, `status`, `created_at`) VALUES
(1, 'PST', 'Pusat Aqilla Academics', 'Jl Jupiter Selatan 13 Blok S2 No.77, Komp Margahayu Raya, Kota Bandung', NULL, NULL, NULL, 1, '2026-04-02 18:00:43'),
(2, 'MJL', 'Aqilla Academics Majalengka', 'Jl Kartini No. 572, Majalengka Wetan, Kota Majalengka', NULL, NULL, NULL, 1, '2026-04-02 18:00:43'),
(3, 'MJY', 'Aqilla Academics Majalaya', 'Jl. Raya Majalaya, Kabupaten Bandung', NULL, NULL, NULL, 1, '2026-04-02 18:00:43'),
(4, 'CB01', 'Shaffana Bandung', 'Jl. Jupiter Barat, Sekejati, Bandung City, West Java', '', 'shaffana@gmail.com', NULL, 1, '2026-04-06 08:58:51');

-- --------------------------------------------------------

--
-- Table structure for table `detail_ujian`
--

CREATE TABLE `detail_ujian` (
  `id_detail` int(11) NOT NULL,
  `id_ujian` int(11) NOT NULL,
  `id_soal` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `detail_ujian`
--

INSERT INTO `detail_ujian` (`id_detail`, `id_ujian`, `id_soal`) VALUES
(1, 2, 4),
(2, 2, 2),
(3, 2, 3);

-- --------------------------------------------------------

--
-- Table structure for table `guru`
--

CREATE TABLE `guru` (
  `id_guru` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `id_cabang` int(11) NOT NULL,
  `nip` varchar(50) DEFAULT NULL,
  `mata_pelajaran` varchar(100) DEFAULT NULL,
  `pendidikan_terakhir` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `guru`
--

INSERT INTO `guru` (`id_guru`, `id_user`, `id_cabang`, `nip`, `mata_pelajaran`, `pendidikan_terakhir`) VALUES
(1, 3, 2, '198001011', 'Matematika', 'S1 Matematika'),
(4, 11, 1, '15052001', 'Sains, Math, English & Menggambar', 'S1'),
(5, 12, 1, '01111993', 'Calistung & Mengaji', 'S2'),
(7, 14, 3, '03061997', 'Semua Mata Pelajaran', 'S2'),
(8, 15, 1, '02102001', 'english, latih fokus & mengaji', 'S1'),
(9, 16, 2, '17031986', 'Semua Mata Pelajaran', 'S1'),
(10, 17, 2, '14112003', 'Semua Mata Pelajaran', 'S1'),
(11, 18, 1, '25032003', 'Semua Mata Pelajaran', 'S1'),
(12, 19, 1, '30012002', 'Semua Mata Pelajaran', 'S1'),
(13, 20, 2, '05011987', 'Calistung', 'S1'),
(14, 21, 1, '18012004', 'Semua Mata Pelajaran', 'S1'),
(15, 22, 1, '31082003', 'Semua Mata Pelajaran', 'S1');

-- --------------------------------------------------------

--
-- Table structure for table `hasil_ujian`
--

CREATE TABLE `hasil_ujian` (
  `id_hasil` int(11) NOT NULL,
  `id_ujian` int(11) NOT NULL,
  `id_siswa` int(11) NOT NULL,
  `nilai` decimal(5,2) DEFAULT NULL,
  `jawaban` longtext DEFAULT NULL,
  `tanggal_mulai` datetime DEFAULT NULL,
  `tanggal_selesai` datetime DEFAULT NULL,
  `status` enum('belum','sedang','selesai') DEFAULT 'belum',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hasil_ujian`
--

INSERT INTO `hasil_ujian` (`id_hasil`, `id_ujian`, `id_siswa`, `nilai`, `jawaban`, `tanggal_mulai`, `tanggal_selesai`, `status`, `created_at`) VALUES
(1, 2, 5, 100.00, '{\"1\":\"B\",\"2\":\"B\",\"3\":\"B\"}', '2026-04-06 14:27:41', '2026-04-06 14:28:15', 'selesai', '2026-04-06 14:27:41');

-- --------------------------------------------------------

--
-- Table structure for table `materi`
--

CREATE TABLE `materi` (
  `id_materi` int(11) NOT NULL,
  `id_guru` int(11) NOT NULL,
  `id_cabang` int(11) NOT NULL,
  `judul` varchar(200) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `link_video` varchar(255) DEFAULT NULL,
  `kelas` varchar(20) DEFAULT NULL,
  `mata_pelajaran` varchar(100) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `materi`
--

INSERT INTO `materi` (`id_materi`, `id_guru`, `id_cabang`, `judul`, `deskripsi`, `file_path`, `link_video`, `kelas`, `mata_pelajaran`, `created_at`) VALUES
(1, 1, 2, 'math', 'jfdydfds ', 'Nama_(6).pdf', '', '10 A', 'Matematika', '2026-04-05 23:32:12');

-- --------------------------------------------------------

--
-- Table structure for table `notifikasi`
--

CREATE TABLE `notifikasi` (
  `id_notifikasi` int(11) NOT NULL,
  `id_user` int(11) DEFAULT NULL,
  `judul` varchar(200) NOT NULL,
  `pesan` text NOT NULL,
  `tipe` enum('pembayaran','ujian','absen','sistem') DEFAULT 'sistem',
  `status` enum('belum_dibaca','dibaca') DEFAULT 'belum_dibaca',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pemasukan`
--

CREATE TABLE `pemasukan` (
  `id_pemasukan` int(11) NOT NULL,
  `id_cabang` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `nama_anak` varchar(100) NOT NULL,
  `jumlah` decimal(15,2) NOT NULL,
  `metode_pembayaran` enum('tunai','transfer','kartu_kredit','qris') NOT NULL,
  `rincian` text DEFAULT NULL,
  `kategori` varchar(50) DEFAULT 'SPP',
  `bukti_transfer` varchar(255) DEFAULT NULL,
  `status` enum('pending','lunas','batal') DEFAULT 'lunas',
  `created_by` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pemasukan`
--

INSERT INTO `pemasukan` (`id_pemasukan`, `id_cabang`, `tanggal`, `nama_anak`, `jumlah`, `metode_pembayaran`, `rincian`, `kategori`, `bukti_transfer`, `status`, `created_by`, `created_at`) VALUES
(1, 2, '2026-04-04', 'mput', 1000000.00, 'transfer', 'Pembayaran SPP', 'SPP', NULL, 'lunas', 10, '2026-04-04 22:57:02');

-- --------------------------------------------------------

--
-- Table structure for table `pengeluaran`
--

CREATE TABLE `pengeluaran` (
  `id_pengeluaran` int(11) NOT NULL,
  `id_cabang` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `keterangan` text NOT NULL,
  `jumlah` decimal(15,2) NOT NULL,
  `metode` enum('tunai','transfer') NOT NULL,
  `kategori` varchar(50) DEFAULT NULL,
  `bukti` varchar(255) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengeluaran`
--

INSERT INTO `pengeluaran` (`id_pengeluaran`, `id_cabang`, `tanggal`, `keterangan`, `jumlah`, `metode`, `kategori`, `bukti`, `created_by`, `created_at`) VALUES
(1, 2, '2026-04-04', 'Listrik', 100000.00, 'tunai', 'Pokok', NULL, 10, '2026-04-04 22:57:47');

-- --------------------------------------------------------

--
-- Table structure for table `relasi_guru_siswa`
--

CREATE TABLE `relasi_guru_siswa` (
  `id_relasi` int(11) NOT NULL,
  `id_guru` int(11) NOT NULL,
  `id_siswa` int(11) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `relasi_guru_siswa`
--

INSERT INTO `relasi_guru_siswa` (`id_relasi`, `id_guru`, `id_siswa`, `created_at`) VALUES
(2, 5, 5, '2026-04-06 14:06:02');

-- --------------------------------------------------------

--
-- Table structure for table `siswa`
--

CREATE TABLE `siswa` (
  `id_siswa` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `id_cabang` int(11) NOT NULL,
  `nis` varchar(50) NOT NULL,
  `tempat_lahir` varchar(100) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `jenis_kelamin` enum('L','P') DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `nama_orang_tua` varchar(100) DEFAULT NULL,
  `no_telepon_orang_tua` varchar(20) DEFAULT NULL,
  `kelas` varchar(20) DEFAULT NULL,
  `angkatan` year(4) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `siswa`
--

INSERT INTO `siswa` (`id_siswa`, `id_user`, `id_cabang`, `nis`, `tempat_lahir`, `tanggal_lahir`, `jenis_kelamin`, `alamat`, `nama_orang_tua`, `no_telepon_orang_tua`, `kelas`, `angkatan`) VALUES
(1, 6, 2, 'S001', NULL, '2008-05-15', NULL, 'Bandung', NULL, NULL, '10A', NULL),
(2, 7, 2, 'S002', NULL, '2008-07-20', NULL, 'Bandung', NULL, NULL, '10A', NULL),
(3, 8, 2, 'S003', NULL, '2008-03-10', NULL, 'Majalengka', NULL, NULL, '10B', NULL),
(4, 9, 3, 'S004', NULL, '2008-09-25', NULL, 'Majalaya', NULL, NULL, '10A', NULL),
(5, 23, 1, '24250001', '', '0000-00-00', 'P', '', '', '', '1 SD Mengaji', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `ujian`
--

CREATE TABLE `ujian` (
  `id_ujian` int(11) NOT NULL,
  `id_guru` int(11) NOT NULL,
  `id_cabang` int(11) NOT NULL,
  `nama_ujian` varchar(200) NOT NULL,
  `mata_pelajaran` varchar(100) NOT NULL,
  `kelas` varchar(20) NOT NULL,
  `durasi` int(11) NOT NULL COMMENT 'durasi dalam menit',
  `tanggal_mulai` datetime NOT NULL,
  `tanggal_selesai` datetime NOT NULL,
  `jumlah_soal` int(11) DEFAULT 0,
  `status` enum('draft','aktif','selesai') DEFAULT 'draft',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ujian`
--

INSERT INTO `ujian` (`id_ujian`, `id_guru`, `id_cabang`, `nama_ujian`, `mata_pelajaran`, `kelas`, `durasi`, `tanggal_mulai`, `tanggal_selesai`, `jumlah_soal`, `status`, `created_at`) VALUES
(1, 1, 2, 'COBA', 'Matematika', '10 A', 60, '2026-04-05 00:00:00', '2026-04-06 23:59:00', 0, 'draft', '2026-04-05 23:10:13'),
(2, 5, 1, 'mengaji', 'Mengaji Azqi', '1 SD Mengaji', 60, '2026-04-06 08:00:00', '2026-04-07 09:00:00', 3, 'aktif', '2026-04-06 14:18:05');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `role` enum('super_admin','admin_cabang','guru','siswa') NOT NULL,
  `id_cabang` int(11) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `no_telepon` varchar(20) DEFAULT NULL,
  `status` tinyint(1) DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `username`, `email`, `password`, `nama_lengkap`, `role`, `id_cabang`, `foto`, `no_telepon`, `status`, `created_at`, `updated_at`) VALUES
(1, 'superadmin', 'superadmin@aqilla.com', '$2y$10$72XSuK55ziYRZvt8JyltLucpl5CVJSNm9aUWT6VLKLql79KNSH3me', 'Super Admin Aqilla', 'super_admin', NULL, NULL, NULL, 1, '2026-04-02 18:00:44', NULL),
(2, 'testadmin', 'test@aqilla.com', '$2y$10$72XSuK55ziYRZvt8JyltLucpl5CVJSNm9aUWT6VLKLql79KNSH3me', 'Test Admin', 'super_admin', NULL, NULL, NULL, 1, '2026-04-02 18:41:40', NULL),
(3, 'guru1', 'guru1@aqilla.com', '$2y$10$CzUDckNypE4Segf.UL0cKep52o96DG1jfAyR5eB6X763GK4cjp7kG', 'guru', 'guru', 2, NULL, NULL, 1, '2026-04-04 19:49:33', NULL),
(6, 'siswa1', 'siswa1@aqilla.com', '$2y$10$PU7aan.xvZN8fDzc7OgVbud8yNFGIyx9T5HQLj9xWb6HYzvGl6dgO', 'siswa', 'siswa', 2, NULL, NULL, 1, '2026-04-04 19:49:35', NULL),
(7, 'siswa2', 'siswa2@aqilla.com', '$2y$10$Ent4PKi3CV1jUWMIWeUA4.mCh8.k5Rs4o4195IUBwVJcG5W5ii2bC', 'siswa', 'siswa', 2, NULL, NULL, 1, '2026-04-04 19:49:36', NULL),
(8, 'siswa3', 'siswa3@aqilla.com', '$2y$10$iEnodVFEedTCztD9hHH5XuqKbLadph8XpvDXANW.DmjIMl5wPN.Eu', 'siswa', 'siswa', 2, NULL, NULL, 1, '2026-04-04 19:49:36', NULL),
(9, 'siswa4', 'siswa4@aqilla.com', '$2y$10$4g88jXLVmtCizXi8UoKavea49jowJUtO6Y3iKySUjEjXKx/jZcCZi', 'siswa', 'siswa', 3, NULL, NULL, 1, '2026-04-04 19:49:37', NULL),
(10, 'adminmajalengka', 'bimqabimbel@gmail.com', '$2y$10$dqux5zt4DGmHiilAlYaB7ulQxkqiSyCaGH2eyJZqYZ6jhkZ8aZlRu', 'Saya Admin Majalengka', 'admin_cabang', 2, NULL, '085148303466', 1, '2026-04-04 20:57:52', '2026-04-04 21:32:28'),
(11, '15052001', 'inurputrierviani@gmail.com', '$2y$10$VmRVUw8G39PFekpQq.PvbevF4DnumHX441hqOnR39IMxe7GF9khp6', 'Intan Nur Putri Erviani, S.Pd.', 'guru', 1, NULL, '083862094149', 1, '2026-04-06 11:08:56', NULL),
(12, '01111993', 'fidhanurulhaq@gmail.com', '$2y$10$oo6dYuEwkwL3D17lLQzFJeBpNRcnA/TjEtGCWiprmbtI/tNvyheM6', 'Hafidhah Nurul Haq, S.T., M.T.', 'guru', 1, NULL, '085940387170', 1, '2026-04-06 11:11:02', NULL),
(14, '03061997', 'elissiti.sondari@gmail.com', '$2y$10$0mMIHnqtQJI.vKqjtFOYae6hWd5W5Der5PTVdGjV22oVMmpp5y9Qi', 'Elis Siti Sondari, S. Pd. M. Pd.', 'guru', 3, NULL, '085759160460', 1, '2026-04-06 11:18:14', NULL),
(15, '02102001', 'nuraenis704@gmail.com', '$2y$10$KNFogt9DpjqV22eRLCmYfeLnrr0vjQUoO9Hr3NIkj1yIQ1JJ7sxdW', 'Siti Nuraeni Maulana, S.Sos.', 'guru', 1, NULL, '08886039548', 1, '2026-04-06 11:19:58', NULL),
(16, '17031986', 'indahnew18@gmail.com', '$2y$10$/pAoJJg7.OqaoAZnjZowq.6lKtozdTajrrFK561xZTil3/Qb8rE7m', 'Indah Mayasari S.P.', 'guru', 2, NULL, '085221316666', 1, '2026-04-06 11:21:40', NULL),
(17, '14112003', 'holisohl389@gmail.com', '$2y$10$W4QNxzIW1yBvK64Eo.YXMOYGzavlzO6Oj95ep8erzrDEW9/6Vl41m', 'Lilis Holisoh', 'guru', 2, NULL, '085523505194', 1, '2026-04-06 11:23:50', NULL),
(18, '25032003', 'sintalathifah@gmail.com', '$2y$10$Ui9Jkxq3GjPsP./fu559N.N0.00DPD5c.exItgtZ4RjkxGRu048Ue', 'Sinta Rahmawati Yatullatifah', 'guru', 1, NULL, '08971490644', 1, '2026-04-06 11:25:13', NULL),
(19, '30012002', 'rozanahdh@gmail.com', '$2y$10$xv4YMB6ZIwyAvssanoleTeUaYxKXm9Og1wlJNxDqV4O1aEEDQyji.', 'Rozanah Dhatil Bayan, S.Sos', 'guru', 1, NULL, '083176207792', 1, '2026-04-06 11:26:33', NULL),
(20, '05011987', 'yulisicilia9@gmail.com', '$2y$10$eov9FnLNadrpFgU58ZyTmezpUK/4x28Vkg55ZO3TQEctO6cPGr6WG', 'Yuli Sicilia Januarika, S.Pd', 'guru', 2, NULL, '081214795602', 1, '2026-04-06 11:28:21', NULL),
(21, '18012004', 'nizzahdiyaimani@gmail.com', '$2y$10$64x7JLoW0R1JxJH4ELlPZ.oGviqRuYjEXJYNfthOTMQv4aTVHb3Ri', ' ⁠Nizzah Munadiya Imani', 'guru', 1, NULL, '085314335427', 1, '2026-04-06 11:32:23', NULL),
(22, '31082003', 'widiaahanaa@gmail.com', '$2y$10$hhFWQZSxTlrlOW9PdEcsWevePEo6oa8.VFMPD.2/sT6UcZZj5Hgn2', 'Widia Hana Adilla', 'guru', 1, NULL, '083829445629', 1, '2026-04-06 13:56:36', NULL),
(23, '24250001', 'azqiara@gmail.com', '$2y$10$QpWkVFk7perSKLm7PZe4BuU3K0/se8uRdxlrRLU2sYBCy1hmDnTh6', 'Azqiara Shazia Jannata', 'siswa', 1, NULL, '', 1, '2026-04-06 14:05:15', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `absen_guru`
--
ALTER TABLE `absen_guru`
  ADD PRIMARY KEY (`id_absen`),
  ADD KEY `id_guru` (`id_guru`);

--
-- Indexes for table `absen_siswa`
--
ALTER TABLE `absen_siswa`
  ADD PRIMARY KEY (`id_absen`),
  ADD KEY `id_siswa` (`id_siswa`);

--
-- Indexes for table `bank_soal`
--
ALTER TABLE `bank_soal`
  ADD PRIMARY KEY (`id_soal`),
  ADD KEY `id_guru` (`id_guru`),
  ADD KEY `id_cabang` (`id_cabang`);

--
-- Indexes for table `cabang`
--
ALTER TABLE `cabang`
  ADD PRIMARY KEY (`id_cabang`),
  ADD UNIQUE KEY `kode_cabang` (`kode_cabang`);

--
-- Indexes for table `detail_ujian`
--
ALTER TABLE `detail_ujian`
  ADD PRIMARY KEY (`id_detail`),
  ADD KEY `id_ujian` (`id_ujian`),
  ADD KEY `id_soal` (`id_soal`);

--
-- Indexes for table `guru`
--
ALTER TABLE `guru`
  ADD PRIMARY KEY (`id_guru`),
  ADD KEY `id_user` (`id_user`),
  ADD KEY `id_cabang` (`id_cabang`);

--
-- Indexes for table `hasil_ujian`
--
ALTER TABLE `hasil_ujian`
  ADD PRIMARY KEY (`id_hasil`),
  ADD KEY `id_ujian` (`id_ujian`),
  ADD KEY `id_siswa` (`id_siswa`);

--
-- Indexes for table `materi`
--
ALTER TABLE `materi`
  ADD PRIMARY KEY (`id_materi`),
  ADD KEY `id_guru` (`id_guru`),
  ADD KEY `id_cabang` (`id_cabang`);

--
-- Indexes for table `notifikasi`
--
ALTER TABLE `notifikasi`
  ADD PRIMARY KEY (`id_notifikasi`),
  ADD KEY `id_user` (`id_user`);

--
-- Indexes for table `pemasukan`
--
ALTER TABLE `pemasukan`
  ADD PRIMARY KEY (`id_pemasukan`),
  ADD KEY `id_cabang` (`id_cabang`);

--
-- Indexes for table `pengeluaran`
--
ALTER TABLE `pengeluaran`
  ADD PRIMARY KEY (`id_pengeluaran`),
  ADD KEY `id_cabang` (`id_cabang`);

--
-- Indexes for table `relasi_guru_siswa`
--
ALTER TABLE `relasi_guru_siswa`
  ADD PRIMARY KEY (`id_relasi`),
  ADD KEY `id_guru` (`id_guru`),
  ADD KEY `id_siswa` (`id_siswa`);

--
-- Indexes for table `siswa`
--
ALTER TABLE `siswa`
  ADD PRIMARY KEY (`id_siswa`),
  ADD UNIQUE KEY `nis` (`nis`),
  ADD KEY `id_user` (`id_user`),
  ADD KEY `id_cabang` (`id_cabang`);

--
-- Indexes for table `ujian`
--
ALTER TABLE `ujian`
  ADD PRIMARY KEY (`id_ujian`),
  ADD KEY `id_guru` (`id_guru`),
  ADD KEY `id_cabang` (`id_cabang`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `id_cabang` (`id_cabang`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `absen_guru`
--
ALTER TABLE `absen_guru`
  MODIFY `id_absen` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `absen_siswa`
--
ALTER TABLE `absen_siswa`
  MODIFY `id_absen` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `bank_soal`
--
ALTER TABLE `bank_soal`
  MODIFY `id_soal` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `cabang`
--
ALTER TABLE `cabang`
  MODIFY `id_cabang` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `detail_ujian`
--
ALTER TABLE `detail_ujian`
  MODIFY `id_detail` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `guru`
--
ALTER TABLE `guru`
  MODIFY `id_guru` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `hasil_ujian`
--
ALTER TABLE `hasil_ujian`
  MODIFY `id_hasil` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `materi`
--
ALTER TABLE `materi`
  MODIFY `id_materi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `notifikasi`
--
ALTER TABLE `notifikasi`
  MODIFY `id_notifikasi` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pemasukan`
--
ALTER TABLE `pemasukan`
  MODIFY `id_pemasukan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `pengeluaran`
--
ALTER TABLE `pengeluaran`
  MODIFY `id_pengeluaran` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `relasi_guru_siswa`
--
ALTER TABLE `relasi_guru_siswa`
  MODIFY `id_relasi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `siswa`
--
ALTER TABLE `siswa`
  MODIFY `id_siswa` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `ujian`
--
ALTER TABLE `ujian`
  MODIFY `id_ujian` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `absen_guru`
--
ALTER TABLE `absen_guru`
  ADD CONSTRAINT `absen_guru_ibfk_1` FOREIGN KEY (`id_guru`) REFERENCES `guru` (`id_guru`);

--
-- Constraints for table `absen_siswa`
--
ALTER TABLE `absen_siswa`
  ADD CONSTRAINT `absen_siswa_ibfk_1` FOREIGN KEY (`id_siswa`) REFERENCES `siswa` (`id_siswa`);

--
-- Constraints for table `bank_soal`
--
ALTER TABLE `bank_soal`
  ADD CONSTRAINT `bank_soal_ibfk_1` FOREIGN KEY (`id_guru`) REFERENCES `guru` (`id_guru`),
  ADD CONSTRAINT `bank_soal_ibfk_2` FOREIGN KEY (`id_cabang`) REFERENCES `cabang` (`id_cabang`);

--
-- Constraints for table `detail_ujian`
--
ALTER TABLE `detail_ujian`
  ADD CONSTRAINT `detail_ujian_ibfk_1` FOREIGN KEY (`id_ujian`) REFERENCES `ujian` (`id_ujian`) ON DELETE CASCADE,
  ADD CONSTRAINT `detail_ujian_ibfk_2` FOREIGN KEY (`id_soal`) REFERENCES `bank_soal` (`id_soal`);

--
-- Constraints for table `guru`
--
ALTER TABLE `guru`
  ADD CONSTRAINT `guru_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE,
  ADD CONSTRAINT `guru_ibfk_2` FOREIGN KEY (`id_cabang`) REFERENCES `cabang` (`id_cabang`);

--
-- Constraints for table `hasil_ujian`
--
ALTER TABLE `hasil_ujian`
  ADD CONSTRAINT `hasil_ujian_ibfk_1` FOREIGN KEY (`id_ujian`) REFERENCES `ujian` (`id_ujian`) ON DELETE CASCADE,
  ADD CONSTRAINT `hasil_ujian_ibfk_2` FOREIGN KEY (`id_siswa`) REFERENCES `siswa` (`id_siswa`) ON DELETE CASCADE;

--
-- Constraints for table `materi`
--
ALTER TABLE `materi`
  ADD CONSTRAINT `materi_ibfk_1` FOREIGN KEY (`id_guru`) REFERENCES `guru` (`id_guru`),
  ADD CONSTRAINT `materi_ibfk_2` FOREIGN KEY (`id_cabang`) REFERENCES `cabang` (`id_cabang`);

--
-- Constraints for table `notifikasi`
--
ALTER TABLE `notifikasi`
  ADD CONSTRAINT `notifikasi_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE;

--
-- Constraints for table `pemasukan`
--
ALTER TABLE `pemasukan`
  ADD CONSTRAINT `pemasukan_ibfk_1` FOREIGN KEY (`id_cabang`) REFERENCES `cabang` (`id_cabang`);

--
-- Constraints for table `pengeluaran`
--
ALTER TABLE `pengeluaran`
  ADD CONSTRAINT `pengeluaran_ibfk_1` FOREIGN KEY (`id_cabang`) REFERENCES `cabang` (`id_cabang`);

--
-- Constraints for table `siswa`
--
ALTER TABLE `siswa`
  ADD CONSTRAINT `siswa_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE,
  ADD CONSTRAINT `siswa_ibfk_2` FOREIGN KEY (`id_cabang`) REFERENCES `cabang` (`id_cabang`);

--
-- Constraints for table `ujian`
--
ALTER TABLE `ujian`
  ADD CONSTRAINT `ujian_ibfk_1` FOREIGN KEY (`id_guru`) REFERENCES `guru` (`id_guru`),
  ADD CONSTRAINT `ujian_ibfk_2` FOREIGN KEY (`id_cabang`) REFERENCES `cabang` (`id_cabang`);

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`id_cabang`) REFERENCES `cabang` (`id_cabang`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
