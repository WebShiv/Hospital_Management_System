-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 14, 2026 at 01:48 PM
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
-- Database: `hospital_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `admin_id` varchar(50) DEFAULT NULL,
  `name` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `admin_id`, `name`, `password`) VALUES
(1, 'admin@123', 'Divya', '1234');

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` int(11) NOT NULL,
  `patient_id` int(11) DEFAULT NULL,
  `doctor_id` int(11) DEFAULT NULL,
  `appointment_date` date DEFAULT NULL,
  `appointment_time` time DEFAULT NULL,
  `disease` varchar(255) DEFAULT NULL,
  `prescription` varchar(255) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'Pending',
  `admin_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `patient_id`, `doctor_id`, `appointment_date`, `appointment_time`, `disease`, `prescription`, `status`, `admin_id`) VALUES
(33, 41, 1, '2026-01-13', '13:37:00', 'head ache', 'ohk', 'Completed by Doctor', 1),
(34, 43, 1, '2026-01-15', '19:59:00', 'cough', NULL, 'Pending', 1),
(35, 44, 1, '2026-01-15', '21:02:00', 'Comman Cold', NULL, 'Pending', 1),
(36, 45, 1, '2026-01-16', '23:03:00', 'cough', NULL, 'Pending', 1),
(37, 46, 2, '2026-01-16', '22:04:00', 'head ache', NULL, 'Pending', 1),
(38, 47, 1, '2026-01-26', '21:06:00', 'Leg Pain', NULL, 'Pending', 1),
(39, 48, 2, '2026-01-29', '21:07:00', 'Eye Infection', NULL, 'Pending', 1);

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`id`, `name`, `email`, `message`, `created_at`) VALUES
(1, 'Shivam Jagan Narwade', 'narwadeshivam5@gmail.com', 'Good sservices', '2026-01-14 11:59:25');

-- --------------------------------------------------------

--
-- Table structure for table `doctors`
--

CREATE TABLE `doctors` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `specialization` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctors`
--

INSERT INTO `doctors` (`id`, `name`, `email`, `password`, `specialization`, `created_at`) VALUES
(1, 'Kailash Narwade', 'kailash@123', 'kailash@123', 'surgen', '2026-01-03 21:04:20'),
(2, 'Payal Sapkal', 'payal@gmail.com', 'payal@123', 'gynocologist', '2026-01-06 18:27:45');

-- --------------------------------------------------------

--
-- Table structure for table `patients`
--

CREATE TABLE `patients` (
  `patient_id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `gender` varchar(10) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `patients`
--

INSERT INTO `patients` (`patient_id`, `name`, `email`, `password`, `phone`, `gender`, `created_at`) VALUES
(41, 'divya narwade', 'divyanarwade257@gmail.com', '$2y$10$FTRMTJSnKv4aVTsDL8eBOucAEv4TkSECI4yex4lm9y64FG8tL.4jq', NULL, NULL, '2026-01-10 03:39:07'),
(43, 'Shivam', 'narwadeshivam@gmail.com', '$2y$10$dYcfD.5SNjiiQWHkh7J4te/I1wb7ch8pHxxN1Lwl4BRz2Sf/nOtc.', NULL, NULL, '2026-01-14 12:24:34'),
(44, 'Shivprasad', 'Shiv@gmail.com', '$2y$10$.fDvjV180UDkOHUkmjzSuOJONUbNr5SdKGjX4ygmdksqQ3Vn0mrFO', NULL, NULL, '2026-01-14 12:28:48'),
(45, 'Shivhar', 'shivhar@gmail.com', '$2y$10$7FUFZRUXhaUXUEpoodz9GedlEPIBnXNyhWUgy7RUlvlDMvf7sxq3y', NULL, NULL, '2026-01-14 12:30:16'),
(46, 'Anand', 'anand@gmail.com', '$2y$10$zDgEUlFW2FJWCH5n.gSX3.dSkKuVM9q.cQGJFX9Wfq4FBlPLOcmja', NULL, NULL, '2026-01-14 12:31:12'),
(47, 'Vaishnavi', 'vaishi@gmail.com', '$2y$10$./R5DVBrVA./qErBhw1L0O983ixfvwGCHIB8n4y.wT1ANvPkaMYTq', NULL, NULL, '2026-01-14 12:32:08'),
(48, 'Komal', 'koma@gmail.com', '$2y$10$ow5W8uD47zqAm.Sam5jt9eVpLVei8Gy3bxPGKpJuM806QVb3eDBvq', NULL, NULL, '2026-01-14 12:33:27');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `admin_id` (`admin_id`);

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `doctors`
--
ALTER TABLE `doctors`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `patients`
--
ALTER TABLE `patients`
  ADD PRIMARY KEY (`patient_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `doctors`
--
ALTER TABLE `doctors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `patients`
--
ALTER TABLE `patients`
  MODIFY `patient_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
