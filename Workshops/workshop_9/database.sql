-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: mysql_db
-- Generation Time: Nov 25, 2026 at 10:57 AM
-- Server version: 26.10.0
-- PHP Version: 8.3.37

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `webshop`
--

-- --------------------------------------------------------

--
-- Table structure for table `producten`
--

CREATE TABLE `producten` (
  `id` int NOT NULL,
  `naam` varchar(100) NOT NULL,
  `prijs` decimal(6,2) NOT NULL,
  `omschrijving` text,
  `afbeelding` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `producten`
--

INSERT INTO `producten` (`id`, `naam`, `prijs`, `omschrijving`, `afbeelding`) VALUES
(1, 'Nike Air Max 90', 149,99, 'De Nike Air Max 90 is een klassieker uit 1990, met zichtbare Air-demping in de hak. Comfortabel voor de hele dag.', 'airmax90.png'),
(2, 'Adidas Samba', 120,00, 'De Adidas Samba is ooit gemaakt als zaalvoetbalschoen en is nu een van de populairste sneakers.', 'samba.jpg'),
(3, 'New Balance 550', 129,99, 'De New Balance 550 is een basketbalschoen uit de jaren 80, met een stevige leren bovenkant.', 'newbalance550.png'),
(4, 'Nike Dunk Low', 119,99, 'De Nike Dunk Low komt in heel veel kleurcombinaties en past bij bijna alles.', 'dunklow.jpg'),
(5, 'Puma Suede', 79,95, 'De Puma Suede heeft een bovenkant van suède en bestaat al sinds 1968.', 'suede.jpg'),
(6, 'Vans Old Skool', 74,99, 'De Vans Old Skool is een skateschoen met de bekende streep aan de zijkant.', 'oldskool.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `producten`
--
ALTER TABLE `producten`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `producten`
--
ALTER TABLE `producten`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
