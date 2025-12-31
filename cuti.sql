-- phpMyAdmin SQL Dump
-- version 4.5.1
-- http://www.phpmyadmin.net
--
-- Host: 127.0.0.1
-- Generation Time: 10 Feb 2022 pada 10.34
-- Versi Server: 10.1.13-MariaDB
-- PHP Version: 5.6.20

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `cuti`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `form_cuti`
--

CREATE TABLE `form_cuti` (
  `id_cuti` int(8) NOT NULL,
  `nama` varchar(17) DEFAULT NULL,
  `email` varchar(35) DEFAULT NULL,
  `jabatan` varchar(20) DEFAULT NULL,
  `department` varchar(15) DEFAULT NULL,
  `cuti` varchar(8) DEFAULT NULL,
  `alasan` text,
  `tgl_cuti` text,
  `tgl_msk` varchar(10) DEFAULT NULL,
  `alamat` text,
  `notelp` varchar(13) DEFAULT NULL,
  `acc_hrd` varchar(12) DEFAULT NULL,
  `acc_head` varchar(12) DEFAULT NULL,
  `catatan` text
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `form_cuti`
--

INSERT INTO `form_cuti` (`id_cuti`, `nama`, `email`, `jabatan`, `department`, `cuti`, `alasan`, `tgl_cuti`, `tgl_msk`, `alamat`, `notelp`, `acc_hrd`, `acc_head`, `catatan`) VALUES
(7, 'Sandy Nur Fajar', 'sandifajar12@gmail.com', 'IT Support', 'Operasional', 'Cuti', 'Operasional', '02/25/2022', '02/28/2022', 'Jl raya Kuta, Pulau Bali', '0877827149912', 'Setuju', 'Setuju', '-'),
(8, 'Laila Putri Amell', 'Laila Putri', 'Finance', 'Finance', 'Izin', 'Jalan-jalan Ke Bali', '02/05/2022', '02/10/2022', 'Jl. Kuta Bali', '087782761617', '-', '-', '-'),
(13, 'Novika Juarti', 'Novikabouquete@gmail.com', 'Staff Asset', 'Asset', 'Izin', 'Ingin belajar untuk kuliah di UP', '02/10/2022', '02/11/2022', 'Jl. Kebon nanas pinggir tol', '087782761617', '-', '-', '-'),
(14, 'Nuni Tresna', 'nuni.tresna.nt@gmail.com', 'Staff HRD', 'HRD', 'Lainnya', 'Ambil raport anak', '02/03/2022', '02/04/2022', 'Jl. Halim perdana Kusuma', '0877827149912', 'Setuju', 'Tidak Setuju', 'Diharapkan agar tetap online'),
(15, 'Syalim Muhammad A', 'aslambojong@gmail.com', 'Staff AR', 'Finance', 'Cuti', 'Izin bayaran kuliah', '02/01/2022', '02/03/2022', 'Jl. Bojong gede, bogor Jawa Barat', '02194757966', '-', '-', '-'),
(20, 'Odih', 'odihsaputra@gmail.com', 'Office Boy', 'General Affair', 'Cuti', 'Acara anak sunatan', '02/11/2022', '02/15/2022', 'Jl. Bogor utara, Jawa Barat', '02194757966', 'Setuju', 'Setuju', 'Di harapkan dapat standby');

-- --------------------------------------------------------

--
-- Struktur dari tabel `karyawan`
--

CREATE TABLE `karyawan` (
  `id` int(11) NOT NULL,
  `username` varchar(20) DEFAULT NULL,
  `password` varchar(50) DEFAULT NULL,
  `nama` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `karyawan`
--

INSERT INTO `karyawan` (`id`, `username`, `password`, `nama`) VALUES
(1, 'zetka', '6d0c50b8eb7f859cf33d767a0e72f974', 'Zetka Group');

-- --------------------------------------------------------

--
-- Struktur dari tabel `login`
--

CREATE TABLE `login` (
  `id` int(11) NOT NULL,
  `user` varchar(20) DEFAULT NULL,
  `pass` varchar(50) DEFAULT NULL,
  `karyawan` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `login`
--

INSERT INTO `login` (`id`, `user`, `pass`, `karyawan`) VALUES
(1, 'sandy', 'c6c61abda705fbc0728c076d60ed74b8', 'Sandy Nur Fajar'),
(2, 'laila', 'c6c61abda705fbc0728c076d60ed74b8', 'Laila Putri'),
(3, 'nuni', '6d0c50b8eb7f859cf33d767a0e72f974', 'Nuni Tresna'),
(4, 'junita', '6d0c50b8eb7f859cf33d767a0e72f974', 'Junita Asimasitumorang');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `form_cuti`
--
ALTER TABLE `form_cuti`
  ADD PRIMARY KEY (`id_cuti`);

--
-- Indexes for table `karyawan`
--
ALTER TABLE `karyawan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `login`
--
ALTER TABLE `login`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `form_cuti`
--
ALTER TABLE `form_cuti`
  MODIFY `id_cuti` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;
--
-- AUTO_INCREMENT for table `karyawan`
--
ALTER TABLE `karyawan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
--
-- AUTO_INCREMENT for table `login`
--
ALTER TABLE `login`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
