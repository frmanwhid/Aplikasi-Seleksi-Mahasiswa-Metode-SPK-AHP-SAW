-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 24 Des 2025 pada 17.56
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `spk_ahp_saw`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `ahp_bobot`
--

CREATE TABLE `ahp_bobot` (
  `kriteria_id` int(11) NOT NULL,
  `bobot` double NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `ahp_bobot`
--

INSERT INTO `ahp_bobot` (`kriteria_id`, `bobot`) VALUES
(3, 0.65828173837335),
(5, 0.15329287833778),
(6, 0.14863160735457),
(7, 0.039793775934309);

-- --------------------------------------------------------

--
-- Struktur dari tabel `ahp_pairwise`
--

CREATE TABLE `ahp_pairwise` (
  `id` int(11) NOT NULL,
  `kriteria1` int(11) NOT NULL,
  `kriteria2` int(11) NOT NULL,
  `nilai` double NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `ahp_pairwise`
--

INSERT INTO `ahp_pairwise` (`id`, `kriteria1`, `kriteria2`, `nilai`) VALUES
(1, 3, 5, 9),
(2, 5, 3, 0.11111111111111),
(3, 3, 6, 7),
(4, 6, 3, 0.14285714285714),
(5, 3, 7, 8),
(6, 7, 3, 0.125),
(7, 5, 6, 1),
(8, 6, 5, 1),
(9, 5, 7, 8),
(10, 7, 5, 0.125),
(11, 6, 7, 7),
(12, 7, 6, 0.14285714285714);

-- --------------------------------------------------------

--
-- Struktur dari tabel `kriteria`
--

CREATE TABLE `kriteria` (
  `id` int(11) NOT NULL,
  `nama_kriteria` varchar(100) NOT NULL,
  `tipe` enum('benefit','cost') NOT NULL,
  `kode_kriteria` varchar(10) NOT NULL,
  `cara_penilaian` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kriteria`
--

INSERT INTO `kriteria` (`id`, `nama_kriteria`, `tipe`, `kode_kriteria`, `cara_penilaian`) VALUES
(3, 'IPK', 'benefit', 'C1', 'Input Nilai'),
(5, 'Penghasilan Orang Tua', 'cost', 'C2', 'Range'),
(6, 'Jumlah Tanggungan', 'benefit', 'C3', 'Skala'),
(7, 'Prestasi', 'benefit', 'C4', 'Skala');

-- --------------------------------------------------------

--
-- Struktur dari tabel `mahasiswa`
--

CREATE TABLE `mahasiswa` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `nim` varchar(20) DEFAULT NULL,
  `jurusan` varchar(100) DEFAULT NULL,
  `tahun_masuk` year(4) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `mahasiswa`
--

INSERT INTO `mahasiswa` (`id`, `nama`, `nim`, `jurusan`, `tahun_masuk`) VALUES
(8, 'Ahmad Fadli', '201901001', 'Teknik Informatika', '2019'),
(9, 'Siti Aisyah', '201901002', 'Teknik Informatika', '2019'),
(10, 'Muhammad Rizki', '202001003', 'Sistem Informasi', '2020'),
(11, 'Nur Halimah', '202001004', 'Sistem Informasi', '2020'),
(12, 'Dwi Pratama', '202101005', 'Teknik Komputer', '2021'),
(13, 'Putri Amelia', '202101006', 'Teknik Komputer', '2021'),
(14, 'Fajar Ramadhan', '202201007', 'Teknologi Informasi', '2022'),
(15, 'Intan Permata', '202201008', 'Teknologi Informasi', '2022'),
(16, 'Andi Saputra', '202301009', 'Teknik Informatika', '2023'),
(17, 'Nabila Khairunnisa', '202301010', 'Sistem Informasi', '2023');

-- --------------------------------------------------------

--
-- Struktur dari tabel `nilai_mahasiswa`
--

CREATE TABLE `nilai_mahasiswa` (
  `id` int(11) NOT NULL,
  `mahasiswa_id` int(11) NOT NULL,
  `kriteria_id` int(11) NOT NULL,
  `nilai` double NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `penilaian_mahasiswa`
--

CREATE TABLE `penilaian_mahasiswa` (
  `id` int(11) NOT NULL,
  `mahasiswa_id` int(11) DEFAULT NULL,
  `ipk` double DEFAULT NULL,
  `masa_studi` int(11) DEFAULT NULL,
  `toefl` int(11) DEFAULT NULL,
  `prestasi_non_akademik` int(11) DEFAULT NULL,
  `keterlibatan_pengurus` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `penilaian_mahasiswa`
--

INSERT INTO `penilaian_mahasiswa` (`id`, `mahasiswa_id`, `ipk`, `masa_studi`, `toefl`, `prestasi_non_akademik`, `keterlibatan_pengurus`) VALUES
(1, 5, 3.5, 4, 360, 4, 3),
(2, 8, 3.45, 2019, 350, 3, 5);

-- --------------------------------------------------------

--
-- Struktur dari tabel `sub_kriteria`
--

CREATE TABLE `sub_kriteria` (
  `id` int(11) NOT NULL,
  `kriteria` varchar(100) DEFAULT NULL,
  `nama_subkriteria` varchar(100) DEFAULT NULL,
  `nilai` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `sub_kriteria`
--

INSERT INTO `sub_kriteria` (`id`, `kriteria`, `nama_subkriteria`, `nilai`) VALUES
(1, 'Masa Studi', '≤ 4 Tahun', 5),
(2, 'Masa Studi', '> 4 Tahun', 3),
(3, 'Prestasi Non Akademik', 'Internasional', 5),
(4, 'Prestasi Non Akademik', 'Nasional', 4),
(5, 'Prestasi Non Akademik', 'Provinsi', 3),
(6, 'Keterlibatan Organisasi', 'Pengurus Inti', 5),
(7, 'Keterlibatan Organisasi', 'Anggota Aktif', 4),
(8, 'Keterlibatan Organisasi', 'Tidak Aktif', 2);

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `role` varchar(20) DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `nama_lengkap`, `email`, `role`, `created_at`) VALUES
(4, 'admin', '$2y$10$ij/c57gSkPLddoZuHp/H4urLef7WfuIk3ATvr/JmvFNlD87Pivkju', 'admin', 'admin@gmail.com', 'user', '2025-12-24 16:50:56');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `ahp_bobot`
--
ALTER TABLE `ahp_bobot`
  ADD PRIMARY KEY (`kriteria_id`);

--
-- Indeks untuk tabel `ahp_pairwise`
--
ALTER TABLE `ahp_pairwise`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kriteria1` (`kriteria1`),
  ADD KEY `kriteria2` (`kriteria2`);

--
-- Indeks untuk tabel `kriteria`
--
ALTER TABLE `kriteria`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `mahasiswa`
--
ALTER TABLE `mahasiswa`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `nilai_mahasiswa`
--
ALTER TABLE `nilai_mahasiswa`
  ADD PRIMARY KEY (`id`),
  ADD KEY `mahasiswa_id` (`mahasiswa_id`),
  ADD KEY `kriteria_id` (`kriteria_id`);

--
-- Indeks untuk tabel `penilaian_mahasiswa`
--
ALTER TABLE `penilaian_mahasiswa`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `mahasiswa_id` (`mahasiswa_id`);

--
-- Indeks untuk tabel `sub_kriteria`
--
ALTER TABLE `sub_kriteria`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `ahp_pairwise`
--
ALTER TABLE `ahp_pairwise`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `kriteria`
--
ALTER TABLE `kriteria`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `mahasiswa`
--
ALTER TABLE `mahasiswa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT untuk tabel `nilai_mahasiswa`
--
ALTER TABLE `nilai_mahasiswa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `penilaian_mahasiswa`
--
ALTER TABLE `penilaian_mahasiswa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `sub_kriteria`
--
ALTER TABLE `sub_kriteria`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `ahp_bobot`
--
ALTER TABLE `ahp_bobot`
  ADD CONSTRAINT `ahp_bobot_ibfk_1` FOREIGN KEY (`kriteria_id`) REFERENCES `kriteria` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `ahp_pairwise`
--
ALTER TABLE `ahp_pairwise`
  ADD CONSTRAINT `ahp_pairwise_ibfk_1` FOREIGN KEY (`kriteria1`) REFERENCES `kriteria` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `ahp_pairwise_ibfk_2` FOREIGN KEY (`kriteria2`) REFERENCES `kriteria` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `nilai_mahasiswa`
--
ALTER TABLE `nilai_mahasiswa`
  ADD CONSTRAINT `nilai_mahasiswa_ibfk_1` FOREIGN KEY (`mahasiswa_id`) REFERENCES `mahasiswa` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `nilai_mahasiswa_ibfk_2` FOREIGN KEY (`kriteria_id`) REFERENCES `kriteria` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
