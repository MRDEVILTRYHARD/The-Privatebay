-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Erstellungszeit: 26. Nov 2025 um 13:39
-- Server-Version: 10.4.32-MariaDB
-- PHP-Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

--
-- Datenbank: `the_privatebay`
--
CREATE DATABASE IF NOT EXISTS `the_privatebay` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `the_privatebay`;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(20) DEFAULT NULL,
  `description` varchar(500) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `type` varchar(50) DEFAULT NULL,
  `content` decimal(3,3) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Daten für Tabelle `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `price`, `type`, `content`) VALUES
(1, 'testprodukt', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.\r\n', 2.99, 'test', 0.999),
(2, 'testprodukt1', 'test', 120.50, 'testbr', 0.999),
(3, 'bob', 'bobby', 6.65, 'bob', 0.999),
(4, 'testprodukt1', 'test', 120.50, 'testbr', 0.999),
(5, 'bob', 'bobby', 6.65, 'bob', 0.999),
(6, 'Apple Juice', 'Freshly squeezed apple juice.', 2.50, 'drink', 0.245),
(7, 'Cheese Sandwich', 'Grilled sandwich with melted cheese.', 4.20, 'meal', 0.380),
(8, 'Chocolate Bar', 'Rich milk chocolate bar.', 1.30, 'snack', 0.755),
(9, 'Caesar Salad', 'Crisp romaine lettuce with Caesar dressing.', 5.80, 'meal', 0.615),
(10, 'Orange Soda', 'Carbonated orange-flavored soda.', 1.70, 'drink', 0.490),
(11, 'Trail Mix', 'Healthy mix of nuts and dried fruits.', 3.60, 'snack', 0.365),
(12, 'Chicken Wrap', 'Grilled chicken wrapped in flatbread.', 6.40, 'meal', 0.880),
(13, 'Mineral Water', 'Still natural mineral water.', 1.00, 'drink', 0.001),
(14, 'Protein Bar', 'High-protein bar for workout recovery.', 2.90, 'snack', 0.745),
(15, 'Vegan Burger', 'Plant-based burger with lettuce and tomato.', 7.20, 'meal', 0.525);

--
-- Indizes der exportierten Tabellen
--

--
-- Indizes für die Tabelle `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT für exportierte Tabellen
--

--
-- AUTO_INCREMENT für Tabelle `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;
COMMIT;
