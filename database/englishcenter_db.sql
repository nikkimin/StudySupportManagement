-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 15, 2026 at 05:23 AM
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
(3, 'Lớp Business English', 3, 2, 'Phòng 103', 'Thứ 7, CN 09:00 - 11:00', 30, 'active', '2026-05-15 15:00:00');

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
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `thumbnail` varchar(255) DEFAULT NULL,
  `teacher_id` int(10) UNSIGNED DEFAULT NULL,
  `level` enum('beginner','intermediate','advanced') DEFAULT 'beginner',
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

INSERT INTO `courses` (`id`, `name`, `description`, `thumbnail`, `teacher_id`, `level`, `price`, `duration`, `start_date`, `end_date`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Tiếng Anh Giao Tiếp', 'Khóa học giao tiếp cơ bản', NULL, 2, 'beginner', 2500000.00, 30, '2026-04-10', '2026-07-10', 'active', '2026-05-14 21:00:00', NULL),
(2, 'Luyện Thi IELTS', 'Khóa luyện thi IELTS chuyên sâu', NULL, 2, 'advanced', 5000000.00, 60, '2026-04-15', '2026-10-15', 'active', '2026-05-14 21:00:00', NULL),
(3, 'Tiếng Anh Thương Mại', 'Khóa học dành cho người đi làm', NULL, 2, 'intermediate', 3500000.00, 40, '2026-05-01', '2026-08-31', 'active', '2026-05-14 21:00:00', NULL);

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
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `documents`
--

INSERT INTO `documents` (`id`, `title`, `slug`, `summary`, `content`, `thumbnail`, `category`, `file_path`, `status`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 'Tài liệu IELTS', 'tai-lieu-ielts', 'Tài liệu IELTS cơ bản', 'Nội dung chi tiết', 'uploads/images/doc1.jpg', 'tai-lieu', NULL, 'published', 1, '2026-05-15 10:00:00', NULL),
(2, 'Video Luyện Nghe', 'video-luyen-nghe', 'Video luyện nghe tiếng Anh', 'Nội dung chi tiết', 'uploads/images/doc2.jpg', 'video', NULL, 'published', 1, '2026-05-15 10:00:00', NULL),
(3, 'Trò Chơi Tiếng Anh', 'tro-choi-tieng-anh', 'Game học từ vựng', 'Nội dung chi tiết', 'uploads/images/doc3.jpg', 'game', NULL, 'published', 1, '2026-05-15 10:00:00', NULL);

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
(5, 5, 1, 1, '2026-05-15 10:00:00', 'active');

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
  `lesson_id` int(10) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `file_path` varchar(500) NOT NULL,
  `file_type` varchar(50) DEFAULT NULL,
  `file_size` int(10) UNSIGNED DEFAULT NULL COMMENT 'bytes',
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `materials`
--

INSERT INTO `materials` (`id`, `lesson_id`, `title`, `file_path`, `file_type`, `file_size`, `created_at`) VALUES
(1, 1, 'Tài liệu PDF 1', 'uploads/materials/1.pdf', 'application/pdf', 102400, '2026-05-15 10:00:00'),
(2, 2, 'Tài liệu PDF 2', 'uploads/materials/2.pdf', 'application/pdf', 102400, '2026-05-15 10:00:00'),
(3, 3, 'Tài liệu PDF 3', 'uploads/materials/3.pdf', 'application/pdf', 102400, '2026-05-15 10:00:00');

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
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `news`
--

INSERT INTO `news` (`id`, `title`, `slug`, `summary`, `content`, `thumbnail`, `category`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Khai giảng khóa mới', 'khai-giang-khoa-moi', 'Thông báo khai giảng', 'Nội dung chi tiết', 'uploads/news/news1.jpg', 'Tin tức', 'published', '2026-05-15 10:00:00', NULL),
(2, 'Sự kiện hội thảo IELTS', 'su-kien-hoi-thao', 'Sự kiện chia sẻ kinh nghiệm IELTS', 'Nội dung chi tiết', 'uploads/news/news2.jpg', 'Sự kiện', 'published', '2026-05-16 10:00:00', NULL),
(3, 'Cách học từ vựng hiệu quả', 'cach-hoc-tu-vung', 'Mẹo học từ vựng', 'Nội dung chi tiết', 'uploads/news/news3.jpg', 'Tin tức', 'published', '2026-05-17 10:00:00', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL COMMENT 'Người nhận thông báo',
  `type` enum('new_lesson','new_quiz','new_assignment','assignment_submitted','quiz_submitted','quiz_graded','support') NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text DEFAULT NULL,
  `link` varchar(500) DEFAULT NULL COMMENT 'URL redirect khi click vào thông báo',
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `type`, `title`, `message`, `link`, `is_read`, `created_at`) VALUES
(1, 3, 'new_lesson', 'Bài học mới', 'Bạn có bài học mới', NULL, 0, '2026-05-20 20:00:00'),
(2, 3, 'new_assignment', 'Bài tập mới', 'Bạn có bài tập mới', NULL, 0, '2026-05-21 20:00:00'),
(3, 3, 'new_quiz', 'Quiz mới', 'Bạn có quiz mới', NULL, 0, '2026-05-22 20:00:00'),
(4, 4, 'new_lesson', 'Bài học mới', 'Bạn có bài học mới', NULL, 0, '2026-05-20 20:00:00'),
(5, 5, 'new_lesson', 'Bài học mới', 'Bạn có bài học mới', NULL, 0, '2026-05-20 20:00:00');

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
(3, 1, 'Quiz 3', 'Quiz kiểm tra 3', 'standard', 0, 5.0, 1, 30, 1, 1, '2026-05-25 23:59:59', '2026-05-24 20:00:00', NULL);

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
(3, 1);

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
(3, 1, NULL, 'Câu hỏi 3', 'mcq', NULL, 0, 3);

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
  `remember_token` varchar(255) DEFAULT NULL COMMENT 'Token cho chức năng "Remember Me"',
  `remember_expires` datetime DEFAULT NULL COMMENT 'Thời gian hết hạn của remember token',
  `password_reset_token` varchar(255) DEFAULT NULL COMMENT 'Token để đặt lại mật khẩu',
  `password_reset_expires` datetime DEFAULT NULL COMMENT 'Thời gian hết hạn của password reset token',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `password`, `phone`, `avatar`, `role`, `status`, `last_login_at`, `remember_token`, `remember_expires`, `created_at`, `updated_at`) VALUES
(1, 'Quản Trị Viên', 'admin@educentre.vn', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0900000001', NULL, 'admin', 'active', '2026-07-15 10:19:50', NULL, NULL, '2026-05-14 21:00:00', '2026-07-15 10:19:50'),
(2, 'Giảng Viên', 'teacher@educentre.vn', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0900000002', NULL, 'teacher', 'active', '2026-07-14 14:25:16', NULL, NULL, '2026-05-14 21:00:00', '2026-07-14 14:25:16'),
(3, 'Học Viên', 'student@educentre.vn', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0900000003', NULL, 'student', 'active', '2026-07-14 14:22:45', NULL, NULL, '2026-05-14 21:00:00', '2026-07-14 14:22:45'),
(4, 'Student1', 'student1@educentre.vn', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0900000004', NULL, 'student', 'active', '2026-07-15 10:00:00', NULL, NULL, '2026-05-14 21:00:00', '2026-07-15 10:00:00'),
(5, 'Student2', 'student2@educentre.vn', '$2y$10$tqHuDYoPCGiKsZ.QVlPdZ.tBL3XDMECmtBQhpya0H26j4FCYpnV4S', '0900000005', NULL, 'student', 'active', '2026-07-15 10:00:00', NULL, NULL, '2026-05-14 21:00:00', '2026-07-15 10:00:00');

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
  ADD KEY `lesson_id` (`lesson_id`);

--
-- Indexes for table `news`
--
ALTER TABLE `news`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user_read` (`user_id`,`is_read`),
  ADD KEY `idx_user_created` (`user_id`,`created_at`);

--
-- Indexes for table `support_requests`
--
ALTER TABLE `support_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_support_user` (`user_id`),
  ADD KEY `idx_support_status` (`status`);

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
-- Indexes for table `quiz_sections`
--
ALTER TABLE `quiz_sections`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_quiz` (`quiz_id`);

--
-- Indexes for table `quiz_questions`
--
ALTER TABLE `quiz_questions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_quiz` (`quiz_id`),
  ADD KEY `idx_section` (`section_id`);

--
-- Indexes for table `submissions`
--
ALTER TABLE `submissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_student_assignment` (`student_id`,`assignment_id`),
  ADD KEY `assignment_id` (`assignment_id`);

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
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `class_sessions`
--
ALTER TABLE `class_sessions`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `documents`
--
ALTER TABLE `documents`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `enrollments`
--
ALTER TABLE `enrollments`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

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
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `news`
--
ALTER TABLE `news`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `support_requests`
--
ALTER TABLE `support_requests`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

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
-- AUTO_INCREMENT for table `quiz_sections`
--
ALTER TABLE `quiz_sections`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `quiz_questions`
--
ALTER TABLE `quiz_questions`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `submissions`
--
ALTER TABLE `submissions`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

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
  ADD CONSTRAINT `materials_ibfk_1` FOREIGN KEY (`lesson_id`) REFERENCES `lessons` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_user_fk` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `support_requests`
--
ALTER TABLE `support_requests`
  ADD CONSTRAINT `support_requests_user_fk` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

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
-- Constraints for table `writing_submissions`
--
ALTER TABLE `writing_submissions`
  ADD CONSTRAINT `writing_submissions_ibfk_1` FOREIGN KEY (`attempt_id`) REFERENCES `quiz_attempts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `writing_submissions_ibfk_2` FOREIGN KEY (`question_id`) REFERENCES `quiz_questions` (`id`) ON DELETE CASCADE;

--
-- Migration: Add password reset columns to users table
--
ALTER TABLE `users`
  ADD COLUMN `password_reset_token` varchar(255) DEFAULT NULL COMMENT 'Token để đặt lại mật khẩu' AFTER `remember_expires`,
  ADD COLUMN `password_reset_expires` datetime DEFAULT NULL COMMENT 'Thời gian hết hạn của password reset token' AFTER `password_reset_token`;

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
