-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 05, 2026 at 09:31 AM
-- Server version: 10.4.32-MariaDB-log
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `vms`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_log`
--

CREATE TABLE `activity_log` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `log_name` varchar(255) DEFAULT NULL,
  `description` text NOT NULL,
  `subject_type` varchar(255) DEFAULT NULL,
  `event` varchar(255) DEFAULT NULL,
  `subject_id` bigint(20) UNSIGNED DEFAULT NULL,
  `causer_type` varchar(255) DEFAULT NULL,
  `causer_id` bigint(20) UNSIGNED DEFAULT NULL,
  `properties` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`properties`)),
  `batch_uuid` char(36) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `activity_log`
--

INSERT INTO `activity_log` (`id`, `log_name`, `description`, `subject_type`, `event`, `subject_id`, `causer_type`, `causer_id`, `properties`, `batch_uuid`, `created_at`, `updated_at`) VALUES
(1, 'default', 'old_activity_logs_cleared', NULL, NULL, NULL, 'App\\Models\\User', 1, '{\"ip\":\"127.0.0.1\",\"days\":\"30\",\"deleted_count\":0}', NULL, '2025-12-27 22:45:25', '2025-12-27 22:45:25'),
(2, 'default', 'logged_out', NULL, NULL, NULL, 'App\\Models\\User', 1, '{\"ip\":\"127.0.0.1\"}', NULL, '2025-12-27 22:46:19', '2025-12-27 22:46:19'),
(3, 'default', 'logged_in', NULL, NULL, NULL, 'App\\Models\\User', 1, '{\"ip\":\"127.0.0.1\"}', NULL, '2025-12-27 22:46:33', '2025-12-27 22:46:33'),
(4, 'default', 'logged_out', NULL, NULL, NULL, 'App\\Models\\User', 1, '{\"ip\":\"127.0.0.1\"}', NULL, '2025-12-28 00:13:21', '2025-12-28 00:13:21'),
(5, 'default', 'logged_in', NULL, NULL, NULL, 'App\\Models\\User', 1, '{\"ip\":\"127.0.0.1\"}', NULL, '2025-12-28 09:41:16', '2025-12-28 09:41:16'),
(6, 'default', 'user_registered_by_admin', 'App\\Models\\User', NULL, 2, 'App\\Models\\User', 1, '{\"ip\":\"127.0.0.1\",\"user_type\":\"office_holder\",\"department\":\"HQ\"}', NULL, '2025-12-28 09:54:53', '2025-12-28 09:54:53'),
(7, 'default', 'user_status_changed', 'App\\Models\\User', NULL, 2, 'App\\Models\\User', 1, '{\"ip\":\"127.0.0.1\",\"new_status\":\"deactivated\"}', NULL, '2025-12-28 09:55:31', '2025-12-28 09:55:31'),
(8, 'default', 'user_status_changed', 'App\\Models\\User', NULL, 2, 'App\\Models\\User', 1, '{\"ip\":\"127.0.0.1\",\"new_status\":\"activated\"}', NULL, '2025-12-28 09:55:40', '2025-12-28 09:55:40'),
(9, 'default', 'user_registered_by_admin', 'App\\Models\\User', NULL, 3, 'App\\Models\\User', 1, '{\"ip\":\"127.0.0.1\",\"user_type\":\"receptionist\",\"department\":\"Intelligent\"}', NULL, '2025-12-28 10:00:07', '2025-12-28 10:00:07'),
(10, 'default', 'logged_out', NULL, NULL, NULL, 'App\\Models\\User', 1, '{\"ip\":\"127.0.0.1\"}', NULL, '2025-12-28 10:00:42', '2025-12-28 10:00:42'),
(11, 'default', 'logged_in', NULL, NULL, NULL, 'App\\Models\\User', 3, '{\"ip\":\"127.0.0.1\"}', NULL, '2025-12-28 10:00:58', '2025-12-28 10:00:58'),
(12, 'default', 'logged_in', NULL, NULL, NULL, 'App\\Models\\User', 3, '{\"ip\":\"127.0.0.1\"}', NULL, '2025-12-28 16:02:50', '2025-12-28 16:02:50'),
(13, 'default', 'logged_out', NULL, NULL, NULL, 'App\\Models\\User', 3, '{\"ip\":\"127.0.0.1\"}', NULL, '2025-12-28 16:32:51', '2025-12-28 16:32:51'),
(14, 'default', 'logged_in', NULL, NULL, NULL, 'App\\Models\\User', 2, '{\"ip\":\"127.0.0.1\"}', NULL, '2025-12-28 16:37:06', '2025-12-28 16:37:06'),
(15, 'default', 'logged_out', NULL, NULL, NULL, 'App\\Models\\User', 2, '{\"ip\":\"127.0.0.1\"}', NULL, '2025-12-28 16:37:44', '2025-12-28 16:37:44'),
(16, 'default', 'logged_in', NULL, NULL, NULL, 'App\\Models\\User', 1, '{\"ip\":\"127.0.0.1\"}', NULL, '2025-12-28 16:37:55', '2025-12-28 16:37:55'),
(17, 'default', 'visitor_updated', 'App\\Models\\Visitor', NULL, 1, 'App\\Models\\User', 1, '{\"ip\":\"127.0.0.1\",\"changes\":{\"status\":\"checked_in\",\"updated_at\":\"2025-12-28 17:39:12\"}}', NULL, '2025-12-28 16:39:12', '2025-12-28 16:39:12'),
(18, 'default', 'logged_out', NULL, NULL, NULL, 'App\\Models\\User', 1, '{\"ip\":\"127.0.0.1\"}', NULL, '2025-12-28 16:40:08', '2025-12-28 16:40:08'),
(19, 'default', 'logged_in', NULL, NULL, NULL, 'App\\Models\\User', 2, '{\"ip\":\"127.0.0.1\"}', NULL, '2025-12-28 16:40:36', '2025-12-28 16:40:36'),
(20, 'default', 'logged_out', NULL, NULL, NULL, 'App\\Models\\User', 2, '{\"ip\":\"127.0.0.1\"}', NULL, '2025-12-28 16:41:14', '2025-12-28 16:41:14'),
(21, 'default', 'logged_in', NULL, NULL, NULL, 'App\\Models\\User', 1, '{\"ip\":\"127.0.0.1\"}', NULL, '2025-12-28 16:41:26', '2025-12-28 16:41:26'),
(22, 'default', 'visitor_updated', 'App\\Models\\Visitor', NULL, 1, 'App\\Models\\User', 1, '{\"ip\":\"127.0.0.1\",\"changes\":{\"status\":\"waiting\",\"updated_at\":\"2025-12-28 17:41:47\"}}', NULL, '2025-12-28 16:41:48', '2025-12-28 16:41:48'),
(23, 'default', 'logged_out', NULL, NULL, NULL, 'App\\Models\\User', 1, '{\"ip\":\"127.0.0.1\"}', NULL, '2025-12-28 16:41:55', '2025-12-28 16:41:55'),
(24, 'default', 'logged_in', NULL, NULL, NULL, 'App\\Models\\User', 2, '{\"ip\":\"127.0.0.1\"}', NULL, '2025-12-28 16:42:55', '2025-12-28 16:42:55'),
(25, 'default', 'meeting_started', 'App\\Models\\Visitor', NULL, 1, 'App\\Models\\User', 2, '{\"meeting_started\":\"2025-12-28T16:43:17.904190Z\"}', NULL, '2025-12-28 16:43:17', '2025-12-28 16:43:17'),
(26, 'default', 'meeting_note_added', 'App\\Models\\Visitor', NULL, 1, 'App\\Models\\User', 2, '{\"meeting_note_id\":1}', NULL, '2025-12-28 16:45:08', '2025-12-28 16:45:08'),
(27, 'default', 'logged_out', NULL, NULL, NULL, 'App\\Models\\User', 2, '{\"ip\":\"127.0.0.1\"}', NULL, '2025-12-28 16:46:30', '2025-12-28 16:46:30'),
(28, 'default', 'logged_in', NULL, NULL, NULL, 'App\\Models\\User', 3, '{\"ip\":\"127.0.0.1\"}', NULL, '2025-12-28 16:46:50', '2025-12-28 16:46:50'),
(29, 'default', 'logged_in', NULL, NULL, NULL, 'App\\Models\\User', 3, '{\"ip\":\"127.0.0.1\"}', NULL, '2025-12-28 20:20:53', '2025-12-28 20:20:53'),
(30, 'default', 'logged_out', NULL, NULL, NULL, 'App\\Models\\User', 3, '{\"ip\":\"127.0.0.1\"}', NULL, '2025-12-28 21:47:13', '2025-12-28 21:47:13'),
(31, 'default', 'logged_in', NULL, NULL, NULL, 'App\\Models\\User', 2, '{\"ip\":\"127.0.0.1\"}', NULL, '2025-12-28 21:47:30', '2025-12-28 21:47:30'),
(32, 'default', 'meeting_started', 'App\\Models\\Visitor', NULL, 2, 'App\\Models\\User', 2, '{\"meeting_started\":\"2025-12-28T21:49:19.505998Z\"}', NULL, '2025-12-28 21:49:19', '2025-12-28 21:49:19'),
(33, 'default', 'meeting_note_added', 'App\\Models\\Visitor', NULL, 2, 'App\\Models\\User', 2, '{\"meeting_note_id\":2}', NULL, '2025-12-28 21:49:54', '2025-12-28 21:49:54'),
(34, 'default', 'logged_out', NULL, NULL, NULL, 'App\\Models\\User', 2, '{\"ip\":\"127.0.0.1\"}', NULL, '2025-12-28 21:50:14', '2025-12-28 21:50:14'),
(35, 'default', 'logged_in', NULL, NULL, NULL, 'App\\Models\\User', 3, '{\"ip\":\"127.0.0.1\"}', NULL, '2025-12-28 21:50:29', '2025-12-28 21:50:29'),
(36, 'default', 'logged_out', NULL, NULL, NULL, 'App\\Models\\User', 3, '{\"ip\":\"127.0.0.1\"}', NULL, '2025-12-28 23:15:51', '2025-12-28 23:15:51'),
(37, 'default', 'logged_in', NULL, NULL, NULL, 'App\\Models\\User', 3, '{\"ip\":\"127.0.0.1\"}', NULL, '2025-12-29 16:07:26', '2025-12-29 16:07:26'),
(38, 'default', 'logged_in', NULL, NULL, NULL, 'App\\Models\\User', 3, '{\"ip\":\"127.0.0.1\"}', NULL, '2025-12-30 20:14:31', '2025-12-30 20:14:31'),
(39, 'default', 'logged_out', NULL, NULL, NULL, 'App\\Models\\User', 3, '{\"ip\":\"127.0.0.1\"}', NULL, '2025-12-30 22:09:09', '2025-12-30 22:09:09'),
(40, 'default', 'logged_in', NULL, NULL, NULL, 'App\\Models\\User', 1, '{\"ip\":\"127.0.0.1\"}', NULL, '2025-12-30 22:09:48', '2025-12-30 22:09:48'),
(41, 'default', 'logged_out', NULL, NULL, NULL, 'App\\Models\\User', 1, '{\"ip\":\"127.0.0.1\"}', NULL, '2025-12-30 22:22:27', '2025-12-30 22:22:27'),
(42, 'default', 'logged_in', NULL, NULL, NULL, 'App\\Models\\User', 3, '{\"ip\":\"127.0.0.1\"}', NULL, '2025-12-30 22:23:09', '2025-12-30 22:23:09'),
(43, 'default', 'logged_out', NULL, NULL, NULL, 'App\\Models\\User', 3, '{\"ip\":\"127.0.0.1\"}', NULL, '2025-12-30 22:23:37', '2025-12-30 22:23:37'),
(44, 'default', 'logged_in', NULL, NULL, NULL, 'App\\Models\\User', 2, '{\"ip\":\"127.0.0.1\"}', NULL, '2025-12-30 22:23:53', '2025-12-30 22:23:53'),
(45, 'default', 'meeting_started', 'App\\Models\\Visitor', NULL, 3, 'App\\Models\\User', 2, '{\"meeting_started\":\"2025-12-30T23:12:08.718734Z\"}', NULL, '2025-12-30 23:12:08', '2025-12-30 23:12:08'),
(46, 'default', 'meeting_ended', 'App\\Models\\Visitor', NULL, 3, 'App\\Models\\User', 2, '{\"meeting_ended\":\"2025-12-30T23:12:50.272477Z\"}', NULL, '2025-12-30 23:12:50', '2025-12-30 23:12:50'),
(47, 'default', 'meeting_ended', 'App\\Models\\Visitor', NULL, 3, 'App\\Models\\User', 2, '{\"meeting_ended\":\"2025-12-30T23:13:10.176280Z\"}', NULL, '2025-12-30 23:13:10', '2025-12-30 23:13:10'),
(48, 'default', 'meeting_ended', 'App\\Models\\Visitor', NULL, 3, 'App\\Models\\User', 2, '{\"meeting_ended\":\"2025-12-30T23:14:13.607964Z\"}', NULL, '2025-12-30 23:14:13', '2025-12-30 23:14:13'),
(49, 'default', 'meeting_ended', 'App\\Models\\Visitor', NULL, 3, 'App\\Models\\User', 2, '{\"meeting_ended\":\"2025-12-30T23:15:37.789565Z\"}', NULL, '2025-12-30 23:15:37', '2025-12-30 23:15:37'),
(50, 'default', 'meeting_ended', 'App\\Models\\Visitor', NULL, 3, 'App\\Models\\User', 2, '{\"meeting_ended\":\"2025-12-30T23:15:47.614838Z\"}', NULL, '2025-12-30 23:15:47', '2025-12-30 23:15:47'),
(51, 'default', 'logged_out', NULL, NULL, NULL, 'App\\Models\\User', 2, '{\"ip\":\"127.0.0.1\"}', NULL, '2025-12-30 23:23:43', '2025-12-30 23:23:43'),
(52, 'default', 'logged_in', NULL, NULL, NULL, 'App\\Models\\User', 3, '{\"ip\":\"127.0.0.1\"}', NULL, '2025-12-30 23:24:03', '2025-12-30 23:24:03'),
(53, 'default', 'logged_out', NULL, NULL, NULL, 'App\\Models\\User', 3, '{\"ip\":\"127.0.0.1\"}', NULL, '2025-12-30 23:30:10', '2025-12-30 23:30:10'),
(54, 'default', 'logged_in', NULL, NULL, NULL, 'App\\Models\\User', 2, '{\"ip\":\"127.0.0.1\"}', NULL, '2025-12-31 08:32:39', '2025-12-31 08:32:39'),
(55, 'default', 'meeting_note_added', 'App\\Models\\Visitor', NULL, 3, 'App\\Models\\User', 2, '{\"meeting_note_id\":3}', NULL, '2025-12-31 09:41:53', '2025-12-31 09:41:53'),
(56, 'default', 'meeting_note_added', 'App\\Models\\Visitor', NULL, 3, 'App\\Models\\User', 2, '{\"meeting_note_id\":4}', NULL, '2025-12-31 09:41:56', '2025-12-31 09:41:56'),
(57, 'default', 'meeting_note_added', 'App\\Models\\Visitor', NULL, 3, 'App\\Models\\User', 2, '{\"meeting_note_id\":5}', NULL, '2025-12-31 09:41:56', '2025-12-31 09:41:56'),
(58, 'default', 'meeting_note_added', 'App\\Models\\Visitor', NULL, 3, 'App\\Models\\User', 2, '{\"meeting_note_id\":6}', NULL, '2025-12-31 09:41:58', '2025-12-31 09:41:58'),
(59, 'default', 'meeting_note_added', 'App\\Models\\Visitor', NULL, 3, 'App\\Models\\User', 2, '{\"meeting_note_id\":7}', NULL, '2025-12-31 09:41:58', '2025-12-31 09:41:58'),
(60, 'default', 'meeting_note_added', 'App\\Models\\Visitor', NULL, 3, 'App\\Models\\User', 2, '{\"meeting_note_id\":8}', NULL, '2025-12-31 09:41:59', '2025-12-31 09:41:59'),
(61, 'default', 'meeting_note_added', 'App\\Models\\Visitor', NULL, 3, 'App\\Models\\User', 2, '{\"meeting_note_id\":9}', NULL, '2025-12-31 09:42:00', '2025-12-31 09:42:00'),
(62, 'default', 'meeting_note_added', 'App\\Models\\Visitor', NULL, 3, 'App\\Models\\User', 2, '{\"meeting_note_id\":10}', NULL, '2025-12-31 09:42:01', '2025-12-31 09:42:01'),
(63, 'default', 'meeting_note_added', 'App\\Models\\Visitor', NULL, 3, 'App\\Models\\User', 2, '{\"meeting_note_id\":11}', NULL, '2025-12-31 09:42:01', '2025-12-31 09:42:01'),
(64, 'default', 'logged_out', NULL, NULL, NULL, 'App\\Models\\User', 2, '{\"ip\":\"127.0.0.1\"}', NULL, '2025-12-31 10:05:07', '2025-12-31 10:05:07'),
(65, 'default', 'logged_in', NULL, NULL, NULL, 'App\\Models\\User', 2, '{\"ip\":\"127.0.0.1\"}', NULL, '2025-12-31 10:05:44', '2025-12-31 10:05:44'),
(66, 'default', 'logged_out', NULL, NULL, NULL, 'App\\Models\\User', 2, '{\"ip\":\"127.0.0.1\"}', NULL, '2025-12-31 10:47:40', '2025-12-31 10:47:40'),
(67, 'default', 'logged_in', NULL, NULL, NULL, 'App\\Models\\User', 3, '{\"ip\":\"127.0.0.1\"}', NULL, '2025-12-31 10:49:13', '2025-12-31 10:49:13'),
(68, 'default', 'logged_out', NULL, NULL, NULL, 'App\\Models\\User', 3, '{\"ip\":\"127.0.0.1\"}', NULL, '2025-12-31 10:52:13', '2025-12-31 10:52:13'),
(69, 'default', 'logged_in', NULL, NULL, NULL, 'App\\Models\\User', 1, '{\"ip\":\"127.0.0.1\"}', NULL, '2025-12-31 10:52:27', '2025-12-31 10:52:27'),
(70, 'default', 'logged_out', NULL, NULL, NULL, 'App\\Models\\User', 1, '{\"ip\":\"127.0.0.1\"}', NULL, '2025-12-31 10:55:53', '2025-12-31 10:55:53'),
(71, 'default', 'logged_in', NULL, NULL, NULL, 'App\\Models\\User', 2, '{\"ip\":\"127.0.0.1\"}', NULL, '2025-12-31 10:56:07', '2025-12-31 10:56:07'),
(72, 'default', 'logged_out', NULL, NULL, NULL, 'App\\Models\\User', 2, '{\"ip\":\"127.0.0.1\"}', NULL, '2025-12-31 10:57:27', '2025-12-31 10:57:27'),
(73, 'default', 'logged_in', NULL, NULL, NULL, 'App\\Models\\User', 2, '{\"ip\":\"127.0.0.1\"}', NULL, '2025-12-31 18:07:14', '2025-12-31 18:07:14'),
(74, 'default', 'meeting_started', 'App\\Models\\Visitor', NULL, 4, 'App\\Models\\User', 2, '{\"meeting_started\":\"2025-12-31T19:28:37.644807Z\"}', NULL, '2025-12-31 19:28:37', '2025-12-31 19:28:37'),
(75, 'default', 'meeting_ended', 'App\\Models\\Visitor', NULL, 4, 'App\\Models\\User', 2, '{\"meeting_ended\":\"2025-12-31T19:33:04.246136Z\"}', NULL, '2025-12-31 19:33:04', '2025-12-31 19:33:04'),
(76, 'default', 'logged_out', NULL, NULL, NULL, 'App\\Models\\User', 2, '{\"ip\":\"127.0.0.1\"}', NULL, '2025-12-31 19:33:49', '2025-12-31 19:33:49'),
(77, 'default', 'logged_in', NULL, NULL, NULL, 'App\\Models\\User', 3, '{\"ip\":\"127.0.0.1\"}', NULL, '2025-12-31 19:36:29', '2025-12-31 19:36:29'),
(78, 'default', 'logged_out', NULL, NULL, NULL, 'App\\Models\\User', 3, '{\"ip\":\"127.0.0.1\"}', NULL, '2025-12-31 19:40:30', '2025-12-31 19:40:30'),
(79, 'default', 'logged_in', NULL, NULL, NULL, 'App\\Models\\User', 2, '{\"ip\":\"127.0.0.1\"}', NULL, '2025-12-31 19:40:44', '2025-12-31 19:40:44'),
(80, 'default', 'logged_out', NULL, NULL, NULL, 'App\\Models\\User', 2, '{\"ip\":\"127.0.0.1\"}', NULL, '2025-12-31 19:49:57', '2025-12-31 19:49:57'),
(81, 'default', 'logged_in', NULL, NULL, NULL, 'App\\Models\\User', 1, '{\"ip\":\"127.0.0.1\"}', NULL, '2025-12-31 19:50:10', '2025-12-31 19:50:10'),
(82, 'default', 'visitor_updated', 'App\\Models\\Visitor', NULL, 4, 'App\\Models\\User', 1, '{\"ip\":\"127.0.0.1\",\"changes\":{\"status\":\"scheduled\",\"updated_at\":\"2025-12-31 20:51:48\"}}', NULL, '2025-12-31 19:51:48', '2025-12-31 19:51:48'),
(83, 'default', 'logged_out', NULL, NULL, NULL, 'App\\Models\\User', 1, '{\"ip\":\"127.0.0.1\"}', NULL, '2025-12-31 19:52:05', '2025-12-31 19:52:05'),
(84, 'default', 'logged_in', NULL, NULL, NULL, 'App\\Models\\User', 2, '{\"ip\":\"127.0.0.1\"}', NULL, '2025-12-31 19:52:17', '2025-12-31 19:52:17'),
(85, 'default', 'visit_cancelled_by_office_holder', 'App\\Models\\Visitor', NULL, 4, 'App\\Models\\User', 2, '{\"reason\":\"Finalize decisiion on phone\"}', NULL, '2025-12-31 19:54:40', '2025-12-31 19:54:40'),
(86, 'default', 'logged_out', NULL, NULL, NULL, 'App\\Models\\User', 2, '{\"ip\":\"127.0.0.1\"}', NULL, '2025-12-31 19:56:31', '2025-12-31 19:56:31'),
(87, 'default', 'logged_in', NULL, NULL, NULL, 'App\\Models\\User', 1, '{\"ip\":\"127.0.0.1\"}', NULL, '2025-12-31 19:57:06', '2025-12-31 19:57:06'),
(88, 'default', 'setting_created', 'App\\Models\\SystemSetting', NULL, 1, 'App\\Models\\User', 1, '{\"ip\":\"127.0.0.1\",\"key\":\"site.language\",\"category\":\"general\"}', NULL, '2025-12-31 20:02:35', '2025-12-31 20:02:35'),
(89, 'default', 'logged_out', NULL, NULL, NULL, 'App\\Models\\User', 1, '{\"ip\":\"127.0.0.1\"}', NULL, '2025-12-31 20:07:55', '2025-12-31 20:07:55'),
(90, 'default', 'logged_in', NULL, NULL, NULL, 'App\\Models\\User', 1, '{\"ip\":\"127.0.0.1\"}', NULL, '2026-01-01 09:37:36', '2026-01-01 09:37:36'),
(91, 'default', 'user_registered_by_admin', 'App\\Models\\User', NULL, 4, 'App\\Models\\User', 1, '{\"ip\":\"127.0.0.1\",\"user_type\":\"office_holder\",\"department\":\"DICT\"}', NULL, '2026-01-01 10:53:12', '2026-01-01 10:53:12'),
(92, 'default', 'user_status_changed', 'App\\Models\\User', NULL, 4, 'App\\Models\\User', 1, '{\"ip\":\"127.0.0.1\",\"new_status\":\"activated\"}', NULL, '2026-01-01 10:54:17', '2026-01-01 10:54:17'),
(93, 'default', 'logged_in', NULL, NULL, NULL, 'App\\Models\\User', 1, '{\"ip\":\"127.0.0.1\"}', NULL, '2026-01-02 13:02:11', '2026-01-02 13:02:11'),
(94, 'default', 'logged_out', NULL, NULL, NULL, 'App\\Models\\User', 1, '{\"ip\":\"127.0.0.1\"}', NULL, '2026-01-02 14:13:35', '2026-01-02 14:13:35'),
(95, 'default', 'logged_in', NULL, NULL, NULL, 'App\\Models\\User', 3, '{\"ip\":\"127.0.0.1\"}', NULL, '2026-01-02 14:14:05', '2026-01-02 14:14:05'),
(96, 'default', 'logged_out', NULL, NULL, NULL, 'App\\Models\\User', 3, '{\"ip\":\"127.0.0.1\"}', NULL, '2026-01-02 14:52:04', '2026-01-02 14:52:04'),
(97, 'default', 'logged_in', NULL, NULL, NULL, 'App\\Models\\User', 3, '{\"ip\":\"127.0.0.1\"}', NULL, '2026-01-03 20:36:19', '2026-01-03 20:36:19'),
(98, 'default', 'logged_out', NULL, NULL, NULL, 'App\\Models\\User', 3, '{\"ip\":\"127.0.0.1\"}', NULL, '2026-01-03 21:26:30', '2026-01-03 21:26:30'),
(99, 'default', 'logged_in', NULL, NULL, NULL, 'App\\Models\\User', 2, '{\"ip\":\"127.0.0.1\"}', NULL, '2026-01-03 21:26:52', '2026-01-03 21:26:52'),
(100, 'default', 'logged_out', NULL, NULL, NULL, 'App\\Models\\User', 2, '{\"ip\":\"127.0.0.1\"}', NULL, '2026-01-03 21:44:16', '2026-01-03 21:44:16'),
(101, 'default', 'logged_in', NULL, NULL, NULL, 'App\\Models\\User', 4, '{\"ip\":\"127.0.0.1\"}', NULL, '2026-01-03 21:44:35', '2026-01-03 21:44:35'),
(102, 'default', 'logged_out', NULL, NULL, NULL, 'App\\Models\\User', 4, '{\"ip\":\"127.0.0.1\"}', NULL, '2026-01-03 21:46:44', '2026-01-03 21:46:44'),
(103, 'default', 'logged_in', NULL, NULL, NULL, 'App\\Models\\User', 3, '{\"ip\":\"127.0.0.1\"}', NULL, '2026-01-04 10:16:15', '2026-01-04 10:16:15'),
(104, 'default', 'logged_in', NULL, NULL, NULL, 'App\\Models\\User', 3, '{\"ip\":\"127.0.0.1\"}', NULL, '2026-01-04 18:03:08', '2026-01-04 18:03:08'),
(105, 'default', 'logged_out', NULL, NULL, NULL, 'App\\Models\\User', 3, '{\"ip\":\"127.0.0.1\"}', NULL, '2026-01-04 19:13:05', '2026-01-04 19:13:05'),
(106, 'default', 'logged_in', NULL, NULL, NULL, 'App\\Models\\User', 4, '{\"ip\":\"127.0.0.1\"}', NULL, '2026-01-04 19:13:55', '2026-01-04 19:13:55'),
(107, 'default', 'logged_out', NULL, NULL, NULL, 'App\\Models\\User', 4, '{\"ip\":\"127.0.0.1\"}', NULL, '2026-01-04 19:15:53', '2026-01-04 19:15:53');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-system_setting_visitor.max_daily_visitors', 'i:100;', 1767549856);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `meeting_notes`
--

CREATE TABLE `meeting_notes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `visitor_id` bigint(20) UNSIGNED NOT NULL,
  `office_holder_id` bigint(20) UNSIGNED NOT NULL,
  `notes` text NOT NULL,
  `meeting_type` enum('in_person','phone','virtual') NOT NULL DEFAULT 'in_person',
  `importance` enum('low','medium','high','critical') NOT NULL DEFAULT 'medium',
  `follow_up_action` varchar(255) DEFAULT NULL,
  `follow_up_date` datetime DEFAULT NULL,
  `requires_follow_up` tinyint(1) NOT NULL DEFAULT 0,
  `meeting_outcome` enum('successful','needs_follow_up','unsuccessful','rescheduled','partial_success') DEFAULT NULL,
  `decision_taken` varchar(255) DEFAULT NULL,
  `action_items` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL COMMENT 'JSON array of action items' CHECK (json_valid(`action_items`)),
  `attachments` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL COMMENT 'JSON array of file paths' CHECK (json_valid(`attachments`)),
  `is_confidential` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `meeting_notes`
--

INSERT INTO `meeting_notes` (`id`, `visitor_id`, `office_holder_id`, `notes`, `meeting_type`, `importance`, `follow_up_action`, `follow_up_date`, `requires_follow_up`, `meeting_outcome`, `decision_taken`, `action_items`, `attachments`, `is_confidential`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 2, 'Come with full documents\r\nCome back next week', 'in_person', 'medium', NULL, NULL, 0, 'rescheduled', NULL, NULL, NULL, 0, '2025-12-28 16:45:07', '2025-12-28 16:45:07', NULL),
(2, 2, 2, 'Plan rejected', 'in_person', 'medium', NULL, NULL, 0, 'successful', NULL, NULL, NULL, 0, '2025-12-28 21:49:53', '2025-12-28 21:49:53', NULL),
(3, 3, 2, 'Requires careful suggestion', 'in_person', 'medium', NULL, NULL, 0, 'rescheduled', NULL, NULL, NULL, 0, '2025-12-31 09:41:52', '2025-12-31 09:41:52', NULL),
(4, 3, 2, 'Requires careful suggestion', 'in_person', 'medium', NULL, NULL, 0, 'rescheduled', NULL, NULL, NULL, 0, '2025-12-31 09:41:55', '2025-12-31 09:41:55', NULL),
(5, 3, 2, 'Requires careful suggestion', 'in_person', 'medium', NULL, NULL, 0, 'rescheduled', NULL, NULL, NULL, 0, '2025-12-31 09:41:56', '2025-12-31 09:41:56', NULL),
(6, 3, 2, 'Requires careful suggestion', 'in_person', 'medium', NULL, NULL, 0, 'rescheduled', NULL, NULL, NULL, 0, '2025-12-31 09:41:58', '2025-12-31 09:41:58', NULL),
(7, 3, 2, 'Requires careful suggestion', 'in_person', 'medium', NULL, NULL, 0, 'rescheduled', NULL, NULL, NULL, 0, '2025-12-31 09:41:58', '2025-12-31 09:41:58', NULL),
(8, 3, 2, 'Requires careful suggestion', 'in_person', 'medium', NULL, NULL, 0, 'rescheduled', NULL, NULL, NULL, 0, '2025-12-31 09:41:59', '2025-12-31 09:41:59', NULL),
(9, 3, 2, 'Requires careful suggestion', 'in_person', 'medium', NULL, NULL, 0, 'rescheduled', NULL, NULL, NULL, 0, '2025-12-31 09:41:59', '2025-12-31 09:41:59', NULL),
(10, 3, 2, 'Requires careful suggestion', 'in_person', 'medium', NULL, NULL, 0, 'rescheduled', NULL, NULL, NULL, 0, '2025-12-31 09:42:00', '2025-12-31 09:42:00', NULL),
(11, 3, 2, 'Requires careful suggestion', 'in_person', 'medium', NULL, NULL, 0, 'rescheduled', NULL, NULL, NULL, 0, '2025-12-31 09:42:01', '2025-12-31 09:42:01', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000001_create_cache_table', 1),
(2, '0001_01_01_000002_create_jobs_table', 1),
(3, '2014_10_12_000000_create_users_table', 1),
(4, '2014_10_12_100000_create_password_reset_tokens_table - Copy', 1),
(5, '2025_12_19_185418_create_visitors_table', 1),
(6, '2025_12_19_190227_create_visitor_logs_table', 1),
(7, '2025_12_19_190532_create_meeting_notes_table', 1),
(8, '2025_12_19_191131_visitor_settings', 1),
(9, '2025_12_23_154528_create_system_settings_table', 1),
(10, '2025_12_27_231536_create_activity_log_table', 1),
(11, '2025_12_27_231537_add_event_column_to_activity_log_table', 1),
(12, '2025_12_27_231538_add_batch_uuid_column_to_activity_log_table', 1),
(13, '2025_12_27_232038_create_sessions_table', 2),
(14, '2025_12_28_235707_create_tags_table', 3),
(15, '2025_12_29_000010_create_tag_logs_table', 3);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('lwdjFYFHu4VhPXvbHvabJE3pUWWooH70TAkdZmEj', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoic2xWYVpYb1lBS1VHcTdMOU05N2JnZ1BENFIzTEtJMVNBb1ZwQTN0NCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fX0=', 1767554155),
('Y93T3PpDbdbjapnH5GX4ffJdVbv7ng193NRHyxhb', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQ0p5bUZuQ2t5emdOYzAyVGg2dmFqWTkyZkR4NmN3alZPZVJOYldoNyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1767601827);

-- --------------------------------------------------------

--
-- Table structure for table `system_settings`
--

CREATE TABLE `system_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `key` varchar(255) NOT NULL COMMENT 'Setting key/name',
  `value` text DEFAULT NULL COMMENT 'Setting value',
  `display_name` varchar(255) DEFAULT NULL COMMENT 'User-friendly name',
  `description` text DEFAULT NULL COMMENT 'Detailed description',
  `data_type` enum('string','integer','float','boolean','array','json','text','datetime','time','date') NOT NULL DEFAULT 'string' COMMENT 'Data type for value',
  `input_type` enum('text','textarea','number','email','password','select','checkbox','radio','date','time','datetime-local','color','file','switch') NOT NULL DEFAULT 'text' COMMENT 'Input type for admin panel',
  `options` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL COMMENT 'Options for select/radio inputs (JSON array)' CHECK (json_valid(`options`)),
  `category` varchar(255) NOT NULL DEFAULT 'general' COMMENT 'Category/Group',
  `subcategory` varchar(255) DEFAULT NULL COMMENT 'Subcategory for organization',
  `sort_order` int(11) NOT NULL DEFAULT 0 COMMENT 'Display order in admin panel',
  `is_public` tinyint(1) NOT NULL DEFAULT 0 COMMENT 'Publicly accessible via API?',
  `is_encrypted` tinyint(1) NOT NULL DEFAULT 0 COMMENT 'Should value be encrypted?',
  `is_required` tinyint(1) NOT NULL DEFAULT 0 COMMENT 'Is this setting required?',
  `validation_rules` varchar(255) DEFAULT NULL COMMENT 'Validation rules for admin input',
  `metadata` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL COMMENT 'Additional metadata (JSON)' CHECK (json_valid(`metadata`)),
  `module` varchar(255) NOT NULL DEFAULT 'core' COMMENT 'Module/Feature this belongs to',
  `is_system` tinyint(1) NOT NULL DEFAULT 0 COMMENT 'Is this a system setting (cannot be deleted)?',
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `system_settings`
--

INSERT INTO `system_settings` (`id`, `key`, `value`, `display_name`, `description`, `data_type`, `input_type`, `options`, `category`, `subcategory`, `sort_order`, `is_public`, `is_encrypted`, `is_required`, `validation_rules`, `metadata`, `module`, `is_system`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, 'site.language', 'en', 'language', 'System official language', 'string', 'text', NULL, 'general', NULL, 1, 0, 0, 0, 'required', NULL, 'core', 0, 1, 1, '2025-12-31 20:02:35', '2025-12-31 20:02:35');

-- --------------------------------------------------------

--
-- Table structure for table `tags`
--

CREATE TABLE `tags` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tag_number` varchar(255) NOT NULL,
  `status` enum('available','issued','lost','damaged','retired') NOT NULL DEFAULT 'available',
  `color` varchar(255) DEFAULT NULL,
  `current_visitor_id` bigint(20) UNSIGNED DEFAULT NULL,
  `last_visitor_id` bigint(20) UNSIGNED DEFAULT NULL,
  `last_issued_at` timestamp NULL DEFAULT NULL,
  `last_returned_at` timestamp NULL DEFAULT NULL,
  `usage_count` int(11) NOT NULL DEFAULT 0,
  `notes` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tags`
--

INSERT INTO `tags` (`id`, `tag_number`, `status`, `color`, `current_visitor_id`, `last_visitor_id`, `last_issued_at`, `last_returned_at`, `usage_count`, `notes`, `is_active`, `created_by`, `updated_by`, `created_at`, `updated_at`, `deleted_at`) VALUES
(9, '001', 'available', 'pink', NULL, NULL, NULL, NULL, 0, NULL, 1, 3, NULL, '2025-12-29 16:34:40', '2025-12-29 16:34:40', NULL),
(10, '002', 'available', 'pink', NULL, NULL, NULL, NULL, 0, NULL, 1, 3, NULL, '2025-12-29 16:34:43', '2025-12-29 16:34:43', NULL),
(11, '003', 'available', 'pink', NULL, NULL, NULL, '2026-01-04 18:10:37', 0, NULL, 1, 3, 3, '2025-12-29 16:34:43', '2026-01-04 18:10:37', NULL),
(12, '004', 'available', 'pink', NULL, NULL, NULL, '2025-12-29 16:35:25', 0, NULL, 1, 3, 3, '2025-12-29 16:34:43', '2025-12-29 16:35:25', NULL),
(13, '005', 'available', 'pink', NULL, NULL, NULL, NULL, 0, NULL, 1, 3, NULL, '2025-12-29 16:34:43', '2025-12-29 16:34:43', NULL),
(14, '006', 'available', 'pink', NULL, NULL, NULL, NULL, 0, NULL, 1, 3, NULL, '2025-12-29 16:34:44', '2025-12-29 16:34:44', NULL),
(15, '007', 'available', 'pink', NULL, NULL, NULL, NULL, 0, NULL, 1, 3, NULL, '2025-12-29 16:34:44', '2025-12-29 16:34:44', NULL),
(16, '008', 'available', 'pink', NULL, NULL, NULL, NULL, 0, NULL, 1, 3, NULL, '2025-12-29 16:34:44', '2025-12-29 16:34:44', NULL),
(17, '009', 'available', 'pink', NULL, NULL, NULL, NULL, 0, NULL, 1, 3, NULL, '2025-12-29 16:34:44', '2025-12-29 16:34:44', NULL),
(18, '010', 'available', 'pink', NULL, NULL, NULL, NULL, 0, NULL, 1, 3, NULL, '2025-12-29 16:34:44', '2025-12-29 16:34:44', NULL),
(19, '011', 'available', 'pink', NULL, NULL, NULL, NULL, 0, NULL, 1, 3, NULL, '2025-12-29 16:34:44', '2025-12-29 16:34:44', NULL),
(20, '012', 'available', 'pink', NULL, NULL, NULL, NULL, 0, NULL, 1, 3, NULL, '2025-12-29 16:34:44', '2025-12-29 16:34:44', NULL),
(21, '013', 'available', 'pink', NULL, NULL, NULL, NULL, 0, NULL, 1, 3, NULL, '2025-12-29 16:34:44', '2025-12-29 16:34:44', NULL),
(22, '014', 'available', 'pink', NULL, NULL, NULL, NULL, 0, NULL, 1, 3, NULL, '2025-12-29 16:34:44', '2025-12-29 16:34:44', NULL),
(23, '015', 'available', 'pink', NULL, NULL, NULL, NULL, 0, NULL, 1, 3, NULL, '2025-12-29 16:34:44', '2025-12-29 16:34:44', NULL),
(24, '016', 'available', 'pink', NULL, NULL, NULL, NULL, 0, NULL, 1, 3, NULL, '2025-12-29 16:34:44', '2025-12-29 16:34:44', NULL),
(25, '017', 'available', 'pink', NULL, NULL, NULL, NULL, 0, NULL, 1, 3, NULL, '2025-12-29 16:34:44', '2025-12-29 16:34:44', NULL),
(26, '018', 'available', 'pink', NULL, NULL, NULL, NULL, 0, NULL, 1, 3, NULL, '2025-12-29 16:34:44', '2025-12-29 16:34:44', NULL),
(27, '019', 'available', 'pink', NULL, NULL, NULL, NULL, 0, NULL, 1, 3, NULL, '2025-12-29 16:34:44', '2025-12-29 16:34:44', NULL),
(28, '020', 'available', 'pink', NULL, NULL, NULL, NULL, 0, NULL, 1, 3, NULL, '2025-12-29 16:34:44', '2025-12-29 16:34:44', NULL),
(29, '021', 'available', 'pink', NULL, NULL, NULL, NULL, 0, NULL, 1, 3, NULL, '2025-12-29 16:34:44', '2025-12-29 16:34:44', NULL),
(30, '022', 'available', 'pink', NULL, NULL, NULL, NULL, 0, NULL, 1, 3, NULL, '2025-12-29 16:34:44', '2025-12-29 16:34:44', NULL),
(31, '023', 'available', 'pink', NULL, NULL, NULL, NULL, 0, NULL, 1, 3, NULL, '2025-12-29 16:34:44', '2025-12-29 16:34:44', NULL),
(32, '024', 'available', 'pink', NULL, NULL, NULL, NULL, 0, NULL, 1, 3, NULL, '2025-12-29 16:34:44', '2025-12-29 16:34:44', NULL),
(33, '025', 'available', 'pink', NULL, NULL, NULL, NULL, 0, NULL, 1, 3, NULL, '2025-12-29 16:34:44', '2025-12-29 16:34:44', NULL),
(34, '026', 'available', 'pink', NULL, NULL, NULL, NULL, 0, NULL, 1, 3, NULL, '2025-12-29 16:34:44', '2025-12-29 16:34:44', NULL),
(35, '027', 'available', 'pink', NULL, NULL, NULL, NULL, 0, NULL, 1, 3, NULL, '2025-12-29 16:34:44', '2025-12-29 16:34:44', NULL),
(36, '028', 'available', 'pink', NULL, NULL, NULL, NULL, 0, NULL, 1, 3, NULL, '2025-12-29 16:34:44', '2025-12-29 16:34:44', NULL),
(37, '029', 'available', 'pink', NULL, NULL, NULL, NULL, 0, NULL, 1, 3, NULL, '2025-12-29 16:34:44', '2025-12-29 16:34:44', NULL),
(38, '030', 'available', 'pink', NULL, NULL, NULL, NULL, 0, NULL, 1, 3, NULL, '2025-12-29 16:34:44', '2025-12-29 16:34:44', NULL),
(39, '031', 'available', 'pink', NULL, NULL, NULL, NULL, 0, NULL, 1, 3, NULL, '2025-12-29 16:34:44', '2025-12-29 16:34:44', NULL),
(40, '032', 'available', 'pink', NULL, NULL, NULL, NULL, 0, NULL, 1, 3, NULL, '2025-12-29 16:34:44', '2025-12-29 16:34:44', NULL),
(41, '033', 'available', 'pink', NULL, NULL, NULL, NULL, 0, NULL, 1, 3, NULL, '2025-12-29 16:34:44', '2025-12-29 16:34:44', NULL),
(42, '034', 'available', 'pink', NULL, NULL, NULL, NULL, 0, NULL, 1, 3, NULL, '2025-12-29 16:34:44', '2025-12-29 16:34:44', NULL),
(43, '035', 'available', 'pink', NULL, NULL, NULL, NULL, 0, NULL, 1, 3, NULL, '2025-12-29 16:34:44', '2025-12-29 16:34:44', NULL),
(44, '036', 'available', 'pink', NULL, NULL, NULL, NULL, 0, NULL, 1, 3, NULL, '2025-12-29 16:34:44', '2025-12-29 16:34:44', NULL),
(45, '037', 'available', 'pink', NULL, NULL, NULL, NULL, 0, NULL, 1, 3, NULL, '2025-12-29 16:34:44', '2025-12-29 16:34:44', NULL),
(46, '038', 'available', 'pink', NULL, NULL, NULL, NULL, 0, NULL, 1, 3, NULL, '2025-12-29 16:34:44', '2025-12-29 16:34:44', NULL),
(47, '039', 'available', 'pink', NULL, NULL, NULL, NULL, 0, NULL, 1, 3, NULL, '2025-12-29 16:34:44', '2025-12-29 16:34:44', NULL),
(48, '040', 'available', 'pink', NULL, NULL, NULL, NULL, 0, NULL, 1, 3, NULL, '2025-12-29 16:34:44', '2025-12-29 16:34:44', NULL),
(49, '041', 'available', 'pink', NULL, NULL, NULL, NULL, 0, NULL, 1, 3, NULL, '2025-12-29 16:34:44', '2025-12-29 16:34:44', NULL),
(50, '042', 'available', 'pink', NULL, NULL, NULL, NULL, 0, NULL, 1, 3, NULL, '2025-12-29 16:34:44', '2025-12-29 16:34:44', NULL),
(51, '043', 'available', 'pink', NULL, NULL, NULL, NULL, 0, NULL, 1, 3, NULL, '2025-12-29 16:34:44', '2025-12-29 16:34:44', NULL),
(52, '044', 'available', 'pink', NULL, NULL, NULL, NULL, 0, NULL, 1, 3, NULL, '2025-12-29 16:34:44', '2025-12-29 16:34:44', NULL),
(53, '045', 'available', 'pink', NULL, NULL, NULL, NULL, 0, NULL, 1, 3, NULL, '2025-12-29 16:34:44', '2025-12-29 16:34:44', NULL),
(54, '046', 'available', 'pink', NULL, NULL, NULL, NULL, 0, NULL, 1, 3, NULL, '2025-12-29 16:34:44', '2025-12-29 16:34:44', NULL),
(55, '047', 'available', 'pink', NULL, NULL, NULL, NULL, 0, NULL, 1, 3, NULL, '2025-12-29 16:34:44', '2025-12-29 16:34:44', NULL),
(56, '048', 'available', 'pink', NULL, NULL, NULL, NULL, 0, NULL, 1, 3, NULL, '2025-12-29 16:34:44', '2025-12-29 16:34:44', NULL),
(57, '049', 'available', 'pink', NULL, NULL, NULL, NULL, 0, NULL, 1, 3, NULL, '2025-12-29 16:34:44', '2025-12-29 16:34:44', NULL),
(58, '050', 'available', 'pink', NULL, NULL, NULL, NULL, 0, NULL, 1, 3, NULL, '2025-12-29 16:34:44', '2025-12-29 16:34:44', NULL),
(59, '051', 'available', 'green', NULL, NULL, NULL, NULL, 0, NULL, 1, 3, NULL, '2025-12-30 23:26:59', '2025-12-30 23:26:59', NULL),
(60, '052', 'available', 'green', NULL, NULL, NULL, NULL, 0, NULL, 1, 3, NULL, '2025-12-30 23:26:59', '2025-12-30 23:26:59', NULL),
(61, '053', 'available', 'green', NULL, NULL, NULL, NULL, 0, NULL, 1, 3, NULL, '2025-12-30 23:26:59', '2025-12-30 23:26:59', NULL),
(62, '054', 'available', 'green', NULL, NULL, NULL, NULL, 0, NULL, 1, 3, NULL, '2025-12-30 23:26:59', '2025-12-30 23:26:59', NULL),
(63, '055', 'available', 'green', NULL, NULL, NULL, NULL, 0, NULL, 1, 3, NULL, '2025-12-30 23:26:59', '2025-12-30 23:26:59', NULL),
(64, '056', 'available', 'green', NULL, NULL, NULL, NULL, 0, NULL, 1, 3, NULL, '2025-12-30 23:26:59', '2025-12-30 23:26:59', NULL),
(65, '057', 'available', 'green', NULL, NULL, NULL, NULL, 0, NULL, 1, 3, NULL, '2025-12-30 23:27:00', '2025-12-30 23:27:00', NULL),
(66, '058', 'available', 'green', NULL, NULL, NULL, NULL, 0, NULL, 1, 3, NULL, '2025-12-30 23:27:00', '2025-12-30 23:27:00', NULL),
(67, '059', 'available', 'green', NULL, NULL, NULL, NULL, 0, NULL, 1, 3, NULL, '2025-12-30 23:27:00', '2025-12-30 23:27:00', NULL),
(68, '060', 'available', 'green', NULL, NULL, NULL, NULL, 0, NULL, 1, 3, NULL, '2025-12-30 23:27:00', '2025-12-30 23:27:00', NULL),
(69, '061', 'available', 'green', NULL, NULL, NULL, NULL, 0, NULL, 1, 3, NULL, '2025-12-30 23:27:00', '2025-12-30 23:27:00', NULL),
(70, '062', 'available', 'green', NULL, NULL, NULL, NULL, 0, NULL, 1, 3, NULL, '2025-12-30 23:27:00', '2025-12-30 23:27:00', NULL),
(71, '063', 'available', 'green', NULL, NULL, NULL, NULL, 0, NULL, 1, 3, NULL, '2025-12-30 23:27:00', '2025-12-30 23:27:00', NULL),
(72, '064', 'available', 'green', NULL, NULL, NULL, NULL, 0, NULL, 1, 3, NULL, '2025-12-30 23:27:00', '2025-12-30 23:27:00', NULL),
(73, '065', 'available', 'green', NULL, NULL, NULL, NULL, 0, NULL, 1, 3, NULL, '2025-12-30 23:27:00', '2025-12-30 23:27:00', NULL),
(74, '066', 'available', 'green', NULL, NULL, NULL, NULL, 0, NULL, 1, 3, NULL, '2025-12-30 23:27:00', '2025-12-30 23:27:00', NULL),
(75, '067', 'available', 'green', NULL, NULL, NULL, NULL, 0, NULL, 1, 3, NULL, '2025-12-30 23:27:00', '2025-12-30 23:27:00', NULL),
(76, '068', 'available', 'green', NULL, NULL, NULL, NULL, 0, NULL, 1, 3, NULL, '2025-12-30 23:27:00', '2025-12-30 23:27:00', NULL),
(77, '069', 'available', 'green', NULL, NULL, NULL, NULL, 0, NULL, 1, 3, NULL, '2025-12-30 23:27:00', '2025-12-30 23:27:00', NULL),
(78, '070', 'available', NULL, NULL, NULL, NULL, NULL, 0, NULL, 1, 3, NULL, '2025-12-30 23:28:36', '2025-12-30 23:28:36', NULL),
(79, '071', 'available', NULL, NULL, NULL, NULL, NULL, 0, NULL, 1, 3, NULL, '2025-12-30 23:28:36', '2025-12-30 23:28:36', NULL),
(80, 'VIS-001', 'available', 'green', NULL, NULL, NULL, NULL, 0, NULL, 1, 3, NULL, '2026-01-04 18:10:04', '2026-01-04 18:10:04', NULL),
(81, 'VIS-002', 'available', NULL, NULL, NULL, NULL, NULL, 0, NULL, 1, 3, NULL, '2026-01-04 18:36:04', '2026-01-04 18:36:04', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tag_logs`
--

CREATE TABLE `tag_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tag_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `action` varchar(255) NOT NULL,
  `details` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`details`)),
  `ip_address` varchar(255) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tag_logs`
--

INSERT INTO `tag_logs` (`id`, `tag_id`, `user_id`, `action`, `details`, `ip_address`, `user_agent`, `created_at`, `updated_at`) VALUES
(1, 9, 3, 'created', '{\"tag_number\":\"001\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-12-29 16:34:41', '2025-12-29 16:34:41'),
(2, 10, 3, 'created', '{\"tag_number\":\"002\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-12-29 16:34:43', '2025-12-29 16:34:43'),
(3, 11, 3, 'created', '{\"tag_number\":\"003\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-12-29 16:34:43', '2025-12-29 16:34:43'),
(4, 12, 3, 'created', '{\"tag_number\":\"004\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-12-29 16:34:43', '2025-12-29 16:34:43'),
(5, 13, 3, 'created', '{\"tag_number\":\"005\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-12-29 16:34:44', '2025-12-29 16:34:44'),
(6, 14, 3, 'created', '{\"tag_number\":\"006\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-12-29 16:34:44', '2025-12-29 16:34:44'),
(7, 15, 3, 'created', '{\"tag_number\":\"007\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-12-29 16:34:44', '2025-12-29 16:34:44'),
(8, 16, 3, 'created', '{\"tag_number\":\"008\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-12-29 16:34:44', '2025-12-29 16:34:44'),
(9, 17, 3, 'created', '{\"tag_number\":\"009\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-12-29 16:34:44', '2025-12-29 16:34:44'),
(10, 18, 3, 'created', '{\"tag_number\":\"010\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-12-29 16:34:44', '2025-12-29 16:34:44'),
(11, 19, 3, 'created', '{\"tag_number\":\"011\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-12-29 16:34:44', '2025-12-29 16:34:44'),
(12, 20, 3, 'created', '{\"tag_number\":\"012\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-12-29 16:34:44', '2025-12-29 16:34:44'),
(13, 21, 3, 'created', '{\"tag_number\":\"013\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-12-29 16:34:44', '2025-12-29 16:34:44'),
(14, 22, 3, 'created', '{\"tag_number\":\"014\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-12-29 16:34:44', '2025-12-29 16:34:44'),
(15, 23, 3, 'created', '{\"tag_number\":\"015\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-12-29 16:34:44', '2025-12-29 16:34:44'),
(16, 24, 3, 'created', '{\"tag_number\":\"016\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-12-29 16:34:44', '2025-12-29 16:34:44'),
(17, 25, 3, 'created', '{\"tag_number\":\"017\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-12-29 16:34:44', '2025-12-29 16:34:44'),
(18, 26, 3, 'created', '{\"tag_number\":\"018\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-12-29 16:34:44', '2025-12-29 16:34:44'),
(19, 27, 3, 'created', '{\"tag_number\":\"019\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-12-29 16:34:44', '2025-12-29 16:34:44'),
(20, 28, 3, 'created', '{\"tag_number\":\"020\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-12-29 16:34:44', '2025-12-29 16:34:44'),
(21, 29, 3, 'created', '{\"tag_number\":\"021\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-12-29 16:34:44', '2025-12-29 16:34:44'),
(22, 30, 3, 'created', '{\"tag_number\":\"022\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-12-29 16:34:44', '2025-12-29 16:34:44'),
(23, 31, 3, 'created', '{\"tag_number\":\"023\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-12-29 16:34:44', '2025-12-29 16:34:44'),
(24, 32, 3, 'created', '{\"tag_number\":\"024\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-12-29 16:34:44', '2025-12-29 16:34:44'),
(25, 33, 3, 'created', '{\"tag_number\":\"025\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-12-29 16:34:44', '2025-12-29 16:34:44'),
(26, 34, 3, 'created', '{\"tag_number\":\"026\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-12-29 16:34:44', '2025-12-29 16:34:44'),
(27, 35, 3, 'created', '{\"tag_number\":\"027\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-12-29 16:34:44', '2025-12-29 16:34:44'),
(28, 36, 3, 'created', '{\"tag_number\":\"028\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-12-29 16:34:44', '2025-12-29 16:34:44'),
(29, 37, 3, 'created', '{\"tag_number\":\"029\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-12-29 16:34:44', '2025-12-29 16:34:44'),
(30, 38, 3, 'created', '{\"tag_number\":\"030\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-12-29 16:34:44', '2025-12-29 16:34:44'),
(31, 39, 3, 'created', '{\"tag_number\":\"031\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-12-29 16:34:44', '2025-12-29 16:34:44'),
(32, 40, 3, 'created', '{\"tag_number\":\"032\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-12-29 16:34:44', '2025-12-29 16:34:44'),
(33, 41, 3, 'created', '{\"tag_number\":\"033\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-12-29 16:34:44', '2025-12-29 16:34:44'),
(34, 42, 3, 'created', '{\"tag_number\":\"034\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-12-29 16:34:44', '2025-12-29 16:34:44'),
(35, 43, 3, 'created', '{\"tag_number\":\"035\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-12-29 16:34:44', '2025-12-29 16:34:44'),
(36, 44, 3, 'created', '{\"tag_number\":\"036\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-12-29 16:34:44', '2025-12-29 16:34:44'),
(37, 45, 3, 'created', '{\"tag_number\":\"037\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-12-29 16:34:44', '2025-12-29 16:34:44'),
(38, 46, 3, 'created', '{\"tag_number\":\"038\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-12-29 16:34:44', '2025-12-29 16:34:44'),
(39, 47, 3, 'created', '{\"tag_number\":\"039\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-12-29 16:34:44', '2025-12-29 16:34:44'),
(40, 48, 3, 'created', '{\"tag_number\":\"040\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-12-29 16:34:44', '2025-12-29 16:34:44'),
(41, 49, 3, 'created', '{\"tag_number\":\"041\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-12-29 16:34:44', '2025-12-29 16:34:44'),
(42, 50, 3, 'created', '{\"tag_number\":\"042\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-12-29 16:34:44', '2025-12-29 16:34:44'),
(43, 51, 3, 'created', '{\"tag_number\":\"043\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-12-29 16:34:44', '2025-12-29 16:34:44'),
(44, 52, 3, 'created', '{\"tag_number\":\"044\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-12-29 16:34:44', '2025-12-29 16:34:44'),
(45, 53, 3, 'created', '{\"tag_number\":\"045\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-12-29 16:34:44', '2025-12-29 16:34:44'),
(46, 54, 3, 'created', '{\"tag_number\":\"046\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-12-29 16:34:44', '2025-12-29 16:34:44'),
(47, 55, 3, 'created', '{\"tag_number\":\"047\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-12-29 16:34:44', '2025-12-29 16:34:44'),
(48, 56, 3, 'created', '{\"tag_number\":\"048\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-12-29 16:34:44', '2025-12-29 16:34:44'),
(49, 57, 3, 'created', '{\"tag_number\":\"049\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-12-29 16:34:44', '2025-12-29 16:34:44'),
(50, 58, 3, 'created', '{\"tag_number\":\"050\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-12-29 16:34:44', '2025-12-29 16:34:44'),
(51, 12, 3, 'status_changed', '{\"from\":\"available\",\"to\":\"available\",\"reason\":\"Marked as available\",\"notes\":null}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-12-29 16:35:25', '2025-12-29 16:35:25'),
(52, 59, 3, 'created', '{\"tag_number\":\"051\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-12-30 23:26:59', '2025-12-30 23:26:59'),
(53, 60, 3, 'created', '{\"tag_number\":\"052\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-12-30 23:26:59', '2025-12-30 23:26:59'),
(54, 61, 3, 'created', '{\"tag_number\":\"053\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-12-30 23:26:59', '2025-12-30 23:26:59'),
(55, 62, 3, 'created', '{\"tag_number\":\"054\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-12-30 23:26:59', '2025-12-30 23:26:59'),
(56, 63, 3, 'created', '{\"tag_number\":\"055\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-12-30 23:26:59', '2025-12-30 23:26:59'),
(57, 64, 3, 'created', '{\"tag_number\":\"056\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-12-30 23:26:59', '2025-12-30 23:26:59'),
(58, 65, 3, 'created', '{\"tag_number\":\"057\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-12-30 23:27:00', '2025-12-30 23:27:00'),
(59, 66, 3, 'created', '{\"tag_number\":\"058\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-12-30 23:27:00', '2025-12-30 23:27:00'),
(60, 67, 3, 'created', '{\"tag_number\":\"059\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-12-30 23:27:00', '2025-12-30 23:27:00'),
(61, 68, 3, 'created', '{\"tag_number\":\"060\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-12-30 23:27:00', '2025-12-30 23:27:00'),
(62, 69, 3, 'created', '{\"tag_number\":\"061\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-12-30 23:27:00', '2025-12-30 23:27:00'),
(63, 70, 3, 'created', '{\"tag_number\":\"062\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-12-30 23:27:00', '2025-12-30 23:27:00'),
(64, 71, 3, 'created', '{\"tag_number\":\"063\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-12-30 23:27:00', '2025-12-30 23:27:00'),
(65, 72, 3, 'created', '{\"tag_number\":\"064\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-12-30 23:27:00', '2025-12-30 23:27:00'),
(66, 73, 3, 'created', '{\"tag_number\":\"065\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-12-30 23:27:00', '2025-12-30 23:27:00'),
(67, 74, 3, 'created', '{\"tag_number\":\"066\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-12-30 23:27:00', '2025-12-30 23:27:00'),
(68, 75, 3, 'created', '{\"tag_number\":\"067\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-12-30 23:27:00', '2025-12-30 23:27:00'),
(69, 76, 3, 'created', '{\"tag_number\":\"068\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-12-30 23:27:00', '2025-12-30 23:27:00'),
(70, 77, 3, 'created', '{\"tag_number\":\"069\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-12-30 23:27:00', '2025-12-30 23:27:00'),
(71, 78, 3, 'created', '{\"tag_number\":\"070\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-12-30 23:28:36', '2025-12-30 23:28:36'),
(72, 79, 3, 'created', '{\"tag_number\":\"071\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-12-30 23:28:36', '2025-12-30 23:28:36'),
(73, 80, 3, 'created', '{\"tag_number\":\"VIS-001\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2026-01-04 18:10:05', '2026-01-04 18:10:05'),
(74, 11, 3, 'status_changed', '{\"from\":\"available\",\"to\":\"available\",\"reason\":\"Marked as available\",\"notes\":null}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2026-01-04 18:10:37', '2026-01-04 18:10:37'),
(75, 81, 3, 'created', '{\"tag_number\":\"VIS-002\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2026-01-04 18:36:05', '2026-01-04 18:36:05');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `staff_id` varchar(255) NOT NULL COMMENT 'Service Number/Staff ID',
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `rank` varchar(255) DEFAULT NULL COMMENT 'Military/Police rank or position level',
  `appointment` varchar(255) DEFAULT NULL COMMENT 'Official appointment/title',
  `phone` varchar(255) DEFAULT NULL,
  `office_phone_number` varchar(255) DEFAULT NULL,
  `department` varchar(255) DEFAULT NULL,
  `user_type` enum('admin','receptionist','office_holder') NOT NULL DEFAULT 'office_holder',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `staff_id`, `email`, `email_verified_at`, `password`, `rank`, `appointment`, `phone`, `office_phone_number`, `department`, `user_type`, `is_active`, `remember_token`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'UF Salihu', 'SP1737', 'umarsalihu@nda.edu.ng', NULL, '$2y$12$X/GnWyug.zryrEX0HxITZ.0eSIJ41LbfQWSGDosJs3vgn7eo6Aana', NULL, 'Principal System Analyst', '09070651866', NULL, 'DICT', 'admin', 1, NULL, '2025-12-27 22:30:44', '2025-12-27 22:35:35', NULL),
(2, 'OA Olutoye', 'N/12345', 'oaolutoye@nda.edu.ng', NULL, '$2y$12$ugyEWXBfB3G/UqTRj0bMbuZhR8q7dj8HEUZwdnKNZb555ZExGuqvK', 'Maj Gen', 'The Commandant', '08033570985', NULL, 'HQ', 'office_holder', 1, NULL, '2025-12-28 09:54:52', '2025-12-28 09:55:40', NULL),
(3, 'Boss Mustapha', '23NA/86/13345', 'bmustapha@gmail.com', NULL, '$2y$12$cQZxOvvsi8CN9El8q2k91OhMuTj9pXke/LMt8uSqPjtXqSpQavEce', 'Pte', NULL, '08065805489', NULL, 'Intelligent', 'receptionist', 1, NULL, '2025-12-28 10:00:07', '2025-12-28 10:00:07', NULL),
(4, 'Ikenna Chukwu Devine', 'SP1661', 'ikennadevine@nda.edu.ng', NULL, '$2y$12$CrxoGH/nMJ4AD.pb6j31muDySukGG7AJDlZ5YX7F0E7OgJ9wfRz/e', 'Mr.', 'Principal System Analyst', '08066438756', NULL, 'DICT', 'office_holder', 1, NULL, '2026-01-01 10:53:08', '2026-01-01 10:54:17', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `visitors`
--

CREATE TABLE `visitors` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `visitor_code` varchar(255) NOT NULL COMMENT 'Unique visitor identifier',
  `full_name` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) NOT NULL,
  `company` varchar(255) DEFAULT NULL,
  `visit_type` enum('personal','official') NOT NULL DEFAULT 'official',
  `purpose` text NOT NULL,
  `address` text DEFAULT NULL,
  `to_see_user_id` bigint(20) UNSIGNED NOT NULL,
  `checked_in_by` bigint(20) UNSIGNED DEFAULT NULL,
  `checked_out_by` bigint(20) UNSIGNED DEFAULT NULL,
  `scheduled_time` datetime DEFAULT NULL COMMENT 'Scheduled meeting time',
  `check_in_time` datetime DEFAULT NULL COMMENT 'Actual check-in time',
  `check_out_time` datetime DEFAULT NULL COMMENT 'Actual check-out time',
  `status` enum('scheduled','waiting','checked_in','checked_out','no_show','cancelled','in_meeting') NOT NULL DEFAULT 'scheduled' COMMENT 'Visitor status',
  `visitor_tag_number` varchar(255) DEFAULT NULL,
  `live_image_path` varchar(255) DEFAULT NULL COMMENT 'Photo taken at check-in',
  `id_image_path` varchar(255) DEFAULT NULL COMMENT 'ID document photo',
  `notes` text DEFAULT NULL,
  `duration_minutes` int(11) DEFAULT NULL COMMENT 'Calculated duration in minutes',
  `meeting_start_time` datetime DEFAULT NULL COMMENT 'When meeting actually started',
  `meeting_end_time` datetime DEFAULT NULL COMMENT 'When meeting actually ended',
  `waiting_time_minutes` int(11) DEFAULT NULL COMMENT 'Time spent waiting before meeting',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `visitors`
--

INSERT INTO `visitors` (`id`, `visitor_code`, `full_name`, `email`, `phone`, `company`, `visit_type`, `purpose`, `address`, `to_see_user_id`, `checked_in_by`, `checked_out_by`, `scheduled_time`, `check_in_time`, `check_out_time`, `status`, `visitor_tag_number`, `live_image_path`, `id_image_path`, `notes`, `duration_minutes`, `meeting_start_time`, `meeting_end_time`, `waiting_time_minutes`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'VIS-20251228-A9EC0D', 'Yusuf Yusufari', 'yusufari33@gmail.com', '08023896570', 'Shark Logistics', 'official', 'To secure a contract', 'Bolari quarters Damaturu, Yobe State', 2, 3, 3, NULL, '2025-12-28 11:04:29', '2025-12-28 21:53:16', 'checked_out', 'TAG-20251228-0001', 'visitor_photos/2025/12/28/VIS-20251228-A9EC0D_1766916266.jpg', NULL, 'Cancelled by receptionist: The commandant order at 2025-12-28 17:32:15\n\nMeeting Note: Come with full documents\r\nCome back next week\n\nChecked out by receptionist: No notes provided at 2025-12-28 21:53:16', -649, '2025-12-28 17:43:17', NULL, -399, '2025-12-28 10:04:29', '2025-12-28 20:53:16', NULL),
(2, 'VIS-20251228-731F8C', 'David Amana', 'amana@naij.com', '0806345o6o4', 'Dolphins and Associate', 'official', 'To discuss about the construction of 15 addition officers quarters', 'Suite 18 Maitama Abuja, Nigeria', 2, 3, 3, NULL, '2025-12-28 22:36:23', '2025-12-28 23:10:14', 'checked_out', 'TAG-20251228-0002', 'visitor_photos/2025/12/28/VIS-20251228-731F8C_1766957783.jpg', NULL, 'Requires follow up\n\nMeeting Note: Plan rejected\n\nChecked out by receptionist: No notes provided at 2025-12-28 23:10:14', -34, '2025-12-28 22:49:19', NULL, -13, '2025-12-28 21:36:23', '2025-12-28 22:10:14', NULL),
(3, 'VIS-20251230-DBFDC9', 'Shehu Jaha', 'jahashehu@gmail.com', '08065358911', 'Xylom Computers', 'official', 'To discuss about supplying 50 all in one computers to Department of Defence and Security Studies', '228 Constitution Road opposite Ahmadu Bello Stadium, Kaduna.', 2, 3, 3, NULL, '2025-12-30 22:08:00', '2025-12-31 00:25:00', 'checked_out', 'TAG-20251230-0001', 'visitor_photos/2025/12/30/VIS-20251230-DBFDC9_1767128878.jpg', NULL, 'To discuss about the specification, pricing and date of delivery.\n\nChecked out by receptionist: Successful meeting at 2025-12-31 00:25:00\n\nMeeting Note: Requires careful suggestion\n\nMeeting Note: Requires careful suggestion\n\nMeeting Note: Requires careful suggestion\n\nMeeting Note: Requires careful suggestion\n\nMeeting Note: Requires careful suggestion\n\nMeeting Note: Requires careful suggestion\n\nMeeting Note: Requires careful suggestion\n\nMeeting Note: Requires careful suggestion\n\nMeeting Note: Requires careful suggestion', -137, '2025-12-31 00:12:08', '2025-12-31 00:15:47', -124, '2025-12-30 21:08:00', '2025-12-31 09:42:01', NULL),
(4, 'VIS-20251231-BA6A66', 'Isaac Lakambe', 'lakambe@hotmail.com', '08066240812', NULL, 'personal', 'Personal', 'No. 9 Isah Jatau Close Kamazo Kaduna', 2, 3, 3, NULL, '2025-12-31 11:51:59', '2025-12-31 20:37:14', 'cancelled', 'TAG-20251231-0001', 'visitor_photos/2025/12/31/VIS-20251231-BA6A66_1767178315.jpg', NULL, 'Checked out by receptionist: No notes provided at 2025-12-31 20:37:14\n\nCancelled by office holder. Reason: Finalize decisiion on phone', -525, '2025-12-31 20:28:35', '2025-12-31 20:33:03', -517, '2025-12-31 10:51:59', '2025-12-31 19:54:40', NULL),
(5, 'VIS-20260102-A104BF', 'Idris Alber', 'alber@rocketmail.com', '+2348054678219', 'Columbia Pictures', 'official', 'Discussion about online coverage of passing out parade to oversees viewers.', 'Danvier, Brooklyn USA.', 4, 3, 3, NULL, '2026-01-02 15:40:42', '2026-01-03 22:06:53', 'checked_out', 'TAG-20260102-0001', 'visitor_photos/2026/01/02/VIS-20260102-A104BF_1767364842.jpg', NULL, 'Checked out by receptionist: No notes provided at 2026-01-03 22:06:53', -1826, '2026-01-03 21:59:18', NULL, -1819, '2026-01-02 14:40:42', '2026-01-03 21:06:53', NULL),
(6, 'VIS-20260103-DBBE66', 'Sandra Alibaba', NULL, '08066785412', 'Sigma Logistics', 'official', 'To secure a contract', 'Abuja', 2, 3, 3, NULL, '2026-01-03 22:19:41', '2026-01-03 22:24:16', 'checked_out', 'TAG-20260103-0001', 'visitor_photos/2026/01/03/VIS-20260103-DBBE66_1767475181.jpg', NULL, NULL, -5, NULL, NULL, NULL, '2026-01-03 21:19:41', '2026-01-03 21:24:16', NULL),
(7, 'VIS-20260104-B26E86', 'Umar Faruk Salihu', 'usfaruk619@gmail.com', '09070651866', 'SoftByte', 'official', 'To Secure a huge contract', 'No. 9 Sarki Crescent U/Dankande', 4, 3, NULL, NULL, '2026-01-04 19:37:47', NULL, 'waiting', 'TAG-20260104-0001', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-01-04 18:37:47', '2026-01-04 18:37:47', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `visitor_logs`
--

CREATE TABLE `visitor_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `visitor_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `action` enum('created','check_in','check_out','rescheduled','note_added','status_changed','cancelled','meeting_started','meeting_ended','visitor_waiting','tag_issued','id_verified','photo_captured') NOT NULL,
  `old_status` varchar(255) DEFAULT NULL,
  `new_status` varchar(255) DEFAULT NULL,
  `details` text DEFAULT NULL COMMENT 'JSON data with action details',
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `visitor_logs`
--

INSERT INTO `visitor_logs` (`id`, `visitor_id`, `user_id`, `action`, `old_status`, `new_status`, `details`, `ip_address`, `user_agent`, `created_at`, `updated_at`) VALUES
(1, 1, 3, 'cancelled', 'waiting', 'cancelled', '{\"reason\":\"The commandant order\",\"cancelled_by\":\"Boss Mustapha\",\"time\":\"2025-12-28 17:32:16\"}', NULL, NULL, '2025-12-28 16:32:16', '2025-12-28 16:32:16'),
(2, 1, 1, 'status_changed', 'cancelled', 'checked_in', '\"{\\\"changed_by\\\":\\\"UF Salihu\\\",\\\"reason\\\":\\\"Admin update\\\"}\"', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-12-28 16:39:12', '2025-12-28 16:39:12'),
(3, 1, 1, 'status_changed', 'checked_in', 'waiting', '\"{\\\"changed_by\\\":\\\"UF Salihu\\\",\\\"reason\\\":\\\"Admin update\\\"}\"', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-12-28 16:41:47', '2025-12-28 16:41:47'),
(4, 4, 1, 'status_changed', 'checked_out', 'scheduled', '\"{\\\"changed_by\\\":\\\"UF Salihu\\\",\\\"reason\\\":\\\"Admin update\\\"}\"', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-12-31 19:51:48', '2025-12-31 19:51:48'),
(5, 5, 3, 'meeting_started', 'waiting', 'in_meeting', '{\"started_by\":\"Boss Mustapha\",\"time\":\"2026-01-03 21:59:18\"}', NULL, NULL, '2026-01-03 20:59:18', '2026-01-03 20:59:18'),
(6, 6, 3, 'check_out', 'waiting', 'checked_out', '{\"check_out_time\":\"2026-01-03 22:24:16\",\"reason\":null,\"checked_out_by\":\"Boss Mustapha\"}', NULL, NULL, '2026-01-03 21:24:16', '2026-01-03 21:24:16');

-- --------------------------------------------------------

--
-- Table structure for table `visitor_settings`
--

CREATE TABLE `visitor_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `setting_key` varchar(255) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `setting_type` varchar(255) NOT NULL DEFAULT 'string' COMMENT 'string, integer, boolean, json',
  `category` varchar(255) NOT NULL DEFAULT 'general',
  `description` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `visitor_settings`
--

INSERT INTO `visitor_settings` (`id`, `setting_key`, `setting_value`, `setting_type`, `category`, `description`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'auto_generate_visitor_code', 'true', 'boolean', 'code_generation', 'Automatically generate visitor code', 1, '2025-12-27 22:18:28', '2025-12-27 22:18:28'),
(2, 'visitor_code_prefix', 'VIS', 'string', 'code_generation', 'Prefix for visitor codes', 1, '2025-12-27 22:18:28', '2025-12-27 22:18:28'),
(3, 'require_photo_on_checkin', 'true', 'boolean', 'checkin', 'Require photo capture during check-in', 1, '2025-12-27 22:18:28', '2025-12-27 22:18:28'),
(4, 'require_id_verification', 'false', 'boolean', 'checkin', 'Require ID verification', 1, '2025-12-27 22:18:28', '2025-12-27 22:18:28'),
(5, 'default_visit_type', 'official', 'string', 'general', 'Default visit type for new visitors', 1, '2025-12-27 22:18:28', '2025-12-27 22:18:28'),
(6, 'auto_checkout_after_hours', '8', 'integer', 'checkout', 'Automatically check out visitors after X hours', 1, '2025-12-27 22:18:28', '2025-12-27 22:18:28'),
(7, 'max_waiting_time_minutes', '60', 'integer', 'waiting', 'Maximum allowed waiting time in minutes', 1, '2025-12-27 22:18:28', '2025-12-27 22:18:28'),
(8, 'notify_on_long_wait', 'true', 'boolean', 'waiting', 'Notify when visitor has been waiting too long', 1, '2025-12-27 22:18:28', '2025-12-27 22:18:28'),
(9, 'long_wait_threshold_minutes', '30', 'integer', 'waiting', 'Threshold for considering a wait as \"long\"', 1, '2025-12-27 22:18:28', '2025-12-27 22:18:28');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_log`
--
ALTER TABLE `activity_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `subject` (`subject_type`,`subject_id`),
  ADD KEY `causer` (`causer_type`,`causer_id`),
  ADD KEY `activity_log_log_name_index` (`log_name`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `meeting_notes`
--
ALTER TABLE `meeting_notes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `meeting_notes_visitor_id_created_at_index` (`visitor_id`,`created_at`),
  ADD KEY `meeting_notes_office_holder_id_created_at_index` (`office_holder_id`,`created_at`),
  ADD KEY `meeting_notes_follow_up_date_index` (`follow_up_date`),
  ADD KEY `meeting_notes_requires_follow_up_follow_up_date_index` (`requires_follow_up`,`follow_up_date`),
  ADD KEY `meeting_notes_importance_index` (`importance`),
  ADD KEY `meeting_notes_meeting_outcome_index` (`meeting_outcome`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `system_settings`
--
ALTER TABLE `system_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `system_settings_key_unique` (`key`),
  ADD KEY `system_settings_created_by_foreign` (`created_by`),
  ADD KEY `system_settings_updated_by_foreign` (`updated_by`),
  ADD KEY `system_settings_category_subcategory_index` (`category`,`subcategory`),
  ADD KEY `system_settings_module_category_index` (`module`,`category`),
  ADD KEY `system_settings_is_public_category_index` (`is_public`,`category`),
  ADD KEY `system_settings_category_index` (`category`),
  ADD KEY `system_settings_subcategory_index` (`subcategory`);

--
-- Indexes for table `tags`
--
ALTER TABLE `tags`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tags_tag_number_unique` (`tag_number`),
  ADD KEY `tags_current_visitor_id_foreign` (`current_visitor_id`),
  ADD KEY `tags_last_visitor_id_foreign` (`last_visitor_id`),
  ADD KEY `tags_created_by_foreign` (`created_by`),
  ADD KEY `tags_updated_by_foreign` (`updated_by`),
  ADD KEY `tags_status_index` (`status`),
  ADD KEY `tags_tag_number_index` (`tag_number`),
  ADD KEY `tags_last_issued_at_index` (`last_issued_at`);

--
-- Indexes for table `tag_logs`
--
ALTER TABLE `tag_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tag_logs_user_id_foreign` (`user_id`),
  ADD KEY `tag_logs_tag_id_index` (`tag_id`),
  ADD KEY `tag_logs_action_index` (`action`),
  ADD KEY `tag_logs_created_at_index` (`created_at`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_staff_id_unique` (`staff_id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_user_type_is_active_index` (`user_type`,`is_active`),
  ADD KEY `users_staff_id_index` (`staff_id`),
  ADD KEY `users_department_index` (`department`);

--
-- Indexes for table `visitors`
--
ALTER TABLE `visitors`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `visitors_visitor_code_unique` (`visitor_code`),
  ADD UNIQUE KEY `visitors_visitor_tag_number_unique` (`visitor_tag_number`),
  ADD KEY `visitors_checked_in_by_foreign` (`checked_in_by`),
  ADD KEY `visitors_checked_out_by_foreign` (`checked_out_by`),
  ADD KEY `visitors_status_check_in_time_index` (`status`,`check_in_time`),
  ADD KEY `visitors_to_see_user_id_check_in_time_index` (`to_see_user_id`,`check_in_time`),
  ADD KEY `visitors_visitor_code_index` (`visitor_code`),
  ADD KEY `visitors_visitor_tag_number_index` (`visitor_tag_number`),
  ADD KEY `visitors_visit_type_check_in_time_index` (`visit_type`,`check_in_time`),
  ADD KEY `visitors_check_in_time_index` (`check_in_time`);

--
-- Indexes for table `visitor_logs`
--
ALTER TABLE `visitor_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `visitor_logs_visitor_id_created_at_index` (`visitor_id`,`created_at`),
  ADD KEY `visitor_logs_user_id_created_at_index` (`user_id`,`created_at`),
  ADD KEY `visitor_logs_action_index` (`action`),
  ADD KEY `visitor_logs_created_at_index` (`created_at`);

--
-- Indexes for table `visitor_settings`
--
ALTER TABLE `visitor_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `visitor_settings_setting_key_unique` (`setting_key`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_log`
--
ALTER TABLE `activity_log`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=108;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `meeting_notes`
--
ALTER TABLE `meeting_notes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `system_settings`
--
ALTER TABLE `system_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tags`
--
ALTER TABLE `tags`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=82;

--
-- AUTO_INCREMENT for table `tag_logs`
--
ALTER TABLE `tag_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=76;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `visitors`
--
ALTER TABLE `visitors`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `visitor_logs`
--
ALTER TABLE `visitor_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `visitor_settings`
--
ALTER TABLE `visitor_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `meeting_notes`
--
ALTER TABLE `meeting_notes`
  ADD CONSTRAINT `meeting_notes_office_holder_id_foreign` FOREIGN KEY (`office_holder_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `meeting_notes_visitor_id_foreign` FOREIGN KEY (`visitor_id`) REFERENCES `visitors` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `system_settings`
--
ALTER TABLE `system_settings`
  ADD CONSTRAINT `system_settings_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `system_settings_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `tags`
--
ALTER TABLE `tags`
  ADD CONSTRAINT `tags_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `tags_current_visitor_id_foreign` FOREIGN KEY (`current_visitor_id`) REFERENCES `visitors` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `tags_last_visitor_id_foreign` FOREIGN KEY (`last_visitor_id`) REFERENCES `visitors` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `tags_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `tag_logs`
--
ALTER TABLE `tag_logs`
  ADD CONSTRAINT `tag_logs_tag_id_foreign` FOREIGN KEY (`tag_id`) REFERENCES `tags` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tag_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `visitors`
--
ALTER TABLE `visitors`
  ADD CONSTRAINT `visitors_checked_in_by_foreign` FOREIGN KEY (`checked_in_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `visitors_checked_out_by_foreign` FOREIGN KEY (`checked_out_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `visitors_to_see_user_id_foreign` FOREIGN KEY (`to_see_user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `visitor_logs`
--
ALTER TABLE `visitor_logs`
  ADD CONSTRAINT `visitor_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `visitor_logs_visitor_id_foreign` FOREIGN KEY (`visitor_id`) REFERENCES `visitors` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
