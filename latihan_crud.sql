-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 11 Feb 2026 pada 16.58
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
-- Database: `latihan_crud`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_matakuliah`
--

CREATE TABLE `tbl_matakuliah` (
  `id` int(10) NOT NULL,
  `nama_mk` varchar(100) DEFAULT NULL,
  `semester` int(2) NOT NULL,
  `sks` int(10) DEFAULT NULL,
  `deskripsi_mk` text DEFAULT NULL,
  `file_materi` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tbl_matakuliah`
--

INSERT INTO `tbl_matakuliah` (`id`, `nama_mk`, `semester`, `sks`, `deskripsi_mk`, `file_materi`) VALUES
(17, 'Ilmu Kealaman Dasar', 3, 2, 'Merenung Rumusan Masalah', '6934fc7575bf9.docx'),
(18, 'Dasar Pemrograman', 1, 2, 'Pemrograman PHP', '1765080866-PENGEMBANGAN-INOVASI-DI-Masa-Depan-AAF.docx');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_user`
--

CREATE TABLE `tbl_user` (
  `id_user` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tbl_user`
--

INSERT INTO `tbl_user` (`id_user`, `username`, `password`, `email`, `created_at`) VALUES
(2, 'arifamrullah', '$2y$10$kwJzV0vGkDAETLy93IZQ5.jJkRAU98yGTtlqDL/OHrUW6hNI08Yje', 'arifamrullah@gmail.com', '2025-11-26 15:56:12'),
(3, 'muhammadarif', '$2y$10$jbf05FnLNpqezs4BQ9lJa.eBr.IDjYgUKsjxqQRdRPSzeRKMTYRNi', 'muhammadarif@gmail.com', '2025-11-26 16:11:41'),
(4, 'user1', '$2y$10$dDZ5rHkXAu8uhGwSN2WccOQ3zBjjebvrImwdI6NVHMRQgQBc55vyu', 'user1@gmail.com', '2025-11-26 18:26:21'),
(5, 'arif1', '$2y$10$OsDgFs7ID5ghFdDrIp6JmuoxV9X6R0221p2F24wKEnmaVdh5LFS02', 'arif1@gmail.com', '2025-12-03 10:45:55'),
(6, 'userarifarmuh', '$2y$10$OeJi/7Ha2lhTqvqMc1TD..VswLq6VWhx.Sow2vFi9DvpLwqPL8anW', 'arifarmuh@gmail.com', '2026-01-29 18:51:50'),
(7, 'admin', '$2y$10$8cm7N4DfCd3P3y3vTh4lvuY0WqwS.xzvjFhezP2Zf1gmheqSs9Ukm', 'admin@gmail.com', '2026-02-11 22:54:52');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `tbl_matakuliah`
--
ALTER TABLE `tbl_matakuliah`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `tbl_user`
--
ALTER TABLE `tbl_user`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `tbl_matakuliah`
--
ALTER TABLE `tbl_matakuliah`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT untuk tabel `tbl_user`
--
ALTER TABLE `tbl_user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
