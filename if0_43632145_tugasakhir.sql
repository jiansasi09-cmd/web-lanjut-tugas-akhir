-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: sql209.infinityfree.com
-- Waktu pembuatan: 08 Des 2026 pada 00.32
-- Versi server: 11.8.10-MariaDB
-- Versi PHP: 8.4.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Basis data: `if0_43632145_tugasakhir`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `sc_layanan`
--

CREATE TABLE `sc_layanan` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `jenis` varchar(40) NOT NULL,
  `judul` varchar(150) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `status` enum('Diajukan','Diproses','Selesai','Ditolak') DEFAULT 'Diajukan',
  `catatan` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `sc_layanan`
--

INSERT INTO `sc_layanan` (`id`, `user_id`, `jenis`, `judul`, `deskripsi`, `status`, `catatan`, `created_at`, `updated_at`) VALUES
(1, 3, 'Surat Keterangan', 'PEMBUATAN ROCKET STOVE PEMBAKARAN SAMPAH MINIM ASAM SEBAGAI SOLUSI PERMASALAHAN SAMPAH BAGI MASYARAKAT DESA PEGUNDAN KECAMATAN BUNGAH KABUPATEN GRESIK', 'Pembuatan Rocket Stove Pembakaran Sampah Minim Asap merupakan salah satu upaya untuk mengatasi permasalahan sampah di Desa Pegundan, Kecamatan Bungah, Kabupaten Gresik. Kegiatan ini bertujuan untuk menyediakan alternatif pengelolaan sampah melalui teknologi pembakaran yang dirancang agar menghasilkan asap lebih sedikit dibandingkan pembakaran terbuka. Rocket stove dibuat dengan memanfaatkan bahan dan peralatan yang mudah diperoleh serta memiliki desain ruang pembakaran yang mendukung proses pembakaran lebih optimal. Dengan adanya inovasi ini, diharapkan masyarakat dapat mengelola sampah rumah tangga secara lebih efektif, mengurangi kebiasaan membakar sampah secara terbuka, serta meningkatkan kesadaran akan pentingnya menjaga kebersihan dan kualitas lingkungan desa.', 'Diproses', '', '2026-12-07 20:37:34', '2026-12-07 20:38:38'),
(2, 3, 'Surat Keterangan', 'PEMBUATAN ROCKET STOVE PEMBAKARAN SAMPAH MINIM ASAM SEBAGAI SOLUSI PERMASALAHAN SAMPAH BAGI MASYARAKAT DESA PEGUNDAN KECAMATAN BUNGAH KABUPATEN GRESIK', 'Pembuatan Rocket Stove Pembakaran Sampah Minim Asap merupakan salah satu upaya untuk mengatasi permasalahan sampah di Desa Pegundan, Kecamatan Bungah, Kabupaten Gresik. Kegiatan ini bertujuan untuk menyediakan alternatif pengelolaan sampah melalui teknologi pembakaran yang dirancang agar menghasilkan asap lebih sedikit dibandingkan pembakaran terbuka. Rocket stove dibuat dengan memanfaatkan bahan dan peralatan yang mudah diperoleh serta memiliki desain ruang pembakaran yang mendukung proses pembakaran lebih optimal. Dengan adanya inovasi ini, diharapkan masyarakat dapat mengelola sampah rumah tangga secara lebih efektif, mengurangi kebiasaan membakar sampah secara terbuka, serta meningkatkan kesadaran akan pentingnya menjaga kebersihan dan kualitas lingkungan desa.', 'Diproses', '', '2026-12-07 20:37:48', '2026-12-07 20:38:34');

-- --------------------------------------------------------

--
-- Struktur dari tabel `sc_notif`
--

CREATE TABLE `sc_notif` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `pesan` varchar(255) NOT NULL,
  `dibaca` tinyint(4) DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `sc_notif`
--

INSERT INTO `sc_notif` (`id`, `user_id`, `pesan`, `dibaca`, `created_at`) VALUES
(1, 1, 'Layanan baru: PEMBUATAN ROCKET STOVE PEMBAKARAN SAMPAH MINIM ASAM SEBAGAI SOLUSI PERMASALAHAN SAMPAH BAGI MASYARAKAT DESA PEGUNDAN KECAMATAN BUNGAH KABUPATEN GRESIK', 0, '2026-12-07 20:37:34'),
(2, 1, 'Layanan baru: PEMBUATAN ROCKET STOVE PEMBAKARAN SAMPAH MINIM ASAM SEBAGAI SOLUSI PERMASALAHAN SAMPAH BAGI MASYARAKAT DESA PEGUNDAN KECAMATAN BUNGAH KABUPATEN GRESIK', 0, '2026-12-07 20:37:48'),
(3, 3, 'Status \'PEMBUATAN ROCKET STOVE PEMBAKARAN SAMPAH MINIM ASAM SEBAGAI SOLUSI PERMASALAHAN SAMPAH BAGI MASYARAKAT DESA PEGUNDAN KECAMATAN BUNGAH KABUPATEN GRESIK\' kini: Diproses', 0, '2026-12-07 20:38:34'),
(4, 3, 'Status \'PEMBUATAN ROCKET STOVE PEMBAKARAN SAMPAH MINIM ASAM SEBAGAI SOLUSI PERMASALAHAN SAMPAH BAGI MASYARAKAT DESA PEGUNDAN KECAMATAN BUNGAH KABUPATEN GRESIK\' kini: Diproses', 0, '2026-12-07 20:38:38'),
(5, 3, 'Status \'PEMBUATAN ROCKET STOVE PEMBAKARAN SAMPAH MINIM ASAM SEBAGAI SOLUSI PERMASALAHAN SAMPAH BAGI MASYARAKAT DESA PEGUNDAN KECAMATAN BUNGAH KABUPATEN GRESIK\' kini: Diproses', 0, '2026-12-07 20:38:58'),
(6, 3, 'Status \'PEMBUATAN ROCKET STOVE PEMBAKARAN SAMPAH MINIM ASAM SEBAGAI SOLUSI PERMASALAHAN SAMPAH BAGI MASYARAKAT DESA PEGUNDAN KECAMATAN BUNGAH KABUPATEN GRESIK\' kini: Diproses', 0, '2026-12-07 20:39:04');

-- --------------------------------------------------------

--
-- Struktur dari tabel `sc_users`
--

CREATE TABLE `sc_users` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','dosen','mahasiswa') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `sc_users`
--

INSERT INTO `sc_users` (`id`, `nama`, `email`, `password`, `role`) VALUES
(1, 'Admin Kampus', 'admin@kampus.test', '$6$wmYzPrVd3GFYMsCe$kztlHaapOzcVcLi24HbmqjkSz1nS9aqAm4bV8ivHx10cwOxlv9yaVVsaMZj9P8iCkCybJnkHxcdB7.fByPlLb1', 'admin'),
(2, 'Dr. Dosen Contoh', 'dosen@kampus.test', '$6$wmYzPrVd3GFYMsCe$kztlHaapOzcVcLi24HbmqjkSz1nS9aqAm4bV8ivHx10cwOxlv9yaVVsaMZj9P8iCkCybJnkHxcdB7.fByPlLb1', 'dosen'),
(3, 'Mahasiswa Contoh', 'mhs@kampus.test', '$6$wmYzPrVd3GFYMsCe$kztlHaapOzcVcLi24HbmqjkSz1nS9aqAm4bV8ivHx10cwOxlv9yaVVsaMZj9P8iCkCybJnkHxcdB7.fByPlLb1', 'mahasiswa');

--
-- Indeks untuk tabel yang dibuang
--

--
-- Indeks untuk tabel `sc_layanan`
--
ALTER TABLE `sc_layanan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `sc_notif`
--
ALTER TABLE `sc_notif`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `sc_users`
--
ALTER TABLE `sc_users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `sc_layanan`
--
ALTER TABLE `sc_layanan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `sc_notif`
--
ALTER TABLE `sc_notif`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `sc_users`
--
ALTER TABLE `sc_users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `sc_layanan`
--
ALTER TABLE `sc_layanan`
  ADD CONSTRAINT `sc_layanan_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `sc_users` (`id`);

--
-- Ketidakleluasaan untuk tabel `sc_notif`
--
ALTER TABLE `sc_notif`
  ADD CONSTRAINT `sc_notif_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `sc_users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
