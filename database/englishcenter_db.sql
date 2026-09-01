-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 01, 2026 at 02:13 PM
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
-- Table structure for table `assessment_reports`
--

CREATE TABLE `assessment_reports` (
  `id` int(10) UNSIGNED NOT NULL,
  `student_id` int(10) UNSIGNED NOT NULL,
  `class_id` int(10) UNSIGNED NOT NULL,
  `level` varchar(100) DEFAULT NULL,
  `teacher_name` varchar(255) DEFAULT NULL,
  `examiner_name` varchar(255) DEFAULT NULL,
  `listening_score` varchar(50) DEFAULT NULL,
  `listening_ielts` varchar(20) DEFAULT NULL,
  `listening_comment` text DEFAULT NULL,
  `reading_score` varchar(50) DEFAULT NULL,
  `reading_ielts` varchar(20) DEFAULT NULL,
  `reading_comment` text DEFAULT NULL,
  `speaking_score` varchar(50) DEFAULT NULL,
  `speaking_ielts` varchar(20) DEFAULT NULL,
  `speaking_comment` text DEFAULT NULL,
  `writing_score` varchar(50) DEFAULT NULL,
  `writing_ielts` varchar(20) DEFAULT NULL,
  `writing_comment` text DEFAULT NULL,
  `listening_link` varchar(500) DEFAULT NULL,
  `reading_link` varchar(500) DEFAULT NULL,
  `speaking_link` varchar(500) DEFAULT NULL,
  `writing_link` varchar(500) DEFAULT NULL,
  `listening_strength` text DEFAULT NULL,
  `reading_strength` text DEFAULT NULL,
  `speaking_strength` text DEFAULT NULL,
  `writing_strength` text DEFAULT NULL,
  `listening_weakness` text DEFAULT NULL,
  `reading_weakness` text DEFAULT NULL,
  `speaking_weakness` text DEFAULT NULL,
  `writing_weakness` text DEFAULT NULL,
  `listening_improve` text DEFAULT NULL,
  `reading_improve` text DEFAULT NULL,
  `speaking_improve` text DEFAULT NULL,
  `writing_improve` text DEFAULT NULL,
  `overall_band` varchar(20) DEFAULT NULL,
  `rating_result` varchar(20) DEFAULT 'Pass',
  `report_date` date DEFAULT NULL,
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `speaking_details` text DEFAULT NULL,
  `writing_task1_details` text DEFAULT NULL,
  `writing_task2_details` text DEFAULT NULL,
  `overall_strength` text DEFAULT NULL,
  `overall_weakness` text DEFAULT NULL,
  `overall_improve` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `assessment_reports`
--

INSERT INTO `assessment_reports` (`id`, `student_id`, `class_id`, `level`, `teacher_name`, `examiner_name`, `listening_score`, `listening_ielts`, `listening_comment`, `reading_score`, `reading_ielts`, `reading_comment`, `speaking_score`, `speaking_ielts`, `speaking_comment`, `writing_score`, `writing_ielts`, `writing_comment`, `listening_link`, `reading_link`, `speaking_link`, `writing_link`, `listening_strength`, `reading_strength`, `speaking_strength`, `writing_strength`, `listening_weakness`, `reading_weakness`, `speaking_weakness`, `writing_weakness`, `listening_improve`, `reading_improve`, `speaking_improve`, `writing_improve`, `overall_band`, `rating_result`, `report_date`, `created_by`, `created_at`, `speaking_details`, `writing_task1_details`, `writing_task2_details`, `overall_strength`, `overall_weakness`, `overall_improve`) VALUES
(1, 3, 12, '', '', 'Quản Trị Viên', '20/40', '5.0', 'Tạm ổn', '25/40', '5.5', 'Tốt', '6.0', '6.0', 'tốt', '5.5', '5.5', 'Ổn', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '5.5', 'Pass', '2026-08-29', 1, '2026-08-29 08:48:42', '{\"fluency\":{\"score\":\"5\",\"comment\":\"\"},\"lexical\":{\"score\":\"5\",\"comment\":\"\"},\"grammar\":{\"score\":\"5\",\"comment\":\"\"},\"pronunciation\":{\"score\":\"5\",\"comment\":\"\"}}', '{\"achievement\":{\"score\":\"7\",\"comment\":\"\"},\"coherence\":{\"score\":\"6\",\"comment\":\"\"},\"lexical\":{\"score\":\"4\",\"comment\":\"cải thiện thêm\"},\"grammar\":{\"score\":\"4\",\"comment\":\"cải thiện thêm\"}}', '{\"response\":{\"score\":\"5\",\"comment\":\"cải thiện thêm\"},\"coherence\":{\"score\":\"5\",\"comment\":\"cải thiện thêm\"},\"lexical\":{\"score\":\"5\",\"comment\":\"cải thiện thêm\"},\"grammar\":{\"score\":\"5\",\"comment\":\"cải thiện thêm\"}}', '1', '1', '1');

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
  `is_completed` tinyint(1) NOT NULL DEFAULT 0 COMMENT '0=Chưa xong, 1=Đã xong',
  `recorded_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `attendances`
--

INSERT INTO `attendances` (`id`, `class_id`, `lesson_id`, `student_id`, `status`, `note`, `is_completed`, `recorded_at`) VALUES
(183, 10, 100, 4, 'present', 'On time', 1, '2026-08-25 18:39:38'),
(184, 10, 100, 5, 'present', 'On time', 1, '2026-08-25 18:39:38'),
(185, 10, 100, 32, 'present', 'On time', 1, '2026-08-25 18:39:38'),
(186, 10, 100, 45, 'late', '15 mins late', 1, '2026-08-25 18:39:38'),
(187, 10, 101, 4, 'present', '', 1, '2026-08-25 18:39:38'),
(188, 10, 101, 5, 'present', '', 1, '2026-08-25 18:39:38'),
(189, 10, 101, 32, 'present', '', 1, '2026-08-25 18:39:38'),
(190, 10, 101, 45, 'present', '', 1, '2026-08-25 18:39:38'),
(191, 10, 102, 4, 'present', '', 1, '2026-08-25 18:39:38'),
(192, 10, 102, 5, 'late', 'Bus delayed', 1, '2026-08-25 18:39:38'),
(193, 10, 102, 32, 'present', '', 1, '2026-08-25 18:39:38'),
(194, 10, 102, 45, 'absent', 'Excused medical leave', 1, '2026-08-25 18:39:38'),
(213, 14, 140, 64, 'present', '', 1, '2026-08-25 18:39:38'),
(214, 14, 140, 7, 'present', '', 1, '2026-08-25 18:39:38'),
(215, 14, 140, 12, 'present', '', 1, '2026-08-25 18:39:38'),
(216, 14, 140, 34, 'present', '', 1, '2026-08-25 18:39:38'),
(217, 14, 140, 42, 'present', '', 1, '2026-08-25 18:39:38'),
(218, 14, 141, 64, 'present', '', 1, '2026-08-25 18:39:38'),
(219, 14, 141, 7, 'present', '', 1, '2026-08-25 18:39:38'),
(220, 14, 141, 12, 'present', '', 1, '2026-08-25 18:39:38'),
(221, 14, 141, 34, 'present', '', 1, '2026-08-25 18:39:38'),
(222, 14, 141, 42, 'present', '', 1, '2026-08-25 18:39:38'),
(223, 14, 142, 64, 'present', '', 1, '2026-08-25 18:39:38'),
(224, 14, 142, 7, 'present', '', 1, '2026-08-25 18:39:38'),
(225, 14, 142, 12, 'present', '', 1, '2026-08-25 18:39:38'),
(226, 14, 142, 34, 'absent', '', 1, '2026-08-25 18:39:38'),
(227, 14, 142, 42, 'present', '', 1, '2026-08-25 18:39:38'),
(236, 12, 398, 3, 'late', '', 0, '2026-09-01 14:04:14'),
(237, 12, 398, 8, 'present', '', 0, '2026-09-01 14:04:14'),
(238, 12, 398, 11, 'late', '', 0, '2026-09-01 14:04:14'),
(239, 12, 398, 33, 'present', '', 0, '2026-09-01 14:04:14'),
(240, 12, 398, 38, 'present', '', 0, '2026-09-01 14:04:14'),
(241, 12, 398, 43, 'present', '', 0, '2026-09-01 14:04:14'),
(242, 12, 398, 49, 'present', '', 0, '2026-09-01 14:04:14'),
(243, 12, 398, 24, 'absent', '', 0, '2026-09-01 14:04:14');

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `user_name` varchar(150) DEFAULT NULL,
  `user_role` varchar(50) DEFAULT NULL,
  `action` varchar(50) NOT NULL COMMENT 'LOGIN, LOGOUT, CREATE, UPDATE, DELETE, GRADE, EXPORT, SUBMIT',
  `module` varchar(50) NOT NULL COMMENT 'auth, users, contracts, assessments, assignments, classes',
  `description` text NOT NULL,
  `target_type` varchar(100) DEFAULT NULL,
  `target_id` varchar(100) DEFAULT NULL,
  `old_data` longtext DEFAULT NULL,
  `new_data` longtext DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `device` varchar(100) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `audit_logs`
--

INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `user_role`, `action`, `module`, `description`, `target_type`, `target_id`, `old_data`, `new_data`, `ip_address`, `user_agent`, `device`, `created_at`) VALUES
(1, NULL, NULL, NULL, 'SYSTEM_TEST', 'test', 'Test audit log system verification', 'system', '1', '{\"test\":1}', '{\"test\":2}', '127.0.0.1', NULL, NULL, '2026-09-01 14:00:16'),
(2, NULL, NULL, NULL, 'SYSTEM_TEST', 'test', 'Test audit log system verification', 'system', '1', '{\"test\":1}', '{\"test\":2}', '127.0.0.1', NULL, NULL, '2026-09-01 14:00:58'),
(3, NULL, NULL, NULL, 'SYSTEM_TEST', 'test', 'Test audit log system verification', 'system', '1', '{\"test\":1}', '{\"test\":2}', '127.0.0.1', NULL, NULL, '2026-09-01 14:01:20'),
(4, 65, 'Quan Ly Trung Tam', 'manager', 'LOGOUT', 'auth', 'Đăng xuất tài khoản: Quan Ly Trung Tam (manager@educentre.vn)', 'users', '65', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', NULL, '2026-09-01 14:03:19'),
(5, 1, 'Quản Trị Viên', 'admin', 'LOGIN', 'auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'users', '1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', NULL, '2026-09-01 14:03:22'),
(6, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'auth', 'Đăng xuất tài khoản: Quản Trị Viên (admin@educentre.vn)', 'users', '1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', NULL, '2026-09-01 14:03:43'),
(7, 2, 'Giảng Viên', 'teacher', 'LOGIN', 'auth', 'Đăng nhập thành công: Giảng Viên (teacher@educentre.vn)', 'users', '2', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', NULL, '2026-09-01 14:03:47'),
(8, 2, 'Giảng Viên', 'teacher', 'LOGOUT', 'auth', 'Đăng xuất tài khoản: Giảng Viên (teacher@educentre.vn)', 'users', '2', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', NULL, '2026-09-01 14:04:18'),
(9, 65, 'Quan Ly Trung Tam', 'manager', 'LOGIN', 'auth', 'Đăng nhập thành công: Quan Ly Trung Tam (manager@educentre.vn)', 'users', '65', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', NULL, '2026-09-01 14:04:21'),
(10, 65, 'Quan Ly Trung Tam', 'manager', 'LOGOUT', 'auth', 'Đăng xuất tài khoản: Quan Ly Trung Tam (manager@educentre.vn)', 'users', '65', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', NULL, '2026-09-01 14:05:02'),
(11, 1, 'Quản Trị Viên', 'admin', 'LOGIN', 'auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'users', '1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', NULL, '2026-09-01 14:05:05'),
(12, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'auth', 'Đăng xuất tài khoản: Quản Trị Viên (admin@educentre.vn)', 'users', '1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', NULL, '2026-09-01 14:07:23'),
(13, 2, 'Giảng Viên', 'teacher', 'LOGIN', 'auth', 'Đăng nhập thành công: Giảng Viên (teacher@educentre.vn)', 'users', '2', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', NULL, '2026-09-01 14:07:25'),
(14, 1, 'Administrator', 'admin', 'TEST_INIT', 'System', 'Khởi tạo thử nghiệm hệ thống Audit Log', 'System', '1', '{\"status\":\"inactive\"}', '{\"status\":\"active\"}', '127.0.0.1', '', 'Không xác định', '2026-09-01 14:19:54'),
(15, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 14:20:13'),
(16, 65, 'Quan Ly Trung Tam', 'manager', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, '{\"role\":\"manager\",\"email\":\"manager@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 14:20:15'),
(17, 65, 'Quan Ly Trung Tam', 'manager', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":2,\"late_recorded_count\":7}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 14:24:40'),
(18, 65, 'Quan Ly Trung Tam', 'manager', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 14:24:43'),
(19, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 14:24:46'),
(20, 1, 'Administrator', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Administrator (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\"}', '127.0.0.1', '', 'Không xác định', '2026-09-01 14:26:25'),
(21, 1, 'Administrator', 'admin', 'USER_CREATE', 'User', 'Tạo tài khoản học viên mới: Nguyễn Văn An', 'User', '101', NULL, '{\"full_name\":\"Nguyễn Văn An\",\"role\":\"student\",\"status\":\"active\"}', '127.0.0.1', '', 'Không xác định', '2026-09-01 14:26:25'),
(22, 65, 'Quan Ly Trung Tam', 'manager', 'SUPPORT_APPROVE', 'Support', 'Quản lý (Manager) phê duyệt đơn xin bảo lưu học tập #45', 'SupportRequest', '45', '{\"status\":\"pending_approval\"}', '{\"status\":\"approved\"}', '127.0.0.1', '', 'Không xác định', '2026-09-01 14:26:25'),
(23, 2, 'Giảng Viên', 'teacher', 'ATTENDANCE_UPDATE', 'Attendance', 'Sửa kết quả điểm danh lớp IELTS-01, buổi \"Lesson 5\": Có mặt 18, Vắng 2, Trễ 1', 'Class', '12', '{\"student_45\":\"absent\"}', '{\"student_45\":\"present\"}', '127.0.0.1', '', 'Không xác định', '2026-09-01 14:26:25'),
(24, 2, 'Giảng Viên', 'teacher', 'WRITING_GRADE', 'Grade', 'Chấm bài viết Writing Task 2 cho học viên Trần Thị B: Điểm 7.5/9', 'WritingSubmission', '88', NULL, '{\"score\":7.5,\"feedback\":\"Bài viết tốt, luận điểm rõ ràng.\"}', '127.0.0.1', '', 'Không xác định', '2026-09-01 14:26:25'),
(25, 10, 'Nguyễn Học Viên', 'student', 'QUIZ_SUBMIT', 'Quiz', 'Học viên hoàn thành bài kiểm tra Reading Test 1: Điểm 8.5/10 (34/40 câu đúng)', 'QuizAttempt', '230', NULL, '{\"score\":8.5,\"correct\":34,\"total\":40}', '127.0.0.1', '', 'Không xác định', '2026-09-01 14:26:25'),
(26, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 14:30:14'),
(27, 65, 'Quan Ly Trung Tam', 'manager', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, '{\"role\":\"manager\",\"email\":\"manager@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 14:30:17'),
(28, 65, 'Quan Ly Trung Tam', 'manager', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 14:33:09'),
(29, 65, 'Quan Ly Trung Tam', 'manager', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, '{\"role\":\"manager\",\"email\":\"manager@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 14:33:13'),
(30, 65, 'Quan Ly Trung Tam', 'manager', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 14:34:10'),
(31, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 14:34:12'),
(32, 1, 'Quản Trị Viên', 'admin', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":2,\"late_recorded_count\":7}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 14:40:27'),
(33, 1, 'Quản Trị Viên', 'admin', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":3,\"late_recorded_count\":7}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 15:05:06'),
(34, 1, 'Quản Trị Viên', 'admin', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":3,\"late_recorded_count\":7}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 15:05:07'),
(35, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 15:05:09'),
(36, 3, 'Học Viên', 'student', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Học Viên (student@educentre.vn)', 'User', '3', NULL, '{\"role\":\"student\",\"email\":\"student@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 15:05:17'),
(37, 3, 'Học Viên', 'student', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Học Viên (student@educentre.vn)', 'User', '3', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 15:21:24'),
(38, 65, 'Quan Ly Trung Tam', 'manager', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, '{\"role\":\"manager\",\"email\":\"manager@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 15:21:26'),
(39, 65, 'Quan Ly Trung Tam', 'manager', 'VIEW_PROFILE', 'Profile', 'Xem trang thông tin cá nhân: Quan Ly Trung Tam', 'User', '65', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 15:22:16'),
(40, 65, 'Quan Ly Trung Tam', 'manager', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":3,\"late_recorded_count\":7}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 15:22:21'),
(41, 65, 'Quan Ly Trung Tam', 'manager', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 15:22:23'),
(42, 65, 'Quan Ly Trung Tam', 'manager', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":3,\"late_recorded_count\":7}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 15:22:26'),
(43, 65, 'Quan Ly Trung Tam', 'manager', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 15:22:26'),
(44, 65, 'Quan Ly Trung Tam', 'manager', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":3,\"late_recorded_count\":7}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 15:22:31'),
(45, 65, 'Quan Ly Trung Tam', 'manager', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 15:22:33'),
(46, 65, 'Quan Ly Trung Tam', 'manager', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 15:27:30'),
(47, 65, 'Quan Ly Trung Tam', 'manager', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 15:27:32'),
(48, 65, 'Quan Ly Trung Tam', 'manager', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, '{\"role\":\"manager\",\"email\":\"manager@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 15:27:38'),
(49, 65, 'Quan Ly Trung Tam', 'manager', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, '{\"role\":\"manager\",\"email\":\"manager@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 15:27:42'),
(50, 65, 'Quan Ly Trung Tam', 'manager', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 15:40:08'),
(51, 65, 'Quan Ly Trung Tam', 'manager', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 15:41:51'),
(52, 65, 'Quan Ly Trung Tam', 'manager', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, '{\"role\":\"manager\",\"email\":\"manager@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 15:41:53'),
(53, 65, 'Quan Ly Trung Tam', 'manager', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 15:42:38'),
(54, 65, 'Quan Ly Trung Tam', 'manager', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":3,\"late_recorded_count\":7}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 15:42:50'),
(55, 65, 'Quan Ly Trung Tam', 'manager', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 15:51:25'),
(56, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 15:51:28'),
(57, 1, 'Quản Trị Viên', 'admin', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 15:55:35'),
(58, 1, 'Quản Trị Viên', 'admin', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":3,\"late_recorded_count\":7}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 15:55:56'),
(59, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 15:56:04'),
(60, 65, 'Quan Ly Trung Tam', 'manager', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, '{\"role\":\"manager\",\"email\":\"manager@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 15:56:06'),
(61, 65, 'Quan Ly Trung Tam', 'manager', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 15:56:43'),
(62, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 15:56:45'),
(63, 1, 'Quản Trị Viên', 'admin', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 15:56:56'),
(64, 1, 'Quản Trị Viên', 'admin', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":3,\"late_recorded_count\":7}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 15:57:50'),
(65, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 15:58:27'),
(66, 3, 'Học Viên', 'student', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Học Viên (student@educentre.vn)', 'User', '3', NULL, '{\"role\":\"student\",\"email\":\"student@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 15:58:30'),
(67, 3, 'Học Viên', 'student', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Học Viên (student@educentre.vn)', 'User', '3', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 15:58:42'),
(68, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 15:58:44'),
(69, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 15:58:49'),
(70, 65, 'Quan Ly Trung Tam', 'manager', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, '{\"role\":\"manager\",\"email\":\"manager@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 15:58:53'),
(71, 65, 'Quan Ly Trung Tam', 'manager', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, '{\"role\":\"manager\",\"email\":\"manager@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 15:59:02'),
(72, 65, 'Quan Ly Trung Tam', 'manager', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, '{\"role\":\"manager\",\"email\":\"manager@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 16:03:07'),
(73, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 16:03:32'),
(74, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 16:03:32'),
(75, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 16:04:15'),
(76, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 16:04:23'),
(77, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 16:04:45'),
(78, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"today\",\"start_date\":\"2026-09-01 00:00:00\",\"end_date\":\"2026-09-01 23:59:59\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 16:04:51'),
(79, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 16:04:58'),
(80, 1, 'Quản Trị Viên', 'admin', 'SUPPORT_PROCESS_START', 'Support', 'Quản trị viên tiếp nhận xử lý yêu cầu #103 - Tiêu đề: Báo lỗi', 'SupportRequest', '103', '{\"status\":\"sent\"}', '{\"status\":\"in_progress\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 16:06:11'),
(81, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 16:06:24'),
(82, 65, 'Quan Ly Trung Tam', 'manager', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, '{\"role\":\"manager\",\"email\":\"manager@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 16:06:26'),
(83, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 16:06:26'),
(84, 65, 'Quan Ly Trung Tam', 'manager', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 16:06:46'),
(85, 65, 'Quan Ly Trung Tam', 'manager', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":3,\"late_recorded_count\":7}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 16:06:47'),
(86, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 16:08:19'),
(87, 65, 'Quan Ly Trung Tam', 'manager', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 16:08:21'),
(88, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 16:08:24'),
(89, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 16:08:24'),
(90, 1, 'Quản Trị Viên', 'admin', 'ENROLLMENT_UPDATE', 'Enrollment', 'Cập nhật thông tin đăng ký học #78 (Học viên ID: 59)', 'Enrollment', '78', '{\"course_id\":10,\"class_id\":null}', '{\"course_id\":5,\"class_id\":12}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 16:09:16'),
(91, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 16:12:21'),
(92, 2, 'Giảng Viên', 'teacher', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, '{\"role\":\"teacher\",\"email\":\"teacher@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 16:12:25'),
(93, 2, 'Giảng Viên', 'teacher', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 16:17:51'),
(94, 2, 'Giảng Viên', 'teacher', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, '{\"role\":\"teacher\",\"email\":\"teacher@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 16:18:01'),
(95, 2, 'Giảng Viên', 'teacher', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 16:18:03'),
(96, 2, 'Giảng Viên', 'teacher', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, '{\"role\":\"teacher\",\"email\":\"teacher@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 16:22:27'),
(97, 2, 'Giảng Viên', 'teacher', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 16:24:42'),
(98, 3, 'Học Viên', 'student', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Học Viên (student@educentre.vn)', 'User', '3', NULL, '{\"role\":\"student\",\"email\":\"student@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 16:24:46'),
(99, 3, 'Học Viên', 'student', 'GRADE_VIEW', 'Grade', 'Học viên xem bảng kết quả học tập & chuyên cần (Điểm TB: 0.3, Chuyên cần: 0%)', 'Grade', '3', NULL, '{\"avg_score\":0.3,\"attendance_pct\":0,\"total_grades\":1}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 16:28:21'),
(100, 3, 'Học Viên', 'student', 'VIEW_PROFILE', 'Profile', 'Xem trang thông tin cá nhân: Học Viên', 'User', '3', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 16:31:48'),
(101, 3, 'Học Viên', 'student', 'VIEW_PROFILE', 'Profile', 'Xem trang thông tin cá nhân: Học Viên', 'User', '3', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 16:32:15'),
(102, 3, 'Học Viên', 'student', 'GRADE_VIEW', 'Grade', 'Học viên xem bảng kết quả học tập & chuyên cần (Điểm TB: 0.3, Chuyên cần: 0%)', 'Grade', '3', NULL, '{\"avg_score\":0.3,\"attendance_pct\":0,\"total_grades\":1}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 16:32:28'),
(103, 3, 'Học Viên', 'student', 'GRADE_VIEW', 'Grade', 'Học viên xem bảng kết quả học tập & chuyên cần (Điểm TB: 0.3, Chuyên cần: 0%)', 'Grade', '3', NULL, '{\"avg_score\":0.3,\"attendance_pct\":0,\"total_grades\":1}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 16:33:32'),
(104, 3, 'Học Viên', 'student', 'GRADE_VIEW', 'Grade', 'Học viên xem bảng kết quả học tập & chuyên cần (Điểm TB: 0.3, Chuyên cần: 0%)', 'Grade', '3', NULL, '{\"avg_score\":0.3,\"attendance_pct\":0,\"total_grades\":1}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 16:34:48'),
(105, 3, 'Học Viên', 'student', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Học Viên (student@educentre.vn)', 'User', '3', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 16:47:23'),
(106, 3, 'Học Viên', 'student', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Học Viên (student@educentre.vn)', 'User', '3', NULL, '{\"role\":\"student\",\"email\":\"student@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 16:47:29'),
(107, 3, 'Học Viên', 'student', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Học Viên (student@educentre.vn)', 'User', '3', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 16:47:32'),
(108, 2, 'Giảng Viên', 'teacher', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, '{\"role\":\"teacher\",\"email\":\"teacher@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 16:47:34'),
(109, 2, 'Giảng Viên', 'teacher', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 16:47:57'),
(110, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 16:48:00'),
(111, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 16:48:00'),
(112, 1, 'Quản Trị Viên', 'admin', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 16:48:03'),
(113, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 16:48:05'),
(114, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 16:49:11'),
(115, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 16:49:33'),
(116, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 16:54:40'),
(117, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 16:54:44'),
(118, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 16:54:44'),
(119, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 16:54:48'),
(120, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 16:54:52'),
(121, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 16:55:19'),
(122, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 16:55:52'),
(123, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 16:55:52'),
(124, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 16:55:55'),
(125, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 16:55:56'),
(126, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 16:56:01'),
(127, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 16:56:01'),
(128, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 16:56:09'),
(129, 65, 'Quan Ly Trung Tam', 'manager', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, '{\"role\":\"manager\",\"email\":\"manager@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 16:56:12'),
(130, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 16:56:12'),
(131, 65, 'Quan Ly Trung Tam', 'manager', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":3,\"late_recorded_count\":7}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 16:56:16'),
(132, 65, 'Quan Ly Trung Tam', 'manager', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 16:56:17'),
(133, 65, 'Quan Ly Trung Tam', 'manager', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 16:57:12'),
(134, 3, 'Học Viên', 'student', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Học Viên (student@educentre.vn)', 'User', '3', NULL, '{\"role\":\"student\",\"email\":\"student@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 16:57:15'),
(135, 3, 'Học Viên', 'student', 'GRADE_VIEW', 'Grade', 'Học viên xem bảng kết quả học tập & chuyên cần (Điểm TB: 0.3, Chuyên cần: 0%)', 'Grade', '3', NULL, '{\"avg_score\":0.3,\"attendance_pct\":0,\"total_grades\":1}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 16:57:21'),
(136, 3, 'Học Viên', 'student', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Học Viên (student@educentre.vn)', 'User', '3', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 16:57:24'),
(137, 65, 'Quan Ly Trung Tam', 'manager', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, '{\"role\":\"manager\",\"email\":\"manager@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 16:58:26');
INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `user_role`, `action`, `module`, `description`, `target_type`, `target_id`, `old_data`, `new_data`, `ip_address`, `user_agent`, `device`, `created_at`) VALUES
(138, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 16:58:26'),
(139, 65, 'Quan Ly Trung Tam', 'manager', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":3,\"late_recorded_count\":7}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 16:58:28'),
(140, 65, 'Quan Ly Trung Tam', 'manager', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 16:58:29'),
(141, 65, 'Quan Ly Trung Tam', 'manager', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 16:58:31'),
(142, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 16:58:36'),
(143, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 16:58:36'),
(144, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 16:58:38'),
(145, 2, 'Giảng Viên', 'teacher', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, '{\"role\":\"teacher\",\"email\":\"teacher@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 16:58:41'),
(146, 2, 'Giảng Viên', 'teacher', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 16:59:34'),
(147, 2, 'Giảng Viên', 'teacher', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, '{\"role\":\"teacher\",\"email\":\"teacher@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 16:59:38'),
(148, 2, 'Giảng Viên', 'teacher', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 17:01:07'),
(149, NULL, NULL, 'guest', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Nội quy lớp học', 'Document', '14', NULL, '{\"slug\":\"noi-quy-lop-hoc\",\"is_internal\":0}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:37:06'),
(150, NULL, NULL, 'guest', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Tài liệu IELTS', 'Document', '1', NULL, '{\"slug\":\"tai-lieu-ielts\",\"is_internal\":0}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:37:06'),
(151, NULL, NULL, 'guest', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Video Luyện Nghe', 'Document', '2', NULL, '{\"slug\":\"video-luyen-nghe\",\"is_internal\":0}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:37:07'),
(152, NULL, NULL, 'guest', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Trò Chơi Tiếng Anh', 'Document', '3', NULL, '{\"slug\":\"tro-choi-tieng-anh\",\"is_internal\":0}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:37:07'),
(153, 3, 'Học Viên', 'student', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Học Viên (student@educentre.vn)', 'User', '3', NULL, '{\"role\":\"student\",\"email\":\"student@educentre.vn\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:37:10'),
(154, 3, 'Học Viên', 'student', 'GRADE_VIEW', 'Grade', 'Học viên xem bảng kết quả học tập & chuyên cần (Điểm TB: 0.3, Chuyên cần: 0%)', 'Grade', '3', NULL, '{\"avg_score\":0.3,\"attendance_pct\":0,\"total_grades\":1}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:37:24'),
(155, 3, 'Học Viên', 'student', 'VIEW_PROFILE', 'Profile', 'Xem trang thông tin cá nhân: Học Viên', 'User', '3', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:37:26'),
(156, 3, 'Học Viên', 'student', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Nội quy lớp học', 'Document', '14', NULL, '{\"slug\":\"noi-quy-lop-hoc\",\"is_internal\":0}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:37:36'),
(157, 3, 'Học Viên', 'student', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Tài liệu IELTS', 'Document', '1', NULL, '{\"slug\":\"tai-lieu-ielts\",\"is_internal\":0}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:37:36'),
(158, 3, 'Học Viên', 'student', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Video Luyện Nghe', 'Document', '2', NULL, '{\"slug\":\"video-luyen-nghe\",\"is_internal\":0}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:37:37'),
(159, 3, 'Học Viên', 'student', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Trò Chơi Tiếng Anh', 'Document', '3', NULL, '{\"slug\":\"tro-choi-tieng-anh\",\"is_internal\":0}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:37:37'),
(160, 3, 'Học Viên', 'student', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Học Viên (student@educentre.vn)', 'User', '3', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:37:39'),
(161, 2, 'Giảng Viên', 'teacher', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, '{\"role\":\"teacher\",\"email\":\"teacher@educentre.vn\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:37:40'),
(162, 2, 'Giảng Viên', 'teacher', 'VIEW_PROFILE', 'Profile', 'Xem trang thông tin cá nhân: Giảng Viên', 'User', '2', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:37:46'),
(163, 2, 'Giảng Viên', 'teacher', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Nội quy lớp học', 'Document', '14', NULL, '{\"slug\":\"noi-quy-lop-hoc\",\"is_internal\":0}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:37:54'),
(164, 2, 'Giảng Viên', 'teacher', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Tài liệu IELTS', 'Document', '1', NULL, '{\"slug\":\"tai-lieu-ielts\",\"is_internal\":0}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:37:54'),
(165, 2, 'Giảng Viên', 'teacher', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Video Luyện Nghe', 'Document', '2', NULL, '{\"slug\":\"video-luyen-nghe\",\"is_internal\":0}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:37:54'),
(166, 2, 'Giảng Viên', 'teacher', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Trò Chơi Tiếng Anh', 'Document', '3', NULL, '{\"slug\":\"tro-choi-tieng-anh\",\"is_internal\":0}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:37:55'),
(167, 2, 'Giảng Viên', 'teacher', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:37:57'),
(168, 65, 'Quan Ly Trung Tam', 'manager', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, '{\"role\":\"manager\",\"email\":\"manager@educentre.vn\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:37:58'),
(169, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:37:58'),
(170, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:37:59'),
(171, 65, 'Quan Ly Trung Tam', 'manager', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:37:59'),
(172, 65, 'Quan Ly Trung Tam', 'manager', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":3,\"late_recorded_count\":7}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:37:59'),
(173, 65, 'Quan Ly Trung Tam', 'manager', 'VIEW_PROFILE', 'Profile', 'Xem trang thông tin cá nhân: Quan Ly Trung Tam', 'User', '65', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:38:04'),
(174, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:38:04'),
(175, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:38:04'),
(176, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:38:04'),
(177, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:38:05'),
(178, 65, 'Quan Ly Trung Tam', 'manager', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":3,\"late_recorded_count\":7}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:38:05'),
(179, 65, 'Quan Ly Trung Tam', 'manager', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:38:05'),
(180, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:38:05'),
(181, 65, 'Quan Ly Trung Tam', 'manager', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:38:11'),
(182, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:38:12'),
(183, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:38:12'),
(184, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:38:12'),
(185, 1, 'Quản Trị Viên', 'admin', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:38:15'),
(186, 1, 'Quản Trị Viên', 'admin', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":3,\"late_recorded_count\":7}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:38:16'),
(187, 1, 'Quản Trị Viên', 'admin', 'VIEW_PROFILE', 'Profile', 'Xem trang thông tin cá nhân: Quản Trị Viên', 'User', '1', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:38:17'),
(188, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:38:17'),
(189, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:38:18'),
(190, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:38:18'),
(191, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:38:18'),
(192, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:38:22'),
(193, NULL, NULL, 'guest', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Nội quy lớp học', 'Document', '14', NULL, '{\"slug\":\"noi-quy-lop-hoc\",\"is_internal\":0}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:39:44'),
(194, NULL, NULL, 'guest', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Tài liệu IELTS', 'Document', '1', NULL, '{\"slug\":\"tai-lieu-ielts\",\"is_internal\":0}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:39:44'),
(195, NULL, NULL, 'guest', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Video Luyện Nghe', 'Document', '2', NULL, '{\"slug\":\"video-luyen-nghe\",\"is_internal\":0}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:39:44'),
(196, NULL, NULL, 'guest', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Trò Chơi Tiếng Anh', 'Document', '3', NULL, '{\"slug\":\"tro-choi-tieng-anh\",\"is_internal\":0}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:39:44'),
(197, 3, 'Học Viên', 'student', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Học Viên (student@educentre.vn)', 'User', '3', NULL, '{\"role\":\"student\",\"email\":\"student@educentre.vn\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:39:46'),
(198, 3, 'Học Viên', 'student', 'GRADE_VIEW', 'Grade', 'Học viên xem bảng kết quả học tập & chuyên cần (Điểm TB: 0.3, Chuyên cần: 0%)', 'Grade', '3', NULL, '{\"avg_score\":0.3,\"attendance_pct\":0,\"total_grades\":1}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:39:47'),
(199, 3, 'Học Viên', 'student', 'VIEW_PROFILE', 'Profile', 'Xem trang thông tin cá nhân: Học Viên', 'User', '3', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:39:47'),
(200, 3, 'Học Viên', 'student', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Nội quy lớp học', 'Document', '14', NULL, '{\"slug\":\"noi-quy-lop-hoc\",\"is_internal\":0}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:39:50'),
(201, 3, 'Học Viên', 'student', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Tài liệu IELTS', 'Document', '1', NULL, '{\"slug\":\"tai-lieu-ielts\",\"is_internal\":0}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:39:50'),
(202, 3, 'Học Viên', 'student', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Video Luyện Nghe', 'Document', '2', NULL, '{\"slug\":\"video-luyen-nghe\",\"is_internal\":0}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:39:50'),
(203, 3, 'Học Viên', 'student', 'DOCUMENT_VIEW', 'Document', 'Xem/Tải chi tiết tài liệu: Trò Chơi Tiếng Anh', 'Document', '3', NULL, '{\"slug\":\"tro-choi-tieng-anh\",\"is_internal\":0}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:39:50'),
(204, 3, 'Học Viên', 'student', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Học Viên (student@educentre.vn)', 'User', '3', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:39:53'),
(205, 2, 'Giảng Viên', 'teacher', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, '{\"role\":\"teacher\",\"email\":\"teacher@educentre.vn\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:39:53'),
(206, 2, 'Giảng Viên', 'teacher', 'VIEW_PROFILE', 'Profile', 'Xem trang thông tin cá nhân: Giảng Viên', 'User', '2', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:39:54'),
(207, 2, 'Giảng Viên', 'teacher', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Giảng Viên (teacher@educentre.vn)', 'User', '2', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:40:02'),
(208, 65, 'Quan Ly Trung Tam', 'manager', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, '{\"role\":\"manager\",\"email\":\"manager@educentre.vn\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:40:02'),
(209, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:40:03'),
(210, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:40:03'),
(211, 65, 'Quan Ly Trung Tam', 'manager', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:40:03'),
(212, 65, 'Quan Ly Trung Tam', 'manager', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":3,\"late_recorded_count\":7}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:40:03'),
(213, 65, 'Quan Ly Trung Tam', 'manager', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:40:03'),
(214, 65, 'Quan Ly Trung Tam', 'manager', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:40:03'),
(215, 65, 'Quan Ly Trung Tam', 'manager', 'VIEW_PROFILE', 'Profile', 'Xem trang thông tin cá nhân: Quan Ly Trung Tam', 'User', '65', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:40:04'),
(216, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:40:04'),
(217, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:40:05'),
(218, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:40:05'),
(219, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:40:05'),
(220, 65, 'Quan Ly Trung Tam', 'manager', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":3,\"late_recorded_count\":7}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:40:05'),
(221, 65, 'Quan Ly Trung Tam', 'manager', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:40:05'),
(222, 65, 'Quan Ly Trung Tam', 'manager', 'MANAGER_DASHBOARD_VIEW', 'Manager', 'Truy cập Trung tâm Điều hành & Quản lý Học vụ', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:40:05'),
(223, 65, 'Quan Ly Trung Tam', 'manager', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quan Ly Trung Tam (manager@educentre.vn)', 'User', '65', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:40:11'),
(224, 1, 'Quản Trị Viên', 'admin', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, '{\"role\":\"admin\",\"email\":\"admin@educentre.vn\"}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:40:11'),
(225, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:40:12'),
(226, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:40:12'),
(227, 1, 'Quản Trị Viên', 'admin', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:40:13'),
(228, 1, 'Quản Trị Viên', 'admin', 'COMPLIANCE_AUDIT_VIEW', 'Report', 'Xem báo cáo giám sát tuân thủ giảng viên', 'Report', NULL, NULL, '{\"not_recorded_count\":3,\"late_recorded_count\":7}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:40:14'),
(229, 1, 'Quản Trị Viên', 'admin', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:40:14'),
(230, 1, 'Quản Trị Viên', 'admin', 'REPORT_VIEW', 'Report', 'Xem báo cáo thống kê chỉ số hoạt động trung tâm (toàn thời gian)', 'Report', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:40:14'),
(231, 1, 'Quản Trị Viên', 'admin', 'VIEW_PROFILE', 'Profile', 'Xem trang thông tin cá nhân: Quản Trị Viên', 'User', '1', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:40:15'),
(232, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:40:16'),
(233, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:40:16'),
(234, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:40:16'),
(235, 1, 'Quản Trị Viên', 'admin', 'ADMIN_DASHBOARD_VIEW', 'Admin', 'Truy cập Bảng điều khiển Quản trị Hệ thống', 'Dashboard', NULL, NULL, '{\"preset\":\"\",\"start_date\":null,\"end_date\":null}', '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:40:16'),
(236, 1, 'Quản Trị Viên', 'admin', 'LOGOUT', 'Auth', 'Đăng xuất khỏi hệ thống: Quản Trị Viên (admin@educentre.vn)', 'User', '1', NULL, NULL, '::1', 'EnglishDoAn-E2E-Crawler/1.0 (Windows NT 10.0; Win64; x64) TestSuite', 'Desktop - Browser - Windows 10/11', '2026-09-01 18:40:21'),
(237, 3, 'Học Viên', 'student', 'LOGIN_SUCCESS', 'Auth', 'Đăng nhập thành công: Học Viên (student@educentre.vn)', 'User', '3', NULL, '{\"role\":\"student\",\"email\":\"student@educentre.vn\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 18:45:21'),
(238, 3, 'Học Viên', 'student', 'GRADE_VIEW', 'Grade', 'Học viên xem bảng kết quả học tập & chuyên cần (Điểm TB: 0.3, Chuyên cần: 0%)', 'Grade', '3', NULL, '{\"avg_score\":0.3,\"attendance_pct\":0,\"total_grades\":1}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 19:03:45'),
(239, 3, 'Học Viên', 'student', 'GRADE_VIEW', 'Grade', 'Học viên xem bảng kết quả học tập & chuyên cần (Điểm TB: 0.3, Chuyên cần: 0%)', 'Grade', '3', NULL, '{\"avg_score\":0.3,\"attendance_pct\":0,\"total_grades\":1}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36 Edg/152.0.0.0', 'Desktop - Edge - Windows 10/11', '2026-09-01 19:04:03');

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
  `status` enum('active','inactive','completed','pending') NOT NULL DEFAULT 'pending',
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `classes`
--

INSERT INTO `classes` (`id`, `name`, `course_id`, `teacher_id`, `room`, `schedule`, `max_students`, `status`, `created_at`) VALUES
(10, 'Lớp Chính - KHÓA HỌC BEGINNER', 4, 20, 'Phòng 1', 'Thứ 2, 4, 6 | 18:00 - 21:00', 30, 'active', '2026-08-19 15:43:52'),
(11, 'Lớp Luyện Thi - KHÓA HỌC BEGINNER', 4, 15, 'Phòng 1', 'Thứ 3, 5, 7 | 18:00 - 21:00', 30, 'active', '2026-08-19 15:43:52'),
(12, 'Lớp Chính - KHÓA HỌC PRE IELTS', 5, 2, 'Phòng 2', 'Thứ 2, 4, 6 | 18:00 - 21:00', 30, 'active', '2026-08-19 15:43:52'),
(13, 'Lớp Luyện Thi - KHÓA HỌC PRE IELTS', 5, 18, 'Phòng 3', 'Thứ 3, 5, 7 | 18:00 - 21:00', 30, 'active', '2026-08-19 15:43:52'),
(14, 'Lớp Chính - KHÓA HỌC FRESHMAN', 6, 23, 'Phòng 4', 'Thứ 2, 4, 6 | 18:00 - 21:00', 30, 'active', '2026-08-19 15:43:52'),
(15, 'Lớp Luyện Thi - KHÓA HỌC FRESHMAN', 6, 18, 'Phòng 5', 'Thứ 3, 5, 7 | 18:00 - 21:00', 30, 'active', '2026-08-19 15:43:52'),
(26, 'Lớp Bổ Trợ - KHÓA HỌC BEGINNER', 4, 20, 'Phòng 1', 'Thứ 2, 4, 6 | 08:00 - 11:00', 30, 'active', '2026-08-19 15:43:52'),
(27, 'Lớp Bổ Trợ - KHÓA HỌC PRE IELTS', 5, 2, 'Phòng 2', 'Thứ 2, 4, 6 | 14:00 - 17:00', 30, 'active', '2026-08-19 15:43:52'),
(28, 'Lớp Bổ Trợ - KHÓA HỌC FRESHMAN', 6, 23, 'Phòng 4', 'Thứ 2, 4, 6 | 08:00 - 11:00', 30, 'active', '2026-08-19 15:43:52'),
(29, 'PRE-IELTS - Lớp sáng', 5, 2, 'Phòng 1', 'Thứ 3, 4, 5 | 18:00 - 21:00', 30, 'active', '2026-08-23 15:14:58'),
(30, 'PRE-IELTS - Lớp chiều', 5, 2, 'Phòng 2', 'Thứ 3, 6, 7 | 18:00 - 21:00', 30, 'active', '2026-08-23 15:22:35'),
(1000, 'Regression Class 101', 1000, NULL, NULL, NULL, 30, 'active', '2026-09-01 14:51:29'),
(1001, 'Att Class', 1001, NULL, NULL, NULL, 30, 'active', '2026-09-01 14:51:29'),
(1002, 'QA Test Class 6a968401d3b02', 1001, NULL, 'Phòng 204', 'Thứ 2, 4, 6 (18:00 - 19:30)', 25, 'active', '2026-09-01 14:51:29'),
(1003, 'Conflict Class 6a968401de6e1', 1003, NULL, NULL, NULL, 30, 'active', '2026-09-01 14:51:29'),
(1004, 'Grade Class', 1004, NULL, NULL, NULL, 30, 'active', '2026-09-01 14:51:29'),
(1005, 'Session Progress Class', 1005, NULL, NULL, NULL, 30, 'active', '2026-09-01 14:51:29'),
(1006, 'Regression Class 101', 1006, NULL, NULL, NULL, 30, 'active', '2026-09-01 14:55:20'),
(1008, 'QA Test Class 6a9684e8efcd8', 1001, NULL, 'Phòng 204', 'Thứ 2, 4, 6 (18:00 - 19:30)', 25, 'active', '2026-09-01 14:55:20'),
(1009, 'Conflict Class 6a9684e905c01', 1009, NULL, NULL, NULL, 30, 'active', '2026-09-01 14:55:21');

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
(4, 10, '2026-08-24', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(5, 10, '2026-08-26', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(6, 10, '2026-08-28', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(7, 10, '2026-08-31', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(8, 10, '2026-09-02', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(9, 10, '2026-09-04', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(10, 10, '2026-09-07', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(11, 10, '2026-09-09', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(12, 10, '2026-09-11', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(13, 10, '2026-09-14', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(14, 10, '2026-09-16', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(15, 10, '2026-09-18', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(16, 10, '2026-09-21', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(17, 10, '2026-09-23', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(18, 10, '2026-09-25', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(19, 10, '2026-09-28', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(20, 10, '2026-09-30', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(21, 11, '2026-08-22', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(22, 11, '2026-08-25', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(23, 11, '2026-08-27', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(24, 11, '2026-08-29', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(25, 11, '2026-09-01', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(26, 11, '2026-09-03', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(27, 11, '2026-09-05', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(28, 11, '2026-09-08', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(29, 11, '2026-09-10', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(30, 11, '2026-09-12', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(31, 11, '2026-09-15', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(32, 11, '2026-09-17', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(33, 11, '2026-09-19', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(34, 11, '2026-09-22', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(35, 11, '2026-09-24', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(36, 11, '2026-09-26', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(37, 11, '2026-09-29', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(38, 12, '2026-08-24', '18:00:00', '21:00:00', NULL, 'Phòng 2', 'completed', NULL),
(39, 12, '2026-08-26', '18:00:00', '21:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(40, 12, '2026-08-28', '18:00:00', '21:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(41, 12, '2026-08-31', '18:00:00', '21:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(42, 12, '2026-09-02', '18:00:00', '21:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(43, 12, '2026-09-04', '18:00:00', '21:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(44, 12, '2026-09-07', '18:00:00', '21:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(45, 12, '2026-09-09', '18:00:00', '21:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(46, 12, '2026-09-11', '18:00:00', '21:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(47, 12, '2026-09-14', '18:00:00', '21:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(48, 12, '2026-09-16', '18:00:00', '21:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(49, 12, '2026-09-18', '18:00:00', '21:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(50, 12, '2026-09-21', '18:00:00', '21:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(51, 12, '2026-09-23', '18:00:00', '21:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(52, 12, '2026-09-25', '18:00:00', '21:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(53, 12, '2026-09-28', '18:00:00', '21:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(54, 12, '2026-09-30', '18:00:00', '21:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(55, 12, '2026-10-02', '18:00:00', '21:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(56, 12, '2026-10-05', '18:00:00', '21:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(57, 12, '2026-10-07', '18:00:00', '21:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(58, 12, '2026-10-09', '18:00:00', '21:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(59, 12, '2026-10-12', '18:00:00', '21:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(60, 12, '2026-10-14', '18:00:00', '21:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(61, 12, '2026-10-16', '18:00:00', '21:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(62, 12, '2026-10-19', '18:00:00', '21:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(63, 12, '2026-10-21', '18:00:00', '21:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(64, 12, '2026-10-23', '18:00:00', '21:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(65, 13, '2026-08-22', '18:00:00', '21:00:00', NULL, 'Phòng 3', 'upcoming', NULL),
(66, 13, '2026-08-25', '18:00:00', '21:00:00', NULL, 'Phòng 3', 'upcoming', NULL),
(67, 13, '2026-08-27', '18:00:00', '21:00:00', NULL, 'Phòng 3', 'upcoming', NULL),
(68, 13, '2026-08-29', '18:00:00', '21:00:00', NULL, 'Phòng 3', 'upcoming', NULL),
(69, 13, '2026-09-01', '18:00:00', '21:00:00', NULL, 'Phòng 3', 'upcoming', NULL),
(70, 13, '2026-09-03', '18:00:00', '21:00:00', NULL, 'Phòng 3', 'upcoming', NULL),
(71, 13, '2026-09-05', '18:00:00', '21:00:00', NULL, 'Phòng 3', 'upcoming', NULL),
(72, 13, '2026-09-08', '18:00:00', '21:00:00', NULL, 'Phòng 3', 'upcoming', NULL),
(73, 13, '2026-09-10', '18:00:00', '21:00:00', NULL, 'Phòng 3', 'upcoming', NULL),
(74, 13, '2026-09-12', '18:00:00', '21:00:00', NULL, 'Phòng 3', 'upcoming', NULL),
(75, 13, '2026-09-15', '18:00:00', '21:00:00', NULL, 'Phòng 3', 'upcoming', NULL),
(76, 13, '2026-09-17', '18:00:00', '21:00:00', NULL, 'Phòng 3', 'upcoming', NULL),
(77, 13, '2026-09-19', '18:00:00', '21:00:00', NULL, 'Phòng 3', 'upcoming', NULL),
(78, 13, '2026-09-22', '18:00:00', '21:00:00', NULL, 'Phòng 3', 'upcoming', NULL),
(79, 13, '2026-09-24', '18:00:00', '21:00:00', NULL, 'Phòng 3', 'upcoming', NULL),
(80, 13, '2026-09-26', '18:00:00', '21:00:00', NULL, 'Phòng 3', 'upcoming', NULL),
(81, 13, '2026-09-29', '18:00:00', '21:00:00', NULL, 'Phòng 3', 'upcoming', NULL),
(82, 13, '2026-10-01', '18:00:00', '21:00:00', NULL, 'Phòng 3', 'upcoming', NULL),
(83, 13, '2026-10-03', '18:00:00', '21:00:00', NULL, 'Phòng 3', 'upcoming', NULL),
(84, 13, '2026-10-06', '18:00:00', '21:00:00', NULL, 'Phòng 3', 'upcoming', NULL),
(85, 13, '2026-10-08', '18:00:00', '21:00:00', NULL, 'Phòng 3', 'upcoming', NULL),
(86, 13, '2026-10-10', '18:00:00', '21:00:00', NULL, 'Phòng 3', 'upcoming', NULL),
(87, 13, '2026-10-13', '18:00:00', '21:00:00', NULL, 'Phòng 3', 'upcoming', NULL),
(88, 13, '2026-10-15', '18:00:00', '21:00:00', NULL, 'Phòng 3', 'upcoming', NULL),
(89, 13, '2026-10-17', '18:00:00', '21:00:00', NULL, 'Phòng 3', 'upcoming', NULL),
(90, 13, '2026-10-20', '18:00:00', '21:00:00', NULL, 'Phòng 3', 'upcoming', NULL),
(91, 13, '2026-10-22', '18:00:00', '21:00:00', NULL, 'Phòng 3', 'upcoming', NULL),
(92, 14, '2026-08-24', '18:00:00', '21:00:00', NULL, 'Phòng 4', 'upcoming', NULL),
(93, 14, '2026-08-26', '18:00:00', '21:00:00', NULL, 'Phòng 4', 'upcoming', NULL),
(94, 14, '2026-08-28', '18:00:00', '21:00:00', NULL, 'Phòng 4', 'upcoming', NULL),
(95, 14, '2026-08-31', '18:00:00', '21:00:00', NULL, 'Phòng 4', 'upcoming', NULL),
(96, 14, '2026-09-02', '18:00:00', '21:00:00', NULL, 'Phòng 4', 'upcoming', NULL),
(97, 14, '2026-09-04', '18:00:00', '21:00:00', NULL, 'Phòng 4', 'upcoming', NULL),
(98, 14, '2026-09-07', '18:00:00', '21:00:00', NULL, 'Phòng 4', 'upcoming', NULL),
(99, 14, '2026-09-09', '18:00:00', '21:00:00', NULL, 'Phòng 4', 'upcoming', NULL),
(100, 14, '2026-09-11', '18:00:00', '21:00:00', NULL, 'Phòng 4', 'upcoming', NULL),
(101, 14, '2026-09-14', '18:00:00', '21:00:00', NULL, 'Phòng 4', 'upcoming', NULL),
(102, 14, '2026-09-16', '18:00:00', '21:00:00', NULL, 'Phòng 4', 'upcoming', NULL),
(103, 14, '2026-09-18', '18:00:00', '21:00:00', NULL, 'Phòng 4', 'upcoming', NULL),
(104, 14, '2026-09-21', '18:00:00', '21:00:00', NULL, 'Phòng 4', 'upcoming', NULL),
(105, 14, '2026-09-23', '18:00:00', '21:00:00', NULL, 'Phòng 4', 'upcoming', NULL),
(106, 14, '2026-09-25', '18:00:00', '21:00:00', NULL, 'Phòng 4', 'upcoming', NULL),
(107, 14, '2026-09-28', '18:00:00', '21:00:00', NULL, 'Phòng 4', 'upcoming', NULL),
(108, 14, '2026-09-30', '18:00:00', '21:00:00', NULL, 'Phòng 4', 'upcoming', NULL),
(109, 14, '2026-10-02', '18:00:00', '21:00:00', NULL, 'Phòng 4', 'upcoming', NULL),
(110, 14, '2026-10-05', '18:00:00', '21:00:00', NULL, 'Phòng 4', 'upcoming', NULL),
(111, 14, '2026-10-07', '18:00:00', '21:00:00', NULL, 'Phòng 4', 'upcoming', NULL),
(112, 15, '2026-08-22', '18:00:00', '21:00:00', NULL, 'Phòng 5', 'upcoming', NULL),
(113, 15, '2026-08-25', '18:00:00', '21:00:00', NULL, 'Phòng 5', 'upcoming', NULL),
(114, 15, '2026-08-27', '18:00:00', '21:00:00', NULL, 'Phòng 5', 'upcoming', NULL),
(115, 15, '2026-08-29', '18:00:00', '21:00:00', NULL, 'Phòng 5', 'upcoming', NULL),
(116, 15, '2026-09-01', '18:00:00', '21:00:00', NULL, 'Phòng 5', 'upcoming', NULL),
(117, 15, '2026-09-03', '18:00:00', '21:00:00', NULL, 'Phòng 5', 'upcoming', NULL),
(118, 15, '2026-09-05', '18:00:00', '21:00:00', NULL, 'Phòng 5', 'upcoming', NULL),
(119, 15, '2026-09-08', '18:00:00', '21:00:00', NULL, 'Phòng 5', 'upcoming', NULL),
(120, 15, '2026-09-10', '18:00:00', '21:00:00', NULL, 'Phòng 5', 'upcoming', NULL),
(121, 15, '2026-09-12', '18:00:00', '21:00:00', NULL, 'Phòng 5', 'upcoming', NULL),
(122, 15, '2026-09-15', '18:00:00', '21:00:00', NULL, 'Phòng 5', 'upcoming', NULL),
(123, 15, '2026-09-17', '18:00:00', '21:00:00', NULL, 'Phòng 5', 'upcoming', NULL),
(124, 15, '2026-09-19', '18:00:00', '21:00:00', NULL, 'Phòng 5', 'upcoming', NULL),
(125, 15, '2026-09-22', '18:00:00', '21:00:00', NULL, 'Phòng 5', 'upcoming', NULL),
(126, 15, '2026-09-24', '18:00:00', '21:00:00', NULL, 'Phòng 5', 'upcoming', NULL),
(127, 15, '2026-09-26', '18:00:00', '21:00:00', NULL, 'Phòng 5', 'upcoming', NULL),
(128, 15, '2026-09-29', '18:00:00', '21:00:00', NULL, 'Phòng 5', 'upcoming', NULL),
(129, 15, '2026-10-01', '18:00:00', '21:00:00', NULL, 'Phòng 5', 'upcoming', NULL),
(130, 15, '2026-10-03', '18:00:00', '21:00:00', NULL, 'Phòng 5', 'upcoming', NULL),
(131, 15, '2026-10-06', '18:00:00', '21:00:00', NULL, 'Phòng 5', 'upcoming', NULL),
(132, 26, '2026-08-24', '08:00:00', '11:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(133, 26, '2026-08-26', '08:00:00', '11:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(134, 26, '2026-08-28', '08:00:00', '11:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(135, 26, '2026-08-31', '08:00:00', '11:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(136, 26, '2026-09-02', '08:00:00', '11:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(137, 26, '2026-09-04', '08:00:00', '11:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(138, 26, '2026-09-07', '08:00:00', '11:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(139, 26, '2026-09-09', '08:00:00', '11:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(140, 26, '2026-09-11', '08:00:00', '11:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(141, 26, '2026-09-14', '08:00:00', '11:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(142, 26, '2026-09-16', '08:00:00', '11:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(143, 26, '2026-09-18', '08:00:00', '11:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(144, 26, '2026-09-21', '08:00:00', '11:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(145, 26, '2026-09-23', '08:00:00', '11:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(146, 26, '2026-09-25', '08:00:00', '11:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(147, 26, '2026-09-28', '08:00:00', '11:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(148, 26, '2026-09-30', '08:00:00', '11:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(149, 27, '2026-08-24', '14:00:00', '17:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(150, 27, '2026-08-26', '14:00:00', '17:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(151, 27, '2026-08-28', '14:00:00', '17:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(152, 27, '2026-08-31', '14:00:00', '17:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(153, 27, '2026-09-02', '14:00:00', '17:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(154, 27, '2026-09-04', '14:00:00', '17:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(155, 27, '2026-09-07', '14:00:00', '17:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(156, 27, '2026-09-09', '14:00:00', '17:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(157, 27, '2026-09-11', '14:00:00', '17:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(158, 27, '2026-09-14', '14:00:00', '17:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(159, 27, '2026-09-16', '14:00:00', '17:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(160, 27, '2026-09-18', '14:00:00', '17:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(161, 27, '2026-09-21', '14:00:00', '17:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(162, 27, '2026-09-23', '14:00:00', '17:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(163, 27, '2026-09-25', '14:00:00', '17:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(164, 27, '2026-09-28', '14:00:00', '17:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(165, 27, '2026-09-30', '14:00:00', '17:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(166, 27, '2026-10-02', '14:00:00', '17:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(167, 27, '2026-10-05', '14:00:00', '17:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(168, 27, '2026-10-07', '14:00:00', '17:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(169, 27, '2026-10-09', '14:00:00', '17:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(170, 27, '2026-10-12', '14:00:00', '17:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(171, 27, '2026-10-14', '14:00:00', '17:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(172, 27, '2026-10-16', '14:00:00', '17:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(173, 27, '2026-10-19', '14:00:00', '17:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(174, 27, '2026-10-21', '14:00:00', '17:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(175, 27, '2026-10-23', '14:00:00', '17:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(176, 28, '2026-08-24', '08:00:00', '11:00:00', NULL, 'Phòng 4', 'upcoming', NULL),
(177, 28, '2026-08-26', '08:00:00', '11:00:00', NULL, 'Phòng 4', 'upcoming', NULL),
(178, 28, '2026-08-28', '08:00:00', '11:00:00', NULL, 'Phòng 4', 'upcoming', NULL),
(179, 28, '2026-08-31', '08:00:00', '11:00:00', NULL, 'Phòng 4', 'upcoming', NULL),
(180, 28, '2026-09-02', '08:00:00', '11:00:00', NULL, 'Phòng 4', 'upcoming', NULL),
(181, 28, '2026-09-04', '08:00:00', '11:00:00', NULL, 'Phòng 4', 'upcoming', NULL),
(182, 28, '2026-09-07', '08:00:00', '11:00:00', NULL, 'Phòng 4', 'upcoming', NULL),
(183, 28, '2026-09-09', '08:00:00', '11:00:00', NULL, 'Phòng 4', 'upcoming', NULL),
(184, 28, '2026-09-11', '08:00:00', '11:00:00', NULL, 'Phòng 4', 'upcoming', NULL),
(185, 28, '2026-09-14', '08:00:00', '11:00:00', NULL, 'Phòng 4', 'upcoming', NULL),
(186, 28, '2026-09-16', '08:00:00', '11:00:00', NULL, 'Phòng 4', 'upcoming', NULL),
(187, 28, '2026-09-18', '08:00:00', '11:00:00', NULL, 'Phòng 4', 'upcoming', NULL),
(188, 28, '2026-09-21', '08:00:00', '11:00:00', NULL, 'Phòng 4', 'upcoming', NULL),
(189, 28, '2026-09-23', '08:00:00', '11:00:00', NULL, 'Phòng 4', 'upcoming', NULL),
(190, 28, '2026-09-25', '08:00:00', '11:00:00', NULL, 'Phòng 4', 'upcoming', NULL),
(191, 28, '2026-09-28', '08:00:00', '11:00:00', NULL, 'Phòng 4', 'upcoming', NULL),
(192, 28, '2026-09-30', '08:00:00', '11:00:00', NULL, 'Phòng 4', 'upcoming', NULL),
(193, 28, '2026-10-02', '08:00:00', '11:00:00', NULL, 'Phòng 4', 'upcoming', NULL),
(194, 28, '2026-10-05', '08:00:00', '11:00:00', NULL, 'Phòng 4', 'upcoming', NULL),
(195, 28, '2026-10-07', '08:00:00', '11:00:00', NULL, 'Phòng 4', 'upcoming', NULL),
(196, 29, '2026-08-25', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(197, 29, '2026-08-26', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(198, 29, '2026-08-27', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(199, 29, '2026-09-01', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(200, 29, '2026-09-02', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(201, 29, '2026-09-03', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(202, 29, '2026-09-08', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(203, 29, '2026-09-09', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(204, 29, '2026-09-10', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(205, 29, '2026-09-15', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(206, 29, '2026-09-16', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(207, 29, '2026-09-17', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(208, 29, '2026-09-22', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(209, 29, '2026-09-23', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(210, 29, '2026-09-24', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(211, 29, '2026-09-29', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(212, 29, '2026-09-30', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(213, 29, '2026-10-01', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(214, 29, '2026-10-06', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(215, 29, '2026-10-07', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(216, 29, '2026-10-08', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(217, 29, '2026-10-13', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(218, 29, '2026-10-14', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(219, 29, '2026-10-15', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(220, 29, '2026-10-20', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(221, 29, '2026-10-21', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(222, 29, '2026-10-22', '18:00:00', '21:00:00', NULL, 'Phòng 1', 'upcoming', NULL),
(223, 30, '2026-08-22', '18:00:00', '21:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(224, 30, '2026-08-25', '18:00:00', '21:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(225, 30, '2026-08-28', '18:00:00', '21:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(226, 30, '2026-08-29', '18:00:00', '21:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(227, 30, '2026-09-01', '18:00:00', '21:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(228, 30, '2026-09-04', '18:00:00', '21:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(229, 30, '2026-09-05', '18:00:00', '21:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(230, 30, '2026-09-08', '18:00:00', '21:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(231, 30, '2026-09-11', '18:00:00', '21:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(232, 30, '2026-09-12', '18:00:00', '21:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(233, 30, '2026-09-15', '18:00:00', '21:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(234, 30, '2026-09-18', '18:00:00', '21:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(235, 30, '2026-09-19', '18:00:00', '21:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(236, 30, '2026-09-22', '18:00:00', '21:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(237, 30, '2026-09-25', '18:00:00', '21:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(238, 30, '2026-09-26', '18:00:00', '21:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(239, 30, '2026-09-29', '18:00:00', '21:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(240, 30, '2026-10-02', '18:00:00', '21:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(241, 30, '2026-10-03', '18:00:00', '21:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(242, 30, '2026-10-06', '18:00:00', '21:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(243, 30, '2026-10-09', '18:00:00', '21:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(244, 30, '2026-10-10', '18:00:00', '21:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(245, 30, '2026-10-13', '18:00:00', '21:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(246, 30, '2026-10-16', '18:00:00', '21:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(247, 30, '2026-10-17', '18:00:00', '21:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(248, 30, '2026-10-20', '18:00:00', '21:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(249, 30, '2026-10-23', '18:00:00', '21:00:00', NULL, 'Phòng 2', 'upcoming', NULL),
(255, 1005, '2026-09-01', '18:00:00', '19:30:00', NULL, NULL, 'completed', NULL),
(256, 1005, '2026-09-03', '18:00:00', '19:30:00', NULL, NULL, '', NULL);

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
(1, 2, '', 'labor', '{\"training_program\":\"12\",\"training_form\":\"Tập trung hoặc không tập trung (offline hoặc online)\",\"total_sessions\":\"\",\"study_goal\":\"ư3\",\"contract_value\":\"232\",\"contract_value_words\":\"\",\"payment_1_amount\":\"23\",\"payment_1_words\":\"23\",\"payment_1_date\":\"21\",\"payment_2_amount\":\"23\",\"payment_2_words\":\"23\",\"payment_2_date\":\"12\",\"labor_type\":\"Có thời hạn\",\"professional_title\":\"\",\"job_position\":\"Giáo viên\\/Trợ giảng\",\"responsibilities\":\"Các hoạt động dự giờ, đào tạo, giảng dạy và các hoạt động ngoại khóa theo sự phân công của Trung tâm.\",\"working_hours\":\"Theo yêu cầu công việc và sự thỏa thuận giữa hai bên.\",\"effective_date\":\"\",\"signing_date\":\"\"}', NULL, 'signed', '2026-08-19 15:09:27', '2026-08-25 20:42:14'),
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
  `level` enum('beginner','intermediate','advanced') DEFAULT 'beginner',
  `entry_score` varchar(50) DEFAULT NULL,
  `target_score` varchar(50) DEFAULT NULL,
  `price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `duration` int(11) DEFAULT NULL COMMENT 'Số buổi học',
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `status` enum('active','inactive','draft','pending') NOT NULL DEFAULT 'draft',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`id`, `name`, `description`, `thumbnail`, `level`, `entry_score`, `target_score`, `price`, `duration`, `start_date`, `end_date`, `status`, `created_at`, `updated_at`) VALUES
(4, 'IELTS BEGINNER', '<h4>Giới thiệu kh&oacute;a học</h4>\r\n\r\n<p>Kh&oacute;a học được thiết kế đặc biệt d&agrave;nh cho c&aacute;c học vi&ecirc;n mất gốc, ph&aacute;t &acirc;m chưa chuẩn, c&ograve;n sai nhiều &acirc;m cơ bản, kh&ocirc;ng nắm được c&aacute;c nguy&ecirc;n tắc về ph&aacute;t &acirc;m, nhấn trọng &acirc;m v&agrave; ngữ điệu. Kh&oacute;a học sẽ gi&uacute;p c&aacute;c bạn trang bị nền tảng tiếng Anh vững chắc ở cả 03 th&agrave;nh tố: Từ vựng, Ngữ &acirc;m, Ngữ ph&aacute;p.</p>\r\n\r\n<h4>A. Lợi &iacute;ch kh&oacute;a học</h4>\r\n\r\n<ul>\r\n	<li>H&igrave;nh th&agrave;nh phương ph&aacute;p học tập ph&ugrave; hợp, động lực học tiếng Anh để đạt c&aacute;c mục ti&ecirc;u cao hơn.</li>\r\n	<li>Củng cố lại nền tảng, tạo hứng th&uacute; v&agrave; tự tin n&oacute;i tiếng Anh ở mức độ cơ bản.</li>\r\n	<li>17 chủ điểm ngữ ph&aacute;p tiếng Anh cơ bản cho học sinh THCS, THPT k&egrave;m lượng từ vựng theo 10 chủ đề từ vựng trong cuộc sống.</li>\r\n	<li>Nắm chắc tối thiểu 200 từ vựng về c&aacute;c chủ đề th&ocirc;ng dụng, quen thuộc trong đời sống.</li>\r\n</ul>\r\n\r\n<h4>B. Gi&aacute;o tr&igrave;nh & Nội dung</h4>\r\n\r\n<p><strong>Gi&aacute;o tr&igrave;nh:</strong> Basic English for Beginner</p>\r\n\r\n<p><strong>Thời lượng:</strong> 17 buổi (15 buổi học + 1 buổi midterm test + 1 buổi final test)</p>\r\n\r\n<ul>\r\n	<li><strong>Từ vựng:</strong> 200 từ vựng căn bản về c&aacute;c chủ đề th&ocirc;ng dụng, quen thuộc trong đời sống.</li>\r\n	<li><strong>Ngữ ph&aacute;p:</strong> 17 chủ điểm ngữ ph&aacute;p căn bản.</li>\r\n	<li><strong>Ph&aacute;t &acirc;m:</strong> L&agrave;m quen bảng phi&ecirc;n &acirc;m quốc tế IPA. T&igrave;m hiểu nguy&ecirc;n tắc trọng &acirc;m, nối &acirc;m v&agrave; ngữ điệu trong tiếng Anh.</li>\r\n	<li><strong>Kỹ năng:</strong> L&agrave;m quen với c&aacute;c kỹ năng ở mức cơ bản trong c&aacute;c chủ đề kh&aacute; quen thuộc trong cuộc sống hằng ng&agrave;y.</li>\r\n</ul>\r\n\r\n<h4>C. B&agrave;i tập v&agrave; Bổ trợ</h4>\r\n\r\n<p><strong>Tests:</strong> Mini skill test (online and offline): 10 tests, Midterm test + Final test (offline): 2 tests</p>\r\n\r\n<p><strong>Bổ trợ:</strong> Bổ trợ: 1 buổi/tuần</p>\r\n\r\n<p><strong>T&agrave;i liệu:</strong> Elementary Solutions, Primary Grammar</p>\r\n\r\n<h4>D. M&ocirc; h&igrave;nh lớp học</h4>\r\n\r\n<p><strong>M&ocirc; h&igrave;nh:</strong> 1 giảng vi&ecirc;n - (10-12) học vi&ecirc;n</p>\r\n\r\n<ul>\r\n	<li>Học vi&ecirc;n sau khi l&ecirc;n lớp phải ho&agrave;n th&agrave;nh đầy đủ b&agrave;i tập về nh&agrave; trước buổi học kỹ năng đ&oacute; tiếp theo.</li>\r\n	<li>Trong mỗi buổi học, học vi&ecirc;n được y&ecirc;u cầu ghi ch&eacute;p theo chỉ dẫn của giảng vi&ecirc;n. Học vi&ecirc;n phải t&iacute;ch cực tham gia c&aacute;c hoạt động nh&oacute;m tr&ecirc;n lớp để đạt kết quả tốt nhất.</li>\r\n	<li>Học vi&ecirc;n viết lại hoặc ghi &acirc;m lại b&agrave;i n&oacute;i nếu được gi&aacute;o vi&ecirc;n y&ecirc;u cầu.</li>\r\n	<li>Trong qu&aacute; tr&igrave;nh l&agrave;m b&agrave;i tập ở nh&agrave;, tất cả những thắc mắc đều được gi&aacute;o vi&ecirc;n trực tiếp giải đ&aacute;p bằng điện thoại, email hoặc Zalo group lớp. C&aacute;c c&acirc;u hỏi d&agrave;i hoặc cần v&iacute; dụ minh hoạ cụ thể sẽ được giải đ&aacute;p bằng email.</li>\r\n</ul>', NULL, 'beginner', NULL, '1.5', 2000000.00, 17, '2026-08-22', '2029-08-22', 'active', '2026-08-19 15:14:55', '2026-08-21 23:31:42'),
(5, 'PRE-IELTS', '<h4>Giới thiệu kh&oacute;a học</h4>\r\n\r\n<p>Kh&oacute;a học được thiết kế đặc biệt d&agrave;nh cho c&aacute;c học vi&ecirc;n chưa c&oacute; phương ph&aacute;p học tập hiệu quả, kh&ocirc;ng biết phải thu thập vốn từ như thế n&agrave;o, chưa biết bắt đầu từ đ&acirc;u. Kh&oacute;a học sẽ gi&uacute;p c&aacute;c bạn trang bị nền tảng tiếng Anh vững ở cả 3 th&agrave;nh tố: Từ vựng, Ngữ &acirc;m v&agrave; Ngữ ph&aacute;p.</p>\r\n\r\n<h4>A. Lợi &iacute;ch kh&oacute;a học</h4>\r\n\r\n<ul>\r\n	<li>Tiếp cận gần hơn với m&ocirc;n học tiếng Anh của m&igrave;nh.</li>\r\n	<li>C&aacute;c kỹ năng như ph&aacute;t &acirc;m cơ bản, củng cố th&ecirc;m vốn từ vựng, l&agrave;m quen việc ph&aacute;t &acirc;m v&agrave; c&aacute;c phản xạ trong giao tiếp sẽ dần được ho&agrave;n thiện.</li>\r\n	<li>Trang bị th&ecirc;m nhiều kiến thức, tự tin, ph&aacute;t triển bản th&acirc;n v&agrave; thoải m&aacute;i tham gia c&aacute;c hoạt động ngoại kh&oacute;a giao lưu trong m&ocirc;i trường tiếng Anh.</li>\r\n</ul>\r\n\r\n<h4>B. Gi&aacute;o tr&igrave;nh & Nội dung</h4>\r\n\r\n<p><strong>Gi&aacute;o tr&igrave;nh:</strong> Solutions Elementary (Oxford), Mc Millan IELTS Introduction,&hellip;</p>\r\n\r\n<p><strong>Thời lượng:</strong> 27 buổi (25 buổi học + 1 buổi midterm test + 1 buổi final test)</p>\r\n\r\n<ul>\r\n	<li><strong>Từ vựng:</strong> 300 từ vựng thuộc 15 chủ điểm thường xuy&ecirc;n xuất hiện trong b&agrave;i thi IELTS.</li>\r\n	<li><strong>Ngữ ph&aacute;p:</strong> 10 chủ điểm ngữ ph&aacute;p căn bản nhất phục vụ cho b&agrave;i thi IELTS.</li>\r\n	<li><strong>Ph&aacute;t &acirc;m:</strong> Luyện tập 44 &acirc;m quan trọng trong IPA. Mở rộng ph&aacute;t &acirc;m về quy tắc trọng &acirc;m, nối &acirc;m v&agrave; ngữ điệu trong tiếng Anh.</li>\r\n	<li><strong>Kỹ năng:</strong> L&agrave;m quen với c&aacute;c dạng b&agrave;i cơ bản nhất trong b&agrave;i thi IELTS.</li>\r\n</ul>\r\n\r\n<h4>C. B&agrave;i tập v&agrave; Bổ trợ</h4>\r\n\r\n<p><strong>Tests:</strong> Mini skill test (online and offline): 15 tests, Midterm test + Final test (offline): 2 tests</p>\r\n\r\n<p><strong>Bổ trợ:</strong> Bổ trợ: 1 buổi/tuần</p>\r\n\r\n<p><strong>T&agrave;i liệu:</strong> Listen carefully, Basic tactics for Listening, Basic Reading, Pronunciation in Use, Grammar in Use</p>\r\n\r\n<h4>D. M&ocirc; h&igrave;nh lớp học</h4>\r\n\r\n<p><strong>M&ocirc; h&igrave;nh:</strong> 1 giảng vi&ecirc;n - (10-12) học vi&ecirc;n</p>\r\n\r\n<ul>\r\n	<li>Học vi&ecirc;n sau khi l&ecirc;n lớp phải ho&agrave;n th&agrave;nh đầy đủ b&agrave;i tập về nh&agrave; trước buổi học kỹ năng đ&oacute; tiếp theo.</li>\r\n	<li>Trong mỗi buổi học, học vi&ecirc;n được y&ecirc;u cầu ghi ch&eacute;p theo chỉ dẫn của giảng vi&ecirc;n. Học vi&ecirc;n phải t&iacute;ch cực tham gia c&aacute;c hoạt động nh&oacute;m tr&ecirc;n lớp để đạt kết quả tốt nhất.</li>\r\n	<li>Học vi&ecirc;n viết lại hoặc ghi &acirc;m lại b&agrave;i n&oacute;i nếu được gi&aacute;o vi&ecirc;n y&ecirc;u cầu.</li>\r\n	<li>Trong qu&aacute; tr&igrave;nh l&agrave;m b&agrave;i tập ở nh&agrave;, tất cả những thắc mắc đều được gi&aacute;o vi&ecirc;n trực tiếp giải đ&aacute;p bằng điện thoại, email hoặc Zalo group lớp. C&aacute;c c&acirc;u hỏi d&agrave;i hoặc cần v&iacute; dụ minh hoạ cụ thể sẽ được giải đ&aacute;p bằng email.</li>\r\n</ul>', NULL, 'beginner', '1.5', '3.0', 3000000.00, 27, '2026-08-22', '2029-08-22', 'active', '2026-08-19 15:14:55', '2026-08-21 23:31:42'),
(6, 'IELTS FRESHMAN', '<h4>Giới thiệu kh&oacute;a học</h4>\r\n\r\n<p>Kh&oacute;a học được thiết kế đặc biệt d&agrave;nh cho c&aacute;c học vi&ecirc;n từng tiếp x&uacute;c với IELTS nhưng kh&ocirc;ng nắm r&otilde; được cấu tr&uacute;c b&agrave;i thi, ngữ ph&aacute;p c&ograve;n yếu, chưa biết c&aacute;ch nhận dạng v&agrave; sử dụng c&aacute;c cấu tr&uacute;c c&acirc;u phổ biến; kỹ năng Nghe chưa tốt, chưa nắm bắt được th&ocirc;ng tin; kỹ năng Đọc gặp nhiều kh&oacute; khăn, hạn chế, kh&oacute; hiểu. Kh&oacute;a học sẽ gi&uacute;p c&aacute;c bạn học vi&ecirc;n đạt điểm 3.5-4.0 IELTS, trang bị nền tảng tiếng Anh cơ bản cho cả 4 kỹ năng.</p>\r\n\r\n<h4>A. Lợi &iacute;ch kh&oacute;a học</h4>\r\n\r\n<ul>\r\n	<li>Kh&oacute;a học x&acirc;y dựng nền tảng kiến thức vững chắc, gi&uacute;p định h&igrave;nh cấu tr&uacute;c b&agrave;i thi IELTS v&agrave; bước đầu x&acirc;y dựng c&aacute;c kỹ năng Nghe - N&oacute;i - Đọc - Viết.</li>\r\n	<li>Củng cố v&agrave; ho&agrave;n thiện c&aacute;c phần ngữ ph&aacute;p quan trọng của IELTS.</li>\r\n	<li>Cải thiện khả năng ph&aacute;t &acirc;m, gi&uacute;p học vi&ecirc;n c&oacute; khả năng ph&aacute;t triển &yacute; tưởng v&agrave; tăng cường khả năng phản xạ n&oacute;i tiếng Anh tr&ocirc;i chảy về c&aacute;c chủ đề trong b&agrave;i thi IELTS.</li>\r\n	<li>Sử dụng nhiều t&agrave;i liệu v&agrave; g&oacute;i học bổ trợ như: t&agrave;i liệu bổ trợ, gi&aacute;o vi&ecirc;n hướng dẫn bổ trợ gi&uacute;p học vi&ecirc;n c&oacute; th&ecirc;m nhiều thời gian học tập.</li>\r\n</ul>\r\n\r\n<h4>B. Gi&aacute;o tr&igrave;nh & Nội dung</h4>\r\n\r\n<p><strong>Gi&aacute;o tr&igrave;nh:</strong> Mindset Foundation (Cambridge), Get Ready for IELTS, Mc Millan IELTS Foundation,...</p>\r\n\r\n<p><strong>Thời lượng:</strong> 20 buổi (18 buổi học + 1 buổi midterm test + 1 buổi final test)</p>\r\n\r\n<ul>\r\n	<li><strong>Từ vựng:</strong> 300 từ vựng thuộc 15 chủ điểm thường xuy&ecirc;n xuất hiện trong b&agrave;i thi IELTS.</li>\r\n	<li><strong>Ngữ ph&aacute;p:</strong> Nắm vững nội dung chủ điểm như: th&igrave;, cấu tr&uacute;c c&acirc;u, mệnh đề quan hệ, từ nối, ph&acirc;n biệt c&aacute;c dạng từ: danh từ-động từ-t&iacute;nh từ, trạng từ, giới từ&hellip;</li>\r\n	<li><strong>Ph&aacute;t &acirc;m:</strong> 34 &acirc;m quan trọng trong IPA. Nguy&ecirc;n tắc trọng &acirc;m trong tiếng Anh. C&aacute;ch sử dụng nhịp điệu trong tiếng Anh.</li>\r\n	<li><strong>Kỹ năng:</strong> L&agrave;m quen với c&aacute;c dạng b&agrave;i cơ bản của b&agrave;i thi IELTS, tiếp cận với những dạng c&acirc;u hỏi thường gặp trong phần thi Listening, Reading. Luyện tập n&oacute;i cơ bản với một số chủ điểm quen thuộc trong cuộc sống. Ngo&agrave;i ra sẽ luyện tập viết c&aacute;c c&acirc;u cơ bản v&agrave; note-taking trong qu&aacute; tr&igrave;nh học.</li>\r\n</ul>\r\n\r\n<h4>C. B&agrave;i tập v&agrave; Bổ trợ</h4>\r\n\r\n<p><strong>Tests:</strong> Mini skill test (online and offline): 15 tests, Midterm test + Final test (offline): 2 tests</p>\r\n\r\n<p><strong>Bổ trợ:</strong> Bổ trợ: 1 buổi/tuần</p>\r\n\r\n<p><strong>T&agrave;i liệu:</strong> Mindset Foundation, Select Readings Pre-Intermediate, Develop Listening</p>\r\n\r\n<h4>D. M&ocirc; h&igrave;nh lớp học</h4>\r\n\r\n<p><strong>M&ocirc; h&igrave;nh:</strong> 1 giảng vi&ecirc;n - (10-12) học vi&ecirc;n</p>\r\n\r\n<ul>\r\n	<li>Học vi&ecirc;n sau khi l&ecirc;n lớp phải ho&agrave;n th&agrave;nh đầy đủ b&agrave;i tập về nh&agrave; trước buổi học kỹ năng đ&oacute; tiếp theo.</li>\r\n	<li>Trong mỗi buổi học, học vi&ecirc;n được y&ecirc;u cầu ghi ch&eacute;p theo chỉ dẫn của giảng vi&ecirc;n. Học vi&ecirc;n phải t&iacute;ch cực tham gia c&aacute;c hoạt động nh&oacute;m tr&ecirc;n lớp để đạt kết quả tốt nhất.</li>\r\n	<li>Học vi&ecirc;n viết lại hoặc ghi &acirc;m lại b&agrave;i n&oacute;i nếu được gi&aacute;o vi&ecirc;n y&ecirc;u cầu.</li>\r\n	<li>Trong qu&aacute; tr&igrave;nh l&agrave;m b&agrave;i tập ở nh&agrave;, tất cả những thắc mắc đều được gi&aacute;o vi&ecirc;n trực tiếp giải đ&aacute;p bằng điện thoại, email hoặc Zalo group lớp. C&aacute;c c&acirc;u hỏi d&agrave;i hoặc cần v&iacute; dụ minh hoạ cụ thể sẽ được giải đ&aacute;p bằng email.</li>\r\n</ul>', NULL, 'intermediate', '3.0', '3.5', 4000000.00, 20, '2026-08-22', '2029-08-22', 'active', '2026-08-19 15:14:55', '2026-08-21 23:31:42'),
(7, 'IELTS SOPHOMORE', '<h4>Giới thiệu khóa học</h4>\n<p>Khóa học trang bị cho các bạn học viên kiến thức Anh ngữ sâu rộng, phát triển đồng bộ các kỹ năng cả về từ vựng, ngữ pháp, phát âm chuẩn để có thể thành thạo sử dụng tiếng Anh. Giúp học viên xây dựng nền tảng tiếng Anh học thuật vững chắc.</p>\n<h4>A. Lợi ích khóa học</h4>\n<ul>\n<li>Luyện tập khả năng phát âm khó và phức tạp hơn như nối âm, ngữ điệu, nói câu dài và đoạn văn.</li>\n<li>Tích lũy từ vựng học thuật nâng cao theo chủ đề.</li>\n<li>Cải thiện hệ thống ngữ pháp nâng cao sử dụng trong IELTS.</li>\n<li>Làm quen các dạng đề cơ bản của đề thi IELTS.</li>\n<li>Thành thạo kỹ thuật bắt \"Keyword\" trong bài Reading.</li>\n<li>Luyện thi 4 kỹ năng: Nghe, Nói, Đọc, Viết ở mức độ trung bình, phù hợp với học viên trình độ IELTS đầu vào 3.5-4.0 IELTS.</li>\n</ul>\n<h4>B. Giáo trình & Nội dung</h4>\n<p><strong>Giáo trình:</strong> Mindset For IELTS (Cambridge), Bridge to IELTS, IELTS Express, National GeoGraphic IELTS Express (Intermediate & Upper - Intermediate),…</p>\n<p><strong>Thời lượng:</strong> 20 buổi (18 buổi học + 1 buổi midterm test + 1 buổi final test)</p>\n<ul>\n<li><strong>Từ vựng:</strong> 300 từ vựng thuộc 10 chủ đề phổ biến khác nhau: daily life, house and home, travel and holidays, food, health and medicine, language,...</li>\n<li><strong>Ngữ pháp:</strong> Hệ thống các điểm ngữ pháp căn bản cho bài thi IELTS. Cung cấp các hướng dẫn ngữ pháp quan trọng từ đại học Cambridge. Học viên được thực hành qua các bài tập về các về: thì của động từ, số đếm, câu điều kiện, mệnh đề, ...</li>\n<li><strong>Phát âm:</strong> Chuẩn hóa hệ thống phát âm, sắp xếp ý tưởng, vận dụng từ vựng, đặc biệt nhấn mạnh vào những phần học viên hay mắc lỗi.</li>\n<li><strong>Kỹ năng:</strong> Học viên sẽ được làm quen với các dạng câu hỏi khác nhau trong phần thi IELTS Listening và IELTS Reading: Gap fills, multiple choice, classification, labeling a diagram,… và một số chiến lược làm bài cơ bản. Luyện tập nói những câu cơ bản trong chủ đề hằng ngày hay xuất hiện ở phần Part 1 IELTS Speaking. Giới thiệu về Writing task 1, thực hành viết câu đơn giản và note-taking trong quá trình học. Học viên được luyện cách so sánh đơn giản và miêu tả thông tin từ biểu đồ.</li>\n</ul>\n<h4>C. Bài tập và Bổ trợ</h4>\n<p><strong>Tests:</strong> Mini skill test (online and offline): 15 tests, Midterm test + Final test (offline): 2 tests</p>\n<p><strong>Bổ trợ:</strong> Bổ trợ: 1 buổi/tuần</p>\n<p><strong>Tài liệu:</strong> Mindset for IELTS 1, Complete IELTS band 4.0-5.0</p>\n<h4>D. Mô hình lớp học</h4>\n<p><strong>Mô hình:</strong> 1 giảng viên - (10-12) học viên</p>\n<ul>\n<li>Học viên sau khi lên lớp phải hoàn thành đầy đủ bài tập về nhà trước buổi học kỹ năng đó tiếp theo.</li>\n<li>Trong mỗi buổi học, học viên được yêu cầu ghi chép theo chỉ dẫn của giảng viên. Học viên phải tích cực tham gia các hoạt động nhóm trên lớp để đạt kết quả tốt nhất.</li>\n<li>Học viên viết lại hoặc ghi âm lại bài nói nếu được giáo viên yêu cầu.</li>\n<li>Trong quá trình làm bài tập ở nhà, tất cả những thắc mắc đều được giáo viên trực tiếp giải đáp bằng điện thoại, email hoặc Zalo group lớp. Các câu hỏi dài hoặc cần ví dụ minh hoạ cụ thể sẽ được giải đáp bằng email.</li>\n</ul>\n', NULL, 'intermediate', '3.5', '4.5', 4500000.00, 20, '2026-08-22', '2029-08-22', 'active', '2026-08-19 15:14:55', '2026-08-21 23:31:42'),
(8, 'IELTS JUNIOR', '<h4>Giới thiệu khóa học</h4>\n<p>Khóa học dành cho các bạn học viên mong muốn chinh phục IELTS 5.5-6.0, phát triển tất cả các kỹ năng toàn diện để học viên dễ dàng nâng cao điểm số IELTS của mình.</p>\n<h4>A. Lợi ích khóa học</h4>\n<ul>\n<li>Khóa học được thiết kế đặc biệt, tập trung vào luyện thi đọc học thuật, viết luận văn, phát triển kỹ năng nghe - nói, giúp học viên xây dựng được chiến lược làm bài thi hiệu quả.</li>\n<li>Học viên được trải nghiệm các bài thi thử thường xuyên theo tuần/ quý, từ đó dễ dàng chinh phục mục tiêu 4.5 - 6.0 IELTS.</li>\n<li>Cải thiện từ vựng, ngữ pháp, phát âm IELTS và sự linh hoạt khi áp dụng Speaking & Writing.</li>\n<li>Cải thiện khả năng Listening thông qua luyện tập các dạng đề chính.</li>\n<li>Tập trung cải thiện từ vựng và sự thành thạo khi luyện Speaking.</li>\n<li>Phân tích và áp dụng thành thạo kỹ thuật làm bài Reading & Listening cho tất cả các dạng đề.</li>\n</ul>\n<h4>B. Giáo trình & Nội dung</h4>\n<p><strong>Giáo trình:</strong> Mindset for IELTS (Cambridge), Complete IELTS, Cambridge 10-17,…</p>\n<p><strong>Thời lượng:</strong> 30 buổi (28 buổi học + 1 buổi midterm test + 1 buổi final test)</p>\n<ul>\n<li><strong>Từ vựng:</strong> 150 từ vựng thuộc 08 chủ đề phổ biến khác nhau: relationships, places and building, food and drink, leisure time, nature world,...</li>\n<li><strong>Ngữ pháp:</strong> Hệ thống các điểm ngữ pháp căn bản cho bài thi IELTS: thì của động từ, số đếm, câu điều kiện, mệnh đề.... cung cấp các hướng dẫn ngữ pháp quan trọng từ đại học Cambridge.</li>\n<li><strong>Phát âm:</strong> Chuẩn hóa hệ thống phát âm, sắp xếp ý tưởng, vận dụng từ vựng, đặc biệt nhấn mạnh vào những phần học viên hay mắc lỗi.</li>\n<li><strong>Kỹ năng:</strong> Học viên sẽ được thực hành với các dạng câu hỏi khác nhau trong phần thi IELTS Listening và IELTS Reading: Gap fills, multiple choice, classification, labeling a diagram,… và một số chiến lược làm bài hiệu quả. Tập trung chuyên sâu vào Speaking part 1 và 2. Hướng dẫn chiến thuật làm bài, cấu trúc câu trả lời, sắp xếp ý tưởng, sử dụng từ vựng. Ngoài ra, học viên được giới thiệu cơ bản về part 3 trong thời gian thực hành trên lớp. Khóa học giới thiệu về Writing task 1, task 2 và chiến lược làm bài cơ bản. Luyện tập viết task 1 cho 2 dạng: pie chart và line/bar graph dưới dạng các câu so sánh cơ bản. Thực hành viết task 2 dạng Problem – Solution.</li>\n</ul>\n<h4>C. Bài tập và Bổ trợ</h4>\n<p><strong>Tests:</strong> Mini skill test (online and offline): 20 tests, Midterm test + Final test (offline): 2 tests</p>\n<p><strong>Bổ trợ:</strong> Bổ trợ: 1 buổi/tuần</p>\n<p><strong>Tài liệu:</strong> Mindset for IELTS 2, Complete IELTS band 5.0-6.5, Cambridge IELTS (10-17)</p>\n<h4>D. Mô hình lớp học</h4>\n<p><strong>Mô hình:</strong> 1 giảng viên - (10-12) học viên</p>\n<ul>\n<li>Học viên sau khi lên lớp phải hoàn thành đầy đủ bài tập về nhà trước buổi học kỹ năng đó tiếp theo.</li>\n<li>Trong mỗi buổi học, học viên được yêu cầu ghi chép theo chỉ dẫn của giảng viên. Học viên phải tích cực tham gia các hoạt động nhóm trên lớp để đạt kết quả tốt nhất.</li>\n<li>Học viên viết lại hoặc ghi âm lại bài nói nếu được giáo viên yêu cầu.</li>\n<li>Trong quá trình làm bài tập ở nhà, tất cả những thắc mắc đều được giáo viên trực tiếp giải đáp bằng điện thoại, email hoặc Zalo group lớp. Các câu hỏi dài hoặc cần ví dụ minh hoạ cụ thể sẽ được giải đáp bằng email.</li>\n</ul>\n', NULL, 'intermediate', '4.5', '5.5', 5000000.00, 30, '2026-08-22', '2029-08-22', 'active', '2026-08-19 15:14:55', '2026-08-21 23:31:42'),
(9, 'IELTS SENIOR', '<h4>Giới thiệu khóa học</h4>\n<p>Khóa học giúp tối ưu hóa điểm thi từng kỹ năng chuyên nghiệp, phát triển toàn diện cả 4 kỹ năng Nghe, Nói, Đọc, Viết qua việc cọ xát liên tục bằng các bài thi thử, phát triển vốn từ vựng theo chủ đề, từ đó tăng cường khả năng nghe, nói, phản xạ Anh ngữ và tự tin đối diện với giám khảo chấm thi, dễ dàng chinh phục mục tiêu.</p>\n<h4>A. Lợi ích khóa học</h4>\n<ul>\n<li>Tăng tốc cải thiện hệ thống từ vựng, ngữ pháp và phát âm để tăng tốc điểm số.</li>\n<li>Tăng cường và cải thiện khả năng Listening thông qua luyện tập tăng tốc độ nghe và luyện tập các dạng đề.</li>\n<li>Tăng cường khả năng Speaking với tất cả các topic thông dụng nhất; luyện nói, thuyết trình, thảo luận các chủ đề chính.</li>\n<li>Áp dụng chiến lược, chiến thuật đơn giản, đạt điểm cao trong quá trình làm đề thi.</li>\n<li>Sử dụng nhiều tài liệu và gói học bổ trợ như: tài liệu bổ trợ, giáo viên hướng dẫn bổ trợ giúp học viên có thêm nhiều thời gian học.</li>\n</ul>\n<h4>B. Giáo trình & Nội dung</h4>\n<p><strong>Giáo trình:</strong> Mindset for IELTS (Cambridge), Complete IELTS, Cambridge 10-17, National Geographic Achieve IELTS 1,….</p>\n<p><strong>Thời lượng:</strong> 35 buổi (33 buổi học + 1 buổi midterm test + 1 buổi final test)</p>\n<ul>\n<li><strong>Từ vựng:</strong> Phát triển vốn từ vựng với các chủ đề thường gặp xuyên suốt 35 bài học tại lớp. Cung cấp các từ vựng phổ biến bổ trợ luyện tập Speaking.</li>\n<li><strong>Ngữ pháp:</strong> Bổ sung những điểm ngữ pháp nâng cao, xen kẽ các điểm ngữ pháp cần thiết giúp nâng cao điểm Writing và Speaking trên 6.5.</li>\n<li><strong>Phát âm:</strong> Chuẩn hóa hệ thống phát âm, sắp xếp ý tưởng, vận dụng từ vựng, đặc biệt nhấn mạnh vào những phần học viên hay mắc lỗi.</li>\n<li><strong>Kỹ năng:</strong> Toàn bộ các dạng câu hỏi trong bài thi Listening và Reading đều được luyện tập theo các chủ đề với độ dài và độ khó như bài thi thật. Học viên được luyện tập cả 3 phần trong bài thi Speaking vào mỗi buổi học nhằm biết được phương pháp hình thành nên bài nói theo đúng format bài thi IELTS. Hướng dẫn nhận dạng tất cả các dạng câu hỏi và cách thức xây dựng câu trả lời để đạt điểm tối đa trong phần thi Speaking. Khóa học sẽ tập trung vào tất cả các dạng bài Writing reports và essays, cách sử dụng các điểm từ ngữ để làm bài viết trở nên mượt mà hơn và xây dựng được vốn từ vựng theo từng chủ đề. Học viên sẽ được thực hành 6 bài viết Task 1 và 4 bài viết Task 2 do giảng viên trực tiếp chấm điểm và nhận xét.</li>\n</ul>\n<h4>C. Bài tập và Bổ trợ</h4>\n<p><strong>Tests:</strong> Mini skill test (online and offline): 25 tests, Midterm test + Final test (offline): 2 tests</p>\n<p><strong>Bổ trợ:</strong> Bổ trợ: 1 buổi/tuần</p>\n<p><strong>Tài liệu:</strong> Mindset for IELTS 3, Complete IELTS band 6.5-7.5, Cambridge IELTS (10-17), TEST builder 2</p>\n<h4>D. Mô hình lớp học</h4>\n<p><strong>Mô hình:</strong> 1 giảng viên - (9-10) học viên</p>\n<ul>\n<li>Học viên sau khi lên lớp phải hoàn thành đầy đủ bài tập về nhà trước buổi học kỹ năng đó tiếp theo.</li>\n<li>Trong mỗi buổi học, học viên được yêu cầu ghi chép theo chỉ dẫn của giảng viên. Học viên phải tích cực tham gia các hoạt động nhóm trên lớp để đạt kết quả tốt nhất.</li>\n<li>Học viên viết lại hoặc ghi âm lại bài nói nếu được giáo viên yêu cầu.</li>\n<li>Trong quá trình làm bài tập ở nhà, tất cả những thắc mắc đều được giáo viên trực tiếp giải đáp bằng điện thoại, email hoặc Zalo group lớp. Các câu hỏi dài hoặc cần ví dụ minh hoạ cụ thể sẽ được giải đáp bằng email.</li>\n</ul>\n', NULL, 'advanced', '5.5', '6.5', 5500000.00, 35, '2026-08-22', '2029-08-22', 'active', '2026-08-19 15:14:55', '2026-08-21 23:14:29'),
(10, 'IELTS EXPERT', '<h4>Giới thiệu khóa học</h4>\n<p>Khóa học dành cho các bạn có vốn kiến thức tốt về cả tiếng Anh và format kỳ thi IELTS, mong muốn đạt mức điểm cao, sử dụng tiếng Anh trôi chảy hơn để phục vụ các mục đích đi du học, xin học bổng.</p>\n<h4>A. Lợi ích khóa học</h4>\n<ul>\n<li>Khóa học tập trung phát triển các kỹ năng tiếng Anh học thuật nâng cao; Viết luận, Nghe, Nói, Phản xạ Anh ngữ.</li>\n<li>Khóa học tập trung vào luyện tập các dạng bài thi sát với bài thi thật và khó hơn, lạ hơn, để giúp học viên tự tin khi đi thi và đạt điểm số cao từ 7.0 – 7.5 trong kỳ thi IELTS.</li>\n<li>Học viên được chỉnh sửa Ngữ âm và luyện tập sử dụng các cách diễn đạt nâng cao một cách tự nhiên để đạt điểm số cao trong phần thi Nói.</li>\n</ul>\n<h4>B. Giáo trình & Nội dung</h4>\n<p><strong>Giáo trình:</strong> Mindset for IELTS (Cambridge), Complete IELTS, Cambridge 10-17, McMillan Improve your Skills for IELTS 7.0,…</p>\n<p><strong>Thời lượng:</strong> 20 buổi (18 buổi học + 1 buổi midterm test + 1 buổi final test)</p>\n<ul>\n<li><strong>Từ vựng:</strong> Phát triển vốn từ vựng với các chủ đề thường gặp xuyên suốt 20 bài học tại lớp. Cung cấp các từ vựng phổ biến bổ trợ luyện tập Speaking.</li>\n<li><strong>Ngữ pháp:</strong> Bổ sung những điểm ngữ pháp nâng cao, xen kẽ các điểm ngữ pháp cần thiết giúp nâng cao điểm Writing và Speaking trên 7.0.</li>\n<li><strong>Phát âm:</strong> Chuẩn hóa hệ thống phát âm, sắp xếp ý tưởng, vận dụng từ vựng đắt giá, đặc biệt nhấn mạnh vào những phần học viên hay mắc lỗi.</li>\n<li><strong>Kỹ năng:</strong> Toàn bộ các dạng câu hỏi trong bài thi Listening và Reading đều được luyện tập theo các chủ đề với độ dài và độ khó như bài thi thật. Học viên được luyện tập cả 3 phần trong bài thi Speaking vào mỗi buổi học nhằm biết được phương pháp hình thành nên bài nói theo đúng format bài thi IELTS. Hướng dẫn nhận dạng tất cả các dạng câu hỏi và cách thức xây dựng câu trả lời để đạt điểm tối đa trong phần thi Speaking. Khóa học sẽ tập trung vào tất cả các dạng bài Writing reports và essays, cách sử dụng các điểm từ ngữ để làm bài viết trở nên mượt mà hơn và xây dựng được vốn từ vựng theo từng chủ đề. Học viên sẽ được thực hành 6 bài viết Task 1 và 4 bài viết Task 2 do giảng viên trực tiếp chấm điểm và nhận xét.</li>\n</ul>\n<h4>C. Bài tập và Bổ trợ</h4>\n<p><strong>Tests:</strong> Mini skill test (online and offline): 15 tests, Midterm test + Final test (offline): 2 tests</p>\n<p><strong>Bổ trợ:</strong> Bổ trợ: 1 buổi/tuần</p>\n<p><strong>Tài liệu:</strong> Mindset for IELTS 3, Complete IELTS band 6.5-7.5, Cambridge IELTS (10-17), TEST builder 2</p>\n<h4>D. Mô hình lớp học</h4>\n<p><strong>Mô hình:</strong> 1 giảng viên - (9-10) học viên</p>\n<ul>\n<li>Học viên sau khi lên lớp phải hoàn thành đầy đủ bài tập về nhà trước buổi học kỹ năng đó tiếp theo.</li>\n<li>Trong mỗi buổi học, học viên được yêu cầu ghi chép theo chỉ dẫn của giảng viên. Học viên phải tích cực tham gia các hoạt động nhóm trên lớp để đạt kết quả tốt nhất.</li>\n<li>Học viên viết lại hoặc ghi âm lại bài nói nếu được giáo viên yêu cầu.</li>\n<li>Trong quá trình làm bài tập ở nhà, tất cả những thắc mắc đều được giáo viên trực tiếp giải đáp bằng điện thoại, email hoặc Zalo group lớp. Các câu hỏi dài hoặc cần ví dụ minh hoạ cụ thể sẽ được giải đáp bằng email.</li>\n</ul>\n', NULL, 'advanced', '6.5', '7.0', 6000000.00, 20, '2026-08-22', '2029-08-22', 'active', '2026-08-19 15:14:55', '2026-08-21 23:14:29'),
(11, 'IELTS MASTER', '<h4>Giới thiệu khóa học</h4>\n<p>Khóa học cung cấp cho các bạn học viên phương pháp, bí quyết làm bài ưu việt cho từng dạng bài thi cụ thể. Đồng thời, phát triển khả năng Anh ngữ vượt trội giúp học viên tự tin đi du học, tham gia giảng dạy hoặc phục vụ công việc.</p>\n<h4>A. Lợi ích khóa học</h4>\n<ul>\n<li>Ôn luyện kỹ chiến dịch làm từng dạng bài trong đề thi IELTS, tập trung chuyên sâu vào 2 kỹ năng Speaking & Writing.</li>\n<li>Chú trọng phân tích các lỗi hay mắc phải ở band 6.5-7.0 IELTS để có hướng cải thiện để đạt được 7.5+ IELTS.</li>\n<li>Tăng ít nhất 700 từ vựng và cấu trúc ngữ pháp học thuật để đạt band 7.5+ IELTS.</li>\n<li>Thực hành luyện tập cả 4 kỹ năng ngay trên lớp.</li>\n<li>Áp dụng chiến lược, chiến thuật để đạt band 7.5+.</li>\n<li>Học viên được hoàn thiện ngữ âm, được giáo viên bản ngữ hướng dẫn các cách diễn đạt với ngôn ngữ và thành ngữ phong phú, nâng cao và tự nhiên.</li>\n</ul>\n<h4>B. Giáo trình & Nội dung</h4>\n<p><strong>Giáo trình:</strong> Mindset for IELTS (Cambridge), Complete IELTS, Cambridge 10-17, McMillan Direct to IELTS,…</p>\n<p><strong>Thời lượng:</strong> 20 buổi (18 buổi học + 1 buổi midterm test + 1 buổi final test)</p>\n<ul>\n<li><strong>Từ vựng:</strong> Nâng cấp 300 từ vựng theo chủ đề.</li>\n<li><strong>Ngữ pháp:</strong> Bổ sung những điểm ngữ pháp nâng cao.</li>\n<li><strong>Phát âm:</strong> Nhấn mạnh vào những phần học viên hay mắc lỗi. Tham gia mock-test liên tục.</li>\n<li><strong>Kỹ năng:</strong> Toàn bộ các dạng câu hỏi trong bài thi Listening và Reading đều được luyện tập theo các chủ đề với độ dài và độ khó như bài thi thật. Học viên sẽ được thực hành 8 bài viết Task 1 và 8 bài viết Task 2 do giảng viên trực tiếp chấm điểm và nhận xét.</li>\n</ul>\n<h4>C. Bài tập và Bổ trợ</h4>\n<p><strong>Tests:</strong> Mini skill test (online and offline): 15 tests, Midterm test + Final test (offline): 2 tests</p>\n<p><strong>Bổ trợ:</strong> Bổ trợ: 1 buổi/tuần</p>\n<p><strong>Tài liệu:</strong> The official Cambridge Guide to IELTS, Road to IELTS</p>\n<h4>D. Mô hình lớp học</h4>\n<p><strong>Mô hình:</strong> 1 giảng viên - (5-6) học viên</p>\n<ul>\n<li>Học viên sau khi lên lớp phải hoàn thành đầy đủ bài tập về nhà trước buổi học kỹ năng đó tiếp theo.</li>\n<li>Trong mỗi buổi học, học viên được yêu cầu ghi chép theo chỉ dẫn của giảng viên. Học viên phải tích cực tham gia các hoạt động nhóm trên lớp để đạt kết quả tốt nhất.</li>\n</ul>\n', NULL, 'advanced', '7.0', '7.5', 7000000.00, 20, '2026-08-22', '2029-08-22', 'active', '2026-08-19 15:14:55', '2026-08-21 23:31:42'),
(1000, 'Regression Course', NULL, NULL, 'beginner', NULL, NULL, 1000.00, NULL, NULL, NULL, 'active', '2026-09-01 14:51:29', NULL),
(1001, 'Att Course', NULL, NULL, 'beginner', NULL, NULL, 1000.00, NULL, NULL, NULL, 'active', '2026-09-01 14:51:29', NULL),
(1003, 'Conflict Course 6a968401de2ef', NULL, NULL, 'beginner', NULL, NULL, 3000000.00, NULL, NULL, NULL, 'active', '2026-09-01 14:51:29', NULL),
(1004, 'Grade Course', NULL, NULL, 'beginner', NULL, NULL, 1000.00, NULL, NULL, NULL, 'active', '2026-09-01 14:51:29', NULL),
(1005, 'Session Progress Course', NULL, NULL, 'beginner', NULL, NULL, 1000.00, NULL, NULL, NULL, 'active', '2026-09-01 14:51:29', NULL),
(1006, 'Regression Course', NULL, NULL, 'beginner', NULL, NULL, 1000.00, NULL, NULL, NULL, 'active', '2026-09-01 14:55:20', NULL),
(1009, 'Conflict Course 6a9684e905836', NULL, NULL, 'beginner', NULL, NULL, 3000000.00, NULL, NULL, NULL, 'active', '2026-09-01 14:55:21', NULL);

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
(12, 6, 9, NULL, '2026-08-19 15:43:52', 'active'),
(18, 9, 7, NULL, '2026-08-19 15:43:52', 'active'),
(26, 13, 11, NULL, '2026-08-19 15:43:52', 'active'),
(28, 26, 8, NULL, '2026-08-19 15:50:16', 'active'),
(30, 27, 8, NULL, '2026-08-19 15:50:16', 'active'),
(35, 31, 7, NULL, '2026-08-19 15:50:16', 'active'),
(42, 36, 7, NULL, '2026-08-19 15:50:16', 'active'),
(44, 37, 11, NULL, '2026-08-19 15:50:16', 'active'),
(54, 44, 8, NULL, '2026-08-19 15:50:16', 'active'),
(58, 46, 8, NULL, '2026-08-19 15:50:16', 'active'),
(59, 47, 11, NULL, '2026-08-19 15:50:16', 'active'),
(61, 48, 11, NULL, '2026-08-19 15:50:16', 'active'),
(66, 51, 10, NULL, '2026-08-19 15:50:16', 'active'),
(67, 52, 8, NULL, '2026-08-19 15:50:16', 'active'),
(70, 54, 7, NULL, '2026-08-19 15:50:16', 'active'),
(72, 55, 7, NULL, '2026-08-19 15:50:16', 'active'),
(74, 56, 8, NULL, '2026-08-19 15:50:16', 'active'),
(76, 57, 10, NULL, '2026-08-19 15:50:16', 'active'),
(78, 59, 5, 12, '2026-08-19 15:50:16', 'active'),
(214, 32, 4, 10, '2026-08-25 18:39:38', 'active'),
(215, 45, 4, 10, '2026-08-25 18:39:38', 'active'),
(216, 4, 4, 10, '2026-08-25 18:39:38', 'active'),
(217, 5, 4, 10, '2026-08-25 18:39:38', 'active'),
(218, 40, 4, 11, '2026-08-25 18:39:38', 'active'),
(219, 58, 4, 11, '2026-08-25 18:39:38', 'active'),
(220, 60, 4, 11, '2026-08-25 18:39:38', 'active'),
(221, 10, 4, 26, '2026-08-25 18:39:38', 'active'),
(222, 61, 4, 26, '2026-08-25 18:39:38', 'active'),
(223, 62, 4, 26, '2026-08-25 18:39:38', 'active'),
(224, 3, 5, 12, '2026-08-25 18:39:38', 'active'),
(225, 8, 5, 12, '2026-08-25 18:39:38', 'active'),
(226, 11, 5, 12, '2026-08-25 18:39:38', 'active'),
(227, 33, 5, 12, '2026-08-25 18:39:38', 'active'),
(228, 38, 5, 12, '2026-08-25 18:39:38', 'active'),
(229, 43, 5, 12, '2026-08-25 18:39:38', 'active'),
(230, 49, 5, 12, '2026-08-25 18:39:38', 'active'),
(231, 24, 5, 12, '2026-08-25 18:39:38', 'active'),
(232, 30, 5, 13, '2026-08-25 18:39:38', 'active'),
(233, 28, 5, 13, '2026-08-25 18:39:38', 'active'),
(234, 29, 5, 13, '2026-08-25 18:39:38', 'active'),
(235, 35, 5, 27, '2026-08-25 18:39:38', 'active'),
(236, 63, 5, 29, '2026-08-25 18:39:38', 'active'),
(237, 39, 5, 30, '2026-08-25 18:39:38', 'active'),
(238, 41, 5, 30, '2026-08-25 18:39:38', 'active'),
(239, 7, 6, 14, '2026-08-25 18:39:38', 'active'),
(240, 12, 6, 14, '2026-08-25 18:39:38', 'active'),
(241, 34, 6, 14, '2026-08-25 18:39:38', 'active'),
(242, 42, 6, 14, '2026-08-25 18:39:38', 'active'),
(243, 64, 6, 14, '2026-08-25 18:39:38', 'active'),
(244, 50, 6, 15, '2026-08-25 18:39:38', 'active'),
(245, 53, 6, 28, '2026-08-25 18:39:38', 'active'),
(246, 3, 4, 10, '2026-09-01 13:35:00', 'active'),
(247, 70, 1004, 1004, '2026-09-01 14:51:29', 'active'),
(248, 71, 1004, 1004, '2026-09-01 14:51:29', 'active'),
(249, 79, 1009, 1009, '2026-09-01 14:55:21', 'active');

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
  `class_session_id` int(10) UNSIGNED DEFAULT NULL COMMENT 'Ca học được gắn với bài học',
  `status` enum('upcoming','taught','cancelled') NOT NULL DEFAULT 'upcoming' COMMENT 'Trạng thái buổi học',
  `is_public` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lessons`
--

INSERT INTO `lessons` (`id`, `course_id`, `class_id`, `title`, `content`, `video_url`, `order_num`, `lesson_date`, `class_session_id`, `status`, `is_public`, `created_at`, `updated_at`) VALUES
(4, 5, 30, 'Bài 1-Hello', NULL, NULL, 14, '2026-09-22', 236, 'taught', 1, '2026-08-23 15:38:10', '2026-08-31 15:05:10'),
(100, 4, 10, 'Lesson 1: Introduction to IELTS Listening', 'Overview of the Listening section and question types.', NULL, 1, '2026-08-01', NULL, 'taught', 0, '2026-08-25 18:39:38', NULL),
(101, 4, 10, 'Lesson 2: Sentence Completion & Table Completion', 'Strategies for matching and completing tables.', NULL, 2, '2026-08-08', NULL, 'taught', 0, '2026-08-25 18:39:38', NULL),
(102, 4, 10, 'Lesson 3: Map Labelling Techniques', 'Vocabulary for directions and maps in Section 2.', NULL, 3, '2026-08-15', NULL, 'taught', 0, '2026-08-25 18:39:38', NULL),
(140, 6, 14, 'Lesson 1: IELTS Writing Task 1 Overview', 'Introduction to academic charts and tables.', NULL, 1, '2026-08-01', NULL, 'taught', 0, '2026-08-25 18:39:38', NULL),
(141, 6, 14, 'Lesson 2: Writing Task 1 Line Graph & Bar Chart', 'Describing trends, increases, and decreases.', NULL, 2, '2026-08-08', NULL, 'taught', 0, '2026-08-25 18:39:38', NULL),
(142, 6, 14, 'Lesson 3: Writing Task 1 Pie Chart & Process Diagram', 'Comparing data and describing steps.', NULL, 3, '2026-08-15', NULL, 'taught', 0, '2026-08-25 18:39:38', NULL),
(396, 5, 12, 'Lesson 2', NULL, NULL, 2, '2026-08-26', 39, 'taught', 1, '2026-08-31 15:36:50', NULL),
(397, 5, 12, 'Lesson 1', NULL, NULL, 1, '2026-08-24', 38, 'taught', 1, '2026-08-31 15:39:59', NULL),
(398, 5, 12, 'Lesson 3', NULL, NULL, 3, '2026-08-28', 40, 'taught', 1, '2026-09-01 14:04:14', NULL),
(399, 1001, 1001, 'Att Lesson 1', NULL, NULL, 1, '2026-09-01', NULL, 'taught', 0, '2026-09-01 14:51:29', NULL);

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
(3, 1002, 'Syllabus PDF', 'uploads/test.pdf', 'application/pdf', 102400, '2026-09-01 14:51:29'),
(4, 1008, 'Syllabus PDF', 'uploads/test.pdf', 'application/pdf', 102400, '2026-09-01 14:55:20');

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
-- Table structure for table `payment_settings`
--

CREATE TABLE `payment_settings` (
  `id` int(10) UNSIGNED NOT NULL,
  `bank_name` varchar(100) DEFAULT 'MB Bank (Ngân hàng Quân Đội)',
  `bank_account_number` varchar(50) DEFAULT '0988888888',
  `bank_account_holder` varchar(100) DEFAULT 'TRUNG TAM ANH NGU IELTS LOGIN',
  `qr_image_url` varchar(500) DEFAULT NULL,
  `note` text DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payment_settings`
--

INSERT INTO `payment_settings` (`id`, `bank_name`, `bank_account_number`, `bank_account_holder`, `qr_image_url`, `note`, `updated_at`) VALUES
(1, 'MB Bank (Ngân hàng Quân Đội)', '0988888888', 'TRUNG TAM ANH NGU IELTS LOGIN', NULL, 'Vui lòng ghi đúng cú pháp chuyển khoản để hệ thống tự động nhận diện và phê duyệt nhanh chóng.', '2026-09-01 13:27:53');

-- --------------------------------------------------------

--
-- Table structure for table `quizzes`
--

CREATE TABLE `quizzes` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `category` enum('exercise','test') NOT NULL DEFAULT 'exercise',
  `skill_type` enum('listening','reading','writing') NOT NULL,
  `pdf_url` varchar(500) NOT NULL,
  `audio_url` varchar(500) DEFAULT NULL,
  `max_attempts` tinyint(3) UNSIGNED NOT NULL DEFAULT 1,
  `show_result` tinyint(1) NOT NULL DEFAULT 1,
  `pass_score` decimal(4,1) NOT NULL DEFAULT 5.0,
  `due_date` datetime DEFAULT NULL,
  `access_code` char(5) DEFAULT NULL,
  `duration_minutes` int(11) NOT NULL DEFAULT 0,
  `audio_max_plays` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `writing_task_count` tinyint(3) UNSIGNED DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 0,
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `quizzes`
--

INSERT INTO `quizzes` (`id`, `title`, `description`, `category`, `skill_type`, `pdf_url`, `audio_url`, `max_attempts`, `show_result`, `pass_score`, `due_date`, `access_code`, `duration_minutes`, `audio_max_plays`, `writing_task_count`, `is_active`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 'IELTS Listening Practice Test 1 - Academic & General', 'Bộ đề chuẩn phục vụ kiểm tra và đánh giá năng lực học viên.', 'test', 'listening', 'uploads/quiz/pdf/quiz_pdf_6a9276fc0a37d6.71133522.pdf', 'uploads/quiz/audio/quiz_audio_6a927771a66879.26255708.mp3', 1, 1, 5.5, '2026-09-30 23:59:00', '12345', 40, 1, NULL, 1, 2, '2026-08-29 12:52:10', '2026-08-29 13:08:49'),
(2, 'IELTS Academic Reading Practice Test 1 - Full Test', 'Bộ đề chuẩn phục vụ kiểm tra và đánh giá năng lực học viên.', 'test', 'reading', 'uploads/quiz/pdf/placeholder.pdf', NULL, 1, 1, 6.0, '2026-10-05 23:59:00', '12345', 60, 0, NULL, 1, 2, '2026-08-29 12:52:10', NULL),
(3, 'IELTS Academic Writing Practice Test 1 - Tasks 1 & 2', 'Bộ đề chuẩn phục vụ kiểm tra và đánh giá năng lực học viên.', 'test', 'writing', 'uploads/quiz/pdf/placeholder.pdf', NULL, 1, 0, 5.0, '2026-10-10 23:59:00', '12345', 60, 0, 2, 1, 2, '2026-08-29 12:52:10', NULL),
(4, 'Regression Quiz', NULL, 'exercise', 'reading', '', NULL, 1, 1, 5.0, NULL, NULL, 0, 0, NULL, 1, NULL, '2026-09-01 14:51:29', NULL),
(6, 'Regression Quiz', NULL, 'exercise', 'reading', '', NULL, 1, 1, 5.0, NULL, NULL, 0, 0, NULL, 1, NULL, '2026-09-01 14:55:20', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `quiz_answers`
--

CREATE TABLE `quiz_answers` (
  `id` int(10) UNSIGNED NOT NULL,
  `section_id` int(10) UNSIGNED NOT NULL,
  `question_num` smallint(5) UNSIGNED NOT NULL,
  `answer_text` varchar(500) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `quiz_answers`
--

INSERT INTO `quiz_answers` (`id`, `section_id`, `question_num`, `answer_text`) VALUES
(41, 8, 1, 'TRUE'),
(42, 8, 2, 'FALSE'),
(43, 8, 3, 'NOT GIVEN'),
(44, 8, 4, 'TRUE'),
(45, 8, 5, 'FALSE'),
(46, 8, 6, 'TRUE'),
(47, 8, 7, 'NOT GIVEN'),
(48, 9, 1, 'clay'),
(49, 9, 2, 'wood'),
(50, 9, 3, 'temperatures'),
(51, 9, 4, 'glazing'),
(52, 9, 5, 'decoration'),
(53, 9, 6, 'export'),
(54, 10, 1, 'vi'),
(55, 10, 2, 'iii'),
(56, 10, 3, 'viii'),
(57, 10, 4, 'i'),
(58, 10, 5, 'v'),
(59, 10, 6, 'vii'),
(60, 10, 7, 'iv'),
(61, 11, 1, 'YES'),
(62, 11, 2, 'NO'),
(63, 11, 3, 'YES'),
(64, 11, 4, 'NOT GIVEN'),
(65, 11, 5, 'NO'),
(66, 11, 6, 'YES'),
(67, 12, 1, 'A'),
(68, 12, 2, 'C'),
(69, 12, 3, 'D'),
(70, 12, 4, 'B'),
(71, 12, 5, 'A'),
(72, 12, 6, 'C'),
(73, 13, 1, 'B'),
(74, 13, 2, 'D'),
(75, 13, 3, 'F'),
(76, 14, 1, 'fossil fuels'),
(77, 14, 2, 'greenhouse gas'),
(78, 14, 3, 'global warming'),
(79, 14, 4, 'solar radiation'),
(80, 14, 5, 'renewable energy'),
(161, 29, 1, 'Clarke'),
(162, 29, 2, '0412345678'),
(163, 29, 3, '15 October'),
(164, 29, 4, 'post office'),
(165, 29, 5, 'airport'),
(166, 30, 1, 'B'),
(167, 30, 2, 'A'),
(168, 30, 3, 'C'),
(169, 30, 4, 'B'),
(170, 30, 5, 'A'),
(171, 31, 1, 'F'),
(172, 31, 2, 'H'),
(173, 31, 3, 'A'),
(174, 31, 4, 'D'),
(175, 31, 5, 'C'),
(176, 32, 1, 'A'),
(177, 32, 2, 'C'),
(178, 32, 3, 'E'),
(179, 32, 4, 'F'),
(180, 32, 5, 'H'),
(181, 33, 1, 'C'),
(182, 33, 2, 'B'),
(183, 33, 3, 'A'),
(184, 33, 4, 'C'),
(185, 33, 5, 'B'),
(186, 34, 1, 'B'),
(187, 34, 2, 'D'),
(188, 34, 3, 'A'),
(189, 34, 4, 'C'),
(190, 34, 5, 'E'),
(191, 35, 1, 'agriculture'),
(192, 35, 2, 'soil erosion'),
(193, 35, 3, 'wind'),
(194, 35, 4, 'nutrients'),
(195, 35, 5, 'production'),
(196, 35, 6, 'insects'),
(197, 35, 7, 'predators'),
(198, 35, 8, 'diversity'),
(199, 35, 9, 'chemicals'),
(200, 35, 10, 'policy');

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
  `score` decimal(4,1) DEFAULT NULL,
  `started_at` datetime NOT NULL DEFAULT current_timestamp(),
  `submitted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `quiz_attempts`
--

INSERT INTO `quiz_attempts` (`id`, `quiz_id`, `student_id`, `total_questions`, `correct_count`, `score`, `started_at`, `submitted_at`) VALUES
(1, 2, 3, 40, 1, 0.3, '2026-08-29 12:54:10', '2026-08-29 12:54:10');

-- --------------------------------------------------------

--
-- Table structure for table `quiz_attempt_answers`
--

CREATE TABLE `quiz_attempt_answers` (
  `id` int(10) UNSIGNED NOT NULL,
  `attempt_id` int(10) UNSIGNED NOT NULL,
  `section_id` int(10) UNSIGNED NOT NULL,
  `question_num` smallint(5) UNSIGNED NOT NULL,
  `answer_text` varchar(500) DEFAULT NULL,
  `is_correct` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `quiz_attempt_answers`
--

INSERT INTO `quiz_attempt_answers` (`id`, `attempt_id`, `section_id`, `question_num`, `answer_text`, `is_correct`) VALUES
(1, 1, 8, 1, 'FALSE', 0),
(2, 1, 8, 2, 'TRUE', 0),
(3, 1, 8, 3, 'FALSE', 0),
(4, 1, 8, 4, 'FALSE', 0),
(5, 1, 8, 5, 'FALSE', 1),
(6, 1, 8, 6, 'NOT GIVEN', 0),
(7, 1, 8, 7, 'FALSE', 0),
(8, 1, 9, 1, NULL, 0),
(9, 1, 9, 2, NULL, 0),
(10, 1, 9, 3, NULL, 0),
(11, 1, 9, 4, NULL, 0),
(12, 1, 9, 5, NULL, 0),
(13, 1, 9, 6, NULL, 0),
(14, 1, 10, 1, NULL, 0),
(15, 1, 10, 2, NULL, 0),
(16, 1, 10, 3, NULL, 0),
(17, 1, 10, 4, NULL, 0),
(18, 1, 10, 5, NULL, 0),
(19, 1, 10, 6, NULL, 0),
(20, 1, 10, 7, NULL, 0),
(21, 1, 11, 1, 'NOT GIVEN', 0),
(22, 1, 11, 2, 'NOT GIVEN', 0),
(23, 1, 11, 3, NULL, 0),
(24, 1, 11, 4, 'NO', 0),
(25, 1, 11, 5, 'NOT GIVEN', 0),
(26, 1, 11, 6, 'NOT GIVEN', 0),
(27, 1, 12, 1, 'C', 0),
(28, 1, 12, 2, NULL, 0),
(29, 1, 12, 3, NULL, 0),
(30, 1, 12, 4, NULL, 0),
(31, 1, 12, 5, NULL, 0),
(32, 1, 12, 6, NULL, 0),
(33, 1, 13, 1, NULL, 0),
(34, 1, 13, 2, NULL, 0),
(35, 1, 13, 3, NULL, 0),
(36, 1, 14, 1, NULL, 0),
(37, 1, 14, 2, NULL, 0),
(38, 1, 14, 3, NULL, 0),
(39, 1, 14, 4, NULL, 0),
(40, 1, 14, 5, NULL, 0);

-- --------------------------------------------------------

--
-- Table structure for table `quiz_classes`
--

CREATE TABLE `quiz_classes` (
  `quiz_id` int(10) UNSIGNED NOT NULL,
  `class_id` int(10) UNSIGNED NOT NULL,
  `lesson_id` int(10) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `quiz_classes`
--

INSERT INTO `quiz_classes` (`quiz_id`, `class_id`, `lesson_id`) VALUES
(1, 12, NULL),
(1, 12, 396),
(1, 12, 397),
(2, 10, NULL),
(2, 12, NULL),
(3, 10, NULL),
(3, 12, 397),
(4, 1000, NULL),
(6, 1006, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `quiz_parts`
--

CREATE TABLE `quiz_parts` (
  `id` int(10) UNSIGNED NOT NULL,
  `quiz_id` int(10) UNSIGNED NOT NULL,
  `order_num` smallint(5) UNSIGNED NOT NULL DEFAULT 1,
  `title` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `quiz_parts`
--

INSERT INTO `quiz_parts` (`id`, `quiz_id`, `order_num`, `title`) VALUES
(5, 2, 1, 'Passage 1 (Questions 1-13)'),
(6, 2, 2, 'Passage 2 (Questions 14-26)'),
(7, 2, 3, 'Passage 3 (Questions 27-40)'),
(16, 1, 2, 'Part 1 (Questions 1-10)'),
(17, 1, 3, 'Part 2 (Questions 11-20)'),
(18, 1, 4, 'Part 3 (Questions 21-30)'),
(19, 1, 5, 'Part 4 (Questions 31-40)');

-- --------------------------------------------------------

--
-- Table structure for table `quiz_sections`
--

CREATE TABLE `quiz_sections` (
  `id` int(10) UNSIGNED NOT NULL,
  `part_id` int(10) UNSIGNED NOT NULL,
  `quiz_id` int(10) UNSIGNED NOT NULL,
  `order_num` smallint(5) UNSIGNED NOT NULL DEFAULT 1,
  `title` varchar(255) DEFAULT NULL,
  `question_type` enum('mcq_single','mcq_multiple','fill_in','true_false_ng','yes_no_ng','matching','short_answer','map_labeling') NOT NULL,
  `question_count` smallint(5) UNSIGNED NOT NULL DEFAULT 1,
  `option_count` tinyint(3) UNSIGNED DEFAULT 4
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `quiz_sections`
--

INSERT INTO `quiz_sections` (`id`, `part_id`, `quiz_id`, `order_num`, `title`, `question_type`, `question_count`, `option_count`) VALUES
(8, 5, 2, 1, 'Questions 1-7: True/False/Not Given', 'true_false_ng', 7, 3),
(9, 5, 2, 2, 'Questions 8-13: Table Completion (Fill in)', 'fill_in', 6, 4),
(10, 6, 2, 1, 'Questions 14-20: Matching Headings (Matching)', 'matching', 7, 8),
(11, 6, 2, 2, 'Questions 21-26: Yes/No/Not Given', 'yes_no_ng', 6, 3),
(12, 7, 2, 1, 'Questions 27-32: Multiple Choice (MCQ Single)', 'mcq_single', 6, 4),
(13, 7, 2, 2, 'Questions 33-35: Choose 3 answers from A-G (MCQ Multiple)', 'mcq_multiple', 3, 7),
(14, 7, 2, 3, 'Questions 36-40: Short Answer Questions', 'short_answer', 5, 4),
(29, 16, 1, 2, 'Questions 1-5: Form Completion (Fill in the blank)', 'fill_in', 5, 4),
(30, 16, 1, 3, 'Questions 6-10: Multiple Choice (MCQ Single)', 'mcq_single', 5, 4),
(31, 17, 1, 4, 'Questions 11-15: Map Labeling', 'map_labeling', 5, 4),
(32, 17, 1, 5, 'Questions 16-20: Choose 5 answers from A-H (MCQ Multiple)', 'mcq_multiple', 5, 8),
(33, 18, 1, 6, 'Questions 21-25: Multiple Choice (MCQ Single)', 'mcq_single', 5, 4),
(34, 18, 1, 7, 'Questions 26-30: Matching Features', 'matching', 5, 5),
(35, 19, 1, 8, 'Questions 31-40: Sentence Completion (Fill in the blank)', 'fill_in', 10, 4);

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

-- --------------------------------------------------------

--
-- Table structure for table `support_requests`
--

CREATE TABLE `support_requests` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `account_type` varchar(50) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `status` enum('sent','pending_approval','processing','rejected','completed') NOT NULL DEFAULT 'sent',
  `request_type` enum('class_transfer','course_registration','account_support','error_report','contract_support','class_opening','feedback','other') NOT NULL DEFAULT 'other',
  `guest_name` varchar(100) DEFAULT NULL,
  `guest_email` varchar(150) DEFAULT NULL,
  `guest_phone` varchar(15) DEFAULT NULL,
  `course_id` int(10) UNSIGNED DEFAULT NULL,
  `current_class_id` int(10) UNSIGNED DEFAULT NULL,
  `requested_schedule` varchar(50) DEFAULT NULL,
  `reason` text DEFAULT NULL,
  `admin_note` text DEFAULT NULL,
  `rejection_reason` text DEFAULT NULL,
  `reviewed_by` int(10) UNSIGNED DEFAULT NULL,
  `reviewed_at` datetime DEFAULT NULL,
  `completed_by` int(10) UNSIGNED DEFAULT NULL,
  `completed_at` datetime DEFAULT NULL,
  `page_url` varchar(500) DEFAULT NULL,
  `device_info` varchar(255) DEFAULT NULL,
  `contract_reference` varchar(100) DEFAULT NULL,
  `attachments` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `support_requests`
--

INSERT INTO `support_requests` (`id`, `user_id`, `account_type`, `title`, `content`, `status`, `request_type`, `guest_name`, `guest_email`, `guest_phone`, `course_id`, `current_class_id`, `requested_schedule`, `reason`, `admin_note`, `rejection_reason`, `reviewed_by`, `reviewed_at`, `completed_by`, `completed_at`, `page_url`, `device_info`, `contract_reference`, `attachments`, `created_at`) VALUES
(1, 3, NULL, 'lỗi pdf', 'file pdf ko mở', 'sent', 'other', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-08-07 21:45:45'),
(2, 3, NULL, 'pdf', 'lỗi pdf', 'completed', 'other', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-08-07 21:57:01'),
(8, 3, 'student', 'Đăng ký học', 'hhh', 'pending_approval', 'course_registration', NULL, NULL, NULL, 4, NULL, '', 'hhh', NULL, NULL, NULL, NULL, NULL, NULL, '', '', '', '[]', '2026-08-23 16:00:58'),
(9, 3, 'student', 'Yêu cầu chuyển lớp', 'hhhh', 'pending_approval', 'class_transfer', NULL, NULL, NULL, 5, 29, 'Sáng', 'hhhh', NULL, NULL, NULL, NULL, NULL, NULL, '', '', '', '[]', '2026-08-23 16:01:26'),
(100, 3, NULL, 'Đăng ký học IELTS BEGINNER', 'Mong muốn học lớp chính ca tối.', 'pending_approval', 'course_registration', NULL, NULL, NULL, 4, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-08-25 18:39:38'),
(101, 4, NULL, 'Đăng ký học PRE-IELTS', 'Đăng ký thêm ca học buổi sáng.', 'pending_approval', 'course_registration', NULL, NULL, NULL, 5, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-08-25 18:39:38'),
(102, 5, NULL, 'Đăng ký học IELTS FRESHMAN', 'Mong muốn học ca tối.', 'pending_approval', 'course_registration', NULL, NULL, NULL, 6, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-08-25 18:39:38'),
(103, 2, 'teacher', 'Báo lỗi', 'khôn mở được', 'processing', 'error_report', NULL, NULL, NULL, NULL, NULL, '', 'khôn mở được', NULL, NULL, NULL, NULL, NULL, NULL, 'upport/create', 'Máy tính', '', '[]', '2026-08-25 20:09:20');

-- --------------------------------------------------------

--
-- Table structure for table `tuition_invoices`
--

CREATE TABLE `tuition_invoices` (
  `id` int(10) UNSIGNED NOT NULL,
  `invoice_code` varchar(50) NOT NULL,
  `student_id` int(10) UNSIGNED NOT NULL,
  `course_id` int(10) UNSIGNED NOT NULL,
  `class_id` int(10) UNSIGNED DEFAULT NULL,
  `amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `transfer_content` varchar(255) NOT NULL,
  `payment_proof` varchar(500) DEFAULT NULL,
  `status` enum('unpaid','pending','paid','rejected') NOT NULL DEFAULT 'unpaid',
  `note` text DEFAULT NULL,
  `rejection_reason` text DEFAULT NULL,
  `confirmed_at` datetime DEFAULT NULL,
  `approved_by` int(10) UNSIGNED DEFAULT NULL,
  `approved_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tuition_invoices`
--

INSERT INTO `tuition_invoices` (`id`, `invoice_code`, `student_id`, `course_id`, `class_id`, `amount`, `transfer_content`, `payment_proof`, `status`, `note`, `rejection_reason`, `confirmed_at`, `approved_by`, `approved_at`, `created_at`) VALUES
(1, 'INV-20260901-001', 32, 4, 10, 2000000.00, 'Dong Hoc Phi_32-IELTSBEGINNER-LpChinhKHOAHCBEGINNER', NULL, 'paid', NULL, NULL, NULL, 1, '2026-08-25 18:39:38', '2026-08-25 18:39:38'),
(2, 'INV-20260901-002', 45, 4, 10, 2000000.00, 'Dong Hoc Phi_45-IELTSBEGINNER-LpChinhKHOAHCBEGINNER', NULL, 'paid', NULL, NULL, NULL, 1, '2026-08-25 18:39:38', '2026-08-25 18:39:38'),
(3, 'INV-20260901-003', 4, 4, 10, 2000000.00, 'Dong Hoc Phi_4-IELTSBEGINNER-LpChinhKHOAHCBEGINNER', NULL, 'paid', NULL, NULL, NULL, 1, '2026-08-25 18:39:38', '2026-08-25 18:39:38'),
(4, 'INV-20260901-004', 5, 4, 10, 2000000.00, 'Dong Hoc Phi_5-IELTSBEGINNER-LpChinhKHOAHCBEGINNER', NULL, 'paid', NULL, NULL, NULL, 1, '2026-08-25 18:39:38', '2026-08-25 18:39:38'),
(5, 'INV-20260901-005', 40, 4, 11, 2000000.00, 'Dong Hoc Phi_40-IELTSBEGINNER-LpLuynThiKHOAHCBEGINNER', NULL, 'paid', NULL, NULL, NULL, 1, '2026-08-25 18:39:38', '2026-08-25 18:39:38'),
(6, 'INV-20260901-006', 58, 4, 11, 2000000.00, 'Dong Hoc Phi_58-IELTSBEGINNER-LpLuynThiKHOAHCBEGINNER', NULL, 'paid', NULL, NULL, NULL, 1, '2026-08-25 18:39:38', '2026-08-25 18:39:38'),
(7, 'INV-20260901-007', 60, 4, 11, 2000000.00, 'Dong Hoc Phi_60-IELTSBEGINNER-LpLuynThiKHOAHCBEGINNER', NULL, 'paid', NULL, NULL, NULL, 1, '2026-08-25 18:39:38', '2026-08-25 18:39:38'),
(8, 'INV-20260901-008', 10, 4, 26, 2000000.00, 'Dong Hoc Phi_10-IELTSBEGINNER-LpBTrKHOAHCBEGINNER', NULL, 'paid', NULL, NULL, NULL, 1, '2026-08-25 18:39:38', '2026-08-25 18:39:38'),
(9, 'INV-20260901-009', 61, 4, 26, 2000000.00, 'Dong Hoc Phi_61-IELTSBEGINNER-LpBTrKHOAHCBEGINNER', NULL, 'paid', NULL, NULL, NULL, 1, '2026-08-25 18:39:38', '2026-08-25 18:39:38'),
(10, 'INV-20260901-010', 62, 4, 26, 2000000.00, 'Dong Hoc Phi_62-IELTSBEGINNER-LpBTrKHOAHCBEGINNER', NULL, 'paid', NULL, NULL, NULL, 1, '2026-08-25 18:39:38', '2026-08-25 18:39:38'),
(11, 'INV-20260901-011', 3, 5, 12, 3000000.00, 'Dong Hoc Phi_3-PREIELTS-LpChinhKHOAHCPREIELTS', NULL, 'paid', NULL, NULL, NULL, 1, '2026-08-25 18:39:38', '2026-08-25 18:39:38'),
(12, 'INV-20260901-012', 8, 5, 12, 3000000.00, 'Dong Hoc Phi_8-PREIELTS-LpChinhKHOAHCPREIELTS', NULL, 'paid', NULL, NULL, NULL, 1, '2026-08-25 18:39:38', '2026-08-25 18:39:38'),
(13, 'INV-20260901-013', 11, 5, 12, 3000000.00, 'Dong Hoc Phi_11-PREIELTS-LpChinhKHOAHCPREIELTS', NULL, 'paid', NULL, NULL, NULL, 1, '2026-08-25 18:39:38', '2026-08-25 18:39:38'),
(14, 'INV-20260901-014', 33, 5, 12, 3000000.00, 'Dong Hoc Phi_33-PREIELTS-LpChinhKHOAHCPREIELTS', NULL, 'paid', NULL, NULL, NULL, 1, '2026-08-25 18:39:38', '2026-08-25 18:39:38'),
(15, 'INV-20260901-015', 38, 5, 12, 3000000.00, 'Dong Hoc Phi_38-PREIELTS-LpChinhKHOAHCPREIELTS', NULL, 'paid', NULL, NULL, NULL, 1, '2026-08-25 18:39:38', '2026-08-25 18:39:38'),
(16, 'INV-20260901-016', 43, 5, 12, 3000000.00, 'Dong Hoc Phi_43-PREIELTS-LpChinhKHOAHCPREIELTS', NULL, 'paid', NULL, NULL, NULL, 1, '2026-08-25 18:39:38', '2026-08-25 18:39:38'),
(17, 'INV-20260901-017', 49, 5, 12, 3000000.00, 'Dong Hoc Phi_49-PREIELTS-LpChinhKHOAHCPREIELTS', NULL, 'paid', NULL, NULL, NULL, 1, '2026-08-25 18:39:38', '2026-08-25 18:39:38'),
(18, 'INV-20260901-018', 24, 5, 12, 3000000.00, 'Dong Hoc Phi_24-PREIELTS-LpChinhKHOAHCPREIELTS', NULL, 'paid', NULL, NULL, NULL, 1, '2026-08-25 18:39:38', '2026-08-25 18:39:38'),
(19, 'INV-20260901-019', 30, 5, 13, 3000000.00, 'Dong Hoc Phi_30-PREIELTS-LpLuynThiKHOAHCPREIELTS', NULL, 'paid', NULL, NULL, NULL, 1, '2026-08-25 18:39:38', '2026-08-25 18:39:38'),
(20, 'INV-20260901-020', 28, 5, 13, 3000000.00, 'Dong Hoc Phi_28-PREIELTS-LpLuynThiKHOAHCPREIELTS', NULL, 'paid', NULL, NULL, NULL, 1, '2026-08-25 18:39:38', '2026-08-25 18:39:38'),
(21, 'INV-20260901-9876', 3, 5, 12, 6500000.00, 'Dong Hoc Phi_3-PREIELTS-LopChinhKHOAHOCPREIELTS', NULL, 'unpaid', 'Học phí khóa học PRE IELTS - Tháng 09/2026', NULL, NULL, NULL, NULL, '2026-09-01 13:31:01'),
(22, 'INV-20260901-7673', 3, 1, 1, 4500000.00, 'Dong Hoc Phi_3-KhoaHoc-ChuaXepLop', NULL, 'unpaid', 'Test rà soát tự động', NULL, NULL, NULL, NULL, '2026-09-01 13:33:56');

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
  `avatar` varchar(255) DEFAULT NULL,
  `role` enum('admin','teacher','student','manager') NOT NULL DEFAULT 'student',
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `last_login_at` datetime DEFAULT NULL COMMENT 'Thời gian đăng nhập cuối cùng',
  `identity_card` varchar(50) DEFAULT NULL,
  `parent_phone` varchar(15) DEFAULT NULL,
  `entry_score` varchar(50) DEFAULT NULL COMMENT 'Điểm đầu vào',
  `current_score` varchar(50) DEFAULT NULL COMMENT 'Điểm hiện tại',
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

INSERT INTO `users` (`id`, `full_name`, `email`, `password`, `phone`, `address`, `gender`, `birth_date`, `avatar`, `role`, `status`, `last_login_at`, `identity_card`, `parent_phone`, `entry_score`, `current_score`, `school_name`, `study_goal`, `experience_years`, `certificates`, `specialization`, `created_at`, `updated_at`) VALUES
(1, 'Quản Trị Viên', 'admin@educentre.vn', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0900000001', 'Hồng Bàng, Hải Phòng', 'Nữ', '1994-08-20', 'https://ui-avatars.com/api/?name=Qu%E1%BA%A3n+Tr%E1%BB%8B+Vi%C3%AAn&background=random', 'admin', 'active', '2026-09-01 18:40:11', '031014294177', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-14 21:00:00', '2026-09-01 18:40:11'),
(2, 'Giảng Viên', 'teacher@educentre.vn', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0900000002', 'Cầu Giấy, Hà Nội', 'Nữ', '2004-05-27', 'https://ui-avatars.com/api/?name=Gi%E1%BA%A3ng+Vi%C3%AAn&background=random', 'teacher', 'active', '2026-09-01 18:39:53', '031045804297', NULL, NULL, NULL, NULL, NULL, 1, 'IELTS 7.5, TESOL', 'IELTS Reading', '2026-05-14 21:00:00', '2026-09-01 18:39:53'),
(3, 'Học Viên', 'student@educentre.vn', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0900000003', 'Lê Chân, Hải Phòng', 'Nữ', '2009-08-15', 'https://ui-avatars.com/api/?name=H%E1%BB%8Dc+Vi%C3%AAn&background=random', 'student', 'active', '2026-09-01 18:45:21', '031024183923', '0934640031', '5.5', '6.0', 'THPT Thái Phiên', 'TOEIC 800+', NULL, NULL, NULL, '2026-05-14 21:00:00', '2026-09-01 18:45:21'),
(4, 'Student1', 'student1@educentre.vn', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0900000004', 'Thanh Xuân, Hà Nội', 'Nữ', '1992-06-24', 'https://ui-avatars.com/api/?name=Student1&background=random', 'student', 'active', '2026-07-15 10:00:00', '031044966627', '0965972229', '4.5', '5.0', 'THPT Chuyên Trần Phú', 'Giao tiếp cơ bản phục vụ công việc', NULL, NULL, NULL, '2026-05-14 21:00:00', '2026-08-23 03:43:51'),
(5, 'Student2', 'student2@educentre.vn', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0900000005', 'Quận 1, TP.HCM', 'Nam', '2003-05-09', 'https://ui-avatars.com/api/?name=Student2&background=random', 'student', 'active', '2026-07-15 10:00:00', '031011402708', '0964605352', '5.0', '5.5', 'THPT Thái Phiên', 'Đạt điểm cao kỳ thi THPT', NULL, NULL, NULL, '2026-05-14 21:00:00', '2026-08-23 03:43:51'),
(6, 'Bùi Hoàng Nam', 'hoangnam.bui@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0934112345', 'Lê Chân, Hải Phòng', 'Nam', '2004-10-30', 'https://ui-avatars.com/api/?name=B%C3%B9i+Ho%C3%A0ng+Nam&background=random', 'student', 'active', NULL, '031063385254', '0988648348', '6.0', '6.5', 'THPT Thái Phiên', 'Đạt điểm cao kỳ thi THPT', NULL, NULL, NULL, '2026-08-19 15:14:55', '2026-08-23 03:43:51'),
(7, 'Đinh Lan Hương', 'lanhuong.dinh@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0925456789', 'Lê Chân, Hải Phòng', 'Nß╗»', '2005-09-27', 'https://ui-avatars.com/api/?name=%C4%90inh+Lan+H%C6%B0%C6%A1ng&background=random', 'student', 'active', NULL, '031061338226', '0956295593', '6.5', '7.0', 'Đại học Bách Khoa', 'IELTS 7.0', NULL, NULL, NULL, '2026-08-19 15:14:55', '2026-08-23 03:43:51'),
(8, 'Đỗ Thùy Dương', 'thuyduong.do@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0915678901', 'Lê Chân, Hải Phòng', 'Nß╗»', '2007-11-22', 'https://ui-avatars.com/api/?name=%C4%90%E1%BB%97+Th%C3%B9y+D%C6%B0%C6%A1ng&background=random', 'student', 'active', NULL, '031036670140', '0974922605', '5.0', '5.5', 'THPT Thái Phiên', 'Giao tiếp cơ bản phục vụ công việc', NULL, NULL, NULL, '2026-08-19 15:14:55', '2026-08-23 03:43:51'),
(9, 'Lê Quỳnh Anh', 'quynhanh.le08@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0976543210', 'Ngô Quyền, Hải Phòng', 'Nß╗»', '2008-01-19', 'https://ui-avatars.com/api/?name=L%C3%AA+Qu%E1%BB%B3nh+Anh&background=random', 'student', 'active', NULL, '031068367419', '0985856883', '6.5', '7.0', 'THPT Chuyên Trần Phú', 'IELTS 7.0', NULL, NULL, NULL, '2026-08-19 15:14:55', '2026-08-23 03:43:51'),
(10, 'Ngô Thảo My', 'thaomy.ngo07@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0942334556', 'Thủy Nguyên, Hải Phòng', 'Nß╗»', '2007-06-12', 'https://ui-avatars.com/api/?name=Ng%C3%B4+Th%E1%BA%A3o+My&background=random', 'student', 'active', NULL, '031041958676', '0982458709', '5.5', '6.0', 'Đại học Quốc gia', 'TOEIC 800+', NULL, NULL, NULL, '2026-08-19 15:14:55', '2026-08-23 03:43:51'),
(11, 'Phan Tuấn Kiệt', 'tuankiet.phan@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0967890123', 'Ngô Quyền, Hải Phòng', 'Nam', '2006-04-08', 'https://ui-avatars.com/api/?name=Phan+Tu%E1%BA%A5n+Ki%E1%BB%87t&background=random', 'student', 'active', NULL, '031097675305', '0930239237', '5.5', '6.0', 'Đại học Hàng Hải', 'TOEIC 800+', NULL, NULL, NULL, '2026-08-19 15:14:55', '2026-08-23 03:43:51'),
(12, 'Trần Gia Bảo', 'giabao.tran06@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0988234567', 'Ngô Quyền, Hải Phòng', 'Nam', '2006-03-14', 'https://ui-avatars.com/api/?name=Tr%E1%BA%A7n+Gia+B%E1%BA%A3o&background=random', 'student', 'active', NULL, '031077176724', '0957365644', '5.0', '5.5', 'Đại học Hàng Hải', 'Đạt điểm cao kỳ thi THPT', NULL, NULL, NULL, '2026-08-19 15:14:55', '2026-08-23 03:43:51'),
(13, 'Vũ Đức Minh', 'minhvu.duc05@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0903889912', 'Thủy Nguyên, Hải Phòng', 'Nam', '2005-08-05', 'https://ui-avatars.com/api/?name=V%C5%A9+%C4%90%E1%BB%A9c+Minh&background=random', 'student', 'active', NULL, '031031014337', '0962241357', '6.0', '6.5', 'THPT Chuyên Trần Phú', 'Đạt điểm cao kỳ thi THPT', NULL, NULL, NULL, '2026-08-19 15:14:55', '2026-08-23 03:43:51'),
(14, 'WOLFIE LACHTANE', 'wolfie.lachtane@educentre.vn', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0911111111', 'Lê Chân, Hải Phòng', 'Nß╗»', '1995-01-01', 'https://ui-avatars.com/api/?name=WOLFIE+LACHTANE&background=random', 'teacher', 'active', NULL, '031054921100', NULL, NULL, NULL, NULL, NULL, 3, 'DALF, TEFL', 'Foreign Teacher', '2026-08-19 15:14:55', '2026-08-19 15:36:35'),
(15, 'VŨ VĂN HÙNG THẮNG', 'hungthang.vu@educentre.vn', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0911111112', 'Ngô Quyền, Hải Phòng', 'Nam', '1990-05-15', 'https://ui-avatars.com/api/?name=V%C5%A8+V%C4%82N+H%C3%99NG+TH%E1%BA%AENG&background=random', 'teacher', 'active', NULL, '031059146090', NULL, NULL, NULL, NULL, NULL, 3, 'IELTS 7.5', 'Reading 9.0', '2026-08-19 15:14:55', '2026-08-19 15:36:35'),
(16, 'TRẦN THANH THỤC HIỀN', 'thuchien.tran@educentre.vn', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0911111113', 'Hồng Bàng, Hải Phòng', 'Nß╗»', '1992-08-20', 'https://ui-avatars.com/api/?name=TR%E1%BA%A6N+THANH+TH%E1%BB%A4C+HI%E1%BB%80N&background=random', 'teacher', 'active', NULL, '031087014708', NULL, NULL, NULL, NULL, NULL, 4, 'TOEIC 960, IELTS 8.0', 'Reading 8.5', '2026-08-19 15:14:55', '2026-08-19 15:36:35'),
(17, 'HOÀNG KIM THANH', 'kimthanh.hoang@educentre.vn', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0911111114', 'Lê Chân, Hải Phòng', 'Nam', '1993-11-11', 'https://ui-avatars.com/api/?name=HO%C3%80NG+KIM+THANH&background=random', 'teacher', 'active', NULL, '031049720560', NULL, NULL, NULL, NULL, NULL, 3, 'TOEIC 970, IELTS 7.5', 'Tiếng Anh trẻ em', '2026-08-19 15:14:55', '2026-08-19 15:36:35'),
(18, 'NGUYỄN HẠNH AN THU', 'anthu.nguyen@educentre.vn', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0911111115', 'Ngô Quyền, Hải Phòng', 'Nß╗»', '1994-02-28', 'https://ui-avatars.com/api/?name=NGUY%E1%BB%84N+H%E1%BA%A0NH+AN+THU&background=random', 'teacher', 'active', NULL, '031012886590', NULL, NULL, NULL, NULL, NULL, 2, 'TEG Level 4, IELTS, British Degree, US & VN Degrees', 'IELTS Writing, Speaking', '2026-08-19 15:14:55', '2026-08-19 15:36:35'),
(19, 'TRẦN THANH LONG', 'thanhlong.tran@educentre.vn', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0911111116', 'Hải An, Hải Phòng', 'Nam', '1989-10-10', 'https://ui-avatars.com/api/?name=TR%E1%BA%A6N+THANH+LONG&background=random', 'teacher', 'active', NULL, '031071884114', NULL, NULL, NULL, NULL, NULL, 4, 'IELTS 7.5', 'Listening 8.5', '2026-08-19 15:14:55', '2026-08-19 15:36:35'),
(20, 'TRẦN THỊ KIM ANH', 'kimanh.tran@educentre.vn', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0911111117', 'Kiến An, Hải Phòng', 'Nß╗»', '1996-04-04', 'https://ui-avatars.com/api/?name=TR%E1%BA%A6N+TH%E1%BB%8A+KIM+ANH&background=random', 'teacher', 'active', NULL, '031010811058', NULL, NULL, NULL, NULL, NULL, 3, 'TOEIC 920, Pro Cert', 'IELTS Writing, Speaking', '2026-08-19 15:14:55', '2026-08-19 15:36:35'),
(21, 'PHẠM HÙNG NHÂN', 'hungnhan.pham@educentre.vn', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0911111118', 'Dương Kinh, Hải Phòng', 'Nam', '1991-07-07', 'https://ui-avatars.com/api/?name=PH%E1%BA%A0M+H%C3%99NG+NH%C3%82N&background=random', 'teacher', 'active', NULL, '031099601704', NULL, NULL, NULL, NULL, NULL, 2, 'IDP Exp, IELTS 7.5', 'Reading 9.0', '2026-08-19 15:14:55', '2026-08-19 15:36:35'),
(22, 'THÀNH CÔNG', 'thanhcong.mr@educentre.vn', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0911111119', 'Đồ Sơn, Hải Phòng', 'Nam', '1990-09-09', 'https://ui-avatars.com/api/?name=TH%C3%80NH+C%C3%94NG&background=random', 'teacher', 'active', NULL, '031064330690', NULL, NULL, NULL, NULL, NULL, 2, 'IDP Exp, IELTS 7.5', 'Reading 8.0, Listening 8.0', '2026-08-19 15:14:55', '2026-08-19 15:36:35'),
(23, 'ANH CHI', 'anhchi.ms@educentre.vn', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0911111120', 'Lê Chân, Hải Phòng', 'Nß╗»', '1995-12-12', 'https://ui-avatars.com/api/?name=ANH+CHI&background=random', 'teacher', 'active', NULL, '031024568203', NULL, NULL, NULL, NULL, NULL, 3, 'English Graduate, IELTS 7.5', 'IELTS Reading', '2026-08-19 15:14:55', '2026-08-19 15:36:35'),
(24, 'Lê Minh Đạt', 'datminhle@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0918858870', 'Lê Chân, Hải Phòng', 'Nam', '2004-04-06', 'https://ui-avatars.com/api/?name=L%C3%AA+Minh+%C4%90%E1%BA%A1t&background=random', 'student', 'active', NULL, '031071229956', '0936239847', '1.0', '1.0', 'THPT Ngô Quyền', 'Đạt điểm thi THPT', NULL, NULL, NULL, '2026-08-19 15:49:54', '2026-08-23 16:49:36'),
(26, 'Vu Thi Dung', 'dungthivu0329@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0980271935', 'Hải An, Hải Phòng', 'Nữ', '2005-03-09', 'https://ui-avatars.com/api/?name=Vu+Thi+Dung&background=random', 'student', 'active', NULL, '031047641382', '0965400252', '4.5', '4.5', 'Đại học Y Dược Hải Phòng', 'Giao tiếp nâng cao', NULL, NULL, NULL, '2026-08-19 15:50:16', '2026-08-23 16:49:36'),
(27, 'Ngo Duc Trang', 'trangducngo1949@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0971900089', 'Hồng Bàng, Hải Phòng', 'Nam', '2000-10-18', 'https://ui-avatars.com/api/?name=Ngo+Duc+Trang&background=random', 'student', 'active', NULL, '031050780778', '0916978484', '4.5', '4.5', 'THPT Trần Nguyên Hãn', 'Giao tiếp nâng cao', NULL, NULL, NULL, '2026-08-19 15:50:16', '2026-08-23 16:49:36'),
(28, 'Le Hong Tuan', 'tuanhongle2839@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0983255592', 'Hải An, Hải Phòng', 'Nữ', '2008-01-21', 'https://ui-avatars.com/api/?name=Le+Hong+Tuan&background=random', 'student', 'active', NULL, '031094983292', '0956447303', '1.0', '1.0', 'Đại học Hàng Hải', 'Đạt điểm thi THPT', NULL, NULL, NULL, '2026-08-19 15:50:16', '2026-08-23 16:49:36'),
(29, 'Vo Duc My', 'myducvo3151@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0918757173', 'Hồng Bàng, Hải Phòng', 'Nam', '2003-11-17', 'https://ui-avatars.com/api/?name=Vo+Duc+My&background=random', 'student', 'active', NULL, '031027439745', '0915174203', '1.0', '1.0', 'THPT Ngô Quyền', 'Tiếng Anh cho người đi làm', NULL, NULL, NULL, '2026-08-19 15:50:16', '2026-08-23 16:49:36'),
(30, 'Nguyen Quang Quan', 'quanquangnguyen4137@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0949870359', 'Lê Chân, Hải Phòng', 'Nam', '2005-04-10', 'https://ui-avatars.com/api/?name=Nguyen+Quang+Quan&background=random', 'student', 'active', NULL, '031081221532', '0965422848', '1.5', '2.0', 'THPT Thái Phiên', 'Tiếng Anh cho người đi làm', NULL, NULL, NULL, '2026-08-19 15:50:16', '2026-08-23 16:49:36'),
(31, 'Huynh Thi Hoa', 'hoathihuynh5232@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0948140898', 'Ngô Quyền, Hải Phòng', 'Nữ', '2007-12-21', 'https://ui-avatars.com/api/?name=Huynh+Thi+Hoa&background=random', 'student', 'active', NULL, '031059485275', '0985855276', '3.5', '3.5', 'THPT Ngô Quyền', 'Giao tiếp nâng cao', NULL, NULL, NULL, '2026-08-19 15:50:16', '2026-08-23 16:49:36'),
(32, 'Pham Kim Anh', 'anhkimpham6522@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0998229533', 'Hồng Bàng, Hải Phòng', 'Nữ', '2002-05-16', 'https://ui-avatars.com/api/?name=Pham+Kim+Anh&background=random', 'student', 'active', NULL, '031072186785', '0981455405', '1.0', '1.0', 'THPT Trần Nguyên Hãn', 'Đạt IELTS 6.5', NULL, NULL, NULL, '2026-08-19 15:50:16', '2026-08-23 16:49:36'),
(33, 'Vu Duc Kien', 'kienducvu7217@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0956625388', 'Hải An, Hải Phòng', 'Nam', '2008-04-20', 'https://ui-avatars.com/api/?name=Vu+Duc+Kien&background=random', 'student', 'active', NULL, '031079889152', '0994019252', '1.5', '2.0', 'THPT Thái Phiên', 'Tiếng Anh cho người đi làm', NULL, NULL, NULL, '2026-08-19 15:50:16', '2026-08-23 16:49:36'),
(34, 'Do Thu Tuan', 'tuanthudo8219@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0981050858', 'Đồ Sơn, Hải Phòng', 'Nữ', '2007-11-04', 'https://ui-avatars.com/api/?name=Do+Thu+Tuan&background=random', 'student', 'active', NULL, '031018511689', '0969942619', '3.0', '3.0', 'THPT Trần Nguyên Hãn', 'Tiếng Anh cho người đi làm', NULL, NULL, NULL, '2026-08-19 15:50:16', '2026-08-23 16:49:36'),
(35, 'Bui Kim Anh', 'anhkimbui9281@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0971479409', 'Đồ Sơn, Hải Phòng', 'Nữ', '2003-04-10', 'https://ui-avatars.com/api/?name=Bui+Kim+Anh&background=random', 'student', 'active', NULL, '031073411949', '0911229024', '1.0', '1.0', 'THPT Trần Nguyên Hãn', 'Giao tiếp nâng cao', NULL, NULL, NULL, '2026-08-19 15:50:16', '2026-08-23 16:49:36'),
(36, 'Dang Hong Anh', 'anhhongdang10874@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0924406717', 'Hồng Bàng, Hải Phòng', 'Nữ', '2001-06-06', 'https://ui-avatars.com/api/?name=Dang+Hong+Anh&background=random', 'student', 'active', NULL, '031055088626', '0927898381', '3.5', '3.5', 'Đại học Y Dược Hải Phòng', 'Giao tiếp cơ bản', NULL, NULL, NULL, '2026-08-19 15:50:16', '2026-08-23 16:49:36'),
(37, 'Ly Hong Dat', 'dathongly11795@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0928650532', 'Hải An, Hải Phòng', 'Nữ', '2004-08-23', 'https://ui-avatars.com/api/?name=Ly+Hong+Dat&background=random', 'student', 'active', NULL, '031080820067', '0923910990', '7.0', '7.0', 'Đại học Hàng Hải', 'Tiếng Anh cho người đi làm', NULL, NULL, NULL, '2026-08-19 15:50:16', '2026-08-23 16:49:36'),
(38, 'Hoang Phuong Phong', 'phongphuonghoang12419@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0921780140', 'Hải An, Hải Phòng', 'Nữ', '2003-10-22', 'https://ui-avatars.com/api/?name=Hoang+Phuong+Phong&background=random', 'student', 'active', NULL, '031017569413', '0998397599', '1.5', '2.0', 'Đại học Hàng Hải', 'Đạt IELTS 6.5', NULL, NULL, NULL, '2026-08-19 15:50:16', '2026-08-23 16:49:36'),
(39, 'Vu Gia Dung', 'dunggiavu13838@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0970059550', 'Thủy Nguyên, Hải Phòng', 'Nam', '2000-12-14', 'https://ui-avatars.com/api/?name=Vu+Gia+Dung&background=random', 'student', 'active', NULL, '031065636655', '0924577557', '1.0', '1.0', 'THPT Chuyên Trần Phú', 'Giao tiếp cơ bản', NULL, NULL, NULL, '2026-08-19 15:50:16', '2026-08-23 16:49:36'),
(40, 'Phan Duc Cuong', 'cuongducphan14410@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0926948860', 'Đồ Sơn, Hải Phòng', 'Nam', '2000-05-02', 'https://ui-avatars.com/api/?name=Phan+Duc+Cuong&background=random', 'student', 'active', NULL, '031076368136', '0912527311', '1.0', '1.0', 'THPT Ngô Quyền', 'Đạt IELTS 7.0', NULL, NULL, NULL, '2026-08-19 15:50:16', '2026-08-23 16:49:36'),
(41, 'Pham Duc Cuong', 'cuongducpham15607@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0964170838', 'Lê Chân, Hải Phòng', 'Nam', '2000-01-07', 'https://ui-avatars.com/api/?name=Pham+Duc+Cuong&background=random', 'student', 'active', NULL, '031047698989', '0934076948', '1.0', '1.0', 'Đại học Hàng Hải', 'Giao tiếp nâng cao', NULL, NULL, NULL, '2026-08-19 15:50:16', '2026-08-23 16:49:36'),
(42, 'Phan Phuong Uyen', 'uyenphuongphan16499@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0961935257', 'Hải An, Hải Phòng', 'Nữ', '2005-02-17', 'https://ui-avatars.com/api/?name=Phan+Phuong+Uyen&background=random', 'student', 'active', NULL, '031011610121', '0926541591', '3.0', '3.0', 'THPT Trần Nguyên Hãn', 'Đạt IELTS 7.0', NULL, NULL, NULL, '2026-08-19 15:50:16', '2026-08-23 16:49:36'),
(43, 'Tran Thi My', 'mythitran17552@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0950054360', 'Ngô Quyền, Hải Phòng', 'Nữ', '2003-11-21', 'https://ui-avatars.com/api/?name=Tran+Thi+My&background=random', 'student', 'active', NULL, '031026483257', '0991287836', '1.5', '2.0', 'THPT Chuyên Trần Phú', 'Đạt điểm thi THPT', NULL, NULL, NULL, '2026-08-19 15:50:16', '2026-08-23 16:49:36'),
(44, 'Tran Minh Phong', 'phongminhtran18777@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0938309839', 'Hồng Bàng, Hải Phòng', 'Nam', '2001-10-18', 'https://ui-avatars.com/api/?name=Tran+Minh+Phong&background=random', 'student', 'active', NULL, '031090541348', '0998620681', '4.5', '4.5', 'Đại học Y Dược Hải Phòng', 'Đạt IELTS 6.5', NULL, NULL, NULL, '2026-08-19 15:50:16', '2026-08-23 16:49:36'),
(45, 'Dang Mai Quan', 'quanmaidang19336@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0951526112', 'Thủy Nguyên, Hải Phòng', 'Nữ', '2005-02-27', 'https://ui-avatars.com/api/?name=Dang+Mai+Quan&background=random', 'student', 'active', NULL, '031059019732', '0972902983', '1.0', '1.0', 'Đại học Y Dược Hải Phòng', 'Đạt điểm thi THPT', NULL, NULL, NULL, '2026-08-19 15:50:16', '2026-08-23 16:49:36'),
(46, 'Vu Minh Huong', 'huongminhvu20813@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0929919931', 'Đồ Sơn, Hải Phòng', 'Nam', '2003-05-08', 'https://ui-avatars.com/api/?name=Vu+Minh+Huong&background=random', 'student', 'active', NULL, '031051806641', '0911120086', '4.5', '4.5', 'THPT Ngô Quyền', 'Giao tiếp cơ bản', NULL, NULL, NULL, '2026-08-19 15:50:16', '2026-08-23 16:49:36'),
(47, 'Tran Quang Uyen', 'uyenquangtran21677@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0942482654', 'Hải An, Hải Phòng', 'Nam', '2004-12-25', 'https://ui-avatars.com/api/?name=Tran+Quang+Uyen&background=random', 'student', 'active', NULL, '031093471843', '0947430468', '7.0', '7.0', 'THPT Thái Phiên', 'Tiếng Anh cho người đi làm', NULL, NULL, NULL, '2026-08-19 15:50:16', '2026-08-23 16:49:36'),
(48, 'Dang Hong Cuong', 'cuonghongdang22615@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0911550607', 'Hải An, Hải Phòng', 'Nữ', '2003-12-12', 'https://ui-avatars.com/api/?name=Dang+Hong+Cuong&background=random', 'student', 'active', NULL, '031092850627', '0941960385', '7.0', '7.0', 'Đại học Hàng Hải', 'Đạt IELTS 7.0', NULL, NULL, NULL, '2026-08-19 15:50:16', '2026-08-23 16:49:36'),
(49, 'Huynh Cong Linh', 'linhconghuynh23672@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0982559266', 'Hồng Bàng, Hải Phòng', 'Nam', '2006-11-05', 'https://ui-avatars.com/api/?name=Huynh+Cong+Linh&background=random', 'student', 'active', NULL, '031060055826', '0965323966', '1.5', '2.0', 'THPT Thái Phiên', 'Đạt IELTS 7.0', NULL, NULL, NULL, '2026-08-19 15:50:16', '2026-08-23 16:49:36'),
(50, 'Dang Ngoc My', 'myngocdang24295@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0913699821', 'Lê Chân, Hải Phòng', 'Nữ', '2010-06-12', 'https://ui-avatars.com/api/?name=Dang+Ngoc+My&background=random', 'student', 'active', NULL, '031082076541', '0930772196', '1.0', '1.0', 'THPT Thái Phiên', 'Giao tiếp nâng cao', NULL, NULL, NULL, '2026-08-19 15:50:16', '2026-08-23 16:49:36'),
(51, 'Le Kim Kien', 'kienkimle25323@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0986050028', 'Ngô Quyền, Hải Phòng', 'Nữ', '2006-07-23', 'https://ui-avatars.com/api/?name=Le+Kim+Kien&background=random', 'student', 'active', NULL, '031098741418', '0941668447', '6.5', '6.5', 'Đại học Y Dược Hải Phòng', 'Đạt IELTS 6.5', NULL, NULL, NULL, '2026-08-19 15:50:16', '2026-08-23 16:49:36'),
(52, 'Hoang Phuong Huong', 'huongphuonghoang26796@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0963269331', 'Hồng Bàng, Hải Phòng', 'Nữ', '2002-01-14', 'https://ui-avatars.com/api/?name=Hoang+Phuong+Huong&background=random', 'student', 'active', NULL, '031036354037', '0987253912', '4.5', '4.5', 'THPT Trần Nguyên Hãn', 'Đạt điểm thi THPT', NULL, NULL, NULL, '2026-08-19 15:50:16', '2026-08-23 16:49:36'),
(53, 'Do Thi Trang', 'trangthido27862@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0976479799', 'Thủy Nguyên, Hải Phòng', 'Nữ', '2005-12-28', 'https://ui-avatars.com/api/?name=Do+Thi+Trang&background=random', 'student', 'active', NULL, '031075061609', '0994310126', '1.0', '1.0', 'THPT Ngô Quyền', 'Giao tiếp nâng cao', NULL, NULL, NULL, '2026-08-19 15:50:16', '2026-08-23 16:49:36'),
(54, 'Ly Thi Dat', 'datthily28755@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0997132961', 'Lê Chân, Hải Phòng', 'Nữ', '2003-01-14', 'https://ui-avatars.com/api/?name=Ly+Thi+Dat&background=random', 'student', 'active', NULL, '031063124414', '0924592661', '3.5', '3.5', 'Đại học Hàng Hải', 'Đạt điểm thi THPT', NULL, NULL, NULL, '2026-08-19 15:50:16', '2026-08-23 16:49:36'),
(55, 'Vu Van Linh', 'linhvanvu29412@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0946160468', 'Đồ Sơn, Hải Phòng', 'Nam', '2003-05-10', 'https://ui-avatars.com/api/?name=Vu+Van+Linh&background=random', 'student', 'active', NULL, '031081911132', '0937263456', '3.5', '3.5', 'THPT Thái Phiên', 'Đạt IELTS 7.0', NULL, NULL, NULL, '2026-08-19 15:50:16', '2026-08-23 16:49:36'),
(56, 'Hoang Dinh Tuan', 'tuandinhhoang30289@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0971586540', 'Hải An, Hải Phòng', 'Nam', '2004-08-17', 'https://ui-avatars.com/api/?name=Hoang+Dinh+Tuan&background=random', 'student', 'active', NULL, '031069487508', '0910694005', '4.5', '4.5', 'Đại học Y Dược Hải Phòng', 'Giao tiếp nâng cao', NULL, NULL, NULL, '2026-08-19 15:50:16', '2026-08-23 16:49:36'),
(57, 'Do Phuong Nhi', 'nhiphuongdo31605@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0988595678', 'Hồng Bàng, Hải Phòng', 'Nữ', '2010-06-27', 'https://ui-avatars.com/api/?name=Do+Phuong+Nhi&background=random', 'student', 'active', NULL, '031060182327', '0980991775', '6.5', '6.5', 'THPT Thái Phiên', 'Đạt IELTS 7.0', NULL, NULL, NULL, '2026-08-19 15:50:16', '2026-08-23 16:49:36'),
(58, 'Vu Thanh Linh', 'linhthanhvu32884@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0942918045', 'Thủy Nguyên, Hải Phòng', 'Nữ', '2000-03-15', 'https://ui-avatars.com/api/?name=Vu+Thanh+Linh&background=random', 'student', 'active', NULL, '031082618580', '0975449586', '1.0', '1.0', 'Đại học Hàng Hải', 'Đạt điểm thi THPT', NULL, NULL, NULL, '2026-08-19 15:50:16', '2026-08-23 16:49:36'),
(59, 'Huynh Lan Trang', 'tranglanhuynh33251@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0999896025', 'Lê Chân, Hải Phòng', 'Nữ', '2001-06-19', 'https://ui-avatars.com/api/?name=Huynh+Lan+Trang&background=random', 'student', 'active', NULL, '031069863355', '0934116154', '6.5', '6.5', 'THPT Thái Phiên', 'Giao tiếp cơ bản', NULL, NULL, NULL, '2026-08-19 15:50:16', '2026-08-23 16:49:36'),
(60, 'Phan Dinh Trang', 'trangdinhphan34658@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0998307663', 'Ngô Quyền, Hải Phòng', 'Nam', '2003-01-28', 'https://ui-avatars.com/api/?name=Phan+Dinh+Trang&background=random', 'student', 'active', NULL, '031019092921', '0924627699', '1.0', '1.0', 'THPT Thái Phiên', 'Giao tiếp cơ bản', NULL, NULL, NULL, '2026-08-19 15:50:16', '2026-08-23 16:49:36'),
(61, 'Nguyen Gia Huong', 'huonggianguyen35456@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0964988396', 'Thủy Nguyên, Hải Phòng', 'Nam', '2009-08-26', 'https://ui-avatars.com/api/?name=Nguyen+Gia+Huong&background=random', 'student', 'active', NULL, '031088402299', '0925949640', '1.0', '1.0', 'Đại học Y Dược Hải Phòng', 'Tiếng Anh cho người đi làm', NULL, NULL, NULL, '2026-08-19 15:50:16', '2026-08-23 16:49:36'),
(62, 'Hoang Lan Tuan', 'tuanlanhoang36759@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0936671507', 'Lê Chân, Hải Phòng', 'Nữ', '2010-08-15', 'https://ui-avatars.com/api/?name=Hoang+Lan+Tuan&background=random', 'student', 'active', NULL, '031063231040', '0965496023', '1.0', '1.0', 'THPT Thái Phiên', 'Giao tiếp nâng cao', NULL, NULL, NULL, '2026-08-19 15:50:16', '2026-08-23 16:49:36'),
(63, 'Vu Hong Cuong', 'cuonghongvu37918@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0988937734', 'Thủy Nguyên, Hải Phòng', 'Nữ', '2003-03-12', 'https://ui-avatars.com/api/?name=Vu+Hong+Cuong&background=random', 'student', 'active', NULL, '031075146646', '0968010668', '1.0', '1.0', 'THPT Thái Phiên', 'Giao tiếp nâng cao', NULL, NULL, NULL, '2026-08-19 15:50:16', '2026-08-23 16:49:36'),
(64, 'Phan Van Uyen', 'uyenvanphan38460@gmail.com', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0923386701', 'Hồng Bàng, Hải Phòng', NULL, '2002-10-28', 'uploads/avatars/avatar_6a8a6cb028062_1787456688.jpg', 'student', 'active', NULL, '031067044015', '0966718106', '1.0', '1.0', 'Đại học Hàng Hải', 'Tiếng Anh cho người đi làm', NULL, NULL, NULL, '2026-08-19 15:50:16', '2026-08-23 16:49:36'),
(65, 'Quan Ly Trung Tam', 'manager@educentre.vn', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0900000005', 'Hong Bang, Hai Phong', NULL, NULL, NULL, 'manager', 'active', '2026-09-01 18:40:02', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-08-22 00:00:00', '2026-09-01 18:40:02'),
(66, 'Reg Student', 'reg_6a968401c9d6b@test.com', '', NULL, NULL, NULL, NULL, NULL, 'student', 'active', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-09-01 14:51:29', NULL),
(67, 'Att Student 1', 'att1_6a968401d2798@test.com', '', NULL, NULL, NULL, NULL, NULL, 'student', 'active', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-09-01 14:51:29', NULL),
(68, 'Att Student 2', 'att2_6a968401d2c11@test.com', '', NULL, NULL, NULL, NULL, NULL, 'student', 'active', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-09-01 14:51:29', NULL),
(69, 'Conflict Student', 'conflict_6a968401ddd69@test.com', '', NULL, NULL, NULL, NULL, NULL, 'student', 'active', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-09-01 14:51:29', NULL),
(70, 'Student One', 's1_6a968401e2586@test.com', '', NULL, NULL, NULL, NULL, NULL, 'student', 'active', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-09-01 14:51:29', NULL),
(71, 'Student Two', 's2_6a968401e29e7@test.com', '', NULL, NULL, NULL, NULL, NULL, 'student', 'active', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-09-01 14:51:29', NULL),
(72, 'Support Student', 'sup_6a968401e9cec@test.com', '', NULL, NULL, NULL, NULL, NULL, 'student', 'active', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-09-01 14:51:29', NULL),
(73, 'Manager User', 'mgr_6a968401ea210@test.com', '', NULL, NULL, NULL, NULL, NULL, 'manager', 'active', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-09-01 14:51:29', NULL),
(74, 'Admin User', 'adm_6a968401ea5eb@test.com', '', NULL, NULL, NULL, NULL, NULL, 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-09-01 14:51:29', NULL),
(76, 'Reg Student', 'reg_6a9684e8e0e47@test.com', '', NULL, NULL, NULL, NULL, NULL, 'student', 'active', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-09-01 14:55:20', NULL),
(79, 'Conflict Student', 'conflict_6a9684e905300@test.com', '', NULL, NULL, NULL, NULL, NULL, 'student', 'active', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-09-01 14:55:21', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `writing_submissions`
--

CREATE TABLE `writing_submissions` (
  `id` int(10) UNSIGNED NOT NULL,
  `attempt_id` int(10) UNSIGNED NOT NULL,
  `task_num` tinyint(3) UNSIGNED NOT NULL DEFAULT 1,
  `answer_text` longtext NOT NULL,
  `word_count` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `score_task_achievement` decimal(3,1) DEFAULT NULL,
  `score_coherence` decimal(3,1) DEFAULT NULL,
  `score_lexical` decimal(3,1) DEFAULT NULL,
  `score_grammar` decimal(3,1) DEFAULT NULL,
  `score` decimal(3,1) DEFAULT NULL,
  `feedback` text DEFAULT NULL,
  `graded_at` datetime DEFAULT NULL,
  `submitted_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `assessment_reports`
--
ALTER TABLE `assessment_reports`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_audit_user` (`user_id`),
  ADD KEY `idx_audit_action` (`action`),
  ADD KEY `idx_audit_module` (`module`),
  ADD KEY `idx_audit_created` (`created_at`);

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
  ADD KEY `idx_status` (`status`);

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
  ADD UNIQUE KEY `uq_student_course` (`student_id`,`course_id`),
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
  ADD KEY `idx_class_id` (`class_id`),
  ADD KEY `idx_class_session_id` (`class_session_id`);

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
-- Indexes for table `payment_settings`
--
ALTER TABLE `payment_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `quizzes`
--
ALTER TABLE `quizzes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_category` (`category`),
  ADD KEY `idx_skill_type` (`skill_type`),
  ADD KEY `idx_is_active` (`is_active`),
  ADD KEY `idx_access_code` (`access_code`);

--
-- Indexes for table `quiz_answers`
--
ALTER TABLE `quiz_answers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_section_qnum` (`section_id`,`question_num`);

--
-- Indexes for table `quiz_attempts`
--
ALTER TABLE `quiz_attempts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `idx_quiz_student` (`quiz_id`,`student_id`),
  ADD KEY `idx_submitted` (`submitted_at`);

--
-- Indexes for table `quiz_attempt_answers`
--
ALTER TABLE `quiz_attempt_answers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `section_id` (`section_id`),
  ADD KEY `idx_attempt_section` (`attempt_id`,`section_id`);

--
-- Indexes for table `quiz_classes`
--
ALTER TABLE `quiz_classes`
  ADD UNIQUE KEY `quiz_class_lesson` (`quiz_id`,`class_id`,`lesson_id`),
  ADD KEY `fk_quiz_classes_class` (`class_id`);

--
-- Indexes for table `quiz_parts`
--
ALTER TABLE `quiz_parts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_quiz_order` (`quiz_id`,`order_num`);

--
-- Indexes for table `quiz_sections`
--
ALTER TABLE `quiz_sections`
  ADD PRIMARY KEY (`id`),
  ADD KEY `quiz_id` (`quiz_id`),
  ADD KEY `idx_part_order` (`part_id`,`order_num`);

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
  ADD KEY `idx_support_status` (`status`),
  ADD KEY `idx_support_request_type` (`request_type`),
  ADD KEY `idx_support_course` (`course_id`),
  ADD KEY `idx_support_current_class` (`current_class_id`),
  ADD KEY `support_requests_reviewed_by_fk` (`reviewed_by`),
  ADD KEY `support_requests_completed_by_fk` (`completed_by`);

--
-- Indexes for table `tuition_invoices`
--
ALTER TABLE `tuition_invoices`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `invoice_code` (`invoice_code`),
  ADD KEY `idx_student` (`student_id`),
  ADD KEY `idx_status` (`status`);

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
  ADD KEY `idx_attempt_task` (`attempt_id`,`task_num`),
  ADD KEY `idx_graded` (`graded_at`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `assessment_reports`
--
ALTER TABLE `assessment_reports`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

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
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=282;

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=240;

--
-- AUTO_INCREMENT for table `classes`
--
ALTER TABLE `classes`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1138;

--
-- AUTO_INCREMENT for table `class_sessions`
--
ALTER TABLE `class_sessions`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=295;

--
-- AUTO_INCREMENT for table `contracts`
--
ALTER TABLE `contracts`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=63;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1138;

--
-- AUTO_INCREMENT for table `documents`
--
ALTER TABLE `documents`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT for table `enrollments`
--
ALTER TABLE `enrollments`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=306;

--
-- AUTO_INCREMENT for table `grades`
--
ALTER TABLE `grades`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `lessons`
--
ALTER TABLE `lessons`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=419;

--
-- AUTO_INCREMENT for table `materials`
--
ALTER TABLE `materials`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `news`
--
ALTER TABLE `news`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;

--
-- AUTO_INCREMENT for table `payment_settings`
--
ALTER TABLE `payment_settings`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `quizzes`
--
ALTER TABLE `quizzes`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=63;

--
-- AUTO_INCREMENT for table `quiz_answers`
--
ALTER TABLE `quiz_answers`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=201;

--
-- AUTO_INCREMENT for table `quiz_attempts`
--
ALTER TABLE `quiz_attempts`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;

--
-- AUTO_INCREMENT for table `quiz_attempt_answers`
--
ALTER TABLE `quiz_attempt_answers`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `quiz_parts`
--
ALTER TABLE `quiz_parts`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `quiz_sections`
--
ALTER TABLE `quiz_sections`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `submissions`
--
ALTER TABLE `submissions`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `support_requests`
--
ALTER TABLE `support_requests`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=124;

--
-- AUTO_INCREMENT for table `tuition_invoices`
--
ALTER TABLE `tuition_invoices`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=266;

--
-- AUTO_INCREMENT for table `writing_submissions`
--
ALTER TABLE `writing_submissions`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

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
  ADD CONSTRAINT `lessons_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `lessons_ibfk_class_session` FOREIGN KEY (`class_session_id`) REFERENCES `class_sessions` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `materials`
--
ALTER TABLE `materials`
  ADD CONSTRAINT `materials_ibfk_class` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `quiz_answers`
--
ALTER TABLE `quiz_answers`
  ADD CONSTRAINT `quiz_answers_ibfk_1` FOREIGN KEY (`section_id`) REFERENCES `quiz_sections` (`id`) ON DELETE CASCADE;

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
  ADD CONSTRAINT `quiz_attempt_answers_ibfk_2` FOREIGN KEY (`section_id`) REFERENCES `quiz_sections` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `quiz_classes`
--
ALTER TABLE `quiz_classes`
  ADD CONSTRAINT `fk_quiz_classes_class` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_quiz_classes_quiz` FOREIGN KEY (`quiz_id`) REFERENCES `quizzes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `quiz_parts`
--
ALTER TABLE `quiz_parts`
  ADD CONSTRAINT `quiz_parts_ibfk_1` FOREIGN KEY (`quiz_id`) REFERENCES `quizzes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `quiz_sections`
--
ALTER TABLE `quiz_sections`
  ADD CONSTRAINT `quiz_sections_ibfk_1` FOREIGN KEY (`part_id`) REFERENCES `quiz_parts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `quiz_sections_ibfk_2` FOREIGN KEY (`quiz_id`) REFERENCES `quizzes` (`id`) ON DELETE CASCADE;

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
  ADD CONSTRAINT `support_requests_completed_by_fk` FOREIGN KEY (`completed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `support_requests_course_fk` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `support_requests_current_class_fk` FOREIGN KEY (`current_class_id`) REFERENCES `classes` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `support_requests_reviewed_by_fk` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `support_requests_user_fk` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `writing_submissions`
--
ALTER TABLE `writing_submissions`
  ADD CONSTRAINT `writing_submissions_ibfk_1` FOREIGN KEY (`attempt_id`) REFERENCES `quiz_attempts` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
