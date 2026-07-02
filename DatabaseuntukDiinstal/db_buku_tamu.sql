-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 02 Jul 2026 pada 13.28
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
-- Database: `db_buku_tamu`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `buku_tamu`
--

CREATE TABLE `buku_tamu` (
  `id` int(11) NOT NULL,
  `nama_tamu` varchar(100) NOT NULL,
  `instansi` varchar(100) NOT NULL,
  `keperluan` text NOT NULL,
  `tanggal_kunjungan` date NOT NULL,
  `jam_kunjungan` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `buku_tamu`
--

INSERT INTO `buku_tamu` (`id`, `nama_tamu`, `instansi`, `keperluan`, `tanggal_kunjungan`, `jam_kunjungan`) VALUES
(2, 'Siti Rahma', 'Kelas XI IPA 2', 'Beljar', '2026-06-27', '10:20:00'),
(3, 'Budi Santoso', 'Guru Bahasa Indonesia', 'Mencari bahan ajar', '2026-06-27', '11:00:00'),
(4, 'Aulya Rakhmawati', 'XII A', 'Membaca buku', '2026-06-29', '09:15:00'),
(5, 'Muhammad Syawal', 'Kelas XII IPA 1', 'Pinjam Buku', '2026-06-10', '10:11:00'),
(7, 'Ihsar Sarhiru', 'Kelas XII IPA 1', 'Mencari buku mapel IPA', '2025-11-10', '07:45:00'),
(11, 'Artika', 'Kelas XII IPA 1', 'Membaca buku', '2026-09-20', '08:00:00'),
(15, 'Adi', 'Kelas XII IPA 1', 'Beljar', '2026-07-02', '09:34:00'),
(22, 'Ririn', 'Guru BK', 'Membaca Buku', '2026-01-23', '10:00:00');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `buku_tamu`
--
ALTER TABLE `buku_tamu`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `buku_tamu`
--
ALTER TABLE `buku_tamu`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
