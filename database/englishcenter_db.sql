-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th5 27, 2026 lúc 09:20 AM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `englishcenter_db`
--
CREATE DATABASE IF NOT EXISTS `englishcenter_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `englishcenter_db`;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `assignments`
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
-- Cấu trúc bảng cho bảng `attendance`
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
-- Cấu trúc bảng cho bảng `attendances`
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

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `classes`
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
-- Đang đổ dữ liệu cho bảng `classes`
--

INSERT INTO `classes` (`id`, `name`, `course_id`, `teacher_id`, `room`, `schedule`, `max_students`, `status`, `created_at`) VALUES
(1, 'A1', 2, 3, 'Phòng 269', 'Thứ 3,5,7 18:00 - 19:30', 100, 'active', '2026-05-15 15:06:20');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `class_sessions`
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

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `courses`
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
-- Đang đổ dữ liệu cho bảng `courses`
--

INSERT INTO `courses` (`id`, `name`, `description`, `thumbnail`, `teacher_id`, `level`, `price`, `duration`, `start_date`, `end_date`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Tiếng Anh Giao tiếp A1', 'Khóa học dành cho người mới bắt đầu', NULL, 2, 'beginner', 2500000.00, 30, '2026-04-10', '2026-07-10', 'active', '2026-05-14 21:18:48', NULL),
(2, 'Luyện thi IELTS 6.5+', 'Ôn luyện toàn diện 4 kỹ năng IELTS', NULL, 3, 'advanced', 5000000.00, 60, '2026-04-15', '2026-10-15', 'active', '2026-05-14 21:18:48', NULL),
(3, 'Business English', 'Tiếng Anh thương mại cho dân văn phòng', NULL, 2, 'intermediate', 3500000.00, 40, '2026-05-01', '2026-08-31', 'draft', '2026-05-14 21:18:48', NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `documents`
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
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `documents`
--

INSERT INTO `documents` (`id`, `title`, `slug`, `summary`, `content`, `thumbnail`, `category`, `file_path`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Space exploration', 'space-exploration', 'Listening video about space', NULL, 'uploads/images/space.jpg', 'listening-video', 'https://www.youtube.com/embed/space-video-id', 'published', '2026-03-29 18:32:00', NULL),
(4, 'Thử nghiệm 1', 'thu-nghiem-1', 'Video youtube', '<div class=\"video-container\" style=\"position:relative; padding-bottom:56.25%; height:0; overflow:hidden; margin:20px 0;\"><iframe allow=\"accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share\" allowfullscreen=\"\" sandbox=\"\" src=\"https://www.youtube.com/embed/uQVFa1TESPM\" style=\"position:absolute; top:0; left:0; width:100%; height:100%; border:0;\"></iframe></div>\r\n\r\n<p>&nbsp;</p>', 'uploads/documents/images/doc_thumb_6a0b1f0f7a4c3.png', 'video', '', 'published', '2026-05-18 21:15:43', NULL),
(5, 'Thử nghiệm 2', 'thu-nghiem-2', '131313131313131313131313', '<p>&nbsp;</p>\r\n\r\n<div class=\"video-container\" style=\"position:relative; padding-bottom:56.25%; height:0; overflow:hidden; margin:20px 0;\">\r\n<div class=\"video-container\" style=\"position:relative; padding-bottom:56.25%; height:0; overflow:hidden; margin:20px 0;\"><iframe allowfullscreen=\"\" sandbox=\"\" src=\"https://www.youtube.com/embed/uQVFa1TESPM\" style=\"position:absolute; top:0; left:0; width:100%; height:100%; border:0;\"></iframe></div>\r\n\r\n<p>&nbsp;</p>\r\n\r\n<div class=\"video-container\" style=\"position:relative; padding-bottom:56.25%; height:0; overflow:hidden; margin:20px 0;\">\r\n<p>&nbsp;</p>\r\n\r\n<div class=\"video-container\" style=\"position:relative; padding-bottom:56.25%; height:0; overflow:hidden; margin:20px 0;\">\r\n<p>&nbsp;</p>\r\n\r\n<div class=\"video-container\" style=\"position:relative; padding-bottom:56.25%; height:0; overflow:hidden; margin:20px 0;\">\r\n<div class=\"video-container\" style=\"position:relative; padding-bottom:56.25%; height:0; overflow:hidden; margin:20px 0;\">\r\n<div class=\"video-container\" style=\"position:relative; padding-bottom:56.25%; height:0; overflow:hidden; margin:20px 0;\">&nbsp;</div>\r\n\r\n<p>&nbsp;</p>\r\n</div>\r\n\r\n<p>&nbsp;</p>\r\n</div>\r\n\r\n<p>&nbsp;</p>\r\n</div>\r\n\r\n<p>&nbsp;</p>\r\n</div>\r\n</div>\r\n\r\n<div class=\"video-container\" style=\"position:relative; padding-bottom:56.25%; height:0; overflow:hidden; margin:20px 0;\"><img alt=\"image\" src=\"http://localhost/EnglishDoAn/public/uploads/documents/editor/doc_editor_6a0b24d6b5fa9.png\" style=\"max-width:100%; height:auto; display:block; margin:10px 0;\" /></div>\r\n\r\n<p>&nbsp;</p>', 'uploads/documents/images/doc_thumb_6a0b24da8c685.png', 'video', '', 'published', '2026-05-18 21:40:26', '2026-05-18 21:59:50'),
(6, 'Thử nghiệm 3', 'thu-nghiem-3', '1313131313131313', '<div class=\"video-container\" style=\"position:relative; padding-bottom:56.25%; height:0; overflow:hidden; margin:20px 0;\">\r\n<div class=\"video-container\" style=\"position:relative; padding-bottom:56.25%; height:0; overflow:hidden; margin:20px 0;\"><iframe allowfullscreen=\"\" sandbox=\"\" src=\"https://www.youtube.com/embed/uQVFa1TESPM\" style=\"position:absolute; top:0; left:0; width:100%; height:100%; border:0;\"></iframe></div>\r\n\r\n<p>&nbsp;</p>\r\n</div>\r\n\r\n<p>&nbsp;</p>', 'uploads/documents/images/doc_thumb_6a0b29ec7e735.png', 'video', '', 'published', '2026-05-18 22:02:04', '2026-05-18 22:09:15'),
(7, 'Thử nghiệm 4', 'thu-nghiem-4', '141144414141414141414114', '<div class=\"video-container\" style=\"position:relative; padding-bottom:56.25%; height:0; overflow:hidden; margin:20px 0;\">\r\n<div class=\"video-container\" style=\"position:relative; padding-bottom:56.25%; height:0; overflow:hidden; margin:20px 0;\"><iframe allowfullscreen=\"\" sandbox=\"\" src=\"https://www.youtube.com/embed/oF80vOvbSUQ\" style=\"position:absolute; top:0; left:0; width:100%; height:100%; border:0;\"></iframe></div>\r\n\r\n<p>&nbsp;</p>\r\n</div>\r\n\r\n<p>&nbsp;</p>', 'uploads/documents/images/doc_thumb_6a0b2f2c10e62.png', 'video', 'https://www.youtube.com/embed/oF80vOvbSUQ', 'published', '2026-05-18 22:24:28', '2026-05-18 22:30:11'),
(8, 'Thử nghiệm 5', 'thu-nghiem-5', '555555555555555555555555555555555555555', '<div class=\"video-container\" style=\"position:relative; padding-bottom:56.25%; height:0; overflow:hidden; margin:20px 0;\"><iframe allowfullscreen=\"\" sandbox=\"\" src=\"https://www.youtube.com/embed/NEr7BAF5D5Y\" style=\"position:absolute; top:0; left:0; width:100%; height:100%; border:0;\"></iframe></div>\r\n\r\n<p>&nbsp;</p>', 'uploads/documents/images/doc_thumb_6a0b31cfa8ea0.png', 'video', 'https://www.youtube.com/embed/NEr7BAF5D5Y', 'published', '2026-05-18 22:35:43', NULL),
(9, 'Thử nghiệm 6', 'thu-nghiem-6', '6666666666666666666666666666666666666666', '<div class=\"video-container\" style=\"position:relative; padding-bottom:56.25%; height:0; overflow:hidden; margin:20px 0;\">\r\n<div class=\"video-container\" style=\"position:relative; padding-bottom:56.25%; height:0; overflow:hidden; margin:20px 0;\"><iframe allowfullscreen=\"\" sandbox=\"\" src=\"https://www.youtube.com/embed/NEr7BAF5D5Y\" style=\"position:absolute; top:0; left:0; width:100%; height:100%; border:0;\"></iframe></div>\r\n\r\n<p>&nbsp;</p>\r\n</div>\r\n\r\n<p>&nbsp;</p>', 'uploads/documents/images/doc_thumb_6a0b32dfd0db0.png', 'video', 'https://www.youtube.com/embed/NEr7BAF5D5Y', 'published', '2026-05-18 22:40:15', NULL),
(10, 'Thử nghiệm 7', 'thu-nghiem-7', '777777777777777777777777777777777777777777777', '<div class=\"video-container\" style=\"position:relative; padding-bottom:56.25%; height:0; overflow:hidden; margin:20px 0;\">\r\n<div class=\"video-container\" style=\"position:relative; padding-bottom:56.25%; height:0; overflow:hidden; margin:20px 0;\"><iframe allowfullscreen=\"\" sandbox=\"\" src=\"https://www.youtube.com/embed/bDpLII2EMgU\" style=\"position:absolute; top:0; left:0; width:100%; height:100%; border:0;\"></iframe></div>\r\n\r\n<p>&nbsp;</p>\r\n</div>\r\n\r\n<p>&nbsp;</p>', 'uploads/documents/images/doc_thumb_6a0c195d7edda.png', 'video', '', 'published', '2026-05-19 15:03:41', '2026-05-19 15:06:41'),
(12, 'DMMMMMMMMMMMMMMMMMMMMMMMMMMMMM', 'dmmmmmmmmmmmmmmmmmmmmmmmmmmmmm', 'àudojrbwahguifdhkjaguidft', '<div class=\"video-container\" style=\"position:relative; padding-bottom:56.25%; height:0; overflow:hidden; margin:20px 0;\"><iframe allowfullscreen=\"\" sandbox=\"\" src=\"https://www.youtube.com/embed/2zj1EulSIYI\" style=\"position:absolute; top:0; left:0; width:100%; height:100%; border:0;\"></iframe></div>\r\n\r\n<p>&nbsp;</p>', 'uploads/documents/images/doc_thumb_6a11af1e47ddd.png', 'video', 'https://www.youtube.com/embed/2zj1EulSIYI', 'published', '2026-05-23 20:43:58', '2026-05-23 20:44:04'),
(13, 'DHHHHHHHHHHHHHHHHHHHHHHHHHHHHHHHHHHHHH', 'dhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhh', 'kfjiodhaedbuifdxgwaf', '<div class=\"video-container\" style=\"position:relative; padding-bottom:56.25%; height:0; overflow:hidden; margin:20px 0;\"><iframe allowfullscreen=\"\" sandbox=\"\" src=\"https://www.youtube.com/embed/VfW9z_-fV0Q\" style=\"position:absolute; top:0; left:0; width:100%; height:100%; border:0;\"></iframe></div>\r\n\r\n<p><img alt=\"image\" src=\"http://localhost/EnglishDoAn/public/uploads/documents/editor/doc_editor_6a11b41a5db7c.png\" style=\"max-width:100%; height:auto; display:block; margin:10px 0;\" /></p>', 'uploads/documents/images/doc_thumb_6a11b4217e3e3.png', 'video', 'https://www.youtube.com/embed/VfW9z_-fV0Q', 'published', '2026-05-23 21:05:21', '2026-05-23 21:06:08');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `enrollments`
--

CREATE TABLE `enrollments` (
  `id` int(10) UNSIGNED NOT NULL,
  `student_id` int(10) UNSIGNED NOT NULL,
  `course_id` int(10) UNSIGNED NOT NULL,
  `class_id` int(10) UNSIGNED DEFAULT NULL,
  `enrolled_at` datetime NOT NULL DEFAULT current_timestamp(),
  `status` enum('active','pending','cancelled') NOT NULL DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `grades`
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
-- Cấu trúc bảng cho bảng `lessons`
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

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `materials`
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

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `news`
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
-- Đang đổ dữ liệu cho bảng `news`
--

INSERT INTO `news` (`id`, `title`, `slug`, `summary`, `content`, `thumbnail`, `category`, `status`, `created_at`, `updated_at`) VALUES
(7, 'Uma musume', 'uma-musume', 'Top 1 server', '<p>T rất đỉnh</p><p><img src=\"http://localhost/EnglishDoAn/public/uploads/news/news_6a08897b810fe.png\"></p><p class=\"ql-align-right\"><br></p><p class=\"ql-align-right\"><br></p><p class=\"ql-align-right\"><br></p><p class=\"ql-align-right\"><br></p><p class=\"ql-align-right\"><br></p><p class=\"ql-align-right\"><br></p><p class=\"ql-align-right\"><img src=\"http://localhost/EnglishDoAn/public/uploads/news/news_6a08895b2572f.png\"></p>', 'storage/uploads/news/img_6a006f73b6d7a4.88065401.png', 'Tin tức', 'published', '2026-05-10 18:43:47', '2026-05-17 16:01:36'),
(8, 'Umapyoi', 'umapyoi', '12300000000000000000000000000', '<p>123mmvvizscuizdhauiddafdgdxgfg</p>', 'storage/uploads/news/img_6a00af2241ff76.86087562.png', 'Sự kiện', 'published', '2026-05-10 23:15:30', '2026-05-17 16:01:29'),
(9, 'Bản thử nghiệm 2', 'ban-thu-nghiem-2', '12345678910', '<p><strong><em><s><u>MMMMMMMMM</u></s></em></strong></p><p class=\"ql-align-right\"><img src=\"http://localhost/EnglishDoAn/public/uploads/news/news_6a0983c23abd9.png\"></p>', 'storage/uploads/news/img_6a01ad50172fb4.92483910.png', 'IELTS', 'published', '2026-05-11 17:20:00', '2026-05-17 16:01:06'),
(10, 'Bản thử nghiệm 3', 'ban-thu-nghiem-3', 'Đăng nhiều ảnh cho máu', '<h1 class=\"ql-align-center\"><strong><em><s><u>MMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMMM</u></s></em></strong></h1><p class=\"ql-align-center\"><br></p><p class=\"ql-align-center\"><img src=\"http://localhost/EnglishDoAn/public/uploads/news/news_6a09837fd2dce.png\"><img src=\"http://localhost/EnglishDoAn/public/uploads/news/news_6a09837fd5604.png\"></p>', 'storage/uploads/news/img_6a01b4c0e4d4f0.68908574.png', 'Khác', 'published', '2026-05-11 17:51:44', '2026-05-17 16:00:02'),
(11, 'Bản thử nghiệm XSMAX', 'ban-thu-nghiem-xsmax', '111122223333', '<h1 class=\"ql-align-center\"><strong><em>MMMMMMMMMMMMMMMMMMMMMMMMMMM</em></strong></h1><p><img src=\"http://localhost/EnglishDoAn/public/uploads/news/news_6a098334ab899.png\"></p><p><br></p><p class=\"ql-align-right\"><br></p><p class=\"ql-align-right\"><br></p><p class=\"ql-align-right\"><br></p><p class=\"ql-align-right\"><br></p><p class=\"ql-align-right\"><img src=\"http://localhost/EnglishDoAn/public/uploads/news/news_6a098334af517.png\"></p>', 'storage/uploads/news/img_6a01b7666e1195.91128673.png', 'Khác', 'published', '2026-05-11 18:03:02', '2026-05-17 15:58:57'),
(12, 'VCL', 'vcl', 'MMMMVCVC', '<h1 class=\"ql-align-center\"><strong><em><u>TTTTTTTTTTTTTTTTTTTTTTTTTTTTTTTTTTT</u></em></strong></h1><p class=\"ql-align-center\"><img src=\"http://localhost/EnglishDoAn/public/storage/uploads/news/img_6a01b9471dcb54.70656122.png\"></p><p>1234</p><p class=\"ql-align-right\">5689</p>', 'storage/uploads/news/img_6a01b96db45823.05312469.png', 'Tin tức', 'published', '2026-05-11 18:11:41', NULL),
(13, 'Bản thử nghiệm ngoài lề', 'dcmm-chung-may', 'QƯEERTTTTYYYY', '<h1 class=\"ql-align-right\"><strong><em><s><u>fbjkakeswr3bmhguiawebjhiosehkurj</u></s></em></strong></h1>\r\n\r\n<p><img src=\"http://localhost/EnglishDoAn/public/uploads/news/news_6a0982fd81bbd.png\" /></p>\r\n\r\n<p>&nbsp;</p>\r\n\r\n<p>&nbsp;</p>\r\n\r\n<p>&nbsp;</p>\r\n\r\n<p><img src=\"http://localhost/EnglishDoAn/public/uploads/news/news_6a0889a9ee42b.png\" /></p>', 'storage/uploads/news/img_6a05d2e4821087.36372647.png', 'Sự kiện', 'published', '2026-05-14 20:49:24', '2026-05-17 21:31:08'),
(14, 'Bản thử nghiệm 5', 'ban-thu-nghiem-5', 'ĐỊT MẸ MÀY 10 ký tự cái mả bố mày', '<p class=\"ql-align-right\"><strong><em><s><u>1234 </u></s></em></strong></p><p><img src=\"http://localhost/EnglishDoAn/public/uploads/news/news_6a06d0e6b5cdc.jpg\"><img src=\"http://localhost/EnglishDoAn/public/uploads/news/news_6a06d0e6b7984.jpg\"><img src=\"http://localhost/EnglishDoAn/public/uploads/news/news_6a06d0e6b9c27.jpg\"></p><h1 class=\"ql-align-right\"><strong><em><s><u>123456789</u></s></em></strong></h1><p><br></p>', 'uploads/news/news_6a06cf2a2dfb3.jpg', 'Tin tức', 'published', '2026-05-15 14:45:46', '2026-05-15 14:56:13'),
(16, 'Dảk Bủh Lmao', 'dak-buh-lamo', '12121212121212121212121212', '<h1><s><u><em><strong><span style=\"font-size:36px;\"><span style=\"font-family:Times New Roman,Times,serif;\">MKSFNUSDBACGSDBAJHYIODA</span></span></strong></em></u></s></h1>\r\n\r\n<p><img alt=\"image\" src=\"http://localhost/EnglishDoAn/public/uploads/news/news_6a09ccbab16ac.png\" style=\"max-width:100%; height:auto; display:block; margin:10px 0;\" /><img alt=\"image\" src=\"http://localhost/EnglishDoAn/public/uploads/news/news_6a09ccbab707c.png\" style=\"max-width:100%; height:auto; display:block; margin:10px 0;\" /><img alt=\"image\" src=\"http://localhost/EnglishDoAn/public/uploads/news/news_6a09ccbab9993.png\" style=\"max-width: 100%; height: auto; display: block; margin: 10px 0px; float: right;\" /></p>', 'uploads/news/news_6a09ccd0b729d.png', 'Tin tức', 'published', '2026-05-17 21:12:32', '2026-05-17 21:25:55');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `submissions`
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
-- Cấu trúc bảng cho bảng `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `role` enum('admin','teacher','student') NOT NULL DEFAULT 'student',
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `last_login_at` datetime DEFAULT NULL COMMENT 'Thời gian đăng nhập cuối cùng',
  `remember_token` varchar(255) DEFAULT NULL COMMENT 'Token cho chức năng "Remember Me"',
  `remember_expires` datetime DEFAULT NULL COMMENT 'Thời gian hết hạn của remember token',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `password`, `phone`, `avatar`, `role`, `status`, `last_login_at`, `remember_token`, `remember_expires`, `created_at`, `updated_at`) VALUES
(1, 'Quản trị viên', 'admin@educentre.vn', '$2y$10$UBgJMZxb.00e0ZqXOkjeqO/iWBYDk1voBd/MoJgR58qw/xaH2sb6G', NULL, NULL, 'admin', 'active', NULL, NULL, NULL, '2026-05-14 21:18:48', '2026-05-14 21:56:34'),
(2, 'Nguyễn Thị Lan', 'lan.nguyen@educentre.vn', '$2y$10$UBgJMZxb.00e0ZqXOkjeqO/iWBYDk1voBd/MoJgR58qw/xaH2sb6G', '0901234567', NULL, 'teacher', 'active', NULL, NULL, NULL, '2026-05-14 21:18:48', '2026-05-14 21:56:34'),
(3, 'Trần Văn Minh', 'minh.tran@educentre.vn', '$2y$10$UBgJMZxb.00e0ZqXOkjeqO/iWBYDk1voBd/MoJgR58qw/xaH2sb6G', '0907654321', NULL, 'teacher', 'active', NULL, NULL, NULL, '2026-05-14 21:18:48', '2026-05-14 21:56:34'),
(4, 'Trần Thị Bích', 'bich.tran@student.com', '$2y$10$UBgJMZxb.00e0ZqXOkjeqO/iWBYDk1voBd/MoJgR58qw/xaH2sb6G', '0912345678', NULL, 'student', 'active', NULL, NULL, NULL, '2026-05-14 21:18:48', '2026-05-14 21:56:34'),
(5, 'Trần Minh Quân', '1@2.com', '$2y$10$JfkzKAYqYsHiLqoOeDoVFO98Zh5S7nqic2ibUJiYJ5ObHGydiwdA6', '0934325259', NULL, 'admin', 'active', '2026-05-27 14:11:25', NULL, NULL, '2026-05-14 21:44:17', '2026-05-27 14:11:25');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `billboards`
--

CREATE TABLE `billboards` (
  `id` int(10) UNSIGNED NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `position` enum('left','right') NOT NULL DEFAULT 'left',
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `notifications`
--

CREATE TABLE `notifications` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL COMMENT 'Người nhận thông báo',
  `type` enum('new_lesson','new_quiz','new_assignment','assignment_submitted','quiz_submitted','quiz_graded') NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text DEFAULT NULL,
  `link` varchar(500) DEFAULT NULL COMMENT 'URL redirect khi click vào thông báo',
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `quizzes`
--

CREATE TABLE `quizzes` (
  `id` int(10) UNSIGNED NOT NULL,
  `class_id` int(10) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `pass_score` decimal(4,1) NOT NULL DEFAULT 5.0 COMMENT 'Điểm đạt, thang 10',
  `time_limit` smallint(5) UNSIGNED DEFAULT NULL COMMENT 'Phút làm bài, NULL = không giới hạn',
  `max_attempts` tinyint(3) UNSIGNED NOT NULL DEFAULT 1 COMMENT '0 = không giới hạn',
  `is_active` tinyint(1) NOT NULL DEFAULT 0,
  `due_date` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `quiz_questions`
--

CREATE TABLE `quiz_questions` (
  `id` int(10) UNSIGNED NOT NULL,
  `quiz_id` int(10) UNSIGNED NOT NULL,
  `question_text` text NOT NULL,
  `question_type` enum('mcq','writing') NOT NULL DEFAULT 'mcq',
  `image_url` varchar(500) DEFAULT NULL,
  `min_words` smallint(6) NOT NULL DEFAULT 0,
  `order_num` smallint(5) UNSIGNED NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `quiz_options`
--

CREATE TABLE `quiz_options` (
  `id` int(10) UNSIGNED NOT NULL,
  `question_id` int(10) UNSIGNED NOT NULL,
  `option_text` text NOT NULL,
  `is_correct` tinyint(1) NOT NULL DEFAULT 0,
  `order_num` smallint(5) UNSIGNED NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `quiz_attempts`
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

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `quiz_attempt_answers`
--

CREATE TABLE `quiz_attempt_answers` (
  `id` int(10) UNSIGNED NOT NULL,
  `attempt_id` int(10) UNSIGNED NOT NULL,
  `question_id` int(10) UNSIGNED NOT NULL,
  `selected_option_id` int(10) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `writing_submissions`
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
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `assignments`
--
ALTER TABLE `assignments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `class_id` (`class_id`),
  ADD KEY `teacher_id` (`teacher_id`);

--
-- Chỉ mục cho bảng `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_attendance` (`class_id`,`student_id`,`date`),
  ADD KEY `student_id` (`student_id`);

--
-- Chỉ mục cho bảng `attendances`
--
ALTER TABLE `attendances`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_attendance` (`lesson_id`,`student_id`),
  ADD KEY `idx_class_lesson` (`class_id`,`lesson_id`),
  ADD KEY `idx_student` (`student_id`);

--
-- Chỉ mục cho bảng `classes`
--
ALTER TABLE `classes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `teacher_id` (`teacher_id`),
  ADD KEY `idx_course_id` (`course_id`);

--
-- Chỉ mục cho bảng `class_sessions`
--
ALTER TABLE `class_sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `class_id` (`class_id`);

--
-- Chỉ mục cho bảng `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_teacher_id` (`teacher_id`);

--
-- Chỉ mục cho bảng `documents`
--
ALTER TABLE `documents`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Chỉ mục cho bảng `enrollments`
--
ALTER TABLE `enrollments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_student_class` (`student_id`,`class_id`),
  ADD KEY `course_id` (`course_id`),
  ADD KEY `class_id` (`class_id`);

--
-- Chỉ mục cho bảng `grades`
--
ALTER TABLE `grades`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_grade` (`student_id`,`class_id`),
  ADD KEY `class_id` (`class_id`);

--
-- Chỉ mục cho bảng `lessons`
--
ALTER TABLE `lessons`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_course_order` (`course_id`,`order_num`),
  ADD KEY `idx_class_id` (`class_id`);

--
-- Chỉ mục cho bảng `materials`
--
ALTER TABLE `materials`
  ADD PRIMARY KEY (`id`),
  ADD KEY `lesson_id` (`lesson_id`);

--
-- Chỉ mục cho bảng `news`
--
ALTER TABLE `news`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Chỉ mục cho bảng `submissions`
--
ALTER TABLE `submissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_student_assignment` (`student_id`,`assignment_id`),
  ADD KEY `assignment_id` (`assignment_id`);

--
-- Chỉ mục cho bảng `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_role` (`role`),
  ADD KEY `idx_status` (`status`);

--
-- Chỉ mục cho bảng `billboards`
--
ALTER TABLE `billboards`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user_read` (`user_id`,`is_read`),
  ADD KEY `idx_user_created` (`user_id`,`created_at`);

--
-- Chỉ mục cho bảng `quizzes`
--
ALTER TABLE `quizzes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_class` (`class_id`);

--
-- Chỉ mục cho bảng `quiz_questions`
--
ALTER TABLE `quiz_questions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_quiz` (`quiz_id`);

--
-- Chỉ mục cho bảng `quiz_options`
--
ALTER TABLE `quiz_options`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_question` (`question_id`);

--
-- Chỉ mục cho bảng `quiz_attempts`
--
ALTER TABLE `quiz_attempts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_quiz_student` (`quiz_id`,`student_id`);

--
-- Chỉ mục cho bảng `quiz_attempt_answers`
--
ALTER TABLE `quiz_attempt_answers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_attempt_question` (`attempt_id`,`question_id`),
  ADD KEY `question_id` (`question_id`),
  ADD KEY `selected_option_id` (`selected_option_id`);

--
-- Chỉ mục cho bảng `writing_submissions`
--
ALTER TABLE `writing_submissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_writing_attempt_question` (`attempt_id`,`question_id`),
  ADD KEY `question_id` (`question_id`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `assignments`
--
ALTER TABLE `assignments`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `attendance`
--
ALTER TABLE `attendance`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `attendances`
--
ALTER TABLE `attendances`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `classes`
--
ALTER TABLE `classes`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `class_sessions`
--
ALTER TABLE `class_sessions`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `courses`
--
ALTER TABLE `courses`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `documents`
--
ALTER TABLE `documents`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT cho bảng `enrollments`
--
ALTER TABLE `enrollments`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `grades`
--
ALTER TABLE `grades`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `lessons`
--
ALTER TABLE `lessons`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `materials`
--
ALTER TABLE `materials`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `news`
--
ALTER TABLE `news`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT cho bảng `submissions`
--
ALTER TABLE `submissions`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `billboards`
--
ALTER TABLE `billboards`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `quizzes`
--
ALTER TABLE `quizzes`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `quiz_questions`
--
ALTER TABLE `quiz_questions`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `quiz_options`
--
ALTER TABLE `quiz_options`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `quiz_attempts`
--
ALTER TABLE `quiz_attempts`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `quiz_attempt_answers`
--
ALTER TABLE `quiz_attempt_answers`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `writing_submissions`
--
ALTER TABLE `writing_submissions`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `assignments`
--
ALTER TABLE `assignments`
  ADD CONSTRAINT `assignments_ibfk_1` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `assignments_ibfk_2` FOREIGN KEY (`teacher_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Các ràng buộc cho bảng `attendance`
--
ALTER TABLE `attendance`
  ADD CONSTRAINT `attendance_ibfk_1` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `attendance_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `attendances`
--
ALTER TABLE `attendances`
  ADD CONSTRAINT `attendances_ibfk_1` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `attendances_ibfk_2` FOREIGN KEY (`lesson_id`) REFERENCES `lessons` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `attendances_ibfk_3` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `classes`
--
ALTER TABLE `classes`
  ADD CONSTRAINT `classes_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `classes_ibfk_2` FOREIGN KEY (`teacher_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Các ràng buộc cho bảng `class_sessions`
--
ALTER TABLE `class_sessions`
  ADD CONSTRAINT `class_sessions_ibfk_1` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `courses`
--
ALTER TABLE `courses`
  ADD CONSTRAINT `courses_ibfk_1` FOREIGN KEY (`teacher_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Các ràng buộc cho bảng `enrollments`
--
ALTER TABLE `enrollments`
  ADD CONSTRAINT `enrollments_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `enrollments_ibfk_2` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `enrollments_ibfk_3` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE SET NULL;

--
-- Các ràng buộc cho bảng `grades`
--
ALTER TABLE `grades`
  ADD CONSTRAINT `grades_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `grades_ibfk_2` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `lessons`
--
ALTER TABLE `lessons`
  ADD CONSTRAINT `fk_lessons_class` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `lessons_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `materials`
--
ALTER TABLE `materials`
  ADD CONSTRAINT `materials_ibfk_1` FOREIGN KEY (`lesson_id`) REFERENCES `lessons` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `submissions`
--
ALTER TABLE `submissions`
  ADD CONSTRAINT `submissions_ibfk_1` FOREIGN KEY (`assignment_id`) REFERENCES `assignments` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `submissions_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_user_fk` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `quizzes`
--
ALTER TABLE `quizzes`
  ADD CONSTRAINT `quizzes_ibfk_1` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `quiz_questions`
--
ALTER TABLE `quiz_questions`
  ADD CONSTRAINT `quiz_questions_ibfk_1` FOREIGN KEY (`quiz_id`) REFERENCES `quizzes` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `quiz_options`
--
ALTER TABLE `quiz_options`
  ADD CONSTRAINT `quiz_options_ibfk_1` FOREIGN KEY (`question_id`) REFERENCES `quiz_questions` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `quiz_attempts`
--
ALTER TABLE `quiz_attempts`
  ADD CONSTRAINT `quiz_attempts_ibfk_1` FOREIGN KEY (`quiz_id`) REFERENCES `quizzes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `quiz_attempts_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `quiz_attempt_answers`
--
ALTER TABLE `quiz_attempt_answers`
  ADD CONSTRAINT `quiz_attempt_answers_ibfk_1` FOREIGN KEY (`attempt_id`) REFERENCES `quiz_attempts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `quiz_attempt_answers_ibfk_2` FOREIGN KEY (`question_id`) REFERENCES `quiz_questions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `quiz_attempt_answers_ibfk_3` FOREIGN KEY (`selected_option_id`) REFERENCES `quiz_options` (`id`) ON DELETE SET NULL;

--
-- Các ràng buộc cho bảng `writing_submissions`
--
ALTER TABLE `writing_submissions`
  ADD CONSTRAINT `writing_submissions_ibfk_1` FOREIGN KEY (`attempt_id`) REFERENCES `quiz_attempts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `writing_submissions_ibfk_2` FOREIGN KEY (`question_id`) REFERENCES `quiz_questions` (`id`) ON DELETE CASCADE;

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
