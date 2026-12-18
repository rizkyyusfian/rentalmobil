-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 21 Jan 2023 pada 04.44
-- Versi server: 10.4.24-MariaDB
-- Versi PHP: 8.1.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `kelengkapan_mobils`
--

CREATE TABLE `kelengkapan_mobils` (
  `idkelengkapan_mobils` int(11) NOT NULL,
  `nama_barang` varchar(255) DEFAULT NULL,
  `status` enum('ada','tidak') DEFAULT NULL,
  `detail_kelengkapan` varchar(255) DEFAULT NULL,
  `biaya_tambahan` double DEFAULT NULL,
  `pengembalians_idpengembalians` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `kondisi_mobils`
--

CREATE TABLE `kondisi_mobils` (
  `idkondisi_mobil` int(11) NOT NULL,
  `kondisi` enum('baik','rusak') DEFAULT NULL,
  `detail_kondisi` varchar(255) DEFAULT NULL,
  `biaya_tambahan` double DEFAULT NULL,
  `pengembalians_idpengembalians` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `mobilrawats`
--

CREATE TABLE `mobilrawats` (
  `idmobil_rawats` int(11) NOT NULL,
  `mobils_idmobil` int(11) DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `tanggal_perawatan` date DEFAULT NULL,
  `tanggal_perawatan_selesai` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `mobils`
--

CREATE TABLE `mobils` (
  `idmobils` int(11) NOT NULL,
  `nama_mobil` varchar(45) DEFAULT NULL,
  `tahun_mobil` varchar(45) DEFAULT NULL,
  `merk_mobil` enum('toyota','suzuki','honda','daihatsu','nissan','jeep') DEFAULT NULL,
  `jenis_mobil` enum('automatic','manual') DEFAULT NULL,
  `status` enum('tersedia','sedang tidak tersedia') DEFAULT NULL,
  `harga_per_hari` double DEFAULT NULL,
  `harga_per_jam` double DEFAULT NULL,
  `plat_nomor` varchar(255) DEFAULT NULL,
  `foto` varchar(45) DEFAULT NULL,
  `kondisi_mobil` enum('baik','rusak') DEFAULT NULL,
  `detail_kondisi` varchar(255) DEFAULT NULL,
  `kelengkapan_mobil` varchar(255) DEFAULT NULL,
  `kapasitas` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pegawais`
--

CREATE TABLE `pegawais` (
  `idpegawai` int(11) NOT NULL,
  `nama` varchar(45) DEFAULT NULL,
  `alamat` longtext DEFAULT NULL,
  `tempat_lahir` varchar(45) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `no_telp` varchar(45) DEFAULT NULL,
  `email` varchar(45) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `divisi` enum('admin','manajer','sopir') DEFAULT NULL,
  `harga_sopir` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pelanggans`
--

CREATE TABLE `pelanggans` (
  `idpelanggan` int(11) NOT NULL,
  `nama` varchar(45) DEFAULT NULL,
  `tempat_lahir` varchar(45) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `alamat` varchar(45) DEFAULT NULL,
  `notelp` varchar(45) DEFAULT NULL,
  `email` varchar(45) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `diskon` int(11) DEFAULT NULL,
  `kartu_identitas` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengembalians`
--

CREATE TABLE `pengembalians` (
  `idpengembalians` int(11) NOT NULL,
  `tanggal_kembali` date DEFAULT NULL,
  `total_biaya_kelengkapan` double DEFAULT NULL,
  `total_biaya_kondisi` double DEFAULT NULL,
  `transaksis_idtransaksis` int(11) DEFAULT NULL,
  `mobils_idmobils` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `transaksis`
--

CREATE TABLE `transaksis` (
  `idtransaksi` int(11) NOT NULL,
  `tanggal_transaksi` date DEFAULT NULL,
  `pelanggans_idpelanggan` int(11) DEFAULT NULL,
  `pegawais_idpegawai` int(11) DEFAULT NULL,
  `nota` int(11) DEFAULT NULL,
  `total_awal` int(11) DEFAULT NULL,
  `total_akhir` int(11) DEFAULT NULL,
  `bukti_transfer` varchar(255) DEFAULT NULL,
  `sts_bayar` enum('proses','sudah proses') DEFAULT NULL,
  `sts_mobil` enum('dikembalikan','belum dikembalikan') DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `transaksis_has_mobils`
--

CREATE TABLE `transaksis_has_mobils` (
  `transaksis_idtransaksis` int(11) NOT NULL,
  `mobils_idmobils` int(11) DEFAULT NULL,
  `jumlah_hari` int(11) DEFAULT NULL,
  `tanggal_pinjam` date DEFAULT NULL,
  `tanggal_kembali` date DEFAULT NULL,
  `kategori` enum('hari','jam') DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `usersrentals`
--

CREATE TABLE `usersrentals` (
  `idrental` int(11) NOT NULL,
  `nama_rental` varchar(45) DEFAULT NULL,
  `nama_lengkap_rental` varchar(255) DEFAULT NULL,
  `nama_owner` varchar(45) DEFAULT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `nohp` varchar(45) DEFAULT NULL,
  `email` varchar(45) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `kota` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 ROW_FORMAT=DYNAMIC;

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `kelengkapan_mobils`
--
ALTER TABLE `kelengkapan_mobils`
  ADD PRIMARY KEY (`idkelengkapan_mobils`);

--
-- Indeks untuk tabel `kondisi_mobils`
--
ALTER TABLE `kondisi_mobils`
  ADD PRIMARY KEY (`idkondisi_mobil`);

--
-- Indeks untuk tabel `mobilrawats`
--
ALTER TABLE `mobilrawats`
  ADD PRIMARY KEY (`idmobil_rawats`);

--
-- Indeks untuk tabel `mobils`
--
ALTER TABLE `mobils`
  ADD PRIMARY KEY (`idmobils`);

--
-- Indeks untuk tabel `pegawais`
--
ALTER TABLE `pegawais`
  ADD PRIMARY KEY (`idpegawai`);

--
-- Indeks untuk tabel `pelanggans`
--
ALTER TABLE `pelanggans`
  ADD PRIMARY KEY (`idpelanggan`);

--
-- Indeks untuk tabel `pengembalians`
--
ALTER TABLE `pengembalians`
  ADD PRIMARY KEY (`idpengembalians`);

--
-- Indeks untuk tabel `transaksis`
--
ALTER TABLE `transaksis`
  ADD PRIMARY KEY (`idtransaksi`);

--
-- Indeks untuk tabel `transaksis_has_mobils`
--
ALTER TABLE `transaksis_has_mobils`
  ADD PRIMARY KEY (`transaksis_idtransaksis`);

--
-- Indeks untuk tabel `usersrentals`
--
ALTER TABLE `usersrentals`
  ADD PRIMARY KEY (`idrental`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `kelengkapan_mobils`
--
ALTER TABLE `kelengkapan_mobils`
  MODIFY `idkelengkapan_mobils` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `kondisi_mobils`
--
ALTER TABLE `kondisi_mobils`
  MODIFY `idkondisi_mobil` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `mobilrawats`
--
ALTER TABLE `mobilrawats`
  MODIFY `idmobil_rawats` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `mobils`
--
ALTER TABLE `mobils`
  MODIFY `idmobils` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `pegawais`
--
ALTER TABLE `pegawais`
  MODIFY `idpegawai` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `pelanggans`
--
ALTER TABLE `pelanggans`
  MODIFY `idpelanggan` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `pengembalians`
--
ALTER TABLE `pengembalians`
  MODIFY `idpengembalians` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `transaksis`
--
ALTER TABLE `transaksis`
  MODIFY `idtransaksi` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `transaksis_has_mobils`
--
ALTER TABLE `transaksis_has_mobils`
  MODIFY `transaksis_idtransaksis` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `usersrentals`
--
ALTER TABLE `usersrentals`
  MODIFY `idrental` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
