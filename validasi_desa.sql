-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 28 Jul 2025 pada 04.02
-- Versi server: 10.4.28-MariaDB
-- Versi PHP: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `validasi_desa`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengajuan`
--

CREATE TABLE `pengajuan` (
  `id` int(11) NOT NULL,
  `kode_pengajuan` varchar(255) NOT NULL,
  `jenis_surat` varchar(100) NOT NULL,
  `nama_lengkap` varchar(255) NOT NULL,
  `nik` varchar(50) NOT NULL,
  `nomor_telepon` varchar(50) DEFAULT NULL,
  `berkas_ktp` varchar(255) NOT NULL,
  `berkas_kk` varchar(255) NOT NULL,
  `status` enum('Masuk','Diverifikasi','Menunggu Tanda Tangan','Selesai','Ditolak') DEFAULT 'Masuk',
  `tanggal_pengajuan` datetime NOT NULL,
  `birth_place_date` varchar(255) DEFAULT NULL,
  `gender` enum('Laki-laki','Perempuan') DEFAULT NULL,
  `occupation` varchar(100) DEFAULT NULL,
  `marital_status` enum('Belum Kawin','Kawin','Cerai') DEFAULT NULL,
  `address` text DEFAULT NULL,
  `jabatan` varchar(255) DEFAULT NULL,
  `path_surat` varchar(255) DEFAULT NULL,
  `nama_md` varchar(255) DEFAULT NULL,
  `gender_md` varchar(255) DEFAULT NULL,
  `religion_md` varchar(255) DEFAULT NULL,
  `alamat_singkat` varchar(255) DEFAULT NULL,
  `agama` varchar(50) DEFAULT NULL,
  `hari_kematian` varchar(20) DEFAULT NULL,
  `tanggal_kematian` varchar(50) DEFAULT NULL,
  `pukul_kematian` varchar(20) DEFAULT NULL,
  `tempat_kematian` varchar(255) DEFAULT NULL,
  `penyebab_kematian` varchar(255) DEFAULT NULL,
  `rt` varchar(10) DEFAULT NULL,
  `rw` varchar(10) DEFAULT NULL,
  `desa` varchar(100) DEFAULT NULL,
  `kecamatan` varchar(100) DEFAULT NULL,
  `kabupaten` varchar(100) DEFAULT NULL,
  `provinsi` varchar(100) DEFAULT NULL,
  `nama_pelapor` varchar(100) DEFAULT NULL,
  `usia_pelapor` varchar(10) DEFAULT NULL,
  `alamat_pelapor` text DEFAULT NULL,
  `hubungan_pelapor` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pengajuan`
--

INSERT INTO `pengajuan` (`id`, `kode_pengajuan`, `jenis_surat`, `nama_lengkap`, `nik`, `nomor_telepon`, `berkas_ktp`, `berkas_kk`, `status`, `tanggal_pengajuan`, `birth_place_date`, `gender`, `occupation`, `marital_status`, `address`, `jabatan`, `path_surat`, `nama_md`, `gender_md`, `religion_md`, `alamat_singkat`, `agama`, `hari_kematian`, `tanggal_kematian`, `pukul_kematian`, `tempat_kematian`, `penyebab_kematian`, `rt`, `rw`, `desa`, `kecamatan`, `kabupaten`, `provinsi`, `nama_pelapor`, `usia_pelapor`, `alamat_pelapor`, `hubungan_pelapor`) VALUES
(70, 'SURAT202500847', 'sku', 'Dimas Satia Permana', '2404258232323', '', 'uploads/1753593311_laki.png', 'uploads/1753593311_perempuan.png', 'Selesai', '2025-07-27 12:15:11', '', '', '', '', 'Garut', 'Ketua Geng', 'Uploads/surat/Surat_SKU_SURAT202500847.docx', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', ''),
(71, 'SURAT202504529', 'domisili', 'Dimas Satia Permana', '2404258232323', '', 'uploads/1753593409_laki.png', 'uploads/1753593409_perempuan.png', 'Selesai', '2025-07-27 12:16:49', 'Bandung, 1 April 2023', 'Laki-laki', 'Wirausaha', 'Belum Kawin', 'Garut', '', 'uploads/surat/Surat_Domisili_SURAT202504529.docx', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', ''),
(72, 'SURAT202504558', 'skck', 'Dimas Satia Permana', '2404258232323', '', 'uploads/1753593486_laki.png', 'uploads/1753593486_perempuan.png', 'Selesai', '2025-07-27 12:18:06', 'Bandung, 1 April 2023', 'Laki-laki', 'Wirausaha', 'Belum Kawin', 'Garut', '', 'Uploads/surat/Surat_SKCK_SURAT202504558.docx', '', '', '', '', 'Islam', '', '', '', '', '', '', '', '', '', '', '', '', '', '', ''),
(73, 'SURAT202504359', 'kematian', '', '', '', 'uploads/1753593556_perempuan.png', 'uploads/1753593556_laki.png', 'Selesai', '2025-07-27 12:19:16', '', '', '', '', '', '', 'uploads/surat/Surat_Kematian_SURAT202504359.docx', 'Jackson', 'Laki-laki', 'Katolik', 'asa', '', 'Senin', '12 desember 2012', '14:30', 'Sawah', 'Tijalikeun', '10', '10', 'Garut', 'Garut', 'Jakarta Selatan', 'Jawa Barat', 'Dimas', '23', 'asa', 'Teman');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengguna`
--

CREATE TABLE `pengguna` (
  `id` int(11) NOT NULL,
  `nama_pengguna` varchar(50) NOT NULL,
  `kata_sandi` varchar(255) NOT NULL,
  `peran` enum('admin','kades') NOT NULL,
  `tanggal_dibuat` datetime NOT NULL,
  `profile_picture` varchar(255) DEFAULT NULL,
  `nama` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pengguna`
--

INSERT INTO `pengguna` (`id`, `nama_pengguna`, `kata_sandi`, `peran`, `tanggal_dibuat`, `profile_picture`, `nama`) VALUES
(3, 'admin', '$2y$10$y9nonZ1HenFnQeoFo2usS.jP775aRh9/3PGr9vKR1PEBV4BI0EXim', 'admin', '2025-06-27 07:51:34', 'uploads/profile/avatar4.png', 'Dimas Satia'),
(4, 'kades', '$2y$10$zWs0Wj97Nj.cGsJ4P9ENEeHoJqKoTNF/tFxxCqVRaEYSri9zxfjcC', 'kades', '2025-06-27 07:51:34', 'uploads/profile/AdminLTELogo.png', 'Yusup Muhamad S.kom'),
(6, 'Farhan', '$2y$10$Ekh9VS7XSia.SIDUOBdB7OO1jJV4wX3.l5ki3hwCq5YAUkThwMNC.', 'admin', '2025-07-27 13:25:56', 'uploads/profile/laki.png', 'Farhan Maulana');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `pengajuan`
--
ALTER TABLE `pengajuan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_pengajuan` (`kode_pengajuan`);

--
-- Indeks untuk tabel `pengguna`
--
ALTER TABLE `pengguna`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nama_pengguna` (`nama_pengguna`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `pengajuan`
--
ALTER TABLE `pengajuan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=74;

--
-- AUTO_INCREMENT untuk tabel `pengguna`
--
ALTER TABLE `pengguna`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
