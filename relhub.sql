-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: Jun 22, 2026 at 04:24 PM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `relhub`
--

-- --------------------------------------------------------

--
-- Table structure for table `bencana`
--

CREATE TABLE `bencana` (
  `id_bencana` int(16) NOT NULL,
  `nama_bencana` varchar(100) NOT NULL,
  `lokasi` text NOT NULL,
  `tgl_kejadian` timestamp NOT NULL DEFAULT current_timestamp(),
  `gambar_event` varchar(255) NOT NULL,
  `deskripsi` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bencana`
--

INSERT INTO `bencana` (`id_bencana`, `nama_bencana`, `lokasi`, `tgl_kejadian`, `gambar_event`, `deskripsi`) VALUES
(1, 'Banjir Terjang 2 Kecamatan di Boalemo, Polsek-SMK 1 Wonosari Terendam  ', 'Kabupaten Boalemo, Gorontalo', '2026-06-22 14:02:37', '6a39407de8cc5.jpeg', 'Banjir menerjang dua kecamatan di Kabupaten Boalemo, Gorontalo. Bencana tersebut mengakibatkan Polsek Wonosari dan SMK Negeri 1 Wonosari terendam banjir.'),
(2, '31 Rumah di Lubuklinggau Terendam Banjir Akibat Sungai Mesat Meluap', 'Lubuklinggau, Sumatera Selatan ', '2026-06-22 14:08:12', '6a3941cc1d9ef.jpeg', 'Sebanyak 31 rumah warga di Lubuklinggau, Sumatera Selatan, terendam banjir akibat luapan Sungai Mesat. Sungai tersebut meluap setelah hujan deras yang melanda Kota Lubuklinggau dini hari.');

-- --------------------------------------------------------

--
-- Table structure for table `berita`
--

CREATE TABLE `berita` (
  `id_berita` int(16) NOT NULL,
  `judul_berita` varchar(100) NOT NULL,
  `thumbnail` varchar(255) NOT NULL,
  `penulis` varchar(100) NOT NULL,
  `isi` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `berita`
--

INSERT INTO `berita` (`id_berita`, `judul_berita`, `thumbnail`, `penulis`, `isi`) VALUES
(1, 'Mendagri Ungkap Progres Huntara Korban Bencana Sumatera: 97% Sudah Dibangun  ', 'berita_6a39422640c20.jpeg', 'detiknews', 'Menteri Dalam Negeri (Mendagri) Tito Karnavian mengungkapkan pembangunan hunian sementara (huntara) bagi korban bencana di Aceh, Sumatera Utara, dan Sumatera Barat telah mencapai 97 persen. Pemerintah kini mengalihkan fokus pada percepatan pembangunan infrastruktur permanen di wilayah terdampak.'),
(2, 'Jatim Bersiap Hadapi El Nino, BPBD Waspadai Kekeringan dan Karhutla', 'berita_6a3942b4dfba6.jpg', 'detikjatim', 'Badan Penanggulangan Bencana Daerah (BPBD) Jawa Timur mulai mengintensifkan langkah antisipasi menghadapi musim kemarau 2026 yang diperkirakan lebih kering akibat fenomena El Nino. Selain ancaman kekeringan, sejumlah wilayah di Jatim juga diwaspadai rawan kebakaran hutan dan lahan (karhutla).\r\n');

-- --------------------------------------------------------

--
-- Table structure for table `donasi_barang`
--

CREATE TABLE `donasi_barang` (
  `id_donasiBarang` int(11) NOT NULL,
  `id_bencana` varchar(16) NOT NULL,
  `NIK` varchar(16) NOT NULL,
  `jenis` enum('sembako','pakaian','obat') NOT NULL,
  `qty` int(11) NOT NULL,
  `foto_brg` varchar(255) NOT NULL,
  `alamat_gudang` text NOT NULL,
  `nomor_resi` varchar(50) NOT NULL,
  `status` enum('dalam perjalanan','diterima','ditolak') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `donasi_dana`
--

CREATE TABLE `donasi_dana` (
  `id_donasiDana` int(16) NOT NULL,
  `id_bencana` int(11) NOT NULL,
  `id_user` varchar(16) NOT NULL,
  `nominal` decimal(15,2) NOT NULL,
  `metode_bayar` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `donasi_dana`
--

INSERT INTO `donasi_dana` (`id_donasiDana`, `id_bencana`, `id_user`, `nominal`, `metode_bayar`) VALUES
(1, 2, '1', '10000000.00', 'bca');

-- --------------------------------------------------------

--
-- Table structure for table `pendaftaran_relawan_bencana`
--

CREATE TABLE `pendaftaran_relawan_bencana` (
  `id_pendaftaran` int(16) NOT NULL,
  `id_user` varchar(16) NOT NULL,
  `id_bencana` varchar(16) NOT NULL,
  `tgl_daftar` timestamp NOT NULL DEFAULT current_timestamp(),
  `foto_ktp` varchar(255) NOT NULL,
  `foto_sertif` varchar(255) NOT NULL,
  `keahlian` varchar(255) NOT NULL,
  `penugasan` varchar(255) DEFAULT NULL,
  `status` enum('pending','diterima','ditolak') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id_user` int(16) NOT NULL,
  `username` varchar(60) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `no_hp` varchar(15) NOT NULL,
  `email` varchar(30) NOT NULL,
  `password` varchar(255) NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `pp` varchar(255) DEFAULT NULL,
  `role` enum('reguler','admin') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id_user`, `username`, `nama_lengkap`, `no_hp`, `email`, `password`, `tanggal_lahir`, `pp`, `role`) VALUES
(1, 'User1', 'Bayen Ganteng', '082124044490', 'bayen@email.com', '$2y$10$s1A9J31E3NJS7unuIQoJhOCNfOfPY6RPxGjGXobIuyKzPgtlq0DOq', '2026-03-19', NULL, 'reguler'),
(2, 'user2', 'Ujang Saepuddin', '08776217261', 'ujang@email.com', '$2y$10$uNplm17VkDeoi6CkTRX99eTBJ8LXCbBYuqQcCChwllREt2YqRL9Oa', '2026-04-23', NULL, 'reguler'),
(3, 'admin1', 'Andi Sitohang', '08299182912', 'andi@gmail.com', '$2y$10$txR8DF6DhPG2lSyOz9kXpekJr3nFtX2y3phzC5i1qRNo22Tt4R5W2', '2026-06-05', NULL, 'admin');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bencana`
--
ALTER TABLE `bencana`
  ADD PRIMARY KEY (`id_bencana`);

--
-- Indexes for table `berita`
--
ALTER TABLE `berita`
  ADD PRIMARY KEY (`id_berita`);

--
-- Indexes for table `donasi_barang`
--
ALTER TABLE `donasi_barang`
  ADD PRIMARY KEY (`id_donasiBarang`),
  ADD KEY `id_bencana` (`id_bencana`),
  ADD KEY `NIK` (`NIK`);

--
-- Indexes for table `donasi_dana`
--
ALTER TABLE `donasi_dana`
  ADD PRIMARY KEY (`id_donasiDana`),
  ADD KEY `id_bencana` (`id_bencana`),
  ADD KEY `NIK` (`id_user`);

--
-- Indexes for table `pendaftaran_relawan_bencana`
--
ALTER TABLE `pendaftaran_relawan_bencana`
  ADD PRIMARY KEY (`id_pendaftaran`),
  ADD KEY `NIK` (`id_user`),
  ADD KEY `id_bencana` (`id_bencana`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bencana`
--
ALTER TABLE `bencana`
  MODIFY `id_bencana` int(16) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `berita`
--
ALTER TABLE `berita`
  MODIFY `id_berita` int(16) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `donasi_dana`
--
ALTER TABLE `donasi_dana`
  MODIFY `id_donasiDana` int(16) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `pendaftaran_relawan_bencana`
--
ALTER TABLE `pendaftaran_relawan_bencana`
  MODIFY `id_pendaftaran` int(16) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int(16) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
