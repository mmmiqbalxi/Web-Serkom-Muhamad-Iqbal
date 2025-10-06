-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Waktu pembuatan: 06 Okt 2025 pada 05.08
-- Versi server: 8.0.30
-- Versi PHP: 8.2.9

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `smkn-1-maja`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `guru`
--

CREATE TABLE `guru` (
  `NIP` varchar(30) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `jabatan` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `guru`
--

INSERT INTO `guru` (`NIP`, `nama`, `jabatan`) VALUES
('19130988', 'Hj. Nia Anitasari, S.Pd', 'Guru Mapel Matematika'),
('19138949', 'Yanto Bendi Isriyanto, S.Pd.', 'Wakasek Bidang Kesiswaan'),
('19139819', 'Eti Rushayati, S.Pd', 'Guru Mapel Penjaskes'),
('19248744', 'Drs. Sahuri, M.M', 'Wakasek Bidang Manajemen Mutu'),
('19248789', 'Acu Samsudin, M.Kom', 'Wakasek Bidang Humas dan Hubin'),
('19283489', 'Asep Sudiana Permana, M.Pd', 'Wakasek Bidang Sarana dan Prasarana'),
('19293829', 'H. Ijang Mamay Ubaidilah, S.Ag, M.Pd', 'Wakasek Bidang Kurikulum'),
('19328419', 'Deniar Darojatun Yakti, S.Pd', 'Guru Mapel Projek IPAS'),
('19381489', 'Hj. Yeyet Rohayati, S.Pd.', 'Guru Mapel Matematika'),
('19819343', 'Nano Setiono, S.T.', 'Guru Mapel Projek IPAS, Kepala BKK'),
('19829489', 'Agus Parulian Sinaga, M.Pd', 'Guru Mapel Sejarah');

-- --------------------------------------------------------

--
-- Struktur dari tabel `saran`
--

CREATE TABLE `saran` (
  `id` int NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(120) NOT NULL,
  `pesan` text NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `saran`
--

INSERT INTO `saran` (`id`, `nama`, `email`, `pesan`, `created_at`) VALUES
(1, 'Iqbal', 'mmmiqbalxi@gmail.com', 'test', '2025-10-06 03:43:55');

-- --------------------------------------------------------

--
-- Struktur dari tabel `siswa`
--

CREATE TABLE `siswa` (
  `NIS` varchar(30) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `kelas` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `siswa`
--

INSERT INTO `siswa` (`NIS`, `nama`, `kelas`) VALUES
('2023801', 'Frimpong', 'XII RPL 2'),
('2023802', 'Van Dijk', 'XII RPL 2'),
('2023803', 'Ibou Konate', 'XII RPL 2'),
('2023804', 'Milos Kerkez', 'XII RPL 2'),
('2023805', 'Mac Allister', 'XII RPL 3'),
('2023806', 'Ryan Gravenberch', 'XII RPL 3'),
('2023807', 'Florian Wirtz', 'XII RPL 3'),
('2023808', 'Mohamed Salah', 'XII RPL 4'),
('2023809', 'Hugo Ekitike', 'XII RPL 4'),
('2023812', 'Alisson Becker', 'XII RPL 1'),
('2023899', 'Federico Chiesa', 'XII RPL 4');

-- --------------------------------------------------------

--
-- Struktur dari tabel `user`
--

CREATE TABLE `user` (
  `id` int NOT NULL,
  `email` varchar(120) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_user` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `user`
--

INSERT INTO `user` (`id`, `email`, `password`, `nama_user`) VALUES
(2, 'miqbal123@gmail.com', '$2y$10$RPirjggYkg/2z8m.ZsVTDuPmKqjDb8Mi1j1hN4qiGVEnfKYpfM8fm', 'Iqbal'),
(4, 'muhiqbal@gmail.com', '$2y$10$keM567SRXI0wFZJ.9R9LhO7WTyNi9EMUSfLAyJ.W1FKBHN7avygtC', 'Muhamad Iqbal');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `guru`
--
ALTER TABLE `guru`
  ADD PRIMARY KEY (`NIP`);

--
-- Indeks untuk tabel `saran`
--
ALTER TABLE `saran`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `siswa`
--
ALTER TABLE `siswa`
  ADD PRIMARY KEY (`NIS`);

--
-- Indeks untuk tabel `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `saran`
--
ALTER TABLE `saran`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `user`
--
ALTER TABLE `user`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
