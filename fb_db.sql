-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 09, 2026 at 04:46 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `facebook_database`
--

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `post_id` int(11) NOT NULL,
  `comment` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `comments`
--

INSERT INTO `comments` (`id`, `user_id`, `post_id`, `comment`, `created_at`) VALUES
(1, 3, 11, 'yo', '2026-06-25 06:04:00'),
(2, 3, 4, 'hehe', '2026-06-25 06:41:05'),
(3, 7, 5, 'hello', '2026-07-29 18:06:28'),
(4, 7, 4, 'warida', '2026-07-29 18:07:33'),
(5, 1, 15, 'nice', '2026-07-31 10:33:38'),
(6, 1, 15, 'what', '2026-07-31 11:13:58'),
(8, 10, 23, 'Fired up', '2026-08-04 05:27:47'),
(10, 17, 50, 'Hustle Loyalty Respect 🔥', '2026-08-04 07:44:09'),
(11, 16, 30, 'My friend 😮', '2026-08-04 11:30:07'),
(13, 16, 38, 'Make america great again', '2026-08-04 11:43:06'),
(14, 12, 23, 'nice', '2026-08-04 11:44:31'),
(15, 12, 41, 'what a match', '2026-08-04 11:44:53'),
(16, 10, 54, '🔥', '2026-08-04 11:59:05'),
(18, 22, 60, 'wow', '2026-08-09 14:31:37');

-- --------------------------------------------------------

--
-- Table structure for table `comment_likes`
--

CREATE TABLE `comment_likes` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `comment_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `comment_likes`
--

INSERT INTO `comment_likes` (`id`, `user_id`, `comment_id`) VALUES
(5, 3, 2),
(6, 3, 5),
(4, 4, 2),
(3, 4, 4),
(2, 4, 5),
(1, 4, 6),
(14, 9, 16),
(7, 10, 8),
(12, 10, 14),
(13, 10, 15),
(9, 12, 8),
(16, 12, 15),
(10, 16, 9),
(11, 16, 13),
(8, 17, 10),
(15, 19, 17);

-- --------------------------------------------------------

--
-- Table structure for table `friends`
--

CREATE TABLE `friends` (
  `id` int(100) NOT NULL,
  `sender_id` int(100) NOT NULL,
  `receiver_id` int(100) NOT NULL,
  `status` varchar(120) NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `friends`
--

INSERT INTO `friends` (`id`, `sender_id`, `receiver_id`, `status`, `created_at`) VALUES
(2, 4, 1, 'accepted', '2026-06-16 07:11:11'),
(5, 1, 5, 'accepted', '2026-06-25 07:03:38'),
(7, 1, 6, 'pending', '2026-07-29 13:10:48'),
(8, 1, 2, 'accepted', '2026-07-29 13:10:51'),
(9, 2, 7, 'accepted', '2026-07-29 14:17:10'),
(11, 4, 2, 'pending', '2026-07-29 14:37:36'),
(12, 3, 5, 'accepted', '2026-07-29 18:10:41'),
(15, 5, 4, 'accepted', '2026-07-29 18:19:40'),
(17, 4, 7, 'pending', '2026-07-31 11:40:33'),
(18, 3, 4, 'accepted', '2026-07-31 16:28:53'),
(19, 3, 1, 'accepted', '2026-07-31 16:29:13'),
(20, 5, 7, 'pending', '2026-07-31 18:09:29'),
(21, 5, 2, 'pending', '2026-07-31 18:09:35'),
(22, 13, 9, 'accepted', '2026-08-04 05:14:16'),
(23, 10, 9, 'accepted', '2026-08-04 05:20:06'),
(24, 10, 13, 'accepted', '2026-08-04 05:20:10'),
(25, 10, 12, 'accepted', '2026-08-04 05:28:09'),
(26, 14, 16, 'accepted', '2026-08-04 05:36:39'),
(27, 14, 15, 'accepted', '2026-08-04 05:36:45'),
(28, 15, 16, 'accepted', '2026-08-04 05:41:36'),
(29, 11, 10, 'pending', '2026-08-04 05:47:43'),
(30, 11, 9, 'pending', '2026-08-04 05:47:49'),
(31, 11, 12, 'accepted', '2026-08-04 05:47:56'),
(32, 11, 13, 'pending', '2026-08-04 05:48:55'),
(33, 17, 9, 'accepted', '2026-08-04 05:56:04'),
(34, 17, 13, 'pending', '2026-08-04 05:56:08'),
(35, 17, 10, 'accepted', '2026-08-04 05:56:14'),
(36, 17, 1, 'pending', '2026-08-04 05:56:18'),
(37, 16, 13, 'pending', '2026-08-04 06:03:57'),
(38, 12, 17, 'accepted', '2026-08-04 06:22:03'),
(39, 12, 9, 'accepted', '2026-08-04 06:24:04'),
(40, 18, 19, 'accepted', '2026-08-04 07:11:03'),
(41, 18, 17, 'accepted', '2026-08-04 07:12:22'),
(42, 18, 13, 'pending', '2026-08-04 07:12:26'),
(43, 18, 9, 'pending', '2026-08-04 07:12:29'),
(44, 18, 10, 'accepted', '2026-08-04 07:12:32'),
(45, 18, 11, 'accepted', '2026-08-04 07:12:39'),
(46, 20, 18, 'pending', '2026-08-04 07:18:53'),
(47, 20, 19, 'accepted', '2026-08-04 07:18:54'),
(48, 20, 17, 'accepted', '2026-08-04 07:18:56'),
(49, 20, 13, 'pending', '2026-08-04 07:18:59'),
(50, 20, 11, 'accepted', '2026-08-04 07:19:02'),
(51, 20, 10, 'accepted', '2026-08-04 07:19:03'),
(52, 20, 9, 'pending', '2026-08-04 07:19:05'),
(53, 20, 1, 'pending', '2026-08-04 07:19:07'),
(54, 11, 19, 'accepted', '2026-08-04 07:27:00'),
(55, 11, 17, 'accepted', '2026-08-04 07:27:03'),
(56, 19, 9, 'accepted', '2026-08-04 11:27:21'),
(57, 10, 19, 'pending', '2026-08-04 11:59:31'),
(58, 21, 19, 'accepted', '2026-08-04 17:49:31'),
(59, 10, 14, 'accepted', '2026-08-06 06:01:04'),
(60, 22, 19, 'pending', '2026-08-09 14:28:42'),
(61, 22, 20, 'pending', '2026-08-09 14:28:43'),
(62, 22, 18, 'pending', '2026-08-09 14:28:44'),
(63, 22, 17, 'pending', '2026-08-09 14:28:45'),
(64, 22, 16, 'pending', '2026-08-09 14:28:45'),
(65, 22, 15, 'pending', '2026-08-09 14:28:46'),
(66, 22, 14, 'pending', '2026-08-09 14:28:47'),
(67, 22, 13, 'pending', '2026-08-09 14:28:48'),
(68, 10, 22, 'accepted', '2026-08-09 14:29:06');

-- --------------------------------------------------------

--
-- Table structure for table `likes`
--

CREATE TABLE `likes` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `post_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `likes`
--

INSERT INTO `likes` (`id`, `user_id`, `post_id`, `created_at`) VALUES
(1, 4, 10, '2026-06-25 06:39:21'),
(2, 3, 11, '2026-06-25 06:39:21'),
(3, 3, 4, '2026-06-25 06:39:21'),
(4, 3, 10, '2026-06-25 06:39:21'),
(5, 1, 9, '2026-06-25 11:05:57'),
(6, 7, 10, '2026-07-29 18:06:19'),
(7, 7, 4, '2026-07-29 18:07:23'),
(8, 3, 12, '2026-07-29 18:09:13'),
(9, 4, 12, '2026-07-29 18:18:28'),
(10, 7, 5, '2026-07-30 19:14:31'),
(11, 1, 12, '2026-07-31 09:41:46'),
(12, 1, 15, '2026-07-31 10:33:23'),
(13, 1, 14, '2026-07-31 10:33:49'),
(14, 1, 16, '2026-07-31 11:13:38'),
(15, 4, 18, '2026-07-31 11:41:39'),
(16, 3, 13, '2026-07-31 15:18:31'),
(17, 4, 4, '2026-07-31 18:24:17'),
(18, 4, 15, '2026-07-31 19:26:40'),
(19, 5, 10, '2026-07-31 19:42:12'),
(21, 14, 28, '2026-08-04 05:35:53'),
(23, 17, 37, '2026-08-04 05:55:55'),
(24, 16, 38, '2026-08-04 05:59:43'),
(25, 16, 40, '2026-08-04 06:16:41'),
(26, 12, 23, '2026-08-04 06:24:21'),
(28, 19, 44, '2026-08-04 07:04:42'),
(32, 17, 48, '2026-08-04 07:28:09'),
(33, 17, 46, '2026-08-04 07:33:03'),
(34, 17, 42, '2026-08-04 07:33:07'),
(35, 17, 41, '2026-08-04 07:33:12'),
(38, 17, 51, '2026-08-04 07:53:42'),
(40, 14, 31, '2026-08-04 08:14:47'),
(41, 14, 30, '2026-08-04 08:14:50'),
(42, 15, 28, '2026-08-04 08:23:31'),
(43, 15, 30, '2026-08-04 10:19:13'),
(44, 12, 37, '2026-08-04 11:07:05'),
(45, 12, 34, '2026-08-04 11:07:08'),
(49, 12, 51, '2026-08-04 11:11:48'),
(50, 19, 51, '2026-08-04 11:26:53'),
(51, 19, 50, '2026-08-04 11:26:57'),
(54, 10, 42, '2026-08-04 11:48:30'),
(55, 10, 20, '2026-08-04 11:50:45'),
(56, 10, 19, '2026-08-04 11:50:48'),
(57, 10, 24, '2026-08-04 11:53:36'),
(58, 10, 23, '2026-08-04 11:53:40'),
(60, 9, 54, '2026-08-04 11:59:52'),
(62, 9, 43, '2026-08-04 12:00:32'),
(64, 19, 19, '2026-08-04 17:50:56'),
(65, 19, 20, '2026-08-04 17:51:00'),
(67, 10, 54, '2026-08-06 06:00:59'),
(68, 14, 24, '2026-08-06 06:01:43'),
(69, 10, 59, '2026-08-06 06:02:01'),
(70, 12, 24, '2026-08-06 06:43:09'),
(71, 12, 54, '2026-08-06 06:43:14'),
(72, 13, 54, '2026-08-06 06:44:13'),
(73, 14, 29, '2026-08-09 13:30:42'),
(74, 14, 40, '2026-08-09 13:31:09'),
(75, 22, 24, '2026-08-09 14:29:36'),
(76, 22, 23, '2026-08-09 14:29:41');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(150) NOT NULL,
  `sender_id` int(150) NOT NULL,
  `receiver_id` int(150) NOT NULL,
  `type` varchar(50) NOT NULL,
  `post_id` int(150) DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `sender_id`, `receiver_id`, `type`, `post_id`, `is_read`, `created_at`) VALUES
(2, 4, 2, 'friend_request', NULL, 0, '2026-07-29 14:37:36'),
(3, 7, 4, 'like', 10, 1, '2026-07-29 18:06:19'),
(4, 7, 2, 'comment', 5, 0, '2026-07-29 18:06:28'),
(5, 7, 1, 'like', 4, 1, '2026-07-29 18:07:23'),
(6, 7, 1, 'comment', 4, 1, '2026-07-29 18:07:33'),
(7, 3, 1, 'like', 12, 1, '2026-07-29 18:09:13'),
(8, 3, 5, 'friend_request', NULL, 1, '2026-07-29 18:10:41'),
(11, 4, 1, 'like', 12, 1, '2026-07-29 18:18:28'),
(12, 5, 4, 'friend_request', NULL, 1, '2026-07-29 18:19:40'),
(13, 7, 2, 'like', 5, 0, '2026-07-30 19:14:31'),
(15, 4, 7, 'friend_request', NULL, 0, '2026-07-31 11:40:33'),
(16, 3, 4, 'like', 13, 1, '2026-07-31 15:18:31'),
(17, 3, 4, 'friend_request', NULL, 1, '2026-07-31 16:28:53'),
(18, 3, 1, 'friend_request', NULL, 1, '2026-07-31 16:29:13'),
(19, 5, 7, 'friend_request', NULL, 0, '2026-07-31 18:09:29'),
(20, 5, 2, 'friend_request', NULL, 0, '2026-07-31 18:09:35'),
(21, 4, 1, 'like', 4, 0, '2026-07-31 18:24:17'),
(22, 4, 1, 'comment_like', 15, 0, '2026-07-31 18:43:33'),
(23, 4, 1, 'comment_like', 15, 0, '2026-07-31 18:43:37'),
(24, 4, 7, 'comment_like', 4, 0, '2026-07-31 18:43:46'),
(25, 4, 3, 'comment_like', 4, 1, '2026-07-31 18:43:52'),
(26, 3, 1, 'comment_like', 15, 0, '2026-07-31 18:44:30'),
(27, 4, 1, 'like', 15, 0, '2026-07-31 19:26:40'),
(28, 5, 4, 'like', 10, 0, '2026-07-31 19:42:12'),
(29, 13, 9, 'friend_request', NULL, 1, '2026-08-04 05:14:16'),
(30, 10, 9, 'friend_request', NULL, 1, '2026-08-04 05:20:06'),
(31, 10, 13, 'friend_request', NULL, 1, '2026-08-04 05:20:10'),
(32, 10, 12, 'friend_request', NULL, 1, '2026-08-04 05:28:09'),
(33, 14, 16, 'friend_request', NULL, 1, '2026-08-04 05:36:39'),
(34, 14, 15, 'friend_request', NULL, 1, '2026-08-04 05:36:45'),
(35, 15, 16, 'friend_request', NULL, 1, '2026-08-04 05:41:36'),
(37, 11, 10, 'friend_request', NULL, 1, '2026-08-04 05:47:43'),
(38, 11, 9, 'friend_request', NULL, 1, '2026-08-04 05:47:50'),
(39, 11, 12, 'friend_request', NULL, 1, '2026-08-04 05:47:56'),
(40, 11, 13, 'friend_request', NULL, 1, '2026-08-04 05:48:55'),
(41, 17, 9, 'friend_request', NULL, 1, '2026-08-04 05:56:04'),
(42, 17, 13, 'friend_request', NULL, 1, '2026-08-04 05:56:08'),
(43, 17, 10, 'friend_request', NULL, 1, '2026-08-04 05:56:14'),
(44, 17, 1, 'friend_request', NULL, 0, '2026-08-04 05:56:18'),
(45, 16, 13, 'friend_request', NULL, 1, '2026-08-04 06:03:57'),
(46, 12, 17, 'friend_request', NULL, 1, '2026-08-04 06:22:03'),
(47, 12, 9, 'friend_request', NULL, 1, '2026-08-04 06:24:04'),
(48, 12, 10, 'like', 23, 1, '2026-08-04 06:24:21'),
(49, 18, 19, 'friend_request', NULL, 1, '2026-08-04 07:11:03'),
(50, 18, 17, 'friend_request', NULL, 1, '2026-08-04 07:12:22'),
(51, 18, 13, 'friend_request', NULL, 1, '2026-08-04 07:12:26'),
(52, 18, 9, 'friend_request', NULL, 1, '2026-08-04 07:12:29'),
(53, 18, 10, 'friend_request', NULL, 1, '2026-08-04 07:12:32'),
(54, 18, 11, 'friend_request', NULL, 1, '2026-08-04 07:12:39'),
(55, 20, 18, 'friend_request', NULL, 0, '2026-08-04 07:18:53'),
(56, 20, 19, 'friend_request', NULL, 1, '2026-08-04 07:18:54'),
(57, 20, 17, 'friend_request', NULL, 1, '2026-08-04 07:18:56'),
(58, 20, 13, 'friend_request', NULL, 1, '2026-08-04 07:18:59'),
(59, 20, 11, 'friend_request', NULL, 1, '2026-08-04 07:19:02'),
(60, 20, 10, 'friend_request', NULL, 1, '2026-08-04 07:19:03'),
(62, 20, 1, 'friend_request', NULL, 0, '2026-08-04 07:19:07'),
(63, 11, 19, 'friend_request', NULL, 1, '2026-08-04 07:27:00'),
(64, 11, 17, 'friend_request', NULL, 1, '2026-08-04 07:27:03'),
(68, 17, 18, 'like', 48, 0, '2026-08-04 07:28:09'),
(69, 17, 18, 'like', 46, 0, '2026-08-04 07:33:03'),
(70, 17, 12, 'like', 42, 1, '2026-08-04 07:33:07'),
(71, 17, 12, 'like', 41, 1, '2026-08-04 07:33:12'),
(73, 17, 20, 'comment', 50, 0, '2026-08-04 07:44:09'),
(75, 17, 11, 'like', 51, 0, '2026-08-04 07:53:42'),
(77, 14, 15, 'like', 31, 1, '2026-08-04 08:14:47'),
(78, 14, 15, 'like', 30, 1, '2026-08-04 08:14:50'),
(79, 15, 14, 'like', 28, 1, '2026-08-04 08:23:31'),
(80, 12, 10, 'comment_like', 23, 1, '2026-08-04 11:06:34'),
(81, 12, 17, 'like', 37, 0, '2026-08-04 11:07:05'),
(82, 12, 11, 'like', 34, 0, '2026-08-04 11:07:08'),
(84, 12, 11, 'like', 51, 0, '2026-08-04 11:11:48'),
(85, 19, 11, 'like', 51, 0, '2026-08-04 11:26:53'),
(86, 19, 20, 'like', 50, 0, '2026-08-04 11:26:57'),
(87, 19, 9, 'friend_request', NULL, 1, '2026-08-04 11:27:21'),
(88, 16, 15, 'comment', 30, 0, '2026-08-04 11:30:07'),
(89, 16, 15, 'comment', 30, 0, '2026-08-04 11:31:03'),
(90, 12, 10, 'comment', 23, 1, '2026-08-04 11:44:31'),
(91, 10, 12, 'comment_like', 23, 1, '2026-08-04 11:45:12'),
(92, 10, 12, 'comment_like', 41, 1, '2026-08-04 11:48:21'),
(95, 10, 12, 'like', 42, 1, '2026-08-04 11:48:30'),
(96, 10, 9, 'like', 20, 1, '2026-08-04 11:50:45'),
(97, 10, 9, 'like', 19, 1, '2026-08-04 11:50:48'),
(99, 10, 9, 'comment', 54, 1, '2026-08-04 11:59:05'),
(100, 10, 19, 'friend_request', NULL, 1, '2026-08-04 11:59:31'),
(101, 9, 10, 'comment_like', 54, 1, '2026-08-04 11:59:56'),
(103, 9, 19, 'like', 43, 1, '2026-08-04 12:00:32'),
(104, 21, 19, 'friend_request', NULL, 1, '2026-08-04 17:49:31'),
(106, 19, 21, 'comment', 58, 0, '2026-08-04 17:50:15'),
(107, 19, 9, 'like', 19, 0, '2026-08-04 17:50:56'),
(108, 19, 9, 'like', 20, 0, '2026-08-04 17:51:00'),
(110, 10, 9, 'like', 54, 0, '2026-08-06 06:00:59'),
(111, 10, 14, 'friend_request', NULL, 1, '2026-08-06 06:01:04'),
(112, 14, 10, 'like', 24, 1, '2026-08-06 06:01:43'),
(113, 10, 14, 'like', 59, 1, '2026-08-06 06:02:01'),
(114, 12, 10, 'like', 24, 1, '2026-08-06 06:43:09'),
(115, 12, 9, 'like', 54, 0, '2026-08-06 06:43:14'),
(116, 13, 9, 'like', 54, 0, '2026-08-06 06:44:13'),
(117, 14, 16, 'like', 40, 0, '2026-08-09 13:31:09'),
(118, 22, 19, 'friend_request', NULL, 0, '2026-08-09 14:28:42'),
(119, 22, 20, 'friend_request', NULL, 0, '2026-08-09 14:28:43'),
(120, 22, 18, 'friend_request', NULL, 0, '2026-08-09 14:28:44'),
(121, 22, 17, 'friend_request', NULL, 0, '2026-08-09 14:28:45'),
(122, 22, 16, 'friend_request', NULL, 0, '2026-08-09 14:28:45'),
(123, 22, 15, 'friend_request', NULL, 0, '2026-08-09 14:28:46'),
(124, 22, 14, 'friend_request', NULL, 0, '2026-08-09 14:28:47'),
(125, 22, 13, 'friend_request', NULL, 0, '2026-08-09 14:28:48'),
(126, 10, 22, 'friend_request', NULL, 1, '2026-08-09 14:29:06'),
(127, 22, 10, 'like', 24, 1, '2026-08-09 14:29:36'),
(128, 22, 10, 'like', 23, 1, '2026-08-09 14:29:41');

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

CREATE TABLE `posts` (
  `id` int(11) NOT NULL,
  `user_id` int(200) NOT NULL,
  `content` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `posts`
--

INSERT INTO `posts` (`id`, `user_id`, `content`, `created_at`, `image`) VALUES
(19, 9, 'Every film teaches you something new. The learning never stops.', '2026-08-04 05:12:03', ''),
(20, 9, 'Coffee, a good script, and a beautiful sunrise. That\'s a pretty good way to start the day.', '2026-08-04 05:12:25', ''),
(21, 13, 'Art has the power to bring people together. Excited to begin another meaningful project soon.', '2026-08-04 05:13:33', ''),
(22, 13, 'Travel has taught me that kindness exists in every corner of the world. Let\'s continue to support one another.', '2026-08-04 05:13:53', ''),
(23, 10, 'Early morning workout ✅\r\nConsistency beats motivation every time. Keep pushing, even on the days you don\'t feel like it. 💪', '2026-08-04 05:19:38', '3220d34236e5d5e9.jpg'),
(24, 10, 'Every challenge is an opportunity to improve. Stay disciplined, stay humble, and never stop learning.', '2026-08-04 05:19:56', ''),
(28, 14, 'Had a productive meeting with Prime Minister Giorgia Meloni today. We discussed strengthening cooperation in innovation, trade, clean energy, and technology. India values its friendship with Italy, and together we look forward to creating new opportunities for our people.\r\n\r\n🇮🇳🤝🇮🇹', '2026-08-04 05:35:42', 'e6d079d7989ffe19.jpg'),
(29, 14, 'India\'s greatest strength lies in its people. Together, with determination and innovation, we continue building a brighter future for every citizen.\r\n\r\nJai Hind! 🇮🇳', '2026-08-04 05:36:31', ''),
(30, 15, 'It was a pleasure meeting Prime Minister Narendra Modi today. Italy and India share a strong partnership built on mutual respect and common goals. Looking forward to expanding our cooperation across business, culture, and innovation.\r\n\r\n🇮🇹🤝🇮🇳', '2026-08-04 05:40:53', '049c7bb40dbfea8a.jpg'),
(31, 15, 'Italy\'s strength comes from the dedication, resilience, and hard work of its people. Together, we continue building a brighter future for our nation.\r\n\r\n🇮🇹', '2026-08-04 05:41:14', ''),
(34, 11, 'Movie nights are always better with popcorn... and absolutely no spoilers! 🍿😂', '2026-08-04 05:48:38', ''),
(37, 17, 'Another incredible day on set! Grateful to work with such a talented team. I can\'t wait to share what\'s coming next. 🎬', '2026-08-04 05:55:44', '78e8c88886dee831.jpg'),
(38, 16, 'A beautiful day to get things done. Stay focused, work hard, and never stop believing in yourself.', '2026-08-04 05:59:28', 'c711fe518505e37a.jpg'),
(40, 16, 'Leadership is about making decisions, solving problems, and bringing people together. Looking forward to what comes next.', '2026-08-04 06:03:31', 'c490629403afe065.webp'),
(41, 12, 'The king doesn\'t ask for permission. He walks in, gets the job done, and leaves with the victory. 👑🔥', '2026-08-04 06:21:23', '092d9a662c7d90f3.jpg'),
(43, 19, 'Feeling incredibly grateful for another beautiful day on set. Every project is a new adventure, and I\'m thankful for the amazing people I get to work with. ❤️🎬', '2026-08-04 06:49:26', ''),
(44, 19, 'A morning workout, a cup of coffee, and a positive mindset. Ready to take on the day! 💪☕', '2026-08-04 06:52:20', '2d4cd5764ea5fa0e.jpeg'),
(46, 18, '4:30 AM. The gym doesn\'t care how you feel—it only rewards the work you put in. Stay disciplined, stay hungry, and earn every rep. 💪', '2026-08-04 07:08:41', '0018d5f1553582a0.jpg'),
(48, 18, 'Excuses don\'t build muscle. Consistency does. Show up, put in the work, and let your results speak for themselves.', '2026-08-04 07:10:53', 'd8183d37129089dd.webp'),
(49, 20, 'Respect is earned through actions, not words. Be kind, work hard, and never stop improving. 👊', '2026-08-04 07:16:54', '5d7f3c555e9a7163.jpg'),
(50, 20, 'HUSTLE. LOYALTY. RESPECT. 💪\r\n\r\nThese aren\'t just words—they\'re values to live by. Show up, work hard, stay true to yourself, and treat others with respect.\r\n\r\nNever give up.', '2026-08-04 07:17:38', '90135a63c442139e.webp'),
(51, 11, 'Had an amazing day on set! Can\'t wait for everyone to see what we\'ve been working on. 🎬❤️', '2026-08-04 07:26:43', '257f099a28600dd5.jpg'),
(54, 9, '“The first rule of Fight Club is: You do not talk about Fight Club”.', '2026-08-04 11:18:42', 'f044ff630aef0b65.webp'),
(58, 21, 'study', '2026-08-04 17:49:17', 'cf95a3afa9320c19.png'),
(59, 14, 'yo', '2026-08-06 06:00:08', 'f9f6c530c78b8355.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `dob` date NOT NULL,
  `gender` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `profile_pic` varchar(255) NOT NULL DEFAULT 'default.png',
  `bio` text DEFAULT NULL,
  `city` varchar(50) DEFAULT NULL,
  `education` varchar(150) DEFAULT NULL,
  `workplace` varchar(150) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `cover_photo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `first_name`, `last_name`, `dob`, `gender`, `email`, `password`, `profile_pic`, `bio`, `city`, `education`, `workplace`, `created_at`, `cover_photo`) VALUES
(1, 'Mark', 'Zukerberg', '1984-05-14', 'Male', 'markzukerberg@gmail.com', '989898', '1785490936_images (3).jpg', NULL, NULL, NULL, NULL, '2026-06-13 04:42:40', 'cover_1785491510_6947.png'),
(9, 'Brad', 'Pitt', '1963-12-18', 'Male', 'brad.pitt@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '1785820187_Brad-Pitt-2.jpg', 'Actor and film producer.', 'Los Angeles', 'Kickapoo High School', 'Hollywood', '2026-08-04 04:53:59', 'cover_1785820211_8112.jpg'),
(10, 'Henry', 'Cavill', '1983-05-05', 'Male', 'henry.cavill@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '1785820719_images (7).jpg', 'Actor best known for playing Superman and Geralt of Rivia.', 'London', 'Stowe School', 'Hollywood', '2026-08-04 04:59:04', 'cover_1785820728_3780.jpg'),
(11, 'Tom', 'Holland', '1996-06-01', 'Male', 'tom.holland@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '1785822273_GettyImages-1495259778-e1696875689554.webp', 'Actor best known for playing Spider-Man in the Marvel Cinematic Universe.', 'London', 'BRIT School for Performing Arts', 'Marvel Studios', '2026-08-04 05:01:39', 'cover_1785822331_3450.jpg'),
(12, 'Conor', 'McGregor', '1988-07-14', 'Male', 'conor.mcgregor@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '1785824348_gettyimages-501168100.webp', 'Irish mixed martial artist, businessman, and former UFC champion.', 'Dublin', 'Gaelscoil and Coláiste de hÍde', 'UFC', '2026-08-04 05:03:49', 'cover_1785824371_6509.jpg'),
(13, 'Angelina', 'Jolie', '1975-06-04', 'Female', 'angelina.jolie@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '1785820379_images (5).jpg', 'Academy Award-winning actress, filmmaker, and humanitarian.', 'Los Angeles', 'Beverly Hills High School', 'Hollywood', '2026-08-04 05:04:44', 'cover_1785820388_9846.jpg'),
(14, 'Narendra', 'Modi', '1950-09-17', 'Male', 'narendra.modi@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '1785821342_India_PM_Narendra_Modi-2.jpg', 'Indian politician serving as the Prime Minister of India.', 'New Delhi', 'University of Delhi', 'Government of India', '2026-08-04 05:05:54', 'cover_1785821434_7532.jpg'),
(15, 'Giorgia', 'Meloni', '1977-01-15', 'Female', 'giorgia.meloni@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '1785821941_images (10).jpg', 'Italian politician serving as the Prime Minister of Italy.', 'Rome', 'Amerigo Vespucci Institute', 'Government of Italy', '2026-08-04 05:06:42', 'cover_1785822007_3403.jpg'),
(16, 'Donald', 'Trump', '1946-06-14', 'Male', 'donald.trump@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '1785823093_images (17).jpg', 'American businessman and politician.', 'Palm Beach', 'University of Pennsylvania (Wharton School)', 'Trump Organization', '2026-08-04 05:08:19', 'cover_1785823126_5281.jpg'),
(17, 'Tom', 'Cruise', '1962-07-03', 'Male', 'tom.cruise@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '1785822608_Tom-Cruise-Mission-Impossible-The-Reckoning-Cannes-Film-festival-051425-tout-2691c2c4aa5145f294e759ede4d233a5.jpg', 'Actor and producer known for performing many of his own stunts.', 'Los Angeles', 'Glen Ridge High School', 'Hollywood', '2026-08-04 05:49:31', 'cover_1785822622_2106.jpg'),
(18, 'Dwayne', 'Johnson', '1972-05-02', 'Male', 'dwayne.johnson@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '1785827191_Dwayne__The_Rock__Johnson_Visits_the_Pentagon_(41)_(cropped).jpg', 'Actor, producer, entrepreneur, and former professional wrestler.', 'Los Angeles', 'University of Miami', 'Seven Bucks Productions', '2026-08-04 06:43:56', 'cover_1785827198_5088.jpg'),
(19, 'Gal', 'Gadot', '1985-04-30', 'Female', 'gal.gadot@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '1785826017_gal_gadot_2_sdcc_2014_cropped.jpg', 'Actress, producer, and former model best known for portraying Wonder Woman.', 'Los Angeles', 'IDC Herzliya', 'Hollywood', '2026-08-04 06:44:19', 'cover_1785826131_7083.jpg'),
(20, 'John', 'Cena', '1977-04-23', 'Male', 'john.cena@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '1785827786_images (25).jpg', 'Actor, WWE superstar, television host, and philanthropist.', 'Tampa', 'Springfield College', 'WWE', '2026-08-04 06:45:42', 'cover_1785827924_2520.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `comment_likes`
--
ALTER TABLE `comment_likes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_like` (`user_id`,`comment_id`);

--
-- Indexes for table `friends`
--
ALTER TABLE `friends`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `likes`
--
ALTER TABLE `likes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `comment_likes`
--
ALTER TABLE `comment_likes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `friends`
--
ALTER TABLE `friends`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=69;

--
-- AUTO_INCREMENT for table `likes`
--
ALTER TABLE `likes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=77;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(150) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=129;

--
-- AUTO_INCREMENT for table `posts`
--
ALTER TABLE `posts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
