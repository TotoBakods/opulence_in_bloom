-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 23, 2026 at 06:31 AM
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
-- Database: `flower_gallery`
--

-- --------------------------------------------------------

--
-- Table structure for table `flowers`
--

CREATE TABLE `flowers` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `scientific` varchar(255) NOT NULL,
  `image` varchar(500) NOT NULL,
  `alt` varchar(255) DEFAULT '',
  `type` varchar(255) DEFAULT '',
  `description` text DEFAULT NULL,
  `origin` varchar(255) DEFAULT '',
  `climate` varchar(255) DEFAULT '',
  `color` varchar(255) DEFAULT '',
  `fact` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `flowers`
--

INSERT INTO `flowers` (`id`, `name`, `scientific`, `image`, `alt`, `type`, `description`, `origin`, `climate`, `color`, `fact`, `created_at`, `updated_at`) VALUES
(1, 'Middlemist Red', 'Camellia japonica \'Middlemist\'\'s Red\'', 'uploads/middle.jpg', 'Middlemist Red flower', 'Rare Camellia', 'Deep rose-pink blooms; one of the rarest flowers on Earth.', 'UK & New Zealand', 'Temperate with some humidity', 'Pink-red', 'Only two known specimens exist.', '2026-03-15 13:44:20', '2026-03-20 11:55:56'),
(2, 'Ghost Orchid', 'Dendrophylax lindenii', 'uploads/ghost-orchid.jpg', 'Ghost Orchid flower', 'Rare Orchid', 'Leafless, ethereal flowers that seem to float.', 'Florida (USA), Cuba', 'Warm, humid subtropical/tropical', 'White', 'Roots photosynthesize instead of leaves.', '2026-03-15 13:44:20', '2026-03-20 11:56:08'),
(3, 'Jade Vine', 'Strongylodon macrobotrys', 'uploads/jade.jpg', 'Jade Vine flower', 'Exotic Tropical Vine', 'Stunning turquoise claw-shaped flower clusters.', 'Philippines', 'Tropical rainforest', 'Turquoise / Blue-green', 'Pollinated primarily by bats and birds.', '2026-03-15 13:44:20', '2026-03-20 11:56:18'),
(4, 'Kadupul Flower', 'Epiphyllum oxypetalum', 'uploads/kadupul.jpg', 'Kadupul Flower', 'Night-blooming Cactus Flower', 'Blooms only at night and wilts before dawn.', 'Sri Lanka / tropical regions', 'Tropical', 'White', 'Nearly impossible to pick; also called \"Queen of the Night\".', '2026-03-15 13:44:20', '2026-03-20 11:56:55'),
(5, 'Titan Arum / Corpse Flower', 'Amorphophallus titanum', 'uploads/corpse.jpg', 'Corpse Flower', 'Arum Family', 'Massive inflorescence with a strong odor.', 'Sumatra, Indonesia', 'Tropical rainforest', 'Green exterior, deep burgundy interior', 'Largest unbranched flower structure in the world.', '2026-03-15 13:44:20', '2026-03-20 11:56:33'),
(6, 'Chocolate Cosmos', 'Cosmos atrosanguineus', 'uploads/chocolate-cosmos.jpg', 'Chocolate Cosmos flower', 'Rare Ornamental', 'Dark burgundy flowers with chocolate-like scent.', 'Mexico', 'Warm, temperate', 'Deep burgundy / near black', 'Extinct in the wild; survives via cultivation.', '2026-03-15 13:44:20', '2026-03-20 11:56:44'),
(7, 'Youtan Poluo', 'Legendary tiny flower', 'uploads/youtan.jpg', 'Youtan Poluo flower', 'Mythical / Tiny Bloom', 'Almost invisible, tiny flower shrouded in legend.', 'China / Asia', 'Tropical / subtropical', 'Light / golden', 'Said to bloom only once every 3,000 years.', '2026-03-15 13:44:20', '2026-03-20 11:57:52'),
(8, 'Rothschild\'s Slipper Orchid', 'Paphiopedilum rothschildianum', 'uploads/rothschild-orchid.jpg', 'Rothschild Orchid', 'Orchid', 'Large, rare orchid with distinctive horizontal petals.', 'Mount Kinabalu, Borneo', 'Tropical rainforest', 'Green, yellow, maroon accents', 'One of the rarest orchids in the world.', '2026-03-15 13:44:20', '2026-03-20 11:57:14'),
(9, 'Parrot\'s Beak', 'Lotus berthelotii', 'uploads/parrot.jpg', 'Parrot Beak flower', 'Endangered Flower', 'Bright curved flowers resembling a bird\'s beak.', 'Canary Islands', 'Dry Mediterranean', 'Red & orange', 'Mostly preserved via gardeners; rare in the wild.', '2026-03-15 13:44:20', '2026-03-20 11:57:25'),
(10, 'Rafflesia', 'Rafflesia arnoldii', 'uploads/rafflesia.jpg', 'Rafflesia flower', 'Parasitic Flower', 'Produces the largest single flower on Earth with a foul odor.', 'Southeast Asia (Indonesia, Malaysia)', 'Tropical rainforest', 'Red with white spots', 'Largest flower in the world; attracts flies for pollination.', '2026-03-15 13:44:20', '2026-03-20 11:58:02');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `avatar` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `role`, `created_at`, `updated_at`, `avatar`) VALUES
(7, 'Admin', 'admin@gmail.com', '$2y$10$4UOuHJb416VxaLTJAFKtP.cGqXw8u8DdvydMLX79MHy6W8yUU1P0a', 'admin', '2026-03-18 07:20:43', '2026-03-18 07:20:43', NULL),
(8, 'joy', 'joy@gmail.com', '$2y$10$6mKc3plfogzp0JZxJG496uwSfXWtWAcRYeJ4PphMRRoxn3iRQ7Ohu', 'user', '2026-03-18 07:21:40', '2026-03-18 07:21:40', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `flowers`
--
ALTER TABLE `flowers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `flowers`
--
ALTER TABLE `flowers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
