-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 27, 2026 at 09:18 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_simpro`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_barang`
--

CREATE TABLE `tbl_barang` (
  `id_barang` int(11) NOT NULL,
  `id_kategori` int(11) NOT NULL,
  `nama_barang` varchar(100) NOT NULL,
  `satuan` varchar(20) NOT NULL,
  `stok` decimal(10,2) NOT NULL DEFAULT 0.00,
  `stok_min` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_barang`
--

INSERT INTO `tbl_barang` (`id_barang`, `id_kategori`, `nama_barang`, `satuan`, `stok`, `stok_min`) VALUES
(3, 2, 'Tepung Tapioka', 'Gram', 5500.00, 10),
(4, 1, 'Cimol Kering', 'Ball', 0.00, 0);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_bom`
--

CREATE TABLE `tbl_bom` (
  `id_bom` int(11) NOT NULL,
  `id_barang_jadi` int(11) NOT NULL,
  `id_bahan_baku` int(11) NOT NULL,
  `qty_dibutuhkan` decimal(10,3) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_bom`
--

INSERT INTO `tbl_bom` (`id_bom`, `id_barang_jadi`, `id_bahan_baku`, `qty_dibutuhkan`) VALUES
(1, 4, 3, 5500.000);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_inventory`
--

CREATE TABLE `tbl_inventory` (
  `id_inventory` int(11) NOT NULL,
  `id_penerimaan` int(11) NOT NULL,
  `id_barang` int(11) NOT NULL,
  `qty_masuk` decimal(10,2) NOT NULL,
  `stok_sisa` decimal(10,2) NOT NULL,
  `expired_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_inventory`
--

INSERT INTO `tbl_inventory` (`id_inventory`, `id_penerimaan`, `id_barang`, `qty_masuk`, `stok_sisa`, `expired_date`) VALUES
(1, 1, 3, 10000.00, 0.00, '2026-04-30'),
(2, 2, 3, 6500.00, 5500.00, '2026-04-30');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_kartu_stok`
--

CREATE TABLE `tbl_kartu_stok` (
  `id_mutasi` int(11) NOT NULL,
  `id_barang` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `jenis_mutasi` enum('IN','OUT') NOT NULL,
  `qty` decimal(10,2) NOT NULL,
  `keterangan` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_kartu_stok`
--

INSERT INTO `tbl_kartu_stok` (`id_mutasi`, `id_barang`, `tanggal`, `jenis_mutasi`, `qty`, `keterangan`, `created_at`) VALUES
(1, 3, '2026-04-26', 'IN', 10000.00, 'Penerimaan Barang SJ: 006', '2026-04-26 06:25:48'),
(2, 3, '2026-04-26', 'OUT', 5500.00, 'Produksi SPK-1', '2026-04-26 06:26:20'),
(3, 4, '2026-04-26', 'IN', 1.00, 'Hasil Produksi SPK-1', '2026-04-26 06:26:20'),
(4, 4, '2026-04-26', 'OUT', 1.00, 'Penjualan - Nota: INV-20260426132835', '2026-04-26 06:28:35'),
(5, 4, '2026-04-26', 'OUT', 1.00, 'Penjualan - Nota: INV-20260426143218', '2026-04-26 07:32:18'),
(6, 3, '2026-04-26', 'IN', 6500.00, 'Penerimaan Barang SJ: 009', '2026-04-26 07:40:15'),
(7, 3, '2026-04-26', 'OUT', 4500.00, 'Produksi SPK-2', '2026-04-26 07:40:38'),
(8, 3, '2026-04-26', 'OUT', 1000.00, 'Produksi SPK-2', '2026-04-26 07:40:38'),
(9, 4, '2026-04-26', 'IN', 1.00, 'Hasil Produksi SPK-2', '2026-04-26 07:40:38');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_kategori`
--

CREATE TABLE `tbl_kategori` (
  `id_kategori` int(11) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_kategori`
--

INSERT INTO `tbl_kategori` (`id_kategori`, `nama_kategori`) VALUES
(1, 'Barang Jadi'),
(2, 'Bahan Baku'),
(3, 'Kemasan'),
(4, 'Bumbu');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_pelanggan`
--

CREATE TABLE `tbl_pelanggan` (
  `id_pelanggan` int(11) NOT NULL,
  `nama_pelanggan` varchar(100) NOT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `level_member` enum('Retail','Reseller','Agen','Distributor') NOT NULL DEFAULT 'Retail'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_pelanggan`
--

INSERT INTO `tbl_pelanggan` (`id_pelanggan`, `nama_pelanggan`, `no_hp`, `alamat`, `level_member`) VALUES
(1, 'Fahmi', '081294560135', '', 'Distributor'),
(2, 'Asep', '0845614', '', 'Agen');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_penerimaan`
--

CREATE TABLE `tbl_penerimaan` (
  `id_penerimaan` int(11) NOT NULL,
  `id_po` int(11) NOT NULL,
  `tanggal_terima` date NOT NULL,
  `no_surat_jalan` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_penerimaan`
--

INSERT INTO `tbl_penerimaan` (`id_penerimaan`, `id_po`, `tanggal_terima`, `no_surat_jalan`) VALUES
(1, 1, '2026-04-26', '006'),
(2, 2, '2026-04-26', '009');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_penjualan`
--

CREATE TABLE `tbl_penjualan` (
  `id_penjualan` int(11) NOT NULL,
  `no_nota` varchar(20) NOT NULL,
  `id_pelanggan` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `total_belanja` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `jumlah_dibayar` int(11) NOT NULL DEFAULT 0,
  `status_pembayaran` varchar(20) NOT NULL DEFAULT 'Belum Bayar'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_penjualan`
--

INSERT INTO `tbl_penjualan` (`id_penjualan`, `no_nota`, `id_pelanggan`, `tanggal`, `total_belanja`, `created_at`, `jumlah_dibayar`, `status_pembayaran`) VALUES
(1, 'INV-20260426132835', 1, '2026-04-26', 40000.00, '2026-04-26 06:28:35', 0, 'Belum Bayar'),
(2, 'INV-20260426143218', 1, '2026-04-26', 40000.00, '2026-04-26 07:32:18', 0, 'Belum Bayar');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_penjualan_detail`
--

CREATE TABLE `tbl_penjualan_detail` (
  `id_detail` int(11) NOT NULL,
  `id_penjualan` int(11) NOT NULL,
  `id_barang` int(11) NOT NULL,
  `harga_satuan` decimal(10,2) NOT NULL,
  `qty` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_penjualan_detail`
--

INSERT INTO `tbl_penjualan_detail` (`id_detail`, `id_penjualan`, `id_barang`, `harga_satuan`, `qty`, `subtotal`) VALUES
(1, 1, 4, 40000.00, 1.00, 40000.00),
(2, 2, 4, 40000.00, 1.00, 40000.00);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_po`
--

CREATE TABLE `tbl_po` (
  `id_po` int(11) NOT NULL,
  `no_po` varchar(50) NOT NULL,
  `tanggal_po` date NOT NULL,
  `id_supplier` int(11) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `status_po` enum('Pending','Selesai','Batal') DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_po`
--

INSERT INTO `tbl_po` (`id_po`, `no_po`, `tanggal_po`, `id_supplier`, `keterangan`, `status_po`) VALUES
(1, 'PO-20260426-001', '2026-04-26', 1, '', 'Selesai'),
(2, 'PO-20260426-002', '2026-04-26', 1, '', 'Selesai');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_po_detail`
--

CREATE TABLE `tbl_po_detail` (
  `id_detail_po` int(11) NOT NULL,
  `id_po` int(11) NOT NULL,
  `id_bahan_baku` int(11) NOT NULL,
  `qty_pesan` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_po_detail`
--

INSERT INTO `tbl_po_detail` (`id_detail_po`, `id_po`, `id_bahan_baku`, `qty_pesan`) VALUES
(1, 1, 3, 10000.00),
(2, 2, 3, 6500.00);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_produksi`
--

CREATE TABLE `tbl_produksi` (
  `id_produksi` int(11) NOT NULL,
  `id_barang` int(11) NOT NULL,
  `tgl_produksi` date NOT NULL,
  `qty_rencana` decimal(10,2) NOT NULL,
  `status` enum('Pending','Diproses','Selesai') DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_produksi`
--

INSERT INTO `tbl_produksi` (`id_produksi`, `id_barang`, `tgl_produksi`, `qty_rencana`, `status`, `created_at`) VALUES
(1, 4, '2026-04-26', 1.00, 'Selesai', '2026-04-26 06:26:16'),
(2, 4, '2026-04-26', 1.00, 'Selesai', '2026-04-26 07:40:36');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_produk_harga`
--

CREATE TABLE `tbl_produk_harga` (
  `id_harga` int(11) NOT NULL,
  `id_barang` int(11) NOT NULL,
  `harga_retail` decimal(12,2) DEFAULT 0.00,
  `harga_reseller` decimal(12,2) DEFAULT 0.00,
  `harga_agen` decimal(12,2) DEFAULT 0.00,
  `harga_distributor` decimal(12,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_produk_harga`
--

INSERT INTO `tbl_produk_harga` (`id_harga`, `id_barang`, `harga_retail`, `harga_reseller`, `harga_agen`, `harga_distributor`) VALUES
(1, 2, 5000.00, 4000.00, 3000.00, 2000.00),
(2, 8, 200000.00, 199000.00, 180000.00, 170000.00),
(3, 9, 1000.00, 900.00, 800.00, 700.00),
(4, 11, 1000.00, 900.00, 800.00, 700.00),
(5, 4, 50000.00, 49000.00, 45000.00, 40000.00);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_supplier`
--

CREATE TABLE `tbl_supplier` (
  `id_supplier` int(11) NOT NULL,
  `nama_supplier` varchar(100) NOT NULL,
  `no_telepon` varchar(20) DEFAULT NULL,
  `kontak` varchar(50) DEFAULT NULL,
  `alamat` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_supplier`
--

INSERT INTO `tbl_supplier` (`id_supplier`, `nama_supplier`, `no_telepon`, `kontak`, `alamat`) VALUES
(1, 'PT. Tepung Jaya', '081294560135', NULL, 'Kawali');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_users`
--

CREATE TABLE `tbl_users` (
  `id_user` int(11) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('Super Admin','Admin Gudang','Admin Produksi','Admin Sales') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_users`
--

INSERT INTO `tbl_users` (`id_user`, `nama_lengkap`, `username`, `password`, `role`) VALUES
(1, 'Administrator Fahmi', 'admin', '0192023a7bbd73250516f069df18b500', 'Super Admin');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_barang`
--
ALTER TABLE `tbl_barang`
  ADD PRIMARY KEY (`id_barang`),
  ADD KEY `id_kategori` (`id_kategori`);

--
-- Indexes for table `tbl_bom`
--
ALTER TABLE `tbl_bom`
  ADD PRIMARY KEY (`id_bom`),
  ADD KEY `id_barang_jadi` (`id_barang_jadi`),
  ADD KEY `id_bahan_baku` (`id_bahan_baku`);

--
-- Indexes for table `tbl_inventory`
--
ALTER TABLE `tbl_inventory`
  ADD PRIMARY KEY (`id_inventory`),
  ADD KEY `id_penerimaan` (`id_penerimaan`),
  ADD KEY `id_barang` (`id_barang`);

--
-- Indexes for table `tbl_kartu_stok`
--
ALTER TABLE `tbl_kartu_stok`
  ADD PRIMARY KEY (`id_mutasi`),
  ADD KEY `id_barang` (`id_barang`);

--
-- Indexes for table `tbl_kategori`
--
ALTER TABLE `tbl_kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indexes for table `tbl_pelanggan`
--
ALTER TABLE `tbl_pelanggan`
  ADD PRIMARY KEY (`id_pelanggan`);

--
-- Indexes for table `tbl_penerimaan`
--
ALTER TABLE `tbl_penerimaan`
  ADD PRIMARY KEY (`id_penerimaan`),
  ADD KEY `id_po` (`id_po`);

--
-- Indexes for table `tbl_penjualan`
--
ALTER TABLE `tbl_penjualan`
  ADD PRIMARY KEY (`id_penjualan`);

--
-- Indexes for table `tbl_penjualan_detail`
--
ALTER TABLE `tbl_penjualan_detail`
  ADD PRIMARY KEY (`id_detail`);

--
-- Indexes for table `tbl_po`
--
ALTER TABLE `tbl_po`
  ADD PRIMARY KEY (`id_po`),
  ADD KEY `id_supplier` (`id_supplier`);

--
-- Indexes for table `tbl_po_detail`
--
ALTER TABLE `tbl_po_detail`
  ADD PRIMARY KEY (`id_detail_po`),
  ADD KEY `id_po` (`id_po`),
  ADD KEY `id_bahan_baku` (`id_bahan_baku`);

--
-- Indexes for table `tbl_produksi`
--
ALTER TABLE `tbl_produksi`
  ADD PRIMARY KEY (`id_produksi`);

--
-- Indexes for table `tbl_produk_harga`
--
ALTER TABLE `tbl_produk_harga`
  ADD PRIMARY KEY (`id_harga`),
  ADD KEY `id_barang` (`id_barang`);

--
-- Indexes for table `tbl_supplier`
--
ALTER TABLE `tbl_supplier`
  ADD PRIMARY KEY (`id_supplier`);

--
-- Indexes for table `tbl_users`
--
ALTER TABLE `tbl_users`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_barang`
--
ALTER TABLE `tbl_barang`
  MODIFY `id_barang` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_bom`
--
ALTER TABLE `tbl_bom`
  MODIFY `id_bom` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_inventory`
--
ALTER TABLE `tbl_inventory`
  MODIFY `id_inventory` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_kartu_stok`
--
ALTER TABLE `tbl_kartu_stok`
  MODIFY `id_mutasi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `tbl_kategori`
--
ALTER TABLE `tbl_kategori`
  MODIFY `id_kategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_pelanggan`
--
ALTER TABLE `tbl_pelanggan`
  MODIFY `id_pelanggan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_penerimaan`
--
ALTER TABLE `tbl_penerimaan`
  MODIFY `id_penerimaan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_penjualan`
--
ALTER TABLE `tbl_penjualan`
  MODIFY `id_penjualan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_penjualan_detail`
--
ALTER TABLE `tbl_penjualan_detail`
  MODIFY `id_detail` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_po`
--
ALTER TABLE `tbl_po`
  MODIFY `id_po` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_po_detail`
--
ALTER TABLE `tbl_po_detail`
  MODIFY `id_detail_po` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_produksi`
--
ALTER TABLE `tbl_produksi`
  MODIFY `id_produksi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_produk_harga`
--
ALTER TABLE `tbl_produk_harga`
  MODIFY `id_harga` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tbl_supplier`
--
ALTER TABLE `tbl_supplier`
  MODIFY `id_supplier` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_users`
--
ALTER TABLE `tbl_users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tbl_barang`
--
ALTER TABLE `tbl_barang`
  ADD CONSTRAINT `tbl_barang_ibfk_1` FOREIGN KEY (`id_kategori`) REFERENCES `tbl_kategori` (`id_kategori`) ON DELETE CASCADE;

--
-- Constraints for table `tbl_bom`
--
ALTER TABLE `tbl_bom`
  ADD CONSTRAINT `tbl_bom_ibfk_1` FOREIGN KEY (`id_barang_jadi`) REFERENCES `tbl_barang` (`id_barang`) ON DELETE CASCADE,
  ADD CONSTRAINT `tbl_bom_ibfk_2` FOREIGN KEY (`id_bahan_baku`) REFERENCES `tbl_barang` (`id_barang`) ON DELETE CASCADE;

--
-- Constraints for table `tbl_inventory`
--
ALTER TABLE `tbl_inventory`
  ADD CONSTRAINT `tbl_inventory_ibfk_1` FOREIGN KEY (`id_penerimaan`) REFERENCES `tbl_penerimaan` (`id_penerimaan`) ON DELETE CASCADE,
  ADD CONSTRAINT `tbl_inventory_ibfk_2` FOREIGN KEY (`id_barang`) REFERENCES `tbl_barang` (`id_barang`) ON DELETE CASCADE;

--
-- Constraints for table `tbl_kartu_stok`
--
ALTER TABLE `tbl_kartu_stok`
  ADD CONSTRAINT `tbl_kartu_stok_ibfk_1` FOREIGN KEY (`id_barang`) REFERENCES `tbl_barang` (`id_barang`) ON DELETE CASCADE;

--
-- Constraints for table `tbl_penerimaan`
--
ALTER TABLE `tbl_penerimaan`
  ADD CONSTRAINT `tbl_penerimaan_ibfk_1` FOREIGN KEY (`id_po`) REFERENCES `tbl_po` (`id_po`) ON DELETE CASCADE;

--
-- Constraints for table `tbl_po`
--
ALTER TABLE `tbl_po`
  ADD CONSTRAINT `tbl_po_ibfk_1` FOREIGN KEY (`id_supplier`) REFERENCES `tbl_supplier` (`id_supplier`);

--
-- Constraints for table `tbl_po_detail`
--
ALTER TABLE `tbl_po_detail`
  ADD CONSTRAINT `tbl_po_detail_ibfk_1` FOREIGN KEY (`id_po`) REFERENCES `tbl_po` (`id_po`) ON DELETE CASCADE,
  ADD CONSTRAINT `tbl_po_detail_ibfk_2` FOREIGN KEY (`id_bahan_baku`) REFERENCES `tbl_barang` (`id_barang`);

--
-- Constraints for table `tbl_produk_harga`
--
ALTER TABLE `tbl_produk_harga`
  ADD CONSTRAINT `tbl_produk_harga_ibfk_1` FOREIGN KEY (`id_barang`) REFERENCES `tbl_barang` (`id_barang`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
