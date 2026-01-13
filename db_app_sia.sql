-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jun 23, 2025 at 06:03 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_app_sia`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_akun`
--

CREATE TABLE `tbl_akun` (
  `akun_id` int NOT NULL,
  `nama_akun` varchar(50) NOT NULL DEFAULT '0',
  `jenis_akun` varchar(50) NOT NULL DEFAULT '0',
  `tipe_saldo` varchar(50) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_akun`
--

INSERT INTO `tbl_akun` (`akun_id`, `nama_akun`, `jenis_akun`, `tipe_saldo`) VALUES
(1, 'Wawa', 'Aset', 'debit'),
(7, 'Rindi', 'Piutang Usaha', 'kredit'),
(8, 'Hafis', 'Keuntungan', 'debit');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_barang`
--

CREATE TABLE `tbl_barang` (
  `barang_id` int NOT NULL,
  `nama_barang` varchar(50) NOT NULL DEFAULT '0',
  `harga_beli` int NOT NULL DEFAULT '0',
  `harga_jual` int NOT NULL DEFAULT '0',
  `stok` int NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_barang`
--

INSERT INTO `tbl_barang` (`barang_id`, `nama_barang`, `harga_beli`, `harga_jual`, `stok`) VALUES
(1, 'Infinix', 1800000, 2300000, 15),
(3, 'Oppo', 2000000, 2500000, 32),
(4, 'Vivo', 750000, 1000000, 12),
(6, 'Redmi', 1800000, 2100000, 11),
(7, 'Xiaomi', 2100000, 2800000, 15);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_jurnal`
--

CREATE TABLE `tbl_jurnal` (
  `jurnal_id` int NOT NULL,
  `pembayaran_id` int DEFAULT NULL,
  `pembelian_id` int DEFAULT NULL,
  `penjualan_id` int DEFAULT NULL,
  `tanggal_jurnal` date NOT NULL,
  `akun_id` int NOT NULL,
  `debit_total` int NOT NULL,
  `kredit_total` int NOT NULL,
  `keterangan` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_jurnal`
--

INSERT INTO `tbl_jurnal` (`jurnal_id`, `pembayaran_id`, `pembelian_id`, `penjualan_id`, `tanggal_jurnal`, `akun_id`, `debit_total`, `kredit_total`, `keterangan`) VALUES
(2, NULL, NULL, 2, '2025-05-28', 7, 20000, 0, 'conntoh'),
(4, NULL, NULL, 4, '2025-05-28', 1, 6564, 0, '765'),
(5, NULL, 1, NULL, '2025-05-19', 7, 0, 900000, 'contoh'),
(6, 3, NULL, NULL, '2025-06-10', 8, 0, 987000, '-'),
(7, NULL, 3, NULL, '2025-06-23', 7, 0, 45677, '-');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_pelanggan`
--

CREATE TABLE `tbl_pelanggan` (
  `pelanggan_id` int NOT NULL,
  `nama_pelanggan` varchar(50) NOT NULL DEFAULT '0',
  `alamat` text NOT NULL,
  `telepon` char(50) NOT NULL DEFAULT '',
  `email` varchar(50) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_pelanggan`
--

INSERT INTO `tbl_pelanggan` (`pelanggan_id`, `nama_pelanggan`, `alamat`, `telepon`, `email`) VALUES
(1, 'Sutan Store', 'Binjai', '0987290101', 'sultanstore@gmail.com'),
(3, 'Mentari Ponsel', 'Kuala', '09872451667', 'mentari@gmail.com'),
(4, 'Masfis Store', 'Medan', '09876564331', 'masfisstore@gmail.com'),
(5, 'Wawae Ponsel', 'Selesai', '08348652432', 'wawae@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_pembayaran`
--

CREATE TABLE `tbl_pembayaran` (
  `pembayaran_id` int NOT NULL,
  `invoice_pembayaran` varchar(50) NOT NULL,
  `tanggal_pembayaran` date NOT NULL,
  `total_pembayaran` int NOT NULL,
  `keterangan` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_pembayaran`
--

INSERT INTO `tbl_pembayaran` (`pembayaran_id`, `invoice_pembayaran`, `tanggal_pembayaran`, `total_pembayaran`, `keterangan`) VALUES
(1, 'PB123', '2025-04-21', 200000, 'Bayar Listrik'),
(2, 'PB125', '2025-04-16', 60000, 'Beli bon'),
(3, 'PB765', '2025-04-01', 255000, 'Bayar tagihan air'),
(6, 'PB342', '2025-06-22', 34000, 'Bayar Spanduk');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_pembelian`
--

CREATE TABLE `tbl_pembelian` (
  `pembelian_id` int NOT NULL,
  `invoice_pembelian` varchar(50) NOT NULL,
  `tanggal_pembelian` date NOT NULL,
  `supplier_id` int NOT NULL,
  `jumlah_pembelian` int NOT NULL,
  `harga_pembelian` int NOT NULL,
  `total_pembelian` int NOT NULL,
  `keterangan` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_pembelian`
--

INSERT INTO `tbl_pembelian` (`pembelian_id`, `invoice_pembelian`, `tanggal_pembelian`, `supplier_id`, `jumlah_pembelian`, `harga_pembelian`, `total_pembelian`, `keterangan`) VALUES
(1, 'PMB111', '2025-04-22', 16, 2, 2500000, 5000000, 'Beli handphone oppo Reno12'),
(2, 'PMB112', '2025-04-13', 17, 5, 1700000, 8500000, 'Beli handphone Infinix seri HOT'),
(3, 'PMB113', '2025-04-27', 18, 4, 230000, 920000, 'Beli handphone vivo');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_pengguna`
--

CREATE TABLE `tbl_pengguna` (
  `user_id` int NOT NULL,
  `username` char(50) NOT NULL,
  `password` text NOT NULL,
  `nama_lengkap` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `jabatan` varchar(50) NOT NULL,
  `hak_akses` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_pengguna`
--

INSERT INTO `tbl_pengguna` (`user_id`, `username`, `password`, `nama_lengkap`, `email`, `jabatan`, `hak_akses`) VALUES
(1, 'admin', '$2y$10$iVpxlWnfRs7MoY4dxbw8pevNa5bQJPYD51NEdDqe0TZtzGPPOF8Sa', 'Administrator Web', 'admin@gmail.com', 'Administrator', 'admin'),
(11, 'karyawan', '$2y$10$WHIJrAw3gjqxwy3Ssx.F4eQYC9dY2qiPCFoOqUG7mVKstPulqwDaK', 'wawa', 'wawae@gmail.com', 'Karyawan', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_penjualan`
--

CREATE TABLE `tbl_penjualan` (
  `penjualan_id` int NOT NULL,
  `invoice_penjualan` varchar(50) NOT NULL,
  `tanggal_penjualan` date NOT NULL,
  `barang_id` int NOT NULL,
  `pelanggan_id` int NOT NULL,
  `jumlah_penjualan` int NOT NULL,
  `harga_penjualan` int NOT NULL,
  `total_penjualan` int NOT NULL,
  `keterangan` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_penjualan`
--

INSERT INTO `tbl_penjualan` (`penjualan_id`, `invoice_penjualan`, `tanggal_penjualan`, `barang_id`, `pelanggan_id`, `jumlah_penjualan`, `harga_penjualan`, `total_penjualan`, `keterangan`) VALUES
(2, 'PNJ111', '2025-04-22', 1, 1, 3, 1800000, 5400000, 'Penjualan ke pihak sultan store'),
(4, 'PNJ112', '2025-04-13', 3, 4, 6, 2300000, 13800000, 'Penjualan hp Oppo\r\n'),
(5, 'PNJ113', '2025-06-18', 6, 5, 3, 5600000, 16800000, 'Penjualan HP Redmi');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_supplier`
--

CREATE TABLE `tbl_supplier` (
  `supplier_id` int NOT NULL,
  `nama_supplier` varchar(50) NOT NULL,
  `alamat` text NOT NULL,
  `telepon` char(50) NOT NULL,
  `email` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_supplier`
--

INSERT INTO `tbl_supplier` (`supplier_id`, `nama_supplier`, `alamat`, `telepon`, `email`) VALUES
(16, 'PT Oppo', 'Selesai', '09098769870', 'oppo@gmail.com'),
(17, 'PT Infinix', 'Binjai', '098765432765', 'cemara@gmail.com'),
(18, 'PT Vivo', 'Diski', '028376742300', 'vivo@gmil.com'),
(19, 'PT Xiaomi', 'Surabaya', '09084976543', 'xiaomi@gmail.com'),
(21, 'PT Redmi', 'Bandung', '087635433', 'redmi@gmail.com');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_akun`
--
ALTER TABLE `tbl_akun`
  ADD PRIMARY KEY (`akun_id`);

--
-- Indexes for table `tbl_barang`
--
ALTER TABLE `tbl_barang`
  ADD PRIMARY KEY (`barang_id`);

--
-- Indexes for table `tbl_jurnal`
--
ALTER TABLE `tbl_jurnal`
  ADD PRIMARY KEY (`jurnal_id`),
  ADD KEY `pembayaran_id` (`pembayaran_id`,`pembelian_id`,`penjualan_id`,`akun_id`);

--
-- Indexes for table `tbl_pelanggan`
--
ALTER TABLE `tbl_pelanggan`
  ADD PRIMARY KEY (`pelanggan_id`);

--
-- Indexes for table `tbl_pembayaran`
--
ALTER TABLE `tbl_pembayaran`
  ADD PRIMARY KEY (`pembayaran_id`);

--
-- Indexes for table `tbl_pembelian`
--
ALTER TABLE `tbl_pembelian`
  ADD PRIMARY KEY (`pembelian_id`),
  ADD KEY `supplier_id` (`supplier_id`);

--
-- Indexes for table `tbl_pengguna`
--
ALTER TABLE `tbl_pengguna`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `tbl_penjualan`
--
ALTER TABLE `tbl_penjualan`
  ADD PRIMARY KEY (`penjualan_id`),
  ADD KEY `barang_id` (`barang_id`),
  ADD KEY `pelanggan_id` (`pelanggan_id`);

--
-- Indexes for table `tbl_supplier`
--
ALTER TABLE `tbl_supplier`
  ADD PRIMARY KEY (`supplier_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_akun`
--
ALTER TABLE `tbl_akun`
  MODIFY `akun_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `tbl_barang`
--
ALTER TABLE `tbl_barang`
  MODIFY `barang_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `tbl_jurnal`
--
ALTER TABLE `tbl_jurnal`
  MODIFY `jurnal_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tbl_pelanggan`
--
ALTER TABLE `tbl_pelanggan`
  MODIFY `pelanggan_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tbl_pembayaran`
--
ALTER TABLE `tbl_pembayaran`
  MODIFY `pembayaran_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tbl_pembelian`
--
ALTER TABLE `tbl_pembelian`
  MODIFY `pembelian_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_pengguna`
--
ALTER TABLE `tbl_pengguna`
  MODIFY `user_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `tbl_penjualan`
--
ALTER TABLE `tbl_penjualan`
  MODIFY `penjualan_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tbl_supplier`
--
ALTER TABLE `tbl_supplier`
  MODIFY `supplier_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
