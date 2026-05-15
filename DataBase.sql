-- admin username:admin
-- admin password:123
-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 09, 2025 at 02:37 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

-- ✅ Create and select database
DROP DATABASE IF EXISTS company_management_system;
CREATE DATABASE company_management_system;
USE company_management_system;

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

CREATE TABLE IF NOT EXISTS `attendance` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `date` date NOT NULL,
  `status` enum('present','absent','late','half_day') NOT NULL,
  `check_in` time DEFAULT NULL,
  `check_out` time DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id_date` (`user_id`,`date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `attendance`
--

INSERT INTO `attendance` (`id`, `user_id`, `date`, `status`, `check_in`, `check_out`, `notes`, `created_at`, `updated_at`) VALUES
(1, 3, '2025-10-09', 'absent', NULL, NULL, NULL, '2025-10-09 12:12:17', '2025-10-09 12:12:17');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE IF NOT EXISTS `contact_messages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `subject` varchar(200) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('unread','read') DEFAULT 'unread',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `subject`, `message`, `created_at`, `status`) VALUES
(1, 'demo ', 'demo@Gmail.com', 'demo for testing', 'i am a devlopar test this for demo.', '2025-10-09 12:11:13', 'read');

-- --------------------------------------------------------

--
-- Table structure for table `leave_types`
--

CREATE TABLE IF NOT EXISTS `leave_types` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(60) NOT NULL,
  `description` text DEFAULT NULL,
  `max_days` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `leave_types`
--

INSERT INTO `leave_types` (`id`, `name`, `description`, `max_days`) VALUES
(1, 'Annual Leave', 'Paid vacation leave', 21),
(2, 'Sick Leave', 'Leave for health reasons', 14),
(3, 'Maternity Leave', 'Leave for new mothers', 90),
(4, 'Paternity Leave', 'Leave for new fathers', 14),
(5, 'Unpaid Leave', 'Leave without pay', 30),
(6, 'Study Leave', 'Leave for educational purposes', 10);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `full_name` varchar(100) NOT NULL,
  `role` enum('admin','employee') NOT NULL DEFAULT 'admin',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `email`, `full_name`, `role`, `created_at`, `updated_at`) VALUES
(1, 'admin', '$2y$10$RZGhc2ZRhixVVwPMFqDAgu4ZygYjQWIooIb1bJ8CnZcdcLdrW5Xn6', 'admin@example.com', 'System Administrator', 'admin', '2025-10-09 11:54:31', '2025-10-09 11:54:31'),
(3, 'jaydeep', '$2y$10$YO1HIhCj0e2bEMUjxiEavOYYtGwhxhazE.uvhhyMHdoHCS1YcLBka', 'jaysdeep@Gmail.com', 'jaydeep', 'employee', '2025-10-09 12:05:40', '2025-10-09 12:05:40'),
(4, 'nandan', '$2y$10$rOLecg5aPpDhVqJxr044ue/HDIxo4p4xvoUAhalUkmCDctPjWtIZK', 'nandan@Gmail.com', 'nandan', 'employee', '2025-10-09 12:06:03', '2025-10-09 12:06:03'),
(5, 'dhruv', '$2y$10$1xhgbBWA4YkP/btCq4T76O7ofAsf6Bt9Id/HwEEfhelJG.4lXj./q', 'dhruv@Gmail.com', 'dhruv', 'employee', '2025-10-09 12:06:50', '2025-10-09 12:06:50');

-- --------------------------------------------------------

--
-- Table structure for table `leave_applications`
--

CREATE TABLE IF NOT EXISTS `leave_applications` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `employee_id` int(11) NOT NULL,
  `leave_type_id` int(11) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `reason` text NOT NULL,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `admin_comment` text DEFAULT NULL,
  `applied_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `employee_id` (`employee_id`),
  KEY `leave_type_id` (`leave_type_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `leave_applications`
--

INSERT INTO `leave_applications` (`id`, `employee_id`, `leave_type_id`, `start_date`, `end_date`, `reason`, `status`, `admin_comment`, `applied_at`, `updated_at`) VALUES
(1, 3, 2, '2025-10-10', '2025-10-16', 'i am sick', 'pending', NULL, '2025-10-09 12:23:09', '2025-10-09 12:23:09'),
(2, 5, 6, '2025-10-09', '2025-10-12', 'test', 'rejected', 'test', '2025-10-09 12:24:48', '2025-10-09 12:27:29'),
(3, 4, 3, '2025-09-29', '2025-10-29', 'test', 'approved', 'aaa', '2025-10-09 12:26:25', '2025-10-09 12:27:17');

-- --------------------------------------------------------

--
-- Table structure for table `salaries`
--

CREATE TABLE IF NOT EXISTS `salaries` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `basic_salary` decimal(10,2) NOT NULL,
  `allowances` decimal(10,2) DEFAULT 0.00,
  `deductions` decimal(10,2) DEFAULT 0.00,
  `bonus` decimal(10,2) DEFAULT 0.00,
  `tax` decimal(10,2) DEFAULT 0.00,
  `payment_date` date NOT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'pending',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `salaries`
--

INSERT INTO `salaries` (`id`, `user_id`, `basic_salary`, `allowances`, `deductions`, `bonus`, `tax`, `payment_date`, `payment_method`, `status`, `notes`, `created_at`, `updated_at`) VALUES
(1, 3, 30000.00, 1200.00, 1200.00, 30000.00, 25000.00, '2025-10-09', 'cash', 'paid', 'this is demo pain ', '2025-10-09 12:18:28', '2025-10-09 12:18:28'),
(2, 4, 250000.00, 123.00, 1299.00, 2000.00, 2500.00, '2025-10-11', 'bank_transfer', 'pending', 'this is demo selery for testing\r\n', '2025-10-09 12:20:20', '2025-10-09 12:20:20'),
(3, 5, 12000.00, 120.00, 130.00, 1200.00, 1200.00, '2025-10-09', 'other', 'cancelled', '', '2025-10-09 12:21:23', '2025-10-09 12:21:23');

-- --------------------------------------------------------

--
-- Table structure for table `salary_history`
--

CREATE TABLE IF NOT EXISTS `salary_history` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `salary_id` int(11) NOT NULL,
  `changed_by` int(11) NOT NULL,
  `change_type` enum('created','updated','deleted') NOT NULL,
  `changes` text DEFAULT NULL,
  `changed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `salary_id` (`salary_id`),
  KEY `changed_by` (`changed_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `salary_history`
--

INSERT INTO `salary_history` (`id`, `salary_id`, `changed_by`, `change_type`, `changes`, `changed_at`) VALUES
(1, 1, 1, 'created', '{\"basic_salary\":\"30000\",\"allowances\":\"1200\",\"deductions\":\"1200\",\"bonus\":\"30000\",\"tax\":\"25000\",\"payment_date\":\"2025-10-09\",\"status\":\"paid\"}', '2025-10-09 12:18:28'),
(2, 2, 1, 'created', '{\"basic_salary\":\"250000\",\"allowances\":\"123\",\"deductions\":\"1299\",\"bonus\":\"2000\",\"tax\":\"2500\",\"payment_date\":\"2025-10-11\",\"status\":\"pending\"}', '2025-10-09 12:20:20'),
(3, 3, 1, 'created', '{\"basic_salary\":\"12000\",\"allowances\":\"120\",\"deductions\":\"130\",\"bonus\":\"1200\",\"tax\":\"1200\",\"payment_date\":\"2025-10-09\",\"status\":\"cancelled\"}', '2025-10-09 12:21:23');

-- --------------------------------------------------------

--
-- Table structure for table `tasks`
--

CREATE TABLE IF NOT EXISTS `tasks` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `assigned_to` int(11) NOT NULL,
  `assigned_by` int(11) NOT NULL,
  `due_date` date NOT NULL,
  `status` enum('pending','in_progress','completed','overdue','cancelled','in_completed') DEFAULT 'pending',
  `priority` enum('low','medium','high') DEFAULT 'medium',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `assigned_to` (`assigned_to`),
  KEY `assigned_by` (`assigned_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tasks`
--

INSERT INTO `tasks` (`id`, `title`, `description`, `assigned_to`, `assigned_by`, `due_date`, `status`, `priority`, `created_at`, `updated_at`) VALUES
(1, 'taskdemo 1', 'task demop for testing', 3, 1, '2025-10-31', 'completed', 'low', '2025-10-09 12:08:03', '2025-10-09 12:17:15'),
(2, 'task demo 2', 'this is task for demo', 4, 1, '2025-12-31', 'in_progress', 'medium', '2025-10-09 12:08:42', '2025-10-09 12:16:11'),
(3, 'task demo 3', 'this is task for testing', 5, 1, '2025-12-26', 'pending', 'high', '2025-10-09 12:09:22', '2025-10-09 12:09:22');

-- --------------------------------------------------------

--
-- Table structure for table `task_submissions`
--

CREATE TABLE IF NOT EXISTS `task_submissions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `task_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `submission_text` text DEFAULT NULL,
  `submission_file` varchar(255) DEFAULT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `task_id` (`task_id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `task_submissions`
--

INSERT INTO `task_submissions` (`id`, `task_id`, `user_id`, `submission_text`, `submission_file`, `submitted_at`) VALUES
(1, 1, 3, 'test task ', 'task_1_user_3_1760012105.sql', '2025-10-09 12:15:05'),
(2, 2, 4, 'test task', 'task_2_user_4_1760012171.sql', '2025-10-09 12:16:11'),
(3, 1, 3, 'test', 'task_1_user_3_1760013309.sql', '2025-10-09 12:35:09');

-- --------------------------------------------------------

--
-- Foreign Keys
--

ALTER TABLE `attendance`
  ADD CONSTRAINT `attendance_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `leave_applications`
  ADD CONSTRAINT `leave_applications_ibfk_1` FOREIGN KEY (`employee_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `leave_applications_ibfk_2` FOREIGN KEY (`leave_type_id`) REFERENCES `leave_types` (`id`) ON UPDATE CASCADE;

ALTER TABLE `salaries`
  ADD CONSTRAINT `salaries_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `salary_history`
  ADD CONSTRAINT `salary_history_ibfk_1` FOREIGN KEY (`salary_id`) REFERENCES `salaries` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `salary_history_ibfk_2` FOREIGN KEY (`changed_by`) REFERENCES `users` (`id`) ON UPDATE CASCADE;

ALTER TABLE `tasks`
  ADD CONSTRAINT `tasks_ibfk_1` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tasks_ibfk_2` FOREIGN KEY (`assigned_by`) REFERENCES `users` (`id`) ON UPDATE CASCADE;

ALTER TABLE `task_submissions`
  ADD CONSTRAINT `task_submissions_ibfk_1` FOREIGN KEY (`task_id`) REFERENCES `tasks` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `task_submissions_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;