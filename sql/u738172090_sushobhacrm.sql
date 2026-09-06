-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Sep 06, 2026 at 06:41 AM
-- Server version: 11.8.8-MariaDB-log
-- PHP Version: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `u738172090_sushobhacrm`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `module` varchar(50) DEFAULT NULL,
  `action` varchar(50) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `record_id` int(10) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `user_id`, `module`, `action`, `description`, `record_id`, `ip_address`, `user_agent`, `created_at`) VALUES
(1, 2, 'customers', 'create', 'Created customer TechVision Pvt Ltd', 1, '127.0.0.1', NULL, '2026-05-10 02:04:09'),
(2, 2, 'quotations', 'create', 'Created quotation QT0001 for TechVision', 1, '127.0.0.1', NULL, '2026-05-10 02:04:09'),
(3, 2, 'orders', 'create', 'Converted quotation to order ORD0001', 1, '127.0.0.1', NULL, '2026-05-10 02:04:09'),
(4, 2, 'invoices', 'create', 'Generated invoice INV0001', 1, '127.0.0.1', NULL, '2026-05-10 02:04:09'),
(5, NULL, 'prospects', 'create', 'Added new lead: Rohit Bansal', 1, '127.0.0.1', NULL, '2026-05-10 02:04:09'),
(6, 2, 'payments', 'create', 'Recorded payment from TechVision - Ôé╣1,35,700', 1, '127.0.0.1', NULL, '2026-05-10 02:04:09'),
(7, 2, 'auth', 'login', 'User logged in: admin@sushobha.com', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 02:19:01'),
(8, 2, 'auth', 'logout', 'User logged out: admin@sushobha.com', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 02:56:20'),
(9, 2, 'auth', 'login', 'User logged in: admin@sushobha.com', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 02:58:02'),
(10, 2, 'customers', 'create', 'Created customer: Test Customer', 11, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 02:59:07'),
(11, 2, 'auth', 'login', 'User logged in: admin@sushobha.com', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 11:03:08'),
(12, 2, 'auth', 'logout', 'User logged out: admin@sushobha.com', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 11:25:22'),
(13, 2, 'auth', 'login', 'User logged in: admin@sushobha.com', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 11:25:34'),
(14, 2, 'invoices', 'update', 'Updated invoice: INV0001', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 12:11:16'),
(15, 2, 'purchases', 'create', 'Created purchase order: PO-20260510-997', 4, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 12:16:40'),
(16, 2, 'auth', 'login', 'User logged in: admin@sushobha.com', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 12:35:07'),
(17, 2, 'tasks', 'update', 'Moved task \'Send Invoice Reminder\' to completed via Kanban', 4, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 12:51:57'),
(18, 2, 'tasks', 'update', 'Moved task \'Send Invoice Reminder\' to pending via Kanban', 4, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 12:51:59'),
(19, 2, 'tasks', 'update', 'Updated task: Order Cement', 7, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 12:52:14'),
(20, 2, 'auth', 'login', 'User logged in: admin@sushobha.com', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 13:46:56'),
(21, 2, 'auth', 'logout', 'User logged out: admin@sushobha.com', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 13:47:49'),
(22, 2, 'auth', 'login', 'User logged in: admin@sushobha.com', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 13:48:02'),
(23, 2, 'auth', 'logout', 'User logged out: admin@sushobha.com', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 13:50:45'),
(24, 2, 'auth', 'login', 'User logged in: admin@sushobha.com', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 13:51:51'),
(25, 2, 'auth', 'logout', 'User logged out: admin@sushobha.com', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 13:58:04'),
(26, 2, 'auth', 'login', 'User logged in: admin@sushobha.com', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 14:00:20'),
(27, 2, 'tasks', 'update', 'Moved task \'Prepare Q2 Sales Report\' to completed via Kanban', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 14:01:11'),
(28, 2, 'projects', 'create', 'Created project: Madhav Park', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 14:03:45'),
(29, 2, 'auth', 'logout', 'User logged out: admin@sushobha.com', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 14:50:10'),
(30, 2, 'auth', 'login', 'User logged in: admin@sushobha.com', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 15:03:43'),
(31, 2, 'auth', 'logout', 'User logged out: admin@sushobha.com', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 15:07:35'),
(32, 2, 'auth', 'login', 'User logged in: admin@sushobha.com', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 15:08:08'),
(33, 2, 'customers', 'create', 'Created customer via quick-add: Test Customer Quick Add', 12, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 15:08:49'),
(34, 2, 'auth', 'logout', 'User logged out: admin@sushobha.com', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 15:24:56'),
(35, 2, 'auth', 'login', 'User logged in: admin@sushobha.com', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 15:25:38'),
(36, 2, 'auth', 'login', 'User logged in: admin@sushobha.com', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 18:18:00'),
(37, 2, 'projects', 'create', 'Created project: PRJ-202605-636', 3, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 18:27:46'),
(38, 2, 'auth', 'logout', 'User logged out: admin@sushobha.com', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 18:40:39'),
(39, 2, 'auth', 'login', 'User logged in: admin@sushobha.com', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 18:40:43'),
(40, 2, 'projects', 'update', 'Updated project: PRJ-202605-636', 3, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 18:41:34'),
(41, 2, 'projects', 'create', 'Created project: PRJ-202605-519', 4, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 18:47:44'),
(42, 2, 'projects', 'update', 'Updated project: PRJ-202605-519', 4, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 18:53:51'),
(43, 2, 'projects', 'update', 'Updated project: PRJ-202605-519', 4, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 18:58:38'),
(44, 2, 'auth', 'login', 'User logged in: admin@sushobha.com', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 19:45:37'),
(45, 2, 'auth', 'logout', 'User logged out: admin@sushobha.com', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 20:36:00'),
(46, 2, 'auth', 'login', 'User logged in: admin@sushobha.com', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 20:36:02'),
(47, 2, 'auth', 'logout', 'User logged out: admin@sushobha.com', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 20:40:35'),
(48, 2, 'auth', 'login', 'User logged in: admin@sushobha.com', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 20:40:37'),
(49, 2, 'auth', 'login', 'User logged in: admin@sushobha.com', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 20:56:43'),
(50, 2, 'auth', 'logout', 'User logged out: admin@sushobha.com', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 21:01:06'),
(51, 2, 'auth', 'login', 'User logged in: admin@sushobha.com', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 21:01:08'),
(52, 2, 'employees', 'update', 'Updated employee: Ravi Kumar', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 21:01:29'),
(53, 2, 'auth', 'logout', 'User logged out: admin@sushobha.com', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 21:06:56'),
(54, 2, 'auth', 'login', 'User logged in: admin@sushobha.com', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 21:21:24'),
(55, 2, 'employees', 'update', 'Updated employee: Ravikaant Parmar', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 21:25:25'),
(56, 2, 'employees', 'update', 'Updated employee: Ravikaant Parmar', 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 21:26:35'),
(57, 2, 'employees', 'update', 'Updated employee: Parvez Hashmi', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 21:27:08'),
(58, 2, 'employees', 'update', 'Updated employee: Girish Kumar Solanki', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 21:28:22'),
(59, 2, 'employees', 'update', 'Updated employee: Ranjit Srivastav', 3, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 21:29:14'),
(60, 2, 'employees', 'update', 'Updated employee: Nehaal Kinariwala', 4, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 21:30:16'),
(61, 2, 'employees', 'update', 'Updated employee: Ravikaant Parmar', 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 21:33:35'),
(62, 2, 'employees', 'update', 'Updated employee: Parvez Hashmi', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 21:33:47'),
(63, 2, 'employees', 'update', 'Updated employee: Girish Kumar Solanki', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 21:34:29'),
(64, 2, 'employees', 'update', 'Updated employee: Neeraj Sharma', 4, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 21:35:29'),
(65, 2, 'auth', 'logout', 'User logged out: admin@sushobha.com', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 21:41:29'),
(66, 2, 'auth', 'login', 'User logged in: admin@sushobha.com', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 21:41:31'),
(67, 2, 'settings', 'backup', 'Database backup created: db_backup_2026-05-10_214152.sql', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 21:41:53'),
(68, 2, 'settings', 'backup', 'Program files backup created: files_backup_2026-05-10_214155.zip', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 21:41:55'),
(69, 2, 'settings', 'backup', 'Database backup created: db_backup_2026-05-10_214207.sql', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 21:42:07'),
(70, 2, 'settings', 'backup', 'Program files backup created: files_backup_2026-05-10_214209.zip', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 21:42:09'),
(71, 2, 'settings', 'backup', 'Full system backup created: 2026-05-10_214423', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 21:44:23'),
(72, 2, 'settings', 'backup', 'Full system backup created: 2026-05-10_214446', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 21:44:46'),
(73, 2, 'settings', 'backup', 'Full system backup created: 2026-05-10_214639', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 21:46:39'),
(74, 2, 'settings', 'backup', 'Full system backup created: 2026-05-10_214654', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 21:46:54'),
(75, 2, 'settings', 'backup', 'Full system backup created: 2026-05-10_214935', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 21:49:35'),
(76, 2, 'settings', 'backup', 'Full system backup created: 2026-05-10_215329', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 21:53:29'),
(77, 2, 'employees', 'update', 'Updated employee: Parvez Hashmi', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 22:02:23'),
(78, 2, 'employees', 'update', 'Updated employee: Girish Kumar Solanki', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 22:02:52'),
(79, 2, 'employees', 'update', 'Updated employee: Ranjit Srivastav', 3, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 22:03:08'),
(80, 2, 'employees', 'update', 'Updated employee: Ravikaant Parmar', 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 22:03:18'),
(81, 2, 'settings', 'backup', 'Full system backup created: 2026-05-10_220349', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 22:03:49'),
(82, 2, 'auth', 'logout', 'User logged out: admin@sushobha.com', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 22:12:55'),
(83, 2, 'auth', 'login', 'User logged in: admin@sushobha.com', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 22:12:57'),
(84, 2, 'auth', 'logout', 'User logged out: admin@sushobha.com', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 22:13:12'),
(85, 2, 'auth', 'login', 'User logged in: admin@sushobha.com', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 22:13:33'),
(86, 2, 'auth', 'logout', 'User logged out: admin@sushobha.com', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 22:17:46'),
(87, 2, 'auth', 'login', 'User logged in: admin@sushobha.com', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 22:17:49'),
(88, 2, 'auth', 'logout', 'User logged out: admin@sushobha.com', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 22:20:30'),
(89, 2, 'auth', 'login', 'User logged in: admin@sushobha.com', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 22:20:39'),
(90, 2, 'auth', 'logout', 'User logged out: admin@sushobha.com', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 22:25:57'),
(91, 2, 'auth', 'login', 'User logged in: admin@sushobha.com', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-10 22:44:36'),
(92, 2, 'auth', 'update', 'User changed their password', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-10 22:45:43'),
(93, 2, 'settings', 'create', 'Added user: parvez@sushobha.com', 6, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-10 22:54:56'),
(94, 2, 'settings', 'create', 'Added user: ravikaant@sushobha.com', 7, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-10 22:55:58'),
(95, 2, 'settings', 'delete', 'Deleted user ID: 4', 4, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-10 22:56:05'),
(96, 2, 'settings', 'delete', 'Deleted user ID: 3', 3, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-10 22:56:28'),
(97, 2, 'settings', 'delete', 'Deleted user ID: 1', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-10 22:56:49'),
(98, 2, 'settings', 'delete', 'Deleted user ID: 5', 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-10 22:56:52'),
(99, 2, 'settings', 'create', 'Added user: girish@sushobha.com', 8, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-10 22:57:29'),
(100, 2, 'settings', 'create', 'Added user: ranjit@sushobha.com', 9, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-10 22:58:11'),
(101, 2, 'settings', 'create', 'Added user: neeraj@sushobha.com', 10, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-10 22:58:44'),
(102, 2, 'settings', 'update', 'Reset password for user ID: 7', 7, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-10 22:58:59'),
(103, 2, 'auth', 'logout', 'User logged out: admin@sushobha.com', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-10 22:59:04'),
(104, 7, 'auth', 'login', 'User logged in: ravikaant@sushobha.com', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-10 22:59:19'),
(105, 7, 'auth', 'logout', 'User logged out: ravikaant@sushobha.com', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-10 22:59:52'),
(106, 8, 'auth', 'login', 'User logged in: girish@sushobha.com', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-10 23:00:02'),
(107, 8, 'auth', 'logout', 'User logged out: girish@sushobha.com', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-10 23:00:43'),
(108, 6, 'auth', 'login', 'User logged in: parvez@sushobha.com', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 23:01:41'),
(109, 6, 'auth', 'logout', 'User logged out: parvez@sushobha.com', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 23:01:53'),
(110, 6, 'auth', 'login', 'User logged in: parvez@sushobha.com', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 23:10:54'),
(111, 6, 'auth', 'logout', 'User logged out: parvez@sushobha.com', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 23:11:08'),
(112, 6, 'auth', 'login', 'User logged in: parvez@sushobha.com', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 23:13:11'),
(113, 6, 'auth', 'logout', 'User logged out: parvez@sushobha.com', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 23:13:32'),
(114, 6, 'auth', 'login', 'User logged in: parvez@sushobha.com', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 23:16:32'),
(115, 6, 'auth', 'logout', 'User logged out: parvez@sushobha.com', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 23:16:39'),
(116, 6, 'auth', 'login', 'User logged in: parvez@sushobha.com', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 23:17:31'),
(117, 6, 'auth', 'logout', 'User logged out: parvez@sushobha.com', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 23:17:40'),
(118, 6, 'auth', 'login', 'User logged in: parvez@sushobha.com', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 23:26:55'),
(119, 6, 'auth', 'logout', 'User logged out: parvez@sushobha.com', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 23:32:42'),
(120, 6, 'auth', 'login', 'User logged in: parvez@sushobha.com', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 23:33:26'),
(121, 6, 'settings', 'backup', 'Full system backup created: 2026-05-10_233334', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-10 23:33:34');

-- --------------------------------------------------------

--
-- Table structure for table `announcements`
--

CREATE TABLE `announcements` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `category` enum('Management Note','Announcement','Policy Update','Target Reminder','Operational Alert') NOT NULL,
  `priority` enum('Low','Medium','High') DEFAULT 'Low',
  `is_active` tinyint(1) DEFAULT 1,
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `announcements`
--

INSERT INTO `announcements` (`id`, `title`, `content`, `category`, `priority`, `is_active`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 'Congratulations', 'We are pleased to announce that our organization is now digitally equipped with advanced operational and management tools designed to improve productivity, communication, workflow tracking, and overall efficiency across all departments. These systems have been implemented to streamline our daily operations, enhance transparency, reduce manual processes, and ensure better coordination within teams.\r\n\r\nAll employees are requested to actively adopt and utilize the application to its fullest potential in their day-to-day activities. Proper usage of the platform will help maintain accurate records, improve response time, enable effective collaboration, and support organizational growth through a more structured and technology-driven approach.\r\n\r\nWe encourage everyone to adhere to the digital processes and ensure timely updates, task management, reporting, and communication through the system. Your cooperation and commitment toward embracing this digital transformation will contribute significantly to operational excellence and the long-term success of the organization.', 'Management Note', 'High', 1, 2, '2026-05-10 20:40:27', '2026-05-10 20:40:27');

-- --------------------------------------------------------

--
-- Table structure for table `announcement_comments`
--

CREATE TABLE `announcement_comments` (
  `id` int(10) UNSIGNED NOT NULL,
  `announcement_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `comment` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

CREATE TABLE `attendance` (
  `id` int(10) UNSIGNED NOT NULL,
  `employee_id` int(10) UNSIGNED NOT NULL,
  `date` date NOT NULL,
  `status` enum('present','absent','half_day','leave','holiday') DEFAULT 'present',
  `check_in` time DEFAULT NULL,
  `check_out` time DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `attendance`
--

INSERT INTO `attendance` (`id`, `employee_id`, `date`, `status`, `check_in`, `check_out`, `notes`, `created_at`) VALUES
(1, 1, '2026-05-09', 'present', '09:02:00', '18:10:00', NULL, '2026-05-10 02:04:09'),
(2, 2, '2026-05-09', 'present', '09:15:00', '18:05:00', NULL, '2026-05-10 02:04:09'),
(3, 3, '2026-05-09', 'present', '09:30:00', '18:00:00', NULL, '2026-05-10 02:04:09'),
(4, 4, '2026-05-09', 'leave', NULL, NULL, NULL, '2026-05-10 02:04:09'),
(5, 5, '2026-05-09', 'present', '09:05:00', '18:20:00', NULL, '2026-05-10 02:04:09'),
(6, 1, '2026-05-08', 'present', '09:00:00', '18:00:00', NULL, '2026-05-10 02:04:09'),
(7, 2, '2026-05-08', 'half_day', '09:00:00', '13:00:00', NULL, '2026-05-10 02:04:09'),
(8, 3, '2026-05-08', 'present', '09:10:00', '18:05:00', NULL, '2026-05-10 02:04:09'),
(9, 4, '2026-05-08', 'present', '09:00:00', '18:00:00', NULL, '2026-05-10 02:04:09'),
(10, 5, '2026-05-08', 'absent', NULL, NULL, NULL, '2026-05-10 02:04:09');

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` int(10) UNSIGNED NOT NULL,
  `customer_code` varchar(20) DEFAULT NULL,
  `name` varchar(150) NOT NULL,
  `company` varchar(150) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `alt_phone` varchar(20) DEFAULT NULL,
  `whatsapp_number` varchar(20) DEFAULT NULL,
  `gst_number` varchar(20) DEFAULT NULL,
  `pan_number` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL,
  `pincode` varchar(10) DEFAULT NULL,
  `country` varchar(100) DEFAULT 'India',
  `customer_type` enum('Dealer','Distributor','Architect','Interior Designer','Builder','Contractor','Retail Customer','Corporate Client','Vendor/Supplier','Channel Partner') DEFAULT 'Retail Customer',
  `business_category` enum('Residential','Commercial','Hospitality','Retail','Industrial') DEFAULT 'Residential',
  `industry_type` enum('Construction','Interior Design','Real Estate','Furniture','Luxury Products','Architecture Firm') DEFAULT 'Real Estate',
  `preferred_communication` enum('Call','WhatsApp','Email','Meeting') DEFAULT 'Call',
  `credit_limit` decimal(12,2) DEFAULT 0.00,
  `outstanding_balance` decimal(12,2) DEFAULT 0.00,
  `notes` text DEFAULT NULL,
  `status` enum('Prospect','Active','Inactive','Lost','Blacklisted') DEFAULT 'Active',
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `customer_code`, `name`, `company`, `email`, `website`, `phone`, `alt_phone`, `whatsapp_number`, `gst_number`, `pan_number`, `address`, `city`, `state`, `pincode`, `country`, `customer_type`, `business_category`, `industry_type`, `preferred_communication`, `credit_limit`, `outstanding_balance`, `notes`, `status`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 'CUST0001', 'Arjun Mehta', 'TechVision Pvt Ltd', 'arjun@techvision.in', NULL, '9876543210', NULL, NULL, '27AABCT1332L1ZY', NULL, '101 Tech Park, Andheri East', 'Mumbai', 'Maharashtra', '400069', 'India', 'Retail Customer', 'Residential', 'Real Estate', 'Call', 0.00, 0.00, NULL, 'Active', 2, '2026-05-10 02:04:09', '2026-05-10 02:52:49'),
(2, 'CUST0002', 'Sneha Patel', 'Global Traders', 'sneha@globaltraders.com', NULL, '9876500001', NULL, NULL, '24AAACP1234F1ZE', NULL, '34 Commerce St, Navrangpura', 'Ahmedabad', 'Gujarat', '380009', 'India', 'Retail Customer', 'Residential', 'Real Estate', 'Call', 0.00, 0.00, NULL, 'Active', 2, '2026-05-10 02:04:09', '2026-05-10 02:52:49'),
(3, 'CUST0003', 'Vikram Singh', 'Horizon Industries', 'vikram@horizon.co.in', NULL, '9988776655', NULL, NULL, '07AAACH1234A1ZQ', NULL, '45 Industrial Area, Phase II', 'Delhi', 'Delhi', '110020', 'India', 'Retail Customer', 'Residential', 'Real Estate', 'Call', 0.00, 0.00, NULL, 'Active', NULL, '2026-05-10 02:04:09', '2026-05-10 02:52:49'),
(4, 'CUST0004', 'Deepika Rao', 'SunRise Exports', 'deepika@sunrise.com', NULL, '8877665544', NULL, NULL, '29AABCS1234A1ZP', NULL, '78 Export Zone, Whitefield', 'Bengaluru', 'Karnataka', '560066', 'India', 'Retail Customer', 'Residential', 'Real Estate', 'Call', 0.00, 0.00, NULL, 'Active', NULL, '2026-05-10 02:04:09', '2026-05-10 02:52:49'),
(5, 'CUST0005', 'Rahul Joshi', 'PinPoint Solutions', 'rahul@pinpoint.in', NULL, '7766554433', NULL, NULL, '06AABCP1234F1ZA', NULL, '12 Cyber Hub, Gurgaon', 'Gurugram', 'Haryana', '122002', 'India', 'Retail Customer', 'Residential', 'Real Estate', 'Call', 0.00, 0.00, NULL, 'Active', 2, '2026-05-10 02:04:09', '2026-05-10 02:52:49'),
(6, 'CUST0006', 'Pooja Nair', 'Coastal Enterprises', 'pooja@coastal.com', NULL, '9900112233', NULL, NULL, '32AAACF1234G1ZK', NULL, '56 Marine Drive', 'Kochi', 'Kerala', '682001', 'India', 'Retail Customer', 'Residential', 'Real Estate', 'Call', 0.00, 0.00, NULL, 'Active', NULL, '2026-05-10 02:04:09', '2026-05-10 02:52:49'),
(7, 'CUST0007', 'Suresh Iyer', 'BrightFuture Edu', 'suresh@brightfuture.org', NULL, '8800990011', NULL, NULL, '33AAABF1234H1ZR', NULL, '90 College Road', 'Chennai', 'Tamil Nadu', '600006', 'India', 'Retail Customer', 'Residential', 'Real Estate', 'Call', 0.00, 0.00, NULL, 'Active', 2, '2026-05-10 02:04:09', '2026-05-10 02:52:49'),
(8, 'CUST0008', 'Kavya Sharma', 'NexGen Retail', 'kavya@nexgen.com', NULL, '7700889900', NULL, NULL, '08AABHM1234J1ZA', NULL, '23 MG Road', 'Pune', 'Maharashtra', '411001', 'India', 'Retail Customer', 'Residential', 'Real Estate', 'Call', 0.00, 0.00, NULL, 'Active', NULL, '2026-05-10 02:04:09', '2026-05-10 02:52:49'),
(9, 'CUST0009', 'Arun Kumar', 'Delta Constructions', 'arun@delta.in', NULL, '9988001122', NULL, NULL, '36AAADM1234K1ZP', NULL, '55 Ring Road', 'Hyderabad', 'Telangana', '500032', 'India', 'Retail Customer', 'Residential', 'Real Estate', 'Call', 0.00, 0.00, NULL, 'Active', 2, '2026-05-10 02:04:09', '2026-05-10 02:52:49'),
(10, 'CUST0010', 'Meena Krishnan', 'Apex Pharma', 'meena@apexpharma.com', NULL, '8811223344', NULL, NULL, '21AAACG1234L1ZX', NULL, '88 Pharma Park, MIDC', 'Pune', 'Maharashtra', '411018', 'India', 'Retail Customer', 'Residential', 'Real Estate', 'Call', 0.00, 0.00, NULL, 'Active', NULL, '2026-05-10 02:04:09', '2026-05-10 02:52:49'),
(11, 'CUST0011', 'Test Customer', 'Test Corp', 'test@test.com', NULL, '1234567890', NULL, NULL, '', '', '', '', '', '', 'India', 'Dealer', 'Commercial', 'Construction', 'WhatsApp', 0.00, 0.00, '', 'Prospect', 2, '2026-05-10 02:59:07', '2026-05-10 02:59:07'),
(12, 'CUST0012', 'Test Customer Quick Add', '', NULL, NULL, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', 'Retail Customer', 'Residential', 'Real Estate', 'Call', 0.00, 0.00, NULL, 'Active', 2, '2026-05-10 15:08:49', '2026-05-10 15:08:49');

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

CREATE TABLE `employees` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `emp_code` varchar(20) DEFAULT NULL,
  `name` varchar(150) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `department` varchar(100) DEFAULT NULL,
  `designation` varchar(100) DEFAULT NULL,
  `join_date` date DEFAULT NULL,
  `salary` decimal(12,2) DEFAULT 0.00,
  `salary_type` enum('monthly','weekly','daily','hourly') DEFAULT 'monthly',
  `address` text DEFAULT NULL,
  `emergency_contact` varchar(100) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `bank_name` varchar(100) DEFAULT NULL,
  `bank_account` varchar(30) DEFAULT NULL,
  `bank_ifsc` varchar(15) DEFAULT NULL,
  `status` enum('active','inactive','terminated') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `access_rights` varchar(255) DEFAULT '["Read"]',
  `role_id` int(11) DEFAULT 5
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `employees`
--

INSERT INTO `employees` (`id`, `user_id`, `emp_code`, `name`, `email`, `phone`, `department`, `designation`, `join_date`, `salary`, `salary_type`, `address`, `emergency_contact`, `photo`, `bank_name`, `bank_account`, `bank_ifsc`, `status`, `created_at`, `updated_at`, `access_rights`, `role_id`) VALUES
(1, 2, 'EMP0001', 'Parvez Hashmi', 'parvez@sushobha.com', '+91 9898549909', 'Management', 'Sales', '2026-01-01', 100000.00, 'monthly', '', NULL, NULL, NULL, NULL, NULL, 'active', '2026-05-10 02:04:09', '2026-05-10 22:02:23', '[\"Read\",\"Write\",\"Modify\",\"View\",\"Approve\"]', 2),
(2, NULL, 'EMP0002', 'Girish Kumar Solanki', 'girish@sushobha.com', '', 'Sales', 'Sales - Domestic', '2026-06-01', 100000.00, 'monthly', '', NULL, NULL, NULL, NULL, NULL, 'active', '2026-05-10 02:04:09', '2026-05-10 22:02:52', '[\"Read\",\"Write\",\"Modify\",\"View\"]', 3),
(3, NULL, 'EMP0003', 'Ranjit Srivastav', 'rks@sushobha.com', '', 'Sales', 'Dealer Network Mgmt', '2026-01-15', 100000.00, 'monthly', '', NULL, NULL, NULL, NULL, NULL, 'active', '2026-05-10 02:04:09', '2026-05-10 22:03:08', '[\"Read\",\"Write\",\"Modify\",\"View\"]', 3),
(4, NULL, 'EMP0004', 'Neeraj Sharma', 'neeraj@sushobha.com', '', 'Partnere', 'Wooden Partner', '2026-07-01', 100000.00, 'monthly', '', NULL, NULL, NULL, NULL, NULL, 'active', '2026-05-10 02:04:09', '2026-05-10 21:35:29', '[\"Read\",\"Write\"]', 5),
(5, NULL, 'EMP0005', 'Ravikaant Parmar', 'kiran@sushobha.com', '+91 9898549909', 'Sales', 'IT Marketing support', '2026-01-01', 100000.00, 'monthly', '', NULL, NULL, NULL, NULL, NULL, 'active', '2026-05-10 02:04:09', '2026-05-10 22:03:18', '[\"Read\",\"Write\",\"Modify\",\"Delete\",\"View\",\"Approve\"]', 1);

-- --------------------------------------------------------

--
-- Table structure for table `expenses`
--

CREATE TABLE `expenses` (
  `id` int(10) UNSIGNED NOT NULL,
  `category_id` int(10) UNSIGNED DEFAULT NULL,
  `title` varchar(200) NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `expense_date` date NOT NULL,
  `payment_method` enum('cash','bank_transfer','card','cheque','other') DEFAULT 'cash',
  `reference` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `attachment` varchar(255) DEFAULT NULL,
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `expenses`
--

INSERT INTO `expenses` (`id`, `category_id`, `title`, `amount`, `expense_date`, `payment_method`, `reference`, `description`, `attachment`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 1, 'Office Rent - April 2026', 25000.00, '2026-04-01', 'bank_transfer', NULL, 'Monthly office rent', NULL, 2, '2026-05-10 02:04:09', '2026-05-10 02:04:09'),
(2, 3, 'Electricity Bill - April', 3500.00, '2026-04-05', 'bank_transfer', NULL, 'Electricity charges', NULL, 2, '2026-05-10 02:04:09', '2026-05-10 02:04:09'),
(3, 4, 'Team Dinner - Client Visit', 4200.00, '2026-04-10', 'card', NULL, 'Team dinner after client demo', NULL, NULL, '2026-05-10 02:04:09', '2026-05-10 02:04:09'),
(4, 5, 'Google Ads Campaign', 15000.00, '2026-04-01', 'card', NULL, 'April digital marketing budget', NULL, 2, '2026-05-10 02:04:09', '2026-05-10 02:04:09'),
(5, 6, 'Adobe Creative Cloud', 3540.00, '2026-04-01', 'card', NULL, 'Annual subscription / 12', NULL, 2, '2026-05-10 02:04:09', '2026-05-10 02:04:09'),
(6, 7, 'Printer Ink & Toner', 1800.00, '2026-04-15', 'cash', NULL, 'Office supplies', NULL, NULL, '2026-05-10 02:04:09', '2026-05-10 02:04:09'),
(7, 1, 'Office Rent - May 2026', 25000.00, '2026-05-01', 'bank_transfer', NULL, 'Monthly office rent', NULL, 2, '2026-05-10 02:04:09', '2026-05-10 02:04:09'),
(8, 3, 'Internet Bill - April', 1200.00, '2026-04-01', 'bank_transfer', NULL, 'Broadband charges', NULL, 2, '2026-05-10 02:04:09', '2026-05-10 02:04:09'),
(9, 4, 'Fuel Reimbursement', 2500.00, '2026-04-20', 'cash', NULL, 'Sales team travel', NULL, NULL, '2026-05-10 02:04:09', '2026-05-10 02:04:09'),
(10, 8, 'Miscellaneous Expenses', 800.00, '2026-04-25', 'cash', NULL, 'Petty cash expenses', NULL, 2, '2026-05-10 02:04:09', '2026-05-10 02:04:09');

-- --------------------------------------------------------

--
-- Table structure for table `expense_categories`
--

CREATE TABLE `expense_categories` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `expense_categories`
--

INSERT INTO `expense_categories` (`id`, `name`, `description`, `created_at`) VALUES
(1, 'Office Rent', NULL, '2026-05-10 02:04:09'),
(2, 'Salaries', NULL, '2026-05-10 02:04:09'),
(3, 'Utilities', NULL, '2026-05-10 02:04:09'),
(4, 'Travel & Conveyance', NULL, '2026-05-10 02:04:09'),
(5, 'Marketing & Advertising', NULL, '2026-05-10 02:04:09'),
(6, 'Software Subscriptions', NULL, '2026-05-10 02:04:09'),
(7, 'Office Supplies', NULL, '2026-05-10 02:04:09'),
(8, 'Miscellaneous', NULL, '2026-05-10 02:04:09');

-- --------------------------------------------------------

--
-- Table structure for table `invoices`
--

CREATE TABLE `invoices` (
  `id` int(10) UNSIGNED NOT NULL,
  `invoice_number` varchar(30) NOT NULL,
  `order_id` int(10) UNSIGNED DEFAULT NULL,
  `customer_id` int(10) UNSIGNED NOT NULL,
  `status` enum('draft','sent','paid','partial','overdue','cancelled') DEFAULT 'draft',
  `issued_date` date NOT NULL,
  `due_date` date DEFAULT NULL,
  `subtotal` decimal(12,2) DEFAULT 0.00,
  `discount_amount` decimal(12,2) DEFAULT 0.00,
  `discount_type` enum('fixed','percent') DEFAULT 'fixed',
  `discount_value` decimal(12,2) DEFAULT 0.00,
  `tax_amount` decimal(12,2) DEFAULT 0.00,
  `total` decimal(12,2) DEFAULT 0.00,
  `paid_amount` decimal(12,2) DEFAULT 0.00,
  `balance_due` decimal(12,2) DEFAULT 0.00,
  `notes` text DEFAULT NULL,
  `terms` text DEFAULT NULL,
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `invoices`
--

INSERT INTO `invoices` (`id`, `invoice_number`, `order_id`, `customer_id`, `status`, `issued_date`, `due_date`, `subtotal`, `discount_amount`, `discount_type`, `discount_value`, `tax_amount`, `total`, `paid_amount`, `balance_due`, `notes`, `terms`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 'INV0001', 1, 5, 'partial', '2026-04-01', '2026-04-30', 163000.00, 0.00, 'fixed', 0.00, 29340.00, 192340.00, 135700.00, 56640.00, '', '1. Payment is due within 7 days.\r\n2. Please include invoice number on your check.', 2, '2026-05-10 02:04:09', '2026-05-10 12:11:16'),
(2, 'INV0002', 2, 1, 'partial', '2026-04-10', '2026-05-10', 128250.00, 0.00, 'fixed', 0.00, 23085.00, 151335.00, 75000.00, 76335.00, NULL, '1. Payment is due within 7 days.\n2. Please include invoice number on your check.', 2, '2026-05-10 02:04:09', '2026-05-10 12:03:32'),
(3, 'INV0003', 3, 7, 'sent', '2026-04-20', '2026-05-20', 35000.00, 0.00, 'fixed', 0.00, 6300.00, 41300.00, 0.00, 41300.00, NULL, '1. Payment is due within 7 days.\n2. Please include invoice number on your check.', NULL, '2026-05-10 02:04:09', '2026-05-10 12:03:32'),
(4, 'INV0004', 4, 9, 'paid', '2026-03-15', '2026-04-15', 58000.00, 0.00, 'fixed', 0.00, 10440.00, 68440.00, 68440.00, 0.00, NULL, '1. Payment is due within 7 days.\n2. Please include invoice number on your check.', NULL, '2026-05-10 02:04:09', '2026-05-10 12:03:32'),
(5, 'INV0005', 5, 3, 'partial', '2026-04-25', '2026-05-25', 120000.00, 0.00, 'fixed', 0.00, 21600.00, 141600.00, 50000.00, 91600.00, NULL, '1. Payment is due within 7 days.\n2. Please include invoice number on your check.', 2, '2026-05-10 02:04:09', '2026-05-10 12:03:32');

-- --------------------------------------------------------

--
-- Table structure for table `invoice_items`
--

CREATE TABLE `invoice_items` (
  `id` int(10) UNSIGNED NOT NULL,
  `invoice_id` int(10) UNSIGNED NOT NULL,
  `product_id` int(10) UNSIGNED DEFAULT NULL,
  `description` varchar(250) NOT NULL,
  `qty` decimal(10,2) NOT NULL DEFAULT 1.00,
  `unit` varchar(30) DEFAULT 'Nos',
  `unit_price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `tax_rate` decimal(5,2) DEFAULT 0.00,
  `tax_amount` decimal(12,2) DEFAULT 0.00,
  `discount` decimal(12,2) DEFAULT 0.00,
  `line_total` decimal(12,2) NOT NULL DEFAULT 0.00,
  `sort_order` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `invoice_items`
--

INSERT INTO `invoice_items` (`id`, `invoice_id`, `product_id`, `description`, `qty`, `unit`, `unit_price`, `tax_rate`, `tax_amount`, `discount`, `line_total`, `sort_order`) VALUES
(4, 2, NULL, 'Office Space Planning', 3.00, 'Days', 12000.00, 18.00, 6480.00, 0.00, 36000.00, 0),
(5, 2, NULL, 'Premium Office Furniture', 1.00, 'Set', 65000.00, 18.00, 11700.00, 0.00, 65000.00, 1),
(6, 2, NULL, 'Lighting & Electrical Work', 1.00, 'Job', 27250.00, 18.00, 4905.00, 0.00, 27250.00, 2),
(7, 3, NULL, 'Classroom Furniture', 10.00, 'Sets', 2500.00, 18.00, 4500.00, 0.00, 25000.00, 0),
(8, 3, NULL, 'Whiteboard & Display Setup', 2.00, 'Nos', 7500.00, 18.00, 2700.00, 0.00, 15000.00, 1),
(9, 4, NULL, 'Site Inspection & Consulting', 4.00, 'Days', 5000.00, 18.00, 3600.00, 0.00, 20000.00, 0),
(10, 4, NULL, 'Construction Planning & Drawings', 1.00, 'Job', 38000.00, 18.00, 6840.00, 0.00, 38000.00, 1),
(11, 5, NULL, 'Residential Interior Design', 1.00, 'Job', 75000.00, 18.00, 13500.00, 0.00, 75000.00, 0),
(12, 5, NULL, 'Premium Décor Items', 1.00, 'Set', 30000.00, 18.00, 5400.00, 0.00, 30000.00, 1),
(13, 5, NULL, 'Installation & Setup', 1.00, 'Job', 15000.00, 18.00, 2700.00, 0.00, 15000.00, 2),
(14, 1, 8, 'Annual Maintenance Contract', 5.00, 'Year', 18000.00, 18.00, 16200.00, 0.00, 90000.00, 0),
(15, 1, 1, 'CRM Software License', 1.00, 'License', 15000.00, 18.00, 2700.00, 0.00, 15000.00, 1),
(16, 1, 3, 'Dell Laptop i5', 1.00, 'Nos', 58000.00, 18.00, 10440.00, 0.00, 58000.00, 2);

-- --------------------------------------------------------

--
-- Table structure for table `notes`
--

CREATE TABLE `notes` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `module` varchar(50) NOT NULL,
  `record_id` int(10) UNSIGNED NOT NULL,
  `note` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `title` varchar(200) NOT NULL,
  `message` text DEFAULT NULL,
  `type` enum('info','success','warning','danger') DEFAULT 'info',
  `link` varchar(255) DEFAULT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `type`, `link`, `is_read`, `created_at`) VALUES
(1, 2, 'New Lead Assigned', 'Rohit Bansal from StartUp Hub has been assigned to you', 'info', '/modules/prospects/view.php?id=1', 0, '2026-05-10 02:04:09'),
(2, 2, 'Invoice Overdue', 'Invoice INV0002 for TechVision is overdue by 10 days', 'warning', '/modules/invoices/view.php?id=2', 0, '2026-05-10 02:04:09'),
(3, 2, 'Payment Received', 'Payment of Ôé╣75,000 received from TechVision Pvt Ltd', 'success', '/modules/payments/', 0, '2026-05-10 02:04:09'),
(5, 2, 'Low Stock Alert', 'Dell Laptop i5 stock is below minimum level', 'warning', '/modules/products/', 0, '2026-05-10 02:04:09');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(10) UNSIGNED NOT NULL,
  `order_number` varchar(30) NOT NULL,
  `quotation_id` int(10) UNSIGNED DEFAULT NULL,
  `customer_id` int(10) UNSIGNED NOT NULL,
  `status` enum('pending','processing','shipped','delivered','cancelled') DEFAULT 'pending',
  `delivery_date` date DEFAULT NULL,
  `payment_status` enum('unpaid','partial','paid') DEFAULT 'unpaid',
  `subtotal` decimal(12,2) DEFAULT 0.00,
  `discount_type` enum('fixed','percent') DEFAULT 'fixed',
  `discount_value` decimal(10,2) DEFAULT 0.00,
  `discount_amount` decimal(12,2) DEFAULT 0.00,
  `tax_amount` decimal(12,2) DEFAULT 0.00,
  `shipping_charges` decimal(10,2) DEFAULT 0.00,
  `total` decimal(12,2) DEFAULT 0.00,
  `paid_amount` decimal(12,2) DEFAULT 0.00,
  `notes` text DEFAULT NULL,
  `terms` text DEFAULT NULL,
  `shipping_address` text DEFAULT NULL,
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `order_number`, `quotation_id`, `customer_id`, `status`, `delivery_date`, `payment_status`, `subtotal`, `discount_type`, `discount_value`, `discount_amount`, `tax_amount`, `shipping_charges`, `total`, `paid_amount`, `notes`, `terms`, `shipping_address`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 'ORD0001', 5, 5, 'delivered', NULL, 'paid', 115000.00, 'fixed', 0.00, 0.00, 20700.00, 0.00, 135700.00, 135700.00, NULL, '1. Delivery subject to stock availability.\n2. Payment: 100% advance.', NULL, 2, '2026-05-10 02:04:09', '2026-05-10 12:03:32'),
(2, 'ORD0002', 1, 1, 'processing', NULL, 'partial', 128250.00, 'fixed', 0.00, 0.00, 23085.00, 0.00, 151335.00, 75000.00, NULL, '1. Delivery subject to stock availability.\n2. Payment: 100% advance.', NULL, 2, '2026-05-10 02:04:09', '2026-05-10 12:03:32'),
(3, 'ORD0003', NULL, 7, 'pending', NULL, 'unpaid', 35000.00, 'fixed', 0.00, 0.00, 6300.00, 0.00, 41300.00, 0.00, NULL, '1. Delivery subject to stock availability.\n2. Payment: 100% advance.', NULL, NULL, '2026-05-10 02:04:09', '2026-05-10 12:03:32'),
(4, 'ORD0004', NULL, 9, 'delivered', NULL, 'paid', 58000.00, 'fixed', 0.00, 0.00, 10440.00, 0.00, 68440.00, 68440.00, NULL, '1. Delivery subject to stock availability.\n2. Payment: 100% advance.', NULL, NULL, '2026-05-10 02:04:09', '2026-05-10 12:03:32'),
(5, 'ORD0005', NULL, 3, 'processing', NULL, 'partial', 120000.00, 'fixed', 0.00, 0.00, 21600.00, 0.00, 141600.00, 50000.00, NULL, '1. Delivery subject to stock availability.\n2. Payment: 100% advance.', NULL, 2, '2026-05-10 02:04:09', '2026-05-10 12:03:32');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(10) UNSIGNED NOT NULL,
  `order_id` int(10) UNSIGNED NOT NULL,
  `product_id` int(10) UNSIGNED DEFAULT NULL,
  `description` varchar(250) NOT NULL,
  `qty` decimal(10,2) NOT NULL DEFAULT 1.00,
  `unit` varchar(30) DEFAULT 'Nos',
  `unit_price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `tax_rate` decimal(5,2) DEFAULT 0.00,
  `tax_amount` decimal(12,2) DEFAULT 0.00,
  `line_total` decimal(12,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `description`, `qty`, `unit`, `unit_price`, `tax_rate`, `tax_amount`, `line_total`) VALUES
(1, 1, 2, 'ERP Implementation', 1.00, 'Nos', 100000.00, 18.00, 18000.00, 118000.00),
(2, 1, 3, 'Dell Laptop i5', 1.00, 'Nos', 15000.00, 18.00, 2700.00, 17700.00),
(3, 2, 2, 'ERP Implementation', 1.00, 'Nos', 120000.00, 18.00, 21600.00, 141600.00),
(4, 2, 6, 'IT Consulting - 5 hrs', 5.00, 'Nos', 2250.00, 18.00, 2025.00, 13275.00),
(5, 3, 7, 'Website Development', 1.00, 'Nos', 35000.00, 18.00, 6300.00, 41300.00),
(6, 4, 3, 'Dell Laptop i5', 1.00, 'Nos', 58000.00, 18.00, 10440.00, 68440.00),
(7, 5, 1, 'CRM Software License', 5.00, 'Nos', 15000.00, 18.00, 13500.00, 88500.00),
(8, 5, 6, 'IT Consulting - 20 hrs', 20.00, 'Nos', 1650.00, 18.00, 5940.00, 39540.00);

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(10) UNSIGNED NOT NULL,
  `invoice_id` int(10) UNSIGNED NOT NULL,
  `customer_id` int(10) UNSIGNED NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `payment_date` date NOT NULL,
  `method` enum('cash','bank_transfer','cheque','upi','card','other') DEFAULT 'cash',
  `reference` varchar(100) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `invoice_id`, `customer_id`, `amount`, `payment_date`, `method`, `reference`, `notes`, `created_by`, `created_at`) VALUES
(1, 1, 5, 135700.00, '2026-04-28', 'bank_transfer', 'NEFT2026042801', NULL, 2, '2026-05-10 02:04:09'),
(2, 2, 1, 75000.00, '2026-04-20', 'cheque', 'CHQ001234', NULL, 2, '2026-05-10 02:04:09'),
(3, 4, 9, 68440.00, '2026-04-10', 'upi', 'UPI2026041001', NULL, NULL, '2026-05-10 02:04:09'),
(4, 5, 3, 50000.00, '2026-05-01', 'bank_transfer', 'NEFT2026050101', NULL, 2, '2026-05-10 02:04:09');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(10) UNSIGNED NOT NULL,
  `category_id` int(10) UNSIGNED DEFAULT NULL,
  `sku` varchar(50) DEFAULT NULL,
  `name` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `type` enum('product','service') DEFAULT 'product',
  `unit` varchar(30) DEFAULT 'Nos',
  `purchase_price` decimal(12,2) DEFAULT 0.00,
  `selling_price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `tax_rate` decimal(5,2) DEFAULT 18.00,
  `stock_qty` decimal(10,2) DEFAULT 0.00,
  `min_stock` decimal(10,2) DEFAULT 0.00,
  `image` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `sku`, `name`, `description`, `type`, `unit`, `purchase_price`, `selling_price`, `tax_rate`, `stock_qty`, `min_stock`, `image`, `is_active`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 1, 'SW-001', 'CRM Software License', 'Annual CRM license for 5 users', 'service', 'License', 8000.00, 15000.00, 18.00, 0.00, 0.00, NULL, 1, NULL, '2026-05-10 02:04:09', '2026-05-10 02:04:09'),
(2, 1, 'SW-002', 'ERP Implementation', 'Complete ERP setup and training', 'service', 'Project', 50000.00, 120000.00, 18.00, 0.00, 0.00, NULL, 1, NULL, '2026-05-10 02:04:09', '2026-05-10 02:04:09'),
(3, 2, 'HW-001', 'Dell Laptop i5', 'Dell Inspiron 15, 8GB RAM, 512GB SSD', 'product', 'Nos', 45000.00, 58000.00, 18.00, 12.00, 0.00, NULL, 1, NULL, '2026-05-10 02:04:09', '2026-05-10 02:04:09'),
(4, 2, 'HW-002', 'HP LaserJet Printer', 'HP LaserJet Pro M404dn', 'product', 'Nos', 15000.00, 20000.00, 18.00, 5.00, 0.00, NULL, 1, NULL, '2026-05-10 02:04:09', '2026-05-10 02:04:09'),
(5, 2, 'HW-003', 'Netgear WiFi Router', 'Netgear AC1750 Dual Band Router', 'product', 'Nos', 3500.00, 5500.00, 18.00, 20.00, 0.00, NULL, 1, NULL, '2026-05-10 02:04:09', '2026-05-10 02:04:09'),
(6, 3, 'CS-001', 'IT Consulting - Hourly', 'IT infrastructure consulting per hour', 'service', 'Hour', 0.00, 2500.00, 18.00, 0.00, 0.00, NULL, 1, NULL, '2026-05-10 02:04:09', '2026-05-10 02:04:09'),
(7, 3, 'CS-002', 'Website Development', 'Complete business website', 'service', 'Project', 0.00, 35000.00, 18.00, 0.00, 0.00, NULL, 1, NULL, '2026-05-10 02:04:09', '2026-05-10 02:04:09'),
(8, 4, 'AMC-001', 'Annual Maintenance Contract', 'Hardware and software AMC per year', 'service', 'Year', 0.00, 18000.00, 18.00, 51.00, 0.00, NULL, 1, NULL, '2026-05-10 02:04:09', '2026-05-10 12:16:40'),
(9, 5, 'DM-001', 'SEO Package - Monthly', 'Search engine optimization per month', 'service', 'Month', 0.00, 12000.00, 18.00, 0.00, 0.00, NULL, 1, NULL, '2026-05-10 02:04:09', '2026-05-10 02:04:09'),
(10, 5, 'DM-002', 'Social Media Management', '3 platforms, 20 posts/month', 'service', 'Month', 0.00, 8000.00, 18.00, 0.00, 0.00, NULL, 1, NULL, '2026-05-10 02:04:09', '2026-05-10 02:04:09'),
(11, 2, 'HW-004', 'Samsung Monitor 24\"', 'Full HD IPS Display 24 inch', 'product', 'Nos', 8000.00, 12000.00, 18.00, 8.00, 0.00, NULL, 1, NULL, '2026-05-10 02:04:09', '2026-05-10 02:04:09'),
(12, 2, 'HW-005', 'Keyboard & Mouse Combo', 'Logitech wireless combo', 'product', 'Nos', 1200.00, 2000.00, 18.00, 30.00, 0.00, NULL, 1, NULL, '2026-05-10 02:04:09', '2026-05-10 02:04:09');

-- --------------------------------------------------------

--
-- Table structure for table `product_categories`
--

CREATE TABLE `product_categories` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_categories`
--

INSERT INTO `product_categories` (`id`, `name`, `description`, `created_at`) VALUES
(1, 'Software & IT', NULL, '2026-05-10 02:04:09'),
(2, 'Hardware', NULL, '2026-05-10 02:04:09'),
(3, 'Consulting Services', NULL, '2026-05-10 02:04:09'),
(4, 'Annual Maintenance', NULL, '2026-05-10 02:04:09'),
(5, 'Digital Marketing', NULL, '2026-05-10 02:04:09');

-- --------------------------------------------------------

--
-- Table structure for table `projects`
--

CREATE TABLE `projects` (
  `id` int(10) UNSIGNED NOT NULL,
  `project_number` varchar(50) NOT NULL,
  `name` varchar(200) NOT NULL,
  `project_type` varchar(50) DEFAULT NULL,
  `project_category` varchar(50) DEFAULT NULL,
  `priority` enum('low','medium','high','urgent') DEFAULT 'medium',
  `stage` enum('planning','design','execution','finishing','handover','completed') DEFAULT 'planning',
  `description` text DEFAULT NULL,
  `customer_id` int(10) UNSIGNED DEFAULT NULL,
  `status` enum('planning','in_progress','on_hold','completed','cancelled') DEFAULT 'planning',
  `start_date` date DEFAULT NULL,
  `target_end_date` date DEFAULT NULL,
  `actual_end_date` date DEFAULT NULL,
  `expected_duration` varchar(100) DEFAULT NULL,
  `completion_percentage` int(3) DEFAULT 0,
  `budget` decimal(15,2) DEFAULT 0.00,
  `project_cost` decimal(15,2) DEFAULT 0.00,
  `manager_id` int(10) UNSIGNED DEFAULT NULL,
  `site_address` text DEFAULT NULL,
  `site_city` varchar(100) DEFAULT NULL,
  `site_state` varchar(100) DEFAULT NULL,
  `site_pincode` varchar(20) DEFAULT NULL,
  `google_maps_location` text DEFAULT NULL,
  `site_contact_person` varchar(100) DEFAULT NULL,
  `site_contact_number` varchar(50) DEFAULT NULL,
  `site_engineer_name_number` varchar(150) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `projects`
--

INSERT INTO `projects` (`id`, `project_number`, `name`, `project_type`, `project_category`, `priority`, `stage`, `description`, `customer_id`, `status`, `start_date`, `target_end_date`, `actual_end_date`, `expected_duration`, `completion_percentage`, `budget`, `project_cost`, `manager_id`, `site_address`, `site_city`, `site_state`, `site_pincode`, `google_maps_location`, `site_contact_person`, `site_contact_number`, `site_engineer_name_number`, `notes`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 'PRJ-2026-001', 'Skyline Tower Construction', NULL, NULL, 'medium', 'planning', NULL, NULL, 'in_progress', NULL, NULL, NULL, NULL, 0, 5000000.00, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-10 12:48:17', '2026-05-10 12:48:17'),
(2, 'Madhav Park', 'Madhav Park Industries', 'Commercial', 'Turnkey', 'high', 'design', '', 2, 'in_progress', '2026-05-10', NULL, NULL, NULL, 0, 0.00, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, '2026-05-10 14:03:45', '2026-05-10 14:03:45'),
(3, 'PRJ-202605-636', 'Madhav Baug', 'Residential', 'Interior', 'medium', 'execution', '45 house scheme', 2, 'in_progress', '2026-05-10', '2026-05-15', NULL, '6 months', 20, 0.00, 0.00, NULL, 'Sangath Scheme', 'Ahmedabad', 'Gujarat', '382424', NULL, NULL, NULL, NULL, NULL, 2, '2026-05-10 18:27:46', '2026-05-10 18:27:46'),
(4, 'PRJ-202605-519', 'Pragati Nagar', 'Residential', 'Interior', 'high', 'planning', '', 2, 'planning', '2026-05-10', NULL, NULL, NULL, 0, 0.00, 0.00, NULL, 'A-102\r\nSwagat Status 2', 'Ahmedabad', 'Gujarat', '382424', 'https://www.google.com/maps/dir/23.1204452,72.6056925/Sushobha,+1st+Floor,+Shayona+Silver+Estate,+12A,+near+Silver+Oak+University,+Gota,+Ahmedabad,+Gujarat+382481/@23.1237013,72.6032893,15z/data=!4m8!4m7!1m0!1m5!1m1!1s0x395e8329b768ad73:0x47c8a08d37c1ed7!2m2!1d72.5343935!2d23.0866934?entry=ttu&g_ep=EgoyMDI2MDUwNi4wIKXMDSoASAFQAw%3D%3D', NULL, NULL, NULL, NULL, 2, '2026-05-10 18:47:44', '2026-05-10 18:53:51');

-- --------------------------------------------------------

--
-- Table structure for table `project_boq`
--

CREATE TABLE `project_boq` (
  `id` int(10) UNSIGNED NOT NULL,
  `project_id` int(10) UNSIGNED NOT NULL,
  `item_description` text NOT NULL,
  `unit` varchar(30) DEFAULT NULL,
  `estimated_qty` decimal(10,2) DEFAULT 0.00,
  `estimated_rate` decimal(12,2) DEFAULT 0.00,
  `estimated_amount` decimal(15,2) DEFAULT 0.00,
  `actual_qty` decimal(10,2) DEFAULT 0.00,
  `actual_rate` decimal(12,2) DEFAULT 0.00,
  `actual_amount` decimal(15,2) DEFAULT 0.00,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `project_boq`
--

INSERT INTO `project_boq` (`id`, `project_id`, `item_description`, `unit`, `estimated_qty`, `estimated_rate`, `estimated_amount`, `actual_qty`, `actual_rate`, `actual_amount`, `notes`, `created_at`, `updated_at`) VALUES
(1, 1, 'Cement Bags', 'Bags', 1000.00, 400.00, 400000.00, 0.00, 0.00, 0.00, NULL, '2026-05-10 12:48:17', '2026-05-10 12:48:17');

-- --------------------------------------------------------

--
-- Table structure for table `project_images`
--

CREATE TABLE `project_images` (
  `id` int(10) UNSIGNED NOT NULL,
  `project_id` int(10) UNSIGNED NOT NULL,
  `file_name` varchar(255) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `uploaded_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `project_images`
--

INSERT INTO `project_images` (`id`, `project_id`, `file_name`, `file_path`, `description`, `uploaded_by`, `created_at`) VALUES
(1, 1, 'Location.jpg', 'uploads/projects/proj_1_1778399200_1994.jpg', 'Initial foundation and crane setup', 2, '2026-05-10 13:16:40'),
(2, 1, 'logo.jpg', 'uploads/projects/proj_1_1778399213_3868.jpg', '', 2, '2026-05-10 13:16:53'),
(3, 1, 'WhatsApp Image 2026-04-24 at 11.49.07 PM.jpeg', 'uploads/projects/proj_1_1778399236_3829.jpeg', '', 2, '2026-05-10 13:17:16');

-- --------------------------------------------------------

--
-- Table structure for table `prospects`
--

CREATE TABLE `prospects` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(150) NOT NULL,
  `company` varchar(150) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `source` enum('website','referral','cold_call','social_media','exhibition','other') DEFAULT 'other',
  `status` enum('new','contacted','qualified','proposal','negotiation','won','lost') DEFAULT 'new',
  `priority` enum('low','medium','high') DEFAULT 'medium',
  `expected_value` decimal(12,2) DEFAULT 0.00,
  `follow_up_date` date DEFAULT NULL,
  `assigned_to` int(10) UNSIGNED DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `lost_reason` text DEFAULT NULL,
  `converted_customer_id` int(10) UNSIGNED DEFAULT NULL,
  `converted_at` datetime DEFAULT NULL,
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `prospects`
--

INSERT INTO `prospects` (`id`, `name`, `company`, `email`, `phone`, `source`, `status`, `priority`, `expected_value`, `follow_up_date`, `assigned_to`, `notes`, `lost_reason`, `converted_customer_id`, `converted_at`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 'Rohit Bansal', 'StartUp Hub', 'rohit@startuphub.in', '9876123450', 'referral', 'new', 'high', 50000.00, '2026-05-15', NULL, 'Interested in ERP implementation', NULL, NULL, NULL, 2, '2026-05-10 02:04:09', '2026-05-10 02:04:09'),
(2, 'Ananya Gupta', 'Green Energy Co', 'ananya@greenenergy.com', '8766123450', 'website', 'contacted', 'medium', 25000.00, '2026-05-12', NULL, 'Demo scheduled for next week', NULL, NULL, NULL, 2, '2026-05-10 02:04:09', '2026-05-10 02:04:09'),
(3, 'Karan Malhotra', 'Prime Logistics', 'karan@primelogistics.in', '7656123450', 'cold_call', 'qualified', 'high', 80000.00, '2026-05-20', NULL, 'Wants AMC contract + hardware', NULL, NULL, NULL, 2, '2026-05-10 02:04:09', '2026-05-10 02:04:09'),
(4, 'Sonal Verma', 'BlueSky Technologies', 'sonal@bluesky.tech', '9546123450', 'social_media', 'proposal', 'medium', 35000.00, '2026-05-18', NULL, 'Sent proposal, waiting response', NULL, NULL, NULL, NULL, '2026-05-10 02:04:09', '2026-05-10 02:04:09'),
(5, 'Manish Tiwari', 'RedStar Retail', 'manish@redstar.com', '8436123450', 'exhibition', 'negotiation', 'high', 120000.00, '2026-05-10', NULL, 'Price negotiation in progress', NULL, NULL, NULL, 2, '2026-05-10 02:04:09', '2026-05-10 02:04:09'),
(6, 'Lakshmi Devi', 'Heritage Hotels', 'lakshmi@heritage.in', '7326123450', 'referral', 'won', 'medium', 45000.00, NULL, NULL, 'Converted to customer', NULL, NULL, NULL, 2, '2026-05-10 02:04:09', '2026-05-10 02:04:09'),
(7, 'Nitin Kapoor', 'Metro Builders', 'nitin@metro.in', '9216123450', 'cold_call', 'lost', 'low', 30000.00, NULL, NULL, 'Budget not approved this year', NULL, NULL, NULL, 2, '2026-05-10 02:04:09', '2026-05-10 02:04:09');

-- --------------------------------------------------------

--
-- Table structure for table `prospect_followups`
--

CREATE TABLE `prospect_followups` (
  `id` int(10) UNSIGNED NOT NULL,
  `prospect_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `type` enum('call','email','meeting','demo','other') DEFAULT 'call',
  `notes` text DEFAULT NULL,
  `next_follow_up` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `purchases`
--

CREATE TABLE `purchases` (
  `id` int(10) UNSIGNED NOT NULL,
  `purchase_number` varchar(30) NOT NULL,
  `vendor_id` int(10) UNSIGNED NOT NULL,
  `status` enum('pending','received','partial','cancelled') DEFAULT 'pending',
  `payment_status` enum('unpaid','partial','paid') DEFAULT 'unpaid',
  `purchase_date` date NOT NULL,
  `subtotal` decimal(12,2) DEFAULT 0.00,
  `tax_amount` decimal(12,2) DEFAULT 0.00,
  `total` decimal(12,2) DEFAULT 0.00,
  `paid_amount` decimal(12,2) DEFAULT 0.00,
  `notes` text DEFAULT NULL,
  `terms` text DEFAULT NULL,
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `purchases`
--

INSERT INTO `purchases` (`id`, `purchase_number`, `vendor_id`, `status`, `payment_status`, `purchase_date`, `subtotal`, `tax_amount`, `total`, `paid_amount`, `notes`, `terms`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 'PUR0001', 1, 'received', 'paid', '2026-04-05', 225000.00, 40500.00, 265500.00, 265500.00, NULL, '1. Please supply items as per specifications.\n2. Payment will be processed within 30 days of delivery.', 2, '2026-05-10 02:04:09', '2026-05-10 12:20:39'),
(2, 'PUR0002', 3, 'received', 'paid', '2026-04-12', 24000.00, 4320.00, 28320.00, 28320.00, NULL, '1. Please supply items as per specifications.\n2. Payment will be processed within 30 days of delivery.', 2, '2026-05-10 02:04:09', '2026-05-10 12:20:39'),
(3, 'PUR0003', 2, 'pending', 'unpaid', '2026-05-01', 75000.00, 13500.00, 88500.00, 0.00, NULL, '1. Please supply items as per specifications.\n2. Payment will be processed within 30 days of delivery.', 2, '2026-05-10 02:04:09', '2026-05-10 12:20:39'),
(4, 'PO-20260510-997', 1, 'received', 'unpaid', '2026-05-10', 6120.00, 72705.60, 78825.60, 1000.00, '', '1. Please supply items as per specifications.\n2. Payment will be processed within 30 days of delivery.', 2, '2026-05-10 12:16:40', '2026-05-10 12:20:39');

-- --------------------------------------------------------

--
-- Table structure for table `purchase_items`
--

CREATE TABLE `purchase_items` (
  `id` int(10) UNSIGNED NOT NULL,
  `purchase_id` int(10) UNSIGNED NOT NULL,
  `product_id` int(10) UNSIGNED DEFAULT NULL,
  `description` varchar(250) NOT NULL,
  `qty` decimal(10,2) NOT NULL DEFAULT 1.00,
  `unit` varchar(30) DEFAULT 'Nos',
  `unit_price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `tax_rate` decimal(5,2) DEFAULT 0.00,
  `tax_amount` decimal(12,2) DEFAULT 0.00,
  `line_total` decimal(12,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `purchase_items`
--

INSERT INTO `purchase_items` (`id`, `purchase_id`, `product_id`, `description`, `qty`, `unit`, `unit_price`, `tax_rate`, `tax_amount`, `line_total`) VALUES
(1, 1, 3, 'Dell Laptop i5', 5.00, 'Nos', 45000.00, 18.00, 40500.00, 265500.00),
(2, 2, 12, 'Keyboard & Mouse Combo', 20.00, 'Nos', 1200.00, 18.00, 4320.00, 28320.00),
(3, 3, 4, 'HP LaserJet Printer', 5.00, 'Nos', 15000.00, 18.00, 13500.00, 88500.00),
(4, 4, 8, 'Annual Maintenance Contract', 51.00, 'Year', 120.00, 999.99, 72705.60, 6120.00);

-- --------------------------------------------------------

--
-- Table structure for table `quotations`
--

CREATE TABLE `quotations` (
  `id` int(10) UNSIGNED NOT NULL,
  `quote_number` varchar(30) NOT NULL,
  `customer_id` int(10) UNSIGNED NOT NULL,
  `status` enum('draft','sent','accepted','rejected','converted','expired') DEFAULT 'draft',
  `valid_until` date DEFAULT NULL,
  `subtotal` decimal(12,2) DEFAULT 0.00,
  `discount_type` enum('fixed','percent') DEFAULT 'fixed',
  `discount_value` decimal(10,2) DEFAULT 0.00,
  `discount_amount` decimal(12,2) DEFAULT 0.00,
  `tax_amount` decimal(12,2) DEFAULT 0.00,
  `total` decimal(12,2) DEFAULT 0.00,
  `notes` text DEFAULT NULL,
  `terms` text DEFAULT NULL,
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `sent_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `quotations`
--

INSERT INTO `quotations` (`id`, `quote_number`, `customer_id`, `status`, `valid_until`, `subtotal`, `discount_type`, `discount_value`, `discount_amount`, `tax_amount`, `total`, `notes`, `terms`, `created_by`, `sent_at`, `created_at`, `updated_at`) VALUES
(1, 'QT0001', 1, 'accepted', '2026-05-30', 135000.00, 'percent', 5.00, 6750.00, 23085.00, 151335.00, 'Thank you for your business!', '1. Quotation valid for 30 days.\n2. Payment: 100% advance.', 2, NULL, '2026-05-10 02:04:09', '2026-05-10 12:03:32'),
(2, 'QT0002', 2, 'sent', '2026-05-25', 75000.00, 'fixed', 0.00, 0.00, 13500.00, 88500.00, 'Products as discussed', '1. Quotation valid for 30 days.\n2. Payment: 100% advance.', 2, NULL, '2026-05-10 02:04:09', '2026-05-10 12:03:32'),
(3, 'QT0003', 3, 'draft', '2026-06-01', 58000.00, 'fixed', 2000.00, 2000.00, 10080.00, 66080.00, NULL, '1. Quotation valid for 30 days.\n2. Payment: 100% advance.', NULL, NULL, '2026-05-10 02:04:09', '2026-05-10 12:03:32'),
(4, 'QT0004', 4, 'rejected', '2026-04-30', 45000.00, 'percent', 10.00, 4500.00, 7290.00, 47790.00, 'Price revision requested', '1. Quotation valid for 30 days.\n2. Payment: 100% advance.', NULL, NULL, '2026-05-10 02:04:09', '2026-05-10 12:03:32'),
(5, 'QT0005', 5, 'converted', '2026-04-15', 120000.00, 'fixed', 5000.00, 5000.00, 20700.00, 135700.00, 'Software + hardware bundle', '1. Quotation valid for 30 days.\n2. Payment: 100% advance.', 2, NULL, '2026-05-10 02:04:09', '2026-05-10 12:03:32');

-- --------------------------------------------------------

--
-- Table structure for table `quotation_items`
--

CREATE TABLE `quotation_items` (
  `id` int(10) UNSIGNED NOT NULL,
  `quotation_id` int(10) UNSIGNED NOT NULL,
  `product_id` int(10) UNSIGNED DEFAULT NULL,
  `description` varchar(250) NOT NULL,
  `qty` decimal(10,2) NOT NULL DEFAULT 1.00,
  `unit` varchar(30) DEFAULT 'Nos',
  `unit_price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `tax_rate` decimal(5,2) DEFAULT 0.00,
  `tax_amount` decimal(12,2) DEFAULT 0.00,
  `discount` decimal(10,2) DEFAULT 0.00,
  `line_total` decimal(12,2) NOT NULL DEFAULT 0.00,
  `sort_order` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `quotation_items`
--

INSERT INTO `quotation_items` (`id`, `quotation_id`, `product_id`, `description`, `qty`, `unit`, `unit_price`, `tax_rate`, `tax_amount`, `discount`, `line_total`, `sort_order`) VALUES
(1, 1, 2, 'ERP Implementation', 1.00, 'Project', 120000.00, 18.00, 21600.00, 0.00, 141600.00, 0),
(2, 1, 6, 'IT Consulting - 10 Hours', 10.00, 'Hour', 1350.00, 18.00, 2430.00, 0.00, 15930.00, 0),
(3, 2, 3, 'Dell Laptop i5 - 1 unit', 1.00, 'Nos', 58000.00, 18.00, 10440.00, 0.00, 68440.00, 0),
(4, 2, 4, 'HP LaserJet Printer', 1.00, 'Nos', 17000.00, 18.00, 3060.00, 0.00, 20060.00, 0),
(5, 3, 1, 'CRM Software License - 3 users', 3.00, 'License', 15000.00, 18.00, 8100.00, 0.00, 53100.00, 0),
(6, 3, 9, 'SEO Package - 3 months', 3.00, 'Month', 12000.00, 18.00, 6480.00, 0.00, 42480.00, 0),
(7, 5, 2, 'ERP Implementation', 1.00, 'Project', 100000.00, 18.00, 18000.00, 0.00, 118000.00, 0),
(8, 5, 3, 'Dell Laptop i5 x 5', 5.00, 'Nos', 4000.00, 18.00, 3600.00, 0.00, 23600.00, 0);

-- --------------------------------------------------------

--
-- Table structure for table `receipts`
--

CREATE TABLE `receipts` (
  `id` int(10) UNSIGNED NOT NULL,
  `customer_id` int(10) UNSIGNED DEFAULT NULL,
  `category_id` int(10) UNSIGNED DEFAULT NULL,
  `title` varchar(200) NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `receipt_date` date NOT NULL,
  `payment_method` enum('cash','bank_transfer','card','cheque','upi','other') DEFAULT 'cash',
  `reference` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `attachment` varchar(255) DEFAULT NULL,
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `receipt_categories`
--

CREATE TABLE `receipt_categories` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `receipt_categories`
--

INSERT INTO `receipt_categories` (`id`, `name`, `is_active`, `created_at`) VALUES
(1, 'Sales Receipt', 1, '2026-05-10 20:20:54'),
(2, 'Advance Payment', 1, '2026-05-10 20:20:54'),
(3, 'Service Income', 1, '2026-05-10 20:20:54'),
(4, 'Consultancy Fee', 1, '2026-05-10 20:20:54'),
(5, 'Other Income', 1, '2026-05-10 20:20:54');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(50) NOT NULL,
  `slug` varchar(50) NOT NULL,
  `permissions` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`permissions`)),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `slug`, `permissions`, `created_at`) VALUES
(1, 'Super Admin', 'super_admin', '{}', '2026-05-10 02:04:09'),
(2, 'Admin', 'admin', '{}', '2026-05-10 02:04:09'),
(3, 'Manager', 'manager', '{\"customers\":[\"view\",\"create\",\"edit\"],\"prospects\":[\"view\",\"create\",\"edit\",\"delete\"],\"quotations\":[\"view\",\"create\",\"edit\"],\"orders\":[\"view\",\"create\"],\"products\":[\"view\",\"create\"]}', '2026-05-10 02:04:09'),
(4, 'Accountant', 'accountant', '{\"accounts\":[\"view\",\"create\",\"edit\"],\"invoices\":[\"view\",\"create\",\"edit\"],\"expenses\":[\"view\",\"create\",\"edit\"],\"reports\":[\"view\"]}', '2026-05-10 02:04:09'),
(5, 'User', 'user', '{\"customers\":[\"view\"],\"quotations\":[\"view\"],\"orders\":[\"view\"]}', '2026-05-10 02:04:09');

-- --------------------------------------------------------

--
-- Table structure for table `salary_records`
--

CREATE TABLE `salary_records` (
  `id` int(10) UNSIGNED NOT NULL,
  `employee_id` int(10) UNSIGNED NOT NULL,
  `month` int(11) NOT NULL,
  `year` int(11) NOT NULL,
  `basic_salary` decimal(12,2) DEFAULT 0.00,
  `allowances` decimal(12,2) DEFAULT 0.00,
  `deductions` decimal(12,2) DEFAULT 0.00,
  `net_salary` decimal(12,2) DEFAULT 0.00,
  `payment_date` date DEFAULT NULL,
  `payment_method` enum('cash','bank_transfer','cheque') DEFAULT 'bank_transfer',
  `status` enum('pending','paid') DEFAULT 'pending',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `salary_records`
--

INSERT INTO `salary_records` (`id`, `employee_id`, `month`, `year`, `basic_salary`, `allowances`, `deductions`, `net_salary`, `payment_date`, `payment_method`, `status`, `notes`, `created_at`) VALUES
(1, 1, 4, 2026, 75000.00, 5000.00, 8000.00, 72000.00, '2026-05-01', 'bank_transfer', 'paid', NULL, '2026-05-10 02:04:09'),
(2, 2, 4, 2026, 55000.00, 3000.00, 5500.00, 52500.00, '2026-05-01', 'bank_transfer', 'paid', NULL, '2026-05-10 02:04:09'),
(3, 3, 4, 2026, 50000.00, 2500.00, 5000.00, 47500.00, '2026-05-01', 'bank_transfer', 'paid', NULL, '2026-05-10 02:04:09'),
(4, 4, 4, 2026, 45000.00, 2000.00, 4500.00, 42500.00, '2026-05-01', 'bank_transfer', 'paid', NULL, '2026-05-10 02:04:09'),
(5, 5, 4, 2026, 35000.00, 1500.00, 3500.00, 33000.00, '2026-05-01', 'bank_transfer', 'paid', NULL, '2026-05-10 02:04:09');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(10) UNSIGNED NOT NULL,
  `key` varchar(100) NOT NULL,
  `value` text DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `key`, `value`, `updated_at`) VALUES
(1, 'company_name', 'Sushobha Business Solutions', '2026-05-10 02:04:09'),
(2, 'company_email', 'info@sushobha.com', '2026-05-10 02:04:09'),
(3, 'company_phone', '+91 98765 43210', '2026-05-10 02:04:09'),
(4, 'company_address', '123 Business Park, Bengaluru, Karnataka - 560001', '2026-05-10 02:04:09'),
(5, 'company_gst', '29ABCDE1234F1Z5', '2026-05-10 02:04:09'),
(6, 'company_website', 'https://www.sushobha.com', '2026-05-10 02:04:09'),
(7, 'currency_symbol', 'Ôé╣', '2026-05-10 02:04:09'),
(8, 'tax_name', 'GST', '2026-05-10 02:04:09'),
(9, 'invoice_prefix', 'INV', '2026-05-10 02:04:09'),
(10, 'order_prefix', 'ORD', '2026-05-10 02:04:09'),
(11, 'quote_prefix', 'QT', '2026-05-10 02:04:09');

-- --------------------------------------------------------

--
-- Table structure for table `tasks`
--

CREATE TABLE `tasks` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `assigned_to` int(10) UNSIGNED DEFAULT NULL,
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `related_module` varchar(50) DEFAULT NULL,
  `related_id` int(10) UNSIGNED DEFAULT NULL,
  `priority` enum('low','medium','high','urgent') DEFAULT 'medium',
  `status` enum('pending','in_progress','completed','cancelled') DEFAULT 'pending',
  `due_date` date DEFAULT NULL,
  `completed_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tasks`
--

INSERT INTO `tasks` (`id`, `title`, `description`, `assigned_to`, `created_by`, `related_module`, `related_id`, `priority`, `status`, `due_date`, `completed_at`, `created_at`, `updated_at`) VALUES
(1, 'Follow up with Karan Malhotra', 'Negotiate AMC contract terms', NULL, 2, NULL, NULL, 'high', 'pending', '2026-05-20', NULL, '2026-05-10 02:04:09', '2026-05-10 02:04:09'),
(2, 'Prepare Q2 Sales Report', 'Compile all sales data for Q2 2026', NULL, 2, NULL, NULL, 'medium', 'completed', '2026-05-15', '2026-05-10 14:01:11', '2026-05-10 02:04:09', '2026-05-10 14:01:11'),
(3, 'Server Maintenance', 'Schedule downtime for server updates', NULL, 2, NULL, NULL, 'medium', 'pending', '2026-05-12', NULL, '2026-05-10 02:04:09', '2026-05-10 02:04:09'),
(4, 'Send Invoice Reminder', 'Follow up on unpaid INV0002 and INV0003', NULL, 2, NULL, NULL, 'high', 'pending', '2026-05-11', NULL, '2026-05-10 02:04:09', '2026-05-10 12:51:59'),
(5, 'Product Demo for Ananya Gupta', 'Demo ERP for Green Energy Co', NULL, 2, NULL, NULL, 'high', 'pending', '2026-05-12', NULL, '2026-05-10 02:04:09', '2026-05-10 02:04:09'),
(6, 'Finalize Architecture Plans', NULL, NULL, NULL, NULL, NULL, 'high', 'in_progress', NULL, NULL, '2026-05-10 12:48:17', '2026-05-10 12:48:17'),
(7, 'Order Cement', '', NULL, NULL, NULL, NULL, 'medium', 'pending', NULL, NULL, '2026-05-10 12:48:17', '2026-05-10 12:52:14');

-- --------------------------------------------------------

--
-- Table structure for table `travels`
--

CREATE TABLE `travels` (
  `id` int(10) UNSIGNED NOT NULL,
  `travel_number` varchar(50) NOT NULL,
  `employee_id` int(10) UNSIGNED NOT NULL,
  `date_of_request` datetime DEFAULT current_timestamp(),
  `from_date` date DEFAULT NULL,
  `to_date` date DEFAULT NULL,
  `number_of_days` int(11) DEFAULT NULL,
  `travel_type` enum('Local','Domestic','International') DEFAULT NULL,
  `travel_priority` enum('Low','Medium','High') DEFAULT NULL,
  `purpose_category` enum('Client Meeting','Site Visit','Vendor','Exhibition','Other') DEFAULT NULL,
  `location_city` varchar(100) DEFAULT NULL,
  `location_state` varchar(100) DEFAULT NULL,
  `location_country` varchar(100) DEFAULT NULL,
  `multiple_locations` text DEFAULT NULL,
  `mode_of_travel` enum('Flight','Train','Car','Bus','Other') DEFAULT NULL,
  `travel_status` enum('Planned','Ongoing','Completed','Cancelled') DEFAULT 'Planned',
  `meeting_agenda` text DEFAULT NULL,
  `meeting_with_type` enum('Customer','Lead','Vendor','Internal') DEFAULT NULL,
  `meeting_datetime` datetime DEFAULT NULL,
  `meeting_venue` text DEFAULT NULL,
  `meeting_purpose` text DEFAULT NULL,
  `followup_datetime` datetime DEFAULT NULL,
  `meeting_outcome` enum('Successful','Pending','Rejected') DEFAULT NULL,
  `customer_interest_level` enum('Hot','Warm','Cold') DEFAULT NULL,
  `discussion_summary` text DEFAULT NULL,
  `client_requirement` text DEFAULT NULL,
  `quotation_required` enum('Yes','No') DEFAULT 'No',
  `expected_business_value` decimal(15,2) DEFAULT 0.00,
  `expected_closure_date` date DEFAULT NULL,
  `follow_up_needed` enum('Yes','No') DEFAULT 'No',
  `follow_up_date` date DEFAULT NULL,
  `follow_up_assigned_to` int(10) UNSIGNED DEFAULT NULL,
  `next_action_plan` text DEFAULT NULL,
  `customer_feedback` text DEFAULT NULL,
  `deal_status` enum('Open','Negotiation','Won','Lost') DEFAULT NULL,
  `expense_booking_required` enum('Yes','No') DEFAULT 'No',
  `expense_category` enum('Travel','Food','Hotel','Fuel','Client Entertainment','Other') DEFAULT NULL,
  `estimated_budget` decimal(15,2) DEFAULT 0.00,
  `actual_expense_amount` decimal(15,2) DEFAULT 0.00,
  `advance_taken` decimal(15,2) DEFAULT 0.00,
  `payment_done_by` enum('Employee','Company') DEFAULT NULL,
  `reimbursement_required` enum('Yes','No') DEFAULT 'No',
  `expense_date` date DEFAULT NULL,
  `expense_vendor_name` varchar(255) DEFAULT NULL,
  `payment_method` enum('Cash','UPI','Card','Bank') DEFAULT NULL,
  `gst_applicable` enum('Yes','No') DEFAULT 'No',
  `gst_number` varchar(50) DEFAULT NULL,
  `expense_notes` text DEFAULT NULL,
  `expense_approval_status` enum('Pending','Approved','Rejected') DEFAULT 'Pending',
  `overall_approval_status` enum('Pending','Approved','Rejected') DEFAULT 'Pending',
  `approved_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `travel_documents`
--

CREATE TABLE `travel_documents` (
  `id` int(10) UNSIGNED NOT NULL,
  `travel_id` int(10) UNSIGNED NOT NULL,
  `document_type` enum('Travel Tickets','Hotel Bills','Food Bills','Fuel Receipts','Client Documents','MOM','Photos','Visiting Card','Expense Bills','Signed Documents','Other') NOT NULL,
  `file_name` varchar(255) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `uploaded_by` int(10) UNSIGNED NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `role_id` int(10) UNSIGNED NOT NULL DEFAULT 5,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `remember_token` varchar(100) DEFAULT NULL,
  `reset_token` varchar(100) DEFAULT NULL,
  `reset_token_expires` datetime DEFAULT NULL,
  `last_login` datetime DEFAULT NULL,
  `login_attempts` int(11) DEFAULT 0,
  `locked_until` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `access_rights` varchar(255) DEFAULT '["Read"]'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `role_id`, `name`, `email`, `password`, `phone`, `avatar`, `is_active`, `remember_token`, `reset_token`, `reset_token_expires`, `last_login`, `login_attempts`, `locked_until`, `created_at`, `updated_at`, `access_rights`) VALUES
(2, 2, 'Ravi Kumar', 'admin@sushobha.com', '$2y$10$9YfV2y/hCRXu/l59LbN5teaVruiTX4tysooCM1Kw81ehtXlxMYw86', '+91 98765 43210', NULL, 1, NULL, NULL, NULL, '2026-05-10 22:44:36', 0, '2026-05-10 22:42:04', '2026-05-10 02:04:09', '2026-05-10 22:45:43', 'Read'),
(6, 2, 'Parvez Hashmi', 'parvez@sushobha.com', '$2y$10$aJUePzaABRBBKKrZX/MlbelyGwmni.oIxQIj5ZLxO.SFkMafHHd8S', NULL, NULL, 1, NULL, NULL, NULL, '2026-05-10 23:33:26', 0, NULL, '2026-05-10 22:54:56', '2026-05-10 23:33:26', '[\"Read\",\"Write\",\"Modify\",\"View\",\"Approve\"]'),
(7, 2, 'Ravikaant', 'ravikaant@sushobha.com', '$2y$10$n5Y2kNQFAh6xmfR.KslsJu0ohgV4P0YvVo4I0xy9PooHQbvSZy2Q2', NULL, NULL, 1, NULL, NULL, NULL, '2026-05-10 22:59:19', 0, NULL, '2026-05-10 22:55:58', '2026-05-10 22:59:19', '[\"Read\",\"Write\",\"Modify\",\"Delete\",\"View\",\"Approve\"]'),
(8, 3, 'Girish Kumar', 'girish@sushobha.com', '$2y$10$jIXN6E.biAvLjqswqvjd6.nwhm33iIuLpUOG8/DiNV0rx03Z5Rcbm', NULL, NULL, 1, NULL, NULL, NULL, '2026-05-10 23:00:02', 0, NULL, '2026-05-10 22:57:29', '2026-05-10 23:00:02', '[\"Read\",\"Write\",\"View\"]'),
(9, 3, 'Ranjit Srivastav', 'ranjit@sushobha.com', '$2y$10$Slwp.ltkuO7SbjfGz0UR2etfO65tLy0JCHcyFpPBI5zbQxQlMimvm', NULL, NULL, 1, NULL, NULL, NULL, NULL, 0, NULL, '2026-05-10 22:58:11', '2026-05-10 22:58:11', '[\"Read\",\"Write\",\"View\"]'),
(10, 5, 'Neeraj Sharmar', 'neeraj@sushobha.com', '$2y$10$ICk1KWapVKRvnaut/DAJm./gjaDpF4wwFmlDM8Q00SDZjTzFZxQTm', NULL, NULL, 1, NULL, NULL, NULL, NULL, 0, NULL, '2026-05-10 22:58:44', '2026-05-10 22:58:44', '[\"Read\",\"Write\",\"View\"]');

-- --------------------------------------------------------

--
-- Table structure for table `vendors`
--

CREATE TABLE `vendors` (
  `id` int(10) UNSIGNED NOT NULL,
  `vendor_code` varchar(20) DEFAULT NULL,
  `name` varchar(150) NOT NULL,
  `company` varchar(150) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `gst_number` varchar(20) DEFAULT NULL,
  `pan_number` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL,
  `pincode` varchar(10) DEFAULT NULL,
  `bank_name` varchar(100) DEFAULT NULL,
  `bank_account` varchar(30) DEFAULT NULL,
  `bank_ifsc` varchar(15) DEFAULT NULL,
  `outstanding_balance` decimal(12,2) DEFAULT 0.00,
  `notes` text DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `vendors`
--

INSERT INTO `vendors` (`id`, `vendor_code`, `name`, `company`, `email`, `phone`, `gst_number`, `pan_number`, `address`, `city`, `state`, `pincode`, `bank_name`, `bank_account`, `bank_ifsc`, `outstanding_balance`, `notes`, `status`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 'VEN0001', 'Amit Jain', 'Dell India Pvt Ltd', 'amit.jain@dell.com', '9111234567', '07AAACL1234H1ZD', NULL, NULL, 'Delhi', 'Delhi', NULL, NULL, NULL, NULL, 77825.60, NULL, 'active', 2, '2026-05-10 02:04:09', '2026-05-10 12:16:40'),
(2, 'VEN0002', 'Pradeep Nair', 'HP India', 'pradeep@hp.com', '9222345678', '29AABCH1234A1ZN', NULL, NULL, 'Bengaluru', 'Karnataka', NULL, NULL, NULL, NULL, 0.00, NULL, 'active', 2, '2026-05-10 02:04:09', '2026-05-10 02:04:09'),
(3, 'VEN0003', 'Ritu Agarwal', 'Logitech India', 'ritu@logitech.com', '9333456789', '27AAACL1234J1ZR', NULL, NULL, 'Mumbai', 'Maharashtra', NULL, NULL, NULL, NULL, 0.00, NULL, 'active', 2, '2026-05-10 02:04:09', '2026-05-10 02:04:09'),
(4, 'VEN0004', 'Vijay Sharma', 'Netgear India', 'vijay@netgear.com', '9444567890', '24AABCN1234K1ZV', NULL, NULL, 'Ahmedabad', 'Gujarat', NULL, NULL, NULL, NULL, 0.00, NULL, 'active', 2, '2026-05-10 02:04:09', '2026-05-10 02:04:09'),
(5, 'VEN0005', 'Sanjay Mehta', 'Samsung India Electronics', 'sanjay@samsung.com', '9555678901', '07AAACS1234L1ZS', NULL, NULL, 'Delhi', 'Delhi', NULL, NULL, NULL, NULL, 0.00, NULL, 'active', 2, '2026-05-10 02:04:09', '2026-05-10 02:04:09');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `idx_log_module` (`module`),
  ADD KEY `idx_log_created` (`created_at`);

--
-- Indexes for table `announcements`
--
ALTER TABLE `announcements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `created_by` (`created_by`);

--
-- Indexes for table `announcement_comments`
--
ALTER TABLE `announcement_comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `announcement_id` (`announcement_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_attendance` (`employee_id`,`date`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `customer_code` (`customer_code`),
  ADD KEY `created_by` (`created_by`),
  ADD KEY `idx_customer_name` (`name`),
  ADD KEY `idx_customer_email` (`email`);

--
-- Indexes for table `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `emp_code` (`emp_code`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `expenses`
--
ALTER TABLE `expenses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `created_by` (`created_by`),
  ADD KEY `idx_expense_date` (`expense_date`);

--
-- Indexes for table `expense_categories`
--
ALTER TABLE `expense_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `invoices`
--
ALTER TABLE `invoices`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `invoice_number` (`invoice_number`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `created_by` (`created_by`),
  ADD KEY `idx_invoice_status` (`status`);

--
-- Indexes for table `invoice_items`
--
ALTER TABLE `invoice_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `invoice_id` (`invoice_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `notes`
--
ALTER TABLE `notes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `idx_notes_module` (`module`,`record_id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_number` (`order_number`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `quotation_id` (`quotation_id`),
  ADD KEY `created_by` (`created_by`),
  ADD KEY `idx_order_status` (`status`),
  ADD KEY `idx_order_payment` (`payment_status`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `invoice_id` (`invoice_id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `created_by` (`created_by`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sku` (`sku`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `created_by` (`created_by`),
  ADD KEY `idx_product_name` (`name`),
  ADD KEY `idx_product_sku` (`sku`);

--
-- Indexes for table `product_categories`
--
ALTER TABLE `product_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `project_number` (`project_number`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `manager_id` (`manager_id`),
  ADD KEY `created_by` (`created_by`);

--
-- Indexes for table `project_boq`
--
ALTER TABLE `project_boq`
  ADD PRIMARY KEY (`id`),
  ADD KEY `project_id` (`project_id`);

--
-- Indexes for table `project_images`
--
ALTER TABLE `project_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `project_id` (`project_id`),
  ADD KEY `uploaded_by` (`uploaded_by`);

--
-- Indexes for table `prospects`
--
ALTER TABLE `prospects`
  ADD PRIMARY KEY (`id`),
  ADD KEY `assigned_to` (`assigned_to`),
  ADD KEY `converted_customer_id` (`converted_customer_id`),
  ADD KEY `created_by` (`created_by`),
  ADD KEY `idx_prospect_status` (`status`);

--
-- Indexes for table `prospect_followups`
--
ALTER TABLE `prospect_followups`
  ADD PRIMARY KEY (`id`),
  ADD KEY `prospect_id` (`prospect_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `purchases`
--
ALTER TABLE `purchases`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `purchase_number` (`purchase_number`),
  ADD KEY `vendor_id` (`vendor_id`),
  ADD KEY `created_by` (`created_by`);

--
-- Indexes for table `purchase_items`
--
ALTER TABLE `purchase_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `purchase_id` (`purchase_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `quotations`
--
ALTER TABLE `quotations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `quote_number` (`quote_number`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `created_by` (`created_by`),
  ADD KEY `idx_quote_status` (`status`);

--
-- Indexes for table `quotation_items`
--
ALTER TABLE `quotation_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `quotation_id` (`quotation_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `receipts`
--
ALTER TABLE `receipts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `receipt_categories`
--
ALTER TABLE `receipt_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `salary_records`
--
ALTER TABLE `salary_records`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_salary` (`employee_id`,`month`,`year`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `key` (`key`);

--
-- Indexes for table `tasks`
--
ALTER TABLE `tasks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `assigned_to` (`assigned_to`),
  ADD KEY `created_by` (`created_by`);

--
-- Indexes for table `travels`
--
ALTER TABLE `travels`
  ADD PRIMARY KEY (`id`),
  ADD KEY `employee_id` (`employee_id`),
  ADD KEY `follow_up_assigned_to` (`follow_up_assigned_to`),
  ADD KEY `approved_by` (`approved_by`);

--
-- Indexes for table `travel_documents`
--
ALTER TABLE `travel_documents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `travel_id` (`travel_id`),
  ADD KEY `uploaded_by` (`uploaded_by`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `role_id` (`role_id`);

--
-- Indexes for table `vendors`
--
ALTER TABLE `vendors`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `vendor_code` (`vendor_code`),
  ADD KEY `created_by` (`created_by`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=122;

--
-- AUTO_INCREMENT for table `announcements`
--
ALTER TABLE `announcements`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `announcement_comments`
--
ALTER TABLE `announcement_comments`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `attendance`
--
ALTER TABLE `attendance`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `employees`
--
ALTER TABLE `employees`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `expenses`
--
ALTER TABLE `expenses`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `expense_categories`
--
ALTER TABLE `expense_categories`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `invoices`
--
ALTER TABLE `invoices`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `invoice_items`
--
ALTER TABLE `invoice_items`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `notes`
--
ALTER TABLE `notes`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `product_categories`
--
ALTER TABLE `product_categories`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `projects`
--
ALTER TABLE `projects`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `project_boq`
--
ALTER TABLE `project_boq`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `project_images`
--
ALTER TABLE `project_images`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `prospects`
--
ALTER TABLE `prospects`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `prospect_followups`
--
ALTER TABLE `prospect_followups`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `purchases`
--
ALTER TABLE `purchases`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `purchase_items`
--
ALTER TABLE `purchase_items`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `quotations`
--
ALTER TABLE `quotations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `quotation_items`
--
ALTER TABLE `quotation_items`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `receipts`
--
ALTER TABLE `receipts`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `receipt_categories`
--
ALTER TABLE `receipt_categories`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `salary_records`
--
ALTER TABLE `salary_records`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `tasks`
--
ALTER TABLE `tasks`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `travels`
--
ALTER TABLE `travels`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `travel_documents`
--
ALTER TABLE `travel_documents`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `vendors`
--
ALTER TABLE `vendors`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `activity_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `announcements`
--
ALTER TABLE `announcements`
  ADD CONSTRAINT `announcements_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `announcement_comments`
--
ALTER TABLE `announcement_comments`
  ADD CONSTRAINT `announcement_comments_ibfk_1` FOREIGN KEY (`announcement_id`) REFERENCES `announcements` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `announcement_comments_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `attendance`
--
ALTER TABLE `attendance`
  ADD CONSTRAINT `attendance_ibfk_1` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `customers`
--
ALTER TABLE `customers`
  ADD CONSTRAINT `customers_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `employees`
--
ALTER TABLE `employees`
  ADD CONSTRAINT `employees_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `expenses`
--
ALTER TABLE `expenses`
  ADD CONSTRAINT `expenses_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `expense_categories` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `expenses_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `invoices`
--
ALTER TABLE `invoices`
  ADD CONSTRAINT `invoices_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`),
  ADD CONSTRAINT `invoices_ibfk_2` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`),
  ADD CONSTRAINT `invoices_ibfk_3` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `invoice_items`
--
ALTER TABLE `invoice_items`
  ADD CONSTRAINT `invoice_items_ibfk_1` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `invoice_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `notes`
--
ALTER TABLE `notes`
  ADD CONSTRAINT `notes_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`),
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`quotation_id`) REFERENCES `quotations` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `orders_ibfk_3` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`id`),
  ADD CONSTRAINT `payments_ibfk_2` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`),
  ADD CONSTRAINT `payments_ibfk_3` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `product_categories` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `products_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `projects`
--
ALTER TABLE `projects`
  ADD CONSTRAINT `projects_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `projects_ibfk_2` FOREIGN KEY (`manager_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `projects_ibfk_3` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `project_boq`
--
ALTER TABLE `project_boq`
  ADD CONSTRAINT `project_boq_ibfk_1` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `project_images`
--
ALTER TABLE `project_images`
  ADD CONSTRAINT `project_images_ibfk_1` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `project_images_ibfk_2` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `prospects`
--
ALTER TABLE `prospects`
  ADD CONSTRAINT `prospects_ibfk_1` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `prospects_ibfk_2` FOREIGN KEY (`converted_customer_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `prospects_ibfk_3` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `prospect_followups`
--
ALTER TABLE `prospect_followups`
  ADD CONSTRAINT `prospect_followups_ibfk_1` FOREIGN KEY (`prospect_id`) REFERENCES `prospects` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `prospect_followups_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `purchases`
--
ALTER TABLE `purchases`
  ADD CONSTRAINT `purchases_ibfk_1` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`),
  ADD CONSTRAINT `purchases_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `purchase_items`
--
ALTER TABLE `purchase_items`
  ADD CONSTRAINT `purchase_items_ibfk_1` FOREIGN KEY (`purchase_id`) REFERENCES `purchases` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `purchase_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `quotations`
--
ALTER TABLE `quotations`
  ADD CONSTRAINT `quotations_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`),
  ADD CONSTRAINT `quotations_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `quotation_items`
--
ALTER TABLE `quotation_items`
  ADD CONSTRAINT `quotation_items_ibfk_1` FOREIGN KEY (`quotation_id`) REFERENCES `quotations` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `quotation_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `receipts`
--
ALTER TABLE `receipts`
  ADD CONSTRAINT `receipts_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `receipts_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `receipt_categories` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `salary_records`
--
ALTER TABLE `salary_records`
  ADD CONSTRAINT `salary_records_ibfk_1` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tasks`
--
ALTER TABLE `tasks`
  ADD CONSTRAINT `tasks_ibfk_1` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `tasks_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `travels`
--
ALTER TABLE `travels`
  ADD CONSTRAINT `travels_ibfk_1` FOREIGN KEY (`employee_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `travels_ibfk_2` FOREIGN KEY (`follow_up_assigned_to`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `travels_ibfk_3` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `travel_documents`
--
ALTER TABLE `travel_documents`
  ADD CONSTRAINT `travel_documents_ibfk_1` FOREIGN KEY (`travel_id`) REFERENCES `travels` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `travel_documents_ibfk_2` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`);

--
-- Constraints for table `vendors`
--
ALTER TABLE `vendors`
  ADD CONSTRAINT `vendors_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
