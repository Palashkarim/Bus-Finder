-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Aug 20, 2025 at 08:57 PM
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
-- Database: `bus_khuji`
--

-- --------------------------------------------------------

--
-- Table structure for table `buses`
--

CREATE TABLE `buses` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `stops` text NOT NULL,
  `first_trip` varchar(50) NOT NULL,
  `last_trip` varchar(50) NOT NULL,
  `fare` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `buses`
--

INSERT INTO `buses` (`id`, `name`, `stops`, `first_trip`, `last_trip`, `fare`) VALUES
(1, 'jk', '[\"jk\",\"kl\"]', '6:00 AM', '10:00 PM', '৳20-৳40'),
(2, 'Raida', '[\"komolapur\",\"bashabo\",\"malibag\",\"ramoura\",\"hatirzil\",\"badda\",\"shajadpur\",\"notun bazar\",\"bashundhara\",\"kuril\",\"khikhet\",\"airport\",\"uttara\"]', '6:00 AM', '10:00 PM', '৳20-৳40'),
(3, 'turag', '[\"jatrabari\",\"komolapur\",\"bashabo\",\"malibag\",\"ramoura\",\"badda\",\"bashundhara\"]', '6:00 AM', '10:00 PM', '৳20-৳40'),
(4, 'poshu', '[\"jinuk\",\"hshat\"]', '6:00 AM', '10:00 PM', '৳20-৳40');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `buses`
--
ALTER TABLE `buses`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `buses`
--
ALTER TABLE `buses`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
