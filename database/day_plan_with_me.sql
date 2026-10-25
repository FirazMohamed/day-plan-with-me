-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 25, 2026 at 07:13 AM
-- Server version: 10.11.16-MariaDB
-- PHP Version: 8.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `day_plan_with_me`
--

-- --------------------------------------------------------

--
-- Table structure for table `administrator`
--

CREATE TABLE `administrator` (
  `admin_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `failed_attempts` int(11) NOT NULL DEFAULT 0,
  `locked_until` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `administrator`
--

INSERT INTO `administrator` (`admin_id`, `username`, `password_hash`, `failed_attempts`, `locked_until`) VALUES
(1, 'admin', '$2y$12$Ncab8.JVkPiaZ5NVPJHe5.YB5TnepFNSMuU0Swt5im2kQyO2OitbG', 0, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`category_id`, `category_name`) VALUES
(1, 'Beach'),
(3, 'Historical Monument'),
(6, 'Local Culture/Market'),
(4, 'Nature'),
(2, 'Religious/Heritage'),
(5, 'Restaurant/Dining');

-- --------------------------------------------------------

--
-- Table structure for table `itinerary_item`
--

CREATE TABLE `itinerary_item` (
  `item_id` int(11) NOT NULL,
  `session_id` varchar(64) NOT NULL,
  `place_id` int(11) NOT NULL,
  `order_index` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `itinerary_item`
--

INSERT INTO `itinerary_item` (`item_id`, `session_id`, `place_id`, `order_index`) VALUES
(7, 'bc7a3f03341f61f7477e7788ce75cbf0', 9, 1),
(8, 'bc7a3f03341f61f7477e7788ce75cbf0', 4, 2);

-- --------------------------------------------------------

--
-- Table structure for table `itinerary_session`
--

CREATE TABLE `itinerary_session` (
  `session_id` varchar(64) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `itinerary_session`
--

INSERT INTO `itinerary_session` (`session_id`, `created_at`) VALUES
('766bbb319e18e339a7a8c9d11498b30f', '2026-10-25 00:35:35'),
('bc7a3f03341f61f7477e7788ce75cbf0', '2026-10-25 00:28:47'),
('eba11b6eb132206a0fe4c1f417d79cfb', '2026-10-24 21:07:46');

-- --------------------------------------------------------

--
-- Table structure for table `place`
--

CREATE TABLE `place` (
  `place_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `latitude` decimal(9,6) NOT NULL,
  `longitude` decimal(9,6) NOT NULL,
  `distance_km` decimal(5,2) NOT NULL,
  `description` text NOT NULL,
  `opening_hours` varchar(100) DEFAULT NULL,
  `travel_tips` varchar(255) DEFAULT NULL,
  `verified_date` date DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `place`
--

INSERT INTO `place` (`place_id`, `category_id`, `name`, `latitude`, `longitude`, `distance_km`, `description`, `opening_hours`, `travel_tips`, `verified_date`, `status`) VALUES
(1, 1, 'Negombo Beach Park', 7.237800, 79.840100, 2.40, 'A palm-lined public beach area good for walking, watching the sunset, and relaxing by the shore.', 'Open 24 hours', 'Arrive early to get a good spot by the shore.', '2026-10-25', 'active'),
(2, 2, 'St. Mary\'s Church, Grand Street', 7.210300, 79.837300, 2.00, 'A large nineteenth-century Catholic church in the town centre, known for its painted ceiling and grand altar.', '6:00 AM - 6:00 PM', 'Dress modestly, as this is an active place of worship.', '2026-08-01', 'active'),
(3, 3, 'Negombo Dutch Fort', 7.208600, 79.831700, 2.60, 'The remains of a small seventeenth-century Dutch fort near the lagoon, reflecting the town\'s colonial history.', 'Open 24 hours', 'Best visited at sunset for photos of the ramparts.', '2026-08-01', 'active'),
(4, 2, 'Angurukaramulla Temple', 7.209700, 79.853700, 1.20, 'One of the larger Buddhist temples in Negombo, with detailed murals and a tall Buddha statue at the entrance.', '6:00 AM - 8:00 PM', 'Wear modest clothing and remove shoes at the entrance.', '2026-10-24', 'active'),
(5, 6, 'Negombo Fish Market (Lellama)', 7.210300, 79.831400, 2.30, 'A busy traditional fish market by the beach where the daily catch is sold and dried.', '4:00 AM - 10:00 AM', 'Go early in the morning, when the boats come in.', '2026-10-24', 'active'),
(6, 4, 'Muthurajawela Wetland', 7.078900, 79.853000, 15.70, 'A wide coastal wetland offering guided boat rides through mangrove canals.', '8:00 AM - 5:00 PM', 'Bring a hat and water. Boat rides are best in the morning.', '2026-10-24', 'active'),
(7, 1, 'Browns Beach', 7.238200, 79.840400, 2.40, 'A wide sandy beach close to several hotels, popular for evening walks.', 'Open 24 hours', 'Sunset is the best time to visit.', '2026-10-24', 'active'),
(8, 4, 'Rukmani Devi Park', 7.210200, 79.846400, 1.30, 'A small, quiet town park with a lotus pond and shaded seating areas', '6:00 AM - 6:00 PM', 'A good short stop between other places.', '2026-10-24', 'active'),
(9, 5, 'Sameeha Family Restaurant', 7.230700, 79.841200, 1.00, 'A long-running local restaurant known for fresh seafood.', '11:00 AM - 10:00 PM', 'Ask for the catch of the day.', '2026-10-24', 'active'),
(10, 4, 'Winson Island (Negombo Lagoon)', 7.194800, 79.834500, 3.80, 'A small mangrove-covered island in the Negombo Lagoon reached by boat.', '8:00 AM - 5:00 PM', 'Arrange a boat through a local operator at the lagoon jetty.', '2026-10-24', 'active'),
(11, 4, 'Negombo Boat Safari (Duwana)', 7.188900, 79.844200, 5.40, 'A guided lagoon and canal boat tour past mangroves and monitor lizards.', '6:00 AM - 6:00 PM', 'Book the early morning tour for the best chance of seeing wildlife.', '2026-10-24', 'active'),
(12, 2, 'Our Lady of Good Voyage Church', 7.203300, 79.820100, 3.50, 'A seaside church in the fishing village of Duwa.', '6:00 AM - 6:00 PM', 'Dress modestly, as this is an active place of worship.', '2026-10-24', 'active'),
(13, 6, 'Negombo Fishery Harbour', 7.201800, 79.834800, 3.30, 'A working harbour where fishing boats unload their catch.', '5:00 AM - 12:00 PM', 'Go early the boats arrive before dawn.', '2026-10-24', 'active'),
(14, 6, 'Sumudu Spice and Herbal Garden', 7.221100, 79.846900, 2.00, 'A small herbal garden tour covering local spices and Ayurvedic plants.', '8:00 AM - 5:00 PM', 'Bring cash if you plan to buy products at the end.', '2026-10-24', 'active'),
(15, 1, 'Duwa Beach', 7.205400, 79.819600, 3.20, 'A quieter stretch of coast near Duwa village.', 'Open 24 hours', 'Best at sunset. Bring insect repellent for the evening.', '2026-10-24', 'active');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `administrator`
--
ALTER TABLE `administrator`
  ADD PRIMARY KEY (`admin_id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`category_id`),
  ADD UNIQUE KEY `category_name` (`category_name`);

--
-- Indexes for table `itinerary_item`
--
ALTER TABLE `itinerary_item`
  ADD PRIMARY KEY (`item_id`),
  ADD KEY `session_id` (`session_id`),
  ADD KEY `place_id` (`place_id`);

--
-- Indexes for table `itinerary_session`
--
ALTER TABLE `itinerary_session`
  ADD PRIMARY KEY (`session_id`);

--
-- Indexes for table `place`
--
ALTER TABLE `place`
  ADD PRIMARY KEY (`place_id`),
  ADD KEY `category_id` (`category_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `administrator`
--
ALTER TABLE `administrator`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `itinerary_item`
--
ALTER TABLE `itinerary_item`
  MODIFY `item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `place`
--
ALTER TABLE `place`
  MODIFY `place_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `itinerary_item`
--
ALTER TABLE `itinerary_item`
  ADD CONSTRAINT `itinerary_item_ibfk_1` FOREIGN KEY (`session_id`) REFERENCES `itinerary_session` (`session_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `itinerary_item_ibfk_2` FOREIGN KEY (`place_id`) REFERENCES `place` (`place_id`);

--
-- Constraints for table `place`
--
ALTER TABLE `place`
  ADD CONSTRAINT `place_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `category` (`category_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
