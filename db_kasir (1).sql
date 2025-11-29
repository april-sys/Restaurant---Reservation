-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 13, 2025 at 11:51 AM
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
-- Database: `db_kasir`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(2) DEFAULT NULL,
  `nama` varchar(50) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `nama`, `username`, `password`) VALUES
(1, 'administrator', 'admin', 'fd7e25e10fd981bf046cb0f1fad91edc'),
(2, 'admin2', 'shinchan', '25d55ad283aa400af464c76d713c07ad'),
(NULL, 'adm', 'adm', 'b09c600fddc573f117449b3723f23d64');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `id_pengguna` int(11) NOT NULL,
  `id_menu` int(11) NOT NULL,
  `jumlah` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`id`, `id_pengguna`, `id_menu`, `jumlah`) VALUES
(1, 0, 11, '2');

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id` int(11) NOT NULL,
  `kategori` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id`, `kategori`) VALUES
(1, 'bread & pastry'),
(2, 'cakes'),
(3, 'sandwich');

-- --------------------------------------------------------

--
-- Table structure for table `menu`
--

CREATE TABLE `menu` (
  `id` int(11) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `harga` varchar(255) NOT NULL,
  `img` varchar(255) NOT NULL,
  `id_kategori` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menu`
--

INSERT INTO `menu` (`id`, `nama`, `harga`, `img`, `id_kategori`) VALUES
(3, 'Croissant ', '20000', 'menu_1756957533_6247.jpg', 1),
(4, 'Croissant Almond', '22000', 'menu_1756958344_8029.jpg', 1),
(5, 'Croissant Cheese', '25000', 'menu_1756958390_5774.jpg', 1),
(6, 'Croissant Chocolate', '25000', 'menu_1756958426_6757.jpg', 1),
(7, 'Croissant Matcha', '24000', 'menu_1756958475_9635.jpg', 1),
(10, ' Choux pastry ', '10000', 'menu_1757168759_8131.jpg', 1),
(11, ' Choux pastry Strawberry', '11000', 'menu_1757168790_1190.jpg', 1),
(12, 'Brownies', '15000', 'menu_1757249666_5913.jpg', 2),
(13, 'Tiramisu', '18000', 'menu_1757405849_8043.jpg', 2),
(14, 'Tiger Croissant', '21000', 'menu_1757656275_3381.jpg', 1),
(15, 'Apple Pie', '15000', 'menu_1757656305_9171.jpg', 1),
(16, 'Frankfurt Sausage Pastry', '13000', 'menu_1757656337_1764.jpg', 1),
(17, 'Cheese Sausage Pastry', '10000', 'menu_1757656363_8585.jpg', 1),
(18, 'Souffle Cheese  Cake', '15000', 'menu_1757656394_7898.jpg', 2),
(19, 'signature fresh cream cake', '15000', 'menu_1757656422_4031.jpg', 2),
(20, 'Signature Assorted Cake', '120000', 'menu_1757656479_9902.jpg', 2),
(21, 'Signature Black Forest Cake', '18000', 'menu_1757656555_9188.jpg', 2),
(22, 'Panini Cheese with beef Sandwich', '16000', 'menu_1757755111_1108.png', 3),
(23, 'Panini with Chicken', '18000', 'menu_1757755285_3327.jpg', 3),
(24, 'Panini Cheese with Chicken Sandwich', '23000', 'menu_1757755342_1409.jpeg', 3);

-- --------------------------------------------------------

--
-- Table structure for table `pengguna`
--

CREATE TABLE `pengguna` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `no_meja` int(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengguna`
--

INSERT INTO `pengguna` (`id`, `nama`, `no_meja`) VALUES
(53, 'bu nisa', 1);

-- --------------------------------------------------------

--
-- Table structure for table `pesanan`
--

CREATE TABLE `pesanan` (
  `id` int(11) NOT NULL,
  `id_pengguna` int(11) NOT NULL,
  `pesanan` longtext DEFAULT NULL,
  `jumlah_harga` varchar(100) NOT NULL,
  `tgl_pemesanan` datetime NOT NULL,
  `tgl_pembayaran` datetime DEFAULT NULL,
  `status` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pesanan`
--

INSERT INTO `pesanan` (`id`, `id_pengguna`, `pesanan`, `jumlah_harga`, `tgl_pemesanan`, `tgl_pembayaran`, `status`) VALUES
(61, 52, '[{\"nama\":\"Apple Pie\",\"qty\":1,\"harga\":\"15000\"},{\"nama\":\"Cheese Sausage Pastry\",\"qty\":2,\"harga\":\"10000\"},{\"nama\":\"Panini with Chicken\",\"qty\":1,\"harga\":\"18000\"},{\"nama\":\"Signature Black Forest Cake\",\"qty\":1,\"harga\":\"18000\"}]', '71000', '2025-09-13 16:27:34', NULL, 'Pending'),
(62, 52, '[{\"nama\":\" Choux pastry \",\"qty\":1,\"harga\":\"10000\"},{\"nama\":\" Choux pastry Strawberry\",\"qty\":1,\"harga\":\"11000\"},{\"nama\":\"Apple Pie\",\"qty\":1,\"harga\":\"15000\"}]', '36000', '2025-09-13 16:30:07', NULL, 'Pending'),
(63, 52, '[{\"nama\":\" Choux pastry \",\"qty\":1,\"harga\":\"10000\"},{\"nama\":\" Choux pastry Strawberry\",\"qty\":1,\"harga\":\"11000\"},{\"nama\":\"Apple Pie\",\"qty\":1,\"harga\":\"15000\"}]', '36000', '2025-09-13 16:31:14', NULL, 'Pending'),
(64, 52, '[{\"nama\":\" Choux pastry \",\"qty\":4,\"harga\":\"10000\"},{\"nama\":\" Choux pastry Strawberry\",\"qty\":2,\"harga\":\"11000\"},{\"nama\":\"Apple Pie\",\"qty\":2,\"harga\":\"15000\"},{\"nama\":\"Brownies\",\"qty\":1,\"harga\":\"15000\"}]', '107000', '2025-09-13 16:32:27', '2025-09-13 16:32:30', 'Dibayar'),
(65, 53, '[{\"nama\":\" Choux pastry \",\"qty\":1,\"harga\":\"10000\"},{\"nama\":\"Frankfurt Sausage Pastry\",\"qty\":1,\"harga\":\"13000\"},{\"nama\":\"Signature Black Forest Cake\",\"qty\":2,\"harga\":\"18000\"},{\"nama\":\"Tiramisu\",\"qty\":1,\"harga\":\"18000\"}]', '77000', '2025-09-13 16:40:42', '2025-09-13 16:40:46', 'Dibayar'),
(66, 53, '[{\"nama\":\" Choux pastry Strawberry\",\"qty\":1,\"harga\":\"11000\"},{\"nama\":\"Apple Pie\",\"qty\":1,\"harga\":\"15000\"}]', '26000', '2025-09-13 16:41:07', '2025-09-13 16:41:14', 'Dibayar'),
(67, 53, '[{\"nama\":\"Cheese Sausage Pastry\",\"qty\":1,\"harga\":\"10000\"},{\"nama\":\"Frankfurt Sausage Pastry\",\"qty\":1,\"harga\":\"13000\"}]', '23000', '2025-09-13 16:41:34', '2025-09-13 16:41:57', 'Dibayar');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `menu`
--
ALTER TABLE `menu`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pengguna`
--
ALTER TABLE `pengguna`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pesanan`
--
ALTER TABLE `pesanan`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `menu`
--
ALTER TABLE `menu`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `pengguna`
--
ALTER TABLE `pengguna`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- AUTO_INCREMENT for table `pesanan`
--
ALTER TABLE `pesanan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=68;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
