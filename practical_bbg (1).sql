-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 16, 2025 at 06:01 AM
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
  `l_name` varchar(50) NOT NULL,
  `f_name` varchar(50) NOT NULL,
  `m_name` varchar(50) NOT NULL,
  `suffix_name` enum('none','JR','SR','ll','lll') NOT NULL,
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
  `year_grad` smallint(6) NOT NULL,
  `gen_ave` tinyint(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student_info`
--

INSERT INTO `student_info` (`lrn_id`, `l_name`, `f_name`, `m_name`, `suffix_name`, `gender`, `b_date`, `age`, `b_place`, `religion`, `address`, `father_name`, `f_occupation`, `mother_name`, `m_occupation`, `guardian`, `contact_num`, `school_last_attend`, `school_type`, `year_grad`, `gen_ave`) VALUES
(456789, 'ERTGHYUJK', 'FGHJKL', 'FGHJ', 'none', 'male', '2022-02-09', 89, 'dfghjk', 'fgh', 'fgh', 'FGHH', 'fgh', 'GH', 'fgh', 'GHJ', 9486085074, 'DFGH', 'private', 2022, 91),
(4567891, 'DFGHJK', 'DFGHJ', 'DFGHJ', 'none', 'male', '2022-02-22', 22, 'dfghjk', 'dfgbhnnj', 'dcfvbn', 'DFVGBHBNJ', 'dcvbnm', 'GHJ', 'gh2', 'GH', 9486085074, 'DF', 'public', 0, 99);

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
