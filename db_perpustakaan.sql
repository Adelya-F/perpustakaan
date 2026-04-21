-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 21 Apr 2026 pada 06.17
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
-- Database: `db_perpustakaan`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `buku`
--

CREATE TABLE `buku` (
  `id` int(11) NOT NULL,
  `judul` varchar(200) NOT NULL,
  `penulis` varchar(100) NOT NULL,
  `penerbit` varchar(100) DEFAULT NULL,
  `tahun` int(4) DEFAULT NULL,
  `stok` int(11) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `buku`
--

INSERT INTO `buku` (`id`, `judul`, `penulis`, `penerbit`, `tahun`, `stok`, `created_at`) VALUES
(1, 'Laravel guide', 'Adildel', 'Informatika', 2023, 5, '2026-04-20 05:36:32'),
(2, 'MySQL', 'Siti Aminah', 'gramedia', 2022, 3, '2026-04-20 05:36:32'),
(3, 'Panduan Ui/Ux', 'Joko solo', 'Gramedia', 2021, 2, '2026-04-20 05:36:32'),
(5, 'Filosofi Teras', 'Joko Widadi', 'smk tilas', 2019, 4, '2026-04-21 00:06:58'),
(6, 'Laut Bercerita', 'Leila S Chudori', 'Gramedia', 2015, 5, '2026-04-21 00:06:58'),
(9, 'Animal Farm', 'George Orwell', 'Gramedia', 1997, 8, '2026-04-21 00:08:37'),
(10, 'Madilog', 'Tan Malaka', 'Gramedia', 1945, 7, '2026-04-21 00:08:37'),
(13, '1984', 'George Orwell', 'Gramedia', 1987, 11, '2026-04-21 00:10:32'),
(14, 'Bumi', 'Tere Liye', 'Gramedia', 2011, 19, '2026-04-21 00:11:43'),
(15, 'Bulan', 'Tere Liye', 'Gramedia', 2013, 5, '2026-04-21 00:11:43'),
(16, 'How to be a stoic', 'lupalagi widodo', 'gramedia', 2026, 8, '2026-04-21 00:45:16'),
(17, 'Bicara itu ada seninya', 'OH SUHYANG', 'gramedia', 2013, 5, '2026-04-21 00:45:16'),
(18, ' Kumpulan Doa test pra PKL mujarab', 'Pajaya', 'gramedia', 2026, 6, '2026-04-21 00:48:30'),
(19, 'Dzikir petang pembawa rezeki', 'bahlilul', 'gramedia', 2013, 2, '2026-04-21 00:48:30'),
(20, 'Doa Selamat Dunia Akhirat', 'Bahlila Bonita', 'gramedia', 2019, 6, '2026-04-21 00:54:06');

-- --------------------------------------------------------

--
-- Struktur dari tabel `peminjaman`
--

CREATE TABLE `peminjaman` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `buku_id` int(11) NOT NULL,
  `tanggal_pinjam` date NOT NULL,
  `tanggal_kembali_rencana` date NOT NULL,
  `tanggal_kembali_aktual` date DEFAULT NULL,
  `status` enum('dipinjam','dikembalikan') DEFAULT 'dipinjam'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `peminjaman`
--

INSERT INTO `peminjaman` (`id`, `user_id`, `buku_id`, `tanggal_pinjam`, `tanggal_kembali_rencana`, `tanggal_kembali_aktual`, `status`) VALUES
(1, 4, 14, '2026-04-21', '2026-04-28', NULL, 'dipinjam');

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
  `role` enum('admin','user') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `nama_lengkap`, `email`, `role`, `created_at`) VALUES
(1, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin@perpustakaan.com', 'admin', '2026-04-20 05:36:32'),
(2, 'user1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'User Satu', 'user1@example.com', 'user', '2026-04-20 05:36:32'),
(3, 'dishadeley', '$2y$10$/E7uF98o86vSLrwhAxCX/ux/bvToTbtXtG8T.OFQ07.vDXdbaGnGm', 'dishadeley', 'dishadeley@gmail.com', 'user', '2026-04-21 00:35:15'),
(4, 'adel', '$2y$10$1ALBpr/vza2p/RquLgbiie60tZn43tpW99iypEZWOoAfqSWaNZ//C', 'adeleyah', 'adel@gmail.com', 'user', '2026-04-21 00:38:01'),
(5, 'user', 'user123', 'user test', 'user@gmail.com', 'user', '2026-04-21 00:50:07');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `buku`
--
ALTER TABLE `buku`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `buku_id` (`buku_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `buku`
--
ALTER TABLE `buku`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT untuk tabel `peminjaman`
--
ALTER TABLE `peminjaman`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD CONSTRAINT `peminjaman_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `peminjaman_ibfk_2` FOREIGN KEY (`buku_id`) REFERENCES `buku` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
