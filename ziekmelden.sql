-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 16, 2026 at 01:21 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ziekmelden`
--

-- --------------------------------------------------------

--
-- Table structure for table `ziekmeldingen`
--

CREATE TABLE `ziekmeldingen` (
  `id` int(9) NOT NULL,
  `docent` varchar(255) NOT NULL,
  `aanwezig` varchar(100) NOT NULL,
  `datumtijd` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ziekmeldingen`
--

INSERT INTO `ziekmeldingen` (`id`, `docent`, `aanwezig`, `datumtijd`) VALUES
(1, 'Boender', 'Ja', '0000-00-00'),
(2, 'Boender', 'Ja', '0000-00-00'),
(4, 'Je moeder', 'Nee', '2026-04-16');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `ziekmeldingen`
--
ALTER TABLE `ziekmeldingen`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `ziekmeldingen`
--
ALTER TABLE `ziekmeldingen`
  MODIFY `id` int(9) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
