-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 29, 2026 at 04:31 AM
-- Server version: 8.4.3
-- PHP Version: 8.5.5

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `rusdii_barbershop`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int UNSIGNED NOT NULL,
  `customer_id` int UNSIGNED DEFAULT NULL,
  `name` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(254) COLLATE utf8mb4_unicode_ci NOT NULL,
  `admin_code_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('active','inactive') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `last_login_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `customer_id`, `name`, `username`, `email`, `admin_code_hash`, `status`, `last_login_at`, `created_at`) VALUES
(1, 1, 'Rusdi Admin', 'admin', 'admin@rusdii.id', '$2y$10$dYBDwNtdjxSqPyUjGS2EieEGsS1OldZheqSZpFHzGxyqVXrtjDif6', 'active', '2026-11-29 08:00:52', '2026-11-26 08:43:47');

-- --------------------------------------------------------

--
-- Table structure for table `barber`
--

CREATE TABLE `barber` (
  `id` int UNSIGNED NOT NULL,
  `name` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Barber',
  `specialty` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Haircut',
  `experience_years` tinyint UNSIGNED NOT NULL DEFAULT '1',
  `bio` text COLLATE utf8mb4_unicode_ci,
  `photo` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'assets/img/barbers/placeholder.jpg',
  `phone_number` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `email` varchar(254) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `instagram` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `status` enum('active','inactive') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `sort_order` int NOT NULL DEFAULT '0',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `barber`
--

INSERT INTO `barber` (`id`, `name`, `role`, `specialty`, `experience_years`, `bio`, `photo`, `phone_number`, `email`, `instagram`, `status`, `sort_order`, `created_at`) VALUES
(1, 'Alexander', 'Senior Barber', 'Classic Cut & Scissor Work', 12, 'Menguasai potongan klasik dengan detail rapi. Alexander percaya bahwa potongan terbaik adalah potongan yang membuat pelanggan percaya diri.', 'assets/img/barbers/alexander.jpeg', '08111000001', 'alexander@rusdii.id', '@alexander.cuts', 'active', 1, '2026-11-26 08:43:47'),
(2, 'Yensen', 'Fade Specialist', 'Skin Fade & Modern Cut', 1, 'Spesialis fade dengan transisi halus dan hasil clean. Cocok untuk kamu yang ingin tampil modern tanpa kehilangan karakter.', 'assets/img/barbers/yensen.jpg', '08111000002', 'yensen@rusdii.id', '@yensen.fade', 'active', 2, '2026-11-26 08:43:47'),
(3, 'Claresta', 'Style Consultant', 'Textured Cut & Styling', 7, 'Claresta membantu menemukan gaya yang paling sesuai dengan bentuk wajah dan kepribadianmu, dari textured crop sampai side part.', 'assets/img/barbers/claresta.jpeg', '08111000003', 'claresta@rusdii.id', '@claresta.styles', 'active', 3, '2026-11-26 08:43:47'),
(4, 'Christian', 'Beard & Grooming', 'Beard Sculpt & Razor Finish', 6, 'Ahli dalam perawatan jenggot, razor line, dan grooming pria. Christian memastikan setiap detail terlihat tajam dan terawat.', 'assets/img/barbers/christian.jpeg', '08111000004', 'christian@rusdii.id', '@christian.grooming', 'active', 4, '2026-11-26 08:43:47');

-- --------------------------------------------------------

--
-- Table structure for table `barber_schedule`
--

CREATE TABLE `barber_schedule` (
  `id` int UNSIGNED NOT NULL,
  `barber_id` int UNSIGNED NOT NULL,
  `work_date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `status` enum('available','off') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'available',
  `notes` varchar(160) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `barber_schedule`
--

INSERT INTO `barber_schedule` (`id`, `barber_id`, `work_date`, `start_time`, `end_time`, `status`, `notes`, `created_at`) VALUES
(241, 1, '2026-11-01', '19:00:00', '22:00:00', 'off', 'Hari libur rutin', '2026-11-27 22:38:53'),
(242, 2, '2026-11-01', '19:00:00', '22:00:00', 'available', '', '2026-11-27 22:38:53'),
(243, 3, '2026-11-01', '19:00:00', '22:00:00', 'available', '', '2026-11-27 22:38:53'),
(244, 4, '2026-11-01', '19:00:00', '22:00:00', 'available', '', '2026-11-27 22:38:53'),
(245, 1, '2026-11-02', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(246, 2, '2026-11-02', '09:00:00', '21:00:00', 'off', 'Hari libur rutin', '2026-11-27 22:38:53'),
(247, 3, '2026-11-02', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(248, 4, '2026-11-02', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(249, 1, '2026-11-03', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(250, 2, '2026-11-03', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(251, 3, '2026-11-03', '09:00:00', '21:00:00', 'off', 'Hari libur rutin', '2026-11-27 22:38:53'),
(252, 4, '2026-11-03', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(253, 1, '2026-11-04', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(254, 2, '2026-11-04', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(255, 3, '2026-11-04', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(256, 4, '2026-11-04', '09:00:00', '21:00:00', 'off', 'Hari libur rutin', '2026-11-27 22:38:53'),
(257, 1, '2026-11-05', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(258, 2, '2026-11-05', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(259, 3, '2026-11-05', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(260, 4, '2026-11-05', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(261, 1, '2026-11-06', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(262, 2, '2026-11-06', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(263, 3, '2026-11-06', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(264, 4, '2026-11-06', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(265, 1, '2026-11-07', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(266, 2, '2026-11-07', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(267, 3, '2026-11-07', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(268, 4, '2026-11-07', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(269, 1, '2026-11-08', '19:00:00', '22:00:00', 'off', 'Hari libur rutin', '2026-11-27 22:38:53'),
(270, 2, '2026-11-08', '19:00:00', '22:00:00', 'available', '', '2026-11-27 22:38:53'),
(271, 3, '2026-11-08', '19:00:00', '22:00:00', 'available', '', '2026-11-27 22:38:53'),
(272, 4, '2026-11-08', '19:00:00', '22:00:00', 'available', '', '2026-11-27 22:38:53'),
(273, 1, '2026-11-09', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(274, 2, '2026-11-09', '09:00:00', '21:00:00', 'off', 'Hari libur rutin', '2026-11-27 22:38:53'),
(275, 3, '2026-11-09', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(276, 4, '2026-11-09', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(277, 1, '2026-11-10', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(278, 2, '2026-11-10', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(279, 3, '2026-11-10', '09:00:00', '21:00:00', 'off', 'Hari libur rutin', '2026-11-27 22:38:53'),
(280, 4, '2026-11-10', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(281, 1, '2026-11-11', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(282, 2, '2026-11-11', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(283, 3, '2026-11-11', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(284, 4, '2026-11-11', '09:00:00', '21:00:00', 'off', 'Hari libur rutin', '2026-11-27 22:38:53'),
(285, 1, '2026-11-12', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(286, 2, '2026-11-12', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(287, 3, '2026-11-12', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(288, 4, '2026-11-12', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(289, 1, '2026-11-13', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(290, 2, '2026-11-13', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(291, 3, '2026-11-13', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(292, 4, '2026-11-13', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(293, 1, '2026-11-14', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(294, 2, '2026-11-14', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(295, 3, '2026-11-14', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(296, 4, '2026-11-14', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(297, 1, '2026-11-15', '19:00:00', '22:00:00', 'off', 'Hari libur rutin', '2026-11-27 22:38:53'),
(298, 2, '2026-11-15', '19:00:00', '22:00:00', 'available', '', '2026-11-27 22:38:53'),
(299, 3, '2026-11-15', '19:00:00', '22:00:00', 'available', '', '2026-11-27 22:38:53'),
(300, 4, '2026-11-15', '19:00:00', '22:00:00', 'available', '', '2026-11-27 22:38:53'),
(301, 1, '2026-11-16', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(302, 2, '2026-11-16', '09:00:00', '21:00:00', 'off', 'Hari libur rutin', '2026-11-27 22:38:53'),
(303, 3, '2026-11-16', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(304, 4, '2026-11-16', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(305, 1, '2026-11-17', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(306, 2, '2026-11-17', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(307, 3, '2026-11-17', '09:00:00', '21:00:00', 'off', 'Hari libur rutin', '2026-11-27 22:38:53'),
(308, 4, '2026-11-17', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(309, 1, '2026-11-18', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(310, 2, '2026-11-18', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(311, 3, '2026-11-18', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(312, 4, '2026-11-18', '09:00:00', '21:00:00', 'off', 'Hari libur rutin', '2026-11-27 22:38:53'),
(313, 1, '2026-11-19', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(314, 2, '2026-11-19', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(315, 3, '2026-11-19', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(316, 4, '2026-11-19', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(317, 1, '2026-11-20', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(318, 2, '2026-11-20', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(319, 3, '2026-11-20', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(320, 4, '2026-11-20', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(321, 1, '2026-11-21', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(322, 2, '2026-11-21', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(323, 3, '2026-11-21', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(324, 4, '2026-11-21', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(325, 1, '2026-11-22', '19:00:00', '22:00:00', 'off', 'Hari libur rutin', '2026-11-27 22:38:53'),
(326, 2, '2026-11-22', '19:00:00', '22:00:00', 'available', '', '2026-11-27 22:38:53'),
(327, 3, '2026-11-22', '19:00:00', '22:00:00', 'available', '', '2026-11-27 22:38:53'),
(328, 4, '2026-11-22', '19:00:00', '22:00:00', 'available', '', '2026-11-27 22:38:53'),
(329, 1, '2026-11-23', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(330, 2, '2026-11-23', '09:00:00', '21:00:00', 'off', 'Hari libur rutin', '2026-11-27 22:38:53'),
(331, 3, '2026-11-23', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(332, 4, '2026-11-23', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(333, 1, '2026-11-24', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(334, 2, '2026-11-24', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(335, 3, '2026-11-24', '09:00:00', '21:00:00', 'off', 'Hari libur rutin', '2026-11-27 22:38:53'),
(336, 4, '2026-11-24', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(337, 1, '2026-11-25', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(338, 2, '2026-11-25', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(339, 3, '2026-11-25', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(340, 4, '2026-11-25', '09:00:00', '21:00:00', 'off', 'Hari libur rutin', '2026-11-27 22:38:53'),
(341, 1, '2026-11-26', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(342, 2, '2026-11-26', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(343, 3, '2026-11-26', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(344, 4, '2026-11-26', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(345, 1, '2026-11-27', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(346, 2, '2026-11-27', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(347, 3, '2026-11-27', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(348, 4, '2026-11-27', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(349, 1, '2026-11-28', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(350, 2, '2026-11-28', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(351, 3, '2026-11-28', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(352, 4, '2026-11-28', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(353, 1, '2026-11-29', '19:00:00', '22:00:00', 'off', 'Hari libur rutin', '2026-11-27 22:38:53'),
(354, 2, '2026-11-29', '19:00:00', '22:00:00', 'available', '', '2026-11-27 22:38:53'),
(355, 3, '2026-11-29', '19:00:00', '22:00:00', 'available', '', '2026-11-27 22:38:53'),
(356, 4, '2026-11-29', '19:00:00', '22:00:00', 'available', '', '2026-11-27 22:38:53'),
(357, 1, '2026-11-30', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(358, 2, '2026-11-30', '09:00:00', '21:00:00', 'off', 'Hari libur rutin', '2026-11-27 22:38:53'),
(359, 3, '2026-11-30', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(360, 4, '2026-11-30', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(361, 1, '2026-12-01', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(362, 2, '2026-12-01', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(363, 3, '2026-12-01', '09:00:00', '21:00:00', 'off', 'Hari libur rutin', '2026-11-27 22:38:53'),
(364, 4, '2026-12-01', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(365, 1, '2026-12-02', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(366, 2, '2026-12-02', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(367, 3, '2026-12-02', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(368, 4, '2026-12-02', '09:00:00', '21:00:00', 'off', 'Hari libur rutin', '2026-11-27 22:38:53'),
(369, 1, '2026-12-03', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(370, 2, '2026-12-03', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(371, 3, '2026-12-03', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(372, 4, '2026-12-03', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(373, 1, '2026-12-04', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(374, 2, '2026-12-04', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(375, 3, '2026-12-04', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(376, 4, '2026-12-04', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(377, 1, '2026-12-05', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(378, 2, '2026-12-05', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(379, 3, '2026-12-05', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(380, 4, '2026-12-05', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:53'),
(381, 1, '2026-12-06', '19:00:00', '22:00:00', 'off', 'Hari libur rutin', '2026-11-27 22:38:53'),
(382, 2, '2026-12-06', '19:00:00', '22:00:00', 'available', '', '2026-11-27 22:38:53'),
(383, 3, '2026-12-06', '19:00:00', '22:00:00', 'available', '', '2026-11-27 22:38:53'),
(384, 4, '2026-12-06', '19:00:00', '22:00:00', 'available', '', '2026-11-27 22:38:53'),
(385, 1, '2026-12-07', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:54'),
(386, 2, '2026-12-07', '09:00:00', '21:00:00', 'off', 'Hari libur rutin', '2026-11-27 22:38:54'),
(387, 3, '2026-12-07', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:54'),
(388, 4, '2026-12-07', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:54'),
(389, 1, '2026-12-08', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:54'),
(390, 2, '2026-12-08', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:54'),
(391, 3, '2026-12-08', '09:00:00', '21:00:00', 'off', 'Hari libur rutin', '2026-11-27 22:38:54'),
(392, 4, '2026-12-08', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:54'),
(393, 1, '2026-12-09', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:54'),
(394, 2, '2026-12-09', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:54'),
(395, 3, '2026-12-09', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:54'),
(396, 4, '2026-12-09', '09:00:00', '21:00:00', 'off', 'Hari libur rutin', '2026-11-27 22:38:54'),
(397, 1, '2026-12-10', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:54'),
(398, 2, '2026-12-10', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:54'),
(399, 3, '2026-12-10', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:54'),
(400, 4, '2026-12-10', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:54'),
(401, 1, '2026-12-11', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:54'),
(402, 2, '2026-12-11', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:54'),
(403, 3, '2026-12-11', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:54'),
(404, 4, '2026-12-11', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:54'),
(405, 1, '2026-12-12', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:54'),
(406, 2, '2026-12-12', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:54'),
(407, 3, '2026-12-12', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:54'),
(408, 4, '2026-12-12', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:54'),
(409, 1, '2026-12-13', '19:00:00', '22:00:00', 'off', 'Hari libur rutin', '2026-11-27 22:38:54'),
(410, 2, '2026-12-13', '19:00:00', '22:00:00', 'available', '', '2026-11-27 22:38:54'),
(411, 3, '2026-12-13', '19:00:00', '22:00:00', 'available', '', '2026-11-27 22:38:54'),
(412, 4, '2026-12-13', '19:00:00', '22:00:00', 'available', '', '2026-11-27 22:38:54'),
(413, 1, '2026-12-14', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:54'),
(414, 2, '2026-12-14', '09:00:00', '21:00:00', 'off', 'Hari libur rutin', '2026-11-27 22:38:54'),
(415, 3, '2026-12-14', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:54'),
(416, 4, '2026-12-14', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:54'),
(417, 1, '2026-12-15', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:54'),
(418, 2, '2026-12-15', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:54'),
(419, 3, '2026-12-15', '09:00:00', '21:00:00', 'off', 'Hari libur rutin', '2026-11-27 22:38:54'),
(420, 4, '2026-12-15', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:54'),
(421, 1, '2026-12-16', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:54'),
(422, 2, '2026-12-16', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:54'),
(423, 3, '2026-12-16', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:54'),
(424, 4, '2026-12-16', '09:00:00', '21:00:00', 'off', 'Hari libur rutin', '2026-11-27 22:38:54'),
(425, 1, '2026-12-17', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:54'),
(426, 2, '2026-12-17', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:54'),
(427, 3, '2026-12-17', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:54'),
(428, 4, '2026-12-17', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:54'),
(429, 1, '2026-12-18', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:54'),
(430, 2, '2026-12-18', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:54'),
(431, 3, '2026-12-18', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:54'),
(432, 4, '2026-12-18', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:54'),
(433, 1, '2026-12-19', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:54'),
(434, 2, '2026-12-19', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:54'),
(435, 3, '2026-12-19', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:54'),
(436, 4, '2026-12-19', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:54'),
(437, 1, '2026-12-20', '19:00:00', '22:00:00', 'off', 'Hari libur rutin', '2026-11-27 22:38:54'),
(438, 2, '2026-12-20', '19:00:00', '22:00:00', 'available', '', '2026-11-27 22:38:54'),
(439, 3, '2026-12-20', '19:00:00', '22:00:00', 'available', '', '2026-11-27 22:38:54'),
(440, 4, '2026-12-20', '19:00:00', '22:00:00', 'available', '', '2026-11-27 22:38:54'),
(441, 1, '2026-12-21', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:54'),
(442, 2, '2026-12-21', '09:00:00', '21:00:00', 'off', 'Hari libur rutin', '2026-11-27 22:38:54'),
(443, 3, '2026-12-21', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:54'),
(444, 4, '2026-12-21', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:54'),
(445, 1, '2026-12-22', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:54'),
(446, 2, '2026-12-22', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:54'),
(447, 3, '2026-12-22', '09:00:00', '21:00:00', 'off', 'Hari libur rutin', '2026-11-27 22:38:54'),
(448, 4, '2026-12-22', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:54'),
(449, 1, '2026-12-23', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:54'),
(450, 2, '2026-12-23', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:54'),
(451, 3, '2026-12-23', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:54'),
(452, 4, '2026-12-23', '09:00:00', '21:00:00', 'off', 'Hari libur rutin', '2026-11-27 22:38:54'),
(453, 1, '2026-12-24', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:54'),
(454, 2, '2026-12-24', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:54'),
(455, 3, '2026-12-24', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:54'),
(456, 4, '2026-12-24', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:54'),
(457, 1, '2026-12-25', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:54'),
(458, 2, '2026-12-25', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:54'),
(459, 3, '2026-12-25', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:54'),
(460, 4, '2026-12-25', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:54'),
(461, 1, '2026-12-26', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:54'),
(462, 2, '2026-12-26', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:54'),
(463, 3, '2026-12-26', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:54'),
(464, 4, '2026-12-26', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:54'),
(465, 1, '2026-12-27', '19:00:00', '22:00:00', 'off', 'Hari libur rutin', '2026-11-27 22:38:54'),
(466, 2, '2026-12-27', '19:00:00', '22:00:00', 'available', '', '2026-11-27 22:38:54'),
(467, 3, '2026-12-27', '19:00:00', '22:00:00', 'available', '', '2026-11-27 22:38:54'),
(468, 4, '2026-12-27', '19:00:00', '22:00:00', 'available', '', '2026-11-27 22:38:54'),
(469, 1, '2026-12-28', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:54'),
(470, 2, '2026-12-28', '09:00:00', '21:00:00', 'off', 'Hari libur rutin', '2026-11-27 22:38:54'),
(471, 3, '2026-12-28', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:54'),
(472, 4, '2026-12-28', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:54'),
(473, 1, '2026-12-29', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:54'),
(474, 2, '2026-12-29', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:54'),
(475, 3, '2026-12-29', '09:00:00', '21:00:00', 'off', 'Hari libur rutin', '2026-11-27 22:38:54'),
(476, 4, '2026-12-29', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:54'),
(477, 1, '2026-12-30', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:54'),
(478, 2, '2026-12-30', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:54'),
(479, 3, '2026-12-30', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:54'),
(480, 4, '2026-12-30', '09:00:00', '21:00:00', 'off', 'Hari libur rutin', '2026-11-27 22:38:54'),
(481, 1, '2026-12-31', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:54'),
(482, 2, '2026-12-31', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:54'),
(483, 3, '2026-12-31', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:54'),
(484, 4, '2026-12-31', '09:00:00', '21:00:00', 'available', '', '2026-11-27 22:38:54');

-- --------------------------------------------------------

--
-- Table structure for table `barber_service`
--

CREATE TABLE `barber_service` (
  `barber_id` int UNSIGNED NOT NULL,
  `service_id` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `barber_service`
--

INSERT INTO `barber_service` (`barber_id`, `service_id`) VALUES
(1, 1),
(2, 1),
(3, 1),
(4, 1),
(1, 2),
(2, 2),
(3, 2),
(4, 2),
(1, 3),
(2, 3),
(3, 3),
(4, 3),
(1, 4),
(2, 4),
(3, 4),
(4, 4),
(1, 5),
(2, 5),
(3, 5),
(4, 5),
(1, 6),
(2, 6),
(3, 6),
(4, 6),
(1, 7),
(2, 7),
(3, 7),
(4, 7),
(1, 8),
(2, 8),
(3, 8),
(4, 8);

-- --------------------------------------------------------

--
-- Table structure for table `booking`
--

CREATE TABLE `booking` (
  `id` int UNSIGNED NOT NULL,
  `booking_code` varchar(24) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_id` int UNSIGNED NOT NULL,
  `barber_id` int UNSIGNED NOT NULL,
  `service_id` int UNSIGNED NOT NULL,
  `hairstyle_id` int UNSIGNED DEFAULT NULL,
  `location_id` int UNSIGNED NOT NULL,
  `contact_name` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `contact_phone` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `booking_date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `price` int UNSIGNED NOT NULL,
  `duration_minutes` smallint UNSIGNED NOT NULL,
  `status` enum('pending','confirmed','ongoing','completed','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `booking`
--

INSERT INTO `booking` (`id`, `booking_code`, `customer_id`, `barber_id`, `service_id`, `hairstyle_id`, `location_id`, `contact_name`, `contact_phone`, `booking_date`, `start_time`, `end_time`, `price`, `duration_minutes`, `status`, `notes`, `created_at`, `updated_at`) VALUES
(1, 'RSD-DEMO-0001', 2, 1, 1, 1, 1, '', '', '2026-11-26', '10:00:00', '10:30:00', 50000, 30, 'cancelled', 'Tolong rapikan bagian samping.', '2026-11-25 08:43:47', '2026-11-26 09:48:53'),
(2, 'RSD-DEMO-0002', 3, 2, 2, 2, 1, '', '', '2026-11-26', '13:00:00', '13:40:00', 65000, 40, 'confirmed', 'Fade natural.', '2026-11-25 08:43:47', '2026-11-26 08:43:47'),
(3, 'RSD-DEMO-0003', 4, 3, 3, 3, 2, '', '', '2026-11-27', '15:00:00', '15:45:00', 75000, 45, 'confirmed', '', '2026-11-24 08:43:47', '2026-11-26 08:43:47'),
(4, 'RSD-DEMO-0004', 5, 4, 6, 9, 1, '', '', '2026-11-28', '11:00:00', '12:00:00', 90000, 60, 'pending', NULL, '2026-11-25 08:43:47', '2026-11-27 09:23:19'),
(5, 'RSD-DEMO-0005', 2, 1, 4, 5, 1, '', '', '2026-11-23', '14:00:00', '15:00:00', 95000, 60, 'completed', 'Hasilnya memuaskan.', '2026-11-20 08:43:47', '2026-11-26 08:43:47'),
(6, 'RSD-DEMO-0006', 3, 2, 2, 2, 2, '', '', '2026-11-21', '16:00:00', '16:40:00', 65000, 40, 'completed', '', '2026-11-18 08:43:47', '2026-11-26 08:43:47'),
(7, 'RSD-DEMO-0007', 4, 3, 3, 4, 3, '', '', '2026-11-18', '12:00:00', '12:45:00', 75000, 45, 'completed', 'Suka hasilnya.', '2026-11-16 08:43:47', '2026-11-26 08:43:47'),
(8, 'RSD-DEMO-0008', 5, 4, 5, 1, 1, '', '', '2026-11-16', '17:00:00', '17:20:00', 35000, 20, 'cancelled', 'Dibatalkan karena ada acara.', '2026-11-14 08:43:47', '2026-11-26 08:43:47'),
(9, 'RSD-DEMO-0009', 3, 3, 7, 6, 1, '', '', '2026-11-26', '16:00:00', '16:25:00', 40000, 25, 'ongoing', '', '2026-11-25 08:43:47', '2026-11-26 08:43:47'),
(17, 'RSD-261127-F681', 1, 1, 5, NULL, 1, 'Rusdi Admin', '081234567890', '2026-11-28', '10:00:00', '10:20:00', 35000, 20, 'pending', 'Booking dari halaman barber', '2026-11-27 19:51:11', '2026-11-27 19:51:11');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int UNSIGNED NOT NULL,
  `name` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(254) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('new','read','replied') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'new',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `phone`, `subject`, `message`, `status`, `created_at`) VALUES
(1, 'Dewi Lestari', 'dewi@example.com', '081255501122', 'Tanya paket grooming', 'Apakah ada paket bulanan untuk potong dan cuci?', 'new', '2026-11-24 08:43:47'),
(2, 'Bagus Saputra', 'bagus@example.com', '081355501133', 'Reservasi grup', 'Saya ingin booking untuk 5 orang akhir pekan ini.', 'read', '2026-11-21 08:43:47');

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `id` int UNSIGNED NOT NULL,
  `name` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(254) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone_number` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `gender` enum('','Male','Female') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `dob` date DEFAULT NULL,
  `address` varchar(160) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `member` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Regular Member',
  `notif_offers` tinyint(1) NOT NULL DEFAULT '1',
  `visibility` enum('Everyone','Only me') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Everyone',
  `role` enum('customer','admin') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'customer',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`id`, `name`, `email`, `phone_number`, `password_hash`, `gender`, `dob`, `address`, `member`, `notif_offers`, `visibility`, `role`, `created_at`, `updated_at`) VALUES
(1, 'Rusdi Admin', 'admin@rusdii.id', '081234567890', '$2y$10$myHDh.VTF9nKC5gdS04K5OJfzuZfqzug6wjZ9YJQRZBfP9EMpLrDG', 'Male', '2009-12-14', 'Jl. Ahmad Yani No. 88, Pontianak', 'Gold Member', 1, 'Everyone', 'admin', '2026-05-30 08:43:47', '2026-11-27 11:19:21'),
(2, 'Yensen Pratama', 'yensen@example.com', '081298765432', '$2y$10$x46fgYCkTw1XzgrcCyyMd.21Mtg6eJJrFPVf.tFpudqlm18/miW5C', 'Male', '2003-04-12', 'Jl. Gajah Mada No. 21, Pontianak', 'Platinum Member', 1, 'Everyone', 'customer', '2026-07-29 08:43:47', '2026-11-26 08:43:47'),
(3, 'Richard Marcell', 'richard@example.com', '081377788899', '$2y$10$x46fgYCkTw1XzgrcCyyMd.21Mtg6eJJrFPVf.tFpudqlm18/miW5C', 'Male', '2001-09-03', 'Jl. Tanjungpura No. 9, Pontianak', 'Gold Member', 1, 'Everyone', 'customer', '2026-08-28 08:43:47', '2026-11-26 08:43:47'),
(4, 'Clara Wijaya', 'clara@example.com', '081355566677', '$2y$10$x46fgYCkTw1XzgrcCyyMd.21Mtg6eJJrFPVf.tFpudqlm18/miW5C', 'Female', '2002-06-18', 'Jl. Adisucipto No. 45, Kubu Raya', 'Regular Member', 1, 'Only me', 'customer', '2026-09-27 08:43:47', '2026-11-26 08:43:47'),
(5, 'Christian Tan', 'christian@example.com', '081344455566', '$2y$10$x46fgYCkTw1XzgrcCyyMd.21Mtg6eJJrFPVf.tFpudqlm18/miW5C', 'Male', '2000-12-25', 'Jl. P. Diponegoro No. 12, Singkawang', 'Regular Member', 0, 'Everyone', 'customer', '2026-10-27 08:43:47', '2026-11-26 08:43:47'),
(6, 'Yensen', 'yensen@gmail.com', '089526021100', '$2y$12$9mYF573zwXawWUUKDiWZf.guVM6AsZYbjXdNXmc3KGeBuasVa2T8a', '', NULL, '', 'Regular Member', 1, 'Everyone', 'customer', '2026-11-27 11:04:30', '2026-11-27 11:04:30');

-- --------------------------------------------------------

--
-- Table structure for table `hairstyle`
--

CREATE TABLE `hairstyle` (
  `id` int UNSIGNED NOT NULL,
  `name` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `status` enum('active','inactive') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `hairstyle`
--

INSERT INTO `hairstyle` (`id`, `name`, `description`, `status`, `created_at`) VALUES
(1, 'Classic Cut', 'Potongan rapi dan timeless.', 'active', '2026-11-26 08:43:47'),
(2, 'Skin Fade', 'Fade pendek dengan gradasi halus.', 'active', '2026-11-26 08:43:47'),
(3, 'Textured Crop', 'Potongan bertekstur dengan volume natural.', 'active', '2026-11-26 08:43:47'),
(4, 'Undercut', 'Sisi tipis dengan bagian atas lebih panjang.', 'active', '2026-11-26 08:43:47'),
(5, 'Pompadour', 'Volume tinggi dengan gaya klasik.', 'active', '2026-11-26 08:43:47'),
(6, 'Buzz Cut', 'Potongan sangat pendek dan praktis.', 'active', '2026-11-26 08:43:47'),
(7, 'Crew Cut', 'Potongan pendek rapi untuk sehari-hari.', 'active', '2026-11-26 08:43:47'),
(8, 'French Crop', 'Fringe pendek dengan tekstur modern.', 'active', '2026-11-26 08:43:47'),
(9, 'Side Part', 'Belahan samping dengan finishing rapi.', 'active', '2026-11-26 08:43:47'),
(10, 'Curly Taper', 'Taper untuk rambut keriting.', 'active', '2026-11-26 08:43:47');

-- --------------------------------------------------------

--
-- Table structure for table `location`
--

CREATE TABLE `location` (
  `id` int UNSIGNED NOT NULL,
  `branch_name` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` varchar(160) COLLATE utf8mb4_unicode_ci NOT NULL,
  `city` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone_number` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `map_url` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `photo` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'assets/img/our-story.png',
  `status` enum('active','inactive') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `location`
--

INSERT INTO `location` (`id`, `branch_name`, `address`, `city`, `phone_number`, `map_url`, `photo`, `status`, `created_at`) VALUES
(1, 'Pontianak', 'Jl. Ahmad Yani No. 88', 'Pontianak', '0561 555 0198', 'https://www.google.com/maps/search/?api=1&query=Rusdii+BarberShop+Pontianak', 'assets/img/our-story.png', 'active', '2026-11-26 08:43:47'),
(2, 'Kubu Raya', 'Jl. Adisucipto No. 45', 'Kubu Raya', '0561 555 0199', 'https://www.google.com/maps/search/?api=1&query=Rusdii+BarberShop+Kubu+Raya', 'assets/img/our-story.png', 'active', '2026-11-26 08:43:47'),
(3, 'Singkawang', 'Jl. P. Diponegoro No. 12', 'Singkawang', '0562 555 0120', 'https://www.google.com/maps/search/?api=1&query=Rusdii+BarberShop+Singkawang', 'assets/img/our-story.png', 'active', '2026-11-26 08:43:47'),
(4, 'Mempawah', 'Jl. Gusti Hamzah No. 28', 'Mempawah', '0561 555 0121', 'https://www.google.com/maps/search/?api=1&query=Rusdii+BarberShop+Mempawah', 'assets/img/our-story.png', 'active', '2026-11-26 08:43:47');

-- --------------------------------------------------------

--
-- Table structure for table `payment`
--

CREATE TABLE `payment` (
  `id` int UNSIGNED NOT NULL,
  `booking_id` int UNSIGNED NOT NULL,
  `amount` int UNSIGNED NOT NULL,
  `method` enum('cash','transfer','qris') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'cash',
  `status` enum('unpaid','paid','refunded') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'unpaid',
  `paid_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payment`
--

INSERT INTO `payment` (`id`, `booking_id`, `amount`, `method`, `status`, `paid_at`, `created_at`, `updated_at`) VALUES
(1, 1, 50000, 'cash', 'unpaid', NULL, '2026-11-25 08:43:47', '2026-11-26 08:43:47'),
(2, 2, 65000, 'qris', 'unpaid', NULL, '2026-11-25 08:43:47', '2026-11-26 08:43:47'),
(3, 3, 75000, 'transfer', 'paid', '2026-11-25 08:43:47', '2026-11-24 08:43:47', '2026-11-26 08:43:47'),
(4, 4, 90000, 'cash', 'unpaid', NULL, '2026-11-25 08:43:47', '2026-11-26 08:43:47'),
(5, 5, 95000, 'qris', 'paid', '2026-11-23 08:43:47', '2026-11-20 08:43:47', '2026-11-26 08:43:47'),
(6, 6, 65000, 'cash', 'paid', '2026-11-21 08:43:47', '2026-11-18 08:43:47', '2026-11-26 08:43:47'),
(7, 7, 75000, 'transfer', 'paid', '2026-11-18 08:43:47', '2026-11-16 08:43:47', '2026-11-26 08:43:47'),
(8, 8, 35000, 'cash', 'refunded', NULL, '2026-11-14 08:43:47', '2026-11-26 08:43:47'),
(9, 9, 40000, 'qris', 'paid', '2026-11-26 08:43:47', '2026-11-25 08:43:47', '2026-11-26 08:43:47'),
(17, 17, 35000, 'cash', 'unpaid', NULL, '2026-11-27 19:51:11', '2026-11-27 19:51:11');

-- --------------------------------------------------------

--
-- Table structure for table `rating`
--

CREATE TABLE `rating` (
  `id` int UNSIGNED NOT NULL,
  `booking_id` int UNSIGNED NOT NULL,
  `barber_id` int UNSIGNED NOT NULL,
  `customer_id` int UNSIGNED NOT NULL,
  `stars` tinyint UNSIGNED NOT NULL,
  `comment` text COLLATE utf8mb4_unicode_ci,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ;

--
-- Dumping data for table `rating`
--

INSERT INTO `rating` (`id`, `booking_id`, `barber_id`, `customer_id`, `stars`, `comment`, `created_at`) VALUES
(1, 5, 1, 2, 5, 'Potongannya rapi dan sesuai request. Pelayanannya juga ramah.', '2026-11-23 08:43:47'),
(2, 6, 2, 3, 5, 'Fade-nya halus banget. Pasti balik lagi.', '2026-11-21 08:43:47'),
(3, 7, 3, 4, 4, 'Styling-nya bagus, tempatnya nyaman.', '2026-11-18 08:43:47');

-- --------------------------------------------------------

--
-- Table structure for table `service`
--

CREATE TABLE `service` (
  `id` int UNSIGNED NOT NULL,
  `name` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `price` int UNSIGNED NOT NULL,
  `duration_minutes` smallint UNSIGNED NOT NULL,
  `category` enum('haircut','treatment','beard','package') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'haircut',
  `status` enum('active','inactive') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `service`
--

INSERT INTO `service` (`id`, `name`, `description`, `price`, `duration_minutes`, `category`, `status`, `created_at`) VALUES
(1, 'Classic Haircut', 'Potong rambut klasik dengan finishing rapi.', 50000, 30, 'haircut', 'active', '2026-11-26 08:43:47'),
(2, 'Skin Fade', 'Fade bertingkat dengan hasil halus dan clean.', 65000, 40, 'haircut', 'active', '2026-11-26 08:43:47'),
(3, 'Haircut & Wash', 'Potong rambut dilanjutkan cuci dan blow dry.', 75000, 45, 'package', 'active', '2026-11-26 08:43:47'),
(4, 'Haircut, Wash & Styling', 'Paket lengkap potong, cuci, dan styling.', 95000, 60, 'package', 'active', '2026-11-26 08:43:47'),
(5, 'Beard Trim', 'Perapian jenggot dan kumis dengan razor finish.', 35000, 20, 'beard', 'active', '2026-11-26 08:43:47'),
(6, 'Haircut & Beard', 'Potong rambut dan perawatan jenggot sekaligus.', 90000, 60, 'package', 'active', '2026-11-26 08:43:47'),
(7, 'Hair Wash & Styling', 'Cuci rambut dan styling tanpa potong.', 40000, 25, 'treatment', 'active', '2026-11-26 08:43:47'),
(8, 'Kids Haircut', 'Potong rambut untuk anak dengan pelayanan ramah.', 40000, 30, 'haircut', 'active', '2026-11-26 08:43:47');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_admin_username` (`username`),
  ADD UNIQUE KEY `uq_admin_email` (`email`),
  ADD KEY `fk_admin_customer` (`customer_id`);

--
-- Indexes for table `barber`
--
ALTER TABLE `barber`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_barber_status` (`status`);

--
-- Indexes for table `barber_schedule`
--
ALTER TABLE `barber_schedule`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_barber_work_date` (`barber_id`,`work_date`);

--
-- Indexes for table `barber_service`
--
ALTER TABLE `barber_service`
  ADD PRIMARY KEY (`barber_id`,`service_id`),
  ADD KEY `fk_barber_service_service` (`service_id`);

--
-- Indexes for table `booking`
--
ALTER TABLE `booking`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_booking_code` (`booking_code`),
  ADD KEY `idx_booking_customer` (`customer_id`),
  ADD KEY `idx_booking_barber_date` (`barber_id`,`booking_date`,`start_time`),
  ADD KEY `idx_booking_status` (`status`),
  ADD KEY `fk_booking_service` (`service_id`),
  ADD KEY `fk_booking_hairstyle` (`hairstyle_id`),
  ADD KEY `fk_booking_location` (`location_id`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_contact_status` (`status`);

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_customer_email` (`email`),
  ADD KEY `idx_customer_phone` (`phone_number`);

--
-- Indexes for table `hairstyle`
--
ALTER TABLE `hairstyle`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `location`
--
ALTER TABLE `location`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payment`
--
ALTER TABLE `payment`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_payment_booking` (`booking_id`);

--
-- Indexes for table `rating`
--
ALTER TABLE `rating`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_rating_booking` (`booking_id`),
  ADD KEY `idx_rating_barber` (`barber_id`),
  ADD KEY `fk_rating_customer` (`customer_id`);

--
-- Indexes for table `service`
--
ALTER TABLE `service`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_service_status` (`status`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `barber`
--
ALTER TABLE `barber`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `barber_schedule`
--
ALTER TABLE `barber_schedule`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=486;

--
-- AUTO_INCREMENT for table `booking`
--
ALTER TABLE `booking`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `customer`
--
ALTER TABLE `customer`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `hairstyle`
--
ALTER TABLE `hairstyle`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `location`
--
ALTER TABLE `location`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `payment`
--
ALTER TABLE `payment`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `rating`
--
ALTER TABLE `rating`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `service`
--
ALTER TABLE `service`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `admin`
--
ALTER TABLE `admin`
  ADD CONSTRAINT `fk_admin_customer` FOREIGN KEY (`customer_id`) REFERENCES `customer` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `barber_schedule`
--
ALTER TABLE `barber_schedule`
  ADD CONSTRAINT `fk_schedule_barber` FOREIGN KEY (`barber_id`) REFERENCES `barber` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `barber_service`
--
ALTER TABLE `barber_service`
  ADD CONSTRAINT `fk_barber_service_barber` FOREIGN KEY (`barber_id`) REFERENCES `barber` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_barber_service_service` FOREIGN KEY (`service_id`) REFERENCES `service` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `booking`
--
ALTER TABLE `booking`
  ADD CONSTRAINT `fk_booking_barber` FOREIGN KEY (`barber_id`) REFERENCES `barber` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `fk_booking_customer` FOREIGN KEY (`customer_id`) REFERENCES `customer` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_booking_hairstyle` FOREIGN KEY (`hairstyle_id`) REFERENCES `hairstyle` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_booking_location` FOREIGN KEY (`location_id`) REFERENCES `location` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `fk_booking_service` FOREIGN KEY (`service_id`) REFERENCES `service` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `payment`
--
ALTER TABLE `payment`
  ADD CONSTRAINT `fk_payment_booking` FOREIGN KEY (`booking_id`) REFERENCES `booking` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `rating`
--
ALTER TABLE `rating`
  ADD CONSTRAINT `fk_rating_barber` FOREIGN KEY (`barber_id`) REFERENCES `barber` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_rating_booking` FOREIGN KEY (`booking_id`) REFERENCES `booking` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_rating_customer` FOREIGN KEY (`customer_id`) REFERENCES `customer` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
