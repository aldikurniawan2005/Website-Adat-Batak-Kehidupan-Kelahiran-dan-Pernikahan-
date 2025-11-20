-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: May 31, 2024 at 10:15 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pa1`
--

-- --------------------------------------------------------

--
-- Table structure for table `jambar`
--

CREATE TABLE `jambar` (
  `id` int(50) NOT NULL,
  `jambar` varchar(200) NOT NULL,
  `penerima` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jambar`
--

INSERT INTO `jambar` (`id`, `jambar`, `penerima`) VALUES
(21, 'Diponggol sian Upa Suhut', 'Tulang ni Hela ( Sijalo Tintin marangkup )'),
(22, 'Batisan/Pohu', 'Bere-ibebere,punguan,pariban,ale-ale,pangula ni hura dll'),
(23, 'Ihur Ihur', 'suhut'),
(24, '1 soit ½ aliang-aliang ditambah Batisan/Pohu', 'Paranak'),
(25, 'Soit', 'Hahadoli,Anggidoli, Dongan Sahuta'),
(26, 'Somba-somba', 'Bona Tulang, Bona ni Ari,tulang rorobot,Hulahula Namarhaha maranggi sahat hulahula ni anak,manjae:sude somba somba'),
(27, 'Parsanggulan Parhambirang', 'Tulang'),
(28, 'Osang', 'Hula-Hula');

-- --------------------------------------------------------

--
-- Table structure for table `martuppol`
--

CREATE TABLE `martuppol` (
  `jambar_tu_paranak` varchar(200) NOT NULL,
  `jambar_tu_parboru` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `martuppol`
--

INSERT INTO `martuppol` (`jambar_tu_paranak`, `jambar_tu_parboru`) VALUES
('Sambola na marngingi hambirang', 'Sambola na marngingi siamun'),
('Satonga osang  Dua soit', 'Satonga osang'),
('Satonga rusuk (Panamboli)', 'Ihur - ihur'),
('tgyhyj', 'rfghn');

-- --------------------------------------------------------

--
-- Table structure for table `sinamo`
--

CREATE TABLE `sinamo` (
  `status` varchar(200) NOT NULL,
  `nama` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sinamo`
--

INSERT INTO `sinamo` (`status`, `nama`) VALUES
('Hulahula ', 'Jogi Panjaitan'),
('Dongan sahuta ', 'Enjel Pangaribuan'),
('Boru/bere ', 'Roni Siregar'),
('Dongan tubu ', 'Dea Pangaribuan');

-- --------------------------------------------------------

--
-- Table structure for table `sinamot`
--

CREATE TABLE `sinamot` (
  `status` varchar(200) NOT NULL,
  `nama` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sinamot`
--

INSERT INTO `sinamot` (`status`, `nama`) VALUES
('Pariban', 'Dwi Nainggolan'),
('Tulang', 'Panji Aritonang'),
('Sijalo bara/pamarai', 'Samuel Pangaribun');

-- --------------------------------------------------------

--
-- Table structure for table `suhut`
--

CREATE TABLE `suhut` (
  `id` int(11) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL,
  `istri` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `suhut`
--

INSERT INTO `suhut` (`id`, `nama`, `status`, `istri`) VALUES
(12, 'Ama Risky Napitupulu', 'suhut', 'Melati siagian');

-- --------------------------------------------------------

--
-- Table structure for table `ulos`
--

CREATE TABLE `ulos` (
  `id` int(50) NOT NULL,
  `nama` varchar(200) NOT NULL,
  `pemberi` varchar(200) NOT NULL,
  `penerima` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ulos`
--

INSERT INTO `ulos` (`id`, `nama`, `pemberi`, `penerima`) VALUES
(11, 'Ulos Holong', 'Undangan parjambar dari parboru', 'Abang / adik Orangtua Pengantin'),
(12, 'Ulos Namartohonan', 'keluarga wanita', 'Abang / adik Orangtua Pengantin'),
(13, 'Ulos Sihunti Ampang', 'keluarga wanita', 'Abang / adik Orangtua Pengantin'),
(14, 'Ulos Todoan', 'orang tua pengantin wanita', 'Saudara (Ito) atau Namboru Pengantin'),
(15, 'Ulos Paramaan', 'orang tua pengantin wanita', 'Abang / adik Ompung Suhut Pengantin '),
(16, 'Ulos Hela & Mandar hela', 'orang tua pengantin wanita', 'Abang / adik Orangtua Pengantin'),
(17, 'Ulos Pansamot', 'orang tua penggantin wanita', 'Orang tua pengantin');

-- --------------------------------------------------------

--
-- Table structure for table `undangan`
--

CREATE TABLE `undangan` (
  `id` int(50) NOT NULL,
  `status` varchar(200) NOT NULL,
  `parboru` varchar(200) NOT NULL,
  `paranak` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `undangan`
--

INSERT INTO `undangan` (`id`, `status`, `parboru`, `paranak`) VALUES
(49, 'Dongan sahuta', 'Enjel Pangaribuan', 'Chesia Silaen'),
(50, 'Dongan tubu', 'Dea Pangaribuan', 'Sofiah Sianipar'),
(51, 'Ale Ale', 'Naomi Butar Butar', 'Gaby Manik'),
(52, 'Tulang rorobot', 'Longgur Sibarani', 'Aldoy Tampubolon'),
(53, 'Pariban', 'Jasa Napitupulu, Melati Siagian', 'Calista Panjaitan, Dwi Nainggolan'),
(54, 'Bona Tulang', 'Lukas Siahan', 'Darwin Pangaribuan'),
(55, 'Tulang', 'Hari Sibarani', 'Tohap Pangaribuan'),
(56, 'Suhut', 'Ryan Pangaribuan, Lusi Sibarani', 'Benget Sianipar, Dewi Pangaribuan');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `jambar`
--
ALTER TABLE `jambar`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `suhut`
--
ALTER TABLE `suhut`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ulos`
--
ALTER TABLE `ulos`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `undangan`
--
ALTER TABLE `undangan`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `jambar`
--
ALTER TABLE `jambar`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `suhut`
--
ALTER TABLE `suhut`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `ulos`
--
ALTER TABLE `ulos`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `undangan`
--
ALTER TABLE `undangan`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
