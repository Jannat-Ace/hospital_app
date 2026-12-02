-- phpMyAdmin SQL Dump
-- Database: `hospital_db`

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

--
-- Database: `hospital_db`
--
CREATE DATABASE IF NOT EXISTS `hospital_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `hospital_db`;

-- --------------------------------------------------------


CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--

CREATE TABLE `patients` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `First_Name` varchar(50) NOT NULL,
  `Last_Name` varchar(50) NOT NULL,
  `DOB` date NOT NULL,
  `Gender` varchar(10) NOT NULL,
  `Blood_Group` varchar(5) NOT NULL,
  `Phone_Number` varchar(20) NOT NULL,
  `Emergency_Contact` varchar(20) NOT NULL,
  `Address` text NOT NULL,
  `Registration_Date` date NOT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--

INSERT INTO `patients` (`First_Name`, `Last_Name`, `DOB`, `Gender`, `Blood_Group`, `Phone_Number`, `Emergency_Contact`, `Address`, `Registration_Date`) VALUES
('Rahim', 'Uddin', '1985-05-12', 'Male', 'O+', '01711223344', '01811223344', 'House 12, Road 4, Dhanmondi, Dhaka', '2023-10-01'),
('Sultana', 'Begum', '1992-08-23', 'Female', 'A-', '01922334455', '01522334455', 'Flat 3B, Green Road, Panthapath, Dhaka', '2023-10-05'),
('Tanvir', 'Hossain', '1978-11-30', 'Male', 'B+', '01633445566', '01733445566', '45, Kazir Dewri, Chittagong', '2023-10-10'),
('Nusrat', 'Jahan', '2001-02-14', 'Female', 'AB+', '01844556677', '01944556677', 'Holding 22, Zindabazar, Sylhet', '2023-10-15'),
('Sabbir', 'Rahman', '1965-12-05', 'Male', 'O-', '01555667788', '01655667788', 'Sector 7, Road 15, Uttara, Dhaka', '2023-10-20');

COMMIT;