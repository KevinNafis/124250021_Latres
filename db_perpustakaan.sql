-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 14 Bulan Mei 2026 pada 11.55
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
-- Struktur dari tabel `tbuku`
--

CREATE TABLE `tbuku` (
  `id_buku` int(50) NOT NULL,
  `kode_buku` varchar(50) NOT NULL,
  `judul_buku` varchar(50) NOT NULL,
  `pengarang` varchar(50) NOT NULL,
  `kategori` varchar(50) NOT NULL,
  `stok` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tbuku`
--

INSERT INTO `tbuku` (`id_buku`, `kode_buku`, `judul_buku`, `pengarang`, `kategori`, `stok`) VALUES
(1, 'BK001', 'Laskar Pelangi La', 'ANdrea Hirati A', 'Fiksi', '5'),
(2, 'BK002', 'Bumi Manusia', 'Pramodya ', 'Teknologi', '2'),
(3, 'BK003', 'Fisika dasar', 'holliday', 'fiksi', '15'),
(4, 'BK004', 'Sejarah dunia', 'Ahmad', 'sejarah', '12'),
(5, 'BK005', 'tahu bulat', 'kevin', 'Teknologi', '6'),
(6, 'BK006', 'mambo', 'gura', 'Sains', '2');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tpinjam`
--

CREATE TABLE `tpinjam` (
  `id_peminjaman` int(50) NOT NULL,
  `kode_peminjaman` varchar(50) NOT NULL,
  `nama_peminjam` varchar(50) NOT NULL,
  `judul_buku` varchar(50) NOT NULL,
  `tanggal_pinjam` date NOT NULL,
  `tanggal_kembali` date NOT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'Dipinjam'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tpinjam`
--

INSERT INTO `tpinjam` (`id_peminjaman`, `kode_peminjaman`, `nama_peminjam`, `judul_buku`, `tanggal_pinjam`, `tanggal_kembali`, `status`) VALUES
(1, 'pj001', 'rudi', 'Laskar Pelangi', '2026-05-12', '2026-05-14', 'Dikembalikan'),
(2, 'pj002', 'anto', 'Bumi Manusia', '2026-05-04', '2026-05-22', 'Dikembalikan'),
(3, 'pj003', 'anto', 'Laskar Pelangi L', '2026-05-12', '2026-05-22', 'Dikembalikan'),
(4, 'pj004', 'andi', 'Laskar Pelangi L', '2026-05-06', '2026-05-28', 'Dikembalikan'),
(5, 'pj005', 'anri', 'tahu bulat', '2026-05-07', '2026-05-19', 'Dikembalikan'),
(6, 'pj006', 'anwar', 'Laskar Pelangi L', '2026-05-12', '2026-05-17', 'Dikembalikan'),
(7, 'pj007', 'anto', 'Laskar Pelangi L', '2026-05-04', '2026-05-17', 'Dikembalikan'),
(8, 'pj008', 'andi', 'Laskar Pelangi L', '2026-04-29', '2026-05-13', 'Dikembalikan'),
(9, 'pj009', 'anto', 'Laskar Pelangi L', '2026-05-11', '2026-05-23', 'Dipinjam'),
(10, 'pj010', 'anri', 'Laskar Pelangi L', '2026-04-27', '2026-05-17', 'Dipinjam'),
(11, 'pj100', 'andi', 'Bumi Manusia', '2026-05-07', '2026-05-03', 'Dipinjam');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tusers`
--

CREATE TABLE `tusers` (
  `id_users` int(50) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tusers`
--

INSERT INTO `tusers` (`id_users`, `username`, `password`) VALUES
(1, 'admin', 'admin123');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `tbuku`
--
ALTER TABLE `tbuku`
  ADD PRIMARY KEY (`id_buku`),
  ADD UNIQUE KEY `kode_buku` (`kode_buku`);

--
-- Indeks untuk tabel `tpinjam`
--
ALTER TABLE `tpinjam`
  ADD PRIMARY KEY (`id_peminjaman`),
  ADD UNIQUE KEY `kode_peminjaman` (`kode_peminjaman`);

--
-- Indeks untuk tabel `tusers`
--
ALTER TABLE `tusers`
  ADD PRIMARY KEY (`id_users`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `tbuku`
--
ALTER TABLE `tbuku`
  MODIFY `id_buku` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT untuk tabel `tpinjam`
--
ALTER TABLE `tpinjam`
  MODIFY `id_peminjaman` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `tusers`
--
ALTER TABLE `tusers`
  MODIFY `id_users` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
