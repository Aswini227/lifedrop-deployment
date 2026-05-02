-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 02, 2026 at 07:38 AM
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
-- Database: `lifedrop`
--

-- --------------------------------------------------------

--
-- Table structure for table `donors`
--

CREATE TABLE `donors` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `blood_group` varchar(5) DEFAULT NULL,
  `age` int(11) DEFAULT NULL,
  `gender` varchar(10) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(50) DEFAULT NULL,
  `state` varchar(50) DEFAULT NULL,
  `pincode` varchar(10) DEFAULT NULL,
  `role` varchar(10) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL,
  `credits` int(11) DEFAULT 0,
  `units` int(11) NOT NULL DEFAULT 0,
  `last_donated` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `donors`
--

INSERT INTO `donors` (`id`, `name`, `email`, `phone`, `blood_group`, `age`, `gender`, `address`, `city`, `state`, `pincode`, `role`, `password`, `credits`, `units`, `last_donated`) VALUES
(2, 'priya', 'priya@gmail.ccom', '77', 'A+', 33, 'Female', 'kuvpa', 'chhenai', 'tamilnadu', '601206', 'Donor', 'priya', 30, 3, '2025-10-21'),
(44, 'Admin User', 'admin@gmail.com', '0000000000', 'N/A', 0, 'N/A', 'N/A', 'N/A', 'N/A', '000000', 'Admin', 'admin123', 0, 0, '2025-07-29'),
(48, 'ashwini', 'aswini98964@gmail.com', '7550202013', 'O+', 19, 'Female', 'lucas', 'chennai', 'tamilnadu', '601 201', 'Donor', 'ashwini', 40, 4, '2025-10-03'),
(49, 'shamini', 'shamini@gmail.com', '89898984', 'AB-', 22, 'Female', 'thachur', 'thiruvallur', 'tamilnadu', '600 400', 'Donor', 'shamini', 10, 1, '2025-07-29'),
(50, 'sham', 'sham@gmail.com', '8989898467', 'O+', 25, 'Male', 'arakonam', 'thiruvallur', 'tamilnadu', '600 401', 'Receiver', 'sham', 10, 1, '2025-07-29'),
(51, 'kaamu', 'kaamu@gmail.com', '7676898467', 'AB-', 24, 'Male', 'avadi', 'thiruvallur', 'tamilnadu', '600 401', 'Receiver', 'kamu', 10, 1, '2025-08-11'),
(53, 'hemu', 'hemu@gmail.com', '876898467', 'B+', 24, 'Male', 'avadi', 'thiruvallur', 'tamilnadu', '600 401', 'Receiver', 'hemu', 10, 1, '2025-08-11'),
(54, 'hemalatha', 'hema@gmail.com', '976898467', 'B-', 20, 'Female', 'pune', 'mumbai', 'maharastra', '600 401', 'Donor', 'hema', 10, 1, '2025-07-29'),
(55, 'ayush', 'ayush@gmail.com', '9976898467', 'A-', 25, 'Male', 'pune', 'mumbai', 'maharastra', '600 401', 'Receiver', 'ayush', 10, 1, '2025-07-29'),
(56, 'abi', 'abi@gmail.com', '9076898467', 'O-', 29, 'Female', 'ponneri', 'chennai', 'tamilnadu', '600 401', 'Donor', 'abi', 20, 2, '2025-10-21'),
(57, 'dhana', 'dhana@gmail.com', '8976898467', 'AB+', 19, 'Female', 'porur', 'chennai', 'tamilnadu', '600 203', 'Donor', 'dhana', 20, 2, '2025-10-21'),
(58, 'ashra', 'ashra@gmail.com', '897222214', 'A+', 75, 'Female', 'royapuram', 'chennai', 'tamilnadu', '600 200', 'Donor', 'ashra', 10, 1, '2025-08-11'),
(59, 'divya', 'divya@gmail.com', '655722221', 'O-', 75, 'Female', 'maduravoyal', 'chennai', 'tamilnadu', '600 267', 'Receiver', 'divya', 10, 1, '2025-07-29'),
(60, 'ishu', 'ishu@gmail.com', '7675434098', 'B+', 91, 'Female', 'nellore', 'chennai', 'tamilnadu', '600 267', 'Donor', 'ishu', 40, 4, '2025-10-18'),
(61, 'pavithra', 'pavi@gmail.com', '8075434098', 'O+', 54, 'Female', 'ennlore', 'chennai', 'tamilnadu', '600 267', 'Receiver', 'pavi', 10, 1, '2025-07-29'),
(62, 'maani', 'maan@gmail.com', '67676543', 'B-', 44, 'Female', 'pzvrkad', 'minjur', 'tamilnadu', '675 909', 'Donor', 'maani', 10, 1, '2025-07-22'),
(63, 'f', 'sheero@gmail.com', '3', 'AB-', 5, 'Male', '169,thandalacheri', 'tokyo', 'tamil  naadu', '601206', 'Donor', 't', 10, 1, '2025-10-04'),
(64, 'raja', 'raja98964@gmail.com', '78850202013', 'B-', 55, 'Male', 'thandalacherry,gummidipoondi.', 'chennai', 'tamil nadu', '601 201', 'Donor', 'raja', 10, 1, '2025-10-18'),
(66, 'raja', 'raja@gmail.com', '78202013', 'B-', 55, 'Male', 'thandalacherry,gummidipoondi.', 'chennai', 'tamil nadu', '601 203', 'Receiver', 'raja', 10, 1, '2025-10-18'),
(69, 'kia', 'kia@gmail.com', '232321445', 'B+', 55, 'Male', 'phiny', 'lonyy', 'weery', '903406', 'Donor', 'kia', 10, 1, '2025-10-21'),
(71, 'kia', 'kingkongkia@gmail.com', '232321445', 'B+', 55, 'Male', 'phiny', 'lonyy', 'weery', '903406', 'Donor', 'kia', 10, 1, '2025-10-21'),
(72, 'oki', 'oki@gmail.com', '678328', 'B-', 33, 'Female', 'chinu', 'cheet', 'chinay', '765 898', 'Donor', 'oki', 10, 1, '2025-10-21'),
(75, 'oki', 'okiya@gmail.com', '678328', 'B-', 33, 'Female', 'chinu', 'cheet', 'chinay', '765 898', 'Donor', 'oki', 10, 1, '2025-10-21'),
(76, 'tej', 'tej@gmail.com', '987637000', 'B-', 59, 'Male', 'chennai', 'chennai', 'tamil nadu', '601 201', 'Receiver', 'tej', 0, 1, '2025-10-21'),
(77, 'kishore', 'manisha.smart1710@gmail.com', '9585447499', 'B+', 15, 'Male', 'pulicat', 'ponneri', 'tamilnadu', '601205', 'Donor', 'kishore', 10, 1, '2025-10-22'),
(78, 'dharshinni', 'pavi22007@gmail.com', '9884271542', 'A+', 17, 'Female', 'ennore', 'chennai', 'tamil nadu', '601 201', 'Receiver', 'dharshini', 0, 1, '2025-10-22'),
(79, 'dharshinniee', 'pavi2200w7@gmail.com', '9884271542', 'A-', 17, 'Female', 'ennore', 'chennai', 'tamil nadu', '601 201', 'Donor', 'hi', 10, 1, '2025-10-22'),
(82, 'ivya', 'divvya@gmail.com', '7358110248', 'O+', 15, 'Female', 'thandalacherry,gummidipoondi.', 'chennai', 'tamil nadu', '601 201', 'Donor', 'divya23', 10, 1, '2025-10-22');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `donors`
--
ALTER TABLE `donors`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `donors`
--
ALTER TABLE `donors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=83;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
