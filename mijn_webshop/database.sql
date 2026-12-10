-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: mysql_db
-- Generation Time: Dec 10, 2026 at 08:29 AM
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
-- Database: `mijn_webshop`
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
  `afbeelding` varchar(100) DEFAULT NULL,
  `voorraad` int NOT NULL DEFAULT '10'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `producten`
--

INSERT INTO `producten` (`id`, `naam`, `prijs`, `omschrijving`, `afbeelding`, `voorraad`) VALUES
(1, 'Nintendo Switch 2', 499.99, 'De Nintendo Switch 2 in zwart is de hybride console van Nintendo die een ultieme gamebeleving biedt. Je speelt op het grote Full HD-touchscreen of op je tv via de dock.', 'ns2.avif', 10),
(2, 'Grand Theft Auto VI | PS5 (Code in a box)', 79.99, 'Keer terug naar Vice City als Lucia en Jason in Grand Theft Auto VI voor de PlayStation 5. Ontdek het dag- en nachtleven van Vice City en de staat Leonida, die allebei gebaseerd zijn op Florida. Pak een jetski bij het strand, spot alligators in de moerassen of rij in een monstertruck door de straten van Vice City. GTA VI is groter dan ooit, waarbij bekende thema\'s terugkomen in de game. Zo speelt social media een grote rol met een eigen X en TikTok versie. Je speelt GTA 6 met maximaal 1 speler.', 'gta6_ps5.webp', 10),
(3, 'The Legend Of Zelda: Ocarina Of Time', 69.99, 'The Legend of Zelda: Ocarina of Time is een actie-avonturenspel dat is ontwikkeld en uitgegeven door Nintendo voor de Switch 2. Het computerspel verscheen op 5 november 2026 en is een remake van het gelijknamige spel uit 1998.', 'tlozoot_ns2.webp', 10),
(4, 'Grand Theft Auto VI | Xbox (Code in a box)', 79.99, 'Keer terug naar Vice City als Lucia en Jason in Grand Theft Auto VI voor de PlayStation 5. Ontdek het dag- en nachtleven van Vice City en de staat Leonida, die allebei gebaseerd zijn op Florida. Pak een jetski bij het strand, spot alligators in de moerassen of rij in een monstertruck door de straten van Vice City. GTA VI is groter dan ooit, waarbij bekende thema\'s terugkomen in de game. Zo speelt social media een grote rol met een eigen X en TikTok versie. Je speelt GTA 6 met maximaal 1 speler.', 'gta6_sx.webp', 10),
(5, 'Call of Duty: Modern Warfare 4 | PS5', 79.99, 'Call of Duty: Modern Warfare 4 is een first-person shooter die is ontwikkeld door Infinity Ward en uitgegeven door Activision. Het spel is uitgebracht op 23 oktober 2026 voor de PlayStation 5, Xbox Series, Windows en de Switch 2.', 'codmw4_ps5.webp', 10),
(6, 'Sony PlayStation 5 DualSense controller', 69.99, 'Breng de game tot leven in je handen met de Sony Playstation 5 DualSense Draadloze Controller. De DualSense controller heeft haptische feedback, waardoor je bijvoorbeeld voelt wanneer je door de grindbak rijdt in een race game. Ook heeft de controller dynamische triggereffecten, triggers met weerstand die zich aanpassen aan de game die je speelt', 'ps5contwit.avif', 10),
(7, 'Sony PlayStation 5 Slim Disc editie', 765.99, 'Speel games in hoge kwaliteit met de PlayStation 5 Slim Disc Edition. Deze console is een PS5 Slim. De krachtige grafische processor en snellere SSD geven betere beelden. Ook laden games tot 20 keer sneller. De Disc edition speelt fysieke en digitale games af. Zo speel je ook oude PS4 games en kijk je blu-ray films. Met 1 terabyte opslag bewaar je ongeveer 6 tot 7 grote games. Daardoor maak je sneller ruimte voor nieuwe spellen.', 'ps5disc.webp', 0),
(8, 'Mario Kart 8 Deluxe', 59.99, 'Kies je favoriete Mario personage en race tegen vrienden of familie in Mario Kart 8 Deluxe voor de Nintendo Switch. Met verschillende circuits en game modi is er genoeg speelplezier voor jong en oud.', 'mk8d_ns.webp', 10);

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
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
