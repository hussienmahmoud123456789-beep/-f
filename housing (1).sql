-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 20, 2026 at 03:44 AM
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
-- Database: `housing`
--

-- --------------------------------------------------------

--
-- Table structure for table `properties`
--

CREATE TABLE `properties` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `city` varchar(100) NOT NULL,
  `address` varchar(255) DEFAULT NULL,
  `rent_or_sale` varchar(20) NOT NULL,
  `housing_type` varchar(50) NOT NULL,
  `bedrooms` int(11) NOT NULL,
  `area` int(11) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `phone` varchar(20) NOT NULL,
  `status` varchar(20) DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `properties`
--

INSERT INTO `properties` (`id`, `user_id`, `title`, `image`, `price`, `city`, `address`, `rent_or_sale`, `housing_type`, `bedrooms`, `area`, `description`, `phone`, `status`) VALUES
(7, 9, 'Modern Apartment in New Cairo', 'OIP (1).jpg', 10000000.00, 'Giza', 'Sheikh Zayed, Giza', 'Sale', 'Apartment', 7, 330, 'Modern apartment with spacious rooms and a great location.', '01012345678', 'pending'),
(8, 9, 'Luxury Villa', 'OIP (3).jpg', 6500000.00, 'Alexandria', 'Smouha, Alexandria', 'Sale', 'Villa', 5, 350, 'Luxury villa with a large garden and modern design.', '01234567890', 'approved'),
(9, 9, 'Furnished Room Near University', 'OIP (5).jpg', 5000.00, 'Assiut', 'El Gomhoria Street', 'Rent', 'Room', 1, 25, 'Fully furnished room suitable for students, close to Assiut University.', '01012345678', 'approved'),
(10, 9, 'Modern Single Room', 'OIP (6).jpg', 4500.00, 'Cairo', 'Nasr City', 'Rent', 'Room', 1, 22, 'Comfortable furnished room in a quiet area with easy transportation.', '01123456789', 'approved'),
(11, 12, 'Furnished Room in Alexandria', '8df1d596ae24574a25fef0ba59aa448d.jpg', 4000.00, 'Alexandria', 'Smouha', 'Rent', 'Room', 1, 20, '', '01512345678', 'pending'),
(12, 12, 'Elegant Villa in New Cairo', 'OIP (4).jpg', 9500000.00, 'Cairo', 'New Cairo', 'Sale', 'Villa', 5, 500, 'Elegant villa with modern design, large bedrooms and private garden.', '01512345678', 'approved'),
(13, 12, 'Family Apartment', 'OIP (2).jpg', 1800000.00, 'Red Sea', 'Hurghada', 'Sale', 'Apartment', 3, 160, '', '01198765432', 'approved'),
(14, 12, 'Private Room with Balcony', 'OIP (5).jpg', 5500.00, 'Cairo', 'Maadi', 'Rent', 'Room', 1, 28, 'Private furnished room with balcony in a quiet residential area.', '01098765432', 'approved');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `role`) VALUES
(9, 'Joyce Emad', 'joyceemad069@gmail.com', '$2y$10$GHc94EN34leXUcnTVpMqiuW20lzJjD0W03rzCFJ4GxW8ppq8VBnPe', 'admin'),
(12, 'nada', 'nada@gmail.com', '$2y$10$2G92Nf8QIioHev5Ta9ZmjOP5hPEg6AZbTaNRe7EZVwJAcLYIKfMWS', ''),
(13, 'admin', 'admin@gmail.com', '$2y$10$HdMASZGHHwt872QIrm8bt.fd4rohDp9Ro0GwgW4t.f1ukbxGNFNiO', 'admin');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `properties`
--
ALTER TABLE `properties`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `properties`
--
ALTER TABLE `properties`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `properties`
--
ALTER TABLE `properties`
  ADD CONSTRAINT `properties_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
