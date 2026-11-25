-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 23, 2026 at 07:11 PM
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
-- Database: `coastal_villa_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `rooms`
--

CREATE TABLE `rooms` (
  `room_id` int(11) NOT NULL,
  `room_name` varchar(100) NOT NULL,
  `room_type` varchar(50) NOT NULL,
  `description` text NOT NULL,
  `facilities` varchar(255) NOT NULL,
  `price_per_night` decimal(10,2) NOT NULL,
  `max_guests` int(11) NOT NULL,
  `image_path` varchar(255) DEFAULT 'assets/images/rooms/default.jpg',
  `room_status` enum('active','inactive') DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rooms`
--

INSERT INTO `rooms` (`room_id`, `room_name`, `room_type`, `description`, `facilities`, `price_per_night`, `max_guests`, `image_path`, `room_status`) VALUES
(1, 'Sunset Ocean Suite', 'Ocean View', 'Spacious beachfront suite overlooking Mirissa bay with private balcony.', 'Wi-Fi, AC, Private Balcony, King Bed, Mini Bar', 18000.00, 2, 'assets/images/rooms/ocean_suite.jpg', 'active'),
(2, 'Coconut Grove Villa', 'Family Villa', 'Two-bedroom coastal villa surrounded by tropical gardens, steps from the beach.', 'Wi-Fi, AC, Kitchenette, Terrace, 2 Queen Beds', 32000.00, 4, 'assets/images/rooms/family_villa.jpg', 'active'),
(3, 'Coral Breeze Deluxe', 'Deluxe Room', 'Cozy coastal room ideal for solo travelers or couples.', 'Wi-Fi, AC, En-suite Bathroom, Queen Bed', 12500.00, 2, 'assets/images/rooms/deluxe.jpg', 'active'),
(4, 'Lagoon Garden Loft', 'Garden Suite', 'Peaceful garden suite surrounded by tropical greenery with a private terrace.', 'Wi-Fi, AC, Private Terrace, Garden View, Queen Bed', 16000.00, 3, 'assets/images/rooms/garden_suite.jpg', 'active');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`room_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `rooms`
--
ALTER TABLE `rooms`
  MODIFY `room_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
