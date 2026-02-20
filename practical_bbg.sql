-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 08, 2025 at 09:27 AM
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
-- Database: `practical_bbg`
--

-- --------------------------------------------------------

--
-- Table structure for table `student_info`
--

CREATE TABLE `student_info` (
  `lrn_id` bigint(255) NOT NULL,
  `f_name` varchar(50) NOT NULL,
  `l_name` varchar(50) NOT NULL,
  `m_name` varchar(50) NOT NULL,
  `suffix_name` enum('JR','SR') NOT NULL,
  `gender` enum('male','female') NOT NULL,
  `b_date` date NOT NULL,
  `age` smallint(255) NOT NULL,
  `b_place` varchar(255) NOT NULL,
  `religion` varchar(50) NOT NULL,
  `address` varchar(255) NOT NULL,
  `father_name` varchar(50) NOT NULL,
  `f_occupation` varchar(50) NOT NULL,
  `mother_name` varchar(50) NOT NULL,
  `m_occupation` varchar(50) NOT NULL,
  `guardian` varchar(50) NOT NULL,
  `contact_num` bigint(255) NOT NULL,
  `school_last_attend` varchar(50) NOT NULL,
  `school_type` enum('public','private') NOT NULL,
  `year_grad` date NOT NULL,
  `gen_ave` tinyint(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `student_info`
--
ALTER TABLE `student_info`
  ADD UNIQUE KEY `lrn_id` (`lrn_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
