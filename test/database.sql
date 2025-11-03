-- SQL file for PHP User Management System
-- Database: LoginReg
-- Table: table1

-- Create database
CREATE DATABASE IF NOT EXISTS `LoginReg` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `LoginReg`;

-- Create table1 for user data
CREATE TABLE IF NOT EXISTS `table1` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `cpu` varchar(100) NOT NULL,
  `ram` varchar(100) NOT NULL,
  `vga` varchar(150) NOT NULL,
  `main` varchar(20) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert sample data (optional)
INSERT INTO `table1` (`cpu`, `ram`, `vga`, `main`) VALUES
('I3', '32GB', 'RTX-3050ti', 'B460'),
('I7', '64GB', 'RTX-4060ti', 'B580'),
('I5', '64GB', 'RTX-4080ti', 'B580');