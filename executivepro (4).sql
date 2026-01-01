-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 01, 2026 at 05:03 PM
-- Server version: 10.6.24-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `executivepro`
--

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

CREATE TABLE `attendance` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `date` date DEFAULT NULL,
  `check_in` time DEFAULT NULL,
  `check_out` time DEFAULT NULL,
  `status` enum('Present','Late','Half-Day') DEFAULT 'Present',
  `device_used` varchar(255) DEFAULT NULL,
  `time` time DEFAULT NULL,
  `log_type` enum('in','out') DEFAULT 'in'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `attendance`
--

INSERT INTO `attendance` (`id`, `user_id`, `date`, `check_in`, `check_out`, `status`, `device_used`, `time`, `log_type`) VALUES
(7, 3, '2025-12-25', NULL, NULL, 'Late', 'eebfceadae2ca0cec488070a81e1d87e', '11:20:29', 'in'),
(8, 3, '2025-12-25', NULL, NULL, 'Present', 'eebfceadae2ca0cec488070a81e1d87e', '11:20:40', 'out'),
(9, 3, '2025-12-25', NULL, NULL, '', 'eebfceadae2ca0cec488070a81e1d87e', '11:20:48', 'in'),
(10, 3, '2025-12-25', NULL, NULL, 'Present', 'eebfceadae2ca0cec488070a81e1d87e', '11:20:54', 'out'),
(11, 4, '2025-12-25', NULL, NULL, 'Late', '0649846efe7c8929e48b7e1598a9fe94', '11:29:52', 'in'),
(12, 4, '2025-12-25', NULL, NULL, 'Present', '0649846efe7c8929e48b7e1598a9fe94', '11:30:12', 'out'),
(13, 4, '2025-12-25', NULL, NULL, '', '0649846efe7c8929e48b7e1598a9fe94', '11:30:18', 'in'),
(14, 5, '2025-12-25', NULL, NULL, 'Late', '26f738f21d235afd18d671da05bb4817', '12:12:50', 'in'),
(15, 5, '2025-12-25', NULL, NULL, 'Present', '26f738f21d235afd18d671da05bb4817', '12:13:03', 'out'),
(16, 5, '2025-12-25', NULL, NULL, '', '26f738f21d235afd18d671da05bb4817', '12:13:11', 'in'),
(17, 5, '2025-12-25', NULL, NULL, 'Present', '26f738f21d235afd18d671da05bb4817', '12:13:18', 'out'),
(18, 3, '2025-12-25', NULL, NULL, '', 'eebfceadae2ca0cec488070a81e1d87e', '13:41:19', 'in'),
(19, 3, '2025-12-25', NULL, NULL, 'Present', 'eebfceadae2ca0cec488070a81e1d87e', '13:41:25', 'out'),
(20, 3, '2025-12-25', NULL, NULL, '', 'eebfceadae2ca0cec488070a81e1d87e', '13:41:35', 'in'),
(21, 5, '2025-12-27', NULL, NULL, 'Late', 'eebfceadae2ca0cec488070a81e1d87e', '17:28:13', 'in'),
(22, 5, '2025-12-27', NULL, NULL, 'Present', 'eebfceadae2ca0cec488070a81e1d87e', '17:28:19', 'out'),
(23, 5, '2025-12-27', NULL, NULL, '', 'eebfceadae2ca0cec488070a81e1d87e', '17:28:28', 'in'),
(24, 5, '2025-12-27', NULL, NULL, 'Present', 'eebfceadae2ca0cec488070a81e1d87e', '17:29:15', 'out');

-- --------------------------------------------------------

--
-- Table structure for table `attendance_settings`
--

CREATE TABLE `attendance_settings` (
  `id` int(11) NOT NULL,
  `setting_key` varchar(50) NOT NULL,
  `setting_value` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `attendance_settings`
--

INSERT INTO `attendance_settings` (`id`, `setting_key`, `setting_value`) VALUES
(1, 'shift_start', '09:00:00'),
(2, 'shift_end', '18:00:00'),
(3, 'grace_period', '00:15:00');

-- --------------------------------------------------------

--
-- Table structure for table `inventory`
--

CREATE TABLE `inventory` (
  `id` int(11) NOT NULL,
  `item_name` varchar(255) NOT NULL,
  `quantity` int(11) DEFAULT 0,
  `threshold` int(11) DEFAULT 5,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `inventory`
--

INSERT INTO `inventory` (`id`, `item_name`, `quantity`, `threshold`, `updated_at`) VALUES
(2, 'prnter', 2, 5, '2025-12-24 19:54:53'),
(3, 'HP G3', 0, 5, '2025-12-25 05:56:41'),
(4, 'jj', 1, 5, '2025-12-27 08:26:47'),
(5, 'jj', 2, 5, '2025-12-25 05:58:39');

-- --------------------------------------------------------

--
-- Table structure for table `leave_requests`
--

CREATE TABLE `leave_requests` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `leave_type` enum('Sick','Casual','Annual','Maternity/Paternity') NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `reason` text DEFAULT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `processed_by` int(11) DEFAULT NULL,
  `admin_comment` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `leave_requests`
--

INSERT INTO `leave_requests` (`id`, `user_id`, `leave_type`, `start_date`, `end_date`, `reason`, `status`, `processed_by`, `admin_comment`, `created_at`) VALUES
(1, 4, 'Annual', '2025-12-25', '2025-12-30', 'helloooooooo\\r\\n', 'approved', 4, 'Approved', '2025-12-25 05:37:40'),
(2, 2, 'Annual', '2025-12-25', '2025-12-26', 'sdf', 'approved', 2, '', '2025-12-25 05:59:33'),
(3, 2, 'Annual', '2025-12-28', '2025-12-30', 'kjj', 'approved', 2, '', '2025-12-25 06:01:53'),
(4, 2, 'Casual', '2025-12-26', '2025-12-26', 'asdsa', 'approved', 2, '', '2025-12-25 06:07:34'),
(5, 2, 'Sick', '2025-12-26', '2025-12-26', 'askdah', 'approved', 2, '', '2025-12-25 06:14:20'),
(6, 2, 'Casual', '2025-12-25', '2025-12-25', 'cdf', 'approved', 2, '', '2025-12-25 06:17:54');

-- --------------------------------------------------------

--
-- Table structure for table `logs`
--

CREATE TABLE `logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `action_desc` text NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `logs`
--

INSERT INTO `logs` (`id`, `user_id`, `action_desc`, `ip_address`, `created_at`) VALUES
(1, 2, 'Toggled module status ID: 1', '::1', '2025-12-24 19:27:00'),
(2, 2, 'Toggled module status ID: 1', '::1', '2025-12-24 19:27:02'),
(3, 2, 'Toggled module status ID: 1', '::1', '2025-12-24 19:27:03'),
(4, 2, 'Toggled module status ID: 1', '::1', '2025-12-24 19:27:08'),
(5, 2, 'User logged in successfully: System Admin', '::1', '2025-12-24 19:31:01'),
(6, 2, 'User logged out', '::1', '2025-12-24 19:31:04'),
(7, 2, 'User logged in successfully: System Admin', '::1', '2025-12-24 19:31:18'),
(8, 2, 'Toggled module status ID: 1', '::1', '2025-12-24 19:31:27'),
(9, 2, 'Toggled module status ID: 1', '::1', '2025-12-24 19:31:35'),
(10, 2, 'Toggled module status ID: 1', '::1', '2025-12-24 19:31:47'),
(11, 2, 'Toggled module status ID: 1', '::1', '2025-12-24 19:32:04'),
(12, 2, 'User logged in successfully: System Admin', '::1', '2025-12-24 19:33:32'),
(13, 2, 'Toggled module status ID: 1', '::1', '2025-12-24 19:33:47'),
(14, 2, 'Toggled module status ID: 1', '::1', '2025-12-24 19:33:53'),
(15, 2, 'Toggled module status ID: 2', '::1', '2025-12-24 19:33:57'),
(16, 2, 'Toggled module status ID: 2', '::1', '2025-12-24 19:34:04'),
(17, 2, 'User logged out', '::1', '2025-12-24 19:39:01'),
(18, 2, 'User logged in successfully: System Admin', '::1', '2025-12-24 19:39:05'),
(19, 2, 'User logged out', '::1', '2025-12-24 19:42:00'),
(20, 2, 'User logged in successfully: System Admin', '::1', '2025-12-24 19:42:04'),
(21, 2, 'Added New Item: Printer', '::1', '2025-12-24 19:47:24'),
(22, 2, 'Updated Item: Printer', '::1', '2025-12-24 19:47:33'),
(23, 2, 'Deleted Inventory Item ID: 1', '::1', '2025-12-24 19:47:35'),
(24, 2, 'Added New Item: prnter', '::1', '2025-12-24 19:49:08'),
(25, 2, 'Requested 12x prnter', '::1', '2025-12-24 19:49:17'),
(26, 2, 'Approved requisition #1 and updated stock', '::1', '2025-12-24 19:49:55'),
(27, 2, 'Requested 8x prnter', '::1', '2025-12-24 19:54:44'),
(28, 2, 'Processed Requisition #2 as approved', '::1', '2025-12-24 19:54:53'),
(29, 2, 'Admin toggled module ID: 1', '::1', '2025-12-24 20:11:04'),
(30, 2, 'Admin toggled module ID: 1', '::1', '2025-12-24 20:11:14'),
(31, 2, 'Admin toggled module ID: 1', '::1', '2025-12-24 20:12:17'),
(32, 2, 'Admin toggled module ID: 1', '::1', '2025-12-24 20:12:31'),
(33, 2, 'Admin toggled module ID: 2', '::1', '2025-12-24 20:12:35'),
(34, 2, 'Admin toggled module ID: 2', '::1', '2025-12-24 20:12:49'),
(35, 2, 'Created new user: HASAN (hasan@g.com)', '::1', '2025-12-24 20:29:53'),
(36, 2, 'User logged out', '::1', '2025-12-24 20:30:34'),
(37, 3, 'User logged in successfully: HASAN', '::1', '2025-12-24 20:30:40'),
(38, 3, 'User logged out', '::1', '2025-12-24 20:31:49'),
(39, 2, 'User logged in successfully: System Admin', '::1', '2025-12-24 20:31:56'),
(40, 2, 'User logged out', '::1', '2025-12-24 20:32:25'),
(41, 3, 'User logged in successfully: HASAN', '::1', '2025-12-24 20:32:31'),
(42, 3, 'User logged out', '::1', '2025-12-24 20:32:42'),
(43, 2, 'User logged in successfully: System Admin', '::1', '2025-12-24 20:32:48'),
(44, 2, 'User logged out', '::1', '2025-12-24 20:36:26'),
(45, 3, 'User logged in successfully: HASAN', '::1', '2025-12-24 20:36:31'),
(46, 3, 'User logged out', '::1', '2025-12-24 20:36:45'),
(47, 2, 'User logged in successfully: System Admin', '::1', '2025-12-24 20:36:48'),
(48, 2, 'User logged out', '::1', '2025-12-24 20:37:54'),
(49, 3, 'User logged in successfully: HASAN', '::1', '2025-12-24 20:37:59'),
(50, 3, 'User logged out', '::1', '2025-12-24 20:38:30'),
(51, 2, 'User logged in successfully: System Admin', '::1', '2025-12-24 20:38:33'),
(52, 2, 'Updated special overrides for User ID: 3', '::1', '2025-12-24 20:38:43'),
(53, 2, 'User logged out', '::1', '2025-12-24 20:38:48'),
(54, 3, 'User logged in successfully: HASAN', '::1', '2025-12-24 20:38:52'),
(55, 3, 'User logged out', '::1', '2025-12-24 20:42:59'),
(56, 3, 'User logged in successfully: HASAN', '::1', '2025-12-24 20:43:05'),
(57, 3, 'User logged out', '::1', '2025-12-24 20:43:07'),
(58, 2, 'User logged in successfully: System Admin', '::1', '2025-12-24 20:43:12'),
(59, 2, 'Updated special overrides for User ID: 3', '::1', '2025-12-24 20:43:22'),
(60, 2, 'User logged out', '::1', '2025-12-24 20:43:24'),
(61, 3, 'User logged in successfully: HASAN', '::1', '2025-12-24 20:43:33'),
(62, 3, 'User logged out', '::1', '2025-12-24 20:43:58'),
(63, 2, 'User logged in successfully: System Admin', '::1', '2025-12-24 20:44:02'),
(64, 2, 'Created new system module: aasa', '::1', '2025-12-24 20:48:11'),
(65, 2, 'Updated special overrides for User ID: 3', '::1', '2025-12-24 21:14:15'),
(66, 2, 'User logged out', '::1', '2025-12-24 21:14:53'),
(67, 3, 'User logged in successfully: HASAN', '::1', '2025-12-24 21:14:58'),
(68, 3, 'User logged out', '::1', '2025-12-24 21:15:02'),
(69, 2, 'User logged in successfully: System Admin', '::1', '2025-12-24 21:15:06'),
(70, 2, 'Updated special overrides for User ID: 3', '::1', '2025-12-24 21:15:26'),
(71, 2, 'Updated special overrides for User ID: 3', '::1', '2025-12-24 21:34:52'),
(72, 2, 'User logged out', '::1', '2025-12-24 21:34:55'),
(73, 3, 'User logged in successfully: HASAN', '::1', '2025-12-24 21:35:01'),
(74, 3, 'User logged out', '::1', '2025-12-24 21:38:30'),
(75, 2, 'User logged in successfully: System Admin', '::1', '2025-12-24 21:38:37'),
(76, 2, 'User logged in successfully: System Admin', '::1', '2025-12-25 02:38:54'),
(77, 2, 'User logged out', '::1', '2025-12-25 03:08:54'),
(78, 3, 'User logged in successfully: HASAN', '::1', '2025-12-25 03:08:59'),
(79, 3, 'User logged out', '::1', '2025-12-25 03:09:06'),
(80, 2, 'User logged in successfully: System Admin', '::1', '2025-12-25 03:09:09'),
(81, 2, 'User logged in successfully: System Admin', '::1', '2025-12-25 04:29:29'),
(82, 2, 'User logged out', '::1', '2025-12-25 04:29:34'),
(83, 2, 'User logged out', '::1', '2025-12-25 04:31:58'),
(84, 3, 'User logged in successfully: HASAN', '::1', '2025-12-25 04:32:08'),
(85, 3, 'User logged in successfully: HASAN', '::1', '2025-12-25 04:32:53'),
(86, 3, 'User logged out', '::1', '2025-12-25 04:32:58'),
(87, 2, 'User logged in successfully: System Admin', '::1', '2025-12-25 04:33:02'),
(88, 2, 'Created new user: fardaus (fff@g.com)', '::1', '2025-12-25 05:23:11'),
(89, 4, 'User logged in successfully: fardaus', '::1', '2025-12-25 05:23:45'),
(90, 2, 'User logged out', '::1', '2025-12-25 05:25:31'),
(91, 3, 'User logged in successfully: HASAN', '::1', '2025-12-25 05:25:34'),
(92, 4, 'User logged in successfully: fardaus', '::1', '2025-12-25 05:28:39'),
(93, 3, 'User logged out', '::1', '2025-12-25 05:31:12'),
(94, 2, 'User logged in successfully: System Admin', '::1', '2025-12-25 05:31:16'),
(95, 2, 'Updated special overrides for User ID: 4', '::1', '2025-12-25 05:32:26'),
(96, 4, 'Added New Item: HP G3', '::1', '2025-12-25 05:35:13'),
(97, 4, 'Applied for Annual leave (6 days)', '::1', '2025-12-25 05:37:40'),
(98, 4, 'Processed leave ID 1 as approved', '::1', '2025-12-25 05:38:06'),
(99, 2, 'Requested 1x HP G3', '::1', '2025-12-25 05:54:48'),
(100, 2, 'Processed Requisition #3 as approved', '::1', '2025-12-25 05:54:51'),
(101, 2, 'Requested 1x HP G3', '::1', '2025-12-25 05:56:39'),
(102, 2, 'Processed Requisition #4 as approved', '::1', '2025-12-25 05:56:41'),
(103, 2, 'Added New Item: jj', '::1', '2025-12-25 05:57:01'),
(104, 2, 'Added New Item: jj', '::1', '2025-12-25 05:58:39'),
(105, 2, 'Applied for Annual leave (2 days)', '::1', '2025-12-25 05:59:34'),
(106, 2, 'Processed leave ID 2 as approved', '::1', '2025-12-25 05:59:43'),
(107, 2, 'Applied for Annual leave (3 days)', '::1', '2025-12-25 06:01:53'),
(108, 2, 'Processed leave ID 3 as approved', '::1', '2025-12-25 06:02:01'),
(109, 2, 'Created new user: sakowat (sk@g.com)', '::1', '2025-12-25 06:05:13'),
(110, 5, 'User logged in successfully: sakowat', '::1', '2025-12-25 06:06:34'),
(111, 2, 'Applied for Casual leave (1 days)', '::1', '2025-12-25 06:07:34'),
(112, 2, 'Processed leave ID 4 as approved', '::1', '2025-12-25 06:07:41'),
(113, 5, 'User logged in successfully: sakowat', '::1', '2025-12-25 06:07:47'),
(114, 5, 'User logged in successfully: sakowat', '::1', '2025-12-25 06:10:09'),
(115, 2, 'Updated special overrides for User ID: 5', '::1', '2025-12-25 06:13:50'),
(116, 2, 'Applied for Sick leave (1 days)', '::1', '2025-12-25 06:14:20'),
(117, 2, 'Processed leave ID 5 as approved', '::1', '2025-12-25 06:15:58'),
(118, 2, 'Applied for Casual leave (1 days)', '::1', '2025-12-25 06:17:54'),
(119, 2, 'Processed leave ID 6 as approved', '::1', '2025-12-25 06:18:42'),
(120, 2, 'Deployed new task: fkdsfj for Project: asdkash', '::1', '2025-12-25 06:21:03'),
(121, 2, 'User logged out', '::1', '2025-12-25 06:21:47'),
(122, 3, 'User logged in successfully: HASAN', '::1', '2025-12-25 07:06:30'),
(123, 3, 'User logged out', '::1', '2025-12-25 07:06:34'),
(124, 2, 'User logged in successfully: System Admin', '::1', '2025-12-25 07:34:21'),
(125, 2, 'User logged in successfully: System Admin', '::1', '2025-12-25 07:36:28'),
(126, 3, 'User logged in successfully: HASAN', '::1', '2025-12-25 07:37:02'),
(127, 2, 'User logged in successfully: System Admin', '::1', '2025-12-27 08:05:54'),
(128, 2, 'User logged out', '::1', '2025-12-27 08:10:26'),
(129, 3, 'User logged in successfully: HASAN', '::1', '2025-12-27 08:10:29'),
(130, 3, 'User logged out', '::1', '2025-12-27 08:10:50'),
(131, 2, 'User logged in successfully: System Admin', '::1', '2025-12-27 08:10:54'),
(132, 2, 'Updated special overrides for User ID: 3', '::1', '2025-12-27 08:11:34'),
(133, 2, 'User logged out', '::1', '2025-12-27 08:11:36'),
(134, 3, 'User logged in successfully: HASAN', '::1', '2025-12-27 08:11:40'),
(135, 3, 'User logged out', '::1', '2025-12-27 08:13:05'),
(136, 2, 'User logged in successfully: System Admin', '::1', '2025-12-27 08:13:08'),
(137, 2, 'Updated special overrides for User ID: 3', '::1', '2025-12-27 08:13:29'),
(138, 2, 'User logged out', '::1', '2025-12-27 08:13:31'),
(139, 3, 'User logged in successfully: HASAN', '::1', '2025-12-27 08:13:38'),
(140, 3, 'User logged out', '::1', '2025-12-27 08:13:48'),
(141, 2, 'User logged in successfully: System Admin', '::1', '2025-12-27 08:13:53'),
(142, 2, 'Updated special overrides for User ID: 3', '::1', '2025-12-27 08:25:26'),
(143, 2, 'User logged out', '::1', '2025-12-27 08:25:33'),
(144, 3, 'User logged in successfully: HASAN', '::1', '2025-12-27 08:25:37'),
(145, 3, 'Requested 1x jj', '::1', '2025-12-27 08:26:22'),
(146, 3, 'User logged out', '::1', '2025-12-27 08:26:35'),
(147, 2, 'User logged in successfully: System Admin', '::1', '2025-12-27 08:26:38'),
(148, 2, 'Processed Requisition #5 as approved', '::1', '2025-12-27 08:26:47'),
(149, 2, 'User logged out', '::1', '2025-12-27 08:27:12'),
(150, 5, 'User logged in successfully: sakowat', '::1', '2025-12-27 08:27:34'),
(151, 5, 'User logged out', '::1', '2025-12-27 08:27:42'),
(152, 2, 'User logged in successfully: System Admin', '::1', '2025-12-27 08:27:46'),
(153, 2, 'Updated special overrides for User ID: 5', '::1', '2025-12-27 08:27:55'),
(154, 2, 'User logged out', '::1', '2025-12-27 08:27:57'),
(155, 5, 'User logged in successfully: sakowat', '::1', '2025-12-27 08:28:02'),
(156, 5, 'User logged out', '::1', '2025-12-27 08:29:42'),
(157, 2, 'User logged in successfully: System Admin', '::1', '2025-12-27 08:29:45'),
(158, 2, 'Updated special overrides for User ID: 5', '::1', '2025-12-27 08:35:07'),
(159, 2, 'User logged out', '::1', '2025-12-27 08:35:08'),
(160, 5, 'User logged in successfully: sakowat', '::1', '2025-12-27 08:35:13'),
(161, 5, 'User logged out', '::1', '2025-12-27 08:35:17'),
(162, 2, 'User logged in successfully: System Admin', '::1', '2025-12-27 08:35:24'),
(163, 2, 'Updated special overrides for User ID: 5', '::1', '2025-12-27 08:35:32'),
(164, 2, 'User logged out', '::1', '2025-12-27 08:35:34'),
(165, 5, 'User logged in successfully: sakowat', '::1', '2025-12-27 08:35:43'),
(166, 5, 'User logged out', '::1', '2025-12-27 08:36:54'),
(167, 2, 'User logged in successfully: System Admin', '::1', '2025-12-27 08:36:57'),
(168, 2, 'Updated special overrides for User ID: 5', '::1', '2025-12-27 08:37:03'),
(169, 2, 'User logged out', '::1', '2025-12-27 08:37:05'),
(170, 5, 'User logged in successfully: sakowat', '::1', '2025-12-27 08:37:09'),
(171, 5, 'User logged out', '::1', '2025-12-27 08:39:31'),
(172, 2, 'User logged in successfully: System Admin', '::1', '2025-12-27 08:39:34'),
(173, 2, 'User logged out', '::1', '2025-12-27 08:40:39'),
(174, 5, 'User logged in successfully: sakowat', '::1', '2025-12-27 08:40:43'),
(175, 5, 'User logged out', '::1', '2025-12-27 08:41:31'),
(176, 2, 'User logged in successfully: System Admin', '::1', '2025-12-27 08:41:34'),
(177, 2, 'Updated special overrides for User ID: 5', '::1', '2025-12-27 08:41:56'),
(178, 2, 'User logged out', '::1', '2025-12-27 08:41:58'),
(179, 5, 'User logged in successfully: sakowat', '::1', '2025-12-27 08:42:01'),
(180, 2, 'User logged in successfully: System Admin', '::1', '2025-12-27 11:22:07'),
(181, 2, 'User logged out', '::1', '2025-12-27 11:22:32'),
(182, 2, 'User logged in successfully: System Admin', '::1', '2025-12-27 11:22:36'),
(183, 2, 'User logged out', '::1', '2025-12-27 11:23:35'),
(184, 3, 'User logged in successfully: HASAN', '::1', '2025-12-27 11:23:38'),
(185, 3, 'User logged out', '::1', '2025-12-27 11:23:54'),
(186, 5, 'User logged in successfully: sakowat', '::1', '2025-12-27 11:24:00'),
(187, 5, 'User logged out', '::1', '2025-12-27 11:24:12'),
(188, 2, 'User logged in successfully: System Admin', '::1', '2025-12-27 11:24:15'),
(189, 2, 'User logged out', '::1', '2025-12-27 11:24:21'),
(190, 5, 'User logged in successfully: sakowat', '::1', '2025-12-27 11:24:34'),
(191, 2, 'User logged in successfully: System Admin', '::1', '2025-12-27 11:26:58'),
(192, 5, 'User logged in successfully: sakowat', '::1', '2025-12-27 11:27:58'),
(193, 2, 'User logged out', '::1', '2025-12-27 11:29:58'),
(194, 2, 'User logged in successfully: System Admin', '::1', '2025-12-28 14:21:09'),
(195, 2, 'Deployed new task: in this for Project: hello', '::1', '2025-12-28 14:21:54');

-- --------------------------------------------------------

--
-- Table structure for table `modules`
--

CREATE TABLE `modules` (
  `id` int(11) NOT NULL,
  `module_name` varchar(50) NOT NULL,
  `is_enabled` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `modules`
--

INSERT INTO `modules` (`id`, `module_name`, `is_enabled`) VALUES
(1, 'Inventory', 1),
(2, 'Requisition', 1),
(9, 'Attendance', 1),
(10, 'Leave Management', 1),
(11, 'Tasks', 1),
(12, 'Admin Override', 1),
(14, 'EI Dashboard', 1);

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` int(11) NOT NULL,
  `module_id` int(11) DEFAULT NULL,
  `permission_key` varchar(100) NOT NULL,
  `description` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `module_id`, `permission_key`, `description`) VALUES
(1, 1, 'view_inventory', 'Can view stock levels'),
(2, 1, 'manage_inventory', 'Can add/edit stock'),
(3, 2, 'submit_requisition', 'Can request items'),
(4, 2, 'approve_requisition', 'Can approve/reject requests'),
(15, NULL, 'view_attendance', 'Can access attendance portal'),
(16, NULL, 'manage_attendance', 'Can view everyone\'s attendance'),
(17, NULL, 'view_leave_management', 'Can access leave application'),
(18, NULL, 'manage_leave_management', 'Can approve or reject leaves'),
(19, NULL, 'view_tasks', 'Can view project boards and tasks'),
(20, NULL, 'manage_tasks', 'Can create and assign new tasks');

-- --------------------------------------------------------

--
-- Table structure for table `requisitions`
--

CREATE TABLE `requisitions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `item_id` int(11) DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `reason` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `processed_by` int(11) DEFAULT NULL,
  `admin_comment` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `requisitions`
--

INSERT INTO `requisitions` (`id`, `user_id`, `item_id`, `quantity`, `status`, `reason`, `created_at`, `processed_by`, `admin_comment`) VALUES
(1, 2, 2, 12, 'approved', NULL, '2025-12-24 19:49:17', NULL, NULL),
(2, 2, 2, 8, 'approved', NULL, '2025-12-24 19:54:44', 2, 'kj'),
(3, 2, 3, 1, 'approved', NULL, '2025-12-25 05:54:48', 2, ''),
(4, 2, 3, 1, 'approved', NULL, '2025-12-25 05:56:39', 2, ''),
(5, 3, 4, 1, 'approved', NULL, '2025-12-27 08:26:22', 2, '');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` int(11) NOT NULL,
  `role_name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `role_name`) VALUES
(2, 'Admin'),
(4, 'Executive'),
(3, 'HR'),
(1, 'SuperAdmin');

-- --------------------------------------------------------

--
-- Table structure for table `role_permissions`
--

CREATE TABLE `role_permissions` (
  `role_id` int(11) NOT NULL,
  `permission_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_permissions`
--

INSERT INTO `role_permissions` (`role_id`, `permission_id`) VALUES
(2, 1),
(2, 2),
(2, 3),
(2, 4),
(4, 2),
(4, 15);

-- --------------------------------------------------------

--
-- Table structure for table `tasks`
--

CREATE TABLE `tasks` (
  `id` int(11) NOT NULL,
  `project_name` varchar(255) NOT NULL,
  `task_title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `assigned_to` int(11) DEFAULT NULL,
  `priority` enum('Low','Medium','High','Urgent') DEFAULT 'Medium',
  `status` enum('Pending','In Progress','Testing','Completed') DEFAULT 'Pending',
  `progress_pct` int(11) DEFAULT 0,
  `deadline` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tasks`
--

INSERT INTO `tasks` (`id`, `project_name`, `task_title`, `description`, `assigned_to`, `priority`, `status`, `progress_pct`, `deadline`, `created_at`) VALUES
(1, 'hello', 'in this', 'hello', 3, 'Urgent', 'Pending', 15, '2025-12-25', '2025-12-25 02:39:28'),
(2, 'Web design', 'Website with elementor', 'Urgent', 4, 'Urgent', 'Pending', 0, '2025-12-29', '2025-12-25 05:42:02'),
(3, 'fsdf', 'fdsfj', 'sdfsd', 4, 'High', 'Pending', 0, '2025-12-26', '2025-12-25 06:19:14'),
(4, 'asdkash', 'fkdsfj', 'sdkfhs', 3, 'Medium', 'Pending', 0, '2025-12-26', '2025-12-25 06:21:03'),
(5, 'hello', 'in this', 'sfsd', 5, 'Urgent', 'Pending', 0, '2025-12-29', '2025-12-28 14:21:54');

-- --------------------------------------------------------

--
-- Table structure for table `task_comments`
--

CREATE TABLE `task_comments` (
  `id` int(11) NOT NULL,
  `task_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `comment` text NOT NULL,
  `progress_update` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `task_comments`
--

INSERT INTO `task_comments` (`id`, `task_id`, `user_id`, `comment`, `progress_update`, `created_at`) VALUES
(1, 1, 2, '1', 15, '2025-12-25 02:41:01'),
(2, 1, 2, 'sdf', 3, '2025-12-25 02:41:59'),
(3, 1, 4, 'I cam comlem,edjk', 15, '2025-12-25 05:39:34');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `leave_balance` int(11) DEFAULT 20,
  `device_id` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `role_id`, `created_at`, `leave_balance`, `device_id`) VALUES
(2, 'System Admin', 'admin@executivepro.com', '$2y$10$lMTHV3EBRgOv5mBkMgDAF.QfjLvqhpPR1LJ2JgFOvZmAO15MvxoOG', 1, '2025-12-24 19:08:47', 12, NULL),
(3, 'HASAN', 'hasan@g.com', '$2y$10$Ev9GZipFj0G3NgacVChB9OrUcGZ4rw3GzhY1WFxJsWdDgKBp3Lhs6', 4, '2025-12-24 20:29:53', 20, 'eebfceadae2ca0cec488070a81e1d87e'),
(4, 'fardaus', 'fff@g.com', '$2y$10$oY6BqmP6pUWdWVZ2rj0gZORx0K7nMdTxq.fwLHvjyzb0s6j/r5qnC', 4, '2025-12-25 05:23:11', 14, NULL),
(5, 'sakowat', 'sk@g.com', '$2y$10$hUhuzhM7N6dIYxx8jRWZtOS5bFhG/IRTaArecCrDYQGKye5QumtzC', 4, '2025-12-25 06:05:13', 20, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `user_permissions`
--

CREATE TABLE `user_permissions` (
  `user_id` int(11) NOT NULL,
  `permission_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_permissions`
--

INSERT INTO `user_permissions` (`user_id`, `permission_id`) VALUES
(3, 1),
(3, 3),
(3, 17),
(3, 18),
(4, 1),
(4, 2),
(4, 3),
(4, 4),
(4, 15),
(4, 16),
(4, 17),
(4, 18),
(4, 19),
(4, 20),
(5, 1),
(5, 2),
(5, 3),
(5, 15),
(5, 16),
(5, 17),
(5, 18),
(5, 19),
(5, 20);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `attendance_settings`
--
ALTER TABLE `attendance_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `inventory`
--
ALTER TABLE `inventory`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `leave_requests`
--
ALTER TABLE `leave_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `processed_by` (`processed_by`);

--
-- Indexes for table `logs`
--
ALTER TABLE `logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `modules`
--
ALTER TABLE `modules`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `module_name` (`module_name`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permission_key` (`permission_key`),
  ADD KEY `module_id` (`module_id`);

--
-- Indexes for table `requisitions`
--
ALTER TABLE `requisitions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `item_id` (`item_id`),
  ADD KEY `processed_by` (`processed_by`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `role_name` (`role_name`);

--
-- Indexes for table `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD PRIMARY KEY (`role_id`,`permission_id`),
  ADD KEY `permission_id` (`permission_id`);

--
-- Indexes for table `tasks`
--
ALTER TABLE `tasks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `assigned_to` (`assigned_to`);

--
-- Indexes for table `task_comments`
--
ALTER TABLE `task_comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `task_id` (`task_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `role_id` (`role_id`);

--
-- Indexes for table `user_permissions`
--
ALTER TABLE `user_permissions`
  ADD PRIMARY KEY (`user_id`,`permission_id`),
  ADD KEY `permission_id` (`permission_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `attendance`
--
ALTER TABLE `attendance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `attendance_settings`
--
ALTER TABLE `attendance_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `inventory`
--
ALTER TABLE `inventory`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `leave_requests`
--
ALTER TABLE `leave_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `logs`
--
ALTER TABLE `logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=196;

--
-- AUTO_INCREMENT for table `modules`
--
ALTER TABLE `modules`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `requisitions`
--
ALTER TABLE `requisitions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tasks`
--
ALTER TABLE `tasks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `task_comments`
--
ALTER TABLE `task_comments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `attendance`
--
ALTER TABLE `attendance`
  ADD CONSTRAINT `attendance_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `leave_requests`
--
ALTER TABLE `leave_requests`
  ADD CONSTRAINT `leave_requests_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `leave_requests_ibfk_2` FOREIGN KEY (`processed_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `logs`
--
ALTER TABLE `logs`
  ADD CONSTRAINT `logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `permissions`
--
ALTER TABLE `permissions`
  ADD CONSTRAINT `permissions_ibfk_1` FOREIGN KEY (`module_id`) REFERENCES `modules` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `requisitions`
--
ALTER TABLE `requisitions`
  ADD CONSTRAINT `requisitions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `requisitions_ibfk_2` FOREIGN KEY (`item_id`) REFERENCES `inventory` (`id`),
  ADD CONSTRAINT `requisitions_ibfk_3` FOREIGN KEY (`processed_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD CONSTRAINT `role_permissions_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_permissions_ibfk_2` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tasks`
--
ALTER TABLE `tasks`
  ADD CONSTRAINT `tasks_ibfk_1` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `task_comments`
--
ALTER TABLE `task_comments`
  ADD CONSTRAINT `task_comments_ibfk_1` FOREIGN KEY (`task_id`) REFERENCES `tasks` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `task_comments_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`);

--
-- Constraints for table `user_permissions`
--
ALTER TABLE `user_permissions`
  ADD CONSTRAINT `user_permissions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_permissions_ibfk_2` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
