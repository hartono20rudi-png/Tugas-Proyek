-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 09 Des 2026 pada 21.31
-- Versi server: 10.4.27-MariaDB
-- Versi PHP: 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sipapd`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `perangkat_daerah`
--

CREATE TABLE `perangkat_daerah` (
  `id` int(11) NOT NULL,
  `nama_unit` varchar(180) NOT NULL,
  `kode_unit` varchar(30) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `perangkat_daerah`
--

INSERT INTO `perangkat_daerah` (`id`, `nama_unit`, `kode_unit`, `created_at`) VALUES
(1, 'Dinas Komunikasi dan Informatika', 'DISKOMINFO', '2026-12-09 05:28:15'),
(2, 'Dinas Pendidikan', 'DISDIK', '2026-12-09 05:28:15'),
(3, 'Dinas Kesehatan', 'DINKES', '2026-12-09 05:28:15'),
(4, 'Kecamatan Kotabumi', 'KEC-KTB', '2026-12-09 05:28:15'),
(5, 'Kecamatan Kotabumi Udik', 'KEC-KTB-U', '2026-12-09 10:27:17'),
(6, 'Dinas Sosial', 'DINSOS', '2026-12-09 10:28:07');

-- --------------------------------------------------------

--
-- Struktur dari tabel `progress_notes`
--

CREATE TABLE `progress_notes` (
  `id` bigint(20) NOT NULL,
  `request_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `note` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `progress_notes`
--

INSERT INTO `progress_notes` (`id`, `request_id`, `user_id`, `note`, `created_at`) VALUES
(1, 1, 6, 'selesai', '2026-12-09 06:17:23'),
(2, 2, 5, 'proses', '2026-12-09 10:17:50'),
(3, 13, 5, 'proses pengecekan', '2026-12-09 11:08:32'),
(4, 13, 5, 'masih tetap proses', '2026-12-09 11:09:45');

-- --------------------------------------------------------

--
-- Struktur dari tabel `requests`
--

CREATE TABLE `requests` (
  `id` int(11) NOT NULL,
  `kode` varchar(40) NOT NULL,
  `unit_id` int(11) NOT NULL,
  `operator_id` int(11) NOT NULL,
  `developer_id` int(11) DEFAULT NULL,
  `judul` varchar(220) NOT NULL,
  `jenis` enum('Aplikasi Baru','Pengembangan Fitur','Perbaikan Bug') NOT NULL,
  `deskripsi` text NOT NULL,
  `alasan` text DEFAULT NULL,
  `status` enum('Diajukan','Diverifikasi','Disetujui','Dikerjakan','Selesai','Ditolak') NOT NULL DEFAULT 'Diajukan',
  `prioritas` enum('Rendah','Sedang','Tinggi','Kritis') DEFAULT NULL,
  `catatan_admin` text DEFAULT NULL,
  `lampiran` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `requests`
--

INSERT INTO `requests` (`id`, `kode`, `unit_id`, `operator_id`, `developer_id`, `judul`, `jenis`, `deskripsi`, `alasan`, `status`, `prioritas`, `catatan_admin`, `lampiran`, `created_at`, `updated_at`) VALUES
(1, 'SIPAPD-20261209-B19A', 2, 7, 6, 'Permasalahan Pada System', 'Perbaikan Bug', 'System Tidak Berjalan', 'System Sangat Dibutuhkan', 'Selesai', 'Sedang', 'Diverifikasi oleh admin', NULL, '2026-12-09 06:10:48', '2026-12-09 06:17:33'),
(2, 'SIPAPD-20261209-163D', 2, 7, 5, 'Permasalahan Pada System Kecamatan', 'Aplikasi Baru', 'Saat System Digunakan Terjadi Error 404', 'Aplikasi Saat Ini Akan Digunakan', 'Dikerjakan', 'Tinggi', 'Diverifikasi oleh admin', '0254cf7a9d05b73e28440b57a7795747.jpg', '2026-12-09 06:13:16', '2026-12-09 10:17:32'),
(3, 'SIPAPD-20261209-2795', 2, 7, NULL, 'Kendala System Error', 'Pengembangan Fitur', 'Fitur Tidak Jalan Saat Di gunakan', 'Saat Ini Fitur Sangat Diperlukan', 'Diajukan', NULL, NULL, '64727618164a67baeaf24f955416be90.png', '2026-12-09 10:07:30', '2026-12-09 10:07:30'),
(4, 'SIPAPD-20261209-54A6', 2, 7, NULL, 'Kendala System Error', 'Aplikasi Baru', 'Kendala System Error', 'Kendala System Error', 'Diajukan', NULL, NULL, '0010e5767564f607bf355f9a69b62f49.jpg', '2026-12-09 10:08:58', '2026-12-09 10:08:58'),
(5, 'SIPAPD-20261209-E853', 2, 7, NULL, 'Kendala System Error', 'Perbaikan Bug', 'Kendala System Error', 'Kendala System Error', 'Diajukan', NULL, NULL, '80404f5d1b0b2b2894e4407d1b85cf0c.jpg', '2026-12-09 10:09:20', '2026-12-09 10:09:20'),
(6, 'SIPAPD-20261209-9707', 4, 8, NULL, 'Kendala System Error saat digunakan', 'Aplikasi Baru', 'minta bantuannya untuk perbaikan sistem baru tidak berjalan', 'minta bantuannya untuk perbaikan sistem baru tidak berjalan', 'Diajukan', NULL, NULL, NULL, '2026-12-09 10:10:45', '2026-12-09 10:10:45'),
(7, 'SIPAPD-20261209-D163', 4, 8, NULL, 'Kendala System Error saat digunakan', 'Aplikasi Baru', 'sistem tidak bisa dijalankan', 'sanagat urgensi', 'Diverifikasi', NULL, 'Diverifikasi oleh admin', '0d1e69bf85c66a816949fe29db111169.jpg', '2026-12-09 10:11:37', '2026-12-09 10:53:00'),
(8, 'SIPAPD-20261209-A11E', 4, 8, 6, 'Sistem Error', 'Pengembangan Fitur', 'Fitur baru error', 'penggunaan sistem error', 'Disetujui', 'Tinggi', 'Diverifikasi oleh admin', 'd0a9b82a4650c71f73ef89f870e1dfaf.png', '2026-12-09 10:12:50', '2026-12-09 10:16:53'),
(9, 'SIPAPD-20261209-56D5', 4, 8, NULL, 'Sistem Error', 'Aplikasi Baru', 'sistem tidak bisa digunakan', 'sistem tidak bisa digunakan', 'Diajukan', NULL, NULL, 'cc733997faeed4b8a1f06db6298c6936.png', '2026-12-09 10:14:56', '2026-12-09 13:21:57'),
(10, 'SIPAPD-20261209-FB38', 4, 8, 5, 'Kendala System Error saat digunakan', 'Aplikasi Baru', 'Kendala System Error saat digunakan', 'Kendala System Error saat digunakan', 'Disetujui', 'Sedang', 'Diverifikasi oleh admin', NULL, '2026-12-09 10:15:27', '2026-12-09 10:16:24'),
(11, 'SIPAPD-20261209-B0D0', 6, 9, NULL, 'Kendala System Error saat digunakan', 'Aplikasi Baru', 'Kendala System Error saat digunakan', 'Kendala System Error saat digunakan', 'Diajukan', NULL, NULL, '85fba6747fd217db59bc9371198bfc73.jpg', '2026-12-09 11:03:09', '2026-12-09 11:03:09'),
(12, 'SIPAPD-20261209-228B', 5, 10, NULL, 'Kendala System Error saat digunakan', 'Aplikasi Baru', 'Kendala System Error saat digunakan', 'Kendala System Error saat digunakan', 'Diajukan', NULL, NULL, '271aa92b2181d6de29b4b4a7de26e731.png', '2026-12-09 11:03:48', '2026-12-09 11:03:48'),
(13, 'SIPAPD-20261209-3690', 3, 11, 5, 'Kendala System Error saat digunakan', 'Aplikasi Baru', 'Kendala System Error saat digunakan', 'Kendala System Error saat digunakan', 'Selesai', 'Sedang', 'Diverifikasi oleh admin', '684098c273ffcb657990a7b43e5ceda5.jpg', '2026-12-09 11:06:22', '2026-12-09 11:09:57'),
(14, 'SIPAPD-20261209-40A1', 6, 9, NULL, 'Kendala System Error saat digunakan', 'Aplikasi Baru', 'Kendala System Error saat digunakan', 'Kendala System Error saat digunakan', 'Diajukan', NULL, NULL, 'f822b531c23bddcbf5074bcffcb47d24.jpg', '2026-12-09 12:30:20', '2026-12-09 12:30:20'),
(15, 'SIPAPD-20261209-5917', 6, 9, NULL, 'Kendala System Error', 'Aplikasi Baru', 'Kendala System Error', 'Kendala System Error', 'Diajukan', NULL, NULL, 'b5dd37efaae92ddd9a8485cf8b1ea834.jpg', '2026-12-09 12:30:39', '2026-12-09 12:30:39'),
(16, 'SIPAPD-20261209-BAD3', 3, 11, NULL, 'Kendala System Error', 'Aplikasi Baru', 'Kendala System Error', 'Kendala System Error', 'Diajukan', NULL, NULL, '3b275cbb976b4b2f5158c404d8e422ca.png', '2026-12-09 12:31:38', '2026-12-09 12:31:38');

-- --------------------------------------------------------

--
-- Struktur dari tabel `request_histories`
--

CREATE TABLE `request_histories` (
  `id` bigint(20) NOT NULL,
  `request_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `old_status` varchar(30) DEFAULT NULL,
  `new_status` varchar(30) NOT NULL,
  `note` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `request_histories`
--

INSERT INTO `request_histories` (`id`, `request_id`, `user_id`, `old_status`, `new_status`, `note`, `created_at`) VALUES
(1, 1, 7, NULL, 'Diajukan', 'Permintaan dibuat oleh operator', '2026-12-09 06:10:48'),
(2, 2, 7, NULL, 'Diajukan', 'Permintaan dibuat oleh operator', '2026-12-09 06:13:16'),
(3, 2, 4, 'Diajukan', 'Diverifikasi', 'Diverifikasi oleh admin', '2026-12-09 06:14:12'),
(4, 2, 4, 'Diverifikasi', 'Disetujui', 'Disetujui dan ditugaskan', '2026-12-09 06:14:25'),
(5, 1, 4, 'Diajukan', 'Diverifikasi', 'Diverifikasi oleh admin', '2026-12-09 06:16:36'),
(6, 1, 4, 'Diverifikasi', 'Disetujui', 'Disetujui dan ditugaskan', '2026-12-09 06:16:43'),
(7, 1, 6, 'Disetujui', 'Dikerjakan', 'Pekerjaan dimulai', '2026-12-09 06:17:16'),
(8, 1, 6, 'Dikerjakan', 'Selesai', 'selesai', '2026-12-09 06:17:33'),
(9, 3, 7, NULL, 'Diajukan', 'Permintaan dibuat oleh operator', '2026-12-09 10:07:31'),
(10, 4, 7, NULL, 'Diajukan', 'Permintaan dibuat oleh operator', '2026-12-09 10:08:58'),
(11, 5, 7, NULL, 'Diajukan', 'Permintaan dibuat oleh operator', '2026-12-09 10:09:20'),
(12, 6, 8, NULL, 'Diajukan', 'Permintaan dibuat oleh operator', '2026-12-09 10:10:45'),
(13, 7, 8, NULL, 'Diajukan', 'Permintaan dibuat oleh operator', '2026-12-09 10:11:37'),
(14, 8, 8, NULL, 'Diajukan', 'Permintaan dibuat oleh operator', '2026-12-09 10:12:51'),
(15, 9, 8, NULL, 'Diajukan', 'Permintaan dibuat oleh operator', '2026-12-09 10:14:57'),
(16, 10, 8, NULL, 'Diajukan', 'Permintaan dibuat oleh operator', '2026-12-09 10:15:27'),
(17, 10, 4, 'Diajukan', 'Diverifikasi', 'Diverifikasi oleh admin', '2026-12-09 10:16:13'),
(18, 10, 4, 'Diverifikasi', 'Disetujui', 'Disetujui dan ditugaskan', '2026-12-09 10:16:24'),
(19, 8, 4, 'Diajukan', 'Diverifikasi', 'Diverifikasi oleh admin', '2026-12-09 10:16:47'),
(20, 8, 4, 'Diverifikasi', 'Disetujui', 'Disetujui dan ditugaskan', '2026-12-09 10:16:53'),
(21, 2, 5, 'Disetujui', 'Dikerjakan', 'Pekerjaan dimulai', '2026-12-09 10:17:32'),
(22, 7, 4, 'Diajukan', 'Diverifikasi', 'Diverifikasi oleh admin', '2026-12-09 10:53:00'),
(23, 11, 9, NULL, 'Diajukan', 'Permintaan dibuat oleh operator', '2026-12-09 11:03:09'),
(24, 12, 10, NULL, 'Diajukan', 'Permintaan dibuat oleh operator', '2026-12-09 11:03:48'),
(25, 13, 11, NULL, 'Diajukan', 'Permintaan dibuat oleh operator', '2026-12-09 11:06:23'),
(26, 13, 4, 'Diajukan', 'Diverifikasi', 'Diverifikasi oleh admin', '2026-12-09 11:06:52'),
(27, 13, 4, 'Diverifikasi', 'Disetujui', 'Disetujui dan ditugaskan', '2026-12-09 11:07:34'),
(28, 13, 5, 'Disetujui', 'Dikerjakan', 'Pekerjaan dimulai', '2026-12-09 11:08:19'),
(29, 13, 5, 'Dikerjakan', 'Selesai', 'selesai', '2026-12-09 11:09:57'),
(30, 14, 9, NULL, 'Diajukan', 'Permintaan dibuat oleh operator', '2026-12-09 12:30:20'),
(31, 15, 9, NULL, 'Diajukan', 'Permintaan dibuat oleh operator', '2026-12-09 12:30:39'),
(32, 16, 11, NULL, 'Diajukan', 'Permintaan dibuat oleh operator', '2026-12-09 12:31:38');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(150) NOT NULL,
  `email` varchar(190) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','developer','operator') NOT NULL,
  `unit_id` int(11) DEFAULT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `nama`, `email`, `password`, `role`, `unit_id`, `aktif`, `created_at`) VALUES
(1, 'AdminDiskominfo', 'admin@sipapd.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', NULL, 1, '2026-12-09 05:28:16'),
(4, 'Admin Diskominfo', 'admin@gmail.com', '$2y$10$C2jf.lBi0tYMNDtfSZonsOx4eVKZ.k5EMZ1a8TXz56rTI97vYnlfS', 'admin', NULL, 1, '2026-12-09 05:55:16'),
(5, 'Developer', 'Developer@gmail.com', '$2y$10$YKnpPUGSmPjaz7dUdj06.eCy4RYtxYKT3AYI.dbAVlhFK4nE.c5fe', 'developer', NULL, 1, '2026-12-09 05:57:21'),
(6, 'Developer2', 'Developer2@gmail.com', '$2y$10$spGXL70oCSgqyme5xJI1Guiik.1WxejyAxO1DwEox5mJ1bGwz4ED6', 'developer', NULL, 1, '2026-12-09 05:58:53'),
(7, 'Operator', 'operator.dinas@gmail.com', '$2y$10$0HmdYvCZopfdaxtmXBOY9OU62Ne8KgvRNTvUX.cqkG8afctN3MsOK', 'operator', 2, 1, '2026-12-09 06:00:08'),
(8, 'Operator', 'operator.kecamatan@gmail.com', '$2y$10$Euqtsvq1KM6Z33AMFY/oCeO6928TTw3RquT4LAT6sdfFaZTeXIPLm', 'operator', 4, 1, '2026-12-09 06:01:00'),
(9, 'operator', 'Operator.dinsos@gmail.com', '$2y$10$CVTV0NZOpiFjgNxdmMa6j.MAXTGQJnuLUP1YkC38VEb0521C1tIFe', 'operator', 6, 1, '2026-12-09 10:59:24'),
(10, 'operator', 'Operator.kecamatanktbu@gmail.com', '$2y$10$zsV3N1VPw9EXtijWBMD/MOk62LD9LPEgtChTIjgmiIXTEGdifO95C', 'operator', 5, 1, '2026-12-09 11:00:01'),
(11, 'operator', 'Operator.dinaskesehatan@gmail.com', '$2y$10$lNO.eaDHocJVCiKyf97qjeG.2K0XZAceFymdtZS/4.oSM.5SDSfO.', 'operator', 3, 1, '2026-12-09 11:05:43');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `perangkat_daerah`
--
ALTER TABLE `perangkat_daerah`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_unit` (`kode_unit`);

--
-- Indeks untuk tabel `progress_notes`
--
ALTER TABLE `progress_notes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_progress_req` (`request_id`),
  ADD KEY `fk_progress_user` (`user_id`);

--
-- Indeks untuk tabel `requests`
--
ALTER TABLE `requests`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode` (`kode`),
  ADD KEY `fk_req_operator` (`operator_id`),
  ADD KEY `idx_req_status` (`status`),
  ADD KEY `idx_req_unit` (`unit_id`),
  ADD KEY `idx_req_developer` (`developer_id`);

--
-- Indeks untuk tabel `request_histories`
--
ALTER TABLE `request_histories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_hist_req` (`request_id`),
  ADD KEY `fk_hist_user` (`user_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `fk_users_unit` (`unit_id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `perangkat_daerah`
--
ALTER TABLE `perangkat_daerah`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `progress_notes`
--
ALTER TABLE `progress_notes`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `requests`
--
ALTER TABLE `requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT untuk tabel `request_histories`
--
ALTER TABLE `request_histories`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `progress_notes`
--
ALTER TABLE `progress_notes`
  ADD CONSTRAINT `fk_progress_req` FOREIGN KEY (`request_id`) REFERENCES `requests` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_progress_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Ketidakleluasaan untuk tabel `requests`
--
ALTER TABLE `requests`
  ADD CONSTRAINT `fk_req_developer` FOREIGN KEY (`developer_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_req_operator` FOREIGN KEY (`operator_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `fk_req_unit` FOREIGN KEY (`unit_id`) REFERENCES `perangkat_daerah` (`id`);

--
-- Ketidakleluasaan untuk tabel `request_histories`
--
ALTER TABLE `request_histories`
  ADD CONSTRAINT `fk_hist_req` FOREIGN KEY (`request_id`) REFERENCES `requests` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_hist_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Ketidakleluasaan untuk tabel `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `fk_users_unit` FOREIGN KEY (`unit_id`) REFERENCES `perangkat_daerah` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
