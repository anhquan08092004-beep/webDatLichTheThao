-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 30, 2026 at 05:52 AM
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
-- Database: `sportbook`
--

-- --------------------------------------------------------

--
-- Table structure for table `chat`
--

CREATE TABLE `chat` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `nguoi_gui` enum('user','admin') NOT NULL,
  `noi_dung` text NOT NULL,
  `da_doc` tinyint(4) DEFAULT 0,
  `ngay_tao` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `chat`
--

INSERT INTO `chat` (`id`, `user_id`, `nguoi_gui`, `noi_dung`, `da_doc`, `ngay_tao`) VALUES
(1, 4, 'user', 'Alo Anh Admin', 1, '2026-03-30 03:45:45'),
(2, 4, 'user', 'hùy cho em sân 5h đươc không', 1, '2026-03-30 03:45:58'),
(3, 4, 'user', 'alo alo', 1, '2026-03-30 03:46:57');

-- --------------------------------------------------------

--
-- Table structure for table `danh_gia`
--

CREATE TABLE `danh_gia` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `san_id` int(11) NOT NULL,
  `dat_san_id` int(11) NOT NULL,
  `so_sao` tinyint(4) NOT NULL DEFAULT 5,
  `nhan_xet` text DEFAULT NULL,
  `ngay_tao` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `danh_gia`
--

INSERT INTO `danh_gia` (`id`, `user_id`, `san_id`, `dat_san_id`, `so_sao`, `nhan_xet`, `ngay_tao`) VALUES
(1, 4, 9, 27, 2, 'sân có nhiều chỗ cần cải thiện nhé', '2026-03-25 13:38:03'),
(2, 4, 6, 26, 5, 'sân tốt đúng chất với Premium', '2026-03-25 13:38:17');

-- --------------------------------------------------------

--
-- Table structure for table `dat_san`
--

CREATE TABLE `dat_san` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `san_id` int(11) NOT NULL,
  `ngay_dat` date NOT NULL,
  `gio_bat_dau` time NOT NULL,
  `so_gio` decimal(3,1) NOT NULL,
  `tong_tien` decimal(12,0) NOT NULL,
  `trang_thai` enum('cho_xac_nhan','da_xac_nhan','da_huy','hoan_thanh') DEFAULT 'cho_xac_nhan',
  `ghi_chu` text DEFAULT NULL,
  `ngay_tao` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `dat_san`
--

INSERT INTO `dat_san` (`id`, `user_id`, `san_id`, `ngay_dat`, `gio_bat_dau`, `so_gio`, `tong_tien`, `trang_thai`, `ghi_chu`, `ngay_tao`) VALUES
(1, 2, 1, '2026-03-20', '08:00:00', 1.5, 300000, 'hoan_thanh', NULL, '2026-03-23 17:17:27'),
(2, 2, 4, '2026-03-21', '19:00:00', 2.0, 360000, 'hoan_thanh', NULL, '2026-03-23 17:17:27'),
(3, 3, 2, '2026-03-22', '17:00:00', 1.0, 180000, 'hoan_thanh', NULL, '2026-03-23 17:17:27'),
(4, 2, 5, '2026-03-23', '06:00:00', 1.0, 150000, 'hoan_thanh', NULL, '2026-03-23 17:17:27'),
(5, 3, 3, '2026-03-24', '20:00:00', 2.0, 240000, 'hoan_thanh', NULL, '2026-03-23 17:17:27'),
(6, 1, 25, '2026-03-24', '16:00:00', 2.0, 180000, 'da_huy', NULL, '2026-03-23 17:22:14'),
(7, 1, 6, '2026-03-24', '15:00:00', 2.0, 320000, 'hoan_thanh', NULL, '2026-03-23 17:22:48'),
(8, 1, 6, '2026-03-24', '07:00:00', 2.0, 320000, 'hoan_thanh', NULL, '2026-03-23 17:22:50'),
(9, 1, 6, '2026-03-24', '16:00:00', 3.0, 480000, 'hoan_thanh', NULL, '2026-03-23 17:22:52'),
(10, 1, 6, '2026-03-24', '18:00:00', 2.0, 320000, 'hoan_thanh', NULL, '2026-03-23 17:22:54'),
(11, 1, 3, '2026-03-24', '10:00:00', 2.0, 240000, 'hoan_thanh', NULL, '2026-03-23 17:36:56'),
(12, 1, 3, '2026-03-24', '06:00:00', 2.0, 240000, 'hoan_thanh', NULL, '2026-03-23 17:36:58'),
(13, 1, 3, '2026-03-24', '21:00:00', 2.0, 240000, 'hoan_thanh', NULL, '2026-03-23 17:36:59'),
(14, 1, 3, '2026-03-24', '19:00:00', 2.0, 240000, 'hoan_thanh', NULL, '2026-03-23 17:37:00'),
(15, 1, 3, '2026-03-24', '18:00:00', 2.0, 240000, 'hoan_thanh', NULL, '2026-03-23 17:37:02'),
(16, 1, 3, '2026-03-24', '17:00:00', 2.0, 240000, 'hoan_thanh', NULL, '2026-03-23 17:37:03'),
(17, 1, 3, '2026-03-24', '15:00:00', 2.0, 240000, 'hoan_thanh', NULL, '2026-03-23 17:37:04'),
(18, 1, 3, '2026-03-24', '09:00:00', 2.0, 240000, 'hoan_thanh', NULL, '2026-03-23 17:37:05'),
(19, 1, 3, '2026-03-24', '16:00:00', 2.0, 240000, 'hoan_thanh', NULL, '2026-03-23 17:37:05'),
(20, 1, 3, '2026-03-24', '14:00:00', 2.0, 240000, 'hoan_thanh', NULL, '2026-03-23 17:37:06'),
(21, 1, 3, '2026-03-24', '14:00:00', 2.0, 240000, 'hoan_thanh', NULL, '2026-03-23 17:37:08'),
(22, 1, 3, '2026-03-24', '13:00:00', 2.0, 240000, 'hoan_thanh', NULL, '2026-03-23 17:37:09'),
(23, 1, 3, '2026-03-24', '08:00:00', 2.0, 240000, 'hoan_thanh', NULL, '2026-03-23 17:37:10'),
(24, 1, 3, '2026-03-24', '07:00:00', 2.0, 240000, 'hoan_thanh', NULL, '2026-03-23 17:37:11'),
(25, 1, 3, '2026-03-24', '11:00:00', 2.0, 240000, 'hoan_thanh', NULL, '2026-03-23 17:37:12'),
(26, 4, 6, '2026-03-24', '20:00:00', 2.0, 320000, 'hoan_thanh', NULL, '2026-03-23 17:39:08'),
(27, 4, 9, '2026-03-24', '20:00:00', 2.0, 280000, 'hoan_thanh', NULL, '2026-03-23 17:39:18'),
(28, 1, 12, '2026-03-26', '10:00:00', 2.0, 220000, 'hoan_thanh', NULL, '2026-03-25 13:31:52'),
(29, 1, 12, '2026-03-26', '09:00:00', 2.0, 220000, 'hoan_thanh', NULL, '2026-03-25 13:31:53'),
(30, 1, 12, '2026-03-26', '08:00:00', 2.0, 220000, 'hoan_thanh', NULL, '2026-03-25 13:31:54'),
(31, 1, 12, '2026-03-26', '07:00:00', 2.0, 220000, 'hoan_thanh', NULL, '2026-03-25 13:31:56'),
(32, 1, 12, '2026-03-26', '06:00:00', 2.0, 220000, 'hoan_thanh', NULL, '2026-03-25 13:31:57'),
(33, 1, 12, '2026-03-26', '11:00:00', 2.0, 220000, 'hoan_thanh', NULL, '2026-03-25 13:31:58'),
(34, 1, 12, '2026-03-26', '13:00:00', 2.0, 220000, 'hoan_thanh', NULL, '2026-03-25 13:31:59'),
(35, 1, 12, '2026-03-26', '14:00:00', 2.0, 220000, 'hoan_thanh', NULL, '2026-03-25 13:32:01'),
(36, 1, 12, '2026-03-26', '14:00:00', 2.0, 220000, 'hoan_thanh', NULL, '2026-03-25 13:32:02'),
(37, 1, 12, '2026-03-26', '15:00:00', 2.0, 220000, 'hoan_thanh', NULL, '2026-03-25 13:32:03'),
(38, 1, 12, '2026-03-26', '15:00:00', 2.0, 220000, 'hoan_thanh', NULL, '2026-03-25 13:32:04'),
(39, 1, 12, '2026-03-26', '16:00:00', 2.0, 220000, 'hoan_thanh', NULL, '2026-03-25 13:32:05'),
(40, 1, 12, '2026-03-26', '16:00:00', 2.0, 220000, 'hoan_thanh', NULL, '2026-03-25 13:32:08'),
(41, 1, 12, '2026-03-26', '21:00:00', 2.0, 220000, 'hoan_thanh', NULL, '2026-03-25 13:32:10'),
(42, 1, 12, '2026-03-26', '20:00:00', 2.0, 220000, 'hoan_thanh', NULL, '2026-03-25 13:32:13'),
(43, 1, 12, '2026-03-26', '19:00:00', 2.0, 220000, 'hoan_thanh', NULL, '2026-03-25 13:32:14'),
(44, 1, 12, '2026-03-26', '18:00:00', 2.0, 220000, 'hoan_thanh', NULL, '2026-03-25 13:32:15'),
(45, 1, 12, '2026-03-26', '17:00:00', 2.0, 220000, 'hoan_thanh', NULL, '2026-03-25 13:32:17'),
(46, 1, 12, '2026-03-26', '17:00:00', 2.0, 220000, 'hoan_thanh', NULL, '2026-03-25 13:32:21'),
(47, 1, 6, '2026-03-26', '09:00:00', 3.0, 480000, 'hoan_thanh', NULL, '2026-03-25 13:34:20'),
(48, 5, 6, '2026-03-26', '10:00:00', 2.0, 320000, 'hoan_thanh', NULL, '2026-03-25 13:36:33'),
(49, 5, 6, '2026-03-26', '21:00:00', 2.0, 320000, 'hoan_thanh', NULL, '2026-03-25 13:36:35'),
(50, 1, 25, '2026-03-29', '21:00:00', 2.0, 180000, 'hoan_thanh', NULL, '2026-03-28 15:45:45'),
(51, 1, 25, '2026-03-29', '16:00:00', 3.0, 270000, 'hoan_thanh', NULL, '2026-03-28 15:46:01'),
(52, 1, 25, '2026-03-29', '10:00:00', 2.0, 180000, 'hoan_thanh', NULL, '2026-03-28 15:46:02'),
(53, 1, 25, '2026-03-29', '10:00:00', 2.0, 180000, 'hoan_thanh', NULL, '2026-03-28 15:46:03'),
(54, 1, 25, '2026-03-29', '09:00:00', 2.0, 180000, 'hoan_thanh', NULL, '2026-03-28 15:46:04'),
(55, 1, 25, '2026-03-29', '09:00:00', 2.0, 180000, 'hoan_thanh', NULL, '2026-03-28 15:46:08'),
(56, 1, 25, '2026-03-29', '15:00:00', 2.0, 180000, 'hoan_thanh', NULL, '2026-03-28 15:46:09'),
(57, 1, 25, '2026-03-29', '20:00:00', 2.0, 180000, 'hoan_thanh', NULL, '2026-03-28 15:46:10'),
(58, 1, 25, '2026-03-29', '19:00:00', 2.0, 180000, 'hoan_thanh', NULL, '2026-03-28 15:46:11'),
(59, 1, 25, '2026-03-29', '14:00:00', 2.0, 180000, 'hoan_thanh', NULL, '2026-03-28 15:46:12'),
(60, 1, 25, '2026-03-29', '08:00:00', 2.0, 180000, 'hoan_thanh', NULL, '2026-03-28 15:46:14'),
(61, 4, 3, '2026-03-30', '10:00:00', 2.0, 240000, 'da_xac_nhan', NULL, '2026-03-29 14:57:21'),
(62, 4, 3, '2026-03-30', '09:00:00', 2.0, 240000, 'da_xac_nhan', NULL, '2026-03-29 14:57:32'),
(63, 4, 3, '2026-03-30', '08:00:00', 2.0, 240000, 'da_xac_nhan', NULL, '2026-03-29 14:57:32'),
(64, 4, 3, '2026-03-30', '07:00:00', 2.0, 240000, 'da_xac_nhan', NULL, '2026-03-29 14:57:33'),
(65, 4, 3, '2026-03-30', '06:00:00', 2.0, 240000, 'da_xac_nhan', NULL, '2026-03-29 14:57:35'),
(66, 4, 3, '2026-03-30', '16:00:00', 2.0, 240000, 'da_xac_nhan', NULL, '2026-03-29 14:57:36'),
(67, 4, 3, '2026-03-30', '15:00:00', 2.0, 240000, 'da_xac_nhan', NULL, '2026-03-29 14:57:37'),
(68, 4, 3, '2026-03-30', '14:00:00', 2.0, 240000, 'da_xac_nhan', NULL, '2026-03-29 14:57:38'),
(69, 4, 3, '2026-03-30', '13:00:00', 2.0, 240000, 'da_xac_nhan', NULL, '2026-03-29 14:57:39'),
(70, 4, 3, '2026-03-30', '11:00:00', 2.0, 240000, 'da_xac_nhan', NULL, '2026-03-29 14:57:40'),
(71, 4, 3, '2026-03-30', '17:00:00', 2.0, 240000, 'da_xac_nhan', NULL, '2026-03-29 14:57:41'),
(72, 4, 29, '2026-03-30', '21:00:00', 2.0, 500000, 'da_xac_nhan', NULL, '2026-03-29 14:58:51'),
(73, 4, 3, '2026-03-30', '21:00:00', 2.0, 240000, 'da_xac_nhan', NULL, '2026-03-29 15:13:32'),
(74, 4, 3, '2026-03-30', '20:00:00', 2.0, 240000, 'da_xac_nhan', NULL, '2026-03-29 15:13:33'),
(75, 2, 20, '2026-03-30', '09:00:00', 2.0, 280000, 'da_xac_nhan', NULL, '2026-03-29 15:14:50'),
(76, 2, 20, '2026-03-30', '16:00:00', 2.0, 280000, 'da_xac_nhan', NULL, '2026-03-29 15:14:52'),
(77, 4, 7, '2026-03-30', '19:00:00', 3.0, 510000, 'da_xac_nhan', NULL, '2026-03-29 15:19:33'),
(78, 4, 7, '2026-03-30', '20:00:00', 2.0, 340000, 'da_xac_nhan', NULL, '2026-03-29 15:19:34'),
(79, 4, 7, '2026-03-30', '21:00:00', 2.0, 340000, 'da_xac_nhan', NULL, '2026-03-29 15:19:35'),
(80, 4, 7, '2026-03-30', '16:00:00', 2.0, 340000, 'da_xac_nhan', NULL, '2026-03-29 15:19:36'),
(81, 4, 7, '2026-03-30', '10:00:00', 2.0, 340000, 'da_xac_nhan', NULL, '2026-03-29 15:19:36'),
(82, 4, 7, '2026-03-30', '15:00:00', 2.0, 340000, 'da_xac_nhan', NULL, '2026-03-29 15:19:37'),
(83, 4, 7, '2026-03-30', '15:00:00', 2.0, 340000, 'da_xac_nhan', NULL, '2026-03-29 15:19:39'),
(84, 4, 7, '2026-03-30', '09:00:00', 2.0, 340000, 'da_xac_nhan', NULL, '2026-03-29 15:19:39'),
(85, 1, 3, '2026-03-31', '20:00:00', 3.0, 360000, 'da_xac_nhan', NULL, '2026-03-30 03:44:23'),
(86, 1, 3, '2026-03-31', '21:00:00', 2.0, 240000, 'da_xac_nhan', NULL, '2026-03-30 03:44:24'),
(87, 4, 3, '2026-03-31', '10:00:00', 2.0, 240000, 'da_xac_nhan', NULL, '2026-03-30 03:45:20');

-- --------------------------------------------------------

--
-- Table structure for table `loai_san`
--

CREATE TABLE `loai_san` (
  `id` int(11) NOT NULL,
  `ten_loai` varchar(50) NOT NULL,
  `mo_ta` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `loai_san`
--

INSERT INTO `loai_san` (`id`, `ten_loai`, `mo_ta`) VALUES
(1, 'Bóng Đá', 'Sân bóng đá 5-7 người, cỏ nhân tạo cao cấp'),
(2, 'Cầu Lông', 'Sân cầu lông tiêu chuẩn thi đấu, có điều hòa'),
(3, 'Pickleball', 'Sân pickleball hiện đại, phù hợp mọi lứa tuổi'),
(4, 'Bơi Lội', 'Hồ bơi tiêu chuẩn, làn bơi riêng biệt, có huấn luyện viên'),
(5, 'Võ Thuật', 'Phòng tập võ thuật, Karate, Taekwondo, Boxing, MMA');

-- --------------------------------------------------------

--
-- Table structure for table `san`
--

CREATE TABLE `san` (
  `id` int(11) NOT NULL,
  `ten_san` varchar(150) NOT NULL,
  `dia_chi` text NOT NULL,
  `gia_gio` decimal(10,0) NOT NULL,
  `danh_gia` decimal(2,1) DEFAULT 5.0,
  `anh` varchar(255) DEFAULT NULL,
  `loai_san_id` int(11) DEFAULT NULL,
  `so_luong_danh_gia` int(11) DEFAULT 0,
  `ngay_tao` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `san`
--

INSERT INTO `san` (`id`, `ten_san`, `dia_chi`, `gia_gio`, `danh_gia`, `anh`, `loai_san_id`, `so_luong_danh_gia`, `ngay_tao`) VALUES
(1, 'Sân Bóng Đá Phú Nhuận', 'Quận Phú Xuân, TP.Huế', 200000, 4.8, 'https://images.unsplash.com/photo-1556056504-5c7696c4c28d?w=600', 1, 128, '2026-03-23 17:17:27'),
(2, 'Sân Bóng Đá Tân Bình', 'Quận Phú Xuân, TP.Tuyên Quang', 180000, 4.6, 'https://images.unsplash.com/photo-1575361204480-aadea25e6e68?w=600', 1, 95, '2026-03-23 17:17:27'),
(3, 'Sân Cầu Lông Olympic', 'Phường Phú Thuận, TP.Huế', 120000, 4.9, 'https://images.unsplash.com/photo-1626224583764-f87db24ac4ea?w=600', 2, 210, '2026-03-23 17:17:27'),
(4, 'Sân Bóng Đá Tây Lộc', 'Phường Tây Lộc, TP.Huế', 100000, 4.7, 'https://images.unsplash.com/photo-1553778263-73a83bab9b0c?w=600', 1, 143, '2026-03-23 17:17:27'),
(5, 'Sân Pickleball Central', 'Quận Bình Thạnh, TP.HCM', 150000, 4.8, 'https://images.unsplash.com/photo-1554068865-24cecd4e34b8?w=600', 3, 89, '2026-03-23 17:17:27'),
(6, 'Sân Pickleball Premium', 'Quận 2, TP.HCM', 160000, 5.0, 'https://images.unsplash.com/photo-1622163642998-1ea32b0bbc67?w=600', 3, 1, '2026-03-23 17:17:27'),
(7, 'Sân Bóng Đá Vĩ Dạ', 'Phường Vĩ Dạ, TP.Huế', 170000, 4.7, 'https://images.unsplash.com/photo-1529900748604-07564a03e7a6?w=600', 1, 89, '2026-03-23 17:17:27'),
(8, 'Sân Bóng Đá An Cựu', 'Phường An Cựu, TP.Huế', 160000, 4.5, 'https://images.unsplash.com/photo-1431324155629-1a6deb1dec8d?w=600', 1, 74, '2026-03-23 17:17:27'),
(9, 'Sân Bóng Đá Thuận An', 'Thị xã Thuận An, Huế', 140000, 2.0, 'https://images.unsplash.com/photo-1459865264687-595d652de67e?w=600', 1, 1, '2026-03-23 17:17:27'),
(10, 'Sân Bóng Đá Kim Long', 'Phường Kim Long, TP.Huế', 150000, 4.6, 'https://plus.unsplash.com/premium_photo-1684446464374-b35f1f004ace?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTN8fHNvY2NlciUyMGZpZWxkJTIwbmlnaHR8ZW58MHx8MHx8fDA%3D', 1, 63, '2026-03-23 17:17:27'),
(11, 'Sân Bóng Đá Phú Bài', 'Thị trấn Phú Bài, Huế', 130000, 4.3, 'https://images.unsplash.com/photo-1575361204480-aadea25e6e68?w=600', 1, 41, '2026-03-23 17:17:27'),
(12, 'Sân Cầu Lông Phú Hội', 'Phường Phú Hội, TP.Huế', 110000, 4.8, 'https://images.unsplash.com/photo-1626224583764-f87db24ac4ea?w=600', 2, 132, '2026-03-23 17:17:27'),
(13, 'Sân Cầu Lông An Hòa', 'Phường An Hòa, TP.Huế', 90000, 4.5, 'https://images.unsplash.com/photo-1553778263-73a83bab9b0c?w=600', 2, 87, '2026-03-23 17:17:27'),
(14, 'Sân Cầu Lông Đông Ba', 'Phường Đông Ba, TP.Huế', 100000, 4.6, 'https://images.unsplash.com/photo-1544717305-996b815c338c?w=600', 2, 95, '2026-03-23 17:17:27'),
(15, 'Sân Cầu Lông Hương Sơ', 'Phường Hương Sơ, TP.Huế', 85000, 4.4, 'https://images.unsplash.com/photo-1626224583764-f87db24ac4ea?w=600', 2, 58, '2026-03-23 17:17:27'),
(16, 'Sân Cầu Lông Xuân Phú', 'Phường Xuân Phú, TP.Huế', 95000, 4.7, 'https://images.unsplash.com/photo-1553778263-73a83bab9b0c?w=600', 2, 114, '2026-03-23 17:17:27'),
(17, 'Sân Pickleball Phú Nhuận', 'Phường Phú Nhuận, TP.Huế', 130000, 4.7, 'https://images.unsplash.com/photo-1554068865-24cecd4e34b8?w=600', 3, 76, '2026-03-23 17:17:27'),
(18, 'Sân Pickleball Vĩ Dạ', 'Phường Vĩ Dạ, TP.Huế', 120000, 4.6, 'https://images.unsplash.com/photo-1622163642998-1ea32b0bbc67?w=600', 3, 54, '2026-03-23 17:17:27'),
(19, 'Sân Pickleball An Đông', 'Phường An Đông, TP.Huế', 110000, 4.5, 'https://images.unsplash.com/photo-1554068865-24cecd4e34b8?w=600', 3, 43, '2026-03-23 17:17:27'),
(20, 'Sân Pickleball Thuỷ Xuân', 'Phường Thủy Xuân, TP.Huế', 140000, 4.8, 'https://images.unsplash.com/photo-1622163642998-1ea32b0bbc67?w=600', 3, 98, '2026-03-23 17:17:27'),
(21, 'Hồ Bơi Trung Tâm Huế', 'Phường Phú Hội, TP.Huế', 80000, 4.8, 'https://images.unsplash.com/photo-1575429198097-0414ec08e8cd?w=600', 4, 156, '2026-03-23 17:17:27'),
(22, 'Hồ Bơi Vĩ Dạ', 'Phường Vĩ Dạ, TP.Huế', 70000, 4.6, 'https://images.unsplash.com/photo-1530549387789-4c1017266635?w=600', 4, 98, '2026-03-23 17:17:27'),
(23, 'Hồ Bơi Thiên Phú', 'Phường An Cựu, TP.Huế', 75000, 4.7, 'https://images.unsplash.com/photo-1571902943202-507ec2618e8f?w=600', 4, 112, '2026-03-23 17:17:27'),
(24, 'Hồ Bơi Kim Long', 'Phường Kim Long, TP.Huế', 65000, 4.5, 'https://images.unsplash.com/photo-1560089000-7433a4ebbd64?w=600', 4, 74, '2026-03-23 17:17:27'),
(25, 'Phòng Võ Karate Huế', 'Phường Phú Hội, TP.Huế', 90000, 4.9, 'https://images.unsplash.com/photo-1555597673-b21d5c935865?w=600', 5, 87, '2026-03-23 17:17:27'),
(26, 'Phòng Boxing An Cựu', 'Phường An Cựu, TP.Huế', 100000, 4.7, 'https://images.unsplash.com/photo-1517438476312-10d79c077509?w=600', 5, 63, '2026-03-23 17:17:27'),
(27, 'Phòng Taekwondo Vĩ Dạ', 'Phường Vĩ Dạ, TP.Huế', 85000, 4.8, 'https://images.unsplash.com/photo-1562771242-a02d9090c90c?w=600', 5, 91, '2026-03-23 17:17:27'),
(28, 'Phòng MMA Xuân Phú', 'Phường Xuân Phú, TP.Huế', 95000, 4.6, 'https://images.unsplash.com/photo-1549719386-74dfcbf7dbed?w=600', 5, 45, '2026-03-23 17:17:27'),
(29, 'Sân Hương Sơ', 'Phường:Phú Xuân,Tỉnh Thừa Thiên Huế,TP.Huế', 250000, 5.0, 'https://images.unsplash.com/photo-1759210720456-c9814f721479?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8N3x8c29jY2VyJTIwZmllbGQlMjBuaWdodHxlbnwwfHwwfHx8MA%3D%3D', 1, 0, '2026-03-23 17:30:05');

-- --------------------------------------------------------

--
-- Table structure for table `thong_bao`
--

CREATE TABLE `thong_bao` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `tieu_de` varchar(255) NOT NULL,
  `noi_dung` text NOT NULL,
  `dat_san_id` int(11) DEFAULT NULL,
  `da_doc` tinyint(4) DEFAULT 0,
  `ngay_tao` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `thong_bao`
--

INSERT INTO `thong_bao` (`id`, `user_id`, `tieu_de`, `noi_dung`, `dat_san_id`, `da_doc`, `ngay_tao`) VALUES
(1, 4, '✅ Đặt sân đã được xác nhận!', 'Lịch đặt sân Sân Cầu Lông Olympic vào ngày T2, 30/03/2026 lúc 20:00 đã được xác nhận. Chúc bạn chơi vui!', 74, 0, '2026-03-29 15:13:45'),
(2, 4, '✅ Đặt sân đã được xác nhận!', 'Lịch đặt sân Sân Cầu Lông Olympic vào ngày T2, 30/03/2026 lúc 13:00 đã được xác nhận. Chúc bạn chơi vui!', 69, 0, '2026-03-29 15:13:46'),
(3, 4, '✅ Đặt sân đã được xác nhận!', 'Lịch đặt sân Sân Cầu Lông Olympic vào ngày T2, 30/03/2026 lúc 07:00 đã được xác nhận. Chúc bạn chơi vui!', 64, 0, '2026-03-29 15:13:46'),
(4, 4, '✅ Đặt sân đã được xác nhận!', 'Lịch đặt sân Sân Cầu Lông Olympic vào ngày T2, 30/03/2026 lúc 09:00 đã được xác nhận. Chúc bạn chơi vui!', 62, 0, '2026-03-29 15:13:46'),
(5, 4, '✅ Đặt sân đã được xác nhận!', 'Lịch đặt sân Sân Cầu Lông Olympic vào ngày T2, 30/03/2026 lúc 21:00 đã được xác nhận. Chúc bạn chơi vui!', 73, 0, '2026-03-29 15:13:49'),
(6, 4, '✅ Đặt sân đã được xác nhận!', 'Lịch đặt sân Sân Cầu Lông Olympic vào ngày T2, 30/03/2026 lúc 14:00 đã được xác nhận. Chúc bạn chơi vui!', 68, 1, '2026-03-29 15:13:50'),
(7, 4, '✅ Đặt sân đã được xác nhận!', 'Lịch đặt sân Sân Cầu Lông Olympic vào ngày T2, 30/03/2026 lúc 15:00 đã được xác nhận. Chúc bạn chơi vui!', 67, 0, '2026-03-29 15:13:51'),
(8, 4, '✅ Đặt sân đã được xác nhận!', 'Lịch đặt sân Sân Cầu Lông Olympic vào ngày T2, 30/03/2026 lúc 16:00 đã được xác nhận. Chúc bạn chơi vui!', 66, 0, '2026-03-29 15:13:51'),
(9, 4, '✅ Đặt sân đã được xác nhận!', 'Lịch đặt sân Sân Cầu Lông Olympic vào ngày T2, 30/03/2026 lúc 06:00 đã được xác nhận. Chúc bạn chơi vui!', 65, 1, '2026-03-29 15:13:52'),
(10, 1, '🏟️ Có đơn đặt sân mới!', 'Thùy Liên vừa đặt sân Sân Bóng Đá Vĩ Dạ vào ngày 30/03/2026 lúc 19:00 — SĐT: 123456', 77, 0, '2026-03-29 15:19:33'),
(11, 1, '🏟️ Có đơn đặt sân mới!', 'Thùy Liên vừa đặt sân Sân Bóng Đá Vĩ Dạ vào ngày 30/03/2026 lúc 20:00 — SĐT: 123456', 78, 0, '2026-03-29 15:19:34'),
(12, 1, '🏟️ Có đơn đặt sân mới!', 'Thùy Liên vừa đặt sân Sân Bóng Đá Vĩ Dạ vào ngày 30/03/2026 lúc 21:00 — SĐT: 123456', 79, 1, '2026-03-29 15:19:35'),
(13, 1, '🏟️ Có đơn đặt sân mới!', 'Thùy Liên vừa đặt sân Sân Bóng Đá Vĩ Dạ vào ngày 30/03/2026 lúc 16:00 — SĐT: 123456', 80, 0, '2026-03-29 15:19:36'),
(14, 1, '🏟️ Có đơn đặt sân mới!', 'Thùy Liên vừa đặt sân Sân Bóng Đá Vĩ Dạ vào ngày 30/03/2026 lúc 10:00 — SĐT: 123456', 81, 0, '2026-03-29 15:19:36'),
(15, 1, '🏟️ Có đơn đặt sân mới!', 'Thùy Liên vừa đặt sân Sân Bóng Đá Vĩ Dạ vào ngày 30/03/2026 lúc 15:00 — SĐT: 123456', 82, 0, '2026-03-29 15:19:37'),
(16, 1, '🏟️ Có đơn đặt sân mới!', 'Thùy Liên vừa đặt sân Sân Bóng Đá Vĩ Dạ vào ngày 30/03/2026 lúc 15:00 — SĐT: 123456', 83, 1, '2026-03-29 15:19:39'),
(17, 1, '🏟️ Có đơn đặt sân mới!', 'Thùy Liên vừa đặt sân Sân Bóng Đá Vĩ Dạ vào ngày 30/03/2026 lúc 09:00 — SĐT: 123456', 84, 1, '2026-03-29 15:19:39'),
(18, 1, '🏟️ Có đơn đặt sân mới!', 'Nguyễn Văn Admin vừa đặt sân Sân Cầu Lông Olympic vào ngày 31/03/2026 lúc 20:00 — SĐT: 0901234567', 85, 0, '2026-03-30 03:44:23'),
(19, 1, '🏟️ Có đơn đặt sân mới!', 'Nguyễn Văn Admin vừa đặt sân Sân Cầu Lông Olympic vào ngày 31/03/2026 lúc 21:00 — SĐT: 0901234567', 86, 0, '2026-03-30 03:44:24'),
(20, 1, '🏟️ Có đơn đặt sân mới!', 'Thùy Liên vừa đặt sân Sân Cầu Lông Olympic vào ngày 31/03/2026 lúc 10:00 — SĐT: 123456', 87, 0, '2026-03-30 03:45:20'),
(21, 1, '💬 Tin nhắn mới từ Thùy Liên', 'Thùy Liên: Alo Anh Admin', NULL, 0, '2026-03-30 03:45:45'),
(22, 1, '💬 Tin nhắn mới từ Thùy Liên', 'Thùy Liên: hùy cho em sân 5h đươc không', NULL, 0, '2026-03-30 03:45:58'),
(23, 1, '💬 Tin nhắn mới từ Thùy Liên', 'Thùy Liên: alo alo', NULL, 0, '2026-03-30 03:46:57'),
(24, 1, '✅ Đặt sân đã được xác nhận!', 'Lịch đặt sân Sân Cầu Lông Olympic vào ngày T3, 31/03/2026 lúc 21:00 đã được xác nhận. Chúc bạn chơi vui!', 86, 0, '2026-03-30 03:47:18'),
(25, 1, '✅ Đặt sân đã được xác nhận!', 'Lịch đặt sân Sân Cầu Lông Olympic vào ngày T3, 31/03/2026 lúc 20:00 đã được xác nhận. Chúc bạn chơi vui!', 85, 0, '2026-03-30 03:47:19'),
(26, 4, '✅ Đặt sân đã được xác nhận!', 'Lịch đặt sân Sân Bóng Đá Vĩ Dạ vào ngày T2, 30/03/2026 lúc 15:00 đã được xác nhận. Chúc bạn chơi vui!', 83, 0, '2026-03-30 03:47:20'),
(27, 4, '✅ Đặt sân đã được xác nhận!', 'Lịch đặt sân Sân Bóng Đá Vĩ Dạ vào ngày T2, 30/03/2026 lúc 09:00 đã được xác nhận. Chúc bạn chơi vui!', 84, 0, '2026-03-30 03:47:20'),
(28, 4, '✅ Đặt sân đã được xác nhận!', 'Lịch đặt sân Sân Bóng Đá Vĩ Dạ vào ngày T2, 30/03/2026 lúc 15:00 đã được xác nhận. Chúc bạn chơi vui!', 82, 0, '2026-03-30 03:47:20'),
(29, 4, '✅ Đặt sân đã được xác nhận!', 'Lịch đặt sân Sân Bóng Đá Vĩ Dạ vào ngày T2, 30/03/2026 lúc 16:00 đã được xác nhận. Chúc bạn chơi vui!', 80, 0, '2026-03-30 03:47:20'),
(30, 4, '✅ Đặt sân đã được xác nhận!', 'Lịch đặt sân Sân Bóng Đá Vĩ Dạ vào ngày T2, 30/03/2026 lúc 10:00 đã được xác nhận. Chúc bạn chơi vui!', 81, 0, '2026-03-30 03:47:21'),
(31, 4, '✅ Đặt sân đã được xác nhận!', 'Lịch đặt sân Sân Bóng Đá Vĩ Dạ vào ngày T2, 30/03/2026 lúc 21:00 đã được xác nhận. Chúc bạn chơi vui!', 79, 0, '2026-03-30 03:47:21'),
(32, 4, '✅ Đặt sân đã được xác nhận!', 'Lịch đặt sân Sân Bóng Đá Vĩ Dạ vào ngày T2, 30/03/2026 lúc 20:00 đã được xác nhận. Chúc bạn chơi vui!', 78, 0, '2026-03-30 03:47:21'),
(33, 4, '✅ Đặt sân đã được xác nhận!', 'Lịch đặt sân Sân Bóng Đá Vĩ Dạ vào ngày T2, 30/03/2026 lúc 19:00 đã được xác nhận. Chúc bạn chơi vui!', 77, 0, '2026-03-30 03:47:22'),
(34, 2, '✅ Đặt sân đã được xác nhận!', 'Lịch đặt sân Sân Pickleball Thuỷ Xuân vào ngày T2, 30/03/2026 lúc 16:00 đã được xác nhận. Chúc bạn chơi vui!', 76, 0, '2026-03-30 03:47:22'),
(35, 2, '✅ Đặt sân đã được xác nhận!', 'Lịch đặt sân Sân Pickleball Thuỷ Xuân vào ngày T2, 30/03/2026 lúc 09:00 đã được xác nhận. Chúc bạn chơi vui!', 75, 0, '2026-03-30 03:47:22'),
(36, 4, '✅ Đặt sân đã được xác nhận!', 'Lịch đặt sân Sân Hương Sơ vào ngày T2, 30/03/2026 lúc 21:00 đã được xác nhận. Chúc bạn chơi vui!', 72, 0, '2026-03-30 03:47:23'),
(37, 4, '✅ Đặt sân đã được xác nhận!', 'Lịch đặt sân Sân Cầu Lông Olympic vào ngày T2, 30/03/2026 lúc 11:00 đã được xác nhận. Chúc bạn chơi vui!', 70, 0, '2026-03-30 03:47:24'),
(38, 4, '✅ Đặt sân đã được xác nhận!', 'Lịch đặt sân Sân Cầu Lông Olympic vào ngày T2, 30/03/2026 lúc 17:00 đã được xác nhận. Chúc bạn chơi vui!', 71, 0, '2026-03-30 03:47:25'),
(39, 4, '✅ Đặt sân đã được xác nhận!', 'Lịch đặt sân Sân Cầu Lông Olympic vào ngày T2, 30/03/2026 lúc 08:00 đã được xác nhận. Chúc bạn chơi vui!', 63, 0, '2026-03-30 03:47:26'),
(40, 4, '✅ Đặt sân đã được xác nhận!', 'Lịch đặt sân Sân Cầu Lông Olympic vào ngày T2, 30/03/2026 lúc 10:00 đã được xác nhận. Chúc bạn chơi vui!', 61, 0, '2026-03-30 03:47:27'),
(41, 4, '✅ Đặt sân đã được xác nhận!', 'Lịch đặt sân Sân Cầu Lông Olympic vào ngày T3, 31/03/2026 lúc 10:00 đã được xác nhận. Chúc bạn chơi vui!', 87, 0, '2026-03-30 03:47:45');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `ho_ten` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `so_dien_thoai` varchar(15) NOT NULL,
  `mat_khau` varchar(255) NOT NULL,
  `vai_tro` enum('user','admin') DEFAULT 'user',
  `ngay_tao` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `ho_ten`, `email`, `so_dien_thoai`, `mat_khau`, `vai_tro`, `ngay_tao`) VALUES
(1, 'Nguyễn Văn Admin', 'admin@sportbook.vn', '0901234567', '$2y$10$6BeprSFNAviFA1PQ.UkLdOqQavBImcPBugX0vDDvxE66YAWOeSFLK', 'admin', '2026-03-23 17:17:27'),
(2, 'Trần Thị Lan', 'lan@gmail.com', '0912345678', '$2y$10$IjwV3X4GBUVMqNT4YltT4OE8i4zhs/TvjKt5//f/zrWnwF1P3HI7C', 'user', '2026-03-23 17:17:27'),
(3, 'Lê Minh Tuấn', 'tuan@gmail.com', '0923456789', '$2y$10$TKh8H1.PfbuNIlQVm7jnleK5H8G1rSEGKkS6sRSRPVi4gPOtBkr/S', 'user', '2026-03-23 17:17:27'),
(4, 'Thùy Liên', 'ThuyLien@gmail.com', '123456', '$2y$10$ki3ads3tgyF5HWb9QlejweiLBOczNnvdAuogjw/OZCjUIseg/I3yS', 'user', '2026-03-23 17:38:47'),
(5, 'CuaNui', 'CuaNui@gmail.com', '123456', '$2y$10$8q5PRF4VQbkgTcEB0lDZwO0Qe6mrl8XsHmeiO8Y2PJSiYWCeudzJm', 'user', '2026-03-25 12:49:42');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `chat`
--
ALTER TABLE `chat`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `danh_gia`
--
ALTER TABLE `danh_gia`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_danh_gia` (`dat_san_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `san_id` (`san_id`);

--
-- Indexes for table `dat_san`
--
ALTER TABLE `dat_san`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `san_id` (`san_id`);

--
-- Indexes for table `loai_san`
--
ALTER TABLE `loai_san`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `san`
--
ALTER TABLE `san`
  ADD PRIMARY KEY (`id`),
  ADD KEY `loai_san_id` (`loai_san_id`);

--
-- Indexes for table `thong_bao`
--
ALTER TABLE `thong_bao`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `dat_san_id` (`dat_san_id`);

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
-- AUTO_INCREMENT for table `chat`
--
ALTER TABLE `chat`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `danh_gia`
--
ALTER TABLE `danh_gia`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `dat_san`
--
ALTER TABLE `dat_san`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=88;

--
-- AUTO_INCREMENT for table `loai_san`
--
ALTER TABLE `loai_san`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `san`
--
ALTER TABLE `san`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `thong_bao`
--
ALTER TABLE `thong_bao`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `chat`
--
ALTER TABLE `chat`
  ADD CONSTRAINT `chat_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `danh_gia`
--
ALTER TABLE `danh_gia`
  ADD CONSTRAINT `danh_gia_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `danh_gia_ibfk_2` FOREIGN KEY (`san_id`) REFERENCES `san` (`id`),
  ADD CONSTRAINT `danh_gia_ibfk_3` FOREIGN KEY (`dat_san_id`) REFERENCES `dat_san` (`id`);

--
-- Constraints for table `dat_san`
--
ALTER TABLE `dat_san`
  ADD CONSTRAINT `dat_san_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `dat_san_ibfk_2` FOREIGN KEY (`san_id`) REFERENCES `san` (`id`);

--
-- Constraints for table `san`
--
ALTER TABLE `san`
  ADD CONSTRAINT `san_ibfk_1` FOREIGN KEY (`loai_san_id`) REFERENCES `loai_san` (`id`);

--
-- Constraints for table `thong_bao`
--
ALTER TABLE `thong_bao`
  ADD CONSTRAINT `thong_bao_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `thong_bao_ibfk_2` FOREIGN KEY (`dat_san_id`) REFERENCES `dat_san` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
