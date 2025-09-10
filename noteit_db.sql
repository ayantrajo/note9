-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 04, 2025 at 08:10 AM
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
-- Database: `noteit_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `archived`
--

CREATE TABLE `archived` (
  `archived_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `deleted`
--

CREATE TABLE `deleted` (
  `delete_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `favorite`
--

CREATE TABLE `favorite` (
  `favorite_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `noteit`
--

CREATE TABLE `noteit` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `is_archived` tinyint(4) NOT NULL,
  `is_favorite` tinyint(4) NOT NULL,
  `is_deleted` tinyint(4) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notes`
--

CREATE TABLE `notes` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_archived` tinyint(1) NOT NULL,
  `is_favorite` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notes`
--

INSERT INTO `notes` (`id`, `user_id`, `title`, `content`, `created_at`, `is_archived`, `is_favorite`) VALUES
(3, 20, 'dsad', 'asdas', '2025-04-04 05:28:01', 1, 0),
(6, 20, 'sdasdasd', 'dddddd', '2025-04-04 06:05:32', 1, 0);

-- --------------------------------------------------------

--
-- Table structure for table `retrieve`
--

CREATE TABLE `retrieve` (
  `retrieve_id` int(11) NOT NULL,
  `is_archived` tinyint(4) NOT NULL,
  `is_deleted` tinyint(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `address` text NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `first_name`, `last_name`, `username`, `password`, `address`, `email`, `phone`, `created_at`) VALUES
(15, 'Astra', 'Wynn', 'kytuco', '$2y$10$3/XIxf4b9VPMAuosqJHN0eIBH9mVaMKSl18EbUi6UC9l6tqIhNjaO', 'Eos rem ex voluptat', 'sihukyqaj@mailinator.com', '+1 (331) 704-6504', '2025-04-04 04:28:43'),
(16, 'Myles', 'Mejia', 'rudoxon', '$2y$10$ZO7Mla92IK71c28G9bPZ3.pJFyox5pW/5PgltYmkJOOiw3uvwZDru', 'Nihil in omnis lauda', 'fyziwumo@mailinator.com', '+1 (316) 495-3227', '2025-04-04 04:34:40'),
(17, 'Amal', 'Higgins', 'sycofa', '$2y$10$NXR10217L9GWXZsPHr8EzOZnXYpH9ry1x3ctQSJThaL1uTXg0KF.2', 'Ut proident iste au', 'pasemime@mailinator.com', '+1 (472) 179-3187', '2025-04-04 04:44:57'),
(18, 'Kimberley', 'Lewis', 'xusab', '$2y$10$UoaRE.jyrIZWVToEYJZH3OI1BgvvqCmlsQ4BBfFauvb0bivoVW7Kq', 'Fugiat qui in ullam', 'sojejo@mailinator.com', '+1 (959) 171-4006', '2025-04-04 04:57:13'),
(19, 'Callum', 'Craft', 'jinuh', '$2y$10$JKsP5ivDshswWqY.hWP/GuVnA01Ko59uvWCWNZ6oa1hDnr9drsZ3.', 'Ipsum ut dolor ea ve', 'fokequcu@mailinator.com', '+1 (899) 159-9277', '2025-04-04 05:06:17'),
(20, 'Melodie', 'Burnett', 'vasos', '$2y$10$ax/zBza9Rvn419LiaZDrKeF8MkesH/h1J5Z7GCtEW4tJknTMH61GK', 'Occaecat consequatur', 'jaler@mailinator.com', '+1 (108) 796-7848', '2025-04-04 05:19:10'),
(21, 'Brooke', 'Mcdaniel', 'Henzel', '$2y$10$11PiGZ8gYw4RyqRQqbekseDZAPjJvP.Q7c6gAH82Gzu75Qryz1c8G', 'Deleniti nihil eius ', 'zozuqahi@mailinator.com', '+1 (505) 457-5847', '2025-04-04 05:34:22');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `archived`
--
ALTER TABLE `archived`
  ADD PRIMARY KEY (`archived_id`);

--
-- Indexes for table `deleted`
--
ALTER TABLE `deleted`
  ADD PRIMARY KEY (`delete_id`);

--
-- Indexes for table `favorite`
--
ALTER TABLE `favorite`
  ADD PRIMARY KEY (`favorite_id`);

--
-- Indexes for table `noteit`
--
ALTER TABLE `noteit`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notes`
--
ALTER TABLE `notes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `retrieve`
--
ALTER TABLE `retrieve`
  ADD PRIMARY KEY (`retrieve_id`);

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
-- AUTO_INCREMENT for table `archived`
--
ALTER TABLE `archived`
  MODIFY `archived_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `deleted`
--
ALTER TABLE `deleted`
  MODIFY `delete_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `favorite`
--
ALTER TABLE `favorite`
  MODIFY `favorite_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `noteit`
--
ALTER TABLE `noteit`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `notes`
--
ALTER TABLE `notes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `retrieve`
--
ALTER TABLE `retrieve`
  MODIFY `retrieve_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
