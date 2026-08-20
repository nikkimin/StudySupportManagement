-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 20, 2026 at 07:12 PM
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
-- Database: `englishcenter_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `assignments`
--

CREATE TABLE `assignments` (
  `id` int(10) UNSIGNED NOT NULL,
  `class_id` int(10) UNSIGNED NOT NULL,
  `teacher_id` int(10) UNSIGNED DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `file_path` varchar(500) DEFAULT NULL,
  `due_date` datetime DEFAULT NULL,
  `max_score` decimal(5,2) NOT NULL DEFAULT 10.00,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `assignments`
--

INSERT INTO `assignments` (`id`, `class_id`, `teacher_id`, `title`, `description`, `file_path`, `due_date`, `max_score`, `created_at`) VALUES
(1, 1, 2, 'Bài tập 1', 'Làm bài tập 1', NULL, '2026-05-21 23:59:59', 10.00, '2026-05-20 20:00:00'),
(2, 1, 2, 'Bài tập 2', 'Làm bài tập 2', NULL, '2026-05-23 23:59:59', 10.00, '2026-05-22 20:00:00'),
(3, 1, 2, 'Bài tập 3', 'Làm bài tập 3', NULL, '2026-05-25 23:59:59', 10.00, '2026-05-24 20:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

CREATE TABLE `attendance` (
  `id` int(10) UNSIGNED NOT NULL,
  `class_id` int(10) UNSIGNED NOT NULL,
  `student_id` int(10) UNSIGNED NOT NULL,
  `date` date NOT NULL,
  `status` enum('present','absent','late','excused') NOT NULL DEFAULT 'present',
  `note` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `attendance`
--

INSERT INTO `attendance` (`id`, `class_id`, `student_id`, `date`, `status`, `note`) VALUES
(1, 1, 3, '2026-05-20', 'present', NULL),
(2, 1, 3, '2026-05-22', 'present', NULL),
(3, 1, 3, '2026-05-24', 'present', NULL),
(4, 1, 4, '2026-05-20', 'present', NULL),
(5, 1, 5, '2026-05-20', 'present', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `attendances`
--

CREATE TABLE `attendances` (
  `id` int(10) UNSIGNED NOT NULL,
  `class_id` int(10) UNSIGNED NOT NULL,
  `lesson_id` int(10) UNSIGNED NOT NULL,
  `student_id` int(10) UNSIGNED NOT NULL,
  `status` enum('present','absent','late') NOT NULL DEFAULT 'present' COMMENT 'present=Có mặt, absent=Vắng, late=Muộn',
  `note` varchar(255) DEFAULT NULL,
  `recorded_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `attendances`
--

INSERT INTO `attendances` (`id`, `class_id`, `lesson_id`, `student_id`, `status`, `note`, `recorded_at`) VALUES
(1, 1, 1, 3, 'present', NULL, '2026-05-20 19:30:00'),
(2, 1, 2, 3, 'present', NULL, '2026-05-22 19:30:00'),
(3, 1, 3, 3, 'present', NULL, '2026-05-24 19:30:00'),
(4, 1, 1, 4, 'present', NULL, '2026-05-20 19:30:00'),
(5, 1, 1, 5, 'present', NULL, '2026-05-20 19:30:00');

-- --------------------------------------------------------

--
-- Table structure for table `classes`
--

CREATE TABLE `classes` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `course_id` int(10) UNSIGNED NOT NULL,
  `teacher_id` int(10) UNSIGNED DEFAULT NULL,
  `room` varchar(50) DEFAULT NULL,
  `schedule` varchar(200) DEFAULT NULL COMMENT 'Ví dụ: Thứ 2, 4, 6 | 18:00-20:00',
  `max_students` smallint(6) DEFAULT 30,
  `status` enum('active','inactive','completed') NOT NULL DEFAULT 'active',
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `classes`
--

INSERT INTO `classes` (`id`, `name`, `course_id`, `teacher_id`, `room`, `schedule`, `max_students`, `status`, `created_at`) VALUES
(1, 'Lớp Giao Tiếp A1', 1, 2, 'Phòng 101', 'Thứ 2,4,6 18:00 - 19:30', 30, 'active', '2026-05-15 15:00:00'),
(2, 'Lớp IELTS 6.5', 2, 2, 'Phòng 102', 'Thứ 3,5,7 18:00 - 19:30', 30, 'active', '2026-05-15 15:00:00'),
(3, 'Lớp Business English', 3, 2, 'Phòng 103', 'Thứ 7, CN 09:00 - 11:00', 30, 'active', '2026-05-15 15:00:00'),
(4, 'Lớp Chính - Tiếng Anh Giao Tiếp', 1, 23, 'Phòng 232', 'Thứ 2,4,6 | 18:00 - 20:00', 30, 'active', '2026-08-19 15:43:52'),
(5, 'Lớp Luyện Thi - Tiếng Anh Giao Tiếp', 1, 18, 'Phòng 134', 'Thứ 3,5,7 | 18:00 - 20:00', 30, 'active', '2026-08-19 15:43:52'),
(6, 'Lớp Chính - Luyện Thi IELTS', 2, 19, 'Phòng 126', 'Thứ 2,4,6 | 18:00 - 20:00', 30, 'active', '2026-08-19 15:43:52'),
(7, 'Lớp Luyện Thi - Luyện Thi IELTS', 2, 2, 'Phòng 186', 'Thứ 3, 5, 7 | 18:00 - 20:00', 30, 'active', '2026-08-19 15:43:52'),
(8, 'Lớp Chính - Tiếng Anh Thương Mại', 3, 15, 'Phòng 208', 'Thứ 2,4,6 | 18:00 - 20:00', 30, 'active', '2026-08-19 15:43:52'),
(9, 'Lớp Luyện Thi - Tiếng Anh Thương Mại', 3, 17, 'Phòng 240', 'Thứ 3,5,7 | 18:00 - 20:00', 30, 'active', '2026-08-19 15:43:52'),
(10, 'Lớp Chính - KHÓA HỌC BEGINNER', 4, 20, 'Phòng 253', 'Thứ 2,4,6 | 18:00 - 20:00', 30, 'active', '2026-08-19 15:43:52'),
(11, 'Lớp Luyện Thi - KHÓA HỌC BEGINNER', 4, 15, 'Phòng 253', 'Thứ 3,5,7 | 18:00 - 20:00', 30, 'active', '2026-08-19 15:43:52'),
(12, 'Lớp Chính - KHÓA HỌC PRE IELTS', 5, 19, 'Phòng 298', 'Thứ 2,4,6 | 18:00 - 20:00', 30, 'active', '2026-08-19 15:43:52'),
(13, 'Lớp Luyện Thi - KHÓA HỌC PRE IELTS', 5, 18, 'Phòng 303', 'Thứ 3,5,7 | 18:00 - 20:00', 30, 'active', '2026-08-19 15:43:52'),
(14, 'Lớp Chính - KHÓA HỌC FRESHMAN', 6, 23, 'Phòng 271', 'Thứ 2,4,6 | 18:00 - 20:00', 30, 'active', '2026-08-19 15:43:52'),
(15, 'Lớp Luyện Thi - KHÓA HỌC FRESHMAN', 6, 18, 'Phòng 165', 'Thứ 3,5,7 | 18:00 - 20:00', 30, 'active', '2026-08-19 15:43:52'),
(16, 'Lớp Chính - KHÓA HỌC SOPHOMORE', 7, 14, 'Phòng 176', 'Thứ 2,4,6 | 18:00 - 20:00', 30, 'active', '2026-08-19 15:43:52'),
(17, 'Lớp Luyện Thi - KHÓA HỌC SOPHOMORE', 7, 14, 'Phòng 221', 'Thứ 3,5,7 | 18:00 - 20:00', 30, 'active', '2026-08-19 15:43:52'),
(18, 'Lớp Chính - KHÓA HỌC JUNIOR', 8, 23, 'Phòng 205', 'Thứ 2,4,6 | 18:00 - 20:00', 30, 'active', '2026-08-19 15:43:52'),
(19, 'Lớp Luyện Thi - KHÓA HỌC JUNIOR', 8, 20, 'Phòng 183', 'Thứ 3,5,7 | 18:00 - 20:00', 30, 'active', '2026-08-19 15:43:52'),
(20, 'Lớp Chính - KHÓA HỌC SENIOR', 9, 23, 'Phòng 222', 'Thứ 2,4,6 | 18:00 - 20:00', 30, 'active', '2026-08-19 15:43:52'),
(21, 'Lớp Luyện Thi - KHÓA HỌC SENIOR', 9, 21, 'Phòng 174', 'Thứ 3,5,7 | 18:00 - 20:00', 30, 'active', '2026-08-19 15:43:52'),
(22, 'Lớp Chính - KHÓA HỌC EXPERT', 10, 20, 'Phòng 302', 'Thứ 2,4,6 | 18:00 - 20:00', 30, 'active', '2026-08-19 15:43:52'),
(23, 'Lớp Luyện Thi - KHÓA HỌC EXPERT', 10, 23, 'Phòng 126', 'Thứ 3,5,7 | 18:00 - 20:00', 30, 'active', '2026-08-19 15:43:52'),
(24, 'Lớp Chính - KHÓA HỌC MASTER', 11, 23, 'Phòng 200', 'Thứ 2,4,6 | 18:00 - 20:00', 30, 'active', '2026-08-19 15:43:52'),
(25, 'Lớp Luyện Thi - KHÓA HỌC MASTER', 11, 22, 'Phòng 224', 'Thứ 3,5,7 | 18:00 - 20:00', 30, 'active', '2026-08-19 15:43:52');

-- --------------------------------------------------------

--
-- Table structure for table `class_sessions`
--

CREATE TABLE `class_sessions` (
  `id` int(10) UNSIGNED NOT NULL,
  `class_id` int(10) UNSIGNED NOT NULL,
  `session_date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `topic` varchar(255) DEFAULT NULL,
  `room` varchar(50) DEFAULT NULL,
  `status` enum('upcoming','completed','cancelled') NOT NULL DEFAULT 'upcoming',
  `note` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `class_sessions`
--

INSERT INTO `class_sessions` (`id`, `class_id`, `session_date`, `start_time`, `end_time`, `topic`, `room`, `status`, `note`) VALUES
(1, 1, '2026-05-20', '18:00:00', '19:30:00', 'Session 1', 'Phòng 101', 'completed', NULL),
(2, 1, '2026-05-22', '18:00:00', '19:30:00', 'Session 2', 'Phòng 101', 'upcoming', NULL),
(3, 1, '2026-05-24', '18:00:00', '19:30:00', 'Session 3', 'Phòng 101', 'upcoming', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `contracts`
--

CREATE TABLE `contracts` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `note` text DEFAULT NULL,
  `type` enum('application','service','labor') NOT NULL,
  `content` longtext DEFAULT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `status` enum('draft','signed','terminated') DEFAULT 'draft',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contracts`
--

INSERT INTO `contracts` (`id`, `user_id`, `note`, `type`, `content`, `file_path`, `status`, `created_at`, `updated_at`) VALUES
(1, 2, '', 'labor', '{\"training_program\":\"12\",\"training_form\":\"Tập trung hoặc không tập trung (offline hoặc online)\",\"total_sessions\":\"\",\"study_goal\":\"ư3\",\"contract_value\":\"232\",\"contract_value_words\":\"\",\"payment_1_amount\":\"23\",\"payment_1_words\":\"23\",\"payment_1_date\":\"21\",\"payment_2_amount\":\"23\",\"payment_2_words\":\"23\",\"payment_2_date\":\"12\",\"labor_type\":\"Có thời hạn\",\"professional_title\":\"\",\"job_position\":\"Giáo viên\\/Trợ giảng\",\"responsibilities\":\"Các hoạt động dự giờ, đào tạo, giảng dạy và các hoạt động ngoại khóa theo sự phân công của Trung tâm.\",\"working_hours\":\"Theo yêu cầu công việc và sự thỏa thuận giữa hai bên.\",\"effective_date\":\"\",\"signing_date\":\"\"}', NULL, 'signed', '2026-08-19 15:09:27', '2026-08-19 15:40:38'),
(2, 3, 'Hợp đồng dịch vụ học viên', 'service', '<h3>HỢP ĐỒNG DỊCH VỤ ĐÀO TẠO</h3><p>Đây là hợp đồng cung cấp dịch vụ đào tạo giữa trung tâm và học viên Học Viên.</p>', NULL, 'signed', '2026-08-19 15:26:25', NULL),
(3, 4, 'Hợp đồng dịch vụ học viên', 'service', '<h3>HỢP ĐỒNG DỊCH VỤ ĐÀO TẠO</h3><p>Đây là hợp đồng cung cấp dịch vụ đào tạo giữa trung tâm và học viên Student1.</p>', NULL, 'signed', '2026-08-19 15:26:25', NULL),
(4, 5, 'Hợp đồng dịch vụ học viên', 'service', '<h3>HỢP ĐỒNG DỊCH VỤ ĐÀO TẠO</h3><p>Đây là hợp đồng cung cấp dịch vụ đào tạo giữa trung tâm và học viên Student2.</p>', NULL, 'signed', '2026-08-19 15:26:25', NULL),
(5, 6, 'Hợp đồng dịch vụ học viên', 'service', '<h3>HỢP ĐỒNG DỊCH VỤ ĐÀO TẠO</h3><p>Đây là hợp đồng cung cấp dịch vụ đào tạo giữa trung tâm và học viên Bùi Hoàng Nam.</p>', NULL, 'signed', '2026-08-19 15:26:25', NULL),
(6, 7, 'Hợp đồng dịch vụ học viên', 'service', '<h3>HỢP ĐỒNG DỊCH VỤ ĐÀO TẠO</h3><p>Đây là hợp đồng cung cấp dịch vụ đào tạo giữa trung tâm và học viên Đinh Lan Hương.</p>', NULL, 'signed', '2026-08-19 15:26:25', NULL),
(7, 8, 'Hợp đồng dịch vụ học viên', 'service', '<h3>HỢP ĐỒNG DỊCH VỤ ĐÀO TẠO</h3><p>Đây là hợp đồng cung cấp dịch vụ đào tạo giữa trung tâm và học viên Đỗ Thùy Dương.</p>', NULL, 'signed', '2026-08-19 15:26:25', NULL),
(8, 9, 'Hợp đồng dịch vụ học viên', 'service', '<h3>HỢP ĐỒNG DỊCH VỤ ĐÀO TẠO</h3><p>Đây là hợp đồng cung cấp dịch vụ đào tạo giữa trung tâm và học viên Lê Quỳnh Anh.</p>', NULL, 'signed', '2026-08-19 15:26:25', NULL),
(9, 10, 'Hợp đồng dịch vụ học viên', 'service', '<h3>HỢP ĐỒNG DỊCH VỤ ĐÀO TẠO</h3><p>Đây là hợp đồng cung cấp dịch vụ đào tạo giữa trung tâm và học viên Ngô Thảo My.</p>', NULL, 'signed', '2026-08-19 15:26:25', NULL),
(10, 11, 'Hợp đồng dịch vụ học viên', 'service', '<h3>HỢP ĐỒNG DỊCH VỤ ĐÀO TẠO</h3><p>Đây là hợp đồng cung cấp dịch vụ đào tạo giữa trung tâm và học viên Phan Tuấn Kiệt.</p>', NULL, 'signed', '2026-08-19 15:26:25', NULL),
(11, 12, 'Hợp đồng dịch vụ học viên', 'service', '<h3>HỢP ĐỒNG DỊCH VỤ ĐÀO TẠO</h3><p>Đây là hợp đồng cung cấp dịch vụ đào tạo giữa trung tâm và học viên Trần Gia Bảo.</p>', NULL, 'signed', '2026-08-19 15:26:25', NULL),
(12, 13, 'Hợp đồng dịch vụ học viên', 'service', '<h3>HỢP ĐỒNG DỊCH VỤ ĐÀO TẠO</h3><p>Đây là hợp đồng cung cấp dịch vụ đào tạo giữa trung tâm và học viên Vũ Đức Minh.</p>', NULL, 'signed', '2026-08-19 15:26:25', NULL),
(13, 14, 'Hợp đồng lao động giảng viên', 'labor', '<h3>HỢP ĐỒNG LAO ĐỘNG</h3><p>Đây là hợp đồng lao động giữa trung tâm và giảng viên WOLFIE LACHTANE.</p>', NULL, 'signed', '2026-08-19 15:26:25', NULL),
(14, 15, 'Hợp đồng lao động giảng viên', 'labor', '<h3>HỢP ĐỒNG LAO ĐỘNG</h3><p>Đây là hợp đồng lao động giữa trung tâm và giảng viên VŨ VĂN HÙNG THẮNG.</p>', NULL, 'signed', '2026-08-19 15:26:25', NULL),
(15, 16, 'Hợp đồng lao động giảng viên', 'labor', '<h3>HỢP ĐỒNG LAO ĐỘNG</h3><p>Đây là hợp đồng lao động giữa trung tâm và giảng viên TRẦN THANH THỤC HIỀN.</p>', NULL, 'signed', '2026-08-19 15:26:25', NULL),
(16, 17, 'Hợp đồng lao động giảng viên', 'labor', '<h3>HỢP ĐỒNG LAO ĐỘNG</h3><p>Đây là hợp đồng lao động giữa trung tâm và giảng viên HOÀNG KIM THANH.</p>', NULL, 'signed', '2026-08-19 15:26:25', NULL),
(17, 18, 'Hợp đồng lao động giảng viên', 'labor', '<h3>HỢP ĐỒNG LAO ĐỘNG</h3><p>Đây là hợp đồng lao động giữa trung tâm và giảng viên NGUYỄN HẠNH AN THU.</p>', NULL, 'signed', '2026-08-19 15:26:25', NULL),
(18, 19, 'Hợp đồng lao động giảng viên', 'labor', '<h3>HỢP ĐỒNG LAO ĐỘNG</h3><p>Đây là hợp đồng lao động giữa trung tâm và giảng viên TRẦN THANH LONG.</p>', NULL, 'signed', '2026-08-19 15:26:25', NULL),
(19, 20, 'Hợp đồng lao động giảng viên', 'labor', '<h3>HỢP ĐỒNG LAO ĐỘNG</h3><p>Đây là hợp đồng lao động giữa trung tâm và giảng viên TRẦN THỊ KIM ANH.</p>', NULL, 'signed', '2026-08-19 15:26:25', NULL),
(20, 21, 'Hợp đồng lao động giảng viên', 'labor', '<h3>HỢP ĐỒNG LAO ĐỘNG</h3><p>Đây là hợp đồng lao động giữa trung tâm và giảng viên PHẠM HÙNG NHÂN.</p>', NULL, 'signed', '2026-08-19 15:26:25', NULL),
(21, 22, 'Hợp đồng lao động giảng viên', 'labor', '<h3>HỢP ĐỒNG LAO ĐỘNG</h3><p>Đây là hợp đồng lao động giữa trung tâm và giảng viên THÀNH CÔNG.</p>', NULL, 'signed', '2026-08-19 15:26:25', NULL),
(22, 23, 'Hợp đồng lao động giảng viên', 'labor', '<h3>HỢP ĐỒNG LAO ĐỘNG</h3><p>Đây là hợp đồng lao động giữa trung tâm và giảng viên ANH CHI.</p>', NULL, 'signed', '2026-08-19 15:26:25', NULL),
(23, 24, 'Hợp đồng dịch vụ học viên', 'service', '<h3>HỢP ĐỒNG DỊCH VỤ ĐÀO TẠO</h3><p>Đây là hợp đồng cung cấp dịch vụ đào tạo giữa trung tâm và học viên Lê Minh Đạt.</p>', NULL, 'signed', '2026-08-19 15:49:54', NULL),
(24, 26, 'Hợp đồng dịch vụ học viên', 'service', '<h3>HỢP ĐỒNG DỊCH VỤ ĐÀO TẠO</h3><p>Đây là hợp đồng cung cấp dịch vụ đào tạo giữa trung tâm và học viên Vu Thi Dung.</p>', NULL, 'signed', '2026-08-19 15:50:16', NULL),
(25, 27, 'Hợp đồng dịch vụ học viên', 'service', '<h3>HỢP ĐỒNG DỊCH VỤ ĐÀO TẠO</h3><p>Đây là hợp đồng cung cấp dịch vụ đào tạo giữa trung tâm và học viên Ngo Duc Trang.</p>', NULL, 'signed', '2026-08-19 15:50:16', NULL),
(26, 28, 'Hợp đồng dịch vụ học viên', 'service', '<h3>HỢP ĐỒNG DỊCH VỤ ĐÀO TẠO</h3><p>Đây là hợp đồng cung cấp dịch vụ đào tạo giữa trung tâm và học viên Le Hong Tuan.</p>', NULL, 'signed', '2026-08-19 15:50:16', NULL),
(27, 29, 'Hợp đồng dịch vụ học viên', 'service', '<h3>HỢP ĐỒNG DỊCH VỤ ĐÀO TẠO</h3><p>Đây là hợp đồng cung cấp dịch vụ đào tạo giữa trung tâm và học viên Vo Duc My.</p>', NULL, 'signed', '2026-08-19 15:50:16', NULL),
(28, 30, 'Hợp đồng dịch vụ học viên', 'service', '<h3>HỢP ĐỒNG DỊCH VỤ ĐÀO TẠO</h3><p>Đây là hợp đồng cung cấp dịch vụ đào tạo giữa trung tâm và học viên Nguyen Quang Quan.</p>', NULL, 'signed', '2026-08-19 15:50:16', NULL),
(29, 31, 'Hợp đồng dịch vụ học viên', 'service', '<h3>HỢP ĐỒNG DỊCH VỤ ĐÀO TẠO</h3><p>Đây là hợp đồng cung cấp dịch vụ đào tạo giữa trung tâm và học viên Huynh Thi Hoa.</p>', NULL, 'signed', '2026-08-19 15:50:16', NULL),
(30, 32, 'Hợp đồng dịch vụ học viên', 'service', '<h3>HỢP ĐỒNG DỊCH VỤ ĐÀO TẠO</h3><p>Đây là hợp đồng cung cấp dịch vụ đào tạo giữa trung tâm và học viên Pham Kim Anh.</p>', NULL, 'signed', '2026-08-19 15:50:16', NULL),
(31, 33, 'Hợp đồng dịch vụ học viên', 'service', '<h3>HỢP ĐỒNG DỊCH VỤ ĐÀO TẠO</h3><p>Đây là hợp đồng cung cấp dịch vụ đào tạo giữa trung tâm và học viên Vu Duc Kien.</p>', NULL, 'signed', '2026-08-19 15:50:16', NULL),
(32, 34, 'Hợp đồng dịch vụ học viên', 'service', '<h3>HỢP ĐỒNG DỊCH VỤ ĐÀO TẠO</h3><p>Đây là hợp đồng cung cấp dịch vụ đào tạo giữa trung tâm và học viên Do Thu Tuan.</p>', NULL, 'signed', '2026-08-19 15:50:16', NULL),
(33, 35, 'Hợp đồng dịch vụ học viên', 'service', '<h3>HỢP ĐỒNG DỊCH VỤ ĐÀO TẠO</h3><p>Đây là hợp đồng cung cấp dịch vụ đào tạo giữa trung tâm và học viên Bui Kim Anh.</p>', NULL, 'signed', '2026-08-19 15:50:16', NULL),
(34, 36, 'Hợp đồng dịch vụ học viên', 'service', '<h3>HỢP ĐỒNG DỊCH VỤ ĐÀO TẠO</h3><p>Đây là hợp đồng cung cấp dịch vụ đào tạo giữa trung tâm và học viên Dang Hong Anh.</p>', NULL, 'signed', '2026-08-19 15:50:16', NULL),
(35, 37, 'Hợp đồng dịch vụ học viên', 'service', '<h3>HỢP ĐỒNG DỊCH VỤ ĐÀO TẠO</h3><p>Đây là hợp đồng cung cấp dịch vụ đào tạo giữa trung tâm và học viên Ly Hong Dat.</p>', NULL, 'signed', '2026-08-19 15:50:16', NULL),
(36, 38, 'Hợp đồng dịch vụ học viên', 'service', '<h3>HỢP ĐỒNG DỊCH VỤ ĐÀO TẠO</h3><p>Đây là hợp đồng cung cấp dịch vụ đào tạo giữa trung tâm và học viên Hoang Phuong Phong.</p>', NULL, 'signed', '2026-08-19 15:50:16', NULL),
(37, 39, 'Hợp đồng dịch vụ học viên', 'service', '<h3>HỢP ĐỒNG DỊCH VỤ ĐÀO TẠO</h3><p>Đây là hợp đồng cung cấp dịch vụ đào tạo giữa trung tâm và học viên Vu Gia Dung.</p>', NULL, 'signed', '2026-08-19 15:50:16', NULL),
(38, 40, 'Hợp đồng dịch vụ học viên', 'service', '<h3>HỢP ĐỒNG DỊCH VỤ ĐÀO TẠO</h3><p>Đây là hợp đồng cung cấp dịch vụ đào tạo giữa trung tâm và học viên Phan Duc Cuong.</p>', NULL, 'signed', '2026-08-19 15:50:16', NULL),
(39, 41, 'Hợp đồng dịch vụ học viên', 'service', '<h3>HỢP ĐỒNG DỊCH VỤ ĐÀO TẠO</h3><p>Đây là hợp đồng cung cấp dịch vụ đào tạo giữa trung tâm và học viên Pham Duc Cuong.</p>', NULL, 'signed', '2026-08-19 15:50:16', NULL),
(40, 42, 'Hợp đồng dịch vụ học viên', 'service', '<h3>HỢP ĐỒNG DỊCH VỤ ĐÀO TẠO</h3><p>Đây là hợp đồng cung cấp dịch vụ đào tạo giữa trung tâm và học viên Phan Phuong Uyen.</p>', NULL, 'signed', '2026-08-19 15:50:16', NULL),
(41, 43, 'Hợp đồng dịch vụ học viên', 'service', '<h3>HỢP ĐỒNG DỊCH VỤ ĐÀO TẠO</h3><p>Đây là hợp đồng cung cấp dịch vụ đào tạo giữa trung tâm và học viên Tran Thi My.</p>', NULL, 'signed', '2026-08-19 15:50:16', NULL),
(42, 44, 'Hợp đồng dịch vụ học viên', 'service', '<h3>HỢP ĐỒNG DỊCH VỤ ĐÀO TẠO</h3><p>Đây là hợp đồng cung cấp dịch vụ đào tạo giữa trung tâm và học viên Tran Minh Phong.</p>', NULL, 'signed', '2026-08-19 15:50:16', NULL),
(43, 45, 'Hợp đồng dịch vụ học viên', 'service', '<h3>HỢP ĐỒNG DỊCH VỤ ĐÀO TẠO</h3><p>Đây là hợp đồng cung cấp dịch vụ đào tạo giữa trung tâm và học viên Dang Mai Quan.</p>', NULL, 'signed', '2026-08-19 15:50:16', NULL),
(44, 46, 'Hợp đồng dịch vụ học viên', 'service', '<h3>HỢP ĐỒNG DỊCH VỤ ĐÀO TẠO</h3><p>Đây là hợp đồng cung cấp dịch vụ đào tạo giữa trung tâm và học viên Vu Minh Huong.</p>', NULL, 'signed', '2026-08-19 15:50:16', NULL),
(45, 47, 'Hợp đồng dịch vụ học viên', 'service', '<h3>HỢP ĐỒNG DỊCH VỤ ĐÀO TẠO</h3><p>Đây là hợp đồng cung cấp dịch vụ đào tạo giữa trung tâm và học viên Tran Quang Uyen.</p>', NULL, 'signed', '2026-08-19 15:50:16', NULL),
(46, 48, 'Hợp đồng dịch vụ học viên', 'service', '<h3>HỢP ĐỒNG DỊCH VỤ ĐÀO TẠO</h3><p>Đây là hợp đồng cung cấp dịch vụ đào tạo giữa trung tâm và học viên Dang Hong Cuong.</p>', NULL, 'signed', '2026-08-19 15:50:16', NULL),
(47, 49, 'Hợp đồng dịch vụ học viên', 'service', '<h3>HỢP ĐỒNG DỊCH VỤ ĐÀO TẠO</h3><p>Đây là hợp đồng cung cấp dịch vụ đào tạo giữa trung tâm và học viên Huynh Cong Linh.</p>', NULL, 'signed', '2026-08-19 15:50:16', NULL),
(48, 50, 'Hợp đồng dịch vụ học viên', 'service', '<h3>HỢP ĐỒNG DỊCH VỤ ĐÀO TẠO</h3><p>Đây là hợp đồng cung cấp dịch vụ đào tạo giữa trung tâm và học viên Dang Ngoc My.</p>', NULL, 'signed', '2026-08-19 15:50:16', NULL),
(49, 51, 'Hợp đồng dịch vụ học viên', 'service', '<h3>HỢP ĐỒNG DỊCH VỤ ĐÀO TẠO</h3><p>Đây là hợp đồng cung cấp dịch vụ đào tạo giữa trung tâm và học viên Le Kim Kien.</p>', NULL, 'signed', '2026-08-19 15:50:16', NULL),
(50, 52, 'Hợp đồng dịch vụ học viên', 'service', '<h3>HỢP ĐỒNG DỊCH VỤ ĐÀO TẠO</h3><p>Đây là hợp đồng cung cấp dịch vụ đào tạo giữa trung tâm và học viên Hoang Phuong Huong.</p>', NULL, 'signed', '2026-08-19 15:50:16', NULL),
(51, 53, 'Hợp đồng dịch vụ học viên', 'service', '<h3>HỢP ĐỒNG DỊCH VỤ ĐÀO TẠO</h3><p>Đây là hợp đồng cung cấp dịch vụ đào tạo giữa trung tâm và học viên Do Thi Trang.</p>', NULL, 'signed', '2026-08-19 15:50:16', NULL),
(52, 54, 'Hợp đồng dịch vụ học viên', 'service', '<h3>HỢP ĐỒNG DỊCH VỤ ĐÀO TẠO</h3><p>Đây là hợp đồng cung cấp dịch vụ đào tạo giữa trung tâm và học viên Ly Thi Dat.</p>', NULL, 'signed', '2026-08-19 15:50:16', NULL),
(53, 55, 'Hợp đồng dịch vụ học viên', 'service', '<h3>HỢP ĐỒNG DỊCH VỤ ĐÀO TẠO</h3><p>Đây là hợp đồng cung cấp dịch vụ đào tạo giữa trung tâm và học viên Vu Van Linh.</p>', NULL, 'signed', '2026-08-19 15:50:16', NULL),
(54, 56, 'Hợp đồng dịch vụ học viên', 'service', '<h3>HỢP ĐỒNG DỊCH VỤ ĐÀO TẠO</h3><p>Đây là hợp đồng cung cấp dịch vụ đào tạo giữa trung tâm và học viên Hoang Dinh Tuan.</p>', NULL, 'signed', '2026-08-19 15:50:16', NULL),
(55, 57, 'Hợp đồng dịch vụ học viên', 'service', '<h3>HỢP ĐỒNG DỊCH VỤ ĐÀO TẠO</h3><p>Đây là hợp đồng cung cấp dịch vụ đào tạo giữa trung tâm và học viên Do Phuong Nhi.</p>', NULL, 'signed', '2026-08-19 15:50:16', NULL),
(56, 58, 'Hợp đồng dịch vụ học viên', 'service', '<h3>HỢP ĐỒNG DỊCH VỤ ĐÀO TẠO</h3><p>Đây là hợp đồng cung cấp dịch vụ đào tạo giữa trung tâm và học viên Vu Thanh Linh.</p>', NULL, 'signed', '2026-08-19 15:50:16', NULL),
(57, 59, 'Hợp đồng dịch vụ học viên', 'service', '<h3>HỢP ĐỒNG DỊCH VỤ ĐÀO TẠO</h3><p>Đây là hợp đồng cung cấp dịch vụ đào tạo giữa trung tâm và học viên Huynh Lan Trang.</p>', NULL, 'signed', '2026-08-19 15:50:16', NULL),
(58, 60, 'Hợp đồng dịch vụ học viên', 'service', '<h3>HỢP ĐỒNG DỊCH VỤ ĐÀO TẠO</h3><p>Đây là hợp đồng cung cấp dịch vụ đào tạo giữa trung tâm và học viên Phan Dinh Trang.</p>', NULL, 'signed', '2026-08-19 15:50:16', NULL),
(59, 61, 'Hợp đồng dịch vụ học viên', 'service', '<h3>HỢP ĐỒNG DỊCH VỤ ĐÀO TẠO</h3><p>Đây là hợp đồng cung cấp dịch vụ đào tạo giữa trung tâm và học viên Nguyen Gia Huong.</p>', NULL, 'signed', '2026-08-19 15:50:16', NULL),
(60, 62, 'Hợp đồng dịch vụ học viên', 'service', '<h3>HỢP ĐỒNG DỊCH VỤ ĐÀO TẠO</h3><p>Đây là hợp đồng cung cấp dịch vụ đào tạo giữa trung tâm và học viên Hoang Lan Tuan.</p>', NULL, 'signed', '2026-08-19 15:50:16', NULL),
(61, 63, 'Hợp đồng dịch vụ học viên', 'service', '<h3>HỢP ĐỒNG DỊCH VỤ ĐÀO TẠO</h3><p>Đây là hợp đồng cung cấp dịch vụ đào tạo giữa trung tâm và học viên Vu Hong Cuong.</p>', NULL, 'signed', '2026-08-19 15:50:16', NULL),
(62, 64, 'Hợp đồng dịch vụ học viên', 'service', '<h3>HỢP ĐỒNG DỊCH VỤ ĐÀO TẠO</h3><p>Đây là hợp đồng cung cấp dịch vụ đào tạo giữa trung tâm và học viên Phan Van Uyen.</p>', NULL, 'signed', '2026-08-19 15:50:16', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `thumbnail` varchar(255) DEFAULT NULL,
  `teacher_id` int(10) UNSIGNED DEFAULT NULL,
  `level` enum('beginner','intermediate','advanced') DEFAULT 'beginner',
  `entry_score` varchar(50) DEFAULT NULL,
  `target_score` varchar(50) DEFAULT NULL,
  `price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `duration` int(11) DEFAULT NULL COMMENT 'Số buổi học',
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `status` enum('active','inactive','draft') NOT NULL DEFAULT 'draft',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`id`, `name`, `description`, `thumbnail`, `teacher_id`, `level`, `entry_score`, `target_score`, `price`, `duration`, `start_date`, `end_date`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Tiếng Anh Giao Tiếp', 'Khóa học giao tiếp cơ bản', NULL, 2, 'beginner', NULL, NULL, 2500000.00, 30, '2026-04-10', '2026-07-10', 'active', '2026-05-14 21:00:00', NULL),
(2, 'Luyện Thi IELTS', 'Khóa luyện thi IELTS chuyên sâu', NULL, 2, 'advanced', NULL, NULL, 5000000.00, 60, '2026-04-15', '2026-10-15', 'active', '2026-05-14 21:00:00', NULL),
(3, 'Tiếng Anh Thương Mại', 'Khóa học dành cho người đi làm', NULL, 2, 'intermediate', NULL, NULL, 3500000.00, 40, '2026-05-01', '2026-08-31', 'active', '2026-05-14 21:00:00', NULL),
(4, 'KHÓA HỌC BEGINNER', 'Khóa học xây gốc tiếng Anh', NULL, NULL, 'beginner', 'Mất gốc', 'Cơ bản', 2000000.00, 20, NULL, NULL, 'active', '2026-08-19 15:14:55', '2026-08-19 15:32:41'),
(5, 'KHÓA HỌC PRE IELTS', 'Khóa học tiền IELTS mục tiêu 0-3.0', NULL, NULL, 'beginner', 'cơ bản', '3.0', 3000000.00, 30, NULL, NULL, 'active', '2026-08-19 15:14:55', '2026-08-19 15:33:03'),
(6, 'KHÓA HỌC FRESHMAN', 'Khóa học IELTS mục tiêu 3.0-3.5', NULL, NULL, 'intermediate', '3.0', '3.5', 4000000.00, 40, NULL, NULL, 'active', '2026-08-19 15:14:55', '2026-08-19 15:30:46'),
(7, 'KHÓA HỌC SOPHOMORE', 'Khóa học IELTS mục tiêu 3.5-4.5', NULL, NULL, 'intermediate', '3.5', '4.5', 4500000.00, 45, NULL, NULL, 'active', '2026-08-19 15:14:55', '2026-08-19 15:30:46'),
(8, 'KHÓA HỌC JUNIOR', 'Khóa học IELTS mục tiêu 4.5-5.5', NULL, NULL, 'intermediate', '4.5', '5.5', 5000000.00, 50, NULL, NULL, 'active', '2026-08-19 15:14:55', '2026-08-19 15:30:46'),
(9, 'KHÓA HỌC SENIOR', 'Khóa học IELTS mục tiêu 5.5-6.5', NULL, NULL, 'advanced', '5.5', '6.5', 5500000.00, 55, NULL, NULL, 'active', '2026-08-19 15:14:55', '2026-08-19 15:30:46'),
(10, 'KHÓA HỌC EXPERT', 'Khóa học IELTS chuyên sâu mục tiêu 6.5-7.0', NULL, NULL, 'advanced', '6.5', '7.0', 6000000.00, 60, NULL, NULL, 'active', '2026-08-19 15:14:55', '2026-08-19 15:30:46'),
(11, 'KHÓA HỌC MASTER', 'Khóa học IELTS cấp tốc mục tiêu 7.0-7.5', NULL, NULL, 'advanced', '7.0', '7.5', 7000000.00, 60, NULL, NULL, 'active', '2026-08-19 15:14:55', '2026-08-19 15:30:46');

-- --------------------------------------------------------

--
-- Table structure for table `documents`
--

CREATE TABLE `documents` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `summary` text DEFAULT NULL COMMENT 'Mô tả ngắn hiển thị ở trang danh sách',
  `content` longtext DEFAULT NULL COMMENT 'Nội dung chi tiết bài viết',
  `thumbnail` varchar(255) DEFAULT NULL COMMENT 'Ảnh đại diện',
  `category` enum('tai-lieu','video','game','listening-video') NOT NULL DEFAULT 'tai-lieu',
  `file_path` varchar(255) DEFAULT NULL,
  `status` enum('published','draft') DEFAULT 'published',
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  `is_internal` tinyint(1) DEFAULT 0,
  `author` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `documents`
--

INSERT INTO `documents` (`id`, `title`, `slug`, `summary`, `content`, `thumbnail`, `category`, `file_path`, `status`, `created_by`, `created_at`, `updated_at`, `is_internal`, `author`) VALUES
(1, 'Tài liệu IELTS', 'tai-lieu-ielts', 'Tài liệu IELTS cơ bản', 'Nội dung chi tiết', 'uploads/images/doc1.jpg', 'tai-lieu', NULL, 'published', 1, '2026-05-15 10:00:00', NULL, 0, NULL),
(2, 'Video Luyện Nghe', 'video-luyen-nghe', 'Video luyện nghe tiếng Anh', 'Nội dung chi tiết', 'uploads/images/doc2.jpg', 'video', NULL, 'published', 1, '2026-05-15 10:00:00', NULL, 0, NULL),
(3, 'Trò Chơi Tiếng Anh', 'tro-choi-tieng-anh', 'Game học từ vựng', 'Nội dung chi tiết', 'uploads/images/doc3.jpg', 'game', NULL, 'published', 1, '2026-05-15 10:00:00', NULL, 0, NULL),
(14, 'Nội quy lớp học', 'noi-quy-lop-hoc', 'Nội quy', '<p><img alt=\"image\" src=\"http://localhost/EnglishDoAn/uploads/documents/editor/doc_editor_6a85666e0108d.jpg\" style=\"max-width:100%; height:auto; display:block; margin:10px 0;\" /></p>', '', 'tai-lieu', '', 'published', 1, '2026-08-19 15:17:06', NULL, 0, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `enrollments`
--

CREATE TABLE `enrollments` (
  `id` int(10) UNSIGNED NOT NULL,
  `student_id` int(10) UNSIGNED NOT NULL,
  `course_id` int(10) UNSIGNED NOT NULL,
  `class_id` int(10) UNSIGNED DEFAULT NULL,
  `enrolled_at` datetime NOT NULL DEFAULT current_timestamp(),
  `status` enum('active','pending','cancelled') NOT NULL DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `enrollments`
--

INSERT INTO `enrollments` (`id`, `student_id`, `course_id`, `class_id`, `enrolled_at`, `status`) VALUES
(1, 3, 1, 1, '2026-05-15 10:00:00', 'active'),
(2, 3, 2, 2, '2026-05-15 10:00:00', 'active'),
(3, 3, 3, 3, '2026-05-15 10:00:00', 'active'),
(4, 4, 1, 1, '2026-05-15 10:00:00', 'active'),
(5, 5, 1, 1, '2026-05-15 10:00:00', 'active'),
(6, 3, 1, 5, '2026-08-19 15:43:52', 'active'),
(7, 3, 7, 16, '2026-08-19 15:43:52', 'active'),
(8, 4, 2, 7, '2026-08-19 15:43:52', 'active'),
(9, 4, 8, 18, '2026-08-19 15:43:52', 'active'),
(10, 5, 1, 5, '2026-08-19 15:43:52', 'active'),
(11, 5, 5, 13, '2026-08-19 15:43:52', 'active'),
(12, 6, 9, 21, '2026-08-19 15:43:52', 'active'),
(13, 6, 11, 24, '2026-08-19 15:43:52', 'active'),
(14, 7, 6, 14, '2026-08-19 15:43:52', 'active'),
(15, 7, 7, 16, '2026-08-19 15:43:52', 'active'),
(16, 8, 5, 12, '2026-08-19 15:43:52', 'active'),
(17, 8, 8, 18, '2026-08-19 15:43:52', 'active'),
(18, 9, 7, 16, '2026-08-19 15:43:52', 'active'),
(19, 9, 11, 24, '2026-08-19 15:43:52', 'active'),
(20, 10, 2, 6, '2026-08-19 15:43:52', 'active'),
(21, 10, 7, 17, '2026-08-19 15:43:52', 'active'),
(22, 11, 5, 12, '2026-08-19 15:43:52', 'active'),
(23, 11, 9, 21, '2026-08-19 15:43:52', 'active'),
(24, 12, 6, 14, '2026-08-19 15:43:52', 'active'),
(25, 12, 6, 15, '2026-08-19 15:43:52', 'active'),
(26, 13, 11, 24, '2026-08-19 15:43:52', 'active'),
(27, 13, 11, 25, '2026-08-19 15:43:52', 'active'),
(28, 26, 8, 19, '2026-08-19 15:50:16', 'active'),
(29, 26, 11, 25, '2026-08-19 15:50:16', 'active'),
(30, 27, 8, 18, '2026-08-19 15:50:16', 'active'),
(31, 28, 2, 6, '2026-08-19 15:50:16', 'active'),
(32, 28, 7, 16, '2026-08-19 15:50:16', 'active'),
(33, 29, 3, 3, '2026-08-19 15:50:16', 'active'),
(34, 30, 5, 13, '2026-08-19 15:50:16', 'active'),
(35, 31, 7, 16, '2026-08-19 15:50:16', 'active'),
(36, 32, 4, 10, '2026-08-19 15:50:16', 'active'),
(37, 33, 5, 12, '2026-08-19 15:50:16', 'active'),
(38, 34, 1, 1, '2026-08-19 15:50:16', 'active'),
(39, 34, 6, 14, '2026-08-19 15:50:16', 'active'),
(40, 35, 1, 4, '2026-08-19 15:50:16', 'active'),
(41, 35, 11, 24, '2026-08-19 15:50:16', 'active'),
(42, 36, 7, 17, '2026-08-19 15:50:16', 'active'),
(43, 36, 10, 23, '2026-08-19 15:50:16', 'active'),
(44, 37, 11, 25, '2026-08-19 15:50:16', 'active'),
(45, 38, 5, 12, '2026-08-19 15:50:16', 'active'),
(46, 39, 3, 8, '2026-08-19 15:50:16', 'active'),
(47, 39, 9, 20, '2026-08-19 15:50:16', 'active'),
(48, 40, 4, 11, '2026-08-19 15:50:16', 'active'),
(49, 40, 5, 13, '2026-08-19 15:50:16', 'active'),
(50, 41, 1, 5, '2026-08-19 15:50:16', 'active'),
(51, 42, 1, 1, '2026-08-19 15:50:16', 'active'),
(52, 42, 4, 11, '2026-08-19 15:50:16', 'active'),
(53, 43, 5, 12, '2026-08-19 15:50:16', 'active'),
(54, 44, 8, 19, '2026-08-19 15:50:16', 'active'),
(55, 45, 7, 17, '2026-08-19 15:50:16', 'active'),
(56, 45, 10, 22, '2026-08-19 15:50:16', 'active'),
(57, 46, 3, 3, '2026-08-19 15:50:16', 'active'),
(58, 46, 8, 18, '2026-08-19 15:50:16', 'active'),
(59, 47, 11, 25, '2026-08-19 15:50:16', 'active'),
(60, 48, 3, 3, '2026-08-19 15:50:16', 'active'),
(61, 48, 11, 25, '2026-08-19 15:50:16', 'active'),
(62, 49, 5, 12, '2026-08-19 15:50:16', 'active'),
(63, 49, 7, 17, '2026-08-19 15:50:16', 'active'),
(64, 50, 1, 1, '2026-08-19 15:50:16', 'active'),
(65, 51, 1, 1, '2026-08-19 15:50:16', 'active'),
(66, 51, 10, 22, '2026-08-19 15:50:16', 'active'),
(67, 52, 8, 19, '2026-08-19 15:50:16', 'active'),
(68, 53, 2, 6, '2026-08-19 15:50:16', 'active'),
(69, 53, 8, 19, '2026-08-19 15:50:16', 'active'),
(70, 54, 7, 17, '2026-08-19 15:50:16', 'active'),
(71, 54, 11, 24, '2026-08-19 15:50:16', 'active'),
(72, 55, 7, 17, '2026-08-19 15:50:16', 'active'),
(73, 55, 11, 25, '2026-08-19 15:50:16', 'active'),
(74, 56, 8, 18, '2026-08-19 15:50:16', 'active'),
(75, 56, 8, 19, '2026-08-19 15:50:16', 'active'),
(76, 57, 10, 22, '2026-08-19 15:50:16', 'active'),
(77, 58, 1, 5, '2026-08-19 15:50:16', 'active'),
(78, 59, 10, 23, '2026-08-19 15:50:16', 'active'),
(79, 60, 1, 5, '2026-08-19 15:50:16', 'active'),
(80, 60, 3, 8, '2026-08-19 15:50:16', 'active'),
(81, 61, 3, 9, '2026-08-19 15:50:16', 'active'),
(82, 61, 6, 15, '2026-08-19 15:50:16', 'active'),
(83, 62, 3, 3, '2026-08-19 15:50:16', 'active'),
(84, 62, 3, 9, '2026-08-19 15:50:16', 'active'),
(85, 63, 8, 19, '2026-08-19 15:50:16', 'active'),
(86, 64, 1, 4, '2026-08-19 15:50:16', 'active'),
(87, 64, 1, 5, '2026-08-19 15:50:16', 'active');

-- --------------------------------------------------------

--
-- Table structure for table `grades`
--

CREATE TABLE `grades` (
  `id` int(10) UNSIGNED NOT NULL,
  `student_id` int(10) UNSIGNED NOT NULL,
  `class_id` int(10) UNSIGNED NOT NULL,
  `midterm_score` decimal(5,2) DEFAULT NULL COMMENT 'Điểm giữa kỳ',
  `final_score` decimal(5,2) DEFAULT NULL COMMENT 'Điểm cuối kỳ',
  `avg_score` decimal(5,2) DEFAULT NULL COMMENT 'Điểm trung bình',
  `grade_letter` varchar(5) DEFAULT NULL COMMENT 'A, B, C...',
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `grades`
--

INSERT INTO `grades` (`id`, `student_id`, `class_id`, `midterm_score`, `final_score`, `avg_score`, `grade_letter`, `updated_at`) VALUES
(1, 3, 1, 8.00, 9.00, 8.50, 'B', '2026-05-30 10:00:00'),
(2, 3, 2, 9.00, 9.50, 9.25, 'A', '2026-05-30 10:00:00'),
(3, 3, 3, 7.00, 8.00, 7.50, 'C', '2026-05-30 10:00:00'),
(4, 4, 1, 8.50, 9.00, 8.75, 'B', '2026-05-30 10:00:00'),
(5, 5, 1, 7.50, 8.50, 8.00, 'B', '2026-05-30 10:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `lessons`
--

CREATE TABLE `lessons` (
  `id` int(10) UNSIGNED NOT NULL,
  `course_id` int(10) UNSIGNED NOT NULL,
  `class_id` int(10) UNSIGNED DEFAULT NULL COMMENT 'Lớp học cụ thể (NULL = thuộc khóa học chung)',
  `title` varchar(255) NOT NULL,
  `content` longtext DEFAULT NULL,
  `video_url` varchar(500) DEFAULT NULL,
  `order_num` smallint(6) NOT NULL DEFAULT 1,
  `lesson_date` date DEFAULT NULL COMMENT 'Ngày dạy buổi học này',
  `status` enum('upcoming','taught','cancelled') NOT NULL DEFAULT 'upcoming' COMMENT 'Trạng thái buổi học',
  `is_public` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lessons`
--

INSERT INTO `lessons` (`id`, `course_id`, `class_id`, `title`, `content`, `video_url`, `order_num`, `lesson_date`, `status`, `is_public`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'Bài học 1: Chào hỏi', 'Nội dung bài 1', 'https://youtube.com/example1', 1, '2026-05-20', 'taught', 1, '2026-05-15 10:00:00', NULL),
(2, 1, 1, 'Bài học 2: Sở thích', 'Nội dung bài 2', 'https://youtube.com/example2', 2, '2026-05-22', 'upcoming', 1, '2026-05-15 10:00:00', NULL),
(3, 1, 1, 'Bài học 3: Gia đình', 'Nội dung bài 3', 'https://youtube.com/example3', 3, '2026-05-24', 'upcoming', 1, '2026-05-15 10:00:00', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `materials`
--

CREATE TABLE `materials` (
  `id` int(10) UNSIGNED NOT NULL,
  `class_id` int(10) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `file_path` varchar(500) NOT NULL,
  `file_type` varchar(50) DEFAULT NULL,
  `file_size` int(10) UNSIGNED DEFAULT NULL COMMENT 'bytes',
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `materials`
--

INSERT INTO `materials` (`id`, `class_id`, `title`, `file_path`, `file_type`, `file_size`, `created_at`) VALUES
(1, 7, 'Minitest 7.docx', 'uploads/classes/7/6a872f1568eb5_Minitest7.docx', 'application/vnd.openxmlformats-officedocument.word', 37465, '2026-08-20 23:45:09'),
(2, 7, 'Progress Test 1 (Units 1-21) - Practice Test.docx', 'uploads/classes/7/6a872f156ceab_ProgressTest1Units1-21-PracticeTest.docx', 'application/vnd.openxmlformats-officedocument.word', 1825441, '2026-08-20 23:45:09');

-- --------------------------------------------------------

--
-- Table structure for table `news`
--

CREATE TABLE `news` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `summary` text DEFAULT NULL,
  `content` longtext DEFAULT NULL,
  `thumbnail` varchar(255) DEFAULT NULL,
  `category` varchar(100) DEFAULT 'Tin tức',
  `status` enum('published','draft') DEFAULT 'published',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  `is_internal` tinyint(1) DEFAULT 0,
  `author` varchar(100) DEFAULT NULL,
  `created_by` int(10) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `news`
--

INSERT INTO `news` (`id`, `title`, `slug`, `summary`, `content`, `thumbnail`, `category`, `status`, `created_at`, `updated_at`, `is_internal`, `author`, `created_by`) VALUES
(1, 'Khai giảng khóa mới', 'khai-giang-khoa-moi', 'Thông báo khai giảng', 'Nội dung chi tiết', 'uploads/news/news1.jpg', 'Tin tức', 'published', '2026-05-15 10:00:00', NULL, 0, NULL, NULL),
(2, 'Sự kiện hội thảo IELTS', 'su-kien-hoi-thao', 'Sự kiện chia sẻ kinh nghiệm IELTS', 'Nội dung chi tiết', 'uploads/news/news2.jpg', 'Sự kiện', 'published', '2026-05-16 10:00:00', NULL, 0, NULL, NULL),
(3, 'Thông báo tự động', 'thong-bao-tu-dong', 'Mô tả: Hệ thống đã đăng news lên.', 'Nội dung chi tiết', 'uploads/news/news3.jpg', 'Tin tức', 'published', '2026-05-17 10:00:00', NULL, 0, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `quizzes`
--

CREATE TABLE `quizzes` (
  `id` int(10) UNSIGNED NOT NULL,
  `class_id` int(10) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `quiz_type` varchar(30) NOT NULL DEFAULT 'standard' COMMENT 'standard, listening, reading, mixed',
  `max_plays` int(11) NOT NULL DEFAULT 0 COMMENT '0 = không giới hạn',
  `pass_score` decimal(4,1) NOT NULL DEFAULT 5.0 COMMENT 'Điểm đạt, thang 10',
  `show_result` tinyint(1) NOT NULL DEFAULT 1 COMMENT '1 = cho xem kết quả, 0 = không',
  `duration_minutes` int(11) NOT NULL DEFAULT 30 COMMENT 'Phút làm bài',
  `max_attempts` tinyint(3) UNSIGNED NOT NULL DEFAULT 1 COMMENT '0 = không giới hạn',
  `is_active` tinyint(1) NOT NULL DEFAULT 0,
  `due_date` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `quizzes`
--

INSERT INTO `quizzes` (`id`, `class_id`, `title`, `description`, `quiz_type`, `max_plays`, `pass_score`, `show_result`, `duration_minutes`, `max_attempts`, `is_active`, `due_date`, `created_at`, `updated_at`) VALUES
(1, 1, 'Quiz 1', 'Quiz kiểm tra 1', 'standard', 0, 5.0, 1, 30, 1, 1, '2026-05-21 23:59:59', '2026-05-20 20:00:00', NULL),
(2, 1, 'Quiz 2', 'Quiz kiểm tra 2', 'standard', 0, 5.0, 1, 30, 1, 1, '2026-05-23 23:59:59', '2026-05-22 20:00:00', NULL),
(3, 1, 'Quiz 3', 'Quiz kiểm tra 3', 'standard', 0, 5.0, 1, 30, 1, 1, '2026-05-25 23:59:00', '2026-05-24 20:00:00', '2026-08-20 15:35:19');

-- --------------------------------------------------------

--
-- Table structure for table `quiz_attempts`
--

CREATE TABLE `quiz_attempts` (
  `id` int(10) UNSIGNED NOT NULL,
  `quiz_id` int(10) UNSIGNED NOT NULL,
  `student_id` int(10) UNSIGNED NOT NULL,
  `total_questions` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `correct_count` smallint(5) UNSIGNED DEFAULT NULL,
  `score` decimal(4,1) DEFAULT NULL COMMENT 'Thang 10',
  `started_at` datetime NOT NULL DEFAULT current_timestamp(),
  `submitted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `quiz_attempts`
--

INSERT INTO `quiz_attempts` (`id`, `quiz_id`, `student_id`, `total_questions`, `correct_count`, `score`, `started_at`, `submitted_at`) VALUES
(1, 1, 3, 3, 1, 3.3, '2026-05-21 10:00:00', '2026-05-21 10:15:00'),
(2, 2, 3, 3, 2, 6.7, '2026-05-23 10:00:00', '2026-05-23 10:15:00'),
(3, 3, 3, 3, 3, 10.0, '2026-05-25 10:00:00', '2026-05-25 10:15:00'),
(4, 1, 4, 3, 2, 6.7, '2026-05-21 10:00:00', '2026-05-21 10:15:00'),
(5, 1, 5, 3, 3, 10.0, '2026-05-21 10:00:00', '2026-05-21 10:15:00');

-- --------------------------------------------------------

--
-- Table structure for table `quiz_attempt_answers`
--

CREATE TABLE `quiz_attempt_answers` (
  `id` int(10) UNSIGNED NOT NULL,
  `attempt_id` int(10) UNSIGNED NOT NULL,
  `question_id` int(10) UNSIGNED NOT NULL,
  `selected_option_id` int(10) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `quiz_attempt_answers`
--

INSERT INTO `quiz_attempt_answers` (`id`, `attempt_id`, `question_id`, `selected_option_id`) VALUES
(1, 1, 1, 1),
(2, 1, 2, NULL),
(3, 1, 3, NULL),
(4, 4, 1, 1),
(5, 5, 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `quiz_classes`
--

CREATE TABLE `quiz_classes` (
  `quiz_id` int(10) UNSIGNED NOT NULL,
  `class_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `quiz_classes`
--

INSERT INTO `quiz_classes` (`quiz_id`, `class_id`) VALUES
(1, 1),
(2, 1),
(3, 1),
(3, 2),
(3, 3);

-- --------------------------------------------------------

--
-- Table structure for table `quiz_options`
--

CREATE TABLE `quiz_options` (
  `id` int(10) UNSIGNED NOT NULL,
  `question_id` int(10) UNSIGNED NOT NULL,
  `option_text` text NOT NULL,
  `is_correct` tinyint(1) NOT NULL DEFAULT 0,
  `order_num` smallint(5) UNSIGNED NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `quiz_options`
--

INSERT INTO `quiz_options` (`id`, `question_id`, `option_text`, `is_correct`, `order_num`) VALUES
(1, 1, 'Đáp án A', 1, 1),
(2, 1, 'Đáp án B', 0, 2),
(3, 1, 'Đáp án C', 0, 3);

-- --------------------------------------------------------

--
-- Table structure for table `quiz_questions`
--

CREATE TABLE `quiz_questions` (
  `id` int(10) UNSIGNED NOT NULL,
  `quiz_id` int(10) UNSIGNED NOT NULL,
  `section_id` int(10) UNSIGNED DEFAULT NULL,
  `question_text` text NOT NULL,
  `question_type` enum('mcq','writing') NOT NULL DEFAULT 'mcq',
  `image_url` varchar(500) DEFAULT NULL,
  `min_words` smallint(6) NOT NULL DEFAULT 0,
  `order_num` smallint(5) UNSIGNED NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `quiz_questions`
--

INSERT INTO `quiz_questions` (`id`, `quiz_id`, `section_id`, `question_text`, `question_type`, `image_url`, `min_words`, `order_num`) VALUES
(1, 1, NULL, 'Câu hỏi 1', 'mcq', NULL, 0, 1),
(2, 1, NULL, 'Câu hỏi 2', 'mcq', NULL, 0, 2),
(3, 1, NULL, 'Câu hỏi 3', 'mcq', NULL, 0, 3),
(4, 3, 1, '22', 'writing', NULL, 150, 1);

-- --------------------------------------------------------

--
-- Table structure for table `quiz_sections`
--

CREATE TABLE `quiz_sections` (
  `id` int(10) UNSIGNED NOT NULL,
  `quiz_id` int(10) UNSIGNED NOT NULL,
  `order_num` smallint(5) UNSIGNED NOT NULL DEFAULT 1,
  `title` varchar(255) DEFAULT NULL,
  `instruction` text DEFAULT NULL,
  `content_type` varchar(50) NOT NULL DEFAULT 'none',
  `content_text` text DEFAULT NULL,
  `audio_url` varchar(500) DEFAULT NULL,
  `audio_max_plays` tinyint(3) UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `quiz_sections`
--

INSERT INTO `quiz_sections` (`id`, `quiz_id`, `order_num`, `title`, `instruction`, `content_type`, `content_text`, `audio_url`, `audio_max_plays`) VALUES
(1, 3, 1, '4444', '44', 'none', NULL, NULL, 0);

-- --------------------------------------------------------

--
-- Table structure for table `submissions`
--

CREATE TABLE `submissions` (
  `id` int(10) UNSIGNED NOT NULL,
  `assignment_id` int(10) UNSIGNED NOT NULL,
  `student_id` int(10) UNSIGNED NOT NULL,
  `file_path` varchar(500) DEFAULT NULL,
  `note` text DEFAULT NULL,
  `score` decimal(5,2) DEFAULT NULL,
  `feedback` text DEFAULT NULL,
  `submitted_at` datetime NOT NULL DEFAULT current_timestamp(),
  `graded_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `submissions`
--

INSERT INTO `submissions` (`id`, `assignment_id`, `student_id`, `file_path`, `note`, `score`, `feedback`, `submitted_at`, `graded_at`) VALUES
(1, 1, 3, 'uploads/submissions/1.pdf', 'Nộp bài tập 1', 9.00, 'Tốt', '2026-05-21 10:00:00', '2026-05-21 15:00:00'),
(2, 2, 3, 'uploads/submissions/2.pdf', 'Nộp bài tập 2', 8.50, 'Khá', '2026-05-23 10:00:00', '2026-05-23 15:00:00'),
(3, 3, 3, 'uploads/submissions/3.pdf', 'Nộp bài tập 3', 9.50, 'Rất tốt', '2026-05-25 10:00:00', '2026-05-25 15:00:00'),
(4, 1, 4, 'uploads/submissions/4.pdf', 'Nộp bài tập 1', 8.50, 'Khá', '2026-05-21 10:00:00', '2026-05-21 15:00:00'),
(5, 1, 5, 'uploads/submissions/5.pdf', 'Nộp bài tập 1', 9.00, 'Tốt', '2026-05-21 10:00:00', '2026-05-21 15:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `support_requests`
--

CREATE TABLE `support_requests` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `status` enum('pending','completed') NOT NULL DEFAULT 'pending',
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `support_requests`
--

INSERT INTO `support_requests` (`id`, `user_id`, `title`, `content`, `status`, `created_at`) VALUES
(1, 3, 'lỗi pdf', 'file pdf ko mở', 'pending', '2026-08-07 21:45:45'),
(2, 3, 'pdf', 'lỗi pdf', 'completed', '2026-08-07 21:57:01');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL COMMENT 'Địa chỉ',
  `gender` varchar(20) DEFAULT NULL COMMENT 'Giới tính',
  `birth_date` date DEFAULT NULL COMMENT 'Ngày sinh',
  `social_link` varchar(255) DEFAULT NULL COMMENT 'Link mạng xã hội Facebook/Zalo/Discord',
  `avatar` varchar(255) DEFAULT NULL,
  `role` enum('admin','teacher','student') NOT NULL DEFAULT 'student',
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `last_login_at` datetime DEFAULT NULL COMMENT 'Thời gian đăng nhập cuối cùng',
  `identity_card` varchar(50) DEFAULT NULL,
  `parent_phone` varchar(15) DEFAULT NULL,
  `school_name` varchar(255) DEFAULT NULL,
  `study_goal` text DEFAULT NULL,
  `experience_years` int(11) DEFAULT NULL,
  `certificates` text DEFAULT NULL,
  `specialization` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `password`, `phone`, `address`, `gender`, `birth_date`, `social_link`, `avatar`, `role`, `status`, `last_login_at`, `identity_card`, `parent_phone`, `school_name`, `study_goal`, `experience_years`, `certificates`, `specialization`, `created_at`, `updated_at`) VALUES
(1, 'Quản Trị Viên', 'admin@educentre.vn', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0900000001', 'Hồng Bàng, Hải Phòng', 'Nữ', '1994-08-20', 'https://facebook.com/quntrvin13', 'https://ui-avatars.com/api/?name=Qu%E1%BA%A3n+Tr%E1%BB%8B+Vi%C3%AAn&background=random', 'admin', 'active', '2026-08-20 23:55:03', '031014294177', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-14 21:00:00', '2026-08-20 23:55:03'),
(2, 'Giảng Viên', 'teacher@educentre.vn', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0900000002', 'Cầu Giấy, Hà Nội', 'Nữ', '2004-05-27', 'https://facebook.com/gingvin12', 'https://ui-avatars.com/api/?name=Gi%E1%BA%A3ng+Vi%C3%AAn&background=random', 'teacher', 'active', '2026-08-20 23:45:15', '031045804297', NULL, NULL, NULL, 1, 'IELTS 7.5, TESOL', 'IELTS Reading', '2026-05-14 21:00:00', '2026-08-20 23:45:15'),
(3, 'Học Viên', 'student@educentre.vn', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0900000003', 'Lê Chân, Hải Phòng', 'Nữ', '2009-08-15', 'https://facebook.com/hcvin21', 'https://ui-avatars.com/api/?name=H%E1%BB%8Dc+Vi%C3%AAn&background=random', 'student', 'active', '2026-08-20 23:25:30', '031024183923', '0934640031', 'THPT Thái Phiên', 'TOEIC 800+', NULL, NULL, NULL, '2026-05-14 21:00:00', '2026-08-20 23:25:30'),
(4, 'Student1', 'student1@educentre.vn', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0900000004', 'Thanh Xuân, Hà Nội', 'Nữ', '1992-06-24', 'https://facebook.com/student162', 'https://ui-avatars.com/api/?name=Student1&background=random', 'student', 'active', '2026-07-15 10:00:00', '031044966627', '0965972229', 'THPT Chuyên Trần Phú', 'Giao tiếp cơ bản phục vụ công việc', NULL, NULL, NULL, '2026-05-14 21:00:00', '2026-08-19 15:36:35'),
(5, 'Student2', 'student2@educentre.vn', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0900000005', 'Quận 1, TP.HCM', 'Nam', '2003-05-09', 'https://facebook.com/student276', 'https://ui-avatars.com/api/?name=Student2&background=random', 'student', 'active', '2026-07-15 10:00:00', '031011402708', '0964605352', 'THPT Thái Phiên', 'Đạt điểm cao kỳ thi THPT', NULL, NULL, NULL, '2026-05-14 21:00:00', '2026-08-19 15:36:35'),
(6, 'Bùi Hoàng Nam', 'hoangnam.bui@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0934112345', 'Lê Chân, Hải Phòng', 'Nam', '2004-10-30', 'https://facebook.com/bihongnam98', 'https://ui-avatars.com/api/?name=B%C3%B9i+Ho%C3%A0ng+Nam&background=random', 'student', 'active', NULL, '031063385254', '0988648348', 'THPT Thái Phiên', 'Đạt điểm cao kỳ thi THPT', NULL, NULL, NULL, '2026-08-19 15:14:55', '2026-08-19 15:36:35'),
(7, 'Đinh Lan Hương', 'lanhuong.dinh@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0925456789', 'Lê Chân, Hải Phòng', 'Nß╗»', '2005-09-27', 'https://facebook.com/inhlanhng88', 'https://ui-avatars.com/api/?name=%C4%90inh+Lan+H%C6%B0%C6%A1ng&background=random', 'student', 'active', NULL, '031061338226', '0956295593', 'Đại học Bách Khoa', 'IELTS 7.0', NULL, NULL, NULL, '2026-08-19 15:14:55', '2026-08-19 15:36:35'),
(8, 'Đỗ Thùy Dương', 'thuyduong.do@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0915678901', 'Lê Chân, Hải Phòng', 'Nß╗»', '2007-11-22', 'https://facebook.com/thydng57', 'https://ui-avatars.com/api/?name=%C4%90%E1%BB%97+Th%C3%B9y+D%C6%B0%C6%A1ng&background=random', 'student', 'active', NULL, '031036670140', '0974922605', 'THPT Thái Phiên', 'Giao tiếp cơ bản phục vụ công việc', NULL, NULL, NULL, '2026-08-19 15:14:55', '2026-08-19 15:36:35'),
(9, 'Lê Quỳnh Anh', 'quynhanh.le08@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0976543210', 'Ngô Quyền, Hải Phòng', 'Nß╗»', '2008-01-19', 'https://facebook.com/lqunhanh32', 'https://ui-avatars.com/api/?name=L%C3%AA+Qu%E1%BB%B3nh+Anh&background=random', 'student', 'active', NULL, '031068367419', '0985856883', 'THPT Chuyên Trần Phú', 'IELTS 7.0', NULL, NULL, NULL, '2026-08-19 15:14:55', '2026-08-19 15:36:35'),
(10, 'Ngô Thảo My', 'thaomy.ngo07@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0942334556', 'Thủy Nguyên, Hải Phòng', 'Nß╗»', '2007-06-12', 'https://facebook.com/ngthomy68', 'https://ui-avatars.com/api/?name=Ng%C3%B4+Th%E1%BA%A3o+My&background=random', 'student', 'active', NULL, '031041958676', '0982458709', 'Đại học Quốc gia', 'TOEIC 800+', NULL, NULL, NULL, '2026-08-19 15:14:55', '2026-08-19 15:36:35'),
(11, 'Phan Tuấn Kiệt', 'tuankiet.phan@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0967890123', 'Ngô Quyền, Hải Phòng', 'Nam', '2006-04-08', 'https://facebook.com/phantunkit93', 'https://ui-avatars.com/api/?name=Phan+Tu%E1%BA%A5n+Ki%E1%BB%87t&background=random', 'student', 'active', NULL, '031097675305', '0930239237', 'Đại học Hàng Hải', 'TOEIC 800+', NULL, NULL, NULL, '2026-08-19 15:14:55', '2026-08-19 15:36:35'),
(12, 'Trần Gia Bảo', 'giabao.tran06@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0988234567', 'Ngô Quyền, Hải Phòng', 'Nam', '2006-03-14', 'https://facebook.com/trngiabo20', 'https://ui-avatars.com/api/?name=Tr%E1%BA%A7n+Gia+B%E1%BA%A3o&background=random', 'student', 'active', NULL, '031077176724', '0957365644', 'Đại học Hàng Hải', 'Đạt điểm cao kỳ thi THPT', NULL, NULL, NULL, '2026-08-19 15:14:55', '2026-08-19 15:36:35'),
(13, 'Vũ Đức Minh', 'minhvu.duc05@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0903889912', 'Thủy Nguyên, Hải Phòng', 'Nam', '2005-08-05', 'https://facebook.com/vcminh53', 'https://ui-avatars.com/api/?name=V%C5%A9+%C4%90%E1%BB%A9c+Minh&background=random', 'student', 'active', NULL, '031031014337', '0962241357', 'THPT Chuyên Trần Phú', 'Đạt điểm cao kỳ thi THPT', NULL, NULL, NULL, '2026-08-19 15:14:55', '2026-08-19 15:36:35'),
(14, 'WOLFIE LACHTANE', 'wolfie.lachtane@educentre.vn', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0911111111', 'Lê Chân, Hải Phòng', 'Nß╗»', '1995-01-01', 'https://facebook.com/wolfielachtane41', 'https://ui-avatars.com/api/?name=WOLFIE+LACHTANE&background=random', 'teacher', 'active', NULL, '031054921100', NULL, NULL, NULL, 3, 'DALF, TEFL', 'Foreign Teacher', '2026-08-19 15:14:55', '2026-08-19 15:36:35'),
(15, 'VŨ VĂN HÙNG THẮNG', 'hungthang.vu@educentre.vn', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0911111112', 'Ngô Quyền, Hải Phòng', 'Nam', '1990-05-15', 'https://facebook.com/vvnhngthng12', 'https://ui-avatars.com/api/?name=V%C5%A8+V%C4%82N+H%C3%99NG+TH%E1%BA%AENG&background=random', 'teacher', 'active', NULL, '031059146090', NULL, NULL, NULL, 3, 'IELTS 7.5', 'Reading 9.0', '2026-08-19 15:14:55', '2026-08-19 15:36:35'),
(16, 'TRẦN THANH THỤC HIỀN', 'thuchien.tran@educentre.vn', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0911111113', 'Hồng Bàng, Hải Phòng', 'Nß╗»', '1992-08-20', 'https://facebook.com/trnthanhthchin43', 'https://ui-avatars.com/api/?name=TR%E1%BA%A6N+THANH+TH%E1%BB%A4C+HI%E1%BB%80N&background=random', 'teacher', 'active', NULL, '031087014708', NULL, NULL, NULL, 4, 'TOEIC 960, IELTS 8.0', 'Reading 8.5', '2026-08-19 15:14:55', '2026-08-19 15:36:35'),
(17, 'HOÀNG KIM THANH', 'kimthanh.hoang@educentre.vn', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0911111114', 'Lê Chân, Hải Phòng', 'Nam', '1993-11-11', 'https://facebook.com/hongkimthanh41', 'https://ui-avatars.com/api/?name=HO%C3%80NG+KIM+THANH&background=random', 'teacher', 'active', NULL, '031049720560', NULL, NULL, NULL, 3, 'TOEIC 970, IELTS 7.5', 'Tiếng Anh trẻ em', '2026-08-19 15:14:55', '2026-08-19 15:36:35'),
(18, 'NGUYỄN HẠNH AN THU', 'anthu.nguyen@educentre.vn', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0911111115', 'Ngô Quyền, Hải Phòng', 'Nß╗»', '1994-02-28', 'https://facebook.com/nguynhnhanthu91', 'https://ui-avatars.com/api/?name=NGUY%E1%BB%84N+H%E1%BA%A0NH+AN+THU&background=random', 'teacher', 'active', NULL, '031012886590', NULL, NULL, NULL, 2, 'TEG Level 4, IELTS, British Degree, US & VN Degrees', 'IELTS Writing, Speaking', '2026-08-19 15:14:55', '2026-08-19 15:36:35'),
(19, 'TRẦN THANH LONG', 'thanhlong.tran@educentre.vn', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0911111116', 'Hải An, Hải Phòng', 'Nam', '1989-10-10', 'https://facebook.com/trnthanhlong89', 'https://ui-avatars.com/api/?name=TR%E1%BA%A6N+THANH+LONG&background=random', 'teacher', 'active', NULL, '031071884114', NULL, NULL, NULL, 4, 'IELTS 7.5', 'Listening 8.5', '2026-08-19 15:14:55', '2026-08-19 15:36:35'),
(20, 'TRẦN THỊ KIM ANH', 'kimanh.tran@educentre.vn', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0911111117', 'Kiến An, Hải Phòng', 'Nß╗»', '1996-04-04', 'https://facebook.com/trnthkimanh45', 'https://ui-avatars.com/api/?name=TR%E1%BA%A6N+TH%E1%BB%8A+KIM+ANH&background=random', 'teacher', 'active', NULL, '031010811058', NULL, NULL, NULL, 3, 'TOEIC 920, Pro Cert', 'IELTS Writing, Speaking', '2026-08-19 15:14:55', '2026-08-19 15:36:35'),
(21, 'PHẠM HÙNG NHÂN', 'hungnhan.pham@educentre.vn', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0911111118', 'Dương Kinh, Hải Phòng', 'Nam', '1991-07-07', 'https://facebook.com/phmhngnhn94', 'https://ui-avatars.com/api/?name=PH%E1%BA%A0M+H%C3%99NG+NH%C3%82N&background=random', 'teacher', 'active', NULL, '031099601704', NULL, NULL, NULL, 2, 'IDP Exp, IELTS 7.5', 'Reading 9.0', '2026-08-19 15:14:55', '2026-08-19 15:36:35'),
(22, 'THÀNH CÔNG', 'thanhcong.mr@educentre.vn', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0911111119', 'Đồ Sơn, Hải Phòng', 'Nam', '1990-09-09', 'https://facebook.com/thnhcng20', 'https://ui-avatars.com/api/?name=TH%C3%80NH+C%C3%94NG&background=random', 'teacher', 'active', NULL, '031064330690', NULL, NULL, NULL, 2, 'IDP Exp, IELTS 7.5', 'Reading 8.0, Listening 8.0', '2026-08-19 15:14:55', '2026-08-19 15:36:35'),
(23, 'ANH CHI', 'anhchi.ms@educentre.vn', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0911111120', 'Lê Chân, Hải Phòng', 'Nß╗»', '1995-12-12', 'https://facebook.com/anhchi89', 'https://ui-avatars.com/api/?name=ANH+CHI&background=random', 'teacher', 'active', NULL, '031024568203', NULL, NULL, NULL, 3, 'English Graduate, IELTS 7.5', 'IELTS Reading', '2026-08-19 15:14:55', '2026-08-19 15:36:35'),
(24, 'Lê Minh Đạt', '@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0918858870', 'Lê Chân, Hải Phòng', 'Nam', '2004-04-06', 'https://facebook.com/', 'https://ui-avatars.com/api/?name=L%C3%AA+Minh+%C4%90%E1%BA%A1t&background=random', 'student', 'active', NULL, '031071229956', '0936239847', 'THPT Ngô Quyền', 'Đạt điểm thi THPT', NULL, NULL, NULL, '2026-08-19 15:49:54', NULL),
(26, 'Vu Thi Dung', 'dungthivu0329@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0980271935', 'Hải An, Hải Phòng', 'Nữ', '2005-03-09', 'https://facebook.com/dungthivu0329', 'https://ui-avatars.com/api/?name=Vu+Thi+Dung&background=random', 'student', 'active', NULL, '031047641382', '0965400252', 'Đại học Y Dược Hải Phòng', 'Giao tiếp nâng cao', NULL, NULL, NULL, '2026-08-19 15:50:16', NULL),
(27, 'Ngo Duc Trang', 'trangducngo1949@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0971900089', 'Hồng Bàng, Hải Phòng', 'Nam', '2000-10-18', 'https://facebook.com/trangducngo1949', 'https://ui-avatars.com/api/?name=Ngo+Duc+Trang&background=random', 'student', 'active', NULL, '031050780778', '0916978484', 'THPT Trần Nguyên Hãn', 'Giao tiếp nâng cao', NULL, NULL, NULL, '2026-08-19 15:50:16', NULL),
(28, 'Le Hong Tuan', 'tuanhongle2839@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0983255592', 'Hải An, Hải Phòng', 'Nữ', '2008-01-21', 'https://facebook.com/tuanhongle2839', 'https://ui-avatars.com/api/?name=Le+Hong+Tuan&background=random', 'student', 'active', NULL, '031094983292', '0956447303', 'Đại học Hàng Hải', 'Đạt điểm thi THPT', NULL, NULL, NULL, '2026-08-19 15:50:16', NULL),
(29, 'Vo Duc My', 'myducvo3151@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0918757173', 'Hồng Bàng, Hải Phòng', 'Nam', '2003-11-17', 'https://facebook.com/myducvo3151', 'https://ui-avatars.com/api/?name=Vo+Duc+My&background=random', 'student', 'active', NULL, '031027439745', '0915174203', 'THPT Ngô Quyền', 'Tiếng Anh cho người đi làm', NULL, NULL, NULL, '2026-08-19 15:50:16', NULL),
(30, 'Nguyen Quang Quan', 'quanquangnguyen4137@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0949870359', 'Lê Chân, Hải Phòng', 'Nam', '2005-04-10', 'https://facebook.com/quanquangnguyen4137', 'https://ui-avatars.com/api/?name=Nguyen+Quang+Quan&background=random', 'student', 'active', NULL, '031081221532', '0965422848', 'THPT Thái Phiên', 'Tiếng Anh cho người đi làm', NULL, NULL, NULL, '2026-08-19 15:50:16', NULL),
(31, 'Huynh Thi Hoa', 'hoathihuynh5232@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0948140898', 'Ngô Quyền, Hải Phòng', 'Nữ', '2007-12-21', 'https://facebook.com/hoathihuynh5232', 'https://ui-avatars.com/api/?name=Huynh+Thi+Hoa&background=random', 'student', 'active', NULL, '031059485275', '0985855276', 'THPT Ngô Quyền', 'Giao tiếp nâng cao', NULL, NULL, NULL, '2026-08-19 15:50:16', NULL),
(32, 'Pham Kim Anh', 'anhkimpham6522@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0998229533', 'Hồng Bàng, Hải Phòng', 'Nữ', '2002-05-16', 'https://facebook.com/anhkimpham6522', 'https://ui-avatars.com/api/?name=Pham+Kim+Anh&background=random', 'student', 'active', NULL, '031072186785', '0981455405', 'THPT Trần Nguyên Hãn', 'Đạt IELTS 6.5', NULL, NULL, NULL, '2026-08-19 15:50:16', NULL),
(33, 'Vu Duc Kien', 'kienducvu7217@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0956625388', 'Hải An, Hải Phòng', 'Nam', '2008-04-20', 'https://facebook.com/kienducvu7217', 'https://ui-avatars.com/api/?name=Vu+Duc+Kien&background=random', 'student', 'active', NULL, '031079889152', '0994019252', 'THPT Thái Phiên', 'Tiếng Anh cho người đi làm', NULL, NULL, NULL, '2026-08-19 15:50:16', NULL),
(34, 'Do Thu Tuan', 'tuanthudo8219@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0981050858', 'Đồ Sơn, Hải Phòng', 'Nữ', '2007-11-04', 'https://facebook.com/tuanthudo8219', 'https://ui-avatars.com/api/?name=Do+Thu+Tuan&background=random', 'student', 'active', NULL, '031018511689', '0969942619', 'THPT Trần Nguyên Hãn', 'Tiếng Anh cho người đi làm', NULL, NULL, NULL, '2026-08-19 15:50:16', NULL),
(35, 'Bui Kim Anh', 'anhkimbui9281@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0971479409', 'Đồ Sơn, Hải Phòng', 'Nữ', '2003-04-10', 'https://facebook.com/anhkimbui9281', 'https://ui-avatars.com/api/?name=Bui+Kim+Anh&background=random', 'student', 'active', NULL, '031073411949', '0911229024', 'THPT Trần Nguyên Hãn', 'Giao tiếp nâng cao', NULL, NULL, NULL, '2026-08-19 15:50:16', NULL),
(36, 'Dang Hong Anh', 'anhhongdang10874@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0924406717', 'Hồng Bàng, Hải Phòng', 'Nữ', '2001-06-06', 'https://facebook.com/anhhongdang10874', 'https://ui-avatars.com/api/?name=Dang+Hong+Anh&background=random', 'student', 'active', NULL, '031055088626', '0927898381', 'Đại học Y Dược Hải Phòng', 'Giao tiếp cơ bản', NULL, NULL, NULL, '2026-08-19 15:50:16', NULL),
(37, 'Ly Hong Dat', 'dathongly11795@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0928650532', 'Hải An, Hải Phòng', 'Nữ', '2004-08-23', 'https://facebook.com/dathongly11795', 'https://ui-avatars.com/api/?name=Ly+Hong+Dat&background=random', 'student', 'active', NULL, '031080820067', '0923910990', 'Đại học Hàng Hải', 'Tiếng Anh cho người đi làm', NULL, NULL, NULL, '2026-08-19 15:50:16', NULL),
(38, 'Hoang Phuong Phong', 'phongphuonghoang12419@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0921780140', 'Hải An, Hải Phòng', 'Nữ', '2003-10-22', 'https://facebook.com/phongphuonghoang12419', 'https://ui-avatars.com/api/?name=Hoang+Phuong+Phong&background=random', 'student', 'active', NULL, '031017569413', '0998397599', 'Đại học Hàng Hải', 'Đạt IELTS 6.5', NULL, NULL, NULL, '2026-08-19 15:50:16', NULL),
(39, 'Vu Gia Dung', 'dunggiavu13838@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0970059550', 'Thủy Nguyên, Hải Phòng', 'Nam', '2000-12-14', 'https://facebook.com/dunggiavu13838', 'https://ui-avatars.com/api/?name=Vu+Gia+Dung&background=random', 'student', 'active', NULL, '031065636655', '0924577557', 'THPT Chuyên Trần Phú', 'Giao tiếp cơ bản', NULL, NULL, NULL, '2026-08-19 15:50:16', NULL),
(40, 'Phan Duc Cuong', 'cuongducphan14410@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0926948860', 'Đồ Sơn, Hải Phòng', 'Nam', '2000-05-02', 'https://facebook.com/cuongducphan14410', 'https://ui-avatars.com/api/?name=Phan+Duc+Cuong&background=random', 'student', 'active', NULL, '031076368136', '0912527311', 'THPT Ngô Quyền', 'Đạt IELTS 7.0', NULL, NULL, NULL, '2026-08-19 15:50:16', NULL),
(41, 'Pham Duc Cuong', 'cuongducpham15607@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0964170838', 'Lê Chân, Hải Phòng', 'Nam', '2000-01-07', 'https://facebook.com/cuongducpham15607', 'https://ui-avatars.com/api/?name=Pham+Duc+Cuong&background=random', 'student', 'active', NULL, '031047698989', '0934076948', 'Đại học Hàng Hải', 'Giao tiếp nâng cao', NULL, NULL, NULL, '2026-08-19 15:50:16', NULL),
(42, 'Phan Phuong Uyen', 'uyenphuongphan16499@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0961935257', 'Hải An, Hải Phòng', 'Nữ', '2005-02-17', 'https://facebook.com/uyenphuongphan16499', 'https://ui-avatars.com/api/?name=Phan+Phuong+Uyen&background=random', 'student', 'active', NULL, '031011610121', '0926541591', 'THPT Trần Nguyên Hãn', 'Đạt IELTS 7.0', NULL, NULL, NULL, '2026-08-19 15:50:16', NULL),
(43, 'Tran Thi My', 'mythitran17552@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0950054360', 'Ngô Quyền, Hải Phòng', 'Nữ', '2003-11-21', 'https://facebook.com/mythitran17552', 'https://ui-avatars.com/api/?name=Tran+Thi+My&background=random', 'student', 'active', NULL, '031026483257', '0991287836', 'THPT Chuyên Trần Phú', 'Đạt điểm thi THPT', NULL, NULL, NULL, '2026-08-19 15:50:16', NULL),
(44, 'Tran Minh Phong', 'phongminhtran18777@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0938309839', 'Hồng Bàng, Hải Phòng', 'Nam', '2001-10-18', 'https://facebook.com/phongminhtran18777', 'https://ui-avatars.com/api/?name=Tran+Minh+Phong&background=random', 'student', 'active', NULL, '031090541348', '0998620681', 'Đại học Y Dược Hải Phòng', 'Đạt IELTS 6.5', NULL, NULL, NULL, '2026-08-19 15:50:16', NULL),
(45, 'Dang Mai Quan', 'quanmaidang19336@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0951526112', 'Thủy Nguyên, Hải Phòng', 'Nữ', '2005-02-27', 'https://facebook.com/quanmaidang19336', 'https://ui-avatars.com/api/?name=Dang+Mai+Quan&background=random', 'student', 'active', NULL, '031059019732', '0972902983', 'Đại học Y Dược Hải Phòng', 'Đạt điểm thi THPT', NULL, NULL, NULL, '2026-08-19 15:50:16', NULL),
(46, 'Vu Minh Huong', 'huongminhvu20813@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0929919931', 'Đồ Sơn, Hải Phòng', 'Nam', '2003-05-08', 'https://facebook.com/huongminhvu20813', 'https://ui-avatars.com/api/?name=Vu+Minh+Huong&background=random', 'student', 'active', NULL, '031051806641', '0911120086', 'THPT Ngô Quyền', 'Giao tiếp cơ bản', NULL, NULL, NULL, '2026-08-19 15:50:16', NULL),
(47, 'Tran Quang Uyen', 'uyenquangtran21677@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0942482654', 'Hải An, Hải Phòng', 'Nam', '2004-12-25', 'https://facebook.com/uyenquangtran21677', 'https://ui-avatars.com/api/?name=Tran+Quang+Uyen&background=random', 'student', 'active', NULL, '031093471843', '0947430468', 'THPT Thái Phiên', 'Tiếng Anh cho người đi làm', NULL, NULL, NULL, '2026-08-19 15:50:16', NULL),
(48, 'Dang Hong Cuong', 'cuonghongdang22615@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0911550607', 'Hải An, Hải Phòng', 'Nữ', '2003-12-12', 'https://facebook.com/cuonghongdang22615', 'https://ui-avatars.com/api/?name=Dang+Hong+Cuong&background=random', 'student', 'active', NULL, '031092850627', '0941960385', 'Đại học Hàng Hải', 'Đạt IELTS 7.0', NULL, NULL, NULL, '2026-08-19 15:50:16', NULL),
(49, 'Huynh Cong Linh', 'linhconghuynh23672@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0982559266', 'Hồng Bàng, Hải Phòng', 'Nam', '2006-11-05', 'https://facebook.com/linhconghuynh23672', 'https://ui-avatars.com/api/?name=Huynh+Cong+Linh&background=random', 'student', 'active', NULL, '031060055826', '0965323966', 'THPT Thái Phiên', 'Đạt IELTS 7.0', NULL, NULL, NULL, '2026-08-19 15:50:16', NULL),
(50, 'Dang Ngoc My', 'myngocdang24295@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0913699821', 'Lê Chân, Hải Phòng', 'Nữ', '2010-06-12', 'https://facebook.com/myngocdang24295', 'https://ui-avatars.com/api/?name=Dang+Ngoc+My&background=random', 'student', 'active', NULL, '031082076541', '0930772196', 'THPT Thái Phiên', 'Giao tiếp nâng cao', NULL, NULL, NULL, '2026-08-19 15:50:16', NULL),
(51, 'Le Kim Kien', 'kienkimle25323@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0986050028', 'Ngô Quyền, Hải Phòng', 'Nữ', '2006-07-23', 'https://facebook.com/kienkimle25323', 'https://ui-avatars.com/api/?name=Le+Kim+Kien&background=random', 'student', 'active', NULL, '031098741418', '0941668447', 'Đại học Y Dược Hải Phòng', 'Đạt IELTS 6.5', NULL, NULL, NULL, '2026-08-19 15:50:16', NULL),
(52, 'Hoang Phuong Huong', 'huongphuonghoang26796@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0963269331', 'Hồng Bàng, Hải Phòng', 'Nữ', '2002-01-14', 'https://facebook.com/huongphuonghoang26796', 'https://ui-avatars.com/api/?name=Hoang+Phuong+Huong&background=random', 'student', 'active', NULL, '031036354037', '0987253912', 'THPT Trần Nguyên Hãn', 'Đạt điểm thi THPT', NULL, NULL, NULL, '2026-08-19 15:50:16', NULL),
(53, 'Do Thi Trang', 'trangthido27862@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0976479799', 'Thủy Nguyên, Hải Phòng', 'Nữ', '2005-12-28', 'https://facebook.com/trangthido27862', 'https://ui-avatars.com/api/?name=Do+Thi+Trang&background=random', 'student', 'active', NULL, '031075061609', '0994310126', 'THPT Ngô Quyền', 'Giao tiếp nâng cao', NULL, NULL, NULL, '2026-08-19 15:50:16', NULL),
(54, 'Ly Thi Dat', 'datthily28755@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0997132961', 'Lê Chân, Hải Phòng', 'Nữ', '2003-01-14', 'https://facebook.com/datthily28755', 'https://ui-avatars.com/api/?name=Ly+Thi+Dat&background=random', 'student', 'active', NULL, '031063124414', '0924592661', 'Đại học Hàng Hải', 'Đạt điểm thi THPT', NULL, NULL, NULL, '2026-08-19 15:50:16', NULL),
(55, 'Vu Van Linh', 'linhvanvu29412@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0946160468', 'Đồ Sơn, Hải Phòng', 'Nam', '2003-05-10', 'https://facebook.com/linhvanvu29412', 'https://ui-avatars.com/api/?name=Vu+Van+Linh&background=random', 'student', 'active', NULL, '031081911132', '0937263456', 'THPT Thái Phiên', 'Đạt IELTS 7.0', NULL, NULL, NULL, '2026-08-19 15:50:16', NULL),
(56, 'Hoang Dinh Tuan', 'tuandinhhoang30289@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0971586540', 'Hải An, Hải Phòng', 'Nam', '2004-08-17', 'https://facebook.com/tuandinhhoang30289', 'https://ui-avatars.com/api/?name=Hoang+Dinh+Tuan&background=random', 'student', 'active', NULL, '031069487508', '0910694005', 'Đại học Y Dược Hải Phòng', 'Giao tiếp nâng cao', NULL, NULL, NULL, '2026-08-19 15:50:16', NULL),
(57, 'Do Phuong Nhi', 'nhiphuongdo31605@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0988595678', 'Hồng Bàng, Hải Phòng', 'Nữ', '2010-06-27', 'https://facebook.com/nhiphuongdo31605', 'https://ui-avatars.com/api/?name=Do+Phuong+Nhi&background=random', 'student', 'active', NULL, '031060182327', '0980991775', 'THPT Thái Phiên', 'Đạt IELTS 7.0', NULL, NULL, NULL, '2026-08-19 15:50:16', NULL),
(58, 'Vu Thanh Linh', 'linhthanhvu32884@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0942918045', 'Thủy Nguyên, Hải Phòng', 'Nữ', '2000-03-15', 'https://facebook.com/linhthanhvu32884', 'https://ui-avatars.com/api/?name=Vu+Thanh+Linh&background=random', 'student', 'active', NULL, '031082618580', '0975449586', 'Đại học Hàng Hải', 'Đạt điểm thi THPT', NULL, NULL, NULL, '2026-08-19 15:50:16', NULL),
(59, 'Huynh Lan Trang', 'tranglanhuynh33251@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0999896025', 'Lê Chân, Hải Phòng', 'Nữ', '2001-06-19', 'https://facebook.com/tranglanhuynh33251', 'https://ui-avatars.com/api/?name=Huynh+Lan+Trang&background=random', 'student', 'active', NULL, '031069863355', '0934116154', 'THPT Thái Phiên', 'Giao tiếp cơ bản', NULL, NULL, NULL, '2026-08-19 15:50:16', NULL),
(60, 'Phan Dinh Trang', 'trangdinhphan34658@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0998307663', 'Ngô Quyền, Hải Phòng', 'Nam', '2003-01-28', 'https://facebook.com/trangdinhphan34658', 'https://ui-avatars.com/api/?name=Phan+Dinh+Trang&background=random', 'student', 'active', NULL, '031019092921', '0924627699', 'THPT Thái Phiên', 'Giao tiếp cơ bản', NULL, NULL, NULL, '2026-08-19 15:50:16', NULL),
(61, 'Nguyen Gia Huong', 'huonggianguyen35456@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0964988396', 'Thủy Nguyên, Hải Phòng', 'Nam', '2009-08-26', 'https://facebook.com/huonggianguyen35456', 'https://ui-avatars.com/api/?name=Nguyen+Gia+Huong&background=random', 'student', 'active', NULL, '031088402299', '0925949640', 'Đại học Y Dược Hải Phòng', 'Tiếng Anh cho người đi làm', NULL, NULL, NULL, '2026-08-19 15:50:16', NULL),
(62, 'Hoang Lan Tuan', 'tuanlanhoang36759@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0936671507', 'Lê Chân, Hải Phòng', 'Nữ', '2010-08-15', 'https://facebook.com/tuanlanhoang36759', 'https://ui-avatars.com/api/?name=Hoang+Lan+Tuan&background=random', 'student', 'active', NULL, '031063231040', '0965496023', 'THPT Thái Phiên', 'Giao tiếp nâng cao', NULL, NULL, NULL, '2026-08-19 15:50:16', NULL),
(63, 'Vu Hong Cuong', 'cuonghongvu37918@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0988937734', 'Thủy Nguyên, Hải Phòng', 'Nữ', '2003-03-12', 'https://facebook.com/cuonghongvu37918', 'https://ui-avatars.com/api/?name=Vu+Hong+Cuong&background=random', 'student', 'active', NULL, '031075146646', '0968010668', 'THPT Thái Phiên', 'Giao tiếp nâng cao', NULL, NULL, NULL, '2026-08-19 15:50:16', NULL),
(64, 'Phan Van Uyen', 'uyenvanphan38460@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0923386701', 'Hồng Bàng, Hải Phòng', 'Nam', '2002-10-28', 'https://facebook.com/uyenvanphan38460', 'https://ui-avatars.com/api/?name=Phan+Van+Uyen&background=random', 'student', 'active', NULL, '031067044015', '0966718106', 'Đại học Hàng Hải', 'Tiếng Anh cho người đi làm', NULL, NULL, NULL, '2026-08-19 15:50:16', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `writing_submissions`
--

CREATE TABLE `writing_submissions` (
  `id` int(10) UNSIGNED NOT NULL,
  `attempt_id` int(10) UNSIGNED NOT NULL,
  `question_id` int(10) UNSIGNED NOT NULL,
  `answer_text` longtext NOT NULL,
  `word_count` smallint(6) NOT NULL DEFAULT 0,
  `score` decimal(4,2) DEFAULT NULL,
  `feedback` text DEFAULT NULL,
  `graded_at` datetime DEFAULT NULL,
  `submitted_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `writing_submissions`
--

INSERT INTO `writing_submissions` (`id`, `attempt_id`, `question_id`, `answer_text`, `word_count`, `score`, `feedback`, `graded_at`, `submitted_at`) VALUES
(1, 1, 1, 'Trả lời viết 1', 10, 10.00, 'Tốt', '2026-05-21 15:00:00', '2026-05-21 10:00:00'),
(2, 2, 1, 'Trả lời viết 2', 10, 8.00, 'Khá', '2026-05-23 15:00:00', '2026-05-23 10:00:00'),
(3, 3, 1, 'Trả lời viết 3', 10, 9.00, 'Rất tốt', '2026-05-25 15:00:00', '2026-05-25 10:00:00'),
(4, 4, 1, 'Trả lời viết 1 của Student1', 10, 8.50, 'Khá', '2026-05-21 15:00:00', '2026-05-21 10:00:00'),
(5, 5, 1, 'Trả lời viết 1 của Student2', 10, 9.00, 'Tốt', '2026-05-21 15:00:00', '2026-05-21 10:00:00');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `assignments`
--
ALTER TABLE `assignments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `class_id` (`class_id`),
  ADD KEY `teacher_id` (`teacher_id`);

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_attendance` (`class_id`,`student_id`,`date`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `attendances`
--
ALTER TABLE `attendances`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_attendance` (`lesson_id`,`student_id`),
  ADD KEY `idx_class_lesson` (`class_id`,`lesson_id`),
  ADD KEY `idx_student` (`student_id`);

--
-- Indexes for table `classes`
--
ALTER TABLE `classes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `teacher_id` (`teacher_id`),
  ADD KEY `idx_course_id` (`course_id`);

--
-- Indexes for table `class_sessions`
--
ALTER TABLE `class_sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `class_id` (`class_id`);

--
-- Indexes for table `contracts`
--
ALTER TABLE `contracts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_teacher_id` (`teacher_id`);

--
-- Indexes for table `documents`
--
ALTER TABLE `documents`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `fk_doc_user` (`created_by`);

--
-- Indexes for table `enrollments`
--
ALTER TABLE `enrollments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_student_class` (`student_id`,`class_id`),
  ADD KEY `course_id` (`course_id`),
  ADD KEY `class_id` (`class_id`);

--
-- Indexes for table `grades`
--
ALTER TABLE `grades`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_grade` (`student_id`,`class_id`),
  ADD KEY `class_id` (`class_id`);

--
-- Indexes for table `lessons`
--
ALTER TABLE `lessons`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_course_order` (`course_id`,`order_num`),
  ADD KEY `idx_class_id` (`class_id`);

--
-- Indexes for table `materials`
--
ALTER TABLE `materials`
  ADD PRIMARY KEY (`id`),
  ADD KEY `materials_ibfk_class` (`class_id`);

--
-- Indexes for table `news`
--
ALTER TABLE `news`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `quizzes`
--
ALTER TABLE `quizzes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_class` (`class_id`);

--
-- Indexes for table `quiz_attempts`
--
ALTER TABLE `quiz_attempts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_quiz_student` (`quiz_id`,`student_id`),
  ADD KEY `quiz_attempts_ibfk_2` (`student_id`);

--
-- Indexes for table `quiz_attempt_answers`
--
ALTER TABLE `quiz_attempt_answers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_attempt_question` (`attempt_id`,`question_id`),
  ADD KEY `question_id` (`question_id`),
  ADD KEY `selected_option_id` (`selected_option_id`);

--
-- Indexes for table `quiz_classes`
--
ALTER TABLE `quiz_classes`
  ADD PRIMARY KEY (`quiz_id`,`class_id`),
  ADD KEY `fk_quiz_classes_class` (`class_id`);

--
-- Indexes for table `quiz_options`
--
ALTER TABLE `quiz_options`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_question` (`question_id`);

--
-- Indexes for table `quiz_questions`
--
ALTER TABLE `quiz_questions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_quiz` (`quiz_id`),
  ADD KEY `idx_section` (`section_id`);

--
-- Indexes for table `quiz_sections`
--
ALTER TABLE `quiz_sections`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_quiz` (`quiz_id`);

--
-- Indexes for table `submissions`
--
ALTER TABLE `submissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_student_assignment` (`student_id`,`assignment_id`),
  ADD KEY `assignment_id` (`assignment_id`);

--
-- Indexes for table `support_requests`
--
ALTER TABLE `support_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_support_user` (`user_id`),
  ADD KEY `idx_support_status` (`status`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_role` (`role`),
  ADD KEY `idx_status` (`status`);

--
-- Indexes for table `writing_submissions`
--
ALTER TABLE `writing_submissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_writing_attempt_question` (`attempt_id`,`question_id`),
  ADD KEY `question_id` (`question_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `assignments`
--
ALTER TABLE `assignments`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `attendance`
--
ALTER TABLE `attendance`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `attendances`
--
ALTER TABLE `attendances`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `classes`
--
ALTER TABLE `classes`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `class_sessions`
--
ALTER TABLE `class_sessions`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `contracts`
--
ALTER TABLE `contracts`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=63;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `documents`
--
ALTER TABLE `documents`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `enrollments`
--
ALTER TABLE `enrollments`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=88;

--
-- AUTO_INCREMENT for table `grades`
--
ALTER TABLE `grades`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `lessons`
--
ALTER TABLE `lessons`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `materials`
--
ALTER TABLE `materials`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `news`
--
ALTER TABLE `news`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `quizzes`
--
ALTER TABLE `quizzes`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `quiz_attempts`
--
ALTER TABLE `quiz_attempts`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `quiz_attempt_answers`
--
ALTER TABLE `quiz_attempt_answers`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `quiz_options`
--
ALTER TABLE `quiz_options`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `quiz_questions`
--
ALTER TABLE `quiz_questions`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `quiz_sections`
--
ALTER TABLE `quiz_sections`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `submissions`
--
ALTER TABLE `submissions`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `support_requests`
--
ALTER TABLE `support_requests`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=65;

--
-- AUTO_INCREMENT for table `writing_submissions`
--
ALTER TABLE `writing_submissions`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `assignments`
--
ALTER TABLE `assignments`
  ADD CONSTRAINT `assignments_ibfk_1` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `assignments_ibfk_2` FOREIGN KEY (`teacher_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `attendance`
--
ALTER TABLE `attendance`
  ADD CONSTRAINT `attendance_ibfk_1` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `attendance_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `attendances`
--
ALTER TABLE `attendances`
  ADD CONSTRAINT `attendances_ibfk_1` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `attendances_ibfk_2` FOREIGN KEY (`lesson_id`) REFERENCES `lessons` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `attendances_ibfk_3` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `classes`
--
ALTER TABLE `classes`
  ADD CONSTRAINT `classes_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `classes_ibfk_2` FOREIGN KEY (`teacher_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `class_sessions`
--
ALTER TABLE `class_sessions`
  ADD CONSTRAINT `class_sessions_ibfk_1` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `courses`
--
ALTER TABLE `courses`
  ADD CONSTRAINT `courses_ibfk_1` FOREIGN KEY (`teacher_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `documents`
--
ALTER TABLE `documents`
  ADD CONSTRAINT `fk_doc_user` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `enrollments`
--
ALTER TABLE `enrollments`
  ADD CONSTRAINT `enrollments_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `enrollments_ibfk_2` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `enrollments_ibfk_3` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `grades`
--
ALTER TABLE `grades`
  ADD CONSTRAINT `grades_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `grades_ibfk_2` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `lessons`
--
ALTER TABLE `lessons`
  ADD CONSTRAINT `fk_lessons_class` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `lessons_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `materials`
--
ALTER TABLE `materials`
  ADD CONSTRAINT `materials_ibfk_class` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `quizzes`
--
ALTER TABLE `quizzes`
  ADD CONSTRAINT `quizzes_ibfk_1` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `quiz_attempts`
--
ALTER TABLE `quiz_attempts`
  ADD CONSTRAINT `quiz_attempts_ibfk_1` FOREIGN KEY (`quiz_id`) REFERENCES `quizzes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `quiz_attempts_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `quiz_attempt_answers`
--
ALTER TABLE `quiz_attempt_answers`
  ADD CONSTRAINT `quiz_attempt_answers_ibfk_1` FOREIGN KEY (`attempt_id`) REFERENCES `quiz_attempts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `quiz_attempt_answers_ibfk_2` FOREIGN KEY (`question_id`) REFERENCES `quiz_questions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `quiz_attempt_answers_ibfk_3` FOREIGN KEY (`selected_option_id`) REFERENCES `quiz_options` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `quiz_classes`
--
ALTER TABLE `quiz_classes`
  ADD CONSTRAINT `fk_quiz_classes_class` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_quiz_classes_quiz` FOREIGN KEY (`quiz_id`) REFERENCES `quizzes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `quiz_options`
--
ALTER TABLE `quiz_options`
  ADD CONSTRAINT `quiz_options_ibfk_1` FOREIGN KEY (`question_id`) REFERENCES `quiz_questions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `quiz_questions`
--
ALTER TABLE `quiz_questions`
  ADD CONSTRAINT `quiz_questions_ibfk_1` FOREIGN KEY (`quiz_id`) REFERENCES `quizzes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `quiz_questions_ibfk_sec` FOREIGN KEY (`section_id`) REFERENCES `quiz_sections` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `quiz_sections`
--
ALTER TABLE `quiz_sections`
  ADD CONSTRAINT `quiz_sections_ibfk_1` FOREIGN KEY (`quiz_id`) REFERENCES `quizzes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `submissions`
--
ALTER TABLE `submissions`
  ADD CONSTRAINT `submissions_ibfk_1` FOREIGN KEY (`assignment_id`) REFERENCES `assignments` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `submissions_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `support_requests`
--
ALTER TABLE `support_requests`
  ADD CONSTRAINT `support_requests_user_fk` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `writing_submissions`
--
ALTER TABLE `writing_submissions`
  ADD CONSTRAINT `writing_submissions_ibfk_1` FOREIGN KEY (`attempt_id`) REFERENCES `quiz_attempts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `writing_submissions_ibfk_2` FOREIGN KEY (`question_id`) REFERENCES `quiz_questions` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
