-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 24, 2025 at 03:20 PM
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
-- Database: `manpower_tracking`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `action` varchar(100) NOT NULL,
  `table_name` varchar(50) DEFAULT NULL,
  `record_id` int(11) DEFAULT NULL,
  `old_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`old_values`)),
  `new_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`new_values`)),
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `user_id`, `action`, `table_name`, `record_id`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`) VALUES
(1, 1, 'تسجيل الدخول', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-14 11:28:46'),
(2, 1, 'تصدير بيانات المستخدمين', 'users', NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-14 11:40:09'),
(3, 1, 'تسجيل الخروج', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-14 11:49:36'),
(4, 1, 'تسجيل الدخول', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-14 11:49:45'),
(5, 1, 'إنشاء مستخدم جديد', 'users', 2, NULL, '{\"username\":\"supervisor\",\"email\":\"mohamed@example.com\",\"role\":\"supervisor\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-14 12:25:11'),
(6, 1, 'تسجيل الخروج', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-14 12:25:25'),
(7, 2, 'تسجيل الدخول', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-14 12:25:36'),
(8, 2, 'تسجيل الخروج', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-14 12:25:51'),
(9, 2, 'تسجيل الدخول', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-14 12:26:09'),
(10, 2, 'تسجيل الدخول', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 Edg/140.0.0.0', '2025-09-14 12:32:35'),
(11, 1, 'تسجيل الخروج', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 Edg/140.0.0.0', '2025-09-14 12:36:33'),
(12, 2, 'تسجيل الدخول', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 Edg/140.0.0.0', '2025-09-14 12:36:49'),
(13, 2, 'تسجيل الخروج', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 Edg/140.0.0.0', '2025-09-14 12:45:30'),
(14, 2, 'تسجيل الدخول', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 Edg/140.0.0.0', '2025-09-14 12:45:33'),
(15, 2, 'إدخال بيانات القوى العاملة', 'manpower_entries', 1, NULL, '{\"project_id\":\"2\",\"shift_id\":\"1\",\"entry_date\":\"2025-09-14\",\"total_personnel\":1,\"personnel_names\":[\"a n jnjnj\"],\"personnel_details\":[{\"name\":\"a n jnjnj\",\"employee_id\":\"\",\"position\":\"\",\"attendance_status\":\"present\",\"notes\":\"\"}],\"supervisor_notes\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 Edg/140.0.0.0', '2025-09-14 12:50:50'),
(16, 2, 'تسجيل الخروج', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 Edg/140.0.0.0', '2025-09-14 12:58:13'),
(17, 1, 'تسجيل الدخول', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 Edg/140.0.0.0', '2025-09-14 12:58:16'),
(18, 1, 'إنشاء مستخدم جديد', 'users', 3, NULL, '{\"username\":\"manager\",\"email\":\"haytham@example.com\",\"role\":\"manager\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 Edg/140.0.0.0', '2025-09-14 12:59:06'),
(19, 1, 'تسجيل الخروج', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 Edg/140.0.0.0', '2025-09-14 12:59:20'),
(20, 3, 'تسجيل الدخول', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 Edg/140.0.0.0', '2025-09-14 12:59:30'),
(21, 3, 'تحديث حالة الإدخال', 'manpower_entries', 1, '{\"approval_status\":\"pending\"}', '{\"approval_status\":\"approved\",\"comments\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 Edg/140.0.0.0', '2025-09-14 12:59:49'),
(22, 3, 'تحديث حالة الإدخال', 'manpower_entries', 1, '{\"approval_status\":\"approved\"}', '{\"approval_status\":\"approved\",\"comments\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 Edg/140.0.0.0', '2025-09-14 13:00:08'),
(23, 2, 'تسجيل الخروج', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-14 13:00:31'),
(24, 1, 'تسجيل الدخول', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-14 13:00:33'),
(25, 1, 'إنشاء مستخدم جديد', 'users', 4, NULL, '{\"username\":\"director\",\"email\":\"ali@example.com\",\"role\":\"director\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-14 13:22:14'),
(26, 1, 'تسجيل الخروج', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-14 13:22:25'),
(27, 1, 'تسجيل الدخول', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-14 13:23:22'),
(28, 1, 'تسجيل الخروج', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-14 13:24:07'),
(29, 1, 'تسجيل الدخول', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-14 13:24:45'),
(30, 1, 'إنشاء مستخدم جديد', 'users', 5, NULL, '{\"username\":\"director1\",\"email\":\"islam@example.com\",\"role\":\"director\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-14 13:25:50'),
(31, 1, 'تسجيل الخروج', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-14 13:25:57'),
(32, 5, 'تسجيل الدخول', 'users', 5, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-14 13:26:24'),
(33, 3, 'تسجيل الدخول', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 Edg/140.0.0.0', '2025-09-14 13:32:03'),
(34, 3, 'تسجيل الخروج', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 Edg/140.0.0.0', '2025-09-14 13:39:58'),
(35, 3, 'تسجيل الدخول', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 Edg/140.0.0.0', '2025-09-14 13:43:02'),
(36, 3, 'تسجيل الخروج', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 Edg/140.0.0.0', '2025-09-14 13:43:06'),
(37, 2, 'تسجيل الدخول', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 Edg/140.0.0.0', '2025-09-14 13:43:15'),
(38, 2, 'تسجيل الخروج', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 Edg/140.0.0.0', '2025-09-14 13:47:04'),
(39, 2, 'تسجيل الدخول', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 Edg/140.0.0.0', '2025-09-14 19:57:26'),
(40, 2, 'تسجيل الخروج', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 Edg/140.0.0.0', '2025-09-14 20:47:13'),
(41, 5, 'تسجيل الدخول', 'users', 5, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 Edg/140.0.0.0', '2025-09-14 20:47:16'),
(42, 2, 'تسجيل الدخول', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-14 20:51:54'),
(43, 2, 'تسجيل الخروج', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-14 21:08:51'),
(44, 5, 'تسجيل الدخول', 'users', 5, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-14 21:08:58'),
(45, 5, 'تسجيل الخروج', 'users', 5, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-14 21:12:15'),
(46, 3, 'تسجيل الدخول', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-14 21:12:29'),
(47, 3, 'تسجيل الخروج', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-14 21:18:00'),
(48, 1, 'تسجيل الدخول', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-14 21:18:06'),
(49, 1, 'إنشاء مستخدم جديد', 'users', 6, NULL, '{\"username\":\"manager2\",\"email\":\"shreif@emaple.com\",\"role\":\"manager\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-14 21:19:20'),
(50, 1, 'تسجيل الخروج', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-14 21:19:38'),
(51, 2, 'تسجيل الدخول', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 Edg/140.0.0.0', '2025-09-14 21:20:21'),
(52, 2, 'إدخال بيانات القوى العاملة', 'manpower_entries', 2, NULL, '{\"project_id\":\"2\",\"shift_id\":\"3\",\"entry_date\":\"2025-09-14\",\"total_personnel\":1,\"personnel_names\":[\"amckasmckmas\"],\"personnel_details\":[{\"name\":\"amckasmckmas\",\"employee_id\":\"akckascma\",\"position\":\"asccs\",\"attendance_status\":\"present\",\"notes\":\"acnljancljnas\"}],\"supervisor_notes\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 Edg/140.0.0.0', '2025-09-14 21:20:46'),
(53, 3, 'تسجيل الدخول', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-14 21:21:08'),
(54, 3, 'تسجيل الخروج', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-14 21:22:00'),
(55, 6, 'تسجيل الدخول', 'users', 6, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-14 21:22:03'),
(56, 6, 'تسجيل الخروج', 'users', 6, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-14 21:33:15'),
(57, 5, 'تسجيل الدخول', 'users', 5, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-14 21:33:22'),
(58, 5, 'تسجيل الخروج', 'users', 5, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-14 21:34:51'),
(59, 1, 'تسجيل الدخول', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-14 21:34:59'),
(60, 1, 'إنشاء مستخدم جديد', 'users', 7, NULL, '{\"username\":\"supervisor2\",\"email\":\"mhmod@example.com\",\"role\":\"supervisor\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-14 21:37:14'),
(61, 1, 'تسجيل الخروج', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-14 21:37:23'),
(62, 7, 'تسجيل الدخول', 'users', 7, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-14 21:37:48'),
(63, 7, 'إدخال بيانات القوى العاملة', 'manpower_entries', 3, NULL, '{\"project_id\":\"3\",\"shift_id\":\"3\",\"entry_date\":\"2025-09-14\",\"total_personnel\":3,\"personnel_names\":[\"mmmmmmmmm\",\"csacascas\",\"\\u0627\\u062d\\u0645\\u062f \\u0627\\u0644\\u0633\\u064a\\u062f\"],\"personnel_details\":[{\"name\":\"mmmmmmmmm\",\"employee_id\":\";s;sa\'a\'\",\"position\":\"asx as\",\"attendance_status\":\"present\",\"notes\":\"smd\"},{\"name\":\"csacascas\",\"employee_id\":\"acscsasa\",\"position\":\"sacasa\",\"attendance_status\":\"present\",\"notes\":\"smd\"},{\"name\":\"\\u0627\\u062d\\u0645\\u062f \\u0627\\u0644\\u0633\\u064a\\u062f\",\"employee_id\":\"1246\",\"position\":\"\\u0641\\u0631\\u062f \\u0627\\u0645\\u0646\",\"attendance_status\":\"present\",\"notes\":\"smd\"}],\"supervisor_notes\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-14 21:39:23'),
(64, 7, 'تسجيل الخروج', 'users', 7, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-14 21:39:27'),
(65, 6, 'تسجيل الدخول', 'users', 6, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-14 21:40:54'),
(66, 6, 'تسجيل الخروج', 'users', 6, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-14 21:41:21'),
(67, 3, 'تسجيل الدخول', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-14 21:41:33'),
(68, 5, 'تسجيل الدخول', 'users', 5, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-15 07:07:44'),
(69, 2, 'تسجيل الدخول', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 Edg/140.0.0.0', '2025-09-15 07:08:37'),
(70, 5, 'تسجيل الخروج', 'users', 5, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-15 07:13:46'),
(71, 5, 'تسجيل الدخول', 'users', 5, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-15 07:13:53'),
(72, 5, 'تسجيل الخروج', 'users', 5, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-15 07:30:35'),
(73, 5, 'تسجيل الدخول', 'users', 5, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-15 07:30:37'),
(74, 2, 'تسجيل الخروج', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 Edg/140.0.0.0', '2025-09-15 07:32:03'),
(75, 3, 'تسجيل الدخول', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 Edg/140.0.0.0', '2025-09-15 07:32:05'),
(76, 3, 'تسجيل الخروج', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 Edg/140.0.0.0', '2025-09-15 07:33:44'),
(77, 2, 'تسجيل الدخول', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 Edg/140.0.0.0', '2025-09-15 07:33:51'),
(78, 2, 'تسجيل الخروج', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 Edg/140.0.0.0', '2025-09-15 07:41:21'),
(79, 3, 'تسجيل الدخول', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 Edg/140.0.0.0', '2025-09-15 07:41:26'),
(80, 5, 'تسجيل الخروج', 'users', 5, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-15 07:42:28'),
(81, 5, 'تسجيل الدخول', 'users', 5, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-15 07:42:30'),
(82, 1, 'تسجيل الخروج', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-15 11:51:53'),
(83, 3, 'تسجيل الدخول', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-15 11:52:00'),
(84, 3, 'تسجيل الخروج', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-15 11:52:14'),
(85, 6, 'تسجيل الدخول', 'users', 6, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-15 11:52:22'),
(86, 6, 'تسجيل الخروج', 'users', 6, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-15 11:52:30'),
(87, 2, 'تسجيل الدخول', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-15 11:52:37'),
(88, 2, 'تسجيل الخروج', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-15 11:52:48'),
(89, 3, 'تسجيل الدخول', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-15 11:52:54'),
(90, 3, 'تسجيل الخروج', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-15 11:53:36'),
(91, 5, 'تسجيل الدخول', 'users', 5, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-15 11:53:43'),
(92, 5, 'تسجيل الخروج', 'users', 5, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-15 11:54:42'),
(93, 7, 'تسجيل الدخول', 'users', 7, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-15 11:54:47'),
(94, 7, 'إدخال بيانات القوى العاملة', 'manpower_entries', 4, NULL, '{\"project_id\":\"3\",\"shift_id\":\"1\",\"entry_date\":\"2025-09-15\",\"total_personnel\":3,\"personnel_names\":[\"hashem abdallah\",\"ahamad ezzat\",\"shrief ezzat\"],\"personnel_details\":[{\"name\":\"hashem abdallah\",\"employee_id\":\"55\",\"position\":\"\\u0641\\u0631\\u062f \\u0627\\u0645\\u0646\",\"attendance_status\":\"present\",\"notes\":\"smd2\"},{\"name\":\"ahamad ezzat\",\"employee_id\":\"77\",\"position\":\"alanl\",\"attendance_status\":\"present\",\"notes\":\"smd2\"},{\"name\":\"shrief ezzat\",\"employee_id\":\"89\",\"position\":\"ldcl\",\"attendance_status\":\"present\",\"notes\":\"smd2\"}],\"supervisor_notes\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-15 11:56:07'),
(95, 7, 'تسجيل الخروج', 'users', 7, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-15 11:56:15'),
(96, 6, 'تسجيل الدخول', 'users', 6, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-15 11:56:21'),
(97, 6, 'تسجيل الدخول', 'users', 6, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-16 07:18:21'),
(98, 6, 'تسجيل الخروج', 'users', 6, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-16 07:23:34'),
(99, 7, 'تسجيل الدخول', 'users', 7, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-16 07:23:42'),
(100, 7, 'إدخال بيانات القوى العاملة', 'manpower_entries', 5, NULL, '{\"project_id\":\"2\",\"shift_id\":\"1\",\"entry_date\":\"2025-09-16\",\"total_personnel\":1,\"personnel_names\":[\"qwqswq\"],\"personnel_details\":[{\"name\":\"qwqswq\",\"employee_id\":\"qwqxq\",\"position\":\"qxsa\",\"attendance_status\":\"present\",\"notes\":\"now\"}],\"supervisor_notes\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-16 07:24:02'),
(101, 7, 'تسجيل الخروج', 'users', 7, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-16 07:24:06'),
(102, 6, 'تسجيل الدخول', 'users', 6, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-16 07:24:15'),
(103, 6, 'تحديث حالة الإدخال', 'manpower_entries', 5, '{\"approval_status\":\"pending\"}', '{\"approval_status\":\"approved\",\"comments\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-16 07:24:59'),
(104, 6, 'تسجيل الخروج', 'users', 6, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-16 07:25:03'),
(105, 5, 'تسجيل الدخول', 'users', 5, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-16 07:25:10'),
(106, 5, 'تسجيل الخروج', 'users', 5, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-16 11:51:01'),
(107, 2, 'تسجيل الدخول', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-16 11:51:10'),
(108, 2, 'إدخال بيانات القوى العاملة', 'manpower_entries', 6, NULL, '{\"project_id\":\"2\",\"shift_id\":\"2\",\"entry_date\":\"2025-09-16\",\"total_personnel\":1,\"personnel_names\":[\"fdvaf\"],\"personnel_details\":[{\"name\":\"fdvaf\",\"employee_id\":\"ms v\",\"position\":\"fdkmvak\",\"attendance_status\":\"present\",\"notes\":\"dfvfda\"}],\"supervisor_notes\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-16 11:58:04'),
(109, 2, 'تسجيل الخروج', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-16 11:58:11'),
(110, 3, 'تسجيل الدخول', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-16 11:58:17'),
(111, 3, 'تسجيل الخروج', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-16 11:58:35'),
(112, 6, 'تسجيل الدخول', 'users', 6, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-16 11:58:46'),
(113, 6, 'تحديث حالة الإدخال', 'manpower_entries', 4, '{\"approval_status\":\"pending\"}', '{\"approval_status\":\"approved\",\"comments\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-16 11:59:10'),
(114, 6, 'تسجيل الخروج', 'users', 6, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-16 11:59:15'),
(115, 5, 'تسجيل الدخول', 'users', 5, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-16 11:59:24'),
(116, 5, 'تسجيل الخروج', 'users', 5, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-16 11:59:43'),
(117, 3, 'تسجيل الدخول', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-16 12:01:07'),
(118, 3, 'تسجيل الخروج', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-16 12:06:18'),
(119, 2, 'تسجيل الدخول', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-16 12:06:25'),
(120, 2, 'تسجيل الخروج', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-16 12:11:51'),
(121, 1, 'تسجيل الدخول', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-16 12:12:00'),
(122, 1, 'تصدير بيانات المستخدمين', 'users', NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-16 12:12:15'),
(123, 1, 'تسجيل الخروج', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-16 12:18:29'),
(124, 2, 'تسجيل الدخول', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-16 12:18:37'),
(125, 2, 'تسجيل الخروج', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-16 12:18:48'),
(126, 3, 'تسجيل الدخول', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-16 12:18:55'),
(127, 3, 'تحديث حالة الإدخال', 'manpower_entries', 6, '{\"approval_status\":\"pending\"}', '{\"approval_status\":\"approved\",\"comments\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-16 12:21:11'),
(128, 3, 'تسجيل الخروج', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-16 12:21:16'),
(129, 5, 'تسجيل الدخول', 'users', 5, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-16 12:21:54'),
(130, 3, 'تسجيل الدخول', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 Edg/140.0.0.0', '2025-09-16 18:26:16'),
(131, 2, 'تسجيل الدخول', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-17 09:24:58'),
(132, 2, 'تسجيل الخروج', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-17 10:26:17'),
(133, 7, 'تسجيل الدخول', 'users', 7, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-17 10:26:33'),
(134, 2, 'تسجيل الدخول', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 Edg/140.0.0.0', '2025-09-17 11:36:12'),
(135, 2, 'تسجيل الخروج', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 Edg/140.0.0.0', '2025-09-17 11:50:32'),
(136, 3, 'تسجيل الدخول', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 Edg/140.0.0.0', '2025-09-17 11:50:42'),
(137, 3, 'تسجيل الخروج', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 Edg/140.0.0.0', '2025-09-17 11:56:01'),
(138, 7, 'تسجيل الخروج', 'users', 7, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-17 11:56:11'),
(139, 6, 'تسجيل الدخول', 'users', 6, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-17 11:56:19'),
(140, 6, 'تسجيل الخروج', 'users', 6, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-17 11:56:31'),
(141, 3, 'تسجيل الدخول', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-17 11:56:38'),
(142, 3, 'تسجيل الخروج', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-17 11:57:10'),
(143, 2, 'تسجيل الدخول', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-17 11:57:16'),
(144, 2, 'إدخال بيانات القوى العاملة', 'manpower_entries', 7, NULL, '{\"project_id\":\"2\",\"shift_id\":\"1\",\"entry_date\":\"2025-09-17\",\"total_personnel\":3,\"personnel_names\":[\"mxkkmasxk\",\"skamckmakc\",\"akmca;sm;c\"],\"personnel_details\":[{\"name\":\"mxkkmasxk\",\"employee_id\":\"\",\"assignment_type\":\"external_assignment\",\"position\":\"\\u0645\\u0634\\u0631\\u0641\",\"security_point_id\":\"11\",\"attendance_status\":\"present\",\"notes\":\"\"},{\"name\":\"skamckmakc\",\"employee_id\":\"5699\",\"assignment_type\":\"company_management\",\"position\":\"\\u0641\\u0631\\u062f \\u0627\\u0645\\u0646\",\"security_point_id\":\"12\",\"attendance_status\":\"present\",\"notes\":\"\"},{\"name\":\"akmca;sm;c\",\"employee_id\":\"\",\"assignment_type\":\"external_assignment\",\"position\":\"\\u0641\\u0631\\u062f \\u0627\\u0645\\u0646\",\"security_point_id\":\"18\",\"attendance_status\":\"present\",\"notes\":\"\"}],\"supervisor_notes\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-17 11:58:26'),
(145, 2, 'تسجيل الخروج', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-17 11:58:32'),
(146, 3, 'تسجيل الدخول', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-17 11:58:39'),
(147, 3, 'تعديل إدخال القوى العاملة', 'manpower_entries', 7, NULL, '{\"updated_by_manager\":true}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-17 12:18:48'),
(148, 3, 'تحديث حالة الإدخال', 'manpower_entries', 7, '{\"approval_status\":\"pending\"}', '{\"approval_status\":\"approved\",\"comments\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-17 12:19:01'),
(149, 3, 'تسجيل الخروج', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-17 13:16:20'),
(150, 2, 'تسجيل الدخول', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-17 13:16:37'),
(151, 2, 'إدخال بيانات القوى العاملة', 'manpower_entries', 8, NULL, '{\"project_id\":\"2\",\"shift_id\":\"2\",\"entry_date\":\"2025-09-17\",\"total_personnel\":2,\"personnel_names\":[\"jknkjnjk\",\"bhkbkb\"],\"personnel_details\":[{\"name\":\"jknkjnjk\",\"employee_id\":\"\",\"assignment_type\":\"external_assignment\",\"position\":\"\\u0645\\u0634\\u0631\\u0641\",\"security_point_id\":\"\",\"attendance_status\":\"present\",\"notes\":\"\"},{\"name\":\"bhkbkb\",\"employee_id\":\"\",\"assignment_type\":\"\",\"position\":\"\\u0645\\u0634\\u0631\\u0641\",\"security_point_id\":\"\",\"attendance_status\":\"present\",\"notes\":\"\"}],\"supervisor_notes\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-17 13:18:51'),
(152, 2, 'تسجيل الخروج', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-17 13:18:58'),
(153, 3, 'تسجيل الدخول', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-17 13:19:05'),
(154, 3, 'تعديل إدخال القوى العاملة', 'manpower_entries', 8, NULL, '{\"updated_by_manager\":true}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-17 13:19:56'),
(155, 3, 'تسجيل الخروج', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-17 13:21:11'),
(156, 2, 'تسجيل الدخول', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-17 13:21:18'),
(157, 2, 'تسجيل الدخول', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-18 10:52:32'),
(158, 2, 'تسجيل الخروج', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-18 10:56:00'),
(159, 1, 'تسجيل الدخول', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-18 10:56:07'),
(160, 1, 'تسجيل الخروج', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-18 10:57:54'),
(161, 3, 'تسجيل الدخول', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-18 10:57:57'),
(162, 3, 'تسجيل الخروج', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-18 10:58:10'),
(163, 7, 'تسجيل الدخول', 'users', 7, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-18 10:58:17'),
(164, 7, 'تسجيل الخروج', 'users', 7, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-18 11:00:07'),
(165, 1, 'تسجيل الدخول', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-18 11:00:14'),
(166, 1, 'تسجيل الخروج', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-18 11:00:42'),
(167, 2, 'تسجيل الدخول', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-18 11:00:49'),
(168, 2, 'تسجيل الخروج', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-18 11:06:11'),
(169, 1, 'تسجيل الدخول', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-18 11:06:16'),
(170, 1, 'تسجيل الخروج', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-18 11:06:23'),
(171, 3, 'تسجيل الدخول', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-18 11:06:29'),
(172, 3, 'تسجيل الخروج', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-18 11:07:33'),
(173, 1, 'تسجيل الدخول', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-18 11:07:40'),
(174, 1, 'تسجيل الخروج', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-18 11:08:56'),
(175, 5, 'تسجيل الدخول', 'users', 5, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-18 11:09:04'),
(176, 5, 'تسجيل الخروج', 'users', 5, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-18 11:09:45'),
(177, 2, 'تسجيل الدخول', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-18 11:09:53'),
(178, 2, 'تسجيل الخروج', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-18 11:12:48'),
(179, 5, 'تسجيل الدخول', 'users', 5, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-18 11:12:54'),
(180, 5, 'تسجيل الخروج', 'users', 5, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-18 11:13:02'),
(181, 2, 'تسجيل الدخول', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-18 11:13:15'),
(182, 2, 'تسجيل الخروج', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-18 11:13:41'),
(183, 5, 'تسجيل الدخول', 'users', 5, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-18 11:13:47'),
(184, 5, 'تسجيل الخروج', 'users', 5, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-18 11:15:02'),
(185, 2, 'تسجيل الدخول', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-18 11:15:07'),
(186, 2, 'تسجيل الدخول', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-18 12:49:19'),
(187, 2, 'إدخال بيانات القوى العاملة', 'manpower_entries', 9, NULL, '{\"project_id\":\"2\",\"shift_id\":\"1\",\"entry_date\":\"2025-09-18\",\"total_personnel\":3,\"personnel_names\":[\"zcdvs\",\"zxz\\\\\",\"\\\\zx\\\\zx\\\\\"],\"personnel_details\":[{\"name\":\"zcdvs\",\"employee_id\":\"\",\"assignment_type\":\"\",\"position\":\"\\u0645\\u0634\\u0631\\u0641\",\"security_point_id\":\"11\",\"attendance_status\":\"present\",\"notes\":\"\"},{\"name\":\"zxz\\\\\",\"employee_id\":\"\",\"assignment_type\":\"\",\"position\":\"\\u0641\\u0631\\u062f \\u0627\\u0645\\u0646\",\"security_point_id\":\"\",\"attendance_status\":\"present\",\"notes\":\"\"},{\"name\":\"\\\\zx\\\\zx\\\\\",\"employee_id\":\"\",\"assignment_type\":\"\",\"position\":\"\",\"security_point_id\":\"\",\"attendance_status\":\"present\",\"notes\":\"\"}],\"supervisor_notes\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-18 12:52:57'),
(188, 2, 'تسجيل الخروج', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-18 12:53:11'),
(189, 3, 'تسجيل الدخول', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-18 12:53:19'),
(190, 3, 'تحديث حالة الإدخال', 'manpower_entries', 9, '{\"approval_status\":\"pending\"}', '{\"approval_status\":\"approved\",\"comments\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-18 12:54:08'),
(191, 3, 'تسجيل الخروج', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-18 12:54:14'),
(192, 5, 'تسجيل الدخول', 'users', 5, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-18 12:54:21'),
(193, 5, 'تسجيل الخروج', 'users', 5, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-18 12:55:41'),
(194, 2, 'تسجيل الدخول', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-18 12:55:48'),
(195, 2, 'تسجيل الدخول', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 Edg/140.0.0.0', '2025-09-18 22:37:52'),
(196, 2, 'تسجيل الخروج', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 Edg/140.0.0.0', '2025-09-18 22:54:49'),
(197, 2, 'تسجيل الدخول', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 Edg/140.0.0.0', '2025-09-18 22:54:51'),
(198, 2, 'تسجيل الدخول', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-18 23:00:09'),
(199, 1, 'تسجيل الدخول', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 Edg/140.0.0.0', '2025-09-18 23:05:42'),
(200, 1, 'تسجيل الخروج', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 Edg/140.0.0.0', '2025-09-18 23:05:53'),
(201, 5, 'تسجيل الدخول', 'users', 5, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 Edg/140.0.0.0', '2025-09-18 23:06:00'),
(202, 5, 'تسجيل الخروج', 'users', 5, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 Edg/140.0.0.0', '2025-09-18 23:06:07'),
(203, 5, 'تسجيل الدخول', 'users', 5, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 Edg/140.0.0.0', '2025-09-18 23:06:42'),
(204, 5, 'تسجيل الخروج', 'users', 5, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 Edg/140.0.0.0', '2025-09-18 23:06:47'),
(205, 2, 'تسجيل الدخول', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 Edg/140.0.0.0', '2025-09-18 23:06:54'),
(206, 2, 'تسجيل الدخول', 'users', 2, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-19 21:38:06'),
(207, 1, 'تسجيل الدخول', 'users', 1, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 Edg/140.0.0.0', '2025-09-19 21:41:00'),
(208, 1, 'تسجيل الخروج', 'users', 1, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 Edg/140.0.0.0', '2025-09-19 21:42:34'),
(209, 2, 'تسجيل الدخول', 'users', 2, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 Edg/140.0.0.0', '2025-09-19 21:43:16'),
(210, 1, 'تسجيل الدخول', 'users', 1, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 Edg/140.0.0.0', '2025-09-19 21:58:43'),
(211, 1, 'تسجيل الدخول', 'users', 1, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 Edg/140.0.0.0', '2025-09-19 21:59:00'),
(212, 1, 'تسجيل الدخول', 'users', 1, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 Edg/140.0.0.0', '2025-09-19 21:59:04'),
(213, 2, 'تسجيل الدخول', 'users', 2, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 Edg/140.0.0.0', '2025-09-19 21:59:19'),
(214, 1, 'تسجيل الدخول', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-19 22:10:34'),
(215, 1, 'تسجيل الدخول', 'users', 1, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 Edg/140.0.0.0', '2025-09-19 22:15:45'),
(216, 1, 'تسجيل الدخول', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-19 22:18:44'),
(217, 2, 'تسجيل الدخول', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-19 22:19:03'),
(218, 2, 'تسجيل الدخول', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-19 22:19:17'),
(219, 3, 'تسجيل الدخول', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-19 22:20:08'),
(220, 1, 'تسجيل الدخول', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-19 22:23:23'),
(221, 1, 'تسجيل الخروج', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-19 22:23:43');
INSERT INTO `activity_logs` (`id`, `user_id`, `action`, `table_name`, `record_id`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`) VALUES
(222, 1, 'تسجيل الدخول', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 17:18:20'),
(223, 1, 'تسجيل الخروج', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 17:18:33'),
(224, 3, 'تسجيل الدخول', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 17:18:43'),
(225, 2, 'تسجيل الدخول', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 17:19:02'),
(226, 1, 'تسجيل الدخول', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 17:22:18'),
(227, 1, 'تسجيل الدخول', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 17:23:02'),
(228, 3, 'تسجيل الدخول', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 17:23:25'),
(229, 5, 'تسجيل الدخول', 'users', 5, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 17:23:39'),
(230, 5, 'تسجيل الخروج', 'users', 5, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 17:23:51'),
(231, 1, 'تسجيل الدخول', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 17:23:54'),
(232, 1, 'تسجيل الدخول', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 17:31:04'),
(233, 1, 'تسجيل الخروج', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 17:31:39'),
(234, 3, 'تسجيل الدخول', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 17:31:49'),
(235, 3, 'تسجيل الخروج', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 17:31:57'),
(236, 2, 'تسجيل الدخول', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 17:32:06'),
(237, 2, 'تسجيل الدخول', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 17:32:16'),
(238, 2, 'تسجيل الدخول', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 17:32:49'),
(239, 2, 'تسجيل الدخول', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 17:33:03'),
(240, 1, 'تسجيل الدخول', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 17:35:18'),
(241, 1, 'تسجيل الخروج', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 17:35:33'),
(242, 2, 'تسجيل الدخول', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 17:35:39'),
(243, 3, 'تسجيل الدخول', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 17:35:46'),
(244, 3, 'تسجيل الخروج', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 17:37:34'),
(245, 2, 'تسجيل الدخول', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 17:37:40'),
(246, 1, 'تسجيل الدخول', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 17:37:41'),
(247, 7, 'تسجيل الدخول', 'users', 7, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 17:37:52'),
(248, 1, 'تسجيل الدخول', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 Edg/140.0.0.0', '2025-09-20 17:39:09'),
(249, 1, 'إنشاء مستخدم جديد', 'users', 8, NULL, '{\"username\":\"mhmd\",\"email\":\"hd@example.com\",\"role\":\"supervisor\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 Edg/140.0.0.0', '2025-09-20 17:40:38'),
(250, 1, 'تسجيل الخروج', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 Edg/140.0.0.0', '2025-09-20 17:40:50'),
(251, 8, 'تسجيل الدخول', 'users', 8, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 Edg/140.0.0.0', '2025-09-20 17:41:01'),
(252, 1, 'تسجيل الدخول', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 Edg/140.0.0.0', '2025-09-20 17:41:04'),
(253, 8, 'تسجيل الدخول', 'users', 8, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 Edg/140.0.0.0', '2025-09-20 17:41:20'),
(254, 2, 'تسجيل الدخول', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-20 17:50:29'),
(255, 2, 'تسجيل الدخول', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 Edg/140.0.0.0', '2025-09-20 17:51:23'),
(256, 2, 'تسجيل الدخول', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-22 08:10:46'),
(257, 2, 'تسجيل الخروج', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-22 08:10:52'),
(258, 7, 'تسجيل الدخول', 'users', 7, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-22 08:10:59'),
(259, 1, 'تسجيل الدخول', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-22 08:11:02'),
(260, 7, 'تسجيل الدخول', 'users', 7, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-22 08:13:32'),
(261, 7, 'تسجيل الدخول', 'users', 7, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-22 08:14:00'),
(262, 7, 'تسجيل الدخول', 'users', 7, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-22 08:14:09'),
(263, 7, 'تسجيل الدخول', 'users', 7, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-22 08:15:50'),
(264, 2, 'تسجيل الدخول', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-22 08:16:00'),
(265, 2, 'تسجيل الدخول', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-22 10:24:52'),
(266, 2, 'تسجيل الخروج', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-22 10:54:05'),
(267, 1, 'تسجيل الدخول', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-22 10:54:13'),
(268, 3, 'تسجيل الدخول', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-22 10:54:24'),
(269, 3, 'تسجيل الخروج', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-22 10:57:28'),
(270, 2, 'تسجيل الدخول', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-22 10:57:35'),
(271, 2, 'تسجيل الخروج', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-22 11:11:50'),
(272, 3, 'تسجيل الدخول', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-22 11:11:58'),
(273, 3, 'تسجيل الخروج', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-22 11:13:22'),
(274, 2, 'تسجيل الدخول', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-22 11:13:28'),
(275, 2, 'تسجيل الخروج', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-22 11:20:52'),
(276, 3, 'تسجيل الدخول', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-22 11:21:05'),
(277, 3, 'تسجيل الخروج', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-22 11:23:32'),
(278, 2, 'تسجيل الدخول', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-22 11:23:39'),
(279, 2, 'تسجيل الخروج', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-22 11:25:44'),
(280, 3, 'تسجيل الدخول', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-22 11:25:50'),
(281, 3, 'تسجيل الخروج', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Linux; Android 13; SM-G981B) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Mobile Safari/537.36', '2025-09-22 11:26:49'),
(282, 5, 'تسجيل الدخول', 'users', 5, NULL, NULL, '::1', 'Mozilla/5.0 (Linux; Android 13; SM-G981B) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Mobile Safari/537.36', '2025-09-22 11:26:54'),
(283, 5, 'تسجيل الخروج', 'users', 5, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-22 11:31:55'),
(284, 2, 'تسجيل الدخول', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-22 11:32:02'),
(285, 3, 'تسجيل الدخول', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-22 11:34:34'),
(286, 3, 'تسجيل الخروج', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-22 11:50:08'),
(287, 2, 'تسجيل الدخول', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-22 11:50:15'),
(288, 2, 'تسجيل الخروج', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-22 11:50:26'),
(289, 3, 'تسجيل الدخول', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-22 11:50:33'),
(290, 3, 'تسجيل الخروج', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-22 12:05:12'),
(291, 1, 'تسجيل الدخول', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-22 12:05:14'),
(292, 1, 'تسجيل الخروج', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-22 12:06:56'),
(293, 1, 'تسجيل الدخول', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-22 12:06:57'),
(294, 1, 'تسجيل الدخول', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-22 12:07:04'),
(295, 1, 'تسجيل الخروج', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-22 12:17:26'),
(296, 3, 'تسجيل الدخول', 'users', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-22 12:17:32'),
(297, 2, 'تسجيل الدخول', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-23 07:44:15'),
(298, 2, 'تسجيل الخروج', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-23 07:46:03'),
(299, 7, 'تسجيل الدخول', 'users', 7, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-23 07:46:16'),
(300, 5, 'تسجيل الخروج', 'users', 5, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-23 07:59:39'),
(301, 1, 'تسجيل الدخول', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-23 07:59:44'),
(302, 1, 'تسجيل الخروج', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-23 08:02:37'),
(303, 2, 'تسجيل الدخول', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-23 08:02:48'),
(304, 2, 'تسجيل الخروج', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-23 08:32:24'),
(305, 2, 'تسجيل الدخول', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-23 08:32:29'),
(306, 1, 'تسجيل الدخول', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-23 10:19:41'),
(307, 1, 'تسجيل الخروج', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-23 10:19:45'),
(308, 2, 'تسجيل الدخول', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-23 10:19:50'),
(309, 2, 'تسجيل الخروج', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-23 10:22:13'),
(310, 2, 'تسجيل الدخول', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-23 10:22:21'),
(311, 2, 'إدخال بيانات القوى العاملة', 'manpower_entries', 10, NULL, '{\"project_id\":\"2\",\"shift_id\":\"5\",\"entry_date\":\"2025-09-23\",\"total_personnel\":1,\"personnel_names\":[\"\\u0646\\u0626\\u0621\\u0644\\u0627\\u0624\\u0627\"],\"personnel_details\":[{\"name\":\"\\u0646\\u0626\\u0621\\u0644\\u0627\\u0624\\u0627\",\"employee_id\":\"254\",\"position\":\"\\u0645\\u0634\\u0631\\u0641\",\"attendance_status\":\"present\",\"notes\":\"\"}],\"supervisor_notes\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-23 11:03:47'),
(312, 2, 'إدخال بيانات القوى العاملة', 'manpower_entries', 11, NULL, '{\"project_id\":\"2\",\"shift_id\":\"4\",\"entry_date\":\"2025-09-23\",\"total_personnel\":1,\"personnel_names\":[\"\\u0633\\u0639\\u0648\\u062f\"],\"personnel_details\":[{\"name\":\"\\u0633\\u0639\\u0648\\u062f\",\"employee_id\":\"354\",\"position\":\"\\u0641\\u0631\\u062f \\u0627\\u0645\\u0646\",\"attendance_status\":\"present\",\"notes\":\"\"}],\"supervisor_notes\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-23 11:04:42'),
(313, 2, 'إدخال بيانات القوى العاملة', 'manpower_entries', 12, NULL, '{\"project_id\":\"2\",\"shift_id\":\"6\",\"entry_date\":\"2025-09-23\",\"total_personnel\":1,\"personnel_names\":[\"\\u0646\\u0626\\u0621\\u0644\\u0627\\u0624\\u0627\"],\"personnel_details\":[{\"name\":\"\\u0646\\u0626\\u0621\\u0644\\u0627\\u0624\\u0627\",\"employee_id\":\"358\",\"position\":\"\\u0641\\u0631\\u062f \\u0627\\u0645\\u0646\",\"attendance_status\":\"present\",\"notes\":\"\"}],\"supervisor_notes\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-23 11:07:59'),
(314, 2, 'إدخال بيانات القوى العاملة', 'manpower_entries', 13, NULL, '{\"project_id\":\"2\",\"shift_id\":\"6\",\"entry_date\":\"2025-01-01\",\"total_personnel\":1,\"personnel_names\":[\"\\u0633\\u0646\\u064a\\u062a\\u0644\\u0627\\u0646\\u064a\"],\"personnel_details\":[{\"name\":\"\\u0633\\u0646\\u064a\\u062a\\u0644\\u0627\\u0646\\u064a\",\"employee_id\":\"658\",\"position\":\"\\u0641\\u0631\\u062f \\u0627\\u0645\\u0646\",\"attendance_status\":\"present\",\"notes\":\"\"}],\"supervisor_notes\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-23 11:08:30'),
(315, 2, 'إدخال بيانات القوى العاملة', 'manpower_entries', 14, NULL, '{\"project_id\":\"2\",\"shift_id\":\"1\",\"entry_date\":\"2025-07-23\",\"total_personnel\":1,\"personnel_names\":[\"\\u0633\\u0647\"],\"personnel_details\":[{\"name\":\"\\u0633\\u0647\",\"employee_id\":\"555\",\"position\":\"\\u0645\\u0634\\u0631\\u0641\",\"attendance_status\":\"present\",\"notes\":\"\"}],\"supervisor_notes\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-23 11:09:27'),
(316, 2, 'إدخال بيانات القوى العاملة', 'manpower_entries', 15, NULL, '{\"project_id\":\"2\",\"shift_id\":\"5\",\"entry_date\":\"2025-09-20\",\"total_personnel\":1,\"personnel_names\":[\"\\u0633\\u0647\"],\"personnel_details\":[{\"name\":\"\\u0633\\u0647\",\"employee_id\":\"\",\"position\":\"\\u0641\\u0631\\u062f \\u0627\\u0645\\u0646\",\"attendance_status\":\"present\",\"notes\":\"\\u0627\\u0646\\u0644\\u0627\\u0627\\u062a\"}],\"supervisor_notes\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-23 11:13:48'),
(317, 2, 'إدخال بيانات القوى العاملة', 'manpower_entries', 16, NULL, '{\"project_id\":\"2\",\"shift_id\":\"4\",\"entry_date\":\"2025-09-15\",\"total_personnel\":1,\"personnel_names\":[\"\\u0633\\u0639\\u0648\\u062f\"],\"personnel_details\":[{\"name\":\"\\u0633\\u0639\\u0648\\u062f\",\"employee_id\":\"5555\",\"position\":\"\\u0645\\u0634\\u0631\\u0641\",\"attendance_status\":\"present\",\"notes\":\"\"}],\"supervisor_notes\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-23 11:14:39'),
(318, 2, 'إدخال بيانات القوى العاملة', 'manpower_entries', 17, NULL, '{\"project_id\":\"2\",\"shift_id\":\"4\",\"entry_date\":\"2024-09-23\",\"total_personnel\":1,\"personnel_names\":[\"\\u0646\\u0626\\u0621\\u0644\\u0627\\u0624\\u0627\"],\"personnel_details\":[{\"name\":\"\\u0646\\u0626\\u0621\\u0644\\u0627\\u0624\\u0627\",\"employee_id\":\"25\",\"position\":\"\\u0645\\u0634\\u0631\\u0641\",\"attendance_status\":\"present\",\"notes\":\"\"}],\"supervisor_notes\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-23 11:17:47'),
(319, 2, 'إدخال بيانات القوى العاملة', 'manpower_entries', 18, NULL, '{\"project_id\":\"2\",\"shift_id\":\"1\",\"entry_date\":\"2025-09-23\",\"total_personnel\":1,\"personnel_names\":[\"\\u0646\\u0626\\u0621\\u0644\\u0627\\u0624\\u0627\"],\"personnel_details\":[{\"name\":\"\\u0646\\u0626\\u0621\\u0644\\u0627\\u0624\\u0627\",\"employee_id\":\"555\",\"position\":\"\\u0645\\u0634\\u0631\\u0641\",\"attendance_status\":\"present\",\"notes\":\"\"}],\"supervisor_notes\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-23 11:20:07'),
(320, 2, 'إدخال بيانات القوى العاملة', 'manpower_entries', 19, NULL, '{\"project_id\":\"2\",\"shift_id\":\"1\",\"entry_date\":\"2022-09-23\",\"total_personnel\":1,\"personnel_names\":[\"\\u0633\\u0647\"],\"personnel_details\":[{\"name\":\"\\u0633\\u0647\",\"employee_id\":\"555\",\"position\":\"\\u0645\\u0634\\u0631\\u0641\",\"attendance_status\":\"present\",\"notes\":\"\"}],\"supervisor_notes\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-23 11:21:10'),
(321, 2, 'إدخال بيانات القوى العاملة', 'manpower_entries', 20, NULL, '{\"project_id\":\"2\",\"shift_id\":\"1\",\"entry_date\":\"2018-09-23\",\"total_personnel\":1,\"personnel_names\":[\"ugd\"],\"personnel_details\":[{\"name\":\"ugd\",\"employee_id\":\"555\",\"position\":\"\\u0645\\u0634\\u0631\\u0641\",\"attendance_status\":\"absent\",\"notes\":\"\\u062a\\u0631\\u062a\"}],\"supervisor_notes\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-23 11:32:00'),
(322, 2, 'إدخال بيانات القوى العاملة', 'manpower_entries', 21, NULL, '{\"project_id\":\"2\",\"shift_id\":\"4\",\"entry_date\":\"2024-12-29\",\"total_personnel\":1,\"personnel_names\":[\"\\u0633\\u0647\"],\"personnel_details\":[{\"name\":\"\\u0633\\u0647\",\"employee_id\":\"5684\",\"position\":\"\\u0645\\u0634\\u0631\\u0641\",\"attendance_status\":\"present\",\"notes\":\"\"}],\"supervisor_notes\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-23 11:32:29'),
(323, 2, 'إدخال بيانات القوى العاملة', 'manpower_entries', 22, NULL, '{\"project_id\":\"2\",\"shift_id\":\"4\",\"entry_date\":\"2001-01-01\",\"total_personnel\":1,\"personnel_names\":[\"\\u0627\\u062d\\u0645\\u062f\"],\"personnel_details\":[{\"name\":\"\\u0627\\u062d\\u0645\\u062f\",\"employee_id\":\"555\",\"position\":\"\\u0645\\u0634\\u0631\\u0641\",\"attendance_status\":\"present\",\"notes\":\"\"}],\"supervisor_notes\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-23 11:33:20'),
(324, 2, 'إدخال بيانات القوى العاملة', 'manpower_entries', 23, NULL, '{\"project_id\":\"2\",\"shift_id\":\"4\",\"entry_date\":\"2023-01-02\",\"total_personnel\":1,\"personnel_names\":[\"\\u0633\\u0647\"],\"personnel_details\":[{\"name\":\"\\u0633\\u0647\",\"employee_id\":\"\",\"position\":\"\\u0645\\u0634\\u0631\\u0641\",\"attendance_status\":\"present\",\"notes\":\"\"}],\"supervisor_notes\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-23 11:34:26'),
(325, 2, 'إدخال بيانات القوى العاملة', 'manpower_entries', 24, NULL, '{\"project_id\":\"2\",\"shift_id\":\"1\",\"entry_date\":\"2024-09-14\",\"total_personnel\":1,\"personnel_names\":[\"\\u0627\\u062d\\u0645\\u062f\\u062f\\u062f\\u062f\"],\"personnel_details\":[{\"name\":\"\\u0627\\u062d\\u0645\\u062f\\u062f\\u062f\\u062f\",\"employee_id\":\"\",\"position\":\"\\u0645\\u0634\\u0631\\u0641\",\"attendance_status\":\"present\",\"notes\":\"\"}],\"supervisor_notes\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-23 11:38:55'),
(326, 2, 'إدخال بيانات القوى العاملة', 'manpower_entries', 25, NULL, '{\"project_id\":\"2\",\"shift_id\":\"4\",\"entry_date\":\"2023-09-26\",\"total_personnel\":1,\"personnel_names\":[\"\\u0633\\u0647\\u0648\\u0636\"],\"personnel_details\":[{\"name\":\"\\u0633\\u0647\\u0648\\u0636\",\"employee_id\":\"555\",\"position\":\"\\u0645\\u0634\\u0631\\u0641\",\"attendance_status\":\"present\",\"notes\":\"\"}],\"supervisor_notes\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-23 11:42:02'),
(327, 2, 'إدخال بيانات القوى العاملة', 'manpower_entries', 26, NULL, '{\"project_id\":\"2\",\"shift_id\":\"1\",\"entry_date\":\"2024-09-04\",\"total_personnel\":1,\"personnel_names\":[\"\\u0646\\u0626\\u0621\\u0644\\u0627\\u0624\\u0627\"],\"personnel_details\":[{\"name\":\"\\u0646\\u0626\\u0621\\u0644\\u0627\\u0624\\u0627\",\"employee_id\":\"555\",\"position\":\"\\u0645\\u0634\\u0631\\u0641\",\"attendance_status\":\"present\",\"notes\":\"\"}],\"supervisor_notes\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-23 11:56:15'),
(328, 2, 'تسجيل الخروج', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-23 12:47:19'),
(329, 1, 'تسجيل الدخول', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-23 12:47:20'),
(330, 1, 'تسجيل الخروج', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-23 12:47:27'),
(331, 2, 'تسجيل الدخول', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-23 12:47:33'),
(332, 2, 'تسجيل الدخول', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-24 08:53:56'),
(333, 2, 'تسجيل الدخول', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-24 09:06:29'),
(334, 2, 'تسجيل الدخول', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-24 09:15:33'),
(335, 1, 'تسجيل الدخول', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-24 10:12:20'),
(336, 1, 'تسجيل الخروج', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-24 10:12:53'),
(337, 2, 'تسجيل الدخول', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-24 10:12:56'),
(338, 2, 'تسجيل الخروج', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-24 11:12:08'),
(339, 2, 'تسجيل الدخول', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-24 11:12:15'),
(340, 2, 'تسجيل الخروج', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-24 11:35:29'),
(341, 1, 'تسجيل الدخول', 'users', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-24 11:35:31'),
(342, 2, 'تسجيل الدخول', 'users', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-24 11:37:25'),
(343, 2, 'إدخال بيانات القوى العاملة', 'manpower_entries', 30, NULL, '{\"project_id\":\"9\",\"shift_id\":\"1\",\"entry_date\":\"2025-09-24\",\"total_personnel\":1,\"personnel_names\":[\"\\u0625\\u0628\\u0631\\u0627\\u0647\\u064a\\u0645 \\u0623\\u062d\\u0645\\u062f \\u0645\\u062d\\u0645\\u062f \\u062e\\u0644\\u064a\\u0644\"],\"personnel_details\":[{\"name\":\"\\u0625\\u0628\\u0631\\u0627\\u0647\\u064a\\u0645 \\u0623\\u062d\\u0645\\u062f \\u0645\\u062d\\u0645\\u062f \\u062e\\u0644\\u064a\\u0644\",\"employee_id\":\"55\",\"position\":\"\\u0633\\u0627\\u0626\\u0642\",\"attendance_status\":\"present\",\"notes\":\"\"}],\"supervisor_notes\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-24 13:04:30'),
(344, 2, 'إدخال بيانات القوى العاملة', 'manpower_entries', 31, NULL, '{\"project_id\":\"9\",\"shift_id\":\"1\",\"entry_date\":\"2025-06-24\",\"total_personnel\":2,\"personnel_names\":[\"\\u0625\\u0628\\u0631\\u0627\\u0647\\u064a\\u0645 \\u0623\\u062d\\u0645\\u062f \\u0645\\u062d\\u0645\\u062f \\u062e\\u0644\\u064a\\u0644\",\"\\u0625\\u0628\\u0631\\u0627\\u0647\\u064a\\u0645 \\u0623\\u062d\\u0645\\u062f \\u0645\\u062d\\u0645\\u062f \\u062e\\u0644\\u064a\\u0644\"],\"personnel_details\":[{\"name\":\"\\u0625\\u0628\\u0631\\u0627\\u0647\\u064a\\u0645 \\u0623\\u062d\\u0645\\u062f \\u0645\\u062d\\u0645\\u062f \\u062e\\u0644\\u064a\\u0644\",\"employee_id\":\"55\",\"position\":\"\\u0633\\u0627\\u0626\\u0642\",\"attendance_status\":\"present\",\"notes\":\"\"},{\"name\":\"\\u0625\\u0628\\u0631\\u0627\\u0647\\u064a\\u0645 \\u0623\\u062d\\u0645\\u062f \\u0645\\u062d\\u0645\\u062f \\u062e\\u0644\\u064a\\u0644\",\"employee_id\":\"55\",\"position\":\"\\u0633\\u0627\\u0626\\u0642\",\"attendance_status\":\"present\",\"notes\":\"\"}],\"supervisor_notes\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-24 13:07:44'),
(345, 2, 'إدخال بيانات القوى العاملة', 'manpower_entries', 32, NULL, '{\"project_id\":\"9\",\"shift_id\":\"1\",\"entry_date\":\"2025-09-07\",\"total_personnel\":2,\"personnel_names\":[\"\\u0625\\u0628\\u0631\\u0627\\u0647\\u064a\\u0645 \\u0623\\u062d\\u0645\\u062f \\u0645\\u062d\\u0645\\u062f \\u062e\\u0644\\u064a\\u0644\",\"\\u0627\\u0628\\u0631\\u0627\\u0647\\u064a\\u0645 \\u0645\\u062d\\u0645\\u062f \\u0645\\u0646\\u0635\\u0648\\u0631 \\u0645\\u062d\\u0645\\u062f\"],\"personnel_details\":[{\"name\":\"\\u0625\\u0628\\u0631\\u0627\\u0647\\u064a\\u0645 \\u0623\\u062d\\u0645\\u062f \\u0645\\u062d\\u0645\\u062f \\u062e\\u0644\\u064a\\u0644\",\"employee_id\":\"55\",\"position\":\"\\u0633\\u0627\\u0626\\u0642\",\"attendance_status\":\"present\",\"notes\":\"\"},{\"name\":\"\\u0627\\u0628\\u0631\\u0627\\u0647\\u064a\\u0645 \\u0645\\u062d\\u0645\\u062f \\u0645\\u0646\\u0635\\u0648\\u0631 \\u0645\\u062d\\u0645\\u062f\",\"employee_id\":\"15\",\"position\":\"\\u0645\\u0631\\u0627\\u0642\\u0628 \\u0627\\u0645\\u0646\",\"attendance_status\":\"present\",\"notes\":\"\"}],\"supervisor_notes\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-24 13:19:40');

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

CREATE TABLE `employees` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `code_number` varchar(50) NOT NULL,
  `shift_id` int(11) NOT NULL,
  `project_id` int(11) NOT NULL,
  `position` varchar(50) DEFAULT NULL,
  `notes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `employees`
--

INSERT INTO `employees` (`id`, `name`, `code_number`, `shift_id`, `project_id`, `position`, `notes`) VALUES
(1, 'جابر محمد محمد عبدالعال', '3053', 1, 9, 'مشرف اول', ''),
(2, 'محمد هايص مهدى مصطفى', '1685', 1, 9, 'مشرف', ''),
(3, 'طه احمد طه زايد', '1925', 1, 9, 'مشرف', ''),
(4, 'ياسر احمد عبدالوهاب زايد', '3324', 1, 9, 'مشرف', ''),
(5, 'محمود فوزى محمود تقى', '4648', 1, 9, 'مشرف', ''),
(6, 'سليم يوسف فرج عبدالتواب', '8869', 1, 9, 'مشرف', ''),
(7, 'رمضان محمد المهلل عبدالعظيم', '1421', 1, 9, 'مشرف', ''),
(8, 'ايمن لبيب ابراهيم يعقوب', '11531', 1, 9, 'م . مشرف', ''),
(9, 'مصطفى زكريا سعيد عزب', '348', 1, 9, 'مراقب امن', ''),
(10, 'ممدوح عبدالمقصود عبد السلام', '531', 1, 9, 'مراقب امن', ''),
(11, 'محمد حماد الهجرسى محمد', '569', 1, 9, 'مراقب امن', ''),
(12, 'زكريا يوسف سلامة القزاز', '694', 1, 9, 'مراقب امن', ''),
(13, 'سيد احمد درويش محمد', '817', 1, 9, 'مراقب امن', ''),
(14, 'صابر محمد محمود المغربى', '844', 1, 9, 'مراقب امن', ''),
(15, 'ابراهيم محمد منصور محمد', '898', 1, 9, 'مراقب امن', ''),
(16, 'شادى حسين متولى محمد سالم', '1373', 1, 9, 'مراقب امن', ''),
(17, 'نبيل عبدالحكيم حسان احمد', '3875', 1, 9, 'مراقب امن', ''),
(18, 'اسامه محمد حسين محمد', '3895', 1, 9, 'مراقب امن', ''),
(19, 'محمود محمد خليفة محمد', '4043', 1, 9, 'مراقب امن', ''),
(20, 'محمد صبحى قصراوى على شتا', '4073', 1, 9, 'مراقب امن', ''),
(21, 'سيد جابر رضوان على', '4240', 1, 9, 'مراقب امن', ''),
(22, 'قاسم محمود قاسم مصطفى', '4348', 1, 9, 'مراقب امن', ''),
(23, 'شريف محمد احمد حسن', '4407', 1, 9, 'مراقب امن', ''),
(24, 'رمضان شحات عبدالحميد عصر', '4409', 1, 9, 'مراقب امن', ''),
(25, 'شعبان عبدالحفيظ عبداللطيف ابراهيم', '4486', 1, 9, 'مراقب امن', ''),
(26, 'عيد عبد الناصر ابو سريع عبيد', '4615', 1, 9, 'مراقب امن', ''),
(27, 'احمد محمد احمد على', '4633', 1, 9, 'مراقب امن', ''),
(28, 'خالد مبروك احمد محسن', '4849', 1, 9, 'مراقب امن', ''),
(29, 'محمد كمال عابدين محمد', '4997', 1, 9, 'مراقب امن', ''),
(30, 'بهنساوى مندى رشوان ابراهيم', '5189', 1, 9, 'مراقب امن', ''),
(31, 'السيد حلمى كليب اعمر', '5515', 1, 9, 'مراقب امن', ''),
(32, 'ناصر عبداللاه طه احمد', '5681', 1, 9, 'مراقب امن', ''),
(33, 'احمد محمود زيد سيد', '5772', 1, 9, 'مراقب امن', ''),
(34, 'عمرو محمد خير جادالرب عبيد', '5935', 1, 9, 'مراقب امن', ''),
(35, 'احمد داود عبدالنظير داود', '5947', 1, 9, 'مراقب امن', ''),
(36, 'معوض عمر عبدالغنى سرحان', '6084', 1, 9, 'مراقب امن', ''),
(37, 'حماده محمد سعيد حامد', '6165', 1, 9, 'مراقب امن', ''),
(38, 'سعيد عبدالله سعيد درويش', '6656', 1, 9, 'مراقب امن', ''),
(39, 'عمر محمود عبداللاه عبداللطيف', '7061', 1, 9, 'مراقب امن', ''),
(40, 'حسان رفيق على ابو زيد', '7389', 1, 9, 'مراقب امن', ''),
(41, 'صدام صلاح عبدالغنى على', '7412', 1, 9, 'مراقب امن', ''),
(42, 'محمود شعبان فرح حسن', '7425', 1, 9, 'مراقب امن', ''),
(43, 'حماده احمد عبدالنبى ابراهيم', '7524', 1, 9, 'مراقب امن', ''),
(44, 'جمعه حسن احمد منتصل', '8688', 1, 9, 'مراقب امن', ''),
(45, 'حسين محمود محمد احمد', '904', 1, 9, 'مراقب امن', ''),
(46, 'زايد عبدالرازق عبدالله زايد', '6786', 1, 9, 'مراقب امن', ''),
(47, 'احمد رجب النوبي السيد', '10731', 1, 9, 'مراقب امن', ''),
(48, 'محمد عبدالمنعم محمد الحصري', '11204', 1, 9, 'مراقب امن', ''),
(49, 'الضبع ابوالفتوح هاشم مدكور', '11374', 1, 9, 'مراقب امن', ''),
(50, 'مصطفى سراج الدين احمد على', '11550', 1, 9, 'مراقب امن', ''),
(51, 'محمد بدوي محمد بدوي', '11674', 1, 9, 'مراقب امن', ''),
(52, 'ماهر علي ماهر ابراهيم ابوزيد', '11691', 1, 9, 'مراقب امن', ''),
(53, 'هانى شعبان فرغل محمد', '7892', 1, 9, 'مراقب امن', ''),
(54, 'محمد مصطفى محمد عابد', '4421', 1, 9, 'سائق', ''),
(55, 'إبراهيم أحمد محمد خليل', '8363', 1, 9, 'سائق', ''),
(56, 'جمال محمد احمد محمد', '5667', 1, 9, 'سائق', ''),
(57, 'الامير السيد مأمون احمد', '507', 2, 9, 'مشرف اول', ''),
(58, 'اسلام محمد محمد عبدالرحيم', '1262', 2, 9, 'مشرف اول', ''),
(59, 'شادلي محمد حسن محمد', '3775', 2, 9, 'مشرف', ''),
(60, 'احمد مسعود طايع سليمان', '4825', 2, 9, 'مشرف', ''),
(61, 'ابراهيم حسن ابو زيد الشرقاوي', '8807', 2, 9, 'مشرف', ''),
(62, 'محمد مجاهد اسماعيل غرباوى', '8837', 2, 9, 'مشرف', ''),
(63, 'ابراهيم محمد ابراهيم الاكشر', '11103', 2, 9, 'م . مشرف', ''),
(64, 'احمد ممدوح محمد قناوي', '9395', 2, 9, 'م . مشرف', ''),
(65, 'عاشور محمد توفيق محمد', '784', 2, 9, 'مراقب امن', ''),
(66, 'على عدلى محمد عبدالسلام', '1081', 2, 9, 'مراقب امن', ''),
(67, 'فريد عزت شفيق امين', '3280', 2, 9, 'مراقب امن', ''),
(68, 'زينهم محسن حنفى محمود', '4127', 2, 9, 'مراقب امن', ''),
(69, 'على قبيصى محمود احمد', '4609', 2, 9, 'مراقب امن', ''),
(70, 'عرفات صادق سليمان صادق', '4623', 2, 9, 'مراقب امن', ''),
(71, 'احمد محمد محمد بليح', '4836', 2, 9, 'مراقب امن', ''),
(72, 'محمد احمد شلبى عبده', '5864', 2, 9, 'مراقب امن', ''),
(73, 'محمد شربينى جبريل محمد على الدين', '5939', 2, 9, 'مراقب امن', ''),
(74, 'محمد سيد محمد عبداللاه', '7038', 2, 9, 'مراقب امن', ''),
(75, 'محمد عليوه محمد عليوه', '7052', 2, 9, 'مراقب امن', ''),
(76, 'حمزه عبدالله عبدالجواد افتنون', '7182', 2, 9, 'مراقب امن', ''),
(77, 'احمد عبدالرحيم احمد ابو زيد', '7406', 2, 9, 'مراقب امن', ''),
(78, 'محمد عصمت كامل ابو بكر', '8067', 2, 9, 'مراقب امن', ''),
(79, 'رزق محمود عبدالله عبدالرحيم', '8879', 2, 9, 'مراقب امن', ''),
(80, 'كمال محمد عبدالعال محمدين', '8880', 2, 9, 'مراقب امن', ''),
(81, 'محمد محمود على احمد', '9391', 2, 9, 'مراقب امن', ''),
(82, 'اشرف عبدالمعطى كامل على', '7542', 2, 9, 'مراقب امن', ''),
(83, 'هشام عبده محمد مكي', '4449', 2, 9, 'مراقب امن', ''),
(84, 'مرسي محمد مرسي محمود', '11670', 2, 9, 'مراقب امن', ''),
(85, 'محمد سيد جمعه خليل', '11779', 2, 9, 'مراقب امن', '');

-- --------------------------------------------------------

--
-- Table structure for table `manpower_entries`
--

CREATE TABLE `manpower_entries` (
  `id` int(11) NOT NULL,
  `project_id` int(11) NOT NULL,
  `shift_id` int(11) NOT NULL,
  `supervisor_id` int(11) NOT NULL,
  `responsible_manager_id` int(11) DEFAULT NULL,
  `entry_date` date NOT NULL,
  `total_personnel` int(11) NOT NULL,
  `personnel_names` text DEFAULT NULL,
  `supervisor_notes` text DEFAULT NULL,
  `manager_comments` text DEFAULT NULL,
  `approval_status` enum('pending','approved','rejected','needs_revision') DEFAULT 'pending',
  `approved_by` int(11) DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `manpower_entries`
--

INSERT INTO `manpower_entries` (`id`, `project_id`, `shift_id`, `supervisor_id`, `responsible_manager_id`, `entry_date`, `total_personnel`, `personnel_names`, `supervisor_notes`, `manager_comments`, `approval_status`, `approved_by`, `approved_at`, `created_at`, `updated_at`) VALUES
(30, 9, 1, 2, NULL, '2025-09-24', 1, '[\"إبراهيم أحمد محمد خليل\"]', '', NULL, 'pending', NULL, NULL, '2025-09-24 13:04:30', '2025-09-24 13:04:30'),
(31, 9, 1, 2, NULL, '2025-06-24', 2, '[\"إبراهيم أحمد محمد خليل\",\"إبراهيم أحمد محمد خليل\"]', '', NULL, 'pending', NULL, NULL, '2025-09-24 13:07:44', '2025-09-24 13:07:44'),
(32, 9, 1, 2, NULL, '2025-09-07', 2, '[\"إبراهيم أحمد محمد خليل\",\"ابراهيم محمد منصور محمد\"]', '', NULL, 'pending', NULL, NULL, '2025-09-24 13:19:40', '2025-09-24 13:19:40');

-- --------------------------------------------------------

--
-- Table structure for table `personnel_details`
--

CREATE TABLE `personnel_details` (
  `id` int(11) NOT NULL,
  `manpower_entry_id` int(11) NOT NULL,
  `personnel_name` varchar(100) NOT NULL,
  `employee_id` varchar(50) DEFAULT NULL,
  `assignment_type` enum('company_management','external_assignment') DEFAULT NULL,
  `position` varchar(50) DEFAULT NULL,
  `security_point_id` int(11) DEFAULT NULL,
  `attendance_status` enum('present','absent','late') DEFAULT 'present',
  `notes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `personnel_details`
--

INSERT INTO `personnel_details` (`id`, `manpower_entry_id`, `personnel_name`, `employee_id`, `assignment_type`, `position`, `security_point_id`, `attendance_status`, `notes`) VALUES
(167, 30, 'إبراهيم أحمد محمد خليل', '55', NULL, 'سائق', NULL, 'present', ''),
(168, 31, 'إبراهيم أحمد محمد خليل', '55', NULL, 'سائق', NULL, 'present', ''),
(169, 31, 'إبراهيم أحمد محمد خليل', '55', NULL, 'سائق', NULL, 'present', ''),
(170, 32, 'إبراهيم أحمد محمد خليل', '55', NULL, 'سائق', NULL, 'present', ''),
(171, 32, 'ابراهيم محمد منصور محمد', '15', NULL, 'مراقب امن', NULL, 'present', '');

-- --------------------------------------------------------

--
-- Table structure for table `projects`
--

CREATE TABLE `projects` (
  `id` int(11) NOT NULL,
  `project_name` varchar(100) NOT NULL,
  `project_code` varchar(20) NOT NULL,
  `description` text DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `manager_id` int(11) DEFAULT NULL,
  `assigned_manager_id` int(11) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `projects`
--

INSERT INTO `projects` (`id`, `project_name`, `project_code`, `description`, `location`, `manager_id`, `assigned_manager_id`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'portal', 'SEC-001', 'comm', 'west', NULL, NULL, 1, '2025-09-14 11:24:25', '2025-09-14 21:27:57'),
(2, 'polygon', 'SEC-002', 'res', 'west', NULL, NULL, 1, '2025-09-14 11:24:25', '2025-09-14 21:27:57'),
(3, 'smd', 'SEC-003', 'retail', 'west', NULL, NULL, 1, '2025-09-14 11:24:25', '2025-09-14 21:27:57'),
(9, 'Allegria', 'SEC-004', 'res', 'west', NULL, NULL, 1, '2025-09-19 21:39:48', '2025-09-24 13:15:51'),
(10, 'مشروع أمن المنطقة الصناعية', 'SEC-005', 'تأمين المنطقة الصناعية', 'المنطقة الصناعية', NULL, NULL, 1, '2025-09-19 21:39:48', '2025-09-19 21:39:48'),
(11, 'مشروع أمن المختبرات', 'SEC-006', 'تأمين مباني المختبرات', 'مباني المختبرات', NULL, NULL, 1, '2025-09-19 21:39:48', '2025-09-19 21:39:48'),
(12, 'مشروع الدوريات الخارجية', 'SEC-007', 'دوريات أمنية خارجية', 'المحيط الخارجي', NULL, NULL, 1, '2025-09-19 21:39:48', '2025-09-19 21:39:48'),
(13, 'مشروع أمن منطقة الطوارئ', 'SEC-008', 'تأمين منطقة الطوارئ', 'منطقة الطوارئ', NULL, NULL, 1, '2025-09-19 21:39:48', '2025-09-19 21:39:48');

-- --------------------------------------------------------

--
-- Table structure for table `project_requirements`
--

CREATE TABLE `project_requirements` (
  `id` int(11) NOT NULL,
  `project_id` int(11) NOT NULL,
  `shift_id` int(11) NOT NULL,
  `required_personnel` int(11) NOT NULL,
  `minimum_personnel` int(11) NOT NULL,
  `effective_date` date NOT NULL,
  `end_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `project_requirements`
--

INSERT INTO `project_requirements` (`id`, `project_id`, `shift_id`, `required_personnel`, `minimum_personnel`, `effective_date`, `end_date`) VALUES
(1, 1, 1, 20, 12, '2025-01-01', NULL),
(2, 1, 2, 15, 10, '2025-01-01', NULL),
(25, 2, 1, 20, 10, '2025-09-17', NULL),
(27, 2, 2, 14, 10, '2025-09-17', NULL),
(29, 3, 1, 10, 5, '2025-09-17', NULL),
(30, 3, 2, 10, 5, '2025-09-17', NULL),
(31, 9, 1, 59, 47, '2025-09-23', NULL),
(32, 9, 2, 59, 45, '2025-09-23', NULL),
(34, 10, 1, 15, 8, '2025-09-23', NULL),
(35, 10, 2, 12, 6, '2025-09-23', NULL),
(37, 11, 1, 6, 3, '2025-09-23', NULL),
(38, 11, 2, 4, 2, '2025-09-23', NULL),
(40, 12, 1, 12, 6, '2025-09-23', NULL),
(41, 12, 2, 10, 5, '2025-09-23', NULL),
(43, 13, 1, 10, 5, '2025-09-23', NULL),
(44, 13, 2, 8, 4, '2025-09-23', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `security_points`
--

CREATE TABLE `security_points` (
  `id` int(11) NOT NULL,
  `project_id` int(11) NOT NULL,
  `point_name` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `security_points`
--

INSERT INTO `security_points` (`id`, `project_id`, `point_name`, `created_at`, `updated_at`) VALUES
(1, 1, 'نقطة أمان 1', '2025-09-17 07:15:16', '2025-09-17 07:15:16'),
(2, 1, 'نقطة أمان 2', '2025-09-17 07:15:16', '2025-09-17 07:15:16'),
(3, 1, 'نقطة أمان 3', '2025-09-17 07:15:16', '2025-09-17 07:15:16'),
(4, 1, 'نقطة أمان 4', '2025-09-17 07:15:16', '2025-09-17 07:15:16'),
(5, 1, 'نقطة أمان 5', '2025-09-17 07:15:16', '2025-09-17 07:15:16'),
(6, 1, 'نقطة أمان 6', '2025-09-17 07:15:16', '2025-09-17 07:15:16'),
(7, 1, 'نقطة أمان 7', '2025-09-17 07:15:16', '2025-09-17 07:15:16'),
(8, 1, 'نقطة أمان 8', '2025-09-17 07:15:16', '2025-09-17 07:15:16'),
(9, 1, 'نقطة أمان 9', '2025-09-17 07:15:16', '2025-09-17 07:15:16'),
(10, 1, 'نقطة أمان 10', '2025-09-17 07:15:16', '2025-09-17 07:15:16'),
(11, 2, 'نقطة حراسة أ', '2025-09-17 07:15:16', '2025-09-17 07:15:16'),
(12, 2, 'نقطة حراسة ب', '2025-09-17 07:15:16', '2025-09-17 07:15:16'),
(13, 2, 'نقطة حراسة ج', '2025-09-17 07:15:16', '2025-09-17 07:15:16'),
(14, 2, 'نقطة حراسة د', '2025-09-17 07:15:16', '2025-09-17 07:15:16'),
(15, 2, 'نقطة حراسة هـ', '2025-09-17 07:15:16', '2025-09-17 07:15:16'),
(16, 2, 'نقطة حراسة و', '2025-09-17 07:15:16', '2025-09-17 07:15:16'),
(17, 2, 'نقطة حراسة ز', '2025-09-17 07:15:16', '2025-09-17 07:15:16'),
(18, 2, 'نقطة حراسة ح', '2025-09-17 07:15:16', '2025-09-17 07:15:16'),
(19, 2, 'نقطة حراسة ط', '2025-09-17 07:15:16', '2025-09-17 07:15:16'),
(20, 2, 'نقطة حراسة ي', '2025-09-17 07:15:16', '2025-09-17 07:15:16'),
(21, 2, 'نقطة حراسة ك', '2025-09-17 07:15:16', '2025-09-17 07:15:16'),
(22, 2, 'نقطة حراسة ل', '2025-09-17 07:15:16', '2025-09-17 07:15:16'),
(23, 2, 'نقطة حراسة م', '2025-09-17 07:15:16', '2025-09-17 07:15:16'),
(24, 2, 'نقطة حراسة ن', '2025-09-17 07:15:16', '2025-09-17 07:15:16'),
(25, 2, 'نقطة حراسة س', '2025-09-17 07:15:16', '2025-09-17 07:15:16'),
(26, 3, 'البوابة الرئيسية', '2025-09-17 07:15:16', '2025-09-17 07:15:16'),
(27, 3, 'البوابة الفرعية', '2025-09-17 07:15:16', '2025-09-17 07:15:16'),
(28, 3, 'نقطة الاستقبال', '2025-09-17 07:15:16', '2025-09-17 07:15:16'),
(29, 3, 'مدخل المبنى الأول', '2025-09-17 07:15:16', '2025-09-17 07:15:16'),
(30, 3, 'مدخل المبنى الثاني', '2025-09-17 07:15:16', '2025-09-17 07:15:16'),
(31, 3, 'مدخل المبنى الثالث', '2025-09-17 07:15:16', '2025-09-17 07:15:16'),
(32, 3, 'موقف السيارات شمال', '2025-09-17 07:15:16', '2025-09-17 07:15:16'),
(33, 3, 'موقف السيارات جنوب', '2025-09-17 07:15:16', '2025-09-17 07:15:16'),
(34, 3, 'برج المراقبة 1', '2025-09-17 07:15:16', '2025-09-17 07:15:16'),
(35, 3, 'برج المراقبة 2', '2025-09-17 07:15:16', '2025-09-17 07:15:16'),
(36, 3, 'نقطة التفتيش الأمنية', '2025-09-17 07:15:16', '2025-09-17 07:15:16'),
(37, 3, 'مركز التحكم', '2025-09-17 07:15:16', '2025-09-17 07:15:16'),
(38, 3, 'غرفة الأمان', '2025-09-17 07:15:16', '2025-09-17 07:15:16'),
(39, 3, 'المخزن الآمن', '2025-09-17 07:15:16', '2025-09-17 07:15:16'),
(40, 3, 'نقطة الطوارئ 1', '2025-09-17 07:15:16', '2025-09-17 07:15:16'),
(41, 3, 'نقطة الطوارئ 2', '2025-09-17 07:15:16', '2025-09-17 07:15:16'),
(42, 3, 'نقطة الطوارئ 3', '2025-09-17 07:15:16', '2025-09-17 07:15:16'),
(43, 3, 'محيط المجمع شرق', '2025-09-17 07:15:16', '2025-09-17 07:15:16'),
(44, 3, 'محيط المجمع غرب', '2025-09-17 07:15:16', '2025-09-17 07:15:16'),
(45, 3, 'محيط المجمع شمال', '2025-09-17 07:15:16', '2025-09-17 07:15:16'),
(46, 3, 'محيط المجمع جنوب', '2025-09-17 07:15:16', '2025-09-17 07:15:16'),
(47, 3, 'نقطة مراقبة السطح', '2025-09-17 07:15:16', '2025-09-17 07:15:16'),
(48, 3, 'نقطة الحديقة', '2025-09-17 07:15:16', '2025-09-17 07:15:16'),
(49, 3, 'نقطة المولدات', '2025-09-17 07:15:16', '2025-09-17 07:15:16'),
(50, 3, 'نقطة خزان المياه', '2025-09-17 07:15:16', '2025-09-17 07:15:16'),
(51, 3, 'نقطة التكييف المركزي', '2025-09-17 07:15:16', '2025-09-17 07:15:16'),
(52, 3, 'نقطة الاتصالات', '2025-09-17 07:15:16', '2025-09-17 07:15:16'),
(53, 3, 'نقطة الكهرباء الرئيسية', '2025-09-17 07:15:16', '2025-09-17 07:15:16'),
(54, 3, 'نقطة الخدمات العامة', '2025-09-17 07:15:16', '2025-09-17 07:15:16'),
(55, 9, 'A1', '2025-09-24 07:35:20', '2025-09-24 07:35:20'),
(56, 9, 'A2', '2025-09-24 07:35:20', '2025-09-24 07:35:20'),
(57, 9, 'A3', '2025-09-24 07:35:20', '2025-09-24 07:35:20'),
(58, 9, 'A4', '2025-09-24 07:35:20', '2025-09-24 07:35:20'),
(59, 9, 'A5', '2025-09-24 07:35:20', '2025-09-24 07:35:20'),
(60, 9, 'A6', '2025-09-24 07:35:20', '2025-09-24 07:35:20'),
(61, 9, 'A7', '2025-09-24 07:35:20', '2025-09-24 07:35:20'),
(62, 9, 'A8', '2025-09-24 07:35:20', '2025-09-24 07:35:20'),
(63, 9, 'B1', '2025-09-24 07:35:20', '2025-09-24 07:35:20'),
(64, 9, 'B2', '2025-09-24 07:35:20', '2025-09-24 07:35:20'),
(65, 9, 'B3', '2025-09-24 07:35:20', '2025-09-24 07:35:20'),
(66, 9, 'B4', '2025-09-24 07:35:20', '2025-09-24 07:35:20'),
(67, 9, 'B5', '2025-09-24 07:35:20', '2025-09-24 07:35:20'),
(68, 9, 'B6', '2025-09-24 07:35:20', '2025-09-24 07:35:20'),
(69, 9, 'B7', '2025-09-24 07:35:20', '2025-09-24 07:35:20'),
(70, 9, 'C1', '2025-09-24 07:35:20', '2025-09-24 07:35:20'),
(71, 9, 'C2', '2025-09-24 07:35:20', '2025-09-24 07:35:20'),
(72, 9, 'C3', '2025-09-24 07:35:20', '2025-09-24 07:35:20'),
(73, 9, 'C4', '2025-09-24 07:35:20', '2025-09-24 07:35:20'),
(74, 9, 'C5', '2025-09-24 07:35:20', '2025-09-24 07:35:20'),
(75, 9, 'C6', '2025-09-24 07:35:20', '2025-09-24 07:35:20'),
(76, 9, 'C7', '2025-09-24 07:35:20', '2025-09-24 07:35:20'),
(77, 9, 'C8', '2025-09-24 07:35:20', '2025-09-24 07:35:20'),
(78, 9, 'D1', '2025-09-24 07:35:20', '2025-09-24 07:35:20'),
(79, 9, 'D2', '2025-09-24 07:35:20', '2025-09-24 07:35:20'),
(80, 9, 'D3', '2025-09-24 07:35:20', '2025-09-24 07:35:20'),
(81, 9, 'D4', '2025-09-24 07:35:20', '2025-09-24 07:35:20'),
(82, 9, 'D5', '2025-09-24 07:35:20', '2025-09-24 07:35:20'),
(83, 9, 'D6', '2025-09-24 07:35:20', '2025-09-24 07:35:20'),
(84, 9, 'E1', '2025-09-24 07:35:20', '2025-09-24 07:35:20'),
(85, 9, 'E2', '2025-09-24 07:35:20', '2025-09-24 07:35:20'),
(86, 9, 'E3', '2025-09-24 07:35:20', '2025-09-24 07:35:20'),
(87, 9, 'F1', '2025-09-24 07:35:20', '2025-09-24 07:35:20'),
(88, 9, 'F2', '2025-09-24 07:35:20', '2025-09-24 07:35:20'),
(89, 9, 'F3', '2025-09-24 07:35:20', '2025-09-24 07:35:20'),
(90, 9, 'F4', '2025-09-24 07:35:20', '2025-09-24 07:35:20'),
(91, 9, 'G1', '2025-09-24 07:35:20', '2025-09-24 07:35:20'),
(92, 9, 'G2', '2025-09-24 07:35:20', '2025-09-24 07:35:20'),
(93, 9, 'G3', '2025-09-24 07:35:20', '2025-09-24 07:35:20'),
(94, 9, 'G4', '2025-09-24 07:35:20', '2025-09-24 07:35:20'),
(95, 9, 'TH1', '2025-09-24 07:35:20', '2025-09-24 07:35:20'),
(96, 9, 'TH2', '2025-09-24 07:35:20', '2025-09-24 07:35:20'),
(97, 9, 'TH3', '2025-09-24 07:35:20', '2025-09-24 07:35:20'),
(98, 9, 'بوابة ( 1 )', '2025-09-24 07:35:20', '2025-09-24 07:35:20'),
(99, 9, 'بوابة ( 2 )', '2025-09-24 07:35:20', '2025-09-24 07:35:20'),
(100, 9, 'بوابة ( 3 )', '2025-09-24 07:35:20', '2025-09-24 07:35:20'),
(101, 9, 'بوابة ( 4 )', '2025-09-24 07:35:20', '2025-09-24 07:35:20'),
(102, 9, 'بوابة ( 5 )', '2025-09-24 07:35:20', '2025-09-24 07:35:20'),
(103, 9, 'بوابة ( 6 )', '2025-09-24 07:35:20', '2025-09-24 07:35:20'),
(104, 9, 'بوابة ( 7 )', '2025-09-24 07:35:20', '2025-09-24 07:35:20'),
(105, 9, 'بوابة ( 8 )', '2025-09-24 07:35:20', '2025-09-24 07:35:20'),
(106, 9, 'بوابة ( 9 )', '2025-09-24 07:35:20', '2025-09-24 07:35:20');

-- --------------------------------------------------------

--
-- Table structure for table `shifts`
--

CREATE TABLE `shifts` (
  `id` int(11) NOT NULL,
  `shift_name` varchar(50) NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `shifts`
--

INSERT INTO `shifts` (`id`, `shift_name`, `start_time`, `end_time`, `is_active`, `created_at`) VALUES
(1, 'الورقة الصباحية', '08:00:00', '20:00:00', 1, '2025-09-14 11:24:25'),
(2, 'الورقة المسائية', '20:00:00', '08:00:00', 1, '2025-09-14 11:24:25');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `role` enum('supervisor','section_head','manager','director','sub_admin','admin') NOT NULL,
  `assigned_project_id` int(11) DEFAULT NULL,
  `manager_id` int(11) DEFAULT NULL,
  `assigned_manager_id` int(11) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `last_login` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password_hash`, `full_name`, `role`, `assigned_project_id`, `manager_id`, `assigned_manager_id`, `is_active`, `created_at`, `updated_at`, `last_login`, `created_by`) VALUES
(1, 'admin', 'admin@manpower.com', '$2y$10$wPpbD8PzwTDcqj8y9eqOWOnEDCT2JdRb4ABsAHDEiCWYmqLnS5.3C', 'مدير النظام', 'admin', NULL, NULL, NULL, 1, '2025-09-14 11:24:25', '2025-09-24 11:35:31', '2025-09-24 11:35:31', NULL),
(2, 'supervisor', 'mohamed@example.com', '$2y$10$J7gcqExzktKiahIBLKstbeVQKnC2Hvg/xc0LogDhXFsnFzdrLPcHG', 'ahmad', 'supervisor', 9, 3, NULL, 1, '2025-09-14 12:25:11', '2025-09-24 11:37:25', '2025-09-24 11:37:25', 1),
(3, 'manager', 'haytham@example.com', '$2y$10$zWBWOe4zfGlXlISTVYbKGu1YBpcqv/uxwNbKJkK990gDQ2D0ham6y', 'haytham', 'manager', 2, 5, NULL, 1, '2025-09-14 12:59:06', '2025-09-22 12:17:32', '2025-09-22 12:17:32', 1),
(4, 'director', 'ali@example.com', '$2y$10$wh5qfvUtc73A49e1.gAvgeJW3Qc58yiMxkdI1mDKtT6cIPCH85bIK', 'ali', 'director', 2, NULL, NULL, 1, '2025-09-14 13:22:14', '2025-09-23 13:17:18', NULL, 1),
(5, 'director1', 'islam@example.com', '$2y$10$kAaFxsXWgxWQPMYF/MZRZOnHeuV27BtUC/xfyohP2JkTEesBQfp6m', 'islam', 'director', NULL, NULL, NULL, 1, '2025-09-14 13:25:50', '2025-09-22 11:26:54', '2025-09-22 11:26:54', 1),
(6, 'manager2', 'shreif@emaple.com', '$2y$10$EcQTAKdn7COVd/73WASij.vBExwrYKEv.TIs5Q/cqTPh9.kP8jqKa', 'shrief', 'manager', 3, 5, NULL, 1, '2025-09-14 21:19:20', '2025-09-17 11:56:19', '2025-09-17 11:56:19', 1),
(7, 'supervisor2', 'mhmod@example.com', '$2y$10$S3SOyGToYDvgNr./GWrpp.I.Tz.YMtpBNK/mBCdxBqESu3cwVBv5u', 'mhmod', 'section_head', 3, 6, NULL, 1, '2025-09-14 21:37:14', '2025-09-23 07:46:16', '2025-09-23 07:46:16', 1),
(8, 'mhmd', 'hd@example.com', '$2y$10$ZCfC3mjAX8D6w/FDNdvT6e2eCVq/U2KNtBYLX.64C9qbMU.Gul.8.', 'mhmd', 'supervisor', 1, 3, NULL, 1, '2025-09-20 17:40:38', '2025-09-23 08:07:47', '2025-09-20 17:41:20', 1);

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_current_manpower`
-- (See below for the actual view)
--
CREATE TABLE `v_current_manpower` (
`project_name` varchar(100)
,`project_code` varchar(20)
,`morning_personnel` decimal(32,0)
,`evening_personnel` decimal(32,0)
,`night_personnel` decimal(32,0)
,`total_personnel` decimal(32,0)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_dashboard_summary`
-- (See below for the actual view)
--
CREATE TABLE `v_dashboard_summary` (
`project_name` varchar(100)
,`project_code` varchar(20)
,`shift_name` varchar(50)
,`entry_date` date
,`total_personnel` int(11)
,`required_personnel` int(11)
,`shortage` bigint(12)
,`approval_status` enum('pending','approved','rejected','needs_revision')
,`supervisor_name` varchar(100)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_manager_supervisors`
-- (See below for the actual view)
--
CREATE TABLE `v_manager_supervisors` (
`manager_id` int(11)
,`manager_name` varchar(100)
,`manager_project_id` int(11)
,`supervisor_id` int(11)
,`supervisor_name` varchar(100)
,`supervisor_project_id` int(11)
,`project_name` varchar(100)
,`project_code` varchar(20)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_manpower_with_hierarchy`
-- (See below for the actual view)
--
CREATE TABLE `v_manpower_with_hierarchy` (
`id` int(11)
,`project_id` int(11)
,`shift_id` int(11)
,`supervisor_id` int(11)
,`responsible_manager_id` int(11)
,`entry_date` date
,`total_personnel` int(11)
,`personnel_names` text
,`supervisor_notes` text
,`manager_comments` text
,`approval_status` enum('pending','approved','rejected','needs_revision')
,`approved_by` int(11)
,`approved_at` timestamp
,`created_at` timestamp
,`updated_at` timestamp
,`project_name` varchar(100)
,`project_code` varchar(20)
,`project_location` varchar(255)
,`shift_name` varchar(50)
,`supervisor_name` varchar(100)
,`supervisor_manager_id` int(11)
,`supervisor_role` enum('supervisor','section_head','manager','director','sub_admin','admin')
,`supervisor_manager_name` varchar(100)
,`supervisor_manager_role` enum('supervisor','section_head','manager','director','sub_admin','admin')
,`supervisor_role_display` varchar(12)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_project_hierarchy`
-- (See below for the actual view)
--
CREATE TABLE `v_project_hierarchy` (
`project_id` int(11)
,`project_name` varchar(100)
,`project_code` varchar(20)
,`manager_id` int(11)
,`project_manager_name` varchar(100)
,`supervisor_count` bigint(21)
,`supervisors` mediumtext
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_supervisor_manager_hierarchy`
-- (See below for the actual view)
--
CREATE TABLE `v_supervisor_manager_hierarchy` (
`supervisor_id` int(11)
,`supervisor_name` varchar(100)
,`assigned_project_id` int(11)
,`assigned_manager_id` int(11)
,`manager_id` int(11)
,`manager_name` varchar(100)
,`project_id` int(11)
,`project_name` varchar(100)
,`project_code` varchar(20)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_user_hierarchy`
-- (See below for the actual view)
--
CREATE TABLE `v_user_hierarchy` (
`id` int(11)
,`username` varchar(50)
,`full_name` varchar(100)
,`role` enum('supervisor','section_head','manager','director','sub_admin','admin')
,`assigned_project_id` int(11)
,`assigned_project_name` varchar(100)
,`manager_id` int(11)
,`manager_name` varchar(100)
,`manager_role` enum('supervisor','section_head','manager','director','sub_admin','admin')
,`is_active` tinyint(1)
,`role_display_name` varchar(12)
);

-- --------------------------------------------------------

--
-- Structure for view `v_current_manpower`
--
DROP TABLE IF EXISTS `v_current_manpower`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_current_manpower`  AS SELECT `p`.`project_name` AS `project_name`, `p`.`project_code` AS `project_code`, sum(case when `s`.`shift_name` = 'الورقة الصباحية' then `me`.`total_personnel` else 0 end) AS `morning_personnel`, sum(case when `s`.`shift_name` = 'الورقة المسائية' then `me`.`total_personnel` else 0 end) AS `evening_personnel`, sum(case when `s`.`shift_name` = 'الورقة الليلية' then `me`.`total_personnel` else 0 end) AS `night_personnel`, sum(`me`.`total_personnel`) AS `total_personnel` FROM ((`manpower_entries` `me` join `projects` `p` on(`me`.`project_id` = `p`.`id`)) join `shifts` `s` on(`me`.`shift_id` = `s`.`id`)) WHERE `me`.`entry_date` = curdate() AND `me`.`approval_status` = 'approved' GROUP BY `p`.`id`, `p`.`project_name`, `p`.`project_code` ;

-- --------------------------------------------------------

--
-- Structure for view `v_dashboard_summary`
--
DROP TABLE IF EXISTS `v_dashboard_summary`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_dashboard_summary`  AS SELECT `p`.`project_name` AS `project_name`, `p`.`project_code` AS `project_code`, `s`.`shift_name` AS `shift_name`, cast(`me`.`entry_date` as date) AS `entry_date`, `me`.`total_personnel` AS `total_personnel`, `pr`.`required_personnel` AS `required_personnel`, `pr`.`required_personnel`- `me`.`total_personnel` AS `shortage`, `me`.`approval_status` AS `approval_status`, `u`.`full_name` AS `supervisor_name` FROM ((((`manpower_entries` `me` join `projects` `p` on(`me`.`project_id` = `p`.`id`)) join `shifts` `s` on(`me`.`shift_id` = `s`.`id`)) join `users` `u` on(`me`.`supervisor_id` = `u`.`id`)) left join `project_requirements` `pr` on(`pr`.`project_id` = `me`.`project_id` and `pr`.`shift_id` = `me`.`shift_id`)) WHERE `p`.`is_active` = 1 AND `s`.`is_active` = 1 ;

-- --------------------------------------------------------

--
-- Structure for view `v_manager_supervisors`
--
DROP TABLE IF EXISTS `v_manager_supervisors`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_manager_supervisors`  AS SELECT `m`.`id` AS `manager_id`, `m`.`full_name` AS `manager_name`, `m`.`assigned_project_id` AS `manager_project_id`, `s`.`id` AS `supervisor_id`, `s`.`full_name` AS `supervisor_name`, `s`.`assigned_project_id` AS `supervisor_project_id`, `p`.`project_name` AS `project_name`, `p`.`project_code` AS `project_code` FROM ((`users` `m` left join `users` `s` on(`s`.`manager_id` = `m`.`id` and `s`.`role` = 'supervisor')) left join `projects` `p` on(`s`.`assigned_project_id` = `p`.`id`)) WHERE `m`.`role` = 'manager' AND `m`.`is_active` = 1 ;

-- --------------------------------------------------------

--
-- Structure for view `v_manpower_with_hierarchy`
--
DROP TABLE IF EXISTS `v_manpower_with_hierarchy`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_manpower_with_hierarchy`  AS SELECT `me`.`id` AS `id`, `me`.`project_id` AS `project_id`, `me`.`shift_id` AS `shift_id`, `me`.`supervisor_id` AS `supervisor_id`, `me`.`responsible_manager_id` AS `responsible_manager_id`, `me`.`entry_date` AS `entry_date`, `me`.`total_personnel` AS `total_personnel`, `me`.`personnel_names` AS `personnel_names`, `me`.`supervisor_notes` AS `supervisor_notes`, `me`.`manager_comments` AS `manager_comments`, `me`.`approval_status` AS `approval_status`, `me`.`approved_by` AS `approved_by`, `me`.`approved_at` AS `approved_at`, `me`.`created_at` AS `created_at`, `me`.`updated_at` AS `updated_at`, `p`.`project_name` AS `project_name`, `p`.`project_code` AS `project_code`, `p`.`location` AS `project_location`, `s`.`shift_name` AS `shift_name`, `supervisor`.`full_name` AS `supervisor_name`, `supervisor`.`manager_id` AS `supervisor_manager_id`, `supervisor`.`role` AS `supervisor_role`, `manager`.`full_name` AS `supervisor_manager_name`, `manager`.`role` AS `supervisor_manager_role`, CASE WHEN `supervisor`.`role` = 'section_head' THEN 'رئيس قسم' WHEN `supervisor`.`role` = 'supervisor' THEN 'مشرف' WHEN `supervisor`.`role` = 'manager' THEN 'مدير' WHEN `supervisor`.`role` = 'director' THEN 'مدير عام' WHEN `supervisor`.`role` = 'admin' THEN 'مدير النظام' ELSE `supervisor`.`role` END AS `supervisor_role_display` FROM ((((`manpower_entries` `me` join `projects` `p` on(`me`.`project_id` = `p`.`id`)) join `shifts` `s` on(`me`.`shift_id` = `s`.`id`)) join `users` `supervisor` on(`me`.`supervisor_id` = `supervisor`.`id`)) left join `users` `manager` on(`supervisor`.`manager_id` = `manager`.`id`)) ;

-- --------------------------------------------------------

--
-- Structure for view `v_project_hierarchy`
--
DROP TABLE IF EXISTS `v_project_hierarchy`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_project_hierarchy`  AS SELECT `p`.`id` AS `project_id`, `p`.`project_name` AS `project_name`, `p`.`project_code` AS `project_code`, `p`.`manager_id` AS `manager_id`, `pm`.`full_name` AS `project_manager_name`, count(`s`.`id`) AS `supervisor_count`, group_concat(`s`.`full_name` separator ', ') AS `supervisors` FROM ((`projects` `p` left join `users` `pm` on(`p`.`manager_id` = `pm`.`id`)) left join `users` `s` on(`s`.`assigned_project_id` = `p`.`id` and `s`.`role` = 'supervisor' and `s`.`is_active` = 1)) WHERE `p`.`is_active` = 1 GROUP BY `p`.`id`, `p`.`project_name`, `p`.`project_code`, `p`.`manager_id`, `pm`.`full_name` ;

-- --------------------------------------------------------

--
-- Structure for view `v_supervisor_manager_hierarchy`
--
DROP TABLE IF EXISTS `v_supervisor_manager_hierarchy`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_supervisor_manager_hierarchy`  AS SELECT `s`.`id` AS `supervisor_id`, `s`.`full_name` AS `supervisor_name`, `s`.`assigned_project_id` AS `assigned_project_id`, `s`.`assigned_manager_id` AS `assigned_manager_id`, `m`.`id` AS `manager_id`, `m`.`full_name` AS `manager_name`, `p`.`id` AS `project_id`, `p`.`project_name` AS `project_name`, `p`.`project_code` AS `project_code` FROM ((`users` `s` left join `users` `m` on(`s`.`assigned_manager_id` = `m`.`id`)) left join `projects` `p` on(`s`.`assigned_project_id` = `p`.`id`)) WHERE `s`.`role` = 'supervisor' AND `s`.`is_active` = 1 ;

-- --------------------------------------------------------

--
-- Structure for view `v_user_hierarchy`
--
DROP TABLE IF EXISTS `v_user_hierarchy`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_user_hierarchy`  AS SELECT `u`.`id` AS `id`, `u`.`username` AS `username`, `u`.`full_name` AS `full_name`, `u`.`role` AS `role`, `u`.`assigned_project_id` AS `assigned_project_id`, `p`.`project_name` AS `assigned_project_name`, `u`.`manager_id` AS `manager_id`, `m`.`full_name` AS `manager_name`, `m`.`role` AS `manager_role`, `u`.`is_active` AS `is_active`, CASE WHEN `u`.`role` = 'section-head' THEN 'رئيس قسم' WHEN `u`.`role` = 'manager' THEN 'مدير' WHEN `u`.`role` = 'sub-admin' THEN 'مساعد إداري' WHEN `u`.`role` = 'director' THEN 'مدير عام' WHEN `u`.`role` = 'admin' THEN 'مدير النظام' ELSE `u`.`role` END AS `role_display_name` FROM ((`users` `u` left join `projects` `p` on(`u`.`assigned_project_id` = `p`.`id`)) left join `users` `m` on(`u`.`manager_id` = `m`.`id`)) WHERE `u`.`is_active` = 1 ORDER BY CASE `u`.`role` WHEN 'admin' THEN 1 WHEN 'director' THEN 2 WHEN 'sub-admin' THEN 3 WHEN 'manager' THEN 4 WHEN 'section-head' THEN 5 ELSE 6 END ASC, `u`.`full_name` ASC ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_activity_logs_user_date` (`user_id`,`created_at`);

--
-- Indexes for table `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`id`),
  ADD KEY `shift_id` (`shift_id`),
  ADD KEY `project_id` (`project_id`);

--
-- Indexes for table `manpower_entries`
--
ALTER TABLE `manpower_entries`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_project_shift_date` (`project_id`,`shift_id`,`entry_date`),
  ADD KEY `supervisor_id` (`supervisor_id`),
  ADD KEY `approved_by` (`approved_by`),
  ADD KEY `idx_manpower_project_date` (`project_id`,`entry_date`),
  ADD KEY `idx_manpower_shift_date` (`shift_id`,`entry_date`),
  ADD KEY `idx_manpower_status` (`approval_status`),
  ADD KEY `idx_manpower_manager` (`responsible_manager_id`);

--
-- Indexes for table `personnel_details`
--
ALTER TABLE `personnel_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `manpower_entry_id` (`manpower_entry_id`),
  ADD KEY `fk_personnel_security_point` (`security_point_id`);

--
-- Indexes for table `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `project_code` (`project_code`),
  ADD KEY `idx_projects_manager` (`assigned_manager_id`),
  ADD KEY `manager_id` (`manager_id`);

--
-- Indexes for table `project_requirements`
--
ALTER TABLE `project_requirements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `project_id` (`project_id`),
  ADD KEY `shift_id` (`shift_id`);

--
-- Indexes for table `security_points`
--
ALTER TABLE `security_points`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_project_id` (`project_id`);

--
-- Indexes for table `shifts`
--
ALTER TABLE `shifts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `created_by` (`created_by`),
  ADD KEY `idx_users_role` (`role`),
  ADD KEY `idx_users_manager` (`assigned_manager_id`),
  ADD KEY `manager_id` (`manager_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=346;

--
-- AUTO_INCREMENT for table `employees`
--
ALTER TABLE `employees`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=86;

--
-- AUTO_INCREMENT for table `manpower_entries`
--
ALTER TABLE `manpower_entries`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `personnel_details`
--
ALTER TABLE `personnel_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=172;

--
-- AUTO_INCREMENT for table `projects`
--
ALTER TABLE `projects`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `project_requirements`
--
ALTER TABLE `project_requirements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `security_points`
--
ALTER TABLE `security_points`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=107;

--
-- AUTO_INCREMENT for table `shifts`
--
ALTER TABLE `shifts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `activity_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `employees`
--
ALTER TABLE `employees`
  ADD CONSTRAINT `employees_ibfk_1` FOREIGN KEY (`shift_id`) REFERENCES `shifts` (`id`),
  ADD CONSTRAINT `employees_ibfk_2` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`);

--
-- Constraints for table `manpower_entries`
--
ALTER TABLE `manpower_entries`
  ADD CONSTRAINT `manpower_entries_ibfk_1` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`),
  ADD CONSTRAINT `manpower_entries_ibfk_2` FOREIGN KEY (`shift_id`) REFERENCES `shifts` (`id`),
  ADD CONSTRAINT `manpower_entries_ibfk_3` FOREIGN KEY (`supervisor_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `manpower_entries_ibfk_4` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `manpower_entries_ibfk_5` FOREIGN KEY (`responsible_manager_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `personnel_details`
--
ALTER TABLE `personnel_details`
  ADD CONSTRAINT `fk_personnel_security_point` FOREIGN KEY (`security_point_id`) REFERENCES `security_points` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `personnel_details_ibfk_1` FOREIGN KEY (`manpower_entry_id`) REFERENCES `manpower_entries` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `projects`
--
ALTER TABLE `projects`
  ADD CONSTRAINT `projects_ibfk_1` FOREIGN KEY (`assigned_manager_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `projects_ibfk_2` FOREIGN KEY (`manager_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `project_requirements`
--
ALTER TABLE `project_requirements`
  ADD CONSTRAINT `project_requirements_ibfk_1` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `project_requirements_ibfk_2` FOREIGN KEY (`shift_id`) REFERENCES `shifts` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `security_points`
--
ALTER TABLE `security_points`
  ADD CONSTRAINT `security_points_ibfk_1` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `users_ibfk_2` FOREIGN KEY (`assigned_manager_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `users_ibfk_3` FOREIGN KEY (`manager_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
